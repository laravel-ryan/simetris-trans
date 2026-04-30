<?php defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Created 23/10/2023
 * 
 */

class Input_kompetensi_model extends MY_Model
{
    public function __construct(){
        parent::__construct();
        $this->is_admin = $this->session->userdata('isadmin');
        //$this->db = $this->load->database('default', TRUE);
    }

    public function get_data($param){
        switch ($param['segment']) {
            case 'jenis':
                $this->db->select('RJKPRS_KODE');
                $this->db->select('RJKPRS_TIPE_PEGAWAI');
                $this->db->select("CASE 
                    WHEN RJKPRS_TIPE_PEGAWAI = '1' THEN 'Medis/paramedis'
                    WHEN RJKPRS_TIPE_PEGAWAI = '2' THEN 'Non Medis'
                    WHEN RJKPRS_TIPE_PEGAWAI = 'A' THEN 'All' 
                    ELSE '-' 
                END
                AS TIPE_PEGAWAI_TEXT");
                $this->db->select('RJKPRS_SUB_TIPE_PEGAWAI');
                $this->db->select("CASE 
                    WHEN RJKPRS_SUB_TIPE_PEGAWAI = '1.1' THEN 'Dokter'
                    WHEN RJKPRS_SUB_TIPE_PEGAWAI = '1.2' THEN 'Perawat/Bidan'
                    WHEN RJKPRS_SUB_TIPE_PEGAWAI = '1.3' THEN 'Nakes Lain' 
                    WHEN RJKPRS_SUB_TIPE_PEGAWAI = '1.4' THEN 'Penunjang Medis' 
                    WHEN RJKPRS_SUB_TIPE_PEGAWAI = '2.1' THEN 'Non Medis' 
                    WHEN RJKPRS_SUB_TIPE_PEGAWAI = 'A' THEN 'All' 
                    ELSE '-' 
                END
                AS SUB_TIPE_PEGAWAI_TEXT");
                $this->db->select('RJKPRS_JENIS_KETENAGAKERJAAN');
                $this->db->select('RJKPRS_NAMA');
                $this->db->select('RJKPRS_ISAKTIF AS ISAKTIF');
                $this->db->from('REF_JENIS_KOMPETENSI_PEG_RS');
                $query = $this->db->get();
                return $query;
                break;

            case 'kewenangan':
                $this->db->select('MKKPR.MKKPRS_KODE');
                $this->db->select('MKKPR.MKKPRS_TIPE_PEGAWAI');
                $this->db->select("CASE 
                    WHEN MKKPR.MKKPRS_TIPE_PEGAWAI = '1' THEN 'Medis/paramedis'
                    WHEN MKKPR.MKKPRS_TIPE_PEGAWAI = '2' THEN 'Non Medis'
                    WHEN MKKPR.MKKPRS_TIPE_PEGAWAI = 'A' THEN 'All' 
                    ELSE '-' 
                END
                AS TIPE_PEGAWAI_TEXT");
                $this->db->select('MKKPR.MKKPRS_SUB_TIPE_PEGAWAI');
                $this->db->select("CASE 
                    WHEN MKKPR.MKKPRS_SUB_TIPE_PEGAWAI = '1.1' THEN 'Dokter'
                    WHEN MKKPR.MKKPRS_SUB_TIPE_PEGAWAI = '1.2' THEN 'Perawat/Bidan'
                    WHEN MKKPR.MKKPRS_SUB_TIPE_PEGAWAI = '1.3' THEN 'Nakes Lain' 
                    WHEN MKKPR.MKKPRS_SUB_TIPE_PEGAWAI = '1.4' THEN 'Penunjang Medis' 
                    WHEN MKKPR.MKKPRS_SUB_TIPE_PEGAWAI = '2.1' THEN 'Non Medis' 
                    WHEN MKKPR.MKKPRS_SUB_TIPE_PEGAWAI = 'A' THEN 'All' 
                    ELSE '-' 
                END
                AS SUB_TIPE_PEGAWAI_TEXT");
                $this->db->select('MKKPR.MKKPRS_JENIS_KETENAGAKERJAAN');
                $this->db->select('MKKPR.MKKPRS_NAMA_KOMPETENSI');
                $this->db->select('MKKPR.MKKPRS_KET_KOMPETENSI');
                $this->db->select('MKKPR.MKKPRS_PARENT');
                $this->db->select('MKKPR2.MKKPRS_NAMA_KOMPETENSI AS PARENT_TEXT');
                $this->db->select('MKKPR.MKKPRS_ISAKTIF AS ISAKTIF');
                $this->db->from('MST_KEWENANGAN_KOMPET_PEG_RS MKKPR');
                $this->db->join('MST_KEWENANGAN_KOMPET_PEG_RS MKKPR2','MKKPR2.MKKPRS_KODE = MKKPR.MKKPRS_PARENT', 'LEFT');
                $query = $this->db->get();
                return $query;
                break;
            default:
                return false;
        }
    }

    public function save_data($post_data)
    {
        switch ($post_data['segment']) {
            case 'jenis':
                $this->db->set('RJKPRS_TIPE_PEGAWAI', $post_data['input_type']);
                $this->db->set('RJKPRS_SUB_TIPE_PEGAWAI', $post_data['input_sub_type']);
                $this->db->set('RJKPRS_NAMA', $post_data['input_nama']);
                if(isset($post_data['input_ketenagakerjaan'])){
                    $val_ketenagakerjaan = '';
                    $inp_ketenagakerjaan = implode('|',$this->input->post('input_ketenagakerjaan'));
                    if(!empty($inp_ketenagakerjaan)){
                        $val_ketenagakerjaan = $inp_ketenagakerjaan;
                    }
                    $this->db->set('RJKPRS_JENIS_KETENAGAKERJAAN', $val_ketenagakerjaan);
                }
                if(isset($post_data['input_aktif'])){
                    if(!empty($post_data['input_aktif'])){
                        $this->db->set('RJKPRS_ISAKTIF', $post_data['input_aktif']);
                    }else{
                        $this->db->set('RJKPRS_ISAKTIF', '1');
                    }
                }else{
                    $this->db->set('RJKPRS_ISAKTIF', '0');
                }

                $this->db->set('RJKPRS_LASTUPDATE', 'SYSDATE', FALSE);
                $this->db->set('RJKPRS_USERUPDATE', $this->session->userdata('userid'));
                if(  $post_data['input_act']=='CREATE'  )
                {
                    $idTrans = $this->ora_get_sequence('SC_REF_JENIS_KOMPETENSI_PEG');
                    $this->db->set('RJKPRS_KODE', $idTrans);
                    return $this->db->insert('REF_JENIS_KOMPETENSI_PEG_RS');
                }else{
                    $this->db->where('RJKPRS_KODE', $post_data['input_id']);
                    return $this->db->update('REF_JENIS_KOMPETENSI_PEG_RS');
                }
                break;

            case 'kewenangan':
                $this->db->set('MKKPRS_TIPE_PEGAWAI', $post_data['input_type']);
                $this->db->set('MKKPRS_SUB_TIPE_PEGAWAI', $post_data['input_sub_type']);
                $this->db->set('MKKPRS_NAMA_KOMPETENSI', $post_data['input_nama']);
                $this->db->set('MKKPRS_KET_KOMPETENSI', $post_data['input_keterangan']);
                $this->db->set('MKKPRS_PARENT', $post_data['input_parent']);
                if(isset($post_data['input_ketenagakerjaan'])){
                    $val_ketenagakerjaan = '';
                    $inp_ketenagakerjaan = implode('|',$this->input->post('input_ketenagakerjaan'));
                    if(!empty($inp_ketenagakerjaan)){
                        $val_ketenagakerjaan = $inp_ketenagakerjaan;
                    }
                    $this->db->set('MKKPRS_JENIS_KETENAGAKERJAAN', $val_ketenagakerjaan);
                }
                if(isset($post_data['input_aktif'])){
                    if(!empty($post_data['input_aktif'])){
                        $this->db->set('MKKPRS_ISAKTIF', $post_data['input_aktif']);
                    }else{
                        $this->db->set('MKKPRS_ISAKTIF', '1');
                    }
                }else{
                    $this->db->set('MKKPRS_ISAKTIF', '0');
                }

                $this->db->set('MKKPRS_INSERTDATE', 'SYSDATE', FALSE);
                $this->db->set('MKKPRS_USERUPDATE', $this->session->userdata('userid'));
                if(  $post_data['input_act']=='CREATE'  )
                {
                    $idTrans = $this->ora_get_sequence('SC_MST_KEWENANGAN_KOMPET_PEG');
                    $this->db->set('MKKPRS_LASTUPDATE', 'SYSDATE', FALSE);
                    $this->db->set('MKKPRS_USERINSERT', $this->session->userdata('userid'));
                    $this->db->set('MKKPRS_KODE', $idTrans);
                    return $this->db->insert('MST_KEWENANGAN_KOMPET_PEG_RS');
                }else{
                    $this->db->where('MKKPRS_KODE', $post_data['input_id']);
                    return $this->db->update('MST_KEWENANGAN_KOMPET_PEG_RS');
                }
                break;
           
            default:
                return false;
        }
    }

    public function delete_data($id, $segment)
    {
        switch ($segment) {
            case 'jenis':
                $this->db->where("RJKPRS_KODE",$id);
                return $this->db->delete('REF_JENIS_KOMPETENSI_PEG_RS');
                break;

            case 'kewenangan':
                $this->db->where("MKKPRS_KODE",$id);
                return $this->db->delete('MST_KEWENANGAN_KOMPET_PEG_RS');
                break;
            
            default:
                return false;
        }
    }

    public function get_id($segment)
    {
        switch ($segment) {
            case 'jenis':
                $this->db->select("RJKPRS_KODE");
                $this->db->from("REF_JENIS_KOMPETENSI_PEG_RS");
                $qry = $this->db->get();
                if ($qry->num_rows()<1){
                    return '01';
                }
                else{
                    $this->db->select("(to_number(max(RJKPRS_KODE)) + 1) AS NEW_ID");
                    $this->db->from("REF_JENIS_KOMPETENSI_PEG_RS");
                    $qry = $this->db->get();
                    foreach ($qry->result() as $row) {
                            $id = $row->NEW_ID;
                    }
                    return $id;
                }
                break;

            default:
                return false;
        }
    }

    public function check_data($param){
        switch ($param['segment']) {
            case 'jenis':
                $this->db->select('RJKPRS_KODE');
                $this->db->select('RJKPRS_TIPE_PEGAWAI');
                $this->db->select('RJKPRS_NAMA');
                $this->db->from('REF_JENIS_KOMPETENSI_PEG_RS');
                $this->db->where('RJKPRS_KODE', $param['id_check']);
                return $this->db->get();
                break;

            case 'kewenangan':
                $this->db->select('MKKPRS_KODE');
                $this->db->select('MKKPRS_TIPE_PEGAWAI');
                $this->db->select('RJKPRS_NAMA');
                $this->db->from('MKKPRS_NAMA_KOMPETENSI');
                $this->db->where('MKKPRS_KODE', $param['id_check']);
                return $this->db->get();
                break;
            
            default:
                return false;
        }
    }

    public function search_data($param){
        switch ($param['segment']) {
            case 'jenis':
                $this->db->select('RJKPRS_KODE');
                $this->db->select('RJKPRS_TIPE_PEGAWAI');
                $this->db->select("CASE 
                    WHEN RJKPRS_TIPE_PEGAWAI = '1' THEN 'Medis/paramedis'
                    WHEN RJKPRS_TIPE_PEGAWAI = '2' THEN 'Non Medis'
                    WHEN RJKPRS_TIPE_PEGAWAI = 'A' THEN 'All' 
                    ELSE '-' 
                END
                AS TIPE_PEGAWAI_TEXT");
                $this->db->select('RJKPRS_SUB_TIPE_PEGAWAI');
                $this->db->select("CASE 
                    WHEN RJKPRS_SUB_TIPE_PEGAWAI = '1.1' THEN 'Dokter'
                    WHEN RJKPRS_SUB_TIPE_PEGAWAI = '1.2' THEN 'Perawat/Bidan'
                    WHEN RJKPRS_SUB_TIPE_PEGAWAI = '1.3' THEN 'Nakes Lain' 
                    WHEN RJKPRS_SUB_TIPE_PEGAWAI = '1.4' THEN 'Penunjang Medis' 
                    WHEN RJKPRS_SUB_TIPE_PEGAWAI = '2.1' THEN 'Non Medis' 
                    WHEN RJKPRS_SUB_TIPE_PEGAWAI = 'A' THEN 'All' 
                    ELSE '-' 
                END
                AS SUB_TIPE_PEGAWAI_TEXT");
                $this->db->select('RJKPRS_JENIS_KETENAGAKERJAAN');
                $this->db->select('RJKPRS_NAMA');
                $this->db->select('RJKPRS_ISAKTIF AS ISAKTIF');
                $this->db->from('REF_JENIS_KOMPETENSI_PEG_RS');
                if(isset($param['type']) && $param['type'] != 'A'){
                    $this->db->where('RJKPRS_TIPE_PEGAWAI', $param['type']);
                }
                if(isset($param['subtype']) && $param['subtype'] != 'A'){
                    $this->db->where('RJKPRS_SUB_TIPE_PEGAWAI', $param['subtype']);
                }
                return $this->db->get();
                break;

            default:
                return false;
        }
        
    }
    
    public function m_jenis_ketenagakerjaan($id = array()) {
        $this->db->select('RJKTK_KODE AS id');
        $this->db->select('RJKTK_NAMA AS nama');
        $this->db->where('RJKTK_ISAKTIF', '1');
        if(isset($id['RJKTK_KODE'])){
            $this->db->where('RJKTK_KODE', $id['RJKTK_KODE']);
        }
        if(isset($id['RJKTK_TIPE'])){
            if($id['RJKTK_TIPE'] == '1' || $id['RJKTK_TIPE'] == '2'){
                if($id['RJKTK_TIPE'] == '1'){
                    $type = array('1', '3', '4');
                }else if($id['RJKTK_TIPE'] == '2'){
                    $type = array('2');
                }
                $this->db->where_in('RJKTK_TIPE', $type);
            }
        }
       
        $query = $this->db->get('REF_JENIS_KETENAGAKERJAAN');
        $result = $query->result_array();
        return $result;
    }

    public function m_parent_ketenagakerjaan() {
        $this->db->select('MKKPRS_KODE AS id');
        $this->db->select('MKKPRS_NAMA_KOMPETENSI AS nama');
        $this->db->where('MKKPRS_ISAKTIF', '1');
        $query = $this->db->get('MST_KEWENANGAN_KOMPET_PEG_RS');
        $result = $query->result_array();
        return $result;
    }

    public function m_ketenagakerjaan_in($parm = array()) {
        $this->db->select('RJKTK_NAMA');
        $this->db->where_in('RJKTK_KODE', $parm);
        $query = $this->db->get('REF_JENIS_KETENAGAKERJAAN');
        $result = $query->result_array();
        return $result;
    }

    public function m_jenis() {
        $this->db->select('RJKPRS_KODE AS id');
        $this->db->select('RJKPRS_NAMA AS nama');
        $this->db->where('RJKPRS_ISAKTIF', '1');
        $query = $this->db->get('REF_JENIS_KOMPETENSI_PEG_RS');
        $result = $query->result_array();
        return $result;
    }
    public function m_smf() {
        $this->db->select('MSMF_KODE AS ID');
        $this->db->select('MSMF_NAMA AS NAMA');
        $this->db->where('MSMF_ISAKTIF', '1');
        $query = $this->db->get('MST_SMF');
        $result = $query->result_array();
        return $result;
    }
    public function m_kfk() {
        $this->db->select('MKFK_KODE AS ID');
        $this->db->select('MKFK_NAMA AS NAMA');
        $this->db->where('MKFK_ISAKTIF', '1');
        $query = $this->db->get('MST_KFK');
        $result = $query->result_array();
        return $result;
    }
    public function m_perawat() {
        $this->db->select('RLPKP_KODE AS ID');
        $this->db->select('RLPKP_NAMA AS NAMA');
        $this->db->where('RLPKP_ISAKTIF', '1');
        $query = $this->db->get('REF_LEVEL_PK_PERAWAT');
        $result = $query->result_array();
        return $result;
    }
    public function m_jenjang() {
        $this->db->select('RJJF_KODE AS ID');
        $this->db->select('RJJF_NAMA AS NAMA');
        $this->db->where('RJJF_ISAKTIF', '1');
        $query = $this->db->get('REF_JENJANG_JAB_FUNGSIONAL');
        $result = $query->result_array();
        return $result;
    }

    public function m_tabel_mst_smf($v = array()) {
        $this->db->select('MSMF_NAMA AS NAMA');
        $this->db->where_in('MSMF_KODE', $v);
        $query = $this->db->get('MST_SMF');
        $result = $query->result_array();
        return $result;
    }
    public function m_tabel_mst_kfk($v = array()) {
        $this->db->select('MKFK_NAMA AS NAMA');
        $this->db->where_in('MKFK_KODE', $v);
        $query = $this->db->get('MST_KFK');
        $result = $query->result_array();
        return $result;
    }
    public function m_tabel_ref_level_pk_perawat($v = array()) {
        $this->db->select('RLPKP_NAMA AS NAMA');
        $this->db->where_in('RLPKP_KODE', $v);
        $query = $this->db->get('REF_LEVEL_PK_PERAWAT');
        $result = $query->result_array();
        return $result;
    }

    public function m_filter_jenis($param = array()) {
        $this->db->select('RJKPRS_KODE AS id');
        $this->db->select('RJKPRS_NAMA AS nama');
        $this->db->order_by('RJKPRS_NAMA', 'ASC');
        $this->db->where('RJKPRS_ISAKTIF', '1');
        if(isset($param['type']) && !empty($param['type']) ){
            if($param['type'] != 'A'){
                $this->db->where('RJKPRS_TIPE_PEGAWAI', $param['type']);
            }
        }
        if(isset($param['subtype']) && !empty($param['subtype']) ){
            if($param['subtype'] != 'A'){
                $this->db->where('RJKPRS_SUB_TIPE_PEGAWAI', $param['subtype']);
            }
        }
        if(isset($param['jenis']) && !empty($param['jenis']) ){
            $this->db->where('RJKPRS_JENIS_KETENAGAKERJAAN', $param['jenis']);
        }
        $query = $this->db->get('REF_JENIS_KOMPETENSI_PEG_RS');
        $result = $query->result_array();
        return $result;
    }
    public function m_filter_kewenangan($param = array()) {
        $this->db->select('MKKPRS_KODE AS id');
        $this->db->select('MKKPRS_NAMA_KOMPETENSI AS nama');
        $this->db->order_by('MKKPRS_NAMA_KOMPETENSI', 'ASC');
        $this->db->where('MKKPRS_ISAKTIF', '1');
        if(isset($param['type']) && !empty($param['type']) ){
            if($param['type'] != 'A'){
                $this->db->where('MKKPRS_TIPE_PEGAWAI', $param['type']);
            }
        }
        if(isset($param['subtype']) && !empty($param['subtype']) ){
            if($param['subtype'] != 'A'){
                $this->db->where('MKKPRS_SUB_TIPE_PEGAWAI', $param['subtype']);
            }
        }
        if(isset($param['jenis']) && !empty($param['jenis']) ){
            $this->db->where('MKKPRS_JENIS_KETENAGAKERJAAN', $param['jenis']);
        }
        $query = $this->db->get('MST_KEWENANGAN_KOMPET_PEG_RS');
        $result = $query->result_array();
        return $result;
    }

    public function getJenisKetenagakerjaan($param = array()){        
            $this->db->select("RJKTK_KODE AS KODE", FALSE);
            $this->db->select("RJKTK_NAMA AS NAMA");
            $this->db->from("REF_JENIS_KETENAGAKERJAAN");
            $this->db->where("RJKTK_ISAKTIF", '1');
            if(isset($param['subTipePegawai']) && !empty($param['subTipePegawai'])){
                if($param['subTipePegawai'] == KODE_SUB_TIPE_PEGAWAI_DOKTER) {
                    $this->db->where('RJKTK_TIPE', RJKTK_TIPE_DOKTER);
                } 
                else if($param['subTipePegawai'] == KODE_SUB_TIPE_PEGAWAI_PERAWAT_BIDAN) {
                    $this->db->where('RJKTK_TIPE', RJKTK_TIPE_PERAWAT_BIDAN);
                }
                else if($param['subTipePegawai'] == KODE_SUB_TIPE_PEGAWAI_NAKES_LAIN) {
                    $this->db->where('RJKTK_TIPE', RJKTK_TIPE_NAKES_LAIN);
                }
                else if($param['subTipePegawai'] == KODE_SUB_TIPE_PEGAWAI_NON_MEDIS) {
                    $this->db->where('RJKTK_TIPE', RJKTK_TIPE_NON_MEDIS);
                }
            }

            $qry = $this->db->get();
            return $qry;
    }

    public function dbGetDataJenisKompetensi($params) {
            $this->db->_protect_identifiers = FALSE;
            
            $this->db->select("RJKPR.RJKPRS_KODE AS KODE", FALSE);
            $this->db->select("RJKPR.RJKPRS_NAMA AS NAMA");
            $this->db->select("RJKPR.RJKPRS_TIPE_PEGAWAI AS KODE_TIPE_PEGAWAI");
            $this->db->select("CASE
                                WHEN RJKPR.RJKPRS_TIPE_PEGAWAI = '1' THEN 'Medis/Paramedis'
                                WHEN RJKPR.RJKPRS_TIPE_PEGAWAI = '2' THEN 'Non Medis'
                                WHEN RJKPR.RJKPRS_TIPE_PEGAWAI = 'A' THEN 'All'
                                END AS TIPE_PEGAWAI");
            $this->db->select("RJKPR.RJKPRS_SUB_TIPE_PEGAWAI AS KODE_SUB_TIPE_PEGAWAI");
            $this->db->select("CASE
                                WHEN RJKPR.RJKPRS_SUB_TIPE_PEGAWAI = '1.1' THEN 'Dokter'
                                WHEN RJKPR.RJKPRS_SUB_TIPE_PEGAWAI = '1.2' THEN 'Perawat/Bidan'
                                WHEN RJKPR.RJKPRS_SUB_TIPE_PEGAWAI = '1.3' THEN 'Nakes Lain'
                                WHEN RJKPR.RJKPRS_SUB_TIPE_PEGAWAI = '1.4' THEN 'Penunjang Medis'
                                WHEN RJKPR.RJKPRS_SUB_TIPE_PEGAWAI = '2.1' THEN 'Non Medis'
                                WHEN RJKPR.RJKPRS_SUB_TIPE_PEGAWAI = 'A' THEN 'All'
                                END AS SUB_TIPE_PEGAWAI");
            $this->db->select("RJKPR.RJKPRS_JENIS_KETENAGAKERJAAN AS KODE_JENIS_KETENAGAKERJAAN");
            $this->db->select("RJK.RJKTK_NAMA AS JENIS_KETENAGAKERJAAN");
            $this->db->select("CASE WHEN RJKPR.RJKPRS_ISAKTIF = '1' THEN 'true' ELSE 'false' END AS ISAKTIF");
            $this->db->select("RJKPR.RJKPRS_PARENT AS PARENT_KODE");
            $this->db->select("RJKPR.RJKPRS_JENIS AS JENIS_KODE");
            $this->db->select("CASE 
                                WHEN (
                                        SELECT COUNT(CHILD.RJKPRS_KODE)
                                        FROM REF_JENIS_KOMPETENSI_PEG_RS CHILD
                                        WHERE CHILD.RJKPRS_PARENT = RJKPR.RJKPRS_KODE
                                        ) > 0
                                    THEN '1'
                                ELSE '0'
                                END AS IS_PARENT");
            $this->db->select("CASE 
                                WHEN (
                                        SELECT COUNT(MKKP.MKKP_ID)
                                        FROM MAP_KEWENGN_KOMPETENSI_PEG MKKP
                                        WHERE MKKP.REF_JNS_KOMPT_PEG_RS_RJKPRS_KD = RJKPR.RJKPRS_KODE
                                        ) > 0
                                    THEN '1'
                                ELSE '0'
                                END AS IS_MAPPED");
            //$this->db->select("CASE WHEN COUNT(CHILD.RJKPRS_KODE)>0 THEN '1' ELSE '0' END AS IS_PARENT");
            // $this->db->select("CASE WHEN COUNT(MKKP.MKKP_ID)>0 THEN '1' ELSE '0' END AS IS_MAPPED");
            $this->db->from("REF_JENIS_KOMPETENSI_PEG_RS RJKPR");
            $this->db->join("REF_JENIS_KETENAGAKERJAAN RJK", "RJK.RJKTK_KODE = RJKPR.RJKPRS_JENIS_KETENAGAKERJAAN", "left");
            // $this->db->join("REF_JENIS_KOMPETENSI_PEG_RS CHILD", "CHILD.RJKPRS_PARENT = RJKPR.RJKPRS_KODE", "left");
            // $this->db->join("MAP_KEWENGN_KOMPETENSI_PEG MKKP", "MKKP.REF_JNS_KOMPT_PEG_RS_RJKPRS_KD = RJKPR.RJKPRS_KODE", "left");
            if (!empty($params['kode_jenis_ketenagakerjaan'])) {
                $this->db->where("RJKPR.RJKPRS_ISAKTIF = '1'", null, FALSE);
                $this->db->where("RJKPR.RJKPRS_JENIS_KETENAGAKERJAAN = '" . $params['kode_jenis_ketenagakerjaan'] . "'", null, FALSE);
                //$this->db->where("RJKPR.RJKPRS_PARENT IS NULL", null, FALSE);
            }
            if (!empty($params['tipe_pegawai'])) {
                $this->db->where("RJKPR.RJKPRS_TIPE_PEGAWAI = '" . $params['tipe_pegawai'] . "'", null, FALSE);
            }
            if (!empty($params['sub_tipe_pegawai'])) {
                $this->db->where("RJKPR.RJKPRS_SUB_TIPE_PEGAWAI = '" . $params['sub_tipe_pegawai'] . "'", null, FALSE);
            }
            if (!empty($params['ketenagakerjaan'])) {
                $this->db->where("RJKPR.RJKPRS_JENIS_KETENAGAKERJAAN = '" . $params['ketenagakerjaan'] . "'", null, FALSE);
            }
            if (!empty($params['kode_kfk'])) {
                $this->db->where("MKKP.MST_KFK_MKFK_KODE = '" . $params['kode_kfk'] . "'", null, FALSE);
            }

             if (!empty($params['namaKompetensi'])) {
                $this->db->like("LOWER(RJKPR.RJKPRS_NAMA)",strtolower($params['namaKompetensi']));
            }

            $this->db->where("'1' = '1' 
                            CONNECT BY PRIOR RJKPR.RJKPRS_KODE = RJKPR.RJKPRS_PARENT 
                            START WITH RJKPR.RJKPRS_PARENT IS NULL
                            ORDER SIBLINGS BY TO_NUMBER(RJKPR.RJKPRS_KODE)
                            ", null, FALSE);

            $qry = $this->db->get();
            return $qry;
    }

    public function dbSaveJenisKompetensi($params) {

                $this->db->trans_begin();

                foreach ($params as $row) {

                        if ($row['ISAKTIF'] == 'true') {
                                $isaktif = '1';
                        } else {
                                $isaktif = '0';
                        }

                        $data = array(
                                'RJKPRS_TIPE_PEGAWAI' => $row['KODE_TIPE_PEGAWAI'],
                                'RJKPRS_SUB_TIPE_PEGAWAI' => $row['KODE_SUB_TIPE_PEGAWAI'],
                                'RJKPRS_JENIS_KETENAGAKERJAAN' => $row['KODE_JENIS_KETENAGAKERJAAN'],
                                'RJKPRS_NAMA' => $row['NAMA'],
                                'RJKPRS_ISAKTIF' => $isaktif,
                                'RJKPRS_USERUPDATE' => $this->session->userdata('userid'),
                                'RJKPRS_PARENT' => $row['PARENT_KODE'],
                                'RJKPRS_JENIS' => $row['JENIS_KODE']
                        );

                        if (empty($row['KODE'])) {
                                $idJenisKompetensi = $this->ora_get_sequence('SC_REF_JENIS_KOMPETENSI_PEG');

                                $this->db->set('RJKPRS_KODE', $idJenisKompetensi);
                                $this->db->set('RJKPRS_LASTUPDATE', 'SYSDATE', FALSE);
                                $this->db->insert('REF_JENIS_KOMPETENSI_PEG_RS', $data);
                        } else {
                                if (!empty($row['EDIT'])) {
                                        $this->db->set('RJKPRS_LASTUPDATE', 'SYSDATE', FALSE);

                                        $this->db->where('RJKPRS_KODE', $row['KODE']);
                                        $this->db->update('REF_JENIS_KOMPETENSI_PEG_RS', $data);
                                }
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

    public function deleteJenisKompetensi($kodeKompetensi){
        $this->db->trans_begin();
        $this->db->where("RJKPRS_KODE", $kodeKompetensi);
        $delete = $this->db->delete("REF_JENIS_KOMPETENSI_PEG_RS");

        if($delete && $this->db->trans_status() == TRUE) {
            $this->db->trans_commit();
            $response = array("status" => 1, "message" => "Data berhasil dihapus");
            return $response;
        }else{
            $this->db->trans_rollback();
            $response = array("status" => 0, "message" => "Data gagal dihapus");
            return $response;
        }

    }

    public function dbGetDataMappingKewenangan($param)
    {
        $where = "";
        if( !empty($param['kode_jenis_ketenagakerjaan']) ){
            $clause[]  = "RJKPRS.RJKPRS_JENIS_KETENAGAKERJAAN = '" .$param['kode_jenis_ketenagakerjaan']. "'";
        }
        if( !empty($param['kode_kfk']) ){
             $clause[] = "MAP.MST_KFK_MKFK_KODE||',' LIKE '%" .$param['kode_kfk']. ",%'";
        }
        if( !empty($param['input_level_perawat']) ){
             $clause[] = "MAP.REF_LEVEL_PK_PERAWAT_RLPKP_KD||',' LIKE '%" .$param['input_level_perawat']. ",%'";
        }
        if( !empty($param['kode_jabfung']) ){
             $clause[] = "MAP.REF_JENJANG_JAB_FUNG_RJJF_KODE||',' LIKE '%" .$param['kode_jabfung']. ",%'";
        }

        //AND MAP.REF_LEVEL_PK_PERAWAT_RLPKP_KD||',' LIKE '%1,%'

        if( isset($clause) ){
            $where = "WHERE " . implode(" AND ", $clause);
        }

        $query = $this->db->query("SELECT DISTINCT
            RJKPRS.RJKPRS_KODE AS KODE,
            RJKPRS.RJKPRS_NAMA AS NAMA,
            RJK.RJKTK_NAMA AS JENIS_KETENAGAKERJAAN,
            RJKPRS.RJKPRS_SUB_TIPE_PEGAWAI AS KODE_SUB_TIPE_PEGAWAI
        FROM REF_JENIS_KOMPETENSI_PEG_RS RJKPRS
        INNER JOIN REF_JENIS_KETENAGAKERJAAN RJK ON RJK.RJKTK_KODE = RJKPRS.RJKPRS_JENIS_KETENAGAKERJAAN
        LEFT JOIN MAP_KEWENGN_KOMPETENSI_PEG MAP ON MAP.REF_JNS_KOMPT_PEG_RS_RJKPRS_KD = RJKPRS.RJKPRS_KODE
        {$where}
        ORDER BY RJKPRS.RJKPRS_NAMA ASC");

        return $query;
    }

    public function dbGetDetailMappingKewenangan( $params )
    {

        $where = "";
        if( !empty($params['kode_jenis_kompetensi']) ){
             $clause[] = "MAP.REF_JNS_KOMPT_PEG_RS_RJKPRS_KD = '" .$params['kode_jenis_kompetensi']. "'";
        }

        if( !empty($params['kode_kfk']) ){
             //$clause[] = "',' || MAP.MST_KFK_MKFK_KODE LIKE '%," .$params['kode_kfk']. "'";
             $clause[] = "','||MAP.MST_KFK_MKFK_KODE||',' LIKE '%," .$params['kode_kfk']. ",%'";
        }

        if( !empty($params['nama_kewenangan']) ){
            $clause[] = "LOWER(MKKPRS.MKKPRS_NAMA_KOMPETENSI) LIKE '%" .strtolower($params['nama_kewenangan']). "%'";
        }

        if( !empty($params['id_mapping_kewenangan']) ){
            $clause[] ="MAP.MKKP_ID = '" .$params['id_mapping_kewenangan']. "'";
        }

        if( !empty($params['kode_jenis_ketenagakerjaan']) ){
            $clause[] = "RJKPRS.RJKPRS_JENIS_KETENAGAKERJAAN = '" .$params['kode_jenis_ketenagakerjaan']. "'";
        }

        if( !empty($params['level_perawat']) ){
            $clause[] = "MAP.REF_LEVEL_PK_PERAWAT_RLPKP_KD||',' LIKE '%" .$params['level_perawat']. ",%'";
        }

        if( !empty($params['kode_jabfung']) ){
             $clause[] = "',' || MAP.REF_JENJANG_JAB_FUNG_RJJF_KODE LIKE '%," .$params['kode_jabfung']. "'";
        }

        if( isset($clause) ){
            $where = "WHERE " . implode(" AND ", $clause);
        }

        $query = $this->db->query("SELECT 
            MAP.MKKP_ID AS ID,
            MAP.REF_JNS_KOMPT_PEG_RS_RJKPRS_KD AS KODE_KOMPETENSI,
            RJKPRS.RJKPRS_NAMA AS NAMA_KOMPETENSI,
            MAP.MST_KEW_KOMPT_PEG_RS_MKKPRS_KD AS KODE_KEWENANGAN,
            MKKPRS.MKKPRS_NAMA_KOMPETENSI NAMA_KEWENANGAN,
            MKKPRS.MKKPRS_KET_KOMPETENSI KET_KEWENANGAN,
            TO_CHAR(MAP.MKKP_TGL_AWAL,'DD-MM-YYYY') AS TGL_AWAL,
            TO_CHAR(MAP.MKKP_TGL_AKHIR,'DD-MM-YYYY') AS TGL_AKHIR,
            RJK.RJKTK_KODE AS JENIS_TK_RJ,
            MKKPRS.MKKPRS_JENIS_KETENAGAKERJAAN AS JENIS_TK_MKK,
            MKKPRS.MKKPRS_JENIS_KETENAGAKERJAAN AS KODE_JENIS_KETENAGAKERJAAN,
            RJKPRS.RJKPRS_JENIS AS KODE_JENIS,
            RJKPRS.RJKPRS_SUB_TIPE_PEGAWAI AS KODE_SUB_TIPE_PEGAWAI,
            (SELECT LISTAGG (MAKND_NAMA, ', ') WITHIN GROUP (ORDER BY MAKND_NAMA) FROM MST_AREA_KLINIS_NON_DOKTER WHERE ','||MAP.MST_AREA_KLI_NON_DOK_MAKND_KD||',' LIKE '%,'||MAKND_KODE||',%') AS NAMA_AREA_KLINIS,
            (SELECT LISTAGG (MAKND_KODE, ',') WITHIN GROUP (ORDER BY MAKND_NAMA) FROM MST_AREA_KLINIS_NON_DOKTER WHERE ','||MAP.MST_AREA_KLI_NON_DOK_MAKND_KD||',' LIKE '%,'||MAKND_KODE||',%') AS KODE_AREA_KLINIS,
            
            (SELECT LISTAGG (MKFK_NAMA, ', ') WITHIN GROUP (ORDER BY MKFK_NAMA) FROM MST_KFK WHERE ','||MAP.MST_KFK_MKFK_KODE||',' LIKE '%,'||MKFK_KODE||',%') AS NAMA_KFK,
            (SELECT LISTAGG (MKFK_KODE, ',') WITHIN GROUP (ORDER BY MKFK_NAMA) FROM MST_KFK WHERE ','||MAP.MST_KFK_MKFK_KODE||',' LIKE '%,'||MKFK_KODE||',%') AS KODE_KFK,
             
            (SELECT LISTAGG (MSMF_NAMA, ', ') WITHIN GROUP (ORDER BY MSMF_NAMA) FROM MST_SMF WHERE ','||MAP.MST_SMF_MSMF_KODE||',' LIKE '%,'||MSMF_KODE||',%') AS NAMA_SMF,
            (SELECT LISTAGG (MSMF_KODE, ',') WITHIN GROUP (ORDER BY MSMF_NAMA) FROM MST_SMF WHERE ','||MAP.MST_SMF_MSMF_KODE||',' LIKE '%,'||MSMF_KODE||',%') AS KODE_SMF,
            
            (SELECT LISTAGG (RLPKP_NAMA, ', ') WITHIN GROUP (ORDER BY RLPKP_NAMA) FROM REF_LEVEL_PK_PERAWAT WHERE ','||MAP.REF_LEVEL_PK_PERAWAT_RLPKP_KD||',' LIKE '%,'||RLPKP_KODE||',%') AS NAMA_LEVEL_PK_PERAWAT,
            (SELECT LISTAGG (RLPKP_KODE, ',') WITHIN GROUP (ORDER BY RLPKP_NAMA) FROM REF_LEVEL_PK_PERAWAT WHERE ','||MAP.REF_LEVEL_PK_PERAWAT_RLPKP_KD||',' LIKE '%,'||RLPKP_KODE||',%') AS KODE_LEVEL_PK_PERAWAT,
            
            (SELECT LISTAGG (RJJF_NAMA, ', ') WITHIN GROUP (ORDER BY RJJF_NAMA) FROM REF_JENJANG_JAB_FUNGSIONAL WHERE ','||MAP.REF_JENJANG_JAB_FUNG_RJJF_KODE||',' LIKE '%,'||RJJF_KODE||',%') AS NAMA_JENJANG,
            (SELECT LISTAGG (RJJF_KODE, ',') WITHIN GROUP (ORDER BY RJJF_NAMA) FROM REF_JENJANG_JAB_FUNGSIONAL WHERE ','||MAP.REF_JENJANG_JAB_FUNG_RJJF_KODE||',' LIKE '%,'||RJJF_KODE||',%') AS KODE_JENJANG
        FROM REF_JENIS_KOMPETENSI_PEG_RS RJKPRS
        INNER JOIN MAP_KEWENGN_KOMPETENSI_PEG MAP ON MAP.REF_JNS_KOMPT_PEG_RS_RJKPRS_KD = RJKPRS.RJKPRS_KODE
        INNER JOIN REF_JENIS_KETENAGAKERJAAN RJK ON RJK.RJKTK_KODE = RJKPRS.RJKPRS_JENIS_KETENAGAKERJAAN
        INNER JOIN MST_KEWENANGAN_KOMPET_PEG_RS MKKPRS ON MKKPRS.MKKPRS_KODE = MAP.MST_KEW_KOMPT_PEG_RS_MKKPRS_KD
        {$where}
        ORDER BY RJKPRS.RJKPRS_NAMA ASC ");

        return $query;
    }

    public function dbGetDataKewenanganKompetensi($params) {
            $this->db->_protect_identifiers = FALSE;
            
            $this->db->select("MKKPR.MKKPRS_KODE AS KODE", FALSE);
            $this->db->select("MKKPR.MKKPRS_NAMA_KOMPETENSI AS NAMA");
            $this->db->select("MKKPR.MKKPRS_KET_KOMPETENSI AS KETERANGAN");
            $this->db->select("MKKPR.MKKPRS_TIPE_PEGAWAI AS KODE_TIPE_PEGAWAI");
            $this->db->select("CASE
                                WHEN MKKPR.MKKPRS_TIPE_PEGAWAI = '1' THEN 'Medis/Paramedis'
                                WHEN MKKPR.MKKPRS_TIPE_PEGAWAI = '2' THEN 'Non Medis'
                                WHEN MKKPR.MKKPRS_TIPE_PEGAWAI = 'A' THEN 'All'
                                END AS TIPE_PEGAWAI");
            $this->db->select("MKKPR.MKKPRS_SUB_TIPE_PEGAWAI AS KODE_SUB_TIPE_PEGAWAI");
            $this->db->select("CASE
                                WHEN MKKPR.MKKPRS_SUB_TIPE_PEGAWAI = '1.1' THEN 'Dokter'
                                WHEN MKKPR.MKKPRS_SUB_TIPE_PEGAWAI = '1.2' THEN 'Perawat/Bidan'
                                WHEN MKKPR.MKKPRS_SUB_TIPE_PEGAWAI = '1.3' THEN 'Nakes Lain'
                                WHEN MKKPR.MKKPRS_SUB_TIPE_PEGAWAI = '1.4' THEN 'Penunjang Medis'
                                WHEN MKKPR.MKKPRS_SUB_TIPE_PEGAWAI = '2.1' THEN 'Non Medis'
                                WHEN MKKPR.MKKPRS_SUB_TIPE_PEGAWAI = 'A' THEN 'All'
                                END AS SUB_TIPE_PEGAWAI");
            $this->db->select("MKKPR.MKKPRS_JENIS_KETENAGAKERJAAN AS KODE_JENIS_KETENAGAKERJAAN");
            $this->db->select("RJK.RJKTK_NAMA AS JENIS_KETENAGAKERJAAN");
            $this->db->select("CASE WHEN MKKPR.MKKPRS_ISAKTIF = '1' THEN 'true' ELSE 'false' END AS ISAKTIF");
            $this->db->from("MST_KEWENANGAN_KOMPET_PEG_RS MKKPR
                            LEFT JOIN REF_JENIS_KETENAGAKERJAAN RJK ON RJK.RJKTK_KODE = MKKPR.MKKPRS_JENIS_KETENAGAKERJAAN
                            ");
            $this->db->select("CASE 
                                WHEN (
                                        SELECT COUNT(MKKP.MKKP_ID)
                                        FROM MAP_KEWENGN_KOMPETENSI_PEG MKKP
                                        WHERE MKKP.MST_KEW_KOMPT_PEG_RS_MKKPRS_KD = MKKPR.MKKPRS_KODE
                                        ) > 0
                                    THEN '1'
                                ELSE '0'
                                END AS IS_MAPPED");
            if (!empty($params['tipe_pegawai'])) {
                $this->db->where("MKKPR.MKKPRS_TIPE_PEGAWAI = '" . $params['tipe_pegawai'] . "'", null, FALSE);
            }
            if (!empty($params['sub_tipe_pegawai'])) {
                $this->db->where("MKKPR.MKKPRS_SUB_TIPE_PEGAWAI = '" . $params['sub_tipe_pegawai'] . "'", null, FALSE);
            }
            if(!empty($params['nama_kewenangan'])) {
                $this->db->where("LOWER(MKKPR.MKKPRS_NAMA_KOMPETENSI) LIKE '%" . strtolower($params['nama_kewenangan']) . "%'");
            }
            if(!empty($params['ketenagakerjaan'])) {
                $this->db->where("MKKPR.MKKPRS_JENIS_KETENAGAKERJAAN", $params['ketenagakerjaan']);
            }

            $qry = $this->db->get();
            return $qry;
    }

    public function dbSaveKewenangan($params) {

                $this->db->trans_begin();

                foreach ($params as $row) {

                        if ($row['ISAKTIF'] == 'true') {
                                $isaktif = '1';
                        } else {
                                $isaktif = '0';
                        }

                        $data = array(
                                'MKKPRS_TIPE_PEGAWAI' => $row['KODE_TIPE_PEGAWAI'],
                                'MKKPRS_SUB_TIPE_PEGAWAI' => $row['KODE_SUB_TIPE_PEGAWAI'],
                                'MKKPRS_JENIS_KETENAGAKERJAAN' => $row['KODE_JENIS_KETENAGAKERJAAN'],
                                'MKKPRS_NAMA_KOMPETENSI' => $row['NAMA'],
                                'MKKPRS_KET_KOMPETENSI' => $row['KETERANGAN'],
                                'MKKPRS_ISAKTIF' => $isaktif,
                                'MKKPRS_USERUPDATE' => $this->session->userdata('userid')
                        );

                        if (empty($row['KODE'])) {
                                $idJenisKompetensi = $this->ora_get_sequence('SC_MST_KEWENANGAN_KOMPET_PEG');

                                $this->db->set('MKKPRS_KODE', $idJenisKompetensi);
                                $this->db->set('MKKPRS_USERINSERT', $this->session->userdata('userid'));
                                $this->db->set('MKKPRS_INSERTDATE', 'SYSDATE', FALSE);
                                $this->db->set('MKKPRS_LASTUPDATE', 'SYSDATE', FALSE);
                                $this->db->insert('MST_KEWENANGAN_KOMPET_PEG_RS', $data);
                        } else {
                                if (!empty($row['EDIT'])) {
                                        $this->db->set('MKKPRS_LASTUPDATE', 'SYSDATE', FALSE);

                                        $this->db->where('MKKPRS_KODE', $row['KODE']);
                                        $this->db->update('MST_KEWENANGAN_KOMPET_PEG_RS', $data);
                                }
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

    public function deleteKewenangan($kodeKewenangan){
        $this->db->trans_begin();
        $this->db->where("MKKPRS_KODE", $kodeKewenangan);
        $delete = $this->db->delete("MST_KEWENANGAN_KOMPET_PEG_RS");

        if($delete && $this->db->trans_status() == TRUE) {
            $this->db->trans_commit();
            $response = array("status" => 1, "message" => "Data berhasil dihapus");
            return $response;
        }else{
            $this->db->trans_rollback();
            $response = array("status" => 0, "message" => "Data gagal dihapus");
            return $response;
        }

    }

    public function dbGetDataMappingKewenangan_old($param) {
            $this->db->select('MKKP.MKKP_ID AS ID');
            $this->db->select('MKKP.MKKP_TGL_AWAL');
            $this->db->select('MKKP.MKKP_TGL_AKHIR');
            $this->db->select('MKKP.REF_JNS_KOMPT_PEG_RS_RJKPRS_KD AS KODE_KOMPETENSI');
            $this->db->select('RJ.RJKPRS_NAMA AS NAMA_KOMPETENSI');
            $this->db->select('MKKP.MST_KEW_KOMPT_PEG_RS_MKKPRS_KD AS KODE_KEWENANGAN');
            $this->db->select('MKK.MKKPRS_NAMA_KOMPETENSI NAMA_KEWENANGAN');
            $this->db->select('MKK.MKKPRS_KET_KOMPETENSI KET_KEWENANGAN');

            $this->db->select('MKKP.MST_SMF_MSMF_KODE AS KODE_SMF');
            $this->db->select('MF.MSMF_NAMA AS NAMA_SMF');
            $this->db->select('MKKP.MST_KFK_MKFK_KODE AS KODE_KFK');
            $this->db->select('MK.MKFK_NAMA AS NAMA_KFK');
            $this->db->select('MKKP.REF_LEVEL_PK_PERAWAT_RLPKP_KD AS KODE_LEVEL_PK_PERAWAT');
            $this->db->select('RLPP.RLPKP_NAMA AS NAMA_LEVEL_PK_PERAWAT');
            $this->db->select("TO_CHAR(TO_DATE(MKKP.MKKP_TGL_AWAL),'DD-MM-YYYY') AS TGL_AWAL");
            $this->db->select("TO_CHAR(TO_DATE(MKKP.MKKP_TGL_AKHIR),'DD-MM-YYYY') AS TGL_AKHIR");
            $this->db->select("RJ.RJKPRS_JENIS_KETENAGAKERJAAN AS JENIS_TK_RJ");
            $this->db->select("MKK.MKKPRS_JENIS_KETENAGAKERJAAN AS JENIS_TK_MKK");
            $this->db->select("MKKP.REF_JENJANG_JAB_FUNG_RJJF_KODE AS KODE_JENJANG");
            $this->db->select("TBL.JENJANG AS NAMA_JENJANG");
            $this->db->select("MAKND.MAKND_NAMA AS NAMA_AREA_KLINIS");
            $this->db->select("MAKND.MAKND_KODE AS KODE_AREA_KLINIS");
            $this->db->from('MAP_KEWENGN_KOMPETENSI_PEG MKKP');
            $this->db->join('REF_JENIS_KOMPETENSI_PEG_RS RJ', 'RJ.RJKPRS_KODE = MKKP.REF_JNS_KOMPT_PEG_RS_RJKPRS_KD');
            $this->db->join('MST_KEWENANGAN_KOMPET_PEG_RS MKK', 'MKK.MKKPRS_KODE = MKKP.MST_KEW_KOMPT_PEG_RS_MKKPRS_KD');
            $this->db->join('MST_SMF MF', 'MF.MSMF_KODE = MKKP.MST_SMF_MSMF_KODE', 'LEFT');
            $this->db->join('MST_KFK MK', 'MK.MKFK_KODE = MKKP.MST_KFK_MKFK_KODE', 'LEFT');
            $this->db->join('REF_LEVEL_PK_PERAWAT RLPP', 'RLPP.RLPKP_KODE = MKKP.REF_LEVEL_PK_PERAWAT_RLPKP_KD', 'LEFT');
            $this->db->join('REF_JENJANG_JAB_FUNGSIONAL RJJF', 'RJJF.RJJF_KODE = MKKP.REF_JENJANG_JAB_FUNG_RJJF_KODE', 'LEFT');
            $this->db->join('MST_AREA_KLINIS_NON_DOKTER MAKND', 'MAKND.MAKND_KODE = MKKP.MST_AREA_KLI_NON_DOK_MAKND_KD','LEFT');
            $this->db->join("(
                                SELECT
                                    TBL_JENJANG.MKKP_ID AS ID
                                    , LISTAGG (RJJF.RJJF_NAMA, ', ') WITHIN GROUP (ORDER BY TBL_JENJANG.KODE_JENJANG) AS JENJANG
                                FROM
                                    (
                                        SELECT 
                                            TRIM(regexp_substr(MAP.REF_JENJANG_JAB_FUNG_RJJF_KODE, '[^,]+', 1, JENJANG.COLUMN_VALUE)) AS KODE_JENJANG
                                            , MAP.MKKP_ID
                                        FROM MAP_KEWENGN_KOMPETENSI_PEG MAP
                                            ,TABLE (CAST(MULTISET(SELECT LEVEL FROM DUAL CONNECT BY INSTR(MAP.REF_JENJANG_JAB_FUNG_RJJF_KODE, ',', 1, LEVEL - 1) > 0) AS sys.odciNumberList)) JENJANG
                                        ORDER BY MAP.MKKP_ID
                                            ,JENJANG.COLUMN_VALUE
                                    ) TBL_JENJANG
                                JOIN REF_JENJANG_JAB_FUNGSIONAL RJJF ON RJJF.RJJF_KODE = TBL_JENJANG.KODE_JENJANG
                                GROUP BY TBL_JENJANG.MKKP_ID
                            )TBL", "TBL.ID = MKKP.MKKP_ID", "LEFT");
            if(isset($param['type']) && !empty($param['type']) ){
                if($param['type'] != 'A'){
                    $where = "( RJ.RJKPRS_TIPE_PEGAWAI = '".$param['type']."' OR MKK.MKKPRS_TIPE_PEGAWAI = '".$param['type']."' )";
                    $this->db->where($where);
                }
            }
            if(isset($param['subtype']) && !empty($param['subtype']) ){
                if($param['type'] != 'A'){
                    $where = "( RJ.RJKPRS_SUB_TIPE_PEGAWAI = '".$param['subtype']."' OR MKK.MKKPRS_SUB_TIPE_PEGAWAI = '".$param['subtype']."' )";
                    $this->db->where($where);
                }
            }
            if(isset($param['ketenagakerjaan']) && !empty($param['ketenagakerjaan']) ){
                $where = "( RJ.RJKPRS_JENIS_KETENAGAKERJAAN = '".$param['ketenagakerjaan']."' OR MKK.MKKPRS_JENIS_KETENAGAKERJAAN = '".$param['ketenagakerjaan']."' )";
                $this->db->where($where);
            }
            if(isset($param['jenis']) && !empty($param['jenis']) ){
                $this->db->where('MKKP.REF_JNS_KOMPT_PEG_RS_RJKPRS_KD', $param['jenis']);
            }
            if(isset($param['kewenangan']) && !empty($param['kewenangan']) ){
                $this->db->where('MKKP.MST_KEW_KOMPT_PEG_RS_MKKPRS_KD', $param['kewenangan']);
            }
            if(isset($param['smf']) && !empty($param['smf']) ){
                $this->db->where('MKKP.MST_SMF_MSMF_KODE', $param['smf']);
            }
            if(isset($param['kfk']) && !empty($param['kfk']) ){
                $this->db->where('MKKP.MST_KFK_MKFK_KODE', $param['kfk']);
            }
            if(isset($param['perawat']) && !empty($param['perawat']) ){
                $this->db->where('MKKP.REF_LEVEL_PK_PERAWAT_RLPKP_KD', $param['perawat']);
            }
            if(!empty($param['kode_jenis_kompetensi'])) {
                $this->db->where('REF_JNS_KOMPT_PEG_RS_RJKPRS_KD', $param['kode_jenis_kompetensi']);
            }

            $qry = $this->db->get();
            return $qry;
    }

    public function dbSaveMappingKewenanganKompetensi($data) {
        $mapping = $data['params'];
        $userId = $this->session->userdata('userid');
        $smf = '';
        $kfk = '';
        $perawat = '';
        $jenjang = '';

        if (!empty($mapping['inputSMF'])) {
            $smf = implode(",", $mapping['inputSMF']);
        }
        if (!empty($mapping['inputDataKFK'])) {
            $kfk = implode(",", $mapping['inputDataKFK']);
        }
        if (!empty($mapping['inputPerawat'])) {
            $perawat = implode(",", $mapping['inputPerawat']);
        }
        if (!empty($mapping['inputJenjang'])) {
            $jenjang = implode(",", $mapping['inputJenjang']);
        }

         if (!empty($mapping['inputAreaKlinis'])) {
            $areaKlinis = implode(",", $mapping['inputAreaKlinis']);
        }

        $this->db->trans_begin();

        $this->db->set('MKKP_TGL_AWAL', "TO_DATE('" .  $mapping['inputTanggalAwal'] . "', 'DD-MM-YYYY')", FALSE);
        $this->db->set('MKKP_TGL_AKHIR', "TO_DATE('" .  $mapping['inputTanggalAkhir'] . "', 'DD-MM-YYYY')", FALSE);
        $this->db->set('REF_JNS_KOMPT_PEG_RS_RJKPRS_KD', $mapping['inputKompetensi']);
        $this->db->set('MST_KEW_KOMPT_PEG_RS_MKKPRS_KD', $mapping['inputKewenangan']);
        $this->db->set('MST_SMF_MSMF_KODE', $smf);
        $this->db->set('MST_KFK_MKFK_KODE', $kfk);
        $this->db->set('REF_LEVEL_PK_PERAWAT_RLPKP_KD', $perawat);
        $this->db->set('REF_JENJANG_JAB_FUNG_RJJF_KODE', $jenjang);
        $this->db->set('MKKP_LASTUPDATE', 'SYSDATE', FALSE);
        $this->db->set('MKKP_USERUPDATE', $userId);  
        $this->db->set('MST_AREA_KLI_NON_DOK_MAKND_KD', $areaKlinis);      

        if (empty($mapping['inputKodeMapping'])) {
                $idMapping = $this->ora_get_sequence('SC_MAP_KEWENGN_KOMPETENSI_PEG');

                $this->db->set('MKKP_ID', $idMapping);
                $this->db->set('MKKP_INSERTDATE', 'SYSDATE', FALSE);
                $this->db->set('MKKP_USERINSERT', $userId);
                $this->db->insert('MAP_KEWENGN_KOMPETENSI_PEG');
        } else {
                $this->db->where('MKKP_ID', $mapping['inputKodeMapping']);
                $this->db->update('MAP_KEWENGN_KOMPETENSI_PEG');
        }

        if ($this->db->trans_status() === TRUE) {
            $this->db->trans_commit();
            return TRUE;
        } else {
            $this->db->trans_rollback();
            return FALSE;
        }
    }

    public function getMstRs($param = array()) {
        $where = "";
        if (defined('MRS_ID')) {
            $where .= " AND MRS_ID = ". MRS_ID;
        } else {
            $where .= " AND MRS_ID = 1";
        }

        $query = $this->db->query("
            SELECT MR.MRS_KODE AS KODE_RS
                ,MR.MRS_NAMA AS NAMA_RS
                ,MR.MRS_ALAMAT AS ALAMAT_RS
                ,MR.REF_KELURAHAN_RKL_KODE AS KODE_KELURAHAN_RS
                ,RK.RKL_NAMA AS NAMA_KELURAHAN_RS
                ,MR.MRS_TELP1 AS NO_TELP_1_RS
                ,MR.MRS_TELP2 AS MO_TELP_2_RS
                ,MR.MRS_FAX1 AS NO_FAX_1_RS
                ,MR.MRS_FAX2 AS NO_FAX_2_RS
                ,MR.MRS_EMAIL AS EMAIL_RS
                ,MR.MRS_WEBSITE AS WEBSITE_RS
                ,MR.REF_JENIS_RS_RJRS_KODE AS KODE_JENIS_RS
                ,RJS.RJRS_NAMA AS NAMA_JENIS_RS
                ,MR.REF_KELAS_RS_RKRS_KODE AS KODE_KELAS_RS
                ,MR.MRS_KOTA AS NAMA_KOTA
                ,MR.MRS_FILE_LOGO AS LOGO_RS
                ,MR.MRS_KODE_UNIT_ORG AS KODE_UNIT_ORG
                ,MR.MRS_NAMA_UNIT_ORG AS NAMA_UNIT_ORG
                ,MR.MRS_KODE_INSTITUSI AS KODE_INSTITUSI
                ,MR.MRS_NAMA_INSTITUSI AS NAMA_INSTITUSI
                ,MP.MPPKRS_KODE AS KODE_PPKRS
                ,MP.MPPKRS_NAMA AS NAMA_PPKRS
            FROM MST_RS MR
            LEFT JOIN REF_KELURAHAN RK ON RK.RKL_KODE = MR.REF_KELURAHAN_RKL_KODE
            LEFT JOIN REF_JENIS_RS RJS ON RJS.RJRS_KODE = MR.REF_JENIS_RS_RJRS_KODE
            LEFT JOIN MST_PPKRS MP ON MP.MPPKRS_KODE = MR.MRS_KODE
            WHERE NVL(MR.MRS_ISAKTIF, 0) = 1 
                $where
        ");

        if ($query->num_rows() > 0) {
            return $query;
        } else {
            return FALSE;
        }
    }

    public function getDateServer(){
        $query = $this->db->query("
            SELECT TRIM(TO_CHAR(SYSDATE, 'Month', 'nls_date_language = INDONESIAN')) || '/ ' || TRIM(TO_CHAR(SYSDATE, 'Month', 'nls_date_language = ENGLISH')) || ' ' || TO_CHAR(SYSDATE, 'DD YYYY') AS TGL
            FROM DUAL
        ");

        if ($query->num_rows() > 0) {
            return $query;
        } else {
            return FALSE;
        }
    }

    // public function dbGetDataMappingPDF($params) {
    //         $this->db->_protect_identifiers = FALSE;

    //         $this->db->select("RJKPR.RJKPRS_KODE AS KODE_KOMPETENSI", FALSE);
    //         $this->db->select("RJKPR.RJKPRS_NAMA AS NAMA_KOMPETENSI");
    //         $this->db->select("MKKPR.MKKPRS_KODE AS KODE_KEWENANGAN", FALSE);
    //         $this->db->select("MKKPR.MKKPRS_NAMA_KOMPETENSI AS NAMA_KEWENANGAN");
    //         $this->db->select("MKKPR.MKKPRS_KET_KOMPETENSI AS KETERANGAN");
    //         $this->db->select("RJKPR.RJKPRS_JENIS_KETENAGAKERJAAN AS KODE_JENIS_KETENAGAKERJAAN");
    //         $this->db->select("RJK.RJKTK_NAMA AS JENIS_KETENAGAKERJAAN");
    //         $this->db->select("RJKPR.RJKPRS_JENIS AS KODE_JENIS");

    //         $this->db->from("REF_JENIS_KOMPETENSI_PEG_RS RJKPR
    //                             LEFT JOIN REF_JENIS_KETENAGAKERJAAN RJK ON RJK.RJKTK_KODE = RJKPR.RJKPRS_JENIS_KETENAGAKERJAAN
    //                             LEFT JOIN MAP_KEWENGN_KOMPETENSI_PEG MKKP ON MKKP.REF_JNS_KOMPT_PEG_RS_RJKPRS_KD = RJKPR.RJKPRS_KODE
    //                             LEFT JOIN MST_KEWENANGAN_KOMPET_PEG_RS MKKPR ON MKKPR.MKKPRS_KODE = MKKP.MST_KEW_KOMPT_PEG_RS_MKKPRS_KD
    //                         ");

    //         if(!empty($params['kode_jenis_ketenagakerjaan'])) {
    //             $this->db->where("RJKPR.RJKPRS_JENIS_KETENAGAKERJAAN", $params['kode_jenis_ketenagakerjaan']);
    //         }

    //         if(!empty($params['kode_kfk'])) {
    //             $this->db->where("','||MKKP.MST_KFK_MKFK_KODE LIKE '%," .$params['kode_kfk']. "%'");
    //         }

    //         if( !empty($params['level_perawat']) ){
    //             $this->db->where("MKKP.REF_LEVEL_PK_PERAWAT_RLPKP_KD||',' LIKE '%" .$params['level_perawat']. ",%'");
    //         }

    //         $this->db->where("'1' = '1' CONNECT BY PRIOR RJKPR.RJKPRS_KODE = RJKPR.RJKPRS_PARENT 
    //                         START WITH RJKPR.RJKPRS_PARENT IS NULL
    //                         ORDER SIBLINGS BY TO_NUMBER(RJKPR.RJKPRS_KODE), TO_NUMBER(MKKPR.MKKPRS_KODE)
    //                         ", null, FALSE);

    //         $qry = $this->db->get();
    //         return $qry;
    // }

    public function dbGetDataMappingPDF($params) {
            $where = "";
            $where2 = "";
        // if( !empty($params['kode_jenis_kompetensi']) ){
        //      $where .= "AND MAP.REF_JNS_KOMPT_PEG_RS_RJKPRS_KD = '" .$params['kode_jenis_kompetensi']. "'";
        // }

        if( !empty($params['kode_kfk']) ){
             $clause[] = "',' || MKKP.MST_KFK_MKFK_KODE LIKE '%," .$params['kode_kfk']. "%'";
             $clause2[] = "',' || CHILD_MAP.MST_KFK_MKFK_KODE LIKE '%," .$params['kode_kfk']. "%'";
        }

        // if( !empty($params['nama_kewenangan']) ){
        //     $where .= "AND LOWER(MKKPRS.MKKPRS_NAMA_KOMPETENSI) LIKE '%" .strtolower($params['nama_kewenangan']). "%'";
        // }

        // if( !empty($params['id_mapping_kewenangan']) ){
        //     $where .="AND MAP.MKKP_ID = '" .$params['id_mapping_kewenangan']. "'";
        // }

        if( !empty($params['kode_jenis_ketenagakerjaan']) ){
            $whereKodeTK .= "AND TBL_KOMPETENSI.KODE_JENIS_KETENAGAKERJAAN = '" .$params['kode_jenis_ketenagakerjaan']. "'";
        }

        if( !empty($params['level_perawat']) ){
            $clause[] = "MKKP.REF_LEVEL_PK_PERAWAT_RLPKP_KD||',' LIKE '%" .$params['level_perawat']. ",%'";
            $clause2[] = "CHILD_MAP.REF_LEVEL_PK_PERAWAT_RLPKP_KD||',' LIKE '%" .$params['level_perawat']. ",%'";
        }

        if( !empty($params['kode_jabfung']) ){
             $clause[] = "',' || MKKP.REF_JENJANG_JAB_FUNG_RJJF_KODE LIKE '%," .$params['kode_jabfung']. "%'";
             $clause2[] = "',' || CHILD_MAP.REF_JENJANG_JAB_FUNG_RJJF_KODE LIKE '%," .$params['kode_jabfung']. "%'";
        }

        if( isset($clause) ){
            $where = 'AND (' . implode(" AND ", $clause) . ')';
        }
        if( isset($clause2) ){
            $where2 = 'AND (' . implode(" AND ", $clause2) . ')';
        }

        $query = $this->db->query("SELECT
                                        TBL_KOMPETENSI.*
                                        ,MKKP.MKKP_ID
                                        ,MKKPR.MKKPRS_KODE AS KODE_KEWENANGAN
                                        ,MKKPR.MKKPRS_NAMA_KOMPETENSI AS NAMA_KEWENANGAN
                                        ,CASE 
                                            WHEN MKKPR.MKKPRS_KODE IS NOT NULL
                                                THEN '1'
                                            ELSE '0'
                                            END AS IS_KEW
                                        ,CASE 
                                            WHEN (
                                                    SELECT COUNT(CHILD_MAP.MKKP_ID)
                                                    FROM REF_JENIS_KOMPETENSI_PEG_RS CHILD
                                                    JOIN MAP_KEWENGN_KOMPETENSI_PEG CHILD_MAP ON CHILD_MAP.REF_JNS_KOMPT_PEG_RS_RJKPRS_KD = CHILD.RJKPRS_KODE
                                                        " . $where2 . "
                                                    WHERE CHILD.RJKPRS_PARENT = TBL_KOMPETENSI.KODE_KOMPETENSI
                                                    ) > 0
                                                THEN '1'
                                            ELSE '0'
                                            END AS IS_KEW_CHILD
                                    FROM
                                        (
                                            SELECT
                                                ROWNUM AS URUT      
                                                ,RJKPR.RJKPRS_JENIS_KETENAGAKERJAAN AS KODE_JENIS_KETENAGAKERJAAN
                                                ,RJK.RJKTK_NAMA AS JENIS_KETENAGAKERJAAN
                                                ,RJKPR.RJKPRS_KODE AS KODE_KOMPETENSI
                                                ,RJKPR.RJKPRS_NAMA AS NAMA_KOMPETENSI
                                                ,RJKPR.RJKPRS_JENIS AS KODE_JENIS
                                                ,RJKPR.RJKPRS_PARENT
                                            FROM REF_JENIS_KOMPETENSI_PEG_RS RJKPR
                                            LEFT JOIN REF_JENIS_KETENAGAKERJAAN RJK ON RJK.RJKTK_KODE = RJKPR.RJKPRS_JENIS_KETENAGAKERJAAN
                                            WHERE '1' = '1'
                                            CONNECT BY PRIOR RJKPR.RJKPRS_KODE = RJKPR.RJKPRS_PARENT START
                                            WITH RJKPR.RJKPRS_PARENT IS NULL
                                            ORDER SIBLINGS BY TO_NUMBER(RJKPR.RJKPRS_KODE)
                                        ) TBL_KOMPETENSI
                                    LEFT JOIN MAP_KEWENGN_KOMPETENSI_PEG MKKP ON MKKP.REF_JNS_KOMPT_PEG_RS_RJKPRS_KD = TBL_KOMPETENSI.KODE_KOMPETENSI
                                    LEFT JOIN MST_KEWENANGAN_KOMPET_PEG_RS MKKPR ON MKKPR.MKKPRS_KODE = MKKP.MST_KEW_KOMPT_PEG_RS_MKKPRS_KD
                                    WHERE (MKKP.MKKP_ID IS NULL OR (MKKP.MKKP_ID IS NOT NULL " . $where . "))
                                    $whereKodeTK
                                    ORDER BY TBL_KOMPETENSI.URUT, TO_NUMBER(MKKP.MKKP_ID)");

        return $query;
    }

    public function validasiMappingKewenanganKompetensi($params)
    {
        $where = "";
        $jenjangJabatan = $params['inputJenjang'];
        $levelPerawat = $params['inputPerawat'];
        $kfk = $params['inputKFK'];
        $smf = $params['inputSMF'];
        $jenisKompetensi = $params['inputKompetensi'];
        $kodeKewenangan = $params['inputKewenangan'];

        if( !empty($kfk) ){
            $where .= "AND ','||MKKP.MST_KFK_MKFK_KODE LIKE '%,{$kfk}%'";
        }

        if( !empty($smf) ){
            $where .= "AND ','||MKKP.MST_SMF_MSMF_KODE LIKE '%,{$smf}%'";
        }

        if( !empty($jenjangJabatan) ){
            $where .= "AND ','||MKKP.REF_JENJANG_JAB_FUNG_RJJF_KODE LIKE '%,{$jenjangJabatan}%'";
        }

        if( !empty($levelPerawat) ){
            $where .= "AND ','||MKKP.REF_LEVEL_PK_PERAWAT_RLPKP_KD LIKE '%,{$levelPerawat}%'";
        }


        $query = $this->db->query("SELECT * FROM MAP_KEWENGN_KOMPETENSI_PEG MKKP 
            WHERE MKKP.REF_JNS_KOMPT_PEG_RS_RJKPRS_KD = {$jenisKompetensi}
            AND MKKP.MST_KEW_KOMPT_PEG_RS_MKKPRS_KD = {$kodeKewenangan}
            {$where}");
        return $query->num_rows();
    }

    public function getAreaKlinis( $kdTenagaKerja = null)
    {   
        $where = "";
        if( $kdTenagaKerja ){
            $where = " AND '|'||REF_JNS_TNGKRJ_RJKTK_KODE LIKE '%|{$kdTenagaKerja}%'";
        }
        $query = $this->db->query("SELECT MAKND_KODE AS KODE, MAKND_NAMA AS NAMA, REF_JNS_TNGKRJ_RJKTK_KODE AS KODE_TENAGA_KERJA FROM MST_AREA_KLINIS_NON_DOKTER WHERE MAKND_ISAKTIF = '1' {$where} ORDER BY MAKND_NAMA");
        return $query;
    }

    public function getMasterKFK( $kdAreaKlinis = null, $kdKetenagakerjaan = null )
    {

        $where = "";
        if( !empty($kdAreaKlinis) ){
            $implode = implode(",", $kdAreaKlinis);
            $clause[] = "MKFK_MAKND_KODE IN({$implode})";
        }
        if( !empty($kdKetenagakerjaan) ){
            $clause[] = "','||REF_JNS_TNGKRJ_RJKTK_KODE LIKE '%,{$kdKetenagakerjaan}%'";
        }

        if( isset($clause) ){
            $where = "WHERE " . implode(" AND ", $clause);
        }

        $query = $this->db->query("SELECT  
        KFK.MKFK_KODE AS KODE,
        KFK.MKFK_KODE AS ID,
        KFK.MKFK_NAMA AS NAMA_KFK,
        KFK.MKFK_MAKND_KODE AS KODE_AREA_KLINIS,
        CASE
            WHEN KFK.MKFK_PARENT_KODE IS NULL THEN KFK.MKFK_NAMA
            ELSE REPLACE(LPAD('- ', (LENGTH(KFK.MKFK_PARENT_KODE) * 4), '#'), '#', ' ')||KFKP.MKFK_NAMA||' - '||KFK.MKFK_NAMA END 
        AS NAMA,
        CASE
            WHEN (SELECT COUNT(*) FROM MST_KFK A WHERE A.MKFK_PARENT_KODE = KFK.MKFK_KODE) > 0 THEN 0
            ELSE 1
        END TAMPIL
        ,KFKP.MKFK_NAMA
    FROM MST_KFK KFK
    LEFT JOIN MST_KFK KFKP ON KFKP.MKFK_KODE = KFK.MKFK_PARENT_KODE
    {$where}
    START WITH KFK.MKFK_PARENT_KODE IS NULL
    CONNECT BY PRIOR KFK.MKFK_KODE = KFK.MKFK_PARENT_KODE
    ORDER SIBLINGS BY KFK.MKFK_NAMA ASC");
        return $query;
    }

    public function getMasterSMF() {
        $this->db->select('MSMF_KODE AS KODE');
        $this->db->select('MSMF_NAMA AS NAMA');
        $this->db->where('MSMF_ISAKTIF', '1');
        $query = $this->db->get('MST_SMF');
        return $query;
    }

    public function getMasterLevelPerawat() {
        $this->db->select('RLPKP_KODE AS KODE');
        $this->db->select('RLPKP_NAMA AS NAMA');
        $this->db->where('RLPKP_ISAKTIF', '1');
        $query = $this->db->get('REF_LEVEL_PK_PERAWAT');
        return $query;
    }
    public function getMasterJenjang() {
        $this->db->select('RJJF_KODE AS KODE');
        $this->db->select('RJJF_NAMA AS NAMA');
        $this->db->where('RJJF_ISAKTIF', '1');
        $query = $this->db->get('REF_JENJANG_JAB_FUNGSIONAL');
        return $query;
    }

    public function deleteMappingKewenangan($idMapping){
        $this->db->trans_begin();
        $this->db->where("MKKP_ID", $idMapping);
        $delete = $this->db->delete("MAP_KEWENGN_KOMPETENSI_PEG");

        if($delete && $this->db->trans_status() == TRUE) {
            $this->db->trans_commit();
            $response = array("status" => 1, "message" => "Data berhasil dihapus");
            return $response;
        }else{
            $this->db->trans_rollback();
            $response = array("status" => 0, "message" => "Data gagal dihapus");
            return $response;
        }

    }
}