<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends MY_Controller {

    public function __construct()
    {
        parent::__construct();

       $this->viewFolder = "dashboard_v";
       //$this->user = get_active_user();

        if(!get_active_user() || get_active_user()->user_role_id != 1){
            redirect(base_url("../"));
        }

    }

    public function index()
	{

	    $viewData = new stdClass();
        $viewData->viewFolder = $this->viewFolder;
        $viewData->subViewFolder = "list";
        $viewData->page_title = "Dashboard";

		$this->load->view("{$viewData->viewFolder}/{$viewData->subViewFolder}/index", $viewData);
	}
}

//kullanıcı siteye girdiğinde otomatik dashboard açılıyor. o da dashboard/list'e yolluyor bizi.