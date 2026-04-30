<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mst_ambulance extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'master/mst_ambulance_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

    public function index() {
		$this->menu['active'] = 3;
        $data['ambulance'] = $this->mst_ambulance_model->get_mst_ambulance();
        $this->render('master/mst_ambulance', $data, $this->menu);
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
                'MAMBUL_KODE' => str_pad($this->mst_ambulance_model->getLastCode(), 3, '0', STR_PAD_LEFT), //$_POST['kode'],
                'MAMBUL_NOPOL' => $_POST['nopol'],
                'MAMBUL_NOINVENT' => $_POST['invent'],
                'MAMBUL_ISAC' => $_POST['ac'],
                'MAMBUL_JENIS' => $_POST['jenis'],
                'MAMBUL_ISAKTIF' => $status,
				'MAMBUL_USERUPDATE' => $this->session->userdata('userid')
            );
			$cari = $_POST['kode'];
            $hasilcari = $this->mst_ambulance_model->get_mst_ambulance_by_id($cari);
            foreach ($hasilcari->result() as $row) {
                if ($row->MAMBUL_KODE=="") {
                    $ada = 0;
                } else {
                    $ada = 1;
                }
            }
            if ($ada==1){
                $this->session->set_flashdata('success', 'Kode ambulance sudah ada. Data tidak ditambahkan');
            } else{
                $insert = $this->mst_ambulance_model->insert($data);
                if ($insert == '1') {
                   $issukses = '1';
                   $this->session->set_flashdata('success', 'Data ambulance berhasil disimpan');
                } else {
                    $error = getOraError($insert);
                    $this->session->set_flashdata('error', $error);
                }
            }
            $this->log_activity('tambah ambulance', serialize($date), $this->session->userdata('username'), 'master ambulance', 'master', $_SERVER['REMOTE_ADDR'], $issukses);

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
                'MAMBUL_KODE' => $_POST['kode'],
                'MAMBUL_NOPOL' => $_POST['nopol'],
                'MAMBUL_NOINVENT' => $_POST['invent'],
                'MAMBUL_ISAC' => $_POST['ac'],
                'MAMBUL_JENIS' => $_POST['jenis'],
                'MAMBUL_ISAKTIF' => $status,
				'MAMBUL_USERUPDATE' => $this->session->userdata('userid')
            );
			$id = $_POST['kode'];

            $update = $this->mst_ambulance_model->update($data, $id);
            if ($update == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data ambulance berhasil diubah');
            } else {
				$error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('ubah ambulance', $_POST['kode'], $this->session->userdata('username'), 'master ambulance', 'master', $_SERVER['REMOTE_ADDR'], $issukses);
        }
        redirect('master/mst_ambulance');
        // end of update section
        /*         * ************************************************************************ */
    }

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $delete = $this->mst_ambulance_model->delete($id);
            if ($delete == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data ambulance berhasil dihapus');
            } else {
				$error = getOraError($delete);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('hapus ambulance', $_POST['kode'], $this->session->userdata('username'), 'master ambulance', 'master', $_SERVER['REMOTE_ADDR'], $this->issukses);
        }
    }

    // end of delete section
    /*     * ************************************************************************ */


    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $ambulance = $this->mst_ambulance_model->get_mst_ambulance_by_id($id);
			foreach ($ambulance->result() as $row) {
                $re_data = array(
					'kode' => $row->MAMBUL_KODE,
					'nopol' => $row->MAMBUL_NOPOL,
					'invent' => $row->MAMBUL_NOINVENT,
					'ac' => $row->MAMBUL_ISAC,
                    'jenis' => $row->MAMBUL_JENIS,
					'isAktif' => $row->MAMBUL_ISAKTIF
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('master/mst_ambulance');
        }
    }

    function get_last_kode() {
        $last = $this->mst_ambulance_model->getLastCode();
        $last3digit = str_pad($last, 3, '0', STR_PAD_LEFT);
        echo json_encode(array('kode'=>$last3digit));
    }

    // search section
    /*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $ambulance = $this->mst_ambulance_model->get_mst_ambulance_by_name($key);
			foreach ($ambulance->result() as $row) {
				if ($row->MAMBUL_ISAKTIF == 0) {
					$isaktif = '<span class="label label-important">Nonaktif</span>';
				} else {
					$isaktif = '<span class="label label-success">Aktif</span>';
				}
                if ($row->MAMBUL_ISAC == 0) {
                    $isac = 'Tidak';
                } else {
                    $isac = 'Ya';
                }
                if ($row->MAMBUL_JENIS == 0) {
                    $isjenis = 'Pasien';
                } else {
                    $isjenis = 'Jenasah';
                }
				echo '<tr id="' . $row->MAMBUL_KODE . '" class="value">';
				echo '<td>' . $row->MAMBUL_KODE . '</td>';
				echo '<td>' . $row->MAMBUL_NOPOL . '</td>';
				echo '<td>' . $row->MAMBUL_NOINVET . '</td>';
				echo '<td>' . $isac . '</td>';
                echo '<td>' . $isjenis . '</td>';
				echo '<td>' . $isaktif . '</td>';
				echo '</tr>';
            }
        } else {
            redirect('master/mst_ambulance');
        }
    }
//
    // end of search section
    /*     * ************************************************************************ */

}
