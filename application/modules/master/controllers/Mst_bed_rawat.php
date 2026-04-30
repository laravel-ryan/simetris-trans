<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mst_bed_rawat extends MY_Controller {

    public function __construct() {
        parent::__construct();
		$this->load->helper('mst_bed_rawat_helper');
        $model = array('menu_model', 'master/mst_bed_rawat_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }
	
	public function index() {
        $this->menu['active'] = 3;      
        // $data['list_kamarrawat'] = $this->mst_bed_rawat_model->getAllKamarRawat();
        $data['list_kamarrawat'] = $this->mst_bed_rawat_model->getAllKamarRawatRuang();
        $data['list_statusinaktif'] = $this->mst_bed_rawat_model->getAllStatusInAktif();
        $data['bedrawat'] = $this->mst_bed_rawat_model->get_bedrawat();
        $this->render('master/mst_bed_rawat', $data, $this->menu);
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
                'MBRWT_KODE' => $_POST['kode'],
                'MBRWT_NO' => $_POST['nobed'],
                'MBRWT_ISAKTIF' => $status,
				'MST_KAMAR_RAWAT_MKRWT_KODE' => $_POST['kamarrawat'],
				'REF_STATUS_INAKTIF_RSIN_KODE' => $_POST['statusinaktif'],
				'MBRWT_USERUPDATE' => $this->session->userdata('userid')
            );
			
            $insert = $this->mst_bed_rawat_model->insert($data);

            if ($insert == '1') {
                $this->session->set_flashdata('success', 'Data master bed rawat berhasil disimpan');
            } else {
                	$error = getOraError($insert);
                    $this->session->set_flashdata('error', $error);
            }
			$this->log_activity('tambah bed rawat', serialize($date), $this->session->userdata('username'), 
				'master bed rawat', 'master', $_SERVER['REMOTE_ADDR'], $this->issukses);
        } 
		
		else if (isset($_POST['aksi']) && $_POST['aksi'] == 'update') {
		
			if(!empty($_POST['aktif'])){
				$status = 1;
			}		
			else{
				$status = 0;
			}
            $data = array(
                'MBRWT_NO' => $_POST['nobed'],
                'MBRWT_ISAKTIF' => $status,
				'MST_KAMAR_RAWAT_MKRWT_KODE' => $_POST['kamarrawat'],
				'REF_STATUS_INAKTIF_RSIN_KODE' => $_POST['statusinaktif'],
				'MBRWT_USERUPDATE' => $this->session->userdata('userid')
            );
			$id = $_POST['kode'];
					
            $update = $this->mst_bed_rawat_model->update($data, $id);
			
            if ($update == '1') {
                $this->session->set_flashdata('success', 'Data kamar rawat berhasil diubah');
            } else {
                	$error = getOraError($insert);
                    $this->session->set_flashdata('error', $error);
            }
			$this->log_activity('edit bed rawat', $_POST, $this->session->userdata('username'), 
				'master bed rawat', 'master', $_SERVER['REMOTE_ADDR'], $issukses);
        }
        redirect('master/mst_bed_rawat');
        // end of update section
        /*         * ************************************************************************ */
    }
	
	function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $bedrawat = $this->mst_bed_rawat_model->get_bedrawat_by_id($id);			
            foreach ($bedrawat->result() as $row) {
                $re_data = array(	
				'kode' => $row->MBRWT_KODE,
                'nobed' => $row->MBRWT_NO,
                'isaktif' => $row->MBRWT_ISAKTIF,
				'kamarrawat' => $row->MST_KAMAR_RAWAT_MKRWT_KODE,
				'statusinaktif' => $row->REF_STATUS_INAKTIF_RSIN_KODE
				
				);
            }
            echo json_encode($re_data);
        } else {
            redirect('master/mst_bed_rawat');
        }
    }
	
	public function del() {
        if (!empty($_POST['id'])) {
			$issukses = '0';
            $id = $_POST['id'];
            $del_bedrawat = $this->mst_bed_rawat_model->delete($id);
            if ($del_bedrawat == true) {
                $this->session->set_flashdata('success', 'Data master bed rawat berhasil dihapus');
            } else {
                	$error = getOraError($insert);
                    $this->session->set_flashdata('error', $error);
            }
			$this->log_activity('hapus bed rawat', $_POST, $this->session->userdata('username'), 
				'master bed rawat', 'master', $_SERVER['REMOTE_ADDR'], $issukses);
        }
    }
	
	function search() {
        if (!empty($_POST['key'])) {
            $key = strtolower($_POST['key']);
            $data = $this->mst_bed_rawat_model->get_bedrawat_by_name($key);
			foreach ($bedrawat->result() as $row) {
				if ($row->MBRWT_ISAKTIF == 0) {
					$isaktif = '<span class="label label-important">Nonaktif</span>';
				} else {
					$isaktif = '<span class="label label-success">Aktif</span>';
				}
				echo '<tr id="' . $row->MBRWT_KODE . '" class="value">';
				echo '<td>' . $row->MBRWT_KODE . '</td>';
				echo '<td>' . $row->MBRWT_NO . '</td>';
				echo '<td>' . $isaktif . '</td>';
				echo '<td>' . $row->MKRWT_NAMA. '</td>';  //MKRWT_NAMA
				echo '<td>' . $row->RSIN_NAMA. '</td>'; //RSIN_NAMA
				echo '</tr>';
			}
        } else {
            redirect('master/mst_bed_rawat');
        }
    }
		
}