<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Trans_sisa_cuti_model extends MY_Model {

    public function __construct() {
        parent::__construct();

        $this->db = $this->load->database('sdm', true);
    }

    function dbGetDataSisaCuti($params) {
        $msuKode = msuKodeArrToStr($params['satker']);
        $tahun = $params['tahun'];
        
        $kodeStatusAbsen = RSA_CUTI_TAHUNAN;
        if(isset($params['kodeStatusAbsen'])) {
            $kodeStatusAbsen = $params['kodeStatusAbsen'];
            
        }

        $query = $this->db->query("		
	    SELECT  MP.MPG_KODE \"kodePegawai\"
		    ,MP.MPG_NIP \"nip\"
		    ,(CASE WHEN TRIM(MP.MPG_GELAR_DEPAN) IS NOT NULL
			THEN MP. MPG_GELAR_DEPAN || ' '
			    ELSE ''
			END
		    || MP.MPG_NAMA ||
		    CASE WHEN TRIM(MP.MPG_GELAR_BELAKANG) IS NOT NULL
			THEN ', ' || MP.MPG_GELAR_BELAKANG
			    ELSE ''
			END
		    ) \"namaPegawai\"
		    ,THCP.THCP_ID \"transIdHakCuti\"
		    ,THCP.THCP_TAHUN \"tahun\"
		    ,THCP.THCP_HAK_CUTI \"hakCuti\"
		    ,CASE 
			WHEN RSA.RSA_KODE = '" . RSA_CUTI_TAHUNAN . "' THEN
			    CASE
				WHEN THCP.THCP_TAHUN < $tahun THEN
				    CASE 
					WHEN THCP.THCP_SISA_CUTI > 6 THEN 6
					ELSE THCP.THCP_SISA_CUTI
				    END
				ELSE 
				    THCP.THCP_SISA_CUTI
			    END
			ELSE
			    THCP.THCP_SISA_CUTI
		    END \"sisaHakCuti\"
		    ,THCP.THCP_SISA_CUTI \"sisaHakCuti2\"
		    ,THCP.REF_JENIS_CUTI_RJC_KODE \"kodeJenisCuti\"
		    ,RJC.RJC_NAMA \"namaJenisCuti\"
		    ,NVL(RSA.RSA_KODE, '$kodeStatusAbsen') \"kodeStatusAbsen\"
		    ,RSA.RSA_NAMA \"namaStatusAbsen\"
		    ,'0' \"saveMe\"
	    FROM MST_PEGAWAI MP
	    LEFT JOIN (
		    SELECT MAX(SUB_TUP.TUP_ID) TUP_ID, SUB_TUP.MST_PEGAWAI_MPG_KODE
		    FROM TRANS_UNIT_PEGAWAI SUB_TUP
		    WHERE   SUB_TUP.MST_UNIT_MSU_KODE IN ($msuKode)
			AND $tahun BETWEEN TO_CHAR(SUB_TUP.TUP_TGL_SKMULAI, 'YYYY') AND TO_CHAR(NVL(SUB_TUP.TUP_TGL_SKAKHIR, TO_DATE('{$tahun}', 'YYYY')), 'YYYY')
			AND TUP_ISAKTIF = '1'
		    GROUP BY SUB_TUP.MST_PEGAWAI_MPG_KODE
	    ) MAX_TUP ON MAX_TUP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE
	    LEFT JOIN TRANS_UNIT_PEGAWAI TUP ON TUP.TUP_ID = MAX_TUP.TUP_ID
	    LEFT JOIN (
		    SELECT SUB_THCP.* 
		    FROM TRANS_HAK_CUTI_PEG SUB_THCP
		    LEFT JOIN REF_JENIS_CUTI SUB_RJC ON SUB_RJC.RJC_KODE = SUB_THCP.REF_JENIS_CUTI_RJC_KODE
		    WHERE SUB_THCP.THCP_TAHUN = '$tahun'
			    AND SUB_RJC.REF_STATUS_ABSEN_RSA_KODE = '$kodeStatusAbsen'
	    ) THCP ON THCP.MST_PEGAWAI_MPG_KODE = TUP.MST_PEGAWAI_MPG_KODE
	    LEFT JOIN REF_JENIS_CUTI RJC ON RJC.RJC_KODE = THCP.REF_JENIS_CUTI_RJC_KODE
	    LEFT JOIN REF_STATUS_ABSEN RSA ON RSA.RSA_KODE = RJC.REF_STATUS_ABSEN_RSA_KODE
	    WHERE   MP.MPG_ISAKTIF = '1'
		    --AND NVL(MP.MPG_IS_MENINGGAL, 0) = '0'
		    AND TUP.MST_UNIT_MSU_KODE IN ($msuKode)
	    ORDER BY MP.MPG_NAMA
        ");

        return $query;
    }

    function dbSimpan($data) {
        $response = array(
            'status' => FALSE,
            'msg' => ''
        );
        $userId = $this->session->userdata('userid');

        $this->db->trans_begin();
        try {
            $tahun = $data['filter']['tahun'];

            foreach ($data['data'] as $row) {
                if (isset($row['saveMe']) && $row['saveMe'] == '1') {
                    $kodePegawai = $row['kodePegawai'];
                    $sisaHakCuti = !empty($row['sisaHakCuti'])? $row['sisaHakCuti']: 0;

                    $this->db->set('THCP_LASTUPDATE', 'SYSDATE', FALSE);
                    $this->db->set('THCP_USERUPDATE', $userId);
                    $this->db->set('THCP_SISA_CUTI', $sisaHakCuti);

                    $kodeJenisCuti = '';
                            
                    $getJenisCuti = $this->dbGetJenisCutiByStatusAbsen(array('kodeStatusAbsen' => $row['kodeStatusAbsen']));
                    if($getJenisCuti->num_rows() > 0) {
                        $rowJenisCuti = $getJenisCuti->row();
                        $kodeJenisCuti = $rowJenisCuti->RJC_KODE;
                    } else {
                        $response['msg'] = "Jenis Cuti belum dipilih. Proses simpan tidak dapat dilanjutkan.";
                        return $response;
                    }
                    
                    // UPDATE TRANS_HAK_CUTI
                    if (!empty($row['transIdHakCuti'])) {

                        $this->db->where('THCP_ID', $row['transIdHakCuti']);
                        $this->db->update('TRANS_HAK_CUTI_PEG');
                    } else {
                        // INSERT NEW ROW
                        $hakCuti = $sisaHakCuti;
                        
                        if($row['kodeStatusAbsen'] == RSA_CUTI_TAHUNAN) {
                            // INSERT TRANS_HAK_CUTI
                            $this->load->model('trans_approval_cuti_model');
                            $paramsDbGetTransHakCuti = array(
                                'kodePegawai' => $kodePegawai,
                                'tahunCuti' => $tahun
                            );
                            $dataCutiPerPegawai = $this->trans_approval_cuti_model->dbGetTransHakCuti($paramsDbGetTransHakCuti);

                            // jika sudah ada data stok cuti, hitung rekap
                            if ($dataCutiPerPegawai->num_rows() > 0) {
                                $arrDataCuti = $dataCutiPerPegawai->result_array();

                                $paramsHitungSisaCuti = array(
                                    'tahunCuti' => $tahun
                                );                            
                                $sisaCuti = $this->trans_approval_cuti_model->dbHitungSisaCutiByParams($arrDataCuti, $paramsHitungSisaCuti);

                                $hakCuti += $sisaCuti['totalSisaCuti'];
                            }
                        } // end of RSA_CUTI_TAHUNAN
                        
                        $this->db->set('THCP_HAK_CUTI', $hakCuti);
                        $this->db->set('THCP_TAHUN', $tahun);
                        $this->db->set('MST_PEGAWAI_MPG_KODE', $kodePegawai);
                        $this->db->set('THCP_TGL_MULAI', "TO_DATE('01-01-$tahun', 'DD-MM-YYYY')", FALSE);
                        $this->db->set('REF_JENIS_CUTI_RJC_KODE', $kodeJenisCuti);
                        $this->db->set('THCP_ID', "SC_TRANS_HAK_CUTI_PEG.NEXTVAL", FALSE);
                        $this->db->insert('TRANS_HAK_CUTI_PEG');
                    }
                }
            }

            if ($this->db->trans_status() === FALSE) {
                $response['msg'] = "Terjadi kesalahan saat menyimpan transaksi sisa cuti. Untuk keterangan lebih lanjut harap hubungi administrator IT.";
                $this->db->trans_rollback();
            } else {
                $response['status'] = TRUE;
                $response['msg'] = "Data berhasil disimpan.";
                $this->db->trans_commit();
            }
        } catch (Exception $e) {
            $response['msg'] = '<b>Exception:</b> ' . $e->getMessage();
        }

        return $response;
    }
    
    public function dbGetJenisCutiByStatusAbsen($params = array()) {
        $kodeStatusAbsen = $params['kodeStatusAbsen'];
        
        $query = $this->db->query("
            SELECT * 
            FROM REF_JENIS_CUTI RJC
            WHERE RJC.REF_STATUS_ABSEN_RSA_KODE = '$kodeStatusAbsen'
            ");
        
        return $query;
    }

}

/*
 * End of file trans_sisa_cuti.php
 * Location: /application/modules/sdm/models/trans_sisa_cuti_model.php
 */