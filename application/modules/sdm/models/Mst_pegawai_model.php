<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mst_pegawai_model extends MY_Model {

    public function __construct() {
        parent::__construct();
        $this->load->helper('application_helper');
        
        $this->db = $this->load->database('sdm', true);
    }

    public function create($params) {

        $id = $this->getScMstPeg();
        // END OF SEQUENCES

        $data = array(
            'MPG_KODE' => $id,
            'MPG_TIPE_PEGAWAI' => $params['jenisTenaga'],
            'MPG_HANDKEY' => $params['handKey'],
            'MPG_GELAR_DEPAN' => $params['gelarDepan'],
            'MPG_GELAR_BELAKANG' => $params['gelarBelakang'],
            'MPG_NAMA' => strtoupper($params['namaLengkap']),
            'MPG_NICK' => strtoupper($params['namaPanggilan']),
            'MPG_NIP' => $params['nip'],
            'MPG_NOKTP' => $params['noKtp'],
            'MPG_NOASKES' => $params['noAsuransiKesehatan'],
            'MPG_NO_NPWP' => $params['noNpwp'],
            'MPG_ALAMAT' => strtoupper($params['alamatSekarang']),
            'MPG_KODEPOS' => $params['kodePos'],
            'MPG_JK' => $params['jenisKelamin'],
            'MPG_TINGGI' => $params['tinggiBadan'],
            'MPG_BERAT' => $params['beratBadan'],
            'MPG_NO_TELP' => $params['noTelp'],
            'MPG_HP' => $params['noHp'],
            'MPG_HP2' => $params['noHp2'],
            'MPG_EMAIL' => $params['email'],
            'MPG_FOTO' => '',
            'MPG_ISAKTIF' => $params['isAktif'],
            'MPG_USERUPDATE' => $this->session->userdata('userid'),
            'REF_KELURAHAN_RKL_KODE' => $params['kelurahan'],
            'REF_AGAMA_RAG_KODE' => $params['agama'],
            'REF_MARITAL_RMA_KODE' => $params['statusPerkawinan'],
            'REF_GOLDAR_RGD_KODE' => $params['golonganDarah'],
            'MPG_IS_VERIF' => '',
            'REF_JENIS_PEGAWAI_RJPG_KODE' => $params['jenisFasilitasPegawai'],
            'MPG_TMP_LAHIR' => strtoupper($params['tempatLahir']),
            'MPS_IS_WNA' => $params['isWna'],
            'REF_NEGARA_RNE_KODE' => $params['negara'],
            'MPG_RT' => $params['rt'],
            'MPG_RW' => $params['rw'],
            'REF_PROPINSI_RPR_KODE' => $params['propinsi'],
            'REF_KOTAKAB_RKO_KODE' => $params['kabupaten'],
            'REF_KECAMATAN_RKC_KODE' => $params['kecamatan'],
            'MPG_HOBI' => strtoupper($params['hobi']),
            'REF_BENTUK_RBT_RBR_KODE' => $params['bentukRambut'],
            'REF_BENTUK_MUKA_RBM_KODE' => $params['bentukMuka'],
            'REF_WARNA_KULIT_RWK_KODE' => $params['warnaKulit'],
            'MPG_CIRI_KHUSUS' => strtoupper($params['ciriKhusus']),
            'MPG_CACAT_TUBUH' => strtoupper($params['cacatTubuh']),
            'MPG_KETERANGAN' => strtoupper($params['keterangan']),
            'REF_STATUS_PEG_RSPG_KODE' => $params['statusPegawai'],
            'MPG_IS_MENINGGAL' => $params['isMeninggal'],
            'MPG_INISIAL' => $params['inisial'],
            'MPG_NAMA_KARTU' => $params['namaKartuPegawai'],
        );

        if(!empty($params['filePemberkasan'])){
            $this->db->set('MPG_FILE_BERKAS_PENDAFTARAN', $params['filePemberkasan']);            
        }

        $this->db->set('MPG_LASTUPDATE', 'SYSDATE', FALSE);
        $this->db->set('MPG_TGL_LAHIR', "TO_DATE('" .$params['tanggalLahir']. "','DD-MM-YYYY')", FALSE);
        $this->db->insert('MST_PEGAWAI', $data);

        if ($this->db->affected_rows() > 0) {
            if (!empty($params['fileFoto'])) {
                $sql = "UPDATE MST_PEGAWAI SET MPG_FOTO = EMPTY_BLOB() WHERE MPG_KODE = '$id' RETURNING mpg_foto INTO :mpg_foto";
                $result = oci_parse($this->db->conn_id, $sql);
                $blob = oci_new_descriptor($this->db->conn_id, OCI_D_LOB);
                oci_bind_by_name($result, ":mpg_foto", $blob, -1, OCI_B_BLOB);
                oci_execute($result, OCI_DEFAULT);
                $blob->save($params['fileFoto']);
                oci_commit($this->db->conn_id);
                oci_free_statement($result);
                $blob->free();
            }
			
			if (!empty($params['fileParaf'])) {
				$sql = "UPDATE MST_PEGAWAI SET MPG_PARAF = EMPTY_BLOB() WHERE MPG_KODE = '$id' RETURNING mpg_paraf INTO :mpg_paraf";
				$result = oci_parse($this->db->conn_id, $sql);
				$blob = oci_new_descriptor($this->db->conn_id, OCI_D_LOB);
				oci_bind_by_name($result, ":mpg_paraf", $blob, -1, OCI_B_BLOB);
				oci_execute($result, OCI_DEFAULT);
				$blob->save($params['fileParaf']);
				oci_commit($this->db->conn_id);
				oci_free_statement($result);
				$blob->free();
			}
			
            return $id;
        } else {
            return FALSE;
        }
    }

    public function getAllBentukRambut() {
        $this->db->select('RBR_KODE, RBR_NAMA, RBR_ISAKTIF');
        $this->db->from('REF_BENTUK_RAMBUT');
        $this->db->where('RBR_ISAKTIF', '1');
        $this->db->order_by('RBR_NAMA', 'ASC');
        $qry = $this->db->get();

        return $qry;
    }

    public function getAllBentukMuka() {
        $this->db->select('RBM_KODE, RBM_NAMA, RBM_ISAKTIF');
        $this->db->from('REF_BENTUK_MUKA');
        $this->db->where('RBM_ISAKTIF', '1');
        $this->db->order_by('RBM_NAMA', 'ASC');
        $qry = $this->db->get();

        return $qry;
    }

    public function getAllWarnaKulit() {
        $this->db->select('RWK_KODE, RWK_NAMA, RWK_ISAKTIF');
        $this->db->from('REF_WARNA_KULIT');
        $this->db->where('RWK_ISAKTIF', '1');
        $this->db->order_by('RWK_NAMA', 'ASC');
        $qry = $this->db->get();

        return $qry;
    }

    public function getAllStatusPegawai($params = array()) {
		if(!empty($params['isOutsource'])) {
			$isOutsource = $params['isOutsource'];
			$this->db->where('RSPG_IS_OUTSOURCHING', $isOutsource);
		}
		
        $this->db->select('RJPG_KODE, RJPG_NAMA, RJPG_ISAKTIF');
        $this->db->from('REF_STATUS_PEGAWAI');
        $this->db->where('RJPG_ISAKTIF', '1');
        $this->db->order_by('RJPG_NAMA', 'ASC');
        $qry = $this->db->get();
        
        return $qry;
    }
    
    public function getJenisFasilitasPegawai() {
        $this->db->select('RJPG_KODE, RJPG_NAMA, RJPG_ISAKTIF');
        $this->db->from('REF_JENIS_PEGAWAI');
        $this->db->where('RJPG_ISAKTIF', '1');
        $this->db->where('RJPG_ISI_PEGAWAI', '1');
        $this->db->order_by('RJPG_NAMA', 'ASC');
        $qry = $this->db->get();
        
        return $qry;
    }

    public function getAllJenisDokterSpesialis() {
        $this->db->select('RPPS_KODE, TRIM(RPPS_NAMA) RPPS_NAMA');
        $this->db->from('REF_SPESIALIS');
        $this->db->where('RPPS_ISAKTIF', '1');
        $this->db->order_by('RPPS_NAMA', 'ASC');
        $qry = $this->db->get();
        
        return $qry;
    }    

    public function getAllSmf() {
        $this->db->select('MSMF_KODE, MSMF_NAMA');
        $this->db->from('MST_SMF');
        $this->db->where('MSMF_ISAKTIF', '1');
        $this->db->order_by('MSMF_NAMA', 'ASC');
        $qry = $this->db->get();
        
        return $qry;
    }
    
    public function getDataPegawai($statusKepegawaian = NULL) {
        $where = "WHERE MPG_KODE IS NOT NULL";
        
        if(!empty($statusKepegawaian)) {
            $where .= " AND REF_STATUS_PEG_RSPG_KODE = '$statusKepegawaian'";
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
            $where
            ORDER BY MPG_NAMA ASC
            ");
        
        return $query;
    }
    
    public function searchDataPegawaiByParams($filter, $nip = NULL, $nama = NULL, $handkey = NULL, $params = array()) {
        $where = "WHERE MPG_KODE IS NOT NULL AND MPG_ISAKTIF = '1' ";
        $join = "";
        $select = "";
        
        if($filter == 'nip') {
            $where .= " AND MPG_NIP LIKE '%$nip%'";
        }
        else if($filter == 'nama') {
            $where .= " AND LOWER(MPG_NAMA) LIKE LOWER('%$nama%')";
        }
        else if($filter == 'handKey') {
            $where .= " AND MPG_HANDKEY = '$handkey'";
        }

        if(isset($params['hasfoto'])) {
            if ($params['hasfoto'] === '1') {
                $where .= " AND MPG_FOTO IS NOT NULL";
            } else if ($params['hasfoto'] === '0') {
                $where .= " AND MPG_FOTO IS NULL";
            }
        }
        
        if(!empty($params['withUnit']) || !empty($params['units'])) {
            $select .= " ,MUNIT.MSU_KODE,MUNIT.MSU_NAMA ";
            $join .= " LEFT JOIN TRANS_UNIT_PEGAWAI TUP ON TUP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE AND TUP_ISAKTIF = '1' AND SYSDATE >= TUP_TGL_SKMULAI AND SYSDATE < NVL(TUP_TGL_SKAKHIR,SYSDATE+1) ";
            $join .= " LEFT JOIN MST_UNIT MUNIT ON MUNIT.MSU_KODE = TUP.MST_UNIT_MSU_KODE ";
            if(!empty($params['units'])) {
                $units = implode("','",$params['units']);
                $where .= " AND TUP.MST_UNIT_MSU_KODE IN ('$units')";
            }
        }

        
        $query = $this->db->query("
            SELECT 
                MP.* 
                ,TRUNC(MONTHS_BETWEEN(SYSDATE,MPG_TGL_LAHIR)/12) YEAR
                ,TRUNC(MOD(MONTHS_BETWEEN(SYSDATE,MPG_TGL_LAHIR),12)) MONTH
                ,TRUNC(SYSDATE-ADD_MONTHS(MPG_TGL_LAHIR,TRUNC(MONTHS_BETWEEN(SYSDATE,MPG_TGL_LAHIR)/12)*12+TRUNC(MOD(MONTHS_BETWEEN(SYSDATE,MPG_TGL_LAHIR),12)))) DAY
                ,TO_CHAR(MPG_TGL_LAHIR, 'DD-MM-YYYY') AS MPG_TGL_LAHIR
                $select 
            FROM 
                MST_PEGAWAI MP
            $join 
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
    
    public function getKodePegawaiByHandkey($handkey) {
        $query = $this->db->query("
            SELECT 
                MPG_KODE
            FROM 
                MST_PEGAWAI
            WHERE MPG_HANDKEY = '$handkey'
            ");
        if ($query->num_rows() > 0) {
            return $query->row()->MPG_KODE;
        } else {
            return '';
        }
    }
    
    public function nipExist($nip) {
            $query = $this->db->query("
                    SELECT MPG_KODE
                    FROM MST_PEGAWAI
                    WHERE 
                            MPG_NIP = '$nip'
                    ");
            
            if($query->num_rows() > 0) {
                return TRUE;
            } else {
                return FALSE;
            }
    }
    
    /* by nanda untuk mendapatkan semua pegawai yang ada di tempat yang sama dengan parameter input kode pegawai */
    public function getAllSesamaPegawai($kode_pegawai) {
            $query = $this->db->query("
                SELECT 
                  TUPB.MST_UNIT_MSU_KODE AS MSU_KODE,
                  MP.MPG_KODE,
                  TRIM(BOTH ',' FROM TRIM(BOTH ' ' FROM TRIM(MP.MPG_GELAR_DEPAN) || ' ' || TRIM(UPPER(MP.MPG_NAMA)) || ', ' || TRIM(MP.MPG_GELAR_BELAKANG))) AS NAMA_PEGAWAI  
                FROM TRANS_UNIT_PEGAWAI TUPA
                INNER JOIN TRANS_UNIT_PEGAWAI TUPB ON TUPA.MST_UNIT_MSU_KODE = TUPB.MST_UNIT_MSU_KODE AND TUPB.MST_PEGAWAI_MPG_KODE = '$kode_pegawai'
                INNER JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TUPA.MST_PEGAWAI_MPG_KODE AND MP.MPG_ISAKTIF = '1'
                GROUP BY 
                  TUPB.MST_UNIT_MSU_KODE,
                  MP.MPG_KODE,
                  MP.MPG_GELAR_DEPAN,
                  MP.MPG_NAMA,
                  MP.MPG_GELAR_BELAKANG
                ORDER BY LOWER(TRIM(BOTH ',' FROM TRIM(BOTH ' ' FROM MP.MPG_GELAR_DEPAN || ' ' || MP.MPG_NAMA || ', ' || MP.MPG_GELAR_BELAKANG))) ASC

                    ");
            
            if($query->num_rows() > 0) {
                return $query->result_array();
            } else {
                return array();
            }
    }
    
    /* by nanda untuk mendapatkan semua pegawai yang ada di setingan gudang yang sama dengan parameter input user id */
    public function getAllSesamaPegawaiFarmasiByUser($user_id) {
            $query = $this->db->query("
                SELECT 
                  MU.MSU_KODE AS MSU_KODE,
                  MP.MPG_KODE AS MPG_KODE,
                  TRIM(BOTH ',' FROM TRIM(BOTH ' ' FROM TRIM(MP.MPG_GELAR_DEPAN) || ' ' || TRIM(UPPER(MP.MPG_NAMA)) || ', ' || TRIM(MP.MPG_GELAR_BELAKANG))) AS NAMA_PEGAWAI  
                FROM MAP_UNIT_INS_GUDANG_USER MUIGU
                INNER JOIN MST_UNIT_INSTALASI MUI ON MUI.MINS_KODE = MUIGU.MST_UNIT_INS_MINS_KODE
                INNER JOIN MST_UNIT MU ON MU.MSU_KODE = MUI.MINS_MSU_KODE
                INNER JOIN MAP_UNIT_INS_GUDANG_USER MUIGU2 ON MUIGU2.MUINSGU_ISDEFAULT = '1' 
                  AND MUIGU2.MST_UNIT_INS_MINS_KODE = MUI.MINS_KODE 
                  AND MUIGU2.MUINSGU_ISAKTIF = '1'
                INNER JOIN MST_USER MUS ON MUS.MU_USERID = MUIGU2.MST_USER_MU_ID
                INNER JOIN MST_PEGAWAI MP ON MP.MPG_KODE = MUS.MST_PEG_MPG_KODE
                WHERE MUIGU.MST_USER_MU_ID = '$user_id' 
                  AND MUIGU.MUINSGU_ISDEFAULT = '1' 
                  AND MUIGU.MUINSGU_ISAKTIF = '1'
                ORDER BY LOWER(TRIM(BOTH ',' FROM TRIM(BOTH ' ' FROM MP.MPG_GELAR_DEPAN || ' ' || MP.MPG_NAMA || ', ' || MP.MPG_GELAR_BELAKANG))) ASC
                    ");
            
            if($query->num_rows() > 0) {
                return $query->result_array();
            } else {
                return array();
            }
    }

    public function getFileBerkasPendaftaran($kode_pegawai)
    {
        $sql = "SELECT MPG_FILE_BERKAS_PENDAFTARAN FROM MST_PEGAWAI WHERE MPG_KODE = '".$kode_pegawai."'";
        $query = $this->db->query($sql);
        return $query->row_array();
    }

    public function getScMstPeg() {
        $this->db->select('SC_MST_PEGAWAI.NEXTVAL as MPG_KODE');
        $this->db->from('DUAL');
        $row = $this->db->get()->row();
        $id = $row->MPG_KODE;
        
        $sqlIsExist = $this->db->query("
            SELECT MP.MPG_KODE FROM MST_PEGAWAI MP WHERE MP.MPG_KODE = '{$id}'
        ");

        if($sqlIsExist->num_rows() > 0) {
            return $this->getScMstPeg();
        } else {
            return $id;
        }
    }

}

/* 
 * End of file mst_pegawai_model.php 
 * Location: /application/modules/sdm/models/mst_pegawai_model.php 
 */