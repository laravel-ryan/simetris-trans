<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Verif_trans_pengajuan_lembur_pegawai extends MY_Controller {

	public function __construct() {
		parent::__construct();
		$this->load->model(array('sdm/trans_lembur_pegawai_model', 'sdm/trans_pengajuan_lembur_pegawai_model', 'sdm/verif_trans_pengajuan_lembur_pegawai_model'));
		$this->_userid = $this->session->userdata('userid');
		$this->menu['top_menu'] = TRUE;
		$this->menu['title'] = 'Verif Pengajuan Lembur Pegawai';
		$this->menu['bootstrap3'] = TRUE;
		$this->menu['bootstrap3_simplex'] = TRUE;
	}
	public function index()
	{
		$this->menu['active'] = 1;
		$data['menu'] = $this->menu;
		$this->render('sdm/view_verif_trans_pengajuan_lembur_pegawai', $data, $this->menu, FALSE);
	}
	public function tolakPengajuan()
	{
		$return = array(
			'msg'=>'Terjadi kesalahan yang tidak diketahui. Mohon muat ulang halaman.',
			'status'=>FALSE,
			'data'=>array()
		);
		$id_pengajuan = $this->input->post('id_pengajuan');
		$alasan_verif = $this->input->post('alasan_verif');
		$mpgKodeUser = $this->getMpgKodeUser($this->_userid);
		$msg_error = '';
		$pengajuan = $this->verif_trans_pengajuan_lembur_pegawai_model->getPengajuanById($id_pengajuan);
		if($pengajuan){
			if($pengajuan['TPLP_IS_BATAL'] == '1'){
				$msg_error = 'Gagal tolak pengajuan. Pengajuan sudah berstatus batal. Mohon muat ulang halaman.';
			}
		}
		else{
			$msg_error = 'Pengajuan tidak ditemukan. Mohon muat ulang halaman dan coba kembali.';
		}
		if($mpgKodeUser){
			if($mpgKodeUser['MST_PEG_MPG_KODE'] == ''){
				$msg_error = 'Tidak bisa proses tolak. Verifikator tidak memiliki kode pegawai. Mohon muat ulang halaman dan coba kembali.';
			}
			else{
				$mpgKodeUser = $mpgKodeUser['MST_PEG_MPG_KODE'];
			}
		}
		else{
			$msg_error = 'Kode pegawai verifikator tidak ditemukan. Mohon muat ulang halaman dan coba kembali.';
		}
		if($msg_error == ''){
			$verif = $this->verif_trans_pengajuan_lembur_pegawai_model->tolakPengajuan($id_pengajuan, $alasan_verif, $mpgKodeUser, $this->_userid);
			if(!$verif){
				$msg_error = 'Gagal Proses Tolak. Kegagalan terjadi saat simpan.';
			}else{
				$dataPegajuan = $this->pilihPengajuan(TRUE);
				$return['data'] = $dataPegajuan['data'];
				$return['msg'] = 'Berhasil Memproses Tolak Pengajuan.';
				$return['status'] = TRUE;
			}
		}
		else{
			$return['msg'] = $msg_error;
		}
		echo json_encode($return);
	}

	public function verifPengajuan()
	{
		$return = array(
			'msg'=>'Terjadi kesalahan yang tidak diketahui. Mohon muat ulang halaman.',
			'status'=>FALSE,
			'data'=>array()
		);
		$id_pengajuan = $this->input->post('id_pengajuan');
		$alasan_verif = $this->input->post('alasan_verif');
		$mpgKodeUser = $this->getMpgKodeUser($this->_userid);
		$msg_error = '';
		$pengajuan = $this->verif_trans_pengajuan_lembur_pegawai_model->getPengajuanById($id_pengajuan);
		if($pengajuan){
			if($pengajuan['TPLP_IS_BATAL'] == '1'){
				$msg_error = 'Gagal verif. Pengajuan sudah berstatus batal. Tidak dapat diverif. Mohon muat ulang halaman.';
			}
		}
		else{
			$msg_error = 'Pengajuan tidak ditemukan. Mohon muat ulang halaman dan coba kembali.';
		}
		if($mpgKodeUser){
			if($mpgKodeUser['MST_PEG_MPG_KODE'] == ''){
				$msg_error = 'Tidak bisa verif. Verifikator tidak memiliki kode pegawai. Mohon muat ulang halaman dan coba kembali.';
			}
			else{
				$mpgKodeUser = $mpgKodeUser['MST_PEG_MPG_KODE'];
			}
		}
		else{
			$msg_error = 'Kode pegawai verifikator tidak ditemukan. Mohon muat ulang halaman dan coba kembali.';
		}
		if($msg_error == ''){
			$verif = $this->verif_trans_pengajuan_lembur_pegawai_model->verifPengajuan($id_pengajuan, $alasan_verif, $mpgKodeUser, $this->_userid);
			if(!$verif){
				$msg_error = 'Gagal Verif. Kegagalan terjadi saat simpan verifikasi.';
			}else{
				$dataPegajuan = $this->pilihPengajuan(TRUE);
				$return['data'] = $dataPegajuan['data'];
				$return['msg'] = 'Berhasil Verif';
				$return['status'] = TRUE;
			}
		}
		else{
			$return['msg'] = $msg_error;
		}
		echo json_encode($return);
	}
	public function pilihPengajuan($isFromLocal = FALSE)
	{
		$tgl_lembur_start_filter = $this->input->post('tgl_lembur_start_filter'); 
		$tgl_lembur_end_filter = $this->input->post('tgl_lembur_end_filter'); 
		// $nama_filter = $this->input->post('nama_filter'); 
		// $nip_filter = $this->input->post('nip_filter'); 
		$status_verif_filter = $this->input->post('status_verif_filter'); 
		$unit_instalasi_filter = $this->input->post('unit_instalasi_filter'); 
		$nomor_pengajuan_filter = $this->input->post('nomor_pengajuan_filter'); 
		$keperluan_filter = $this->input->post('keperluan_filter');
		$bulan_pengajuan_filter = $this->input->post('bulan_pengajuan_filter');

		$dataPengajuan = $this->trans_pengajuan_lembur_pegawai_model->listPengajuanLembur($bulan_pengajuan_filter, $tgl_lembur_end_filter, $tgl_lembur_start_filter, $unit_instalasi_filter, $status_verif_filter, $nomor_pengajuan_filter, $keperluan_filter);
		if($dataPengajuan){
			$response = array('data'=>$dataPengajuan,
						'msg'=> '');
		}
		else{
			$response = array('data'=>array(),
						'msg'=> 'Pelatihan sesuai pencarian tidak ditemukan.');
		}
		if($isFromLocal){
			return $response;
		}
		else{
			echo json_encode($response);
		}
	}
	public function getMpgKodeUser($userId)
	{
		$mpgKodeUser = $this->trans_pengajuan_lembur_pegawai_model->getMpgKodeUser($userId);
		return $mpgKodeUser;
	}
	public function batalVerifPengajuan()
	{
		$return = array(
			'msg'=>'Terjadi kesalahan yang tidak diketahui. Mohon muat ulang halaman.',
			'status'=>FALSE,
			'data'=>array()
		);
		$id_pengajuan = $this->input->post('id_pengajuan');
		$mpgKodeUser = $this->getMpgKodeUser($this->_userid);
		$msg_error = '';
		$pengajuan = $this->verif_trans_pengajuan_lembur_pegawai_model->getPengajuanById($id_pengajuan);
		if($pengajuan){
			if($pengajuan['TPLP_IS_BATAL'] == '1'){
				$msg_error = 'Gagal batal verif. Pengajuan sudah berstatus batal. Tidak dapat batal verif. Mohon muat ulang halaman.';
			}
		}
		else{
			$msg_error = 'Pengajuan tidak ditemukan. Mohon muat ulang halaman dan coba kembali.';
		}
		if($mpgKodeUser){
			if($mpgKodeUser['MST_PEG_MPG_KODE'] == ''){
				$msg_error = 'Tidak bisa batal verif. Akun anda tidak memiliki kode pegawai. Mohon muat ulang halaman dan coba kembali.';
			}
			else{
				$mpgKodeUser = $mpgKodeUser['MST_PEG_MPG_KODE'];
			}
		}
		else{
			$msg_error = 'Kode pegawai verifikator tidak ditemukan. Mohon muat ulang halaman dan coba kembali.';
		}
		if($msg_error == ''){
			$verif = $this->verif_trans_pengajuan_lembur_pegawai_model->batalVerifPengajuan($id_pengajuan, $mpgKodeUser, $this->_userid);
			if(!$verif){
				$msg_error = 'Gagal Verif. Kegagalan terjadi saat simpan verifikasi.';
			}else{
				$dataPegajuan = $this->pilihPengajuan(TRUE);
				$return['data'] = $dataPegajuan['data'];
				$return['msg'] = 'Berhasil Batal Verif';
				$return['status'] = TRUE;
			}
		}
		else{
			$return['msg'] = $msg_error;
		}
		echo json_encode($return);
	}
	public function getListPeserta()
	{
		$id_pengajuan = $this->input->post('id_pengajuan');
		$list_peserta = $this->verif_trans_pengajuan_lembur_pegawai_model->getListPeserta($id_pengajuan);
		$detail_pengajuan = $this->verif_trans_pengajuan_lembur_pegawai_model->getPengajuanById($id_pengajuan);
		$subtitle = '';
		if($detail_pengajuan){
			$subtitle = $detail_pengajuan['TPLP_KEPERLUAN'].' ('.$detail_pengajuan['BULAN_PENGAJUAN_TEXT'].')';
			$subtitle = strtoupper($subtitle);
		}
		
		$response = array(
			'status'=>FALSE,
			'msg'=>'Tidak ditemukan peserta pada pengajuan yang anda pilih.',
			'data'=>array(),
			'subtitle'=> $subtitle,
		);
		if($list_peserta){
			$response =  array(
				'status'=>TRUE,
				'msg'=>'Berhasil ambil list peserta.',
				'data'=>$list_peserta,
				'subtitle'=> $subtitle,
			);
		}
		echo json_encode($response);
	}
}