<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class mst_stok_opname extends MY_Controller {
    private $_currentGudang;
    private $_userid;
	public function __construct() {
        parent::__construct();
        $model = array('master/mst_stok_opname_model','referensi/set_gudang_barang_medis');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;

        $this->_userid = $this->session->userdata('userid');
        $gudang = $this->set_gudang_barang_medis->get_gudang_barang_medis_by_userid($this->_userid);
        $this->_currentGudang = $gudang[0];
    
    }

    public function index() {

    } 

    public function periode(){
        $this->menu['title'] = 'Master Periode Stok Opname';
        $this->menu['bootstrap3'] = TRUE;
        $this->menu['bootstrap3_simplex'] = TRUE;
    	$data['data'] = '';
    	$input_master_farmasi_harga_barang = '';
		if($input_master_farmasi_harga_barang){
			$data['temp_harga_barang'] = json_encode($input_master_farmasi_harga_barang);
		}else{
			$data['temp_harga_barang'] = '[{id:"1", kode:"",nama_periode:"", tglAwal:"", tglAkhir:"",MPSTOK_KODE:""},{id:"1", kode:"",nama_periode:"periode", tglAwal:"09/29/2013", tglAkhir:"",MPSTOK_KODE:""}]';
		}

        $data['mst_instalasi'] = $this->set_gudang_barang_medis->get_gudang_barang_medis()->result_array();
        
    	$this->render('mst_stok_periode_opname', $data, $this->menu, FALSE);
    }


    public function simpan_periode_stok_opname(){
        $gudang_unit = $_POST['gudang_unit'];
        $data_simpan = $_POST['data_simpan'];

        if($gudang_unit){
            $hasil_eksekusi = $this->mst_stok_opname_model->insert_update($gudang_unit,$data_simpan);
            echo $hasil_eksekusi;
        }
    }

    public function loadDataStok(){
        $MST_UNIT_KODE = $this->uri->segment(4) ;
        $result_unit  = $this->mst_stok_opname_model->get_periode_stok_by_unit($MST_UNIT_KODE)->result_array();
        
        $format_unit = array();
        foreach ($result_unit as $key => $value) {
            $format_unit[$key]['id'] = $key;
            $format_unit[$key]['kode'] = $value['MPSTOK_KODE'];
            $format_unit[$key]['nama_periode'] =  $value['MPSTOK_NAMA_PERIOD'];
            $format_unit[$key]['tglAwal'] =date('d/m/Y',strtotime($value['MPSTOK_TGL_AWAL']));
            $format_unit[$key]['tglAkhir'] = date('d/m/Y',strtotime($value['MPSTOK_TGL_AKHIR']));
            $format_unit[$key]['MPSTOK_KODE'] =  $value['MPSTOK_KODE'];
            $format_unit[$key]['exists'] =  1;
            $format_unit[$key]['TPSTOK_KODE'] =  $value['TPSTOK_KODE'];
        }
        echo json_encode($format_unit);

    }

    public function delete_periode_stok_opname(){
        $id_delete = $_POST['id_delete'];
        if($id_delete){
            $respon_delete = $this->mst_stok_opname_model->delete($id_delete);
        }
        echo $respon_delete;
    }

    public function tambahperiode(){
        $this->menu['title'] = 'Tambah Periode Stok Opname';
        $this->menu['bootstrap3'] = TRUE;
        $this->menu['bootstrap3_simplex'] = TRUE;
        

        
        $data['data'] = '';
        $input_master_farmasi_harga_barang = '';
        if($input_master_farmasi_harga_barang){
            $data['temp_harga_barang'] = json_encode($input_master_farmasi_harga_barang);
        }else{
            $data['temp_harga_barang'] = '[{id:"1", kode:"",nama_periode:"", tglAwal:"", tglAkhir:"",MPSTOK_KODE:""},{id:"1", kode:"",nama_periode:"periode", tglAwal:"09/29/2013", tglAkhir:"",MPSTOK_KODE:""}]';
        }
        $data['mst_instalasi'] = $this->set_gudang_barang_medis->get_gudang_barang_medis()->result_array();
        
        if($this->_currentGudang->SGBRGM_KODE!=FARMASI_KODE_UNIT_GUDANG) {
            $output['notifikasi'] = array(
                'aktif' => false,
                'judul' => 'Notifikasi',
                'teks' => 'User Gudang Anda tidak diijinkan untuk melakukan transaksi ini!',
                'button' => false
            );
            $this->render('farmasi/view_notif_empty', $output, $this->menu, FALSE);
            
        }else{
            $this->render('view_tambah_periode_stok_opname', $data, $this->menu, FALSE);
        }

    }

    public function simpanPeriode()
    {
        /*
            [inputNamaPeriode] => Nama Periode
            [inputtglAwal] => 2023-02-28
            [inputtglAkhir] => 2023-03-28
        */
            if(empty($this->input->post('inputtglAwal')) || empty($this->input->post('inputtglAkhir')) || empty($this->input->post('inputNamaPeriode'))){

                 $response = array(
                    'status'=>0,
                    'msg' => 'Silakan lengkapi form input terlebih dahulu.'
                );
            }else{

                $mainObject = array();
                $object['tglAwal'] = date('d/m/Y',strtotime($this->input->post('inputtglAwal')));
                $object['tglAkhir'] = date('d/m/Y',strtotime($this->input->post('inputtglAkhir')));
                $object['nama_periode'] = $this->input->post('inputNamaPeriode');
                $pilihanunit =  $this->set_gudang_barang_medis->get_gudang_barang_medis()->result_array();
                foreach ($pilihanunit as $key => $value) {
                   $object['kode'] =  $value['SGBRGM_KODE'].str_replace('/',"",$object['tglAwal']).str_replace('/',"",$object['tglAkhir']);
                   $object['gudang_unit'] =  $value['SGBRGM_KODE'];
                   $mainObject[] = $object;
               }
               //echo "<pre>"; print_r($mainObject); echo "</pre>"; die;
               $result = $this->mst_stok_opname_model->insert_update_batch($mainObject);
               
               if($result){
                $response = array(
                    'result'=>$result,
                    'status'=>1,
                    'msg' => 'Penyimpanan data berhasil. Setelah ini Anda akan dibawa kembali ke halaman daftar master periode stok opname.',
                    'redirect' => site_url('master/mst_stok_opname/periode'),
                );
                }else{
                    $response = array(
                        'result'=>$result,
                        'status'=>0,
                        'msg' => 'Penyimpanan data gagal.'
                    );
                }
        }

        echo json_encode($response);
        
    }




}