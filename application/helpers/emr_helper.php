<?php

if (!function_exists('getKodeTindakanPenunjang')) {

	function getKodeTindakanPenunjang($tipe = '') {
		$ci = &get_instance();
		$ci->load->model('emr_model');
		$minsKode = array(
			'patologi_anatomi' => '0404',
			'radiologi' => '0407',
		);
		$result = array();
		if (array_key_exists($tipe, $minsKode)) {
			$data = $ci->emr_model->getKodeTindakanPenunjangByMinsKode($minsKode[$tipe]);
			if ($data) {
				foreach ($data as $row) {
					$result[] = $row->MPRO_KODE;
				}
			}
		}
		return $result;
	}

}

if (!function_exists('dropdownJenisKlaimAlkes')) {

	function dropdownJenisKlaimAlkes() {
		$ci = & get_instance();
		$ci->load->model('emr/input_diagnosa_jmn_model');
		$data_result = $ci->input_diagnosa_jmn_model->loadRefJenisKlaimAlkes($param = array());
		if ($data_result) {
			return $data_result->result_array();
		} else {
			return array();
		}
	}

}

if (!function_exists('getNextJenisDiagnosa')) {

	function getNextJenisDiagnosa($current_jenis = null, $kelompok_diagnosa = '01', $for_dokter = false) {
		$ci = &get_instance();
		$ci->load->model('emr_model');
		$result = null;
		$filter = array(
			'kode_kelompok_diagnosa' => $kelompok_diagnosa,
			'for_dokter' => $for_dokter
		);
		$data = $ci->emr_model->getRefJenisDiagnosa($filter);
		if ($data) {
			if ($current_jenis) {
				$search = true;
				foreach ($data as $row) {
					if (!$search) {
						$result = array(
							'kode_jenis_diagnosa' => $row->RJDIAG_KODE,
							'jenis_diagnosa' => $row->RJDIAG_NAMA,
							'urutan' => $row->SUKDIAG_NO_URUT
						);
						break;
					}
					if ($current_jenis == $row->RJDIAG_KODE) {
						$search = false;
					}
				}
			} else {
				$result = array(
					'kode_jenis_diagnosa' => $data[0]->RJDIAG_KODE,
					'jenis_diagnosa' => $data[0]->RJDIAG_NAMA,
					'urutan' => $data[0]->SUKDIAG_NO_URUT
				);
			}
		}
		return $result;
	}

}

if (!function_exists('getNextJenisTindakan')) {

	function getNextJenisTindakan($current_jenis = null) {
		$ci = &get_instance();
		$ci->load->model('emr_model');
		$result = null;
		$data = $ci->emr_model->getRefJenisTindakan();
		if ($data) {
			if ($current_jenis) {
				$search = true;
				foreach ($data as $row) {
					if (!$search) {
						$result = array(
							'kode_jenis_tindakan' => $row->RJTIND_KODE,
							'jenis_tindakan' => $row->RJTIND_NAMA,
							'urutan' => $row->RJTIND_NO_URUT
						);
						break;
					}
					if ($current_jenis == $row->RJTIND_KODE) {
						$search = false;
					}
				}
			} else {
				$result = array(
					'kode_jenis_tindakan' => $data[0]->RJTIND_KODE,
					'jenis_tindakan' => $data[0]->RJTIND_NAMA,
					'urutan' => $data[0]->RJTIND_NO_URUT
				);
			}
		}
		return $result;
	}

}

if (!function_exists('inArrayMatrik2D')) {

	function inArrayMatrik2D($arrMatrik, $kode) {
		$i = 0;
		$index = NULL;
		$ketemu = FALSE;
		while ($i < count($arrMatrik) && $ketemu == FALSE) {
			if ($arrMatrik[$i]['KODE'] == $kode) {
				$index = $i;
				$ketemu = TRUE;
			}
			$i++;
		}
		return $index;
	}

}

if (!function_exists('validatePasien')) {

	function validatePasien($tipe = '', $no_reg = '', $pasien = '', $tipe_menu = '') {
		$result = array(
			'valid' => 0,
			'msg' => 'Tidak ada masalah validasi.',
			'popup' => ''
		);
		$smf_divisi = $dpjp_lain = $dpjp_lain_smf_kode = array();
		$ci = &get_instance();
		$ci->load->model('emr/emr_model');
		$old_identifier = $ci->emr_model->db->_protect_identifiers;
		$ci->emr_model->db->_protect_identifiers = false;
		if ($no_reg && !$pasien) {
			$dataPasien = $ci->emr_model->getPasien(array('no_reg' => $no_reg, 'output' => 'first_row'));
			if ($dataPasien) {
				$pasien = array(
					'tkpas_id' => $dataPasien->TKPAS_ID,
					'no_rm' => $dataPasien->TKPAS_NOMR,
					'no_reg' => $dataPasien->TKPAS_NOREG,
					'tgl_reg' => $dataPasien->TGL_REG,
					'ymd_reg' => $dataPasien->YMD_REG,
					'dmy_reg' => $dataPasien->DMY_REG,
					'jam_reg' => $dataPasien->JAM_REG,
					'nama_pasien' => $dataPasien->MPAS_NAMA,
					'alamat' => $dataPasien->MPAS_ALAMAT,
					'rcb_kode' => $dataPasien->RCB_KODE,
					'cara_bayar' => $dataPasien->RCB_NAMA,
					'rjp_kode' => $dataPasien->RJPLY_KODE,
					'jenis_pelayanan' => $dataPasien->RJPLY_NAMA,
					'jenis_ply' => $dataPasien->RJPLY_LABEL,
					'mins_kode' => $dataPasien->MINS_KODE,
					'ruang_poli' => $dataPasien->MINS_NAMA,
					'dpjp' => $dataPasien->DPJP,
					'smf_dpjp' => $dataPasien->SMF_DPJP,
					'smf_pasien' => $dataPasien->SMF_PASIEN,
					'mst_smf_msmf_kode_lain' => $dataPasien->MST_SMF_MSMF_KODE_LAIN,
					'tgl_keluar' => $dataPasien->TGL_KELUAR,
				);
			}
		}
		if (!empty($pasien['no_reg'])) {
			$old_identifier = $ci->emr_model->db->_protect_identifiers;
			$ci->emr_model->db->_protect_identifiers = false;
			$dataDivisi = $ci->emr_model->get_by("TRANS_DIVISI_PASIEN TD INNER JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TD.MST_PEGAWAI_MPG_KODE INNER JOIN MST_SMF MS ON MS.MSMF_KODE = MP.MST_SMF_MSMF_KODE", "TD.TDP_NOREG = '".$pasien['no_reg']."'", false);
			if ($dataDivisi) {
				foreach ($dataDivisi as $row) {
					$smf_divisi[] = $row->MST_SMF_MSMF_KODE;
				}
			}
			$dataPJLain = $ci->emr_model->get_by("TRANS_MR_PJ_DOKTER_PLY_LAIN DPJP_LAIN INNER JOIN MST_PEGAWAI MP ON MP.MPG_KODE = DPJP_LAIN.MST_PEG_MPG_KODE LEFT JOIN MST_SMF MS ON MS.MSMF_KODE = MP.MST_SMF_MSMF_KODE", "TMRPJPLYL_NOREG = '".$pasien['no_reg']."' AND TMRPJPLYL_IS_BATAL = '0'", false);
			if ($dataPJLain) {
				foreach ($dataPJLain as $row) {
					$dpjp_lain[] = $row->MST_PEG_MPG_KODE;
					if ($row->MST_SMF_MSMF_KODE) {
						$dpjp_lain_smf_kode[] = $row->MST_SMF_MSMF_KODE;
					}
				}
			}
			$ci->emr_model->db->_protect_identifiers = $old_identifier;
		}
		$is_admin = $ci->session->userdata('isadmin');
		$is_residen = $ci->session->userdata('isresiden');

		$result['params'] = array(
			// 'is_admin' => $is_admin,
			'is_residen' => $is_residen,
			'no_reg' => $pasien['no_reg'],
			'tgl_keluar' => $pasien['tgl_keluar'],
		);

		switch ($tipe) {
			case 'resume_medis':
				$result['params']['dpjp_login'] = $dpjp_mpg_kode;
				$result['params']['dpjp_pasien'] = $pasien['dpjp'];
				$result['params']['smf_login'] = $msmf_kode;
				$result['params']['smf_pasien'] = $pasien['smf_pasien'];
				$result['params']['smf_lain'] = $pasien['mst_smf_msmf_kode_lain'];
				$msmf_kode = $ci->session->userdata('kode_smf');
				$dpjp_mpg_kode = $ci->session->userdata('kode_dokter');
				if ($pasien) {
					$smf_lain = $pasien['mst_smf_msmf_kode_lain'];
					$in_smf_lain = false;
					if ($smf_lain) {
						$split_smf_lain = explode('|', $smf_lain);
						foreach ($split_smf_lain as $key => $value) {
							if ($value == $msmf_kode) {
								$in_smf_lain = true;
								break;
							}
						}
					}
					if (empty($pasien['dpjp'])) {
						$result['msg'] = 'Pasien ini belum memiliki DPJP, silakan isi DPJP pasien terlebih dahulu pada sistem rumah sakit.';
					} else if ($is_admin != 1) {
						if (!$is_residen) {
							if ($pasien['dpjp'] != $dpjp_mpg_kode) {
								$result['msg'] = 'Maaf, Anda tidak berhak melakukan perubahan data untuk pasien ini, karena Anda bukanlah DPJP dari pasien ini.';
								if (!$in_smf_lain) {
									$result['msg'] = 'Maaf, Anda tidak memiliki hak untuk melakukan perubahan data pasien ini.';
								} else {
									$result['msg'] = '';
									$result['valid'] = 1;
								}
							} else {
								$result['valid'] = 1;
							}
						} else if ($pasien['smf_dpjp'] != $msmf_kode && !$in_smf_lain) {
							$result['msg'] = 'Anda tidak berhak melakukan perubahan data pasien ini, karena KSM dari Dokter DPJP pasien ini tidak sesuai dengan KSM Anda.';
						} else {
							// data pasien diperbolehkan diakses
							$result['valid'] = 1;
						}
					} else {
						// is_admin = true
						$result['valid'] = 1;
					}
				} else {
					$result['msg'] = 'Data pasien kurang lengkap!';
				}
				break;

			case 'smf':
				if ($pasien) {
					$result['params']['smf_dpjp'] = $pasien['smf_dpjp'];
					$result['params']['smf_pasien'] = $pasien['smf_pasien'];
					$result['params']['smf_dpjp_lain'] = explode('|', $pasien['mst_smf_msmf_kode_lain']);
					$result['params']['kode_dpjp'] = $pasien['dpjp'];
					if (!empty($pasien['smf_pasien'])) {
						if ($is_admin) { // login admin
							$result['valid'] = 1;
							$result['msg'] = 'Long life all administrator';
						} else
						if ($is_residen) { // login residen
							$kode_residen = $ci->session->userdata('kode_residen');
							if ($kode_residen) {
								$residen = $ci->emr_model->get_by('MST_PEG_RESIDENT', "MPRES_KODE = '$kode_residen'", true);
								if ($residen) {
									if (!empty($residen->MST_SMF_MSMF_KODE)) {
										$result['params']['smf_residen'] = $residen->MST_SMF_MSMF_KODE;
										if ($residen->MST_SMF_MSMF_KODE == $pasien['smf_dpjp'] || in_array($residen->MST_SMF_MSMF_KODE, $result['params']['smf_dpjp_lain'])
										) {
											$result['valid'] = 1;
										} else {
											$result['msg'] = 'Anda tidak diperbolehkan mengubah data pasien ini, karena KSM pasien tidak sesuai dengan KSM anda';
										}
									} else {
										$result['msg'] = 'Dokter ini belum memiliki setting KSM';
									}
								} else {
									$result['msg'] = 'Kode dokter residen anda tidak ditemukan dalam sistem. Silahkan hubungi administrator dengan mencatat kode (' . $kode_residen . ')';
								}
							} else {
								$result['msg'] = 'Anda tidak login sebagai dokter. Silahkan login ulang menggunakan login dokter anda.';
							}
						} else { // login dokter
							$result['params']['dpjp_pasien'] = $pasien['dpjp'];
							$kode_dokter = $ci->session->userdata('kode_dokter');
							if ($kode_dokter) {
								$dokter = $ci->emr_model->get_by('MST_PEGAWAI', "MPG_KODE = '$kode_dokter'", true);
								if ($dokter) {
									if (!empty($dokter->MST_SMF_MSMF_KODE)) {
										$result['params']['smf_dokter'] = $dokter->MST_SMF_MSMF_KODE;
										if ($dokter->MST_SMF_MSMF_KODE == $pasien['smf_pasien']) {
											$result['valid'] = 1;
										} else {
											$result['msg'] = 'Anda tidak diperbolehkan mengubah data pasien ini, karena KSM pasien tidak sesuai dengan KSM anda';
										}
									} else {
										$result['msg'] = 'Dokter ini belum memiliki setting KSM';
									}
								} else {
									$result['msg'] = 'Kode dokter anda tidak ditemukan dalam sistem. Silahkan hubungi administrator dengan mencatat kode (' . $kode_dokter . ')';
								}
							} else {
								$result['msg'] = 'Anda tidak login sebagai dokter. Silahkan login ulang menggunakan login dokter anda.';
							}
						}
					} else {
						$result['msg'] = 'Registrasi pasien belum diisi KSM.';
					}
				} else {
					$result['msg'] = 'Data pasien kurang lengkap!';
				}
				break;


			case 'dpjp':
				// $result['valid'] = 1;
				// $result['msg'] = 'Bypass all validation. Demo mode ON';
				// return $result;
				if ($is_admin) { // login admin
					$result['valid'] = 1;
					$result['msg'] = 'Long life all administrator';
				} else 
				if ($pasien) {
					$result['params']['smf_dpjp'] = $pasien['smf_dpjp'];
					$result['params']['smf_pasien'] = $pasien['smf_pasien'];
					$result['params']['smf_dpjp_lain'] = explode('|', $pasien['mst_smf_msmf_kode_lain']);
					$result['params']['kode_dpjp'] = $pasien['dpjp'];
					$result['params']['smf_divisi'] = $smf_divisi;
					$result['params']['dpjp_lain'] = array_unique($dpjp_lain);
					$result['params']['dpjp_lain_smf_kode'] = array_unique($dpjp_lain_smf_kode);

					// Bypass jika pasien IGD http://mantis.simetris.net/bt/view.php?id=3056
					// direvisi dengan http://mantis.simetris.net/bt/view.php?id=3969
					// revisi tambahan http://mantis.simetris.net/bt/view.php?id=6873
					if (in_array($pasien['rjp_kode'], array(JNS_PLY_DARURAT,JNS_PLY_PENUNJANG,JNS_PLY_HOMECARE))) {
						$result['valid'] = 1;
						$result['notes'] = 'Skip validasi DPJP untuk pasien Rawat Darurat dan Penunjang';
					} else if (!empty($pasien['dpjp']) || $smf_divisi) {
						if ($is_residen) { // login residen
							$kode_residen = $ci->session->userdata('kode_residen');
							if ($kode_residen) {
								$residen = $ci->emr_model->get_by("MST_PEG_RESIDENT INNER JOIN MST_SMF ON MST_SMF.MSMF_KODE = MST_PEG_RESIDENT.MST_SMF_MSMF_KODE AND MSMF_ISAKTIF = '1'", "MPRES_KODE = '$kode_residen'", true);
								if ($residen) {
									$smf_mins = $ci->emr_model->get_by('MST_UNIT_INSTALASI', "MINS_KODE = '$pasien[mins_kode]' AND MINS_MSMF_KODE IS NULL", true);
									if (!empty($smf_mins)) {
										$result['valid'] = 1;
										$result['msg'] = 'Kode SMF di Unit Instalasi kosong, residen diperbolehkan mengubah data.';
									} else if (!empty($residen->MST_SMF_MSMF_KODE)) {
										$result['params']['smf_residen'] = $residen->MST_SMF_MSMF_KODE;
										if (
											$residen->MST_SMF_MSMF_KODE == $pasien['smf_dpjp'] || 
											in_array($residen->MST_SMF_MSMF_KODE, $result['params']['smf_dpjp_lain']) || 
											in_array($residen->MST_SMF_MSMF_KODE, $result['params']['dpjp_lain_smf_kode']) || 
											in_array($residen->MST_SMF_MSMF_KODE, $result['params']['smf_divisi'])
										) {
											$result['valid'] = 1;
										} else {
											$result['msg'] = 'Anda tidak diperbolehkan mengubah data pasien ini, karena KSM pasien tidak sesuai dengan KSM anda';
										}
									} else {
										$result['msg'] = 'Dokter ini belum memiliki setting KSM';
									}
								} else {
									$result['msg'] = 'Kode dokter residen anda tidak ditemukan dalam sistem atau SMF anda sudah tidak aktif. Silahkan hubungi administrator dengan mencatat kode (' . $kode_residen . ')';
								}
							} else {
								$result['msg'] = 'Anda tidak login sebagai dokter. Silahkan login ulang menggunakan login dokter anda.';
							}
						} else { // login dokter
							$kode_dokter = $ci->session->userdata('kode_dokter');
							if ($kode_dokter) {
								$dokter = $ci->emr_model->get_by('MST_PEGAWAI', "MPG_KODE = '$kode_dokter'", true);
								if ($dokter) {
									$result['params']['kode_dokter'] = $dokter->MPG_KODE;
									$result['params']['smf_dokter'] = $dokter->MST_SMF_MSMF_KODE;
									if ($result['params']['kode_dokter'] == $result['params']['kode_dpjp'] || 
										$result['params']['smf_dokter'] == $result['params']['smf_dpjp'] || 
										in_array($result['params']['smf_dokter'], $result['params']['smf_dpjp_lain']) ||
										in_array($result['params']['smf_dokter'], $result['params']['smf_divisi']) ||
										in_array($result['params']['kode_dokter'], $result['params']['dpjp_lain']) ||
										// revise by ratidian to exclude save konsul divisi from validation
										$tipe_menu == 'save_konsul_antar_divisi'
									) {
										$result['valid'] = 1;
									} else {
										$result['msg'] = 'Anda tidak diperbolehkan mengubah data pasien ini, karena anda bukan DPJP/berada pada lingkup KSM pasien ini.';
									}
								} else {
									$result['msg'] = 'Kode dokter anda tidak ditemukan dalam sistem. Silahkan hubungi administrator dengan mencatat kode (' . $kode_dokter . ')';
								}
							} else {
								$result['msg'] = 'Anda tidak login sebagai dokter. Silahkan login ulang menggunakan login dokter anda.';
							}
						}
					} else {
						$result['msg'] = 'Registrasi pasien belum diisi DPJPnya.';
					}
				} else {
					$result['msg'] = 'Data pasien kurang lengkap!';
				}
				break;

			case 'demo':
				$result = array(
					'valid' => 1,
					'msg' => 'All pass'
				);
				break;

			default:
				$result['msg'] = 'Tipe validasi tidak terdefinisi. Silahkan kontak developer!';
				break;
		}

		$ci->emr_model->db->_protect_identifiers = $old_identifier;
		return $result;
	}

}

if (!function_exists('signatureSisruteResumeMedis')) {

	function signatureSisruteResumeMedis($content_type = 'application/json', $method = '') {

		$time = time();
		$data = SISRUTE_USER . '&' . $time;
		$signature = hash_hmac('sha256', $data, md5(SISRUTE_PASS), true);
		$encoded_signature = base64_encode($signature);
		$header = '';

		if (!empty($signature)) {
			$header = array(
				'Accept' => 'application/json',
				'X-cons-id' => SISRUTE_USER,
				'X-Timestamp' => $time,
				'X-Signature' => $encoded_signature,
			);
		}

		return $header;
	}

}

if (!function_exists('signatureSisruteResumeMedisByAplikasi')) {

	function signatureSisruteResumeMedisByAplikasi($content_type = 'application/json', $method = '') {

		$time = time();
		$data = SISRUTE_USER_APP . '&' . $time;
		$signature = hash_hmac('sha256', $data, SISRUTE_PASS_APP, true);
		$encoded_signature = base64_encode($signature);
		$header = '';

		if (!empty($signature)) {
			$header = array(
				'Accept' => 'application/json',
				'X-cons-id' => SISRUTE_USER_APP,
				'X-Timestamp' => $time,
				'X-Signature' => $encoded_signature,
			);
		}

		return $header;
	}

}

if (!function_exists('signatureSirs')) {

	function signatureSirs($content_type = 'application/json', $method = '') {

		$time = time();
		$data = SIRS_USER . '&' . $time;
		$signature = hash_hmac('sha256', $data, md5(SIRS_PASS), true);
		$encoded_signature = base64_encode($signature);
		$header = '';

		if (!empty($signature)) {
			$header = array(
				'Accept' => 'application/json',
				'X-cons-id' => SIRS_USER,
				'X-Timestamp' => $time,
				'X-Signature' => $encoded_signature,
			);
		}

		return $header;
	}

}

if (!function_exists('signatureWs')) {

	function signatureWs() {
		return array(
			'Accept' => 'application/json',
			'http_user' => WS_USER,
			'http_pass' => WS_PASSWORD
		);
	}

}

if (!function_exists('signatureWsCreateFile')) {

	function signatureWsCreateFile() {
		return array(
			'Accept' => 'application/json',
			'Content-Type' => 'application/json',
			'http_user' => WS_USER,
			'http_pass' => WS_PASSWORD
		);
	}

}

if (!function_exists('refPrognosis')) {

	function refPrognosis() {
		$ci = & get_instance();
		$ci->load->model('emr/emr_model');
		$data_result = $ci->emr_model->loadRefPrognosis($param = array());
		if ($data_result) {
			return $data_result->result_array();
		} else {
			return array();
		}
	}

}

if (!function_exists('refPertimbanganRanap')) {

	function refPertimbanganRanap() {
		$ci = & get_instance();
		$ci->load->model('emr/emr_model');
		$data_result = $ci->emr_model->loadRefPertimbanganRanap($param = array());
		if ($data_result) {
			return $data_result->result_array();
		} else {
			return array();
		}
	}

}

if (!function_exists('refStatusCovid')) {

	function refStatusCovid() {
		$ci = & get_instance();
		$ci->load->model('emr/emr_model');
		$data_result = $ci->emr_model->getRefStatusCovid($param = array());
		if ($data_result) {
			return $data_result->result_array();
		} else {
			return array();
		}
	}

}

if (!function_exists('refCoinsidenCovid')) {

	function refCoinsidenCovid() {
		$ci = & get_instance();
		$ci->load->model('emr/emr_model');
		return $ci->emr_model->getRefKomorbidCoinsiden();
	}
}

if (!function_exists('getSelfAssesmentCovid')) {

	function getSelfAssesmentCovid($param) {
		$response = array(
			'data' => array(),
			'msg' => ''
		);
		$ci = & get_instance();
		$ci->load->library('Rest');
		Requests::register_autoloader();
		$url = WS_DOMAIN . 'services/self_assesment_services/get_data';
		$headers = array(
			'Accept' => 'application/json',
			'http_user' => WS_USER,
			'http_pass' => WS_PASSWORD
		);
		$request = Requests::post($url, $headers, $param);
		$result = json_decode($request->body, 1);
		$response['data'] = $result['data'];
		$response['msg'] = $result['msg'];
		return $response;
	}

}

if (!function_exists('serializeToArray')) {

	function serializeToArray($data) {
		foreach ($data as $d) {
            if( substr($d["name"], -1) == "]" ){
                $d["name"] = explode("[", str_replace("]", "", $d["name"]));
                switch (sizeof($d["name"])) {
                    case 2:
                        $a[$d["name"][0]][$d["name"][1]] = $d["value"];
                    break;
                    case 3:
                        $a[$d["name"][0]][$d["name"][1]][$d["name"][2]] = $d["value"];
                    break;
                    case 4:
                        $a[$d["name"][0]][$d["name"][1]][$d["name"][2]][$d["name"][3]] = $d["value"];
                    break;
                }
            }else{
                $a[$d["name"]] = $d["value"];
            } // if
        } // foreach
        return $a;
	}

}

if (!function_exists('getRefHubKeluarga')) {

	function getRefHubKeluarga($param = array()) {
		$ci = & get_instance();
		$ci->load->model('pelayanan/global_pelayanan_model');
		$db = $ci->global_pelayanan_model->getRefHubKeluarga($param);
		if ($db) {
			return $db->result_array();
		} else {
			return array();
		}
	}

}

if (!function_exists('getRefMetodeNyeri')) {

	function getRefMetodeNyeri($param = array()) {
		$ci = & get_instance();
		$ci->load->model('askep/askep_rawat_jalan_model');
		$db = $ci->askep_rawat_jalan_model->getRefMetodeNyeri($param);
		if ($db) {
			return $db->result_array();
		} else {
			return array();
		}
	}

}

if (!function_exists('getStatusMasalahCppt')) {
	function getStatusMasalahCppt($param = array()) {
		return array(
			array('kode' => '0', 'nama' => '...'),
			array('kode' => '1', 'nama' => 'Memburuk'),
			array('kode' => '2', 'nama' => 'Menetap'),
			array('kode' => '3', 'nama' => 'Membaik'),
			array('kode' => '4', 'nama' => 'Teratasi/tegak')
		);
	}
}

if (!function_exists('getStatusDiagnosa')) {
	function getStatusDiagnosa($param = '') {
		$statusDiagnosa = array(
			0 => '',
			1 => 'Memburuk',
			2 => 'Menetap',
			3 => 'Membaik',
			4 => 'Teratasi/Tegak',
			5 => 'Klinis Stabil',
		);
		$ret = null;
		if ($param != '') {
			if (strlen($param) > 1) { // string
				$statusDiagnosa = array_flip($statusDiagnosa);
			}
			if (!empty($statusDiagnosa[$param])) {
				$ret = $statusDiagnosa[$param];
			}
		} else {
			$ret = $statusDiagnosa;
		}
		return $ret;
	}
}

if (!function_exists('getJenisRujukBalikRs')) {
	function getJenisRujukBalikRs($param = array()) {
		return array(
			array('KODE' => '1', 'NAMA' => 'Jawaban Rujukan', 'checked' => 'checked'),
			array('KODE' => '2', 'NAMA' => 'Rujuk Balik', 'checked' => ''),
			array('KODE' => '3', 'NAMA' => 'Rujuk Ke Faskes Lain', 'checked' => ''),
			array('KODE' => '4', 'NAMA' => 'Rujuk Balik Ke PPK I', 'checked' => '')
		);
	}
}