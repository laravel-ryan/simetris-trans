<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Mst_profile_rs extends My_Model
{
	public function __construct(){
		parent::__construct();
	}

	public function getProfileRs(){
		$this->db->select("MRS_ID,MRS_KODE,MRS_KODE_LAIN,MRS_NAMA,MRS_ALAMAT,MRS_KOTA,REF_KELURAHAN_RKL_KODE,MRS_TELP1,MRS_TELP2,MRS_FAX1,MRS_FAX2,MRS_EMAIL,MRS_WEBSITE,MRS_SK_RS,MRS_TGL_SKRS,MST_PEGAWAI_MPG_KODE,MRS_SK_DIR,MRS_TGL_SKDIR,REF_JENIS_RS_RJRS_KODE,REF_KELAS_RS_RKRS_KODE,MRS_JMLBED_VVIP,MRS_JMLBED_VIP,MRS_JMLBED_UTAMA,MRS_JMLBED_I,MRS_JMLBED_II,MRS_JMLBED_III,MRS_JML_SMF,MRS_JML_INSTALASI,MRS_FILE_LOGO,REF_PROPINSI_RPR_KODE, REF_KOTAKAB_RKO_KODE, MRS_LUAS_TANAH, MRS_LUAS_BANGUNAN,MRS_TELP_HUMAS, MRS_SK_OLEH,MRS_SK_SIFAT,MRS_SK_MASA_BERLAKU");
		if (defined('MRS_ID')) {
			$this->db->where("MRS_ID", MRS_ID);
		} else {
			$this->db->where("MRS_ID", 1);
		}

		$data = $this->db->get('MST_RS');
		return $data->row();
	}
	public function getProfileRsForCompare(){
		$this->db->select("MRS_KODE,MRS_KODE_LAIN,MRS_NAMA,MRS_ALAMAT,MRS_KOTA,REF_KELURAHAN_RKL_KODE,MRS_TELP1,MRS_TELP2,MRS_FAX1,MRS_FAX2,MRS_EMAIL,MRS_WEBSITE,MRS_SK_RS,MST_PEGAWAI_MPG_KODE,MRS_SK_DIR,REF_JENIS_RS_RJRS_KODE,REF_KELAS_RS_RKRS_KODE,MRS_JML_SMF,MRS_JML_INSTALASI,REF_PROPINSI_RPR_KODE, REF_KOTAKAB_RKO_KODE, MRS_LUAS_TANAH, MRS_LUAS_BANGUNAN,MRS_TELP_HUMAS, MRS_SK_OLEH,MRS_SK_SIFAT,MRS_SK_MASA_BERLAKU,TO_CHAR(MRS_TGL_SKDIR, 'DD-MM-YYYY') AS MRS_TGL_SKDIR,TO_CHAR(MRS_TGL_SKRS, 'DD-MM-YYYY') AS MRS_TGL_SKRS,MRS_FILE_LOGO");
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
		$this->db->select('RKL_KODE,RKL_NAMA');
        $this->db->from('REF_KELURAHAN');
        $this->db->where('LOWER(RKL_NAMA) LIKE', "%$key%");
        $this->db->order_by("RKL_NAMA", "ASC");
        $this->db->limit("20");
        return $this->db->get();
	}

	public function getSuggestPegawai($key)
	{

		$this->db->select('MPG_KODE,MPG_NAMA');
        $this->db->from('MST_PEGAWAI');
        $this->db->where('LOWER(MPG_NAMA) LIKE', "%$key%");
        $this->db->order_by("MPG_NAMA", "ASC");
        $this->db->limit("20");
        return $this->db->get();
	}

	public function getKelurahanByKode($kode)
	{
		$this->db->select('RKL_KODE,RKL_NAMA');
        $this->db->where('RKL_KODE', $kode);
        $data = $this->db->get('REF_KELURAHAN')->row();
        return $data;
	}

	public function getPegawaiByKode($kode)
	{
		$query = "SELECT MPG_KODE,MPG_NAMA FROM MST_PEGAWAI WHERE MPG_KODE = '$kode'";
        $data = $this->db->query($query)->row();
        return $data;
	}

	public function getKodeJenisRs()
	{
		$kodeRs = array();
		$this->db->select('RJRS_KODE,RJRS_NAMA');
		$result = $this->db->get('REF_JENIS_RS')->result();

		foreach($result as $row){
			$kodeRs[$row->RJRS_KODE] = $row->RJRS_NAMA;
		}

		return $kodeRs;
	}

	public function getKlasifikasiRs()
	{
		$klasRs = array();
		$this->db->select('RKRS_KODE,RKRS_NAMA');
		$result = $this->db->get('REF_KLASIFIKASI_RS')->result();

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
				if( in_array($field, array('MRS_TGL_SKRS','MRS_TGL_SKDIR')) ){
					$bool = false;
				}else{
					$bool = true;
				}
				$this->db->set($field,$value,$bool);
			}
			if (defined('MRS_ID')) {
				$this->db->where("MRS_ID", MRS_ID);
			} else {
				$this->db->where("MRS_ID", 1);
			}
			$update = $this->db->update('MST_RS');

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
		$query = $this->db->query("SELECT RPR_KODE, RPR_NAMA FROM REF_PROPINSI WHERE NVL(RPR_ISAKTIF,0) = 1 ORDER BY RPR_NAMA ASC");
		return $query;
	}

	public function getKota( $propinsiId = null )
	{
		$where = ( $propinsiId )? " AND REF_PROPINSI_RPR_KODE = '{$propinsiId}'" : "";
		$query = $this->db->query("SELECT RKO_KODE, RKO_NAMA, REF_PROPINSI_RPR_KODE FROM REF_KOTAKAB WHERE NVL(RKO_ISAKTIF,0) = 1 {$where} ORDER BY REF_PROPINSI_RPR_KODE, RKO_NAMA");
		return $query;
	}
	public function getRefJenisKamarKemkes(){
		$this->db->select('RJKK_KODE,RJKK_NAMA');
    $this->db->where('RJKK_ISAKTIF = 1');
    $data = $this->db->get('REF_JENIS_KAMAR_KEMKES')->result();
    return $data;
	}

	public function getRefJenisAkreditasi(){
		$this->db->select('RJARS_KODE,RJARS_NAMA');
    $data = $this->db->get('REF_JENIS_AKREDITASI_RS')->result();
    return $data;
	}
	public function getHistoryUbah(){
		$this->db->select('*');
		$this->db->order_by('TUMRS_LASTUPDATE DESC');
		$data = $this->db->get('TRANS_UBAH_MST_RS')->result();
		return $data;
	}
	public function getHistoryUbahDetail($id){
		if($id){
			$this->db->select('*');
			$this->db->where('TRANS_UBAH_MST_RS_TUMRS_ID', $id);
			$data = $this->db->get('DET_TRANS_UBAH_MST_RS')->result();
			return $data;
		}
		return false;
	}
	public function getMstRuangRS(){
		$this->db->select('MSR_KODE,MSR_NAMA,MSR_ISAKTIF');
		$this->db->where("REF_FUNGSI_RUANG_RFR_KODE IN (1,2)");
		$this->db->order_by('MSR_ISAKTIF DESC,MSR_NAMA ASC ');
		$data = $this->db->get('MST_RUANG')->result();
		return $data;
	}
	public function getMstRuang(){
		$this->db->select('*');
		$this->db->where("MSR_ISAKTIF ='1' ");
		$data = $this->db->get('MST_RUANG')->result();
		return $data;
	}

	public function getAkreditasiRS(){
		$this->db->select('MARS.MARS_ID AS ID');
		$this->db->select('MARS.REF_JENIS_AKREDI_RS_RJARS_KODE AS RJARS_KODE');
		$this->db->select('RJARS.RJARS_NAMA AS JENIS_AKREDITASI');
		$this->db->select('MARS.MARS_NAMA_AKREDITASI AS NAMA_AKREDITASI');
		$this->db->select("TO_CHAR(MARS.MARS_TAHUN, 'YYYY') AS TAHUN");
		$this->db->select("TO_CHAR(MARS.MARS_TGL_AWAL, 'DD-MM-YYYY') AS TGL_AWAL ");
		$this->db->select("TO_CHAR(MARS.MARS_TGL_AKHIR, 'DD-MM-YYYY') AS TGL_AKHIR");
		$this->db->select("TO_CHAR(MARS.MARS_TGL_AKHIR_SK_PENETAPAN, 'DD-MM-YYYY') AS TGL_AKHIR_SK_PENETAPAN");
		$this->db->select('MARS.MARS_NO_PENETAPAN AS NO_PENETAPAN');
		$this->db->select('MARS.MARS_STATUS_PENETAPAN AS STATUS_PENETAPAN');
		$this->db->select('MARS.MARS_FILE_AKREDITASI AS FILE_AKREDITASI ');
		$this->db->select("CASE WHEN MARS.MARS_STATUS_PENETAPAN = '1' THEN 'Penuh' WHEN MARS.MARS_STATUS_PENETAPAN = '2' THEN 'Bersyarat' ELSE 'Gagal' END STATUS  ");
		$this->db->join('REF_JENIS_AKREDITASI_RS RJARS', 'RJARS.RJARS_KODE = MARS.REF_JENIS_AKREDI_RS_RJARS_KODE', 'LEFT');
        $data = $this->db->get('MST_AKREDITASI_RS MARS');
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
