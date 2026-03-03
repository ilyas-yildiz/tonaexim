<?php

class MY_Controller extends CI_Controller{

    public function __construct()
    {
        parent::__construct();

    }

    public function lang($lang)
    {
        if (empty($lang)){
            $this->session->set_userdata("lang", "tr");
        }else{
            $this->session->set_userdata("lang", $lang);
        }
        redirect(DrawPrevUrl());


    }

}