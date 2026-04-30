<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Map_berkas_mr_tind extends MY_Controller {

    public function __construct() {
        parent::__construct(); 
        $model = array('menu_model', 'master/Map_berkas_mr_tind_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }
	
	public function index() {
         $this->menu['active'] = 3;       
         $data['list_berkasmr'] = $this->Map_berkas_mr_tind_model->getAllBerkasMr();
         $data['list_produk'] = $this->Map_berkas_mr_tind_model->getAllProduk();
         $data['list_berkasmrtind'] = $this->Map_berkas_mr_tind_model->get_berkasmrtind(); 

         $data['lastcode']=$this->Map_berkas_mr_tind_model->getLastCode(); 
    

         $this->render('master/map_berkas_mr_tind', $data, $this->menu);
    }
	
	public function save() {
		$issukses = '0';
		if(!empty($_POST['aktif'])){
			$status = 1;
		}		
		else{
			$status = 0;
		}
	  
        if (!empty($_POST['aksi']) && $_POST['aksi'] == 'create') {
            //$mtrfamb_kode = !empty($value['mtrfamb_kode']) ? "'".$value['mtrfamb_kode']."'" : 'SC_MST_TARIF_AMBULANCE.nextval'; 
            //getLastCode
            $data = array(  
                'MBMRT_KODE' => $this->Map_berkas_mr_tind_model->getLastCode(),//$_POST['kode'],
                'MST_BERKAS_MR_MBMR_KODE' => $_POST['berkasmr'],
                'MST_PRODUK_MPRO_KODE' => $_POST['produk'],
                'MBMRT_ISAKTIF' => $_POST['aktif']?"1":"0",
                'MBMRT_USERUPDATE' => $this->session->userdata('userid'),  
            );
			
            $insert = $this->Map_berkas_mr_tind_model->insert($data);

            if ($insert == '1') {
                $this->session->set_flashdata('success', 'Data master berkas MR Tindakan berhasil disimpan');
            } else {
                	$error = getOraError($insert);
                    $this->session->set_flashdata('error', $error);
            }
			$this->log_activity('tambah berkas MR Tindakan', serialize($date), $this->session->userdata('username'), 
				'master berkas MR Tindakan', 'master', $_SERVER['REMOTE_ADDR'], $this->issukses);
        } 
		
		else if (isset($_POST['aksi']) && $_POST['aksi'] == 'update') {
		
			if(!empty($_POST['aktif'])){
				$status = 1;
			}		
			else{
				$status = 0;
			}
            $data = array(  
                'MST_BERKAS_MR_MBMR_KODE' => $_POST['berkasmr'],
                'MST_PRODUK_MPRO_KODE' => $_POST['produk'],
                'MBMRT_ISAKTIF' => $_POST['aktif']?"1":"0",
                'MBMRT_USERUPDATE' => $this->session->userdata('userid'),  
            );
			$id = $_POST['kode'];
					
            $update = $this->Map_berkas_mr_tind_model->update($data, $id);
			
            if ($update == '1') {
                $this->session->set_flashdata('success', 'Data kamar rawat berhasil diubah');
            } else {
                	$error = getOraError($data);
                    $this->session->set_flashdata('error', $error);
            }
			$this->log_activity('edit berkas MR Tindakan', $_POST, $this->session->userdata('username'), 
				'master berkas MR Tindakan', 'master', $_SERVER['REMOTE_ADDR'], $issukses);
        }
        redirect('master/map_berkas_mr_tind');
        // end of update section
        /*         * ************************************************************************ */
    }
	
	function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $berkasmrtind = $this->Map_berkas_mr_tind_model->get_berkasmrtind_by_id($id);			
            foreach ($berkasmrtind->result() as $row) {
                $re_data = array(	 
                'id' => $row->MBMRT_KODE, 
                'berkasmrkode' => $row->MST_BERKAS_MR_MBMR_KODE,
                'produkkode' => $row->MST_PRODUK_MPRO_KODE, 
                'isaktif' => $row->MBMRT_ISAKTIF
    
				);
            }
            echo json_encode($re_data);
        } else {
            redirect('master/map_berkas_mr_tind');
        }
    }
	
 
     


	public function del() {
        if (!empty($_POST['id'])) {
			$issukses = '0';
            $id = $_POST['id'];
            $del_berkasmrtind = $this->Map_berkas_mr_tind_model->delete($id);
            if ($del_berkasmrtind == true) {
                $this->session->set_flashdata('success', 'Data master berkas MR Tindakan berhasil dihapus');
            } else {
                	$error = getOraError($id);
                    $this->session->set_flashdata('error', $error);
            }
			$this->log_activity('hapus berkas MR Tindakan', $_POST, $this->session->userdata('username'), 
				'master berkas MR Tindakan', 'master', $_SERVER['REMOTE_ADDR'], $issukses);
        }
    }
	 
   
	function search() {
        if (!empty($_POST['key'])) {
            $key = strtolower($_POST['key']);
            $data = $this->Map_berkas_mr_tind_model->get_berkasmrtind_by_name($key);
            foreach ($data->result() as $row) {
				if ($row->MBMRT_ISAKTIF == 0) {
					$isaktif = '<span class="label label-important">Nonaktif</span>';
				} else {
					$isaktif = '<span class="label label-success">Aktif</span>';
				} 
                echo '<tr id="' . $row->MBMRT_KODE . '" class="value">';  
                echo '<td>' . $row->MBMR_NAMA . '</td>';
                echo '<td>' . $row->MPRO_NAMA . '</td>'; 
				echo '<td>' . $isaktif . '</td>'; 
				echo '</tr>';
            }
             
        } else {
            redirect('master/map_berkas_mr_tind');
        }
    }
		
}