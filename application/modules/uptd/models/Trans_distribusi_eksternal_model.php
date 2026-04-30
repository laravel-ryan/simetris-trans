<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

class Trans_distribusi_eksternal_model extends MY_Model {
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
	public function simpan_distribusi($param) {
		$result = array(
			'status' => FALSE,
			'id' => ''
		);
		if (empty($param['distribusi']['petugas'])) {
			return $result;
		}
		$this->db->trans_start();
		$this->db->set('mst_pegawai_mpg_kode', $param['distribusi']['petugas']);
		$this->db->set('tklde_lastupdate', 'current_timestamp', FALSE);
		$this->db->set('tklde_userupdate', $this->session->userdata('userid'), FALSE);
		if (empty($param['distribusi']['id'])) {
			$next_tklde_id = $this->pg_get_uuid();
			$next_noreg_distribusi = $this->db->query('select f_get_noreg_dist_eks_uptd() as noreg_dist_eks_uptd')->row()->noreg_dist_eks_uptd;
			$next_box_barcode = $this->db->query('select f_get_no_box_barcode_uptd() as no_box_barcode_uptd')->row()->no_box_barcode_uptd;
			$this->db->set('tklde_id', $next_tklde_id);
			$this->db->set('tklde_is_batal', '0');
			$this->db->set('tklde_is_kirim', '0');
			$this->db->set('tklde_no_transaksi', $next_noreg_distribusi, FALSE);
			$this->db->set('tklde_nomor_barcode', $next_box_barcode);
			$this->db->set('tklde_tanggal', 'current_timestamp', FALSE);
			$this->db->set('tklde_insertdate', 'current_timestamp', FALSE);
			$this->db->set('tklde_userinsert', $this->session->userdata('userid'), FALSE);
			$this->db->insert('trans_kirim_labu_darah_ekst');
			$result['id'] = $next_tklde_id;
		} else {
			$this->db->where('tklde_id', $param['distribusi']['id']);
			$this->db->update('trans_kirim_labu_darah_ekst');
			$result['id'] = $param['distribusi']['id'];
		}
		if (!empty($result['id'])) {
			if (!empty($param['list_kantong_dihapus'])) {
				foreach ($param['list_kantong_dihapus'] as $kantong_dihapus) {
					if (!empty($kantong_dihapus['id'])) {
						$this->db->set('tr_krm_labu_drh_ekst_tklde_id', 'NULL', FALSE);
						$this->db->where('dtdlde_id', $kantong_dihapus['id']);
						$this->db->where('tr_krm_labu_drh_ekst_tklde_id', $result['id']);
						$this->db->update('det_trans_dist_labu_darah_ekst');
					}
				}
			}
			if (!empty($param['list_kantong_baru'])) {
				foreach ($param['list_kantong_baru'] as $kantong_baru) {
					$data_pengecekan = $this->cek_barcode_all($kantong_baru['barcode']);
					if (empty($data_pengecekan)) {
						break;
					}
					if (empty($data_pengecekan['is_pencatatan_eksternal'])) {
						break;
					}
					if (!empty($data_pengecekan['is_distribusi_eksternal'])) {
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
						$this->db->set('tr_krm_labu_drh_ekst_tklde_id', $result['id']);
						$this->db->where('dtdlde_id', $kantong_baru['id']);
						$this->db->update('det_trans_dist_labu_darah_ekst');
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
	public function get_distribusi($param) {
		$join = "";
		$clause = "";
		if (!empty($param['waktu_distribusi_awal']) AND !empty($param['waktu_distribusi_akhir'])) {
			$waktu_distribusi_awal = $param['waktu_distribusi_awal'];
			$waktu_distribusi_akhir = $param['waktu_distribusi_akhir'];
			$clause .= " and tklde.tklde_tanggal between to_timestamp('$waktu_distribusi_awal', 'dd-mm-yyyy') and to_timestamp('$waktu_distribusi_akhir 23:59:59.999999', 'dd-mm-yyyy hh24:mi:ss') ";
		}
		if (!empty($param['noreg_distribusi'])) {
			$noreg_distribusi = $param['noreg_distribusi'];
			$clause .= " and tklde.tklde_no_transaksi = '$noreg_distribusi' ";
		}
		if (!empty($param['petugas'])) {
			$petugas = $param['petugas'];
			$clause .= " and tklde.mst_pegawai_mpg_kode = '$petugas' ";
		}
		if (!empty($param['box_barcode'])) {
			$box_barcode = $param['box_barcode'];
			$clause .= " and tklde.tklde_nomor_barcode = '$box_barcode' ";
		}
		if (!empty($param['no_barcode']) OR !empty($param['no_kantong'])) {
			$join = "
				join det_trans_dist_labu_darah_ekst dtdlde on dtdlde.tr_krm_labu_drh_ekst_tklde_id = tklde.tklde_id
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
			select
				tklde.tklde_id \"id_distribusi\",
				tklde.tklde_no_transaksi \"noreg_distribusi\",
				to_char(tklde.tklde_tanggal, 'dd-mm-yyyy hh24:mi:ss') \"tgl_distribusi\",
				to_char(tklde.tklde_tanggal, 'yyyy-mm-dd hh24:mi:ss') \"tgl_distribusi_sort\",
				tklde.mst_pegawai_mpg_kode \"petugas_kode\",
				case when (mpg.mpg_gelar_depan is not null and not mpg.mpg_gelar_depan = ' ' and not mpg.mpg_gelar_depan = '-') then mpg.mpg_gelar_depan || ' ' else '' end ||
					initcap(mpg.mpg_nama) ||
					case when (mpg.mpg_gelar_belakang is not null and not mpg.mpg_gelar_belakang = ' ' and not mpg.mpg_gelar_belakang = '-') then ', ' || mpg.mpg_gelar_belakang else '' end as \"petugas\",
				tklde.tklde_nomor_barcode \"box_barcode\",	
				(
					select count(sub_dtdlde.dtdlde_id)
					from det_trans_dist_labu_darah_ekst sub_dtdlde
					where sub_dtdlde.tr_krm_labu_drh_ekst_tklde_id = tklde.tklde_id
						and sub_dtdlde.dtdlde_is_batal = '0'
				) \"jumlah\"
			from trans_kirim_labu_darah_ekst tklde
			$join
			left join mst_pegawai mpg on mpg.mpg_kode = tklde.mst_pegawai_mpg_kode
			where tklde.tklde_is_batal = '0'
				$clause
		");
		$result = $query->result_array();
		return $result;
	}
	public function get_distribusi_detail($id) {
		if (empty($id)) {
			return NULL;
		}
		$query = $this->db->query("
			select
				tklde.tklde_id \"id_distribusi\",
				to_char(tklde.tklde_tanggal, 'dd-mm-yyyy hh24:mi:ss') \"waktu_distribusi\",
				to_char(tklde.tklde_tanggal, 'dd-mm-yyyy') \"waktu_distribusi_tgl\",
				to_char(tklde.tklde_tanggal, 'hh24:mi:ss') \"waktu_distribusi_jam\",
				tklde.tklde_no_transaksi \"noreg_distribusi\",
				tklde.mst_pegawai_mpg_kode \"petugas_kode\",
				case when (mpg.mpg_gelar_depan is not null and not mpg.mpg_gelar_depan = ' ' and not mpg.mpg_gelar_depan = '-') then mpg.mpg_gelar_depan || ' ' else '' end ||
					initcap(mpg.mpg_nama) ||
					case when (mpg.mpg_gelar_belakang is not null and not mpg.mpg_gelar_belakang = ' ' and not mpg.mpg_gelar_belakang = '-') then ', ' || mpg.mpg_gelar_belakang else '' end as \"petugas\",
				tklde.tklde_nomor_barcode \"box_barcode\",
				(
					select count(sub_dtdlde.dtdlde_id)
					from det_trans_dist_labu_darah_ekst sub_dtdlde
					where sub_dtdlde.tr_krm_labu_drh_ekst_tklde_id = tklde.tklde_id
						and sub_dtdlde.dtdlde_is_batal = '0'
				) \"jumlah_total\",
				(
					select
						round(sum(volume::numeric) / 1000, 3)
					from (
						select
							dtkldu.dtkldu_volume_verif as volume,
							row_number() over (
								partition by tpld.tpld_kode_labu
								order by dtkldu.dtkldu_lastupdate desc
							) rn
						from det_trans_dist_labu_darah_ekst sub_dtdlde
						join trans_penerimaan_labu_darah tpld
							on tpld.tpld_id = sub_dtdlde.tr_pnrm_labu_darah_tpld_id
						join det_tr_kirim_labu_darah_uptd dtkldu
							on dtkldu.dtkldu_kode_labu = tpld.tpld_kode_labu
						   and dtkldu.dtkldu_isbatal = '0'
						   and dtkldu.dtkldu_jenis_release = '1'
						join trans_kirim_labu_darah_uptd tkldu
							on tkldu.tkldu_id = dtkldu.tr_krm_labu_drh_uptd_tkldu_id
						   and tkldu.tkldu_isbatal = '0'
						where sub_dtdlde.tr_krm_labu_drh_ekst_tklde_id = tklde.tklde_id
						  and sub_dtdlde.dtdlde_is_batal = '0'
					) temp
					where temp.rn = 1
				) \"jumlah_volume\"
			from trans_kirim_labu_darah_ekst tklde
			left join mst_pegawai mpg on mpg.mpg_kode = tklde.mst_pegawai_mpg_kode
			where tklde.tklde_is_batal = '0'
				and tklde.tklde_id = '$id'
		");
		$result = $query->row_array();
		return $result;
	}
	public function get_distribusi_list_kantong($id) {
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
				case when tabel_uji.tklde_nomor_bol is not null then 'Sudah'
					else 'Belum'
					end \"status_pengiriman\",
				tabel_uji.tklde_nomor_bol \"no_bol\"
			from (
				select
					tabel_skrining.dtdlde_id,
					tabel_skrining.tpld_id,
					tabel_skrining.tklde_id,
					tabel_skrining.tklde_nomor_bol,
					tabel_skrining.kode_labu_parent,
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
						tabel_distribusi.dtdlde_id,
						tabel_distribusi.tpld_id,
						tabel_distribusi.tklde_id,
						tabel_distribusi.tklde_nomor_bol,
						tabel_distribusi.kode_labu_parent,
						row_number() over (partition by tabel_distribusi.dtdlde_id, tabel_distribusi.tpld_id, tsld.tsld_kode_labu, tsld.ref_skrin_tes_drh_rstd_kode order by tsld.tsld_tanggal desc) rn,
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
							tklde.tklde_nomor_bol,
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
							) kode_labu_parent
						from trans_kirim_labu_darah_ekst tklde
						join det_trans_dist_labu_darah_ekst dtdlde on dtdlde.tr_krm_labu_drh_ekst_tklde_id = tklde.tklde_id
							and dtdlde.dtdlde_is_batal = '0'
						where tklde.tklde_is_batal = '0'
							and tklde.tklde_id = '$id'
					) tabel_distribusi
					left join trans_skrining_labu_darah tsld on tsld.tsld_kode_labu = tabel_distribusi.kode_labu_parent
					left join ref_skrining_tes_darah rstd on rstd.rstd_kode = tsld.ref_skrin_tes_drh_rstd_kode
				) tabel_skrining
				group by tabel_skrining.dtdlde_id,
					tabel_skrining.tpld_id,
					tabel_skrining.tklde_id,
					tabel_skrining.tklde_nomor_bol,
					tabel_skrining.kode_labu_parent,
					tabel_skrining.rn
			) tabel_uji
			left join trans_penerimaan_labu_darah tpld on tpld.tpld_id = tabel_uji.tpld_id
			left join (
				select
					row_number() over (partition by dtkldu.dtkldu_kode_labu order by dtkldu.dtkldu_lastupdate desc) rn,
					dtkldu.dtkldu_kode_labu,
					dtkldu.dtkldu_volume_verif
				from trans_kirim_labu_darah_ekst tklde
				join det_trans_dist_labu_darah_ekst dtdlde on dtdlde.tr_krm_labu_drh_ekst_tklde_id = tklde.tklde_id
					and dtdlde.dtdlde_is_batal = '0'
				join det_tr_kirim_labu_darah_uptd dtkldu on dtkldu.dtkldu_kode_labu = dtdlde.dtdlde_kode_labu
					and dtkldu.dtkldu_isbatal = '0'
					and dtkldu.dtkldu_jenis_release = '1'
				join trans_kirim_labu_darah_uptd tkldu on tkldu.tkldu_id = dtkldu.tr_krm_labu_drh_uptd_tkldu_id
					and tkldu.tkldu_isbatal = '0'
				where tklde.tklde_is_batal = '0'
					and tklde.tklde_id = '$id'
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
				max(tklde.tklde_no_transaksi) \"noreg_distribusi\",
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
			SELECT
				$select_ada_di_pencatatan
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
				CASE WHEN RJDRH.RJDRH_JENIS_WAKTU = '1' THEN
					to_char((
						CASE WHEN RJDRH.RJDRH_KRITERIA_TGL_ED = '1' THEN
							CASE WHEN TPLD.TPLD_STATUS_PENERIMAAN = '1' THEN TPLD.TPLD_TGL_PENERIMAAN
								WHEN TPLD.TPLD_STATUS_PENERIMAAN = '2' THEN TPLD.TPLD_TGL_AFTAF_DRH_LUAR_RS
								END
							WHEN RJDRH.RJDRH_KRITERIA_TGL_ED = '2' THEN TPLD.TPLD_TGL_OLAH END
					) + make_interval(hours => rjdrh.rjdrh_masa_ed::integer), 'DD-MM-YYYY HH24:MI:SS')
					WHEN RJDRH.RJDRH_JENIS_WAKTU = '2' THEN
					to_char((
						CASE WHEN RJDRH.RJDRH_KRITERIA_TGL_ED = '1' THEN
							CASE WHEN TPLD.TPLD_STATUS_PENERIMAAN = '1' THEN TPLD.TPLD_TGL_PENERIMAAN
								WHEN TPLD.TPLD_STATUS_PENERIMAAN = '2' THEN TPLD.TPLD_TGL_AFTAF_DRH_LUAR_RS
								END
							WHEN RJDRH.RJDRH_KRITERIA_TGL_ED = '2' THEN TPLD.TPLD_TGL_OLAH END
					) + make_interval(days => rjdrh.rjdrh_masa_ed::integer), 'DD-MM-YYYY HH24:MI:SS')
					WHEN RJDRH.RJDRH_JENIS_WAKTU = '3' THEN
					to_char((
						CASE WHEN RJDRH.RJDRH_KRITERIA_TGL_ED = '1' THEN
							CASE WHEN TPLD.TPLD_STATUS_PENERIMAAN = '1' THEN TPLD.TPLD_TGL_PENERIMAAN
								WHEN TPLD.TPLD_STATUS_PENERIMAAN = '2' THEN TPLD.TPLD_TGL_AFTAF_DRH_LUAR_RS
								END
							WHEN RJDRH.RJDRH_KRITERIA_TGL_ED = '2' THEN TPLD.TPLD_TGL_OLAH END
					) + make_interval(months => rjdrh.rjdrh_masa_ed::integer), 'DD-MM-YYYY HH24:MI:SS')
					END \"tgl_expired\",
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
				case when tklde.tklde_nomor_bol is not null then 'Sudah'
					else 'Belum'
					end \"status_pengiriman\",
				tklde.tklde_nomor_bol \"no_bol\"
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
			left join trans_kirim_labu_darah_ekst tklde on tklde.tklde_id = dtdlde.tr_krm_labu_drh_ekst_tklde_id
				and tklde.tklde_is_batal = '0'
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
	public function get_detail_cetak_box_barcode($box_barcode) {
		if (empty($box_barcode)) {
			return NULL;
		}
		$query = $this->db->query("
			select
				tbl.no_bol \"no_bol\",
				tbl.nomor_barcode \"box_barcode\",
				tbl.rjdrh_nama \"komponen\",
				to_char(min(
					case when tpld.tpld_status_penerimaan = '1' then tpld.tpld_tgl_penerimaan
						when tpld.tpld_status_penerimaan = '2' then tpld.tpld_tgl_aftaf_drh_luar_rs
						end
					), 'dd/mm/yyyy') \"tgl_aftap_pertama\",
				to_char(max(
					case when tpld.tpld_status_penerimaan = '1' then tpld.tpld_tgl_penerimaan
						when tpld.tpld_status_penerimaan = '2' then tpld.tpld_tgl_aftaf_drh_luar_rs
						end
					), 'dd/mm/yyyy') \"tgl_aftap_terakhir\",
				count(dtdlde.tr_pnrm_labu_darah_tpld_id) \"jumlah_kantong\",
				sum(dtkldu.dtkldu_volume_verif) \"volume\"
			from (
				select
					tklde.tklde_id,
					tklde.tklde_nomor_bol no_bol,
					tklde.tklde_nomor_barcode nomor_barcode,
					tpld.ref_jenis_darah_rjdrh_kode rjdrh_kode,
					rjdrh.rjdrh_nama,
					count(dtdlde.tr_pnrm_labu_darah_tpld_id) jml,
					row_number() over (partition by tklde.tklde_nomor_barcode order by count(dtdlde.tr_pnrm_labu_darah_tpld_id) desc) rn
				from trans_kirim_labu_darah_ekst tklde
				join det_trans_dist_labu_darah_ekst dtdlde on dtdlde.tr_krm_labu_drh_ekst_tklde_id = tklde.tklde_id
					and dtdlde.dtdlde_is_batal = '0'
				join trans_penerimaan_labu_darah tpld on tpld.tpld_id = dtdlde.tr_pnrm_labu_darah_tpld_id
				join ref_jenis_darah rjdrh on rjdrh.rjdrh_kode = tpld.ref_jenis_darah_rjdrh_kode
				where tklde.tklde_is_batal = '0'
					and tklde.tklde_nomor_barcode = '$box_barcode'
				group by tklde.tklde_id, tklde.tklde_nomor_bol, tklde.tklde_nomor_barcode, tpld.ref_jenis_darah_rjdrh_kode, rjdrh.rjdrh_nama
			) tbl
			join det_trans_dist_labu_darah_ekst dtdlde on dtdlde.tr_krm_labu_drh_ekst_tklde_id = tbl.tklde_id
				and dtdlde.dtdlde_is_batal = '0'
			join trans_penerimaan_labu_darah tpld on tpld.tpld_id = dtdlde.tr_pnrm_labu_darah_tpld_id
			join det_tr_kirim_labu_darah_uptd dtkldu on dtkldu.dtkldu_kode_labu = tpld.tpld_kode_labu
				and dtkldu.dtkldu_isbatal = '0'
				and dtkldu.dtkldu_jenis_release = '1'
			join trans_kirim_labu_darah_uptd tkldu on tkldu.tkldu_id = dtkldu.tr_krm_labu_drh_uptd_tkldu_id
				and tkldu.tkldu_isbatal = '0'
			where tbl.rn = 1
			group by tbl.no_bol, tbl.nomor_barcode, tbl.rjdrh_nama
		");
		$result = $query->row_array();
		return $result;
	}
	public function simpan_cut_off($param) {
		$this->db->trans_start();
		if (!empty($param['cut_off_tanggal'])) {
			$this->db->set('msg_value', $param['cut_off_tanggal']);
		} else {
			$this->db->set('msg_value', 'null', FALSE);
		}
		$this->db->set('msg_lastupdate', 'current_date', FALSE);
		$this->db->set('msg_userupdate', $this->session->userdata('userid'), FALSE);
		$this->db->where('msg_nama', 'tgl_cut_off_packing_eksternal_uptd');
		$this->db->update('mst_setting_general');

		if (!empty((int)$param['cut_off_volume_min'])) {
			$this->db->set('msg_value', (int)$param['cut_off_volume_min']);
		} else {
			$this->db->set('msg_value', 'null', FALSE);
		}
		$this->db->set('msg_lastupdate', 'current_date', FALSE);
		$this->db->set('msg_userupdate', $this->session->userdata('userid'), FALSE);
		$this->db->where('msg_nama', 'vol_min_cut_off_packing_eksternal_uptd');
		$this->db->update('mst_setting_general');

		if (!empty((int)$param['cut_off_volume_max'])) {
			$this->db->set('msg_value', (int)$param['cut_off_volume_max']);
		} else {
			$this->db->set('msg_value', 'null', FALSE);
		}
		$this->db->set('msg_lastupdate', 'current_date', FALSE);
		$this->db->set('msg_userupdate', $this->session->userdata('userid'), FALSE);
		$this->db->where('msg_nama', 'vol_max_cut_off_packing_eksternal_uptd');
		$this->db->update('mst_setting_general');

		if (!empty($param['cut_off_jenis_darah']) OR !empty($param['cut_off_jenis_darah']) == '0') {
			$this->db->set('msg_value', $param['cut_off_jenis_darah']);
		} else {
			$this->db->set('msg_value', 'null', FALSE);
		}
		$this->db->set('msg_lastupdate', 'current_date', FALSE);
		$this->db->set('msg_userupdate', $this->session->userdata('userid'), FALSE);
		$this->db->where('msg_nama', 'jns_drh_cut_off_packing_eksternal_uptd');
		$this->db->update('mst_setting_general');

		if (!empty($param['cut_off_is_nat'])) {
			$this->db->set('msg_value', '1');
		} else {
			$this->db->set('msg_value', '0');
		}
		$this->db->set('msg_lastupdate', 'current_date', FALSE);
		$this->db->set('msg_userupdate', $this->session->userdata('userid'), FALSE);
		$this->db->where('msg_nama', 'is_nat_cut_off_packing_eksternal_uptd');
		$this->db->update('mst_setting_general');

		if (!empty($param['cut_off_is_not_expired'])) {
			$this->db->set('msg_value', '1');
		} else {
			$this->db->set('msg_value', '0');
		}
		$this->db->set('msg_lastupdate', 'current_date', FALSE);
		$this->db->set('msg_userupdate', $this->session->userdata('userid'), FALSE);
		$this->db->where('msg_nama', 'is_not_expired_cut_off_packing_eksternal_uptd');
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
				case when msg.msg_nama = 'tgl_cut_off_packing_eksternal_uptd' then 'cut_off_tanggal'
					when msg.msg_nama = 'vol_min_cut_off_packing_eksternal_uptd' then 'cut_off_volume_min'
					when msg.msg_nama = 'vol_max_cut_off_packing_eksternal_uptd' then 'cut_off_volume_max'
					when msg.msg_nama = 'jns_drh_cut_off_packing_eksternal_uptd' then 'cut_off_jenis_darah'
					when msg.msg_nama = 'is_nat_cut_off_packing_eksternal_uptd' then 'cut_off_is_nat'
					when msg.msg_nama = 'is_not_expired_cut_off_packing_eksternal_uptd' then 'cut_off_is_not_expired'
					end \"param\",
				msg.msg_value \"nilai\"
			from mst_setting_general msg
			where msg.msg_nama in ('tgl_cut_off_packing_eksternal_uptd',
				'vol_min_cut_off_packing_eksternal_uptd',
				'vol_max_cut_off_packing_eksternal_uptd',
				'jns_drh_cut_off_packing_eksternal_uptd',
				'is_nat_cut_off_packing_eksternal_uptd',
				'is_not_expired_cut_off_packing_eksternal_uptd')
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