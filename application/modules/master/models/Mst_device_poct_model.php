<?php
/**
 * Model Master Device POCT
 *
 * Date        Author           Description
 * ----------  ---------------  ------------------------------------
 * 20-01-2021  Devita S         Initial
 */

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class mst_device_poct_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }

    function get_devicepoct() {
        $qry = $this->db->query("
                            SELECT MDP.MDP_KODE
                                ,MDP.MDP_NAMA
                                ,MDP.MST_VENDOR_APP_MVA_KODE
                                ,MDP.MST_UNIT_INST_MINS_KODE
                                ,MDP.MDP_SW_VERSION
                                ,MDP.MDP_ISAKTIF
                                ,MDP.MST_UNIT_INST_MINS_KODE_ASAL
                                ,MDP.MDP_KODE_ALAT
                                ,MVA.MVA_NAMA
                                ,MINS_PENUNJANG.MINS_NAMA AS NAMA_INSTALASI
                                ,MINS_ASAL.MINS_NAMA AS NAMA_INSTALASI_ASAL
                            FROM MST_DEVICE_POCT MDP
                            LEFT JOIN MST_VENDOR_APP MVA ON MDP.MST_VENDOR_APP_MVA_KODE = MVA.MVA_KODE
                            LEFT JOIN MST_UNIT_INSTALASI MINS_PENUNJANG ON MDP.MST_UNIT_INST_MINS_KODE = MINS_PENUNJANG.MINS_KODE
                            LEFT JOIN MST_UNIT_INSTALASI MINS_ASAL ON MDP.MST_UNIT_INST_MINS_KODE_ASAL = MINS_ASAL.MINS_KODE
                             ");
        return $qry;
    }
	
    function get_device() {
        $this->db->select('MDP_KODE,MDP_NAMA');
        $this->db->from('MST_DEVICE_POCT');
        $this->db->order_by("MDP_KODE", "asc");
        $qry = $this->db->get();
        return $qry;
    }

    function get_vendorapp() {
		$this->db->select('MVA_KODE,MVA_NAMA');
		$this->db->from('MST_VENDOR_APP');
        $this->db->order_by("MVA_KODE", "asc");
		$qry = $this->db->get();
        return $qry;
    }

    function get_unitinstalasi() {
        $this->db->select('MINS_KODE,MINS_NAMA');
        $this->db->from('MST_UNIT_INSTALASI');
        $this->db->order_by("MINS_KODE", "asc");
        $qry = $this->db->get();
        return $qry;
    }

    function get_unitinstalasipenunjang() {
        $this->db->select('MINS_KODE,MINS_NAMA');
        $this->db->from('MST_UNIT_INSTALASI');
        $this->db->like('MINS_KODE', '0403', 'after');
        $this->db->order_by("MINS_KODE", "asc");
        $qry = $this->db->get();
        return $qry;
    }

    function get_devicepoct_by_id($id) {
        $qry = $this->db->query("
                            SELECT MDP.MDP_KODE
                                ,MDP.MDP_NAMA
                                ,MDP.MST_VENDOR_APP_MVA_KODE
                                ,MDP.MST_UNIT_INST_MINS_KODE
                                ,MDP.MDP_SW_VERSION
                                ,MDP.MDP_ISAKTIF
                                ,MDP.MST_UNIT_INST_MINS_KODE_ASAL
                                ,MDP.MDP_KODE_ALAT
                                ,MVA.MVA_NAMA
                                ,MINS_PENUNJANG.MINS_NAMA AS NAMA_INSTALASI
                                ,MINS_ASAL.MINS_NAMA AS NAMA_INSTALASI_ASAL
                            FROM MST_DEVICE_POCT MDP
                            LEFT JOIN MST_VENDOR_APP MVA ON MDP.MST_VENDOR_APP_MVA_KODE = MVA.MVA_KODE
                            LEFT JOIN MST_UNIT_INSTALASI MINS_PENUNJANG ON MDP.MST_UNIT_INST_MINS_KODE = MINS_PENUNJANG.MINS_KODE
                            LEFT JOIN MST_UNIT_INSTALASI MINS_ASAL ON MDP.MST_UNIT_INST_MINS_KODE_ASAL = MINS_ASAL.MINS_KODE
                            WHERE MDP.MDP_KODE ='".$id."'
                             ");
        return $qry;
    }
	
    function insert($data) {
		$this->db->set('MDP_LASTUPDATE', 'SYSDATE', FALSE);
		$qry = $this->db->insert('MST_DEVICE_POCT', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->set('MDP_LASTUPDATE', 'SYSDATE', FALSE);
		$this->db->where('MDP_KODE', $id);
		$qry = $this->db->update('MST_DEVICE_POCT', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('MST_DEVICE_POCT', array('MDP_KODE' => $id)); 
		return "1";
    }

    function get_count_iddevice($id) {
        $this->db->select('COUNT(*) AS JUMLAH');
        $this->db->from('MST_DEVICE_POCT');
        $this->db->where('MDP_KODE', $id); 
        $qry = $this->db->get();
        return $qry;

    }

    function get_devicepoct_new_code() {
        $this->db->select('MAX(TO_NUMBER(MDP_KODE)) AS MAXKODE');
        $this->db->from('MST_DEVICE_POCT');
        $qry = $this->db->get();
        return $qry;

    }


    var $table = 'MST_DEVICE_POCT';

    function dbsFunctionDataTabelDevicePoct(){
      
        $where = ""; 
        if ((!empty($GLOBALS['NamaSrc'])) && (!is_null($GLOBALS['NamaSrc'])) && ($GLOBALS['NamaSrc']!=='')){
            $where .= "AND MDP_KODE = '".$GLOBALS['NamaSrc']."'";
        }
        if ((!empty($GLOBALS['VendorSrc'])) && (!is_null($GLOBALS['VendorSrc'])) && ($GLOBALS['VendorSrc']!=='')) {
            $where .= "AND MST_VENDOR_APP_MVA_KODE = '".$GLOBALS['VendorSrc']."'";
        }
        if ((!empty($GLOBALS['UnitAsalSrc']))&& (!is_null($GLOBALS['UnitAsalSrc']))  && ($GLOBALS['UnitAsalSrc']!=='')){
            $where .= "AND MST_UNIT_INST_MINS_KODE_ASAL = '".$GLOBALS['UnitAsalSrc']."'"; 
        }
        
        $qry = $this->db->query("
                            SELECT MDP.MDP_KODE
                                ,MDP.MDP_NAMA
                                ,MDP.MST_VENDOR_APP_MVA_KODE
                                ,MDP.MST_UNIT_INST_MINS_KODE
                                ,MDP.MDP_SW_VERSION
                                ,MDP.MDP_ISAKTIF
                                ,MDP.MST_UNIT_INST_MINS_KODE_ASAL
                                ,MDP.MDP_KODE_ALAT
                                ,MVA.MVA_NAMA
                                ,MINS_PENUNJANG.MINS_NAMA AS NAMA_INSTALASI
                                ,MINS_ASAL.MINS_NAMA AS NAMA_INSTALASI_ASAL
                            FROM MST_DEVICE_POCT MDP
                            LEFT JOIN MST_VENDOR_APP MVA ON MDP.MST_VENDOR_APP_MVA_KODE = MVA.MVA_KODE
                            LEFT JOIN MST_UNIT_INSTALASI MINS_PENUNJANG ON MDP.MST_UNIT_INST_MINS_KODE = MINS_PENUNJANG.MINS_KODE
                            LEFT JOIN MST_UNIT_INSTALASI MINS_ASAL ON MDP.MST_UNIT_INST_MINS_KODE_ASAL = MINS_ASAL.MINS_KODE
                            WHERE 1=1
                            $where
                             ");
        return $qry;

    }


    function get_datatables($input)
    {
        $GLOBALS['NamaSrc']=$input['cekNama'];
        $GLOBALS['VendorSrc'] =$input['cekVendor'];
        $GLOBALS['UnitAsalSrc'] =$input['cekUnitAsal'];
        
        $query = $this->dbsFunctionDataTabelDevicePoct();

        return $query;
    }


    public function count_all()
    {
        $this->db->from($this->table);
        return $this->db->count_all_results();
    }

    function count_filtered()
    {
        $qry = $this->dbsFunctionDataTabelDevicePoct();
        return $qry->num_rows();
    }
	
}
