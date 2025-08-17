<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// class Test extends CI_Controller {

	/**
	 * Index Page for this controller.
	 *
	 * Maps to the following URL
	 * 		http://example.com/index.php/welcome
	 *	- or -
	 * 		http://example.com/index.php/welcome/index
	 *	- or -
	 * Since this controller is set as the default controller in
	 * config/routes.php, it's displayed at http://example.com/
	 *
	 * So any other public methods not prefixed with an underscore will
	 * map to /index.php/welcome/<method_name>
	 * @see https://codeigniter.com/userguide3/general/urls.html
	 */
	// public function index()
	// {

    //     $this->load->helper(array('form', 'url'));

    //             $this->load->helper(array('form', 'url'));

    //             $this->load->library('form_validation');

    //             $this->form_validation->set_rules('username', 'Username', 'required');
    //             $this->form_validation->set_rules('password', 'Password', 'required',
    //                     array('required' => 'You must provide a %s.')
    //             );
    //             $this->form_validation->set_rules('passconf', 'Password Confirmation', 'required');
    //             $this->form_validation->set_rules('email', 'Email', 'required');

	// 			// routing for the form to load in the browser
    //             if ($this->form_validation->run() == FALSE)
    //             {
    //                     $this->load->view('test');
    //             }
    //             else
    //             {
    //                     $this->load->view('formsuccess');
    //             }

	// }
// }

class Pageacess extends CI_Controller {


    public function index() {
		
        $this->load->helper(array('form', 'url'));
        $this->load->library('form_validation');
        $this->form_validation->set_rules('date', 'Date', 'required');
        $this->form_validation->set_rules('todo', 'To do', 'required');
        $this->form_validation->set_rules('remarks', 'Remarks', 'required');

        if ($this->form_validation->run() == FALSE)
        {
            $this->load->view('formtest');
        }
        else
        {
            $this->load->view('formsuccess');
        }
    }
}

?>