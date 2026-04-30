<?php
if ( !defined( 'BASEPATH' ) )
exit( 'No direct script access allowed' );

class Mst_kota_tujuan_ambulance_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }

    function get_kotatujuanambulance() {
        $this->db->select( 'MKTAMBUL_KODE, MKTAMBUL_NAMA_TUJUAN, MST_KOTA_TUJUAN_AMBULANCE.REF_KOTAKAB_RKO_KODE,RKO_NAMA, REF_KECAMATAN_RKC_KODE,RKC_NAMA , MKTAMBUL_IS_DLM_KOTA, MKTAMBUL_JML_KM, MKTAMBUL_ISAKTIF, MKTAMBUL_LASTUPDATE, MKTAMBUL_USERUPDATE' );
        $this->db->from( 'MST_KOTA_TUJUAN_AMBULANCE' );
        $this->db->join( 'REF_KOTAKAB', 'MST_KOTA_TUJUAN_AMBULANCE.REF_KOTAKAB_RKO_KODE = REF_KOTAKAB.RKO_KODE', 'left' );
        $this->db->join( 'REF_KECAMATAN', 'MST_KOTA_TUJUAN_AMBULANCE.REF_KECAMATAN_RKC_KODE = REF_KECAMATAN.RKC_KODE', 'left' );

        $qry = $this->db->get();
        return $qry;
    }

    function get_kotatujuanambulance_by_id( $id ) {
        $this->db->select( 'MKTAMBUL_KODE, MKTAMBUL_NAMA_TUJUAN, MST_KOTA_TUJUAN_AMBULANCE.REF_KOTAKAB_RKO_KODE,RKO_NAMA, REF_KECAMATAN_RKC_KODE,RKC_NAMA , MKTAMBUL_IS_DLM_KOTA, MKTAMBUL_JML_KM, MKTAMBUL_ISAKTIF, MKTAMBUL_LASTUPDATE, MKTAMBUL_USERUPDATE' );
        $this->db->from( 'MST_KOTA_TUJUAN_AMBULANCE' );
        $this->db->join( 'REF_KOTAKAB', 'MST_KOTA_TUJUAN_AMBULANCE.REF_KOTAKAB_RKO_KODE = REF_KOTAKAB.RKO_KODE', 'left' );
        $this->db->join( 'REF_KECAMATAN', 'MST_KOTA_TUJUAN_AMBULANCE.REF_KECAMATAN_RKC_KODE = REF_KECAMATAN.RKC_KODE', 'left' );

        $this->db->where( 'MST_KOTA_TUJUAN_AMBULANCE.MKTAMBUL_KODE', $id );

        $qry = $this->db->get();
        return $qry;
    }

    function get_kotatujuanambulance_by_name( $name ) {
        $this->db->select( 'MKTAMBUL_KODE, MKTAMBUL_NAMA_TUJUAN, MST_KOTA_TUJUAN_AMBULANCE.REF_KOTAKAB_RKO_KODE,RKO_NAMA, REF_KECAMATAN_RKC_KODE,RKC_NAMA , MKTAMBUL_IS_DLM_KOTA, MKTAMBUL_JML_KM, MKTAMBUL_ISAKTIF, MKTAMBUL_LASTUPDATE, MKTAMBUL_USERUPDATE' );
        $this->db->from( 'MST_KOTA_TUJUAN_AMBULANCE' );
        $this->db->join( 'REF_KOTAKAB', 'MST_KOTA_TUJUAN_AMBULANCE.REF_KOTAKAB_RKO_KODE = REF_KOTAKAB.RKO_KODE', 'left' );
        $this->db->join( 'REF_KECAMATAN', 'MST_KOTA_TUJUAN_AMBULANCE.REF_KECAMATAN_RKC_KODE = REF_KECAMATAN.RKC_KODE', 'left' );

        $this->db->like( 'lower(MST_KOTA_TUJUAN_AMBULANCE.MKTAMBUL_NAMA_TUJUAN)', strtolower( $name ) );

        $qry = $this->db->get();
        return $qry;
    }

    public function getAllKotaKab() {
        $this->db->select( 'RKO_KODE, RKO_NAMA' );
        $this->db->from( 'REF_KOTAKAB' );
        $this->db->where( 'RKO_ISAKTIF', '1' );
        $this->db->order_by( 'RKO_NAMA', 'asc' );

        $qry = $this->db->get();
        return $qry;
    }

    public function getAllKecamatan() {
        $this->db->select( 'RKC_KODE, RKC_NAMA' );
        $this->db->from( 'REF_KECAMATAN' );

        $this->db->where( 'RKC_ISAKTIF', '1' );
        $this->db->order_by( 'RKC_NAMA', 'asc' );

        $qry = $this->db->get();
        return $qry;
    }

    public function getKecamatanByKabupaten( $kabupaten ) {
        $this->db->select( 'RKC_KODE, RKC_NAMA' );
        $this->db->from( 'REF_KECAMATAN' );

        $this->db->where( 'REF_KOTAKAB_RKO_KODE', strtolower( $kabupaten ) );
        $this->db->order_by( 'RKC_NAMA', 'asc' );

        $qry = $this->db->get();
        //return $qry;

        if ( $qry->num_rows() > 0 ) {

            return $qry;
        } else {
            return FALSE;
        }

    }

    function getLastCode() {

        $this->db->select( 'CAST(MAX(CAST(MKTAMBUL_KODE AS INTEGER))+1 AS VARCHAR(10)) AS KODE ' );
        $this->db->from( 'MST_KOTA_TUJUAN_AMBULANCE' );

        $this->db->where( "REGEXP_LIKE (MKTAMBUL_KODE, '^[0-9]+$')" );

        $qry = $this->db->get();
        $ret = $qry->row()->KODE;
        return $ret;

    }

    function insert( $data ) { 
        $this->db->set( 'MKTAMBUL_KODE', $data['MKTAMBUL_KODE'], TRUE );
        $this->db->set( 'MKTAMBUL_NAMA_TUJUAN', $data['MKTAMBUL_NAMA_TUJUAN'], TRUE );

		if (!empty(trim($data['REF_KOTAKAB_RKO_KODE']))){
       		 $this->db->set( 'REF_KOTAKAB_RKO_KODE', $data['REF_KOTAKAB_RKO_KODE'], FALSE ); 
		}
		if (!empty(trim($data['REF_KECAMATAN_RKC_KODE']))){
       		 $this->db->set( 'REF_KECAMATAN_RKC_KODE', $data['REF_KECAMATAN_RKC_KODE'], FALSE ); 
		}
  
        $this->db->set( 'MKTAMBUL_IS_DLM_KOTA', $data['MKTAMBUL_IS_DLM_KOTA'], TRUE );
        $this->db->set( 'MKTAMBUL_JML_KM', $data['MKTAMBUL_JML_KM'], TRUE );
        $this->db->set( 'MKTAMBUL_ISAKTIF', $data['MKTAMBUL_ISAKTIF'], TRUE );
        $this->db->set( 'MKTAMBUL_USERUPDATE', $data['MKTAMBUL_USERUPDATE'], TRUE );

        $this->db->set( 'MKTAMBUL_LASTUPDATE', 'SYSDATE', FALSE );

        $qry = $this->db->insert( 'MST_KOTA_TUJUAN_AMBULANCE' );

        return '1';

    }

    function update( $data, $id ) {
        $this->db->set( 'MKTAMBUL_LASTUPDATE', 'SYSDATE', FALSE );
        $this->db->where( 'MKTAMBUL_KODE', $id );
        $qry = $this->db->update( 'MST_KOTA_TUJUAN_AMBULANCE', $data );

        return '1';
    }

    function delete( $id ) {
        $this->db->delete( 'MST_KOTA_TUJUAN_AMBULANCE', array( 'MKTAMBUL_KODE' => $id ) );

        return '1';
    }

}

