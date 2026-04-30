<?php

class monitoring_hasil_cocokserasi_model extends MY_Model
{

    public function __construct()
    {
        parent::__construct();
        $this->db = $this->load->database('uptd', true);
    }

    public function loadTempat($input)
    {
        $this->db->select('tpld_status_lokasi_labu as kode');
        $this->db->from('trans_penerimaan_labu_darah');
        $this->db->order_by("tpld_status_lokasi_labu", "asc");
        $this->db->where('tpld_kode_labu', $input['key']);
        $data = $this->db->get();
        return $data;
    }

    public function loadData($param = array())
    {
        $where = '';
        if ($param['barcode'] !== '') {
            $where .= " AND B.DTUCRU_KODE_LABU = '" . $param['barcode'] . "'";
        }
        if ($param['fisik'] !== '') {
            $where .= " AND G.TPLD_KODE_FISIK = '" . $param['fisik'] . "'";
        }
        if ($param['goldar'] !== '') {
            $where .= " AND F.RGD_KODE = '" . $param['goldar'] . "'";
        }
        if ($param['awal'] !== '' AND $param['akhir'] !== '') {
            $where .= " AND C.TCU_TGL_CROSSMATCH::date BETWEEN TO_DATE('" . $param['awal'] . "', 'DD-MM-YYYY')::date AND TO_DATE('" . $param['akhir'] . "', 'DD-MM-YYYY')::date";
        }
        $query = $this->db->query("select a.tucru_id as id_utama,
			b.dtucru_id as id_kedua,
			b.dtucru_kode_labu as barcode,
			g.tpld_kode_fisik as fisik,
			c.tcu_nomr as nomr,
			e.mpas_nama as nama,
			to_char(c.tcu_tgl_crossmatch, 'dd-mm-yyyy hh24:mi') as tanggal,
			to_char((case
				when h.rjdrh_kriteria_tgl_ed = '1' then -- berdasarkan tanggal aftap
					(case
						when h.rjdrh_jenis_waktu = '1' then g.tpld_tgl_penerimaan + (h.rjdrh_masa_ed || ' hours')::interval
						when h.rjdrh_jenis_waktu = '2' then g.tpld_tgl_penerimaan + (h.rjdrh_masa_ed || ' days')::interval
						when h.rjdrh_jenis_waktu = '3' then g.tpld_tgl_penerimaan + (h.rjdrh_masa_ed || ' months')::interval
					end)
				when h.rjdrh_kriteria_tgl_ed = '2' then -- berdasarkan tanggal pengolahan
					(case
						when h.rjdrh_jenis_waktu = '1' then g.tpld_tgl_olah + (h.rjdrh_masa_ed || ' hours')::interval
						when h.rjdrh_jenis_waktu = '2' then g.tpld_tgl_olah + (h.rjdrh_masa_ed || ' days')::interval
						when h.rjdrh_jenis_waktu = '3' then g.tpld_tgl_olah + (h.rjdrh_masa_ed || ' months')::interval
					end)
			end), 'dd-mm-yyyy hh24:mi') as tanggal_ed,
			c.tcu_nama_pegawai_proses as petugas,
			f.rgd_nama as goldar,
			case 
			when i.tlabudrh_rhesus = 1
			then '+'
			else '-'
			end as rhesus,
			h.rjdrh_nama as produk,
		case 
			when a.tucru_hasil = 1
				then 'Compatible'
			else 'Incompatible'
			end as hasil,
		a.tucru_keterangan_hasil as alasan,
		j.rugdu_nama as uji,
		g.tpld_status_lokasi_labu as lok
	from trans_uji_cocok_serasi_uptd a
	inner join det_tr_uji_cocok_serasi_uptd b on b.tr_uji_cocok_serasi_tucru_id = a.tucru_id
	inner join trans_crossmatch_uptd c on c.tcu_id = a.trans_crossmatch_uptd_tcu_id
	inner join mst_pegawai d on d.mpg_kode = c.mst_pegawai_mpg_kode_proses
	inner join mst_pasien e on e.mpas_norm = c.tcu_nomr
	inner join trans_penerimaan_labu_darah g on g.tpld_kode_labu = b.dtucru_kode_labu
	inner join ref_jenis_darah h on h.rjdrh_kode = substr(b.dtucru_kode_labu, - 2, 1)
	inner join trans_labu_darah i on i.tlabudrh_id = c.trans_labu_drh_tlabudrh_id
	inner join ref_uji_golongan_darah_uptd j on j.rugdu_kode = b.ref_uji_gol_dar_rugdu_kode
	left join ref_goldar f on f.rgd_kode = coalesce(i.ref_goldar_rgd_kode_konf, i.ref_goldar_rgd_kode)
	where b.ref_uji_gol_dar_rugdu_kode = 11
			$where
			order by b.dtucru_kode_labu desc");
        if ($query->num_rows() > 0) {
            return $query;
        } else {
            return FALSE;
        }
    }

    public function dbUpdateLokasi($params) {
    	$userId = $this->session->userdata('userid');

		//$this->db->set("tpld_status_labu", '4'); // "1"= Baru, "2"=dimusnahkan,"3"=diberikan ke pasien,"4"=sudah diolah
		$this->db->set("tpld_status_lokasi_labu", $params['tempat']); // "1"=di ruang karantina,"2"=pengolahan "3"= di ruang penyimpanan, "4"=Cross match,"5"=distribusi
		$this->db->set("tpld_status_labu", '7');
		/*		$this->db->set("ref_alasan_rals_kode", $params['alasan']);*/
		$this->db->set("tpld_userupdate", $userId);
		$this->db->set("tpld_lastupdate", "NOW()", FALSE);
		$this->db->set("tpld_tgl_mutasi_terakhir", "NOW()", FALSE);

		$this->db->where("tpld_kode_labu", $params['id']);
		$update = $this->db->update("trans_penerimaan_labu_darah");

		return $update;
	}
}

?>