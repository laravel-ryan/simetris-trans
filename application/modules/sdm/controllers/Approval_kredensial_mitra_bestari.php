<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Approval_kredensial_mitra_bestari extends MY_Controller {
    private $userSupervisor;

	public function __construct() {
		parent::__construct();
		$this->load->helper(array('sdm_helper'));
        $this->load->model(array('sdm/approval_kredensial_model'));
		$this->menu['top_menu'] = TRUE;

        $this->userSupervisorCuti = explode("|", USER_SUPERVISOR_CUTI);
        $this->setting_upload_file = 'upload_file_ekredensial';
	}

	public function index() {
        // echo "<pre>"; print_r($this->session->all_userdata()); echo "</pre>";die();
        $data['dtitle'] = ' Approval Kredensial Mitra Bestari';
        $data['username'] = $this->session->userdata('username');
        $data['loginAsSdmAdmin'] = $this->session->userdata('usergroupid') == GROUP_ADMIN_SDM ? '1' : '0';
        $data['loginAsSuperAdmin'] = $this->session->userdata('isadmin') ? '1' : '0';
        $data['loginAsSuperpage'] = 'mitra';
        $this->render('sdm/view_approval_kredensial_mitra_bestari', $data, $this->menu, FALSE);
    }

    public function loadData() {
		$post = $this->input->post();
		$response = array(
			'status' => FALSE,
			'msg' => "Parameter yang dikirim tidak valid.",
			'data' => array()
		);

		if (!empty($post)) {
            $post['userid'] = $this->session->userdata('userid');
            $post['isadmin'] = $this->session->userdata('isadmin') ? '1' : '0';
			$data = $this->approval_kredensial_model->m_loadData_sdm($post);
			if ($data->num_rows() > 0) {
				$response['status'] = TRUE;
				$response['msg'] = "";
				$response['data'] = $data->result_array();
			} else {
				$response['msg'] = "Tidak ada data untuk ditampilkan.";
			}
		}
		echo json_encode($response);
    }

    public function loadDetail() {
		$post = $this->input->post();
		$response = array(
			'status' => FALSE,
			'msg' => "Parameter yang dikirim tidak valid.",
			'data' => array()
		);

		if (!empty($post)) {
			$data = $this->approval_kredensial_model->m_loadDetail_profil_sdm($post);
			if ($data->num_rows() > 0) {
				$response['status'] = TRUE;
				$response['msg'] = "";
				$response['data'] = $data->row_array();
			} else {
				$response['msg'] = "Tidak ada data untuk ditampilkan.";
			}
		}
		echo json_encode($response);
    }

    public function loadKompetensi() {
		$post = $this->input->post();
		$response = array(
			'status' => FALSE,
			'msg' => "Parameter yang dikirim tidak valid.",
			'data' => array()
		);
		if (!empty($post)) {
            $post['userid'] = $this->session->userdata('userid');
			$d_kompetensi = $this->approval_kredensial_model->m_loadKompetensi_mitra_bestari($post);
			if ($d_kompetensi->num_rows() > 0) {
                $data = array();
                foreach ($d_kompetensi->result_array() as $row) {                    
                    $d_app_anggota = $this->approval_kredensial_model->m_load_approval_anggota_tim_kredensial(array('kodeKompetensi' => $row['ID_DETAL']));
                    if ($d_app_anggota) {
                        foreach ($d_app_anggota->result() as $agt) {
                            $row['appAnggota'][$agt->KODE_ANGGOTA_TIM] = $agt;
                        }                        
                    } else {
                        $row['appAnggota'] = '';
                    }
                    array_push($data, $row);
                }
				$response['status'] = TRUE;
				$response['msg'] = "";
				$response['data'] = $data;
			} else {
				$response['msg'] = "Tidak ada data untuk ditampilkan.";
			}
		}
		echo json_encode($response);
    }

    public function loadAnggotaTimKredensial() {
        $post = $this->input->post();
        $response = array(
            'valid' => FALSE,
            'status' => FALSE,
            'msg' => "Parameter yang dikirim tidak valid.",
            'data' => array()
        );
        if (!empty($post)) {
            $d_anggota = $this->approval_kredensial_model->m_load_anggota_tim_kredensial($post);
            if ($d_anggota) {
                foreach ($d_anggota->result() as $row) {
                    $response['data'][$row->KODE_ANGGOTA_TIM] = $row;
                }
                $response['status'] = TRUE;
                $response['msg'] = "";
            } else {
                $response['valid'] = TRUE;
                $response['msg'] = "Tidak ada data untuk ditampilkan.";
            }
        }
        echo json_encode($response);
    }

    public function simpan_kompetensi() {
		$post = $this->input->post();
		$response = array(
			'status' => FALSE,
			'msg' => "Parameter yang dikirim tidak valid.",
			'data' => array(),
		);
		// echo "<pre>"; print_r($this->session->all_userdata()); echo "</pre>";
        // print_r($post);die();
        $d_input = $this->approval_kredensial_model->m_cdata_input($this->session->userdata('userid'));
        if(empty($d_input['MPG_KODE'])){
            echo json_encode($response);
            die();
        }

        $data = array();
        $data_where = array(
            'TPE_ID'=>$post['id_detail'],
            'TRANS_PAGE'=>$post['id_page'],
        );
        foreach($post['inp_id'] as $key => $inp_id){ 
            if($post['id_page']=='mitra'){
                $data[] = array(
                    'TAK_ID'=>$inp_id,
                    'TAK_KETERANGAN_APPROVAL'=>!empty($post['inp_kompetensi_status'.$inp_id]) ? $post['inp_kompetensi_ket'][$key]:NULL,
                    'TAK_APPROVAL_MITRA'=>!empty($post['inp_kompetensi_status'.$inp_id]) ? $post['inp_kompetensi_status'.$inp_id]:0,
                    // 'TAK_TANGGAL_APPROVAL_SDM'=>'',
                    'MST_PEGAWAI_MPG_KODE_MITRA'=>!empty($post['inp_kompetensi_status'.$inp_id]) ? $d_input['MPG_KODE']:NULL,
                );
            }else if($post['id_page']=='tim'){
                $data[] = array(
                    'TAK_ID'=>$inp_id,
                    'TAK_KETERANGAN_APPROVAL'=>!empty($post['inp_kompetensi_status'.$inp_id]) ? $post['inp_kompetensi_ket'][$key]:NULL,
                    'TAK_STATUS_APPROVAL_TIM'=>!empty($post['inp_kompetensi_status'.$inp_id]) ? $post['inp_kompetensi_status'.$inp_id]:0,
                    'TAK_JENIS_KEWENANGAN'=>!empty($post['inp_kompetensi_status'.$inp_id]) ? (!empty($post['inp_kompetensi_jenis'][$key]) ? $post['inp_kompetensi_jenis'][$key]:NULL):NULL,
                    // 'TAK_TANGGAL_APPROVAL_TIM'=>'',
                    'MST_PEGAWAI_MPG_KODE_TIM'=>!empty($post['inp_kompetensi_status'.$inp_id]) ? $d_input['MPG_KODE']:NULL,
                );
            }else if($post['id_page']=='koleg'){
                $data[] = array(
                    'TAK_ID'=>$inp_id,
                    'TAK_KETERANGAN_APPROVAL'=>$post['inp_kompetensi_ket'][$key],
                    'TAK_APPROVAL_KOLEGIUM'=>!empty($post['inp_kompetensi_status'.$inp_id]) ? $post['inp_kompetensi_status'.$inp_id]:0,
                    // 'TAK_TANGGAL_APPROVAL_KOLEG'=>'',
                    'MST_PEGAWAI_MPG_KODE_KOLEG'=>$d_input['MPG_KODE'],
                );
            }
        }
        if(count($data)>0){
            $res = $this->approval_kredensial_model->m_save_kompetensi($data, $data_where);
            if( $res ){
                $response['status'] = TRUE;
				$response['msg'] = "Data berhasil di simpan";
            }
        }
		echo json_encode($response);
    }

    public function simpan_approve_kompetensi() {       
        $response = array(
            'status' => FALSE,
            'msg' => "Parameter yang dikirim tidak valid.",
            'data' => array(),
        );

        $post = $this->input->post();
        $db_input = $this->approval_kredensial_model->m_cdata_input($this->session->userdata('userid'));

        if (empty($post['id_page']) || empty($post['id_detail']) || empty($post['kodeKompetensi']) || empty($db_input['MPG_KODE'])) {
            $response['msg'] = "Parameter yang dikirim tidak valid. Silakan refresh halaman.";
        } else {
            if ($post['id_page'] == 'mitra' && $post['tipe_mitra'] !== 'mitra_1' && $post['tipe_mitra'] !== 'mitra_2') {
                $response['msg'] = "Approval hanya dapat dilakukan oleh Mitra Bestari yang telah diinputkan saat pengajuan.";
            } else {
                $valid = TRUE;
                $data = array();
                $data_where = array(
                    'TPE_ID'=>$post['id_detail'],
                    'TRANS_PAGE'=>$post['id_page'],
                    'TIPE_MITRA'=>$post['tipe_mitra'],
                );

                if($post['id_page'] =='tim'){
                    $data[] = array(
                        'TAK_ID'=>$post['kodeKompetensi'],
                        'TAK_KETERANGAN_APPROVAL'=>!empty($post['status']) ? (!empty($post['keterangan']) ? $post['keterangan']:NULL):NULL,
                        'TAK_STATUS_APPROVAL_TIM'=>!empty($post['status']) ? $post['status']:0,
                        'MST_PEGAWAI_MPG_KODE_TIM'=>!empty($post['status']) ? $db_input['MPG_KODE']:NULL,
                        'TAK_JENIS_APPROVAL_TIM'=>!empty($post['status']) ? (!empty($post['jenisKewenangan']) ? $post['jenisKewenangan']:NULL):NULL,
                    );
                } else if($post['id_page'] =='anggota'){
                    $data[] = array(
                        'TAK_ID'=>$post['kodeKompetensi'],
                        'dataApproval'=>$post
                    );
                } else if($post['id_page'] =='mitra'){
                    $data_where['TIPE_MITRA'] = $post['tipe_mitra'];
                    if ($post['tipe_mitra'] == 'mitra_1' && $db_input['MPG_KODE'] == $post['kode_pegawai_mitra_1']) {
                        $data[] = array(
                            'TAK_ID'=>$post['kodeKompetensi'],
                            'TAK_CATATAN_MITRA_BESTARI'=>!empty($post['status']) ? (!empty($post['keterangan']) ? $post['keterangan']:NULL):NULL,
                            'TAK_APPROVAL_MITRA'=>!empty($post['status']) ? $post['status']:0,
                            'MST_PEGAWAI_MPG_KODE_MITRA'=>!empty($post['status']) ? $db_input['MPG_KODE']:NULL,
                            'TAK_JENIS_KEWENANGAN_MITRA'=>!empty($post['status']) ? (!empty($post['jenisKewenangan']) ? $post['jenisKewenangan']:NULL):NULL
                        );
                    } else if ($post['tipe_mitra'] == 'mitra_2' && $db_input['MPG_KODE'] == $post['kode_pegawai_mitra_2']) {
                        $data[] = array(
                            'TAK_ID'=>$post['kodeKompetensi'],
                            'TAK_CATATAN_MITRA_BESTARI_2'=>!empty($post['status']) ? (!empty($post['keterangan']) ? $post['keterangan']:NULL):NULL,
                            'TAK_APPROVAL_MITRA_2'=>!empty($post['status']) ? $post['status']:0,
                            'MST_PEGAWAI_MPG_KODE_MITRA_2'=>!empty($post['status']) ? $db_input['MPG_KODE']:NULL,
                            'TAK_JENIS_KEWENANGAN_MITRA_2'=>!empty($post['status']) ? (!empty($post['jenisKewenangan']) ? $post['jenisKewenangan']:NULL):NULL
                        );
                    } else {
                        $valid = FALSE;
                        $kode_pegawai = '';
                        if ($post['tipe_mitra'] == 'mitra_1') {
                            $kode_pegawai = $post['kode_pegawai_mitra_1'];
                        } else {
                            $kode_pegawai = $post['kode_pegawai_mitra_2'];
                        }
                        $nama_pegawai = $this->approval_kredensial_model->m_cdata_approve($kode_pegawai);
                        $response['msg'] .= "Approval Mitra Bestari pertama hanya dapat dilakukan oleh " . $nama_pegawai['MPG_NAMA'] . '.';
                    }
                    
                } else {
                    $valid = FALSE;
                    $response['msg'] = "Kesalahan dalam mendapatkan tipe approval. Silakan refresh halaman.";
                }

                if ($valid) {
                    $res = $this->approval_kredensial_model->m_save_kompetensi($data, $data_where);
                    if ($res['status'] === TRUE) {
                        $response['status'] = TRUE;
                        $response['msg'] = "Data berhasil di simpan";
                    } else {
                        $response['msg'] = $res['msg'];
                    }
                }                
            }            
        }
        echo json_encode($response);
    }

    public function simpan_kridensial_file() {
		$post = $this->input->post();
		$response = array(
			'status' => FALSE,
			'msg' => "Parameter yang dikirim tidak valid.",
			'data' => array(),
		);
        $data = array();
        $data_where = array(
            'TPE_ID'=>$post['id_detail'],
            'TRANS_PAGE'=>$post['id_page'],
        );
        foreach($post['inp_id'] as $key => $inp_id){ 
            if($post['id_page']=='sdm'){
                $data[] = array(
                    'TFPE_ID'=>$inp_id,
                    'TFPE_KET_VERIF'=>$post['inp_keterangan'.$inp_id],
                    'TFPE_STATUS_VERIF_FILE'=>!empty($post['inp_kompetensi_status'.$inp_id]) ? $post['inp_kompetensi_status'.$inp_id]:0,
                    'TFPE_USER_VERIF'=>$this->session->userdata('userid'),
                );
            }
        }

        $data_verif = array(
            'TPE_STATUS_VERIF_BERKAS'=>!empty($post['inp_file_berkas_status']) ? $post['inp_file_berkas_status']:0,
            'TPE_KET_STATUS_VERIF_BERKAS'=>!empty($post['inp_file_berkas_keterangan']) ? $post['inp_file_berkas_keterangan']:'',
        );
        if(count($data)>0){
            $res = $this->approval_kredensial_model->m_save_kridensial_file($data, $data_where);
            $res_verif = $this->approval_kredensial_model->m_save_kridensial_file_verif_sdm($data_verif, $post['id_detail']);
            if( $res ){
                $response['status'] = TRUE;
				$response['msg'] = "Data berhasil di simpan";
            }
        }
		echo json_encode($response);
    }

    public function simpan_kridensial_file_batal() {
		$post = $this->input->post();
		$response = array(
			'status' => FALSE,
			'msg' => "Parameter yang dikirim tidak valid.",
			'data' => array(),
		);
        $data = array();
        $data_where = array(
            'TPE_ID'=>$post['id_detail'],
            'TRANS_PAGE'=>$post['id_page'],
        );
        if($post['id_page']=='sdm'){
            $data[] = array(
                'TFPE_ID'=>!empty($post['id']) ? $post['id']:0,
                'TFPE_STATUS_VERIF_FILE'=>!empty($post['status_batal']) ? $post['status_batal']:0,
                'TFPE_USER_VERIF'=>$this->session->userdata('userid'),
            );
        }
        if(count($data)>0){
            $res = $this->approval_kredensial_model->m_save_kridensial_file($data, $data_where);
            if( $res ){
                $response['status'] = TRUE;
				$response['msg'] = "Data berhasil di simpan";
            }
        }
		echo json_encode($response);
    }

    public function simpan_kridensial_status() {
		$post = $this->input->post();
		$response = array(
			'status' => FALSE,
			'msg' => "Parameter yang dikirim tidak valid.",
			'data' => array(),
		);
        $data = array();

        $id_num = preg_replace("/[^0-9]/", "", $post['id']);
        if(empty( $id_num )){
            echo json_encode($response);
            die();
        }
        $d_input = $this->approval_kredensial_model->m_cdata_input($this->session->userdata('userid'));
        if(empty($d_input['MPG_KODE'])){
            echo json_encode($response);
            die();
        }
        $data['TPE_ID'] = $id_num;
        $data['MPG_KODE'] = $d_input['MPG_KODE'];
        $data['approve'] = 0;
        $data['id_elpage'] = $post['id_elpage'];
        if (isset($post['status_batal'])) {
            $data['approve'] = $post['status_batal'];
        }else{
            $data['approve'] = $post['status'];
        }
        $res = $this->approval_kredensial_model->m_save_kridensial_approve($data);
        if( $res ){
            $response['status'] = TRUE;
            $response['msg'] = "Data berhasil di simpan";
        }
		echo json_encode($response);
    }

    public function loadKompetensi_file() {
		$post = $this->input->post();
		$response = array(
			'status' => FALSE,
			'msg' => "Parameter yang dikirim tidak valid.",
			'data' => array(),
		);

		if (!empty($post["id_detail"])) {
			$d_kompetensi = $this->approval_kredensial_model->m_detail_kridensial_file(array('id_pengajuan' => $post["id_detail"]));
			if ($d_kompetensi->num_rows() > 0) {
                $d_res = $d_kompetensi->result_array();
                foreach ($d_res as $key_file => $val_file) {
                    $c_num = $this->cek_namafunction_reversed($val_file['EL_NAMA_DOKUMEN']);
                    $d_res[$key_file]['JUDUL'] = $c_num['JUDUL'];
                    $d_res[$key_file]['NUM'] = $c_num['NUM'];
                }
				$response['status'] = TRUE;
				$response['msg'] = "";
				$response['data'] = $d_res;
			} else {
				$response['msg'] = "Tidak ada data untuk ditampilkan.";
			}
		}
		echo json_encode($response);
    }

    function cek_namafunction_reversed($file_name = ''){
		$fval = array(
            'JUDUL'=>'',
            'NUM'=>''
        );
		if($file_name == 'file_permohonan_direktur'){
			$fval['JUDUL'] = 'Surat permohonan kredinsial kepada Direktur, sesuai form 1';
			$fval['NUM'] = 1;
		}else if($file_name == 'file_seterfikat_kompetensi'){
			$fval['JUDUL'] = 'Sterfikat Kompetensi';
            $fval['NUM'] = 2;
		}else if($file_name == 'file_seterfikat_pelatihan'){
			$fval['JUDUL'] = 'Sterfikat workshop/Pelatihan 6 bulan terakhir';
            $fval['NUM'] = 3;
		}else if($file_name == 'file_sehat_fisikmental'){
			$fval['JUDUL'] = 'Surat Keterangan Sehat Fisik dan Mental';
            $fval['NUM'] = 4;
		}else if($file_name == 'file_rekomendasi_ksm_f64'){
			$fval['JUDUL'] = 'Surat Rekomendasi dari Ketua KSM, sesuai form 64';
            $fval['NUM'] = 5;
		}else if($file_name == 'file_sk_pengangkatan_jenisketenagakerjaan'){
			$fval['JUDUL'] = 'SK Pengangkatan pegawai sesuai jenis ketenagaan (CPNS/PNS/Dokter Mitra/BLU)';
            $fval['NUM'] = 6;
		}else if($file_name == 'file_cv_f02'){
			$fval['JUDUL'] = 'Daftar riwayat hidup (CV), sesuai form 02';
            $fval['NUM'] = 7;
		}else if($file_name == 'file_pernyataan_bersedia_f03'){
			$fval['JUDUL'] = 'Surat Pernyataan Bersedia (tanda tangan diatas materai RP 10.000). Sesuai form 03';
            $fval['NUM'] = 8;
		}else if($file_name == 'file_daftar_kewenangan_klinis_kolegoum'){
			$fval['JUDUL'] = 'Daftar Rincian kewenangan klinis sesuai Kolegium';
            $fval['NUM'] = 9;
		}else if($file_name == 'file_daftar_kewenangan_klinis_biling_ksm_kompetensi'){
			$fval['JUDUL'] = 'Daftar tindakan kewenangan klinis staff medis, sesuai yang ada dalam daftar tindakan biling klik<br> sesuai KSM dan kompetensi nya, pada menu yang tersedia di E-Kredensial.';
            $fval['NUM'] = 10;
		// START -->serch
		}else if($file_name == 'search_ijasah_dokter_umum'){
			$fval['JUDUL'] = 'Ijasah Dokter Umum';
            $fval['NUM'] = 1;
		}else if($file_name == 'search_str_berlaku'){
			$fval['JUDUL'] = 'STR yang masih berlaku atau STR terbaru';
            $fval['NUM'] = 1;
		}else if($file_name == 'search_sip_berlaku'){
			$fval['JUDUL'] = 'SIP ( Surat Ijin Praktik ) yang masih berlaku atau terbaru';
            $fval['NUM'] = 1;
		// END -->serch
		}

		return $fval;
	}

    // ==================================================================
    // START GLOBAL - KRIDENSIAL
    // ==================================================================
    public function template_pengajuan() {
        $this->load->helper(array('input_dashboard_helper', 'all_registrasi_helper'));
        $grup_list = $this->session->userdata('usergrouplist');
        $html = '<H1>Data tidak sesuai</H1>';

        $data['detail_akses'] = '';
        $post = $this->input->post();
        if(!empty($post['id'])){
            $data['d'] = $this->approval_kredensial_model->m_detail_kridensial($post['id']);
            if(!empty( $data['d'])){
                $this->load->view('sdm/view_approval_kredensial_mitra_bestari_file.php', $data);
            }
        }
    }

    public function template_kompetensi() {
        $this->load->helper(array('input_dashboard_helper', 'all_registrasi_helper'));
        $grup_list = $this->session->userdata('usergrouplist');
        $data['detail_akses'] = '';
        $this->load->view('sdm/view_approval_kredensial_mitra_bestari_kompetensi.php', $data);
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

    public function getFileType($namaFile) {
		$fileType = strtolower(substr(strrchr($namaFile, "."), 1));
		return $fileType;
	}

    public function previewFileKridensial() {
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter yang dikirim tidak valid.',
			'mediaType' => '',
			'src' => '',
		);
		$post = $this->input->get();
		if (!empty($post['TFPE_ID'])) {
			$data = $this->approval_kredensial_model->getFileKridensialName($post);
			if ($data) {
				$row = $data;
				$namaFile = $row['NAMA_FILE'];
				if ($namaFile) {
                    // var_dump($namaFile);die();
					$mediaType = $this->getMediaType($namaFile);
					$response['mediaType'] = $mediaType;
					$content = @getContentFileServer('upload_file_ekredensial', $namaFile, 'Content-Type: '. $mediaType);
					
					$response['status'] = TRUE;
					$response['msg'] = '';
					if(!$content) {
						$response['msg'] = 'File tidak ditemukan.';
						echo $response['msg'];
					}
				} else {
					$response['msg'] = 'Belum ada file yang di<i>upload.<i>';
					echo $response['msg'];
				}
			} else {
				$response['msg'] = 'Data transaksi tidak ditemukan berdasarkan parameter yang dikirimkan.';
				echo $response['msg'];
			}
		}
	}



}

/*
 * End of file Approval_kredensial_sdm.php
 * Location: /application/modules/sdm/controllers
 */