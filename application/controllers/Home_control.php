<?php
class Home_control extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->viewFolder = "home_v";
        $this->load->model('Settings_model');
        $this->load->model("Home_model");
        $this->load->model("Common_model");
        $this->load->model("Popup_model");
    }
    public function index()
    {

        $vd                = new stdClass();
        $vd->viewFolder    = $this->viewFolder;
        $vd->subViewFolder = "index";
        $vd->settings      = $this->Settings_model->get_all(array());
        $vd->slides = $this->Common_model->get_limit_result(
            array(
                "isActive" => 1,
                "lang" => $this->session->userdata("flang")
            ),
            5,
            "rank ASC",
            "slides"
        );
        $vd->services = $this->Common_model->get_limit_result(
            array(
                "isActive" => 1,
                "lang" => $this->session->userdata("flang")
            ),
            3,
            "rank ASC",
            "services"
        );
        $vd->about = $this->Common_model->get(
            array(
                "isActive" => 1,
                "lang" => $this->session->userdata("flang")
            ),
            "abouts"
        );
        $vd->news_datas = $this->Common_model->get_limit_result(
            array(
                "isActive" => 1,
                "lang" => $this->session->userdata("flang")
            ),
            3,
            "rank ASC",
            "news"
        );



        $this->load->view("$vd->viewFolder/$vd->subViewFolder", $vd);
    }
    public function ctbckamerun()
    {

        $vd                = new stdClass();
        $vd->viewFolder    = $this->viewFolder;
        $vd->subViewFolder = "index";
        $vd->settings      = $this->Settings_model->get_all(array());

        $this->load->view("$vd->viewFolder/$vd->subViewFolder", $vd);
    }
    public function dil($dil)
    {
        $newdata = array(
            'flang' => $dil,
        );
        $this->session->set_userdata($newdata);
        redirect(base_url());
    }
    public function iletisim_formu()
    {
        $this->load->library("form_validation");
        $this->form_validation->set_rules("sAd", "Adınız", "required|trim");
        $this->form_validation->set_rules("sSebep", "İletişim Sebebi", "required|trim");
        $this->form_validation->set_rules("sEmail", "E-posta", "required|trim|valid_email");
        $this->form_validation->set_rules("sAciklama", "Açıklama", "required|trim");
        $this->form_validation->set_message(
            array(
                "required" => "<b>{field}</b> alanı doldurulmalıdır",
                "valid_email" => "Lütfen geçerli bir e-posta adresi giriniz",
            )
        );
        $validate = $this->form_validation->run();
        if ($validate) {
            $recaptchaResponse = trim($this->input->post('g-recaptcha-response'));
            $userIp            = $this->input->ip_address();
            $secret            = $this->config->item('google_secret');
            $url               = "https://www.google.com/recaptcha/api/siteverify?secret=" . $secret . "&response=" . $recaptchaResponse . "&remoteip=" . $userIp;
            $ch                = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            $output = curl_exec($ch);
            curl_close($ch);
            $status = json_decode($output, true);
            if ($status['success']) {
                $kimden_mail = "destek.enderundigital@gmail.com";
                $kimden_kisi = $this->input->post("sAd");
                $kime        = "info@akiad.org.tr";
                $konu        = "İletişim Formu";
                $config      = array(
                    "protocol" => "smtp",
                    "smtp_host" => "mail.enderundigital.com",
                    "smtp_port" => "587",
                    "smtp_user" => "destek@enderundigital.com",
                    "smtp_pass" => "T2P7w0;fn3]P",
                    "charset" => "utf-8",
                    "mailtype" => "html",
                    "wordwrap" => "true",
                    "newline" => "\r\n"
                );
                $this->load->library('email', $config);
                $this->email->set_newline("\r\n");
                $this->email->from($kimden_mail, $kimden_kisi);
                $data = array(
                    'sAd' => $this->input->post('sAd'),
                    'sSebep' => iletisim_sebebi($this->input->post('sSebep')),
                    'sAciklama' => $this->input->post('sAciklama'),
                    'sEmail' => $this->input->post('sEmail'),
                    'nTel' => $this->input->post('nTel'),
                );
                $this->email->to($kime);
                $this->email->subject($konu);
                $mesaj = $this->load->view('home_v/email/mail_template.php', $data, TRUE);
                $this->email->message($mesaj);
                $send = $this->email->send();
                if ($send) {
                    $alert = array(
                        "title" => "İşlem Başarılı",
                        "text" => "Form başarılı bir şekilde yollandı",
                        "type" => "success"
                    );
                } else {
                    $alert = array(
                        "title" => "İşlem Başarısız",
                        "text" => "Form gönderilemedi. Bir problem oluştu.",
                        "type" => "error"
                    );
                }
            } else {
                $alert = array(
                    "title" => "İşlem Başarısız",
                    "text" => "Ben robot değilim kutucuğunu işaretlemeyi unutmayın !",
                    "type" => "error"
                );
                $this->session->set_flashdata("alert", $alert);
                redirect(base_url());
            }
            $this->session->set_flashdata("alert", $alert);
            redirect(base_url());
            die();
        } else {
            $vd             = new stdClass();
            $vd->viewFolder = $this->viewFolder;
            $vd->form_error = true;
            $vd->settings   = $this->Settings_model->get_all(array());
            $vd->sliders    = $this->Slide_model->get_all(
                array(
                    "lang" => $this->session->userdata("flang"),
                    "isActive" => 1
                ),
                "rank ASC");
            $vd->references = $this->References_model->get_all(array(), "rank DESC");
            $vd->blogs      = $this->Blog_model->get_all(array(), "rank DESC");
            $vd->aboutus    = $this->Home_model->get(
                array(
                    "isActive" => 1,
                    "lang" => $this->session->userdata("flang")
                ),
                "aboutus"
            );
            $vd->sayac      = $this->Home_model->get(
                array(
                    "isActive" => 1
                ),
                "sayac"
            );
            $vd->paydass    = $this->Home_model->get_all(
                array(
                    "isActive" => 1
                ),
                "rank DESC",
                "paydas"
            );
            $vd->services   = $this->Home_model->get_all(
                array(
                    "isActive" => 1
                ),
                "rank DESC",
                "services"
            );
            $vd->news       = $this->Home_model->get_all(
                array(
                    "isActive" => 1
                ),
                "rank DESC",
                "news"
            );
//                $vd->project1                = $this->Home_model->get_join(
//                    array(
//                        "product_images.isActive" => 1,
//                        "product_images.isCover" => 1
//                    ),
//                    "products",
//                    "product_images",
//                    1
//                );
//
//                $vd->project2                = $this->Home_model->get_join(
//                    array(
//                        "product_images.isActive" => 1,
//                        "product_images.isCover" => 1
//                    ),
//                    "products",
//                    "product_images",
//                    2
//                );
//
//                $vd->project3                = $this->Home_model->get_join(
//                    array(
//                        "product_images.isActive" => 1,
//                        "product_images.isCover" => 1
//                    ),
//                    "products",
//                    "product_images",
//                    3
//                );
//                $vd->project4                = $this->Home_model->get_join(
//                    array(
//                        "product_images.isActive" => 1,
//                        "product_images.isCover" => 1
//                    ),
//                    "products",
//                    "product_images",
//                    4
//                );
            $vd->testimonials = $this->Home_model->get_all(
                array(
                    "isActive" => 1
                ),
                "rank ASC",
                "testimonials"
            );
            $alert            = array(
                "title" => "İşlem Başarısız",
                "text" => "Lütfen Formu Eksiksiz Doldurun !",
                "type" => "error"
            );
            $this->session->set_tempdata("alert", $alert, 5);
            $this->load->view("{$vd->viewFolder}/index", $vd);
        }
    }
    public function popup_never_show_again()
    {
        $popup_id = $this->input->post("popup_id");
        set_cookie($popup_id, "true", 60 * 60 * 24 * 365);
    }
    public function allDatas($search = "")
    {
        $received_data = json_decode(file_get_contents("php://input"));
            if ($received_data->query != ''){
                $datas = $this->Common_model->getData(
                    $received_data->query,
                    array(
                        "aktif" => 1
                    ),
                    "baslik ASC",
                    "questions"
                );
            }
            echo json_encode($datas);
    }
    public function createdURL()
        {

            $datas = $this->Common_model->get_all(array(), "id DESC", "questions");
            foreach($datas as $data){
                $success = $this->Common_model->created_url(
                    array(
                        "id" => $data->id
                    ),
                    "questions",
                    array(
                        "url" => convertToSEO($data->baslik)
                    )
                );
                if ($success){
                    echo $data->id . " numaralı içeriğin URL'i başarıyla güncellendi";
                }else{
                    echo "HATA: " . $data->id . " numaralı içerik yüklenemedi.";
                }
            }
        }
}
?>