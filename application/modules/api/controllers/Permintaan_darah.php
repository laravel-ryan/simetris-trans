<?php

defined('BASEPATH') OR exit('No direct script access allowed');
require APPPATH . '/libraries/REST_Controller.php';

class Permintaan_darah extends BD_Controller {

    public function __construct() {
        parent::__construct();
        $this->auth();
        $this->load->model('api/permintaan_darah_model');
    }

    /**
     * POST index.php/api/permintaan_darah/refresh_token
     *
     * Refresh/generate JWT baru untuk akses API.
     *
     * Request body (opsional):
     *   - sub (string, default: userapi)
     *   - exp (int, unix timestamp, default: 1 tahun dari hari ini)
     *   - iss (string, default: http://uptd-kemenkes.devs/)
     *   - aud (string, default: http://uptd-kemenkes.devs/)
     *
     * Response:
     *   {
     *     "token": "...jwt...",
     *     "exp":  ...,
     *     "iss":  ...,
     *     "aud":  ...
     *   }
     */
    public function refresh_token_post()
    {
        // Ambil input opsional
        $raw     = file_get_contents('php://input');
        $payload = json_decode($raw, TRUE);
        if (!is_array($payload)) $payload = array();

        $sub = isset($payload['sub']) ? $payload['sub'] : $this->username_RestApi;
        $exp = isset($payload['exp']) ? (int)$payload['exp'] : (time() + 365*24*60*60); // 1 tahun
        $iss = isset($payload['iss']) ? $payload['iss'] : 'http://uptd-kemenkes.devs/';
        $aud = isset($payload['aud']) ? $payload['aud'] : 'http://uptd-kemenkes.devs/';

        // Build JWT payload
        $jwtPayload = array(
            'sub' => $sub,
            'exp' => $exp,
            'iss' => $iss,
            'aud' => $aud
        );

        // Generate token
        require_once APPPATH . '/libraries/php-jwt/JWT.php';
        $token = \Firebase\JWT\JWT::encode($jwtPayload, $this->jwt_key);

        return $this->response(array(
            'token' => $token,
            'exp'   => $exp,
            'iss'   => $iss,
            'aud'   => $aud
        ), 200);
    }

    /**
     * POST index.php/api/permintaan_darah/simpan_wo
     *
     * Simpan Work Order Permintaan Labu Darah.
     * Request body: JSON (Content-Type: application/json)
     *
     * Contoh payload:
     * {
     *   "kunj_id": 12345,
     *   "noreg": "0123456789",
     *   "norm": "001234567",
     *   "instalasi": "0101",
     *   "is_rencana": false,
     *   "id_rencana": null,
     *   "user_id": "nana",
     *   "del_labu_darah_id": [],
     *   "wo_list": [
     *     {
     *       "tgl_wo": "25-05-2026",
     *       "jam_wo": "08:30",
     *       "no_wo_labu": "",
     *       "no_permintaan": "",
     *       "goldar": "A",
     *       "rhesus": "1",
     *       "goldar_uptd": "",
     *       "rhesus_uptd": "",
     *       "is_residen": false,
     *       "dokter": "DOK001",
     *       "nama_residen_manual": "",
     *       "is_cito": false,
     *       "pemeriksaan": "",
     *       "keterangan_permintaan": "Catatan permintaan",
     *       "keterangan_uptd": "",
     *       "status_batal": "0",
     *       "alasan_batal": null,
     *       "keterangan_batal": null,
     *       "komponen": [
     *         {
     *           "id": null,
     *           "jenis_darah": "PRC",
     *           "jumlah_permintaan": 2,
     *           "satuan": "Kantong",
     *           "volume": "250",
     *           "indikasi_transfusi": "",
     *           "tgl_pakai": "25-05-2026",
     *           "jam_pakai": "10:00"
     *         }
     *       ]
     *     }
     *   ]
     * }
     */
    public function simpan_wo_post()
    {
        // Parse JSON body
        $raw     = file_get_contents('php://input');
        $payload = json_decode($raw, TRUE);

        if (json_last_error() !== JSON_ERROR_NONE || !is_array($payload)) {
            return $this->response(array(
                'status'  => FALSE,
                'message' => 'Request body harus berupa JSON yang valid.'
            ), 400);
        }

        // Validasi field wajib level atas
        $requiredFields = array('kunj_id', 'noreg', 'norm', 'instalasi', 'wo_list');
        foreach ($requiredFields as $field) {
            if (empty($payload[$field]) && $payload[$field] !== 0) {
                return $this->response(array(
                    'status'  => FALSE,
                    'message' => 'Field \'" . $field . "\' wajib diisi.'
                ), 422);
            }
        }

        if (!is_array($payload['wo_list']) || count($payload['wo_list']) === 0) {
            return $this->response(array(
                'status'  => FALSE,
                'message' => 'wo_list harus berisi minimal satu item.'
            ), 422);
        }

        // Validasi setiap WO: tgl_wo, jam_wo, dan komponen
        foreach ($payload['wo_list'] as $idx => $wo) {
            $woNum = $idx + 1;
            if (empty($wo['tgl_wo'])) {
                return $this->response(array(
                    'status'  => FALSE,
                    'message' => 'wo_list[' . $idx . '].tgl_wo wajib diisi (WO ke-' . $woNum . ').'
                ), 422);
            }
            if (empty($wo['jam_wo'])) {
                return $this->response(array(
                    'status'  => FALSE,
                    'message' => 'wo_list[' . $idx . '].jam_wo wajib diisi (WO ke-' . $woNum . ').'
                ), 422);
            }
            if (empty($wo['komponen']) || !is_array($wo['komponen'])) {
                return $this->response(array(
                    'status'  => FALSE,
                    'message' => 'wo_list[' . $idx . '].komponen wajib diisi minimal satu komponen darah (WO ke-' . $woNum . ').'
                ), 422);
            }
            foreach ($wo['komponen'] as $kidx => $komp) {
                if (empty($komp['jenis_darah'])) {
                    return $this->response(array(
                        'status'  => FALSE,
                        'message' => 'wo_list[' . $idx . '].komponen[' . $kidx . '].jenis_darah wajib diisi.'
                    ), 422);
                }
                if (empty($komp['jumlah_permintaan'])) {
                    return $this->response(array(
                        'status'  => FALSE,
                        'message' => 'wo_list[' . $idx . '].komponen[' . $kidx . '].jumlah_permintaan wajib diisi dan tidak boleh nol.'
                    ), 422);
                }
            }
        }

        // --- Tambahan: Cek & insert pasien dan kunjungan jika perlu ---
        $dataPasien = array(
            'norm'        => trim($payload['norm']),
            'id_kunj'     => trim($payload['kunj_id']),
            'noreg'       => trim($payload['noreg']),
            // Ambil tgl_jam_reg dari WO pertama jika ada
            'tgl_jam_reg' => isset($payload['wo_list'][0]['tgl_wo'], $payload['wo_list'][0]['jam_wo'])
                ? ($payload['wo_list'][0]['tgl_wo'] . ' ' . $payload['wo_list'][0]['jam_wo'])
                : null,
            'nama'        => isset($payload['nama'])      ? $payload['nama']      : null,
            'tglLahir'    => isset($payload['tgl_lahir']) ? $payload['tgl_lahir'] : null,
            'alamat'      => isset($payload['alamat'])    ? $payload['alamat']    : null,
        );
        $cekResult = $this->permintaan_darah_model->saveDataPasien($dataPasien);
        if (!$cekResult['pasien']['status']) {
            return $this->response(array(
                'status'  => FALSE,
                'message' => 'Gagal proses data pasien: ' . $cekResult['pasien']['message'],
                'pasien'  => $cekResult['pasien']
            ), 422);
        }
        if (!$cekResult['kunjungan']['status']) {
            return $this->response(array(
                'status'  => FALSE,
                'message' => 'Gagal proses data kunjungan: ' . $cekResult['kunjungan']['message'],
                'kunjungan' => $cekResult['kunjungan']
            ), 422);
        }
        // --- END Tambahan ---

        // Set session userid untuk audit trail di model (tlabudrh_userinsert / tlabudrh_userupdate)
        $userId = !empty($payload['user_id']) ? $payload['user_id'] : '1';

        // Transform payload JSON ke format array yang dipahami saveWoLabuDarah()
        $modelData = $this->_transformPayload($payload);

        $result = $this->permintaan_darah_model->saveWoLabuDarah($modelData);

        $httpCode = $result['status'] ? 200 : 422;
        return $this->response(array(
            'status'  => $result['status'],
            'message' => $result['msg'],
            'data'    => array(
                "id_labu_darah" => $result['id_labu_darah']
            )
        ), $httpCode);
    }

    /**
     * POST index.php/api/permintaan_darah/cek_dan_simpan_pasien
     *
     * Cek dan simpan data pasien serta kunjungan:
     *   1. Jika pasien dengan norm belum ada di mst_pasien → insert; jika sudah ada → abaikan.
     *   2. Jika kunjungan dengan id_kunj belum ada di trans_kunj_pasien → insert; jika sudah ada → abaikan.
     *
     * Request body: JSON (Content-Type: application/json)
     *
     * Field wajib:
     *   - norm          : Nomor rekam medis pasien
     *   - id_kunj       : ID kunjungan pasien
     *   - noreg         : Nomor registrasi (2 karakter pertama digunakan sebagai kode jenis pelayanan)
     *   - tgl_jam_reg   : Tanggal & jam registrasi, format DD-MM-YYYY HH24:MI  (contoh: "25-05-2026 08:30")
     *
     * Field opsional:
     *   - nama          : Nama pasien
     *   - tgl_lahir     : Tanggal lahir, format DD-MM-YYYY
     *   - alamat        : Alamat pasien
     */
    public function cek_dan_simpan_pasien_post()
    {
        $raw     = file_get_contents('php://input');
        $payload = json_decode($raw, TRUE);

        if (json_last_error() !== JSON_ERROR_NONE || !is_array($payload)) {
            return $this->response(array(
                'status'  => FALSE,
                'message' => 'Request body harus berupa JSON yang valid.'
            ), 400);
        }

        $requiredFields = array('norm', 'id_kunj', 'noreg', 'tgl_jam_reg');
        foreach ($requiredFields as $field) {
            if (!isset($payload[$field]) || trim($payload[$field]) === '') {
                return $this->response(array(
                    'status'  => FALSE,
                    'message' => 'Field \'' . $field . '\' wajib diisi.'
                ), 422);
            }
        }

        $data = array(
            'norm'        => trim($payload['norm']),
            'id_kunj'     => trim($payload['id_kunj']),
            'noreg'       => trim($payload['noreg']),
            'tgl_jam_reg' => trim($payload['tgl_jam_reg']),
            'nama'        => isset($payload['nama'])      ? $payload['nama']      : null,
            'tglLahir'    => isset($payload['tgl_lahir']) ? $payload['tgl_lahir'] : null,
            'alamat'      => isset($payload['alamat'])    ? $payload['alamat']    : null,
        );

        $result = $this->permintaan_darah_model->saveDataPasien($data);

        $success = $result['pasien']['status'] && $result['kunjungan']['status'];
        $httpCode = $success ? 200 : 422;

        return $this->response(array(
            'status'    => $success,
            'message'   => $success ? 'Proses selesai.' : 'Terjadi kesalahan saat memproses data.',
            'pasien'    => $result['pasien'],
            'kunjungan' => $result['kunjungan'],
        ), $httpCode);
    }

    /**
     * Transformasi payload JSON (format API) ke format nested array
     * yang diharapkan oleh permintaan_darah_model::saveWoLabuDarah().
     *
     * saveWoLabuDarah() menggunakan index $i mulai dari 1 (bukan 0),
     * dan $jdkey sebagai index komponen darah per WO.
     */
    private function _transformPayload($payload)
    {
        $data = array();
        $data['kunjId']    = $payload['kunj_id'];
        $data['noreg']     = $payload['noreg'];
        $data['norm']      = $payload['norm'];
        $data['instalasi'] = $payload['instalasi'];
        $data['isRencana'] = !empty($payload['is_rencana']) ? TRUE : FALSE;
        $data['idRencana'] = isset($payload['id_rencana']) ? $payload['id_rencana'] : null;
        $data['delLabuDarahId'] = (isset($payload['del_labu_darah_id']) && is_array($payload['del_labu_darah_id']))
            ? $payload['del_labu_darah_id']
            : array();

        foreach ($payload['wo_list'] as $i => $wo) {
            $idx = $i + 1; // model loop mulai dari 1

            $data['input_wo_labu_darah_tgl_wo'][$idx][0]                = isset($wo['tgl_wo'])               ? $wo['tgl_wo']               : '';
            $data['input_wo_labu_darah_jam_wo'][$idx][0]                = isset($wo['jam_wo'])               ? $wo['jam_wo']               : '';
            $data['input_wo_labu_darah_no_permintaan'][$idx][0]         = isset($wo['no_permintaan'])         ? $wo['no_permintaan']         : '';
            $data['input_wo_labu_darah_goldar'][$idx][0]                = isset($wo['goldar'])                ? $wo['goldar']               : '';
            $data['input_wo_labu_darah_rhesus'][$idx][0]                = isset($wo['rhesus'])                ? $wo['rhesus']               : '';
            $data['input_wo_labu_darah_goldar_uptd'][$idx][0]           = isset($wo['goldar_uptd'])           ? $wo['goldar_uptd']          : '';
            $data['input_wo_labu_darah_rhesus_uptd'][$idx][0]           = isset($wo['rhesus_uptd'])           ? $wo['rhesus_uptd']          : '';
            $data['input_wo_labu_darah_is_residen'][$idx][0]            = !empty($wo['is_residen'])           ? '1'                         : '';
            $data['input_wo_labu_darah_dokter'][$idx][0]                = isset($wo['dokter'])                ? $wo['dokter']               : '';
            $data['input_wo_labu_darah_nama_residen_manual'][$idx][0]   = isset($wo['nama_residen_manual'])   ? $wo['nama_residen_manual']  : '';
            $data['input_wo_labu_darah_is_cito'][$idx][0]               = !empty($wo['is_cito'])              ? '1'                         : '';
            $data['input_wo_labu_darah_pemeriksaan'][$idx][0]           = isset($wo['pemeriksaan'])           ? $wo['pemeriksaan']          : '';
            $data['input_wo_labu_darah_keterangan_permintaan'][$idx][0] = isset($wo['keterangan_permintaan']) ? $wo['keterangan_permintaan']: '';
            $data['input_wo_labu_darah_keterangan_uptd'][$idx][0]       = isset($wo['keterangan_uptd'])       ? $wo['keterangan_uptd']      : '';
            $data['input_wo_labu_darah_status_batal'][$idx][0]          = isset($wo['status_batal'])          ? $wo['status_batal']         : '0';
            $data['input_wo_labu_darah_alasan_batal'][$idx][0]          = isset($wo['alasan_batal'])          ? $wo['alasan_batal']         : null;
            $data['input_wo_labu_darah_keterangan_batal'][$idx][0]      = isset($wo['keterangan_batal'])      ? $wo['keterangan_batal']     : null;
            $data['input_wo_labu_darah_diagnosa'][$idx][0]              = isset($wo['diagnosa'])              ? $wo['diagnosa']             : null;
            $data['input_wo_labu_darah_kode_diagnosa'][$idx][0]         = isset($wo['kode_diagnosa'])         ? $wo['kode_diagnosa']        : null;

            $komponen = (isset($wo['komponen']) && is_array($wo['komponen'])) ? $wo['komponen'] : array();
            foreach ($komponen as $jdkey => $komp) {
                $data['input_wo_labu_darah_id'][$idx][$jdkey]                       = isset($komp['id'])                 ? $komp['id']                : '';
                $data['input_wo_labu_darah_jenis_darah'][$idx][$jdkey]              = isset($komp['jenis_darah'])         ? $komp['jenis_darah']       : '';
                $data['input_wo_labu_darah_jumlah_permintaan'][$idx][$jdkey]        = isset($komp['jumlah_permintaan'])   ? $komp['jumlah_permintaan'] : '';
                $data['input_wo_labu_darah_satuan'][$idx][$jdkey]                   = isset($komp['satuan'])              ? $komp['satuan']            : '';
                $data['input_wo_labu_darah_volume'][$idx][$jdkey]                   = isset($komp['volume'])              ? $komp['volume']            : '';
                $data['input_wo_labu_darah_jenis_indikasi_transfusi'][$idx][$jdkey] = isset($komp['indikasi_transfusi'])  ? $komp['indikasi_transfusi']: '';
                $data['input_wo_labu_darah_tgl_pakai'][$idx][$jdkey]                = isset($komp['tgl_pakai'])           ? $komp['tgl_pakai']         : '';
                $data['input_wo_labu_darah_jam_pakai'][$idx][$jdkey]                = isset($komp['jam_pakai'])           ? $komp['jam_pakai']         : '';
                // no_wo_labu per komponen (satu WO bisa punya no_wo yang sama di semua komponen)
                $data['input_wo_labu_darah_no_wo_labu'][$idx][$jdkey]               = isset($wo['no_wo_labu'])            ? $wo['no_wo_labu']          : '';
            }
        }

        return $data;
    }
}
