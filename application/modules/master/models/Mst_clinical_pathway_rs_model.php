<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Mst_clinical_pathway_rs_model extends MY_Model {
	public function __construct() {
		parent::__construct();
	}
	public function get_icd10($key) {
		if (strlen($key) < 3) {
			return NULL;
		}
		$query = $this->db->query("
			SELECT
				MICD10.MICD10_KODE \"id\",
				MICD10.MICD10_KODE || ' - ' || MICD10.MICD10_PENYAKIT \"text\"
			FROM MST_ICD10CODE MICD10
			WHERE lower(MICD10.MICD10_KODE) LIKE lower('%$key%')
				OR lower(MICD10.MICD10_PENYAKIT) LIKE lower('%$key%')
		");
		$result = $query->result_array();
		return $result;
	}
	public function get_icd9cm($key) {
		if (strlen($key) < 3) {
			return NULL;
		}
		$query = $this->db->query("
			SELECT
				ICD9CM.ICD9CM_KODE \"id\",
				ICD9CM.ICD9CM_KODE || ' - ' || ICD9CM.ICD9CM_KETERANGAN \"text\"
			FROM MST_ICD9CM ICD9CM
			WHERE lower(ICD9CM.ICD9CM_KODE) LIKE lower('%$key%')
				OR lower(ICD9CM.ICD9CM_KETERANGAN) LIKE lower('%$key%')
		");
		$result = $query->result_array();
		return $result;
	}
	public function get_icd10_inklusi($mcprs_kode) {
		if (empty($mcprs_kode)) {
			return NULL;
		}
		$query = $this->db->query("
			SELECT
				TBL.ICD10_KODE \"kode\",
				MICD10.MICD10_PENYAKIT \"penyakit\",
				MICD10.MICD10_KODE || ' - ' || MICD10.MICD10_PENYAKIT \"text\"
			FROM (
				SELECT
					regexp_substr((SELECT MCPRS_ICD10_KODE_INKLUSI FROM MST_CLINICAL_PATHWAY_RS WHERE MCPRS_KODE = '$mcprs_kode'), '[^|]+', 1, LEVEL) ICD10_KODE
				FROM DUAL
				CONNECT BY LEVEL <= regexp_count((SELECT MCPRS_ICD10_KODE_INKLUSI FROM MST_CLINICAL_PATHWAY_RS WHERE MCPRS_KODE = '$mcprs_kode'), '[^|]+')
			) TBL
			JOIN MST_ICD10CODE MICD10 ON MICD10.MICD10_KODE = TBL.ICD10_KODE
		");
		$result = $query->result_array();
		return $result;
	}
	public function get_icd9cm_inklusi($mcprs_kode) {
		if (empty($mcprs_kode)) {
			return NULL;
		}
		$query = $this->db->query("
			SELECT
				TBL.ICD9CM_KODE \"kode\",
				ICD9CM.ICD9CM_KETERANGAN \"keterangan\",
				ICD9CM.ICD9CM_KODE || ' - ' || ICD9CM.ICD9CM_KETERANGAN \"text\"
			FROM (
				SELECT
					regexp_substr((SELECT MCPRS_ICD9CM_KODE_INKLUSI FROM MST_CLINICAL_PATHWAY_RS WHERE MCPRS_KODE = '$mcprs_kode'), '[^|]+', 1, LEVEL) ICD9CM_KODE
				FROM DUAL
				CONNECT BY LEVEL <= regexp_count((SELECT MCPRS_ICD9CM_KODE_INKLUSI FROM MST_CLINICAL_PATHWAY_RS WHERE MCPRS_KODE = '$mcprs_kode'), '[^|]+')
			) TBL
			JOIN MST_ICD9CM ICD9CM ON ICD9CM.ICD9CM_KODE = TBL.ICD9CM_KODE
		");
		$result = $query->result_array();
		return $result;
	}
	public function get_mst_clinical_pathway_rs($param) {
		$clause = "";
		if (!empty($param['mcprs_kode'])) {
			$mcprs_kode = $param['mcprs_kode'];
			$clause = " WHERE MCPRS.MCPRS_KODE = '$mcprs_kode' ";
		}
		$query = $this->db->query("
			SELECT
				MCPRS.MCPRS_KODE \"mcprs_kode\",
				MCPRS.MCPRS_NAMA_CP \"nama_cp\",
				MCPRS.MCPRS_KETERANGAN_CP \"keterangan_cp\",
				MCPRS.MCPRS_FILE_SOP \"file_sop\",
				MCPRS.MCPRS_ICD10_KODE_INKLUSI \"icd10_kode_inklusi\",
				MCPRS.MCPRS_ICD9CM_KODE_INKLUSI \"icd9cm_kode_inklusi\",
				MCPRS.MCPRS_KUERI_INKLUSI_LAIN \"kueri_inklusi_lain\",
				MCPRS.MCPRS_ISAKTIF \"status_aktif_kode\",
				CASE WHEN MCPRS.MCPRS_ISAKTIF = '1' THEN 'Aktif'
					ELSE 'Nonaktif' END \"status_aktif\"
			FROM MST_CLINICAL_PATHWAY_RS MCPRS
			$clause
		");
		$result = array();
		if (!empty($param['mcprs_kode'])) {
			$result = $query->row_array();
		} else {
			$result = $query->result_array();
		}
		return $result;
	}
	public function simpan_mst_clinical_pathway_rs($param) {
		$result = array(
			'status' => FALSE,
			'mcprs_kode' => ''
		);
		if (empty($param['nama_cp'])) {
			return $result;
		}
		$string_list_icd10_inklusi = $param['icd10_inklusi'];
		$string_list_icd9cm_inklusi = $param['icd9cm_inklusi'];
		/* if (!empty($param['list_icd10_inklusi'])) {
			$string_list_icd10_inklusi = implode('|', $param['list_icd10_inklusi']);
		}
		if (!empty($param['list_icd9cm_inklusi'])) {
			$string_list_icd9cm_inklusi = implode('|', $param['list_icd9cm_inklusi']);
		} */
		$this->db->trans_start();
		$this->db->set('MCPRS_NAMA_CP', $param['nama_cp']);
		$this->db->set('MCPRS_KETERANGAN_CP', $param['keterangan_cp']);
		$this->db->set('MCPRS_ICD10_KODE_INKLUSI', $string_list_icd10_inklusi);
		$this->db->set('MCPRS_ICD9CM_KODE_INKLUSI', $string_list_icd9cm_inklusi);
		$this->db->set('MCPRS_KUERI_INKLUSI_LAIN', $param['kueri_inklusi_lain']);
        if (isset($param['status_aktif_kode'])) {
            $this->db->set('MCPRS_ISAKTIF', '1');
        } else {
            $this->db->set('MCPRS_ISAKTIF', '0');
        }
		$this->db->set('MCPRS_LASTUPDATE', 'SYSDATE', FALSE);
		$this->db->set('MCPRS_USERUPDATE', $this->session->userdata('userid'), FALSE);
		if (empty($param['mcprs_kode'])) {
			$next_mcprs_kode = $this->ora_get_sequence('SC_MST_CLINICAL_PATHWAY_RS');
			$this->db->set('MCPRS_KODE', $next_mcprs_kode);
			$this->db->set('MCPRS_INSERTDATE', 'SYSDATE', FALSE);
			$this->db->set('MCPRS_USERINSERT', $this->session->userdata('userid'), FALSE);
			$this->db->insert('MST_CLINICAL_PATHWAY_RS');
			$result['mcprs_kode'] = $next_mcprs_kode;
		} else {
			$this->db->where('MCPRS_KODE', $param['mcprs_kode']);
			$this->db->update('MST_CLINICAL_PATHWAY_RS');
			$result['mcprs_kode'] = $param['mcprs_kode'];
		}
		$this->db->trans_complete();
		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
		} else {
			$this->db->trans_commit();
			$result['status'] = TRUE;
		}
		return $result;
	}
	public function get_setting_ftp($param) {
		if (empty($param['nama_fungsi'])) {
			return NULL;
		}
		$nama_fungsi = $param['nama_fungsi'];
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
				AND lower(SFSSERV.SFSSERV_NAMA_FUNGSI) = lower('$nama_fungsi')
		");
		$result = $query->row_array();
		return $result;
	}
	public function update_sop($param) {
		if (empty($param['mcprs_kode'])) {
			return FALSE;
		}
		if (empty($param['file_name'])) {
			return FALSE;
		}
		$this->db->trans_start();
		$this->db->set('MCPRS_FILE_SOP', $param['file_name']);
		$this->db->set('MCPRS_LASTUPDATE', 'SYSDATE', FALSE);
		$this->db->set('MCPRS_USERUPDATE', $this->session->userdata('userid'), FALSE);
		$this->db->where('MCPRS_KODE', $param['mcprs_kode']);
		$this->db->update('MST_CLINICAL_PATHWAY_RS');
		$this->db->trans_complete();
		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			return FALSE;
		} else {
			$this->db->trans_commit();
			return TRUE;
		}
	}
	public function cek_cp_inklusi($param) {
		if (empty($param['tkpas_id'])) {
			return FALSE;
		}
		$query = $this->db->query("
			SELECT
				MCPRS.MCPRS_KODE \"mcprs_kode\",
				MCPRS.MCPRS_NAMA_CP \"nama_cp\",
				MCPRS.MCPRS_KETERANGAN_CP \"keterangan_cp\",
				MCPRS.MCPRS_FILE_SOP \"file_sop\",
				MCPRS.MCPRS_ICD10_KODE_INKLUSI \"icd10_kode_inklusi\",
				MCPRS.MCPRS_ICD9CM_KODE_INKLUSI \"icd9cm_kode_inklusi\",
				MCPRS.MCPRS_KUERI_INKLUSI_LAIN \"kueri_inklusi_lain\"
			FROM MST_CLINICAL_PATHWAY_RS MCPRS
			WHERE MCPRS.MCPRS_ISAKTIF = '1'
		");
		$arr_cp_inklusi = $query->result_array();
	}
	public function generate_info_umum_dokumen_sop($mcprs_kode) {
		if (empty($mcprs_kode)) {
			return NULL;
		}
		$kelompok_ppa = $this->session->userdata('kelompok_ppa');
		$query = $this->db->query("
			SELECT 
				MFRICP.MFRICP_KODE \"row_kode\",
				MFRICP.MFRICP_NAMA \"row_nama\",
				MFRICP.MFRICP_PARENT \"parent\",
				MFRICP.MFRICP_IS_INFO_UMUM \"is_info_umum\",
				MFRICP.MFRICP_KUERI_INFO_UMUM \"kueri_info_umum\",
				MFRICP.MFRICP_KUERI_LOOKUP_DATA \"kueri_lookup_data\",
				MFRICP.MFRICP_IS_INPUT_TEKS \"jenis_input\",
				MFRICP.MFRICP_IS_HEADER \"is_header\",
				MFRICP.REF_KEL_PPA_RKPPA_KODE \"rkppa_kode\",
				CASE WHEN REGEXP_LIKE(MFRICP.REF_KEL_PPA_RKPPA_KODE, '(^|[|])$kelompok_ppa([|]|$)') THEN '1' ELSE '0' END \"is_edit\"
			FROM MST_FORM_ROW_ISIAN_CP MFRICP
			WHERE MFRICP.MFRICP_ISAKTIF = '1'
				AND MFRICP.MFRICP_IS_INFO_UMUM = '1'
				AND MFRICP.MST_CLINIC_PATH_RS_MCPRS_KD = '$mcprs_kode'
		");
		$result = $query->row_array();
		return $result;
	}
	public function generate_row_dokumen_sop($mcprs_kode) {
		if (empty($mcprs_kode)) {
			return NULL;
		}
		$kelompok_ppa = $this->session->userdata('kelompok_ppa');
		$ksm = $this->session->userdata('smf_dokter');
		$query = $this->db->query("
			SELECT 
				LEVEL - 1 \"level\",
				MFRICP.MFRICP_KODE \"row_kode\",
				MFRICP.MFRICP_NAMA \"row_nama\",
				MFRICP.MFRICP_PARENT \"parent\",
				MFRICP.MFRICP_IS_INFO_UMUM \"is_info_umum\",
				MFRICP.MFRICP_KUERI_INFO_UMUM \"kueri_info_umum\",
				MFRICP.MFRICP_KUERI_LOOKUP_DATA \"kueri_lookup_data\",
				MFRICP.MFRICP_IS_INPUT_TEKS \"jenis_input\",
				MFRICP.MFRICP_IS_HEADER \"is_header\",
				MFRICP.REF_KEL_PPA_RKPPA_KODE \"rkppa_kode\",
				MFRICP.MST_SMF_MSMF_KODE_DOK_INPUT \"smf_kode\",
				CASE WHEN (MFRICP.REF_KEL_PPA_RKPPA_KODE IS NULL OR REGEXP_LIKE(MFRICP.REF_KEL_PPA_RKPPA_KODE, '(^|[|])$kelompok_ppa([|]|$)'))
					AND (MFRICP.MST_SMF_MSMF_KODE_DOK_INPUT IS NULL OR REGEXP_LIKE(MFRICP.MST_SMF_MSMF_KODE_DOK_INPUT, '(^|[|])$ksm([|]|$)'))
					THEN '1' ELSE '0' END \"is_edit\"
			FROM MST_FORM_ROW_ISIAN_CP MFRICP
			WHERE MFRICP.MFRICP_ISAKTIF = '1'
				AND MFRICP.MFRICP_IS_INFO_UMUM = '0'
				AND MFRICP.MST_CLINIC_PATH_RS_MCPRS_KD = '$mcprs_kode'
			START WITH
				MFRICP.MFRICP_PARENT IS NULL
			CONNECT BY
				PRIOR MFRICP.MFRICP_KODE = MFRICP.MFRICP_PARENT
			ORDER SIBLINGS BY
				MFRICP.MFRICP_NO_URUT
		");
		$result = $query->result_array();
		return $result;
	}
	public function generate_col_dokumen_sop($mcprs_kode) {
		if (empty($mcprs_kode)) {
			return NULL;
		}
		$query = $this->db->query("
			SELECT
				MFCICP.MFCICP_KODE \"col_kode\",
				MFCICP.MFCICP_NAMA \"col_nama\"
			FROM MST_FORM_COLUMN_ISIAN_CP MFCICP
			WHERE MFCICP.MFCICP_ISAKTIF = '1'
				AND MFCICP.MST_CLINIC_PATH_RS_MCPRS_KD = '$mcprs_kode'
			ORDER BY MFCICP.MFCICP_NO_URUT
		");
		$result = $query->result_array();
		return $result;
	}
	public function generate_map_dokumen_sop($mcprs_kode) {
		if (empty($mcprs_kode)) {
			return NULL;
		}
		$query = $this->db->query("
			SELECT
				MFICP.MFICP_ID \"kode\",
				MFICP.MST_FORM_ROW_ISI_CP_MFRICP_KD \"row_kode\",
				MFICP.MST_FORM_COL_ISI_CP_MFCICP_KD \"col_kode\"
			FROM MAP_FORM_ISIAN_CP MFICP
			JOIN MST_FORM_ROW_ISIAN_CP MFRICP ON MFRICP.MFRICP_KODE = MFICP.MST_FORM_ROW_ISI_CP_MFRICP_KD
				AND MFRICP.MFRICP_ISAKTIF = '1'
				AND MFRICP.MST_CLINIC_PATH_RS_MCPRS_KD = '$mcprs_kode'
			JOIN MST_FORM_COLUMN_ISIAN_CP MFCICP ON MFCICP.MFCICP_KODE = MFICP.MST_FORM_COL_ISI_CP_MFCICP_KD
				AND MFCICP.MFCICP_ISAKTIF = '1'
			WHERE MFICP.MFICP_TGL_AWAL < SYSDATE
				AND (MFICP.MFICP_TGL_AKHIR > SYSDATE OR MFICP.MFICP_TGL_AKHIR IS NULL)
		");
		$arr_map = $query->result_array();
		$result = array();
		if (!empty($arr_map)) {
			foreach ($arr_map as $key => $map) {
				$result[$map['row_kode']][$map['col_kode']] = '1';
			}
		}
		return $result;
	}
	public function generate_lookup_data($string_query, $jenis_input) {
		if (empty($string_query)) {
			return NULL;
		}
		if (empty($jenis_input)) {
			return NULL;
		}
		$query = $this->db->query($string_query);
		$result_query = $query->result_array();
		$result = '';
		if ($jenis_input == '2') {
			$result = '<option value="">- pilih -</option>';
			if (!empty($result_query)) {
				foreach ($result_query as $value) {
					$result .= '<option value="' . $value['KODE'] . '">' . $value['TEXT'] . '</option>';
				}
			}
		} else if ($jenis_input == '3') {
			if (!empty($result_query)) {
				foreach ($result_query as $value) {
					$result .= '<option value="' . $value['KODE'] . '">' . $value['TEXT'] . '</option>';
				}
			}
		} else if ($jenis_input == 'info_umum') {
			if (!empty($result_query)) {
				foreach ($result_query as $value) {
					if ($value['FIELD'] == 'Mulai CP') {
						$result .= '<tr class="tr-mulai-cp">';
					} else {
						$result .= '<tr>';
					}
					$result .= '<td class="td-label">' . $value['FIELD'] . '</td>';
					$result .= '<td style="width: 20px;">:</td>';
					$result .= '<td style="font-weight: bold;">' . $value['VALUE'] . '</td>';
					$result .= '</tr>';
				}
			}
		}
		return $result;
	}
}