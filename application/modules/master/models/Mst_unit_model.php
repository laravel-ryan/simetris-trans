<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class mst_unit_model extends MY_Model {
    public function __construct() {
        parent::__construct();
    }
    
    function get_unit() {
		$query = $this->db->query("
			SELECT 
				MU.MSU_KODE AS KODE,
				MU.MSU_NAMA AS NAMA,
				MU.MST_PEGAWAI_MPG_KODE AS KODE_PIMPINAN,
			    MP.MPG_GELAR_DEPAN || CASE WHEN MP.MPG_GELAR_DEPAN IS NOT NULL THEN ' ' END ||
				INITCAP(MP.MPG_NAMA) ||
				CASE WHEN MP.MPG_GELAR_BELAKANG IS NOT NULL THEN ', ' || MP.MPG_GELAR_BELAKANG ELSE '' END AS NAMA_PIMPINAN,
				to_char(MU.MSU_TGLSK, 'DD-MM-YYYY') AS TANGGAL_SK,
				MU.MSU_ALAMAT AS ALAMAT,
				MU.MSU_TELP AS TELP,
				MU.MSU_EXT AS EXT,
				MU.MSU_FAX AS FAX,
				MU.MSU_WEBSITE AS WEB,
				MU.MSU_EMAIL AS EMAIL,
				MU.MSU_PARENT AS KODE_PARENT,
				MU.MSU_LOC_KODE AS LOC_KODE,
				MU.MSU_ISAKTIF AS ISAKTIF
			FROM MST_UNIT MU
			LEFT JOIN MST_PEGAWAI MP ON MP.MPG_KODE = MU.MST_PEGAWAI_MPG_KODE
			ORDER BY MU.MSU_KODE
		");
		return $query;
    }

    function get_unit_by_id($id) {
		$query = $this->db->query("
			SELECT 
				MU.MSU_KODE AS KODE,
				MU.MSU_NAMA AS NAMA,
				MU.MST_PEGAWAI_MPG_KODE AS KODE_PIMPINAN,
			    MP.MPG_GELAR_DEPAN || CASE WHEN MP.MPG_GELAR_DEPAN IS NOT NULL THEN ' ' END ||
				INITCAP(MP.MPG_NAMA) ||
				CASE WHEN MP.MPG_GELAR_BELAKANG IS NOT NULL THEN ', ' || MP.MPG_GELAR_BELAKANG ELSE '' END AS NAMA_PIMPINAN,
				to_char(MU.MSU_TGLSK, 'DD-MM-YYYY') AS TANGGAL_SK,
				MU.MSU_ALAMAT AS ALAMAT,
				MU.MSU_TELP AS TELP,
				MU.MSU_EXT AS EXT,
				MU.MSU_FAX AS FAX,
				MU.MSU_WEBSITE AS WEB,
				MU.MSU_EMAIL AS EMAIL,
				MU.MSU_PARENT AS KODE_PARENT,
				MU.MSU_LOC_KODE AS LOC_KODE,
				MU.MSU_ISAKTIF AS ISAKTIF
			FROM MST_UNIT MU
			LEFT JOIN MST_PEGAWAI MP ON MP.MPG_KODE = MU.MST_PEGAWAI_MPG_KODE
			WHERE MU.MSU_KODE = '$id'
		");
		return $query;
    }

    function get_unit_by_name($name) {
		$query = $this->db->query("
			SELECT 
				MU.MSU_KODE AS KODE,
				MU.MSU_NAMA AS NAMA,
				MU.MST_PEGAWAI_MPG_KODE AS KODE_PIMPINAN,
			    MP.MPG_GELAR_DEPAN || CASE WHEN MP.MPG_GELAR_DEPAN IS NOT NULL THEN ' ' END ||
				INITCAP(MP.MPG_NAMA) ||
				CASE WHEN MP.MPG_GELAR_BELAKANG IS NOT NULL THEN ', ' || MP.MPG_GELAR_BELAKANG ELSE '' END AS NAMA_PIMPINAN,
				to_char(MU.MSU_TGLSK, 'DD-MM-YYYY') AS TANGGAL_SK,
				MU.MSU_ALAMAT AS ALAMAT,
				MU.MSU_TELP AS TELP,
				MU.MSU_EXT AS EXT,
				MU.MSU_FAX AS FAX,
				MU.MSU_WEBSITE AS WEB,
				MU.MSU_EMAIL AS EMAIL,
				MU.MSU_PARENT AS KODE_PARENT,
				MU.MSU_LOC_KODE AS LOC_KODE,
				MU.MSU_ISAKTIF AS ISAKTIF
			FROM MST_UNIT MU
			LEFT JOIN MST_PEGAWAI MP ON MP.MPG_KODE = MU.MST_PEGAWAI_MPG_KODE
			WHERE lower(MU.MSU_NAMA) LIKE lower('%$name%')
			ORDER BY MU.MSU_KODE
		");
		return $query;
    }

    function get_nama_pegawai_by_key($key) {
        $this->db->like('LOWER(MPG_NAMA)', $key, 'both');
        $this->db->select('MPG_KODE AS "id"');
        $this->db->select('MPG_NAMA AS "text"');
        $this->db->from('MST_PEGAWAI');
        $data = $this->db->get()->result_array();
        return $data;
    }

    function cari_pegawai($params) {
		$where = array();
		if (!empty($params['cbCariKode']) && !empty($params['cariKode'])) {
			$cariKode = $params['cariKode'];
			$where[] = "MP.MPG_KODE = '$cariKode'";
		}
		if (!empty($params['cbCariNama']) && !empty($params['cariNama'])) {
			$cariNama = $params['cariNama'];
			$where[] = "lower(MP.MPG_NAMA) LIKE lower('%$cariNama%')";
		}
		if (!empty($params['cbCariNIP']) && !empty($params['cariNIP'])) {
			$cariNIP = $params['cariNIP'];
			$where[] = "MP.MPG_NIP = '$cariNIP'";
		}
		if (!empty($params['cbCariHandkey']) && !empty($params['cariHandkey'])) {
			$cariHandkey = $params['cariHandkey'];
			$where[] = "MP.MPG_HANDKEY = '$cariHandkey'";
		}
		$clause = "";
		if (count($where)) {
			$clause = "WHERE " . implode(" AND ", $where);
		}
		$query = $this->db->query("
		SELECT
			MP.MPG_KODE AS KODE,
			MP.MPG_NIP AS NIP,
			MP.MPG_HANDKEY AS HANDKEY,
			MP.MPG_GELAR_DEPAN || CASE WHEN MP.MPG_GELAR_DEPAN IS NOT NULL THEN ' ' END ||
			INITCAP(MP.MPG_NAMA) ||
			CASE WHEN MP.MPG_GELAR_BELAKANG IS NOT NULL THEN ', ' || MP.MPG_GELAR_BELAKANG ELSE '' END AS NAMA
		FROM MST_PEGAWAI MP
		$clause
		");
		return $query;
    }

    /*backup 2021-05-21
    function get_unit() {
		$this->db->select('MSU_KODE, MSU_NAMA, MSU_TGLSK, MSU_ALAMAT, MSU_TELP, MSU_FAX, MSU_WEBSITE, MSU_EMAIL, MSU_PARENT, MSU_ISAKTIF, MST_PEGAWAI_MPG_KODE, MPG_GELAR_DEPAN, MPG_GELAR_BELAKANG, MPG_NAMA');
		$this->db->select("TO_CHAR(MSU_TGLSK,'DD-MM-YYYY') AS TGL_SK", FALSE);
		$this->db->from('MST_UNIT');
		$this->db->join('MST_PEGAWAI', 'MST_UNIT.MST_PEGAWAI_MPG_KODE = MST_PEGAWAI.MPG_KODE', 'left');
		$this->db->order_by('MSU_KODE','asc');
		$qry = $this->db->get();
        return $qry;
    }*/

    /*backup 2021-05-21
    function get_unit_by_id($id) {
		$this->db->select('MSU_KODE, MSU_NAMA, MSU_TGLSK, MSU_ALAMAT, MSU_TELP, MSU_FAX, MSU_WEBSITE, MSU_EMAIL, MSU_PARENT, MSU_ISAKTIF, MST_PEGAWAI_MPG_KODE, MPG_GELAR_DEPAN, MPG_GELAR_BELAKANG, MPG_NAMA');
		$this->db->select("TO_CHAR(MSU_TGLSK,'DD-MM-YYYY') AS TGL_SK", FALSE);
		$this->db->from('MST_UNIT');
		$this->db->join('MST_PEGAWAI', 'MST_UNIT.MST_PEGAWAI_MPG_KODE = MST_PEGAWAI.MPG_KODE', 'left');
		$this->db->where('MST_UNIT.MSU_KODE', $id); 
		$qry = $this->db->get();
        return $qry;
    }*/

    /*backup 2021-05-21
    function get_unit_by_name($name) {
		$this->db->select('MSU_KODE, MSU_NAMA, MSU_TGLSK, MSU_ALAMAT, MSU_TELP, MSU_FAX, MSU_WEBSITE, MSU_EMAIL, MSU_PARENT, MSU_ISAKTIF, MST_PEGAWAI_MPG_KODE, MPG_GELAR_DEPAN, MPG_GELAR_BELAKANG, MPG_NAMA');
		$this->db->select("TO_CHAR(MSU_TGLSK,'DD-MM-YYYY') AS TGL_SK", FALSE);
		$this->db->from('MST_UNIT');
		$this->db->join('MST_PEGAWAI', 'MST_UNIT.MST_PEGAWAI_MPG_KODE = MST_PEGAWAI.MPG_KODE', 'left');
		$this->db->like('lower(MSU_NAMA)', strtolower($name)); 
		$qry = $this->db->get();
        return $qry;
    }*/
	
    function insert($data) {
		try {
			$this->db->set('MSU_TGLSK', "TO_DATE('".$data['MSU_TGLSK']."','DD-MM-YYYY')", FALSE);
			unset($data['MSU_TGLSK']);
			$qry = $this->db->insert('MST_UNIT', $data);
			if (!$qry) {
			  throw new Exception('error in query');
			  return false;
			}        
		return $qry;
		} catch (Exception $e) {
			return;
		}
    }
    
    function update($data, $id) {
		try {
			$this->db->set('MSU_TGLSK', "TO_DATE('".$data['MSU_TGLSK']."','DD-MM-YYYY')", FALSE);
			unset($data['MSU_TGLSK']);
			$this->db->where('MSU_KODE', $id);
			$qry = $this->db->update('MST_UNIT', $data); 
			if (!$qry) {
			  throw new Exception('error in query');
			  return false;
			}        
		return $qry;
		} catch (Exception $e) {
			return;
		}
    }
    
    function delete($id) {
        $this->db->delete('MST_UNIT', array('MSU_KODE' => $id)); 
		return "1";
    }

    function view($params) {
        $qry = $this->ora_call_procedure_cursor('VIEW_MST_UNIT', $params);
        return $qry;
    }
    
    function store_proc($params) {
        $qry = $this->ora_call_procedure('SP_MST_UNIT', $params);
        return $qry;
    }

}