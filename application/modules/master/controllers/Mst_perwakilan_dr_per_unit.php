<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mst_perwakilan_dr_per_unit extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'master/mst_perwakilan_dr_per_unit_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

	public function index() {
        $this->menu['active'] = 3;
        $data['status'] = $this->mst_perwakilan_dr_per_unit_model->get_mst_perwakilan_dr_per_unit();
		$data['pelayanan'] = $this->mst_perwakilan_dr_per_unit_model->get_kode_unit();
		$data['pegawai'] = $this->mst_perwakilan_dr_per_unit_model->get_kode_pegawai();
		$data['pewakil'] = $this->mst_perwakilan_dr_per_unit_model->get_kode_pegawai_wakil();
		$data['bank'] = $this->mst_perwakilan_dr_per_unit_model->get_kode_bank();
        $this->render('master/mst_perwakilan_dr_per_unit', $data, $this->menu);
	}

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $data = $this->mst_perwakilan_dr_per_unit_model->get_mst_perwakilan_dr_per_unit_by_id($id);
			foreach ($data->result() as $row) {
                $re_data = array(
                    'kode' => $row->MPWDPU_KODE,
					'tglAwal' => $row->MPWDPU_TGL_AWAL,
					'tglAkhir' => $row->MPWDPU_TGL_AKHIR,
					'UnitPel' => $row->MST_UNIT_INSTALASI_MINS_KODE,
					'Pegawai' => $row->MST_PEGAWAI_MPG_KODE,
					'isWakil' => $row->MPWDPU_STATUS_WAKIL,
					'Bank' => $row->MST_BANK_MBA_KODE,
					'Norek' => $row->MPWDPU_NOREK,
					'Wakil' => $row->MST_PEGAWAI_MPG_KD,
					'isAktif' => $row->MPWDPU_ISAKTIF
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('master/mst_perwakilan_dr_per_unit');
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
			if (!empty($_POST['isWakil'])) {
				$wakil = 1;
			} else {
				$wakil = 0;
			}
            $data = array(
                'MPWDPU_KODE' => $_POST['kode'],
				'MPWDPU_TGL_AWAL' => dateInternational($_POST['tglAwal']),
				'MPWDPU_TGL_AKHIR' => dateInternational($_POST['tglAkhir']),
				'MST_UNIT_INSTALASI_MINS_KODE' => $_POST['UnitPel'],
				'MST_PEGAWAI_MPG_KODE' => $_POST['Pegawai'],
				'MPWDPU_STATUS_WAKIL' => $wakil,
				'MST_BANK_MBA_KODE' => $_POST['Bank'],
				'MPWDPU_NOREK' => $_POST['Norek'],
				'MST_PEGAWAI_MPG_KD' => $_POST['Wakil'],
                'MPWDPU_ISAKTIF' => $status,
				'MPWDPU_USERUPDATE' => $this->session->userdata('userid')
            );
			
            $insert = $this->mst_perwakilan_dr_per_unit_model->insert($data);
			if ($insert == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data Kedatangan Pasien berhasil disimpan');
            } else {
				$error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah Maping Kedatangan Pasien', serialize($data), $this->session->userdata('username'), 'Maping Kedatangan Pasien', 'maping', $_SERVER['REMOTE_ADDR'], '1');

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
			if (!empty($_POST['isWakil'])) {
				$wakil = 1;
			} else {
				$wakil = 0;
			}
            $data = array(
                'MPWDPU_KODE' => $_POST['kode'],
				'MPWDPU_TGL_AWAL' => dateInternational($_POST['tglAwal']),
				'MPWDPU_TGL_AKHIR' => dateInternational($_POST['tglAkhir']),
				'MST_UNIT_INSTALASI_MINS_KODE' => $_POST['UnitPel'],
				'MST_PEGAWAI_MPG_KODE' => $_POST['Pegawai'],
				'MPWDPU_STATUS_WAKIL' => $wakil,
				'MST_BANK_MBA_KODE' => $_POST['Bank'],
				'MPWDPU_NOREK' => $_POST['Norek'],
				'MST_PEGAWAI_MPG_KD' => $_POST['Wakil'],
                'MPWDPU_ISAKTIF' => $status,
				'MPWDPU_USERUPDATE' => $this->session->userdata('userid')
            );
			$id = $_POST['kode'];

            $update = $this->mst_perwakilan_dr_per_unit_model->update($data, $id);
            if ($update == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data Maping Kedatangan Pasien berhasil diubah');
            } else {
				$error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('ubah maping Kedatangan Pasien', $_POST['kode'], $this->session->userdata('username'), 'Maping Kedatangan Pasien', 'maping', $_SERVER['REMOTE_ADDR'], '1');
        }
        redirect('master/mst_perwakilan_dr_per_unit');
        // end of update section
        /*         * ************************************************************************ */
    }

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $delete = $this->mst_perwakilan_dr_per_unit_model->delete($id);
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
            $standar = $this->mst_perwakilan_dr_per_unit_model->get_mst_perwakilan_dr_per_unit_by_name($key);
			foreach ($standar->result() as $row) {
                    if ($row->MPWDPU_ISAKTIF == 0) {
                        $isaktif = '<span class="label label-important">Nonaktif</span>';
                    } else {
                        $isaktif = '<span class="label label-success">Aktif</span>';
                    }if ($row->MPWDPU_STATUS_WAKIL == 1) {
                        $iswakil = '<span class="label label-success">Diwakilkan</span>';
                    } else {
                        $iswakil = '<span class="label label-important">Tidak Diwakilkan</span>';
                    }
					echo '<tr id="' . $row->MPWDPU_KODE . '" class="value">';
                    echo '<td>' . $row->MPWDPU_KODE . '</td>';
					echo '<td>' . $row->MPWDPU_TGL_AWAL . '</td>';
					echo '<td>' . $row->MPWDPU_TGL_AKHIR . '</td>';
                    echo '<td>' . $row->MINS_NAMA . '</td>';
					echo '<td>' . $row->DOKTER . '</td>';
					echo '<td>' . $iswakil . '</td>';
					echo '<td>' . $row->MBA_NAMA . '</td>';
					echo '<td>' . $row->MPWDPU_NOREK . '</td>';
					echo '<td>' . $row->WAKIL . '</td>';
                    echo '<td>' . $isaktif . '</td>';
                    echo '</tr>';
            }
        } else {
            redirect('master/mst_perwakilan_dr_per_unit');
        }
    }
    // end of search section
    /*     * ************************************************************************ */

}