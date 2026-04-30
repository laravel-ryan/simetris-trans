<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Laporan_uji_pra_transfusi_model extends MY_Model {

	public function __construct() {
		parent::__construct();
		$this->getDBLaporan();
		$this->db = $this->db_laporan;
		$this->db->_protect_identifiers = true;
	}

	public function loadData($params = array()) {
		$response = array(
			'status' => FALSE,
			'msg' => 'Data tidak ditemukan.',
			'data' => array()
		);

		$clauseSubTld = "";
		$addWhere = "";
		$criteria = array();

		if(!empty($params['noWo']) || !empty($params['noSampel']) || !empty($params['noLembarKerja']) || !empty($params['noRm'])) {
			// Jika hanya noWo, noSampel, atau noLembarKerja yang diisi

			if(!empty($params['noWo'])) {
				$noWo = $params['noWo'];
				$criteria[] = " tld.tlabudrh_no = '" . $this->db->escape_str($noWo) . "' ";
			}

			if(!empty($params['noSampel'])) {
				$noSampel = $params['noSampel'];
				$criteria[] = " tspld.tspld_no_sample = '" . $this->db->escape_str($noSampel) . "' ";
			}

			if(!empty($params['noLembarKerja'])) {
				$noLembarKerja = $params['noLembarKerja'];
				$criteria[] = " tcu.tcu_no_crossmatch = '" . $this->db->escape_str($noLembarKerja) . "' ";
			}
			
			if(!empty($params['noRm'])) {
				$noRm = $params['noRm'];
				$criteria[] = " mp.mpas_norm LIKE '%" . $this->db->escape_str($noRm) . "' ";
			}

		} else {

			if(
				(empty($params['tanggalAwalWo']) || empty($params['tanggalAkhirWo'])) &&
				(empty($params['tanggalAwalSample']) || empty($params['tanggalAkhirSample'])) &&
				(empty($params['tanggalAwalLembarKerja']) || empty($params['tanggalAkhirLembarKerja']))
				) {
				$response['msg'] = 'Tanggal WO, tanggal sampel, atau tanggal lembar kerja harus diisi!';
				return $response;
			}

			if(!empty($params['tanggalAwalWo']) && !empty($params['tanggalAkhirWo'])) {
				$tanggalAwalWo = $params['tanggalAwalWo'];
				$tanggalAkhirWo = $params['tanggalAkhirWo'];

				// Validasi format tanggal DD-MM-YYYY HH:MM
				if(!preg_match('/^\d{2}-\d{2}-\d{4} \d{2}:\d{2}$/', $tanggalAwalWo)) {
					$response['msg'] = 'Format tanggal awal WO harus DD-MM-YYYY HH:MM.';
					return $response;
				}
				if(!preg_match('/^\d{2}-\d{2}-\d{4} \d{2}:\d{2}$/', $tanggalAkhirWo)) {
					$response['msg'] = 'Format tanggal akhir WO harus DD-MM-YYYY HH:MM.';
					return $response;
				}

				// Validasi tanggal dan waktu valid
				$dateAwalWo = DateTime::createFromFormat('d-m-Y H:i', $tanggalAwalWo);
				$dateAkhirWo = DateTime::createFromFormat('d-m-Y H:i', $tanggalAkhirWo);
				if(!$dateAwalWo || $dateAwalWo->format('d-m-Y H:i') !== $tanggalAwalWo) {
					$response['msg'] = 'Tanggal awal WO tidak valid.';
					return $response;
				}
				if(!$dateAkhirWo || $dateAkhirWo->format('d-m-Y H:i') !== $tanggalAkhirWo) {
					$response['msg'] = 'Tanggal akhir WO tidak valid.';
					return $response;
				}

				// Validasi tanggal
				if(strtotime($tanggalAwalWo) > strtotime($tanggalAkhirWo)) {
					$response['msg'] = 'Tanggal awal WO tidak boleh lebih besar dari tanggal akhir.';
					return $response;
				}

				$criteria[] = " tld.tlabudrh_tgl_req BETWEEN to_timestamp('" . $this->db->escape_str($tanggalAwalWo) . "', 'DD-MM-YYYY HH24:MI') AND to_timestamp('" . $this->db->escape_str($tanggalAkhirWo) . "', 'DD-MM-YYYY HH24:MI') ";
				$clauseSubTld = "WHERE sub_tld.tlabudrh_tgl_req BETWEEN to_timestamp('" . $this->db->escape_str($tanggalAwalWo) . "', 'DD-MM-YYYY HH24:MI') AND to_timestamp('" . $this->db->escape_str($tanggalAkhirWo) . "', 'DD-MM-YYYY HH24:MI') ";

			}

			if(!empty($params['tanggalAwalSample']) && !empty($params['tanggalAkhirSample'])) {
				$tanggalAwalSample = $params['tanggalAwalSample'];
				$tanggalAkhirSample = $params['tanggalAkhirSample'];

				// Validasi format tanggal DD-MM-YYYY HH:MM
				if(!preg_match('/^\d{2}-\d{2}-\d{4} \d{2}:\d{2}$/', $tanggalAwalSample)) {
					$response['msg'] = 'Format tanggal awal sampel harus DD-MM-YYYY HH:MM.';
					return $response;
				}
				if(!preg_match('/^\d{2}-\d{2}-\d{4} \d{2}:\d{2}$/', $tanggalAkhirSample)) {
					$response['msg'] = 'Format tanggal akhir sampel harus DD-MM-YYYY HH:MM.';
					return $response;
				}

				// Validasi tanggal dan waktu valid
				$dateAwalSample = DateTime::createFromFormat('d-m-Y H:i', $tanggalAwalSample);
				$dateAkhirSample = DateTime::createFromFormat('d-m-Y H:i', $tanggalAkhirSample);
				if(!$dateAwalSample || $dateAwalSample->format('d-m-Y H:i') !== $tanggalAwalSample) {
					$response['msg'] = 'Tanggal awal sampel tidak valid.';
					return $response;
				}
				if(!$dateAkhirSample || $dateAkhirSample->format('d-m-Y H:i') !== $tanggalAkhirSample) {
					$response['msg'] = 'Tanggal akhir sampel tidak valid.';
					return $response;
				}

				// Validasi tanggal
				if(strtotime($tanggalAwalSample) > strtotime($tanggalAkhirSample)) {
					$response['msg'] = 'Tanggal awal sampel tidak boleh lebih besar dari tanggal akhir.';
					return $response;
				}

				$criteria[] = " tspld.tspld_tgl_ambil BETWEEN to_timestamp('" . $this->db->escape_str($tanggalAwalSample) . "', 'DD-MM-YYYY HH24:MI') AND to_timestamp('" . $this->db->escape_str($tanggalAkhirSample) . "', 'DD-MM-YYYY HH24:MI') ";

			}

			if(!empty($params['tanggalAwalLembarKerja']) && !empty($params['tanggalAkhirLembarKerja'])) {
				$tanggalAwalLembarKerja = $params['tanggalAwalLembarKerja'];
				$tanggalAkhirLembarKerja = $params['tanggalAkhirLembarKerja'];

				// Validasi format tanggal DD-MM-YYYY HH:MM
				if(!preg_match('/^\d{2}-\d{2}-\d{4} \d{2}:\d{2}$/', $tanggalAwalLembarKerja)) {
					$response['msg'] = 'Format tanggal awal lembar kerja harus DD-MM-YYYY HH:MM.';
					return $response;
				}
				if(!preg_match('/^\d{2}-\d{2}-\d{4} \d{2}:\d{2}$/', $tanggalAkhirLembarKerja)) {
					$response['msg'] = 'Format tanggal akhir lembar kerja harus DD-MM-YYYY HH:MM.';
					return $response;
				}

				// Validasi tanggal dan waktu valid
				$dateAwalLembarKerja = DateTime::createFromFormat('d-m-Y H:i', $tanggalAwalLembarKerja);
				$dateAkhirLembarKerja = DateTime::createFromFormat('d-m-Y H:i', $tanggalAkhirLembarKerja);
				if(!$dateAwalLembarKerja || $dateAwalLembarKerja->format('d-m-Y H:i') !== $tanggalAwalLembarKerja) {
					$response['msg'] = 'Tanggal awal lembar kerja tidak valid.';
					return $response;
				}
				if(!$dateAkhirLembarKerja || $dateAkhirLembarKerja->format('d-m-Y H:i') !== $tanggalAkhirLembarKerja) {
					$response['msg'] = 'Tanggal akhir lembar kerja tidak valid.';
					return $response;
				}

				// Validasi tanggal
				if(strtotime($tanggalAwalLembarKerja) > strtotime($tanggalAkhirLembarKerja)) {
					$response['msg'] = 'Tanggal awal lembar kerja tidak boleh lebih besar dari tanggal akhir.';
					return $response;
				}

				$criteria[] = " tcu.tcu_tgl_crossmatch BETWEEN to_timestamp('" . $this->db->escape_str($tanggalAwalLembarKerja) . "', 'DD-MM-YYYY HH24:MI') AND to_timestamp('" . $this->db->escape_str($tanggalAkhirLembarKerja) . "', 'DD-MM-YYYY HH24:MI') ";

			}

			if(!empty($params['nama'])) {
				$nama = $params['nama'];
				$criteria[] = " UPPER(mp.mpas_nama) LIKE '%" . strtoupper($this->db->escape_str($nama)) . "%' ";
			}

			if(!empty($params['tanggalLahir'])) {
				$tanggalLahir = $params['tanggalLahir'];
				$criteria[] = " mp.mpas_tgl_lhr::date = to_timestamp('" . $this->db->escape_str($tanggalLahir) . "', 'DD-MM-YYYY')::date ";
			}

			if(!empty($params['golonganDarah'])) {
				$golonganDarah = $params['golonganDarah'];
				$criteria[] = " rgd_pas.rgd_kode = '" . $this->db->escape_str($golonganDarah) . "' ";
			}

			if(!empty($params['rhesus'])) {
				$rhesus = $params['rhesus'];
				$criteria[] = " tld.tlabudrh_rhesus_konf = '" . $this->db->escape_str($rhesus) . "' ";
			}

			if(!empty($params['jenisKelamin'])) {
				$jenisKelamin = $params['jenisKelamin'];
				$criteria[] = " UPPER(mp.mpas_gender) = '" . strtoupper($this->db->escape_str($jenisKelamin)) . "' ";
			}

			if(!empty($params['usiaAwal']) && !empty($params['usiaAkhir'])) {
				$usiaAwal = $params['usiaAwal'];
				$usiaAkhir = $params['usiaAkhir'];
				$criteria[] = " EXTRACT(YEAR FROM AGE(tld.tlabudrh_tgl_req::date, mp.mpas_tgl_lhr::date)) BETWEEN '" . strtoupper($this->db->escape_str($usiaAwal)) . "' AND '" . strtoupper($this->db->escape_str($usiaAkhir)) . "' ";

			}

			if(!empty($params['jenisPly'])) {
				$jenisPly = $params['jenisPly'];
				$criteria[] = " rjp.rjply_kode = '" . $this->db->escape_str($jenisPly) . "' ";
			}

			if(!empty($params['poliklinik'])) {
				$poliklinik = $params['poliklinik'];
				$criteria[] = " mui_poli.mins_kode LIKE '" . $this->db->escape_str($poliklinik) . "%' ";
			}

			if(!empty($params['subPoliklinik'])) {
				$subPoliklinik = $params['subPoliklinik'];
				$criteria[] = " mui.mins_kode = '" . $this->db->escape_str($subPoliklinik) . "' ";
			}

			if(!empty($params['petugasProses'])) {
				$petugasProses = $params['petugasProses'];
				$criteria[] = " tcu.mst_pegawai_mpg_kode_proses = '" . $this->db->escape_str($petugasProses) . "' ";
			}
		}

		$addWhere = " AND " . implode(" AND ", $criteria);

		$query = $this->db->query("
			select 
				nama_pasien
				,norm
				,nama_gol_darah
				,kode_rhesus
				,nama_rhesus
				,usia
				,gender
				,no_wo
				,no_sample
				,no_lembar_kerja
				,tgl_lembar_kerja
				,nama_jenis_ply
				,nama_poliklinik
				,nama_sub_klinik
				,sum(case when tbl.kode_jenis_darah = '0' then 1 else 0 end) as wb
				,sum(case when tbl.kode_jenis_darah = '1' then 1 else 0 end) as prc
				,sum(case when tbl.kode_jenis_darah = '2' then 1 else 0 end) as tc
				,sum(case when tbl.kode_jenis_darah = '3' then 1 else 0 end) as ffp
				,sum(case when tbl.kode_jenis_darah = '4' then 1 else 0 end) as ahf
				,sum(case when tbl.kode_jenis_darah = '5' then 1 else 0 end) as wrc
				,sum(case when tbl.kode_jenis_darah = '6' then 1 else 0 end) as ta
				,sum(case when tbl.kode_jenis_darah = '7' then 1 else 0 end) as lp
				,sum(case when tbl.kode_jenis_darah = '8' then 1 else 0 end) as pk
				,sum(case when tbl.kode_jenis_darah = '9' then 1 else 0 end) as prc_ldp
				,count(no_wo) as total
				,string_agg(
					tbl.nama_singkat_jenis_darah || ' ' || case
						when tbl.kesimpulan_hasil = '1' then 'compatible'
						when tbl.kesimpulan_hasil = '2' then 'incompatible'
						else ''
					end, '; '
					order by tbl.kode_jenis_darah) as hasil
				,nama_peg_proses
			from (

				select	
					trim(mp.mpas_nama) as nama_pasien
					,mp.mpas_norm as norm
					,rgd_pas.rgd_nama as nama_gol_darah
					,tld.tlabudrh_rhesus_konf as kode_rhesus
					,case 
						when tld.tlabudrh_rhesus_konf = '1' then 'positif'
						when tld.tlabudrh_rhesus_konf = '2' then 'negatif'
						else '-'
					end as nama_rhesus
					,case
						when extract(year from age(tld.tlabudrh_tgl_req::date, mp.mpas_tgl_lhr::date)) <> 0
								then extract(year from age(tld.tlabudrh_tgl_req::date, mp.mpas_tgl_lhr::date)) || ' th ' || extract(month from age(tld.tlabudrh_tgl_req::date, mp.mpas_tgl_lhr::date)) || ' bl ' || extract(day from age(tld.tlabudrh_tgl_req::date, mp.mpas_tgl_lhr::date)) || ' hari '
						when extract(month from age(tld.tlabudrh_tgl_req::date, mp.mpas_tgl_lhr::date)) <> 0
								then extract(month from age(tld.tlabudrh_tgl_req::date, mp.mpas_tgl_lhr::date)) || ' bl ' || extract(day from age(tld.tlabudrh_tgl_req::date, mp.mpas_tgl_lhr::date)) || ' hari '
						else extract(day from age(tld.tlabudrh_tgl_req::date, mp.mpas_tgl_lhr::date)) || ' hari '
					end usia
					,upper(mp.mpas_gender) as gender
					,tld.tlabudrh_no as no_wo
					,dtucru_kode_labu as barcode_kantong_darah
					,tspld.tspld_no_sample as no_sample
					,tcu.tcu_no_crossmatch as no_lembar_kerja
					,to_char(tcu.tcu_tgl_crossmatch, 'dd-mm-yyyy hh24:mi') as tgl_lembar_kerja
					,rjp.rjply_nama as nama_jenis_ply
					,mui_poli.mins_nama as nama_poliklinik
					,mui.mins_nama as nama_sub_klinik
					,tpld.ref_jenis_darah_rjdrh_kode as kode_jenis_darah
					,rjd.rjdrh_nama as nama_jenis_darah
					,rjd.rjdrh_singkatan as nama_singkat_jenis_darah
					,tucru.tucru_hasil as kesimpulan_hasil
					,trim(mpg_proses.mpg_gelar_depan || ' ' || mpg_proses.mpg_nama || case when mpg_proses.mpg_gelar_belakang is not null then ', ' || mpg_proses.mpg_gelar_belakang  else '' end) as nama_peg_proses
				from (
					select min(sub_tld.tlabudrh_id) min_tlabudrh_id, sub_tld.tlabudrh_noreg, sub_tld.tlabudrh_no_wo
					from trans_labu_darah sub_tld
					{$clauseSubTld}
					group by sub_tld.tlabudrh_noreg, sub_tld.tlabudrh_no_wo
				) tld_min
				join trans_labu_darah tld on tld.tlabudrh_id = tld_min.min_tlabudrh_id
				join mst_pasien mp on mp.mpas_norm = tld.tlabudrh_nomr
				join trans_sample_pasien_labu_darah tspld on tspld.trans_labu_drh_tlabudrh_id = tld.tlabudrh_id
					and coalesce(tspld.tspld_isbatal, '0') = '0'
				join trans_kunj_pasien tkp on tkp.tkpas_id = tld.trans_kunj_pasien_tkpas_id
				left join trans_ruang_rawat trr on trr.trrwt_id = tld.trans_ruang_rawat_trrwt_id
				left join mst_ruang msr on msr.mst_unit_inst_mins_kd_ref = trr.mst_ruang_msr_kode
				left join trans_crossmatch_uptd tcu on tcu.trans_labu_drh_tlabudrh_id = tld.tlabudrh_id
				left join trans_uji_cocok_serasi_uptd tucru on tucru.trans_crossmatch_uptd_tcu_id = tcu.tcu_id
					and tucru.tucru_isbatal = '0'
				left join det_tr_uji_cocok_serasi_uptd dtucru on dtucru.tr_uji_cocok_serasi_tucru_id = tucru.tucru_id
				left join trans_penerimaan_labu_darah tpld on dtucru.dtucru_kode_labu = tpld.tpld_kode_labu
				left join ref_jenis_darah rjd on rjd.rjdrh_kode = tpld.ref_jenis_darah_rjdrh_kode
				left join ref_goldar rgd_pas on rgd_pas.rgd_kode = tld.ref_goldar_rgd_kode_konf
				left join ref_jenis_pelayanan rjp on rjp.rjply_kode = tkp.ref_jenis_pelayanan_rjply_kode
				left join mst_ruang mr on mr.msr_kode = trr.mst_ruang_msr_kode
				left join mst_unit_instalasi mui_poli on mui_poli.mins_kode = substr(
					(case 
						when trr.trrwt_id is not null
							then mr.mst_unit_inst_mins_kd_ref
						else tkp.mst_unit_instalasi_mins_kode
					end), 1, 4)
				left join mst_unit_instalasi mui on mui.mins_kode = (
					case 
						when trr.trrwt_id is not null
							then mr.mst_unit_inst_mins_kd_ref
						else tkp.mst_unit_instalasi_mins_kode
					end)
				left join mst_pegawai mpg_proses on mpg_proses.mpg_kode = tcu.mst_pegawai_mpg_kode_proses
				--left join det_trans_labu_darah dtld on tld.tlabudrh_id = dtld.trans_labu_darah_tlabudrh_id
				--	and dtucru.dtucru_kode_labu = dtld.dtlabudrh_kode_labu
				where tucru.tucru_isbatal = '0'
					and dtucru.dtucru_jenis_baca = '2'
				--	and nvl(dtld.dtlabudrh_is_batal, 0) = 0
					{$addWhere}
				group by 
					mp.mpas_nama
					,mp.mpas_norm
					,rgd_pas.rgd_nama
					,tld.tlabudrh_rhesus_konf
					,tld.tlabudrh_tgl_req
					,mp.mpas_tgl_lhr
					,mp.mpas_gender
					,tld.tlabudrh_no
					,dtucru_kode_labu
					,tspld.tspld_no_sample
					,tcu.tcu_no_crossmatch
					,tcu.tcu_tgl_crossmatch
					,rjp.rjply_nama
					,mui_poli.mins_nama
					,mui.mins_nama
					,tpld.ref_jenis_darah_rjdrh_kode
					,rjd.rjdrh_nama
					,rjd.rjdrh_singkatan
					,tucru.tucru_hasil
					,mpg_proses.mpg_nama
					,mpg_proses.mpg_gelar_depan
					,mpg_proses.mpg_gelar_belakang

			) tbl
			group by 
				nama_pasien
				,norm
				,nama_gol_darah
				,kode_rhesus
				,nama_rhesus
				,usia
				,gender
				,no_wo
				,no_sample
				,no_lembar_kerja
				,tgl_lembar_kerja
				,nama_jenis_ply
				,nama_poliklinik
				,nama_sub_klinik
				,nama_peg_proses
			order by nama_pasien asc, tgl_lembar_kerja asc
		");

		$result = array();
		$data = $query->result_array();
		$defHasilUji = array(
			1 => 'compatible',
			2 => 'incompatible',
		);

		foreach ($data as $key => $value) {
			$temp = $value;
			// contoh data ['HASIL' => 'PRC Compatible; TC Compatible; TC Incompatible; TC Compatible; FFP Compatible; FFP Compatible; FFP Compatible'],
			// Ringkasan hasil ringkas: 'PRC Compatible; TC Compatible; FFP Compatible;
			if (!empty($value['HASIL'])) {
				$hasilArr = explode(';', $value['HASIL']);
				$ringkas = [];
				foreach ($hasilArr as $item) {
					$item = trim($item);
					if ($item === '') continue;
					$parts = explode(' ', $item, 2);
					if (count($parts) < 2) continue;
					$jenis = trim($parts[0]);
					$hasil = trim($parts[1]);
					if (!isset($ringkas[$jenis])) $ringkas[$jenis] = [];
					$ringkas[$jenis][] = $hasil;
				}
				$hasil_ringkas = [];
				$flag_hasil = [];
				foreach ($ringkas as $jenis => $hasilList) {
					$counts = array_count_values($hasilList);
					arsort($counts);
					$hasil_terbanyak = key($counts);
					$hasil_ringkas[] = $jenis . ' ' . $hasil_terbanyak;
					$flag_hasil[] = $hasil_terbanyak;

					// Jadikan semua nilai flag_hasil lowercase
					$flag_hasil = array_map('strtolower', $flag_hasil);

					if(!empty($params['hasilCrossMatch']) && !in_array(strtolower($defHasilUji[$params['hasilCrossMatch']]), $flag_hasil)) {
						// Jika hasil tidak sesuai dengan filter yang diberikan
						continue 2; // Skip ke iterasi $data => $value berikutnya
					}
				}
				$temp['HASIL_RINGKAS'] = implode('; ', $hasil_ringkas);
			} else {
				$temp['HASIL_RINGKAS'] = '-';
			} 

			$result[] = $temp;
		}

		return $result;
	}

	public function dbGetJenisPelayanan() {
		/*
		 * Get semua pelayanan
		 */
		$this->db->select('mins_kode, mins_nama');
		$this->db->from('mst_unit_instalasi');
		$this->db->where('mins_parent', '0');
		$this->db->where('mins_isaktif', '1');
		$this->db->order_by('mins_nama', 'ASC');
		$query = $this->db->get();
		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return NULL;
		}
	}

	public function dbGetSubPoliklinik($key = '') {
		$this->db->select('mins_kode, mins_nama, mins_label, mins_deskripsi, mins_resetno, mins_resetkwi, mins_parent, mins_level');
		$this->db->from('mst_unit_instalasi');
		$this->db->order_by("mins_nama", "asc");
		$this->db->where('mins_parent', $key);
		$data = $this->db->get();
		return $data;
	}
	
	public function dbGetRuangRawat($key = '') {
		$this->db->select('mins_kode, mins_nama, mins_label, mins_deskripsi, mins_resetno, mins_resetkwi, mins_parent, mins_level');
		$this->db->from('mst_unit_instalasi');
		$this->db->order_by("mins_nama", "asc");
		$this->db->where('mins_parent', $key);
		$this->db->where('mins_level', '3');
		$data = $this->db->get();
		return $data;
	}

}


/*
 * End of file Laporan_uji_pra_transfusi_model.php
 * Location: /application/modules/uptd/models/
 */