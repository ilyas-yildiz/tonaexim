<?php

class Settings extends MY_Controller
{
    public function __construct()
    {

        parent::__construct();

        $this->viewFolder = "settings_v";

        $this->load->model("settings_model");

        $this->load->model("lang_model");

        //admin = 1, normal üye = 2, editör prof = 3
        $active_user = get_active_user();
        if(!$active_user || !((($active_user->user_role_id ?? 0) == 1) || (($active_user->user_role_id ?? 0) == 3))) { //normal üyeler admin paneline erişemesin. onlar için başka basit bi panel yapacaz.

            redirect(base_url("login"));
        }

        if (empty($this->session->userdata("lang"))){
            $this->session->set_userdata("lang", "tr");
        }

    }

    public function index(){

        $viewData = new stdClass();

        $items = $this->settings_model->get_all(
            array(
                "lang_id" => 1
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

    public function new_form(){

        $viewData = new stdClass();


        $viewData->viewFolder = $this->viewFolder;
        $viewData->subViewFolder = "add";

        $this->load->view("{$viewData->viewFolder}/{$viewData->subViewFolder}/index", $viewData);

    }

    public function save(){


        $this->load->library("form_validation");

        // Kurallar yazilir... ama bu kurallara gerek yok. isteyen istediği veriyi girsin, zorlama yok... sadece firma adı zorunlu.

       /* if($_FILES["logo"]["name"] == ""){

            $alert = array(
                "title" => "İşlem Başarısız",
                "text" => "Masaüstü Logo için lütfen bir görsel seçiniz",
                "type"  => "error"
            );


            $this->session->set_flashdata("alert", $alert);

            redirect(base_url("settings/new_form"));

            die();
        }

        if($_FILES["mobile_logo"]["name"] == ""){

            $alert = array(
                "title" => "İşlem Başarısız",
                "text" => "Mobil Logo için lütfen bir görsel seçiniz",
                "type"  => "error"
            );


            $this->session->set_flashdata("alert", $alert);

            redirect(base_url("settings/new_form"));

            die();
        }

        if($_FILES["favicon"]["name"] == ""){

            $alert = array(
                "title" => "İşlem Başarısız",
                "text" => "Favicon için lütfen bir görsel seçiniz",
                "type"  => "error"
            );


            $this->session->set_flashdata("alert", $alert);

            redirect(base_url("settings/new_form"));

            die();
        }*/

        $this->form_validation->set_rules("company_name", "Şirket Adı", "required|trim");
        //$this->form_validation->set_rules("phone_1", "Telefon 1", "required|trim");
       // $this->form_validation->set_rules("email", "E-posta Adresi", "required|trim|valid_email");

        $this->form_validation->set_message(
            array(
                "required"     => "<b>{field}</b> alanı doldurulmalıdır",
            )
        );


        $validate = $this->form_validation->run();

        if($validate){

            // Upload Süreci...

            $file_name = convertToSEO($this->input->post("company_name")) . "." . pathinfo($_FILES["logo"]["name"], PATHINFO_EXTENSION);

            $image_150x35 = upload_picture($_FILES["logo"]["tmp_name"], "uploads/$this->viewFolder",150,35, $file_name);
            $image_300x70 = upload_picture($_FILES["mobile_logo"]["tmp_name"], "uploads/$this->viewFolder",300,70, $file_name);
            $image_32x32  = upload_picture($_FILES["favicon"]["tmp_name"], "uploads/$this->viewFolder",32,32, $file_name);

                $insert = $this->settings_model->add(
                    array(
                        "company_name"          => $this->input->post("company_name"),
                        "phone_1"               => $this->input->post("phone_1"),
                        "phone_2"               => $this->input->post("phone_2"),
                        "fax_1"                 => $this->input->post("fax_1"),
                        "fax_2"                 => $this->input->post("fax_2"),
                        "address"               => $this->input->post("address"),
                        "email"                 => $this->input->post("email"),
                        "facebook"              => $this->input->post("facebook"),
                        "twitter"               => $this->input->post("twitter"),
                        "instagram"             => $this->input->post("instagram"),
                        "linkedin"              => $this->input->post("linkedin"),
                        "youtube"               => $this->input->post("youtube"),
                        "logo"                  => $file_name,
                        "mobile_logo"           => $file_name,
                        "favicon"               => $file_name,
                        "maps"                  => $this->input->post("maps"),
                        "yoltarifi"             => $this->input->post("yoltarifi"),
                        "keywords"              => $this->input->post("keywords"),
                        "site_description"      => $this->input->post("site_description"),
                        "lang"                  => $this->session->userdata("lang"),
                        "createdAt"             => date("Y-m-d H:i:s")
                    )
                );

            $lastID = $this->db->insert_id();
            $data = array(
                "lang_id"         => $lastID
            );

            $update = $this->settings_model->update(array("id" => $lastID), $data);

            if(!$update){
                $alert = array(
                    "title" => "İşlem Başarısız",
                    "text" => "Kayıt güncelleme sırasında bir problem oluştu",
                    "type"  => "error"
                );
                $this->session->set_flashdata("alert", $alert);
                redirect(base_url("settings"));
                die();
            }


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

            redirect(base_url("settings"));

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

        $this->form_validation->set_rules("company_name", "Şirket Adı", "required|trim");
        //$this->form_validation->set_rules("phone_1", "Telefon 1", "required|trim");
        // $this->form_validation->set_rules("email", "E-posta Adresi", "required|trim|valid_email");

        $this->form_validation->set_message(
            array(
                "required"     => "<b>{field}</b> alanı doldurulmalıdır",
            )
        );


        $validate = $this->form_validation->run();

        if($validate){

            // Upload Süreci...

            $file_name = convertToSEO($this->input->post("company_name")) . "." . pathinfo($_FILES["logo"]["name"], PATHINFO_EXTENSION);

            $image_150x35 = upload_picture($_FILES["logo"]["tmp_name"], "uploads/$this->viewFolder",150,35, $file_name);
            $image_300x70 = upload_picture($_FILES["mobile_logo"]["tmp_name"], "uploads/$this->viewFolder",300,70, $file_name);
            $image_32x32  = upload_picture($_FILES["favicon"]["tmp_name"], "uploads/$this->viewFolder",32,32, $file_name);

            $insert = $this->settings_model->add(
                array(
                    "company_name"          => $this->input->post("company_name"),
                    "phone_1"               => $this->input->post("phone_1"),
                    "phone_2"               => $this->input->post("phone_2"),
                    "fax_1"                 => $this->input->post("fax_1"),
                    "fax_2"                 => $this->input->post("fax_2"),
                    "address"               => $this->input->post("address"),
                    "email"                 => $this->input->post("email"),
                    "facebook"              => $this->input->post("facebook"),
                    "twitter"               => $this->input->post("twitter"),
                    "instagram"             => $this->input->post("instagram"),
                    "linkedin"              => $this->input->post("linkedin"),
                    "youtube"               => $this->input->post("youtube"),
                    "logo"                  => $file_name,
                    "mobile_logo"           => $file_name,
                    "favicon"               => $file_name,
                    "maps"                  => $this->input->post("maps"),
                    "yoltarifi"             => $this->input->post("yoltarifi"),
                    "keywords"              => $this->input->post("keywords"),
                    "site_description"      => $this->input->post("site_description"),
                    "lang"                  => $lang,
                    "lang_id"               => $id,
                    "createdAt"             => date("Y-m-d H:i:s")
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

            redirect(base_url("settings"));

        } else {
            $viewData = new stdClass();
            $viewData->viewFolder               = $this->viewFolder;
            $viewData->subViewFolder            = "update";
            $viewData->form_error[$index]       = true; //yeni eklenmeye çalışılan dile ait içerikle varolan içeriğin form_error bilgisi çakışmasın diye 2 yaptım. çünkü 2 dil varken 2 form'da aynı update sayfasında yer alıyor.
            $viewData->items = $this->settings_model->get_all(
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

        $items = $this->settings_model->get_all(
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

    public function update($ilk_id, $id = "", $lang, $index)
    {

        if (GetKayitVarMiBoolean("Settings_model", array("id" => $id, "lang" => $lang))) {
            $this->load->library("form_validation");

            $this->form_validation->set_rules("company_name", "Şirket Adı", "required|trim");

            $this->form_validation->set_message(
                array(
                    "required"  => "<b>{field}</b> alanı doldurulmalıdır",
                )
            );

            $validate = $this->form_validation->run();

            if($validate){


                $data = array(
                    "company_name"          => $this->input->post("company_name"),
                    "phone_1"               => $this->input->post("phone_1"),
                    "phone_2"               => $this->input->post("phone_2"),
                    "fax_1"                 => $this->input->post("fax_1"),
                    "fax_2"                 => $this->input->post("fax_2"),
                    "address"               => $this->input->post("address"),
                    "email"                 => $this->input->post("email"),
                    "facebook"              => $this->input->post("facebook"),
                    "twitter"               => $this->input->post("twitter"),
                    "instagram"             => $this->input->post("instagram"),
                    "linkedin"              => $this->input->post("linkedin"),
                    "youtube"               => $this->input->post("youtube"),
                    "maps"                  => convertToMaps($this->input->post("maps")),
                    "yoltarifi"             => $this->input->post("yoltarifi"),
                    "keywords"              => $this->input->post("keywords"),
                    "site_description"      => $this->input->post("site_description"),
                    "lang" => $lang,
                    "lang_id" => $ilk_id,
                    "updatedAt"             => date("Y-m-d H:i:s")
                );

                if($_FILES["logo"]["name"] !== "") {

                    $file_name = convertToSEO($this->input->post("company_name")) . "." . pathinfo($_FILES["logo"]["name"], PATHINFO_EXTENSION);

                    $image_150x35 = upload_picture($_FILES["logo"]["tmp_name"], "uploads/$this->viewFolder",150,35, $file_name);

                    if($image_150x35){

                        $data["logo"] = $file_name;

                    } else {

                        $alert = array(
                            "title" => "İşlem Başarısız",
                            "text"  => "Masaüstü görseli yüklenirken bir problem oluştu",
                            "type"  => "error"
                        );

                        $this->session->set_flashdata("alert", $alert);

                        redirect(base_url("settings/update_form/$ilk_id"));

                        die();

                    }

                }

                // Mobil Logosu için Upload Süreci...
                if($_FILES["mobile_logo"]["name"] !== "") {

                    $file_name = convertToSEO($this->input->post("company_name")) . "." . pathinfo($_FILES["mobile_logo"]["name"], PATHINFO_EXTENSION);

                    $image_300x70 = upload_picture($_FILES["mobile_logo"]["tmp_name"], "uploads/$this->viewFolder",300,70, $file_name);

                    if($image_300x70){

                        $data["mobile_logo"] = $file_name;

                    } else {

                        $alert = array(
                            "title" => "İşlem Başarısız",
                            "text"  => "Mobil görseli yüklenirken bir problem oluştu",
                            "type"  => "error"
                        );

                        $this->session->set_flashdata("alert", $alert);

                        redirect(base_url("settings/update_form/$ilk_id"));

                        die();

                    }

                }

                // Favicon için Upload Süreci...
                if($_FILES["favicon"]["name"] !== "") {

                    $file_name = convertToSEO($this->input->post("company_name")) . "." . pathinfo($_FILES["favicon"]["name"], PATHINFO_EXTENSION);

                    $image_32x32 = upload_picture($_FILES["favicon"]["tmp_name"], "uploads/$this->viewFolder",32,32, $file_name);

                    if($image_32x32){

                        $data["favicon"] = $file_name;

                    } else {

                        $alert = array(
                            "title" => "İşlem Başarısız",
                            "text"  => "Favicon görseli yüklenirken bir problem oluştu",
                            "type"  => "error"
                        );

                        $this->session->set_flashdata("alert", $alert);

                        redirect(base_url("settings/update_form/$ilk_id"));

                        die();

                    }

                }


                $update = $this->settings_model->update(
                    array(
                        "id" => $id,
                        "lang" => $this->session->userdata("lang")
                    ),
                    $data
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


                // Session Update İşlemi

                $settings = $this->settings_model->get();
                $this->session->set_userdata("settings", $settings);


                $this->session->set_flashdata("alert", $alert);

                redirect(base_url("settings"));

            } else {

                $viewData = new stdClass();

                $viewData->viewFolder = $this->viewFolder;
                $viewData->subViewFolder = "update"; $viewData->page_title = "Güncelleme Sayfası";
                $viewData->form_error[$index]       = true;

                $viewData->items = $this->settings_model->get_all(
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
        } else{
            $this->update_icinde_save($ilk_id, $lang, $index);
        }

    }

    public function lang($lang)
        {
            if (empty($lang)){
                $this->session->set_userdata("lang", "tr");
            }else{
                $this->session->set_userdata("lang", $lang);
            }
                redirect(DrawPrevUrl());
        }

    public function ara()
        {
            $vd = new stdClass();

            $q = $this->input->get("q");
            $controllerName = $this->input->get("cn");

            $sayfada = 2;
            $this->load->library('pagination');
            $config['page_query_string'] = TRUE;
            $config['query_string_segment'] = 'pg'; //sayfa no'ya pg desin. bunu ci kendi oluşturuyo.
            if(isset($q)) { //q ise bizim arama değerimiz. bunu biz urle yazıp kendimiz oluşturduk.
                $config['base_url'] = base_url('settings/ara?q=' . $q);
            } else {
                $config['base_url'] = base_url("settings/ara");
            }

            $modelName = $controllerName."_model";
            $this->load->model($modelName);

            $config['total_rows'] = $this->$modelName->get_count(
                array(
                    "isActive" => 1
                ),
                $q
            );
            $config['uri_segment'] = 3;
            $config['per_page'] = $sayfada;
            $config['num_links'] = 10;
            $config['first_link'] = 'İlk';
            $config['last_link'] = 'Son';
            $config['first_tag_open'] = '';

            $config['first_tag_close'] = '';

            $config['last_tag_open'] = '';
            $config['last_tag_close'] = '';
            $config['prev_tag_open'] = '';

            $config['prev_tag_close'] = '';
            $config['next_tag_open'] = '';

            $config['next_tag_close'] = '';
            $config['num_tag_open'] = '';

            $config['num_tag_close'] = '';
            $config['cur_tag_open'] = '';

            $config['cur_tag_close'] = '';
            $this->pagination->initialize($config);
            if (empty($_GET["pg"])) {
                $page = 0;
            } else {
                $page = $_GET["pg"];
            }
            $vd->links = $this->pagination->create_links();
            $vd->results = $this->$modelName->get_all_search(
                array(
                    "isActive" => 1 //where
                ),
                @$q, //like ve or_like
                $config['per_page'], //limit
                $page //offset
            );

            $vd->viewFolder = $controllerName."_v";
            $vd->subViewFolder = "list";

            $this->load->view($controllerName."_v/list/index", $vd);
            
        }


}
