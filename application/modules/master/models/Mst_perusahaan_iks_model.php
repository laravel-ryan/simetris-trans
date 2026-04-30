<?php
if (!defined('BASEPATH')) {
	exit('No direct script access allowed');
}

class Mst_perusahaan_iks_model extends MY_Model
{
	public function __construct()
	{
		parent::__construct();
	}

	public function get_mst_perusahaan_iks()
	{
		$this->db->select('MPIKS_KODE, MPIKS_NAMA, MPIKS_ALAMAT, MPIKS_NOTELP, MPIKS_FAX, MPIKS_EMAIL, MPIKS_CP, MPIKS_KODEPOS, MPIKS_ISAKTIF, REF_CARA_BAYAR_RCB_KODE, RCB_NAMA, REF_KOTAKAB_RKO_KODE, RKO_NAMA, MPIKS_TGL_AWAL, MPIKS_TGL_AKHIR');
		$this->db->from('MST_PERUSAHAAN_IKS');
		$this->db->join('REF_CARA_BAYAR', 'MST_PERUSAHAAN_IKS.REF_CARA_BAYAR_RCB_KODE = REF_CARA_BAYAR.RCB_KODE', 'left');
		$this->db->join('REF_KOTAKAB', 'MST_PERUSAHAAN_IKS.REF_KOTAKAB_RKO_KODE = REF_KOTAKAB.RKO_KODE', 'left');
		$qry = $this->db->get();
		return $qry;
	}

	public function get_cara_bayar()
	{
		$this->db->select('RCB_KODE, RCB_NAMA');
		$this->db->from('REF_CARA_BAYAR');
		$this->db->where('RCB_ISAKTIF', '1');
		$qry = $this->db->get();
		return $qry;
	}

	public function get_kotakab()
	{
		$this->db->select('RKO_KODE, RKO_NAMA');
		$this->db->from('REF_KOTAKAB');
		$this->db->where('RKO_ISAKTIF', '1');
		$qry = $this->db->get();
		return $qry;
	}

	public function get_mst_perusahaan_iks_by_id($id)
	{
		$this->db->select('MPIKS_KODE, MPIKS_NAMA, MPIKS_ALAMAT, MPIKS_NOTELP, MPIKS_FAX, MPIKS_EMAIL, MPIKS_CP, MPIKS_KODEPOS, MPIKS_ISAKTIF, REF_CARA_BAYAR_RCB_KODE, RCB_NAMA, REF_KOTAKAB_RKO_KODE, RKO_NAMA, MPIKS_TGL_AWAL, MPIKS_TGL_AKHIR');
		$this->db->select("TO_CHAR(MPIKS_TGL_AWAL,'DD-MM-YYYY') AS TGLAWAL", FALSE);
		$this->db->select("TO_CHAR(MPIKS_TGL_AKHIR,'DD-MM-YYYY') AS TGLAKHIR", FALSE);
		$this->db->from('MST_PERUSAHAAN_IKS');
		$this->db->join('REF_CARA_BAYAR', 'MST_PERUSAHAAN_IKS.REF_CARA_BAYAR_RCB_KODE = REF_CARA_BAYAR.RCB_KODE', 'left');
		$this->db->join('REF_KOTAKAB', 'MST_PERUSAHAAN_IKS.REF_KOTAKAB_RKO_KODE = REF_KOTAKAB.RKO_KODE', 'left');
		$this->db->where('MST_PERUSAHAAN_IKS.MPIKS_KODE', $id);
		$qry = $this->db->get();
		return $qry;
	}

	public function get_mst_perusahaan_iks_by_name($name)
	{
		$this->db->select('MPIKS_KODE, MPIKS_NAMA, MPIKS_ALAMAT, MPIKS_NOTELP, MPIKS_FAX, MPIKS_EMAIL, MPIKS_CP, MPIKS_KODEPOS, MPIKS_ISAKTIF, REF_CARA_BAYAR_RCB_KODE, RCB_NAMA, REF_KOTAKAB_RKO_KODE, RKO_NAMA, MPIKS_TGL_AWAL, MPIKS_TGL_AKHIR');
		$this->db->from('MST_PERUSAHAAN_IKS');
		$this->db->join('REF_CARA_BAYAR', 'MST_PERUSAHAAN_IKS.REF_CARA_BAYAR_RCB_KODE = REF_CARA_BAYAR.RCB_KODE', 'left');
		$this->db->join('REF_KOTAKAB', 'MST_PERUSAHAAN_IKS.REF_KOTAKAB_RKO_KODE = REF_KOTAKAB.RKO_KODE', 'left');
		$this->db->like('lower(MPIKS_NAMA)', strtolower($name));
		$qry = $this->db->get();
		return $qry;
	}

	public function insert($data)
	{
		$this->db->set('MPIKS_KODE', $data['MPIKS_KODE'], TRUE);
		$this->db->set('MPIKS_NAMA', $data['MPIKS_NAMA'], TRUE);
		$this->db->set('MPIKS_ALAMAT', $data['MPIKS_ALAMAT'], TRUE);
		$this->db->set('MPIKS_NOTELP', $data['MPIKS_NOTELP'], TRUE);
		$this->db->set('MPIKS_FAX', $data['MPIKS_FAX'], TRUE);
		$this->db->set('MPIKS_EMAIL', $data['MPIKS_EMAIL'], TRUE);
		$this->db->set('MPIKS_CP', $data['MPIKS_CP'], TRUE);
		$this->db->set('MPIKS_KODEPOS', $data['MPIKS_KODEPOS'], TRUE);
		$this->db->set('MPIKS_ISAKTIF', $data['MPIKS_ISAKTIF'], TRUE);
		$this->db->set('REF_CARA_BAYAR_RCB_KODE', $data['REF_CARA_BAYAR_RCB_KODE'], TRUE);
		$this->db->set('REF_KOTAKAB_RKO_KODE', $data['REF_KOTAKAB_RKO_KODE'], TRUE);
		$this->db->set('MPIKS_TGL_AWAL', "TO_DATE('".$data['MPIKS_TGL_AWAL']."', 'YYYY/MM/DD')", false);
		$this->db->set('MPIKS_TGL_AKHIR', "TO_DATE('".$data['MPIKS_TGL_AKHIR']."', 'YYYY/MM/DD')", false);
		$this->db->set('MPIKS_USERUPDATE', $data['MPIKS_USERUPDATE'], TRUE);
		$qry = $this->db->insert('MST_PERUSAHAAN_IKS');
		return "1";
	}

	public function update($data, $id)
	{
		$this->db->set('MPIKS_NAMA', $data['MPIKS_NAMA'], TRUE);
		$this->db->set('MPIKS_ALAMAT', $data['MPIKS_ALAMAT'], TRUE);
		$this->db->set('MPIKS_NOTELP', $data['MPIKS_NOTELP'], TRUE);
		$this->db->set('MPIKS_FAX', $data['MPIKS_FAX'], TRUE);
		$this->db->set('MPIKS_EMAIL', $data['MPIKS_EMAIL'], TRUE);
		$this->db->set('MPIKS_CP', $data['MPIKS_CP'], TRUE);
		$this->db->set('MPIKS_KODEPOS', $data['MPIKS_KODEPOS'], TRUE);
		$this->db->set('MPIKS_ISAKTIF', $data['MPIKS_ISAKTIF'], TRUE);
		$this->db->set('REF_CARA_BAYAR_RCB_KODE', $data['REF_CARA_BAYAR_RCB_KODE'], TRUE);
		$this->db->set('REF_KOTAKAB_RKO_KODE', $data['REF_KOTAKAB_RKO_KODE'], TRUE);
		$this->db->set('MPIKS_TGL_AWAL', "TO_DATE('".$data['MPIKS_TGL_AWAL']."', 'YYYY/MM/DD')", false);
		$this->db->set('MPIKS_TGL_AKHIR', "TO_DATE('".$data['MPIKS_TGL_AKHIR']."', 'YYYY/MM/DD')", false);
		$this->db->set('MPIKS_USERUPDATE', $data['MPIKS_USERUPDATE'], TRUE);
		$this->db->where('MPIKS_KODE', $id);
		$qry = $this->db->update('MST_PERUSAHAAN_IKS');
		return "1";
	}

	public function delete($id)
	{
		$this->db->delete('MST_PERUSAHAAN_IKS', array('MPIKS_KODE' => $id));
		return "1";
	}
}
