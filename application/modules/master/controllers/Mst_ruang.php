<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mst_ruang extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'master/mst_ruang_model');
        $this->load->helper('mst_ruang_rawat_helper');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
        $this->load->library('upload');
    }

    public function index() {
        $this->menu['active'] = 500;
        $data['ruang'] = $this->mst_ruang_model->get_mst_ruang();
        $data['list_plyGedung9'] = $this->mst_ruang_model->getPlyGedung();
        $data['fungsiRuang'] = $this->mst_ruang_model->getFungsiRuang();
        $data['pegawai'] = $this->mst_ruang_model->getPegawai();
        $data['smf'] = $this->mst_ruang_model->getSmf();
		
        $this->log_activity('view master ruang', '', $this->session->userdata('username'), 'master ruang', 'master', $_SERVER['REMOTE_ADDR'], '1');
        $this->render('master/mst_ruang', $data, $this->menu);
    }

    public function ajax_save_ruangan()
	{
        $this->_validate_ruangan();
        $returnData;
        $x=$_POST['aksi'];

        if(!empty($_POST['kode'])){
            
		    $data = array(
                'MSR_NAMA' => $_POST['nama'],
                'MSR_LANTAI' => $_POST['lantai'],
                'MSR_STAT_RWTGAB' => $_POST['statRawatGab'],
                'MSR_ISAKTIF' => !empty($_POST['isAktifValue']) ? $_POST['isAktifValue'] : '0',
                'MSR_USERUPDATE' => $this->session->userdata('userid'),
                'MST_PLY_GEDUNG_MPGE_KODE' => $_POST['plyGedung'],
                'REF_FUNGSI_RUANG_RFR_KODE' => $_POST['fungsiRuang'],
                'MST_UNIT_INSTALASI_MINS_KODE' => $_POST['instalasi'],
                'MST_PEGAWAI_MPG_KODE' => $_POST['kepalaRuangan'],
                'MST_SMF_MSMF_KODE' => $_POST['smf'],
                'MSR_NOTELP' =>  $_POST['noTelp'],
                'MSR_IS_VIA_RESERVASI' => $_POST['isViaReservasiValue'],
                'MST_UNIT_MSU_KODE' => $_POST['satker'],
                //
                'MSR_LABEL'=> $_POST['inputLabel'],
                'MST_UNIT_INST_MINS_KD_REF'=> $_POST['UnitInstalasi'],
                'MSR_IS_ALLOW_FAST_TRACK'=> !empty($_POST['isFastTrack']) ? $_POST['isFastTrack'] : '0',
                'MSR_IS_INFEKSIUS'=> !empty($_POST['isInfeksius']) ? $_POST['isInfeksius'] : '0',
                'MSR_IS_ALLOW_TITIP'=> !empty($_POST['isTitip']) ? $_POST['isTitip'] : '0',
                'MSR_IS_AIRBONE'=> !empty($_POST['isAirbone']) ? $_POST['isAirbone'] : '0',
                'MSR_JML_BED_SK'=> $_POST['jmlBedSk'],
                'MSR_NO_SK'=> $_POST['noSk'],
                'REF_JNS_KMR_KEMK_RJKK_KODE'=> $_POST['jnsKmrKesRuang']
            );
            if($_POST['aksi']=='create'){
                $dataInsKode =array(
                    'MSR_KODE' => $_POST['kode']
                );
                $dataIns = array_merge($dataInsKode, $data);
                $returnData = $this->mst_ruang_model->save_ruangan($dataIns);
            }else{
                $id = $_POST['kode'];
                $returnData=$this->mst_ruang_model->update_ruangan($id, $data);
            }
		    echo json_encode(array("status" =>  TRUE, "status_creat"=>$returnData));
        }
    }

    private function _validate_ruangan()
	{
		$data = array();
		$data['error_string'] = array();
		$data['inputerror'] = array();
		$data['status'] = TRUE;

		if($this->input->post('kode') == '')
		{
			$data['inputerror'][] = 'kode';
			$data['error_string'][] = 'Kode ruangan required';
			$data['status'] = FALSE;
		}

		if($this->input->post('nama') == '')
		{
			$data['inputerror'][] = 'nama';
			$data['error_string'][] = 'Nama Ruangan required';
			$data['status'] = FALSE;
		}

		if($data['status'] === FALSE)
		{
			echo json_encode($data);
			exit();
		}
	}

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
            $issukses = '0';
            $id = $_POST['id'];
            $del = $this->mst_ruang_model->delete($id);
            echo json_encode(array("status" => 'TRUE'));
            $this->log_activity('delete master ruang', $_POST['id'], $this->session->userdata('username'), 'master ruang', 'master', $_SERVER['REMOTE_ADDR'], $issukses);
        }
    }

    // end of delete section
    /*     * ************************************************************************ */
    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $ruang = $this->mst_ruang_model->get_mst_ruang_by_id($id);
            foreach ($ruang->result() as $row) {
                $re_data = array(
                    'kode' => $row->MSR_KODE,
                    'nama' => $row->MSR_NAMA,
                    'lantai' => $row->MSR_LANTAI,
                    'statRawatGab' => $row->MSR_STAT_RWTGAB,
                    'plyGedung' => $row->MST_PLY_GEDUNG_MPGE_KODE,
                    'fungsiRuang' => $row->REF_FUNGSI_RUANG_RFR_KODE,
                    'instalasi' => $row->MST_UNIT_INSTALASI_MINS_KODE,
                    'kepalaRuangan' => $row->MST_PEGAWAI_MPG_KODE,
                    'smf' => $row->MST_SMF_MSMF_KODE,
                    'isaktif' => $row->MSR_ISAKTIF,
                    'telp' => $row->MSR_NOTELP,
                    'isViaReservasi' => $row->MSR_IS_VIA_RESERVASI,
                    'satker' => $row->MST_UNIT_MSU_KODE,
                    //
                    'inputLabel'=>$row->MSR_LABEL,
                    'UnitInstalasi'=>$row->MST_UNIT_INST_MINS_KD_REF,
                    'isFastTrack'=>$row->MSR_IS_ALLOW_FAST_TRACK,
                    'isInfeksius'=>$row->MSR_IS_INFEKSIUS,
                    'isTitip'=>$row->MSR_IS_ALLOW_TITIP,
                    'isAirbone'=>$row->MSR_IS_AIRBONE,
                    'jmlBedSk'=>$row->MSR_JML_BED_SK,
                    'noSk'=>$row->MSR_NO_SK,
                    'jnsKmrKesRuang'=>$row->REF_JNS_KMR_KEMK_RJKK_KODE
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('master/mst_ruang');
        }
    }


    ///data tabel ruangan   
    public function ajax_list()
	{   
        $list = $this->mst_ruang_model->get_datatables($this->input->post());
		$data = array();
		$no = $_POST['start'];
		foreach ($list as $person) {
            if ($person->MSR_ISAKTIF == 0) {
                $isaktif = '<span class="label label-important">Nonaktif</span>';
            } else {
                $isaktif = '<span class="label label-success">Aktif</span>';
            }
            // status rawat gabungan
            if ($person->MSR_STAT_RWTGAB == 1) {
                $statusRawatGab = 'Ya';
            } else {
                $statusRawatGab = 'Tidak';
            }

            $actionButton = '
                <div class="btn-group">
                    <button class="btn btn-warning" type="button" id="btn-ubah" onclick="editBtnRuangan('."'".$person->MSR_KODE."'".')" ><i class="icon-edit"></i> Ubah</button>
                    <button class="btn btn-danger" type="button" id="btn-hapus" onclick="hapusBtnRuangan('."'".$person->MSR_KODE."'".')" ><i class="icon-trash"></i> Hapus</button>
                </div>';    

			$no++;
			$row = array();
			$row[] = $person->MSR_KODE;
            $row[] = $person->MSR_NAMA;
            $row[] = $person->MPGE_NAMA;
            $row[] = $person->MSR_LANTAI;
            $row[] = $person->RFR_NAMA;
            $row[] = $statusRawatGab;
            $row[] = $person->MINS_NAMA;
            $row[] = $person->MSMF_NAMA;
            $row[] = $person->MPG_NAMA;
            $row[] = $isaktif;
            $row[] = $actionButton;
            $row[] = $person->REF_JNS_KMR_KEMK_RJKK_KODE;


			$data[] = $row;
		}

		$output = array(
						"draw" => $_POST['draw'],
						"recordsTotal" => $this->mst_ruang_model->count_all(),
						"recordsFiltered" => $this->mst_ruang_model->count_filtered(),
						"data" => $data,
				);
		//output to json format
		echo json_encode($output);
    }

    public function loadSubPoliklinik() {
		if (!empty($_POST['key'])) {
			$key = strtolower($_POST['key']);
			$data = $this->mst_ruang_model->getAllUnitInstalasi($key);
			echo '<option value="">...</option>';
			foreach ($data->result() as $row) {
				echo '<option value="' . $row->MINS_KODE . '">' . $row->MINS_NAMA . ' - '.$row->MINS_KODE.'</option>';
			}
		}
	}


// =============================================================
// controller from kamar rawat
    ///data tabel kamar rawat
    
    public function ajax_list_kamar()
	{   
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            // $this->mst_ruang_model->get_dataid_kamar($id);
            $list = $this->mst_ruang_model->get_datatables_kamar($id);
            $data = array();
            $no = $_POST['start'];
            foreach ($list as $person) {
                if ($person->MKRWT_ISAKTIF == 0) {
                    $isaktif = '<span class="label label-important">Nonaktif</span>';
                    // $isaktif = '<span class="text-success"><i class="fa fa-check"></i> Aktif</span>';
                } else {
                    // $isaktif = '<span class="text-error"><i class="fa fa-times"></i> Tidak Aktif</span>';
                    $isaktif = '<span class="label label-success">Aktif</span>';
                }
                // status gener
                if ($person->MKRWT_GENDER == 1) {
                    $gender = 'Ya';
                } else {
                    $gender = 'Tidak';
                }
                $actionButton = '
                <div class="btn-group">
                    <button class="btn btn-warning" type="button" id="btn-ubah-kamar" onclick="editBtnKamar('."'".$person->MKRWT_KODE."'".')" ><i class="icon-edit"></i> Ubah</button>
                    <button class="btn btn-danger" type="button" id="btn-hapus-kamar" onclick="hapusBtnKamar('."'".$person->MKRWT_KODE."'".')" ><i class="icon-trash"></i> Hapus</button>
                </div>';  

                $no++;
                $row = array();
                $row[] = $person->MKRWT_KODE;
                $row[] = $person->MKRWT_NAMA;
                $row[] = $isaktif;
                $row[] = $person->RKLS_NAMA;
                $row[] = $person->MSR_NAMA;
                $row[] = $person->RCB_NAMA;
                $row[] = $person->RSIN_NAMA;
                $row[] = $gender;
                $row[] = $actionButton;
                $row[] = $person->REF_JNS_KMR_KEMK_RJKK_KODE;

                $data[] = $row;
            }

            $output = array(
                            "draw" => $_POST['draw'],
                            "recordsTotal" => $this->mst_ruang_model->count_all_kamar(),
                            "recordsFiltered" => $this->mst_ruang_model->count_filtered_kamar(),
                            "data" => $data,
                    );
            //output to json format
            echo json_encode($output);
        } else {
            redirect('master/mst_ruang');
        }
    }

    public function getShowDropdownRefRuangJS(){
        $list_refruang = $this->mst_ruang_model->getAllRefRuang()->result();
        echo json_encode($list_refruang);
    }

    public function del_kamar() {
        if (!empty($_POST['id'])) {
            $issukses = '0';
            $id = $_POST['id'];
            $cekDataImg	= $this->mst_ruang_model->getCekDataImg($id);
            $sts;
            if($cekDataImg->FOTO_NAME != null){
                $status = $this->mst_ruang_model->deleteFileFunc($cekDataImg->FOTO_NAME, 'upload_file_master_ruang' );
                if($status['status']==1){
                    $del = $this->mst_ruang_model->delete_kamar($id);
                    $sts= 1;
                }else{
                    var_dump($status);
                    $sts= $status;
                }
            }else{
                $del = $this->mst_ruang_model->delete_kamar($id);
                $sts= 1;
            }
            echo json_encode(array("status" => $sts));
            $this->log_activity('delete master ruang', $_POST['id'], $this->session->userdata('username'), 'master ruang', 'master', $_SERVER['REMOTE_ADDR'], $issukses);
        }
    }

    function get_form_values_kamar() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $kamarrawat = $this->mst_ruang_model->get_kamarrawat_by_id($id);
            foreach ($kamarrawat->result() as $row) {
                $kode_cara_bayar = '';
                $kode_jenis_bayar = '';
                $kode_paket_jaminan = '';
                if (!empty($row->REF_CR_BYR_RCB_KODE_KLS_LAIN)) {
                    $explode_cara_bayar = explode('.', $row->REF_CR_BYR_RCB_KODE_KLS_LAIN);
                    $kode_cara_bayar = $explode_cara_bayar[0];
                    if (!empty($explode_cara_bayar[1])) {
                        $kode_jenis_bayar = $explode_cara_bayar[0] . '.' . $explode_cara_bayar[1];
                        if (!empty($explode_cara_bayar[2])) {
                            $kode_paket_jaminan = $explode_cara_bayar[0] . '.' . $explode_cara_bayar[1] . '.' . $explode_cara_bayar[2];
                        }
                    }
                }
                $arr_inputMultiSMFKamar = explode ("|",$row->MST_SMF_MSMF_KODE);
                $arr_inputREFKelasLain = explode ("|",$row->REF_KELAS_RLKS_KODE_LAIN);
                $re_data = array(
                    'kodeKamar' => $row->MKRWT_KODE,
                    'namaKamar' => $row->MKRWT_NAMA,
                    'isAktifKamar' => $row->MKRWT_ISAKTIF,
                    'refkelas' => $row->REF_KELAS_RLKS_KODE,
                    'refruang' => $row->MST_RUANG_MSR_KODE,
                    'statusinaktifKamar' => $row->REF_STATUS_INAKTIF_RSIN_KODE,
                    'genderKamar' => $row->MKRWT_GENDER,

                    'inputJmlBedKamar' =>$row->MKRWT_JML_BED,
                    'inputREFKelasLain' =>$arr_inputREFKelasLain ,
                    'inputUsiaKamar' =>$row->MKRWT_USIA ,
                    'keteranganKamar' =>$row->MKRWT_KET_KAMAR ,
                    'inputMultiSMFKamar' =>$arr_inputMultiSMFKamar,
                    'fungsiRuangkamar' =>$row->REF_FUNGSI_RUANG_RFR_KODE ,

                    'isInfeksiusKamar' =>$row->MKRWT_IS_INFEKSIUS,
                    'isAirboneKamar' =>$row->MKRWT_IS_AIRBONE,
                    'isTekananNegatifKamar' =>$row->MKRWT_IS_TEKANAN_NEGATIF,
                    'isVentilitatorKamar' =>$row->MKRWT_IS_ADA_VENTILATOR,
                    'fasilitasKamar' =>$row->MKRWT_FASILITAS_KAMAR,
                    'imgKamarGambar' =>$row->MKRWT_FILE_PHOTO,

                    'slctCaraBayar' => $kode_cara_bayar,
                    'slctJenisBayar' => $kode_jenis_bayar,
                    'slctPaketJaminan' => $kode_paket_jaminan,
                    'jnsKmrKesKamar' => $row->REF_JNS_KMR_KEMK_RJKK_KODE,
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('master/mst_kamar_rawat');
        }
    }
    
    public function loadDataRefCaraBayar() {
        $response = array(
            'valid' => false,
            'data' => array(),
            'msg' => ''
        );
        if (!empty($_POST['kode_parent'])) {
            $response['valid'] = true;
            $param = array(
                'kode_parent' => !empty($_POST['kode_parent']) ? ($_POST['kode_parent']) : NULL
            );
            $data_result = $this->mst_ruang_model->loadDataRefCaraBayar($param);
            if ($data_result) {
                $response['data'] = $data_result->result_array();
            } else {
                $response['msg'] = 'Data tidak ditemukan';
            }
        } else {
            $response['msg'] = 'Data tida valid, silahkan ulangi pencarian';
        }
        echo json_encode($response);
    }

    public function ajax_save_kamar()
	{
         $this->_validate_kamar();
        if (!empty($_POST['isAktifKamar'])) {
            $kode_status_aktif = '1';
        }else{
            $kode_status_aktif = '0';
        }
        if (!empty($_POST['slctPaketJaminan'])) {
            $kode_cara_bayar = $_POST['slctPaketJaminan'];
        } else if (!empty($_POST['slctJenisBayar'])) {
            $kode_cara_bayar = $_POST['slctJenisBayar'];
        } else if (!empty($_POST['slctCaraBayar'])) {
            $kode_cara_bayar = $_POST['slctCaraBayar'];
        }
        //multi select
        if (!empty($_POST['inputREFKelasLain'])) {
            $strinputREFKelasLain = implode('|', $_POST['inputREFKelasLain']);
        }
        if (!empty($_POST['inputMultiSMFKamar'])) {
            $strinputMultiSMFKamar = implode('|', $_POST['inputMultiSMFKamar']);
        }

        //images upload kamar
        $new_name=''; 
        $strNameUP='';

    //    if($_POST['kamarGambar']!=null ||$_POST['kamarGambar']!=''){
           
    //         //config upload foto kamar
    //         $urlup='assets/img/fotokamar';
    //         if($_POST['namaKamar']!=null ||$_POST['namaKamar']!='' ){
    //             $strNameUP = str_replace(" ", "_", $_POST['namaKamar']);
    //             $strNameUP = strtolower($strNameUP);
    //         } else{
    //             $strNameUP = str_replace(" ", "_", $_POST['kodeKamar']);
    //             $strNameUP = strtolower($strNameUP);
    //         }

    //         $config = array(
    //             'upload_path' => "./".$urlup,
    //             'allowed_types' => "gif|jpg|png|jpeg|JPEG|JPG|PNG|GIF",
    //             'overwrite' => TRUE,
    //             'max_size' => "99999999999",
    //             'max_height' => "800",
    //             'max_width' => "1500",
    //             'file_name' => $strNameUP
    //         );

    //         /*  Load the upload library  */   
    //         $this->load->library('upload', $config); 
    //         $this->upload->initialize($config);
    //         if (!$this->upload->do_upload('kamarGambar')){
    //             var_dump("error");
    //             var_dump($this->upload->display_errors('', ''));
                
    //         }else{
    //             $upload_data = $this->upload->data();
    //             $file_name = $upload_data['file_name'];
    //             $file_ext = $upload_data['file_ext'];
    //             $new_name=$urlup.'/'.$strNameUP.''.$file_ext;
    //         }
    //    }else{
    //         $new_name=$_POST['kamarGambarHidden'];
    //    }
        // $settingServer 	= $this->mst_ruang_model->getSettingFileSharingServer('upload_file_master_ruang');
        // echo $this->db->last_query();
        // var_dump($settingServer);
        // exit();
        $postdata = $this->input->post();
        $file_element_name = 'kamarGambar';
        //upload foto arif ruangan_rs
        // var_dump($_FILES['kamarGambar']['name']);
        // exit();

        if( !empty($_FILES['kamarGambar']['name']) )
        {
            $strNameUP = str_replace(" ", "_", $_POST['namaKamar']);
            $strNameUP = str_replace(".", "_", $_POST['namaKamar']);
            $strNameUP = strtolower($strNameUP);
        
            $strKodeUP = str_replace(" ", "_", $_POST['kodeKamar']);
            $strKodeUP = strtolower($strKodeUP);
            $strNm= $strKodeUP.'_'.$strNameUP;

           
            $extension 						= pathinfo($_FILES['kamarGambar']['name'], PATHINFO_EXTENSION);
            // $uploadPath 					= FCPATH .'uploads/master_ruang';
            $uploadPath 					=  "./uploads/";
            $config['upload_path']          = $uploadPath;
            $config['allowed_types']        = "gif|jpg|png|jpeg|JPEG|JPG|PNG|GIF";
            $config['overwrite']             = TRUE;
            $config['max_size']             = 4000;
            $config['file_name']			=  $strNm.".".$extension;

            $this->load->library('upload', $config);

            $this->upload->initialize($config);
            
            if( $this->upload->do_upload('kamarGambar') ){
                // echo"data";
                $resultUpload 	= $this->upload->data();
                $settingServer 	= $this->mst_ruang_model->getSettingFileSharingServer('upload_file_master_ruang');
                $dataUpload 	= $_FILES['kamarGambar'];
                $directory 		= $settingServer->FOLDER . "/";
                $filename 		= $resultUpload['file_name'];
                $pathfilename 	= $resultUpload['full_path'];
                $sendfile 		= sendToFTP($settingServer->IP, $settingServer->USERNAME, $settingServer->PASSWORD, $settingServer->PORT, $directory, $filename, $pathfilename, TRUE, TRUE, FALSE);
                // var_dump($dataUpload);
                // var_dump($settingServer);
                // var_dump($sendfile);
                // var_dump($resultUpload['file_name']);
                // exit();
                if( $sendfile['status'] === TRUE)
                {
                    $returnDataImg =$sendfile['status'];
                    $new_name =$resultUpload['file_name'];
                }else{
                    $new_name = $_POST['kamarGambarHidden'];
                }
            }else{
                $msg = $this->upload->display_errors();
                $new_name = $_POST['kamarGambarHidden'];
                var_dump('error do upload');
                var_dump( $msg );
            }				
        }else{
            $new_name = $_POST['kamarGambarHidden'];
        }
        // $response = $this->mst_ruang_model->saveDataRuangRs( $postdata );

		$data = array(
                // 'MKRWT_KODE'=>$_POST['kodeKamar'],
                'MKRWT_NAMA' => $_POST['namaKamar'],
                'MKRWT_ISAKTIF' => $_POST['isAktifKamarValue'],
                'REF_KELAS_RLKS_KODE' => $_POST['refkelas'],
                'MST_RUANG_MSR_KODE' => $_POST['refruang'],
                'REF_STATUS_INAKTIF_RSIN_KODE' => $_POST['statusinaktifKamar'],
                'MKRWT_GENDER' => $_POST['genderKamar'],
                'MKRWT_JML_BED' => $_POST['inputJmlBedKamar'],
                'MKRWT_USERUPDATE' => $this->session->userdata('userid'),
                'REF_CR_BYR_RCB_KODE_KLS_LAIN' => $kode_cara_bayar,
                'REF_KELAS_RLKS_KODE_LAIN'=> $strinputREFKelasLain,
                'MKRWT_USIA'=>  $_POST['inputUsiaKamar'],
                'MKRWT_KET_KAMAR'=>  $_POST['keteranganKamar'],
                'MST_SMF_MSMF_KODE'=>  $strinputMultiSMFKamar,
                'REF_FUNGSI_RUANG_RFR_KODE'=>  $_POST['fungsiRuangkamar'],
                'MKRWT_IS_INFEKSIUS'=>  !empty($_POST['isInfeksiusKamar']) ? $_POST['isInfeksiusKamar'] : '0',
                'MKRWT_IS_AIRBONE'=>  $_POST['isAirboneKamar'],
                'MKRWT_IS_TEKANAN_NEGATIF'=>  $_POST['isTekananNegatifKamar'],
                'MKRWT_IS_ADA_VENTILATOR'=>  $_POST['isVentilitatorKamar'],
                'MKRWT_FASILITAS_KAMAR'=> $_POST['fasilitasKamar'],
                'MKRWT_FILE_PHOTO'=> $new_name,
                // 'MKRWT_FILE_PHOTO'=> $_POST['kamarGambarHidden'],
                'REF_JNS_KMR_KEMK_RJKK_KODE'=> $_POST['jnsKmrKesKamar'],
            );
            if($_POST['aksiKamar']=='create'){
                $dataInsKode =array(
                    'MKRWT_KODE'=>$_POST['kodeKamar']
                );
                $dataIns = array_merge($dataInsKode, $data);
                $returnData = $this->mst_ruang_model->save_kamar($dataIns);
            }else{
                $id = $_POST['kodeKamar'];
                $returnData=$this->mst_ruang_model->update_kamar($id, $data);
            }
		    // $insert = $this->mst_ruang_model->save_kamar($data);
            echo json_encode(array("status" =>  TRUE, "status_creat"=>$returnData, "status_images"=>$returnDataImg));
    }

    private function _validate_kamar()
	{
		$data = array();
		$data['error_string'] = array();
		$data['inputerror'] = array();
		$data['status'] = TRUE;

		if($this->input->post('kodeKamar') == '')
		{
			$data['inputerror'][] = 'kodeKamar';
			$data['error_string'][] = 'Kode kamar required';
			$data['status'] = FALSE;
		}

		if($this->input->post('namaKamar') == '')
		{
			$data['inputerror'][] = 'namaKamar';
			$data['error_string'][] = 'Nama Kamar required';
			$data['status'] = FALSE;
		}

		if($data['status'] === FALSE)
		{
			echo json_encode($data);
			exit();
		}
    }
    
    public function show_file( $filename  )
	{
		$arrExt = explode(".", $filename);
		$extension = end($arrExt);
		if ($extension == 'png') {
			getContentFileServer("upload_file_master_ruang", $filename, 'Content-Type: image/png');
			
		} else {
			getContentFileServer("upload_file_master_ruang", $filename, 'Content-Type: image/jpg');	
		}
	}

    
// =============================================================
// controller from bed rawat
///data tabel bed rawat
    
    public function ajax_list_bed()
	{   
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            // $this->mst_ruang_model->get_dataid_kamar($id);
            $list = $this->mst_ruang_model->get_datatables_bed($id);
            $data = array();
            $no = $_POST['start'];
            foreach ($list as $person) {
                if ($person->MBRWT_ISAKTIF == 0) {
                    $isaktif = '<span class="label label-important">Nonaktif</span>';
                } else {
                    $isaktif = '<span class="label label-success">Aktif</span>';
                }
                // status gener
                if ($person->MKRWT_GENDER == 1) {
                    $gender = 'Ya';
                } else {
                    $gender = 'Tidak';
                }

                $actionButton = '
                <div class="btn-group">
                    <button class="btn btn-warning" type="button" id="btn-ubah-bed" onclick="editBtnBed('."'".$person->MBRWT_KODE."'".')" ><i class="icon-edit"></i> Ubah</button>
                    <button class="btn btn-danger" type="button" id="btn-hapus-bed" onclick="hapusBtnBed('."'".$person->MBRWT_KODE."'".')" ><i class="icon-trash"></i> Hapus</button>
                </div>';  


                $no++;
                $row = array();
                $row[] = $person->MBRWT_KODE;
                $row[] = $person->MBRWT_NO;
                $row[] = $isaktif;
                $row[] = $person->MKRWT_NAMA;
                $row[] = $person->RKLS_NAMA;
                $row[] = $person->MSR_NAMA;
                $row[] = $person->RSIN_NAMA;
                $row[] = $actionButton;

                $data[] = $row;
            }

            $output = array(
                            "draw" => $_POST['draw'],
                            "recordsTotal" => $this->mst_ruang_model->count_all_bed(),
                            "recordsFiltered" => $this->mst_ruang_model->count_filtered_bed(),
                            "data" => $data,
                    );
            //output to json format
            echo json_encode($output);
        } else {
            redirect('master/mst_ruang');
        }
    }

    public function getShowDropdownKamarRawatBedJS(){
        $list_refruang = $this->mst_ruang_model->getAllKamarRawat()->result();
        echo json_encode($list_refruang);
    }

    public function del_bed() {
        $status;
        if (!empty($_POST['id'])) {
            $issukses = '0';
            $id = $_POST['id'];
            $del = $this->mst_ruang_model->delete_bed($id);
            echo json_encode(array("status" => 'TRUE'));

            $this->log_activity('hapus bed rawat', $_POST, $this->session->userdata('username'), 
                'master bed rawat', 'master', $_SERVER['REMOTE_ADDR'], $issukses);
            
        }
    }

    function get_form_values_bed() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $bedrawat = $this->mst_ruang_model->get_bedrawat_by_id($id);
            foreach ($bedrawat->result() as $row) {
                $re_data = array(
                    'kodeBed' => $row->MBRWT_KODE,
                    'noBed' => $row->MBRWT_NO,
                    'isAktifBed' => $row->MBRWT_ISAKTIF,
                    'kamarrawatBed' => $row->MST_KAMAR_RAWAT_MKRWT_KODE,
                    'statusinaktifBed' => $row->REF_STATUS_INAKTIF_RSIN_KODE,
                    'jnsKmrKesBed' => $row->REF_JNS_KMR_KEMK_RJKK_KODE,
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('master/mst_kamar_rawat');
        }
    }

    public function ajax_save_bed(){
        $this->_validate_bed();
        if(!empty($_POST['kodeBed'])){
            $x=$_POST['aksiBed'];
		    $data = array(
                // 'firstName' => $this->input->post('firstName'),
                // 'MBRWT_KODE'=>$_POST['kodeBed'],
                'MBRWT_NO'=>  $_POST['noBed'],
                'MBRWT_ISAKTIF'=>  $_POST['isAktifBedValue'],
                'MBRWT_USERUPDATE' => $this->session->userdata('userid'),
                'MST_KAMAR_RAWAT_MKRWT_KODE'=>  $_POST['kamarrawatBed'],
                'REF_STATUS_INAKTIF_RSIN_KODE'=>  $_POST['statusinaktifBed'],
                'REF_JNS_KMR_KEMK_RJKK_KODE'=>  $_POST['jnsKmrKesBed'],
            );
            $returnData;
            if($_POST['aksiBed']=='create'){
                $dataInsKode =array(
                    'MBRWT_KODE'=>$_POST['kodeBed']
                );
                $dataIns = array_merge($dataInsKode, $data);
                $returnData = $this->mst_ruang_model->save_bed($dataIns);
            }else{
                $id = $_POST['kodeBed'];
                $returnData=$this->mst_ruang_model->update_bed($id, $data);
            }
		    echo json_encode(array("status" =>  TRUE, "status_creat"=>$returnData));
        }
        
    }

    private function _validate_bed()
	{
		$data = array();
		$data['error_string'] = array();
		$data['inputerror'] = array();
		$data['status'] = TRUE;

		if($this->input->post('kodeBed') == '')
		{
			$data['inputerror'][] = 'kodeBed';
			$data['error_string'][] = 'Kode bed required';
			$data['status'] = FALSE;
		}

		if($this->input->post('noBed') == '')
		{
			$data['inputerror'][] = 'noBed';
			$data['error_string'][] = 'No Bed required';
			$data['status'] = FALSE;
		}

		if($data['status'] === FALSE)
		{
			echo json_encode($data);
			exit();
		}
	}



}

/*
     * file: mst_ruang.php
     * location: application/controllers/master/
     */
