<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mst_tind_nonjamin_unit extends MY_Controller {

    public function __construct() {
        parent::__construct(); 
        $model = array('menu_model', 'master/Mst_tind_nonjamin_unit_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }
	
	public function index() {
         $this->menu['active'] = 3;       
         $data['list_product'] = $this->Mst_tind_nonjamin_unit_model->getAllProduct();
         $data['list_carabayar'] = $this->Mst_tind_nonjamin_unit_model->getAllCaraBayar();
         $data['list_tindnonjamin'] = $this->Mst_tind_nonjamin_unit_model->get_tindnonjamin(); 
         $data['list_unitintalasi'] = $this->Mst_tind_nonjamin_unit_model->getAllUnitInstalasi(); 

         $data['lastcode']=$this->Mst_tind_nonjamin_unit_model->getLastCode(); 
    

         $this->render('master/mst_tind_nonjamin_unit', $data, $this->menu);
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
                'MTNJMNU_KODE' => $this->Mst_tind_nonjamin_unit_model->getLastCode(),//$_POST['kode'],
                'MTNJMNU_TGL_AWAL' => $_POST['tglAwal'],
                'MTNJMNUN_TGL_AKHIR' => $_POST['tglAkhir'], 
                'MST_PRODUK_MPRO_KODE' => $_POST['mProKode'],
                'REF_CARA_BAYAR_RCB_KODE' => $_POST['rcbKode'],
                'MST_UNIT_INST_MINS_KODE' => $_POST['minsKode'],
                'MTNJMNU_PERSEN_SUBSIDI' => $_POST['persenSubsidi'],
                'MTNJMNU_NOMINAL_SUBSIDI' => $_POST['subsidi'],
                'MTNJMNU_USERUPDATE' => $this->session->userdata('userid'), 
 
            );
			
            $insert = $this->Mst_tind_nonjamin_unit_model->insert($data);

            if ($insert == '1') {
                $this->session->set_flashdata('success', 'Data master tindakan tidak-dijamin berhasil disimpan');
            } else {
                	$error = getOraError($insert);
                    $this->session->set_flashdata('error', $error);
            }
			$this->log_activity('tambah tindakan tidak-dijamin', serialize($date), $this->session->userdata('username'), 
				'master tindakan tidak-dijamin', 'master', $_SERVER['REMOTE_ADDR'], $this->issukses);
        } 
		
		else if (isset($_POST['aksi']) && $_POST['aksi'] == 'update') {
		
			if(!empty($_POST['aktif'])){
				$status = 1;
			}		
			else{
				$status = 0;
			}
            $data = array(   
                'MTNJMNU_TGL_AWAL' => $_POST['tglAwal'],
                'MTNJMNUN_TGL_AKHIR' => $_POST['tglAkhir'], 
                'MST_PRODUK_MPRO_KODE' => $_POST['mProKode'],
                'REF_CARA_BAYAR_RCB_KODE' => $_POST['rcbKode'],
                'MST_UNIT_INST_MINS_KODE' => $_POST['minsKode'],
                'MTNJMNU_PERSEN_SUBSIDI' => $_POST['persenSubsidi'],
                'MTNJMNU_NOMINAL_SUBSIDI' => $_POST['subsidi'], 
                'MTNJMNU_USERUPDATE' => $this->session->userdata('userid'), 
            );
			$id = $_POST['kode'];
					
            $update = $this->Mst_tind_nonjamin_unit_model->update($data, $id);
			
            if ($update == '1') {
                $this->session->set_flashdata('success', 'Data kamar rawat berhasil diubah');
            } else {
                	$error = getOraError($insert);
                    $this->session->set_flashdata('error', $error);
            }
			$this->log_activity('edit tindakan tidak-dijamin', $_POST, $this->session->userdata('username'), 
				'master tindakan tidak-dijamin', 'master', $_SERVER['REMOTE_ADDR'], $issukses);
        }
        redirect('master/mst_tind_nonjamin_unit');
        // end of update section
        /*         * ************************************************************************ */
    }
    
    function getAllProductByNama($nama) {
        if (!empty($_POST['nama'])) {
            $nama = $_POST['nama'];
            $product = $this->Mst_tind_nonjamin_unit_model->getAllProductByNama($nama);			
            foreach ($product->result() as $row) {
                $re_data = array(	 
                'kode' => $row->MPRO_KODE,
                'nama' => $row->MPRO_NAMA 
				);
            }
            echo json_encode($re_data);
        } else {
            redirect('master/mst_tind_nonjamin_unit');
        }
    }

	function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $tindnonjamin = $this->Mst_tind_nonjamin_unit_model->get_tindnonjamin_by_id($id);			
            foreach ($tindnonjamin->result() as $row) {
                $re_data = array(	 
                'kode' => $row->MTNJMNU_KODE,
                'tglAwal' => $row->MTNJMNU_TGL_AWAL,
                'tglAkhir' => $row->MTNJMNUN_TGL_AKHIR,
                'mProKode' => $row->MST_PRODUK_MPRO_KODE,
                'rcbKode' => $row->REF_CARA_BAYAR_RCB_KODE,
                'persenSubsidi' => $row->MTNJMNU_PERSEN_SUBSIDI,
                'subsidi' => $row->MTNJMNU_NOMINAL_SUBSIDI,
                'minsKode' => $row->MST_UNIT_INST_MINS_KODE  
				);
            }
            echo json_encode($re_data);
        } else {
            redirect('master/mst_tind_nonjamin_unit');
        }
    }
	 


	public function del() {
        if (!empty($_POST['id'])) {
			$issukses = '0';
            $id = $_POST['id'];
            $del_tindnonjamin = $this->Mst_tind_nonjamin_unit_model->delete($id);
            if ($del_tindnonjamin == true) {
                $this->session->set_flashdata('success', 'Data master tindakan tidak-dijamin berhasil dihapus');
            } else {
                	$error = getOraError($insert);
                    $this->session->set_flashdata('error', $error);
            }
			$this->log_activity('hapus tindakan tidak-dijamin', $_POST, $this->session->userdata('username'), 
				'master tindakan tidak-dijamin', 'master', $_SERVER['REMOTE_ADDR'], $issukses);
        }
    }
	 
   
	function search() {
        if (!empty($_POST['key'])) {
            $key = strtolower($_POST['key']);
            $data = $this->Mst_tind_nonjamin_unit_model->get_tindnonjamin_by_name($key);
            foreach ($data->result() as $row) {
				if ($row->REF_CARA_BAYAR_RCB_KODE == 0) {
					$isaktif = '<span class="label label-important">Nonaktif</span>';
				} else {
					$isaktif = '<span class="label label-success">Aktif</span>';
				} 
                echo '<tr id="' . $row->MTNJMNU_KODE . '" class="value">';
                echo '<td>' . $row->MINS_NAMA . '</td>';
                echo '<td>' . $row->MTNJMNU_TGL_AWAL . '</td>';
                echo '<td>' . $row->MTNJMNUN_TGL_AKHIR . '</td>';
                echo '<td>' . $row->MPRO_NAMA . '</td>';
                echo '<td>' . $row->RCB_NAMA . '</td>';
                echo '<td>' . $row->MTNJMNU_PERSEN_SUBSIDI . '</td>';
                echo '<td>' . $row->MTNJMNU_NOMINAL_SUBSIDI . '</td>'; 
                echo '</tr>'; 
            }
             
        } else {
            redirect('master/mst_tind_nonjamin_unit');
        }
    }
		
}