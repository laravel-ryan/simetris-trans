<?php

/**
 * @author M Umar Al Hafidz
 * @since 31/03/2021
 */

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Laporan_komponen_darah_model extends MY_Model {

	public function __construct() {
		parent::__construct();
	}

	public function getLaporanKomponenDarah($params) {	
		$where ='';
		if (isset($params['tgl_awal_distribusi']) && isset($params['tgl_akhir_distribusi'])) {
			$where .= " and (tdld.tdld_tgl_distribusi between to_date('" . $params['tgl_awal_distribusi'] . "', 'DD-MM-YYYY HH24:MI') AND TO_DATE('" . $params['tgl_akhir_distribusi'] . "', 'DD-MM-YYYY HH24:MI')) ";
		}		
		if (isset($params['tgl_awal_permintaan']) && isset($params['tgl_akhir_permintaan'])) {
			$where .= " and (tld.tlabudrh_tgl_req between to_date('" . $params['tgl_awal_permintaan'] . "', 'DD-MM-YYYY HH24:MI') AND TO_DATE('" . $params['tgl_akhir_permintaan'] . "', 'DD-MM-YYYY HH24:MI')) ";
		}
		if (!empty($params['golonganDarah'])) {
			$golonganDarah = $params['golonganDarah'];
			$where .= " and tpld.ref_goldar_rgd_kode = '$golonganDarah'";
		}
		$query = $this->db->query("
			select 
				row_number() over(order by tbl.ruang) as rownumber 
				,tbl.ruang
				, sum(tbl.jmlh_distribusi) as total
				,sum( case when  tbl.jenis_darah_kode = '0'  then tbl.jmlh_distribusi else 0 end) as whole_blood
				,sum( case when  tbl.jenis_darah_kode = '1'  then tbl.jmlh_distribusi else 0 end) as packed_red_cells
				,sum( case when  tbl.jenis_darah_kode = '2'  then tbl.jmlh_distribusi else 0 end) as thrombocyte_concentrate
				,sum( case when  tbl.jenis_darah_kode = '3'  then tbl.jmlh_distribusi else 0 end) as fresh_frozen_plasma
				,sum( case when  tbl.jenis_darah_kode = '5'  then tbl.jmlh_distribusi else 0 end) as washed_red_cell
				,sum( case when  tbl.jenis_darah_kode = '8'  then tbl.jmlh_distribusi else 0 end) as plasma_konvalesen
				,sum( case when  tbl.jenis_darah_kode = '9'  then tbl.jmlh_distribusi else 0 end) as prc_leucodepleted
				,sum(case when  tbl.is_metode_apheresis = '1'  then tbl.jmlh_distribusi else 0 end) as apheresis
			from (

				select
					-- decode(tkp.ref_jenis_pelayanan_rjply_kode,'" . JNS_PLY_INAP . "',mr.msr_nama,mui.mins_nama) as ruang
					case when tkp.ref_jenis_pelayanan_rjply_kode = '" . JNS_PLY_INAP . "' then mr.msr_nama else mui.mins_nama end as ruang
					,count(*) as jmlh_distribusi
					,tpld.ref_jenis_darah_rjdrh_kode as jenis_darah_kode
					,rjd.rjdrh_is_metode_apheresis as is_metode_apheresis
					from det_trans_labu_darah dtdld
					left join trans_distribusi_labu_darah tdld on tdld.tdld_id = dtdld.tr_dist_labu_drh_tdld_id
					left join trans_labu_darah tld on dtdld.trans_labu_darah_tlabudrh_id = tld.tlabudrh_id
					left join trans_kunj_pasien tkp on tkp.tkpas_id = tld.trans_kunj_pasien_tkpas_id		
					left join mst_unit_instalasi mui on mui.mins_kode = tkp.mst_unit_instalasi_mins_kode
					left join trans_ruang_rawat trr on trr.trrwt_id = tld.trans_ruang_rawat_trrwt_id
					left join mst_ruang mr on mr.msr_kode = trr.mst_ruang_msr_kode
					left join trans_penerimaan_labu_darah tpld on tpld.tpld_kode_labu  = dtdld.dtlabudrh_kode_labu
					left join ref_jenis_darah rjd on rjd.rjdrh_kode = tpld.ref_jenis_darah_rjdrh_kode
					where 
						coalesce(tdld.tdld_is_batal,'0') = '0'
						and tld.tlabudrh_is_komponen = '1' and coalesce(tld.tlabudrh_isbatal, '0') = '0'
						".$where."
					group by (case when tkp.ref_jenis_pelayanan_rjply_kode = '" . JNS_PLY_INAP . "' then mr.msr_nama else mui.mins_nama end),  tpld.ref_jenis_darah_rjdrh_kode, rjd.rjdrh_is_metode_apheresis
					order by (case when tkp.ref_jenis_pelayanan_rjply_kode = '" . JNS_PLY_INAP . "' then mr.msr_nama else mui.mins_nama end)
			) tbl
			group by tbl.ruang
			order by tbl.ruang
		");

		if( $query->num_rows() > 0 ){
			return $query->result();
		}else{
			return FALSE;
		}
	}

	public function getGolonganDarahById($kodeGolonganDarah) {
		$this->db->where('rgd_kode', $kodeGolonganDarah);
		$query = $this->db->get('REF_GOLDAR');

		$namaGolonganDarah = '';
		if($query->num_rows() > 0) {
			$row = $query->row();
			$namaGolonganDarah = $row->RGD_NAMA;
		}

		return $namaGolonganDarah;
	}

}

/*
 * End of file trans_distribusi_model.php
 * Location: /application/modules/uptd/models/
 */