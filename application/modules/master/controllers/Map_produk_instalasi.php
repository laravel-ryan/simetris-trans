<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Map_produk_instalasi extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'master/map_produk_instalasi_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

	public function index() {
        $this->menu['active'] = 3;
        $data['produkinst'] = $this->map_produk_instalasi_model->get_produk_instalasi();
		$data['unit'] = $this->map_produk_instalasi_model->get_kode_unit_instalasi();
		$data['produk'] = $this->map_produk_instalasi_model->get_kode_produk();
        $this->render('master/map_produk_instalasi', $data, $this->menu);
	}

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $data = $this->map_produk_instalasi_model->get_produk_instalasi_by_id($id);
			foreach ($data->result() as $row) {
                $re_data = array(
                    'kode' => $row->MPIN_ID,
					'UnitInstalasi' => $row->MPIN_MINS_KODE,
					'Produk' => $row->MPIN_MPRO_KODE,
					'isAktif' => $row->MPIN_ISAKTIF
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('master/map_produk_instalasi');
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
                'MPIN_ID' => $_POST['kode'],
				'MPIN_MINS_KODE' => $_POST['UnitInstalasi'],
				'MPIN_MPRO_KODE' => $_POST['Produk'],
                'MPIN_ISAKTIF' => $status,
				'MPIN_USERUPDATE' => $this->session->userdata('userid')
            );
			
            $insert = $this->map_produk_instalasi_model->insert($data);
			if ($insert == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data Produk Instalasi berhasil disimpan');
            } else {
				$error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah Maping Produk Instalasi', serialize($date), $this->session->userdata('username'), 'Maping Produk Instalasi', 'maping', $_SERVER['REMOTE_ADDR'], '1');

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
                'MPIN_ID' => $_POST['kode'],
				'MPIN_MINS_KODE' => $_POST['UnitInstalasi'],
				'MPIN_MPRO_KODE' => $_POST['Produk'],
                'MPIN_ISAKTIF' => $status,
				'MPIN_USERUPDATE' => $this->session->userdata('userid')
            );
			$id = $_POST['kode'];

            $update = $this->map_produk_instalasi_model->update($data, $id);
            if ($update == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data Maping Produk Instalasi berhasil diubah');
            } else {
				$error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('ubah maping Produk Instalasi', $_POST['kode'], $this->session->userdata('username'), 'Maping Produk Instalasi', 'maping', $_SERVER['REMOTE_ADDR'], '1');
        }
        redirect('master/map_produk_instalasi');
        // end of update section
        /*         * ************************************************************************ */
    }

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $delete = $this->map_produk_instalasi_model->delete($id);
            if ($delete == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data Maping Produk Instalasi berhasil dihapus');
            } else {
				$error = getOraError($delete);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('hapus Produk Instalasi', $_POST['id'], $this->session->userdata('username'), 'Maping Produk Instalasi', 'Maping', $_SERVER['REMOTE_ADDR'], '1');
        }
    }

    // end of delete section
    /*     * ************************************************************************ */


    // search section
    /*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $produkinst = $this->map_produk_instalasi_model->get_produk_instalasi_by_name($key);
			foreach ($produkinst->result() as $row) {
				if ($row->MPIN_ID == 0) {
					$isaktif = '<span class="label label-important">Nonaktif</span>';
				} else {
					$isaktif = '<span class="label label-success">Aktif</span>';
				}
				echo '<tr id="' . $row->MPIN_ID . '" class="value">';
				echo '<td>' . $row->MPIN_ID . '</td>';
				echo '<td>' . $row->MINS_KODE . '</td>';
				echo '<td>' . $row->MINS_NAMA . '</td>';
				echo '<td>' . $row->MPIN_MPRO_KODE . '</td>';
				echo '<td>' . $row->MPRO_NAMA . '</td>';
				echo '<td>' . $isaktif . '</td>';
				echo '</tr>';
            }
        } else {
            redirect('master/map_produk_instalasi');
        }
    }
    // end of search section
    /*     * ************************************************************************ */

}