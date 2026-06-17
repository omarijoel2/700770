<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends Admin_Controller 
{

	public function __construct()
	{
		parent::__construct();

		$this->load->model('model_auth');
	}

	public function test_password(){
		echo  $this->password_hash('password');
	}
	/* 
		Check if the login form is submitted, and validates the user credential
		If not submitted it redirects to the login page
	*/
	public function login()
	{

		$this->logged_in();

		$this->form_validation->set_rules('username', 'Username', 'required');
        $this->form_validation->set_rules('password', 'Password', 'required');

        if ($this->form_validation->run() == TRUE) {
            // true case
           	$email_exists = $this->model_auth->check_username($this->input->post('username'));

           	if($email_exists == TRUE) {
           		$login = $this->model_auth->login($this->input->post('username'), $this->input->post('password'));

           		if($login) {

           			$logged_in_sess = array(
           				'id' => $login['user_id'],
				        'username'  => $login['username'],
						'firstname' => $login['firstname'],
						'lastname' => $login['lastname'],
				        '700770_logged_in' => TRUE
					);

					$this->session->set_userdata($logged_in_sess);
           			redirect('dashboard', 'refresh');
           		}
           		else {
           			$this->data['errors'] = 'Incorrect username/password combination/ your account is inactive';
           			$this->render_template('login', $this->data);
           		}
           	}
           	else {
           		$this->data['errors'] = 'Username does not exists';

           		$this->render_template('login', $this->data);
           	}	
        }
        else {
            // false case
            $this->render_template('login');
        }	
	}

	/*
		clears the session and redirects to login page
	*/
	public function logout()
	{
		//removing session data 
		$this->session->unset_userdata('700770_logged_in'); 
		// $this->session->sess_destroy();
		redirect('auth/login', 'refresh');
	}

	public function password_hash($pass = '')
	{
		if($pass) {
			$password = password_hash($pass, PASSWORD_DEFAULT);
			return $password;
		}
	}

}
