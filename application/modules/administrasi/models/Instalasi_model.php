<?php

class instalasi_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }

    // public function getAll() {
    //     $data = $this->ora_call_procedure_cursor('VIEW_INSTALASI', array(
    //         ':ptipe' => 'all',
    //         ':pparam' => '',
    //         ':pcursor' => ''
    //             ));
    //     return $data;
    // }

    public function getAll($params = array()) {
        if(!empty($params['kodeJenisPelayanan'])) {
            $kodeJenisPelayanan = $params['kodeJenisPelayanan'];
            $this->db->like("mins_kode", $kodeJenisPelayanan, 'after');
        }
        
        $this->db->select('mins_kode as id,mins_nama as name,mins_label,mins_parent as parent');
        $this->db->from('mst_unit_instalasi');
        $this->db->where('mins_isaktif', '1');
		$this->db->order_by('mins_kode','asc');
        $data = $this->db->get()->result_array();
        return $data;
    }

    public function getAllLevel3() {
        $this->db->select('mins_kode as id,mins_nama as name,mins_label,mins_deskripsi,mins_parent as parent');
        $this->db->from('mst_unit_instalasi');
        $this->db->where('mins_level', '3');
        $this->db->order_by('mins_kode','asc');
        $data = $this->db->get()->result_array();
        return $data;
    }

    public function getAllExceptLev3() {
        $this->db->select('mins_kode as id,mins_nama as name,mins_label, mins_parent as parent');
        $this->db->from('mst_unit_instalasi');
        $this->db->where_in('mins_level', array('1','2'));
        $this->db->order_by('mins_kode','asc');
        $data = $this->db->get()->result_array();
        return $data;
    }


    public function get_all_unit_instalasi_with_gudang_info(){
        /*$sql = "SELECT coalesce(n.SGBRGM_NAMA, m.MINS_NAMA) nama_instalasi
                ,m.*
            FROM MST_UNIT_INSTALASI m
            LEFT JOIN SET_GUDANG_BARANG_MEDIS n ON m.MINS_KODE = n.MST_UNIT_INSTALASI_MINS_KODE
            ORDER BY nama_instalasi ASC";*/
        $sql = "SELECT * FROM SET_GUDANG_BARANG_MEDIS m ORDER BY m.SGBRGM_NAMA ASC";
        $data = $this->db->query($sql);
        return $data->result_array();

    }

    public function getAllSatker() {
        $sql = "select 
                    msu_kode as kode,
                    msu_nama as name
                from mst_unit
                where msu_isaktif = '1' order by msu_nama asc";
        $data = $this->db->query($sql,FALSE)->result_array();
        
        return $data;
    }
    
    function getSatkerByUnitSatkerUser($unitSatkerUser, $isAdmin) {
        return false;
        $where = "WHERE MSU_ISAKTIF = '1'";
        
        if(!$isAdmin) {
            
            $arrUnitSatkerUser = explode("#", $unitSatkerUser);
            
            $tmpUnitParent = '';
            $strUnit = "";
            // foreach ($arrUnitSatkerUser as $row) {
            //     $strUnit .= "('satker', '" . $row . "')";
            //     $strUnit .= ",";
            // }

            // $strUnit = rtrim($strUnit, ',');
            // $where .= "AND ('satker', MU.MSU_KODE) IN ($strUnit)";

            foreach ($arrUnitSatkerUser as $row) {
                // ambil parent di atas satu tingkat (sesuai kesepakatan dg SA 4 juni 2021)
                $currentUnit = substr($row, 0, -2);

                if($tmpUnitParent != $currentUnit) {
                    // used as flag
                    $tmpUnitParent = $currentUnit;

                    // store the data
                    $strUnit .= '#' . $currentUnit;
                }
                $strUnit .= '#' . $row;
            }
            
            //remove duplicates
            $strUnit = implode('#', array_unique(explode('#', $strUnit)));
            $strUnit = trim($strUnit, '#');
            
            // $where .= "AND '#' || '$strUnit' || '#' LIKE '%#' || MU.MSU_KODE || '#%'";
            $where .= "AND f_cek_hak_akses_unit(MU.MSU_KODE,".$this->session->userdata('userid').") = 1";
        }
        
        $query = $this->db->query("
            SELECT
                MU.MSU_KODE,
                REPLACE(
                    LPAD('- ',(LENGTH( MU.MSU_PARENT ) * 2),'#')
                ,'#','&nbsp;') || MU.MSU_NAMA as MSU_NAMA
                ,CASE WHEN $isAdmin != '1' 
                    -- THEN CASE WHEN '#' || '$unitSatkerUser' || '#' LIKE '%#' || MU.MSU_KODE || '#%' THEN '1' ELSE '0' END
                    THEN CASE WHEN f_cek_hak_akses_unit(MU.MSU_KODE,".$this->session->userdata('userid').") = 1 THEN '1' ELSE '0' END
                    ELSE '1'
                END AS ENABLED_STATUS
            FROM
                MST_UNIT MU
                $where
                CONNECT BY NOCYCLE PRIOR MU.MSU_KODE = MU.MSU_PARENT
                START WITH MU.MSU_KODE = '00'
                ORDER SIBLINGS BY MU.MSU_KODE
            ");
        return $query->result_array();
    }
    
    
    function getAllSatkerTree() {
        $query = $this->db->query("
            SELECT
                DISTINCT(MSU_KODE) MSU_KODE,
                REPLACE(
                    LPAD('- ',(LENGTH( MSU_PARENT ) * 2),'#')
                ,'#','&nbsp;') || MSU_NAMA as MSU_NAMA
            FROM
                MST_UNIT 
                WHERE MSU_ISAKTIF = '1'
                CONNECT BY NOCYCLE PRIOR MSU_KODE = MSU_PARENT ORDER SIBLINGS BY MSU_KODE
            ");
        return $query->result_array();
    }

    function getDataKonstantaCetak($namaKonstanta = '') {
        $query = $this->db->query("
            SELECT 
                SKCTK_VALUE_KONS VALUE_KONS, 
                SKCTK_LABEL_KONS LABEL_KONS, 
                NVL(SKCTK_ISSHOW_NIP, '0') IS_NIP 
            FROM SET_KONSTANTA_CETAK  SKC
            WHERE SKCTK_ISAKTIF = '1' 
            AND SKCTK_NAMA_KONS = '$namaKonstanta'
        ");

        return $query;
    }

    function getDataPegawaiByKode($kodePegawai = '') {
        $query = $this->db->query("
            SELECT 
                MP.MPG_KODE AS KODE_PEGAWAI,
                MP.MPG_NAMA||
                    DECODE(NVL(TRIM(MP.MPG_GELAR_DEPAN),''),'','',' '||MP.MPG_GELAR_DEPAN)||
                    DECODE(NVL(TRIM(MP.MPG_GELAR_BELAKANG),''),'','',' '||MP.MPG_GELAR_BELAKANG)
                AS NAMA_PEGAWAI,
                MP.MPG_NAMA AS NAMA,
                DECODE(NVL(TRIM(MP.MPG_GELAR_DEPAN),''),'','',' '||MP.MPG_GELAR_DEPAN)||
                    DECODE(NVL(TRIM(MP.MPG_GELAR_BELAKANG),''),'','',' '||MP.MPG_GELAR_BELAKANG)
                AS GELAR,
                MP.MPG_NIP AS NIP,
                MP.MPG_NO_NPWP AS NPWP,
                MP.REF_STATUS_PEG_RSPG_KODE AS STAT,
                MS.MSMF_NAMA AS NAMA_KSM
            FROM MST_PEGAWAI MP
            LEFT JOIN MST_SMF MS ON MS.MSMF_KODE = MP.MST_SMF_MSMF_KODE
            WHERE MP.MPG_KODE = '$kodePegawai'
        ");

        return $query->row();
    }

}