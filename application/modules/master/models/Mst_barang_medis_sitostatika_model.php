<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class mst_barang_medis_sitostatika_model extends MY_Model {

    private $_table = "MST_BRG_MEDIS_SITOSTATIKA";

    public function __construct() {
        parent::__construct();
    }
	

    function get_mst_brg_sitostatika() {
        $sql = "SELECT   
                bms.MBMSITO_KODE,
                bm.MBMDS_NAMA_DAGANG AS NAMA_BARANG_MEDIS, 
                bms.MBMSITO_NAMA AS NAMA_SITOSTATIKA,
                bms.MBMSITO_KETERANGAN,
                gbm.RGBRGM_NAMA AS NAMA_GENERIK, 
                bms.MBMSITO_ISAKTIF
                FROM MST_BRG_MEDIS_SITOSTATIKA bms
                LEFT JOIN REF_GENERIK_BARANG_MEDIS gbm ON gbm.RGBRGM_KODE = bms.REF_GNRK_BR_MEDIS_RGBRGM_KOD
                LEFT JOIN MST_BARANG_MEDIS bm ON bm.MBMDS_KODE = bms.MST_BRG_MDS_MBMDS_KODE
                ORDER BY bms.MBMSITO_LASTUPDATE DESC";

		$qry = $this->db->query($sql);

        return $qry;
    }
    

    function get_mst_brg_sitostatika_by_id($id) {
		$sql_by_id = "SELECT   
                bms.MBMSITO_KODE,
                bms.REF_GNRK_BR_MEDIS_RGBRGM_KOD, 
                bms.MBMSITO_NAMA,
                bms.MBMSITO_KETERANGAN,
                bms.MST_BRG_MDS_MBMDS_KODE, 
                bms.MBMSITO_ISAKTIF
                FROM MST_BRG_MEDIS_SITOSTATIKA bms
                LEFT JOIN REF_GENERIK_BARANG_MEDIS gbm ON gbm.RGBRGM_KODE = bms.REF_GNRK_BR_MEDIS_RGBRGM_KOD
                LEFT JOIN MST_BARANG_MEDIS bm ON bm.MBMDS_KODE = bms.MST_BRG_MDS_MBMDS_KODE
                WHERE bms.MBMSITO_KODE = ?";

        $qry = $this->db->query($sql_by_id, $id);
        return $qry;
    }

    
    function get_mst_brg_sitostatika_by_name($name) {
        $this->db->select('MBMSITO_KODE, 
                            MST_BARANG_MEDIS.MBMDS_NAMA_DAGANG, 
                            MBMSITO_NAMA, 
                            MBMSITO_KETERANGAN, 
                            REF_GENERIK_BARANG_MEDIS.RGBRGM_NAMA, 
                            MBMSITO_ISAKTIF');
        $this->db->from($this->_table);
        $this->db->join('REF_GENERIK_BARANG_MEDIS', 
            'MST_BRG_MEDIS_SITOSTATIKA.REF_GNRK_BR_MEDIS_RGBRGM_KOD = REF_GENERIK_BARANG_MEDIS.RGBRGM_KODE', 'left');
        $this->db->join('MST_BARANG_MEDIS', 
            'MST_BRG_MEDIS_SITOSTATIKA.MST_BRG_MDS_MBMDS_KODE = MST_BARANG_MEDIS.MBMDS_KODE', 'left');
        $this->db->like('lower(MST_BRG_MEDIS_SITOSTATIKA.MBMSITO_NAMA)', strtolower($name)); 
        
        $qry = $this->db->get();
		
        return $qry;
    }

    function get_mst_sito_by_barang_medis($bm, $id) {
        if(empty($id)) {
            $query = ("SELECT MBMSITO_KODE 
                    FROM MST_BRG_MEDIS_SITOSTATIKA
                    WHERE MST_BRG_MDS_MBMDS_KODE = ?");

            $res = $this->db->query($query, $bm);
        } else {
            $query = ("SELECT MBMSITO_KODE 
                    FROM MST_BRG_MEDIS_SITOSTATIKA
                    WHERE MST_BRG_MDS_MBMDS_KODE = ?
                    AND MBMSITO_KODE != ?");

            $res = $this->db->query($query, array($bm, $id));
        }

        if ($res->num_rows() > 0) {
            return $res->result();
        } else {
            return NULL;
        }
    }
    
    function insert($data) {
		$qry = $this->db->insert($this->_table, $data);
		return "1";
    }
    

    function update($data, $id) {
		$this->db->where('MBMSITO_KODE', $id);
		$qry = $this->db->update($this->_table, $data); 
		return "1";
    }
    

    function delete($id) {
        $this->db->delete($this->_table, array('MBMSITO_KODE' => $id)); 
		return "1";
    }


    public function get_barang_medis() {   
        $sql_bm = "SELECT 
                    CASE MBMDS_ISAKTIF 
                    WHEN '1' THEN TRIM(MBMDS_NAMA_DAGANG)
                    ELSE CONCAT(TRIM(MBMDS_NAMA_DAGANG), ' (Nonaktif)') END AS BM_NAMA, 
                    MBMDS_KODE AS BM_KODE,
                    MBMDS_ISAKTIF
                    FROM MST_BARANG_MEDIS
                    WHERE MBMDS_IS_SITOSTATIKA = 1
                    ORDER BY MBMDS_NAMA_DAGANG ASC";

        return $this->db->query($sql_bm);
    }


    public function get_barang_medis_sito() {
        $sql_sito = "SELECT TRIM(MBMDS_NAMA_DAGANG) AS BM_NAMA, MBMDS_KODE AS BM_KODE
                    FROM MST_BARANG_MEDIS
                    WHERE MBMDS_IS_SITOSTATIKA = 1
                    ORDER BY MBMDS_NAMA_DAGANG ASC";

        return $this->db->query($sql_sito);
    }


    public function get_barang_medis_generik() {
        $sql_gbm = "SELECT 
                    CASE RGBRGM_ISAKTIF
                    WHEN '1' THEN TRIM(RGBRGM_NAMA) 
                    ELSE CONCAT(TRIM(RGBRGM_NAMA), ' (Nonaktif)') END AS BM_GEN_NAMA, 
                    RGBRGM_KODE AS BM_GEN_KODE,
                    RGBRGM_ISAKTIF
                    FROM REF_GENERIK_BARANG_MEDIS
                    ORDER BY RGBRGM_NAMA ASC";

        return $this->db->query($sql_gbm);
    }
}
