<?php

class Home extends MY_Controller
{
    public function __construct()
    {

        parent::__construct();

        $this->viewFolder = "home_v";

        $this->load->model("home_model");

        if(!get_active_user() || get_active_user()->user_role_id != 1){
            redirect(base_url("../"));
        }
    }

    public function index(){

        $viewData = new stdClass();


        $items = $this->home_model->get_all(
            array(
                "lang" => $this->session->userdata("lang")
            ), "rank ASC"
        );


        $viewData->viewFolder = $this->viewFolder;
        $viewData->subViewFolder = "list";
        $viewData->items = $items;
        $viewData->page_title = "Haberler";

        $this->load->view("{$viewData->viewFolder}/{$viewData->subViewFolder}/index", $viewData);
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

        $home_type = $this->input->post("home_type");

        if($home_type == "image"){

            if($_FILES["img_url"]["name"] == ""){

                $alert = array(
                    "title" => "İşlem Başarısız",
                    "text" => "Lütfen bir görsel seçiniz",
                    "type"  => "error"
                );


                $this->session->set_flashdata("alert", $alert);

                redirect(base_url("home/new_form"));

                die();
            }


        } else if($home_type == "video"){

            $this->form_validation->set_rules("video_url", "Video URL", "required|trim");

        }

        $this->form_validation->set_rules("title", "Başlık", "required|trim");

        $this->form_validation->set_message(
            array(
                "required"  => "<b>{field}</b> alanı doldurulmalıdır"
            )
        );


        $validate = $this->form_validation->run();

        if($validate){

            if($home_type == "image"){

                // Upload Süreci...

                $file_name = convertToSEO(pathinfo($_FILES["img_url"]["name"], PATHINFO_FILENAME)) . "." . pathinfo($_FILES["img_url"]["name"], PATHINFO_EXTENSION);

                $image_1920x1280 = upload_picture($_FILES["img_url"]["tmp_name"], "uploads/$this->viewFolder",1920,1280, $file_name);
                $image_730x411 = upload_picture($_FILES["img_url"]["tmp_name"], "uploads/$this->viewFolder",730,411, $file_name);
                $image_80x80 = upload_picture($_FILES["img_url"]["tmp_name"], "uploads/$this->viewFolder",80,80, $file_name);

                if($image_1920x1280 && $image_730x411 && $image_80x80){

                    $data = array(
                        "title"         => $this->input->post("title"),
                        "description"   => $this->input->post("description"),
                        "url"           => convertToSEO($this->input->post("title")),
                        "home_type"     => $home_type,
                        "img_url"       => $file_name,
                        "video_url"     => "#",
                        "rank"          => 0,
                        "keywords"              => $this->input->post("keywords"),
                        "site_description"      => $this->input->post("site_description"),
                        "lang"          => $this->session->userdata("lang"),
                        "isActive"      => 1,
                        "createdAt"     => date("Y-m-d H:i:s")
                    );

                } else {

                    $alert = array(
                        "title" => "İşlem Başarısız",
                        "text" => "Görsel yüklenirken bir problem oluştu",
                        "type"  => "error"
                    );

                    $this->session->set_flashdata("alert", $alert);

                    redirect(base_url("home/new_form"));

                    die();

                }

            } else if($home_type == "video"){

                $data = array(
                    "title"         => $this->input->post("title"),
                    "description"   => $this->input->post("description"),
                    "url"           => convertToSEO($this->input->post("title")),
                    "home_type"     => $home_type,
                    "img_url"       => "#",
                    "video_url"     => $this->input->post("video_url"),
                    "rank"          => 0,
                    "keywords"              => $this->input->post("keywords"),
                    "site_description"      => $this->input->post("site_description"),
                    "lang"          => $this->session->userdata("lang"),
                    "isActive"      => 1,
                    "createdAt"     => date("Y-m-d H:i:s")
                );

            }

            $insert = $this->home_model->add($data);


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

            redirect(base_url("home"));

        } else {

            $viewData = new stdClass();


            $viewData->viewFolder = $this->viewFolder;
            $viewData->subViewFolder = "add";
            $viewData->form_error = true;
            $viewData->home_type = $home_type;

            $this->load->view("{$viewData->viewFolder}/{$viewData->subViewFolder}/index", $viewData);
        }

    }

    public function update_form($id){

        $viewData = new stdClass();


        $item = $this->home_model->get(
            array(
                "id"    => $id,
            )
        );
        

        $viewData->viewFolder = $this->viewFolder;
        $viewData->subViewFolder = "update"; $viewData->page_title = "Güncelleme Sayfası";
        $viewData->item = $item;

        $this->load->view("{$viewData->viewFolder}/{$viewData->subViewFolder}/index", $viewData);


    }

    public function update($id){

        $this->load->library("form_validation");

        // Kurallar yazilir..

        $home_type = $this->input->post("home_type");

        if($home_type == "video"){

            $this->form_validation->set_rules("video_url", "Video URL", "required|trim");

        }

        $this->form_validation->set_rules("title", "Başlık", "required|trim");

        $this->form_validation->set_message(
            array(
                "required"  => "<b>{field}</b> alanı doldurulmalıdır"
            )
        );


        $validate = $this->form_validation->run();

        if($validate){

            if($home_type == "image"){

                // Upload Süreci...


                if($_FILES["img_url"]["name"] !== "") {

                    $file_name = convertToSEO(pathinfo($_FILES["img_url"]["name"], PATHINFO_FILENAME)) . "." . pathinfo($_FILES["img_url"]["name"], PATHINFO_EXTENSION);

                    $image_1920x1280 = upload_picture($_FILES["img_url"]["tmp_name"], "uploads/$this->viewFolder",1920,1280, $file_name);
                    $image_730x411 = upload_picture($_FILES["img_url"]["tmp_name"], "uploads/$this->viewFolder",730,411, $file_name);
                    $image_80x80 = upload_picture($_FILES["img_url"]["tmp_name"], "uploads/$this->viewFolder",80,80, $file_name);

                    if($image_1920x1280 && $image_730x411 && $image_80x80){

                        $data = array(
                            "title" => $this->input->post("title"),
                            "description" => $this->input->post("description"),
                            "url" => convertToSEO($this->input->post("title")),
                            "home_type" => $home_type,
                            "img_url" => $file_name,
                            "video_url" => "#",
                            "lang"          => $this->session->userdata("lang")
                        );

                    } else {

                        $alert = array(
                            "title" => "İşlem Başarısız",
                            "text" => "Görsel yüklenirken bir problem oluştu",
                            "type" => "error"
                        );

                        $this->session->set_flashdata("alert", $alert);

                        redirect(base_url("home/update_form/$id"));

                        die();

                    }

                } else {

                    $data = array(
                        "title"         => $this->input->post("title"),
                        "description"   => $this->input->post("description"),
                        "url"           => convertToSEO($this->input->post("title")),
                        "lang"          => $this->session->userdata("lang")
                    );

                }

            } else if($home_type == "video"){

                $data = array(
                    "title"         => $this->input->post("title"),
                    "description"   => $this->input->post("description"),
                    "url"           => convertToSEO($this->input->post("title")),
                    "home_type"     => $home_type,
                    "img_url"       => "#",
                    "video_url"     => $this->input->post("video_url"),
                    "lang"          => $this->session->userdata("lang")
                );

            }

            $update = $this->home_model->update(array("id" => $id), $data);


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

            redirect(base_url("home"));

        } else {

            $viewData = new stdClass();


            $viewData->viewFolder = $this->viewFolder;
            $viewData->subViewFolder = "update"; $viewData->page_title = "Güncelleme Sayfası";
            $viewData->form_error = true;
            $viewData->home_type = $home_type;


            $viewData->item = $this->home_model->get(
                array(
                    "id"    => $id,
                )
            );

            $this->load->view("{$viewData->viewFolder}/{$viewData->subViewFolder}/index", $viewData);
        }

    }

    public function delete($id){

        $delete = $this->home_model->delete(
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
        redirect(base_url("home"));


    }

    public function isActiveSetter($id){

        if($id){

            $isActive = ($this->input->post("data") === "true") ? 1 : 0;

            $this->home_model->update(
                array(
                    "id"    => $id
                ),
                array(
                    "isActive"  => $isActive
                )
            );
        }
    }

    public function rankSetter(){


        $data = $this->input->post("data");

        parse_str($data, $order);

        $items = $order["ord"];

        foreach ($items as $rank => $id){

            $this->home_model->update(
                array(
                    "id"        => $id,
                    "rank !="   => $rank
                ),
                array(
                    "rank"      => $rank
                )
            );

        }

    }


}
