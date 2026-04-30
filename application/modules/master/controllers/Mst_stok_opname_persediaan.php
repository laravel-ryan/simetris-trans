<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mst_stok_opname_persediaan extends MY_Controller {

	 public function __construct() {
        parent::__construct();
        $model = array('master/mst_stok_opname_persediaan_model','referensi/set_gudang_barang_medis');
        $this->load->model($model);
         $this->menu['top_menu'] = TRUE;
    
    }

    public function index() {

    } 

    public function periode(){
    	$data['data'] = '';
    	$input_master_farmasi_harga_barang = '';
		if($input_master_farmasi_harga_barang){
			$data['temp_harga_barang'] = json_encode($input_master_farmasi_harga_barang);
		}else{
			$data['temp_harga_barang'] = '[{id:"1", kode:"",nama_periode:"", tglAwal:"", tglAkhir:"",MPSTOK_KODE:""},{id:"1", kode:"",nama_periode:"periode", tglAwal:"09/29/2013", tglAkhir:"",MPSTOK_KODE:""}]';
		}

        $data['mst_instalasi'] = $this->set_gudang_barang_medis->get_gudang_barang_persediaan()->result_array();
        
    	$this->render('view_mst_stok_periode_opname_persediaan', $data, $this->menu, FALSE);
    }

    public function simpan_periode_stok_opname(){
        $gudang_unit = $_POST['gudang_unit'];
        $data_simpan = $_POST['data_simpan'];

        if($gudang_unit){
            $hasil_eksekusi = $this->mst_stok_opname_persediaan_model->insert_update($gudang_unit,$data_simpan);
            echo $hasil_eksekusi;
        }
    }

    public function loadDataStok(){
        $MST_UNIT_KODE = $this->uri->segment(4) ;
        $result_unit  = $this->mst_stok_opname_persediaan_model->get_periode_stok_by_unit($MST_UNIT_KODE)->result_array();
        
        $format_unit = array();
        foreach ($result_unit as $key => $value) {
            $format_unit[$key]['id'] = $key;
            $format_unit[$key]['kode'] = $value['MPSTOP_KODE'];
            $format_unit[$key]['nama_periode'] =  $value['MPSTOP_NAMA_PERIOD'];
            $format_unit[$key]['tglAwal'] =date('d/m/Y',strtotime($value['MPSTOP_TGL_AWAL']));
            $format_unit[$key]['tglAkhir'] = date('d/m/Y',strtotime($value['MPSTOP_TGL_AKHIR']));
            $format_unit[$key]['MPSTOP_KODE'] =  $value['MPSTOP_KODE'];
            $format_unit[$key]['exists'] =  1;
            $format_unit[$key]['TPSTOP_KODE'] =  $value['TPSTOP_KODE'];
            $format_unit[$key]['NAMA_STOCK_OPNAME'] =  $value['NAMA_STOCK_OPNAME'];
        }
        $format_data = json_encode($format_unit);
        echo  $format_data;
        //echo '[{id:"1", kode:"kambing",nama_periode:"", tglAwal:"", tglAkhir:"",MPSTOK_KODE:""},{id:"1", kode:"jaran",nama_periode:"periode", tglAwal:"09/29/2013", tglAkhir:"",MPSTOK_KODE:""}]';
    }

    public function delete_periode_stok_opname(){
        $id_delete = $_POST['id_delete'];
        if($id_delete){
            $respon_delete = $this->mst_stok_opname_persediaan_model->delete($id_delete);
        }
        echo $respon_delete;
    }



}