<?php
class Nedenbiz extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->viewFolder = "nedenbiz_v";
        $this->load->model("nedenbiz_model");
        $this->load->model("lang_model");
        $this->load->model("common_model");
        if (!get_active_user() || get_active_user()->user_role_id != 1) {
            redirect(base_url("../"));
        }
    }
    public function index()
    {
        $viewData = new stdClass();
        $items = $this->nedenbiz_model->get_all(
            array(
                "lang" => $this->session->userdata("lang")
            ), "rank ASC"
        );
        $viewData->viewFolder    = $this->viewFolder;
        $viewData->subViewFolder = "list";
        $viewData->items         = $items;
        $viewData->page_title    = "Slayt Yönetimi";
        $this->load->view("{$viewData->viewFolder}/{$viewData->subViewFolder}/index", $viewData);
    }
    public function new_form()
    {
        $viewData = new stdClass();
        $viewData->viewFolder    = $this->viewFolder;
        $viewData->subViewFolder = "add";
        $this->load->view("{$viewData->viewFolder}/{$viewData->subViewFolder}/index", $viewData);
    }
    public function save()
    {
        $this->load->library("form_validation");
        // Dosya seçilip seçilmediğini kontrol edin
        if ($_FILES["img_url1"]["name"] == "" && $_FILES["img_url2"]["name"] == "" && $_FILES["img_url3"]["name"] == "" && $_FILES["img_url4"]["name"] == "") {
            $alert = array(
                "title" => "İşlem Başarısız",
                "text" => "Lütfen dosyaları seçiniz",
                "type" => "error"
            );
            $this->session->set_flashdata("alert", $alert);
            redirect(base_url("nedenbiz/new_form"));
            die();
        }
        $this->form_validation->set_rules("title1", "Başlık", "required|trim");
        $this->form_validation->set_message(array(
            "required" => "<b>{field}</b> alanı doldurulmalıdır"
        ));
        $validate = $this->form_validation->run();
        if ($validate) {
            // Dosya türünü belirleyin
            $file_extension      = pathinfo($_FILES["img_url1"]["name"], PATHINFO_EXTENSION);
            $allowed_image_types = ["jpg", "jpeg", "png", "gif"];
            if (in_array($file_extension, $allowed_image_types)) {
                $media_type = "image";
            } else {
                $alert = array(
                    "title" => "İşlem Başarısız",
                    "text" => "Geçersiz dosya türü. Lütfen bir resim veya video yükleyin.",
                    "type" => "error"
                );
                $this->session->set_flashdata("alert", $alert);
                redirect(base_url("nedenbiz/new_form"));
                die();
            }
            // Görsel 1 yükleme işlemi
            $file_name   = convertToSEO(pathinfo($_FILES["img_url1"]["name"], PATHINFO_FILENAME)) . "." . $file_extension;
            $upload_path = "uploads/$this->viewFolder";
            $image_319x313 = upload_picture($_FILES["img_url1"]["tmp_name"], $upload_path, 319, 313, $file_name);
            $image_279x329 = upload_picture($_FILES["img_url1"]["tmp_name"], $upload_path, 279, 329, $file_name);
            $image_279x311 = upload_picture($_FILES["img_url1"]["tmp_name"], $upload_path, 279, 311, $file_name);
            $image_279x193 = upload_picture($_FILES["img_url1"]["tmp_name"], $upload_path, 279, 193, $file_name);
            $image_128x128 = upload_picture($_FILES["img_url1"]["tmp_name"], $upload_path, 128, 128, $file_name);
            if (!$image_319x313 || !$image_279x329 || !$image_279x311 || !$image_279x193 || !$image_128x128) {
                $alert = array(
                    "title" => "İşlem Başarısız",
                    "text" => "Görsel 1 yüklenirken bir problem oluştu",
                    "type" => "error"
                );
                $this->session->set_flashdata("alert", $alert);
                redirect(base_url("nedenbiz/new_form"));
                die();
            }
            // Görsel 2 yükleme işlemi
            $file_name2   = convertToSEO(pathinfo($_FILES["img_url2"]["name"], PATHINFO_FILENAME)) . "." . $file_extension;
            $upload_path2 = "uploads/$this->viewFolder";
            $image2_319x313 = upload_picture($_FILES["img_url2"]["tmp_name"], $upload_path2, 319, 313, $file_name2);
            $image2_279x329 = upload_picture($_FILES["img_url2"]["tmp_name"], $upload_path2, 279, 329, $file_name2);
            $image2_279x311 = upload_picture($_FILES["img_url2"]["tmp_name"], $upload_path2, 279, 311, $file_name2);
            $image2_279x193 = upload_picture($_FILES["img_url2"]["tmp_name"], $upload_path2, 279, 193, $file_name2);
            $image2_128x128 = upload_picture($_FILES["img_url2"]["tmp_name"], $upload_path2, 128, 128, $file_name2);
            if (!$image2_319x313 || !$image2_279x329 || !$image2_279x311 || !$image2_279x193 || !$image2_128x128) {
                $alert = array(
                    "title" => "İşlem Başarısız",
                    "text" => "Görsel 2 yüklenirken bir problem oluştu",
                    "type" => "error"
                );
                $this->session->set_flashdata("alert", $alert);
                redirect(base_url("nedenbiz/new_form"));
                die();
            }
            // Görsel 3 yükleme işlemi
            $file_name3   = convertToSEO(pathinfo($_FILES["img_url3"]["name"], PATHINFO_FILENAME)) . "." . $file_extension;
            $upload_path3 = "uploads/$this->viewFolder";
            $image3_319x313 = upload_picture($_FILES["img_url3"]["tmp_name"], $upload_path3, 319, 313, $file_name3);
            $image3_279x329 = upload_picture($_FILES["img_url3"]["tmp_name"], $upload_path3, 279, 329, $file_name3);
            $image3_279x311 = upload_picture($_FILES["img_url3"]["tmp_name"], $upload_path3, 279, 311, $file_name3);
            $image3_279x193 = upload_picture($_FILES["img_url3"]["tmp_name"], $upload_path3, 279, 193, $file_name3);
            $image3_128x128 = upload_picture($_FILES["img_url3"]["tmp_name"], $upload_path3, 128, 128, $file_name3);
            if (!$image3_319x313 || !$image3_279x329 || !$image3_279x311 || !$image3_279x193 || !$image3_128x128) {
                $alert = array(
                    "title" => "İşlem Başarısız",
                    "text" => "Görsel 1 yüklenirken bir problem oluştu",
                    "type" => "error"
                );
                $this->session->set_flashdata("alert", $alert);
                redirect(base_url("nedenbiz/new_form"));
                die();
            }
            // Görsel 4 yükleme işlemi
            $file_name4   = convertToSEO(pathinfo($_FILES["img_url4"]["name"], PATHINFO_FILENAME)) . "." . $file_extension;
            $upload_path4 = "uploads/$this->viewFolder";
            $image4_319x313 = upload_picture($_FILES["img_url4"]["tmp_name"], $upload_path4, 319, 313, $file_name4);
            $image4_279x329 = upload_picture($_FILES["img_url4"]["tmp_name"], $upload_path4, 279, 329, $file_name4);
            $image4_279x311 = upload_picture($_FILES["img_url4"]["tmp_name"], $upload_path4, 279, 311, $file_name4);
            $image4_279x193 = upload_picture($_FILES["img_url4"]["tmp_name"], $upload_path4, 279, 193, $file_name4);
            $image4_128x128 = upload_picture($_FILES["img_url4"]["tmp_name"], $upload_path4, 128, 128, $file_name4);
            if (!$image4_319x313 || !$image4_279x329 || !$image4_279x311 || !$image4_279x193 || !$image4_128x128) {
                $alert = array(
                    "title" => "İşlem Başarısız",
                    "text" => "Görsel 1 yüklenirken bir problem oluştu",
                    "type" => "error"
                );
                $this->session->set_flashdata("alert", $alert);
                redirect(base_url("nedenbiz/new_form"));
                die();
            }
            // Veritabanına kaydetme
            $insert = $this->nedenbiz_model->add(array(
                "title1" => $this->input->post("title1"),
                "title2" => $this->input->post("title2"),
                "title3" => $this->input->post("title3"),
                "description1" => $this->input->post("description1"),
                "description2" => $this->input->post("description2"),
                "description3" => $this->input->post("description3"),
                "img_url1" => $file_name,
                "img_url2" => $file_name2,
                "img_url3" => $file_name3,
                "img_url4" => $file_name4,
                "rank" => 0,
                "isActive" => 1,
                "keywords" => $this->input->post("keywords"),
                "site_description" => $this->input->post("site_description"),
                "lang" => $this->session->userdata("lang"),
                "createdAt" => date("Y-m-d H:i:s")
            ));
            if ($insert) {
                $last_row = $this->common_model->last_row("nedenbizs");
                $this->nedenbiz_model->update(array(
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
            redirect(base_url("nedenbiz"));
        } else {
            $viewData                = new stdClass();
            $viewData->viewFolder    = $this->viewFolder;
            $viewData->subViewFolder = "add";
            $viewData->form_error    = true;
            $this->load->view("{$viewData->viewFolder}/{$viewData->subViewFolder}/index", $viewData);
        }
    }
    public function update_icinde_save($id, $lang, $index)
    {
        $this->load->library("form_validation");
        // Dosya seçilip seçilmediğini kontrol edin
        if ($_FILES["img_url1"]["name"] == "" && $_FILES["img_url2"]["name"] == "" && $_FILES["img_url3"]["name"] == "" && $_FILES["img_url4"]["name"] == "") {
            $alert = array(
                "title" => "İşlem Başarısız",
                "text" => "Lütfen dosyaları seçiniz",
                "type" => "error"
            );
            $this->session->set_flashdata("alert", $alert);
            redirect(base_url("nedenbiz/new_form"));
            die();
        }
        $this->form_validation->set_rules("title1", "Başlık", "required|trim");
        $this->form_validation->set_message(array(
            "required" => "<b>{field}</b> alanı doldurulmalıdır"
        ));
        $validate = $this->form_validation->run();
        if ($validate) {
            // Dosya türünü belirleyin
            $file_extension      = pathinfo($_FILES["img_url1"]["name"], PATHINFO_EXTENSION);
            $allowed_image_types = ["jpg", "jpeg", "png", "gif"];
            if (in_array($file_extension, $allowed_image_types)) {
                $media_type = "image";
            } else {
                $alert = array(
                    "title" => "İşlem Başarısız",
                    "text" => "Geçersiz dosya türü. Lütfen bir resim veya video yükleyin.",
                    "type" => "error"
                );
                $this->session->set_flashdata("alert", $alert);
                redirect(base_url("nedenbiz/new_form"));
                die();
            }
            // Görsel 1 yükleme işlemi
            $file_name   = convertToSEO(pathinfo($_FILES["img_url1"]["name"], PATHINFO_FILENAME)) . "." . $file_extension;
            $upload_path = "uploads/$this->viewFolder";
            $image_279x311 = upload_picture($_FILES["img_url1"]["tmp_name"], $upload_path, 279, 311, $file_name);
            $image_128x128 = upload_picture($_FILES["img_url1"]["tmp_name"], $upload_path, 128, 128, $file_name);
            if (!$image_279x311 || !$image_128x128) {
                $alert = array(
                    "title" => "İşlem Başarısız",
                    "text" => "Görsel 1 yüklenirken bir problem oluştu",
                    "type" => "error"
                );
                $this->session->set_flashdata("alert", $alert);
                redirect(base_url("nedenbiz/new_form"));
                die();
            }
            // Görsel 2 yükleme işlemi
            $file_name2   = convertToSEO(pathinfo($_FILES["img_url2"]["name"], PATHINFO_FILENAME)) . "." . $file_extension;
            $upload_path2 = "uploads/$this->viewFolder";
            $image2_279x329 = upload_picture($_FILES["img_url2"]["tmp_name"], $upload_path2, 279, 329, $file_name2);
            $image2_128x128 = upload_picture($_FILES["img_url2"]["tmp_name"], $upload_path2, 128, 128, $file_name2);
            if (!$image2_279x329 || !$image2_128x128) {
                $alert = array(
                    "title" => "İşlem Başarısız",
                    "text" => "Görsel 2 yüklenirken bir problem oluştu",
                    "type" => "error"
                );
                $this->session->set_flashdata("alert", $alert);
                redirect(base_url("nedenbiz/new_form"));
                die();
            }
            // Görsel 3 yükleme işlemi
            $file_name3   = convertToSEO(pathinfo($_FILES["img_url3"]["name"], PATHINFO_FILENAME)) . "." . $file_extension;
            $upload_path3 = "uploads/$this->viewFolder";
            $image3_319x313 = upload_picture($_FILES["img_url3"]["tmp_name"], $upload_path3, 319, 313, $file_name3);
            $image3_128x128 = upload_picture($_FILES["img_url3"]["tmp_name"], $upload_path3, 128, 128, $file_name3);
            if (!$image3_319x313 || !$image3_128x128) {
                $alert = array(
                    "title" => "İşlem Başarısız",
                    "text" => "Görsel 1 yüklenirken bir problem oluştu",
                    "type" => "error"
                );
                $this->session->set_flashdata("alert", $alert);
                redirect(base_url("nedenbiz/new_form"));
                die();
            }
            // Görsel 4 yükleme işlemi
            $file_name4   = convertToSEO(pathinfo($_FILES["img_url4"]["name"], PATHINFO_FILENAME)) . "." . $file_extension;
            $upload_path4 = "uploads/$this->viewFolder";
            $image4_279x193 = upload_picture($_FILES["img_url4"]["tmp_name"], $upload_path4, 279, 193, $file_name4);
            $image4_128x128 = upload_picture($_FILES["img_url4"]["tmp_name"], $upload_path4, 128, 128, $file_name4);
            if (!$image4_279x193 || !$image4_128x128) {
                $alert = array(
                    "title" => "İşlem Başarısız",
                    "text" => "Görsel 1 yüklenirken bir problem oluştu",
                    "type" => "error"
                );
                $this->session->set_flashdata("alert", $alert);
                redirect(base_url("nedenbiz/new_form"));
                die();
            }
            // Veritabanına kaydetme
            $insert = $this->nedenbiz_model->add(array(
                "title1" => $this->input->post("title1"),
                "title2" => $this->input->post("title2"),
                "title3" => $this->input->post("title3"),
                "description1" => $this->input->post("description1"),
                "description2" => $this->input->post("description2"),
                "description3" => $this->input->post("description3"),
                "img_url1" => $file_name,
                "img_url2" => $file_name2,
                "img_url3" => $file_name3,
                "img_url4" => $file_name4,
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
            redirect(base_url("nedenbiz"));
        } else {
            $viewData                = new stdClass();
            $viewData->viewFolder    = $this->viewFolder;
            $viewData->subViewFolder = "add";
            $viewData->form_error    = true;
            $this->load->view("{$viewData->viewFolder}/{$viewData->subViewFolder}/index", $viewData);
        }
    }
    public function update_form($lang_id)
    {
        $viewData = new stdClass();
        $items    = $this->nedenbiz_model->get_all(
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
    public function update($ilk_id, $id = "", $lang, $index)
    {
        if (GetKayitVarMiBoolean("nedenbiz_model", array("id" => $id, "lang" => $lang))) {
            $this->load->library("form_validation");
            $this->form_validation->set_rules("title1", "Başlık", "required|trim");
            $this->form_validation->set_message(
                array(
                    "required" => "<b>{field}</b> alanı doldurulmalıdır"
                )
            );
            $validate = $this->form_validation->run();
            if ($validate) {
                // Upload Süreci...
                if ($_FILES["img_url1"]["name"] !== "") {
                    $file_extension1      = pathinfo($_FILES["img_url1"]["name"], PATHINFO_EXTENSION);
                    $file_name1    = convertToSEO(pathinfo($_FILES["img_url1"]["name"], PATHINFO_FILENAME)) . "." . $file_extension1;
                    $upload_path   = "uploads/$this->viewFolder";
                    $image_279x311 = upload_picture($_FILES["img_url1"]["tmp_name"], $upload_path, 279, 311, $file_name1);
                    $image_128x128 = upload_picture($_FILES["img_url1"]["tmp_name"], $upload_path, 128, 128, $file_name1);
                    if ($image_279x311 || $image_128x128) {
                        $data = array(
                            "title1" => $this->input->post("title1"),
                            "title2" => $this->input->post("title2"),
                            "title3" => $this->input->post("title3"),
                            "description1" => $this->input->post("description1"),
                            "description2" => $this->input->post("description2"),
                            "description3" => $this->input->post("description3"),
                            "img_url1" => $file_name1,
                            "keywords" => $this->input->post("keywords"),
                            "site_description" => $this->input->post("site_description"),
                            "lang" => $lang,
                            "lang_id" => $ilk_id,
                        );
                        $update = $this->nedenbiz_model->update(array("id" => $id), $data);
                    }
                }
                if ($_FILES["img_url2"]["name"] !== "") {
                    $file_extension2      = pathinfo($_FILES["img_url2"]["name"], PATHINFO_EXTENSION);
                    $file_name2    = convertToSEO(pathinfo($_FILES["img_url2"]["name"], PATHINFO_FILENAME)) . "." . $file_extension2;
                    $upload_path   = "uploads/$this->viewFolder";
                    $image_319x313 = upload_picture($_FILES["img_url2"]["tmp_name"], $upload_path, 319, 313, $file_name2);
                    $image_128x128 = upload_picture($_FILES["img_url2"]["tmp_name"], $upload_path, 128, 128, $file_name2);
                    if ($image_319x313 || $image_128x128) {
                        $data = array(
                            "title1" => $this->input->post("title1"),
                            "title2" => $this->input->post("title2"),
                            "title3" => $this->input->post("title3"),
                            "description1" => $this->input->post("description1"),
                            "description2" => $this->input->post("description2"),
                            "description3" => $this->input->post("description3"),
                            "img_url2" => $file_name2,
                            "keywords" => $this->input->post("keywords"),
                            "site_description" => $this->input->post("site_description"),
                            "lang" => $lang,
                            "lang_id" => $ilk_id,
                        );
                        $update = $this->nedenbiz_model->update(array("id" => $id), $data);
                    }
                }
                if ($_FILES["img_url3"]["name"] !== "") {
                    $file_extension3      = pathinfo($_FILES["img_url3"]["name"], PATHINFO_EXTENSION);
                    $file_name3    = convertToSEO(pathinfo($_FILES["img_url3"]["name"], PATHINFO_FILENAME)) . "." . $file_extension3;
                    $upload_path   = "uploads/$this->viewFolder";
                    $image_279x329 = upload_picture($_FILES["img_url3"]["tmp_name"], $upload_path, 279, 329, $file_name3);
                    $image_128x128 = upload_picture($_FILES["img_url3"]["tmp_name"], $upload_path, 128, 128, $file_name3);
                    if ($image_279x329 || $image_128x128) {
                        $data = array(
                            "title1" => $this->input->post("title1"),
                            "title2" => $this->input->post("title2"),
                            "title3" => $this->input->post("title3"),
                            "description1" => $this->input->post("description1"),
                            "description2" => $this->input->post("description2"),
                            "description3" => $this->input->post("description3"),
                            "img_url3" => $file_name3,
                            "keywords" => $this->input->post("keywords"),
                            "site_description" => $this->input->post("site_description"),
                            "lang" => $lang,
                            "lang_id" => $ilk_id,
                        );
                        $update = $this->nedenbiz_model->update(array("id" => $id), $data);
                    }
                }
                if ($_FILES["img_url4"]["name"] !== "") {
                    $file_extension4      = pathinfo($_FILES["img_url4"]["name"], PATHINFO_EXTENSION);
                    $file_name4    = convertToSEO(pathinfo($_FILES["img_url4"]["name"], PATHINFO_FILENAME)) . "." . $file_extension4;
                    $upload_path   = "uploads/$this->viewFolder";
                    $image_279x193 = upload_picture($_FILES["img_url4"]["tmp_name"], $upload_path, 279, 193, $file_name4);
                    $image_128x128 = upload_picture($_FILES["img_url4"]["tmp_name"], $upload_path, 128, 128, $file_name4);
                    if ($image_279x193 || $image_128x128) {
                        $data = array(
                            "title1" => $this->input->post("title1"),
                            "title2" => $this->input->post("title2"),
                            "title3" => $this->input->post("title3"),
                            "description1" => $this->input->post("description1"),
                            "description2" => $this->input->post("description2"),
                            "description3" => $this->input->post("description3"),
                            "img_url4" => $file_name4,
                            "keywords" => $this->input->post("keywords"),
                            "site_description" => $this->input->post("site_description"),
                            "lang" => $lang,
                            "lang_id" => $ilk_id,
                        );
                        $update = $this->nedenbiz_model->update(array("id" => $id), $data);
                    }
                }
                if (!$_FILES["img_url1"]["name"] && !$_FILES["img_url2"]["name"] && !$_FILES["img_url3"]["name"] && !$_FILES["img_url4"]["name"]) {
                    $data = array(
                        "title1" => $this->input->post("title1"),
                        "title2" => $this->input->post("title2"),
                        "title3" => $this->input->post("title3"),
                        "description1" => $this->input->post("description1"),
                        "description2" => $this->input->post("description2"),
                        "description3" => $this->input->post("description3"),
                        "keywords" => $this->input->post("keywords"),
                        "site_description" => $this->input->post("site_description"),
                        "lang" => $lang,
                        "lang_id" => $ilk_id,
                    );
                    $update = $this->nedenbiz_model->update(array("id" => $id), $data);
                }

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
            $this->session->set_flashdata("alert", $alert);
            redirect(base_url("nedenbiz"));
        } else {
            $viewData = new stdClass();
            $viewData->viewFolder         = $this->viewFolder;
            $viewData->subViewFolder      = "update";
            $viewData->page_title         = "Güncelleme Sayfası";
            $viewData->form_error[$index] = true;
            $viewData->items = $this->nedenbiz_model->get_all(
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
    }else
{
$this->update_icinde_save($ilk_id, $lang, $index);
}
}

public function delete($id)
{
    $delete = $this->nedenbiz_model->delete(
        array(
            "id" => $id
        )
    );
    if ($delete) {
        $alert = array(
            "title" => "İşlem Başarılı",
            "text" => "Kayıt başarılı bir şekilde silindi",
            "type" => "success"
        );
    } else {
        $alert = array(
            "title" => "İşlem Başarılı",
            "text" => "Kayıt silme sırasında bir problem oluştu",
            "type" => "error"
        );
    }
    $this->session->set_flashdata("alert", $alert);
    redirect(base_url("nedenbiz"));
}
public
function isActiveSetter($id)
{
    if ($id) {
        $isActive = ($this->input->post("data") === "true") ? 1 : 0;
        $this->nedenbiz_model->update(
            array(
                "id" => $id
            ),
            array(
                "isActive" => $isActive
            )
        );
    }
}
public
function rankSetter()
{
    $data = $this->input->post("data");
    parse_str($data, $order);
    $items = $order["ord"];
    foreach ($items as $rank => $id) {
        $this->nedenbiz_model->update(
            array(
                "id" => $id,
                "rank !=" => $rank
            ),
            array(
                "rank" => $rank
            )
        );
    }
}
}
