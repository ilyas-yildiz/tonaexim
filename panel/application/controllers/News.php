<?php

class News extends MY_Controller
{
    public function __construct()
    {

        parent::__construct();

        $this->viewFolder = "news_v";

        $this->load->model("news_model");
        $this->load->model("lang_model");
        $this->load->model("gallery_model");

        if(!get_active_user() || get_active_user()->user_role_id != 1){
            redirect(base_url("../"));
        }
    }

    public function index($pg=""){

        $viewData = new stdClass();

        $page = ($this->uri->segment(2)) ? $this->uri->segment(2) : 0;
        $sayfada = 20;
        $this->load->library('pagination');
        $config['base_url'] = base_url("news");
        $config['total_rows'] = $this->news_model->get_count();
        $config['uri_segment'] = 2;
        $config['per_page'] = $sayfada;
        $config['num_links'] = 10;
        $config['first_link'] = 'İlk';
        $config['last_link'] = 'Son';
        $config['first_tag_open'] = '<li class="page-item">';
        $config['first_tag_close'] = '</li>';
        $config['last_tag_open'] = '<li class="page-item">';
        $config['last_tag_close'] = '</li>';
        $config['prev_tag_open'] = '<li class="page-item">';
        $config['prev_tag_close'] = '</li>';
        $config['next_tag_open'] = '<li class="page-item">';
        $config['next_tag_close'] = '</li>';
        $config['num_tag_open'] = '<li class="page-item">';
        $config['num_tag_close'] = '</li>';
        $config['cur_tag_open'] = '<li class="page-item active"><a>';
        $config['cur_tag_close'] = '</a></li>';
        $this->pagination->initialize($config);

        $viewData->items  = $this->news_model->get_records(
            array(
                "lang" => $this->session->userdata("lang")
            ),
            $sayfada, $page);
        $viewData->links = $this->pagination->create_links();

        $viewData->viewFolder = $this->viewFolder;
        $viewData->subViewFolder = "list";
        $viewData->pageName = "Bizden Haberler";

        $this->load->view("{$viewData->viewFolder}/{$viewData->subViewFolder}/index", $viewData);
    }

    public function new_form(){

        $viewData = new stdClass();

        /** View'e gönderilecek Değişkenlerin Set Edilmesi.. */
        $viewData->viewFolder = $this->viewFolder;
        $viewData->subViewFolder = "add";
        $viewData->db_langs = $this->lang_model->get_all(
            array(
                "isActive" => 1
            )
        );
        $viewData->galleries = $this->gallery_model->get_all(
            array(
                "isActive" => 1
            )
        );
        $this->load->view("{$viewData->viewFolder}/{$viewData->subViewFolder}/index", $viewData);

    }

    public function save(){
//TODO: 1- ilk dil olarak TR'yi zorunlu kılıyoruz.

        $this->load->library("form_validation");

        if($_FILES["img_url"]["name"] == ""){

            $alert = array(
                "title" => "İşlem Başarısız",
                "text" => "Lütfen bir görsel seçiniz",
                "type"  => "error"
            );

            $this->session->set_flashdata("alert", $alert);

            redirect(base_url("news/new_form"));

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

            $file_name = convertToSEO(pathinfo($_FILES["img_url"]["name"], PATHINFO_FILENAME)."-".time()) . "." . pathinfo($_FILES["img_url"]["name"], PATHINFO_EXTENSION);

            $image_868x514  = upload_picture($_FILES["img_url"]["tmp_name"], "uploads/$this->viewFolder", 868, 514, $file_name);
            $image_128x128  = upload_picture($_FILES["img_url"]["tmp_name"], "uploads/$this->viewFolder", 128, 128, $file_name);
            $image_418x273  = upload_picture($_FILES["img_url"]["tmp_name"], "uploads/$this->viewFolder", 418, 273, $file_name);
            if ($image_868x514 && $image_128x128 && $image_418x273) {

                $data = array(
                    "title"         => $this->input->post("title"),
                    "description"   => $this->input->post("description"),
                    "url"           => convertToSEO($this->input->post("title")),
                    "news_abstract" => $this->input->post("news_abstract"),
                    "img_url"       => $file_name,
                    "gallery_id"    => $this->input->post("gallery_id"),
                    "rank"          => 0,
                    "lang"          => "tr",
                    "pKullanici"    => $this->session->userdata("user")->id,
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

                redirect(base_url("news/new_form"));

                die();

            }


            $insert = $this->news_model->add($data);

            $lastID = $this->db->insert_id();
            $data = array(
                "lang_id"         => $lastID
            );

            $update = $this->news_model->update(array("id" => $lastID), $data);
            if(!$update){
                $alert = array(
                    "title" => "İşlem Başarısız",
                    "text" => "Kayıt güncelleme sırasında bir problem oluştu",
                    "type"  => "error"
                );
                $this->session->set_flashdata("alert", $alert);
                redirect(base_url("news"));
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

            redirect(base_url("news"));

        } else {

            $viewData = new stdClass();

            $viewData->viewFolder = $this->viewFolder;
            $viewData->subViewFolder = "add";
            $viewData->form_error = true;

            $this->load->view("{$viewData->viewFolder}/{$viewData->subViewFolder}/index", $viewData);
        }

    }

    public function update_icinde_save($id, $lang, $index) //tr içerikleri save ile kaydettik. tr dışında bir dil ekleneceği zaman update metodu buraya yolluyor bizi.
    {
        $this->load->library("form_validation");
        $news_type = ($_FILES["img_url"]["name"] !== "") ? "image" : "";

        $this->form_validation->set_rules("title", "Başlık", "required|trim");
        $this->form_validation->set_message(
            array(
                "required" => "<b>{field}</b> alanı doldurulmalıdır"
            )
        );
        $validate = $this->form_validation->run();
        if ($validate) {
            if ($news_type == "image") {

                $file_name = convertToSEO(pathinfo($_FILES["img_url"]["name"], PATHINFO_FILENAME) . "-" . time()) . "." . pathinfo($_FILES["img_url"]["name"], PATHINFO_EXTENSION);
                $image_868x514  = upload_picture($_FILES["img_url"]["tmp_name"], "uploads/$this->viewFolder", 868, 514, $file_name);
                $image_128x128  = upload_picture($_FILES["img_url"]["tmp_name"], "uploads/$this->viewFolder", 128, 128, $file_name);
                $image_418x273  = upload_picture($_FILES["img_url"]["tmp_name"], "uploads/$this->viewFolder", 418, 273, $file_name);
                if ($image_868x514 && $image_128x128 && $image_418x273) {
                    $data = array(
                        "title" => $this->input->post("title"),
                        "description" => $this->input->post("description"),
                        "url" => convertToSEO($this->input->post("title")),
                        "news_type" => $news_type,
                        "img_url" => $file_name,
                        "video_url" => "#",
                        "rank" => 0,
                        "gallery_id"              => $this->input->post("gallery_id"),
                        "keywords"              => $this->input->post("keywords"),
                        "site_description"      => $this->input->post("site_description"),
                        "lang" => $lang,
                        "lang_id" => $id,
                        "pKullanici" => $this->session->userdata("user")->id,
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
                    redirect(base_url("News/update_form/$id"));
                    die();
                }
            } else if ($news_type == "video") {
                $data = array(
                    "title" => $this->input->post("title"),
                    "description" => $this->input->post("description"),
                    "url" => convertToSEO($this->input->post("title")),
                    "news_type" => $news_type,
                    "img_url" => "#",
                    "video_url" => $this->input->post("video_url"),
                    "rank" => 0,
                    "gallery_id"              => $this->input->post("gallery_id"),
                    "keywords"              => $this->input->post("keywords"),
                    "site_description"      => $this->input->post("site_description"),
                    "lang" => $lang,
                    "lang_id" => $id,
                    "pKullanici" => $this->session->userdata("user")->id,
                    "isActive" => 1,
                    "createdAt" => date("Y-m-d H:i:s")
                );
            }
            $insert = $this->news_model->add($data);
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
            redirect(base_url("news"));
        } else {
            $viewData = new stdClass();
            $viewData->viewFolder               = $this->viewFolder;
            $viewData->subViewFolder            = "update";
            $viewData->form_error[$index]       = true; //yeni eklenmeye çalışılan dile ait içerikle varolan içeriğin form_error bilgisi çakışmasın diye 2 yaptım. çünkü 2 dil varken 2 form'da aynı update sayfasında yer alıyor.
            $viewData->news_type                = $news_type;
            $viewData->items = $this->news_model->get_all(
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

        $items = $this->news_model->get_all(
            array(
                "lang_id" => $lang_id
            )
        );
        $viewData->galleries = $this->gallery_model->get_all(
            array(
                "isActive" => 1
            )
        );
        $db_langs = $this->lang_model->get_all(
            array(
                "isActive" => 1
            )
        );


        /** burası önemli. eğer bir haberi update etmek istersek o habere ait girilmiş 2 farklı çeviri olabilir. atıyorum tr ve fr olsun bunlar. dil yönetiminden kaydedilen dillerde tr,en,fr sıralaması var. haliyle update_form geldiği zaman önce tr ve enyi dolduruyor. tr'de sıkıntı olmuyor ama en inputlarına hep fr içerikleri yapıştırıyo. çünkü $items 2 elemanlı oluyor. bu aşağıdaki kod o sıkıntıyı çözüyor ve boş olan en değeri için en'nin db_lang değerini araya sıkıştırıyor ve items 3 elemanlı oluyor. bu şekilde en'yi boş geçebiliyor. işlemin sonunda çıkan myArray'i items'e atıyoruz. bu şekilde items istediğimiz şekilde oluyor arada en'yi boş geçmiş haliyle yani.  */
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
        //şu kontrolü yapmamız lazım. eğer idsi formdan gelen satır zaten daha önceden girilmiş bir dile aitse update olacak. değilse yeni bir dile ait ekleme olacak. yani bu durumda save işlemi yapılacak. O zaman update_icinde_save() metodunu çalıştırıyoruz.
        if (GetKayitVarMiBoolean("News_model", array("id" => $id, "lang" => $lang))) {

            $this->load->library("form_validation");

            $this->form_validation->set_rules("title", "Başlık", "required|trim");
            $this->form_validation->set_message(
                array(
                    "required" => "<b>{field}</b> alanı doldurulmalıdır"
                )
            );
            // Form Validation Calistirilir..
            $validate = $this->form_validation->run();
            if ($validate) {
                if ($_FILES["img_url"]["name"] !== "") {

                    $file_name = convertToSEO(pathinfo($_FILES["img_url"]["name"], PATHINFO_FILENAME) . "-" . time()) . "." . pathinfo($_FILES["img_url"]["name"], PATHINFO_EXTENSION);
                    $image_868x514  = upload_picture($_FILES["img_url"]["tmp_name"], "uploads/$this->viewFolder", 868, 514, $file_name);
                    $image_128x128  = upload_picture($_FILES["img_url"]["tmp_name"], "uploads/$this->viewFolder", 128, 128, $file_name);
                    $image_418x273  = upload_picture($_FILES["img_url"]["tmp_name"], "uploads/$this->viewFolder", 418, 273, $file_name);
                    if ($image_868x514 && $image_128x128 && $image_418x273) {
                        $data = array(
                            "title" => $this->input->post("title"),
                            "description" => $this->input->post("description"),
                            "url" => convertToSEO($this->input->post("title")),
                            "news_abstract"   => $this->input->post("news_abstract"),
                            "img_url" => $file_name,
                            "lang" => $lang,
                            "lang_id" => $ilk_id,
                            "gallery_id"              => $this->input->post("gallery_id"),
                            "rank" => 0,
                            "pKullanici" => $this->session->userdata("user")->id,
                            "createdAt" => date("Y-m-d H:i:s")
                        );
                    } else {
                        $alert = array(
                            "title" => "İşlem Başarısız",
                            "text" => "Görsel yüklenirken bir problem oluştu",
                            "type" => "error"
                        );
                        $this->session->set_flashdata("alert", $alert);
                        redirect(base_url("news/update_form/$ilk_id"));
                        die();
                    }
                } else {
                    $data = array(
                        "title" => $this->input->post("title"),
                        "description" => $this->input->post("description"),
                        "url" => convertToSEO($this->input->post("title")),
                        "news_abstract"   => $this->input->post("news_abstract"),
                        "gallery_id"              => $this->input->post("gallery_id"),
                        "lang" => $lang,
                        "lang_id" => $ilk_id,
                        "rank" => 0,
                        "pKullanici" => $this->session->userdata("user")->id,
                        "createdAt" => date("Y-m-d H:i:s")
                    );
                }
                $update = $this->news_model->update(array("id" => $id), $data);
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
                redirect(base_url("news"));
            } else {
                $viewData = new stdClass();
                $viewData->viewFolder               = $this->viewFolder;
                $viewData->subViewFolder            = "update";
                $viewData->page_title               = "Güncelleme Sayfası";
                $viewData->form_error[$index]       = true;
                $viewData->items = $this->news_model->get_all(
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

    public function delete($id){

        $delete = $this->news_model->delete(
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
        redirect(base_url("news"));


    }

    public function isActiveSetter($id){

        if($id){

            $isActive = ($this->input->post("data") === "true") ? 1 : 0;

            $this->news_model->update(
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

            $this->news_model->update(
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
