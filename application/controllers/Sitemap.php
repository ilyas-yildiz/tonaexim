<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Sitemap extends CI_Controller
{
    public function index()
    {
        $viewData = new stdClass();
        $this->load->model('News_model');
        $viewData->urls = $this->News_model->get_all();
        
        $this->load->view("sitemap", $viewData);

    }

}
