<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of mst_paket_produk_model
 *
 * @author arbudt
 */
class Mst_paket_produk_model extends MY_Model {

	//put your code here
	function __construct() {
		parent::__construct();
	}

	/*
	 * master rekanan
	 */
    
	function dataRegGroupByFilter($filter) {
		$addWhere = '';
		if (!empty($filter['instalasi'])) {
			$addWhere .= " AND A.MINS_KODE = '" . $filter['instalasi'] . "'";
		}
		if (!empty($filter['key'])) {
			$addWhere .= " AND (lower(A.MPPRO_KODE) LIKE '%" . strtolower($filter['key']) . "%' OR lower(A.MPPRO_NAMA_PAKET) LIKE '%" . strtolower($filter['key']) . "%' OR lower(B.MINS_NAMA) LIKE '%" . strtolower($filter['key']) . "%')";
        }
         
		$query = $this->db->query("
        SELECT
            1 AS IS_SIMPAN,
            MPPRO_KODE AS KODE,
            MPPRO_NAMA_PAKET AS NAMA,
            MPPRO_TIPE_TIND AS TIPE_TIND_KODE, 
            '' AS TIPE_TIND_NAMA, 
            MPPRO_ISAKTIF AS IS_AKTIF,
            MPPRO_LASTUPDATE,
            MPPRO_USERUPDATE,
            MST_UNIT_INST_MINS_KODE AS MINS_KODE,
            MINS_NAMA||'('||MST_UNIT_INST_MINS_KODE||')' AS MINS_NAMA,
            MPPRO_NO_CETAK_GABUNG AS NO_CETAK_GABUNG,
            MPPRO_STATUS_CETAK_KWITANSI AS STATUS_CETAK_KWITANSI,
            '' AS STATUS_CETAK_KWITANSI_NAMA,
            MPPRO_IS_ALLOW_ONLINE_RSV AS IS_ALLOW_ONLINE_RSV
            FROM
            MST_PAKET_PRODUK A
            LEFT JOIN mst_unit_instalasi B ON A.MST_UNIT_INST_MINS_KODE=b.MINS_KODE  
			WHERE A.MPPRO_KODE IS NOT NULL
			$addWhere
			ORDER BY CAST(A.MPPRO_KODE AS INTEGER) ASC
			");
		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return NULL;
		}
	}
   
     
    function dataTipeTindakanNamaByCode($kode) { 
        $dataTipeTindakan=$this->mst_paket_produk_model->dataTipeTindakan();
        if (!empty($dataTipeTindakan)) {
			foreach ($dataTipeTindakan as $row) {
				  if($row["TIPE_TIND_KODE"]==$kode){
                      return $row["TIPE_TIND_NAMA"]; 
                  }
			}
		} 
      }

    function dataTipeTindakan() { 
      return  array(
          array("TIPE_TIND_KODE"=>"1","TIPE_TIND_NAMA"=>"Tindakan Bedah Operatif"),
          array("TIPE_TIND_KODE"=>"2","TIPE_TIND_NAMA"=>"Tindakan Bedah Non Operatif"),
          array("TIPE_TIND_KODE"=>"3","TIPE_TIND_NAMA"=>"Visite"),
          array("TIPE_TIND_KODE"=>"4","TIPE_TIND_NAMA"=>"Penunjang"),
          array("TIPE_TIND_KODE"=>"5","TIPE_TIND_NAMA"=>"Pendaftaran"),
          array("TIPE_TIND_KODE"=>"6","TIPE_TIND_NAMA"=>"Pemeriksaan"),
          array("TIPE_TIND_KODE"=>"7","TIPE_TIND_NAMA"=>"Penunjang lain"),
          array("TIPE_TIND_KODE"=>"8","TIPE_TIND_NAMA"=>"Gas Medis"),
          array("TIPE_TIND_KODE"=>"9","TIPE_TIND_NAMA"=>"Sewa Kamar"),
          array("TIPE_TIND_KODE"=>"10","TIPE_TIND_NAMA"=>"Sterilisasi"),
          array("TIPE_TIND_KODE"=>"11","TIPE_TIND_NAMA"=>"Anestesi"),
          array("TIPE_TIND_KODE"=>"12","TIPE_TIND_NAMA"=>"Perawatan On Call"),
          array("TIPE_TIND_KODE"=>"99","TIPE_TIND_NAMA"=>"Konsultasi Online"), 
          array("TIPE_TIND_KODE"=>"0","TIPE_TIND_NAMA"=>"All"), 
        ); 
    } 
   
    function dataStatusCetakKwitansiNamaByCode($kode) { 
        $dataStatusCetakKwitansi=$this->mst_paket_produk_model->dataStatusCetakKwitansi();
        if (!empty($dataStatusCetakKwitansi)) {
			foreach ($dataStatusCetakKwitansi as $row) {
				  if($row["STATUS_CETAK_KWITANSI_KODE"]==$kode){
                      return $row["STATUS_CETAK_KWITANSI_NAMA"]; 
                  }
			}
		} 
      }

    function dataStatusCetakKwitansi() { 
      return  array(
          array("STATUS_CETAK_KWITANSI_KODE"=>"1","STATUS_CETAK_KWITANSI_NAMA"=>"Cetak Nama Paket"),
          array("STATUS_CETAK_KWITANSI_KODE"=>"2","STATUS_CETAK_KWITANSI_NAMA"=>"Cetak Detail Paket"),
          array("STATUS_CETAK_KWITANSI_KODE"=>"A","STATUS_CETAK_KWITANSI_NAMA"=>"Cetak Semuanya (nama paket dan detail)"), 
        ); 
    } 
	/*
	 * data produk penunjang by filter
	 */

	function dataProdukByFilter($filter = array()) {
		$addWhere = '';
		if (!empty($filter['kodeGroup'])) {
			$addWhere .= " AND MDTP.REF_GRP_TND_PNJG_RGTPN_KD = '" . $filter['kodeGroup'] . "'";
		}
		if (!empty($filter['key'])) {
			$addWhere .= " AND (lower(MPRO.MPRO_NAMA) LIKE '%" . strtolower($filter['key']) . "%' OR lower(MPRO.MPRO_KODE) LIKE '%" . strtolower($filter['key']) . "%')";
		}
		$query = $this->db->query("
			SELECT 
			MPRO.MPRO_KODE AS KODE,
			MPRO.MPRO_NAMA AS NAMA
			FROM MST_DET_TIND_PENUNJANG MDTP
			JOIN MST_PRODUK MPRO ON MPRO.MPRO_KODE = MDTP.MST_PROD_MPRO_KODE
			WHERE MDTP.MST_PROD_MPRO_KODE IS NOT NULL
			$addWhere
			ORDER BY MPRO.MPRO_NAMA ASC
			");
		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return NULL;
		}
	}

	/*
	 * data detailPaket Produk penunjang by filter
	 */

	function dataPaketProdukByFilter($filter = array()) {
		$addWhere = '';
		if (!empty($filter['kodeGroup'])) {
			$addWhere .= " AND A.MST_PKT_PRD_MPPRO_KODE = '" . $filter['kodeGroup'] . "'";
		}
		if (!empty($filter['key'])) {
			$addWhere .= " AND (lower(B.MPRO_NAMA) LIKE '%" . strtolower($filter['key']) . "%' OR lower(B.MPRO_KODE) LIKE '%" . strtolower($filter['key']) . "%')";
		}
		$query = $this->db->query("
            SELECT  
                A.DMPRO_KODE AS ID_SIMPAN,
                A.DMPRO_KODE, 
                A.MST_PKT_PRD_MPPRO_KODE, 
                A0.MPPRO_NAMA_PAKET, 
                A.MST_PRODUK_MPRO_KODE, 
                B.MPRO_NAMA,
                A.DMPRO_ISAKTIF, 
                A.DMPRO_LASTUPDATE, 
                A.DMPRO_USERUPDATE, 
                A.REF_GRP_TND_PNJG_RGTPN_KD, 
                C.RGTPEN_NAMA||(CASE WHEN C.RGTPEN_NAMA IS NULL THEN '' ELSE '('||A.REF_GRP_TND_PNJG_RGTPN_KD||')' END) AS RGTPEN_NAMA, 
                A.DMPRO_IS_INPUT_PELAKSANA, 
                A.DMPRO_IS_PENUNJANG, 
                A.MST_UNIT_INSTALASI_MINS_KODE, 
                D.MINS_NAMA||(CASE WHEN D.MINS_NAMA IS NULL THEN '' ELSE '('||A.MST_UNIT_INSTALASI_MINS_KODE||')' END)  AS MINS_NAMA,
                A.DMPRO_IS_KHUSUS_PASIEN_BARU
            FROM DET_MST_PAKET_PRODUK A
                LEFT JOIN MST_PAKET_PRODUK A0 ON A.MST_PKT_PRD_MPPRO_KODE=A0.MPPRO_KODE 
                LEFT JOIN MST_PRODUK B ON A.MST_PRODUK_MPRO_KODE=B.MPRO_KODE 
                LEFT JOIN REF_GRUP_TIND_PENUNJANG C ON A.REF_GRP_TND_PNJG_RGTPN_KD=C.RGTPEN_KODE
                LEFT JOIN MST_UNIT_INSTALASI D ON A.MST_UNIT_INSTALASI_MINS_KODE=D.MINS_KODE
                WHERE A.DMPRO_KODE IS NOT NULL
                $addWhere
            ORDER BY B.MPRO_NAMA
			");
		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return NULL;
		}
	}

	/*
	 * data instalasi penunjang
	 */
	
			// SELECT 
		// DISTINCT
		// MUI.MINS_KODE AS KODE,
	    // MUI.MINS_KODE||' => '||MUI.MINS_NAMA AS NAMA
		// FROM MST_UNIT_INSTALASI MUI 
		// WHERE MINS_ISAKTIF=1
		// ORDER BY  MUI.MINS_KODE 
	function dataInstalasi() {
		$query = $this->db->query("
		SELECT 
		DISTINCT
		MUI.MINS_KODE AS KODE,
		MUI.MINS_NAMA||' ('||MUI.MINS_KODE||')' AS NAMA
		FROM MST_UNIT_INSTALASI MUI 
		WHERE MINS_ISAKTIF=1
		ORDER BY  MUI.MINS_KODE 
	
			");
		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return NULL;
		}
	}
 

 

	/*
	 * data Penunjang
	 */ 
	function dataPenunjang() {
		$query = $this->db->query("
            SELECT 
                RGTPEN_KODE, 
                RGTPEN_NAMA||' ('||RGTPEN_KODE||')' AS RGTPEN_NAMA, 
                MST_PRODUK_MPRO_KODE, 
                MST_UNIT_INSTALASI_MINS_KODE
            FROM REF_GRUP_TIND_PENUNJANG A
                     INNER JOIN MST_UNIT_INSTALASI B ON A.MST_UNIT_INSTALASI_MINS_KODE=B.MINS_KODE 
            WHERE RGTPEN_ISAKTIF=1
            AND RGTPEN_NOURUT IS NOT NULL
			");
		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return NULL;
		}
	}
 
    
	function dataProdukByKey($key = '') {
		$addWhere = '';
		if (!empty($key)) {
			$addWhere .= " AND (LOWER(MPRO.MPRO_NAMA) LIKE '%" . strtolower($key) . "%' OR LOWER(MPRO.MPRO_KODE) LIKE '%" . strtolower($key) . "%' OR LOWER(MPRO.MPRO_NAMA||' ('||MPRO.MPRO_KODE||')') LIKE '%" . strtolower($key) . "%')";
		}
		$query = $this->db->query("
			SELECT
			MPRO.MPRO_KODE AS KODE,
			MPRO.MPRO_NAMA||' ('||MPRO.MPRO_KODE||')' AS NAMA
			FROM MST_PRODUK MPRO
			WHERE MPRO.MPRO_ISAKTIF = '1'
			$addWhere
			ORDER BY MPRO.MPRO_NAMA ASC
			");
		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return NULL;
		}
	}

    
    function getLastCode(){ 
        $this->db->select('MAX(CAST(DMPRO_KODE AS INTEGER))+1 As DMPRO_KODE');
        $this->db->from('DET_MST_PAKET_PRODUK');  
        $this->db->where("REGEXP_LIKE (DMPRO_KODE, '^[0-9]+$')"); 
        $qry = $this->db->get();
        $ret = $qry->row()->DMPRO_KODE;
        return $ret; 
    }
    /*
	 * proses simapn data detailPaket Produk penunjang
	 */

	function simpanDataPaketProduk($kodeGroup, $detailPaketProduk) {   
		$userid = $this->session->userdata('userid');
		$message = '';
		if (!empty($detailPaketProduk) && !empty($kodeGroup)) {
			/*
			 * validasi
			 */
			$isValid = TRUE;
			$messageValidasi = '';
			$j = 0;
			while ($j < count($detailPaketProduk)) {
				$idSimpan = !empty($detailPaketProduk[$j]['ID_SIMPAN']) ? $detailPaketProduk[$j]['ID_SIMPAN'] : NULL;
				$kodeProduk = !empty($detailPaketProduk[$j]['MST_PRODUK_MPRO_KODE']) ? $detailPaketProduk[$j]['MST_PRODUK_MPRO_KODE'] : NULL;
				$isEdit = intval(!empty($detailPaketProduk[$j]['IS_EDIT']) ? $detailPaketProduk[$j]['IS_EDIT'] : '0');
				if (empty($kodeProduk)) {
					$isValid = FALSE;
					$messageValidasi .= '<p>Nama Produk harus diisi</p>';
				}
				$j++;
			}
			if ($isValid == FALSE) {
				$message .= $messageValidasi . '<p>Silahkan perbaiki data</p>';
			}
			/*
			 * end validasi
			 */
			if ($isValid == TRUE) {
				$this->db->trans_begin();
				$status = TRUE;
				$i = 0;
				while ($i < count($detailPaketProduk) && $status == TRUE) {
					$idSimpan = !empty($detailPaketProduk[$i]['ID_SIMPAN']) ? $detailPaketProduk[$i]['ID_SIMPAN'] : NULL;
                 
                    $AKSI_HAPUS = !empty($detailPaketProduk[$i]['AKSI_HAPUS']) ? $detailPaketProduk[$i]['AKSI_HAPUS'] : NULL; 
                    $DMPRO_ISAKTIF = !empty($detailPaketProduk[$i]['DMPRO_ISAKTIF']) ? $detailPaketProduk[$i]['DMPRO_ISAKTIF'] : 0;
                    $DMPRO_IS_INPUT_PELAKSANA = !empty($detailPaketProduk[$i]['DMPRO_IS_INPUT_PELAKSANA']) ? $detailPaketProduk[$i]['DMPRO_IS_INPUT_PELAKSANA'] : 0;
                    $DMPRO_IS_KHUSUS_PASIEN_BARU = !empty($detailPaketProduk[$i]['DMPRO_IS_KHUSUS_PASIEN_BARU']) ? $detailPaketProduk[$i]['DMPRO_IS_KHUSUS_PASIEN_BARU'] : 0;
                    $DMPRO_IS_PENUNJANG = !empty($detailPaketProduk[$i]['DMPRO_IS_PENUNJANG']) ? $detailPaketProduk[$i]['DMPRO_IS_PENUNJANG'] : 0;
                    //$DMPRO_KODE = !empty($detailPaketProduk[$i]['DMPRO_KODE']) ? $detailPaketProduk[$i]['DMPRO_KODE'] : NULL;
                    $MST_PRODUK_MPRO_KODE = !empty($detailPaketProduk[$i]['MST_PRODUK_MPRO_KODE']) ? $detailPaketProduk[$i]['MST_PRODUK_MPRO_KODE'] : NULL;
                    $MST_UNIT_INSTALASI_MINS_KODE = !empty($detailPaketProduk[$i]['MINS_NAMA']) ? $detailPaketProduk[$i]['MINS_NAMA'] : NULL;
                    $REF_GRP_TND_PNJG_RGTPN_KD = !empty($detailPaketProduk[$i]['RGTPEN_NAMA']) ? $detailPaketProduk[$i]['RGTPEN_NAMA'] : NULL;
                    
                    $data_Mins_Code =  explode("(",$MST_UNIT_INSTALASI_MINS_KODE) ;
                    $lastData_Mins_Code = count($data_Mins_Code)-1;
                    $MST_UNIT_INSTALASI_MINS_KODE = str_replace(")","",$data_Mins_Code[$lastData_Mins_Code]);

                    $data_Penunjang_Code =  explode("(",$REF_GRP_TND_PNJG_RGTPN_KD) ;
                    $lastData_Penunjang_Code  = count($data_Penunjang_Code)-1;
                    $REF_GRP_TND_PNJG_RGTPN_KD = str_replace(")","",$data_Penunjang_Code[$lastData_Penunjang_Code]);



					$isEdit = intval(!empty($detailPaketProduk[$i]['IS_EDIT']) ? $detailPaketProduk[$i]['IS_EDIT'] : '0');
                    $userid = $this->session->userdata('userid') ;
                    if (!empty($idSimpan)) {
						/*
						 * update detail
						 */
						if ($isEdit == 1) {
							$updateDetail = array(
                                'DMPRO_ISAKTIF' => $DMPRO_ISAKTIF,
                                'DMPRO_IS_INPUT_PELAKSANA' => $DMPRO_IS_INPUT_PELAKSANA,
                                'DMPRO_IS_KHUSUS_PASIEN_BARU' =>  $DMPRO_IS_KHUSUS_PASIEN_BARU,
                                'DMPRO_IS_PENUNJANG' =>  $DMPRO_IS_PENUNJANG, 
                                'DMPRO_ISAKTIF' =>  $DMPRO_ISAKTIF,
                                'MST_PKT_PRD_MPPRO_KODE' =>  $kodeGroup,
                                'MST_PRODUK_MPRO_KODE' =>  $MST_PRODUK_MPRO_KODE,
                                'MST_UNIT_INSTALASI_MINS_KODE' =>  $MST_UNIT_INSTALASI_MINS_KODE,
                                'REF_GRP_TND_PNJG_RGTPN_KD' =>  $REF_GRP_TND_PNJG_RGTPN_KD,
                                'DMPRO_USERUPDATE' =>  $userid, 
							);
							$this->db->set('DMPRO_LASTUPDATE', 'SYSDATE', FALSE); 
							$this->db->where('DMPRO_KODE', $idSimpan); 
							$this->db->update('DET_MST_PAKET_PRODUK', $updateDetail);
							if ($this->db->affected_rows() < 1) {
								$status = FALSE;
							}
						 

						}
					} else {
						/*
						 * new detail
						 */
						if (!empty($kodeGroup)) {
							$newDetail = array( 
								'MST_PKT_PRD_MPPRO_KODE' => $kodeGroup, 
								'DMPRO_ISAKTIF' => $DMPRO_ISAKTIF,
								'DMPRO_IS_INPUT_PELAKSANA' => $DMPRO_IS_INPUT_PELAKSANA,
								'DMPRO_IS_KHUSUS_PASIEN_BARU' =>  $DMPRO_IS_KHUSUS_PASIEN_BARU,
								'DMPRO_IS_PENUNJANG' =>  $DMPRO_IS_PENUNJANG, 
								'DMPRO_ISAKTIF' =>  $DMPRO_ISAKTIF, 
								'MST_PRODUK_MPRO_KODE' =>  $MST_PRODUK_MPRO_KODE,
								'MST_UNIT_INSTALASI_MINS_KODE' =>  $MST_UNIT_INSTALASI_MINS_KODE,
								'REF_GRP_TND_PNJG_RGTPN_KD' =>  $REF_GRP_TND_PNJG_RGTPN_KD,
								'DMPRO_USERUPDATE' =>  $userid,
							);

							$idSimpan = $this->mst_paket_produk_model->getLastCode();
							if(empty($idSimpan)){
								$idSimpan = '10000';
							}
							$this->db->set('DMPRO_KODE', $idSimpan);
							$this->db->set('DMPRO_LASTUPDATE', 'SYSDATE', FALSE); 
							$this->db->insert('DET_MST_PAKET_PRODUK', $newDetail);
							if ($this->db->affected_rows() < 1) {
								$status = FALSE;
							}
						}
					}
					$i++;
				}
				if ($this->db->trans_status() === FALSE || $status == FALSE) {
					$this->db->trans_rollback();
					return array(
						'status' => FALSE,
						'message' => $message
					);
				} else {
					$this->db->trans_commit();
					return array(
						'status' => TRUE,
						'message' => 'Proses Berhasil'
					);
				}
			} else {
				return array(
					'status' => FALSE,
					'message' => "$message"
				);
			}
		} else {
			return array(
				'status' => TRUE,
				'message' => 'Tidak ada data detail'
			);
		}
	}

	/*
	 * proses simapn data groupPaket Produk penunjang
	 */

	function simpanDataGroupTindakanPenunjang($detailGroup) {
		$message = '';
		$userid = $this->session->userdata('userid');
		if (!empty($detailGroup)) {
			/*
			 * validasi kode
			 */
			$isValid = TRUE;
			$dataNewKode = array();
			$messageValidasi = '';
			$j = 0;
			while ($j < count($detailGroup)) { 

				$isSimpan = intval(!empty($detailGroup[$j]['IS_SIMPAN']) ? $detailGroup[$j]['IS_SIMPAN'] : '0');
				$kodeGroup = !empty($detailGroup[$j]['KODE']) ? $detailGroup[$j]['KODE'] : NULL;
                $namaGroup = !empty($detailGroup[$j]['NAMA']) ? $detailGroup[$j]['NAMA'] : NULL;
                $MPPRO_TIPE_TIND = !empty($detailGroup[$j]['TIPE_TIND_NAMA']) ? $detailGroup[$j]['TIPE_TIND_NAMA'] : NULL;
                $STATUS_CETAK_KWITANSI = !empty($detailGroup[$j]['STATUS_CETAK_KWITANSI_NAMA']) ? $detailGroup[$j]['STATUS_CETAK_KWITANSI_NAMA'] : NULL;
               
                $MST_UNIT_INST_MINS_KODE = !empty($detailGroup[$j]['MINS_NAMA']) ? $detailGroup[$j]['MINS_NAMA'] : NULL;   
 
                $data_MST_UNIT_INST_MINS_KODE =  explode("(",$MST_UNIT_INST_MINS_KODE) ;
                $lastData_MST_UNIT_INST_MINS_KODE = count($data_MST_UNIT_INST_MINS_KODE)-1;
                $MST_UNIT_INST_MINS_KODE = str_replace(")","",$data_MST_UNIT_INST_MINS_KODE[$lastData_MST_UNIT_INST_MINS_KODE]);

                $data_MPPRO_TIPE_TIND =  explode("(",$MPPRO_TIPE_TIND) ;
                $lastData_MPPRO_TIPE_TIND = count($data_MPPRO_TIPE_TIND)-1;
                $MPPRO_TIPE_TIND = str_replace(")","",$data_MPPRO_TIPE_TIND[$lastData_MPPRO_TIPE_TIND]);

                $data_STATUS_CETAK_KWITANSI=  explode("(",$STATUS_CETAK_KWITANSI) ;
                $lastData_STATUS_CETAK_KWITANSI = count($data_STATUS_CETAK_KWITANSI)-1;
                $STATUS_CETAK_KWITANSI = str_replace(")","",$data_STATUS_CETAK_KWITANSI[$lastData_STATUS_CETAK_KWITANSI]); 
		 
				$isEdit = intval(!empty($detailGroup[$j]['IS_EDIT']) ? $detailGroup[$j]['IS_EDIT'] : '0');
				if ($isEdit == 1) {
					if (empty($namaGroup)) {
						$isValid = FALSE;
						$messageValidasi .= '<p>Nama Group harus diisi</p>';
					}
					if (empty($MPPRO_TIPE_TIND)) {
						$isValid = FALSE;
						$messageValidasi .= '<p>Tipe tindakan harus diisi</p>';
					}
					if (empty($MST_UNIT_INST_MINS_KODE)) {
						$isValid = FALSE;
						$messageValidasi .= '<p>Instalasi harus diisi</p>';
					}
					if (empty($STATUS_CETAK_KWITANSI)) {
						$isValid = FALSE;
						$messageValidasi .= '<p>Status cetak kwitansi harus diisi</p>';
					}
					if ($isSimpan == 0) {
						/*
						 * cek kode group
						 */
						$queryCek = $this->db->query("SELECT MPPRO_KODE FROM MST_PAKET_PRODUK WHERE MPPRO_KODE = '$kodeGroup'");
						if ($queryCek->num_rows() > 0) {
							$isValid = FALSE;
							$messageValidasi .= '<p>Kode Group ' . $kodeGroup . ' sudah ada</p>';
						} else if (in_array($kodeGroup, $dataNewKode)) {
							$isValid = FALSE;
							$messageValidasi .= '<p>Kode Group ' . $kodeGroup . ' akan terjadi double data</p>';
						} else {
							array_push($dataNewKode, $kodeGroup);
						}
					}
				}
				$j++;
			}
			if ($isValid == FALSE) {
				$message .= $messageValidasi . '<p>Silahkan perbaiki data</p>';
			}
			/*
			 * end validasi
			 */
			if ($isValid == TRUE) {
				$this->db->trans_begin();
				$status = TRUE;
				$i = 0;
				while ($i < count($detailGroup) && $status == TRUE) {
             
				$isSimpan = intval(!empty($detailGroup[$i]['IS_SIMPAN']) ? $detailGroup[$i]['IS_SIMPAN'] : '0');
				$kodeGroup = !empty($detailGroup[$i]['KODE']) ? $detailGroup[$i]['KODE'] : NULL;
                $namaGroup = !empty($detailGroup[$i]['NAMA']) ? $detailGroup[$i]['NAMA'] : NULL;
                $MPPRO_TIPE_TIND = !empty($detailGroup[$i]['TIPE_TIND_NAMA']) ? $detailGroup[$i]['TIPE_TIND_NAMA'] : NULL;
                $MPPRO_ISAKTIF = !empty($detailGroup[$i]['IS_AKTIF']) ? $detailGroup[$i]['IS_AKTIF'] : NULL; 
                $MST_UNIT_INST_MINS_KODE = !empty($detailGroup[$i]['MINS_NAMA']) ? $detailGroup[$i]['MINS_NAMA'] : NULL;
                $MPPRO_NO_CETAK_GABUNG = !empty($detailGroup[$i]['NO_CETAK_GABUNG']) ? $detailGroup[$i]['NO_CETAK_GABUNG'] : NULL;
                $MPPRO_STATUS_CETAK_KWITANSI = !empty($detailGroup[$i]['STATUS_CETAK_KWITANSI_NAMA']) ? $detailGroup[$i]['STATUS_CETAK_KWITANSI_NAMA'] : NULL;
                $MPPRO_IS_ALLOW_ONLINE_RSV = !empty($detailGroup[$i]['IS_ALLOW_ONLINE_RSV']) ? $detailGroup[$i]['IS_ALLOW_ONLINE_RSV'] : 0;
          
 
                $data_MST_UNIT_INST_MINS_KODE =  explode("(",$MST_UNIT_INST_MINS_KODE) ;
                $lastData_MST_UNIT_INST_MINS_KODE = count($data_MST_UNIT_INST_MINS_KODE)-1;
                $MST_UNIT_INST_MINS_KODE = str_replace(")","",$data_MST_UNIT_INST_MINS_KODE[$lastData_MST_UNIT_INST_MINS_KODE]);
                
                $data_MPPRO_TIPE_TIND =  explode("(",$MPPRO_TIPE_TIND) ;
                $lastData_MPPRO_TIPE_TIND = count($data_MPPRO_TIPE_TIND)-1;
                $MPPRO_TIPE_TIND = str_replace(")","",$data_MPPRO_TIPE_TIND[$lastData_MPPRO_TIPE_TIND]);
                
                $data_STATUS_CETAK_KWITANSI=  explode("(",$MPPRO_STATUS_CETAK_KWITANSI) ;
                $lastData_STATUS_CETAK_KWITANSI = count($data_STATUS_CETAK_KWITANSI)-1;
                $MPPRO_STATUS_CETAK_KWITANSI = str_replace(")","",$data_STATUS_CETAK_KWITANSI[$lastData_STATUS_CETAK_KWITANSI]);  
                // // $status = FALSE; 
                $isEdit = intval(!empty($detailGroup[$i]['IS_EDIT']) ? $detailGroup[$i]['IS_EDIT'] : '0'); 
               
					if ($isEdit == 1) {
						if ($isSimpan == 1) {
							/*
							 * update detail
							 */ 
							$dataUpdate = array(
								'MPPRO_KODE' => $kodeGroup, 
								'MPPRO_NAMA_PAKET' => $namaGroup, 
								'MPPRO_TIPE_TIND' => $MPPRO_TIPE_TIND, 
								'MPPRO_ISAKTIF' => $MPPRO_ISAKTIF, 
								'MPPRO_USERUPDATE' => $userid, 
								'MST_UNIT_INST_MINS_KODE' => $MST_UNIT_INST_MINS_KODE, 
								'MPPRO_NO_CETAK_GABUNG' => $MPPRO_NO_CETAK_GABUNG, 
								'MPPRO_STATUS_CETAK_KWITANSI' => $MPPRO_STATUS_CETAK_KWITANSI, 
								'MPPRO_IS_ALLOW_ONLINE_RSV' => $MPPRO_IS_ALLOW_ONLINE_RSV,  
							);
							$this->db->set('MPPRO_LASTUPDATE', 'SYSDATE', FALSE);
							$this->db->where('MPPRO_KODE', $kodeGroup);
							$this->db->update('MST_PAKET_PRODUK', $dataUpdate);
							if ($this->db->affected_rows() < 1) {
								$status = FALSE;
							}
							
							// // // //UPDATE DETAIL

							// // // 	$updateDetail = array(
							// // // 		'MST_UNIT_INSTALASI_MINS_KODE' => "", 
							// // // 		'DMPRO_USERUPDATE' =>  $userid, 
							// // // 	);
							// // // 	$this->db->set('DMPRO_LASTUPDATE', 'SYSDATE', FALSE); 
							// // // 	$this->db->where('MST_PKT_PRD_MPPRO_KODE', $kodeGroup); 
							// // // 	$this->db->update('DET_MST_PAKET_PRODUK', $updateDetail); 

						} else {
							/*
							 * new detail
							 */
							$dataNew = array(
								'MPPRO_KODE' => $kodeGroup, 
								'MPPRO_NAMA_PAKET' => $namaGroup, 
								'MPPRO_TIPE_TIND' => $MPPRO_TIPE_TIND, 
								'MPPRO_ISAKTIF' => $MPPRO_ISAKTIF, 
								'MPPRO_USERUPDATE' => $userid, 
								'MST_UNIT_INST_MINS_KODE' => $MST_UNIT_INST_MINS_KODE, 
								'MPPRO_NO_CETAK_GABUNG' => $MPPRO_NO_CETAK_GABUNG, 
								'MPPRO_STATUS_CETAK_KWITANSI' => $MPPRO_STATUS_CETAK_KWITANSI, 
								'MPPRO_IS_ALLOW_ONLINE_RSV' => $MPPRO_IS_ALLOW_ONLINE_RSV,  
							);
							$this->db->set('MPPRO_LASTUPDATE', 'SYSDATE', FALSE);
							$this->db->insert('MST_PAKET_PRODUK', $dataNew);
							if ($this->db->affected_rows() < 1) {
								$status = FALSE;
                            } 
                           
						}
					}
					$i++;
				}
				if ($this->db->trans_status() === FALSE || $status == FALSE) {
					$this->db->trans_rollback();
					return array(
						'status' => FALSE,
						'message' => $message
					);
				} else {
					$this->db->trans_commit();
					return array(
						'status' => TRUE,
						'message' => 'Proses Berhasil'
					);
				}
			} else {
				return array(
					'status' => FALSE,
					'message' => $message
				);
			}
		} else {
			return array(
				'status' => TRUE,
				'message' => 'Tidak ada data detail'
			);
		}
	}

}
