<?php

defined('BASEPATH') OR exit('No direct script access allowed');
require APPPATH . '/libraries/REST_Controller.php';

class Pegawai extends BD_Controller {

    public function __construct() {
        parent::__construct();
        $this->auth();
    }

    public function import_post()
    {
        // Ambil data JSON dari body request
        $data = json_decode($this->input->raw_input_stream, true);
        if (!is_array($data)) {
            return $this->response([
                'status' => false,
                'message' => 'Invalid JSON data.'
            ], 400);
        }

        // Pastikan data berupa array of pegawai
        if (!isset($data['pegawai']) || !is_array($data['pegawai'])) {
            return $this->response([
                'status' => false,
                'message' => 'Data pegawai tidak ditemukan atau format salah.'
            ], 400);
        }

        

        // Validasi duplikasi mpg_noktp sebelum import
        $noktpList = array_column($data['pegawai'], 'no_ktp');
        $noktpList = array_filter($noktpList); // Hanya yang tidak null/kosong
        if (!empty($noktpList)) {
            $this->load->database();
            $this->db->where_in('mpg_noktp', $noktpList);
            $duplikat = $this->db->get('mst_pegawai')->result_array();
            if (!empty($duplikat)) {
                $duplikatNoktp = array_column($duplikat, 'mpg_noktp');
                return $this->response([
                    'status' => false,
                    'message' => 'Terdapat duplikasi mpg_noktp pada data yang diimport.',
                    'duplikat_noktp' => $duplikatNoktp
                ], 409);
            }
        }

        $result = $this->importPegawai($data['pegawai']);

        $status = ($result['failed'] === 0);
        $http_code = $status ? 200 : 207; // 207: Multi-Status

        return $this->response([
            'status' => $status,
            'inserted' => $result['inserted'],
            'failed' => $result['failed'],
            'errors' => $result['errors'],
            'message' => $status ? 'Import berhasil.' : 'Sebagian data gagal diimport.'
        ], $http_code);
    }
    
    
    

    /**
     * Import data pegawai ke tabel mst_pegawai
     * @param array $dataPegawai Array data pegawai
     * @return array Hasil import (berhasil/gagal)
     */
    public function importPegawai($dataPegawai = [])
    {
        // Kolom referensi tabel mst_pegawai
        $columns = [
            'id_pegawai',
            'tipe_pegawai',
            'nip',
            'nama',
            'no_ktp',
            'gelar_depan',
            'gelar_belakang',
            'tempat_lahir',
            'tanggal_lahir',
            'jenis_kelamin',
            'alamat',
            'no_hp',
            'email',
            'status_pegawai',
            'id_jabatan',
            'id_unit_kerja',
            'id_golongan',
            'foto',
            'created_at',
            'updated_at'
        ];

        $this->load->database();
        $inserted = 0;
        $failed = 0;
        $errors = [];

        foreach ($dataPegawai as $pegawai) {
            $insertData = [];
            foreach ($columns as $col) {
                $insertData[$col] = isset($pegawai[$col]) ? $pegawai[$col] : null;
            }
            try {
                if ($this->db->insert('mst_pegawai', $insertData)) {
                    $inserted++;
                } else {
                    $failed++;
                    $errors[] = $this->db->error();
                }
            } catch (Exception $e) {
                $failed++;
                $errors[] = $e->getMessage();
            }
        }

        return [
            'inserted' => $inserted,
            'failed' => $failed,
            'errors' => $errors
        ];
    }

    
}