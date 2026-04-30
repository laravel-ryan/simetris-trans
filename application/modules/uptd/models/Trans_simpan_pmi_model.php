<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Trans_simpan_pmi_model extends MY_Model
{

    public function __construct()
    {
        parent::__construct();
        $this->db = $this->load->database('uptd', true);
    }

    public function dbGetDataPegByUserId($userId) {
        $query = $this->db->query('
                    select coalesce(mp.mpg_gelar_depan || \' \', \'\') || initcap(mp.mpg_nama) || case when mp.mpg_gelar_belakang is not null then \', \' || mp.mpg_gelar_belakang else \'\' end as "namaLengkap"
                            , mp.mpg_kode as "kodePegawai"
                    from mst_user mu
                    join mst_pegawai mp on mu.mst_peg_mpg_kode = mp.mpg_kode
                    where mu_userid =\'' . $userId . '\'
                            and mp.mpg_isaktif = \'1\'
                    group by mp.mpg_kode
                            ,mp.mpg_nama
                            ,mp.mpg_gelar_depan
                            ,mp.mpg_gelar_belakang
                ');

        $data['kodePegawai'] = '';
        $data['namaLengkap'] = '';

        if ($query->num_rows() > 0) {
            $data = $query->row_array();
        }

        return $data;
    }

    public function dbInsertDataUtama($params)
    {
        $userId = $this->session->userdata('userid');

        if(empty($params['idPenerimaanDarahLuarRs'])){
            $idTrans = $this->ora_get_sequence("sc_penerimaan_darah_luar_rs");
            $this->db->set('tpdlrs_id', $idTrans);
        }
        $this->db->set('tpdlrs_no_permintaan', null);
        $this->db->set('tpdlrs_tgl_permintaan', "to_date('" . $params['tglPermintaan'] . "', 'DD-MM-YYYY')", false);
        $this->db->set('tpdlrs_no_penerimaan', $params['SuratPenerimaan']); // '"1"= Baru, "2"=dimusnahkan,"3"=diberikan ke pasien,"4"=sudah diolah'
        $this->db->set('tpdlrs_tgl_penerimaan', "to_date('" . $params['tglPenerimaan'] . "', 'DD-MM-YYYY')", false);
        $this->db->set('tpdlrs_nama_instansi', $params['pengirim']);
        $this->db->set('tpdlrs_nama_penyerah', $params['penyerah']);
        $this->db->set('mst_peg_mpg_kode_terima', $params['idPenerima']);
        $this->db->set('tpdlrs_nama_peg_terima', $params['pegawaiPenerimaNama']);
        // $this->db->set('tpdlrs_nomr', $params['inputCariNoRm']);

        $this->db->set('tpdlrs_insertdate', 'CURRENT_TIMESTAMP', false);
        $this->db->set('tpdlrs_userinsert', $userId);
        $this->db->set('tpdlrs_lastupdate', 'CURRENT_TIMESTAMP', false);
        $this->db->set('tpdlrs_userupdate', $userId);
        // $this->db->set('tpdlrs_is_selesai', 1);

        if(empty($params['idPenerimaanDarahLuarRs'])){
            $insert = $this->db->insert('trans_penerimaan_darah_luar_rs');
        }else{
            $insert = $this->db->where('tpdlrs_id',$params['idPenerimaanDarahLuarRs'])->update('trans_penerimaan_darah_luar_rs');
        }

        return $insert;
    }

    public function dbInsertDetail($params,$TPDLRS_ID=null)
    {
        $userId = $this->session->userdata('userid');
        $idTrans = $this->ora_get_sequence("sc_trans_penerimaan_labu");
        $refJenisDarahDefault = get_konstanta_string('jenis_darah_default_aftap');
        $jenisDarahKode = $params['JENISDARAHKODE'];
        $tglAftap = $params['TGLAFTAP'];

        $parentBarcode = $this->db->query("SELECT f_get_no_labu_darah ('$refJenisDarahDefault', null, null) as \"barcodeKantongDarah\"");
        $barcode = $parentBarcode->row()->barcodeKantongDarah;

        if(empty($TPDLRS_ID)){
            $id = $this->db->query("
                            select tpdlrs_id
                            from trans_penerimaan_darah_luar_rs
                            where tpdlrs_id = ( select max(tpdlrs_id) from trans_penerimaan_darah_luar_rs )");
            $id = $id->row()->tpdlrs_id;
        }else{
            $id = $TPDLRS_ID;
        }

        $masaED = $this->db->query("select to_char(
                            (case
                                when rjd.rjdrh_jenis_waktu = 1 then to_timestamp('$tglAftap', 'DD-MM-YYYY HH24:MI') + ((rjd.rjdrh_masa_ed || ' hours')::interval)
                                when rjd.rjdrh_jenis_waktu = 2 then to_timestamp('$tglAftap', 'DD-MM-YYYY HH24:MI') + ((rjd.rjdrh_masa_ed || ' days')::interval)
                                when rjd.rjdrh_jenis_waktu = 3 then to_timestamp('$tglAftap', 'DD-MM-YYYY HH24:MI') + ((rjd.rjdrh_masa_ed || ' months')::interval)
                            end)

                        , 'DD-MM-YYYY HH24:MI') as tanggalkadaluarsa from ref_jenis_darah rjd where rjd.rjdrh_kode = $jenisDarahKode");
        $masaED = $masaED->result_array();
        $masaED = $masaED[0]['tanggalkadaluarsa'];

        // var_dump($masaED); die();

        $parentIsTambahKantong = '0';

        $this->db->set('tpld_id', $idTrans);
        $this->db->set('tpld_kode_fisik', trim($params['KODEFISIK']));
        if(empty($params['BARCODEKANTONGDARAH'])){
            $this->db->set('tpld_kode_labu', "f_get_no_labu_darah ('$jenisDarahKode', '$barcode','$parentIsTambahKantong') as \"barcodeKantongDarah\"", false);
        }
        if(empty($params['TRANSMEDCHECKUPID'])){
            $this->db->set('trans_med_checkup_tmcp_id', $params['MAX']);
        }
        $this->db->set('tr_pnrm_drh_lrs_tpdlrs_id', $id);
        $this->db->set('ref_jenis_darah_rjdrh_kode', $jenisDarahKode);
        $this->db->set('tpld_status_penerimaan', "2"); // "1"= dari UPTD,"2"=Dari RS/Faskes lain
        $this->db->set('tpld_status_labu', "1"); // '"1"= Baru, "2"=dimusnahkan,"3"=diberikan ke pasien,"4"=sudah diolah'
        $this->db->set('tpld_status_lokasi_labu', "3"); // '"1"=di ruang karantina,"2"=pengolahan "3"= di ruang penyimpanan, "4"=Cross match,"5"=distribusi'
        $this->db->set('tpld_tgl_penerimaan', "to_date('" . $params['dataUtama']['tglPenerimaan'] . "', 'DD-MM-YYYY')", false);
        //$this->db->set('tpld_tgl_olah', "CURRENT_TIMESTAMP", false);
        $this->db->set('tpld_tgl_mutasi_terakhir', "CURRENT_TIMESTAMP", false);
        // $this->db->set('tpld_tgl_ed_labu', "to_date('" . $params['TGLED'] . "', 'DD-MM-YYYY')", false);
        $this->db->set('ref_jns_kant_uptd_rjku_kode', $params['JENISKANTONGDARAH']);
        $this->db->set('ref_goldar_rgd_kode', $params['GOLONGANDARAHKODE']);
        $this->db->set('tpld_rhesus', $params['RHESUS']);
        $this->db->set('tpld_tgl_aftaf_drh_luar_rs', "to_date('" . $params['TGLAFTAP'] . " ". $params['JAMAFTAP'] ."', 'DD-MM-YYYY HH24:MI')", false);
        $this->db->set('tpld_tgl_priksa_drh_luar_rs', "to_date('" . $params['TGLPERIKSA'] . " " . $params['JAMPERIKSA'] . "', 'DD-MM-YYYY HH24:MI')", false);
        $this->db->set('tpld_tgl_ed_labu', "to_date('$masaED', 'DD-MM-YYYY HH24:MI')", false);

        $this->db->set('tpld_insertdate', "CURRENT_TIMESTAMP", false);
        $this->db->set('tpld_userinsert', $userId);
        $this->db->set('tpld_lastupdate', "CURRENT_TIMESTAMP", false);
        $this->db->set('tpld_userupdate', $userId);


        if(empty($params['BARCODEKANTONGDARAH'])){
            $insert = $this->db->insert('trans_penerimaan_labu_darah');
        }else{
            $insert = $this->db->where('tpld_kode_labu',$params['BARCODEKANTONGDARAH'])->update('trans_penerimaan_labu_darah');
        }

        // get generated no barcode
        $this->db->select('tpld_kode_labu');
        $this->db->where('tpld_id', $idTrans);
        $getTpld = $this->db->get('trans_penerimaan_labu_darah');
        $barcodeKantongDarah = $getTpld->row()->tpld_kode_labu;

        return array(
            'status' => $insert,
            'trId' => $idTrans,
            'barcodeKantongDarah' => $barcodeKantongDarah
        );
    }

    public function dbInsertSkrining($params)
    {
        $kodeskrining = array('01', '02', '03', '04');
        foreach ($kodeskrining as $value) {
            $this->db->set('ref_skrin_tes_drh_rstd_kode', $value);
            $this->db->set('tsld_kode_labu', $params);
            $this->db->set("tsld_tanggal",  'CURRENT_TIMESTAMP', false);
            $this->db->set('tsld_insertdate', 'CURRENT_TIMESTAMP', false);
            $this->db->set('tsld_userinsert', $this->session->userdata('userid'));
            $this->db->set('tsld_lastupdate', 'CURRENT_TIMESTAMP', false);
            $this->db->set('tsld_userupdate', $this->session->userdata('userid'));
            $this->db->set('tsld_hasil', '0');
            $this->db->set('tsld_nilai', null);
            $this->db->set('tsld_is_cekal', '0');
            $this->db->set('tsld_alasan_cekal', null);
            $this->db->set('tsld_id', $this->ora_get_sequence('sc_trans_skrining_labu_darah'));
            $this->db->set('tsld_urutan', '1');
            $insert = $this->db->insert('trans_skrining_labu_darah');
        }
        return $insert;
    }

    public function dbInsertTMCP($params)
    {

        $userId = $this->session->userdata('userid');
        $dataUser = $this->dbGetDataPegByUserId($userId);
        $namaUser = $dataUser['namaLengkap'];

        $tmcpId = $this->ora_get_sequence('sc_trans_med_check_pendonor');

        $this->db->set('tmcp_id', $tmcpId);
        //$this->db->set('tmcp_tgl_med_check', "to_date('$tglDaftar' || ' ' || to_char(CURRENT_TIMESTAMP, 'HH24:MI:SS'), 'DD-MM-YYYY HH24:MI:SS')", false);
        $this->db->set('tmcp_tgl_registrasi', "CURRENT_TIMESTAMP", false);
        //$this->db->set('tmcp_noreg_med_check', '');
        $this->db->set('mst_pend_drh_mpd_no_kartu', "201804528");
        $this->db->set('tmcp_jenis_donor', "1"); // "1"=Sukarela,"2"=pengganti
        $this->db->set('tmcp_is_luar_rs', '1');
        $this->db->set('tmcp_status_diterima_labu', '1');
        $this->db->set('tmcp_norm', "null", false);
        $this->db->set('tmcp_nama_pasien', "DARILUAR");
        $this->db->set('tmcp_nama_rs', "DARILUAR");
        $this->db->set('tmcp_bb', "null", false);
        $this->db->set('tmcp_tb', "null", false);
        $this->db->set('ref_goldar_rgd_kode', $params['GOLONGANDARAHKODE']);
        $this->db->set('tmcp_rhesus', $params['RHESUS']); //"1"=Posistif,"2"=Negatif
        $this->db->set('tmcp_tekanan_darah_atas', "null", false);
        $this->db->set('tmcp_tekanan_darah_bawah', "null", false);
        $this->db->set('tmcp_tgl_donasi_terakhir', "null", false);
        $this->db->set('tmcp_donasi_ke', "null", false);
        $this->db->set('tmcp_uptd_muptd_kode', "null", false);
        $this->db->set('tmcp_status_diterima', "1", false);
        $this->db->set('mst_pegawai_mpg_kode_hb', "null", false);
        $this->db->set('tmcp_nama_petugas_hb', "null", false);
        $this->db->set('mst_pegawai_mpg_kode_aftap', "null", false);
        $this->db->set('tmcp_nama_petugas_aftap', $namaUser);
        $this->db->set('mst_pegawai_mpg_kode_dkt', "null", false);
        $this->db->set('tmcp_nama_petugas_dkt', "null", false);
        $this->db->set('tmcp_isbatal', '0');
        $this->db->set('tmcp_ket_batal', "null", false);
        $this->db->set('tmcp_insertdate', "CURRENT_TIMESTAMP", false);
        $this->db->set('tmcp_userinsert', $userId);
        $this->db->set('tmcp_bataldate', "null", false);
        $this->db->set('tpbyr_userbatal', "null", false);
        $this->db->set('tmcp_lastupdate', "CURRENT_TIMESTAMP", false);
        $this->db->set('tmcp_userupdate', $userId);
        $this->db->set('tmcp_alasan', "null", false);

        $insert = $this->db->insert("trans_med_check_pendonor");

        return $insert;
    }

    public function dbUpdateTMCP($params)
    {

        $userId = $this->session->userdata('userid');
        $dataUser = $this->dbGetDataPegByUserId($userId);
        $namaUser = $dataUser['namaLengkap'];

        //$this->db->set('tmcp_tgl_med_check', "to_date('$tglDaftar' || ' ' || to_char(CURRENT_TIMESTAMP, 'HH24:MI:SS'), 'DD-MM-YYYY HH24:MI:SS')", false);
        $this->db->set('tmcp_tgl_registrasi', "CURRENT_TIMESTAMP", false);
        //$this->db->set('tmcp_noreg_med_check', '');
        $this->db->set('mst_pend_drh_mpd_no_kartu', "201804528");
        $this->db->set('tmcp_jenis_donor', "1"); // "1"=Sukarela,"2"=pengganti
        $this->db->set('tmcp_is_luar_rs', '1');
        $this->db->set('tmcp_status_diterima_labu', '1');
        $this->db->set('tmcp_norm', "null", false);
        $this->db->set('tmcp_nama_pasien', "DARILUAR");
        $this->db->set('tmcp_nama_rs', "DARILUAR");
        $this->db->set('tmcp_bb', "null", false);
        $this->db->set('tmcp_tb', "null", false);
        $this->db->set('ref_goldar_rgd_kode', $params['GOLONGANDARAHKODE']);
        $this->db->set('tmcp_rhesus', $params['RHESUS']); //"1"=Posistif,"2"=Negatif
        $this->db->set('tmcp_tekanan_darah_atas', "null", false);
        $this->db->set('tmcp_tekanan_darah_bawah', "null", false);
        $this->db->set('tmcp_tgl_donasi_terakhir', "null", false);
        $this->db->set('tmcp_donasi_ke', "null", false);
        $this->db->set('tmcp_uptd_muptd_kode', "null", false);
        $this->db->set('tmcp_status_diterima', "1", false);
        $this->db->set('mst_pegawai_mpg_kode_hb', "null", false);
        $this->db->set('tmcp_nama_petugas_hb', "null", false);
        $this->db->set('mst_pegawai_mpg_kode_aftap', "null", false);
        $this->db->set('tmcp_nama_petugas_aftap', $namaUser);
        $this->db->set('mst_pegawai_mpg_kode_dkt', "null", false);
        $this->db->set('tmcp_nama_petugas_dkt', "null", false);
        $this->db->set('tmcp_isbatal', '0');
        $this->db->set('tmcp_ket_batal', "null", false);
        $this->db->set('tmcp_insertdate', "CURRENT_TIMESTAMP", false);
        $this->db->set('tmcp_userinsert', $userId);
        $this->db->set('tmcp_bataldate', "null", false);
        $this->db->set('tpbyr_userbatal', "null", false);
        $this->db->set('tmcp_lastupdate', "CURRENT_TIMESTAMP", false);
        $this->db->set('tmcp_userupdate', $userId);
        $this->db->set('tmcp_alasan', "null", false);

        $insert = $this->db->where('tmcp_id', $params['TRANSMEDCHECKUPID'])->update("trans_med_check_pendonor");

        return $insert;
    }

    public function dbInsertData($postData)
    {
        $response = array(
            'status' => FALSE,
            'barcodeKantongDarah' => '',
            'msg' => ''
            );

        $x = '';
        $y = '';

        $this->db->trans_begin();

        $insertTpdrs = $this->dbInsertDataUtama($postData['dataUtama']);

        if(empty($postData['dataUtama']['idPenerimaanDarahLuarRs'])){
            $TPDLRS = $this->db->query("
                select tpdlrs_id
                from trans_penerimaan_darah_luar_rs
                where tpdlrs_id = ( select max(tpdlrs_id) from trans_penerimaan_darah_luar_rs )");
            $TPDLRS_ID = $TPDLRS->row()->tpdlrs_id;
        }else{
            $TPDLRS_ID = $postData['dataUtama']['idPenerimaanDarahLuarRs'];
        }

        if(!empty($postData['KODELABUBATAL'])){
            $deletedDftKtgDrhIds = $this->dbBatalTransPenerimaanLabuDarah($postData['KODELABUBATAL']);
        }

        foreach ($postData['frmData']['field'] as $key => $value) {

            if(empty($value['TRANSMEDCHECKUPID'])){
                $this->dbInsertTMCP($value);
                // $id2= $this->db->query("select max(tmcp_id) max from trans_med_check_pendonor where tmcp_tgl_med_check > to_date('2017','YYYY')");
                $id2= $this->db->query("select max(tmcp_id) as max from trans_med_check_pendonor");
                $id = $id2->result_array();
                $id = $id['0']['max'];
            }else{
                $this->dbUpdateTMCP($value);
                $id = $value['TRANSMEDCHECKUPID'];
            }
            $value = array_merge($value, array('dataUtama' => $postData['dataUtama']), array('MAX'=>$id));
            $x = $this->dbInsertDetail($value,$TPDLRS_ID);
            $dbInsertSkrining = $this->dbInsertSkrining($x['barcodeKantongDarah']);
        }

        if ($this->db->trans_status() == TRUE) {
            $this->db->trans_commit();
            $response['status'] = TRUE;
            $response['msg'] = 'BERHASIL :v';
            $response['TPDLRS_ID'] = $TPDLRS_ID;
        } else {
            $this->db->trans_rollback();
        }

        return $response;
    }

    public function dbBatalTransPenerimaanLabuDarah($kodeLabu){
        // $this->db->set('tpld_is_batal', '1');
        // $this->db->set('tpld_bataldate', "CURRENT_TIMESTAMP", FALSE);
        // $this->db->set('tpld_userbatal', $this->session->userdata('userid'));
        // return $this->db->where_in('tpld_kode_labu',$kodeLabu)->update('trans_penerimaan_labu_darah');

        $TPLD_BATAL = $this->db->set('tpld_is_batal', '1')
                                ->set('tpld_bataldate', "CURRENT_TIMESTAMP", false)
                                ->set('tpld_userbatal', $this->session->userdata('userid'))
                                ->where_in('tpld_kode_labu',$kodeLabu)->update('trans_penerimaan_labu_darah');

        $TPLD = $this->db->select('trans_med_checkup_tmcp_id')
                        ->where_in('tpld_kode_labu',$kodeLabu)
                        ->get('trans_penerimaan_labu_darah')->result();

        $TMCP_IDS = array();
        foreach($TPLD as $row){
            if(!empty($row->trans_med_checkup_tmcp_id)){
                array_push($TMCP_IDS,$row->trans_med_checkup_tmcp_id);
            }
        }

        // if(!empty($TMCP_IDS)){
            $TMCP_BATAL = $this->db->set('tmcp_isbatal', '1')
                                ->set('tmcp_ket_batal', 'dihapus')
                                ->set('tmcp_bataldate', "CURRENT_TIMESTAMP", false)
                                ->set('tpbyr_userbatal', $this->session->userdata('userid'))
                                ->where_in('tmcp_id',$TMCP_IDS)->update('trans_med_check_pendonor');
        // }

        return $TPLD_BATAL;
    }

    public function dbBatalTransPenerimaanDarahLuarRs($TPDLRS_ID,$RALS_KODE,$KET_BATAL){
        $response = array(
            'status' => FALSE,
            'data' => array(),
            'msg' => 'Data yang dikirim tidak valid!',
        );

        $this->db->trans_begin();
        
        $TPDLRS_BATAL = $this->db->set('tpdlrs_isbatal', '1')
                                ->set('tpdlrs_rals_kode', $RALS_KODE)
                                ->set('tpdlrs_ket_batal', $KET_BATAL)
                                ->set('tpdlrs_bataldate', "CURRENT_TIMESTAMP", false)
                                ->set('tpdlrs_userbatal', $this->session->userdata('userid'))
                                ->where('tpdlrs_id',$TPDLRS_ID)->update('trans_penerimaan_darah_luar_rs');
        
        $TPLD_BATAL = $this->db->set('tpld_is_batal', '1')
                                ->set('tpld_bataldate', "CURRENT_TIMESTAMP", false)
                                ->set('tpld_userbatal', $this->session->userdata('userid'))
                                ->where('tr_pnrm_drh_lrs_tpdlrs_id',$TPDLRS_ID)->update('trans_penerimaan_labu_darah');

        $TPLD = $this->db->select('trans_med_checkup_tmcp_id')
                        ->where('tr_pnrm_drh_lrs_tpdlrs_id',$TPDLRS_ID)
                        ->get('trans_penerimaan_labu_darah')->result();

        $TMCP_IDS = array();
        foreach($TPLD as $row){
            if(!empty($row->trans_med_checkup_tmcp_id)){
                array_push($TMCP_IDS,$row->trans_med_checkup_tmcp_id);
            }
        }

        if(!empty($TMCP_IDS)) {
            $TMCP_BATAL = $this->db->set('tmcp_isbatal', '1')
                                ->set('tmcp_ket_batal', $KET_BATAL)
                                ->set('tmcp_bataldate', "CURRENT_TIMESTAMP", false)
                                ->set('tpbyr_userbatal', $this->session->userdata('userid'))
                                ->where_in('tmcp_id',$TMCP_IDS)->update('trans_med_check_pendonor');
        }
        if ($this->db->trans_status() == TRUE) {
            $this->db->trans_commit();
            $response['status'] = TRUE;
            $response['msg'] = 'Data Berhasil Dibatalkan.';
        } else {
            $this->db->trans_rollback();
        }

        return $response;
    }

    public function dbGetData()
    {
        $sql2 = $this->db->query("select
            tpld.tpld_kode_labu as barcodeKantongDarah,
            trim(tpld.tpld_kode_fisik) as kodeFisik,
            tpld.ref_goldar_rgd_kode as golonganDarahKode,
            rg.rgd_nama as golonganDarahNama,
            tpld.tpld_rhesus as rhesus,
            tpld.ref_jenis_darah_rjdrh_kode as jenisDarahKode,
            -- tpld.tpld_tgl_ed_labu as tglEd,
            rjd.rjdrh_nama as jenisDarahNama,
            to_char(tpld.tpld_tgl_priksa_drh_luar_rs, 'DD-MM-YYYY HH24:MI') as tglPeriksa,
            to_char(tpld.tpld_tgl_aftaf_drh_luar_rs , 'DD-MM-YYYY HH24:MI') as tglAftap,
            to_char(tpld.tpld_tgl_ed_labu , 'DD-MM-YYYY HH24:MI') as tglEd,
            rjd.rjdrh_jenis_waktu as jenisWaktu,
            rjd.rjdrh_masa_ed as masaED,
            tpld.ref_jns_kant_uptd_rjku_kode as jenisKantongDarahKode,
            rjk.rjku_nama as jenisKantongDarahNama,
            trim(tpld.tpld_kode_fisik) as noKantongDarah,
            coalesce(tpld.tpld_is_batal::text, '0') as isBatalPenerimaan,
            tpdlr.tpdlrs_no_permintaan as noPermintaan,
            to_char(tpdlr.tpdlrs_tgl_permintaan , 'DD-MM-YYYY HH24:MI') as tglPermintaan,
            tpdlr.tpdlrs_no_penerimaan as noPenerimaan,
            to_char(tpdlrs_tgl_penerimaan , 'DD-MM-YYYY HH24:MI') as tglJamPenerimaan,
            to_char(tpdlrs_tgl_penerimaan , 'DD-MM-YYYY HH24:MI') as tglPenerimaan,
            tpdlr.tpdlrs_nama_instansi as namaInstansi,
            tpdlr.tpdlrs_nomr as noRm
            from trans_penerimaan_labu_darah tpld
            left join trans_penerimaan_darah_luar_rs tpdlr on tpdlr.tpdlrs_id = tpld.tr_pnrm_drh_lrs_tpdlrs_id
            left join ref_goldar rg on rg.rgd_kode = tpld.ref_goldar_rgd_kode
            left join ref_jenis_darah rjd on rjd.rjdrh_kode = tpld.ref_jenis_darah_rjdrh_kode
            left join ref_jenis_kantong_uptd rjk on rjk.rjku_kode = tpld.ref_jns_kant_uptd_rjku_kode
            where coalesce(tpld.tpld_is_batal::text, '0') != '1'
            and tpld_status_penerimaan = '2'
            -- and to_char(tpdlr.tpdlrs_insertdate, 'DD/MM/YYYY') = to_char(CURRENT_TIMESTAMP, 'DD/MM/YYYY')
            order by tpld.tpld_id desc");
        return $sql2;
    }

    public function dbGetDataTerimaDarah($post)
    {
        $where = "";
        if (!empty($post['TPDLRS_ID'])) {
            $where .= "and tpld.tr_pnrm_drh_lrs_tpdlrs_id = '" . $post['TPDLRS_ID'] . "'";
        }
        if (!empty($post['inputCariTanggalTerimaAwal']) || !empty($post['inputCariTanggalTerimaAkhir'])) {
            if (empty($post['inputCariTanggalTerimaAwal'])) {
                $where .= "and tpdlr.tpdlrs_tgl_penerimaan = to_date('" . $post['inputCariTanggalTerimaAkhir'] . "','DD-MM-YYYY HH24:MI')";
            } else if (empty($post['inputCariTanggalTerimaAkhir'])) {
                $where .= "and tpdlr.tpdlrs_tgl_penerimaan = to_date('" . $post['inputCariTanggalTerimaAwal'] . "','DD-MM-YYYY HH24:MI')";
            } else {
                $where .= "and tpdlr.tpdlrs_tgl_penerimaan between to_date('" . $post['inputCariTanggalTerimaAwal'] . "','DD-MM-YYYY HH24:MI') and to_date('" . $post['inputCariTanggalTerimaAkhir'] . "','DD-MM-YYYY HH24:MI')";
            }
        }
        if (!empty($post['inputCariBarcodeKantongDarah'])) {
            $where .= "and tpld.tpld_kode_labu like '%" . $post['inputCariBarcodeKantongDarah'] . "%'";
        }
        if (!empty($post['inputCariKodeFisik'])) {
            $where .= "and trim(tpld.tpld_kode_fisik) like '%" . trim($post['inputCariKodeFisik']) . "%'";
        }
        if (!empty($post['inputCariGolDarah'])) {
            $where .= "and tpld.ref_goldar_rgd_kode = '" . $post['inputCariGolDarah'] . "'";
        }
        if (isset($post['inputCariKomponenDarah']) && $post['inputCariKomponenDarah'] != '') {
            $where .= "and tpld.ref_jenis_darah_rjdrh_kode = '" . $post['inputCariKomponenDarah'] . "'";
        }
        $sql2 = $this->db->query("select
            tpld.tpld_id as \"idLAbuDarah\",
            tpld.tr_pnrm_drh_lrs_tpdlrs_id as \"IdPenerimaanDarahLuarRs\",
            tpld.tpld_kode_labu as \"barcodeKantongDarah\",
            trim(tpld.tpld_kode_fisik) as \"kodeFisik\",
            tpld.ref_goldar_rgd_kode as \"golonganDarahKode\",
            tpld.trans_med_checkup_tmcp_id as \"transMedCheckupId\",
            rg.rgd_nama as \"golonganDarahNama\",
            tpld.tpld_rhesus as \"rhesus\",
            tpld.ref_jenis_darah_rjdrh_kode as \"jenisDarahKode\",
            rjd.rjdrh_nama as \"jenisDarahNama\",
            to_char(tpld.tpld_tgl_priksa_drh_luar_rs, 'DD-MM-YYYY') as \"tglPeriksa\",
            to_char(tpld.tpld_tgl_priksa_drh_luar_rs, 'HH24:MI') as \"jamPeriksa\",
            to_char(tpld.tpld_tgl_aftaf_drh_luar_rs , 'DD-MM-YYYY') as \"tglAftap\",
            to_char(tpld.tpld_tgl_aftaf_drh_luar_rs , 'HH24:MI') as \"jamAftap\",
            to_char(
                (case
                        when rjd.rjdrh_jenis_waktu = '1' then tpld.tpld_tgl_aftaf_drh_luar_rs + ((rjd.rjdrh_masa_ed/24)|| ' hours')::interval  
                        when rjd.rjdrh_jenis_waktu = '2' then tpld.tpld_tgl_aftaf_drh_luar_rs + (rjd.rjdrh_masa_ed || ' days')::interval
                        when rjd.rjdrh_jenis_waktu = '3' then tpld.tpld_tgl_aftaf_drh_luar_rs + (rjd.rjdrh_masa_ed * 30 || ' days')::interval   
                end)
            , 'DD-MM-YYYY HH24:MI:SS') AS \"tglEd\",
            rjd.rjdrh_jenis_waktu AS \"jenisWaktu\",
            rjd.rjdrh_masa_ed AS \"masaED\",
            tpld.ref_jns_kant_uptd_rjku_kode AS \"jenisKantongDarahKode\",
            rjk.rjku_nama AS \"jenisKantongDarahNama\",
            trim(tpld.tpld_kode_fisik) AS \"noKantongDarah\",
           coalesce(tpld.tpld_is_batal::text, '0') AS \"isBatalPenerimaan\",
            tpdlr.tpdlrs_no_permintaan AS \"noPermintaan\",
            to_char(tpdlr.tpdlrs_tgl_permintaan , 'DD-MM-YYYY') AS \"tglPermintaan\",
            to_char(tpdlr.tpdlrs_tgl_permintaan , 'DD-MM-YYYY HH24:MI') AS \"tglJamPermintaan\",
            tpdlr.tpdlrs_no_penerimaan AS \"noPenerimaan\",
            to_char(tpdlrs_tgl_penerimaan , 'DD-MM-YYYY') AS \"tglPenerimaan\",
            to_char(tpdlrs_tgl_penerimaan , 'DD-MM-YYYY HH24:MI') AS \"tglJamPenerimaan\",
            tpdlr.tpdlrs_nama_instansi AS \"namaInstansi\",
            tpdlr.tpdlrs_nomr AS \"noRm\",
            tpdlr.tpdlrs_nama_penyerah AS \"namaPenyerah\",
            tpdlr.tpdlrs_nama_peg_terima AS \"namaPenerima\",
            tpdlr.mst_peg_mpg_kode_terima AS \"PegawaiPenerimaKode\",
            tpld.tpld_volume_lain AS \"volume\",
            (SELECT coalesce(mpg_gelar_depan || ' ', '') || UPPER(mpg_nama) || coalesce(', ' || mpg_gelar_belakang, '') FROM mst_pegawai WHERE mpg_kode = tpdlr.mst_peg_mpg_kode_terima) AS \"NamaPegawaiPenerima\",
            tpdlr.tpdlrs_is_selesai AS \"isSelesai\",
            mkld.mkld_kode AS \"kodeMerkKantong\",
            tpld.det_mst_kant_labu_drh_dmkld_kd AS \"kodeDetailKantong\"
            from trans_penerimaan_labu_darah tpld
            left join trans_penerimaan_darah_luar_rs tpdlr on tpdlr.tpdlrs_id = tpld.tr_pnrm_drh_lrs_tpdlrs_id
            left join ref_goldar rg on rg.rgd_kode = tpld.ref_goldar_rgd_kode
            left join ref_jenis_darah rjd on rjd.rjdrh_kode = tpld.ref_jenis_darah_rjdrh_kode
            left join ref_jenis_kantong_uptd rjk on rjk.rjku_kode = tpld.ref_jns_kant_uptd_rjku_kode
            left join det_mst_kantong_labu_darah dmkld on dmkld.dmkld_kode = tpld.det_mst_kant_labu_drh_dmkld_kd
            left join mst_kantong_labu_darah mkld on mkld.mkld_kode = dmkld.mst_kant_labu_darah_mkld_kd
            where tpld.tpld_is_batal != '1'
            and tpld_status_penerimaan = '2'
            ".$where."
            order by tpld.tpld_id desc");
        return $sql2;
    }

    public function dbGetSimpanan($params)
    {
        $barcodeKantongDarah = !empty($params['barcodeKantongDarah']) ? $params['barcodeKantongDarah'] : '';
        $golDarah = !empty($params['golDarah']) ? $params['golDarah'] : '';
        $komponenDarah = !empty($params['komponenDarah']) ? $params['komponenDarah'] : '';
        $tanggalAkhir = !empty($params['tanggalAkhir']) ? $params['tanggalAkhir'] : '';
        $tanggalAwal = !empty($params['tanggalAwal']) ? $params['tanggalAwal'] : '';
        $where = '';

        if ($barcodeKantongDarah != '') {
            $where .= "AND TPLD.TPLD_KODE_LABU = '$barcodeKantongDarah'";
        }
        if ($golDarah != '') {
            $where .= "AND TPLD.REF_GOLDAR_RGD_KODE = '$golDarah'";
        }
        if ($komponenDarah != '') {
            $where .= "AND TPLD.REF_JENIS_DARAH_RJDRH_KODE  = '$komponenDarah'";
        }
        $where .= "and tpdlrs_tgl_penerimaan > to_date('$tanggalAwal 00:00:00', 'DD/MM/YYYY HH24:MI:SS') and tpdlrs_tgl_penerimaan <= to_date('$tanggalAkhir 23:59:59', 'DD/MM/YYYY HH24:MI:SS')";
        $sql2 = $this->db->query("select
            tpld.tpld_kode_labu as barcodeKantongDarah,
            trim(tpld.tpld_kode_fisik) as kodeFisik,
            tpld.ref_goldar_rgd_kode as golonganDarahKode,
            rg.rgd_nama as golonganDarahNama,
            tpld.tpld_rhesus as rhesus,
            tpld.ref_jenis_darah_rjdrh_kode as jenisDarahKode,
            tpld.tpld_tgl_ed_labu as tglEd,
            rjd.rjdrh_nama as jenisDarahNama,
            to_char(tpld.tpld_tgl_priksa_drh_luar_rs, 'DD-MM-YYYY HH24:MI') as tglPeriksa,
            to_char(tpld.tpld_tgl_aftaf_drh_luar_rs , 'DD-MM-YYYY HH24:MI') as tglAftap,
            to_char(tpld.tpld_tgl_ed_labu , 'DD-MM-YYYY HH24:MI') as tglEd,
            rjd.rjdrh_jenis_waktu as jenisWaktu,
            rjd.rjdrh_masa_ed as masaED,
            tpld.ref_jns_kant_uptd_rjku_kode as jenisKantongDarahKode,
            rjk.rjku_nama as jenisKantongDarahNama,
            trim(tpld.tpld_kode_fisik) as noKantongDarah,
            coalesce(tpld.tpld_is_batal::text, '0') as isBatalPenerimaan,
            tpdlr.tpdlrs_no_permintaan as noPermintaan,
            to_char(tpdlr.tpdlrs_tgl_permintaan , 'DD-MM-YYYY HH24:MI') as tglPermintaan,
            tpdlr.tpdlrs_no_penerimaan as noPenerimaan,
            to_char(tpdlrs_tgl_penerimaan , 'DD-MM-YYYY HH24:MI') as tglPenerimaan,
            tpdlr.tpdlrs_nama_instansi as namaInstansi,
            tpdlr.tpdlrs_nomr as noRm
            from trans_penerimaan_labu_darah tpld
            left join trans_penerimaan_darah_luar_rs tpdlr on tpdlr.tpdlrs_id = tpld.tr_pnrm_drh_lrs_tpdlrs_id
            left join ref_goldar rg on rg.rgd_kode = tpld.ref_goldar_rgd_kode
            left join ref_jenis_darah rjd on rjd.rjdrh_kode = tpld.ref_jenis_darah_rjdrh_kode
            left join ref_jenis_kantong_uptd rjk on rjk.rjku_kode = tpld.ref_jns_kant_uptd_rjku_kode
            where coalesce(tpld.tpld_is_batal::text, '0') != '1'
            and tpld_status_penerimaan = '2'
            $where
            order by tpld.tpld_id desc");
        return $sql2;
    }

    public function dbGetDataLabuDarah($params)
    {
        $cariBarcodeKantongDarah = !empty($params) ? $params : '';
        $where = '';
        $where .= "and tpld.tpld_kode_labu = '$cariBarcodeKantongDarah'";

        $sql2 = $this->db->query("select
        tpld.tpld_kode_labu as barcodeKantongDarah,
        trim(tpld.tpld_kode_fisik) as kodeFisik,
        tpld.ref_goldar_rgd_kode as golonganDarahKode,
        rg.rgd_nama as golonganDarahNama,
        tpld.tpld_rhesus as rhesusKode,
        case when tpld.tpld_rhesus = 1 then 'POSITIF (+)' else 'NEGATIF (-)' end as rhesus,
        tpld.ref_jenis_darah_rjdrh_kode as jenisDarahKode,
        tpld.tpld_tgl_ed_labu as tglEd,
        rjd.rjdrh_nama as jenisDarahNama,
        to_char(tpld.tpld_tgl_priksa_drh_luar_rs, 'DD-MM-YYYY HH24:MI') as tglPeriksa,
        to_char(tpld.tpld_tgl_aftaf_drh_luar_rs , 'DD-MM-YYYY HH24:MI') as tglAftap,
        to_char(tpld.tpld_tgl_ed_labu , 'DD-MM-YYYY HH24:MI') as tglEd,
        rjd.rjdrh_jenis_waktu as jenisWaktu,
        rjd.rjdrh_masa_ed as masaED,
        tpld.ref_jns_kant_uptd_rjku_kode as jenisKantongDarahKode,
        rjk.rjku_nama as jenisKantongDarahNama,
        trim(tpld.tpld_kode_fisik) as noKantongDarah,
        coalesce(tpld.tpld_is_batal::text, '0') as isBatalPenerimaan,
        tpdlr.tpdlrs_no_permintaan as noPermintaan,
        to_char(tpdlr.tpdlrs_tgl_permintaan , 'DD-MM-YYYY HH24:MI') as tglPermintaan,
        tpdlr.tpdlrs_no_penerimaan as noPenerimaan,
        to_char(tpdlrs_tgl_penerimaan , 'DD-MM-YYYY HH24:MI') as tglPenerimaan,
        tpdlr.tpdlrs_nama_instansi as namaInstansi,
        tpdlr.tpdlrs_nomr as noRm
        from trans_penerimaan_labu_darah tpld
        left join trans_penerimaan_darah_luar_rs tpdlr on tpdlr.tpdlrs_id = tpld.tr_pnrm_drh_lrs_tpdlrs_id
        left join ref_goldar rg on rg.rgd_kode = tpld.ref_goldar_rgd_kode
        left join ref_jenis_darah rjd on rjd.rjdrh_kode = tpld.ref_jenis_darah_rjdrh_kode
        left join ref_jenis_kantong_uptd rjk on rjk.rjku_kode = tpld.ref_jns_kant_uptd_rjku_kode
        where coalesce(tpld.tpld_is_batal::text, '0') != '1'
        and tpld_status_penerimaan = '2'
        $where");
        return $sql2;
    }

    public function dbIsEditAllowed($params)
    {
        $trIdPeriksaDarah = $params['hiddenTrIdPeriksaDarah'];

        $query = $this->db->query("
					select	case when tsld.tsld_kode_labu is not null then '1' else '0' end as \"sudahSkrining\"
							,case when tpld.tpld_status_labu = '4' then '1' else '0' end as \"sudahOlahDarah\"
							,case when tpld.tpld_status_lokasi_labu = '3' then '1' else '0' end as \"sudahDiRuangSimpan\"
							,tmcp_status_apheresis as \"statusApheresis\"
					from trans_med_check_pendonor tmcp
					join (
							select  row_number()
									over (partition by trans_med_checkup_tmcp_id order by sub_tpld.tpld_id asc) as rn
									, sub_tpld.*				
							from trans_penerimaan_labu_darah sub_tpld
					) tpld on tmcp.tmcp_id = tpld.trans_med_checkup_tmcp_id and tpld.rn = '1'
					left join (
							select	row_number()
										over (partition by sub_tsld.tsld_kode_labu, sub_tsld.ref_skrin_tes_drh_rstd_kode order by sub_tsld.tsld_id desc) as rn
									, sub_tsld.*
							from trans_skrining_labu_darah sub_tsld
					) tsld on tsld.tsld_kode_labu = tpld.tpld_kode_labu and tsld.rn = '1'
					where tmcp.tmcp_id = '$trIdPeriksaDarah'
					group by tsld.tsld_kode_labu, tpld.tpld_status_labu, tpld_status_lokasi_labu, tmcp_status_apheresis
				");

        if ($query->num_rows() > 0) {
            return $query->row_array();
        } else {
            $return = array(
                "sudahSkrining" => FALSE,
                "sudahOlahDarah" => FALSE,
                "sudahDiRuangSimpan" => FALSE,
            );
            return $return;
        }
    }

    public function dbGetDataKantongDarah($params) {

        $where = array();

        if (!empty($params)) {

            $barcodeKantongDarah = str_replace('_', '', $params);

            $where[] = "TPLD.TPLD_KODE_LABU = '$barcodeKantongDarah'";
        }

        $clause = " WHERE COALESCE(TPLD_IS_BATAL, 0) = 0 ";

        if (count($where)) {
            $clause .= 'AND ' . implode(' AND ', $where);
        }

        $sql = $this->sqlGetDataKantongDarah();
        $sql .= "
                $clause
                ORDER BY TPLD.TPLD_ID, TPLD.TPLD_TGL_PENERIMAAN DESC, RJD.RJDRH_NAMA
        ";

        $query = $this->db->query($sql);

        return $query;
    }

    function sqlGetDataKantongDarah() {
        $sql = '
            select
                tpld_id "trIdPenerimaanLabuDarah"
                ,tpld_kode_labu "barcodeKantongDarah"
                ,trim(tpld_kode_fisik) "noKantongDarah"
                ,rg.rgd_nama "golonganDarahNama"
                ,rg.rgd_nama || 
                    case
                        when tmcp.tmcp_rhesus = \'1\' then
                            \'(+)\'
                        else
                            \'(-)\'
                    end as "golonganDarahRhesusNama"
                ,rjd.rjdrh_nama "jenisDarahNama"
                ,rjd.rjdrh_kode "jenisDarahKode"
                ,to_char(tpld.tpld_tgl_penerimaan, \'DD-MM-YYYY\') "tanggalTerima"
                ,to_char(tpld.tpld_tgl_penerimaan, \'DD-MM-YYYY HH24:MI:SS\') "tanggalJamTerima"
                ,to_char(tpld.tpld_tgl_penerimaan, \'YYYY-MM-DD HH24:MI:SS\') "sortTanggalTerima"
                ,to_char(tpld.tpld_tgl_penerimaan, \'HH24:MI:SS\') "jamTerima"
                ,to_char(tpld.tpld_tgl_olah, \'DD-MM-YYYY\') "tanggalOlahDarah"
                ,to_char(tpld.tpld_tgl_olah, \'DD-MM-YYYY HH24:MI:SS\') "tanggalJamOlahDarah"
                ,to_char(tpld.tpld_tgl_olah, \'YYYY-MM-DD HH24:MI:SS\') "sortTanggalOlahDarah"
                ,to_char(tpld.tpld_tgl_olah, \'HH24:MI:SS\') "jamOlahDarah"
                ,to_char(tpld.tpld_tgl_aftaf_drh_luar_rs, \'DD-MM-YYYY HH24:MI:SS\') "tanggalJamAftap"
                ,rjdrh_jenis_waktu "jenisWaktu"
                -- "1"=Jam,"2"=Hari,"3"=Bulan
                ,to_char(

                    (case
                        when rjd.rjdrh_jenis_waktu = \'1\' then tpld.tpld_tgl_aftaf_drh_luar_rs + ((rjd.rjdrh_masa_ed || \' hours\')::interval)
                        when rjd.rjdrh_jenis_waktu = \'2\' then tpld.tpld_tgl_aftaf_drh_luar_rs + ((rjd.rjdrh_masa_ed || \' days\')::interval)
                        when rjd.rjdrh_jenis_waktu = \'3\' then tpld.tpld_tgl_aftaf_drh_luar_rs + ((rjd.rjdrh_masa_ed || \' months\')::interval)
                    end)

                , \'DD-MM-YYYY HH24:MI:SS\') "tanggalKadaluarsa"
                -- "1"= Baru, "2"=dimusnahkan,"3"=diberikan ke pasien,"4"=sudah diolah
                ,tpld.tpld_status_labu "statusLabuDarahKode"
                ,(
                    case
                        when tpld.tpld_status_labu = \'1\' then \'Baru\'
                        when tpld.tpld_status_labu = \'2\' then \'Dimusnahkan\'
                        when tpld.tpld_status_labu = \'3\' then \'Diberiksan ke Pasien\'
                        when tpld.tpld_status_labu = \'4\' then \'Sudah Diolah\'
                        else \'-\'
                    end
                ) "statusLabuDarahTeks"
                -- "1"=di ruang karantina,"2"=pengolahan "3"= di ruang penyimpanan, "4"=Cross match,"5"=distribusi
                ,tpld_status_lokasi_labu "statusLokasiLabuDarahKode"
                ,(
                    case
                        when tpld.tpld_status_lokasi_labu  = \'1\' then \'Di Ruang Karantina\'
                        when tpld.tpld_status_lokasi_labu  = \'2\' then \'Proses Pengolahan\'
                        when tpld.tpld_status_lokasi_labu  = \'3\' then \'Di Ruang Penyimpanan\'
                        when tpld.tpld_status_lokasi_labu  = \'4\' then \'Proses Cross Match\'
                        when tpld.tpld_status_lokasi_labu  = \'5\' then \'Distribusi\'
                    end
                ) "statusLokasiLabuDarahTeks"
                ,tpld.ref_jns_kant_uptd_rjku_kode "jenisKantongDarahKode"
                ,rjku.rjku_nama "jenisKantongDarahTeks"
                ,rjku.rjku_jumlah "jumlahKantong"
                ,tpld.mst_ruang_rs_msrrs_kode "ruangSimpanDarahKode"
                ,tpld.tpld_norak "noRakSimpanDarah"
                ,case 
                    when tpld.tpld_status_apheresis != \'1\' then
                        tpld.ref_volume_labu_drh_rvlb_kd 
                    else
                        \'\' || tpld.tpld_volume_lain
                end "volumeLabuDarah"
                ,case 
                    when tpld.tpld_status_apheresis != \'1\' then
                        (
                        select rvld.rvlb_nama
                        from ref_volume_labu_darah rvld
                        where rvld.rvlb_kode = tpld.ref_volume_labu_drh_rvlb_kd 
                        )
                    else
                        \'\' || tpld.tpld_volume_lain
                end "volumeLabuDarahTeks"
                ,tpld_volume_lain "volumeLabuDarahManual"
                ,tmcp.tmcp_id "trIdPeriksaDarah"
                ,case when tsld.tsld_id is not null then \'1\' else \'0\' end as "isSkrining"
                ,tpld_kode_labu_asal "barcodeKantongDarahAsal"
                ,rjd.rjdrh_is_tambah_kantong "isTambahKantong"
                ,tmcp.tmcp_rhesus "rhesusKode"
                ,tmcp.tmcp_nama_petugas_aftap "namaPetugasAftap"
                ,tpld.tpld_status_apheresis "apheresis"
            from trans_penerimaan_labu_darah tpld
            right join (
                select  row_number()
                    over (partition by mst_pend_drh_mpd_no_kartu order by tmcp_tgl_med_check desc) as rn
                    , sub_tmcp.*
                from trans_med_check_pendonor sub_tmcp
                where   coalesce(sub_tmcp.tmcp_isbatal, \'0\') = \'0\'
                    and coalesce(sub_tmcp.tmcp_status_diterima, \'0\') = \'1\'
                    and coalesce(sub_tmcp.tmcp_status_diterima_labu, \'0\') = \'1\'
            ) tmcp on tpld.trans_med_checkup_tmcp_id = tmcp.tmcp_id
            left join ref_jenis_darah rjd on rjd.rjdrh_kode = tpld.ref_jenis_darah_rjdrh_kode
            left join ref_goldar rg on rg.rgd_kode = tmcp.ref_goldar_rgd_kode
            left join ref_jenis_kantong_uptd rjku on tpld.ref_jns_kant_uptd_rjku_kode = rjku.rjku_kode
            left join ( 
                select max(sub_tsld.tsld_id) tsld_id, sub_tsld.tsld_kode_labu 
                from trans_skrining_labu_darah sub_tsld
                group by sub_tsld.tsld_kode_labu
            ) tsld on tsld.tsld_kode_labu = tpld.tpld_kode_labu
            ';

        return $sql;
    }

    public function dbGetRefSkrining($params = array()) {
        $query = $this->db->query("
                    select  rstd.rstd_kode as \"jenisDarahKode\"
                            ,rstd.rstd_nama as \"jenisDarahNama\"
                    from ref_skrining_tes_darah rstd
                    where rstd.rstd_isaktif = '1' and rstd.rstd_tipe = '1'
                    order by rstd.rstd_nama                 
                ");

        return $query;
    }

    public function getAllGolongandarah()
    {
        $this->db->select('rgd_kode, rgd_nama, rgd_nourut, rgd_isaktif, rgd_default');
        $this->db->from('ref_goldar');
        $this->db->order_by("rgd_nourut", "asc");
        $data = $this->db->get();
        return $data;
    }

    public function getPegawai($MPG_KODE){
        $this->db->select("(coalesce(mpg_gelar_depan || ' ', '') || upper(mpg_nama) || coalesce(', ' || mpg_gelar_belakang, '')) as pegawainama", false);
        $this->db->where('mpg_kode',$MPG_KODE);
        return $this->db->get('mst_pegawai');
    }

    public function getListPegawai($type,$key){
        $key = $this->db->escape_str($key);

        if ($type == 'pegawai') {
            $sql = "
                SELECT
                    mp.mpg_kode AS id,
                    trim(concat(
                        coalesce(mp.mpg_gelar_depan || ' ', ''),
                        upper(mp.mpg_nama),
                        coalesce(', ' || mp.mpg_gelar_belakang, ''),
                        ' - ', mp.mpg_nip
                    )) AS text
                FROM mst_pegawai mp
                WHERE mp.mpg_kode != '0'
                AND (lower(mp.mpg_nama) LIKE '%{$key}%' OR mp.mpg_nip LIKE '{$key}%')
                ORDER BY mp.mpg_nama ASC
            ";
            $data = $this->db->query($sql)->result_array();
        } else if($type == 'residen') {
            $this->db->like('lower(mpres_nama)', $key, 'both');
            $this->db->select('mpres_kode as "id"');
            $this->db->select('upper(mpres_nama) as "text"');
            $this->db->from('mst_peg_resident');
            $data = $this->db->get()->result_array();
        } else {
            $data = array();
        }

        return $data;
    }

        /**
     * Create by Nanank
     * 08 November 2019
     * By Pass Insert Data Penerimaan Labu Daah
     * @param  [type] $params [description]
     * @return [type]         [description]
     */
    public function dbInsertDataPenerimanDarah( $params )
    {
        $response =  array(
            "status" => FALSE,
            "message" => "Parameter yang dikirim tidak valid",
            "id_transaksi" => '',
            "no_penerimaan" => '',
            "aksi" => ''
        );

        $arrKodeFisik = array_map(function($v) {
            return strtoupper(trim($v));
        }, array_column($params['dataKtgDrh'], 'KODEFISIK'));

        $arrKodeJenisDarah = array_map(function($v) {
            return strtoupper(trim($v));
        }, array_column($params['dataKtgDrh'], 'JENISDARAHKODE'));
        
        $arrCountValues = array_count_values($arrKodeFisik);
        foreach ($arrCountValues as $key => $value) {
            if($value > 1) {
                $response['message'] = "Terdapat Kode Fisik yang duplikat: ". $key;

                return $response;
            }
        }

    	//pr($params);
    	if( !empty($params) )
    	{
            $this->db->trans_begin();

    		$userId = $this->session->userdata('userid');
	        $this->db->set('tpdlrs_no_permintaan', null);
	        $this->db->set('tpdlrs_tgl_permintaan', "to_date('" . $params['formUtama']['tglPermintaan'] . "', 'DD-MM-YYYY HH24:MI')", false);
	        // $this->db->set('tpdlrs_no_penerimaan', $params['formUtama']['SuratPenerimaan']); 

            $tglPenerimaan = !empty($params['formUtama']['tglPenerimaan'])? $params['formUtama']['tglPenerimaan']: date("d-m-Y H:i");
	        $queryGetNoPenerimaan = $this->db->query("
                select 
                    to_char(to_timestamp('$tglPenerimaan', 'DD-MM-YYYY HH24:MI'),'YYYYMMDD') 
                    || LPAD((COUNT(tpdl.tpdlrs_no_penerimaan) + 1)::text, 4, '0') AS no_penerimaan
                from trans_penerimaan_darah_luar_rs tpdl
                where date_trunc('day', tpdl.tpdlrs_tgl_penerimaan) = date_trunc('day', to_timestamp('$tglPenerimaan', 'DD-MM-YYYY HH24:MI'))
            ");
            $noPenerimaan = $queryGetNoPenerimaan->row()->no_penerimaan;

	        $this->db->set('tpdlrs_no_penerimaan', $noPenerimaan, false); 
	        $this->db->set('tpdlrs_tgl_penerimaan', "to_date('" . $tglPenerimaan . "', 'DD-MM-YYYY HH24:MI')", false);
	        $this->db->set('tpdlrs_nama_instansi', $params['formUtama']['pengirim']);
	        $this->db->set('tpdlrs_nama_penyerah', $params['formUtama']['penyerah']);
	        $this->db->set('mst_peg_mpg_kode_terima', $params['formUtama']['idPenerima']);
	        $this->db->set('tpdlrs_nama_peg_terima', $params['formUtama']['pegawaiPenerimaNama']);
	        //$this->db->set('tpdlrs_nomr', $params['inputCariNoRm']);
	        $this->db->set('tpdlrs_insertdate', 'CURRENT_TIMESTAMP', false);
	        $this->db->set('tpdlrs_userinsert', $userId);
	        $this->db->set('tpdlrs_lastupdate', 'CURRENT_TIMESTAMP', false);
	        $this->db->set('tpdlrs_userupdate', $userId);

	        if( empty($params['formUtama']['idPenerimaanDarahLuarRs']) )
	        {
                // cek duplikat kode fisik kantong darah
                foreach ($arrKodeFisik as $i => $kodeFisik) {
                    $kodeJenisDarah = isset($arrKodeJenisDarah[$i]) ? $arrKodeJenisDarah[$i] : '';
                    if($i == 0) {

                        // nonaktifkan pengecekan jenis darah default atas permintaan uptd 20 juni 2025
                        $this->db->where("
                            (trim(tpld.tpld_kode_fisik) = '{$kodeFisik}'
                            -- nonaktifkan pengecekan jenis darah default atas permintaan uptd 20 juni 2025
                            --and tpld.ref_jenis_darah_rjdrh_kode = '{$kodeJenisDarah}'
                            and tpld.tpld_is_batal = '0')", null, false);
                    } else {
                        $this->db->or_where("
                            (trim(tpld.tpld_kode_fisik) = '{$kodeFisik}'
                            --and tpld.ref_jenis_darah_rjdrh_kode = '{$kodeJenisDarah}'
                            and tpld.tpld_is_batal = '0')", null, false);
                    }
                }
                $this->db->join('ref_jenis_darah rjd', 'rjd.rjdrh_kode = tpld.ref_jenis_darah_rjdrh_kode', 'left');
                $dataPenerimaanKantong = $this->db->get('trans_penerimaan_labu_darah tpld');
    
                if($dataPenerimaanKantong->num_rows() > 0) {
                    $response['message'] = "Kode Fisik Kantong Darah yang Anda masukkan sudah ada di database:<br>";
                    foreach ($dataPenerimaanKantong->result() as $row) {
                        $response['message'] .= "<br> - Kode Fisik: {$row->tpld_kode_fisik} (Jenis Darah: {$row->rjdrh_nama})";
                    }
                    $response['message'] .= "<br><br>Silakan cek ulang data kantong yang Anda masukkan sebelum melanjutkan proses simpan.";

                    return $response;
                }

	        	$status = "insert";
	        	$idTrans = $this->ora_get_sequence("sc_penerimaan_darah_luar_rs");
	        	$this->db->set('tpdlrs_id', $idTrans);
	        	$this->db->set('tpdlrs_isbatal', '0');
	        	$this->db->insert('trans_penerimaan_darah_luar_rs');
	        }
	        else
	        {
	        	$status = "update";
	        	$idTrans = $params['formUtama']['idPenerimaanDarahLuarRs'];
	        	$this->db->where('tpdlrs_id',$idTrans);
	        	$this->db->update('trans_penerimaan_darah_luar_rs');
	        }

	        $dataJenisDarah = $this->getJenisDarah();
	        if( $idTrans )
	        {
	        	foreach($params['dataKtgDrh'] as $data)
	        	{
	        		$jenis_darah = $dataJenisDarah[$data['JENISDARAHKODE']];

	        		$tglAftap = date_reverse($data['TGLAFTAP'])." ".$data['JAMAFTAP'];
	        		$tglExpired = $this->getExpired( $tglAftap, $jenis_darah);

	        		$data['JAMAFTAP'] = !empty($data['JAMAFTAP'])?$data['JAMAFTAP']:'00:00:00';
                $this->db->set('tpld_kode_fisik', trim($data['KODEFISIK']));
		        $this->db->set('tr_pnrm_drh_lrs_tpdlrs_id', $idTrans);
		        $this->db->set('ref_jenis_darah_rjdrh_kode', $data['JENISDARAHKODE']);
		        $this->db->set('tpld_status_penerimaan', "2"); // "1"= dari UPTD,"2"=Dari RS/Faskes lain
		        $this->db->set('tpld_status_labu', "1"); // '"1"= Baru, "2"=dimusnahkan,"3"=diberikan ke pasien,"4"=sudah diolah'
		        $this->db->set('tpld_status_lokasi_labu', "3"); // '"1"=di ruang karantina,"2"=pengolahan "3"= di ruang penyimpanan, "4"=Cross match,"5"=distribusi'
		        $this->db->set('tpld_tgl_penerimaan', "to_timestamp('" . $tglPenerimaan . "', 'DD-MM-YYYY HH24:MI')", false);
		        $this->db->set('tpld_tgl_olah', "CURRENT_TIMESTAMP", false);
		        $this->db->set('tpld_tgl_mutasi_terakhir', "CURRENT_TIMESTAMP", false);
		        // $this->db->set('tpld_tgl_ed_labu', "to_timestamp('" . $params['TGLED'] . "', 'DD-MM-YYYY')", false);
		        $this->db->set('ref_jns_kant_uptd_rjku_kode', $data['JENISKANTONGDARAH']);
		        $this->db->set('ref_goldar_rgd_kode', $data['GOLONGANDARAHKODE']);
		        $this->db->set('tpld_volume_lain', $data['VOLUME']);
		        $this->db->set('tpld_rhesus', $data['RHESUS']);
		        #$this->db->set('trans_med_checkup_tmcp_id', $params['MAX']);
		        $this->db->set('tpld_tgl_aftaf_drh_luar_rs', "to_timestamp('" . $data['TGLAFTAP'] . " ". $data['JAMAFTAP'] ."', 'DD-MM-YYYY HH24:MI:SS')", false);
		        //$this->db->set('tpld_tgl_priksa_drh_luar_rs', "to_timestamp('" . $data['TGLPERIKSA'] . " " . $data['JAMPERIKSA'] . "', 'DD-MM-YYYY HH24:MI')", false);
		        $this->db->set('det_mst_kant_labu_drh_dmkld_kd', $params['formUtama']['kodeDetailKantong']);

			        if( !empty($tglExpired) ){
			        	$this->db->set('tpld_tgl_ed_labu', "to_timestamp('" .$tglExpired. " 00:00:00', 'DD-MM-YYYY HH24:MI:SS')", false);
			        }
			        
			        $this->db->set('tpld_lastupdate', "CURRENT_TIMESTAMP", false);
			        $this->db->set('tpld_userupdate', $userId);
			        $this->db->set('tpld_status_apheresis', '0');
			        $this->db->set('tpld_is_ppk_lain', '0');
			        $this->db->set('tpld_status_release', '0');
			        $this->db->set('tpld_is_for_fractionation', '0');

	        		if( $status == "insert" )
	        		{
	        			$idTransTerima = $this->ora_get_sequence("sc_trans_penerimaan_labu");
	        			$generateBarcode = "f_get_no_labu_darah ('" .$data['JENISDARAHKODE']. "', f_get_no_labu_darah ('0', null, null),'0')";
			        	$this->db->set('tpld_kode_labu', $generateBarcode, false);
			        	$this->db->set('tpld_insertdate', "CURRENT_TIMESTAMP", false);
			        	$this->db->set('tpld_userinsert', $userId);
			        	$this->db->set('tpld_id', $idTransTerima);
			        	$this->db->set('tpld_is_batal', '0');
			        	$this->db->insert('trans_penerimaan_labu_darah');
	        		}
	        		else
	        		{
	        			$idTransTerima = $data['this_id'];
	        			if( !empty($idTransTerima) )
	        			{
	        			$this->db->where('tpld_id', $idTransTerima);
		        		$this->db->update('trans_penerimaan_labu_darah');
	        		}
	        		else
	        		{
	        			$idTransTerima = $this->ora_get_sequence("sc_trans_penerimaan_labu");
		        		$generateBarcode = "f_get_no_labu_darah ('" .$data['JENISDARAHKODE']. "', f_get_no_labu_darah ('0', null, null),'0')";
			        	$this->db->set('tpld_kode_labu', $generateBarcode, false);
			        	$this->db->set('tpld_insertdate', "CURRENT_TIMESTAMP", false);
			        	$this->db->set('tpld_userinsert', $userId);
			        	$this->db->set('tpld_is_batal', '0');
			        	$this->db->set('tpld_id', $idTransTerima);
			        	$this->db->insert('trans_penerimaan_labu_darah');
	        	}
	        }
	        	}
	        }

	        if( $this->db->trans_status() === TRUE )
	        {
	        	$this->db->trans_commit();
	        	return array(
	        		"status" => TRUE,
	        		"message" => "Data berhasil disimpan",
	        		"id_transaksi" => $idTrans,
	        		"no_penerimaan" => $noPenerimaan,
	        		"aksi" => $status
	        	);
	        }
	        else
	        {
	        	$this->db->trans_rollback();
	        	return array(
	        		"status" => FALSE,
	        		"message" => "Data gagal disimpan",
	        		"id_transaksi" => $idTrans,
	        		"no_penerimaan" => $noPenerimaan,
	        		"aksi" => $status
	        	);
	        }

    	}
    }

    public function deleteLabu( $barcode )
    {
    	$this->db->trans_begin();
    	$this->db->set('tpld_lastupdate', "CURRENT_TIMESTAMP", false);
		$this->db->set('tpld_userupdate', $this->session->userdata("userid"));
    	$this->db->set("tpld_is_batal","1");
    	$this->db->set("tpld_bataldate","CURRENT_TIMESTAMP", false);
    	$this->db->set("tpld_userbatal",$this->session->userdata("userid"));
    	$this->db->where('tpld_kode_labu', $barcode);
		$this->db->update('trans_penerimaan_labu_darah');

		if($this->db->trans_status() === TRUE){
			$this->db->trans_commit();
			$response = array("status" => 1, "message" => "Berhasil hapus data");
		}else{
			$this->db->trans_rollback();
			$response = array("status" => 0, "message" => "Gagal hapus data");
		}
		return $response;
    }

    public function getDataKantongDarah( $params )
    {
    	$where = "";
    	if( !empty($params['kode_barcode']) ){
    		if( is_array($params['kode_barcode']) ){
    			$clause[] = "TPLD.TPLD_KODE_LABU IN ('" .implode("', '", $params['kode_barcode']). "')";
    		}else{
    			$clause[] = "TPLD.TPLD_KODE_LABU = " .$params['kode_barcode']. "";
    		}
    	}

    	if( isset($clause) ){
    		$where = "WHERE " . implode(" AND ", $clause);
    	}

    	$query = $this->db->query("select
		        tpld.tpld_id
		        ,tpld.tpld_kode_labu as nomor_barcode
		        ,trim(tpld.tpld_kode_fisik) as nomor_kantong
		        ,rg.rgd_nama as nama_goldar
		        ,rg.rgd_nama || 
		            case
		                when tpld.tpld_rhesus = '1' then
		                    '(+)'
		                else
		                    '(-)'
		            end as rhesus
		        ,rjd.rjdrh_nama as nama_jenis_darah
		        ,rjd.rjdrh_kode as kode_jenis_darah
		        ,to_char(tpld.tpld_tgl_penerimaan, 'DD-MM-YYYY') as tanggal_terima
		        ,to_char(tpld.tpld_tgl_penerimaan, 'DD-MM-YYYY HH24:MI:SS') as jam_terima
		        ,to_char(tpld.tpld_tgl_penerimaan, 'YYYY-MM-DD HH24:MI:SS') as tanggal_terima_darah
		        ,to_char(tpld.tpld_tgl_olah, 'DD-MM-YYYY') as tanggal_olah_darah
		        ,to_char(tpld.tpld_tgl_aftaf_drh_luar_rs, 'DD-MM-YYYY HH24:MI:SS') as tanggal_aftap
		        ,rjdrh_jenis_waktu as jenis_waktu
		        ,to_char(

		                (case
		                        when rjd.rjdrh_jenis_waktu = '1' then tpld.tpld_tgl_aftaf_drh_luar_rs + ((rjd.rjdrh_masa_ed || ' hours')::interval)
		                        when rjd.rjdrh_jenis_waktu = '2' then tpld.tpld_tgl_aftaf_drh_luar_rs + ((rjd.rjdrh_masa_ed || ' days')::interval)
		                        when rjd.rjdrh_jenis_waktu = '3' then tpld.tpld_tgl_aftaf_drh_luar_rs + ((rjd.rjdrh_masa_ed || ' months')::interval)
		                end)

		        , 'DD-MM-YYYY HH24:MI:SS') as tanggal_kadaluarsa
		        ,tpld.tpld_status_labu as kode_status_labu
		        ,(
		            case
		                when tpld.tpld_status_labu = '1' then 'Baru'
		                when tpld.tpld_status_labu = '2' then 'Dimusnahkan'
		                when tpld.tpld_status_labu = '3' then 'Diberiksan ke Pasien'
		                when tpld.tpld_status_labu = '4' then 'Sudah Diolah'
		                else '-'
		            end
		        ) as status_labu
		        ,tpld_status_lokasi_labu as kode_lokasi_labu
		        ,(
		            case
		                when tpld.tpld_status_lokasi_labu  = '1' then 'Di Ruang Karantina'
		                when tpld.tpld_status_lokasi_labu  = '2' then 'Proses Pengolahan'
		                when tpld.tpld_status_lokasi_labu  = '3' then 'Di Ruang Penyimpanan'
		                when tpld.tpld_status_lokasi_labu  = '4' then 'Proses Cross Match'
		                when tpld.tpld_status_lokasi_labu  = '5' then 'Distribusi'
		            end
		        ) as lokasi_labu
		        ,tpld.ref_jns_kant_uptd_rjku_kode as kode_jenis_kantong
		        ,rjku.rjku_nama as nama_jenis_kantong
		        ,rjku.rjku_jumlah as jumlah_kantong
		        ,tpld.mst_ruang_rs_msrrs_kode as kode_ruang_simpan
		        ,tpld.tpld_norak as nomor_rak
		        ,case 
		            when tpld.tpld_status_apheresis != '1' then tpld.ref_volume_labu_drh_rvlb_kd 
		            else '' || tpld.tpld_volume_lain
		        end as kode_volume_darah
		        ,case 
		            when tpld.tpld_status_apheresis != '1' then (select rvld.rvlb_nama from ref_volume_labu_darah rvld where rvld.rvlb_kode = tpld.ref_volume_labu_drh_rvlb_kd)
		            else '' || tpld.tpld_volume_lain
		        end as nama_volume_darah
		        ,tpld_volume_lain as volume_darah_lain
		        ,case when coalesce(tsld.total_skrining,0) > 0 then '1' else '0' end status_skrining
		        ,tpld_kode_labu_asal as barcode_asal
		        ,coalesce(rjd.rjdrh_is_tambah_kantong,0) as status_tambah_kantong
		        ,tpld.tpld_status_apheresis as status_apheresis
		        ,tpdlrs.tpdlrs_id
		        ,tpdlrs.tpdlrs_no_permintaan
		        ,tpdlrs.tpdlrs_tgl_permintaan
		        ,tpdlrs.tpdlrs_no_penerimaan
		        ,tpdlrs.tpdlrs_tgl_penerimaan
		        ,tpdlrs.tpdlrs_nama_instansi
            from trans_penerimaan_labu_darah tpld
            left join trans_penerimaan_darah_luar_rs tpdlrs on tpdlrs.tpdlrs_id = tpld.tr_pnrm_drh_lrs_tpdlrs_id
            left join ref_jenis_darah rjd on rjd.rjdrh_kode = tpld.ref_jenis_darah_rjdrh_kode
            left join ref_goldar rg on rg.rgd_kode = tpld.ref_goldar_rgd_kode
            left join ref_jenis_kantong_uptd rjku on tpld.ref_jns_kant_uptd_rjku_kode = rjku.rjku_kode
            left join ( 
                select
                    count(*) as total_skrining,
                    tsld.tsld_kode_labu
                from trans_skrining_labu_darah tsld 
                group by tsld.tsld_kode_labu
            ) tsld on tsld.tsld_kode_labu = tpld.tpld_kode_labu
            {$where}");
	    return $query;
    }

    public function getJenisDarah()
    {
    	$query = $this->db->query("select 
			rjdrh_kode,
			rjdrh_nama,
			rjdrh_jenis_waktu,
			rjdrh_masa_ed 
		from ref_jenis_darah where coalesce(rjdrh_isaktif,'0') = '1'");
		
		$data = array();
		foreach($query->result() as $row){
			$data[$row->rjdrh_kode] = array(
				"type" => $row->rjdrh_jenis_waktu,
				"lama" => $row->rjdrh_masa_ed
			);
		}

		return $data;
    }

    public function getExpired( $tglAftap, $data )
    {
    	$lama = $data['lama'];
    	$expired = '';
    	switch($data['type'])
    	{
    		# Jam
    		case '1':
    			$expired = date('d-m-Y', strtotime($tglAftap. ' + ' .$lama. ' hours'));
    		break;

    		# Hari
    		case '2':
    			$expired = date('d-m-Y', strtotime($tglAftap. ' + ' .$lama. ' days'));
    		break;

    		# Bulan
    		case '3':
    			$expired = date('d-m-Y', strtotime($tglAftap. ' + ' .$lama. ' month'));
    		break;
    	}
    	return $expired;
    }

    public function dbGetInstansiUptd($params = array()) {
        $criteria = array();
        if(!empty($params['jenisPpk'])) {
            $jenisPpk = $params['jenisPpk'];
            $criteria[] = "MP.REF_JENIS_PPK_RJPPK_KODE = '$jenisPpk'";
        }

        $addWhere = "";
        if(!empty($criteria)) {
            $addWhere .= " AND " . implode(" AND ",$criteria);
        }


        $query = $this->db->query("
            SELECT *
            FROM MST_PPKRS MP
            WHERE 
                MP.MPPKRS_ISAKTIF = '1'
                $addWhere
        ");

        return $query;

    }

}

/*
 * End of file trans_aftap_model.php
 * Location: /application/modules/uptd/models/
 */