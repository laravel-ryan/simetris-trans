<?php

/**
 * Model for Transaksi Distribusi Labu Darah
 *
 * Date        Author           Description
 * ----------  ---------------  ------------------------------------
 * 17-01-2017  Tri Adi          Initial
 */
if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Trans_permintaan_model extends MY_Model {

	public function __construct() {
		parent::__construct();
	}

	/** Cari data pasien calon WO labu darah */
	function getDataPasien($post) {

		$where = "";
		if (!empty($post['inputCariTglRegAwal']) || !empty($post['inputCariTglRegAkhir'])) {
			if (empty($post['inputCariTglRegAwal'])) {
				$where .= " AND TKP.TKPAS_TGL_REG = TO_DATE('" . $post['inputCariTglRegAkhir'] . " 00:00','DD-MM-YYYY HH24:MI')";
			} else if (empty($post['inputCariTglRegAkhir'])) {
				$where .= " AND TKP.TKPAS_TGL_REG = TO_DATE('" . $post['inputCariTglRegAwal'] . " 00:00','DD-MM-YYYY HH24:MI')";
			} else {
				$where .= " AND TKP.TKPAS_TGL_REG BETWEEN TO_DATE('" . $post['inputCariTglRegAwal'] . " 00:00','DD-MM-YYYY HH24:MI') AND TO_DATE('" . $post['inputCariTglRegAkhir'] . " 23:59','DD-MM-YYYY HH24:MI')";
			}
		}
		if (!empty($post['inputCariNoRm'])) {
			$where .= " AND TKP.TKPAS_NOMR = '" . formatRealNumber($post['inputCariNoRm']) . "'";
		}
		if (!empty($post['inputCariNoReg'])) {
			$where .= " AND TKP.TKPAS_NOREG = '" . formatRealNumber($post['inputCariNoReg']) . "'";
		}
		if (!empty($post['inputCariNama'])) {
			$where .= " AND LOWER(MP.MPAS_NAMA) LIKE LOWER('%" . str_replace("'", "", $post['inputCariNama']) . "%')";
		}
		if (!empty($post['inputCariPelayanan'])) {
			$where .= " AND TKP.REF_JENIS_PELAYANAN_RJPLY_KODE = '" . $post['inputCariPelayanan'] . "'";
		}
		if (!empty($post['inputCariInstalasi'])) {
			$where .= " AND MUIP.MINS_KODE = '" . $post['inputCariInstalasi'] . "'";
		}
		if (!empty($post['inputCariPoli'])) {
			$where .= " AND TKP.MST_UNIT_INSTALASI_MINS_KODE = '" . $post['inputCariPoli'] . "'";
		}
		if (!empty($post['inputCariKamar'])) {
			$where .= " AND MK.MKRWT_KODE = '" . $post['inputCariKamar'] . "'";
		}
		$whereWo = '';
		if (!empty($post['inputIdWo'])) {
			$whereWo = " AND TLABUDRH_ID = " . $post['inputIdWo'];
		}

		$query = $this->db->query("
            SELECT
                TKP.TKPAS_NOREG AS NOREG
                ,TKP.TKPAS_ID AS ID_KUNJ
                ,TO_CHAR(TKP.TKPAS_TGL_REG,'DD-MM-YYYY') AS TGL_REG
                ,TO_CHAR(TKP.TKPAS_TGL_REG,'DD-MM-YYYY HH24:MI:SS') AS TGL_JAM_REG
                ,TKP.TKPAS_NOMR AS NORM
                ,MP.MPAS_NAMA AS NAMA
                ,MUIP.MINS_NAMA AS INST
                ,CASE WHEN TKP.REF_JENIS_PELAYANAN_RJPLY_KODE = '" . JNS_PLY_INAP . "' THEN MR.MST_UNIT_INST_MINS_KD_REF ELSE MUI.MINS_KODE END AS RUANG_KODE
                ,CASE WHEN TKP.REF_JENIS_PELAYANAN_RJPLY_KODE = '" . JNS_PLY_INAP . "' THEN MR.MSR_NAMA ELSE MUI.MINS_NAMA END AS RUANG
                ,COALESCE(MK.MKRWT_NAMA,'-') AS KAMAR
                ,COALESCE(RKI.RKLS_NAMA,RK.RKLS_NAMA) AS KELAS
                ,TO_CHAR(MP.MPAS_TGL_LHR,'DD-MM-YYYY') AS TGL_LAHIR
                ,(
                    EXTRACT(YEAR FROM AGE(NOW(), MP.MPAS_TGL_LHR))::TEXT || ' th'
                    || ' ' || EXTRACT(MONTH FROM AGE(NOW(), MP.MPAS_TGL_LHR))::TEXT || ' bl'
                    || ' ' || EXTRACT(DAY FROM AGE(NOW(), MP.MPAS_TGL_LHR))::TEXT || ' hari'
                ) AS UMUR
                ,MP.MPAS_ALAMAT AS ALAMAT
                ,COALESCE(TLD.TLABUDRH_ID,0) AS ID_WO
                ,TLD.TLABUDRH_NO AS NO_WO
                ,TO_CHAR(TLD.TLABUDRH_TGL_REQ,'DD-MM-YYYY') AS TGL_WO
                ,TO_CHAR(TLD.TLABUDRH_TGL_REQ,'HH24:MI') AS JAM_WO
                ,COALESCE(TLD.REF_GOLDAR_RGD_KODE, MP.REF_GOLDAR_RGD_KODE) AS GOLDAR
                ,COALESCE(TLD.TLABUDRH_RHESUS, MP.MPAS_RHESUS) AS RHESUS
                ,CASE WHEN MP.MPAS_RHESUS = '1' THEN 'Positif' WHEN MP.MPAS_RHESUS = '2' THEN 'Negatif' ELSE ' ' END AS RHESUS_NAMA
                ,TLD.REF_JENIS_DARAH_RJDRH_KODE AS KOMP_DARAH
                ,COALESCE(TLD.TLABUDRH_JUMLAH_PERMINTAAN,0) AS JML_REQ
                ,COALESCE(DTL.CNT,0) AS JML_DIST
                ,COALESCE(TLD.MST_PEGAWAI_MPG_KODE,'') AS DOKTER
                ,TLD.TLABUDRH_PENGAMBIL AS PENGAMBIL
                ,TO_CHAR(TLD.TLABUDRH_TGL_PAKAI,'DD-MM-YYYY') AS TGL_DIST
                ,TO_CHAR(TLD.TLABUDRH_TGL_PAKAI,'HH24:MI:SS') AS JAM_DIST
                ,TRR.TRRWT_ID AS ID_TR_RUANG_RAWAT
                ,(
                    SELECT STRING_AGG(TCB2.REF_CR_BYR_RCB_KODE, ', ' ORDER BY TCB2.TCBYR_NO_URUT ASC)
                    FROM TRANS_CARA_BAYAR TCB2
                    WHERE TCB2.TRANS_KUNJ_PASIEN_TKPAS_ID = CASE
                        WHEN (SELECT COUNT(*) FROM TRANS_CARA_BAYAR WHERE TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID) > 0
                        THEN TKP.TKPAS_ID
                        ELSE TKP.TKPAS_ID_UTAMA
                    END
                ) AS KODE_CARA_BAYAR
                ,(
                    SELECT STRING_AGG(RCB2.RCB_NAMA, ', ' ORDER BY TCB2.TCBYR_NO_URUT ASC)
                    FROM TRANS_CARA_BAYAR TCB2
                    INNER JOIN REF_CARA_BAYAR RCB2 ON RCB2.RCB_KODE = TCB2.REF_CR_BYR_RCB_KODE
                    WHERE TCB2.TRANS_KUNJ_PASIEN_TKPAS_ID = CASE
                        WHEN (SELECT COUNT(*) FROM TRANS_CARA_BAYAR WHERE TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID) > 0
                        THEN TKP.TKPAS_ID
                        ELSE TKP.TKPAS_ID_UTAMA
                    END
                ) AS CARA_BAYAR
            FROM TRANS_KUNJ_PASIEN TKP
            JOIN TRANS_STATUS_KUNJ_PASIEN TSK ON TSK.TSKPAS_NOREG = TKP.TKPAS_NOREG
                AND TSK.REF_STATUS_KUNJ_KODE_BYR != CASE WHEN TKP.REF_JENIS_PELAYANAN_RJPLY_KODE != '01' THEN '" . STATUS_PASIEN_LUNAS . "' ELSE '~~' END
                AND TSK.REF_STATUS_KUNJ_KODE_BYR != '" . STATUS_PASIEN_TRANSFER . "'
            JOIN MST_PASIEN MP ON MP.MPAS_NORM = TKP.TKPAS_NOMR
            JOIN REF_KELAS RK ON RK.RKLS_KODE = TKP.REF_KELAS_RKLS_KODE
            JOIN MST_UNIT_INSTALASI MUI ON MUI.MINS_KODE = TKP.MST_UNIT_INSTALASI_MINS_KODE
            JOIN MST_UNIT_INSTALASI MUIP ON MUIP.MINS_KODE = MUI.MINS_PARENT
            LEFT JOIN TRANS_RUANG_RAWAT TRR ON TKP.TKPAS_NOREG = TRR.TRRWT_NOREG
                AND COALESCE(TRR.TRRWT_ISBATAL,'0') = '0'
                AND TRR.TRRWT_TGL_MASUK IN (
                    SELECT MAX(TRRWT_TGL_MASUK)
                    FROM TRANS_RUANG_RAWAT
                    WHERE TRRWT_ISBATAL = '0'
                    AND TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
                    AND TRRWT_NOREG = TKP.TKPAS_NOREG
                    GROUP BY TRRWT_NOREG
                )
            LEFT JOIN MST_RUANG MR ON MR.MSR_KODE = TRR.MST_RUANG_MSR_KODE
            LEFT JOIN MST_KAMAR_RAWAT MK ON MK.MKRWT_KODE = TRR.MST_KMR_RWT_MKRWT_KODE
            LEFT JOIN REF_KELAS RKI ON RKI.RKLS_KODE = TRR.REF_KELAS_RKLS_KODE
            LEFT JOIN TRANS_LABU_DARAH TLD ON TLD.TLABUDRH_NOREG = TKP.TKPAS_NOREG
                AND COALESCE(TLD.TLABUDRH_ISBATAL,'0') = '0'
                AND TLD.TLABUDRH_ID IN (
                    SELECT MAX(TLABUDRH_ID)
                    FROM TRANS_LABU_DARAH
                    WHERE COALESCE(TLABUDRH_ISBATAL,'0') = '0'
                    $whereWo
                    AND TLABUDRH_NOREG = TKP.TKPAS_NOREG
                    GROUP BY TLABUDRH_NOREG
                )
            LEFT JOIN (
                SELECT
                    TRANS_LABU_DARAH_TLABUDRH_ID
                    ,COUNT(TRANS_LABU_DARAH_TLABUDRH_ID) AS CNT
                FROM DET_TRANS_LABU_DARAH
                GROUP BY TRANS_LABU_DARAH_TLABUDRH_ID
            ) DTL ON DTL.TRANS_LABU_DARAH_TLABUDRH_ID = TLD.TLABUDRH_ID
            WHERE TKP.TKPAS_ISBATAL = '0'
            AND TKP.REF_JENIS_PELAYANAN_RJPLY_KODE IN ('01', '02', '03')
            $where
            ORDER BY TKP.TKPAS_TGL_REG DESC
        ");

		return $query;
	}

    public function getRefJenisIndikasiTransfusi() {
        $query = $this->db->query("
            SELECT
                rjit.rjit_kode \"id\",
                rjit.rjit_nama \"text\"
            FROM ref_jenis_indikasi_transfusi rjit
            WHERE rjit.rjit_isaktif = '1'
        ");
        return $query;
    }

    public function getDataPasien2($noRm) {
        $query = $this->db->query("
            SELECT
                (
                    SELECT TBL_RUANG.MSR_NAMA
                    FROM
                    (
                        SELECT
                            SUB_MSR.MSR_NAMA,
                            row_number() OVER (PARTITION BY SUB_TRRWT.TRRWT_NOMR ORDER BY SUB_TRRWT.TRRWT_TGL_KELUAR DESC) AS RN
                        FROM TRANS_RUANG_RAWAT SUB_TRRWT
                        LEFT JOIN MST_RUANG SUB_MSR ON SUB_MSR.MSR_KODE = SUB_TRRWT.MST_RUANG_MSR_KODE
                        WHERE SUB_TRRWT.TRRWT_NOMR = '$noRm'
                    ) TBL_RUANG
                    WHERE TBL_RUANG.RN = 1
                ) AS RUANG_TERAKHIR,
                (
                    SELECT TBL_DPJP.MST_PEG_MPG_KODE
                    FROM
                    (
                        SELECT
                            SUB_TMRPJPLY.MST_PEG_MPG_KODE,
                            row_number() OVER (PARTITION BY SUB_TMRPJPLY.TMRPJPLY_NOMR ORDER BY SUB_TKPAS.TKPAS_TGL_REG DESC) AS RN
                        FROM TRANS_MR_PJ_DOKTER_PLY SUB_TMRPJPLY
                        LEFT JOIN TRANS_KUNJ_PASIEN SUB_TKPAS ON SUB_TKPAS.TKPAS_ID = SUB_TMRPJPLY.TRANS_KUNJ_TKPAS_ID
                        WHERE SUB_TMRPJPLY.TMRPJPLY_NOMR = '$noRm'
                    ) TBL_DPJP
                    WHERE TBL_DPJP.RN = 1
                ) AS DOKTER_DPJP_TERAKHIR,
                MPAS.MPAS_NORM AS NO_RM,
                MPAS.MPAS_NAMA AS NAMA,
                to_char(MPAS.MPAS_TGL_LHR, 'DD-MM-YYYY') AS TGL_LAHIR,
                (
                    EXTRACT(YEAR FROM AGE(NOW(), MPAS.MPAS_TGL_LHR))::TEXT || ' th'
                    || ' ' || EXTRACT(MONTH FROM AGE(NOW(), MPAS.MPAS_TGL_LHR))::TEXT || ' bl'
                    || ' ' || EXTRACT(DAY FROM AGE(NOW(), MPAS.MPAS_TGL_LHR))::TEXT || ' hari'
                ) AS UMUR,
                INITCAP(MPAS.MPAS_ALAMAT) ||
                    CASE WHEN (MPAS.MPAS_RT IS NOT NULL AND MPAS.MPAS_RW IS NOT NULL) THEN ' ' || MPAS.MPAS_RT || '/' || MPAS.MPAS_RW ELSE '' END ||
                    CASE WHEN RKL.RKL_NAMA IS NOT NULL THEN ', ' || RKL.RKL_NAMA ELSE '' END ||
                    CASE WHEN RKC.RKC_NAMA IS NOT NULL THEN ', ' || RKC.RKC_NAMA ELSE '' END ||
                    CASE WHEN RKO.RKO_NAMA IS NOT NULL THEN ', ' || RKO.RKO_NAMA ELSE '' END
                    AS ALAMAT
            FROM MST_PASIEN MPAS
            LEFT JOIN REF_KELURAHAN RKL ON RKL.RKL_KODE = MPAS.REF_KELURAHAN_RKL_KODE
            LEFT JOIN REF_KECAMATAN RKC ON RKC.RKC_KODE = MPAS.REF_KECAMATAN_RKC_KODE
            LEFT JOIN REF_KOTAKAB RKO ON RKO.RKO_KODE = MPAS.REF_KOTAKAB_RKO_KODE
            WHERE MPAS.MPAS_NORM = '$noRm'
        ");
        return $query;
    }

    function getJenisKunjunganKemo() {
        $this->db->select("rkkber_kode::integer as kode, rkkber_nama as nama", false);
        $this->db->where('rkkber_isaktif', '1');
        $this->db->where('rkkber_is_tracer', '1');
        $this->db->like('mst_instalasi_mins_kode', JNS_PLY_JALAN, 'after');
        $this->db->or_where('mst_instalasi_mins_kode is null');
        $this->db->order_by('rkkber_nama');
        $query = $this->db->get('ref_kode_kunj_berulang');

        return $query;
    }

    public function getPoliklinikAktif() {
        $this->db->select('mins_kode as kode');
        $this->db->select('mins_nama as nama');
        $this->db->where('mins_level', '3');
        $this->db->where('mins_isaktif', '1');
        $this->db->like('mins_kode', JNS_PLY_JALAN, 'after');
        $this->db->order_by('mins_nama', 'asc');
        $res = $this->db->get('mst_unit_instalasi')->result();
        return $res;
    }

     function dataKsm() {
        $query = $this->db->query("
            select 
                ms.msmf_kode as kode,
                ms.msmf_nama as nama
            from mst_smf ms
            where msmf_isaktif = '1'
            order by msmf_nama asc
            ");
        
        if ($query->num_rows() > 0) {
            return $query->result();
        } else {
            return NULL;
        }
    }

    /*
     * data dokter by ksm
     */
    function dataDokterByKsm($ksm = '') {
        $addWhere = '';
        if (!empty($ksm)) {
            $add_where = " AND MPG.MST_SMF_MSMF_KODE = '$ksm'";
        }
        
        $query = $this->db->query("
            select  
                distinct
                mpg.mpg_kode as kode,
                trim(initcap(mpg.mpg_nama)||' '||mpg.mpg_gelar_depan||' '||mpg.mpg_gelar_belakang) as nama
            from map_formasi_dkt mfd
            inner join mst_pegawai mpg on mpg.mpg_kode = mfd.mst_pegawai_mpg_kode
            where mfd.mfdr_isaktif = '1'
            and mpg.mpg_isaktif = '1'
            $add_where
            order by nama asc
            ");
        
        if ($query->num_rows() > 0) {
            return $query->result();
        } else {
            return NULL;
        }
    }

    public function getDataDokterByKeyword($keyword) {

        $where = "";
        if($keyword){
            $where = "and lower(mpg_nama) like '%" . strtolower($keyword) . "%'";
        }

        $query = $this->db->query("SELECT 
            mpg_kode as kode_pegawai,
            mpg_gelar_depan,
            initcap(mpg_nama),
            mpg_gelar_belakang,
            trim( concat(mpg_gelar_depan,' ',initcap(mpg_nama),' ', mpg_gelar_belakang)) as nama_pegawai,
            ref_status_peg_rspg_kode
        FROM mst_pegawai WHERE mpg_isaktif = '1' 
            AND mpg_tipe_pegawai = '1'  
            {$where}
            ORDER BY mpg_nama ASC");

        if ($query->num_rows() > 0) {
            return $query->result();
        } else {
            return NULL;
        }
    }

    public function getIdKunjLabuDarah($idLabuDarah) {
		if ($idLabuDarah) {
			$query = $this->db->query("
				select
					tlabudrh.tlabudrh_id,
					tlabudrh.trans_kunj_pasien_tkpas_id tkpas_id
				from trans_labu_darah tlabudrh
				where tlabudrh.tlabudrh_id = $idLabuDarah
			");
			$result = $query->row_array();
			return $result['tkpas_id'];
		}
	}

    public function saveWoLabuDarah($data) {

		$response = array(
			'status' => FALSE,
			'msg' => "Parameter yang dikirimkan tidak valid!",
			'id' => array()
		);

		$id = array();
		if (!empty($data['input_wo_labu_darah_tgl_wo'])) {
			$this->db->trans_begin();
			if ($data['isRencana'] === TRUE) {
				$lastKey = 1;
			} else {
				$lastArray = array_slice($data['input_wo_labu_darah_tgl_wo'], -1, 1, TRUE);
				$lastKey = key($lastArray);
			}
			
			$groupWoLabu = '';
			$tmpRow = NULL;
			for ($i = 1; $i <= $lastKey; $i++) {
				if (!empty($data['input_wo_labu_darah_jenis_darah'][$i])) {


					foreach ($data['input_wo_labu_darah_jenis_darah'][$i] as $jdkey => $jdval) {
						if ($data['kunjId'] == $this->getIdKunjLabuDarah($data['input_wo_labu_darah_id'][$i][$jdkey]) OR empty($this->getIdKunjLabuDarah($data['input_wo_labu_darah_id'][$i][$jdkey]))) {
							if(empty($data['input_wo_labu_darah_jumlah_permintaan'][$i][$jdkey])) {
								$response['msg'] = "Jumlah permintaan komponen darah tidak boleh berisi nol atau kosong.<br>Mohon lengkapi isian jumlah untuk melanjutkan proses simpan.";

								return $response;
							}

							$this->db->set('trans_kunj_pasien_tkpas_id', $data['kunjId']);
							$this->db->set('tlabudrh_noreg', $data['noreg']);
							$this->db->set('tlabudrh_nomr', $data['norm']);
							$this->db->set('mst_unit_instalasi_mins_kode', $data['instalasi']);

							//$this->db->set('trans_ruang_rawat_trrwt_id', ( !empty($data['input_wo_labu_darah_trans_ruang_rawat_id'][$i][0]) ) ? $data['input_wo_labu_darah_trans_ruang_rawat_id'][$i][0] : null );

							$this->db->set('ref_goldar_rgd_kode', ( !empty($data['input_wo_labu_darah_goldar'][$i][0])) ? $data['input_wo_labu_darah_goldar'][$i][0] : null );
							$this->db->set('tlabudrh_rhesus', ( !empty($data['input_wo_labu_darah_rhesus'][$i][0])) ? $data['input_wo_labu_darah_rhesus'][$i][0] : null );
							$this->db->set('ref_goldar_rgd_kode_konf', ( !empty($data['input_wo_labu_darah_goldar_uptd'][$i][0])) ? $data['input_wo_labu_darah_goldar_uptd'][$i][0] : null );
							$this->db->set('tlabudrh_rhesus_konf', ( !empty($data['input_wo_labu_darah_rhesus_uptd'][$i][0])) ? $data['input_wo_labu_darah_rhesus_uptd'][$i][0] : null );

							// is residen?
							if (!empty($data['input_wo_labu_darah_is_residen'][$i][0])) {
								// jika kode pegawai residen ada
								if (!empty($data['input_wo_labu_darah_dokter'][$i][0])) {
									$this->db->set('mst_peg_res_mpres_kode', $data['input_wo_labu_darah_dokter'][$i][0]);
									$this->db->set('tlabudrh_nama_peminta', null);
								} else {
									// jika kode pegawai residen tidak ada, simpan teks input manual dari user
									$this->db->set('mst_peg_res_mpres_kode', null);
									$this->db->set('tlabudrh_nama_peminta', (!empty($data['input_wo_labu_darah_nama_residen_manual'][$i][0]))?$data['input_wo_labu_darah_nama_residen_manual'][$i][0] : null);
								}
								// set MST_PEGAWAI_MPG_KODE -> NULL
								$this->db->set('mst_pegawai_mpg_kode', null);
							} else {
								// bukan dokter residen
								$this->db->set('mst_pegawai_mpg_kode', (!empty($data['input_wo_labu_darah_dokter'][$i][0]))?$data['input_wo_labu_darah_dokter'][$i][0] : null);
								$this->db->set('mst_peg_res_mpres_kode', null);
								$this->db->set('tlabudrh_nama_peminta', null);
							}

							// is cito?
							if (!empty($data['input_wo_labu_darah_is_cito'][$i][0])) {
								$statusCito = $data['input_wo_labu_darah_is_cito'][$i][0];
								$this->db->set('tlabudrh_is_cito', $statusCito);
							} else { // tidak cito
								$this->db->set('tlabudrh_is_cito', null);
							}
							// pemeriksaan
							$this->db->set('tlabudrh_jenis_pemeriksaan_drh', (!empty($data['input_wo_labu_darah_pemeriksaan'][$i][0]))?$data['input_wo_labu_darah_pemeriksaan'][$i][0] : null);

							$this->db->set('ref_jenis_darah_rjdrh_kode', ( !empty($data['input_wo_labu_darah_jenis_darah'][$i][$jdkey])) ? $data['input_wo_labu_darah_jenis_darah'][$i][$jdkey] : null );
							$this->db->set('ref_jns_indik_transf_rjit_kode', ( !empty($data['input_wo_labu_darah_jenis_indikasi_transfusi'][$i][$jdkey])) ? $data['input_wo_labu_darah_jenis_indikasi_transfusi'][$i][$jdkey] : null );

							$isWash = '0';
							// if (!empty($data['input_wo_labu_darah_is_wash'][$i][$jdkey])) {
							// 	$isWash = 1;
							// }
							$this->db->set('tlabudrh_is_wash', $isWash);

							$this->db->set('tlabudrh_jumlah_permintaan', ( !empty($data['input_wo_labu_darah_jumlah_permintaan'][$i][$jdkey]) ) ? $data['input_wo_labu_darah_jumlah_permintaan'][$i][$jdkey] : null);
							$this->db->set('tlabudrh_jns_satuan_kantong', ( !empty($data['input_wo_labu_darah_satuan'][$i][$jdkey]) ) ? $data['input_wo_labu_darah_satuan'][$i][$jdkey] : null);
							$this->db->set('tlabudrh_volume_kantong', ( !empty($data['input_wo_labu_darah_volume'][$i][$jdkey]) ) ? $data['input_wo_labu_darah_volume'][$i][$jdkey] : null);
							$this->db->set('tlabudrh_keterangan', ( !empty($data['input_wo_labu_darah_keterangan_permintaan'][$i][0]) ) ? $data['input_wo_labu_darah_keterangan_permintaan'][$i][0] : null);
							$this->db->set('tlabudrh_keterangan_uptd', ( !empty($data['input_wo_labu_darah_keterangan_uptd'][$i][0]) ) ? $data['input_wo_labu_darah_keterangan_uptd'][$i][0] : null);
							// $this->db->set('tlabudrh_ket_diag', $data['input_wo_labu_darah_keterangan_diagnosa'][$i][0]);
							$isBatal = !empty($data['input_wo_labu_darah_status_batal'][$i][0]) ? $data['input_wo_labu_darah_status_batal'][$i][0] : '0';
							$this->db->set('tlabudrh_isbatal', $isBatal);

							if ($isBatal == '1') {
								$kodeAlasanBatal = $data['input_wo_labu_darah_alasan_batal'][$i][0];
								$keteranganBatal = $data['input_wo_labu_darah_keterangan_batal'][$i][0];
								$batalDate = "NOW()";
								$userBatal = $this->session->userdata('userid');
							} else {
								$kodeAlasanBatal = null;
								$keteranganBatal = null;
								$batalDate = null;
								$userBatal = null;
							}
							$this->db->set('ref_alasan_rals_kode', $kodeAlasanBatal);
							$this->db->set('tlabudrh_ket_batal', $keteranganBatal);
							$this->db->set('tlabudrh_bataldate', $batalDate);
							$this->db->set('tlabudrh_userbatal', $userBatal);

							$this->db->set('tlabudrh_tgl_req', "TO_DATE('" . $data['input_wo_labu_darah_tgl_wo'][$i][0] . " " . $data['input_wo_labu_darah_jam_wo'][$i][0] . "','DD-MM-YYYY HH24:MI')", FALSE);
							
							if (!empty($data['input_wo_labu_darah_tgl_pakai'][$i][$jdkey]) && !empty($data['input_wo_labu_darah_jam_pakai'][$i][$jdkey])) {
								$this->db->set('tlabudrh_tgl_pakai', "TO_DATE('" . $data['input_wo_labu_darah_tgl_pakai'][$i][$jdkey] . " " . $data['input_wo_labu_darah_jam_pakai'][$i][$jdkey] . "','DD-MM-YYYY HH24:MI')", FALSE);
							}

							if ($tmpRow != $i) {
								$tmpRow = $i;
								$groupWoLabu = $data['input_wo_labu_darah_no_wo_labu'][$i][$jdkey];
							}

							// generate TLABUDRH_NO_WO (grouping)
							if (empty($groupWoLabu)) {
								$groupWoLabu = $this->db->query('SELECT f_get_no_wo_labu() AS "noWo"')->row()->noWo;
							}

							// generate TLABUDARAH_NO (No. Permintaan), jika isi(dari uptd), jika kosong(dari irna) diisi sama dengan no wo
							if($data['input_wo_labu_darah_no_permintaan'][$i][0]) {
								$this->db->set('tlabudrh_no', $data['input_wo_labu_darah_no_permintaan'][$i][0]);
							} else {
								$this->db->set('tlabudrh_no', $groupWoLabu);
							}
                            
                            $this->db->set("tlabudrh_is_pasien_rs", 1);
							$this->db->set('tlabudrh_lastupdate', 'NOW()', FALSE);
							$this->db->set('tlabudrh_userupdate', $this->session->userdata('userid'));

							if (!empty($data['input_wo_labu_darah_id'][$i][$jdkey])) {
								$id[$i] = $data['input_wo_labu_darah_id'][$i][$jdkey];
								$this->db->where('tlabudrh_id', $data['input_wo_labu_darah_id'][$i][$jdkey]);
								$this->db->where('tlabudrh_status_verif', '0');
								$this->db->where("coalesce(tlabudrh_isbatal, '0') = '0'");
								$this->db->update('trans_labu_darah');
							} else {
								$this->db->set('tlabudrh_status_verif', 0);
								$this->db->set('tlabudrh_is_komponen', 1);
								$id[$i] = $this->ora_get_sequence('sc_trans_labu_darah');
								$this->db->set('tlabudrh_no_wo', $groupWoLabu);
								$this->db->set('tlabudrh_insertdate', 'NOW()', FALSE);
								$this->db->set('tlabudrh_userinsert', $this->session->userdata('userid'));
								$this->db->set('tlabudrh_id', $id[$i]);
								$this->db->set('trans_emr_rencana_tind_tert_id', $data['idRencana']);
								$this->db->insert('trans_labu_darah');
							}

							// update catatan & catatan UPTD, tanpa cek status verif
							if (!empty($data['input_wo_labu_darah_id'][$i][$jdkey])) {
								$this->db->set('tlabudrh_keterangan', $data['input_wo_labu_darah_keterangan_permintaan'][$i][0]);
								$this->db->set('tlabudrh_keterangan_uptd', $data['input_wo_labu_darah_keterangan_uptd'][$i][0]);
								$id[$i] = $data['input_wo_labu_darah_id'][$i][$jdkey];
								$this->db->where('tlabudrh_id', $data['input_wo_labu_darah_id'][$i][$jdkey]);
								$this->db->update('trans_labu_darah');
							}

							// update mst_pasien, mantis 5642
							if ($data['input_wo_labu_darah_goldar_uptd'][$i][0] AND $data['input_wo_labu_darah_goldar_uptd'][$i][0] != '') {
								$this->db->set('ref_goldar_rgd_kode', $data['input_wo_labu_darah_goldar_uptd'][$i][0]);
								$this->db->set('mpas_rhesus', $data['input_wo_labu_darah_rhesus_uptd'][$i][0]);
								$this->db->where('mpas_norm', $data['norm']);
								$this->db->update('mst_pasien');
							}
						}
					}
				}
			}

			// delete section
			if (!empty($data['delLabuDarahId'])) {
				foreach ($data['delLabuDarahId'] as $val) {
                    if (!empty($val)) {
                        $this->db->set('tlabudrh_isbatal', '1');
                        $this->db->set('tlabudrh_bataldate', 'NOW()', FALSE);
                        $this->db->set('tlabudrh_userbatal', $this->session->userdata('userid'));
                        $this->db->where('tlabudrh_id', $val);
                        $this->db->update('trans_labu_darah');
                    }
				}
			}

			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$response['msg'] = "Terjadi kesalahan saat menyimpan data. Data belum disimpan.";

			} else {
				$this->db->trans_commit();
				$response['msg'] = "Data berhasil disimpan.";
				$response['status'] = TRUE;
			}
		}
		$response['id'] = $id;

		return $response;
	}

    public function getDataWOLabuDarah2($post) {
		/*$where = "";
		if (!empty($post['inputCariTglReqAwal']) || !empty($post['inputCariTglReqAkhir'])) {
			$where .= empty($where) ? " WHERE" : " AND";
			if (empty($post['inputCariTglReqAwal'])) {
				$where .= " TL.TLABUDRH_TGL_REQ = TO_DATE('" . $post['inputCariTglReqAkhir'] . " 00:00','DD-MM-YYYY HH24:MI')";
			} else if (empty($post['inputCariTglReqAkhir'])) {
				$where .= " TL.TLABUDRH_TGL_REQ = TO_DATE('" . $post['inputCariTglReqAwal'] . " 00:00','DD-MM-YYYY HH24:MI')";
			} else {
				$where .= " TL.TLABUDRH_TGL_REQ BETWEEN TO_DATE('" . $post['inputCariTglReqAwal'] . " 00:00','DD-MM-YYYY HH24:MI') AND TO_DATE('" . $post['inputCariTglReqAkhir'] . " 23:59','DD-MM-YYYY HH24:MI')";
			}
		}
		if (!empty($post['inputCariNoRmWo'])) {
			$where .= empty($where) ? " WHERE" : " AND";
			$where .= " TL.TLABUDRH_NOMR = '" . formatRealNumber($post['inputCariNoRmWo']) . "'";
		}*/


		$clause = array();
		if (!empty($post['cbCariTglReq']) && !empty($post['inputCariTglReqAwal']) && !empty($post['inputCariTglReqAkhir'])) {
			$clause[] = "tl.tlabudrh_tgl_req between TO_DATE('" . $post['inputCariTglReqAwal'] . " 00:00','DD-MM-YYYY HH24:MI') AND TO_DATE('" . $post['inputCariTglReqAkhir'] . " 23:59','DD-MM-YYYY HH24:MI')";
		}
		if (!empty($post['cbCariTglRegWo']) && !empty($post['inputCariTglRegAwalWo']) && !empty($post['inputCariTglRegAkhirWo'])) {
			$clause[] = "tkp.tkpas_tgl_reg BETWEEN TO_DATE('" . $post['inputCariTglRegAwalWo'] . " 00:00','DD-MM-YYYY HH24:MI') AND TO_DATE('" . $post['inputCariTglRegAkhirWo'] . " 23:59','DD-MM-YYYY HH24:MI')";
		}
		if (!empty($post['cbCariNoRmWo']) && !empty($post['inputCariNoRmWo'])) {
			$clause[] = "tl.tlabudrh_nomr = '" . formatRealNumber($post['inputCariNoRmWo']) . "'";
		}
		if (!empty($post['cbCariNamaPasienWo']) && !empty($post['inputCariNamaPasienWo'])) {
			$clause[] = "LOWER(mpas.mpas_nama) LIKE LOWER('%" . str_replace("'", "''", trim($post['inputCariNamaPasienWo'])) . "%')";
		}
		if (!empty($post['cbCariNoRegistrasi']) && !empty($post['inputCariNoRegistrasi'])) {
			$clause[] = "tkp.tkpas_noreg = '" . $post['inputCariNoRegistrasi'] . "'";
		}
		if (!empty($post['cbCariNoSpkd']) && !empty($post['inputCariNoSpkd'])) {
			$clause[] = "tl.tlabudrh_no = '" . $post['inputCariNoSpkd'] . "'";
		}
		if (!empty($post['cbCariNoSampel']) && !empty($post['inputCariNoSampel'])) {
			$clause[] = "
				tl.tlabudrh_no = (
					select tl.tlabudrh_no
					from trans_labu_darah tl
					left join trans_sample_pasien_labu_darah tspld on tspld.trans_labu_drh_tlabudrh_id = tl.tlabudrh_id and tspld.tspld_no_sample is not null
					where tspld.tspld_no_sample = '" . $post['inputCariNoSampel'] . "'
			    )
			";
		}
		if (!empty($post['cbCariJenisIndikasiTransfusi']) && !empty($post['selectJenisIndikasiTransfusi'])) {
			$clause[] = "tl.ref_jns_indik_transf_rjit_kode='" . $post['selectJenisIndikasiTransfusi'] . "'";
		}
		if (!empty($post['cbCariTglRencanaTransfusi']) && !empty($post['inputCariTglRencanaTransfusiAwal']) && !empty($post['inputCariTglRencanaTransfusiAkhir'])) {
			$clause[] = "tl.tlabudrh_tgl_pakai BETWEEN TO_DATE('" . $post['inputCariTglRencanaTransfusiAwal'] . " 00:00','DD-MM-YYYY HH24:MI') AND TO_DATE('" . $post['inputCariTglRencanaTransfusiAkhir'] . " 23:59','DD-MM-YYYY HH24:MI')";
		}

		if (!empty($post['cbCetakKhususInst'])) {
			if (!empty($post['cetakKhususInst'])) {
				$kodeInstCetak = $post['cetakKhususInst'];
				$clause[] = "tkp.mst_unit_instalasi_mins_kode = '{$kodeInstCetak}'";
			}
		}

		if (!empty($post['cbNoHpPasienWo'])) {
			if (!empty($post['noHpPasienWo'])) {
				$noHpPasienWo = trim($post['noHpPasienWo']);
				$clause[] = "mpas.mpas_notelp = '{$noHpPasienWo}'";
			}
		}

		$addWhereOuter = "";
		if (!empty($post['cbJenisKunjungan'])) {
			if (!empty($post['jenisKunjungan'])) {

				$addWhereOuter .= "
				AND (";

				foreach ($post['jenisKunjungan'] as $key => $kodeJenisKunj) {
					if($key > 0) {
						$addWhereOuter .= 
						"OR ";
					}
					$addWhereOuter .= "';' || tbl.kode_kunj_ulang || ';' LIKE '%;'|| '{$kodeJenisKunj}'|| ';%'";
				}

				$addWhereOuter .= "
				)";
			}
		}

		$where = "";
		if (count($clause)) {
			$where .= 'WHERE ' . implode(' AND ', $clause);
		}
		$data = $this->db->query("
            select * from (
                select
                    (select count(*) from det_trans_labu_darah where trans_labu_darah_tlabudrh_id = tl.tlabudrh_id and dtlabudrh_is_retur = '0') as jumlah_labu,
                    tl.ref_jenis_darah_rjdrh_kode as kode_jenis_darah,
                    rjdrh_nama as nama_jenis_darah,
                    tl.tlabudrh_is_wash,
                    rjd.rjdrh_kode_wash,
                    case when tl.mst_pegawai_mpg_kode is null then 1 else 0 end is_residen,
                    tl.mst_pegawai_mpg_kode,
                    trim(concat(mp.mpg_gelar_depan,' ',initcap(mp.mpg_nama),' ',mp.mpg_gelar_belakang)) as nama_pegawai,
                    tl.mst_peg_res_mpres_kode,
                    NULL::TEXT nama_residen_nim,
                    NULL::TEXT nama_residen,
                    tl.tlabudrh_nama_peminta nama_residen_manual,
                    tl.tlabudrh_id,
                    tl.tlabudrh_noreg,
                    to_char(tl.tlabudrh_tgl_req,'dd-mm-yyyy') as tgl_req,
                    to_char(tl.tlabudrh_tgl_req,'dd-mm-yyyy hh24:mi:ss') as tgl_jam_req,
                    trr.mst_ruang_msr_kode, 
                    mr.msr_nama,
                    trr.ref_kelas_rkls_kode, 
                    trr.trrwt_id,
                    rk.rkls_nama,
                    tl.tlabudrh_no,
                    tl.ref_goldar_rgd_kode,
                    rg.rgd_nama,
                    tl.tlabudrh_rhesus,
                    case when tl.tlabudrh_rhesus = '1' then 'positif' when tl.tlabudrh_rhesus = '2' then 'negatif' else ' ' end as rhesus_nama,
                    tl.ref_goldar_rgd_kode_konf,
                    rg2.rgd_nama rgd_nama_konf,
                    tl.tlabudrh_rhesus_konf,
                    case when tl.tlabudrh_rhesus_konf = '1' then 'positif' when tl.tlabudrh_rhesus_konf = '2' then 'negatif' else ' ' end as rhesus_nama_konf,
                    mp.mpg_gelar_depan,
                    initcap(mp.mpg_nama) mpg_nama,
                    mp.mpg_gelar_belakang,
                    tl.tlabudrh_pengambil,
                    tl.mst_unit_instalasi_mins_kode kode_ruang, 
                    initcap(mi.mins_nama) mins_nama,
                    tpp.mst_produk_mpro_kode, 
                    mpro.mpro_nama,
                    tl.tlabudrh_jumlah_permintaan,
                    tl.tlabudrh_ket_diag,
                    (case when TLABUDRH_STATUS_VERIF = '1' then 'on process' when TLABUDRH_STATUS_VERIF = '2' then 'ditolak' when TLABUDRH_STATUS_VERIF = '3' then 'selesai' else 'work order' end) as status_verif
                    ,COALESCE(tlabudrh_status_verif, '0') kode_status_verif
                    ,tlabudrh_no_wo no_wo_labu
                    ,COALESCE(tl.tlabudrh_isbatal, '0') tlabudrh_isbatal
                    ,tl.ref_alasan_rals_kode
                    ,tl.tlabudrh_ket_batal
                    ,tl.tlabudrh_bataldate
                    ,tl.tlabudrh_userbatal
                    ,tl.tlabudrh_keterangan
                    ,to_char(tl.tlabudrh_tgl_pakai,'dd-mm-yyyy') as tgl_pakai
                    ,to_char(tl.tlabudrh_tgl_pakai,'hh24:mi:ss') as jam_pakai
                    ,to_char(tl.tlabudrh_tgl_pakai,'dd-mm-yyyy hh24:mi:ss') as tgl_jam_pakai
                    ,tl.trans_kunj_pasien_tkpas_id
                    ,tl.tlabudrh_nomr
                    ,tkp.tkpas_noreg
                    ,to_char(tkp.tkpas_tgl_reg,'dd-mm-yyyy') as tgl_reg
                    ,to_char(tkp.tkpas_tgl_reg,'dd-mm-yyyy hh24:mi:ss') as tgl_jam_reg
                    ,mpas.mpas_nama
                    ,mpas.ref_goldar_rgd_kode as kode_goldar_mpas
                    ,rg3.rgd_nama rgd_nama_mpas
                    ,mpas.mpas_rhesus
                    ,case when mpas.mpas_rhesus = '1' then 'positif' when mpas.mpas_rhesus = '2' then 'negatif' else ' ' end as rhesus_nama_mpas
                    ,to_char(mpas.mpas_tgl_lhr,'dd-mm-yyyy') as tgl_lahir
                    ,(
                        EXTRACT(YEAR FROM AGE(NOW(), mpas.mpas_tgl_lhr))::TEXT || ' th'
                        || ' ' || EXTRACT(MONTH FROM AGE(NOW(), mpas.mpas_tgl_lhr))::TEXT || ' bl'
                        || ' ' || EXTRACT(DAY FROM AGE(NOW(), mpas.mpas_tgl_lhr))::TEXT || ' hari'
                    ) as umur
                    ,mpas.mpas_alamat
                    ,rjit.rjit_nama as jenis_indikasi_transfusi
                    ,case
                        when (
                            select count(tcb.trans_kunj_pasien_tkpas_id)
                            from trans_cara_bayar tcb
                            where tcb.trans_kunj_pasien_tkpas_id = tkp.tkpas_id) > 0
                        then (
                            select STRING_AGG(rcb.rcb_nama::TEXT, ', ' ORDER BY tcb.tcbyr_no_urut asc)
                            from trans_cara_bayar tcb
                            inner join ref_cara_bayar rcb on rcb.rcb_kode = tcb.ref_cr_byr_rcb_kode
                            where tcb.trans_kunj_pasien_tkpas_id = tkp.tkpas_id
                        ) else (
                            select STRING_AGG(rcb.rcb_nama::TEXT, ', ' ORDER BY tcb.tcbyr_no_urut asc)
                            from trans_cara_bayar tcb
                            inner join ref_cara_bayar rcb on rcb.rcb_kode = tcb.ref_cr_byr_rcb_kode
                            where tcb.trans_kunj_pasien_tkpas_id = tkp.tkpas_id_utama
                        ) end cara_bayar
                    ,tl.tlabudrh_is_cito
                    ,tl.tlabudrh_jenis_pemeriksaan_drh
                    ,NULL::TEXT as kode_kunj_ulang
                    ,mpas_notelp as no_telp
                from trans_labu_darah tl
                    left join trans_pelayanan_pasien tpp on tpp.tppas_id = tl.tlabudrh_tppas_id
                    left join mst_produk mpro on mpro.mpro_kode = tpp.mst_produk_mpro_kode
                    left join trans_ruang_rawat trr on trr.trrwt_id = tl.trans_ruang_rawat_trrwt_id
                    left join mst_ruang mr on mr.msr_kode = trr.mst_ruang_msr_kode
                    left join ref_kelas rk on rk.rkls_kode = trr.ref_kelas_rkls_kode
                    left join ref_goldar rg on rg.rgd_kode = tl.ref_goldar_rgd_kode 
                    left join ref_goldar rg2 on rg2.rgd_kode = tl.ref_goldar_rgd_kode_konf 
                    left join mst_pegawai mp on mp.mpg_kode = tl.mst_pegawai_mpg_kode
                    left join mst_unit_instalasi mi on mi.mins_kode = tl.mst_unit_instalasi_mins_kode
                    --left join mst_peg_resident mpres on mpres.mpres_kode = tl.mst_peg_res_mpres_kode
                    left join ref_jenis_darah rjd on rjd.rjdrh_kode = tl.ref_jenis_darah_rjdrh_kode
                    left join ref_jenis_indikasi_transfusi rjit on rjit.rjit_kode = tl.ref_jns_indik_transf_rjit_kode
                    
                    left join trans_kunj_pasien tkp on tkp.tkpas_id = tl.trans_kunj_pasien_tkpas_id
                    left join mst_pasien mpas on mpas.mpas_norm = tl.tlabudrh_nomr
                    left join ref_goldar rg3 on rg3.rgd_kode = mpas.ref_goldar_rgd_kode 
                    " . $where . "
                    and tl.tlabudrh_is_komponen = '1'
                    order by tlabudrh_no_wo, tl.tlabudrh_id
            ) TBL
            WHERE 1 = 1
                {$addWhereOuter}
        ");

		return $data;
	}

    public function getDataSampleWOLabuDarah($idLabuDarah) {
		$data = $this->db->query("
			select
				tspld_id,
				trans_labu_drh_tlabudrh_id,
				tspld_no_sample,
				to_char(tspld_tgl_ambil,'dd-mm-yyyy hh24:mi') as tgl_ambil,
				(case when tspld_status_verif = '1' then 'verif' else 'belum verif' end) as status_verif
			from trans_sample_pasien_labu_darah
			where trans_labu_drh_tlabudrh_id = " . $idLabuDarah . " AND TSPLD_ISBATAL = '0'");
		return $data;
	}

    public function saveDataPasien($data){

        $response = array(
            'pasien' => array(
                'status' => false,
                'message' => 'Data pasien gagal diproses',
            ),
            'kunjungan' => array(
                'status' => false,
                'message' => 'Data kunjungan gagal diproses',
            ),
        );

        $required = array('norm', 'id_kunj', 'noreg', 'tgl_jam_reg');
        foreach ($required as $key) {
            if (!isset($data[$key]) || trim($data[$key]) === '') {
                $response['pasien']['message'] = 'Parameter wajib tidak lengkap';
                $response['kunjungan']['message'] = 'Parameter wajib tidak lengkap';
                return $response;
            }
        }

        $norm = trim($data['norm']);
        $idKunj = trim($data['id_kunj']);
        $noReg = trim($data['noreg']);

        $this->db->trans_begin();

        $isPasienExists = $this->db
            ->select('1', FALSE)
            ->from('mst_pasien')
            ->where('mpas_norm', $norm)
            ->limit(1)
            ->get()
            ->num_rows() > 0;

        if ($isPasienExists) {
            $response['pasien'] = array(
                'status' => true,
                'message' => 'Data pasien sudah ada',
            );
        } else {
            $this->db->set('mpas_norm', $norm);
            $this->db->set('mpas_nama', isset($data['nama']) ? $data['nama'] : null);
            if (!empty($data['tglLahir'])) {
                $this->db->set('mpas_tgl_lhr', "TO_DATE('" . $data['tgl_lahir'] . "','DD-MM-YYYY')", FALSE);
            } else {
                $this->db->set('mpas_tgl_lhr', null);
            }
            $this->db->set('mpas_alamat', isset($data['alamat_lengkap']) ? $data['alamat_lengkap'] : null);
            $this->db->set('mpas_tgldaftar', 'NOW()', FALSE);
            $this->db->set('mpas_deposit', '0');
            $this->db->set('mpas_status_rm_pasien', '1');
            $this->db->set('mpas_is_meninggal', '0');
            $this->db->set('ref_goldar_rgd_kode', isset($data['goldar']) ? $data['goldar'] : null);
            $this->db->set('mpas_rhesus', isset($data['rhesus']) ? $data['rhesus'] : null);

            if ($this->db->insert('mst_pasien')) {
                $response['pasien'] = array(
                    'status' => true,
                    'message' => 'Data pasien berhasil disimpan',
                );
            } else {
                $response['pasien'] = array(
                    'status' => false,
                    'message' => 'Data pasien gagal disimpan',
                );
            }
        }

        $isKunjunganExists = $this->db
            ->select('1', FALSE)
            ->from('trans_kunj_pasien')
            ->where('tkpas_id', $idKunj)
            ->limit(1)
            ->get()
            ->num_rows() > 0;

        if ($isKunjunganExists) {
            $response['kunjungan'] = array(
                'status' => true,
                'message' => 'Data kunjungan sudah ada',
            );
        } else {
            $kodeJenisPelayanan = substr($noReg, 0, 2);

            $this->db->set('tkpas_id', $idKunj);
            $this->db->set('tkpas_nomr', $norm);
            $this->db->set('tkpas_noreg', $noReg);
            $this->db->set('tkpas_tgl_reg', "TO_DATE('" . $data['tgl_jam_reg'] . "','DD-MM-YYYY HH24:MI')", FALSE);
            $this->db->set('tkpas_isbatal', '0');
            $this->db->set('tkpas_is_sistem', '1');
            $this->db->set('tkpas_is_privasi', '1');
            $this->db->set('tkpas_is_kirim_va', '0');
            $this->db->set('tkpas_status_no_urut_inst', '0');
            $this->db->set('tkpas_is_pro_opname', '0');
            $this->db->set('tkpas_is_diluar_kuota', '0');
            $this->db->set('tkpas_status_general_consent', '0');
            $this->db->set('tkpas_is_fast_track', '0');
            $this->db->set('tkpas_is_anjungan', '0');
            $this->db->set('tkpas_is_prb', '0');
            $this->db->set('tkpas_is_pasien_privileges', '0');
            $this->db->set('tkpas_is_penguncian_pasien', '0');
            $this->db->set('tkpas_is_batal_final_coding', '0');
            $this->db->set('tkpas_is_pasien_paket_tind', '0');
            $this->db->set('ref_jenis_pelayanan_rjply_kode', $kodeJenisPelayanan);

            if ($this->db->insert('trans_kunj_pasien')) {
                $response['kunjungan'] = array(
                    'status' => true,
                    'message' => 'Data kunjungan berhasil disimpan',
                );
            } else {
                $response['kunjungan'] = array(
                    'status' => false,
                    'message' => 'Data kunjungan gagal disimpan',
                );
            }
        }

        if ($this->db->trans_status() === FALSE || !$response['pasien']['status'] || !$response['kunjungan']['status']) {
            $this->db->trans_rollback();
        } else {
            $this->db->trans_commit();
        }

        return $response;

    }

    public function dbGetDataDistribusiWOLabuDarah($params = array()) {
		$no_wo_labu_darah = '';
		if (!empty($params['no_wo_labu_darah'])) {
			$no_wo_labu_darah = $params['no_wo_labu_darah'];
		}

        $query = $this->db->query("
            SELECT
                tabel_lama.*,
                to_char(tabel_lama.tgl_exp, 'DD-MM-YYYY HH24:MI:SS') AS TGL_KADALUARSA,
                CASE 
                    WHEN tabel_lama.kode_jenis_darah NOT IN ('2', 'F', 'C', '5', '6')
                        THEN CASE 
                                WHEN tabel_lama.tgl_exp < NOW()
                                    THEN 'Sudah'
                                WHEN tabel_lama.tgl_exp - INTERVAL '1 day' < NOW()
                                    THEN 'Hampir'
                                ELSE 'Lama'
                                END
                    ELSE 
                             CASE 
                                WHEN tabel_lama.tgl_exp < NOW()
                                    THEN 'Sudah'
                                WHEN tabel_lama.tgl_exp - INTERVAL '12 hours' < NOW()
                                    THEN 'Hampir'
                                ELSE 'Lama'
                                END
                    END AS KET_KADALUARSA
            FROM (
                SELECT
                    tpld.ref_jenis_darah_rjdrh_kode AS kode_jenis_darah,
                    rjd.rjdrh_nama  AS \"jenisDarahTeks\",
                    dtucru.dtucru_kode_labu \"barcodeKantongDarah\",
                    tpld.tpld_kode_fisik \"noKantongDarah\",
                    tucru.tucru_hasil \"hasil\",
                    CASE WHEN tucru.tucru_hasil = '1' THEN 'Compatible' WHEN tucru.tucru_hasil = '2' THEN 'Incompatible' ELSE 'Tidak Diketahui' END \"hasilTeks\",
                    to_char(tcu.tcu_tgl_crossmatch, 'DD-MM-YYYY HH24:MI:SS') \"tanggalCrossmatch\",
                    CASE WHEN tbl_distribusi.tgl_distribusi IS NOT NULL THEN tbl_distribusi.tgl_distribusi ELSE '-' END \"tglDistribusi\",
                    CASE WHEN tbl_distribusi.no_distribusi IS NOT NULL THEN tbl_distribusi.no_distribusi ELSE '-' END \"noDistribusi\",
                    CASE WHEN tbl_distribusi.retur_teks IS NOT NULL THEN tbl_distribusi.retur_teks ELSE '-' END \"returTeks\",
                    CASE WHEN tpld.tpld_kode_labu_asal IS NOT NULL THEN 
                        CASE
                            WHEN tpld.tpld_kode_labu_asal IS NOT NULL THEN
                                CASE
                                    WHEN rjd.rjdrh_kriteria_tgl_ed = '1' AND tpld2.tpld_tgl_aftaf_drh_luar_rs IS NOT NULL THEN
                                        CASE
                                            WHEN rjd.rjdrh_jenis_waktu = '1' THEN tpld2.tpld_tgl_aftaf_drh_luar_rs + (rjd.rjdrh_masa_ed || ' hours')::INTERVAL
                                            WHEN rjd.rjdrh_jenis_waktu = '2' THEN tpld2.tpld_tgl_aftaf_drh_luar_rs + (rjd.rjdrh_masa_ed || ' days')::INTERVAL
                                            WHEN rjd.rjdrh_jenis_waktu = '3' THEN tpld2.tpld_tgl_aftaf_drh_luar_rs + (rjd.rjdrh_masa_ed || ' months')::INTERVAL
                                        END
                                    WHEN rjd.rjdrh_kriteria_tgl_ed = '1' AND tpld2.tpld_tgl_aftaf_drh_luar_rs IS NULL THEN
                                        CASE
                                            WHEN rjd.rjdrh_jenis_waktu = '1' THEN tpld.tpld_tgl_penerimaan + (rjd.rjdrh_masa_ed || ' hours')::INTERVAL
                                            WHEN rjd.rjdrh_jenis_waktu = '2' THEN tpld.tpld_tgl_penerimaan + (rjd.rjdrh_masa_ed || ' days')::INTERVAL
                                            WHEN rjd.rjdrh_jenis_waktu = '3' THEN tpld.tpld_tgl_penerimaan + (rjd.rjdrh_masa_ed || ' months')::INTERVAL
                                        END
                                    WHEN rjd.rjdrh_kriteria_tgl_ed = '2' THEN
                                        CASE
                                            WHEN rjd.rjdrh_jenis_waktu = '1' THEN tpld.tpld_tgl_mutasi_terakhir + (rjd.rjdrh_masa_ed || ' hours')::INTERVAL
                                            WHEN rjd.rjdrh_jenis_waktu = '2' THEN tpld.tpld_tgl_mutasi_terakhir + (rjd.rjdrh_masa_ed || ' days')::INTERVAL
                                            WHEN rjd.rjdrh_jenis_waktu = '3' THEN tpld.tpld_tgl_mutasi_terakhir + (rjd.rjdrh_masa_ed || ' months')::INTERVAL
                                        END
                                END
                            ELSE
                                CASE
                                    WHEN rjd.rjdrh_kriteria_tgl_ed = '1' AND tpld.tpld_tgl_aftaf_drh_luar_rs IS NOT NULL THEN
                                        CASE
                                            WHEN rjd.rjdrh_jenis_waktu = '1' THEN tpld.tpld_tgl_aftaf_drh_luar_rs + (rjd.rjdrh_masa_ed || ' hours')::INTERVAL
                                            WHEN rjd.rjdrh_jenis_waktu = '2' THEN tpld.tpld_tgl_aftaf_drh_luar_rs + (rjd.rjdrh_masa_ed || ' days')::INTERVAL
                                            WHEN rjd.rjdrh_jenis_waktu = '3' THEN tpld.tpld_tgl_aftaf_drh_luar_rs + (rjd.rjdrh_masa_ed || ' months')::INTERVAL
                                        END
                                    WHEN rjd.rjdrh_kriteria_tgl_ed = '1' AND tpld.tpld_tgl_aftaf_drh_luar_rs IS NULL THEN
                                        CASE
                                            WHEN rjd.rjdrh_jenis_waktu = '1' THEN tpld.tpld_tgl_penerimaan + (rjd.rjdrh_masa_ed || ' hours')::INTERVAL
                                            WHEN rjd.rjdrh_jenis_waktu = '2' THEN tpld.tpld_tgl_penerimaan + (rjd.rjdrh_masa_ed || ' days')::INTERVAL
                                            WHEN rjd.rjdrh_jenis_waktu = '3' THEN tpld.tpld_tgl_penerimaan + (rjd.rjdrh_masa_ed || ' months')::INTERVAL
                                        END
                                    WHEN rjd.rjdrh_kriteria_tgl_ed = '2' THEN
                                        CASE
                                            WHEN rjd.rjdrh_jenis_waktu = '1' THEN tpld.tpld_tgl_mutasi_terakhir + (rjd.rjdrh_masa_ed || ' hours')::INTERVAL
                                            WHEN rjd.rjdrh_jenis_waktu = '2' THEN tpld.tpld_tgl_mutasi_terakhir + (rjd.rjdrh_masa_ed || ' days')::INTERVAL
                                            WHEN rjd.rjdrh_jenis_waktu = '3' THEN tpld.tpld_tgl_mutasi_terakhir + (rjd.rjdrh_masa_ed || ' months')::INTERVAL
                                        END
                                END
                        END
                    END AS tgl_exp,
                    (
                        SELECT
                            CASE WHEN rgus.rgus_nama IS NOT NULL THEN rgus.rgus_nama ELSE '-' END
                        FROM det_tr_uji_cocok_serasi_uptd SUB_DTUCRU
                        LEFT JOIN ref_uji_golongan_darah_uptd RUGDU ON rugdu.rugdu_kode = sub_dtucru.ref_uji_gol_dar_rugdu_kode
                        LEFT JOIN ref_kategori_uji_sample_uptd RKUSU ON rkusu.rkusu_kode = rugdu.ref_kat_uji_sampl_rkusu_kode AND rugdu.rugdu_isaktif = '1'
                        LEFT JOIN ref_grade_uji_serasi RGUS ON rgus.rgus_kode = sub_dtucru.ref_grade_uji_serasi_rgus_kd AND rkusu.rkusu_isaktif = '1'
                        WHERE rugdu.ref_kat_uji_sampl_rkusu_kode = '05' -- 05: Mayor, 06: Minor, 07: Auto Control
                        AND sub_dtucru.tr_uji_cocok_serasi_tucru_id = dtucru.tr_uji_cocok_serasi_tucru_id
                    ) AS \"mayor\",
                    (
                        SELECT
                            CASE WHEN rgus.rgus_nama IS NOT NULL THEN rgus.rgus_nama ELSE '-' END
                        FROM det_tr_uji_cocok_serasi_uptd SUB_DTUCRU
                        LEFT JOIN ref_uji_golongan_darah_uptd RUGDU ON rugdu.rugdu_kode = sub_dtucru.ref_uji_gol_dar_rugdu_kode
                        LEFT JOIN ref_kategori_uji_sample_uptd RKUSU ON rkusu.rkusu_kode = rugdu.ref_kat_uji_sampl_rkusu_kode AND rugdu.rugdu_isaktif = '1'
                        LEFT JOIN ref_grade_uji_serasi RGUS ON rgus.rgus_kode = sub_dtucru.ref_grade_uji_serasi_rgus_kd AND rkusu.rkusu_isaktif = '1'
                        WHERE rugdu.ref_kat_uji_sampl_rkusu_kode = '06' -- 05: Mayor, 06: Minor, 07: Auto Control
                        AND sub_dtucru.tr_uji_cocok_serasi_tucru_id = dtucru.tr_uji_cocok_serasi_tucru_id
                    ) AS \"minor\",
                    (
                        SELECT
                            CASE WHEN rgus.rgus_nama IS NOT NULL THEN rgus.rgus_nama ELSE '-' END
                        FROM det_tr_uji_cocok_serasi_uptd SUB_DTUCRU
                        LEFT JOIN ref_uji_golongan_darah_uptd RUGDU ON rugdu.rugdu_kode = sub_dtucru.ref_uji_gol_dar_rugdu_kode
                        LEFT JOIN ref_kategori_uji_sample_uptd RKUSU ON rkusu.rkusu_kode = rugdu.ref_kat_uji_sampl_rkusu_kode AND rugdu.rugdu_isaktif = '1'
                        LEFT JOIN ref_grade_uji_serasi RGUS ON rgus.rgus_kode = sub_dtucru.ref_grade_uji_serasi_rgus_kd AND rkusu.rkusu_isaktif = '1'
                        WHERE rugdu.ref_kat_uji_sampl_rkusu_kode = '07' -- 05: Mayor, 06: Minor, 07: Auto Control
                        AND sub_dtucru.tr_uji_cocok_serasi_tucru_id = dtucru.tr_uji_cocok_serasi_tucru_id
                    ) AS \"autoControl\"
                FROM trans_uji_cocok_serasi_uptd TUCRU
                LEFT JOIN trans_crossmatch_uptd TCU ON tcu.tcu_id = tucru.trans_crossmatch_uptd_tcu_id
                LEFT JOIN det_tr_uji_cocok_serasi_uptd DTUCRU ON dtucru.tr_uji_cocok_serasi_tucru_id = tucru.tucru_id AND dtucru.ref_uji_gol_dar_rugdu_kode = '11'
                LEFT JOIN trans_penerimaan_labu_darah TPLD ON tpld.tpld_kode_labu = dtucru.dtucru_kode_labu
                LEFT JOIN ref_jenis_darah RJD ON rjd.rjdrh_kode = tpld.ref_jenis_darah_rjdrh_kode
                LEFT JOIN trans_penerimaan_labu_darah TPLD2 ON tpld2.tpld_kode_labu = tpld.tpld_kode_labu_asal 
                LEFT JOIN (
                    SELECT
                        dtlabudrh_kode_labu barcode,
                        TO_CHAR(tdld_tgl_distribusi, 'DD-MM-YYYY HH24:MI:SS') tgl_distribusi,
                        tdld_no no_distribusi,
                        CASE WHEN dtlabudrh_is_retur ='1' THEN 'Ya' ELSE 'Tidak' END retur_teks
                    FROM trans_distribusi_labu_darah TDLD 
                    JOIN det_trans_labu_darah DTLD ON dtld.tr_dist_labu_drh_tdld_id = tdld.tdld_id
                    JOIN trans_labu_darah TLD ON tld.tlabudrh_id = dtld.trans_labu_darah_tlabudrh_id
                    WHERE tld.tlabudrh_no_wo = '$no_wo_labu_darah'
                    AND COALESCE(dtld.dtlabudrh_is_batal, '0') = '0'
                    ) TBL_DISTRIBUSI ON tbl_distribusi.barcode = dtucru.dtucru_kode_labu
                WHERE COALESCE(tucru.tucru_isbatal, '0') = '0'
                    AND tucru.trans_crossmatch_uptd_tcu_id IN (
                        SELECT tcu.tcu_id
                        FROM trans_labu_darah TLD
                        JOIN trans_crossmatch_uptd TCU ON tcu.trans_labu_drh_tlabudrh_id = tld.tlabudrh_id
                        WHERE tld.tlabudrh_no_wo = '$no_wo_labu_darah'
                    )
                ORDER BY tbl_distribusi.tgl_distribusi, \"jenisDarahTeks\"
            ) tabel_lama
		");

		return $query;
	}

    public function saveSampleWoLabuDarah($data) {
		$id = array();
		if (!empty($data)) {
			$this->db->trans_begin();
			$lastArray = array_slice($data['input_sample_wo_labu_darah_tgl_wo'], -1, 1, TRUE);
			$lastKey = key($lastArray);

			for ($i = 0; $i <= $lastKey; $i++) {
				if (!empty($data['input_sample_wo_labu_darah_tgl_wo'][$i])) {
					$this->db->set('trans_labu_drh_tlabudrh_id', $data['idTransLabuDarahSample']);
					$this->db->set('tspld_tgl_ambil', "TO_DATE('" . $data['input_sample_wo_labu_darah_tgl_wo'][$i] . " " . $data['input_sample_wo_labu_darah_jam_wo'][$i] . "','DD-MM-YYYY HH24:MI')", FALSE);
					$this->db->set('tspld_status_verif', 0);

					if (!empty($data['input_sample_wo_labu_darah_id_sample'][$i])) {
						$id[$i] = $data['input_sample_wo_labu_darah_id_sample'][$i];
						$this->db->set('tspld_lastupdate', 'NOW()', FALSE);
						$this->db->set('tspld_userupdate', $this->session->userdata('userid'));
						$this->db->where('tspld_id', $data['input_sample_wo_labu_darah_id_sample'][$i]);
						$this->db->update('trans_sample_pasien_labu_darah');
					} else {
						$res = $this->db->query("SELECT (COUNT(*)+1) AS MAX_SAMPLE FROM TRANS_SAMPLE_PASIEN_LABU_DARAH WHERE TSPLD_NO_SAMPLE LIKE '" . date('ymd') . "%'")->row();
						$last_sample = $res->MAX_SAMPLE;
						$no_sample = date('ymd') . str_pad($last_sample, 4, '0', STR_PAD_LEFT);

						$id[$i] = $this->ora_get_sequence('SC_TRANS_SAMPLE_LABU_DARAH');
						$this->db->set('tspld_no_sample', $no_sample);
                        $this->db->set('tspld_isbatal', '0');
                        
						$this->db->set('tspld_lastupdate', 'NOW()', FALSE);
						$this->db->set('tspld_userupdate', $this->session->userdata('userid'));
						$this->db->set('tspld_insertdate', 'NOW()', FALSE);
						$this->db->set('tspld_userinsert', $this->session->userdata('userid'));
						$this->db->set('tspld_id', $id[$i]);
						$this->db->insert('trans_sample_pasien_labu_darah');
					}
				}
			}

			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
			} else {
				$this->db->trans_commit();
			}
		}
		return $id;
	}

    public function getDataWoLabuDarahCetakSpkd($idLabuDarah) {
		$data = $this->db->query("select
                tl.tlabudrh_nomr \"noRm\",
                mpas.mpas_nama \"nama\",
                to_char(mpas.mpas_tgl_lhr, 'DD-MM-YYYY') \"tanggalLahir\",
                case when mpas.mpas_gender = 'L' then 'Laki-Laki' when mpas.mpas_gender = 'P' then 'Perempuan' end \"jk\",
                mpas.mpas_alamat \"alamat\",
                case when mpas.mpas_alamat is not null then initcap(mpas.mpas_alamat) end || ', ' ||
                case when rkl.rkl_nama is not null then initcap(rkl.rkl_nama) end || ', ' ||
                case when rkc.rkc_nama is not null then initcap(rkc.rkc_nama) end || ', ' ||
                case when rko.rko_nama is not null then initcap(rko.rko_nama) end as \"alamatFull\",
                case
                    when (
                        select count(tcb.trans_kunj_pasien_tkpas_id)
                        from trans_cara_bayar tcb
                        where tcb.trans_kunj_pasien_tkpas_id = tkpas.tkpas_id) > 0
                    then (
                        select string_agg(rcb.rcb_nama, ' , ' order by tcb.tcbyr_no_urut asc)
                        from trans_cara_bayar tcb
                        inner join ref_cara_bayar rcb on rcb.rcb_kode = tcb.ref_cr_byr_rcb_kode
                        where tcb.trans_kunj_pasien_tkpas_id = tkpas.tkpas_id
                    ) else (
                        select string_agg(rcb.rcb_nama, ' , ' order by tcb.tcbyr_no_urut asc)
                        from trans_cara_bayar tcb
                        inner join ref_cara_bayar rcb on rcb.rcb_kode = tcb.ref_cr_byr_rcb_kode
                        where tcb.trans_kunj_pasien_tkpas_id = tkpas.tkpas_id_utama
                    ) end \"caraBayar\",
                coalesce(msr.msr_nama, mui.mins_nama) \"perujuk\",

                tl.trans_kunj_pasien_tkpas_id \"idKunjungan\",
                tl.tlabudrh_noreg \"noreg\",
                tl.tlabudrh_no \"noLabu\",
                tl.tlabudrh_id \"idLabu\",
                tl.tlabudrh_no_wo \"noWoLabu\",
                tl.ref_jenis_darah_rjdrh_kode \"kodeJenisDarah\",
                rjd.rjdrh_nama \"jenisDarah\",
                rg.rgd_nama
                    || case when tl.tlabudrh_rhesus is not null then ' (' end
                    || case when tl.tlabudrh_rhesus = '1' then 'positif' when tl.tlabudrh_rhesus = '2' then 'negatif' end
                    || case when tl.tlabudrh_rhesus is not null then ')' end as \"goldarRhesus\",
                rg2.rgd_nama
                    || case when tl.tlabudrh_rhesus_konf is not null then ' (' end
                    || case when tl.tlabudrh_rhesus_konf = '1' then 'positif' when tl.tlabudrh_rhesus_konf = '2' then 'negatif' end
                    || case when tl.tlabudrh_rhesus_konf is not null then ')' end as \"goldarRhesusKonf\",
                tl.tlabudrh_jumlah_permintaan \"jumlahPermintaan\",
                tl.tlabudrh_jumlah_permintaan || case when tl.tlabudrh_jns_satuan_kantong is not null then ' (' || tl.tlabudrh_volume_kantong || case when tl.tlabudrh_jns_satuan_kantong = '1' then 'Kolf' when tl.tlabudrh_jns_satuan_kantong = '2' then 'ml' end || ')' end as \"jumlahPermintaanTeks\",
                tl.ref_jns_indik_transf_rjit_kode \"kodeIndikasiTransfusi\",
                rjit.rjit_nama \"indikasiTransfusi\",
                to_char(tl.tlabudrh_tgl_req, 'DD-MM-YYYY HH24:MI') \"tanggalPermintaan\",
                to_char(tl.tlabudrh_tgl_pakai, 'DD-MM-YYYY HH24:MI') \"tanggalPakai\",

                    case when (mp.mpg_gelar_depan is not null and mp.mpg_gelar_depan != ' ' and mp.mpg_gelar_depan != '-') then mp.mpg_gelar_depan end ||
                        case when (mp.mpg_gelar_depan is not null and mp.mpg_gelar_depan != ' ' and mp.mpg_gelar_depan != '-') then ' ' end ||
                        initcap(mp.mpg_nama) ||
                        case when (mp.mpg_gelar_belakang is not null and mp.mpg_gelar_belakang != ' ' and mp.mpg_gelar_belakang != '-') then ', ' ||
                        mp.mpg_gelar_belakang else '' end as \"namaPeminta\",
                tl.tlabudrh_keterangan \"keterangan\",
                tl.tlabudrh_keterangan_uptd \"keteranganUptd\",
                tl.tlabudrh_is_cito \"isCito\",
                case when tl.tlabudrh_jenis_pemeriksaan_drh = '1' then 'Coombtest' when tl.tlabudrh_jenis_pemeriksaan_drh = '2' then 'Pemeriksaan Rhesus' else '' end as \"pemeriksaan\"
            from trans_labu_darah tl
            left join mst_pegawai mp on mp.mpg_kode = tl.mst_pegawai_mpg_kode
            left join mst_pasien mpas on mpas.mpas_norm = tl.tlabudrh_nomr
            left join ref_kelurahan rkl on rkl.rkl_kode = mpas.ref_kelurahan_rkl_kode
            left join ref_kecamatan rkc on rkc.rkc_kode = mpas.ref_kecamatan_rkc_kode
            left join ref_kotakab rko on rko.rko_kode = mpas.ref_kotakab_rko_kode
            left join trans_kunj_pasien tkpas on tkpas.tkpas_id = tl.trans_kunj_pasien_tkpas_id
            left join ref_goldar rg on rg.rgd_kode = tl.ref_goldar_rgd_kode
            left join ref_goldar rg2 on rg2.rgd_kode = tl.ref_goldar_rgd_kode_konf
            left join ref_jenis_darah rjd on rjd.rjdrh_kode = tl.ref_jenis_darah_rjdrh_kode
            left join ref_jenis_indikasi_transfusi rjit on rjit.rjit_kode = tl.ref_jns_indik_transf_rjit_kode
            left join trans_ruang_rawat trrwt on trrwt.trrwt_id = tl.trans_ruang_rawat_trrwt_id
            left join mst_ruang msr on msr.msr_kode = trrwt.mst_ruang_msr_kode
            left join mst_unit_instalasi mui on mui.mins_kode = tl.mst_unit_instalasi_mins_kode
            where tl.tlabudrh_no_wo = '{$idLabuDarah}'
            and tl.tlabudrh_is_komponen = '1'
            and coalesce(tl.tlabudrh_isbatal, '0') = '0'
            order by tl.tlabudrh_no_wo, tl.tlabudrh_id");
		return $data;
	}

    public function loadMstRs() {
		$where = "";
		if (defined('MRS_ID')) {
			$where .= " and mrs_id = ". MRS_ID;
		} else {
			$where .= " and mrs_id = 1";
		}
		$query = $this->db->query("
            select mr.mrs_kode as kode_rs
				,mr.mrs_nama as nama_rs
				,mr.mrs_alamat as alamat_rs
				,mr.ref_kelurahan_rkl_kode as kode_kelurahan_rs
				,rk.rkl_nama as nama_kelurahan_rs
				,mr.mrs_telp1 as no_telp_1_rs
				,mr.mrs_telp2 as mo_telp_2_rs
				,mr.mrs_fax1 as no_fax_1_rs
				,mr.mrs_fax2 as no_fax_2_rs
				,mr.mrs_email as email_rs
				,mr.mrs_website as website_rs
				,mr.ref_jenis_rs_rjrs_kode as kode_jenis_rs
				,rjs.rjrs_nama as nama_jenis_rs
				,mr.ref_kelas_rs_rkrs_kode as kode_kelas_rs
				,mr.mrs_kota as nama_kota
				,mr.mrs_file_logo as logo_rs
				,mr.mrs_kode_institusi as kode_institusi
				,mr.mrs_nama_institusi as nama_institusi
				,mp.mppkrs_kode as kode_ppkrs
				,mp.mppkrs_nama as nama_ppkrs
			from mst_rs mr
			left join ref_kelurahan rk on rk.rkl_kode = mr.ref_kelurahan_rkl_kode
			left join ref_jenis_rs rjs on rjs.rjrs_kode = mr.ref_jenis_rs_rjrs_kode
			left join mst_ppkrs mp on mp.mppkrs_kode = mr.mrs_kode
			where coalesce(mr.mrs_isaktif, '0') = '1' $where
        ");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

    public function getJmlRencanaAmbil(){
        
    }
    
    public function getDataWOLabuDarah($params) {
		$where = "";
		if (!empty($params['id_rencana'])) {
			$where .= " and tl.trans_emr_rencana_tind_tert_id = '" . $params['id_rencana'] . "' ";
		}
		$data = $this->db->query("
                select
                    (select count(*) from det_trans_labu_darah where trans_labu_darah_tlabudrh_id = tl.tlabudrh_id and dtlabudrh_is_retur = '0') as jumlah_labu,
                    tl.ref_jenis_darah_rjdrh_kode as kode_jenis_darah,
                    rjdrh_nama as nama_jenis_darah,
                    tl.tlabudrh_is_wash,
                    rjd.rjdrh_kode_wash,
                    case when tl.mst_pegawai_mpg_kode is null then 1 else 0 end is_residen,
                    tl.mst_pegawai_mpg_kode,
                    trim(concat(mp.mpg_gelar_depan,' ',initcap(mp.mpg_nama),' ',mp.mpg_gelar_belakang)) as nama_pegawai,
                    tl.mst_peg_res_mpres_kode,
                    null::text nama_residen,
                    tl.tlabudrh_nama_peminta nama_residen_manual,
                    tl.tlabudrh_id,
                    tl.tlabudrh_noreg,
                    to_char(tl.tlabudrh_tgl_req, 'dd-mm-yyyy hh24:mi') as tgl_req,
                    to_char(tl.tlabudrh_tgl_pakai, 'dd-mm-yyyy hh24:mi') as tgl_pakai,
                    case when tl.trans_ruang_rawat_trrwt_id is not null then trr.mst_ruang_msr_kode else tl.mst_unit_instalasi_mins_kode end as kode_ruang,
                    case when tl.trans_ruang_rawat_trrwt_id is not null then mr.msr_nama else mi.mins_nama end as nama_ruang,
                    tl.tlabudrh_no,
                    tl.ref_goldar_rgd_kode,
                    rg.rgd_nama,
                    tl.tlabudrh_rhesus,
                    tl.ref_goldar_rgd_kode_konf,
                    rg2.rgd_nama rgd_nama_konf,
                    tl.tlabudrh_rhesus_konf,
                    tl.mst_pegawai_mpg_kode,
                    mp.mpg_gelar_depan,
                    initcap(mp.mpg_nama) mpg_nama,
                    mp.mpg_gelar_belakang,
                    tl.tlabudrh_pengambil,
                    tl.mst_unit_instalasi_mins_kode,
                    initcap(mi.mins_nama) mins_nama,
                    tpp.mst_produk_mpro_kode,
                    mpro.mpro_nama,
                    tlabudrh_jumlah_permintaan,
                    tlabudrh_keterangan,
                    tlabudrh_ket_diag,
                    (case when tlabudrh_status_verif = '1' then 'On Process' when tlabudrh_status_verif = '2' then 'Ditolak' when tlabudrh_status_verif = '3' then 'Selesai' else 'Work Order' end) as status_verif,
                    coalesce(tlabudrh_status_verif, '0') kode_status_verif,
                    tlabudrh_no_wo no_wo_labu,
                    coalesce(tl.tlabudrh_isbatal, '0') tlabudrh_isbatal,
                    tl.ref_alasan_rals_kode,
                    rals.rals_nama,
                    tl.tlabudrh_ket_batal,
                    tl.tlabudrh_bataldate,
                    tl.tlabudrh_userbatal,
                    tl.tlabudrh_keterangan,
                    tl.tlabudrh_keterangan_uptd,
                    tl.ref_jns_indik_transf_rjit_kode,
                    rjit.rjit_nama,
                    tl.tlabudrh_jns_satuan_kantong,
                    tl.tlabudrh_volume_kantong,
                    tl.tlabudrh_is_cito,
                    tl.tlabudrh_jenis_pemeriksaan_drh,
                    (
                        select count(tmcp.tmcp_id) ct
                        from trans_med_check_pendonor tmcp
                        where tmcp.trans_labu_darah_tlabudrh_id = tl.tlabudrh_id
                            and tmcp.tmcp_isbatal = '0'
                    ) jml_donor_pengganti,
                    (
                        select string_agg(tskp.ref_status_kunj_kode_byr::text, '|' order by tskp.tskpas_lastupdate desc)
                        from trans_status_kunj_pasien tskp
                        where tskpas_noreg = tl.tlabudrh_noreg
                    ) str_kode_bayar
                from trans_labu_darah tl
                left join trans_pelayanan_pasien tpp on tpp.tppas_id = tl.tlabudrh_tppas_id
                left join mst_produk mpro on mpro.mpro_kode = tpp.mst_produk_mpro_kode
                left join trans_ruang_rawat trr on trr.trrwt_id = tl.trans_ruang_rawat_trrwt_id
                left join mst_ruang mr on mr.msr_kode = trr.mst_ruang_msr_kode
                left join ref_goldar rg on rg.rgd_kode = tl.ref_goldar_rgd_kode
                left join ref_goldar rg2 on rg2.rgd_kode = tl.ref_goldar_rgd_kode_konf
                left join mst_pegawai mp on mp.mpg_kode = tl.mst_pegawai_mpg_kode
                left join mst_unit_instalasi mi on mi.mins_kode = tl.mst_unit_instalasi_mins_kode
                --left join mst_peg_resident mpres on mpres.mpres_kode = tl.mst_peg_res_mpres_kode
                left join ref_jenis_darah rjd on rjd.rjdrh_kode = tl.ref_jenis_darah_rjdrh_kode
                left join ref_jenis_indikasi_transfusi rjit on rjit.rjit_kode = tl.ref_jns_indik_transf_rjit_kode
                left join ref_alasan rals on rals.rals_kode = tl.ref_alasan_rals_kode
                where tl.trans_kunj_pasien_tkpas_id = '" . $params['kode_kunjungan'] . "'
                    --and coalesce(tl.tlabudrh_isbatal, '0') = '0'
                    and tl.tlabudrh_is_komponen = '1'
                    " . $where . "
                order by tlabudrh_no_wo, tl.tlabudrh_id");
		return $data;
	}

    public function getDataCetakRequestKomponenDarah($idLabuDarah = '') {
                $sql = "select
                            tld.tlabudrh_id,
                            trim(coalesce(mpg.mpg_gelar_depan,'') || ' ' || coalesce(mpg.mpg_nama,'') || ' ' || coalesce(mpg.mpg_gelar_belakang,'')) as dokter,
                            tkp.tkpas_nomr,
                            mp.mpas_nama,
                            mp.mpas_alamat,
                            rkl.rkl_nama,
                            rkc.rkc_nama,
                            rko.rko_nama,
                            to_char(tld.tlabudrh_tgl_req,'DD-MM-YYYY HH24:MI') as tgl_req,
                            to_char(mp.mpas_tgl_lhr,'DD-MM-YYYY') as tgl_lahir,
                            to_char(mp.mpas_tgl_lhr,'YYYY-MM-DD') as tgl_lahir_reverse,
                            (select msr_nama from mst_ruang where msr_kode = (select mst_ruang_msr_kode from trans_ruang_rawat where trrwt_id = tld.trans_ruang_rawat_trrwt_id)) as ruang,
                            (select mst_icd10cd_micd10_kd from trans_mr_diagnosa where tr_kunj_pas_tkpas_id = tkp.tkpas_id and ref_jns_dgns_rjdg_kd = '01' limit 1) as kode_diagnosa_masuk,
                            (select mst_icd10cd_micd10_kd from trans_mr_diagnosa where tr_kunj_pas_tkpas_id = tkp.tkpas_id and ref_jns_dgns_rjdg_kd = '02' limit 1) as kode_diagnosa_utama,
                            (select micd10_penyakit from mst_icd10code where micd10_kode = (select mst_icd10cd_micd10_kd from trans_mr_diagnosa where tr_kunj_pas_tkpas_id = tkp.tkpas_id and ref_jns_dgns_rjdg_kd = '01' limit 1) limit 1) as diagnosa_masuk,
                            (select micd10_penyakit from mst_icd10code where micd10_kode = (select mst_icd10cd_micd10_kd from trans_mr_diagnosa where tr_kunj_pas_tkpas_id = tkp.tkpas_id and ref_jns_dgns_rjdg_kd = '02' limit 1) limit 1) as diagnosa_utama,
                            rgd.rgd_nama ||
                            case when rgd.rgd_nama is not null then
                                case when tld.tlabudrh_rhesus_konf = '1' then '+'
                                     when tld.tlabudrh_rhesus_konf = '2' then '-'
                                end
                            end as goldar_rhesus
                        from trans_labu_darah tld
                        left join trans_kunj_pasien tkp on tkp.tkpas_id = tld.trans_kunj_pasien_tkpas_id
                        left join mst_pegawai mpg on mpg.mpg_kode = tld.mst_pegawai_mpg_kode
                        left join mst_pasien mp on mp.mpas_norm = tkp.tkpas_nomr
                        left join ref_kelurahan rkl on rkl.rkl_kode = mp.ref_kelurahan_rkl_kode
                        left join ref_kecamatan rkc on rkc.rkc_kode = mp.ref_kecamatan_rkc_kode
                        left join ref_kotakab rko on rko.rko_kode = mp.ref_kotakab_rko_kode
                        left join ref_goldar rgd on rgd.rgd_kode = tld.ref_goldar_rgd_kode_konf
                        where tld.tlabudrh_id = $idLabuDarah";
		$res = $this->db->query($sql)->row();
		return $res;
	}

}

/*
 * End of file trans_permintaan_model.php
 * Location: /application/modules/uptd/models/
 */