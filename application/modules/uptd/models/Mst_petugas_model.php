<?php
if ( ! defined('BASEPATH')) exit('No direct script access allowed');

/**
 * Model MASTER PETUGAS (UPTD).
 *
 * Mengelola data petugas/pegawai yang dipakai pada dropdown "Nama Petugas"
 * di transaksi UPTD (registrasi donor, pemeriksaan, dll). Beroperasi pada
 * tabel mst_pegawai dengan cakupan mst_smf_msmf_kode IS NULL (petugas UPTD),
 * sama seperti filter dropdown pada Trans_reg_donor_model->dbGetNamaPegawai().
 *
 * Kategori:
 *   - Dokter      => mpg_tipe_pegawai = '1'  (dipakai filter Trans_pemeriksaan_dokter, dll)
 *   - Non-Dokter  => mpg_tipe_pegawai = '0'
 */
class Mst_petugas_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }

    /**
     * Generate kode petugas baru. Prefix mengikuti kategori:
     *   Dokter => D, Non-Dokter => P. Contoh: D004, P004.
     */
    private function generate_kode($tipe) {
        $prefix = ($tipe == '1') ? 'D' : 'P';
        $this->db->select("COALESCE(MAX(SUBSTRING(mpg_kode FROM 2)::int),0) AS no_urut", FALSE);
        $this->db->where("mpg_kode ~ '^".$prefix."[0-9]+\$'", NULL, FALSE);
        $qry = $this->db->get("mst_pegawai")->row();
        $next = ($qry && isset($qry->no_urut)) ? intval($qry->no_urut) + 1 : 1;
        return $prefix . str_pad($next, 3, '0', STR_PAD_LEFT);
    }

    public function add_petugas($params) {
        $response = array(
            'status' => TRUE,
            'result' => '',
            'data'   => NULL,
            'log'    => '',
            'msg'    => ''
        );

        if (empty($params['NAMA'])) {
            $response['status'] = FALSE;
            $response['msg']    = 'Nama petugas wajib diisi.';
            return $response;
        }

        $tipe = (isset($params['TIPE']) && $params['TIPE'] == '1') ? '1' : '0';
        $kode = $this->generate_kode($tipe);

        // Pastikan kode belum terpakai (mst_pegawai tak punya unique constraint).
        $this->db->where('mpg_kode', $kode, TRUE);
        if ($this->db->get('mst_pegawai')->num_rows() > 0) {
            $response['status'] = FALSE;
            $response['msg']    = 'Kode petugas ' . $kode . ' sudah ada. Silakan ulangi.';
            return $response;
        }

        try {
            $this->db->trans_begin();

            $this->db->set('mpg_kode', $kode, TRUE);
            $this->db->set('mpg_tipe_pegawai', $tipe, TRUE);
            $this->db->set('mpg_gelar_depan', $params['GELAR_DEPAN'], TRUE);
            $this->db->set('mpg_nama', $params['NAMA'], TRUE);
            $this->db->set('mpg_gelar_belakang', $params['GELAR_BELAKANG'], TRUE);
            $this->db->set('mpg_nip', $params['NIP'], TRUE);
            $this->db->set('mpg_jk', (isset($params['JK']) && $params['JK'] == 'P') ? 'P' : 'L', TRUE);
            $this->db->set('mpg_isaktif', (isset($params['IS_AKTIF']) && $params['IS_AKTIF'] == '0') ? '0' : '1', TRUE);
            $this->db->set('mpg_status_pemberian_gaji', '0', TRUE); // NOT NULL
            $this->db->set('mpg_lastupdate', 'NOW()', FALSE);
            $this->db->set('mpg_userupdate', $this->session->userdata('userid'), FALSE);
            $this->db->set('mpg_insertdate', 'NOW()', FALSE);
            $this->db->set('mpg_userinsert', $this->session->userdata('userid'), FALSE);
            // mst_smf_msmf_kode sengaja dibiarkan NULL agar muncul di dropdown Nama Petugas.
            $this->db->insert('mst_pegawai');

            if ($this->db->trans_status() === TRUE) {
                $this->db->trans_commit();
                $response['data'] = array('KODE' => $kode);
                $response['msg']  = 'Data petugas berhasil disimpan. Kode: ' . $kode;
            } else {
                $this->db->trans_rollback();
                $response['status'] = FALSE;
                $response['msg']    = 'Proses simpan gagal !';
            }
        } catch (Exception $e) {
            $this->db->trans_rollback();
            $response['status'] = FALSE;
            $response['msg']    = 'Proses simpan gagal !';
        }

        return $response;
    }

    public function update_petugas($params) {
        $response = array(
            'status' => TRUE,
            'result' => '',
            'data'   => NULL,
            'log'    => '',
            'msg'    => ''
        );

        if (empty($params['KODE'])) {
            $response['status'] = FALSE;
            $response['msg']    = 'Data tidak ditemukan. <br> Mohon refresh dan pilih kembali data yang akan diubah.';
            return $response;
        }
        if (empty($params['NAMA'])) {
            $response['status'] = FALSE;
            $response['msg']    = 'Nama petugas wajib diisi.';
            return $response;
        }

        $this->db->where('mpg_kode', $params['KODE'], TRUE);
        if ($this->db->get('mst_pegawai')->num_rows() < 1) {
            $response['status'] = FALSE;
            $response['msg']    = 'Data petugas tidak ditemukan. <br> Mohon refresh dan pilih kembali.';
            return $response;
        }

        $tipe = (isset($params['TIPE']) && $params['TIPE'] == '1') ? '1' : '0';

        try {
            $this->db->trans_begin();

            $this->db->set('mpg_tipe_pegawai', $tipe, TRUE);
            $this->db->set('mpg_gelar_depan', $params['GELAR_DEPAN'], TRUE);
            $this->db->set('mpg_nama', $params['NAMA'], TRUE);
            $this->db->set('mpg_gelar_belakang', $params['GELAR_BELAKANG'], TRUE);
            $this->db->set('mpg_nip', $params['NIP'], TRUE);
            $this->db->set('mpg_jk', (isset($params['JK']) && $params['JK'] == 'P') ? 'P' : 'L', TRUE);
            $this->db->set('mpg_isaktif', (isset($params['IS_AKTIF']) && $params['IS_AKTIF'] == '0') ? '0' : '1', TRUE);
            $this->db->set('mpg_lastupdate', 'NOW()', FALSE);
            $this->db->set('mpg_userupdate', $this->session->userdata('userid'), FALSE);

            $this->db->where('mpg_kode', $params['KODE'], TRUE);
            $this->db->update('mst_pegawai');

            if ($this->db->trans_status() === TRUE) {
                $this->db->trans_commit();
                $response['msg'] = 'Data petugas berhasil diubah.';
            } else {
                $this->db->trans_rollback();
                $response['status'] = FALSE;
                $response['msg']    = 'Proses ubah gagal !';
            }
        } catch (Exception $e) {
            $this->db->trans_rollback();
            $response['status'] = FALSE;
            $response['msg']    = 'Proses ubah gagal !';
        }

        return $response;
    }

    public function delete_petugas($params) {
        $response = array(
            'status' => TRUE,
            'result' => '',
            'data'   => NULL,
            'log'    => '',
            'msg'    => ''
        );

        if (empty($params['KODE'])) {
            $response['status'] = FALSE;
            $response['msg']    = 'Data tidak ditemukan.';
            return $response;
        }

        try {
            $this->db->trans_begin();
            $this->db->where('mpg_kode', $params['KODE'], TRUE);
            $this->db->delete('mst_pegawai');

            if ($this->db->trans_status() === TRUE) {
                $this->db->trans_commit();
                $response['msg'] = 'Data petugas berhasil dihapus.';
            } else {
                $this->db->trans_rollback();
                $response['status'] = FALSE;
                $response['msg']    = 'Petugas tidak dapat dihapus karena masih dipakai pada transaksi. Nonaktifkan saja.';
            }
        } catch (Exception $e) {
            $this->db->trans_rollback();
            $response['status'] = FALSE;
            $response['msg']    = 'Petugas tidak dapat dihapus karena masih dipakai pada transaksi. Nonaktifkan saja.';
        }

        return $response;
    }

    public function get_petugas($params) {
        $response = array(
            'status' => TRUE,
            'data'   => array(),
            'msg'    => 'Data tidak ditemukan'
        );

        // Alias fungsi (TRIM/CONCAT) di-quote eksplisit agar PostgreSQL tidak
        // melipat nama alias jadi huruf kecil (kolom biasa sudah di-quote CI).
        $this->db->select("mp.mpg_kode AS KODE");
        $this->db->select("mp.mpg_tipe_pegawai AS TIPE");
        $this->db->select('TRIM(mp.mpg_gelar_depan) AS "GELAR_DEPAN"', FALSE);
        $this->db->select("mp.mpg_nama AS NAMA");
        $this->db->select("mp.mpg_gelar_belakang AS GELAR_BELAKANG");
        $this->db->select("mp.mpg_nip AS NIP");
        $this->db->select("mp.mpg_jk AS JK");
        $this->db->select("mp.mpg_isaktif AS IS_AKTIF");
        $this->db->select('TRIM(CONCAT(TRIM(mp.mpg_gelar_depan),\' \',mp.mpg_nama,\' \',mp.mpg_gelar_belakang)) AS "NAMA_LENGKAP"', FALSE);

        if (!empty($params['KODE'])) {
            $this->db->where('mp.mpg_kode', $params['KODE']);
        }
        if (!empty($params['NAMA'])) {
            $this->db->where_like("LOWER(mp.mpg_nama)", strtolower($params['NAMA']));
        }
        if (isset($params['TIPE']) && $params['TIPE'] !== '') {
            $this->db->where('mp.mpg_tipe_pegawai', $params['TIPE']);
        }

        $this->db->from('mst_pegawai mp');
        $this->db->where('mp.mst_smf_msmf_kode IS NULL', NULL, FALSE);
        $this->db->order_by('mp.mpg_nama', 'asc');
        $data = $this->db->get();

        if ($data->num_rows() > 0) {
            $response['data'] = $data->result_array();
            $response['msg']  = 'Data ditemukan';
        }

        return $response;
    }
}
?>
