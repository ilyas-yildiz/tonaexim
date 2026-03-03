<?php

class Userop extends MY_Controller {

    public function __construct()
    {
        parent::__construct();

        $this->viewFolder = "user_v";

        $this->load->model("user_model");
        $this->load->model("User_roles_model");

    }

    public function login(){

        if(get_active_user() && get_active_user()->user_role_id == 1){
//            echo "burası mı";die();
            redirect(base_url());
        }

        $viewData = new stdClass();

        $viewData->viewFolder = $this->viewFolder;
        $viewData->subViewFolder = "login";
        $viewData->pageName = "Üye Giriş Formu";

        $this->load->view("{$viewData->viewFolder}/{$viewData->subViewFolder}/index", $viewData);

    }

    public function do_login(){

        if(get_active_user()){
            redirect(base_url());
        }

        $this->load->library("form_validation");

        $this->form_validation->set_rules("user_email", "E-posta", "required|trim|valid_email");
        $this->form_validation->set_rules("user_password", "Şifre", "required|trim|min_length[6]|max_length[25]");

        $this->form_validation->set_message(
            array(
                "required"    => "<b>{field}</b> alanı doldurulmalıdır",
                "valid_email" => "Lütfen geçerli bir e-posta adresi giriniz",
                "min_length"  => "<b>{field}</b> en az 6 karakterden oluşmalıdır",
                "max_length"  => "<b>{field}</b> en fazla 25 karakterden oluşmalıdır",
            )
        );

        if($this->form_validation->run() == FALSE){
            $viewData = new stdClass();

            $viewData->viewFolder = $this->viewFolder;
            $viewData->subViewFolder = "login";
            $viewData->pageName = "Üye Giriş Formu";
            $viewData->form_error = true;

            $this->load->view("{$viewData->viewFolder}/{$viewData->subViewFolder}/index", $viewData);

        } else {
            /*Recaptcha Kontrolü*/
//            $recaptchaResponse = trim($this->input->post('g-recaptcha-response'));
//            $userIp=$this->input->ip_address();
//            $secret = $this->config->item('google_secret');
//            $url="https://www.google.com/recaptcha/api/siteverify?secret=".$secret."&response=".$recaptchaResponse."&remoteip=".$userIp;
//            $ch = curl_init();
//            curl_setopt($ch, CURLOPT_URL, $url);
//            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
//            $output = curl_exec($ch);
//            curl_close($ch);
//            $status= json_decode($output, true);
//            if ($status['success']) {
                $user = $this->user_model->get(
                    array(
                        "email" => $this->input->post("user_email"),
                        "password" => md5($this->input->post("user_password")),
                    )
                );

                if ($user && $user->isActive == 1) {
                    $alert = array(
                        "title" => "İşlem Başarılı",
                        "text" => "$user->full_name hoşgeldiniz",
                        "type" => "success",
                        "timeout" => 5000
                    );
                    $this->session->set_userdata("user", $user);
                    $this->session->set_flashdata("alert", $alert);
                    if ($user->user_role_id == 1 || 2) {
                        redirect(base_url());
                    } else {
                        redirect(base_url("login"));
                    }
                }elseif($user && $user->isActive == 0){
                    $alert = array(
                        "title" => "İşlem Başarısız",
                        "text" => "Yönetici onayından sonra giriş yapabilirsiniz...",
                        "type" => "error",
                        "timeout" => 8000
                    );
                    $this->session->set_flashdata("alert", $alert);
                    redirect(base_url("login"));
                } else {
                    $alert = array(
                        "title" => "İşlem Başarısız",
                        "text" => "Lütfen giriş bilgilerinizi kontrol ediniz",
                        "type" => "error",
                        "timeout" => 8000
                    );
                    $this->session->set_flashdata("alert", $alert);
                    redirect(base_url("login"));
                }
//            }else{
//                $alert = array(
//                    "title" => "İşlem Başarısız",
//                    "text" => "-Ben robot değilim- seçeneğini işaretlemeyi unutmayın !",
//                    "type" => "error",
//                    "timeout" => 8000
//                );
//                $this->session->set_flashdata("alert", $alert);
//                redirect(base_url("login"));
//            }
        }
    }

    public function logout(){

        $this->session->unset_userdata("user");
        $this->session->unset_userdata("lang");
        redirect(base_url("login"));

    }

    public function forget_password(){


        if(get_active_user()){
            redirect(base_url());
        }

        $viewData = new stdClass();


        $viewData->viewFolder = $this->viewFolder;
        $viewData->subViewFolder = "forget_password";

        $this->load->view("{$viewData->viewFolder}/{$viewData->subViewFolder}/index", $viewData);

    }

    public function reset_password(){

        $this->load->library("form_validation");

        // Kurallar yazilir..
        $this->form_validation->set_rules("email", "E-posta", "required|trim|valid_email");

        $this->form_validation->set_message(
            array(
                "required"    => "<b>{field}</b> alanı doldurulmalıdır",
                "valid_email" => "Lütfen geçerli bir <b>e-posta</b> adresi giriniz",
            )
        );

        if($this->form_validation->run() === FALSE){

            $viewData = new stdClass();


            $viewData->viewFolder = $this->viewFolder;
            $viewData->subViewFolder = "forget_password";
            $viewData->form_error = true;

            $this->load->view("{$viewData->viewFolder}/{$viewData->subViewFolder}/index", $viewData);

        } else {

            $user = $this->user_model->get(
                array(
                    "isActive"  => 1,
                    "email"     => $this->input->post("email")
                )
            );

            if($user){

                $this->load->helper("string");
                $temp_password = random_string();

                $send = send_email($user->email, "Şifremi Unuttum", "CMS'e geçici olarak <b>{$temp_password}</b> şifresiyle giriş yapabilirsiniz");

                if($send){
                    echo "E-posta başarılı bir şekilde gonderilmiştir..";

                    $this->user_model->update(
                        array(
                            "id"    => $user->id
                        ),
                        array(
                            "password"  => md5($temp_password)
                        )
                    );


                    $alert = array(
                        "title" => "İşlem Başarılı",
                        "text" => "Şifreniz başarılı bir şekilde resetlendi. Lütfen E-postanızı kontrol ediniz!",
                        "type"  => "success"
                    );

                    $this->session->set_flashdata("alert", $alert);

                    redirect(base_url("login"));

                    die();


                } else {

//                    echo $this->email->print_debugger();
                    $alert = array(
                        "title" => "İşlem Başarısız",
                        "text" => "E-posta gönderilirken bir problem oluştu!!",
                        "type"  => "error"
                    );

                    $this->session->set_flashdata("alert", $alert);

                    redirect(base_url("sifremi-unuttum"));

                    die();

                }

            } else {

                $alert = array(
                    "title" => "İşlem Başarısız",
                    "text" => "Böyle bir kullanıcı bulunamadı!!!",
                    "type"  => "error"
                );

                $this->session->set_flashdata("alert", $alert);

                redirect(base_url("sifremi-unuttum"));


            }


        }

    }

    public function new_form(){

        $viewData = new stdClass();
        $viewData->user_roles = $this->User_roles_model->get_all(
            array(
                "isActive" => 1
            )
        );

        $viewData->viewFolder = $this->viewFolder;
        $viewData->subViewFolder = "new_add";
        $viewData->pageName = "Üye Kayıt Formu";

        $this->load->view("{$viewData->viewFolder}/{$viewData->subViewFolder}/index", $viewData);

    }

    public function new_member_save(){

        $this->load->library("form_validation");

        // Kurallar yazilir..
        $this->form_validation->set_rules("full_name", "Ad Soyad", "required|trim");
        $this->form_validation->set_rules("email", "E-posta", "required|trim|valid_email|is_unique[users.email]");
        $this->form_validation->set_rules("password", "Şifre", "required|trim|min_length[8]|max_length[25]");
        $this->form_validation->set_rules("re_password", "Şifre Tekrar", "required|trim|min_length[8]|max_length[25]|matches[password]");

        $this->form_validation->set_message(
            array(
                "required"          => "<b>{field}</b> alanı doldurulmalıdır",
                "valid_email"       => "Lütfen geçerli bir e-posta adresi giriniz",
                "is_unique"         => "<b>{field}</b> alanı daha önceden kullanılmış",
                "matches"           => "Şifreler birbirlerini tutmuyor",
                "min_length"        => "{field} en az 8 karakterli olmalı",
                "max_length"        => "{field} en çok 25 karakterli olmalı"
            )
        );


        $validate = $this->form_validation->run();

        if($validate){
            /*Recaptcha Kontrolü*/
            $recaptchaResponse = trim($this->input->post('g-recaptcha-response'));
            $userIp=$this->input->ip_address();
            $secret = $this->config->item('google_secret');
            $url="https://www.google.com/recaptcha/api/siteverify?secret=".$secret."&response=".$recaptchaResponse."&remoteip=".$userIp;
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            $output = curl_exec($ch);
            curl_close($ch);
            $status= json_decode($output, true);
            if ($status['success']) { //eğer recaptcha başarılı ise
                $insert = $this->user_model->add(
                    array(
                        "full_name"     => $this->input->post("full_name"),
                        "email"         => $this->input->post("email"),
                        "password"      => md5($this->input->post("password")),
                        "user_role_id"  => 2,
                        "isActive"      => 0,
                        "createdAt"     => date("Y-m-d H:i:s")
                    )
                );

                if($insert){

                    $alert = array(
                        "title" => "İşlem Başarılı",
                        "text" => "Kayıt başarılı bir şekilde eklendi. Yönetici onayından sonra giriş yapabilirsiniz...",
                        "type"  => "success",
                        "timeout" => 8000
                    );

                } else {

                    $alert = array(
                        "title" => "İşlem Başarısız",
                        "text" => "Kayıt Ekleme sırasında bir problem oluştu",
                        "type"  => "error",
                        "timeout" => 5000
                    );
                }
                $this->session->set_flashdata("alert", $alert);
                redirect(base_url("login"));
                die();
            }else{
                $alert = array(
                    "title" => "İşlem Başarısız",
                    "text" => "-Ben robot değilim- seçeneğini işaretlemeyi unutmayın !",
                    "type" => "error",
                    "timeout" => 6000
                );
                $this->session->set_flashdata("alert", $alert);
                redirect(base_url("uye-kayit"));
            }

        } else {

            $viewData = new stdClass();

            $viewData->viewFolder = $this->viewFolder;
            $viewData->subViewFolder = "new_add";
            $viewData->pageName = "Üye Kayıt Formu";
            $viewData->form_error = true;

            $this->load->view("{$viewData->viewFolder}/{$viewData->subViewFolder}/index", $viewData);
        }

    }

    public function user_profile($user_id)
        {
            if(!get_active_user()){
                redirect(base_url("login"));
            }

            $viewData = new stdClass();
            $datas = $this->user_model->get(
                array(
                    "id" => $user_id
                )
            );
            $viewData->datas = $datas;
            $viewData->pageName = "Üye Profil Bilgileri";
            $viewData->viewFolder = $this->viewFolder;
            $viewData->subViewFolder = "update";


            $this->load->view("$viewData->viewFolder/$viewData->subViewFolder/index", $viewData);
        }

    public function user_profile_update($user_id)
    {
        if (!get_active_user()) {
            redirect(base_url("login"));
        }
        $this->load->library("form_validation");
        // Kurallar yazilir..
        $this->form_validation->set_rules("full_name", "Ad Soyad", "required|trim");
        $this->form_validation->set_rules("email", "E-posta", "required|trim|valid_email");
        $this->form_validation->set_message(
            array(
                "required" => "<b>{field}</b> alanı doldurulmalıdır",
                "valid_email" => "Lütfen geçerli bir e-posta adresi giriniz",
            )
        );
        $validate = $this->form_validation->run();
        if ($validate) {
            if (!empty($_FILES['img_url']['name'])) {
            $file_name = convertToSEO(pathinfo($_FILES["img_url"]["name"], PATHINFO_FILENAME)) . "." . pathinfo($_FILES["img_url"]["name"], PATHINFO_EXTENSION);

            $image_128x128 = upload_picture($_FILES["img_url"]["tmp_name"], "panel/uploads/$this->viewFolder",128,128, $file_name);
            $image_400x400 = upload_picture($_FILES["img_url"]["tmp_name"], "panel/uploads/$this->viewFolder",400,400, $file_name);

            if($image_128x128 && $image_400x400) {
                $update = $this->user_model->update(
                    array(
                        "id" => $user_id
                    ),
                    array(
                        "full_name" => $this->input->post("full_name"),
                        "email" => $this->input->post("email"),
                        "img_url" => $file_name,
                    )
                );
            }
            }else {
                $update = $this->user_model->update(
                    array(
                        "id" => $user_id
                    ),
                    array(
                        "full_name" => $this->input->post("full_name"),
                        "email" => $this->input->post("email"),
                    )
                );
            }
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
            $this->session->set_flashdata("alert", $alert);

            redirect(base_url());

            die();

        }else {

            $viewData = new stdClass();
            $viewData->pageName      = "Üye Profil Bilgileri";
            $viewData->viewFolder    = $this->viewFolder;
            $viewData->subViewFolder = "update";
            $viewData->form_error = true;

            $this->load->view("{$viewData->viewFolder}/{$viewData->subViewFolder}/index", $viewData);
        }
    }





}
