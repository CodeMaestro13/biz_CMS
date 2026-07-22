<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Campign extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		error_reporting(0);
		// exit();
	}

    public function shopAct()
    {
        $this->load->view('campaign/shopAct');
    }

	public function fssairegistration()
    {
        $this->load->view('campaign/fssairegistration');
    }

	public function udyamregistration()
    {
        $this->load->view('campaign/udyamregistration');
    }

    public function businessrestroallservices()
    {
        $this->load->view('campaign/businessrestroallservices');
    }


    







}