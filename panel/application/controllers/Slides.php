<?php

class Slides extends MY_Controller
{
    public function __construct()
    {

        parent::__construct();

        $this->viewFolder = "slides_v";

        $this->load->model("slide_model");
        $this->load->model("lang_model");
        $this->load->model("common_model");

        if(!get_active_user() || get_active_user()->user_role_id != 1){
            redirect(base_url("../"));
        }

    }

    public function index(){

        $viewData = new stdClass();


        $items = $this->slide_model->get_all(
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
            redirect(base_url("slides/new_form"));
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
                redirect(base_url("slides/new_form"));
                die();
            }

            // Dosya yükleme işlemi
            $file_name = convertToSEO(pathinfo($_FILES["img_url"]["name"], PATHINFO_FILENAME)) . "." . $file_extension;
            $upload_path = "uploads/$this->viewFolder";

            if ($media_type === "image") {
                $image_1960x938 = upload_picture($_FILES["img_url"]["tmp_name"], $upload_path, 1960, 938, $file_name);
                $image_128x128 = upload_picture($_FILES["img_url"]["tmp_name"], $upload_path, 128, 128, $file_name);

                if (!$image_1960x938 || !$image_128x128) {
                    $alert = array(
                        "title" => "İşlem Başarısız",
                        "text" => "Görsel yüklenirken bir problem oluştu",
                        "type" => "error"
                    );

                    $this->session->set_flashdata("alert", $alert);
                    redirect(base_url("slides/new_form"));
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
                    redirect(base_url("slides/new_form"));
                    die();
                }
            }

            // Veritabanına kaydetme
            $insert = $this->slide_model->add(array(
                "title" => $this->input->post("title"),
                "sub_title" => $this->input->post("sub_title"),
                "img_url" => $file_name,
                "media_type" => $media_type,
                "rank" => 0,
                "isActive" => 1,
                "keywords" => $this->input->post("keywords"),
                "site_description" => $this->input->post("site_description"),
                "lang" => $this->session->userdata("lang"),
                "createdAt" => date("Y-m-d H:i:s")
            ));

            if ($insert) {
                $last_row = $this->common_model->last_row("slides");
                $this->slide_model->update(array(
                    "id" => $last_row->id),
                    array(
                        "lang_id" => $last_row->id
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
            redirect(base_url("slides"));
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
            redirect(base_url("slides/new_form"));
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
                redirect(base_url("slides/new_form"));
                die();
            }
            // Dosya yükleme işlemi
            $file_name = convertToSEO(pathinfo($_FILES["img_url"]["name"], PATHINFO_FILENAME)) . "." . $file_extension;
            $upload_path = "uploads/$this->viewFolder";

            if ($media_type === "image") {
                $image_1960x938 = upload_picture($_FILES["img_url"]["tmp_name"], $upload_path, 1960, 938, $file_name);
                $image_128x128 = upload_picture($_FILES["img_url"]["tmp_name"], $upload_path, 128, 128, $file_name);

                if (!$image_1960x938 || !$image_128x128) {
                    $alert = array(
                        "title" => "İşlem Başarısız",
                        "text" => "Görsel yüklenirken bir problem oluştu",
                        "type" => "error"
                    );

                    $this->session->set_flashdata("alert", $alert);
                    redirect(base_url("slides/new_form"));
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
                    redirect(base_url("slides/new_form"));
                    die();
                }
            }

              $insert = $this->slide_model->add(
                    array(
                        "title"             => $this->input->post("title"),
                        "sub_title" => $this->input->post("sub_title"),
                        "img_url"           => $file_name,
                        "media_type"        => $media_type,
                        "rank"              => 0,
                        "isActive"          => 1,
                        "keywords"          => $this->input->post("keywords"),
                        "site_description"  => $this->input->post("site_description"),
                        "lang"              => $lang,
                        "lang_id"           => $id,
                        "createdAt"         => date("Y-m-d H:i:s")
                    )
                );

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

            redirect(base_url("slides"));

        } else {
            $viewData = new stdClass();
            $viewData->viewFolder               = $this->viewFolder;
            $viewData->subViewFolder            = "update";
            $viewData->form_error[$index]       = true; //yeni eklenmeye çalışılan dile ait içerikle varolan içeriğin form_error bilgisi çakışmasın diye 2 yaptım. çünkü 2 dil varken 2 form'da aynı update sayfasında yer alıyor.
            $viewData->items = $this->slide_model->get_all(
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

    public function update_form($lang_id){
        $viewData = new stdClass();
        $items = $this->slide_model->get_all(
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
        foreach($db_langs as $index => $db_lang){ //0-tr, 1-en, 2-fr
            for ($i=0;$i<count($db_langs);$i++){
                if($db_lang->lang == @$items[$i]->lang){
                    $myArray[$index] = $items[$i];
                    break;
                }else{
                    $myArray[$index] =   $db_lang;
                }
            }

        }
        $items = $myArray;


        $viewData->viewFolder = $this->viewFolder;
        $viewData->subViewFolder = "update";
        $viewData->page_title = "Güncelleme Sayfası";
        $viewData->items = $items;
        $viewData->db_langs = $db_langs;
        $viewData->myArray = $myArray;

        $this->load->view("{$viewData->viewFolder}/{$viewData->subViewFolder}/index", $viewData);


    }

    public function update($ilk_id, $id = "", $lang, $index) {

        if (GetKayitVarMiBoolean("Slide_model", array("id" => $id, "lang" => $lang))) {

            $this->load->library("form_validation");

            $this->form_validation->set_rules("title", "Başlık", "required|trim");

            $this->form_validation->set_message(
                array(
                    "required" => "<b>{field}</b> alanı doldurulmalıdır"
                )
            );

            $validate = $this->form_validation->run();

            if ($validate) {

                // Dosya yükleme süreci
                if ($_FILES["img_url"]["name"] !== "") {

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
                        redirect(base_url("slides/update_form/$ilk_id"));
                        die();
                    }

                    $file_name = convertToSEO(pathinfo($_FILES["img_url"]["name"], PATHINFO_FILENAME)) . "." . $file_extension;
                    $upload_path = "uploads/$this->viewFolder";

                    if ($media_type === "image") {
                        $image_1960x938 = upload_picture($_FILES["img_url"]["tmp_name"], $upload_path, 1960, 938, $file_name);
                        $image_128x128 = upload_picture($_FILES["img_url"]["tmp_name"], $upload_path, 128, 128, $file_name);

                        if (!$image_1960x938 || !$image_128x128) {
                            $alert = array(
                                "title" => "İşlem Başarısız",
                                "text" => "Görsel yüklenirken bir problem oluştu",
                                "type" => "error"
                            );

                            $this->session->set_flashdata("alert", $alert);
                            redirect(base_url("slides/update_form/$ilk_id"));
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
                            redirect(base_url("slides/update_form/$ilk_id"));
                            die();
                        }
                    }

                    $data = array(
                        "title" => $this->input->post("title"),
                        "sub_title" => $this->input->post("sub_title"),
                        "img_url" => $file_name,
                        "media_type" => $media_type,
                        "keywords" => $this->input->post("keywords"),
                        "site_description" => $this->input->post("site_description"),
                        "lang" => $lang,
                        "lang_id" => $ilk_id,
                    );

                } else {
                    // Dosya yüklenmediyse sadece diğer alanları güncelle
                    $data = array(
                        "title" => $this->input->post("title"),
                        "sub_title" => $this->input->post("sub_title"),
                        "keywords" => $this->input->post("keywords"),
                        "site_description" => $this->input->post("site_description"),
                        "lang" => $lang,
                        "lang_id" => $ilk_id,
                    );
                }

                $update = $this->slide_model->update(array("id" => $id), $data);

                if ($update) {
                    $alert = array(
                        "title" => "İşlem Başarılı",
                        "text" => "Kayıt başarılı bir şekilde güncellendi",
                        "type" => "success"
                    );
                } else {
                    $alert = array(
                        "title" => "İşlem Başarısız",
                        "text" => "Kayıt güncelleme sırasında bir problem oluştu",
                        "type" => "error"
                    );
                }

                $this->session->set_flashdata("alert", $alert);
                redirect(base_url("slides"));

            } else {
                $viewData = new stdClass();
                $viewData->viewFolder = $this->viewFolder;
                $viewData->subViewFolder = "update";
                $viewData->page_title = "Güncelleme Sayfası";
                $viewData->form_error[$index] = true;

                $viewData->items = $this->slide_model->get_all(
                    array(
                        "lang_id" => $ilk_id
                    )
                );

                $viewData->db_langs = $this->lang_model->get_all(
                    array(
                        "isActive" => 1
                    )
                );

                $this->load->view("{$viewData->viewFolder}/{$viewData->subViewFolder}/index", $viewData);
            }
        } else {
            $this->update_icinde_save($ilk_id, $lang, $index);
        }
    }

    public function delete($id){

        $delete = $this->slide_model->delete(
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
        redirect(base_url("slides"));


    }

    public function isActiveSetter($id){

        if($id){

            $isActive = ($this->input->post("data") === "true") ? 1 : 0;

            $this->slide_model->update(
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
            $this->slide_model->update(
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
