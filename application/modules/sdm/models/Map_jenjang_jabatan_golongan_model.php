<?php

if (!defined('BASEPATH')) exit('No direct script access allowed');

class Map_jenjang_jabatan_golongan_model extends MY_Model {
	public function __construct() {
		parent::__construct();
	}

    function s2PilihJenjang($q){
        $this->db->select("RJJF_KODE AS \"id\"");
        $this->db->select("RJJF_NAMA AS \"text\"");
        $this->db->where("RJJF_ISAKTIF", "1");
        $this->db->like('UPPER(RJJF_NAMA)', strtoupper($q));
        $this->db->order_by("RJJF_URUTAN_LEVEL_JENJANG DESC");
        $query = $this->db->get('REF_JENJANG_JAB_FUNGSIONAL');
        return $query->result_array();
    }

    function dataJabFung($kode_jenjang){
        $sql="SELECT 
            MJ.REF_JN_JB_FNG_RJJABF_KODE AS KODE_JABATAN,
            RJJABF.RJJABF_NAMA AS NAMA_JABATAN,
            MJ.RJJFF_ISAKTIF AS IS_AKTIF
            FROM MAP_JENJANG_JNS_JAB_FUNG MJ
            LEFT JOIN REF_JENIS_JAB_FUNGSIONAL RJJABF ON RJJABF.RJJABF_KODE = MJ.REF_JN_JB_FNG_RJJABF_KODE
            WHERE MJ.REF_JENJANG_JAB_FUNG_RJJF_KODE = '".$kode_jenjang."'
        ";
        $query= $this->db->query($sql);
        $result = $query->result_array();
        return $result;
    }

    function dataGolongan($kode_jenjang){
        $sql="SELECT MJ.REF_GOLONGAN_PEGAWAI_RGPG_KODE AS KODE_GOLONGAN
                ,RGPG.RGPG_NAMA AS NAMA_GOLONGAN
                ,MJ.MJGP_URUTAN_PER_JENJANG AS URUTAN
                ,MJ.MJGP_ISAKTIF AS IS_AKTIF
            FROM MAP_JENJANG_GOL_PEGAWAI MJ
            LEFT JOIN REF_GOLONGAN_PEGAWAI RGPG ON RGPG.RGPG_KODE = MJ.REF_GOLONGAN_PEGAWAI_RGPG_KODE 
            WHERE MJ.REF_JENJANG_JAB_FUNG_RJJF_KODE = '".$kode_jenjang."'
        ";
        $query= $this->db->query($sql);
        $result = $query->result_array();
        return $result;
    }

    function dataKoefPredikat($kode_jenjang){
        $sql="SELECT 
            SKPKP.REF_KOEF_PRED_KIN_PEG_RFPKP_KD AS KODE_KOEF_PREDIKAT,
            RKPKP.RFPKP_NAMA AS NAMA_KOEF_PREDIKAT,
            SKPKP.SKPKP_KOEF_KINERJA AS KOEF_PREDIKAT,
            SKPKP.SKPKP_ISAKTIF AS IS_AKTIF
            FROM SET_KOEF_PREDIKAT_KINERJA_PEG SKPKP
            LEFT JOIN REF_KOEF_PREDIKAT_KINERJA_PEG RKPKP ON RKPKP.RFPKP_KODE = SKPKP.REF_KOEF_PRED_KIN_PEG_RFPKP_KD
            WHERE SKPKP.REF_JENJANG_JAB_FUNG_RJJF_KODE = '".$kode_jenjang."'
        ";
        $query= $this->db->query($sql);
        $result = $query->result_array();
        return $result;
    }

    function getJabFung(){
        $this->db->select("RJJABF_KODE AS KODE_JABATAN");
        $this->db->select("RJJABF_NAMA AS NAMA_JABATAN");
        $this->db->where("RJJABF_ISAKTIF", '1');
        $this->db->order_by("RJJABF_NAMA");
        $query = $this->db->get("REF_JENIS_JAB_FUNGSIONAL");
        return $query->result_array();
    }
    function getGolongan(){
        $this->db->select("RGPG_KODE AS KODE_GOLONGAN");
        $this->db->select("RGPG_NAMA AS NAMA_GOLONGAN");
        $this->db->where("RGPG_ISAKTIF", '1');
        $this->db->order_by("RGPG_NO_URUT");
        $query = $this->db->get("REF_GOLONGAN_PEGAWAI");
        return $query->result_array();
    }
    function getKoefPredikat(){
        $this->db->select("RFPKP_KODE AS KODE_KOEF_PREDIKAT");
        $this->db->select("RFPKP_NAMA AS NAMA_KOEF_PREDIKAT");
        $this->db->where("RFPKP_ISAKTIF", '1');
        $query = $this->db->get("REF_KOEF_PREDIKAT_KINERJA_PEG");
        return $query->result_array();
    }
    function isExistKodeJenjang($kode_jenjang){
        $this->db->select("RJJF_KODE");
        $this->db->where("RJJF_KODE", $kode_jenjang);
        $query = $this->db->get('REF_JENJANG_JAB_FUNGSIONAL');
        $result = $query->row_array();
        if($result){
            return TRUE;
        }
        else{
            return FALSE;
        }
    }
    function simpanMappingJabFung($data_jab_fung, $kode_jenjang, $id_mapping_jabfung){

        $userid = $this->session->userdata('userid');

        if($data_jab_fung['KODE_JABATAN'] != ''){

            $this->db->trans_begin();

            $is_aktif = $data_jab_fung['IS_AKTIF']=='true'?1:0;
            $this->db->set("REF_JENJANG_JAB_FUNG_RJJF_KODE", $kode_jenjang);
            $this->db->set("REF_JN_JB_FNG_RJJABF_KODE",$data_jab_fung['KODE_JABATAN']);
            $this->db->set("RJJFF_ISAKTIF", $is_aktif);
            $this->db->set("RJJFF_LASTUPDATE","SYSDATE", FALSE);
            $this->db->set("RJJFF_USERUPDATE", $userid);
            
            if($id_mapping_jabfung != ''){
                $this->db->where("RJJFF_ID", $id_mapping_jabfung);
                $this->db->update('MAP_JENJANG_JNS_JAB_FUNG');
            }
            else{
                $id = $this->ora_get_sequence('SC_MAP_JENJANG_JNS_JAB_FUNG');
                $this->db->set('RJJFF_ID', $id);
                $this->db->insert('MAP_JENJANG_JNS_JAB_FUNG');
            }
            
            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                return FALSE;
            } else {
                $this->db->trans_commit();
                return TRUE;
            }
        }
        else{
            return TRUE;
        }
    }
    function getMapJabFung($param = array()){
        $arr_where = array();
        if($param){
            if(isset($param['kode_jenjang'])){
                $arr_where[] = array(
                    'condition'=>"REF_JENJANG_JAB_FUNG_RJJF_KODE = '".$param['kode_jenjang']."'",
                    'operator'=>'AND'
                );
            }

            if(isset($param['kode_jabatan'])){
                $arr_where[] = array(
                    'condition'=>"REF_JN_JB_FNG_RJJABF_KODE = '".$param['kode_jabatan']."'",
                    'operator'=>'AND'
                );
            }
        }
        $where = '';
        foreach ($arr_where as $key => $value) {
            if($where == ''){
                $where = ' WHERE '.$value['condition'];
            }
            else{
                $where .= " ".$value['operator']." ".$value['condition'];
            }
        }

        $sql="SELECT
            RJJFF_ID AS ID,
            REF_JENJANG_JAB_FUNG_RJJF_KODE AS KODE_JENJANG,
            REF_JN_JB_FNG_RJJABF_KODE AS KODE_JABATAN,
            RJJFF_ISAKTIF AS IS_AKTIF,
            TO_CHAR(RJJFF_LASTUPDATE, 'DD-MM-YYYY') AS LASTUPDATE,
            RJJFF_USERUPDATE AS USERUPDATE
            FROM MAP_JENJANG_JNS_JAB_FUNG
            $where";
            // echo '<pre>';var_dump($sql);echo '</pre>';die();
        $query= $this->db->query($sql);
        $result = $query->result_array();
        return $result;
    }

    function simpanMappingGolongan($data_golongan, $kode_jenjang, $id_mapping_golongan){

        $userid = $this->session->userdata('userid');

        if($data_golongan['KODE_GOLONGAN'] != ''){

            $this->db->trans_begin();

            $is_aktif = $data_golongan['IS_AKTIF']=='true'?1:0;

            $urutan = 1;
            if($data_golongan['URUTAN'] != ''){
                $urutan = $data_golongan['URUTAN'];
            }

            $this->db->set("REF_JENJANG_JAB_FUNG_RJJF_KODE", $kode_jenjang);
            $this->db->set("REF_GOLONGAN_PEGAWAI_RGPG_KODE", $data_golongan['KODE_GOLONGAN']);
            $this->db->set("MJGP_URUTAN_PER_JENJANG", $urutan);
            $this->db->set("MJGP_ISAKTIF", $is_aktif);
            $this->db->set("MJGP_LASTUPDATE", "SYSDATE", FALSE);
            $this->db->set("MJGP_USERUPDATE", $userid);
            
            if($id_mapping_golongan != ''){
                $this->db->where("MJGP_ID", $id_mapping_golongan);
                $this->db->update('MAP_JENJANG_GOL_PEGAWAI');
            }
            else{
                $id = $this->ora_get_sequence('SC_MAP_JENJANG_GOL_PEGAWAI');
                $this->db->set('MJGP_ID', $id);
                $this->db->insert('MAP_JENJANG_GOL_PEGAWAI');
            }
            
            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                return FALSE;
            } else {
                $this->db->trans_commit();
                return TRUE;
            }
        }
        else{
            return TRUE;
        }
    }

    function simpanSetKoefPredikat($data_set_koef_predikat, $kode_jenjang, $id_set_koef_predikat){

        $userid = $this->session->userdata('userid');

        if($data_set_koef_predikat['KODE_KOEF_PREDIKAT'] != ''){

            $this->db->trans_begin();

            $is_aktif = $data_set_koef_predikat['IS_AKTIF']=='true'?1:0;

            $koef_predikat = 1;
            if($data_set_koef_predikat['KOEF_PREDIKAT'] != ''){
                $koef_predikat = $data_set_koef_predikat['KOEF_PREDIKAT'];
            }

            $this->db->set("REF_JENJANG_JAB_FUNG_RJJF_KODE", $kode_jenjang);
            $this->db->set("REF_KOEF_PRED_KIN_PEG_RFPKP_KD", $data_set_koef_predikat['KODE_KOEF_PREDIKAT']);
            $this->db->set("SKPKP_KOEF_KINERJA", $koef_predikat);
            $this->db->set("SKPKP_ISAKTIF", $is_aktif);
            $this->db->set("SKPKP_LASTUPDATE", "SYSDATE", FALSE);
            $this->db->set("SKPKP_USERUPDATE", $userid);
            
            if($id_set_koef_predikat != ''){
                $this->db->where("SKPKP_ID", $id_set_koef_predikat);
                $this->db->update('SET_KOEF_PREDIKAT_KINERJA_PEG');
            }
            else{
                $id = $this->ora_get_sequence('SC_SET_KOEF_PREDIKAT');
                $this->db->set('SKPKP_ID', $id);
                $this->db->insert('SET_KOEF_PREDIKAT_KINERJA_PEG');
            }
            
            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                return FALSE;
            } else {
                $this->db->trans_commit();
                return TRUE;
            }
        }
        else{
            return TRUE;
        }
    }

    function getMapGolongan($param = array()){
        $arr_where = array();
        if($param){
            if(isset($param['kode_jenjang'])){
                $arr_where[] = array(
                    'condition'=>"REF_JENJANG_JAB_FUNG_RJJF_KODE = '".$param['kode_jenjang']."'",
                    'operator'=>'AND'
                );
            }

            if(isset($param['kode_golongan'])){
                $arr_where[] = array(
                    'condition'=>"REF_GOLONGAN_PEGAWAI_RGPG_KODE = '".$param['kode_golongan']."'",
                    'operator'=>'AND'
                );
            }
        }
        $where = '';
        foreach ($arr_where as $key => $value) {
            if($where == ''){
                $where = ' WHERE '.$value['condition'];
            }
            else{
                $where .= " ".$value['operator']." ".$value['condition'];
            }
        }

        $sql="SELECT
            MJGP_ID AS ID,
            REF_JENJANG_JAB_FUNG_RJJF_KODE AS KODE_JENJANG,
            REF_GOLONGAN_PEGAWAI_RGPG_KODE AS KODE_GOLONGAN,
            MJGP_URUTAN_PER_JENJANG AS URUTAN_PERJENJANG,
            MJGP_ISAKTIF AS IS_AKTIF,
            TO_CHAR(MJGP_LASTUPDATE, 'DD-MM-YYYY') AS LASTUPDATE,
            MJGP_USERUPDATE AS USERUPDATE
            FROM MAP_JENJANG_GOL_PEGAWAI
            $where";
            // echo '<pre>';var_dump($sql);echo '</pre>';die();
        $query= $this->db->query($sql);
        $result = $query->result_array();
        return $result;
    }

    function getSetKoefPredikat($param = array()){
        $arr_where = array();
        if($param){
            if(isset($param['kode_jenjang'])){
                $arr_where[] = array(
                    'condition'=>"SKPKP.REF_JENJANG_JAB_FUNG_RJJF_KODE = '".$param['kode_jenjang']."'",
                    'operator'=>'AND'
                );
            }

            if(isset($param['kode_koef_predikat'])){
                $arr_where[] = array(
                    'condition'=>"SKPKP.REF_KOEF_PRED_KIN_PEG_RFPKP_KD = '".$param['kode_koef_predikat']."'",
                    'operator'=>'AND'
                );
            }
        }
        $where = '';
        foreach ($arr_where as $key => $value) {
            if($where == ''){
                $where = ' WHERE '.$value['condition'];
            }
            else{
                $where .= " ".$value['operator']." ".$value['condition'];
            }
        }

        $sql="SELECT 
            SKPKP.SKPKP_ID AS ID,
            SKPKP.REF_KOEF_PRED_KIN_PEG_RFPKP_KD AS KODE_KOEF_PREDIKAT,
            RKPKP.RFPKP_NAMA AS NAMA_KOEF_PREDIKAT,
            SKPKP.SKPKP_KOEF_KINERJA AS KOEF_PREDIKAT,
            SKPKP.SKPKP_ISAKTIF AS IS_AKTIF
            FROM SET_KOEF_PREDIKAT_KINERJA_PEG SKPKP
            LEFT JOIN REF_KOEF_PREDIKAT_KINERJA_PEG RKPKP ON RKPKP.RFPKP_KODE = SKPKP.REF_KOEF_PRED_KIN_PEG_RFPKP_KD
            $where";

            // echo '<pre>';var_dump($sql);echo '</pre>';die();
        $query= $this->db->query($sql);
        $result = $query->result_array();
        return $result;
    }

    function loadSetAngkaKredit($kode_jenjang){
        $sql="SELECT 
            SAKK_ID,
            REF_JENJANG_JAB_FUNG_RJJF_KODE,
            SAKK_MIN_ANGK_KRED_KEPANGKATAN AS KEPANGKATAN,
            SAKK_MIN_ANGK_KRED_JENJANG AS JENJANG,
            SAKK_ISAKTIF AS IS_AKTIF
            FROM SET_ANGKA_KREDIT_KUMULATIF
            WHERE REF_JENJANG_JAB_FUNG_RJJF_KODE = ".$kode_jenjang."
            --AND SAKK_ISAKTIF = '1'";
        $query= $this->db->query($sql);
        $result = $query->row_array();
        return $result;

    }
    function simpanSetAngkaKredit($data_angka_kredit){
        $angka_kredit_kepangkatan = $data_angka_kredit['angka_kredit_kepangkatan'];
        $angka_kredit_jenjang = $data_angka_kredit['angka_kredit_jenjang'];
        $status_aktif_set_angka_kredit = $data_angka_kredit['status_aktif_set_angka_kredit'];
        $kode_jenjang = $data_angka_kredit['kode_jenjang'];
        $userid = $this->session->userdata('userid');

        $db_angka_kredit = $this->loadSetAngkaKredit($kode_jenjang);
        $id_angka_kredit = '';
        if($db_angka_kredit){
            $id_angka_kredit = $db_angka_kredit['SAKK_ID']; 
        }

        $is_aktif = '0';
        if($status_aktif_set_angka_kredit == 'on'){
            $is_aktif = '1';
        }

        $this->db->trans_begin();

        $this->db->set("REF_JENJANG_JAB_FUNG_RJJF_KODE", $kode_jenjang);
        $this->db->set("SAKK_MIN_ANGK_KRED_KEPANGKATAN", $angka_kredit_kepangkatan);
        $this->db->set("SAKK_MIN_ANGK_KRED_JENJANG", $angka_kredit_jenjang);
        $this->db->set("SAKK_ISAKTIF", $is_aktif);
        $this->db->set("SAKK_LASTUPDATE","SYSDATE", FALSE);
        $this->db->set("SAKK_USERUPDATE", $userid);

        if($id_angka_kredit != ''){
            $this->db->where('SAKK_ID',$id_angka_kredit);
            $this->db->update('SET_ANGKA_KREDIT_KUMULATIF');
        }
        else{
            $id_angka_kredit = $this->ora_get_sequence('SC_SET_ANGKA_KREDIT_KUMULATIF');
            $this->db->set('SAKK_ID',$id_angka_kredit);
            $this->db->insert('SET_ANGKA_KREDIT_KUMULATIF');
        }
        if ($this->db->trans_status() === FALSE) {
                    $this->db->trans_rollback();
                    return FALSE;
        } else {
                    $this->db->trans_commit();
                    return TRUE;
        }
    }
}