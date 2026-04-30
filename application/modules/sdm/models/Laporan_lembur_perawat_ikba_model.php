<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Laporan_lembur_perawat_ikba_model extends MY_Model {

    public function __construct() {
		parent::__construct();
		$this->load->model(array('sdm/trans_approval_cuti_model'));

		$this->db = $this->load->database('sdm', true);
    }

    public function dbGetDataLaporan($params = array()) {
		$response = array(
			'status' => FALSE,
			'msg' => "Parameter yang dikirim tidak valid.",
			'data' => array()
		);

		$pegawai = !empty($params['pegawai']) ? $params['pegawai'] : '';
		$periode = $params['periode'];

		$tanggalAkhir = $tanggalAwal = date("d-m-Y");
		$criteria = array();

		if (!empty($params['satuanKerja'])) {
			$satuanKerja = $params['satuanKerja'];
			
			$strSatuanKerja = msuKodeArrToStr($satuanKerja);
			$criteria[] = "MU.MSU_KODE IN($strSatuanKerja)";
		}

		if (!empty($pegawai)) {
			$criteria[] = "MP.MPG_KODE = '$pegawai'";
		}

		switch ($periode) {
			case 'periodeBulanTahun':
				$tahun = $params['tahun'];

				if (!empty($params['bulan'])) {
					$bulan = $params['bulan'];
					$lastDate = date("t-m-Y", strtotime("$tahun-$bulan-01"));
					$criteria[] = "TJO.TJOPR_TGL_MULAI BETWEEN TO_DATE('01-{$bulan}-{$tahun}', 'DD-MM-YYYY') AND TO_DATE('{$lastDate} 23:59:59', 'DD-MM-YYYY HH24:MI:SS')";
				} else {
					$criteria[] = "TJO.TJOPR_TGL_MULAI BETWEEN TO_DATE('01-01-{$tahun}', 'DD-MM-YYYY') AND TO_DATE('31-12-{$tahun} 23:59:59', 'DD-MM-YYYY HH24:MI:SS')";
				}

				break;
			case 'periodeTanggal':
				if (!empty($params['tanggalAwal'])) {
					$tanggalAwal = $params['tanggalAwal'];
				}

				if (!empty($params['tanggalAkhir'])) {
					$tanggalAkhir = $params['tanggalAkhir'];
				}
				$criteria[] = "TJO.TJOPR_TGL_MULAI BETWEEN TO_DATE('{$tanggalAwal}', 'DD-MM-YYYY') AND TO_DATE('{$tanggalAkhir} 23:59:59', 'DD-MM-YYYY HH24:MI:SS')";

				break;

			default:
				$criteria[] = "TJO.TJOPR_TGL_MULAI BETWEEN TO_DATE('{$tanggalAwal}', 'DD-MM-YYYY') AND TO_DATE('{$tanggalAkhir} 23:59:59', 'DD-MM-YYYY HH24:MI:SS')";

				break;
		}

		$addWhere = "";
		if (!empty($criteria)) {
			$addWhere .= "AND " . implode(" AND ", $criteria);
		}

		$query = $this->db->query("
			SELECT
				KODE_PEGAWAI
				,NIP
				,NAMA_PERAWAT
				,NAMA_SATKER
				,COUNT(KODE_PEGAWAI) AS JML_PASIEN_LEMBUR
				,TO_CHAR(ROUND(SUM(JML_JAM_LEMBUR), 2), '990D99') AS JML_JAM_LEMBUR
				,TO_CHAR(ROUND(SUM(DURASI_JAM_OPERASI), 2), '990D99') AS JML_JAM_OPERASI
			FROM (
				" . $this->strGetDetailLembur($addWhere) . "
			) TBL
			WHERE TBL.JML_JAM_LEMBUR > 0.5 -- hanya ambil lembur yang lebih dari 0.5 jam
				-- PERHITUNGAN MASA KERJA: 
				-- LEMBUR HANYA DIAMBIL UNTUK PEGAWAI YANG BEKERJA LEBIH DARI 1 TAHUN (365 HARI)
				AND (365 * 1) <= (
					TO_DATE('{$tanggalAwal}', 'DD-MM-YYYY') - 
					(
						SELECT TUP_TGL_SKMULAI 
						FROM (
							SELECT 
								ROW_NUMBER() OVER (PARTITION BY SUB_TUP.MST_PEGAWAI_MPG_KODE ORDER BY SUB_TUP.TUP_TGL_SKMULAI ASC) AS RN
								,SUB_TUP.* 
							FROM TRANS_UNIT_PEGAWAI SUB_TUP
							WHERE SUB_TUP.MST_PEGAWAI_MPG_KODE = KODE_PEGAWAI
						) SUB_TUP 
						WHERE SUB_TUP.RN = 1
					)
				)
			GROUP BY 
				KODE_PEGAWAI
				,NIP
				,NAMA_PERAWAT
				,NAMA_SATKER
			");

		if ($query->num_rows() > 0) {
			$response['status'] = TRUE;
			$response['msg'] = "";
			$response['data'] = $query->result_array();
		} else {
			$response['msg'] = "Tidak ada data untuk ditampilkan.";
		}

		return $response;
	}

	public function strGetDetailLembur($addWhere = "") {
		$str = "
			SELECT /*+ CURSOR_SHARING_EXACT */
				MPG.MPG_KODE AS KODE_PEGAWAI
				,MPG.MPG_NIP AS NIP
				,TRIM(MPG.MPG_GELAR_DEPAN||' '|| INITCAP(MPG.MPG_NAMA) ||' '|| MPG.MPG_GELAR_BELAKANG) AS NAMA_PERAWAT
				,MU.MSU_NAMA AS NAMA_SATKER
				,TPO.TPOPR_HABSEN_IN AS PRESENSI_IN
				,TPO.TPOPR_HABSEN_OUT AS PRESENSI_OUT 
				,(
					SELECT TO_DATE(TO_CHAR(TPO.TPOPR_HABSEN_IN, 'DD-MM-YYYY') || ' '|| TO_CHAR(MSH.MSHARI_JAM_MULAI, 'HH24:MI:SS'), 'DD-MM-YYYY HH24:MI:SS') AS MSHARI_JAM_MULAI
					FROM MST_SHIFT_HARI MSH
					JOIN REF_SHIFT RS ON RS.RSK_KODE = MSH.REF_SHIFT_RSK_KODE
					LEFT JOIN REF_HARI RH ON MSH.REF_HARI_RHARI_KODE = RH.RHARI_KODE 
					WHERE RH.RHARI_KODE_DB = TO_CHAR(DTPK.DTPK_TANGGAL, 'D')
					AND MSH.REF_SHIFT_RSK_KODE = DTPK.REF_SHIFT_RSK_KODE
				) AS JAM_SHIFT_AWAL
				,(
					SELECT TO_DATE(TO_CHAR(CASE WHEN RS.RSK_STATUS_WAKTU = '3' THEN TPO.TPOPR_HABSEN_IN+1 ELSE TPO.TPOPR_HABSEN_IN END, 'DD-MM-YYYY') || ' '|| TO_CHAR(MSH.MSHARI_JAM_SELESAI, 'HH24:MI:SS'), 'DD-MM-YYYY HH24:MI:SS') AS MSHARI_JAM_SELESAI
					FROM MST_SHIFT_HARI MSH
					JOIN REF_SHIFT RS ON RS.RSK_KODE = MSH.REF_SHIFT_RSK_KODE
					LEFT JOIN REF_HARI RH ON MSH.REF_HARI_RHARI_KODE = RH.RHARI_KODE 
					WHERE RH.RHARI_KODE_DB = TO_CHAR(DTPK.DTPK_TANGGAL, 'D')
					AND MSH.REF_SHIFT_RSK_KODE = DTPK.REF_SHIFT_RSK_KODE
				) AS JAM_SHIFT_AKHIR
				,TJO.TJOPR_TGL_MULAI AS TANGGAL_MULAI_OPERASI
				,TJO.TJOPR_TGL_SELESAI AS TANGGAL_SELESAI_OPERASI
				,RSA.RSA_JENIS AS KODE_JENIS_SHIFT
				,CASE WHEN RSA.RSA_JENIS = '1' THEN 'HARI KERJA' ELSE 'LIBUR' END AS NAMA_STATUS_SHIFT
				,(
					-- LEMBUR SEBELUM JAM MASUK SHIFT
					(CASE 
						-- cek apakah masuk di jadwal shift atau libur
						WHEN RSA.RSA_JENIS = '1' THEN 
							CASE WHEN 
								(
									SELECT TO_DATE(TO_CHAR(TPO.TPOPR_HABSEN_IN, 'DD-MM-YYYY') || ' '|| TO_CHAR(MSH.MSHARI_JAM_MULAI, 'HH24:MI:SS'), 'DD-MM-YYYY HH24:MI:SS') AS MSHARI_JAM_MULAI
									FROM MST_SHIFT_HARI MSH
									JOIN REF_SHIFT RS ON RS.RSK_KODE = MSH.REF_SHIFT_RSK_KODE
									LEFT JOIN REF_HARI RH ON MSH.REF_HARI_RHARI_KODE = RH.RHARI_KODE 
									WHERE RH.RHARI_KODE_DB = TO_CHAR(DTPK.DTPK_TANGGAL, 'D')
									AND MSH.REF_SHIFT_RSK_KODE = DTPK.REF_SHIFT_RSK_KODE
								) > TPO.TPOPR_HABSEN_IN
								THEN 
									CASE WHEN 
										-- cek jam presensi out < jam shift datang? jika ya, jam akhir lembur adalah jam presensi out
										(
											SELECT TO_DATE(TO_CHAR(TPO.TPOPR_HABSEN_IN, 'DD-MM-YYYY') || ' '|| TO_CHAR(MSH.MSHARI_JAM_MULAI, 'HH24:MI:SS'), 'DD-MM-YYYY HH24:MI:SS') AS MSHARI_JAM_MULAI
											FROM MST_SHIFT_HARI MSH
											JOIN REF_SHIFT RS ON RS.RSK_KODE = MSH.REF_SHIFT_RSK_KODE
											LEFT JOIN REF_HARI RH ON MSH.REF_HARI_RHARI_KODE = RH.RHARI_KODE 
											WHERE RH.RHARI_KODE_DB = TO_CHAR(DTPK.DTPK_TANGGAL, 'D')
											AND MSH.REF_SHIFT_RSK_KODE = DTPK.REF_SHIFT_RSK_KODE
										) > TPO.TPOPR_HABSEN_OUT
										THEN TPO.TPOPR_HABSEN_OUT
										ELSE 
											-- jam akhir lembur adalah jam awal shift
											(
												SELECT TO_DATE(TO_CHAR(TPO.TPOPR_HABSEN_IN, 'DD-MM-YYYY') || ' '|| TO_CHAR(MSH.MSHARI_JAM_MULAI, 'HH24:MI:SS'), 'DD-MM-YYYY HH24:MI:SS') AS MSHARI_JAM_MULAI
												FROM MST_SHIFT_HARI MSH
												JOIN REF_SHIFT RS ON RS.RSK_KODE = MSH.REF_SHIFT_RSK_KODE
												LEFT JOIN REF_HARI RH ON MSH.REF_HARI_RHARI_KODE = RH.RHARI_KODE 
												WHERE RH.RHARI_KODE_DB = TO_CHAR(DTPK.DTPK_TANGGAL, 'D')
												AND MSH.REF_SHIFT_RSK_KODE = DTPK.REF_SHIFT_RSK_KODE
											)
									END
									- (TPO.TPOPR_HABSEN_IN - INTERVAL '30' MINUTE) -- (dikurangi 30 menit berdasarkan kesepakatan: untuk persiapan operasi)
								ELSE 0
							END
						ELSE 
							-- jika masuk di hari libur hitung lembur mulai dari IN (dikurangi 30 menit berdasarkan kesepakatan: untuk persiapan operasi)
							(TPO.TPOPR_HABSEN_OUT + INTERVAL '30' MINUTE) - (TPO.TPOPR_HABSEN_IN - INTERVAL '30' MINUTE)
					END) +
					-- LEMBUR SETELAH JAM PULANG SHIFT
					(CASE 
						-- cek apakah masuk di jadwal shift atau libur
						WHEN RSA.RSA_JENIS = '1' THEN 
							CASE WHEN 
								(
									SELECT TO_DATE(TO_CHAR(CASE WHEN RS.RSK_STATUS_WAKTU = '3' THEN TPO.TPOPR_HABSEN_IN+1 ELSE TPO.TPOPR_HABSEN_IN END, 'DD-MM-YYYY') || ' '|| TO_CHAR(MSH.MSHARI_JAM_SELESAI, 'HH24:MI:SS'), 'DD-MM-YYYY HH24:MI:SS') AS MSHARI_JAM_SELESAI
									FROM MST_SHIFT_HARI MSH
									JOIN REF_SHIFT RS ON RS.RSK_KODE = MSH.REF_SHIFT_RSK_KODE
									LEFT JOIN REF_HARI RH ON MSH.REF_HARI_RHARI_KODE = RH.RHARI_KODE 
									WHERE RH.RHARI_KODE_DB = TO_CHAR(DTPK.DTPK_TANGGAL, 'D')
									AND MSH.REF_SHIFT_RSK_KODE = DTPK.REF_SHIFT_RSK_KODE
								) < TPO.TPOPR_HABSEN_OUT
								THEN 
									(TPO.TPOPR_HABSEN_OUT + INTERVAL '30' MINUTE)
									- 
									CASE WHEN 
										-- cek jam presensi in > jam shift pulang? jika ya, jam awal lembur adalah jam presensi in
										(
											SELECT TO_DATE(TO_CHAR(CASE WHEN RS.RSK_STATUS_WAKTU = '3' THEN TPO.TPOPR_HABSEN_IN+1 ELSE TPO.TPOPR_HABSEN_IN END, 'DD-MM-YYYY') || ' '|| TO_CHAR(MSH.MSHARI_JAM_SELESAI, 'HH24:MI:SS'), 'DD-MM-YYYY HH24:MI:SS') AS MSHARI_JAM_SELESAI
											FROM MST_SHIFT_HARI MSH
											JOIN REF_SHIFT RS ON RS.RSK_KODE = MSH.REF_SHIFT_RSK_KODE
											LEFT JOIN REF_HARI RH ON MSH.REF_HARI_RHARI_KODE = RH.RHARI_KODE 
											WHERE RH.RHARI_KODE_DB = TO_CHAR(DTPK.DTPK_TANGGAL, 'D')
											AND MSH.REF_SHIFT_RSK_KODE = DTPK.REF_SHIFT_RSK_KODE
										) < TPO.TPOPR_HABSEN_IN
										THEN TPO.TPOPR_HABSEN_IN
										ELSE 
											-- awal lembur adalah jam akhir shift
											(
												SELECT TO_DATE(TO_CHAR(CASE WHEN RS.RSK_STATUS_WAKTU = '3' THEN TPO.TPOPR_HABSEN_IN+1 ELSE TPO.TPOPR_HABSEN_IN END, 'DD-MM-YYYY') || ' '|| TO_CHAR(MSH.MSHARI_JAM_SELESAI, 'HH24:MI:SS'), 'DD-MM-YYYY HH24:MI:SS') AS MSHARI_JAM_SELESAI
												FROM MST_SHIFT_HARI MSH
												JOIN REF_SHIFT RS ON RS.RSK_KODE = MSH.REF_SHIFT_RSK_KODE
												LEFT JOIN REF_HARI RH ON MSH.REF_HARI_RHARI_KODE = RH.RHARI_KODE 
												WHERE RH.RHARI_KODE_DB = TO_CHAR(DTPK.DTPK_TANGGAL, 'D')
												AND MSH.REF_SHIFT_RSK_KODE = DTPK.REF_SHIFT_RSK_KODE
											)
									END
								ELSE 0
							END
						ELSE 0
					END)
				) * 24 AS JML_JAM_LEMBUR
				,(TJO.TJOPR_TGL_SELESAI - TJO.TJOPR_TGL_MULAI) * 24 AS DURASI_JAM_OPERASI
			FROM TRANS_WO_OPERASI TWO
			JOIN MST_PASIEN MP ON MP.MPAS_NORM = TWO.TWOPR_NOMR
			JOIN TRANS_JADWAL_OPERASI TJO ON TJO.TRANS_WO_OPERASI_TWOPR_ID = TWO.TWOPR_ID
			LEFT JOIN TRANS_PERANGKAT_OPERASI TPO ON TPO.TRANS_WO_OPERASI_TWOPR_ID = TWO.TWOPR_ID
			LEFT JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = TPO.MST_PEG_MPG_KODE
			LEFT JOIN REF_FORMASI_TINDAKAN RFT ON RFT.RFTIND_KODE = TPO.REF_FRM_TIND_RFTIND_KODE
			LEFT JOIN DET_TRANS_PERSONAL_KEHADIRAN DTPK ON DTPK.MST_PEGAWAI_MPG_KODE = MPG.MPG_KODE
				AND TRUNC(DTPK.DTPK_TANGGAL) = TRUNC(TJO.TJOPR_TGL_MULAI)
			LEFT JOIN REF_STATUS_ABSEN RSA ON RSA.RSA_KODE = DTPK.REF_STATUS_ABSEN_RSA_KODE	
			LEFT JOIN (
				SELECT 
					ROW_NUMBER() OVER (PARTITION BY SUB_TUP.MST_PEGAWAI_MPG_KODE ORDER BY SUB_TUP.TUP_TGL_SKMULAI DESC) AS RN
					,SUB_TUP.* 
				FROM TRANS_UNIT_PEGAWAI SUB_TUP
			) TUP ON TUP.MST_PEGAWAI_MPG_KODE = MPG.MPG_KODE AND TUP.RN = 1
			LEFT JOIN MST_UNIT MU ON MU.MSU_KODE = TUP.MST_UNIT_MSU_KODE
			WHERE TWO.TWOPR_IS_BATAL = '0'
				AND TWO.TWOPR_STATUS = '3'
				AND TPO.TPOPR_JNS_PERANGKAT = '2'
				AND TPO.TPOPR_STATUS_BATAL = '0'
				AND TWO.TWOPR_JENIS_WO <> '3'
				AND TWO.TWOPR_IS_EMERGENCY = '0'
				AND TPO.TPOPR_HABSEN_IN IS NOT NULL AND TPO.TPOPR_HABSEN_OUT IS NOT NULL
				$addWhere
		";

		return $str;
	}

	public function dbGetDetailLembur($params = array()) {
		$response = array(
			'status' => FALSE,
			'msg' => "Parameter yang dikirim tidak valid.",
			'data' => array()
		);

		$pegawai = !empty($params['KODE_PEGAWAI']) ? $params['KODE_PEGAWAI'] : '';
		$periode = $params['periode'];

		$tanggalAkhir = $tanggalAwal = date("d-m-Y");
		$criteria = array();

		if (!empty($pegawai)) {
			$criteria[] = "MPG.MPG_KODE = '$pegawai'";
		} else {
			$response['msg'] = "Parameter pegawai tidak boleh kosong.";
			return $response;
		}

		switch ($periode) {
			case 'periodeBulanTahun':
				$tahun = $params['tahun'];

				if (!empty($params['bulan'])) {
					$bulan = $params['bulan'];
					$lastDate = date("t-m-Y", strtotime("$tahun-$bulan-01"));
					$criteria[] = "TJO.TJOPR_TGL_MULAI BETWEEN TO_DATE('01-{$bulan}-{$tahun}', 'DD-MM-YYYY') AND TO_DATE('{$lastDate} 23:59:59', 'DD-MM-YYYY HH24:MI:SS')";
				} else {
					$criteria[] = "TJO.TJOPR_TGL_MULAI BETWEEN TO_DATE('01-01-{$tahun}', 'DD-MM-YYYY') AND TO_DATE('31-12-{$tahun} 23:59:59', 'DD-MM-YYYY HH24:MI:SS')";
				}

				break;
			case 'periodeTanggal':
				if (!empty($params['tanggalAwal'])) {
					$tanggalAwal = $params['tanggalAwal'];
				}

				if (!empty($params['tanggalAkhir'])) {
					$tanggalAkhir = $params['tanggalAkhir'];
				}
				$criteria[] = "TJO.TJOPR_TGL_MULAI BETWEEN TO_DATE('{$tanggalAwal}', 'DD-MM-YYYY') AND TO_DATE('{$tanggalAkhir} 23:59:59', 'DD-MM-YYYY HH24:MI:SS')";

				break;

			default:
				$criteria[] = "TJO.TJOPR_TGL_MULAI BETWEEN TO_DATE('{$tanggalAwal}', 'DD-MM-YYYY') AND TO_DATE('{$tanggalAkhir} 23:59:59', 'DD-MM-YYYY HH24:MI:SS')";

				break;
		}

		$addWhere = "";
		if (!empty($criteria)) {
			$addWhere .= "AND " . implode(" AND ", $criteria);
		}

		$query = $this->db->query("
			SELECT TBL.*
				,TO_CHAR(TBL.PRESENSI_IN, 'DD-MM-YYYY HH24:MI:SS') AS PRESENSI_IN
				,TO_CHAR(TBL.PRESENSI_OUT, 'DD-MM-YYYY HH24:MI:SS') AS PRESENSI_OUT
				,TO_CHAR(ROUND(TBL.JML_JAM_LEMBUR, 2), '990D99') AS JML_JAM_LEMBUR
				,TO_CHAR(ROUND(TBL.DURASI_JAM_OPERASI, 2), '990D99') AS DURASI_JAM_OPERASI
				,TO_CHAR(TBL.JAM_SHIFT_AWAL, 'DD-MM-YYYY HH24:MI:SS') AS JAM_SHIFT_AWAL
				,TO_CHAR(TBL.JAM_SHIFT_AKHIR, 'DD-MM-YYYY HH24:MI:SS') AS JAM_SHIFT_AKHIR
				,TO_CHAR(TBL.TANGGAL_MULAI_OPERASI, 'DD-MM-YYYY HH24:MI:SS') AS TANGGAL_MULAI_OPERASI
				,TO_CHAR(TBL.TANGGAL_SELESAI_OPERASI, 'DD-MM-YYYY HH24:MI:SS') AS TANGGAL_SELESAI_OPERASI
			FROM (
				" . $this->strGetDetailLembur($addWhere) . "
			) TBL
			WHERE TBL.JML_JAM_LEMBUR > 0.5 -- hanya ambil lembur yang lebih dari 0.5 jam
				OR KODE_JENIS_SHIFT = '0' -- ambil lembur yang tidak sesuai jam shift
			");

		if ($query->num_rows() > 0) {
			$response['status'] = TRUE;
			$response['msg'] = "";
			$response['data'] = $query->result_array();
		} else {
			$response['msg'] = "Tidak ada data untuk ditampilkan.";
		}

		return $response;
	}

	public function strGetDetailLemburRr($addWhere = "") {
		$str = "
			SELECT /*+ CURSOR_SHARING_EXACT */
				MPG.MPG_KODE AS KODE_PEGAWAI
				,MPG.MPG_NIP AS NIP
				,TRIM(MPG.MPG_GELAR_DEPAN||' '|| INITCAP(MPG.MPG_NAMA) ||' '|| MPG.MPG_GELAR_BELAKANG) AS NAMA_PERAWAT
				,MU.MSU_NAMA AS NAMA_SATKER
				,TJO.TJOPR_JAM_KELUAR_OK AS JAM_MASUK_RR
				,TJO.TJOPR_JAM_KELUAR_RR AS JAM_KELUAR_RR
				,(
					SELECT TO_DATE(TO_CHAR(TJO.TJOPR_JAM_KELUAR_OK, 'DD-MM-YYYY') || ' '|| TO_CHAR(MSH.MSHARI_JAM_MULAI, 'HH24:MI:SS'), 'DD-MM-YYYY HH24:MI:SS') AS MSHARI_JAM_MULAI
					FROM MST_SHIFT_HARI MSH
					JOIN REF_SHIFT RS ON RS.RSK_KODE = MSH.REF_SHIFT_RSK_KODE
					LEFT JOIN REF_HARI RH ON MSH.REF_HARI_RHARI_KODE = RH.RHARI_KODE 
					WHERE RH.RHARI_KODE_DB = TO_CHAR(DTPK.DTPK_TANGGAL, 'D')
					AND MSH.REF_SHIFT_RSK_KODE = DTPK.REF_SHIFT_RSK_KODE
				) AS JAM_SHIFT_AWAL
				,(
					SELECT TO_DATE(TO_CHAR(CASE WHEN RS.RSK_STATUS_WAKTU = '3' THEN TJO.TJOPR_JAM_KELUAR_OK+1 ELSE TJO.TJOPR_JAM_KELUAR_OK END, 'DD-MM-YYYY') || ' '|| TO_CHAR(MSH.MSHARI_JAM_SELESAI, 'HH24:MI:SS'), 'DD-MM-YYYY HH24:MI:SS') AS MSHARI_JAM_SELESAI
					FROM MST_SHIFT_HARI MSH
					JOIN REF_SHIFT RS ON RS.RSK_KODE = MSH.REF_SHIFT_RSK_KODE
					LEFT JOIN REF_HARI RH ON MSH.REF_HARI_RHARI_KODE = RH.RHARI_KODE 
					WHERE RH.RHARI_KODE_DB = TO_CHAR(DTPK.DTPK_TANGGAL, 'D')
					AND MSH.REF_SHIFT_RSK_KODE = DTPK.REF_SHIFT_RSK_KODE
				) AS JAM_SHIFT_AKHIR
				,TJO.TJOPR_TGL_MULAI AS TANGGAL_MULAI_OPERASI
				,TJO.TJOPR_TGL_SELESAI AS TANGGAL_SELESAI_OPERASI
				,RSA.RSA_JENIS AS KODE_JENIS_SHIFT
				,CASE WHEN RSA.RSA_JENIS = '1' THEN 'HARI KERJA' ELSE 'LIBUR' END AS NAMA_STATUS_SHIFT
				,(
					-- LEMBUR SEBELUM JAM MASUK SHIFT
					(CASE 
						-- cek apakah masuk di jadwal shift atau libur
						WHEN RSA.RSA_JENIS = '1' THEN 
							CASE WHEN 
								(
									SELECT TO_DATE(TO_CHAR(TJO.TJOPR_JAM_KELUAR_OK, 'DD-MM-YYYY') || ' '|| TO_CHAR(MSH.MSHARI_JAM_MULAI, 'HH24:MI:SS'), 'DD-MM-YYYY HH24:MI:SS') AS MSHARI_JAM_MULAI
									FROM MST_SHIFT_HARI MSH
									JOIN REF_SHIFT RS ON RS.RSK_KODE = MSH.REF_SHIFT_RSK_KODE
									LEFT JOIN REF_HARI RH ON MSH.REF_HARI_RHARI_KODE = RH.RHARI_KODE 
									WHERE RH.RHARI_KODE_DB = TO_CHAR(DTPK.DTPK_TANGGAL, 'D')
									AND MSH.REF_SHIFT_RSK_KODE = DTPK.REF_SHIFT_RSK_KODE
								) > TJO.TJOPR_JAM_KELUAR_OK
								THEN 
									CASE WHEN 
										-- cek jam presensi out < jam shift datang? jika ya, jam akhir lembur adalah jam presensi out
										(
											SELECT TO_DATE(TO_CHAR(TJO.TJOPR_JAM_KELUAR_OK, 'DD-MM-YYYY') || ' '|| TO_CHAR(MSH.MSHARI_JAM_MULAI, 'HH24:MI:SS'), 'DD-MM-YYYY HH24:MI:SS') AS MSHARI_JAM_MULAI
											FROM MST_SHIFT_HARI MSH
											JOIN REF_SHIFT RS ON RS.RSK_KODE = MSH.REF_SHIFT_RSK_KODE
											LEFT JOIN REF_HARI RH ON MSH.REF_HARI_RHARI_KODE = RH.RHARI_KODE 
											WHERE RH.RHARI_KODE_DB = TO_CHAR(DTPK.DTPK_TANGGAL, 'D')
											AND MSH.REF_SHIFT_RSK_KODE = DTPK.REF_SHIFT_RSK_KODE
										) > TJO.TJOPR_JAM_KELUAR_RR
										THEN TJO.TJOPR_JAM_KELUAR_RR
										ELSE 
											-- jam akhir lembur adalah jam awal shift
											(
												SELECT TO_DATE(TO_CHAR(TJO.TJOPR_JAM_KELUAR_OK, 'DD-MM-YYYY') || ' '|| TO_CHAR(MSH.MSHARI_JAM_MULAI, 'HH24:MI:SS'), 'DD-MM-YYYY HH24:MI:SS') AS MSHARI_JAM_MULAI
												FROM MST_SHIFT_HARI MSH
												JOIN REF_SHIFT RS ON RS.RSK_KODE = MSH.REF_SHIFT_RSK_KODE
												LEFT JOIN REF_HARI RH ON MSH.REF_HARI_RHARI_KODE = RH.RHARI_KODE 
												WHERE RH.RHARI_KODE_DB = TO_CHAR(DTPK.DTPK_TANGGAL, 'D')
												AND MSH.REF_SHIFT_RSK_KODE = DTPK.REF_SHIFT_RSK_KODE
											)
									END
									- (TJO.TJOPR_JAM_KELUAR_OK - INTERVAL '30' MINUTE) -- (dikurangi 30 menit berdasarkan kesepakatan: untuk persiapan operasi)
								ELSE 0
							END
						ELSE 
							-- jika masuk di hari libur hitung lembur mulai dari IN (dikurangi 30 menit berdasarkan kesepakatan: untuk persiapan operasi)
							(TJO.TJOPR_JAM_KELUAR_RR + INTERVAL '30' MINUTE) - (TJO.TJOPR_JAM_KELUAR_OK - INTERVAL '30' MINUTE)
					END) +
					-- LEMBUR SETELAH JAM PULANG SHIFT
					(CASE 
						-- cek apakah masuk di jadwal shift atau libur
						WHEN RSA.RSA_JENIS = '1' THEN 
							CASE WHEN 
								(
									SELECT TO_DATE(TO_CHAR(CASE WHEN RS.RSK_STATUS_WAKTU = '3' THEN TJO.TJOPR_JAM_KELUAR_OK+1 ELSE TJO.TJOPR_JAM_KELUAR_OK END, 'DD-MM-YYYY') || ' '|| TO_CHAR(MSH.MSHARI_JAM_SELESAI, 'HH24:MI:SS'), 'DD-MM-YYYY HH24:MI:SS') AS MSHARI_JAM_SELESAI
									FROM MST_SHIFT_HARI MSH
									JOIN REF_SHIFT RS ON RS.RSK_KODE = MSH.REF_SHIFT_RSK_KODE
									LEFT JOIN REF_HARI RH ON MSH.REF_HARI_RHARI_KODE = RH.RHARI_KODE 
									WHERE RH.RHARI_KODE_DB = TO_CHAR(DTPK.DTPK_TANGGAL, 'D')
									AND MSH.REF_SHIFT_RSK_KODE = DTPK.REF_SHIFT_RSK_KODE
								) < TJO.TJOPR_JAM_KELUAR_RR
								THEN 
									(TJO.TJOPR_JAM_KELUAR_RR + INTERVAL '30' MINUTE)
									- 
									CASE WHEN 
										-- cek jam presensi in > jam shift pulang? jika ya, jam awal lembur adalah jam presensi in
										(
											SELECT TO_DATE(TO_CHAR(CASE WHEN RS.RSK_STATUS_WAKTU = '3' THEN TJO.TJOPR_JAM_KELUAR_OK+1 ELSE TJO.TJOPR_JAM_KELUAR_OK END, 'DD-MM-YYYY') || ' '|| TO_CHAR(MSH.MSHARI_JAM_SELESAI, 'HH24:MI:SS'), 'DD-MM-YYYY HH24:MI:SS') AS MSHARI_JAM_SELESAI
											FROM MST_SHIFT_HARI MSH
											JOIN REF_SHIFT RS ON RS.RSK_KODE = MSH.REF_SHIFT_RSK_KODE
											LEFT JOIN REF_HARI RH ON MSH.REF_HARI_RHARI_KODE = RH.RHARI_KODE 
											WHERE RH.RHARI_KODE_DB = TO_CHAR(DTPK.DTPK_TANGGAL, 'D')
											AND MSH.REF_SHIFT_RSK_KODE = DTPK.REF_SHIFT_RSK_KODE
										) < TJO.TJOPR_JAM_KELUAR_OK
										THEN TJO.TJOPR_JAM_KELUAR_OK
										ELSE 
											-- awal lembur adalah jam akhir shift
											(
												SELECT TO_DATE(TO_CHAR(CASE WHEN RS.RSK_STATUS_WAKTU = '3' THEN TJO.TJOPR_JAM_KELUAR_OK+1 ELSE TJO.TJOPR_JAM_KELUAR_OK END, 'DD-MM-YYYY') || ' '|| TO_CHAR(MSH.MSHARI_JAM_SELESAI, 'HH24:MI:SS'), 'DD-MM-YYYY HH24:MI:SS') AS MSHARI_JAM_SELESAI
												FROM MST_SHIFT_HARI MSH
												JOIN REF_SHIFT RS ON RS.RSK_KODE = MSH.REF_SHIFT_RSK_KODE
												LEFT JOIN REF_HARI RH ON MSH.REF_HARI_RHARI_KODE = RH.RHARI_KODE 
												WHERE RH.RHARI_KODE_DB = TO_CHAR(DTPK.DTPK_TANGGAL, 'D')
												AND MSH.REF_SHIFT_RSK_KODE = DTPK.REF_SHIFT_RSK_KODE
											)
									END
								ELSE 0
							END
						ELSE 0
					END)
				) * 24 AS JML_JAM_LEMBUR
				,(TJO.TJOPR_TGL_SELESAI - TJO.TJOPR_TGL_MULAI) * 24 AS DURASI_JAM_OPERASI
			FROM TRANS_WO_OPERASI TWO
			JOIN MST_PASIEN MP ON MP.MPAS_NORM = TWO.TWOPR_NOMR
			JOIN TRANS_JADWAL_OPERASI TJO ON TJO.TRANS_WO_OPERASI_TWOPR_ID = TWO.TWOPR_ID
			LEFT JOIN TRANS_PERANGKAT_OPERASI TPO ON TPO.TRANS_WO_OPERASI_TWOPR_ID = TWO.TWOPR_ID
			LEFT JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = TPO.MST_PEG_MPG_KODE
			LEFT JOIN REF_FORMASI_TINDAKAN RFT ON RFT.RFTIND_KODE = TPO.REF_FRM_TIND_RFTIND_KODE
			LEFT JOIN DET_TRANS_PERSONAL_KEHADIRAN DTPK ON DTPK.MST_PEGAWAI_MPG_KODE = MPG.MPG_KODE
				AND TRUNC(DTPK.DTPK_TANGGAL) = TRUNC(TJO.TJOPR_TGL_MULAI)
			LEFT JOIN REF_STATUS_ABSEN RSA ON RSA.RSA_KODE = DTPK.REF_STATUS_ABSEN_RSA_KODE	
			LEFT JOIN (
				SELECT 
					ROW_NUMBER() OVER (PARTITION BY SUB_TUP.MST_PEGAWAI_MPG_KODE ORDER BY SUB_TUP.TUP_TGL_SKMULAI DESC) AS RN
					,SUB_TUP.* 
				FROM TRANS_UNIT_PEGAWAI SUB_TUP
			) TUP ON TUP.MST_PEGAWAI_MPG_KODE = MPG.MPG_KODE AND TUP.RN = 1
			LEFT JOIN MST_UNIT MU ON MU.MSU_KODE = TUP.MST_UNIT_MSU_KODE
			WHERE TWO.TWOPR_IS_BATAL = '0'
				AND TWO.TWOPR_STATUS = '3'
				AND TPO.TPOPR_JNS_PERANGKAT = '2'
				AND TPO.TPOPR_STATUS_BATAL = '0'
				AND TWO.TWOPR_JENIS_WO <> '3'
				AND TWO.TWOPR_IS_EMERGENCY = '0'
				AND TJO.TJOPR_JAM_KELUAR_OK IS NOT NULL AND TJO.TJOPR_JAM_KELUAR_RR IS NOT NULL
				AND TPO.REF_FRM_TIND_RFTIND_KODE = '23'	-- PERAWAT RR
				AND TJO.TJOPR_STATUS_RUANG_AKHIR = '1' 	--1= Ruang RR
				AND TJO.TJOPR_TGL_MULAI BETWEEN TO_DATE('05-05-2025', 'DD-MM-YYYY') AND TO_DATE('06-05-2025 23:59:59', 'DD-MM-YYYY HH24:MI:SS')
				{$addWhere}

		";
		return $str;
	}

    public function dbGetDataLaporanRr($params = array()) {
		$response = array(
			'status' => FALSE,
			'msg' => "Parameter yang dikirim tidak valid.",
			'data' => array()
		);

		$pegawai = !empty($params['pegawai']) ? $params['pegawai'] : '';
		$periode = $params['periode'];

		$tanggalAkhir = $tanggalAwal = date("d-m-Y");
		$criteria = array();

		if (!empty($params['satuanKerja'])) {
			$satuanKerja = $params['satuanKerja'];
			
			$strSatuanKerja = msuKodeArrToStr($satuanKerja);
			$criteria[] = "MU.MSU_KODE IN($strSatuanKerja)";
		}

		if (!empty($pegawai)) {
			$criteria[] = "MP.MPG_KODE = '$pegawai'";
		}

		switch ($periode) {
			case 'periodeBulanTahun':
				$tahun = $params['tahun'];

				if (!empty($params['bulan'])) {
					$bulan = $params['bulan'];
					$lastDate = date("t-m-Y", strtotime("$tahun-$bulan-01"));
					$criteria[] = "TJO.TJOPR_TGL_MULAI BETWEEN TO_DATE('01-{$bulan}-{$tahun}', 'DD-MM-YYYY') AND TO_DATE('{$lastDate} 23:59:59', 'DD-MM-YYYY HH24:MI:SS')";
				} else {
					$criteria[] = "TJO.TJOPR_TGL_MULAI BETWEEN TO_DATE('01-01-{$tahun}', 'DD-MM-YYYY') AND TO_DATE('31-12-{$tahun} 23:59:59', 'DD-MM-YYYY HH24:MI:SS')";
				}

				break;
			case 'periodeTanggal':
				if (!empty($params['tanggalAwal'])) {
					$tanggalAwal = $params['tanggalAwal'];
				}

				if (!empty($params['tanggalAkhir'])) {
					$tanggalAkhir = $params['tanggalAkhir'];
				}
				$criteria[] = "TJO.TJOPR_TGL_MULAI BETWEEN TO_DATE('{$tanggalAwal}', 'DD-MM-YYYY') AND TO_DATE('{$tanggalAkhir} 23:59:59', 'DD-MM-YYYY HH24:MI:SS')";

				break;

			default:
				$criteria[] = "TJO.TJOPR_TGL_MULAI BETWEEN TO_DATE('{$tanggalAwal}', 'DD-MM-YYYY') AND TO_DATE('{$tanggalAkhir} 23:59:59', 'DD-MM-YYYY HH24:MI:SS')";

				break;
		}

		$addWhere = "";
		if (!empty($criteria)) {
			$addWhere .= "AND " . implode(" AND ", $criteria);
		}

		$query = $this->db->query("
			SELECT
				KODE_PEGAWAI
				,NIP
				,NAMA_PERAWAT
				,NAMA_SATKER
				,COUNT(KODE_PEGAWAI) AS JML_PASIEN_LEMBUR
				,TO_CHAR(ROUND(SUM(JML_JAM_LEMBUR), 2), '990D99') AS JML_JAM_LEMBUR
				,TO_CHAR(ROUND(SUM(DURASI_JAM_OPERASI), 2), '990D99') AS JML_JAM_OPERASI
			FROM (
				" . $this->strGetDetailLemburRr($addWhere) . "
			) TBL
			WHERE TBL.JML_JAM_LEMBUR > 0.5 -- hanya ambil lembur yang lebih dari 0.5 jam
				-- PERHITUNGAN MASA KERJA: 
				-- LEMBUR HANYA DIAMBIL UNTUK PEGAWAI YANG BEKERJA LEBIH DARI 1 TAHUN (365 HARI)
				AND (365 * 1) <= (
					TO_DATE('{$tanggalAwal}', 'DD-MM-YYYY') - 
					(
						SELECT TUP_TGL_SKMULAI 
						FROM (
							SELECT 
								ROW_NUMBER() OVER (PARTITION BY SUB_TUP.MST_PEGAWAI_MPG_KODE ORDER BY SUB_TUP.TUP_TGL_SKMULAI ASC) AS RN
								,SUB_TUP.* 
							FROM TRANS_UNIT_PEGAWAI SUB_TUP
							WHERE SUB_TUP.MST_PEGAWAI_MPG_KODE = KODE_PEGAWAI
						) SUB_TUP 
						WHERE SUB_TUP.RN = 1
					)
				)
			GROUP BY 
				KODE_PEGAWAI
				,NIP
				,NAMA_PERAWAT
				,NAMA_SATKER
			");

		if ($query->num_rows() > 0) {
			$response['status'] = TRUE;
			$response['msg'] = "";
			$response['data'] = $query->result_array();
		} else {
			$response['msg'] = "Tidak ada data untuk ditampilkan.";
		}

		return $response;
	}

	public function dbGetDetailLemburRr($params = array()) {
		$response = array(
			'status' => FALSE,
			'msg' => "Parameter yang dikirim tidak valid.",
			'data' => array()
		);

		$pegawai = !empty($params['KODE_PEGAWAI']) ? $params['KODE_PEGAWAI'] : '';
		$periode = $params['periode'];

		$tanggalAkhir = $tanggalAwal = date("d-m-Y");
		$criteria = array();

		if (!empty($pegawai)) {
			$criteria[] = "MPG.MPG_KODE = '$pegawai'";
		} else {
			$response['msg'] = "Parameter pegawai tidak boleh kosong.";
			return $response;
		}

		switch ($periode) {
			case 'periodeBulanTahun':
				$tahun = $params['tahun'];

				if (!empty($params['bulan'])) {
					$bulan = $params['bulan'];
					$lastDate = date("t-m-Y", strtotime("$tahun-$bulan-01"));
					$criteria[] = "TJO.TJOPR_TGL_MULAI BETWEEN TO_DATE('01-{$bulan}-{$tahun}', 'DD-MM-YYYY') AND TO_DATE('{$lastDate} 23:59:59', 'DD-MM-YYYY HH24:MI:SS')";
				} else {
					$criteria[] = "TJO.TJOPR_TGL_MULAI BETWEEN TO_DATE('01-01-{$tahun}', 'DD-MM-YYYY') AND TO_DATE('31-12-{$tahun} 23:59:59', 'DD-MM-YYYY HH24:MI:SS')";
				}

				break;
			case 'periodeTanggal':
				if (!empty($params['tanggalAwal'])) {
					$tanggalAwal = $params['tanggalAwal'];
				}

				if (!empty($params['tanggalAkhir'])) {
					$tanggalAkhir = $params['tanggalAkhir'];
				}
				$criteria[] = "TJO.TJOPR_TGL_MULAI BETWEEN TO_DATE('{$tanggalAwal}', 'DD-MM-YYYY') AND TO_DATE('{$tanggalAkhir} 23:59:59', 'DD-MM-YYYY HH24:MI:SS')";

				break;

			default:
				$criteria[] = "TJO.TJOPR_TGL_MULAI BETWEEN TO_DATE('{$tanggalAwal}', 'DD-MM-YYYY') AND TO_DATE('{$tanggalAkhir} 23:59:59', 'DD-MM-YYYY HH24:MI:SS')";

				break;
		}

		$addWhere = "";
		if (!empty($criteria)) {
			$addWhere .= "AND " . implode(" AND ", $criteria);
		}

		$query = $this->db->query("
			SELECT TBL.*
				,TO_CHAR(TBL.JAM_MASUK_RR, 'DD-MM-YYYY HH24:MI:SS') AS JAM_MASUK_RR
				,TO_CHAR(TBL.JAM_KELUAR_RR, 'DD-MM-YYYY HH24:MI:SS') AS JAM_KELUAR_RR
				,TO_CHAR(ROUND(TBL.JML_JAM_LEMBUR, 2), '990D99') AS JML_JAM_LEMBUR
				,TO_CHAR(ROUND(TBL.DURASI_JAM_OPERASI, 2), '990D99') AS DURASI_JAM_OPERASI
				,TO_CHAR(TBL.JAM_SHIFT_AWAL, 'DD-MM-YYYY HH24:MI:SS') AS JAM_SHIFT_AWAL
				,TO_CHAR(TBL.JAM_SHIFT_AKHIR, 'DD-MM-YYYY HH24:MI:SS') AS JAM_SHIFT_AKHIR
				,TO_CHAR(TBL.TANGGAL_MULAI_OPERASI, 'DD-MM-YYYY HH24:MI:SS') AS TANGGAL_MULAI_OPERASI
				,TO_CHAR(TBL.TANGGAL_SELESAI_OPERASI, 'DD-MM-YYYY HH24:MI:SS') AS TANGGAL_SELESAI_OPERASI
			FROM (
				" . $this->strGetDetailLemburRr($addWhere) . "
			) TBL
			WHERE TBL.JML_JAM_LEMBUR > 0.5 -- hanya ambil lembur yang lebih dari 0.5 jam
				OR KODE_JENIS_SHIFT = '0' -- ambil lembur yang tidak sesuai jam shift
			");

		if ($query->num_rows() > 0) {
			$response['status'] = TRUE;
			$response['msg'] = "";
			$response['data'] = $query->result_array();
		} else {
			$response['msg'] = "Tidak ada data untuk ditampilkan.";
		}

		return $response;
	}

}

/* 
 * End of file trans_pengajuan_cuti_model.php
 * Location: /application/modules/sdm/models/
 */ 