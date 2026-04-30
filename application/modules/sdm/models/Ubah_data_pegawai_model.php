<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Ubah_data_pegawai_model extends MY_Model {

	public function __construct() {
		parent::__construct();
		$this->load->helper('application_helper');

		$this->db = $this->load->database('sdm', true);
	}

	function arrMapMstPegawai($key) {
		$arr = array(
			'jenisTenaga' => 'MPG_TIPE_PEGAWAI',
			'handKey' => 'MPG_HANDKEY',
			'gelarDepan' => 'MPG_GELAR_DEPAN',
			'gelarBelakang' => 'MPG_GELAR_BELAKANG',
			'namaLengkap' => 'MPG_NAMA',
			'namaPanggilan' => 'MPG_NICK',
			'nip' => 'MPG_NIP',
			'noKtp' => 'MPG_NOKTP',
			'noAsuransiKesehatan' => 'MPG_NOASKES',
			'alamatSekarang' => 'MPG_ALAMAT',
			'kodePos' => 'MPG_KODEPOS',
			'jenisKelamin' => 'MPG_JK',
			'tinggiBadan' => 'MPG_TINGGI',
			'beratBadan' => 'MPG_BERAT',
			'noTelp' => 'MPG_NO_TELP',
			'noHp' => 'MPG_HP',
			'noHp2' => 'MPG_HP2',
			'email' => 'MPG_EMAIL',
			'foto' => 'MPG_FOTO',
			'isAktif' => 'MPG_ISAKTIF',
			'lastUpdate' => 'MPG_LASTUPDATE', // DATE
			'userUpdate' => 'MPG_USERUPDATE',
			'kelurahan' => 'REF_KELURAHAN_RKL_KODE',
			'agama' => 'REF_AGAMA_RAG_KODE',
			'statusPerkawinan' => 'REF_MARITAL_RMA_KODE',
			'golonganDarah' => 'REF_GOLDAR_RGD_KODE',
			'isVerif' => 'MPG_IS_VERIF',
			'jenisFasilitasPegawai' => 'REF_JENIS_PEGAWAI_RJPG_KODE',
			'tempatLahir' => 'MPG_TMP_LAHIR',
			'tanggalLahir' => 'MPG_TGL_LAHIR', // DATE
			'isWna' => 'MPS_IS_WNA',
			'negara' => 'REF_NEGARA_RNE_KODE',
			'rt' => 'MPG_RT',
			'rw' => 'MPG_RW',
			'propinsi' => 'REF_PROPINSI_RPR_KODE',
			'kabupaten' => 'REF_KOTAKAB_RKO_KODE',
			'kecamatan' => 'REF_KECAMATAN_RKC_KODE',
			'hobi' => 'MPG_HOBI',
			'bentukRambut' => 'REF_BENTUK_RBT_RBR_KODE',
			'bentukMuka' => 'REF_BENTUK_MUKA_RBM_KODE',
			'warnaKulit' => 'REF_WARNA_KULIT_RWK_KODE',
			'ciriKhusus' => 'MPG_CIRI_KHUSUS',
			'cacatTubuh' => 'MPG_CACAT_TUBUH',
			'keterangan' => 'MPG_KETERANGAN',
			'statusPegawai' => 'REF_STATUS_PEG_RSPG_KODE',
			'inisial' => 'MPG_INISIAL',
			'noNpwp' => 'MPG_NO_NPWP',
			'isMeninggal' => 'MPG_IS_MENINGGAL',
			'kodePegawai' => 'MPG_KODE',
			'namaKartuPegawai' => 'MPG_NAMA_KARTU',
			'filePemberkasan' => 'MPG_FILE_BERKAS_PENDAFTARAN',
		);

		return !empty($arr[$key]) ? $arr[$key] : FALSE;
	}

	public function updateDataPegawai($kodePegawai, $dataUbah, $dataDb) {
		$refAlasan = $dataUbah['refAlasan'];
		$alasanUbah = $dataUbah['alasanUbah'];

		unset($dataUbah['umur']);
		unset($dataUbah['petugas']);
		unset($dataUbah['refAlasan']);
		unset($dataUbah['alasanUbah']);

		$loginAsSdmAdmin = $this->session->userdata('usergroupid') == GROUP_SUPERVISOR_SDM ? TRUE : FALSE;
		$loginAsSuperAdmin = $this->session->userdata('isadmin') ? TRUE : FALSE;

		if ($loginAsSdmAdmin || $loginAsSuperAdmin) {
			
		} else {
			unset($dataUbah['handKey']);
		}

		if (!empty($dataUbah)) {

			$this->db->trans_begin();
			// SELECT  FROM DUAL;
			$this->db->select('SC_HIST_MST_PEGAWAI.NEXTVAL as MPG_KODE');
			$this->db->from('DUAL');
			$row = $this->db->get()->row();
			$hmpgId = $row->MPG_KODE;
			// END OF SEQUENCES

			$this->db->query("
			INSERT INTO HIST_MST_PEGAWAI (
				HMPG_ID ,
				HMPG_TIPE_PEGAWAI ,
				HMPG_GELAR_DEPAN ,
				HMPG_GELAR_BELAKANG ,
				HMPG_NAMA ,
				HMPG_NICK ,
				HMPG_NIP ,
				HMPG_NOKTP ,
				HMPG_NOASKES ,
				HMPG_ALAMAT ,
				HMPG_KODEPOS ,
				HMPG_JK ,
				HMPG_TINGGI ,
				HMPG_BERAT ,
				HMPG_NO_TELP ,
				HMPG_HP ,
				HMPG_HP2 ,
				HMPG_EMAIL ,
				HMPG_ISAKTIF ,
				HMPG_LASTUPDATE ,
				HMPG_USERUPDATE ,
				REF_KELURAHAN_RKL_KODE ,
				REF_AGAMA_RAG_KODE ,
				REF_MARITAL_RMA_KODE ,
				REF_GOLDAR_RGD_KODE ,
				MST_SMF_MSMF_KODE ,
				HMPG_IS_VERIF ,
				REF_JENIS_PEGAWAI_RJPG_KODE ,
				HMPG_TMP_LAHIR ,
				HMPG_TGL_LAHIR ,
				MPS_IS_WNA ,
				REF_NEGARA_RNE_KODE ,
				HMPG_RT ,
				HMPG_RW ,
				REF_PROPINSI_RPR_KODE ,
				REF_KOTAKAB_RKO_KODE ,
				REF_KECAMATAN_RKC_KODE ,
				HMPG_HOBI ,
				REF_BENTUK_RBT_RBR_KODE ,
				REF_BENTUK_MUKA_RBM_KODE ,
				REF_WARNA_KULIT_RWK_KODE ,
				HMPG_CIRI_KHUSUS ,
				HMPG_CACAT_TUBUH ,
				HMPG_KETERANGAN ,
				REF_STATUS_PEG_RSPG_KODE ,
				HMPG_INISIAL ,
				HMPG_NO_NPWP ,
				HMPG_IS_MENINGGAL ,
				MST_PEGAWAI_MPG_KODE,
				MPG_NAMA_KARTU
				)
				SELECT
					'$hmpgId',
					MPG_TIPE_PEGAWAI,
					MPG_GELAR_DEPAN,
					MPG_GELAR_BELAKANG,
					UPPER(MPG_NAMA),
					MPG_NICK,
					MPG_NIP,
					MPG_NOKTP,
					MPG_NOASKES,
					MPG_ALAMAT,
					MPG_KODEPOS,
					MPG_JK,
					MPG_TINGGI,
					MPG_BERAT,
					MPG_NO_TELP,
					MPG_HP,
					MPG_HP2,
					MPG_EMAIL,
					MPG_ISAKTIF,
					MPG_LASTUPDATE,
					MPG_USERUPDATE,
					REF_KELURAHAN_RKL_KODE,
					REF_AGAMA_RAG_KODE,
					REF_MARITAL_RMA_KODE,
					REF_GOLDAR_RGD_KODE,
					MST_SMF_MSMF_KODE,
					MPG_IS_VERIF,
					REF_JENIS_PEGAWAI_RJPG_KODE,
					MPG_TMP_LAHIR,
					MPG_TGL_LAHIR,
					MPS_IS_WNA,
					REF_NEGARA_RNE_KODE,
					MPG_RT,
					MPG_RW,
					REF_PROPINSI_RPR_KODE,
					REF_KOTAKAB_RKO_KODE,
					REF_KECAMATAN_RKC_KODE,
					MPG_HOBI,
					REF_BENTUK_RBT_RBR_KODE,
					REF_BENTUK_MUKA_RBM_KODE,
					REF_WARNA_KULIT_RWK_KODE,
					MPG_CIRI_KHUSUS,
					MPG_CACAT_TUBUH,
					MPG_KETERANGAN,
					REF_STATUS_PEG_RSPG_KODE,
					MPG_INISIAL,
					MPG_NO_NPWP,
					MPG_IS_MENINGGAL,
					MPG_KODE,
					MPG_NAMA_KARTU
				FROM MST_PEGAWAI
				WHERE MPG_KODE = '$kodePegawai'
			");
			/*                         * ******************** */

			$execute_update = false;
			foreach ($dataUbah as $key => $value) {
				$field = $this->arrMapMstPegawai($key);

				if ($field) {
					$execute_update = true;
					if ($key == 'tanggalLahir') {
						$this->db->set('MPG_TGL_LAHIR', "to_date('" . $dataUbah['tanggalLahir'] . "', 'dd-mm-yyyy')", FALSE);
					} else if ($key == 'fileFoto' || $key == 'fileTtd' || $key == 'fileParaf') {
						// $this->db->set($field, $value, true);
					} else if ($key == 'namaLengkap') {
						$this->db->set($field, strtoupper($value), true);
					} else {
						$this->db->set($field, $value);
					}
				}
			}

			// UPDATE MST_PEGAWAI
			if ($execute_update) {
				$this->db->set('MPG_LASTUPDATE', 'SYSDATE', FALSE);
				$this->db->set('MPG_USERUPDATE', $this->session->userdata('userid'), FALSE);
				$this->db->where('MPG_KODE', $kodePegawai);
				$this->db->update('MST_PEGAWAI');
			}
			
			// SELECT  FROM DUAL;
			$this->db->select('SC_TRANS_HIST_PEGAWAI.NEXTVAL as KODE');
			$this->db->from('DUAL');
			$row = $this->db->get()->row();
			$thmpegId = $row->KODE;
			// END OF SEQUENCES
			// INSERT TRANS_HIST_PEGAWAI
			$sql = "
			INSERT INTO TRANS_HIST_PEGAWAI(
			    THMPEG_ID,
			    HIST_MST_PEG_HMPG_ID,
			    THMPEG_TGL,
			    REF_ALASAN_RALS_KODE,
			    THMPEG_KET_UBAH,
			    THMPEG_LASTUPDATE,
			    THMPEG_USERUPDATE
			) VALUES (
			    " . $thmpegId . ",
			    " . $hmpgId . ",
			    SYSDATE,
			    '" . $refAlasan . "',
			    '" . $alasanUbah . "',
			    SYSDATE,
			    " . $this->session->userdata('userid') . "
			)";
			$this->db->query($sql);

			// INSERT TRANS_HIST_UBAH_PEGAWAI
			foreach ($dataUbah as $key => $value) {

				$field = $this->arrMapMstPegawai($key);
				if ($key == 'fileFoto' || $key == 'fileTtd' || $key == 'fileParaf') {
					continue;
				}
				if ($field) {
					// SELECT FROM DUAL;
					$this->db->select('SC_TRANS_HIST_UBAH_PEGAWAI.NEXTVAL as KODE');
					$this->db->from('DUAL');
					$row = $this->db->get()->row();
					$thppegId = $row->KODE;



					$sql = "INSERT INTO TRANS_HIST_UBAH_PEGAWAI(
							THPPEG_ID,
							TRNS_HIST_PEG_THMPEG_ID,
							THPPEG_FIELD,
							THPPEG_OLD_VALUE,
							THPPEG_NEW_VALUE,
							THPPEG_LASTUPDATE,
							THPPEG_USERUPDATE
						) VALUES (
							" . $thppegId . ",
							" . $thmpegId . ",
							'" . $field . "',
							'" . str_replace("'", "''", !empty($dataDb[$key]) ? $dataDb[$key] : '-') . "',
							'" . str_replace("'", "''", !empty($value) ? $value : '-') . "',
							SYSDATE,
							" . $this->session->userdata('userid') . "
						    )";
					$this->db->query($sql);
				}
			}

			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();

				return array(
					'save' => FALSE,
					'msg' => 'Terjadi kesalahan saat memproses permintaan. Data <b>belum</b> berhasil disimpan.'
				);
			} else {
				$this->db->trans_commit();
				// update data foto
				if (!empty($dataUbah['fileFoto'])) {
					$sql = "UPDATE MST_PEGAWAI SET MPG_FOTO = EMPTY_BLOB() WHERE MPG_KODE = '$kodePegawai' RETURNING mpg_foto INTO :mpg_foto";
					$result = oci_parse($this->db->conn_id, $sql);
					$blob = oci_new_descriptor($this->db->conn_id, OCI_D_LOB);
					oci_bind_by_name($result, ":mpg_foto", $blob, -1, OCI_B_BLOB);
					oci_execute($result, OCI_DEFAULT);
					$blob->save($dataUbah['fileFoto']);
					oci_commit($this->db->conn_id);
					oci_free_statement($result);
					$blob->free();
				}
				
				if (!empty($dataUbah['fileTtd'])) {
					$sql = "UPDATE MST_PEGAWAI SET MPG_TTD = EMPTY_BLOB() WHERE MPG_KODE = '$kodePegawai' RETURNING mpg_ttd INTO :mpg_ttd";
					$result = oci_parse($this->db->conn_id, $sql);
					$blob = oci_new_descriptor($this->db->conn_id, OCI_D_LOB);
					oci_bind_by_name($result, ":mpg_ttd", $blob, -1, OCI_B_BLOB);
					oci_execute($result, OCI_DEFAULT);
					$blob->save($dataUbah['fileTtd']);
					oci_commit($this->db->conn_id);
					oci_free_statement($result);
					$blob->free();
				}
				
				if (!empty($dataUbah['fileParaf'])) {
					$sql = "UPDATE MST_PEGAWAI SET MPG_PARAF = EMPTY_BLOB() WHERE MPG_KODE = '$kodePegawai' RETURNING mpg_paraf INTO :mpg_paraf";
					$result = oci_parse($this->db->conn_id, $sql);
					$blob = oci_new_descriptor($this->db->conn_id, OCI_D_LOB);
					oci_bind_by_name($result, ":mpg_paraf", $blob, -1, OCI_B_BLOB);
					oci_execute($result, OCI_DEFAULT);
					$blob->save($dataUbah['fileParaf']);
					oci_commit($this->db->conn_id);
					oci_free_statement($result);
					$blob->free();
				}

				return array(
					'save' => TRUE,
					'msg' => 'Data <b>berhasil<b> disimpan.'
				);
			}
		} else {
			return array(
				'save' => FALSE,
				'msg' => 'Tidak ada perubahan data pegawai untuk disimpan.'
			);
		}
	}

	public function getDataPegawai($statusKepegawaian = NULL) {
		$where = "WHERE MPG_KODE IS NOT NULL";

		if (!empty($statusKepegawaian)) {
			$where .= " AND REF_STATUS_PEG_RSPG_KODE = '$statusKepegawaian'";
		}


		$isAdmin = $this->session->userdata('isadmin');
		$userId = $this->session->userdata('userid');
		$dataUser = $this->master_model->Get_User($userId);

		$unitSatkerUser = $dataUser->MST_UNIT_USER;

		if (!$isAdmin) {
			$where .= " AND '#' || '$unitSatkerUser' || '#' LIKE '%#' || TUP.MST_UNIT_MSU_KODE || '#%'";
		}

		$query = $this->db->query("
			SELECT
			    MP.*
			    ,TRUNC(MONTHS_BETWEEN(SYSDATE,MPG_TGL_LAHIR)/12) YEAR
			    ,TRUNC(MOD(MONTHS_BETWEEN(SYSDATE,MPG_TGL_LAHIR),12)) MONTH
			    ,TRUNC(SYSDATE-ADD_MONTHS(MPG_TGL_LAHIR,TRUNC(MONTHS_BETWEEN(SYSDATE,MPG_TGL_LAHIR)/12)*12+TRUNC(MOD(MONTHS_BETWEEN(SYSDATE,MPG_TGL_LAHIR),12)))) DAY
			    ,TO_CHAR(MPG_TGL_LAHIR, 'DD-MM-YYYY') AS MPG_TGL_LAHIR
			FROM
			    MST_PEGAWAI MP
			LEFT JOIN TRANS_UNIT_PEGAWAI TUP ON MP.MPG_KODE = TUP.MST_PEGAWAI_MPG_KODE AND TUP.TUP_ISAKTIF = '1'
			$where
			ORDER BY MPG_NAMA ASC
	    ");

		return $query;
	}

	public function searchDataPegawaiByParams($filter, $nip = NULL, $nama = NULL, $handkey = NULL) {
		$where = "WHERE MPG_KODE IS NOT NULL";

		if ($filter == 'nip') {
			$where .= " AND MPG_NIP LIKE '%$nip%'";
		} else if ($filter == 'nama') {
			$where .= " AND LOWER(MPG_NAMA) LIKE LOWER('%$nama%')";
		} else if ($filter == 'handKey') {
			$where .= " AND MPG_HANDKEY = '$handkey'";
		}

		$isAdmin = $this->session->userdata('isadmin');
		$userGroupId = $this->session->userdata('usergroupid');
		$userId = $this->session->userdata('userid');
		$dataUser = $this->master_model->Get_User($userId);

		$unitSatkerUser = $dataUser->MST_UNIT_USER;

		if (!$isAdmin) {
			if ($userGroupId != GROUP_SUPERVISOR_SDM) {
				$where .= " AND '#' || '$unitSatkerUser' || '#' LIKE '%#' || TUP.MST_UNIT_MSU_KODE || '#%'";
			}
		}

		$query = $this->db->query("
		SELECT
		    MP.*
		    ,TRUNC(MONTHS_BETWEEN(SYSDATE,MPG_TGL_LAHIR)/12) YEAR
		    ,TRUNC(MOD(MONTHS_BETWEEN(SYSDATE,MPG_TGL_LAHIR),12)) MONTH
		    ,TRUNC(SYSDATE-ADD_MONTHS(MPG_TGL_LAHIR,TRUNC(MONTHS_BETWEEN(SYSDATE,MPG_TGL_LAHIR)/12)*12+TRUNC(MOD(MONTHS_BETWEEN(SYSDATE,MPG_TGL_LAHIR),12)))) DAY
		    ,TO_CHAR(MPG_TGL_LAHIR, 'DD-MM-YYYY') AS MPG_TGL_LAHIR
		FROM
		    MST_PEGAWAI MP
		LEFT JOIN TRANS_UNIT_PEGAWAI TUP ON MP.MPG_KODE = TUP.MST_PEGAWAI_MPG_KODE AND TUP.TUP_ISAKTIF = '1'
		$where
		ORDER BY MPG_NAMA ASC
	    ");

		return $query;
	}

	public function getDataPegawaiByKodePegawai($kodePegawai) {
		$query = $this->db->query("
	    SELECT 
		MP.* 
		,TRUNC(MONTHS_BETWEEN(SYSDATE,MPG_TGL_LAHIR)/12) YEAR
		,TRUNC(MOD(MONTHS_BETWEEN(SYSDATE,MPG_TGL_LAHIR),12)) MONTH
		,TRUNC(SYSDATE-ADD_MONTHS(MPG_TGL_LAHIR,TRUNC(MONTHS_BETWEEN(SYSDATE,MPG_TGL_LAHIR)/12)*12+TRUNC(MOD(MONTHS_BETWEEN(SYSDATE,MPG_TGL_LAHIR),12)))) DAY
		,TO_CHAR(MPG_TGL_LAHIR, 'DD-MM-YYYY') AS MPG_TGL_LAHIR
	    FROM 
		MST_PEGAWAI MP
	    WHERE MP.MPG_KODE = '$kodePegawai'
	    ORDER BY MPG_NAMA ASC
	    ");
		return $query;
	}

	public function getRefAlasan($paramsJenisTransaksi = array()) {
		$this->db->select('RALS_KODE, RALS_NAMA');
		$this->db->where('RALS_ISAKTIF', '1');

		if (empty($paramsJenisTransaksi)) {
			$arrJenisTransaksi = array(
				'00'
			);
		} else {
			$arrJenisTransaksi = $paramsJenisTransaksi;
		}

		$this->db->where_in('RALS_RJTRANS_KODE', $arrJenisTransaksi);

		if (empty($paramsJenisTransaksi)) {
			$this->db->or_where("RALS_RJTRANS_KODE IS NULL");
		}

		$this->db->order_by('RALS_NAMA', 'ASC');
		$query = $this->db->get('REF_ALASAN');

		return $query;
	}

	public function getRiwayatDataPegawai($kodePegawai) {
		$query = $this->db->query("
			SELECT 
				THP.THMPEG_ID AS RIWAYAT_KODE
				,TO_CHAR(THP.THMPEG_TGL, 'DD-MM-YYYY HH24:MI:SS') AS TANGGAL_UBAH
				,MP. MPG_NAMA AS NAMA_PEGAWAI
				,THP.THMPEG_USERUPDATE AS USER_UBAH
				,THP.THMPEG_KET_UBAH AS ALASAN_UBAH
			FROM HIST_MST_PEGAWAI HMP
			JOIN TRANS_HIST_PEGAWAI THP ON HMP.HMPG_ID = THP.HIST_MST_PEG_HMPG_ID
			JOIN MST_PEGAWAI MP ON MP.MPG_KODE = HMP.MST_PEGAWAI_MPG_KODE
			WHERE 
				HMP.MST_PEGAWAI_MPG_KODE = '$kodePegawai'
			ORDER BY THP.THMPEG_TGL DESC
				");
		return $query;
	}

	public function getRiwayatDataPegawaiDetail($riwayatKode) {
		$query = $this->db->query("
			SELECT *
			FROM TRANS_HIST_UBAH_PEGAWAI THUP
			WHERE 
				THUP.TRNS_HIST_PEG_THMPEG_ID = '$riwayatKode'
			ORDER BY THUP.THPPEG_FIELD ASC
				");
		return $query;
	}

}

/* 
 * End of file ubah_data_pegawai_model.php
 * Location: /application/modules/sdm/models/ubah_data_pegawai_model.php 
 */