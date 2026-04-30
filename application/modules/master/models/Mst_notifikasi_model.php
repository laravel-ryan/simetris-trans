<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

# Model for Mst notifikasi
# Created : 08/04/2015
# By : Nanank

class Mst_notifikasi_model extends MY_Model
{
	public function __construct(){
		parent::__construct();
	}

	# Get data notifikasi
	public function getDataNotifikasi( $params = array() )
	{
		if( $this->session->userdata('usergroupid') == 116 || $this->isPelayanan($params['group_id']) == 1 ){
			$where_group = "";
		}else{
			if($params['group_id']){
				$where_group = "AND tns.mst_group_mg_id = '" .$params['group_id']. "'";
			}
			
		}
		$where_module_id ="";
		if($params['module_id']){
			$where_module_id =" AND tns.mst_modul_mm_id = '" . $params['module_id'] . "'";
		}
		if( !empty($params['all_unit']) && $params['all_unit'] == 1 )
		{
			$query = $this->db->query("
			    SELECT 
			        tdns.tdns_interval AS lama_interval,
			        tns.tns_id AS notifikasi_id,
			        tns.tns_nama_notifikasi AS nama_notifikasi,
			        tns.tns_ringkasan_notifikasi AS title,
			        tns.tns_jns_formula AS is_formula,
			        tns.tns_formula AS formula,
			        tns.tns_isi_notifikasi AS notifikasi,
			        tns.mst_modul_mm_id AS modul_id,
			        tns.mst_group_mg_id AS group_id,
			        tns.tns_is_pelayanan AS is_pelayanan,
			        tns.mst_unit_instalasi_mins_kode AS unit_instalasi,
			        tns.mst_unit_msu_kode AS satuan_kerja,
			        tns.tns_status_tampil AS is_tampil,
			        tns.tns_is_aktif AS aktif,
			        tns.tns_var_name AS var_name,
			        tdns.tdns_interval AS expired,
			        tns.tns_header AS header,
			        tdns.tdns_jml_hari AS lama_hari,
			        tdns.tdns_min_toleransi AS toleransi
			    FROM trans_det_notifikasi_sistem tdns
			    LEFT JOIN trans_notifikasi_sistem tns 
			        ON tns.tns_id = tdns.tr_notif_sys_tns_id
			    WHERE tdns.tdns_is_aktif = '1'
			        AND TO_CHAR(CURRENT_TIMESTAMP, 'HH24:MI') 
			            BETWEEN TO_CHAR(tdns.tdns_jam_mulai_tampil, 'HH24:MI')
			            AND TO_CHAR(tdns.tdns_jam_selesai_tampil, 'HH24:MI')
			        AND tns.mst_group_mg_id IS NULL
			        AND tns.mst_modul_mm_id IS NULL
			        AND tns.tns_is_aktif = '1'
			");

		}
		else
		{
			$query = $this->db->query("
			    SELECT 
			        tdns.tdns_interval AS lama_interval,
			        tns.tns_id AS notifikasi_id,
			        tns.tns_nama_notifikasi AS nama_notifikasi,
			        tns.tns_ringkasan_notifikasi AS title,
			        tns.tns_jns_formula AS is_formula,
			        tns.tns_formula AS formula,
			        tns.tns_isi_notifikasi AS notifikasi,
			        tns.mst_modul_mm_id AS modul_id,
			        tns.mst_group_mg_id AS group_id,
			        tns.tns_is_pelayanan AS is_pelayanan,
			        tns.mst_unit_instalasi_mins_kode AS unit_instalasi,
			        tns.mst_unit_msu_kode AS satuan_kerja,
			        tns.tns_status_tampil AS is_tampil,
			        tns.tns_is_aktif AS aktif,
			        tns.tns_var_name AS var_name,
			        tdns.tdns_interval AS expired,
			        tns.tns_header AS header,
			        tdns.tdns_jml_hari AS lama_hari,
			        tdns.tdns_min_toleransi AS toleransi
			    FROM trans_det_notifikasi_sistem tdns
			    LEFT JOIN trans_notifikasi_sistem tns 
			        ON tns.tns_id = tdns.tr_notif_sys_tns_id
			    WHERE tdns.tdns_is_aktif = '1'
			        AND TO_CHAR(CURRENT_TIMESTAMP, 'HH24:MI') 
			            BETWEEN TO_CHAR(tdns.tdns_jam_mulai_tampil, 'HH24:MI')
			            AND TO_CHAR(tdns.tdns_jam_selesai_tampil, 'HH24:MI')
			        $where_group
			       $where_module_id
			        AND tns.tns_is_aktif = '1'
			");

		}
		
		
		$isSyaratSatker = FALSE;

		foreach ($query->result() as $key => $value) {			
			if (!empty($value->SATUAN_KERJA)){
				$isSyaratSatker = TRUE;				
			}
		}

		if ($isSyaratSatker){
			$getSatkerUser = $this->getSatkerUser($this->session->userdata('userid'));
			$query = $this->db->query("
			    SELECT 
			        tdns.tdns_interval AS lama_interval,
			        tns.tns_id AS notifikasi_id,
			        tns.tns_nama_notifikasi AS nama_notifikasi,
			        tns.tns_ringkasan_notifikasi AS title,
			        tns.tns_jns_formula AS is_formula,
			        tns.tns_formula AS formula,
			        tns.tns_isi_notifikasi AS notifikasi,
			        tns.mst_modul_mm_id AS modul_id,
			        tns.mst_group_mg_id AS group_id,
			        tns.tns_is_pelayanan AS is_pelayanan,
			        tns.mst_unit_instalasi_mins_kode AS unit_instalasi,
			        tns.mst_unit_msu_kode AS satuan_kerja,
			        tns.tns_status_tampil AS is_tampil,
			        tns.tns_is_aktif AS aktif,
			        tns.tns_var_name AS var_name,
			        tdns.tdns_interval AS expired,
			        tns.tns_header AS header,
			        tdns.tdns_jml_hari AS lama_hari,
			        tdns.tdns_min_toleransi AS toleransi
			    FROM trans_det_notifikasi_sistem tdns
			    LEFT JOIN trans_notifikasi_sistem tns 
			        ON tns.tns_id = tdns.tr_notif_sys_tns_id
			    WHERE tdns.tdns_is_aktif = '1'
			        AND TO_CHAR(CURRENT_TIMESTAMP, 'HH24:MI') 
			            BETWEEN TO_CHAR(tdns.tdns_jam_mulai_tampil, 'HH24:MI')
			            AND TO_CHAR(tdns.tdns_jam_selesai_tampil, 'HH24:MI')
			        $where_group
			       $where_module_id
			        AND (tns.mst_unit_msu_kode IS NULL OR tns.mst_unit_msu_kode = '" . $getSatkerUser . "')
			        AND tns.tns_is_aktif = '1'
			");

		}


		return $query;
	}

	public function getNotifikasi( $kode )
	{
		$sql = "
		    SELECT 
		        (tdns.tdns_interval * 1000) AS lama_interval,
		        tns.tns_id AS notifikasi_id,
		        tns.tns_nama_notifikasi AS nama_notifikasi,
		        tns.tns_ringkasan_notifikasi AS title,
		        tns.tns_jns_formula AS is_formula,
		        tns.tns_formula AS formula,
		        tns.tns_isi_notifikasi AS notifikasi,
		        tns.mst_modul_mm_id AS modul_id,
		        tns.mst_group_mg_id AS group_id,
		        tns.tns_is_pelayanan AS is_pelayanan,
		        tns.mst_unit_instalasi_mins_kode AS unit_instalasi,
		        tns.mst_unit_msu_kode AS satuan_kerja,
		        tns.tns_status_tampil AS is_tampil,
		        tns.tns_is_aktif AS aktif,
		        tns.tns_var_name AS var_name,
		        tdns.tdns_interval AS expired,
		        tns.tns_header AS header,
		        tdns.tdns_jml_hari AS lama_hari,
		        tdns.tdns_min_toleransi AS toleransi,
		        tns.tns_ip_komputer AS ip_komputer,
		        to_char(tdns.tdns_jam_mulai_tampil, 'HH24:MI') AS jam_mulai_tampil,
		        to_char(tdns.tdns_jam_selesai_tampil, 'HH24:MI') AS jam_selesai_tampil
		    FROM trans_det_notifikasi_sistem tdns
		    LEFT JOIN trans_notifikasi_sistem tns 
		        ON tns.tns_id = tdns.tr_notif_sys_tns_id
		    WHERE tdns.tdns_is_aktif = '1'
		      AND tns.tns_id = ?
		";

		$query = $this->db->query($sql, [$kode]);

		return $query;

	}

	public function isPelayanan($groupId)
	{
	    $sql = "
	        SELECT COALESCE(mg_is_instalasi_ply, '0') AS mg_is_instalasi_ply
	        FROM mst_group
	        WHERE mg_id = ?
	    ";

	    $row = $this->db->query($sql, [$groupId])->row();

	    return $row ? $row->mg_is_instalasi_ply : 0;
	}

	public function getSatkerUser($userId)
	{
	    $sql = "
	        SELECT 
	            tup.mst_unit_msu_kode AS kode_unit
	        FROM trans_unit_pegawai tup
	        JOIN mst_user mu ON mu.mst_peg_mpg_kode = tup.mst_pegawai_mpg_kode
	        WHERE tup.tup_isaktif = '1'
	          AND mu.mu_userid = ?
	        LIMIT 1
	    ";

	    $query = $this->db->query($sql, [$userId]);
	    $row = $query->row();

	    return $row ? $row->kode_unit : null;
	}

}