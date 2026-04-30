<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mst_kartu_non_tunai extends MY_Controller {

    public function __construct() {
        parent::__construct();
		$this->load->helper('mst_kartu_non_tunai_helper');
        $model = array('menu_model', 'master/mst_kartu_non_tunai_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }
	
	public function index() {
        $this->menu['active'] = 3;   
        $data['kntm'] = $this->mst_kartu_non_tunai_model->get_kntm();
        $this->render('master/mst_kartu_non_tunai', $data, $this->menu);
    }
	
	public function save() {
        if (!empty($_POST['aksi']) && $_POST['aksi'] == 'create') {
			
			if(!empty($_POST['aktif'])){
				$status = 1;
			}		
			else{
				$status = 0;
			}
	
            $data = array(
				'kode' => $_POST['kode'],
				'nokartu' => $_POST['nokartu'],
				'namapemilik' => $_POST['namapemilik'],
				'isaktif' => $status,
				'bank' => $_POST['bank'],
				'refjeniskartu' => $_POST['refjeniskartu'],       
				'userUpdate' => $this->session->userdata('userid')
            );
			
            $insert = $this->mst_kartu_non_tunai_model->insert($data);

            if ($insert == '1') {
                $this->session->set_flashdata('success', 'Data master kartu non tunai berhasil disimpan');
            } 
			else {
                	$error = getOraError($insert);
                    $this->session->set_flashdata('error', $error);
            }
			$this->log_activity('tambah kartu non tunai', serialize($date), $this->session->userdata('username'), 
				'master kartu non tunai', 'master', $_SERVER['REMOTE_ADDR'], $this->issukses);

        } 
		else if (isset($_POST['aksi']) && $_POST['aksi'] == 'update') {
			if(!empty($_POST['aktif'])){
				$status = 1;
			}		
			else{
				$status = 0;
			}
	
            $data = array(
				'kode' => $_POST['kode'],
				'nokartu' => $_POST['nokartu'],
				'namapemilik' => $_POST['namapemilik'],
				'isaktif' => $status,
				'bank' => $_POST['bank'],
				'refjeniskartu' => $_POST['refjeniskartu'],       
				'userUpdate' => $this->session->userdata('userid')				
            );
		
            $update = $this->mst_kartu_non_tunai_model->update($data);
			
            if ($update == '1') {
                $this->session->set_flashdata('success', 'Data kartu non tunai berhasil diubah');
            } 
			else {
                	$error = getOraError($insert);
                    $this->session->set_flashdata('error', $error);
            }
			$this->log_activity('edit kartu non tunai', $_POST, $this->session->userdata('username'), 
				'master kartu non tunai', 'master', $_SERVER['REMOTE_ADDR'], $this->issukses);
        }
        redirect('master/mst_kartu_non_tunai');
    }
	
	function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
			
            $data = $this->mst_kartu_non_tunai_model->get_kntm_by_id($id);
			
            while ($row = oci_fetch_array($data, OCI_RETURN_LOBS)) {
                $re_data = array(	
				'kode' => $row['MKNT_KODE'],
				'nokartu' => $row['MKNT_NOKARTU'],
				'namapemilik' => $row['MKNT_NAMA_PEMILIK'],
				'isaktif' => $row['MKNT_ISAKTIF'],
				'bank' => $row['MST_BANK_MBA_KODE'],				
				'refjeniskartu' => $row['REF_JENIS_KARTU_RJK_KODE']
				);
            }
            echo json_encode($re_data);
        } else {
            redirect('master/mst_kartu_non_tunai');
        }
    }
	
	public function del() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
			
            $del_kntm = $this->mst_kartu_non_tunai_model->delete($id);
			
            if ($del_kntm == true) {
                $this->session->set_flashdata('success', 'Data kartu non tunai berhasil dihapus');
            } 
			else {
                	$error = getOraError($insert);
                    $this->session->set_flashdata('error', $error);
            }
			$this->log_activity('hapus kartu non tunai', $_POST, $this->session->userdata('username'), 
			'master kartu non tunai', 'master', $_SERVER['REMOTE_ADDR'], $this->issukses);
        }
    }
	
	function search() {
        if (!empty($_POST['key'])) {
            $key = strtolower($_POST['key']);
			
            $data = $this->mst_kartu_non_tunai_model->view_kntm($key);
			
            while ($row = oci_fetch_array($data, OCI_RETURN_LOBS)) {
			
                if ($row['MKNT_ISAKTIF'] == 0) {
                    $isaktif = '<span class="label label-important">Nonaktif</span>';
                } else {
                    $isaktif = '<span class="label label-success">Aktif</span>';
                }
                echo '<tr id="' . $row['MKNT_KODE'] . '" class="value">';
					echo '<td>' . $row['MKNT_KODE'] . '</td>';
					echo '<td>' . $row['MKNT_NOKARTU'] . '</td>';
					echo '<td>' . $row['MKNT_NAMA_PEMILIK'] . '</td>';
					echo '<td>' . $isaktif . '</td>';
					echo '<td>' . $row['MBA_NAMA'] . '</td>';
					echo '<td>' . $row['RJK_NAMA'] . '</td>';                
                echo '</tr>';
            }

        } 
		else {
            redirect('master/mst_kartu_non_tunai');
        }
    }
	
		
}
	