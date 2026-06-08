<?php

/**
 * Model for Transaksi Distribusi Labu Darah
 *
 * Date        Author           Description
 * ----------  ---------------  ------------------------------------
 * 17-01-2017  Tri Adi          Initial
 */
if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Permintaan_darah_model extends MY_Model {

	public function __construct() {
		parent::__construct();
	}

    public function saveWoLabuDarah($data) {

		$response = array(
			'status' => FALSE,
			'msg' => "Parameter yang dikirimkan tidak valid!",
			'id' => array()
		);

		$id = array();
		if (!empty($data['input_wo_labu_darah_tgl_wo'])) {
			$this->db->trans_begin();
			if ($data['isRencana'] === TRUE) {
				$lastKey = 1;
			} else {
				$lastArray = array_slice($data['input_wo_labu_darah_tgl_wo'], -1, 1, TRUE);
				$lastKey = key($lastArray);
			}
			
			$groupWoLabu = '';
			$tmpRow = NULL;
            $idLabuDarah = [];
			for ($i = 1; $i <= $lastKey; $i++) {
				if (!empty($data['input_wo_labu_darah_jenis_darah'][$i])) {


					foreach ($data['input_wo_labu_darah_jenis_darah'][$i] as $jdkey => $jdval) {
						if ($data['kunjId'] == $this->getIdKunjLabuDarah($data['input_wo_labu_darah_id'][$i][$jdkey]) OR empty($this->getIdKunjLabuDarah($data['input_wo_labu_darah_id'][$i][$jdkey]))) {
							if(empty($data['input_wo_labu_darah_jumlah_permintaan'][$i][$jdkey])) {
								$response['msg'] = "Jumlah permintaan komponen darah tidak boleh berisi nol atau kosong.<br>Mohon lengkapi isian jumlah untuk melanjutkan proses simpan.";

								return $response;
							}

							$this->db->set('trans_kunj_pasien_tkpas_id', $data['kunjId']);
							$this->db->set('tlabudrh_noreg', $data['noreg']);
							$this->db->set('tlabudrh_nomr', $data['norm']);
							$this->db->set('mst_unit_instalasi_mins_kode', $data['instalasi']);

							//$this->db->set('trans_ruang_rawat_trrwt_id', ( !empty($data['input_wo_labu_darah_trans_ruang_rawat_id'][$i][0]) ) ? $data['input_wo_labu_darah_trans_ruang_rawat_id'][$i][0] : null );

							$this->db->set('ref_goldar_rgd_kode', ( !empty($data['input_wo_labu_darah_goldar'][$i][0])) ? $data['input_wo_labu_darah_goldar'][$i][0] : null );
							$this->db->set('tlabudrh_rhesus', ( !empty($data['input_wo_labu_darah_rhesus'][$i][0])) ? $data['input_wo_labu_darah_rhesus'][$i][0] : null );
							$this->db->set('ref_goldar_rgd_kode_konf', ( !empty($data['input_wo_labu_darah_goldar_uptd'][$i][0])) ? $data['input_wo_labu_darah_goldar_uptd'][$i][0] : null );
							$this->db->set('tlabudrh_rhesus_konf', ( !empty($data['input_wo_labu_darah_rhesus_uptd'][$i][0])) ? $data['input_wo_labu_darah_rhesus_uptd'][$i][0] : null );

							// is residen?
							if (!empty($data['input_wo_labu_darah_is_residen'][$i][0])) {
								// jika kode pegawai residen ada
								if (!empty($data['input_wo_labu_darah_dokter'][$i][0])) {
									$this->db->set('mst_peg_res_mpres_kode', $data['input_wo_labu_darah_dokter'][$i][0]);
									$this->db->set('tlabudrh_nama_peminta', null);
								} else {
									// jika kode pegawai residen tidak ada, simpan teks input manual dari user
									$this->db->set('mst_peg_res_mpres_kode', null);
									$this->db->set('tlabudrh_nama_peminta', (!empty($data['input_wo_labu_darah_nama_residen_manual'][$i][0]))?$data['input_wo_labu_darah_nama_residen_manual'][$i][0] : null);
								}
								// set MST_PEGAWAI_MPG_KODE -> NULL
								$this->db->set('mst_pegawai_mpg_kode', null);
							} else {
								// bukan dokter residen
								$this->db->set('mst_pegawai_mpg_kode', (!empty($data['input_wo_labu_darah_dokter'][$i][0]))?$data['input_wo_labu_darah_dokter'][$i][0] : null);
								$this->db->set('mst_peg_res_mpres_kode', null);
								$this->db->set('tlabudrh_nama_peminta', null);
							}

							// is cito?
							if (!empty($data['input_wo_labu_darah_is_cito'][$i][0])) {
								$statusCito = $data['input_wo_labu_darah_is_cito'][$i][0];
								$this->db->set('tlabudrh_is_cito', $statusCito);
							} else { // tidak cito
								$this->db->set('tlabudrh_is_cito', null);
							}
							// pemeriksaan
							$this->db->set('tlabudrh_jenis_pemeriksaan_drh', (!empty($data['input_wo_labu_darah_pemeriksaan'][$i][0]))?$data['input_wo_labu_darah_pemeriksaan'][$i][0] : null);

							$this->db->set('ref_jenis_darah_rjdrh_kode', ( !empty($data['input_wo_labu_darah_jenis_darah'][$i][$jdkey])) ? $data['input_wo_labu_darah_jenis_darah'][$i][$jdkey] : null );
							$this->db->set('ref_jns_indik_transf_rjit_kode', ( !empty($data['input_wo_labu_darah_jenis_indikasi_transfusi'][$i][$jdkey])) ? $data['input_wo_labu_darah_jenis_indikasi_transfusi'][$i][$jdkey] : null );

							$isWash = '0';
							// if (!empty($data['input_wo_labu_darah_is_wash'][$i][$jdkey])) {
							// 	$isWash = 1;
							// }
							$this->db->set('tlabudrh_is_wash', $isWash);

							$this->db->set('tlabudrh_jumlah_permintaan', ( !empty($data['input_wo_labu_darah_jumlah_permintaan'][$i][$jdkey]) ) ? $data['input_wo_labu_darah_jumlah_permintaan'][$i][$jdkey] : null);
							$this->db->set('tlabudrh_jns_satuan_kantong', ( !empty($data['input_wo_labu_darah_satuan'][$i][$jdkey]) ) ? $data['input_wo_labu_darah_satuan'][$i][$jdkey] : null);
							$this->db->set('tlabudrh_volume_kantong', ( !empty($data['input_wo_labu_darah_volume'][$i][$jdkey]) ) ? $data['input_wo_labu_darah_volume'][$i][$jdkey] : null);
							$this->db->set('tlabudrh_keterangan', ( !empty($data['input_wo_labu_darah_keterangan_permintaan'][$i][0]) ) ? $data['input_wo_labu_darah_keterangan_permintaan'][$i][0] : null);
							$this->db->set('tlabudrh_keterangan_uptd', ( !empty($data['input_wo_labu_darah_keterangan_uptd'][$i][0]) ) ? $data['input_wo_labu_darah_keterangan_uptd'][$i][0] : null);
							// $this->db->set('tlabudrh_ket_diag', $data['input_wo_labu_darah_keterangan_diagnosa'][$i][0]);
							$isBatal = !empty($data['input_wo_labu_darah_status_batal'][$i][0]) ? $data['input_wo_labu_darah_status_batal'][$i][0] : '0';
							$this->db->set('tlabudrh_isbatal', $isBatal);

							if ($isBatal == '1') {
								$kodeAlasanBatal = $data['input_wo_labu_darah_alasan_batal'][$i][0];
								$keteranganBatal = $data['input_wo_labu_darah_keterangan_batal'][$i][0];
								$batalDate = "NOW()";
								$userBatal = 1;
							} else {
								$kodeAlasanBatal = null;
								$keteranganBatal = null;
								$batalDate = null;
								$userBatal = null;
							}
							$this->db->set('ref_alasan_rals_kode', $kodeAlasanBatal);
							$this->db->set('tlabudrh_ket_batal', $keteranganBatal);
							$this->db->set('tlabudrh_bataldate', $batalDate);
							$this->db->set('tlabudrh_userbatal', $userBatal);

							$this->db->set('tlabudrh_tgl_req', "TO_DATE('" . $data['input_wo_labu_darah_tgl_wo'][$i][0] . " " . $data['input_wo_labu_darah_jam_wo'][$i][0] . "','DD-MM-YYYY HH24:MI')", FALSE);
							
							if (!empty($data['input_wo_labu_darah_tgl_pakai'][$i][$jdkey]) && !empty($data['input_wo_labu_darah_jam_pakai'][$i][$jdkey])) {
								$this->db->set('tlabudrh_tgl_pakai', "TO_DATE('" . $data['input_wo_labu_darah_tgl_pakai'][$i][$jdkey] . " " . $data['input_wo_labu_darah_jam_pakai'][$i][$jdkey] . "','DD-MM-YYYY HH24:MI')", FALSE);
							}

							if ($tmpRow != $i) {
								$tmpRow = $i;
								$groupWoLabu = $data['input_wo_labu_darah_no_wo_labu'][$i][$jdkey];
							}

							// generate TLABUDRH_NO_WO (grouping)
							if (empty($groupWoLabu)) {
								$groupWoLabu = $this->db->query('SELECT f_get_no_wo_labu() AS "noWo"')->row()->noWo;
							}

							// generate TLABUDARAH_NO (No. Permintaan), jika isi(dari uptd), jika kosong(dari irna) diisi sama dengan no wo
							if($data['input_wo_labu_darah_no_permintaan'][$i][0]) {
								$this->db->set('tlabudrh_no', $data['input_wo_labu_darah_no_permintaan'][$i][0]);
							} else {
								$this->db->set('tlabudrh_no', $groupWoLabu);
							}

							$this->db->set('mst_icd10cd_micd10_kd', $data['input_wo_labu_darah_kode_diagnosa'][$i][0]);
							$this->db->set('tlabudrh_ket_diag', $data['input_wo_labu_darah_diagnosa'][$i][0]);
                            
                            $this->db->set("tlabudrh_is_pasien_rs", 1);
							$this->db->set('tlabudrh_lastupdate', 'NOW()', FALSE);
							$this->db->set('tlabudrh_userupdate', 1);

							if (!empty($data['input_wo_labu_darah_id'][$i][$jdkey])) {
								$id[$i] = $data['input_wo_labu_darah_id'][$i][$jdkey];
								$this->db->where('tlabudrh_id', $data['input_wo_labu_darah_id'][$i][$jdkey]);
								$this->db->where('tlabudrh_status_verif', '0');
								$this->db->where("coalesce(tlabudrh_isbatal, '0') = '0'");
								$this->db->update('trans_labu_darah');
							} else {
								$this->db->set('tlabudrh_status_verif', 0);
								$this->db->set('tlabudrh_is_komponen', 1);
								$id[$i] = $this->ora_get_sequence('sc_trans_labu_darah');
                                $id_labu_darah[] = $id[$i];
								$this->db->set('tlabudrh_no_wo', $groupWoLabu);
								$this->db->set('tlabudrh_insertdate', 'NOW()', FALSE);
								$this->db->set('tlabudrh_userinsert', 1);
								$this->db->set('tlabudrh_id', $id[$i]);
								//$this->db->set('trans_emr_rencana_tind_tert_id', $data['idRencana']);
								$this->db->insert('trans_labu_darah');
							}

							// update catatan & catatan UPTD, tanpa cek status verif
							if (!empty($data['input_wo_labu_darah_id'][$i][$jdkey])) {
								$this->db->set('tlabudrh_keterangan', $data['input_wo_labu_darah_keterangan_permintaan'][$i][0]);
								$this->db->set('tlabudrh_keterangan_uptd', $data['input_wo_labu_darah_keterangan_uptd'][$i][0]);
								$id[$i] = $data['input_wo_labu_darah_id'][$i][$jdkey];
								$this->db->where('tlabudrh_id', $data['input_wo_labu_darah_id'][$i][$jdkey]);
								$this->db->update('trans_labu_darah');
							}

							// update mst_pasien, mantis 5642
							if ($data['input_wo_labu_darah_goldar_uptd'][$i][0] AND $data['input_wo_labu_darah_goldar_uptd'][$i][0] != '') {
								$this->db->set('ref_goldar_rgd_kode', $data['input_wo_labu_darah_goldar_uptd'][$i][0]);
								$this->db->set('mpas_rhesus', $data['input_wo_labu_darah_rhesus_uptd'][$i][0]);
								$this->db->where('mpas_norm', $data['norm']);
								$this->db->update('mst_pasien');
							}
						}
					}
				}
			}

			// delete section
			if (!empty($data['delLabuDarahId'])) {
				foreach ($data['delLabuDarahId'] as $val) {
                    if (!empty($val)) {
                        $this->db->set('tlabudrh_isbatal', '1');
                        $this->db->set('tlabudrh_bataldate', 'NOW()', FALSE);
                        $this->db->set('tlabudrh_userbatal', 1);
                        $this->db->where('tlabudrh_id', $val);
                        $this->db->update('trans_labu_darah');
                    }
				}
			}

			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$response['msg'] = "Terjadi kesalahan saat menyimpan data. Data belum disimpan.";

			} else {
				$this->db->trans_commit();
				$response['msg'] = "Data berhasil disimpan.";
				$response['status'] = TRUE;
			}
		}
		$response['id'] = $id;
        $response['id_labu_darah'] = $id_labu_darah;

		return $response;
	}

    public function getIdKunjLabuDarah($idLabuDarah) {
		if ($idLabuDarah) {
			$query = $this->db->query("
				select
					tlabudrh.tlabudrh_id,
					tlabudrh.trans_kunj_pasien_tkpas_id tkpas_id
				from trans_labu_darah tlabudrh
				where tlabudrh.tlabudrh_id = $idLabuDarah
			");
			$result = $query->row_array();
			return $result['tkpas_id'];
		}
	}

    public function saveDataPasien($data){

        $response = array(
            'pasien' => array(
                'status' => false,
                'message' => 'Data pasien gagal diproses',
            ),
            'kunjungan' => array(
                'status' => false,
                'message' => 'Data kunjungan gagal diproses',
            ),
        );

        $required = array('norm', 'id_kunj', 'noreg', 'tgl_jam_reg');
        foreach ($required as $key) {
            if (!isset($data[$key]) || trim($data[$key]) === '') {
                $response['pasien']['message'] = 'Parameter wajib tidak lengkap';
                $response['kunjungan']['message'] = 'Parameter wajib tidak lengkap';
                return $response;
            }
        }

        $norm = trim($data['norm']);
        $idKunj = trim($data['id_kunj']);
        $noReg = trim($data['noreg']);
        $kode_jenis_pelayanan = $data['kode_jenis_pelayanan'] ?? null;

        $this->db->where('tkpas_id', $idKunj);
        $dbKunjungan = $this->db->get("trans_kunj_pasien");

        $this->db->trans_begin();

        $isPasienExists = $this->db
            ->select('1', FALSE)
            ->from('mst_pasien')
            ->where('mpas_norm', $norm)
            ->limit(1)
            ->get()
            ->num_rows() > 0;

        if ($isPasienExists) {
            $response['pasien'] = array(
                'status' => true,
                'message' => 'Data pasien sudah ada',
            );
        } else {
            $this->db->set('mpas_norm', $norm);
            $this->db->set('mpas_nama', isset($data['nama']) ? $data['nama'] : null);
            if (!empty($data['tglLahir'])) {
                $this->db->set('mpas_tgl_lhr', "TO_DATE('" . $data['tglLahir'] . "','DD-MM-YYYY')", FALSE);
            } else {
                $this->db->set('mpas_tgl_lhr', null);
            }
            $this->db->set('mpas_alamat', isset($data['alamat']) ? $data['alamat'] : null);
            $this->db->set('mpas_tgldaftar', 'NOW()', FALSE);
            $this->db->set('mpas_deposit', '0');
            $this->db->set('mpas_status_rm_pasien', '1');
            $this->db->set('mpas_is_meninggal', '0');

            if ($this->db->insert('mst_pasien')) {
                $response['pasien'] = array(
                    'status' => true,
                    'message' => 'Data pasien berhasil disimpan',
                );
            } else {
                $response['pasien'] = array(
                    'status' => false,
                    'message' => 'Data pasien gagal disimpan',
                );
            }
        }
    
        if ($dbKunjungan->num_rows() > 0) {
            $response['kunjungan'] = array(
                'status' => true,
                'message' => 'Data kunjungan sudah ada',
            );
        } else {

            

            $this->db->set('tkpas_id', $idKunj);
            $this->db->set('tkpas_nomr', $norm);
            $this->db->set('tkpas_noreg', $noReg);
            $this->db->set('tkpas_tgl_reg', "TO_DATE('" . $data['tgl_jam_reg'] . "','DD-MM-YYYY HH24:MI')", FALSE);
            $this->db->set('tkpas_isbatal', '0');
            $this->db->set('tkpas_is_sistem', '1');
            $this->db->set('tkpas_is_privasi', '1');
            $this->db->set('tkpas_is_kirim_va', '0');
            $this->db->set('tkpas_status_no_urut_inst', '0');
            $this->db->set('tkpas_is_pro_opname', '0');
            $this->db->set('tkpas_is_diluar_kuota', '0');
            $this->db->set('tkpas_status_general_consent', '0');
            $this->db->set('tkpas_is_fast_track', '0');
            $this->db->set('tkpas_is_anjungan', '0');
            $this->db->set('tkpas_is_prb', '0');
            $this->db->set('tkpas_is_pasien_privileges', '0');
            $this->db->set('tkpas_is_penguncian_pasien', '0');
            $this->db->set('tkpas_is_batal_final_coding', '0');
            $this->db->set('tkpas_is_pasien_paket_tind', '0');
            $this->db->set('ref_jenis_pelayanan_rjply_kode', $kode_jenis_pelayanan);

            if ($this->db->insert('trans_kunj_pasien')) {
                $response['kunjungan'] = array(
                    'status' => true,
                    'message' => 'Data kunjungan berhasil disimpan',
                );
            } else {
                $response['kunjungan'] = array(
                    'status' => false,
                    'message' => 'Data kunjungan gagal disimpan',
                );
            }
        }

        if ($this->db->trans_status() === FALSE || !$response['pasien']['status'] || !$response['kunjungan']['status']) {
            $this->db->trans_rollback();
        } else {
            $this->db->trans_commit();
        }

        return $response;

    }

  

}

/*
 * End of file trans_permintaan_model.php
 * Location: /application/modules/uptd/models/
 */