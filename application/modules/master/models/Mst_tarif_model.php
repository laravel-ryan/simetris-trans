<?php
if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Mst_tarif_model extends MY_Model {
	public function __construct() {
		parent::__construct();
		$this->db->_protect_identifiers = true;
	}

	public function getTarif($mpro_kode) {
		$this->db->select("MT_KODE", false);
		$this->db->select("TO_CHAR(NVL(MT_TARIF,0), 'fm999999999990.00') AS MT_TARIF", false);
		$this->db->select("TO_CHAR(NVL(MT_JSRS,0), 'fm999999999990.00') AS MT_JSRS", false);
		$this->db->select("TO_CHAR(NVL(MT_JSBHP,0), 'fm999999999990.00') AS MT_JSBHP", false);
		$this->db->select("TO_CHAR(NVL(MT_JSALAT,0), 'fm999999999990.00') AS MT_JSALAT", false);
		$this->db->select("TO_CHAR(NVL(MT_JPOPERATOR,0), 'fm999999999990.00') AS MT_JPOPERATOR", false);
		$this->db->select("TO_CHAR(NVL(MT_JPANESTHESI,0), 'fm999999999990.00') AS MT_JPANESTHESI", false);
		$this->db->select("TO_CHAR(NVL(MT_JPPARAMEDIK,0), 'fm999999999990.00') AS MT_JPPARAMEDIK", false);
		$this->db->select("TO_CHAR(MT_TGL_AWAL, 'DD/MM/YYYY') AS MT_TGL_AWAL,", false);
		$this->db->select("TO_CHAR(MT_TGL_AKHIR, 'DD/MM/YYYY') AS MT_TGL_AKHIR,", false);
		$this->db->select("MST_PRODUK_MPRO_KODE", false);
		$this->db->select("REF_KELAS_RLKS_KODE", false);
		$this->db->select("MT_ISAKTIF", false);
		$this->db->select("RKLS_KODE", false);
		$this->db->select("RKLS_NAMA", false);
		$this->db->select("MT_CATATAN", false);
		$this->db->from('MST_TARIF');
		$this->db->join('REF_KELAS', 'MST_TARIF.REF_KELAS_RLKS_KODE = REF_KELAS.RKLS_KODE', 'left');
		$this->db->where('MST_PRODUK_MPRO_KODE', $mpro_kode, true);
		$this->db->order_by('RKLS_NAMA', 'asc');
		$this->db->order_by('MST_TARIF.MT_TGL_AKHIR', 'asc');
		$this->db->order_by('MST_TARIF.MT_TGL_AWAL', 'asc');

		$data = $this->db->get();
		
		if ($data->num_rows() > 0) {
			return $data->result();
		} else {
			return NULL;
		}
	}

	public function getLastTarif($mpro_kode_parent, $rktind_kode) {
		$this->db->select("MT_KODE", false);
		$this->db->select("TO_CHAR(NVL(MT_TARIF,0), 'fm999999999990.00') AS MT_TARIF", false);
		$this->db->select("TO_CHAR(NVL(MT_JSRS,0), 'fm999999999990.00') AS MT_JSRS", false);
		$this->db->select("TO_CHAR(NVL(MT_JSBHP,0), 'fm999999999990.00') AS MT_JSBHP", false);
		$this->db->select("TO_CHAR(NVL(MT_JSALAT,0), 'fm999999999990.00') AS MT_JSALAT", false);
		$this->db->select("TO_CHAR(NVL(MT_JPOPERATOR,0), 'fm999999999990.00') AS MT_JPOPERATOR", false);
		$this->db->select("TO_CHAR(NVL(MT_JPANESTHESI,0), 'fm999999999990.00') AS MT_JPANESTHESI", false);
		$this->db->select("TO_CHAR(NVL(MT_JPPARAMEDIK,0), 'fm999999999990.00') AS MT_JPPARAMEDIK", false);
		$this->db->select("TO_CHAR(MT_TGL_AWAL, 'DD/MM/YYYY') AS MT_TGL_AWAL,", false);
		$this->db->select("TO_CHAR(MT_TGL_AKHIR, 'DD/MM/YYYY') AS MT_TGL_AKHIR,", false);
		$this->db->select("MST_PRODUK_MPRO_KODE", false);
		$this->db->select("REF_KELAS_RLKS_KODE", false);
		$this->db->select("MT_ISAKTIF", false);
		$this->db->select("RKLS_KODE", false);
		$this->db->select("RKLS_NAMA", false);
		$this->db->from('REF_KELAS');
		$this->db->join("(
			SELECT 
				MST_TARIF.*
				,ROW_NUMBER() OVER (PARTITION BY MPRO_PARENT,REF_KELAS_RLKS_KODE,REF_KLAS_TIND_RKTIND_KODE ORDER BY NVL(MT_TGL_AKHIR,SYSDATE) DESC, MT_TGL_AWAL DESC) AS RNK
			FROM MST_TARIF 
			INNER JOIN MST_PRODUK ON MST_PRODUK.MPRO_KODE = MST_TARIF.MST_PRODUK_MPRO_KODE
			WHERE MT_ISAKTIF = '1' AND MPRO_PARENT = '$mpro_kode_parent' AND REF_KLAS_TIND_RKTIND_KODE = '$rktind_kode'
		) TARIF", 'TARIF.REF_KELAS_RLKS_KODE = REF_KELAS.RKLS_KODE AND TARIF.RNK = 1', 'left', false);
		$this->db->order_by('RKLS_NAMA', 'asc');

		$data = $this->db->get();

		if ($data->num_rows() > 0) {
			return $data->result();
		} else {
			return NULL;
		}
	}

	public function getTarifTindakanBy($q, $rkls_kode, $tipe, $produk_aktif = 'false') {
		$q = strtolower($q);
		$this->db->select("MT_KODE", false);
		$this->db->select("TO_CHAR(NVL(MT_TARIF,0), 'fm999999999990.00') AS MT_TARIF", false);
		$this->db->select("TO_CHAR(NVL(MT_JSRS,0), 'fm999999999990.00') AS MT_JSRS", false);
		$this->db->select("TO_CHAR(NVL(MT_JSBHP,0), 'fm999999999990.00') AS MT_JSBHP", false);
		$this->db->select("TO_CHAR(NVL(MT_JSALAT,0), 'fm999999999990.00') AS MT_JSALAT", false);
		$this->db->select("TO_CHAR(NVL(MT_JPOPERATOR,0), 'fm999999999990.00') AS MT_JPOPERATOR", false);
		$this->db->select("TO_CHAR(NVL(MT_JPANESTHESI,0), 'fm999999999990.00') AS MT_JPANESTHESI", false);
		$this->db->select("TO_CHAR(NVL(MT_JPPARAMEDIK,0), 'fm999999999990.00') AS MT_JPPARAMEDIK", false);
		$this->db->select("TO_CHAR(MT_TGL_AWAL, 'DD/MM/YYYY') AS MT_TGL_AWAL,", false);
		$this->db->select("TO_CHAR(MT_TGL_AKHIR, 'DD/MM/YYYY') AS MT_TGL_AKHIR,", false);
		$this->db->select("MST_PRODUK_MPRO_KODE", false);
		$this->db->select("REF_KELAS_RLKS_KODE", false);
		$this->db->select("MT_ISAKTIF", false);
		$this->db->select("RKLS_KODE", false);
		$this->db->select("RKLS_NAMA", false);
		$this->db->select("MPRO_KODE", false);
		$this->db->select("MPRO_NAMA", false);
		$this->db->from('MST_TARIF');
		$this->db->join('MST_PRODUK', 'MST_TARIF.MST_PRODUK_MPRO_KODE = MST_PRODUK.MPRO_KODE', 'inner');
		$this->db->join('REF_KELAS', 'MST_TARIF.REF_KELAS_RLKS_KODE = REF_KELAS.RKLS_KODE', 'left');
		$this->db->where("(MST_PRODUK_MPRO_KODE LIKE '%$q%' OR LOWER(MPRO_NAMA) LIKE '%$q%')", null, false);
		$this->db->where('MT_ISAKTIF', '1', true);
		$this->db->where('SYSDATE BETWEEN MT_TGL_AWAL AND MT_TGL_AKHIR', null, false);
		$this->db->order_by('MPRO_NAMA', 'asc');
		$this->db->order_by('RKLS_KODE', 'asc');

		if (!empty($tipe)) {
			$this->db->where('REF_KATEGORI_PLY_RKPL_KODE', $tipe, true);
		}

		if (!empty($rkls_kode) && $rkls_kode != '00') {
			$this->db->where('REF_KELAS_RLKS_KODE', $rkls_kode, true);
		}

		if (!empty($produk_aktif) && $produk_aktif != 'false') {
			$this->db->where("NVL(MPRO_ISAKTIF, '0') = '1'", null, false);
		}

		$data = $this->db->get();
		if ($data->num_rows() > 0) {
			return $data->result();
		} else {
			return NULL;
		}
	}

	public function simpan($inputs) {
		try {
			$this->db->trans_begin();
			$userid = $this->session->userdata('userid') ;
			$mpro_kode = $inputs['produk']['mpro_kode'];
			$deleteSql = "
				DELETE FROM MST_TARIF WHERE MST_PRODUK_MPRO_KODE = '$mpro_kode'
			";
			$this->db->query($deleteSql);
			if (!empty($inputs['tarif'])) {
				foreach ($inputs['tarif'] as $key => $value) {
					$mt_kode = !empty($value['mt_kode']) ? "'".$value['mt_kode']."'" : 'SC_MST_TARIF.nextval';
					$is_aktif = $value['is_aktif'] == 'true' ? '1' : '0';
					$rlks_kode = $value['rlks_kode'];
					$total_tarif = number_format($value['total_tarif'],2,'.','');
					$jasa_rs = number_format($value['jasa_rs'],2,'.','');
					$jasa_bhp = number_format($value['jasa_bhp'],2,'.','');
					$jasa_alat = number_format($value['jasa_alat'],2,'.','');
					$jasa_operator = number_format($value['jasa_operator'],2,'.','');
					$jasa_anesthesi = number_format($value['jasa_anesthesi'],2,'.','');
					$jasa_paramedik = number_format($value['jasa_paramedik'],2,'.','');
					$tgl_awal = $value['tgl_awal'];
					$tgl_akhir = $value['tgl_akhir'];
					$mt_catatan = $value['mt_catatan'];
					$insertSql = "
						INSERT INTO MST_TARIF (
                                                    MT_KODE, 
                                                    MT_TARIF, 
                                                    MT_TGL_AWAL, 
                                                    MT_TGL_AKHIR, 
                                                    MT_JSRS, 
                                                    MT_JSBHP, 
                                                    MT_JSALAT, 
                                                    MT_JPOPERATOR, 
                                                    MT_JPANESTHESI, 
                                                    MT_JPPARAMEDIK, 
                                                    MT_LASTUPDATE, 
                                                    MT_USERUPDATE, 
                                                    MST_PRODUK_MPRO_KODE, 
                                                    REF_KELAS_RLKS_KODE,
                                                    MT_ISSUPLEMEN,
                                                    MT_ISAKTIF,
                                                    MT_CATATAN)
						VALUES (
							$mt_kode, 
							TO_NUMBER('$total_tarif', 'fm999999999999D99', ' NLS_NUMERIC_CHARACTERS = ''.,'''), 
							TO_DATE('$tgl_awal 00:00:00', 'DD/MM/YYYY HH24:MI:SS'), 
							TO_DATE('$tgl_akhir 23:59:59', 'DD/MM/YYYY HH24:MI:SS'), 
							TO_NUMBER('$jasa_rs', 'fm999999999999D99', ' NLS_NUMERIC_CHARACTERS = ''.,'''), 
							TO_NUMBER('$jasa_bhp', 'fm999999999999D99', ' NLS_NUMERIC_CHARACTERS = ''.,'''), 
							TO_NUMBER('$jasa_alat', 'fm999999999999D99', ' NLS_NUMERIC_CHARACTERS = ''.,'''), 
							TO_NUMBER('$jasa_operator', 'fm999999999999D99', ' NLS_NUMERIC_CHARACTERS = ''.,'''), 
							TO_NUMBER('$jasa_anesthesi', 'fm999999999999D99', ' NLS_NUMERIC_CHARACTERS = ''.,'''), 
							TO_NUMBER('$jasa_paramedik', 'fm999999999999D99', ' NLS_NUMERIC_CHARACTERS = ''.,'''), 
							sysdate, 
							$userid, 
							'$mpro_kode', 
							'$rlks_kode', 
							null, 
							$is_aktif,
							'$mt_catatan')
					";

					$result = $this->db->query($insertSql);
				}
				if ($this->db->trans_status() === TRUE) {
					$this->db->trans_commit();
					$res['status'] = 1;
					$res['msg'] = 'Berhasil mengupdate data.';
				} else {
					$this->db->trans_rollback();
					$res['status'] = 0;
					$res['msg'] = 'Gagal mengupdate!';
				}
			}
			else {
				$this->db->trans_commit();
				$res['status'] = 1;
				$res['msg'] = 'Berhasil mengupdate data.';
			}
		} catch (Exception $e) {
			$this->db->trans_rollback();
			$res['status'] = 0;
			$res['msg'] = 'Error mengupdate data tarif!';
		}
		return $res;
	}

	public function simpanTarifOperasi($inputs) {
		try {
			$this->db->trans_begin();
			$userid = $this->session->userdata('userid') ;
			$parent_mpro_kode = '';
			$rktind_kode = '';
			$rkls_kode = '';
			if (!empty($inputs['tarif']) && !empty($inputs['parent_mpro_kode']) && isset($inputs['rktind_kode'])) {
				$parent_mpro_kode = $inputs['parent_mpro_kode'];
				$rktind_kode = $inputs['rktind_kode'];
				foreach ($inputs['tarif'] as $key => $value) {
					if ($value['is_aktif'] == 'true') {
						$rkls_kode = $value['rkls_kode'];
						$total_tarif = number_format($value['total_tarif'],2,'.','');
						$jasa_rs = number_format($value['jasa_rs'],2,'.','');
						$jasa_bhp = number_format($value['jasa_bhp'],2,'.','');
						$jasa_alat = number_format($value['jasa_alat'],2,'.','');
						$jasa_operator = number_format($value['jasa_operator'],2,'.','');
						$jasa_anesthesi = number_format($value['jasa_anesthesi'],2,'.','');
						$jasa_paramedik = number_format($value['jasa_paramedik'],2,'.','');
						$tgl_awal = $value['tgl_awal'];
						$tgl_akhir = $value['tgl_akhir'];
						$updateSql = "
							UPDATE MST_TARIF
							SET 
								MST_TARIF.MT_TGL_AKHIR = (TO_DATE('$tgl_awal 23:59:59', 'DD/MM/YYYY HH24:MI:SS')-1),
								MST_TARIF.MT_LASTUPDATE = SYSDATE,
								MST_TARIF.MT_USERUPDATE = $userid
							WHERE EXISTS (
								SELECT MST_PRODUK.MPRO_KODE FROM MST_PRODUK 
								WHERE MPRO_PARENT = '$parent_mpro_kode'
									AND MST_TARIF.MST_PRODUK_MPRO_KODE = MST_PRODUK.MPRO_KODE
									AND REF_KLAS_TIND_RKTIND_KODE = '$rktind_kode'
									AND MST_TARIF.REF_KELAS_RLKS_KODE = '$rkls_kode'
									AND MST_TARIF.MT_TGL_AKHIR >= TO_DATE('$tgl_awal 00:00:00', 'DD/MM/YYYY HH24:MI:SS')
							)
						";
						$result = $this->db->query($updateSql);

						$insertSql = "
							INSERT INTO MST_TARIF (
								MT_KODE, 
								MT_TARIF, 
								MT_TGL_AWAL, 
								MT_TGL_AKHIR, 
								MT_JSRS, 
								MT_JSBHP, 
								MT_JSALAT, 
								MT_JPOPERATOR, 
								MT_JPANESTHESI, 
								MT_JPPARAMEDIK, 
								MT_LASTUPDATE, 
								MT_USERUPDATE, 
								MST_PRODUK_MPRO_KODE, 
								REF_KELAS_RLKS_KODE, 
								MT_ISAKTIF)
							SELECT
								SC_MST_TARIF.nextval, 
								TO_NUMBER('$total_tarif', 'fm999999999999D99', ' NLS_NUMERIC_CHARACTERS = ''.,'''), 
								TO_DATE('$tgl_awal 00:00:00', 'DD/MM/YYYY HH24:MI:SS'), 
								TO_DATE('$tgl_akhir 23:59:59', 'DD/MM/YYYY HH24:MI:SS'), 
								TO_NUMBER('$jasa_rs', 'fm999999999999D99', ' NLS_NUMERIC_CHARACTERS = ''.,'''), 
								TO_NUMBER('$jasa_bhp', 'fm999999999999D99', ' NLS_NUMERIC_CHARACTERS = ''.,'''), 
								TO_NUMBER('$jasa_alat', 'fm999999999999D99', ' NLS_NUMERIC_CHARACTERS = ''.,'''), 
								TO_NUMBER('$jasa_operator', 'fm999999999999D99', ' NLS_NUMERIC_CHARACTERS = ''.,'''), 
								TO_NUMBER('$jasa_anesthesi', 'fm999999999999D99', ' NLS_NUMERIC_CHARACTERS = ''.,'''), 
								TO_NUMBER('$jasa_paramedik', 'fm999999999999D99', ' NLS_NUMERIC_CHARACTERS = ''.,'''), 
								SYSDATE, 
								$userid, 
								MPRO_KODE, 
								'$rkls_kode', 
								'1'
							FROM MST_PRODUK 
							--LEFT JOIN MST_TARIF ON MST_TARIF.MST_PRODUK_MPRO_KODE = MST_PRODUK.MPRO_KODE AND MST_TARIF.REF_KELAS_RLKS_KODE = '$rkls_kode'
							WHERE MPRO_PARENT = '$parent_mpro_kode' AND REF_KLAS_TIND_RKTIND_KODE = '$rktind_kode' AND MPRO_ISAKTIF = '1'
							--AND (MST_TARIF.MT_KODE IS NULL OR MST_TARIF.REF_KELAS_RLKS_KODE = '$rkls_kode')
						";

						$result = $this->db->query($insertSql);
					}
				}
				if ($this->db->trans_status() === TRUE) {
					$this->db->trans_commit();
					$res['status'] = 1;
					$res['msg'] = 'Tarif operasi berhasil ditambahkan.';
				} else {
					$this->db->trans_rollback();
					$res['status'] = 0;
					$res['msg'] = 'Gagal menyimpan!';
				}
			}
			else {
				$this->db->trans_commit();
				$res['status'] = 0;
				$res['msg'] = 'Tidak ada data yang akan disimpan!';
			}
		} catch (Exception $e) {
			$this->db->trans_rollback();
			$res['status'] = 0;
			$res['msg'] = 'Error menyimpan data tarif!';
		}
		return $res;
	}


	function get_tarif() {
	$this->db->select('MT_KODE,MST_PRODUK_MPRO_KODE,REF_KELAS_RLKS_KODE,MT_TARIF,MT_TGL_AWAL,MT_TGL_AKHIR, MT_JSRS,MT_JSBHP,MT_JSALAT,MT_JPOPERATOR,MT_JPANESTHESI,MT_JPPARAMEDIK,MT_LASTUPDATE,MT_USERUPDATE, MU_USERNAME,RKLS_NAMA,MPRO_NAMA,MT_ISSUPLEMEN,MT_ISAKTIF', false);
	$this->db->from('MST_TARIF');
	$this->db->join('MST_PRODUK', 'MST_TARIF.MST_PRODUK_MPRO_KODE = MST_PRODUK.MPRO_KODE', 'left');
	$this->db->join('MST_USER', 'MST_TARIF.MT_USERUPDATE = MST_USER.MU_USERID', 'left');
	$this->db->join('REF_KELAS', 'MST_TARIF.REF_KELAS_RLKS_KODE = REF_KELAS.RKLS_KODE', 'left');
	$this->db->order_by("MT_KODE", "asc"); 
		$qry = $this->db->get();
		return $qry;
	}
	
	function get_tarif_by_id($id) {
	$this->db->select('MT_KODE,MST_PRODUK_MPRO_KODE,REF_KELAS_RLKS_KODE,MT_TARIF,MT_TGL_AWAL,MT_TGL_AKHIR, MT_JSRS,MT_JSBHP,MT_JSALAT,MT_JPOPERATOR,MT_JPANESTHESI,MT_JPPARAMEDIK,MT_LASTUPDATE,MT_USERUPDATE, MU_USERNAME,RKLS_NAMA,MPRO_NAMA,MT_ISSUPLEMEN,MT_ISAKTIF', false);
	$this->db->from('MST_TARIF');
	$this->db->join('MST_PRODUK', 'MST_TARIF.MST_PRODUK_MPRO_KODE = MST_PRODUK.MPRO_KODE', 'left');
	$this->db->join('MST_USER', 'MST_TARIF.MT_USERUPDATE = MST_USER.MU_USERID', 'left');
	$this->db->join('REF_KELAS', 'MST_TARIF.REF_KELAS_RLKS_KODE = REF_KELAS.RKLS_KODE', 'left');
	$this->db->where('MT_KODE', $id); 
	$this->db->order_by("MT_KODE", "asc"); 
		$qry = $this->db->get();
		return $qry;
	}
	
	function insert($data) {
	$qry = $this->db->insert('MST_TARIF', $data);
	return "1";
	}
	
	function update($data) {
	$this->db->where('MT_KODE', $id, true);
	$qry = $this->db->update('MST_TARIF', $data); 
	return "1";
	}
	
	function delete($id) {
		$this->db->delete('MT_KODE', array('MST_TARIF' => $id)); 
	return "1";
	}
	
  public function getAllKelas(){
	$this->db->select('RKLS_KODE, RKLS_NAMA', false);
	$this->db->from('REF_KELAS');
	$this->db->where('RKLS_ISAKTIF', '1', true); 
	$qry = $this->db->get();
		return $qry;
  }

  function getAllProduk() {
	$this->db->select('MPRO_KODE, MPRO_NAMA, MPRO_PARENT, MPRO_ISAKTIF, MPRO_ISGENERAL, REF_KATEGORI_PLY_RKPL_KODE, RKPL_NAMA, MPRO_ISGROUP, REF_KLAS_TIND_RKTIND_KODE, RKTIND_NAMA', false);
	$this->db->from('MST_PRODUK');
	$this->db->join('REF_KATEGORI_PLY', 'MST_PRODUK.REF_KATEGORI_PLY_RKPL_KODE = REF_KATEGORI_PLY.RKPL_KODE', 'left');
	$this->db->join('REF_KLASIFIKASI_TINDAKAN', 'MST_PRODUK.REF_KLAS_TIND_RKTIND_KODE = REF_KLASIFIKASI_TINDAKAN.RKTIND_KODE', 'left');
	$qry = $this->db->get();
		return $qry;
	}
  
	function getProdukTree() {
	$query = "SELECT MPRO_KODE,MPRO_NAMA,MPRO_PARENT,MPRO_ISGROUP FROM MST_PRODUK 
		WHERE MPRO_ISGROUP = 1
		OR MPRO_KODE IN (SELECT MPRO_PARENT FROM MST_PRODUK WHERE MPRO_ISGROUP = 1)
		OR MPRO_PARENT='0'
		ORDER BY MPRO_PARENT,MPRO_KODE";
	$data = $this->db->query($query);
	return $data;
	}
  
	function getTarifByProduk() {
	$this->db->select('MT_KODE,MPRO_KODE,MPRO_NAMA,MPRO_PARENT,REF_KELAS_RLKS_KODE,RKLS_NAMA,MT_TARIF,MT_TGL_AWAL, MT_TGL_AKHIR,MT_JSRS,MT_JSBHP,MT_JSALAT,MT_JPOPERATOR,MT_JPANESTHESI,MT_JPPARAMEDIK,MT_LASTUPDATE,MT_USERUPDATE,MU_USERNAME, RKLS_NAMA,MPRO_NAMA,MT_ISSUPLEMEN,MT_ISAKTIF', false);
	$this->db->from('MST_PRODUK');
	$this->db->join('MST_TARIF', 'MST_PRODUK.MPRO_KODE = MST_TARIF.MST_PRODUK_MPRO_KODE', 'left');
	$this->db->join('MST_USER', 'MST_TARIF.MT_USERUPDATE = MST_USER.MU_USERID', 'left');
	$this->db->join('REF_KELAS', 'MST_TARIF.REF_KELAS_RLKS_KODE = REF_KELAS.RKLS_KODE', 'left');
	$this->db->order_by("MPRO_PARENT", "asc"); 
	$this->db->order_by("MPRO_KODE", "asc"); 
		$qry = $this->db->get();
		return $qry;
	}

  function updateCol($col, $val, $key, $isJasa){
	if($isJasa){
	  $qry = $this->ora_call_procedure_cursor('VIEW_TARIF', array(":pTipe" => "byid", ":pParam" => $key, ":pcursor" => ""));
	  while ($row = oci_fetch_array($qry, OCI_RETURN_LOBS)){
		$newVal = $row['MT_TARIF'] + $val - $row[$col];
	  }     
	  $data = array(
		$col => $val,
		"MT_TARIF" => $newVal,
		"MT_USERUPDATE" => $this->session->userdata('userid')
	  );
	}else{      
	  $data = array(
		$col => $val,
		"MT_USERUPDATE" => $this->session->userdata('userid')
	  );
	}
	
	$this->db->where('MT_KODE',$key);
	$this->db->update('MST_TARIF',$data);
  }
  
	function getTglEntry() {
	$query = "SELECT SUBSTR(MT_LASTUPDATE,0,9) AS TGL_ENTRY FROM MST_TARIF
		WHERE MT_ISAKTIF IS NULL
		GROUP BY SUBSTR(MT_LASTUPDATE,0,9)
		ORDER BY TGL_ENTRY";
		$qry = $this->db->query($query);
	foreach ($qry->result() as $row) {
	  $data[] = array(
		'tanggal' => orclTimetoDate($row->TGL_ENTRY)
	  );
	} 
		return $data;
	}
	
	function aktifasi($data) {
		$qry = $this->ora_call_procedure('SP_TARIF',$data);
		return $qry;
	}
  
	function getTarifByNamaTgl($nama,$tgl) {
		$this->db->select('MT_KODE,MST_PRODUK_MPRO_KODE,REF_KELAS_RLKS_KODE,MT_TARIF,MT_TGL_AWAL,MT_TGL_AKHIR,
			  MT_JSRS,MT_JSBHP,MT_JSALAT,MT_JPOPERATOR,MT_JPANESTHESI,MT_JPPARAMEDIK,MT_LASTUPDATE,
			  MT_USERUPDATE,MU_USERNAME,RKLS_NAMA,MPRO_NAMA,MT_ISSUPLEMEN,MT_ISAKTIF', false);
		$this->db->from('MST_TARIF');
		$this->db->join('MST_PRODUK', 'MST_PRODUK.MPRO_KODE=MST_TARIF.MST_PRODUK_MPRO_KODE','LEFT');
		$this->db->join('MST_USER', 'MST_USER.MU_USERID=MST_TARIF.MT_USERUPDATE','LEFT');
		$this->db->join('REF_KELAS', 'REF_KELAS.RKLS_KODE=MST_TARIF.REF_KELAS_RLKS_KODE','LEFT');
	$clause = '';
	if(!empty($nama)){
	  $clause = "lOWER(MPRO_NAMA) LIKE LOWER('%".$nama."%')";
	}
	if(!empty($tgl)){
	  if(!empty($clause)) $clause = $clause + " OR ";
	  $clause = "SUBSTR(MT_TGL_AWAL,0,9) = '".dateInternational($tgl)."'";
	}
	$this->db->where($clause,NULL,FALSE);
	$this->db->order_by("MT_KODE", "asc");
	$qry = $this->db->get()->result();  
	
		return $qry;
	}
}
