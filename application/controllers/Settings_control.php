<?php
class Settings_control extends MY_Controller
{

    public function __construct()
        {
            parent::__construct();
            $this->load->model("settings_model");
            $this->load->model("home_model");
        }
    
    public function index()
        {
              $vd['settings'] = $this->settings_model->get_all('settings');
                $this->load->view('settings_v/index', $vd);

        }
    public function contact()
        {
              $vd['settings'] = $this->settings_model->get_all('settings');
                $this->load->view('contact_v/index', $vd);

        }
    public function uye_yonlendirme()
            {
                header('Location: panel/uye-ol');
            }





}
?>