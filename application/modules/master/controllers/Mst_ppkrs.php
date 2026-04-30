<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mst_ppkrs extends MY_Controller
{

    public function __construct()
    {
        parent::__construct();
        $model = array('menu_model', 'master/mst_ppkrs_model');
        $this->load->helper(array('all_registrasi', 'pelayanan_irj', 'uptd', 'akuntansi_helper'));
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

    public function index()
    {
        $this->menu['active'] = 3;

        $data['jenisPPK'] = $this->mst_ppkrs_model->get_ref_jenis_ppk();
        $data['ppkrs'] = $this->mst_ppkrs_model->get_mst_ppkrs();
        $this->render('master/mst_ppkrs', $data, $this->menu);
    }

    public function save()
    {

        // insert section
        if (!empty($_POST['aksi']) && $_POST['aksi'] == 'create') {
            if (!empty($_POST['isAktif'])) {
                $status = 1;
            } else {
                $status = 0;
            }
            $issukses = '0';
            $data = array(
                'MPPKRS_KODE' => $_POST['kode'],
                'MPPKRS_NAMA' => $_POST['nama'],
                'MPPKRS_ALAMAT' => $_POST['alamat'],
                'MPPKRS_NOTELP' => $_POST['telp'],
                'MPPKRS_CP' => $_POST['cp'],
                'MPPKRS_EMAIL' => $_POST['email'],
                'MPPKRS_ISAKTIF' => $status,
                'MPPKRS_USERUPDATE' => $this->session->userdata('userid'),
                'REF_JENIS_PPK_RJPPK_KODE' => $_POST['jenisPPK'],
                'MPPKRS_IS_BPJS' => !empty($_POST['bpjs']) ? '1' : '0',
                'REF_PROPINSI_RPR_KODE' => $_POST['propinsi'],
                'REF_KOTAKAB_RKO_KODE' => $_POST['kabupaten'],
                'MPPKRS_KODE_AHS' => $_POST['kodeAhs'],
                'MPPKRS_KODE_KEMENKES' => $_POST['kodeKemenkes']
            );

            $cek = $this->mst_ppkrs_model->cek($_POST['kode']);

            if (!$cek) {
                $insert = $this->mst_ppkrs_model->insert($data);
                if ($insert == '1') {
                    $issukses = '1';
                    $this->session->set_flashdata('success', 'Data ppkrs berhasil disimpan');
                } else {
                    $error = getOraError($insert);
                    $this->session->set_flashdata('error', $error);
                }
            } else {
                $this->session->set_flashdata('success', 'Data Faskes kode ' . $_POST['kode'] . ' sudah ada. Silahkan cek kembali');
            }

            $this->log_activity('tambah ppkrs', serialize($data), $this->session->userdata('username'),
                'master ppkrs', 'master', $_SERVER['REMOTE_ADDR'], $issukses);

            // update section
        }
        else if (isset($_POST['aksi']) && $_POST['aksi'] == 'update') {
            if (!empty($_POST['isAktif'])) {
                $status = 1;
            } else {
                $status = 0;
            }
            $data = array(
                'MPPKRS_KODE' => $_POST['kode'],
                'MPPKRS_NAMA' => $_POST['nama'],
                'MPPKRS_ALAMAT' => $_POST['alamat'],
                'MPPKRS_NOTELP' => $_POST['telp'],
                'MPPKRS_CP' => $_POST['cp'],
                'MPPKRS_EMAIL' => $_POST['email'],
                'MPPKRS_ISAKTIF' => $status,
                'MPPKRS_USERUPDATE' => $this->session->userdata('userid'),
                'REF_JENIS_PPK_RJPPK_KODE' => $_POST['jenisPPK'],
                'MPPKRS_IS_BPJS' => !empty($_POST['bpjs']) ? '1' : '0',
                'REF_PROPINSI_RPR_KODE' => $_POST['propinsi'],
                'REF_KOTAKAB_RKO_KODE' => $_POST['kabupaten'],
                'MPPKRS_KODE_AHS' => $_POST['kodeAhs'],
                'MPPKRS_KODE_KEMENKES' => $_POST['kodeKemenkes']
            );
            $id = $_POST['kodeid'];
            $cek = false;

            if ($_POST['kodeid'] != $_POST['kode']) {
                $cek = $this->mst_ppkrs_model->cek($_POST['kode']);
            }

            if (!$cek) {
                $update = $this->mst_ppkrs_model->update($data, $id);
                if ($update == '1') {
                    $issukses = '1';
                    $this->session->set_flashdata('success', 'Data ppkrs berhasil diubah');
                } else {
                    $error = getOraError($update);
                    $this->session->set_flashdata('error', $error);
                }
            } else {
                $this->session->set_flashdata('success', 'Data Faskes kode ' . $_POST['kode'] . ' sudah ada. Silahkan cek kembali');
            }

            $this->log_activity('ubah ppkrs', $_POST['kode'], $this->session->userdata('username'),
                'master ppkrs', 'master', $_SERVER['REMOTE_ADDR'], $issukses);
        }
        redirect('master/mst_ppkrs');
    }

    // delete section
    public function del()
    {
        if (!empty($_POST['id'])) {
            $issukses = '0';
            $id = $_POST['id'];
            $delete = $this->mst_ppkrs_model->delete($id);
            if ($delete == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data ppkrs berhasil dihapus');
            } else {
                $error = getOraError($delete);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('hapus ppkrs', $_POST['kode'], $this->session->userdata('username'), 'master ppkrs', 'master', $_SERVER['REMOTE_ADDR'], $issukses);
        }
    }


    public function cari()
    {
        $this->load->library('rest');
        Requests::register_autoloader();
        $var = '';
        $kode = $this->input->post('Kode');
        $nama = $this->input->post('Nama');
        $jenis = $this->input->post('Jenis');

        if (empty($kode) && empty($nama)) {
            $var = '';
        } elseif (!empty($kode) && !empty($nama)) {
            $var = $kode;
        } elseif (!empty($kode) && empty($nama)) {
            $var = $kode;
        } elseif (empty($kode) && !empty($nama)) {
            $var = $nama;
        }

        $urlGET = VCLAIM_BPJS_API . 'referensi/faskes/' . $var . '/' . $jenis;
        $isUp = @get_headers($urlGET, 1);

        if (!empty($isUp)) {
            $request = Requests::get($urlGET, $this->generateHeaderSEP());

            $askesDate = !empty($isUp['Date']) ? date('D, d M Y H:i:s e', strtotime($isUp['Date'])) : '';
            $serverDate = date('D, d M Y H:i:s e', time());

            if (!empty($request->body)) {
                $response = json_decode($request->body);
                if (!empty($response->response->faskes)) {
                    foreach ($response->response->faskes as $key => $value) {
                        $kode = $response->response->faskes[$key]->kode;
                        $arr = explode(' - ', $response->response->faskes[$key]->nama);
                        $nama = $arr[0];
                        $alamat = $arr[1];
                        $data['data'][$key] = array('kode' => $kode, 'nama' => $nama, 'alamat' => $alamat);
                    }
                    $data['responseCode'] = $response->metaData->code;
                    $data['message'] = !empty($response->metaData->message) ? $response->metaData->message : '';
                    $data['bpjs_date'] = $askesDate;
                    $data['server_date'] = $serverDate;
                } else {
                    $data['responseCode'] = 201;
                    $data['data'] = array();
                    $data['message'] = !empty($response->metaData->message) ? $response->metaData->message : '';
                    $data['bpjs_date'] = $askesDate;
                    $data['server_date'] = $serverDate;
                }
                echo json_encode($data);
            } else {
                echo json_encode(array('data' => array(), 'responseCode' => '0', 'message' => null, 'bpjs_date' => $askesDate, 'server_date' => $serverDate));
            }
        } else {
            echo json_encode(array('data' => array(), 'responseCode' => '0', 'message' => 'Tidak terkoneksi ke service BPJS',));
        }
    }

    public function decryptLzstring($encrypted_string = '', $header = '') {
        include_once(APPPATH . "libraries/VclaimLzstring.php");
        $VclaimLzstring = new VclaimLzstring();
        $decrypted = $VclaimLzstring->string_decrypt_lzstring($encrypted_string, $header);
        $decompressed = $VclaimLzstring->decompress_lzstring($decrypted);
        $decompressed_array = json_decode($decompressed);
        return $decompressed_array;
    }

    function generateHeader($content_type = 'application/json', $method = '') {
        $time = time();
        $_custKey = 'rs1s2y3';
        $_custId = '7189';

        $data = $_custId . '&' . $time;
        $secretKey = $_custKey;

        $signature = hash_hmac('sha256', $data, $_custKey, true);
        $encodedSignature = base64_encode($signature);

        $header = '';

        if (!empty($signature)) {
            $header = array(
                'X-cons-id' => $_custId,
                'X-Timestamp' => $time,
                'X-Signature' => $encodedSignature,
                'user_key' => 'af2c6d6aae526fbed358492e6dbdc75c',
            );
        }

        return $header;
    }

    public function byId() {
        $this->load->library('rest');
        Requests::register_autoloader();
        $var = '';
        $kode = $this->input->post('kode');

        $urlGET1 = VCLAIM_BPJS_API . 'referensi/faskes/' . $kode . '/1';
        $isUp1 = @get_headers($urlGET1, 1);
        $urlGET2 = VCLAIM_BPJS_API . 'referensi/faskes/' . $kode . '/2';
        $isUp2 = @get_headers($urlGET2, 1);

        if (!empty($isUp1) && !empty($isUp2)) {
            $header = $this->generateHeader();
            $request1 = Requests::get($urlGET1, $this->generateHeader());
            $request2 = Requests::get($urlGET2, $this->generateHeader());

            if (!empty($request1->body) || !empty($request2->body)) {
                $response1 = json_decode($request1->body);
                $response2 = json_decode($request2->body);

                if ($response1->metaData->code != 201) {
                    $decrypted = $this->decryptLzstring($response1->response, $header);
                    foreach ($decrypted->faskes as $key => $value) {
                        $kode = $decrypted->faskes[$key]->kode;
                        $arr = explode(' - ', $decrypted->faskes[$key]->nama);
                        $nama = $arr[0];
                        $alamat = $arr[1];
                        $data['data'][$key] = array('kode' => $kode, 'nama' => $nama, 'alamat' => $alamat);
                    }
                    $data['responseCode'] = $response1->metaData->code;
                    $data['message'] = !empty($response1->metaData->message) ? $response1->metaData->message : '';
                } elseif ($response2->metaData->code != 201) {
                    $decrypted = $this->decryptLzstring($response2->response, $header);
                    foreach ($decrypted->faskes as $key => $value) {
                        $kode = $decrypted->faskes[$key]->kode;
                        $arr = explode(' - ', $decrypted->faskes[$key]->nama);
                        $nama = $arr[0];
                        $alamat = $arr[1];
                        $data['data'][$key] = array('kode' => $kode, 'nama' => $nama, 'alamat' => $alamat);
                    }
                    $data['responseCode'] = $response2->metaData->code;
                    $data['message'] = !empty($response2->metaData->message) ? $response2->metaData->message : '';
                } else {
                    $data = array('data' => array(), 'responseCode' => $response2->metaData->code, 'message' => !empty($response2->metaData->message) ? $response2->metaData->message : '');
                }
                echo json_encode($data);
            } else {
                echo json_encode(array('data' => array(), 'responseCode' => '0', 'message' => null));
            }
        } else {
            echo json_encode(array('data' => array(), 'responseCode' => '0', 'message' => 'Tidak terkoneksi ke service BPJS',));
        }
    }

    function decompress_lzstring($string) {
        return \LZCompressor\LZString::decompressFromEncodedURIComponent($string);
    }

    function get_form_values()
    {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $ppkrs = $this->mst_ppkrs_model->get_mst_ppkrs_by_id($id);
            foreach ($ppkrs->result() as $row) {
                $re_data = array(
                    'kodeid' => $row->MPPKRS_KODE,
                    'kode' => $row->MPPKRS_KODE,
                    'nama' => $row->MPPKRS_NAMA,
                    'alamat' => $row->MPPKRS_ALAMAT,
                    'telp' => $row->MPPKRS_NOTELP,
                    'cp' => $row->MPPKRS_CP,
                    'jenisPPK' => $row->REF_JENIS_PPK_RJPPK_KODE,
                    'isAktif' => $row->MPPKRS_ISAKTIF,
                    'bpjs' => $row->BPJS,
                    'propinsi' => $row->REF_PROPINSI_RPR_KODE,
                    'kabupaten' => $row->REF_KOTAKAB_RKO_KODE,
                    'email' => $row->MPPKRS_EMAIL,
                    'kodeKemenkes' => $row->MPPKRS_KODE_KEMENKES,
                    'kodeAhs' => $row->MPPKRS_KODE_AHS
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('master/mst_ppkrs');
        }
    }

    // search section
    function search()
    {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $ppkrs = $this->mst_ppkrs_model->get_mst_ppkrs_by_name($key);

            foreach ($ppkrs->result() as $row) {
                if ($row->MPPKRS_ISAKTIF == 0) {
                    $isaktif = '<span class="label label-important">Nonaktif</span>';
                } else {
                    $isaktif = '<span class="label label-success">Aktif</span>';
                }

                if ($row->MPPKRS_IS_BPJS == 0) {
                    $bpjs = '<span class="label label-important">Nonaktif</span>';
                }else {
                    $bpjs = '<span class="label label-success">Aktif</span>';
                }

                echo '<tr id="' . $row->MPPKRS_KODE . '" class="value">';
                echo '<td>' . $row->MPPKRS_KODE . '</td>';
                echo '<td>' . $row->MPPKRS_NAMA . '</td>';
                echo '<td>' . $row->MPPKRS_NOTELP . '</td>';
                echo '<td>' . $row->MPPKRS_EMAIL . '</td>';
                echo '<td>' . $row->MPPKRS_CP . '</td>';
                echo '<td>' . $row->RPR_NAMA . '</td>';
                echo '<td>' . $row->RKO_NAMA . '</td>';
                echo '<td>' . $row->MPPKRS_ALAMAT . '</td>';
                echo '<td>' . $row->RJPPK_NAMA . '</td>';
                echo '<td>' . $row->MPPKRS_KODE_KEMENKES . '</td>';
                echo '<td>' . $row->MPPKRS_KODE_AHS . '</td>';
                echo '<td>' . $bpjs . '</td>';
                echo '<td>' . $isaktif . '</td>';
                echo '</tr>';
            }
        } else {
            redirect('master/mst_ppkrs');
        }
    }

}
