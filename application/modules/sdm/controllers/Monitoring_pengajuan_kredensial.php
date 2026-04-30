<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Monitoring_pengajuan_kredensial extends MY_Controller {
	private $userSupervisorCuti;
	private $isGroupSupervisorCuti;

	public function __construct() {
		parent::__construct();
		$this->load->helper(array('sdm_helper'));
		$model = array('sdm/monitoring_pengajuan_kredensial_model', 'sdm/approval_kredensial_model');
		$this->load->model($model);
		$this->menu['top_menu'] = TRUE;

		$this->userSupervisorCuti = explode("|", USER_SUPERVISOR_CUTI);

		// user group
		$userGroupId = $this->session->userdata('usergrouplist');
		$isAdmin = $this->session->userdata('isadmin');
		$arrGroup = array(GROUP_PELAKSANA_PRESENSI, GROUP_SUPERVISOR_CUTI);
		
		$arrIntersect = array();
		if($userGroupId && $arrGroup) {
			$arrIntersect = array_intersect($userGroupId, $arrGroup);
		}

		$isGroupSupervisorCuti = FALSE;
		if (!empty($arrIntersect) || $isAdmin == '1') {
			$isGroupSupervisorCuti = TRUE;
		}        
		$this->isGroupSupervisorCuti = $isGroupSupervisorCuti;
	}

	public function index() {
		// $data['username'] = $this->session->userdata('username');
		// $data['loginAsSdmAdmin'] = $this->session->userdata('usergroupid') == GROUP_ADMIN_SDM ? TRUE : FALSE;
		// $data['loginAsSuperAdmin'] = $this->session->userdata('isadmin') ? TRUE : FALSE;
		// // $data['isGroupSupervisorCuti'] = $this->session->userdata('isadmin') ? TRUE : FALSE;
		// // $data['isGroupSupervisorCuti'] = in_array($this->session->userdata['userid'], explode("|", USER_SUPERVISOR_CUTI)) ? TRUE : FALSE;
		
		// $data['isGroupSupervisorCuti'] = $this->isGroupSupervisorCuti;
		// $data['isUserSupervisorCuti'] = in_array($this->session->userdata['userid'], $this->userSupervisorCuti) ? TRUE : FALSE;
		// $data['arrCutiTanpaEsign'] = json_encode($this->Monitoring_pengajuan_kredensial_model->arrCutiTanpaEsign);
		$data['loginAsSuperpage'] = 'kirim';

		$this->render('sdm/view_monitoring_pengajuan_kredensial', $data, $this->menu, FALSE);
	}

	public function submitPersetujuanKredensial() {
		$response = array(
			'status' => FALSE,
			'msg' => "Parameter yang dikirim tidak valid.",
			'data' => array(),
		);

        $d_input = $this->approval_kredensial_model->m_cdata_input($this->session->userdata('userid'));
        if(empty($d_input['MPG_KODE'])){
            echo json_encode($response);
            die();
        } else {
        	$post = $this->input->post();
        	$post['MPG_KODE'] = $d_input['MPG_KODE'];
	        if(!empty($post)){
	            $res = $this->monitoring_pengajuan_kredensial_model->submitPersetujuanKredensial($post);
	            if( $res ){
	                $response['status'] = TRUE;
					$response['msg'] = "Data berhasil di simpan";
	            }
	        }
			echo json_encode($response);
        }        
    }
}

/*
 * End of file trans_approval_cuti.php
 * Location: /application/modules/sdm/controllers
 */