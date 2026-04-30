<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mst_dok_spesialis extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->helper('reg_rawat_inap_helper');
        $model = array('menu_model', 'master/mst_dok_spesialis_model', 'registrasi/reg_rawat_inap_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

    public function index() {
        $this->menu['active'] = 500;
        $params = array(":ptipe" => "all",
            ":pparam" => '',
            ":pcursor" => "");
        $data['data'] = $this->mst_dok_spesialis_model->view($params);
        $data['statusPegawai'] = $this->mst_dok_spesialis_model->getStatusPegawai();
        $data['spesialis'] = $this->mst_dok_spesialis_model->getSpesialis();
        $this->log_activity('view master dok_spesialis', '', $this->session->userdata('username'), 'master dok_spesialis', 'master', $_SERVER['REMOTE_ADDR'], '1');
        $this->render('master/mst_dok_spesialis', $data, $this->menu);
    }

    public function save() {
        // insert section
        /*         * ************************************************************************ */
        // create
        if (!empty($_POST['aksi']) && $_POST['aksi'] == 'create') {
            $issukses = '0';
            $paramsPegawai = array(
                ':pTipe' => 'input',
                ':pKode' => $_POST['kode'],
                ':pTipePgw' => '1',
                ':pHandkey' => '0',
                ':pGelarDpn' => !empty($_POST['gelarDepan'])?$_POST['gelarDepan']: '-',
                ':pGelarBlk' => !empty($_POST['gelarBelakang'])?$_POST['gelarBelakang']:'-',
                ':pNama' => !empty($_POST['nama'])?$_POST['nama']:'-',
                ':pNick' => '-',
                ':pNip' => !empty($_POST['nip'])?$_POST['nip']:'-',
                ':pNoKtp' => !empty($_POST['noKtp'])?$_POST['noKtp']:'-',
                ':pNoAskes' => !empty($_POST['noAskes'])?$_POST['noAskes']:'-',
                ':pAlamat' => !empty($_POST['alamat'])?$_POST['alamat']:'-',
                ':pKodepos' => !empty($_POST['kodePos'])?$_POST['kodePos']:'-',
                ':pJk' => !empty($_POST['jenisKelamin'])?$_POST['jenisKelamin']:'L',
                ':pTinggi' => 0,
                ':pBerat' => 0,
                ':pNoTelp' => '-',
                ':pNoHp' => !empty($_POST['noHp'])?$_POST['noHp']:'-',
                ':pNoHp2' => '-',
                ':pNoSkCpns' => '-',
                ':pNoSkPns' => '-',
                ':pEmail' => '-',
                ':pFoto' => '-',
                ':pIsAktif' => '1',
                ':pUserUpdate' => $this->session->userdata('userid'),
                ':pJenisPgw' => '01',
                ':pStatusPgw' => $_POST['statusPegawai'],
                ':pKelurahan' => $_POST['kelurahan'],
                ':pAgama' => $_POST['agama'],
                ':pMarital' => '1',
                ':pGoldar' => '1',
                ':pSmf' => $_POST['smf'],
                ':retval' => ''
            );
            $params = array(
                ':pTipe' => 'input',
                ':pKodePgw' => $_POST['kode'],
                ':pKodeSpes' => $_POST['spesialis'],
                ':pUtamaStat' => '0',
                ':pUserUpdate' => $this->session->userdata('userid'),
                ':retval' => '',
            );

            $insert = $this->mst_dok_spesialis_model->store_proc_pegawai($paramsPegawai);
            $insert2 = $this->mst_dok_spesialis_model->store_proc_dokter_spesialis($params);
            if ($insert == '1' && $insert2 == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data master dokter berhasil disimpan');
            } else {
                $error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah master dok_spesialis', serialize($date), $this->session->userdata('username'), 'master dok_spesialis', 'master', $_SERVER['REMOTE_ADDR'], $issukses);

            // end of insert section
            /*             * ************************************************************************ */


            // update section
            /*             * ************************************************************************ */
        } else if (isset($_POST['aksi']) && $_POST['aksi'] == 'update') {
            $issukses = '0';
            $paramsPegawai = array(
                ':pTipe' => 'input',
                ':pKode' => $_POST['kode'],
                ':pTipePgw' => '1',
                ':pHandkey' => '0',
                ':pGelarDpn' => !empty($_POST['gelarDepan'])?$_POST['gelarDepan']: '-',
                ':pGelarBlk' => !empty($_POST['gelarBelakang'])?$_POST['gelarBelakang']:'-',
                ':pNama' => !empty($_POST['nama'])?$_POST['nama']:'-',
                ':pNick' => '-',
                ':pNip' => !empty($_POST['nip'])?$_POST['nip']:'-',
                ':pNoKtp' => !empty($_POST['noKtp'])?$_POST['noKtp']:'-',
                ':pNoAskes' => !empty($_POST['noAskes'])?$_POST['noAskes']:'-',
                ':pAlamat' => !empty($_POST['alamat'])?$_POST['alamat']:'-',
                ':pKodepos' => !empty($_POST['kodePos'])?$_POST['kodePos']:'-',
                ':pJk' => !empty($_POST['jenisKelamin'])?$_POST['jenisKelamin']:'L',
                ':pTinggi' => 0,
                ':pBerat' => 0,
                ':pNoTelp' => '-',
                ':pNoHp' => !empty($_POST['noHp'])?$_POST['noHp']:'-',
                ':pNoHp2' => '-',
                ':pNoSkCpns' => '-',
                ':pNoSkPns' => '-',
                ':pEmail' => '-',
                ':pFoto' => '-',
                ':pIsAktif' => '1',
                ':pUserUpdate' => $this->session->userdata('userid'),
                ':pJenisPgw' => '01',
                ':pStatusPgw' => $_POST['statusPegawai'],
                ':pKelurahan' => $_POST['kelurahan'],
                ':pAgama' => $_POST['agama'],
                ':pMarital' => '1',
                ':pGoldar' => '1',
                ':pSmf' => $_POST['smf'],
                ':retval' => ''
            );
            $params = array(
                ':pTipe' => 'edit',
                ':pKodePgw' => $_POST['kode'],
                ':pKodeSpes' => $_POST['spesialis'],
                ':pUtamaStat' => '0',
                ':pUserUpdate' => $this->session->userdata('userid'),
                ':retval' => '',
            );

            $update = $this->mst_dok_spesialis_model->store_proc_pegawai($paramsPegawai);
            $update2 = $this->mst_dok_spesialis_model->store_proc_dokter_spesialis($params);
            if ($update == '1' && $update2 == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data master dok_spesialis berhasil diubah');
            } else {
                $error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('edit master dok_spesialis', $_POST['nama'], $this->session->userdata('username'), 'master dok_spesialis', 'master', $_SERVER['REMOTE_ADDR'], $issukses);
        }
        redirect('master/mst_dok_spesialis');
        // end of update section
        /*         * ************************************************************************ */
    }

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
            $issukses = '0';
            $id = $_POST['id'];
            $xSpes = explode('|', $_POST['kdSpes']);
            // kode spesialisasi
            $idSpes = $xSpes[1];
            $params = array(
                ':pTipe' => 'delete',
                ':pKode' => $id,
                ':pTipePgw' => '',
                ':pHandkey' => '',
                ':pGelarDpn' => '',
                ':pGelarBlk' => '',
                ':pNama' => '',
                ':pNick' => '',
                ':pNip' => '',
                ':pNoKtp' => '',
                ':pNoAskes' => '',
                ':pAlamat' => '',
                ':pKodepos' => '',
                ':pJk' => '',
                ':pTinggi' => '',
                ':pBerat' => '',
                ':pNoTelp' => '',
                ':pNoHp' => '',
                ':pNoHp2' => '',
                ':pNoSkCpns' => '',
                ':pNoSkPns' => '',
                ':pEmail' => '',
                ':pFoto' => '',
                ':pIsAktif' => '',
                ':pUserUpdate' => '',
                ':pJenisPgw' => '',
                ':pStatusPgw' => '',
                ':pKelurahan' => '',
                ':pAgama' => '',
                ':pMarital' => '',
                ':pGoldar' => '1',
                ':pSmf' => '',
                ':retval' => ''
            );
            $params2 = array(
                ':pTipe' => 'delete',
                ':pKodePgw' => $id,
                ':pKodeSpes' => $idSpes,
                ':pUtamaStat' => '',
                ':pUserUpdate' => '',
                ':retval' => '',
            );
            $del2 = $this->mst_dok_spesialis_model->store_proc_dokter_spesialis($params2);
            $del = $this->mst_dok_spesialis_model->store_proc_pegawai($params);
            if ($del == '1' && $del2 == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data master dok_spesialis berhasil dihapus');
            } else {
                $error = getOraError($del);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('delete master dok_spesialis', $_POST['id'], $this->session->userdata('username'), 'master dok_spesialis', 'master', $_SERVER['REMOTE_ADDR'], $issukses);
        }
    }

    // end of delete section
    /*     * ************************************************************************ */


    // search section
    /*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = strtolower($_POST['key']);
            $params = array(":ptipe" => "byname",
                ":pparam" => '%' . $key . '%',
                ":pcursor" => "");
            $this->menu['active'] = 500;
            $data['data'] = $this->mst_dok_spesialis_model->view($params);
            $data['statusPegawai'] = $this->mst_dok_spesialis_model->getStatusPegawai();
            $data['spesialis'] = $this->mst_dok_spesialis_model->getSpesialis();
            $this->log_activity('cari master dok_spesialis', $_POST['key'], $this->session->userdata('username'), 'master dok_spesialis', 'master', $_SERVER['REMOTE_ADDR'], '1');
            $this->render('master/mst_dok_spesialis', $data, $this->menu);
        } else {
            redirect('master/mst_dok_spesialis');
        }
    }

//   
    // end of search section
    /*     * ************************************************************************ */

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $params = array(":ptipe" => "byid",
                ":pparam" => $id,
                ":pcursor" => "");
            $data = $this->mst_dok_spesialis_model->view($params);
            while ($row = oci_fetch_array($data, OCI_RETURN_LOBS)) {

                $kode = explode('|', $row['MST_PEGAWAI_MPG_KODE']);
                $re_data = array(
                    'kode' => $kode[0],
                    'nama' => $row['MPG_NAMA'],
                    'gelarDepan' => $row['MPG_GELAR_DEPAN'],
                    'gelarBelakang' => $row['MPG_GELAR_BELAKANG'],
                    'agama' => $row['REF_AGAMA_RAG_KODE'],
                    'jenisKelamin' => $row['MPG_JK'],
                    'statusPegawai' => $row['MPG_TIPE_PEGAWAI'],
                    'nip' => $row['MPG_NIP'],
                    'noKtp' => $row['MPG_NOKTP'],
                    'noAskes' => $row['MPG_NOASKES'],
                    'alamat' => $row['MPG_ALAMAT'],
                    'propinsi' => $row['RPR_KODE'],
                    'kotakab' => $row['RKO_KODE'],
                    'kecamatan' => $row['RKC_KODE'],
                    'kelurahan' => $row['RKL_KODE'],
                    'kodePos' => $row['MPG_KODEPOS'],
                    'noHp' => $row['MPG_NO_TELP'],
                    'smf' => $row['MSMF_KODE'],
                    'kdSpesialis' => $row['REF_SPESIALIS_RPPS_KODE'],
                    'utamaStat' => $row['MDSP_UTAMA_STATUS']
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('master/mst_dok_spesialis');
        }
    }

    function loadKabupaten() {
        if (!empty($_POST['key'])) {
            $key = strtolower($_POST['key']);
            $type = $_POST['type'];
            $data = $this->reg_rawat_inap_model->getKabupatenByPropinsi($key);
            echo '<select name="kabupaten' . $type . '" id="inputKabupaten' . $type . '">';
            echo '<option value="">...</option>';
            while ($row = oci_fetch_array($data, OCI_RETURN_LOBS)) {
                if (!empty($row['RKO_NAMA'])) {
                    echo '<option value="' . $row['RKO_KODE'] . '">' . $row['RKO_NAMA'] . '</option>';
                }
            }
            echo '</select>';
        }
    }

    function loadKecamatan() {
        if (!empty($_POST['key'])) {
            $key = strtolower($_POST['key']);
            $type = $_POST['type'];
            $data = $this->reg_rawat_inap_model->getKecamatanByKabupaten($key);
            echo '<select name="kecamatan' . $type . '" id="inputKecamatan' . $type . '">';
            echo '<option value="">...</option>';
            while ($row = oci_fetch_array($data, OCI_RETURN_LOBS)) {
                if (!empty($row['RKC_NAMA'])) {
                    echo '<option value="' . $row['RKC_KODE'] . '">' . $row['RKC_NAMA'] . '</option>';
                }
            }
            echo '</select>';
        }
    }

    function loadKelurahan() {
        if (!empty($_POST['key'])) {
            $key = strtolower($_POST['key']);
            $type = $_POST['type'];
            $data = $this->reg_rawat_inap_model->getKelurahanByKecamatan($key);
            echo '<select name="kelurahan' . $type . '" id="inputKelurahan' . $type . '">';
            echo '<option value="">...</option>';
            while ($row = oci_fetch_array($data, OCI_RETURN_LOBS)) {
                if (!empty($row['RKL_NAMA'])) {
                    echo '<option value="' . $row['RKL_KODE'] . '">' . $row['RKL_NAMA'] . '</option>';
                }
            }
            echo '</select>';
        }
    }

}

/*
     * file: mst_dok_spesialis.php
     * location: application/controllers/master/
     */
