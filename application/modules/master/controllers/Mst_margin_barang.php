<?php
if (!defined('BASEPATH')) {
	exit('No direct script access allowed');
}


class Mst_margin_barang extends MY_Controller
{

	public function __construct()
	{
		parent::__construct();

		$model = array(
			'master/mst_margin_barang_model',
			'referensi/ref_cara_bayar_model',
		);
		$this->load->model($model);
		$this->load->library('form_validation');
		$this->menu['top_menu'] = true;

		/*
	refernsi table
	SELECT * FROM SET_PPN_BARANG;
	SELECT * FROM SET_MARGIN_BARANG;
	 */

	}

	public function index()
	{

		$action = isset($_POST['hiddenAction']) ? $_POST['hiddenAction'] : '';
		//echo "<pre>"; print_r($_POST); echo "</pre>";die;
		if ($action == "tambah") {
			$fields = array(
				$_POST['kode'],
				$_POST['tglAwal'],
				$_POST['tglAkhir'],
				$_POST['hargaMinimum'],
				$_POST['hargaMaksimum'],
				$_POST['persentase'],
				$_POST['isaktif'],
				//'SMARB_LASTUPDATE' => $_POST['kode'],
				$this->session->userdata('userid'),
			);

			$insert = $this->mst_margin_barang_model->insert($fields);
			if ($insert) {
				redirect('/master/mst_margin_barang', 'refresh');
			}
		} else if ($action == "edit") {
			$fields = array(
				$_POST['tglAwal'],
				$_POST['tglAkhir'],
				$_POST['hargaMinimum'],
				$_POST['hargaMaksimum'],
				$_POST['persentase'],
				$_POST['isaktif'],
				$this->session->userdata('userid'),
			);
			$id = $_POST['kode'];
			$update = $this->mst_margin_barang_model->update($fields, $id);
			if ($update) {
				redirect('/master/mst_margin_barang', 'refresh');
			}
		} else if (($action == "hapus")) {
			$id = $_POST['id'];
			$update = $this->mst_margin_barang_model->delete($id);
			if ($update) {
				redirect('/master/mst_margin_barang', 'refresh');
			}
		}

		$data['margin_barang'] = $this->mst_margin_barang_model->get_margin_barang()->result_array();
		$data['margin_barang_jenis_barang'] = $this->mst_margin_barang_model->get_margin_barang_per_jenis_barang()->result_array();
		$data['jenis_barang'] = $this->mst_margin_barang_model->get_by('REF_JENIS_BARANG_MEDIS', "RJBRGM_ISAKTIF = 1", false, array('sortBy' => array('RJBRGM_NAMA' => 'asc',),));
		$data['user_id'] = $this->session->userdata('userid');
		$data['fullname'] = $this->session->userdata('fullname');
		$this->render('mst_margin_barang', $data, $this->menu, false);

	}

	/*Margin tambahan */
	public function margin_tambahan()
	{
		$action = isset($_POST['hiddenAction']) ? $_POST['hiddenAction'] : '';
		$this->load->model('farmasi/farmasi_model', 'farmasi_model');
		$data['jenis_margin'] = $this->farmasi_model->get_by('REF_JENIS_MARGIN', "RJM_ISAKTIF = 1", false, array(
			'sortBy' => array(
				'RJM_KODE' => 'asc',
			),
		));

		if ($action == "tambah") {
			$fields = array(
				$_POST['kode'],
				$_POST['tglAwal'],
				$_POST['tglAkhir'],
				$_POST['hargaMinimum'],
				$_POST['hargaMaksimum'],
				$_POST['persentase'],
				$_POST['isaktif'],
				//'SMARB_LASTUPDATE' => $_POST['kode'],
				$this->session->userdata('userid'),
			);

			$insert = $this->mst_margin_barang_model->insert($fields);
			if ($insert) {
				redirect('/master/mst_margin_barang/margin_tambahan', 'refresh');
			}
		} else if ($action == "edit") {
			$fields = array(
				$_POST['tglAwal'],
				$_POST['tglAkhir'],
				$_POST['hargaMinimum'],
				$_POST['hargaMaksimum'],
				$_POST['persentase'],
				$_POST['isaktif'],
				$this->session->userdata('userid'),
			);
			$id = $_POST['kode'];
			$update = $this->mst_margin_barang_model->update($fields, $id);
			if ($update) {
				redirect('/master/mst_margin_barang/margin_tambahan', 'refresh');
			}
		} else if (($action == "hapus")) {
			$id = $_POST['id'];
			$update = $this->mst_margin_barang_model->delete($id);
			if ($update) {
				redirect('/master/mst_margin_barang/margin_tambahan', 'refresh');
			}
		}

		$data['margin_barang'] = $this->mst_margin_barang_model->get_margin_barang()->result_array();
		$data['user_id'] = $this->session->userdata('userid');
		$data['fullname'] = $this->session->userdata('fullname');
		$this->render('mst_margin_tambahan', $data, $this->menu, false);
	}

	public function load_margin_tambahan()
	{
		$model = array(
			'master/mst_stok_opname_model',
			'referensi/set_gudang_barang_medis',
		);
		$this->load->model($model);
		$SMT_RJM_KODE = $this->uri->segment(4);
		$result_unit = $this->mst_margin_barang_model->load_data_margin_tambahan($SMT_RJM_KODE);

		foreach ($result_unit as $key => $value) {
			$result_unit[$key]['SMT_TGL_AWAL'] = date('m/d/Y', strtotime($value['SMT_TGL_AWAL']));
			$result_unit[$key]['SMT_TGL_AKHIR'] = date('m/d/Y', strtotime($value['SMT_TGL_AKHIR']));
		}

		$format_data = json_encode($result_unit);
		echo $format_data;
	}

	public function simpan_margin_tambahan()
	{
		$jenis_margin_selected = $_POST['jenis_margin_selected'];
		$data_simpan = $_POST['data_simpan'];

		if ($jenis_margin_selected) {
			$hasil_eksekusi = $this->mst_margin_barang_model->insert_update($jenis_margin_selected, $data_simpan);
			echo $hasil_eksekusi;
			if ($hasil_eksekusi) {
				redirect('/master/mst_margin_barang', 'refresh');
			}
		}
	}

	public function delete_margin_tambahan()
	{
		$id_delete = $_POST['id_delete'];
		if ($id_delete) {
			$respon_delete = $this->mst_margin_barang_model->delete_margin_tambahan($id_delete);
		}
		echo $respon_delete;
	}

	/* End Margin tambahan */

	/* seting margin cara bayar */
	public function standar_margin_cara_bayar()
	{
		$action = isset($_POST['hiddenAction']) ? $_POST['hiddenAction'] : '';
		$this->load->model('farmasi/farmasi_model', 'farmasi_model');
		$data['jenis_margin'] = $this->farmasi_model->get_by('REF_JENIS_MARGIN', "RJM_ISAKTIF = 1", false, array(
			'sortBy' => array(
				'RJM_KODE' => 'asc',
			),
		));

		if ($action == "tambah") {
			$fields = array(
				$_POST['kode'],
				$_POST['tglAwal'],
				$_POST['tglAkhir'],
				$_POST['hargaMinimum'],
				$_POST['hargaMaksimum'],
				$_POST['persentase'],
				$_POST['isaktif'],
				//'SMARB_LASTUPDATE' => $_POST['kode'],
				$this->session->userdata('userid'),
			);

			$insert = $this->mst_margin_barang_model->insert($fields);
		} else if ($action == "edit") {
			$fields = array(
				$_POST['tglAwal'],
				$_POST['tglAkhir'],
				$_POST['hargaMinimum'],
				$_POST['hargaMaksimum'],
				$_POST['persentase'],
				$_POST['isaktif'],
				$this->session->userdata('userid'),
			);
			$id = $_POST['kode'];
			$update = $this->mst_margin_barang_model->update($fields, $id);
		} else if (($action == "hapus")) {
			$id = $_POST['id'];
			$update = $this->mst_margin_barang_model->delete($id);
		}
		$data['margin_barang'] = $this->mst_margin_barang_model->get_margin_barang()->result_array();
		$data['user_id'] = $this->session->userdata('userid');
		$data['fullname'] = $this->session->userdata('fullname');
		$this->render('mst_standar_margin_cara_bayar.php', $data, $this->menu, false);
	}

	public function load_jenis_jaminan()
	{
		$name = $_POST['query'];
		if ($name) {
			$jenis_jaminan = $this->ref_cara_bayar_model->get_jenis_jaminan_by_name($name);
			$selet_paket_jaminan = array();
			foreach ($jenis_jaminan as $key => $value) {
				$selet_paket_jaminan[] = $value['RCB_NAMA'];
			}
			echo json_encode($selet_paket_jaminan);
		}
	}

	public function load_jenis_margin()
	{
		$jenis_margin = $this->ref_cara_bayar_model->get_by('REF_JENIS_MARGIN', "RJM_ISAKTIF = 1", false, array(
			'sortBy' => array(
				'RJM_KODE' => 'asc',
			),
		));
		$select_jenis_margin = array();
		foreach ($jenis_margin as $key => $value) {
			$select_jenis_margin[] = $value->RJM_NAMA;
		}
		echo json_encode($select_jenis_margin);
	}

	public function load_seting_margin_cara_bayar()
	{
		$result_unit = $this->mst_margin_barang_model->load_seting_margin_cara_bayar();
		$format_data = json_encode($result_unit);
		echo $format_data;
	}

	public function simpan_standar_margin_cara_bayar()
	{
		$data_simpan = $_POST['data_simpan'];

		foreach ($data_simpan as $key => $value) {
			if (isset($value['EDITED']) && $value['EDITED'] == 1 && !empty($value['RCB_NAMA']) && !empty($value['RJM_NAMA'])) {
				$RCB_NAMA = $value['RCB_NAMA'];
				$RCB_ID = $this->mst_margin_barang_model->get_cara_bayar_id_by_name($RCB_NAMA);
				$RCB_KODE = $RCB_ID->RCB_KODE;
				$RJM_NAMA = $value['RJM_NAMA'];
				$RJM_ID = $this->mst_margin_barang_model->get_jenis_margin_by_name($RJM_NAMA);
				$RJM_KODE = $RJM_ID->RJM_KODE;

				$fields = array(
					$RCB_KODE,
					$RJM_KODE,
					$this->session->userdata('userid'),
					$value['REF_CARA_BAYAR_RCB_KODE'],
					$value['REF_JENIS_MARGIN_RJM_KODE'],
				);
				$r = $this->mst_margin_barang_model->update_standar_margin($fields);
				echo $r;
				return false;

			} else if (empty($value['REF_CARA_BAYAR_RCB_KODE']) && empty($value['REF_JENIS_MARGIN_RJM_KODE'])) {
				if ($value['RCB_NAMA'] && $value['RJM_NAMA']) {

					$RCB_NAMA = $value['RCB_NAMA'];
					$RCB_ID = $this->mst_margin_barang_model->get_cara_bayar_id_by_name($RCB_NAMA);
					$RCB_KODE = $RCB_ID->RCB_KODE;
					$RJM_NAMA = $value['RJM_NAMA'];
					$RJM_ID = $this->mst_margin_barang_model->get_jenis_margin_by_name($RJM_NAMA);
					$RJM_KODE = $RJM_ID->RJM_KODE;
					$fields = array(
						$RCB_KODE,
						$RJM_KODE,
						$this->session->userdata('userid'),
					);

					$r = $this->mst_margin_barang_model->insert_standar_margin($fields);
					echo $r;
					return false;
				}

			} else {

			}

		}

		echo 2;

	}

	public function delete_standar_margin_cara_bayar()
	{
		$kode_delete = $_POST['id_delete'];
		$kode_delete = explode("-", $kode_delete);
		$return = $this->db->delete('MAP_STANDAR_JENIS_MARGIN', array(
			'REF_CARA_BAYAR_RCB_KODE' => $kode_delete[0],
			'REF_JENIS_MARGIN_RJM_KODE' => $kode_delete[1],
		));
		echo $return;
	}



	public function saveMarginJenisBarang()
	{
		// smjb_kode, rjbrgm_nama, smjb_tgl_awal, smjb_tgl_akhir, smjb_range_awal, smjb_range_akhir, smjb_persen_margin, smjb_isaktif, smjb_lastupdate, smjb_userupdate

		$object = array(
			'smjb_kode' =>$this->input->post('input_smjb_kode')?$this->input->post('input_smjb_kode'):substr(time(), 0, 5),
			'input_rjbrgm_kode' =>$this->input->post('input_rjbrgm_kode'),
			'smjb_tgl_awal' =>$this->input->post('input_smjb_tgl_awal'),
			'smjb_tgl_akhir' =>$this->input->post('input_smjb_tgl_akhir'),
			'smjb_range_awal' =>$this->input->post('input_smjb_range_awal')?$this->input->post('input_smjb_range_awal'):0,
			'smjb_range_akhir' =>$this->input->post('input_smjb_range_akhir')?$this->input->post('input_smjb_range_akhir'):0,
			'smjb_persen_margin' =>$this->input->post('input_smjb_persen_margin')?$this->input->post('input_smjb_persen_margin'):0,
			'smjb_isaktif' =>$this->input->post('input_smjb_isaktif')?$this->input->post('input_smjb_isaktif'):0,
			'smjb_lastupdate' =>$this->input->post('input_smjb_lastupdate'),
			'smjb_userupdate' =>$this->input->post('input_smjb_userupdate')
		);
	
		$this->db->trans_begin();

		if($this->input->post('input_smjb_kode')){
			$this->db->set('REF_JNS_BM_RJBRGM_KODE',$object['input_rjbrgm_kode']);
			$this->db->set('SMJB_TGL_AWAL',"TO_DATE('$object[smjb_tgl_awal]','DD/MM/YYYY')",FALSE);
			$this->db->set('SMJB_TGL_AKHIR',"TO_DATE('$object[smjb_tgl_akhir]','DD/MM/YYYY')",FALSE);
			$this->db->set('SMJB_RANGE_AWAL',$object['smjb_range_awal']);
			$this->db->set('SMJB_RANGE_AKHIR',$object['smjb_range_akhir']);
			$this->db->set('SMJB_PERSEN_MARGIN',$object['smjb_persen_margin']);
			$this->db->set('SMJB_ISAKTIF',$object['smjb_isaktif']);
			$this->db->set('SMJB_LASTUPDATE',"SYSDATE",FALSE);
			$this->db->set('SMJB_USERUPDATE',$this->session->userdata('userid'));
			$this->db->where('SMJB_KODE',$object['smjb_kode']);
			$this->db->update('SET_MARGIN_JENIS_BARANG');
		}else{
			$this->db->set('SMJB_KODE',$object['smjb_kode']);
			$this->db->set('REF_JNS_BM_RJBRGM_KODE',$object['input_rjbrgm_kode']);
			$this->db->set('SMJB_TGL_AWAL',"TO_DATE('$object[smjb_tgl_awal]','DD/MM/YYYY')",FALSE);
			$this->db->set('SMJB_TGL_AKHIR',"TO_DATE('$object[smjb_tgl_akhir]','DD/MM/YYYY')",FALSE);
			$this->db->set('SMJB_RANGE_AWAL',$object['smjb_range_awal']);
			$this->db->set('SMJB_RANGE_AKHIR',$object['smjb_range_akhir']);
			$this->db->set('SMJB_PERSEN_MARGIN',$object['smjb_persen_margin']);
			$this->db->set('SMJB_ISAKTIF',$object['smjb_isaktif']);
			$this->db->set('SMJB_LASTUPDATE',"SYSDATE",FALSE);
			$this->db->set('SMJB_USERUPDATE',$this->session->userdata('userid'));
			$this->db->insert('SET_MARGIN_JENIS_BARANG');
		}

		if ($this->db->trans_status() === TRUE) {
			$this->db->trans_commit();
			$res['status'] = 1;
			$res['msg'] = 'Berhasil menyimpan data.';
		} else {
			$this->db->trans_rollback();
			$res['status'] = 0;
			$res['msg'] = 'Gagal menyimpan data!';
		}

		echo json_encode($res);

	}

	public function deleteMarginJenisBarang()
	{
		if($this->input->post('input_smjb_kode')){
			$this->db->trans_begin();
			$this->db->where('SMJB_KODE',$this->input->post('input_smjb_kode'));
			$this->db->delete('SET_MARGIN_JENIS_BARANG');
			if ($this->db->trans_status() === TRUE) {
				$this->db->trans_commit();
				$res['status'] = 1;
				$res['msg'] = 'Berhasil menghapus data.';
			} else {
				$this->db->trans_rollback();
				$res['status'] = 0;
				$res['msg'] = 'Gagal menghapus data!';
			}
		}
		echo json_encode($res);
	}
	/* end of seting margin cara bayar */

}
