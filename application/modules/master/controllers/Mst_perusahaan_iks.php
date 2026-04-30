<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mst_perusahaan_IKS extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'master/mst_perusahaan_iks_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

    public function index() {
		$this->menu['active'] = 3;
        $data['carabayar'] = $this->mst_perusahaan_iks_model->get_cara_bayar();
        $data['kota'] = $this->mst_perusahaan_iks_model->get_kotakab();
        $data['perusahaan_iks'] = $this->mst_perusahaan_iks_model->get_mst_perusahaan_iks();
        $this->render('master/mst_perusahaan_iks', $data, $this->menu);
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
                'MPIKS_KODE' => $_POST['kode'],
                'MPIKS_NAMA' => $_POST['nama'],
                'MPIKS_ALAMAT' => $_POST['alamat'],
                'MPIKS_NOTELP' => $_POST['telp'],
                'MPIKS_FAX' => $_POST['fax'],
                'MPIKS_EMAIL' => $_POST['email'],
                'MPIKS_CP' => $_POST['cp'],
                'MPIKS_KODEPOS' => $_POST['kodePos'],
                'MPIKS_ISAKTIF' => $status,
                'REF_CARA_BAYAR_RCB_KODE' => $_POST['carabayar'],
                'REF_KOTAKAB_RKO_KODE' => $_POST['kota'],
                'MPIKS_TGL_AWAL' => dateReverse($_POST['tanggalAwal'], '/'),
                'MPIKS_TGL_AKHIR' => dateReverse($_POST['tanggalAkhir'], '/'),
				'MPIKS_USERUPDATE' => $this->session->userdata('userid')
            );
            
            $insert = $this->mst_perusahaan_iks_model->insert($data);
			if ($insert == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data perusahaan iks berhasil disimpan');
            } else {
				$error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah perusahaan iks', serialize($data), $this->session->userdata('username'), 'master perusahaan_iks', 'master', $_SERVER['REMOTE_ADDR'], $issukses);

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
                'MPIKS_KODE' => $_POST['kode'],
                'MPIKS_NAMA' => $_POST['nama'],
                'MPIKS_ALAMAT' => $_POST['alamat'],
                'MPIKS_NOTELP' => $_POST['telp'],
                'MPIKS_FAX' => $_POST['fax'],
                'MPIKS_EMAIL' => $_POST['email'],
                'MPIKS_CP' => $_POST['cp'],
                'MPIKS_KODEPOS' => $_POST['kodePos'],
                'MPIKS_ISAKTIF' => $status,
                'REF_CARA_BAYAR_RCB_KODE' => $_POST['carabayar'],
                'REF_KOTAKAB_RKO_KODE' => $_POST['kota'],
                'MPIKS_TGL_AWAL' => dateReverse($_POST['tanggalAwal'], '/'),
                'MPIKS_TGL_AKHIR' => dateReverse($_POST['tanggalAkhir'], '/'),
				'MPIKS_USERUPDATE' => $this->session->userdata('userid')
            );
			$id = $_POST['kode'];

            $update = $this->mst_perusahaan_iks_model->update($data, $id);
            if ($update == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data perusahaan iks berhasil diubah');
            } else {
				$error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('ubah perusahaan_iks', $_POST['kode'], $this->session->userdata('username'), 'master perusahaan_iks', 'master', $_SERVER['REMOTE_ADDR'], $issukses);
        }
        redirect('master/mst_perusahaan_iks');
        // end of update section
        /*         * ************************************************************************ */
    }

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $delete = $this->mst_perusahaan_iks_model->delete($id);
            if ($delete == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data perusahaan iks berhasil dihapus');
            } else {
				$error = getOraError($delete);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('hapus perusahaan_iks', $_POST['kode'], $this->session->userdata('username'), 'master perusahaan_iks', 'master', $_SERVER['REMOTE_ADDR'], $this->issukses);
        }
    }

    // end of delete section
    /*     * ************************************************************************ */


    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $perusahaan_iks = $this->mst_perusahaan_iks_model->get_mst_perusahaan_iks_by_id($id);
			foreach ($perusahaan_iks->result() as $row) {
                $re_data = array(
					'kode' => $row->MPIKS_KODE,
					'nama' => $row->MPIKS_NAMA,
					'alamat' => $row->MPIKS_ALAMAT,
					'telp' => $row->MPIKS_NOTELP,
					'fax' => $row->MPIKS_FAX,
					'kota' => $row->REF_KOTAKAB_RKO_KODE,
					'email' => $row->MPIKS_EMAIL,
					'cp' => $row->MPIKS_CP,
					'kodePos' => $row->MPIKS_KODEPOS,
					'isAktif' => $row->MPIKS_ISAKTIF,
					'carabayar' => $row->REF_CARA_BAYAR_RCB_KODE,
					'kota' => $row->REF_KOTAKAB_RKO_KODE,
					'tanggalawal' => $row->TGLAWAL,
					'tanggalakhir' => $row->TGLAKHIR,
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('master/mst_perusahaan_iks');
        }
    }

    // search section
    /*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $perusahaan_iks = $this->mst_perusahaan_iks_model->get_mst_perusahaan_iks_by_name($key);
			foreach ($perusahaan_iks->result() as $row) {
				if ($row->MPIKS_ISAKTIF == 0) {
					$isaktif = '<span class="label label-important">Nonaktif</span>';
				} else {
					$isaktif = '<span class="label label-success">Aktif</span>';
				}
				echo '<tr id="' . $row->MPIKS_KODE . '" class="value">';
				echo '<td>' . $row->MPIKS_KODE . '</td>';
				echo '<td>' . $row->MPIKS_NAMA . '</td>';
				echo '<td>' . $row->MPIKS_ALAMAT . '</td>';
				echo '<td>' . $row->RKO_NAMA . '</td>';
				echo '<td>' . $row->MPIKS_KODEPOS . '</td>';
				echo '<td>' . $row->MPIKS_NOTELP . '</td>';
				echo '<td>' . $row->MPIKS_FAX . '</td>';
				echo '<td>' . $isaktif . '</td>';
				echo '</tr>';
			}
        } else {
            redirect('master/mst_perusahaan_iks');
        }
    }
//
    // end of search section
    /*     * ************************************************************************ */

}
