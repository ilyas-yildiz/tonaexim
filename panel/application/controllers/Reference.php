<?php

class Reference extends MY_Controller
{
    public function __construct()
    {

        parent::__construct();

        $this->viewFolder = "reference_v";

        $this->load->model("reference_model");
        $this->load->model("lang_model");
        $this->load->model("common_model");

        if(!get_active_user() || get_active_user()->user_role_id != 1){
            redirect(base_url("../"));
        }

    }

    public function index(){

        $viewData = new stdClass();


        $items = $this->reference_model->get_all(
            array(
                "lang"          => $this->session->userdata("lang")
            ), "rank ASC"
        );


        $viewData->viewFolder = $this->viewFolder;
        $viewData->subViewFolder = "list";
        $viewData->items = $items;
        $viewData->page_title = "Slayt Yönetimi";

        $this->load->view("{$viewData->viewFolder}/{$viewData->subViewFolder}/index", $viewData);
    }

    public function new_form(){

        $viewData = new stdClass();


        $viewData->viewFolder = $this->viewFolder;
        $viewData->subViewFolder = "add";

        $this->load->view("{$viewData->viewFolder}/{$viewData->subViewFolder}/index", $viewData);

    }

    public function save() {
        $this->load->library("form_validation");

        // Dosya seçilip seçilmediğini kontrol edin
        if ($_FILES["img_url"]["name"] == "") {
            $alert = array(
                "title" => "İşlem Başarısız",
                "text" => "Lütfen bir dosya seçiniz",
                "type" => "error"
            );

            $this->session->set_flashdata("alert", $alert);
            redirect(base_url("reference/new_form"));
            die();
        }

        $this->form_validation->set_rules("title", "Başlık", "required|trim");

        $this->form_validation->set_message(array(
            "required" => "<b>{field}</b> alanı doldurulmalıdır"
        ));

        $validate = $this->form_validation->run();

        if ($validate) {
            // Dosya türünü belirleyin
            $file_extension = pathinfo($_FILES["img_url"]["name"], PATHINFO_EXTENSION);
            $allowed_image_types = ["jpg", "jpeg", "png", "gif"];
            $allowed_video_types = ["mp4", "mov", "avi"];

            $media_type = "";

            if (in_array($file_extension, $allowed_image_types)) {
                $media_type = "image";
            } elseif (in_array($file_extension, $allowed_video_types)) {
                $media_type = "video";
            } else {
                $alert = array(
                    "title" => "İşlem Başarısız",
                    "text" => "Geçersiz dosya türü. Lütfen bir resim veya video yükleyin.",
                    "type" => "error"
                );

                $this->session->set_flashdata("alert", $alert);
                redirect(base_url("reference/new_form"));
                die();
            }

            // Dosya yükleme işlemi
            $file_name = convertToSEO(pathinfo($_FILES["img_url"]["name"], PATHINFO_FILENAME)) . "." . $file_extension;
            $upload_path = "uploads/$this->viewFolder";

            if ($media_type === "image") {

                $image_600x455 = upload_picture($_FILES["img_url"]["tmp_name"], "uploads/$this->viewFolder",600,455, $file_name);
                $image_133x46 = upload_picture($_FILES["img_url"]["tmp_name"], "uploads/$this->viewFolder",133,46, $file_name);
                $image_128x128 = upload_picture($_FILES["img_url"]["tmp_name"], "uploads/$this->viewFolder",128,128, $file_name);
                if(!$image_600x455 && !$image_133x46 && !$image_128x128){
                    $alert = array(
                        "title" => "İşlem Başarısız",
                        "text" => "Görsel yüklenirken bir problem oluştu",
                        "type" => "error"
                    );

                    $this->session->set_flashdata("alert", $alert);
                    redirect(base_url("reference/new_form"));
                    die();
                }
            } else {
                $video_upload = move_uploaded_file($_FILES["img_url"]["tmp_name"], "$upload_path/videos/$file_name");

                if (!$video_upload) {
                    $alert = array(
                        "title" => "İşlem Başarısız",
                        "text" => "Video yüklenirken bir problem oluştu",
                        "type" => "error"
                    );

                    $this->session->set_flashdata("alert", $alert);
                    redirect(base_url("reference/new_form"));
                    die();
                }
            }

            // Veritabanına kaydetme
            $insert = $this->reference_model->add(array(
                "title" => $this->input->post("title"),
                "external_link"  => $this->input->post("external_link"),
                "url" => convertToSEO($this->input->post("title")),
                "img_url" => $file_name,
                "media_type" => $media_type,
                "rank" => 0,
                "isActive" => 1,
                "keywords" => $this->input->post("keywords"),
                "site_description" => $this->input->post("site_description"),
                "lang" => "tr",
                "createdAt" => date("Y-m-d H:i:s")
            ));

            if ($insert) {
                $last_row = $this->common_model->last_row("references");
                $this->reference_model->update(array(
                    "id" => $last_row->id),
                    array(
                        "id" => $last_row->id
                    )
                );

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
            redirect(base_url("reference"));
        } else {
            $viewData = new stdClass();
            $viewData->viewFolder = $this->viewFolder;
            $viewData->subViewFolder = "add";
            $viewData->form_error = true;

            $this->load->view("{$viewData->viewFolder}/{$viewData->subViewFolder}/index", $viewData);
        }
    }


    public function update_icinde_save($id, $lang, $index){

        $this->load->library("form_validation");

        if($_FILES["img_url"]["name"] == ""){
            $alert = array(
                "title" => "İşlem Başarısız",
                "text" => "Lütfen bir görsel seçiniz",
                "type"  => "error"
            );
            $this->session->set_flashdata("alert", $alert);
            redirect(base_url("reference/new_form"));
            die();
        }

        $this->form_validation->set_rules("title", "Başlık", "required|trim");

        $this->form_validation->set_message(
            array(
                "required"  => "<b>{field}</b> alanı doldurulmalıdır"
            )
        );

        $validate = $this->form_validation->run();

        if($validate){

            $file_name = convertToSEO(pathinfo($_FILES["img_url"]["name"], PATHINFO_FILENAME)) . "." . pathinfo($_FILES["img_url"]["name"], PATHINFO_EXTENSION);

            $image_600x455 = upload_picture($_FILES["img_url"]["tmp_name"], "uploads/$this->viewFolder",600,455, $file_name);
            $image_133x46 = upload_picture($_FILES["img_url"]["tmp_name"], "uploads/$this->viewFolder",133,46, $file_name);
            $image_128x128 = upload_picture($_FILES["img_url"]["tmp_name"], "uploads/$this->viewFolder",128,128, $file_name);
            if($image_600x455 && $image_133x46 && $image_128x128){
                $media_type = GetOneCell("reference", array("lang_id" => $id), "media_type");

                $insert = $this->reference_model->add(
                    array(
                        "title"             => $this->input->post("title"),
                        "external_link"     => $this->input->post("external_link"),
                        "img_url"           => $file_name,
                        "media_type"        => $media_type,
                        "allowButton"       => ($this->input->post("allowButton") == "on") ? 1 : 0,
                        "button_url"        => $this->input->post("button_url"),
                        "rank"              => 0,
                        "isActive"          => 1,
                        "keywords"              => $this->input->post("keywords"),
                        "site_description"      => $this->input->post("site_description"),
                        "lang"                  => $lang,
                        "lang_id"               => $id,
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

            } else {

                $alert = array(
                    "title" => "İşlem Başarısız",
                    "text" => "Görsel yüklenirken bir problem oluştu",
                    "type"  => "error"
                );

                $this->session->set_flashdata("alert", $alert);

                redirect(base_url("reference/new_form"));

                die();

            }


            $this->session->set_flashdata("alert", $alert);

            redirect(base_url("reference"));

        } else {
            $viewData = new stdClass();
            $viewData->viewFolder               = $this->viewFolder;
            $viewData->subViewFolder            = "update";
            $viewData->form_error[$index]       = true; //yeni eklenmeye çalışılan dile ait içerikle varolan içeriğin form_error bilgisi çakışmasın diye 2 yaptım. çünkü 2 dil varken 2 form'da aynı update sayfasında yer alıyor.
            $viewData->items = $this->reference_model->get_all(
                array(
                    "lang_id" => $id
                )
            );
            $viewData->db_langs = $this->lang_model->get_all(
                array(
                    "isActive" => 1
                )
            );
            $this->load->view("{$viewData->viewFolder}/{$viewData->subViewFolder}/index", $viewData);
        }
    }

    public function update_form($id){
        $viewData = new stdClass();
        $item = $this->reference_model->get(
            array(
                "id" => $id
            )
        );

        $viewData->viewFolder = $this->viewFolder;
        $viewData->subViewFolder = "update";
        $viewData->page_title = "Güncelleme Sayfası";
        $viewData->item = $item;

        $this->load->view("{$viewData->viewFolder}/{$viewData->subViewFolder}/index", $viewData);


    }

    public function update($id){

            $this->load->library("form_validation");

            $this->form_validation->set_rules("title", "Başlık", "required|trim");

            $this->form_validation->set_message(
                array(
                    "required"  => "<b>{field}</b> alanı doldurulmalıdır"
                )
            );


            $validate = $this->form_validation->run();

            if($validate){

                // Upload Süreci...
                if($_FILES["img_url"]["name"] !== "") {

                    $file_name = convertToSEO(pathinfo($_FILES["img_url"]["name"], PATHINFO_FILENAME)) . "." . pathinfo($_FILES["img_url"]["name"], PATHINFO_EXTENSION);

                    $image_600x455 = upload_picture($_FILES["img_url"]["tmp_name"], "uploads/$this->viewFolder",600,455, $file_name);
                    $image_133x46 = upload_picture($_FILES["img_url"]["tmp_name"], "uploads/$this->viewFolder",133,46, $file_name);
                    $image_128x128 = upload_picture($_FILES["img_url"]["tmp_name"], "uploads/$this->viewFolder",128,128, $file_name);
                    if($image_600x455 && $image_133x46 && $image_128x128){
                        $data = array(
                            "title"                 => $this->input->post("title"),
                            "external_link"         => $this->input->post("external_link"),
                            "img_url"               => $file_name,
                            "keywords"              => $this->input->post("keywords"),
                            "site_description"      => $this->input->post("site_description"),
                        );

                    } else {

                        $alert = array(
                            "title" => "İşlem Başarısız",
                            "text" => "Görsel yüklenirken bir problem oluştu",
                            "type" => "error"
                        );

                        $this->session->set_flashdata("alert", $alert);

                        redirect(base_url("reference/update_form/$id"));

                        die();

                    }

                } else {

                    $data = array(
                        "title"                 => $this->input->post("title"),
                        "external_link"         => $this->input->post("external_link"),
                        "keywords"              => $this->input->post("keywords"),
                        "site_description"      => $this->input->post("site_description"),
                    );

                }

                $update = $this->reference_model->update(array("id" => $id), $data);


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

                redirect(base_url("reference"));

            } else {

                $viewData = new stdClass();

                $viewData->viewFolder = $this->viewFolder;
                $viewData->subViewFolder = "update";
                $viewData->page_title = "Güncelleme Sayfası";
                $viewData->form_error      = true;

                $viewData->item = $this->reference_model->get(
                    array(
                        "id" => $id
                    )
                );


                $this->load->view("{$viewData->viewFolder}/{$viewData->subViewFolder}/index", $viewData);
            }

    }

    public function delete($id){

        $delete = $this->reference_model->delete(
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
        redirect(base_url("reference"));


    }

    public function isActiveSetter($id){

        if($id){

            $isActive = ($this->input->post("data") === "true") ? 1 : 0;

            $this->reference_model->update(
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
            $this->reference_model->update(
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
