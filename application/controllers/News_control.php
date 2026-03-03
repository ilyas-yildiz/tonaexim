<?php
class News_control extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->viewFolder = "news_v";
        $this->load->model('Settings_model');
        $this->load->model("news_model");
        $this->load->model("Common_model");
        $this->load->model("Galleries_model");
    }
    public function index()
    {
        $vd                = new stdClass();
        $vd->viewFolder    = $this->viewFolder;
        $vd->subViewFolder = "index";
        $vd->pageName      = "Bizden Haberler";
        $vd->settings      = $this->Settings_model->get_all(array());
   

        $vd->lastnews = $this->Common_model->get_limit_result(
            array(
                "isActive" => 1,
                "lang" => $this->session->userdata("flang")
            ),
            5,
            "id DESC",
            "news"
        );
        $page = ($this->uri->segment(2)) ? $this->uri->segment(2) : 0;
        $sayfada = 20;
        $this->load->library('pagination');
        $config['base_url'] = base_url("yetistirici-kosesi");
        $config['total_rows'] = $this->news_model->get_count();
        $config['uri_segment'] = 2;
        $config['per_page'] = $sayfada;
        $config['num_links'] = 3;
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


        $vd->datas= $this->news_model->get_records(
            array(
                "isActive" => 1,
                "lang" => $this->session->userdata("flang")
            ),
            $sayfada,
            $page);


        $vd->links = $this->pagination->create_links();

        $this->load->view("$vd->viewFolder/$vd->subViewFolder", $vd);
    }
    public function details($news_url, $news_id)
    {

        $vd                   = new stdClass();
        $vd->viewFolder       = $this->viewFolder;
        $vd->subViewFolder    = "details";
        $vd->pageName         = "Bizden Haberler";
        $vd->settings         = $this->Settings_model->get_all(array());

        $vd->data           = $this->news_model->get(
            array(
                "isActive" => 1,
                "lang_id" => $news_id,
                "lang" => $this->session->userdata("flang")
            ),
            "news"
        );

        $gallery_id = GetOneCell("news", array("id" => $news_id, "isActive" => 1), "gallery_id");

        $vd->images           = $this->Common_model->get_all(
            array(
                "isActive" => 1,
                "gallery_id" => $gallery_id
            ),
            "rank ASC",
            "images"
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
        $this->load->view("$vd->viewFolder/$vd->subViewFolder/index", $vd);
    }
    public function save_news()
    {
        $this->load->library("form_validation");
        // Kurallar yazilir..
        $this->form_validation->set_rules("baslik", "Başlık", "required|trim");
        $this->form_validation->set_rules("kategori", "Kategori", "required|trim|in_list[1,2,3,4,5,6,7]");
        $this->form_validation->set_rules("soru", "Soru", "required|trim");

        $this->form_validation->set_message(
            array(
                "required" => "<b>{field}</b> alanı doldurulmalıdır.",
                "in_list" => "<b>{field}</b> seçmeyi unutmayınız."
            )
        );
        $validate = $this->form_validation->run();
        if ($validate) {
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
                if (!empty($_FILES['img_url']['name'])) {
                    // Upload Süreci...
                    $file_name      = convertToSEO(pathinfo($_FILES["img_url"]["name"], PATHINFO_FILENAME)) . "." . pathinfo($_FILES["img_url"]["name"], PATHINFO_EXTENSION);
                    $image_1140x610 = upload_picture($_FILES["img_url"]["tmp_name"], "panel/uploads/$this->viewFolder", 1140, 610, $file_name);
                    $image_128x128  = upload_picture($_FILES["img_url"]["tmp_name"], "panel/uploads/$this->viewFolder", 128, 128, $file_name);
                    $image_resize   = upload_picture($_FILES["img_url"]["tmp_name"], "panel/uploads/$this->viewFolder", 780, "", $file_name);
                    if ($image_1140x610 && $image_128x128 && $image_resize) {
                        $insert = $this->news_model->add(
                            array(
                                "baslik" => $this->input->post("baslik"),
                                "kategori" => $this->input->post("kategori"),
                                "img_url" => $file_name,
                                "soru" => $this->input->post("soru"),
                                "isim" => get_active_user()->full_name,
                                "ip" => $this->input->ip_address(),
                                "eposta" => get_active_user()->email,
                                "onay" => 0,
                                "aktif" => 0,
                                "file_type" => 0, //image = 0, video = 1
                                "views" => 0,
                                "tarih" => date("Y-m-d H:i:s")
                            )
                        );
                        if ($insert) {
                            $alert = array(
                                "title" => "İşlem Başarılı",
                                "text" => "Sorunuz yönetici onayından sonra yayına alınacaktır.",
                                "type" => "success",
                                "timeout" => 8000
                            );
                        } else {
                            $alert = array(
                                "title" => "İşlem Başarısız",
                                "text" => "Kayıt Ekleme sırasında bir problem oluştu",
                                "type" => "error",
                                "timeout" => 8000
                            );
                        }
                        $this->session->set_flashdata("alert", $alert);
                        redirect(base_url("soru-gonder"));
                    }
                } elseif (!empty($_FILES['video_url']['name'])) {
                    $this->save_video_news();
                } else {
                    $insert = $this->news_model->add(
                        array(
                            "baslik" => $this->input->post("baslik"),
                            "kategori" => $this->input->post("kategori"),
                            "soru" => $this->input->post("soru"),
                            "isim" => get_active_user()->full_name,
                            "ip" => $this->input->ip_address(),
                            "eposta" => get_active_user()->email,
                            "onay" => 0,
                            "aktif" => 0,
                            "file_type" => 0,
                            "views" => 0,
                            "tarih" => date("Y-m-d H:i:s")
                        )
                    );
                    if ($insert) {
                        $alert = array(
                            "title" => "İşlem Başarılı",
                            "text" => "Kayıt başarılı bir şekilde eklendi",
                            "type" => "success",
                            "timeout" => 5000
                        );
                    } else {
                        $alert = array(
                            "title" => "İşlem Başarısız",
                            "text" => "Kayıt Ekleme sırasında bir problem oluştu",
                            "type" => "error",
                            "timeout" => 5000
                        );
                    }
                    $this->session->set_flashdata("alert", $alert);
                    redirect(base_url("soru-gonder"));
                }
            }else{
                $alert = array(
                    "title" => "İşlem Başarısız",
                    "text" => "-Ben robot değilim- seçeneğini işaretlemeyi unutmayın !",
                    "type" => "error",
                    "timeout" => 6000
                );
                $this->session->set_flashdata("alert", $alert);
                redirect(base_url("soru-gonder"));
            }
        }else {
            $viewData = new stdClass();
            $viewData->viewFolder    = $this->viewFolder;
            $viewData->form_error    = true;
            $viewData->pageName      = "Soru Gönderme Formu";
            $viewData->settings      = $this->Settings_model->get_all(array());
            $viewData->lastnews = $this->Common_model->get_limit_result(
                array(
                    "onay" => 1,
                ),
                5,
                "id DESC",
                "news"
            );
            $alert                   = array(
                "title" => "İşlem Başarısız",
                "text" => "Formdaki alanları eksiksiz doldurun.",
                "type" => "error"
            );
            $this->session->set_flashdata("alert", $alert);
            $this->load->view("{$viewData->viewFolder}/index", $viewData);
        }
    }
    public function save_video_news()
        {
            $config['allowed_types'] = 'mp4|ogg|webm';
            $config['upload_path'] = './assets/';
            $this->load->library('upload',$config);
            if ($this->upload->do_upload('video_url')){
                $insert = $this->news_model->add(
                    array(
                        "baslik" => $this->input->post("baslik"),
                        "kategori" => $this->input->post("kategori"),
                        "img_url" => $this->upload->data('file_name'),
                        "soru" => $this->input->post("soru"),
                        "isim" => get_active_user()->full_name,
                        "ip" => $this->input->ip_address(),
                        "eposta" => get_active_user()->email,
                        "onay" => 0,
                        "aktif" => 0,
                        "file_type" => 1, // video = 1
                        "views" => 0,
                        "tarih" => date("Y-m-d H:i:s")
                    )
                );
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
                redirect(base_url("soru-gonder"));
            }else{
                $alert = array(
                    "title" => "İşlem Başarısız",
                    "text" => "Video Yüklenemedi !",
                    "type" => "error"
                );
                $this->session->set_flashdata("alert", $alert);
                redirect(base_url("soru-gonder"));
            }
        }
    public function answer($baslik, $id)
    {
        $vd = new stdClass();
        $vd->viewFolder = $this->viewFolder;
        $vd->subViewFolder = "answer";
        $vd->pageName = "Soru Detay";

        $ip = $this->input->ip_address();
        $isIP = $this->Common_model->get( //bu ip adresi daha öncesinde visitors tablosuna kaydedilmiş mi? kayıt varsa şu an bakmaya çalıştığı soruya mı bakmış daha önce onun kontrolünü yapıyoruz.
            array(
                "news_id" => $id,
                "ip" => $ip //ziyaretçinin şu an aldığımız ipsi dbde var mı?
            ),
            "visitors"
        );
        if (empty($isIP)) { //eğer bu ip daha önce bu soruyu görüntülediyse setViews çalışmasın.
            $vd->viewUpdate = $this->news_model->setViews($id);
            $vd->addVisitor = $this->Visitor_model->add(
                array(
                    "news_id" => $id,
                    "ip" => $ip,
                    "views" => 1
                )
            );
        }

        $vd->get_views = $this->Common_model->get(
            array(
                "id" => $id
            ),
            "news"
        );
        $vd->data = $this->news_model->get(
            array(
                "aktif" => 1,
                "id" => $id
            ),
            "news"
        );
        $this->load->model("comment_model");
        $vd->comments = $this->comment_model->get_all(
            array(
                "isActive" => 1,
                "news_id" => $id
            ),
            "id ASC",
            "comments"
        );

        $vd->lastnews = $this->Common_model->get_limit_result(
            array(
                "aktif" => 1,
            ),
            5,
            "id DESC",
            "news"
        );
        $vd->popnews  = $this->Common_model->get_limit_result(
            array(
                "aktif" => 1,
                "onay" => 1
            ),
            5,
            "views DESC",
            "news"
        );

        $this->load->view("$vd->viewFolder/$vd->subViewFolder/index", $vd);
    }
    public function dil($dil)
    {
        $newdata = array(
            'flang' => $dil,
        );
        $this->session->set_userdata($newdata);
        redirect(base_url());
    }
    public function popup_never_show_again()
    {
        $news_id = $this->input->post("news_id");
        set_cookie($news_id, "true", 60 * 60 * 24 * 365);
    }
    public function all_news()
        {
            $vd                = new stdClass();
            $vd->viewFolder    = $this->viewFolder;
            $vd->subViewFolder = "allnews";
            $vd->pageName      = "Sorular";
            $vd->settings      = $this->Settings_model->get_all(array());

            $page = ($this->uri->segment(2)) ? $this->uri->segment(2) : 0;
            $sayfada = 10;
            $this->load->library('pagination');
            $config['base_url'] = base_url("butun-sorular");
            $config['total_rows'] = $this->news_model->get_count();
            $config['uri_segment'] = 2;
            $config['per_page'] = $sayfada;
            $config['num_links'] = 3;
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


            $vd->datas= $this->news_model->get_records(
                array(
                    "aktif" => 1
                ),
                $sayfada, $page);

            $vd->links = $this->pagination->create_links();

            $vd->lastnews = $this->Common_model->get_limit_result(
                array(
                    "onay" => 1,
                ),
                5,
                "id DESC",
                "news"
            );
            $vd->popnews  = $this->Common_model->get_limit_result(
                array(
                    "aktif" => 1,
                    "onay" => 1
                ),
                5,
                "views DESC",
                "news"
            );
            $this->load->view("$vd->viewFolder/$vd->subViewFolder/index", $vd);
        }
    public function user_comment()
        {
            $this->load->library('form_validation');
            $this->form_validation->set_rules("description", "Yorum", "required|trim");

            $this->form_validation->set_message(
                array(
                    "required" => "<b>{field}</b> alanı doldurulmalıdır."
                )
            );
            $validate = $this->form_validation->run();

            if ($validate){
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
                    $url = base_url($this->input->post('news_url') . "/" . $this->input->post("news_id"));
                    $this->load->model("Comment_model");
                    $add = $this->Comment_model->add(
                        array(
                            "user_id" => get_active_user()->id,
                            "news_id" => $this->input->post("news_id"),
                            "description" => $this->input->post("description"),
                            "isActive" => 0,
                            "createdAt" => date("Y-m-d H:i:s"),
                            "ip_address" => $this->input->ip_address()
                        )
                    );
                    if ($add) {
                        $alert = array(
                            "title" => "İşlem Başarılı",
                            "text" => "Yorum başarıyla eklendi.",
                            "type" => "success"
                        );
                    } else {
                        $alert = array(
                            "title" => "İşlem Başarısız",
                            "text" => "Yorum eklenirken bir sorun oluştu.",
                            "type" => "error"
                        );
                    }
                    // İşlemin Sonucunu Session'a yazma işlemi...
                    $this->session->set_flashdata("alert", $alert);
                    /** View'e gönderilecek Değişkenlerin Set Edilmesi.. */
                    $viewData                = new stdClass();
                    $viewData->viewFolder    = $this->viewFolder;
                    $viewData->subViewFolder = "answer";
                    $viewData->pageName      = "Soru Detay";
                    $viewData->get_views     = $this->Common_model->get(
                        array(
                            "id" => $this->input->post("news_id")
                        ),
                        "news"
                    );
                    $viewData->data          = $this->news_model->get(
                        array(
                            "aktif" => 1,
                            "id" => $this->input->post("news_id")
                        ),
                        "news"
                    );
                    $this->load->model("comment_model");
                    $viewData->comments      = $this->comment_model->get_all(
                        array(
                            "isActive" => 1,
                            "news_id" => $this->input->post("news_id")
                        ),
                        "id ASC",
                        "comments"
                    );
                    $viewData->lastnews = $this->Common_model->get_limit_result(
                        array(
                            "aktif" => 1,
                        ),
                        5,
                        "id DESC",
                        "news"
                    );
                    $viewData->popnews  = $this->Common_model->get_limit_result(
                        array(
                            "aktif" => 1,
                            "onay" => 1
                        ),
                        5,
                        "views DESC",
                        "news"
                    );
//                $this->load->view("{$viewData->viewFolder}/{$viewData->subViewFolder}/index", $viewData);
                    $alert = array(
                        "title" => "İşlem Başarılı",
                        "text" => "Yorumunuz yönetici onayından sonra yayına alınacaktır.",
                        "type" => "success",
                        "timeout" => 5000
                    );
                    $this->session->set_flashdata("alert", $alert);
                    redirect($url);
                }else{
                    $url = base_url($this->input->post('news_url') . "/" . $this->input->post("news_id"));
                    $alert = array(
                        "title" => "İşlem Başarısız",
                        "text" => "-Ben robot değilim- seçeneğini işaretlemeyi unutmayın !",
                        "type" => "error",
                        "timeout" => 6000
                    );
                    $this->session->set_flashdata("alert", $alert);
                    redirect($url);
                }
            }else {

                $viewData = new stdClass();

                /** View'e gönderilecek Değişkenlerin Set Edilmesi.. */
                $viewData->viewFolder = $this->viewFolder;
                $viewData->subViewFolder = "answer";
                $viewData->pageName = "Soru Detay";
                $viewData->form_error = true;
                $viewData->get_views = $this->Common_model->get(
                    array(
                        "id" => $this->uri->segment(2)
                    ),
                    "news"
                );
                $viewData->data = $this->news_model->get(
                    array(
                        "aktif" => 1,
                        "id" => $this->uri->segment(2)
                    ),
                    "news"
                );
                $this->load->model("comment_model");
                $viewData->comments = $this->comment_model->get_all(
                    array(
                        "isActive" => 1,
                        "news_id" => $this->uri->segment(2)
                    ),
                    "id ASC",
                    "comments"
                );
                $viewData->lastnews = $this->Common_model->get_limit_result(
                    array(
                        "aktif" => 1,
                    ),
                    5,
                    "id DESC",
                    "news"
                );
                $viewData->popnews  = $this->Common_model->get_limit_result(
                    array(
                        "aktif" => 1,
                        "onay" => 1
                    ),
                    5,
                    "views DESC",
                    "news"
                );


                $this->load->view("{$viewData->viewFolder}/{$viewData->subViewFolder}/index", $viewData);
            }


        }    
}
?>