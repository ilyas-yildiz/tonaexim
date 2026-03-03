<?php
class Urunler_control extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->viewFolder = "urunler_v";
        $this->load->model('Settings_model');
        $this->load->model("urunler_model");
        $this->load->model("Common_model");
    }
    public function index()
    {
        $vd                   = new stdClass();
        $vd->viewFolder       = $this->viewFolder;
        $vd->subViewFolder    = "index";
        $vd->pageName         = "TÜM GALERİLER";
        $vd->settings         = $this->Settings_model->get_all(array());
        $vd->urunler        = $this->urunler_model->get_all(
            array(
                "isActive" => 1,
                "lang" => $this->session->userdata("flang")),
            "id DESC"
        );

        $vd->urunler_images = $this->Common_model->get_limit_result(
            array(
              "isActive" => 1
            ),
            "8",
            "rand()",
            "images"
        );

        $this->load->view("$vd->viewFolder/$vd->subViewFolder", $vd);
    }

    public function details($urunler_url)
    {
        $vd                   = new stdClass();
        $vd->viewFolder       = $this->viewFolder;
        $vd->subViewFolder    = "index";
        $vd->settings         = $this->Settings_model->get_all(array());
        $parent_id            = GetOneCell("urunler", array("isActive" => 1, "url" => $urunler_url), "id");
        $vd->uruns            = $this->Common_model->get_all(
            array(
                "isActive" => 1,
                "lang" => $this->session->userdata("flang"),
                "parent_id" => $parent_id
                ),
            "id ASC",
            "urunler"
        );
        $vd->category_title = GetOneCell("urunler", array("id" => GetOneCell("urunler", array("lang_id" => $vd->uruns[0]->lang_id, "lang" => $this->session->userdata("flang")), "parent_id")), "title");
//
//        $vd->images = $this->Common_model->get_all(
//            array(
//                "isActive" => 1,
//                "urunler_id" => $vd->urunler->id
//            ),
//            "rank ASC",
//            "images"
//        );
//
//        $vd->urunler_images = $this->Common_model->get_limit_result(
//            array(
//                "isActive" => 1
//            ),
//            "8",
//            "rand()",
//            "images"
//        );



        $this->load->view("$vd->viewFolder/$vd->subViewFolder", $vd);
    }
    public function detay($urunler_url)
    {
        $vd                   = new stdClass();
        $vd->viewFolder       = $this->viewFolder;
        $vd->subViewFolder    = "detay/index";
        $vd->settings         = $this->Settings_model->get_all(array());
        $rowID                = GetOneCell("urunler", array("isActive" => 1, "url" => $urunler_url), "lang_id");
        $vd->uruns            = $this->Common_model->get_all(
            array(
                "isActive" => 1,
                "gallery_id" => $rowID
            ),
            "rank ASC",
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