<?php
if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Farmasi extends CI_Controller {

	public function __construct() {
		parent::__construct();
		$this->load->model(array('farmasi/farmasi_model'));
		$this->load->helper(array('farmasi_helper'));
	}

	public function index(){
		echo 'This is no man land'; die;
	}

	/* By Nanda.W
	 * params (GET/POST): {
	 * no_rm: string //input no rm dalam format 8 digit tanpa separator
	 * tgl: string //tanggal resep dalam format DD-MM-YYYY, Default: '' akan dianggap sebagai hari ini
	 * jenis_pelayanan: string // kode jenis pelayanan 01|02|03|04|05|06
	 * }
	 */
	public function get_resep($no_rm='') {
		$res = array(
			'status' => 0, 
			'data' => array(),
			'msg' => '',
		);
		if (!$no_rm) {
			$no_rm = $this->input->get_post('no_rm', TRUE);
		}
		$tanggal = $this->input->get_post('tgl', TRUE); // DD-MM-YYYY
		$tgl_awal = $this->input->get_post('tgl_awal', TRUE);
		$jenis_pelayanan = $this->input->get_post('jenis_pelayanan', TRUE);
		$params = array(
			'no_rm' => $no_rm, 
			'with_status_racikan' => true,
			'jenis_pelayanan' => JNS_PLY_JALAN,
		);
		if ($tanggal) {
			$params['tgl_resep'] = $tanggal;
		} else if ($tgl_awal) {
			$params['tgl_awal'] = !empty($tgl_awal) ? $tgl_awal : '';
		} else {
			$params['today'] = true;
		}
		if ($jenis_pelayanan) {
			$params['jenis_pelayanan'] = $jenis_pelayanan;
		}
		if ($no_rm) {
			$data = $this->farmasi_model->cariDataResep($params);
			if ($data) {
				$resep = array();
				foreach ($data as $row) {
					$resep[] = array(
						'id_resep' => $row->TRESEP_ID, 
						'no_resep' => $row->TRESEP_NORESEP, 
						'no_rm' => $row->TRESEP_NOMR, 
						'no_reg' => $row->TRESEP_NOREG, 
						'nama_pasien' => $row->TRESEP_NAMA_PASIEN, 
						'nama_dokter' => $row->NAMA_LENGKAP_DOKTER ?: $row->NAMA_DOKTER, 
						'status_kode' => $row->TRESEP_STATUS, 
						'status_label' => refStatusResep($row->TRESEP_STATUS), 
						'is_resep_racikan' => $row->IS_RESEP_RACIKAN, 
						'no_kontainer' => $row->REF_KONT_OBAT_FAR_RKOF_KODE, 
						'no_kantong' => $row->TRESEP_KODE_KANTONG, 
						'ruang_asal_resep' => $row->RUANG_ASAL_RESEP,
						'depo' => $row->SGBRGM_KODE,
					);
				}
				$res['data'] = $resep;
			}
			$res['status'] = 1;
		} else {
			$res['msg'] = 'Parameter No RM tidak ditemukan!';
			$res['params'] = $params;
		}

		header('Content-Type: application/json');
		echo json_encode($res);
	}

	/* By Nanda.w
	 * params (GET/POST): {
	 *   $no_resep (string)
	 *   $status (string) : batal|batal-selesai|diambil|selesai|konfirmasi
	 * }
	 */
	public function update_status_resep($no_resep='',$status='diambil') {
		$res = array(
			'status' => 0, 
			'data' => array(),
			'msg' => '',
		);
		if (!$no_resep) {
			$no_resep = $this->input->get_post('no_resep', TRUE);
		}
		if (!$status) {
			$status = $this->input->get_post('status', TRUE);
		}
		if ($no_resep && $status) {
			$this->load->model('farmasi/resep_model');
			$res = $this->resep_model->ubahStatus($no_resep,$status);
		} else {
			$res['msg'] = 'Parameter No Resep tidak ditemukan!';
			$res['params'] = array(
				'no_resep' => $no_resep, 
				'status' => $status, 
			);
		}

		header('Content-Type: application/json');
		echo json_encode($res);
	}

}