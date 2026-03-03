<?php
class Corporate extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->viewFolder = "corporate_v";
        $this->load->model("corporate_model");
        $this->load->model("Common_model");
        $this->load->model("lang_model");
        if (!get_active_user() || get_active_user()->user_role_id != 1) {
            redirect(base_url("../"));
        }
    }
    public function index()
    {
        $viewData = new stdClass();
        $items = $this->corporate_model->get_all(
            array(
                "lang" => $this->session->userdata("lang")
            ),
            "rank ASC"
        );
        $viewData->viewFolder    = $this->viewFolder;
        $viewData->subViewFolder = "list";
        $viewData->items         = $items;
        $viewData->page_title    = "Kullanıcı Yönetimi";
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
        $this->form_validation->set_rules("title", "Sektör Adı", "required|trim");
        $this->form_validation->set_message(
            array(
                "required" => "<b>{field}</b> alanı doldurulmalıdır",
            )
        );
        $validate = $this->form_validation->run();
        if ($validate) {

                $data = array(
                    "lang"             => "tr",
                    "title"            => $this->input->post("title"),
                    "url"              => convertToSEO($this->input->post("title")),
                    "description"      => $this->input->post("description"),
                    "rank"             => 0,
                    "isActive"         => 1,
                    "createdAt"        => date("Y-m-d H:i:s")
                );
            $insert = $this->corporate_model->add($data);
            $lastID = $this->db->insert_id();
            $data   = array(
                "lang_id" => $lastID
            );
            $update = $this->corporate_model->update(array("id" => $lastID), $data);
            if(!$update){
                $alert = array(
                    "title" => "İşlem Başarısız",
                    "text" => "Kayıt güncelleme sırasında bir problem oluştu",
                    "type"  => "error"
                );
                $this->session->set_flashdata("alert", $alert);
                redirect(base_url("corporate"));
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
            $this->session->set_flashdata("alert", $alert);
            redirect(base_url("corporate"));
            die();
        } else {
            $viewData = new stdClass();
            $viewData->viewFolder    = $this->viewFolder;
            $viewData->subViewFolder = "add";
            $viewData->form_error    = true;

            $alert = array(
                "title" => "İşlem Başarısız",
                "text" => "Bilgileri eksiksiz giriniz...",
                "type" => "error"
            );
            $this->session->set_flashdata("alert", $alert);
            $this->load->view("{$viewData->viewFolder}/{$viewData->subViewFolder}/index", $viewData);
        }
    }
    public function update_form($id)
    {
        $items = $this->corporate_model->get_all(
            array(
                "lang_id" => $id
            )
        );
        $viewData = new stdClass();

        $viewData->db_langs = $this->lang_model->get_all(
            array(
                "isActive" => 1
            )
        );
        $viewData->viewFolder    = $this->viewFolder;
        $viewData->subViewFolder = "update";
        $viewData->page_title    = "Güncelleme Sayfası";
        $viewData->items          = $items;
        $this->load->view("{$viewData->viewFolder}/{$viewData->subViewFolder}/index", $viewData);
    }
    public function update_icinde_save($id, $lang, $index) //tr içerikleri save ile kaydettik. tr dışında bir dil ekleneceği zaman update metodu buraya yolluyor bizi.
    {
        $this->load->library("form_validation");

        $this->form_validation->set_rules("title", "Sektör Adı", "required|trim");
        $this->form_validation->set_message(
            array(
                "required" => "<b>{field}</b> alanı doldurulmalıdır"
            )
        );
        $validate = $this->form_validation->run();
        if ($validate) {

                $data = array(
                    "lang"             => $lang,
                    "lang_id"          => $id,
                    "title"            => $this->input->post("title"),
                    "url"              => convertToSEO($this->input->post("title")),
                    "description"      => $this->input->post("description"),
                    "rank"             => 0,
                    "isActive"         => 1,
                    "createdAt"        => date("Y-m-d H:i:s")
                );
            $insert = $this->corporate_model->add($data);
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

            redirect(base_url("corporate"));
        } else {
            $viewData = new stdClass();
            $viewData->viewFolder               = $this->viewFolder;
            $viewData->subViewFolder            = "update";
            $viewData->form_error[$index]       = true; //yeni eklenmeye çalışılan dile ait içerikle varolan içeriğin form_error bilgisi çakışmasın diye 2 yaptım. çünkü 2 dil varken 2 form'da aynı update sayfasında yer alıyor.
            $viewData->items = $this->corporate_model->get_all(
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
    public function update($ilk_id, $id = "", $lang, $index)
    {
        //şu kontrolü yapmamız lazım. eğer idsi formdan gelen satır zaten daha önceden girilmiş bir dile aitse update olacak. değilse yeni bir dile ait ekleme olacak. yani bu durumda save işlemi yapılacak. O zaman update_icinde_save() metodunu çalıştırıyoruz.
        if (GetKayitVarMiBoolean("corporate_model", array("id" => $id, "lang" => $lang))) {
            $this->load->library("form_validation");

            $this->form_validation->set_rules("title", "Sektör Adı", "required|trim");
            $this->form_validation->set_message(
                array(
                    "required" => "<b>{field}</b> alanı doldurulmalıdır"
                )
            );

            $validate = $this->form_validation->run();
            if ($validate) {

                    $data = array(
                        "title"           => $this->input->post("title"),
                        "url"             => convertToSEO($this->input->post("title")),
                        "description"      => $this->input->post("description"),
                        "isActive"        => 1,
                        "createdAt"       => date("Y-m-d H:i:s")
                    );

                $update = $this->corporate_model->update(array("id" => $id), $data);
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
                redirect(base_url("corporate"));
            } else {
                $viewData = new stdClass();
                $viewData->viewFolder               = $this->viewFolder;
                $viewData->subViewFolder            = "update";
                $viewData->page_title               = "Güncelleme Sayfası";
                $viewData->form_error[$index]       = true;
                $viewData->items = $this->corporate_model->get_all(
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
        }else{
            $this->update_icinde_save($ilk_id, $lang, $index);
        }
    }
    public function update_password($id)
    {
        $this->load->library("form_validation");
        $this->form_validation->set_rules("password", "Şifre", "required|trim|min_length[6]|max_length[8]");
        $this->form_validation->set_rules("re_password", "Şifre Tekrar", "required|trim|min_length[6]|max_length[8]|matches[password]");
        $this->form_validation->set_message(
            array(
                "required" => "<b>{field}</b> alanı doldurulmalıdır",
                "matches" => "Şifreler birbirlerini tutmuyor"
            )
        );
        $validate = $this->form_validation->run();
        if ($validate) {
            $update = $this->corporate_model->update(
                array("id" => $id),
                array(
                    "password" => md5($this->input->post("password")),
                )
            );
            if ($update) {
                $alert = array(
                    "title" => "İşlem Başarılı",
                    "text" => "Şifreniz başarılı bir şekilde güncellendi",
                    "type" => "success"
                );
            } else {
                $alert = array(
                    "title" => "İşlem Başarısız",
                    "text" => "Şifre Güncelleme sırasında bir problem oluştu",
                    "type" => "error"
                );
            }
            $this->session->set_flashdata("alert", $alert);
            redirect(base_url("corporate"));
        } else {
            $viewData = new stdClass();
            $viewData->viewFolder    = $this->viewFolder;
            $viewData->subViewFolder = "password";
            $viewData->form_error    = true;
            $viewData->item = $this->corporate_model->get(
                array(
                    "id" => $id,
                )
            );
            $this->load->view("{$viewData->viewFolder}/{$viewData->subViewFolder}/index", $viewData);
        }
    }
    public function update_password_form($id)
    {
        $viewData = new stdClass();
        $item = $this->corporate_model->get(
            array(
                "id" => $id,
            )
        );
        $viewData->viewFolder    = $this->viewFolder;
        $viewData->subViewFolder = "password";
        $viewData->item          = $item;
        $this->load->view("{$viewData->viewFolder}/{$viewData->subViewFolder}/index", $viewData);
    }
    public function delete($id)
    {
        $delete = $this->corporate_model->delete(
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
                "title" => "İşlem Başarısız",
                "text" => "Kayıt silme sırasında bir problem oluştu",
                "type" => "error"
            );
        }
        $this->session->set_flashdata("alert", $alert);
        redirect(base_url("corporate"));
    }
    public function isActiveSetter($id)
    {
        if ($id) {
            $isActive = ($this->input->post("data") === "true") ? 1 : 0;
            $this->corporate_model->update(
                array(
                    "id" => $id
                ),
                array(
                    "isActive" => $isActive
                )
            );
        }
    }
    public function rankSetter(){

        $data = $this->input->post("data");
        parse_str($data, $order);
        $items = $order["ord"];
        foreach ($items as $rank => $id){
            $this->corporate_model->update(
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
