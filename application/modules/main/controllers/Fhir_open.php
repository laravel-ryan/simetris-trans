<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

// class Fhir_open extends CI_Controller {
class Fhir_open extends MY_Controller {

	public function __construct() {
		parent::__construct();
		$this->load->library('rest');
        $this->load->model(array('main/fhir_model'));
        $this->load->helper(array('webservice_helper'));
        $this->menu['top_menu'] = TRUE;
	}

    public function index()
    {
        //redirect('/satu_sehat/fhir_open'); //dialihkan ke folder satu_sehat
        $data = array();
        $data['judul'] = "RSUP Dr. Sardjito";
        $data['subjudul'] = "SATUSEHAT";
        $data['judul_alt'] = "";
        $data['subjudul_alt'] = "";
        $this->load->view('main/view_dashboard_header_bs3',$data);
        $this->load->view('main/view_batch_bundle_satusehat');
        $this->load->view('main/view_dashboard_footer');
    }

    public function lab()
    {
        //redirect('/satu_sehat/fhir_open/lab'); //dialihkan ke folder satu_sehat
        $data = array();
        $data['judul'] = "RSUP Dr. Sardjito";
        $data['subjudul'] = "SATUSEHAT";
        $data['judul_alt'] = "";
        $data['subjudul_alt'] = "";
        $this->load->view('main/view_dashboard_header_bs3',$data);
        $this->load->view('main/view_batch_bundle_lab_satusehat');
        $this->load->view('main/view_dashboard_footer');
    }

    public function get_kunjungan($last_tkpas_id='')
    {
        ini_set('display_errors', 1); ini_set('display_startup_errors', 1); error_reporting(E_ALL);
        $kunjungan = $this->fhir_model->getKunjungan(array('last_tkpas_id'=>$last_tkpas_id));

        echo '<pre>';
        print_r($kunjungan);
        echo '</pre>';exit;
        // echo json_encode($kunjungan);

        if (!empty($kunjungan)) {
            foreach ($kunjungan as $kkey => $kval) {
                if (empty($kval->MPG_ID_IHS) && !empty($kval->MPG_NOKTP)) {
                    $practitioner = fhirPractitionerByNIK(array("nik"=>$kval->MPG_NOKTP));
                    $id_practitioner_ihs = !empty($practitioner['data']->entry[0]->resource->id) ? $practitioner['data']->entry[0]->resource->id : '';
                    if (!empty($id_practitioner_ihs)) {
                        $this->fhir_model->savePractitionerID(array('id'=>$id_practitioner_ihs,'kode_pegawai'=>$kval->MPG_KODE));
                    }
                    echo '<h1>Get Practitioner</h1>';
                    echo '<pre>';
                    print_r($practitioner);
                    echo '</pre>';
                } else {
                    $id_practitioner_ihs = $kval->MPG_ID_IHS;
                }

                if (empty($kval->MPAS_ID_IHS) && !empty($kval->MPAS_NOIDENT)) {
                    $pasien = fhirPasienByNIK(array("nik"=>$kval->MPAS_NOIDENT));
                    $id_pasien_ihs = !empty($pasien['data']->entry[0]->resource->id) ? $pasien['data']->entry[0]->resource->id : '';
                    if (!empty($id_pasien_ihs)) {
                        $this->fhir_model->savePasienID(array('id'=>$id_pasien_ihs,'norm'=>$kval->MPAS_NORM));
                    }
                    echo '<h1>Get Patient</h1>';
                    echo '<pre>';
                    print_r($pasien);
                    echo '</pre>';
                } else {
                    $id_pasien_ihs = $kval->MPAS_ID_IHS;
                }

                if (!empty($id_pasien_ihs) && !empty($id_practitioner_ihs)) :

                    if (empty($kval->TKPAS_ID_IHS)) {
                        $params = array();
                        $params['id_pasien_ihs'] = $id_pasien_ihs;
                        $params['nama_pasien'] = $kval->MPAS_NAMA;
                        $params['id_dokter_ihs'] = $id_practitioner_ihs;
                        $params['id_lokasi_ihs'] = $kval->MINS_ID_IHS;
                        $params['tgl_registrasi'] = $kval->TGL_REGISTRASI;
                        $params['tgl_keluar'] = $kval->TGL_KELUAR;
                        $params['nama_lokasi_ihs'] = $kval->MINS_NAMA;

                        $encounter = fhirEncounter($params);
                        $id_encounter_ihs = !empty($ihs['data']->id) ? $ihs['data']->id : '';

                        echo '<h1>Create Encounter</h1>';
                        echo '<pre>';
                        print_r($encounter);
                        echo '</pre>';

                        if (!empty($encounter['data']->id)) {
                            $this->fhir_model->saveEncounterID(array('id'=>$encounter['data']->id,'tkpas'=>$kval->TKPAS_ID));
                        }
                    } else {
                        $id_encounter_ihs = $kval->TKPAS_ID_IHS;
                    }

                    if (!empty($id_encounter_ihs)) {
                        if (!empty($kval->TKPAS_ID)) {
                            $diagnosis = $this->fhir_model->getDiagnosis(array('tkpas'=>$kval->TKPAS_ID));
                            $array_diagnosa = array();

                            if (!empty($diagnosis)) {
                                $rank = 1;
                                foreach ($diagnosis as $dkey => $dval) {
                                    $params = array();
                                    $params['kode'] = $dval->KODE;
                                    $params['penyakit'] = $dval->PENYAKIT;
                                    $params['id_pasien_ihs'] = $id_pasien_ihs;
                                    $params['id_encounter_ihs'] = $id_encounter_ihs;

                                    $condition = fhirCondition($params);
                                    $id_condition_ihs = !empty($condition['data']->id) ? $condition['data']->id : '';

                                    if (!empty($id_condition_ihs)) {
                                        $this->fhir_model->saveDiagnosaID(array('id'=>$id_condition_ihs,'dtdakhir'=>$dval->DTDAKHIR_ID));
                                    }

                                    echo '<h1>Condition</h1>';
                                    echo '<pre>';
                                    print_r($condition);
                                    echo '</pre>';

                                    $array_diagnosa[] = array(
                                                            "condition"=>array(
                                                               "reference"=>"Condition/".$id_condition_ihs,
                                                               "display"=>$dval->PENYAKIT
                                                            ),
                                                            "use"=>array(
                                                               "coding"=>array(
                                                                  array(
                                                                     "system"=>"http://terminology.hl7.org/CodeSystem/diagnosis-role",
                                                                     "code"=>"DD",
                                                                     "display"=>"Discharge diagnosis"
                                                                  )
                                                               )
                                                            ),
                                                            "rank"=>$rank
                                                        );
                                    $rank++;
                                }
                            }

                            if (!empty($array_diagnosa)) {
                                $params = array();
                                $params['id'] = $id_encounter_ihs;
                                $params['array_diagnosa'] = $array_diagnosa;
                                $params['id_pasien_ihs'] = $id_pasien_ihs;
                                $params['nama_pasien'] = $kval->MPAS_NAMA;
                                $params['id_dokter_ihs'] = $id_practitioner_ihs;
                                $params['id_lokasi_ihs'] = $kval->MINS_ID_IHS;
                                $params['tgl_registrasi'] = $kval->TGL_REGISTRASI;
                                $params['tgl_keluar'] = $kval->TGL_KELUAR;
                                $params['nama_lokasi_ihs'] = $kval->MINS_NAMA;

                                $update_encounter = fhirEncounterUpdate($params);

                                echo '<h1>Update Encounter</h1>';
                                echo '<pre>';
                                print_r($update_encounter);
                                echo '</pre>';
                            }
                        }
                    }

                endif;
            }
        }

    }
    
    public function batch_nik_practitioner()
    {
        $sql = "SELECT MPG_KODE, MPG_NAMA, MPG_NOKTP, MPG_ID_IHS FROM MST_PEGAWAI WHERE MPG_ID_IHS IS NULL AND MPG_ISAKTIF = 1 AND LENGTH(MPG_NOKTP) = 16 AND ROWNUM < 100";
        $res = $this->db->query($sql)->result();

        if (!empty($res)) {
            foreach ($res as $rkey => $rval) {
                $ihs = fhirPractitionerByNIK(array("nik"=>$rval->MPG_NOKTP));
                if (!empty($ihs['data']->entry[0]->resource->id)) {
                    $this->db->set('MPG_ID_IHS',$ihs['data']->entry[0]->resource->id);
                    $this->db->where('MPG_KODE',$rval->MPG_KODE);
                    $this->db->update('MST_PEGAWAI');
                } else {
                    echo '<pre>';
                    print_r($ihs);
                    echo '</pre>';
                    echo '<br>';
                    echo '<br>';
                }
            }
        }
    }

    public function cek_nik_practitioner($nik='')
    {
        if (!empty($nik)) {
            $practitioner = fhirPractitionerByNIK(array("nik"=>$nik));
            echo '<pre>';
            print_r($practitioner);
            echo '</pre>';
        } else {
            echo 'Nik kosong';
        }
    }
    
    public function cek_nik_pasien($nik='')
    {
        if (!empty($nik)) {
            $pasien = fhirPasienByNIK(array("nik"=>$nik));
            echo '<pre>';
            print_r($pasien);
            echo '</pre>';
        } else {
            echo 'Nik kosong';
        }
    }

    public function cek_id_pasien($id='')
    {
        if (!empty($id)) {
            $pasien = fhirPasienByID(array("id"=>$id));
            echo '<pre>';
            print_r($pasien);
            echo '</pre>';
        } else {
            echo 'Nik kosong';
        }
    }

    public function load_kunjungan_lengkap()
    {
        $post = $this->input->post();
        $res = $this->fhir_model->getKunjunganLengkap($post);
        echo json_encode($res);
    }

    public function load_kunjungan_lab()
    {
        $post = $this->input->post();
        $res = $this->fhir_model->getKunjunganLab($post);
        echo json_encode($res);
    }

    public function send_bundle($tkpas_id='',$return='json')
    {
        $ret = array (
            'status' => 0,
            'msg' => '',
            'data' => array(),
        );

        $kunjungan = $this->fhir_model->getKunjungan(array('tkpas_id'=>$tkpas_id));

        // echo '<pre>';
        // print_r($kunjungan);
        // echo '</pre>';

        $id_organization = WS_FHIR_ORGANIZATION_ID;

        if (!empty($kunjungan)) {
            foreach ($kunjungan as $kkey => $kval) {
                $nama_pasien = $kval->MPAS_NAMA;
                $date = $kval->TGL_REGISTRASI_YMD;
                $identifier_encounter = $kval->TKPAS_ID;
                $nama_practitioner = $kval->NAMA_DOKTER;
                $period_start = $kval->TGL_REGISTRASI;
                $period_end = $kval->TGL_KELUAR;
                $id_location = $kval->MINS_ID_IHS;
                $nama_location = $kval->MINS_NAMA;

                if (empty($kval->MPG_ID_IHS) && !empty($kval->MPG_NOKTP)) {
                    $practitioner = fhirPractitionerByNIK(array("nik"=>$kval->MPG_NOKTP));
                    $id_practitioner_ihs = !empty($practitioner['data']->entry[0]->resource->id) ? $practitioner['data']->entry[0]->resource->id : '';
                    if (!empty($id_practitioner_ihs)) {
                        $this->fhir_model->savePractitionerID(array('id'=>$id_practitioner_ihs,'kode_pegawai'=>$kval->MPG_KODE));
                    }
                    // echo '<h1>Get Practitioner</h1>';
                    // echo '<pre>';
                    // print_r($practitioner);
                    // echo '</pre>';
                } else {
                    $id_practitioner_ihs = $kval->MPG_ID_IHS;
                }

                if (empty($kval->MPAS_ID_IHS) && !empty($kval->MPAS_NOIDENT)) {
                    $pasien = fhirPasienByNIK(array("nik"=>$kval->MPAS_NOIDENT));
                    $id_pasien_ihs = !empty($pasien['data']->entry[0]->resource->id) ? $pasien['data']->entry[0]->resource->id : '';
                    if (!empty($id_pasien_ihs)) {
                        $this->fhir_model->savePasienID(array('id'=>$id_pasien_ihs,'norm'=>$kval->MPAS_NORM));
                    }
                    // echo '<h1>Get Patient</h1>';
                    // echo '<pre>';
                    // print_r($pasien);
                    // echo '</pre>';
                } else {
                    $id_pasien_ihs = $kval->MPAS_ID_IHS;
                }

                if (!empty($id_pasien_ihs) && !empty($id_practitioner_ihs)) {
                    $last_uuid = 100000000000;
                    $start_uuid = "39ada41c-dc1b-4a71-9c59-";
                    $uuid_encounter = $start_uuid.$last_uuid;

                    $diagnosis = $this->fhir_model->getDiagnosis(array('tkpas'=>$kval->TKPAS_ID));
                    $array_diagnosa = $diagnosa_utama = $array_diagnosa_bundle = array();

                    if (!empty($diagnosis)) {
                        $id_diagnosa_lokal = array();
                        $rank = 1;
                        $array_uuid_diagnosis = array();
                        foreach ($diagnosis as $dkey => $dval) {

                            $id_diagnosa_lokal[] = $dval->ID_DIAGNOSA;

                            if ($dval->JENIS_DIAGNOSA == '02') {
                                $diagnosa_utama = $dval;
                            }

                            $last_uuid++;
                            $uuid_diagnosis = $array_uuid_diagnosis[] = $start_uuid.$last_uuid;

                            $array_diagnosa_encounter[] = array(
                                "condition"=>array(
                                   "reference"=>"urn:uuid:".$uuid_diagnosis,
                                   "display"=>$dval->PENYAKIT
                                ),
                                "use"=>array(
                                   "coding"=>array(
                                      array(
                                         "system"=>"http://terminology.hl7.org/CodeSystem/diagnosis-role",
                                         "code"=>"DD",
                                         "display"=>"Discharge diagnosis"
                                      )
                                   )
                                ),
                                "rank"=>$rank
                            );
                            $rank++;

                            $array_diagnosa_bundle[] = array(
                                "fullUrl" => "urn:uuid:".$uuid_diagnosis,
                                "resource" => array(
                                    "resourceType" => "Condition",
                                    "clinicalStatus" => array(
                                        "coding" => array(
                                            array(
                                                "system" => "http://terminology.hl7.org/CodeSystem/condition-clinical",
                                                "code" => "active",
                                                "display" => "Active"
                                            )
                                        )
                                    ),
                                    "category" => array(
                                        array(
                                            "coding" => array(
                                                array(
                                                    "system" => "http://terminology.hl7.org/CodeSystem/condition-category",
                                                    "code" => "encounter-diagnosis",
                                                    "display" => "Encounter Diagnosis"
                                                )
                                            )
                                        )
                                    ),
                                    "code" => array(
                                        "coding" => array(
                                            array(
                                                "system" => "http://hl7.org/fhir/sid/icd-10",
                                                "code" => $dval->KODE,
                                                "display" => $dval->PENYAKIT
                                            )
                                        )
                                    ),
                                    "subject" => array(
                                        "reference" => "Patient/".$id_pasien_ihs,
                                        "display" => "$nama_pasien"
                                    ),
                                    "encounter" => array(
                                        "reference" => "urn:uuid:".$uuid_encounter
                                    ),
                                    "onsetDateTime" => "$date",
                                    "recordedDate" => "$date"
                                ),
                                "request" => array(
                                    "method" => "POST",
                                    "url" => "Condition"
                                )
                            );
                        }

                        if (empty($diagnosa_utama) && !empty($diagnosis[0])) {
                            $diagnosa_utama = $diagnosis[0];
                        }
                    }

                    $encounter = array(array(
                        "fullUrl" => "urn:uuid:$uuid_encounter",
                        "resource" => array(
                            "resourceType" => "Encounter",
                            "identifier" => array(
                                array(
                                    "system" => "http://sys-ids.kemkes.go.id/encounter/$id_organization",
                                    "value" => "$identifier_encounter"
                                )
                            ),
                            "status" => "finished",
                            "class" => array(
                                "system" => "http://terminology.hl7.org/CodeSystem/v3-ActCode",
                                "code" => "AMB",
                                "display" => "ambulatory"
                            ),
                            "subject" => array(
                                "reference" => "Patient/$id_pasien_ihs",
                                "display" => "$nama_pasien"
                            ),
                            "participant" => array(
                                array(
                                    "type" => array(
                                        array(
                                            "coding" => array(
                                                array(
                                                    "system" => "http://terminology.hl7.org/CodeSystem/v3-ParticipationType",
                                                    "code" => "ATND",
                                                    "display" => "attender"
                                                )
                                            )
                                        )
                                    ),
                                    "individual" => array(
                                        "reference" => "Practitioner/$id_practitioner_ihs",
                                        "display" => "$nama_practitioner"
                                    )
                                )
                            ),
                            "period" => array(
                                "start" => "$period_start",
                                "end" => "$period_end"
                            ),
                            "location" => array(
                                array(
                                    "location" => array(
                                        "reference" => "Location/$id_location",
                                        "display" => "$nama_location"
                                    )
                                )
                            ),
                            "diagnosis" => $array_diagnosa_encounter,
                            "statusHistory" => array(
                                array(
                                    "status" => "arrived",
                                    "period" => array(
                                        "start" => "$period_start",
                                        "end" => "$period_end"
                                    )
                                ),
                                array(
                                    "status" => "finished",
                                    "period" => array(
                                        "start" => "$period_end",
                                        "end" => "$period_end"
                                    )
                                )
                            ),
                            "serviceProvider" => array(
                                "reference" => "Organization/$id_organization"
                            )
                        ),
                        "request" => array(
                            "method" => "POST",
                            "url" => "Encounter"
                        )
                    ));

                    $array_observation = array();

                    if (!empty($kval->NADI)) {
                        $last_uuid++;
                        $param_observation = array(
                            'uuid_observation' => $start_uuid.$last_uuid,
                            'kode_loinc' => "8867-4",
                            'nama_loinc' => "Heart rate",
                            'id_pasien' => $id_pasien_ihs,
                            'uuid_encounter' => $uuid_encounter,
                            'keterangan' => "Pemeriksaan Fisik Nadi $nama_pasien",
                            'value' => intval($kval->NADI),
                            'nama_unit' => "beats/minute",
                            'kode_unit' => "/min",
                            'tgl_observasi' => $period_start,
                        );
                        $array_observation[] = $this->generate_array_observation($param_observation);
                    }
                    if (!empty($kval->RESPIRASI)) {
                        $last_uuid++;
                        $param_observation = array(
                            'uuid_observation' => $start_uuid.$last_uuid,
                            'kode_loinc' => "9279-1",
                            'nama_loinc' => "Respiratory rate",
                            'id_pasien' => $id_pasien_ihs,
                            'uuid_encounter' => $uuid_encounter,
                            'keterangan' => "Pemeriksaan Fisik Pernafasan $nama_pasien",
                            'value' => intval($kval->RESPIRASI),
                            'nama_unit' => "breaths/minute",
                            'kode_unit' => "/min",
                            'tgl_observasi' => $period_start,
                        );
                        $array_observation[] = $this->generate_array_observation($param_observation);
                    }
                    if (!empty($kval->SISTOLE)) {
                        $last_uuid++;
                        $param_observation = array(
                            'uuid_observation' => $start_uuid.$last_uuid,
                            'kode_loinc' => "8480-6",
                            'nama_loinc' => "Systolic blood pressure",
                            'id_pasien' => $id_pasien_ihs,
                            'uuid_encounter' => $uuid_encounter,
                            'keterangan' => "Pemeriksaan Fisik Sistolik $nama_pasien",
                            'value' => intval($kval->SISTOLE),
                            'nama_unit' => "mm[Hg]",
                            'kode_unit' => "mm[Hg]",
                            'tgl_observasi' => $period_start,
                        );
                        $array_observation[] = $this->generate_array_observation($param_observation);
                    }
                    if (!empty($kval->DIASTOLE)) {
                        $last_uuid++;
                        $param_observation = array(
                            'uuid_observation' => $start_uuid.$last_uuid,
                            'kode_loinc' => "8480-6",
                            'nama_loinc' => "Systolic blood pressure",
                            'id_pasien' => $id_pasien_ihs,
                            'uuid_encounter' => $uuid_encounter,
                            'keterangan' => "Pemeriksaan Fisik Sistolik $nama_pasien",
                            'value' => intval($kval->DIASTOLE),
                            'nama_unit' => "mm[Hg]",
                            'kode_unit' => "mm[Hg]",
                            'tgl_observasi' => $period_start,
                        );
                        $array_observation[] = $this->generate_array_observation($param_observation);
                    }

                    $array_procedure = array();
                    $procedure = $this->fhir_model->getProcedure(array('tkpas'=>$kval->TKPAS_ID));
                    if (!empty($procedure)) {
                        $id_prosedur_lokal = array();
                        foreach ($procedure as $pkey => $pval) {
                            $id_prosedur_lokal[] = $pval->ID_PROCEDURE;
                            $last_uuid++;
                            $array_procedure[] = array(
                                "fullUrl" => "urn:uuid:".$start_uuid.$last_uuid,
                                "resource" => array(
                                    "resourceType" => "Procedure",
                                    "status" => "completed",
                                    "category" => array(
                                        "coding" => array(
                                            array(
                                                "system" => "http://snomed.info/sct",
                                                "code" => "103693007",
                                                "display" => "Diagnostic procedure"
                                            )
                                        ),
                                        "text" => "Diagnostic procedure"
                                    ),
                                    "code" => array(
                                        "coding" => array(
                                            array(
                                                "system" => "http://hl7.org/fhir/sid/icd-9-cm",
                                                "code" => $pval->KODE,
                                                "display" => $pval->ICD9_DISPLAY
                                            )
                                        )
                                    ),
                                    "subject" => array(
                                        "reference" => "Patient/".$id_pasien_ihs,
                                        "display" => "$nama_pasien"
                                    ),
                                    "encounter" => array(
                                        "reference" => "urn:uuid:".$uuid_encounter,
                                        "display" => $pval->NOTE
                                    ),
                                    "performedPeriod" => array(
                                        "start" => $pval->TGL_TINDAKAN,
                                        "end" => $pval->TGL_TINDAKAN
                                    ),
                                    "performer" => array(
                                        array(
                                            "actor" => array(
                                                "reference" => "Practitioner/$id_practitioner_ihs",
                                                "display" => "$nama_practitioner"
                                            )
                                        )
                                    ),
                                    "reasonCode" => array(
                                        array(
                                            "coding" => array(
                                                array(
                                                    "system" => "http://hl7.org/fhir/sid/icd-10",
                                                    "code" => $diagnosa_utama->KODE,
                                                    "display" => $diagnosa_utama->PENYAKIT
                                                )
                                            )
                                        )
                                    ),
                                    // "bodySite" => array(
                                    //     array(
                                    //         "coding" => array(
                                    //             array(
                                    //                 "system" => "http://snomed.info/sct",
                                    //                 "code" => "302551006",
                                    //                 "display" => "Entire Thorax"
                                    //             )
                                    //         )
                                    //     )
                                    // ),
                                    "note" => array(
                                        array(
                                            "text" => $pval->NOTE
                                        )
                                    )
                                ),
                                "request" => array(
                                    "method" => "POST",
                                    "url" => "Procedure"
                                )
                            );
                        }
                    }

                    $array_composition = $array_medication = array();
                    if (!empty($kval->DIET)) {
                        $last_uuid++;
                        $array_composition[] = array(
                            "fullUrl" => "urn:uuid:".$start_uuid.$last_uuid,
                            "resource" => array(
                                "resourceType" => "Composition",
                                "identifier" => array(
                                    "system" => "http://sys-ids.kemkes.go.id/composition/$id_organization",
                                    "value" => "$identifier_encounter"
                                ),
                                "status" => "final",
                                "type" => array(
                                    "coding" => array(
                                        array(
                                            "system" => "http://loinc.org",
                                            "code" => "18842-5",
                                            "display" => "Discharge summary"
                                        )
                                    )
                                ),
                                "category" => array(
                                    array(
                                        "coding" => array(
                                            array(
                                                "system" => "http://loinc.org",
                                                "code" => "LP173421-1",
                                                "display" => "Report"
                                            )
                                        )
                                    )
                                ),
                                "subject" => array(
                                    "reference" => "Patient/".$id_pasien_ihs,
                                    "display" => "$nama_pasien"
                                ),
                                "encounter" => array(
                                    "reference" => "urn:uuid:".$uuid_encounter,
                                    "display" => "Kunjungan $nama_pasien"
                                ),
                                "date" => "$date",
                                "author" => array(
                                    array(
                                        "reference" => "Practitioner/".$id_practitioner_ihs,
                                        "display" => "$nama_practitioner"
                                    )
                                ),
                                "title" => "Resume Medis Rawat Jalan",
                                "custodian" => array(
                                    "reference" => "Organization/$id_organization"
                                ),
                                "section" => array(
                                    array(
                                        "code" => array(
                                            "coding" => array(
                                                array(
                                                    "system" => "http://loinc.org",
                                                    "code" => "42344-2",
                                                    "display" => "Discharge diet (narrative)"
                                                )
                                            )
                                        ),
                                        "text" => array(
                                            "status" => "additional",
                                            "div" => $kval->DIET //tidak boleh ada tag HTML dan tidak boleh ada enter / break line
                                        )
                                    )
                                )
                            ),
                            "request" => array(
                                "method" => "POST",
                                "url" => "Composition"
                            )
                        );
                    }

                    $resep = $this->fhir_model->getMedication(array('tkpas'=>$kval->TKPAS_ID,'tgl_registrasi_ymd'=>$kval->TGL_REGISTRASI_YMD));

                    if (!empty($resep)) {
                        $item_number = 1;
                        $id_obat_lokal = array();
                        foreach ($resep as $rkey => $rval) {
                            if (!empty($rval->TGL_EXP_YMD)) {
                                // BS019 Kapsul
                                // BS035 Infus
                                // BS034 Larutan Injeksi
                                // BS055 Sirup
                                $id_obat_lokal[] = $rval->ID_OBAT;
                                $last_uuid++;
                                $uuid_medication = $start_uuid.$last_uuid;
                                $param_medication = array(
                                    'uuid_medication' => $uuid_medication,
                                    'id_organization' => $id_organization,
                                    'id_resep' => $rval->NO_FAKTUR,
                                    'display_obat' => $rval->NAMA_OBAT,
                                    'kode_obat' => $rval->KODE_KFA_93,
                                    'form_code' => "BS066",
                                    'form_display' => "Tablet",
                                );
                                $array_medication[] = $this->generate_array_medication($param_medication);

                                $last_uuid++;
                                $uuid_medication_request = $start_uuid.$last_uuid;
                                $param_medication_request = array(
                                    'uuid_medication' => $uuid_medication,
                                    'uuid_medication_request' => $uuid_medication_request,
                                    'id_organization' => $id_organization,
                                    'id_resep' => $rval->NO_FAKTUR,
                                    'item_resep' => $item_number,
                                    'display_obat' => $rval->NAMA_OBAT,
                                    'kode_obat' => $rval->KODE_KFA_93,
                                    'id_pasien' => $id_pasien_ihs,
                                    'nama_pasien' => $nama_pasien,
                                    'uuid_encounter' => $uuid_encounter,
                                    'id_practitioner' => $id_practitioner_ihs,
                                    'nama_practitioner' => $nama_practitioner,
                                    'icd10' => $diagnosa_utama->KODE,
                                    'icd10_desc' => $diagnosa_utama->PENYAKIT,
                                    'dosage_instruction' => $rval->SIGNA_JML." tablet per hari",
                                    'additional_instruction' => "Diminum setiap hari",
                                    'patient_instruction' => $rval->SIGNA_JML . " tablet ".$rval->SIGNA_FREK."x sehari, diminum setiap hari tanpa jeda sampai proses pengobatan berakhir",
                                    'frequency' => $rval->SIGNA_FREK,
                                    'period' => 1,
                                    'period_unit' => "d",
                                    'route_code' => "O",
                                    'route_display' => "Oral",
                                    'dose_quantity' => $rval->SIGNA_JML,
                                    'quantity_unit' => "TAB",
                                    'quantity_code' => "TAB",
                                    'jumlah_hari_pemberian' => $rval->JML_HARI_PEMBERIAN,
                                    'jumlah_obat' => $rval->QTY_JUAL,
                                    'quantity_code' => "TAB",
                                    'tgl_diberikan_resep' => $rval->TGL_JUAL,
                                    'tgl_resep_diperkirakan_habis' => date('Y-m-d', strtotime($rval->TGL_JUAL . ' + '.$rval->JML_HARI_PEMBERIAN.' day')),
                                );
                                $array_medication[] = $this->generate_array_medication_request($param_medication_request);

                                $last_uuid++;
                                $uuid_medication_dispense = $start_uuid.$last_uuid;
                                $param_medication_dispense = array(
                                    'uuid_medication' => $uuid_medication_dispense,
                                    'id_organization' => $id_organization,
                                    'id_resep' => $rval->NO_FAKTUR,
                                    'display_obat' => $rval->NAMA_OBAT,
                                    'kode_obat' => $rval->KODE_KFA_93,
                                    'form_code' => "BS066",
                                    'form_display' => "Tablet",
                                    'lot_number' => $rval->TDNP_NOBATCH,
                                    'exp_date' => $rval->TGL_EXP_YMD,
                                );
                                $array_medication[] = $this->generate_array_medication_dispense($param_medication_dispense);

                                $last_uuid++;
                                $uuid_medication_dispense_request = $start_uuid.$last_uuid;
                                $param_medication_dispense_request = array(
                                    'uuid_medication_request' => $uuid_medication_request,
                                    'uuid_medication_dispense' => $uuid_medication_dispense,
                                    'uuid_medication_dispense_request' => $uuid_medication_dispense_request,
                                    'id_organization' => $id_organization,
                                    'id_resep' => $rval->NO_FAKTUR,
                                    'item_resep' => $item_number,
                                    'display_obat' => $rval->NAMA_OBAT,
                                    'kode_obat' => $rval->KODE_KFA_93,
                                    'id_pasien' => $id_pasien_ihs,
                                    'nama_pasien' => $nama_pasien,
                                    'uuid_encounter' => $uuid_encounter,
                                    'id_practitioner' => $id_practitioner_ihs,
                                    'nama_practitioner' => $nama_practitioner,
                                    'icd10' => $diagnosa_utama->KODE,
                                    'icd10_desc' => $diagnosa_utama->PENYAKIT,
                                    'dosage_instruction' => $rval->SIGNA_JML." tablet per hari",
                                    'additional_instruction' => "Diminum setiap hari",
                                    'patient_instruction' => $rval->SIGNA_JML . " tablet ".$rval->SIGNA_FREK."x sehari, diminum setiap hari tanpa jeda sampai proses pengobatan berakhir",
                                    'frequency' => $rval->SIGNA_FREK,
                                    'period' => 1,
                                    'period_unit' => "d",
                                    'route_code' => "O",
                                    'route_display' => "Oral",
                                    'dose_quantity' => $rval->SIGNA_JML,
                                    'quantity_unit' => "TAB",
                                    'quantity_code' => "TAB",
                                    'jumlah_hari_pemberian' => $rval->JML_HARI_PEMBERIAN,
                                    'jumlah_obat' => $rval->QTY_JUAL,
                                    'quantity_code' => "TAB",
                                    'tgl_diberikan_resep' => $rval->TGL_JUAL,
                                );
                                $array_medication[] = $this->generate_array_medication_dispense_request($param_medication_dispense_request);

                                $item_number++;
                            }
                        }
                    }

                    $total_array_bundle = $encounter;
                    $total_array_bundle = !empty($array_diagnosa_bundle) ? array_merge($total_array_bundle,$array_diagnosa_bundle) : $total_array_bundle;
                    $total_array_bundle = !empty($array_observation) ? array_merge($total_array_bundle,$array_observation) : $total_array_bundle;
                    $total_array_bundle = !empty($array_procedure) ? array_merge($total_array_bundle,$array_procedure) : $total_array_bundle;
                    $total_array_bundle = !empty($array_composition) ? array_merge($total_array_bundle,$array_composition) : $total_array_bundle;
                    $total_array_bundle = !empty($array_medication) ? array_merge($total_array_bundle,$array_medication) : $total_array_bundle;

                    $array_bundle = array(
                        "resourceType" => "Bundle",
                        "type" => "transaction",
                        "entry" => $total_array_bundle
                    );

                    // echo '<pre>';
                    // echo json_encode($array_bundle, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
                    // echo '</pre>';exit;
                    $ret = fhirBundle($array_bundle);
                    if (!empty($ret['data']->entry)) {
                        $last_encounter = '';
                        $index_condition_lokal = $index_procedure_lokal = $index_obat_lokal = 0;
                        foreach ($ret['data']->entry as $dekey => $deval) {
                            if (!empty($deval->response) && $deval->response->resourceType == "Encounter") {
                                $last_encounter = $deval->response->resourceID;
                                $this->fhir_model->saveEncounterID(array('id'=>$deval->response->resourceID,'tkpas'=>$kval->TKPAS_ID));
                            }
                            if (!empty($deval->response) && $deval->response->resourceType == "Condition") {
                                $param = array(
                                    "encounter" => $last_encounter,
                                    "id" => $deval->response->resourceID,
                                    "resource" => "condition",
                                    "table" => "TRANS_MR_DIAGNOSA",
                                    "id_table" => $id_diagnosa_lokal[$index_condition_lokal],
                                );
                                $this->fhir_model->saveTransIHS($param);
                                $index_condition_lokal++;
                            }
                            if (!empty($deval->response) && $deval->response->resourceType == "Observation") {
                                $param = array(
                                    "encounter" => $last_encounter,
                                    "id" => $deval->response->resourceID,
                                    "resource" => "observation",
                                    "table" => "TRANS_MR_PEMERIKSAAN_AWAL",
                                    "id_table" => $kval->ID_PEMERIKSAAN_AWAL,
                                );
                                $this->fhir_model->saveTransIHS($param);
                            }
                            if (!empty($deval->response) && $deval->response->resourceType == "Procedure") {
                                $param = array(
                                    "encounter" => $last_encounter,
                                    "id" => $deval->response->resourceID,
                                    "resource" => "procedure",
                                    "table" => "TRANS_MR_CODING_TIND",
                                    "id_table" => $id_prosedur_lokal[$index_procedure_lokal],
                                );
                                $this->fhir_model->saveTransIHS($param);
                                $index_procedure_lokal++;
                            }
                            if (!empty($deval->response) && $deval->response->resourceType == "Composition") {
                                $param = array(
                                    "encounter" => $last_encounter,
                                    "id" => $deval->response->resourceID,
                                    "resource" => "composition",
                                    "table" => "TRANS_ISIAN_PASIEN",
                                    "id_table" => $kval->ID_DIET,
                                );
                                $this->fhir_model->saveTransIHS($param);
                            }
                            if (!empty($deval->response) && $deval->response->resourceType == "Medication") {
                                $param = array(
                                    "encounter" => $last_encounter,
                                    "id" => $deval->response->resourceID,
                                    "resource" => "medication",
                                    "table" => "TRANS_PENJUALAN_BRG_MEDIS",
                                    "id_table" => $id_obat_lokal[$index_obat_lokal],
                                );
                                $this->fhir_model->saveTransIHS($param);
                            }
                            if (!empty($deval->response) && $deval->response->resourceType == "MedicationRequest") {
                                $param = array(
                                    "encounter" => $last_encounter,
                                    "id" => $deval->response->resourceID,
                                    "resource" => "medication",
                                    "table" => "TRANS_PENJUALAN_BRG_MEDIS",
                                    "id_table" => $id_obat_lokal[$index_obat_lokal],
                                );
                                $this->fhir_model->saveTransIHS($param);
                            }
                            if (!empty($deval->response) && $deval->response->resourceType == "MedicationDispense") {
                                $param = array(
                                    "encounter" => $last_encounter,
                                    "id" => $deval->response->resourceID,
                                    "resource" => "medication",
                                    "table" => "TRANS_PENJUALAN_BRG_MEDIS",
                                    "id_table" => $id_obat_lokal[$index_obat_lokal],
                                );
                                $this->fhir_model->saveTransIHS($param);
                                $index_obat_lokal++;
                            }
                        }
                    }
                } else {
                    $ret['msg'] = empty($id_pasien_ihs) ? "ID IHS Patient NIK ".$kval->MPAS_NOIDENT." tidak ditemukan" : '';
                    $ret['msg'] .= empty($id_practitioner_ihs) ? "ID IHS Practitioner NIK ".$kval->MPG_NOKTP." tidak ditemukan" : '';
                }
            }
        }
        if ($return == 'json') {
            echo json_encode($ret);
        } else {
            return $ret;
        }
    }

    public function send_bundle_lab($tkpas_id_utama='',$tkpas_id='')
    {
        $ret = array (
            'status' => 0,
            'msg' => '',
            'data' => array(),
        );

        $kunjungan = $this->fhir_model->getKunjungan(array('tkpas_id'=>$tkpas_id_utama,'include_sent'=>1));
        // echo '<pre>';
        // print_r($kunjungan);
        // echo '</pre>';
        $id_organization = WS_FHIR_ORGANIZATION_ID;

        if (!empty($kunjungan)) {
            foreach ($kunjungan as $kkey => $kval) {
                $nama_pasien = $kval->MPAS_NAMA;
                $date = $kval->TGL_REGISTRASI_YMD;
                $identifier_encounter = $kval->TKPAS_ID;
                $nama_practitioner = $kval->NAMA_DOKTER;
                $period_start = $kval->TGL_REGISTRASI;
                $period_end = $kval->TGL_KELUAR;
                $id_location = $kval->MINS_ID_IHS;
                $nama_location = $kval->MINS_NAMA;
                $id_encounter_ihs = $kval->TKPAS_ID_IHS;

                if (empty($kval->MPG_ID_IHS) && !empty($kval->MPG_NOKTP)) {
                    $practitioner = fhirPractitionerByNIK(array("nik"=>$kval->MPG_NOKTP));
                    $id_practitioner_ihs = !empty($practitioner['data']->entry[0]->resource->id) ? $practitioner['data']->entry[0]->resource->id : '';
                    if (!empty($id_practitioner_ihs)) {
                        $this->fhir_model->savePractitionerID(array('id'=>$id_practitioner_ihs,'kode_pegawai'=>$kval->MPG_KODE));
                    } else {
                        $error_log[] = array('process'=>'gagal get dokter NIK '.$kval->MPG_NOKTP, 'return'=>$practitioner);
                    }
                } else {
                    $id_practitioner_ihs = $kval->MPG_ID_IHS;
                }

                if (empty($kval->MPAS_ID_IHS) && !empty($kval->MPAS_NOIDENT)) {
                    $pasien = fhirPasienByNIK(array("nik"=>$kval->MPAS_NOIDENT));
                    $id_pasien_ihs = !empty($pasien['data']->entry[0]->resource->id) ? $pasien['data']->entry[0]->resource->id : '';
                    if (!empty($id_pasien_ihs)) {
                        $this->fhir_model->savePasienID(array('id'=>$id_pasien_ihs,'norm'=>$kval->MPAS_NORM));
                    } else {
                        $error_log[] = array('process'=>'gagal get patient NIK '.$kval->MPAS_NOIDENT, 'return'=>$pasien);
                    }
                } else {
                    $id_pasien_ihs = $kval->MPAS_ID_IHS;
                }

                if (!empty($id_pasien_ihs) && !empty($id_practitioner_ihs)) {
                    $last_uuid = 100000000000;
                    $start_uuid = "39ada41c-dc1b-4a71-9c59-";
                    $uuid_encounter = "";
                    $uuid_lab_service_request = $start_uuid.$last_uuid;

                    $lab = $this->fhir_model->getLaboratoryData(array('tkpas'=>$tkpas_id));//print_r($lab);exit;
                    $array_service_request = $array_id_diagnostic_report_local = $array_specimen = $array_observation = $array_observation_bundle = $array_diagnostic_report = $array_diagnostic_report_bundle = array();


                    if (empty($lab[0]->ID_IHS_ANALIS) && !empty($lab[0]->NIK_ANALIS)) {
                        $practitioner_analis = fhirPractitionerByNIK(array("nik"=>$lab[0]->NIK_ANALIS));
                        $id_practitioner_analis_ihs = !empty($practitioner_analis['data']->entry[0]->resource->id) ? $practitioner_analis['data']->entry[0]->resource->id : '';
                        if (!empty($id_practitioner_analis_ihs)) {
                            $this->fhir_model->savePractitionerID(array('id'=>$id_practitioner_analis_ihs,'kode_pegawai'=>$lab[0]->KODE_PEGAWAI_ANALIS));
                        } else {
                            $error_log[] = array('process'=>'gagal get practitinoner analis NIK '.$lab[0]->NIK_ANALIS, 'return'=>$practitioner_analis);
                        }
                    } else if (empty($lab[0]->ID_IHS_ANALIS) && empty($lab[0]->NIK_ANALIS)) {
                        $id_practitioner_analis_ihs = "10014281141"; //"ARY ESTININGSIH";
                    } else {
                        $id_practitioner_analis_ihs = $lab[0]->ID_IHS_ANALIS;
                    }

                    if (empty($lab[0]->ID_IHS_DOKTER) && !empty($lab[0]->NIK_DOKTER)) {
                        $practitioner_dokter = fhirPractitionerByNIK(array("nik"=>$lab[0]->NIK_DOKTER));
                        $id_practitioner_dokter_ihs = !empty($practitioner_dokter['data']->entry[0]->resource->id) ? $practitioner_dokter['data']->entry[0]->resource->id : '';
                        if (!empty($id_practitioner_dokter_ihs)) {
                            $this->fhir_model->savePractitionerID(array('id'=>$id_practitioner_dokter_ihs,'kode_pegawai'=>$lab[0]->KODE_PEGAWAI_DOKTER));
                        } else {
                            $error_log[] = array('process'=>'gagal get practitinoner dokter NIK '.$lab[0]->NIK_DOKTER, 'return'=>$practitioner_dokter);
                        }
                    } else {
                        $id_practitioner_dokter_ihs = $lab[0]->ID_IHS_DOKTER;
                    }

                    if (empty($lab[0]->ID_ENCOUNTER) && !empty($lab[0]->TKPAS_ID_ENCOUNTER)) {
                        $encounter = $this->send_bundle($lab[0]->TKPAS_ID_ENCOUNTER,'array');

                        if (!empty($encounter['data']->entry)) {
                            foreach ($encounter['data']->entry as $dekey => $deval) {
                                if (!empty($deval->response) && $deval->response->resourceType == "Encounter") {
                                    $id_encounter_ihs = $deval->response->resourceID;
                                }
                            }
                        } else {
                            $error_log[] = array('process'=>'gagal create encounter '.$lab[0]->TKPAS_ID_ENCOUNTER, 'return'=>$encounter);
                        }
                    } else {
                        $id_encounter_ihs = $lab[0]->ID_ENCOUNTER;
                    }

                    $param_service_request = array(
                        'uuid_lab_service_request' => $uuid_lab_service_request,
                        'uuid_encounter' => $id_encounter_ihs,
                        'id_organization' => $id_organization,
                        'id_permintaan_lokal' => $lab[0]->ID_PERMINTAAN,
                        'kode_loinc_permintaan' => $lab[0]->MPLOINC_KODE_LOINC,
                        'text_loinc_permintaan' => $lab[0]->MPLOINC_NAMA_LOINC,
                        'id_pasien' => $id_pasien_ihs,
                        'tgl_permintaan' => $lab[0]->TGL_ORDER,
                        'tgl_validasi_permintaan' => $lab[0]->TGL_VERIF_DOKTER,
                        'id_practitioner_peminta' => $id_practitioner_dokter_ihs,
                        'nama_practitioner_peminta' => $lab[0]->NAMA_DOKTER,
                        'id_practitioner_pelaksana' => $id_practitioner_analis_ihs,
                        'nama_practitioner_pelaksana' => $lab[0]->NAMA_ANALIS,
                        'text_alasan_permintaan' => '',
                    );
                    $array_service_request[] = $this->generate_array_lab_service_request($param_service_request);

                    $last_uuid++;
                    $uuid_lab_specimen = $start_uuid.$last_uuid;

                    $param_specimen = array(
                        'uuid_lab_specimen' => $uuid_lab_specimen,
                        'uuid_service_request' => $uuid_lab_service_request,
                        'id_organization' => $id_organization,
                        'id_specimen_local' => $lab[0]->SAMPLE_ID . '_' . $lab[0]->DTHLIS_KODE_SAMPEL_FHIR,
                        'kode_snomed_specimen' => $lab[0]->DTHLIS_KODE_SAMPEL_FHIR,
                        'text_snomed_specimen' => $lab[0]->DTHLIS_NAMA_SAMPEL_FHIR,
                        'kode_snomed_collection_method' => $lab[0]->DTHLIS_KODE_MTD_AMBIL_SAMPLE,
                        'text_snomed_collection_method' => $lab[0]->DTHLIS_NAMA_MTD_AMBIL_SAMPLE,
                        'id_pasien' => $id_pasien_ihs,
                        'nama_pasien' => $nama_pasien,
                        'tgl_diterima' => $lab[0]->TGL_SAMPLE_DITERIMA,
                    );
                    $array_specimen[] = $this->generate_array_lab_specimen($param_specimen);

                    foreach ($lab as $lkey => $lval) {
                        $last_uuid++;
                        $uuid_lab_observation = $start_uuid.$last_uuid;

                        $param_observation = array(
                            'uuid_lab_observation' => $uuid_lab_observation,
                            'uuid_encounter' => $id_encounter_ihs,
                            'uuid_specimen' => $uuid_lab_specimen,
                            'uuid_service_request' => $uuid_lab_service_request,
                            'id_organization' => $id_organization,
                            'id_observasi_lokal' => 'O_'.$lab[0]->SAMPLE_ID . '_' . $lval->DTHLIS_KODE_LOINC_KOMPONEN,
                            'kode_loinc_permintaan' => $lval->DTHLIS_KODE_LOINC_KOMPONEN,
                            'text_loinc_permintaan' => $lval->DTHLIS_NAMA_LOINC_KOMPONEN,
                            'id_pasien' => $id_pasien_ihs,
                            'tgl_berlaku_sampai' => $lval->TGL_BERLAKU_SAMPAI,
                            'tgl_observasi' => $lval->TGL_VERIF_ANALIS,
                            'id_practitioner_pelaksana' => $id_practitioner_analis_ihs,
                            'valueQuantity' => json_decode('{'.$lval->VALUEQUANTITY.'}'),
                            'referenceRange' => json_decode('{'.$lval->REFERENCERANGE.'}'),
                            'interpretation' => json_decode('{'.$lval->INTERPRETATION.'}'),
                        );
                        $array_observation_bundle[] = $this->generate_array_lab_observation($param_observation);

                        $last_uuid++;
                        $uuid_lab_diagnostic_report = $start_uuid.$last_uuid;
                        
                        $param_diagnostic_report = array(
                            'uuid_diagnostic_report' => $uuid_lab_diagnostic_report,
                            'uuid_encounter' => $id_encounter_ihs,
                            'uuid_observasi' => $uuid_lab_observation,
                            'uuid_specimen' => $uuid_lab_specimen,
                            'uuid_service_request' => $uuid_lab_service_request,
                            'id_organization' => $id_organization,
                            'id_diagnostic_report_lokal' => 'D_'.$lab[0]->SAMPLE_ID . '_' . $lval->DTHLIS_KODE_LOINC_KOMPONEN,
                            'kode_loinc_kategori' => $lval->DTHLIS_KODE_SUBLAB_FHIR,
                            'text_loinc_kategori' => $lval->DTHLIS_NAMA_SUBLAB_FHIR,
                            'kode_loinc_hasil' => $lval->MPLOINC_KODE_LOINC,
                            'text_loinc_hasil' => $lval->MPLOINC_NAMA_LOINC,
                            'id_pasien' => $id_pasien_ihs,
                            'tgl_berlaku_sampai' => $lval->TGL_BERLAKU_SAMPAI,
                            'tgl_hasil' => $lval->TGL_VERIF_ANALIS,
                            'id_practitioner_pelaksana' => $id_practitioner_analis_ihs,
                            'conclusion' => '',
                            'interpretation' => json_decode('{'.$lval->INTERPRETATION.'}'),
                        );
                        $array_diagnostic_report_bundle[] = $this->generate_array_lab_diagnostic_report($param_diagnostic_report);
                        $array_id_diagnostic_report_local[] = $lval->DTHLIS_ID;
                    }

                    $array_bundle = array(
                        "resourceType" => "Bundle",
                        "type" => "transaction",
                        "entry" => array_merge($array_service_request,$array_specimen,$array_observation_bundle,$array_diagnostic_report_bundle)
                    );

                    // echo '<pre>';
                    // echo json_encode($array_bundle, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
                    // echo '</pre>';exit;
                    $ret = fhirBundle($array_bundle); 
                    if (!empty($ret['data']->entry)) {
                        $i = 0;
                        foreach ($ret['data']->entry as $dekey => $deval) {
                            if (!empty($deval->response) && $deval->response->resourceType == "DiagnosticReport") {
                                $this->fhir_model->saveDiagnosticReportID(array('id'=>$deval->response->resourceID,'dthl_id'=>$array_id_diagnostic_report_local[$i]));
                                $i++;
                            }
                        }
                    } else {
                        $error_log[] = array('process'=>'gagal send bundle lab', 'return'=>$ret);
                    }
                }
            }
        }
        
         
        $ret['id_encounter'] = !empty($id_encounter_ihs) ? $id_encounter_ihs : '';
        $ret['log'] = $error_log;
        if (!empty($error_log)) {
            $ret['status'] = 0;
            $message = array();
            foreach ($error_log as $ekey => $eval) {
                $message[] = $eval['process'];
            }
            $ret['msg'] = implode("<br>", $message);
        }
        // // // pr($ret);
        echo json_encode($ret, JSON_UNESCAPED_SLASHES);
    }

    public function generate_array_observation($param=array())
    {
        $array = array(
            "fullUrl" => "urn:uuid:".$param['uuid_observation'],
            "resource" => array(
                "resourceType" => "Observation",
                "status" => "final",
                "category" => array(
                    array(
                        "coding" => array(
                            array(
                                "system" => "http://terminology.hl7.org/CodeSystem/observation-category",
                                "code" => "vital-signs",
                                "display" => "Vital Signs"
                            )
                        )
                    )
                ),
                "code" => array(
                    "coding" => array(
                        array(
                            "system" => "http://loinc.org",
                            "code" => $param['kode_loinc'],
                            "display" => $param['nama_loinc']
                        )
                    )
                ),
                "subject" => array(
                    "reference" => "Patient/".$param['id_pasien'],
                ),
                "encounter" => array(
                    "reference" => "urn:uuid:".$param['uuid_encounter'],
                    "display" => $param['keterangan']
                ),
                "effectiveDateTime" => $param['tgl_observasi'],
                "valueQuantity" => array(
                    "value" => $param['value'],
                    "unit" => $param['nama_unit'],
                    "system" => "http://unitsofmeasure.org",
                    "code" => $param['kode_unit'],
                )
            ),
            "request" => array(
                "method" => "POST",
                "url" => "Observation"
            )
        );
        return $array;
    }

    public function generate_array_medication($param=array())
    {
        $array = array(
            "fullUrl" => "urn:uuid:".$param['uuid_medication'],
            "resource" => array(
                "resourceType" => "Medication",
                "meta" => array(
                    "profile" => array(
                        "https://fhir.kemkes.go.id/r4/StructureDefinition/Medication"
                    )
                ),
                "identifier" => array(
                    array(
                        "system" => "http://sys-ids.kemkes.go.id/medication/".$param['id_organization'],
                        "use" => "official",
                        "value" => $param['id_resep']
                    )
                ),
                "code" => array(
                    "coding" => array(
                        array(
                            "system" => "http://sys-ids.kemkes.go.id/kfa",
                            "code" => $param['kode_obat'],
                            "display" => $param['display_obat']
                        )
                    )
                ),
                "status" => "active",
                // "manufacturer" => array(
                //     "reference" => "Organization/900001"
                // ),
                "form" => array(
                    "coding" => array(
                        array(
                            "system" => "http://terminology.kemkes.go.id/CodeSystem/medication-form",
                            "code" => "BS066",
                            "display" => "Tablet"
                        )
                    )
                ),
                "extension" => array(
                    array(
                        "url" => "https://fhir.kemkes.go.id/r4/StructureDefinition/MedicationType",
                        "valueCodeableConcept" => array(
                            "coding" => array(
                                array(
                                    "system" => "http://terminology.kemkes.go.id/CodeSystem/medication-type",
                                    "code" => "NC",
                                    "display" => "Non-compound"
                                )
                            )
                        )
                    )
                )
            ),
            "request" => array(
                "method" => "POST",
                "url" => "Medication"
            )
        );
        return $array;
    }

    public function generate_array_medication_dispense($param=array())
    {
        $array = array(
            "fullUrl" => "urn:uuid:".$param['uuid_medication'],
            "resource" => array(
                "resourceType" => "Medication",
                "meta" => array(
                    "profile" => array(
                        "https://fhir.kemkes.go.id/r4/StructureDefinition/Medication"
                    )
                ),
                "identifier" => array(
                    array(
                        "system" => "http://sys-ids.kemkes.go.id/medication/".$param['id_organization'],
                        "use" => "official",
                        "value" => $param['id_resep']
                    )
                ),
                "code" => array(
                    "coding" => array(
                        array(
                            "system" => "http://sys-ids.kemkes.go.id/kfa",
                            "code" => $param['kode_obat'],
                            "display" => $param['display_obat']
                        )
                    )
                ),
                "status" => "active",
                // "manufacturer" => array(
                //     "reference" => "Organization/900001"
                // ),
                "form" => array(
                    "coding" => array(
                        array(
                            "system" => "http://terminology.kemkes.go.id/CodeSystem/medication-form",
                            "code" => "BS066",
                            "display" => "Tablet"
                        )
                    )
                ),
                "batch" => array(
                    "lotNumber" => $param['lot_number'],
                    "expirationDate" => $param['exp_date']
                ),
                "extension" => array(
                    array(
                        "url" => "https://fhir.kemkes.go.id/r4/StructureDefinition/MedicationType",
                        "valueCodeableConcept" => array(
                            "coding" => array(
                                array(
                                    "system" => "http://terminology.kemkes.go.id/CodeSystem/medication-type",
                                    "code" => "NC",
                                    "display" => "Non-compound"
                                )
                            )
                        )
                    )
                )
            ),
            "request" => array(
                "method" => "POST",
                "url" => "Medication"
            )
        );
        return $array;
    }

    public function generate_array_medication_request($param=array())
    {
        $array = array(
            "fullUrl" => "urn:uuid:".$param['uuid_medication_request'],
            "resource" => array(
                "resourceType" => "MedicationRequest",
                "identifier" => array(
                    array(
                        "system" => "http://sys-ids.kemkes.go.id/prescription/".$param['id_organization'],
                        "use" => "official",
                        "value" => $param['id_resep']
                    ),
                    array(
                        "system" => "http://sys-ids.kemkes.go.id/prescription-item/".$param['id_organization'],
                        "use" => "official",
                        "value" => $param['id_resep'] . "-" . $param['item_resep']
                    )
                ),
                "status" => "completed",
                "intent" => "order",
                "category" => array(
                    array(
                        "coding" => array(
                            array(
                                "system" => "http://terminology.hl7.org/CodeSystem/medicationrequest-category",
                                "code" => "outpatient",
                                "display" => "Outpatient"
                            )
                        )
                    )
                ),
                "priority" => "routine",
                "medicationReference" => array(
                    "reference" => "urn:uuid:".$param['uuid_medication'],
                    "display" => $param['display_obat']
                ),
                "subject" => array(
                    "reference" => "Patient/".$param['id_pasien'],
                    "display" => $param['nama_pasien']
                ),
                "encounter" => array(
                    "reference" => "urn:uuid:".$param['uuid_encounter']
                ),
                "authoredOn" => $param['tgl_diberikan_resep'],
                "requester" => array(
                    "reference" => "Practitioner/".$param['id_practitioner'],
                    "display" => $param['nama_practitioner']
                ),
                "reasonCode" => array(
                    array(
                        "coding" => array(
                            array(
                                "system" => "http://hl7.org/fhir/sid/icd-10",
                                "code" => $param['icd10'],
                                "display" => $param['icd10_desc'],
                            )
                        )
                    )
                ),
                "courseOfTherapyType" => array(
                    "coding" => array(
                        array(
                            "system" => "http://terminology.hl7.org/CodeSystem/medicationrequest-course-of-therapy",
                            "code" => "continuous",
                            "display" => "Continuing long term therapy"
                        )
                    )
                ),
                "dosageInstruction" => array(
                    array(
                        "sequence" => 1,
                        "text" => $param['dosage_instruction'],
                        "additionalInstruction" => array(
                            array(
                                "text" => $param['additional_instruction']
                            )
                        ),
                        "patientInstruction" => $param['patient_instruction'],
                        "timing" => array(
                            "repeat" => array(
                                "frequency" => intval($param['frequency']),
                                "period" => intval($param['period']),
                                "periodUnit" => $param['period_unit']
                            )
                        ),
                        "route" => array(
                            "coding" => array(
                                array(
                                    "system" => "http://www.whocc.no/atc",
                                    "code" => $param['route_code'],
                                    "display" => $param['route_display']
                                )
                            )
                        ),
                        "doseAndRate" => array(
                            array(
                                "type" => array(
                                    "coding" => array(
                                        array(
                                            "system" => "http://terminology.hl7.org/CodeSystem/dose-rate-type",
                                            "code" => "ordered",
                                            "display" => "Ordered"
                                        )
                                    )
                                ),
                                "doseQuantity" => array(
                                    "value" => intval($param['dose_quantity']),
                                    "unit" => $param['quantity_unit'],
                                    "system" => "http://terminology.hl7.org/CodeSystem/v3-orderableDrugForm",
                                    "code" => $param['quantity_code']
                                )
                            )
                        )
                    )
                ),
                "dispenseRequest" => array(
                    "dispenseInterval" => array(
                        "value" => 1,
                        "unit" => "days",
                        "system" => "http://unitsofmeasure.org",
                        "code" => "d"
                    ),
                    "validityPeriod" => array(
                        "start" => $param['tgl_diberikan_resep'],
                        "end" => $param['tgl_resep_diperkirakan_habis']
                    ),
                    "numberOfRepeatsAllowed" => 0,
                    "quantity" => array(
                        "value" => intval($param['jumlah_obat']),
                        "unit" => $param['quantity_unit'],
                        "system" => "http://terminology.hl7.org/CodeSystem/v3-orderableDrugForm",
                        "code" => $param['quantity_code']
                    ),
                    "expectedSupplyDuration" => array(
                        "value" => intval($param['jumlah_hari_pemberian']),
                        "unit" => "days",
                        "system" => "http://unitsofmeasure.org",
                        "code" => "d"
                    ),
                    "performer" => array(
                        "reference" => "Organization/".$param['id_organization']
                    )
                )
            ),
            "request" => array(
                "method" => "POST",
                "url" => "MedicationRequest"
            )
        );
        
        return $array;
    }

    public function generate_array_medication_dispense_request($param=array())
    {
        $array = array(
            "fullUrl" => "urn:uuid:".$param['uuid_medication_dispense_request'],
            "resource" => array(
                "resourceType" => "MedicationDispense",
                "identifier" => array(
                    array(
                        "system" => "http://sys-ids.kemkes.go.id/prescription/".$param['id_organization'],
                        "use" => "official",
                        "value" => $param['id_resep']
                    ),
                    array(
                        "system" => "http://sys-ids.kemkes.go.id/prescription-item/".$param['id_organization'],
                        "use" => "official",
                        "value" => $param['id_resep'] . "-" . $param['item_resep']
                    )
                ),
                "status" => "completed",
                "category" => array(
                    "coding" => array(
                        array(
                            "system" => "http://terminology.hl7.org/fhir/CodeSystem/medicationdispense-category",
                            "code" => "outpatient",
                            "display" => "Outpatient"
                        )
                    )
                ),
                "medicationReference" => array(
                    "reference" => "urn:uuid:".$param['uuid_medication_dispense'],
                    "display" => $param['display_obat']
                ),
                "subject" => array(
                    "reference" => "Patient/".$param['id_pasien'],
                    "display" => $param['nama_pasien']
                ),
                "context" => array(
                    "reference" => "urn:uuid:".$param['uuid_encounter']
                ),
                "performer" => array(
                    array(
                        "actor" => array(
                            "reference" => "Practitioner/".$param['id_practitioner'],
                            "display" => $param['nama_practitioner']
                        )
                    )
                ),
                "location" => array(
                    "reference" => "Location/ca371baf-6354-41a6-861e-55fbf31f2802",
                    "display" => "Apotek Rawat Jalan"
                ),
                "authorizingPrescription" => array(
                    array(
                        "reference" => "urn:uuid:".$param['uuid_medication_request']
                    )
                ),
                "quantity" => array(
                    "system" => "http://terminology.hl7.org/CodeSystem/v3-orderableDrugForm",
                    "code" => $param['quantity_code'],
                    "value" => intval($param['jumlah_obat'])
                ),
                "daysSupply" => array(
                    "value" => intval($param['jumlah_hari_pemberian']),
                    "unit" => "Day",
                    "system" => "http://unitsofmeasure.org",
                    "code" => "d"
                ),
                "whenPrepared" => $param['tgl_diberikan_resep']."T10:20:00Z",
                "whenHandedOver" => $param['tgl_diberikan_resep']."T11:20:00Z",
                "dosageInstruction" => array(
                    array(
                        "sequence" => 1,
                        "text" => $param['dosage_instruction'],
                        "timing" => array(
                            "repeat" => array(
                                "frequency" => intval($param['frequency']),
                                "period" => intval($param['period']),
                                "periodUnit" => $param['period_unit']
                            )
                        ),
                        "doseAndRate" => array(
                            array(
                                "type" => array(
                                    "coding" => array(
                                        array(
                                            "system" => "http://terminology.hl7.org/CodeSystem/dose-rate-type",
                                            "code" => "ordered",
                                            "display" => "Ordered"
                                        )
                                    )
                                ),
                                "doseQuantity" => array(
                                    "value" => intval($param['dose_quantity']),
                                    "unit" => $param['quantity_unit'],
                                    "system" => "http://terminology.hl7.org/CodeSystem/v3-orderableDrugForm",
                                    "code" => $param['quantity_code']
                                )
                            )
                        )
                    )
                )
            ),
            "request" => array(
                "method" => "POST",
                "url" => "MedicationDispense"
            )
        );

        return $array;
    }

    public function generate_array_lab_service_request($param=array())
    {
        $array = array(
            "fullUrl"=> "urn:uuid:".$param['uuid_lab_service_request'],
            "resource"=>array(
                "resourceType"=> "ServiceRequest",
                "identifier"=> array(
                    array(
                        "system"=> "http://sys-ids.kemkes.go.id/servicerequest/".$param['id_organization'],
                        "value"=> $param['id_permintaan_lokal']
                    )
                ),
                "status"=> "active",
                "intent"=> "original-order",
                "priority"=> "routine",
                "code"=> array(
                    "coding"=> array(
                        array(
                            "system"=> "http://loinc.org",
                            "code"=> $param['kode_loinc_permintaan'],
                            "display"=> $param['text_loinc_permintaan']
                        )
                    ),
                    "text"=> "Free T4"
                ),
                "subject"=> array(
                    "reference"=> "Patient/".$param['id_pasien']
                ),
                "encounter"=> array(
                    "reference"=> "Encounter/".$param['uuid_encounter'],
                    "display"=> "Permintaan Pemeriksaan Free T4"
                ),
                "occurrenceDateTime"=> $param['tgl_permintaan'],
                "authoredOn"=> $param['tgl_validasi_permintaan'],
                "requester"=> array(
                    "reference"=> "Practitioner/".$param['id_practitioner_peminta'],
                    "display"=> $param['nama_practitioner_peminta']
                ),
                // "performer"=> array(
                //     array(
                //         "reference"=> "Practitioner/".$param['id_practitioner_pelaksana'],
                //         "display"=> $param['nama_practitioner_pelaksana']
                //     )
                // ),
                "reasonCode"=> array(
                    array(
                        "text"=> $param['text_alasan_permintaan']
                    )
                )
            ),
            "request"=> array(
                "method"=> "POST",
                "url"=> "ServiceRequest"
            )
        );

        return $array;
    }

    public function generate_array_lab_specimen($param=array())
    {
        $array = array(
            "fullUrl"=> "urn:uuid:".$param['uuid_lab_specimen'],
            "resource"=>array(
                "resourceType"=> "Specimen",
                "identifier"=> array(
                    array(
                        "system"=> "http://sys-ids.kemkes.go.id/specimen/".$param['id_organization'],
                        "value"=> $param['id_specimen_local'],
                        "assigner"=> array(
                            "reference"=> "Organization/".$param['id_organization']
                        )
                    )
                ),
                "status"=> "available",
                "type"=> array(
                    "coding"=> array(
                        array(
                            "system"=> "http://snomed.info/sct",
                            "code"=> $param['kode_snomed_specimen'],
                            "display"=> $param['text_snomed_specimen']
                        )
                    )
                ),
                "collection"=> array(
                    "method"=> array(
                        "coding"=> array(
                            array(
                                "system"=> "http://snomed.info/sct",
                                "code"=> $param['kode_snomed_collection_method'],
                                "display"=> $param['text_snomed_collection_method']
                            )
                        )
                    ),
                    "collectedDateTime"=> $param['tgl_diterima'] // "2022-10-21T08:15:00+07:00"
                ),
                "subject"=> array(
                    "reference"=> "Patient/".$param['id_pasien'],
                    "display"=> $param['nama_pasien']
                ),
                "request"=> array(
                    array(
                        "reference"=> "ServiceRequest/".$param['uuid_service_request']
                    )
                ),
                "receivedTime"=> $param['tgl_diterima']
            ),
            "request"=> array(
                "method"=> "POST",
                "url"=> "Specimen"
            )
        );

        return $array;
    }

    public function generate_array_lab_observation($param=array())
    {
        $resource = array(
            "resourceType"=> "Observation",
            "identifier"=> array(
                array(
                    "system"=> "http://sys-ids.kemkes.go.id/observation/".$param['id_organization'],
                    "value"=> $param['id_observasi_lokal']
                )
            ),
            "status"=> "final",
            "category"=> array(
                array(
                    "coding"=> array(
                        array(
                            "system"=> "http://terminology.hl7.org/CodeSystem/observation-category",
                            "code"=> "laboratory",
                            "display"=> "Laboratory"
                        )
                    )
                )
            ),
            "code"=> array(
                "coding"=> array(
                    array(
                        "system"=> "http://loinc.org",
                        "code"=> $param['kode_loinc_permintaan'],
                        "display"=> $param['text_loinc_permintaan']
                    )
                )
            ),
            "subject"=> array(
                "reference"=> "Patient/".$param['id_pasien']
            ),
            "encounter"=> array(
                "reference"=> "Encounter/".$param['uuid_encounter']
            ),
            "effectiveDateTime"=> $param['tgl_berlaku_sampai'],
            "issued"=> $param['tgl_observasi'],
            "performer"=> array(
                array(
                    "reference"=> "Practitioner/".$param['id_practitioner_pelaksana']
                ),
                array(
                    "reference"=> "Organization/".$param['id_organization']
                )
            ),
            "specimen"=> array(
                "reference"=> "Specimen/".$param['uuid_specimen']
            ),
            "basedOn"=> array(
                array(
                    "reference"=> "ServiceRequest/".$param['uuid_service_request']
                )
            ),
            // "valueQuantity"=> array(
            //     "value"=> $param['nilai'],
            //     "unit"=> $param['unit'],
            //     "system"=> "http://unitsofmeasure.org",
            //     "code"=> $param['unit']
            // ),
            // "interpretation"=> array(
            //     array(
            //         "coding"=> array(
            //             array(
            //                 "system"=> "http://terminology.hl7.org/CodeSystem/v3-ObservationInterpretation",
            //                 "code"=> $param['kode_interpretasi'],
            //                 "display"=> $param['text_interpretasi']
            //             )
            //         )
            //     )
            // ),
            // "referenceRange"=> array(
            //     array(
            //         "low"=> array(
            //             "value"=> $param['nilai_low'],
            //             "unit"=> $param['unit'],
            //             "system"=> "http://unitsofmeasure.org",
            //             "code"=> $param['unit']
            //         ),
            //         "high"=> array(
            //             "value"=> $param['nilai_high'],
            //             "unit"=> $param['unit'],
            //             "system"=> "http://unitsofmeasure.org",
            //             "code"=> $param['unit']
            //         )
            //     )
            // )
        );

        $resource['valueQuantity'] = $param['valueQuantity']->valueQuantity;
        $resource['referenceRange'] = $param['referenceRange']->referenceRange;
        $resource['interpretation'] = $param['interpretation']->interpretation;

        $array = array(
            "fullUrl"=> "urn:uuid:".$param['uuid_lab_observation'],
            "resource"=> $resource,
            "request"=> array(
                "method"=> "POST",
                "url"=> "Observation"
            )
        );

        return $array;
    }

    public function generate_array_lab_diagnostic_report($param=array())
    {
        $resource = array(
            "resourceType"=> "DiagnosticReport",
            "identifier"=> array(
                array(
                    "system"=> "http://sys-ids.kemkes.go.id/diagnostic/".$param['id_organization']."/lab",
                    "use"=> "official",
                    "value"=> $param['id_diagnostic_report_lokal']
                )
            ),
            "status"=> "final",
            "category"=> array(
                array(
                    "coding"=> array(
                        array(
                            "system"=> "http://terminology.hl7.org/CodeSystem/v2-0074",
                            "code"=> $param['kode_loinc_kategori'],
                            "display"=> $param['text_loinc_kategori']
                        )
                    )
                )
            ),
            "code"=> array(
                "coding"=> array(
                    array(
                        "system"=> "http://loinc.org",
                        "code"=> $param['kode_loinc_hasil'],
                        "display"=> $param['text_loinc_hasil']
                    )
                )
            ),
            "subject"=> array(
                "reference"=> "Patient/".$param['id_pasien']
            ),
            "encounter"=> array(
                "reference"=> "Encounter/".$param['uuid_encounter']
            ),
            "effectiveDateTime"=> $param['tgl_berlaku_sampai'],
            "issued"=> $param['tgl_hasil'],
            "performer"=> array(
                array(
                    "reference"=> "Practitioner/".$param['id_practitioner_pelaksana']
                ),
                array(
                    "reference"=> "Organization/".$param['id_organization']
                )
            ),
            "result"=> array(
                array(
                    "reference"=> "Observation/".$param['uuid_observasi']
                )
            ),
            "specimen"=> array(
                array(
                    "reference"=> "Specimen/".$param['uuid_specimen']
                )
            ),
            "basedOn"=> array(
                array(
                    "reference"=> "ServiceRequest/".$param['uuid_service_request']
                )
            ),
            // "conclusionCode"=> array(
            //     array(
            //         "coding"=> array(
            //             array(
            //                 "system"=> "http://terminology.hl7.org/CodeSystem/v3-ObservationInterpretation",
            //                 "code"=> $param['kode_conslusion'],
            //                 "display"=> $param['text_conslusion']
            //             )
            //         )
            //     )
            // )
        );
        if (empty($param['conclusion']) && !empty($param['interpretation'])) {
            $resource['conclusionCode'] = $param['interpretation']->interpretation;
            //$resource['conclusion'] = '[' . $param['interpretation']->coding->code . '] ' . $param['interpretation']->coding->display; //panel kuantitatif yang dicontohkan di postman tidak bisa dikirim ke server produksi
        }
        $array = array(
            "fullUrl"=> "urn:uuid:".$param['uuid_diagnostic_report'],
            "resource"=> $resource,
            "request"=> array(
                "method"=> "POST",
                "url"=> "DiagnosticReport"
            )
        );

        return $array;
    }

    public function create_organization()
    {exit;
        $res = array();
        // $res = $this->db->query("SELECT MU.MSU_KODE, MU.MSU_NAMA, MU.MSU_ID_IHS, MSU.MSU_ID_IHS AS MSU_IHS_PARENT FROM MST_UNIT MU
        //                 JOIN MST_UNIT MSU ON MSU.MSU_KODE = MU.MSU_PARENT AND MSU.MSU_ID_IHS IS NOT NULL
        //                 WHERE MU.MSU_KODE LIKE '0305%'
        //                 AND MU.MSU_ID_IHS IS NULL")->result();
        // $res = $this->db->query("SELECT MU.MSU_KODE, MU.MSU_NAMA, MU.MSU_ID_IHS, MSU.MSU_ID_IHS AS MSU_IHS_PARENT FROM MST_UNIT MU
        // JOIN MST_UNIT MSU ON MSU.MSU_KODE = MU.MSU_PARENT AND MSU.MSU_ID_IHS IS NOT NULL
        // WHERE MU.MSU_KODE IN ('031801',
        // '031802',
        // '0312',
        // '0312',
        // '0312',
        // '030617',
        // '031302',
        // '031301',
        // '032302',
        // '032303',
        // '0319',
        // '0320',
        // '0328')
        // AND MU.MSU_ID_IHS IS NULL")->result();
        if (!empty($res)) {
            foreach ($res as $rkey => $rval) {
                $array = array(
                    "resourceType"=>"Organization",
                    "active"=>true,
                    "identifier"=>array(
                        array(
                            "use"=>"official",
                            "system"=>"http://sys-ids.kemkes.go.id/organization/100025610",
                            "value"=>"O-".$rval->MSU_KODE
                        )
                    ),
                    "type"=>array(
                        array(
                            "coding"=>array(
                                array(
                                    "system"=>"http://terminology.hl7.org/CodeSystem/organization-type",
                                    "code"=>"dept",
                                    "display"=>"Hospital Department"
                                )
                            )
                        )
                    ),
                    "name"=>$rval->MSU_NAMA,
                    "telecom"=>array(
                        array(
                            "system"=>"phone",
                            "value"=>"+62 1500 705",
                            "use"=>"work"
                        ),
                        array(
                            "system"=>"email",
                            "value"=>"humas@sardjitohospital.co.id",
                            "use"=>"work"
                        ),
                        array(
                            "system"=>"url",
                            "value"=>"https://sardjito.co.id",
                            "use"=>"work"
                        )
                    ),
                    "address"=>array(
                        array(
                            "use"=>"work",
                            "type"=>"both",
                            "line"=>array(
                                "Jl. Kesehatan No. 1 Sekip Sinduadi"
                            ),
                            "city"=>"Kab. Sleman",
                            "postalCode"=>"55284",
                            "country"=>"ID",
                            "extension"=>array(
                                array(
                                    "url"=>"https://fhir.kemkes.go.id/r4/StructureDefinition/administrativeCode",
                                    "extension"=>array(
                                        array(
                                            "url"=>"province",
                                            "valueCode"=>"34"
                                        ),
                                        array(
                                            "url"=>"city",
                                            "valueCode"=>"3404"
                                        ),
                                        array(
                                            "url"=>"district",
                                            "valueCode"=>"3404060"
                                        ),
                                        array(
                                            "url"=>"village",
                                            "valueCode"=>"3404060005"
                                        )
                                    )
                                )
                            )
                        )
                    ),
                    "partOf"=>array(
                        "reference"=>"Organization/".$rval->MSU_IHS_PARENT
                    )
                );

                $organization = fhirCreateOrganization($array);
                $id_organization_ihs = !empty($organization['data']->id) ? $organization['data']->id : '';
                if (!empty($id_organization_ihs)) {
                    $this->db->set('MSU_ID_IHS',$id_organization_ihs)  ;
                    $this->db->where('MSU_KODE',$rval->MSU_KODE);
                    $this->db->update('MST_UNIT');
                }
                // echo '<pre>';
                // print_r($organization);
                // echo '</pre>';
                // exit;
            }
        }
    }

    public function create_location()
    {
        $res = $this->db->query("SELECT MINS_KODE, MINS_NAMA, MSU_ID_IHS, MUI.MINS_ID_IHS
                FROM MST_UNIT_INSTALASI MUI
                LEFT JOIN MST_UNIT MU ON MU.MSU_KODE = MUI.MINS_MSU_KODE 
                WHERE MINS_KODE LIKE '01%'
                AND MINS_LEVEL = 3 
                AND MINS_ISAKTIF = 1
                AND MU.MSU_PARENT LIKE '03%'
                AND MUI.MINS_ID_IHS IS NULL
                AND MU.MSU_ID_IHS IS NOT NULL
                ORDER BY MINS_KODE ASC")->result();

        if (!empty($res)) {
            foreach ($res as $rkey => $rval) {
                $array = array(
                            "resourceType"=>"Location",
                            "identifier"=>array(
                                array(
                                    "system"=>"http://sys-ids.kemkes.go.id/location/100025610",
                                    "value"=>"L-".$rval->MINS_KODE
                                )
                            ),
                            "status"=>"active",
                            "name"=>$rval->MINS_NAMA,
                            "description"=>$rval->MINS_NAMA,
                            "mode"=>"instance",
                            "telecom"=>array(
                                array(
                                    "system"=>"phone",
                                    "value"=>"+62 1500 705",
                                    "use"=>"work"
                                ),
                                array(
                                    "system"=>"email",
                                    "value"=>"humas@sardjitohospital.co.id",
                                    "use"=>"work"
                                ),
                                array(
                                    "system"=>"url",
                                    "value"=>"https://sardjito.co.id",
                                    "use"=>"work"
                                )
                            ),
                            "address"=>array(
                                "use"=>"work",
                                "line"=>array(
                                    "Jl. Kesehatan No. 1 Sekip Sinduadi"
                                ),
                                "city"=>"Kab. Sleman",
                                "postalCode"=>"55284",
                                "country"=>"ID",
                                "extension"=>array(
                                    array(
                                        "url"=>"https://fhir.kemkes.go.id/r4/StructureDefinition/administrativeCode",
                                        "extension"=>array(
                                            array(
                                                "url"=>"province",
                                                "valueCode"=>"34"
                                            ),
                                            array(
                                                "url"=>"city",
                                                "valueCode"=>"3404"
                                            ),
                                            array(
                                                "url"=>"district",
                                                "valueCode"=>"3404060"
                                            ),
                                            array(
                                                "url"=>"village",
                                                "valueCode"=>"3404060005"
                                            )
                                        )
                                    )
                                )
                            ),
                            "physicalType"=>array(
                                "coding"=>array(
                                    array(
                                        "system"=>"http://terminology.hl7.org/CodeSystem/location-physical-type",
                                        "code"=>"ro",
                                        "display"=>"Room"
                                    )
                                )
                            ),
                            "position"=>array(
                                "longitude"=>-7.767903356486012,
                                "latitude"=>110.37336449423955,
                                "altitude"=>0
                            ),
                            "managingOrganization"=>array(
                                "reference"=>"Organization/".$rval->MSU_ID_IHS
                            )
                        );
                $location = fhirCreateLocation($array);
                $id_location_ihs = !empty($location['data']->id) ? $location['data']->id : '';
                if (!empty($id_location_ihs)) {
                    $this->db->set('MINS_ID_IHS',$id_location_ihs);
                    $this->db->where('MINS_KODE',$rval->MINS_KODE);
                    $this->db->update('MST_UNIT_INSTALASI');
                }
            }
        }
    }

    public function put_location()
    {
        $res = $this->db->query("SELECT MINS_KODE, MINS_NAMA, MSU_ID_IHS, MUI.MINS_ID_IHS
                FROM MST_UNIT_INSTALASI MUI
                LEFT JOIN MST_UNIT MU ON MU.MSU_KODE = MUI.MINS_MSU_KODE 
                WHERE MINS_KODE LIKE '01%'
                AND MINS_LEVEL = 3 
                AND MINS_ISAKTIF = 1
                AND MU.MSU_PARENT LIKE '03%'
                --AND MUI.MINS_ID_IHS IS NULL
                AND MU.MSU_ID_IHS IS NOT NULL
                ORDER BY MINS_KODE ASC")->result();

        if (!empty($res)) {
            foreach ($res as $rkey => $rval) {
                $array = array(
                            "resourceType"=>"Location",
                            "id"=>$rval->MINS_ID_IHS,
                            "identifier"=>array(
                                array(
                                    "system"=>"http://sys-ids.kemkes.go.id/location/".WS_FHIR_ORGANIZATION_ID,
                                    "value"=>"L-".$rval->MINS_KODE
                                )
                            ),
                            "status"=>"active",
                            "name"=>$rval->MINS_NAMA,
                            "description"=>$rval->MINS_NAMA,
                            "mode"=>"instance",
                            "telecom"=>array(
                                array(
                                    "system"=>"phone",
                                    "value"=>"+62 1500 705",
                                    "use"=>"work"
                                ),
                                array(
                                    "system"=>"email",
                                    "value"=>"humas@sardjitohospital.co.id",
                                    "use"=>"work"
                                ),
                                array(
                                    "system"=>"url",
                                    "value"=>"https://sardjito.co.id",
                                    "use"=>"work"
                                )
                            ),
                            "address"=>array(
                                "use"=>"work",
                                "line"=>array(
                                    "Jl. Kesehatan No. 1 Sekip Sinduadi"
                                ),
                                "city"=>"Kab. Sleman",
                                "postalCode"=>"55284",
                                "country"=>"ID",
                                "extension"=>array(
                                    array(
                                        "url"=>"https://fhir.kemkes.go.id/r4/StructureDefinition/administrativeCode",
                                        "extension"=>array(
                                            array(
                                                "url"=>"province",
                                                "valueCode"=>"34"
                                            ),
                                            array(
                                                "url"=>"city",
                                                "valueCode"=>"3404"
                                            ),
                                            array(
                                                "url"=>"district",
                                                "valueCode"=>"3404060"
                                            ),
                                            array(
                                                "url"=>"village",
                                                "valueCode"=>"3404060005"
                                            )
                                        )
                                    )
                                )
                            ),
                            "physicalType"=>array(
                                "coding"=>array(
                                    array(
                                        "system"=>"http://terminology.hl7.org/CodeSystem/location-physical-type",
                                        "code"=>"ro",
                                        "display"=>"Room"
                                    )
                                )
                            ),
                            "position"=>array(
                                "longitude"=>-7.767903356486012,
                                "latitude"=>110.37336449423955,
                                "altitude"=>0
                            ),
                            "managingOrganization"=>array(
                                "reference"=>"Organization/".$rval->MSU_ID_IHS
                            )
                        );
                $location = fhirPutLocation($array,$rval->MINS_ID_IHS);
                echo '<pre>';
                print_r($location);
                echo '</pre>'; exit;
                echo json_encode($array,JSON_UNESCAPED_SLASHES);exit;
            }
        }
    }
}