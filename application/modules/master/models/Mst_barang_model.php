<?php
if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class mst_barang_model extends MY_Model {

	public function __construct() {
		parent::__construct();
		$this->db = $this->load->database('farmasi',true);
		$this->load->helper('farmasi_helper');
		$this->db->_protect_identifiers = false;
	}

	public function getMinMax($args){
		$MST_UNIT_INST_MINS_KODE =$args['MST_UNIT_INST_MINS_KODE'];
		$data = $args['ROWDATA'];

		$this->db->select('MST_BARANG_MEDIS.*');
		$this->db->select('MST_MINMAX_BRG_MEDIS.*');
		$this->db->select('REF_KEL_BARANG_MEDIS.RKBRGM_NAMA,REF_JENIS_BARANG_MEDIS.RJBRGM_NAMA');
		$this->db->select('NVL(MST_MINMAX_BRG_MEDIS.MMBM_MINSTOK,0) AS MMBM_MINSTOK');
		$this->db->select('NVL(MST_MINMAX_BRG_MEDIS.MMBM_MAXSTOK,0) AS MMBM_MAXSTOK');
		$this->db->select('NVL(MST_MINMAX_BRG_MEDIS.MMBM_MINSTOK_BATCH_UNIT,0) AS MMBM_MINSTOK_BATCH_UNIT');
		$this->db->select('NVL(MST_MINMAX_BRG_MEDIS.MMBM_MAXSTOK_BATCH_UNIT,0) AS MMBM_MAXSTOK_BATCH_UNIT');
		$this->db->select('NVL(MST_MINMAX_BRG_MEDIS.MMBM_MINSTOK_BATCH_SERAP,0) AS MMBM_MINSTOK_BATCH_SERAP');
		$this->db->select('NVL(MST_MINMAX_BRG_MEDIS.MMBM_MAXSTOK_BATCH_SERAP,0) AS MMBM_MAXSTOK_BATCH_SERAP');
		$this->db->select('MST_MINMAX_BRG_MEDIS.MMBM_MINSTOK_BATCH_APL AS MMBM_MINSTOK_BATCH_APL');
		$this->db->select('MST_MINMAX_BRG_MEDIS.MMBM_MAXSTOK_BATCH_APL AS MMBM_MAXSTOK_BATCH_APL');
		
		$this->db->select("(SELECT MST_MINMAX_BRG_MEDIS.MMBM_TGL_BATCH FROM MST_MINMAX_BRG_MEDIS WHERE MMBM_TGL_BATCH IS NOT NULL AND MST_UNIT_INST_MINS_KODE='$MST_UNIT_INST_MINS_KODE' AND ROWNUM = 1 GROUP BY MST_MINMAX_BRG_MEDIS.MMBM_TGL_BATCH) AS MMBM_TGL_BATCH");
		$this->db->from('MST_BARANG_MEDIS');
		$this->db->join('REF_KEL_BARANG_MEDIS',"REF_KEL_BARANG_MEDIS.RKBRGM_KODE = MST_BARANG_MEDIS.REF_KEL_BRNG_MDS_RKBRGM_KODE",'left');
		$this->db->join('REF_SATUAN_BARANG',"REF_SATUAN_BARANG.RSBRG_KODE = MST_BARANG_MEDIS.REF_SATUAN_BARANG_RSBRG_KODE",'left');
		$this->db->join('REF_JENIS_BARANG_MEDIS',"REF_JENIS_BARANG_MEDIS.RJBRGM_KODE = MST_BARANG_MEDIS.REF_JNS_BM_RJBRGM_KODE",'left');
		$this->db->join('MST_MINMAX_BRG_MEDIS',"MST_MINMAX_BRG_MEDIS.MST_BR_MEDIS_MBMDS_KODE = MST_BARANG_MEDIS.MBMDS_KODE AND MST_MINMAX_BRG_MEDIS.MST_UNIT_INST_MINS_KODE='$MST_UNIT_INST_MINS_KODE'",'left');
		// $this->db->join('MST_UNIT_INSTALASI',"MST_UNIT_INSTALASI.MINS_KODE = MST_MINMAX_BRG_MEDIS.MST_UNIT_INST_MINS_KODE AND MST_UNIT_INSTALASI.MINS_KODE ='$MST_UNIT_INST_MINS_KODE'",'left');
		$this->db->order_by('MST_BARANG_MEDIS.MBMDS_NAMA_DAGANG','ASC');
		$this->db->where("MBMDS_NAMA_DAGANG IS NOT NULL");
		$this->db->where('MST_BARANG_MEDIS.MBMDS_ISAKTIF', 1);
		
		if(!empty($args['MMBM_TGL_BATCH'])){
			$this->db->where("TO_CHAR(MST_MINMAX_BRG_MEDIS.MMBM_TGL_BATCH, 'DD-MM-YYYY HH24:MI')='".$args['MMBM_TGL_BATCH']."'");
		}

		if(!empty($data['kelompokbarang'])){
			$this->db->where("REF_KEL_BRNG_MDS_RKBRGM_KODE",$data['kelompokbarang'],true);
		};

		if(!empty($data['nama_barang'])){
			$this->db->like("lower(MBMDS_NAMA_DAGANG)",strtolower($data['nama_barang']));
		};

		if(!empty($data['jnsBarang'])){
			$this->db->where("REF_JNS_BM_RJBRGM_KODE",$data['jnsBarang'],true);
		};

		$data = $this->db->get();
		return $data->result_array();
	}

	public function getLastDateBatch($args=array()){
		$MST_UNIT_INST_MINS_KODE =$args['MST_UNIT_INST_MINS_KODE'];
		$this->db->select("TO_CHAR(MST_MINMAX_BRG_MEDIS.MMBM_TGL_BATCH, 'DD-MM-YYYY HH24:MI') AS MMBM_TGL_BATCH");
		$this->db->from('MST_MINMAX_BRG_MEDIS');
		$this->db->where('MMBM_TGL_BATCH IS NOT NULL',null,false);
		$this->db->where('MST_UNIT_INST_MINS_KODE',$MST_UNIT_INST_MINS_KODE);
		$this->db->where('ROWNUM = 1',null,false);
		$this->db->group_by('MST_MINMAX_BRG_MEDIS.MMBM_TGL_BATCH');
		$data = $this->db->get()->row();
		
		return $data;
	}

	public function simpanminmax($args){
		$MST_UNIT_INST_MINS_KODE =$args['MST_UNIT_INST_MINS_KODE'];
		$data = $args['ROWDATA'];
		$userid = $this->session->userdata('userid');
		$MMBM_MINSTOK = $data['MMBM_MINSTOK']?$data['MMBM_MINSTOK']:0;
		$MMBM_MAXSTOK = $data['MMBM_MAXSTOK']?$data['MMBM_MAXSTOK']:0;
		$this->db->where("MST_UNIT_INST_MINS_KODE",$MST_UNIT_INST_MINS_KODE,true); 
		$this->db->where("MST_BR_MEDIS_MBMDS_KODE",$data['MBMDS_KODE'],true); 
		$exist = $this->db->get("MST_MINMAX_BRG_MEDIS")->row();
		
		$this->db->trans_begin();

		if(!empty($exist) && !empty($exist->MMBM_ID)){
			$this->db->set("MMBM_MINSTOK","TO_NUMBER($MMBM_MINSTOK,'fm999999999999D99', ' NLS_NUMERIC_CHARACTERS = ''.,''')",false);
			$this->db->set("MMBM_MAXSTOK","TO_NUMBER($MMBM_MAXSTOK,'fm999999999999D99', ' NLS_NUMERIC_CHARACTERS = ''.,''')",false);
			$this->db->set("MMBM_USERUPDATE",$userid);
			$this->db->where("MST_UNIT_INST_MINS_KODE",$MST_UNIT_INST_MINS_KODE,true); 
			$this->db->where("MST_BR_MEDIS_MBMDS_KODE",$data['MBMDS_KODE'],true); 
			$this->db->update("MST_MINMAX_BRG_MEDIS"); 
		}else{	
			$this->db->set("MMBM_ID","SC_MST_MINMAX_BRG_MEDIS.NEXTVAL",false);
			$this->db->set("MST_UNIT_INST_MINS_KODE",$MST_UNIT_INST_MINS_KODE,true); 
			$this->db->set("MST_BR_MEDIS_MBMDS_KODE",$data['MBMDS_KODE'],true); 
			$this->db->set("MMBM_MINSTOK","TO_NUMBER($MMBM_MINSTOK,'fm999999999999D99', ' NLS_NUMERIC_CHARACTERS = ''.,''')",false);
			$this->db->set("MMBM_MAXSTOK","TO_NUMBER($MMBM_MAXSTOK,'fm999999999999D99', ' NLS_NUMERIC_CHARACTERS = ''.,''')",false);
			$this->db->set("MMBM_LASTUPDATE","SYSDATE",false);
			$this->db->set("MMBM_USERUPDATE",$userid);
			$this->db->insert("MST_MINMAX_BRG_MEDIS");
		}

		if ($this->db->trans_status() === TRUE) {
			$this->db->trans_commit();
			return 1;
		} else {
			$this->db->trans_rollback();
			return 0;
		}

	}


	public function batchminmax($params=array()){
		$MST_UNIT_INST_MINS_KODE = $params['MST_UNIT_INST_MINS_KODE'];
		$FARMASI_JUMLAH_HARI_SERAPAN_BARANG = $params['FARMASI_JUMLAH_HARI_SERAPAN_BARANG'];
		$sourceMinMax = $params['sourceMinMax'];
		$jumlahBatchUnit = 0;
		$jumlahBatchSerapan = 0;
		$jumlahBatchAPL = 0;
		$userid = $this->session->userdata('userid');
		$tglbatch = date("d-m-Y h:i:s");

		$this->db->select("MBM.MBMDS_KODE");
		$this->db->select("MBM.MBMDS_NAMA_DAGANG");
		$this->db->select("SUM(NVL(DTAMBM.DTAMBM_JML, 0) * (CASE rjtf.RJTFAR_JENIS WHEN 'K' THEN 1 WHEN 'D' THEN -1 ELSE 0 END)) AS JML_SERAPAN");
		if($params['isGudang']){
			/* jika gudang, pakai rumus yang berbeda*/
			$this->db->select("TO_CHAR(ROUND(((SUM(NVL(DTAMBM.DTAMBM_JML, 0) * (CASE rjtf.RJTFAR_JENIS WHEN 'K' THEN 1 WHEN 'D' THEN -1 ELSE 0 END))/90)*30)*2),'fm99999999990.00') AS MMBM_MINSTOK");
			$this->db->select("TO_CHAR(ROUND(((SUM(NVL(DTAMBM.DTAMBM_JML, 0) * (CASE rjtf.RJTFAR_JENIS WHEN 'K' THEN 1 WHEN 'D' THEN -1 ELSE 0 END))/90)*30)*2+(30*SUM(NVL(DTAMBM.DTAMBM_JML,0))/90))  ,'fm99999999990.00') AS MMBM_MAXSTOK");
		}else{
			$this->db->select("TO_CHAR(CEIL((SUM(NVL(DTAMBM.DTAMBM_JML, 0) * (CASE rjtf.RJTFAR_JENIS WHEN 'K' THEN 1 WHEN 'D' THEN -1 ELSE 0 END))/90)*3),'fm99999999990.00') AS MMBM_MINSTOK");
			$this->db->select("TO_CHAR(CEIL((SUM(NVL(DTAMBM.DTAMBM_JML, 0) * (CASE rjtf.RJTFAR_JENIS WHEN 'K' THEN 1 WHEN 'D' THEN -1 ELSE 0 END))/90)*10),'fm99999999990.00') AS MMBM_MAXSTOK");	
		}
		
		$this->db->from('TRANS_ALL_MUTASI_BARANG_MEDIS TAMBM');
		$this->db->join('DET_TRANS_ALL_MUTASI_BRG_MEDIS DTAMBM', 'DTAMBM.TR_AL_MTS_BR_MDS_TMBM_ID = TAMBM.TAMBM_ID', 'right');
		$this->db->join('MST_BARANG_MEDIS MBM', 'MBM.MBMDS_KODE = DTAMBM.MST_BR_MD_MBMDS_KODE', 'right');
		if($params['isGudang']){
			$this->db->join('REF_JENIS_TRANS_FARMASI RJTF', "RJTF.RJTFAR_KODE = TAMBM.RF_JNS_TR_FRM_RJTFAR_KD AND RJTF.RJTFAR_ISAKTIF = '1' AND (RJTF.RJTFAR_JENIS = 'K' OR RJTF.RJTFAR_KODE='07' OR RJTF.RJTFAR_KODE='25')", 'right');

		}else{
			$this->db->join('REF_JENIS_TRANS_FARMASI RJTF', " RJTF.RJTFAR_KODE = TAMBM.RF_JNS_TR_FRM_RJTFAR_KD AND RJTF.RJTFAR_ISAKTIF = '1' AND RJTF.RJTFAR_JENIS = 'K' AND RJTF.RJTFAR_KODE<>'15' OR (RJTF.RJTFAR_KODE = TAMBM.RF_JNS_TR_FRM_RJTFAR_KD  AND RJTF.RJTFAR_JENIS = 'D' AND RJTF.RJTFAR_KODE='07') OR (RJTF.RJTFAR_KODE = TAMBM.RF_JNS_TR_FRM_RJTFAR_KD  AND RJTF.RJTFAR_JENIS = 'D' AND RJTF.RJTFAR_KODE='25')", 'right');
		}	
		$this->db->where('NVL(TAMBM.TAMBM_ISBATAL,0)', 0);
		$this->db->where('NVL(DTAMBM.DTAMBM_ISBATAL,0)', 0);
		$this->db->where('TAMBM.MST_UN_INSSMB_MINS_KD', $MST_UNIT_INST_MINS_KODE,true);
		$this->db->where("TAMBM.TAMBM_TGL_TRANS BETWEEN TRUNC(SYSDATE)-90 AND TRUNC(SYSDATE+1)", null);
		// $this->db->where("TAMBM.TAMBM_TGL_TRANS BETWEEN SYSDATE-".$FARMASI_JUMLAH_HARI_SERAPAN_BARANG." AND SYSDATE", null);
		$this->db->group_by(' MBM.MBMDS_KODE,MBM.MBMDS_NAMA_DAGANG');
		$this->db->order_by('MBM.MBMDS_NAMA_DAGANG', 'ASC');
		$data = $this->db->get()->result_array();
		//echo "<pre>"; print_r($this->db->last_query()); echo "</pre>"; die;
		
		$jumlahDataTerupdate = 0;

		if(!empty($data)){
			$userid = $this->session->userdata('userid');

			foreach ($data as $key => $value) {

				if($value['JML_SERAPAN']>0) {
					$MMBM_MINSTOK = $value['MMBM_MINSTOK']?$value['MMBM_MINSTOK']:0;
					$MMBM_MAXSTOK = $value['MMBM_MAXSTOK']?$value['MMBM_MAXSTOK']:0;
					$this->db->where("MST_UNIT_INST_MINS_KODE",$MST_UNIT_INST_MINS_KODE,true); 
					$this->db->where("MST_BR_MEDIS_MBMDS_KODE",$value['MBMDS_KODE'],true); 
					$exist = $this->db->get("MST_MINMAX_BRG_MEDIS")->row();


					$this->db->trans_begin();
					$this->db->set("MMBM_MINSTOK_BATCH_UNIT","TO_NUMBER($MMBM_MINSTOK,'fm999999999999D99', ' NLS_NUMERIC_CHARACTERS = ''.,''')",false);
					$this->db->set("MMBM_MAXSTOK_BATCH_UNIT","TO_NUMBER($MMBM_MAXSTOK,'fm999999999999D99', ' NLS_NUMERIC_CHARACTERS = ''.,''')",false);
					$this->db->set('MMBM_TGL_BATCH', "TO_DATE('".$tglbatch."', 'DD-MM-YYYY HH24:MI:SS')", FALSE);
					//$this->db->set("MMBM_TGL_BATCH","SYSDATE",false);
					$this->db->set("MMBM_USER_BATCH",$userid);
					$this->db->set("MMBM_USERUPDATE",$userid);
					if($sourceMinMax=='unit'){
						$this->db->set("MMBM_MINSTOK","TO_NUMBER($MMBM_MINSTOK,'fm999999999999D99', ' NLS_NUMERIC_CHARACTERS = ''.,''')",false);
						$this->db->set("MMBM_MAXSTOK","TO_NUMBER($MMBM_MAXSTOK,'fm999999999999D99', ' NLS_NUMERIC_CHARACTERS = ''.,''')",false);
					} else if (empty($exist->MMBM_ID)) {
						$this->db->set("MMBM_MINSTOK","TO_NUMBER('0.00','fm999999999999D99', ' NLS_NUMERIC_CHARACTERS = ''.,''')",false);
						$this->db->set("MMBM_MAXSTOK","TO_NUMBER('0.00','fm999999999999D99', ' NLS_NUMERIC_CHARACTERS = ''.,''')",false);
					}


					if(!empty($exist) && !empty($exist->MMBM_ID)){
						/*update*/
						$this->db->where("MST_UNIT_INST_MINS_KODE",$MST_UNIT_INST_MINS_KODE,true); 
						$this->db->where("MST_BR_MEDIS_MBMDS_KODE",$value['MBMDS_KODE'],true); 
						$this->db->update("MST_MINMAX_BRG_MEDIS"); 
					}else{	
						/*insert*/
						$this->db->set("MMBM_ID","SC_MST_MINMAX_BRG_MEDIS.NEXTVAL",false);
						$this->db->set("MST_UNIT_INST_MINS_KODE",$MST_UNIT_INST_MINS_KODE,true); 
						$this->db->set("MST_BR_MEDIS_MBMDS_KODE",$value['MBMDS_KODE'],true);
						$this->db->set("MMBM_LASTUPDATE","SYSDATE",false);
						$this->db->insert("MST_MINMAX_BRG_MEDIS");
					}

					if ($this->db->trans_status() === TRUE) {
						$this->db->trans_commit();
						$jumlahDataTerupdate++;
						$jumlahBatchUnit++;
					} else {
						$this->db->trans_rollback();

					}
				}
				
				
			}
		}

		if($params['isGudang']){
			/* Jika yang request adalah gudang, maka lakukan batch serapan obat seluruh unit intalasi */

			$this->db->select("MBM.MBMDS_KODE");
			$this->db->select("MBM.MBMDS_NAMA_DAGANG");
			$this->db->select("SUM(NVL(DTAMBM.DTAMBM_JML,0)) AS JML_SERAPAN");
			$this->db->select("TO_CHAR(ROUND((SUM(NVL(DTAMBM.DTAMBM_JML, 0) * (CASE rjtf.RJTFAR_JENIS WHEN 'K' THEN 1 WHEN 'D' THEN -1 ELSE 0 END))/90)*15),'fm99999999990.00') AS MMBM_MINSTOK_BATCH_SERAP");
			$this->db->select("TO_CHAR(ROUND((SUM(NVL(DTAMBM.DTAMBM_JML, 0) * (CASE rjtf.RJTFAR_JENIS WHEN 'K' THEN 1 WHEN 'D' THEN -1 ELSE 0 END))/90)*30),'fm99999999990.00') AS MMBM_MAXSTOK_BATCH_SERAP");
			
			$this->db->from('TRANS_ALL_MUTASI_BARANG_MEDIS TAMBM');
			$this->db->join('DET_TRANS_ALL_MUTASI_BRG_MEDIS DTAMBM', 'DTAMBM.TR_AL_MTS_BR_MDS_TMBM_ID = TAMBM.TAMBM_ID', 'right');
			$this->db->join('MST_BARANG_MEDIS MBM', 'MBM.MBMDS_KODE = DTAMBM.MST_BR_MD_MBMDS_KODE', 'right');
			$this->db->join('REF_JENIS_TRANS_FARMASI RJTF', " RJTF.RJTFAR_KODE = TAMBM.RF_JNS_TR_FRM_RJTFAR_KD AND RJTF.RJTFAR_ISAKTIF = '1' AND RJTF.RJTFAR_JENIS = 'K' AND RJTF.RJTFAR_KODE<>'15' OR (RJTF.RJTFAR_KODE = TAMBM.RF_JNS_TR_FRM_RJTFAR_KD  AND RJTF.RJTFAR_JENIS = 'D' AND RJTF.RJTFAR_KODE='07') OR (RJTF.RJTFAR_KODE = TAMBM.RF_JNS_TR_FRM_RJTFAR_KD  AND RJTF.RJTFAR_JENIS = 'D' AND RJTF.RJTFAR_KODE='25')", 'right');
			$this->db->where('NVL(TAMBM.TAMBM_ISBATAL,0)', 0);
			$this->db->where('NVL(DTAMBM.DTAMBM_ISBATAL,0)', 0);
			$this->db->where("TAMBM.MST_UN_INSSMB_MINS_KD<>$MST_UNIT_INST_MINS_KODE",null,true);
			$this->db->where("TAMBM.TAMBM_TGL_TRANS BETWEEN TRUNC(SYSDATE)-90 AND TRUNC(SYSDATE+1)", null);
			$this->db->group_by(' MBM.MBMDS_KODE,MBM.MBMDS_NAMA_DAGANG');
			$this->db->order_by('MBM.MBMDS_NAMA_DAGANG', 'ASC');
			$dataSerapan = $this->db->get()->result_array();
			
			if(!empty($dataSerapan)){
				
				foreach ($dataSerapan as $key => $value) {
					
					if($value['JML_SERAPAN']>0) {

						$MMBM_MINSTOK_BATCH_SERAP = $value['MMBM_MINSTOK_BATCH_SERAP']?$value['MMBM_MINSTOK_BATCH_SERAP']:0;
						$MMBM_MAXSTOK_BATCH_SERAP = $value['MMBM_MAXSTOK_BATCH_SERAP']?$value['MMBM_MAXSTOK_BATCH_SERAP']:0;
						

						$this->db->where("MST_UNIT_INST_MINS_KODE",$MST_UNIT_INST_MINS_KODE,true); 
						$this->db->where("MST_BR_MEDIS_MBMDS_KODE",$value['MBMDS_KODE'],true); 
						$exist = $this->db->get("MST_MINMAX_BRG_MEDIS")->row();


						$this->db->trans_begin();

						$this->db->set("MMBM_MINSTOK_BATCH_SERAP","TO_NUMBER('$MMBM_MINSTOK_BATCH_SERAP','fm999999999999D99', ' NLS_NUMERIC_CHARACTERS = ''.,''')",false);
						$this->db->set("MMBM_MAXSTOK_BATCH_SERAP","TO_NUMBER('$MMBM_MAXSTOK_BATCH_SERAP','fm999999999999D99', ' NLS_NUMERIC_CHARACTERS = ''.,''')",false);
						$this->db->set('MMBM_TGL_BATCH', "TO_DATE('".$tglbatch."', 'DD-MM-YYYY HH24:MI:SS')", FALSE);
						$this->db->set("MMBM_USER_BATCH",$userid);
						$this->db->set("MMBM_USERUPDATE",$userid);


						if($sourceMinMax=='serapan'){
							$this->db->set("MMBM_MINSTOK","TO_NUMBER('$MMBM_MINSTOK_BATCH_SERAP','fm999999999999D99', ' NLS_NUMERIC_CHARACTERS = ''.,''')",false);
							$this->db->set("MMBM_MAXSTOK","TO_NUMBER('$MMBM_MAXSTOK_BATCH_SERAP','fm999999999999D99', ' NLS_NUMERIC_CHARACTERS = ''.,''')",false);
						} else if (empty($exist->MMBM_ID)) {
							$this->db->set("MMBM_MINSTOK","TO_NUMBER('0.00','fm999999999999D99', ' NLS_NUMERIC_CHARACTERS = ''.,''')",false);
							$this->db->set("MMBM_MAXSTOK","TO_NUMBER('0.00','fm999999999999D99', ' NLS_NUMERIC_CHARACTERS = ''.,''')",false);
						}


						if(!empty($exist) && !empty($exist->MMBM_ID)){
							/*update*/
							$this->db->where("MST_UNIT_INST_MINS_KODE",$MST_UNIT_INST_MINS_KODE,true); 
							$this->db->where("MST_BR_MEDIS_MBMDS_KODE",$value['MBMDS_KODE'],true); 
							$this->db->update("MST_MINMAX_BRG_MEDIS"); 
						}else{	
							/*insert*/
							$this->db->set("MMBM_ID","SC_MST_MINMAX_BRG_MEDIS.NEXTVAL",false);
							$this->db->set("MST_UNIT_INST_MINS_KODE",$MST_UNIT_INST_MINS_KODE,true); 
							$this->db->set("MST_BR_MEDIS_MBMDS_KODE",$value['MBMDS_KODE'],true);
							$this->db->set("MMBM_LASTUPDATE","SYSDATE",false);
							$this->db->insert("MST_MINMAX_BRG_MEDIS");
						}

						if ($this->db->trans_status() === TRUE) {
							$this->db->trans_commit();
							
							$jumlahBatchSerapan++;
						} else {
							$this->db->trans_rollback();

						}
					}
				}
			}
		}
		
		
		// Proses batch min max APL by nanda
		$postdata = $this->input->post('ROWDATA', TRUE);
		$paramsAPL = array(
			'kode_unit_gudang' => $params['MST_UNIT_INST_MINS_KODE'],
			'jenis_barang' => !empty($postdata['jnsBarang']) ? $postdata['jnsBarang'] : null,
			'kode_kelompok' => !empty($postdata['kelompokbarang']) ? $postdata['kelompokbarang'] : null,
			'nama_barang' => !empty($postdata['nama_barang']) ? $postdata['nama_barang'] : null,
			'include_zero' => true,
			'gudang_tujuan' => null,
		);
		$dataAPL = $this->hitungMinMaxAPL($paramsAPL);
		if (!empty($dataAPL['data'])) {
			foreach ($dataAPL['data'] as $kapl => $vapl) {
				$MMBM_APL_MINSTOK = $vapl['MIN_STOCK'] ? $vapl['MIN_STOCK'] : 0;
				$MMBM_APL_MAXSTOK = $vapl['MAX_STOCK'] ? $vapl['MAX_STOCK'] : 0;
				$this->db->where("MST_UNIT_INST_MINS_KODE", $MST_UNIT_INST_MINS_KODE, true); 
				$this->db->where("MST_BR_MEDIS_MBMDS_KODE", $kapl, true); 
				$exist = $this->db->get("MST_MINMAX_BRG_MEDIS")->row();


				$this->db->trans_begin();
				$this->db->set("MMBM_MINSTOK_BATCH_APL", "TO_NUMBER($MMBM_APL_MINSTOK,'fm999999999999D99', ' NLS_NUMERIC_CHARACTERS = ''.,''')", false);
				$this->db->set("MMBM_MAXSTOK_BATCH_APL", "TO_NUMBER($MMBM_APL_MAXSTOK,'fm999999999999D99', ' NLS_NUMERIC_CHARACTERS = ''.,''')", false);
				$this->db->set('MMBM_STEP_BATCH_APL', json_encode($vapl['STEP_PERHITUNGAN']), TRUE);
				$this->db->set('MMBM_TGL_BATCH', "TO_DATE('".$tglbatch."', 'DD-MM-YYYY HH24:MI:SS')", FALSE);
				//$this->db->set("MMBM_TGL_BATCH","SYSDATE",false);
				$this->db->set("MMBM_USER_BATCH", $userid);
				$this->db->set("MMBM_USERUPDATE", $userid);
				$this->db->set("MMBM_LASTUPDATE","SYSDATE",false);

				// diaktifkan jika perhitungan APL otomatis mereplace input min dan max
				// if($sourceMinMax=='unit'){
				// 	$this->db->set("MMBM_MINSTOK","TO_NUMBER($MMBM_APL_MINSTOK, 'fm999999999999D99', ' NLS_NUMERIC_CHARACTERS = ''.,''')", false);
				// 	$this->db->set("MMBM_MAXSTOK","TO_NUMBER($MMBM_APL_MAXSTOK, 'fm999999999999D99', ' NLS_NUMERIC_CHARACTERS = ''.,''')", false);
				// }


				if(!empty($exist) && !empty($exist->MMBM_ID)){
					/*update*/
					$this->db->where("MMBM_ID",$exist->MMBM_ID,true); 
					$this->db->update("MST_MINMAX_BRG_MEDIS"); 
				}else{
					/*insert*/
					$this->db->set("MMBM_MINSTOK","0", false);
					$this->db->set("MMBM_MAXSTOK","0", false);
					$this->db->set("MMBM_ID","SC_MST_MINMAX_BRG_MEDIS.NEXTVAL",false);
					$this->db->set("MST_UNIT_INST_MINS_KODE",$MST_UNIT_INST_MINS_KODE,true); 
					$this->db->set("MST_BR_MEDIS_MBMDS_KODE",$kapl,true);
					$this->db->insert("MST_MINMAX_BRG_MEDIS");
				}
				if (isset($vapl['STEP_PERHITUNGAN']['METODE_STDEV'])) {
					$result['metode_stdev'] = $vapl['STEP_PERHITUNGAN']['METODE_STDEV'];
				}

				if ($this->db->trans_status() === TRUE) {
					$this->db->trans_commit();
					$jumlahBatchAPL++;
				} else {
					$this->db->trans_rollback();
				}
			}
		}

		$result['jumlahBatchSerapan'] = $jumlahBatchSerapan;
		$result['jumlahBatchUnit'] = $jumlahBatchUnit;
		$result['jumlahBatchAPL'] = $jumlahBatchAPL;
		return $result;
	}

	public function getSerapanBarang($params) {
		$res = array(
			'status' => 0,
			'msg' => '',
			'data' => array(),
			'params' => $params,
		);
		if (!empty($params['kode_unit_gudang']) || !empty($params['thn_bln']) || !empty($params['tahun'])) {
			
			if (empty($params['group_by_kelompok'])) {
				$this->db->select("MBM.MBMDS_KODE");
				$this->db->select("MBM.MBMDS_NAMA_DAGANG");
				$this->db->select("RGBM.RGBRGM_NAMA");
			}
			
			$this->db->select("RKBM.RKBRGM_KODE");
			$this->db->select("RKBM.RKBRGM_NAMA");
			
			$this->db->select("(NVL(DTAMBM.DTAMBM_JML, 0) * (CASE RJTF.RJTFAR_JENIS WHEN 'K' THEN 1 WHEN 'D' THEN -1 ELSE 0 END)) AS SERAPAN");

			$this->db->from('TRANS_ALL_MUTASI_BARANG_MEDIS TAMBM');


			$this->db->join('REF_JENIS_TRANS_FARMASI RJTF', " RJTF.RJTFAR_KODE = TAMBM.RF_JNS_TR_FRM_RJTFAR_KD AND RJTF.RJTFAR_ISAKTIF = '1' AND ((RJTF.RJTFAR_JENIS = 'K' AND RJTF.RJTFAR_KODE <> '15') OR (RJTF.RJTFAR_KODE = '07') OR (RJTF.RJTFAR_KODE = '25'))", 'inner');
			$this->db->join('DET_TRANS_ALL_MUTASI_BRG_MEDIS DTAMBM', 'DTAMBM.TR_AL_MTS_BR_MDS_TMBM_ID = TAMBM.TAMBM_ID AND DTAMBM.DTAMBM_ISBATAL = 0', 'inner');
			$this->db->join('MST_BARANG_MEDIS MBM', 'MBM.MBMDS_KODE = DTAMBM.MST_BR_MD_MBMDS_KODE', 'inner');
			$this->db->join("REF_KEL_BARANG_MEDIS RKBM", "RKBM.RKBRGM_KODE = MBM.REF_KEL_BRNG_MDS_RKBRGM_KODE AND RKBM.RKBRGM_ISAKTIF = 1", "left");

			if (empty($params['group_by_kelompok'])) {
				$this->db->join("MST_GENERIK_BARANG_MEDIS MGBM", "MGBM.MST_BARANG_MEDIS_MBMDS_KODE = MBM.MBMDS_KODE AND MGBM.MGBRGM_ISAKTIF = 1", "left");
				$this->db->join("REF_GENERIK_BARANG_MEDIS RGBM", "RGBM.RGBRGM_KODE = MGBM.REF_GNRK_BR_MEDIS_RGBRGM_KODE AND RGBM.RGBRGM_ISAKTIF = 1", "left");
			}

			if (!empty($params['nominal'])) {
				$this->db->select('NVL(CASE WHEN MTBM.MTRFBM_HARGA_ASET > 0 THEN MTBM.MTRFBM_HARGA_ASET ELSE MTBM.MTRFBM_HDASAR END,0) AS HARGA_SATUAN', FALSE);
				if (!empty($params['thn_bln'])) {
					$this->db->join('MST_TARIF_BARANG_MEDIS MTBM', "MTBM.MST_BARANG_MEDIS_MBMDS_KODE = MBM.MBMDS_KODE AND LAST_DAY(TO_DATE('".$params['thn_bln']."', 'YYYY_MM')) >= MTBM.MTRFBM_TGL_AWAL AND LAST_DAY(TO_DATE('".$params['thn_bln']."', 'YYYY_MM')) < MTBM.MTRFBM_TGL_AKHIR+1", 'left');
				} else if (!empty($params['tahun'])) {
					$this->db->join('MST_TARIF_BARANG_MEDIS MTBM', "MTBM.MST_BARANG_MEDIS_MBMDS_KODE = MBM.MBMDS_KODE AND TO_DATE('31-12-".$params['tahun']."', 'DD-MM-YYYY') >= MTBM.MTRFBM_TGL_AWAL AND TO_DATE('31-12-".$params['tahun']."', 'DD-MM-YYYY') < MTBM.MTRFBM_TGL_AKHIR+1", 'left');
				} else {
					$this->db->join('MST_TARIF_BARANG_MEDIS MTBM', 'MTBM.MST_BARANG_MEDIS_MBMDS_KODE = MBM.MBMDS_KODE AND TAMBM.TAMBM_TGL_TRANS >= MTBM.MTRFBM_TGL_AWAL AND TAMBM.TAMBM_TGL_TRANS < MTBM.MTRFBM_TGL_AKHIR+1', 'left');
				}
				
			}

			$this->db->where('TAMBM.TAMBM_ISBATAL', 0, TRUE);
			// $this->db->where('NVL(DTAMBM.DTAMBM_ISBATAL,0)', 0, TRUE);
			if (empty($params['is_gudang'])) {
				$this->db->where('TAMBM.MST_UN_INSSMB_MINS_KD', $params['kode_unit_gudang'], TRUE);
			}
			
			$set_jml_bln_serapan = 6;
			if (!empty($params['set_jml_bulan_serapan'])) {
				$set_jml_bln_serapan = $params['set_jml_bulan_serapan'];
				$date = new DateTime();
				$tgl_akhir = $date->format('Y/m/d');
				// $date->modify('-'.($params['set_jml_bulan_serapan']-1).' month');
				// $tgl_awal = $date->format('Y/m/01');
				$hari_serapan = $set_jml_bln_serapan * 30;
				$this->db->where("TAMBM.TAMBM_TGL_TRANS >= TO_DATE('$tgl_akhir', 'YYYY/MM/DD') + 1 - $hari_serapan", null);
				$this->db->where("TAMBM.TAMBM_TGL_TRANS < TO_DATE('$tgl_akhir', 'YYYY/MM/DD') + 1", null);
			} else if (!empty($params['thn_bln'])) { //  tahun bulan tertentu
				$this->db->where("TAMBM.TAMBM_TGL_TRANS >= TO_DATE('".$params['thn_bln']."', 'YYYY_MM')", null);
				$this->db->where("TAMBM.TAMBM_TGL_TRANS < LAST_DAY(TO_DATE('".$params['thn_bln']."', 'YYYY_MM')) + 1", null);
			} else if (!empty($params['tahun'])) {
				$this->db->where("TAMBM.TAMBM_TGL_TRANS >= TO_DATE('01-01-".$params['tahun']."', 'DD-MM-YYYY')", null);
				$this->db->where("TAMBM.TAMBM_TGL_TRANS < TO_DATE('31-12-".$params['tahun']."', 'DD-MM-YYYY') + 1", null);
			} else { // default serapan 90 hari
				$this->db->where("TAMBM.TAMBM_TGL_TRANS BETWEEN TRUNC(SYSDATE)-90 AND TRUNC(SYSDATE+1)", null);
			}

			// $this->db->group_by(' MBM.MBMDS_KODE,MBM.MBMDS_NAMA_DAGANG');
			// $this->db->group_by('RKBM.RKBRGM_NAMA', 'ASC');
			if (!empty($params['set_group_by_bulan'])) {
				$this->db->select("$set_jml_bln_serapan - FLOOR((TO_DATE('$tgl_akhir', 'YYYY/MM/DD') + 1 - TAMBM.TAMBM_TGL_TRANS) / 30) AS BLN_KE", FALSE);
				// $this->db->select("TO_CHAR(TAMBM.TAMBM_TGL_TRANS, 'YYYY-MM') AS THN_BLN", FALSE);
				// $this->db->group_by("TO_CHAR(TAMBM.TAMBM_TGL_TRANS, 'YYYY-MM')");
			}

			if (!empty($params['jenis_barang'])) {
				$this->db->where('MBM.REF_JNS_BM_RJBRGM_KODE', $params['jenis_barang'], TRUE);
			}

			if (!empty($params['kode_kelompok'])) {
				$this->db->where('RKBM.RKBRGM_KODE', $params['kode_kelompok'], TRUE);
			}

			if (!empty($params['nama_barang'])) {
				$this->db->like('LOWER(MBM.MBMDS_NAMA_DAGANG)', strtolower(trim($params['nama_barang'])), 'after');
			}
			$subQuery = $this->db->get_compiled_select();
			$this->db->_reset_select();

			if (!empty($params['group_by_kelompok'])) {
				// $this->db->select("RKBRGM_KODE");
				$this->db->group_by('RKBRGM_KODE');
				$this->db->order_by('RKBRGM_KODE', 'ASC');
				$this->db->order_by('RKBRGM_NAMA', 'ASC');
			} else if (!empty($params['group_by_generik'])) {
				$this->db->select("RGBRGM_NAMA AS NAMA_GENERIK");
				$this->db->group_by('RKBRGM_KODE, RGBRGM_NAMA');
				$this->db->order_by('RKBRGM_KODE', 'ASC');
				$this->db->order_by('RKBRGM_NAMA', 'ASC');
				$this->db->order_by('RGBRGM_NAMA', 'ASC');
			} else {
				$this->db->select("MBMDS_KODE");
				$this->db->select("MBMDS_NAMA_DAGANG");
				$this->db->select("RGBRGM_NAMA AS NAMA_GENERIK");
				$this->db->group_by('MBMDS_KODE,MBMDS_NAMA_DAGANG');
				$this->db->group_by('RKBRGM_KODE, RGBRGM_NAMA');
				$this->db->order_by('RKBRGM_KODE', 'ASC');
				$this->db->order_by('RKBRGM_NAMA', 'ASC');
				$this->db->order_by('MBMDS_NAMA_DAGANG', 'ASC');
			}


			$this->db->select("RKBRGM_KODE");
			$this->db->select("RKBRGM_NAMA");
			$this->db->select("SUM(SERAPAN) AS JML_SERAPAN");
			if (!empty($params['nominal'])) {
				$this->db->select("SUM(SERAPAN * HARGA_SATUAN) AS RPH_SERAPAN");
			}
			$this->db->from("($subQuery) T");

			$this->db->group_by('RKBRGM_NAMA');

			if (!empty($params['set_group_by_bulan'])) {
				$this->db->select("BLN_KE");
				$this->db->group_by("BLN_KE");
				$this->db->order_by('BLN_KE', 'ASC');
			}

			$query = $this->db->get();

			if ($query->num_rows() > 0) {
				$res['data'] = $query->result_array();
			} else {
				$res['msg'] = 'Tidak ada data ditemukan dengan filter ini.';
			}
			$res['status'] = 1;
		} else {
			$res['msg'] = 'Parameter kode unit gudang farmasi tidak valid!';
		}
		return $res;
	}

	public function hitungMinMaxAPL($params) {
		$res = array(
			'status' => 0,
			'msg' => '',
			'count_data' => 0,
			'data' => array(),
			'params' => $params,
		);

		$kode_unit_gudang = filter_var($params['kode_unit_gudang'], FILTER_SANITIZE_NUMBER_INT);

		$gudang = $this->get_by('SET_GUDANG_BARANG_MEDIS',"MST_UNIT_INSTALASI_MINS_KODE = '$kode_unit_gudang'", true);

		if (!empty($gudang)) {

			$params['set_jml_bulan_serapan'] = 6; // setting jumlah bulan serapan
			$params['set_group_by_bulan'] = 6; // setting jumlah bulan serapan

			$this->load->model('farmasi/farmasi_model');

			if (empty($gudang->SGBRGM_PARENT_GUDANG)) { // gudang
				$ordering_freq = 30;
				$params['is_gudang'] = true;
				$stokData = $this->farmasi_model->cariStokBarang(array(
					'stok_rs' => true,
				));
			} else {
				$ordering_freq = 7;
				$params['is_gudang'] = false;
				$stokData = $this->farmasi_model->cariStokBarang(array(
					'currentGudang' => $kode_unit_gudang,
				));
			}

			$current_stock = array(); // serapan 6 bulan terakhir
			if (!empty($stokData)) {
				foreach ($stokData as $row) {
					settype($row->STOK, 'float');
					$current_stock[$row->MBMDS_KODE] = $row->STOK;
				}
			}

			$stok_tujuan = array(); 
			if($params['gudang_tujuan']){
				$stokDataTujuan = $this->farmasi_model->cariStokBarang(array(
					'currentGudang' => $params['gudang_tujuan'],
				));
				if (!empty($stokDataTujuan)) {
					foreach ($stokDataTujuan as $row) {
						settype($row->STOK, 'float');
						$stok_tujuan[$row->MBMDS_KODE] = $row->STOK;
					}
				}
			}

			$bulan_serapan = array();
			$barang = array();
			for ($i=1; $i <= $params['set_jml_bulan_serapan']; $i++) { 
				array_push($bulan_serapan, $i);
			}
			// for ($i = $params['set_jml_bulan_serapan']-1; $i >= 1; $i--) {
			// 	array_push($bulan_serapan, date('Y-m', strtotime("-$i month", strtotime('first day this month'))));
			// 	array_push($bulan_serapan, date('Y-m', strtotime("-$i month", strtotime('first day this month'))));
			// }
			// array_push($bulan_serapan, date('Y-m', strtotime('first day this month')));
			$serapanData = $this->getSerapanBarang($params);
			
			if (!empty($serapanData['data'])) {
				$temp_kode_barang = '';
				foreach ($serapanData['data'] as $row) {
					if ($temp_kode_barang != $row['MBMDS_KODE']) {
						$temp_kode_barang = $row['MBMDS_KODE'];

						$this->db->join("REF_SATUAN_BARANG RSB", "RSB.RSBRG_KODE = MBM.REF_SATUAN_BARANG_RSBRG_KODE AND RSB.RSBRG_ISAKTIF = 1", "left");
						$this->db->join("REF_KEL_BARANG_MEDIS RKBM", "RKBM.RKBRGM_KODE = MBM.REF_KEL_BRNG_MDS_RKBRGM_KODE AND RKBM.RKBRGM_ISAKTIF = 1", "left");
						$this->db->join("REF_GOLONGAN_OBAT RGO", "RGO.RGOBT_KODE = MBM.REF_GOLONGAN_OBAT_RGOBT_KODE AND RGO.RGOBT_ISAKTIF = 1", "left");
						$this->db->join("MST_BARANG_MEDIS_PABRIK MBMP", "MBMP.MST_BARANG_MEDIS_MBMDS_KODE = MBM.MBMDS_KODE", "left");
						$this->db->join("MST_PABRIK MP", "MP.MPBRK_KODE = MBMP.MST_PABRIK_MPBRK_KODE", "left");
						$barang[$row['MBMDS_KODE']] = (array) $this->get_by('MST_BARANG_MEDIS MBM',"MBM.MBMDS_KODE = '".$row['MBMDS_KODE']."'", true);
						$barang[$row['MBMDS_KODE']]['NAMA_GENERIK'] = $row['NAMA_GENERIK'];

						foreach ($bulan_serapan as $b) {
							$serapan[$row['MBMDS_KODE']][$b] = 0;
						}
					}
					// $serapan[$row['MBMDS_KODE']][$row['THN_BLN']] = $row['JML_SERAPAN'];
					$serapan[$row['MBMDS_KODE']][$row['BLN_KE']] = $row['JML_SERAPAN'];
				}
			}

			$stdev = $avg = $original_doi = $consider_doi = $min_stock = $max_stock = $limit_order = $resultData = array();
			if (!empty($serapanData['data'])) {
				$method = 'helper';
				foreach ($serapan as $ks => $vs) {
					$arrVal = array_values($vs);
					if (function_exists('stats_standard_deviation')) {
						$stdev[$ks] = round(stats_standard_deviation($arrVal, true));
						$method = 'pecl';
					} else {
						$stdev[$ks] = round(fStdev($arrVal));
					}
					
					$avg[$ks] = array_sum($arrVal)/count($arrVal);
					if ($avg[$ks] > 0) {
						/* Rumus Permintaan Stok dari Satelit ke Gudang Farmasi

						{BLN} : Jumlah Bulan Serapan = 6
						{SERAPAN} : Jumlah Serapan Tiap Bulan selama {BLN} bulan
						{STDEV} : Standar Deviasi {SERAPAN} Bulan
						{RERATA} : Rata-rata serapan bulanan selama {BLN} bulan
						{ORIGINAL_DOI} : Original Statistik DOI = 30 x ( {STDEV} / {RERATA} )
						{FREQ} : Frekuensi order = 7 hari
						{CONSIDER_DOI} : Statistik DOI consider order memilih yang lebih besar antara {ORIGINAL_DOI} atau {FREQ}
						{STOCK} : Stock saat ini

						{MIN_STOK} : MIN STOCK = ( {RERATA} / 30 ) x {FREQ} 

						{MAX_STOCK} : MAX STOCK = ( {RERATA} / 30 ) x {CONSIDER_DOI} 

						{LIMIT_ORDER} : LIMIT ORDER = {MAX_STOCK} - {STOCK} + ( ( {RERATA} / 30 ) x {FREQ} )
						 */
						$original_doi[$ks] = (30 * ($stdev[$ks] / $avg[$ks]));
						$consider_doi[$ks] = max($ordering_freq, $original_doi[$ks]);
						$min_stock[$ks] = ceil( ($avg[$ks]/30) * $ordering_freq );
						$max_stock[$ks] = ceil( ($avg[$ks]/30) * $consider_doi[$ks] );
						$limit_order[$ks] = round($max_stock[$ks] - $current_stock[$ks] + (($avg[$ks] / 30) * $ordering_freq));
						$resultData[$ks] = array(
							'KODE_BARANG' => $ks,
							'NAMA_BARANG' => $barang[$ks]['MBMDS_NAMA_DAGANG'],
							'NAMA_GENERIK' => $barang[$ks]['NAMA_GENERIK'],
							'CURRENT_STOCK' => $current_stock[$ks],
							'STOK_TUJUAN' => $stok_tujuan[$ks],
							'MIN_STOCK' => $min_stock[$ks],
							'MAX_STOCK' => $max_stock[$ks],
							'LIMIT_ORDER' => $limit_order[$ks],
							'STEP_PERHITUNGAN' => array(
								'SERAPAN' => $vs,
								'STDEV' => $stdev[$ks],
								'AVG' => $avg[$ks],
								'ORIGINAL_DOI' => $original_doi[$ks],
								'CONSIDER_DOI' => $consider_doi[$ks],
								'MIN_STOCK' => $min_stock[$ks],
								'MAX_STOCK' => $max_stock[$ks],
								'LIMIT_ORDER' => $limit_order[$ks],
								'METODE_STDEV' => $method,
							),
							'DATA_BARANG' => $barang[$ks],
						);
					} else if (!empty($params['include_zero'])) {
						$resultData[$ks] = array(
							'KODE_BARANG' => $ks,
							'NAMA_BARANG' => $barang[$ks]['MBMDS_NAMA_DAGANG'],
							'NAMA_GENERIK' => $barang[$ks]['NAMA_GENERIK'],
							'CURRENT_STOCK' => $current_stock[$ks],
							'STOK_TUJUAN' => $stok_tujuan[$ks],
							'MIN_STOCK' => 0,
							'MAX_STOCK' => 0,
							'LIMIT_ORDER' => 0,
							'STEP_PERHITUNGAN' => array(
								'SERAPAN' => $vs,
								'STDEV' => $stdev[$ks],
								'AVG' => 0,
								'ORIGINAL_DOI' => 0,
								'CONSIDER_DOI' => 0,
								'MIN_STOCK' => 0,
								'MAX_STOCK' => 0,
								'LIMIT_ORDER' => 0,
							),
							'DATA_BARANG' => $barang[$ks],
						);
					}
				}
			}
			
			$res['count_data'] = count($resultData);
			$res['data'] = $resultData;
		} else {
			$res['msg'] = 'Kode gudang tidak valid!';
		}

		return $res;
	}
}