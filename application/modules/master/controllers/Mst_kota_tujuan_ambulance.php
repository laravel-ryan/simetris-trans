<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mst_kota_tujuan_ambulance extends MY_Controller {

    public function __construct() {
        parent::__construct(); 
        $model = array('menu_model', 'master/Mst_kota_tujuan_ambulance_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }
	
	public function index() {
         $this->menu['active'] = 3;       
         $data['list_kotakab'] = $this->Mst_kota_tujuan_ambulance_model->getAllKotaKab();
         $data['list_kecamatan'] = $this->Mst_kota_tujuan_ambulance_model->getAllKecamatan();
         $data['list_kotatujuanambulance'] = $this->Mst_kota_tujuan_ambulance_model->get_kotatujuanambulance(); 

         $data['lastcode']=$this->Mst_kota_tujuan_ambulance_model->getLastCode(); 
    

         $this->render('master/mst_kota_tujuan_ambulance', $data, $this->menu);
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
            $data = array(  
                'MKTAMBUL_KODE' => $this->Mst_kota_tujuan_ambulance_model->getLastCode(),//$_POST['kode'],
                'MKTAMBUL_NAMA_TUJUAN' => $_POST['namatujuan'],
                'REF_KOTAKAB_RKO_KODE' => $_POST['kotakab'],
                'REF_KECAMATAN_RKC_KODE' => $_POST['kecamatan'],
                'MKTAMBUL_IS_DLM_KOTA' => $_POST['dalamkota']?"1":"0",
                'MKTAMBUL_JML_KM' => $_POST['jumlahkm'],
                'MKTAMBUL_ISAKTIF' => $_POST['aktif']?"1":"0",
                'MKTAMBUL_USERUPDATE' => $this->session->userdata('userid'), 
 
            ); 
            $insert = $this->Mst_kota_tujuan_ambulance_model->insert($data);

            if ($insert == '1') {
                $this->session->set_flashdata('success', 'Data master kota tujuan ambulance berhasil disimpan');
            } else {
                	$error = getOraError($insert);
                    $this->session->set_flashdata('error', $error);
            }
			$this->log_activity('tambah kota tujuan ambulance', serialize($date), $this->session->userdata('username'), 
				'master kota tujuan ambulance', 'master', $_SERVER['REMOTE_ADDR'], $this->issukses);
        } 
		
		else if (isset($_POST['aksi']) && $_POST['aksi'] == 'update') {
		
			if(!empty($_POST['aktif'])){
				$status = 1;
			}		
			else{
				$status = 0;
			}
            $data = array( 
                'MKTAMBUL_NAMA_TUJUAN' => $_POST['namatujuan'],
                'REF_KOTAKAB_RKO_KODE' => $_POST['kotakab'],
                'REF_KECAMATAN_RKC_KODE' => $_POST['kecamatan'],
                'MKTAMBUL_IS_DLM_KOTA' => $_POST['dalamkota']?"1":"0",
                'MKTAMBUL_JML_KM' => $_POST['jumlahkm'],
                'MKTAMBUL_ISAKTIF' => $_POST['aktif']?"1":"0",
                'MKTAMBUL_USERUPDATE' => $this->session->userdata('userid'),
                //'MKTA_LASTUPDATE' => date('Y-m-d H:i:s'),
            );
			$id = $_POST['kode'];
					
            $update = $this->Mst_kota_tujuan_ambulance_model->update($data, $id);
			
            if ($update == '1') {
                $this->session->set_flashdata('success', 'Data kamar rawat berhasil diubah');
            } else {
                	$error = getOraError($insert);
                    $this->session->set_flashdata('error', $error);
            }
			$this->log_activity('edit kota tujuan ambulance', $_POST, $this->session->userdata('username'), 
				'master kota tujuan ambulance', 'master', $_SERVER['REMOTE_ADDR'], $issukses);
        }
        redirect('master/mst_kota_tujuan_ambulance');
        // end of update section
        /*         * ************************************************************************ */
    }
	
	function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $kotatujuanambulance = $this->Mst_kota_tujuan_ambulance_model->get_kotatujuanambulance_by_id($id);			
            foreach ($kotatujuanambulance->result() as $row) {
                $re_data = array(	 
                'kode' => $row->MKTAMBUL_KODE,
                'namatujuan' => $row->MKTAMBUL_NAMA_TUJUAN,
                'kotakabkode' => $row->REF_KOTAKAB_RKO_KODE,
                'kecamatankode' => $row->REF_KECAMATAN_RKC_KODE,
                'isdalamkota' => $row->MKTAMBUL_IS_DLM_KOTA,
                'jumlahkm' => $row->MKTAMBUL_JML_KM,
                'isaktif' => $row->MKTAMBUL_ISAKTIF
    
				);
            }
            echo json_encode($re_data);
        } else {
            redirect('master/mst_kota_tujuan_ambulance');
        }
    }
	
 
    
  public function get_kecamatan_by_kabupaten() {
        if (!empty($_POST['kabupaten'])) {
            $kabupaten = $_POST['kabupaten'];
            $selected = $_POST['kecamatan'];
           // $selected = !empty($_POST['selected_pemeriksaan']) ? $_POST['selected_pemeriksaan'] : '';

            if (!empty($_POST['kabupaten'])) {
                $kecamatan = $this->Mst_kota_tujuan_ambulance_model->getKecamatanByKabupaten($kabupaten);   
               // $selected = !empty($kecamatan[0]->RKC_KODE) ? $kecamatan[0]->RKC_KODE : $selected;
            }
 
            $option = '';
            if ($kecamatan !== FALSE) {
                foreach ($kecamatan->result() as $row) {
                    if ($selected == $row->RKC_KODE) {
                        $set_selected = 'selected';
                    } else {
                        $set_selected = '';
                    } 
                    $option .= '<option '.$set_selected.' value="' . $row->RKC_KODE . '">' . $row->RKC_NAMA . '</option>';
                }
            }
           // $isBackDate = $this->reg_rawat_jalan_model->checkIsBackdate($subKlinik);
            $isBackDate =1;
            echo json_encode(array('option' => $option, 'isBackDate' => $isBackDate, 'kecamatan' => $selected));
        }
    }


	public function del() {
        if (!empty($_POST['id'])) {
			$issukses = '0';
            $id = $_POST['id'];
            $del_kotatujuanambulance = $this->Mst_kota_tujuan_ambulance_model->delete($id);
            if ($del_kotatujuanambulance == true) {
                $this->session->set_flashdata('success', 'Data master kota tujuan ambulance berhasil dihapus');
            } else {
                	$error = getOraError($insert);
                    $this->session->set_flashdata('error', $error);
            }
			$this->log_activity('hapus kota tujuan ambulance', $_POST, $this->session->userdata('username'), 
				'master kota tujuan ambulance', 'master', $_SERVER['REMOTE_ADDR'], $issukses);
        }
    }
	 
   
	function search() {
        if (!empty($_POST['key'])) {
            $key = strtolower($_POST['key']);
            $data = $this->Mst_kota_tujuan_ambulance_model->get_kotatujuanambulance_by_name($key);
            foreach ($kotatujuanambulance->result() as $row) {
				if ($row->MKTAMBUL_ISAKTIF == 0) {
					$isaktif = '<span class="label label-important">Nonaktif</span>';
				} else {
					$isaktif = '<span class="label label-success">Aktif</span>';
				} 
                echo '<tr id="' . $row->MKTAMBUL_KODE . '" class="value">';
                echo '<td>' . $row->MKTAMBUL_NAMA_TUJUAN . '</td>';
                echo '<td>' . $row->RKO_NAMA . '</td>';
                echo '<td>' . $row->RKC_NAMA . '</td>';
                echo '<td>' . $row->MKTAMBUL_IS_DLM_KOTA . '</td>';
                echo '<td>' . $row->MKTAMBUL_JML_KM . '</td>';
				echo '<td>' . $isaktif . '</td>'; 
				echo '</tr>';
            }
             
        } else {
            redirect('master/mst_kota_tujuan_ambulance');
        }
    }
		
}