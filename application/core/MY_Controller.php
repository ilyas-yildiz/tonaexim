<?php

class MY_Controller extends CI_Controller{

    public function __construct()
    {
        parent::__construct();
        if (empty($_SESSION["flang"])) {
            $this->session->set_userdata('flang', 'fr');
        }
        $dil = $this->session->userdata("flang");
        $this->lang->load($dil, $dil);


    }



}
