<?php

class Service extends MY_Controller
{
    public function __construct()
    {

        parent::__construct();

        $this->viewFolder = "service_v";

        $this->load->model("service_model");
        $this->load->model("lang_model");
        $this->load->model("common_model");

        if(!get_active_user() || get_active_user()->user_role_id != 1){
            redirect(base_url("../"));
        }

    }

    public function index(){

        $viewData = new stdClass();


        $items = $this->service_model->get_all(
            array(
                "lang"          => $this->session->userdata("lang")
            ), "rank ASC"
        );


        $viewData->viewFolder = $this->viewFolder;
        $viewData->subViewFolder = "list";
        $viewData->items = $items;
        $viewData->pageName = "Hizmetlerimiz Yönetimi";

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
            redirect(base_url("service/new_form"));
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

            // Dosya yükleme işlemi
            $file_name = convertToSEO(pathinfo($_FILES["img_url"]["name"], PATHINFO_FILENAME)) . "." . $file_extension;
            $upload_path = "uploads/$this->viewFolder";

                $image_857x363 = upload_picture($_FILES["img_url"]["tmp_name"], $upload_path, 857, 363, $file_name);
                $image_398x301 = upload_picture($_FILES["img_url"]["tmp_name"], $upload_path, 398, 301, $file_name);
                $image_128x128 = upload_picture($_FILES["img_url"]["tmp_name"], $upload_path, 128, 128, $file_name);

                if (!$image_857x363 || !$image_398x301 || !$image_128x128) {
                    $alert = array(
                        "title" => "İşlem Başarısız",
                        "text" => "Görsel yüklenirken bir problem oluştu",
                        "type" => "error"
                    );

                    $this->session->set_flashdata("alert", $alert);
                    redirect(base_url("service/new_form"));
                    die();
                }


            // Veritabanına kaydetme
            $insert = $this->service_model->add(array(
                "title" => $this->input->post("title"),
                "url"               => convertToSEO($this->input->post("title")),
                "description"       => $this->input->post("description"),
                "img_url" => $file_name,
                "rank" => 0,
                "isActive" => 1,
                "keywords" => $this->input->post("keywords"),
                "site_description" => $this->input->post("site_description"),
                "lang" => $this->session->userdata("lang"),
                "createdAt" => date("Y-m-d H:i:s")
            ));

            if ($insert) {
                $last_row = $this->common_model->last_row("service");
                $this->service_model->update(array(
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
            redirect(base_url("service"));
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
            redirect(base_url("service/new_form"));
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

            // Dosya yükleme işlemi
            $file_name = convertToSEO(pathinfo($_FILES["img_url"]["name"], PATHINFO_FILENAME)) . "." . $file_extension;
            $upload_path = "uploads/$this->viewFolder";

                $image_857x363 = upload_picture($_FILES["img_url"]["tmp_name"], $upload_path, 857, 363, $file_name);
                $image_398x301 = upload_picture($_FILES["img_url"]["tmp_name"], $upload_path, 398, 301, $file_name);
                $image_128x128 = upload_picture($_FILES["img_url"]["tmp_name"], $upload_path, 128, 128, $file_name);

                if (!$image_857x363 || !$image_398x301 || !$image_128x128) {
                    $alert = array(
                        "title" => "İşlem Başarısız",
                        "text" => "Görsel yüklenirken bir problem oluştu",
                        "type" => "error"
                    );

                    $this->session->set_flashdata("alert", $alert);
                    redirect(base_url("service/new_form"));
                    die();
                }


            $insert = $this->service_model->add(
                array(
                    "title"             => $this->input->post("title"),
                    "url"               => convertToSEO($this->input->post("title")),
                    "description"       => $this->input->post("description"),
                    "img_url"           => $file_name,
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

            redirect(base_url("service"));

        } else {
            $viewData = new stdClass();
            $viewData->viewFolder               = $this->viewFolder;
            $viewData->subViewFolder            = "update";
            $viewData->form_error[$index]       = true; //yeni eklenmeye çalışılan dile ait içerikle varolan içeriğin form_error bilgisi çakışmasın diye 2 yaptım. çünkü 2 dil varken 2 form'da aynı update sayfasında yer alıyor.
            $viewData->items = $this->service_model->get_all(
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
        $items = $this->service_model->get_all(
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
        $viewData->pageName = "Hizmetlerimiz";
        $viewData->items = $items;
        $viewData->db_langs = $db_langs;
        $viewData->myArray = $myArray;

        $this->load->view("{$viewData->viewFolder}/{$viewData->subViewFolder}/index", $viewData);


    }

    public function update($ilk_id, $id = "", $lang, $index) {

        if (GetKayitVarMiBoolean("service_model", array("id" => $id, "lang" => $lang))) {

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

                    $file_name = convertToSEO(pathinfo($_FILES["img_url"]["name"], PATHINFO_FILENAME)) . "." . $file_extension;
                    $upload_path = "uploads/$this->viewFolder";

                        $image_857x363 = upload_picture($_FILES["img_url"]["tmp_name"], $upload_path, 857, 363, $file_name);
                        $image_398x301 = upload_picture($_FILES["img_url"]["tmp_name"], $upload_path, 398, 301, $file_name);
                        $image_128x128 = upload_picture($_FILES["img_url"]["tmp_name"], $upload_path, 128, 128, $file_name);

                        if (!$image_857x363 || !$image_398x301 || !$image_128x128) {
                            $alert = array(
                                "title" => "İşlem Başarısız",
                                "text" => "Görsel yüklenirken bir problem oluştu",
                                "type" => "error"
                            );

                            $this->session->set_flashdata("alert", $alert);
                            redirect(base_url("service/update_form/$ilk_id"));
                            die();
                        }

                    $data = array(
                        "title" => $this->input->post("title"),
                        "url"               => convertToSEO($this->input->post("title")),
                        "description"       => $this->input->post("description"),
                        "img_url" => $file_name,
                        
                        "keywords" => $this->input->post("keywords"),
                        "site_description" => $this->input->post("site_description"),
                        "lang" => $lang,
                        "lang_id" => $ilk_id,
                    );

                } else {
                    // Dosya yüklenmediyse sadece diğer alanları güncelle
                    $data = array(
                        "title" => $this->input->post("title"),
                        "url"               => convertToSEO($this->input->post("title")),
                        "description"       => $this->input->post("description"),
                        "keywords" => $this->input->post("keywords"),
                        "site_description" => $this->input->post("site_description"),
                        "lang" => $lang,
                        "lang_id" => $ilk_id,
                    );
                }

                $update = $this->service_model->update(array("id" => $id), $data);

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
                redirect(base_url("service"));

            } else {
                $viewData = new stdClass();
                $viewData->viewFolder = $this->viewFolder;
                $viewData->subViewFolder = "update";
                $viewData->page_title = "Güncelleme Sayfası";
                $viewData->form_error[$index] = true;

                $viewData->items = $this->service_model->get_all(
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

        $delete = $this->service_model->delete(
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
        redirect(base_url("service"));


    }

    public function isActiveSetter($id){

        if($id){

            $isActive = ($this->input->post("data") === "true") ? 1 : 0;

            $this->service_model->update(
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
            $this->service_model->update(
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
