<?php

/**
 * @author Esa Dwi Suryanta
 * @since 19/10/2017
 */
class karantina_labu_model extends MY_Model {

	public function __construct() {
		parent::__construct();
		$this->db = $this->load->database('postgre', true);
	}

	public function countData($param = array()) {
		$where = "";
		$order = "";

		if (!empty($param['order_name'])) {
			$order .= " ORDER BY " . $param['order_name'];
		} else {
			/* backup 2022-01-12
			$order .= " ORDER BY SORT_TGL_PENERIMAAN DESC ,NVL(SORT_TGL_SKRINING, TO_CHAR(SYSDATE, 'YYYYMMDDHH24:MI:SS')) DESC";*/
			$order .= " ORDER BY SORT_TGL_PENERIMAAN DESC";
		}

		if (isset($param['start']) && isset($param['limit'])) {
			$where .= " WHERE NO >= " . $param['start'] . " AND NO <= " . $param['limit'] . "";
		}

		/* backup 2022-01-12
		$query = $this->db->query("
			SELECT count(NO) AS COUNT
			FROM (
				SELECT
					TBL_TPLD.*,
					ROW_NUMBER() OVER
						(
							ORDER BY SORT_TGL_PENERIMAAN DESC,
							NVL(SORT_TGL_SKRINING, TO_CHAR(SYSDATE, 'YYYYMMDDHH24:MI:SS')) DESC
						) AS NO
				FROM (
					SELECT
						TPLD.TPLD_ID AS KODE_TRANS_PENERIMAAN,
						TPLD.TPLD_KODE_LABU AS KODE_LABU,
						TPLD.TPLD_KODE_FISIK AS NO_FISIK,
						TO_CHAR(TMCD.TMCP_TGL_REGISTRASI, 'DD-MM-YYYY HH24:MI:SS') AS TGL_REGISTRASI,
						TO_CHAR(TPLD.TPLD_TGL_PENERIMAAN, 'DD-MM-YYYY HH24:MI:SS') AS TGL_PENERIMAAN,
						TO_CHAR(
							(
								SELECT MAX(TSLD_TANGGAL)
								FROM TRANS_SKRINING_LABU_DARAH
								WHERE TSLD_KODE_LABU = TPLD.TPLD_KODE_LABU
							), 'DD-MM-YYYY HH24:MI:SS') AS TGL_SKRINING,
						TO_CHAR(TMCD.TMCP_TGL_REGISTRASI, 'YYYYMMDDHH24:MI:SS') AS SORT_TGL_REGISTRASI,
						TO_CHAR(TPLD.TPLD_TGL_PENERIMAAN, 'YYYYMMDDHH24:MI:SS') AS SORT_TGL_PENERIMAAN,
						TO_CHAR(
							(
								SELECT MAX(TSLD_TANGGAL)
								FROM TRANS_SKRINING_LABU_DARAH
								WHERE TSLD_KODE_LABU = TPLD.TPLD_KODE_LABU
							), 'YYYYMMDDHH24:MI:SS') AS SORT_TGL_SKRINING,
						RGD.RGD_NAMA AS NAMA_GOLDAR,
						CASE WHEN
							(
								SELECT COUNT(*)
								FROM TRANS_SKRINING_LABU_DARAH TSLD
								WHERE TSLD.TSLD_KODE_LABU = TPLD.TPLD_KODE_LABU
							) > 0 THEN 1
							ELSE 0
						END IS_SKRINING,
						CASE WHEN
							(
								SELECT LISTAGG(TSLD.TSLD_HASIL, ',') WITHIN
								GROUP
									(
										ORDER BY REF_SKRIN_TES_DRH_RSTD_KODE ASC
									)
								FROM TRANS_SKRINING_LABU_DARAH TSLD
								WHERE TSLD.TSLD_KODE_LABU = TPLD.TPLD_KODE_LABU
							) LIKE '%1%' THEN 1
							ELSE 0
						END IS_REAKTIF,
						TPLD.TPLD_STATUS_LABU AS STATUS_LABU,
						TPLD.TPLD_STATUS_LOKASI_LABU AS STATUS_LOKASI_LABU,
						CASE WHEN
							(
								SELECT LISTAGG(TSLD.TSLD_HASIL, ',') WITHIN
								GROUP
									(
										ORDER BY REF_SKRIN_TES_DRH_RSTD_KODE ASC
									)
								FROM TRANS_SKRINING_LABU_DARAH TSLD
								WHERE TSLD.TSLD_KODE_LABU = TPLD.TPLD_KODE_LABU
							) LIKE '%1%' THEN 'reaktif'
							ELSE 'tidak-reaktif'
						END \"DT_RowClass\"
					FROM TRANS_PENERIMAAN_LABU_DARAH TPLD
					INNER JOIN TRANS_MED_CHECK_PENDONOR TMCD ON TPLD.TRANS_MED_CHECKUP_TMCP_ID = TMCD.TMCP_ID
					INNER JOIN REF_GOLDAR RGD ON TMCD.REF_GOLDAR_RGD_KODE = RGD.RGD_KODE
					WHERE TPLD.TPLD_TGL_PENERIMAAN IS NOT NULL
						AND NVL(TPLD.TPLD_IS_BATAL, '0') = '0'
						AND TPLD.TPLD_STATUS_RELEASE NOT IN ('2','4')
						--AND TPLD.TPLD_STATUS_LOKASI_LABU NOT IN ('3','4','5','6','7')
					) TBL_TPLD
				$order
				)
			$where
		");*/

		/* perubahan sesuai mantis 5566*/
		$query = $this->db->query("
			SELECT
				count(NO) AS COUNT
			FROM
			(
				SELECT
					TBL_TPLD_FILTER.*
				FROM (
					SELECT
						TBL_TPLD.*,
						ROW_NUMBER() OVER (ORDER BY SORT_TGL_PENERIMAAN DESC) AS NO
					FROM (
						SELECT
							TPLD.TPLD_ID AS KODE_TRANS_PENERIMAAN,
							TPLD.TPLD_KODE_LABU AS KODE_LABU,
							TPLD.TPLD_KODE_FISIK AS NO_FISIK,
							TO_CHAR(TMCD.TMCP_TGL_REGISTRASI, 'DD-MM-YYYY HH24:MI:SS') AS TGL_REGISTRASI,
							TO_CHAR(TPLD.TPLD_TGL_PENERIMAAN, 'DD-MM-YYYY HH24:MI:SS') AS TGL_PENERIMAAN,
							TO_CHAR(TMCD.TMCP_TGL_REGISTRASI, 'YYYYMMDDHH24:MI:SS') AS SORT_TGL_REGISTRASI,
							TO_CHAR(TPLD.TPLD_TGL_PENERIMAAN, 'YYYYMMDDHH24:MI:SS') AS SORT_TGL_PENERIMAAN,
							RGD.RGD_NAMA AS NAMA_GOLDAR,
							TPLD.TPLD_STATUS_LABU AS STATUS_LABU,
							TPLD.TPLD_STATUS_LOKASI_LABU AS STATUS_LOKASI_LABU
						FROM TRANS_PENERIMAAN_LABU_DARAH TPLD
						INNER JOIN TRANS_MED_CHECK_PENDONOR TMCD ON TPLD.TRANS_MED_CHECKUP_TMCP_ID = TMCD.TMCP_ID
						INNER JOIN REF_GOLDAR RGD ON TMCD.REF_GOLDAR_RGD_KODE = RGD.RGD_KODE
						LEFT JOIN DET_TR_KIRIM_LABU_DARAH_UPTD DTKLDU on DTKLDU.DTKLDU_KODE_LABU = TPLD.TPLD_KODE_LABU
						WHERE TPLD.TPLD_TGL_PENERIMAAN IS NOT NULL
							AND COALESCE(TPLD.TPLD_IS_BATAL, '0') = '0'
							AND TPLD.TPLD_STATUS_RELEASE NOT IN ('2','4')
							AND NOT TPLD.TPLD_STATUS_LABU = '4'
							AND TMCD.TMCP_STATUS_DITERIMA_LABU = '1'
							AND COALESCE(DTKLDU.DTKLDU_ISREJECT, '0') = '0'
						) TBL_TPLD
					$order
					) TBL_TPLD_FILTER
				$where
			) TBL_TPLD_PARENT
		");

		if ($query->num_rows() > 0) {
			return $query->row()->count;
		} else {
			return FALSE;
		}
	}

	public function loadData($param = array()) {
		$where = "";
		$order = "";

		if (!empty($param['order_name'])) {
			$order .= " ORDER BY " . $param['order_name'];
		} else {
			/* backup 2022-01-12
			$order .= " ORDER BY SORT_TGL_PENERIMAAN DESC ,NVL(SORT_TGL_SKRINING, TO_CHAR(SYSDATE, 'YYYYMMDDHH24:MI:SS')) DESC";*/
			$order .= " ORDER BY SORT_TGL_PENERIMAAN DESC";
		}

		if (isset($param['start']) && isset($param['limit'])) {
			$where .= " WHERE NO > " . $param['start'] . " AND NO <= " . $param['limit'] . "";
		}

		/* backup 2022-01-12
		$query = $this->db->query("
			SELECT *
			FROM (
				SELECT
					TBL_TPLD.*,
					ROW_NUMBER() OVER
						(
							ORDER BY SORT_TGL_PENERIMAAN DESC,
							NVL(SORT_TGL_SKRINING, TO_CHAR(SYSDATE, 'YYYYMMDDHH24:MI:SS')) DESC
						) AS NO
				FROM (
					SELECT
						TPLD.TPLD_ID AS KODE_TRANS_PENERIMAAN,
						TPLD.TPLD_KODE_LABU AS KODE_LABU,
						TPLD.TPLD_KODE_FISIK AS NO_FISIK,
						TO_CHAR(TMCD.TMCP_TGL_REGISTRASI, 'DD-MM-YYYY HH24:MI:SS') AS TGL_REGISTRASI,
						TO_CHAR(TPLD.TPLD_TGL_PENERIMAAN, 'DD-MM-YYYY HH24:MI:SS') AS TGL_PENERIMAAN,
						TO_CHAR(
							(
								SELECT MAX(TSLD_TANGGAL)
								FROM TRANS_SKRINING_LABU_DARAH
								WHERE TSLD_KODE_LABU = TPLD.TPLD_KODE_LABU
							), 'DD-MM-YYYY HH24:MI:SS') AS TGL_SKRINING,
						TO_CHAR(TMCD.TMCP_TGL_REGISTRASI, 'YYYYMMDDHH24:MI:SS') AS SORT_TGL_REGISTRASI,
						TO_CHAR(TPLD.TPLD_TGL_PENERIMAAN, 'YYYYMMDDHH24:MI:SS') AS SORT_TGL_PENERIMAAN,
						TO_CHAR(
							(
								SELECT MAX(TSLD_TANGGAL)
								FROM TRANS_SKRINING_LABU_DARAH
								WHERE TSLD_KODE_LABU = TPLD.TPLD_KODE_LABU
							), 'YYYYMMDDHH24:MI:SS') AS SORT_TGL_SKRINING,
						RGD.RGD_NAMA AS NAMA_GOLDAR,
						CASE WHEN
							(
								SELECT COUNT(*)
								FROM TRANS_SKRINING_LABU_DARAH TSLD
								WHERE TSLD.TSLD_KODE_LABU = TPLD.TPLD_KODE_LABU
							) > 0 THEN 1
							ELSE 0
						END IS_SKRINING,
						CASE WHEN
							(
								SELECT LISTAGG(TSLD.TSLD_HASIL, ',') WITHIN
								GROUP
									(
										ORDER BY REF_SKRIN_TES_DRH_RSTD_KODE ASC
									)
								FROM TRANS_SKRINING_LABU_DARAH TSLD
								WHERE TSLD.TSLD_KODE_LABU = TPLD.TPLD_KODE_LABU
							) LIKE '%1%' THEN 1
							ELSE 0
						END IS_REAKTIF,
						TPLD.TPLD_STATUS_LABU AS STATUS_LABU,
						TPLD.TPLD_STATUS_LOKASI_LABU AS STATUS_LOKASI_LABU,
						CASE WHEN
							(
								SELECT LISTAGG(TSLD.TSLD_HASIL, ',') WITHIN
								GROUP
									(
										ORDER BY REF_SKRIN_TES_DRH_RSTD_KODE ASC
									)
								FROM TRANS_SKRINING_LABU_DARAH TSLD
								WHERE TSLD.TSLD_KODE_LABU = TPLD.TPLD_KODE_LABU
							) LIKE '%1%' THEN 'reaktif'
							ELSE 'tidak-reaktif'
						END \"DT_RowClass\"
					FROM TRANS_PENERIMAAN_LABU_DARAH TPLD
					INNER JOIN TRANS_MED_CHECK_PENDONOR TMCD ON TPLD.TRANS_MED_CHECKUP_TMCP_ID = TMCD.TMCP_ID
					INNER JOIN REF_GOLDAR RGD ON TMCD.REF_GOLDAR_RGD_KODE = RGD.RGD_KODE
					WHERE TPLD.TPLD_TGL_PENERIMAAN IS NOT NULL
						AND NVL(TPLD.TPLD_IS_BATAL, '0') = '0'
						AND TPLD.TPLD_STATUS_RELEASE NOT IN ('2','4')
						--AND TPLD.TPLD_STATUS_LOKASI_LABU NOT IN ('3','4','5','6','7')
					) TBL_TPLD
				$order
				)
			$where
		");*/

		/* perubahan sesuai mantis 5566*/
		$query = $this->db->query("
			SELECT
				TBL_TPLD_PARENT.*,
				TO_CHAR(
					(
						SELECT MAX(TSLD_TANGGAL)
						FROM TRANS_SKRINING_LABU_DARAH
						WHERE TSLD_KODE_LABU = TBL_TPLD_PARENT.KODE_LABU_PARENT
					), 'DD-MM-YYYY HH24:MI:SS') AS TGL_SKRINING,
				TO_CHAR(
					(
						SELECT MAX(TSLD_TANGGAL)
						FROM TRANS_SKRINING_LABU_DARAH
						WHERE TSLD_KODE_LABU = TBL_TPLD_PARENT.KODE_LABU_PARENT
					), 'YYYYMMDDHH24:MI:SS') AS SORT_TGL_SKRINING,
				CASE WHEN
					(
						SELECT COUNT(*)
						FROM TRANS_SKRINING_LABU_DARAH TSLD
						WHERE TSLD.TSLD_KODE_LABU = TBL_TPLD_PARENT.KODE_LABU_PARENT
					) > 0 THEN 1
					ELSE 0
				END IS_SKRINING,
				CASE WHEN
					(
						SELECT string_agg(TSLD.TSLD_HASIL::text, ',' ORDER BY REF_SKRIN_TES_DRH_RSTD_KODE ASC)
						FROM TRANS_SKRINING_LABU_DARAH TSLD
						WHERE TSLD.TSLD_KODE_LABU = TBL_TPLD_PARENT.KODE_LABU_PARENT
					) LIKE '%1%' THEN 1
					ELSE 0
				END IS_REAKTIF,
				CASE WHEN
					(
						SELECT string_agg(TSLD.TSLD_HASIL::text, ',' ORDER BY REF_SKRIN_TES_DRH_RSTD_KODE ASC)
						FROM TRANS_SKRINING_LABU_DARAH TSLD
						WHERE TSLD.TSLD_KODE_LABU = TBL_TPLD_PARENT.KODE_LABU_PARENT
					) LIKE '%1%' THEN 'reaktif'
					ELSE 'tidak-reaktif'
				END \"DT_RowClass\"
			FROM
			(
				SELECT
					TBL_TPLD_FILTER.*,
					(
						SELECT TPLD.TPLD_KODE_LABU
						FROM TRANS_PENERIMAAN_LABU_DARAH TPLD
						WHERE substr(TPLD.TPLD_KODE_LABU,1,8) = substr(TBL_TPLD_FILTER.KODE_LABU,1,8) AND TPLD.TPLD_KODE_LABU_ASAL IS NULL
					) KODE_LABU_PARENT
				FROM (
					SELECT
						TBL_TPLD.*,
						ROW_NUMBER() OVER (ORDER BY SORT_TGL_PENERIMAAN DESC) AS NO
					FROM (
						SELECT
							TPLD.TPLD_ID AS KODE_TRANS_PENERIMAAN,
							TPLD.TPLD_KODE_LABU AS KODE_LABU,
							TPLD.TPLD_KODE_FISIK AS NO_FISIK,
							TO_CHAR(TMCD.TMCP_TGL_REGISTRASI, 'DD-MM-YYYY HH24:MI:SS') AS TGL_REGISTRASI,
							TO_CHAR(TPLD.TPLD_TGL_PENERIMAAN, 'DD-MM-YYYY HH24:MI:SS') AS TGL_PENERIMAAN,
							TO_CHAR(TMCD.TMCP_TGL_REGISTRASI, 'YYYYMMDDHH24:MI:SS') AS SORT_TGL_REGISTRASI,
							TO_CHAR(TPLD.TPLD_TGL_PENERIMAAN, 'YYYYMMDDHH24:MI:SS') AS SORT_TGL_PENERIMAAN,
							RGD.RGD_NAMA AS NAMA_GOLDAR,
							TPLD.TPLD_STATUS_LABU AS STATUS_LABU,
							TPLD.TPLD_STATUS_LOKASI_LABU AS STATUS_LOKASI_LABU
						FROM TRANS_PENERIMAAN_LABU_DARAH TPLD
						INNER JOIN TRANS_MED_CHECK_PENDONOR TMCD ON TPLD.TRANS_MED_CHECKUP_TMCP_ID = TMCD.TMCP_ID
						INNER JOIN REF_GOLDAR RGD ON TMCD.REF_GOLDAR_RGD_KODE = RGD.RGD_KODE
						LEFT JOIN DET_TR_KIRIM_LABU_DARAH_UPTD DTKLDU on DTKLDU.DTKLDU_KODE_LABU = TPLD.TPLD_KODE_LABU
						WHERE TPLD.TPLD_TGL_PENERIMAAN IS NOT NULL
							AND COALESCE(TPLD.TPLD_IS_BATAL, '0') = '0'
							AND TPLD.TPLD_STATUS_RELEASE NOT IN ('2','4')
							AND NOT TPLD.TPLD_STATUS_LABU = '4'
							AND TMCD.TMCP_STATUS_DITERIMA_LABU = '1'
							AND COALESCE(DTKLDU.DTKLDU_ISREJECT, '0') = '0'
						) TBL_TPLD
					$order
					) TBL_TPLD_FILTER
				$where
			) TBL_TPLD_PARENT
		");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	/* backup 2021-06-08
	public function loadData($param = array()) {
		$where = "";
		$order = "";

		if (!empty($param['order_name'])) {
			$order .= " ORDER BY " . $param['order_name'];
		} else {
			$order .= " ORDER BY SORT_TGL_PENERIMAAN DESC ,NVL(SORT_TGL_SKRINING, TO_CHAR(SYSDATE, 'YYYYMMDDHH24:MI:SS')) DESC";
		}

		if (isset($param['start']) && isset($param['limit'])) {
			$where .= " WHERE NO >= " . $param['start'] . " AND NO <= " . $param['limit'] . "";
		}

		$query = $this->db->query("
			SELECT *
			FROM (
				SELECT TBL_TPLD.*
					,ROW_NUMBER() OVER (
						ORDER BY SORT_TGL_PENERIMAAN DESC
							,NVL(SORT_TGL_SKRINING, TO_CHAR(SYSDATE, 'YYYYMMDDHH24:MI:SS')) DESC
						) AS NO
				FROM (
					SELECT TPLD.TPLD_ID AS KODE_TRANS_PENERIMAAN
						,TPLD.TPLD_KODE_LABU AS KODE_LABU
						,TPLD.TPLD_KODE_FISIK AS NO_FISIK
						,TO_CHAR(TMCD.TMCP_TGL_REGISTRASI, 'DD-MM-YYYY HH24:MI:SS') AS TGL_REGISTRASI
						,TO_CHAR(TPLD.TPLD_TGL_PENERIMAAN, 'DD-MM-YYYY HH24:MI:SS') AS TGL_PENERIMAAN
						,TO_CHAR((
								SELECT MAX(TSLD_TANGGAL)
								FROM TRANS_SKRINING_LABU_DARAH
								WHERE TSLD_KODE_LABU = TPLD.TPLD_KODE_LABU
								), 'DD-MM-YYYY HH24:MI:SS') AS TGL_SKRINING
						,TO_CHAR(TMCD.TMCP_TGL_REGISTRASI, 'YYYYMMDDHH24:MI:SS') AS SORT_TGL_REGISTRASI
						,TO_CHAR(TPLD.TPLD_TGL_PENERIMAAN, 'YYYYMMDDHH24:MI:SS') AS SORT_TGL_PENERIMAAN
						,TO_CHAR((
								SELECT MAX(TSLD_TANGGAL)
								FROM TRANS_SKRINING_LABU_DARAH
								WHERE TSLD_KODE_LABU = TPLD.TPLD_KODE_LABU
								), 'YYYYMMDDHH24:MI:SS') AS SORT_TGL_SKRINING
						,RGD.RGD_NAMA AS NAMA_GOLDAR
						,CASE 
							WHEN (
									SELECT COUNT(*)
									FROM TRANS_SKRINING_LABU_DARAH TSLD
									WHERE TSLD.TSLD_KODE_LABU = TPLD.TPLD_KODE_LABU
									) > 0
								THEN 1
							ELSE 0
							END IS_SKRINING
						,CASE 
							WHEN (
									SELECT LISTAGG(TSLD.TSLD_HASIL, ',') WITHIN
									GROUP (
											ORDER BY REF_SKRIN_TES_DRH_RSTD_KODE ASC
											)
									FROM TRANS_SKRINING_LABU_DARAH TSLD
									WHERE TSLD.TSLD_KODE_LABU = TPLD.TPLD_KODE_LABU
									) LIKE '%1%'
								THEN 1
							ELSE 0
							END IS_REAKTIF
						,TPLD.TPLD_STATUS_LABU AS STATUS_LABU
						,TPLD.TPLD_STATUS_LOKASI_LABU AS STATUS_LOKASI_LABU
						,CASE 
							WHEN (
									SELECT LISTAGG(TSLD.TSLD_HASIL, ',') WITHIN
									GROUP (
											ORDER BY REF_SKRIN_TES_DRH_RSTD_KODE ASC
											)
									FROM TRANS_SKRINING_LABU_DARAH TSLD
									WHERE TSLD.TSLD_KODE_LABU = TPLD.TPLD_KODE_LABU
									) LIKE '%1%'
								THEN 'reaktif'
							ELSE 'tidak-reaktif'
							END \"DT_RowClass\"
					FROM TRANS_PENERIMAAN_LABU_DARAH TPLD
					INNER JOIN TRANS_MED_CHECK_PENDONOR TMCD ON TPLD.TRANS_MED_CHECKUP_TMCP_ID = TMCD.TMCP_ID
					INNER JOIN REF_GOLDAR RGD ON TMCD.REF_GOLDAR_RGD_KODE = RGD.RGD_KODE
					WHERE (
							TPLD.TPLD_STATUS_LABU = '1'
							AND TPLD_STATUS_LOKASI_LABU = '1'
							)
						AND TPLD.TPLD_TGL_PENERIMAAN IS NOT NULL
					) TBL_TPLD $order
				) $where
		");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}*/

	public function saveData($data) {
		$query = $this->db->query("
			SELECT *
			FROM TRANS_PENERIMAAN_LABU_DARAH TPLD
			INNER JOIN TRANS_MED_CHECK_PENDONOR TMCP ON TMCP.TMCP_ID = TPLD.TRANS_MED_CHECKUP_TMCP_ID
				AND COALESCE(TMCP.TMCP_ISBATAL, '0') = '0'
			WHERE TPLD.TPLD_ID = '" . $data['KODE_TRANS_PENERIMAAN'] . "'
        ");

		$this->db->trans_begin();
		if ($query->num_rows() > 0) {
			$data_penerimaan = $query->row();
			$this->db->set('htmld_id', "nextval('SC_HIST_TRANS_MUTASI_LABU')", FALSE);
			$this->db->set('tr_pen_labu_drh_tpld_id', $data_penerimaan->tpld_id);
			$this->db->set('htmld_kode_labu', $data_penerimaan->tpld_kode_labu);
			$this->db->set('htmld_status_labu', $data_penerimaan->tpld_status_labu);
			$this->db->set('htmld_tgl_mutasi', $data_penerimaan->tpld_tgl_mutasi_terakhir);
			$this->db->set('trans_kunj_pasien_tkpas_id', NULL);
			$this->db->set('htmld_noreg', NULL);
			$this->db->set('htmld_nomr', NULL);
			$this->db->set('mst_ruang_rs_msrrs_kode', $data_penerimaan->mst_ruang_rs_msrrs_kode);
			$this->db->set('htmld_norak', $data_penerimaan->tpld_norak);
			$this->db->set('htmld_insertdate', $data_penerimaan->tpld_insertdate);
			$this->db->set('htmld_userinsert', $data_penerimaan->tpld_userinsert);
			$this->db->set('htmld_lastupdate', $data_penerimaan->tpld_lastupdate);
			$this->db->set('htmld_userupdate', $data_penerimaan->tpld_userupdate);
			$this->db->set('ref_volume_labu_drh_rvlb_kd', $data_penerimaan->ref_volume_labu_drh_rvlb_kd);
			$this->db->set('htmld_status_lokasi_labu', $data_penerimaan->tpld_status_lokasi_labu);
			$this->db->insert('hist_trans_mutasi_labu_darah');
			if ($this->db->affected_rows() > 0) {
				$this->db->set('tpld_status_labu', $data['STATUS_LABU']);
				$this->db->set('tpld_status_lokasi_labu', $data['STATUS_LOKASI_LABU']);
				$this->db->set('tpld_lastupdate', 'NOW()', FALSE);
				$this->db->set('tpld_userupdate', $this->session->userdata('userid'));
				$this->db->where('tpld_id', $data['KODE_TRANS_PENERIMAAN']);
				$this->db->update('trans_penerimaan_labu_darah');
			}
		}
		if ($this->db->trans_status() === TRUE) {
			$this->db->trans_commit();
			return TRUE;
		} else {
			$this->db->trans_rollback();
			return FALSE;
		}
	}

}
