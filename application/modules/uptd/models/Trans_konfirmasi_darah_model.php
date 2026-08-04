<?php

/**
 * @author Mochamad Umar Al Hafidz
 * @since 05/04/2021
 */
class Trans_konfirmasi_darah_model extends MY_Model {

	public function __construct() {
		parent::__construct();
		$this->db = $this->load->database('postgre', true);
	}
	function dateReverse($date, $separator = '-') {
        // Convert DD-MM-YYYY to YYYY-MM-DD
        if (empty($date)) {
            return null;
        }
        
        $parts = explode($separator, $date);
        if (count($parts) == 3) {
            return $parts[2] . '-' . $parts[1] . '-' . $parts[0];
        }
        
        return $date;
    }
	//SAVE DATA (Insert and Update)
	public function saveData($data = array()) {
		$response = array(
			'sukses' => TRUE,
			'msg' => '',
			'id' => ''
		);
		$this->db->trans_begin();
			$noreagen = !empty($data['inputNoLot']) ? $data['inputNoLot'] : '';
			$expdatereagen = !empty($data['inputExpReagensia']) ? $data['inputExpReagensia'] : '';
			$noRegisterPemeriksaan = !empty($data['inputNoRegister']) ? $data['inputNoRegister'] : '';
			$alat =  !empty($data['inputAlat']) ? $data['inputAlat'] : '';
			$diPeriksaOleh =  !empty($data['diperiksaOlehPtgs']) ? $data['diperiksaOlehPtgs'] : '';
			$diCekOleh =  !empty($data['diCekOlehPtgs']) ? $data['diCekOlehPtgs'] : '';
			$dateTimePemeriksaan = !empty($data['inputDatetimePeriksa']) ? $data['inputDatetimePeriksa'] : '';
			$isFinal = !empty($data['cbxDataFinal']) ? $data['cbxDataFinal'] : '';
			if ($isFinal === '1'){
				$this->db->set('tkda_final',1);
			}else{
				$this->db->set('tkda_final',0);
			}
			$this->db->trans_begin();

			// Common fields
			$this->db->set('tkda_no_pemeriksaan', $noRegisterPemeriksaan);
			$this->db->set('tkda_tgl_pemeriksaan', "TO_TIMESTAMP('{$dateTimePemeriksaan}', 'DD-MM-YYYY HH24:MI:SS')", false);
			$this->db->set('tkda_no_lot_reagent', $noreagen);
			$this->db->set('tkda_tgl_exp_reagent', "TO_TIMESTAMP('{$expdatereagen}', 'DD-MM-YYYY HH24:MI:SS')", false);
			$this->db->set('ref_alat_uptd_rau_kode', $alat);
			$this->db->set('tkda_pegawai_periksa', $diPeriksaOleh);
			$this->db->set('tkda_pegawai_cek', $diCekOleh);
			$this->db->set('tkda_is_batal', 0);

			$id = 0;

			if (!empty($data['kodeTransKonfirmDarah'])) { 
			    $this->db->set('tkda_lastupdate', 'CURRENT_TIMESTAMP', false);
			    $this->db->set('tkda_userupdate', $this->session->userdata('userid'));

			    $id = (int) $data['kodeTransKonfirmDarah'];
			    $this->db->where('tkda_id', $id);
			    $this->db->update('trans_konfirm_darah_antibodi');
			    $response['id'] = $id;

			} else { 
			    $this->db->set('tkda_insertdate', 'CURRENT_TIMESTAMP', false);
			    $this->db->set('tkda_userinsert', $this->session->userdata('userid'));
			    $this->db->set('tkda_lastupdate', 'CURRENT_TIMESTAMP', false);
			    $this->db->set('tkda_userupdate', $this->session->userdata('userid'));
			    $id = $this->db->query("SELECT nextval('sc_trans_konf_darah_antibodi') AS id")->row()->id;

			    $this->db->set('tkda_id', $id);
			    $this->db->insert('trans_konfirm_darah_antibodi');
			    $response['id'] = $id;
			}
			if ($id > 0) {
			    foreach ($data['indexItem'] as $value) {
			        $noBarcode = $data['noBarcode'][$value] ?? '';
			        $antia     = $data['antia'][$value] ?? '';
			        $antib     = $data['antib'][$value] ?? '';
			        $antid     = $data['antid'][$value] ?? '';
			        $rhctrl    = $data['rhctrl'][$value] ?? '';
			        $cella1    = $data['cella1'][$value] ?? '';
			        $cellb     = $data['cellb'][$value] ?? '';
			        $s1        = $data['s1'][$value] ?? '';
			        $s2        = $data['s2'][$value] ?? '';
			        $s3        = $data['s3'][$value] ?? '';
			        $antic     = $data['antic'][$value] ?? '';
			        $anti_c    = $data['anti-c'][$value] ?? '';
			        $antie     = $data['antie'][$value] ?? '';
			        $anti_e    = $data['anti-e'][$value] ?? '';
			        $antik     = $data['antik'][$value] ?? '';
			        $goldar    = $data['goldar'][$value];
			        $rhesus    = $data['rhesus'][$value];
			        $antibodi  = $data['antibodi'][$value];
			        $isBatal   = $data['isBatal'][$value];

			        $this->db->set('dtkd_kode_labu', $noBarcode);
			        $this->db->set('dtkd_antia', $antia);
			        $this->db->set('dtkd_antib', $antib);
			        $this->db->set('dtkd_antid', $antid);
			        $this->db->set('dtkd_rhctrl', $rhctrl);
			        $this->db->set('dtkd_cella1', $cella1);
			        $this->db->set('dtkd_cellb', $cellb);
			        $this->db->set('dtkd_s1', $s1);
			        $this->db->set('dtkd_s2', $s2);
			        $this->db->set('dtkd_s3', $s3);
			        $this->db->set('dtkd_anti_c_besar', $antic);
			        $this->db->set('dtkd_anti_c_kecil', $anti_c);
			        $this->db->set('dtkd_anti_e_besar', $antie);
			        $this->db->set('dtkd_anti_e_kecil', $anti_e);
			        $this->db->set('dtkd_anti_k', $antik);
			        $this->db->set('dtkd_kesimpulan_ref_goldar', $goldar);
			        $this->db->set('dtkd_kesimpulan_rhesus', $rhesus);
			        $this->db->set('dtkd_kesimpulan_antibodi', $antibodi);
			        $this->db->set('tr_konfirm_darah_tkda_id', $id);

			        if (!empty($data['noKodeTransaksi'][$value])) {
			            $this->db->set('dtkd_lastupdate', 'CURRENT_TIMESTAMP', false);
			            $this->db->set('dtkd_userupdate', $this->session->userdata('userid'));

			            $dtkdId = $data['noKodeTransaksi'][$value];

			            if ($isBatal === '1') {
			                $this->db->set('dtkd_is_batal', 1);
			                $this->db->set('dtkd_bataldate', 'CURRENT_TIMESTAMP', false);
			                $this->db->set('dtkd_userbatal', $this->session->userdata('userid'));
			            } else {
			                $this->db->set('dtkd_is_batal', 0);
			                $this->db->set('dtkd_bataldate', null);
			                $this->db->set('dtkd_userbatal', null);
			            }

			            $this->db->where('dtkd_id', $dtkdId);
			            $this->db->update('det_trans_konfirm_darah');

			        } else {
			            if ($isBatal === '0') {
			                $dtkdId = $this->db->query("SELECT nextval('sc_det_trans_konfirm_darah') AS id")->row()->id;

			                $this->db->set('dtkd_insertdate', 'CURRENT_TIMESTAMP', false);
			                $this->db->set('dtkd_userinsert', $this->session->userdata('userid'));
			                $this->db->set('dtkd_lastupdate', 'CURRENT_TIMESTAMP', false);
			                $this->db->set('dtkd_userupdate', $this->session->userdata('userid'));
			                $this->db->set('dtkd_id', $dtkdId);
			                $this->db->insert('det_trans_konfirm_darah');
			            }
			        }
			    }
			}

			$this->db->trans_complete();

			if ($this->db->trans_status() === true) {
			    $this->db->trans_commit();
			    $response['msg'] = 'Data berhasil disimpan.';
			} else {
			    $this->db->trans_rollback();
			    $response['msg'] = 'Gagal menyimpan data. Silakan ulangi kembali.';
			}

		$this->db->trans_complete();
		if ($this->db->trans_status() === TRUE) {
			$this->db->trans_commit();
			$response['msg'] = 'Data berhasil disimpan/diubah';
		} else {
			$this->db->trans_rollback();
			$response['msg'] = 'Data gagal disimpan/diubah';
		}
		return $response;
	}
	public function saveBatalTransaksi($data = array())
	{
		$response = array(
			'sukses' => TRUE,
			'msg' => '',
			'id' => ''
		);
		$this->db->trans_begin();
			$idTransaksi = !empty($data['inputHiddenIdTransaksi']) ? $data['inputHiddenIdTransaksi'] : '';
			$refAlasanBatal = !empty($data['refBatalTransaksi']) ? $data['refBatalTransaksi'] : '';
			$ketBatal = !empty($data['inputAlasanBatalTransaksi']) ? $data['inputAlasanBatalTransaksi'] : '';
		$this->db->trans_begin();

		$this->db->set('tkda_is_batal', 1); 
		$this->db->set('tkda_ket_batal', $ketBatal); 
		$this->db->set('ref_alasan_rals_kode', $refAlasanBatal); 
		$this->db->set('tkda_bataldate', 'CURRENT_TIMESTAMP', false);
		$this->db->set('tkda_userbatal', $this->session->userdata('userid'));

		$this->db->where('tkda_no_pemeriksaan', $idTransaksi);
		$this->db->update('trans_konfirm_darah_antibodi');

		$this->db->trans_complete();

		if ($this->db->trans_status() === true) {
		    $this->db->trans_commit();
		    $response['msg'] = 'Transaksi berhasil dibatalkan';
		} else {
		    $this->db->trans_rollback();
		    $response['msg'] = 'Gagal membatalkan transaksi. Silahkan ulangi kembali.';
		}

		return $response;
	}
	//GENERATE
	public function generateKodeRegistrasiKonfirmasi()
	{
		//12 from id REF_LOKASI_PROSES_UPTD 
		$query = $this->db->query("SELECT 
			    '12' || TO_CHAR(CURRENT_DATE, 'YYYYMMDD') || LPAD((COUNT(*) + 1)::text, 4, '0') AS kode_reg_pengiriman
			FROM trans_konfirm_darah_antibodi
			WHERE tkda_tgl_pemeriksaan::date = CURRENT_DATE");
		$row = $query->row();
		return $row->kode_reg_pengiriman;
	}

	//GET DATA
	public function getRiwayatSkriningDarah($param = array()) {
	    $where = '';

	    if (!empty($param['noBarcode'])) {
	        $where .= " AND t.tpld_kode_labu IN ('" . $param['noBarcode'] . "') ";
	    }

	    if (!empty($param['kumpulanBarcode'])) {
	        $where .= " AND t.tpld_kode_labu IN (" . $param['kumpulanBarcode'] . ") ";
	    }

	    if (!empty($param['KODE_FISIK'])) {
	        $where .= " AND t.tpld_kode_fisik IN ('" . $param['KODE_FISIK'] . "') ";
	    }

	    if ($where === "") {
	        return FALSE;
	    }

	    $query = $this->db->query("
	        SELECT
	            m.mpd_no_kartu AS no_kartu_donor,
	            CASE 
	                WHEN STRING_AGG(d.dtkd_kesimpulan_antibodi::text, ',' ORDER BY d.dtkd_kode_labu) LIKE '%1%' THEN 'POSITIF'
	                WHEN LENGTH(STRING_AGG(d.dtkd_kesimpulan_antibodi::text, ',' ORDER BY d.dtkd_kode_labu)) > 0 THEN 'NEGATIF'
	                ELSE 'BELUM ADA'
	            END AS riwayat_skrining
	        FROM trans_penerimaan_labu_darah t
	        LEFT JOIN trans_med_check_pendonor tm ON tm.tmcp_id = t.trans_med_checkup_tmcp_id 
	            AND COALESCE(tm.tmcp_isbatal, '0') = '0'
	            AND COALESCE(tm.tmcp_status_diterima_labu, '0') = '1'
	        LEFT JOIN mst_pendonor_darah m ON m.mpd_no_kartu = tm.mst_pend_drh_mpd_no_kartu
	        LEFT JOIN det_trans_konfirm_darah d ON t.tpld_kode_labu = d.dtkd_kode_labu 
	            AND d.dtkd_is_batal = '0'
	        WHERE m.mpd_no_kartu IN (
	            SELECT m2.mpd_no_kartu
	            FROM trans_penerimaan_labu_darah t2
	            LEFT JOIN trans_med_check_pendonor tm2 ON tm2.tmcp_id = t2.trans_med_checkup_tmcp_id
	            LEFT JOIN mst_pendonor_darah m2 ON m2.mpd_no_kartu = tm2.mst_pend_drh_mpd_no_kartu
	            WHERE 1=1 $where
	        )
	        GROUP BY m.mpd_no_kartu
	    ");

	    if ($query->num_rows() > 0) {
	        return $query->result();
	    } else {
	        return FALSE;
	    }
	}

	public function getPartialDataDonor($param = array()) {
	    $where = '';

	    if (!empty($param['noBarcode'])) {
	        $where .= " AND t.tpld_kode_labu IN ('" . $param['noBarcode'] . "') ";
	    }

	    if (!empty($param['kumpulanBarcode'])) {
	        $where .= " AND t.tpld_kode_labu IN (" . $param['kumpulanBarcode'] . ") ";
	    }

	    if ($where === "") {
	        return FALSE;
	    }

	    $query = $this->db->query("
	        SELECT 
	            t.tpld_kode_fisik AS kode_fisik,
	            t.tpld_kode_labu AS kode_labu,
	            m.mpd_no_kartu AS no_kartu_donor
	        FROM trans_penerimaan_labu_darah t
	        LEFT JOIN trans_med_check_pendonor tm 
	            ON tm.tmcp_id = t.trans_med_checkup_tmcp_id
	            AND COALESCE(tm.tmcp_isbatal, '0') = '0'
	            AND COALESCE(tm.tmcp_status_diterima_labu, '0') = '1'
	        LEFT JOIN mst_pendonor_darah m 
	            ON m.mpd_no_kartu = tm.mst_pend_drh_mpd_no_kartu
	        WHERE 1=1 $where
	    ");

	    if ($query->num_rows() > 0) {
	        return $query->result();
	    } else {
	        return FALSE;
	    }
	}

	public function getDetTransKonfirmDarahForProductRelease($param = array()) {
	    $where = '';

	    if (!empty($param['inputNoRegister'])) {
	        $where .= " AND tkda.tkda_no_pemeriksaan = '" . $param['inputNoRegister'] . "' ";
	    }

	    if (!empty($param['KODE_LABU'])) {
	        $where .= " AND dtkd.dtkd_kode_labu = '" . $param['KODE_LABU'] . "' ";
	    }

	    if (!empty($param['KODE_FISIK'])) {
	        $where .= " AND tpld.tpld_kode_fisik = '" . $param['KODE_FISIK'] . "' ";
	    }

	    if ($where === "") {
	        return FALSE;
	    }

	    $query = $this->db->query("select distinct
					dtkd.dtkd_id as id
					,dtkd.dtkd_kode_labu as kode_labu
					,tpld.tpld_kode_fisik as kode_fisik
					, mpd.mpd_no_kartu as no_kartu_donor
					, null as riwayat_skrining
					,dtkd.dtkd_antia as antia
					,dtkd.dtkd_antib as antib
					,dtkd.dtkd_antid as antid
					,dtkd.dtkd_anti_c_kecil as anti_c_kecil
					,dtkd.dtkd_anti_c_besar as anti_c_besar
					,dtkd.dtkd_anti_e_kecil as anti_e_kecil
					,dtkd.dtkd_anti_e_besar as anti_e_besar
					,dtkd.dtkd_anti_k as anti_k 
					,dtkd.dtkd_s3 as s3
					,dtkd.dtkd_cella1 as cella1
					,dtkd.dtkd_cellb as cellb
					,dtkd.dtkd_s1 as s1
					,dtkd.dtkd_s2 as s2
					,dtkd.dtkd_rhctrl as rhctrl
					,dtkd.dtkd_is_batal as is_batal
					, case when dtkd.dtkd_kesimpulan_antibodi  = '1' then 'positif'
						when   dtkd.dtkd_kesimpulan_antibodi  = '0' then 'negatif'
						else 'belum ada'
					  end kes_antibodi
					,dtkd.dtkd_kesimpulan_antibodi as kesimpulan_antibodi
					,dtkd.dtkd_kesimpulan_ref_goldar as kesimpulan_ref_goldar
					,rg.rgd_nama as kes_goldar
					, case when dtkd.dtkd_kesimpulan_rhesus  = '1' then 'positif'
						when   dtkd.dtkd_kesimpulan_rhesus  = '0' then 'negatif'
						else 'belum ada'
					  end kes_rhesus
					,dtkd.dtkd_kesimpulan_rhesus as kesimpulan_rhesus
					
				from det_trans_konfirm_darah dtkd
				left join trans_konfirm_darah_antibodi tkda on tkda.tkda_id = dtkd.tr_konfirm_darah_tkda_id
				left join trans_penerimaan_labu_darah tpld on tpld.tpld_kode_labu = dtkd.dtkd_kode_labu
				left join trans_med_check_pendonor tmcp on tmcp.tmcp_id = tpld.trans_med_checkup_tmcp_id 
					and coalesce(tmcp.tmcp_isbatal, '0') = '0' 	and coalesce(tmcp.tmcp_status_diterima_labu, '0') = '1'
				left join mst_pendonor_darah mpd on mpd.mpd_no_kartu = tmcp.mst_pend_drh_mpd_no_kartu

				left join ref_goldar rg on rg.rgd_kode = dtkd.dtkd_kesimpulan_ref_goldar
				where  coalesce(dtkd.dtkd_is_batal,'0') = '0'  
				{$where}
				group by dtkd.dtkd_id
					,dtkd.dtkd_kode_labu
					,dtkd.dtkd_antia 
					,dtkd.dtkd_antib 
					,dtkd.dtkd_antid 
					,dtkd.dtkd_anti_c_kecil
					,dtkd.dtkd_anti_c_besar
					,dtkd.dtkd_anti_e_kecil
					,dtkd.dtkd_anti_e_besar
					,dtkd.dtkd_anti_k
					,dtkd.dtkd_s3
					,dtkd.dtkd_cella1 
					,dtkd.dtkd_cellb 
					,dtkd.dtkd_s1
					,dtkd.dtkd_s2 
					,dtkd.dtkd_rhctrl 
					,dtkd.dtkd_is_batal
					,rg.rgd_nama 
					,dtkd.dtkd_kesimpulan_antibodi 
					,dtkd.dtkd_kesimpulan_ref_goldar 
					,dtkd.dtkd_kesimpulan_rhesus 
					,tpld.tpld_kode_fisik
					,mpd.mpd_no_kartu
				order by dtkd.dtkd_id");

		if ($query->num_rows() > 0) {
			return $query->result_array();
		} else {
			return FALSE;
		}

	}

	public function getDetTransKonfirmDarah($param = array()) {

		$where ='';
		if (!empty($param['inputNoRegister'])){
			$where .=" and tkda.tkda_no_pemeriksaan  = '" . $param['inputNoRegister'] . "' ";
		}
		if (!empty($param['KODE_LABU'])){
			$where .=" and dtkd.dtkd_kode_labu  = '" . $param['KODE_LABU'] . "' ";
		}
		if (!empty($param['KODE_FISIK'])){
			$where .=" and tpld.tpld_kode_fisik ='" . $param['KODE_FISIK'] . "' ";
		}
		if ($where === ""){return FALSE;}
		$query = $this->db->query("

				select 
					dtkd.dtkd_id as id
					,dtkd.dtkd_kode_labu as kode_labu
					,tpld.tpld_kode_fisik as kode_fisik
					, mpd.mpd_no_kartu as no_kartu_donor
					, null as riwayat_skrining
					-- , case when listagg(dtkd.dtkd_kesimpulan_antibodi , ',') within group (order by dtkd.dtkd_kode_labu asc) like '%1%' then 'positif'
					-- 	when  length(listagg(dtkd.dtkd_kesimpulan_antibodi , ',') within group (order by dtkd.dtkd_kode_labu asc)) > 0 then 'negatif'
					-- 	else 'belum ada'
					--   end riwayat_skrining
					,dtkd.dtkd_antia as antia
					,dtkd.dtkd_antib as antib
					,dtkd.dtkd_antid as antid
					,dtkd.dtkd_cella1 as cella1
					,dtkd.dtkd_cellb as cellb
					,dtkd.dtkd_s1 as s1
					,dtkd.dtkd_s2 as s2
					,dtkd.dtkd_s3 as s3
					,dtkd.dtkd_anti_c_besar as antic
					,dtkd.dtkd_anti_c_kecil as anti_c
					,dtkd.dtkd_anti_e_besar as antie
					,dtkd.dtkd_anti_e_kecil as anti_e
					,dtkd.dtkd_anti_k as antik
					,dtkd.dtkd_rhctrl as rhctrl
					,dtkd.dtkd_is_batal as is_batal
					,upper(antia.rgugd_nama) as antia_text
					,upper(antib.rgugd_nama) as antib_text
					,upper(antid.rgugd_nama) as antid_text
					,upper(cella1.rgugd_nama) as cella1_text
					,upper(cellb.rgugd_nama) as cellb_text
					,upper(s1.rgugd_nama) as s1_text
					,upper(s2.rgugd_nama) as s2_text
					,upper(rhctrl.rgugd_nama) as rhctrl_text
					, case when dtkd.dtkd_kesimpulan_antibodi  = '1' then 'positif'
						when   dtkd.dtkd_kesimpulan_antibodi  = '0' then 'negatif'
						else 'belum ada'
					  end kes_antibodi
					,dtkd.dtkd_kesimpulan_antibodi as kesimpulan_antibodi
					,dtkd.dtkd_kesimpulan_ref_goldar as kesimpulan_ref_goldar
					,rg.rgd_nama as kes_goldar
					, case when dtkd.dtkd_kesimpulan_rhesus  = '1' then 'positif'
						when   dtkd.dtkd_kesimpulan_rhesus  = '0' then 'negatif'
						else 'belum ada'
					  end kes_rhesus
					,dtkd.dtkd_kesimpulan_rhesus as kesimpulan_rhesus
					,coalesce(tkda.tkda_final,'0') as is_final
				from det_trans_konfirm_darah dtkd
				left join trans_konfirm_darah_antibodi tkda on tkda.tkda_id = dtkd.tr_konfirm_darah_tkda_id
				left join trans_penerimaan_labu_darah tpld on tpld.tpld_kode_labu = dtkd.dtkd_kode_labu
				left join trans_med_check_pendonor tmcp on tmcp.tmcp_id = tpld.trans_med_checkup_tmcp_id and COALESCE(tmcp.tmcp_isbatal, '0') = '0' 	and COALESCE(tmcp.tmcp_status_diterima_labu, '0') = '1'
				left join mst_pendonor_darah mpd on mpd.mpd_no_kartu = tmcp.mst_pend_drh_mpd_no_kartu
				left join ref_grade_uji_golongan_darah antia on antia.rgugd_kode = dtkd.dtkd_antia
				left join ref_grade_uji_golongan_darah antib on antib.rgugd_kode = dtkd.dtkd_antib
				left join ref_grade_uji_golongan_darah antid on antid.rgugd_kode = dtkd.dtkd_antid
				left join ref_grade_uji_golongan_darah cella1 on cella1.rgugd_kode = dtkd.dtkd_cella1
				left join ref_grade_uji_golongan_darah cellb on cellb.rgugd_kode = dtkd.dtkd_cellb
				left join ref_grade_uji_golongan_darah s1 on s1.rgugd_kode = dtkd.dtkd_s1
				left join ref_grade_uji_golongan_darah s2 on s2.rgugd_kode = dtkd.dtkd_s2
				left join ref_grade_uji_golongan_darah rhctrl on rhctrl.rgugd_kode = dtkd.dtkd_rhctrl
				left join ref_goldar rg on rg.rgd_kode = dtkd.dtkd_kesimpulan_ref_goldar
				where  COALESCE(dtkd.dtkd_is_batal, '0') = '0' ".$where."
				group by dtkd.dtkd_id
					,dtkd.dtkd_kode_labu
					,dtkd.dtkd_antia 
					,dtkd.dtkd_antib 
					,dtkd.dtkd_antid 
					,dtkd.dtkd_cella1 
					,dtkd.dtkd_cellb 
					,dtkd.dtkd_s1
					,dtkd.dtkd_s2 
					,dtkd.dtkd_s3
					,dtkd.dtkd_anti_c_besar
					,dtkd.dtkd_anti_c_kecil
					,dtkd.dtkd_anti_e_besar
					,dtkd.dtkd_anti_e_kecil
					,dtkd.dtkd_anti_k 
					,dtkd.dtkd_rhctrl 
					,dtkd.dtkd_is_batal
					,antia.rgugd_nama
					,antib.rgugd_nama
					,antid.rgugd_nama 
					,cella1.rgugd_nama
					,cellb.rgugd_nama 
					,s1.rgugd_nama 
					,s2.rgugd_nama 
					,rhctrl.rgugd_nama
					,rg.rgd_nama 
					,dtkd.dtkd_kesimpulan_antibodi 
					,dtkd.dtkd_kesimpulan_ref_goldar 
					,dtkd.dtkd_kesimpulan_rhesus 
					,tpld.tpld_kode_fisik
					,mpd.mpd_no_kartu
					,tkda.tkda_final
				order by dtkd.dtkd_id 
	
        ");
			

		if ($query->num_rows() > 0) {
			return $query->result_array();
		} else {
			return FALSE;
		}
	}


	public function getTransKonfirmDarahAntibodi($param = array()) {
		$where ='';
		$where = '';

		if (!empty($param['id'])) {
		    $where .= " AND tkda.tkda_id = '" . $param['id'] . "' ";
		}

		if (!empty($param['noRegister'])) {
		    $where .= " AND tkda.tkda_no_pemeriksaan = '" . $param['noRegister'] . "' ";
		}

		if (!empty($param['inputTglAwalPeriksa']) && !empty($param['inputTglAkhirPeriksa'])) {
		    $tglAwal  = $this->dateReverse($param['inputTglAwalPeriksa']); 
		    $tglAkhir = $this->dateReverse($param['inputTglAkhirPeriksa']);
		    $where .= " AND (tkda.tkda_tgl_pemeriksaan::date BETWEEN '" . $tglAwal . "' AND '" . $tglAkhir . "') ";
		}

		if (!empty($param['noBarcodeCari'])) {
		    $where .= " AND dtkd.dtkd_kode_labu = '" . $param['noBarcodeCari'] . "' ";
		}

		if ($where === ""){return FALSE;}
		$query = $this->db->query("
		    SELECT 
		        tkda.tkda_id AS id,
		        tkda.tkda_no_pemeriksaan AS no_pemeriksaan,
		        tkda.tkda_pegawai_cek AS pegawai_cek,
		        tkda.tkda_pegawai_periksa AS pegawai_periksa,
		        btrim(
		            concat_ws(' ', periksa.mpg_gelar_depan, periksa.mpg_nama, periksa.mpg_gelar_belakang)
		        ) AS nama_pegawai_periksa,
		        btrim(
		            concat_ws(' ', cek.mpg_gelar_depan, cek.mpg_nama, cek.mpg_gelar_belakang)
		        ) AS nama_pegawai_cek,
		        tkda.ref_alat_uptd_rau_kode AS kode_alat,
		        rau.rau_nama AS nama_alat,
		        tkda.tkda_no_lot_reagent AS no_lot_reagent,
		        tkda.tkda_final AS is_final,
		        CASE 
		            WHEN upper(tkda.tkda_final) = '1' THEN 'Data Final'
		            WHEN upper(tkda.tkda_final) = '0' THEN 'Data Belum Final'
		            ELSE 'Belum Diketahui'
		        END AS final,
		        to_char(tkda.tkda_tgl_pemeriksaan, 'DD-MM-YYYY HH24:MI:SS') AS tgl_pemeriksaan,
		        to_char(tkda.tkda_tgl_pemeriksaan, 'DD-MM-YYYY HH24:MI:SS') AS tgl_exp_reagent,
		        (
		            SELECT COUNT(*) 
		            FROM det_trans_konfirm_darah dtkd 
		            WHERE dtkd.tr_konfirm_darah_tkda_id = tkda.tkda_id
		        ) AS jml_item,
		        tkda.tkda_is_batal,
		        ra.rals_nama
		    FROM trans_konfirm_darah_antibodi tkda
		    LEFT JOIN det_trans_konfirm_darah dtkd 
		        ON tkda.tkda_id = dtkd.tr_konfirm_darah_tkda_id
		    LEFT JOIN ref_alat_uptd rau 
		        ON rau.rau_kode = tkda.ref_alat_uptd_rau_kode
		    LEFT JOIN mst_pegawai cek 
		        ON cek.mpg_kode = tkda.tkda_pegawai_cek
		    LEFT JOIN mst_pegawai periksa 
		        ON periksa.mpg_kode = tkda.tkda_pegawai_periksa
		    LEFT JOIN ref_alasan ra 
		        ON ra.rals_kode = tkda.ref_alasan_rals_kode
		    WHERE 1=1 $where
		    GROUP BY 
		        tkda.tkda_id,
		        tkda.tkda_no_pemeriksaan,
		        tkda.tkda_pegawai_cek,
		        tkda.tkda_pegawai_periksa,
		        periksa.mpg_gelar_depan,
		        periksa.mpg_nama,
		        periksa.mpg_gelar_belakang,
		        cek.mpg_gelar_depan,
		        cek.mpg_nama,
		        cek.mpg_gelar_belakang,
		        tkda.ref_alat_uptd_rau_kode,
		        rau.rau_nama,
		        tkda.tkda_no_lot_reagent,
		        tkda.tkda_final,
		        tkda.tkda_tgl_pemeriksaan,
		        tkda.tkda_is_batal,
		        ra.rals_nama
		");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}
	public function loadDataPenerimaanLabuDarah($param = array()) {
		$where = "";
		if (!empty($param['inputListTglAwal']) && !empty($param['inputListTglAkhir'])) {
		    $tglAwal  =  $this->dateReverse($param['inputListTglAwal']);  // e.g. 31-10-2025 → 2025-10-31
		    $tglAkhir =  $this->dateReverse($param['inputListTglAkhir']);
		    $where .= " AND (tpld.tpld_tgl_penerimaan::date BETWEEN '" . $tglAwal . "' AND '" . $tglAkhir . "') ";
		}

		if (!empty($param['inputListNoBarcode'])) {
		    $where .= " AND tpld.tpld_kode_labu = '" . $param['inputListNoBarcode'] . "' ";
		}

		if (!empty($param['inputListNoKartuDonor'])) {
		    $where .= " AND tmcp.mst_pend_drh_mpd_no_kartu = '" . $param['inputListNoKartuDonor'] . "' ";
		}

		if (!empty($param['inputListNamaDonor'])) {
		    $where .= " AND LOWER(mpd.mpd_nama_pendonor) LIKE '%" . strtolower($param['inputListNamaDonor']) . "%' ";
		}

		if (!empty($param['inputListAlamatDonor'])) {
		    $where .= " AND LOWER(mpd.mpd_alamat) LIKE '%" . strtolower($param['inputListAlamatDonor']) . "%' ";
		}

		if ($where === ""){return FALSE;}
		$query = $this->db->query("
		    SELECT
		        tpld.tpld_kode_labu AS kode_labu,
		        tpld.tpld_kode_fisik AS kode_fisik,
		        mpd.mpd_nama_pendonor AS nama_pendonor,
		        tpld.tpld_tgl_penerimaan AS tgl_penerimaan,
		        tpld.ref_jenis_darah_rjdrh_kode AS rjdrh_kode,
		        rjd.rjdrh_nama AS jenis_darah,
		        mpd.mpd_no_kartu AS no_kartu
		    FROM trans_penerimaan_labu_darah tpld
		    LEFT JOIN ref_jenis_darah rjd 
		        ON rjd.rjdrh_kode = tpld.ref_jenis_darah_rjdrh_kode
		    LEFT JOIN trans_med_check_pendonor tmcp 
		        ON tmcp.tmcp_id = tpld.trans_med_checkup_tmcp_id
		        AND COALESCE(tmcp.tmcp_isbatal, '0') = '0'
		        AND COALESCE(tmcp.tmcp_status_diterima_labu, '0') = '1'
		    LEFT JOIN mst_pendonor_darah mpd 
		        ON mpd.mpd_no_kartu = tmcp.mst_pend_drh_mpd_no_kartu
		    LEFT JOIN det_trans_konfirm_darah dtkd 
		        ON tpld.tpld_kode_labu = dtkd.dtkd_kode_labu
		        AND dtkd.dtkd_is_batal = '0'
		    WHERE dtkd.dtkd_id IS NULL
		      -- AND tpld.ref_jenis_darah_rjdrh_kode = '0'
		      $where
		");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	function getRefAlasanForKonfirmDarah(){
		$query = $this->db->query("
            select * from ref_alasan ra where rals_rjtrans_kode = '11'
        ");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}
	function getTransKonfirmDarahAntibodiById($data = array()){
		$idTransaksi = !empty($data['inputHiddenIdTransaksi']) ? $data['inputHiddenIdTransaksi'] : '';
		$query = $this->db->query("
            select * from trans_konfirm_darah_antibodi tkda  where tkda.tkda_no_pemeriksaan = $idTransaksi
        ");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function getRefUjiGolonganDarah()
	{
		$query = $this->db->query("select * from ref_grade_uji_golongan_darah  where rgugd_isaktif = '1'");
		$row = $query->result();
		return $row;
	}

}
