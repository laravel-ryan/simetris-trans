<?php

/**
 * Model for Mapping Kartu Non Tunai
 *
 * Date        Author           Description
 * ----------  ---------------  ------------------------------------
 * 04-04-2016   Tri Adi         Initial
 */

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Map_kartu_nontunai_model extends MY_Model {

    public function __construct() {
        parent::__construct();
        $this->db->_protect_identifiers = false;
    }

    function getData($key) {
        
        $src = strtolower(trim($key));
        $sql = "SELECT 
            RJK.JKNB_KODE AS ID_MAP
            ,RJK.JKNB_NAMA AS NAMA_MAP
            ,RJK.MST_BANK_MBA_KODE AS ID_BANK
            ,MB.MBA_NAMA AS NAMA_BANK
            ,RJK.JKNB_TIPE AS ID_TIPE
            ,DECODE(RJK.JKNB_TIPE,'" . TIPE_KARTU_DEBIT . "','Kartu Debit','Kartu Kredit') AS NAMA_TIPE
            ,RJK.JKNB_IS_PERSEN AS IS_PERSEN
            ,RJK.JKNB_NOMINAL_BANK_SAMA AS NOM_BANK_SAMA
            ,RJK.JKNB_NOMINAL_BANK_BEDA AS NOM_BANK_BEDA
            ,RJK.JKNB_PERSEN_CHARGE AS PERSEN_BANK_SAMA
            ,RJK.JKNB_PERSEN_CHARGE_BEDA AS PERSEN_BANK_BEDA
            ,RJK.JKNB_ISAKTIF AS IS_AKTIF
            ,RJK.JKNB_IS_INPUT_NO_KARTU AS NO_KARTU_MAND
            ,RJK.JKNB_IS_INPUT_NO_REFERENSI AS NO_REF_MAND
        FROM REF_JNS_KARTU_NONTUNAI_BANK RJK
        JOIN MST_BANK MB ON MB.MBA_KODE = RJK.MST_BANK_MBA_KODE
        WHERE LOWER(MB.MBA_NAMA) LIKE '%$src%'
        OR LOWER(RJK.JKNB_NAMA) LIKE '%$src%'
        OR DECODE(RJK.JKNB_TIPE,'" . TIPE_KARTU_DEBIT . "','kartu debit','kartu kredit') LIKE '%$src%'
        ORDER BY RJK.MST_BANK_MBA_KODE
                ,LPAD(RJK.JKNB_KODE,5,'0')";
        $data = $this->db->query($sql);
        
        return $data->result();
    }

    public function simpanDataTrans($inputs) {
        try {
            $this->db->trans_begin();
            
            if (!empty($inputs['dataDet'])) {  
            
                $this->db->select('NVL(MAX(TO_NUMBER(JKNB_KODE)),0) AS CNT', FALSE);
                $this->db->from('REF_JNS_KARTU_NONTUNAI_BANK');
                $query = $this->db->get()->row();
                $cnt = $query->CNT;
            
                foreach ($inputs['dataDet'] as $key => $value) {
                    $id_map = $value['ID_MAP'];
                    $nama_map = $value['NAMA_MAP'];
                    $id_bank = $value['ID_BANK'];
                    $id_tipe = $value['ID_TIPE'];
                    $is_persen = ($value['IS_PERSEN'] == 'true') ? '1' : '0';
                    $is_aktif = ($value['IS_AKTIF'] == 'true') ? '1' : '0';
                    $nom_sama = $value['NOM_BANK_SAMA'];
                    $nom_beda = $value['NOM_BANK_BEDA'];
                    $persen_sama = $value['PERSEN_BANK_SAMA'];
                    $persen_beda = $value['PERSEN_BANK_BEDA'];
                    $noKartu = ($value['NO_KARTU_MAND'] == 'true') ? '1' : '0';
                    $noRef = ($value['NO_REF_MAND'] == 'true') ? '1' : '0';
                    
                    if (!empty($id_map)) { //update data
                        $is_ubah = !empty($value['diubah']) ? $value['diubah'] : false;
                        if ($is_ubah) {
                            $this->db->set('JKNB_NAMA', $nama_map, TRUE);
                            $this->db->set('MST_BANK_MBA_KODE', $id_bank, TRUE);
                            $this->db->set('JKNB_TIPE', $id_tipe, TRUE);
                            $this->db->set('JKNB_IS_PERSEN', $is_persen, TRUE);
                            $this->db->set('JKNB_ISAKTIF', $is_aktif, TRUE);
                            $this->db->set('JKNB_NOMINAL_BANK_SAMA', $nom_sama, FALSE);
                            $this->db->set('JKNB_NOMINAL_BANK_BEDA', $nom_beda, FALSE);
                            $this->db->set('JKNB_PERSEN_CHARGE', $persen_sama, FALSE);
                            $this->db->set('JKNB_PERSEN_CHARGE_BEDA', $persen_beda, FALSE);
                            $this->db->set('JKNB_IS_INPUT_NO_KARTU', $noKartu, TRUE);
                            $this->db->set('JKNB_IS_INPUT_NO_REFERENSI', $noRef, TRUE);
                            $this->db->set('JKNB_USERUPDATE', $this->session->userdata('userid'));
                            $this->db->set('JKNB_LASTUPDATE', "SYSDATE", FALSE);
                            $this->db->where('JKNB_KODE', $id_map, TRUE);
                            $this->db->update('REF_JNS_KARTU_NONTUNAI_BANK');
                            
                            $result = $this->db->affected_rows();
                        }
                    } else {//insert data baru
                        $cnt++;
                        $this->db->set('JKNB_NAMA', $nama_map, TRUE);
                        $this->db->set('MST_BANK_MBA_KODE', $id_bank, TRUE);
                        $this->db->set('JKNB_TIPE', $id_tipe, TRUE);
                        $this->db->set('JKNB_IS_PERSEN', $is_persen, TRUE);
                        $this->db->set('JKNB_ISAKTIF', $is_aktif, TRUE);
                        $this->db->set('JKNB_NOMINAL_BANK_SAMA', $nom_sama, FALSE);
                        $this->db->set('JKNB_NOMINAL_BANK_BEDA', $nom_beda, FALSE);
                        $this->db->set('JKNB_PERSEN_CHARGE', $persen_sama, FALSE);
                        $this->db->set('JKNB_PERSEN_CHARGE_BEDA', $persen_beda, FALSE);
                        $this->db->set('JKNB_IS_INPUT_NO_KARTU', $noKartu, TRUE);
                        $this->db->set('JKNB_IS_INPUT_NO_REFERENSI', $noRef, TRUE);
                        $this->db->set('JKNB_USERUPDATE', $this->session->userdata('userid'));
                        $this->db->set('JKNB_LASTUPDATE', "SYSDATE", FALSE);
                        $this->db->set('JKNB_KODE', $cnt, TRUE);
                        $this->db->insert('REF_JNS_KARTU_NONTUNAI_BANK');

                        $result = $this->db->affected_rows();
                    }
                    
                }
                if ($this->db->trans_status() === TRUE) {
                    $this->db->trans_commit();
                    $res['status'] = 1;
                    $res['msg'] = 'Berhasil menyimpan data.';
                } else {
                    $this->db->trans_rollback();
                    $res['status'] = 0;
                    $res['msg'] = 'Gagal menyimpan data!';
                }
            } else {
                $this->db->trans_commit();
                $res['status'] = 1;
                $res['msg'] = 'Berhasil menyimpan data.';
            }
            
        } catch (Exception $e) {
            $this->db->trans_rollback();
            $res['status'] = 0;
            $res['msg'] = 'Error menyimpan data!';
        }
        return $res;
    }

}
