<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Ref_status_kunj_pasien extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'referensi/ref_status_kunj_pasien_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }
	
	public function index() {
        $this->menu['active'] = 3;      
        $data['statuskunjpasien'] = $this->ref_status_kunj_pasien_model->get_statuskunjpasien();
        $this->render('referensi/ref_status_kunj_pasien', $data, $this->menu);
    }
	
	 public function save() {		
        if (!empty($_POST['aksi']) && $_POST['aksi'] == 'create') {
			$issukses = '0';
            $data = array(
                'RSKPAS_KODE' => $_POST['kode'],
                'RSKPAS_KATEGORI' => $_POST['kategoristatus'],
				'RSKPAS_NAMA' => $_POST['namastatus'],
                'RSKPAS_ISAKTIF' => !empty($_POST['isAktif'])? $_POST['isAktif']: '0',
				'RSKPAS_USERUPDATE' => $this->session->userdata('userid')
            );
			
            $insert = $this->ref_status_kunj_pasien_model->insert($data);
            if ($insert == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data referensi status kunjungan pasien berhasil disimpan');
            } else {
				$error = getOraError($insert);
				$this->session->set_flashdata('error', $error);
            }
			$this->log_activity('tambah status kunjungan pasien', serialize($data), $this->session->userdata('username'), 
				'referensi status kunjungan pasien', 'referensi', $_SERVER['REMOTE_ADDR'], '1');

        } 
		else if (isset($_POST['aksi']) && $_POST['aksi'] == 'update') {
			$issukses = '0';
            $data = array(
                'RSKPAS_KODE' => $_POST['kode'],
                'RSKPAS_KATEGORI' => $_POST['kategoristatus'],
				'RSKPAS_NAMA' => $_POST['namastatus'],
                'RSKPAS_ISAKTIF' => !empty($_POST['isAktif'])? $_POST['isAktif']: '0',
				'RSKPAS_USERUPDATE' => $this->session->userdata('userid')
            );
			$id = $_POST['kode'];
		
            $update = $this->ref_status_kunj_pasien_model->update($data, $id);
			if ($update == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data status kunjungan pasien diubah');
            } else {
				$error = getOraError($insert);
				$this->session->set_flashdata('error', $error);
            }
			$this->log_activity('edit status kunjungan pasien', $_POST, $this->session->userdata('username'), 
			'referensi status kunjungan pasien', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        }
        redirect('referensi/ref_status_kunj_pasien');
    }
	
	function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $data = $this->ref_status_kunj_pasien_model->get_statuskunjpasien_by_id($id);					
			foreach ($data->result() as $row) {
                $re_data = array(	
				'kode' => $row->RSKPAS_KODE,
                'kategoristatus' => $row->RSKPAS_KATEGORI,
				'namastatus' => $row->RSKPAS_NAMA,
                'isaktif' => $row->RSKPAS_ISAKTIF
				);
            }
            echo json_encode($re_data);
        } else {
            redirect('referensi/ref_status_kunj_pasien');
        }
    }
	
	public function del() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $del_statuskunjpasien = $this->ref_status_kunj_pasien_model->delete($id);
            if ($del_statuskunjpasien == true) {
                $this->session->set_flashdata('success', 'Data referensi status kunjungan pasien berhasil dihapus');
            } else {
                	$error = getOraError($insert);
                    $this->session->set_flashdata('error', $error);
            }
			$this->log_activity('hapus status kunjungan pasien', $_POST, $this->session->userdata('username'), 
				'referensi status kunjungan pasien', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        }
    }
	
		function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $data = $this->ref_status_kunj_pasien_model->view_statuskunjpasien($key);
			foreach ($data->result() as $row) {
                if ($row->RSKPAS_ISAKTIF == 0) {
                    $isaktif = '<span class="label label-important">Nonaktif</span>';
                } else {
                    $isaktif = '<span class="label label-success">Aktif</span>';
                }
				if($row->RSKPAS_KATEGORI == ''){
						$kategoristatus = '';
					}
					if($row->RSKPAS_KATEGORI == '0'){
						$kategoristatus = '';
					}
					elseif($row->RSKPAS_KATEGORI == '1'){
						$kategoristatus = 'Registrasi';
					}
					elseif($row->RSKPAS_KATEGORI == '2'){
						$kategoristatus = 'Pelayanan';
					}
					elseif($row->RSKPAS_KATEGORI == '3'){
						$kategoristatus = 'Pembayaran';
					}
					elseif($row->RSKPAS_KATEGORI == '4'){
						$kategoristatus = 'Keringanan';
					}
					elseif($row->RSKPAS_KATEGORI == '5'){
						$kategoristatus = 'piutang';
					}
                echo '<tr id="' . $row->RSKPAS_KODE . '" class="value">';
                	echo '<td>' . $row->RSKPAS_KODE . '</td>';
                	echo '<td>' . $kategoristatus . '</td>';
					echo '<td>' . $row->RSKPAS_NAMA . '</td>';
                	echo '<td>' . $isaktif . '</td>';
                echo '</tr>';
            }
        } 
		else {
            redirect('referensi/ref_status_kunj_pasien');
        }
    }
	
}