<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Generate_pendonor_dummy_model extends MY_Model {

	public function __construct() {
		parent::__construct();
		$this->db = $this->load->database('uptd', TRUE);
	}

	public function generate($jumlah, $sumberNama, $userId) {
		$referensi = $this->getReferensi($jumlah);
		if (!$referensi['status']) {
			return $referensi;
		}

		$this->db->trans_begin();

		$hasil = array();
		$nikTerpakai = array();
		for ($i = 0; $i < $jumlah; $i++) {
			$alamat = $referensi['alamat'][array_rand($referensi['alamat'])];
			$agama = $referensi['agama'][array_rand($referensi['agama'])];
			$pekerjaan = $referensi['pekerjaan'][array_rand($referensi['pekerjaan'])];
			$goldar = $referensi['goldar'][array_rand($referensi['goldar'])];
			$pegawai = $referensi['pegawai'][array_rand($referensi['pegawai'])];
			$petugasHb = $referensi['pegawai'][array_rand($referensi['pegawai'])];
			$dokter = $referensi['dokter'][array_rand($referensi['dokter'])];
			$kelompokDonor = $referensi['kelompok_donor'][array_rand($referensi['kelompok_donor'])];
			$jenisKantong = $referensi['jenis_kantong'][array_rand($referensi['jenis_kantong'])];

			// Gunakan sumber nomor yang sama dengan pendaftaran donor biasa.
			$noKartu = $this->db
				->query('SELECT f_get_no_kartu_donor() AS no_kartu_donor')
				->row()
				->no_kartu_donor;

			if (empty($noKartu)) {
				$this->db->trans_rollback();
				return array(
					'status' => FALSE,
					'data' => array(),
					'msg' => 'Nomor kartu donor gagal dibuat. Seluruh proses dibatalkan.',
				);
			}

			$nik = $this->generateNik($nikTerpakai);
			$nikTerpakai[$nik] = TRUE;
			$nama = $this->generateNama($sumberNama);
			$gender = mt_rand(0, 1) === 1 ? 'L' : 'P';
			$rhesus = mt_rand(1, 100) <= 90 ? '1' : '2';
			$usia = mt_rand(18, 55);
			$tanggalLahir = date('Y-m-d', strtotime('-' . $usia . ' years -' . mt_rand(0, 364) . ' days'));
			$pemeriksaan = array(
				'berat_badan' => mt_rand(50, 90),
				'tinggi_badan' => mt_rand(150, 185),
				'hb' => number_format(mt_rand(125, 170) / 10, 1, '.', ''),
				'sistole' => mt_rand(100, 130),
				'diastole' => mt_rand(70, 85),
			);

			$dataDonor = array(
				'mpd_no_kartu' => $noKartu,
				'mpd_nama_pendonor' => $nama,
				'mpd_userdaftar' => $userId,
				'mpd_tmp_lhr' => strtoupper($alamat['kota_nama']),
				'mpd_gender' => $gender,
				'mpd_notelp' => '081279066668',
				'mpd_noident' => $nik,
				'mpd_status_wni' => '0',
				'mpd_alamat' => 'JL. ' . $this->generateNamaJalan($sumberNama) . ' NO. ' . mt_rand(1, 150),
				'mpd_rt' => str_pad(mt_rand(1, 15), 3, '0', STR_PAD_LEFT),
				'mpd_rw' => str_pad(mt_rand(1, 10), 3, '0', STR_PAD_LEFT),
				'mpd_kodepos' => (string) mt_rand(10000, 99999),
				'mpd_rhesus' => $rhesus,
				'ref_goldar_rgd_kode' => $goldar['kode'],
				'ref_agama_rag_kode' => $agama['kode'],
				'ref_negara_rne_kode' => $referensi['negara']['kode'],
				'ref_propinsi_rpr_kode' => $alamat['propinsi_kode'],
				'ref_kotakab_rko_kode' => $alamat['kota_kode'],
				'ref_kecamatan_rkc_kode' => $alamat['kecamatan_kode'],
				'ref_kelurahan_rkl_kode' => $alamat['kelurahan_kode'],
				'ref_pekerjaan_rpk_kode' => $pekerjaan['kode'],
				'mpd_userupdate' => $userId,
				'mst_pegawai_mpg_kode_petugas' => $pegawai['kode'],
				'mpd_catatan' => 'DATA DUMMY - GENERATED ' . date('Y-m-d H:i:s'),
				'mpd_is_pegawai_rs' => '0',
			);

			// Validasi terakhir tepat sebelum insert. Jangan pernah menyimpan ulang
			// nomor kartu donor atau NIK yang sudah ada di master pendonor.
			if ($this->identitasExists($noKartu, $nik)) {
				$this->db->trans_rollback();
				return array(
					'status' => FALSE,
					'data' => array(),
					'msg' => 'Nomor kartu ' . $noKartu . ' atau NIK ' . $nik . ' sudah tersimpan. Seluruh proses dibatalkan.',
				);
			}

			$this->db->set('mpd_tgldaftar', 'CURRENT_TIMESTAMP', FALSE);
			$this->db->set('mpd_tgl_lhr', $tanggalLahir);
			$this->db->set('mpd_lastupdate', 'CURRENT_TIMESTAMP', FALSE);
			if (!$this->db->insert('mst_pendonor_darah', $dataDonor)) {
				$this->db->trans_rollback();
				return $this->failure();
			}

			if (!$this->insertRegistrasi(
				$noKartu,
				$goldar['kode'],
				$rhesus,
				$userId,
				$pemeriksaan,
				$petugasHb,
				$dokter,
				$kelompokDonor,
				$jenisKantong
			)) {
				$this->db->trans_rollback();
				return $this->failure();
			}

			$hasil[] = array(
				'no_kartu' => $noKartu,
				'nik' => $nik,
				'nama' => $nama,
				'gender' => $gender,
				'golongan_darah' => $goldar['nama'] . ($rhesus === '1' ? '+' : '-'),
				'alamat' => $alamat['kelurahan_nama'] . ', ' . $alamat['kecamatan_nama'] . ', ' . $alamat['kota_nama'],
				'petugas' => $pegawai['nama'],
				'hb' => $pemeriksaan['hb'],
				'berat_tinggi' => $pemeriksaan['berat_badan'] . ' kg / ' . $pemeriksaan['tinggi_badan'] . ' cm',
				'tekanan_darah' => $pemeriksaan['sistole'] . '/' . $pemeriksaan['diastole'],
				'petugas_hb' => $petugasHb['nama'],
				'dokter' => $dokter['nama'],
				'status_dokter' => 'Diterima',
			);
		}

		if ($this->db->trans_status() === TRUE) {
			$this->db->trans_commit();
			return array('status' => TRUE, 'data' => $hasil, 'msg' => '');
		}

		$this->db->trans_rollback();
		return $this->failure();
	}

	private function insertRegistrasi(
		$noKartu,
		$goldar,
		$rhesus,
		$userId,
		$pemeriksaan,
		$petugasHb,
		$dokter,
		$kelompokDonor,
		$jenisKantong
	) {
		$data = array(
			'tmcp_id' => $this->pg_get_sequence('sc_trans_med_check_pendonor'),
			'mst_pend_drh_mpd_no_kartu' => $noKartu,
			'tmcp_jenis_donor' => '1',
			'tmcp_is_luar_rs' => '0',
			'tmcp_bb' => $pemeriksaan['berat_badan'],
			'tmcp_tb' => $pemeriksaan['tinggi_badan'],
			'tmcp_hb' => $pemeriksaan['hb'],
			'ref_goldar_rgd_kode' => $goldar,
			'tmcp_rhesus' => $rhesus,
			'mst_kel_donor_drh_mkdd_kd' => $kelompokDonor['kode'],
			'mst_pegawai_mpg_kode_hb' => $petugasHb['kode'],
			'tmcp_nama_petugas_hb' => $petugasHb['nama'],
			'tmcp_no_lot_reagensia' => 'DUMMY-GD-' . date('Ym'),
			'tmcp_no_lot_reagen_rhesus' => 'DUMMY-RH-' . date('Ym'),
			'tmcp_tekanan_darah_atas' => $pemeriksaan['sistole'],
			'tmcp_tekanan_darah_bawah' => $pemeriksaan['diastole'],
			'tmcp_status_diterima' => '1',
			'mst_pegawai_mpg_kode_dkt' => $dokter['kode'],
			'tmcp_nama_petugas_dkt' => $dokter['nama'],
			'ref_jns_kant_uptd_rjku_kode' => $jenisKantong['kode'],
			'tmcp_anamnesa' => '1',
			'tmcp_status_apheresis' => '0',
			'tmcp_is_resident' => '0',
			'tmcp_isbatal' => '0',
			'tmcp_userinsert' => $userId,
			'tmcp_userupdate' => $userId,
		);

		$this->db->set('tmcp_tgl_registrasi', 'CURRENT_TIMESTAMP', FALSE);
		$this->db->set('tmcp_tgl_med_check', 'CURRENT_TIMESTAMP', FALSE);
		$this->db->set('tmcp_ed_lot_reagensia', "CURRENT_DATE + INTERVAL '1 year'", FALSE);
		$this->db->set('tmcp_ed_lot_reagen_rhesus', "CURRENT_DATE + INTERVAL '1 year'", FALSE);
		$this->db->set('tmcp_insertdate', 'CURRENT_TIMESTAMP', FALSE);
		$this->db->set('tmcp_lastupdate', 'CURRENT_TIMESTAMP', FALSE);

		return $this->db->insert('trans_med_check_pendonor', $data);
	}

	private function identitasExists($noKartu, $nik) {
		return $this->db
			->select('mpd_no_kartu')
			->from('mst_pendonor_darah')
			->group_start()
				->where('mpd_no_kartu', $noKartu)
				->or_where('mpd_noident', $nik)
			->group_end()
			->limit(1)
			->get()
			->num_rows() > 0;
	}

	private function generateNik($nikTerpakai) {
		do {
			$nik = (string) mt_rand(1, 9);
			for ($i = 1; $i < 16; $i++) {
				$nik .= (string) mt_rand(0, 9);
			}

			$exists = $this->db
				->select('mpd_no_kartu')
				->from('mst_pendonor_darah')
				->where('mpd_noident', $nik)
				->limit(1)
				->get()
				->num_rows() > 0;
		} while ($exists || isset($nikTerpakai[$nik]));

		return $nik;
	}

	private function generateNama($sumberNama) {
		$token = array();
		foreach ($sumberNama as $nama) {
			$bagian = preg_split('/\s+/', preg_replace('/[^A-Z ]/', '', strtoupper($nama)));
			foreach ($bagian as $item) {
				if (strlen($item) >= 3) {
					$token[] = $item;
				}
			}
		}

		if (empty($token)) {
			return $sumberNama[array_rand($sumberNama)];
		}

		$jumlahKata = mt_rand(2, 4);
		$nama = array();
		while (count($nama) < $jumlahKata) {
			$kata = $token[array_rand($token)];
			if (!in_array($kata, $nama)) {
				$nama[] = $kata;
			}
		}

		return implode(' ', $nama);
	}

	private function generateNamaJalan($sumberNama) {
		$nama = preg_replace('/[^A-Z ]/', '', $sumberNama[array_rand($sumberNama)]);
		$bagian = preg_split('/\s+/', trim($nama));
		return !empty($bagian[0]) ? $bagian[0] : 'MELATI';
	}

	private function getReferensi($jumlah) {
		$negara = $this->db->query("
			SELECT rne_kode AS kode, rne_nama AS nama
			FROM ref_negara
			WHERE rne_isaktif = '1' AND UPPER(rne_nama) = 'INDONESIA'
			LIMIT 1
		")->row_array();

		$goldar = $this->db->query("
			SELECT rgd_kode AS kode, rgd_nama AS nama
			FROM ref_goldar
			WHERE rgd_isaktif = '1' AND UPPER(rgd_nama) IN ('A', 'B', 'AB', 'O')
		")->result_array();

		$agama = $this->db->query("
			SELECT rag_kode AS kode, rag_nama AS nama
			FROM ref_agama
			WHERE rag_isaktif = '1' AND UPPER(rag_nama) NOT IN ('TIDAK TAHU', 'LAINNYA')
		")->result_array();

		$pekerjaan = $this->db->query("
			SELECT rpk_kode AS kode, rpk_nama AS nama
			FROM ref_pekerjaan
			WHERE rpk_isaktif = '1' AND UPPER(rpk_nama) NOT LIKE '%DIBAWAH UMUR%'
		")->result_array();

		$pegawai = $this->db->query("
			SELECT mpg_kode AS kode, mpg_nama AS nama
			FROM mst_pegawai
			WHERE TRIM(mpg_isaktif) = '1'
		")->result_array();

		$dokter = $this->db->query("
			SELECT mpg_kode AS kode, mpg_nama AS nama
			FROM mst_pegawai
			WHERE TRIM(mpg_isaktif) = '1'
				AND TRIM(mpg_tipe_pegawai) = '1'
		")->result_array();

		$kelompokDonor = $this->db->query("
			SELECT mkdd_kode AS kode, mkdd_nama AS nama
			FROM mst_kelompok_donor_darah
			WHERE mkdd_isaktif = '1'
		")->result_array();

		$jenisKantong = $this->db->query("
			SELECT rjku_kode AS kode, rjku_nama AS nama
			FROM ref_jenis_kantong_uptd
			WHERE rjku_isaktif = '1'
				AND rjku_kode IN ('001', '002', '003')
		")->result_array();

		$limit = max(25, min(200, (int) $jumlah));
		$alamat = $this->db->query("
			SELECT
				rpr.rpr_kode AS propinsi_kode,
				rpr.rpr_nama AS propinsi_nama,
				rko.rko_kode AS kota_kode,
				rko.rko_nama AS kota_nama,
				rkc.rkc_kode AS kecamatan_kode,
				rkc.rkc_nama AS kecamatan_nama,
				rkl.rkl_kode AS kelurahan_kode,
				rkl.rkl_nama AS kelurahan_nama
			FROM ref_kelurahan rkl
			JOIN ref_kecamatan rkc ON rkc.rkc_kode = rkl.ref_kecamatan_rkc_kode
			JOIN ref_kotakab rko ON rko.rko_kode = rkc.ref_kotakab_rko_kode
			JOIN ref_propinsi rpr ON rpr.rpr_kode = rko.ref_propinsi_rpr_kode
			WHERE rkl.rkl_isaktif = '1'
				AND rkc.rkc_isaktif = '1'
				AND rko.rko_isaktif = '1'
				AND rpr.rpr_isaktif = '1'
			ORDER BY RANDOM()
			LIMIT " . $limit
		)->result_array();

		if (
			empty($negara)
			|| empty($goldar)
			|| empty($agama)
			|| empty($pekerjaan)
			|| empty($pegawai)
			|| empty($dokter)
			|| empty($kelompokDonor)
			|| empty($jenisKantong)
			|| empty($alamat)
		) {
			return array(
				'status' => FALSE,
				'data' => array(),
				'msg' => 'Data referensi aktif untuk registrasi, pemeriksaan darah, atau pemeriksaan dokter belum lengkap.',
			);
		}

		return array(
			'status' => TRUE,
			'negara' => $negara,
			'goldar' => $goldar,
			'agama' => $agama,
			'pekerjaan' => $pekerjaan,
			'pegawai' => $pegawai,
			'dokter' => $dokter,
			'kelompok_donor' => $kelompokDonor,
			'jenis_kantong' => $jenisKantong,
			'alamat' => $alamat,
		);
	}

	private function failure() {
		return array(
			'status' => FALSE,
			'data' => array(),
			'msg' => 'Terjadi kesalahan saat menyimpan. Seluruh proses dibatalkan dan tidak ada data yang disimpan.',
		);
	}
}

/*
 * End of file Generate_pendonor_dummy_model.php
 * Location: application/modules/uptd/models
 */
