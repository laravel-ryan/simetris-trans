<?php
/*
* Created By  : Ibnu Hermawan
* History     :    
* - Version 0.8 : 2014-12-02 ambil data bank (Tri Adi) 
* - Version 0.7 : 2014-11-19 tambah combo shift kasir (Tri Adi) 
* - Version 0.6 : 2014-11-19 tambah supervisor kasir (Tri Adi)
* - Version 0.5 : 2014-10-30 tambah load data deposit per no RM (Tri Adi)
* - Version 0.4 : 2014-10-30 tambah format noRM, noreg, desimal (Tri Adi) 
* - Version 0.3 : 2014-10-30 tambah combo jenis ply, load data RS (Tri Adi) 
* - Version 0.2 : 2014-07-16 Adds Kasir, Kasir Bank. 
* - Version 0.1 : 2014-07-15 Class Modified. 
*/

/**
 * <p>GET NAMA LENGKAP USER. </p>
 */
if (!function_exists('getNamaLengkapUser')) {
    function getNamaLengkapUser($userId) {
        $ci = & get_instance();
        $ci->load->model('administrasi/profil_model');
        $dt = $ci->profil_model->getUserById($userId);
        while ($row = oci_fetch_array($dt, OCI_RETURN_LOBS))
        {
            $nama = !empty($row['MU_NAMALENGKAP']) ? $row['MU_NAMALENGKAP'] : '';
        }
        return $nama;
    }
}

/**
 * <p>LIST SEMUA DATA KASIR. </p>
 * If login account not administrator kasir, show login account kasir.
 */
if (!function_exists('showDropdownKasir')) {
    function showDropdownKasir($kasirUser, $viewAll = false) {
        $ci = & get_instance();
        $ci->load->model(array('kasir/kasir_model'));
        $adminGroup = $ci->kasir_model->getIdAdmin();
        $isAdmin = ($adminGroup == '1') ? true : false;
        
        if ($isAdmin || $viewAll)
        {
            $data =$ci->kasir_model->getAllKasir();
            $html = "<option value=''>-- ALL --</option>";
            foreach ($data as $row)
            {
                $html .= "<option value='" . $row->MU_USERID . "'>" . strtoupper($row->MU_NAMALENGKAP) . " - " . $row->MU_USERNAME . "</option>";
            }
        }
        else
        {
            $isSpv = false;
            $spvGroup = $ci->kasir_model->getKasirBySpv($kasirUser['userid']);
            $html = "<option value='id_kasir_val'>-- ALL --</option>";
            $id_kasir_val = '';
            foreach ($spvGroup as $row)
            {
                $html .= "<option value='" . $row->MU_USERID . "'>" . strtoupper($row->MU_NAMALENGKAP) . " - " . $row->MU_USERNAME . "</option>";
                $isSpv = true;
                if ($id_kasir_val !== '') {
                    $id_kasir_val .= ',';
                }
                $id_kasir_val .= $row->MU_USERID;
            }
            if (!$isSpv) 
            {
                $html = "<option value='" . $kasirUser['userid'] . "' selected>"
                    . $kasirUser['fullname'] . " - " . $kasirUser['username'] . "</option>";
            } else {
                $html = str_replace('id_kasir_val', $id_kasir_val, $html);
            }
        }

        return $html;
    }
}

/**
 * <p>LIST SEMUA DATA KASIR BANK. </p>
 * If login account not administrator kasir Bank, show login account kasir Bank.
 */
if (!function_exists('showDropdownKasirBank')) {
    function showDropdownKasirBank($kasirBank, $kodeBank = '') {
        $ci = & get_instance();
        $ci->load->model(array('kasir/kasir_model'));
        $adminGroup = $ci->kasir_model->getIdAdmin();
        $isAdmin = ($adminGroup == '1') ? true : false;

        if ($isAdmin)
        {
            $data =$ci->kasir_model->getAllKasirBank();
            $html = "<option value=''>-- ALL --</option>";
            foreach ($data as $row)
            {
                if ($kodeBank == '' || ($kodeBank != '' && $kodeBank == $row->MST_BANK_MBA_KODE)) {
                    $html .= "<option value='" . $row->MU_USERID . "'>" . strtoupper($row->MU_NAMALENGKAP) . " - " . $row->MU_USERNAME . "</option>";
                }
            }
        }
        else
        {
            $html = "<option value='" . $kasirBank['userid'] . "' selected>"
                    . $kasirBank['fullname'] . " - " . $kasirBank['username'] . "</option>";
        }

        return $html;
    }
}

/**
 * <p>LIST SEMUA ALASAN PEMBATALAN</p>
 * $isBayar = true : alasan batal untuk jenis transaksi pembayaran saja
 * $isBayar = false / kosong : semua alasan batal
 */
if (!function_exists('showComboAlasanBatal')) {
    function showComboAlasanBatal($isBayar = false, $jnsBatal = '') {
        $ci = & get_instance();
        $ci->load->model(array('kasir/kasir_model'));
        $html = '<option value="">...</option>';
        
        if ($isBayar) {
            $data = $ci->kasir_model->getAlasanBatalBayar();
        } else {
            $data = $ci->kasir_model->getAlasanBatal($jnsBatal);
        }
        
        foreach ($data->result() as $row) {
            $html .= '<option value="' . $row->RALS_KODE . '">' . $row->RALS_NAMA . '</option>';
        }
        
        return $html;
    }
}

/**
 * <p>LIST SEMUA KODE BANK. </p>
 */
if (!function_exists('showDropdownBank')) {
    function showDropdownBank() {
        $ci = & get_instance();
        $ci->load->model('kasir/kasir_model');
        $list = $ci->kasir_model->getAllBank();

        foreach ($list->result() as $row) {
            echo '<option value="' . $row->MBA_KODE . '">' . $row->MBA_NAMA . '</option>';
        }
    }
}

/**
 * <p>LIST SEMUA KODE BANK. </p>
 */
if (!function_exists('showDropdownAllBank')) {
    function showDropdownAllBank() {
        $ci = & get_instance();
        
        $adminGroup = $ci->kasir_model->getIdAdmin();
        $isAdmin = ($adminGroup == '1') ? true : false;

        if ($isAdmin)
        {
            $ci->load->model('kasir/kasir_model');
            $data = $ci->kasir_model->getAllBank();
            $html = "<option value=''>-- ALL --</option>";
            foreach ($data->result() as $row)
            {
                $html .= '<option value="' . $row->MBA_KODE . '">' . $row->MBA_NAMA . '</option>';
            }
        }
        else
        {
            $ci->load->model('kasir/validasi_bank_per_kwitansi_model');
            $dataUserBank = $ci->validasi_bank_per_kwitansi_model->getDataUserBank();
            $idBank = $dataUserBank['idbank'];
            $dataBank = getDataBank($idBank);
            
            $html = "<option value='" . $idBank . "' selected>" . $dataBank['nama'] . "</option>";
        }

        return $html;
    }
}

/**
 * <p>LIST SEMUA CARA BAYAR BY LEVEL. </p>
 */
if (!function_exists('showDropdownCaraBayarByLvl')) {
    function showDropdownCaraBayarByLvl($level, $ret_type = 'drop') {
        $ci = & get_instance();
        $ci->load->model('kasir/kasir_model');
        $list = $ci->kasir_model->getAllCaraBayarByLvl($level);
        $ret = array();
        $cnt = 0;
        
        foreach ($list->result() as $row) {
            $ret['array'][$row->RCB_KODE] = $row->RCB_NAMA;
            $ret['echo'][] = $row->RCB_NAMA;
            $ret['drop'] .= "<option value='" . $row->RCB_KODE . "'>" . $row->RCB_NAMA . "</option>";
            $cnt++;
        }
        if ($cnt > 1) {
            $ret['drop'] = "<option value=''>-- ALL --</option>" . $ret['drop'];
        }
        
        if ($ret_type == 'drop') {
            return $ret['drop'];
        } else if ($ret_type == 'echo') {
            echo json_encode($ret['echo']);
        } else if ($ret_type == 'obj') {
            echo json_encode($ret['array']);
        } else {
            return $ret['array'];
        }
    }
}

/**
 * <p>LIST SEMUA CARA BAYAR BY PARENT. </p>
 */
if (!function_exists('showDropdownCaraBayarByParent')) {
    function showDropdownCaraBayarByParent($parent) {
        $ci = & get_instance();
        $ci->load->model('kasir/kasir_model');
        $list = $ci->kasir_model->getCaraBayarByParent($parent);
        $html = "<option value=''>-- ALL --</option>";
        foreach ($list->result() as $row)
        {
            $html .= "<option value='" . $row->RCB_KODE . "'>" . $row->RCB_NAMA . "</option>";
        }
        return $html;
    }
}

/**
 * <p>LIST SEMUA POLIKLINIK BY LEVEL. </p>
 */
if (!function_exists('showDropdownPoliklinikByLvl')) {
    function showDropdownPoliklinikByLvl($level, $isAktif = false) {
        $ci = & get_instance();
        $ci->load->model('kasir/kasir_model');
        $list = $ci->kasir_model->getPoliklinikByLvl($level);
        $html = '<option value="">-- ALL --</option>';
        foreach ($list->result() as $row) {
            if (!empty($row->MINS_NAMA) && (!$isAktif || $row->MINS_ISAKTIF == '1')) {
                $html .= '<option value="' . $row->MINS_KODE . '">' . $row->MINS_NAMA . '</option>';
            }
        }
        return $html;
    }
}

/**
 * <p>LIST SEMUA POLIKLINIK BY LEVEL. </p>
 */
if (!function_exists('showDropdownPoliklinikByParent')) {
    function showDropdownPoliklinikByParent($parentId) {
        $ci = & get_instance();
        $ci->load->model('kasir/kasir_model');
        $list = $ci->kasir_model->getPoliklinikByParent($parentId);
        $html = '<option value="">-- ALL --</option>';
        foreach ($list->result() as $row)
        {
            if (!empty($row->MINS_NAMA))
            {
                $html .= '<option value="' . $row->MINS_KODE . '">' . $row->MINS_NAMA . '</option>';
            }
        }
        return $html;
    }
}

/**
 * <p>LIST JENIS PELAYANAN</p>
 */ 
if (!function_exists('showDropdownJenisPly')) {
    function showDropdownJenisPly() {
        $ci = & get_instance();
        $ci->load->model('kasir/kasir_model');
        $list = $ci->kasir_model->getAllJenisPly();
        
        $opt = '';
        foreach ($list->result() as $row)
        {
            $opt .= "<option value='" . $row->RJPLY_KODE . "'>" . ucwords(strtolower($row->RJPLY_NAMA)) . "</option>";
        }
        return $opt;
    }
}

if (!function_exists('getDaftarPelayanan')) {
    function getDaftarPelayanan() {
        $ci = & get_instance();
        $ci->load->model('kasir/kasir_model');
        $list = $ci->kasir_model->getAllKategoriPelayanan();
        
        foreach ($list->result() as $row) {
            $desc = explode(' ', $row->RKPL_NAMA);
            $re_data[] = array(
                'kodePly' => $row->RKPL_KODE,
                'nama' => $row->RKPL_NAMA,
                'desc' => $desc[0]
            );
        }

        return($re_data);
    }
}

/**
 * <p>GET DATA RUMAH SAKIT</p>
 */ 
if (!function_exists('getDataRS')) {
    function getDataRS() {
        $dataRS = array();
        $ci = & get_instance();
        $ci->load->model('kasir/kasir_model');
        $data = $ci->kasir_model->getDetDataRS();
        foreach ($data->result() as $row) {
            $dataRS['nama'] = !empty($row->MRS_NAMA) ? $row->MRS_NAMA : '';
            $dataRS['namaFull'] = $dataRS['nama'] . ' ' . (!empty($row->MRS_KOTA) ? $row->MRS_KOTA : '');
            $dataRS['kota'] = !empty($row->MRS_KOTA) ? $row->MRS_KOTA : '';
            $dataRS['alamat'] = !empty($row->MRS_ALAMAT) ? $row->MRS_ALAMAT : '';
            $dataRS['kontak'] = 'Telp. ' . (!empty($row->MRS_TELP1) ? $row->MRS_TELP1 : '-') . ' Faks. ' . (!empty($row->MRS_FAX1) ? $row->MRS_FAX1 : '');
            $dataRS['logo'] = !empty($row->MRS_FILE_LOGO) ? $row->MRS_FILE_LOGO : 'logo.png';
            $dataRS['telp'] = !empty($row->MRS_TELP1) ? $row->MRS_TELP1 : '';
            $dataRS['fax'] = !empty($row->MRS_FAX1) ? $row->MRS_FAX1 : '';
            $dataRS['website'] = !empty($row->MRS_WEBSITE) ? $row->MRS_WEBSITE : '';
            $dataRS['email'] = !empty($row->MRS_EMAIL) ? $row->MRS_EMAIL : '';
        }
        return $dataRS;
    }
}

/**
 * <p>FORMAT NO RM XX.XX.XX.XX</p>
 */
if (!function_exists('formatRM')) {
    function formatRM($rm) {
        $val = '';
        $j = strlen($rm);
        while ($j < 8) {
            $val .= '0';
            $j++;
        }
        $rm = $val . $rm;

        $t_rm = '';
        $i = 1;
        while ($i < strlen($rm) - 1) {
            $t_rm .= substr($rm, $i - 1, 2);
            if ($i < strlen($rm))
                $t_rm .= '.';
            $i +=2;
        }
        $t_rm .= substr($rm, $i - 1, 2);
        return $t_rm;
    }
}

/**
 * <p>FORMAT NO, HILANGKAN TITIK & PADDING NOL</p>
 */
if (!function_exists('formatRMRealNo')) {
    function formatRMRealNo($rm) {
        $t_rm = formatRealNumber($rm);
        $i = 0;
        while ($i < strlen($rm) && substr($t_rm, 0, 1) == '0') { //utk pasien lama, bukan rujukan
            $t_rm = substr($t_rm, 1);
            $i++;
        }
        return str_pad($t_rm,8,'0',STR_PAD_LEFT);
    }
}

/**
 * <p>FORMAT NO REG XX.XX.XX.XXXXXXXXXXXX.XXX</p>
 */    
if (!function_exists('formatNoReg')) {
     function formatNoReg($reg) {
        $t_reg = '';
        $t_reg .= substr($reg, 0, 2) . '.';
        $t_reg .= substr($reg, 2, 2) . '.';
        $t_reg .= substr($reg, 4, 2) . '.';
        $t_reg .= substr($reg, 6, strlen($reg) - 9);
        $t_reg .= '.' . substr($reg, -3, 3);
        return $t_reg;
    }
}

/**
 * <p>FORMAT NO, HILANGKAN TITIK</p>
 */
if (!function_exists('formatRealNumber')) {
    function formatRealNumber($x) {
        return str_replace('.', '', $x);
    }
}

/**
 * <p>FUNGSI FORMAT NUMBER</p>
 * <p>x.xxx,xx jadi xxxx.xx</p>
 */
if (!function_exists('formatNo')) {
    function formatNo($val) {
        $val = str_replace('.', '', $val);
        return str_replace(',', '.', $val);
    }
}

/**
 * <p>LIST SHIFT KASIR PER USER</p>
 */ 
if (!function_exists('showDropdownShiftKasir')) {
    function showDropdownShiftKasir($kasirUser) {
        $ci = & get_instance();
        $ci->load->model('kasir/kasir_model');
        $adminGroup = $ci->kasir_model->getIdAdmin();
        $isAdmin = ($adminGroup == '1') ? true : false;

        $ci->load->model('kasir/open_close_kasir_model');
        $opt = '';
        if ($isAdmin)
        {
            $list = $ci->open_close_kasir_model->getShiftKasirAdmin();
        } else {
            $list = $ci->open_close_kasir_model->getShiftPerUser($kasirUser['userid']);
        }
            
        foreach ($list->result() as $row)
        {
            $opt .= "<option value='" . $row->KODE . "'>" . $row->NAMA . "</option>";
        }

        return $opt;
    }
}

/**
 * <p>GET DATA DEPOSIT PER NO RM</p>
 */ 
if (!function_exists('getSaldoDeposit')) {
    function getSaldoDeposit($norm) {
        $dataDeposit = array();
        $ci = & get_instance();
        $ci->load->model('kasir/bayar_deposit_model');
        $data = $ci->bayar_deposit_model->getSaldoDeposit($norm);
        foreach ($data->result() as $row) {
            $dataDeposit['deposit'] = !empty($row->DEPOSIT) ? number_format($row->DEPOSIT, 0, '', '.') : 0;
            $dataDeposit['bayar'] = !empty($row->BAYAR) ? number_format($row->BAYAR, 0, '', '.') : 0;
            $dataDeposit['saldo'] = !empty($row->SALDO) ? number_format($row->SALDO, 0, '', '.') : 0;
            $dataDeposit['ambil'] = !empty($row->AMBIL) ? number_format($row->AMBIL, 0, '', '.') : 0;
            $dataDeposit['saldoNum'] = !empty($row->SALDO) ? $row->SALDO : 0;
        }
        
        return $dataDeposit;
    }
}

/**
 * <p>GET DATA BANK</p>
 */ 
if (!function_exists('getDataBank')) {
    function getDataBank($idBank) {
        $dataBank = array();
        $ci = & get_instance();
        $ci->load->model('kasir/validasi_bank_per_setoran_model');
        $data = $ci->validasi_bank_per_setoran_model->getDataBank($idBank);
        $dataBank['logo'] = '';
        foreach ($data->result() as $row) {
            $dataBank['nama'] = !empty($row->MBA_NAMA) ? $row->MBA_NAMA : '';
            $dataBank['singkatan'] = !empty($row->MBA_SINGKATAN) ? $row->MBA_SINGKATAN : '';
            $dataBank['logo'] = !empty($row->MBA_LOGO) ? $row->MBA_LOGO : '';
        }
        
        return $dataBank;
    }
}

/**
 * <p>GET SETTING BAYAR</p>
 */ 
if (!function_exists('getSettingBayar')) {
    function getSettingBayar() {
        $ci = & get_instance();
        $ci->load->model('kasir/kasir_model');
        $data = $ci->kasir_model->cekSettingBayar();
        
        foreach ($data->result() as $row) {
            $kode = !empty($row->MSG_VALUE) ? $row->MSG_VALUE : '1';
        }

        return($kode);
    }
}

/**
 * <p>GET NAMA HARI</p>
 */ 
if (!function_exists('getHari')) {
    function getHari() {
        $hari = array();
        $hari[0] = 'Minggu';
        $hari[1] = 'Senin';
        $hari[2] = 'Selasa';
        $hari[3] = 'Rabu';
        $hari[4] = 'Kamis';
        $hari[5] = 'Jumat';
        $hari[6] = 'Sabtu';

        return $hari[date('w')];
    }
}


if (!function_exists('dateInggrisLable')) {

    function dateInggrisLable($date) {
        $arr = explode('-', $date);
        $tgl = $arr[0];
        $bulan = $arr[1];
        $tahun = $arr[2];

        $arrBulan = array('01' => 'January', '02' => 'February', '03' => 'March',
            '04' => 'April', '05' => 'May', '06' => 'June', '07' => 'July', '08' => 'August',
            '09' => 'Septembr', '10' => 'October', '11' => 'November', '12' => 'December');
        return $arrBulan[$bulan] . " " . $tgl . " " . $tahun;
    }

}



/** menampilkan data keterangan pembayaran */
if (!function_exists('getKetBayar')) {

    function getKetBayar($ret_type = 'tipe') {
        $ret = array();
        
        $ret['tipe'][TIPE_BAYAR_TUNAI] = 'Tunai';
        $ret['tipe'][TIPE_BAYAR_NONTUNAI] = 'Non Tunai';
        $ret['tipe'][TIPE_BAYAR_DEPOSIT] = 'Deposit';
        $ret['tipe'][TIPE_BAYAR_ALL] = 'Semua';
        $ret['tipe'][TIPE_BAYAR_TRANSFER] = 'Transfer';
        
        $ret['jenis'][JENIS_BAYAR_UANG_MUKA] = 'Uang Muka';
        $ret['jenis'][JENIS_BAYAR_LUNAS] = 'Pelunasan';
        $ret['jenis'][JENIS_BAYAR_RETUR] = 'Retur';
        $ret['jenis'][JENIS_BAYAR_ALL] = 'Semua';
        
        $ret['jenis_retur'][JENIS_RETUR_LANGSUNG] = 'Langsung';
        $ret['jenis_retur'][JENIS_RETUR_MD] = 'Dibayar MD';
        $ret['jenis_retur'][JENIS_RETUR_TRANSFER] = 'Transfer Bank';
        
        $ret['status'][STATUS_PASIEN_BLM_BAYAR] = 'Belum Bayar';
        $ret['status'][STATUS_PASIEN_UANG_MUKA] = 'Uang Muka';
        $ret['status'][STATUS_PASIEN_LUNAS] = 'Pelunasan';
        
        return $ret[$ret_type];
    }
}

/**
 * <p>GET DATA TAGIHAN TERAKHIR</p>
 */ 
if (!function_exists('getDataTagihan')) {
    function getDataTagihan($norm, $idKunj=0) {
        $ci = & get_instance();
        $ci->load->model('kasir/kasir_model');
        
        $dataKunj = array();
        $data = $ci->kasir_model->getDataKunjTagih($norm, $idKunj);
        foreach ($data->result() as $row) {
            if (empty($dataKunj)) {
                $dataKunj = $row;
            }
        }

        $re_data = array();
        if (!empty($dataKunj)) {
            $isLunas = ($dataKunj->STAT_BYR == STATUS_PASIEN_LUNAS);
            $noReg = $dataKunj->NOREG;
            $idKunj = $dataKunj->ID_KUNJ;

            if (!$isLunas) {
                $ci->kasir_model->hitungPaket($noReg);
            }

            $re_data = getDataTotTagihan($idKunj);
            $dataTotal = $ci->kasir_model->getTotalPerCaraBayar($noReg, ' ');
            foreach ($dataTotal->result() as $row) {
                $re_data['kelasTghTot'] = $row->KLS_TAG;
                $re_data['kelasJmnTot'] = $row->KLS_JMN;
                $re_data['tingkatKlsTghTot'] = $row->TINGKAT_KLS_TAG;
                $re_data['tingkatKlsJmnTot'] = $row->TINGKAT_KLS_JMN;
                $re_data['statKelasTot'] = '(' . $row->STATUS . ')';
                $re_data['kodeStatKelasTot'] = $row->STATUS_KODE;
            }
            $re_data['nama'] = $dataKunj->NAMA;
            $re_data['tglReg'] = $dataKunj->TGL_REG;

        }
        
        return $re_data;

    }
}

/**
 * <p>GET DATA TOTAL TAGIHAN TERAKHIR</p>
 */ 
if (!function_exists('getDataTotTagihan')) {
    function getDataTotTagihan($idKunj) {
        $ci = & get_instance();
        $ci->load->model('kasir/kasir_model');
        
        //resume total pembayaran
        $sudahBayar = 0;
        $bayarUangMuka = 0;
        $bayarLunas = 0;
        $isLunas = '0';
        $cntLunas = 0;
        
        $bayar = $ci->kasir_model->getDataBayarTagih($idKunj);
        foreach ($bayar->result() as $row) {
            $sudahBayar = $row->SUDAH_BAYAR;
            $bayarUangMuka = $row->UANG_MUKA;
            $bayarLunas = $row->BAYAR_LUNAS;
            $isLunas = ($row->BAYAR_LUNAS > 0) ? '1' : '0';
        }

        //resume tagihan, subsidi, jaminan
        $totJmnAll = 0;
        $selJmnAll = 0;
        $totTghAll = 0;
        $totSubJmnAll = 0;
        $totSubFasAll = 0;
        $totDiskAll = 0;
        $totKrgnAll = 0;
        $totPiutAll = 0;
        $totCostAll = 0;
        $totHarusByr = 0;
        $harusBayar = 0;
        $totTghAkhir = 0;
        $tghTakJamin = 0;
        $totTghPaket = 0;
        $totJmnPaket = 0;
        $tglJmn = '';

        //ambil noreg berdasar idKunj
        $noreg = $ci->kasir_model->getNoregByIdKunj($idKunj);

        //ambil total tagihan
        $totalTgh = $ci->kasir_model->getTableTotalTagihan($noreg);
        foreach ($totalTgh->result() as $row) {
            $totTghAll = !empty($row->TTOTTGH_NOMINAL_TAG) ? $row->TTOTTGH_NOMINAL_TAG : 0;
            $totJmnAll = !empty($row->TTOTTGH_NOMINAL_JMN) ? $row->TTOTTGH_NOMINAL_JMN : 0;
            $totSubJmnAll = !empty($row->TTOTTGH_NOMINAL_SJMN) ? $row->TTOTTGH_NOMINAL_SJMN : 0;
            $totSubFasAll = !empty($row->TTOTTGH_NOMINAL_SFAS) ? $row->TTOTTGH_NOMINAL_SFAS : 0;
            $totDiskAll = !empty($row->TTOTTGH_NOMINAL_DISK) ? $row->TTOTTGH_NOMINAL_DISK : 0;
            $totKrgnAll = !empty($row->TTOTTGH_NOMINAL_KRGN) ? $row->TTOTTGH_NOMINAL_KRGN : 0;
            $totPiutAll = !empty($row->TTOTTGH_NOMINAL_PIUT) ? $row->TTOTTGH_NOMINAL_PIUT : 0;
            $totCostAll = !empty($row->TTOTTGH_NOMINAL_CS) ? $row->TTOTTGH_NOMINAL_CS : 0;

            $tghTakJamin = !empty($row->TTOTTGH_TAG_TDK_DIJAMIN) ? $row->TTOTTGH_TAG_TDK_DIJAMIN : 0;
            $harusBayar = !empty($row->TTOTTGH_TAG_SELISIH) ? $row->TTOTTGH_TAG_SELISIH : 0;
            $totHarusByr = !empty($row->TTOTTGH_TOTAL_TAG_HARUS_BYR) ? $row->TTOTTGH_TOTAL_TAG_HARUS_BYR : 0;
            $totTghAkhir = !empty($row->TTOTTGH_TOTAL_TAGIHAN) ? $row->TTOTTGH_TOTAL_TAGIHAN : 0;
            $totTghPaket = !empty($row->TTOTTGH_TAG_PAKET) ? $row->TTOTTGH_TAG_PAKET : 0;
            $totJmnPaket = !empty($row->TTOTTGH_JMN_PAKET) ? $row->TTOTTGH_JMN_PAKET : 0;
            
            $tglJmn = !empty($row->TGL_JMN) ? $row->TGL_JMN : '';
        }
	
        $sisaTgh = $harusBayar - $sudahBayar;
        if (abs($sisaTgh - round($sisaTgh)) == 0.5) { //sisa tagihan 0,5 sudah ikut dibulatkan saat pembayaran
            $sisaTgh += abs($sisaTgh - round($sisaTgh));
        }
        if (abs($sisaTgh) > 0 && abs($sisaTgh) < 0.5) { //mencegah sisa tgh -0
            $sisaTgh = 0;
        }

        $re_data = array(
            'idKunj' => $idKunj,
            'totTgh' => ($totTghAll == 0) ? '0' : number_format($totTghAll, 0, '', '.'),
            'totJmn' => ($totJmnAll == 0) ? '0' : number_format($totJmnAll, 0, '', '.'),
            'totJmnCetak' => ($totJmnAll - $selJmnAll == 0) ? '0' : number_format(($totJmnAll - $selJmnAll), 0, '', '.'),
            'selJmn' => ($selJmnAll == 0) ? '0' : number_format($selJmnAll, 0, '', '.'),
            'totSubJmn' => ($totSubJmnAll == 0) ? '0' : number_format($totSubJmnAll, 0, '', '.'),
            'totSubFas' => ($totSubFasAll == 0) ? '0' : number_format($totSubFasAll, 0, '', '.'),
            'totDisk' => ($totDiskAll == 0) ? '0' : number_format($totDiskAll, 0, '', '.'),
            'totKrgn' => ($totKrgnAll == 0) ? '0' : number_format($totKrgnAll, 0, '', '.'),
            'totPiut' => ($totPiutAll == 0) ? '0' : number_format($totPiutAll, 0, '', '.'),
            'totCost' => ($totCostAll == 0) ? '0' : number_format($totCostAll, 0, '', '.'),
            'totTghAkhir' => ($totTghAkhir == 0) ? '0' : number_format($totTghAkhir, 0, '', '.'),
            'totHarusBayar' => ($totHarusByr == 0) ? '0' : number_format($totHarusByr, 0, '', '.'),
            'harusBayar' => ($harusBayar == 0) ? '0' : number_format($harusBayar, 0, '', '.'),
            'sudahBayar' => ($sudahBayar == 0) ? '0' : number_format($sudahBayar, 0, '', '.'),
            'bayarUangMuka' => ($bayarUangMuka == 0) ? '0' : number_format($bayarUangMuka, 0, '', '.'),
            'bayarLunas' => ($bayarLunas == 0) ? '0' : number_format($bayarLunas, 0, '', '.'),
            'sisaTgh' => ($sisaTgh == 0) ? '0' : number_format($sisaTgh, 0, '', '.'),
            'tghTakJamin' => ($tghTakJamin == 0) ? '0' : number_format($tghTakJamin, 0, '', '.'),
            'cntLunas' => $cntLunas,
            'tglJmn' => $tglJmn,
            'tghPaket' => ($totTghPaket == 0) ? '0' : number_format($totTghPaket, 0, '', '.'),
            'jmnPaket' => ($totJmnPaket == 0) ? '0' : number_format($totJmnPaket, 0, '', '.')
        );

        return $re_data;
    }
}

/**
 * <p>GET LIST DATA KUNJUNGAN</p>
 */ 
if (!function_exists('getListDataKunj')) {
    function getListDataKunj($norm) {
        $ci = & get_instance();
        $ci->load->model('kasir/kasir_model');
        
        $re_data = array();
        $jmlTampil = 5; $cnt = 0;
        $arrStat = array(STATUS_PASIEN_BLM_BAYAR, STATUS_PASIEN_UANG_MUKA, STATUS_PASIEN_LUNAS);
        $data = $ci->kasir_model->getDataKunjTagih($norm);
        foreach ($data->result() as $row) {
            $resp = array();
            if (in_array($row->STAT_BYR,$arrStat) && $cnt < $jmlTampil) {
                $resp['nama'] = $row->NAMA;
                $resp['tglReg'] = $row->TGL_REG;
                $resp['idKunj'] = $row->ID_KUNJ;
                $resp['ruangRawat'] = $row->POLI;
                $resp['statBayar'] = $row->STAT_BYR;
                $resp['ketStatBayar'] = $row->KET_STAT_BYR;
                $resp['isFinal'] = $row->IS_FINAL_TAG;
                
                $re_data[] = $resp;
                $cnt++;
            }
        }
        
        return $re_data;

    }
}

/**
 * <p>GET LIST DATA PEMBAYARAN</p>
 */ 
if (!function_exists('getListDataBayar')) {
    function getListDataBayar($idKunj) {
        $ci = & get_instance();
        $ci->load->model('kasir/kasir_model');
        
        $re_data = array();
        $data = $ci->kasir_model->getDataPembayaran($idKunj);
        foreach ($data->result() as $row) {
            $resp = array();
            if ($row->TPBYR_TIPE_PEMBAYARAN == TIPE_BAYAR_TRANSFER && strpos($row->TPBYR_NAMA_PEMBAYAR,'-VA') >= 0) {
                $resp['noBayar'] = $row->TPBYR_NOBAYAR;
                $resp['tglBayar'] = $row->TANGGAL;
                $resp['nama'] = $row->TPBYR_NAMA_PEMBAYAR;
                $resp['nomBayar'] = $row->TPBYR_TOTAL_BAYAR;
                $resp['bank'] = $row->MREK_NAMA_PEMILIK;
                
                $re_data[] = $resp;
            }
        }
        
        return $re_data;

    }
}



/**
 * <p>GET LIST DATA KWITANSI</p>
 */ 
if (!function_exists('getListKwitansi')) {
    function getListKwitansi($noReg, $noBayar = '') {
        $ci = & get_instance();
        $ci->load->model('kasir/kasir_model');
        if (in_array(substr($noReg,0,2), array(JNS_PLY_JALAN,JNS_PLY_PENUNJANG))) {
            $data = $ci->kasir_model->cetakKwiIrjPdf($noReg, $noBayar);
        } else {
            $data = $ci->kasir_model->cetakRekapPdf($noReg, $noBayar);
        }
        
        return $data;

    }
}

/**
 * <p>LIST SEMUA MASTER PAKET TINDAKAN </p>
 */
if (!function_exists('geDataMstPaket')) {
    function geDataMstPaket($ret_type = 'drop') {
        $ci = & get_instance();
        $ci->load->model('kasir/map_tind_paket_model');
        $list = $ci->map_tind_paket_model->loadDataMaster();
        $ret = array();
        $cnt = 0;
        
        foreach ($list as $row) {
            $ret['array'][$row['KODE']] = $row['NAMA'];
            $ret['echo'][] = $row['NAMA'];
            $ret['drop'] .= "<option value='" . $row['KODE'] . "'>" . $row['NAMA'] . "</option>";
            $cnt++;
        }
        if ($cnt > 1) {
            $ret['drop'] = "<option value=''>-- ALL --</option>" . $ret['drop'];
        }
        
        if ($ret_type == 'drop') {
            return $ret['drop'];
        } else if ($ret_type == 'echo') {
            echo json_encode($ret['echo']);
        } else if ($ret_type == 'obj') {
            echo json_encode($ret['array']);
        } else {
            return $ret['array'];
        }
    }
}

/**
 * <p>LIST REFERENSI KELAS </p>
 */
if (!function_exists('geDataRefKelas')) {
    function geDataRefKelas($ret_type = 'drop') {
        $ci = & get_instance();
        $ci->load->model('kasir/map_tind_paket_model');
        $list = $ci->map_tind_paket_model->loadDataRefKelas();
        $ret = array();
        $cnt = 0;
        
        $ret['array'][KELAS_PLY_SEMUA] = 'Semua Kelas';
        $ret['echo'][] = 'Semua Kelas';
        $ret['drop'] = "<option value=''>Semua Kelas</option>";
        
        foreach ($list as $row) {
            $ret['array'][$row->KODE] = $row->NAMA;
            $ret['echo'][] = $row->NAMA;
            $ret['drop'] .= "<option value='" . $row->KODE . "'>" . $row->NAMA . "</option>";
            $cnt++;
        }
        
        if ($ret_type == 'drop') {
            return $ret['drop'];
        } else if ($ret_type == 'echo') {
            echo json_encode($ret['echo']);
        } else if ($ret_type == 'obj') {
            echo json_encode($ret['array']);
        } else {
            return $ret['array'];
        }
    }
}

/**
 * <p>LIST UNIT INSTALASI </p>
 */
if (!function_exists('geDataUnitInstalasi')) {
    function geDataUnitInstalasi($ret_type = 'drop', $attr = 'name="satker" id="satker"') {
        $ci = & get_instance();
        $ci->load->model('kasir/map_tind_paket_model');
        $list = $ci->map_tind_paket_model->loadDataUnitInstalasi();
        $ret = array();
        $cnt = 0;
        
        foreach ($list as $row) {
            $ret['array'][$row->KODE] = $row->NAMA;
            $ret['echo'][] = $row->NAMA;
            $ret['drop'] .= "<option value='" . $row->KODE . "'>" . $row->NAMA . " (" . $row->KODE . ")</option>";
            $cnt++;
        }
        
        if ($ret_type == 'drop') {
            return $ret['drop'];
        } else if ($ret_type == 'echo') {
            echo json_encode($ret['echo']);
        } else if ($ret_type == 'obj') {
            echo json_encode($ret['array']);
        } else if ($ret_type == 'opt') {
            echo '<select ' . $attr . '>' . $ret['drop'] . '</select>';
        } else {
            return $ret['array'];
        }
    }
}

/**
 * <p>LIST PRODUK LAYANAN </p>
 */
if (!function_exists('geDataProdukPly')) {
    function geDataProdukPly($ret_type = 'drop', $attr = 'name="produk" id="produk"', $isEmpty = true) {
        $ci = & get_instance();
        $ci->load->model('kasir/map_tind_paket_model');
        $list = $ci->map_tind_paket_model->loadDataProduk();
        $ret = array();
        $cnt = 0;
        
        if ($isEmpty) {
            $ret['array']['0'] = 'Tanpa Produk';
            $ret['echo'][] = 'Tanpa Produk';
            $ret['drop'] .= "<option value='0'>Tanpa Produk</option>";
        }
        foreach ($list as $row) {
            $ret['array'][$row->KODE] = $row->KODE .' - '. $row->NAMA;
            $ret['echo'][] = $row->KODE .' - '. $row->NAMA;
            $ret['drop'] .= "<option value='" . $row->KODE . "'>" . $row->NAMA . "</option>";
            $cnt++;
        }
        
        if ($ret_type == 'drop') {
            return $ret['drop'];
        } else if ($ret_type == 'echo') {
            echo json_encode($ret['echo']);
        } else if ($ret_type == 'obj') {
            echo json_encode($ret['array']);
        } else if ($ret_type == 'opt') {
            echo '<select ' . $attr . '>' . $ret['drop'] . '</select>';
        } else {
            return $ret['array'];
        }
    }
}

/** menampilkan data keterangan paket */
if (!function_exists('getKetPaket')) {

    function getKetPaket($ret_type = 'tipe') {
        $ret = array();
        
        $ret['stat_kurang']['obj'][STAT_KURANG_PAKET_SAMA] = 'Sesuai Paket';
        $ret['stat_kurang']['obj'][STAT_KURANG_PAKET_CEK_TAG] = 'Sesuai Tagihan';
        $ret['stat_kurang']['echo'][] = 'Sesuai Paket';
        $ret['stat_kurang']['echo'][] = 'Sesuai Tagihan';
        
        $ret['stat_lebih']['obj'][STAT_LEBIH_PAKET_SAMA] = 'Sesuai Paket';
        $ret['stat_lebih']['obj'][STAT_LEBIH_PAKET_LUAR_TAG] = 'Pelayanan Diluar Paket';
        $ret['stat_lebih']['echo'][] = 'Sesuai Paket';
        $ret['stat_lebih']['echo'][] = 'Pelayanan Diluar Paket';
        
        $ret['tipe']['obj'][TIPE_PAKET_TARIF] = 'Sesuai Tarif';
        $ret['tipe']['obj'][TIPE_PAKET_HARI] = 'Maksimal Hari';
        $ret['tipe']['obj'][TIPE_PAKET_NOMINAL] = 'Maksimal Nominal';
        $ret['tipe']['obj'][TIPE_PAKET_SISA] = 'Nominal Sisa Paket';
        $ret['tipe']['obj'][TIPE_PAKET_LUAR] = 'Luar Paket';
        $ret['tipe']['echo'][] = 'Sesuai Tarif';
        $ret['tipe']['echo'][] = 'Maksimal Hari';
        $ret['tipe']['echo'][] = 'Maksimal Nominal';
        $ret['tipe']['echo'][] = 'Nominal Sisa Paket';
        $ret['tipe']['echo'][] = 'Luar Paket';
        
        $ret['komp']['obj'][JENIS_KOMP_PAKET_TIND] = 'Tindakan';
        $ret['komp']['obj'][JENIS_KOMP_PAKET_AKO] = 'Akomodasi';
        $ret['komp']['obj'][JENIS_KOMP_PAKET_LAB] = 'Penunjang Lab';
        $ret['komp']['obj'][JENIS_KOMP_PAKET_RAD] = 'Penunjang Radiologi';
        $ret['komp']['obj'][JENIS_KOMP_PAKET_PENJ_LAIN] = 'Penunjang Lain';
        $ret['komp']['obj'][JENIS_KOMP_PAKET_PROMO] = 'Promo';
        $ret['komp']['obj'][JENIS_KOMP_PAKET_OBAT] = 'Obat';
        $ret['komp']['obj'][JENIS_KOMP_PAKET_TIND_LAIN] = 'Visite / Pemeriksaan / Tindakan lain';
        $ret['komp']['echo'][] = 'Tindakan';
        $ret['komp']['echo'][] = 'Akomodasi';
        $ret['komp']['echo'][] = 'Penunjang Lab';
        $ret['komp']['echo'][] = 'Penunjang Radiologi';
        $ret['komp']['echo'][] = 'Penunjang Lain';
        $ret['komp']['echo'][] = 'Promo';
        $ret['komp']['echo'][] = 'Obat';
        $ret['komp']['echo'][] = 'Visite / Pemeriksaan / Tindakan lain';
        
        return $ret[$ret_type];
    }
}

