<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Set_printer_komp extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'referensi/set_printer_komp_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

    public function index() {
        $this->menu['active'] = 300;
        $data['printer_komp'] = $this->set_printer_komp_model->get_printer_komp();
		$data['kode_cetak'] = $this->set_printer_komp_model->get_kode_cetak();
		$data['kode_printer'] = $this->set_printer_komp_model->get_kode_printer();
        $this->log_activity('view set printer komp', '', $this->session->userdata('username'), 'referensi set printer komp', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        $this->render('referensi/set_printer_komp', $data, $this->menu);
    }

    public function save() {
        // insert section
        /*         * ************************************************************************ */
        // create
        if (!empty($_POST['aksi']) && $_POST['aksi'] == 'create') {
            $issukses = '0';
			
			if(isset($_POST['isAuto'])) {
				$isAuto = '1';
			} else {
				$isAuto = '';
			}
			
            $data = array(
				'SPRINTA_ID' => $this->get_next_id(),
                'SPRINTA_IPUSER' => $_POST['ip'],
                'REF_CETAK_MKCTK_KODE' => $_POST['kodecetak'],
				'REF_PRINTER_RPRINT_KODE' => $_POST['kodeprinter'],
				'SPRINTA_GENDER' => $_POST['gender'],
				'SPRINTA_USIA' => $_POST['usia'],
				'SPRINTA_IS_AUTO' => $isAuto,
                'SPRINTA_ISAKTIF' => $_POST['isAktif'],
                'SPRINTA_LASTUPDATE' =>   '',
                'SPRINTA_USERUPDATE' => $this->session->userdata('userid'),
            );
            $insert = $this->set_printer_komp_model->insert($data);
            if ($insert == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data referensi set printer komp berhasil disimpan');
            } else {
                $error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah referensi set printer komp', serialize($data), $this->session->userdata('username'), 'referensi set printer komp', 'referensi', $_SERVER['REMOTE_ADDR'], $issukses);

            // end of insert section
            /*             * ************************************************************************ */


            // update section
            /*             * ************************************************************************ */
        } else if (isset($_POST['aksi']) && $_POST['aksi'] == 'update') {
            $issukses = '0';
			
			if(isset($_POST['isAuto'])) {
				$isAuto = '1';
			} else {
				$isAuto = '';
			}
			
            $data = array(
                'SPRINTA_IPUSER' => $_POST['ip'],
                'REF_CETAK_MKCTK_KODE' => $_POST['kodecetak'],
				'REF_PRINTER_RPRINT_KODE' => $_POST['kodeprinter'],
				'SPRINTA_GENDER' => $_POST['gender'],
				'SPRINTA_USIA' => $_POST['usia'],
				'SPRINTA_IS_AUTO' => $isAuto,
                'SPRINTA_ISAKTIF' => $_POST['isAktif'],
                'SPRINTA_LASTUPDATE' =>   '',
                'SPRINTA_USERUPDATE' => $this->session->userdata('userid'),
            );
			$id = $_POST['inputKode'];

            $update = $this->set_printer_komp_model->update($data, $id);
            if ($update == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data referensi set printer komp berhasil diubah');
            } else {
                $error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('edit referensi set printer komp', $id, $this->session->userdata('username'), 'referensi set printer komp', 'referensi', $_SERVER['REMOTE_ADDR'], $issukses);
        }
        redirect('referensi/set_printer_komp');
        // end of update section
        /*         * ************************************************************************ */
    }

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
            $issukses = '0';
            $id = $_POST['id'];
            $del = $this->set_printer_komp_model->delete($id);
            if ($del == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data referensi set printer komp berhasil dihapus');
            } else {
                $error = getOraError($del);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('delete referensi set printer komp', $_POST['id'], $this->session->userdata('username'), 'referensi set printer komp', 'referensi', $_SERVER['REMOTE_ADDR'], $issukses);
        }
    }

    // end of delete section
    /*     * ************************************************************************ */


    // search section
    /*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $printer_komp = $this->set_printer_komp_model->get_printer_komp_by_name($key);
			foreach ($printer_komp->result() as $row) {
				if ($row->SPRINTA_ISAKTIF == 0) {
					$isaktif = '<span class="label label-important">Nonaktif</span>';
				} else {
					$isaktif = '<span class="label label-success">Aktif</span>';
				}
				
				if($row->SPRINTA_IS_AUTO == 1) {
					$isAuto = 'Ya';
				} else {
					$isAuto = 'Tidak';
				}
				echo '<tr id="' . $row->SPRINTA_ID . '" class="value">';
				echo '<td>' . $row->SPRINTA_IPUSER . '</td>';
				echo '<td>' . $row->RCDOK_NAMA . '</td>';
				echo '<td>' . $row->RPRINT_NAMA . '</td>';
				echo '<td>' . $row->SPRINTA_GENDER . '</td>';
				echo '<td>' . $row->SPRINTA_USIA . '</td>';
				echo '<td>' . $isAuto . '</td>';
				echo '<td>' . $isaktif . '</td>';
				echo '</tr>';
            }
            $this->log_activity('cari referensi set printer komp', $_POST['key'], $this->session->userdata('username'), 'referensi set printer komp', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        } else {
            redirect('referensi/set_printer_komp');
        }
    }

//   
    // end of search section
    /*     * ************************************************************************ */

    function get_form_values() {
        if (!empty($_POST['id'])) {
		$re_data = null;
            $id = $_POST['id'];
            $printer_komp = $this->set_printer_komp_model->get_printer_komp_by_id($id);
			foreach ($printer_komp->result() as $row) {
                $re_data = array(
					'id' => $row->SPRINTA_ID,
                    'ip' => $row->SPRINTA_IPUSER,
                    'kodecetak' => $row->REF_CETAK_MKCTK_KODE,
					'kodeprinter' => $row->REF_PRINTER_RPRINT_KODE,
					'gender' => str_replace(' ','',$row->SPRINTA_GENDER),
					'usia' => str_replace(' ','',$row->SPRINTA_USIA),
					'isauto' => $row->SPRINTA_IS_AUTO,
                    'isaktif' => $row->SPRINTA_ISAKTIF,
                );
            };
            echo json_encode($re_data);
        } else {
            redirect('referensi/set_printer_komp');
        }
    }
	
	function get_next_id() {
		$id = $this->set_printer_komp_model->get_next_id();
		return $id;
	}

}

/*
     * file: set_printer_komp.php
     * location: application/controllers/referensi/
     */