<?php
class Error_control extends MY_Controller
{
    public function index()
    {
        
    }
    public function ci404()
        {
            $this->output->set_status_header("404");
            $this->load->view("notfound_v/index");
        }
}
?>