<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Mst_profile_rs extends My_Model
{
	public function __construct(){
		parent::__construct();
	}

	public function getProfileRs(){
		$this->db->select("mrs_id,
			mrs_kode,
			mrs_nama,
			mrs_alamat,
			mrs_telp1,
			mrs_telp2,
			mrs_fax1,
			mrs_fax2,
			mrs_email,
			mrs_website,
			mrs_sk_rs,
			mrs_tgl_skrs,
			mrs_nama_direktur,
			ref_jenis_rs_rjrs_kode,
			ref_kelas_rs_rkrs_kode,
			mrs_isaktif,
			mrs_lastupdate,
			mrs_userupdate,
			mrs_kota,
			mrs_kota_lain,
			mrs_file_logo,
			ref_propinsi_rpr_kode,
			ref_kotakab_rko_kode,
			ref_kelurahan_rkl_kode,
			TO_CHAR(mrs_tgl_skrs, 'DD-MM-YYYY') AS mrs_tgl_skrs_formatted", FALSE);
		if (defined('MRS_ID')) {
			$this->db->where("mrs_id", MRS_ID);
		} else {
			$this->db->where("mrs_id", 1);
		}

		$data = $this->db->get('mst_rs');
		return $data->row();
	}
	public function getProfileRsForCompare(){
		$this->db->select("MRS_KODE,
			MRS_NAMA,
			MRS_ALAMAT,
			MRS_TELP1,
			MRS_TELP2,
			MRS_FAX1,
			MRS_FAX2,
			MRS_EMAIL,
			MRS_WEBSITE,
			MRS_SK_RS,
			TO_CHAR(MRS_TGL_SKRS, 'DD-MM-YYYY') AS MRS_TGL_SKRS,
			MRS_NAMA_DIREKTUR,
			REF_JENIS_RS_RJRS_KODE,
			REF_KELAS_RS_RKRS_KODE,
			MRS_ISAKTIF,
			MRS_KOTA,
			MRS_KOTA_LAIN,
			MRS_FILE_LOGO,
			REF_PROPINSI_RPR_KODE,
			REF_KOTAKAB_RKO_KODE,
			REF_KELURAHAN_RKL_KODE", FALSE);
		if (defined('MRS_ID')) {
			$this->db->where("MRS_ID", MRS_ID);
		} else {
			$this->db->where("MRS_ID", 1);
		}

		$data = $this->db->get('MST_RS');
		return $data->result_array();
	}

	public function getSuggestKelurahan( $key )
	{
		$this->db->select('rkl_kode,rkl_nama');
        $this->db->from('ref_kelurahan');
        $this->db->where('lower(rkl_nama) like', "%$key%");
        $this->db->order_by("rkl_nama", "asc");
        $this->db->limit("20");
        return $this->db->get();
	}

	public function getSuggestPegawai($key)
	{

		$this->db->select('mpg_kode,mpg_nama');
        $this->db->from('mst_pegawai');
        $this->db->where('lower(mpg_nama) like', "%$key%");
        $this->db->order_by("mpg_nama", "asc");
        $this->db->limit("20");
        return $this->db->get();
	}

	public function getKelurahanByKode($kode)
	{
		$this->db->select('rkl_kode,rkl_nama,ref_kecamatan_rkc_kode');
        $this->db->where('rkl_kode', $kode);
        $data = $this->db->get('ref_kelurahan')->row();
        return $data;
	}

	public function getKecamatanByKode($kode)
	{
		$this->db->select('rkc_kode, rkc_nama, ref_kotakab_rko_kode');
		$this->db->where('rkc_kode', $kode);
		$data = $this->db->get('ref_kecamatan')->row();
		return $data;
	}

	public function getKecamatanByKota($kode)
	{
		$this->db->select('rkc_kode, rkc_nama');
		$this->db->from('ref_kecamatan');
		$this->db->where('ref_kotakab_rko_kode', $kode);
		$this->db->where("coalesce(rkc_isaktif,'0')", '1');
		$this->db->order_by('rkc_nama', 'asc');
		return $this->db->get();
	}

	public function getKelurahanByKecamatan($kode)
	{
		$this->db->select('rkl_kode, rkl_nama');
		$this->db->from('ref_kelurahan');
		$this->db->where('ref_kecamatan_rkc_kode', $kode);
		$this->db->order_by('rkl_nama', 'asc');
		return $this->db->get();
	}

	public function getPegawaiByKode($kode)
	{
		$this->db->select('mpg_kode,mpg_nama');
        $this->db->where('mpg_kode', $kode);
        $data = $this->db->get('mst_pegawai')->row();
        return $data;
	}

	public function getKodeJenisRs()
	{
		$kodeRs = array();
		$this->db->select('rjrs_kode,rjrs_nama');
		$result = $this->db->get('ref_jenis_rs')->result();

		foreach($result as $row){
			$kodeRs[$row->rjrs_kode] = $row->rjrs_nama;
		}

		return $kodeRs;
	}

	public function getKlasifikasiRs()
	{
		$klasRs = array();
		$this->db->select('rkrs_kode,rkrs_nama');
		$result = $this->db->get('ref_klasifikasi_rs')->result();

		foreach($result as $row){
			$klasRs[$row->RKRS_KODE] = $row->RKRS_NAMA;
		}

		return $klasRs;
	}

	public function updateProfileRumahSakit( $arr  )
	{
		if( $arr )
		{

			foreach((array)$arr as $field=>$value)
			{
				if( in_array($field, array('mrs_tgl_skrs','mrs_lastupdate')) && $value !== NULL ){
					$bool = false;
				}else{
					$bool = true;
				}
				$this->db->set($field,$value,$bool);
			}
			if (defined('MRS_ID')) {
				$this->db->where("mrs_id", MRS_ID);
			} else {
				$this->db->where("mrs_id", 1);
			}
			$update = $this->db->update('mst_rs');

			return $update;
		}
	}
	public function addLogTransUbahRS($dataUbah = array(), $skubah = array(), $dataDb = array()){
		$response = array(
			'sukses' => TRUE,
			'msg' => '',
			'id' => ''
		);
		$this->db->trans_begin();
		$newID = $this->ora_get_sequence('SC_TRANS_UBAH_MST_RS');
		$this->db->set('TUMRS_ID', 	$newID);
		$this->db->set('TUMRS_TGL_UBAH', 'SYSDATE', FALSE);
		if($skubah['TUMRS_TGL_SK_UBAH']){
				$this->db->set('TUMRS_TGL_SK_UBAH',$skubah['TUMRS_TGL_SK_UBAH'], FALSE);
		}
		if($skubah['TUMRS_SK_UBAH']){
			$this->db->set('TUMRS_SK_UBAH', $skubah['TUMRS_SK_UBAH']);
		}
		if($skubah['TUMRS_KET_SK_UBAH']){
			$this->db->set('TUMRS_KET_SK_UBAH', $skubah['TUMRS_KET_SK_UBAH']);
		}
		if($skubah['TUMRS_FILE_SK_UBAH']){
			$this->db->set('TUMRS_FILE_SK_UBAH', $skubah['TUMRS_FILE_SK_UBAH']);
		}

		$this->db->set('TUMRS_LASTUPDATE', 'SYSDATE', FALSE);
		$this->db->set('TUMRS_USERUPDATE', $this->session->userdata('userid'), FALSE);

		$this->db->insert('TRANS_UBAH_MST_RS');
		$this->db->trans_complete();
		if ($this->db->trans_status() === TRUE) {
			$this->db->trans_commit();
			if($skubah['purename']){
				//upload file baru
				$res_upload = $this->uploadFileFunc($skubah['purename'], 'upload_file_master_sk_ubah_rs');
				if ($res_upload['status'] == 0) {
						$response['upload_file_ubah_rs']='gagal';
				}
			}

			// SELECT  FROM DUAL;
			$this->db->select('SC_TRANS_UBAH_MST_RS.NEXTVAL as KODE');
			$this->db->from('DUAL');
			$row = $this->db->get()->row();
			$trans_ubah_id =  intval($row->KODE)-1;
			// INSERT TRANS_HIST_UBAH_PEGAWAI
			foreach ($dataUbah as $key => $value) {
				$field = $key;
				if ($field) {
					$newID2 = $this->ora_get_sequence('SC_DET_TRANS_UBAH_MST_RS');
					// insert after save data to TRANS_UBAH_MST_RS
					$sql = "INSERT INTO DET_TRANS_UBAH_MST_RS(
						DTUMRS_ID,
						TRANS_UBAH_MST_RS_TUMRS_ID,
						DTUMRS_FIELD,
						DTUMRS_OLD_VALUE,
						DTUMRS_NEW_VALUE,
						DTUMRS_LASTUPDATE,
						DTUMRS_USERUPDATE
						) VALUES (
						" . $newID2 . ",
						" . $trans_ubah_id . ",
						'" . $field . "',
						'" . str_replace("'", "''", !empty($dataDb[$key]) ? $dataDb[$key] : '-') . "',
						'" . str_replace("'", "''", !empty($value) ? $value : '-') . "',
						SYSDATE,
						" . $this->session->userdata('userid') . "
							)";
					$this->db->query($sql);
				}
			}
			$response['msg'] = 'Data berhasil disimpan/diubah';
		} else {
			$this->db->trans_rollback();
			$response['sukses'] = FALSE;
			$response['msg'] = 'Data gagal disimpan/diubah';
		}
		return $response;

	}

	public function getPropinsi()
	{
		$query = $this->db->query("select rpr_kode, rpr_nama from ref_propinsi where coalesce(rpr_isaktif,'0') = '1' order by rpr_nama asc");
		return $query;
	}

	public function getKota( $propinsiId = null )
	{
		$where = ( $propinsiId )? " and ref_propinsi_rpr_kode = '{$propinsiId}'" : "";
		$query = $this->db->query("SELECT rko_kode, rko_nama, ref_propinsi_rpr_kode FROM ref_kotakab WHERE coalesce(rko_isaktif,'0') = '1' {$where} ORDER BY ref_propinsi_rpr_kode, rko_nama");
		return $query;
	}
	public function getRefJenisKamarKemkes(){
		$this->db->select('rjkk_kode,rjkk_nama');
    $this->db->where("coalesce(rjkk_isaktif,'0') = '1'");
    $data = $this->db->get('ref_jenis_kamar_kemkes')->result();
    return $data;
	}

	public function getRefJenisAkreditasi(){
		$this->db->select('rjars_kode,rjars_nama');
    $this->db->where("coalesce(rjars_isaktif,'0') = '1'");
    $data = $this->db->get('ref_jenis_akreditasi_rs')->result();
    return $data;
	}
	public function getHistoryUbah(){
		$this->db->select('*');
		$this->db->order_by('tumrs_lastupdate DESC');
		$data = $this->db->get('trans_ubah_mst_rs')->result();
		return $data;
	}
	public function getHistoryUbahDetail($id){
		if($id){
			$this->db->select('*');
			$this->db->where('trans_ubah_mst_rs_tumrs_id', $id);
			$data = $this->db->get('det_trans_ubah_mst_rs')->result();
			return $data;
		}
		return false;
	}
	public function getMstRuangRS(){
		$this->db->select('msr_kode,msr_nama,msr_isaktif');
		$this->db->where("ref_fungsi_ruang_rfr_kode IN (1,2)");
		$this->db->order_by('msr_isaktif DESC,msr_nama ASC ');
		$data = $this->db->get('mst_ruang')->result();
		return $data;
	}
	public function getMstRuang(){
		$this->db->select('*');
		$this->db->where("msr_isaktif ='1' ");
		$data = $this->db->get('mst_ruang')->result();
		return $data;
	}

	public function getAkreditasiRS(){
		$this->db->select('mars.mars_id AS ID');
		$this->db->select('mars.ref_jenis_akredi_rs_rjars_kode AS RJARS_KODE');
		$this->db->select('rjars.rjars_nama AS JENIS_AKREDITASI');
		$this->db->select('mars.mars_nama_akreditasi AS NAMA_AKREDITASI');
		$this->db->select("TO_CHAR(mars.mars_tahun, 'YYYY') AS TAHUN");
		$this->db->select("TO_CHAR(mars.mars_tgl_awal, 'DD-MM-YYYY') AS TGL_AWAL ");
		$this->db->select("TO_CHAR(mars.mars_tgl_akhir, 'DD-MM-YYYY') AS TGL_AKHIR");
		$this->db->select("TO_CHAR(mars.mars_tgl_akhir_sk_penetapan, 'DD-MM-YYYY') AS TGL_AKHIR_SK_PENETAPAN");
		$this->db->select('mars.mars_no_penetapan AS NO_PENETAPAN');
		$this->db->select('mars.mars_status_penetapan AS STATUS_PENETAPAN');
		$this->db->select('mars.mars_file_akreditasi AS FILE_AKREDITASI ');
		$this->db->select("CASE WHEN mars.mars_status_penetapan = '1' THEN 'Penuh' WHEN mars.mars_status_penetapan = '2' THEN 'Bersyarat' ELSE 'Gagal' END STATUS  ");
		$this->db->join('ref_jenis_akreditasi_rs rjars', 'rjars.rjars_kode = mars.ref_jenis_akredi_rs_rjars_kode', 'LEFT');
        $data = $this->db->get('mst_akreditasi_rs mars');
        return $data->result();
	}
	public function getSKTempatTidurRS(){
		$this->db->distinct();
		$this->db->select("MSKTRS_FILE_SK, MSKTRS_KET_SK, MSKTRS_NO_SK, TO_CHAR(MSKTRS_TGL_SK, 'DD-MM-YYYY') AS MSKTRS_TGL_SK, MSKTRS_ISAKTIF");
		$this->db->select("CASE WHEN MSKTRS_ISAKTIF = 1 THEN 'AKTIF' ELSE 'TIDAK AKTIF' END STATUS");
        $data = $this->db->get('MST_SK_TEMPAT_TIDUR_RS ');
        return $data->result();
	}
	public function getTempatTidurRS($data = array()){
		if($data){
			if($data['sk']){
				$this->db->where('MSKTRS_NO_SK', $data['sk']);
			}
			$this->db->select('MSTTRS.MSKTRS_ID, MSTTRS.MSKTRS_NO_SK, MSTTRS.REF_JNS_KMR_KEMK_RJKK_KODE,MSTTRS.MSKTRS_JML_TT, RJKK.RJKK_NAMA ');
			$this->db->join('REF_JENIS_KAMAR_KEMKES RJKK', 'RJKK.RJKK_KODE = MSTTRS.REF_JNS_KMR_KEMK_RJKK_KODE', 'LEFT');
	        $data = $this->db->get('MST_SK_TEMPAT_TIDUR_RS MSTTRS');
	        return $data->result();
		}else{
			return FALSE;
		}
	
	}
	public function getDetailTempatTidurRS($data = array()){
		if($data){
			if($data['sk']){
				$this->db->where('MSTTRS.MSKTRS_NO_SK', $data['sk']);
			}
			$this->db->select('DSKTTRS.DMSKTRS_ID, DSKTTRS.MST_SK_TEMPAT_TDR_RS_MSKTRS_ID, DSKTTRS.MST_RUANG_MSR_KODE,DSKTTRS.DMSKTRS_JML_TT, DSKTTRS.DMSKTRS_ISAKTIF ');
			$this->db->join('MST_SK_TEMPAT_TIDUR_RS MSTTRS', 'MSTTRS.MSKTRS_ID = DSKTTRS.MST_SK_TEMPAT_TDR_RS_MSKTRS_ID', 'LEFT');
	        $data = $this->db->get('DET_MST_SK_TEMPAT_TIDUR_RS DSKTTRS');
	        return $data->result();
        }else{
			return FALSE;
		}
	}
	public function saveAkreditasiRS($data = array()){
		$response = array(
			'sukses' => TRUE,
			'msg' => '',
			'delete_file_lama'=>'sukses',
			'upload_file'=>'sukses',
			'id' => ''
		);
		$this->db->trans_begin();
		if($data){
			//declaration
			$idAkreditasi = !empty($data['idAkreditasi']) ? $data['idAkreditasi'] : NULL;
			$jenisAkreditasi =  !empty($data['jenisAkreditasi']) ? $data['jenisAkreditasi'] : NULL;
			$namaAkreditasi = !empty($data['namaAkreditasi']) ? $data['namaAkreditasi'] : '';
			$tahunAkreditasi = !empty($data['tahunAkreditasi']) ? $data['tahunAkreditasi'] : '';
			$tglAwalAkreditasi = !empty($data['tglAwalAkreditasi']) ? $data['tglAwalAkreditasi'] : '';
			$tglAkhirAkreditasi = !empty($data['tglAkhirAkreditasi']) ? $data['tglAkhirAkreditasi'] : '';
			$noPenetapan = $data['noPenetapan'];
			$statusPenetapan = $data['statusPenetapan'];
			$tglAkhirPenetapan = $data['tglAkhirPenetapan'];
			$filename = NULL;
			if(!empty($_FILES['fileAkreditasi']['name'])){
				$path  = $_FILES['fileAkreditasi']['name'];
				$cleanpath = str_replace(' ', '', $path);
				$ext = pathinfo($cleanpath, PATHINFO_EXTENSION);
				$purename = str_replace( ".".$ext,"",$cleanpath).'_'. date('Ymd');
				$filename =  $purename.'.'.$ext;
				//hapus file lama
				$response['oldFileAkreditasi'] = $data['oldFileAkreditasi'];
				if($data['oldFileAkreditasi']){
					$res_del=$this->deleteFileFunc($data['oldFileAkreditasi'], 'upload_file_master_akreditasi_rs');
					if ($res_del['status'] == 0) {
						$response['delete_file_lama'] = 'gagal';
					}
				}
				//upload file baru
				$res_upload = $this->uploadFileFunc($purename, 'upload_file_master_akreditasi_rs');
					if ($res_upload['status'] == 0) {
						$response['upload_file']='gagal';
					}
			}else{
				if($data['oldFileAkreditasi']){
					$filename =  $data['oldFileAkreditasi'];
				}
			}
			//set to value
			$this->db->set('REF_JENIS_AKREDI_RS_RJARS_KODE', $jenisAkreditasi);
			$this->db->set('MARS_NAMA_AKREDITASI', $namaAkreditasi);
			$this->db->set('MARS_TAHUN',"TO_DATE('01-01-" .$tahunAkreditasi. "', 'DD-MM-YYYY HH24:MI:SS')", FALSE);
			$this->db->set('MARS_TGL_AWAL',"TO_DATE('" .$tglAwalAkreditasi. "', 'DD-MM-YYYY HH24:MI:SS')", FALSE);
			$this->db->set('MARS_TGL_AKHIR', "TO_DATE('" .$tglAkhirAkreditasi. "', 'DD-MM-YYYY HH24:MI:SS')", FALSE);
			$this->db->set('MARS_NO_PENETAPAN', $noPenetapan);
			$this->db->set('MARS_STATUS_PENETAPAN', $statusPenetapan);
			$this->db->set('MARS_TGL_AKHIR_SK_PENETAPAN',"TO_DATE('" .$tglAkhirPenetapan. "', 'DD-MM-YYYY HH24:MI:SS')", FALSE);


			if($filename){
				$this->db->set('MARS_FILE_AKREDITASI',  $filename);
			}
			$this->db->set('MARS_LASTUPDATE', 'SYSDATE',FALSE);
			$this->db->set('MARS_USERUPDATE', $this->session->userdata('userid'));

			if($idAkreditasi){
				//update
				$this->db->where('MARS_ID', $idAkreditasi);
				$this->db->update('MST_AKREDITASI_RS');

			}else{
				//insert
				$newID = $this->ora_get_sequence('SC_MST_AKREDITASI_RS');
				$this->db->set('MARS_INSERTDATE', 'SYSDATE', FALSE);
				$this->db->set('MARS_USERINSERT', $this->session->userdata('userid'));
				$this->db->set('MARS_ID',$newID );
				$this->db->insert('MST_AKREDITASI_RS');

			}

		}
		$this->db->trans_complete();
		if ($this->db->trans_status() === TRUE) {
			$this->db->trans_commit();
			$response['msg'] = 'Data berhasil disimpan/diubah';
		} else {
			$this->db->trans_rollback();
			$response['sukses'] = FALSE;
			$response['msg'] = 'Data gagal disimpan/diubah';
		}
		return $response;
	}
	public function saveSKRuanganRS($data = array()){
		$response = array(
			'sukses' => TRUE,
			'msg' => '',
			'id' => ''
		);
		$this->db->trans_begin();
		//upload file
		$filename = NULL;
		if(!empty($_FILES['fileSKRuang']['name'])){
				$path  = $_FILES['fileSKRuang']['name'];
				$cleanpath = str_replace(' ', '', $path);
				$ext = pathinfo($cleanpath, PATHINFO_EXTENSION);
				$purename = str_replace( ".".$ext,"",$cleanpath).'_'. date('Ymd');
				$filename =  $purename.'.'.$ext;
				//hapus file lama
				$response['oldfileSKRuang'] = $data['oldfileSKRuang'];
				if($data['oldfileSKRuang']){
					$res_del = $this->deleteFileFunc($data['oldfileSKRuang'], 'upload_file_master_sk_ruang_rs');
					if ($res_del['status'] == 0) {
						 $response['delete_file_lama'] = 'gagal';
					}
				}
				//upload file baru
				$res_upload = $this->uploadFileFunc($purename, 'upload_file_master_sk_ruang_rs');
				if ($res_upload['status'] == 0) {
					$response['upload_file']='gagal';
				}
		}else{
			if($data['oldfileSKRuang']){
				$filename =  $data['oldfileSKRuang'];
			}
		}
		if(!empty($data['indexItem'])){
			foreach($data['indexItem'] as $value)
			{

				$noSKRuang =  !empty($data['noSKRuang']) ? $data['noSKRuang'] : NULL;
				$tglSKRuang = !empty($data['tglSKRuang']) ? $data['tglSKRuang'] : '';
				$fileSKRuang = !empty($_FILES['fileSKRuang']['name']) ? $_FILES['fileSKRuang']['name'] : '';
				$ketSKRuang = !empty($data['ketSKRuang']) ? $data['ketSKRuang'] : '';
				$statusSKRuang = !empty($data['statusSKRuang']) ? $data['statusSKRuang'] : 1;

				$idSKRuang = !empty($data['idSKRuang'][$value]) ? $data['idSKRuang'][$value] : NULL;
				$jenisKamar = !empty($data['jenisKamar'][$value]) ? $data['jenisKamar'][$value] : '';
				$jumlahKamar = !empty($data['jumlahKamar'][$value]) ? $data['jumlahKamar'][$value] : '0';
				$isBatal = !empty($data['isBatal'][$value]) ? $data['isBatal'][$value] : '0';
				$indexItem =  !empty($data['indexItem'][$value]) ? $data['indexItem'][$value] : NULL;
				$this->db->set('MSKTRS_NO_SK', $noSKRuang);
				$this->db->set('MSKTRS_TGL_SK',"TO_DATE('" .$tglSKRuang. "', 'DD-MM-YYYY HH24:MI:SS')", FALSE);
				$this->db->set('MSKTRS_ISAKTIF', $statusSKRuang);
				if($filename){
						$this->db->set('MSKTRS_FILE_SK', $filename);
				}

				$this->db->set('MSKTRS_KET_SK', $ketSKRuang);
				$this->db->set('REF_JNS_KMR_KEMK_RJKK_KODE', $jenisKamar);
				$this->db->set('MSKTRS_JML_TT', $jumlahKamar);
				$this->db->set('MSKTRS_LASTUPDATE', 'SYSDATE',FALSE);
				$this->db->set('MSKTRS_USERUPDATE', $this->session->userdata('userid'));
				if($idSKRuang){					
					if($isBatal === '0'){
						//update
						$this->db->where('MSKTRS_ID', $idSKRuang);
						$this->db->update('MST_SK_TEMPAT_TIDUR_RS');
					}else{
						//delete
						$this->db->delete('DET_MST_SK_TEMPAT_TIDUR_RS', array('MST_SK_TEMPAT_TDR_RS_MSKTRS_ID'=>$idSKRuang));
						$this->db->delete('MST_SK_TEMPAT_TIDUR_RS', array('MSKTRS_ID'=>$idSKRuang));
					}
				}else{
					//insert
					if($isBatal === '0'){
						$newID = $this->ora_get_sequence('SC_MST_SK_TEMPAT_TIDUR_RS');
						$this->db->set('MSKTRS_ID',$newID );
						$this->db->insert('MST_SK_TEMPAT_TIDUR_RS');
						
					}

				}
			}
		}

		$this->db->trans_complete();
		if ($this->db->trans_status() === TRUE) {
			$this->db->trans_commit();
			$response['msg'] = 'Data berhasil disimpan/diubah';
		} else {
			$this->db->trans_rollback();
			$response['sukses'] = FALSE;
			$response['msg'] = 'Data gagal disimpan/diubah';
		}
		return $response;
	}
	public function saveDetRuangTT($data = array()){
		$response = array(
			'sukses' => TRUE,
			'msg' => '',
			'id' => ''
		);
		$this->db->trans_begin();
		$idSKRuang = !empty($data['idSKRuang']) ? $data['idSKRuang'] : NULL;
		$total = 0;
		if(!empty($data['idxItm'])){			
			if($idSKRuang){
				foreach($data['idxItm'] as $v){
					$jumlahTT = !empty($data['jumlahTT'][$v]) ? $data['jumlahTT'][$v] : '0';
					$idRuang = !empty($data['idTempatTidur'][$v]) ? $data['idTempatTidur'][$v] : '';
					$idTrxDetTT = !empty($data['idTrxDet'][$v]) ? $data['idTrxDet'][$v] : '';
					$ttNonAktif = !empty($data['ttNonAktif'][$v]) ? $data['ttNonAktif'][$v] : '0';
				
						$this->db->set('MST_SK_TEMPAT_TDR_RS_MSKTRS_ID', $idSKRuang);
						$this->db->set('MST_RUANG_MSR_KODE', $idRuang);
						$this->db->set('DMSKTRS_JML_TT', $jumlahTT);

						$this->db->set('DMSKTRS_LASTUPDATE', 'SYSDATE',FALSE);
						$this->db->set('DMSKTRS_USERUPDATE', $this->session->userdata('userid'));

						if($idTrxDetTT){
							if($ttNonAktif !== '0'){
								//update
								$total = $total + (int)$jumlahTT;
								$this->db->where('DMSKTRS_ID', $idTrxDetTT);
								$this->db->update('DET_MST_SK_TEMPAT_TIDUR_RS');
							}

						}else{
							//insert
							if(( $jumlahTT !== '0') && ($ttNonAktif !=='0')){
								$total = $total + (int)$jumlahTT;
								$newidDetSKTempTidur = $this->ora_get_sequence('SC_DET_MST_SK_TEMPAT_TIDUR_RS');
								$this->db->set('DMSKTRS_ID',$newidDetSKTempTidur );
								$this->db->insert('DET_MST_SK_TEMPAT_TIDUR_RS');
							}
						}					
				}

			}
		
		}
		$this->db->trans_complete();

		if ($this->db->trans_status() === TRUE) {
			$this->db->trans_commit();
			$sql = "UPDATE MST_SK_TEMPAT_TIDUR_RS SET MSKTRS_LASTUPDATE = SYSDATE, MSKTRS_USERUPDATE = ".$this->session->userdata('userid').",MSKTRS_JML_TT = ".$total." WHERE MSKTRS_ID = ".$idSKRuang."";
			$this->db->query($sql);
			$response['msg'] = 'Data berhasil disimpan/diubah';
		} else {
			$this->db->trans_rollback();
			$response['sukses'] = FALSE;
			$response['msg'] = 'Data gagal disimpan/diubah';
		}
		return $response;

	}
	public function deleteFileFunc($filePath, $nama_fungsi) {
	    $serverSetting = $this->loadServerFileSharing(array('nama_fungsi' => $nama_fungsi));

	    if ($serverSetting == NULL) {
	        $res['status'] = 0;
	        $res['msg'] = 'Gagal menyimpan data! Silahkan hubungi administrator.1';
	        $res['exc'] = 'Setting server tidak ada';
	        return $res;
	    } else {
	        $dataServer = $serverSetting->row();
	        $ip = $dataServer->LOKASI_SERVER;
	        $user = $dataServer->USERNAME;
	        $pass = $dataServer->PASSWORD;
	        $port = $dataServer->PORT;
	    }

	    $connection = @ftp_connect($ip, $port);
	    if (!$connection) {
	        $res['status'] = 0;
	        $res['msg'] = 'Gagal menghapus data! Silahkan hubungi administrator.2';
	        $res['exc'] = "Connection attempt failed!";
	    } else {
	        $login = @ftp_login($connection, $user, $pass);
	        if (!$login) {
	            $res['status'] = 0;
	            $res['msg'] = 'Gagal menghapus data! Silahkan hubungi administrator.3';
	            $res['exc'] = "Login attempt failed!";
	        } else {
	            if (@ftp_delete($connection, $dataServer->FOLDER.'/'.$filePath)) {
	                $res['status'] = 1;
	                $res['msg'] = 'Berhasil menghapus data.';
	            } else {
	                $res['status'] = 0;
	                $res['msg'] = 'Gagal menghapus data! Silahkan hubungi administrator.4';
	                $res['exc'] = "Delete attempt failed!";
	            }
	            @ftp_close($connection);
	        }
	    }

	    return $res;
  	}
  	public function uploadFileFunc($inputNama, $nama_fungsi) {
	    $userid = $this->session->userdata('userid');
	    $serverSetting = $this->loadServerFileSharing(
	        array(
	            'nama_fungsi' => $nama_fungsi
	        )
	    );

	    if ($serverSetting == NULL) {
	        $res['status'] = 0;
	        $res['msg'] = 'Gagal menyimpan data! Silahkan hubungi administrator.';
	        $res['exc'] = 'Setting server tidak ada';
	        return $res;
	    } else {
	        $dataServer = $serverSetting->row();
	        $ip = $dataServer->LOKASI_SERVER;
	        $user = $dataServer->USERNAME;
	        $pass = $dataServer->PASSWORD;
	        $port = $dataServer->PORT;
	        $filePath = $dataServer->FOLDER;
	    }
	    $files = array_values($_FILES)[0];
	    $fileSource = $files['tmp_name'];
	    $extFileArr = explode('.', $files['name']);
	    $extFile = (count($extFileArr) > 0) ? $extFileArr[count($extFileArr)-1] : 'txt';
	    $fileName = $inputNama . '.' . $extFile;
	    $res['extFile'] = '.' . $extFile;
	    $res['filePath'] = $fileName;

	    $sendFTP = sendToFTP($ip, $user, $pass, $port, $filePath, $fileName, $fileSource, FALSE, FALSE, FALSE);
	    if ($sendFTP['status'] == FALSE) {
	        $res['status'] = 1;
	        $res['msg'] = 'Gagal menyimpan data! Silahkan hubungi administrator.';
	        $res['exc'] = $sendFTP['message'];
	    } else {
	        $res['status'] = 1;
	        $res['msg'] = 'Berhasil menyimpan data.';
	    }
	    return $res;
  	}

 	public function loadServerFileSharing($param = array()) {
	    $where = "";
	    if (!empty($param['nama_fungsi'])) {
	        $where .= " AND SFHS.SFSSERV_NAMA_FUNGSI = '" . $param['nama_fungsi'] . "' ";
	    }

	    $query = $this->db->query("
	        SELECT SFHS.SFSSERV_KODE AS KODE_TRANS
            ,SFHS.SFSSERV_NAMA_FUNGSI AS NAMA_FUNGSI
            ,SFHS.SFSSERV_LOKASI_SERVER AS LOKASI_SERVER
            ,SFHS.SFSSERV_LOKASI_LOKAL AS LOKASI_LOKAL
            ,SFHS.SFSSERV_USERNAME AS USERNAME
            ,SFHS.SFSSERV_PASSWORD AS PASSWORD
            ,NVL(SFHS.SFSSERV_ISAKTIF, '0') AS IS_AKTIF
            ,TO_CHAR(SFHS.SFSSERV_LASTUPDATE, 'DD-MM-YYYY HH24:MI:SS') AS TGL_UPDATE
            ,SFHS.SFSSERV_USERUPDATE AS USER_UPDATE
            ,SFHS.SFSSERV_FOLDER AS FOLDER
            ,SFHS.SFSSERV_PORT AS PORT
            ,SFHS.MST_VENDOR_APP_MVA_KODE AS KODE_VENDOR
	        FROM SET_FILE_SHARING_SERVER SFHS
	        WHERE NVL(SFHS.SFSSERV_ISAKTIF, '0') = '1'
	        " . $where . "
	    ");

	    if ($query->num_rows() > 0) {
	        return $query;
	    } else {
	        return FALSE;
	    }
  	}

}
