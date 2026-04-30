<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Ref_status_pegawai extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'referensi/ref_status_pegawai_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

	public function index() {
        $this->menu['active'] = 3;      
        $data['data'] = $this->ref_status_pegawai_model->get_statuspegawai();
        $this->render('referensi/ref_status_pegawai', $data, $this->menu);
    }
	
	
	 public function save() {
        // insert section
        /*         * ************************************************************************ */
        // create			
		if(!empty($_POST['aktif'])){
			$status = 1;
		}		
		else{
			$status = 0;
		}
	
        if (!empty($_POST['aksi']) && $_POST['aksi'] == 'create') {
            $data = array(
                'RJPG_KODE' => $_POST['kode'],
                'RJPG_NAMA' => $_POST['nama'],
                'RJPG_ISAKTIF' => $status,
				'RJPG_USERUPDATE' => $this->session->userdata('userid')
            );
			
			//print_r($data); exit;

            $insert = $this->ref_status_pegawai_model->insert($data);

            if ($insert == '1') {
                $this->session->set_flashdata('success', 'Data referensi status pegawai berhasil disimpan');
            } else {
                	$error = getOraError($insert);
                    $this->session->set_flashdata('error', $error);
            }
			$this->log_activity('tambah status pegawai', serialize($data), $this->session->userdata('username'), 
				'referensi status pegawai', 'referensi', $_SERVER['REMOTE_ADDR'], $this->issukses);

            // end of insert section
            /*             * ************************************************************************ */


            // update section
            /*             * ************************************************************************ */
        } 
		else if (isset($_POST['aksi']) && $_POST['aksi'] == 'update') {
		
			if(!empty($_POST['aktif'])){
				$status = 1;
			}		
			else{
				$status = 0;
			}
            $data = array(
                'RJPG_KODE' => $_POST['kode'],
                'RJPG_NAMA' => $_POST['nama'],
                'RJPG_ISAKTIF' => $status,
				'RJPG_USERUPDATE' => $this->session->userdata('userid')
			);
			$id = $_POST['kode'];
            $update = $this->ref_status_pegawai_model->update($data,$id);
            if ($update == '1') {
                $this->session->set_flashdata('success', 'Data status pegawaiberhasil diubah');
            } else {
                	$error = getOraError($insert);
                    $this->session->set_flashdata('error', $error);
            }
			$this->log_activity('edit status pegawai', $_POST, $this->session->userdata('username'), 'referensi status pegawai', 'referensi', $_SERVER['REMOTE_ADDR'], $this->issukses);
        }
        redirect('referensi/ref_status_pegawai');
        // end of update section
        /*         * ************************************************************************ */
    }
	
	function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $data = $this->ref_status_pegawai_model->get_statuspegawai_by_id($id);			
            //while ($row = oci_fetch_array($data, OCI_RETURN_LOBS)) {
			foreach ($data->result() as $row) {
                $re_data = array(	
				'kode' => $row->RJPG_KODE,
                'nama' => $row->RJPG_NAMA,
                'isaktif' => $row->RJPG_ISAKTIF
				);
            }
            echo json_encode($re_data);
        } else {
            redirect('referensi/ref_status_pegawai');
        }
    }
	
	//delete kolom
	 public function del() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $del_statuspegawai = $this->ref_status_pegawai_model->delete($id);
            if ($del_statuspegawai == true) {
                $this->session->set_flashdata('success', 'Data referensi status pegawai berhasil dihapus');
            } else {
                	$error = getOraError($insert);
                    $this->session->set_flashdata('error', $error);
            }
			$this->log_activity('hapus status pegawai', $_POST, $this->session->userdata('username'), 
				'referensi status pegawai', 'referensi', $_SERVER['REMOTE_ADDR'], $this->issukses);
        }
    }
	
//pencaraian
	function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $data = $this->ref_status_pegawai_model->view_statuspegawai($key);
            //while ($row = oci_fetch_array($data, OCI_RETURN_LOBS)) {
			foreach ($data->result() as $row) {
                if ($row->RJPG_ISAKTIF == 0) {
                    $isaktif = '<span class="label label-important">Nonaktif</span>';
                } else {
                    $isaktif = '<span class="label label-success">Aktif</span>';
                }
                echo '<tr id="' . $row->RJPG_KODE . '" class="value">';
                	echo '<td>' . $row->RJPG_KODE . '</td>';
                	echo '<td>' . $row->RJPG_NAMA . '</td>';
                	echo '<td>' . $isaktif . '</td>';
                echo '</tr>';
            }
//            } else {
//                echo '<tr>';
//                echo '<td colspan=4 align="center">maaf tidak ditemukan data yang cocok dengan kata kunci pencarian</td>';
//                echo '</tr>';
//            }
        } else {
            redirect('referensi/ref_status_pegawai');
        }
    }
	
	

}