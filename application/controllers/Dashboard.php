<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends Admin_Controller 
{

	public function __construct()
	{
		parent::__construct();
        $this->not_logged_in();
        $this->data['title'] = ucfirst('Dashboard'); // Capitalize the first letter
	}

    public function index(){
        $this->render_template('dashboard',$this->data);
    }

}
