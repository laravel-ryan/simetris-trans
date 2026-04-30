<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Map_kartu_pasien extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'master/map_kartu_pasien_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

	public function index() {
        $this->menu['active'] = 3;
        $data['kartu'] = $this->map_kartu_pasien_model->get_kartu_pasien();
		$data['unit'] = $this->map_kartu_pasien_model->get_kode_unit_instalasi();
		$data['bayar'] = $this->map_kartu_pasien_model->get_kode_cara_bayar();
		$data['pemeriksaan'] = $this->map_kartu_pasien_model->get_kode_pemeriksaan_produk();
        $this->render('master/map_kartu_pasien', $data, $this->menu);
	}

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $data = $this->map_kartu_pasien_model->get_kartu_pasien_by_id($id);
			foreach ($data->result() as $row) {
                $re_data = array(
                    'kode' => $row->MKRPAS_ID,
                    'jepas' => $row->MKRPAS_JNS_PASIEN,
					'UnitInstalasi' => $row->MST_UNIT_INTLS_MINS_KD,
                    'CaraBayar' => $row->REF_CR_BYR_RCB_KD,
					'Pemeriksaan' => $row->MAP_PMRKSN_PROD_MPPR_ID,
					'isAktif' => $row->MKRPAS_ISAKTIF
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('master/map_kartu_pasien');
        }
    }

    public function save() {
        // insert section
        /*         * ************************************************************************ */
        // create
        if (!empty($_POST['aksi']) && $_POST['aksi'] == 'create') {
			if (!empty($_POST['isAktif'])) {
				$status = 1;
			} else {
				$status = 0;
			}
            $data = array(
                'MKRPAS_ID' => $_POST['kode'],
                'MKRPAS_JNS_PASIEN' => $_POST['jepas'],
				'MST_UNIT_INTLS_MINS_KD' => $_POST['UnitInstalasi'],
				'REF_CR_BYR_RCB_KD' => $_POST['CaraBayar'],
				'MAP_PMRKSN_PROD_MPPR_ID' => $_POST['Pemeriksaan'],
                'MKRPAS_ISAKTIF' => $status,
				'MKRPAS_USERUPDATE' => $this->session->userdata('userid')
            );
			
            $insert = $this->map_kartu_pasien_model->insert($data);
			if ($insert == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data Maping Kartu Pasien berhasil disimpan');
            } else {
				$error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah maping kartu pasien', serialize($date), $this->session->userdata('username'), 'Maping Kartu Pasien', 'maping', $_SERVER['REMOTE_ADDR'], '1');

            // end of insert section
            /*             * ************************************************************************ */


            // update section
            /*             * ************************************************************************ */
        } else if (isset($_POST['aksi']) && $_POST['aksi'] == 'update') {
			if (!empty($_POST['isAktif'])) {
				$status = 1;
			} else {
				$status = 0;
			}
            $data = array(
                'MKRPAS_ID' => $_POST['kode'],
                'MKRPAS_JNS_PASIEN' => $_POST['jepas'],
				'MST_UNIT_INTLS_MINS_KD' => $_POST['UnitInstalasi'],
				'REF_CR_BYR_RCB_KD' => $_POST['CaraBayar'],
				'MAP_PMRKSN_PROD_MPPR_ID' => $_POST['Pemeriksaan'],
                'MKRPAS_ISAKTIF' => $status,
				'MKRPAS_USERUPDATE' => $this->session->userdata('userid')
            );
			$id = $_POST['kode'];

            $update = $this->map_kartu_pasien_model->update($data, $id);
            if ($update == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data Maping Kartu Pasien berhasil diubah');
            } else {
				$error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('ubah maping kartu pasien', $_POST['kode'], $this->session->userdata('username'), 'Maping Kartu Pasien', 'maping', $_SERVER['REMOTE_ADDR'], '1');
        }
        redirect('master/map_kartu_pasien');
        // end of update section
        /*         * ************************************************************************ */
    }

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $delete = $this->map_kartu_pasien_model->delete($id);
            if ($delete == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data Maping Kartu Pasien berhasil dihapus');
            } else {
				$error = getOraError($delete);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('hapus Kartu Pasien', $_POST['id'], $this->session->userdata('username'), 'Maping Kartu Pasien', 'Maping', $_SERVER['REMOTE_ADDR'], '1');
        }
    }

    // end of delete section
    /*     * ************************************************************************ */


    // search section
    /*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $kartu = $this->map_kartu_pasien_model->get_kartu_pasien_by_name($key);
			foreach ($kartu->result() as $row) {
				if ($row->MKRPAS_ISAKTIF == 0) {
					$isaktif = '<span class="label label-important">Nonaktif</span>';
				} else {
					$isaktif = '<span class="label label-success">Aktif</span>';
				}
				if($row->MKRPAS_JNS_PASIEN == '0'){
						$jepas = 'Pasien Lama';
					}
					elseif($row->MKRPAS_JNS_PASIEN == '1'){
						$jepas = 'Pasien Baru';
					}
				echo '<tr id="' . $row->MKRPAS_ID . '" class="value">';
				echo '<td>' . $row->MKRPAS_ID . '</td>';
				echo '<td>' . $jepas. '</td>';
				echo '<td>' . $row->MINS_NAMA . '</td>';
				echo '<td>' . $row->RCB_NAMA . '</td>';
				echo '<td>' . $row->MPPR_NAMA . '</td>';
				echo '<td>' . $isaktif . '</td>';
				echo '</tr>';
            }
        } else {
            redirect('master/map_kartu_pasien');
        }
    }
    // end of search section
    /*     * ************************************************************************ */

}