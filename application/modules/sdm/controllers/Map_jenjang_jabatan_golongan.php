<?php

use function PHPSTORM_META\map;

if (!defined('BASEPATH')) exit('No direct script access allowed');

class Map_jenjang_jabatan_golongan extends MY_Controller{
	public function __construct() {
		parent::__construct();
		$models = array(
			'sdm/map_jenjang_jabatan_golongan_model'
		);
		$this->load->model($models);
		$this->menu['top_menu'] = TRUE;
		$this->menu['title'] = 'Mapping Jenjang Jabatan dan Golongan';
		$this->menu['bootstrap3'] = TRUE;
		$this->menu['bootstrap3_simplex'] = TRUE;
	}

    function index(){
        $data['menu'] = $this->menu;
		$data['list_jab_fung_obj'] = json_encode($this->getJabFung('return','assoc'));
		$data['list_jab_fung'] = json_encode($this->getJabFung('return'));

        $data['list_golongan_obj'] = json_encode($this->getGolongan('return','assoc'));
		$data['list_golongan'] = json_encode($this->getGolongan('return'));

        $data['list_koef_predikat_obj'] = json_encode($this->getKoefPredikat('return','assoc'));
		$data['list_koef_predikat'] = json_encode($this->getKoefPredikat('return'));
        $this->render('sdm/view_map_jenjang_jabatan_golongan', $data, $this->menu, FALSE);
    }
    public function getJabFung($type = 'return', $array_type = 'array')
	{
		$data_jab_fung = $this->map_jenjang_jabatan_golongan_model->getJabFung();
		$ret = array();
		foreach($data_jab_fung as $key => $value) {
			$ret['assoc'][$value['KODE_JABATAN']] = $value['NAMA_JABATAN'] . ' - ' . $value['KODE_JABATAN'];
            $ret['array'][] = $value['NAMA_JABATAN'] . ' - ' . $value['KODE_JABATAN'];
		}
		if($type == 'return'){
			return $ret[$array_type];
		}
		else{
			echo json_encode($ret[$array_type]);
		}
	}

    public function getGolongan($type = 'return', $array_type = 'array')
	{
		$data_golongan = $this->map_jenjang_jabatan_golongan_model->getGolongan();
		$ret = array();
		foreach($data_golongan as $key => $value) {
			$ret['assoc'][$value['KODE_GOLONGAN']] = $value['NAMA_GOLONGAN'] . ' - ' . $value['KODE_GOLONGAN'];
            $ret['array'][] = $value['NAMA_GOLONGAN'] . ' - ' . $value['KODE_GOLONGAN'];
		}
		if($type == 'return'){
			return $ret[$array_type];
		}
		else{
			echo json_encode($ret[$array_type]);
		}
	}

    public function getKoefPredikat($type = 'return', $array_type = 'array')
	{
		$data_koef_predikat = $this->map_jenjang_jabatan_golongan_model->getKoefPredikat();
		$ret = array();
		foreach($data_koef_predikat as $key => $value) {
			$ret['assoc'][$value['KODE_KOEF_PREDIKAT']] = $value['NAMA_KOEF_PREDIKAT'] . ' - ' . $value['KODE_KOEF_PREDIKAT'];
            $ret['array'][] = $value['NAMA_KOEF_PREDIKAT'] . ' - ' . $value['KODE_KOEF_PREDIKAT'];
		}
		if($type == 'return'){
			return $ret[$array_type];
		}
		else{
			echo json_encode($ret[$array_type]);
		}
	}

    function s2PilihJenjang(){
        $ret =array();
        $q = $this->input->post("q");
        if(isset($q['term'])){
            $ret = $this->map_jenjang_jabatan_golongan_model->s2PilihJenjang($q['term']);
        }
        echo json_encode($ret);
    }

    function loadDataJabfung(){
        $kode_jenjang = $this->input->post('kode_jenjang');
		$dataJabFung = $this->map_jenjang_jabatan_golongan_model->dataJabFung($kode_jenjang);
		if($dataJabFung){
			foreach ($dataJabFung as $key => $value) {
				$dataJabFung[$key]['IS_AKTIF'] = $value['IS_AKTIF'] == '1' ? TRUE : FALSE;
			}
		}
		echo json_encode($dataJabFung);
    }

    function loadDataGolongan(){
        $kode_jenjang = $this->input->post('kode_jenjang');
		$dataGolongan = $this->map_jenjang_jabatan_golongan_model->dataGolongan($kode_jenjang);
		if($dataGolongan){
			foreach ($dataGolongan as $key => $value) {
				$dataGolongan[$key]['IS_AKTIF'] = $value['IS_AKTIF'] == '1' ? TRUE : FALSE;
			}
		}
		echo json_encode($dataGolongan);
    }

    function loadDataSetKoefPredikat(){
        $kode_jenjang = $this->input->post('kode_jenjang');
		$dataKoefPredikat = $this->map_jenjang_jabatan_golongan_model->dataKoefPredikat($kode_jenjang);
		if($dataKoefPredikat){
			foreach ($dataKoefPredikat as $key => $value) {
				$dataKoefPredikat[$key]['IS_AKTIF'] = $value['IS_AKTIF'] == '1' ? TRUE : FALSE;
			}
		}
		echo json_encode($dataKoefPredikat);
    }

    function simpanMappingJabFung(){
        // echo '<pre>';var_dump($_POST);echo '</pre>';die();
        $data_jab_fung = $this->input->post("data_jab_fung");
        $kode_jenjang = $this->input->post("kode_jenjang");

        $ret = array(
            "status"=>FALSE,
            "msg"=>'Belum ada data yang akan disimpan'
        );

        if($kode_jenjang){
            $is_exist_kode_jenjang = $this->map_jenjang_jabatan_golongan_model->isExistKodeJenjang($kode_jenjang);
            if(!$is_exist_kode_jenjang){
                $ret['msg'] = "Gagal Simpan. Muat ulang halaman, kode jenjang tidak ditemukan didatabase.";
                echo json_encode($ret);
                return FALSE;
            }
        }
        else{
            $ret['msg'] = "Gagal Simpan. Muat ulang halaman, kode jenjang tidak ditemukan.";
            echo json_encode($ret);
            return FALSE;
        }


        if($data_jab_fung){
            // validasi apakah ada data didelete
            $param = array(
                "kode_jenjang"=>$kode_jenjang
            );
            $data_mapping_jab_fung =  $this->map_jenjang_jabatan_golongan_model->getMapJabFung($param);
            $arr_kode_jabatan_data_post = array();
            foreach ($data_jab_fung as $key => $value) {
                $arr_kode_jabatan_data_post[] = $value['KODE_JABATAN'];
            }
            $is_any_deleted = FALSE;
            foreach ($data_mapping_jab_fung as $key => $value) {
                $is_any_deleted = !(in_array($value['KODE_JABATAN'],$arr_kode_jabatan_data_post));
                if($is_any_deleted){
                    $ret['msg'] = "Gagal Simpan. Ada data yang dihapus. Data tidak boleh dihapus, hanya boleh mengubah status aktif saja. Mohon muat ulang halaman jika pesan kesalahan ini tidak sesuai";
                    echo json_encode($ret);
                    return FALSE;
                    break;
                }
            }

            $gagal_simpan = array();
            $cek = array();
// echo '<pre>';var_dump($data_jab_fung);echo '</pre>';die();
            foreach ($data_jab_fung as $key => $value) {
                $param = array(
                    "kode_jenjang"=>$kode_jenjang,
                    "kode_jabatan"=>$data_jab_fung[$key]['KODE_JABATAN']
                );
                $data_mapping_jab_fung = $this->map_jenjang_jabatan_golongan_model->getMapJabFung($param);
                if($data_mapping_jab_fung){
                    $cek[] = 'x';
                    $status_aktif_data_post =  ($data_jab_fung[$key]['IS_AKTIF']=='true')?1:0;
                    if($data_mapping_jab_fung[0]['IS_AKTIF'] != $status_aktif_data_post){
                        $id_mapping_jabfung = $data_mapping_jab_fung[0]['ID'];
                        $simpan = $this->map_jenjang_jabatan_golongan_model->simpanMappingJabFung($data_jab_fung[$key], $kode_jenjang, $id_mapping_jabfung);
                        if(!$simpan){
                            $gagal_simpan[] = $data_jab_fung[$key]['KODE_JABATAN'];
                        }
                    }
                }
                else{
                    $cek[] = 'y';
                    $simpan = $this->map_jenjang_jabatan_golongan_model->simpanMappingJabFung($data_jab_fung[$key], $kode_jenjang, $id_mapping_jabfung = '');
                    if(!$simpan){
                        $gagal_simpan[] = $data_jab_fung[$key]['KODE_JABATAN'];
                    }
                }
            }

            if(!$gagal_simpan){
                $cek_text = '';
                foreach ($cek as $key => $value) {
                    $cek_text.=' '.$value;
                }
                $ret = array(
                    "status"=>TRUE,
                    "msg"=>'Proses simpan telah dilakukan.',
                    "cek"=>$cek_text
                );
            }
            else{
                $ret = array(
                    "status"=>TRUE,
                    "msg"=>'Proses simpan telah dilakukan. Ada beberapa data yang gagal simpan'
                );
            }
        }
        echo json_encode($ret);
    }

    function simpanMappingGolongan(){
        // echo '<pre>';var_dump($_POST);echo '</pre>';die();
        $data_golongan = $this->input->post("data_golongan");
        $kode_jenjang = $this->input->post("kode_jenjang");

        $ret = array(
            "status"=>FALSE,
            "msg"=>'Belum ada data jabatan yang akan disimpan'
        );

        if($kode_jenjang){
            $is_exist_kode_jenjang = $this->map_jenjang_jabatan_golongan_model->isExistKodeJenjang($kode_jenjang);
            if(!$is_exist_kode_jenjang){
                $ret['msg'] = "Gagal Simpan. Muat ulang halaman, kode jenjang tidak ditemukan didatabase.";
                echo json_encode($ret);
                return FALSE;
            }
        }
        else{
            $ret['msg'] = "Gagal Simpan. Muat ulang halaman, kode jenjang tidak ditemukan.";
            echo json_encode($ret);
            return FALSE;
        }


        if($data_golongan){
            // validasi apakah ada data didelete
            $param = array(
                "kode_jenjang"=>$kode_jenjang
            );
            $data_mapping_golongan =  $this->map_jenjang_jabatan_golongan_model->getMapGolongan($param);
            $arr_kode_golongan_data_post = array();
            foreach ($data_golongan as $key => $value) {
                $arr_kode_golongan_data_post[] = $value['KODE_GOLONGAN'];
                if($value['URUTAN'] == ''){
                    $ret['msg'] = "Gagal Simpan. Ada kolom urutan yang belum terisi.";
                    echo json_encode($ret);
                    return FALSE;
                    break;
                }
                if($value['URUTAN'] == ''){
                    $ret['msg'] = "Gagal Simpan. Ada kolom urutan yang belum terisi.";
                    echo json_encode($ret);
                    return FALSE;
                    break;
                }
            }
            $is_any_deleted = FALSE;
            foreach ($data_mapping_golongan as $key => $value) {
                $is_any_deleted = !(in_array($value['KODE_GOLONGAN'],$arr_kode_golongan_data_post));
                if($is_any_deleted){
                    $ret['msg'] = "Gagal Simpan. Ada data yang dihapus. Data tidak boleh dihapus, hanya boleh mengubah status aktif saja. Mohon muat ulang halaman jika pesan kesalahan ini tidak sesuai";
                    echo json_encode($ret);
                    return FALSE;
                    break;
                }
            }

            $gagal_simpan = array();
            $cek = array();
            // echo '<pre>';var_dump($data_golongan);echo '</pre>';die();
            foreach ($data_golongan as $key => $value) {
                $param = array(
                    "kode_jenjang"=>$kode_jenjang,
                    "kode_golongan"=>$data_golongan[$key]['KODE_GOLONGAN']
                );
                $data_mapping_golongan = $this->map_jenjang_jabatan_golongan_model->getMapGolongan($param);
                if($data_mapping_golongan){
                    $status_aktif_data_post =  ($data_golongan[$key]['IS_AKTIF']=='true')?1:0;
                    if($data_mapping_golongan[0]['IS_AKTIF'] != $status_aktif_data_post){
                        $id_mapping_golongan = $data_mapping_golongan[0]['ID'];
                        $simpan = $this->map_jenjang_jabatan_golongan_model->simpanMappingGolongan($data_golongan[$key], $kode_jenjang, $id_mapping_golongan);
                        if(!$simpan){
                            $gagal_simpan[] = $data_golongan[$key]['KODE_GOLONGAN'];
                        }
                    }
                }
                else{
                    $simpan = $this->map_jenjang_jabatan_golongan_model->simpanMappingGolongan($data_golongan[$key], $kode_jenjang, $id_mapping_golongan = '');
                    if(!$simpan){
                        $gagal_simpan[] = $data_golongan[$key]['KODE_GOLONGAN'];
                    }
                }
            }

            if(!$gagal_simpan){
                $ret = array(
                    "status"=>TRUE,
                    "msg"=>'Proses simpan telah dilakukan.'
                );
            }
            else{
                $ret = array(
                    "status"=>TRUE,
                    "msg"=>'Proses simpan telah dilakukan. Ada beberapa data yang gagal simpan'
                );
            }
        }
        echo json_encode($ret);
    }

    function simpanMappingSetKoefPredikat(){
        // echo '<pre>';var_dump($_POST);echo '</pre>';die();
        $data_set_koef_predikat = $this->input->post("data_set_koef_predikat");
        $kode_jenjang = $this->input->post("kode_jenjang");

        $ret = array(
            "status"=>FALSE,
            "msg"=>'Belum ada data jabatan yang akan disimpan'
        );

        if($kode_jenjang){
            $is_exist_kode_jenjang = $this->map_jenjang_jabatan_golongan_model->isExistKodeJenjang($kode_jenjang);
            if(!$is_exist_kode_jenjang){
                $ret['msg'] = "Gagal Simpan. Muat ulang halaman, kode jenjang tidak ditemukan didatabase.";
                echo json_encode($ret);
                return FALSE;
            }
        }
        else{
            $ret['msg'] = "Gagal Simpan. Muat ulang halaman, kode jenjang tidak ditemukan.";
            echo json_encode($ret);
            return FALSE;
        }


        if($data_set_koef_predikat){
            // validasi apakah ada data didelete
            $param = array(
                "kode_jenjang"=>$kode_jenjang
            );
            $data_mapping_koef_predikat =  $this->map_jenjang_jabatan_golongan_model->getSetKoefPredikat($param);
            $arr_kode_koef_predikat_data_post = array();
            foreach ($data_set_koef_predikat as $key => $value) {
                $arr_kode_koef_predikat_data_post[] = $value['KODE_KOEF_PREDIKAT'];
            }
            $is_any_deleted = FALSE;
            foreach ($data_mapping_koef_predikat as $key => $value) {
                $is_any_deleted = !(in_array($value['KODE_KOEF_PREDIKAT'],$arr_kode_koef_predikat_data_post));
                if($is_any_deleted){
                    $ret['msg'] = "Gagal Simpan. Ada data yang dihapus. Data tidak boleh dihapus, hanya boleh mengubah status aktif saja. Mohon muat ulang halaman jika pesan kesalahan ini tidak sesuai";
                    echo json_encode($ret);
                    return FALSE;
                    break;
                }
            }

            $gagal_simpan = array();
            $cek = array();
            // echo '<pre>';var_dump($data_set_koef_predikat);echo '</pre>';die();
            foreach ($data_set_koef_predikat as $key => $value) {
                $param = array(
                    "kode_jenjang"=>$kode_jenjang,
                    "kode_koef_predikat"=>$data_set_koef_predikat[$key]['KODE_KOEF_PREDIKAT']
                );
                $data_mapping_koef_predikat = $this->map_jenjang_jabatan_golongan_model->getSetKoefPredikat($param);
                if($data_mapping_koef_predikat){
                    $id_set_koef_predikat = $data_mapping_koef_predikat[0]['ID'];
                    $simpan = $this->map_jenjang_jabatan_golongan_model->simpanSetKoefPredikat($data_set_koef_predikat[$key], $kode_jenjang, $id_set_koef_predikat);
                    if(!$simpan){
                        $gagal_simpan[] = $data_set_koef_predikat[$key]['KODE_KOEF_PREDIKAT'];
                    }

                    // $status_aktif_data_post =  ($data_set_koef_predikat[$key]['IS_AKTIF']=='true')?1:0;
                    // if($data_mapping_koef_predikat[0]['IS_AKTIF'] != $status_aktif_data_post){
                        
                    // }
                }
                else{
                    $simpan = $this->map_jenjang_jabatan_golongan_model->simpanSetKoefPredikat($data_set_koef_predikat[$key], $kode_jenjang, $id_set_koef_predikat = '');
                    if(!$simpan){
                        $gagal_simpan[] = $data_set_koef_predikat[$key]['KODE_KOEF_PREDIKAT'];
                    }
                }
            }

            if(!$gagal_simpan){
                $ret = array(
                    "status"=>TRUE,
                    "msg"=>'Proses simpan telah dilakukan.'
                );
            }
            else{
                $ret = array(
                    "status"=>TRUE,
                    "msg"=>'Proses simpan telah dilakukan. Ada beberapa data yang gagal simpan'
                );
            }
        }
        echo json_encode($ret);
    }

    function loadSetAngkaKredit(){
        $kode_jenjang = $this->input->post("kode_jenjang");

        $return = array(
            'status'=>TRUE,
            'msg'=>'',
            'data'=>array(
                "angka_kredit_kepangkatan"=>'',
                "angka_kredit_jenjang"=>'',
                'status_aktif'=>''

            )
        );

        if($kode_jenjang){
            $angka_kredit = $this->map_jenjang_jabatan_golongan_model->loadSetAngkaKredit($kode_jenjang);
        
            if($angka_kredit){
                $return['data']["angka_kredit_kepangkatan"] = $angka_kredit['KEPANGKATAN'];
                $return['data']["angka_kredit_jenjang"] = $angka_kredit['JENJANG'];
                $return['data']["status_aktif"] = $angka_kredit['IS_AKTIF'];
            }
        }
        
        echo json_encode($return);

    }

    function simpanSetAngkaKredit(){
        $data_angka_kredit['angka_kredit_kepangkatan'] = $this->input->post("angka_kredit_kepangkatan"); 
        $data_angka_kredit['angka_kredit_jenjang'] = $this->input->post("angka_kredit_jenjang"); 
        $data_angka_kredit['status_aktif_set_angka_kredit'] = $this->input->post("status_aktif_set_angka_kredit"); 
        $data_angka_kredit['kode_jenjang'] = $this->input->post("kode_jenjang"); 

        $return = array(
            'status'=>FALSE,
            'msg'=>'Gagal Simpan. Parameter tidak lengkap. Mohon muat ulang halaman dan coba kembali.',
            'data'=>array()
        );
        if($data_angka_kredit){
            $simpan = $this->map_jenjang_jabatan_golongan_model->simpanSetAngkaKredit($data_angka_kredit);
            if($simpan){
                $return['status'] = TRUE;
                $return['msg'] = 'Berhasil Simpan.';
            }
            else{
                $return['msg'] = 'Gagal Simpan. Terjadi kesalahan saat proses simpan.';
            }
        }
        echo json_encode($return);
    }
}