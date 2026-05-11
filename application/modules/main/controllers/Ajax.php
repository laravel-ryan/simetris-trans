<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Ajax extends MY_Controller {

	public function __construct() {
		parent::__construct();
		$this->load->model(array('main/main_model'));
		header('Content-Type: application/json');
	}

	public function get_floating_news_tree() {
		$keyword = $this->input->get('q', TRUE);
		$kode_parent = $this->input->get('kode_parent', TRUE);
		$filter = array(
			'keyword' => $keyword,
			'kode_parent' => $kode_parent,
		);
		echo json_encode($this->main_model->getFloatingNewsTree($filter));
	}

	public function s2_modul() {
		$result = array(
			'status' => 0,
			'msg' => '',
			'results' => array()
		);
		$filter = $this->input->get();
		if (!empty($filter['search'])) {
			$data = $this->main_model->getModul($filter);
			if ($data) {
				foreach ($data as $row) {
					if (!empty($filter['formatted'])) {
						$result['results'][] = array(
							'id' => $row->MM_MODULID,
							'text' => '<div class="s2title">'.$row->MM_LABEL.'</div><p class="s2subtitle">'.$row->MM_ACTION.'</p>',
							'url' => site_url($row->MM_ACTION),
							'disabled' => false,
						);
					} else {
						$result['results'][] = array(
							'id' => $row->MM_MODULID,
							'text' => $row->MM_LABEL,
							'url' => site_url($row->MM_ACTION),
							'disabled' => false,
						);
					}
					
				}
				$result['status'] = 1;
			} else {
				$result['msg'] = 'Modul aplikasi tidak ditemukan!';
			}
		}
		header('Content-Type: application/json');
		echo json_encode($result);
	}

	public function get_notification($type='header') {
		$result = array(
			'status' => 1,
			'msg' => '',
			'data' => array(),
			'last_date' => '',
		);

		$kategori = array(
			'DEFAULT' => array(
				'icon' => 'fa-link', 
				'color' => '#000000', 
				'title' => 'Notifikasi',
				'url' => '#',
			),
			'BERKAS_EMR' => array(
				'icon' => 'fa-briefcase', 
				'color' => '#D32F2F', 
				'title' => 'Kelengkapan Berkas EMR',
				'url' => site_url('emr/form').'?noreg={{no_reg}}&toasttitle=Kelengkapan Berkas EMR&toastdesc={{keterangan}}',
			),
			'PULANG_H-1' => array(
				'icon' => 'fa-sign-out', 
				'color' => '#0D47A1', 
				'title' => 'Rencana Pulang H-1',
				'url' => site_url('emr/form').'?noreg={{no_reg}}',
			),
			'ESIGN_ULANG' => array(
				'icon' => 'fa-retweet', 
				'color' => '#F57C00', 
				'title' => 'Tanda Tangan Ulang',
				'url' => site_url('emr/form').'?noreg={{no_reg}}&ringkasanKeluar',
			),
			'SIAP_ESIGN' => array(
				'icon' => 'fa-pencil-square', 
				'color' => '#2E7D32', 
				'title' => 'Siap E-Sign',
				'url' => site_url('emr/form').'?noreg={{no_reg}}&ringkasanKeluar',
			),
		);

		$userid = $this->session->userdata('userid');
		$kode_pegawai = '';
		$user = $this->main_model->get_by('mst_user', "mu_userid = '$userid'", true);
		if (!empty($user)) {
			$kode_pegawai = $user->mst_peg_mpg_kode;
		}
		$params = array(
			'user_id' => $userid,
			'kode_pegawai' => $kode_pegawai,
			'limit_days' => $this->input->post('limit_days', TRUE),
			'last_date' => $this->input->post('last_date', TRUE),
			'include' => $this->input->post('include', TRUE),
		);

		// $data = $this->main_model->getGlobalNotification($params);

		if (!empty($data)) {
			ksort($data);
			foreach ($data as $key => &$value) {
				if (empty($value['keterangan'])) {
					$value['keterangan'] = '';
				}
				list($tglreg, $kat) = explode('|', $key);
				$result['last_date'] = $tglreg;
				if (!array_key_exists($kat, $kategori)) {
					$kat = 'DEFAULT';
				}
				$value = array_merge($value, $kategori[$kat]);
				if ($value['url']) {
					$value['url'] = str_replace(array('{{no_reg}}','{{keterangan}}'), array($value['no_reg'], $value['keterangan']), $value['url']);
					// if (!empty($value['keterangan'])) {
					// 	$value['url'] = str_replace('{{keterangan}}', $value['keterangan'], $value['url']);
					// }
				}
			}
			$result['data'] = $data;
		}
		
		header('Content-Type: application/json');
		echo json_encode($result);
	}

	public function get_notification_jml($type='header') {
		$result = array(
			'status' => 1,
			'msg' => '',
			'data' => array(),
			'last_date' => '',
		);

		$result['data_detail'] = array('NOTIFIKASI'=>0,'BERKAS_EMR'=>0,'PULANG_H1'=>0,'ESIGN_ULANG'=>0,'SIAP_ESIGN'=>0);
		$userid = $this->session->userdata('userid');
		$kode_pegawai = '';
		$user = $this->main_model->get_by('MST_USER', "MU_USERID = '$userid'", true);
		if (!empty($user)) {
			$kode_pegawai = $user->MST_PEG_MPG_KODE;
		}

		$include = array('berkas_emr', 'pulang_h-1', 'esign_ulang', 'siap_esign');
		if(!empty( $this->input->post('include') )){
			$include = $this->input->post('include', TRUE);
		}else{}
		$params = array(
			'user_id' => $userid,
			'kode_pegawai' => $kode_pegawai,
			'limit_days' => $this->input->post('limit_days', TRUE),
			'last_date' => $this->input->post('last_date', TRUE),
			'include' => $include,
		);
		$data = $this->main_model->getGlobalNotification($params);
		if ($data) {
			ksort($data);
			foreach ($data as $key => &$value) {
				if(!empty( $this->input->post('include') )){
					$result['data'][] = $value;
				}else{
					if (strpos($key, 'NOTIFIKASI')) { 
						$result['data_detail']['NOTIFIKASI']++;
					}else if (strpos($key, 'BERKAS_EMR')) { 
						$result['data_detail']['BERKAS_EMR']++;
					}else if (strpos($key, 'PULANG_H-1')) { 
						$result['data_detail']['PULANG_H1']++;
					}else if (strpos($key, 'ESIGN_ULANG')) { 
						$result['data_detail']['ESIGN_ULANG']++;
					}else if (strpos($key, 'SIAP_ESIGN')) { 
						$result['data_detail']['SIAP_ESIGN']++;
					}
				}
			}
		}
		
		header('Content-Type: application/json');
		echo json_encode($result);
	}

	public function debug_query()
	{
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => 'File log hari ini tidak ditemukan.'
		);

		$today = date('Y-m-d');
		$logFiles = array(
			FCPATH . 'logs/log-' . $today . '.log',
			FCPATH . 'logs/log-' . $today . '.txt',
			APPPATH . 'logs/log-' . $today . '.log',
			APPPATH . 'logs/log-' . $today . '.txt',
		);

		$logPath = '';
		foreach ($logFiles as $candidate) {
			if (is_file($candidate) && is_readable($candidate)) {
				$logPath = $candidate;
				break;
			}
		}

		if ($logPath !== '') {
			$logContent = @file_get_contents($logPath);
			if ($logContent !== FALSE) {
				$response['data'] = $this->getAllStringsAfterDebugQuery($logContent);
				$response['status'] = TRUE;
				$response['msg'] = '';
				$response['logFile'] = basename($logPath);
			} else {
				$response['msg'] = 'File log hari ini tidak dapat dibaca.';
			}
		}


		header('Content-Type: application/json');
		echo json_encode($response);
		exit;
	}

	protected function getAllStringsAfterDebugQuery(string $logContent): array
	{
		preg_match_all('/DEBUG_QUERY\s*[:=]?\s*(.*)$/m', $logContent, $matches);
		return array_map('trim', $matches[1] ?? []);
	}

}

/* End of file ajax.php */
/* Location: ./application/controllers/ajax.php */