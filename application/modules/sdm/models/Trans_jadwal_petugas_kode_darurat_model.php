<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

class Trans_jadwal_petugas_kode_darurat_model extends MY_Model {
	public function __construct() {
		parent::__construct();
	}

	public function get_kode_darurat() {
		$query = $this->db->query("
			SELECT
				MKDRS.MKDRS_KODE \"kode\",
				'kode_darurat_' || MKDRS.MKDRS_KODE \"kode_darurat\",
				MKDRS.MKDRS_NAMA \"nama\",
				MKDRS.MKDRS_KETERANGAN \"keterangan\",
				MKDRS.MKDRS_KODE_WARNA \"warna_hex\",
				CASE WHEN MKDRS.MKDRS_NAMA IN ('PINK', 'WHITE', 'YELLOW', 'DOKUMEN', 'PASIEN') THEN 'black'
					ELSE 'white' END \"warna_text\",
				MKDRS.MKDRS_NOTELP \"no_telp\"
			FROM MST_KODE_DARURAT_RS MKDRS
			WHERE MKDRS.MKDRS_ISAKTIF = '1'
				AND MKDRS.MKDRS_KATEGORI = '2'
			ORDER BY MKDRS.MKDRS_NO_URUT_TAMPIL, MKDRS.MKDRS_KODE
		");
		$result = $query->result_array();
		return $result;
	}

	public function get_unit() {
		$query = $this->db->query("
			SELECT
				TBL.MSU_KODE \"kode\",
				TBL.MSU_NAMA \"nama\"
			FROM (
				SELECT DISTINCT
					MSU.MSU_KODE,
					MSU.MSU_NAMA
				FROM MST_UNIT MSU
				LEFT JOIN MST_RUANG_RS MSRRS ON MSRRS.MST_UNIT_MSU_KODE = MSU.MSU_KODE
					AND MSRRS.MSRRS_ISAKTIF = '1'
				LEFT JOIN MST_RUANG MSR ON MSR.MST_UNIT_MSU_KODE = MSU.MSU_KODE
					AND MSRRS.MSRRS_ISAKTIF = '1'
				WHERE MSU.MSU_ISAKTIF = '1'
					AND (MSRRS.MSRRS_KODE IS NOT NULL OR MSR.MSR_KODE IS NOT NULL)
					-- testing only
					-- AND MSU.MSU_KODE = '1706'
			) TBL
			ORDER BY TBL.MSU_KODE
		");
		$result = $query->result_array();
		return $result;
	}

	public function get_pegawai($param) {
		if (empty($param['kode_pegawai'])) {
			return NULL;
		}
		if (empty($param['kode_unit'])) {
			return NULL;
		}
		$kode_pegawai = $param['kode_pegawai'];
		$kode_unit = $param['kode_unit'];
		$query = $this->db->query("
			SELECT
				TBL_PEGAWAI.MPG_KODE \"id\",
				CASE WHEN (TBL_PEGAWAI.MPG_GELAR_DEPAN IS NOT NULL AND NOT TBL_PEGAWAI.MPG_GELAR_DEPAN = ' ' AND NOT TBL_PEGAWAI.MPG_GELAR_DEPAN = '-') THEN TBL_PEGAWAI.MPG_GELAR_DEPAN || ' ' END ||
					initcap(TBL_PEGAWAI.MPG_NAMA) ||
					CASE WHEN (TBL_PEGAWAI.MPG_GELAR_BELAKANG IS NOT NULL AND NOT TBL_PEGAWAI.MPG_GELAR_BELAKANG = ' ' AND NOT TBL_PEGAWAI.MPG_GELAR_BELAKANG = '-') THEN ', ' || TBL_PEGAWAI.MPG_GELAR_BELAKANG ELSE '' END AS \"text\"
			FROM (
				SELECT
					MPG.MPG_KODE MPG_KODE,
					MPG.MPG_GELAR_DEPAN,
					MPG.MPG_NAMA,
					MPG.MPG_GELAR_BELAKANG,
					TUP.MST_UNIT_MSU_KODE MSU_KODE
					,row_number() OVER (PARTITION BY MPG.MPG_KODE ORDER BY TUP.TUP_TGL_SKMULAI DESC) RN
				FROM MST_PEGAWAI MPG
				JOIN TRANS_UNIT_PEGAWAI TUP ON TUP.MST_PEGAWAI_MPG_KODE = MPG.MPG_KODE
					AND TUP.TUP_ISAKTIF = '1'
				WHERE MPG.MPG_ISAKTIF = '1'
					AND lower(MPG.MPG_NAMA) LIKE lower('%$kode_pegawai%')
			) TBL_PEGAWAI
			WHERE TBL_PEGAWAI.RN = 1
				AND TBL_PEGAWAI.MSU_KODE = '$kode_unit'
		");
		$result = $query->result_array();
		return $result;
	}

	public function get_ruang($param) {
		if (empty($param['unit'])) {
			return NULL;
		}
		$clause_msrrs = "";
		$clause_msr = "";
		if (!empty($param['unit'])) {
			$unit = $param['unit'];
			$clause_msrrs = " AND MSRRS.MST_UNIT_MSU_KODE = '$unit' ";
			$clause_msr = " AND MSR.MST_UNIT_MSU_KODE = '$unit' ";
		}
		$query = $this->db->query("
			SELECT
				TBL.RUANG_TABEL \"ruang_tabel\",
				TBL.RUANG_KODE \"ruang_kode\",
				TBL.RUANG_NAMA \"ruang_nama\",
				TBL.MSU_KODE \"msu_kode\",
				MSU.MSU_NAMA \"msu_nama\",
				TBL.MPGE_KODE \"mpge_kode\",
				MPGE.MPGE_NAMA \"mpge_nama\"
			FROM (
				SELECT
					'msrrs' RUANG_TABEL,
					MSRRS.MSRRS_KODE RUANG_KODE,
					MSRRS.MSRRS_NAMA RUANG_NAMA,
					MSRRS.MST_UNIT_MSU_KODE MSU_KODE,
					MSRRS.MST_GEDUNG_MPGE_KODE MPGE_KODE
				FROM MST_RUANG_RS MSRRS
				WHERE MSRRS.MSRRS_ISAKTIF = '1'
					$clause_msrrs
				UNION ALL
				SELECT
					'msr' RUANG_TABEL,
					MSR.MSR_KODE RUANG_KODE,
					MSR.MSR_NAMA RUANG_NAMA,
					MSR.MST_UNIT_MSU_KODE MSU_KODE,
					MSR.MST_PLY_GEDUNG_MPGE_KODE MPGE_KODE
				FROM MST_RUANG MSR
				WHERE MSR.MSR_ISAKTIF = '1'
					$clause_msr
			) TBL
			JOIN MST_UNIT MSU ON MSU.MSU_KODE = TBL.MSU_KODE
				AND MSU.MSU_ISAKTIF = '1' 
			LEFT JOIN MST_PLY_GEDUNG MPGE ON MPGE.MPGE_KODE = TBL.MPGE_KODE
				AND MPGE.MPGE_ISAKTIF = '1'
			ORDER BY TBL.MSU_KODE
		");
		$result = $query->result_array();
		return $result;
	}

	public function simpan_jadwal($param) {
		if (empty($param['kode_unit'])) {
			return FALSE;
		}
		if (empty($param['tabel_ruang'])) {
			return FALSE;
		}
		if (empty($param['kode_ruang'])) {
			return FALSE;
		}
		$msu = $param['kode_unit'];
		$msr = '';
		$msrrs = '';
		if ($param['tabel_ruang'] == 'msr') {
			$msr = $param['kode_ruang'];
		} else if ($param['tabel_ruang'] == 'msrrs') {
			$msrrs = $param['kode_ruang'];
		}
		if (empty($msr) AND empty($msrrs)) {
			return FALSE;
		}
		if (empty($param['data'])) {
			return FALSE;
		}
		$this->db->trans_start();
		foreach ($param['data'] as $data) {
			if (!empty($data['tanggal']) AND !empty($data['arr_jadwal'])) {
				foreach ($data['arr_jadwal'] as $jadwal) {
					$param_insert_update = array(
						'id_jadwal' => $jadwal['id_jadwal'],
						'msu' => $msu,
						'msr' => $msr,
						'msrrs' => $msrrs,
						'tanggal' => $data['tanggal'],
						'kode' =>$jadwal['kode'],
						'petugas' => $jadwal['petugas'],
						'jam_awal' => $jadwal['jam_awal'],
						'jam_akhir' => $jadwal['jam_akhir']
					);
					if (empty($jadwal['id_jadwal'])) {
						$this->insert_row($param_insert_update);
					} else {
						$this->update_row($param_insert_update);
					}
				}
			}
		}
		$this->db->trans_complete();
		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			return FALSE;
		} else {
			$this->db->trans_commit();
			return TRUE;
		}
	}

	public function insert_row($param) {
		if (empty($param['msu'])) {
			return FALSE;
		}
		if (empty($param['msr']) AND empty($param['msrrs'])) {
			return FALSE;
		}
		if (empty($param['tanggal'])) {
			return FALSE;
		}
		if (empty($param['kode'])) {
			return FALSE;
		}
		if (empty($param['petugas'])) {
			return FALSE;
		}
		if (empty($param['jam_awal'])) {
			return FALSE;
		}
		if (empty($param['jam_akhir'])) {
			return FALSE;
		}
		$next_tjkdrs_id = $this->ora_get_guid();
		$this->db->set('TJKDRS_ID', $next_tjkdrs_id);
		$this->db->set('MST_UNIT_MSU_KODE', $param['msu']);
		$this->db->set('MST_RUANG_MSR_KODE', $param['msr']);
		$this->db->set('MST_RUANG_RS_MSRRS_KODE', $param['msrrs']);

		$query_tanggal = "to_date('" . $param['tanggal'] . "', 'DD-MM-YYYY')";
		$this->db->set('TJKDRS_TGL_AWAL', $query_tanggal, FALSE);
		$this->db->set('TJKDRS_TGL_AKHIR', $query_tanggal, FALSE);
		$query_jam_awal = "to_date('" . $param['jam_awal'] . "', 'HH24:MI')";
		$this->db->set('TJKDRS_JAM_AWAL', $query_jam_awal, FALSE);
		$query_jam_akhir = "to_date('" . $param['jam_akhir'] . "', 'HH24:MI')";
		$this->db->set('TJKDRS_JAM_AKHIR', $query_jam_akhir, FALSE);
		
		$this->db->set('MST_PEGAWAI_MPG_KODE', $param['petugas']);
		$this->db->set('MST_KODE_DARURAT_RS_MKDRS_KODE', $param['kode']);

		$this->db->set('TJKDRS_USERUPDATE', $this->session->userdata('userid'), FALSE);
		$this->db->set('TJKDRS_LASTUPDATE', 'SYSDATE', FALSE);
		$this->db->set('TJKDRS_USERINSERT', $this->session->userdata('userid'), FALSE);
		$this->db->set('TJKDRS_INSERTDATE', 'SYSDATE', FALSE);
		$this->db->insert('TRANS_JADWAL_KODE_DARURAT_RS');
	}

	public function update_row($param) {
		if (empty($param['id_jadwal'])) {
			return FALSE;
		}
		if (!empty($param['petugas'])) {
			// update
			if (empty($param['msu'])) {
				return FALSE;
			}
			if (empty($param['msr']) AND empty($param['msrrs'])) {
				return FALSE;
			}
			if (empty($param['tanggal'])) {
				return FALSE;
			}
			if (empty($param['kode'])) {
				return FALSE;
			}
			if (empty($param['jam_awal'])) {
				return FALSE;
			}
			if (empty($param['jam_akhir'])) {
				return FALSE;
			}
			$this->db->set('MST_UNIT_MSU_KODE', $param['msu']);
			$this->db->set('MST_RUANG_MSR_KODE', $param['msr']);
			$this->db->set('MST_RUANG_RS_MSRRS_KODE', $param['msrrs']);

			$query_tanggal = "to_date('" . $param['tanggal'] . "', 'DD-MM-YYYY')";
			$this->db->set('TJKDRS_TGL_AWAL', $query_tanggal, FALSE);
			$this->db->set('TJKDRS_TGL_AKHIR', $query_tanggal, FALSE);
			$query_jam_awal = "to_date('" . $param['jam_awal'] . "', 'HH24:MI')";
			$this->db->set('TJKDRS_JAM_AWAL', $query_jam_awal, FALSE);
			$query_jam_akhir = "to_date('" . $param['jam_akhir'] . "', 'HH24:MI')";
			$this->db->set('TJKDRS_JAM_AKHIR', $query_jam_akhir, FALSE);
			
			$this->db->set('MST_PEGAWAI_MPG_KODE', $param['petugas']);
			$this->db->set('MST_KODE_DARURAT_RS_MKDRS_KODE', $param['kode']);
	
			$this->db->set('TJKDRS_USERUPDATE', $this->session->userdata('userid'), FALSE);
			$this->db->set('TJKDRS_LASTUPDATE', 'SYSDATE', FALSE);
			$this->db->where('TJKDRS_ID', $param['id_jadwal']);
			$this->db->update('TRANS_JADWAL_KODE_DARURAT_RS');
		} else {
			// delete
			$this->db->where('TJKDRS_ID', $param['id_jadwal']);
			$this->db->delete('TRANS_JADWAL_KODE_DARURAT_RS');
		}
	}

	public function get_jadwal($param) {
		if (empty($param['kode_unit'])) {
			return NULL;
		}
		if (empty($param['tabel_ruang'])) {
			return NULL;
		}
		if (empty($param['kode_ruang'])) {
			return NULL;
		}
		$msu = $param['kode_unit'];
		$msr = '';
		$msrrs = '';
		if ($param['tabel_ruang'] == 'msr') {
			$msr = $param['kode_ruang'];
		} else if ($param['tabel_ruang'] == 'msrrs') {
			$msrrs = $param['kode_ruang'];
		}
		if (empty($msr) AND empty($msrrs)) {
			return NULL;
		}

		$clause_msu = "";
		$add_where = array();
		$clause = "";
		if (!empty($msu)) {
			$clause_msu = " AND MSU.MSU_KODE = '$msu' ";
		}
		if (!empty($msr)) {
			$add_where[] = " TJKDRS.MST_RUANG_MSR_KODE = '$msr' ";
		}
		if (!empty($msrrs)) {
			$add_where[] = " TJKDRS.MST_RUANG_RS_MSRRS_KODE = '$msrrs' ";
		}
		if (!empty($param['tahun'])) {
			$tahun = $param['tahun'];
			$add_where[] = " TJKDRS.TJKDRS_TGL_AWAL BETWEEN to_date('01-01-$tahun', 'DD-MM-YYYY') AND to_date('31-12-$tahun 23:59:59', 'DD-MM-YYYY HH24:MI:SS') ";
		}
		if (!empty($param['bulan']) AND !empty($param['tahun'])) {
			$bulan_tahun = $param['bulan'] . '-' . $param['tahun'];
			$add_where[] = " TJKDRS.TJKDRS_TGL_AWAL BETWEEN to_date('$bulan_tahun', 'MM-YYYY') AND last_day(to_date('$bulan_tahun', 'MM-YYYY')) + 1 - INTERVAL '1' SECOND ";
		}
		if (!empty($add_where)) {
			$clause = "WHERE " . implode(" AND ", $add_where);
		}
		$query = $this->db->query("
			SELECT
				TJKDRS.TJKDRS_ID \"id_jadwal\",
				to_char(TJKDRS.TJKDRS_TGL_AWAL, 'DD-MM-YYYY') \"tanggal\",
				to_char(TJKDRS.TJKDRS_JAM_AWAL, 'HH24:MI') \"jam_awal\",
				to_char(TJKDRS.TJKDRS_JAM_AKHIR, 'HH24:MI') \"jam_akhir\",
				TJKDRS.MST_PEGAWAI_MPG_KODE \"petugas\",
			    CASE WHEN (MPG.MPG_GELAR_DEPAN IS NOT NULL AND NOT MPG.MPG_GELAR_DEPAN = ' ' AND NOT MPG.MPG_GELAR_DEPAN = '-') THEN MPG.MPG_GELAR_DEPAN || ' ' END ||
			        initcap(MPG.MPG_NAMA) ||
			        CASE WHEN (MPG.MPG_GELAR_BELAKANG IS NOT NULL AND NOT MPG.MPG_GELAR_BELAKANG = ' ' AND NOT MPG.MPG_GELAR_BELAKANG = '-') THEN ', ' || MPG.MPG_GELAR_BELAKANG ELSE '' END AS \"petugas_nama\",
				TJKDRS.MST_KODE_DARURAT_RS_MKDRS_KODE \"kode\",
				'kode_darurat_' || TJKDRS.MST_KODE_DARURAT_RS_MKDRS_KODE \"kode_darurat\"
			FROM TRANS_JADWAL_KODE_DARURAT_RS TJKDRS
			JOIN MST_UNIT MSU ON MSU.MSU_KODE = TJKDRS.MST_UNIT_MSU_KODE
				$clause_msu
			LEFT JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = TJKDRS.MST_PEGAWAI_MPG_KODE
			$clause
			ORDER BY to_char(TJKDRS.TJKDRS_TGL_AWAL, 'YYYY-MM-DD'),
				TJKDRS.MST_KODE_DARURAT_RS_MKDRS_KODE,
				to_char(TJKDRS.TJKDRS_JAM_AWAL, 'HH24:MI')
		");
		$result = $query->result_array();
		return $result;
	}

	public function get_shift($param) {
		if (empty($param['tanggal'])) {
			return FALSE;
		}
		if (empty($param['kode_pegawai'])) {
			return FALSE;
		}
		$tanggal = $param['tanggal'];
		$kode_pegawai = $param['kode_pegawai'];
		$query = $this->db->query("
			SELECT
				initcap(RHARI.RHARI_NAMA) \"hari\",
				'31-12-2024' \"tgl\",
				CASE WHEN MHLN.MHLN_ID IS NOT NULL AND MHLN.REF_JNS_LIBUR_RJHL_KODE = '01' THEN 1 ELSE 0 END \"is_libur_nasional\",
				CASE WHEN MHLN.MHLN_ID IS NOT NULL AND MHLN.REF_JNS_LIBUR_RJHL_KODE = '02' THEN 1 ELSE 0 END \"is_cuti_bersama\",
				MPG.MPG_KODE \"kode_pegawai\",
				CASE WHEN (MPG.MPG_GELAR_DEPAN IS NOT NULL AND NOT MPG.MPG_GELAR_DEPAN = ' ' AND NOT MPG.MPG_GELAR_DEPAN = '-') THEN MPG.MPG_GELAR_DEPAN || ' ' END ||
					initcap(MPG.MPG_NAMA) ||
					CASE WHEN (MPG.MPG_GELAR_BELAKANG IS NOT NULL AND NOT MPG.MPG_GELAR_BELAKANG = ' ' AND NOT MPG.MPG_GELAR_BELAKANG = '-') THEN ', ' || MPG.MPG_GELAR_BELAKANG ELSE '' END AS \"nama_pegawai\",
				TBL_SHIFT.TABEL \"shif_tabel\",
				TBL_SHIFT.RSK_KODE \"shif_rsk_kode\",
				RSK.RSK_STATUS_LIBUR_NAS \"shif_is_libur_nasional\",
				RSK.RSK_STATUS_CUTI_BERSAMA \"shif_is_cuti_bersama\",
				to_char(MSHARI.MSHARI_JAM_MULAI, 'HH24:MI:SS') \"shif_jam_mulai\",
				to_char(MSHARI.MSHARI_JAM_SELESAI, 'HH24:MI:SS') \"shif_jam_selesai\"
			FROM MST_PEGAWAI MPG
			LEFT JOIN (
				SELECT
					row_number() OVER (PARTITION BY TBL_SHIFTS.MPG_KODE ORDER BY TBL_SHIFTS.URUTAN_1, TBL_SHIFTS.URUTAN_2) URUTAN,
					TBL_SHIFTS.*
				FROM
				(
					SELECT
						1 URUTAN_1,
						row_number() OVER (PARTITION BY TUSHIFT.MST_PEGAWAI_MPG_KODE ORDER BY TUSHIFT.TUSHIFT_LASTUPDATE DESC) URUTAN_2,
						'trans_ubah' TABEL,
						TUSHIFT.MST_PEGAWAI_MPG_KODE MPG_KODE,
						TUSHIFT.REF_SHIFT_RSK_KODE RSK_KODE
					FROM TRANS_UBAH_SHIFT TUSHIFT
					WHERE TUSHIFT.MST_PEGAWAI_MPG_KODE = '$kode_pegawai'
						AND to_date('$tanggal', 'DD-MM-YYYY') BETWEEN TUSHIFT.TUSHIFT_TGL_AWAL AND TUSHIFT.TUSHIFT_TGL_AKHIR + 1 - INTERVAL '1' SECOND
					UNION ALL
					SELECT
						2 URUTAN_1,
						row_number() OVER (PARTITION BY TSP.MST_PEGAWAI_MPG_KODE ORDER BY TSP.TSP_LASTUPDATE DESC) URUTAN_2,
						'trans_shif' TABEL,
						TSP.MST_PEGAWAI_MPG_KODE MPG_KODE,
						TSP.TRANS_SHIFT_RSK_KODE RSK_KODE
					FROM TRANS_SHIFT_PEGAWAI TSP
					WHERE TSP.MST_PEGAWAI_MPG_KODE = '$kode_pegawai'
						AND to_date('$tanggal', 'DD-MM-YYYY') BETWEEN TSP.TSP_TGL_AWAL AND TSP.TSP_TGL_AKHIR
				) TBL_SHIFTS
			) TBL_SHIFT ON TBL_SHIFT.MPG_KODE = MPG.MPG_KODE AND TBL_SHIFT.URUTAN = 1
			LEFT JOIN REF_SHIFT RSK ON RSK.RSK_KODE = TBL_SHIFT.RSK_KODE
				AND RSK.RSK_ISAKTIF = '1'
			LEFT JOIN MST_SHIFT_HARI MSHARI ON MSHARI.REF_SHIFT_RSK_KODE = TBL_SHIFT.RSK_KODE
			LEFT JOIN REF_HARI RHARI ON RHARI.RHARI_KODE = MSHARI.REF_HARI_RHARI_KODE
			LEFT JOIN MST_HARI_LIBUR_NASIONAL MHLN ON TRUNC(MHLN.MHLN_TANGGAL) = to_date('$tanggal', 'DD-MM-YYYY')
			WHERE MPG.MPG_KODE = '$kode_pegawai'
				AND RHARI.RHARI_KODE_DB = to_char(to_date('$tanggal', 'DD-MM-YYYY'), 'D')
		");
		$result = $query->row_array();
		return $result;
	}
}