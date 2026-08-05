<?php

/**
 * @author Esa Dwi Suryanta
 * @since 19/10/2017
 */
if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class karantina_labu extends MY_Controller {

	private $kodeMapping = array();

	public function __construct() {
		parent::__construct();
		$model = array(
			'menu_model',
			'uptd/karantina_labu_model'
		);
		$this->load->helper(array('uptd_helper'));
		$this->load->model($model);
		$this->menu['top_menu'] = TRUE;
		$this->kodeMapping = array(
			'titleMenu' => 'MONITORING KARANTINA LABU'
		);
	}

	public function index() {
		$this->menu['active'] = 3;
		$data['kodeMapping'] = $this->kodeMapping;
		$data['option_status_labu'] = $this->option_status_labu();
		$this->render('view_karantina_labu', $data, $this->menu, FALSE);
	}

	public function option_status_labu() {
		$data = array(
			array('kode' => '', 'nama' => 'Pengolahan', 'status_labu' => '1', 'lokasi_labu' => '2'),
			array('kode' => '', 'nama' => 'Dimusnahkan', 'status_labu' => '2', 'lokasi_labu' => '1')
		);
		return $data;
	}

	public function load_data() {
		$response = array(
			'valid' => true,
			'data' => array(),
			'draw' => intval($_GET['draw']),
			'recordsTotal' => 0,
			'recordsFiltered' => 0,
			'msg' => ''
		);

		$param = array(
			'start' => !empty($_GET['start']) ? $_GET['start'] : '0',
			'limit' => !empty($_GET['length']) ? ($_GET['start'] + $_GET['length']) : '0',
			'order_name' => ''
		);
		$data_order = $_GET['order'][0];
		if (!empty($data_order['column'])) {
			$param['order_name'] = strtoupper($_GET['columns'][$data_order['column']]['name'] . ' ' . $data_order['dir']);
		}
		$totalData = $this->karantina_labu_model->countData(array('order_name' => $param['order_name']));
		$dataResult = $this->karantina_labu_model->loadData($param);
		if ($dataResult) {
			$response['recordsTotal'] = $totalData;
			$response['recordsFiltered'] = $totalData;
			$rows = array();
			foreach ($dataResult->result_array() as $row) {
				$upper = array_change_key_case($row, CASE_UPPER);
				$upper['DT_RowClass'] = '';
				if ((int) $upper['IS_SKRINING'] === 1) {
					$upper['DT_RowClass'] = (int) $upper['IS_REAKTIF'] === 1
						? 'reaktif'
						: 'tidak-reaktif';
				}
				unset($upper['DT_ROWCLASS']);
				$rows[] = $upper;
			}
			$response['data'] = $rows;
		} else {
			$response['msg'] = 'Data tidak ditemukan';
		}
		echo json_encode($response);
	}

	public function save_data() {
		$response = array(
			'valid' => false,
			'sukses' => false,
			'msg' => ''
		);
		$post = $_POST['data'];
		if (!empty($post['KODE_TRANS_PENERIMAAN'])) {
			$response['valid'] = true;
			$data_result = $this->karantina_labu_model->saveData($post);
			if ($data_result) {
				$response['sukses'] = true;
				$response['msg'] = 'Data berhasil disimpan';
			} else {
				$response['msg'] = 'Data gagal disimpan';
			}
		} else {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman';
		}
		echo json_encode($response);
	}

}
