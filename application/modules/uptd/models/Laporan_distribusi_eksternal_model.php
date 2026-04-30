<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

class Laporan_distribusi_eksternal_model extends MY_Model {
	public function __construct() {
		parent::__construct();
	}
	public function get_petugas() {
		$string_msu_kode = MSU_KODE_UPTD;
		$query = $this->db->query("
			select
				mpg.mpg_kode \"kode\",
				case when (mpg.mpg_gelar_depan is not null and not mpg.mpg_gelar_depan = ' ' and not mpg.mpg_gelar_depan = '-') then mpg.mpg_gelar_depan || ' ' else '' end ||
					initcap(mpg.mpg_nama) ||
					case when (mpg.mpg_gelar_belakang is not null and not mpg.mpg_gelar_belakang = ' ' and not mpg.mpg_gelar_belakang = '-') then ', ' || mpg.mpg_gelar_belakang else '' end as \"nama\"
			from (
				select 
					row_number() over (partition by tup.mst_pegawai_mpg_kode order by tup.tup_tgl_skmulai desc) rn,
					tup.*						   
				from trans_unit_pegawai tup
				where tup.mst_unit_msu_kode in $string_msu_kode
					and current_date <= coalesce(tup.tup_tgl_skakhir::date, (date_trunc('month', current_date + interval '3 months') + interval '1 month - 1 day')::date)
					and current_date >= coalesce(tup.tup_tgl_skmulai::date, current_date)
			) tup
			join mst_pegawai mpg on mpg.mpg_kode = tup.mst_pegawai_mpg_kode
			order by mpg_nama asc
		");
		$result = $query->result_array();
		return $result;
	}
	public function get_master_penyimpanan($kode_alat = NULL) {
		$clause = "";
		if (!empty($kode_alat)) {
			$clause = " and mtcbrs.mtcbrs_kode = '$kode_alat' ";
		}
		$query = $this->db->query("
			select
				mtcbrs.mtcbrs_kode \"alat_kode\",
				mtcbrs.mtcbrs_nama \"alat\",
				mtcbrs.mtcbrs_label \"label\",
				mtcbrs.mtcbrs_jml_rak \"jumlah_rak\",
				mtcbrs.mtcbrs_nama_ruang \"ruangan\",
				mtcbrs.mtcbrs_no_inventaris \"no_inventaris\",
				mtcbrs.mtcbrs_isaktif \"status_kode\",
				case when mtcbrs.mtcbrs_isaktif = '1' then 'Aktif' else 'Nonaktif' end \"status\"
			from mst_tempat_cooler_barang_rs mtcbrs
			where mtcbrs.mtcbrs_peruntukan = '2'
				$clause
			order by nullif(mtcbrs.mtcbrs_kode, '')::integer
		");
		if (!empty($kode_alat)) {
			$result = $query->row_array();
			return $result;
		} else {
			$result = $query->result_array();
			return $result;
		}
	}
	public function get_jenis_komponen() {
		$query = $this->db->query("
			select
				rjdrh.rjdrh_kode \"kode\",
				rjdrh.rjdrh_nama \"nama\"
			from ref_jenis_darah rjdrh
			where rjdrh.rjdrh_isaktif = '1'
		");
		$result = $query->result_array();
		return $result;
	}
	public function get_kategori_volume() {
		$result = array();
		$result[] = array('kode' => 'vol_1', 'nama' => '&#8804; 69 ml');
		$result[] = array('kode' => 'vol_2', 'nama' => '70 ml - 99 ml');
		$result[] = array('kode' => 'vol_3', 'nama' => '100 ml - 129 ml');
		$result[] = array('kode' => 'vol_4', 'nama' => '&#8805; 130 ml');
		return $result;
	}
	public function get_golongan_darah() {
		$result = array();
		$result[] = array('kode' => 'gol_a_plus', 'nama' => 'A +');
		$result[] = array('kode' => 'gol_b_plus', 'nama' => 'B +');
		$result[] = array('kode' => 'gol_ab_plus', 'nama' => 'AB +');
		$result[] = array('kode' => 'gol_o_plus', 'nama' => 'O +');
		$result[] = array('kode' => 'gol_a_min', 'nama' => 'A -');
		$result[] = array('kode' => 'gol_b_min', 'nama' => 'B -');
		$result[] = array('kode' => 'gol_ab_min', 'nama' => 'AB -');
		$result[] = array('kode' => 'gol_o_min', 'nama' => 'O -');
		return $result;
	}
	public function get_rekapitulasi($param) {
		$clause_tdlde = "";
		$clause_tpld = "";
		$clause_dtdlde = "";
		$join_tklde = " left join trans_kirim_labu_darah_ekst tklde on tklde.tklde_id = dtdlde.tr_krm_labu_drh_ekst_tklde_id ";
		$clause_tklde = "";
		$clause_tabel_pencatatan = "";
		$join_rjdrh_expired = "";
		if (!empty($param['waktu_pencatatan_awal']) AND !empty($param['waktu_pencatatan_akhir'])) {
			$waktu_pencatatan_awal = $param['waktu_pencatatan_awal'];
			$waktu_pencatatan_akhir = $param['waktu_pencatatan_akhir'];
			$clause_tdlde .= " and tdlde.tdlde_tanggal between to_timestamp('$waktu_pencatatan_awal', 'dd-mm-yyyy hh24:mi:ss') and to_timestamp('$waktu_pencatatan_akhir.999999', 'dd-mm-yyyy hh24:mi:ss') ";
		}
		if (!empty($param['petugas'])) {
			$petugas = $param['petugas'];
			$clause_tdlde .= " and tdlde.mst_pegawai_mpg_kode = '$petugas' ";
		}
		if (!empty($param['status_distribusi'])) {
			if ($param['status_distribusi'] == '1') {
				$clause_dtdlde .= " and dtdlde.tr_krm_labu_drh_ekst_tklde_id is not null ";
			} else if ($param['status_distribusi'] == '2') {
				$clause_dtdlde .= " and dtdlde.tr_krm_labu_drh_ekst_tklde_id is null ";
			}
		}
		if (!empty($param['status_pengiriman'])) {
			if ($param['status_pengiriman'] == '1') {
				$join_tklde = " join trans_kirim_labu_darah_ekst tklde on tklde.tklde_id = dtdlde.tr_krm_labu_drh_ekst_tklde_id ";
				$clause_tklde .= " and tklde.tklde_nomor_bol is not null ";
			} else if ($param['status_pengiriman'] == '2') {
				$clause_tdlde .= " and (tklde.tklde_nomor_bol is null or tklde.tklde_nomor_bol = '') ";
			}
		}
		if (!empty($param['tempat_penyimpanan'])) {
			$tempat_penyimpanan = $param['tempat_penyimpanan'];
			$clause_tdlde .= " and tdlde.mst_tmp_cool_brg_rs_mtcbrs_kd = '$tempat_penyimpanan' ";
		}
		if (!empty($param['no_rak'])) {
			$no_rak = $param['no_rak'];
			$clause_tdlde .= " and tdlde.tdlde_norak = '$no_rak' ";
		}
		if (!empty($param['no_baris'])) {
			$no_baris = $param['no_baris'];
			$clause_tdlde .= " and tdlde.tdlde_no_baris = to_number('$no_baris') ";
		}
		if (!empty($param['waktu_aftap_awal']) AND !empty($param['waktu_aftap_akhir'])) {
			$waktu_aftap_awal = $param['waktu_aftap_awal'];
			$waktu_aftap_akhir = $param['waktu_aftap_akhir'];
			$clause_tpld .= "
				and (
						(tpld.tpld_status_penerimaan = '1' and tpld.tpld_tgl_penerimaan between to_timestamp('$waktu_aftap_awal', 'dd-mm-yyyy hh24:mi:ss') and to_timestamp('$waktu_aftap_akhir.999999', 'dd-mm-yyyy hh24:mi:ss')) or
						(tpld.tpld_status_penerimaan = '2' and tpld.tpld_tgl_aftaf_drh_luar_rs between to_timestamp('$waktu_aftap_awal', 'dd-mm-yyyy hh24:mi:ss') and to_timestamp('$waktu_aftap_akhir.999999', 'dd-mm-yyyy hh24:mi:ss'))
					)
			";
		}
		if ($param['jenis_komponen'] != '') {
			$jenis_komponen = $param['jenis_komponen'];
			$clause_tpld .= " and tpld.ref_jenis_darah_rjdrh_kode = '$jenis_komponen' ";
		}
		if (!empty($param['kategori_volume'])) {
			$low = NULL;
			$high = NULL;
			$kategori_volume = $param['kategori_volume'];
			if ($kategori_volume == 'vol_1') {
				$high = 69;
			}
			if ($kategori_volume == 'vol_2') {
				$low = 70;
				$high = 99;
			}
			if ($kategori_volume == 'vol_3') {
				$low = 100;
				$high = 129;
			}
			if ($kategori_volume == 'vol_4') {
				$low = 130;
			}
			if (!empty($low)) {
				$clause_tabel_pencatatan .= " and tabel_pencatatan.volume >= $low ";
			}
			if (!empty($high)) {
				$clause_tabel_pencatatan .= " and tabel_pencatatan.volume <= $high ";
			}
		}
		if (!empty($param['no_barcode'])) {
			$no_barcode = $param['no_barcode'];
			$clause_tpld .= " and tpld.tpld_kode_labu = '$no_barcode' ";
		}
		if (!empty($param['no_kantong'])) {
			$no_kantong = $param['no_kantong'];
			$clause_tpld .= " and tpld.tpld_kode_fisik = '$no_kantong' ";
		}
		if (!empty($param['golongan_darah'])) {
			$golongan_darah = $param['golongan_darah'];
			$goldar = '';
			$rhesus = '';
			if ($golongan_darah == 'gol_a_plus') {
				$goldar = '1';
				$rhesus = '1';
			}
			if ($golongan_darah == 'gol_b_plus') {
				$goldar = '2';
				$rhesus = '1';
			}
			if ($golongan_darah == 'gol_ab_plus') {
				$goldar = '3';
				$rhesus = '1';
			}
			if ($golongan_darah == 'gol_o_plus') {
				$goldar = '4';
				$rhesus = '1';
			}
			if ($golongan_darah == 'gol_a_min') {
				$goldar = '1';
				$rhesus = '2';
			}
			if ($golongan_darah == 'gol_b_min') {
				$goldar = '2';
				$rhesus = '2';
			}
			if ($golongan_darah == 'gol_ab_min') {
				$goldar = '3';
				$rhesus = '2';
			}
			if ($golongan_darah == 'gol_o_min') {
				$goldar = '4';
				$rhesus = '2';
			}
			$clause_tabel_pencatatan .= " and tabel_pencatatan.rgd_kode = '$goldar' ";
			$clause_tabel_pencatatan .= " and tabel_pencatatan.rhesus = '$rhesus' ";
		}
		if (!empty($param['no_bol'])) {
			$no_bol = $param['no_bol'];
			$join_tklde = " join trans_kirim_labu_darah_ekst tklde on tklde.tklde_id = dtdlde.tr_krm_labu_drh_ekst_tklde_id ";
			$clause_tklde .= " and tklde.tklde_is_kirim = '1' ";
			$clause_tklde .= " and tklde.tklde_nomor_bol = '$no_bol' ";
		}
		if (!empty($param['box_barcode'])) {
			$box_barcode = $param['box_barcode'];
			$join_tklde = " join trans_kirim_labu_darah_ekst tklde on tklde.tklde_id = dtdlde.tr_krm_labu_drh_ekst_tklde_id ";
			$clause_tklde .= " and tklde.tklde_nomor_barcode = '$box_barcode' ";
		}
		if (!empty($param['status_expired'])) {
			$join_rjdrh_expired = " join ref_jenis_darah rjdrh on rjdrh.rjdrh_kode = tpld.ref_jenis_darah_rjdrh_kode ";
			if ($param['status_expired'] == '1') {
				$clause_tdlde .= "
					and case when rjdrh.rjdrh_jenis_waktu = '1' then
						(
							case when rjdrh.rjdrh_kriteria_tgl_ed = '1' then
								case when tpld.tpld_status_penerimaan = '1' then tpld.tpld_tgl_penerimaan
									when tpld.tpld_status_penerimaan = '2' then tpld.tpld_tgl_aftaf_drh_luar_rs
									end
								when rjdrh.rjdrh_kriteria_tgl_ed = '2' then tpld.tpld_tgl_olah end
						) + make_interval(hours => rjdrh.rjdrh_masa_ed::integer)
						when rjdrh.rjdrh_jenis_waktu = '2' then
						(
							case when rjdrh.rjdrh_kriteria_tgl_ed = '1' then
								case when tpld.tpld_status_penerimaan = '1' then tpld.tpld_tgl_penerimaan
									when tpld.tpld_status_penerimaan = '2' then tpld.tpld_tgl_aftaf_drh_luar_rs
									end
								when rjdrh.rjdrh_kriteria_tgl_ed = '2' then tpld.tpld_tgl_olah end
						) + make_interval(days => rjdrh.rjdrh_masa_ed::integer)
						when rjdrh.rjdrh_jenis_waktu = '3' then
						(
							case when rjdrh.rjdrh_kriteria_tgl_ed = '1' then
								case when tpld.tpld_status_penerimaan = '1' then tpld.tpld_tgl_penerimaan
									when tpld.tpld_status_penerimaan = '2' then tpld.tpld_tgl_aftaf_drh_luar_rs
									end
								when rjdrh.rjdrh_kriteria_tgl_ed = '2' then tpld.tpld_tgl_olah end
						) make_interval(months => rjdrh.rjdrh_masa_ed::integer)
						end <= current_timestamp
				";
			} else if ($param['status_expired'] == '2') {
				$clause_tdlde .= "
					and case when rjdrh.rjdrh_jenis_waktu = '1' then
						(
							case when rjdrh.rjdrh_kriteria_tgl_ed = '1' then
								case when tpld.tpld_status_penerimaan = '1' then tpld.tpld_tgl_penerimaan
									when tpld.tpld_status_penerimaan = '2' then tpld.tpld_tgl_aftaf_drh_luar_rs
									end
								when rjdrh.rjdrh_kriteria_tgl_ed = '2' then tpld.tpld_tgl_olah end
						) + make_interval(hours => rjdrh.rjdrh_masa_ed::integer)
						when rjdrh.rjdrh_jenis_waktu = '2' then
						(
							case when rjdrh.rjdrh_kriteria_tgl_ed = '1' then
								case when tpld.tpld_status_penerimaan = '1' then tpld.tpld_tgl_penerimaan
									when tpld.tpld_status_penerimaan = '2' then tpld.tpld_tgl_aftaf_drh_luar_rs
									end
								when rjdrh.rjdrh_kriteria_tgl_ed = '2' then tpld.tpld_tgl_olah end
						) + make_interval(days => rjdrh.rjdrh_masa_ed::integer)
						when rjdrh.rjdrh_jenis_waktu = '3' then
						(
							case when rjdrh.rjdrh_kriteria_tgl_ed = '1' then
								case when tpld.tpld_status_penerimaan = '1' then tpld.tpld_tgl_penerimaan
									when tpld.tpld_status_penerimaan = '2' then tpld.tpld_tgl_aftaf_drh_luar_rs
									end
								when rjdrh.rjdrh_kriteria_tgl_ed = '2' then tpld.tpld_tgl_olah end
						) + make_interval(months => rjdrh.rjdrh_masa_ed::integer)
						end > current_timestamp
				";
			} 
		}
		$query = $this->db->query("
			SELECT
				tabel_uji.no_transaksi \"noreg_pencatatan\",
				tabel_uji.dtdlde_id \"dtdlde_id\",
				tpld.tpld_id \"tpld_id\",
				tpld.tpld_kode_labu \"no_barcode\",
				tpld.tpld_kode_fisik \"no_kantong\",
				case when tpld.ref_goldar_rgd_kode is not null then
				(
					rgd.rgd_nama || case when tpld.tpld_rhesus = '1' then '+' when tpld.tpld_rhesus = '2' then '-' end
				) else (
					rgd2.rgd_nama || case when tmcp.tmcp_rhesus = '1' then '+' when tmcp.tmcp_rhesus = '2' then '-' end
				) end \"goldar\",
				case when tpld.tpld_status_penerimaan = '1' then to_char(tpld.tpld_tgl_penerimaan, 'dd-mm-yyyy hh24:mi:ss')
					when tpld.tpld_status_penerimaan = '2' then to_char(tpld.tpld_tgl_aftaf_drh_luar_rs, 'dd-mm-yyyy hh24:mi:ss')
					end \"tgl_aftap\",
				case when tpld.tpld_status_penerimaan = '1' then to_char(tpld.tpld_tgl_penerimaan, 'yyyy-mm-dd hh24:mi:ss')
					when tpld.tpld_status_penerimaan = '2' then to_char(tpld.tpld_tgl_aftaf_drh_luar_rs, 'yyyy-mm-dd hh24:mi:ss')
					end \"tgl_aftap_sort\",
				case when rjdrh.rjdrh_jenis_waktu = '1' then
					to_char((
						case when rjdrh.rjdrh_kriteria_tgl_ed = '1' then
							case when tpld.tpld_status_penerimaan = '1' then tpld.tpld_tgl_penerimaan
								when tpld.tpld_status_penerimaan = '2' then tpld.tpld_tgl_aftaf_drh_luar_rs
								end
							when rjdrh.rjdrh_kriteria_tgl_ed = '2' then tpld.tpld_tgl_olah end
					) + make_interval(hours => rjdrh.rjdrh_masa_ed::integer), 'dd-mm-yyyy hh24:mi:ss')
					when rjdrh.rjdrh_jenis_waktu = '2' then
					to_char((
						case when rjdrh.rjdrh_kriteria_tgl_ed = '1' then
							case when tpld.tpld_status_penerimaan = '1' then tpld.tpld_tgl_penerimaan
								when tpld.tpld_status_penerimaan = '2' then tpld.tpld_tgl_aftaf_drh_luar_rs
								end
							when rjdrh.rjdrh_kriteria_tgl_ed = '2' then tpld.tpld_tgl_olah end
					) + make_interval(days => rjdrh.rjdrh_masa_ed::integer), 'dd-mm-yyyy hh24:mi:ss')
					when rjdrh.rjdrh_jenis_waktu = '3' then
					to_char((
						case when rjdrh.rjdrh_kriteria_tgl_ed = '1' then
							case when tpld.tpld_status_penerimaan = '1' then tpld.tpld_tgl_penerimaan
								when tpld.tpld_status_penerimaan = '2' then tpld.tpld_tgl_aftaf_drh_luar_rs
								end
							when rjdrh.rjdrh_kriteria_tgl_ed = '2' then tpld.tpld_tgl_olah end
					) + make_interval(months => rjdrh.rjdrh_masa_ed::integer), 'dd-mm-yyyy hh24:mi:ss')
					end \"tgl_expired\",
				case when rjdrh.rjdrh_jenis_waktu = '1' then
					to_char((
						case when rjdrh.rjdrh_kriteria_tgl_ed = '1' then
							case when tpld.tpld_status_penerimaan = '1' then tpld.tpld_tgl_penerimaan
								when tpld.tpld_status_penerimaan = '2' then tpld.tpld_tgl_aftaf_drh_luar_rs
								end
							when rjdrh.rjdrh_kriteria_tgl_ed = '2' then tpld.tpld_tgl_olah end
					) + make_interval(hours => rjdrh.rjdrh_masa_ed::integer), 'yyyy-mm-dd hh24:mi:ss')
					when rjdrh.rjdrh_jenis_waktu = '2' then
					to_char((
						case when rjdrh.rjdrh_kriteria_tgl_ed = '1' then
							case when tpld.tpld_status_penerimaan = '1' then tpld.tpld_tgl_penerimaan
								when tpld.tpld_status_penerimaan = '2' then tpld.tpld_tgl_aftaf_drh_luar_rs
								end
							when rjdrh.rjdrh_kriteria_tgl_ed = '2' then tpld.tpld_tgl_olah end
					) + make_interval(days => rjdrh.rjdrh_masa_ed::integer), 'yyyy-mm-dd hh24:mi:ss')
					when rjdrh.rjdrh_jenis_waktu = '3' then
					to_char((
						case when rjdrh.rjdrh_kriteria_tgl_ed = '1' then
							case when tpld.tpld_status_penerimaan = '1' then tpld.tpld_tgl_penerimaan
								when tpld.tpld_status_penerimaan = '2' then tpld.tpld_tgl_aftaf_drh_luar_rs
								end
							when rjdrh.rjdrh_kriteria_tgl_ed = '2' then tpld.tpld_tgl_olah end
					) + make_interval(months => rjdrh.rjdrh_masa_ed::integer), 'yyyy-mm-dd hh24:mi:ss')
					end \"tgl_expired_sort\",
				tpld.ref_jenis_darah_rjdrh_kode \"jenis_kode\",
				rjdrh.rjdrh_nama \"jenis_lengkap\",
				rjdrh.rjdrh_singkatan \"jenis\",
				tabel_uji.volume \"volume\",
				tabel_uji.sifilis_skrining \"sifilis_sco\",
				tabel_uji.sifilis_hasil \"sifilis_hasil\",
				tabel_uji.hbsag_skrining \"hbsag_sco\",
				tabel_uji.hbsag_hasil \"hbsag_hasil\",
				tabel_uji.hcv_skrining \"hcv_sco\",
				tabel_uji.hcv_hasil \"hcv_hasil\",
				tabel_uji.hiv_skrining \"hiv_sco\",
				tabel_uji.hiv_hasil \"hiv_hasil\",
				tabel_uji.utrio_skrining \"nat_sco\",
				tabel_uji.utrio_hasil \"nat_hasil\",
				case when tabel_uji.tklde_id is not null then 'Sudah'
					else 'Belum'
					end \"status_distribusi\",
				tabel_uji.box_barcode \"box_barcode\",
				case when tabel_uji.no_bol is not null then 'Sudah'
					else 'Belum'
					end \"status_pengiriman\",
				tabel_uji.no_bol \"no_bol\"
			from (
				select
					tabel_skrining.rn_vol,
					tabel_skrining.no_transaksi,
					tabel_skrining.dtdlde_id,
					tabel_skrining.tpld_id,
					tabel_skrining.tklde_id,
					tabel_skrining.box_barcode,
					tabel_skrining.no_bol,
					tabel_skrining.kode_labu_parent,
					tabel_skrining.volume,
					tabel_skrining.rgd_kode,
					tabel_skrining.rhesus,
					tabel_skrining.rn,
					max(tabel_skrining.tsld_nilai) filter (where tabel_skrining.rstd_nama = 'HBsAg') as hbsag_skrining,
					max(tabel_skrining.hasil) filter (where tabel_skrining.rstd_nama = 'HBsAg') as hbsag_hasil,
					max(tabel_skrining.tsld_nilai) filter (where tabel_skrining.rstd_nama = 'HCV') as hcv_skrining,
					max(tabel_skrining.hasil) filter (where tabel_skrining.rstd_nama = 'HCV') as hcv_hasil,
					max(tabel_skrining.tsld_nilai) filter (where tabel_skrining.rstd_nama = 'HIV') as hiv_skrining,
					max(tabel_skrining.hasil) filter (where tabel_skrining.rstd_nama = 'HIV') as hiv_hasil,
					max(tabel_skrining.tsld_nilai) filter (where tabel_skrining.rstd_nama = 'SIFILIS') as sifilis_skrining,
					max(tabel_skrining.hasil) filter (where tabel_skrining.rstd_nama = 'SIFILIS') as sifilis_hasil,
					max(tabel_skrining.tsld_nilai) filter (where tabel_skrining.rstd_nama = 'Ultrio Elite') as utrio_skrining,
					max(tabel_skrining.hasil) filter (where tabel_skrining.rstd_nama = 'Ultrio Elite') as utrio_hasil
				from (
					select
						tabel_pencatatan.rn_vol,
						tabel_pencatatan.no_transaksi,
						tabel_pencatatan.dtdlde_id,
						tabel_pencatatan.tpld_id,
						tabel_pencatatan.tklde_id,
						tabel_pencatatan.box_barcode,
						tabel_pencatatan.no_bol,
						tabel_pencatatan.kode_labu_parent,
						tabel_pencatatan.volume,
						tabel_pencatatan.rgd_kode,
						tabel_pencatatan.rhesus,
						row_number() over (partition by tabel_pencatatan.dtdlde_id, tabel_pencatatan.tpld_id, tsld.tsld_kode_labu, tsld.ref_skrin_tes_drh_rstd_kode order by tsld.tsld_tanggal desc) rn,
						rstd.rstd_nama,
						tsld.tsld_nilai,
						case when tsld.tsld_hasil = '0' then 'Non Reaktif'
							when tsld.tsld_hasil = '1' then 'Reaktif'
							end hasil
					from
					(
						select
							row_number() over (partition by tdlde.tdlde_no_transaksi, dtdlde.dtdlde_id, dtdlde.tr_pnrm_labu_darah_tpld_id, dtdlde.tr_krm_labu_drh_ekst_tklde_id order by dtkldu.dtkldu_lastupdate desc) rn_vol,
							tdlde.tdlde_no_transaksi no_transaksi,
							dtdlde.dtdlde_id,
							dtdlde.tr_pnrm_labu_darah_tpld_id tpld_id,
							dtdlde.tr_krm_labu_drh_ekst_tklde_id tklde_id,
							tklde.tklde_nomor_barcode box_barcode,
							tklde.tklde_nomor_bol no_bol,
							(
								with recursive tpld_tree as (
									select
										tpld_kode_labu,
										tpld_kode_labu_asal,
										array[tpld_kode_labu::text] as rantai
									from trans_penerimaan_labu_darah
									where tpld_kode_labu = dtdlde.dtdlde_kode_labu
									union all
									select
										tpld_branch.tpld_kode_labu,
										tpld_branch.tpld_kode_labu_asal,
										tpld_rekursif.rantai || tpld_branch.tpld_kode_labu::text
									from trans_penerimaan_labu_darah tpld_branch
									join tpld_tree tpld_rekursif
									on tpld_branch.tpld_kode_labu = tpld_rekursif.tpld_kode_labu_asal
									where not tpld_branch.tpld_kode_labu = any(tpld_rekursif.rantai)
								)
								select max(tpld_kode_labu)
								from tpld_tree tpld_tree
								where tpld_tree.tpld_kode_labu_asal is null
							) kode_labu_parent,
							dtkldu.dtkldu_volume_verif volume,
							case when tpld.ref_goldar_rgd_kode is not null then tpld.ref_goldar_rgd_kode
								else tmcp.ref_goldar_rgd_kode
								end rgd_kode,
							case when tpld.ref_goldar_rgd_kode is not null then tpld.tpld_rhesus
								else tmcp.tmcp_rhesus
								end rhesus
						from trans_dist_labu_darah_ekst tdlde
						join det_trans_dist_labu_darah_ekst dtdlde on dtdlde.tr_dist_labu_drh_ekst_tdlde_id = tdlde.tdlde_id
							and dtdlde.dtdlde_is_batal = '0'
							$clause_dtdlde
						$join_tklde
							and tklde.tklde_is_batal = '0'
							$clause_tklde
						join trans_penerimaan_labu_darah tpld on tpld.tpld_id = dtdlde.tr_pnrm_labu_darah_tpld_id
							$clause_tpld
						$join_rjdrh_expired
						left join det_tr_kirim_labu_darah_uptd dtkldu on dtkldu.dtkldu_kode_labu = tpld.tpld_kode_labu
							and dtkldu.dtkldu_isbatal = '0'
							and dtkldu.dtkldu_jenis_release = '1'
						left join trans_kirim_labu_darah_uptd tkldu on tkldu.tkldu_id = dtkldu.tr_krm_labu_drh_uptd_tkldu_id
							and tkldu.tkldu_isbatal = '0'
						left join trans_med_check_pendonor tmcp on tmcp.tmcp_id = tpld.trans_med_checkup_tmcp_id
							and tmcp.tmcp_isbatal = '0'
						where tdlde.tdlde_is_batal = '0'
							$clause_tdlde
					) tabel_pencatatan
					left join trans_skrining_labu_darah tsld on tsld.tsld_kode_labu = tabel_pencatatan.kode_labu_parent
					left join ref_skrining_tes_darah rstd on rstd.rstd_kode = tsld.ref_skrin_tes_drh_rstd_kode
					where tabel_pencatatan.rn_vol = 1
						$clause_tabel_pencatatan
				) tabel_skrining
				group by tabel_skrining.rn_vol,
					tabel_skrining.no_transaksi,
					tabel_skrining.dtdlde_id,
					tabel_skrining.tpld_id,
					tabel_skrining.tklde_id,
					tabel_skrining.box_barcode,
					tabel_skrining.no_bol,
					tabel_skrining.kode_labu_parent,
					tabel_skrining.volume,
					tabel_skrining.rgd_kode,
					tabel_skrining.rhesus,
					tabel_skrining.rn
			) tabel_uji
			left join trans_penerimaan_labu_darah tpld on tpld.tpld_id = tabel_uji.tpld_id
			left join ref_jenis_darah rjdrh on rjdrh.rjdrh_kode = tpld.ref_jenis_darah_rjdrh_kode
			left join ref_goldar rgd on rgd.rgd_kode = tpld.ref_goldar_rgd_kode
			left join trans_med_check_pendonor tmcp on tmcp.tmcp_id = tpld.trans_med_checkup_tmcp_id
			left join ref_goldar rgd2 on rgd2.rgd_kode = tmcp.ref_goldar_rgd_kode
			where tabel_uji.rn = 1
		");
		$result = $query->result_array();
		return $result;
	}
}