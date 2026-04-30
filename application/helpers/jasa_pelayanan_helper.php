<?php

/*
 * Created By  : Arief Budianto.
 * History     :   
 * - Version 0.1 : 2014-09-27 Create Counter per Date.  (Ibnu Hermawan)
 * - Version 0.1 : 2014-09-26 Class Added.
 */

/** Get Counter Per Periode. */
if (!function_exists('getCounterPerPeriod')) {

    function getCounterPerPeriod($selectedField, $fieldDate, $tableName, $period) {
        $ci = & get_instance();
        $ci->load->model('jasa_pelayanan/jasa_pelayanan_model');
        $counter = $ci->jasa_pelayanan_model->getCounterPerPeriod($selectedField, $fieldDate, $tableName, trim($period));
        $pad = '';
        $countPad = 8 - strlen($counter);
        for ($i = 0; $i < $countPad; $i++) {
            $pad .= '0';
        }
        return $period . $pad . $counter;
    }

}


/** Dropdown Kelompok kelas. */
if (!function_exists('showDropdownKelompokKelas')) {

    function showDropdownKelompokKelas() {
        $html = '<option value="">-- ALL --</option>';
        $html .= '<option value="1">VIP</option>';
        $html .= '<option value="2">Reguler</option>';
        return $html;
    }

}

/** Dropdown Jenis Transaksi untuk rekap jasa */
if (!function_exists('showDropdownJenisTransaksiRekapJasa')) {

    function showDropdownJenisTransaksiRekapJasa() {
        $html = '<option value="1">Pembayaran Pasien</option>';
        return $html;
    }

}

/** Dropdown Jenis Jasa. */
if (!function_exists('showDropdownJenisDokter')) {

    function showDropdownJenisDokter() {

        $html = '<option value="">-- ALL --</option>';
        $html .= '<option value="1">Dokter Individu</option>';
        $html .= '<option value="2">Perwakilan Dokter</option>';
        $html .= '<option value="3">Perwakilan Unit</option>';
        return $html;
    }

}

/** Dropdown Jenis Jasa. */
if (!function_exists('showDropdownStatusVerifikasi')) {

    function showDropdownStatusVerifikasi() {

        $html = '<option value="">-- ALL --</option>';
        $html .= '<option value="1">Belum Verifikasi</option>';
        $html .= '<option value="2">Verifikasi Akuntansi</option>';
        $html .= '<option value="3">Verifikasi Keuangan</option>';
        return $html;
    }

}

if (!function_exists('showDropdownFormasiTindakanRekap')) {
    /*
     * membuat dropdown formasi tindakan
     * value / selected diisi $value
     */

    function showDropdownFormasiTindakanRekap($attribute = 'name="formasi" id="formasi"', $value = '') {
        $ci = & get_instance();
        $ci->load->model('jasa_pelayanan/rekap_jasa_model');
        $data = $ci->rekap_jasa_model->dataFormasiTindakan();
        echo '<select ' . $attribute . '>';
        if ($data != NULL) {
            if (count($data) > 1) {
                echo '<option value="">...</option>';
            }
            foreach ($data as $row) {
                if ($row->KODE == $value) {
                    echo '<option value="' . $row->KODE . '" selected >' . $row->NAMA . '</option>';
                } else {
                    echo '<option value="' . $row->KODE . '">' . $row->NAMA . '</option>';
                }
            }
        } else {
            echo '<option value="">...</option>';
        }
        echo '</select>';
    }

}

if (!function_exists('showDropdownCaraBayarHirarky')) {
    /*
     * membuat dropdown formasi tindakan
     * value / selected diisi $value
     */

    function showDropdownCaraBayarHirarky($attribute = 'name="caraBayar" id="caraBayar"', $value = '') {
        $ci = & get_instance();
        $ci->load->model('jasa_pelayanan/rekap_jasa_model');
        $data = $ci->rekap_jasa_model->getCaraBayarHirarki();
        echo '<select ' . $attribute . '>';
        if ($data != NULL) {
            if (count($data) > 1) {
                echo '<option value="">...</option>';
            }
            foreach ($data as $row) {
                if ($row->KODE == $value) {
                    echo '<option value="' . $row->KODE . '" selected >' . $row->NAMA . '</option>';
                } else {
                    echo '<option value="' . $row->KODE . '">' . $row->NAMA . '</option>';
                }
            }
        } else {
            echo '<option value="">...</option>';
        }
        echo '</select>';
    }

}

if (!function_exists('showDropdownDokterAndUnitJasa')) {
    /*
     * membuat dropdown DOkter dan unit jasa
     * value / selected diisi $value
     */

    function showDropdownDokterAndUnitJasa($attribute = 'name="dokterUnitJasa" id="dokterUnitJasa"', $value = '', $labelFirstOption = '...') {
        $ci = & get_instance();
        $ci->load->model('jasa_pelayanan/lap_jasa_per_dokter_model');
        $data = $ci->lap_jasa_per_dokter_model->dataDokterAndUnitJasa();
        echo '<select ' . $attribute . '>';
        if ($data != NULL) {
            if (count($data) > 1) {
                echo '<option value="">' . $labelFirstOption . '</option>';
            }
            foreach ($data as $row) {
                if ($row->KODE == $value) {
                    echo '<option value="' . $row->KODE . '" selected >' . $row->NAMA . '</option>';
                } else {
                    echo '<option value="' . $row->KODE . '">' . $row->NAMA . '</option>';
                }
            }
        } else {
            echo '<option value="">...</option>';
        }
        echo '</select>';
    }

}


if (!function_exists('showDropdownFormasiTindakanJasa')) {
    /*
     * membuat dropdown formasi
     * value / selected diisi $value
     */

    function showDropdownFormasiTindakanJasa($attribute = 'name="formasiTindakanJasa" id="formasiTindakanJasa"', $value = '', $labelFirstOption = '...') {
        $ci = & get_instance();
        $ci->load->model('jasa_pelayanan/lap_jasa_per_dokter_model');
        $data = $ci->lap_jasa_per_dokter_model->dataFormasiTindakanJasa();
        echo '<select ' . $attribute . '>';
        if ($data != NULL) {
            if (count($data) > 1) {
                echo '<option value="">' . $labelFirstOption . '</option>';
            }
            foreach ($data as $row) {
                if ($row->KODE == $value) {
                    echo '<option value="' . $row->KODE . '" selected >' . $row->NAMA . '</option>';
                } else {
                    echo '<option value="' . $row->KODE . '">' . $row->NAMA . '</option>';
                }
            }
        } else {
            echo '<option value="">...</option>';
        }
        echo '</select>';
    }

}
