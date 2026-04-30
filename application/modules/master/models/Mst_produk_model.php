<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class mst_produk_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }

    function get_produk() {
        $this->db->select('MPRO_KODE, MPRO_NAMA, MPRO_PARENT, MPRO_ISAKTIF, MPRO_ISGENERAL, REF_KATEGORI_PLY_RKPL_KODE, RKPL_NAMA, MPRO_ISGROUP, REF_KLAS_TIND_RKTIND_KODE, RKTIND_NAMA');
        $this->db->from('MST_PRODUK');
        $this->db->join('REF_KATEGORI_PLY', 'MST_PRODUK.REF_KATEGORI_PLY_RKPL_KODE = REF_KATEGORI_PLY.RKPL_KODE', 'left');
        $this->db->join('REF_KLASIFIKASI_TINDAKAN', 'MST_PRODUK.REF_KLAS_TIND_RKTIND_KODE = REF_KLASIFIKASI_TINDAKAN.RKTIND_KODE', 'left');
        $this->db->order_by('MPRO_KODE', 'asc');
        $qry = $this->db->get();
        return $qry;
    }

    function getProdukByParent($parent) {
        $this->db->select('MP.MPRO_KODE, MP.MPRO_NAMA');
        $this->db->from('MST_PRODUK MP');
        $this->db->join('REF_KATEGORI_PLY RKP', 'RKP.RKPL_KODE = MP.REF_KATEGORI_PLY_RKPL_KODE', 'LEFT');
        $this->db->where('RKP.RKPL_KODE', $parent);
        $this->db->where("(MP.MPRO_KODE IS NOT NULL OR MP.MPRO_PARENT <> '0')");
        $this->db->order_by('MP.MPRO_KODE', 'ASC');
        $qry = $this->db->get();
        if ($qry->num_rows() > 0) {
            return $qry->result();
        } else {
            return NULL;
        }
    }

    function getAllProduk() {
        $this->db->select('MPRO_KODE, MPRO_NAMA, MPRO_PARENT, MPRO_ISAKTIF, MPRO_ISGENERAL, REF_KATEGORI_PLY_RKPL_KODE, RKPL_NAMA, MPRO_ISGROUP, REF_KLAS_TIND_RKTIND_KODE, RKTIND_NAMA');
        $this->db->from('MST_PRODUK');
        $this->db->join('REF_KATEGORI_PLY', 'MST_PRODUK.REF_KATEGORI_PLY_RKPL_KODE = REF_KATEGORI_PLY.RKPL_KODE', 'left');
        $this->db->join('REF_KLASIFIKASI_TINDAKAN', 'MST_PRODUK.REF_KLAS_TIND_RKTIND_KODE = REF_KLASIFIKASI_TINDAKAN.RKTIND_KODE', 'left');
        $this->db->order_by('MPRO_NAMA', 'ASC');
        $qry = $this->db->get();
        return $qry;
    }

    function insert($data) {
        $data_result = $this->db->query("SELECT * FROM MST_PRODUK WHERE MPRO_KODE ='" . $data['MPRO_KODE'] . "' ");
        if ( $data_result->num_rows() > 0) {
			return "3";
		}else{
            $this->db->set('MPRO_LASTUPDATE', 'SYSDATE', FALSE);
            $this->db->insert('MST_PRODUK', $data);
            return "1";
        }
    }

    function get_produk_by_id($id) {
        $this->db->select("A.MPRO_KODE AS KODE, A.MPRO_NAMA AS NAMA, NVL(A.MPRO_ISAKTIF,'0') AS IS_AKTIF, A.REF_JNS_TENAGAKERJA_KD AS JENIS_TENAGA_KERJA", FALSE);
        $this->db->select("NVL(A.MPRO_ISGENERAL, '0') AS IS_GENERAL, A.REF_KATEGORI_PLY_RKPL_KODE AS KATEGORI_TINDAKAN, NVL(A.MPRO_ISGROUP, '0') AS IS_GROUP", FALSE);
        $this->db->select("A.REF_KLAS_TIND_RKTIND_KODE AS KLASIFIKASI_TINDAKAN, A.MPRO_TIPE_TIND AS TIPE_TINDAKAN, NVL(A.MPRO_INPUT_MANUAL,'0') AS IS_MANUAL, A.REF_FRM_TND_RFTIND_KD AS FORMASI_TINDAKAN", FALSE);
        $this->db->select("NVL(A.MPRO_IS_ADJUST_JSRS, '0') AS JS_RS, NVL(A.MPRO_IS_ADJUST_JSBHP, '0') AS JS_BHP, NVL(A.MPRO_IS_ADJUST_JSALAT, '0') AS JS_ALAT", FALSE);
        $this->db->select("NVL(A.MPRO_IS_ADJUST_JPOPERATOR, '0') AS JS_OPERATOR, NVL(A.MPRO_IS_ADJUST_JPANESTHESI, '0') AS JS_ANESTHESI, NVL(A.MPRO_IS_ADJUST_JPPARAMEDIK, '0') AS JS_PARAMEDIK", FALSE);
        $this->db->select("A.MPRO_PARENT AS PARENT, B.MPRO_NAMA AS PARENT_NAMA", FALSE);
        $this->db->select("A.MPRO_NAMA_EN AS NAMA_ENG, A.REF_WAKTU_TIND_RWTIND_KODE AS KODE_WAKTU_TINDAKAN, A.MST_KEG_LOGB_MKL_KODE AS KODE_KEGIATAN_LOGBOOK, A.REF_KOMP_TRF_INA_RKTINA_KODE AS KODE_KOMPONEN_TIRIF", FALSE);
        $this->db->from('MST_PRODUK A');
        $this->db->join('MST_PRODUK B', 'B.MPRO_KODE = A.MPRO_PARENT', 'LEFT');
        $this->db->where('A.MPRO_KODE', $id);
        $qry = $this->db->get();
        return $qry;
    }

    function get_produk_by_name($name) {
        $this->db->select('MPRO_KODE, MPRO_NAMA, MPRO_PARENT, MPRO_ISAKTIF, MPRO_ISGENERAL, REF_KATEGORI_PLY_RKPL_KODE, RKPL_NAMA, MPRO_ISGROUP, REF_KLAS_TIND_RKTIND_KODE, RKTIND_NAMA');
        $this->db->from('MST_PRODUK');
        $this->db->join('REF_KATEGORI_PLY', 'MST_PRODUK.REF_KATEGORI_PLY_RKPL_KODE = REF_KATEGORI_PLY.RKPL_KODE', 'left');
        $this->db->join('REF_KLASIFIKASI_TINDAKAN', 'MST_PRODUK.REF_KLAS_TIND_RKTIND_KODE = REF_KLASIFIKASI_TINDAKAN.RKTIND_KODE', 'left');
        $this->db->like('LOWER(MPRO_NAMA)', strtolower($name));
        $this->db->order_by('MPRO_NAMA', 'ASC');
        $qry = $this->db->get();
        return $qry;
    }
    function get_produk_by_kategori($name) {
        $this->db->select('MPRO_KODE, MPRO_NAMA, MPRO_PARENT, MPRO_ISAKTIF, MPRO_ISGENERAL, REF_KATEGORI_PLY_RKPL_KODE, RKPL_NAMA, MPRO_ISGROUP, REF_KLAS_TIND_RKTIND_KODE, RKTIND_NAMA');
        $this->db->from('MST_PRODUK');
        $this->db->join('REF_KATEGORI_PLY', 'MST_PRODUK.REF_KATEGORI_PLY_RKPL_KODE = REF_KATEGORI_PLY.RKPL_KODE', 'left');
        $this->db->join('REF_KLASIFIKASI_TINDAKAN', 'MST_PRODUK.REF_KLAS_TIND_RKTIND_KODE = REF_KLASIFIKASI_TINDAKAN.RKTIND_KODE', 'left');
        $this->db->like('LOWER(RKPL_KODE)', strtolower($name));
        $this->db->order_by('MPRO_NAMA', 'ASC');
        $qry = $this->db->get();
        return $qry;
    }

    function get_produk_by_ply($key = null) {
        $this->db->select('MPRO_KODE, MPRO_NAMA, CASE MPRO_ISAKTIF WHEN \'1\' THEN \'<span class="label label-success">Aktif</span>\' ELSE \'<span class="label label-important">Nonaktif</span>\' END AS ISAKTIF, RKPL_NAMA, RKTIND_NAMA, MPRO_PARENT, MPRO_ISAKTIF, MPRO_ISGENERAL, REF_KATEGORI_PLY_RKPL_KODE, MPRO_ISGROUP, REF_KLAS_TIND_RKTIND_KODE', false);
        $this->db->from('MST_PRODUK');
        $this->db->join('REF_KATEGORI_PLY', 'MST_PRODUK.REF_KATEGORI_PLY_RKPL_KODE = REF_KATEGORI_PLY.RKPL_KODE', 'left');
        $this->db->join('REF_KLASIFIKASI_TINDAKAN', 'MST_PRODUK.REF_KLAS_TIND_RKTIND_KODE = REF_KLASIFIKASI_TINDAKAN.RKTIND_KODE', 'left');
        if ($key) {
            $this->db->where('MST_PRODUK.REF_KATEGORI_PLY_RKPL_KODE', $key);
        }
        $qry = $this->db->get();
        return $qry;
    }

    function update($data, $id) {
        $this->db->set('MPRO_LASTUPDATE', 'SYSDATE', FALSE);
        $this->db->where('MPRO_KODE', $id);
        $this->db->update('MST_PRODUK', $data);
        return "1";
    }

    function delete($id) {
        $this->db->delete('MST_PRODUK', array('MPRO_KODE' => $id));
        return "1";
    }

    function updateCol($col, $val, $key) {

        $data = array(
            $col => $val
        );
        $this->db->where('MPRO_KODE', $key);
        $this->db->update('MST_PRODUK', $data);
    }

    function getAllKategoriPelayanan() {
        $this->db->select('RKPL_KODE, RKPL_NAMA, TO_NUMBER(RKPL_KODE) KODE', FALSE);
        $this->db->from('REF_KATEGORI_PLY');
        $this->db->where('RPKL_ISAKTIF', '1');
        $this->db->order_by('KODE', 'ASC');
        $qry = $this->db->get();
        return $qry;
    }

    function getAllKategoriParent() {
        $query = $this->db->query("SELECT  DISTINCT MPRO_KODE , MPRO_NAMA 
        FROM MST_PRODUK 
        WHERE MPRO_ISGROUP = '1'
        ORDER BY MPRO_KODE, MPRO_NAMA ASC");
        return $query;
    }

    function getAllKlasifikasiTindakan() {
        $this->db->select('RKTIND_KODE, RKTIND_NAMA');
        $this->db->from('REF_KLASIFIKASI_TINDAKAN');
        $this->db->where('RKTIND_ISAKTIF', '1');
        $qry = $this->db->get();
        return $qry;
    }

    function getAllFormasiTindakan() {
        $this->db->select('RFTIND_KODE, RFTIND_NAMA');
        $this->db->from('REF_FORMASI_TINDAKAN');
        $this->db->where('RFTIND_ISAKTIF', '1');
        $qry = $this->db->get();
        return $qry;
    }

    function getAllJenisKetenagaKerjaan() {
        $this->db->select('RJKTK_KODE, RJKTK_NAMA');
        $this->db->from('REF_JENIS_KETENAGAKERJAAN');
        $this->db->where('RJKTK_ISAKTIF', '1');
        $qry = $this->db->get();
        return $qry;
    }

    function getAllJenisTindakanWaktu() {
        $this->db->select('RWTIND_KODE');
        $this->db->select("TO_CHAR(RWTIND_WAKTU_MULAI,'HH24:MI:SS') AS RWTIND_WAKTU_MULAI", false);
        $this->db->select("TO_CHAR(RWTIND_WAKTU_SELESAI,'HH24:MI:SS') AS RWTIND_WAKTU_SELESAI", false);
        $this->db->from('REF_WAKTU_TINDAKAN');
        $this->db->where('RWTIND_ISAKTIF', '1');
        $qry = $this->db->get();
        return $qry;
    }

    function getAllKegiatanlogbook() {
        $this->db->select('MKL_KODE, MKL_NAMA');
        $this->db->from('MST_KEGIATAN_LOGBOOK');
        $this->db->where('MKL_ISAKTIF', '1');
        $qry = $this->db->get();
        return $qry;
    }

    function getAllkomponenTarif() {
        $this->db->select('RKTINA_KODE, RKTINA_NAMA');
        $this->db->from('REF_KOMPONEN_TARIF_INACBG');
        $this->db->where('RKTINA_ISAKTIF', '1');
        $qry = $this->db->get();
        return $qry;
    }

    function getParentProdukByKey($keyWord, $kategori) {
        $key = strtolower($keyWord);
        $query = $this->db->query("
            SELECT * FROM(
                SELECT MPRO_KODE, MPRO_NAMA FROM MST_PRODUK 
                WHERE MPRO_ISAKTIF ='1' 
                AND REF_KATEGORI_PLY_RKPL_KODE = '$kategori'
                AND (LOWER(MPRO_KODE) LIKE '%$key%' OR LOWER(MPRO_NAMA) LIKE '%$key%')
            ) WHERE ROWNUM <= 100
        ");
        if ($query->num_rows() > 0) {
            return $query->result();
        } else {
            return NULL;
        }
    }



    ////========================
    var $table = 'MST_PRODUK';
	var $column_order = array('MPRO_KODE','MPRO_NAMA','MPRO_ISAKTIF','REF_KATEGORI_PLY_RKPL_KODE','REF_KLAS_TIND_RKTIND_KODE',null); //set column field database for datatable orderable
	var $column_search = array('MPRO_KODE','MPRO_NAMA','REF_KATEGORI_PLY_RKPL_KODE'); //set column field database for datatable searchable just firstname , lastname , address are searchable
    var $order = array('MPRO_KODE' => 'desc'); // default order 
    

    private function _get_datatables_query()
	{
        // $this->db->from($this->table);
        $this->db->select('MPRO_KODE, MPRO_NAMA, MPRO_PARENT, MPRO_ISAKTIF, MPRO_ISGENERAL, REF_KATEGORI_PLY_RKPL_KODE, RKPL_NAMA, MPRO_ISGROUP, REF_KLAS_TIND_RKTIND_KODE, RKTIND_NAMA');
        $this->db->from('MST_PRODUK');
        $this->db->join('REF_KATEGORI_PLY', 'MST_PRODUK.REF_KATEGORI_PLY_RKPL_KODE = REF_KATEGORI_PLY.RKPL_KODE', 'left');
        $this->db->join('REF_KLASIFIKASI_TINDAKAN', 'MST_PRODUK.REF_KLAS_TIND_RKTIND_KODE = REF_KLASIFIKASI_TINDAKAN.RKTIND_KODE', 'left');
        $this->db->order_by('MPRO_KODE', 'asc');

		$i = 0;
	
		foreach ($this->column_search as $item) // loop column 
		{
			if($_POST['search']['value']) // if datatable send POST for search
			{
				
				if($i===0) // first loop
				{
					$this->db->group_start(); // open bracket. query Where with OR clause better with bracket. because maybe can combine with other WHERE with AND.
					$this->db->like($item, $_POST['search']['value']);
				}
				else
				{
					$this->db->or_like($item, $_POST['search']['value']);
				}

				if(count($this->column_search) - 1 == $i) //last loop
					$this->db->group_end(); //close bracket
			}
			$i++;
		}
		
		if(isset($_POST['order'])) // here order processing
		{
			$this->db->order_by($this->column_order[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
		} 
		else if(isset($this->order))
		{
			$order = $this->order;
			$this->db->order_by(key($order), $order[key($order)]);
		}
    }
    
    function get_datatables()
	{
        $this->_get_datatables_query();
		if($_POST['length'] != -1)
		$this->db->limit($_POST['length'], $_POST['start']);
		$query = $this->db->get();
		return $query->result();
    }
    
    function count_filtered()
	{
		$this->_get_datatables_query();
		$query = $this->db->get();
		return $query->num_rows();
	}

	public function count_all()
	{
		$this->db->from($this->table);
		return $this->db->count_all_results();
    }

    
// datatables 2 kategori
    function get_datatablesKategori($key)
	{
        $this->_get_datatables_query2($key);
		if($_POST['length'] != -1)
		$this->db->limit($_POST['length'], $_POST['start']);
		$query = $this->db->get();
		return $query->result();
    }
    
    private function _get_datatables_query2($key)
	{
        // $this->db->from($this->table);
        $this->db->select('MPRO_KODE, MPRO_NAMA, MPRO_PARENT, MPRO_ISAKTIF, MPRO_ISGENERAL, REF_KATEGORI_PLY_RKPL_KODE, RKPL_NAMA, MPRO_ISGROUP, REF_KLAS_TIND_RKTIND_KODE, RKTIND_NAMA');
        $this->db->from('MST_PRODUK');
        $this->db->join('REF_KATEGORI_PLY', 'MST_PRODUK.REF_KATEGORI_PLY_RKPL_KODE = REF_KATEGORI_PLY.RKPL_KODE', 'left');
        $this->db->join('REF_KLASIFIKASI_TINDAKAN', 'MST_PRODUK.REF_KLAS_TIND_RKTIND_KODE = REF_KLASIFIKASI_TINDAKAN.RKTIND_KODE', 'left');
        $this->db->order_by('MPRO_KODE', 'asc');
        $this->db->where('LOWER(REF_KATEGORI_PLY_RKPL_KODE)', $key);

		$i = 0;
	
		foreach ($this->column_search as $item) // loop column 
		{
			if($_POST['search']['value']) // if datatable send POST for search
			{
				
				if($i===0) // first loop
				{
					$this->db->group_start(); // open bracket. query Where with OR clause better with bracket. because maybe can combine with other WHERE with AND.
					$this->db->like($item, $_POST['search']['value']);
				}
				else
				{
					$this->db->or_like($item, $_POST['search']['value']);
				}

				if(count($this->column_search) - 1 == $i) //last loop
					$this->db->group_end(); //close bracket
			}
			$i++;
		}
		
		if(isset($_POST['order'])) // here order processing
		{
			$this->db->order_by($this->column_order[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
		} 
		else if(isset($this->order))
		{
			$order = $this->order;
			$this->db->order_by(key($order), $order[key($order)]);
        }
    }

    function count_filtered2($keys)
	{
		$this->_get_datatables_query2($keys);
		$query = $this->db->get();
		return $query->num_rows();
	}

	public function count_all2()
	{
		$this->db->from($this->table);
		return $this->db->count_all_results();
    }


}