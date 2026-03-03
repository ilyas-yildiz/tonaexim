<?php
class Contact_control extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->viewFolder = "contact_v";
        $this->load->model('Settings_model');
        $this->load->model("contact_model");
        $this->load->model("Common_model");
    }
    public function index()
    {
        $vd                   = new stdClass();
        $vd->viewFolder       = $this->viewFolder;
        $vd->subViewFolder    = "index";
        $vd->pageName         = "İletişim";
        $vd->settings         = $this->Settings_model->get_all(array());

        $this->load->view("$vd->viewFolder/$vd->subViewFolder", $vd);
    }
    public function kamerun()
    {
        $vd                   = new stdClass();
        $vd->viewFolder       = $this->viewFolder;
        $vd->subViewFolder    = "kamerun/index";
        $vd->pageName         = "İletişim";
        $vd->settings         = $this->Settings_model->get_all(array());

        $this->load->view("$vd->viewFolder/$vd->subViewFolder", $vd);
    }
    public function iletisim_formu(){

        $this->load->library("form_validation");

        $this->form_validation->set_rules("name", "Adınız", "required|trim");
        $this->form_validation->set_rules("email", "E-posta", "required|trim|valid_email");
        $this->form_validation->set_rules("subject", "İletişim Sebebi", "required|trim");
        $this->form_validation->set_rules("message", "Açıklama", "required|trim");

        $this->form_validation->set_message(
            array(
                "required"          => "<b>{field}</b> alanı doldurulmalıdır",
                "valid_email"       => "Lütfen geçerli bir e-posta adresi giriniz",
            )
        );

        $validate = $this->form_validation->run();

        if($validate){

            $recaptchaResponse = trim($this->input->post('g-recaptcha-response'));
            $userIp            = $this->input->ip_address();
            $secret            = $this->config->item('google_secret');
            $url               = "https://www.google.com/recaptcha/api/siteverify?secret=" . $secret . "&response=" . $recaptchaResponse . "&remoteip=" . $userIp;

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            $output = curl_exec($ch);
            curl_close($ch);

            $status = json_decode($output, true);

            if ($status['success']) {

                $kimden_mail        = "noreply@enderundigital.com";
                $kimden_kisi        = $this->input->post("name");
                $kime               = "zeelyase@gmail.com";
//                $kime               = "iletisim@tarimdanhaber.com";
                $konu               = "Yetiştirici Soruyor - İletişim Formu";
                $config = array(
                    "protocol"  => "smtp",
                    "smtp_host" => "mail.enderundigital.com",
                    "smtp_port" => "587",
                    "smtp_user" => "noreply@enderundigital.com",
                    "smtp_pass" => "Vpou?hX&w[uj",
                    "charset"   => "utf-8",
                    "mailtype"  => "html",
                    "wordwrap"  => "true",
                    "newline"   => "\r\n"
                );
                $this->load->library('email', $config);
                $this->email->set_newline("\r\n");
                $this->email->from($kimden_mail, $kimden_kisi);
                $this->email->to($kime);
                $this->email->subject($konu);
                $mesaj ="Ad Soyad: " . $this->input->post('name') . "<br>" . "Mail: " . $this->input->post('email') . "<br>" . "Konu: " . $this->input->post('subject') . "<br>" . "Mesaj: " . $this->input->post('message');
                $this->email->message($mesaj);
                $send = $this->email->send();

                if($send){

                    $alert = array(
                        "title" => "İşlem Başarılı",
                        "text" => "Form başarılı bir şekilde yollandı",
                        "type"  => "success",
                        "timeout" => 5000
                    );

                } else {

                    $alert = array(
                        "title" => "İşlem Başarısız",
                        "text" => "Form gönderilemedi. Bir problem oluştu.",
                        "type"  => "error",
                        "timeout" => 5000
                    );
                }
            }
            else{
                $alert = array(
                    "title" => "İşlem Başarısız",
                    "text" => "Ben robot değilim kutucuğunu işaretlemeyi unutmayın !",
                    "type"  => "error",
                    "timeout" => 8000
                );
            }
            $this->session->set_flashdata("alert", $alert);
            redirect(base_url("iletisim"));

        } else {
            $vd = new stdClass();
            $vd->viewFolder = $this->viewFolder;
            $vd->form_error = true;

            $vd->settings               = $this->Settings_model->get_all(array());
            $vd->sliders                = $this->Slide_model->get_all(
                array(
                    "lang" => $this->session->userdata("flang"),
                    "isActive" => 1
                ),
                "rank ASC");
            $vd->references             = $this->References_model->get_all(array(),"rank DESC");
            $vd->blogs                  = $this->Blog_model->get_all(array(),"rank DESC");
            $vd->aboutus                = $this->Home_model->get(
                array(
                    "isActive" => 1,
                    "lang" => $this->session->userdata("flang")
                ),
                "aboutus"
            );

            $alert = array(
                "title" => "İşlem Başarısız",
                "text" => "Lütfen Formu Eksiksiz Doldurun !",
                "type"  => "error",
                "timeout" => 5000
            );
            $this->session->set_tempdata("alert", $alert, 5);

            $this->load->view("{$vd->viewFolder}/index", $vd);
        }

    }
    public function dil($dil)
    {
        $newdata = array(
            'flang' => $dil,
        );
        $this->session->set_userdata($newdata);
        redirect(base_url());
    }


}
?>