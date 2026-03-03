<?php

class Popups extends MY_Controller
{
    public $viewFolder = "";

    public function __construct()
    {

        parent::__construct();

        $this->viewFolder = "popups_v";

        $this->load->model("popup_model");
        $this->load->model("lang_model");

        if(!get_active_user()){
            redirect(base_url("login"));
        }

    }

    public function index(){

        $viewData = new stdClass();

        /** Tablodan Verilerin Getirilmesi.. */
        $items = $this->popup_model->get_all(
            array(
                "lang" => $this->session->userdata("lang")
            )
        );

        /** View'e gönderilecek Değişkenlerin Set Edilmesi.. */
        $viewData->viewFolder = $this->viewFolder;
        $viewData->subViewFolder = "list";
        $viewData->items = $items;

        $this->load->view("{$viewData->viewFolder}/{$viewData->subViewFolder}/index", $viewData);
    }

    public function new_form(){

        $viewData = new stdClass();

        /** View'e gönderilecek Değişkenlerin Set Edilmesi.. */
        $viewData->viewFolder = $this->viewFolder;
        $viewData->subViewFolder = "add";

        $this->load->view("{$viewData->viewFolder}/{$viewData->subViewFolder}/index", $viewData);

    }

    public function save(){

        $this->load->library("form_validation");

        $this->form_validation->set_rules("title", "Başlık", "required|trim");
        $this->form_validation->set_rules("page", "Hedef Sayfa", "required|trim");

        $this->form_validation->set_message(
            array(
                "required"  => "<b>{field}</b> alanı doldurulmalıdır"
            )
        );

        // Form Validation Calistirilir..
        $validate = $this->form_validation->run();

        if($validate){

            // Upload Süreci...
            $file_name = convertToSEO(pathinfo($_FILES["img_url"]["name"], PATHINFO_FILENAME)) . "." . pathinfo($_FILES["img_url"]["name"], PATHINFO_EXTENSION);

            $image_128x128 = upload_picture($_FILES["img_url"]["tmp_name"], "uploads/$this->viewFolder",128,128, $file_name);
            $image_400x400 = upload_picture($_FILES["img_url"]["tmp_name"], "uploads/$this->viewFolder",400,400, $file_name);
            $image_600x600 = upload_picture($_FILES["img_url"]["tmp_name"], "uploads/$this->viewFolder",600,600, $file_name);
            $image_1200x628 = upload_picture($_FILES["img_url"]["tmp_name"], "uploads/$this->viewFolder",1200,628, $file_name);

            if($image_128x128 && $image_400x400 && $image_600x600 && $image_1200x628) {
                $data = array(
                    "lang" => "tr",
                    "title" => $this->input->post("title"),
                    "sUrl" => convertToSEO($this->input->post("title")),
                    "description" => $this->input->post("description"),
                    "page" => $this->input->post("page"),
                    "external_link" => $this->input->post("external_link"),
                    "img_url" => $file_name,
                    "popup_unique_id" => uniqid(),
                    "isActive" => 1,
                    "createdAt" => date("Y-m-d H:i:s")
                );
            }else {
                $alert = array(
                    "title" => "İşlem Başarısız",
                    "text" => "Görsel yüklenirken bir problem oluştu",
                    "type" => "error"
                );
                $this->session->set_flashdata("alert", $alert);
                redirect(base_url("popups/new_form"));
                die();
            }
            $insert = $this->popup_model->add($data);
            $lastID = $this->db->insert_id();
            $data   = array(
                "lang_id" => $lastID
            );
            $update = $this->popup_model->update(array("id" => $lastID), $data);
            if(!$update){
                $alert = array(
                    "title" => "İşlem Başarısız",
                    "text" => "Kayıt güncelleme sırasında bir problem oluştu",
                    "type"  => "error"
                );
                $this->session->set_flashdata("alert", $alert);
                redirect(base_url("popups"));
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
            redirect(base_url("popups"));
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

    public function update_form($id){

        $viewData = new stdClass();

        /** Tablodan Verilerin Getirilmesi.. */
        $items = $this->popup_model->get_all(
            array(
                "lang_id"    => $id,
            )
        );
        $viewData->db_langs = $this->lang_model->get_all(
            array(
                "isActive" => 1
            )
        );
        
        /** View'e gönderilecek Değişkenlerin Set Edilmesi.. */
        $viewData->viewFolder = $this->viewFolder;
        $viewData->subViewFolder = "update";
        $viewData->items = $items;

        $this->load->view("{$viewData->viewFolder}/{$viewData->subViewFolder}/index", $viewData);


    }
    public function update_icinde_save($id, $lang, $index) //tr içerikleri save ile kaydettik. tr dışında bir dil ekleneceği zaman update metodu buraya yolluyor bizi.
    {
        $this->load->library("form_validation");

        $this->form_validation->set_rules("title", "Başlık", "required|trim");
        $this->form_validation->set_rules("page", "Hedef Sayfa", "required|trim");
        $this->form_validation->set_message(
            array(
                "required" => "<b>{field}</b> alanı doldurulmalıdır"
            )
        );
        $validate = $this->form_validation->run();
        if ($validate) {

            $file_name = convertToSEO(pathinfo($_FILES["img_url"]["name"], PATHINFO_FILENAME) . "-" . time()) . "." . pathinfo($_FILES["img_url"]["name"], PATHINFO_EXTENSION);

            $image_128x128 = upload_picture($_FILES["img_url"]["tmp_name"], "uploads/$this->viewFolder",128,128, $file_name);
            $image_400x400 = upload_picture($_FILES["img_url"]["tmp_name"], "uploads/$this->viewFolder",400,400, $file_name);
            $image_600x600 = upload_picture($_FILES["img_url"]["tmp_name"], "uploads/$this->viewFolder",600,600, $file_name);
            $image_1200x628 = upload_picture($_FILES["img_url"]["tmp_name"], "uploads/$this->viewFolder",1200,628, $file_name);

            if($image_128x128 && $image_400x400 && $image_600x600 && $image_1200x628) {
                $data = array(
                    "lang" => $lang,
                    "lang_id" => $id,
                    "title" => $this->input->post("title"),
                    "sUrl" => convertToSEO($this->input->post("title")),
                    "description" => $this->input->post("description"),
                    "page" => $this->input->post("page"),
                    "external_link" => $this->input->post("external_link"),
                    "img_url" => $file_name,
                    "popup_unique_id" => uniqid(),
                    "isActive" => 1,
                    "createdAt" => date("Y-m-d H:i:s")
                );
            } else {
                $alert = array(
                    "title" => "İşlem Başarısız",
                    "text" => "Lütfen Görsel Yüklemeyi Unutmayınız !",
                    "type" => "error"
                );
                $this->session->set_flashdata("alert", $alert);
                redirect(base_url("popups/update_form/$id"));
                die();
            }
            $insert = $this->popup_model->add($data);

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
            $this->session->set_flashdata("alert", $alert);

            redirect(base_url("popups"));
        } else {
            $viewData = new stdClass();
            $viewData->viewFolder               = $this->viewFolder;
            $viewData->subViewFolder            = "update";
            $viewData->form_error[$index]       = true; //yeni eklenmeye çalışılan dile ait içerikle varolan içeriğin form_error bilgisi çakışmasın diye 2 yaptım. çünkü 2 dil varken 2 form'da aynı update sayfasında yer alıyor.
            $viewData->items = $this->popup_model->get_all(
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

    public function update($ilk_id, $id = "", $lang, $index){
        if (GetKayitVarMiBoolean("popup_model", array("id" => $id, "lang" => $lang))) {
        $this->load->library("form_validation");

        // Kurallar yazilir..

        $this->form_validation->set_rules("title", "Başlık", "required|trim");
        $this->form_validation->set_rules("page", "Hedef Sayfa", "required|trim");

        $this->form_validation->set_message(
            array(
                "required"  => "<b>{field}</b> alanı doldurulmalıdır"
            )
        );

        // Form Validation Calistirilir..
        $validate = $this->form_validation->run();

        if($validate){

            if($_FILES["img_url"]["name"] !== "") {
                $file_name = convertToSEO(pathinfo($_FILES["img_url"]["name"], PATHINFO_FILENAME)) . "." . pathinfo($_FILES["img_url"]["name"], PATHINFO_EXTENSION);

                $image_128x128 = upload_picture($_FILES["img_url"]["tmp_name"], "uploads/$this->viewFolder",128,128, $file_name);
                $image_400x400 = upload_picture($_FILES["img_url"]["tmp_name"], "uploads/$this->viewFolder",400,400, $file_name);
                $image_600x600 = upload_picture($_FILES["img_url"]["tmp_name"], "uploads/$this->viewFolder",600,600, $file_name);
                $image_1200x628 = upload_picture($_FILES["img_url"]["tmp_name"], "uploads/$this->viewFolder",1200,628, $file_name);

                if($image_128x128 && $image_400x400 && $image_600x600 && $image_1200x628) {
                    $data = array(
                        "title" => $this->input->post("title"),
                        "sUrl"              => convertToSEO($this->input->post("title")),
                        "description" => $this->input->post("description"),
                        "page" => $this->input->post("page"),
                        "external_link" => $this->input->post("external_link"),
                        "img_url" => $file_name
                    );
                } else {
                    $alert = array(
                        "title" => "İşlem Başarısız",
                        "text" => "Görsel yüklenirken bir problem oluştu",
                        "type" => "error"
                    );
                    $this->session->set_flashdata("alert", $alert);
                    redirect(base_url("campaigns/update_form/$ilk_id"));
                    die();
                }
            }else{

                $data = array(
                    "title" => $this->input->post("title"),
                    "sUrl"              => convertToSEO($this->input->post("title")),
                    "description" => $this->input->post("description"),
                    "page" => $this->input->post("page"),
                    "external_link" => $this->input->post("external_link")
                );

            }

            $update = $this->popup_model->update(array("id" => $id), $data);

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

            redirect(base_url("popups"));

        } else {

            $viewData = new stdClass();

            /** View'e gönderilecek Değişkenlerin Set Edilmesi.. */
            $viewData->viewFolder = $this->viewFolder;
            $viewData->subViewFolder = "update";
            $viewData->form_error = true;

            /** Tablodan Verilerin Getirilmesi.. */
            $viewData->items = $this->popup_model->get_all(
                array(
                    "lang_id"    => $id,
                )
            );
            $viewData->db_langs = $this->lang_model->get_all(
                array(
                    "isActive" => 1
                )
            );

            $this->load->view("{$viewData->viewFolder}/{$viewData->subViewFolder}/index", $viewData);
        }
        }else{
            $this->update_icinde_save($ilk_id, $lang, $index);
        }
    }

    public function delete($id){

        $delete = $this->popup_model->delete(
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
        redirect(base_url("popups"));


    }

    public function isActiveSetter($id){

        if($id){

            $isActive = ($this->input->post("data") === "true") ? 1 : 0;

            $this->popup_model->update(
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
