<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Trans_penelusuran_donor_model extends MY_Model {

	public function __construct() {
		parent::__construct();
		$this->db = $this->load->database('postgre', true);
	}

	public function dbGetDataHistoryDonorById($noKartu) {
		$sql = '
			select 
			    mpd.mpd_no_kartu as "noKartu",
			    mpd.mpd_nama_pendonor as "namaPendonor",
			    to_char(tmcp.tmcp_tgl_registrasi, \'dd-mm-yyyy hh24:mi:ss\') as "tglRegKunjungan",
			    to_char(tmcp.tmcp_tgl_registrasi, \'yyyy-mm-dd hh24:mi:ss\') as "sortTglRegKunjungan",
			    tmcp.tmcp_bb as "bb",
			    tmcp.tmcp_rhesus as "rhesus",
			    tpld.tpld_kode_labu as "barcodeKantongDarah",
			    rg.rgd_nama as "golonganDarahNama",
			    tpld.tpld_kode_fisik as "noKantongDarah",
			    to_char(tpld.tpld_tgl_penerimaan, \'dd-mm-yyyy hh24:mi:ss\') as "tglTerimaDarah",
			    to_char(tpld.tpld_tgl_penerimaan, \'yyyy-mm-dd hh24:mi:ss\') as "sortTglTerimaDarah",

			    string_agg(rstd.rstd_kode, \' | \' order by rstd.rstd_kode) as "reaktifKode",
			    string_agg(rstd.rstd_nama, \' | \' order by rstd.rstd_kode) as "reaktifNama",

			    string_agg(
			        case 
			            when tsld.tsld_hasil = \'1\' then \'Reaktif\'
			            else \'Tidak Reaktif\'
			        end,
			        \' | \' order by rstd.rstd_kode
			    ) as "hasilSkrining",

			    string_agg(tsld.tsld_hasil, \' | \' order by rstd.rstd_kode) as "hasilSkriningStatus",

			    rag.rag_kode as "agamaKode",
			    rag.rag_nama as "agamaTeks",

			    upper(tmcp.tmcp_nama_pasien) as "namaPasien",

			    case 
			        when tmcp.tmcp_jenis_donor = \'1\' then \'Sukarela\'
			        when tmcp.tmcp_jenis_donor = \'2\' then \'Pengganti\'
			        else \'Sukarela\'
			    end as "jenisDonorTeks"

			from mst_pendonor_darah mpd
			left join trans_med_check_pendonor tmcp 
			    on mpd.mpd_no_kartu = tmcp.mst_pend_drh_mpd_no_kartu
			left join trans_penerimaan_labu_darah tpld 
			    on tpld.trans_med_checkup_tmcp_id = tmcp.tmcp_id
			left join ref_goldar rg 
			    on rg.rgd_kode = mpd.ref_goldar_rgd_kode

			left join (
			    select 
			        row_number() over (
			            partition by sub_tsld.tsld_kode_labu, sub_tsld.ref_skrin_tes_drh_rstd_kode 
			            order by sub_tsld.tsld_id desc
			        ) as rn,
			        sub_tsld.*
			    from trans_skrining_labu_darah sub_tsld
			) tsld on tsld.tsld_kode_labu = tpld.tpld_kode_labu 
			       and tsld.rn = 1

			left join ref_skrining_tes_darah rstd 
			    on rstd.rstd_kode = tsld.ref_skrin_tes_drh_rstd_kode

			left join ref_agama rag 
			    on rag.rag_kode = mpd.ref_agama_rag_kode

			where tpld.tpld_kode_labu_asal is null
			  and mpd.mpd_no_kartu = \'$noKartu\'

			group by
			    mpd.mpd_no_kartu,
			    mpd.mpd_nama_pendonor,
			    tmcp.tmcp_tgl_registrasi,
			    tmcp.tmcp_bb,
			    tmcp.tmcp_rhesus,
			    tpld.tpld_kode_labu,
			    rg.rgd_nama,
			    tpld.tpld_kode_fisik,
			    tpld.tpld_tgl_penerimaan,
			    rag.rag_kode,
			    rag.rag_nama,
			    tmcp.tmcp_nama_pasien,
			    tmcp.tmcp_jenis_donor

			order by tmcp.tmcp_tgl_registrasi desc, tpld.tpld_kode_labu
			';

		$query = $this->db->query($sql);

		return $query;
	}

}

/*
 * End of file trans_penelusuran_donor_model.php
 * Location: /application/modules/uptd/models/
 */