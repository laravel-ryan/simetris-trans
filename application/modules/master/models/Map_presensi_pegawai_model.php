<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of Map_presensi_pegawai_model
 *
 * @author arbudt
 */
class Map_presensi_pegawai_model extends MY_Model {

	//put your code here
	function __construct() {
		parent::__construct();
	}

	public function dataMappingByParams($params = array(), $notIdMapping = '') {
		$this->db->select("
			MPPA.MPPKA_ID AS ID_MAPPING,
			M.RMPRE_KODE AS MESIN_KODE,
			M.RMPRE_LOC_CODE AS MESIN_LOC_CODE,
			M.RMPRE_NAMA AS MESIN_NAMA,
			M.RMPRE_LOKASI AS MESIN_LOKASI,
			M.RMPRE_IP AS MESIN_IP,
			MPG.MPG_KODE AS KODE_PEGAWAI,
			MPG.MPG_NAMA AS NAMA_PEGAWAI,
			(
				SELECT LISTAGG(MU2.MSU_NAMA, ', ') WITHIN GROUP (ORDER BY MU2.MSU_NAMA) 
				FROM TRANS_UNIT_PEGAWAI TUP 
				JOIN MST_UNIT MU2 ON MU2.MSU_KODE = TUP.MST_UNIT_MSU_KODE
				WHERE TUP.MST_PEGAWAI_MPG_KODE = MPPA.MST_PEGAWAI_MPG_KODE
				AND TUP.TUP_ISAKTIF = '1'
				AND TUP.TUP_TGL_SKMULAI <= SYSDATE
				AND NVL(TUP.TUP_TGL_SKAKHIR, SYSDATE) >= SYSDATE
				) AS PENEMPATAN_PEGAWAI,
			MU.MSU_KODE AS KODE_UNIT,
			MU.MSU_NAMA AS NAMA_UNIT,
			MUI.MINS_KODE AS KODE_INSTALASI,
			MUI.MINS_NAMA AS NAMA_INSTALASI,
			NVL(MPPA.MPPKA_ISAKTIF, '0') AS IS_AKTIF,
			CASE 
				WHEN MPPA.MST_PEGAWAI_MPG_KODE IS NOT NULL THEN 'pegawai'
				WHEN MPPA.MST_PEG_RESIDENT_MPRES_KODE IS NOT NULL THEN 'residen'
				WHEN MPPA.MST_UNIT_MSU_KODE IS NOT NULL THEN 'unit'
				WHEN MPPA.MST_UNIT_INSTALASI_MINS_KODE IS NOT NULL THEN 'instalasi'
			END JENIS_MAPPING
			");
		$this->db->from('MAP_PRESENSI_PEG_KHUSUS_AREA MPPA');
		$this->db->join('REF_MESIN_PRESENSI M', 'M.RMPRE_KODE = MPPA.REF_MSN_PRESENSI_RMPRE_KODE');
		$this->db->join('MST_PEGAWAI MPG', 'MPG.MPG_KODE = MPPA.MST_PEGAWAI_MPG_KODE', 'left');
		$this->db->join('MST_UNIT MU', 'MU.MSU_KODE = MPPA.MST_UNIT_MSU_KODE', 'left');
		$this->db->join('MST_UNIT_INSTALASI MUI', 'MUI.MINS_KODE = MPPA.MST_UNIT_INSTALASI_MINS_KODE', 'left');
		if(!empty($params['MST_PEGAWAI_MPG_KODE'])){
			$this->db->where('MPPA.MST_PEGAWAI_MPG_KODE', $params['MST_PEGAWAI_MPG_KODE']);
		}
		if(!empty($params['REF_MSN_PRESENSI_RMPRE_KODE'])){
			$this->db->where('MPPA.REF_MSN_PRESENSI_RMPRE_KODE', $params['REF_MSN_PRESENSI_RMPRE_KODE']);
		}
		if(!empty($params['MST_UNIT_MSU_KODE'])){
			$this->db->where('MPPA.MST_UNIT_MSU_KODE', $params['MST_UNIT_MSU_KODE']);
		}
		if(!empty($notIdMapping)){
			$this->db->where('MPPA.MPPKA_ID != ', $notIdMapping);
		}
		$this->db->order_by('M.RMPRE_NAMA', 'ASC');
		$query = $this->db->get();
		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return NULL;
		}
	}

	function dataMesinPresensi($key) {
		$query = $this->db->query("
			SELECT 
			RMPRE_KODE AS KODE
			,RMPRE_NAMA AS NAMA
			,RMPRE_LOKASI AS LOKASI
			,RMPRE_IP AS IP
			,RMPRE_LOC_CODE AS LOC_CODE
			,RMPRE_NAMA||' ('||RMPRE_IP||')' AS TEXT
			FROM REF_MESIN_PRESENSI
			WHERE RMPRE_ISAKTIF = '1'
			AND RMPRE_IP IS NOT NULL
			AND (
				LOWER(REPLACE(RMPRE_NAMA,'.','')) LIKE LOWER('%$key%') 
				OR LOWER(REPLACE(RMPRE_LOKASI,'.','')) LIKE LOWER('%$key%')
				OR LOWER(RMPRE_IP) LIKE LOWER('%$key%')
				OR LOWER(REPLACE(RMPRE_LOC_CODE,'.','')) LIKE LOWER('%$key%')
				)
			ORDER BY RMPRE_NAMA ASC
			");
		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return NULL;
		}
	}

	function dataPegawai($key) {
		$query = $this->db->query("
			SELECT 
			MPG_KODE AS KODE
			,TRIM(MPG_GELAR_DEPAN||' '||MPG_NAMA||' '||MPG_GELAR_BELAKANG||' ('||MPG_HANDKEY||')') AS TEXT
			FROM MST_PEGAWAI
			WHERE MPG_ISAKTIF = '1'
			AND (
				LOWER(REPLACE(MPG_NAMA,'.','')) LIKE LOWER('%$key%') 
				OR LOWER(REPLACE(MPG_HANDKEY,'.','')) LIKE LOWER('%$key%')
				)
			ORDER BY TEXT ASC
			");
		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return NULL;
		}
	}

	function dataUnit($key) {
		$query = $this->db->query("
			SELECT 
			MSU_KODE AS KODE
			,TRIM(MSU_NAMA||' ('||MSU_KODE||')') AS TEXT
			FROM MST_UNIT
			WHERE MSU_ISAKTIF = '1'
			AND (
				LOWER(REPLACE(MSU_KODE,'.','')) LIKE LOWER('%$key%') 
				OR LOWER(REPLACE(MSU_NAMA,'.','')) LIKE LOWER('%$key%')
				)
			ORDER BY TEXT ASC
			");
		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return NULL;
		}
	}

	function dataInstalasi($key) {
		$query = $this->db->query("
			SELECT 
			MINS_KODE AS KODE
			,TRIM(MINS_NAMA||' ('||MINS_KODE||')') AS TEXT
			FROM MST_UNIT_INSTALASI
			WHERE MINS_ISAKTIF = '1'
			AND (
				LOWER(REPLACE(MINS_KODE,'.','')) LIKE LOWER('%$key%') 
				OR LOWER(REPLACE(MINS_NAMA,'.','')) LIKE LOWER('%$key%')
				)
			ORDER BY TEXT ASC
			");
		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return NULL;
		}
	}

	function saveMapping($newData){
		$status = 1;
		$idMapping = $newData['MPPKA_ID'];
		unset($newData['MPPKA_ID']);

		if(!empty($idMapping)){
			unset($newData['MPPKA_USERINSERT']);
			$this->db->set("MPPKA_LASTUPDATE", "SYSDATE", FALSE);
			$this->db->where("MPPKA_ID", $idMapping);
			$this->db->update("MAP_PRESENSI_PEG_KHUSUS_AREA", $newData);
			if ($this->db->affected_rows() < 1) {
				$status = 0;
			}else{
				$status = 1;
			}
		}else{
			$idMapping = $this->ora_get_guid();
			$this->db->set('MPPKA_ID',$idMapping);
			$this->db->set("MPPKA_INSERTDATE", "SYSDATE", FALSE);
			$this->db->set("MPPKA_LASTUPDATE", "SYSDATE", FALSE);	
			$this->db->insert("MAP_PRESENSI_PEG_KHUSUS_AREA", $newData);
			if ($this->db->affected_rows() < 1) {
				$status = 0;
			}else{
				$status = 1;
			}
		}
		return array(
			'status' => $status,
			'id' => $idMapping
		);
	}
	
}
