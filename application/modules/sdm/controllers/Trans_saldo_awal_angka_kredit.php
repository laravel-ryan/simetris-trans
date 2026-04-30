<?php

use function PHPSTORM_META\map;

if (!defined('BASEPATH')) exit('No direct script access allowed');

class Trans_saldo_awal_angka_kredit extends MY_Controller{
	public function __construct() {
		parent::__construct();
        $this->load->helper(array('sdm_helper','application_helper'));
        $this->load->library(array('excel'));
		$models = array(
			'sdm/trans_saldo_awal_angka_kredit_model'
		);
		$this->load->model($models);
		$this->menu['top_menu'] = TRUE;
		$this->menu['title'] = 'Saldo Awal Angka Kredit';
		$this->menu['bootstrap3'] = TRUE;
		$this->menu['bootstrap3_simplex'] = TRUE;
	}

    function index(){
        $data['menu'] = $this->menu;
        $data['opt_jenis_angka_kredit'] = $this->getOptJenisAngkaKredit();
        $this->render('sdm/view_trans_saldo_awal_angka_kredit', $data, $this->menu, FALSE);
    }

    function getOptJenisAngkaKredit(){
        $option = '';
        $data =  $this->trans_saldo_awal_angka_kredit_model->getOptJenisAngkaKredit();
        foreach ($data as $key => $value) {
            $option .='<option value="'.$value['ID'].'">'.$value['TEXT'].'</option>';
        }
        return $option;
    }

    function get($is_from_local = FALSE){
        $params = array();
        $params['id'] = $this->input->post("id");
        // $params['filter_bulan_awal'] = $this->input->post("filter_bulan_awal");
        // $params['filter_bulan_akhir'] = $this->input->post("filter_bulan_akhir");
        $params['filter_satker'] = $this->input->post("filter_satker");

        // $saldo_awal_angka_kredit = array();
        // if(($params['filter_bulan_awal'] && $params['filter_bulan_akhir']) || $params['id']){
        //     $saldo_awal_angka_kredit = $this->trans_saldo_awal_angka_kredit_model->get($params);
        // }
        $saldo_awal_angka_kredit = $this->trans_saldo_awal_angka_kredit_model->get($params);

        if(!empty($saldo_awal_angka_kredit) && $params['id']){
            $params = array(
                'id_saldo_awal_angka_kredit'=>$saldo_awal_angka_kredit['ID']
            );
            $det_saldo_awal_angka_kredit = $this->trans_saldo_awal_angka_kredit_model->getDet($params);
            $saldo_awal_angka_kredit['data_detail'] = $det_saldo_awal_angka_kredit;
        }

        $data = array(
			'data'=>$saldo_awal_angka_kredit
		);
		
        if(!$is_from_local){
            echo json_encode($data);
        }
        else{
            return $saldo_awal_angka_kredit;
        }
    }

    function getDet(){
        $params['id_saldo_awal_angka_kredit'] = $this->input->post("id_saldo_awal_angka_kredit");
        $saldo_awal_angka_kredit = $this->trans_saldo_awal_angka_kredit_model->getDet($params);
        $return = array(
            'data'=>$saldo_awal_angka_kredit
        );
        echo json_encode($return);
    }

    public function loadNamaPegawai() {
		$response = array(
			'status' => FALSE,
			'results' => array(),
			'msg' => 'Parameter yang dikirim tidak valid.'
		);
		$search = $this->input->post('search');
        $isPnsP3k = $this->input->post("isPnsP3k");
		if (!empty($search)) {
            $param['search'] = $search;
            $param['isPnsP3k'] = $isPnsP3k;
			$data = $this->trans_saldo_awal_angka_kredit_model->loadNamaPegawai($param);
			if ($data) {
				$response['status'] = TRUE;
				$response['results'] = $data;
				$response['msg'] = '';
			} else {
				$response['msg'] = 'Pegawai tidak ditemukan.';
			}
		}
		echo json_encode($response);		
	}

    function simpanSaldoAwalAngkaKredit(){
        $data_form['id_saldo_awal_angka_kredit'] = $this->input->post("id_saldo_awal_angka_kredit");
        $data_form['pegawai'] = $this->input->post("pegawai");
        //data jabatan_pegawai, golongan_pegawai, unit_hitung sekarang otomatis tidak dari post 
        // $data_form['jabatan_pegawai'] = $this->input->post("jabatan_pegawai");
        // $data_form['golongan_pegawai'] = $this->input->post("golongan_pegawai");
        // $data_form['unit_hitung'] = $this->input->post("unit_hitung");
        $data_form['tahun'] = $this->input->post("tahun");
        $data_form['bulan_awal'] = $this->input->post("bulan_awal");
        $data_form['bulan_akhir'] = $this->input->post("bulan_akhir");
        // $data_form['nilai_angka_kredit_lama'] = $this->input->post("nilai_angka_kredit_lama");
        // $data_form['nilai_angka_kredit_baru'] = $this->input->post("nilai_angka_kredit_baru");
        // $data_form['nilai_angka_kredit_total'] = $this->input->post("nilai_angka_kredit_total");
        $data_form['pegawai_sk'] = $this->input->post("pegawai_sk");
        $data_form['tgl_sk'] = $this->input->post("tgl_sk");
        $data_form['detail'] = $this->input->post("detail");

        $arr_error_msg = array();
        if(empty($data_form['pegawai']) && empty($data_form['id_saldo_awal_angka_kredit'])){
            $arr_error_msg[]= 'Pegawai Harus Diisi';
        }
        // if(!$data_form['jabatan_pegawai']){
        //     $arr_error_msg[]= 'Jabatan Pegawai Harus Diisi';
        // }
        // if(!$data_form['golongan_pegawai']){
        //     $arr_error_msg[]= 'Golongan Pegawai Harus Diisi';
        // }
        // if(!$data_form['unit_hitung']){
        //     $arr_error_msg[]= 'Unit Hitung Harus Diisi';
        // }
        if(!$data_form['bulan_awal'] && empty($data_form['id_saldo_awal_angka_kredit'])){
            $arr_error_msg[]= 'Bulan Awal Harus Diisi';
        }
        if(!$data_form['bulan_akhir'] && empty($data_form['id_saldo_awal_angka_kredit'])){
            $arr_error_msg[]= 'Bulan Akhir Harus Diisi';
        }
        // if(!$data_form['nilai_angka_kredit_lama']){
        //     $arr_error_msg[]= 'Angka Kredit Lama Harus Diisi';
        // }
        // if(!$data_form['nilai_angka_kredit_baru']){
        //     $arr_error_msg[]= 'Angka Kredit Baru Harus Diisi';
        // }
        // if(!$data_form['nilai_angka_kredit_total']){
        //     $arr_error_msg[]= 'Angka Kredit Total Harus Diisi';
        // }
        // if(!$data_form['pegawai_sk']){
        //     $arr_error_msg[]= 'Pegawai Pembuat SK Harus Diisi';
        // }
        // if(!$data_form['tgl_sk']){
        //     $arr_error_msg[]= 'Tgl SK Harus Diisi';
        // }

        if(!$data_form['detail'] && empty($data_form['id_saldo_awal_angka_kredit'])){
            $arr_error_msg[]= 'Belum ada data detail angka kredit diinputkan';
        }

        if(empty($data_form['id_saldo_awal_angka_kredit'])){ //insert
            $data_pegawai = $this->trans_saldo_awal_angka_kredit_model->getDataPegawai($data_form['pegawai']);
            $arr_error_data_pegawai = $this->cekDataPegawaiBolehSimpan($data_pegawai);
            if(!empty($arr_error_data_pegawai)){
                $arr_error_msg = array_merge($arr_error_msg,$arr_error_data_pegawai);
            }
        }
        else{ //update
            $resume_angka_kredit = $this->trans_saldo_awal_angka_kredit_model->get($params = array('id'=>$data_form['id_saldo_awal_angka_kredit']));
            if($resume_angka_kredit){
                $data_form['bulan_awal'] = $resume_angka_kredit['BULAN_AWAL_MM_YYYY'];
                $data_form['bulan_akhir'] = $resume_angka_kredit['BULAN_AKHIR_MM_YYYY'];
                $kode_pegawai = $resume_angka_kredit['MST_PEGAWAI_MPG_KODE'];
                $data_form['pegawai'] = $kode_pegawai;
                $data_pegawai = $this->trans_saldo_awal_angka_kredit_model->getDataPegawai($kode_pegawai);
                $arr_error_data_pegawai = $this->cekDataPegawaiBolehSimpan($data_pegawai);
                if(!empty($arr_error_data_pegawai)){
                    $arr_error_msg = array_merge($arr_error_msg,$arr_error_data_pegawai);
                }
                
            }
            else{
                $arr_error_msg[] = 'Data yang anda ubah tidak ditemukan.';
            } 

        }

        $error_msg ='';
        foreach ($arr_error_msg as $key => $value) {
            if($error_msg == ''){
                $error_msg = $value;
            }
            else{
                $error_msg .= ', '.$value;
            }
        }

        $response = array(
            'status'=>FALSE,
            'msg'=>'',
            'data'=>array()
        );

        if($error_msg != ''){
            $error_msg = 'Proses simpan DIHENTIKAN : '.$error_msg;
            $response['msg'] = $error_msg;
            echo json_encode($response);
            return FALSE;
        }
        else{
            //jika baris detail empty dan bukan update maka akan hapus semua saldo awal dengan id yg ditentukan
            if(!$data_form['detail'] && !empty($data_form['id_saldo_awal_angka_kredit'])){
                $hapus = $this->trans_saldo_awal_angka_kredit_model->hapusPenilaianDanDetailPenilaian($data_form['id_saldo_awal_angka_kredit']);
                $data = $this->get(TRUE);
                $response = array(
                    'status'=>TRUE,
                    'msg'=>'Berhasil Simpan',
                    'data'=>$data
                );

                echo json_encode($response);
                return FALSE; 
            }

            $data_form['jabatan_pegawai'] = $data_pegawai['JABATAN'];
            $data_form['golongan_pegawai'] = $data_pegawai['GOLONGAN'];
            $data_form['unit_hitung'] = $data_pegawai['UNIT'];            

            //validasi detail dan mencari total angka kredit lama baru dan total
            $data_form['nilai_angka_kredit_lama'] = 0;
            $data_form['nilai_angka_kredit_baru'] = 0;
            $data_form['nilai_angka_kredit_total'] = 0;
            foreach ($data_form['detail'] as $key => $value) {
                if(empty($value['jenis_angka_kredit'])){
                    $response['msg'] = 'Lengkapi Baris di Tabel. Ada penetapan angka kredit yang belum diisi.';
                    echo json_encode($response);
                    return FALSE;
                }
                if(empty($value['input_det_lama']) && $value['input_det_lama'] != 0){
                    $response['msg'] = 'Lengkapi Baris di Tabel. Ada angka kredit lama yang belum diisi.';
                    echo json_encode($response);
                    return FALSE;
                }
                if(empty($value['input_det_baru']) && $value['input_det_baru'] != 0){
                    $response['msg'] = 'Lengkapi Baris di Tabel. Ada angka kredit baru yang belum diisi.';
                    echo json_encode($response);
                    return FALSE;
                }

                $data_form['nilai_angka_kredit_lama'] += (int)$value['input_det_lama'];
                $data_form['nilai_angka_kredit_baru'] += (int)$value['input_det_baru'];
                $data_form['nilai_angka_kredit_total'] += ((int)$value['input_det_lama'] + (int)$value['input_det_baru']);
            }

            $data_form['file_name'] = '';
            if (!empty($_FILES['file_sk']['tmp_name'])) {
                $data_server = getSettingFileSharingServer('sk_angka_kredit');
                if ($data_server) {
                    $file = $_FILES['file_sk'];
                    $tmp_file = $file['tmp_name'];
                    $file_type = $this->getFileType($file['name']);
                    $uniq = uniqid();
                    $data_form['file_name'] =  $uniq. '.' . $file_type;

                    $put_file = sendToFTP($data_server['SFSSERV_LOKASI_SERVER'], $data_server['SFSSERV_USERNAME'], $data_server['SFSSERV_PASSWORD'], $data_server['SFSSERV_PORT'], $data_server['SFSSERV_FOLDER'], $data_form['file_name'], $tmp_file, FALSE, FALSE, FALSE);
                    if (!$put_file['status']) {
                        $response['msg'] = $put_file['message'];

                        echo json_encode($response);
                        return FALSE;
                    }
                } else {
                    $response['msg'] = 'Pengaturan FTP tidak ditemukan. Proses simpan BATAL DILAKUKAN!';

                    echo json_encode($response);
                    return FALSE;
                }
            }
            $data_form['userid'] = $this->session->userdata('userid');
            
            $exp_bulan_akhir = explode('-',$data_form['bulan_akhir']);
            $bulan_akhir = $exp_bulan_akhir[0];
            $tahun_akhir = $exp_bulan_akhir[1];
            $data_form['tahun'] = $tahun_akhir;

            $simpan = $this->trans_saldo_awal_angka_kredit_model->simpan($data_form);
            if($simpan){
                $data = $this->get(TRUE);
                $response = array(
                    'status'=>TRUE,
                    'msg'=>'Berhasil Simpan',
                    'data'=>$data
                );

                echo json_encode($response);
                return FALSE;
            }
        }
    }

    function cekDataPegawaiBolehSimpan($data_pegawai){
        $arr_error_msg = array();
        if(empty($data_pegawai)){
            $arr_error_msg[]= 'Data Pegawai Tidak Ditemukan';
        }
        else{
            if(empty($data_pegawai['JABATAN']) ){
                $arr_error_msg[] = 'JABATAN Tidak Ditemukan';
            }
            if(empty($data_pegawai['GOLONGAN']) ){
                $arr_error_msg[] = 'GOLONGAN Tidak Ditemukan';
            }
            if(empty($data_pegawai['UNIT']) ){
                $arr_error_msg[] = 'UNIT Tidak Ditemukan';
            }
        }
        return $arr_error_msg;
    }

    public function getFileType($namaFile) {
		$fileType = strtolower(substr(strrchr($namaFile, "."), 1));

		return $fileType;
	}

	public function getMediaType($namaFile) {
		$fileType = $this->getFileType($namaFile);
		if ($fileType == 'gif' || $fileType == 'png' || $fileType == 'jpg' || $fileType == 'jpeg') {
			$mediaType = "image/$fileType";
		} else {
			$mediaType = "application/$fileType";
		}

		return $mediaType;
	}

    public function viewFileSk($id)
    {
    	// $id = $this->input->post('id');
    	$file_sk = $this->trans_saldo_awal_angka_kredit_model->getFileSk($id);

    	if($file_sk){
				$mediaType = $this->getMediaType($file_sk);
				$content = @getContentFileServer('sk_angka_kredit', $file_sk, 'Content-Type: '. $mediaType);

				if(!$content) {
					echo 'File tidak ditemukan.';
				}
		}
		if(!$file_sk){
			echo 'Belum ada file';
		}
    }

    function loadDataPegawai(){
        $kode_pegawai = $this->input->post("kode_pegawai");
        $response = array(
            'status'=>FALSE,
            'msg'=>'Data jabatan, golongan, dan satker tidak ditemukan.',
            'data'=>array()
        );
        $data_pegawai = $this->trans_saldo_awal_angka_kredit_model->getDataPegawai($kode_pegawai);
        if($data_pegawai){
            $response['status'] = TRUE;
            $response['msg'] = '';
            $response['data'] = $data_pegawai;
        }
        echo json_encode($response);
        
    }

    public function import_excel(){
        $response = array(
            'status'=>FALSE,
            'msg'=>'Peringatan! Tidak ada data disimpan.',
            'data'=>array()
        );
		if (isset($_FILES["excel_saldo_awal_angka_kredit"]["name"])) {
			$path = $_FILES["excel_saldo_awal_angka_kredit"]["tmp_name"];
			$object = PHPExcel_IOFactory::load($path);
            $temp_data = array();
            $worksheet = $object->getSheet(0);
            $highestRow = $worksheet->getHighestRow();
            $highestColumn = $worksheet->getHighestColumn();
            $temp_nip = '';	
            $temp_tahun = '';
            $temp_bulan_awal = '';
            $temp_bulan_akhir = '';
            $counter_angka_kredit_lama = 0;
            $counter_angka_kredit_baru = 0;
            $counter_angka_kredit_total = 0;
            $id_saldo_awal_angka_kredit = '';
            for($row=2; $row<=$highestRow; $row++)
            {
                // echo $row;
                $nip = $worksheet->getCellByColumnAndRow(0, $row)->getValue();
                $tahun = $worksheet->getCellByColumnAndRow(1, $row)->getValue();
                $bulan_awal = $worksheet->getCellByColumnAndRow(2, $row)->getValue();
                $bulan_akhir = $worksheet->getCellByColumnAndRow(3, $row)->getValue();
                $angka_kredit_lama = $worksheet->getCellByColumnAndRow(4, $row)->getValue();
                $angka_kredit_baru = $worksheet->getCellByColumnAndRow(5, $row)->getValue();
                $kode_jenis_penetapan = $worksheet->getCellByColumnAndRow(6, $row)->getValue();
                $keterangan = $worksheet->getCellByColumnAndRow(7, $row)->getValue();

                if($temp_nip != $nip|| $temp_tahun != $tahun|| $temp_bulan_awal != $bulan_awal){
                    if($row != 2){
                        $data_update_resume = array(
                            'id_saldo_awal_angka_kredit'=>$id_saldo_awal_angka_kredit,
                            'userid'=>'42',
                            'angka_kredit_lama'=> $counter_angka_kredit_lama,
                            'angka_kredit_baru'=> $counter_angka_kredit_baru,
                            'angka_kredit_total'=> $counter_angka_kredit_total,
                        );

                        $this->update_resume_angka_kredit($data_update_resume);

                        $counter_angka_kredit_lama = 0;
                        $counter_angka_kredit_baru = 0;
                        $counter_angka_kredit_total = 0;
                    }

                    $kode_pegawai = $this->trans_saldo_awal_angka_kredit_model->getKodePegawaiByNip($nip);
                    $id_saldo_awal_angka_kredit = '';
                    $temp_nip = '';
                    $temp_tahun = '';
                    $temp_bulan_awal = '';
                    if($kode_pegawai){
                        $data_pegawai = $this->trans_saldo_awal_angka_kredit_model->getDataPegawai($kode_pegawai);
                        if($data_pegawai){

                            $exp_bulan_akhir = explode('-', $bulan_akhir);
                            $tahun = $exp_bulan_akhir[1];

                            $data_form['userid'] = '42';
                            $data_form['pegawai'] = $kode_pegawai;
                            $data_form['jabatan_pegawai'] = $data_pegawai['JABATAN'];
                            $data_form['golongan_pegawai'] = $data_pegawai['GOLONGAN'];
                            $data_form['unit_hitung'] = $data_pegawai['UNIT'];
                            $data_form['tahun'] = $tahun;
                            $data_form['bulan_awal'] = $bulan_awal;
                            $data_form['bulan_akhir'] = $bulan_akhir;
                            $data_form['nilai_angka_kredit_lama'] = 0;
                            $data_form['nilai_angka_kredit_baru'] = 0;
                            $data_form['nilai_angka_kredit_total'] = 0;
                            $data_form['tgl_sk'] = '';
                            $data_form['pegawai_sk'] = '';
                            // echo '<pre>';var_dump($data_form);echo '</pre>';die();
                            $insert_trans_resume = $this->trans_saldo_awal_angka_kredit_model->simpan($data_form, FALSE);
                            if($insert_trans_resume){
                                $id_saldo_awal_angka_kredit = $insert_trans_resume;

                                $temp_nip = $nip;
                                $temp_tahun = $tahun;
                                $temp_bulan_awal = $bulan_awal;
                            }
                        }
                    }
                    
                }

                if($id_saldo_awal_angka_kredit){
                    $data_simpan_det['userid'] = '42';
                    $data_simpan_det['jenis_angka_kredit'] = $kode_jenis_penetapan;
                    $data_simpan_det['input_det_lama'] = floatval($angka_kredit_lama);
                    $data_simpan_det['input_det_baru'] = floatval($angka_kredit_baru);
                    $input_det_total = $data_simpan_det['input_det_lama'] + $data_simpan_det['input_det_baru']; 
                    $data_simpan_det['input_det_keterangan'] = $keterangan;
                    $data_simpan_det['id_saldo_awal_angka_kredit'] = $id_saldo_awal_angka_kredit;
                    $simpan_det = $this->trans_saldo_awal_angka_kredit_model->simpanDetSaldoAwalAngkaKredit($data_simpan_det);
                    if($simpan_det){
                        $counter_angka_kredit_lama += $data_simpan_det['input_det_lama'];  
                        $counter_angka_kredit_baru += $data_simpan_det['input_det_baru'];  
                        $counter_angka_kredit_total += $input_det_total;
                    }
                    if($row == $highestRow){
                        $data_update_resume = array(
                            'id_saldo_awal_angka_kredit'=>$id_saldo_awal_angka_kredit,
                            'userid'=>'42',
                            'angka_kredit_lama'=> $counter_angka_kredit_lama,
                            'angka_kredit_baru'=> $counter_angka_kredit_baru,
                            'angka_kredit_total'=> $counter_angka_kredit_total,
                        );

                        $this->update_resume_angka_kredit($data_update_resume);

                        $counter_angka_kredit_lama = 0;
                        $counter_angka_kredit_baru = 0;
                        $counter_angka_kredit_total = 0;
                    }
                }

            }
            $data = $this->get(TRUE);
            $response = array(
                'status'=>TRUE,
                'msg'=>'Import data telah selesai dilakukan. Silahkan cek kesesuaian data.',
                'data'=>$data
            );
            echo json_encode($response);
        }else{
            $response['msg'] = 'Tidak ada file yang masuk';
            echo json_encode($response);
		}
	}

    function update_resume_angka_kredit($params){
        $id_saldo_awal_angka_kredit = $params['id_saldo_awal_angka_kredit'];
        $userid = $params['userid'];
        $angka_kredit_lama = $params['angka_kredit_lama'];
        $angka_kredit_baru = $params['angka_kredit_baru'];
        $angka_kredit_total = $params['angka_kredit_total'];

        $data_resume = $this->trans_saldo_awal_angka_kredit_model->get(array('id'=>$id_saldo_awal_angka_kredit));

        if($data_resume){
            $data_update_resume['userid'] = $userid;
            $data_update_resume['pegawai'] = $data_resume['MST_PEGAWAI_MPG_KODE'];
            $data_update_resume['jabatan_pegawai'] = $data_resume['REF_JN_JB_FNG_RJJABF_KODE'];
            $data_update_resume['golongan_pegawai'] = $data_resume['REF_GOLONGAN_PEGAWAI_RGPG_KODE'];
            $data_update_resume['unit_hitung'] = $data_resume['MST_UNIT_MSU_KODE_HITUNG'];
            $data_update_resume['tahun'] = $data_resume['TAHUN_HITUNG'];
            $data_update_resume['bulan_awal'] = $data_resume['BULAN_AWAL_MM_YYYY'];
            $data_update_resume['bulan_akhir'] = $data_resume['BULAN_AKHIR_MM_YYYY'];
            $data_update_resume['nilai_angka_kredit_lama'] = $angka_kredit_lama;
            $data_update_resume['nilai_angka_kredit_baru'] = $angka_kredit_baru;
            $data_update_resume['nilai_angka_kredit_total'] = $angka_kredit_total;
            $data_update_resume['tgl_sk'] = $data_resume['TRAKP_TGL_SK'];
            $data_update_resume['pegawai_sk'] = $data_resume['MST_PEGAWAI_MPG_KODE_SK'];
            $data_update_resume['id_saldo_awal_angka_kredit'] = $id_saldo_awal_angka_kredit;

            $update_resume_angka_kredit = $this->trans_saldo_awal_angka_kredit_model->simpan($data_update_resume, FALSE);
        }

        return TRUE;
    }


    
    public function import_excel_test(){
        $response = array(
            'status'=>FALSE,
            'msg'=>'Peringatan! Tidak ada data disimpan.',
            'data'=>array()
        );
		if (isset($_FILES["excel_saldo_awal_angka_kredit"]["name"])) {
			$path = $_FILES["excel_saldo_awal_angka_kredit"]["tmp_name"];
			$object = PHPExcel_IOFactory::load($path);
            $temp_data = array();
            $worksheet = $object->getSheet(0);
            $highestRow = $worksheet->getHighestRow();
            $highestColumn = $worksheet->getHighestColumn();

            for($row=2; $row<=$highestRow; $row++)
            {
                $arr['MST_BARANG_MB_KODE'] = $worksheet->getCellByColumnAndRow(4, $row)->getValue();
                $arr['REF_GRUP_LINEN_RGL_KODE'] = $worksheet->getCellByColumnAndRow(11, $row)->getValue();
                $arr['NAMA_BARANG'] = $worksheet->getCellByColumnAndRow(6, $row)->getValue();

                $insert = $this->trans_saldo_awal_angka_kredit_model->insert_excel($arr);

                // echo $row;
                $nip = $worksheet->getCellByColumnAndRow(0, $row)->getValue();
                $tahun = $worksheet->getCellByColumnAndRow(1, $row)->getValue();
                $bulan_awal = $worksheet->getCellByColumnAndRow(2, $row)->getValue();
                $bulan_akhir = $worksheet->getCellByColumnAndRow(3, $row)->getValue();
                $angka_kredit_lama = $worksheet->getCellByColumnAndRow(4, $row)->getValue();
                $angka_kredit_baru = $worksheet->getCellByColumnAndRow(5, $row)->getValue();
                $kode_jenis_penetapan = $worksheet->getCellByColumnAndRow(6, $row)->getValue();
                $keterangan = $worksheet->getCellByColumnAndRow(7, $row)->getValue();
            }
        }

        $response = array(
                'status'=>TRUE,
                'msg'=>'Import data telah selesai dilakukan. Silahkan cek kesesuaian data.',
                'data'=>$data
            );
            echo json_encode($response);
    }
}