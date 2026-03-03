<?php

class Galleries extends MY_Controller
{
    public function __construct()
    {

        parent::__construct();

        $this->viewFolder = "galleries_v";

        $this->load->model("gallery_model");
        $this->load->model("image_model");
        $this->load->model("lang_model");

        if(!get_active_user() || get_active_user()->user_role_id != 1){
            redirect(base_url("../"));
        }
    }

    public function index(){

        $viewData = new stdClass();


        $items = $this->gallery_model->get_all(
            array(
                "lang"          => $this->session->userdata("lang")
            ), "rank ASC"
        );


        $viewData->viewFolder = $this->viewFolder;
        $viewData->subViewFolder = "list";
        $viewData->items = $items;
        $viewData->page_title = "Galeriler";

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
        $this->form_validation->set_rules("title", "Galeri Adı", "required|trim");

        $this->form_validation->set_message(
            array(
                "required"  => "<b>{field}</b> alanı doldurulmalıdır"
            )
        );

        $validate = $this->form_validation->run();

        if($validate){

            $folder_name  = convertToSEO($this->input->post('title'));
            $path         = "uploads/$this->viewFolder/images/$folder_name";

            if(!is_dir($path)){
                if(!@mkdir($path, 0777, true)){
                    $err = error_get_last();
                    $alert = array(
                        "title" => "İşlem Başarısız",
                        "text" => "Galeri Üretilirken problem oluştu. Hata: " . ($err['message'] ?? 'Yetki Hatası'),
                        "type"  => "error"
                    );


                    $this->session->set_flashdata("alert", $alert);

                    redirect(base_url("galleries"));
                    die();
                }
            }


            $insert = $this->gallery_model->add(
                array(
                    "title"                 => $this->input->post("title"),
                    "gallery_type"          => $this->input->post("gallery_type"),
                    "url"                   => convertToSEO($this->input->post("title")),
                    "folder_name"           => $folder_name,
                    "keywords"              => $this->input->post("keywords"),
                    "site_description"      => $this->input->post("site_description"),
                    "lang"                  => $this->session->userdata("lang"),
                    "rank"                  => 0,
                    "isActive"              => 1,
                    "createdAt"             => date("Y-m-d H:i:s")
                )
            );

            $lastID = $this->db->insert_id();
            $data = array(
                "lang_id"         => $lastID
            );

            $update = $this->gallery_model->update(array("id" => $lastID), $data);

            if($update){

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

            redirect(base_url("galleries"));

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

        $this->form_validation->set_rules("title", "Hastanenin Adı", "required|trim");

        $this->form_validation->set_message(
            array(
                "required"  => "<b>{field}</b> alanı doldurulmalıdır"
            )
        );


        $validate = $this->form_validation->run();

        if($validate){
            $folder_name = $this->gallery_model->get(array("isActive" => 1, "id" => $id));
            $path         = "uploads/$this->viewFolder/images/".$folder_name->folder_name."_".$lang;
                if(!mkdir($path, 0755)){

                    $alert = array(
                        "title" => "İşlem Başarısız",
                        "text" => "Galeri Üretilirken problem oluştu. (Yetki Hatası)",
                        "type"  => "error"
                    );


                    $this->session->set_flashdata("alert", $alert);

                    redirect(base_url("galleries"));
                    die();
                }

            $data = array(
                "title"                 => $this->input->post("title"),
                "url"                   => convertToSEO($this->input->post("title")),
                "gallery_type"          => "image",
                "folder_name"           => $folder_name->folder_name.'_'.$lang,
                "lang"                  => $lang,
                "lang_id"               => $id,
                "rank"                  => 0,
                "isActive"              => 1,
                "createdAt"             => date("Y-m-d H:i:s")
            );


            $insert = $this->gallery_model->add($data);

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

            redirect(base_url("galleries"));

        } else {
            $viewData = new stdClass();
            $viewData->viewFolder               = $this->viewFolder;
            $viewData->subViewFolder            = "update";
            $viewData->form_error[$index]       = true; //yeni eklenmeye çalışılan dile ait içerikle varolan içeriğin form_error bilgisi çakışmasın diye 2 yaptım. çünkü 2 dil varken 2 form'da aynı update sayfasında yer alıyor.
            $viewData->items = $this->gallery_model->get_all(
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


        $items = $this->gallery_model->get_all(
            array(
                "lang_id"    => $lang_id,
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

        $viewData->viewFolder = $this->viewFolder;
        $viewData->subViewFolder = "update";
        $viewData->page_title = "Güncelleme Sayfası";
        $viewData->items = $items;
        $viewData->db_langs = $db_langs;

        $this->load->view("{$viewData->viewFolder}/{$viewData->subViewFolder}/index", $viewData);


    }

    public function update($ilk_id, $id = "", $lang, $index){
        if (GetKayitVarMiBoolean("gallery_model", array("id" => $id, "lang" => $lang))) {
        $this->load->library("form_validation");
        // Kurallar yazilir..
        $this->form_validation->set_rules("title", "Galeri Adı", "required|trim");
        $this->form_validation->set_message(
            array(
                "required" => "<b>{field}</b> alanı doldurulmalıdır"
            )
        );
        $validate = $this->form_validation->run();
        if ($validate) {

            $update = $this->gallery_model->update(
                array(
                    "id" => $id
                ),
                array(
                    "title" => $this->input->post("title"),
                    "url" => convertToSEO($this->input->post("title")),
                    "keywords" => $this->input->post("keywords"),
                    "site_description" => $this->input->post("site_description"),
                    "lang" => $this->session->userdata("lang")
                )
            );
            if ($update) {
                $alert = array(
                    "title" => "İşlem Başarılı",
                    "text" => "Kayıt başarılı bir şekilde güncellendi",
                    "type" => "success"
                );
            } else {
                $alert = array(
                    "title" => "İşlem Başarısız",
                    "text" => "Güncelleme sırasında bir problem oluştu",
                    "type" => "error"
                );
            }
            $this->session->set_flashdata("alert", $alert);
            redirect(base_url("galleries"));
        } else {
            $viewData = new stdClass();
            $items = $this->gallery_model->get_all(
                array(
                    "id" => $id,
                )
            );
            $viewData->viewFolder       = $this->viewFolder;
            $viewData->subViewFolder    = "update";
            $viewData->page_title       = "Güncelleme Sayfası";
            $viewData->form_error       = true;
            $viewData->items            = $items;
            $this->load->view("{$viewData->viewFolder}/{$viewData->subViewFolder}/index", $viewData);
        }
    }else{
            $this->update_icinde_save($ilk_id, $lang, $index);
        }
    }

    public function delete($id){


        $gallery = $this->gallery_model->get(
            array(
                "id"    => $id
            )
        );

        if($gallery){


            if($gallery->gallery_type != "video"){

                if($gallery->gallery_type == "image")
                    $path = "uploads/$this->viewFolder/images/$gallery->folder_name";
                else if($gallery->gallery_type == "file")
                    $path = "uploads/$this->viewFolder/files/$gallery->folder_name";

                $delete_folder = rrmdir($path);

                if(!$delete_folder){

                    $alert = array(
                        "title" => "İşlem Başarısız",
                        "text" => "Kayıt silme sırasında bir problem oluştu",
                        "type"  => "error"
                    );

                    $this->session->set_flashdata("alert", $alert);
                    redirect(base_url("galleries"));

                    die();
                }

            }

            $delete = $this->gallery_model->delete(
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
                    "title" => "İşlem Başarısız",
                    "text" => "Kayıt silme sırasında bir problem oluştu",
                    "type"  => "error"
                );


            }

            $this->session->set_flashdata("alert", $alert);
            redirect(base_url("galleries"));

        }
    }

    public function isActiveSetter($id){

        if($id){

            $isActive = ($this->input->post("data") === "true") ? 1 : 0;

            $this->gallery_model->update(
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

            $this->gallery_model->update(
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

    /************* Galeri Elemanları için Kullanılan Metotlar ********/

    public function upload_form($id){

        $viewData = new stdClass();


        $viewData->viewFolder = $this->viewFolder;
        $viewData->subViewFolder = "image";

        $item = $this->gallery_model->get(
            array(
                "id"    => $id
            )
        );

        $viewData->item = $item;

        if($item->gallery_type == "image"){

            $viewData->items = $this->image_model->get_all(
                array(
                    "gallery_id"    => $id
                ), "rank ASC"
            );

            $viewData->folder_name = $item->folder_name;

        } else if($item->gallery_type == "file"){

            $viewData->items = $this->file_model->get_all(
                array(
                    "gallery_id"    => $id
                ), "rank ASC"
            );


        } else {

            $viewData->items = $this->video_model->get_all(
                array(
                    "gallery_id"    => $id
                ), "rank ASC"
            );

        }

        $viewData->gallery_type = $item->gallery_type;

        $this->load->view("{$viewData->viewFolder}/{$viewData->subViewFolder}/index", $viewData);

    }

    public function video_form($id){

        $viewData = new stdClass();

        $viewData->viewFolder = $this->viewFolder;
        $viewData->subViewFolder = "video_update";

        $item = $this->gallery_model->get(
            array(
                "id"    => $id
            )
        );

        $viewData->item = $item;

        if($item->gallery_type == "image"){

            $viewData->items = $this->image_model->get_all(
                array(
                    "gallery_id"    => $id
                ), "rank ASC"
            );

            $viewData->folder_name = $item->folder_name;

        } else if($item->gallery_type == "file"){

            $viewData->items = $this->file_model->get_all(
                array(
                    "gallery_id"    => $id
                ), "rank ASC"
            );


        } else {

            $viewData->items = $this->video_model->get_all(
                array(
                    "gallery_id"    => $id
                ), "rank ASC"
            );

        }

        $viewData->gallery_type = $item->gallery_type;

        $this->load->view("{$viewData->viewFolder}/{$viewData->subViewFolder}/index", $viewData);

    }

    public function video_upload($gallery_id){
        if ($_FILES["cover_img"]["name"] == "") {
            $alert = array(
                "title" => "İşlem Başarısız",
                "text" => "Lütfen bir görsel seçiniz",
                "type" => "error"
            );
            $this->session->set_flashdata("alert", $alert);
            redirect(base_url("galleries/video_form/$gallery_id"));
            die();
        }

            if (!empty(array_filter($this->input->post('youtube_url')))) { //array_filter ile boş olan elemanları siliyoruz.
                foreach (array_filter($this->input->post('youtube_url')) as $youtube_url_row) {
                    $update = $this->video_model->add(
                        array(
                            "gallery_id" => $gallery_id,
                            "url" => $youtube_url_row,
                            "rank" => 0,
                            "isActive" => 1,
                            "createdAt" => date("Y-m-d H:i:s"),
                            "lang" => "tr"
                        )
                    );
                }
                $folder_name = GetOneCell("galleries", array('id' => $gallery_id), "folder_name");
                $file_name      = convertToSEO(pathinfo($_FILES["cover_img"]["name"], PATHINFO_FILENAME) . "-" . time()) . "." . pathinfo($_FILES["cover_img"]["name"], PATHINFO_EXTENSION);
                $image_252x156  = upload_picture($_FILES["cover_img"]["tmp_name"], "uploads/$this->viewFolder/images/$folder_name/video_upload/", 252, 156, $file_name);
                $image_128x128  = upload_picture($_FILES["cover_img"]["tmp_name"], "uploads/$this->viewFolder/images/$folder_name/video_upload/", 128, 128, $file_name);

                if ($image_252x156 && $image_128x128) {
                    $update2 = $this->gallery_model->update(
                        array(
                            "id"            => $gallery_id
                        ),
                        array(
                            "cover_img"     => $file_name
                        )
                    );
                } else {
                    $alert = array(
                        "title" => "İşlem Başarısız",
                        "text" => "Görsel yüklenirken bir problem oluştu",
                        "type" => "error"
                    );
                    $this->session->set_flashdata("alert", $alert);
                    redirect(base_url("galleries/video_form/$gallery_id"));
                    die();
                }
        if($update && $update2){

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
            }else{
                $alert = array(
                    "title" => "İşlem Başarısız",
                    "text" => "Youtube Linki Girmeyi Unutmayınız...",
                    "type"  => "error"
                );
            }
        $this->session->set_flashdata("alert", $alert);

        redirect(base_url("galleries"));
    }

    public function video_delete($id, $gallery_id){

            $delete = $this->video_model->delete(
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
                    "title" => "İşlem Başarısız",
                    "text" => "Kayıt silme sırasında bir problem oluştu",
                    "type"  => "error"
                );


            }

            $this->session->set_flashdata("alert", $alert);
            redirect(base_url("galleries/video_form/$gallery_id"));

    }

    public function file_upload_old_method($gallery_id, $gallery_type, $folderName){

        $file_name = convertToSEO(pathinfo($_FILES["file"]["name"], PATHINFO_FILENAME)) . "." . pathinfo($_FILES["file"]["name"], PATHINFO_EXTENSION);

        $config["allowed_types"] = "jpg|jpeg|png|pdf|doc|docx";
        $config["upload_path"]   = ($gallery_type == "image") ? "uploads/$this->viewFolder/images/$folderName/" : "uploads/$this->viewFolder/files/$folderName/";
        $config["file_name"]     = $file_name;

        $this->load->library("upload", $config);

        $upload = $this->upload->do_upload("file");

        if($upload){

            $uploaded_file = $this->upload->data("file_name");

            $modelName = ($gallery_type == "image") ? "image_model" : "file_model";

            $this->$modelName->add(
                array(
                    "url"           => "{$config["upload_path"]}$uploaded_file",
                    "rank"          => 0,
                    "isActive"      => 1,
                    "createdAt"     => date("Y-m-d H:i:s"),
                    "gallery_id"    => $gallery_id,
                    "lang"          => $this->session->userdata("lang")
                )
            );

        } else {
            echo "islem basarisiz";
        }

    }

    public function file_upload($gallery_id, $gallery_type, $folderName){

        try {

            $file_name = convertToSEO(pathinfo($_FILES["file"]["name"], PATHINFO_FILENAME)) . "." . pathinfo($_FILES["file"]["name"], PATHINFO_EXTENSION);

            $lang = $this->session->userdata("lang");
            if(empty($lang)){
                $gallery = $this->gallery_model->get(array("id" => $gallery_id));
                $lang = $gallery->lang ?? "tr";
            }

            if($gallery_type == "image"){

                // simple Image...
                $image_950x634 = upload_picture($_FILES["file"]["tmp_name"], "uploads/$this->viewFolder/images/$folderName/",950,634, $file_name);
                $image_475x367 = upload_picture($_FILES["file"]["tmp_name"], "uploads/$this->viewFolder/images/$folderName/",475,367, $file_name);
                $image_128x128 = upload_picture($_FILES["file"]["tmp_name"], "uploads/$this->viewFolder/images/$folderName/",128,128, $file_name);
                $image_original = upload_picture($_FILES["file"]["tmp_name"], "uploads/$this->viewFolder/images/$folderName/","","", $file_name);

                if($image_950x634 && $image_475x367 && $image_128x128 && $image_original){

                    $this->image_model->add(
                        array(
                            "url"           => $file_name,
                            "rank"          => 0,
                            "isActive"      => 1,
                            "createdAt"     => date("Y-m-d H:i:s"),
                            "gallery_id"    => $gallery_id,
                            "lang"          => $lang
                        )
                    );


                } else {
                    $this->output->set_status_header(500);
                    echo "islem basarisiz";
                }

            } else {
                $config["allowed_types"] = "*";
                $config["upload_path"]   = "uploads/$this->viewFolder/files/$folderName/";
                $config["file_name"]     = $file_name;

                $this->load->library("upload", $config);

                $upload = $this->upload->do_upload("file");

                if($upload){

                    $uploaded_file = $this->upload->data("file_name");

                    $this->file_model->add(
                        array(
                            "url"           => "$uploaded_file",
                            "rank"          => 0,
                            "isActive"      => 1,
                            "createdAt"     => date("Y-m-d H:i:s"),
                            "gallery_id"    => $gallery_id,
                            "lang"          => $lang
                        )
                    );

                } else {
                    $this->output->set_status_header(500);
                    echo $this->upload->display_errors();
                }

            }
        } catch (\Throwable $e) {
             $this->output->set_status_header(500);
            echo "Error: " . $e->getMessage() . " in " . $e->getFile() . ":" . $e->getLine();
        }

    }

    public function refresh_file_list($gallery_id, $gallery_type, $folder_name){

        $viewData = new stdClass();


        $viewData->viewFolder = $this->viewFolder;
        $viewData->subViewFolder = "image";

        $modelName = ($gallery_type == "image") ? "image_model" : "file_model";

        $viewData->items = $this->$modelName->get_all(
            array(
                "gallery_id"    => $gallery_id
            )
        );

        $viewData->folder_name  = $folder_name;
        $viewData->gallery_type = $gallery_type;

        $render_html = $this->load->view("{$viewData->viewFolder}/{$viewData->subViewFolder}/render_elements/file_list_v", $viewData, true);

        echo $render_html;

    }

    public function fileDelete($id, $parent_id, $gallery_type){

        $folder_name = GetOneCell("galleries", array('id' => $parent_id), "folder_name");

        $modelName = ($gallery_type == "image") ? "image_model" : "file_model";

        $fileName = $this->$modelName->get(
            array(
                "id"    => $id
            )
        );

        if($gallery_type == "image") {
            $fileUrl  = FCPATH . "uploads/galleries_v/images/$folder_name/950x634/$fileName->url";
            $fileUrl2 = FCPATH . "uploads/galleries_v/images/$folder_name/475x367/$fileName->url";
            $fileUrl3 = FCPATH . "uploads/galleries_v/images/$folder_name/128x128/$fileName->url";
            $fileUrl4 = FCPATH . "uploads/galleries_v/images/$folder_name/resize_images/$fileName->url";
        } else {
            $fileUrl  = FCPATH . "uploads/galleries_v/files/$folder_name/$fileName->url";
            $fileUrl2 = null;
            $fileUrl3 = null;
            $fileUrl4 = null;
        }

        $delete = $this->$modelName->delete(
            array(
                "id"    => $id
            )
        );

        if($delete){
            if($fileUrl  && file_exists($fileUrl))  @unlink($fileUrl);
            if($fileUrl2 && file_exists($fileUrl2)) @unlink($fileUrl2);
            if($fileUrl3 && file_exists($fileUrl3)) @unlink($fileUrl3);
            if($fileUrl4 && file_exists($fileUrl4)) @unlink($fileUrl4);
            redirect(base_url("galleries/upload_form/$parent_id"));
        } else {
            redirect(base_url("galleries/upload_form/$parent_id"));
        }
    }

    public function fileIsActiveSetter($id, $gallery_type){

        if($id && $gallery_type){

            $modelName = ($gallery_type == "image") ? "image_model" : "file_model";

            $isActive = ($this->input->post("data") === "true") ? 1 : 0;

            $this->$modelName->update(
                array(
                    "id"    => $id
                ),
                array(
                    "isActive"  => $isActive
                )
            );
        }
    }

    public function fileRankSetter($gallery_type){

        $data = $this->input->post("data");

        parse_str($data, $order);

        $items = $order["ord"];

        $modelName = ($gallery_type == "image") ? "image_model" : "file_model";

        foreach ($items as $rank => $id){

            $this->$modelName->update(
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


    /************* Video Galeri için Kullanılan Metotlar *************/


    public function gallery_video_list($id){

        $viewData = new stdClass();

        $gallery = $this->gallery_model->get(
            array(
                "id"    => $id
            )
        );


        $items = $this->video_model->get_all(
            array(
                "gallery_id"    => $id
            ), "rank ASC"
        );


        $viewData->viewFolder = $this->viewFolder;
        $viewData->subViewFolder = "video/list";
        $viewData->items = $items;
        $viewData->gallery = $gallery;

        $this->load->view("{$viewData->viewFolder}/{$viewData->subViewFolder}/index", $viewData);
    }

    public function new_gallery_video_form($id){

        $viewData = new stdClass();

        $viewData->gallery_id = $id;

        $viewData->viewFolder = $this->viewFolder;
        $viewData->subViewFolder = "video/add";

        $this->load->view("{$viewData->viewFolder}/{$viewData->subViewFolder}/index", $viewData);

    }

    public function gallery_video_save($id){

        $this->load->library("form_validation");

        // Kurallar yazilir..
        $this->form_validation->set_rules("url", "Video URL", "required|trim");

        $this->form_validation->set_message(
            array(
                "required"  => "<b>{field}</b> alanı doldurulmalıdır"
            )
        );
        $validate = $this->form_validation->run();

        if($validate){

            $insert = $this->video_model->add(
                array(
                    "url"           => $this->input->post("url"),
                    "gallery_id"    => $id,
                    "rank"          => 0,
                    "isActive"      => 1,
                    "createdAt"     => date("Y-m-d H:i:s")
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

            redirect(base_url("galleries/gallery_video_list/$id"));

        } else {

            $viewData = new stdClass();


            $viewData->viewFolder = $this->viewFolder;
            $viewData->subViewFolder = "video/add";
            $viewData->form_error = true;
            $viewData->gallery_id = $id;

            $this->load->view("{$viewData->viewFolder}/{$viewData->subViewFolder}/index", $viewData);
        }

    }

    public function update_gallery_video_form($id){

        $viewData = new stdClass();


        $item = $this->video_model->get(
            array(
                "id"    => $id,
            )
        );


        $viewData->viewFolder = $this->viewFolder;
        $viewData->subViewFolder = "video/update";
        $viewData->item = $item;

        $this->load->view("{$viewData->viewFolder}/{$viewData->subViewFolder}/index", $viewData);


    }

    public function gallery_video_update($id, $gallery_id){

        $this->load->library("form_validation");

        // Kurallar yazilir..
        $this->form_validation->set_rules("url", "Video URL", "required|trim");

        $this->form_validation->set_message(
            array(
                "required"  => "<b>{field}</b> alanı doldurulmalıdır"
            )
        );

        $validate = $this->form_validation->run();

        if($validate){

            $update = $this->video_model->update(
                array(
                    "id"    => $id
                ),
                array(
                    "url"   => $this->input->post("url"),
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
                    "text" => "Güncelleme sırasında bir problem oluştu",
                    "type"  => "error"
                );

            }

            $this->session->set_flashdata("alert", $alert);

            redirect(base_url("galleries/gallery_video_list/$gallery_id"));

        } else {

            $viewData = new stdClass();


            $item = $this->video_model->get(
                array(
                    "id"    => $id,
                )
            );


            $viewData->viewFolder = $this->viewFolder;
            $viewData->subViewFolder = "video/update";
            $viewData->form_error = true;
            $viewData->item = $item;

            $this->load->view("{$viewData->viewFolder}/{$viewData->subViewFolder}/index", $viewData);
        }

    }

    public function rankGalleryVideoSetter(){


        $data = $this->input->post("data");

        parse_str($data, $order);

        $items = $order["ord"];

        foreach ($items as $rank => $id){

            $this->video_model->update(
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

    public function galleryVideoIsActiveSetter($id){

        if($id){

            $isActive = ($this->input->post("data") === "true") ? 1 : 0;

            $this->video_model->update(
                array(
                    "id"    => $id
                ),
                array(
                    "isActive"  => $isActive
                )
            );
        }
    }

    public function galleryVideoDelete($id, $gallery_id){

        $delete = $this->video_model->delete(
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
                "title" => "İşlem Başarısız",
                "text" => "Kayıt silme sırasında bir problem oluştu",
                "type"  => "error"
            );


        }

        $this->session->set_flashdata("alert", $alert);
        redirect(base_url("galleries/gallery_video_list/$gallery_id"));

    }


}
