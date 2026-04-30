<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

// by nanda
class Icd_10_code extends MY_Controller {

	public function __construct() {
		parent::__construct();
		$this->load->helper('master_helper');
		$this->load->model(array('master/icd_10_code_model'));
		$this->menu['top_menu'] = TRUE;
	}

	public function index() {
		$data = array();
		$this->menu['active'] = 1;
		$this->render('master/view_icd_10_code', $data, $this->menu, FALSE);
	}

	public function load() {
		$q = $this->input->post('q');
		$data = $this->icd_10_code_model->getDataBy($q);
		$res = array();
		if(!empty($data)) {
			foreach ($data as $key => $val) {
				foreach ($val as $k => $v) {
					$res[$key][strtolower($k)] = $v;
				}
			}
		}
		echo json_encode($res);
	}

	public function simpan() {
		$inputs = $this->input->post();
		$res = $this->icd_10_code_model->simpan($inputs);
		$sukses = !empty($res['status']) ? 1 : 0;
		$this->log_activity('master save', serialize($res), $this->session->userdata('username'), 'Ubah ICD 10 Code', 'Master', $_SERVER['REMOTE_ADDR'], $sukses);
		echo json_encode($res);
	}

}

/* End of file status_kunj_pasien.php */
/* Location: ./application/controllers/status_kunj_pasien.php */