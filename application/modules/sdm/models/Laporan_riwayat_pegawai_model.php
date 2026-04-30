<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Laporan_riwayat_pegawai_model extends MY_Model {

	public function __construct() {
		parent::__construct();
		$this->db = $this->load->database('sdm', true);
	}

	public function loadStatusPegawaiAll() {
		$query = $this->db->query("
			SELECT
				RSP.RJPG_KODE \"kodeStatus\",
				RSP.RJPG_NAMA \"namaStatus\",
				RSP.RSPG_NO_URUT_TAMPIL \"noUrutStatus\",
				RSP.RJPG_ISAKTIF \"isAktif\"
			FROM REF_STATUS_PEGAWAI RSP
			WHERE RSP.RJPG_ISAKTIF = '1'
			ORDER BY RSP.RSPG_NO_URUT_TAMPIL ASC
			");
		return $query;
	}

	public function loadPegawaiByMstUnit($unit, $status) {
		$where = "WHERE MSU.MSU_KODE = '" . $unit . "'";
		if (!empty($status) && $status != 0) {
			$where .= " AND MP.REF_STATUS_PEG_RSPG_KODE = '$status'";
		}
		$query = $this->db->query("
			SELECT
				MP.MPG_KODE \"kodePegawai\",
				CASE WHEN (MP.MPG_GELAR_DEPAN IS NOT NULL AND NOT MP.MPG_GELAR_DEPAN = ' ') THEN MP.MPG_GELAR_DEPAN END ||
					CASE WHEN (MP.MPG_GELAR_DEPAN IS NOT NULL AND NOT MP.MPG_GELAR_DEPAN = ' ') THEN ' ' END ||
					INITCAP(MP.MPG_NAMA) ||
					CASE WHEN MP.MPG_GELAR_BELAKANG IS NOT NULL THEN ', ' ||
					MP.MPG_GELAR_BELAKANG ELSE '' END AS \"namaPegawai\",
				MP.REF_STATUS_PEG_RSPG_KODE \"kodeStatus\",
				RJPG.RJPG_NAMA \"status\"
			FROM MST_PEGAWAI MP
			LEFT JOIN TRANS_UNIT_PEGAWAI TUP ON TUP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE 
				AND TUP.TUP_TGL_SKMULAI < SYSDATE
				AND (TUP.TUP_TGL_SKAKHIR > SYSDATE OR TUP.TUP_TGL_SKAKHIR IS NULL)
			LEFT JOIN MST_UNIT MSU ON MSU.MSU_KODE = TUP.MST_UNIT_MSU_KODE
			LEFT JOIN REF_STATUS_PEGAWAI RJPG ON RJPG.RJPG_KODE = MP.REF_STATUS_PEG_RSPG_KODE
			$where
			ORDER BY MP.MPG_NAMA
			");
		return $query;
	}

	public function loadIdentitasPribadi($unit, $statusPegawai, $kodePegawai) {
		$where = array();

		if (!empty($unit) && $unit != 0) {
			$where[] = "TUP.MST_UNIT_MSU_KODE = '" . $unit . "'";
		}

		if  (!empty($statusPegawai) && $statusPegawai != 0) {
			$where[] = "MP.REF_STATUS_PEG_RSPG_KODE = '" . $statusPegawai . "'";
		}

		if (!empty($kodePegawai) && $kodePegawai != 0) {
			$where[] = "MP.MPG_KODE = '" . $kodePegawai . "'";
		}

		$clause = "";
		if (count($where)) {
			$clause .= 'WHERE (' . implode(' AND ', $where).')';
		}

		$query = $this->db->query("
			SELECT
				MP.MPG_KODE \"kodePegawai\",
				MP.MPG_NIP \"nip\",
				'-' \"noKartuPegawai\",							-- no kartu pegawai
				MP.MPG_NOKTP \"nik\",
				MP.MPG_NO_NPWP \"npwp\",
				MP.MPG_EMAIL \"email\",
				MP.MPG_NAMA \"nama\",
				MP.MPG_GELAR_DEPAN \"gelarDepan\",
				MP.MPG_GELAR_BELAKANG \"gelarBelakang\",
				MP.MPG_JK \"jenisKelamin\",
				MP.MPG_TMP_LAHIR \"tempatLahir\",
				MP.MPG_TGL_LAHIR \"tanggalLahir\",
				MP.REF_AGAMA_RAG_KODE \"kodeAgama\",
				RAG.RAG_NAMA \"agama\",
				MP.REF_MARITAL_RMA_KODE \"kodeMarital\",
				RM.RMA_NAMA \"marital\",
				MP.MPG_ALAMAT \"alamat\",
				MP.MPG_RT \"rt\",
				MP.MPG_RW \"rw\",
				MP.REF_KELURAHAN_RKL_KODE \"kodeKelurahan\",
				RKL.RKL_NAMA \"kelurahan\",
				MP.REF_KECAMATAN_RKC_KODE \"kodeKecamatan\",
				RKC.RKC_NAMA \"kecamatan\",
				MP.REF_KOTAKAB_RKO_KODE \"kodeKabupaten\",
				RKO.RKO_NAMA \"kabupaten\",
				MP.REF_PROPINSI_RPR_KODE \"kodePropinsi\",
				RPR.RPR_NAMA \"propinsi\",
				MP.MPG_KODEPOS \"kodepos\",
				MP.MPG_HP \"hp\",
				'-' \"kontakDarurat\",							-- kontakDarurat
				-- MP.MPG_FOTO \"foto\"
				'-' \"foto\"
			FROM MST_PEGAWAI MP
			LEFT JOIN REF_AGAMA RAG ON RAG.RAG_KODE = MP.REF_AGAMA_RAG_KODE
			LEFT JOIN REF_MARITAL RM ON RM.RMA_KODE = MP.REF_MARITAL_RMA_KODE
			LEFT JOIN REF_KELURAHAN RKL ON RKL.RKL_KODE = MP.REF_KELURAHAN_RKL_KODE 
			LEFT JOIN REF_KECAMATAN RKC ON RKC.RKC_KODE = MP.REF_KECAMATAN_RKC_KODE
			LEFT JOIN REF_KOTAKAB RKO ON RKO.RKO_KODE = MP.REF_KOTAKAB_RKO_KODE
			LEFT JOIN REF_PROPINSI RPR ON RPR.RPR_KODE = MP.REF_PROPINSI_RPR_KODE
			LEFT JOIN TRANS_UNIT_PEGAWAI TUP ON TUP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE
				AND TUP.TUP_TGL_SKMULAI < SYSDATE
				AND (TUP.TUP_TGL_SKAKHIR > SYSDATE OR TUP.TUP_TGL_SKAKHIR IS NULL)
			$clause
			");
		return $query;
	}

	public function loadKepegawaian($unit, $statusPegawai, $kodePegawai) {
		$where = array();

		if (!empty($unit) && $unit != 0) {
			$where[] = "TUP.MST_UNIT_MSU_KODE = '" . $unit . "'";
		}

		if  (!empty($statusPegawai) && $statusPegawai != 0) {
			$where[] = "MP.REF_STATUS_PEG_RSPG_KODE = '" . $statusPegawai . "'";
		}

		if (!empty($kodePegawai) && $kodePegawai != 0) {
			$where[] = "MP.MPG_KODE = '" . $kodePegawai . "'";
		}

		$clause = "";
		if (count($where)) {
			$clause .= 'WHERE (' . implode(' AND ', $where).')';
		}

		$query = $this->db->query("
			SELECT
				MP.MPG_NIP \"nip\",
				MP.MPG_KODE \"kodePegawai\",
				MP.MPG_NAMA \"namaPegawai\",
				SUB_TGP_CPNS.TGP_TGL_SKMULAI \"tmtCpns\",
				SUB_TGP_PNS.TGP_TGL_SKMULAI \"tmtPns\",
				to_char(SUB_TK.TKTK_TGL_AWAL, 'DD-MM-YYYY') \"tanggalMasuk\",
				RJPG.RJPG_NAMA \"statusPegawai\",
				SUB_TGP.RGPG_NAMA \"golongan\",
				to_char(SUB_TGP.TGP_TGL_SKMULAI, 'DD-MM-YYYY') \"tmtGolongan\",
				SUB_TGP.TGP_MASA_JABATAN \"masaKerjaGolongan\",
				to_char(SUB_TKGB.TKGB_TGL_TMT, 'DD-MM-YYYY') \"tmtKgbTerakhir\",
				MSU.MSU_NAMA \"satker\",
				'-' \"pendidikanDiangkat\",
				'-' \"statusTubel\"
			FROM MST_PEGAWAI MP
			LEFT JOIN (
				SELECT *
				FROM (
					SELECT
						TGP.MST_PEGAWAI_MPG_KODE,
						TGP.TGP_TGL_SKMULAI,
						RGPG.RGPG_NAMA,
						ROW_NUMBER() OVER (PARTITION BY TGP.MST_PEGAWAI_MPG_KODE ORDER BY TGP.TGP_TGL_SKMULAI DESC) RN
					FROM TRANS_GOLONGAN_PEGAWAI TGP
					LEFT JOIN REF_GOLONGAN_PEGAWAI RGPG ON RGPG.RGPG_KODE = TGP.REF_GOLONGAN_PEGAWAI_RGPG_KODE
					WHERE RGPG.RGPG_KODE = '35'
					) CORE_TGP
				WHERE CORE_TGP.RN = 1
				) SUB_TGP_CPNS ON SUB_TGP_CPNS.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE
			LEFT JOIN (
				SELECT *
				FROM (
					SELECT
						TGP.MST_PEGAWAI_MPG_KODE,
						TGP.TGP_TGL_SKMULAI,
						RGPG.RGPG_NAMA,
						ROW_NUMBER() OVER (PARTITION BY TGP.MST_PEGAWAI_MPG_KODE ORDER BY TGP.TGP_TGL_SKMULAI DESC) RN
					FROM TRANS_GOLONGAN_PEGAWAI TGP
					LEFT JOIN REF_GOLONGAN_PEGAWAI RGPG ON RGPG.RGPG_KODE = TGP.REF_GOLONGAN_PEGAWAI_RGPG_KODE
					WHERE RGPG.RGPG_KODE = '36'
					) CORE_TGP
				WHERE CORE_TGP.RN = 1
				) SUB_TGP_PNS ON SUB_TGP_PNS.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE
			LEFT JOIN (
				SELECT *
				FROM (
					SELECT
						TK.MST_PEG_MPG_KODE,
						TK.TKTK_TGL_AWAL,
						ROW_NUMBER() OVER (PARTITION BY TK.MST_PEG_MPG_KODE ORDER BY TK.TKTK_TGL_AWAL ASC) RN
					FROM TRANS_KETENAGAKERJAAN TK
					WHERE TK.TKTK_TGL_AWAL IS NOT NULL
					) CORE_TK
				WHERE CORE_TK.RN = 1
				) SUB_TK ON SUB_TK.MST_PEG_MPG_KODE = MP.MPG_KODE
			LEFT JOIN (
				SELECT *
				FROM (
					SELECT
						TGP.MST_PEGAWAI_MPG_KODE,
						TGP.TGP_TGL_SKMULAI,
						RGPG.RGPG_NAMA,
						TGP.TGP_MASA_JABATAN,
						ROW_NUMBER() OVER (PARTITION BY TGP.MST_PEGAWAI_MPG_KODE ORDER BY TGP.TGP_TGL_SKMULAI DESC) RN
					FROM TRANS_GOLONGAN_PEGAWAI TGP
					LEFT JOIN REF_GOLONGAN_PEGAWAI RGPG ON RGPG.RGPG_KODE = TGP.REF_GOLONGAN_PEGAWAI_RGPG_KODE
					WHERE TGP.TGP_ISAKTIF = '1'
					) CORE_TGP
				WHERE CORE_TGP.RN = 1
				) SUB_TGP ON SUB_TGP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE
			LEFT JOIN (
				SELECT *
				FROM (
					SELECT
						TKGB.MST_PEGAWAI_MPG_KODE,
						TKGB.TKGB_TGL_TMT,
						ROW_NUMBER() OVER (PARTITION BY TKGB.MST_PEGAWAI_MPG_KODE ORDER BY TKGB.TKGB_TGL_TMT DESC) RN
					FROM TRANS_KENAIKAN_GAJI_BERKALA TKGB
					WHERE TKGB.TKGB_IS_AKTIF = '1'
					) CORE_TKGB
				WHERE CORE_TKGB.RN = 1
				) SUB_TKGB ON SUB_TKGB.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE
			LEFT JOIN TRANS_UNIT_PEGAWAI TUP ON TUP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE 
				AND TUP.TUP_TGL_SKMULAI < SYSDATE
				AND (TUP.TUP_TGL_SKAKHIR > SYSDATE OR TUP.TUP_TGL_SKAKHIR IS NULL)
			LEFT JOIN MST_UNIT MSU ON MSU.MSU_KODE = TUP.MST_UNIT_MSU_KODE
			LEFT JOIN REF_STATUS_PEGAWAI RJPG ON RJPG.RJPG_KODE = MP.REF_STATUS_PEG_RSPG_KODE
			$clause
			");
		return $query;
	}

	public function loadTempatKerja($unit, $statusPegawai, $kodePegawai) {
		$clause = "";

		if(!empty($unit) && $unit != 0) {
			$clause .= " AND MSU.MSU_KODE = '" . $unit . "'";
		}

		if  (!empty($statusPegawai) && $statusPegawai != 0) {
			$clause .= " AND MP.REF_STATUS_PEG_RSPG_KODE = '" . $statusPegawai . "'";
		}

		if(!empty($kodePegawai) && $kodePegawai != 0) {
			$clause .= " AND TUP.MST_PEGAWAI_MPG_KODE = '" . $kodePegawai . "'";
		}

		$query = $this->db->query("
			SELECT
				TUP.TUP_ID \"id\",
				MP.MPG_NIP \"nip\",
				TUP.MST_PEGAWAI_MPG_KODE \"kodePegawai\",
				MP.MPG_NAMA \"namaPegawai\",
				'-' \"tglTugasUnitKerja\",
				to_char(TUP.TUP_TGL_SKMULAI, 'DD-MM-YYYY') \"tglTmt\",
				CASE
					WHEN MSU.MSU_JENIS_UNIT = '1' THEN 'Direktorat'
					WHEN MSU.MSU_JENIS_UNIT = '2' THEN 'Satker'
					WHEN MSU.MSU_JENIS_UNIT = '3' THEN 'Instalasi'
					WHEN MSU.MSU_JENIS_UNIT = '4' THEN 'Sub Bagian (satker)'
					WHEN MSU.MSU_JENIS_UNIT = '5' THEN 'Sub Bagian (instalasi)'
					END \"jenisUnit\",
				MSU.MSU_KODE \"kodeUnit\",
				MSU.MSU_NAMA \"namaUnit\",
				'-' \"unitKerja\"
			FROM TRANS_UNIT_PEGAWAI TUP
			LEFT JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TUP.MST_PEGAWAI_MPG_KODE
			LEFT JOIN MST_UNIT MSU ON MSU.MSU_KODE = TUP.MST_UNIT_MSU_KODE
			WHERE TUP.TUP_ISAKTIF = '1'
			$clause
			ORDER BY TUP.TUP_TGL_SKMULAI DESC
			");
		return $query;
	}

	public function loadDiklatTeknis($kodePegawai) {
		$query = $this->db->query("
			SELECT
				TUPU.TUPU_ID \"id\",
				PEG.NIP \"nipLama\",
				MP.MPG_NIP \"nipBaru\",
				MP.MPG_KODE \"kodePegawai\",
				MP.MPG_NAMA \"namaPegawai\",
				'-' \"kategori\",
				TUPU.MST_BID_PLTHAN_MBP_KODE \"kodeKategori\",
				MBP.MBP_NAMA \"kategori\",
				TUPU.TUPU_NAMA_PELATIHAN \"namaPelatihan\",
				TUPU.TUPU_NAMA_PENYELENGGARA \"penyelenggara\",
				TUPU.REF_NEGARA_RNE_KODE \"kodeNegara\",
				RNE.RNE_NAMA \"negara\",
				TUPU.REF_JNS_KEG_PLTHAN_RJKP_KODE \"kodeJenisPelatihan\",
				RJKP.RJKP_NAMA \"jenisPelatihan\",
				'-' \"tahunSertifikat\",
				TUPU.TUPU_JUMLAH_JAM \"jumlahJam\"
			FROM TRANS_USULAN_PELATIHAN_UNIT TUPU
			LEFT JOIN TRANS_PESERTA_PELATIHAN_UNIT TPPU ON TPPU.TR_USUL_LTH_UNIT_TUPU_ID = TUPU.TUPU_ID
			LEFT JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TPPU.MST_PEGAWAI_MPG_KODE
			LEFT JOIN PEGAWAI PEG ON PEG.NIP_NEW = MP.MPG_NIP
			LEFT JOIN MST_BIDANG_PELATIHAN MBP ON MBP.MBP_KODE = TUPU.MST_BID_PLTHAN_MBP_KODE
			LEFT JOIN REF_NEGARA RNE ON RNE.RNE_KODE = TUPU.REF_NEGARA_RNE_KODE
			LEFT JOIN REF_JENIS_KEG_PELATIHAN RJKP ON RJKP.RJKP_KODE = TUPU.REF_JNS_KEG_PLTHAN_RJKP_KODE
			WHERE TPPU.MST_PEGAWAI_MPG_KODE = '$kodePegawai'
			");
		return $query;
	}

	public function loadPenghargaan($kodePegawai) {
		$query = $this->db->query("
			SELECT
				TPENGP.TPENGP_ID \"id\",
				PEG.NIP \"nipLama\",
				MP.MPG_NIP \"nipBaru\",
				TPENGP.MST_PEGAWAI_MPG_KODE \"kodePegawai\",
				MP.MPG_NAMA \"namaPegawai\",
				RJPENG.REF_KAT_PENG_RKPENG_KODE \"kodePelaksana\",
				RKPENG.RKPENG_NAMA \"namaPelaksana\",
				TPENGP.REF_JNS_PENG_RJPENG_KODE \"kodeJenisPenghargaan\",
				RJPENG.RJPENG_NAMA \"jenisPenghargaan\",
				'-' \"tandaJasa\",
				TPENGP.TPENGP_NO_SK \"noSk\",
				to_char(TPENGP.TPENGP_TGL_SK, 'DD-MM-YYYY') \"tglSk\",
				TPENGP.RJPENG_KETERANGAN \"ket\"
			FROM TRANS_PENGHARGAAN_PEGAWAI TPENGP
			LEFT JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TPENGP.MST_PEGAWAI_MPG_KODE
			LEFT JOIN PEGAWAI PEG ON PEG.NIP_NEW = MP.MPG_NIP
			LEFT JOIN REF_JENIS_PENGHARGAAN RJPENG ON RJPENG.RJPENG_KODE = TPENGP.REF_JNS_PENG_RJPENG_KODE
			LEFT JOIN REF_KATEGORI_PENGHARGAAN RKPENG ON RKPENG.RKPENG_KODE = RJPENG.REF_KAT_PENG_RKPENG_KODE
			WHERE TPENGP.MST_PEGAWAI_MPG_KODE = '$kodePegawai'
			");
		return $query;
	}

	public function loadSuamiIstri($kodePegawai) {
		$query = $this->db->query("
			SELECT
				MKP.MKP_KODE \"kodePasangan\",
				PEG.NIP \"nipLama\",
				MP.MPG_NIP \"nipBaru\",
				MP.MPG_KODE \"kodePegawai\",
				MP.MPG_NAMA \"namaPegawai\",
				MP.MPG_JK \"jenisKelamin\",
				MP.REF_MARITAL_RMA_KODE \"kodeMarital\",
				RMA.RMA_NAMA \"marital\",
				'-' \"noKarisKarsu\",
				MKP.MKP_NAMA \"namaPasangan\",
				MKP.MKP_NOKTP \"nikPasangan\",
				MKP.MKP_TMP_LAHIR \"tempatLahirPasangan\",
				to_char(MKP.MKP_TGL_LAHIR, 'DD-MM-YYYY') \"tanggalLahirPasangan\",
				to_char(MKP.MKP_TGL_MENIKAH, 'DD-MM-YYYY') \"tanggalPernikahan\",
				'-' \"noAktaPernikahan\",
				MKP.MKP_ALAMAT \"alamatPasangan\",
				MKP.MKP_HP \"hpPasangan\",
				MKP.REF_PEKERJAAN_RPK_KODE \"kodePekerjaanPasangan\",
				RPK.RPK_NAMA \"pekerjaanPasangan\",
				'-' \"nipPasangan\"
			FROM MST_KELUARGA_PEGAWAI MKP
			LEFT JOIN MST_PEGAWAI MP ON MP.MPG_KODE = MKP.MST_PEGAWAI_MPG_KODE
			LEFT JOIN REF_HUBUNGAN_KELUARGA RHK ON RHK.RHK_KODE = MKP.REF_HUB_KEL_RHK_KODE
			LEFT JOIN PEGAWAI PEG ON PEG.NIP_NEW = MP.MPG_NIP
			LEFT JOIN REF_MARITAL RMA ON RMA.RMA_KODE = MP.REF_MARITAL_RMA_KODE
			LEFT JOIN REF_PEKERJAAN RPK ON RPK.RPK_KODE = MKP.REF_PEKERJAAN_RPK_KODE
			WHERE MP.MPG_KODE = '$kodePegawai'
			AND (lower(RHK.RHK_NAMA) = 'istri' OR lower(RHK.RHK_NAMA) = 'suami')
			");
		return $query;
	}

	public function loadKgb($kodePegawai) {
		$query = $this->db->query("
			SELECT
				TKGB.TKGB_ID \"id\",
				PEG.NIP \"nipLama\",
				MP.MPG_NIP \"nipBaru\",
				MP.MPG_KODE \"kodePegawai\",
				MP.MPG_NAMA \"namaPegawai\",
				'-' \"jabatan\",
				'-' \"eselon\",
				TKGB.TKGB_NO_SK \"noSk\",
				to_char(TKGB.TKGB_TGL_SK, 'DD-MM-YYYY') \"tanggalSk\",
				to_char(TKGB.TKGB_TGL_TMT, 'DD-MM-YYYY') \"tanggalTmt\",
				'-' \"tanggalMasukUnit\",
				'-' \"pak\",
				'-' \"tanggalPak\",
				'-' \"instansiBekerja\",
				'-' \"organisasiKerja\",
				'-' \"satuanKerja\",
				'-' \"satuanOrganisasi\"
			FROM TRANS_KENAIKAN_GAJI_BERKALA TKGB
			LEFT JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TKGB.MST_PEGAWAI_MPG_KODE
			LEFT JOIN PEGAWAI PEG ON PEG.NIP_NEW = MP.MPG_NIP
			WHERE TKGB.MST_PEGAWAI_MPG_KODE = '$kodePegawai'
			");
		return $query;
	}

	public function loadKinerja($kodePegawai) {
		$query = $this->db->query("
			SELECT
				TPKP.TPKP_ID \"id\",
				PEG.NIP \"nipLama\",
				MP.MPG_NIP \"nipBaru\",
				MP.MPG_KODE \"kodePegawai\",
				MP.MPG_NAMA \"namaPegawai\",
				TPKP.TPKP_RJPKP_KODE \"kodeJenis\",
				RJPKP.RJPKP_NAMA \"jenis\",
				to_char(TPKP.TPKP_BULAN_TAHUN_AWAL, 'MON-YYYY') \"mulai\",
				to_char(TPKP.TPKP_BULAN_TAHUN_AKHIR, 'MON-YYYY') \"akhir\",
				TPKP.TPKP_NILAI \"nilai\"
			FROM TRANS_PENILAIAN_KINERJA_PEG TPKP
			LEFT JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TPKP.MST_PEGAWAI_MPG_KODE
			LEFT JOIN PEGAWAI PEG ON PEG.NIP_NEW = MP.MPG_NIP
			LEFT JOIN REF_JNS_PENILAIAN_KINERJA_PEG RJPKP ON RJPKP.RJPKP_KODE = TPKP.TPKP_RJPKP_KODE
			WHERE TPKP.MST_PEGAWAI_MPG_KODE = '$kodePegawai'
			ORDER BY TPKP.TPKP_BULAN_TAHUN_AKHIR DESC
			");
		return $query;
	}
}

/*
 * Patrick
 * End of file laporan_riwayat_pegawai_model.php
 * Location: /application/modules/sdm/models/
 */