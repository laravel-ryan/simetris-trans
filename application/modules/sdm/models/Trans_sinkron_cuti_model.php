<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Trans_sinkron_cuti_model extends MY_Model {
	public $userSupervisorCuti;
	public function __construct() {
		parent::__construct();
		$this->load->model(array('sdm/trans_approval_cuti_model', 'sdm/trans_pengajuan_cuti_model'));

		$this->userSupervisorCuti = explode("|", USER_SUPERVISOR_CUTI);
	}

	function validDate($date, $format = 'Y-m-d') {
		$d = DateTime::createFromFormat($format, $date);
		// Check if the date is valid and matches the format
		return $d && $d->format($format) === $date;
	}

	function isWorkingDay($date) {
		// Mengubah string tanggal menjadi objek DateTime
		$dateTime = new DateTime($date);
		
		// Mendapatkan hari dalam bentuk angka (1 = Senin, 7 = Minggu)
		$dayOfWeek = $dateTime->format('N');
		
		// Mengembalikan true jika hari kerja (Senin hingga Jumat), false jika Sabtu atau Minggu
		return $dayOfWeek < 6;
	}

	function generateDateRange($startDate, $endDate) {
		$dates = array();
		$currentDate = strtotime($startDate);
		$endDate = strtotime($endDate);

		while ($currentDate <= $endDate) {
			$dates[] = date('Y-m-d', $currentDate);
			$currentDate = strtotime('+1 day', $currentDate);
		}

		return $dates;
	}

	function generateDateRangeWorkDay($startDate, $endDate) {
		$dates = array();
		$currentDate = strtotime($startDate);
		$endDate = strtotime($endDate);

		while ($currentDate <= $endDate) {
			// Mengubah timestamp menjadi objek DateTime
			$dateTime = new DateTime(date('Y-m-d', $currentDate));
			
			// Mendapatkan hari dalam bentuk angka (1 = Senin, 7 = Minggu)
			$dayOfWeek = $dateTime->format('N');
			
			// Menambahkan tanggal ke array jika hari kerja (Senin hingga Jumat)
			if ($dayOfWeek < 6) {
				$dates[] = $dateTime->format('Y-m-d');
			}
			
			// Menambahkan satu hari ke tanggal saat ini
			$currentDate = strtotime('+1 day', $currentDate);
		}

		return $dates;
	}

	function countWorkingDays($startDate, $endDate) {
		$start = new DateTime($startDate);
		$end = new DateTime($endDate);
		$end->modify('+1 day'); // Tambahkan satu hari untuk menyertakan tanggal akhir

		$interval = new DateInterval('P1D');
		$dateRange = new DatePeriod($start, $interval, $end);

		$workingDays = 0;

		foreach ($dateRange as $date) {
			$dayOfWeek = $date->format('N');
			// Hitung hanya hari kerja (Senin hingga Jumat)
			if ($dayOfWeek < 6) {
				$workingDays++;
			}
		}

		return $workingDays;
	}

	public function getExistCuti($params = array()) {
		$key = $params['file_cuti'];
		$kodePegawai = $params['kodePegawai'];

		$this->db->where('MST_PEGAWAI_MPG_KODE', $kodePegawai);
		$this->db->where("TRUNC(TUC_TGL_MULAI) = TO_DATE('{$params['mulai_cuti']}', 'YYYY-MM-DD')");
		$this->db->where("TRUNC(TUC_TGL_SELESAI) = TO_DATE('{$params['selesai_cuti']}', 'YYYY-MM-DD')");
		// $this->db->where('TUC_NAMA_FILE', $key);
		$this->db->order_by('TUC_ID', 'DESC');
		$query = $this->db->get('TRANS_USULAN_CUTI');

		if($query->num_rows() > 0) {
			return $query->row_array();
		} else {
			return false;
		}
	}

	public function dbGetArrStatusAbsen() {
		$arrStatusAbsen = $this->db->query("
			SELECT 
				RSA.RSA_KODE AS KODE_STATUS_ABSEN
				,RSA.RSA_NAMA AS NAMA_STATUS_ABSEN
				,RJC.RJC_KODE AS KODE_JENIS_CUTI
			FROM REF_STATUS_ABSEN RSA
			LEFT JOIN REF_JENIS_CUTI RJC ON RJC.REF_STATUS_ABSEN_RSA_KODE = RSA.RSA_KODE
			WHERE RSA_ISAKTIF = '1'
				AND RSA.RSA_IS_CUTI = '1'
				AND RJC.RJC_KODE != '09' -- cuti sakit covid
			ORDER BY RJC.RJC_KODE
		")->result_array();

		return $arrStatusAbsen;
	}

	public function dbGetDataCuti($arrParams = array()) {
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => "Parameter yang dikirim tidak valid!",
		);

		try {
			$params = $arrParams['data'];	// data cuti dari API
			$filter = $arrParams['filter'];	// filter

			$filterPegawai = $filter['pegawai'];
			$filterJenisCuti = $filter['jenisCuti'];
			$filterStatusDisetujui = $filter['statusDisetujui'];

			// respon dari API
			// $dataCuti = array(
			// 	'nama' => '',
			// 	'nip_baru' => '',
			// 	'tahun' => '',
			// 	'bulan' => '',
			// 	'lama_cuti' => '',
			// 	'mulai_cuti' => '',
			// 	'selesai_cuti' => '',
			// 	'alasan' => '',
			// 	'jns_cuti' => '',
			// 	'file_cuti' => ''
			// );

			// kode jenis cuti ropeg
			// 401010100 - Cuti Tahunan
			// 401010200 - Cuti Sakit
			// 401010300 - Cuti Melahirkan
			// 401010400 - Cuti Besar
			// 401010500 - Cuti Karena Alasan Penting
			// 401010600 - Cuti di Luar Tanggungan Negara (CLTN)

			$arrStatusAbsen = $this->dbGetArrStatusAbsen();
			$arrColNamaCuti = array_column($arrStatusAbsen, 'NAMA_STATUS_ABSEN');

			$arrData = array();
			foreach($params as $key => $row) {
				$namaFile = $row['file_cuti']?? '';

				if(empty($namaFile)) {
					$response['msg'] = "Nama file tidak boleh kosong!";
					return $response;

				}

				if(empty($row['nip_baru'])) {
					$response['msg'] = "NIP tidak boleh kosong!";
					return $response;

				}

				// get data pegawai by nip
				$nip = $row['nip_baru'];
				$dataPegawai = $this->dbGetPegawaiNipByParams(array('nip' => $nip, 'return' => 'object'));

				if(!$dataPegawai) {
					// $response['msg'] = "Data pegawai dengan NIP {$nip} tidak ditemukan!";
					// return $response;
					continue;

				}

				if(empty($row['mulai_cuti'])) {
					$response['msg'] = "Tanggal mulai cuti tidak boleh kosong!";
					return $response;

				}

				if(empty($row['selesai_cuti'])) {
					$response['msg'] = "Tanggal selesai cuti tidak boleh kosong!";
					return $response;

				}

				if(!$this->validDate($row['mulai_cuti'])) {
					$response['msg'] = "Format tanggal mulai cuti tidak valid!";
					return $response;

				}

				if(!$this->validDate($row['selesai_cuti'])) {
					$response['msg'] = "Format tanggal selesai cuti tidak valid!";
					return $response;
				}

				$kodeStatusAbsen = '';
				$keywordNamaCuti = '';
				foreach($arrColNamaCuti as $i => $namaCuti) {
					$keywordNamaCuti = trim(strtolower(str_replace(array('cuti', 'alasan', 'di luar tanggungan'), '', strtolower($namaCuti))));

					if(strpos(strtolower($row['jns_cuti']), $keywordNamaCuti) !== false) {
						$kodeStatusAbsen = $arrStatusAbsen[$i]['KODE_STATUS_ABSEN'];
						break;

					}

					if(strtolower($row['jns_cuti']) == 'c a p') {
						$kodeStatusAbsen = '24';
						break;

					}
				}

				if(empty($kodeStatusAbsen)) {
					$response['msg'] = "Jenis cuti tidak ditemukan!";
					$response['keywordNamaCuti'] = $keywordNamaCuti;
					$response['jnsCuti'] = $row['jns_cuti'];
					$response['data'] = $row;

					return $response;
				}

				// filter data cuti
				if(!empty($filterPegawai) && ($filterPegawai != $dataPegawai->MPG_KODE)) {
					continue;
				}

				if(!empty($filterJenisCuti) && ($filterJenisCuti != $kodeStatusAbsen)) {
					continue;
				}

				if($filterStatusDisetujui === '1') {
					// skip jika status tte pejabat belum disetujui
					if($row['status_tte_pejabat'] != '1') {
						continue;
					}
				} else if(strpos($filterStatusDisetujui, '0') !== FALSE) {
					// skip jika status tte pejabat sudah disetujui
					if($row['status_tte_pejabat'] == '1') {
						continue;
					}
				}

				$row['DT_RowId'] = uniqid();
				$row['kode_status_absen'] = $kodeStatusAbsen;
				$row['kode_pegawai'] = $dataPegawai->MPG_KODE;
				$row['keterangan_sinkron'] = 'Siap disinkron';

				$arrData[] = $row;
				// pr($arrData);
			}
			
			if ($arrData) {
				$response['status'] = TRUE;
				$response['msg'] = "Data cuti berhasil didapatkan.";
				$response['data'] = $arrData;

			} else {
				$response['msg'] = "Tidak ada data untuk ditampilkan.";

			}

		} catch (Exception $e) {
			
			$response['msg'] = "Terjadi kesalahan pada sistem! Exception: ".$e->getMessage();
		}

		return $response;
	}

	public function dbSinkronDataCutiRow($row = array()) {
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => "Parameter yang dikirim tidak valid!",
		);

		$this->db->trans_begin();
		try {

			$arrData = array();
			$namaFile = $row['file_cuti']?? '';
			$kodeStatusAbsen = $row['kode_status_absen']?? '';

			if(empty($namaFile)) {
				$response['msg'] = "Nama file tidak boleh kosong!";
				return $response;

			}

			if(empty($row['nip_baru'])) {
				$response['msg'] = "NIP tidak boleh kosong!";
				return $response;

			}

			// get data pegawai by nip
			$nip = $row['nip_baru'];
			$dataPegawai = $this->dbGetPegawaiNipByParams(array('nip' => $nip, 'return' => 'object'));

			if(!$dataPegawai) {
				$response['msg'] = "Data pegawai dengan NIP {$nip} tidak ditemukan!";
				return $response;

			}

			if(empty($row['mulai_cuti'])) {
				$response['msg'] = "Tanggal mulai cuti tidak boleh kosong!";
				return $response;

			}

			if(empty($row['selesai_cuti'])) {
				$response['msg'] = "Tanggal selesai cuti tidak boleh kosong!";
				return $response;

			}

			if(!$this->validDate($row['mulai_cuti'])) {
				$response['msg'] = "Format tanggal mulai cuti tidak valid!";
				return $response;

			}

			if(!$this->validDate($row['selesai_cuti'])) {
				$response['msg'] = "Format tanggal selesai cuti tidak valid!";
				return $response;
			}

			if(empty($kodeStatusAbsen)) {
				$response['msg'] = "Jenis cuti tidak ditemukan!";
				return $response;
			}

			$row['kodePegawai'] = $dataPegawai->MPG_KODE;
			$tanggalMulai = $row['mulai_cuti'];
			$tanggalSelesai = $row['selesai_cuti'];

			$dtAwal = new DateTime($tanggalMulai);
			$fdtAwal = $dtAwal->format('d-m-Y');
			$dtAkhir = new DateTime($tanggalSelesai	);
			$fdtAkhir = $dtAkhir->format('d-m-Y');

			$paramsGetShiftKosong = array(
				'kodePegawai' => $dataPegawai->MPG_KODE,
				'tanggalAwal' => $fdtAwal,
				'tanggalAkhir' => $fdtAkhir
			);

			$shiftKosong = $this->trans_pengajuan_cuti_model->dbGetShiftKosong(array_merge($paramsGetShiftKosong));
			if ($shiftKosong) {
				$response['msg'] = "Terdapat shift yang kosong pada tanggal $shiftKosong.";
				return $response;
			}

			$dataTanggalCuti = $this->trans_approval_cuti_model->dbGetDetailTanggalCuti($dataPegawai->MPG_KODE, $fdtAwal, $fdtAkhir);
			$jumlahAmbilCuti = $dataTanggalCuti->num_rows();
			//$jumlahAmbilCuti = $this->trans_approval_cuti_model->dbGetJumlahHariPengajuanCuti($dataPegawai->MPG_KODE, $fdtAwal, $fdtAkhir);

			$getExistCuti = $this->getExistCuti($row);

			// JIKA JENIS CUTI = CUTI TAHUNAN
			if (!$getExistCuti && ($kodeStatusAbsen == RSA_CUTI_TAHUNAN)) {
				/**
				 *  INSERT/UPDATE TRANS_HAK_CUTI_PEGAWAI
				 */
				$expTanggalAkhir = explode('-', $$row['selesai_cuti']);
				$tahun = $expTanggalAkhir[0];

				$paramsDbGetTransHakCuti = array(
					'kodePegawai' => $dataPegawai->MPG_KODE,
					'tahunCuti' => $tahun,
				);
				$dataHakCuti = $this->trans_approval_cuti_model->dbGetTransHakCuti($paramsDbGetTransHakCuti);

				if ($dataHakCuti->num_rows() > 0) {
					$arrDataHakCuti = $dataHakCuti->result_array();

					$paramsHitungSisaCuti = array(
						'tahun' => $tahun
					);
					$sisaPengajuanCuti = $this->trans_approval_cuti_model->dbHitungSisaPengajuanCutiByParams($arrDataHakCuti, $paramsHitungSisaCuti);
					$detailSisaPengajuan = $sisaPengajuanCuti['detailSisaPengajuan'];

					$sisaCutiN2 = !empty($detailSisaPengajuan[0]['sisa'])? $detailSisaPengajuan[0]['sisa'] : 0;
					$sisaCutiN1 = !empty($detailSisaPengajuan[1]['sisa'])? $detailSisaPengajuan[1]['sisa'] : 0;
					$sisaCutiN = !empty($detailSisaPengajuan[2]['sisa'])? $detailSisaPengajuan[2]['sisa'] : 0;

					$this->db->set('TUC_SISA_CUTI_TAHUN_BERJALAN', $sisaCutiN);
					$this->db->set('TUC_SISA_CUTI_TAHUN_LALU', $sisaCutiN1);
					$this->db->set('TUC_SISA_CUTI_2TAHUN_LALU', $sisaCutiN2);

				// jika sudah ada data stok cuti, hitung rekap
					$sisaCuti = $this->trans_approval_cuti_model->dbHitungRekapSisaCuti($arrDataHakCuti, $jumlahAmbilCuti, $tahun); 

					// jika sisa stok cuti kurang dari jumlah cuti yang akan diambil
					if($sisaCuti < 0) {
						$this->db->trans_rollback();

						$response['msg'] = "Sisa stok cuti pegawai <b>" . $dataPegawai->MPG_NAMA . "</b> ($sisaCuti hari) lebih kecil dari jumlah cuti yang akan diambil ($jumlahAmbilCuti hari). Transaksi simpan tidak dapat dilanjutkan.";
						return $response;
					}
				} else {

					$this->db->trans_rollback();

					$response['msg'] = "Simpan data cuti tidak dapat dilanjutkan.. <br>Data stok cuti pegawai <b>$dataPegawai->MPG_NAMA</b> belum diisi. Untuk keterangan lebih lanjut harap hubungi administrator IT.";
					return $response;
				}
			}

			$this->db->set('MST_PEGAWAI_MPG_KODE', $dataPegawai->MPG_KODE);
			$this->db->set('TUC_TGL_MULAI', "TO_DATE('{$tanggalMulai}', 'YYYY-MM-DD')", FALSE);
			$this->db->set('TUC_TGL_SELESAI', "TO_DATE('{$tanggalSelesai}', 'YYYY-MM-DD')", FALSE);
			$this->db->set('TUC_KETERANGAN', $row['alasan']);
			$this->db->set('TUC_TGL_PENGAJUAN', "TO_DATE('{$tanggalMulai}', 'YYYY-MM-DD')", FALSE);
			$this->db->set('TUC_STATUS_VERIF', '1');
			$this->db->set('TUC_TGL_VERIF', 'SYSDATE', FALSE);
			$this->db->set('TUC_KETERANGAN_VERIF', 'verif oleh ropeg');
			// $this->db->set('TUC_USER_VERIF', '');
			$this->db->set('TUC_LASTUPDATE', 'SYSDATE', FALSE);
			$this->db->set('TUC_USERUPDATE', '42');
			$alamatCuti = $dataPegawai->MPG_ALAMAT?? '-';
			$this->db->set('TUC_ALAMAT_CUTI', $alamatCuti);

			$this->db->set('REF_STATUS_ABSEN_RSA_KODE', $kodeStatusAbsen);

			$expTanggalCuti = explode("-", $row['mulai_cuti']);
			$tahunCuti = $expTanggalCuti[0];
			$this->db->set('TUC_TAHUN_CUTI', $tahunCuti);
			$this->db->set('TUC_IS_VERIF_PJ', '1');
			$this->db->set('TUC_TGL_VERIF_PJ', 'SYSDATE', FALSE);
			$this->db->set('TUC_USER_VERIF_PJ', '42');
			$this->db->set('TUC_TGL_SINKRONISASI', 'SYSDATE', FALSE);
			
			// insert data cuti
			if(!$getExistCuti) {
				$tucId = $this->ora_get_sequence('SC_TRANS_USULAN_CUTI');

				$this->db->set('TUC_INSERTDATE', 'SYSDATE', FALSE);
				$this->db->set('TUC_USERINSERT', '42');
				$this->db->set('TUC_ID', $tucId);
				$this->db->set('TUC_NAMA_FILE', $namaFile);
				$this->db->insert('TRANS_USULAN_CUTI');

				// $countWorkingDays = $this->countWorkingDays($tanggalMulai, $tanggalSelesai);
				// if($row['lama_cuti'] == $countWorkingDays) {
				// 	$dates = $this->generateDateRangeWorkDay($tanggalMulai, $tanggalSelesai);
				// } else {
				// 	$dates = $this->generateDateRange($tanggalMulai, $tanggalSelesai);
				// }

				$action = 'INSERT';
				$paramsSimpanDetailCutiAbsensi = array(
					'dataCuti' => $row,
					'dataPegawai' => $dataPegawai,
					'tucId' => $tucId

				);

			}
			else {
				// update data cuti
				$tucId = $getExistCuti['TUC_ID'];

				$this->db->where('TUC_ID', $tucId);
				$this->db->update('TRANS_USULAN_CUTI');

				$action = 'UPDATE';
				$paramsSimpanDetailCutiAbsensi = array(
					'dataCuti' => $row,
					'dataPegawai' => $dataPegawai,
					'tucId' => $tucId

				);

			}

			$paramsSimpanDetailCutiAbsensi['dataTanggalCuti'] = $dataTanggalCuti;

			$row = array_merge($row, array('action' => $action));
			$this->simpanDetailCutiAbsensi($paramsSimpanDetailCutiAbsensi, $action);

			$arrData[] = $row;

			
			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$response['msg'] = "Terjadi kesalahan saat sinkronisasi! Data cuti gagal disimpan.";

			} else {
				$this->db->trans_commit();
				$response['status'] = TRUE;
				$response['msg'] = "Data cuti berhasil disinkronisasi!";
				$response['data'] = $arrData;

			}
		} catch (Exception $e) {
			$this->db->trans_rollback();
			// log_message('error', $e->getMessage());
			
			$response['msg'] = "Terjadi kesalahan pada sistem! Exception: ".$e->getMessage();
		}
		return $response;
	}

	function simpanDetailCutiAbsensi($params = array(), $action = 'INSERT') {
		$dataCuti = $params['dataCuti'];
		$dataPegawai = $params['dataPegawai'];
		$dataTanggalCuti = $params['dataTanggalCuti'];

		$tanggalMulai = $dataCuti['mulai_cuti'];
		$kodeStatusAbsen = $dataCuti['kode_status_absen'];
		$tucId = $params['tucId'];
		$expTanggalCuti = explode("-", $tanggalMulai);
		$tahunCuti = $expTanggalCuti[0];

		if($action == 'UPDATE') {
			$getTrIdAbsen = $this->db->query("
				SELECT DTUC.TRANS_ABS_PEG_TABPEG_ID AS TABPEG_ID
				FROM DET_TRANS_USULAN_CUTI DTUC
				WHERE DTUC.TUC_ID = '{$tucId}'
			")->result_array();

			$arrTrIdAbsen = array_column($getTrIdAbsen, 'TABPEG_ID');

			// hapus data detail cuti
			$this->db->where('TUC_ID', $tucId);
			$this->db->delete("DET_TRANS_USULAN_CUTI DTUC");

			// hapus data absensi pegawai
			if(!empty($arrTrIdAbsen)) {
				$this->db->where_in('TABPEG_ID', $arrTrIdAbsen);
				$this->db->delete("TRANS_ABSENSI_PEGAWAI TAP");
			}
		}

		// foreach($dates as $i => $date) {
		foreach($dataTanggalCuti->result() as $i => $dtCuti) {
			$date = dateReverse($dtCuti->TANGGAL);

			// insert data absensi pegawai
			$trIdAbsen = $this->ora_get_sequence('SC_TRANS_ABSENSI_PEGAWAI');

			$this->db->set('TABPEG_ID', $trIdAbsen);
			$this->db->set('MST_PEGAWAI_MPG_KODE', $dataPegawai->MPG_KODE);
			$this->db->set('TABPEG_TGL_AWAL', "TO_DATE('{$date}', 'YYYY-MM-DD')", FALSE);
			$this->db->set('TABPEG_TGL_AKHIR', "TO_DATE('{$date}', 'YYYY-MM-DD')", FALSE);
			$this->db->set('REF_STATUS_ABSEN_RSA_KODE', $kodeStatusAbsen);
			$this->db->set('TABPEG_ALASAN', $dataCuti['alasan']);
			$this->db->set('TPBYR_INSERTDATE', 'SYSDATE', FALSE);
			$this->db->set('TPBYR_USERINSERT', '42');
			$this->db->set('TABPEG_ISBATAL', '0');
			$this->db->set('TABPEG_LASTUPDATE', 'SYSDATE', FALSE);
			$this->db->set('TABPEG_USERUPDATE', '42');

			$this->db->insert('TRANS_ABSENSI_PEGAWAI');

			// insert data detail cuti
			$this->db->set('DTUC_ID', 'SC_DET_TRANS_USULAN_CUTI.NEXTVAL', FALSE);
			$this->db->set('TUC_ID', $tucId);
			$this->db->set('DTUC_TGL', "TO_DATE('{$date}', 'YYYY-MM-DD')", FALSE);
			$this->db->set('DTUC_IS_BATAL', '0');;
			$this->db->set('DTUC_INSERTDATE', 'SYSDATE', FALSE);
			$this->db->set('DTUC_USERINSERT', '42');
			$this->db->set('DTUC_LASTUPDATE', 'SYSDATE', FALSE);
			$this->db->set('DTUC_USERUPDATE', '42');
			$this->db->set('DTUC_TAHUN_CUTI', $tahunCuti);
			$this->db->set('TRANS_ABS_PEG_TABPEG_ID', $trIdAbsen);
			$this->db->insert('DET_TRANS_USULAN_CUTI');
		}

	}

	function dbGetPegawaiNipByParams($params = array()) {
		$result = array();
		$key = $params['key']?? '';
		$nip = $params['nip']?? '';

		if(empty($nip) && empty($key)) {
			return $result;
		}
		
		$this->db->select("MPG_KODE AS \"id\", MP.MPG_NIP || ' - ' || MPG_NAMA AS \"text\"");
		$this->db->select("MPG_KODE, MPG_NIP, MPG_NAMA, MPG_ALAMAT");
		$this->db->where("MP.MPG_ISAKTIF", '1');

		if(!empty($nip)) {
			$this->db->where("MP.MPG_NIP", $nip);
			$dataPegawai = $this->db->get("MST_PEGAWAI MP");

			if($dataPegawai->num_rows() > 0) {
				if(!empty($params['return']) && $params['return'] == 'object') {
					$result = $dataPegawai->row();

				} else {
					$result = $dataPegawai->array_array();

				}

			}

			return $result;

		} else {

			$this->db->where("MP.MPG_NIP", trim($key));
			$this->db->or_like("LOWER(MP.MPG_NAMA)", strtolower(trim($key)), 'both');
			$dataPegawai = $this->db->get("MST_PEGAWAI MP");

			$result = array();
			if($dataPegawai->num_rows() > 0) {
				if(!empty($params['return']) && $params['return'] == 'object') {
					$result = $dataPegawai->result();
				} else {
					$result = $dataPegawai->result_array();
				}
			}

			return $result;
		}
		
	}

	public function dbSinkronDataCutiExcelRow($row = array()) {
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => "Parameter yang dikirim tidak valid!",
		);

		$this->db->trans_begin();
		try {
			$arrData = array();
			$arrStatusAbsen = $this->dbGetArrStatusAbsen();
			$arrColNamaCuti = array_column($arrStatusAbsen, 'NAMA_STATUS_ABSEN');

			$kodeStatusAbsen = '';
			$keywordNamaCuti = '';
			foreach($arrColNamaCuti as $i => $namaCuti) {
				$keywordNamaCuti = trim(strtolower(str_replace(array('cuti', 'alasan', 'di luar tanggungan'), '', strtolower($namaCuti))));

				if(strpos(strtolower($row['jns_cuti']), $keywordNamaCuti) !== false) {
					$kodeStatusAbsen = $arrStatusAbsen[$i]['KODE_STATUS_ABSEN'];
					break;

				}

				if(strtolower($row['jns_cuti']) == 'c a p') {
					$kodeStatusAbsen = '24';
					break;

				}
			}

			if(empty($kodeStatusAbsen)) {
				$response['msg'] = "Jenis cuti tidak ditemukan!";
				$response['keywordNamaCuti'] = $keywordNamaCuti;
				$response['jenisCuti'] = $row['jns_cuti'];
				$response['data'] = $row;

				return $response;
			}


			if(empty($row['nip_baru'])) {
				$response['msg'] = "NIP tidak boleh kosong!";
				return $response;

			}

			// get data pegawai by nip
			$nip = $row['nip_baru'];
			$dataPegawai = $this->dbGetPegawaiNipByParams(array('nip' => $nip, 'return' => 'object'));

			if(!$dataPegawai) {
				$response['msg'] = "Data pegawai dengan NIP {$nip} tidak ditemukan!";
				return $response;

			}

			if(empty($row['mulai_cuti'])) {
				$response['msg'] = "Tanggal mulai cuti tidak boleh kosong!";
				return $response;

			}

			if(empty($row['selesai_cuti'])) {
				$response['msg'] = "Tanggal selesai cuti tidak boleh kosong!";
				return $response;

			}

			if(!$this->validDate($row['mulai_cuti'])) {
				$response['msg'] = "Format tanggal mulai cuti tidak valid!";
				return $response;

			}

			if(!$this->validDate($row['selesai_cuti'])) {
				$response['msg'] = "Format tanggal selesai cuti tidak valid!";
				return $response;
			}

			if(empty($kodeStatusAbsen)) {
				$response['msg'] = "Jenis cuti tidak ditemukan!";
				return $response;
			}

			$row['kodePegawai'] = $dataPegawai->MPG_KODE;
			$row['kode_status_absen'] = $kodeStatusAbsen;
			$tanggalMulai = $row['mulai_cuti'];
			$tanggalSelesai = $row['selesai_cuti'];

			$dtAwal = new DateTime($tanggalMulai);
			$fdtAwal = $dtAwal->format('d-m-Y');
			$dtAkhir = new DateTime($tanggalSelesai	);
			$fdtAkhir = $dtAkhir->format('d-m-Y');

			// validasi range tanggalAwal dan tanggalAkhir
			$interval = $dtAwal->diff($dtAkhir);
			if ($interval->y > 1) {
				$response['msg'] = "Range tanggal awal dan tanggal akhir tidak dapat lebih besar daripada 1 tahun";
				return $response;
			}

			$paramsGetShiftKosong = array(
				'kodePegawai' => $dataPegawai->MPG_KODE,
				'tanggalAwal' => $fdtAwal,
				'tanggalAkhir' => $fdtAkhir
			);

			$shiftKosong = $this->trans_pengajuan_cuti_model->dbGetShiftKosong(array_merge($paramsGetShiftKosong));
			if ($shiftKosong) {
				$response['msg'] = "Terdapat shift yang kosong pada tanggal $shiftKosong.";
				return $response;
			}

			$dataTanggalCuti = $this->trans_approval_cuti_model->dbGetDetailTanggalCuti($dataPegawai->MPG_KODE, $fdtAwal, $fdtAkhir);
			$jumlahAmbilCuti = $dataTanggalCuti->num_rows();
			//$jumlahAmbilCuti = $this->trans_approval_cuti_model->dbGetJumlahHariPengajuanCuti($dataPegawai->MPG_KODE, $fdtAwal, $fdtAkhir);

			$getExistCuti = $this->getExistCuti($row);

			// JIKA JENIS CUTI = CUTI TAHUNAN
			if (!$getExistCuti && ($kodeStatusAbsen == RSA_CUTI_TAHUNAN)) {
				/**
				 *  INSERT/UPDATE TRANS_HAK_CUTI_PEGAWAI
				 */
				$expTanggalAkhir = explode('-', $$row['selesai_cuti']);
				$tahun = $expTanggalAkhir[0];

				$paramsDbGetTransHakCuti = array(
					'kodePegawai' => $dataPegawai->MPG_KODE,
					'tahunCuti' => $tahun,
				);
				$dataHakCuti = $this->trans_approval_cuti_model->dbGetTransHakCuti($paramsDbGetTransHakCuti);

				if ($dataHakCuti->num_rows() > 0) {
					$arrDataHakCuti = $dataHakCuti->result_array();

					$paramsHitungSisaCuti = array(
						'tahun' => $tahun
					);
					$sisaPengajuanCuti = $this->trans_approval_cuti_model->dbHitungSisaPengajuanCutiByParams($arrDataHakCuti, $paramsHitungSisaCuti);
					$detailSisaPengajuan = $sisaPengajuanCuti['detailSisaPengajuan'];

					$sisaCutiN2 = !empty($detailSisaPengajuan[0]['sisa'])? $detailSisaPengajuan[0]['sisa'] : 0;
					$sisaCutiN1 = !empty($detailSisaPengajuan[1]['sisa'])? $detailSisaPengajuan[1]['sisa'] : 0;
					$sisaCutiN = !empty($detailSisaPengajuan[2]['sisa'])? $detailSisaPengajuan[2]['sisa'] : 0;

					$this->db->set('TUC_SISA_CUTI_TAHUN_BERJALAN', $sisaCutiN);
					$this->db->set('TUC_SISA_CUTI_TAHUN_LALU', $sisaCutiN1);
					$this->db->set('TUC_SISA_CUTI_2TAHUN_LALU', $sisaCutiN2);

				// jika sudah ada data stok cuti, hitung rekap
					$sisaCuti = $this->trans_approval_cuti_model->dbHitungRekapSisaCuti($arrDataHakCuti, $jumlahAmbilCuti, $tahun); 

					// jika sisa stok cuti kurang dari jumlah cuti yang akan diambil
					if($sisaCuti < 0) {
						$this->db->trans_rollback();

						$response['msg'] = "Sisa stok cuti pegawai <b>" . $dataPegawai->MPG_NAMA . "</b> ($sisaCuti hari) lebih kecil dari jumlah cuti yang akan diambil ($jumlahAmbilCuti hari). Transaksi simpan tidak dapat dilanjutkan.";
						return $response;
					}
				} else {

					$this->db->trans_rollback();

					$response['msg'] = "Simpan data cuti tidak dapat dilanjutkan.. <br>Data stok cuti pegawai <b>$dataPegawai->MPG_NAMA</b> belum diisi. Untuk keterangan lebih lanjut harap hubungi administrator IT.";
					return $response;
				}
			}

			$this->db->set('MST_PEGAWAI_MPG_KODE', $dataPegawai->MPG_KODE);
			$this->db->set('TUC_TGL_MULAI', "TO_DATE('{$tanggalMulai}', 'YYYY-MM-DD')", FALSE);
			$this->db->set('TUC_TGL_SELESAI', "TO_DATE('{$tanggalSelesai}', 'YYYY-MM-DD')", FALSE);
			$this->db->set('TUC_KETERANGAN', $row['alasan']);
			$this->db->set('TUC_TGL_PENGAJUAN', "TO_DATE('{$tanggalMulai}', 'YYYY-MM-DD')", FALSE);
			$this->db->set('TUC_STATUS_VERIF', '1');
			$this->db->set('TUC_TGL_VERIF', 'SYSDATE', FALSE);
			$this->db->set('TUC_KETERANGAN_VERIF', 'impor dari excel');
			// $this->db->set('TUC_USER_VERIF', '');
			$this->db->set('TUC_LASTUPDATE', 'SYSDATE', FALSE);
			$this->db->set('TUC_USERUPDATE', '42');
			$alamatCuti = $dataPegawai->MPG_ALAMAT?? '-';
			$this->db->set('TUC_ALAMAT_CUTI', $alamatCuti);

			$this->db->set('REF_STATUS_ABSEN_RSA_KODE', $kodeStatusAbsen);

			$expTanggalCuti = explode("-", $row['mulai_cuti']);
			$tahunCuti = $expTanggalCuti[0];
			$this->db->set('TUC_TAHUN_CUTI', $tahunCuti);
			$this->db->set('TUC_IS_VERIF_PJ', '1');
			$this->db->set('TUC_TGL_VERIF_PJ', 'SYSDATE', FALSE);
			$this->db->set('TUC_USER_VERIF_PJ', '42');
			$this->db->set('TUC_TGL_SINKRONISASI', 'SYSDATE', FALSE);
			
			// insert data cuti
			if(!$getExistCuti) {
				$tucId = $this->ora_get_sequence('SC_TRANS_USULAN_CUTI');

				$this->db->set('TUC_INSERTDATE', 'SYSDATE', FALSE);
				$this->db->set('TUC_USERINSERT', '42');
				$this->db->set('TUC_ID', $tucId);
				$this->db->insert('TRANS_USULAN_CUTI');

				// $countWorkingDays = $this->countWorkingDays($tanggalMulai, $tanggalSelesai);
				// if($row['lama_cuti'] == $countWorkingDays) {
				// 	$dates = $this->generateDateRangeWorkDay($tanggalMulai, $tanggalSelesai);
				// } else {
				// 	$dates = $this->generateDateRange($tanggalMulai, $tanggalSelesai);
				// }

				$action = 'INSERT';
				$paramsSimpanDetailCutiAbsensi = array(
					'dataCuti' => $row,
					'dataPegawai' => $dataPegawai,
					'tucId' => $tucId

				);

			}
			else {
				// update data cuti
				$tucId = $getExistCuti['TUC_ID'];

				$this->db->where('TUC_ID', $tucId);
				$this->db->update('TRANS_USULAN_CUTI');

				$action = 'UPDATE';
				$paramsSimpanDetailCutiAbsensi = array(
					'dataCuti' => $row,
					'dataPegawai' => $dataPegawai,
					'tucId' => $tucId

				);

			}

			$paramsSimpanDetailCutiAbsensi['dataTanggalCuti'] = $dataTanggalCuti;

			$row = array_merge($row, array('action' => $action));
			$this->simpanDetailCutiAbsensi($paramsSimpanDetailCutiAbsensi, $action);

			$arrData[] = $row;

			
			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$response['msg'] = "Terjadi kesalahan saat sinkronisasi! Data cuti gagal disimpan.";

			} else {
				$this->db->trans_commit();
				$response['status'] = TRUE;
				$response['msg'] = "Data cuti berhasil disinkronisasi!";
				$response['data'] = $arrData;

			}
		} catch (Exception $e) {
			$this->db->trans_rollback();
			// log_message('error', $e->getMessage());
			
			$response['msg'] = "Terjadi kesalahan pada sistem! Exception: ".$e->getMessage();
		}
		return $response;
	}
}

/*
 * End of file trans_sinkron_cuti_model.php
 * Location: /application/modules/sdm/models/
 */