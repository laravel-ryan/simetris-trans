<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Set_printer_auto extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'referensi/set_printer_auto_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

    public function index() {
        $this->menu['active'] = 300;
        //php7:error validasi not empty di view
        $data = array(
        	'printer_auto' => array(),
        	'kode_printer' => array(),
        	'kode_dokumen' => array(),
        );
        $db_printer_auto = $this->set_printer_auto_model->get_printer_auto();
        if($db_printer_auto){
        	$data['printer_auto'] = $db_printer_auto->result();
        }
		$db_kode_printer = $this->set_printer_auto_model->get_kode_printer();
		if($db_printer_auto){
        	$data['kode_printer'] = $db_kode_printer->result();
        }
        $db_kode_dokumen = $this->set_printer_auto_model->get_kode_dokumen();
        if($db_kode_dokumen){
        	$data['kode_dokumen'] = $db_kode_dokumen->result();
        }
        $this->log_activity('view set printer auto', '', $this->session->userdata('username'), 'referensi set printer auto', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        $this->render('referensi/set_printer_auto', $data, $this->menu);
    }

    public function save() {
        // insert section
        /*         * ************************************************************************ */
        // create
        if (!empty($_POST['aksi']) && $_POST['aksi'] == 'create') {
            $issukses = '0';
			$kodeInsEx=!empty($_POST['KodeEx']) ? implode('|', $_POST['KodeEx']) : '';
            $data = array(
				'SPRINTA_ID' => $this->get_next_id(),
                'SPRINTA_IPUSER' => $_POST['ip'],
				'REF_PRINTER_RPRINT_KODE' => $_POST['kodeprinter'],
                'REF_CETAK_DOK_RCDOK_KODE' => $_POST['kodedok'],
				'SPRINTA_GENDER' => $_POST['gender'],
				'SPRINTA_USIA' => $_POST['usia'],
                'SPRINTA_IS_AUTO' => $_POST['isAuto'],
                'SPRINTA_ISAKTIF' => $_POST['isAktif'],
                'SPRINTA_MINS_KODE_EX' => $kodeInsEx,
                'SPRINTA_LASTUPDATE' =>   '',
                'SPRINTA_USERUPDATE' => $this->session->userdata('userid'),
            );
            $insert = $this->set_printer_auto_model->insert($data);
            if ($insert == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data referensi set printer auto berhasil disimpan');
            } else {
                $error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah referensi set printer auto', serialize($data), $this->session->userdata('username'), 'referensi set printer auto', 'referensi', $_SERVER['REMOTE_ADDR'], $issukses);

            // end of insert section
            /*             * ************************************************************************ */


            // update section
            /*             * ************************************************************************ */
        } else if (isset($_POST['aksi']) && $_POST['aksi'] == 'update') {
            $issukses = '0';
            $kodeInsEx=!empty($_POST['KodeEx']) ? implode('|', $_POST['KodeEx']) : '';
            $data = array(
                'SPRINTA_IPUSER' => $_POST['ip'],
                'REF_PRINTER_RPRINT_KODE' => $_POST['kodeprinter'],
                'REF_CETAK_DOK_RCDOK_KODE' => $_POST['kodedok'],
                'SPRINTA_GENDER' => $_POST['gender'],
                'SPRINTA_USIA' => $_POST['usia'],
                'SPRINTA_IS_AUTO' => $_POST['isAuto'],
                'SPRINTA_ISAKTIF' => $_POST['isAktif'],
                'SPRINTA_MINS_KODE_EX' => $kodeInsEx,
                'SPRINTA_LASTUPDATE' =>   '',
                'SPRINTA_USERUPDATE' => $this->session->userdata('userid'),
            );
			$id = $_POST['inputKode'];

            $update = $this->set_printer_auto_model->update($data, $id);
            if ($update == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data referensi set printer auto berhasil diubah');
            } else {
                $error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('edit referensi set printer auto', $id, $this->session->userdata('username'), 'referensi set printer auto', 'referensi', $_SERVER['REMOTE_ADDR'], $issukses);
        }
        redirect('referensi/set_printer_auto');
        // end of update section
        /*         * ************************************************************************ */
    }

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
            $issukses = '0';
            $id = $_POST['id'];
            $del = $this->set_printer_auto_model->delete($id);
            if ($del == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data referensi set printer auto berhasil dihapus');
            } else {
                $error = getOraError($del);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('delete referensi set printer auto', $_POST['id'], $this->session->userdata('username'), 'referensi set printer auto', 'referensi', $_SERVER['REMOTE_ADDR'], $issukses);
        }
    }

    // end of delete section
    /*     * ************************************************************************ */


    // search section
    /*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $printer_auto = $this->set_printer_auto_model->get_printer_auto_by_name($key);
			foreach ($printer_auto->result() as $row) {
                if (isset($row->SPRINTA_MINS_KODE_EX)){
                    $mins_kode=explode('|', $row->SPRINTA_MINS_KODE_EX);
                    $i=0;
                    $ex_unit='';
                    for ($i=0; $i < count($mins_kode); $i++) {                            
                        if ($ex_unit=='')
                        {
                            $nama_instalasi= CariNamaInstalasiByKode($mins_kode[$i]);
                            $ex_unit=$nama_instalasi;
                        } else {
                            $nama_instalasi= CariNamaInstalasiByKode($mins_kode[$i]);
                            $ex_unit=$ex_unit . ';' . $nama_instalasi;
                        }                                
                    }            
                }else{
                    $ex_unit='Tidak ada';
                }
				if($row->SPRINTA_GENDER=='L'){
                    $gender='Laki-laki';
                }elseif($row->SPRINTA_GENDER=='P'){
                    $gender='Perempuan';
                }else{
                    $gender='Semua Jenis Kelamin';
                }
                if($row->SPRINTA_USIA=='B'){
                    $katusia='Bayi';
                }elseif($row->SPRINTA_USIA=='D'){
                    $katusia='Dewasa';
                }else{
                    $katusia='Semua Umur';
                }
                if ($row->SPRINTA_ISAKTIF == 0) {
					$isaktif = '<span class="label label-important">Nonaktif</span>';
				} else {
					$isaktif = '<span class="label label-success">Aktif</span>';
				}
                if ($row->SPRINTA_IS_AUTO == 0) {
                    $isauto = 'Tidak Auto';
                } else {
                    $isauto = 'Auto';
                }
				echo '<tr id="' . $row->SPRINTA_ID . '" class="value">';
                echo '<td>' . $row->SPRINTA_ID . '</td>';
				echo '<td>' . $row->SPRINTA_IPUSER . '</td>';
				echo '<td>' . $row->RPRINT_NAMA . '</td>';
                echo '<td>' . $row->RCDOK_NAMA . '</td>';
				echo '<td>' . $gender . '</td>';
				echo '<td>' . $katusia . '</td>';
                echo '<td>' . $isauto . '</td>';
                echo '<td>' . $ex_unit . '</td>';
				echo '<td>' . $isaktif . '</td>';
				echo '</tr>';
            }
            $this->log_activity('cari referensi set printer auto', $_POST['key'], $this->session->userdata('username'), 'referensi set printer auto', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        } else {
            redirect('referensi/set_printer_auto');
        }
    }

//   
    // end of search section
    /*     * ************************************************************************ */

    function get_form_values() {
        if (!empty($_POST['id'])) {
		$re_data = null;
            $id = $_POST['id'];
            $printer_auto = $this->set_printer_auto_model->get_printer_auto_by_id($id);
            //print_r($printer_auto);
            foreach ($printer_auto->result() as $row) {
                $re_data = array(
					'id' => $row->SPRINTA_ID,
                    'ip' => $row->SPRINTA_IPUSER,
                    'ipprinter' => $row->RPRINT_IPADDR,
					'kodeprinter' => $row->REF_PRINTER_RPRINT_KODE,
                    'kodedokumen' => $row ->REF_CETAK_DOK_RCDOK_KODE,
					'gender' => $row->SPRINTA_GENDER,
					'usia' => $row->SPRINTA_USIA,
                    'isauto' => $row->SPRINTA_IS_AUTO,
                    'instex' => $row->SPRINTA_MINS_KODE_EX,
                    'isaktif' => $row->SPRINTA_ISAKTIF,
                );
            };
            echo json_encode($re_data);
        } else {
            redirect('referensi/set_printer_auto');
        }
    }
	
	function get_next_id() {
		$id = $this->set_printer_auto_model->get_next_id();
		return $id;
	}

    function filterByIp() {
        $printer = $this->set_printer_auto_model->get_printer_auto_by_ip($_POST['key']);

        foreach ($printer->result() as $row) {
            $isAktif = ($row->RPRINT_ISAKTIF == 1) ? '' : ' - Inactive'; 
            echo '<option value="' . $row->RPRINT_KODE . '">' . $row->RPRINT_NAMA . $isAktif . '</option>';
        }
    }

    function filterByIpKode() {
        $printer = $this->set_printer_auto_model->get_printer_auto_by_ip_kode($_POST['key'],$_POST['nama']);
        print_r($printer);
        foreach ($printer->result() as $row) {
            echo '<option value="' . $row->RPRINT_KODE . '">' . $row->RPRINT_NAMA . '</option>';
        }
    }
   

}

/*
     * file: set_printer_auto.php
     * location: application/controllers/referensi/
     */