<?php


if (!function_exists('generate_smart_claim_composition')){
    /**
     * $parameter = [
     *      "id" => "0901R001-1196708-1-e4d2ab1d",
     *      "patient_id" => "0901R001-1196708-1-af272919",
     *      "patient_name" => "BASNI",
     *      "encounter_id" => "0901R001-1196708-1-ef852407",
     *      "authors" => [
     *          ["id" => "0901R001-1196708-1-756a608c", "name" => "R. Aditya Wardhana, dr., SpBP-RE(K)"]
     *      ],
     *      "sections" => [
     *          [
     *              "title" => "Reason for admission",
     *              "code" => "29299-5",
     *              "display" => "Reason for visit Narrative",
     *              "text" => "Pasien luka bakar 52% TBSA"
     *          ],
     *          [
     *              "title" => "Medications on Discharge",
     *              "code" => "75311-1",
     *              "display" => "Hospital discharge medications Narrative",
     *              "text" => "(CLINDAMYCIN) CLINDAMYCIN CAPSULE 300 MG 10 CAP",
     *              "mode" => "working",
     *              "entries" => [
     *                   "MedicationRequest/0901R001-1196708-1-ef852407"
     *               ]
     *          ]
     *      ]
     * ];
     */
    function generate_smart_claim_composition($parameter) {
        return [
            "resource" => [
                "resourceType" => "Composition",
                "id" => $parameter['id'] ?? uniqid("comp-"),
                "status" => $parameter['status'] ?? "final",
                "type" => [
                    "coding" => [[
                        "system" => "http://loinc.org",
                        "code" => $parameter['type_code'] ?? "81218-0",
                        "display" => $parameter['type_display'] ?? "Discharge Summary"
                    ]],
                    "text" => $parameter['type_text'] ?? "Discharge Summary"
                ],
                "subject" => [
                    "reference" => "Patient/" . $parameter['patient_id'],
                    "display" => $parameter['patient_name'] ?? null
                ],
                "encounter" => [
                    "reference" => "Encounter/" . $parameter['encounter_id']
                ],
                "date" => $parameter['date'] ?? date("Y-m-d H:i:s"),
                "author" => array_map(function($author) {
                    return [
                        "reference" => "Practitioner/" . $author['id'],
                        "display" => $author['name']
                    ];
                }, $parameter['authors'] ?? []),
                "title" => $parameter['title'] ?? "Discharge Summary",
                "confidentiality" => $parameter['confidentiality'] ?? "N",
                "section" => array_map(function($section) {
                    $data = [
                        "title" => $section['title'],
                        "code" => [
                            "coding" => [[
                                "system" => "http://loinc.org",
                                "code" => $section['code'],
                                "display" => $section['display']
                            ]]
                        ],
                        "text" => [
                            "status" => "additional",
                            "div" => $section['text'] ?? ""
                        ]
                    ];
                    if (!empty($section['mode'])) {
                        $data["mode"] = $section['mode'];
                    }
                    if (!empty($section['entries'])) {
                        $data["entry"] = array_map(function($entry) {
                            return ["reference" => $entry];
                        }, $section['entries']);
                    }
                    return $data;
                }, $parameter['sections'] ?? [])
            ]
        ];
    }
}

if (!function_exists('generate_smart_claim_patient')) {
    /**
     * @author Taufik Ardiansyah <taufardh>
     * @global FHIR smart klaim BPJS
     * @internal generate FHIR
     * @since 29-08-2025
     * @return FHIR format
     * @input $parameter = [
     *      'nama_rs' => string
     *      'uuid_pasien' => string => kode_bpjs_rs-kode_kemkes_rs-norm-time
     *      'uuid_rs' => string
     *      'no_rm' => string
     *      'no_peserta_bpjs' => string
     *      'nik' => string
     *      'status_pasien' => true/false (status keaktifan bpjs)
     *      'nama' => string
     *      'status_pernikahan' => U=Unknown, M=Menikah, W=Duda/Janda, D=Cerai, S=Belum Menikah
     *      'no_hp' => string
     *      'jenis_kelamin' => male/female
     *      'tanggal_lahir' => YYYY-MM-DD
     *      'status_kematian' => true/false true = meninggal, false = belum meninggal
     *      'alamat' => string
     *      'kota' => string
     *      'kode_pos' => string
     * ]
     */
    function generate_smart_claim_patient($parameter) {
        $patient = [
            "resource" => [
                "resourceType" => "Patient",
                "id" => $parameter['uuid_pasien'],
                "identifier" => [
                    [
                        "use" => "usual",
                        "type" => [
                            "coding" => [
                                [
                                    "system" => "http://hl7.org/fhir/v2/0203",
                                    "code" => "MR" // Medical Record Number
                                ]
                            ]
                        ],
                        "value" => $parameter['no_rm'],
                        "assigner" => [
                            "display" => $parameter['nama_rs']
                        ]
                    ],
                    [
                        "use" => "official",
                        "type" => [
                            "coding" => [
                                [
                                    "system" => "http://hl7.org/fhir/v2/0203",
                                    "code" => "MB" // Member Number (BPJS)
                                ]
                            ]
                        ],
                        "value" => $parameter['no_peserta_bpjs'],
                        "assigner" => [
                            "display" => "BPJS KESEHATAN"
                        ]
                    ],
                    [
                        "use" => "official",
                        "type" => [
                            "coding" => [
                                [
                                    "system" => "http://hl7.org/fhir/v2/0203",
                                    "code" => "NNIDN" // National ID
                                ]
                            ]
                        ],
                        "value" => $parameter['nik'],
                        "assigner" => [
                            "display" => "KEMENDAGRI"
                        ]
                    ]
                ],
                "active" => (bool)$parameter['status_pasien'],
                "name" => [
                    [
                        "use" => "official",
                        "text" => $parameter['nama']
                    ]
                ],
                "maritalStatus" => [
                    "coding" => [
                        [
                            "system" => "http://hl7.org/fhir/v3/MaritalStatus",
                            "code" => $parameter['status_pernikahan']
                        ]
                    ]
                ],
                "telecom" => [
                    [
                        "system" => "phone",
                        "value" => $parameter['no_hp'],
                        "use" => "mobile"
                    ]
                ],
                "gender" => $parameter['jenis_kelamin'],
                "birthDate" => $parameter['tanggal_lahir'],
                "deceasedBoolean" => (bool)$parameter['status_kematian'],
                "address" => [
                    [
                        "line" => [
                            $parameter['alamat']
                        ],
                        "city" => $parameter['kota'],
                        "postalCode" => $parameter['kode_pos'],
                        "use" => "home",
                        "type" => "both",
                        "text" => $parameter['alamat']
                    ]
                ],
                "managingOrganization" => [
                    "reference" => "Organization/" . $parameter['uuid_rs'],
                    "display" => $parameter['nama_rs']
                ]
            ]
        ];

        return json_encode($patient);
    }

}

if (!function_exists('generate_smart_claim_encounter')) {
    /**
     * @author Taufik Ardiansyah <taufardh>
     * @global FHIR smart klaim BPJS
     * @internal generate FHIR
     * @since 29-08-2025
     * @return FHIR format
     * @input $parameter = [
     *    'uuid_encounter' => string,               // ID encounter unik
     *    'no_sep' => string,                       // Nomor SEP BPJS
     *    'uuid_pasien' => string,                  // UUID pasien (link ke Patient)
     *    'nama_pasien' => string,                  // Nama pasien
     *    'class_code' => string,                   // IMP = rawat inap, AMB = rawat jalan, EMER = IGD, dll.
     *    'class_display' => string,                // Deskripsi encounter
     *    'no_rujukan_bpjs' => string,              // Nomor rujukan dari BPJS
     *    'no_rujukan_internal' => string,          // Nomor rujukan internal RS
     *    'alasan' => string,                       // Alasan encounter / keluhan utama
     *    'diagnosis' => [                          // Daftar diagnosis discharge
     *        [
     *            'uuid_condition' => string,
     *            'rank' => int
     *        ]
     *    ],
     *    'discharge' => 'home|transfer|expired',   // Status keluar pasien
     *    'start' => 'YYYY-MM-DD HH:MM:SS',         // Waktu masuk
     *    'end' => 'YYYY-MM-DD HH:MM:SS',           // Waktu keluar
     *    'status' => 'planned|in-progress|finished|cancelled',
     *    'text' => string                          // Ringkasan encounter
     *]
     */
    function generate_smart_claim_encounter($parameter)
    {
        $encounter = [
            "resource" => [
                "resourceType" => "Encounter",
                "id" => $parameter['uuid_encounter'],
                "identifier" => [
                    [
                        "system" => "http://api.bpjs-kesehatan.go.id:8080/Vclaim-rest/SEP/",
                        "value" => $parameter['no_sep']
                    ]
                ],
                "subject" => [
                    "reference" => "Patient/" . $parameter['uuid_pasien'],
                    "display" => $parameter['nama_pasien'],
                    "noSep" => $parameter['no_sep']
                ],
                "class" => [
                    "system" => "http://hl7.org/fhir/v3/ActCode",
                    "code" => $parameter['class_code'],
                    "display" => $parameter['class_display']
                ],
                "incomingReferral" => [
                    [
                        "identifier" => [
                            [
                                "system" => "nomor_rujukan_bpjs",
                                "value" => $parameter['no_rujukan_bpjs']
                            ],
                            [
                                "system" => "nomor_rujukan_internal_rs",
                                "value" => $parameter['no_rujukan_internal']
                            ]
                        ]
                    ]
                ],
                "reason" => [
                    [
                        "coding" => [
                            [
                                "system" => "http://hl7.org/fhir/sid/icd-10",
                                "code" => "",
                                "display" => null
                            ]
                        ],
                        "text" => $parameter['alasan']
                    ]
                ],
                "diagnosis" => array_map(function ($d) {
                    return [
                        "condition" => [
                            "reference" => "Condition/" . $d['uuid_condition'],
                            "role" => [
                                "coding" => [
                                    [
                                        "system" => "http://hl7.org/fhir/diagnosis-role",
                                        "code" => "DD",
                                        "display" => "Discharge Diagnosis"
                                    ]
                                ]
                            ],
                            "rank" => $d['rank']
                        ]
                    ];
                }, $parameter['diagnosis']),
                "hospitalization" => [
                    "dischargeDisposition" => [
                        [
                            "coding" => [
                                [
                                    "system" => "http://hl7.org/fhir/discharge-disposition",
                                    "code" => $parameter['discharge'],
                                    "display" => ucfirst($parameter['discharge'])
                                ]
                            ]
                        ]
                    ]
                ],
                "period" => [
                    "start" => $parameter['start'],
                    "end" => $parameter['end']
                ],
                "status" => $parameter['status'],
                "text" => [
                    "status" => "generated",
                    "div" => $parameter['text']
                ]
            ]
        ];

        return $encounter;
    }
}

if (!function_exists('generate_smart_claim_medicationRequest')){
    /**
     *   $parameter = [
     *       "patient_id"   => "0901R001-1196708-1-af272919",
     *       "patient_name" => "BASONI",
     *       "requester"    => [
     *           "name" => "Dimas, dr",
     *           "ref"  => "Practitioner/5712547b-d49e"
     *       ],
     *       "organization_ref" => "Organization/d28a2a96-68af",
     *       "list_obat" => [
     *           [
     *               "kode_obat" => "DRx0006657",
     *               "nama_obat" => "TETAGAM P SOLUTION, INJECTION 250 IU/1 ML",
     *               "jumlah"    => 1,
     *               "satuan"    => "AMP",
     *               "route"     => ["code" => "47625008", "display" => "Intravenous route"], // SNOMED
     *               "timing"    => ["frequency" => 1, "period" => 1, "periodUnit" => "na"],
     *               "instruksi" => "1 kali"
     *           ],
     *           [
     *               "kode_obat" => "DRx0017609",
     *               "nama_obat" => "ZINC TAB DISPERSIBLE 20 MG",
     *               "jumlah"    => 2,
     *               "satuan"    => "TAB",
     *               "route"     => ["code" => "26643006", "display" => "Oral route"], // SNOMED
     *               "timing"    => ["frequency" => 1, "period" => 1, "periodUnit" => "d"],
     *               "instruksi" => "1 kali per hari"
     *           ]
     *       ]
     *   ];
    */
    function generate_smart_claim_medicationRequest($parameter)
    {
        $resources = [];

        foreach ($parameter["list_obat"] as $obat) {
            $medicationRequest = [
                "resourceType" => "MedicationRequest",
                "status" => "active",
                "intent" => "order",
                "medicationCodeableConcept" => [
                    "coding" => [
                        [
                            "system" => "http://simetris.rss/master/mst_produk",
                            "code" => $obat["kode_obat"],
                            "display" => $obat["nama_obat"]
                        ]
                    ],
                    "text" => $obat["nama_obat"]
                ],
                "subject" => [
                    "reference" => "Patient/" . $parameter["patient_id"],
                    "display" => $parameter["patient_name"]
                ],
                "dosageInstruction" => [
                    [
                        "doseQuantity" => [
                            "value" => $obat["jumlah"],
                            "unit" => $obat["satuan"],
                            "system" => "http://unitsofmeasure.org",
                            "code" => $obat["satuan"]
                        ],
                        "route" => [
                            "coding" => [
                                [
                                    "system" => "http://snomed.info/sct",
                                    "code" => $obat["route"]["code"],
                                    "display" => $obat["route"]["display"]
                                ]
                            ]
                        ],
                        "timing" => [
                            "repeat" => [
                                "frequency" => $obat["timing"]["frequency"],
                                "period" => $obat["timing"]["period"],
                                "periodUnit" => $obat["timing"]["periodUnit"]
                            ]
                        ],
                        "additionalInstruction" => [
                            [
                                "text" => $obat["instruksi"]
                            ]
                        ]
                    ]
                ],
                "requester" => [
                    "agent" => [
                        "display" => $parameter["requester"]["name"],
                        "reference" => $parameter["requester"]["ref"]
                    ],
                    "onBehalfOf" => [
                        "reference" => $parameter["organization_ref"]
                    ]
                ],
                "meta" => [
                    "lastUpdated" => date("Y-m-d H:i:s")
                ]
            ];

            $resources[] = $medicationRequest;
        }

        return json_encode(["resource" => $resources], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    }

}

if (!function_exists('generate_smart_claim_practitioner')){
    /**
     * $parameter = [
     * "id" => "0901R001-1196708-1-38b3196f-1adb-4336-af32-987290268ea7",
     * "sip" => "1.2.01.3173.1834/14022/04.16.1",
     * "nik" => "3172055103530001",
     * "name" => "Suzanna Immanuel, Prof., Dr., dr., SpPK(K)",
     * "phone" => "0816-970-112",
     * "email" => "suzanna.immanuel@gmail.com",
     * "fax" => "",
     * "homephone" => "",
     * "address" => "Jl. Pasir Putih Vii/7 Rt.09/10 Ancol Kec.pademangan Jakut",
     * "city" => null,
     * "postalCode" => "64714",
     * "country" => null,
     * "gender" => "female",
     * "birthDate" => "1953-03-11"
     * ];
     */
    function generate_smart_claim_practitioner($parameter)
    {
        $resource = [
            "resource" => [
                "resourceType" => "Practitioner",
                "id" => $parameter["id"],
                "identifier" => [
                    [
                        "use" => "official",
                        "system" => "urn:oid:nomor_sip",
                        "value" => $parameter["sip"]
                    ],
                    [
                        "use" => "official",
                        "type" => [
                            "coding" => [
                                [
                                    "system" => "http://hl7.org/fhir/v2/0203",
                                    "code" => "NNIDN"
                                ]
                            ]
                        ],
                        "value" => $parameter["nik"],
                        "assigner" => [
                            "display" => "KEMDAGRI"
                        ]
                    ]
                ],
                "name" => [
                    [
                        "use" => "official",
                        "text" => $parameter["name"]
                    ]
                ],
                "telecom" => [
                    [
                        "system" => "phone",
                        "value" => $parameter["phone"],
                        "use" => "work"
                    ],
                    [
                        "system" => "email",
                        "value" => $parameter["email"],
                        "use" => "work"
                    ],
                    [
                        "system" => "fax",
                        "value" => $parameter["fax"],
                        "use" => "work"
                    ],
                    [
                        "system" => "home",
                        "value" => $parameter["homephone"],
                        "use" => "home"
                    ]
                ],
                "address" => [
                    [
                        "use" => "home",
                        "line" => [$parameter["address"]],
                        "city" => $parameter["city"],
                        "postalCode" => $parameter["postalCode"],
                        "country" => $parameter["country"]
                    ]
                ],
                "gender" => $parameter["gender"],
                "birthDate" => $parameter["birthDate"]
            ]
        ];

        return $resource;
    }

}

if (!function_exists('generate_smart_claim_organization')){
    function generate_smart_claim_organization($parameter) {
        $resource = [
            "resource" => [
                "resourceType" => "Organization",
                "id" => $parameter["id"],
                "identifier" => [
                    [
                        "use" => "official",
                        "system" => "urn:oid:bpjs",
                        "value" => $parameter["bpjs_code"]
                    ],
                    [
                        "use" => "official",
                        "system" => "urn:oid:kemkes",
                        "value" => $parameter["kemkes_code"]
                    ]
                ],
                "type" => [
                    [
                        "coding" => [
                            [
                                "system" => "http://hl7.org/fhir/organization-type",
                                "code" => $parameter["org_type_code"],   // contoh: "prov"
                                "display" => $parameter["org_type_display"] // contoh: "Healthcare Provider"
                            ]
                        ]
                    ]
                ],
                "name" => $parameter["name"],
                "alias" => $parameter["alias"],
                "telecom" => [
                    [
                        "system" => "phone",
                        "value" => $parameter["phone"],
                        "use" => "work"
                    ]
                ],
                "address" => [
                    [
                        "use" => "work",
                        "text" => $parameter["address_text"],
                        "line" => [$parameter["address_line"]],
                        "city" => $parameter["city"],
                        "state" => $parameter["state"],
                        "postalCode" => $parameter["postalCode"],
                        "country" => $parameter["country"]
                    ]
                ],
                "contact" => [
                    [
                        "purpose" => [
                            "coding" => [
                                [
                                    "system" => "http://hl7.org/fhir/contactentity-type",
                                    "code" => $parameter["contact_purpose_code"] // contoh: "PATINF"
                                ]
                            ]
                        ],
                        "telecom" => [
                            [
                                "system" => "phone",
                                "value" => $parameter["contact_phone"]
                            ]
                        ]
                    ]
                ]
            ]
        ];

        return $resource;
    }
}

if (!function_exists('generate_smart_claim_condition')){
    /**
     * $parameter = [
     * "id" => "0901R001-1196708-1-f5fd08a5-a274-4c9e-a2bd-b7dc57fda0e2",
     * "clinicalStatus" => "active",
     * "verificationStatus" => "confirmed",
     * "category_code" => "encounter-diagnosis",
     * "category_display" => "Encounter Diagnosis",
     * "code_system" => "http://hl7.org/fhir/sid/icd-10",
     * "code" => "T31.4",
     * "code_display" => "Burns involving 40-49% of body surface",
     * "patient_id" => "0901R001-1196708-1-af272919-8ed1-4aa2-8808-ece97328007c",
     * "onsetDateTime" => "2018-08-16 07:47:07"
     * ];
     */
    function generate_smart_claim_condition($parameter)
    {
        $resource = [
            "resource" => [
                "resourceType" => "Condition",
                "id" => $parameter["id"],

                // clinicalStatus bisa string atau object coding
                "clinicalStatus" => [
                    "coding" => [
                        [
                            "system" => "http://hl7.org/fhir/condition-clinical",
                            "code" => $parameter["clinicalStatus"], // contoh: active, inactive, resolved
                        ]
                    ]
                ],

                // verificationStatus
                "verificationStatus" => [
                    "coding" => [
                        [
                            "system" => "http://hl7.org/fhir/condition-ver-status",
                            "code" => $parameter["verificationStatus"], // contoh: confirmed, provisional
                        ]
                    ]
                ],

                // category (encounter-diagnosis / problem-list-item)
                "category" => [
                    [
                        "coding" => [
                            [
                                "system" => "http://hl7.org/fhir/condition-category",
                                "code" => $parameter["category_code"],   // contoh: encounter-diagnosis
                                "display" => $parameter["category_display"] // contoh: Encounter Diagnosis
                            ]
                        ]
                    ]
                ],

                // code (ICD-10 / SNOMED CT / ICD-9)
                "code" => [
                    "coding" => [
                        [
                            "system" => $parameter["code_system"], // contoh: http://hl7.org/fhir/sid/icd-10
                            "code" => $parameter["code"],
                            "display" => $parameter["code_display"]
                        ]
                    ],
                    "text" => $parameter["code_display"]
                ],

                // reference ke Patient
                "subject" => [
                    "reference" => "Patient/" . $parameter["patient_id"]
                ],

                // onset waktu mulai diagnosis
                "onsetDateTime" => $parameter["onsetDateTime"]
            ]
        ];

        return $resource;
    }

}

if (!function_exists('generate_smart_claim_diagnosticReport')){
    //$parameter = [
    //    "id" => "0901R001-1229344-2-acd3b089-2989-4bce-a4e8-fff504997d97",
    //    "subject_reference" => "Patient/0901R001-1229344-2-6ef979ae-49f9-40e2-a359-d01880075a01",
    //    "subject_display" => "WINO",
    //    "noSep" => "0901R0017718V045116",

    //    "category_system" => "http://hl7.org/fhir/v2/0074",
    //    "category_code" => "RAD",
    //    "category_display" => "Radiology",

    //    "status" => "final",

    //    "performer_reference" => "Organization/0901R001-1229344-2-58238900-03d7-474e-b507-4c9b72d64a09",
    //    "performer_display" => "Radiologi Dan Kedokteran Nuklir",

    //    "observation_id" => "DX00150004994364",
    //    "observation_status" => "final",
    //    "observation_text_status" => "generated",
    //    "observation_text_div" => "<div>Teknik: Radiografi toraks dalam proyeksi PA...</div>",

    //    "issued" => "2018-12-29 13:03:37",
    //    "effectiveDateTime" => "2018-12-29 12:34:11",

    //    "code_system" => "http://snomed.info/sct",
    //    "code" => "PROCx000025499",
    //    "code_display" => "THORAX",
    //    "code_text" => "THORAX",

    //    "observation_performer_reference" => "Practitioner/0901R001-1229344-2-19ebfac8-4bc3-45f2-90ac-0acbf5c6d717",
    //    "observation_performer_display" => "dr. Benny Zulkarnaien, SpRad (K).",

    //    "image_comment" => "",
    //    "image_link_reference" => "",
    //    "image_link_display" => "",

    //    "conclusion" => "Tak tampak kelainan radiologis pada jantung dan paru."
    //];
    function generate_smart_claim_diagnosticReport($parameter)
    {
        return [
            "resource" => [
                [
                    "resourceType" => "DiagnosticReport",
                    "id" => $parameter['id'],
                    "subject" => [
                        "reference" => $parameter['subject_reference'],
                        "display"   => $parameter['subject_display'],
                        "noSep"     => $parameter['noSep']
                    ],
                    "category" => [
                        "coding" => [
                            "system"  => $parameter['category_system'],
                            "code"    => $parameter['category_code'],
                            "display" => $parameter['category_display']
                        ]
                    ],
                    "status" => $parameter['status'],
                    "performer" => [
                        [
                            "reference" => $parameter['performer_reference'],
                            "display"   => $parameter['performer_display']
                        ]
                    ],
                    "result" => [
                        [
                            "resourceType" => "Observation",
                            "id"           => $parameter['observation_id'],
                            "status"       => $parameter['observation_status'],
                            "text" => [
                                "status" => $parameter['observation_text_status'],
                                "div"    => $parameter['observation_text_div']
                            ],
                            "issued"            => $parameter['issued'],
                            "effectiveDateTime" => $parameter['effectiveDateTime'],
                            "code" => [
                                "coding" => [
                                    "system"  => $parameter['code_system'],
                                    "code"    => $parameter['code'],
                                    "display" => $parameter['code_display']
                                ],
                                "text" => $parameter['code_text']
                            ],
                            "performer" => [
                                "reference" => $parameter['observation_performer_reference'],
                                "display"   => $parameter['observation_performer_display']
                            ],
                            "image" => [
                                [
                                    "comment" => $parameter['image_comment'],
                                    "link" => [
                                        "reference" => $parameter['image_link_reference'],
                                        "display"   => $parameter['image_link_display']
                                    ]
                                ]
                            ],
                            "conclusion" => $parameter['conclusion']
                        ]
                    ]
                ]
            ]
        ];
    }
}