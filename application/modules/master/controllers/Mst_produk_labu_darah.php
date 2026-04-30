<?php
 /*
 * Date        Author           Description
 * ----------  ---------------  ------------------------------------
 *   -01-2021  Devita S         Initial
 */

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mst_produk_labu_darah extends MY_Controller {

    public function __construct() {
         parent::__construct();
        $model = array('menu_model', 'master/mst_produk_labu_darah_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }
	
	public function index() {
        $this->menu['active'] = 3;      
        $data['prod_labudarah'] = $this->mst_produk_labu_darah_model->get_produklabudarah();
        $data['list_refdarah'] = $this->mst_produk_labu_darah_model->getAllRefJenisDarah();
        $this->render('master/mst_produk_labu_darah', $data, $this->menu);
    }
	
	public function save() {
		$issukses = '0';

		if(!empty($_POST['isAktif'])){
			$status = 1;
		}		
		else{
			$status = 0;
		}

        if(!empty($_POST['isDetail'])){
            $detail = 1;
        }       
        else{
            $detail = 0;
        }
	      
        if (!empty($_POST['aksi']) && $_POST['aksi'] == 'create') {
            $cek = $this->mst_produk_labu_darah_model->get_count_idproduk($_POST['inputNamaProduk']);
            foreach ($cek->result() as $row) {
               
                $countProduk=$row->JUMLAH;   
            }

            if ($countProduk>0){

                $this->session->set_flashdata('error', 'Kode Produk Labu Darah sudah ada!');
            }else{

                $data = array(
                'MPLABU_MPRO_KODE' => $_POST['inputNamaProduk'],
                'MPLABU_IS_DETAIL' => $detail,
                'MPLABU_ISAKTIF' => $status,
                'MPLABU_NOURUT' => $_POST['inputNoUrut'],
                'REF_JENIS_DARAH_RJDRH_KODE' => $_POST['inputRefJenisDarah'],
                'MPLABU_USERUPDATE' => $this->session->userdata('userid')
                
                );
            
                 $insert = $this->mst_produk_labu_darah_model->insert($data);

                if ($insert == '1') {
                    $this->session->set_flashdata('success', 'Data master produk labu darah berhasil disimpan');
                } else {
                    $error = getOraError($insert);
                    $this->session->set_flashdata('error', $error);
                }
                $this->log_activity('tambah produk labu darah', serialize($date), $this->session->userdata('username'), 
                'master produk labu darah', 'master', $_SERVER['REMOTE_ADDR'], $this->issukses);

            }

            
        } 
		
		else if (isset($_POST['aksi']) && $_POST['aksi'] == 'update') {
		
            if(!empty($_POST['isAktif'])){
                $status = 1;
            }       
            else{
                $status = 0;
            }

            if(!empty($_POST['isDetail'])){
                $detail = 1;
            }       
            else{
                $detail = 0;
            }

            $data = array(
                'MPLABU_MPRO_KODE' => $_POST['inputNamaProduk'],
                'MPLABU_IS_DETAIL' => $detail,
                'MPLABU_ISAKTIF' => $status,
                'MPLABU_NOURUT' => $_POST['inputNoUrut'],
                'REF_JENIS_DARAH_RJDRH_KODE' => $_POST['inputRefJenisDarah'],
                'MPLABU_USERUPDATE' => $this->session->userdata('userid')
            );
			$id = $_POST['inputKode'];     
				
            $update = $this->mst_produk_labu_darah_model->update($data, $id);
			
            if ($update == '1') {
                $this->session->set_flashdata('success', 'Data master produk labu darah berhasil diubah');
            } else {
                	$error = getOraError($insert);
                    $this->session->set_flashdata('error', $error);
            }
			$this->log_activity('edit vendor aplikasi', $_POST, $this->session->userdata('username'), 
				'master vendor aplikasi', 'master', $_SERVER['REMOTE_ADDR'], $issukses);
        }
        redirect('master/mst_produk_labu_darah');
        // end of update section
        /*         * ************************************************************************ */
    }
	
	function get_form_values() {
        if ((!empty($_POST['id'])) || (isset($_POST['id'])) ){
            $id = $_POST['id'];
            $prodlabudarah = $this->mst_produk_labu_darah_model->get_produklabudarah_by_id($id);			
            foreach ($prodlabudarah->result() as $row) {
                $re_data = array(	
				'prodKode' => $row->MPLABU_MPRO_KODE,
                'prodNama' => $row->MPRO_NAMA,
                'prodDetail' => $row->MPLABU_IS_DETAIL,
                'prodAktif'=> $row->MPLABU_ISAKTIF,
                'prodNoUrut' => $row->MPLABU_NOURUT,
                'prodRefDarahKode' => $row->REF_JENIS_DARAH_RJDRH_KODE,
                'prodRefDarahNama' => $row->RJDRH_NAMA
				);
            }
            echo json_encode($re_data);
        } else {
            redirect('master/mst_produk_labu_darah');
        }
    }

    public function loadMstProduk()
    {
        if ((!empty($_GET['kode_nama_produk'])) || (isset($_GET['kode_nama_produk'])) ) {
            $data_result = $this->mst_produk_labu_darah_model->getAllProduk($_GET['kode_nama_produk']);
            if ($data_result) {
                foreach ($data_result->result() as $row) {
                    $data[] = array(
                        "id" => $row->MPRO_KODE,
                        "nama_produk" => $row->MPRO_NAMA,
                        "text" => $row->MPRO_KODE . ' - ' . $row->MPRO_NAMA
                    );
                }
            } else {
                $data[] = array("id" => 0, "text" => 'tidak ada data yang cocok');
            }
        } else {
            $data[] = array("id" => 0, "text" => 'tidak ada data yang cocok');
        }
        echo json_encode($data);
    }
	
	public function del() {
        if ((!empty($_POST['id'])) || (isset($_POST['id'])) ) {
			$issukses = '0';
            $id = $_POST['id'];
            $del_produklabudarah = $this->mst_produk_labu_darah_model->delete($id);
            if ($del_produklabudarah == true) {
                $this->session->set_flashdata('success', 'Data master produk labu darah berhasil dihapus');
            } else {
                	$error = getOraError($insert);
                    $this->session->set_flashdata('error', $error);
            }
			$this->log_activity('hapus produk labu darah', $_POST, $this->session->userdata('username'), 
				'master produk labu darah', 'master', $_SERVER['REMOTE_ADDR'], $issukses);
        }
    }

   }