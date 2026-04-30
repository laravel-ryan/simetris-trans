<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Approval_kredensial_sdm extends MY_Controller {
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
        $data['dtitle'] = ' Approval Kredensial SDM';
        $data['username'] = $this->session->userdata('username');
        $data['loginAsSdmAdmin'] = $this->session->userdata('usergroupid') == GROUP_ADMIN_SDM ? '1' : '0';
        $data['loginAsSuperAdmin'] = $this->session->userdata('isadmin') ? '1' : '0';
        $data['loginAsSuperpage'] = 'sdm';
        $this->render('sdm/view_approval_kredensial_sdm', $data, $this->menu, FALSE);
    }

    public function loadData() {
		$post = $this->input->post();
		$response = array(
			'status' => FALSE,
			'msg' => "Parameter yang dikirim tidak valid.",
			'data' => array()
		);

		if (!empty($post)) {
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
			'data' => array(),
		);
		if (!empty($post)) {
			$d_kompetensi = $this->approval_kredensial_model->m_loadKompetensi_mitra_bestari($post);
			if ($d_kompetensi->num_rows() > 0) {
				$response['status'] = TRUE;
				$response['msg'] = "";
				$response['data'] = $d_kompetensi->result_array();
			} else {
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
        print_r($post);die();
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
            if($post['id_page']=='sdm'){
                $data[] = array(
                    'TAK_ID'=>$inp_id,
                    'TAK_KETERANGAN_APPROVAL'=>$post['inp_kompetensi_ket'][$key],
                    'TAK_APPROVAL_SDM'=>!empty($post['inp_kompetensi_status'.$inp_id]) ? $post['inp_kompetensi_status'.$inp_id]:0,
                    // 'TAK_TANGGAL_APPROVAL_SDM'=>'',
                    'MST_PEGAWAI_MPG_KODE_SDM'=>$d_input['MPG_KODE'],
                );
            }else if($post['id_page']=='tim'){
                $data[] = array(
                    'TAK_ID'=>$inp_id,
                    'TAK_KETERANGAN_APPROVAL'=>$post['inp_kompetensi_ket'][$key],
                    'TAK_STATUS_APPROVAL_TIM'=>!empty($post['inp_kompetensi_status'.$inp_id]) ? $post['inp_kompetensi_status'.$inp_id]:0,
                    'TAK_JENIS_KEWENANGAN'=>!empty($post['inp_kompetensi_jenis'][$key]) ? $post['inp_kompetensi_jenis'][$key]:NULL,
                    // 'TAK_TANGGAL_APPROVAL_TIM'=>'',
                    'MST_PEGAWAI_MPG_KODE_TIM'=>$d_input['MPG_KODE'],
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

    public function simpan_kridensial_file() {		
		$response = array(
			'status' => FALSE,
			'msg' => "",
			'data' => array(),
		);

        $post = $this->input->post();
        if (empty($post['id_detail']) || $post['id_page'] != 'sdm') {
            $response['msg'] = "Parameter yang dikirim tidak valid.";
        } else if (empty($post['inp_file_berkas_status'])) {
            $response['msg'] = "Status Verif Berkas tidak boleh kosong.";
        } else if ($post['inp_file_berkas_status'] == '2' && empty($post['inp_file_berkas_keterangan'])) {
            $response['msg'] = "Keterangan tidak boleh kosong jika berkas belum lengkap/perlu diperbaiki.";
        } else {
            $data = array();

            $pengajuan = $this->approval_kredensial_model->m_loadData_sdm(array('id_pengajuan' => $post['id_detail']));
            if ($pengajuan->num_rows() < 1) {
                $response['msg'] = "Tidak ditemukan data pengajuan kredensial. Silakan refresh halaman.";
            } else {
                $berkas = $this->approval_kredensial_model->m_detail_kridensial_file(array('id_pengajuan' => $post["id_detail"]));
                if ($berkas->num_rows() < 1) {
                    $response['msg'] = "Tidak ditemukan berkas pengajuan kredensial. Silakan refresh halaman.";
                } else {
                    $allVerified = TRUE;
                    foreach ($berkas->result() as $row) {
                        if ($row->TFPE_STATUS_VERIF_FILE == '0') {
                            $allVerified = FALSE;
                        }
                    }

                    if ($allVerified == FALSE) {
                        $response['msg'] = "Silakan melengkapi approval untuk masing-masing berkas pengajuan kredensial.";
                    } else {
                        $res_verif = $this->approval_kredensial_model->m_save_kridensial_file_verif_sdm($post);
                        if( $res_verif ){
                            $response['status'] = TRUE;
                            $response['msg'] = "Data berhasil di simpan";
                        }
                    }
                    
                }
                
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
                'TFPE_STATUS_VERIF_FILE'=>isset($post['status_batal']) ? $post['status_batal']:0,
                'TFPE_KET_VERIF'=>!empty($post['keterangan']) ? $post['keterangan']:'',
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
		$response = array(
			'status' => FALSE,
			'msg' => "",
			'data' => array(),
		);

        $post = $this->input->post();
        $id_num = preg_replace("/[^0-9]/", "", $post['id']);
        $d_input = $this->approval_kredensial_model->m_cdata_input($this->session->userdata('userid'));

        if (empty( $id_num ) || empty($d_input['MPG_KODE'])) {
            $response['msg'] = "Parameter yang dikirim tidak valid.";
        } else {
            $data = array();
            $data['TPE_ID'] = $id_num;
            $data['MPG_KODE'] = $d_input['MPG_KODE'];
            $data['approve'] = 0;
            $data['id_elpage'] = $post['id_elpage'];
            $pengajuan = $this->approval_kredensial_model->m_loadData_sdm(array('id_pengajuan' => $data['TPE_ID']));

            // print_r($pengajuan->result());
            // die();
            if ($pengajuan->num_rows() > 0) {
                $pengajuan = $pengajuan->row();
                if ($data['id_elpage'] == 'sdm' && $pengajuan->STATUS_VERIF_BERKAS == '0') {
                    $response['msg'] = "Berkas pengajuan kredensial belum diverifikasi.<br><br>Verifikasi berkas tidak dapat dilakukan";
                } else if ($data['id_elpage'] == 'sdm' && $pengajuan->STATUS_VERIF_BERKAS != '1') {
                    $response['msg'] = "Berkas pengajuan kredensial belum lengkap.<br><br>Approval tidak dapat dilakukan";
                } else if ($data['id_elpage'] == 'sdm' && !empty($pengajuan->KODE_JADWAL_KREDENSIAL)) {
                    $response['msg'] = "Jadwal Kredensial telah dibuat. Approval tidak dapat diubah";
                } else if ($data['id_elpage'] == 'tim' && $pengajuan->ANGGOTA_BELUM_APPROVE > 0) {
                    $response['msg'] = "Approval Anggota Tim Adhoc Kredensial belum lengkap.<br><br>Approval tidak dapat dilakukan";
                } else {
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
                }
            } else {
                $response['msg'] = "Tidak ditemukan data pengajuan kredensial. Silakan refresh halaman.";
            }
            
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
                // foreach ($d_res as $key_file => $val_file) {
                //     $c_num = $this->cek_namafunction_reversed($val_file['EL_NAMA_DOKUMEN']);
                //     $d_res[$key_file]['JUDUL'] = $c_num['JUDUL'];
                //     $d_res[$key_file]['NUM'] = $c_num['NUM'];
                // }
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
                $this->load->view('sdm/view_approval_kredensial_sdm_file.php', $data);
            }
        }
    }

    public function template_kompetensi() {
        $this->load->helper(array('input_dashboard_helper', 'all_registrasi_helper'));
        $grup_list = $this->session->userdata('usergrouplist');
        $data['detail_akses'] = '';
        $this->load->view('sdm/view_approval_kredensial_sdm_kompetensi.php', $data);
    }

    public function template_daftar_hadir() {
        $this->load->helper(array('input_dashboard_helper', 'all_registrasi_helper'));
        $grup_list = $this->session->userdata('usergrouplist');
        $data['detail_akses'] = '';
        $this->load->view('sdm/view_approval_kredensial_tim_daftar_hadir.php', $data);
    }

    public function template_berkas_kredensial() {
        $this->load->helper(array('input_dashboard_helper', 'all_registrasi_helper'));
        $grup_list = $this->session->userdata('usergrouplist');
        $data['detail_akses'] = '';
        $this->load->view('sdm/view_approval_kredensial_tim_berkas_kredensial.php', $data);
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