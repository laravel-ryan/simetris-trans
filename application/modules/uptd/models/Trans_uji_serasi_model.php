<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Trans_uji_serasi_model extends MY_Model {

	public function __construct() {
		parent::__construct();
	}

	public function dbGetSampleTableHeader($jenisKategori) {
		$sql = '
			SELECT 	RKUSU.RKUSU_KODE "kodeKategori"
					,RKUSU.RKUSU_NAMA "namaKategori"
					,RKUSU.RKUSU_URUTAN "noUrutKategori"
					,RUGDU.RUGDU_KODE "kodeUjiSampel"
					,RUGDU.RUGDU_UJI_SAMPLE_1 "namaUjiSampel1"
					,RUGDU.RUGDU_UJI_SAMPLE_2 "namaUjiSampel2"
					,RUGDU.RUGDU_URUTAN "noUrutUjiSampel"

			FROM REF_KATEGORI_UJI_SAMPLE_UPTD RKUSU
			JOIN REF_UJI_GOLONGAN_DARAH_UPTD RUGDU ON RUGDU.REF_KAT_UJI_SAMPL_RKUSU_KODE = RKUSU.RKUSU_KODE AND RUGDU.RUGDU_ISAKTIF = \'1\'
			WHERE 	RKUSU.RKUSU_ISAKTIF = \'1\'
				AND RUGDU.RUGDU_ISAKTIF = \'1\'
				AND RKUSU.RKUSU_JENIS = \'' . $jenisKategori . '\'
			ORDER BY RKUSU.RKUSU_URUTAN
				,RUGDU.RUGDU_URUTAN
		';

		$query = $this->db->query($sql);

		return $query;
	}

	public function dbGetPoliklinik($params = array()) {
		$key = $params['key'];
		$level = $params['level'];

		$sql = '
			SELECT  MINS_KODE "id"
				,MINS_NAMA "text"
			FROM MST_UNIT_INSTALASI MUI
			WHERE   MINS_ISAKTIF = \'1\'
				AND MINS_LEVEL = \'' . $level . '\'
				AND MINS_PARENT = \'' . $key . '\'
			ORDER BY MINS_NAMA ASC
		';

		$query = $this->db->query($sql);

		return $query;
	}

	public function dbCariPasienUjiSerasi($params = array()) {
		$where = array();
		$whereSubTld = array();

		if (!empty($params['cbCariTglReg']) && !empty($params['tanggalAwal']) && !empty($params['tanggalAkhir'])) {

			$tanggalAwal = $params['tanggalAwal'];
			$tanggalAkhir = $params['tanggalAkhir'];
			$where[] = "DATE_TRUNC('day', TKP.TKPAS_TGL_REG) BETWEEN TO_DATE('$tanggalAwal', 'DD-MM-YYYY') AND TO_DATE('$tanggalAkhir', 'DD-MM-YYYY')";
			$whereSubTld[] = "DATE_TRUNC('day', SUB_TKP.TKPAS_TGL_REG) BETWEEN TO_DATE('$tanggalAwal', 'DD-MM-YYYY') AND TO_DATE('$tanggalAkhir', 'DD-MM-YYYY')";
		}
		if (!empty($params['cbCariNoRm']) && !empty($params['noRm'])) {

			$noRm = str_replace('.', '', $params['noRm']);
			$where[] = "mp.mpas_norm = LPAD('$noRm', 8, '0')";
			$whereSubTld[] = "sub_tkp.tkpas_nomr = LPAD('$noRm', 8 ,'0')";
		}
		if (!empty($params['cbCariNoReg']) && !empty($params['noReg'])) {

			$noReg = $params['noReg'];
			$where[] = "tld.tlabudrh_noreg = '$noReg'";
			$whereSubTld[] = "sub_tkp.tkpas_noreg = '$noReg'";
		}
		if (!empty($params['cbCariNama']) && !empty($params['nama'])) {

			$nama = $params['nama'];
			$where[] = "LOWER(mp.mpas_nama) LIKE LOWER('%$nama%')";
			$whereSubTld[] = "LOWER(sub_mp.mpas_nama) LIKE LOWER('%$nama%')";
		}
		if (!empty($params['cbCariJenisPelayanan']) && !empty($params['jenisPelayanan'])) {

			$jenisPelayanan = $params['jenisPelayanan'];
			$where[] = "tkp.ref_jenis_pelayanan_rjply_kode = '$jenisPelayanan'";
			$whereSubTld[] = "sub_tkp.ref_jenis_pelayanan_rjply_kode = '$jenisPelayanan'";
		}
		if (!empty($params['cbCariPoliklinik']) && !empty($params['poliklinik'])) {

			$poliklinik = $params['poliklinik'];
			$where[] = "substr(coalesce(trr.mst_ruang_msr_kode, tkp.mst_unit_instalasi_mins_kode), 1, 4) = '$poliklinik'";
		}
		if (!empty($params['cbCariSubPoliklinik']) && !empty($params['subPoliklinik'])) {

			$subPoliklinik = $params['subPoliklinik'];
			$where[] = "coalesce(trr.mst_ruang_msr_kode, tkp.mst_unit_instalasi_mins_kode) = '$subPoliklinik'";
		}
		if (!empty($params['cbCariNoSpkd']) && !empty($params['noSpkd'])) {

			$noSpkd = $params['noSpkd'];
			$where[] = "LOWER(tld.tlabudrh_no) LIKE LOWER('%$noSpkd%')";
			$whereSubTld[] = "LOWER(sub_tld.tlabudrh_no) LIKE LOWER('%$noSpkd%')";
		}

		$clause = '';
		$clauseSubTld = '';

		if (count($where)) {
			$clause = 'AND ' . implode(' AND ', $where);
			$clauseSubTld = count($whereSubTld) ? 'WHERE ' . implode(' AND ', $whereSubTld) : '';


			$sql = "
				select	tkp.tkpas_id \"tkpasId\"
					,to_char(tkp.tkpas_tgl_reg, 'DD-MM-YYYY') \"tanggalReg\"
					,to_char(tkp.tkpas_tgl_reg, 'YYYY-MM-DD HH24:MI:SS') \"sortTanggalReg\"
					,tld.tlabudrh_nomr \"noRm\"
					,tld.tlabudrh_noreg \"noReg\"
					,initcap(mp.mpas_nama) \"nama\"
					,mp.mpas_gender \"jenisKelamin\"
					,to_char(mp.mpas_tgl_lhr, 'DD-MM-YYYY') \"tanggalLahir\"
					,to_char(mp.mpas_tgl_lhr, 'YYYY-MM-DD') \"sortTanggalLahir\"
					,mp.mpas_tmp_lhr  \"tempatLahir\"
					,age(now(), mp.mpas_tgl_lhr) as \"umur\"
					,rgd.rgd_kode \"golonganDarahKode\"
					,rgd.rgd_nama \"golonganDarahNama\"
					,coalesce(tld.tlabudrh_rhesus_konf, tld.tlabudrh_rhesus) \"rhesus\"
					,case 
						when coalesce(tld.tlabudrh_rhesus_konf, tld.tlabudrh_rhesus) = '1' then 'Positif (+)'
						when coalesce(tld.tlabudrh_rhesus_konf, tld.tlabudrh_rhesus) = '2' then 'Negatif (-)'
						else ''
					end \"namaRhesus\"
					,coalesce(trr.mst_ruang_msr_kode, tkp.mst_unit_instalasi_mins_kode) \"subPolklinikKode\"
					,(
						select sub_mui.mins_nama
						from mst_unit_instalasi sub_mui
						where sub_mui.mins_kode = tkp.ref_jenis_pelayanan_rjply_kode
					) \"jenisPelayananNama\"
					,(
						select sub_mui.mins_nama
						from mst_unit_instalasi sub_mui
						where sub_mui.mins_kode = substr(coalesce(trr.mst_ruang_msr_kode, tkp.mst_unit_instalasi_mins_kode), 1, 4)
					) \"poliklinikNama\"
					,(
						select sub_mui.mins_nama
						from mst_unit_instalasi sub_mui
						where sub_mui.mins_kode = coalesce(trr.mst_ruang_msr_kode, tkp.mst_unit_instalasi_mins_kode)
					) \"subPoliklinikNama\"
					,tspld.tspld_no_sample \"noSampel\"
					,tspld.tspld_status_verif \"statusSampel\"
					,tld.tlabudrh_id \"idWo\"
					,tspld.tspld_id \"idWoSampel\"
					/** \"1\"=On Proses, \"2\"=Ditolak,\"0\"=Work Order, \"3\"=Selesai **/
					,(case 
						when tld.tlabudrh_status_verif  = '0' then 'Order'
						when tld.tlabudrh_status_verif  = '1' then 'Sedang Diproses'
						when tld.tlabudrh_status_verif  = '3' then 'Selesai'
						else 'Ditolak'
					end) \"statusWoNama\"
					,tld.tlabudrh_jumlah_permintaan \"jumlahPermintaan\"
					--,rjd.rjdrh_nama \"jenisDarahNama\"
					,tld.tlabudrh_no \"noPermintaanKomponen\"
					,tld.tlabudrh_is_cito \"statusCito\"
					,case 
						when tld.tlabudrh_is_cito = '2' then '1'
						else '0'
					end \"isCitoTanpaCrossmatch\"
				from (
					select min(sub_tld.tlabudrh_id) min_tlabudrh_id, sub_tld.tlabudrh_noreg, sub_tld.tlabudrh_no_wo
					from trans_labu_darah sub_tld
					join trans_kunj_pasien sub_tkp on sub_tkp.tkpas_id = sub_tld.trans_kunj_pasien_tkpas_id
					join mst_pasien sub_mp on sub_mp.mpas_norm = sub_tkp.tkpas_nomr
					$clauseSubTld
					group by sub_tld.tlabudrh_noreg, sub_tld.tlabudrh_no_wo
				) tld_min
				join trans_labu_darah tld on tld.tlabudrh_id = tld_min.min_tlabudrh_id
				join mst_pasien mp on mp.mpas_norm = tld.tlabudrh_nomr
				left join ref_goldar rgd on rgd.rgd_kode = coalesce(tld.ref_goldar_rgd_kode_konf, tld.ref_goldar_rgd_kode)
				join trans_kunj_pasien tkp on tkp.tkpas_id = tld.trans_kunj_pasien_tkpas_id
				left join trans_ruang_rawat trr on trr.trrwt_id = tld.trans_ruang_rawat_trrwt_id
				left join mst_ruang msr on msr.mst_unit_inst_mins_kd_ref = trr.mst_ruang_msr_kode
				inner join (
					select 	row_number()
						over (partition by sub_tspld.trans_labu_drh_tlabudrh_id order by sub_tspld.tspld_id desc) as rn
							,sub_tspld.* 
					from trans_sample_pasien_labu_darah sub_tspld
					where coalesce(sub_tspld.tspld_status_verif, '0') in ('0', '1') /** work order, on process **/
						and coalesce(sub_tspld.tspld_isbatal, '0') = '0'

				) tspld on tspld.trans_labu_drh_tlabudrh_id = tld.tlabudrh_id --and tspld.rn = '1'
				--left join trans_penerimaan_labu_darah tpld on tspld.tspld_no_sample = tpld.tpld_kode_labu
				--left join ref_jenis_darah rjd on rjd.rjdrh_kode = tpld.ref_jenis_darah_rjdrh_kode
				--left join trans_sample_pasien_labu_darah tspld on tspld.trans_labu_drh_tlabudrh_id = tld.tlabudrh_id
				where   tld.tlabudrh_status_verif in ('0', '1') /** work order, on process **/
					and coalesce(tld.tlabudrh_isbatal, '0') = '0'
			";

			$sql .= $clause;
			$sql .= ' order by tkp.tkpas_tgl_reg, tspld.tspld_id desc';
			$query = $this->db->query($sql);
			return $query;
		} else {
			return FALSE;
		}
	}

	public function dbCariLembarKerjaUjiSerasi($params = array()) {
		$where = array();
		$whereSubTld = array();

		if (!empty($params['cbCariTglLembarKerja']) && !empty($params['tanggalAwalLembarKerja']) && !empty($params['tanggalAkhirLembarKerja'])) {

			$tanggalAwal = $params['tanggalAwalLembarKerja'];
			$tanggalAkhir = $params['tanggalAkhirLembarKerja'];
			$where[] = "tcu.tcu_tgl_crossmatch BETWEEN TO_DATE('$tanggalAwal', 'DD-MM-YYYY HH24:MI') AND TO_DATE('$tanggalAkhir' || ':59', 'DD-MM-YYYY HH24:MI:SS')";
		}
		if (!empty($params['cbCariTglReg']) && !empty($params['tanggalAwalReg']) && !empty($params['tanggalAkhirReg'])) {

			$tanggalAwal = $params['tanggalAwalReg'];
			$tanggalAkhir = $params['tanggalAkhirReg'];
			$where[] = "tkp.tkpas_tgl_reg BETWEEN TO_DATE('$tanggalAwal', 'DD-MM-YYYY') AND TO_DATE('$tanggalAkhir', 'DD-MM-YYYY')";
			$whereSubTld[] = "sub_tkp.tkpas_tgl_reg BETWEEN TO_DATE('$tanggalAwal', 'DD-MM-YYYY') AND TO_DATE('$tanggalAkhir', 'DD-MM-YYYY')";
		}
		if (!empty($params['cbCariNoRm']) && !empty($params['noRm'])) {

			$noRm = str_replace('.', '', $params['noRm']);
			$where[] = "mp.mpas_norm = LPAD('$noRm', 8 ,'0')";
			$whereSubTld[] = "sub_tkp.tkpas_nomr = LPAD('$noRm', 8 ,'0')";
		}
		if (!empty($params['cbCariNoReg']) && !empty($params['noReg'])) {

			$noReg = $params['noReg'];
			$where[] = "tld.tlabudrh_noreg = '$noReg'";
			$whereSubTld[] = "sub_tkp.tkpas_noreg = '$noReg'";
		}
		if (!empty($params['cbCariNama']) && !empty($params['nama'])) {

			$nama = $params['nama'];
			$where[] = "LOWER(mp.mpas_nama) LIKE LOWER('%$nama%')";
			$whereSubTld[] = "LOWER(sub_mp.mpas_nama) LIKE LOWER('%$nama%')";
		}
		if (!empty($params['cbCariJenisPelayanan']) && !empty($params['jenisPelayanan'])) {

			$jenisPelayanan = $params['jenisPelayanan'];
			$where[] = "tkp.ref_jenis_pelayanan_rjply_kode = '$jenisPelayanan'";
			$whereSubTld[] = "sub_tkp.ref_jenis_pelayanan_rjply_kode = '$jenisPelayanan'";
		}
		if (!empty($params['cbCariPoliklinik']) && !empty($params['poliklinik'])) {

			$poliklinik = $params['poliklinik'];
			$where[] = "substr(coalesce(trr.mst_ruang_msr_kode, tkp.mst_unit_instalasi_mins_kode), 1, 4) = '$poliklinik'";
		}
		if (!empty($params['cbCariSubPoliklinik']) && !empty($params['subPoliklinik'])) {

			$subPoliklinik = $params['subPoliklinik'];
			$where[] = "coalesce(trr.mst_ruang_msr_kode, tkp.mst_unit_instalasi_mins_kode) = '$subPoliklinik'";
		}

		$addJoinBarcodeKantongDarah = '';
		if (!empty($params['cbCariBarcodeKantongDarah']) && !empty($params['barcodeKantongDarah'])) {
			$barcodeKantongDarah = $params['barcodeKantongDarah'];
			$addJoinBarcodeKantongDarah = "
				join trans_uji_cocok_serasi_uptd tucsu on tucsu.trans_crossmatch_uptd_tcu_id = tcu.tcu_id
				join det_tr_uji_cocok_serasi_uptd dtucsu on dtucsu.tr_uji_cocok_serasi_tucru_id = tucsu.tucru_id
					AND dtucsu.dtuc_ru_kode_labu = '$barcodeKantongDarah'
			";
		}

		$clause = '';
		$clauseSubTld = '';

		if (count($where)) {
			$clause = 'AND ' . implode(' AND ', $where);
			$clauseSubTld = count($whereSubTld) ? 'WHERE ' . implode(' AND ', $whereSubTld) : '';


						$sql = <<<SQL
							SELECT DISTINCT	tkp.tkpas_id "tkpasId"
								,to_char(tkp.tkpas_tgl_reg, 'DD-MM-YYYY') "tanggalReg"
								,to_char(tkp.tkpas_tgl_reg, 'YYYY-MM-DD HH24:MI:SS') "sortTanggalReg"
								,tld.tlabudrh_nomr "noRm"
								,tld.tlabudrh_noreg "noReg"
								,initcap(mp.mpas_nama) "nama"
								,mp.mpas_gender "jenisKelamin"
								,to_char(mp.mpas_tgl_lhr, 'DD-MM-YYYY') "tanggalLahir"
								,to_char(mp.mpas_tgl_lhr, 'YYYY-MM-DD') "sortTanggalLahir"
								,age(now(), mp.mpas_tgl_lhr) AS "umur"
								,mp.mpas_tmp_lhr  "tempatLahir"
								,rgd.rgd_kode "golonganDarahKode"
								,rgd.rgd_nama "golonganDarahNama"
								,coalesce(tld.tlabudrh_rhesus_konf, tld.tlabudrh_rhesus) "rhesus"
								,case
									when coalesce(tld.tlabudrh_rhesus_konf, tld.tlabudrh_rhesus) = '1' then 'Positif (+)'
									when coalesce(tld.tlabudrh_rhesus_konf, tld.tlabudrh_rhesus) = '2' then 'Negatif (-)'
									else ''
								end "namaRhesus"
								,coalesce(trr.mst_ruang_msr_kode, tkp.mst_unit_instalasi_mins_kode) "subPolklinikKode"
								,(
									select sub_mui.mins_nama
									from mst_unit_instalasi sub_mui
									where sub_mui.mins_kode = tkp.ref_jenis_pelayanan_rjply_kode
								) "jenisPelayananNama"
								,(
									select sub_mui.mins_nama
									from mst_unit_instalasi sub_mui
									where sub_mui.mins_kode = substr(coalesce(trr.mst_ruang_msr_kode, tkp.mst_unit_instalasi_mins_kode), 1, 4)
								) "poliklinikNama"
								,(
									select sub_mui.mins_nama
									from mst_unit_instalasi sub_mui
									where sub_mui.mins_kode = coalesce(trr.mst_ruang_msr_kode, tkp.mst_unit_instalasi_mins_kode)
								) "subPoliklinikNama"
								,tspld.tspld_no_sample "noSampel"
								,tspld.tspld_status_verif "statusSampel"
								,tld.tlabudrh_id "idWo"
								,tspld.tspld_id "idWoSampel"
								/** "1"=On Proses, "2"=Ditolak,"0"=Work Order, "3"=Selesai **/
								,(case 
									when tld.tlabudrh_status_verif  = '0' then 'Order'
									when tld.tlabudrh_status_verif  = '1' then 'Sedang Diproses'
									when tld.tlabudrh_status_verif  = '3' then 'Selesai'
									else 'Ditolak'
								end) "statusWoNama"
								,tld.tlabudrh_jumlah_permintaan "jumlahPermintaan"
								,tcu.tcu_id "trIdCrossMatch"
								,tcu.tcu_no_crossmatch "noCrossMatch"
								,tld.tlabudrh_no "noPermintaanKomponen"
								,tcu.mst_pegawai_mpg_kode_proses "petugasPemeriksaKode"
								,tcu.tcu_nama_pegawai_proses "petugasPemeriksaNama"
								,tcu.mst_pegawai_mpg_kode_verif "petugasPengecekKode"
								,tcu.tcu_nama_pegawai_verif "petugasPengecekNama"
								,tcu.mst_pegawai_mpg_kode_pj "penanggungJawabKode"
								,tcu.tcu_nama_pegawai_pj "penanggungJawabNama"
								,tld.tlabudrh_is_cito "statusCito"
								,case 
									when tld.tlabudrh_is_cito = '2' then '1'
									else '0'
								end "isCitoTanpaCrossmatch"
							from (
								select min(sub_tld.tlabudrh_id) min_tlabudrh_id, sub_tld.tlabudrh_noreg, sub_tld.tlabudrh_no_wo
								from trans_labu_darah sub_tld
								join trans_kunj_pasien sub_tkp on sub_tkp.tkpas_id = sub_tld.trans_kunj_pasien_tkpas_id
								join mst_pasien sub_mp on sub_mp.mpas_norm = sub_tkp.tkpas_nomr
								{$clauseSubTld}
								group by sub_tld.tlabudrh_noreg, sub_tld.tlabudrh_no_wo
							) tld_min 
							join trans_labu_darah tld on tld.tlabudrh_id = tld_min.min_tlabudrh_id
							join mst_pasien mp on mp.mpas_norm = tld.tlabudrh_nomr
							left join ref_goldar rgd on rgd.rgd_kode = coalesce(tld.ref_goldar_rgd_kode_konf, tld.ref_goldar_rgd_kode)
							join trans_kunj_pasien tkp on tkp.tkpas_id = tld.trans_kunj_pasien_tkpas_id
							left join trans_ruang_rawat trr on trr.trrwt_id = tld.trans_ruang_rawat_trrwt_id
							left join mst_ruang msr on msr.mst_unit_inst_mins_kd_ref = trr.mst_ruang_msr_kode
							inner join (
								select 	row_number()
									over (partition by sub_tspld.trans_labu_drh_tlabudrh_id order by sub_tspld.tspld_id desc) as rn
										,sub_tspld.* 
								from trans_sample_pasien_labu_darah sub_tspld
								where nvl(sub_tspld.tspld_status_verif, '0') in ('0', '1') /** work order, on process **/
									and nvl(sub_tspld.tspld_isbatal, '0') = '0'
			
							) tspld on tspld.trans_labu_drh_tlabudrh_id = tld.tlabudrh_id --AND TSPLD.RN = '1'
							--left join trans_sample_pasien_labu_darah tspld on tspld.trans_labu_drh_tlabudrh_id = tld.tlabudrh_id
							join trans_crossmatch_uptd tcu on tcu.tr_smpl_pas_labu_drh_tspld_id = tspld.tspld_id
							{$addJoinBarcodeKantongDarah}
							where   tld.tlabudrh_status_verif in ('0', '1') /** work order, on process **/
								and nvl(tld.tlabudrh_isbatal, '0') = '0'
			SQL;

			$sql .= $clause;
			// $sql .= ' ORDER BY TKP.TKPAS_TGL_REG, TSPLD.TSPLD_ID DESC';
			$sql .= ' ORDER BY "sortTanggalReg", "idWoSampel" DESC';

			$query = $this->db->query($sql);

			return $query;
		} else {
			return FALSE;
		}
	}

	public function dbGetDataGradeUjiSerasi() {
		$query = $this->db->query('
			select rgus.rgus_kode "id"
					, rgus.rgus_nama "text"
			from ref_grade_uji_serasi rgus
			where rgus.rgus_isaktif = \'1\'
			order by rgus.rgus_urutan
		');

		return $query;
	}

	public function dbGetDataGradeUjiGolDarah() {
		$query = $this->db->query('
			select rgugd.rgugd_kode "id"
					, rgugd.rgugd_nama "text"
			from ref_grade_uji_golongan_darah rgugd
			where rgugd.rgugd_isaktif = \'1\'
			order by rgugd.rgugd_urutan                    
		');

		return $query;
	}

	public function dbSimpanUjiGolDarah($data = array()) {
		$this->db->trans_begin();

		$cmd = array(
			'status' => FALSE,
			'msg' => ''
		);

		if(empty($data['frmPetugasUji']['penanggungJawab'])) {
			$cmd['msg'] = 'Data penanggung jawab belum dipilih. Proses simpan tidak dapat dilanjutkan.';
			return $cmd;
		}

		$infoDataPasien = $data['frmInfoDataPasien'];
		$aksi = $infoDataPasien['aksi'];
		$trIdCrossMatch = $infoDataPasien['trIdCrossMatch'];
		$noCrossMatch = $infoDataPasien['noCrossMatch'];

		$fieldKesimpulanRhesus = !empty($data['frmUjiGolDarah']['fieldKesimpulanRhesus']) ? $data['frmUjiGolDarah']['fieldKesimpulanRhesus'] : array();
		$fieldKesimpulanUjiSerasi = !empty($data['frmUjiSerasi']['fieldKesimpulanHasil']) ? $data['frmUjiSerasi']['fieldKesimpulanHasil'] : array();
		$countRowSampelDarah = count($data['frmUjiGolDarah']['fieldSampelKantong']);
		
		if ($aksi == 'create') {
			$barcodeKantongDarahTerpakai = '';
			foreach ($data['frmUjiGolDarah']['fieldSampelKantong'] as $index => $row) {
				if (!empty($row)) {
					$params['barcodeKantongDarah'] = $row;
					$getBarcodeFromUjiGolonganDarah = $this->dbGetBarcodeKantongUjiGolonganDarah($params);
					// cek barcodeKantongDarahTerpakai
					if ($getBarcodeFromUjiGolonganDarah->num_rows() > 0) {
						// sudah terpakai
						$barcodeKantongDarahTerpakai = $row;
						break;
					}
				} else {
					$cmd['msg'] = "Terdapat <i>barcode</i> sampel darah yang kosong. Proses simpan tidak dapat dilanjutkan.";

					return $cmd;
				}
				
				if(empty($fieldKesimpulanRhesus[$index])) {
					$cmd['msg'] = "Kesimpulan <i>rhesus</i> darah pada baris ke-" . ($index+1) . " <b>uji golongan darah</b> belum dipilih. Mohon lengkapi isian untuk dapat melanjutkan proses simpan.";

					return $cmd;
				}
				// cek baris uji serasi (baris uji serasi selalu lebih sedikit 1 baris daripada uji golongan darah)
				if($index < ($countRowSampelDarah-1)) {
					if(empty($fieldKesimpulanUjiSerasi[$index])) {
						$cmd['msg'] = "Kesimpulan <b><i>Compatible/Incompatible</i></b> darah pada baris ke-" . ($index+1) . " <b>uji serasi darah</b> belum dipilih. Mohon lengkapi isian untuk dapat melanjutkan proses simpan.";

						return $cmd;
					}					
				}
			}

			// cek barcodeKantongDarahTerpakai
			if (!empty($barcodeKantongDarahTerpakai)) {
				// sudah terpakai
				$cmd['msg'] = "Kantong darah <b> $barcodeKantongDarahTerpakai </b> sudah digunakan untuk transaksi pada lembar kerja yang lain. Silakan gunakan kantong lain untuk melanjutkan simpan transaksi baru.";
			} else {
				// belum terpakai
				$cmd = $this->insertCrossMatch($data);
				$cmd['msg'] = "Data uji cocok serasi berhasil disimpan.";
				$cmd['status'] = TRUE;
			}
		} else if ($aksi == 'update' && !empty($trIdCrossMatch) && !empty($noCrossMatch)) {
			$barcodeKantongDarahTerpakai = '';
			foreach ($data['frmUjiGolDarah']['fieldSampelKantong'] as $index => $row) {
				if (!empty($row)) {
					$params['barcodeKantongDarah'] = $row;
					$getBarcodeFromUjiGolonganDarah = $this->dbGetBarcodeKantongUjiGolonganDarah($params);
					// cek barcodeKantongDarahTerpakai
					if ($getBarcodeFromUjiGolonganDarah->num_rows() > 0) {
						if ($trIdCrossMatch != $getBarcodeFromUjiGolonganDarah->row()->TCU_ID) {
							// sudah terpakai pada transaksi lain
							$barcodeKantongDarahTerpakai = $row;
							break;
						}
					}
				} else {
					$cmd['msg'] = "Terdapat <i>barcode</i> sampel darah yang kosong. Proses simpan tidak dapat dilanjutkan.";

					return $cmd;
				}
				
				if(empty($fieldKesimpulanRhesus[$index])) {
					$cmd['msg'] = "Kesimpulan <i>rhesus</i> darah pada baris ke-" . ($index+1) . " <b>uji golongan darah</b> belum dipilih. Mohon lengkapi isian untuk dapat melanjutkan proses simpan.";

					return $cmd;
				}
				// cek baris uji serasi (baris uji serasi selalu lebih sedikit 1 baris daripada uji golongan darah)
				if($index < ($countRowSampelDarah-1)) {
					if(empty($fieldKesimpulanUjiSerasi[$index])) {
						$cmd['msg'] = "Kesimpulan <b><i>Compatible/Incompatible</i></b> darah pada baris ke-" . ($index+1) . " <b>uji serasi darah</b> belum dipilih. Mohon lengkapi isian untuk dapat melanjutkan proses simpan.";

						return $cmd;
					}					
				}				
			}

			// cek barcodeKantongDarahTerpakai
			if (!empty($barcodeKantongDarahTerpakai)) {
				$cmd['msg'] = "Kantong darah <b> $barcodeKantongDarahTerpakai </b> sudah digunakan untuk transaksi pada lembar kerja yang lain. Silakan gunakan kantong lain untuk melanjutkan simpan transaksi lembar kerja.";
			} else {
				// belum terpakai
				$cmd = $this->updateCrossMatch($data);
				$cmd['msg'] = "Data uji cocok serasi berhasil diperbaharui.";
				$cmd['status'] = TRUE;
			}
		}

		if ($this->db->trans_status() == TRUE) {
			$this->db->trans_commit();
		} else {
			$this->db->trans_rollback();
		}

		return $cmd;
	}

	public function insertCrossMatch($data = array()) {
		// info data pasien
		$infoDataPasien = $data['frmInfoDataPasien'];
		$idWo = $infoDataPasien['idWo'];
		$idWoSampel = $infoDataPasien['idWoSampel'];
		$noSampel = $infoDataPasien['noSampel'];
		$tkpasId = $infoDataPasien['tkpasId'];
		$noReg = $infoDataPasien['noReg'];
		$noRm = $infoDataPasien['noRm'];
		$idPenerimaDarah = $infoDataPasien['idPenerimaDarah'];
		$userId = $this->session->userdata('userid');
		$frmPetugasUji = $data['frmPetugasUji'];

		/*
		 * TRANS_LABU_DARAH -> update status verif ke SEDANG DIPROSES
		 */
		$transLabuDarah = $this->db->query("
				select tld.tlabudrh_id
				from trans_labu_darah tld
				where tld.tlabudrh_no_wo = (
					select sub_tld.tlabudrh_no_wo
					from trans_labu_darah sub_tld
					where sub_tld.tlabudrh_id = '$idWo'
					)
					and coalesce(tlabudrh_isbatal, '0') = '0'
			");

		// update semua komponen darah dalam WO terkait, pada TRANS_LABU_DARAH
		foreach ($transLabuDarah->result() as $row) {
			$tldId = $row->tlabudrh_id;
			$this->db->query("UPDATE trans_labu_darah SET tlabudrh_status_verif = '1', tlabudrh_lastupdate = NOW() WHERE tlabudrh_id = '$tldId'");
		}

		/*
		 * TRANS_SAMPLE_PASIEN_LABU_DARAH -> update status verif "1"=On Proses
		 */
		$this->db->query("UPDATE trans_sample_pasien_labu_darah SET tspld_status_verif = '1', tspld_lastupdate = NOW(), tspld_userupdate = '$userId' WHERE tspld_id = '$idWoSampel'");

		/*
		 * TRANS_CROSSMATCH_UPTD
		 * 
		 */
		// simpan lembar kerja 
		$trIdCrossMatch = $this->ora_get_sequence('sc_trans_crossmatch_uptd');

		// GET NO CROSSMATCH dari PostgreSQL function
		$noCrossMatch = $this->db->query('SELECT f_get_no_crossmatch() AS "noCrossMatch"')->row()->noCrossMatch;

		$this->load->model('uptd/trans_periksa_darah_model');
		$peg = $this->trans_periksa_darah_model->dbGetDataPegByUserId($userId);
		$pegCekKode = $frmPetugasUji['pengecek'];
		$pegCekNama = $this->trans_periksa_darah_model->dbGetNamaPegawaiById($pegCekKode);
		$pegPenanggungJawabKode = $frmPetugasUji['penanggungJawab'];
		$pegPenanggungJawabNama = $this->trans_periksa_darah_model->dbGetNamaPegawaiById($pegPenanggungJawabKode);

		$isPasienRs = '0';
		if (!empty($idPenerimaDarah)) {
			$isPasienRs = '1';
		}
		$this->db->query("INSERT INTO trans_crossmatch_uptd (tcu_id, tcu_no_crossmatch, tcu_tgl_crossmatch, tcu_is_pasien_rs, mst_penrm_donor_mpdu_kode, trans_labu_drh_tlabudrh_id, trans_kunj_pasien_tkpas_id, tcu_noreg, tcu_nomr, tr_smpl_pas_labu_drh_tspld_id, tcu_id_sample, mst_pegawai_mpg_kode_proses, tcu_nama_pegawai_proses, mst_pegawai_mpg_kode_verif, tcu_nama_pegawai_verif, tcu_isverif, tcu_isbatal, tcu_insertdate, tcu_userinsert, tcu_lastupdate, tcu_userupdate, mst_pegawai_mpg_kode_pj, tcu_nama_pegawai_pj) VALUES ('$trIdCrossMatch', '$noCrossMatch', NOW(), '$isPasienRs', " . ($idPenerimaDarah ? "'$idPenerimaDarah'" : "NULL") . ", '$idWo', '$tkpasId', '$noReg', '$noRm', '$idWoSampel', '$noSampel', '{$peg['kodePegawai']}', " . $this->db->escape($peg['namaLengkap']) . ", '$pegCekKode', " . $this->db->escape($pegCekNama) . ", '0', '0', NOW(), '$userId', NOW(), '$userId', '$pegPenanggungJawabKode', " . $this->db->escape($pegPenanggungJawabNama) . ")");

		/*
		 * TRANS UJI GOLONGAN DARAH
		 * 
		 */
		// tabel uji golongan darah
		$frmUjiGolDarah = $data['frmUjiGolDarah'];

		// kolom sampel
		$fieldSampelKantong = $frmUjiGolDarah['fieldSampelKantong'];
		// kolom uji
		$fieldStatusGrade = $frmUjiGolDarah['fieldStatusGrade'];
		$fieldSelectGrade = $frmUjiGolDarah['fieldSelectGrade'];
		// kolom baca hasil
		$fieldHasilUjiGolDarah = $frmUjiGolDarah['fieldHasilUjiGolDarah'];
		// kolom kesimpulan
		$fieldKesimpulanGolDarah = $frmUjiGolDarah['fieldKesimpulanGolDarah'];
		$fieldKesimpulanRhesus = $frmUjiGolDarah['fieldKesimpulanRhesus'];
		//$fieldKesimpulanHasil = $frmUjiGolDarah['fieldKesimpulanHasil'];
		//$fieldKesimpulanKeterangan = $frmUjiGolDarah['fieldKesimpulanKeterangan'];

		$baris = 0;
		// ulang sebanyak baris pada tabel uji golongan darah
		while (count($fieldSampelKantong) > $baris) {

			// kesimpulan
			$golonganDarahKode = $fieldKesimpulanGolDarah[$baris];
			$rhesus = $fieldKesimpulanRhesus[$baris];
			//$hasilUjiGolDarah = $fieldKesimpulanHasil[$baris];
			//$ketHasilUjiGolDarah = $fieldKesimpulanKeterangan[$baris];

			$transId = $this->ora_get_sequence('sc_trans_uji_golongan_darah');

			$this->db->query("INSERT INTO trans_uji_golongan_darah_uptd (tugdu_id, ref_goldar_rgd_kode, tugdu_rhesus, tugdu_isbatal, tugdu_insertdate, tugdu_userinsert, tugdu_lastupdate, tugdu_userupdate, trans_crossmatch_uptd_tcu_id) VALUES ('$transId', '$golonganDarahKode', '$rhesus', '0', NOW(), '$userId', NOW(), '$userId', '$trIdCrossMatch')");

			// field sampel kantong
			$detTransId = $this->ora_get_sequence('sc_det_trans_uji_golongan_drh');
			$jenisBaca = '1';
			$sampleId = '';
			$kantongDarahKode = '';

			if ($baris == 0) {
				$sampleId = $fieldSampelKantong[$baris];
			} else {
				$kantongDarahKode = $fieldSampelKantong[$baris];
			}

			$this->db->query("INSERT INTO det_trans_uji_gol_darah_uptd (dtugdu_id, tr_uji_gol_darah_uptd_tugdu_id, dtugdu_jenis_baca, dtugdu_insertdate, dtugdu_userinsert, dtugdu_lastupdate, dtugdu_userupdate, dtugdu_kode_labu, dtugdu_urutan, dtugdu_id_sample) VALUES ('$detTransId', '$transId', '$jenisBaca', NOW(), '$userId', NOW(), '$userId', '$kantongDarahKode', '$baris', '$sampleId')");

			foreach ($fieldStatusGrade[$baris] as $key => $val) {

				// field uji gol darah
				$expElmKode = explode('_', $key);
				$refGradeKode = $fieldSelectGrade[$baris][$key];
				$refUjiGolDarahKode = $expElmKode[2];

				$detTransId = $this->ora_get_sequence('sc_det_trans_uji_golongan_drh');
				$jenisBaca = '2';

				$this->db->set('dtugdu_id', $detTransId);
				$this->db->set('tr_uji_gol_darah_uptd_tugdu_id', $transId);
				$this->db->set('dtugdu_jenis_baca', $jenisBaca);
				$this->db->set('dtugdu_status_baca', $val);
				$this->db->set('ref_grade_uji_goldar_rgugd_kd', $refGradeKode);
				$this->db->set('dtugdu_insertdate', 'NOW()', FALSE);
				$this->db->set('dtugdu_userinsert', $userId);
				$this->db->set('dtugdu_lastupdate', 'NOW()', FALSE);
				$this->db->set('dtugdu_userupdate', $userId);
				$this->db->set('ref_uji_gol_dar_rugdu_kode', $refUjiGolDarahKode);
				$this->db->set('dtugdu_kode_labu', $kantongDarahKode);
				$this->db->set('dtugdu_urutan', $baris);
				$this->db->set('dtugdu_id_sample', $sampleId);

				$this->db->insert('det_trans_uji_gol_darah_uptd');
			}

			// field baca hasil per baris
			$detTransId = $this->ora_get_sequence('sc_det_trans_uji_golongan_drh');
			$jenisBaca = '3';

			// field sampel kantong
			$this->db->set('dtugdu_id', $detTransId);
			$this->db->set('tr_uji_gol_darah_uptd_tugdu_id', $transId);
			$this->db->set('dtugdu_jenis_baca', $jenisBaca);
			$this->db->set('dtugdu_status_baca', $fieldHasilUjiGolDarah[$baris]);
			$this->db->set('ref_grade_uji_goldar_rgugd_kd', NULL);
			$this->db->set('dtugdu_insertdate', 'NOW()', FALSE);
			$this->db->set('dtugdu_userinsert', $userId);
			$this->db->set('dtugdu_lastupdate', 'NOW()', FALSE);
			$this->db->set('dtugdu_userupdate', $userId);
			$this->db->set('ref_uji_gol_dar_rugdu_kode', NULL);
			$this->db->set('dtugdu_kode_labu', $kantongDarahKode);
			$this->db->set('dtugdu_urutan', $baris);
			$this->db->set('dtugdu_id_sample', $sampleId);

			$this->db->insert('det_trans_uji_gol_darah_uptd');

			// increment
			$baris++;
		}

		/*
		 * TRANS UJI COCOK SERASI UPTD
		 * 
		 */
		if (!empty($data['frmUjiSerasi'])) {
			$frmUjiSerasi = $data['frmUjiSerasi'];

			// kolom sampel
			$fieldSampelKantongUjiSerasi = $frmUjiSerasi['fieldSampelKantong'];
			// kolom no lot
			$fieldNoLot = $frmUjiSerasi['fieldNoLot'];

			// kolom uji
			$fieldStatusGradeUjiSerasi = $frmUjiSerasi['fieldStatusGrade'];
			$fieldSelectGradeUjiSerasi = $frmUjiSerasi['fieldSelectGrade'];

			// kolom baca hasil (tidak ada kolom baca hasil pada uji serasi)
			//$fieldHasilUjiSerasi = $frmUjiSerasi['fieldHasilUjiSerasi'];
			// kolom kesimpulan
			$fieldKesimpulanInkubasi = $frmUjiSerasi['fieldKesimpulanInkubasi'];
			$fieldKesimpulanCentrifuge = $frmUjiSerasi['fieldKesimpulanCentrifuge'];
			$fieldKesimpulanReaksi = $frmUjiSerasi['fieldKesimpulanReaksi'];
			$fieldKesimpulanHasilUjiSerasi = $frmUjiSerasi['fieldKesimpulanHasil'];
			$fieldKesimpulanKeteranganUjiSerasi = $frmUjiSerasi['fieldKesimpulanKeterangan'];


			$baris = 0;
			// ulang sebanyak baris pada tabel uji serasi
			while (count($fieldSampelKantongUjiSerasi) > $baris) {

				// kesimpulan
				$noLot = $fieldNoLot[$baris];
				$statusInkubasi = $fieldKesimpulanInkubasi[$baris];
				$centrifuge = $fieldKesimpulanCentrifuge[$baris];
				$bacaReaksi = $fieldKesimpulanReaksi[$baris];
				$hasilUjiSerasi = $fieldKesimpulanHasilUjiSerasi[$baris];
				$ketHasilUjiSerasi = $fieldKesimpulanKeteranganUjiSerasi[$baris];

				$transId = $this->ora_get_sequence('SC_TRANS_UJI_COCOK_SERASI');

				$this->db->set('tucru_id', $transId);
				$this->db->set('tucru_status_inkubasi', $statusInkubasi);
				$this->db->set('tucru_status_centrifuge', $centrifuge);
				$this->db->set('tucru_status_baca_reaksi', $bacaReaksi);
				$this->db->set('tucru_hasil', $hasilUjiSerasi);
				$this->db->set('tucru_keterangan_hasil', $ketHasilUjiSerasi);
				$this->db->set('tucru_isbatal', '0');
				$this->db->set('tucru_ket_batal', NULL);
				$this->db->set('tucru_bataldate', NULL);
				$this->db->set('tucru_userbatal', NULL);
				$this->db->set('tucru_insertdate', 'NOW()', FALSE);
				$this->db->set('tucru_userinsert', $userId);
				$this->db->set('tucru_lastupdate', 'NOW()', FALSE);
				$this->db->set('tucru_userupdate', $userId);
				$this->db->set('trans_crossmatch_uptd_tcu_id', $trIdCrossMatch);

				$this->db->insert('trans_uji_cocok_serasi_uptd');

				// field sampel kantong
				$detTransId = $this->ora_get_sequence('SC_DET_TR_UJI_COCOK_SERASI');
				$jenisBaca = '1';
				$sampleId = '';
				$kantongDarahKode = $fieldSampelKantongUjiSerasi[$baris];

				$this->db->set('dtucru_id', $detTransId);
				$this->db->set('tr_uji_cocok_serasi_tucru_id', $transId);
				$this->db->set('dtucru_jenis_baca', $jenisBaca);
				$this->db->set('dtucru_status_baca', '');
				$this->db->set('ref_grade_uji_serasi_rgus_kd', NULL);
				$this->db->set('dtucru_insertdate', 'NOW()', FALSE);
				$this->db->set('dtucru_userinsert', $userId);
				$this->db->set('dtucru_lastupdate', 'NOW()', FALSE);
				$this->db->set('dtucru_userupdate', $userId);
				$this->db->set('ref_uji_gol_dar_rugdu_kode', NULL);
				$this->db->set('dtucru_kode_labu', $kantongDarahKode);
				$this->db->set('dtucru_urutan', $baris);
				$this->db->set('dtucru_id_sample', $sampleId);
				$this->db->set('dtucru_id_reagen', $noLot);

				$this->db->insert('det_tr_uji_cocok_serasi_uptd');

				foreach ($fieldStatusGradeUjiSerasi[$baris] as $key => $val) {

					// field UJI SERASI
					$expElmKode = explode('_', $key);
					$refGradeKode = $fieldSelectGradeUjiSerasi[$baris][$key];
					$refUjiGolDarahKode = $expElmKode[2];

					$detTransId = $this->ora_get_sequence('SC_DET_TR_UJI_COCOK_SERASI');
					$jenisBaca = '2';

					$this->db->set('dtucru_id', $detTransId);
					$this->db->set('tr_uji_cocok_serasi_tucru_id', $transId);
					$this->db->set('dtucru_jenis_baca', $jenisBaca);
					$this->db->set('dtucru_status_baca', $val);
					$this->db->set('ref_grade_uji_serasi_rgus_kd', $refGradeKode);
					$this->db->set('dtucru_insertdate', 'NOW()', FALSE);
					$this->db->set('dtucru_userinsert', $userId);
					$this->db->set('dtucru_lastupdate', 'NOW()', FALSE);
					$this->db->set('dtucru_userupdate', $userId);
					$this->db->set('ref_uji_gol_dar_rugdu_kode', $refUjiGolDarahKode);
					$this->db->set('dtucru_kode_labu', $kantongDarahKode);
					$this->db->set('dtucru_urutan', $baris);
					$this->db->set('dtucru_id_sample', $sampleId);
					$this->db->set('dtucru_id_reagen', $noLot);

					$this->db->insert('det_tr_uji_cocok_serasi_uptd');
				}
				/*
				 * TIDAK ADA KOLOM BACA HASIL PER BARIS PADA UJI SERASI
				 */
				/*
				  // field baca hasil per baris
				  $detTransId = $this->ora_get_sequence('SC_DET_TR_UJI_COCOK_SERASI');
				  $jenisBaca = '3';

				  // field sampel kantong
				  $this->db->set('dtucru_id', $detTransId);
				  $this->db->set('tr_uji_cocok_serasi_tucru_id', $transId);
				  $this->db->set('dtucru_jenis_baca', $jenisBaca);
				  $this->db->set('dtucru_status_baca', $fieldHasilUjiSerasi[$baris]);
				  $this->db->set('ref_grade_uji_serasi_rgus_kd', NULL);
				  $this->db->set('dtucru_insertdate', 'NOW()', FALSE);
				  $this->db->set('dtucru_userinsert', $userId);
				  $this->db->set('dtucru_lastupdate', 'NOW()', FALSE);
				  $this->db->set('dtucru_userupdate', $userId);
				  $this->db->set('ref_uji_gol_dar_rugdu_kode', NULL);
				  $this->db->set('dtucru_kode_labu', $kantongDarahKode);
				  $this->db->set('dtucru_urutan', $baris);
				  $this->db->set('dtucru_id_sample', $sampleId);

				  $this->db->insert('det_tr_uji_cocok_serasi_uptd');
				 */

				// update TRANS_PENERIMAAN_LABU_DARAH
				// '"1"=di ruang karantina,"2"=pengolahan "3"= di ruang penyimpanan, "4"=Cross match,"5"=distribusi, "6"=lain-lain, "7"= Apheresis';
				$this->db->set('tpld_status_lokasi_labu', '4');
				$this->db->set('tpld_lastupdate', 'NOW()', FALSE);
				$this->db->set('tpld_userupdate', $userId);
				$this->db->where('tpld_kode_labu', $kantongDarahKode);
				$this->db->update('trans_penerimaan_labu_darah');

				// increment
				$baris++;
			}
		}

		return array(
			'trIdCrossMatch' => $trIdCrossMatch,
			'noCrossMatch' => $noCrossMatch
		);
	}

	public function updateCrossMatch($data = array()) {
		// info data pasien
		$infoDataPasien = $data['frmInfoDataPasien'];
		$idPenerimaDarah = $infoDataPasien['idPenerimaDarah'];
		$userId = $this->session->userdata('userid');
		$frmPetugasUji = $data['frmPetugasUji'];


		// simpan lembar kerja 
		$trIdCrossMatch = $infoDataPasien['trIdCrossMatch'];
		$noCrossMatch = $infoDataPasien['noCrossMatch'];

		$this->load->model('uptd/trans_periksa_darah_model');
		$pegPemeriksaKode = $frmPetugasUji['petugasPemeriksaKode'];
		$pegPemeriksaNama = $this->trans_periksa_darah_model->dbGetNamaPegawaiById($pegPemeriksaKode);
		$pegCekKode = $frmPetugasUji['pengecek'];
		$pegCekNama = $this->trans_periksa_darah_model->dbGetNamaPegawaiById($pegCekKode);
		$pegPenanggungJawabKode = $frmPetugasUji['penanggungJawab'];
		$pegPenanggungJawabNama = $this->trans_periksa_darah_model->dbGetNamaPegawaiById($pegPenanggungJawabKode);

		$isPasienRs = '0';
		if (!empty($idPenerimaDarah)) {
			$isPasienRs = '1';
		}

		$this->db->set('tcu_is_pasien_rs', $isPasienRs);
		$this->db->set('mst_penrm_donor_mpdu_kode', $idPenerimaDarah);
		$this->db->set('mst_pegawai_mpg_kode_proses', $pegPemeriksaKode);
		$this->db->set('tcu_nama_pegawai_proses', $pegPemeriksaNama);
		$this->db->set('mst_pegawai_mpg_kode_verif', $pegCekKode);
		$this->db->set('tcu_nama_pegawai_verif', $pegCekNama);
		$this->db->set('mst_pegawai_mpg_kode_pj', $pegPenanggungJawabKode);
		$this->db->set('tcu_nama_pegawai_pj', $pegPenanggungJawabNama);

		$this->db->set('tcu_lastupdate', 'NOW()', FALSE);
		$this->db->set('tcu_userupdate', $userId);

		$this->db->where('tcu_id', $trIdCrossMatch);
		$this->db->update('trans_crossmatch_uptd');

		/*
		 *  tabel uji golongan darah
		 */

		// kolom sampel
		$frmUjiGolDarah = $data['frmUjiGolDarah'];
		$fieldParentTrIdUjiGolDarah = $frmUjiGolDarah['fieldParentTrIdUjiGolDarah'];
		$fieldDetTrIdSampelKantong = $frmUjiGolDarah['fieldDetTrIdSampelKantong'];
		$fieldSampelKantong = $frmUjiGolDarah['fieldSampelKantong'];

		// kolom uji
		$fieldDetTrIdTblUji = $frmUjiGolDarah['fieldDetTrIdTblUji'];
		$fieldStatusGrade = $frmUjiGolDarah['fieldStatusGrade'];
		$fieldSelectGrade = $frmUjiGolDarah['fieldSelectGrade'];

		// kolom baca hasil
		$fieldDetTrIdHasilUjiGolDarah = $frmUjiGolDarah['fieldDetTrIdHasilUjiGolDarah'];
		$fieldHasilUjiGolDarah = $frmUjiGolDarah['fieldHasilUjiGolDarah'];

		// kolom kesimpulan
		$fieldKesimpulanGolDarah = $frmUjiGolDarah['fieldKesimpulanGolDarah'];
		$fieldKesimpulanRhesus = $frmUjiGolDarah['fieldKesimpulanRhesus'];
		//$fieldKesimpulanHasil = $frmUjiGolDarah['fieldKesimpulanHasil'];
		//$fieldKesimpulanKeterangan = $frmUjiGolDarah['fieldKesimpulanKeterangan'];

		$baris = 0;
		// ulang sebanyak baris pada tabel uji golongan darah
		while (count($fieldSampelKantong) > $baris) {
			// parent 
			$parentTransId = $fieldParentTrIdUjiGolDarah[$baris];
			/*
			 * Update data
			 */
			if (!empty($parentTransId)) {

				// kesimpulan
				$golonganDarahKode = $fieldKesimpulanGolDarah[$baris];
				$rhesus = $fieldKesimpulanRhesus[$baris];
				//$hasilUjiGolDarah = $fieldKesimpulanHasil[$baris];
				//$ketHasilUjiGolDarah = $fieldKesimpulanKeterangan[$baris];

				$this->db->set('ref_goldar_rgd_kode', $golonganDarahKode);
				$this->db->set('tugdu_rhesus', $rhesus);
				//$this->db->set('tugdu_hasil', $hasilUjiGolDarah);
				//$this->db->set('tugdu_keterangan_hasil', $ketHasilUjiGolDarah);
				$this->db->set('tugdu_lastupdate', 'NOW()', FALSE);
				$this->db->set('tugdu_userupdate', $userId);

				$this->db->where('trans_crossmatch_uptd_tcu_id', $trIdCrossMatch);
				$this->db->where('tugdu_id', $parentTransId);
				$this->db->update('trans_uji_golongan_darah_uptd');


				// field sampel kantong
				$detTransId = $fieldDetTrIdSampelKantong[$baris];

				$sampleId = '';
				$kantongDarahKode = '';

				if ($baris == 0) {
					$sampleId = $fieldSampelKantong[$baris];
				} else {
					$kantongDarahKode = $fieldSampelKantong[$baris];
				}

				$this->db->set('dtugdu_lastupdate', 'NOW()', FALSE);
				$this->db->set('dtugdu_userupdate', $userId);
				$this->db->set('dtugdu_kode_labu', $kantongDarahKode);
				$this->db->set('dtugdu_urutan', $baris);
				$this->db->set('dtugdu_id_sample', $sampleId);

				$this->db->where('tr_uji_gol_darah_uptd_tugdu_id', $parentTransId);
				$this->db->where('dtugdu_id', $detTransId);
				$this->db->update('det_trans_uji_gol_darah_uptd');

				foreach ($fieldStatusGrade[$baris] as $key => $val) {

					// field uji gol darah
					$refGradeKode = $fieldSelectGrade[$baris][$key];

					$detTransId = $fieldDetTrIdTblUji[$baris][$key];

					$this->db->set('dtugdu_status_baca', $val);
					$this->db->set('ref_grade_uji_goldar_rgugd_kd', $refGradeKode);
					$this->db->set('dtugdu_lastupdate', 'NOW()', FALSE);
					$this->db->set('dtugdu_userupdate', $userId);
					$this->db->set('dtugdu_kode_labu', $kantongDarahKode);
					$this->db->set('dtugdu_urutan', $baris);
					$this->db->set('dtugdu_id_sample', $sampleId);

					$this->db->where('tr_uji_gol_darah_uptd_tugdu_id', $parentTransId);
					$this->db->where('dtugdu_id', $detTransId);
					$this->db->update('det_trans_uji_gol_darah_uptd');
				}

				// field baca hasil per baris
				$detTransId = $fieldDetTrIdHasilUjiGolDarah[$baris];

				// field sampel kantong
				$this->db->set('dtugdu_status_baca', $fieldHasilUjiGolDarah[$baris]);
				$this->db->set('dtugdu_lastupdate', 'NOW()', FALSE);
				$this->db->set('dtugdu_userupdate', $userId);
				$this->db->set('dtugdu_kode_labu', $kantongDarahKode);
				$this->db->set('dtugdu_urutan', $baris);
				$this->db->set('dtugdu_id_sample', $sampleId);

				$this->db->where('tr_uji_gol_darah_uptd_tugdu_id', $parentTransId);
				$this->db->where('dtugdu_id', $detTransId);
				$this->db->update('det_trans_uji_gol_darah_uptd');

			} else {
				/*
				 * Tambah kantong darah (tambah baris)
				 */
				$parentTransId = $this->ora_get_sequence('SC_TRANS_UJI_GOLONGAN_DARAH');

				// kesimpulan
				$golonganDarahKode = $fieldKesimpulanGolDarah[$baris];
				$rhesus = $fieldKesimpulanRhesus[$baris];
				//$hasilUjiGolDarah = $fieldKesimpulanHasil[$baris];
				//$ketHasilUjiGolDarah = $fieldKesimpulanKeterangan[$baris];

				$this->db->set('tugdu_id', $parentTransId);
				$this->db->set('ref_goldar_rgd_kode', $golonganDarahKode);
				$this->db->set('tugdu_rhesus', $rhesus);
				//$this->db->set('tugdu_hasil', $hasilUjiGolDarah);
				//$this->db->set('tugdu_keterangan_hasil', $ketHasilUjiGolDarah);
				$this->db->set('tugdu_isbatal', '0');
				$this->db->set('tugdu_ket_batal', NULL);
				$this->db->set('tugdu_bataldate', NULL);
				$this->db->set('tugdu_userbatal', NULL);
				$this->db->set('tugdu_insertdate', 'NOW()', FALSE);
				$this->db->set('tugdu_userinsert', $userId);
				$this->db->set('tugdu_lastupdate', 'NOW()', FALSE);
				$this->db->set('tugdu_userupdate', $userId);
				$this->db->set('trans_crossmatch_uptd_tcu_id', $trIdCrossMatch);

				$this->db->insert('trans_uji_golongan_darah_uptd');

				// field sampel kantong
				$detTransId = $this->ora_get_sequence('SC_DET_TRANS_UJI_GOLONGAN_DRH');
				$jenisBaca = '1';
				$sampleId = '';
				$kantongDarahKode = '';

				if ($baris == 0) {
					$sampleId = $fieldSampelKantong[$baris];
				} else {
					$kantongDarahKode = $fieldSampelKantong[$baris];
				}

				$this->db->set('dtugdu_id', $detTransId);
				$this->db->set('tr_uji_gol_darah_uptd_tugdu_id', $parentTransId);
				$this->db->set('dtugdu_jenis_baca', $jenisBaca);
				$this->db->set('dtugdu_status_baca', '');
				$this->db->set('ref_grade_uji_goldar_rgugd_kd', NULL);
				$this->db->set('dtugdu_insertdate', 'NOW()', FALSE);
				$this->db->set('dtugdu_userinsert', $userId);
				$this->db->set('dtugdu_lastupdate', 'NOW()', FALSE);
				$this->db->set('dtugdu_userupdate', $userId);
				$this->db->set('ref_uji_gol_dar_rugdu_kode', NULL);
				$this->db->set('dtugdu_kode_labu', $kantongDarahKode);
				$this->db->set('dtugdu_urutan', $baris);
				$this->db->set('dtugdu_id_sample', $sampleId);

				$this->db->insert('det_trans_uji_gol_darah_uptd');

				foreach ($fieldStatusGrade[$baris] as $key => $val) {

					// field uji gol darah
					$expElmKode = explode('_', $key);
					$refGradeKode = $fieldSelectGrade[$baris][$key];
					$refUjiGolDarahKode = $expElmKode[2];

					$detTransId = $this->ora_get_sequence('SC_DET_TRANS_UJI_GOLONGAN_DRH');
					$jenisBaca = '2';

					$this->db->set('dtugdu_id', $detTransId);
					$this->db->set('tr_uji_gol_darah_uptd_tugdu_id', $parentTransId);
					$this->db->set('dtugdu_jenis_baca', $jenisBaca);
					$this->db->set('dtugdu_status_baca', $val);
					$this->db->set('ref_grade_uji_goldar_rgugd_kd', $refGradeKode);
					$this->db->set('dtugdu_insertdate', 'NOW()', FALSE);
					$this->db->set('dtugdu_userinsert', $userId);
					$this->db->set('dtugdu_lastupdate', 'NOW()', FALSE);
					$this->db->set('dtugdu_userupdate', $userId);
					$this->db->set('ref_uji_gol_dar_rugdu_kode', $refUjiGolDarahKode);
					$this->db->set('dtugdu_kode_labu', $kantongDarahKode);
					$this->db->set('dtugdu_urutan', $baris);
					$this->db->set('dtugdu_id_sample', $sampleId);

					$this->db->insert('det_trans_uji_gol_darah_uptd');
				}

				// field baca hasil per baris
				$detTransId = $this->ora_get_sequence('SC_DET_TRANS_UJI_GOLONGAN_DRH');
				$jenisBaca = '3';

				// field sampel kantong
				$this->db->set('dtugdu_id', $detTransId);
				$this->db->set('tr_uji_gol_darah_uptd_tugdu_id', $parentTransId);
				$this->db->set('dtugdu_jenis_baca', $jenisBaca);
				$this->db->set('dtugdu_status_baca', $fieldHasilUjiGolDarah[$baris]);
				$this->db->set('ref_grade_uji_goldar_rgugd_kd', NULL);
				$this->db->set('dtugdu_insertdate', 'NOW()', FALSE);
				$this->db->set('dtugdu_userinsert', $userId);
				$this->db->set('dtugdu_lastupdate', 'NOW()', FALSE);
				$this->db->set('dtugdu_userupdate', $userId);
				$this->db->set('ref_uji_gol_dar_rugdu_kode', NULL);
				$this->db->set('dtugdu_kode_labu', $kantongDarahKode);
				$this->db->set('dtugdu_urutan', $baris);
				$this->db->set('dtugdu_id_sample', $sampleId);

				$this->db->insert('det_trans_uji_gol_darah_uptd');

				// update TRANS_PENERIMAAN_LABU_DARAH
				// '"1"=di ruang karantina,"2"=pengolahan "3"= di ruang penyimpanan, "4"=Cross match,"5"=distribusi, "6"=lain-lain, "7"= Apheresis';
				$this->db->set('tpld_status_lokasi_labu', '4');
				$this->db->set('tpld_lastupdate', 'NOW()', FALSE);
				$this->db->set('tpld_userupdate', $userId);
				$this->db->where('tpld_kode_labu', $kantongDarahKode);
				$this->db->update('trans_penerimaan_labu_darah');
			}

			// increment
			$baris++;
		}

		/*
		 *  baris-baris data yang dihapus
		 */
		if (!empty($data['deleteUjiGolDarah'])) {

			if (count($data['deleteUjiGolDarah']) > 0) {
				foreach ($data['deleteUjiGolDarah'] as $deletedRowId) {

					$this->db->set('tugdu_isbatal', '1');
					$this->db->set('tugdu_ket_batal', 'hapus data');
					$this->db->set('tugdu_bataldate', 'NOW()', FALSE);
					$this->db->set('tugdu_userbatal', $userId);

					$this->db->set('tugdu_lastupdate', 'NOW()', FALSE);
					$this->db->set('tugdu_userupdate', $userId);

					$this->db->where('trans_crossmatch_uptd_tcu_id', $trIdCrossMatch);
					$this->db->where('tugdu_id', $deletedRowId);
					$this->db->update('trans_uji_golongan_darah_uptd');
				}
			}
		}

		/*
		 *  UPDATE TRANS UJI COCOK SERASI UPTD
		 */
		if (!empty($data['frmUjiSerasi'])) {
			// kolom sampel
			$frmUjiSerasi = $data['frmUjiSerasi'];
			$fieldParentTrIdUjiSerasi = $frmUjiSerasi['fieldParentTrIdUjiSerasi'];
			$fieldDetTrIdSampelKantongUjiSerasi = $frmUjiSerasi['fieldDetTrIdSampelKantong'];
			$fieldSampelKantongUjiSerasi = $frmUjiSerasi['fieldSampelKantong'];
			$fieldNoLot = $frmUjiSerasi['fieldNoLot'];

			// kolom uji
			$fieldDetTrIdTblUjiSerasi = $frmUjiSerasi['fieldDetTrIdTblUji'];
			$fieldStatusGradeUjiSerasi = $frmUjiSerasi['fieldStatusGrade'];
			$fieldSelectGradeUjiSerasi = $frmUjiSerasi['fieldSelectGrade'];

			// kolom baca hasil (tidak ada kolom baca hasil)
			// $fieldDetTrIdHasilUjiSerasi = $frmUjiSerasi['fieldDetTrIdHasilUjiSerasi'];
			// $fieldHasilUjiSerasi = $frmUjiSerasi['fieldHasilUjiSerasi'];
			// kolom kesimpulan
			$fieldKesimpulanInkubasi = $frmUjiSerasi['fieldKesimpulanInkubasi'];
			$fieldKesimpulanCentrifuge = $frmUjiSerasi['fieldKesimpulanCentrifuge'];
			$fieldKesimpulanReaksi = $frmUjiSerasi['fieldKesimpulanReaksi'];
			$fieldKesimpulanHasilUjiSerasi = $frmUjiSerasi['fieldKesimpulanHasil'];
			$fieldKesimpulanKeteranganUjiSerasi = $frmUjiSerasi['fieldKesimpulanKeterangan'];

			$baris = 0;
			// ulang sebanyak baris pada tabel uji golongan darah
			while (count($fieldSampelKantongUjiSerasi) > $baris) {
				// parent 
				$parentTransId = $fieldParentTrIdUjiSerasi[$baris];
				/*
				 * Update data
				 */
				if (!empty($parentTransId)) {

					// kesimpulan
					$noLot = $fieldNoLot[$baris];
					$statusInkubasi = $fieldKesimpulanInkubasi[$baris];
					$centrifuge = $fieldKesimpulanCentrifuge[$baris];
					$bacaReaksi = $fieldKesimpulanReaksi[$baris];
					$hasilUjiSerasi = $fieldKesimpulanHasilUjiSerasi[$baris];
					$ketHasilUjiSerasi = $fieldKesimpulanKeteranganUjiSerasi[$baris];

					$this->db->set('tucru_status_inkubasi', $statusInkubasi);
					$this->db->set('tucru_status_centrifuge', $centrifuge);
					$this->db->set('tucru_status_baca_reaksi', $bacaReaksi);
					$this->db->set('tucru_hasil', $hasilUjiSerasi);
					$this->db->set('tucru_keterangan_hasil', $ketHasilUjiSerasi);
					$this->db->set('tucru_lastupdate', 'NOW()', FALSE);
					$this->db->set('tucru_userupdate', $userId);

					$this->db->where('trans_crossmatch_uptd_tcu_id', $trIdCrossMatch);
					$this->db->where('tucru_id', $parentTransId);
					$this->db->update('trans_uji_cocok_serasi_uptd');


					// field sampel kantong
					$detTransId = $fieldDetTrIdSampelKantongUjiSerasi[$baris];

					$sampleId = '';
					$kantongDarahKode = $fieldSampelKantongUjiSerasi[$baris];

					$this->db->set('dtucru_lastupdate', 'NOW()', FALSE);
					$this->db->set('dtucru_userupdate', $userId);
					$this->db->set('dtucru_kode_labu', $kantongDarahKode);
					$this->db->set('dtucru_urutan', $baris);
					$this->db->set('dtucru_id_sample', $sampleId);
					$this->db->set('dtucru_id_reagen', $noLot);

					$this->db->where('tr_uji_cocok_serasi_tucru_id', $parentTransId);
					$this->db->where('dtucru_id', $detTransId);
					$this->db->update('det_tr_uji_cocok_serasi_uptd');

					foreach ($fieldStatusGradeUjiSerasi[$baris] as $key => $val) {

						// field uji serasi
						$refGradeKode = $fieldSelectGradeUjiSerasi[$baris][$key];

						$detTransId = $fieldDetTrIdTblUjiSerasi[$baris][$key];

						$this->db->set('dtucru_status_baca', $val);
						$this->db->set('ref_grade_uji_serasi_rgus_kd', $refGradeKode);
						$this->db->set('dtucru_lastupdate', 'NOW()', FALSE);
						$this->db->set('dtucru_userupdate', $userId);
						$this->db->set('dtucru_kode_labu', $kantongDarahKode);
						$this->db->set('dtucru_urutan', $baris);
						$this->db->set('dtucru_id_sample', $sampleId);
						$this->db->set('dtucru_id_reagen', $noLot);

						$this->db->where('tr_uji_cocok_serasi_tucru_id', $parentTransId);
						$this->db->where('dtucru_id', $detTransId);
						$this->db->update('det_tr_uji_cocok_serasi_uptd');
					}

					// field baca hasil per baris (tidak ada kolom baca hasil di uji serasi)
					/* $detTransId = $fieldDetTrIdHasilUjiSerasi[$baris];

					  // field sampel kantong
					  $this->db->set('dtucru_status_baca', $fieldHasilUjiGolDarah[$baris]);
					  $this->db->set('dtucru_lastupdate', 'NOW()', FALSE);
					  $this->db->set('dtucru_userupdate', $userId);
					  $this->db->set('dtucru_kode_labu', $kantongDarahKode);
					  $this->db->set('dtucru_urutan', $baris);
					  $this->db->set('dtucru_id_sample', $sampleId);

					  $this->db->where('tr_uji_cocok_serasi_tucru_id', $parentTransId);
					  $this->db->where('dtucru_id', $detTransId);
					  $this->db->update('det_tr_uji_cocok_serasi_uptd');
					 * 
					 */
				} else {
					/*
					 * Tambah kantong darah (tambah baris)
					 */
					$parentTransId = $this->ora_get_sequence('SC_TRANS_UJI_COCOK_SERASI');

					// kesimpulan
					$noLot = $fieldNoLot[$baris];
					$statusInkubasi = $fieldKesimpulanInkubasi[$baris];
					$centrifuge = $fieldKesimpulanCentrifuge[$baris];
					$bacaReaksi = $fieldKesimpulanReaksi[$baris];
					$hasilUjiSerasi = $fieldKesimpulanHasilUjiSerasi[$baris];
					$ketHasilUjiSerasi = $fieldKesimpulanKeteranganUjiSerasi[$baris];

					$this->db->set('tucru_id', $parentTransId);
					$this->db->set('tucru_status_inkubasi', $statusInkubasi);
					$this->db->set('tucru_status_centrifuge', $centrifuge);
					$this->db->set('tucru_status_baca_reaksi', $bacaReaksi);
					$this->db->set('tucru_hasil', $hasilUjiSerasi);
					$this->db->set('tucru_keterangan_hasil', $ketHasilUjiSerasi);
					$this->db->set('tucru_isbatal', '0');
					$this->db->set('tucru_ket_batal', NULL);
					$this->db->set('tucru_bataldate', NULL);
					$this->db->set('tucru_userbatal', NULL);
					$this->db->set('tucru_insertdate', 'NOW()', FALSE);
					$this->db->set('tucru_userinsert', $userId);
					$this->db->set('tucru_lastupdate', 'NOW()', FALSE);
					$this->db->set('tucru_userupdate', $userId);
					$this->db->set('trans_crossmatch_uptd_tcu_id', $trIdCrossMatch);

					$this->db->insert('trans_uji_cocok_serasi_uptd');

					// field sampel kantong
					$detTransId = $this->ora_get_sequence('SC_DET_TR_UJI_COCOK_SERASI');
					$jenisBaca = '1';
					$sampleId = '';
					$kantongDarahKode = $fieldSampelKantongUjiSerasi[$baris];

					$this->db->set('dtucru_id', $detTransId);
					$this->db->set('tr_uji_cocok_serasi_tucru_id', $parentTransId);
					$this->db->set('dtucru_jenis_baca', $jenisBaca);
					$this->db->set('dtucru_status_baca', '');
					$this->db->set('ref_grade_uji_serasi_rgus_kd', NULL);
					$this->db->set('dtucru_insertdate', 'NOW()', FALSE);
					$this->db->set('dtucru_userinsert', $userId);
					$this->db->set('dtucru_lastupdate', 'NOW()', FALSE);
					$this->db->set('dtucru_userupdate', $userId);
					$this->db->set('ref_uji_gol_dar_rugdu_kode', NULL);
					$this->db->set('dtucru_kode_labu', $kantongDarahKode);
					$this->db->set('dtucru_urutan', $baris);
					$this->db->set('dtucru_id_sample', $sampleId);
					$this->db->set('dtucru_id_reagen', $noLot);

					$this->db->insert('det_tr_uji_cocok_serasi_uptd');

					foreach ($fieldStatusGradeUjiSerasi[$baris] as $key => $val) {

						// field UJI SERASI
						$expElmKode = explode('_', $key);
						$refGradeKode = $fieldSelectGradeUjiSerasi[$baris][$key];
						$refUjiGolDarahKode = $expElmKode[2];

						$detTransId = $this->ora_get_sequence('SC_DET_TR_UJI_COCOK_SERASI');
						$jenisBaca = '2';

						$this->db->set('dtucru_id', $detTransId);
						$this->db->set('tr_uji_cocok_serasi_tucru_id', $parentTransId);
						$this->db->set('dtucru_jenis_baca', $jenisBaca);
						$this->db->set('dtucru_status_baca', $val);
						$this->db->set('ref_grade_uji_serasi_rgus_kd', $refGradeKode);
						$this->db->set('dtucru_insertdate', 'NOW()', FALSE);
						$this->db->set('dtucru_userinsert', $userId);
						$this->db->set('dtucru_lastupdate', 'NOW()', FALSE);
						$this->db->set('dtucru_userupdate', $userId);
						$this->db->set('ref_uji_gol_dar_rugdu_kode', $refUjiGolDarahKode);
						$this->db->set('dtucru_kode_labu', $kantongDarahKode);
						$this->db->set('dtucru_urutan', $baris);
						$this->db->set('dtucru_id_sample', $sampleId);
						$this->db->set('dtucru_id_reagen', $noLot);

						$this->db->insert('det_tr_uji_cocok_serasi_uptd');
					}
					/*
					 * TIDAK ADA KOLOM BACA HASIL PER BARIS PADA UJI SERASI
					 */
					/*
					  // field baca hasil per baris
					  $detTransId = $this->ora_get_sequence('SC_DET_TR_UJI_COCOK_SERASI');
					  $jenisBaca = '3';

					  // field sampel kantong
					  $this->db->set('dtucru_id', $detTransId);
					  $this->db->set('tr_uji_cocok_serasi_tucru_id', $transId);
					  $this->db->set('dtucru_jenis_baca', $jenisBaca);
					  $this->db->set('dtucru_status_baca', $fieldHasilUjiSerasi[$baris]);
					  $this->db->set('ref_grade_uji_serasi_rgus_kd', NULL);
					  $this->db->set('dtucru_insertdate', 'NOW()', FALSE);
					  $this->db->set('dtucru_userinsert', $userId);
					  $this->db->set('dtucru_lastupdate', 'NOW()', FALSE);
					  $this->db->set('dtucru_userupdate', $userId);
					  $this->db->set('ref_uji_gol_dar_rugdu_kode', NULL);
					  $this->db->set('dtucru_kode_labu', $kantongDarahKode);
					  $this->db->set('dtucru_urutan', $baris);
					  $this->db->set('dtucru_id_sample', $sampleId);

					  $this->db->insert('det_tr_uji_cocok_serasi_uptd');
					 */
				}

				// increment
				$baris++;
			}
		}

		/*
		 *  baris-baris data yang dihapus
		 */
		if (!empty($data['deleteUjiSerasi'])) {

			if (count($data['deleteUjiSerasi']) > 0) {
				foreach ($data['deleteUjiSerasi'] as $deletedRowId) {

					$this->db->set('tucru_isbatal', '1');
					$this->db->set('tucru_ket_batal', 'hapus data');
					$this->db->set('tucru_bataldate', 'NOW()', FALSE);
					$this->db->set('tucru_userbatal', $userId);

					$this->db->set('tucru_lastupdate', 'NOW()', FALSE);
					$this->db->set('tucru_userupdate', $userId);

					$this->db->where('trans_crossmatch_uptd_tcu_id', $trIdCrossMatch);
					$this->db->where('tucru_id', $deletedRowId);
					$this->db->update('trans_uji_cocok_serasi_uptd');
				}
			}
		}

		return array(
			'trIdCrossMatch' => $trIdCrossMatch,
			'noCrossMatch' => $noCrossMatch
		);
	}

	public function dbGetDataUjiGolDarah($params = array()) {
		$trIdCrossMatch = $params['trIdCrossMatch'];

		$sql = '
			SELECT	DTUGDU.DTUGDU_ID "detTrId"
				,TUGDU.TUGDU_ID "parentTrId"
				,DTUGDU.DTUGDU_URUTAN "noUrutDetTr"
				,DTUGDU.DTUGDU_JENIS_BACA "jenisBacaDetTr"
				,RKUSU.RKUSU_URUTAN "noUrutKatSampel"
				,RUGDU.RUGDU_URUTAN "noUrutRefUji"
				,RKUSU.RKUSU_KODE "refKatUjiKode"
				,REF_UJI_GOL_DAR_RUGDU_KODE "refUjiKode"
				,DTUGDU_KODE_LABU "noKantongDarah"
				,DTUGDU_ID_SAMPLE "noSampel"
				,DTUGDU_STATUS_BACA "statusBaca"
				,REF_GRADE_UJI_GOLDAR_RGUGD_KD "gradeUjiKode"
				,TUGDU.REF_GOLDAR_RGD_KODE "kesimpulanGolDarahKode"
				,TUGDU.TUGDU_RHESUS "kesimpulanRhesusKode"
				,TUGDU.TUGDU_HASIL "kesimpulanHasil"
				,TUGDU.TUGDU_KETERANGAN_HASIL "kesimpulanKeterangan"
				,RJD.RJDRH_NAMA "jenisDarahNama"
				,CASE 
					WHEN DTLD.DTLABUDRH_ID IS NOT NULL 
						THEN 1 
						ELSE 0 
				END AS "isDistribusi"
				,TPLD_KODE_FISIK "noFisikKantongDarah"
			FROM TRANS_UJI_GOLONGAN_DARAH_UPTD TUGDU
			JOIN DET_TRANS_UJI_GOL_DARAH_UPTD DTUGDU ON DTUGDU.TR_UJI_GOL_DARAH_UPTD_TUGDU_ID = TUGDU.TUGDU_ID
			LEFT JOIN REF_UJI_GOLONGAN_DARAH_UPTD RUGDU ON RUGDU.RUGDU_KODE = DTUGDU.REF_UJI_GOL_DAR_RUGDU_KODE
			LEFT JOIN REF_KATEGORI_UJI_SAMPLE_UPTD RKUSU ON RKUSU.RKUSU_KODE = RUGDU.REF_KAT_UJI_SAMPL_RKUSU_KODE AND RUGDU.RUGDU_ISAKTIF = \'1\'
			LEFT JOIN TRANS_PENERIMAAN_LABU_DARAH TPLD ON DTUGDU.DTUGDU_KODE_LABU = TPLD.TPLD_KODE_LABU
			LEFT JOIN REF_JENIS_DARAH RJD ON RJD.RJDRH_KODE = TPLD.REF_JENIS_DARAH_RJDRH_KODE
			LEFT JOIN TRANS_CROSSMATCH_UPTD TCU ON TCU.TCU_ID = TUGDU.TRANS_CROSSMATCH_UPTD_TCU_ID
			LEFT JOIN TRANS_LABU_DARAH TLD ON TLD.TLABUDRH_ID = TCU.TRANS_LABU_DRH_TLABUDRH_ID
			LEFT JOIN DET_TRANS_LABU_DARAH DTLD ON TLD.TLABUDRH_ID = DTLD.TRANS_LABU_DARAH_TLABUDRH_ID
				AND DTUGDU.DTUGDU_KODE_LABU = DTLD.DTLABUDRH_KODE_LABU
			WHERE   COALESCE(TUGDU.TUGDU_ISBATAL, \'0\') = \'0\'
				--AND NVL(DTLD.DTLABUDRH_IS_RETUR, 0) = 0 
				--AND COALESCE(DTLD.DTLABUDRH_IS_BATAL, \'0\') = \'0\'
				AND TUGDU.TRANS_CROSSMATCH_UPTD_TCU_ID = \'' . $trIdCrossMatch . '\'
			ORDER BY TUGDU.TUGDU_ID, DTUGDU.DTUGDU_URUTAN, DTUGDU.DTUGDU_JENIS_BACA, RKUSU.RKUSU_URUTAN, RUGDU.RUGDU_URUTAN
		';

		$query = $this->db->query($sql);

		return $query;
	}

	public function dbGetDataUjiSerasi($params = array()) {
		$trIdCrossMatch = $params['trIdCrossMatch'];

		$sql = '
			SELECT	DTUCRU.DTUCRU_ID "detTrId"
				,TUCRU.TUCRU_ID "parentTrId"
				,DTUCRU.DTUCRU_URUTAN "noUrutDetTr"
				,DTUCRU.DTUCRU_JENIS_BACA "jenisBacaDetTr"
				,RKUSU.RKUSU_URUTAN "noUrutKatSampel"
				,RUGDU.RUGDU_URUTAN "noUrutRefUji"
				,RKUSU.RKUSU_KODE "refKatUjiKode"
				,REF_UJI_GOL_DAR_RUGDU_KODE "refUjiKode"
				,DTUCRU_KODE_LABU "noKantongDarah"
				,DTUCRU_ID_SAMPLE "noSampel"
				,DTUCRU_STATUS_BACA "statusBaca"
				,DTUCRU.REF_GRADE_UJI_SERASI_RGUS_KD "gradeUjiKode"
				,RGUS.RGUS_NAMA "gradeUjiNama"
				,TUCRU.TUCRU_STATUS_INKUBASI "kesimpulanInkubasi"
				,TUCRU.TUCRU_STATUS_CENTRIFUGE "kesimpulanCentrifuge"
				,TUCRU.TUCRU_STATUS_BACA_REAKSI "kesimpulanReaksi"
				,TUCRU.TUCRU_HASIL "kesimpulanHasil"
				,TUCRU.TUCRU_KETERANGAN_HASIL "kesimpulanKeterangan"
				,DTUCRU.DTUCRU_ID_REAGEN "noLot"
				,RJD.RJDRH_NAMA "jenisDarahNama"
				,CASE 
					WHEN DTLD.DTLABUDRH_ID IS NOT NULL 
						THEN 1 
						ELSE 0 
				END AS "isDistribusi"	
				,TPLD_KODE_FISIK "noFisikKantongDarah"
			FROM TRANS_UJI_COCOK_SERASI_UPTD TUCRU
			JOIN DET_TR_UJI_COCOK_SERASI_UPTD DTUCRU ON DTUCRU.TR_UJI_COCOK_SERASI_TUCRU_ID = TUCRU.TUCRU_ID
			LEFT JOIN REF_GRADE_UJI_SERASI RGUS ON DTUCRU.REF_GRADE_UJI_SERASI_RGUS_KD = RGUS.RGUS_KODE
			LEFT JOIN REF_UJI_GOLONGAN_DARAH_UPTD RUGDU ON RUGDU.RUGDU_KODE = DTUCRU.REF_UJI_GOL_DAR_RUGDU_KODE
			LEFT JOIN REF_KATEGORI_UJI_SAMPLE_UPTD RKUSU ON RKUSU.RKUSU_KODE = RUGDU.REF_KAT_UJI_SAMPL_RKUSU_KODE AND RUGDU.RUGDU_ISAKTIF = \'1\'
			LEFT JOIN TRANS_CROSSMATCH_UPTD TCU ON TCU.TCU_ID = TUCRU.TRANS_CROSSMATCH_UPTD_TCU_ID
			LEFT JOIN TRANS_LABU_DARAH TLD ON TLD.TLABUDRH_ID = TCU.TRANS_LABU_DRH_TLABUDRH_ID
			LEFT JOIN DET_TRANS_LABU_DARAH DTLD ON TLD.TLABUDRH_ID = DTLD.TRANS_LABU_DARAH_TLABUDRH_ID
				AND DTUCRU.DTUCRU_KODE_LABU = DTLD.DTLABUDRH_KODE_LABU
			LEFT JOIN TRANS_PENERIMAAN_LABU_DARAH TPLD ON DTUCRU.DTUCRU_KODE_LABU = TPLD.TPLD_KODE_LABU
			LEFT JOIN REF_JENIS_DARAH RJD ON RJD.RJDRH_KODE = TPLD.REF_JENIS_DARAH_RJDRH_KODE
			WHERE   COALESCE(TUCRU.TUCRU_ISBATAL, \'0\') = \'0\'
				--AND NVL(DTLD.DTLABUDRH_IS_RETUR, 0) = 0 
				--AND COALESCE(DTLD.DTLABUDRH_IS_BATAL, \'0\') = \'0\'				
				AND TUCRU.TRANS_CROSSMATCH_UPTD_TCU_ID = \'' . $trIdCrossMatch . '\'
			ORDER BY TUCRU.TUCRU_ID, DTUCRU.DTUCRU_URUTAN, DTUCRU.DTUCRU_JENIS_BACA, RKUSU.RKUSU_URUTAN, RUGDU.RUGDU_URUTAN
		';

		$query = $this->db->query($sql);

		return $query;
	}

	public function dbGetInfoJmlKomponenDarahTerpenuhi($params = array()) {
		$idWo = $params['idWo'];

		$query = $this->db->query("
			SELECT
				TLABUDRH_ID \"idWoJenisDarah\",
				TLD.REF_JENIS_DARAH_RJDRH_KODE \"jenisDarahKode\"
				,RJD.RJDRH_NAMA \"jenisDarahNama\"
				,TLD.TLABUDRH_JUMLAH_PERMINTAAN \"jumlahPermintaan\"
				,(
					SELECT COUNT( DISTINCT DTUCRU.DTUCRU_KODE_LABU) JML_COMPATIBLE 
					FROM TRANS_LABU_DARAH SUB_TLD
					JOIN TRANS_CROSSMATCH_UPTD TCU ON TCU.TRANS_LABU_DRH_TLABUDRH_ID = SUB_TLD.TLABUDRH_ID
					JOIN TRANS_UJI_COCOK_SERASI_UPTD TUCRU ON TUCRU.TRANS_CROSSMATCH_UPTD_TCU_ID = TCU.TCU_ID
					JOIN DET_TR_UJI_COCOK_SERASI_UPTD DTUCRU ON DTUCRU.TR_UJI_COCOK_SERASI_TUCRU_ID = TUCRU.TUCRU_ID
					JOIN TRANS_PENERIMAAN_LABU_DARAH TPLD ON TPLD.TPLD_KODE_LABU = DTUCRU.DTUCRU_KODE_LABU AND TPLD.TPLD_IS_BATAL = '0'
					LEFT JOIN DET_TRANS_LABU_DARAH DTLD ON SUB_TLD.TLABUDRH_ID = DTLD.TRANS_LABU_DARAH_TLABUDRH_ID
						AND DTUCRU.DTUCRU_KODE_LABU = DTLD.DTLABUDRH_KODE_LABU
					WHERE COALESCE(TUCRU.TUCRU_ISBATAL, '0') = '0'
							AND COALESCE(DTLD.DTLABUDRH_IS_BATAL, '0') = '0'
							AND TUCRU.TUCRU_HASIL = '1'
							AND TPLD.REF_JENIS_DARAH_RJDRH_KODE = TLD.REF_JENIS_DARAH_RJDRH_KODE
							AND SUB_TLD.TLABUDRH_ID = $idWo
				) \"jumlahTerpenuhi\"
				,CASE 
					WHEN DTLD.TRANS_LABU_DARAH_TLABUDRH_ID IS NOT NULL 
						AND COALESCE(DTLD.DTLABUDRH_IS_RETUR, '0') = '0'
						THEN '1'
					ELSE '0'
				END AS \"isDistribusi\"
			FROM TRANS_LABU_DARAH TLD 
			LEFT JOIN REF_JENIS_DARAH RJD ON RJD.RJDRH_KODE = TLD.REF_JENIS_DARAH_RJDRH_KODE
			LEFT JOIN DET_TRANS_LABU_DARAH DTLD ON DTLD.TRANS_LABU_DARAH_TLABUDRH_ID = TLD.TLABUDRH_ID
					AND COALESCE(DTLD.DTLABUDRH_IS_BATAL, '0') = '0'
			LEFT JOIN (
				SELECT SUB_TCU.*, SUB_TLD.TLABUDRH_NO_WO
				FROM TRANS_LABU_DARAH SUB_TLD
				JOIN TRANS_CROSSMATCH_UPTD SUB_TCU ON SUB_TCU.TRANS_LABU_DRH_TLABUDRH_ID = SUB_TLD.TLABUDRH_ID
				WHERE SUB_TLD.TLABUDRH_ID = $idWo
			) TMP_WO ON TLD.TLABUDRH_NO_WO = TMP_WO.TLABUDRH_NO_WO
			WHERE COALESCE(TLD.TLABUDRH_ISBATAL, '0') = '0'
					AND TLD.TLABUDRH_IS_KOMPONEN = '1'
					AND TLD.TLABUDRH_NO_WO IN (
						SELECT SUB_TLD.TLABUDRH_NO_WO
						FROM TRANS_LABU_DARAH SUB_TLD
						WHERE SUB_TLD.TLABUDRH_ID = $idWo
					)
			GROUP BY TLABUDRH_ID,
					TLD.REF_JENIS_DARAH_RJDRH_KODE
					,RJD.RJDRH_NAMA
					,TLD.TLABUDRH_JUMLAH_PERMINTAAN
					,DTLD.TRANS_LABU_DARAH_TLABUDRH_ID
					,DTLD.DTLABUDRH_IS_BATAL
					,DTLD.DTLABUDRH_IS_RETUR
			ORDER BY TLD.TLABUDRH_ID
		");

		return $query;
	}

	public function dbGetAllPegawaiUptd($params = array()) {
		$query = $this->db->query('
                    SELECT  MP.MPG_KODE AS "id",
                            COALESCE(MP.MPG_GELAR_DEPAN || \' \', \'\') || INITCAP(MP.MPG_NAMA) || CASE WHEN MP.MPG_GELAR_BELAKANG IS NOT NULL THEN \', \' || MP.MPG_GELAR_BELAKANG ELSE \'\' END AS "text"
                    FROM MST_PEGAWAI MP
                    JOIN (
                            SELECT 	ROW_NUMBER() OVER (PARTITION BY SUB_TUP.MST_PEGAWAI_MPG_KODE ORDER BY SUB_TUP.TUP_ID DESC) AS RN,
                                            SUB_TUP.*
                            FROM TRANS_UNIT_PEGAWAI SUB_TUP
                            WHERE SUB_TUP.TUP_ISAKTIF = \'1\'
                                            AND SUB_TUP.MST_UNIT_MSU_KODE IN ' . MSU_KODE_UPTD . '
                    ) TUP ON TUP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE AND TUP.RN = \'1\'
                    WHERE   MP.MPG_ISAKTIF = \'1\'
                            AND MP.MPG_TIPE_PEGAWAI = \'1\'
							AND MP.MPG_KODE NOT IN (                                                
							SELECT MFD.MST_PEGAWAI_MPG_KODE FROM (	
			                    SELECT 	DISTINCT SUB_MFD.MST_PEGAWAI_MPG_KODE
			                    		,REF_FORMASI_TIND_RFTIND_KODE
			                    FROM MAP_FORMASI_DKT SUB_MFD
			                    WHERE SUB_MFD.MFDR_ISAKTIF = \'1\'
			                    ) MFD 
			                    JOIN REF_FORMASI_TINDAKAN RFT ON RFT.RFTIND_KODE = MFD.REF_FORMASI_TIND_RFTIND_KODE
								WHERE RFT.RFTIND_IS_DOKTER = \'1\'
							)
                    ORDER BY MP.MPG_NAMA
			');

		return $query;
	}

	public function dbGetAllPegawaiUptdFromTransUji($params = array()) {
		$query = $this->db->query('
			select
				mp.mpg_kode as "id",
				trim(concat(mp.mpg_gelar_depan, \' \', initcap(mp.mpg_nama),\' \', mp.mpg_gelar_belakang)) as "text"
			from mst_pegawai mp
			where mp.mst_smf_msmf_kode is null
			order by mp.mpg_nama asc
		');

		return $query;
	}

	public function dbGetBarcodeKantongUjiGolonganDarah($params = array()) {
		$barcodeKantongDarah = $params['barcodeKantongDarah'];

		$query = $this->db->query("
				SELECT DTUGDU.DTUGDU_KODE_LABU, TLD.TLABUDRH_ID, TCU.TCU_ID, TPLD.TPLD_STATUS_LABU, TPLD.TPLD_STATUS_LOKASI_LABU
				FROM TRANS_UJI_GOLONGAN_DARAH_UPTD TUGDU
				JOIN DET_TRANS_UJI_GOL_DARAH_UPTD DTUGDU ON DTUGDU.TR_UJI_GOL_DARAH_UPTD_TUGDU_ID = TUGDU.TUGDU_ID
				JOIN TRANS_CROSSMATCH_UPTD TCU ON TCU.TCU_ID = TUGDU.TRANS_CROSSMATCH_UPTD_TCU_ID
				JOIN TRANS_LABU_DARAH TLD ON TLD.TLABUDRH_ID = TCU.TRANS_LABU_DRH_TLABUDRH_ID
				JOIN TRANS_PENERIMAAN_LABU_DARAH TPLD ON TPLD.TPLD_KODE_LABU = DTUGDU.DTUGDU_KODE_LABU
				WHERE COALESCE(TUGDU.TUGDU_ISBATAL, '0') = '0'
				AND TPLD.TPLD_STATUS_LOKASI_LABU IN ('3', '4', '5')
				AND TPLD.TPLD_STATUS_LABU != '7'
						AND DTUGDU.DTUGDU_KODE_LABU = '$barcodeKantongDarah'
				GROUP BY DTUGDU.DTUGDU_KODE_LABU, TLD.TLABUDRH_ID, TCU.TCU_ID, TPLD.TPLD_STATUS_LABU, TPLD.TPLD_STATUS_LOKASI_LABU
				ORDER BY TCU.TCU_ID

			");

		return $query;
	}

	public function dbGetBarcodeKantongUjiSerasi($params = array()) {
		$barcodeKantongDarah = $params['barcodeKantongDarah'];

		$query = $this->db->query("
				SELECT DTUCRU.DTUCRU_KODE_LABU, TLD.TLABUDRH_ID, TPLD.TPLD_STATUS_LABU, TPLD.TPLD_STATUS_LOKASI_LABU
				FROM TRANS_UJI_COCOK_SERASI_UPTD TUCRU
				JOIN DET_TR_UJI_COCOK_SERASI_UPTD DTUCRU ON DTUCRU.TR_UJI_COCOK_SERASI_TUCRU_ID = TUCRU.TUCRU_ID
				JOIN TRANS_CROSSMATCH_UPTD TCU ON TCU.TCU_ID = TUCRU.TRANS_CROSSMATCH_UPTD_TCU_ID
				JOIN TRANS_LABU_DARAH TLD ON TLD.TLABUDRH_ID = TCU.TRANS_LABU_DRH_TLABUDRH_ID
				JOIN TRANS_PENERIMAAN_LABU_DARAH TPLD ON TPLD.TPLD_KODE_LABU = DTUCRU.DTUCRU_KODE_LABU
				WHERE COALESCE(TUCRU.TUCRU_ISBATAL, '0') = '0'
				AND DTUCRU.DTUCRU_KODE_LABU = '$barcodeKantongDarah'
				AND TPLD.TPLD_STATUS_LOKASI_LABU IN ('3', '4', '5')
				AND TPLD.TPLD_STATUS_LABU != '7'
				GROUP BY DTUCRU.DTUCRU_KODE_LABU, TLD.TLABUDRH_ID, TPLD.TPLD_STATUS_LABU, TPLD.TPLD_STATUS_LOKASI_LABU


			");

		return $query;
	}

	public function dbCekStatusDistribusi($params) {
		$tkpasId = $params['tkpasId'];
		$barcodeKantongDarah = $params['barcodeKantongDarah'];

		$query = $this->db->query("
			SELECT DTLABUDRH_ID \"trIdDistribusi\"
			FROM (
				SELECT * 
				FROM TRANS_LABU_DARAH TLD
				WHERE TLD.TLABUDRH_IS_KOMPONEN = '1' AND TLD.TRANS_KUNJ_PASIEN_TKPAS_ID = $tkpasId
			) TLD
			LEFT JOIN DET_TRANS_LABU_DARAH DETLD ON DETLD.TRANS_LABU_DARAH_TLABUDRH_ID = TLD.TLABUDRH_ID
			LEFT JOIN TRANS_DISTRIBUSI_LABU_DARAH TDLD ON TDLD.TDLD_ID = DETLD.TR_DIST_LABU_DRH_TDLD_ID 
			WHERE COALESCE(DETLD.DTLABUDRH_IS_RETUR, '0') = '0'
				AND DETLD.DTLABUDRH_KODE_LABU = '$barcodeKantongDarah'
			");

		return $query;
	}

	public function dbGetInfoReaksiTransfusi($params = array()) {
		$criteria = array();
		if (!empty($params['noRm'])) {
			$noRm = $params['noRm'];
			$criteria[] = " AND TLD.TLABUDRH_NOMR = '$noRm'";
		}

		$where = '';
		if (!empty($criteria)) {
			$where .= implode(" AND ", $criteria);
		}

		$query = $this->db->query("
				SELECT TLABUDRH_NO_WO \"idWO\"
						,TDLD_NO \"noDistribusi\"
						,TO_CHAR(TDLD_TGL_REAKSI, 'DD-MM-YYYY') \"tglReaksi\"
						,REF_REAK_TRANSF_DRH_RRTD_KODE \"reaksiKode\"
						,RRTD_NAMA \"reaksiTeks\"
				FROM (
					SELECT ROW_NUMBER() OVER (PARTITION BY TLD.TLABUDRH_NOMR ORDER BY TDLD.TDLD_ID DESC
							,TLABUDRH_ID DESC) RN
							,TLABUDRH_NO_WO
							,TDLD_NO
							,TDLD_TGL_REAKSI
							,REF_REAK_TRANSF_DRH_RRTD_KODE
							,RRTD_NAMA
					FROM TRANS_DISTRIBUSI_LABU_DARAH TDLD
					JOIN TRANS_LABU_DARAH TLD ON TLD.TLABUDRH_NO_WO = TDLD.TDLD_NO_WO
					LEFT JOIN REF_REAKSI_TRANSFUSI_DARAH RRTD ON RRTD.RRTD_KODE = TDLD.REF_REAK_TRANSF_DRH_RRTD_KODE
					WHERE TDLD.TDLD_IS_REAKSI = '1'
							$where
				) TBL_REAKSI WHERE TBL_REAKSI.RN = 1			
				");

		return $query;
	}

	public function dbLoadDataCitoTanpaCrossmatch() {
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => "Tidak ada data untuk ditampilkan."
		);

		$sql = "
			SELECT	tkp.tkpas_id \"tkpasId\"
				,TO_CHAR(tkp.tkpas_tgl_reg, 'DD-MM-YYYY') \"tanggalReg\"
				,TO_CHAR(tkp.tkpas_tgl_reg, 'YYYY-MM-DD HH24:MI:SS') \"sortTanggalReg\"
				,tld.tlabudrh_nomr \"noRm\"
				,tld.tlabudrh_noreg \"noReg\"
				,INITCAP(mp.mpas_nama) \"nama\"
				,mp.mpas_gender \"jenisKelamin\"
				,TO_CHAR(mp.mpas_tgl_lhr, 'DD-MM-YYYY') \"tanggalLahir\"
				,TO_CHAR(mp.mpas_tgl_lhr, 'YYYY-MM-DD') \"sortTanggalLahir\"
				,mp.mpas_tmp_lhr  \"tempatLahir\"
				,(
					extract(year from age(now(), mp.mpas_tgl_lhr))::text || ' th'

					|| ' ' || extract(month from age(now(), mp.mpas_tgl_lhr))::text || ' bl'

					|| ' ' || extract(day from age(now(), mp.mpas_tgl_lhr))::text || ' hari'
					) as \"umur\"
				,rgd.rgd_kode \"golonganDarahKode\"
				,rgd.rgd_nama \"golonganDarahNama\"
				,COALESCE(tld.tlabudrh_rhesus_konf, tld.tlabudrh_rhesus) \"rhesus\"
				,CASE 
					WHEN COALESCE(tld.tlabudrh_rhesus_konf, tld.tlabudrh_rhesus) = '1' THEN 'Positif (+)'
					WHEN COALESCE(tld.tlabudrh_rhesus_konf, tld.tlabudrh_rhesus) = '2' THEN 'Negatif (-)'
					ELSE ''
				END \"namaRhesus\"
				,COALESCE(trr.mst_ruang_msr_kode, tkp.mst_unit_instalasi_mins_kode) \"subPolklinikKode\"
				,(
					SELECT sub_mui.mins_nama
					FROM mst_unit_instalasi sub_mui
					WHERE sub_mui.mins_kode = tkp.ref_jenis_pelayanan_rjply_kode
				) \"jenisPelayananNama\"
				,(
					SELECT sub_mui.mins_nama
					FROM mst_unit_instalasi sub_mui
					WHERE sub_mui.mins_kode = SUBSTRING(COALESCE(trr.mst_ruang_msr_kode, tkp.mst_unit_instalasi_mins_kode) FROM 1 FOR 4)
				) \"poliklinikNama\"
				,(
					SELECT sub_mui.mins_nama
					FROM mst_unit_instalasi sub_mui
					WHERE sub_mui.mins_kode = COALESCE(trr.mst_ruang_msr_kode, tkp.mst_unit_instalasi_mins_kode)
				) \"subPoliklinikNama\"
				,tspld.tspld_no_sample \"noSampel\"
				,tspld.tspld_status_verif \"statusSampel\"
				,tld.tlabudrh_id \"idWo\"
				,tspld.tspld_id \"idWoSampel\"
				/** \"1\"=On Proses, \"2\"=Ditolak,\"0\"=Work Order, \"3\"=Selesai **/
				,(CASE 
					WHEN tld.tlabudrh_status_verif  = '0' THEN 'Order'
					WHEN tld.tlabudrh_status_verif  = '1' THEN 'Sedang Diproses'
					WHEN tld.tlabudrh_status_verif  = '3' THEN 'Selesai'
					ELSE 'Ditolak'
				END) \"statusWoNama\"
				,tld.tlabudrh_jumlah_permintaan \"jumlahPermintaan\"
				--,RJD.RJDRH_NAMA \"jenisDarahNama\"
				,tld.tlabudrh_no \"noPermintaanKomponen\"
				,tld.tlabudrh_is_cito \"statusCito\"
				,CASE 
					WHEN tld.tlabudrh_is_cito = '2' THEN '1'
					ELSE '0'
				END \"isCitoTanpaCrossmatch\"
			FROM (
				SELECT MIN(sub_tld.tlabudrh_id) min_tlabudrh_id, sub_tld.tlabudrh_noreg, sub_tld.tlabudrh_no_wo
				FROM trans_labu_darah sub_tld
				JOIN trans_kunj_pasien sub_tkp ON sub_tkp.tkpas_id = sub_tld.trans_kunj_pasien_tkpas_id
				JOIN mst_pasien sub_mp ON sub_mp.mpas_norm = sub_tkp.tkpas_nomr
				WHERE DATE_TRUNC('day', sub_tkp.tkpas_tgl_reg) >= (CURRENT_DATE - INTERVAL '70 days')
				GROUP BY sub_tld.tlabudrh_noreg, sub_tld.tlabudrh_no_wo
			) tld_min
			JOIN trans_labu_darah tld ON tld.tlabudrh_id = tld_min.min_tlabudrh_id
			JOIN mst_pasien mp ON mp.mpas_norm = tld.tlabudrh_nomr
			LEFT JOIN ref_goldar rgd ON rgd.rgd_kode = COALESCE(tld.ref_goldar_rgd_kode_konf, tld.ref_goldar_rgd_kode)
			JOIN trans_kunj_pasien tkp ON tkp.tkpas_id = tld.trans_kunj_pasien_tkpas_id
			LEFT JOIN trans_ruang_rawat trr ON trr.trrwt_id = tld.trans_ruang_rawat_trrwt_id
			LEFT JOIN mst_ruang msr ON msr.mst_unit_inst_mins_kd_ref = trr.mst_ruang_msr_kode
			INNER JOIN (
				SELECT 	ROW_NUMBER()
					OVER (PARTITION BY sub_tspld.trans_labu_drh_tlabudrh_id ORDER BY sub_tspld.tspld_id DESC) AS rn
						,sub_tspld.* 
				FROM trans_sample_pasien_labu_darah sub_tspld
				WHERE COALESCE(sub_tspld.tspld_status_verif, '0') IN ('0', '1') /** WORK ORDER, ON PROCESS **/
					AND COALESCE(sub_tspld.tspld_isbatal, '0') = '0'

			) tspld ON tspld.trans_labu_drh_tlabudrh_id = tld.tlabudrh_id --AND tspld.rn = '1'
			WHERE   tld.tlabudrh_status_verif IN ('0', '1') /** WORK ORDER, ON PROCESS **/
				AND COALESCE(tld.tlabudrh_isbatal, '0') = '0'
				AND tld.tlabudrh_is_cito = '2'
				AND NOT EXISTS (
					SELECT trk.tregkel_id
					FROM trans_registrasi_keluar trk
					WHERE trk.trans_kunj_pasien_tkpas_id = tkp.tkpas_id
				)
			ORDER BY tkp.tkpas_tgl_reg, tspld.tspld_id DESC
		";
		$query = $this->db->query($sql);

		if($query->num_rows() > 0) {
			$response['status'] = TRUE;
			$response['data'] = $query->result_array();
			$response['msg'] = "Terdapat WO Labu darah Cito Tanpa Crossmatch";
		}


		return $response;
	}

}

/*
 * End of file trans_uji_serasi_model.php
 * Location: /application/modules/uptd/models/
 */