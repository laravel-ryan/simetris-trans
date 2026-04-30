<?php

class info_system_model extends MY_Model {
    public function __construct() {
        parent::__construct();
    }

    
    public function get_informasi_system(){
        $qry = "
            select 
                trans_pengumuman_rs.*,
                to_char(trans_pengumuman_rs.tprs_tgl_awal_tampil, 'dd-mm-yyyy hh24:mi') as tprs_tgl_awal_tampil,
                to_char(trans_pengumuman_rs.tprs_tgl_akhir_tampil, 'dd-mm-yyyy hh24:mi') as tprs_tgl_akhir_tampil
            from trans_pengumuman_rs
            where tprs_kategori = '1'
            order by trans_pengumuman_rs.tprs_id desc
        ";

        return $this->db->query($qry);
    }

    function simpan_pengumuman($data){
        //echo "<pre>"; print_r($data); echo "</pre>";die;
        
        /*
            (
                [status] => tambah
                [id_pengumuman] => qweqeq
                [judul_pengumuman] => weqe
                [isi_pengumuman] => qweqeqweqwe
                [tanggal_awal_tampil] => 20-05-2014 05:52
                [tanggal_akhir_tampil] => 07-05-2014 05:52
                [isaktif] => 1
            )

        */
        


        $this->db->trans_begin();

        if($data['id_pengumuman']){
            $data_input = array(
                "judul_pengumuman" =>$data['judul_pengumuman'],
                "isi_pengumuman" =>$data['isi_pengumuman'],
                "tanggal_awal_tampil" =>$data['tanggal_awal_tampil'],
                "tanggal_akhir_tampil" =>$data['tanggal_akhir_tampil'],
                "isaktif" =>isset($data['isaktif'])?$data['isaktif']:0,
                'user_id' =>$this->session->userdata('userid'),
                'warna' =>$data['warna'],
                'groupid' =>$data['groupid'],
                'id_pengumuman' =>$data['id_pengumuman']
            );

            $sql="
                update trans_pengumuman_rs
                set 
                    tprs_judul = ?,
                    tprs_isi = ?,
                    tprs_kategori = 1,
                    tprs_tgl_awal_tampil = to_timestamp(?, 'dd-mm-yyyy hh24:mi'),
                    tprs_tgl_akhir_tampil = to_timestamp(?, 'dd-mm-yyyy hh24:mi'),
                    tprs_isaktif = ?,
                    tprs_lastupdate = current_timestamp,
                    tprs_userupdate = ?,
                    tprs_warna = ?,
                    tprs_mg_id = ?
                where 
                    tprs_id = ?;

            ";
        }else{

            $data_input = array(
                "judul_pengumuman" =>$data['judul_pengumuman'],
                "isi_pengumuman" =>$data['isi_pengumuman'],
                "tanggal_awal_tampil" =>$data['tanggal_awal_tampil'],
                "tanggal_akhir_tampil" =>$data['tanggal_akhir_tampil'],
                "isaktif" =>isset($data['isaktif'])?$data['isaktif']:0,
                'user_id' =>$this->session->userdata('userid'),
                'warna' =>$data['warna'],
                'groupid' =>$data['groupid']
            );
           $sql = "
            insert into trans_pengumuman_rs (
                tprs_judul,
                tprs_isi,
                tprs_kategori,
                tprs_tgl_awal_tampil,
                tprs_tgl_akhir_tampil,
                tprs_isaktif,
                tprs_lastupdate,
                tprs_userupdate,
                tprs_warna,
                tprs_mg_id
            ) values (
                ?,
                ?,
                '1',
                to_timestamp(?, 'dd-mm-yyyy hh24:mi'),
                to_timestamp(?, 'dd-mm-yyyy hh24:mi'),
                ?,
                current_timestamp,
                ?,
                ?,
                ?
            )
        ";

        }
        
        $this->db->query($sql,$data_input);

        if ($this->db->trans_status() === true) {
            $this->db->trans_commit();
            return 1;
        } else {
            $this->db->trans_rollback();
            return 0;
        }
    }

    function hapus_pengumuman($data){
        $data_input = array(
            'id_pengumuman' =>$data['id_pengumuman']
        );
        if($data['id_pengumuman']){
           $sql = "delete from trans_pengumuman_rs where tprs_id = ?";
            $this->db->query($sql,$data_input);
            if ($this->db->trans_status() === true) {
                $this->db->trans_commit();
                return 1;
            } else {
                $this->db->trans_rollback();
                return 0;
            }
        }else{
            return 0;
        } 
    }

    function get_display_pengumuman(){
        $sql = "
            select
                *
            from 
                trans_pengumuman_rs
            where 
                tprs_kategori = '1'
                and tprs_tgl_awal_tampil < current_timestamp
                and tprs_tgl_akhir_tampil > current_timestamp
                and tprs_isaktif = '1'
        ";

            
        $data = $this->db->query($sql);
        return $data;
    }


}