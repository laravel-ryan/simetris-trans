<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Trans_pengajuan_lembur_pegawai extends MY_Controller {

	public function __construct() {
		parent::__construct();
		$this->load->model(array('sdm/trans_pengajuan_lembur_pegawai_model'));
		$this->_userid = $this->session->userdata('userid');
		$this->loginAsSdmAdmin = $this->session->userdata('usergroupid') == GROUP_SUPERVISOR_SDM? '1': '0';
		$this->loginAsSuperAdmin = $this->session->userdata('isadmin')? '1': '0';
		$this->menu['top_menu'] = TRUE;
		$this->menu['title'] = 'Trans Pengajuan Lembur Pegawai';
		$this->menu['bootstrap3'] = TRUE;
		$this->menu['bootstrap3_simplex'] = TRUE;
	}

	public function index() {		
		$this->menu['active'] = 1;
		$data['menu'] = $this->menu;
		$mpgKodeUser = $this->getMpgKodeUser($this->_userid);
		$data['namaUser'] = $this->session->userdata('fullname');
		$data['mpgKodeUser'] = '';
		if($mpgKodeUser){
			$data['mpgKodeUser'] = $mpgKodeUser['MST_PEG_MPG_KODE'];
		}

		$data['loginAsSdmAdmin'] = $this->session->userdata('usergroupid') == GROUP_SUPERVISOR_SDM? '1': '0';
		$data['loginAsSuperAdmin'] = $this->session->userdata('isadmin')? '1': '0';


		$unit_pegawai_kode = '';
		$unit_pegawai_text = '';
		if(!($this->loginAsSdmAdmin == '1' OR $this->loginAsSuperAdmin == '1')){
			$unit_pegawai_db = $this->trans_pengajuan_lembur_pegawai_model->getUnitByUserId($this->_userid);
			if($unit_pegawai_db){
				$unit_pegawai_kode = $unit_pegawai_db['ID'];
				$unit_pegawai_text = $unit_pegawai_db['TEXT'];
			}else{
				$result['msg'] = "unit pegawai tidak ditemukan.";
				echo json_encode($result);
				return FALSE;
			}
			$unit_pencarian = '';
		}

		$data['unit_pegawai_kode'] =$unit_pegawai_kode;
		$data['unit_pegawai_text'] =$unit_pegawai_text;
		$this->render('sdm/view_trans_pengajuan_lembur_pegawai', $data, $this->menu, FALSE);
	}

	public function getMpgKodeUser($userId)
	{
		$mpgKodeUser = $this->trans_pengajuan_lembur_pegawai_model->getMpgKodeUser($userId);
		return $mpgKodeUser;
	}

	public function batalPengajuanLembur()
	{
		$response = array(
			'msg'=>'Terjadi kesalahan.',
			'status'=>FALSE
		);

		$id_pembatalan_pengajuan_lembur = $this->input->post('id_pembatalan_pengajuan_lembur');
		$alasan_batal_pengajuan_lembur = $this->input->post('alasan_batal_pengajuan_lembur');

		$user_batal = $this->_userid;

		$error_msg = '';
		if(!$id_pembatalan_pengajuan_lembur){
			$error_msg = 'Id pembatalan tidak ditemukan muat ulang halaman';
		}
		if(!$alasan_batal_pengajuan_lembur){
			if($error_msg == ''){
				$error_msg = 'alasan batal harus diisi';
			}
			else{
				$error_msg = ', alasan batal harus diisi';
			}
		}

		if((!($this->loginAsSdmAdmin == '1' OR $this->loginAsSuperAdmin == '1') AND $error_msg == '')){
			$getKodeUnitLemburById = $this->trans_pengajuan_lembur_pegawai_model->getKodeUnitLemburById($id_pembatalan_pengajuan_lembur);
			$unit_pegawai_db = $this->trans_pengajuan_lembur_pegawai_model->getUnitByUserId($this->_userid);
			if($unit_pegawai_db){
				if($getKodeUnitLemburById){
					if($unit_pegawai_db['ID'] != $getKodeUnitLemburById){
						$response['msg'] = "Anda tidak punya hak akses membatalkan pengajuan lembur yang bukan dari unit anda.";
						echo json_encode($response);
						return FALSE;
					}
				}
				else{
					$response['msg'] = "Unit pengajuan lembur tidak ditemukan. Muat ulang halaman.";
					echo json_encode($response);
					return FALSE;
				}
			}else{
				$response['msg'] = "Unit pegawai pembatal tidak ditemukan. Muat ulang halaman.";
				echo json_encode($response);
				return FALSE;
			}
			$unit_pencarian = '';
		}

		if($error_msg == ''){
			$batal = $this->trans_pengajuan_lembur_pegawai_model->batalPengajuanLembur($id_pembatalan_pengajuan_lembur, $alasan_batal_pengajuan_lembur, $user_batal);
			if($batal){
				$response = array(
					'msg'=>'Berhasil membatalkan.',
					'status'=>TRUE
				);
			}
			else{
				$response = array(
					'msg'=>'Terjadi kesalahan saat simpan batal di database.',
					'status'=>FALSE
				);
			}
		}
		else{
			$response = array(
				'msg'=>$error_msg,
				'status'=>FALSE
			);
		}
		echo json_encode($response);
	}

	public function s2_unit()
	{
		$result = array(
			'status' => 0,
			'msg' => '',
			'results' => array()
		);
		$filter = $this->input->get();
		if (!empty($filter['search'])) {
			$data = $this->trans_pengajuan_lembur_pegawai_model->getUnitSearch($filter['search']);
					//echo "<pre>"; var_dump($data); die();
			if ($data) {
				foreach ($data as $row) {
					$result['results'][] = array(
						'id' => $row['ID_UNIT'],
						'text' => $row['NAMA_UNIT'],
						'disabled' => false,
					);
				}
				$result['status'] = 1;
			} else {
				$result['msg'] = 'Data unit yang sesuai filter tidak ditemukan!';
			}
		}
		header('Content-Type: application/json');
		echo json_encode($result);
	}
	public function listPengajuanLembur()
	{
		$bulan_pengajuan_filter = $this->input->post('bulan_pengajuan_filter');
		$tgl_lembur_end_filter = $this->input->post('tgl_lembur_end_filter');
		$tgl_lembur_start_filter = $this->input->post('tgl_lembur_start_filter');

		$unit_pegawai_kode = '';
		$unit_pegawai_text = '';
		if(!($this->loginAsSdmAdmin == '1' OR $this->loginAsSuperAdmin == '1')){
			$unit_pegawai_db = $this->trans_pengajuan_lembur_pegawai_model->getUnitByUserId($this->_userid);
			if($unit_pegawai_db){
				$unit_pegawai_kode = $unit_pegawai_db['ID'];
				$unit_pegawai_text = $unit_pegawai_db['TEXT'];
			}else{
				$result['msg'] = "unit pegawai tidak ditemukan.";
				echo json_encode($result);
				return FALSE;
			}
			$unit_pencarian = '';
		}

		$response['data'] = $this->trans_pengajuan_lembur_pegawai_model->listPengajuanLembur($bulan_pengajuan_filter, $tgl_lembur_end_filter, $tgl_lembur_start_filter, $unit_pegawai_kode);
		$response['msg'] = '';
		echo json_encode($response);
	}
	public function simpanPengajuanLembur()
	{
		// echo "<pre>"; var_dump($_POST); die();
		// $data['loginAsSdmAdmin'] = $this->session->userdata('usergroupid') == GROUP_SUPERVISOR_SDM? '1': '0';
		// $data['loginAsSuperAdmin'] = $this->session->userdata('isadmin')? '1': '0';

		$id_pengajuan_lembur = $this->input->post('id_pengajuan_lembur'); 
		$bulan_pengajuan = $this->input->post('bulan_pengajuan');
		$tgl_lembur = $this->input->post('tgl_lembur');
		$idPengajuLembur = $this->input->post('idPengajuLembur');
		$dbMpgKodeUser = $this->getMpgKodeUser($this->_userid);
		$mpgKodeUserPengaju = '';
		if($dbMpgKodeUser){
			$mpgKodeUserPengaju = $dbMpgKodeUser['MST_PEG_MPG_KODE'];
		}
		$unit_instalasi = $this->input->post('unit_instalasi');
		$keperluan_lembur = trim($this->input->post('keperluan_lembur'));
		$chk_dengan_makan = $this->input->post('chk_dengan_makan') ? $this->input->post('chk_dengan_makan') : 0;

		$error_msg = '';
		if(!$bulan_pengajuan){
			$error_msg = 'bulan pengajuan harus diisi';
		}
		if(!$tgl_lembur){
			if($error_msg == ''){
				$error_msg = 'tanggal pengajuan lembur harus diisi';
			}
			else{
				$error_msg .= ', tanggal pengajuan lembur harus diisi';
			}
		}
		else{
			if(!$id_pengajuan_lembur){ //tambah pengajuan
				$today = date('d-m-Y');
				// tgl lembur sementara boleh diisi untuk keperluan mba yeny input data untuk persentasi
				// if($tgl_lembur != $today){
				if(FALSE){				
					if($error_msg == ''){
						$error_msg = 'tanggal pengajuan harus sama dengan hari ini';
					}
					else{
						$error_msg .= ', tanggal pengajuan harus sama dengan hari ini';
					}
				}

				//validasi tgl pengajuan tidak boleh lewat dari 1bulan (hanya perhatikan bulan bukan tanggal)
				$expl_tgl_lembur = explode('-', $tgl_lembur);
				$bulan_today = date('n');
				// tgl lembur sementara boleh diisi untuk keperluan mba yeny input data untuk persentasi
				// if($expl_tgl_lembur[1] >= ($bulan_today + 2)){
				if(FALSE){
						if($error_msg == ''){
							$error_msg = 'sudah lewat tanggal pengajuan yang diperbolehkan';
						}
						else{
							$error_msg .= ', sudah lewat tanggal pengajuan yang diperbolehkan';
						}
				}
				//validasi tgl pengajuan tidak boleh lewat dari 1bulan (hanya perhatikan bulan bukan tanggal)
			}else{ //ubah pengajuan
				$TPLPTgl = $this->trans_pengajuan_lembur_pegawai_model->getTPLPTgl($id_pengajuan_lembur);
				if($TPLPTgl){
					// tgl lembur sementara boleh diisi untuk keperluan mba yeny input data untuk persentasi
					// if($tgl_lembur != $TPLPTgl){
					if(FALSE){
						if($error_msg == ''){
							$error_msg = 'terdeteksi perbedaan tanggal pengajuan dengan database. Tanggal pengajuan tidak boleh diubah';
						}
						else{
							$error_msg .= ', terdeteksi perbedaan tanggal pengajuan dengan database. Tanggal pengajuan tidak boleh diubah';
						}
					}
				}
				else{
					if($error_msg == ''){
						$error_msg = 'tanggal pengajuan tidak ditemukan didatabase. Mohon muat ulang halaman';
					}
					else{
						$error_msg .= ', tanggal pengajuan tidak ditemukan didatabase. Mohon muat ulang halaman';
					}
				}
			}
		}
		if($mpgKodeUserPengaju == ''){
			if($error_msg == ''){
				$error_msg = 'muat ulang halaman kode pegawai pengaju tidak ditemukan';
			}
			else{
				$error_msg .= ', muat ulang halaman kode pegawai pengaju tidak ditemukan';
			}
		}
		if(!$unit_instalasi){
			if($error_msg == ''){
				$error_msg = 'unit instalasi harus diisi';
			}
			else{
				$error_msg .= ', unit instalasi harus diisi';
			}
		}
		if(!$keperluan_lembur){
			if($error_msg == ''){
				$error_msg = 'keperluan lembur harus diisi';
			}
			else{
				$error_msg .= ', keperluan lembur harus diisi';
			}
		}
		if($error_msg == ''){
			$no_pengajuan =  date('Ymdhis').$unit_instalasi.rand(0,9).rand(0,9);
			$simpan = $this->trans_pengajuan_lembur_pegawai_model->simpanPengajuanLembur($id_pengajuan_lembur, $bulan_pengajuan, $tgl_lembur, $mpgKodeUserPengaju, $idUser = $this->_userid, $unit_instalasi, $keperluan_lembur, $chk_dengan_makan, $no_pengajuan);
			if($simpan){
				$response['msg'] = 'Berhasil simpan pengajuan.';
				$response['status'] = TRUE;
			}
			else{
				$response['msg'] = 'Terjadi kesalahan pada saat menyimpan ke database.';
				$response['status'] = FALSE;
			}
		}
		else{
			$response['msg'] = $error_msg;
			$response['status'] = FALSE;
		}

		echo json_encode($response);
	}

	public function listPegawaiForPengajuanLembur()
	{
		$unit_instalasi = $this->input->post('unit_instalasi');
		$id = $this->input->post('id');

		if($unit_instalasi AND $id){
			$getListPegawaiForPengajuanLembur = $this->trans_pengajuan_lembur_pegawai_model->getListPegawaiForPengajuanLembur($unit_instalasi, $id);
			$response['data'] = $getListPegawaiForPengajuanLembur;
		}
		else{
			$response['data'] = array();
		}
		echo json_encode($response);
	}
	public function listPegawaiLembur($value='')
	{
		$id = $this->input->post('id');

		if($id){
			$getListPegawaiForPengajuanLembur = $this->trans_pengajuan_lembur_pegawai_model->getListPegawaiLembur($id);
			//var_dump($getListPegawaiForPengajuanLembur); die();
			$response['data'] = $getListPegawaiForPengajuanLembur;
		}
		else{
			$response['data'] = array();
		}
		echo json_encode($response);
	}
	public function simpanListPegawai()
	{
		$list_pegawai = $this->input->post('list_pegawai');
		$tgl_pengajuan = $this->input->post('tgl_pengajuan');
		$kode_unit = $this->input->post('kode_unit');
		$id_pengajuan = $this->input->post('id_pengajuan');
		$tgl_lembur = $this->input->post('tgl_lembur');
		$jam_mulai_lembur = $this->input->post('jam_mulai_lembur');
		$jam_akhir_lembur = $this->input->post('jam_akhir_lembur');
		$kegiatan_lembur  = $this->input->post('kegiatan_lembur');

		$kolom = array(
			array('TO_CHAR(TPLP_BULAN_PENGAJUAN, \'MM-YYYY\') AS BULAN_PENGAJUAN')
		);
		$arr_where = array('TPLP_ID'=>$id_pengajuan);
		$data_pengajuan = $this->trans_pengajuan_lembur_pegawai_model->getRow($kolom, $arr_where);

		$error_msg = '';
		$isVerifTPLP = $this->trans_pengajuan_lembur_pegawai_model->isVerifTPLP($id_pengajuan);
		if($isVerifTPLP == '1'){
			$error_msg = "pengajuan sudah diverif";
		}
		if($isVerifTPLP === FALSE){
			$error_msg = "pengajuan tidak ditemukan, mohon muat ulang halaman";
		}
		if(!$tgl_lembur){
			if($error_msg == ''){
				$error_msg = 'tgl lembur harus diisi';
			}
			else{
				$error_msg .= ', tgl lembur harus diisi';
			}
		}
		if(!$id_pengajuan AND $isVerifTPLP !== FALSE){
			if($error_msg == ''){
				$error_msg = 'pengajuan tidak ditemukan mohon muat ulang halaman';
			}
			else{
				$error_msg .= ', pengajuan tidak ditemukan mohon muat ulang halaman';
			}
		}
		if(!$kegiatan_lembur){
			if($error_msg == ''){
				$error_msg = 'kegiatan lembur harus diisi';
			}
			else{
				$error_msg .= ', kegiatan lembur harus diisi';
			}
		}
		$expl_bulan_pengajuan = explode('-', $data_pengajuan['BULAN_PENGAJUAN']);
		$expl_tgl_lembur = explode('-', $tgl_lembur);
		$tahun_form = $expl_tgl_lembur[2];
		$tahun_db = $expl_bulan_pengajuan[1];
		$bulan_form = (int)$expl_tgl_lembur[1];
		$bulan_db =  (int)$expl_bulan_pengajuan[0];

// if(( $tahun_db == $tahun_form) AND ($bulan_form <= ($bulan_db+2)) AND ($bulan_form > ($bulan_db-1)) ) { >>>ini jika tgl lembur bulan pengajuan+2
		if(($tahun_db == $tahun_form) AND ($bulan_form == $bulan_db) ) {

		}else{
			if($error_msg == ''){
				$error_msg = 'tgl lembur hanya boleh berada dalam bulan pengajuan';
			}
			else{
				$error_msg .= ', tgl lembur hanya boleh berada dalam bulan pengajuan';
			}
		}
		if(empty($list_pegawai)){
			if($error_msg == ''){
				$error_msg = 'belum ada pegawai dipilih';
			}
			else{
				$error_msg .= ', belum ada pegawai dipilih';
			}
		}
		if(!$jam_mulai_lembur){
			if($error_msg == ''){
				$error_msg = 'jam mulai harus diisi';
			}
			else{
				$error_msg .= ', jam mulai harus diisi';
			}
		}
		if(!$jam_akhir_lembur){
			if($error_msg == ''){
				$error_msg = 'jam akhir harus diisi';
			}
			else{
				$error_msg .= ', jam akhir harus diisi';
			}
		}

		if($jam_mulai_lembur AND $jam_akhir_lembur){
			//CEK JAM MULAI JAM SELESAI
			$expl_jam_mulai = explode(':', $jam_mulai_lembur);
			$expl_jam_akhir = explode(':', $jam_akhir_lembur);
			if($expl_jam_akhir[0] < $expl_jam_mulai[0]){
				if($error_msg == ''){
					$error_msg = 'jam akhir tidak boleh lebih besar';
				}
				else{
					$error_msg .= ', jam akhir tidak boleh lebih besar';
				}
			}
			if($expl_jam_akhir[0] == $expl_jam_mulai[0]){
				if($expl_jam_akhir[1] <= $expl_jam_mulai[1]){
					if($error_msg == ''){
						$error_msg = 'jam akhir tidak boleh lebih besar dan sama dengan';
					}
					else{
						$error_msg .= ', jam akhir tidak boleh lebih besar dan sama dengan';
					}
				}
			}
			//EOL CEK JAM MULAI JAM SELESAI
		}

		if($error_msg != ''){
			$response = array('msg' => $error_msg,
				'status' => FALSE,
				'list_gagal'=> array(),
				'list_gagal_tr'=>'',
			);
		}
		else{
			$data_simpan = $this->input->post();
			unset($data_simpan['list_pegawai']);

			$list_gagal = array();
			$list_gagal_tr = '';
			foreach ($list_pegawai as $key => $value) {
				$data_simpan['kode_pegawai'] = $value;
				$pegawai = $this->trans_pengajuan_lembur_pegawai_model->get_data_pegawai_by_id($data_simpan['kode_pegawai']);
				$is_ada_irisan_jadwal = $this->trans_pengajuan_lembur_pegawai_model->isAdaIrisanJamLembur($data_simpan);
				if($is_ada_irisan_jadwal){
					if($pegawai){
						$list_gagal[] = array(
							'nip'=>$pegawai['NIP'],
							'nama'=>$pegawai['NAMA'],
							'keterangan'=>'Memiliki jadwal yang beririsan.',
						);
					}
					else{
						$list_gagal[] = array(
							'nip'=>'pegawai tidak ditemukan',
							'nama'=>'pegawai tidak ditemukan',
							'keterangan'=>'Memiliki jadwal yang beririsan.',
						);
					}
				}
				else{
					$simpan = $this->trans_pengajuan_lembur_pegawai_model->simpanListPegawai($data_simpan, $this->_userid);
					if(!$simpan){
						if($pegawai){
							$list_gagal[] = array(
								'nip'=>$pegawai['NIP'],
								'nama'=>$pegawai['NAMA'],
								'keterangan'=>'Gagal pada saat simpan.',
							);
						}
						else{
							$list_gagal[] = array(
								'nip'=>'pegawai tidak ditemukan',
								'nama'=>'pegawai tidak ditemukan',
								'keterangan'=>'Gagal pada saat simpan.',
							);
						}
					}
					else{
						$pernah_benar = TRUE;
					}
				}
			}
			//echo "<pre>"; var_dump($list_gagal); die();

			if(!empty($list_gagal)){
						//echo "<pre>"; var_dump($list_gagal); die();
				foreach ($list_gagal as $key => $value) {
					$list_gagal_tr .= '
					<tr>
						<td>'.$value['nip'].'</td>
						<td>'.$value['nama'].'</td>
						<td>'.$value['keterangan'].'</td>
					</tr>';
				}
			}

			
			$response = array('msg' => 'Proses input berhasil.',
				'status' => TRUE,
				'list_gagal' => $list_gagal,
				'list_gagal_tr' => $list_gagal_tr
			);
		}

		echo json_encode($response);
	}
	public function batalListPegawaiLembur()
	{
		$list_row_lembur = $this->input->post('list_pegawai');
		$id_pengajuan = $this->input->post('id_pengajuan');
		$alasan_batal_pegawai_lembur = $this->input->post('alasan_batal_pegawai_lembur');

		$isVerifTPLP = $this->trans_pengajuan_lembur_pegawai_model->isVerifTPLP($id_pengajuan);
		if($isVerifTPLP != '1'){
			// $list_row_lembur = $this->input->post('list_row_lembur');
			// $tgl = $this->input->post('tgl');
			// $kode_unit = $this->input->post('kode_unit');
			// $id_pengajuan = $this->input->post('id_pengajuan');

			$data_simpan = $this->input->post();
			unset($data_simpan['list_row_lembur']);

			$list_gagal = array();

					//echo "<pre>"; var_dump($list_row_lembur); die();

			foreach ($list_row_lembur as $key => $id_lembur) {
				$msg_gagal = '';
				$isVerified = $this->trans_pengajuan_lembur_pegawai_model->isVerifiedTLP($id_lembur);
				if(!$isVerified){
					$simpan = $this->trans_pengajuan_lembur_pegawai_model->batalListPegawaiLembur($data_simpan, $id_lembur, $this->_userid);
					if(!$simpan){
						$msg_gagal = 'Gagal Saat Simpan ke DB';
					}
				}
				else{
					$msg_gagal = 'Sudah Terverif';
				}
				if($msg_gagal != ''){
					$data_pegawai_gagal = $this->trans_pengajuan_lembur_pegawai_model->getListPegawaiLembur(FALSE, $id_lembur);
					$list_gagal[] = array(
						'KODE_PEGAWAI'=>$data_pegawai_gagal[0]['KODE_PEGAWAI'],	
						'NIP'=>$data_pegawai_gagal[0]['NIP'],	
						'NAMA'=>$data_pegawai_gagal[0]['NAMA'],	
						'KODE_UNIT'=>$data_pegawai_gagal[0]['KODE_UNIT'],	
						'NAMA_UNIT'=>$data_pegawai_gagal[0]['NAMA_UNIT'],	
						'KETERANGAN_GAGAL'=>$msg_gagal,
						'TGL_LEMBUR'=>$data_pegawai_gagal[0]['TGL_LEMBUR']
					);
				}
			}
			$tr_list_gagal = '';
			foreach ($list_gagal as $key => $value) {
				$tr_list_gagal .= '
				<tr>
					<td>'.$value['NIP'].'</td>
					<td>'.$value['NAMA'].'</td>
					<td>'.$value['TGL_LEMBUR'].'</td>
					<td>'.$value['KETERANGAN_GAGAL'].'</td>
				</tr>
				';
			}
		}
		else{
			$tr_list_gagal .= '
				<tr style="text-align:center;">
					<td colspan="4">Peserta lembur tidak dapat dibatalkan karena pengajuan sudah diverif.</td>
				</tr>
				';
		}
		$response = array('list_gagal' => $tr_list_gagal);
		echo json_encode($response);
	}
	public function previewListPesertaLembur()
	{
		if (!empty($_GET['kode'])) {
			$id_pengajuan = $_GET['kode'];
			$data['no_pengajuan'] = ' - ';
			$data['tgl_pengajuan'] = ' - ';
			$data['keperluan_lembur'] = ' - ';
            //$data = $this->trans_pengajuan_lembur_pegawai_model->previewListPesertaLembur($id_pengajuan);
            $data_pengajuan_by_id = $this->trans_pengajuan_lembur_pegawai_model->getPengajuanById($id_pengajuan);
            if($data_pengajuan_by_id){
				$data['no_pengajuan'] = $data_pengajuan_by_id['TPLP_NO'];

				$exp_tgl_pengajuan = explode('-', $data_pengajuan_by_id['TPLP_TGL']);
				$arrBulan = array(
					'01'=>'Januari',
					'02'=> 'Februari',
					'03'=> 'Maret',
					'04'=> 'April',
					'05'=> 'Mei',
					'06'=> 'Juni',
					'07'=> 'Juli',
					'08'=> 'Agustus',
					'09'=> 'September',
					'10'=> 'Oktober',
					'11'=> 'November',
					'12'=> 'Desember'
				);

				$data['tgl_pengajuan'] = $exp_tgl_pengajuan['0'].' '.$arrBulan[$exp_tgl_pengajuan['1']].' '.$exp_tgl_pengajuan['2'];
				$data['keperluan_lembur'] = $data_pengajuan_by_id['TPLP_KEPERLUAN'];
			}


            $peserta_lembur_by_id_pengajuan = $this->trans_pengajuan_lembur_pegawai_model->getPesertaLemburByIdPengajuan($id_pengajuan);
            // $data_jam = 0;
            // foreach($peserta_lembur_by_id_pengajuan as $key => $value) {
            // 	$data_jam = $this->trans_pengajuan_lembur_pegawai_model->getJmlJam($id_pengajuan, $value['KODE_PEGAWAI']);
            // 	$data_jam_text = $data_jam.' Jam'; 

            // 	$kegiatan_db = $this->trans_pengajuan_lembur_pegawai_model->getKegiatanGrouped($id_pengajuan, $value['KODE_PEGAWAI']);
            // 	$kegiatan = '';
            // 	foreach ($kegiatan_db as $keyKegiatan => $valueKegiatan) {
            // 		if($kegiatan == ''){
            // 			$kegiatan = $valueKegiatan['TLP_KETERANGAN']; 
            // 		}
            // 		else{
            // 			$kegiatan .=  ', '.$valueKegiatan['TLP_KETERANGAN'];
            // 		}
            // 	}
            // 	$peserta_lembur_by_id_pengajuan[$key]['jml_jam'] = $data_jam_text;
            // 	$peserta_lembur_by_id_pengajuan[$key]['kegiatan'] = $kegiatan;
            // }

			$data['data_lembur'] = $peserta_lembur_by_id_pengajuan;
			$this->load->view('sdm/view_pdf_pengajuan_lembur', $data);
		}
	}
}