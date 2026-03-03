<?php

class Ctbc extends MY_Controller
{
    public $viewFolder = "";

    public function __construct()
    {

        parent::__construct();

        $this->viewFolder = "ctbc_v";

        $this->load->model("ctbc_model");
        $this->load->model("common_model");
        $this->load->model("lang_model");

        if(!get_active_user()){
            redirect(base_url("login"));
        }

    }

    public function index($pg="", $update_id = ""){

        $viewData = new stdClass();

        $page = ($this->uri->segment(2)) ? $this->uri->segment(2) : 0;
        $sayfada = 10;
        $this->load->library('pagination');
        $config['base_url'] = base_url("last_ctbc");
        $config['total_rows'] = $this->ctbc_model->get_count(array());
        $config['uri_segment'] = 2;
        $config['per_page'] = $sayfada;
        $config['num_links'] = 5;
        $config['first_link'] = 'İlk';
        $config['last_link'] = 'Son';
        $config['first_tag_open'] = '<li class="page-item">';
        $config['first_tag_close'] = '</li>';
        $config['last_tag_open'] = '<li class="page-item">';
        $config['last_tag_close'] = '</li>';
        $config['prev_tag_open'] = '<li class="page-item">';
        $config['prev_tag_close'] = '</li>';
        $config['next_tag_open'] = '<li class="page-item">';
        $config['next_tag_close'] = '</li>';
        $config['num_tag_open'] = '<li class="page-item">';
        $config['num_tag_close'] = '</li>';
        $config['cur_tag_open'] = '<li class="page-item active"><a>';
        $config['cur_tag_close'] = '</a></li>';
        $this->pagination->initialize($config);

        $items  = $this->ctbc_model->get_records(
            array(
                "lang" => $this->session->userdata("lang")
            ),
            $sayfada,
            $page
        );
        $viewData->links = $this->pagination->create_links();

        /** View'e gönderilecek Değişkenlerin Set Edilmesi.. */
        $viewData->viewFolder = $this->viewFolder;
        $viewData->subViewFolder = "list";
        $viewData->pageName = "Vizyon Misyon";
        $viewData->items = $items;
        $viewData->page = $page;
        $viewData->update_id = $update_id;

        $this->load->view("{$viewData->viewFolder}/{$viewData->subViewFolder}/index", $viewData);
    }

    public function new_form(){

        $viewData = new stdClass();

        /** View'e gönderilecek Değişkenlerin Set Edilmesi.. */
        $viewData->viewFolder = $this->viewFolder;
        $viewData->subViewFolder = "add";
        $viewData->pageName = "CTBC Video Ekle";

        $this->load->view("{$viewData->viewFolder}/{$viewData->subViewFolder}/index", $viewData);

    }

    public function save(){

        $this->load->library("form_validation");

        $this->form_validation->set_rules("title", "Başlık", "required|trim");
        $this->form_validation->set_rules("description", "Açıklama", "required|trim");

        $this->form_validation->set_message(
            array(
                "required"  => "<b>{field}</b> alanı doldurulmalıdır"
            )
        );

        // Form Validation Calistirilir..
        $validate = $this->form_validation->run();

        if($validate){
            if($_FILES["file_url"]["name"] !== ""){
                $dosya_url = convertToSEO(pathinfo($_FILES["file_url"]["name"], PATHINFO_FILENAME) . "-" . time()) . "." . pathinfo($_FILES["file_url"]["name"], PATHINFO_EXTENSION);
                $dosya     = upload_dosya("uploads/$this->viewFolder/dosyalar", $dosya_url);

                if (!$dosya) {
                    $alert = array(
                        "title" => "İşlem Başarısız",
                        "text" => "Dosya yüklenirken bir problem oluştu",
                        "type" => "error"
                    );
                    $this->session->set_flashdata("alert", $alert);
                    redirect(base_url("ctbc/new_form"));
                    die();
                }
            }
            $iframe_code = str_replace(['<p>', '</p>'], '', $this->input->post("youtube_url"));

            // Upload Süreci...
                $data = array(
                    "lang" => "tr",
                    "title" => $this->input->post("title"),
                    "description" => $this->input->post("description"),
                    "youtube_url" => $iframe_code,
                    "file_url" => $dosya_url,
                    "isActive" => 1,
                    "createdAt" => date("Y-m-d H:i:s")
                );
            $insert = $this->ctbc_model->add($data);
            $lastID = $this->db->insert_id();
            $data   = array(
                "lang_id" => $lastID
            );
            $update = $this->ctbc_model->update(array("id" => $lastID), $data);
            if(!$update){
                $alert = array(
                    "title" => "İşlem Başarısız",
                    "text" => "Kayıt güncelleme sırasında bir problem oluştu",
                    "type"  => "error"
                );
                $this->session->set_flashdata("alert", $alert);
                redirect(base_url("ctbc"));
                die();
            }
            if ($insert) {
                $alert = array(
                    "title" => "İşlem Başarılı",
                    "text" => "Kayıt başarılı bir şekilde eklendi",
                    "type" => "success"
                );
            } else {
                $alert = array(
                    "title" => "İşlem Başarısız",
                    "text" => "Kayıt Ekleme sırasında bir problem oluştu",
                    "type" => "error"
                );
            }
            // İşlemin Sonucunu Session'a yazma işlemi...
            $this->session->set_flashdata("alert", $alert);
            redirect(base_url("ctbc"));
            die();

        } else {

            $viewData = new stdClass();

            /** View'e gönderilecek Değişkenlerin Set Edilmesi.. */
            $viewData->viewFolder = $this->viewFolder;
            $viewData->subViewFolder = "add";
            $viewData->form_error = true;

            $this->load->view("{$viewData->viewFolder}/{$viewData->subViewFolder}/index", $viewData);
        }

    }

    public function update_icinde_save($id, $lang, $index)
    {
        $this->load->library("form_validation");

        $this->form_validation->set_rules("title", "Başlık", "required|trim");
        $this->form_validation->set_message(array(
            "required" => "<b>{field}</b> alanı doldurulmalıdır"
        ));
        $validate = $this->form_validation->run();
        if ($validate) {

            if($_FILES["file_url"]["name"] !== ""){
                $dosya_url = convertToSEO(pathinfo($_FILES["file_url"]["name"], PATHINFO_FILENAME) . "-" . time()) . "." . pathinfo($_FILES["file_url"]["name"], PATHINFO_EXTENSION);
                $dosya     = upload_dosya("uploads/$this->viewFolder/dosyalar", $dosya_url);

                if (!$dosya) {
                    $alert = array(
                        "title" => "İşlem Başarısız",
                        "text" => "Dosya yüklenirken bir problem oluştu",
                        "type" => "error"
                    );
                    $this->session->set_flashdata("alert", $alert);
                    redirect(base_url("ctbc/new_form"));
                    die();
                }
            }
            $iframe_code = str_replace(['<p>', '</p>'], '', $this->input->post("youtube_url"));
            // Veritabanına kaydetme
            $insert = $this->ctbc_model->add(array(
                "title" => $this->input->post("title"),
                "description" => $this->input->post("description"),
                "youtube_url" => $iframe_code,
                "file_url" => $dosya_url,
                "rank" => 0,
                "isActive" => 1,
                "keywords" => $this->input->post("keywords"),
                "site_description" => $this->input->post("site_description"),
                "lang" => $lang,
                "lang_id" => $id,
                "createdAt" => date("Y-m-d H:i:s")
            ));
            if ($insert) {
                $alert = array(
                    "title" => "İşlem Başarılı",
                    "text" => "Kayıt başarılı bir şekilde eklendi",
                    "type" => "success"
                );
            } else {
                $alert = array(
                    "title" => "İşlem Başarısız",
                    "text" => "Kayıt ekleme sırasında bir problem oluştu",
                    "type" => "error"
                );
            }
            $this->session->set_flashdata("alert", $alert);
            redirect(base_url("ctbc"));
        } else {
            $viewData                = new stdClass();
            $viewData->viewFolder    = $this->viewFolder;
            $viewData->subViewFolder = "add";
            $viewData->form_error    = true;
            $this->load->view("{$viewData->viewFolder}/{$viewData->subViewFolder}/index", $viewData);
        }
    }

    public function update_form($lang_id){

        $viewData = new stdClass();
        $items    = $this->ctbc_model->get_all(
            array(
                "lang_id" => $lang_id
            )
        );
        $db_langs = $this->lang_model->get_all(
            array(
                "isActive" => 1
            )
        );
        $myArray = array();
        foreach ($db_langs as $index => $db_lang) { //0-tr, 1-en, 2-fr
            for ($i = 0; $i < count($db_langs); $i++) {
                if ($db_lang->lang == @$items[$i]->lang) {
                    $myArray[$index] = $items[$i];
                    break;
                } else {
                    $myArray[$index] = $db_lang;
                }
            }
        }
        $items = $myArray;
        $viewData->viewFolder    = $this->viewFolder;
        $viewData->subViewFolder = "update";
        $viewData->page_title    = "Güncelleme Sayfası";
        $viewData->items         = $items;
        $viewData->db_langs      = $db_langs;
        $viewData->myArray       = $myArray;
        $this->load->view("{$viewData->viewFolder}/{$viewData->subViewFolder}/index", $viewData);
    }

    public function update($ilk_id, $id = "", $lang, $index){
        if (GetKayitVarMiBoolean("ctbc_model", array("id" => $id, "lang" => $lang))) {
        $this->load->library("form_validation");

        $this->form_validation->set_rules("title", "Başlık", "required|trim");
        $this->form_validation->set_rules("description", "Açıklama", "required|trim");

        $this->form_validation->set_message(
            array(
                "required"  => "<b>{field}</b> alanı doldurulmalıdır"
            )
        );

        // Form Validation Calistirilir..
        $validate = $this->form_validation->run();

        if($validate){
            if ($_FILES["file_url"]["name"] != "") {
                $dosya_url = convertToSEO(pathinfo($_FILES["file_url"]["name"], PATHINFO_FILENAME) . "-" . time()) . "." . pathinfo($_FILES["file_url"]["name"], PATHINFO_EXTENSION);
                $dosya     = upload_dosya("uploads/$this->viewFolder/dosyalar", $dosya_url);

                if (!$dosya) {
                    $alert = array(
                        "title" => "İşlem Başarısız",
                        "text" => "Dosya yüklenirken bir problem oluştu",
                        "type" => "error"
                    );
                    $this->session->set_flashdata("alert", $alert);
                    redirect(base_url("ctbc/new_form"));
                    die();
                }


                $iframe_code = str_replace(['<p>', '</p>'], '', $this->input->post("youtube_url"));
                $data = array(
                    "title" => $this->input->post("title"),
                    "description" => $this->input->post("description"),
                    "youtube_url" => $iframe_code,
                    "file_url" => $dosya_url,
                    "createdAt" => date("Y-m-d H:i:s")
                );
            }else{
                $iframe_code = str_replace(['<p>', '</p>'], '', $this->input->post("youtube_url"));
                $data = array(
                    "title" => $this->input->post("title"),
                    "description" => $this->input->post("description"),
                    "youtube_url" => $iframe_code,
                    "createdAt" => date("Y-m-d H:i:s")
                );
            }


            $update = $this->ctbc_model->update(array("id" => $id), $data);

            // TODO Alert sistemi eklenecek...
            if ($update) {

                $alert = array(
                    "title" => "İşlem Başarılı",
                    "text" => "Kayıt başarılı bir şekilde güncellendi",
                    "type" => "success"
                );

            } else {

                $alert = array(
                    "title" => "İşlem Başarısız",
                    "text" => "Kayıt Güncelleme sırasında bir problem oluştu",
                    "type" => "error"
                );
            }

            // İşlemin Sonucunu Session'a yazma işlemi...
            $this->session->set_flashdata("alert", $alert);

            redirect(base_url("ctbc"));

        } else {

            $viewData = new stdClass();

            /** View'e gönderilecek Değişkenlerin Set Edilmesi.. */
            $viewData->viewFolder = $this->viewFolder;
            $viewData->subViewFolder = "update";
            $viewData->form_error = true;

            /** Tablodan Verilerin Getirilmesi.. */
            $viewData->items = $this->ctbc_model->get_all(
                array(
                    "id"    => $id,
                )
            );
            $viewData->db_langs = $this->lang_model->get_all(
                array(
                    "isActive" => 1
                )
            );

            $this->load->view("{$viewData->viewFolder}/{$viewData->subViewFolder}/index", $viewData);
        }
        }else
        {
            $this->update_icinde_save($ilk_id, $lang, $index);
        }

    }

    public function delete($id){

        $delete = $this->ctbc_model->delete(
            array(
                "id"    => $id
            )
        );

        // TODO Alert Sistemi Eklenecek...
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
        redirect(base_url("ctbc"));


    }

    public function isActiveSetter($id){

        if($id){

            $isActive = ($this->input->post("data") === "true") ? 1 : 0;

               $this->ctbc_model->update(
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
