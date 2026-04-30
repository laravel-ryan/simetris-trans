<?php
class Laporan_jumlah_pendonor_model extends MY_Model
{

	public function __construct()
	{
		parent::__construct();
	}

	function cari_laporan_b1_model($inputs)
	{
		$tanggalRegistrasi1 = !empty($inputs['tanggalRegistrasi1']) ? $inputs['tanggalRegistrasi1'] : '';
		$tanggalRegistrasi2 = !empty($inputs['tanggalRegistrasi2']) ? $inputs['tanggalRegistrasi2'] : '';

		$sql = "SELECT * FROM lap_b1_donor(?, ?)";

		return $this->db->query($sql, array($tanggalRegistrasi1, $tanggalRegistrasi2));
	}

	function cari_laporan_b2_model($inputs)
	{
		$tanggalRegistrasi1B = !empty($inputs['tanggalRegistrasi1B']) ? $inputs['tanggalRegistrasi1B'] : '';
		$tanggalRegistrasi2B = !empty($inputs['tanggalRegistrasi2B']) ? $inputs['tanggalRegistrasi2B'] : '';

		$sql = "SELECT * FROM lap_b2_donor(?, ?)";

		return $this->db->query($sql, array($tanggalRegistrasi1B, $tanggalRegistrasi2B));
	}
}
