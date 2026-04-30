<?php
if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Mst_tind_nonjamin_unit_model extends MY_Model
{

	public function __construct()
	{
		parent::__construct();
	}


	function get_tindnonjamin()
	{
		$this->db->select('MTNJMNU_KODE, MST_UNIT_INST_MINS_KODE, MINS_NAMA, REF_CARA_BAYAR_RCB_KODE, RCB_NAMA, MST_PRODUK_MPRO_KODE, MPRO_NAMA, MTNJMNU_TGL_AWAL, MTNJMNUN_TGL_AKHIR,	MTNJMNU_PERSEN_SUBSIDI, MTNJMNU_NOMINAL_SUBSIDI, MTNJMNU_LASTUPDATE, MTNJMNU_USERUPDATE');
		$this->db->from('MST_TIND_NONJAMIN_UNIT');
		$this->db->join('MST_UNIT_INSTALASI', 'MST_TIND_NONJAMIN_UNIT.MST_UNIT_INST_MINS_KODE = MST_UNIT_INSTALASI.MINS_KODE', 'left');
		$this->db->join('MST_PRODUK', 'MST_TIND_NONJAMIN_UNIT.MST_PRODUK_MPRO_KODE = MST_PRODUK.MPRO_KODE', 'left');
		$this->db->join('REF_CARA_BAYAR', 'MST_TIND_NONJAMIN_UNIT.REF_CARA_BAYAR_RCB_KODE = REF_CARA_BAYAR.RCB_KODE', 'left');
		$qry = $this->db->get();
		return $qry;
	}

	function get_tindnonjamin_by_id($id)
	{
		$this->db->select('MTNJMNU_KODE, MST_UNIT_INST_MINS_KODE, MINS_NAMA, REF_CARA_BAYAR_RCB_KODE, RCB_NAMA, MST_PRODUK_MPRO_KODE, MPRO_NAMA, MTNJMNU_TGL_AWAL, MTNJMNUN_TGL_AKHIR,	MTNJMNU_PERSEN_SUBSIDI, MTNJMNU_NOMINAL_SUBSIDI, MTNJMNU_LASTUPDATE, MTNJMNU_USERUPDATE');
		$this->db->from('MST_TIND_NONJAMIN_UNIT');
		$this->db->join('MST_UNIT_INSTALASI', 'MST_TIND_NONJAMIN_UNIT.MST_UNIT_INST_MINS_KODE = MST_UNIT_INSTALASI.MINS_KODE', 'left');
		$this->db->join('MST_PRODUK', 'MST_TIND_NONJAMIN_UNIT.MST_PRODUK_MPRO_KODE = MST_PRODUK.MPRO_KODE', 'left');
		$this->db->join('REF_CARA_BAYAR', 'MST_TIND_NONJAMIN_UNIT.REF_CARA_BAYAR_RCB_KODE = REF_CARA_BAYAR.RCB_KODE', 'left');
		$this->db->where('MST_TIND_NONJAMIN_UNIT.MTNJMNU_KODE', $id);
		$qry = $this->db->get();
		return $qry;
	}

	function get_tindnonjamin_by_name($name)
	{
		$this->db->select('MTNJMNU_KODE, MST_UNIT_INST_MINS_KODE, MINS_NAMA, REF_CARA_BAYAR_RCB_KODE, RCB_NAMA, MST_PRODUK_MPRO_KODE, MPRO_NAMA, MTNJMNU_TGL_AWAL, MTNJMNUN_TGL_AKHIR,	MTNJMNU_PERSEN_SUBSIDI, MTNJMNU_NOMINAL_SUBSIDI, MTNJMNU_LASTUPDATE, MTNJMNU_USERUPDATE');
		$this->db->from('MST_TIND_NONJAMIN_UNIT');
		$this->db->join('MST_UNIT_INSTALASI', 'MST_TIND_NONJAMIN_UNIT.MST_UNIT_INST_MINS_KODE = MST_UNIT_INSTALASI.MINS_KODE', 'left');
		$this->db->join('MST_PRODUK', 'MST_TIND_NONJAMIN_UNIT.MST_PRODUK_MPRO_KODE = MST_PRODUK.MPRO_KODE', 'left');
		$this->db->join('REF_CARA_BAYAR', 'MST_TIND_NONJAMIN_UNIT.REF_CARA_BAYAR_RCB_KODE = REF_CARA_BAYAR.RCB_KODE', 'left');
		$this->db->like('lower(MST_TIND_NONJAMIN_UNIT.MTNJMNU_NAMA_TUJUAN)', strtolower($name));
		$qry = $this->db->get();
		return $qry;
	}

	public function getAllProduct()
	{
		$this->db->select('MPRO_KODE, MPRO_NAMA');
		$this->db->from('MST_PRODUK');
		$this->db->where('MPRO_ISAKTIF', '1');
		$this->db->order_by("MPRO_NAMA", "asc");
		$qry = $this->db->get();
		return $qry;
	}
	public function getAllProductByNama($nama)
	{
		$this->db->select('MPRO_KODE, MPRO_NAMA');
		$this->db->from('MST_PRODUK');
		$this->db->like('MPRO_NAMA', $nama);
		$this->db->order_by("MPRO_NAMA", "asc");
		$qry = $this->db->get();
		return $qry;
	}

	public function getAllCaraBayar()
	{
		$this->db->select('RCB_KODE, RCB_NAMA');
		$this->db->from('REF_CARA_BAYAR');
		$this->db->where(array('RCB_ISAKTIF' => '1', 'RCB_LEVEL' => '3'));
		$this->db->order_by("RCB_NAMA", "asc");
		$qry = $this->db->get();
		return $qry;
	}


	public function getAllUnitInstalasi()
	{
		$this->db->select('MINS_KODE, MINS_NAMA');
		$this->db->from('MST_UNIT_INSTALASI');
		$this->db->where(array('MINS_ISAKTIF' => '1', 'MINS_LEVEL' => '3'));
		$this->db->order_by("MINS_NAMA", "asc");
		$qry = $this->db->get();
		return $qry;
	}
	public function getAllUnitInstalasiByNama($nama)
	{
		$this->db->select('MINS_KODE, MINS_NAMA');
		$this->db->from('MST_UNIT_INSTALASI');
		$this->db->like('MINS_NAMA', $nama);
		$this->db->order_by("MINS_NAMA", "asc");
		$qry = $this->db->get();
		return $qry;
	}


	function getLastCode()
	{
		$this->db->select('CAST(MAX(CAST(MTNJMNU_KODE AS INTEGER))+1 AS VARCHAR(10)) AS KODE ');
		$this->db->from('MST_TIND_NONJAMIN_UNIT');
		$this->db->where("REGEXP_LIKE (MTNJMNU_KODE, '^[0-9]+$')");
		$qry = $this->db->get();
		$ret = $qry->row()->KODE;
		return $ret;
	}
	function insert($data)
	{
		$this->db->set('MTNJMNU_LASTUPDATE', 'SYSDATE', FALSE);
		$qry = $this->db->insert('MST_TIND_NONJAMIN_UNIT', $data);
		return "1";
	}

	function update($data, $id)
	{
		$this->db->set('MTNJMNU_LASTUPDATE', 'SYSDATE', FALSE);
		$this->db->where('MTNJMNU_KODE', $id);
		$qry = $this->db->update('MST_TIND_NONJAMIN_UNIT', $data);
		return "1";
	}

	function delete($id)
	{
		$this->db->delete('MST_TIND_NONJAMIN_UNIT', array('MTNJMNU_KODE' => $id));
		return "1";
	}
}
