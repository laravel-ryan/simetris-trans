<?php
if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class mst_farmasi_model extends MY_Model {
	
	public function __construct() {
		parent::__construct();
		$this->db->_protect_identifiers = true;
	}
	
	function insert($data) {
		echo "<pre>"; print_r($data); echo "</pre>";die;
		
		
		$qry = $this->db->insert('MST_BARANG_MEDIS', $data);
		return "1";
	}
	
	function update($data, $id) {
		$this->db->where('MSTDTRF_ID', $id);
		$qry = $this->db->update('MST_BARANG_MEDIS', $data); 
		return "1";
	}
	
	function delete($id) {
		$this->db->delete('MST_BARANG_MEDIS', array('MSTDTRF_ID' => $id)); 
		return "1";
	}
	
	function checkingkodebarang($kombinasi_kode){
		if ($kombinasi_kode) {    
			$q = $this->db->query("SELECT MAX (MBM.MBMDS_KODE) as next_code FROM MST_BARANG_MEDIS MBM WHERE MBM.MBMDS_KODE LIKE '$kombinasi_kode%' ORDER BY MBM.MBMDS_ID DESC");
			$nextcode = $q->result_array();
			if(empty($nextcode[0]['NEXT_CODE'])){
				$nextcode[3]=0;
			}else{
				$nextcode = explode("-", $nextcode[0]['NEXT_CODE']);
			}
			
			if($nextcode[0]){
				$realnextcode = 100001 + $nextcode[3];
				$realnextcode = substr($realnextcode, -5);
			}else{
				$realnextcode = 0;
			}
			
			return $realnextcode;
		}else{
			return "error";
		}
	}
	
	function checkingnextid(){
		$q = "SELECT SC_MST_BARANG_MEDIS.NEXTVAL FROM DUAL";
		$result = $this->db->query($q)->result_array();
		return $result[0]['NEXTVAL'];
	}
	
	function insert_master_form($params){
		die;
		$query = $this->ora_call_procedure('SP_SIMPAN_MST_BARANG_FARMASI', $params);
		if ($query) {
			return TRUE;
		}else{
			return FALSE;
		}
	}
	
	function generateKodeBarang($SUFIX_KODE){
		/*fungsi mendapatkan kode barang sebelum disimpan.*/
		$SQL = "SELECT LPAD ((NVL(MAX(TO_NUMBER(SUBSTR(MST_BARANG_MEDIS.MBMDS_KODE, LENGTH(MST_BARANG_MEDIS.MBMDS_KODE) - 4))), 0) + 1),5,0) AS MAX_NUM FROM MST_BARANG_MEDIS WHERE SUBSTR(MST_BARANG_MEDIS.MBMDS_KODE, 0, LENGTH(MST_BARANG_MEDIS.MBMDS_KODE) - 5) ='".$SUFIX_KODE."'";
		$data = $this->db->query($SQL)->row();
		return $SUFIX_KODE.$data->MAX_NUM;

	}

	function hapusMasterBarang($KODE){
		$query = $this->db->query("UPDATE MST_BARANG_MEDIS SET MBMDS_ISAKTIF='0' WHERE MBMDS_KODE='$KODE'"); 
		return $query;
	}
	function simpanMasterBarang($params){
		$outputXML = $this->arrayToXML($params);
		$query = $this->ora_call_procedure_xml('PACK_MASTER_BARANG.SIMPAN_MASTER_BARANG', $outputXML,  array('id_transaksi', 'no_transaksi')); 
		return $query;
	}
	
	function simpanSupplier($params){
		$outputXML = $this->arrayToXML($params);
		$query = $this->ora_call_procedure_xml('PACK_MASTER_BARANG.SIMPAN_SUPPLIER', $outputXML,  array('status')); 
		return $query;
	}
	
	function simpanJenisTerapiAntibiotik($params){
		$outputXML = $this->arrayToXML($params);
		$query = $this->ora_call_procedure_xml('PACK_MASTER_BARANG.SIMPAN_TERAPI_ANTIBIOTIK', $outputXML,  array('status')); 
		return $query;
	}
	
	function simpanStokBarang($params){
		$outputXML = $this->arrayToXML($params);
		$query = $this->ora_call_procedure_xml('PACK_MASTER_BARANG.SIMPAN_STOK_BARANG', $outputXML,  array('status')); 
		return $query;
	}
	
	function simpanFormularium($params){
		$outputXML = $this->arrayToXML($params);
		$query = $this->ora_call_procedure_xml('PACK_MASTER_BARANG.SIMPAN_FORMULARIUM', $outputXML,  array('status')); 
		return $query;
	}
	
	function simpanFornas($params){
		$outputXML = $this->arrayToXML($params);
		$query = $this->ora_call_procedure_xml('PACK_MASTER_BARANG.SIMPAN_FORNAS', $outputXML,  array('status')); 
		return $query;
	}
	
	function simpanEkatalog($params){
		$outputXML = $this->arrayToXML($params);
		$query = $this->ora_call_procedure_xml('PACK_MASTER_BARANG.SIMPAN_EKATALOG', $outputXML,  array('status')); 
		return $query;
	}
	
	function simpanNonRegister($params){
		$outputXML = $this->arrayToXML($params);
		$query = $this->ora_call_procedure_xml('PACK_MASTER_BARANG.SIMPAN_NONREGISTER', $outputXML,  array('status')); 
		return $query;
	}

	function insertHargaBarang($params) {
		$res = false;
		if (!empty($params) && is_array($params)) {
			$this->load->model('master/mst_margin_barang_model');
			foreach ($params as $kode_barang => $detil) {
				$harga_dasar = $detil['harga'];
				// $data['MST_BARANG_MEDIS'] = array(
				// 	'KODE_BARANG' => $kode_barang,
				// );
				$this->db->select('MST_TARIF_BARANG_MEDIS.*', FALSE);
				$this->db->select("TO_CHAR(MTRFBM_TGL_AWAL,'YYYY/MM/DD') AS TGL_AWAL", FALSE);
				$this->db->select("TO_CHAR(MTRFBM_TGL_AKHIR,'YYYY/MM/DD') AS TGL_AKHIR", FALSE);
				$this->db->from('MST_TARIF_BARANG_MEDIS');
				$this->db->where('MST_BARANG_MEDIS_MBMDS_KODE', $kode_barang, true);
				$this->db->order_by('MTRFBM_TGL_AWAL', 'desc');
				$this->db->order_by('MTRFBM_TGL_AKHIR', 'desc');
				$current_harga = $this->db->get()->row(0);
				if ($current_harga) {
					$new_tgl_awal = date('d/m/Y', strtotime($current_harga->TGL_AWAL));
					$current_harga->MTRFBM_TGL_AWAL = $new_tgl_awal;
					$new_tgl_akhir = date('d/m/Y');
					$current_harga->MTRFBM_TGL_AKHIR = $new_tgl_akhir;
					// ubah tanggal akhir harga lama
					$data['MST_TARIF_BARANG_MEDIS'][] = array(
						'MTRFBM_KODE' => $current_harga->MTRFBM_KODE,
						'REF_PENYEDIA_BARANG_RPBRG_KODE' => $current_harga->REF_PENYEDIA_BARANG_RPBRG_KODE,
						'MST_BARANG_MEDIS_MBMDS_KODE' => $current_harga->MST_BARANG_MEDIS_MBMDS_KODE,
						'MTRFBM_HPP' => number_format($current_harga->MTRFBM_HPP,2,',',''),
						'MTRFBM_PERSEN_PPN' => number_format($current_harga->MTRFBM_PERSEN_PPN,2,',',''),
						'MTRFBM_NOMINAL_PPN' => number_format($current_harga->MTRFBM_NOMINAL_PPN,2,',',''),
						'MTRFBM_DISKON' => number_format($current_harga->MTRFBM_DISKON,2,',',''),
						'MTRFBM_MARGIN' => number_format($current_harga->MTRFBM_MARGIN,2,',',''),
						'MTRFBM_HARGA_JUAL' => number_format($current_harga->MTRFBM_HARGA_JUAL,2,',',''),
						'MTRFBM_HARGA_ASET' => number_format($current_harga->MTRFBM_HARGA_ASET,2,',',''),
						'MTRFBM_NO_TRANS_AKHIR' => $current_harga->MTRFBM_NO_TRANS_AKHIR,
						'MTRFBM_TGL_AWAL' => $current_harga->MTRFBM_TGL_AWAL,
						'MTRFBM_TGL_AKHIR' => $current_harga->MTRFBM_TGL_AKHIR,
						'MTRFBM_ISAKTIF' => '0',
						'MTRFBM_LASTUPDATE' => 'SYSDATE',
						'MTRFBM_USERUPDATE' => $this->session->userdata('userid'),
						'MTRFBM_NETTO' => number_format($current_harga->MTRFBM_NETTO,2,',',''),
						'MTRFBM_HDASAR' => number_format($current_harga->MTRFBM_HDASAR,2,',',''),
					);
				}
				$persen_ppn = 0;
				$nominal_ppn = 0;
				$persen_margin = 0;
				$nominal_margin = 0;
				$harga_netto = 0;
				// HARGA_JUAL = (HARGA_DASAR * (1+(MARGIN/100))) * (1+(PERSEN_PPN/100))
				$margin = $this->mst_margin_barang_model->check_margin_barang(number_format($harga_dasar,2,',',''),$detil['REF_JNS_BM_RJBRGM_KODE']);
				if($margin[0]){
					$persen_margin = $margin[0]['SMARB_PERSEN_MARGIN'];
					$nominal_margin = $harga_dasar * ($persen_margin/100);
				}
				$harga_pokok = $harga_dasar + $nominal_margin;
				if (FARMASI_PPN_JUAL_BRG_MEDIS == TRUE) {
					$persen_ppn = $this->get_ppn_barang();
					$nominal_ppn = ($persen_ppn/100) * $harga_pokok;
				}
				$harga_netto = $harga_dasar;
				$harga_jual = $harga_pokok + $nominal_ppn;
				// insert harga baru
				$data['MST_TARIF_BARANG_MEDIS'][] = array(
					'MTRFBM_KODE' => 0,
					'REF_PENYEDIA_BARANG_RPBRG_KODE' => 'H',
					'MST_BARANG_MEDIS_MBMDS_KODE' => $kode_barang,
					'MTRFBM_HPP' => number_format($harga_pokok,2,',',''),
					'MTRFBM_PERSEN_PPN' => number_format($persen_ppn,2,',',''),
					'MTRFBM_NOMINAL_PPN' =>number_format($nominal_ppn,2,',',''),
					'MTRFBM_DISKON' => 0,
					'MTRFBM_MARGIN' => number_format($nominal_margin,2,',',''),
					'MTRFBM_HARGA_JUAL' => number_format($harga_jual,2,',',''),
					'MTRFBM_HARGA_ASET' => number_format($harga_netto,2,',',''),
					'MTRFBM_NO_TRANS_AKHIR' => $detil['no_transaksi'],
					'MTRFBM_TGL_AWAL' => date('d/m/Y', strtotime('+1 days')),
					'MTRFBM_TGL_AKHIR' => date('d/m/Y', strtotime('+5 years')),
					'MTRFBM_ISAKTIF' => '1',
					'MTRFBM_LASTUPDATE' => 'SYSDATE',
					'MTRFBM_USERUPDATE' => $this->session->userdata('userid'),
					'MTRFBM_NETTO' => number_format($harga_netto,2,',',''),
					'MTRFBM_HDASAR' => number_format($harga_dasar,2,',',''),
				);
			}
			$res = $this->simpanHargaBarang($data);
		}
		return $res;
	}
	
	function simpanHargaBarang($params){
		$outputXML = $this->arrayToXML($params);
		$query = $this->ora_call_procedure_xml('PACK_MASTER_BARANG.SIMPAN_HARGA_BARANG', $outputXML,  array('status')); 
		return $query;
	}
	function simpanHargaBarangHot($params){
		$outputXML = $this->arrayToXML($params);
		$query = $this->ora_call_procedure_xml('PACK_MASTER_BARANG.SIMPAN_HARGA_BARANG_HOT', $outputXML,  array('status')); 
		return $query;
	}
	
	function get_last_product(){
		$sql = "SELECT * FROM (SELECT * FROM MST_BARANG_MEDIS m ORDER BY m.MBMDS_ID DESC) where rownum=1";
		$return = $this->db->query($sql);
		return $return ;
	}
	
	function simpanMapGudangUser($data, $upd_userid){
		$this->db->trans_begin();
		$userid = $this->session->userdata('userid') ;
		// fix php7 by nanda
		$this->db->_protect_identifiers = true;
		
		try {
			
			$update = array();
			foreach ($data as $val) {
				if($val['mins_kode']) {
					if(trim($val['muigu']) == '' || !$val['muigu']) {
						$temp_nextval = $this->db->query('SELECT SC_MAP_UNIT_INS_GUDANG_USER.nextval FROM DUAL');
						$nextval = $temp_nextval->result_array();
						$val['muigu'] = $nextval[0]['NEXTVAL'];
					}
					$update[] = array(
						'MUINSGU_KODE' => $val['muigu'],
						'MST_USER_MU_ID' => $val['userid'] ? $val['userid'] : $upd_userid,
						'MST_UNIT_INS_MINS_KODE' => $val['mins_kode'],
						'MUINSGU_ISDEFAULT' => $val['is_default'] == 'true' ? 1 : 0,
						'MUINSGU_ISAKTIF' => $val['is_aktif'] == 'true' ? 1 : 0,
						'MUINSGU_USERUPDATE' => $userid,
						'MUINSGU_RJTFAR_KODE' => null
					);
				}
			}
			$this->db->delete('MAP_UNIT_INS_GUDANG_USER', array('MST_USER_MU_ID' => $upd_userid));
			
			$this->db->insert_batch('MAP_UNIT_INS_GUDANG_USER', $update);
			
			$this->db->set('MUINSGU_LASTUPDATE', 'SYSDATE', FALSE);
			$this->db->where("MST_USER_MU_ID", $upd_userid, FALSE);
			$this->db->update("MAP_UNIT_INS_GUDANG_USER");
			
			if ($this->db->trans_status() === TRUE) {
				$this->db->trans_commit();
				return 1;
			} else {
				$this->db->trans_rollback();
				return 0;
			}
		}
		catch(Exception $e) {
			$this->db->trans_rollback();
			return 0;
		}
	}
	
	public function cariMasterBarang($cariArray) {
		// model pencarian barang ini digunakan oleh: master barang dan transaksi retur bebas. Jadi kalau ganti ganti hati hati bro!
		// model ini memerlukan 2 parameter input, yaitu pencarian nama barang dan kode penyedianya.
		$addWhere = "";
		if(!empty($cariArray['q']) && $cariArray['q']) {
			$addWhere .= " LOWER(mbm.MBMDS_NAMA_DAGANG) LIKE '" . $cariArray['q'] . "%'";
			$addWhere .= " AND  mbm.REF_PENYD_BRNG_RPBRG_KODE= '" . $cariArray['penyedia'] . "'";
		}
		
		$sql = "
		SELECT 
		mbm.*,
		mbm.MBMDS_NAMA_DAGANG AS NAMA_BARANG,
		rsb.RSBRG_NAMA AS SATUAN_BARANG,
		rkbm.RKBRGM_NAMA AS KELOMPOK_BARANG,
		mbm.MBMDS_BARCODE AS BARCODE,
		rgo.RGOBT_NAMA AS GOLONGAN_OBAT,
		mbmp.MST_PABRIK_MPBRK_KODE AS KODE_PABRIK,
		MST_PABRIK.MPBRK_NAMA AS PABRIK
		FROM MST_BARANG_MEDIS mbm
		LEFT JOIN MST_BARANG_MEDIS_PABRIK mbmp ON mbmp.MST_BARANG_MEDIS_MBMDS_KODE = mbm.MBMDS_KODE
		LEFT JOIN MST_PABRIK ON MST_PABRIK.MPBRK_KODE = mbmp.MST_PABRIK_MPBRK_KODE
		LEFT JOIN REF_SATUAN_BARANG rsb ON rsb.RSBRG_KODE = mbm.REF_SATUAN_BARANG_RSBRG_KODE AND rsb.RSBRG_ISAKTIF = 1
		LEFT JOIN REF_KEL_BARANG_MEDIS rkbm ON rkbm.RKBRGM_KODE = mbm.REF_KEL_BRNG_MDS_RKBRGM_KODE AND rkbm.RKBRGM_ISAKTIF = 1
		LEFT JOIN REF_GOLONGAN_OBAT rgo ON rgo.RGOBT_KODE = mbm.REF_GOLONGAN_OBAT_RGOBT_KODE AND rgo.RGOBT_ISAKTIF = 1
		WHERE ".$addWhere." 
		ORDER BY mbm.MBMDS_NAMA_DAGANG ASC";
		
		$data = $this->db->query($sql);
		if ($data->num_rows() > 0) {
			return $data->result();
		} else {
			return NULL;
		}
	}
	
	public function cariMasterBarangById($id) {
		
		$sql = "
		SELECT 
		mbm.*,
		mbm.MBMDS_NAMA_DAGANG AS NAMA_BARANG,
		rsb.*,
		rsb.RSBRG_NAMA AS SATUAN_BARANG,
		rkbm.RKBRGM_NAMA AS KELOMPOK_BARANG,
		rkbm.*,
		mbm.MBMDS_BARCODE AS BARCODE,
		rgo.RGOBT_NAMA AS GOLONGAN_OBAT,
		rgo.*,
		mbmp.MST_PABRIK_MPBRK_KODE AS KODE_PABRIK,
		mbmp.*,
		MST_PABRIK.MPBRK_NAMA AS PABRIK,
		MST_PABRIK.*
		FROM MST_BARANG_MEDIS mbm
		INNER JOIN MST_BARANG_MEDIS_PABRIK mbmp ON mbmp.MST_BARANG_MEDIS_MBMDS_KODE = mbm.MBMDS_KODE
		INNER JOIN MST_PABRIK ON MST_PABRIK.MPBRK_KODE = mbmp.MST_PABRIK_MPBRK_KODE
		INNER JOIN REF_SATUAN_BARANG rsb ON rsb.RSBRG_KODE = mbm.REF_SATUAN_BARANG_RSBRG_KODE AND rsb.RSBRG_ISAKTIF = 1
		INNER JOIN REF_KEL_BARANG_MEDIS rkbm ON rkbm.RKBRGM_KODE = mbm.REF_KEL_BRNG_MDS_RKBRGM_KODE AND rkbm.RKBRGM_ISAKTIF = 1
		LEFT JOIN REF_GOLONGAN_OBAT rgo ON rgo.RGOBT_KODE = mbm.REF_GOLONGAN_OBAT_RGOBT_KODE AND rgo.RGOBT_ISAKTIF = 1
		LEFT JOIN MST_ATURAN_PAKAI_BRG_MEDIS ON MST_ATURAN_PAKAI_BRG_MEDIS.MAPBRGM_MBMDS_KODE = mbm.MBMDS_KODE
		LEFT JOIN MST_CARA_PAKAI_BARANG_MEDIS ON MST_CARA_PAKAI_BARANG_MEDIS.MST_BR_MDS_MBMDS_KODE = mbm.MBMDS_KODE
		WHERE mbm.MBMDS_ISAKTIF = 1 AND mbm.MBMDS_ID=$id
		ORDER BY mbm.MBMDS_NAMA_DAGANG ASC";
		
		$data = $this->db->query($sql);
		if ($data->num_rows() > 0) {
			return $data->result();
		} else {
			return NULL;
		}
	}

	public function cariMasterBarangByKode($kode) {
		
		$sql = "
		SELECT 
		mbm.*,
		mbm.MBMDS_NAMA_DAGANG AS NAMA_BARANG,
		rsb.*,
		rsb.RSBRG_NAMA AS SATUAN_BARANG,
		rkbm.RKBRGM_NAMA AS KELOMPOK_BARANG,
		rkbm.*,
		mbm.MBMDS_BARCODE AS BARCODE,
		rgo.RGOBT_NAMA AS GOLONGAN_OBAT,
		rgo.*,
		mbmp.MST_PABRIK_MPBRK_KODE AS KODE_PABRIK,
		mbmp.*,
		MST_PABRIK.MPBRK_NAMA AS PABRIK,
		MST_PABRIK.*,
		MST_ATURAN_PAKAI_BRG_MEDIS.*,
		MST_CARA_PAKAI_BARANG_MEDIS.*
		FROM MST_BARANG_MEDIS mbm
		LEFT JOIN MST_BARANG_MEDIS_PABRIK mbmp ON mbmp.MST_BARANG_MEDIS_MBMDS_KODE = mbm.MBMDS_KODE
		LEFT JOIN MST_PABRIK ON MST_PABRIK.MPBRK_KODE = mbmp.MST_PABRIK_MPBRK_KODE
		LEFT JOIN REF_SATUAN_BARANG rsb ON rsb.RSBRG_KODE = mbm.REF_SATUAN_BARANG_RSBRG_KODE AND rsb.RSBRG_ISAKTIF = 1
		LEFT JOIN REF_KEL_BARANG_MEDIS rkbm ON rkbm.RKBRGM_KODE = mbm.REF_KEL_BRNG_MDS_RKBRGM_KODE AND rkbm.RKBRGM_ISAKTIF = 1
		LEFT JOIN REF_GOLONGAN_OBAT rgo ON rgo.RGOBT_KODE = mbm.REF_GOLONGAN_OBAT_RGOBT_KODE AND rgo.RGOBT_ISAKTIF = 1
		LEFT JOIN MST_ATURAN_PAKAI_BRG_MEDIS ON MST_ATURAN_PAKAI_BRG_MEDIS.MAPBRGM_MBMDS_KODE = mbm.MBMDS_KODE
		LEFT JOIN MST_CARA_PAKAI_BARANG_MEDIS ON MST_CARA_PAKAI_BARANG_MEDIS.MST_BR_MDS_MBMDS_KODE = mbm.MBMDS_KODE
		WHERE  mbm.MBMDS_KODE='$kode'
		ORDER BY mbm.MBMDS_NAMA_DAGANG ASC";
		
		$data = $this->db->query($sql);
		if ($data->num_rows() > 0) {
			return $data->result();
		} else {
			return NULL;
		}
	}

	function get_supplier_masterbykode($kode){
		$sql = "
		SELECT 
		MST_SUPPLIER.MSUPP_NAMA || ' | ' || MST_SUPPLIER.MSUPP_KODE AS SUPPLIER,
		MST_BARANG_PBF.MBPBF_IS_AKTIF AS STATUS,
		MST_BARANG_PBF.MBPBF_NOURUT_PBF AS NO_URUT_SUPPLIER,
		MST_SUPPLIER.*,
		MST_BARANG_MEDIS.*,
		MST_BARANG_PBF.*
		FROM MST_BARANG_PBF
		INNER JOIN MST_BARANG_MEDIS ON MST_BARANG_MEDIS.MBMDS_KODE = MST_BARANG_PBF.MST_BRNG_MDIS_MBMDS_KODE
		INNER JOIN MST_SUPPLIER ON MST_SUPPLIER.MSUPP_KODE = MST_BARANG_PBF.MST_PBF_MPBF_KODE
		WHERE MST_BARANG_MEDIS.MBMDS_KODE='$kode'
		";
		
		$data = $this->db->query($sql);
		
		if ($data->num_rows() > 0) {
			return json_encode($data->result_array());
		} else {
			return NULL;
		}
	}

	function get_stok_gudang_seting_by_kode($kode){
		$sql="SELECT 
		SET_GUDANG_BARANG_MEDIS.SGBRGM_NAMA || ' | ' || SET_GUDANG_BARANG_MEDIS.MST_UNIT_INSTALASI_MINS_KODE  GUDANG,
		MST_STOK_BRG_MEDIS.MSTOKGM_MINSTOK MIN_STOK,
		MST_STOK_BRG_MEDIS.MSTOKGM_MAXSTOK MAX_STOK,
		MST_STOK_BRG_MEDIS.*,
		SET_GUDANG_BARANG_MEDIS.* 
		FROM MST_STOK_BRG_MEDIS 
		INNER JOIN SET_GUDANG_BARANG_MEDIS ON MST_STOK_BRG_MEDIS.MST_UNIT_INST_MINS_KODE = SET_GUDANG_BARANG_MEDIS.MST_UNIT_INSTALASI_MINS_KODE
		WHERE MST_BR_MEDIS_MBMDS_KODE ='$kode'";
		$data = $this->db->query($sql);
		if ($data->num_rows() > 0) {
			return json_encode($data->result_array());
		} else {
			return NULL;
		}	
	}

	function get_formularium_seting_by_kode($kode){
		$sql="SELECT 
		TO_CHAR(MST_FORMULARIUM.MFORM_TGL_AWAL, 'DD/MM/YYYY') AS DATA_AWAL_FORMULARIUM,
		TO_CHAR(MST_FORMULARIUM.MFORM_TGL_AKHIR, 'DD/MM/YYYY') AS DATA_AKHIR_FORMULARIUM,
		MST_FORMULARIUM.MFORM_ISAKTIF STATUSFORMULARIUM,
		MST_FORMULARIUM .* 
		FROM MST_FORMULARIUM WHERE MST_BARANG_MEDIS_MBMDS_KODE='$kode'";
		$data = $this->db->query($sql);
		if ($data->num_rows() > 0) {
			return json_encode($data->result_array());
		} else {
			return NULL;
		}
	}

	function get_fornas_seting_by_kode($kode){
		$sql="SELECT 
		TO_CHAR(MST_FORNAS_BRG_MEDIS.MFORBM_TGL_AWAL, 'DD/MM/YYYY') AS DATA_AWAL_FORNAS,
		TO_CHAR(MST_FORNAS_BRG_MEDIS.MFORBM_TGL_AKHIR, 'DD/MM/YYYY') AS DATA_AKHIR_FORNAS,
		NVL(MST_FORNAS_BRG_MEDIS.MFORBM_ISAKTIF,0) STATUSFORNAS,
		MST_FORNAS_BRG_MEDIS .*,
		CASE WHEN MST_FORNAS_KEMENKES.MFKEMKES_KODE>0 THEN
		MST_FORNAS_KEMENKES.MFKEMKES_KODE || ' ~ ' || MST_FORNAS_KEMENKES.MFKEMKES_NAMA || ' ' || MST_FORNAS_KEMENKES.MFKEMKES_SEDIAAN ||' '|| TO_CHAR(NVL(MST_FORNAS_KEMENKES.MFKEMKES_KEKUATAN, 0), 'fm999999999990.00') ||' '|| MST_FORNAS_KEMENKES.MFKEMKES_SATUAN 
		ELSE ''
		END AS NAMA_FORNAS_KEMKES
		FROM MST_FORNAS_BRG_MEDIS 
		LEFT JOIN MST_FORNAS_KEMENKES ON MST_FORNAS_KEMENKES.MFKEMKES_KODE = MST_FORNAS_BRG_MEDIS.MST_FORNAS_KEM_MFKEMKES_KODE
		WHERE MST_BARANG_MEDIS_MBMDS_KODE='$kode' ORDER BY MST_FORNAS_BRG_MEDIS.MFORBM_KODE ";
		$data = $this->db->query($sql);
		if ($data->num_rows() > 0) {
			return json_encode($data->result_array());
		} else {
			return NULL;
		}
	}
	function get_ekatalog_seting_by_kode($kode){
		$sql="
		SELECT 
		MST_EKATALOG_BRG_MEDIS .* ,
		TO_CHAR(MST_EKATALOG_BRG_MEDIS.MEKABM_TGL_AWAL, 'DD/MM/YYYY') AS MEKABM_TGL_AWAL,
		TO_CHAR(MST_EKATALOG_BRG_MEDIS.MEKABM_TGL_AKHIR, 'DD/MM/YYYY') AS MEKABM_TGL_AKHIR,
		NVL(MST_EKATALOG_BRG_MEDIS.MEKABM_ISAKTIF,0) MEKABM_ISAKTIF
		FROM MST_EKATALOG_BRG_MEDIS
		WHERE MST_BARANG_MEDIS_MBMDS_KODE='$kode'
		ORDER BY MST_EKATALOG_BRG_MEDIS.MEKABM_KODE";
		$data = $this->db->query($sql);
		if ($data->num_rows() > 0) {
			return json_encode($data->result_array());
		} else {
			return NULL;
		}
	}
	function get_nonregister_seting_by_kode($kode){
		$sql="
		SELECT 
		MST_NON_REGISTER_BRG_MEDIS .* ,
		TO_CHAR(MST_NON_REGISTER_BRG_MEDIS.MNRBM_TGL_AWAL, 'DD/MM/YYYY') AS MNRBM_TGL_AWAL,
		TO_CHAR(MST_NON_REGISTER_BRG_MEDIS.MNRBM_TGL_AKHIR, 'DD/MM/YYYY') AS MNRBM_TGL_AKHIR,
		NVL(MST_NON_REGISTER_BRG_MEDIS.MNRBM_ISAKTIF,0) AS MNRBM_ISAKTIF
		FROM MST_NON_REGISTER_BRG_MEDIS
		WHERE MST_BARANG_MEDIS_MBMDS_KODE='$kode'
		ORDER BY MST_NON_REGISTER_BRG_MEDIS.MNRBM_KODE";
		$data = $this->db->query($sql);
		if ($data->num_rows() > 0) {
			return json_encode($data->result_array());
		} else {
			return NULL;
		}
	}

	function get_harga_barang($kode_barang=''){
		$this->db->select("MST_USER.MU_NAMALENGKAP AS PETUGAS", FALSE);
		$this->db->select("MST_TARIF_BARANG_MEDIS.*", FALSE);
		$this->db->select("TO_CHAR(MST_TARIF_BARANG_MEDIS.MTRFBM_TGL_AWAL, 'DD/MM/YYYY') AS MTRFBM_TGL_AWAL", FALSE);
		$this->db->select("TO_CHAR(MST_TARIF_BARANG_MEDIS.MTRFBM_TGL_AKHIR, 'DD/MM/YYYY') AS MTRFBM_TGL_AKHIR", FALSE);
		$this->db->select("NVL(MST_TARIF_BARANG_MEDIS.MTRFBM_HPP, 0) AS MTRFBM_HPP", FALSE);
		$this->db->select("NVL(MST_TARIF_BARANG_MEDIS.MTRFBM_PERSEN_PPN, 0) AS MTRFBM_PERSEN_PPN", FALSE);
		$this->db->select("NVL(MST_TARIF_BARANG_MEDIS.MTRFBM_NOMINAL_PPN, 0) AS MTRFBM_NOMINAL_PPN", FALSE);
		$this->db->select("NVL(MST_TARIF_BARANG_MEDIS.MTRFBM_DISKON, 0) AS MTRFBM_DISKON", FALSE);
		$this->db->select("NVL(MST_TARIF_BARANG_MEDIS.MTRFBM_MARGIN, 0) AS MTRFBM_MARGIN", FALSE);
		$this->db->select("ROUND(
			CASE 
			WHEN NVL(MTRFBM_NETTO, 0) > 0
			THEN MST_TARIF_BARANG_MEDIS.MTRFBM_MARGIN * 100 / MST_TARIF_BARANG_MEDIS.MTRFBM_NETTO
			WHEN NVL(MTRFBM_HDASAR, 0) > 0
			THEN MST_TARIF_BARANG_MEDIS.MTRFBM_MARGIN * 100 / MST_TARIF_BARANG_MEDIS.MTRFBM_HDASAR
			WHEN NVL(MTRFBM_HPP, 0) > 0
			THEN MST_TARIF_BARANG_MEDIS.MTRFBM_MARGIN * 100 / MST_TARIF_BARANG_MEDIS.MTRFBM_HPP
			ELSE 0
			END
		) AS PERSEN_MARGIN", FALSE);
		$this->db->select("NVL(MST_TARIF_BARANG_MEDIS.MTRFBM_MARGIN, 0) AS besaran_margin", FALSE);
		$this->db->select("NVL(MST_TARIF_BARANG_MEDIS.MTRFBM_HARGA_JUAL, 0) AS MTRFBM_HARGA_JUAL", FALSE);
		$this->db->select("NVL(MST_TARIF_BARANG_MEDIS.MTRFBM_HARGA_ASET, 0) AS MTRFBM_HARGA_ASET", FALSE);
		$this->db->select("NVL(MST_TARIF_BARANG_MEDIS.MTRFBM_NETTO, 0) AS MTRFBM_NETTO", FALSE);
		$this->db->select("NVL(MST_TARIF_BARANG_MEDIS.MTRFBM_HDASAR, 0) AS MTRFBM_HDASAR", FALSE);
		$this->db->select("REF_PENYEDIA_BARANG.RPBRG_NAMA AS REF_PENYEDIA_BARANG", FALSE);

		$this->db->from('MST_TARIF_BARANG_MEDIS');

		$this->db->join('REF_PENYEDIA_BARANG', 'REF_PENYEDIA_BARANG.RPBRG_KODE = MST_TARIF_BARANG_MEDIS.REF_PENYEDIA_BARANG_RPBRG_KODE', 'left');
		$this->db->join('MST_USER', 'MST_TARIF_BARANG_MEDIS.MTRFBM_USERUPDATE = MST_USER.MU_USERID', 'left');

		if (!empty($kode_barang)) {
			$kode_barang = explode('-',$kode_barang);
			$kode_barang = implode("','", $kode_barang);
			$this->db->where("MST_TARIF_BARANG_MEDIS.MST_BARANG_MEDIS_MBMDS_KODE IN ('$kode_barang')", null, FALSE);
		}

		$this->db->order_by('MST_TARIF_BARANG_MEDIS.MST_BARANG_MEDIS_MBMDS_KODE', 'asc');
		$this->db->order_by('MST_TARIF_BARANG_MEDIS.MTRFBM_TGL_AWAL', 'desc');
		$this->db->order_by('TO_NUMBER(MST_TARIF_BARANG_MEDIS.MTRFBM_KODE)', 'desc');
		$data = $this->db->get();

		if ($data->num_rows() > 0) {
			return $data->result();
		} else {
			return NULL;
		}
	}

	function get_harga_barang_by_kode($kode){
		$sql="
		SELECT 
		MST_USER.MU_NAMALENGKAP AS PETUGAS
		,MST_TARIF_BARANG_MEDIS.*
		,TO_CHAR(MST_TARIF_BARANG_MEDIS.MTRFBM_TGL_AWAL, 'DD/MM/YYYY') AS MTRFBM_TGL_AWAL
		,TO_CHAR(MST_TARIF_BARANG_MEDIS.MTRFBM_TGL_AKHIR, 'DD/MM/YYYY') AS MTRFBM_TGL_AKHIR
		,TO_CHAR(NVL(MST_TARIF_BARANG_MEDIS.MTRFBM_HPP, 0), 'fm999999999990.00') AS MTRFBM_HPP
		,TO_CHAR(NVL(MST_TARIF_BARANG_MEDIS.MTRFBM_PERSEN_PPN, 0), 'fm999999999990.00') AS MTRFBM_PERSEN_PPN
		,TO_CHAR(NVL(MST_TARIF_BARANG_MEDIS.MTRFBM_NOMINAL_PPN, 0), 'fm999999999990.00') AS MTRFBM_NOMINAL_PPN
		,TO_CHAR(NVL(MST_TARIF_BARANG_MEDIS.MTRFBM_DISKON, 0), 'fm999999999990.00') AS MTRFBM_DISKON
		,TO_CHAR(NVL(MST_TARIF_BARANG_MEDIS.MTRFBM_MARGIN, 0), 'fm999999999990.00') AS MTRFBM_MARGIN
		,TO_CHAR(ROUND(
			CASE 
			WHEN NVL(MTRFBM_NETTO, 0) > 0
			THEN MST_TARIF_BARANG_MEDIS.MTRFBM_MARGIN * 100 / MST_TARIF_BARANG_MEDIS.MTRFBM_NETTO
			WHEN NVL(MTRFBM_HDASAR, 0) > 0
			THEN MST_TARIF_BARANG_MEDIS.MTRFBM_MARGIN * 100 / MST_TARIF_BARANG_MEDIS.MTRFBM_HDASAR
			WHEN NVL(MTRFBM_HPP, 0) > 0
			THEN MST_TARIF_BARANG_MEDIS.MTRFBM_MARGIN * 100 / MST_TARIF_BARANG_MEDIS.MTRFBM_HPP
			ELSE 0
			END
			), 'fm999999999990.00') AS PERSEN_MARGIN
		,TO_CHAR(NVL(MST_TARIF_BARANG_MEDIS.MTRFBM_MARGIN, 0), 'fm999999999990.00') AS besaran_margin
		,TO_CHAR(NVL(MST_TARIF_BARANG_MEDIS.MTRFBM_HARGA_JUAL, 0), 'fm999999999990.00') AS MTRFBM_HARGA_JUAL
		,TO_CHAR(NVL(MST_TARIF_BARANG_MEDIS.MTRFBM_HARGA_ASET, 0), 'fm999999999990.00') AS MTRFBM_HARGA_ASET
		,TO_CHAR(NVL(MST_TARIF_BARANG_MEDIS.MTRFBM_NETTO, 0), 'fm999999999990.00') AS MTRFBM_NETTO
		,TO_CHAR(NVL(MST_TARIF_BARANG_MEDIS.MTRFBM_HDASAR, 0), 'fm999999999990.00') AS MTRFBM_HDASAR,
		REF_PENYEDIA_BARANG.RPBRG_NAMA AS REF_PENYEDIA_BARANG
		FROM MST_TARIF_BARANG_MEDIS
		INNER JOIN REF_PENYEDIA_BARANG ON REF_PENYEDIA_BARANG.RPBRG_KODE = MST_TARIF_BARANG_MEDIS.REF_PENYEDIA_BARANG_RPBRG_KODE
		LEFT JOIN MST_USER ON MST_TARIF_BARANG_MEDIS.MTRFBM_USERUPDATE = MST_USER.MU_USERID
		WHERE MST_TARIF_BARANG_MEDIS.MST_BARANG_MEDIS_MBMDS_KODE='$kode' ORDER BY MST_TARIF_BARANG_MEDIS.MTRFBM_TGL_AWAL,MST_TARIF_BARANG_MEDIS.MTRFBM_TGL_AKHIR ASC";
		
		$data = $this->db->query($sql);
		if ($data->num_rows() > 0) {
			return json_encode($data->result_array());
		} else {
			return NULL;
		}
	}
	function get_harga_barang_hot_by_kode($kode){
		$sql="
		SELECT 
		MST_USER.MU_NAMALENGKAP AS PETUGAS
		,MST_TARIF_BRG_MEDIS_HOT.*
		,TO_CHAR(MST_TARIF_BRG_MEDIS_HOT.MTBMH_TGL_AWAL, 'DD/MM/YYYY') AS MTBMH_TGL_AWAL
		,TO_CHAR(MST_TARIF_BRG_MEDIS_HOT.MTBMH_TGL_AKHIR, 'DD/MM/YYYY') AS MTBMH_TGL_AKHIR
		,TO_CHAR(NVL(MST_TARIF_BRG_MEDIS_HOT.MTBMH_HARGA, 0), 'fm999999999990.00') AS MTBMH_HARGA
		FROM MST_TARIF_BRG_MEDIS_HOT
		LEFT JOIN MST_USER ON MST_TARIF_BRG_MEDIS_HOT.MTBMH_USERUPDATE = MST_USER.MU_USERID
		WHERE MST_TARIF_BRG_MEDIS_HOT.MST_BARANG_MEDIS_MBMDS_KODE='$kode' ORDER BY MST_TARIF_BRG_MEDIS_HOT.MTBMH_KODE, 
		MST_TARIF_BRG_MEDIS_HOT.MTBMH_TGL_AWAL ASC";
		
		$data = $this->db->query($sql);
		if ($data->num_rows() > 0) {
			return json_encode($data->result_array());
		} else {
			return NULL;
		}
	}
	
	
	function get_ref_terapi(){
		$sql="SELECT * FROM REF_KELAS_TERAPI WHERE RKT_PARENT IS NOT NULL ORDER BY TO_NUMBER(RKT_KODE) ASC";
		
		$data = $this->db->query($sql);
		if ($data->num_rows() > 0) {
			return $data->result_array();
		} else {
			return NULL;
		}
	}

	function get_ref_asal_pengadaan(){
		$sql="SELECT * FROM MST_ASAL_PENGADAAN_BRG_FAR WHERE MAPB_ISAKTIF=1 ORDER BY MAPB_NAMA ASC ";
		$data = $this->db->query($sql);
		if ($data->num_rows() > 0) {
			return $data->result_array();
		} else {
			return NULL;
		}
	}

	/*
	MST_BARANG_MEDIS
	MST_ATURAN_PAKAI_BRG_MEDIS
	MST_CARA_PAKAI_BARANG_MEDIS
	MST_BARANG_MEDIS_PABRIK
	MST_BARANG_PBF
	MST_STOK_BRG_MEDIS
	MST_FORMULARIUM
	*/

	function getNamaGenerikObat($key){
		if(isset($key['RGBRGM_KODE']) && $key['RGBRGM_KODE']){
			$key = $key['RGBRGM_KODE'];
			$sql = "SELECT * FROM REF_GENERIK_BARANG_MEDIS WHERE RGBRGM_KODE=$key";
		}else{
			$key = strtolower($key['q']);
			$sql = "SELECT * FROM REF_GENERIK_BARANG_MEDIS WHERE lower(RGBRGM_NAMA) LIKE '%$key%'";
		}
		
		return $this->db->query($sql)->result_array();

	}


	function getNamaObatDPHO($key){
		if(isset($key['MDPHO_KODE']) && $key['MDPHO_KODE']){
			$key = $key['MDPHO_KODE'];
			$sql = "SELECT * FROM MST_DPHO WHERE MDPHO_KODE=$key";
		}else{
			$key = strtolower($key['q']);
			$sql = "SELECT * FROM MST_DPHO WHERE MDPHO_ISAKTIF=1 AND lower(MDPHO_NAMA) LIKE '%$key%'";
		}
		
		return $this->db->query($sql)->result_array();

	}
	
	function getNamaFornasKemkes($key){
		if(isset($key['MFKEMKES_KODE']) && $key['MFKEMKES_KODE']){
			$key = $key['MFKEMKES_KODE'];
			$sql = "SELECT * FROM MST_FORNAS_KEMENKES WHERE MFKEMKES_KODE=$key";
		}else{
			$key = strtolower($key['q']);
			$sql = "SELECT 
			MFKEMKES_KODE, 
			MFKEMKES_KODE_OBAT, 
			MFKEMKES_NAMA, 
			MFKEMKES_SEDIAAN, 
			TO_CHAR(NVL(MFKEMKES_KEKUATAN, 0), 'fm999999999990.00') MFKEMKES_KEKUATAN, 
			MFKEMKES_SATUAN, 
			MFKEMKES_ISAKTIF, 
			MFKEMKES_LASTUPDATE, 
			MFKEMKES_USERUPDATE
			FROM MST_FORNAS_KEMENKES WHERE lower(MFKEMKES_NAMA) LIKE '%$key%'";
		}
		
		return $this->db->query($sql)->result_array();
		
	}
	
	function getNamaGenerikObatByKodeBarang($kode){
		$sql = "SELECT * FROM MST_GENERIK_BARANG_MEDIS WHERE MST_BARANG_MEDIS_MBMDS_KODE='$kode'";
		$data = $this->db->query($sql)->row();
		if($data){
			return $data->REF_GNRK_BR_MEDIS_RGBRGM_KODE?$data->REF_GNRK_BR_MEDIS_RGBRGM_KODE:'';
		}else{
			return '';
		}
	//	"Amoxsan drops 100 mg/ml, 15 ml";
	}

	function getNamaDphoObatByKodeBarang($kode){
		$sql = "SELECT * FROM MAP_SETARA_DPHO WHERE MST_BARANG_MEDIS_MBMDS_KODE='$kode'";
		$data = $this->db->query($sql)->row();
		if($data){
			return $data->MSDPHO_MST_DPHO_MDPHO_KODE?$data->MSDPHO_MST_DPHO_MDPHO_KODE:'';
		}else{
			return '';
		}
	//	"Amoxsan drops 100 mg/ml, 15 ml";
	}
	function simpanGenerikBarang($data){
		
		/*
		[kodeBarang] => HOBSD00016
		[id] => 123
		[text] => Alprazolam tab 0.25 mg
		
		*/
		if($data['kodeBarang']){
			
			$kodeBarang = $data["kodeBarang"];
			$id = $data["id"];
			$text = $data["text"];
			$user = $this->session->userdata('userid') ;
			if($data['id']==$data['text']){
				
				$this->db->trans_begin();
				
				$squenceMasterGenerik = "SELECT SC_REF_GENERIK_BARANG_MEDIS.NEXTVAL GENERIK_ID FROM DUAL";
				$sq = $this->db->query($squenceMasterGenerik)->row();
				
				
				$generikID = $sq->GENERIK_ID;
				$dataGenerik = array($generikID,$text,'1',$user);
				$sqlInsertMasterGenerik = "
				INSERT INTO REF_GENERIK_BARANG_MEDIS (RGBRGM_KODE, RGBRGM_NAMA, RGBRGM_ISAKTIF, RGBRGM_LASTUPDATE, RGBRGM_USERUPDATE)
				VALUES (?, ?, ?, SYSDATE, ?)";
				$this->db->query($sqlInsertMasterGenerik,$dataGenerik);
				
				// DELETE 
				$dataGenerikBarangDelete = array($kodeBarang);
				$sqlDelete ="DELETE FROM MST_GENERIK_BARANG_MEDIS WHERE MST_BARANG_MEDIS_MBMDS_KODE=?";
				$this->db->query($sqlDelete,$dataGenerikBarangDelete);
				
				// insert generik
				$dataGenerikBarang = array(
					$kodeBarang,
					$generikID,
					1,
					$user
				);
				
				$sqlGenerikBarang ="
				INSERT INTO MST_GENERIK_BARANG_MEDIS (MGBRGM_ID, MST_BARANG_MEDIS_MBMDS_KODE, REF_GNRK_BR_MEDIS_RGBRGM_KODE, MGBRGM_ISAKTIF, MGBRGM_LASTUPDATE, MGBRGM_USERUPDATE)
				VALUES (SC_MST_GENERIK_BARANG_MEDIS.NEXTVAL, ?, ?, ?, SYSDATE, ?)";
				$this->db->query($sqlGenerikBarang,$dataGenerikBarang);
				
				if ($this->db->trans_status() === TRUE) {
					$this->db->trans_commit();
					return 1;
				} else {
					$this->db->trans_rollback();
					return 0;
				}
				
				
			}else{
				
				$params['MST_GENERIK_BARANG_MEDIS'][] = array(
					'MST_BARANG_MEDIS_MBMDS_KODE' => $kodeBarang,
					'REF_GNRK_BR_MEDIS_RGBRGM_KODE' => $id,
					'MGBRGM_ISAKTIF' => 1,
					'MGBRGM_LASTUPDATE' => "",
					'MGBRGM_USERUPDATE' => $user
				);
				$outputXML = $this->arrayToXML($params);
				$query = $this->ora_call_procedure_xml('PACK_MASTER_BARANG.SIMPAN_GENERIK_BARANG', $outputXML,  array('status')); 
				return $query;
				
			}
			
		}else{
			return 0;	
		}
	}

	function simpanDPHO($data = array()){

		/*
		Array(
			[kodeBarang] => HOBTK00603
			[id] => 0100297
			[text] => Nitrokaf Retard 2.5 Kifa tab 2,5 mg
		)
		*/

		$this->db->trans_begin();

		if(!empty($data['kodeBarang'])){
			$this->db->set('MSDPHO_MST_DPHO_MDPHO_KODE', $data['id']); 
			$this->db->set('MSDPHO_LASTUPDATE', 'SYSDATE', FALSE); 
			$this->db->set('MSDPHO_USERUPDATE',$this->session->userdata('userid'));
			$this->db->where('MST_BARANG_MEDIS_MBMDS_KODE', $data['kodeBarang']); 
			$this->db->update('MAP_SETARA_DPHO');

		}else{
			$this->db->set('MSDPHO_ID', 'SC_MAP_SETARA_DPHO.NEXTVAL',FALSE); 
			$this->db->set('MST_BARANG_MEDIS_MBMDS_KODE', $data['kodeBarang']); 
			$this->db->set('MSDPHO_MST_DPHO_MDPHO_KODE',  $data['id']); 
			$this->db->set('MSDPHO_LASTUPDATE', 'SYSDATE', FALSE); 
			$this->db->set('MSDPHO_USERUPDATE',$this->session->userdata('userid'));
			$this->db->insert('MAP_SETARA_DPHO');

		}
		$result = array(
			'status'=>1
		);
		if ($this->db->trans_status() === TRUE) {
			$this->db->trans_commit();
			
		} else {
			$this->db->trans_rollback();
			$result['status']=0;
		}
		return $result;

	}
	
	function getIsiObat($kodeBarang){
		$sql ="SELECT * FROM MST_ISI_BARANG_MEDIS WHERE MST_BR_MEDIS_MBMDS_KODE='$kodeBarang'";
		return $this->db->query($sql)->result_array();
		
	}
	
	
	function simpanMapUnitGudang($data){
		$this->db->trans_begin();
		
		$userid = $this->session->userdata('userid') ;
		$this->db->_protect_identifiers = true;
		
		try {
			
			$update = array();
			$setGudang = $data['setGudang'];
			foreach ($data['unitInstalasi'] as $val) {
				if($val['MINS_NAMA']){
					$MINS_KODE = explode(" | ",$val['MINS_NAMA']);
					$MINS_KODE = TRIM($MINS_KODE[1]);
					$update[] = array(
						'MUG_KODE' => $setGudang['SGBRGM_KODE'].$MINS_KODE,
						'MST_UNIT_INST_MINS_KODE' => $MINS_KODE,
						'MST_RUANG_MSR_KODE' => NULL,
						'SET_GUDANG_SGBRGM_KODE' => $setGudang['SGBRGM_KODE'],
						'MUG_LASTUPDATE' => '',
						'MUG_USERUPDATE' => $userid
					);
				}
				
			}
			
			
			$this->db->delete('MAP_UNIT_GUDANG', array('SET_GUDANG_SGBRGM_KODE' => $setGudang['SGBRGM_KODE']));
			
			$this->db->insert_batch('MAP_UNIT_GUDANG', $update);
			
			$this->db->set('MUG_LASTUPDATE', 'SYSDATE', FALSE);
			$this->db->where("SET_GUDANG_SGBRGM_KODE", $setGudang['SGBRGM_KODE']);
			$this->db->update("MAP_UNIT_GUDANG");
			
			if ($this->db->trans_status() === TRUE) {
				$this->db->trans_commit();
				return 1;
			} else {
				$this->db->trans_rollback();
				return 0;
			}
		}
		catch(Exception $e) {
			$this->db->trans_rollback();
			return 0;
		}
	}
	
	
	function simpanMapUnitGudangPrinter($data){
		$res = array('status' => 0, 'msg' => '' );
		$this->db->trans_begin();
		
		$userid = $this->session->userdata('userid') ;
		$this->db->_protect_identifiers = true;
		try {
			$update = array();
			$unit = $data['unit'];
			foreach ($data['gudang'] as $val) {
				$kode_gudang = explode(' ~ ', $val['OPSI_GUDANG']);
				$kode_gudang = trim($kode_gudang[0]);
				$kode_gudang_lain = explode(' ~ ', $val['OPSI_GUDANG_LAIN']);
				$kode_gudang_lain = trim($kode_gudang_lain[0]);
				$kode_printer = explode(' ~ ', $val['OPSI_PRINTER']);
				$kode_printer = trim($kode_printer[0]);
				if($kode_gudang){
					$update[] = array(
						'MUG_KODE' => !empty($val['MUG_KODE']) ? $val['MUG_KODE'] : $this->ora_get_sequence('SC_MAP_UNIT_GUDANG'),
						'MST_UNIT_INST_MINS_KODE' => $unit['MINS_KODE'],
						'MST_RUANG_MSR_KODE' => NULL,
						'SET_GUDANG_SGBRGM_KODE' => $kode_gudang,
						'SET_GUDANG_SGBRGM_KODE_LAIN' => $kode_gudang_lain,
						'MUG_LASTUPDATE' => '',
						'MUG_USERUPDATE' => $userid,
						'REF_PRINTER_RPRINT_KODE' => $kode_printer,
						'MUG_IS_DEFAULT' => !empty($val['IS_DEFAULT']) ? $val['IS_DEFAULT'] : '0',
					);
				}
				
			}
			
			
			$this->db->delete('MAP_UNIT_GUDANG', array('MST_UNIT_INST_MINS_KODE' => $unit['MINS_KODE']));
			
			$this->db->insert_batch('MAP_UNIT_GUDANG', $update);
			
			$this->db->set('MUG_LASTUPDATE', 'SYSDATE', FALSE);
			$this->db->where("MST_UNIT_INST_MINS_KODE", $unit['MINS_KODE']);
			$this->db->update("MAP_UNIT_GUDANG");
			
			if ($this->db->trans_status() === TRUE) {
				$this->db->trans_commit();
				$res['status'] = 1;
			} else {
				$this->db->trans_rollback();
				$res['status'] = 0;
				$res['msg'] = 'Gagal menyimpan, ada permasalahan di transaction.';
			}
		}
		catch(Exception $e) {
			$this->db->trans_rollback();
			$res['status'] = 0;
			$res['msg'] = $e->getMessage();
		}
		return $res;
	}
	
	
	function simpanMapGenerikAntibiotik($data){
		$res = array('status' => 0, 'msg' => '' );
		$this->db->trans_begin();
		
		$userid = $this->session->userdata('userid') ;
		$this->db->_protect_identifiers = true;
		try {
			$update = array();
			$generik = $data['generik'];

			$this->db->delete('MAP_GENERIK_ANTIBIOTIK_BRG_MDS', array('REF_GNRK_BR_MEDIS_RGBRGM_KOD' => $generik['RGBRGM_KODE']));

			foreach ($data['mapdata'] as $val) {
				$jenis_antibiotik = explode(' ~ ', $val['JENIS_ANTIBIOTIK']);
				$jenis_antibiotik = trim($jenis_antibiotik[0]);
				if($jenis_antibiotik){
					$this->db->set('MGABM_ID', !empty($val['MGABM_ID']) ? $val['MGABM_ID'] : $this->ora_get_sequence('SC_MAP_GENERIK_ANTIBIOTIK'), TRUE);
					$this->db->set('REF_GNRK_BR_MEDIS_RGBRGM_KOD', $generik['RGBRGM_KODE'], TRUE);
					$this->db->set('MGABM_TGL_AWAL', "TO_DATE('".$val['MGABM_TGL_AWAL']."','DD/MM/YYYY')", FALSE);
					$this->db->set('MGABM_TGL_AKHIR', "TO_DATE('".$val['MGABM_TGL_AKHIR']."','DD/MM/YYYY')", FALSE);
					$this->db->set('MGABM_JENIS_ANTIBIOTIK', $jenis_antibiotik, TRUE);
					$this->db->set('MGABM_IS_PERLU_APPROVAL', $val['IS_PERLU_APPROVAL'], TRUE);
					$this->db->set('MGABM_LASTUPDATE', 'SYSDATE', FALSE);
					$this->db->set('MGABM_USERUPDATE', $userid, TRUE);
					$this->db->insert("MAP_GENERIK_ANTIBIOTIK_BRG_MDS");
				}
			}

			if ($this->db->trans_status() === TRUE) {
				$this->db->trans_commit();
				$res['status'] = 1;
			} else {
				$this->db->trans_rollback();
				$res['status'] = 0;
				$res['msg'] = 'Gagal menyimpan, ada permasalahan di transaction.';
			}
		}
		catch(Exception $e) {
			$this->db->trans_rollback();
			$res['status'] = 0;
			$res['msg'] = $e->getMessage();
		}
		return $res;
	}
	
	function simpanInteraksiObat($data){
		/*
		echo "<pre>"; print_r($data); echo "</pre>";die;
		[kodeBarang] => HOBSD00016
		[id] => 93
		[text] => Air Raksa
		[notes] => ini catatan interaksi
		*/
		
		$userid = $this->session->userdata('userid') ;
		$this->db->trans_begin();
		$fields = array(
			'MIBRGM_KODE' => $data['kodeBarang'].$data['id'],
			'REF_GNRK_BRG_KODE_A' => $data['idGenerikObat'],
			'REF_GNRK_BRG_KODE_B' => $data['id'],
			'MIBRGM_ISAKTIF' => 1,
			'MIBRGM_CATATAN' =>  $data['notes'],
			'MIBRGM_USERUPDATE' => $userid
		);
		
		$this->db->insert('MST_INTERAKSI_BRG_MEDIS', $fields);
		
		$fields = array(
			'MIBRGM_KODE' => $data['kodeBarang'].$data['id'],
			'REF_GNRK_BRG_KODE_A' => $data['id'],
			'REF_GNRK_BRG_KODE_B' => $data['idGenerikObat'],
			'MIBRGM_ISAKTIF' => 1,
			'MIBRGM_CATATAN' =>  $data['notes'],
			'MIBRGM_USERUPDATE' => $userid
		);
		
		$this->db->insert('MST_INTERAKSI_BRG_MEDIS', $fields);
		
		if ($this->db->trans_status() === TRUE) {
			$this->db->trans_commit();
			return 1;
		} else {
			$this->db->trans_rollback();
			return 0;
		}
	}
	
	function getDataInteraksiObat($kodeGenerikBarang){
		$sql="
		SELECT 
		MST_INTERAKSI_BRG_MEDIS.*,RGBMA.RGBRGM_NAMA RGBRGM_NAMA_A, RGBMB.RGBRGM_NAMA RGBRGM_NAMA_B 
		FROM MST_INTERAKSI_BRG_MEDIS JOIN REF_GENERIK_BARANG_MEDIS RGBMA ON RGBMA.RGBRGM_KODE = MST_INTERAKSI_BRG_MEDIS.REF_GNRK_BRG_KODE_A
		JOIN REF_GENERIK_BARANG_MEDIS RGBMB ON RGBMB.RGBRGM_KODE = MST_INTERAKSI_BRG_MEDIS.REF_GNRK_BRG_KODE_B WHERE REF_GNRK_BRG_KODE_A = '$kodeGenerikBarang'";
		return $this->db->query($sql)->result_array();
		
	}
	
	function UnduhMaster($inputpost=array()) {
		$wherePenyedia = "";
		if(!empty($inputpost['penyedia'])){
			$penyedia = $inputpost['penyedia'];
			$wherePenyedia = "WHERE MST_BARANG_MEDIS.REF_PENYD_BRNG_RPBRG_KODE= '" . $penyedia."'";
		}

		$sql="
		SELECT 
		MST_BARANG_MEDIS.MBMDS_KODE KODE_BARANG, 
		MST_BARANG_MEDIS.MBMDS_NAMA_DAGANG NAMA_DAGANG,
		MST_BARANG_MEDIS.MBMDS_NAMA_OBAT NAMA_BARANG,
		REF_SEDIAAN_BARANG.RBSBRG_NAMA AS SEDIAAN_BARANG,
		MST_BARANG_MEDIS.MBMDS_KEKUATAN AS KEKUATAN_BARANG,
		REF_SATUAN_KEKUATAN_OBAT.RSKO_NAMA AS SATUAN_KEKUATAN,
		MST_BARANG_MEDIS.MBMDS_VOLUME AS VOLUME_BARANG,
		REF_SATUAN_VOLUME_OBAT.RSVO_NAMA AS SATUAN_VOLUME,
		REF_SATUAN_BARANG.RSBRG_NAMA SATUAN_BARANG,
		HARGA_DASAR.MTRFBM_HDASAR HARGA_BARANG,
		MST_PABRIK.MPBRK_NAMA NAMA_PABRIK,
		REF_PENYEDIA_BARANG.RPBRG_NAMA PENYEDIA,
		REF_JENIS_BARANG_MEDIS.RJBRGM_NAMA JENIS_BARANG,
		REF_KEL_BARANG_MEDIS.RKBRGM_NAMA KELOMPOK_BARANG,
		REF_GOLONGAN_OBAT.RGOBT_NAMA GOLONGAN_OBAT,
		(CASE WHEN MST_BARANG_MEDIS.MBMDS_JENIS_BRG_MEDIS_SIMAK=1 THEN 'PADAT'
			WHEN MST_BARANG_MEDIS.MBMDS_JENIS_BRG_MEDIS_SIMAK=2 THEN 'CAIR'
			WHEN MST_BARANG_MEDIS.MBMDS_JENIS_BRG_MEDIS_SIMAK=3 THEN 'LAINNYA'
			END) AS  STATUS_SIMAK,
		REF_CARA_PAKAI.RCP_NAMA CARA_PAKAI,
		(CASE WHEN MST_BARANG_MEDIS.MBMDS_IS_NARKOTIKA=1 THEN 'Narkotika'
			WHEN MST_BARANG_MEDIS.MBMDS_IS_NARKOTIKA=2 THEN 'Prekursor'
			WHEN MST_BARANG_MEDIS.MBMDS_IS_NARKOTIKA=3 THEN 'Psikotropika'
			WHEN MST_BARANG_MEDIS.MBMDS_IS_NARKOTIKA=4 THEN 'Prekursor Farmasi'
			END) AS  STATUS_NARKOTIKA,
		(CASE WHEN MST_BARANG_MEDIS.MBMDS_BRG_JADI=1 THEN 'YA' END ) BARANG_JADI,
		(CASE WHEN MST_BARANG_MEDIS.MBMDS_IS_ANTIBIOTIK =1 THEN 'YA' END ) ANTIBIOTIK,
		(CASE WHEN MST_BARANG_MEDIS.MBMDS_IS_AMHP =1 THEN 'YA' END ) IS_AMHP,
		(CASE WHEN MST_BARANG_MEDIS.MBMDS_ISGENERIK=1 THEN 'YA' END ) GENERIK,
		(CASE WHEN MST_BARANG_MEDIS.MBMDS_IS_SITOSTATIKA =1 THEN 'YA' END ) SITOSTATIKA,
		(CASE WHEN MST_BARANG_MEDIS.MBMDS_IS_HERBAL =1 THEN 'YA' END ) HERBAL,
		(CASE WHEN MST_BARANG_MEDIS.MBMDS_IS_SIGNA =1 THEN 'YA' END ) IS_SIGNA,
		(CASE WHEN MST_BARANG_MEDIS.MBMDS_IS_NARKOTIKA=1 THEN 'Hemophilia'
			WHEN MST_BARANG_MEDIS.MBMDS_IS_HOT=2 THEN 'Onkologi'
			WHEN MST_BARANG_MEDIS.MBMDS_IS_HOT=3 THEN 'Thalasemia'
			WHEN MST_BARANG_MEDIS.MBMDS_IS_HOT=4 THEN 'Alkes JKN'
			END) AS  HOT,
		(SELECT CASE WHEN COUNT(*) >0 THEN 'YA' END  FROM MST_FORMULARIUM WHERE MST_FORMULARIUM.MST_BARANG_MEDIS_MBMDS_KODE =MST_BARANG_MEDIS.MBMDS_KODE) FORMULARIUM,
		(SELECT CASE WHEN COUNT(*) >0 THEN 'YA' END  FROM MST_FORNAS_BRG_MEDIS WHERE MST_FORNAS_BRG_MEDIS.MST_BARANG_MEDIS_MBMDS_KODE =MST_BARANG_MEDIS.MBMDS_KODE) FORNAS,
		MST_BARANG.MB_KODE_OBAT AS KODE_OBAT,
		MST_BARANG.MST_SUB2_KEL_BRG_MSSKB_KODE || MST_BARANG.MB_KODE_SIMAK AS KODE_SIMAK,
		MST_BARANG.MB_NAMA AS NAMA_BARANG_SIMAK,
		MST_GOLONGAN_BARANG.MGB_NAMA AS GOLONGAN_SIMAK,
		MST_BIDANG_BARANG.MBB_NAMA AS NAMA_BIDANG_SIMAK,
		MST_KELOMPOK_BARANG.MKB_NAMA AS KELOMPOK_SIMAK,
		MST_SUB_KELOMPOK_BARANG.MSKB_NAMA AS SUB_KELOMPOK_SIMAK,
		MST_SUB_SUB_KELOMPOK_BARANG.MSSKB_NAMA AS SUB_SUB_KELOMPOK_SIMAK,
		REF_SATUAN_BARANG.RSBRG_NAMA AS SATUAN_BARANG_SIMAK,
		MST_GRUP_PERSEDIAAN.MGP_NAMA AS GROUP_PERSEDIAAN_SIMAK,
		REF_GENERIK_BARANG_MEDIS.RGBRGM_NAMA AS NAMA_GENERIK,
		CASE WHEN MST_BARANG_MEDIS.MBMDS_ISAKTIF = '1' THEN 'Aktif' ELSE 'Tidak Aktif' END AS BARANG_AKTIF,
		CASE WHEN MST_BARANG.MB_KODE IS NOT NULL THEN 'Ya' ELSE 'Belum' END AS TERMAPPING_ASET
		,(SELECT LISTAGG(REF_JENIS_TERAPI_ANTIBIOTIK.RJTA_NAMA, ', ') WITHIN GROUP (ORDER BY REF_JENIS_TERAPI_ANTIBIOTIK.RJTA_KODE) 
			FROM MST_TERAPI_BARANG_MEDIS 
			INNER JOIN REF_JENIS_TERAPI_ANTIBIOTIK ON REF_JENIS_TERAPI_ANTIBIOTIK.RJTA_KODE = MST_TERAPI_BARANG_MEDIS.REF_JNS_TRP_ANTBTK_RJTA_KODE
			WHERE MST_TERAPI_BARANG_MEDIS.MST_BARANG_MEDIS_MBMDS_KODE = MST_BARANG_MEDIS.MBMDS_KODE
			) AS TERAPI_ANTIBIOTIK
		,CARA_BAYAR.CARA_BAYAR CARA_BAYAR
		,REF_KELAS_TERAPI.RKT_NAMA
		,MST_ASAL_PENGADAAN_BRG_FAR.MAPB_NAMA AS ASAL_PENGADAAN
		FROM MST_BARANG_MEDIS 
		LEFT JOIN REF_KEL_BARANG_MEDIS ON REF_KEL_BARANG_MEDIS.RKBRGM_KODE = MST_BARANG_MEDIS.REF_KEL_BRNG_MDS_RKBRGM_KODE
		LEFT JOIN REF_PENYEDIA_BARANG ON REF_PENYEDIA_BARANG.RPBRG_KODE = MST_BARANG_MEDIS.REF_PENYD_BRNG_RPBRG_KODE
		LEFT JOIN REF_JENIS_BARANG_MEDIS ON REF_JENIS_BARANG_MEDIS.RJBRGM_KODE = MST_BARANG_MEDIS.REF_JNS_BM_RJBRGM_KODE
		LEFT JOIN MST_BARANG_MEDIS_PABRIK  ON MST_BARANG_MEDIS_PABRIK.MST_BARANG_MEDIS_MBMDS_KODE = MST_BARANG_MEDIS.MBMDS_KODE
		LEFT JOIN MST_PABRIK ON MST_PABRIK.MPBRK_KODE = MST_BARANG_MEDIS_PABRIK.MST_PABRIK_MPBRK_KODE
		LEFT JOIN REF_SATUAN_BARANG ON REF_SATUAN_BARANG.RSBRG_KODE = MST_BARANG_MEDIS.REF_SATUAN_BARANG_RSBRG_KODE
		LEFT JOIN REF_GOLONGAN_OBAT ON REF_GOLONGAN_OBAT.RGOBT_KODE = MST_BARANG_MEDIS.REF_GOLONGAN_OBAT_RGOBT_KODE
		LEFT JOIN MST_CARA_PAKAI_BARANG_MEDIS ON MST_CARA_PAKAI_BARANG_MEDIS.MST_BR_MDS_MBMDS_KODE = MST_BARANG_MEDIS.MBMDS_KODE
		LEFT JOIN REF_CARA_PAKAI ON REF_CARA_PAKAI.RCP_KODE = MST_CARA_PAKAI_BARANG_MEDIS.REF_CR_PKAI_RCP_KODE 
		LEFT JOIN REF_SEDIAAN_BARANG ON REF_SEDIAAN_BARANG.RBSBRG_KODE = MST_BARANG_MEDIS.REF_SEDIAAN_BR_RBSBRG_KODE
		LEFT JOIN REF_SATUAN_KEKUATAN_OBAT ON REF_SATUAN_KEKUATAN_OBAT.RSKO_KODE = MST_BARANG_MEDIS.REF_SAT_BRG_RSBRG_KODE_KUAT
		LEFT JOIN REF_SATUAN_VOLUME_OBAT ON REF_SATUAN_VOLUME_OBAT.RSVO_KODE = MST_BARANG_MEDIS.REF_SAT_BRG_RSBRG_KODE_VOLUME
		LEFT JOIN REF_KELAS_TERAPI ON REF_KELAS_TERAPI.RKT_KODE = MST_BARANG_MEDIS.REF_KELAS_TERAPI_RKT_KODE
		LEFT JOIN MST_BARANG ON MST_BARANG.MB_KODE_OBAT = MST_BARANG_MEDIS.MBMDS_KODE AND MST_BARANG.MB_ISAKTIF = '1'
		LEFT JOIN MST_GOLONGAN_BARANG ON MST_GOLONGAN_BARANG.MGB_KODE = MST_BARANG.MST_GOL_BRG_MGB_KODE
		LEFT JOIN MST_BIDANG_BARANG ON MST_BIDANG_BARANG.MBB_KODE_SIMAK = MST_BARANG.MST_BID_BRG_MBB_KODE AND MST_BIDANG_BARANG.MBB_MGB_KODE_SIMAK = MST_GOLONGAN_BARANG.MGB_KODE
		LEFT JOIN MST_KELOMPOK_BARANG ON MST_KELOMPOK_BARANG.MKB_KODE_SIMAK = MST_BARANG.MST_KEL_BRG_MKB_KODE
		AND MST_KELOMPOK_BARANG.MKB_MBB_KODE_SIMAK = MST_BIDANG_BARANG.MBB_KODE_SIMAK AND MST_KELOMPOK_BARANG.MKB_MGB_KODE_SIMAK = MST_GOLONGAN_BARANG.MGB_KODE
		LEFT JOIN MST_SUB_KELOMPOK_BARANG 
		ON MST_SUB_KELOMPOK_BARANG.MSKB_KODE_SIMAK = MST_BARANG.MST_SUB_KEL_BRG_MSSKB_KODE 
		AND MST_SUB_KELOMPOK_BARANG.MSKB_MKB_KODE_SIMAK = MST_KELOMPOK_BARANG.MKB_KODE_SIMAK
		AND MST_SUB_KELOMPOK_BARANG.MSKB_MBB_KODE_SIMAK =MST_BIDANG_BARANG.MBB_KODE_SIMAK
		AND MST_SUB_KELOMPOK_BARANG.MSKB_MGB_KODE_SIMAK = MST_GOLONGAN_BARANG.MGB_KODE
		LEFT JOIN MST_SUB_SUB_KELOMPOK_BARANG ON MST_BARANG.MST_SUB2_KEL_BRG_MSSKB_KODE = MST_SUB_SUB_KELOMPOK_BARANG.MSSKB_KODE
		LEFT JOIN REF_SATUAN_BARANG ON REF_SATUAN_BARANG.RSBRG_KODE = MST_BARANG.REF_SATUAN_BRG_RSBRG_KODE
		LEFT JOIN MST_GRUP_PERSEDIAAN ON MST_GRUP_PERSEDIAAN.MGP_KODE = MST_BARANG.MST_GRUP_SEDIA_MGP_KODE
		LEFT JOIN MST_GENERIK_BARANG_MEDIS ON MST_GENERIK_BARANG_MEDIS.MST_BARANG_MEDIS_MBMDS_KODE = MST_BARANG_MEDIS.MBMDS_KODE
		LEFT JOIN REF_GENERIK_BARANG_MEDIS ON REF_GENERIK_BARANG_MEDIS.RGBRGM_KODE = MST_GENERIK_BARANG_MEDIS.REF_GNRK_BR_MEDIS_RGBRGM_KODE
		LEFT JOIN MST_ASAL_PENGADAAN_BRG_FAR ON MST_ASAL_PENGADAAN_BRG_FAR.MAPB_KODE = MST_BARANG_MEDIS.MST_ASAL_PENG_BRG_FAR_MAPB_KD
		LEFT JOIN (
			SELECT MAP_BRG_MEDIS_CARA_BAYAR.MST_BARANG_MEDIS_MBMDS_KODE,LISTAGG(REF_CARA_BAYAR.RCB_NAMA, ', ') WITHIN GROUP (ORDER BY REF_CARA_BAYAR.RCB_NAMA) AS CARA_BAYAR
			FROM MAP_BRG_MEDIS_CARA_BAYAR
			INNER JOIN REF_CARA_BAYAR ON REF_CARA_BAYAR.RCB_KODE = MAP_BRG_MEDIS_CARA_BAYAR.REF_CARA_BAYAR_RCB_KODE
			WHERE NVL(MAP_BRG_MEDIS_CARA_BAYAR.MBMCB_ISAKTIF, 0) = 1  
			GROUP BY MAP_BRG_MEDIS_CARA_BAYAR.MST_BARANG_MEDIS_MBMDS_KODE
			) CARA_BAYAR ON CARA_BAYAR.MST_BARANG_MEDIS_MBMDS_KODE = MST_BARANG_MEDIS.MBMDS_KODE
		LEFT JOIN
		(SELECT MTRFBM_HDASAR,
			MST_BARANG_MEDIS_MBMDS_KODE
			FROM MST_TARIF_BARANG_MEDIS
			WHERE MST_TARIF_BARANG_MEDIS.MTRFBM_TGL_AKHIR =
			(SELECT MAX(A.MTRFBM_TGL_AKHIR)
				FROM MST_TARIF_BARANG_MEDIS A
				WHERE A.MST_BARANG_MEDIS_MBMDS_KODE = MST_TARIF_BARANG_MEDIS.MST_BARANG_MEDIS_MBMDS_KODE
				GROUP BY A.MST_BARANG_MEDIS_MBMDS_KODE) ) HARGA_DASAR ON HARGA_DASAR.MST_BARANG_MEDIS_MBMDS_KODE = MST_BARANG_MEDIS.MBMDS_KODE
		AND ROWNUM=1
		$wherePenyedia
		ORDER BY REF_KEL_BARANG_MEDIS.RKBRGM_NAMA,MST_BARANG_MEDIS.MBMDS_NAMA_DAGANG ASC";

		return $this->db->query($sql)->result_array();
	}


	public function get_ppn_barang(){
		$ppn = $this->db->query("SELECT * FROM SET_PPN_BARANG WHERE SPPNB_IS_AKTIF = '1'")->result_array();
		return $ppn[0]['SPPNB_PPN'];
	}

	public function hapus_master_tarif_barang_medis($params=array())
	{
		// untuk menghapus tarif barang, terlebih dahulu apakah tarif tersebut telah digunakan pada table transaksi.
		$tglAwal = $params['tglAwal'];
		$tglAkhir = $params['tglAkhir'];
		$kodeBarang = $params['kodeBarang'];
		if(empty($kodeBarang)){
			return false;
		}
		$this->db->select('COUNT(*) item');
		$this->db->from('TRANS_ALL_MUTASI_BARANG_MEDIS TAMBM');
		$this->db->join('DET_TRANS_ALL_MUTASI_BRG_MEDIS DTAMBM', 'DTAMBM.TR_AL_MTS_BR_MDS_TMBM_ID = TAMBM.TAMBM_ID', 'right');
		$this->db->join('REF_JENIS_TRANS_FARMASI RJTF', 'TAMBM.RF_JNS_TR_FRM_RJTFAR_KD = RJTF.RJTFAR_KODE', 'right');
		$this->db->where('RJTFAR_JENIS IS NOT NULL', null);
		$this->db->where("RJTFAR_KEL_TRANS IN ('4','5','10', '12')", null);
		$this->db->where("DTAMBM.MST_BR_MD_MBMDS_KODE", "$kodeBarang");
		$this->db->where("TAMBM.TAMBM_TGL_TRANS BETWEEN to_Date('".$tglAwal." 00:00:00','DD/MM/YYYY HH24:MI:SS') AND TO_DATE('".$tglAkhir." 23:59:59','DD/MM/YYYY HH24:MI:SS')", null);
		$data = $this->db->get();
		$itemTransaksi = $data->row();


		$result = array(
			'msg'=>'',
			'statusProses'=>0
		);
		if($itemTransaksi->ITEM>0){
			$result['msg']="Data ini tidak dapat dihapus, karena telah digunakan pada transaksi pelayanan. ";
		}else{
			$this->db->select('*');
			$this->db->where('MTRFBM_KODE', $params['idTarif']);
			$dataMasterTarif = $this->db->get('MST_TARIF_BARANG_MEDIS');
			if($dataMasterTarif->num_rows() >0){
				$this->db->trans_begin();
				$this->db->query("INSERT INTO HIST_MST_TARIF_BARANG_MEDIS (
					HMTRFBM_ID
					,HMTRFBM_HPP
					,HMTRFBM_PERSEN_PPN
					,HMTRFBM_NOMINAL_PPN
					,HMTRFBM_HDASAR
					,HMTRFBM_NETTO
					,HMTRFBM_DISKON
					,HMTRFBM_MARGIN
					,HMTRFBM_HARGA_JUAL
					,HMTRFBM_HARGA_ASET
					,HMTRFBM_NO_TRANS_AKHIR
					,HMTRFBM_TGL_AWAL
					,HMTRFBM_TGL_AKHIR
					,HMTRFBM_TANGGAL_DELETE
					,HMTRFBM_USER_DELETE
					,HMTRFBM_LASTUPDATE
					,HMTRFBM_USERUPDATE
					,MST_BARANG_MEDIS_MBMDS_KODE
					)
				SELECT MTRFBM_KODE
				,MTRFBM_HPP
				,MTRFBM_PERSEN_PPN
				,MTRFBM_NOMINAL_PPN
				,MTRFBM_HDASAR
				,MTRFBM_NETTO
				,MTRFBM_DISKON
				,MTRFBM_MARGIN
				,MTRFBM_HARGA_JUAL
				,MTRFBM_HARGA_ASET
				,MTRFBM_NO_TRANS_AKHIR
				,MTRFBM_TGL_AWAL
				,MTRFBM_TGL_AKHIR
				,SYSDATE
				,".$this->session->userdata('userid')."
				,SYSDATE
				,".$this->session->userdata('userid')."
				,MST_BARANG_MEDIS_MBMDS_KODE
				FROM MST_TARIF_BARANG_MEDIS
				WHERE MTRFBM_KODE=".$params['idTarif']);

				
				$this->db->where('MTRFBM_KODE', $params['idTarif']);
				$this->db->where('MST_BARANG_MEDIS_MBMDS_KODE', $params['kodeBarang']);
				$this->db->delete('MST_TARIF_BARANG_MEDIS');
				if ($this->db->trans_status() === TRUE) {
					$this->db->trans_commit();
					$result['msg']="Data master tarif telah dihapus. ";
					$result['statusProses']=1;
				} else {
					$this->db->trans_rollback();
					$result['msg']="Kegagalan dalam proses hapus, silakan ulangi. ";
				}
				
			}
		}
		
		return $result;
	}

	public function check_no_batch_per_barang($args=array())
	{   
		$this->db->select('MNBB_KODE');
		$this->db->select('MNBB_NO_BATCH');
		$this->db->select("TO_CHAR(MNBB_TGL_ED,'DD-MM-YYYY') AS TGL_ED", FALSE);
		$this->db->select('MST_BARANG_MEDIS_MBMDS_KODE');
		$this->db->from('MST_NO_BATCH_BRG_MDS');

		if($args['MST_BARANG_MEDIS_MBMDS_KODE']){
			$this->db->where('MST_BARANG_MEDIS_MBMDS_KODE', $args['MST_BARANG_MEDIS_MBMDS_KODE']);
		}

		if($args['MNBB_NO_BATCH']){
			$this->db->where('MNBB_NO_BATCH', $args['MNBB_NO_BATCH']);
		}

		$data = $this->db->get();

		return $data;

	}

	function simpanMasterNoBatch($dataNoBatch=array()){
		$this->db->trans_begin();
		foreach ($dataNoBatch as $key => $value) {
			if($value['MASTER_BATCH_BARU']==1 && strlen($value['TDNP_NOBATCH'])>2){	
				$UUID = $this->ora_get_guid(); 
				$this->db->set('MNBB_KODE',$UUID,true);
				$this->db->set('MNBB_NO_BATCH',$value['TDNP_NOBATCH'],true);
				$this->db->set('MNBB_TGL_ED',"TO_DATE('".$value['TDNP_TGL_ED']."', 'dd-mm-yyyy')",FALSE);
				$this->db->set('MNBB_INSERTDATE',"SYSDATE",FALSE);
				$this->db->set('MNBB_USERINSERT',$this->session->userdata('userid'));
				$this->db->set('MNBB_LASTUPDATE',"SYSDATE",FALSE);
				$this->db->set('MNBB_USERUPDATE',$this->session->userdata('userid'));
				$this->db->set('MST_BARANG_MEDIS_MBMDS_KODE',$value['MST_BARANG_MEDIS_MBMDS_KODE'],true);
				$this->db->insert('MST_NO_BATCH_BRG_MDS');
			}
		}

		if ($this->db->trans_status() === TRUE) {
			$this->db->trans_commit();
			return 1;
		} else {
			$this->db->trans_rollback();
			return 0;
		}
	}

	function getPetugasPramuFarmasi($filters=array()){
		/*	
			REF_JNS_TNGKRJ_RJKTK_KODE', 142 adalah kode untuk pramu farmasi
			REF_JNS_TNGKRJ_RJKTK_KODE', 18 adalah kode untuk pramu husada
		*/
		// $this->db->select('MPG_KODE,MPG_NAMA,MPG_NIP,MST_UNIT.MSU_NAMA');
		// $this->db->from('MST_PEGAWAI');
		// $this->db->join('TRANS_KETENAGAKERJAAN', 'TRANS_KETENAGAKERJAAN.MST_PEG_MPG_KODE = MST_PEGAWAI.MPG_KODE', 'left');
		// $this->db->where('REF_JNS_TNGKRJ_RJKTK_KODE',142);
		// $this->db->where('TRANS_KETENAGAKERJAAN.TKTK_ISAKTIF', 1);
		// $this->db->order_by('MPG_NAMA', 'ASC');
		// if($filters['nama']){
		// 	$this->db->like('LOWER(MPG_NAMA)',trim(strtolower($filters['nama'])), 'BOTH');
		// }
			$result = array();

			if($filters['nama']){

				$data = $this->db->query("SELECT 
					MAX(TRANS_UNIT_PEGAWAI.TUP_ID) TUP_ID, TRANS_UNIT_PEGAWAI.MST_PEGAWAI_MPG_KODE,MPG_KODE,MPG_NAMA,MPG_NIP,MST_UNIT.MSU_NAMA 
					FROM TRANS_UNIT_PEGAWAI 
					JOIN MST_PEGAWAI ON MST_PEGAWAI.MPG_KODE = TRANS_UNIT_PEGAWAI.MST_PEGAWAI_MPG_KODE
					JOIN MST_UNIT ON MST_UNIT.MSU_KODE = TRANS_UNIT_PEGAWAI.MST_UNIT_MSU_KODE
					WHERE 
					MST_UNIT_MSU_KODE LIKE '0322%' AND TRANS_UNIT_PEGAWAI.TUP_ISAKTIF = '1' AND (TRANS_UNIT_PEGAWAI.TUP_TGL_SKAKHIR IS NULL OR TRANS_UNIT_PEGAWAI.TUP_TGL_SKAKHIR >= SYSDATE)
					AND lower(MPG_NAMA) LIKE '%".trim(strtolower($filters['nama']))."%'
					GROUP BY TRANS_UNIT_PEGAWAI.MST_PEGAWAI_MPG_KODE,MPG_KODE,MPG_NAMA,MPG_NIP,MST_UNIT.MSU_NAMA
					ORDER BY MPG_NAMA ASC");
				$result = $data->result_array();
			}
			return $result;


		}
	}