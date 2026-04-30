<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Approval_kredensial_komite_etik extends MY_Controller {
    private $userSupervisor;

	public function __construct() {
		parent::__construct();
		$this->load->helper(array('sdm_helper'));
        $this->load->model(array('sdm/approval_kredensial_model'));
		$this->menu['top_menu'] = TRUE;

        $this->userSupervisorCuti = explode("|", USER_SUPERVISOR_CUTI);
        $this->setting_upload_file = 'upload_file_ekredensial';
        $this->setting_userSupervisor = 'etik';
	}

	public function index() {
        // echo "<pre>"; print_r($this->session->all_userdata()); echo "</pre>";die();
        $data['dtitle'] = 'Approval Kredensial Komite Etik';
        $data['username'] = $this->session->userdata('username');
        $data['loginAsSdmAdmin'] = $this->session->userdata('usergroupid') == GROUP_ADMIN_SDM ? '1' : '0';
        $data['loginAsSuperAdmin'] = $this->session->userdata('isadmin') ? '1' : '0';
		$data['loginAsSuperpage'] = 'etik';
        $this->render('sdm/view_approval_kredensial_sdm', $data, $this->menu, FALSE);
    }
	
}

/*
 * End of file Approval_kredensial_tim.php
 * Location: /application/modules/sdm/controllers
 */