<?php


 /*
 * Date        Author           Description
 * ----------  ---------------  ------------------------------------
 *   -01-2021  Devita S         Initial
 */
 

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mst_vendor_app extends MY_Controller {

    public function __construct() {
         parent::__construct();
        $model = array('menu_model', 'master/mst_vendor_app_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }
	
	public function index() {
        $this->menu['active'] = 3;      
        $data['vendorapp'] = $this->mst_vendor_app_model->get_vendorapp();
        $this->render('master/mst_vendor_app', $data, $this->menu);
    }
	
	public function save() {
		$issukses = '0';

		if(!empty($_POST['isAktif'])){
			$status = 1;
		}		
		else{
			$status = 0;
		}

	      
        if (!empty($_POST['aksi']) && $_POST['aksi'] == 'create') {
            $cek = $this->mst_vendor_app_model->get_count_idvendor($_POST['inputKode']);
            foreach ($cek->result() as $row) {
               
                $countVendor=$row->JUMLAH;   
            }

            if ($countVendor>0){

                $this->session->set_flashdata('error', 'Kode Vendor sudah ada!');
            }else{

                $data = array(
                'MVA_KODE' => $_POST['inputKode'],
                'MVA_NAMA' => $_POST['inputNama'],
                'MVA_ISAKTIF' => $status,
                'MVA_FIELD_KUNJ_PAS' => $_POST['inputKunjunganPasien'],
                'MVA_STATUS_KIRIM_UPDATE' => $_POST['statusKirimUpdate'],    
                'MVA_KETERANGAN' => $_POST['inputKeterangan'],     
                'MVA_USERUPDATE' => $this->session->userdata('userid')
                );
            
                 $insert = $this->mst_vendor_app_model->insert($data);

                if ($insert == '1') {
                    $this->session->set_flashdata('success', 'Data master vendor aplikasi berhasil disimpan');
                } else {
                    $error = getOraError($insert);
                    $this->session->set_flashdata('error', $error);
                }
                $this->log_activity('tambah vendor aplikasi', serialize($date), $this->session->userdata('username'), 
                'master vendor aplikasi', 'master', $_SERVER['REMOTE_ADDR'], $this->issukses);

            }

            
        } 
		
		else if (isset($_POST['aksi']) && $_POST['aksi'] == 'update') {
		
			if(!empty($_POST['isAktif'])){
				$status = 1;
			}		
			else{
				$status = 0;
			}

            $data = array(
                'MVA_KODE' => $_POST['inputKode'],
                'MVA_NAMA' => $_POST['inputNama'],
                'MVA_ISAKTIF' => $status,
                'MVA_FIELD_KUNJ_PAS' => $_POST['inputKunjunganPasien'],
                'MVA_STATUS_KIRIM_UPDATE' => $_POST['statusKirimUpdate'],    
                'MVA_KETERANGAN' => $_POST['inputKeterangan'],     
                'MVA_USERUPDATE' => $this->session->userdata('userid')
            );
			$id = $_POST['inputKode'];     
				
            $update = $this->mst_vendor_app_model->update($data, $id);
			
            if ($update == '1') {
                $this->session->set_flashdata('success', 'Data master vendor aplikasi berhasil diubah');
            } else {
                	$error = getOraError($insert);
                    $this->session->set_flashdata('error', $error);
            }
			$this->log_activity('edit vendor aplikasi', $_POST, $this->session->userdata('username'), 
				'master vendor aplikasi', 'master', $_SERVER['REMOTE_ADDR'], $issukses);
        }
        redirect('master/mst_vendor_app');
        // end of update section
        /*         * ************************************************************************ */
    }
	
	function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $sopirambulance = $this->mst_vendor_app_model->get_vendorapp_by_id($id);			
            foreach ($sopirambulance->result() as $row) {
                $re_data = array(	
				'venKode' => $row->MVA_KODE,
                'venNama' => $row->MVA_NAMA,
                'venAktif'=> $row->MVA_ISAKTIF,
                'venKunjPas' => $row->MVA_FIELD_KUNJ_PAS,
                'venStatusKirim' => $row->MVA_STATUS_KIRIM_UPDATE,
                'venKeterangan' => $row->MVA_KETERANGAN
				);
            }
            echo json_encode($re_data);
        } else {
            redirect('master/mst_vendor_app');
        }
    }
	
	public function del() {
        if (!empty($_POST['id'])) {
			$issukses = '0';
            $id = $_POST['id'];
            $del_vendor = $this->mst_vendor_app_model->delete($id);
            if ($del_vendor == true) {
                $this->session->set_flashdata('success', 'Data vendor aplikasi berhasil dihapus');
            } else {
                	$error = getOraError($insert);
                    $this->session->set_flashdata('error', $error);
            }
			$this->log_activity('hapus vendor aplikasi', $_POST, $this->session->userdata('username'), 
				'master vendor aplikasi', 'master', $_SERVER['REMOTE_ADDR'], $issukses);
        }
    }

    function get_new_code() {
        
        $newCode = $this->mst_vendor_app_model->get_new_code();          
        foreach ($newCode->result() as $row) {
            $re_data = array(   
                'newCode' => $row->NEW_CODE
            );
        }
        echo json_encode($re_data);
        
    }

}