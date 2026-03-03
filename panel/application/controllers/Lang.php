<?php

class Lang extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->viewFolder = "lang_v";
        $this->load->model("Lang_model");
        if(!get_active_user() || get_active_user()->user_role_id != 1){
            redirect(base_url("../"));
        }
    }

    public function index(){

        $vd = new stdClass();

        $q = $this->input->get("q");

        $sayfada = 5;
        $this->load->library('pagination');
        $config['page_query_string'] = TRUE;
        $config['query_string_segment'] = 'pg'; //sayfa no'ya pg desin. bunu ci kendi oluşturuyo.
        if(isset($q)) { //q ise bizim arama değerimiz. bunu biz urle yazıp kendimiz oluşturduk.
            $config['base_url'] = base_url('lang?q=' . $q);
        } else {
            $config['base_url'] = base_url("lang");
        }

        $this->load->model("Lang_model");

        $config['total_rows'] = $this->Lang_model->get_count_like(
            array(),
            $q
        );

        $config['uri_segment'] = 3;
        $config['per_page'] = $sayfada;
        $config['num_links'] = 10;
        $config['first_link'] = 'İlk';
        $config['last_link'] = 'Son';
        $config['first_tag_open'] = '<li class="btn">';
        $config['first_tag_close'] = '</li>';
        $config['last_tag_open'] = '<li class="btn">';
        $config['last_tag_close'] = '</li>';
        $config['prev_tag_open'] = '<li class="btn">';
        $config['prev_tag_close'] = '</li>';
        $config['next_tag_open'] = '<li class="btn">';
        $config['next_tag_close'] = '</li>';
        $config['num_tag_open'] = '<li class="btn">';
        $config['num_tag_close'] = '</li>';
        $config['cur_tag_open'] = '<li class="btn btn-info">';
        $config['cur_tag_close'] = '</li>';

        $this->pagination->initialize($config);

        if (empty($_GET["pg"])) {
            $page = NULL;
        } else {
            $page = $_GET["pg"];
        }

        $vd->links = $this->pagination->create_links();

        $vd->items = $this->Lang_model->get_all_search(
            array(),
            @$q, //like ve or_like
            $config['per_page'], //limit
            $page //offset
        );
        $vd->page_title = "Dil Yönetimi";
        $vd->viewFolder = $this->viewFolder;
        $vd->subViewFolder = "list";
        $vd->pg = $page;

        $this->load->view("{$vd->viewFolder}/{$vd->subViewFolder}/index", $vd);
    }

    public function new_form(){

        $viewData = new stdClass();


        $viewData->viewFolder = $this->viewFolder;
        $viewData->subViewFolder = "add";

        $this->load->view("{$viewData->viewFolder}/{$viewData->subViewFolder}/index", $viewData);

    }

    public function save(){

        $this->load->library("form_validation");

        // Kurallar yazilir..

        $this->form_validation->set_rules("lang", "Dil", "required|trim");

        $this->form_validation->set_message(
            array(
                "required"  => "<b>{field}</b> alanı doldurulmalıdır"
            )
        );


        $validate = $this->form_validation->run();

        if($validate){

            // Upload Süreci...
            $insert = $this->Lang_model->add(
                array(
                    "lang"              => $this->input->post("lang"),
                    "isActive"          => 1,
                    "kullanici_id"      => get_active_user()->id,
                    "createdAt"         => date("Y-m-d H:i:s")
                )
            );


            if($insert){

                $alert = array(
                    "title" => "İşlem Başarılı",
                    "text" => "Kayıt başarılı bir şekilde eklendi",
                    "type"  => "success"
                );

            } else {

                $alert = array(
                    "title" => "İşlem Başarısız",
                    "text" => "Kayıt Ekleme sırasında bir problem oluştu",
                    "type"  => "error"
                );
            }


            $this->session->set_flashdata("alert", $alert);

            redirect(base_url("Lang"));

        } else {

            $viewData = new stdClass();


            $viewData->viewFolder = $this->viewFolder;
            $viewData->subViewFolder = "add";
            $viewData->form_error = true;

            $this->load->view("{$viewData->viewFolder}/{$viewData->subViewFolder}/index", $viewData);
        }

    }

    public function update_form($id, $pg = ""){
        $viewData = new stdClass();
        $item = $this->Lang_model->get(
            array(
                "id"    => $id,
            )
        );
        $viewData->viewFolder = $this->viewFolder;
        $viewData->subViewFolder = "update";
        $viewData->page_title = "Güncelleme Sayfası";
        $viewData->item = $item;
        $viewData->pg = $pg;

        $this->load->view("{$viewData->viewFolder}/{$viewData->subViewFolder}/index", $viewData);
    }

    public function update($id){

        $this->load->library("form_validation");

        // Kurallar yazilir..

        $this->form_validation->set_rules("lang", "Dil", "required|trim");

        $this->form_validation->set_message(
            array(
                "required"  => "<b>{field}</b> alanı doldurulmalıdır"
            )
        );


        $validate = $this->form_validation->run();

        if($validate){

            $update = $this->Lang_model->update(
                array(
                        "id" => $id
                ),
                array(
                    "lang" => $this->input->post("lang"),
                )
            );


            if($update){

                $alert = array(
                    "title" => "İşlem Başarılı",
                    "text" => "Kayıt başarılı bir şekilde güncellendi",
                    "type"  => "success"
                );

            } else {

                $alert = array(
                    "title" => "İşlem Başarısız",
                    "text" => "Kayıt Güncelleme sırasında bir problem oluştu",
                    "type"  => "error"
                );
            }


            $this->session->set_flashdata("alert", $alert);
            $this->session->set_flashdata("updated_id", $id);

            redirect(base_url("lang?pg=".$this->input->post('pg')));

        } else {

            $viewData = new stdClass();


            $viewData->viewFolder = $this->viewFolder;
            $viewData->subViewFolder = "update";
            $viewData->page_title = "Güncelleme Sayfası";
            $viewData->form_error = true;


            $viewData->item = $this->Lang_model->get(
                array(
                    "id"    => $id,
                )
            );

            $this->load->view("{$viewData->viewFolder}/{$viewData->subViewFolder}/index", $viewData);
        }

    }

    public function delete($id, $pg = ""){

        $delete = $this->Lang_model->delete(
            array(
                "id"    => $id
            )
        );


        if($delete){

            $alert = array(
                "title" => "İşlem Başarılı",
                "text" => "Kayıt başarılı bir şekilde silindi",
                "type"  => "success"
            );

        } else {

            $alert = array(
                "title" => "İşlem Başarılı",
                "text" => "Kayıt silme sırasında bir problem oluştu",
                "type"  => "error"
            );


        }

        $this->session->set_flashdata("alert", $alert);
        redirect(base_url("lang?pg=".$pg));
    }

    public function isActiveSetter($id){

        if($id){

            $isActive = ($this->input->post("data") === "true") ? 1 : 0;

            $this->Lang_model->update(
                array(
                    "id"    => $id
                ),
                array(
                    "isActive"  => $isActive
                )
            );
        }
    }



}
