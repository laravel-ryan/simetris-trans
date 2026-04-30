<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class trans_status_shift_absensi_model extends MY_Model {

	public function __construct() {
		parent::__construct();
	}

	function getAllPegawai($params = array()) {
		$criteria = array();
		$arrJoin = array();

		if(isset($params['tipeNaker'])) {
			$tipeNaker = $params['tipeNaker'];
			
			$criteria[] = "tk.rjktk_tipe = '$tipeNaker'";

			$arrJoin[] = "
			left join (
				select sub_tk.*
					,rjk.*
					,row_number() over (
						partition by sub_tk.mst_peg_mpg_kode order by sub_tk.tktk_tgl_awal desc, sub_tk.tktk_tgl_surat_verif desc
						) rn
				from trans_ketenagakerjaan sub_tk
				left join ref_jenis_ketenagakerjaan rjk on rjk.rjktk_kode = sub_tk.ref_jns_tngkrj_rjktk_kode
				where sub_tk.tktk_no_sk is not null
			) tk on tk.mst_peg_mpg_kode = mp.mpg_kode and tk.rn = 1
			";
		}

		$addJoin = "";
		if(!empty($arrJoin)) {
			$addJoin = implode("", $arrJoin);
		}

		$addWhere = "";
		if(!empty($criteria)) {
			$addWhere = "AND " . implode("\nAND ", $criteria);
		}

		$query = $this->db->query("
			select 
				mp.mpg_kode,
				mp.mpg_nama,
				mp.mpg_nip,
				trim(mp.mpg_gelar_depan) as mpg_gelar_depan,
				mp.mpg_gelar_belakang,
				tup.mst_unit_msu_kode,
				tup.tup_tgl_skmulai,
				tup.tup_tgl_skakhir,			
				nvl(mp.mpg_isaktif, 0) as mpg_isaktif,
				rsp.rspg_is_outsourching as is_pegawai_outsource
			from mst_pegawai mp
			join trans_unit_pegawai tup on mp.mpg_kode = tup.mst_pegawai_mpg_kode
			join mst_unit mu on tup.mst_unit_msu_kode = mu.msu_kode
			left join ref_status_pegawai rsp on rsp.rjpg_kode = mp.ref_status_peg_rspg_kode
			$addJoin
			where mp.mpg_isaktif = '1'
				and mu.msu_isaktif = '1'
				and tup.tup_isaktif = '1'
				$addWhere
			order by mp.mpg_nama asc
		");

		return $query;
	}

	function getPegawaiByUnit($params = array()) {
		$addWhere = "";
		
		if (!empty($params['tglAwal']) && !empty($params['tglAkhir'])) {
			$tglAwal = $params['tglAwal'];
			$tglAkhir = $params['tglAkhir'];

			$addWhere = "AND (TO_DATE('$tglAwal', 'DD-MM-YYYY') <=  TRUNC(NVL(tup.tup_tgl_skakhir, LAST_DAY(ADD_MONTHS(SYSDATE, 3)))) AND TO_DATE('$tglAkhir', 'DD-MM-YYYY') >= TRUNC(NVL(tup.tup_tgl_skmulai, SYSDATE)))";
		}
		if (!empty($params['bulan']) & !empty($params['tahun'])) {
			$bulan = $params['bulan'];
			$tahun = $params['tahun'];
			$currentYear = date("Y");

			if($tahun >= $currentYear) {
				$tahunAwal = $currentYear;
			} else {
				$tahunAwal = $tahun;
			}
			
			$addWhere = "AND (TO_DATE('01-$bulan-$tahunAwal', 'DD-MM-YYYY') <=  TRUNC(NVL(tup.tup_tgl_skakhir, LAST_DAY(ADD_MONTHS(SYSDATE, 3)))) AND LAST_DAY(TO_DATE('01-$bulan-$tahun', 'DD-MM-YYYY')) >= TRUNC(NVL(tup.tup_tgl_skmulai, SYSDATE)))";
		}
		
		if(empty($addWhere)) {
		    $addWhere = "AND (TRUNC(SYSDATE) BETWEEN TRUNC(tup.tup_tgl_skmulai) AND TRUNC(NVL(tup.tup_tgl_skakhir, SYSDATE)))";
		}
		
		$criteria = array();
		if(!empty($params['setFilterPegawaiAktif'])) {
			$criteria[] = " mp.mpg_isaktif = '1' AND tup.tup_isaktif = '1'";
		}

		if(!empty($params['statusPegawai'])) {
			$statusPegawai = $params['statusPegawai'];
			if(is_array($statusPegawai)) {
				$statusPegawai = implode("', '", $statusPegawai);
				$criteria[] = "  mp.ref_status_peg_rspg_kode IN ('$statusPegawai')";
			} else {
				$criteria[] = "  mp.ref_status_peg_rspg_kode = '$statusPegawai'";
			}
		}

		$arrIdUnit = !empty($params['idUnit'])? $params['idUnit'] : array();
		if(!empty($arrIdUnit)) {
			$this->load->model('sdm/laporan_ringkas_kehadiran_model');
			$kodeSatkerHist = $this->laporan_ringkas_kehadiran_model->msuKodeArrToStr($arrIdUnit);
			$addWhere .= " AND tup.mst_unit_msu_kode IN($kodeSatkerHist)";
		}

		if(isset($params['tipeNaker'])) {
			$tipeNaker = $params['tipeNaker'];
			
			$criteria[] = "tk.rjktk_tipe = '$tipeNaker'";

			$arrJoin[] = "
			left join (
				select sub_tk.*
					,rjk.*
					,row_number() over (
						partition by sub_tk.mst_peg_mpg_kode order by sub_tk.tktk_tgl_awal desc, sub_tk.tktk_tgl_surat_verif desc
						) rn
				from trans_ketenagakerjaan sub_tk
				left join ref_jenis_ketenagakerjaan rjk on rjk.rjktk_kode = sub_tk.ref_jns_tngkrj_rjktk_kode
				where sub_tk.tktk_no_sk is not null
			) tk on tk.mst_peg_mpg_kode = mp.mpg_kode and tk.rn = 1
			";
		}

		$addJoin = "";
		if(!empty($arrJoin)) {
			$addJoin = implode("", $arrJoin);
		}

		// $addWhere = "";
		// if(!empty($criteria)) {
		// 	$addWhere = "AND " . implode("\nAND ", $criteria);
		// }		
		
		$addMainWhere = '';
		if(!empty($criteria)) {
			$addMainWhere = "WHERE " . implode(" AND ", $criteria);
		}

		$query = $this->db->query("
			select  distinct mpg_kode, mpg_nama,
				mpg_nip,
				trim(mpg_gelar_depan) as mpg_gelar_depan,
				mpg_gelar_belakang,
				mst_unit_msu_kode,
				tup.tup_tgl_skmulai,
				tup.tup_tgl_skakhir,
				nvl(mp.mpg_isaktif, 0) mpg_isaktif,
				nvl(rspg_is_outsourching, 0) as is_pegawai_outsource
			from (
				select 
					row_number() over (partition by tup.mst_pegawai_mpg_kode order by tup.tup_tgl_skmulai desc) rn
					,tup.*							
				from trans_unit_pegawai tup
				where tup.tup_id is not null
						{$addWhere}
			) tup
			join mst_pegawai mp on mp.mpg_kode = tup.mst_pegawai_mpg_kode
			left join ref_status_pegawai rsp on rsp.rjpg_kode = mp.ref_status_peg_rspg_kode
			{$addJoin}
			{$addMainWhere}
			order by mpg_nama asc
			");

		return $query;
	}

	function getAllJenisShift() {
		$this->db->select("rjs_kode, rjs_nama");
		$this->db->where("rjs_isaktif", "1");
		$this->db->from("ref_jenis_shift");
		$query = $this->db->get();

		return $query;
	}

	function getAllShift() {
		/* $sql = "
		  SELECT
		  RSK_KODE, RSK_NAMA,
		  TO_CHAR(RSK_TGL_AWAL, 'DD-MM-YYYY') RSK_TGL_AWAL,
		  TO_CHAR(RSK_TGL_AKHIR, 'DD-MM-YYYY') RSK_TGL_AKHIR,
		  MST_UNIT_MSU_KODE
		  FROM
		  REF_SHIFT
		  JOIN REF_JENIS_SHIFT ON REF_SHIFT.REF_JNS_SHIFT_RJS_KODE = REF_JENIS_SHIFT.RJS_KODE
		  WHERE RSK_ISAKTIF = '1'
		  AND RSK_TGL_AWAL IS NOT NULL
		  AND RSK_TGL_AKHIR IS NOT NULL
		  "; */
		$sql = "
            select
                rsk_kode, rsk_nama,
                to_char(rsk_tgl_awal, 'dd-mm-yyyy') rsk_tgl_awal,
                to_char(rsk_tgl_akhir, 'dd-mm-yyyy') rsk_tgl_akhir,
                mst_unit_msu_kode
            from
                ref_shift
                join ref_jenis_shift on ref_shift.ref_jns_shift_rjs_kode = ref_jenis_shift.rjs_kode
                where rsk_isaktif = '1'
                and (
                (trunc(rsk_tgl_awal) between trunc(to_date('01'||to_char(sysdate, 'mm-yyyy'), 'dd-mm-yyyy')) and trunc(last_day(sysdate)))
                or (trunc(rsk_tgl_akhir) between trunc(to_date('01'||to_char(sysdate, 'mm-yyyy'), 'dd-mm-yyyy')) and trunc(last_day(sysdate)))
                or (trunc(to_date('01'||to_char(sysdate, 'mm-yyyy'), 'dd-mm-yyyy')) between trunc(rsk_tgl_awal) and trunc(rsk_tgl_akhir))
                    )
                and rsk_tgl_awal is not null
                and rsk_tgl_akhir is not null
                and ref_jenis_shift.mst_unit_msu_kode is not null
                and ref_jenis_shift.rjs_isaktif = '1'
            order by rsk_nama
            ";
		$query = $this->db->query($sql);

		return $query;
	}

	function getShiftByPeriod($msuKode, $tglAwal, $tglAkhir) {

		$addWhere = "AND ( mst_unit_msu_kode = '00' ";
		if (!empty($msuKode)) {
			if ($msuKode != '00') {
				if (is_array($msuKode)) {


					$arrMsuKode = $msuKode;
				} else {
					$arrMsuKode = array($msuKode);
				}

				$addWhere .= "OR ( '#' || '";
				for ($i = 0; $i < count($arrMsuKode); $i++) {

					$addWhere .= $this->mySubstring($arrMsuKode[$i]) . '#';

					/* if ($i < count($arrMsuKode) - 1) {
						$addWhere .= "#";
					} */
				}
				$addWhere .= "' || '' LIKE '%#' || mst_unit_msu_kode || '#%' ) "; // END OF OR()


				$this->load->model('sdm/laporan_ringkas_kehadiran_model');
				$kodeSatkerHist = $this->laporan_ringkas_kehadiran_model->msuKodeArrToStr($msuKode);

				$addWhere .= " OR ref_jenis_shift.mst_unit_msu_kode IN($kodeSatkerHist)";
			}
		}
		$addWhere .= ")"; // END OF AND()

		$sql = "
			select
				rsk_kode, rsk_nama,
				to_char(rsk_tgl_awal, 'dd-mm-yyyy') rsk_tgl_awal,
				to_char(rsk_tgl_akhir, 'dd-mm-yyyy') rsk_tgl_akhir,
				mst_unit_msu_kode
			from
				ref_shift
				join ref_jenis_shift on ref_shift.ref_jns_shift_rjs_kode = ref_jenis_shift.rjs_kode
				where rsk_isaktif = '1'
				and (trunc(rsk_tgl_awal) <= trunc(to_date('$tglAkhir', 'dd-mm-yyyy')) and trunc(rsk_tgl_akhir) >= trunc(to_date('$tglAwal', 'DD-MM-YYYY')))
					and rsk_tgl_awal is not null
					and rsk_tgl_akhir is not null
					and ref_jenis_shift.mst_unit_msu_kode is not null
					and ref_jenis_shift.rjs_isaktif = '1'
				$addWhere
			ORDER BY rsk_nama
		";
		$query = $this->db->query($sql);

		return $query;
	}

	function getDataStatusShift($idPegawai, $tglAwal, $tglAkhir) {
		$query = $this->db->query("
						select
							tsp.tsp_id,
							mpg_kode,
							mpg_nama,
							rsk_kode,
							rsk_nama,
							to_char(
								tsp_tgl_awal,
								'dd-mm-yyyy'
							) tsp_tgl_awal,
							to_char(
								tsp_tgl_akhir,
								'dd-mm-yyyy'
							) tsp_tgl_akhir,
							case when (
								select distinct dtpk.mst_pegawai_mpg_kode
								from trans_personal_kehadiran tpk 
								join det_trans_personal_kehadiran dtpk on tpk.tpk_id = dtpk.tr_persnl_kehdr_tpk_id
								where tpk.tpk_is_verif = '1'
									and to_date('01-12-2020', 'dd-mm-yyyy') <= trunc(tpk.tpk_bulan) and to_date('04-01-2021', 'dd-mm-yyyy') >= trunc(tpk.tpk_bulan)
									and dtpk.ref_shift_rsk_kode = tsp.trans_shift_rsk_kode 
									and trunc(dtpk.dtpk_tanggal) between trunc(tsp_tgl_awal) and trunc(tsp_tgl_akhir)
									and dtpk.mst_pegawai_mpg_kode = mp.mpg_kode

							) is not null then '0' else '1' end allow_delete
						from trans_shift_pegawai tsp
						join mst_pegawai mp on tsp.mst_pegawai_mpg_kode = mp.mpg_kode
						left join ref_shift rs on tsp.trans_shift_rsk_kode = rs.rsk_kode
						where
							tsp.mst_pegawai_mpg_kode = '$idPegawai'
				and to_date('$tglAwal', 'dd-mm-yyyy') <= trunc(tsp_tgl_akhir) and to_date('$tglAkhir', 'dd-mm-yyyy') >= trunc(tsp_tgl_awal)
			group by
				tsp.tsp_id,
				tsp.trans_shift_rsk_kode,
				mpg_kode,
				mpg_nama,
				rsk_kode,
				rsk_nama,
				tsp_tgl_awal,
				tsp_tgl_akhir
			order by
				to_date(tsp_tgl_awal, 'dd-mm-yyyy') asc
            ");
		return $query;
	}

	function getDefaultShift($idPegawai, $tglAwal, $tglAkhir) {
		$query = $this->db->query("
				select * from (
						select
							rsk_nama
						from
							trans_shift_pegawai tsp
						join ref_shift rs on tsp.trans_shift_rsk_kode = rs.rsk_kode
						where
							mst_pegawai_mpg_kode = '$idPegawai'
							and to_date('$tglAwal', 'DD-MM-YYYY') <= trunc(tsp_tgl_akhir)
							and to_date('$tglAkhir', 'DD-MM-YYYY') >= trunc(tsp_tgl_awal)
							and rs.rsk_isaktif = '1'
							order by tsp.tsp_id desc
						)
				where rownum = 1
			");

		return $query;
	}

	function getDataGantiShift($idPegawai, $tglAwal, $tglAkhir) {
		$query = $this->db->query("
			select
				distinct(tushift_id),
				to_char(tushift_tgl_awal, 'DD-MM-YYYY') tglawal,
				to_char(tushift_tgl_akhir, 'DD-MM-YYYY') tglakhir,
				(
					select
						rsk_nama
					from
						trans_shift_pegawai tsp
						join ref_shift rs on tsp.trans_shift_rsk_kode = rs.rsk_kode
					where
						mst_pegawai_mpg_kode = '$idPegawai'
						and (trunc(tushift_tgl_awal) between trunc(tsp_tgl_awal) and trunc(tsp_tgl_akhir))
						and (to_date(tushift_tgl_akhir) between trunc(tsp_tgl_awal) and trunc(tsp_tgl_akhir))
						and rownum = 1
				) as shifttextlama,
				rs.rsk_kode as shiftkodebaru,
				rs.rsk_nama as shifttextbaru,
				tushift_ket_ubah,
				tushift_userupdate
			from
				trans_ubah_shift tus
				inner join ref_shift rs on tus.ref_shift_rsk_kode = rs.rsk_kode
			where
				tus.mst_pegawai_mpg_kode = '$idPegawai'
				and (
						trunc(tus.tushift_tgl_awal) <= to_date('$tglAkhir', 'DD-MM-YYYY') and to_date('$tglAwal', 'DD-MM-YYYY') <= trunc(tus.tushift_tgl_akhir)
					)
			order by tglawal
			");

		return $query;
	}

	function getAllStatusAbsen($params = array()) {
		$this->db->flush_cache(); // execute flush cache karena ditemukan bug query ini menjadi join berulang2

		if(isset($params['RSA_IS_CUTI'])) {
			$isCuti = $params['RSA_IS_CUTI'];
			$this->db->where('rsa_is_cuti', $isCuti);
		}

		$this->db->select("rsa_kode, rsa_nama, rsa_is_cuti");
		$this->db->from("ref_status_absen");
		$this->db->where("rsa_isaktif", "1");
		$this->db->where("rsa_jenis", "0");
		$query = $this->db->get();

		return$query;
	}

	function getDataAbsen($idPegawai, $tglAwal, $tglAkhir) {
		$query = $this->db->query("
			select
				tabpeg_id,
				to_char(tabpeg_tgl_awal, 'DD-MM-YYYY') as tglawal,
				to_char(tabpeg_tgl_akhir, 'DD-MM-YYYY') as tglakhir,
				rsa_kode,
				rsa_nama,
				tabpeg_alasan,
				tabpeg_userupdate,
				rsa_is_cuti,
				rsp.rspg_is_outsourching,
				mp.mpg_nama,
				dtst.dttp_id
			from
				trans_absensi_pegawai tap
				join mst_pegawai mp on mp.mpg_kode = tap.mst_pegawai_mpg_kode
				left join ref_status_absen on tap.ref_status_absen_rsa_kode = ref_status_absen.rsa_kode
				left join ref_status_pegawai rsp on rsp.rjpg_kode = mp.ref_status_peg_rspg_kode
				left join det_trans_surat_tugas_peg dtst on dtst.trans_abs_peg_tabpeg_id = tap.tabpeg_id and nvl(dtst.dttp_status_ubah, '0') != '2'
			where
				tap.mst_pegawai_mpg_kode = '$idPegawai'
				and (
						trunc(tabpeg_tgl_awal) <= to_date('$tglAkhir', 'DD-MM-YYYY') and to_date('$tglAwal', 'DD-MM-YYYY') <= trunc(tabpeg_tgl_akhir)
					)
				and nvl(tabpeg_isbatal, '0') = '0'
			order by to_char(tabpeg_tgl_awal, 'YYYYMMDD')
			");

		return $query;
	}

	//**************************************************************************
	//**************************************************************************
	//**************************************************************************
//    function getDataJenisShift($kodeUnit) {
//        $this->db->select("
//            RJS_KODE ID, RJS_NAMA NAMA, NVL(RJS_ISAKTIF, 0) ISAKTIF,
//            MST_UNIT_MSU_KODE MSUKODE
//            ", FALSE);
//        $this->db->from("REF_JENIS_SHIFT");
//        $this->db->like("MST_UNIT_MSU_KODE", $kodeUnit, 'after');
//        $query = $this->db->get();
//
//        return $query;
//    }
//
//    function getDataShift($idJenisShift) {
//        $this->db->select("
//            RSK_KODE ID, RSK_NAMA NAMA, TO_CHAR(RSK_TGL_AWAL, 'DD/MM/YYYY') TGLAWAL, TO_CHAR(RSK_TGL_AKHIR, 'DD/MM/YYYY') TGLAKHIR,
//            NVL(RSK_ISAKTIF, 0) ISAKTIF,
//            RSK_STATUS_WAKTU STATUSWAKTUKODE,
//            CASE
//                WHEN RSK_STATUS_WAKTU = '1' THEN 'Pagi'
//                WHEN RSK_STATUS_WAKTU = '2' THEN 'Siang'
//                WHEN RSK_STATUS_WAKTU = '3' THEN 'Malam'
//                WHEN RSK_STATUS_WAKTU = '4' THEN 'Subuh'
//                ELSE
//                    'Invalid'
//            END AS STATUSWAKTUTEXT
//            ", FALSE);
//        $this->db->from("REF_SHIFT");
//        $this->db->where("REF_JNS_SHIFT_RJS_KODE", $idJenisShift);
//        $query = $this->db->get();
//
//        return $query;
//    }
//
//    function getDataShiftDay($idShift) {
//        $this->db->select("
//            MSHARI_KODE ID, REF_HARI_RHARI_KODE HARIKODE, RHARI_NAMA HARITEXT,
//            REF_SHIFT_RSK_KODE SHIFTKODE, TO_CHAR(MSHARI_JAM_MULAI, 'HH24:MI:SS') JAMMULAI, TO_CHAR(MSHARI_JAM_SELESAI, 'HH24:MI:SS') JAMSELESAI,
//            MSHARI_TIPE_SHIFT TIPESHIFTKODE,
//            CASE
//                WHEN MSHARI_TIPE_SHIFT = '0' THEN 'Libur'
//                WHEN MSHARI_TIPE_SHIFT = '1' THEN 'Normal'
//                WHEN MSHARI_TIPE_SHIFT = '2' THEN 'Overtime'
//                ELSE
//                    'Invalid'
//            END AS TIPESHIFTTEXT,
//            MSHARI_TOLERANSI TOLERANSI
//            ", FALSE);
//        $this->db->from("MST_SHIFT_HARI");
//        $this->db->join("REF_HARI", "MST_SHIFT_HARI.REF_HARI_RHARI_KODE = REF_HARI.RHARI_KODE", "LEFT");
//        $this->db->join("REF_SHIFT", "MST_SHIFT_HARI.REF_SHIFT_RSK_KODE = REF_SHIFT.RSK_KODE", "LEFT");
//        $this->db->where("REF_SHIFT_RSK_KODE", $idShift);
//        $query = $this->db->get();
//
//        return $query;
//    }
//
//    function getAllHari() {
//        $this->db->select("RHARI_KODE, RHARI_NAMA");
//        $this->db->from("REF_HARI");
//        $query = $this->db->get();
//
//        return $query;
//    }
//
//    public function insert($arrData) {
//        $this->db->trans_begin();
//
//        for ($i = 0; $i < count($arrData); $i++) {
//
//            if ($arrData[$i]['NEWROW'] == 'true') {
//                if ($arrData[$i]['DELETEDROW'] != 'true') {
//                    unset($arrData[$i]['DELETEDROW']);
//                    unset($arrData[$i]['NEWROW']);
//                    unset($arrData[$i]['RJS_KODE']);
//
//                    $rjsKode = getNextId('REF_JENIS_SHIFT', 'RJS_KODE');
//                    $this->db->set('RJS_KODE', $rjsKode, FALSE);
//                    $this->db->set('RJS_LASTUPDATE', 'SYSDATE', FALSE);
//
//                    // INSERT KE TABEL REF_JENIS_SHIFT
//                    $this->db->insert('REF_JENIS_SHIFT', $arrData[$i]);
//                }
//            } else if ($arrData[$i]['DELETEDROW'] == 'true') {
//                if ($arrData[$i]['RJS_KODE'] != NULL) {
//                    $this->db->delete('REF_JENIS_SHIFT', array('RJS_KODE' => $arrData[$i]['RJS_KODE']));
//                }
//            } else {
//                unset($arrData[$i]['DELETEDROW']);
//                unset($arrData[$i]['NEWROW']);
//
//                $this->db->set('RJS_LASTUPDATE', 'SYSDATE', FALSE);
//                $this->db->where('RJS_KODE', $arrData[$i]['RJS_KODE']);
//
//                $this->db->update('REF_JENIS_SHIFT', $arrData[$i]);
//            }
//        }
//
//        if ($this->db->trans_status() === FALSE) {
//            $this->db->trans_rollback();
//            return FALSE;
//        } else {
//            $this->db->trans_commit();
//            return TRUE;
//        }
//    }
//
//    public function insertShift($arrData) {
//        $this->db->trans_begin();
//
//        for ($i = 0; $i < count($arrData); $i++) {
//
//            if ($arrData[$i]['NEWROW'] == 'true') {
//                if ($arrData[$i]['DELETEDROW'] != 'true') {
//                    unset($arrData[$i]['DELETEDROW']);
//                    unset($arrData[$i]['NEWROW']);
//                    unset($arrData[$i]['RSK_KODE']);
//
//                    $rskKode = getNextId('REF_SHIFT', 'RSK_KODE');
//                    $this->db->set('RSK_KODE', $rskKode, FALSE);
//                    $this->db->set('RSK_TGL_AWAL', "TO_DATE('" . $arrData[$i]['RSK_TGL_AWAL'] . "', 'DD/MM/YYYY')", FALSE);
//                    $this->db->set('RSK_TGL_AKHIR', "TO_DATE('" . $arrData[$i]['RSK_TGL_AKHIR'] . "', 'DD/MM/YYYY')", FALSE);
//
//                    unset($arrData[$i]['RSK_TGL_AWAL']);
//                    unset($arrData[$i]['RSK_TGL_AKHIR']);
//
//                    $this->db->set('RSK_LASTUPDATE', 'SYSDATE', FALSE);
//
//                    // INSERT KE TABEL REF_JENIS_SHIFT
//                    $this->db->insert('REF_SHIFT', $arrData[$i]);
//                }
//            } else if ($arrData[$i]['DELETEDROW'] == 'true') {
//                if ($arrData[$i]['RSK_KODE'] != NULL) {
//                    $this->db->delete('REF_SHIFT', array('RSK_KODE' => $arrData[$i]['RSK_KODE']));
//                }
//            } else {
//                unset($arrData[$i]['DELETEDROW']);
//                unset($arrData[$i]['NEWROW']);
//
//                $this->db->set('RSK_TGL_AWAL', "TO_DATE('" . $arrData[$i]['RSK_TGL_AWAL'] . "', 'DD/MM/YYYY')", FALSE);
//                $this->db->set('RSK_TGL_AKHIR', "TO_DATE('" . $arrData[$i]['RSK_TGL_AKHIR'] . "', 'DD/MM/YYYY')", FALSE);
//
//                unset($arrData[$i]['RSK_TGL_AWAL']);
//                unset($arrData[$i]['RSK_TGL_AKHIR']);
//
//                $this->db->set('RSK_LASTUPDATE', 'SYSDATE', FALSE);
//                $this->db->where('RSK_KODE', $arrData[$i]['RSK_KODE']);
//
//                $this->db->update('REF_SHIFT', $arrData[$i]);
//            }
//        }
//
//        if ($this->db->trans_status() === FALSE) {
//            $this->db->trans_rollback();
//            return FALSE;
//        } else {
//            $this->db->trans_commit();
//            return TRUE;
//        }
//    }
//
	public function insertDetailShift($arrData) {
		$this->db->trans_begin();

		for ($i = 0; $i < count($arrData); $i++) {

			if ($arrData[$i]['NEWROW'] == 'true') {
				if ($arrData[$i]['DELETEDROW'] != 'true') {
					unset($arrData[$i]['DELETEDROW']);
					unset($arrData[$i]['NEWROW']);
					unset($arrData[$i]['UPDATEDROW']);
					unset($arrData[$i]['TSP_ID']);

					$pk = $this->db->query("SELECT SC_TRANS_SHIFT_PEGAWAI.NEXTVAL NEXTVAL FROM DUAL")->row()->NEXTVAL;
					$this->db->set('tsp_id', $pk, FALSE);
					$this->db->set('tsp_tgl_awal', "TO_DATE('" . $arrData[$i]['TSP_TGL_AWAL'] . "', 'DD-MM-YYYY')", FALSE);
					$this->db->set('tsp_tgl_akhir', "TO_DATE('" . $arrData[$i]['TSP_TGL_AKHIR'] . "', 'DD-MM-YYYY')", FALSE);

					unset($arrData[$i]['TSP_TGL_AWAL']);
					unset($arrData[$i]['TSP_TGL_AKHIR']);

					$this->db->set('tsp_lastupdate', 'SYSDATE', FALSE);

					// INSERT KE TABEL REF_JENIS_SHIFT
					$this->db->insert('trans_shift_pegawai', $arrData[$i]);
				}
			} else if ($arrData[$i]['DELETEDROW'] == 'true') {
				if ($arrData[$i]['TSP_ID'] != NULL) {
					$this->db->delete('trans_shift_pegawai', array('tsp_id' => $arrData[$i]['TSP_ID']));
				}
			} else if ($arrData[$i]['UPDATEDROW'] == 'true') {
				unset($arrData[$i]['DELETEDROW']);
				unset($arrData[$i]['NEWROW']);
				unset($arrData[$i]['UPDATEDROW']);

				$this->db->set('tsp_tgl_awal', "TO_DATE('" . $arrData[$i]['TSP_TGL_AWAL'] . "', 'DD-MM-YYYY')", FALSE);
				$this->db->set('tsp_tgl_akhir', "TO_DATE('" . $arrData[$i]['TSP_TGL_AKHIR'] . "', 'DD-MM-YYYY')", FALSE);

				unset($arrData[$i]['TSP_TGL_AWAL']);
				unset($arrData[$i]['TSP_TGL_AKHIR']);

				$this->db->set('tsp_lastupdate', 'SYSDATE', FALSE);
				$this->db->where('tsp_id', $arrData[$i]['TSP_ID']);

				$this->db->update('trans_shift_pegawai', $arrData[$i]);
			}
		}

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			return FALSE;
		} else {
			$this->db->trans_commit();
			return TRUE;
		}
	}

	function insertUbahShift($arrData) {
		$this->db->trans_begin();

		$pk = $this->db->query("SELECT SC_TRANS_UBAH_SHIFT.NEXTVAL NEXTVAL FROM DUAL")->row()->NEXTVAL;
		$this->db->set('tushift_id', $pk, FALSE);

		$this->db->set('tushift_tgl_awal', "TO_DATE('" . $arrData['TUSHIFT_TGL_AWAL'] . "', 'DD-MM-YYYY')", FALSE);
		$this->db->set('tushift_tgl_akhir', "TO_DATE('" . $arrData['TUSHIFT_TGL_AKHIR'] . "', 'DD-MM-YYYY')", FALSE);
		$this->db->set('tushift_lastupdate', 'SYSDATE', FALSE);

		unset($arrData['TUSHIFT_ID']);
		unset($arrData['TUSHIFT_TGL_AWAL']);
		unset($arrData['TUSHIFT_TGL_AKHIR']);

		// INSERT KE TABEL REF_JENIS_SHIFT
		$this->db->insert('trans_ubah_shift', $arrData);

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			return FALSE;
		} else {
			$this->db->trans_commit();
			return TRUE;
		}
	}

	function updateUbahShift($arrData) {
		$this->db->trans_begin();

		$this->db->set('tushift_tgl_awal', "TO_DATE('" . $arrData['TUSHIFT_TGL_AWAL'] . "', 'DD-MM-YYYY')", FALSE);
		$this->db->set('tushift_tgl_akhir', "TO_DATE('" . $arrData['TUSHIFT_TGL_AKHIR'] . "', 'DD-MM-YYYY')", FALSE);
		$this->db->set('tushift_lastupdate', 'SYSDATE', FALSE);

		unset($arrData['TUSHIFT_TGL_AWAL']);
		unset($arrData['TUSHIFT_TGL_AKHIR']);

		// INSERT KE TABEL REF_JENIS_SHIFT
		$this->db->where('tushift_id', $arrData['TUSHIFT_ID']);
		$this->db->update('trans_ubah_shift', $arrData);

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			return FALSE;
		} else {
			$this->db->trans_commit();
			return TRUE;
		}
	}

	function insertDataAbsen($arrData) {
		$this->db->trans_begin();


		$pk = $this->db->query("SELECT SC_TRANS_ABSENSI_PEGAWAI.NEXTVAL NEXTVAL FROM DUAL")->row()->NEXTVAL;
		$this->db->set('tabpeg_id', $pk, FALSE);

		$this->db->set('tabpeg_tgl_awal', "TO_DATE('" . $arrData['TABPEG_TGL_AWAL'] . "', 'DD-MM-YYYY')", FALSE);
		$this->db->set('tabpeg_tgl_akhir', "TO_DATE('" . $arrData['TABPEG_TGL_AKHIR'] . "', 'DD-MM-YYYY')", FALSE);

		unset($arrData['TABPEG_ID']);
		unset($arrData['TABPEG_TGL_AWAL']);
		unset($arrData['TABPEG_TGL_AKHIR']);

		$this->db->set('tpbyr_insertdate', 'SYSDATE', FALSE);
		$this->db->set('tabpeg_lastupdate', 'SYSDATE', FALSE);

		// INSERT KE TABEL REF_JENIS_SHIFT
		$this->db->insert('trans_absensi_pegawai', $arrData);

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			return FALSE;
		} else {
			$this->db->trans_commit();
			return TRUE;
		}
	}

	function updateDataAbsen($arrData) {
		$this->db->trans_begin();

		$this->db->set('tabpeg_tgl_awal', "TO_DATE('" . $arrData['TABPEG_TGL_AWAL'] . "', 'DD-MM-YYYY')", FALSE);
		$this->db->set('tabpeg_tgl_akhir', "TO_DATE('" . $arrData['TABPEG_TGL_AKHIR'] . "', 'DD-MM-YYYY')", FALSE);

		unset($arrData['TABPEG_TGL_AWAL']);
		unset($arrData['TABPEG_TGL_AKHIR']);

		$this->db->set('tpbyr_insertdate', 'SYSDATE', FALSE);
		$this->db->set('tabpeg_lastupdate', 'SYSDATE', FALSE);

		// INSERT KE TABEL REF_JENIS_SHIFT
		$this->db->where('tabpeg_id', $arrData['TABPEG_ID']);
		$this->db->update('trans_absensi_pegawai', $arrData);

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			return FALSE;
		} else {
			$this->db->trans_commit();
			return TRUE;
		}
	}

	function deleteDetailShiftRow($idTrans) {
		$this->db->where('tsp_id', $idTrans);
		$delete = $this->db->delete('trans_shift_pegawai');

		return $delete;
	}

	function deleteHistoryGantiShift($idTrans) {
		$this->db->where('tushift_id', $idTrans);
		$delete = $this->db->delete('trans_ubah_shift');

		return $delete;
	}

	function deleteHistoryAbsen($idTrans) {
		$this->db->where('tabpeg_id', $idTrans);
		$delete = $this->db->delete('trans_absensi_pegawai');

		return $delete;
	}

	function getDataCekUbahShift($kodePegawai, $tglAwal, $tglAkhir, $tipeAksi = 'create', $shiftId = null) {
		$addWhere = '';
		if ($tipeAksi == 'update') {
			$addWhere .= "AND tushift_id != $shiftId";
		}
		$query = $this->db->query("
			SELECT TO_CHAR(tushift_tgl_awal, 'DD-MM-YYYY') AS tushift_tgl_awal, TO_CHAR(tushift_tgl_akhir,'DD-MM-YYYY') AS tushift_tgl_akhir
			FROM trans_ubah_shift
			WHERE mst_pegawai_mpg_kode = '$kodePegawai'
			AND  (TO_DATE('$tglAwal', 'DD-MM-YYYY') BETWEEN TRUNC(tushift_tgl_awal) AND TRUNC(tushift_tgl_akhir)
			OR TO_DATE('$tglAkhir', 'DD-MM-YYYY') BETWEEN TRUNC(tushift_tgl_awal) AND TRUNC(tushift_tgl_akhir)
			OR TRUNC(tushift_tgl_awal) BETWEEN TO_DATE('$tglAwal', 'DD-MM-YYYY') AND TO_DATE('$tglAkhir', 'DD-MM-YYYY')
                ) $addWhere
            ");

		return $query;
	}

	function getDataCekAbsen($kodePegawai, $tglAwal, $tglAkhir, $tipeAksi = 'create', $tabpegId = null) {
		$addWhere = '';
		if ($tipeAksi == 'update') {
			$addWhere .= "AND tabpeg_id != $tabpegId";
		}
		$query = $this->db->query("
			SELECT TO_CHAR(tabpeg_tgl_awal, 'DD-MM-YYYY') AS tabpeg_tgl_awal, TO_CHAR(tabpeg_tgl_akhir,'DD-MM-YYYY') AS tabpeg_tgl_akhir
			FROM trans_absensi_pegawai
			WHERE mst_pegawai_mpg_kode = '$kodePegawai'
			AND  (TO_DATE('$tglAwal', 'DD-MM-YYYY') BETWEEN TRUNC(tabpeg_tgl_awal) AND TRUNC(tabpeg_tgl_akhir)
			OR TO_DATE('$tglAkhir', 'DD-MM-YYYY') BETWEEN TRUNC(tabpeg_tgl_awal) AND TRUNC(tabpeg_tgl_akhir)
			OR TRUNC(tabpeg_tgl_awal) BETWEEN TO_DATE('$tglAwal', 'DD-MM-YYYY') AND TO_DATE('$tglAkhir', 'DD-MM-YYYY')
			) AND NVL(tabpeg_isbatal, '0') = '0'
			$addWhere
            ");

		return $query;
	}

	function getJamMulaiSelesaiByShiftKode($tglAwal, $tglAkhir, $kodeShift) {
		$query = $this->db->query("
																select
																to_char(to_date('$tglAwal' ||' ' || to_char(msh.mshari_jam_mulai, 'HH24:MI'), 'dd-mm-yyyy hh24:mi'), 'YYYYMMDDHH24MI') as jam_mulai
																,case when TO_DATE(TO_CHAR(msh.mshari_jam_mulai, 'HH24:MI'), 'HH24:MI') <= TO_DATE('00:00', 'HH24:MI') AND TO_DATE('00:00', 'HH24:MI') <= TO_DATE(TO_CHAR(msh.mshari_jam_selesai, 'HH24:MI'), 'HH24:MI')
																				then to_char(to_date(to_char(to_date('$tglAkhir', 'dd-mm-yyyy')+1, 'dd-mm-yyyy') ||' ' || to_char(msh.mshari_jam_selesai, 'HH24:MI'), 'dd-mm-yyyy hh24:mi'), 'YYYYMMDDHH24MI')
                                        ELSE
																					to_char(to_date('$tglAkhir' ||' ' || to_char(msh.mshari_jam_selesai, 'HH24:MI'), 'dd-mm-yyyy hh24:mi'), 'YYYYMMDDHH24MI')
																end as jam_selesai
																from ref_shift rs
																join (select sub_msh.mshari_jam_mulai,
																	sub_msh.mshari_jam_selesai,
																	sub_msh.ref_shift_rsk_kode
																from mst_shift_hari sub_msh
																where sub_msh.mshari_tipe_shift = '1'
																and sub_msh.ref_shift_rsk_kode  = '$kodeShift'
																group by sub_msh.mshari_jam_mulai,
																	sub_msh.mshari_jam_selesai,
																	sub_msh.ref_shift_rsk_kode) msh on rs.rsk_kode = msh.ref_shift_rsk_kode
																where rsk_kode = '$kodeShift'
                            ");

		return $query;
	}

	function mySubstring($string = '') {
		$strlen = strlen($string);

		$data = $string;

		if ($strlen > 2) {
			$data .= '#';
			$data .= $this->mySubstring(substr($string, 0, $strlen - 2));
		}

		return $data;
	}
	
	function dbGetCuti($arrParams = array()) {
		if(!empty($arrParams['kodePegawai'])) {
			$kodePegawai = $arrParams['kodePegawai'];
			$tanggalAwal = $arrParams['tanggalAwal'];
			$tanggalAkhir = $arrParams['tanggalAkhir'];
			
			$query = $this->db->query("
						select	to_char(tap.tabpeg_tgl_awal, 'DD-MM-YYYY') tabpeg_tgl_awal
								,to_char(tap.tabpeg_tgl_akhir, 'DD-MM-YYYY') tabpeg_tgl_akhir
						from trans_absensi_pegawai tap
						join ref_status_absen rsa on rsa.rsa_kode = tap.ref_status_absen_rsa_kode
						where tap.mst_pegawai_mpg_kode = '$kodePegawai'
								and rsa.rsa_is_cuti = '1'
								and tap.ref_status_absen_rsa_kode = " . RSA_CUTI_TAHUNAN . "
								and (trunc(tap.tabpeg_tgl_awal) <= to_date('$tanggalAkhir', 'DD-MM-YYYY') and trunc(tap.tabpeg_tgl_akhir) >= to_date('$tanggalAwal', 'DD-MM-YYYY'))
								and nvl(tap.tabpeg_isbatal, '0') = '0'

						order by tap.tabpeg_id desc			
					");

			return $query;
		} else {
			return FALSE;
		}
	}

	function dbCekPengajuanCutiByParams($arrParams = array()) {
		$idTransShift = $arrParams['idTrans'];

		$query = $this->db->query("
			select (
				select count(tuc.tuc_id) from trans_usulan_cuti tuc
				where tuc.mst_pegawai_mpg_kode = tsp.mst_pegawai_mpg_kode
					and (tuc.tuc_tgl_mulai <= tsp.tsp_tgl_akhir and tuc.tuc_tgl_selesai >= tsp.tsp_tgl_awal)
					and tuc.tuc_is_batal = '0'
			) jml_pengajuan_cuti
			,to_char(tsp.tsp_tgl_awal, 'DD-MM-YYYY') as tsp_tgl_awal
			,to_char(tsp.tsp_tgl_akhir, 'DD-MM-YYYY') as tsp_tgl_akhir
			from trans_shift_pegawai tsp
			where tsp.tsp_id = '$idTransShift'
		");

		return $query;
	}

	function dbGetDataShiftHari($params = array()) {
		$kodeShift = $params['kodeShift'];

		$query = $this->db->query("
			select rs.rsk_kode
				,rs.rsk_nama as nama_shift
				,rh.rhari_nama as nama_hari
				,to_char(msh.mshari_jam_mulai, 'HH24:MI') as jam_mulai
				,to_char(msh.mshari_jam_selesai, 'HH24:MI') as jam_selesai
				,case 
					when msh.mshari_tipe_shift = '0' then 'Libur'
					when msh.mshari_tipe_shift = '1' then 'Normal'
					else '-'
				end nama_tipe_shift
			from ref_shift rs
			join mst_shift_hari msh on msh.ref_shift_rsk_kode = rs.rsk_kode
			left join ref_hari rh on rh.rhari_kode = msh.ref_hari_rhari_kode
			where rs.rsk_kode = '$kodeShift'			
		");

		return $query;
	}

	function dbCekTanggalDuplikat($params = array()) {
		$response = array(
			'status' => FALSE,
			'msg' => "Parameter yg dikirim tidak valid.",
		);

		$arrTglAwal = array_column($params, 'TSP_TGL_AWAL');
		$arrTglAkhir = array_column($params, 'TSP_TGL_AKHIR');
		$arrKodePegawai = array_column($params, 'MST_PEGAWAI_MPG_KODE');
		$isNewRow = array_column($params, 'NEWROW');
		$kodePegawai = $arrKodePegawai[0];

		$criteria = array();
		foreach($arrKodePegawai as $key => $row) {
			$tanggalAwal = $arrTglAwal[$key];
			$tanggalAkhir = $arrTglAkhir[$key];
			$criteria[] = "tsp.tsp_tgl_awal <= TO_DATE('{$tanggalAwal}', 'DD-MM-YYYY') AND tsp.tsp_tgl_akhir >= TO_DATE('{$tanggalAkhir}', 'DD-MM-YYYY')";
		}

		$strCriteria = "";
		if(empty($criteria)) {

			return $response;
		}

		$strCriteria = implode(" OR ", $criteria);
		$query = $this->db->query("
			select listagg(tgl_duplikat, '; ') within group (order by tsp_tgl_awal) tgl_duplikat
			from (
				select to_char(tsp.tsp_tgl_awal, 'DD-MM-YYYY') || ' s.d. ' || to_char(tsp.tsp_tgl_akhir, 'DD-MM-YYYY') as tgl_duplikat
					,tsp.tsp_tgl_awal
				from trans_shift_pegawai tsp
				where tsp.mst_pegawai_mpg_kode = '{$kodePegawai}'
					and (
						$strCriteria
					)
			)
		");

		$tanggalDuplikat = $query->row()->tgl_duplikat;
		if(!empty($tanggalDuplikat)) {
			$response['status'] = TRUE;
			$response['msg'] = "Terdapat tanggal yang beririsan dengan data yang sudah tersimpan: {$tanggalDuplikat}.<br>Transaksi simpan tidak dapat dilanjutkan.";
		} else {
			$response['msg'] = "Tidak ada data tanggal yang beririsan.";
		}

		return $response;
	}

}

/*
 * End of file trans_status_shift_absensi_model.php
 * Location: /application/modules/sdm/models/mst_pegawai_model.php
 */