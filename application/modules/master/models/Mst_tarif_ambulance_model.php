<?php
if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Mst_tarif_ambulance_model extends MY_Model {
	public function __construct() {
		parent::__construct();
		$this->db->_protect_identifiers = true;
	}

	public function getTarif($mpro_kode) {
		$this->db->select("MTRFAMB_KODE", false);
		$this->db->select("TO_CHAR(NVL(MTRFAMB_DLMKOTA,0), 'fm999999999990.00') AS MTRFAMB_DLMKOTA", false);
		$this->db->select("TO_CHAR(NVL(MTRFAMB_LUARKOTA,0), 'fm999999999990.00') AS MTRFAMB_LUARKOTA", false);
		$this->db->select("TO_CHAR(NVL(MTRFAMB_KMDLMKOTA,0), 'fm999999999990.00') AS MTRFAMB_KMDLMKOTA", false);
		$this->db->select("TO_CHAR(NVL(MTRFAMB_KMLUARKOTA,0), 'fm999999999990.00') AS MTRFAMB_KMLUARKOTA", false);
		$this->db->select("TO_CHAR(NVL(MTRFAMB_AIRPORT,0), 'fm999999999990.00') AS MTRFAMB_AIRPORT", false);
		$this->db->select("TO_CHAR(NVL(MTRFAMB_PERSEN_PP,0), 'fm999999999990.00') AS MTRFAMB_PERSEN_PP", false);
        $this->db->select("TO_CHAR(NVL(MTRFAMB_PENGALI_PP,0), 'fm999999999990.00') AS MTRFAMB_PENGALI_PP", false);
        
		$this->db->select("TO_CHAR(NVL(MTRFAMB_TRF_PERAWAT,0), 'fm999999999990.00') AS MTRFAMB_TRF_PERAWAT", false);
		$this->db->select("TO_CHAR(NVL(MTRFAMB_TRF_DOKTER,0), 'fm999999999990.00') AS MTRFAMB_TRF_DOKTER", false);
		$this->db->select("TO_CHAR(NVL(MTRFAMB_TRF_DOKTERSP,0), 'fm999999999990.00') AS MTRFAMB_TRF_DOKTERSP", false);
		$this->db->select("TO_CHAR(NVL(MTRFAMB_TRF_PERAWAT_LUAR,0), 'fm999999999990.00') AS MTRFAMB_TRF_PERAWAT_LUAR", false);
		$this->db->select("TO_CHAR(NVL(MTRFAMB_TRF_DOKTER_LUAR,0), 'fm999999999990.00') AS MTRFAMB_TRF_DOKTER_LUAR", false);
		$this->db->select("TO_CHAR(NVL(MTRFAMB_TRF_DOKTERSP_LUAR,0), 'fm999999999990.00') AS MTRFAMB_TRF_DOKTERSP_LUAR", false);
        
        $this->db->select("MTRFAMB_ISSUPLEMEN,");

        $this->db->select("TO_CHAR(MTRFAMB_TGL_AWAL, 'DD/MM/YYYY') AS MTRFAMB_TGL_AWAL,", false);
        $this->db->select("TO_CHAR(MTRFAMB_TGL_AKHIR, 'DD/MM/YYYY') AS MTRFAMB_TGL_AKHIR,", false);
        
		$this->db->select("MST_PRODUK_MPRO_KODE", false); 
		$this->db->select("MTRFAMB_ISAKTIF", false);  
		$this->db->from('MST_TARIF_AMBULANCE');
		$this->db->where('MST_PRODUK_MPRO_KODE', $mpro_kode, true); 
		$this->db->order_by('CAST(MST_TARIF_AMBULANCE.MTRFAMB_KODE AS INTEGER)', 'asc');
		//$this->db->order_by('MST_TARIF_AMBULANCE.MTRFAMB_TGL_AWAL', 'asc');

		$data = $this->db->get();
		
		if ($data->num_rows() > 0) {
			return $data->result();
		} else {
			return NULL;
		}
	}

	public function getLastTarif($mpro_kode_parent, $rktind_kode) {
		$this->db->select("MTRFAMB_KODE", false);
		$this->db->select("TO_CHAR(NVL(MTRFAMB_DLMKOTA,0), 'fm999999999990.00') AS MTRFAMB_DLMKOTA", false);
		$this->db->select("TO_CHAR(NVL(MTRFAMB_LUARKOTA,0), 'fm999999999990.00') AS MTRFAMB_LUARKOTA", false);
		$this->db->select("TO_CHAR(NVL(MTRFAMB_KMDLMKOTA,0), 'fm999999999990.00') AS MTRFAMB_KMDLMKOTA", false);
		$this->db->select("TO_CHAR(NVL(MTRFAMB_KMLUARKOTA,0), 'fm999999999990.00') AS MTRFAMB_KMLUARKOTA", false);
		$this->db->select("TO_CHAR(NVL(MTRFAMB_AIRPORT,0), 'fm999999999990.00') AS MTRFAMB_AIRPORT", false);
		$this->db->select("TO_CHAR(NVL(MTRFAMB_PERSEN_PP,0), 'fm999999999990.00') AS MTRFAMB_PERSEN_PP", false);
        $this->db->select("TO_CHAR(NVL(MTRFAMB_PENGALI_PP,0), 'fm999999999990.00') AS MTRFAMB_PENGALI_PP", false);
        
		$this->db->select("TO_CHAR(NVL(MTRFAMB_TRF_PERAWAT,0), 'fm999999999990.00') AS MTRFAMB_TRF_PERAWAT", false);
		$this->db->select("TO_CHAR(NVL(MTRFAMB_TRF_DOKTER,0), 'fm999999999990.00') AS MTRFAMB_TRF_DOKTER", false);
		$this->db->select("TO_CHAR(NVL(MTRFAMB_TRF_DOKTERSP,0), 'fm999999999990.00') AS MTRFAMB_TRF_DOKTERSP", false);
		$this->db->select("TO_CHAR(NVL(MTRFAMB_TRF_PERAWAT_LUAR,0), 'fm999999999990.00') AS MTRFAMB_TRF_PERAWAT_LUAR", false);
		$this->db->select("TO_CHAR(NVL(MTRFAMB_TRF_DOKTER_LUAR,0), 'fm999999999990.00') AS MTRFAMB_TRF_DOKTER_LUAR", false);
		$this->db->select("TO_CHAR(NVL(MTRFAMB_TRF_DOKTERSP_LUAR,0), 'fm999999999990.00') AS MTRFAMB_TRF_DOKTERSP_LUAR", false);
        
        $this->db->select("MTRFAMB_ISSUPLEMEN,");

		$this->db->select("TO_CHAR(MTRFAMB_TGL_AWAL, 'DD/MM/YYYY') AS MTRFAMB_TGL_AWAL,", false);
		$this->db->select("TO_CHAR(MTRFAMB_TGL_AKHIR, 'DD/MM/YYYY') AS MTRFAMB_TGL_AKHIR,", false);
		$this->db->select("MST_PRODUK_MPRO_KODE", false); 
		$this->db->select("MTRFAMB_ISAKTIF", false);  
		$this->db->from('REF_KELAS');
		$this->db->join("(
			SELECT 
				MST_TARIF_AMBULANCE.*
				,ROW_NUMBER() OVER (PARTITION BY MPRO_PARENT,REF_KLAS_TIND_RKTIND_KODE ORDER BY NVL(MTRFAMB_TGL_AKHIR,SYSDATE) DESC, MTRFAMB_TGL_AWAL DESC) AS RNK
			FROM MST_TARIF_AMBULANCE 
			INNER JOIN MST_PRODUK ON MST_PRODUK.MPRO_KODE = MST_TARIF_AMBULANCE.MST_PRODUK_MPRO_KODE
			WHERE MTRFAMB_ISAKTIF = '1' AND MPRO_PARENT = '$mpro_kode_parent' AND REF_KLAS_TIND_RKTIND_KODE = '$rktind_kode'
		) TARIF", 'TARIF.RNK = 1', 'left', false);
		//$this->db->order_by('xxxx', 'asc');

		$data = $this->db->get();

		if ($data->num_rows() > 0) {
			return $data->result();
		} else {
			return NULL;
		}
	}

	public function getTarifTindakanBy($q, $tipe, $produk_aktif = 'false') {
		$q = strtolower($q);
		$this->db->select("MTRFAMB_KODE", false);
		$this->db->select("TO_CHAR(NVL(MTRFAMB_DLMKOTA,0), 'fm999999999990.00') AS MTRFAMB_DLMKOTA", false);
		$this->db->select("TO_CHAR(NVL(MTRFAMB_LUARKOTA,0), 'fm999999999990.00') AS MTRFAMB_LUARKOTA", false);
		$this->db->select("TO_CHAR(NVL(MTRFAMB_KMDLMKOTA,0), 'fm999999999990.00') AS MTRFAMB_KMDLMKOTA", false);
		$this->db->select("TO_CHAR(NVL(MTRFAMB_KMLUARKOTA,0), 'fm999999999990.00') AS MTRFAMB_KMLUARKOTA", false);
		$this->db->select("TO_CHAR(NVL(MTRFAMB_AIRPORT,0), 'fm999999999990.00') AS MTRFAMB_AIRPORT", false);
		$this->db->select("TO_CHAR(NVL(MTRFAMB_PERSEN_PP,0), 'fm999999999990.00') AS MTRFAMB_PERSEN_PP", false);
        $this->db->select("TO_CHAR(NVL(MTRFAMB_PENGALI_PP,0), 'fm999999999990.00') AS MTRFAMB_PENGALI_PP", false);
        
		$this->db->select("TO_CHAR(NVL(MTRFAMB_TRF_PERAWAT,0), 'fm999999999990.00') AS MTRFAMB_TRF_PERAWAT", false);
		$this->db->select("TO_CHAR(NVL(MTRFAMB_TRF_DOKTER,0), 'fm999999999990.00') AS MTRFAMB_TRF_DOKTER", false);
		$this->db->select("TO_CHAR(NVL(MTRFAMB_TRF_DOKTERSP,0), 'fm999999999990.00') AS MTRFAMB_TRF_DOKTERSP", false);
		$this->db->select("TO_CHAR(NVL(MTRFAMB_TRF_PERAWAT_LUAR,0), 'fm999999999990.00') AS MTRFAMB_TRF_PERAWAT_LUAR", false);
		$this->db->select("TO_CHAR(NVL(MTRFAMB_TRF_DOKTER_LUAR,0), 'fm999999999990.00') AS MTRFAMB_TRF_DOKTER_LUAR", false);
		$this->db->select("TO_CHAR(NVL(MTRFAMB_TRF_DOKTERSP_LUAR,0), 'fm999999999990.00') AS MTRFAMB_TRF_DOKTERSP_LUAR", false);
        
        $this->db->select("MTRFAMB_ISSUPLEMEN,");

		$this->db->select("TO_CHAR(MTRFAMB_TGL_AWAL, 'DD/MM/YYYY') AS MTRFAMB_TGL_AWAL,", false);
		$this->db->select("TO_CHAR(MTRFAMB_TGL_AKHIR, 'DD/MM/YYYY') AS MTRFAMB_TGL_AKHIR,", false);
		$this->db->select("MST_PRODUK_MPRO_KODE", false); 
		$this->db->select("MTRFAMB_ISAKTIF", false); 
		$this->db->select("MPRO_KODE", false);
		$this->db->select("MPRO_NAMA", false);
		$this->db->from('MST_TARIF_AMBULANCE');
		$this->db->join('MST_PRODUK', 'MST_TARIF_AMBULANCE.MST_PRODUK_MPRO_KODE = MST_PRODUK.MPRO_KODE', 'inner');
		$this->db->where("(MST_PRODUK_MPRO_KODE LIKE '%$q%' OR LOWER(MPRO_NAMA) LIKE '%$q%')", null, false);
		$this->db->where('MTRFAMB_ISAKTIF', '1', true);
		$this->db->where('SYSDATE BETWEEN MTRFAMB_TGL_AWAL AND MTRFAMB_TGL_AKHIR', null, false);
		$this->db->order_by('MPRO_NAMA', 'asc'); 

		if (!empty($tipe)) {
			$this->db->where('REF_KATEGORI_PLY_RKPL_KODE', $tipe, true);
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
            $isTanggalAkhirValid=true;
			$this->db->trans_begin();
			$userid = $this->session->userdata('userid') ;
			$mpro_kode = $inputs['produk']['mpro_kode'];
			$deleteSql = "
				DELETE FROM MST_TARIF_AMBULANCE WHERE MST_PRODUK_MPRO_KODE = '$mpro_kode'
			";
			$this->db->query($deleteSql);
			if (!empty($inputs['tarif'])) {
				foreach ($inputs['tarif'] as $key => $value) {
                    
                    $mtrfamb_kode = !empty($value['mtrfamb_kode']) ? "'".$value['mtrfamb_kode']."'" : 'SC_MST_TARIF_AMBULANCE.nextval'; 
					$tgl_awal = $value['tgl_awal'];
                    $tgl_akhir = $value['tgl_akhir']; 
                     
                    if(empty($tgl_awal) || empty($tgl_akhir)){
                        $isTanggalAkhirValid=false;
                        break;
                    }

					$tarif_dalamkota = number_format((empty($value['tarif_dalamkota'])? 0 : $value['tarif_dalamkota']),2,'.','');
					$tarif_luarkota = number_format((empty($value['tarif_luarkota'])? 0 : $value['tarif_luarkota']),2,'.','');
					$km_dalamkota = number_format((empty($value['km_dalamkota'])? 0 : $value['km_dalamkota']),2,'.','');
					$km_luarkota = number_format((empty($value['km_luarkota'])? 0 : $value['km_luarkota']),2,'.','');
                    $tarif_airport = number_format((empty($value['tarif_airport'])? 0 : $value['tarif_airport']),2,'.','');

                    
                    $tarif_persenpp = number_format((empty($value['tarif_persenpp'])? 0 : $value['tarif_persenpp']),2,'.','');
                    $tarif_pengali = number_format((empty($value['tarif_pengali'])? 0 : $value['tarif_pengali']),2,'.','');
                    $tarif_perawat = number_format((empty($value['tarif_perawat'])? 0 : $value['tarif_perawat']),2,'.','');
                    $tarif_dokter = number_format((empty($value['tarif_dokter'])? 0 : $value['tarif_dokter']),2,'.','');
                    $tarif_doktersp = number_format((empty($value['tarif_doktersp'])? 0 : $value['tarif_doktersp']),2,'.','');
                    $tarif_perawatluar = number_format((empty($value['tarif_perawatluar'])? 0 : $value['tarif_perawatluar']),2,'.','');
                    $tarif_dokterluar = number_format((empty($value['tarif_dokterluar'])? 0 : $value['tarif_dokterluar']),2,'.','');
                    $tarif_dokterspluar = number_format((empty($value['tarif_dokterspluar'])? 0 : $value['tarif_dokterspluar']),2,'.',''); 
                    
                    $issuplemen = $value['issuplemen'] == 'true' ? '1' : '0'; 

                    $is_aktif = $value['is_aktif'] == 'true' ? '1' : '0'; 
					$insertSql = "
                        INSERT INTO MST_TARIF_AMBULANCE 
                        (
                            MTRFAMB_KODE, 
                            MTRFAMB_TGL_AWAL, 
                            MTRFAMB_TGL_AKHIR,  
                            MTRFAMB_DLMKOTA, 
                            MTRFAMB_LUARKOTA, 
                            MTRFAMB_KMDLMKOTA, 
                            MTRFAMB_KMLUARKOTA, 
                            MTRFAMB_AIRPORT, 
                             
                            MTRFAMB_PERSEN_PP, 
                            MTRFAMB_PENGALI_PP, 
                            MTRFAMB_TRF_PERAWAT, 
                            MTRFAMB_TRF_DOKTER, 
                            MTRFAMB_TRF_DOKTERSP, 
                            MTRFAMB_TRF_PERAWAT_LUAR, 
                            MTRFAMB_TRF_DOKTER_LUAR, 
                            MTRFAMB_TRF_DOKTERSP_LUAR, 

                            MTRFAMB_ISSUPLEMEN,  
                            MTRFAMB_LASTUPDATE, 
                            MTRFAMB_USERUPDATE, 
                            MST_PRODUK_MPRO_KODE,
                            MTRFAMB_ISAKTIF)
						VALUES (
							$mtrfamb_kode, 
							TO_DATE('$tgl_awal 00:00:00', 'DD/MM/YYYY HH24:MI:SS'), 
                            TO_DATE('$tgl_akhir 23:59:59', 'DD/MM/YYYY HH24:MI:SS'), 
                             
							TO_NUMBER('$tarif_dalamkota', 'fm999999999999D99', ' NLS_NUMERIC_CHARACTERS = ''.,'''), 
							TO_NUMBER('$tarif_luarkota', 'fm999999999999D99', ' NLS_NUMERIC_CHARACTERS = ''.,'''), 
							TO_NUMBER('$km_dalamkota', 'fm999999999999D99', ' NLS_NUMERIC_CHARACTERS = ''.,'''), 
							TO_NUMBER('$km_luarkota', 'fm999999999999D99', ' NLS_NUMERIC_CHARACTERS = ''.,'''), 
                            TO_NUMBER('$tarif_airport', 'fm999999999999D99', ' NLS_NUMERIC_CHARACTERS = ''.,'''), 
                            
                            TO_NUMBER('$tarif_persenpp', 'fm999999999999D99', ' NLS_NUMERIC_CHARACTERS = ''.,'''), 
                            TO_NUMBER('$tarif_pengali', 'fm999999999999D99', ' NLS_NUMERIC_CHARACTERS = ''.,'''), 
                            TO_NUMBER('$tarif_perawat', 'fm999999999999D99', ' NLS_NUMERIC_CHARACTERS = ''.,'''), 
                            TO_NUMBER('$tarif_dokter', 'fm999999999999D99', ' NLS_NUMERIC_CHARACTERS = ''.,'''), 
                            TO_NUMBER('$tarif_doktersp', 'fm999999999999D99', ' NLS_NUMERIC_CHARACTERS = ''.,'''), 
                            TO_NUMBER('$tarif_perawatluar', 'fm999999999999D99', ' NLS_NUMERIC_CHARACTERS = ''.,'''), 
                            TO_NUMBER('$tarif_dokterluar', 'fm999999999999D99', ' NLS_NUMERIC_CHARACTERS = ''.,'''), 
                            TO_NUMBER('$tarif_dokterspluar', 'fm999999999999D99', ' NLS_NUMERIC_CHARACTERS = ''.,'''), 
                            $issuplemen, 
							sysdate, 
							$userid, 
							'$mpro_kode',  
                            $is_aktif
                            )
					";

                    //var_dump($insertSql);
                    $result = $this->db->query($insertSql);
				}
				if ($this->db->trans_status() === TRUE) {
                    if($isTanggalAkhirValid){
                        $this->db->trans_commit();
                        $res['status'] = 1;
                        $res['msg'] = 'Berhasil mengupdate data.'; 
                    }else{ 
                        $this->db->trans_rollback();
                        $res['status'] = 0;
                        $res['msg'] = 'Silahkan lengkapi tanggal awal dan tanggal akhir!';
                    }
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
			$res['msg'] = 'Error mengupdate data tarif!';// . $e;
		}
		return $res;
	}
 

	function get_tarif() {
	$this->db->select('
	MTRFAMB_KODE, 
	MTRFAMB_TGL_AWAL, 
	MTRFAMB_TGL_AKHIR, 
	MTRFAMB_DLMKOTA, 
	MTRFAMB_LUARKOTA, 
	MTRFAMB_KMDLMKOTA, 
	MTRFAMB_KMLUARKOTA, 
	MTRFAMB_AIRPORT, 
	MTRFAMB_PERSEN_PP, 
	MTRFAMB_PENGALI_PP, 
	MTRFAMB_TRF_PERAWAT, 
	MTRFAMB_TRF_DOKTER, 
	MTRFAMB_TRF_DOKTERSP, 
	MTRFAMB_TRF_PERAWAT_LUAR, 
	MTRFAMB_TRF_DOKTER_LUAR, 
	MTRFAMB_TRF_DOKTERSP_LUAR, 
	MTRFAMB_ISSUPLEMEN, 
	MTRFAMB_ISAKTIF, 
	MTRFAMB_LASTUPDATE, 
	MTRFAMB_USERUPDATE, 
	MST_PRODUK_MPRO_KODE,
	MST_PRODUK.MPRO_NAMA', false);
	$this->db->from('MST_TARIF_AMBULANCE');
	$this->db->join('MST_PRODUK', 'MST_TARIF_AMBULANCE.MST_PRODUK_MPRO_KODE = MST_PRODUK.MPRO_KODE', 'left');
	$this->db->join('MST_USER', 'MST_TARIF_AMBULANCE.MTRFAMB_USERUPDATE = MST_USER.MU_USERID', 'left');
	$this->db->order_by("CAST(MTRFAMB_KODE AS INTEGER)", "asc"); 
		$qry = $this->db->get();
		return $qry;
	}
	
	function get_tarif_ambulance_by_id($id) {
	$this->db->select('
	MTRFAMB_KODE, 
	MTRFAMB_TGL_AWAL, 
	MTRFAMB_TGL_AKHIR, 
	MTRFAMB_DLMKOTA, 
	MTRFAMB_LUARKOTA, 
	MTRFAMB_KMDLMKOTA, 
	MTRFAMB_KMLUARKOTA, 
	MTRFAMB_AIRPORT, 
	MTRFAMB_PERSEN_PP, 
	MTRFAMB_PENGALI_PP, 
	MTRFAMB_TRF_PERAWAT, 
	MTRFAMB_TRF_DOKTER, 
	MTRFAMB_TRF_DOKTERSP, 
	MTRFAMB_TRF_PERAWAT_LUAR, 
	MTRFAMB_TRF_DOKTER_LUAR, 
	MTRFAMB_TRF_DOKTERSP_LUAR, 
	MTRFAMB_ISSUPLEMEN, 
	MTRFAMB_ISAKTIF, 
	MTRFAMB_LASTUPDATE, 
	MTRFAMB_USERUPDATE, 
	MST_PRODUK_MPRO_KODE,
	MST_PRODUK.MPRO_NAMA', false);
	$this->db->from('MST_TARIF_AMBULANCE');
	$this->db->join('MST_PRODUK', 'MST_TARIF_AMBULANCE.MST_PRODUK_MPRO_KODE = MST_PRODUK.MPRO_KODE', 'left');
	$this->db->join('MST_USER', 'MST_TARIF_AMBULANCE.MTRFAMB_USERUPDATE = MST_USER.MU_USERID', 'left');
	$this->db->where('MTRFAMB_KODE', $id); 
	$this->db->order_by("CAST(MTRFAMB_KODE AS INTEGER)", "asc"); 
		$qry = $this->db->get();
		return $qry;
	}
	
	function insert($data) {
	$qry = $this->db->insert('MST_TARIF_AMBULANCE', $data);
	return "1";
	}
	
	function update($data) {
	$this->db->where('MTRFAMB_KODE', $id, true);
	$qry = $this->db->update('MST_TARIF_AMBULANCE', $data); 
	return "1";
	}
	
	function delete($id) {
		$this->db->delete('MTRFAMB_KODE', array('MST_TARIF_AMBULANCE' => $id)); 
	return "1";
	}
 

  function getAllProduk() {
	$this->db->select('MPRO_KODE, MPRO_NAMA, MPRO_PARENT, MPRO_ISAKTIF, MPRO_ISGENERAL, REF_KATEGORI_PLY_RKPL_KODE, RKPL_NAMA, MPRO_ISGROUP, REF_KLAS_TIND_RKTIND_KODE, RKTIND_NAMA', false);
	$this->db->from('MST_PRODUK');
	$this->db->join('REF_KATEGORI_PLY', 'MST_PRODUK.REF_KATEGORI_PLY_RKPL_KODE = REF_KATEGORI_PLY.RKPL_KODE', 'left');
	$this->db->join('REF_KLASIFIKASI_TINDAKAN', 'MST_PRODUK.REF_KLAS_TIND_RKTIND_KODE = REF_KLASIFIKASI_TINDAKAN.RKTIND_KODE', 'left');
	$qry = $this->db->get();
		return $qry;
	}
  
	function getProdukTree($q) {
		$q=strtolower($q);
	$query = "SELECT MPRO_KODE,MPRO_NAMA,MPRO_PARENT,MPRO_ISGROUP,MPRO_ISAKTIF
	FROM MST_PRODUK A 
	INNER JOIN MAP_AUTOTARIF_AMBULANCE B ON A.MPRO_KODE=B.MST_PRODUK_MPRO_KODE 
	WHERE (LOWER(MPRO_NAMA||MPRO_KODE) LIKE '%". $q ."%' OR LOWER(MPRO_KODE) LIKE '%". $q ."%') ORDER BY MPRO_PARENT,MPRO_KODE ";
	$data = $this->db->query($query)->result() ;
	return $data;
	}
  
	function getTarifByProduk() {
	$this->db->select('MTRFAMB_KODE,MPRO_KODE,MPRO_NAMA,MPRO_PARENT,MTRFAMB_DLMKOTA,MTRFAMB_TGL_AWAL, MTRFAMB_TGL_AKHIR,MTRFAMB_LUARKOTA,MTRFAMB_KMDLMKOTA,MTRFAMB_KMLUARKOTA,MTRFAMB_AIRPORT,MTRFAMB_PERSEN_PP,MTRFAMB_PENGALI_PP,MTRFAMB_LASTUPDATE,MTRFAMB_USERUPDATE,MU_USERNAME,MPRO_NAMA,MTRFAMB_ISSUPLEMEN,MTRFAMB_ISAKTIF', false);
	$this->db->from('MST_PRODUK');
	$this->db->join('MST_TARIF_AMBULANCE', 'MST_PRODUK.MPRO_KODE = MST_TARIF_AMBULANCE.MST_PRODUK_MPRO_KODE', 'left');
	$this->db->join('MST_USER', 'MST_TARIF_AMBULANCE.MTRFAMB_USERUPDATE = MST_USER.MU_USERID', 'left'); 
	$this->db->order_by("MPRO_PARENT", "asc"); 
	$this->db->order_by("MPRO_KODE", "asc"); 
		$qry = $this->db->get();
		return $qry;
	}

  function updateCol($col, $val, $key, $isJasa){
	if($isJasa){
	  $qry = $this->ora_call_procedure_cursor('VIEW_TARIF', array(":pTipe" => "byid", ":pParam" => $key, ":pcursor" => ""));
	  while ($row = oci_fetch_array($qry, OCI_RETURN_LOBS)){
		$newVal = $row['MTRFAMB_DLMKOTA'] + $val - $row[$col];
	  }     
	  $data = array(
		$col => $val,
		"MTRFAMB_DLMKOTA" => $newVal,
		"MTRFAMB_USERUPDATE" => $this->session->userdata('userid')
	  );
	}else{      
	  $data = array(
		$col => $val,
		"MTRFAMB_USERUPDATE" => $this->session->userdata('userid')
	  );
	}
	
	$this->db->where('MTRFAMB_KODE',$key);
	$this->db->update('MST_TARIF_AMBULANCE',$data);
  }
  
	function getTglEntry() {
	$query = "SELECT SUBSTR(MTRFAMB_LASTUPDATE,0,9) AS TGL_ENTRY FROM MST_TARIF_AMBULANCE
		WHERE MTRFAMB_ISAKTIF IS NULL
		GROUP BY SUBSTR(MTRFAMB_LASTUPDATE,0,9)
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
		$this->db->select('MTRFAMB_KODE,MST_PRODUK_MPRO_KODE,MTRFAMB_DLMKOTA,MTRFAMB_TGL_AWAL,MTRFAMB_TGL_AKHIR,
			  MTRFAMB_LUARKOTA,MTRFAMB_KMDLMKOTA,MTRFAMB_KMLUARKOTA,MTRFAMB_AIRPORT,MTRFAMB_PERSEN_PP,MTRFAMB_PENGALI_PP,MTRFAMB_LASTUPDATE,
			  MTRFAMB_USERUPDATE,MU_USERNAME,MPRO_NAMA,MTRFAMB_ISSUPLEMEN,MTRFAMB_ISAKTIF', false);
		$this->db->from('MST_TARIF_AMBULANCE');
		$this->db->join('MST_PRODUK', 'MST_PRODUK.MPRO_KODE=MST_TARIF_AMBULANCE.MST_PRODUK_MPRO_KODE','LEFT');
		$this->db->join('MST_USER', 'MST_USER.MU_USERID=MST_TARIF_AMBULANCE.MTRFAMB_USERUPDATE','LEFT');
	$clause = '';
	if(!empty($nama)){
	  $clause = "lOWER(MPRO_NAMA) LIKE LOWER('%".$nama."%')";
	}
	if(!empty($tgl)){
	  if(!empty($clause)) $clause = $clause + " OR ";
	  $clause = "SUBSTR(MTRFAMB_TGL_AWAL,0,9) = '".dateInternational($tgl)."'";
	}
	$this->db->where($clause,NULL,FALSE);
	$this->db->order_by("MTRFAMB_KODE", "asc");
	$qry = $this->db->get()->result();  
	
		return $qry;
	}
}
