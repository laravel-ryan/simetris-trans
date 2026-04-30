<?php

/**
 * Model for Input Nominal Lauk Pauk
 *
 * Date        Author           Description
 * ----------  ---------------  ------------------------------------
 * 27-09-2017   Tri Adi         Initial
 * 21-06-2019   Tri Adi         Penambahan nominal pajak pada dowload excel
 */

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Trans_input_lp_model extends MY_Model {

    function __construct() {
        parent::__construct();
	$this->db = $this->load->database('sdm', true);
    }

    /**
     * <p>GET SETTING KONSTANTA</p>
     */
    function cekSetting($nama) {
        $data = $this->db->query("SELECT 
                SKTBL_VALUE 
            FROM SET_KONSTANTA_TABEL
            WHERE SKTBL_NAMA_VAR = '$nama'");
        
        $val = '';
        foreach ($data->result() as $row) {
            $val = $row->SKTBL_VALUE;
        }

        return $val;
    }
    
    /*
     * cek user login punya akses atau tidak
     */
    function cekUserPayroll($userId) {
        $isUserpayroll = '0';
        $query = $this->db->query("
            SELECT 
                COUNT(MUPAY_KODE) AS CNT
            FROM MST_USER_PAYROLL
            WHERE MUPAY_MU_ID = '$userId'
            AND MUPAY_ISAKTIF = '1'    
        ");
        
        if ($query->num_rows() > 0) {
            $isUserpayroll = ($query->row()->CNT == 0) ? '0' : '1';
        }
        
        return $isUserpayroll;
    }
    
    /*
     * proses load data
     */
    function loadDataInput($filter) {
        
        $tgl = new DateTime();
        $tglAwal = $tgl->createFromFormat('d-m-Y', '01-'.$filter['cariTglAwal']);
        $tglAkhir = $tgl->createFromFormat('d-m-Y', '01-'.$filter['cariTglAkhir']);
        $period = new DatePeriod(
            $tglAwal,
            new DateInterval('P1M'),
            $tgl->createFromFormat('d-m-Y', $tglAkhir->format('t-m-Y'))
        );
        $periodArr = '';
        $kodeArr = '';
        foreach ($period as $key => $value) {
            $kode = date_format($value,'Ym');
            $kodeArr .= ((empty($kodeArr) ? "" :", ")) . "B" . $kode; 
            $periodArr .= ((empty($periodArr) ? "" :", ")) . "'" . $kode . "' AS B" . $kode; 
        }
        
        $data = $this->ora_call_procedure_cursor('PACK_REMUNERASI.GET_DATA_LP', array(
            ':TGL_AWAL' => $filter['cariTglAwal'],
            ':TGL_AKHIR' => $filter['cariTglAkhir'],
            ':TGL_AWAL_RAPEL' => !empty($filter['cariTglRapelAwal']) ? $filter['cariTglRapelAwal'] : ' ',
            ':TGL_AKHIR_RAPEL' => !empty($filter['cariTglRapelAkhir']) ? $filter['cariTglRapelAkhir'] : ' ',
            ':SATKER' => !empty($filter['cariSatker']) ? $filter['cariSatker'] : ' ',
            ':PEGAWAI' => !empty($filter['cariPegawai']) ? $filter['cariPegawai'] : ' ',
            ':STAT_PEG' => !empty($filter['cariStatus']) ? $filter['cariStatus'] : ' ',
            ':ARR_PERIOD' => $periodArr,
            ':ARR_KODE' => $kodeArr,
            ':USER_ID' => $this->session->userdata('userid'),
            ':OUT_CURSOR' => ''
        ));
        
        $dataArr = array();
        $cekGol = '0';
        if (!empty($data)) {
            $kodePeg = '';
            $isInput = '';
            $totLp = $totRapel = $hitungLp = $hitungRapel = $totPajak = $totNetto = 0;
            $blnLpGanda = (int)$this->trans_input_lp_model->cekSetting('BULAN_LP_GANDA');
            while ($row = oci_fetch_array($data, OCI_ASSOC)) {
                $totLp += empty($row['ID_USER']) ? 0 : $row['TOT_LP'];
                $totRapel += empty($row['ID_USER']) ? 0 : $row['TOT_RAPEL_LP'];
                
                if ($row['IS_INPUT'] == '0' && ($row['ID_TRANS'] != '0' || $row['BULAN_CEK'] == $blnLpGanda)) { //hitung LP
                    $lp = ($row['SET_LP'] * $row['JML_HARI']) - $row['SELISIH_NOM_CEK'];
                    $hitungLp += ($lp < 0) ? 0 : $lp;
                }
                $nomLp = is_numeric($row['TOT_LP']) ? $row['TOT_LP'] : 0;
                $hitungLp += $nomLp;
                $row['TOT_LP'] = number_format($nomLp,2,',','.');
                
                $nomPajak = 0;
                if (is_numeric($row['PAJAK'])) {
                    $nomPajak = ($row['ID_REKAP'] == '0') ? ($nomLp * $row['PERSEN_PPH'] / 100) : $row['PAJAK'];
                }
                $totPajak += $nomPajak;
                $row['PAJAK'] = number_format($nomPajak,2,',','.');
                
                $netto = $nomLp - $nomPajak;
                $totNetto += $netto;
                $row['NETTO'] = number_format($netto,2,',','.');
                
                $hitungRapel += ($row['JML_HARI_RAPEL'] <= 0) ? 0 : ($row['SELISIH_RAPEL_LP'] * $row['JML_HARI_RAPEL']);
                if ($row['IS_INPUT'] == '0' && $isInput == $row['IS_INPUT'] && $kodePeg == $row['KODE_PEG']) { //cari data pegawai > 1 bln
                    $row['JML_HARI_RAPEL'] = 0;
                }
                if ($row['IS_INPUT'] == '1' && $row['TOT_RAPEL_LP'] == 0) {
                    $row['JML_HARI_RAPEL'] = 0;
                    $row['JML_BLN_RAPEL'] = 0;
                }
                
                $row['EDIT'] = '';
                $cekGol = ($row['GOL_CEK'] != '0') ? '1' : $cekGol;
                
                $dataArr[] = $row;
                $kodePeg = $row['KODE_PEG'];
                $isInput = $row['IS_INPUT'];
            }
            
            $dataArr[] = array(
                'ID_TRANS' => null,
                'ID_REKAP' => null,
                'BULAN_PRESENSI' => null,
                'BULAN_CEK' => null,
                'KODE_PEG' => null,
                'NAMA_PEG' => '',
                'NIP' => null,
                'UNIT' => 'TOTAL',
                'JML_HARI' => '',
                'SET_LP' => number_format($hitungLp,2,',','.'),
                'SELISIH_NOM_CEK' => 0,
                'TOT_LP' => number_format($totLp,2,',','.'),
                'JML_BLN_RAPEL' => '',
                'JML_HARI_RAPEL' => number_format($hitungRapel,2,',','.'),
                'SELISIH_RAPEL_LP' => 0,
                'TOT_RAPEL_LP' => number_format($totRapel,2,',','.'),
                'PAJAK' => number_format($totPajak,2,',','.'),
                'NETTO' => number_format($totNetto,2,',','.'),
                'IS_INPUT' => 0,
                'IS_EDIT' => 0,
                'INPUT_KHUSUS' => 0,
                'GOL_CEK' => $cekGol,
                'EDIT' => ''
             );
        }
        
        return $dataArr;
        
    }

    /*
     * proses simpan data
     * 
     * Nominal LP : 
     *  - '0' / '00'   = belum diisi
     *  - '000'        = memang nominalnya 0
     */
    function simpanDataInput($post) {
        $result = array(
            'status' => TRUE,
            'message' => ''
        );
        
        $detailInput = $post['detailInput'];
        $idUser = $this->session->userdata('userid');
        $cntError = 0;
        $cntValid = 0;
        $ret = '';
        
        foreach ($detailInput as $val) {
            if (($val['ID_TRANS'] != 0 || (float)formatNo($val['TOT_LP']) > 0) && $val['ID_REKAP'] == 0 && $val['IS_INPUT'] == 0 && !empty($val['BULAN_PRESENSI'])) { 
                //sudah ada gaji/lp tanpa gaji, belum direkap & data LP belum terisi
                $data = array(
                    ":ID_TRANS" => $val['ID_TRANS'],
                    ":KODE_PEG" => $val['KODE_PEG'],
                    ":TOT_LP" => ((float)formatNo($val['TOT_LP']) == 0) ? '000' : formatNo($val['TOT_LP']),
                    ":BULAN_CEK" => $val['BULAN_CEK'],
                    ":BULAN_LP" => $val['TAHUN'],
                    ":TOT_RAPEL" => ($val['JML_HARI_RAPEL'] == 0) ? 0 : str_replace(',', '.',str_replace('.', '',$val['TOT_RAPEL_LP'])),
                    ":BULAN_RAPEL" => ($val['JML_HARI_RAPEL'] == 0) ? 0 : $val['JML_BLN_RAPEL'],
                    ":KET_RAPEL" => ($val['JML_HARI_RAPEL'] == 0) ? '' : $val['RAPEL_AWAL'].' s/d '.$val['RAPEL_AKHIR'],
                    ":USER_ID" => $idUser,
                    ":OUT_RES" => ''
                );
                $ret = $this->ora_call_procedure('PACK_REMUNERASI.INPUT_LP', $data);
                if ($ret == 0) {
                    $cntError++;
                } else {
                    $cntValid++;
                }
            }
        }
            
        $result['ret'] = $ret;
        if ($cntValid == 0) {
            $result['status'] = FALSE;
            $result['message'] = 'Data gagal disimpan. Harap hubungi INSTI.';
        } else if ($cntError > 0) {
            $result['status'] = FALSE;
            $result['message'] = 'Sebagian data gagal disimpan. Harap hubungi INSTI.';
        } else {
            $result['status'] = TRUE;
            $result['message'] = 'Data berhasil disimpan.';
        }
        
        return $result;
    }

    /*
     * range tanggal yg beririsan pada setting LP non PNS
     */
    function getRangeSettingNonPns() {
        $arrRes = array();
        $query = $this->db->query("
            SELECT 
                TO_CHAR(LP2.SNLP_TGL_AWAL,'MM-YYYY') AS TGL_AWAL
                ,TO_CHAR(LP1.SNLP_TGL_AKHIR,'MM-YYYY') AS TGL_AKHIR
                ,CEIL(MONTHS_BETWEEN(LP1.SNLP_TGL_AKHIR,LP2.SNLP_TGL_AWAL)) AS JML_BLN
            FROM SET_NOMINAL_LP LP1
            JOIN SET_NOMINAL_LP LP2 ON LP2.SNLP_TGL_AWAL BETWEEN LP1.SNLP_TGL_AWAL AND LP1.SNLP_TGL_AKHIR
                AND LP2.SNLP_ISAKTIF = '1'
                AND LP1.SNLP_KODE <> LP2.SNLP_KODE
            WHERE LP1.SNLP_ISAKTIF = '1'
            ORDER BY LP1.SNLP_TGL_AKHIR
	");
        
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $arrRes['TGL_AWAL'] = $row->TGL_AWAL;
                $arrRes['TGL_AKHIR'] = $row->TGL_AKHIR;
                $arrRes['JML_BLN'] = $row->JML_BLN;
            }
        }
        
        return $arrRes;
    }

    /*
     * range tanggal yg beririsan pada setting LP PNS
     */
    function getRangeSettingPns() {
        $arrRes = array();
        $query = $this->db->query("
            SELECT 
                TO_CHAR(LP2.MLPPG_TGL_AWAL,'MM-YYYY') AS TGL_AWAL
                ,TO_CHAR(LP1.MLPPG_TGL_AKHIR,'MM-YYYY') AS TGL_AKHIR
                ,CEIL(MONTHS_BETWEEN(LP1.MLPPG_TGL_AKHIR,LP2.MLPPG_TGL_AWAL)) AS JML_BLN
            FROM MST_LP_PER_GOLONGAN LP1
            JOIN MST_LP_PER_GOLONGAN LP2 ON LP2.MLPPG_TGL_AWAL BETWEEN LP1.MLPPG_TGL_AWAL AND LP1.MLPPG_TGL_AKHIR
                AND LP2.MLPPG_ISAKTIF = '1'
                AND LP1.REF_GOL_PEG_RGPG_KODE = LP2.REF_GOL_PEG_RGPG_KODE
                AND LP1.MLPPG_KODE <> LP2.MLPPG_KODE
            WHERE LP1.MLPPG_ISAKTIF = '1'
            ORDER BY LP1.MLPPG_TGL_AKHIR
	");
        
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $arrRes['TGL_AWAL'] = $row->TGL_AWAL;
                $arrRes['TGL_AKHIR'] = $row->TGL_AKHIR;
                $arrRes['JML_BLN'] = $row->JML_BLN;
            }
        }
        
        return $arrRes;
    }

    /**
     * <p>KONFIRMASI USERNAME - PASSWORD</p>
     */
    function login($username, $password) {
        $qry = $this->ora_call_procedure("LOGIN", array(":pusername" => $username, ":ppassword" => $password, ":retval" => ""));
        return $qry;
    }

    /*
     * proses update data
     */
    function updateDataInput($post) {
        $result = array(
            'status' => TRUE,
            'message' => ''
        );
        
        $idUser = $this->session->userdata('userid');
        $data = array(
            ":ID_TRANS" => $post['idTrans'],
            ":TOT_LP" => ((float) str_replace(',', '.',str_replace('.', '',$post['nominal'])) == 0) ? '000' : str_replace(',', '.',str_replace('.', '',$post['nominal'])),
            ":KET" => $post['ket'],
            ":BULAN_LP" => $post['bulan'],
            ":KODE_PEG" => $post['kodePeg'],
            ":USER_ID" => $idUser,
            ":OUT_RES" => ''
        );
        $ret = $this->ora_call_procedure('PACK_REMUNERASI.UPDATE_LP', $data);
        
        $result['status'] = ($ret == '1');
        $result['message'] = ($ret == '1') ? 'Data berhasil disimpan.' : 'Sebagian data gagal disimpan. Harap hubungi INSTI.';
        return $result;
        
    }

    /**
     * Upload File Update Nominal LP
     */
    public function prosesFileUbahNominal($arr) {
        
        function getCol($colName) {
            $arrCol = array(
                "colBlnPayroll",
                "colThnPayroll",
                "colKodePeg",
                "colNip",
                "colNama",
                "colNominal",
                "colStatVerif"
            );
            
            return array_search($colName,$arrCol);
        }
        
        $res = array(
            'status' => 1
            ,'msg' => ''
            ,'errMsg' => ''
        );
        
        try {
        
            if (!empty($arr[2][0])) {

                //ambil data di file
                $arrFile = array();
                $arrError = array();
                $cntErr = 0;
                $cntSukses = 0;
                $wherePeg = "";
                $blnPayroll = "";
                foreach ($arr as $val) {
                    if (empty($blnPayroll)) {
                        $blnPayroll = str_pad(str_replace("'", "",trim($val[getCol("colBlnPayroll")])),2,'0',STR_PAD_LEFT) . "-" . str_replace("'", "",trim($val[getCol("colThnPayroll")]));
                    }
                    $kode = str_replace("'", "",trim($val[getCol("colKodePeg")]));
                    $kodeAcuan = $kode;
                    if (!empty($val[getCol("colKodePeg")])) {
                        $nip =  trim($val[getCol("colNip")]);
                        if (empty($kodeAcuan)) { //kode pegawai kosong
                            $kodeAcuan = $nip;
                        } else if (array_key_exists($kodeAcuan,$arrFile)) { //kode pegawai sudah ada sebelumnya
                            if (trim($arrFile[$kodeAcuan][getCol("colNip")]) == $nip) { //pegawai dobel
                                $kodeAcuan = $nip;
                            }
                        } 
                        if ($kodeAcuan != $nip) {
                            $wherePeg .= empty($wherePeg) ? "" : "\n OR ";
                            $wherePeg .= "MP.MPG_KODE = '$kode'";
                        }

                        $val[getCol("colStatVerif")] = '';
                        $arrFile[$kodeAcuan] = $val;
                    }
                }
                
                if(count($arrFile) > 0 && !empty($wherePeg)) {
                    $query = $this->db->query("
                        SELECT
                            MP.MPG_KODE AS KODE_PEG
                            ,MP.MPG_NIP AS NIP_SIM
                            ,MP.MPG_NAMA||
                                DECODE(NVL(TRIM(MP.MPG_GELAR_DEPAN),''),'','',' '||MP.MPG_GELAR_DEPAN)||
                                DECODE(NVL(TRIM(MP.MPG_GELAR_BELAKANG),''),'','',' '||MP.MPG_GELAR_BELAKANG)
                            AS NAMA_PEG
                            ,NVL(TPR.TPRP_ID,0) AS ID_TRANS
                            ,NVL(TRR.TRR_TPRP_ID,0) AS ID_REKAP
                            ,TO_CHAR(TPR.TPRP_BULAN_PAYROLL,'Month YYYY', 'NLS_DATE_LANGUAGE = INDONESIAN') AS BULAN_PAYROLL
                            ,TO_CHAR(TPR.TPRP_BULAN_PAYROLL,'MM-YYYY') AS BULAN_PAYROLL_KODE
                            ,DTP.TAHUN
                            ,DTP.BULAN
                            ,SUBSTR(DTP.BULAN,5,2) AS BULAN_CEK
                            ,TO_CHAR(ADD_MONTHS(TPR.TPRP_BULAN_PAYROLL,-1),'Month YYYY', 'NLS_DATE_LANGUAGE = INDONESIAN') AS BULAN_PRESENSI
                            ,NVL(DTP.JML_HARI_MASUK,0) AS JML_HARI
                            ,DECODE(
                                    MP.REF_STATUS_PEG_RSPG_KODE
                                    ,'" .STATUS_PNS. "',DECODE(TPR_CEK.TPRP_KD_GOL,NULL,'0',TPR_CEK.TPRP_KD_GOL)
                                    ,'1'
                            ) AS GOL_CEK
                            ,DECODE(MP.MPG_IS_MENINGGAL,'1','1',DECODE(MP.MPG_IS_PENSIUN,'1','1','0')) AS INPUT_KHUSUS
                            ,TUP.MST_UNIT_MSU_KODE AS KODE_UNIT 
                            ,REPLACE(REPLACE(MU.MSU_NAMA,'“',''),'”','') AS UNIT
                            ,NVL(MPPHG.MPJKG_PROSENTASE,0) AS PERSEN_PPH
                        FROM MST_PEGAWAI MP
                        LEFT JOIN (
                            SELECT * 
                            FROM TRANS_PAYROLL_REMUN_PEGAWAI 
                            WHERE REF_JNS_PJK_PAYROLL_RJPP_KODE = '" . JENIS_REKAP_REGULER . "'
                            AND TPRP_BULAN_PAYROLL = TO_DATE('" . $blnPayroll . "','MM-YYYY')
                        ) TPR ON TPR.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE
                        LEFT JOIN TRANS_PAYROLL_REMUN_PEGAWAI TPR_CEK ON TPR_CEK.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE
                            AND TPR_CEK.TPRP_BULAN_PAYROLL = ADD_MONTHS(TPR.TPRP_BULAN_PAYROLL,1)
                            AND TPR_CEK.REF_JNS_PJK_PAYROLL_RJPP_KODE = '" . JENIS_REKAP_REGULER . "'
                        LEFT JOIN (
                            SELECT 
                                TRR.MST_PEGAWAI_MPG_KODE
                                ,MAX(TRR.TRR_TPRP_ID) AS TRR_TPRP_ID
                            FROM TRANS_REKAP_REMUNERASI TRR
                            JOIN TRANS_REKAP_TRANSFER_REMUN TRTR ON TRTR.TRTR_ID = TRR.TR_RKP_TRANS_REMUN_TRTR_ID
                                AND TRTR.TRTR_JENIS_REKAP = '" . KATEG_REKAP_LP . "'
                            GROUP BY TRR.MST_PEGAWAI_MPG_KODE
                        ) TRR ON TRR.TRR_TPRP_ID = TPR.TPRP_ID
                        LEFT JOIN TRANS_UNIT_PEGAWAI TUP ON TUP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE 
                            AND ADD_MONTHS(TPR.TPRP_BULAN_PAYROLL,-1) >= TUP.TUP_TGL_SKMULAI
                            AND ADD_MONTHS(TPR.TPRP_BULAN_PAYROLL,-1) <= NVL(TUP.TUP_TGL_SKAKHIR,SYSDATE)
                        LEFT JOIN MST_UNIT MU ON MU.MSU_KODE = TUP.MST_UNIT_MSU_KODE
                        LEFT JOIN (
                            SELECT
                                TO_CHAR(DTP.DTPK_TANGGAL,'YYYYMM') AS TAHUN
                                ,TO_CHAR(DTP.DTPK_TANGGAL,'MM-YYYY') AS BULAN
                                ,DTP.MST_PEGAWAI_MPG_KODE AS KODE_PEG
                                ,SUM(DECODE(DTP.REF_STATUS_ABSEN_RSA_KODE,'01',1,0)) AS JML_HARI_MASUK
                            FROM DET_TRANS_PERSONAL_KEHADIRAN DTP
                            WHERE DTP.DTPK_TANGGAL >= TRUNC(ADD_MONTHS(SYSDATE,-2), 'MM')
                            AND DTP.DTPK_TANGGAL < LAST_DAY(SYSDATE)+1
                            GROUP BY DTP.MST_PEGAWAI_MPG_KODE
                                    ,TO_CHAR(DTP.DTPK_TANGGAL,'Month YYYY', 'NLS_DATE_LANGUAGE = INDONESIAN')
                                    ,TO_CHAR(DTP.DTPK_TANGGAL,'YYYYMM')
                                    ,TO_CHAR(DTP.DTPK_TANGGAL,'MM-YYYY')
                        ) DTP ON MP.MPG_KODE = DTP.KODE_PEG
                            AND DTP.BULAN = TO_CHAR(ADD_MONTHS(TPR.TPRP_BULAN_PAYROLL,-1),'MM-YYYY')
                        LEFT JOIN REF_GOLONGAN_PEGAWAI RGP ON RGP.RGPG_KODE_LAIN = TPR_CEK.TPRP_KD_GOL
                        LEFT JOIN REF_JENIS_PAJAK_PAYROLL RJP ON RJP.RJPP_KODE = TPR.REF_JNS_PJK_PAYROLL_RJPP_KODE
                            AND RJP.RJPP_ISAKTIF = '1'
                            AND RJP.RJPP_TGL_AWAL <= TPR.TPRP_BULAN_PAYROLL
                            AND RJP.RJPP_TGL_AKHIR >= TPR.TPRP_BULAN_PAYROLL
                        LEFT JOIN MST_PPH_GOLONGAN MPPHG ON MPPHG.REF_GOL_PEG_RGPG_KODE = RGP.RGPG_PARENT
                            AND MPPHG.MPJKG_ISAKTIF = '1'
                            AND MPPHG.MPJKG_TGL_AWAL <= TPR.TPRP_BULAN_PAYROLL
                            AND MPPHG.MPJKG_TGL_AKHIR >= TPR.TPRP_BULAN_PAYROLL
                            AND MPPHG.MPJKG_JENIS_PAJAK = RJP.RJPP_JENIS_PAJAK
                        WHERE ($wherePeg)
                        AND (
                            TPR.TPRP_ID IS NULL
                            OR TPR.TPRP_ID = (
                                SELECT MIN(TPRP_ID)
                                FROM TRANS_PAYROLL_REMUN_PEGAWAI
                                WHERE MST_PEGAWAI_MPG_KODE = MP.MPG_KODE
                                AND TO_CHAR(TPRP_BULAN_PAYROLL,'YYYYMM') = TO_CHAR(TPR.TPRP_BULAN_PAYROLL,'YYYYMM')
                                AND REF_JNS_PJK_PAYROLL_RJPP_KODE = '" . JENIS_REKAP_REGULER . "'
                            )
                        )
                        ORDER BY TPR.TPRP_NAMA_PEGAWAI
                                ,LPAD(MP.MPG_KODE,5,'0')
                    ");
                    
                    foreach ($query->result_array() as $val) {
                        $kodeAcuan = $val['KODE_PEG'];
                        $val['STAT_VER'] = '0'; // 0:valid, 1:error sql
                        $val['NAMA_PEG'] = $arrFile[$kodeAcuan][getCol("colNama")];
                        $val['NIP'] = trim($arrFile[$kodeAcuan][getCol("colNip")]);
                        
                        if (!empty($val['ID_REKAP'])) {
                            $val['KET'] = 'Data sudah direkap';
                            $cntErr++;
                            $val['NO'] = $cntErr;
                            $arrError[] = $val;
                            $arrFile[$kodeAcuan][getCol("colStatVerif")] = '1';
                        } else if ($val['NIP'] != $val['NIP_SIM']) {
                            $val['KET'] = 'Data NIP tidak sesuai';
                            $cntErr++;
                            $val['NO'] = $cntErr;
                            $arrError[] = $val;
                            $arrFile[$kodeAcuan][getCol("colStatVerif")] = '1';
                        } else if (empty($val['ID_TRANS'])) {
                            $val['KET'] = 'Belum ada data payroll';
                            $cntErr++;
                            $val['NO'] = $cntErr;
                            $arrError[] = $val;
                            $arrFile[$kodeAcuan][getCol("colStatVerif")] = '1';
                        } else {
                            $data = array(
                                ":KODE_PEG" => $val['KODE_PEG'],
                                ":BULAN_PAYROLL" => $val['BULAN_PAYROLL_KODE'],
                                ":JENIS_PAJAK" => JENIS_REKAP_REGULER,
                                ":JENIS_UPDATE" => 'LP',
                                ":NOMINAL_1" => $arrFile[$kodeAcuan][getCol("colNominal")] + 0,
                                ":NOMINAL_2" => 0,
                                ":NOMINAL_3" => 0,
                                ":USER_ID" => $this->session->userdata('userid'),
                                ":OUT_RES" => ''
                            );
                            $ret = $this->ora_call_procedure('PACK_REMUNERASI.UPDATE_DATA_PAYROLL', $data);
                            if ($ret == 0) {
                                $val['KET'] = 'Data tidak valid (kode:' . $val['KODE_PEG'] . ')';
                                $cntErr++;
                                $val['NO'] = $cntErr;
                                $arrError[] = $val;
                                $arrFile[$kodeAcuan][getCol("colStatVerif")] = '1';
                            } else {
                                $cntSukses++;
                                $arrFile[$kodeAcuan][getCol("colStatVerif")] = '0';
                                $val['EDIT'] = '';
                                $val['IS_INPUT'] = '1';
                                $val['ID_USER'] = '1';
                                $val['JML_BLN_RAPEL'] = '0';
                                $val['JML_HARI_RAPEL'] = '0';
                                $val['SELISIH_NOM_CEK'] = '0';
                                $val['SELISIH_RAPEL_LP'] = '0';
                                $val['TOT_RAPEL_LP'] = '0';
                                $nomLp  = $arrFile[$kodeAcuan][getCol("colNominal")] + 0;
                                $nomPajak = $nomLp * $val['PERSEN_PPH'] / 100;
                                $val['PAJAK'] = number_format($nomPajak,2,',','.');
                                $val['NETTO'] = number_format(($nomLp - $nomPajak),2,',','.');
                                $val['LP_ASLI'] = number_format($nomLp,2,',','.');
                                $val['TOT_LP'] = number_format($nomLp,2,',','.');
                                $res['validArr'][] = $val;
                            }
                        }
                    }
                }
                
                $res['valid'] = $cntSukses;
                $res['error'] = $cntErr;
                $res['errorArr'] = $arrError;
                if ($cntErr == 0) {
                    $res['msg'] = 'Data berhasil disimpan.';
                } else if ($cntSukses == 0) {
                    $res['msg'] = 'Data gagal disimpan.';
                } else {
                    $res['msg'] = 'Data berhasil disimpan sebagian.';
                }
                
            } else {
                $res['status'] = 0;
                $res['msg'] = 'File kosong. Harap periksa kembali file yang diunggah.';
            }

        } catch (Exception $e) {
            $res['status'] = 0;
            $res['msg'] = 'Terjadi kesalahan sistem saat menyimpan data. Harap hubungi INSTI.';
            $res['errMsg'] = $e->getMessage();
            $res['errMsgDet'] = $e->getTraceAsString();
        }
        
        return $res;
    }

}