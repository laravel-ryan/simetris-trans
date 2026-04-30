<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class mst_instalasi_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }

    function get_unit_instalasi() {
        $this->db->select('MINS_KODE, MINS_NAMA, MINS_LABEL, 
                    MINS_DESKRIPSI, MINS_RESETNO, MINS_RESETKWI, 
                    MINS_PARENT, MINS_LEVEL, MINS_ISAKTIF, 
                    MINS_JENIS_INSTALASI, MINS_MSU_KODE, MINS_MSMF_KODE, MST_SMF.MSMF_NAMA,
                    MINS_BACKDATE_REG, MINS_BACKDATE_PLY, MINS_BACKDATE_BYR, MINS_VALIDATE_BYR, 
                    MINS_STATUS_BYR, MINS_STATUS_BRIDGING, MINS_BACKDATE_RUJUKAN');
        $this->db->join('MST_SMF', 'MST_UNIT_INSTALASI.MINS_MSMF_KODE=MST_SMF.MSMF_KODE', 'left');
        $this->db->order_by('MINS_KODE', 'asc');
        $qry = $this->db->get('MST_UNIT_INSTALASI');
        return $qry;
    }

    function get_unit_instalasi_by_id($id) {
        $this->db->select('MINS_KODE, MINS_NAMA, MINS_LABEL, 
                    MINS_DESKRIPSI, MINS_RESETNO, MINS_RESETKWI, 
                    MINS_PARENT, MINS_LEVEL, MINS_ISAKTIF, 
                    MINS_JENIS_INSTALASI, MINS_MSU_KODE, MINS_MSMF_KODE, MST_SMF.MSMF_NAMA,
                    MINS_BACKDATE_REG, MINS_BACKDATE_PLY, MINS_BACKDATE_BYR, MINS_VALIDATE_BYR, 
                    MINS_STATUS_BYR, MINS_STATUS_BRIDGING, MINS_BACKDATE_RUJUKAN,

                    SET_GD_SGBRGM_KD_DEFAULT,REF_CARA_BAYAR_RCB_KODE_EXC,MINS_IS_RESERVASI_NON_UMUM,MINS_STATUS_BYR_OTOMATIS,
                    MINS_IMAGE, MINS_NOTELP_PIC_PELAYANAN, MINS_KODE_AHS, MINS_STATUS_CETAK_SKDP, MINS_STATUS_NO_URUT_TAMPIL,
                    MINS_IS_TUJUAN_SISRUTE, MINS_IP_ANTRIAN, MINS_MAX_BACKDATE_PLY, MINS_NO_URUT_TAMPIL, MINS_IS_PILIH_DOKTER,
                    MINS_JENIS_SHIFT, MINS_LOC_KODE, MINS_IS_LIHAT_JADWAL, MINS_IS_DOKTER_TAMPIL, MINS_MAX_REGIRJ_WITH_RESERVASI,
                    MINS_IS_TAMPIL_NO_URUT_RSV, MINS_IS_TRANSFER_TAG_RUJUKAN, MINS_STATUS_GANTI_DOKTER_RSV, MINS_NAMA_EN,
                    MINS_IS_EMR, MST_PEGAWAI_MPG_KODE_PJ, MINS_LOC_KODE_DEFAULT
                ');
        $this->db->join('MST_SMF', 'MST_UNIT_INSTALASI.MINS_MSMF_KODE=MST_SMF.MSMF_KODE', 'left');
        $qry = $this->db->get_where('MST_UNIT_INSTALASI', array('MINS_KODE' => $id));
        return $qry;
    }

    function get_unit_instalasi_by_name($name) {
        $this->db->select('MINS_KODE, MINS_NAMA, MINS_LABEL, 
                    MINS_DESKRIPSI, MINS_RESETNO, MINS_RESETKWI, 
                    MINS_PARENT, MINS_LEVEL, MINS_ISAKTIF, 
                    MINS_JENIS_INSTALASI, MINS_MSU_KODE, MINS_MSMF_KODE, MST_SMF.MSMF_NAMA,
                    MINS_BACKDATE_REG, MINS_BACKDATE_PLY, MINS_BACKDATE_BYR, MINS_VALIDATE_BYR, 
                    MINS_STATUS_BYR, MINS_STATUS_BRIDGING, MINS_BACKDATE_RUJUKAN,
                    
                    SET_GD_SGBRGM_KD_DEFAULT,REF_CARA_BAYAR_RCB_KODE_EXC,MINS_IS_RESERVASI_NON_UMUM,MINS_STATUS_BYR_OTOMATIS,
                    MINS_IMAGE, MINS_NOTELP_PIC_PELAYANAN, MINS_KODE_AHS, MINS_STATUS_CETAK_SKDP, MINS_STATUS_NO_URUT_TAMPIL,
                    MINS_IS_TUJUAN_SISRUTE, MINS_IP_ANTRIAN, MINS_MAX_BACKDATE_PLY, MINS_NO_URUT_TAMPIL, MINS_IS_PILIH_DOKTER,
                    MINS_JENIS_SHIFT, MINS_LOC_KODE, MINS_IS_LIHAT_JADWAL, MINS_IS_DOKTER_TAMPIL, MINS_MAX_REGIRJ_WITH_RESERVASI,
                    MINS_IS_TAMPIL_NO_URUT_RSV, MINS_IS_TRANSFER_TAG_RUJUKAN, MINS_STATUS_GANTI_DOKTER_RSV, MINS_NAMA_EN,
                    MINS_IS_EMR, MST_PEGAWAI_MPG_KODE_PJ, MINS_LOC_KODE_DEFAULT
                    ');
        $this->db->join('MST_SMF', 'MST_UNIT_INSTALASI.MINS_MSMF_KODE=MST_SMF.MSMF_KODE', 'left');
        $this->db->like('lower(MINS_NAMA)', strtolower($name));
        $qry = $this->db->get('MST_UNIT_INSTALASI');
        return $qry;
    }

    function insert($data) {
        $this->db->set('MINS_LASTUPDATE', 'SYSDATE', FALSE);
        $qry = $this->db->insert('MST_UNIT_INSTALASI', $data);
        return "1";
    }

    function update($data, $id) {
        $this->db->where('MINS_KODE', $id);
        $this->db->set('MINS_LASTUPDATE', 'SYSDATE', FALSE);
        $qry = $this->db->update('MST_UNIT_INSTALASI', $data);
        return "1";
    }

    function delete($id) {
        $this->db->delete('MST_UNIT_INSTALASI', array('MINS_KODE' => $id));
        return "1";
    }

    function get_last_id($params) {
        $this->db->select_max('MINS_KODE');
        $qry = $this->db->get_where('MST_UNIT_INSTALASI', array('MINS_PARENT' => $params));
        return $qry;
    }

    ///
    function getAllGudangBarangMedis() {
        $this->db->select('SGBRGM_KODE, SGBRGM_NAMA');
        $this->db->from('SET_GUDANG_BARANG_MEDIS');
        $this->db->where('SGBRGM_ISAKTIF', '1');
        $qry = $this->db->get();
        return $qry;
    }
    function getAllCaraBayar() {
        $this->db->select('RCB_KODE, RCB_NAMA');
        $this->db->from('REF_CARA_BAYAR');
        $this->db->where('RCB_ISAKTIF', '1');
        $this->db->where('RCB_LEVEL', '3');

        $qry = $this->db->get();
        return $qry;
    }
    function getAllPegawaiMPGkodePJ() {
        $this->db->select('MPG_KODE, MPG_GELAR_DEPAN, MPG_GELAR_BELAKANG, MPG_NAMA');
        $this->db->from('MST_PEGAWAI');
        $this->db->where('MPG_ISAKTIF', '1');
        $this->db->order_by('MPG_NAMA', 'asc');
        $qry = $this->db->get();
        return $qry;
    }

    public function getAllExceptLev3Ins() {
        $this->db->select('MINS_KODE as id,MINS_NAMA as name,MINS_LABEL, MINS_PARENT as parent');
        $this->db->from('MST_UNIT_INSTALASI');
        $this->db->where_in('MINS_LEVEL', array('1','2'));
        $this->db->order_by('MINS_KODE','asc');
        $data = $this->db->get()->result_array();
        return $data;
    }


    //data tabels
    private function _get_datatables_query()
	{
        // $this->db->from($this->table);
        $this->db->select('MINS_KODE, MINS_NAMA, MINS_LABEL, 
        MINS_DESKRIPSI, MINS_RESETNO, MINS_RESETKWI, 
        MINS_PARENT, MINS_LEVEL, MINS_ISAKTIF, 
        MINS_JENIS_INSTALASI, MINS_MSU_KODE, MINS_MSMF_KODE, MST_SMF.MSMF_NAMA,
        MINS_BACKDATE_REG, MINS_BACKDATE_PLY, MINS_BACKDATE_BYR, MINS_VALIDATE_BYR, 
        MINS_STATUS_BYR, MINS_STATUS_BRIDGING, MINS_BACKDATE_RUJUKAN');
        $this->db->from('MST_UNIT_INSTALASI');
        $this->db->join('MST_SMF', 'MST_UNIT_INSTALASI.MINS_MSMF_KODE=MST_SMF.MSMF_KODE', 'left');
        $this->db->order_by('MINS_KODE', 'asc');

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

}

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */