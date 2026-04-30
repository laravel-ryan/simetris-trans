<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class mst_stok_opname_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }
	
   
    function insert_update($gudang_unit, $data) {
        $this->db->trans_begin();
        $user_id = $this->session->userdata('userid') ;
        
        foreach ($data as $key => $value) {
            if($value['exists']!=1){
                $sql ="
                INSERT INTO MST_PERIODE_STOCK_OPNAME (
                    MPSTOK_KODE
                    ,SET_GUDANG_SGBRGM_KODE
                    ,MPSTOK_NAMA_PERIOD
                    ,MPSTOK_TGL_AWAL
                    ,MPSTOK_TGL_AKHIR
                    ,MPSTOK_ISAKTIF
                    ,MPSTOK_LASTUPDATE
                    ,MPSTOK_USERUPDATE
                )
                VALUES (
                    ?
                    ,?
                    ,?
                    ,to_date(?, 'dd/mm/yyyy')
                    ,to_date(?, 'dd/mm/yyyy')
                    ,1
                    ,SYSDATE
                    ,$user_id
                )";
                
                $qry = $this->db->query($sql, array($value['kode'],$gudang_unit,$value['nama_periode'],$value['tglAwal'],$value['tglAkhir']));
            
            }else{
                if(empty($value['TPSTOK_KODE'])){
                  $sql_update="UPDATE MST_PERIODE_STOCK_OPNAME
                      SET 
                          MPSTOK_NAMA_PERIOD=?,
                          MPSTOK_TGL_AWAL = to_date(?, 'dd/mm/yyyy'),
                          MPSTOK_TGL_AKHIR = to_date(?, 'dd/mm/yyyy'),
                          MPSTOK_ISAKTIF = 1,
                          MPSTOK_LASTUPDATE = SYSDATE,
                          MPSTOK_USERUPDATE = $user_id
                      WHERE 
                          MPSTOK_KODE = ?
                      ";
                      $qry = $this->db->query($sql_update, array($value['nama_periode'],$value['tglAwal'],$value['tglAkhir'],$value['MPSTOK_KODE']));
                }
            }
        }
        

        if ($this->db->trans_status() === TRUE) {
            $this->db->trans_commit();
            return 1;
        } else {
            $this->db->trans_rollback();
            return 0;
        }

		
    }

     function insert_update_batch($data=array(),$kodeUpdate="") {
        $this->db->trans_begin();
        $user_id = $this->session->userdata('userid') ;
        
        foreach ($data as $key => $value) {

            if(empty($kodeUpdate)){
                $sql ="
                INSERT INTO MST_PERIODE_STOCK_OPNAME (
                    MPSTOK_KODE
                    ,SET_GUDANG_SGBRGM_KODE
                    ,MPSTOK_NAMA_PERIOD
                    ,MPSTOK_TGL_AWAL
                    ,MPSTOK_TGL_AKHIR
                    ,MPSTOK_ISAKTIF
                    ,MPSTOK_LASTUPDATE
                    ,MPSTOK_USERUPDATE
                    )
                VALUES (
                    ?
                    ,?
                    ,?
                    ,to_date(?, 'dd/mm/yyyy')
                    ,to_date(?, 'dd/mm/yyyy')
                    ,1
                    ,SYSDATE
                    ,$user_id
                )";
                
                $qry = $this->db->query($sql, array($value['kode'],$value['gudang_unit'],$value['nama_periode'],$value['tglAwal'],$value['tglAkhir']));

            }else{

              $sql_update="UPDATE MST_PERIODE_STOCK_OPNAME
              SET 
                  MPSTOK_NAMA_PERIOD=?,
                  MPSTOK_TGL_AWAL = to_date(?, 'dd/mm/yyyy'),
                  MPSTOK_TGL_AKHIR = to_date(?, 'dd/mm/yyyy'),
                  MPSTOK_ISAKTIF = 1,
                  MPSTOK_LASTUPDATE = SYSDATE,
                  MPSTOK_USERUPDATE = $user_id
              WHERE 
                MPSTOK_KODE = ?
                ";
              $qry = $this->db->query($sql_update, array($value['nama_periode'],$value['tglAwal'],$value['tglAkhir'],$value['kode']));

          }
      }


        if ($this->db->trans_status() === TRUE) {
            $this->db->trans_commit();
            return 1;
        } else {
            $this->db->trans_rollback();
            return 0;
        }

        
    }

    public function insert_mst_stok_opname($value=array()){
        $this->db->trans_begin();
        $user_id = $this->session->userdata('userid') ;
        $sql ="
        INSERT INTO MST_PERIODE_STOCK_OPNAME (
            MPSTOK_KODE
            ,SET_GUDANG_SGBRGM_KODE
            ,MPSTOK_NAMA_PERIOD
            ,MPSTOK_TGL_AWAL
            ,MPSTOK_TGL_AKHIR
            ,MPSTOK_ISAKTIF
            ,MPSTOK_LASTUPDATE
            ,MPSTOK_USERUPDATE
        )
        VALUES (
            ?
            ,?
            ,?
            ,to_date(?, 'dd/mm/yyyy')
            ,to_date(?, 'dd/mm/yyyy')
            ,1
            ,SYSDATE
            ,$user_id
        )";
        
        $qry = $this->db->query($sql, array($value['kode'],$value['kode_gudang'],$value['nama_periode'],$value['tglAwal'],$value['tglAkhir']));
        
        if ($this->db->trans_status() === TRUE) {
            $this->db->trans_commit();
            return 1;
        } else {
            $this->db->trans_rollback();
            return 0;
        }
    }
    public function get_periode_stok_by_unit($kode_unit){
        $sql = "
          SELECT m.*,m.MPSTOK_KODE kode, TRANS_PERIODE_STOCK_OPNAME.TPSTOK_KODE,
          TO_CHAR(m.MPSTOK_TGL_AWAL,'DD-MM-YYYY') AS MPSTOK_TGL_AWAL,
          TO_CHAR(m.MPSTOK_TGL_AKHIR,'DD-MM-YYYY') AS MPSTOK_TGL_AKHIR,
          NVL(m.MPSTOK_NAMA_STOCK_OPNAME,TO_CHAR(m.MPSTOK_TGL_AWAL-1,'DD MON YYYY')) AS NAMA_STOCK_OPNAME
          FROM MST_PERIODE_STOCK_OPNAME m LEFT JOIN TRANS_PERIODE_STOCK_OPNAME ON TRANS_PERIODE_STOCK_OPNAME.REF_PER_STO_OPN_MPSTOK_KODE = m.MPSTOK_KODE  WHERE m.SET_GUDANG_SGBRGM_KODE = ? AND m.MPSTOK_ISAKTIF=1
          ORDER BY m.MPSTOK_TGL_AWAL DESC";
        $r  = $this->db->query($sql,array($kode_unit));
        return $r;
    }

    public function get_periode_stok_by_periode_stok_opname_kode($kode_periode_stok_opname){
        $sql = "
          SELECT MST_USER.MU_NAMALENGKAP,m.*,m.MPSTOK_KODE kode, TRANS_PERIODE_STOCK_OPNAME.TPSTOK_KODE,
          TO_CHAR(m.MPSTOK_TGL_AWAL,'DD-MM-YYYY') AS MPSTOK_TGL_AWAL,
          TO_CHAR(m.MPSTOK_TGL_AKHIR,'DD-MM-YYYY') AS MPSTOK_TGL_AKHIR,TRANS_PERIODE_STOCK_OPNAME.*
          FROM MST_PERIODE_STOCK_OPNAME m LEFT JOIN TRANS_PERIODE_STOCK_OPNAME ON TRANS_PERIODE_STOCK_OPNAME.REF_PER_STO_OPN_MPSTOK_KODE = m.MPSTOK_KODE  
          LEFT JOIN MST_USER ON MST_USER.MU_USERID = TRANS_PERIODE_STOCK_OPNAME.TPSTOK_USER_VERIF
          WHERE m.MPSTOK_KODE = ? AND m.MPSTOK_ISAKTIF=1
          ORDER BY m.MPSTOK_TGL_AWAL DESC";
        $r  = $this->db->query($sql,array($kode_periode_stok_opname));
        return $r;
    }

    public function get_periode_stok_by_unit_instalasi_kode($kode_unit){
        $sql = "
            SELECT 
                m.*,
                TO_CHAR(m.MPSTOK_TGL_AWAL,'DD/MM/YYYY') AS TGL_AWAL,
                TO_CHAR(m.MPSTOK_TGL_AKHIR,'DD/MM/YYYY') AS TGL_AKHIR,
                TRANS_PERIODE_STOCK_OPNAME.TPSTOK_KODE 
            FROM MST_PERIODE_STOCK_OPNAME m 
            LEFT JOIN TRANS_PERIODE_STOCK_OPNAME ON TRANS_PERIODE_STOCK_OPNAME.REF_PER_STO_OPN_MPSTOK_KODE = m.MPSTOK_KODE  
            INNER JOIN SET_GUDANG_BARANG_MEDIS ON SET_GUDANG_BARANG_MEDIS.SGBRGM_KODE = m.SET_GUDANG_SGBRGM_KODE
            WHERE SET_GUDANG_BARANG_MEDIS.MST_UNIT_INSTALASI_MINS_KODE=?
            ORDER BY m.MPSTOK_TGL_AWAL DESC";
        $r  = $this->db->query($sql,array($kode_unit));
        return $r;
    }

    public function delete($kode_delete){
        $sql ="DELETE  MST_PERIODE_STOCK_OPNAME m where m.MPSTOK_KODE =?";
        $r  = $this->db->query($sql,array($kode_delete));
        return $r;
    }

   
    private function getNextId() {
      $this->db->select('SC_TRANS_PERIODE_STOCK_OPNAME.NEXTVAL AS NEXTID', FALSE);
      $this->db->from('DUAL');
      $query = $this->db->get();
      $row = $query->row();
      return $row->NEXTID;
    } 
    
    function simpan_proses_stok_opname($data_form,$data_stok_opname){

        

        $periode_stok_opname = $data_form['periode_stok_opname']?$data_form['periode_stok_opname']:'';

        if(!$periode_stok_opname){
            return false;
        }
        $user_id = $this->session->userdata('userid') ;
            $params['dataTranStok'] = array(
               'TPSTOK_KODE' => $data_form['hidden_trans'],
               'REF_PER_STO_OPN_MPSTOK_KODE' => $periode_stok_opname,
               'TPSTOK_IS_VERIF' => 0,
               'TPSTOK_USER_VERIF' => null,
               'TPSTOK_TGL_VERIF' => null,
               'TPSTOK_NAMA_VERIF' => null,
               'TPSTOK_ISAKTIF' => 1,
               'TPSTOK_LASTUPDATE' => 'SYSDATE',
               'TPSTOK_USERUPDATE' => $user_id,
               'TR_OPCLOSE_SHIFT_TTOCKRS_ID' => NULL
            );
        


        foreach ($data_stok_opname as $key => $value) {
            if(empty($value['DTPSTOK_KODE']) &&  $value['DTPSTOK_JML_REAL'] ){
                $params['detailStok'][] = array(
                   'DTPSTOK_KODE' => 'SC_DET_TRANS_PERIODE_STOCK_O.NEXTVAL',
                   'MST_PR_STCK_OP_TPSTOK_KD' => '',
                   'MST_BR_MDS_MBMDS_KODE' => $value['MBMDS_KODE'],
                   'DTPSTOK_JML_OK' => $value['DTPSTOK_JML_OK'] ?number_format($value['DTPSTOK_JML_OK'],2,',',''):0,
                   'DTPSTOK_JML_RUSAK' => $value['DTPSTOK_JML_RUSAK'] ? $value['DTPSTOK_JML_RUSAK'] : 0,
                   'DTPSTOK_JML_HILANG' =>  0,
                   'DTPSTOK_JML_ED' =>  $value['DTPSTOK_JML_ED'] ? number_format($value['DTPSTOK_JML_ED'],2,',','') :0,
                   'DTPSTOK_LASTUPDATE' => 'SYSDATE',
                   'DTPSTOK_USERUPDATE' => $user_id,
                   'DTPSTOK_JML_AWAL' => 0,
                   'DTPSTOK_JML_REAL' =>  $value['DTPSTOK_JML_REAL'] ?number_format( $value['DTPSTOK_JML_REAL'],2,',','') :0,
                   'DTPSTOK_TGL_STOCK_OPN' => null
                );

                $jumlah_stok_update =  $value['DTPSTOK_JML_OK'] ? $value['DTPSTOK_JML_OK'] : 0;

                $params['dataStok'][] = array(
                    'MST_UNIT_INST_MINS_KODE' => $data_form['kode_instalasi_kode'],
                    'MST_BR_MEDIS_MBMDS_KODE' => $value['MBMDS_KODE'],
                    'MSTOKGM_MINSTOK' => null,
                    'MSTOKBM_JUMLAH' => $jumlah_stok_update ? number_format( $jumlah_stok_update,2,',','') :0,
                    'MSTOKGM_MAXSTOK' => null,
                    'MST_PR_STCK_OPN_MPSTOK_KD' => null,
                    'MSTOKBM_JML_STOCK' =>  $jumlah_stok_update ? number_format( $jumlah_stok_update,2,',','') :0,
                    'MSTOKBM_USERUPDATE' => $user_id,
                    'MSTOKBM_JUMLAH_PESAN' => null
                );

            }else if(isset($value['EDITED']) && $value['EDITED']==1 && $value['DTPSTOK_KODE']){

                 $params['detailStok'][] = array(
                   'DTPSTOK_KODE' => 'SC_DET_TRANS_PERIODE_STOCK_O.NEXTVAL',
                   'MST_PR_STCK_OP_TPSTOK_KD' => '',
                   'MST_BR_MDS_MBMDS_KODE' => $value['MBMDS_KODE'],
                   'DTPSTOK_JML_OK' => $value['DTPSTOK_JML_OK'] ? number_format($value['DTPSTOK_JML_OK'],2,',','') :0,
                   'DTPSTOK_JML_RUSAK' => $value['DTPSTOK_JML_RUSAK'] ? number_format($value['DTPSTOK_JML_RUSAK'],2,',','')  : 0,
                   'DTPSTOK_JML_HILANG' =>  0,
                   'DTPSTOK_JML_ED' =>  $value['DTPSTOK_JML_ED'] ? number_format($value['DTPSTOK_JML_ED'],2,',','') :0,
                   'DTPSTOK_LASTUPDATE' => 'SYSDATE',
                   'DTPSTOK_USERUPDATE' => $user_id,
                   'DTPSTOK_JML_AWAL' => 0,
                   'DTPSTOK_JML_REAL' =>   $value['DTPSTOK_JML_REAL'] ? number_format($value['DTPSTOK_JML_REAL'],2,',','') :0,
                   'DTPSTOK_TGL_STOCK_OPN' => null
                );

                /*$jumlah_stok_update = 0 ;
                if($value['DTPSTOK_JML_OK'] < $value['JUMLAH_OK_ASLI']){
                    $jumlah_stok_update = $value['DTPSTOK_JML_OK']-$value['JUMLAH_OK_ASLI'];
                }else if($value['DTPSTOK_JML_OK'] > $value['JUMLAH_OK_ASLI']){
                    $jumlah_stok_update = $value['DTPSTOK_JML_OK']-$value['JUMLAH_OK_ASLI'];
                }*/
                $jumlah_stok_update =  $value['DTPSTOK_JML_OK'] ? $value['DTPSTOK_JML_OK'] : 0;

                $params['dataStok'][] = array(
                    'MST_UNIT_INST_MINS_KODE' => $data_form['kode_instalasi_kode'],
                    'MST_BR_MEDIS_MBMDS_KODE' => $value['MBMDS_KODE'],
                    'MSTOKGM_MINSTOK' => null,
                    'MSTOKBM_JUMLAH' =>  $jumlah_stok_update ? number_format( $jumlah_stok_update,2,',','') :0,
                    'MSTOKGM_MAXSTOK' => null,
                    'MST_PR_STCK_OPN_MPSTOK_KD' => null,
                    'MSTOKBM_JML_STOCK' =>  $jumlah_stok_update ? number_format( $jumlah_stok_update,2,',','') :0,
                    'MSTOKBM_USERUPDATE' => $user_id,
                    'MSTOKBM_JUMLAH_PESAN' => null
                );
            }
                    
        }
        

        //echo "<pre>"; print_r($params); echo "</pre>";die;


        $outputXML = $this->arrayToXML($params);
        //echo "<pre>"; print_r($outputXML); echo "</pre>";die;
        $return_data = $this->ora_call_procedure_xml('PACK_STOK_OPNAME.SIMPAN_OPNAME', $outputXML, array('idTransaksi'));
        return $return_data['idTransaksi'];
        
    }

    function update_stok_barang($mins_kode_instalasi='',$kode_barang='',$stok=0, $user){
        // status = 1 (tambah), 2 (kurang);
        if($mins_kode_instalasi && $kode_barang && $stok && $user){
            $params['dataStok'] =  array(
               'MST_UNIT_INST_MINS_KODE' => $mins_kode_instalasi,
               'MST_BR_MEDIS_MBMDS_KODE' => $kode_barang,
               'MSTOKGM_MINSTOK' => '0',
               'MSTOKBM_JUMLAH' => '0',
               'MSTOKGM_MAXSTOK' => '0',
               'MST_PR_STCK_OPN_MPSTOK_KD' => NULL,
               'MSTOKBM_JML_STOCK' => $stok,
               'MSTOKBM_USERUPDATE' => $user,
               'MSTOKBM_JUMLAH_PESAN' => 0
            );

            $outputXML = $this->arrayToXML($params);
            $res = $this->ora_call_procedure_xml('PACK_BARANG.UPDATE_STOK', $outputXML, array('ourStok'));
            return $res;
        }
    }


    function get_laporan_stok_opname($filter=array()){

      /*
       [kode_penyedia] => H
      [nama_penyedia] => Instalasi Farmasi
      [input_gudang_id] => 041101
      [REF_PENYEDIA_BARANG_RPBRG_KODE] => H
      [inputPeriodeStokOpname] => 01-01-2015|30-06-2015
      [jnsBarang] => AT
      [kelompokbarang] => AK
      */
      $tempTgl= explode("|", $filter['inputPeriodeStokOpname']);
      $tglAwal = $tempTgl[0];
      $tglAkhir = $tempTgl[1];
      $kodePenyedia = $filter['kode_penyedia'];
      $filterGudang="";
      $filterKelompok="";
      if($filter['input_gudang_id']!=="semua"){
        $filterGudang = " AND SET_GUDANG_BARANG_MEDIS.MST_UNIT_INSTALASI_MINS_KODE = '".$filter['input_gudang_id']."'";
      }
      if(isset($filter['kelompokbarang'])){
        $filterKelompok = " AND REF_KEL_BARANG_MEDIS.RKBRGM_KODE = '".$filter['kelompokbarang']."'";
      }


      $sql ="
      SELECT 
         NVL(DTPSO.TPSTOK_IS_VERIF,0) TPSTOK_IS_VERIF
        ,TO_CHAR(DTPSO.TPSTOK_TGL_VERIF, 'DD-MM-YYYY') TPSTOK_TGL_VERIF
        ,(CASE WHEN NVL(DTPSO.TPSTOK_IS_VERIF,0)=1 THEN 'Sudah' ELSE 'Belum' END) AS VERIF_STATUS
        ,DTPSO.SGBRGM_NAMA SATELITE
        ,REF_KEL_BARANG_MEDIS.RKBRGM_KODE KODE_KELOMPOK
        ,UPPER(REF_KEL_BARANG_MEDIS.RKBRGM_NAMA) AS KELOMPOK_BARANG
        --,TO_CHAR((SUM(MTBM.HARGA_DASAR)), 'fm999999999999999990.00') HARGA_DASAR
        --,TO_CHAR(NVL(DTPSO.MTRFBM_HDASAR,0), 'fm999999999999999990.00')  AS HARGA_DASAR
        ,TO_CHAR(NVL(SUM(ROUND(DTPSO.DTPSTOK_JML_REAL,2)), 0), 'fm999999999999999990.00') AS JUMLAH_REAL
        ,TO_CHAR(SUM(NVL(ROUND(DTPSO.DTPSTOK_JML_REAL,2), 0)*NVL(DTPSO.MTRFBM_HDASAR,0)), 'fm999999999999999990.00') HARGA_BARANG_REAL
        ,TO_CHAR(NVL(SUM(ROUND(DTPSO.DTPSTOK_JML_ED,2)), 0), 'fm999999999999999990.00') AS JUMLAH_ED
        ,TO_CHAR(SUM(NVL(ROUND(DTPSO.DTPSTOK_JML_ED,2), 0) *NVL(DTPSO.MTRFBM_HDASAR,0)), 'fm999999999999999990.00') HARGA_BARANG_ED
        ,TO_CHAR(SUM(NVL(ROUND(DTPSO.DTPSTOK_JML_RUSAK,2), 0)), 'fm999999999999999990.00') AS JUMLAH_RUSAK
        ,TO_CHAR(SUM(NVL(ROUND(DTPSO.DTPSTOK_JML_RUSAK,2), 0) *NVL(DTPSO.MTRFBM_HDASAR,0)), 'fm999999999999999990.00')  HARGA_BARANG_RUSAK
        ,TO_CHAR(SUM(
          (
          ROUND(NVL(DTPSO.DTPSTOK_JML_REAL, 0),2) 
          - ROUND(NVL(DTPSO.DTPSTOK_JML_RUSAK, 0),2) 
          - ROUND(NVL(DTPSO.DTPSTOK_JML_ED, 0),2)
          )
        ),'fm999999999999999990.00')  AS STOK_BAIK
        ,TO_CHAR(SUM(
          (
          ROUND(NVL(DTPSO.DTPSTOK_JML_REAL, 0),2) 
          - ROUND(NVL(DTPSO.DTPSTOK_JML_RUSAK, 0),2) 
          - ROUND(NVL(DTPSO.DTPSTOK_JML_ED, 0),2)
          ) * NVL(DTPSO.MTRFBM_HDASAR,0)
        ),'fm999999999999999990.00')  AS REALRUSAK
      FROM MST_BARANG_MEDIS
      INNER JOIN REF_KEL_BARANG_MEDIS ON REF_KEL_BARANG_MEDIS.RKBRGM_KODE = MST_BARANG_MEDIS.REF_KEL_BRNG_MDS_RKBRGM_KODE
      LEFT JOIN (
        SELECT TA.MST_BARANG_MEDIS_MBMDS_KODE
          ,TO_CHAR(NVL(TA.MTRFBM_HDASAR, 0), 'fm999999999999999990.00') AS HARGA_DASAR
          ,TO_CHAR(NVL(TA.MTRFBM_HARGA_JUAL, 0), 'fm999999999999999990.00') AS HARGA_JUAL
        FROM MST_TARIF_BARANG_MEDIS TA
        WHERE TA.MTRFBM_ISAKTIF = 1
          AND TA.MTRFBM_TGL_AWAL = (
            SELECT MAX(TB.MTRFBM_TGL_AWAL)
            FROM MST_TARIF_BARANG_MEDIS TB
            WHERE TB.MST_BARANG_MEDIS_MBMDS_KODE = TA.MST_BARANG_MEDIS_MBMDS_KODE
            GROUP BY TB.MST_BARANG_MEDIS_MBMDS_KODE
            )
        ) MTBM ON MTBM.MST_BARANG_MEDIS_MBMDS_KODE = MST_BARANG_MEDIS.MBMDS_KODE
      LEFT JOIN REF_SATUAN_BARANG ON MST_BARANG_MEDIS.REF_SATUAN_BARANG_RSBRG_KODE = REF_SATUAN_BARANG.RSBRG_KODE
      LEFT JOIN MST_BARANG_MEDIS_PABRIK ON MST_BARANG_MEDIS_PABRIK.MST_BARANG_MEDIS_MBMDS_KODE = MST_BARANG_MEDIS.MBMDS_KODE
      LEFT JOIN MST_PABRIK ON MST_BARANG_MEDIS_PABRIK.MST_PABRIK_MPBRK_KODE = MST_PABRIK.MPBRK_KODE
      LEFT JOIN (
         SELECT 
              SGBRGM_NAMA,
              -- (CASE WHEN MST_BARANG_MEDIS.MBMDS_IS_STATUS_TARIF=2 THEN TA.MTRFBM_HDASAR
              -- ELSE  nvl(HARGA_PENERIMAAN.DTPNRBM_HARGA_SATUAN, TA.MTRFBM_HDASAR)
              -- END) AS MTRFBM_HDASAR,
              -- ROUND((CASE WHEN NVL(PENERIMAAN.HARGA,0) > 0 THEN PENERIMAAN.HARGA WHEN MTBM.MTRFBM_HARGA_ASET > 0 THEN MTBM.MTRFBM_HARGA_ASET ELSE COALESCE(MTBM.MTRFBM_HDASAR,MTBM_AKTIF.MTRFBM_HDASAR) END), 2) AS MTRFBM_HDASAR, // diubah oleh nanda menyesuaikan mutasi persediaan
              ROUND(
                (
                  CASE 
                    WHEN NVL(PENERIMAAN.RPH_SAT_SPK,0) > 0 AND MST_BARANG_MEDIS.MBMDS_IS_RISK_SHARING = 0 THEN PENERIMAAN.RPH_SAT_SPK 
                    WHEN NVL(PENERIMAAN.HARGA_ASET,0) > 0 THEN PENERIMAAN.HARGA_ASET 
                    WHEN NVL(PENERIMAAN.HARGA,0) > 0 THEN PENERIMAAN.HARGA 
                    WHEN NVL(MTBM.MTRFBM_HARGA_ASET,0) > 0 THEN MTBM.MTRFBM_HARGA_ASET 
                    ELSE COALESCE(MTBM.MTRFBM_HDASAR,MTBM_AKTIF.MTRFBM_HDASAR) 
                  END
                )
              , 0) AS MTRFBM_HDASAR,
              --nvl(HARGA_PENERIMAAN.DTPNRBM_HARGA_SATUAN,TA.MTRFBM_HDASAR) MTRFBM_HDASAR,
              DTPSTOK_JML_REAL,
              DTPSTOK_JML_ED,
              DTPSTOK_JML_RUSAK,
              MST_BR_MDS_MBMDS_KODE,
              DTPSTOK_JML_OK,TPSTOK_TGL_VERIF,TPSTOK_IS_VERIF
        FROM TRANS_PERIODE_STOCK_OPNAME
        INNER JOIN MST_PERIODE_STOCK_OPNAME ON MST_PERIODE_STOCK_OPNAME.MPSTOK_KODE = TRANS_PERIODE_STOCK_OPNAME.REF_PER_STO_OPN_MPSTOK_KODE
        INNER JOIN DET_TRANS_PERIODE_STOCK_OPNAME ON TRANS_PERIODE_STOCK_OPNAME.TPSTOK_KODE = DET_TRANS_PERIODE_STOCK_OPNAME.MST_PR_STCK_OP_TPSTOK_KD
        --AND TRANS_PERIODE_STOCK_OPNAME.REF_PER_STO_OPN_MPSTOK_KODE = 'IDG3112201331122013'
        INNER JOIN MST_PERIODE_STOCK_OPNAME ON MST_PERIODE_STOCK_OPNAME.MPSTOK_KODE = TRANS_PERIODE_STOCK_OPNAME.REF_PER_STO_OPN_MPSTOK_KODE
        INNER JOIN SET_GUDANG_BARANG_MEDIS ON SET_GUDANG_BARANG_MEDIS.SGBRGM_KODE = MST_PERIODE_STOCK_OPNAME.SET_GUDANG_SGBRGM_KODE
        JOIN MST_BARANG_MEDIS ON MST_BARANG_MEDIS.MBMDS_KODE = DET_TRANS_PERIODE_STOCK_OPNAME.MST_BR_MDS_MBMDS_KODE
        JOIN REF_KEL_BARANG_MEDIS ON REF_KEL_BARANG_MEDIS.RKBRGM_KODE = MST_BARANG_MEDIS.REF_KEL_BRNG_MDS_RKBRGM_KODE
        -- LEFT JOIN MST_TARIF_BARANG_MEDIS TA  ON TA.MST_BARANG_MEDIS_MBMDS_KODE = DET_TRANS_PERIODE_STOCK_OPNAME.MST_BR_MDS_MBMDS_KODE  
        -- AND MST_PERIODE_STOCK_OPNAME.MPSTOK_TGL_AWAL >= TA.MTRFBM_TGL_AWAL AND MST_PERIODE_STOCK_OPNAME.MPSTOK_TGL_AWAL <= NVL(TA.MTRFBM_TGL_AKHIR,MST_PERIODE_STOCK_OPNAME.MPSTOK_TGL_AWAL+1)
        -- AND MST_PERIODE_STOCK_OPNAME.MPSTOK_TGL_AKHIR >= TA.MTRFBM_TGL_AWAL AND MST_PERIODE_STOCK_OPNAME.MPSTOK_TGL_AKHIR <= NVL(TA.MTRFBM_TGL_AKHIR,MST_PERIODE_STOCK_OPNAME.MPSTOK_TGL_AWAL+1)\


        LEFT JOIN MST_TARIF_BARANG_MEDIS MTBM ON MTBM.MST_BARANG_MEDIS_MBMDS_KODE = MST_BARANG_MEDIS.MBMDS_KODE 
          AND MST_PERIODE_STOCK_OPNAME.MPSTOK_TGL_AWAL-1 >= MTBM.MTRFBM_TGL_AWAL 
          AND MST_PERIODE_STOCK_OPNAME.MPSTOK_TGL_AWAL-1 < NVL(MTBM.MTRFBM_TGL_AKHIR,MST_PERIODE_STOCK_OPNAME.MPSTOK_TGL_AWAL-1)+1 
        LEFT JOIN (
            SELECT * FROM (
            SELECT 
              MST_BARANG_MEDIS_MBMDS_KODE
              ,MTRFBM_HDASAR
              ,RANK() OVER (PARTITION BY MST_BARANG_MEDIS_MBMDS_KODE ORDER BY MTRFBM_TGL_AWAL DESC) AS RNK
            FROM MST_TARIF_BARANG_MEDIS WHERE MTRFBM_ISAKTIF = 1
            ORDER BY MST_BARANG_MEDIS_MBMDS_KODE
            ) WHERE RNK = 1
        ) MTBM_AKTIF ON MTBM_AKTIF.MST_BARANG_MEDIS_MBMDS_KODE = MST_BARANG_MEDIS.MBMDS_KODE
        LEFT JOIN (
          SELECT 
              DTPNRBM_HARGA_SATUAN AS HARGA,
              DTPNRBM_HARGA_PENERIMAAN AS HARGA_ASET,
              DTPNRBM_HARGA_SATUAN_SPK AS RPH_SAT_SPK,
              MST_BARANG_MEDIS_MBMDS_KODE,
              TPNRBM_TGL,
              -- MPSTOK_KODE,
              -- TO_CHAR(TPNRBM_TGL,'YYYY-MM') AS THN_BLN,
              RNK
          FROM (
            SELECT 
              DTTBM.DTPNRBM_HARGA_SATUAN,
              DTTBM.DTPNRBM_HARGA_PENERIMAAN,
              DTTBM.DTPNRBM_HARGA_SATUAN_SPK,
              DTTBM.MST_BARANG_MEDIS_MBMDS_KODE,
              TTBM.TPNRBM_TGL,
              -- SO.MPSTOK_KODE,
              ROW_NUMBER() OVER (PARTITION BY DTTBM.MST_BARANG_MEDIS_MBMDS_KODE
                -- ,SO.MPSTOK_KODE 
                ORDER BY TTBM.TPNRBM_TGL DESC, TTBM.TPNRBM_LASTUPDATE DESC) AS RNK
            FROM DET_TRANS_PENERIMAAN_BRG_MEDIS DTTBM
            INNER JOIN TRANS_PENERIMAAN_BRG_MEDIS TTBM ON TTBM.TPNRBM_ID = DTTBM.TR_PRM_BRG_MD_TPNRBM_ID AND TTBM.TPNRBM_ISBATAL = '0'
            -- INNER JOIN MST_PERIODE_STOCK_OPNAME SO ON LAST_DAY(SO.MPSTOK_TGL_AWAL)+1 > TTBM.TPNRBM_TGL
            WHERE DTTBM.DTPNRBM_ISBATAL = 0 
              AND TTBM.TPNRBM_TGL < TO_DATE('$tglAwal','DD-MM-YYYY')
          ) Y
          WHERE Y.RNK = 1
          GROUP BY DTPNRBM_HARGA_SATUAN,
              DTPNRBM_HARGA_PENERIMAAN,
              DTPNRBM_HARGA_SATUAN_SPK,
              MST_BARANG_MEDIS_MBMDS_KODE,
              TPNRBM_TGL,
              -- MPSTOK_KODE,
              RNK
          ORDER BY MST_BARANG_MEDIS_MBMDS_KODE,TPNRBM_TGL DESC
        ) PENERIMAAN ON PENERIMAAN.MST_BARANG_MEDIS_MBMDS_KODE = MST_BARANG_MEDIS.MBMDS_KODE 
          -- AND PENERIMAAN.MPSTOK_KODE = MST_PERIODE_STOCK_OPNAME.MPSTOK_KODE


        -- LEFT JOIN (
        --    SELECT 
        --       TRANS_PENERIMAAN_BRG_MEDIS.TPNRBM_ID,
        --       TRANS_PENERIMAAN_BRG_MEDIS.TPNRBM_TGL,
        --      DET_TRANS_PENERIMAAN_BRG_MEDIS.DTPNRBM_HARGA_SATUAN,
        --      DET_TRANS_PENERIMAAN_BRG_MEDIS.MST_BARANG_MEDIS_MBMDS_KODE
        --     ,row_number() over (PARTITION BY MST_BARANG_MEDIS_MBMDS_KODE ORDER BY TRANS_PENERIMAAN_BRG_MEDIS.TPNRBM_TGL DESC) RNUM
        --    FROM TRANS_PENERIMAAN_BRG_MEDIS 
        --   JOIN DET_TRANS_PENERIMAAN_BRG_MEDIS ON DET_TRANS_PENERIMAAN_BRG_MEDIS.TR_PRM_BRG_MD_TPNRBM_ID = TRANS_PENERIMAAN_BRG_MEDIS.TPNRBM_ID
        --   WHERE TRANS_PENERIMAAN_BRG_MEDIS.TPNRBM_TGL<= TO_DATE('$tglAwal','DD-MM-YYYY')
        --   ) HARGA_PENERIMAAN ON HARGA_PENERIMAAN.MST_BARANG_MEDIS_MBMDS_KODE = DET_TRANS_PERIODE_STOCK_OPNAME.MST_BR_MDS_MBMDS_KODE  AND HARGA_PENERIMAAN.TPNRBM_TGL < MST_PERIODE_STOCK_OPNAME.MPSTOK_TGL_AWAL
        --   AND (
        --    (HARGA_PENERIMAAN.RNUM = 1)
        --   )
        --  LEFT JOIN (
        --  SELECT 
        --   MST_BARANG_MEDIS_MBMDS_KODE
        --   ,MTRFBM_HDASAR
        --   ,MTRFBM_TGL_AWAL
        --   ,MTRFBM_TGL_AKHIR
        --   ,row_number() over (PARTITION BY MST_BARANG_MEDIS_MBMDS_KODE ORDER BY MTRFBM_TGL_AKHIR DESC) RNUM
        --  FROM MST_TARIF_BARANG_MEDIS
        --  WHERE MST_TARIF_BARANG_MEDIS.MTRFBM_TGL_AWAL<= TO_DATE('$tglAwal','DD-MM-YYYY')
        -- ) TA  ON TA.MST_BARANG_MEDIS_MBMDS_KODE = DET_TRANS_PERIODE_STOCK_OPNAME.MST_BR_MDS_MBMDS_KODE  
        -- AND (
        --  (MST_PERIODE_STOCK_OPNAME.MPSTOK_TGL_AKHIR >= TA.MTRFBM_TGL_AWAL AND MST_PERIODE_STOCK_OPNAME.MPSTOK_TGL_AKHIR <= NVL(TA.MTRFBM_TGL_AKHIR,MST_PERIODE_STOCK_OPNAME.MPSTOK_TGL_AKHIR+1))
        --  OR 
        --  (TA.RNUM = 1)
        -- )


        WHERE TO_CHAR(MST_PERIODE_STOCK_OPNAME.MPSTOK_TGL_AWAL,'DD-MM-YYYY') = '$tglAwal' AND TO_CHAR(MST_PERIODE_STOCK_OPNAME.MPSTOK_TGL_AKHIR,'DD-MM-YYYY') ='$tglAkhir'
        AND SET_GUDANG_BARANG_MEDIS.REF_PENYEDIA_BARANG_RPBRG_KODE='$kodePenyedia' 
        $filterGudang $filterKelompok
        ) DTPSO ON DTPSO.MST_BR_MDS_MBMDS_KODE = MST_BARANG_MEDIS.MBMDS_KODE
      WHERE 
        -- MST_BARANG_MEDIS.MBMDS_ISAKTIF = 1
        -- AND MST_BARANG_MEDIS.MBMDS_BRG_JADI = 1
        -- AND 
        (
          DTPSTOK_JML_OK > 0
          OR DTPSTOK_JML_REAL > 0
          OR DTPSTOK_JML_OK > 0
          OR DTPSTOK_JML_ED > 0
          OR DTPSTOK_JML_RUSAK > 0
          )
      GROUP BY DTPSO.SGBRGM_NAMA
        ,REF_KEL_BARANG_MEDIS.RKBRGM_KODE
        ,REF_KEL_BARANG_MEDIS.RKBRGM_NAMA
        ,DTPSO.TPSTOK_IS_VERIF 
        ,DTPSO.TPSTOK_TGL_VERIF
      ORDER BY DTPSO.SGBRGM_NAMA ASC";

      $hasil = $this->db->query($sql);

      return $hasil->result_array();

    }


    function get_laporan_stok_opname_export_detail($filter=array()){
      $tempTgl= explode("|", $filter['inputPeriodeStokOpname']);
      $tglAwal = $tempTgl[0];
      $tglAkhir = $tempTgl[1];
      // get periode stok opname sebelumnya
      $this->db->select("TO_CHAR(MPSTOK_TGL_AWAL, 'DD-MM-YYYY') AS TGL_AWAL_STOK", FALSE);
      $this->db->select("TO_CHAR(MPSTOK_TGL_AKHIR, 'DD-MM-YYYY') AS TGL_AKHIR_STOK", FALSE);
      $this->db->where("MPSTOK_TGL_AKHIR+1 = TO_DATE('$tglAwal','DD-MM-YYYY')", null, FALSE);
      $this->db->where("SET_GUDANG_SGBRGM_KODE = 'IFB'", null, FALSE);
      $this->db->where("MPSTOK_ISAKTIF = '1'", null, FALSE);
      $periode_stok_opname_sblm = $this->db->get('MST_PERIODE_STOCK_OPNAME')->row(0);
      if ($periode_stok_opname_sblm) {
        $sqlMutasiStok = "
          LEFT JOIN (
            SELECT 
              D1.MST_BR_MDS_MBMDS_KODE AS KODE_BARANG
              ,M1.SET_GUDANG_SGBRGM_KODE AS KODE_GUDANG
              ,DTPSTOK_JML_REAL - DTPSTOK_JML_ED - DTPSTOK_JML_RUSAK AS STOK_AWAL
              -- ,DTPSTOK_JML_OK
            FROM TRANS_PERIODE_STOCK_OPNAME T1
            INNER JOIN MST_PERIODE_STOCK_OPNAME M1 ON M1.MPSTOK_KODE = T1.REF_PER_STO_OPN_MPSTOK_KODE
            INNER JOIN DET_TRANS_PERIODE_STOCK_OPNAME D1 ON T1.TPSTOK_KODE = D1.MST_PR_STCK_OP_TPSTOK_KD
            WHERE M1.MPSTOK_TGL_AWAL = TO_DATE('$periode_stok_opname_sblm->TGL_AWAL_STOK','DD-MM-YYYY')
              AND M1.MPSTOK_TGL_AKHIR = TO_DATE('$periode_stok_opname_sblm->TGL_AKHIR_STOK','DD-MM-YYYY')
          ) DTPSO_SBLM ON DTPSO_SBLM.KODE_BARANG = MST_BARANG_MEDIS.MBMDS_KODE AND DTPSO_SBLM.KODE_GUDANG = SET_GUDANG_BARANG_MEDIS.SGBRGM_KODE

          LEFT JOIN (
            SELECT SUM(NVL(DTAMBM.DTAMBM_JML, 0) * (
               CASE RJTF.RJTFAR_JENIS
                WHEN 'K'
                 THEN - 1
                WHEN 'D'
                 THEN 1
                ELSE 0
                END
               )) AS TRANS_STOK
             ,TAMBM.MST_UN_INSSMB_MINS_KD AS KODE_UNIT_GUDANG
             ,DTAMBM.MST_BR_MD_MBMDS_KODE AS KODE_BARANG
            FROM DET_TRANS_ALL_MUTASI_BRG_MEDIS DTAMBM
            INNER JOIN TRANS_ALL_MUTASI_BARANG_MEDIS TAMBM ON tambm.TAMBM_ID = DTAMBM.TR_AL_MTS_BR_MDS_TMBM_ID
             AND NVL(TAMBM.TAMBM_ISBATAL, 0) = 0
            INNER JOIN REF_JENIS_TRANS_FARMASI RJTF ON RJTF.RJTFAR_KODE = TAMBM.RF_JNS_TR_FRM_RJTFAR_KD
            WHERE NVL(DTAMBM.DTAMBM_ISBATAL, 0) = 0
             AND (
              TAMBM.TAMBM_TGL_TRANS >= TO_DATE('$periode_stok_opname_sblm->TGL_AWAL_STOK', 'DD-MM-YYYY')
               AND TAMBM.TAMBM_TGL_TRANS < TO_DATE('$tglAwal', 'DD-MM-YYYY')
              )
            GROUP BY DTAMBM.MST_BR_MD_MBMDS_KODE
             ,TAMBM.MST_UN_INSSMB_MINS_KD
          ) MUTASI ON MUTASI.KODE_BARANG = MST_BARANG_MEDIS.MBMDS_KODE AND SET_GUDANG_BARANG_MEDIS.MST_UNIT_INSTALASI_MINS_KODE = MUTASI.KODE_UNIT_GUDANG
        ";
      } else {
        $sqlMutasiStok = "
          LEFT JOIN (
            SELECT 
              D1.MST_BR_MDS_MBMDS_KODE AS KODE_BARANG
              ,M1.SET_GUDANG_SGBRGM_KODE AS KODE_GUDANG
              ,0 AS STOK_AWAL
              -- ,DTPSTOK_JML_OK
            FROM TRANS_PERIODE_STOCK_OPNAME T1
            INNER JOIN MST_PERIODE_STOCK_OPNAME M1 ON M1.MPSTOK_KODE = T1.REF_PER_STO_OPN_MPSTOK_KODE
            INNER JOIN DET_TRANS_PERIODE_STOCK_OPNAME D1 ON T1.TPSTOK_KODE = D1.MST_PR_STCK_OP_TPSTOK_KD
            WHERE M1.MPSTOK_TGL_AWAL = TO_DATE('$tglAwal','DD-MM-YYYY')
          ) DTPSO_SBLM ON DTPSO_SBLM.KODE_BARANG = MST_BARANG_MEDIS.MBMDS_KODE AND DTPSO_SBLM.KODE_GUDANG = SET_GUDANG_BARANG_MEDIS.SGBRGM_KODE
          LEFT JOIN (
            SELECT SUM(NVL(DTAMBM.DTAMBM_JML, 0) * (
               CASE RJTF.RJTFAR_JENIS
                WHEN 'K'
                 THEN - 1
                WHEN 'D'
                 THEN 1
                ELSE 0
                END
               )) AS TRANS_STOK
             ,TAMBM.MST_UN_INSSMB_MINS_KD AS KODE_UNIT_GUDANG
             ,DTAMBM.MST_BR_MD_MBMDS_KODE AS KODE_BARANG
            FROM DET_TRANS_ALL_MUTASI_BRG_MEDIS DTAMBM
            INNER JOIN TRANS_ALL_MUTASI_BARANG_MEDIS TAMBM ON tambm.TAMBM_ID = DTAMBM.TR_AL_MTS_BR_MDS_TMBM_ID
             AND NVL(TAMBM.TAMBM_ISBATAL, 0) = 0
            INNER JOIN REF_JENIS_TRANS_FARMASI RJTF ON RJTF.RJTFAR_KODE = TAMBM.RF_JNS_TR_FRM_RJTFAR_KD
            WHERE NVL(DTAMBM.DTAMBM_ISBATAL, 0) = 0
              AND TAMBM.TAMBM_TGL_TRANS < TO_DATE('$tglAwal', 'DD-MM-YYYY')
            GROUP BY DTAMBM.MST_BR_MD_MBMDS_KODE
             ,TAMBM.MST_UN_INSSMB_MINS_KD
          ) MUTASI ON MUTASI.KODE_BARANG = MST_BARANG_MEDIS.MBMDS_KODE AND SET_GUDANG_BARANG_MEDIS.MST_UNIT_INSTALASI_MINS_KODE = MUTASI.KODE_UNIT_GUDANG
        ";
      }

      $kodePenyedia = $filter['kode_penyedia'];
      $filterGudang="";
      $filterKelompok="";
      if($filter['input_gudang_id']!=="semua"){
        $filterGudang = " AND SET_GUDANG_BARANG_MEDIS.MST_UNIT_INSTALASI_MINS_KODE = '".$filter['input_gudang_id']."'";
      }
      if(isset($filter['kelompokbarang'])){
        $filterKelompok = " AND REF_KEL_BARANG_MEDIS.RKBRGM_KODE = '".$filter['kelompokbarang']."'";
      }



      $sql ="
      SELECT 
        SET_GUDANG_BARANG_MEDIS.SGBRGM_NAMA SATELITE
        ,MST_BARANG_MEDIS.MBMDS_KODE
        ,MST_BARANG_MEDIS.MBMDS_NAMA_DAGANG
        ,REF_SATUAN_BARANG.RSBRG_NAMA NAMA_SATUAN
        ,REF_KEL_BARANG_MEDIS.RKBRGM_KODE KODE_KELOMPOK
        ,(CASE WHEN MST_BARANG_MEDIS.MBMDS_JENIS_BRG_MEDIS_SIMAK=1 THEN 'PADAT'
          WHEN MST_BARANG_MEDIS.MBMDS_JENIS_BRG_MEDIS_SIMAK=2 THEN 'CAIR'
          WHEN MST_BARANG_MEDIS.MBMDS_JENIS_BRG_MEDIS_SIMAK=3 THEN 'LAINNYA'
         END) AS  STATUS_SIMAK
        ,UPPER(REF_KEL_BARANG_MEDIS.RKBRGM_NAMA) AS KELOMPOK_BARANG
        --,TO_CHAR((MTBM.HARGA_DASAR), 'fm999999999999999990.00') HARGA_DASAR
         ,TO_CHAR(NVL(DTPSO.MTRFBM_HDASAR  ,0), 'fm999999999999999990.00')  AS HARGA_DASAR
        ,TO_CHAR(NVL(ROUND(DTPSO.DTPSTOK_JML_REAL,2), 0), 'fm999999999999999990.00') AS JUMLAH_REAL
        ,TO_CHAR((NVL(ROUND(DTPSO.DTPSTOK_JML_REAL,2), 0) * (NVL(DTPSO.MTRFBM_HDASAR  ,0))), 'fm999999999999999990.00') HARGA_BARANG_REAL
        ,TO_CHAR(NVL(ROUND(DTPSO.DTPSTOK_JML_ED,2), 0), 'fm999999999999999990.00') AS JUMLAH_ED
        ,TO_CHAR((NVL(ROUND(DTPSO.DTPSTOK_JML_ED,2), 0) * (NVL(DTPSO.MTRFBM_HDASAR  ,0))), 'fm999999999999999990.00') HARGA_BARANG_ED
        ,TO_CHAR((NVL(ROUND(DTPSO.DTPSTOK_JML_RUSAK,2), 0)), 'fm999999999999999990.00') AS JUMLAH_RUSAK
        ,TO_CHAR(((NVL(ROUND(DTPSO.DTPSTOK_JML_RUSAK,2), 0)) * (NVL(DTPSO.MTRFBM_HDASAR  ,0))), 'fm999999999999999990.00') HARGA_BARANG_RUSAK
        ,TO_CHAR(((NVL(ROUND(DTPSO.DTPSTOK_JML_REAL,2), 0))) - ((NVL(ROUND(DTPSO.DTPSTOK_JML_RUSAK,2), 0))) - ((NVL(ROUND(DTPSO.DTPSTOK_JML_ED,2), 0))), 'fm999999999999999990.00') AS STOK_BAIK
        ,TO_CHAR(((NVL(ROUND(DTPSO.DTPSTOK_JML_REAL,2), 0)) * (NVL(DTPSO.MTRFBM_HDASAR  ,0))) - ((NVL(ROUND(DTPSO.DTPSTOK_JML_RUSAK,2), 0)) * (NVL(DTPSO.MTRFBM_HDASAR  ,0))) - ((NVL(ROUND(DTPSO.DTPSTOK_JML_ED,2), 0)) * (NVL(DTPSO.MTRFBM_HDASAR  ,0))), 'fm999999999999999990.00') AS REALRUSAK
        ,TO_CHAR(NVL(DTPSO_SBLM.STOK_AWAL, 0) + NVL(MUTASI.TRANS_STOK, 0), 'fm999999999999999990.00') AS SISA_STOK
        ,MST_BARANG.MB_KODE_OBAT AS KODE_OBAT,
        MST_SUB2_KEL_BRG_MSSKB_KODE || MB_KODE_SIMAK || ' ' AS KODE_SIMAK,
        MST_BARANG.MB_NAMA AS NAMA_BARANG_SIMAK,
        MST_GOLONGAN_BARANG.MGB_NAMA AS GOLONGAN_SIMAK,
        MST_BIDANG_BARANG.MBB_NAMA AS NAMA_BIDANG_SIMAK,
        MST_KELOMPOK_BARANG.MKB_NAMA AS KELOMPOK_SIMAK,
        MST_SUB_KELOMPOK_BARANG.MSKB_NAMA AS SUB_KELOMPOK_SIMAK,
        MST_SUB_SUB_KELOMPOK_BARANG.MSSKB_NAMA AS SUB_SUB_KELOMPOK_SIMAK,
        REF_SATUAN_BARANG.RSBRG_NAMA AS SATUAN_BARANG_SIMAK,
        MST_GRUP_PERSEDIAAN.MGP_NAMA AS GROUP_PERSEDIAAN_SIMAK
      FROM MST_BARANG_MEDIS
      CROSS JOIN SET_GUDANG_BARANG_MEDIS 
      INNER JOIN REF_KEL_BARANG_MEDIS ON REF_KEL_BARANG_MEDIS.RKBRGM_KODE = MST_BARANG_MEDIS.REF_KEL_BRNG_MDS_RKBRGM_KODE
      LEFT JOIN REF_SATUAN_BARANG ON MST_BARANG_MEDIS.REF_SATUAN_BARANG_RSBRG_KODE = REF_SATUAN_BARANG.RSBRG_KODE
      LEFT JOIN MST_BARANG_MEDIS_PABRIK ON MST_BARANG_MEDIS_PABRIK.MST_BARANG_MEDIS_MBMDS_KODE = MST_BARANG_MEDIS.MBMDS_KODE
      LEFT JOIN MST_PABRIK ON MST_BARANG_MEDIS_PABRIK.MST_PABRIK_MPBRK_KODE = MST_PABRIK.MPBRK_KODE
      LEFT JOIN (
        SELECT 
              SGBRGM_NAMA,
              SGBRGM_KODE,
              -- // diubah oleh nanda menyesuaikan mutasi persediaan
              ROUND(
                (
                  CASE 
                    WHEN NVL(PENERIMAAN.RPH_SAT_SPK,0) > 0 AND MST_BARANG_MEDIS.MBMDS_IS_RISK_SHARING = 0 THEN PENERIMAAN.RPH_SAT_SPK 
                    WHEN NVL(PENERIMAAN.HARGA_ASET,0) > 0 THEN PENERIMAAN.HARGA_ASET 
                    WHEN NVL(PENERIMAAN.HARGA,0) > 0 THEN PENERIMAAN.HARGA 
                    WHEN NVL(MTBM.MTRFBM_HARGA_ASET,0) > 0 THEN MTBM.MTRFBM_HARGA_ASET 
                    ELSE COALESCE(MTBM.MTRFBM_HDASAR,MTBM_AKTIF.MTRFBM_HDASAR) 
                  END
                )
              , 0) AS MTRFBM_HDASAR,
              DTPSTOK_JML_REAL,
              DTPSTOK_JML_ED,
              DTPSTOK_JML_RUSAK,
              MST_BR_MDS_MBMDS_KODE,
              DTPSTOK_JML_OK
        FROM TRANS_PERIODE_STOCK_OPNAME
        INNER JOIN MST_PERIODE_STOCK_OPNAME ON MST_PERIODE_STOCK_OPNAME.MPSTOK_KODE = TRANS_PERIODE_STOCK_OPNAME.REF_PER_STO_OPN_MPSTOK_KODE
        INNER JOIN DET_TRANS_PERIODE_STOCK_OPNAME ON TRANS_PERIODE_STOCK_OPNAME.TPSTOK_KODE = DET_TRANS_PERIODE_STOCK_OPNAME.MST_PR_STCK_OP_TPSTOK_KD
        --AND TRANS_PERIODE_STOCK_OPNAME.REF_PER_STO_OPN_MPSTOK_KODE = 'IDG3112201331122013'
        INNER JOIN MST_PERIODE_STOCK_OPNAME ON MST_PERIODE_STOCK_OPNAME.MPSTOK_KODE = TRANS_PERIODE_STOCK_OPNAME.REF_PER_STO_OPN_MPSTOK_KODE
        INNER JOIN SET_GUDANG_BARANG_MEDIS ON SET_GUDANG_BARANG_MEDIS.SGBRGM_KODE = MST_PERIODE_STOCK_OPNAME.SET_GUDANG_SGBRGM_KODE
        INNER JOIN MST_BARANG_MEDIS ON MST_BARANG_MEDIS.MBMDS_KODE = DET_TRANS_PERIODE_STOCK_OPNAME.MST_BR_MDS_MBMDS_KODE
        LEFT JOIN REF_KEL_BARANG_MEDIS ON REF_KEL_BARANG_MEDIS.RKBRGM_KODE = MST_BARANG_MEDIS.REF_KEL_BRNG_MDS_RKBRGM_KODE
        LEFT JOIN MST_TARIF_BARANG_MEDIS MTBM ON MTBM.MST_BARANG_MEDIS_MBMDS_KODE = MST_BARANG_MEDIS.MBMDS_KODE 
          AND MST_PERIODE_STOCK_OPNAME.MPSTOK_TGL_AWAL-1 >= MTBM.MTRFBM_TGL_AWAL 
          AND MST_PERIODE_STOCK_OPNAME.MPSTOK_TGL_AWAL-1 < NVL(MTBM.MTRFBM_TGL_AKHIR+1,MST_PERIODE_STOCK_OPNAME.MPSTOK_TGL_AWAL-1) 
        LEFT JOIN (
            SELECT * FROM (
            SELECT 
              MST_BARANG_MEDIS_MBMDS_KODE
              ,MTRFBM_HDASAR
              ,RANK() OVER (PARTITION BY MST_BARANG_MEDIS_MBMDS_KODE ORDER BY MTRFBM_TGL_AWAL DESC) AS RNK
            FROM MST_TARIF_BARANG_MEDIS WHERE MTRFBM_ISAKTIF = 1
            ORDER BY MST_BARANG_MEDIS_MBMDS_KODE
            ) WHERE RNK = 1
        ) MTBM_AKTIF ON MTBM_AKTIF.MST_BARANG_MEDIS_MBMDS_KODE = MST_BARANG_MEDIS.MBMDS_KODE
        LEFT JOIN (
          SELECT 
              DTPNRBM_HARGA_SATUAN AS HARGA,
              DTPNRBM_HARGA_PENERIMAAN AS HARGA_ASET,
              DTPNRBM_HARGA_SATUAN_SPK AS RPH_SAT_SPK,
              MST_BARANG_MEDIS_MBMDS_KODE,
              TPNRBM_TGL,
              -- MPSTOK_KODE,
              -- TO_CHAR(TPNRBM_TGL,'YYYY-MM') AS THN_BLN,
              RNK
          FROM (
            SELECT 
              DTTBM.DTPNRBM_HARGA_SATUAN,
              DTTBM.DTPNRBM_HARGA_PENERIMAAN,
              DTTBM.DTPNRBM_HARGA_SATUAN_SPK,
              DTTBM.MST_BARANG_MEDIS_MBMDS_KODE,
              TTBM.TPNRBM_TGL,
              -- SO.MPSTOK_KODE,
              ROW_NUMBER() OVER (PARTITION BY DTTBM.MST_BARANG_MEDIS_MBMDS_KODE
                -- ,SO.MPSTOK_KODE 
                ORDER BY TTBM.TPNRBM_TGL DESC, TTBM.TPNRBM_LASTUPDATE DESC) AS RNK
            FROM DET_TRANS_PENERIMAAN_BRG_MEDIS DTTBM
            INNER JOIN TRANS_PENERIMAAN_BRG_MEDIS TTBM ON TTBM.TPNRBM_ID = DTTBM.TR_PRM_BRG_MD_TPNRBM_ID AND NVL(TTBM.TPNRBM_ISBATAL,'0') = '0'
            -- INNER JOIN MST_PERIODE_STOCK_OPNAME SO ON LAST_DAY(SO.MPSTOK_TGL_AWAL)+1 > TTBM.TPNRBM_TGL
            WHERE NVL(DTTBM.DTPNRBM_ISBATAL,0) = 0 
              AND TTBM.TPNRBM_TGL < TO_DATE('$tglAwal','DD-MM-YYYY')
          ) Y
          WHERE Y.RNK = 1
          GROUP BY DTPNRBM_HARGA_SATUAN,
              DTPNRBM_HARGA_PENERIMAAN,
              DTPNRBM_HARGA_SATUAN_SPK,
              MST_BARANG_MEDIS_MBMDS_KODE,
              TPNRBM_TGL,
              -- MPSTOK_KODE,
              RNK
          ORDER BY MST_BARANG_MEDIS_MBMDS_KODE,TPNRBM_TGL DESC
        ) PENERIMAAN ON PENERIMAAN.MST_BARANG_MEDIS_MBMDS_KODE = MST_BARANG_MEDIS.MBMDS_KODE 
          -- AND PENERIMAAN.MPSTOK_KODE = MST_PERIODE_STOCK_OPNAME.MPSTOK_KODE

        WHERE TO_CHAR(MST_PERIODE_STOCK_OPNAME.MPSTOK_TGL_AWAL,'DD-MM-YYYY') = '$tglAwal' AND TO_CHAR(MST_PERIODE_STOCK_OPNAME.MPSTOK_TGL_AKHIR,'DD-MM-YYYY') ='$tglAkhir'
        AND SET_GUDANG_BARANG_MEDIS.REF_PENYEDIA_BARANG_RPBRG_KODE='$kodePenyedia' 
        $filterGudang $filterKelompok
        ) DTPSO ON DTPSO.MST_BR_MDS_MBMDS_KODE = MST_BARANG_MEDIS.MBMDS_KODE AND DTPSO.SGBRGM_KODE = SET_GUDANG_BARANG_MEDIS.SGBRGM_KODE

      LEFT JOIN MST_BARANG ON MST_BARANG.MB_KODE_OBAT = MST_BARANG_MEDIS.MBMDS_KODE

      $sqlMutasiStok

      LEFT JOIN MST_GOLONGAN_BARANG ON MST_GOLONGAN_BARANG.MGB_KODE = MST_BARANG.MST_GOL_BRG_MGB_KODE
      LEFT JOIN MST_BIDANG_BARANG ON MST_BIDANG_BARANG.MBB_KODE_SIMAK = MST_BARANG.MST_BID_BRG_MBB_KODE AND MST_BIDANG_BARANG.MBB_MGB_KODE_SIMAK = MST_GOLONGAN_BARANG.MGB_KODE
      LEFT JOIN MST_KELOMPOK_BARANG ON MST_KELOMPOK_BARANG.MKB_KODE_SIMAK = MST_BARANG.MST_KEL_BRG_MKB_KODE
      AND MST_KELOMPOK_BARANG.MKB_MBB_KODE_SIMAK = MST_BIDANG_BARANG.MBB_KODE_SIMAK AND MST_KELOMPOK_BARANG.MKB_MGB_KODE_SIMAK = MST_GOLONGAN_BARANG.MGB_KODE
      LEFT JOIN MST_SUB_KELOMPOK_BARANG 
      ON MST_SUB_KELOMPOK_BARANG.MSKB_KODE_SIMAK = MST_BARANG.MST_SUB_KEL_BRG_MSSKB_KODE 
      AND MST_SUB_KELOMPOK_BARANG.MSKB_MKB_KODE_SIMAK = MST_KELOMPOK_BARANG.MKB_KODE_SIMAK
      AND MST_SUB_KELOMPOK_BARANG.MSKB_MBB_KODE_SIMAK =MST_BIDANG_BARANG.MBB_KODE_SIMAK
      AND MST_SUB_KELOMPOK_BARANG.MSKB_MGB_KODE_SIMAK = MST_GOLONGAN_BARANG.MGB_KODE
      LEFT JOIN MST_SUB_SUB_KELOMPOK_BARANG ON MST_BARANG.MST_SUB2_KEL_BRG_MSSKB_KODE = MST_SUB_SUB_KELOMPOK_BARANG.MSSKB_KODE
      LEFT JOIN REF_SATUAN_BARANG ON REF_SATUAN_BARANG.RSBRG_KODE = MST_BARANG.REF_SATUAN_BRG_RSBRG_KODE
      LEFT JOIN MST_GRUP_PERSEDIAAN ON MST_GRUP_PERSEDIAAN.MGP_KODE = MST_BARANG.MST_GRUP_SEDIA_MGP_KODE

      WHERE 
        -- MST_BARANG_MEDIS.MBMDS_ISAKTIF = 1
        -- AND MST_BARANG_MEDIS.MBMDS_BRG_JADI = 1
        -- AND 
        (
          DTPSTOK_JML_OK > 0
          OR DTPSTOK_JML_REAL > 0
          OR DTPSTOK_JML_OK > 0
          OR DTPSTOK_JML_ED > 0
          OR DTPSTOK_JML_RUSAK > 0
          OR (NVL(DTPSO_SBLM.STOK_AWAL, 0) + NVL(MUTASI.TRANS_STOK, 0) > 0)
          )
        AND SET_GUDANG_BARANG_MEDIS.REF_PENYEDIA_BARANG_RPBRG_KODE = '$kodePenyedia' 
        AND SET_GUDANG_BARANG_MEDIS.SGBRGM_ISAKTIF = '1' 
        $filterGudang $filterKelompok
      ORDER BY SET_GUDANG_BARANG_MEDIS.SGBRGM_NAMA ASC, MST_BARANG_MEDIS.MBMDS_NAMA_DAGANG";
      
      $hasil = $this->db->query($sql);

      return $hasil->result_array();

    }

    public function update_verifikasi_stok_opname($dataUser,$dataInput){
      
      $TPSTOK_USER_VERIF = $dataUser[1];
      $TPSTOK_IS_VERIF = !empty($dataInput['closed'])?0:1;
      $REF_PER_STO_OPN_MPSTOK_KODE = $dataInput['periode_stok_opname'];
      $result = 0;

      if($REF_PER_STO_OPN_MPSTOK_KODE && $TPSTOK_USER_VERIF){
        $this->db->set('TPSTOK_IS_VERIF', $TPSTOK_IS_VERIF); 
        $this->db->set('TPSTOK_USER_VERIF', $TPSTOK_USER_VERIF); 
        
        if($TPSTOK_IS_VERIF==0){
          $this->db->set('TPSTOK_TGL_VERIF', NULL);   
        }else{
          $this->db->set('TPSTOK_TGL_VERIF', "SYSDATE",FALSE);   
        }
        
        $this->db->WHERE('REF_PER_STO_OPN_MPSTOK_KODE', $REF_PER_STO_OPN_MPSTOK_KODE);
        $result = $this->db->update('TRANS_PERIODE_STOCK_OPNAME');
        
      }

      return $result;


    }

    public function saveStokOpnameWithDetailImport($data_form,$data_stok_opname,$params){

        $periode_stok_opname = $data_form['periode_stok_opname']?$data_form['periode_stok_opname']:'';

        if(!$periode_stok_opname){
            return false;
        }

        $user_id = $this->session->userdata('userid') ;
            $params['dataTranStok'] = array(
               'TPSTOK_KODE' => $data_form['hidden_trans'],
               'REF_PER_STO_OPN_MPSTOK_KODE' => $periode_stok_opname,
               'TPSTOK_IS_VERIF' => 0,
               'TPSTOK_USER_VERIF' => null,
               'TPSTOK_TGL_VERIF' => null,
               'TPSTOK_NAMA_VERIF' => null,
               'TPSTOK_ISAKTIF' => 1,
               'TPSTOK_LASTUPDATE' => 'SYSDATE',
               'TPSTOK_USERUPDATE' => $user_id,
               'TR_OPCLOSE_SHIFT_TTOCKRS_ID' => NULL
            );

        foreach ($data_stok_opname as $key => $value) {
            if(empty($value['DTPSTOK_KODE']) &&  $value['DTPSTOK_JML_REAL'] ){
                $params['detailStok'][] = array(
                   'DTPSTOK_KODE' => 'SC_DET_TRANS_PERIODE_STOCK_O.NEXTVAL',
                   'MST_PR_STCK_OP_TPSTOK_KD' => '',
                   'MST_BR_MDS_MBMDS_KODE' => $value['MBMDS_KODE'],
                   'DTPSTOK_JML_OK' => $value['DTPSTOK_JML_OK'] ?number_format($value['DTPSTOK_JML_OK'],2,',',''):0,
                   'DTPSTOK_JML_RUSAK' => $value['DTPSTOK_JML_RUSAK'] ? $value['DTPSTOK_JML_RUSAK'] : 0,
                   'DTPSTOK_JML_HILANG' =>  0,
                   'DTPSTOK_JML_ED' =>  $value['DTPSTOK_JML_ED'] ? number_format($value['DTPSTOK_JML_ED'],2,',','') :0,
                   'DTPSTOK_LASTUPDATE' => 'SYSDATE',
                   'DTPSTOK_USERUPDATE' => $user_id,
                   'DTPSTOK_JML_AWAL' => 0,
                   'DTPSTOK_JML_REAL' =>  $value['DTPSTOK_JML_REAL'] ?number_format( $value['DTPSTOK_JML_REAL'],2,',','') :0,
                   'DTPSTOK_TGL_STOCK_OPN' => null
                );

                $jumlah_stok_update =  $value['DTPSTOK_JML_OK'] ? $value['DTPSTOK_JML_OK'] : 0;

                $params['dataStok'][] = array(
                    'MST_UNIT_INST_MINS_KODE' => $data_form['kode_instalasi_kode'],
                    'MST_BR_MEDIS_MBMDS_KODE' => $value['MBMDS_KODE'],
                    'MSTOKGM_MINSTOK' => null,
                    'MSTOKBM_JUMLAH' => $jumlah_stok_update ? number_format( $jumlah_stok_update,2,',','') :0,
                    'MSTOKGM_MAXSTOK' => null,
                    'MST_PR_STCK_OPN_MPSTOK_KD' => null,
                    'MSTOKBM_JML_STOCK' =>  $jumlah_stok_update ? number_format( $jumlah_stok_update,2,',','') :0,
                    'MSTOKBM_USERUPDATE' => $user_id,
                    'MSTOKBM_JUMLAH_PESAN' => null
                );

            }else if(isset($value['EDITED']) && $value['EDITED']==1 && $value['DTPSTOK_KODE']){

                 $params['detailStok'][] = array(
                   'DTPSTOK_KODE' => 'SC_DET_TRANS_PERIODE_STOCK_O.NEXTVAL',
                   'MST_PR_STCK_OP_TPSTOK_KD' => '',
                   'MST_BR_MDS_MBMDS_KODE' => $value['MBMDS_KODE'],
                   'DTPSTOK_JML_OK' => $value['DTPSTOK_JML_OK'] ? number_format($value['DTPSTOK_JML_OK'],2,',','') :0,
                   'DTPSTOK_JML_RUSAK' => $value['DTPSTOK_JML_RUSAK'] ? number_format($value['DTPSTOK_JML_RUSAK'],2,',','')  : 0,
                   'DTPSTOK_JML_HILANG' =>  0,
                   'DTPSTOK_JML_ED' =>  $value['DTPSTOK_JML_ED'] ? number_format($value['DTPSTOK_JML_ED'],2,',','') :0,
                   'DTPSTOK_LASTUPDATE' => 'SYSDATE',
                   'DTPSTOK_USERUPDATE' => $user_id,
                   'DTPSTOK_JML_AWAL' => 0,
                   'DTPSTOK_JML_REAL' =>   $value['DTPSTOK_JML_REAL'] ? number_format($value['DTPSTOK_JML_REAL'],2,',','') :0,
                   'DTPSTOK_TGL_STOCK_OPN' => null
                );

                $jumlah_stok_update =  $value['DTPSTOK_JML_OK'] ? $value['DTPSTOK_JML_OK'] : 0;

                $params['dataStok'][] = array(
                    'MST_UNIT_INST_MINS_KODE' => $data_form['kode_instalasi_kode'],
                    'MST_BR_MEDIS_MBMDS_KODE' => $value['MBMDS_KODE'],
                    'MSTOKGM_MINSTOK' => null,
                    'MSTOKBM_JUMLAH' =>  $jumlah_stok_update ? number_format( $jumlah_stok_update,2,',','') :0,
                    'MSTOKGM_MAXSTOK' => null,
                    'MST_PR_STCK_OPN_MPSTOK_KD' => null,
                    'MSTOKBM_JML_STOCK' =>  $jumlah_stok_update ? number_format( $jumlah_stok_update,2,',','') :0,
                    'MSTOKBM_USERUPDATE' => $user_id,
                    'MSTOKBM_JUMLAH_PESAN' => null
                );
            }
                    
        }
        

        //echo "<pre>";print_r($params);  echo "<pre>";die;
        $outputXML = $this->arrayToXML($params);
        $return_data = $this->ora_call_procedure_xml('PACK_IMPORT_ST_OP.SIMPAN_OPNAME', $outputXML, array('idSuccess','idTransaksi'));
        return $return_data;

        // $return_data = $this->ora_call_procedure_xml('PACK_STOK_OPNAME.SIMPAN_OPNAME', $outputXML, array('idTransaksi'));
        // return $return_data['idTransaksi'];
        
        // $outputXML = $this->arrayToXML($params);
      
        // return $return_data['idSuccess']; 
    }

     public function saveManualStokOpnameWithDetail($data_form,$params){

        $periode_stok_opname = $data_form['periode_stok_opname']?$data_form['periode_stok_opname']:'';

        if(!$periode_stok_opname){
            return false;
        }

        $user_id = $this->session->userdata('userid') ;
        $params['dataTranStok'] = array(
           'TPSTOK_KODE' => $data_form['hidden_trans'],
           'REF_PER_STO_OPN_MPSTOK_KODE' => $periode_stok_opname,
           'TPSTOK_IS_VERIF' => 0,
           'TPSTOK_USER_VERIF' => null,
           'TPSTOK_TGL_VERIF' => null,
           'TPSTOK_NAMA_VERIF' => null,
           'TPSTOK_ISAKTIF' => 1,
           'TPSTOK_LASTUPDATE' => 'SYSDATE',
           'TPSTOK_USERUPDATE' => $user_id,
           'TR_OPCLOSE_SHIFT_TTOCKRS_ID' => NULL
        );

        // Simpan no batch baru di master
        if (!empty($params['mstNoBatch'])) {
            $this->load->model('master/mst_farmasi_model');
            $simpanMasterNoBatch = $this->mst_farmasi_model->simpanMasterNoBatch($params['mstNoBatch']);
        }
        //echo "<pre>";print_r($params);  echo "<pre>";die;
        $outputXML = $this->arrayToXML($params);
        $return_data = $this->ora_call_procedure_xml('PACK_IMPORT_ST_OP.SIMPAN_MANUAL_OPNAME', $outputXML, array('idSuccess','idTransaksi'));
        return $return_data;
    }

    public function saveDetailImport($params){
      $outputXML = $this->arrayToXML($params);
      $return_data = $this->ora_call_procedure_xml('PACK_IMPORT_ST_OP.SIMPAN_OPNAME', $outputXML, array('idSuccess'));
      return $return_data['idSuccess']; 
    }

    public function getHistoryImportBarcode($TRANS_ID_PERIODE_STOK_OPNAME){
      /* history import stok opname group by filename*/
      $resultnil=array();
      $wherePeriode = "";
      if($TRANS_ID_PERIODE_STOK_OPNAME){
        //$wherePeriode = "WHERE MST_PEGAWAI.MPG_KODE =$MPG_KODE AND SET_GUDANG_BARANG_MEDIS.MST_UNIT_INSTALASI_MINS_KODE='$MINS_KODE'";
        $wherePeriode = "WHERE TIDSO_NAMA_FILE IS NOT NULL AND TRANS_IMPOR_DATA_STOCK_OPNAME.TR_PER_SO_TPSTOK_KODE='$TRANS_ID_PERIODE_STOK_OPNAME'";
      
        $sql = "
            SELECT 
              TIDSO_ID_USER,
              TIDSO_NAMA_FILE,
              MST_PEGAWAI.MPG_NAMA USERSCAN,
              NVL(USERIMPORT.MPG_NAMA,MST_USER.MU_USERNAME || ' ('|| TRANS_IMPOR_DATA_STOCK_OPNAME.TIDSO_USERINSERT || ')') USERIMPORT,
              MST_PERIODE_STOCK_OPNAME.MPSTOK_NAMA_PERIOD,
              MST_PERIODE_STOCK_OPNAME.SET_GUDANG_SGBRGM_KODE,
              SET_GUDANG_BARANG_MEDIS.SGBRGM_NAMA,
              TO_CHAR(MST_PERIODE_STOCK_OPNAME.MPSTOK_TGL_AWAL,'DD/MM/YYYY') AS MPSTOK_TGL_AWAL,
              TO_CHAR(MST_PERIODE_STOCK_OPNAME.MPSTOK_TGL_AKHIR,'DD/MM/YYYY') AS MPSTOK_TGL_AKHIR
            FROM 
              TRANS_IMPOR_DATA_STOCK_OPNAME 
              LEFT JOIN TRANS_PERIODE_STOCK_OPNAME ON TRANS_PERIODE_STOCK_OPNAME.TPSTOK_KODE = TRANS_IMPOR_DATA_STOCK_OPNAME.TR_PER_SO_TPSTOK_KODE
              JOIN MST_PERIODE_STOCK_OPNAME ON MST_PERIODE_STOCK_OPNAME.MPSTOK_KODE = TRANS_PERIODE_STOCK_OPNAME.REF_PER_STO_OPN_MPSTOK_KODE
              JOIN SET_GUDANG_BARANG_MEDIS ON SET_GUDANG_BARANG_MEDIS.SGBRGM_KODE = MST_PERIODE_STOCK_OPNAME.SET_GUDANG_SGBRGM_KODE
              JOIN MST_PEGAWAI ON MST_PEGAWAI.MPG_KODE = TRANS_IMPOR_DATA_STOCK_OPNAME.MST_PEGAWAI_MPG_KODE
              JOIN MST_USER ON MST_USER.MU_USERID = TRANS_IMPOR_DATA_STOCK_OPNAME.TIDSO_USERINSERT
              LEFT JOIN MST_PEGAWAI USERIMPORT ON USERIMPORT.MPG_KODE =MST_USER.MST_PEG_MPG_KODE
            $wherePeriode
            GROUP BY 
              TIDSO_ID_USER,
              TIDSO_NAMA_FILE,
              MST_PEGAWAI.MPG_NAMA,
              USERIMPORT.MPG_NAMA,
              TRANS_IMPOR_DATA_STOCK_OPNAME.TIDSO_USERINSERT,
              MST_USER.MU_USERNAME,
              MST_PERIODE_STOCK_OPNAME.MPSTOK_NAMA_PERIOD,
              MST_PERIODE_STOCK_OPNAME.MPSTOK_TGL_AWAL,
              MST_PERIODE_STOCK_OPNAME.MPSTOK_TGL_AKHIR,
              MST_PERIODE_STOCK_OPNAME.SET_GUDANG_SGBRGM_KODE,
              SET_GUDANG_BARANG_MEDIS.SGBRGM_NAMA
              ";

        $resultQuery = $this->db->query($sql);
        return $resultQuery->result_array();
      }else{
        return $resultnil;
      }
    }

    public function getAllHistoryByFilename($byfilename=""){
      $whereByFilename ="";
      if($byfilename){
        $whereByFilename =" WHERE TIDSO_NAMA_FILE='$byfilename'";
      }
        $sql = "
            SELECT
               MST_PEGAWAI.MPG_NAMA,
              MST_PERIODE_STOCK_OPNAME.MPSTOK_NAMA_PERIOD,
              TO_CHAR(MST_PERIODE_STOCK_OPNAME.MPSTOK_TGL_AWAL,'DD/MM/YYYY') AS MPSTOK_TGL_AWAL,
              TO_CHAR(MST_PERIODE_STOCK_OPNAME.MPSTOK_TGL_AKHIR,'DD/MM/YYYY') AS MPSTOK_TGL_AKHIR,
              TO_CHAR(TRANS_IMPOR_DATA_STOCK_OPNAME.TIDSO_INSERTDATE,'DD/MM/YYYY') AS TGL_IMPORT,
              TIDSO_ID,
              TIDSO_ID_USER,
              TIDSO_KODE_LOKASI,
              TIDSO_KODE_BARANG,
              TO_CHAR(TIDSO_TGL_ED,'DD/MM/YYYY') AS TIDSO_TGL_ED,
              TO_CHAR(NVL(TIDSO_JUMLAH,0), 'fm999999999999999990.00')  AS TIDSO_JUMLAH,
              TIDSO_NAMA_FILE,
              TIDSO_DATA,
              TR_PER_SO_TPSTOK_KODE,
              TIDSO_INSERTDATE,
              TIDSO_USERINSERT,
              TIDSO_LASTUPDATE,
              TIDSO_USERUPDATE,
              TIDSO_IS_ED,
              MST_BARANG_MEDIS.MBMDS_NAMA_DAGANG,
              MST_PEGAWAI.MPG_NAMA USERSCAN,
              USERIMPORT.MPG_NAMA USERIMPORT
            FROM 
              TRANS_IMPOR_DATA_STOCK_OPNAME 
              LEFT JOIN TRANS_PERIODE_STOCK_OPNAME ON TRANS_PERIODE_STOCK_OPNAME.TPSTOK_KODE = TRANS_IMPOR_DATA_STOCK_OPNAME.TR_PER_SO_TPSTOK_KODE
              JOIN MST_PERIODE_STOCK_OPNAME ON MST_PERIODE_STOCK_OPNAME.MPSTOK_KODE = TRANS_PERIODE_STOCK_OPNAME.REF_PER_STO_OPN_MPSTOK_KODE
              JOIN SET_GUDANG_BARANG_MEDIS ON SET_GUDANG_BARANG_MEDIS.SGBRGM_KODE = MST_PERIODE_STOCK_OPNAME.SET_GUDANG_SGBRGM_KODE
              JOIN MST_PEGAWAI ON MST_PEGAWAI.MPG_KODE = TRANS_IMPOR_DATA_STOCK_OPNAME.MST_PEGAWAI_MPG_KODE
              JOIN MST_USER ON MST_USER.MU_USERID = TRANS_IMPOR_DATA_STOCK_OPNAME.TIDSO_USERINSERT
              LEFT JOIN MST_PEGAWAI USERIMPORT ON USERIMPORT.MPG_KODE =MST_USER.MST_PEG_MPG_KODE
              LEFT JOIN MST_BARANG_MEDIS ON MST_BARANG_MEDIS.MBMDS_KODE = TRANS_IMPOR_DATA_STOCK_OPNAME.TIDSO_KODE_BARANG
            $whereByFilename
           ";
        $resultQuery = $this->db->query($sql);
        return $resultQuery->result_array();
    }

    public function doSetCancelImport($filename){
        $this->db->trans_begin();
        $sql ="DELETE FROM TRANS_IMPOR_DATA_STOCK_OPNAME WHERE TIDSO_NAMA_FILE='$filename'";
        $this->db->query($sql);
        if ($this->db->trans_status() === TRUE) {
            $this->db->trans_commit();
            return 1;
        } else {
            $this->db->trans_rollback();
            return 0;
        }
    }

    public function getHandkeyByUserId($userId){
       $sql = "SELECT MST_PEGAWAI.MPG_HANDKEY,MST_PEGAWAI.MPG_NAMA,MST_PEGAWAI.MPG_KODE FROM MST_USER 
        JOIN MST_PEGAWAI ON MST_PEGAWAI.MPG_KODE = MST_USER.MST_PEG_MPG_KODE
        WHERE MST_USER.MU_USERID =$userId";
        $resultQuery = $this->db->query($sql);
        return $resultQuery->row();

    }

    public function getUserIdByHandkey($handkey){
      $handkey = str_pad($handkey,4,'0',STR_PAD_LEFT);
       $sql = "SELECT MST_USER.MU_USERID,MST_PEGAWAI.MPG_NAMA,MST_PEGAWAI.MPG_KODE FROM MST_USER 
        JOIN MST_PEGAWAI ON MST_PEGAWAI.MPG_KODE = MST_USER.MST_PEG_MPG_KODE
        WHERE MST_PEGAWAI.MPG_HANDKEY='$handkey'";
        $resultQuery = $this->db->query($sql);
        return $resultQuery->row();
    }

    public function getDuplicateImportBarang($TIDSO_ID_DATA,$TIDSO_HANDKEY){
      $sql = "SELECT * FROM TRANS_IMPOR_DATA_STOCK_OPNAME WHERE TIDSO_ID_DATA='$TIDSO_ID_DATA' AND TIDSO_HANDKEY='$TIDSO_HANDKEY'";
      $resultQuery = $this->db->query($sql);
      return $resultQuery;
    }

    public function getDetailImportBarangByKode($MBMDS_KODE,$TR_PER_SO_TPSTOK_KODE){
      $sql="SELECT 
              MST_BARANG_MEDIS.MBMDS_NAMA_DAGANG,
              TRANS_IMPOR_DATA_STOCK_OPNAME.*,
              (CASE 
              WHEN TRANS_IMPOR_DATA_STOCK_OPNAME.TIDSO_DATA='MANUAL' AND TRANS_IMPOR_DATA_STOCK_OPNAME.TIDSO_NAMA_FILE IS NOT NULL  THEN 'PDT EDIT' 
              ELSE TRANS_IMPOR_DATA_STOCK_OPNAME.TIDSO_DATA
              END) AS TIDSO_DATA,
              TO_CHAR(TIDSO_TGL_ED,'DD/MM/YYYY') AS TIDSO_TGL_ED,
              TO_CHAR(NVL(TIDSO_JUMLAH,0), 'fm999999999999999990.00') AS TIDSO_JUMLAH
            FROM 
              TRANS_IMPOR_DATA_STOCK_OPNAME 
              JOIN MST_BARANG_MEDIS ON TRANS_IMPOR_DATA_STOCK_OPNAME.TIDSO_KODE_BARANG = MST_BARANG_MEDIS.MBMDS_KODE
            WHERE
            TIDSO_KODE_BARANG= '$MBMDS_KODE' 
            AND TR_PER_SO_TPSTOK_KODE ='$TR_PER_SO_TPSTOK_KODE'
            ORDER BY TRANS_IMPOR_DATA_STOCK_OPNAME.TIDSO_NAMA_FILE,
            TRANS_IMPOR_DATA_STOCK_OPNAME.TIDSO_DATA,
            TRANS_IMPOR_DATA_STOCK_OPNAME.TIDSO_TGL_ED DESC
            ";
      $resultQuery = $this->db->query($sql);
      return $resultQuery->result_array();

    }

    public function deleteManualStokOpnameWithDetail($data_form,$params){

        $periode_stok_opname = $data_form['periode_stok_opname']?$data_form['periode_stok_opname']:'';

        if(!$periode_stok_opname){
            return false;
        }

        $user_id = $this->session->userdata('userid') ;
            $params['dataTranStok'] = array(
               'TPSTOK_KODE' => $data_form['hidden_trans'],
               'REF_PER_STO_OPN_MPSTOK_KODE' => $periode_stok_opname,
               'TPSTOK_IS_VERIF' => 0,
               'TPSTOK_USER_VERIF' => null,
               'TPSTOK_TGL_VERIF' => null,
               'TPSTOK_NAMA_VERIF' => null,
               'TPSTOK_ISAKTIF' => 1,
               'TPSTOK_LASTUPDATE' => 'SYSDATE',
               'TPSTOK_USERUPDATE' => $user_id,
               'TR_OPCLOSE_SHIFT_TTOCKRS_ID' => NULL
            );
        $outputXML = $this->arrayToXML($params);
        $return_data = $this->ora_call_procedure_xml('PACK_IMPORT_ST_OP.DELETE_MANUAL_OPNAME', $outputXML, array('idSuccess','idTransaksi'));
        return $return_data;
    }

    public function getDownloadDetailStokOpname($dataPost){
    $gudang_unit = $dataPost['gudang_unit'] ;
    $kode_gudang_unit = $dataPost['kode_gudang_unit'] ;
    $kode_instalasi_kode = $dataPost['kode_instalasi_kode'] ;
    $REF_PENYEDIA_BARANG_RPBRG_KODE = $dataPost['REF_PENYEDIA_BARANG_RPBRG_KODE'] ;
    $periode_stok_opname = $dataPost['periode_stok_opname'] ;
    $tglAwal = $dataPost['tglAwal'] ;
    $tglAkhir = $dataPost['tglAkhir'] ;
    $hidden_trans = $dataPost['hidden_trans'] ;
    $tanggal_stok_opname = $dataPost['tanggal_stok_opname'] ;
      $sql ="SELECT 
             MST_BARANG_MEDIS.MBMDS_KODE
              ,MST_BARANG_MEDIS.MBMDS_NAMA_DAGANG
              ,REF_KEL_BARANG_MEDIS.RKBRGM_NAMA AS KELOMPOK_BARANG
              ,(CASE 
                  WHEN TRANS_IMPOR_DATA_STOCK_OPNAME.TIDSO_DATA='MANUAL' AND TRANS_IMPOR_DATA_STOCK_OPNAME.TIDSO_NAMA_FILE IS NOT NULL  THEN 'PDT EDIT' 
                ELSE TRANS_IMPOR_DATA_STOCK_OPNAME.TIDSO_DATA
                END
               ) AS SUMBER_STOK_OPNAME 
              ,NVL(TRANS_IMPOR_DATA_STOCK_OPNAME.TIDSO_NAMA_FILE,' ') AS TIDSO_NAMA_FILE
              ,TO_CHAR(TRANS_IMPOR_DATA_STOCK_OPNAME.TIDSO_TGL_ED,'DD/MM/YYYY') AS TIDSO_TGL_ED
              ,TO_CHAR(NVL(TRANS_IMPOR_DATA_STOCK_OPNAME.TIDSO_JUMLAH,0), 'fm999999999990.00') AS TIDSO_JUMLAH
              ,(CASE WHEN TRANS_IMPOR_DATA_STOCK_OPNAME.TIDSO_TGL_ED < MST_PERIODE_STOCK_OPNAME.MPSTOK_TGL_AWAL THEN '1' ELSE '0' END) STATUS_ED
              ,TO_CHAR(NVL(DTPSO.MTRFBM_HDASAR,0), 'fm999999999999999990.00')  AS HARGA_DASAR
              ,TO_CHAR(NVL(DTPSO.MTRFBM_HDASAR,0) * NVL(TRANS_IMPOR_DATA_STOCK_OPNAME.TIDSO_JUMLAH,0), 'fm999999999990.00') AS TOTAL_HARGA
              ,TO_CHAR(TRANS_IMPOR_DATA_STOCK_OPNAME.TIDSO_INSERTDATE,'YYYY/MM/DD HH24:MI:SS') AS TGL_INSERT
          FROM
          TRANS_IMPOR_DATA_STOCK_OPNAME JOIN MST_BARANG_MEDIS ON MST_BARANG_MEDIS.MBMDS_KODE = TRANS_IMPOR_DATA_STOCK_OPNAME.TIDSO_KODE_BARANG
          JOIN TRANS_PERIODE_STOCK_OPNAME ON TRANS_PERIODE_STOCK_OPNAME.TPSTOK_KODE = TRANS_IMPOR_DATA_STOCK_OPNAME.TR_PER_SO_TPSTOK_KODE
          JOIN MST_PERIODE_STOCK_OPNAME ON MST_PERIODE_STOCK_OPNAME.MPSTOK_KODE = TRANS_PERIODE_STOCK_OPNAME.REF_PER_STO_OPN_MPSTOK_KODE
          INNER JOIN REF_KEL_BARANG_MEDIS ON REF_KEL_BARANG_MEDIS.RKBRGM_KODE = MST_BARANG_MEDIS.REF_KEL_BRNG_MDS_RKBRGM_KODE
          LEFT JOIN REF_SATUAN_BARANG ON MST_BARANG_MEDIS.REF_SATUAN_BARANG_RSBRG_KODE = REF_SATUAN_BARANG.RSBRG_KODE
          LEFT JOIN MST_BARANG_MEDIS_PABRIK ON MST_BARANG_MEDIS_PABRIK.MST_BARANG_MEDIS_MBMDS_KODE = MST_BARANG_MEDIS.MBMDS_KODE
          LEFT JOIN MST_PABRIK ON MST_BARANG_MEDIS_PABRIK.MST_PABRIK_MPBRK_KODE = MST_PABRIK.MPBRK_KODE
          LEFT JOIN (
         SELECT 
              SGBRGM_NAMA,
              (CASE WHEN MST_BARANG_MEDIS.MBMDS_IS_STATUS_TARIF=2 THEN TA.MTRFBM_HDASAR
              ELSE  nvl(HARGA_PENERIMAAN.DTPNRBM_HARGA_SATUAN, TA.MTRFBM_HDASAR)
              END) AS MTRFBM_HDASAR,
              DTPSTOK_JML_REAL,
              DTPSTOK_JML_ED,
              DTPSTOK_JML_RUSAK,
              MST_BR_MDS_MBMDS_KODE,
              DTPSTOK_JML_OK,TPSTOK_TGL_VERIF,TPSTOK_IS_VERIF
        FROM TRANS_PERIODE_STOCK_OPNAME
        INNER JOIN MST_PERIODE_STOCK_OPNAME ON MST_PERIODE_STOCK_OPNAME.MPSTOK_KODE = TRANS_PERIODE_STOCK_OPNAME.REF_PER_STO_OPN_MPSTOK_KODE
        INNER JOIN DET_TRANS_PERIODE_STOCK_OPNAME ON TRANS_PERIODE_STOCK_OPNAME.TPSTOK_KODE = DET_TRANS_PERIODE_STOCK_OPNAME.MST_PR_STCK_OP_TPSTOK_KD
        INNER JOIN MST_PERIODE_STOCK_OPNAME ON MST_PERIODE_STOCK_OPNAME.MPSTOK_KODE = TRANS_PERIODE_STOCK_OPNAME.REF_PER_STO_OPN_MPSTOK_KODE
        INNER JOIN SET_GUDANG_BARANG_MEDIS ON SET_GUDANG_BARANG_MEDIS.SGBRGM_KODE = MST_PERIODE_STOCK_OPNAME.SET_GUDANG_SGBRGM_KODE
        JOIN MST_BARANG_MEDIS ON MST_BARANG_MEDIS.MBMDS_KODE = DET_TRANS_PERIODE_STOCK_OPNAME.MST_BR_MDS_MBMDS_KODE
        JOIN REF_KEL_BARANG_MEDIS ON REF_KEL_BARANG_MEDIS.RKBRGM_KODE = MST_BARANG_MEDIS.REF_KEL_BRNG_MDS_RKBRGM_KODE
          LEFT JOIN (
             SELECT 
                TRANS_PENERIMAAN_BRG_MEDIS.TPNRBM_ID,
                TRANS_PENERIMAAN_BRG_MEDIS.TPNRBM_TGL,
               DET_TRANS_PENERIMAAN_BRG_MEDIS.DTPNRBM_HARGA_SATUAN,
               DET_TRANS_PENERIMAAN_BRG_MEDIS.MST_BARANG_MEDIS_MBMDS_KODE
              ,row_number() over (PARTITION BY MST_BARANG_MEDIS_MBMDS_KODE ORDER BY TRANS_PENERIMAAN_BRG_MEDIS.TPNRBM_TGL DESC) RNUM
             FROM TRANS_PENERIMAAN_BRG_MEDIS 
            JOIN DET_TRANS_PENERIMAAN_BRG_MEDIS ON DET_TRANS_PENERIMAAN_BRG_MEDIS.TR_PRM_BRG_MD_TPNRBM_ID = TRANS_PENERIMAAN_BRG_MEDIS.TPNRBM_ID
            WHERE TRANS_PENERIMAAN_BRG_MEDIS.TPNRBM_TGL<= TO_DATE('$tglAwal','DD/MM/YYYY')
            ) HARGA_PENERIMAAN ON HARGA_PENERIMAAN.MST_BARANG_MEDIS_MBMDS_KODE = DET_TRANS_PERIODE_STOCK_OPNAME.MST_BR_MDS_MBMDS_KODE  AND HARGA_PENERIMAAN.TPNRBM_TGL < MST_PERIODE_STOCK_OPNAME.MPSTOK_TGL_AWAL
            AND (
             (HARGA_PENERIMAAN.RNUM = 1)
            )
           LEFT JOIN (
           SELECT 
            MST_BARANG_MEDIS_MBMDS_KODE
            ,MTRFBM_HDASAR
            ,MTRFBM_TGL_AWAL
            ,MTRFBM_TGL_AKHIR
            ,row_number() over (PARTITION BY MST_BARANG_MEDIS_MBMDS_KODE ORDER BY MTRFBM_TGL_AKHIR DESC) RNUM
           FROM MST_TARIF_BARANG_MEDIS
           WHERE MST_TARIF_BARANG_MEDIS.MTRFBM_TGL_AWAL<= TO_DATE('$tglAwal','DD/MM/YYYY')
          ) TA  ON TA.MST_BARANG_MEDIS_MBMDS_KODE = DET_TRANS_PERIODE_STOCK_OPNAME.MST_BR_MDS_MBMDS_KODE  
          AND (
           (MST_PERIODE_STOCK_OPNAME.MPSTOK_TGL_AKHIR >= TA.MTRFBM_TGL_AWAL AND MST_PERIODE_STOCK_OPNAME.MPSTOK_TGL_AKHIR <= NVL(TA.MTRFBM_TGL_AKHIR,MST_PERIODE_STOCK_OPNAME.MPSTOK_TGL_AKHIR+1))
           OR 
           (TA.RNUM = 1)
          )
          WHERE TO_CHAR(MST_PERIODE_STOCK_OPNAME.MPSTOK_TGL_AWAL,'DD/MM/YYYY') = '$tglAwal' AND TO_CHAR(MST_PERIODE_STOCK_OPNAME.MPSTOK_TGL_AKHIR,'DD/MM/YYYY') ='$tglAkhir'
          AND SET_GUDANG_BARANG_MEDIS.REF_PENYEDIA_BARANG_RPBRG_KODE='H' 
          AND SET_GUDANG_BARANG_MEDIS.MST_UNIT_INSTALASI_MINS_KODE = '$kode_instalasi_kode'
          ) DTPSO ON DTPSO.MST_BR_MDS_MBMDS_KODE = MST_BARANG_MEDIS.MBMDS_KODE
          WHERE 
          TRANS_PERIODE_STOCK_OPNAME.REF_PER_STO_OPN_MPSTOK_KODE='$periode_stok_opname'
          ORDER BY MST_BARANG_MEDIS.MBMDS_NAMA_DAGANG ASC
          ";
      $resultQuery = $this->db->query($sql);
      return $resultQuery->result_array();
    }

    public function updateStokFifoSOFarmasi($data) {
        $res = array(
            'status' => 0,
            'msg' => '',
            'data' => array(),
        );
        $det_so_id = '';
        if (!empty($data)) {
            $this->db->trans_begin();

            if (!empty($data['mpstop_kd']) && !empty($data['kode_barang'])) {
                // get det_so_id
                $this->db->select('DTPSTOK_KODE'); 
                $this->db->from('TRANS_PERIODE_STOCK_OPNAME'); 
                $this->db->join('DET_TRANS_PERIODE_STOCK_OPNAME', 'DET_TRANS_PERIODE_STOCK_OPNAME.MST_PR_STCK_OP_TPSTOK_KD = TRANS_PERIODE_STOCK_OPNAME.TPSTOK_KODE', 'inner');
                $this->db->join('MST_BARANG', 'DET_TRANS_PERIODE_STOCK_OPNAME.MST_BR_MDS_MBMDS_KODE = MST_BARANG.MB_KODE_OBAT', 'inner');
                // $this->db->where('TPSTOP_IS_VERIF', '1', true);
                $this->db->where('REF_PER_STO_OPN_MPSTOK_KODE', $data['mpstop_kd'], true);
                $this->db->where('MB_KODE', $data['kode_barang'], true);
                $q_det_so = $this->db->get();
                if ($q_det_so->num_rows()) {
                    $det_so = $q_det_so->row(0);
                    $det_so_id = $det_so->DTPSTOK_KODE;
                }
                if ($det_so_id && !empty($data['det'])) {
                    // hapus data stok lama
                    $this->db->where('DET_TR_PER_STO_OPN_DTPSTOK_KD', $det_so_id, true);
                    $this->db->delete('DET_TRANS_STOCK_OPN_FAR_FIFO');

                    // insert stok baru
                    foreach ($data['det'] as $rowdet) {
                        if ($rowdet['qty'] > 0) {
                            $this->db->set('DTSOFF_ID', $this->ora_get_sequence('SC_DET_TR_STOCK_OPN_FAR_FIFO'), TRUE);
                            $this->db->set('DET_TR_PER_STO_OPN_DTPSTOK_KD', $det_so_id, TRUE);
                            $this->db->set('DTSOFF_QTY', $rowdet['qty'], FALSE);
                            $this->db->set('DTSOFF_HARGA', $rowdet['rph'], FALSE);
                            $this->db->set('DTSOFF_HARGA_UNIT_COST', $rowdet['rph'], FALSE);
                            if (isset($rowdet['tgl'])) {
                                $this->db->set('DTSOFF_TANGGAL', "TO_DATE('$rowdet[tgl]','DD-MM-YYYY HH24:MI:SS')", FALSE);
                            }
                            if (isset($rowdet['no_dokumen'])) {
                                $this->db->set('DTSOFF_NO_DOKUMEN', $rowdet['no_dokumen'], TRUE);
                            }
                            $this->db->set('DTSOFF_LASTUPDATE', 'SYSDATE', FALSE);
                            $this->db->set('DTSOFF_USERUPDATE', $this->session->userdata('userid'), FALSE);
                            $upd = $this->db->insert('DET_TRANS_STOCK_OPN_FAR_FIFO');
                            if ($this->db->affected_rows() > 0) {
                                $res['data'][] = array(
                                    'status' => 1,
                                    'msg' => 'Qty '.$rowdet['qty'].' dengan harga '.$rowdet['rph'].' berhasil disimpan',
                                );
                            } else {
                                $res['data'][] = array(
                                    'status' => 0,
                                    'msg' => 'Qty '.$rowdet['qty'].' dengan harga '.$rowdet['rph'].' gagal disimpan',
                                );
                            }
                        }
                    }
                }
                if ($this->db->trans_status() === TRUE) {
                    $this->db->trans_commit();
                    $res['status'] = 1;
                    $res['msg'] = 'Stok FIFO Farmasi berhasil disimpan';
                } else {
                    $this->db->trans_rollback();
                    $res['msg'] = 'Ada kesalahan saat menyimpan stok FIFO Farmasi!';
                }
            } else {
                $res['msg'] = 'Kode Periode SO Farmasi dan data barang tidak valid!';
                $res['params'] = $data;
            }
        }
        return $res;
    }




    public function getOpeningYear($years = array()) {
        $result = array();
        $this->db->select("TO_CHAR(M.MPSTOK_TGL_AWAL,'YYYY') AS TAHUN", FALSE);
        $this->db->select("MBM.REF_KEL_BRNG_MDS_RKBRGM_KODE AS KODE_KELOMPOK", FALSE);
        $this->db->select("SUM(D.DTPSTOK_JML_OK) AS STOCK_OK", FALSE);
        $this->db->select("SUM(D.DTPSTOK_JML_OK * NVL(MTBM.MTRFBM_HARGA_ASET, MTBM.MTRFBM_HDASAR)) AS VALUE_OK", FALSE);

        $this->db->from('MST_PERIODE_STOCK_OPNAME M');

        $this->db->join('TRANS_PERIODE_STOCK_OPNAME T', 'T.REF_PER_STO_OPN_MPSTOK_KODE = M.MPSTOK_KODE', 'inner');
        $this->db->join('DET_TRANS_PERIODE_STOCK_OPNAME D', 'D.MST_PR_STCK_OP_TPSTOK_KD = T.TPSTOK_KODE', 'inner');
        $this->db->join('MST_BARANG_MEDIS MBM', 'MBM.MBMDS_KODE = D.MST_BR_MDS_MBMDS_KODE', 'inner');
        $this->db->join('MST_TARIF_BARANG_MEDIS MTBM', 'MTBM.MST_BARANG_MEDIS_MBMDS_KODE = MBM.MBMDS_KODE AND M.MPSTOK_TGL_AWAL >= MTBM.MTRFBM_TGL_AWAL AND M.MPSTOK_TGL_AWAL < (MTBM.MTRFBM_TGL_AKHIR+1)', 'left');
        $this->db->where("TO_CHAR(M.MPSTOK_TGL_AWAL,'MM') = '01'", null, FALSE);
        $this->db->where_in(" TO_CHAR(M.MPSTOK_TGL_AWAL,'YYYY') ", $years, TRUE);
        $this->db->group_by("MBM.REF_KEL_BRNG_MDS_RKBRGM_KODE, TO_CHAR(M.MPSTOK_TGL_AWAL,'YYYY')");
        $this->db->order_by(" TO_CHAR(M.MPSTOK_TGL_AWAL, 'YYYY') ");
        $this->db->order_by("MBM.REF_KEL_BRNG_MDS_RKBRGM_KODE", 'asc');
        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            $data = $query->result();
            foreach ($data as $value) {
                $result[$value->TAHUN][$value->KODE_KELOMPOK] = $value->VALUE_OK;
            }
        }
        return $result;
    }

}