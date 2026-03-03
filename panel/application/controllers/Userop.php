<?php

class Userop extends MY_Controller {
    public function __construct()
    {
        parent::__construct();

        $this->viewFolder = "users_v";

        $this->load->model("user_model");
        $this->load->model("User_roles_model");
        //admin = 1, normal üye = 2, editör prof = 3
    }

    public function login(){

        if((@get_active_user()->user_role_id == 1 || @get_active_user()->user_role_id == 3) && @get_active_user()){
//            echo "burası mı";die();
            redirect(base_url());
        }

        $viewData = new stdClass();

        $viewData->viewFolder = $this->viewFolder;
        $viewData->subViewFolder = "login";
        $viewData->page_title = "Kullanıcı Hesabı";
//        echo "test";
//        die();
        $this->load->view("{$viewData->viewFolder}/{$viewData->subViewFolder}/index", $viewData);

    }

    public function do_login(){

//        $this->load->helper('url');
//        $this->load->helper('form');
//        print_r($this->input->post());
//        echo "a: ".@$_POST["deneme"];
//        echo "<br>";
//        echo "şifre: ".@$_POST["user_password"];die();

        if(get_active_user()){
            if((get_active_user()->user_role_id == 1 || (get_active_user()->user_role_id == 3))){
                redirect(base_url());
            }
        }

        $this->load->library("form_validation");

        $this->form_validation->set_rules("user_email", "E-posta", "required|trim|valid_email");
        $this->form_validation->set_rules("user_password", "Şifre", "required|trim|min_length[6]|max_length[15]");

        $this->form_validation->set_message(
            array(
                "required"    => "<b>{field}</b> alanı doldurulmalıdır",
                "valid_email" => "Lütfen geçerli bir e-posta adresi giriniz",
                "min_length"  => "<b>{field}</b> en az 6 karakterden oluşmalıdır",
                "max_length"  => "<b>{field}</b> en fazla 15 karakterden oluşmalıdır",
            )
        );

        if($this->form_validation->run() == FALSE){
            $viewData = new stdClass();

            $viewData->viewFolder = $this->viewFolder;
            $viewData->subViewFolder = "login";
            $viewData->form_error = true;

            $this->load->view("{$viewData->viewFolder}/{$viewData->subViewFolder}/index", $viewData);

        } else {

            $recaptchaResponse = trim($this->input->post('g-recaptcha-response'));
            $userIp=$this->input->ip_address();
            $secret = $this->config->item('google_secret');
            $url="https://www.google.com/recaptcha/api/siteverify?secret=".$secret."&response=".$recaptchaResponse."&remoteip=".$userIp;

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            $output = curl_exec($ch);
            curl_close($ch);

//            $status= json_decode($output, true);
            $status['success']= 1;

            if ($status['success']) {
                $user = $this->user_model->get(
                    array(
                        "email"     => $this->input->post("user_email"),
                        "password"  => md5($this->input->post("user_password")),
                        "isActive"  => 1
                    )
                );

                if($user){

                    $alert = array(
                        "title" => "İşlem Başarılı",
                        "text" => "$user->full_name hoşgeldiniz",
                        "type"  => "success"
                    );

                    $this->session->set_userdata("user", $user);
                    $this->session->set_flashdata("alert", $alert);

                    if ($user->user_role_id == 1 || $user->user_role_id == 3) {
                        redirect(base_url());
                    }else{
                        redirect(base_url("../"));
                    }

                } else {

                    $alert = array(
                        "title" => "İşlem Başarısız",
                        "text" => "Lütfen giriş bilgilerinizi kontrol ediniz",
                        "type"  => "error"
                    );

                    $this->session->set_flashdata("alert", $alert);

                    redirect(base_url("login"));

                }

            }else{
                $alert = array(
                    "title" => "İşlem Başarısız",
                    "text" => "Lütfen Ben Robot Değilim kutucuğunu işaretlemeyi unutmayınız",
                    "type"  => "error"
                );
                $this->session->set_flashdata("alert", $alert);

                redirect(base_url("login"));
            }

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

        $this->load->view("{$viewData->viewFolder}/{$viewData->subViewFolder}/index", $viewData);

    }

    public function new_member_save(){

        $this->load->library("form_validation");

        // Kurallar yazilir..
        $this->form_validation->set_rules("full_name", "Ad Soyad", "required|trim");
        $this->form_validation->set_rules("email", "E-posta", "required|trim|valid_email|is_unique[users.email]");
        $this->form_validation->set_rules("password", "Şifre", "required|trim|min_length[6]|max_length[8]");
        $this->form_validation->set_rules("re_password", "Şifre Tekrar", "required|trim|min_length[6]|max_length[8]|matches[password]");

        $this->form_validation->set_message(
            array(
                "required"          => "<b>{field}</b> alanı doldurulmalıdır",
                "valid_email"       => "Lütfen geçerli bir e-posta adresi giriniz",
                "is_unique"         => "<b>{field}</b> alanı daha önceden kullanılmış",
                "matches"           => "Şifreler birbirlerini tutmuyor",
                "min_length"        => "{field} en az 6 karakterli olmalı",
                "max_length"        => "{field} en çok 15 karakterli olmalı"
            )
        );


        $validate = $this->form_validation->run();

        if($validate){

//            $recaptchaResponse = trim($this->input->post('g-recaptcha-response'));
//            $userIp            = $this->input->ip_address();
//            $secret            = $this->config->item('google_secret');
//            $url               = "https://www.google.com/recaptcha/api/siteverify?secret=" . $secret . "&response=" . $recaptchaResponse . "&remoteip=" . $userIp;
//
//            $ch = curl_init();
//            curl_setopt($ch, CURLOPT_URL, $url);
//            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
//            $output = curl_exec($ch);
//            curl_close($ch);
//
//            $status = json_decode($output, true);

//            if ($status['success']) {



                $insert = $this->user_model->add(
                    array(
                        "full_name"     => $this->input->post("full_name"),
                        "email"         => $this->input->post("email"),
                        "password"      => md5($this->input->post("password")),
                        "user_role_id"  => 2,
                        "isActive"      => 1,
                        "createdAt"     => date("Y-m-d H:i:s")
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
//            }
//            else{
//                $alert = array(
//                    "title" => "İşlem Başarısız",
//                    "text" => "Ben robot değilim kutucuğunu işaretlemeyi unutmayın !",
//                    "type"  => "error"
//                );
//                $this->session->set_flashdata("alert", $alert);
//                redirect(base_url("new-member"));
//            }

            $this->session->set_flashdata("alert", $alert);

            redirect(base_url("login"));

            die();

        } else {

            $viewData = new stdClass();


            $viewData->viewFolder = $this->viewFolder;
            $viewData->subViewFolder = "new_add";
            $viewData->form_error = true;

            $this->load->view("{$viewData->viewFolder}/{$viewData->subViewFolder}/index", $viewData);
        }

    }

    public function fb_login()
    {
        $this->user_model->add(
            array(
                "full_name" => $this->input->post('name'),
                "fb_id" => $this->input->post('id'),
                "user_role_id" => 2,
                "isActive" => 0,
                "createdAt" => date("Y-m-d H:i:s"),
            )
        );
    }



}
