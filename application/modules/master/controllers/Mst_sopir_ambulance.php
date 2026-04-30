<?php

 /*
 * Date        Author           Description
 * ----------  ---------------  ------------------------------------
 * 14-01-2021  Devita S         Initial
 */

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mst_sopir_ambulance extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'master/mst_sopir_ambulance_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }
	
	public function index() {
        $this->menu['active'] = 3;      
        $data['list_pegawai'] = $this->mst_sopir_ambulance_model->get_all_pegawai();
        $data['sopirambulance'] = $this->mst_sopir_ambulance_model->get_sopir_ambulance();
        $this->render('master/mst_sopir_ambulance', $data, $this->menu);
    }
	
	public function save() {
		$issukses = '0';

		if(!empty($_POST['aktif'])){
			$status = '1';
		}		
		else{
			$status = '0';
		}

        if(empty($_POST['kode'])){
            $this->db->select('TO_NUMBER(MSAMBUL_KODE) AS LAST_COUNTER'); 
            $obj = $this->db->get('MST_SOPIR_AMBULANCE')->row();
            if (empty($obj->LAST_COUNTER)) {
                $_POST['kode'] = '001';
            }else{
                $pad = '';
                $next = $obj->LAST_COUNTER+1;
                $cnt = 3-strlen($next);
                for ($i=0; $i < $cnt; $i++) { 
                    $pad.= '0';
                }
                $_POST['kode'] = $pad.$next;
            }
        }

        if(!empty($_POST['pegaktif'])){
            $statusPeg = 1;
            $kode=$_POST['inputNama2'];
            $namapegawai = $this->mst_sopir_ambulance_model->get_pegawai_by_id($kode);
            foreach ($namapegawai->result() as $row) {
                $nama=$row->MPG_NAMA;
            }
        }       
        else{
            $statusPeg = 0;
            $nama=$_POST['nama'];
            $kode=null;
        }
	      
        if (!empty($_POST['aksi']) && $_POST['aksi'] == 'create') {
            $data = array(
                'MSAMBUL_KODE' => $_POST['kode'],
                'MSAMBUL_NAMA' => $nama,
                'MST_PEG_MPG_KODE' => $kode,
                'MSAMBUL_IS_PEGAWAI' => $statusPeg,
                'MSAMBUL_ISAKTIF' => $status,      
				'MSAMBUL_USERUPDATE' => $this->session->userdata('userid')
            );
			
            $insert = $this->mst_sopir_ambulance_model->insert($data);

            if ($insert == '1') {
                $this->session->set_flashdata('success', 'Data master sopir ambulance berhasil disimpan');
            } else {
                	$error = getOraError($insert);
                    $this->session->set_flashdata('error', $error);
            }
			$this->log_activity('tambah sopir ambulance', serialize($date), $this->session->userdata('username'), 
				'master sopir ambulance', 'master', $_SERVER['REMOTE_ADDR'], $this->issukses);
        } 
		
		else if (isset($_POST['aksi']) && $_POST['aksi'] == 'update') {
		
			if(!empty($_POST['aktif'])){
				$status = 1;
			}		
			else{
				$status = 0;
			}
         
            if(!empty($_POST['pegaktif'])){
                $statusPeg = 1;
                $kode=$_POST['inputNama2'];
                $namapegawai = $this->mst_sopir_ambulance_model->get_pegawai_by_id($kode);
                foreach ($namapegawai->result() as $row) {
                    $nama=$row->MPG_NAMA;
                }
            }       
            else{
                $statusPeg = 0;
                $nama=$_POST['nama'];
                $kode=null;
            }

            $data = array(
                'MSAMBUL_KODE' => $_POST['kode'],
                'MSAMBUL_NAMA' => $nama,
                'MST_PEG_MPG_KODE' => $kode,
                'MSAMBUL_IS_PEGAWAI' => $statusPeg,
                'MSAMBUL_ISAKTIF' => $status,      
                'MSAMBUL_USERUPDATE' => $this->session->userdata('userid')
            );
			$id = $_POST['kode'];     
				
            $update = $this->mst_sopir_ambulance_model->update($data, $id);
			
            if ($update == '1') {
                $this->session->set_flashdata('success', 'Data master sopir ambulance berhasil diubah');
            } else {
                	$error = getOraError($insert);
                    $this->session->set_flashdata('error', $error);
            }
			$this->log_activity('edit sopir ambulance', $_POST, $this->session->userdata('username'), 
				'master sopir ambulance', 'master', $_SERVER['REMOTE_ADDR'], $issukses);
        }
        redirect('master/mst_sopir_ambulance');
        // end of update section
        /*         * ************************************************************************ */
    }
	
	function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $sopirambulance = $this->mst_sopir_ambulance_model->get_sopir_ambulance_by_id($id);			
            foreach ($sopirambulance->result() as $row) {
                $re_data = array(	
				'kode' => $row->MSAMBUL_KODE,
                'nama' => $row->MSAMBUL_NAMA,
                'idpeg'=> $row->MST_PEG_MPG_KODE,
                'isaktif' => $row->MSAMBUL_ISAKTIF,
                'pegaktif' => $row->MSAMBUL_IS_PEGAWAI
				);
            }
            echo json_encode($re_data);
        } else {
            redirect('master/mst_sopir_ambulance');
        }
    }
	
	public function del() {
        if (!empty($_POST['id'])) {
			$issukses = '0';
            $id = $_POST['id'];
            $del_sopir = $this->mst_sopir_ambulance_model->delete($id);
            if ($del_sopir == true) {
                $this->session->set_flashdata('success', 'Data master sopir ambulance berhasil dihapus');
            } else {
                	$error = getOraError($insert);
                    $this->session->set_flashdata('error', $error);
            }
			$this->log_activity('hapus sopir ambulance', $_POST, $this->session->userdata('username'), 
				'master sopir ambulance', 'master', $_SERVER['REMOTE_ADDR'], $issukses);
        }
    }
	
	function search() {
        if (!empty($_POST['key'])) {
            $key = strtolower($_POST['key']);
            $data = $this->mst_sopir_ambulance_model->get_sopirambulance_by_name($key);
			foreach ($sopirambulance->result() as $row) {
				if ($row->MSAMBUL_ISAKTIF == 0) {
					$isaktif = '<span class="label label-important">Nonaktif</span>';
				} else {
					$isaktif = '<span class="label label-success">Aktif</span>';
				}
                if ($row->MSAMBUL_IS_PEGAWAI == 0) {
                    $isPegawai = 'Tidak';
                } else {
                    $isPegawai = 'Ya';
                }

				echo '<tr id="' . $row->MSAMBUL_KODE . '" class="value">';
				echo '<td>' . $row->MSAMBUL_KODE . '</td>';
				echo '<td>' . $row->MSAMBUL_NAMA . '</td>';
				echo '<td>' . $isPegawai. '</td>'; 
                echo '<td>' . $isaktif . '</td>';
				echo '</tr>';
			}
        } else {
            redirect('master/mst_sopir_ambulance');
        }
    }


    function get_new_code() {
        
        $newCode = $this->mst_sopir_ambulance_model->get_new_code();          
        foreach ($newCode->result() as $row) {
            $re_data = array(   
                'newCode' => $row->NEW_CODE
            );
        }
        echo json_encode($re_data);
        
    }

		
}