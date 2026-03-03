<?php
class Sayac extends MY_Controller
{
    public $viewFolder = "";
    public function __construct()
    {
        parent::__construct();
        $this->viewFolder = "sayac_v";
        $this->load->model("sayac_model");
        $this->load->model("common_model");
        $this->load->model("lang_model");
        if (!get_active_user()) {
            redirect(base_url("login"));
        }
    }
    public function index($pg = "", $update_id = "")
    {
        $viewData = new stdClass();
        $page    = ($this->uri->segment(2)) ? $this->uri->segment(2) : 0;
        $sayfada = 10;
        $this->load->library('pagination');
        $config['base_url']        = base_url("last_sayac");
        $config['total_rows']      = $this->sayac_model->get_count(array());
        $config['uri_segment']     = 2;
        $config['per_page']        = $sayfada;
        $config['num_links']       = 5;
        $config['first_link']      = 'İlk';
        $config['last_link']       = 'Son';
        $config['first_tag_open']  = '<li class="page-item">';
        $config['first_tag_close'] = '</li>';
        $config['last_tag_open']   = '<li class="page-item">';
        $config['last_tag_close']  = '</li>';
        $config['prev_tag_open']   = '<li class="page-item">';
        $config['prev_tag_close']  = '</li>';
        $config['next_tag_open']   = '<li class="page-item">';
        $config['next_tag_close']  = '</li>';
        $config['num_tag_open']    = '<li class="page-item">';
        $config['num_tag_close']   = '</li>';
        $config['cur_tag_open']    = '<li class="page-item active"><a>';
        $config['cur_tag_close']   = '</a></li>';
        $this->pagination->initialize($config);
        $items           = $this->sayac_model->get_records(
            array(
                "lang" => $this->session->userdata("lang")
            ),
            $sayfada,
            $page
        );
        $viewData->links = $this->pagination->create_links();
        /** View'e gönderilecek Değişkenlerin Set Edilmesi.. */
        $viewData->viewFolder    = $this->viewFolder;
        $viewData->subViewFolder = "list";
        $viewData->pageName      = "Neler Yapıyoruz?";
        $viewData->items         = $items;
        $viewData->page          = $page;
        $viewData->update_id     = $update_id;
        $this->load->view("{$viewData->viewFolder}/{$viewData->subViewFolder}/index", $viewData);
    }
    public function new_form()
    {
        $viewData = new stdClass();
        /** View'e gönderilecek Değişkenlerin Set Edilmesi.. */
        $viewData->viewFolder    = $this->viewFolder;
        $viewData->subViewFolder = "add";
        $viewData->pageName      = "Sayaç Ekle";
        $this->load->view("{$viewData->viewFolder}/{$viewData->subViewFolder}/index", $viewData);
    }
    public function save()
    {
        $this->load->library("form_validation");
        $this->form_validation->set_rules("title", "Başlık", "required|trim");
        $this->form_validation->set_rules("description", "Açıklama", "required|trim");
        $this->form_validation->set_message(
            array(
                "required" => "<b>{field}</b> alanı doldurulmalıdır"
            )
        );
        // Form Validation Calistirilir..
        $validate = $this->form_validation->run();
        if ($validate) {
            //aynı başlıkla daha önce içerik girilmiş mi onu kontrol edelim
            $sef_url = GetKayitVarMi("sayacs", array("url" => convertToSEO($this->input->post("title"))));
            if ($sef_url) {
                $alert = array(
                    "title" => "İşlem Başarısız",
                    "text" => "Bu başlık daha önce kullanılmış.",
                    "type" => "error"
                );
                $this->session->set_flashdata("alert", $alert);
                redirect(base_url("sayac/new_form"));
                die();
            }
            // Upload Süreci...
            $file_name = convertToSEO(pathinfo($_FILES["img_url"]["name"], PATHINFO_FILENAME)) . "_" . get_random() . "." . pathinfo($_FILES["img_url"]["name"], PATHINFO_EXTENSION);
            $image_500x363 = upload_picture($_FILES["img_url"]["tmp_name"], "uploads/$this->viewFolder", 500, 363, $file_name);
            $image_299x212 = upload_picture($_FILES["img_url"]["tmp_name"], "uploads/$this->viewFolder", 299, 212, $file_name);
            $image_247x169 = upload_picture($_FILES["img_url"]["tmp_name"], "uploads/$this->viewFolder", 247, 169, $file_name);
            $image_128x128 = upload_picture($_FILES["img_url"]["tmp_name"], "uploads/$this->viewFolder", 128, 128, $file_name);
            if ($image_500x363 && $image_299x212 && $image_247x169 && $image_128x128) {
                $data = array(
                    "lang" => "tr",
                    "title" => $this->input->post("title"),
                    "url" => convertToSEO($this->input->post("title")),
                    "description" => $this->input->post("description"),
                    "img_url" => $file_name,
                    "pKullanici" => $this->session->userdata("user")->id,
                    "isActive" => 1,
                    "createdAt" => date("Y-m-d H:i:s")
                );
            } else {
                $alert = array(
                    "title" => "İşlem Başarısız",
                    "text" => "Görsel yüklenirken bir problem oluştu",
                    "type" => "error"
                );
                $this->session->set_flashdata("alert", $alert);
                redirect(base_url("sayac/new_form"));
                die();
            }
            $insert = $this->sayac_model->add($data);
            $lastID = $this->db->insert_id();
            $data   = array(
                "lang_id" => $lastID
            );
            $update = $this->sayac_model->update(array("id" => $lastID), $data);
            if (!$update) {
                $alert = array(
                    "title" => "İşlem Başarısız",
                    "text" => "Kayıt güncelleme sırasında bir problem oluştu",
                    "type" => "error"
                );
                $this->session->set_flashdata("alert", $alert);
                redirect(base_url("sayac"));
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
            redirect(base_url("sayac"));
            die();
        } else {
            $viewData = new stdClass();
            /** View'e gönderilecek Değişkenlerin Set Edilmesi.. */
            $viewData->viewFolder    = $this->viewFolder;
            $viewData->subViewFolder = "add";
            $viewData->form_error    = true;
            $this->load->view("{$viewData->viewFolder}/{$viewData->subViewFolder}/index", $viewData);
        }
    }
    public function update_form($id, $page = "")
    {
        $viewData = new stdClass();
        /** Tablodan Verilerin Getirilmesi.. */
        $items = $this->sayac_model->get_all(
            array(
                "lang_id" => $id,
            ),
            "id ASC"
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
        /** View'e gönderilecek Değişkenlerin Set Edilmesi.. */
        $viewData->viewFolder    = $this->viewFolder;
        $viewData->subViewFolder = "update";
        $viewData->items          = $items;
        $viewData->page          = $page;
        $viewData->db_langs = $db_langs;
        $this->load->view("{$viewData->viewFolder}/{$viewData->subViewFolder}/index", $viewData);
    }
    public function update($ilk_id, $id = "", $lang, $index)
    {
        $this->load->library("form_validation");
        $this->form_validation->set_rules("kongre", "Kongre", "required|trim");
        $this->form_validation->set_message(
            array(
                "required" => "<b>{field}</b> alanı doldurulmalıdır"
            )
        );
        // Form Validation Calistirilir..
        $validate = $this->form_validation->run();
        if ($validate) {
            $data = array(
                "yil" => $this->input->post("yil"),
                "title1" => $this->input->post("title1"),
                "kisi" => $this->input->post("kisi"),
                "title2" => $this->input->post("title2"),
                "ulke" => $this->input->post("ulke"),
                "title3" => $this->input->post("title3"),
                "organizasyon" => $this->input->post("organizasyon"),
                "title4" => $this->input->post("title4"),
                "kongre" => $this->input->post("kongre"),
                "globaldmc" => $this->input->post("globaldmc"),
                "mice" => $this->input->post("mice"),
                "createdAt" => date("Y-m-d H:i:s")
            );
            $update = $this->sayac_model->update(array("id" => $id), $data);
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
            redirect(base_url("sayac"));
        } else {
            $viewData = new stdClass();
            /** View'e gönderilecek Değişkenlerin Set Edilmesi.. */
            $viewData->viewFolder    = $this->viewFolder;
            $viewData->subViewFolder = "update";
            $viewData->form_error    = true;
            /** Tablodan Verilerin Getirilmesi.. */
            $viewData->item = $this->sayac_model->get(
                array(
                    "id" => $id,
                )
            );
            $this->load->view("{$viewData->viewFolder}/{$viewData->subViewFolder}/index", $viewData);
        }
    }
    public function delete($id)
    {
        $delete = $this->sayac_model->delete(
            array(
                "id" => $id
            )
        );
        // TODO Alert Sistemi Eklenecek...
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
        redirect(base_url("sayac"));
    }
    public function isActiveSetter($id)
    {
        if ($id) {
            $isActive = ($this->input->post("data") === "true") ? 1 : 0;
            $this->sayac_model->update(
                array(
                    "id" => $id
                ),
                array(
                    "isActive" => $isActive
                )
            );
        }
    }
}
