<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Map_kedatangan_pasien extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'master/map_kedatangan_pasien_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

	public function index() {
        $this->menu['active'] = 3;
        $data['kedatangan'] = $this->map_kedatangan_pasien_model->get_kedatangan_pasien();
		$data['bayar'] = $this->map_kedatangan_pasien_model->get_kode_cara_bayar();
		$data['unit'] = $this->map_kedatangan_pasien_model->get_kode_unit_instalasi();
		$data['prosedur'] = $this->map_kedatangan_pasien_model->get_kode_prosedur_masuk();
		$data['cara'] = $this->map_kedatangan_pasien_model->get_kode_cara_masuk();
		$data['pemeriksaan'] = $this->map_kedatangan_pasien_model->get_kode_pemeriksaan_produk();
        $this->render('master/map_kedatangan_pasien', $data, $this->menu);
	}

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $data = $this->map_kedatangan_pasien_model->get_kedatangan_pasien_by_id($id);
			foreach ($data->result() as $row) {
                $re_data = array(
                    'kode' => $row->MKPAS_ID,
                    'CaraBayar' => $row->REF_CARA_BAYAR_RCB_KODE,
					'UnitInstalasi' => $row->MST_UNIT_INSTALASI_MINS_KODE,
					'Prosedur' => $row->REF_PROSEDUR_MASUK_RPM_KODE,
					'Cara' => $row->REF_CARA_MASUK_RCM_KODE,
					'Pemeriksaan' => $row->MAP_PEMERIKSAAN_PRODUK_MPPR_ID,
					'rujukan' => $row->MKPAS_ISI_RUJUKAN,
					'administrasi' => $row->MKPAS_STATUS_ADM,
					'isAktif' => $row->MKPAS_ISAKTIF
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('master/map_kedatangan_pasien');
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
                'MKPAS_ID' => $_POST['kode'],
				'REF_CARA_BAYAR_RCB_KODE' => $_POST['CaraBayar'],
				'MST_UNIT_INSTALASI_MINS_KODE' => $_POST['UnitInstalasi'],
				'REF_PROSEDUR_MASUK_RPM_KODE' => $_POST['Prosedur'],
				'REF_CARA_MASUK_RCM_KODE' => $_POST['Cara'],
				'MAP_PEMERIKSAAN_PRODUK_MPPR_ID' => $_POST['Pemeriksaan'],
				'MKPAS_ISI_RUJUKAN' => $_POST['rujukan'],
				'MKPAS_STATUS_ADM' => $_POST['administrasi'],
                'MKPAS_ISAKTIF' => $status,
				'MKPAS_USERUPDATE' => $this->session->userdata('userid')
            );
			
            $insert = $this->map_kedatangan_pasien_model->insert($data);
			if ($insert == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data Kedatangan Pasien berhasil disimpan');
            } else {
				$error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah Maping Kedatangan Pasien', serialize($date), $this->session->userdata('username'), 'Maping Kedatangan Pasien', 'maping', $_SERVER['REMOTE_ADDR'], '1');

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
                'MKPAS_ID' => $_POST['kode'],
				'REF_CARA_BAYAR_RCB_KODE' => $_POST['CaraBayar'],
				'MST_UNIT_INSTALASI_MINS_KODE' => $_POST['UnitInstalasi'],
				'REF_PROSEDUR_MASUK_RPM_KODE' => $_POST['Prosedur'],
				'REF_CARA_MASUK_RCM_KODE' => $_POST['Cara'],
				'MAP_PEMERIKSAAN_PRODUK_MPPR_ID' => $_POST['Pemeriksaan'],
				'MKPAS_ISI_RUJUKAN' => $_POST['rujukan'],
				'MKPAS_STATUS_ADM' => $_POST['administrasi'],
                'MKPAS_ISAKTIF' => $status,
				'MKPAS_USERUPDATE' => $this->session->userdata('userid')
            );
			$id = $_POST['kode'];

            $update = $this->map_kedatangan_pasien_model->update($data, $id);
            if ($update == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data Maping Kedatangan Pasien berhasil diubah');
            } else {
				$error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('ubah maping Kedatangan Pasien', $_POST['kode'], $this->session->userdata('username'), 'Maping Kedatangan Pasien', 'maping', $_SERVER['REMOTE_ADDR'], '1');
        }
        redirect('master/map_kedatangan_pasien');
        // end of update section
        /*         * ************************************************************************ */
    }

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $delete = $this->map_kedatangan_pasien_model->delete($id);
            if ($delete == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data Maping Kedatangan Pasien berhasil dihapus');
            } else {
				$error = getOraError($delete);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('hapus Kedatangan Pasien', $_POST['id'], $this->session->userdata('username'), 'Maping Kedatangan Pasien', 'Maping', $_SERVER['REMOTE_ADDR'], '1');
        }
    }

    // end of delete section
    /*     * ************************************************************************ */


    // search section
    /*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $standar = $this->map_kedatangan_pasien_model->get_kedatangan_pasien_by_name($key);
			foreach ($standar->result() as $row) {
				if ($row->MKPAS_ISAKTIF == 0) {
					$isaktif = '<span class="label label-important">Nonaktif</span>';
				} else {
					$isaktif = '<span class="label label-success">Aktif</span>';
				}
				if($row->MKPAS_ISI_RUJUKAN == '0'){
					$rujukan = 'Tidak Isi Rujukan';
				}
				elseif($row->MKPAS_ISI_RUJUKAN == '1'){
					$rujukan = 'Isi Rujukan';
				}
				if($row->MKPAS_STATUS_ADM == '0'){
					$administrasi = 'Tidak Ada Administrasi';
				}
				elseif($row->MKPAS_STATUS_ADM == '1'){
					$administrasi = 'Dikenakan Administrasi';
				}
				echo '<tr id="' . $row->MKPAS_ID . '" class="value">';
				echo '<td>' . $row->MKPAS_ID . '</td>';
				echo '<td>' . $row->RCB_NAMA . '</td>';
				echo '<td>' . $row->MINS_NAMA . '</td>';
				echo '<td>' . $row->RPM_NAMA . '</td>';
				echo '<td>' . $row->RCM_NAMA . '</td>';
				echo '<td>' . $row->MPPR_NAMA . '</td>';
				echo '<td>' . $rujukan . '</td>';
				echo '<td>' . $administrasi . '</td>';
				echo '<td>' . $isaktif . '</td>';
				echo '</tr>';
            }
        } else {
            redirect('master/map_kedatangan_pasien');
        }
    }
    // end of search section
    /*     * ************************************************************************ */

}