<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

class Trans_pencatatan_penyimpanan_eksternal_model extends MY_Model {
	public function __construct() {
		parent::__construct();
	}
	public function get_petugas() {
		$query = $this->db->query("
			select
				mpg.mpg_kode \"kode\",
				case when (mpg.mpg_gelar_depan is not null and not mpg.mpg_gelar_depan = ' ' and not mpg.mpg_gelar_depan = '-') then mpg.mpg_gelar_depan || ' ' else '' end ||
					initcap(mpg.mpg_nama) ||
					case when (mpg.mpg_gelar_belakang is not null and not mpg.mpg_gelar_belakang = ' ' and not mpg.mpg_gelar_belakang = '-') then ', ' || mpg.mpg_gelar_belakang else '' end as \"nama\"
			from mst_pegawai mpg
			order by mpg.mpg_nama asc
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
	public function get_jenis_darah() {
		$query = $this->db->query("
			select
				rjdrh.rjdrh_kode \"kode\",
				rjdrh.rjdrh_nama \"nama\"
			from ref_jenis_darah rjdrh
			where rjdrh.rjdrh_isaktif = '1'
			order by rjdrh.rjdrh_kode
		");
		$result = $query->result_array();
		return $result;
	}
	public function simpan_pencatatan($param) {
		$result = array(
			'status' => FALSE,
			'id' => ''
		);
		if (empty($param['pencatatan']['petugas'])) {
			return $result;
		}
		if (empty($param['pencatatan']['tempat_penyimpanan'])) {
			return $result;
		}
		$this->db->trans_start();
		$this->db->set('mst_pegawai_mpg_kode', $param['pencatatan']['petugas']);
		$this->db->set('mst_tmp_cool_brg_rs_mtcbrs_kd', $param['pencatatan']['tempat_penyimpanan']);
		$this->db->set('tdlde_norak', $param['pencatatan']['rak']);
		$this->db->set('tdlde_no_baris', (int)$param['pencatatan']['baris']);
		$this->db->set('tdlde_lastupdate', 'current_timestamp', FALSE);
		$this->db->set('tdlde_userupdate', $this->session->userdata('userid'), FALSE);
		if (empty($param['pencatatan']['id'])) {
			$next_tdlde_id = $this->pg_get_uuid();
			$next_noreg_pencatatan = $this->db->query('select f_get_noreg_pencatatan_uptd() as noreg_pencatatan_uptd')->row()->noreg_pencatatan_uptd;
			$this->db->set('tdlde_id', $next_tdlde_id);
			$this->db->set('tdlde_no_transaksi', $next_noreg_pencatatan, FALSE);
			$this->db->set('tdlde_tanggal', 'current_timestamp', FALSE);
			$this->db->set('tdlde_is_batal', '0');
			$this->db->set('tdlde_insertdate', 'current_timestamp', FALSE);
			$this->db->set('tdlde_userinsert', $this->session->userdata('userid'), FALSE);
			$this->db->insert('trans_dist_labu_darah_ekst');
			$result['id'] = $next_tdlde_id;
		} else {
			$this->db->where('tdlde_id', $param['pencatatan']['id']);
			$this->db->update('trans_dist_labu_darah_ekst');
			$result['id'] = $param['pencatatan']['id'];
		}
		if (!empty($result['id'])) {
			if (!empty($param['list_kantong_dihapus'])) {
				foreach ($param['list_kantong_dihapus'] as $kantong_dihapus) {
					if (!empty($kantong_dihapus['id'])) {
						$this->db->set('dtdlde_is_batal', '1');
						$this->db->set('dtdlde_ket_batal', $kantong_dihapus['alasan']);
						$this->db->set('dtdlde_bataldate', 'current_timestamp', FALSE);
						$this->db->set('dtdlde_userbatal', $this->session->userdata('userid'), FALSE);
						$this->db->set('dtdlde_lastupdate', 'current_timestamp', FALSE);
						$this->db->set('dtdlde_userupdate', $this->session->userdata('userid'), FALSE);
						$this->db->where('dtdlde_id', $kantong_dihapus['id']);
						$this->db->where('tr_dist_labu_drh_ekst_tdlde_id', $result['id']);
						$this->db->update('det_trans_dist_labu_darah_ekst');

						$clause_tpld = "(select tr_pnrm_labu_darah_tpld_id from det_trans_dist_labu_darah_ekst where dtdlde_id = '" . $kantong_dihapus['id'] . "')";
						$this->db->set('tpld_lastupdate', 'current_timestamp', FALSE);
						$this->db->set('tpld_userupdate', $this->session->userdata('userid'), FALSE);
						$this->db->where('tpld_id', $clause_tpld, FALSE);
						$this->db->update('trans_penerimaan_labu_darah');
					}
				}
			}
			if (!empty($param['list_kantong_baru'])) {
				foreach ($param['list_kantong_baru'] as $kantong_baru) {
					$data_pengecekan = $this->cek_barcode_all($kantong_baru['barcode']);
					if (empty($data_pengecekan)) {
						break;
					}
					if (empty($data_pengecekan['is_release'])) {
						break;
					}
					if (!empty($data_pengecekan['is_crossmatch_goldar'])) {
						break;
					}
					if (!empty($data_pengecekan['is_crossmatch_serasi'])) {
						break;
					}
					if (!empty($data_pengecekan['is_distribusi'])) {
						break;
					}
					if (!empty($data_pengecekan['is_kirim_eksternal'])) {
						break;
					}
					if (!empty($data_pengecekan['is_distribusi_eksternal'])) {
						break;
					}
					if (!empty($data_pengecekan['is_pencatatan_eksternal'])) {
						break;
					}
					if (!empty($data_pengecekan['is_cut_off_tanggal'])) {
						break;
					}
					if (!empty($data_pengecekan['is_cut_off_jenis_darah'])) {
						break;
					}
					if (!empty($data_pengecekan['is_cut_off_volume'])) {
						break;
					}
					if (!empty($data_pengecekan['is_cut_off_is_nat'])) {
						break;
					}
					if (!empty($data_pengecekan['is_cut_off_is_not_expired'])) {
						break;
					}
					if (!empty($kantong_baru['id'])) {
						$next_dtdlde_id = $this->pg_get_uuid();
						$this->db->set('dtdlde_id', $next_dtdlde_id);
						$this->db->set('dtdlde_is_batal', '0');
						$this->db->set('dtdlde_is_verif', '0');
						$this->db->set('tr_dist_labu_drh_ekst_tdlde_id', $result['id']);
						$this->db->set('tr_pnrm_labu_darah_tpld_id', $kantong_baru['id']);
						$query_kode_labu = '(select tpld_kode_labu from trans_penerimaan_labu_darah where tpld_id = ' . $kantong_baru['id'] . ')';
						$query_kode_fisik = '(select tpld_kode_fisik from trans_penerimaan_labu_darah where tpld_id = ' . $kantong_baru['id'] . ')';
						$this->db->set('dtdlde_kode_labu', $query_kode_labu, FALSE);
						$this->db->set('dtdlde_kode_fisik', $query_kode_fisik, FALSE);
						$this->db->set('dtdlde_lastupdate', 'current_timestamp', FALSE);
						$this->db->set('dtdlde_userupdate', $this->session->userdata('userid'), FALSE);
						$this->db->set('dtdlde_insertdate', 'current_timestamp', FALSE);
						$this->db->set('dtdlde_userinsert', $this->session->userdata('userid'), FALSE);
						$this->db->insert('det_trans_dist_labu_darah_ekst');

						$this->db->set('tpld_lastupdate', 'current_timestamp', FALSE);
						$this->db->set('tpld_userupdate', $this->session->userdata('userid'), FALSE);
						$this->db->where('tpld_id', $kantong_baru['id']);
						$this->db->update('trans_penerimaan_labu_darah');
					}
				}
			}
		}
		$this->db->trans_complete();
		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			$result['status'] = FALSE;
			$result['id'] = '';
		} else {
			$this->db->trans_commit();
			$result['status'] = TRUE;
		}
		return $result;
	}
	public function get_pencatatan($param) {
		$join = "";
		$clause = "";
		if (!empty($param['waktu_pencatatan_awal']) AND !empty($param['waktu_pencatatan_akhir'])) {
			$waktu_pencatatan_awal = $param['waktu_pencatatan_awal'];
			$waktu_pencatatan_akhir = $param['waktu_pencatatan_akhir'];
			$clause .= " and tdlde.tdlde_tanggal between to_timestamp('$waktu_pencatatan_awal', 'dd-mm-yyyy') and to_timestamp('$waktu_pencatatan_akhir 23:59:59.999999', 'dd-mm-yyyy hh24:mi:ss') ";
		}
		if (!empty($param['noreg_pencatatan'])) {
			$noreg_pencatatan = $param['noreg_pencatatan'];
			$clause .= " and tdlde.tdlde_no_transaksi = '$noreg_pencatatan' ";
		}
		if (!empty($param['petugas'])) {
			$petugas = $param['petugas'];
			$clause .= " and tdlde.mst_pegawai_mpg_kode = '$petugas' ";
		}
		if (!empty($param['tempat_penyimpanan'])) {
			$tempat_penyimpanan = $param['tempat_penyimpanan'];
			$clause .= " and tdlde.mst_tmp_cool_brg_rs_mtcbrs_kd = '$tempat_penyimpanan' ";
		}
		if (!empty($param['no_rak'])) {
			$no_rak = $param['no_rak'];
			$clause .= " and tdlde.tdlde_norak = '$no_rak' ";
		}
		if (!empty($param['no_baris'])) {
			$no_baris = $param['no_baris'];
			$clause .= " and tdlde.tdlde_no_baris = '$no_baris'::integer ";
		}
		if (!empty($param['no_barcode']) OR !empty($param['no_kantong'])) {
			$join = "
				join det_trans_dist_labu_darah_ekst dtdlde on dtdlde.tr_dist_labu_drh_ekst_tdlde_id = tdlde.tdlde_id
					and dtdlde.dtdlde_is_batal = '0'
				join trans_penerimaan_labu_darah tpld on tpld.tpld_id = dtdlde.tr_pnrm_labu_darah_tpld_id
			";
			if (!empty($param['no_barcode'])) {
				$no_barcode = $param['no_barcode'];
				$join .= " and tpld.tpld_kode_labu = '$no_barcode' ";
			}
			if (!empty($param['no_kantong'])) {
				$no_kantong = $param['no_kantong'];
				$join .= " and tpld.tpld_kode_fisik = '$no_kantong' ";
			}
		}
		$query = $this->db->query("
			select distinct
				tdlde.tdlde_id \"id_pencatatan\",
				tdlde.tdlde_no_transaksi \"noreg_pencatatan\",
				to_char(tdlde.tdlde_tanggal, 'dd-mm-yyyy hh24:mi:ss') \"tgl_pencatatan\",
				to_char(tdlde.tdlde_tanggal, 'yyyy-mm-dd hh24:mi:ss') \"tgl_pencatatan_sort\",
				tdlde.mst_pegawai_mpg_kode \"petugas_kode\",
				case when (mpg.mpg_gelar_depan is not null and not mpg.mpg_gelar_depan = ' ' and not mpg.mpg_gelar_depan = '-') then mpg.mpg_gelar_depan || ' ' else '' end ||
					initcap(mpg.mpg_nama) ||
					case when (mpg.mpg_gelar_belakang is not null and not mpg.mpg_gelar_belakang = ' ' and not mpg.mpg_gelar_belakang = '-') then ', ' || mpg.mpg_gelar_belakang else '' end as \"petugas\",
				(
					select count(sub_dtdlde.dtdlde_id)
					from det_trans_dist_labu_darah_ekst sub_dtdlde
					where sub_dtdlde.tr_dist_labu_drh_ekst_tdlde_id = tdlde.tdlde_id
						and sub_dtdlde.dtdlde_is_batal = '0'
				) \"jumlah\"
			from trans_dist_labu_darah_ekst tdlde
			$join
			left join mst_pegawai mpg on mpg.mpg_kode = tdlde.mst_pegawai_mpg_kode
			where tdlde.tdlde_is_batal = '0'
				$clause
		");
		$result = $query->result_array();
		return $result;
	}
	public function get_pencatatan_detail($id) {
		if (empty($id)) {
			return NULL;
		}
		$query = $this->db->query("
			select
				tdlde.tdlde_id \"id_pencatatan\",
				to_char(tdlde.tdlde_tanggal, 'dd-mm-yyyy hh24:mi:ss') \"waktu_pencatatan\",
				to_char(tdlde.tdlde_tanggal, 'dd-mm-yyyy') \"waktu_pencatatan_tgl\",
				to_char(tdlde.tdlde_tanggal, 'hh24:mi:ss') \"waktu_pencatatan_jam\",
				tdlde.tdlde_no_transaksi \"noreg_pencatatan\",
				tdlde.mst_pegawai_mpg_kode \"petugas_kode\",
				case when (mpg.mpg_gelar_depan is not null and not mpg.mpg_gelar_depan = ' ' and not mpg.mpg_gelar_depan = '-') then mpg.mpg_gelar_depan || ' ' else '' end ||
					initcap(mpg.mpg_nama) ||
					case when (mpg.mpg_gelar_belakang is not null and not mpg.mpg_gelar_belakang = ' ' and not mpg.mpg_gelar_belakang = '-') then ', ' || mpg.mpg_gelar_belakang else '' end as \"petugas\",
				tdlde.mst_tmp_cool_brg_rs_mtcbrs_kd \"tempat_penyimpanan_kode\",
				mtcbrs.mtcbrs_nama \"tempat_penyimpanan\",
				tdlde.tdlde_norak \"no_rak\",
				tdlde.tdlde_no_baris::integer \"no_baris\"
			from trans_dist_labu_darah_ekst tdlde
			left join mst_pegawai mpg on mpg.mpg_kode = tdlde.mst_pegawai_mpg_kode
			left join mst_tempat_cooler_barang_rs mtcbrs on mtcbrs.mtcbrs_kode = tdlde.mst_tmp_cool_brg_rs_mtcbrs_kd
			where tdlde.tdlde_is_batal = '0'
				and tdlde.tdlde_id = '$id'
		");
		$result = $query->row_array();
		return $result;
	}
	public function get_pencatatan_list_kantong($id) {
		if (empty($id)) {
			return NULL;
		}
		$query = $this->db->query("
			select
				tabel_uji.dtdlde_id \"dtdlde_id\",
				tpld.tpld_id \"tpld_id\",
				tpld.tpld_kode_labu \"no_barcode\",
				tpld.tpld_kode_fisik \"no_kantong\",
				case when tpld.ref_goldar_rgd_kode is not null then
				(
					rgd.rgd_nama || case when tpld.tpld_rhesus = '1' then '+' when tpld.tpld_rhesus = '2' then '-' else '' end
				) else (
					rgd2.rgd_nama || case when tmcp.tmcp_rhesus = '1' then '+' when tmcp.tmcp_rhesus = '2' then '-' else '' end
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
				tabel_release.dtkldu_volume_verif \"volume\",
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
				tabel_uji.tklde_nomor_barcode \"box_barcode\",
				case when tabel_uji.tklde_nomor_bol is not null then 'Sudah'
					else 'Belum'
					end \"status_pengiriman\",
				tabel_uji.tklde_nomor_bol \"no_bol\"
			from (
				select
					tabel_skrining.dtdlde_id,
					tabel_skrining.tpld_id,
					tabel_skrining.tklde_id,
					tabel_skrining.kode_labu_parent,
					tabel_skrining.tklde_nomor_bol,
					tabel_skrining.tklde_nomor_barcode,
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
						tabel_pencatatan.dtdlde_id,
						tabel_pencatatan.tpld_id,
						tabel_pencatatan.tklde_id,
						tabel_pencatatan.kode_labu_parent,
						tabel_pencatatan.tklde_nomor_bol,
						tabel_pencatatan.tklde_nomor_barcode,
						row_number() over (partition by tabel_pencatatan.dtdlde_id, tabel_pencatatan.tpld_id, tsld.tsld_kode_labu, tsld.ref_skrin_tes_drh_rstd_kode order by tsld.tsld_tanggal desc) rn,
						rstd.rstd_nama,
						tsld.tsld_nilai,
						case when tsld.tsld_hasil = '0' then 'Non Reaktif'
							when tsld.tsld_hasil = '1' then 'Reaktif'
							end hasil
					from
					(
						select
							dtdlde.dtdlde_id,
							dtdlde.tr_pnrm_labu_darah_tpld_id tpld_id,
							dtdlde.tr_krm_labu_drh_ekst_tklde_id tklde_id,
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
							tklde.tklde_nomor_bol,
							tklde.tklde_nomor_barcode
						from trans_dist_labu_darah_ekst tdlde
						join det_trans_dist_labu_darah_ekst dtdlde on dtdlde.tr_dist_labu_drh_ekst_tdlde_id = tdlde.tdlde_id
							and dtdlde.dtdlde_is_batal = '0'
						left join trans_kirim_labu_darah_ekst tklde on tklde.tklde_id = dtdlde.tr_krm_labu_drh_ekst_tklde_id
							and tklde.tklde_is_batal = '0'
						where tdlde.tdlde_is_batal = '0'
							and tdlde.tdlde_id = '$id'
					) tabel_pencatatan
					left join trans_skrining_labu_darah tsld on tsld.tsld_kode_labu = tabel_pencatatan.kode_labu_parent
					left join ref_skrining_tes_darah rstd on rstd.rstd_kode = tsld.ref_skrin_tes_drh_rstd_kode
				) tabel_skrining
				group by tabel_skrining.dtdlde_id,
					tabel_skrining.tpld_id,
					tabel_skrining.tklde_id,
					tabel_skrining.kode_labu_parent,
					tabel_skrining.tklde_nomor_bol,
					tabel_skrining.tklde_nomor_barcode,
					tabel_skrining.rn
			) tabel_uji
			left join trans_penerimaan_labu_darah tpld on tpld.tpld_id = tabel_uji.tpld_id
			left join (
				select
					row_number() over (partition by dtkldu.dtkldu_kode_labu order by dtkldu.dtkldu_lastupdate desc) rn,
					dtkldu.dtkldu_kode_labu,
					dtkldu.dtkldu_volume_verif
				from det_trans_dist_labu_darah_ekst dtdlde
				join trans_dist_labu_darah_ekst tdlde on tdlde.tdlde_id = dtdlde.tr_dist_labu_drh_ekst_tdlde_id
				join det_tr_kirim_labu_darah_uptd dtkldu on dtkldu.dtkldu_kode_labu = dtdlde.dtdlde_kode_labu
					and dtkldu.dtkldu_isbatal = '0'
					and dtkldu.dtkldu_jenis_release = '1'
				join trans_kirim_labu_darah_uptd tkldu on tkldu.tkldu_id = dtkldu.tr_krm_labu_drh_uptd_tkldu_id
					and tkldu.tkldu_isbatal = '0'
				where dtdlde.dtdlde_is_batal = '0'
					and dtdlde.tr_dist_labu_drh_ekst_tdlde_id = '$id'
			) tabel_release on tabel_release.rn = 1
				and tabel_release.dtkldu_kode_labu = tpld.tpld_kode_labu
			left join ref_jenis_darah rjdrh on rjdrh.rjdrh_kode = tpld.ref_jenis_darah_rjdrh_kode
			left join ref_goldar rgd on rgd.rgd_kode = tpld.ref_goldar_rgd_kode
			left join trans_med_check_pendonor tmcp on tmcp.tmcp_id = tpld.trans_med_checkup_tmcp_id
			left join ref_goldar rgd2 on rgd2.rgd_kode = tmcp.ref_goldar_rgd_kode
			where tabel_uji.rn = 1
		");
		$result = $query->result_array();
		return $result;
	}
	public function cek_barcode_all($barcode) {
		if (empty($barcode)) {
			return NULL;
		}
		$data_cut_off = $this->get_cut_off();
		$query_is_cut_off = "";
		if (!empty($data_cut_off['cut_off_tanggal'])) {
			$tanggal_cut_off = $data_cut_off['cut_off_tanggal'];
			$query_is_cut_off .= "
				,max(
					case when
						case when tpld.tpld_status_penerimaan = '1' then tpld.tpld_tgl_penerimaan
							when tpld.tpld_status_penerimaan = '2' then tpld.tpld_tgl_aftaf_drh_luar_rs
							end > to_timestamp('$tanggal_cut_off.999999', 'dd-mm-yyyy hh24:mi:ss')
						then 1 else 0 end
				) \"is_cut_off_tanggal\"
			";
		} else {
			$query_is_cut_off .= ",max(0) \"is_cut_off_tanggal\"";
		}
		if (!empty($data_cut_off['cut_off_jenis_darah']) OR $data_cut_off['cut_off_jenis_darah'] == '0') {
			$jenis_darah_cut_off = $data_cut_off['cut_off_jenis_darah'];
			$query_is_cut_off .= "
				,case when not tpld.ref_jenis_darah_rjdrh_kode = '$jenis_darah_cut_off'
					then 1 else 0 end \"is_cut_off_jenis_darah\"
			";
		} else {
			$query_is_cut_off .= ",0 \"is_cut_off_jenis_darah\"";
		}
		$volume_min_cut_off = 0;
		$volume_max_cut_off = 99999;
		if (!empty($data_cut_off['cut_off_volume_min'])) {
			$volume_min_cut_off = (int)$data_cut_off['cut_off_volume_min'];
		}
		if (!empty($data_cut_off['cut_off_volume_max'])) {
			$volume_max_cut_off = (int)$data_cut_off['cut_off_volume_max'];
		}
		if (!empty($data_cut_off['cut_off_volume_min']) OR !empty($data_cut_off['cut_off_volume_max'])) {
			$query_is_cut_off .= "
				,case when dtkldu.dtkldu_volume_verif < $volume_min_cut_off or dtkldu.dtkldu_volume_verif > $volume_max_cut_off
					then 1 else 0 end \"is_cut_off_volume\"
			";
		} else {
			$query_is_cut_off .= ",0 \"is_cut_off_volume\"";
		}
		if ($data_cut_off['cut_off_is_nat'] == '1') {
			$query_is_cut_off .= "
				,case when tabel_uji.utrio_hasil = 'Non Reaktif'
					then 0 else 1 end \"is_cut_off_is_nat\"
			";
		} else {
			$query_is_cut_off .= ",0 \"is_cut_off_is_nat\"";
		}
		if ($data_cut_off['cut_off_is_not_expired'] == '1') {
			$query_is_cut_off .= "
				,max(case when
					case when rjdrh.rjdrh_jenis_waktu = '1' then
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
						end <= current_timestamp then 1 else 0 end) \"is_cut_off_is_not_expired\"
			";
		} else {
			$query_is_cut_off .= ",0 \"is_cut_off_is_not_expired\"";
		}
		$query = $this->db->query("
			select
				tpld.tpld_kode_labu \"no_barcode\",
				tpld.tpld_kode_fisik \"no_kantong\",
				tpld.ref_jenis_darah_rjdrh_kode \"jenis_darah_kode\",
				rjdrh.rjdrh_nama \"jenis_darah\",
				dtkldu.dtkldu_volume_verif \"volume\",
				tabel_uji.utrio_hasil \"nat_hasil\",
				max(case when
					case when rjdrh.rjdrh_jenis_waktu = '1' then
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
						end <= current_timestamp then 1 else 0 end) \"is_expired\",
				to_char(max(case when rjdrh.rjdrh_jenis_waktu = '1' then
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
					end), 'dd-mm-yyyy hh24:mi:ss') \"tgl_expired\",
				max(case when tkldu.tkldu_id is not null and dtkldu.dtkldu_id is not null then 1 else 0 end) \"is_release\",
				max(case when dtugdu.dtugdu_id is not null and tugdu.tugdu_id is not null and tcu_goldar.tcu_id is not null then 1 else 0 end) \"is_crossmatch_goldar\",
				max(tcu_goldar.tcu_no_crossmatch) \"lembar_cross_goldar\",
				max(tlabudrh_goldar.tlabudrh_no) \"wo_cross_goldar\",
				max(case when dtucru_serasi.dtucru_id is not null and tucru_serasi.tucru_id is not null and tcu_serasi.tcu_id is not null then 1 else 0 end) \"is_crossmatch_serasi\",
				max(tcu_serasi.tcu_no_crossmatch) \"lembar_cross_serasi\",
				max(tlabudrh_serasi.tlabudrh_no) \"wo_cross_serasi\",
				max(case when dtucru_distribusi.dtucru_id is not null and tucru_distribusi.tucru_id is not null and tcu_distribusi.tcu_id is not null and tlabudrh_distribusi.tlabudrh_id is not null and dtlabudrh.dtlabudrh_id is not null and tdld.tdld_id is not null then 1 else 0 end) \"is_distribusi\",
				max(tdld.tdld_no) \"no_distribusi\",
				max(tlabudrh_distribusi.tlabudrh_no) \"wo_distribusi\",
				max(case when tklde.tklde_nomor_bol is not null and tklde.tklde_is_kirim = '1' then 1 else 0 end) \"is_kirim_eksternal\",
				max(tklde.tklde_nomor_bol) \"no_bol\",
				max(case when tklde.tklde_id is not null then 1 else 0 end) \"is_distribusi_eksternal\",
				max(tklde.tklde_nomor_barcode) \"box_barcode\",
				max(case when tdlde.tdlde_id is not null and dtdlde.dtdlde_id is not null then 1 else 0 end) \"is_pencatatan_eksternal\",
				max(tdlde.tdlde_no_transaksi) \"noreg_pencatatan\",
				to_char(max(
					case when tpld.tpld_status_penerimaan = '1' then tpld.tpld_tgl_penerimaan
						when tpld.tpld_status_penerimaan = '2' then tpld.tpld_tgl_aftaf_drh_luar_rs
						end
				), 'dd-mm-yyyy hh24:mi:ss') \"tgl_aftap\"
				$query_is_cut_off
			from trans_penerimaan_labu_darah tpld
			left join ref_jenis_darah rjdrh on rjdrh.rjdrh_kode = tpld.ref_jenis_darah_rjdrh_kode
			-- bagian release mulai disini
			left join det_tr_kirim_labu_darah_uptd dtkldu on dtkldu.dtkldu_kode_labu = tpld.tpld_kode_labu
				and dtkldu.dtkldu_isbatal = '0'
				and dtkldu.dtkldu_jenis_release = '1'
			left join trans_kirim_labu_darah_uptd tkldu on tkldu.tkldu_id = dtkldu.tr_krm_labu_drh_uptd_tkldu_id
				and tkldu.tkldu_isbatal = '0'
			-- bagian crossmatch goldar mulai disini
			left join det_trans_uji_gol_darah_uptd dtugdu on dtugdu.dtugdu_kode_labu = tpld.tpld_kode_labu
			left join trans_uji_golongan_darah_uptd tugdu on tugdu.tugdu_id = dtugdu.tr_uji_gol_darah_uptd_tugdu_id
				and tugdu.tugdu_isbatal = '0'
			left join trans_crossmatch_uptd tcu_goldar on tcu_goldar.tcu_id = tugdu.trans_crossmatch_uptd_tcu_id
				and tcu_goldar.tcu_isbatal = '0'
			left join trans_labu_darah tlabudrh_goldar on tlabudrh_goldar.tlabudrh_id = tcu_goldar.trans_labu_drh_tlabudrh_id
				and tlabudrh_goldar.tlabudrh_isbatal = '0'
			-- bagian crossmatch serasi mulai disini
			left join det_tr_uji_cocok_serasi_uptd dtucru_serasi on dtucru_serasi.dtucru_kode_labu = tpld.tpld_kode_labu
			left join trans_uji_cocok_serasi_uptd tucru_serasi on tucru_serasi.tucru_id = dtucru_serasi.tr_uji_cocok_serasi_tucru_id
				and tucru_serasi.tucru_isbatal = '0'
			left join trans_crossmatch_uptd tcu_serasi on tcu_serasi.tcu_id = tucru_serasi.trans_crossmatch_uptd_tcu_id
				and tcu_serasi.tcu_isbatal = '0'
			left join trans_labu_darah tlabudrh_serasi on tlabudrh_serasi.tlabudrh_id = tcu_serasi.trans_labu_drh_tlabudrh_id
				and tlabudrh_serasi.tlabudrh_isbatal = '0'
			-- bagian distribusi mulai disini
			left join det_tr_uji_cocok_serasi_uptd dtucru_distribusi on dtucru_distribusi.dtucru_kode_labu = tpld.tpld_kode_labu
			left join trans_uji_cocok_serasi_uptd tucru_distribusi on tucru_distribusi.tucru_id = dtucru_distribusi.tr_uji_cocok_serasi_tucru_id
				and tucru_distribusi.tucru_isbatal = '0'
			left join trans_crossmatch_uptd tcu_distribusi on tcu_distribusi.tcu_id = tucru_distribusi.trans_crossmatch_uptd_tcu_id
				and tcu_distribusi.tcu_isbatal = '0'
			left join det_trans_labu_darah dtlabudrh on dtlabudrh.dtlabudrh_kode_labu = dtucru_distribusi.dtucru_kode_labu
				and dtlabudrh.dtlabudrh_is_batal = '0'
			left join trans_labu_darah tlabudrh_distribusi on tlabudrh_distribusi.tlabudrh_id = tcu_distribusi.trans_labu_drh_tlabudrh_id
				and tlabudrh_distribusi.tlabudrh_isbatal = '0'
			left join trans_distribusi_labu_darah tdld on tdld.tdld_id = dtlabudrh.tr_dist_labu_drh_tdld_id
				and tdld.tdld_is_batal = '0'
			-- bagian pencatatan, distribusi & kirim eksternal mulai disini
			left join det_trans_dist_labu_darah_ekst dtdlde on dtdlde.tr_pnrm_labu_darah_tpld_id = tpld.tpld_id
				and dtdlde.dtdlde_is_batal = '0'
			left join trans_dist_labu_darah_ekst tdlde on tdlde.tdlde_id = dtdlde.tr_dist_labu_drh_ekst_tdlde_id
				and tdlde.tdlde_is_batal = '0'
			left join trans_kirim_labu_darah_ekst tklde on tklde.tklde_id = dtdlde.tr_krm_labu_drh_ekst_tklde_id
				and tklde.tklde_is_batal = '0'
			left join (
				select
					tabel_skrining.rn,
					tabel_skrining.kode_labu,
					tabel_skrining.kode_labu_parent,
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
				from
				(
					select
						row_number() over (partition by tsld.tsld_kode_labu, tsld.ref_skrin_tes_drh_rstd_kode order by tsld.tsld_tanggal desc) rn,
						'$barcode' kode_labu,
						tsld.tsld_kode_labu kode_labu_parent,
						rstd.rstd_nama,
						tsld.tsld_nilai,
						case when tsld.tsld_hasil = '0' then 'Non Reaktif'
							when tsld.tsld_hasil = '1' then 'Reaktif'
							end hasil
					from trans_skrining_labu_darah tsld
					join ref_skrining_tes_darah rstd on rstd.rstd_kode = tsld.ref_skrin_tes_drh_rstd_kode
					where tsld.tsld_kode_labu = (
						with recursive tpld_tree as (
							select
								tpld_kode_labu,
								tpld_kode_labu_asal,
								array[tpld_kode_labu::text] as rantai
							from trans_penerimaan_labu_darah
							where tpld_kode_labu = '$barcode'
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
					)
				) tabel_skrining
				group by tabel_skrining.rn,
					tabel_skrining.kode_labu,
					tabel_skrining.kode_labu_parent
			) tabel_uji on tabel_uji.rn = 1
				and tabel_uji.kode_labu = tpld.tpld_kode_labu
			where tpld.tpld_kode_labu = '$barcode'
			group by tpld.tpld_kode_labu, tpld.tpld_kode_fisik, tpld.ref_jenis_darah_rjdrh_kode, rjdrh.rjdrh_nama, dtkldu.dtkldu_volume_verif, tabel_uji.utrio_hasil
		");
		$result = $query->row_array();
		if (!empty($result)) {
			return $result;
		} else {
			return NULL;
		}
	}
	public function get_detail_barcode($barcode, $cek_ada_di_pencatatan = FALSE) {
		if (empty($barcode)) {
			return NULL;
		}
		$select_ada_di_pencatatan = "";
		$clause_ada_di_pencatatan = "";
		if ($cek_ada_di_pencatatan) {
			$select_ada_di_pencatatan = " dtdlde.dtdlde_id \"dtdlde_id\", ";
			$clause_ada_di_pencatatan = "
				join det_trans_dist_labu_darah_ekst dtdlde2 on dtdlde2.tr_pnrm_labu_darah_tpld_id = tpld.tpld_id
					and dtdlde2.dtdlde_is_batal = '0'
				join trans_dist_labu_darah_ekst tdlde on tdlde.tdlde_id = dtdlde2.tr_dist_labu_drh_ekst_tdlde_id
					and tdlde.tdlde_is_batal = '0'
			";
		}
		$query = $this->db->query("
			select
				$select_ada_di_pencatatan
				tpld.tpld_id::integer \"tpld_id\",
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
				tpld.ref_jenis_darah_rjdrh_kode \"jenis_kode\",
				rjdrh.rjdrh_nama \"jenis_lengkap\",
				rjdrh.rjdrh_singkatan \"jenis\",
				tabel_release.dtkldu_volume_verif \"volume\",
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
				case when dtdlde.tr_krm_labu_drh_ekst_tklde_id is not null then 'Sudah'
					else 'Belum'
					end \"status_distribusi\"
			from trans_penerimaan_labu_darah tpld
			left join (
				select
					row_number() over (partition by dtkldu.dtkldu_kode_labu order by dtkldu.dtkldu_lastupdate desc) rn,
					dtkldu.dtkldu_kode_labu,
					dtkldu.dtkldu_volume_verif
				from det_tr_kirim_labu_darah_uptd dtkldu
				join trans_kirim_labu_darah_uptd tkldu on tkldu.tkldu_id = dtkldu.tr_krm_labu_drh_uptd_tkldu_id
					and tkldu.tkldu_isbatal = '0'
				where dtkldu.dtkldu_isbatal = '0'
					and dtkldu.dtkldu_jenis_release = '1'
					and dtkldu.dtkldu_kode_labu = '$barcode'
			) tabel_release on tabel_release.rn = 1
				and tabel_release.dtkldu_kode_labu = tpld.tpld_kode_labu
			left join ref_jenis_darah rjdrh on rjdrh.rjdrh_kode = tpld.ref_jenis_darah_rjdrh_kode
			left join ref_goldar rgd on rgd.rgd_kode = tpld.ref_goldar_rgd_kode
			left join (
				select
					tabel_skrining.rn,
					tabel_skrining.kode_labu,
					tabel_skrining.kode_labu_parent,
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
				from
				(
					select
						row_number() over (partition by tsld.tsld_kode_labu, tsld.ref_skrin_tes_drh_rstd_kode order by tsld.tsld_tanggal desc) rn,
						'$barcode' kode_labu,
						tsld.tsld_kode_labu kode_labu_parent,
						rstd.rstd_nama,
						tsld.tsld_nilai,
						case when tsld.tsld_hasil = '0' then 'Non Reaktif'
							when tsld.tsld_hasil = '1' then 'Reaktif'
							end hasil
					from trans_skrining_labu_darah tsld
					join ref_skrining_tes_darah rstd on rstd.rstd_kode = tsld.ref_skrin_tes_drh_rstd_kode
					where tsld.tsld_kode_labu = (
						with recursive tpld_tree as (
							select
								tpld_kode_labu,
								tpld_kode_labu_asal,
								array[tpld_kode_labu::text] as rantai
							from trans_penerimaan_labu_darah
							where tpld_kode_labu = '$barcode'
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
					)
				) tabel_skrining
				group by tabel_skrining.rn,
					tabel_skrining.kode_labu,
					tabel_skrining.kode_labu_parent
			) tabel_uji on tabel_uji.rn = 1
				and tabel_uji.kode_labu = tpld.tpld_kode_labu
			left join det_trans_dist_labu_darah_ekst dtdlde on dtdlde.dtdlde_kode_labu = tpld.tpld_kode_labu
				and dtdlde.dtdlde_is_batal = '0'
			left join trans_med_check_pendonor tmcp on tmcp.tmcp_id = tpld.trans_med_checkup_tmcp_id
			left join ref_goldar rgd2 on rgd2.rgd_kode = tmcp.ref_goldar_rgd_kode
			where tpld.tpld_kode_labu = '$barcode'
		");
		$result = $query->row_array();
		return $result;
	}
	public function cek_password($password) {
		if (empty($password)) {
			return FALSE;
		}
		$userid = $this->session->userdata('userid');
		$sha1 = sha1($password);
		$query = $this->db->query("
			select mu.mu_password
			from mst_user mu
			where mu.mu_userid = $userid
				and mu.mu_isaktif = '1'
				and mu.mu_password = '$sha1'
		");
		$result = $query->row_array();
		if (!empty($result)) {
			return TRUE;
		} else {
			return FALSE;
		}
	}
	public function simpan_cut_off($param) {
		$this->db->trans_start();
		if (!empty($param['cut_off_tanggal'])) {
			$this->db->set('msg_value', $param['cut_off_tanggal']);
		} else {
			$this->db->set('msg_value', 'null', FALSE);
		}
		$this->db->set('msg_lastupdate', 'current_timestamp', FALSE);
		$this->db->set('msg_userupdate', $this->session->userdata('userid'), FALSE);
		$this->db->where('msg_nama', 'tgl_cut_off_pencatatan_eksternal_uptd');
		$this->db->update('mst_setting_general');

		if (!empty((int)$param['cut_off_volume_min'])) {
			$this->db->set('msg_value', (int)$param['cut_off_volume_min']);
		} else {
			$this->db->set('msg_value', 'null', FALSE);
		}
		$this->db->set('msg_lastupdate', 'current_timestamp', FALSE);
		$this->db->set('msg_userupdate', $this->session->userdata('userid'), FALSE);
		$this->db->where('msg_nama', 'vol_min_cut_off_pencatatan_eksternal_uptd');
		$this->db->update('mst_setting_general');

		if (!empty((int)$param['cut_off_volume_max'])) {
			$this->db->set('msg_value', (int)$param['cut_off_volume_max']);
		} else {
			$this->db->set('msg_value', 'null', FALSE);
		}
		$this->db->set('msg_lastupdate', 'current_timestamp', FALSE);
		$this->db->set('msg_userupdate', $this->session->userdata('userid'), FALSE);
		$this->db->where('msg_nama', 'vol_max_cut_off_pencatatan_eksternal_uptd');
		$this->db->update('mst_setting_general');

		if (!empty($param['cut_off_jenis_darah']) OR !empty($param['cut_off_jenis_darah']) == '0') {
			$this->db->set('msg_value', $param['cut_off_jenis_darah']);
		} else {
			$this->db->set('msg_value', 'null', FALSE);
		}
		$this->db->set('msg_lastupdate', 'current_timestamp', FALSE);
		$this->db->set('msg_userupdate', $this->session->userdata('userid'), FALSE);
		$this->db->where('msg_nama', 'jns_drh_cut_off_pencatatan_eksternal_uptd');
		$this->db->update('mst_setting_general');

		if (!empty($param['cut_off_is_nat'])) {
			$this->db->set('msg_value', '1');
		} else {
			$this->db->set('msg_value', '0');
		}
		$this->db->set('msg_lastupdate', 'current_timestamp', FALSE);
		$this->db->set('msg_userupdate', $this->session->userdata('userid'), FALSE);
		$this->db->where('msg_nama', 'is_nat_cut_off_pencatatan_eksternal_uptd');
		$this->db->update('mst_setting_general');

		if (!empty($param['cut_off_is_not_expired'])) {
			$this->db->set('msg_value', '1');
		} else {
			$this->db->set('msg_value', '0');
		}
		$this->db->set('msg_lastupdate', 'current_timestamp', FALSE);
		$this->db->set('msg_userupdate', $this->session->userdata('userid'), FALSE);
		$this->db->where('msg_nama', 'is_not_expired_cut_off_pencatatan_eksternal_uptd');
		$this->db->update('mst_setting_general');

		$this->db->trans_complete();
		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			return FALSE;
		} else {
			$this->db->trans_commit();
			return TRUE;
		}
	}
	public function get_cut_off() {
		$query = $this->db->query("
			select
				case when msg.msg_nama = 'tgl_cut_off_pencatatan_eksternal_uptd' then 'cut_off_tanggal'
					when msg.msg_nama = 'vol_min_cut_off_pencatatan_eksternal_uptd' then 'cut_off_volume_min'
					when msg.msg_nama = 'vol_max_cut_off_pencatatan_eksternal_uptd' then 'cut_off_volume_max'
					when msg.msg_nama = 'jns_drh_cut_off_pencatatan_eksternal_uptd' then 'cut_off_jenis_darah'
					when msg.msg_nama = 'is_nat_cut_off_pencatatan_eksternal_uptd' then 'cut_off_is_nat'
					when msg.msg_nama = 'is_not_expired_cut_off_pencatatan_eksternal_uptd' then 'cut_off_is_not_expired'
					end \"param\",
				msg.msg_value \"nilai\"
			from mst_setting_general msg
			where msg.msg_nama in ('tgl_cut_off_pencatatan_eksternal_uptd',
				'vol_min_cut_off_pencatatan_eksternal_uptd',
				'vol_max_cut_off_pencatatan_eksternal_uptd',
				'jns_drh_cut_off_pencatatan_eksternal_uptd',
				'is_nat_cut_off_pencatatan_eksternal_uptd',
				'is_not_expired_cut_off_pencatatan_eksternal_uptd')
		");
		$result = $query->result_array();
		if (!empty($result)) {
			$return = array();
			foreach ($result as $value) {
				$return[$value['param']] = $value['nilai'];
			}
			$jenis_darah = $return['cut_off_jenis_darah'];
			$query_jenis_darah = $this->db->query("
				select rjdrh.rjdrh_nama \"jenis_darah_nama\"
				from ref_jenis_darah rjdrh
				where rjdrh.rjdrh_kode = '$jenis_darah'
			");
			$result_jenis_darah = $query_jenis_darah->row_array();
			if (!empty($result_jenis_darah)) {
				$return['cut_off_jenis_darah_nama'] = $result_jenis_darah['jenis_darah_nama'];
			} else {
				$return['cut_off_jenis_darah_nama'] = '';
			}
			$return['cut_off_volume_min'] = (int)$return['cut_off_volume_min'];
			$return['cut_off_volume_max'] = (int)$return['cut_off_volume_max'];
			return $return;
		} else {
			return NULL;
		}
	}
}