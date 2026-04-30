<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Map_standar_tarif extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'master/map_standar_tarif_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

	public function index() {
        $this->menu['active'] = 3;
        $data['standar'] = $this->map_standar_tarif_model->get_standar_tarif();
		$data['unit'] = $this->map_standar_tarif_model->get_kode_unit_instalasi();
		$data['bayar'] = $this->map_standar_tarif_model->get_kode_cara_bayar();
		$data['pemeriksaan'] = $this->map_standar_tarif_model->get_kode_pemeriksaan_produk();
		$data['kelas'] = $this->map_standar_tarif_model->get_kode_kelas();
        $this->render('master/map_standar_tarif', $data, $this->menu);
	}

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $data = $this->map_standar_tarif_model->get_standar_tarif_by_id($id);
			foreach ($data->result() as $row) {
                $re_data = array(
                    'kode' => $row->MSTDTRF_ID,
					'UnitInstalasi' => $row->MST_UNIT_INSTALASI_MINS_KODE,
                    'CaraBayar' => $row->REF_CARA_BAYAR_RCB_KODE,
					'Kelas' => $row->REF_KELAS_RKLS_KODE,
					'Pemeriksaan' => $row->MAP_PEMERIKSAAN_PRODUK_MPPR_ID,
					'isAktif' => $row->MSTDTRF_ISAKTIF
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('master/map_standar_tarif');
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
                'MSTDTRF_ID' => $_POST['kode'],
				'MST_UNIT_INSTALASI_MINS_KODE' => $_POST['UnitInstalasi'],
				'REF_CARA_BAYAR_RCB_KODE' => $_POST['CaraBayar'],
				'REF_KELAS_RKLS_KODE' => $_POST['Kelas'],
				'MAP_PEMERIKSAAN_PRODUK_MPPR_ID' => $_POST['Pemeriksaan'],
                'MSTDTRF_ISAKTIF' => $status,
				'MSTDTRF_USERUPDATE' => $this->session->userdata('userid')
            );
			
            $insert = $this->map_standar_tarif_model->insert($data);
			if ($insert == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data Standar Tarif berhasil disimpan');
            } else {
				$error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah Maping Standar Tarif', serialize($date), $this->session->userdata('username'), 'Maping Standar Tarif', 'maping', $_SERVER['REMOTE_ADDR'], '1');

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
                'MSTDTRF_ID' => $_POST['kode'],
				'MST_UNIT_INSTALASI_MINS_KODE' => $_POST['UnitInstalasi'],
				'REF_CARA_BAYAR_RCB_KODE' => $_POST['CaraBayar'],
				'REF_KELAS_RKLS_KODE' => $_POST['Kelas'],
				'MAP_PEMERIKSAAN_PRODUK_MPPR_ID' => $_POST['Pemeriksaan'],
                'MSTDTRF_ISAKTIF' => $status,
				'MSTDTRF_USERUPDATE' => $this->session->userdata('userid')
            );
			$id = $_POST['kode'];

            $update = $this->map_standar_tarif_model->update($data, $id);
            if ($update == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data Maping Standar Tarif berhasil diubah');
            } else {
				$error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('ubah maping Standar Tarif', $_POST['kode'], $this->session->userdata('username'), 'Maping Standar Tarif', 'maping', $_SERVER['REMOTE_ADDR'], '1');
        }
        redirect('master/map_standar_tarif');
        // end of update section
        /*         * ************************************************************************ */
    }

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $delete = $this->map_standar_tarif_model->delete($id);
            if ($delete == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data Maping Standar Tarif berhasil dihapus');
            } else {
				$error = getOraError($delete);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('hapus Standar Tarif', $_POST['id'], $this->session->userdata('username'), 'Maping Standar Tarif', 'Maping', $_SERVER['REMOTE_ADDR'], '1');
        }
    }

    // end of delete section
    /*     * ************************************************************************ */


    // search section
    /*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $standar = $this->map_standar_tarif_model->get_standar_tarif_by_name($key);
			foreach ($standar->result() as $row) {
				if ($row->MSTDTRF_ISAKTIF == 0) {
					$isaktif = '<span class="label label-important">Nonaktif</span>';
				} else {
					$isaktif = '<span class="label label-success">Aktif</span>';
				}
				echo '<tr id="' . $row->MSTDTRF_ID . '" class="value">';
				echo '<td>' . $row->MSTDTRF_ID . '</td>';
				echo '<td>' . $row->MINS_KODE . '</td>';
				echo '<td>' . $row->MINS_NAMA . '</td>';
				echo '<td>' . $row->RCB_NAMA . '</td>';
				echo '<td>' . $row->RKLS_NAMA . '</td>';
				echo '<td>' . $row->MPPR_NAMA . '</td>';
				echo '<td>' . $isaktif . '</td>';
				echo '</tr>';
            }
        } else {
            redirect('master/map_standar_tarif');
        }
    }
    // end of search section
    /*     * ************************************************************************ */

}