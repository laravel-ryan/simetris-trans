<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mst_ikt_rs_model extends MY_Model {
    function __construct() {
        parent::__construct();
    }
    // public function getDTMstIktRs()
    // {
    // 	$sql = "SELECT 
				// MIKTRS.MIKTRS_KODE AS KODE
				// ,MIKTRS.MIKTRS_NAMA AS NAMA
				// ,MIKTRS.MIKTRS_ISAKTIF AS STATUS
				// ,TO_CHAR(MIKTRS.MIKTRS_LASTUPDATE, 'DD-MM-YYYY') AS LASTUPDATE
				// ,TO_CHAR(MIKTRS.MIKTRS_TGL_AWAL, 'DD-MM-YYYY') AS TGL_AWAL
				// ,TO_CHAR(MIKTRS.MIKTRS_TGL_AKHIR, 'DD-MM-YYYY') AS TGL_AKHIR
				// ,TO_CHAR(MIKTRS.MIKTRS_TGL_AWAL, 'YYYY') AS TAHUN_TGL_AWAL
				// ,TO_CHAR(MIKTRS.MIKTRS_TGL_AKHIR, 'YYYY') AS TAHUN_TGL_AKHIR
				// ,MIKTRS.MIKTRS_WAKTU_PELAPORAN_DATA AS WAKTU_PELAPORAN_KODE
				// 					,CASE 
				// 					WHEN MIKTRS.MIKTRS_WAKTU_PELAPORAN_DATA = '1' THEN 'TAHUNAN'
				// 					WHEN MIKTRS.MIKTRS_WAKTU_PELAPORAN_DATA = '2' THEN 'SEMESTERAN'
				// 					WHEN MIKTRS.MIKTRS_WAKTU_PELAPORAN_DATA = '3' THEN 'TRIWULAN'
				// 					WHEN MIKTRS.MIKTRS_WAKTU_PELAPORAN_DATA = '4' THEN 'BULANAN'
				// 					END AS WAKTU_PELAPORAN_TEXT
				// ,MIKTRS.MIKTRS_PERIODE_ANALISA AS PERIODE_ANALISA_KODE
				// 					,CASE 
				// 					WHEN MIKTRS.MIKTRS_PERIODE_ANALISA = '1' THEN 'TAHUNAN'
				// 					WHEN MIKTRS.MIKTRS_PERIODE_ANALISA = '2' THEN 'SEMESTERAN'
				// 					WHEN MIKTRS.MIKTRS_PERIODE_ANALISA = '3' THEN 'TRIWULAN'
				// 					WHEN MIKTRS.MIKTRS_PERIODE_ANALISA = '4' THEN 'BULANAN'
				// 					END AS PERIODE_ANALISA_TEXT
				// ,MIKTRS.MIKTRS_METODE_ANALISA AS METODE_ANALISA_KODE
				// 					,CASE 
				// 					WHEN MIKTRS.MIKTRS_METODE_ANALISA = '1' THEN 'Akumulatif'
				// 					WHEN MIKTRS.MIKTRS_METODE_ANALISA = '2' THEN 'Rerata'
				// 					WHEN MIKTRS.MIKTRS_METODE_ANALISA = '3' THEN 'Input Terbesar'
				// 					WHEN MIKTRS.MIKTRS_METODE_ANALISA = '4' THEN 'Input Terakhir'
				// 					END AS METODE_ANALISA_TEXT
				// ,MIKTRS.MIKTRS_KATEGORI AS KATEGORI_KODE 
				// 					,CASE 
				// 					WHEN MIKTRS.MIKTRS_KATEGORI = '1' THEN 'IKT'
				// 					WHEN MIKTRS.MIKTRS_KATEGORI = '2' THEN 'IKI DIRUT'
				// 					WHEN MIKTRS.MIKTRS_KATEGORI = '3' THEN 'IKI Dir PMKP'
				// 					WHEN MIKTRS.MIKTRS_KATEGORI = '4' THEN 'IKI Dir POU'
				// 					WHEN MIKTRS.MIKTRS_KATEGORI = '5' THEN 'IKI Dir SDM'
				// 					WHEN MIKTRS.MIKTRS_KATEGORI = '6' THEN 'IKI Dir KEUANGAN'
				// 					END AS KATEGORI_TEXT
				// ,MIKTRS.MIKTRS_PARENT AS PARENT_KODE 
				// ,MIKTRS_PARENT.MIKTRS_NAMA  AS PARENT_TEXT
				// FROM MST_IKT_RS MIKTRS
				// LEFT JOIN MST_IKT_RS MIKTRS_PARENT ON MIKTRS.MIKTRS_PARENT = MIKTRS_PARENT.MIKTRS_KODE
				// ORDER BY MIKTRS.MIKTRS_NAMA";
    // 	$query = $this->db->query($sql);
    // 	$result = $query->result_array();
    // 	return $result;
    // }
    public function getDTMstIktRs()
    {
    	$sql = "SELECT
					--DISTINCT(MBP.MBP_KODE) KODE,
					MIKTRSSUB.KODE AS KODE
					,REPLACE(LPAD(CASE WHEN MIKTRSSUB.PARENT_KODE = 0 THEN '' ELSE '<ul><li> ' END, (LEVEL * 5), '#'), '#', '&nbsp;') || MIKTRSSUB.NAMA ||  CASE WHEN MIKTRSSUB.PARENT_KODE = 0 THEN '' ELSE '</ul></li> ' END AS TREE_NAMA
					,MIKTRSSUB.PARENT_KODE AS PARENT_KODE
					,LEVEL
					,NAMA
					,STATUS
					,LASTUPDATE
					,TGL_AWAL
					,TGL_AKHIR
					,TAHUN_TGL_AWAL
					,TAHUN_TGL_AKHIR
					,WAKTU_PELAPORAN_KODE
					,WAKTU_PELAPORAN_TEXT
					,PERIODE_ANALISA_KODE
					,PERIODE_ANALISA_TEXT
					,METODE_ANALISA_KODE
					,METODE_ANALISA_TEXT
					,KATEGORI_KODE
					,KATEGORI_TEXT
					,PARENT_TEXT
					,STATUS_AMBIL_DATA_TEXT
					,STATUS_AMBIL_DATA
					,STANDART_ACUAN_AMBIL_DATA
					,STANDART_ACUAN_AMBIL_DATA_TEXT
					,QUERY_AMBIL_DATA
					,FILE_KAMUS_INDIKATOR
					,SATKER
				FROM (
					SELECT MIKTRS.MIKTRS_KODE AS KODE
						,MIKTRS.MIKTRS_NAMA AS NAMA
						,MIKTRS.MIKTRS_ISAKTIF AS STATUS
						,TO_CHAR(MIKTRS.MIKTRS_LASTUPDATE, 'DD-MM-YYYY') AS LASTUPDATE
						,TO_CHAR(MIKTRS.MIKTRS_TGL_AWAL, 'DD-MM-YYYY') AS TGL_AWAL
						,TO_CHAR(MIKTRS.MIKTRS_TGL_AKHIR, 'DD-MM-YYYY') AS TGL_AKHIR
						,TO_CHAR(MIKTRS.MIKTRS_TGL_AWAL, 'YYYY') AS TAHUN_TGL_AWAL
						,TO_CHAR(MIKTRS.MIKTRS_TGL_AKHIR, 'YYYY') AS TAHUN_TGL_AKHIR
						,MIKTRS.MIKTRS_WAKTU_PELAPORAN_DATA AS WAKTU_PELAPORAN_KODE
						,CASE 
							WHEN MIKTRS.MIKTRS_WAKTU_PELAPORAN_DATA = '1'
								THEN 'TAHUNAN'
							WHEN MIKTRS.MIKTRS_WAKTU_PELAPORAN_DATA = '2'
								THEN 'SEMESTERAN'
							WHEN MIKTRS.MIKTRS_WAKTU_PELAPORAN_DATA = '3'
								THEN 'TRIWULAN'
							WHEN MIKTRS.MIKTRS_WAKTU_PELAPORAN_DATA = '4'
								THEN 'BULANAN'
							END AS WAKTU_PELAPORAN_TEXT
						,MIKTRS.MIKTRS_PERIODE_ANALISA AS PERIODE_ANALISA_KODE
						,CASE 
							WHEN MIKTRS.MIKTRS_PERIODE_ANALISA = '1'
								THEN 'TAHUNAN'
							WHEN MIKTRS.MIKTRS_PERIODE_ANALISA = '2'
								THEN 'SEMESTERAN'
							WHEN MIKTRS.MIKTRS_PERIODE_ANALISA = '3'
								THEN 'TRIWULAN'
							WHEN MIKTRS.MIKTRS_PERIODE_ANALISA = '4'
								THEN 'BULANAN'
							END AS PERIODE_ANALISA_TEXT
						,MIKTRS.MIKTRS_METODE_ANALISA AS METODE_ANALISA_KODE
						,CASE 
							WHEN MIKTRS.MIKTRS_METODE_ANALISA = '1'
								THEN 'Akumulatif'
							WHEN MIKTRS.MIKTRS_METODE_ANALISA = '2'
								THEN 'Rerata'
							WHEN MIKTRS.MIKTRS_METODE_ANALISA = '3'
								THEN 'Input Terbesar'
							WHEN MIKTRS.MIKTRS_METODE_ANALISA = '4'
								THEN 'Input Terakhir'
							END AS METODE_ANALISA_TEXT
						,MIKTRS.MIKTRS_KATEGORI AS KATEGORI_KODE
						,CASE 
							WHEN MIKTRS.MIKTRS_KATEGORI = '1'
								THEN 'IKT'
							WHEN MIKTRS.MIKTRS_KATEGORI = '2'
								THEN 'PK'
							WHEN MIKTRS.MIKTRS_KATEGORI = '3'
								THEN 'IKI Dir PMKP'
							WHEN MIKTRS.MIKTRS_KATEGORI = '4'
								THEN 'IKI Dir POU'
							WHEN MIKTRS.MIKTRS_KATEGORI = '5'
								THEN 'IKI Dir SDM'
							WHEN MIKTRS.MIKTRS_KATEGORI = '6'
								THEN 'IKI Dir KEUANGAN'
							WHEN MIKTRS.MIKTRS_KATEGORI = '7'
								THEN 'IMP'
							END AS KATEGORI_TEXT
						--,MIKTRS.MIKTRS_PARENT AS PARENT_KODE 
						,NVL(MIKTRS.MIKTRS_PARENT, '0') AS PARENT_KODE
						,MIKTRS_PARENT.MIKTRS_NAMA AS PARENT_TEXT
						,CASE WHEN MIKTRS.MIKTRS_STATUS_AMBIL_DATA = '1' THEN 'Query'
						WHEN MIKTRS.MIKTRS_STATUS_AMBIL_DATA = '2' THEN 'Ambil dari standart lain'
						WHEN MIKTRS.MIKTRS_STATUS_AMBIL_DATA = '3' THEN 'Manual'
						ELSE '' 
						END AS STATUS_AMBIL_DATA_TEXT
						,MIKTRS.MIKTRS_STATUS_AMBIL_DATA AS STATUS_AMBIL_DATA
						,MIKTRS.MST_IKT_RS_MIKTRS_KODE_AMBIL AS STANDART_ACUAN_AMBIL_DATA
						,MIKTRS_ACUAN_AMBIL.MIKTRS_NAMA AS STANDART_ACUAN_AMBIL_DATA_TEXT
						,MIKTRS.MIKTRS_KUERI_AMBIL_DATA AS QUERY_AMBIL_DATA
						,MIKTRS.MIKTRS_FILE_DO AS FILE_KAMUS_INDIKATOR
						,MIKTRS.MST_UNIT_MSU_KODE AS SATKER
					FROM MST_IKT_RS MIKTRS
					LEFT JOIN MST_IKT_RS MIKTRS_ACUAN_AMBIL ON MIKTRS.MST_IKT_RS_MIKTRS_KODE_AMBIL = MIKTRS_ACUAN_AMBIL.MIKTRS_KODE
					LEFT JOIN MST_IKT_RS MIKTRS_PARENT ON MIKTRS.MIKTRS_PARENT = MIKTRS_PARENT.MIKTRS_KODE
					) MIKTRSSUB START WITH MIKTRSSUB.PARENT_KODE = 0 CONNECT BY PRIOR MIKTRSSUB.KODE = MIKTRSSUB.PARENT_KODE
				ORDER SIBLINGS BY MIKTRSSUB.NAMA";
    	$query = $this->db->query($sql);
    	$result = $query->result_array();

		if($result){
			foreach ($result as $key => $value) {
				$satker_text = '';
				if($value['SATKER'] != ''){
					$arr_satker_kode = explode('|',$value['SATKER']);
					foreach ($arr_satker_kode as $key_satker => $value_satker) {
						$this->db->select("MSU_NAMA");
						$this->db->where("MSU_KODE", $value_satker);
						$query = $this->db->get('MST_UNIT');
						$result_satker = $query->row_array();
						$satker_nama = '-';
						if($result_satker){
							$satker_nama = $result_satker['MSU_NAMA'];
						}

						if($satker_text != ''){
							$satker_text .= ', '.$satker_nama;
						}
						else{
							$satker_text .= $satker_nama;
						}
					}
				}
				$result[$key]['SATKER_TEXT'] = $satker_text;
			}
		}

    	return $result;
    }
    public function simpanMstIktRs($post)
    {
		$id_mst_ikt = $post['id_mst_ikt'];
		$nama = $post['nama'];
		$tgl_awal = $post['tgl_awal'];
		$tgl_akhir = $post['tgl_akhir'];
		$status_aktif = $post['status_aktif'];
		$waktu_pelaporan = $post['waktu_pelaporan'];
		$periode_analisa = $post['periode_analisa'];
		$metode_analisa = $post['metode_analisa'];
		$kategori = $post['kategori'];
		$parent_mst_ikt = $post['parent_mst_ikt'];
		$user = $post['user'];
		$status_ambil_data = $post['status_ambil_data'];
		$query_ambil_data = $post['query_ambil_data'];
		$standart_lain_ambil_data = $post['standart_lain_ambil_data'];
		$satuan_kerja = $post['satuan_kerja'];
		$file_kamus_indikator = $post['file_kamus_indikator'];

		$this->db->trans_begin();

		$this->db->set('MIKTRS_NAMA',$nama);
		$this->db->set('MIKTRS_TGL_AWAL',"TO_DATE('".$tgl_awal."', 'YYYY')", FALSE);
		$this->db->set('MIKTRS_TGL_AKHIR',"TO_DATE('".$tgl_akhir."', 'YYYY')", FALSE);
		$this->db->set('MIKTRS_ISAKTIF',$status_aktif);
		$this->db->set('MIKTRS_WAKTU_PELAPORAN_DATA',$waktu_pelaporan);
		$this->db->set('MIKTRS_PERIODE_ANALISA',$periode_analisa);
		$this->db->set('MIKTRS_METODE_ANALISA',$metode_analisa);
		$this->db->set('MIKTRS_KATEGORI',$kategori);
		$this->db->set('MIKTRS_PARENT',$parent_mst_ikt);
		$this->db->set('MIKTRS_LASTUPDATE','SYSDATE',FALSE);
		$this->db->set('MIKTRS_USERUPDATE',$user);
		$this->db->set('MIKTRS_STATUS_AMBIL_DATA',$status_ambil_data);
		$this->db->set('MST_UNIT_MSU_KODE',$satuan_kerja);
		if($file_kamus_indikator){
			$this->db->set('MIKTRS_FILE_DO',$file_kamus_indikator);			
		}
		if($status_ambil_data == '1'){
			$this->db->set('MST_IKT_RS_MIKTRS_KODE_AMBIL','');
			$this->db->set('MIKTRS_KUERI_AMBIL_DATA',$query_ambil_data);
		}
		if($status_ambil_data == '2'){
			$this->db->set('MST_IKT_RS_MIKTRS_KODE_AMBIL',$standart_lain_ambil_data);
			$this->db->set('MIKTRS_KUERI_AMBIL_DATA','');
		}

		if(!$id_mst_ikt){
			$nextValSc = $this->ora_get_sequence('SC_MST_IKT_RS');
			$this->db->set('MIKTRS_KODE',$nextValSc);
			$this->db->insert('MST_IKT_RS');
		}
		else{
	    	$this->db->where('MIKTRS_KODE',$id_mst_ikt);
	    	$this->db->update('MST_IKT_RS');
		}
		if ($this->db->trans_status() === FALSE) {
		    $this->db->trans_rollback();
		    return FALSE;
		} else {
		    $this->db->trans_commit();
		    return TRUE;
		}
    }
    public function getSetMstIkt($id_mst_ikt)
    {
    	$sql = "SELECT 
				SIKTRS.SIKTRS_ID AS ID_SET
				,TO_CHAR(SIKTRS.SIKTRS_TAHUN, 'YYYY') AS TAHUN 
				,SIKTRS.SIKTRS_JENIS_TRIWULAN AS JENIS_TRIWULAN
				,MIKTRS.MIKTRS_WAKTU_PELAPORAN_DATA AS WAKTU_PELAPORAN
				,MIKTRS.MIKTRS_PERIODE_ANALISA AS PERIODE_ANALISA_KODE
				,SIKTRS.SIKTRS_STANDAR_IKT AS NILAI_STANDART
				,SIKTRS.SIKTRS_STANDAR_IKT_RS AS NILAI_TARGET
				FROM MST_IKT_RS MIKTRS
				JOIN SET_IKT_RS SIKTRS ON MIKTRS.MIKTRS_KODE = SIKTRS.MST_IKT_RS_MIKTRS_KODE
				WHERE MIKTRS.MIKTRS_KODE = '".$id_mst_ikt."'
				ORDER BY SIKTRS.SIKTRS_TAHUN DESC, SIKTRS.SIKTRS_JENIS_TRIWULAN";
    	$query = $this->db->query($sql);
    	$result = $query->result_array();
    	return $result;
    }
    public function getMstIktById($id_mst_ikt)
    {
    		$sql = "SELECT 
				MIKTRS.MIKTRS_KODE AS KODE
				,MIKTRS.MIKTRS_NAMA AS NAMA
				,MIKTRS.MIKTRS_ISAKTIF AS STATUS
				,TO_CHAR(MIKTRS.MIKTRS_LASTUPDATE, 'DD-MM-YYYY') AS LASTUPDATE
				,TO_CHAR(MIKTRS.MIKTRS_TGL_AWAL, 'DD-MM-YYYY') AS TGL_AWAL
				,TO_CHAR(MIKTRS.MIKTRS_TGL_AKHIR, 'DD-MM-YYYY') AS TGL_AKHIR
				,TO_CHAR(MIKTRS.MIKTRS_TGL_AWAL, 'YYYYMMDD') AS TGL_AWAL_ORDER
				,TO_CHAR(MIKTRS.MIKTRS_TGL_AKHIR, 'YYYYMMDD') AS TGL_AKHIR_ORDER
				,TO_CHAR(MIKTRS.MIKTRS_TGL_AWAL, 'YYYY') AS TAHUN_TGL_AWAL
				,TO_CHAR(MIKTRS.MIKTRS_TGL_AKHIR, 'YYYY') AS TAHUN_TGL_AKHIR
				,MIKTRS.MIKTRS_WAKTU_PELAPORAN_DATA AS WAKTU_PELAPORAN_KODE
									,CASE 
									WHEN MIKTRS.MIKTRS_WAKTU_PELAPORAN_DATA = '1' THEN 'TAHUNAN'
									WHEN MIKTRS.MIKTRS_WAKTU_PELAPORAN_DATA = '2' THEN 'SEMESTERAN'
									WHEN MIKTRS.MIKTRS_WAKTU_PELAPORAN_DATA = '3' THEN 'TRIWULAN'
									WHEN MIKTRS.MIKTRS_WAKTU_PELAPORAN_DATA = '4' THEN 'BULANAN'
									END AS WAKTU_PELAPORAN_TEXT
				,MIKTRS.MIKTRS_PERIODE_ANALISA AS PERIODE_ANALISA_KODE
									,CASE 
									WHEN MIKTRS.MIKTRS_PERIODE_ANALISA = '1' THEN 'TAHUNAN'
									WHEN MIKTRS.MIKTRS_PERIODE_ANALISA = '2' THEN 'SEMESTERAN'
									WHEN MIKTRS.MIKTRS_PERIODE_ANALISA = '3' THEN 'TRIWULAN'
									WHEN MIKTRS.MIKTRS_PERIODE_ANALISA = '4' THEN 'BULANAN'
									END AS PERIODE_ANALISA_TEXT
				,MIKTRS.MIKTRS_METODE_ANALISA AS METODE_ANALISA_KODE
									,CASE 
									WHEN MIKTRS.MIKTRS_METODE_ANALISA = '1' THEN 'Akumulatif'
									WHEN MIKTRS.MIKTRS_METODE_ANALISA = '2' THEN 'Rerata'
									WHEN MIKTRS.MIKTRS_METODE_ANALISA = '3' THEN 'Input Terbesar'
									WHEN MIKTRS.MIKTRS_METODE_ANALISA = '4' THEN 'Input Terakhir'
									END AS METODE_ANALISA_TEXT
				,MIKTRS.MIKTRS_STATUS_AMBIL_DATA AS STATUS_AMBIL_DATA
				,CASE
				WHEN MIKTRS.MIKTRS_STATUS_AMBIL_DATA = '1' THEN 'Query Data'
				WHEN MIKTRS.MIKTRS_STATUS_AMBIL_DATA = '2' THEN 'Ambil Standart Lain'
				WHEN MIKTRS.MIKTRS_STATUS_AMBIL_DATA = '3' THEN 'Manual'
				ELSE 'Manual'
				END AS STATUS_AMBIL_DATA_TEXT
				,MIKTRS.MST_IKT_RS_MIKTRS_KODE_AMBIL AS IKT_LAIN_ACUAN
				,MIKTRS_ACUAN.MIKTRS_NAMA AS IKT_LAIN_ACUAN_TEXT
				,MIKTRS.MIKTRS_KUERI_AMBIL_DATA AS QUERY_AMBIL_DATA
				FROM MST_IKT_RS MIKTRS
				LEFT JOIN MST_IKT_RS MIKTRS_ACUAN ON MIKTRS.MST_IKT_RS_MIKTRS_KODE_AMBIL = MIKTRS_ACUAN.MIKTRS_KODE
				WHERE MIKTRS.MIKTRS_KODE = '".$id_mst_ikt."'";
    		$query = $this->db->query($sql);
    		$result = $query->row_array();
    		return $result;
    }
    public function isExistSetMst($post)
    {
		$id_mst_ikt = ($post['id_mst_ikt'])?$post['id_mst_ikt']:'';
		$id_set_mst = ($post['id_set_mst'])?$post['id_set_mst']:'';
		$tahun_setting = ($post['tahun_setting'])?$post['tahun_setting']:'';
		$jenis_triwulan = ($post['jenis_triwulan'])?$post['jenis_triwulan']:'';

		$extra_where = '';
		if($id_set_mst){
			$extra_where = " AND SIKTRS_ID != '".$id_set_mst."'";
		}

    	$sql = "SELECT * 
				FROM SET_IKT_RS
				WHERE TO_CHAR(SIKTRS_TAHUN, 'YYYY') = '".$tahun_setting."'
				AND SIKTRS_JENIS_TRIWULAN = '".$jenis_triwulan."'
				AND MST_IKT_RS_MIKTRS_KODE = '".$id_mst_ikt."'
				$extra_where";
    	$query = $this->db->query($sql);
    	$result = $query->row_array();
    	return $result;
    }
    public function simpanSetMstIktRs($post)
    {
    	$id_mst_ikt = $post['id_mst_ikt'];
		$id_set_mst = $post['id_set_mst'];
		$tahun_setting = $post['tahun_setting'];
		$jenis_triwulan = $post['jenis_triwulan'];
		$standart = $post['standart'];
		$target = $post['target'];
		$user = $post['user'];

		$this->db->trans_begin();

		$this->db->set('MST_IKT_RS_MIKTRS_KODE', $id_mst_ikt);
		$this->db->set('SIKTRS_TAHUN', "TO_DATE('".$tahun_setting."', 'YYYY')", FALSE);
		$this->db->set('SIKTRS_JENIS_TRIWULAN', $jenis_triwulan);
		$this->db->set('SIKTRS_STANDAR_IKT', $standart);
		$this->db->set('SIKTRS_STANDAR_IKT_RS', $target);
		
		$this->db->set('SIKTRS_LASTUPDATE', 'SYSDATE', FALSE);
		$this->db->set('SIKTRS_USERUPDATE', $user);
		
		if(!$id_set_mst){
			$nextValSc = $this->ora_get_sequence('SC_SET_IKT_RS');
			$this->db->set('SIKTRS_ID', $nextValSc);
			$this->db->set('SIKTRS_INSERTDATE', 'SYSDATE', FALSE);
			$this->db->set('SIKTRS_USERINSERT', $user);
			$this->db->insert('SET_IKT_RS');
		}
		else{	
			$this->db->where('SIKTRS_ID', $id_set_mst);
			$this->db->update('SET_IKT_RS');
		}
		
		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			return FALSE;
		} else {
			$this->db->trans_commit();
			return TRUE;
		}
    }
    public function getDropdownParentMstIkt($kategori, $id_mst_ikt)
    {
    	$addWhere = '';
    	if($id_mst_ikt){
    		$addWhere = " AND MIKTRS_KODE != '".$id_mst_ikt."'";
    	}
    	$sql = "SELECT MIKTRS.MIKTRS_KODE \"id\"
					,MIKTRS.MIKTRS_NAMA \"text\"
				FROM MST_IKT_RS MIKTRS
				WHERE MIKTRS.MIKTRS_ISAKTIF = '1'
					AND MIKTRS.MIKTRS_PARENT IS NULL
					AND MIKTRS.MIKTRS_KATEGORI = '".$kategori."'
					".$addWhere;
    	$query = $this->db->query($sql);
    	$result = $query->result_array();
    	return $result;
    }
    public function hapusSetMstIkt($id_set_ikt_rs)
    {
    	$this->db->trans_begin();
		
		$this->db->where('SIKTRS_ID', $id_set_ikt_rs);
		$this->db->delete('SET_IKT_RS');

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			return FALSE;
		} else {
			$this->db->trans_commit();
			return TRUE;
		}
    }
    public function hapusSetMstIktByIdMstIkt($id_mst_ikt)
    {
    	$this->db->trans_begin();
		
		$this->db->where('MST_IKT_RS_MIKTRS_KODE', $id_mst_ikt);
		$this->db->delete('SET_IKT_RS');

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			return FALSE;
		} else {
			$this->db->trans_commit();
			return TRUE;
		}
    }
    public function getPeriodeAnalisaId($id_mst_ikt_rs)
    {
    	$this->db->select('MIKTRS_PERIODE_ANALISA');
    	$query = $this->db->get_where('MST_IKT_RS', array('MIKTRS_KODE'=>$id_mst_ikt_rs));
    	$result = $query->row_array();
    	if($result){
    		$return = $result['MIKTRS_PERIODE_ANALISA'];
    	}
    	else{
    		$return = '';
    	}
    	return $return;
    }
	public function s2MstIktRs($q)
	{
		$this->db->select("MIKTRS_KODE AS \"id\"");
		$this->db->select("MIKTRS_NAMA AS \"text\"");
		$this->db->where("MIKTRS_ISAKTIF", '1');
		$this->db->where("MIKTRS_PARENT IS NOT NULL", NULL, FALSE);
		$this->db->like('UPPER("MIKTRS_NAMA")', strtoupper($q), 'both');
		$this->db->order_by("MIKTRS_NAMA", "asc");
		$query = $this->db->get('MST_IKT_RS');
		return $query->result_array();
	}

	public function getFileKamusIndikator($id)
	{
		$this->db->select("MIKTRS_FILE_DO");
		$this->db->where("MIKTRS_KODE", $id);
		$query = $this->db->get('MST_IKT_RS');
		$file_db = $query->row_array();
		if($file_db){
			$return = $file_db['MIKTRS_FILE_DO'];
		}
		else{
			$return = FALSE;
		}
		return $return;
	}
}