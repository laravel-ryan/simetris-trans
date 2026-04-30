<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Trans_lembur_pegawai extends MY_Controller {

	public function __construct() {
		parent::__construct();
		$this->load->helper(array('sdm_helper'));
		$this->load->model(array('sdm/trans_lembur_pegawai_model', 'sdm/trans_pengajuan_lembur_pegawai_model'));
		$this->_userid = $this->session->userdata('userid');
		$this->menu['top_menu'] = TRUE;
		$this->menu['title'] = 'Realisasi Pengajuan Lembur';
		$this->menu['bootstrap3'] = TRUE;
		$this->menu['bootstrap3_simplex'] = TRUE;
	}

	public function index() {		
		$this->menu['active'] = 1;
		$data['menu'] = $this->menu;
		$data['tgl_sekarang'] = date('d-m-Y');
		$data['tgl_1_tahun_lalu'] = date('d-m-Y', strtotime("-1 year"));
		// $mpgKodeUser = $this->trans_lembur_pegawai_model->getMpgKodeUser($this->_userid);
		// $data['namaUser'] = $this->session->userdata('fullname');
		// $data['mpgKodeUser'] = '';
		// if($mpgKodeUser){
		// 	$data['mpgKodeUser'] = $mpgKodeUser['MST_PEG_MPG_KODE'];
		// }
		$this->render('sdm/view_trans_lembur_pegawai', $data, $this->menu, FALSE);
	}
	public function listLembur()
	{
		$tgl_lembur_start_filter = $this->input->post('tgl_lembur_start_filter');
		$tgl_lembur_end_filter = $this->input->post('tgl_lembur_end_filter');
		$bulan_lembur_filter = $this->input->post('bulan_lembur_filter');
		$nip_filter = $this->input->post('nip_filter');
		$nama_filter = $this->input->post('nama_filter');
		$status_verif_filter = $this->input->post('status_verif_filter');
		$unit_instalasi_filter = $this->input->post('unit_instalasi_filter');
		$nomor_pengajuan_filter = $this->input->post('nomor_pengajuan_filter');

		$list_lembur = $this->trans_lembur_pegawai_model->getListLembur($tgl_lembur_start_filter, $tgl_lembur_end_filter, $nip_filter, $nama_filter, $status_verif_filter, $unit_instalasi_filter, $nomor_pengajuan_filter);

		$response['data'] = $list_lembur;

		echo json_encode($response);
	}
	public function getDetailPerlemburan($param_arr_id_lembur = array(), $isFromLocal = FALSE)
	{
		if(!$param_arr_id_lembur){
			$arr_id_lembur = $this->input->post('list_lembur');
		}
		else{
			$arr_id_lembur = $param_arr_id_lembur;
		}
		$data_perlemburan = array();
		if($arr_id_lembur){
			$value_query_in = implode("','", $arr_id_lembur); 
			$data_perlemburan = $this->trans_lembur_pegawai_model->getDetailPerlemburan($value_query_in);
		}
		$tabel = array();
		foreach ($data_perlemburan as $key => $value) {
			$ID_PENGAJUAN= $value['ID'];
			$ID= $value['ID'];
			$NIP = $value['MPG_NIP'];
			$KODE_PEGAWAI = $value['MPG_KODE'];
			$NAMA = $value['NAMA'];
			$TGL_LEMBUR = $value['TGL_LEMBUR'];
			$JAM_DIAJUKAN = $value['JML_JAM_DIAJUKAN_TEXT'];
			$JAM_DIAJUKAN_NUMERIC = $value['JML_JAM_DIAJUKAN'];
			$JAM_PRESENSI = $value['JAM_PRESENSI'];
			$JUMLAH_JAM_PRESENSI = $value['JML_JAM_PRESENSI'];
			$JUMLAH_JAM_PRESENSI_NUMERIC = $value['JML_JAM_PRESENSI_NUMERIC'];
			$JUMLAH_JAM_LEMBUR_JAM = $value['JAM_LEMBUR'];
			$JUMLAH_JAM_LEMBUR_MENIT = $value['MENIT_LEMBUR'];
			$JUMLAH_JAM_VERIF_JAM = $value['JAM_VERIF'];
			$JUMLAH_JAM_VERIF_MENIT = $value['MENIT_VERIF'];						
			$KETERANGAN_VERIF = $value['TLP_KET_VERIF'] == ''?' - ':$value['TLP_KET_VERIF'];
			$NOMINAL_LEMBUR = $value['TLP_NOMINAL_LEMBUR'] == ''?0:$value['TLP_NOMINAL_LEMBUR'];
			$NOMINAL_VERIF = $value['TLP_NOMINAL_VERIF'] == ''?0:$value['TLP_NOMINAL_VERIF'];
			$IS_DENGAN_MAKAN = $value['IS_DENGAN_MAKAN'];
			$KETERANGAN_GAGAL = '';
			$MAKS_BULAN_PENGAJUAN = '';
			$ID_GOLONGAN = $value['GOLONGAN'];
			$STATUS_VERIF = $value['STATUS_VERIF'];
			$IS_BATAL_PENGAJUAN = $value['IS_BATAL_PENGAJUAN'];
			$IS_BATAL_LEMBUR = $value['IS_BATAL_LEMBUR'];
			$STATUS_PEGAWAI = $value['STATUS_PEGAWAI'];
			$STATUS_PEGAWAI_TEXT = $value['STATUS_PEGAWAI_TEXT'];
			$JML_JAM_DISETUJUI_TEXT = $value['JML_JAM_DISETUJUI_TEXT'];
			$STATUS_VERIF_KEUANGAN = $value['STATUS_VERIF_KEUANGAN'];
			$KETERANGAN_VERIF_KEUANGAN = $value['KETERANGAN_VERIF_KEUANGAN'];
			$TGL_VERIF_KEUANGAN = $value['TGL_VERIF_KEUANGAN'];
			$USER_VERIF_KEUANGAN = $value['USER_VERIF_KEUANGAN'];


			$IS_HARI_KERJA = $value['IS_HARI_KERJA'];

			$set_aturan_lembur = $this->getSetAturanLembur($value['TGL_LEMBUR'], $value['STATUS_PEGAWAI'], $JUMLAH_JAM_PRESENSI_NUMERIC, $IS_HARI_KERJA, $KODE_PEGAWAI);

			// if($KODE_PEGAWAI == '2763'){
			// 			echo "<pre>"; var_dump($set_aturan_lembur); die();
			// }

			$MIN_JAM_LEMBUR = $set_aturan_lembur['MIN_JAM_LEMBUR'];
			$MAX_JAM_LEMBUR = $set_aturan_lembur['MAX_JAM_LEMBUR'];
			$MAKS_BULAN_PENGAJUAN = $set_aturan_lembur['MAKS_BULAN_PENGAJUAN'];
			$MAX_JAM_LEMBUR_NUMERIC = $set_aturan_lembur['MAX_JAM_LEMBUR_NUMERIC'] == ''? 0 : $set_aturan_lembur['MAX_JAM_LEMBUR_NUMERIC'];
			$MIN_JAM_LEMBUR_NUMERIC = $set_aturan_lembur['MIN_JAM_LEMBUR_NUMERIC'] == ''? 0 : $set_aturan_lembur['MIN_JAM_LEMBUR_NUMERIC'];
			$ATURAN_PEMBULATAN_JAM = $set_aturan_lembur['ATURAN_PEMBULATAN_JAM'] == ''? 1 : $set_aturan_lembur['ATURAN_PEMBULATAN_JAM'];
			$PENGALI_LEMBUR_PERJAM = $set_aturan_lembur['PENGALI_LEMBUR_PERJAM'] == ''? 0 : $set_aturan_lembur['PENGALI_LEMBUR_PERJAM'];
			if(!$set_aturan_lembur['STATUS_RETURN']){	
				if($JUMLAH_JAM_PRESENSI_NUMERIC == 0){
					$KETERANGAN_GAGAL = "Presensi Lembur tidak ditemukan";
				}
				else{
					$KETERANGAN_GAGAL = $set_aturan_lembur['MSG'];
				}
			}

			//MENGHITUNG JAM LEMBUR
			if($JUMLAH_JAM_LEMBUR_JAM == 0 AND $JUMLAH_JAM_LEMBUR_MENIT == 0){
				//inisiasi jam lembur, dinamis menurut absen
				// $JUMLAH_JAM_LEMBUR_JAM = floor($JUMLAH_JAM_PRESENSI_NUMERIC);
				// $menit_in_decimal = $JUMLAH_JAM_PRESENSI_NUMERIC - $JUMLAH_JAM_LEMBUR_JAM;
				// $JUMLAH_JAM_LEMBUR_MENIT = round($menit_in_decimal*60);
				// 
				// aturan baru membaca aturan pembulatan, sehingga tidak ada menit lagi
				if($ATURAN_PEMBULATAN_JAM == 1){ //1kebawah, 2keatas
					if($JUMLAH_JAM_PRESENSI_NUMERIC > 0 AND $JUMLAH_JAM_PRESENSI_NUMERIC < 1){
						$JUMLAH_JAM_LEMBUR_JAM = 1;
					}
					else{
						$JUMLAH_JAM_LEMBUR_JAM = floor($JUMLAH_JAM_PRESENSI_NUMERIC);
					}
				}
				else{
					$JUMLAH_JAM_LEMBUR_JAM = ceil($JUMLAH_JAM_PRESENSI_NUMERIC);
				}
				$JUMLAH_JAM_LEMBUR_MENIT = 0;
			}
			//MENGHITUNG JAM LEMBUR

			//MENGHITUNG NOMINAL LEMBUR
			$set_aturan_nominal_lembur = $this->getSetAturanNominalLembur($value['TGL_LEMBUR'], $value['STATUS_PEGAWAI'], $value['GOLONGAN'], $KODE_PEGAWAI);
			$NOMINAL_LEMBUR_PER_JAM = $set_aturan_nominal_lembur['NOMINAL_LEMBUR'] == ''?0 : $set_aturan_nominal_lembur['NOMINAL_LEMBUR'];
			$NOMINAL_UANG_MAKAN = $set_aturan_nominal_lembur['NOMINAL_UANG_MAKAN'] == ''?0 : $set_aturan_nominal_lembur['NOMINAL_UANG_MAKAN'];

			if($NOMINAL_LEMBUR == 0){
				if($set_aturan_lembur['STATUS_RETURN']){
					if($ATURAN_PEMBULATAN_JAM == 1){
						$JUMLAH_JAM_PRESENSI_NUMERIC_UNTUK_NOMINAL = floor($JUMLAH_JAM_PRESENSI_NUMERIC) * $PENGALI_LEMBUR_PERJAM;
					}
					else{
						$JUMLAH_JAM_PRESENSI_NUMERIC_UNTUK_NOMINAL = ceil($JUMLAH_JAM_PRESENSI_NUMERIC) * $PENGALI_LEMBUR_PERJAM;
					}
				}
				else{ //if set aturan lembur 404, jam presensi = jam diajukan
					$JUMLAH_JAM_PRESENSI_NUMERIC_UNTUK_NOMINAL = floor($JAM_DIAJUKAN_NUMERIC);
				}
				if($IS_DENGAN_MAKAN == '1'){
					$NOMINAL_LEMBUR = ($JUMLAH_JAM_PRESENSI_NUMERIC_UNTUK_NOMINAL * $NOMINAL_LEMBUR_PER_JAM)+$NOMINAL_UANG_MAKAN;
				}
				else{
					$NOMINAL_LEMBUR = $JUMLAH_JAM_PRESENSI_NUMERIC_UNTUK_NOMINAL * $NOMINAL_LEMBUR_PER_JAM;
				}
				if(!$set_aturan_nominal_lembur['STATUS_RETURN']){	
					if($KETERANGAN_GAGAL == ''){
						$KETERANGAN_GAGAL = $set_aturan_nominal_lembur['MSG'];
					}
					else{
						$KETERANGAN_GAGAL .= ', '.$set_aturan_nominal_lembur['MSG'];
					}
				}
			}

			//MENGHITUNG NILAI DEFAULT JAM VERIF

			if($JUMLAH_JAM_VERIF_JAM == 0 AND $JUMLAH_JAM_VERIF_MENIT == 0){
				if($set_aturan_lembur['STATUS_RETURN']){ 
					if($JUMLAH_JAM_PRESENSI_NUMERIC > $MAX_JAM_LEMBUR_NUMERIC){
						// $JUMLAH_JAM_VERIF_JAM = floor($MAX_JAM_LEMBUR_NUMERIC);
						// $menit_in_decimal = $MAX_JAM_LEMBUR_NUMERIC - $JUMLAH_JAM_VERIF_JAM;
						// $JUMLAH_JAM_VERIF_MENIT = round($menit_in_decimal*60);
						// 
						// aturan baru membaca aturan pembulatan, sehingga tidak ada menit lagi
						if($ATURAN_PEMBULATAN_JAM == 1){ //1kebawah, 2keatas
							$JUMLAH_JAM_VERIF_JAM = floor($MAX_JAM_LEMBUR_NUMERIC);
						}
						else{
							$JUMLAH_JAM_VERIF_JAM = ceil($MAX_JAM_LEMBUR_NUMERIC);
						}
						$JUMLAH_JAM_VERIF_MENIT = 0;
					}
					if($JUMLAH_JAM_PRESENSI_NUMERIC > $MIN_JAM_LEMBUR_NUMERIC AND  $JUMLAH_JAM_PRESENSI_NUMERIC < $MAX_JAM_LEMBUR_NUMERIC){
						// $JUMLAH_JAM_VERIF_JAM = floor($JUMLAH_JAM_PRESENSI_NUMERIC);
						// $menit_in_decimal = $JUMLAH_JAM_PRESENSI_NUMERIC - $JUMLAH_JAM_VERIF_JAM;
						// $JUMLAH_JAM_VERIF_MENIT = round($menit_in_decimal*60);
						// 
						// aturan baru membaca aturan pembulatan, sehingga tidak ada menit lagi
						if($ATURAN_PEMBULATAN_JAM == 1){ //1kebawah, 2keatas
							$JUMLAH_JAM_VERIF_JAM = floor($JUMLAH_JAM_PRESENSI_NUMERIC);
						}
						else{
							$JUMLAH_JAM_VERIF_JAM = ceil($JUMLAH_JAM_PRESENSI_NUMERIC);
						}
						$JUMLAH_JAM_VERIF_MENIT = 0;
					}
					if($JUMLAH_JAM_PRESENSI_NUMERIC < $MIN_JAM_LEMBUR_NUMERIC){
						// $JUMLAH_JAM_VERIF_JAM = floor($MIN_JAM_LEMBUR_NUMERIC);
						// $menit_in_decimal = $MIN_JAM_LEMBUR_NUMERIC - $JUMLAH_JAM_VERIF_JAM;
						// $JUMLAH_JAM_VERIF_MENIT = round($menit_in_decimal*60);
						// 
						// aturan baru membaca aturan pembulatan, sehingga tidak ada menit lagi
						if($ATURAN_PEMBULATAN_JAM == 1){ //1kebawah, 2keatas
							$JUMLAH_JAM_VERIF_JAM = floor($MIN_JAM_LEMBUR_NUMERIC);
						}
						else{
							$JUMLAH_JAM_VERIF_JAM = ceil($MIN_JAM_LEMBUR_NUMERIC);
						}
						$JUMLAH_JAM_VERIF_MENIT = 0;
					}
				}
				else{
					//if set aturan lembur 404, jam presensi = jam diajukan
					$JUMLAH_JAM_VERIF_JAM = floor($JAM_DIAJUKAN_NUMERIC);
					$JUMLAH_JAM_VERIF_MENIT = 0;
				}
			}
			//MENGHITUNG NILAI DEFAULT JAM VERIF

			//MENGHITUNG NOMINAL VERIF
			if($NOMINAL_VERIF == 0){
				$JUMLAH_JAM_PENGALI_VERIF = $JUMLAH_JAM_VERIF_JAM + (ROUND(($JUMLAH_JAM_VERIF_MENIT/60),2));
				if($set_aturan_lembur['STATUS_RETURN']){ //if SAL 404, pengali jadi tidak ada
					$JUMLAH_JAM_PENGALI_VERIF = $JUMLAH_JAM_PENGALI_VERIF * $PENGALI_LEMBUR_PERJAM;
				}

				if($IS_DENGAN_MAKAN == '1'){
					$NOMINAL_VERIF = ($JUMLAH_JAM_PENGALI_VERIF * $NOMINAL_LEMBUR_PER_JAM)+$NOMINAL_UANG_MAKAN;
				}
				else{
					$NOMINAL_VERIF = $JUMLAH_JAM_PENGALI_VERIF * $NOMINAL_LEMBUR_PER_JAM;
				}
			}
			//EOL MENGHITUNG NOMINAL VERIF

			$tr = '<tr>';
			if($KETERANGAN_GAGAL != ''){
				$tr = '<tr class="danger">';
			}

			$tabel[] = array(
				'NAMA'=> $NAMA,
				'NIP'=> $NIP,
				'ID_PENGAJUAN'=> $ID_PENGAJUAN,
				'ID'=> $ID,
				'TGL_LEMBUR'=> $TGL_LEMBUR,
				'JAM_DIAJUKAN'=> $JAM_DIAJUKAN,
				'JAM_PRESENSI'=> $JAM_PRESENSI,
				'JUMLAH_JAM_PRESENSI'=> $JUMLAH_JAM_PRESENSI,
				'JUMLAH_JAM_LEMBUR_JAM'=> $JUMLAH_JAM_LEMBUR_JAM,
				'JUMLAH_JAM_LEMBUR_MENIT'=> $JUMLAH_JAM_LEMBUR_MENIT,
				'NOMINAL_LEMBUR'=> $NOMINAL_LEMBUR,
				'JUMLAH_JAM_VERIF_JAM'=> $JUMLAH_JAM_VERIF_JAM,
				'JUMLAH_JAM_VERIF_MENIT'=> $JUMLAH_JAM_VERIF_MENIT,
				'NOMINAL_VERIF'=> $NOMINAL_VERIF,
				'KETERANGAN_VERIF'=> $KETERANGAN_VERIF,
				'KETERANGAN_GAGAL'=> $KETERANGAN_GAGAL,
				'IS_DENGAN_MAKAN'=> $IS_DENGAN_MAKAN,
				'ATURAN_PEMBULATAN_JAM'=> $ATURAN_PEMBULATAN_JAM,
				'PENGALI_LEMBUR_PERJAM' => $PENGALI_LEMBUR_PERJAM,
				'NOMINAL_LEMBUR_PER_JAM' => $NOMINAL_LEMBUR_PER_JAM,
				'NOMINAL_UANG_MAKAN' => $NOMINAL_UANG_MAKAN,
				'STATUS_VERIF' => $STATUS_VERIF,
				'IS_BATAL_PENGAJUAN' => $IS_BATAL_PENGAJUAN,
				'IS_BATAL_LEMBUR' => $IS_BATAL_LEMBUR,
				'STATUS_PEGAWAI' => $STATUS_PEGAWAI_TEXT,
				'JML_JAM_DISETUJUI_TEXT' => $JML_JAM_DISETUJUI_TEXT,
				'STATUS_VERIF_KEUANGAN' => $STATUS_VERIF_KEUANGAN,
				'KETERANGAN_VERIF_KEUANGAN' => $KETERANGAN_VERIF_KEUANGAN,
				'TGL_VERIF_KEUANGAN' => $TGL_VERIF_KEUANGAN,
				'USER_VERIF_KEUANGAN' => $USER_VERIF_KEUANGAN,
			);
		}
		if(!$tabel){
			$return = array(
				'msg'=>'Data tidak ditemukan. Mohon pilih kembali pengajuan.',
				'foundData'=>FALSE,
				'data'=>$tabel,
			);
		}
		else{
			$return = array(
				'msg'=>'',
				'foundData'=>TRUE,
				'data'=>$tabel,
			);
		}
		if(!$isFromLocal){
			echo json_encode($return);
		}
		else{
			return $return;
		}
	}

	public function getSetAturanLembur($TGL_LEMBUR, $STATUS_PEGAWAI, $JUMLAH_JAM_PRESENSI, $IS_HARI_KERJA, $KODE_PEGAWAI)
	{
		$return = array(
			'MIN_JAM_LEMBUR' => '',
			'MAX_JAM_LEMBUR' => '',
			'MIN_JAM_LEMBUR_NUMERIC' => '',
			'MAX_JAM_LEMBUR_NUMERIC' => '',
			'MAKS_BULAN_PENGAJUAN' => '',
			'ATURAN_PEMBULATAN_JAM' => '',
			'PENGALI_LEMBUR_PERJAM' => '',
			'STATUS_RETURN'=>FALSE,
			'MSG'=>'Setting aturan lembur tdk ditemukan',
		);

		if($IS_HARI_KERJA != ''){ // '' / NULL berarti belum presensi

			$getSALMinMax = $this->trans_lembur_pegawai_model->getSALMinMax($TGL_LEMBUR, $STATUS_PEGAWAI, $IS_HARI_KERJA);
			if($getSALMinMax){
				if($JUMLAH_JAM_PRESENSI > $getSALMinMax['MAX_JAM']){
					$JUMLAH_JAM_PRESENSI = $getSALMinMax['MAX_JAM'];
				}
				elseif($JUMLAH_JAM_PRESENSI < $getSALMinMax['MIN_JAM']){
					$JUMLAH_JAM_PRESENSI = $getSALMinMax['MIN_JAM'];
				}
				elseif( ($JUMLAH_JAM_PRESENSI > $getSALMinMax['MIN_JAM']) AND ($JUMLAH_JAM_PRESENSI < $getSALMinMax['MAX_JAM']) ){
					if($JUMLAH_JAM_PRESENSI < 1){
						$JUMLAH_JAM_PRESENSI = ceil($JUMLAH_JAM_PRESENSI);
					}
					else{
						$JUMLAH_JAM_PRESENSI = floor($JUMLAH_JAM_PRESENSI);
					}
				}
				$getSAL = $this->trans_lembur_pegawai_model->getSAL($TGL_LEMBUR, $STATUS_PEGAWAI, $JUMLAH_JAM_PRESENSI, $IS_HARI_KERJA);
				if($getSAL){
					$return = array(
						'MIN_JAM_LEMBUR' => $getSAL['MIN_JAM_LEMBUR'],
						'MAX_JAM_LEMBUR' => $getSAL['MAX_JAM_LEMBUR'],
						'MIN_JAM_LEMBUR_NUMERIC' => $getSAL['MIN_JAM_LEMBUR_NUMERIC'],
						'MAX_JAM_LEMBUR_NUMERIC' => $getSAL['MAX_JAM_LEMBUR_NUMERIC'],
						'MAKS_BULAN_PENGAJUAN' => $getSAL['MAKSIMAL_BULAN_PENGAJUAN'],
						'ATURAN_PEMBULATAN_JAM' => $getSAL['ATURAN_PEMBULATAN_JAM'],
						'PENGALI_LEMBUR_PERJAM' => $getSAL['PENGALI_LEMBUR_PERJAM'],
						'STATUS_RETURN'=>TRUE,
						'MSG'=>''
					);
				}
			}

		}
		

		return $return;
	}

	public function getSetAturanNominalLembur($TGL_LEMBUR, $STATUS_PEGAWAI, $GOLONGAN, $KODE_PEGAWAI)
	{
		$return = array(
			'NOMINAL_LEMBUR' => '' , 
			'NOMINAL_UANG_MAKAN' => '' ,
			'STATUS_RETURN'=>FALSE,
			'MSG'=>'Setting aturan nominal tdk ditemukan',
		);


		if($GOLONGAN == ''){
			$pendidikan = $this->trans_lembur_pegawai_model->getPendidikanPegawai($KODE_PEGAWAI);

			if($pendidikan != FALSE){
				if($pendidikan == '1' OR $pendidikan == '2'){ //if S1 dan D3 golongan III
					$GOLONGAN = '10';
				}
			}
		}
		if($GOLONGAN != ''){
			$getSANL = $this->trans_lembur_pegawai_model->getSANL($TGL_LEMBUR, $STATUS_PEGAWAI, $GOLONGAN);

			if($getSANL['result']){
				$return = array(
					'NOMINAL_LEMBUR' => $getSANL['result']['NOMINAL_LEMBUR'] , 
					'NOMINAL_UANG_MAKAN' => $getSANL['result']['NOMINAL_UANG_MAKAN'] ,
					'STATUS_RETURN'=>TRUE,
					'MSG'=>'',
				);
			}
			else{
				if($getSANL['msg'] != ''){
					$return['MSG'] = $return['MSG'].' ('.$getSANL['msg'].')';
				}
			}
		}
		else{
			$return['MSG'] = 'golongan atau pendidikan belum disetting';
		}

		return $return;
	}

	public function pilihPengajuan()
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
		echo json_encode($response);
	}
	public function getPegawaiLemburByPengajuan($param_id_pengajuan = '')
	{
		if($param_id_pengajuan){
			$id_pengajuan = $param_id_pengajuan;
		}
		else{
			$id_pengajuan = $this->input->post('id_pengajuan');
		}
		
		$response = array('data'=>array(),
					'msg'=> '');
		if($id_pengajuan){
			$data = $this->trans_lembur_pegawai_model->getListIdLembur($id_pengajuan);

			if($data){
				$detail_perlemburan = $this->getDetailPerlemburan($data, TRUE);
				if($detail_perlemburan['data']){
					$response = array(
						'data'=>$detail_perlemburan['data'],
						'msg'=> ''
					); 
				}
				else{
					$response = array(
						'data'=>array(),
						'msg'=> 'Tidak ditemukan data lembur pada pengajuan yang dipilih.'
					); 
				}
			}
			else{
				$response['msg'] = 'Belum ada pegawai didaftarkan pada kegiatan lembur ini.';
			}
		}
		else{
			$response['msg'] = 'Pengajuan tidak ditemukan. Pilih ulang pengajuan lembur.';
		}
		if($param_id_pengajuan){
			return $response;
		}
		else{
			echo json_encode($response);
		}
	}
	public function simpanVerif()
	{
		$post = $this->input->post();
		//echo "<pre>"; var_dump($post); die();
		$param_arr_id_lembur_gagal = array();
		$tabel = '';
		$TPLP_ID = '';
		$isAnyFailInput = FALSE;
		$tabel = array();
		foreach ($post['jamVerifJam'] as $key => $value) {
			$data_perlemburan = $this->trans_lembur_pegawai_model->getDetailPerlemburan($post['idLembur'][$key]);
			$TPLP_ID = $data_perlemburan[0]['TPLP_ID'];

			$JUMLAH_JAM_PRESENSI_NUMERIC = $data_perlemburan[0]['JML_JAM_PRESENSI_NUMERIC'];
			$IS_HARI_KERJA = $data_perlemburan[0]['IS_HARI_KERJA'];

			$set_aturan_lembur = $this->getSetAturanLembur($data_perlemburan[0]['TGL_LEMBUR'], $data_perlemburan[0]['STATUS_PEGAWAI'], $JUMLAH_JAM_PRESENSI_NUMERIC, $IS_HARI_KERJA, $data_perlemburan[0]['MPG_KODE']);

			$MIN_JAM_LEMBUR = $set_aturan_lembur['MIN_JAM_LEMBUR'];
			$MAX_JAM_LEMBUR = $set_aturan_lembur['MAX_JAM_LEMBUR'];
			$MAKS_BULAN_PENGAJUAN = $set_aturan_lembur['MAKS_BULAN_PENGAJUAN'];
			$MAX_JAM_LEMBUR_NUMERIC = $set_aturan_lembur['MAX_JAM_LEMBUR_NUMERIC'] == ''? 0 : $set_aturan_lembur['MAX_JAM_LEMBUR_NUMERIC'];
			$MIN_JAM_LEMBUR_NUMERIC = $set_aturan_lembur['MIN_JAM_LEMBUR_NUMERIC'] == ''? 0 : $set_aturan_lembur['MIN_JAM_LEMBUR_NUMERIC'];
			$ATURAN_PEMBULATAN_JAM = $set_aturan_lembur['ATURAN_PEMBULATAN_JAM'] == ''? 1 : $set_aturan_lembur['ATURAN_PEMBULATAN_JAM'];
			$PENGALI_LEMBUR_PERJAM = $set_aturan_lembur['PENGALI_LEMBUR_PERJAM'] == ''? 0 : $set_aturan_lembur['PENGALI_LEMBUR_PERJAM'];

			$list_kesalahanmu = '';

			//cek if setting min & max jam exist
			if(!$set_aturan_lembur['STATUS_RETURN']){
				if($JUMLAH_JAM_PRESENSI_NUMERIC == 0){
					
				}
				else{
					$list_kesalahanmu = 'Setting aturan jam lembur tidak ditemukan';
				}
			}
			//cek if setting min & max jam exist

			$set_aturan_nominal_lembur = $this->getSetAturanNominalLembur($data_perlemburan[0]['TGL_LEMBUR'], $data_perlemburan[0]['STATUS_PEGAWAI'], $data_perlemburan[0]['GOLONGAN'], $data_perlemburan[0]['MPG_KODE']);
			$NOMINAL_LEMBUR_PER_JAM = $set_aturan_nominal_lembur['NOMINAL_LEMBUR'] == ''?0 : $set_aturan_nominal_lembur['NOMINAL_LEMBUR'];
			$NOMINAL_UANG_MAKAN = $set_aturan_nominal_lembur['NOMINAL_UANG_MAKAN'] == ''?0 : $set_aturan_nominal_lembur['NOMINAL_UANG_MAKAN'];

			//cek if setting nominal exist
			if(!$set_aturan_nominal_lembur['STATUS_RETURN']){
				if($list_kesalahanmu == ''){
					$list_kesalahanmu = $set_aturan_nominal_lembur['MSG'];
				}
				else{
					$list_kesalahanmu .= ', '.$set_aturan_nominal_lembur['MSG'];
				}
			}
			//cek if setting nominal exist

			$data_simpan['TLP_ID'] = $post['idLembur'][$key];
			$data_simpan['id_user'] = $this->_userid;

			//ini dicomment karena sekarang ada aturan pembulatan keatas kebawah
			//jadi hanya jam, contoh : pembulatan kebawah 1jam57menit jadi 1jam
			// if($post['jamVerifMenit'][$key] == '' OR $post['jamVerifMenit'][$key] == 0){
			// 	$jml_verif_menit = 0;
			// }
			// else{   
			// 	$jml_verif_menit = round(($post['jamVerifMenit'][$key]/60), 2);
			// }
			if($ATURAN_PEMBULATAN_JAM == '1'){ //kebawah
				$TLP_JUMLAH_JAM_VERIF = $value;
			}
			else{ //pembulatan keatas
				$TLP_JUMLAH_JAM_VERIF = $value;
				if(!($post['jamVerifMenit'][$key] == '' OR $post['jamVerifMenit'][$key] == 0)){
					$TLP_JUMLAH_JAM_VERIF+=1;
				}
				
			}

			//cek if jumlah jam verif inputan tidak melebihi aturan
			
			if($set_aturan_lembur['STATUS_RETURN']){
				if($TLP_JUMLAH_JAM_VERIF > $MAX_JAM_LEMBUR_NUMERIC){
					if($list_kesalahanmu == ''){
						$list_kesalahanmu = 'jam verif melebihi jumlah aturan max jam verif';
					}
					else{
						$list_kesalahanmu .= ', jam verif melebihi jumlah aturan max jam verif';
					}
				}
			}
			$data_simpan['TLP_JUMLAH_JAM_VERIF'] = $TLP_JUMLAH_JAM_VERIF; 

			// dimatikan karena permintaan pak Amir, nominal dapat diubah manual sesuai kehendak admin 
			//cek nominal verif input !>= nominal di set aturan nominal
			// if($set_aturan_nominal_lembur['STATUS_RETURN']){
			// 	if($set_aturan_lembur['STATUS_RETURN']){	
			// 		if($data_perlemburan[0]['IS_DENGAN_MAKAN'] == '1'){
			// 			$PENGALI_NOMINAL_VERIF = $MAX_JAM_LEMBUR_NUMERIC * $PENGALI_LEMBUR_PERJAM;
			// 			$nominal_maksimal_boleh_verif = ($NOMINAL_LEMBUR_PER_JAM * $PENGALI_NOMINAL_VERIF)+$NOMINAL_UANG_MAKAN;
			// 		}
			// 		else{
			// 			$PENGALI_NOMINAL_VERIF = $MAX_JAM_LEMBUR_NUMERIC * $PENGALI_LEMBUR_PERJAM;
			// 			$nominal_maksimal_boleh_verif = $NOMINAL_LEMBUR_PER_JAM * $PENGALI_NOMINAL_VERIF;
			// 		}
			// 		if($post['nominalVerif'][$key]>$nominal_maksimal_boleh_verif){
			// 			if($list_kesalahanmu == ''){
			// 				$list_kesalahanmu = 'nominal verif melebihi aturan nominal';
			// 			}
			// 			else{
			// 				$list_kesalahanmu .= ', nominal verif melebihi aturan nominal';
			// 			}
			// 		}
			// 	}
			// }

			if(isset($post['nominalVerif'][$key])){
				$data_simpan['TLP_NOMINAL_VERIF'] = $post['nominalVerif'][$key];
			}
			else{
				if($set_aturan_lembur['STATUS_RETURN']){
					$JUMLAH_JAM_PENGALI_VERIF = $data_simpan['TLP_JUMLAH_JAM_VERIF'] * $PENGALI_LEMBUR_PERJAM;
				}
				else{
					$JUMLAH_JAM_PENGALI_VERIF = $data_simpan['TLP_JUMLAH_JAM_VERIF'];
				}

				if($data_perlemburan[0]['IS_DENGAN_MAKAN'] == '1'){
					$NOMINAL_VERIF = ($JUMLAH_JAM_PENGALI_VERIF * $NOMINAL_LEMBUR_PER_JAM)+$NOMINAL_UANG_MAKAN;
				}
				else{
					$NOMINAL_VERIF = $JUMLAH_JAM_PENGALI_VERIF * $NOMINAL_LEMBUR_PER_JAM;
				}
				$data_simpan['TLP_NOMINAL_VERIF'] = $NOMINAL_VERIF;
			}


			//if di TLP ada jamlembur, gunakan
			//jika tidak ada gunakan dari presensi
			if($data_perlemburan[0]['JAM_LEMBUR_NUMERIC'] != 0){
				$data_simpan['TLP_JUMLAH_JAM_LEMBUR'] = $data_perlemburan[0]['JAM_LEMBUR_NUMERIC'];
			}
			else{
				if($ATURAN_PEMBULATAN_JAM == 1){ //1kebawah, 2keatas
					if($data_perlemburan[0]['JML_JAM_PRESENSI_NUMERIC'] > 0 AND $data_perlemburan[0]['JML_JAM_PRESENSI_NUMERIC'] < 1){
						$data_simpan['TLP_JUMLAH_JAM_LEMBUR'] = 1;
					}
					else{
						$data_simpan['TLP_JUMLAH_JAM_LEMBUR'] = floor($data_perlemburan[0]['JML_JAM_PRESENSI_NUMERIC']);
					}
				}
				else{
					$data_simpan['TLP_JUMLAH_JAM_LEMBUR'] = ceil($data_perlemburan[0]['JML_JAM_PRESENSI_NUMERIC']);
				}
			}

			//if nominal lembur sudah ada
			//di TLP maka ambil dari TLP, 
			//jika belum ambil dari set aturan nominal lembur
			if($data_perlemburan[0]['TLP_NOMINAL_LEMBUR'] != ''){
				$data_simpan['TLP_NOMINAL_LEMBUR'] = $data_perlemburan[0]['TLP_NOMINAL_LEMBUR'];
			}
			else{
				if($data_perlemburan[0]['IS_DENGAN_MAKAN'] == '1'){
					if($set_aturan_lembur['STATUS_RETURN']){
						$NOMINAL_LEMBUR = ($data_simpan['TLP_JUMLAH_JAM_LEMBUR'] * $PENGALI_LEMBUR_PERJAM * $NOMINAL_LEMBUR_PER_JAM)+$NOMINAL_UANG_MAKAN;
					}
					else{
						$NOMINAL_LEMBUR = ($data_simpan['TLP_JUMLAH_JAM_LEMBUR'] * $NOMINAL_LEMBUR_PER_JAM)+$NOMINAL_UANG_MAKAN;
					}
				}
				else{
					if($set_aturan_lembur['STATUS_RETURN']){
						$NOMINAL_LEMBUR = $data_simpan['TLP_JUMLAH_JAM_LEMBUR'] * $PENGALI_LEMBUR_PERJAM * $NOMINAL_LEMBUR_PER_JAM;
					}
					else{
						$NOMINAL_LEMBUR = $data_simpan['TLP_JUMLAH_JAM_LEMBUR'] * $NOMINAL_LEMBUR_PER_JAM;
					}
				}
				$data_simpan['TLP_NOMINAL_LEMBUR'] = $NOMINAL_LEMBUR;
			}


			$data_simpan['TLP_IS_VERIF_SDM'] = '1';
			$data_simpan['TLP_KET_VERIF'] = $post['keteranganVerif'][$key];

			// if($data_simpan['TLP_JUMLAH_JAM_VERIF'] == 0){

			// }
			// elseif(){

			// }
		
			if($list_kesalahanmu == ''){
				$insertVerif = $this->trans_lembur_pegawai_model->simpanVerif($data_simpan);
				if(!$insertVerif){
					$list_kesalahanmu = 'Terjadi kesalahan saat input database';
				}
			}
			if($list_kesalahanmu != ''){
				$JUMLAH_JAM_LEMBUR_JAM = floor($data_simpan['TLP_JUMLAH_JAM_LEMBUR']);
				$menit_in_decimal =$data_simpan['TLP_JUMLAH_JAM_LEMBUR'] - $JUMLAH_JAM_LEMBUR_JAM;
				$JUMLAH_JAM_LEMBUR_MENIT = round($menit_in_decimal*60); 

				$JUMLAH_JAM_VERIF_JAM = floor($data_simpan['TLP_JUMLAH_JAM_VERIF']);
				$menit_in_decimal = $data_simpan['TLP_JUMLAH_JAM_VERIF'] - $JUMLAH_JAM_VERIF_JAM;
				$JUMLAH_JAM_VERIF_MENIT = round($menit_in_decimal*60);

				$NAMA = $data_perlemburan[0]['NAMA'];
				$NIP = $data_perlemburan[0]['MPG_NIP'];;
				$TGL_LEMBUR = $data_perlemburan[0]['TGL_LEMBUR'];
				$JAM_DIAJUKAN = $data_perlemburan[0]['JAM_DIAJUKAN'];
				$JAM_PRESENSI = $data_perlemburan[0]['JAM_PRESENSI'];
				$JUMLAH_JAM_PRESENSI = $data_perlemburan[0]['JML_JAM_PRESENSI'];
				// $JUMLAH_JAM_LEMBUR_JAM = ;
				// $JUMLAH_JAM_LEMBUR_MENIT = ;
				$NOMINAL_LEMBUR = $data_simpan['TLP_NOMINAL_LEMBUR'];
				// $JUMLAH_JAM_VERIF_JAM = ;
				// $JUMLAH_JAM_VERIF_MENIT = ;
				$NOMINAL_VERIF = $data_simpan['TLP_NOMINAL_VERIF'];
				$KETERANGAN_VERIF = $data_simpan['TLP_KET_VERIF'];
				// $MIN_JAM_LEMBUR = ;
				// $MAX_JAM_LEMBUR = ;
				// $MAKS_BULAN_PENGAJUAN = $MAKS_BULAN_PENGAJUAN;
				$KETERANGAN_GAGAL = $list_kesalahanmu;

				
				$tabel[] = array(
					'NAMA'=> $NAMA,
					'NIP'=> $NIP,
					'ID'=> $post['idLembur'][$key],
					'TGL_LEMBUR'=> $TGL_LEMBUR,
					'JAM_DIAJUKAN'=> $JAM_DIAJUKAN,
					'JAM_PRESENSI'=> $JAM_PRESENSI,
					'JUMLAH_JAM_PRESENSI'=> $JUMLAH_JAM_PRESENSI,
					'JUMLAH_JAM_LEMBUR_JAM'=> $JUMLAH_JAM_LEMBUR_JAM,
					'JUMLAH_JAM_LEMBUR_MENIT'=> $JUMLAH_JAM_LEMBUR_MENIT,
					'NOMINAL_LEMBUR'=> $NOMINAL_LEMBUR,
					'JUMLAH_JAM_VERIF_JAM'=> $JUMLAH_JAM_VERIF_JAM,
					'JUMLAH_JAM_VERIF_MENIT'=> $JUMLAH_JAM_VERIF_MENIT,
					'NOMINAL_VERIF'=> $NOMINAL_VERIF,
					'KETERANGAN_VERIF'=> $KETERANGAN_VERIF,
					'KETERANGAN_GAGAL'=> $KETERANGAN_GAGAL,
					'IS_DENGAN_MAKAN'=> $IS_DENGAN_MAKAN,
					'PENGALI_LEMBUR_PERJAM' => $PENGALI_LEMBUR_PERJAM,
					'NOMINAL_LEMBUR_PER_JAM' => $NOMINAL_LEMBUR_PER_JAM,
					'NOMINAL_UANG_MAKAN' => $NOMINAL_UANG_MAKAN,
				);

				// $tabel .= $this->trFuncForVerifLembur($NAMA, $NIP, $TGL_LEMBUR, $JAM_DIAJUKAN, $JAM_PRESENSI, $JUMLAH_JAM_PRESENSI, $JUMLAH_JAM_LEMBUR_JAM, $JUMLAH_JAM_LEMBUR_MENIT, $NOMINAL_LEMBUR, $JUMLAH_JAM_VERIF_JAM, $JUMLAH_JAM_VERIF_MENIT, $NOMINAL_VERIF, $KETERANGAN_VERIF, $KETERANGAN_GAGAL);
				$isAnyFailInput = TRUE;
			}
		}

		$data = array();
		if($TPLP_ID != ''){
			//$data = $this->trans_lembur_pegawai_model->getListLembur(FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, $TPLP_ID);
			$getPegawaiLemburByPengajuan = $this->getPegawaiLemburByPengajuan($TPLP_ID);
			$data = $getPegawaiLemburByPengajuan['data'];
		}

		if($isAnyFailInput){
			$return = array(
				'data'=>$tabel,
				'dataListLembur'=>$data,
				'isAnyFailInput'=>$isAnyFailInput
			);
		}
		else{
			$return = array(
				'data'=>$tabel,
				'dataListLembur'=>$data,
				'isAnyFailInput'=>$isAnyFailInput
			);
		}

		echo json_encode($return);
	}

	public function verifKeuangan()
	{
		$id_verif_keuangan = $this->input->post('id_verif_keuangan');
		$keterangan_verif = $this->input->post('keterangan_verif');
		$id_user = $this->_userid;

		$response = array(
			'status'=>FALSE,
			'data'=>array(),
			'msg'=>'Gagal Verif. Mohon ulangi proses verif.',
		);

		$isLemburVerif = $this->trans_lembur_pegawai_model->isLemburVerif($id_verif_keuangan);

		if($isLemburVerif){
			$verifikasi = $this->trans_lembur_pegawai_model->verifKeuangan($id_verif_keuangan, $keterangan_verif, $id_user);

			if($verifikasi){
				$detail_perlemburan = $this->getDetailPerlemburan(array($id_verif_keuangan),TRUE);
				$response['status'] = TRUE;
				if($detail_perlemburan['foundData']){
					$response['msg'] = 'Berhasil verifikasi.';
					$response['data'] = $detail_perlemburan['data'][0];
				}
				else{
					$response['msg'] = 'Mohon muat ulang halaman. Berhasil verif namun gagal memuat baris yang diupdate.';
				}
			}
		}
		else{
			$response['msg'] = 'GAGAL VERIF KEUANGAN. Lembur yang akan diverifikasi keuangan belum diverifikasi SDM.';
		}


		echo json_encode($response);
	}

	public function batalVerifKeuangan()
	{
		$id_verif_keuangan = $this->input->post('id_verif_keuangan');

		$response = array(
			'status'=>FALSE,
			'data'=>array(),
			'msg'=>'Gagal Verif. Mohon ulangi proses verif.',
		);

		$batalVerifikasi = $this->trans_lembur_pegawai_model->batalVerifKeuangan($id_verif_keuangan);

		if($batalVerifikasi){
			$detail_perlemburan = $this->getDetailPerlemburan(array($id_verif_keuangan),TRUE);
			$response['status'] = TRUE;
			if($detail_perlemburan['foundData']){
				$response['msg'] = 'Berhasil membatalkan verifikasi keuangan.';
				$response['data'] = $detail_perlemburan['data'][0];
			}
			else{
				$response['msg'] = 'Mohon muat ulang halaman. Berhasil verif namun gagal memuat baris yang diupdate.';
			}
		}


		echo json_encode($response);
	}

	public function batalVerifSDM()
	{
		$id_verif_sdm = $this->input->post('id_verif_sdm');

		$response = array(
			'status'=>FALSE,
			'data'=>array(),
			'msg'=>'Gagal Verif. Mohon ulangi proses verif.',
		);

		$user_id = $this->_userid;

		$batalVerifikasi = $this->trans_lembur_pegawai_model->batalVerifSDM($id_verif_sdm, $user_id);

		if($batalVerifikasi){
			$detail_perlemburan = $this->getDetailPerlemburan(array($id_verif_sdm),TRUE);
			$response['status'] = TRUE;
			if($detail_perlemburan['foundData']){
				$response['msg'] = 'Berhasil membatalkan verifikasi SDM.';
				$response['data'] = $detail_perlemburan['data'][0];
			}
			else{
				$response['msg'] = 'Mohon muat ulang halaman. Berhasil batal verif namun gagal memuat baris yang diupdate.';
			}
		}


		echo json_encode($response);
	}


	public function trFuncForVerifLembur($NAMA, $NIP, $TGL_LEMBUR, $JAM_DIAJUKAN, $JAM_PRESENSI, $JUMLAH_JAM_PRESENSI, $JUMLAH_JAM_LEMBUR_JAM, $JUMLAH_JAM_LEMBUR_MENIT, $NOMINAL_LEMBUR, $JUMLAH_JAM_VERIF_JAM, $JUMLAH_JAM_VERIF_MENIT, $NOMINAL_VERIF, $KETERANGAN_VERIF, $MIN_JAM_LEMBUR, $MAX_JAM_LEMBUR, $MAKS_BULAN_PENGAJUAN, $KETERANGAN_GAGAL)
	{
		$tr = '<tr>';
			if($KETERANGAN_GAGAL != ''){
				$tr = '<tr class="danger">';
			}

			$tabel .= 
				$tr.'
				<td>
				'.$NAMA.' ('.$NIP.')
				<input type="hidden" name="idLembur[]" value="'.$ID.'"/>			
				</td>
				<td>'.$TGL_LEMBUR.'</td>
				<td>'.$JAM_DIAJUKAN.'</td>
				<td>'.$JAM_PRESENSI.'</td>
				<td>'.$JUMLAH_JAM_PRESENSI.'</td>
				<td>'.$JUMLAH_JAM_LEMBUR_JAM.' JAM '.$JUMLAH_JAM_LEMBUR_MENIT.' MENIT</td>
				<td>
				'.$NOMINAL_LEMBUR.'
				</td>
				<td nowrap><input type="number" class="input_text_pendek" name="jamVerifJam[]" value="'.$JUMLAH_JAM_VERIF_JAM.'"/> JAM <input type="number" class="input_text_pendek" name="jamVerifMenit[]" value="'.$JUMLAH_JAM_VERIF_MENIT.'"/> MENIT</td>
				<td>
				<input type="hidden" class="input_text_panjang" name="nominalVerif[]" value="'.$NOMINAL_VERIF.'"/>
				'.$NOMINAL_VERIF.'
				</td>
				<td><textarea name="keteranganVerif[]">'.$KETERANGAN_VERIF.'</textarea></td>
				<td>'.$KETERANGAN_GAGAL.'</td>
				</tr>
				';

		return $tabel;
	}
	public function getTelaahTabel()
	{
		$unit = $this->input->post('unit');
		$bulan_pengajuan = $this->input->post('bulan_pengajuan');
		$expl_bulan_pengajuan = explode('-',$bulan_pengajuan);
		$bulan_bulan_pengajuan = $expl_bulan_pengajuan[0];
		$tahun_bulan_pengajuan = $expl_bulan_pengajuan[1];

		$jumlah_tgl = cal_days_in_month(CAL_GREGORIAN, $bulan_bulan_pengajuan, $tahun_bulan_pengajuan);

		$th_tgl_lembur = '';
		for ($i=1; $i <= $jumlah_tgl; $i++) { 
			$th_tgl_lembur .='<th>'.$i.'</th>';
		}
		$tbl = '
			<table id="tblTelaahLembur" class="table table-bordered">
			  <thead>
			  	<tr>
			  		<th rowspan="2">No</th>
			  		<th rowspan="2">Nama</th>
			  		<th rowspan="2">Nip</th>
			  		<th rowspan="2">Gol</th>
			  		<th colspan="'.$jumlah_tgl.'">Tanggal / Jumlah Kerja Lembur</th>
			  		<th colspan="2">Jumlah Jam</th>
			  		<th rowspan="2">Jumlah Makan Lembur</th>
			  		<th rowspan="2">Jumlah Kotor <br /> Rp</th>
			  		<th rowspan="2">PPH 5% <br /> Rp</th>
			  		<th rowspan="2">Jumlah Diterima <br /> Rp</th>
			  	</tr>
			  	<tr>
			  		'.$th_tgl_lembur.'
			  		<th>Hari Kerja</th>
			  		<th>Hari Libur</th>
			  	</tr>
			  	<tbody>';

		$data_telaah = $this->trans_lembur_pegawai_model->getTelaahTabel($unit, $bulan_pengajuan);
		$return = array(
			'status'=>TRUE,
			'msg'=>'Tidak ditemukan data telaah yang dicari',
			'data'=>'',
		);

		$grouped_data_telaah = array();
		foreach ($data_telaah as $key => $value) {
			$KODE_PEGAWAI_DB = $value['KODE_PEGAWAI'];
			if(!isset($grouped_data_telaah[$KODE_PEGAWAI_DB])){
				$grouped_data_telaah[$KODE_PEGAWAI_DB]['NAMA']= $value['NAMA'];
				$grouped_data_telaah[$KODE_PEGAWAI_DB]['NIP']= $value['NIP'];
				$grouped_data_telaah[$KODE_PEGAWAI_DB]['NAMA_GOLONGAN']= $value['NAMA_GOLONGAN'];
				$grouped_data_telaah[$KODE_PEGAWAI_DB]['PER_TGL_LEMBUR'][$value['HARI_LEMBUR_NOLEADINGZERO']] = floatval($value['JUMLAH_JAM_VERIF']);
				if($value['IS_HARI_KERJA'] == '1'){
					$grouped_data_telaah[$KODE_PEGAWAI_DB]['JML_JAM_HARI_KERJA'] = floatval($value['JUMLAH_JAM_VERIF']);
					$grouped_data_telaah[$KODE_PEGAWAI_DB]['JML_JAM_HARI_LIBUR'] = floatval(0);	
				}
				else{
					$grouped_data_telaah[$KODE_PEGAWAI_DB]['JML_JAM_HARI_KERJA'] = floatval(0);
					$grouped_data_telaah[$KODE_PEGAWAI_DB]['JML_JAM_HARI_LIBUR'] = floatval($value['JUMLAH_JAM_VERIF']);	
				}
				
				if($value['MAKAN_LEMBUR'] == '1' ){
					$grouped_data_telaah[$KODE_PEGAWAI_DB]['JUMLAH_MAKAN_LEMBUR'] = $value['MAKAN_LEMBUR'];	
				}
				else{
					$grouped_data_telaah[$KODE_PEGAWAI_DB]['JUMLAH_MAKAN_LEMBUR'] = 0;
				}
				$grouped_data_telaah[$KODE_PEGAWAI_DB]['JML_KOTOR_LEMBUR']= floatval($value['NOMINAL_TOTAL_VERIF']);
				//$grouped_data_telaah[$KODE_PEGAWAI_DB]['PPH_5_PERSEN']= floatval($value['JML_KOTOR_LEMBUR'])*5/100;
				/*$grouped_data_telaah[$KODE_PEGAWAI_DB]['JML_DITERIMA'] = $grouped_data_telaah[$KODE_PEGAWAI_DB]['JML_KOTOR_LEMBUR'] - $grouped_data_telaah[$KODE_PEGAWAI_DB]['PPH_5_PERSEN'];*/
				$grouped_data_telaah[$KODE_PEGAWAI_DB]['TGL_LEMBUR']= $value['TGL_LEMBUR'];
			}
			else{
				$grouped_data_telaah[$KODE_PEGAWAI_DB]['PER_TGL_LEMBUR'][$value['HARI_LEMBUR_NOLEADINGZERO']] = floatval($value['JUMLAH_JAM_VERIF']);
				if($value['IS_HARI_KERJA'] == '1'){
					$grouped_data_telaah[$KODE_PEGAWAI_DB]['JML_JAM_HARI_KERJA'] += floatval($value['JUMLAH_JAM_VERIF']);
					$grouped_data_telaah[$KODE_PEGAWAI_DB]['JML_JAM_HARI_LIBUR'] += floatval(0);	
				}
				else{
					$grouped_data_telaah[$KODE_PEGAWAI_DB]['JML_JAM_HARI_KERJA'] += floatval(0);
					$grouped_data_telaah[$KODE_PEGAWAI_DB]['JML_JAM_HARI_LIBUR'] += floatval($value['JUMLAH_JAM_VERIF']);	
				}
				
				if($value['MAKAN_LEMBUR'] == '1' ){
					$grouped_data_telaah[$KODE_PEGAWAI_DB]['JUMLAH_MAKAN_LEMBUR'] += $value['MAKAN_LEMBUR'];	
				}
				else{
					$grouped_data_telaah[$KODE_PEGAWAI_DB]['JUMLAH_MAKAN_LEMBUR'] += 0;
				}
				$grouped_data_telaah[$KODE_PEGAWAI_DB]['JML_KOTOR_LEMBUR'] += floatval($value['NOMINAL_TOTAL_VERIF']);
				//$grouped_data_telaah[$KODE_PEGAWAI_DB]['PPH_5_PERSEN'] = floatval($value['JML_KOTOR_LEMBUR'])*5/100;
				/*$grouped_data_telaah[$KODE_PEGAWAI_DB]['JML_DITERIMA'] = $grouped_data_telaah[$KODE_PEGAWAI_DB]['JML_KOTOR_LEMBUR'] - $grouped_data_telaah[$KODE_PEGAWAI_DB]['PPH_5_PERSEN'];*/
				$grouped_data_telaah[$KODE_PEGAWAI_DB]['TGL_LEMBUR'] = $value['TGL_LEMBUR'];
			}

			// $jumlah_jam_hari_kerja = 0;
			// $jumlah_jam_hari_libur = 0;
			// $data_pertgl = array();
			// for ($i=1; $i <= $jumlah_tgl; $i++) { 
			// 	if($bulan_bulan_pengajuan == $value['BULAN_LEMBUR'] AND $i == $value['HARI_LEMBUR_NOLEADINGZERO']){
			// 		[$i] =  $value['JUMLAH_JAM_VERIF'];
			// 		$float_jumlah_jam_verif = floatval($value['JUMLAH_JAM_VERIF']);
			// 		if($value['IS_HARI_KERJA'] == '1'){
			// 			$jumlah_jam_hari_kerja += $float_jumlah_jam_verif; 		
			// 		}
			// 		else{
			// 			$jumlah_jam_hari_libur += $float_jumlah_jam_verif; 
			// 		}
			// 	}
			// }
		}

		$no = 1;
		foreach ($grouped_data_telaah as $key => $value) {
			$tbl .='<tr>';
			$tbl .='<td>'.$no.'</td>';
			$no++;
			$tbl .='<td>'.$value['NAMA'].'</td>';
			$tbl .='<td>'.$value['NIP'].'</td>';
			$tbl .='<td>'.$value['NAMA_GOLONGAN'].'</td>';
			for ($i=1; $i <= $jumlah_tgl; $i++) {
				if(isset($value['PER_TGL_LEMBUR'][$i])){
					$tbl .='<td>'.$value['PER_TGL_LEMBUR'][$i].'</td>';
				}else{
					$tbl .='<td></td>';
				}
			}
			if($value['JML_JAM_HARI_KERJA'] != 0){
				$tbl .= '<td>'.$value['JML_JAM_HARI_KERJA'].'</td>';
			}
			else{
				$tbl .= '<td></td>';
			}
			if($value['JML_JAM_HARI_LIBUR'] != 0){
				$tbl .= '<td>'.$value['JML_JAM_HARI_LIBUR'].'</td>';
			}
			else{
				$tbl .= '<td></td>';
			}
			$tbl .= '<td>'.$value['JUMLAH_MAKAN_LEMBUR'].'</td>';
			$tbl .= '<td>'.$value['JML_KOTOR_LEMBUR'].'</td>';
			$pph_5_persen = floatval($value['JML_KOTOR_LEMBUR'])*5/100;
			$terima_bersih = floatval($value['JML_KOTOR_LEMBUR']) - $pph_5_persen;  
			$tbl .= '<td>'.$pph_5_persen.'</td>';
			$tbl .= '<td>'.$terima_bersih.'</td>';
			$tbl .='</tr>';	
		}

		$tbl .= '			  	</tbody>
			  </thead>
			</table>
		';

		if(!$grouped_data_telaah){
			$return = array(
				'status'=>TRUE,
				'msg'=>'Tidak ditemukan data telaah yang dicari',
				'data'=>$tbl,
			);
		}
		else{
			$return = array(
				'status'=>TRUE,
				'msg'=>'',
				'data'=>$tbl,
			);
		}
		echo json_encode($return);
	}
	public function exportExcel(){

		$unit_instalasi = $this->input->post('unit_instalasi');
		$bulan_pengajuan = $this->input->post('bulan_pengajuan');
		$expl_bulan_pengajuan = explode('-',$bulan_pengajuan);
		$bulan_bulan_pengajuan = $expl_bulan_pengajuan[0];
		$tahun_bulan_pengajuan = $expl_bulan_pengajuan[1];

		$jumlah_tgl = cal_days_in_month(CAL_GREGORIAN, $bulan_bulan_pengajuan, $tahun_bulan_pengajuan);

	    $response = array(
            'valid' => false,
            'data' => array(),
            'msg' => ''
        );

	    $data_telaah = $this->trans_lembur_pegawai_model->getTelaahTabel($unit_instalasi, $bulan_pengajuan);
	 	$grouped_data_telaah = array();
		foreach ($data_telaah as $key => $value) {
			$KODE_PEGAWAI_DB = $value['KODE_PEGAWAI'];
			if(!isset($grouped_data_telaah[$KODE_PEGAWAI_DB])){
				$grouped_data_telaah[$KODE_PEGAWAI_DB]['NAMA']= $value['NAMA'];
				$grouped_data_telaah[$KODE_PEGAWAI_DB]['NIP']= $value['NIP'];
				$grouped_data_telaah[$KODE_PEGAWAI_DB]['NAMA_GOLONGAN']= $value['NAMA_GOLONGAN'];
				$grouped_data_telaah[$KODE_PEGAWAI_DB]['PER_TGL_LEMBUR'][$value['HARI_LEMBUR_NOLEADINGZERO']] = floatval($value['JUMLAH_JAM_VERIF']);
				if($value['IS_HARI_KERJA'] == '1'){
					$grouped_data_telaah[$KODE_PEGAWAI_DB]['JML_JAM_HARI_KERJA'] = floatval($value['JUMLAH_JAM_VERIF']);
					$grouped_data_telaah[$KODE_PEGAWAI_DB]['JML_JAM_HARI_LIBUR'] = floatval(0);	
				}
				else{
					$grouped_data_telaah[$KODE_PEGAWAI_DB]['JML_JAM_HARI_KERJA'] = floatval(0);
					$grouped_data_telaah[$KODE_PEGAWAI_DB]['JML_JAM_HARI_LIBUR'] = floatval($value['JUMLAH_JAM_VERIF']);	
				}
				
				if($value['MAKAN_LEMBUR'] == '1' ){
					$grouped_data_telaah[$KODE_PEGAWAI_DB]['JUMLAH_MAKAN_LEMBUR'] = $value['MAKAN_LEMBUR'];	
				}
				else{
					$grouped_data_telaah[$KODE_PEGAWAI_DB]['JUMLAH_MAKAN_LEMBUR'] = 0;
				}
				$grouped_data_telaah[$KODE_PEGAWAI_DB]['JML_KOTOR_LEMBUR']= floatval($value['NOMINAL_TOTAL_VERIF']);
				$grouped_data_telaah[$KODE_PEGAWAI_DB]['TGL_LEMBUR']= $value['TGL_LEMBUR'];
			}
			else{
				$grouped_data_telaah[$KODE_PEGAWAI_DB]['PER_TGL_LEMBUR'][$value['HARI_LEMBUR_NOLEADINGZERO']] = floatval($value['JUMLAH_JAM_VERIF']);
				if($value['IS_HARI_KERJA'] == '1'){
					$grouped_data_telaah[$KODE_PEGAWAI_DB]['JML_JAM_HARI_KERJA'] += floatval($value['JUMLAH_JAM_VERIF']);
					$grouped_data_telaah[$KODE_PEGAWAI_DB]['JML_JAM_HARI_LIBUR'] += floatval(0);	
				}
				else{
					$grouped_data_telaah[$KODE_PEGAWAI_DB]['JML_JAM_HARI_KERJA'] += floatval(0);
					$grouped_data_telaah[$KODE_PEGAWAI_DB]['JML_JAM_HARI_LIBUR'] += floatval($value['JUMLAH_JAM_VERIF']);	
				}
				
				if($value['MAKAN_LEMBUR'] == '1' ){
					$grouped_data_telaah[$KODE_PEGAWAI_DB]['JUMLAH_MAKAN_LEMBUR'] += $value['MAKAN_LEMBUR'];	
				}
				else{
					$grouped_data_telaah[$KODE_PEGAWAI_DB]['JUMLAH_MAKAN_LEMBUR'] += 0;
				}
				$grouped_data_telaah[$KODE_PEGAWAI_DB]['JML_KOTOR_LEMBUR'] += floatval($value['NOMINAL_TOTAL_VERIF']);
				$grouped_data_telaah[$KODE_PEGAWAI_DB]['TGL_LEMBUR'] = $value['TGL_LEMBUR'];
			}

		}   

		$total_hari_kerja = 0;
		$total_hari_libur = 0;
		$total_jml_makan_lembur = 0;
		$total_kotor_lembur = 0;
		$total_pph_5_persen = 0;
		$total_jml_diterima = 0;

		if($grouped_data_telaah){
			$no = 0;
			foreach ($grouped_data_telaah as $key => $value) {
				$response['data'][$no] = array(
					 	($no+1),
						'NAMA'=> $value['NAMA'],
					 	'NIP'=>	$value['NIP'].' ',
						'NAMA_GOLONGAN'=> $value['NAMA_GOLONGAN'],
				);

				for ($i=1; $i <= $jumlah_tgl; $i++) {
					if(isset($value['PER_TGL_LEMBUR'][$i])){
						$response['data'][$no][$i] = $value['PER_TGL_LEMBUR'][$i];
					}else{
						$response['data'][$no][$i] = '';
					}
				}

				if($value['JML_JAM_HARI_KERJA'] != 0){
					$response['data'][$no]['JML_JAM_HARI_KERJA'] = $value['JML_JAM_HARI_KERJA'];
					$total_hari_kerja+=floatval($value['JML_JAM_HARI_KERJA']);
				}
				else{
					$response['data'][$no]['JML_JAM_HARI_KERJA'] = '';
				}

				if($value['JML_JAM_HARI_LIBUR'] != 0){
					$response['data'][$no]['JML_JAM_HARI_LIBUR'] = $value['JML_JAM_HARI_LIBUR'];
					$total_hari_libur+=floatval($value['JML_JAM_HARI_LIBUR']);
				}
				else{
					$response['data'][$no]['JML_JAM_HARI_LIBUR'] = '';
				}
				$response['data'][$no]['JUMLAH_MAKAN_LEMBUR'] = $value['JUMLAH_MAKAN_LEMBUR'];
				$total_jml_makan_lembur += floatval($value['JUMLAH_MAKAN_LEMBUR']);
				$response['data'][$no]['JML_KOTOR_LEMBUR'] = $value['JML_KOTOR_LEMBUR'];
				$total_kotor_lembur += floatval($value['JML_KOTOR_LEMBUR']);
				$pph_5_persen = floatval($value['JML_KOTOR_LEMBUR'])*5/100;
				$total_pph_5_persen += floatval($pph_5_persen);
				$terima_bersih = floatval($value['JML_KOTOR_LEMBUR']) - $pph_5_persen; 
				$response['data'][$no]['pph_5_persen'] = $pph_5_persen;
				$response['data'][$no]['terima_bersih'] = $terima_bersih;
				$total_jml_diterima+=floatval($terima_bersih);
				$response['data'][$no]['tanda_tangan'] = ($no+1).' ';
				$no++;
			}
		}
		else{
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
		}

//echo '<pre>'; var_dump($grouped_data_telaah); echo '</pre>'; die();
		$arrBulan = array(
             '01' => 'Januari',
             '02' => 'Februari',
             '03' => 'Maret',
             '04' => 'April',
             '05' => 'Mei',
             '06' => 'Juni',
             '07' => 'Juli',
             '08' => 'Agustus',
             '09' => 'September',
             '10' => 'Oktober',
             '11' => 'November',
             '12' => 'Desember'
             );
		$bulanText = '-';
		if (array_key_exists($bulan_bulan_pengajuan, $arrBulan)) {
		 $bulanText = $arrBulan[$bulan_bulan_pengajuan];
		}
		
		if ($unit_instalasi == "00") {
		 $namaUnit = 'Semua';
		} else {
		 $namaUnit = $this->trans_lembur_pegawai_model->getUnitText($unit_instalasi);
		}

		$this->load->library('excel');
        $filename = "TELAAHLEMBUR.xls";

		$array_cell_after_day = array(
			1=>'E',
			2=>'F',
			3=>'G',
			4=>'H',
			5=>'I',
			6=>'J',
			7=>'K',
			8=>'L',
			9=>'M',
			10=>'N',
			11=>'O',
			12=>'P',
			13=>'Q',
			14=>'R',
			15=>'S',
			16=>'T',
			17=>'U',
			18=>'V',
			19=>'W',
			20=>'X',
			21=>'Y',
			22=>'Z',
			23=>'AA',
			24=>'AB',
			25=>'AC',
			26=>'AD',
			27=>'AE',
			28=>'AF',
			29=>'AG',
			30=>'AH',
			31=>'AI',
			32=>'AJ',
			33=>'AK',
			34=>'AL',
			35=>'AM',
			36=>'AN',
			37=>'AO',
			38=>'AP',
			39=>'AQ',
			40=>'AR');

		$mp_koor_sdm = $this->trans_lembur_pegawai_model->getKabagSDM();

		$this->excel->getActiveSheet()->setCellValue('A1', "TELAAHAN\nUSUL LEMBUR ".$namaUnit)->mergeCells('A1:'.$array_cell_after_day[$jumlah_tgl+7].'4');
		$this->excel->getActiveSheet()->getStyle('A1')->getAlignment()->setWrapText(true);
		$this->excel->getActiveSheet()->setCellValue('A5', "KETENTUAN
			1. Hari maksimal 3 hari, 1 minggu maksimal 14 jam
			2. Dalam hal kerja lembur dilakukan pada hari libur, waktu kerja lembur dapat melebihi 3 jam sehari")->mergeCells('A5:'.$array_cell_after_day[$jumlah_tgl+7].'7');
		$this->excel->getActiveSheet()->getStyle('A5')->getAlignment()->setWrapText(true);
		$this->excel->getActiveSheet()->setCellValue('A8', 'PERMASALAHAN LEMBUR BULAN '.strtoupper($bulanText).' '. $tahun_bulan_pengajuan)->mergeCells('A8:'.$array_cell_after_day[$jumlah_tgl+7].'8');

        // $this->excel->getActiveSheet()->setCellValue('A1', 'TELAAHAN')->mergeCells('A1:'.$array_cell_after_day[$jumlah_tgl+7].'1');
        // $this->excel->getActiveSheet()->setCellValue('A2', 'Usul Lembur '.$namaUnit)->mergeCells('A2:'.$array_cell_after_day[$jumlah_tgl+7].'2');
        // $this->excel->getActiveSheet()->setCellValue('A5', 'KETENTUAN')->mergeCells('A5:'.$array_cell_after_day[$jumlah_tgl+7].'5');
        // $this->excel->getActiveSheet()->setCellValue('A6', '1. Hari maksimal 3 hari, 1 minggu maksimal 14 jam')->mergeCells('A6:'.$array_cell_after_day[$jumlah_tgl+7].'6');
        // $this->excel->getActiveSheet()->setCellValue('A7', '2. Dalam hal kerja lembur dilakukan pada hari libur, waktu kerja lembur dapat melebihi 3 jam sehari')->mergeCells('A7:'.$array_cell_after_day[$jumlah_tgl+7].'7');
        // $this->excel->getActiveSheet()->setCellValue('A8', 'PERMASALAHAN LEMBUR BULAN '.strtoupper($bulanText).' '. $tahun_bulan_pengajuan)->mergeCells('A8:'.$array_cell_after_day[$jumlah_tgl+7].'8');

        $this->excel->getActiveSheet()->setCellValue('A9', 'No.')->mergeCells('A9:A10');
        $this->excel->getActiveSheet()->setCellValue('B9', 'Nama')->mergeCells('B9:B10');
        $this->excel->getActiveSheet()->setCellValue('C9', 'Nip')->mergeCells('C9:C10');
        $this->excel->getActiveSheet()->setCellValue('D9', 'Gol')->mergeCells('D9:D10');
        $this->excel->getActiveSheet()->setCellValue('E9', 'Tanggal / Jumlah Kerja Lembur')->mergeCells('E9:'.$array_cell_after_day[$jumlah_tgl].'9');
        $this->excel->getActiveSheet()->setCellValue($array_cell_after_day[$jumlah_tgl+1].'9', 'Jumlah Jam')->mergeCells($array_cell_after_day[$jumlah_tgl+1].'9:'.$array_cell_after_day[$jumlah_tgl+2].'9');
        $this->excel->getActiveSheet()->setCellValue($array_cell_after_day[$jumlah_tgl+3].'9', "Jumlah\nMakan\nLembur")->mergeCells($array_cell_after_day[$jumlah_tgl+3].'9:'.$array_cell_after_day[$jumlah_tgl+3].'10');
        $this->excel->getActiveSheet()->getStyle($array_cell_after_day[$jumlah_tgl+3].'9')->getAlignment()->setWrapText(true);
        $this->excel->getActiveSheet()->setCellValue($array_cell_after_day[$jumlah_tgl+4].'9', "Jumlah\nKotor\nRp")->mergeCells($array_cell_after_day[$jumlah_tgl+4].'9:'.$array_cell_after_day[$jumlah_tgl+4].'10');
        $this->excel->getActiveSheet()->getStyle($array_cell_after_day[$jumlah_tgl+4].'9')->getAlignment()->setWrapText(true);
        $this->excel->getActiveSheet()->setCellValue($array_cell_after_day[$jumlah_tgl+5].'9', "PPH 5%\nRp")->mergeCells($array_cell_after_day[$jumlah_tgl+5].'9:'.$array_cell_after_day[$jumlah_tgl+5].'10');
        $this->excel->getActiveSheet()->getStyle($array_cell_after_day[$jumlah_tgl+5].'9')->getAlignment()->setWrapText(true);
        $this->excel->getActiveSheet()->setCellValue($array_cell_after_day[$jumlah_tgl+6].'9', "Jumlah Diterima\nRp")->mergeCells($array_cell_after_day[$jumlah_tgl+6].'9:'.$array_cell_after_day[$jumlah_tgl+6].'10');
		$this->excel->getActiveSheet()->getStyle($array_cell_after_day[$jumlah_tgl+6].'9')->getAlignment()->setWrapText(true);

        $this->excel->getActiveSheet()->setCellValue($array_cell_after_day[$jumlah_tgl+7].'9', 'Tanda Tangan')->mergeCells($array_cell_after_day[$jumlah_tgl+7].'9:'.$array_cell_after_day[$jumlah_tgl+7].'10');
        $this->excel->getActiveSheet()->getStyle($array_cell_after_day[$jumlah_tgl+7].'9')->getAlignment()->setWrapText(true);
        
        foreach ($response['data'] as $key => $value) {
        	for ($i=1; $i <= $jumlah_tgl; $i++) {
        		$this->excel->getActiveSheet()->setCellValue($array_cell_after_day[$i].'10', $i);
        		$this->excel->getActiveSheet()->getColumnDimension($array_cell_after_day[$i])->setWidth(5);
        	}
        }

        $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(30);
        $this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(4);
        $this->excel->getActiveSheet()->getColumnDimension('AP')->setWidth(30);

        $this->excel->getActiveSheet()->setCellValue($array_cell_after_day[$jumlah_tgl+1].'10', 'Hari Kerja');
        $this->excel->getActiveSheet()->setCellValue($array_cell_after_day[$jumlah_tgl+2].'10', 'Hari Libur');

        $this->excel->getActiveSheet()
		->getStyle('A11:'.$array_cell_after_day[$jumlah_tgl+7].'11')
		->applyFromArray(
		    array(
		        'fill' => array(
		            'type' => PHPExcel_Style_Fill::FILL_SOLID,
		            'color' => array('rgb' => 'a2cc99')
		        )
		    )
		);

		$this->excel->getActiveSheet()->setCellValue('A11', '1');
        $this->excel->getActiveSheet()->setCellValue('B11', '2');
        $this->excel->getActiveSheet()->setCellValue('C11', '3');
        $this->excel->getActiveSheet()->setCellValue('D11', '4');
        $this->excel->getActiveSheet()->setCellValue('E11', '5')->mergeCells('E11:'.$array_cell_after_day[$jumlah_tgl].'11');
        $this->excel->getActiveSheet()->setCellValue($array_cell_after_day[$jumlah_tgl+1].'11', '6');
        $this->excel->getActiveSheet()->setCellValue($array_cell_after_day[$jumlah_tgl+2].'11', '7');
        $this->excel->getActiveSheet()->setCellValue($array_cell_after_day[$jumlah_tgl+3].'11', '8');
        $this->excel->getActiveSheet()->setCellValue($array_cell_after_day[$jumlah_tgl+4].'11', '9');
        $this->excel->getActiveSheet()->setCellValue($array_cell_after_day[$jumlah_tgl+5].'11', '10');
        $this->excel->getActiveSheet()->setCellValue($array_cell_after_day[$jumlah_tgl+6].'11', '11');
        $this->excel->getActiveSheet()->setCellValue($array_cell_after_day[$jumlah_tgl+7].'11', '12');

        $this->excel->getActiveSheet()->fromArray($response['data'], NULL, 'A12');

        $this->excel->getActiveSheet()->getStyle('A1:'.$array_cell_after_day[$jumlah_tgl+7].'1')->getFont()->setBold(true);
        $this->excel->getActiveSheet()->getStyle('A8:'.$array_cell_after_day[$jumlah_tgl+7].'8')->getFont()->setBold(true);
        $this->excel->getActiveSheet()->getStyle('A9:'.$array_cell_after_day[$jumlah_tgl+7].'10')->getFont()->setBold(true);

        foreach(range('A9',$array_cell_after_day[$jumlah_tgl+7].'11') as $columnID) {
            $this->excel->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }

		$number_of_data = count($response['data']);
		$rowTotal = 12 + floatval($number_of_data);
		$rowTotalRow = $rowTotal+3;
		$rowTotalRow1 = $rowTotal+4;
		$rowTotalRow2 = $rowTotal+5;
		$rowTotalRow3 = $rowTotal+6;
		$rowTotalRow4 = $rowTotal+7;
		$rowTotalRow5 = $rowTotal+8;
		$rowTotalRow6 = $rowTotal+9;
		$rowTotalRow7 = $rowTotal+10;
		$rowTotalRow8 = $rowTotal+11;
		$rowTotalRow9 = $rowTotal+12;
		$rowTotalRow10 = $rowTotal+13;
		$rowTotalRow11 = $rowTotal+14;
		$rowTotalRow12 = $rowTotal+15;
		$rowTotalRow13 = $rowTotal+16;
		$rowTotalRow14 = $rowTotal+17;
		$rowTotalRow15 = $rowTotal+18;
		$rowTotalRow16 = $rowTotal+19;
		$rowTotalRow17 = $rowTotal+20;

		$this->excel->getActiveSheet()->setCellValue($array_cell_after_day[$jumlah_tgl+1]."$rowTotalRow", $total_hari_kerja);
		$this->excel->getActiveSheet()->setCellValue($array_cell_after_day[$jumlah_tgl+2]."$rowTotalRow", $total_hari_libur);
		$this->excel->getActiveSheet()->setCellValue($array_cell_after_day[$jumlah_tgl+3]."$rowTotalRow", $total_jml_makan_lembur);
		$this->excel->getActiveSheet()->setCellValue($array_cell_after_day[$jumlah_tgl+4]."$rowTotalRow", $total_kotor_lembur);
		$this->excel->getActiveSheet()->setCellValue($array_cell_after_day[$jumlah_tgl+5]."$rowTotalRow", $total_pph_5_persen);
		$this->excel->getActiveSheet()->setCellValue($array_cell_after_day[$jumlah_tgl+6]."$rowTotalRow", $total_jml_diterima);

		$this->excel->getActiveSheet()->getStyle('A9:'.$array_cell_after_day[$jumlah_tgl+7]."$rowTotalRow")->applyFromArray(array(
				'borders' => array(
				  'allborders' => array(
				      'style' => PHPExcel_Style_Border::BORDER_THIN
				  )
				)
		  	)
		);

		$this->excel->getActiveSheet()->mergeCells('A'."$rowTotalRow1".':'.$array_cell_after_day[$jumlah_tgl+7]."$rowTotalRow2");

		$this->excel->getActiveSheet()->setCellValue('A'.$rowTotalRow3, "1. Pekerjaan lembur sebaiknya dikerjakan pada keadaan yang sangat mendesak yang sifatnya tidak rutin
			2. Apakah lembur terus menerus tidak menjadi kelelahan dan produktif hasilnya")->mergeCells('A'.$rowTotalRow3.':'.$array_cell_after_day[$jumlah_tgl]."$rowTotalRow4");
		$this->excel->getActiveSheet()->getStyle('A'.$rowTotalRow3)->getAlignment()->setWrapText(true);

		$this->excel->getActiveSheet()->setCellValue($array_cell_after_day[$jumlah_tgl+4].$rowTotalRow3, "Koordinator Bagian SDM")->mergeCells($array_cell_after_day[$jumlah_tgl+4].$rowTotalRow3.':'.$array_cell_after_day[$jumlah_tgl+6]."$rowTotalRow3");
		$this->excel->getActiveSheet()->getStyle($array_cell_after_day[$jumlah_tgl+4].$rowTotalRow3)->getAlignment()->setWrapText(true);
		$this->excel->getActiveSheet()->getStyle($array_cell_after_day[$jumlah_tgl+4].$rowTotalRow3)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

		$this->excel->getActiveSheet()->mergeCells($array_cell_after_day[$jumlah_tgl+4].$rowTotalRow4.':'.$array_cell_after_day[$jumlah_tgl+6]."$rowTotalRow7");

		$this->excel->getActiveSheet()->setCellValue($array_cell_after_day[$jumlah_tgl+4]."$rowTotalRow8", $mp_koor_sdm['NAMA'])->mergeCells($array_cell_after_day[$jumlah_tgl+4].$rowTotalRow8.':'.$array_cell_after_day[$jumlah_tgl+6]."$rowTotalRow8");
		$this->excel->getActiveSheet()->setCellValue($array_cell_after_day[$jumlah_tgl+4]."$rowTotalRow9", 'NIP : '.$mp_koor_sdm['NIP'])->mergeCells($array_cell_after_day[$jumlah_tgl+4].$rowTotalRow9.':'.$array_cell_after_day[$jumlah_tgl+6]."$rowTotalRow9");
		$this->excel->getActiveSheet()->setCellValue("C"."$rowTotalRow8", 'Keterangan :');
		$this->excel->getActiveSheet()->setCellValue('D'."$rowTotalRow9", 'Uang Lembur')->mergeCells('D'.$rowTotalRow9.':L'."$rowTotalRow9");
		$this->excel->getActiveSheet()->setCellValue('D'."$rowTotalRow10", 'Golongan I   : Rp. 13.000,-')->mergeCells('D'.$rowTotalRow10.':L'."$rowTotalRow10");
		$this->excel->getActiveSheet()->setCellValue('D'."$rowTotalRow11", 'Golongan II  : Rp. 17.000,-')->mergeCells('D'.$rowTotalRow11.':L'."$rowTotalRow11");
		$this->excel->getActiveSheet()->setCellValue('D'."$rowTotalRow12", 'Golongan III : Rp. 20.000,-')->mergeCells('D'.$rowTotalRow12.':L'."$rowTotalRow12");
		$this->excel->getActiveSheet()->setCellValue('D'."$rowTotalRow13", 'Golongan IV  : Rp. 25.000,-')->mergeCells('D'.$rowTotalRow13.':L'."$rowTotalRow13");

		$this->excel->getActiveSheet()->setCellValue('N'."$rowTotalRow9", 'Uang Makan Lembur')->mergeCells('N'.$rowTotalRow9.':V'."$rowTotalRow9");
		$this->excel->getActiveSheet()->setCellValue('N'."$rowTotalRow10", 'Golongan I dan II   : Rp. 35.000,-')->mergeCells('N'.$rowTotalRow10.':V'."$rowTotalRow10");
		$this->excel->getActiveSheet()->setCellValue('N'."$rowTotalRow11", 'Golongan III : Rp. 37.000,-')->mergeCells('N'.$rowTotalRow11.':V'."$rowTotalRow11");
		$this->excel->getActiveSheet()->setCellValue('N'."$rowTotalRow12", 'Golongan IV  : Rp. 41.000,-')->mergeCells('N'.$rowTotalRow12.':V'."$rowTotalRow12");

	    $this->excel->getActiveSheet()
		->getStyle('A'."$rowTotalRow".':'.$array_cell_after_day[$jumlah_tgl+7]."$rowTotalRow")
		->applyFromArray(
		    array(
		        'fill' => array(
		            'type' => PHPExcel_Style_Fill::FILL_SOLID,
		            'color' => array('rgb' => 'a2cc99')
		        )
		    )
		);

		//$this->excel->getActiveSheet()->mergeCells('A1:'.$array_cell_after_day[$jumlah_tgl+7].'8');

        $allign = 'LEFT';

        for($i=1; $i<=$number_of_data; $i++){
        	$row = 12;
        	$cell = 'AP'.$row;
        	if($allign === 'LEFT'){
        		$this->excel->getActiveSheet()->getStyle($cell)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
        		$allign = 'CENTER';
        	}
        	else{
        		$this->excel->getActiveSheet()->getStyle($cell)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        		$allign = 'LEFT';	
        	}
        	$row++;
        }
        
        $this->excel->getActiveSheet()->getStyle('A1:'.$array_cell_after_day[$jumlah_tgl+7].'3')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $this->excel->getActiveSheet()->getStyle('A9:'.$array_cell_after_day[$jumlah_tgl+7].'11')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

        header('Set-Cookie: fileDownload=true; path=/');
        header('Content-Type:   application/vnd.ms-excel; charset=utf-8'); //mime type
        header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
        header('Cache-Control: max-age=0'); //no cache
        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
        $objWriter->save('php://output');
	}

	public function previewListTelaahLembur()
	{
		$unit_instalasi = $this->input->get('unit_instalasi');
		$bulan_pengajuan = $this->input->get('bulan_pengajuan');
		$expl_bulan_pengajuan = explode('-',$bulan_pengajuan);
		$bulan_bulan_pengajuan = $expl_bulan_pengajuan[0];
		$tahun_bulan_pengajuan = $expl_bulan_pengajuan[1];

		$jumlah_tgl = cal_days_in_month(CAL_GREGORIAN, $bulan_bulan_pengajuan, $tahun_bulan_pengajuan);

	    $response = array(
            'valid' => false,
            'data' => array(),
            'msg' => ''
        );

	    $data_telaah = $this->trans_lembur_pegawai_model->getTelaahTabel($unit_instalasi, $bulan_pengajuan);
	 	$grouped_data_telaah = array();
		foreach ($data_telaah as $key => $value) {
			$KODE_PEGAWAI_DB = $value['KODE_PEGAWAI'];
			if(!isset($grouped_data_telaah[$KODE_PEGAWAI_DB])){
				$grouped_data_telaah[$KODE_PEGAWAI_DB]['NAMA']= $value['NAMA'];
				$grouped_data_telaah[$KODE_PEGAWAI_DB]['NIP']= $value['NIP'];
				$grouped_data_telaah[$KODE_PEGAWAI_DB]['NAMA_GOLONGAN']= $value['NAMA_GOLONGAN'];
				$grouped_data_telaah[$KODE_PEGAWAI_DB]['PER_TGL_LEMBUR'][$value['HARI_LEMBUR_NOLEADINGZERO']] = floatval($value['JUMLAH_JAM_VERIF']);
				if($value['IS_HARI_KERJA'] == '1'){
					$grouped_data_telaah[$KODE_PEGAWAI_DB]['JML_JAM_HARI_KERJA'] = floatval($value['JUMLAH_JAM_VERIF']);
					$grouped_data_telaah[$KODE_PEGAWAI_DB]['JML_JAM_HARI_LIBUR'] = floatval(0);	
				}
				else{
					$grouped_data_telaah[$KODE_PEGAWAI_DB]['JML_JAM_HARI_KERJA'] = floatval(0);
					$grouped_data_telaah[$KODE_PEGAWAI_DB]['JML_JAM_HARI_LIBUR'] = floatval($value['JUMLAH_JAM_VERIF']);	
				}
				
				if($value['MAKAN_LEMBUR'] == '1' ){
					$grouped_data_telaah[$KODE_PEGAWAI_DB]['JUMLAH_MAKAN_LEMBUR'] = $value['MAKAN_LEMBUR'];	
				}
				else{
					$grouped_data_telaah[$KODE_PEGAWAI_DB]['JUMLAH_MAKAN_LEMBUR'] = 0;
				}
				$grouped_data_telaah[$KODE_PEGAWAI_DB]['JML_KOTOR_LEMBUR']= floatval($value['NOMINAL_TOTAL_VERIF']);
				$grouped_data_telaah[$KODE_PEGAWAI_DB]['TGL_LEMBUR']= $value['TGL_LEMBUR'];
			}
			else{
				$grouped_data_telaah[$KODE_PEGAWAI_DB]['PER_TGL_LEMBUR'][$value['HARI_LEMBUR_NOLEADINGZERO']] = floatval($value['JUMLAH_JAM_VERIF']);
				if($value['IS_HARI_KERJA'] == '1'){
					$grouped_data_telaah[$KODE_PEGAWAI_DB]['JML_JAM_HARI_KERJA'] += floatval($value['JUMLAH_JAM_VERIF']);
					$grouped_data_telaah[$KODE_PEGAWAI_DB]['JML_JAM_HARI_LIBUR'] += floatval(0);	
				}
				else{
					$grouped_data_telaah[$KODE_PEGAWAI_DB]['JML_JAM_HARI_KERJA'] += floatval(0);
					$grouped_data_telaah[$KODE_PEGAWAI_DB]['JML_JAM_HARI_LIBUR'] += floatval($value['JUMLAH_JAM_VERIF']);	
				}
				
				if($value['MAKAN_LEMBUR'] == '1' ){
					$grouped_data_telaah[$KODE_PEGAWAI_DB]['JUMLAH_MAKAN_LEMBUR'] += $value['MAKAN_LEMBUR'];	
				}
				else{
					$grouped_data_telaah[$KODE_PEGAWAI_DB]['JUMLAH_MAKAN_LEMBUR'] += 0;
				}
				$grouped_data_telaah[$KODE_PEGAWAI_DB]['JML_KOTOR_LEMBUR'] += floatval($value['NOMINAL_TOTAL_VERIF']);
				$grouped_data_telaah[$KODE_PEGAWAI_DB]['TGL_LEMBUR'] = $value['TGL_LEMBUR'];
			}

		}   

		$total_hari_kerja = 0;
		$total_hari_libur = 0;
		$total_jml_makan_lembur = 0;
		$total_kotor_lembur = 0;
		$total_pph_5_persen = 0;
		$total_jml_diterima = 0;

		if($grouped_data_telaah){
			$no = 0;
			foreach ($grouped_data_telaah as $key => $value) {
				$response['data'][$no] = array(
					 	($no+1),
						'NAMA'=> $value['NAMA'],
					 	'NIP'=>	$value['NIP'].' ',
						'NAMA_GOLONGAN'=> $value['NAMA_GOLONGAN'],
				);

				for ($i=1; $i <= $jumlah_tgl; $i++) {
					if(isset($value['PER_TGL_LEMBUR'][$i])){
						$response['data'][$no][$i] = $value['PER_TGL_LEMBUR'][$i];
					}else{
						$response['data'][$no][$i] = '';
					}
				}

				if($value['JML_JAM_HARI_KERJA'] != 0){
					$response['data'][$no]['JML_JAM_HARI_KERJA'] = $value['JML_JAM_HARI_KERJA'];
					$total_hari_kerja+=floatval($value['JML_JAM_HARI_KERJA']);
				}
				else{
					$response['data'][$no]['JML_JAM_HARI_KERJA'] = '';
				}

				if($value['JML_JAM_HARI_LIBUR'] != 0){
					$response['data'][$no]['JML_JAM_HARI_LIBUR'] = $value['JML_JAM_HARI_LIBUR'];
					$total_hari_libur+=floatval($value['JML_JAM_HARI_LIBUR']);
				}
				else{
					$response['data'][$no]['JML_JAM_HARI_LIBUR'] = '';
				}
				$response['data'][$no]['JUMLAH_MAKAN_LEMBUR'] = $value['JUMLAH_MAKAN_LEMBUR'];
				$total_jml_makan_lembur += floatval($value['JUMLAH_MAKAN_LEMBUR']);
				$response['data'][$no]['JML_KOTOR_LEMBUR'] = $value['JML_KOTOR_LEMBUR'];
				$total_kotor_lembur += floatval($value['JML_KOTOR_LEMBUR']);
				$pph_5_persen = floatval($value['JML_KOTOR_LEMBUR'])*5/100;
				$total_pph_5_persen += floatval($pph_5_persen);
				$terima_bersih = floatval($value['JML_KOTOR_LEMBUR']) - $pph_5_persen; 
				$response['data'][$no]['pph_5_persen'] = $pph_5_persen;
				$response['data'][$no]['terima_bersih'] = $terima_bersih;
				$total_jml_diterima+=floatval($terima_bersih);
				$response['data'][$no]['tanda_tangan'] = ($no+1).' ';
				$no++;
			}
		}
		else{
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
		}

//echo '<pre>'; var_dump($grouped_data_telaah); echo '</pre>'; die();
		$arrBulan = array(
             '01' => 'Januari',
             '02' => 'Februari',
             '03' => 'Maret',
             '04' => 'April',
             '05' => 'Mei',
             '06' => 'Juni',
             '07' => 'Juli',
             '08' => 'Agustus',
             '09' => 'September',
             '10' => 'Oktober',
             '11' => 'November',
             '12' => 'Desember'
             );
		$bulanText = '-';
		if (array_key_exists($bulan_bulan_pengajuan, $arrBulan)) {
		 $bulanText = $arrBulan[$bulan_bulan_pengajuan];
		}
		
		if ($unit_instalasi == "00") {
		 $nama_unit = 'Semua';
		} else {
		 $nama_unit = $this->trans_lembur_pegawai_model->getUnitText($unit_instalasi);
		}
		$mp_koor_sdm = $this->trans_lembur_pegawai_model->getKabagSDM();

		$response['nama_unit'] = $nama_unit;
		$response['bulan_pengajuan']= strtoupper($bulanText).' '. $tahun_bulan_pengajuan;
		$response['mp_koor_sdm'] = $mp_koor_sdm;

		$response['jumlah_tgl'] = cal_days_in_month(CAL_GREGORIAN, $bulan_bulan_pengajuan, $tahun_bulan_pengajuan);

		$th_tgl_lembur = '';
		for ($i=1; $i <= $jumlah_tgl; $i++) { 
			$th_tgl_lembur .='<th>'.$i.'</th>';
		}
		$response['th_tgl_lembur'] = $th_tgl_lembur;
//echo '<pre>'; var_dump($response); echo '</pre>'; die();
		$this->load->view('sdm/view_pdf_telaah_lembur', $response);
	}
}
