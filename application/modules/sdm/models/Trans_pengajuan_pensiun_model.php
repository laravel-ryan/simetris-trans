<?php

if (!defined('BASEPATH')) exit('No direct script access allowed');

class Trans_pengajuan_pensiun_model extends MY_Model {
	public function __construct() {
		parent::__construct();
	}


	// tab Pencarian
	public function loadSatuanKerja($key) {
		$query = $this->db->query("
			SELECT
			    MU.MSU_KODE \"id\",
			    REPLACE(LPAD('- ',(LENGTH(MU.MSU_PARENT) * 2),'#'),'#',' ') || MU.MSU_NAMA as \"text\"
			FROM
			    MST_UNIT MU
			WHERE MSU_ISAKTIF = '1'
				AND lower(MU.MSU_NAMA) LIKE lower('%$key%')
			CONNECT BY
				PRIOR MU.MSU_KODE = MU.MSU_PARENT
			    START WITH MU.MSU_KODE = '00'
			ORDER SIBLINGS BY MU.MSU_KODE
		");
		return $query;
	}

	public function loadKategoriPensiunAll() {
		$query = $this->db->query("
			SELECT
				RKPEN.RKPEN_KODE \"kodePensiun\",
				RKPEN.RKPEN_NAMA \"kategoriPensiun\"
			FROM REF_KATEGORI_PENSIUN RKPEN
			WHERE RKPEN.RKPEN_ISAKTIF = '1'
		");
		return $query;
	}

	public function loadUser() {
		$userId = $this->session->userdata('userid');
		$query = $this->db->query("
			SELECT
				upper(MU.MU_NAMALENGKAP) \"namaPegawai\",
				MU.MST_PEG_MPG_KODE \"kodePegawai\"
			FROM MST_USER MU
			WHERE MU.MU_USERID = '$userId'
		");
		return $query;
	}

	public function loadJenisDokumenPegawai($kodePensiun) {
		$query = $this->db->query("
			SELECT
				RDSP.RDSP_KODE \"kodeDokumen\",
				RDSP.RSDP_NAMA \"namaDokumen\"
			FROM REF_DOK_SYARAT_PENSIUN RDSP
			WHERE RDSP.RSDP_ISAKTIF = '1'
			AND RDSP.RSDP_STATUS_DOKUMEN = '2'
			AND RDSP.REF_KAT_PENSIUN_RKPEN_KODE = '$kodePensiun'
		");
		return $query;
	}



	// tab Pengajuan
	public function cariPegajuanPensiun($param) {
		$clause = '';
		$where = array();
		if (!empty($param['selectCariSatuanKerja'])) {
			$satker = implode(' , ', $param['selectCariSatuanKerja']);
			$where[] = "TUP.MST_UNIT_MSU_KODE IN (" . $satker . ")";
		}
		if (!empty($param['inputCariNamaPegawai'])) {
			$namaPegawai = $param['inputCariNamaPegawai'];
			$where[] = "lower(MP_PEN.MPG_NAMA) LIKE lower('%" . $namaPegawai . "%')";
		}
		if (!empty($param['inputCariNamaPengaju'])) {
			$namaPengaju = $param['inputCariNamaPengaju'];
			$where[] = "lower(MP_AJU.MPG_NAMA) LIKE lower('%" . $namaPengaju . "')";
		}
		if (!empty($param['selectCariKategoriPensiun'])) {
			$kategoriPensiun = $param['selectCariKategoriPensiun'];
			$where[] = "TPPEN.REF_KAT_PENSIUN_RKPEN_KODE = '" . $kategoriPensiun . "'";
		}
		if (!empty($param['inputCariTanggalPengajuanAwal']) AND !empty($param['inputCariTanggalPengajuanAkhir'])) {
			$tanggalPengajuanAwal = $param['inputCariTanggalPengajuanAwal'];
			$tanggalPengajuanAkhir = $param['inputCariTanggalPengajuanAkhir'];
			$where[] = "TPPEN_TGL_PENGAJUAN BETWEEN TO_DATE('" . $tanggalPengajuanAwal . " 00:00:00', 'DD-MM-YYYY HH24:MI:SS') AND TO_DATE('" . $tanggalPengajuanAkhir . " 23:59:59','DD-MM-YYYY HH24:MI:SS')";
		}
		if (!empty($param['inputCariBulanPensiun'])) {
			$bulanPensiun = $param['inputCariBulanPensiun'];
			$where[] = "to_char(TPPEN.TPPEN_TGL_BERLAKU_PENSIUN, 'MM-YYYY') = '" . $bulanPensiun . "'";
		}
		if (!empty($param['selectCariStatusPengajuan'])) {
			$statusPengajuan = $param['selectCariStatusPengajuan'];
			$where[] = "TPPEN.TPPEN_STATUS_AJU = '" . $statusPengajuan . "'";
		}
		if (!empty($param['tppenId'])) {
			$tppenId = $param['tppenId'];
			$clause = "WHERE TPPEN.TPPEN_ID = '" . $tppenId . "'";
		} else {
			$clause = 'WHERE ' . implode(' AND ', $where);
		}
		$query = $this->db->query("
			SELECT
				TPPEN.TPPEN_ID \"idPengajuan\",
				to_char(TPPEN.TPPEN_TGL_PENGAJUAN, 'DD-MM-YYYY') \"tglPengajuan\",
				TPPEN.MST_PEGAWAI_MPG_KODE_AJU \"kodePegawaiAju\",
				MP_AJU.MPG_NAMA \"namaPegawaiAju\",
				TPPEN.MST_PEGAWAI_MPG_KODE_PENSIUN \"kodePegawaiPensiun\",
				MP_PEN.MPG_NAMA \"namaPegawaiPensiun\",
				MP_PEN.MPG_NIP \"nipPegawaiPensiun\",
				TPPEN.TPPEN_STATUS_AJU \"kodeStatusAju\",
				CASE WHEN TPPEN.TPPEN_STATUS_AJU = '1' THEN 'Proses Pengajuan'
					WHEN TPPEN.TPPEN_STATUS_AJU = '2' THEN 'Verifikasi Pengajuan'
					WHEN TPPEN.TPPEN_STATUS_AJU = '3' THEN 'Final (Keluar SK)'
					END AS \"statusAju\",
				TPPEN.REF_KAT_PENSIUN_RKPEN_KODE \"kodeKategoriPensiun\",
				TPPEN.TPPEN_IS_LENGKAP_BERKAS \"isLengkapBerkas\",
				to_char(TPPEN.TPPEN_TGL_LENGKAP_BERKAS, 'DD-MM-YYYY') \"tglLengkapBerkas\",
				TPPEN.TPPEN_IS_VERIF \"isVerif\",
				TPPEN.TPPEN_TGL_VERIF \"tglVerif\",
				TPPEN.MST_PEGAWAI_MPG_KODE_VERIF \"kodePegawaiVerif\",
				MP_VERIF.MPG_NAMA \"namaPegawaiVerif\",
				TPPEN.TPPEN_NO_SK_PENSIUN \"noSkPensiun\",
				to_char(TPPEN.TPPEN_TGL_SK_PENSIUN, 'DD-MM-YYYY') \"tglSkPensiun\",
				to_char(TPPEN.TPPEN_TGL_BERLAKU_PENSIUN, 'DD-MM-YYYY') \"tglBerlakuPensiun\",
				TPPEN.MST_PEGAWAI_MPG_KODE_TTD \"kodePegawaiTtd\",
				MP_TTD.MPG_NAMA \"namaPengawaiTtd\",
				CASE WHEN (MP_TTD.MPG_GELAR_DEPAN IS NOT NULL AND NOT MP_TTD.MPG_GELAR_DEPAN = ' ' AND NOT MP_TTD.MPG_GELAR_DEPAN = '-') THEN MP_TTD.MPG_GELAR_DEPAN END ||
					CASE WHEN (MP_TTD.MPG_GELAR_DEPAN IS NOT NULL AND NOT MP_TTD.MPG_GELAR_DEPAN = ' ' AND NOT MP_TTD.MPG_GELAR_DEPAN = '-') THEN ' ' END ||
					upper(MP_TTD.MPG_NAMA) ||
					CASE WHEN (MP_TTD.MPG_GELAR_BELAKANG IS NOT NULL AND NOT MP_TTD.MPG_GELAR_BELAKANG = ' ' AND NOT MP_TTD.MPG_GELAR_BELAKANG = '-') THEN ', ' ||
					MP_TTD.MPG_GELAR_BELAKANG ELSE '' END AS \"namaPengawaiTtdGelar\",
					TPPEN.TPPEN_NAMA_PENGESAH \"namaPengesah\",
				TPPEN.TPPEN_FILE_SK \"fileSk\",
				TPPEN.TPPEN_IS_BATAL \"isBatal\",
				to_char(TPPEN.TPPEN_TGL_BATAL, 'DD-MM-YYYY') \"tglBatal\",
				TPPEN.TPPEN_ALASAN_BATAL \"alasanBatal\",
                TPPEN.TPPEN_INFO_ALAMAT_PENSIUN \"alamatPensiun\",
                TPPEN.TPPEN_NAMA_AHLI_WARIS \"namaAhliWaris\",
                TPPEN.TPPEN_NIK_AHLI_WARIS \"nikAhliWaris\",
                TPPEN.TPPEN_ALAMAT_AHLIWARIS \"alamatAhliWaris\",
                TPPEN.TPPEN_ALAMAT_PENSIUN_AHLIWARIS \"alamatPensiunAhliWaris\"
			FROM TRANS_PENGAJUAN_PENSIUN TPPEN
			LEFT JOIN MST_PEGAWAI MP_AJU ON MP_AJU.MPG_KODE = TPPEN.MST_PEGAWAI_MPG_KODE_AJU
			LEFT JOIN MST_PEGAWAI MP_PEN ON MP_PEN.MPG_KODE = TPPEN.MST_PEGAWAI_MPG_KODE_PENSIUN
			LEFT JOIN TRANS_UNIT_PEGAWAI TUP ON TUP.MST_PEGAWAI_MPG_KODE = MP_PEN.MPG_KODE
				AND TUP.TUP_TGL_SKMULAI < SYSDATE AND (TUP.TUP_TGL_SKAKHIR > SYSDATE OR TUP.TUP_TGL_SKAKHIR IS NULL)
			LEFT JOIN MST_PEGAWAI MP_VERIF ON MP_VERIF.MPG_KODE = TPPEN.MST_PEGAWAI_MPG_KODE_VERIF 
			LEFT JOIN MST_PEGAWAI MP_TTD ON MP_TTD.MPG_KODE = TPPEN.MST_PEGAWAI_MPG_KODE_TTD
			$clause
		");
		return $query;
	}

	public function insertPengajuanPensiun($param) {
		$result = array(
			'status' => FALSE,
			'tppenId' => ''
		);
		$userId = $this->session->userdata('userid');
		$nextTppenId = $this->ora_get_sequence('SC_TRANS_PENGAJUAN_PENSIUN');
		$kodePegawaiPengaju = $param['hiddenKodePengaju'];
		$kodePegawaiPensiun = $param['inputTambahKodePegawai'];
		$kodeKategoriPensiun = $param['selectTambahKategoriPensiun'];
		$alamatPensiun = $param['inputAlamatPensiun'];

		$namaAhliWaris = $param['inputTambahNamaAhliWaris'];
		$nikAhliWaris = $param['inputTambahNikAhliWaris'];
		$alamatAhliWaris = $param['inputTambahAlamatAhliWaris'];
		$alamatPensiunAhliWaris = $param['inputTambahAlamatPensiunAhliWaris'];

		$this->db->trans_start();
		$this->db->set('TPPEN_ID', $nextTppenId, FALSE);
		$this->db->set('MST_PEGAWAI_MPG_KODE_AJU', $kodePegawaiPengaju, FALSE);
		$this->db->set('MST_PEGAWAI_MPG_KODE_PENSIUN', $kodePegawaiPensiun, FALSE);
		$this->db->set('REF_KAT_PENSIUN_RKPEN_KODE', $kodeKategoriPensiun, FALSE);
		if ($kodeKategoriPensiun == '4') {
			$this->db->set('TPPEN_NAMA_AHLI_WARIS', $namaAhliWaris, TRUE);
			$this->db->set('TPPEN_NIK_AHLI_WARIS', $nikAhliWaris, TRUE);
			$this->db->set('TPPEN_ALAMAT_AHLIWARIS', $alamatAhliWaris, TRUE);
			$this->db->set('TPPEN_ALAMAT_PENSIUN_AHLIWARIS', $alamatPensiunAhliWaris, TRUE);
		} else {
			$this->db->set('TPPEN_NAMA_AHLI_WARIS', 'NULL', FALSE);
			$this->db->set('TPPEN_NIK_AHLI_WARIS', 'NULL', FALSE);
			$this->db->set('TPPEN_ALAMAT_AHLIWARIS', 'NULL', FALSE);
			$this->db->set('TPPEN_ALAMAT_PENSIUN_AHLIWARIS', 'NULL', FALSE);
		}
		$this->db->set('TPPEN_TGL_PENGAJUAN', 'SYSDATE', FALSE);
		$this->db->set('TPPEN_STATUS_AJU', '1', FALSE);
		$this->db->set('TPPEN_INFO_ALAMAT_PENSIUN', $alamatPensiun, TRUE);
		$this->db->set('TPPEN_IS_LENGKAP_BERKAS', '0', FALSE);
		$this->db->set('TPPEN_IS_VERIF', '0', FALSE);
		$this->db->set('TPPEN_IS_BATAL', '0', FALSE);
		$this->db->set('TPPEN_INSERTDATE', 'SYSDATE', FALSE);
		$this->db->set('TPPEN_USERINSERT', $userId, FALSE);
		$this->db->set('TPPEN_LASTUPDATE', 'SYSDATE', FALSE);
		$this->db->set('TPPEN_USERUPDATE', $userId, FALSE);
    	$this->db->insert('TRANS_PENGAJUAN_PENSIUN');
    	$this->db->trans_complete();

		if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
		} else {
			$this->db->trans_commit();
			$result['status'] = TRUE;
			$result['tppenId'] = $nextTppenId;
		}
		return $result;
	}

	public function updatePengajuanPensiun($param) {
		$userId = $this->session->userdata('userid');
		$tppenId = $param['hiddenTambahIdPengajuan'];
		$kodePegawaiPengaju = $param['hiddenKodePengaju'];
		$kodePegawaiPensiun = $param['inputTambahKodePegawai'];
		$kodeKategoriPensiun = $param['selectTambahKategoriPensiun'];
		$alamatPensiun = $param['inputAlamatPensiun'];

		$namaAhliWaris = $param['inputTambahNamaAhliWaris'];
		$nikAhliWaris = $param['inputTambahNikAhliWaris'];
		$alamatAhliWaris = $param['inputTambahAlamatAhliWaris'];
		$alamatPensiunAhliWaris = $param['inputTambahAlamatPensiunAhliWaris'];

		$this->db->trans_start();
		$this->db->set('MST_PEGAWAI_MPG_KODE_AJU', $kodePegawaiPengaju, FALSE);
		$this->db->set('MST_PEGAWAI_MPG_KODE_PENSIUN', $kodePegawaiPensiun, FALSE);
		$this->db->set('REF_KAT_PENSIUN_RKPEN_KODE', $kodeKategoriPensiun, FALSE);
		if ($kodeKategoriPensiun == '4') {
			$this->db->set('TPPEN_NAMA_AHLI_WARIS', $namaAhliWaris, TRUE);
			$this->db->set('TPPEN_NIK_AHLI_WARIS', $nikAhliWaris, TRUE);
			$this->db->set('TPPEN_ALAMAT_AHLIWARIS', $alamatAhliWaris, TRUE);
			$this->db->set('TPPEN_ALAMAT_PENSIUN_AHLIWARIS', $alamatPensiunAhliWaris, TRUE);
		} else {
			$this->db->set('TPPEN_NAMA_AHLI_WARIS', 'NULL', FALSE);
			$this->db->set('TPPEN_NIK_AHLI_WARIS', 'NULL', FALSE);
			$this->db->set('TPPEN_ALAMAT_AHLIWARIS', 'NULL', FALSE);
			$this->db->set('TPPEN_ALAMAT_PENSIUN_AHLIWARIS', 'NULL', FALSE);
		}
		$this->db->set('TPPEN_INFO_ALAMAT_PENSIUN', $alamatPensiun, TRUE);
		$this->db->set('TPPEN_LASTUPDATE', 'SYSDATE', FALSE);
		$this->db->set('TPPEN_USERUPDATE', $userId, FALSE);
		$this->db->where('TPPEN_ID', $tppenId);
    	$this->db->update('TRANS_PENGAJUAN_PENSIUN');
    	$this->db->trans_complete();
		if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
			return FALSE;
		} else {
			$this->db->trans_commit();
			return TRUE;
		}
	}

	public function loadNamaPegawai($param) {
		$key = $param['key'];
		$select = "";
		if (!empty($param['gelar']) AND $param['gelar'] == 'ya') {
			$select = "
				CASE WHEN (MP.MPG_GELAR_DEPAN IS NOT NULL AND NOT MP.MPG_GELAR_DEPAN = ' ' AND NOT MP.MPG_GELAR_DEPAN = '-') THEN MP.MPG_GELAR_DEPAN END ||
					CASE WHEN (MP.MPG_GELAR_DEPAN IS NOT NULL AND NOT MP.MPG_GELAR_DEPAN = ' ' AND NOT MP.MPG_GELAR_DEPAN = '-') THEN ' ' END ||
					upper(MP.MPG_NAMA) ||
					CASE WHEN (MP.MPG_GELAR_BELAKANG IS NOT NULL AND NOT MP.MPG_GELAR_BELAKANG = ' ' AND NOT MP.MPG_GELAR_BELAKANG = '-') THEN ', ' ||
					MP.MPG_GELAR_BELAKANG ELSE '' END AS \"text\"
			";
		} else {
			$select = "upper(MP.MPG_NAMA) \"text\"";
		}
		$query = $this->db->query("
			SELECT
				MP.MPG_KODE \"id\",
				$select
			FROM MST_PEGAWAI MP
			WHERE lower(MP.MPG_NAMA) LIKE lower('%$key%')
		");
		return $query;
	}

	public function loadKodeNamaNip($param) {
		$clause = "";
		if(!empty($param['kodePegawai'])) {
			$kodePegawai = $param['kodePegawai'];
			$clause = "WHERE MP.MPG_KODE = '" . $kodePegawai . "'";
		} else if (!empty($param['nip'])) {
			$nip = $param['nip'];
			$clause = "WHERE MP.MPG_NIP = '" . $nip . "'";
		}
		$query = $this->db->query("
			SELECT
				MP.MPG_KODE \"kodePegawai\",
				upper(MP.MPG_NAMA) \"namaPegawai\",
				MP.MPG_NIP \"nip\"
			FROM MST_PEGAWAI MP
			$clause
		");
		return $query;
	}

	public function verifPengajuanPensiun($tppenId) {
		$userId = $this->session->userdata('userid');
		$user = $this->loadUser()->row_array();
		$kodePegawai = $user['kodePegawai'];

		$this->db->trans_start();
		$this->db->set('TPPEN_STATUS_AJU', '2', FALSE);
		$this->db->set('TPPEN_IS_VERIF', '1', FALSE);
		$this->db->set('TPPEN_TGL_VERIF', 'SYSDATE', FALSE);
		$this->db->set('MST_PEGAWAI_MPG_KODE_VERIF', $kodePegawai, FALSE);
		$this->db->set('TPPEN_USER_VERIF', $userId, FALSE);
		$this->db->where('TPPEN_ID', $tppenId);
    	$this->db->update('TRANS_PENGAJUAN_PENSIUN');
    	$this->db->trans_complete();

		if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
			return FALSE;
		} else {
			$this->db->trans_commit();
			return TRUE;
		}
	}

	public function batalPengajuanPensiun($param) {
		$userId = $this->session->userdata('userid');
		$tppenId = $param['tppenId'];
		$alasanBatal = $param['alasanBatal'];

		$this->db->trans_start();
		$this->db->set('TPPEN_IS_BATAL', '1', FALSE);
		$this->db->set('TPPEN_TGL_BATAL', 'SYSDATE', FALSE);
		$this->db->set('TPPEN_USERBATAL', $userId, FALSE);
		$this->db->set('TPPEN_ALASAN_BATAL', $alasanBatal);
		$this->db->where('TPPEN_ID', $tppenId);
    	$this->db->update('TRANS_PENGAJUAN_PENSIUN');
    	$this->db->trans_complete();

		if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
			return FALSE;
		} else {
			$this->db->trans_commit();
			return TRUE;
		}
	}

	public function simpanDetailSk($param) {
		$response = array(
			'status' => FALSE,
			'msg' => 'Terjadi kesalahan database pada saat simpan status dokumen.'
		);
		$tppenId = $param['hiddenSkIdPengajuan'];
		$userId = $this->session->userdata('userid');

		$dataPengajuan = $this->getStatusPengajuan($tppenId);
		if ($dataPengajuan['statusPengajuan'] != '3') {
			$this->db->trans_start();
			if (!empty($param['inputSkNoSk']) AND $param['inputSkNoSk'] != '') {
				$noSk = $param['inputSkNoSk'];
				$this->db->set('TPPEN_NO_SK_PENSIUN', $noSk);
			}
			if (!empty($param['inputSkTanggalSk']) AND $param['inputSkTanggalSk'] != '') {
				$tanggalSk = $param['inputSkTanggalSk'];
				$this->db->set('TPPEN_TGL_SK_PENSIUN', "to_date('$tanggalSk', 'DD-MM-YYYY')", FALSE);
			}
			if (!empty($param['inputSkTanggalBerlaku']) AND $param['inputSkTanggalBerlaku'] != '') {
				$tanggalBerlaku = $param['inputSkTanggalBerlaku'];
				$this->db->set('TPPEN_TGL_BERLAKU_PENSIUN', "to_date('$tanggalBerlaku', 'DD-MM-YYYY')", FALSE);
			}
			if (!empty($param['selectSkPegawaiTtd']) AND $param['selectSkPegawaiTtd'] != '') {
				$kodePegawaiTtd = $param['selectSkPegawaiTtd'];
				$this->db->set('MST_PEGAWAI_MPG_KODE_TTD', $kodePegawaiTtd, FALSE);
			}
			if (!empty($param['inputSkNamaPengesah']) AND $param['inputSkNamaPengesah'] != '') {
				$namaPengesah = $param['inputSkNamaPengesah'];
				$this->db->set('TPPEN_NAMA_PENGESAH', $namaPengesah);
			}
			if (!empty($param['inputSkStatusFinal']) AND $param['inputSkStatusFinal'] == '1') {
				$this->db->set('TPPEN_STATUS_AJU', '3', FALSE);
			}
			if (!empty($param['fileName']) AND $param['fileName'] != '') {
				$fileName = $param['fileName'];
				$this->db->set('TPPEN_FILE_SK', $fileName);
			}
			$this->db->set('TPPEN_LASTUPDATE', 'SYSDATE', FALSE);
			$this->db->set('TPPEN_USERUPDATE', $userId, FALSE);
			$this->db->where('TPPEN_ID', $tppenId);
	    	$this->db->update('TRANS_PENGAJUAN_PENSIUN');

	    	// jika status final, maka insert ke TRANS_NONAKTIF_PEGAWAI
			if (!empty($param['inputSkStatusFinal']) AND $param['inputSkStatusFinal'] == '1') {
				$nextTnpId = $this->ora_get_sequence('SC_TRANS_NONAKTIF_PEGAWAI');
				$kodePegawaiPensiun = $dataPengajuan['kodePegawaiPensiun'];
				$tanggalBerlaku = $param['inputSkTanggalBerlaku'];

				$this->db->set('TNP_ID ', $nextTnpId, FALSE);
				$this->db->set('REF_NONAKTIF_PEG_RNP_KODE', '2', FALSE);
				$this->db->set('TNP_TANGGAL_MULAI', "to_date('$tanggalBerlaku', 'DD-MM-YYYY')", FALSE);
				$this->db->set('TNP_NOSURAT', $noSk);
				$this->db->set('TNP_INSERTDATE', 'SYSDATE', FALSE);
				$this->db->set('TNP_USERINSERT', $userId, FALSE);
				$this->db->set('TNP_LASTUPDATE', 'SYSDATE', FALSE);
				$this->db->set('TNP_USERUPDATE', $userId, FALSE);
				$this->db->set('TNP_TANGGAL_PENGAJUAN', 'SYSDATE', FALSE);
				$this->db->set('MST_PEGAWAI_MPG_KODE', $kodePegawaiPensiun, FALSE);
		    	$this->db->insert('TRANS_NONAKTIF_PEGAWAI');
			}
	    	$this->db->trans_complete();

			if ($this->db->trans_status() === FALSE) {
	            $this->db->trans_rollback();
			} else {
				$this->db->trans_commit();
				$response['status'] = TRUE;
				$response['msg'] = '';
			}
		} else {
			$response['msg'] = 'Pengajuan sudah final. Tidak bisa dilakukan update.';
		}
		return $response;
	}

	public function loadNamaFileSk($tppenId) {
		$query = $this->db->query("
			SELECT
				TPPEN.TPPEN_FILE_SK \"tppenId\",
				TPPEN.TPPEN_FILE_SK \"fileSk\"
			FROM TRANS_PENGAJUAN_PENSIUN TPPEN
			WHERE TPPEN.TPPEN_ID = '$tppenId'
		");
		$result = $query->row_array();
		return $result['fileSk'];
	}

	public function getStatusPengajuan($tppenId) {
		$query = $this->db->query("
			SELECT
				TPPEN.TPPEN_STATUS_AJU \"kodeStatusAju\",
				TPPEN.MST_PEGAWAI_MPG_KODE_PENSIUN \"kodePegawaiPensiun\"
			FROM TRANS_PENGAJUAN_PENSIUN TPPEN
			WHERE TPPEN.TPPEN_ID = '$tppenId'
		");
		$result = $query->row_array();
		return $result;
	}

	public function getStatusBatal($tppenId) {
		$query = $this->db->query("
			SELECT
				TPPEN.TPPEN_IS_BATAL \"kodeStatusBatal\"
			FROM TRANS_PENGAJUAN_PENSIUN TPPEN
			WHERE TPPEN.TPPEN_ID = '$tppenId'
		");
		$result = $query->row_array();
		return $result['kodeStatusBatal'];
	}


	// tab Info Pegawai
	public function loadInfoPegawai($tppenId) {
		$query = $this->db->query("
			SELECT
				MP.MPG_KODE \"kodePegawai\",
				MP.MPG_NAMA \"namaPegawai\",
				MP.MPG_NIP \"nip\",
				CASE
					WHEN TUP.MSU_NAMA IS NOT NULL THEN TUP.MSU_NAMA
					ELSE '-'
					END \"satker\",
				CASE
					WHEN MP.MPG_JK = 'L' THEN 'LAKI-LAKI'
					WHEN MP.MPG_JK = 'P' THEN 'PEREMPUAN'
					ELSE '-'
					END \"jenisKelamin\",
				CASE
					WHEN MP.MPG_TMP_LAHIR IS NOT NULL THEN upper(MP.MPG_TMP_LAHIR)
					ELSE '-'
					END \"tempatLahir\",
				CASE
					WHEN MP.MPG_TGL_LAHIR IS NOT NULL THEN to_char(MP.MPG_TGL_LAHIR,'DD-MM-YYYY')
					ELSE '-'
					END \"tanggalLahir\",
				upper(RJPG.RJPG_NAMA) \"status\",
				CASE
					WHEN TGP.RGPG_NAMA IS NOT NULL THEN upper(TGP.RGPG_NAMA)
					ELSE '-'
					END \"golongan\",
				MP.MPG_HP \"noHp\"
			FROM MST_PEGAWAI MP
			LEFT JOIN (
				SELECT
					SUB_TUP.MST_PEGAWAI_MPG_KODE,
					SUB_TUP.MST_UNIT_MSU_KODE,
					MU.MSU_NAMA,
					ROW_NUMBER() OVER (PARTITION BY SUB_TUP.MST_PEGAWAI_MPG_KODE ORDER BY SUB_TUP.TUP_TGL_SKMULAI DESC) RN
				FROM TRANS_UNIT_PEGAWAI SUB_TUP
				LEFT JOIN MST_UNIT MU ON SUB_TUP.MST_UNIT_MSU_KODE = MU.MSU_KODE
				WHERE SUB_TUP.TUP_ISAKTIF = '1'
				) TUP ON TUP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE AND TUP.RN = 1
			LEFT JOIN (
				SELECT 
					SUB_TGP.TGP_ID,
					SUB_TGP.MST_PEGAWAI_MPG_KODE,
					SUB_RGP.RGPG_KODE,
					SUB_RGP.RGPG_NAMA,
					ROW_NUMBER() OVER (PARTITION BY MST_PEGAWAI_MPG_KODE ORDER BY TGP_ID DESC) RN
				FROM TRANS_GOLONGAN_PEGAWAI SUB_TGP
				JOIN REF_GOLONGAN_PEGAWAI SUB_RGP ON REF_GOLONGAN_PEGAWAI_RGPG_KODE = RGPG_KODE
				WHERE SUB_TGP.TGP_ISAKTIF = '1'
				) TGP ON TGP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE AND TGP.RN = '1'
			LEFT JOIN REF_STATUS_PEGAWAI RJPG ON RJPG.RJPG_KODE = MP.REF_STATUS_PEG_RSPG_KODE
			JOIN TRANS_PENGAJUAN_PENSIUN TPPEN ON TPPEN.MST_PEGAWAI_MPG_KODE_PENSIUN = MP.MPG_KODE
			WHERE TPPEN.TPPEN_ID = '$tppenId'
		");
		return $query;
	}


	// tab Info Dokumen
	public function loadDokumen($tppenId) {
		$query = $this->db->query("
			SELECT
				RSDP.RDSP_KODE \"kodeDokumen\",
				RSDP.RSDP_NAMA \"kategoriDokumen\",
				RSDP.RSDP_STATUS_DOKUMEN \"kodeUploader\",
				RSDP.RSDP_IS_DIBUAT_SDM \"dibuatSdm\",
				CASE
					WHEN RSDP.RSDP_STATUS_DOKUMEN = '1' THEN 'dari SDM'
					WHEN RSDP.RSDP_STATUS_DOKUMEN = '2' THEN 'dari Pegawai'
					END AS \"uploader\",
				DTDP.DTDP_ID \"dtdpId\",
				DTDP.DTDP_FILE \"namaFile\",
				DTDP_SDM.DTDP_ID \"dtdpIdSdm\",
				DTDP_SDM.DTDP_FILE \"namaFileSdm\",
				to_char(DTDP.DTDP_TGL, 'DD-MM-YYYY') \"tanggalUpload\",
				DTDP.DTDP_STATUS \"kodeStatusVerif\",
				CASE WHEN DTDP.DTDP_STATUS = '1' THEN 'Valid'
					WHEN DTDP.DTDP_STATUS = '2' THEN 'Tidak Valid'
					WHEN DTDP.DTDP_STATUS = '0' THEN 'Belum Verif'
					END AS \"statusVerif\",
				to_char(DTDP.DTDP_TGL_VERIF, 'DD-MM-YYYY') \"tglVerif\",
				DTDP.DTDP_USER_VERIF \"userVerif\",
				MU.MU_NAMALENGKAP \"namaUploader\",
				CASE WHEN RSDP.RDSP_KODE IN ('3','4','5','6','7','8','9','10','11','14','21','22','23','24','25','26','27','28','29','32','38','39','40','41','42','43','44','45','46','49','56','57','58','59','60','61','62','63','64','67','76','77','78','79','80','81','82','83','84','87', '93', '94', '95', '96', '97', '98', '99', '100', '101', '102', '103', '104', '105', '106', '107') THEN '1'
					ELSE '0' END AS \"isCariSimetris\",
				CASE WHEN RSDP.RDSP_KODE IN ('10','45','63','83','28') THEN 'aktaKelahiran'
					WHEN RSDP.RDSP_KODE IN ('9','44','62','82','27') THEN '07'
					WHEN RSDP.RDSP_KODE IN ('11','29','64','84','46') THEN '38'
					WHEN RSDP.RDSP_KODE IN ('8','43','61','81','26') THEN '05'
					WHEN RSDP.RDSP_KODE IN ('42','60','25','80','7') THEN '04'
					WHEN RSDP.RDSP_KODE IN ('93', '94', '95', '96', '97') THEN '31'
					WHEN RSDP.RDSP_KODE IN ('98', '99', '100', '101', '102', '103', '104', '105', '106', '107') THEN '01'
					WHEN RSDP.RDSP_KODE IN ('3','4','5','21','22','23','38','39','40','56','57','58','76','77','78') THEN 'skKenaikan'
					WHEN RSDP.RDSP_KODE IN ('6','41','59','79','24') THEN 'skKgb'
					WHEN RSDP.RDSP_KODE IN ('14','49','67','87','32') THEN 'penilaian' 
					END AS \"jenisFileUpload\",
				(SELECT TPPEN.MST_PEGAWAI_MPG_KODE_PENSIUN FROM TRANS_PENGAJUAN_PENSIUN TPPEN WHERE TPPEN.TPPEN_ID = '$tppenId') AS \"kodePegawai\",
				(SELECT TPPEN.TPPEN_IS_BATAL FROM TRANS_PENGAJUAN_PENSIUN TPPEN WHERE TPPEN.TPPEN_ID = '$tppenId') AS \"isBatalPengajuan\",
				DTDP.RN \"dokKe\"
			FROM REF_DOK_SYARAT_PENSIUN RSDP
			LEFT JOIN(
				SELECT
					SUB_DTDP.*,
					ROW_NUMBER() OVER (PARTITION BY SUB_DTDP.REF_DOK_SYARAT_PENSI_RDSP_KODE ORDER BY SUB_DTDP.DTDP_LASTUPDATE DESC) RN
				FROM DET_TRANS_DOK_PENSIUN SUB_DTDP
				WHERE SUB_DTDP.TRANS_PENGAJU_PENSIUN_TPPEN_ID = '$tppenId'
				AND NOT substr(SUB_DTDP.DTDP_FILE, 1, 4) = 'form'
			) DTDP ON DTDP.REF_DOK_SYARAT_PENSI_RDSP_KODE = RSDP.RDSP_KODE AND DTDP.RN <= (CASE WHEN RSDP.RDSP_KODE IN (10, 45, 63, 83, 28) THEN 2 ELSE 1 END)

			LEFT JOIN(
				SELECT
					SUB_DTDP.*,
					ROW_NUMBER() OVER (PARTITION BY SUB_DTDP.REF_DOK_SYARAT_PENSI_RDSP_KODE ORDER BY SUB_DTDP.DTDP_LASTUPDATE DESC) RN
				FROM DET_TRANS_DOK_PENSIUN SUB_DTDP
				WHERE SUB_DTDP.TRANS_PENGAJU_PENSIUN_TPPEN_ID = '$tppenId'
				AND substr(SUB_DTDP.DTDP_FILE, 1, 4) = 'form'
			) DTDP_SDM ON DTDP_SDM.REF_DOK_SYARAT_PENSI_RDSP_KODE = RSDP.RDSP_KODE AND DTDP_SDM.RN = 1
			LEFT JOIN MST_USER MU ON MU.MU_USERID = DTDP.DTDP_USERUPDATE
			WHERE RSDP.RSDP_ISAKTIF = '1'
			AND RSDP.REF_KAT_PENSIUN_RKPEN_KODE = (
				SELECT TPPEN.REF_KAT_PENSIUN_RKPEN_KODE
				FROM TRANS_PENGAJUAN_PENSIUN TPPEN
				WHERE TPPEN.TPPEN_ID = '$tppenId'
			)
			ORDER BY RSDP.RSDP_STATUS_DOKUMEN DESC, to_number(RSDP.RDSP_KODE) ASC
		");
		return $query;
	}

	public function insertDokumen($tppenId, $kodeDokumen, $namaFile, $pendukung = '0') {
		$userId = $this->session->userdata('userid');
		$nextDtdpId = $this->ora_get_sequence('SC_DET_TRANS_DOK_PENSIUN');

		$dtdpId = $this->getDtdpId($tppenId, $kodeDokumen, $pendukung);
		if ($dtdpId) {
			$this->updateDokumen($dtdpId, $namaFile);
		} else {
			$this->db->trans_start();
			$this->db->set('DTDP_ID', $nextDtdpId, FALSE);
			$this->db->set('TRANS_PENGAJU_PENSIUN_TPPEN_ID', $tppenId, FALSE);
			$this->db->set('REF_DOK_SYARAT_PENSI_RDSP_KODE', $kodeDokumen, FALSE);
			$this->db->set('DTDP_FILE', "'$namaFile'", FALSE);
			$this->db->set('DTDP_TGL', 'SYSDATE', FALSE);
			$this->db->set('DTDP_STATUS', '0', FALSE);
			$this->db->set('DTDP_TGL_VERIF', 'NULL', FALSE);
			$this->db->set('DTDP_USER_VERIF', 'NULL', FALSE);
			$this->db->set('DTDP_INSERTDATE', 'SYSDATE', FALSE);
			$this->db->set('DTDP_USERINSERT', $userId, FALSE);
			$this->db->set('DTDP_LASTUPDATE', 'SYSDATE', FALSE);
			$this->db->set('DTDP_USERUPDATE', $userId, FALSE);
	    	$this->db->insert('DET_TRANS_DOK_PENSIUN');
	    	$this->db->trans_complete();

			if ($this->db->trans_status() === FALSE) {
	            $this->db->trans_rollback();
				return FALSE;
			} else {
				$this->db->trans_commit();
				return TRUE;
			}
		}
	}

	public function updateDokumen($dtdpId, $namaFile) {
		$userId = $this->session->userdata('userid');

		$this->db->trans_start();
		$this->db->set('DTDP_FILE', "'$namaFile'", FALSE);
		$this->db->set('DTDP_TGL', 'SYSDATE', FALSE);
		$this->db->set('DTDP_STATUS', '0', FALSE);
		$this->db->set('DTDP_LASTUPDATE', 'SYSDATE', FALSE);
		$this->db->set('DTDP_USERUPDATE', $userId, FALSE);
		$this->db->set('DTDP_TGL_VERIF', 'NULL', FALSE);
		$this->db->set('DTDP_USER_VERIF', 'NULL', FALSE);

		$this->db->where('DTDP_ID', $dtdpId);
    	$this->db->update('DET_TRANS_DOK_PENSIUN');
    	$this->db->trans_complete();

		if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
			return FALSE;
		} else {
			$this->db->trans_commit();
			return TRUE;
		}
	}

	function getDtdpId($tppenId, $kodeDokumen, $pendukung) {
		$clause = "";
		if ($pendukung == '1') {
			$clause = "AND substr(DTDP.DTDP_FILE, 1, 4) = 'form'";
		} else {
			$clause = "AND NOT substr(DTDP.DTDP_FILE, 1, 4) = 'form'";
		}
		$query = $this->db->query("
			SELECT
				DTDP.DTDP_ID \"dtdpId\"
			FROM DET_TRANS_DOK_PENSIUN DTDP
			WHERE DTDP.TRANS_PENGAJU_PENSIUN_TPPEN_ID = '$tppenId'
				AND DTDP.REF_DOK_SYARAT_PENSI_RDSP_KODE = '$kodeDokumen'
				$clause
		");
		$result = $query->row_array();
		return $result['dtdpId'];
	}

	public function verifDokumen($param) {
		$userId = $this->session->userdata('userid');
		$dtdpId = $param['dtdpId'];
		$verif = '0';
		if ($param['verif'] == 'Valid') {
			$verif = '1';
		} else if ($param['verif'] == 'Tidak Valid') {
			$verif = '2';
		}

		$this->db->trans_start();
		$this->db->set('DTDP_TGL', 'SYSDATE', FALSE);
		$this->db->set('DTDP_STATUS', $verif, FALSE);
		$this->db->set('DTDP_TGL_VERIF', 'SYSDATE', FALSE);
		$this->db->set('DTDP_USER_VERIF', $userId, FALSE);
		$this->db->where('DTDP_ID', $dtdpId);
    	$this->db->update('DET_TRANS_DOK_PENSIUN');
    	$this->db->trans_complete();

		if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
			return FALSE;
		} else {
			$this->db->trans_commit();
			return TRUE;
		}
	}

	public function lengkapDokumen($tppenId) {
		$this->db->trans_start();
		$this->db->set('TPPEN_IS_LENGKAP_BERKAS', '1', FALSE);
		$this->db->set('TPPEN_TGL_LENGKAP_BERKAS', 'SYSDATE', FALSE);
		$this->db->where('TPPEN_ID', $tppenId);
    	$this->db->update('TRANS_PENGAJUAN_PENSIUN');
    	$this->db->trans_complete();

		if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
			return FALSE;
		} else {
			$this->db->trans_commit();
			return TRUE;
		}
	}

	public function loadNamaFileDokumen($dtdpId) {
		$query = $this->db->query("
			SELECT
				DTDP.DTDP_ID \"dtdpId\",
				DTDP.DTDP_FILE \"namaFile\",
				TPPEN.MST_PEGAWAI_MPG_KODE_PENSIUN \"kodePegawai\"
			FROM DET_TRANS_DOK_PENSIUN DTDP
			JOIN TRANS_PENGAJUAN_PENSIUN TPPEN ON TPPEN.TPPEN_ID = DTDP.TRANS_PENGAJU_PENSIUN_TPPEN_ID 
			WHERE DTDP.DTDP_ID = '$dtdpId'
		");
		$result = $query->row_array();
		return $result;
	}

	public function simpanTransKirimMessage($param) {
		$userId = $this->session->userdata('userid');
		$tkmrsId = $this->ora_get_sequence('SC_TRANS_KIRIM_MESSAGE_RS');
		$tppenId = $param['tppenId'];
		$pesan = $param['pesan'];
		$judul = 'Pengajuan Pensiun';
		$namaTabel = 'TRANS_PENGAJUAN_PENSIUN';

		$this->db->trans_start();
		$this->db->set('TKMRS_ID', $tkmrsId, FALSE);
		$this->db->set('TKMRS_ISI', "'$pesan'", FALSE);
		$this->db->set('TKMRS_TGL_RENCANA_KIRIM', 'SYSDATE', FALSE);
		// $this->db->set('TKMRS_TGL_KIRIM', 'SYSDATE', FALSE);
		$this->db->set('TKMRS_USER_KIRIM', $userId);
		$this->db->set('TKMRS_SOURCE', '1'); // 1=Simetris, 2=Simetriss.net
		$this->db->set('TKMRS_LASTUPDATE', 'SYSDATE', FALSE);
		$this->db->set('TKMRS_USERUPDATE', $userId);
		$this->db->set('TKMRS_JUDUL', $judul);
		$this->db->set('TKMRS_NAMA_TABEL', $namaTabel);
		$this->db->set('TKMRS_ID_TABEL', $tppenId);
		$this->db->insert('TRANS_KIRIM_MESSAGE_RS');
    	$this->db->trans_complete();

		if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
			return FALSE;
		} else {
			$this->db->trans_commit();
			return TRUE;
		}
	}

	public function loadRiwayatKirimMessage($tppenId) {
		$query = $this->db->query("
			SELECT
				TKMRS.TKMRS_ID \"tkmrsId\",
				TKMRS.TKMRS_ID_TABEL \"tppenId\",
				TKMRS.TKMRS_ISI \"pesan\",
				to_char(TKMRS.TKMRS_TGL_RENCANA_KIRIM, 'DD-MM-YYYY') \"tglRencanaKirim\",
				to_char(TKMRS.TKMRS_TGL_RENCANA_KIRIM, 'HH24:MI') \"jamRencanaKirim\"
			FROM TRANS_KIRIM_MESSAGE_RS TKMRS
			WHERE TKMRS.TKMRS_NAMA_TABEL = 'TRANS_PENGAJUAN_PENSIUN'
			AND TKMRS.TKMRS_ID_TABEL = '$tppenId'
			ORDER BY TKMRS.TKMRS_TGL_RENCANA_KIRIM DESC
		");
		return $query;
	}

	public function getFileDokumenLain($id) {
		$query = $this->db->query("
			SELECT
				TUFP_LOKASI_FILE || '/' ||TUFP_NAMA_FILE \"namaFile\"
			FROM TRANS_UPLOAD_FILE_PEGAWAI
			WHERE TUFP_ID = '$id'
		");
		$result = $query->row_array();
		return $result['namaFile'];
	}

	public function getSettingFtp($namaFungsi) {
		$query = $this->db->query("
			SELECT
				SFSSERV.SFSSERV_KODE,
				SFSSERV.SFSSERV_LOKASI_SERVER,
				SFSSERV.SFSSERV_USERNAME,
				SFSSERV.SFSSERV_PASSWORD,
				SFSSERV.SFSSERV_PORT,
				SFSSERV.SFSSERV_FOLDER
			FROM SET_FILE_SHARING_SERVER SFSSERV
			WHERE SFSSERV.SFSSERV_ISAKTIF = '1'
			AND lower(SFSSERV.SFSSERV_NAMA_FUNGSI) = lower('$namaFungsi')
		");
		$result = $query->row_array();
		return $result;
	}

	public function getFileSkKenaikan($id) {
		$query = $this->db->query("
			SELECT
				TGP_FILE_SK \"namaFile\"
			FROM TRANS_GOLONGAN_PEGAWAI
			WHERE TGP_ID = '$id'
		");
		$result = $query->row_array();
		return $result['namaFile'];
	}

	public function getFileSkKgb($id) {
		$query = $this->db->query("
			SELECT
				TKGB_FILE \"namaFile\"
			FROM TRANS_KENAIKAN_GAJI_BERKALA
			WHERE TKGB_ID = '$id'
		");
		$result = $query->row_array();
		return $result['namaFile'];
	}

	public function getFilePenilaian($id) {
		$query = $this->db->query("
			SELECT
				TPKP_FILE \"namaFile\"
			FROM TRANS_PENILAIAN_KINERJA_PEG
			WHERE TPKP_ID = '$id'
		");
		$result = $query->row_array();
		return $result['namaFile'];
	}

	public function getFileAktaKelahiran($id) {
		$query = $this->db->query("
			SELECT
				MKP_FILE_AKTA_LAHIR \"namaFile\"
			FROM MST_KELUARGA_PEGAWAI
			WHERE MKP_KODE = '$id'
		");
		$result = $query->row_array();
		return $result['namaFile'];
	}

	public function cekPengajuanPegawai($kodePegawai) {
		$query = $this->db->query("
			SELECT TPPEN_ID
			FROM TRANS_PENGAJUAN_PENSIUN
			WHERE MST_PEGAWAI_MPG_KODE_PENSIUN = '$kodePegawai'
				AND nvl(TPPEN_IS_BATAL, '0') = '0'
		");
		$result = $query->result_array();
		if ($result) {
			return FALSE;
		} else {
			return TRUE;
		}
	}
}