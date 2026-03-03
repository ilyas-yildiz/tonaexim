<?php
class Galleries_control extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->viewFolder = "galleries_v";
        $this->load->model('Settings_model');
        $this->load->model("galleries_model");
        $this->load->model("Common_model");
    }
    public function index()
    {
        $vd                   = new stdClass();
        $vd->viewFolder       = $this->viewFolder;
        $vd->subViewFolder    = "index";
        $vd->pageName         = "TÜM GALERİLER";
        $vd->settings         = $this->Settings_model->get_all(array());
        $vd->galleries        = $this->galleries_model->get_all(
            array(
                "isActive" => 1,
                "lang" => $this->session->userdata("flang")),
            "rank ASC"
        );

        $vd->gallery_images = $this->Common_model->get_limit_result(
            array(
              "isActive" => 1
            ),
            "8",
            "rand()",
            "images"
        );

        $this->load->view("$vd->viewFolder/$vd->subViewFolder", $vd);
    }
    public function lezzet()
    {
        $vd                   = new stdClass();
        $vd->viewFolder       = $this->viewFolder;
        $vd->subViewFolder    = "index";
        $vd->pageName         = "lezzet";
        $vd->settings         = $this->Settings_model->get_all(array());
        $vd->galleries           = $this->galleries_model->get_all(
            array(
                "isActive" => 1,
                "lang" => $this->session->userdata("flang"),
                "pSector" => 2

            ),
            "title ASC"
        );
        $vd->gallery_images = $this->Common_model->get_limit_result(
            array(
              "isActive" => 1
            ),
            "8",
            "rand()",
            "images"
        );

        $this->load->view("$vd->viewFolder/$vd->subViewFolder", $vd);
    }
    public function details($gallery_url)
    {
        $vd                   = new stdClass();
        $vd->viewFolder       = $this->viewFolder;
        $vd->subViewFolder    = "details/index";
        $vd->settings         = $this->Settings_model->get_all(array());
        $vd->gallery           = $this->galleries_model->get(
            array(
                "isActive" => 1,
                "lang" => $this->session->userdata("flang"),
                "url" => $gallery_url
                )
        );

        $vd->images = $this->Common_model->get_all(
            array(
                "isActive" => 1,
                "gallery_id" => $vd->gallery->id
            ),
            "rank ASC",
            "images"
        );

        $vd->gallery_images = $this->Common_model->get_limit_result(
            array(
                "isActive" => 1
            ),
            "8",
            "rand()",
            "images"
        );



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


}
?>