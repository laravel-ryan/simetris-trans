<?php
if ( !defined( 'BASEPATH' ) )
exit( 'No direct script access allowed' );

class map_inspeksi_gudang_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }

    function get_map_inspeksi_gudang($params = null) {    
        if(!empty($params)){
          
            if($params['inputGudang']){
                $this->db->where("MIGF.SET_GUDANG_BM_SGBRGM_KODE", $params['inputGudang']);
            }
            if($params['subpelayanan']){
                $this->db->where("MIGF.MST_UNIT_INSTALASI_MINS_KODE", $params['subpelayanan']);
            }
            if($params['kamarRawat']){
                $this->db->where("MIGF.MST_KAMAR_RAWAT_MKRWT_KODE", $params['kamarRawat']);
            }
          
        }
        $this->db->select( 'MIGF.*, MUI.MINS_NAMA, MKR.MKRWT_NAMA, RJIG.RJIGF_NAMA, SGDM.SGBRGM_NAMA' );
        $this->db->select( 'CASE 
                WHEN MIGF.MIGF_ISAKTIF = \'1\' THEN \'Aktif\'
                ELSE \'Tidak Aktif\'
            END ISAKTIF', FALSE );
        $this->db->select( 'CASE 
                WHEN (MIGF.MST_UNIT_INSTALASI_MINS_KODE IS NULL OR  MIGF.MST_KAMAR_RAWAT_MKRWT_KODE IS NULL AND MIGF.SET_GUDANG_BM_SGBRGM_KODE IS NOT NULL) THEN \'Farmasi\'
                ELSE \'Lainnya\'
            END ISFARMASI', FALSE );
        $this->db->from( 'MAP_INSPEKSI_GUDANG_FAR MIGF' );
        $this->db->join( 'MST_UNIT_INSTALASI MUI', 'MUI.MINS_KODE = MIGF.MST_UNIT_INSTALASI_MINS_KODE', 'left' );
        $this->db->join( 'MST_KAMAR_RAWAT MKR', 'MKR.MKRWT_KODE = MIGF.MST_KAMAR_RAWAT_MKRWT_KODE', 'left' );
        $this->db->join( 'REF_JENIS_INSPEKSI_GUDANG_FAR RJIG', 'RJIG.RJIGF_KODE = MIGF.REF_JNS_INSP_GUD_FAR_RJIGF_KD', 'left' );
        $this->db->join( 'SET_GUDANG_BARANG_MEDIS SGDM', 'SGDM.SGBRGM_KODE = MIGF.SET_GUDANG_BM_SGBRGM_KODE', 'left' );
        $qry = $this->db->get();
        return $qry->result();
    }
    function get_ref_kat_inspeksi_gudang(){
        $this->db->select( 'RKIGF.*' );
        $this->db->select( 'CASE 
                WHEN RKIGF.RKIGF_IS_FARMASI = \'1\' THEN \'FARMASI\'
                WHEN RKIGF.RKIGF_IS_FARMASI = \'0\' THEN \'LAINNYA\'
                ELSE \'-\'
            END FARMASI', FALSE );
        $this->db->select( 'CASE 
                WHEN RKIGF.RKIGF_IS_FARMASI = \'1\' THEN \'AKTIF\'
                WHEN RKIGF.RKIGF_IS_FARMASI = \'0\' THEN \'NONAKTIF\'
                ELSE \'-\'
            END AKTIF', FALSE );
        $this->db->from('REF_KAT_INSPEKSI_GUDANG_FAR RKIGF' );
        // $this->db->where("RKIGF.RKIGF_IS_FARMASI = '1'");
        $this->db->where("RKIGF.RKIGF_ISAKTIF = '1'");
        $qry = $this->db->get();
        return $qry->result();        
    }
    function get_ref_jenis_inspeksi_gudang_basic($params){
        $this->db->select( 'RJIGF.RJIGF_KODE, RJIGF.RJIGF_NAMA' );
        $this->db->from( 'REF_JENIS_INSPEKSI_GUDANG_FAR RJIGF' );

        if($params['jenis']=='1'){
            $this->db->join( "REF_KAT_INSPEKSI_GUDANG_FAR RKIGF", "RKIGF.RKIGF_KODE = RJIGF.REF_KAT_INSP_GUD_FAR_RKIGF_KD AND RKIGF_ISAKTIF = '1' AND RKIGF_IS_FARMASI = '1' ", "left" );
             $this->db->where("RKIGF.RKIGF_IS_FARMASI = '1'");
        }else{
            $this->db->join( "REF_KAT_INSPEKSI_GUDANG_FAR RKIGF", "RKIGF.RKIGF_KODE = RJIGF.REF_KAT_INSP_GUD_FAR_RKIGF_KD AND RKIGF_ISAKTIF = '1' AND RKIGF_IS_FARMASI = '0' ", "left" );
            $this->db->where("RKIGF.RKIGF_IS_FARMASI = '0'");
        }        
 
        $this->db->where("RJIGF.RJIGF_ISAKTIF = '1'");
        $this->db->order_by("RJIGF.RJIGF_NAMA ASC");
        $qry = $this->db->get();
        return $qry->result();        
    }

    function get_ref_jenis_inspeksi_gudang($params){
        $this->db->select( 'RJIGF.*, RKIGF.RKIGF_NAMA' );
        $this->db->select( 'CASE 
                WHEN RJIGF.RJIGF_JENIS = \'T\' THEN \'Terminal\'
                WHEN RJIGF.RJIGF_JENIS = \'N\' THEN \'Node\'
                ELSE \'-\'
            END JENIS_STATUS', FALSE );
        $this->db->select( 'CASE 
                WHEN RJIGF.RJIGF_IS_CEK_KESESUAIAN = \'1\' THEN \'Iya\'
                WHEN RJIGF.RJIGF_IS_CEK_KESESUAIAN = \'0\' THEN \'Tidak\'
                ELSE \'-\'
            END CEK_KESESUAIAN', FALSE );
        $this->db->select( 'CASE 
                WHEN RJIGF.RJIGF_IS_CEK_KELENGKAPAN = \'1\' THEN \'Iya\'
                WHEN RJIGF.RJIGF_IS_CEK_KELENGKAPAN = \'0\' THEN \'Tidak\'
                ELSE \'-\'
            END CEK_KELENGKAPAN', FALSE );
        $this->db->select('RJIGF2.RJIGF_NAMA AS NAMA_PARENT');
        $this->db->from( 'REF_JENIS_INSPEKSI_GUDANG_FAR RJIGF' );
        if(!empty($params)){
            
            $this->db->join( "REF_KAT_INSPEKSI_GUDANG_FAR RKIGF", "RKIGF.RKIGF_KODE = RJIGF.REF_KAT_INSP_GUD_FAR_RKIGF_KD AND RKIGF_ISAKTIF = '1' ", "left" );
            
            if($params['kode']){
                $this->db->where("RJIGF.REF_KAT_INSP_GUD_FAR_RKIGF_KD", $params['kode']);
            }
          
        }
        
        $this->db->join( 'REF_JENIS_INSPEKSI_GUDANG_FAR RJIGF2', 'RJIGF2.RJIGF_KODE = RJIGF.RJIGF_PARENT', 'left' );
        $this->db->where("RJIGF.RJIGF_ISAKTIF = '1'");
        $this->db->order_by("MAX(CASE WHEN RJIGF.RJIGF_PARENT IS NULL THEN RKIGF.RKIGF_NAMA ELSE '' END) 
        OVER (PARTITION BY COALESCE(RJIGF.RJIGF_PARENT, RJIGF.RJIGF_KODE))");
        $this->db->order_by("COALESCE(RJIGF.RJIGF_PARENT, RJIGF.RJIGF_KODE)");
        $this->db->order_by("RJIGF.RJIGF_PARENT DESC");
        $this->db->order_by("RKIGF.RKIGF_NAMA ASC");
        $qry = $this->db->get();
        return $qry->result();        
    }

    function saveMapInspeksiGudang($param) {
        $result = array(
            'id' => 0,
            'status' => 0,
            'msg' => ''
        );
        if($param){
            $this->db->trans_begin();
                $id = null;
                // $jenis = $param['inputJenis'][$v];
                $this->db->set("MST_UNIT_INSTALASI_MINS_KODE", $param['input_unit']);
                $this->db->set("MST_KAMAR_RAWAT_MKRWT_KODE", $param['input_kamar_rawat']);
                $this->db->set("SET_GUDANG_BM_SGBRGM_KODE", $param['input_gudang']);
                $this->db->set("MIGF_USERUPDATE", $this->session->userdata('userid'));
                $this->db->set("MIGF_LASTUPDATE", "SYSDATE", FALSE);
                $this->db->set("REF_JNS_INSP_GUD_FAR_RJIGF_KD", $param['inputJenis']);
                if($param['input_kode'] !== null){
                    $id = $param['input_kode'];
                }

                if($id){
                    //update 
                    $this->db->where("MIGF_ID", $id);
                    $this->db->update("MAP_INSPEKSI_GUDANG_FAR MIGF");
                }else{
                    //insert
                    // if( $param['kodePegawaiKirim']){
                    //  $this->db->set("MST_PEGAWAI_MPG_KODE_KIRIM", $param['kodePegawaiKirim']);
                    // }
                    $id = $this->ora_get_guid();
                    $this->db->set('MIGF_ID', $id);
                    $this->db->set("MIGF_USERINSERT", $this->session->userdata('userid'));
                    $this->db->set("MIGF_INSERTDATE", "SYSDATE", FALSE);
                    $this->db->insert('MAP_INSPEKSI_GUDANG_FAR MIGF');
                }
         
            
            if ($this->db->trans_status() === TRUE ) {
                $this->db->trans_commit();
                $result['status'] = 1;
                $result['id'] = $id;
                return $result;
            } else {
                $this->db->trans_rollback();
                return $result;
            }
        }else{
            return $result;
        }
        
    }
    
    function saveRefKatGudang($param) {
        $result = array(
            'id' => 0,
            'status' => 0,
            'msg' => ''
        );
        if($param){
            $this->db->trans_begin();
            $id = null;
            $this->db->set("RKIGF_NAMA", $param['kat_nama']);
            $this->db->set("RKIGF_IS_FARMASI", $param['kat_is_farmasi']);
            // $this->db->set("RKIGF_ISAKTIF", $param['inputGudang']);
            $this->db->set("RKIGF_USERUPDATE", $this->session->userdata('userid'));
            $this->db->set("RKIGF_LASTUPDATE", "SYSDATE", FALSE);
            if($param['kat_kode'] !== null){
                $id = $param['kat_kode'];
            }

            if($id){
                $this->db->where("RKIGF_KODE", $id);
                $this->db->update("REF_KAT_INSPEKSI_GUDANG_FAR ");
            }else{
                $id = $this->ora_get_sequence('SC_REF_KAT_INSPEKSI_GUDANG_FAR');
                $this->db->set('RKIGF_KODE', $id);
                $this->db->insert('REF_KAT_INSPEKSI_GUDANG_FAR ');
            }
            
            if ($this->db->trans_status() === TRUE ) {
                $this->db->trans_commit();
                $result['status'] = 1;
                $result['id'] = $id;
                return $result;
            } else {
                $this->db->trans_rollback();
                return $result;
            }
        }else{
            return $result;
        }
        
    }
    function saveRefJenisGudang($param) {
        $result = array(
            'id' => 0,
            'status' => 0,
            'msg' => ''
        );
        if($param){
            $this->db->trans_begin();
            $id = null;
            $this->db->set("RJIGF_NAMA", $param['jenis_nama']);
            $this->db->set("RJIGF_PARENT", $param['jenis_parent']);
            $this->db->set("RJIGF_JENIS", $param['jenis_jenis']);
            $this->db->set("RJIGF_IS_CEK_KESESUAIAN", $param['jenis_kesesuaian']);
            $this->db->set("RJIGF_IS_ALL_RUANGAN", $param['jenis_is_all_ruang']);
            $this->db->set("RJIGF_IS_CEK_KELENGKAPAN", $param['jenis_kelengkapan']);
            $this->db->set("REF_KAT_INSP_GUD_FAR_RKIGF_KD", $param['jenis_kat']);
            $this->db->set("RJIGF_URUTAN_TAMPIL", $param['jenis_urut']);
            $this->db->set("RJIGF_USERUPDATE", $this->session->userdata('userid'));
            $this->db->set("RJIGF_LASTUPDATE", "SYSDATE", FALSE);
            if($param['jenis_kode'] !== null){
                $id = $param['jenis_kode'];
            }

            if($id){
                $this->db->where("RJIGF_KODE", $id);
                $this->db->update("REF_JENIS_INSPEKSI_GUDANG_FAR ");
            }else{
                $id = $this->ora_get_sequence('SC_REF_JNS_INSPEKSI_GUDANG_FAR');
                $this->db->set('RJIGF_KODE', $id);
                $this->db->insert('REF_JENIS_INSPEKSI_GUDANG_FAR ');
            }
            
            if ($this->db->trans_status() === TRUE ) {
                $this->db->trans_commit();
                $result['status'] = 1;
                $result['id'] = $id;
                return $result;
            } else {
                $this->db->trans_rollback();
                return $result;
            }
        }else{
            return $result;
        }
        
    }
}

