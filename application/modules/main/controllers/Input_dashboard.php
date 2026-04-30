<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
error_reporting(E_ALL);
ini_set('display_error',1);
/**
 * Created 06/04/2021
 * TAUFIK ARDIANSYAH
 * http://mantis.simetris.net/bt/view.php?id=4916
 * http://mantis.simetris.net/bt/view.php?id=4917
 * 
 * 30/03/2023 : mulia menambah tab komplain
 */

class Input_dashboard extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->menu['top_menu'] = TRUE;
        $this->menu['title'] = 'DASHBOARD - Input Data';
        $this->menu['bootstrap3'] = TRUE;
        $this->menu['bootstrap3_simplex'] = TRUE;
        $this->load->model(array('main/input_dashboard_model', 'main/map_input_dashboard_model'));
        $this->user = $this->session->userdata('userid');

        $this->set_file_server_kode = array(
            'lhp' => '138',
            'tinjut_spi' => '139',
            'tinjut_pic' => '140',
        );
    }

    public function index()
    {
        $data['title'] = $this->menu['title'];
        $grup_list = $this->session->userdata('usergrouplist');
        $data['hak_akses'] = $this->map_input_dashboard_model->check_grup_list($grup_list);
        $this->render('main/view_input_dashboard.php', $data, $this->menu, false);
    }

    public function load_data()
    {
        $param = $this->input->get();
        $data = array();
        $db_data = $this->input_dashboard_model->get_data($param);
        if ($db_data->num_rows() > 0) {
            $data = $db_data->result();
        }
        echo json_encode($data);
    }

    public function search_data($param_local = array(), $return_format = 'json')
    {
        $param = $this->input->get();
        if ($param_local) {
            $param = $param_local;
        }
        $data = array();
        $db_data = $this->input_dashboard_model->search_data($param);
        if ($db_data->num_rows() > 0) {
            $data = $db_data->result();
        }

        if ($return_format == 'json') {
            echo json_encode($data);
        }
        if ($return_format = 'array') {
            return $data;
        }
    }

    public function save()
    {
        $response = array();
        if ($this->input->post()) {
            $segment = $this->input->post('segment');
            switch ($segment) {
                case 'parkir':
                    $this->load->library("form_validation");
                    $this->form_validation->set_rules('input_tgl', 'Tanggal', 'max_length[10]|required');
                    $this->form_validation->set_rules('input_jml_masuk', 'Jumlah Masuk', 'numeric|required');
                    $this->form_validation->set_rules('input_jml_keluar', 'Jumlah Keluar', 'numeric|required');
                    $this->form_validation->set_rules('input_jenis', 'Jenis', 'max_length[1]');
                    $this->form_validation->set_rules('input_kendaraan', 'Jenis', 'max_length[1]');
                    $this->form_validation->set_error_delimiters('<div>', '</div>');

                    $param['tgl_check'] = $this->input->post('input_tgl');
                    $param['jenis_check'] = $this->input->post('input_jenis');
                    $param['kendaraan_check'] = $this->input->post('input_kendaraan');
                    $param['id_check'] = $this->input->post('input_id');
                    $param['segment'] = $this->input->post('segment');

                    $data_checker = $this->input_dashboard_model->check_data($param);
                    if ($data_checker->num_rows() > 0) {
                        $compare_data = $data_checker->row_array();
                        if ($compare_data['LJPRS_ID'] == $param['id_check'] && $compare_data['LJPRS_JENIS_PARKIR'] == $param['jenis_check'] && $compare_data['LJPRS_JENIS_KENDARAAN'] == $param['kendaraan_check']) {
                            $pass = true;
                        } else {
                            $pass = false;
                        }
                    } else {
                        $pass = true;
                    }

                    if ($this->form_validation->run() == FALSE) {
                        $response = array("status" => 0, "msg" => '<div class="alert alert-danger">' . validation_errors() . '</div>');
                    } else {
                        if ($pass) {
                            $post_data = $this->input->post();
                            $save_data = $this->input_dashboard_model->save_data($post_data);
                            if ($save_data) {
                                $response = array("status" => 1, "msg" => '<div class="alert alert-success">Data berhasil disimpan</div>');
                            } else {
                                $response = array("status" => 0, "msg" => '<div class="alert alert-danger">Data gagal disimpan. Silahkan hubungi Administrator</div>');
                            }
                        } else {
                            $response = array("status" => 0, "msg" => '<div class="alert alert-danger">Data tanggal ' . $param['tgl_check'] . ' dan jenis data yang dimasukan sudah ada dalam database, silahkah edit atau hapus terlebih dahulu</div>');
                        }
                    }

                    echo json_encode($response);

                    break;
                case 'laundry':
                    $this->load->library("form_validation");
                    $this->form_validation->set_rules('input_tgl', 'Tanggal', 'max_length[10]|required');
                    $this->form_validation->set_rules('input_jml_pelanggan', 'Jumlah Pelanggan', 'numeric|required');
                    $this->form_validation->set_rules('input_jml_laundry', 'Jumlah Laundry (kg)', 'numeric|required');
                    $this->form_validation->set_error_delimiters('<div>', '</div>');

                    $param['tgl_check'] = $this->input->post('input_tgl');
                    $param['id_check'] = $this->input->post('input_id');
                    $param['segment'] = $this->input->post('segment');
                    $data_checker = $this->input_dashboard_model->check_data($param);
                    if ($data_checker->num_rows() > 0) {
                        $compare_data = $data_checker->row_array();
                        if ($compare_data['LJTL_ID'] == $param['id_check']) {
                            $pass = true;
                        } else {
                            $pass = false;
                        }
                    } else {
                        $pass = true;
                    }

                    if ($this->form_validation->run() == FALSE) {
                        $response = array("status" => 0, "msg" => '<div class="alert alert-danger">' . validation_errors() . '</div>');
                    } else {
                        if ($pass) {
                            $post_data = $this->input->post();
                            $save_data = $this->input_dashboard_model->save_data($post_data);
                            if ($save_data) {
                                $response = array("status" => 1, "msg" => '<div class="alert alert-success">Data berhasil disimpan</div>');
                            } else {
                                $response = array("status" => 0, "msg" => '<div class="alert alert-danger">Data gagal disimpan. Silahkan hubungi Administrator</div>');
                            }
                        } else {
                            $response = array("status" => 0, "msg" => '<div class="alert alert-danger">Data tanggal ' . $param['tgl_check'] . ' sudah ada dalam database, silahkah edit atau hapus terlebih dahulu</div>');
                        }
                    }

                    echo json_encode($response);

                    break;
                case 'fotocopy':
                    $this->load->library("form_validation");
                    $this->form_validation->set_rules('input_tgl', 'Tanggal', 'max_length[10]|required');
                    $this->form_validation->set_rules('input_jml_lembar', 'Jumlah Lembar', 'numeric|required');
                    $this->form_validation->set_error_delimiters('<div>', '</div>');

                    $param['tgl_check'] = $this->input->post('input_tgl');
                    $param['id_check'] = $this->input->post('input_id');
                    $param['segment'] = $this->input->post('segment');
                    $data_checker = $this->input_dashboard_model->check_data($param);
                    if ($data_checker->num_rows() > 0) {
                        $compare_data = $data_checker->row_array();
                        if ($compare_data['LJTF_ID'] == $param['id_check']) {
                            $pass = true;
                        } else {
                            $pass = false;
                        }
                    } else {
                        $pass = true;
                    }

                    if ($this->form_validation->run() == FALSE) {
                        $response = array("status" => 0, "msg" => '<div class="alert alert-danger">' . validation_errors() . '</div>');
                    } else {
                        if ($pass) {
                            $post_data = $this->input->post();
                            $save_data = $this->input_dashboard_model->save_data($post_data);
                            if ($save_data) {
                                $response = array("status" => 1, "msg" => '<div class="alert alert-success">Data berhasil disimpan</div>');
                            } else {
                                $response = array("status" => 0, "msg" => '<div class="alert alert-danger">Data gagal disimpan. Silahkan hubungi Administrator</div>');
                            }
                        } else {
                            $response = array("status" => 0, "msg" => '<div class="alert alert-danger">Data tanggal ' . $param['tgl_check'] . ' sudah ada dalam database, silahkah edit atau hapus terlebih dahulu</div>');
                        }
                    }

                    echo json_encode($response);

                    break;
                case 'ruang_tunggu':
                    $this->load->library("form_validation");
                    $this->form_validation->set_rules('input_tgl', 'Tanggal', 'max_length[10]|required');
                    $this->form_validation->set_rules('input_jml_pengguna', 'Jumlah Pengguna', 'numeric|required');
                    $this->form_validation->set_error_delimiters('<div>', '</div>');

                    $param['tgl_check'] = $this->input->post('input_tgl');
                    $param['id_check'] = $this->input->post('input_id');
                    $param['segment'] = $this->input->post('segment');
                    $data_checker = $this->input_dashboard_model->check_data($param);
                    if ($data_checker->num_rows() > 0) {
                        $compare_data = $data_checker->row_array();
                        if ($compare_data['LJRTP_ID'] == $param['id_check']) {
                            $pass = true;
                        } else {
                            $pass = false;
                        }
                    } else {
                        $pass = true;
                    }

                    if ($this->form_validation->run() == FALSE) {
                        $response = array("status" => 0, "msg" => '<div class="alert alert-danger">' . validation_errors() . '</div>');
                    } else {
                        if ($pass) {
                            $post_data = $this->input->post();
                            $save_data = $this->input_dashboard_model->save_data($post_data);
                            if ($save_data) {
                                $response = array("status" => 1, "msg" => '<div class="alert alert-success">Data berhasil disimpan</div>');
                            } else {
                                $response = array("status" => 0, "msg" => '<div class="alert alert-danger">Data gagal disimpan. Silahkan hubungi Administrator</div>');
                            }
                        } else {
                            $response = array("status" => 0, "msg" => '<div class="alert alert-danger">Data tanggal ' . $param['tgl_check'] . ' sudah ada dalam database, silahkah edit atau hapus terlebih dahulu</div>');
                        }
                    }

                    echo json_encode($response);

                    break;
                case 'penghuni_ruang_tunggu':
                    $this->load->library("form_validation");
                    $this->form_validation->set_rules('input_tgl', 'Tanggal', 'max_length[10]|required');
                    $this->form_validation->set_rules('input_jml_penghuni', 'Jumlah Penghuni', 'numeric|required');
                    $this->form_validation->set_error_delimiters('<div>', '</div>');

                    $param['tgl_check'] = $this->input->post('input_tgl');
                    $param['id_check'] = $this->input->post('input_id');
                    $param['segment'] = $this->input->post('segment');
                    $data_checker = $this->input_dashboard_model->check_data($param);
                    if ($data_checker->num_rows() > 0) {
                        $compare_data = $data_checker->row_array();
                        if ($compare_data['LJPRP_ID'] == $param['id_check']) {
                            $pass = true;
                        } else {
                            $pass = false;
                        }
                    } else {
                        $pass = true;
                    }

                    if ($this->form_validation->run() == FALSE) {
                        $response = array("status" => 0, "msg" => '<div class="alert alert-danger">' . validation_errors() . '</div>');
                    } else {
                        if ($pass) {
                            $post_data = $this->input->post();
                            $save_data = $this->input_dashboard_model->save_data($post_data);
                            if ($save_data) {
                                $response = array("status" => 1, "msg" => '<div class="alert alert-success">Data berhasil disimpan</div>');
                            } else {
                                $response = array("status" => 0, "msg" => '<div class="alert alert-danger">Data gagal disimpan. Silahkan hubungi Administrator</div>');
                            }
                        } else {
                            $response = array("status" => 0, "msg" => '<div class="alert alert-danger">Data tanggal ' . $param['tgl_check'] . ' sudah ada dalam database, silahkah edit atau hapus terlebih dahulu</div>');
                        }
                    }

                    echo json_encode($response);

                    break;
                case 'limbah':
                    $this->load->library("form_validation");
                    $this->form_validation->set_rules('input_tgl', 'Tanggal', 'max_length[10]|required');
                    $this->form_validation->set_rules('input_jml_limbah_cair', 'Jumlah Limbah Cair', 'numeric|required');
                    $this->form_validation->set_rules('input_jml_limbah_padat_domestik', 'Jumlah Limbah Padat Domestik', 'numeric|required');
                    $this->form_validation->set_rules('input_jml_limbah_padat_infeksius', 'Jumlah Limbah Padat Infeksius', 'numeric|required');
                    $this->form_validation->set_error_delimiters('<div>', '</div>');

                    $param['tgl_check'] = $this->input->post('input_tgl');
                    $param['id_check'] = $this->input->post('input_id');
                    $param['segment'] = $this->input->post('segment');
                    $data_checker = $this->input_dashboard_model->check_data($param);
                    if ($data_checker->num_rows() > 0) {
                        $compare_data = $data_checker->row_array();
                        if ($compare_data['LJPL_ID'] == $param['id_check']) {
                            $pass = true;
                        } else {
                            $pass = false;
                        }
                    } else {
                        $pass = true;
                    }

                    if ($this->form_validation->run() == FALSE) {
                        $response = array("status" => 0, "msg" => '<div class="alert alert-danger">' . validation_errors() . '</div>');
                    } else {
                        if ($pass) {
                            $post_data = $this->input->post();
                            $save_data = $this->input_dashboard_model->save_data($post_data);
                            if ($save_data) {
                                $response = array("status" => 1, "msg" => '<div class="alert alert-success">Data berhasil disimpan</div>');
                            } else {
                                $response = array("status" => 0, "msg" => '<div class="alert alert-danger">Data gagal disimpan. Silahkan hubungi Administrator</div>');
                            }
                        } else {
                            $response = array("status" => 0, "msg" => '<div class="alert alert-danger">Data tanggal ' . $param['tgl_check'] . ' sudah ada dalam database, silahkah edit atau hapus terlebih dahulu</div>');
                        }
                    }

                    echo json_encode($response);

                    break;
                case 'air':
                    $this->load->library("form_validation");
                    $this->form_validation->set_rules('input_tgl', 'Tanggal', 'max_length[10]|required');
                    $this->form_validation->set_rules('input_jml_penggunaan_pdam', 'Jumlah Penggunaan PDAM', 'numeric|required');
                    $this->form_validation->set_rules('input_jml_penggunaan_air_bor', 'Jumlah Penggunaan Air Bor', 'numeric|required');
                    // $this->form_validation->set_rules('input_jml_penggunaan','Jumlah Penggunaan Air','numeric|required');
                    $this->form_validation->set_error_delimiters('<div>', '</div>');

                    $param['tgl_check'] = $this->input->post('input_tgl');
                    $param['id_check'] = $this->input->post('input_id');
                    $param['segment'] = $this->input->post('segment');
                    $data_checker = $this->input_dashboard_model->check_data($param);
                    if ($data_checker->num_rows() > 0) {
                        $compare_data = $data_checker->row_array();
                        if ($compare_data['LJPA_ID'] == $param['id_check']) {
                            $pass = true;
                        } else {
                            $pass = false;
                        }
                    } else {
                        $pass = true;
                    }

                    if ($this->form_validation->run() == FALSE) {
                        $response = array("status" => 0, "msg" => '<div class="alert alert-danger">' . validation_errors() . '</div>');
                    } else {
                        if ($pass) {
                            $post_data = $this->input->post();
                            $save_data = $this->input_dashboard_model->save_data($post_data);
                            if ($save_data) {
                                $response = array("status" => 1, "msg" => '<div class="alert alert-success">Data berhasil disimpan</div>');
                            } else {
                                $response = array("status" => 0, "msg" => '<div class="alert alert-danger">Data gagal disimpan. Silahkan hubungi Administrator</div>');
                            }
                        } else {
                            $response = array("status" => 0, "msg" => '<div class="alert alert-danger">Data tanggal ' . $param['tgl_check'] . ' sudah ada dalam database, silahkah edit atau hapus terlebih dahulu</div>');
                        }
                    }

                    echo json_encode($response);

                    break;
                case 'tirto':
                    $this->load->library("form_validation");
                    $this->form_validation->set_rules('input_tgl', 'Tanggal', 'max_length[10]|required');
                    $this->form_validation->set_rules('input_jml_distribusi', 'Jumlah Distribusi Tirto RS', 'numeric|required');
                    $this->form_validation->set_error_delimiters('<div>', '</div>');

                    $param['tgl_check'] = $this->input->post('input_tgl');
                    $param['id_check'] = $this->input->post('input_id');
                    $param['segment'] = $this->input->post('segment');
                    $data_checker = $this->input_dashboard_model->check_data($param);
                    if ($data_checker->num_rows() > 0) {
                        $compare_data = $data_checker->row_array();
                        if ($compare_data['LJDTRS_ID'] == $param['id_check']) {
                            $pass = true;
                        } else {
                            $pass = false;
                        }
                    } else {
                        $pass = true;
                    }

                    if ($this->form_validation->run() == FALSE) {
                        $response = array("status" => 0, "msg" => '<div class="alert alert-danger">' . validation_errors() . '</div>');
                    } else {
                        if ($pass) {
                            $post_data = $this->input->post();
                            $save_data = $this->input_dashboard_model->save_data($post_data);
                            if ($save_data) {
                                $response = array("status" => 1, "msg" => '<div class="alert alert-success">Data berhasil disimpan</div>');
                            } else {
                                $response = array("status" => 0, "msg" => '<div class="alert alert-danger">Data gagal disimpan. Silahkan hubungi Administrator</div>');
                            }
                        } else {
                            $response = array("status" => 0, "msg" => '<div class="alert alert-danger">Data tanggal ' . $param['tgl_check'] . ' sudah ada dalam database, silahkah edit atau hapus terlebih dahulu</div>');
                        }
                    }

                    echo json_encode($response);

                    break;
                case 'kunjungan_eksternal':
                    $this->load->library("form_validation");
                    $this->form_validation->set_rules('input_tgl', 'Tanggal', 'max_length[10]|required');
                    $this->form_validation->set_rules('input_jml_kunjungan', 'Jumlah Kunjungan Eksternal', 'numeric|required');
                    $this->form_validation->set_error_delimiters('<div>', '</div>');

                    $param['tgl_check'] = $this->input->post('input_tgl');
                    $param['id_check'] = $this->input->post('input_id');
                    $param['segment'] = $this->input->post('segment');
                    $data_checker = $this->input_dashboard_model->check_data($param);
                    if ($data_checker->num_rows() > 0) {
                        $compare_data = $data_checker->row_array();
                        if ($compare_data['LJKE_ID'] == $param['id_check']) {
                            $pass = true;
                        } else {
                            $pass = false;
                        }
                    } else {
                        $pass = true;
                    }

                    if ($this->form_validation->run() == FALSE) {
                        $response = array("status" => 0, "msg" => '<div class="alert alert-danger">' . validation_errors() . '</div>');
                    } else {
                        if ($pass) {
                            $post_data = $this->input->post();
                            $save_data = $this->input_dashboard_model->save_data($post_data);
                            if ($save_data) {
                                $response = array("status" => 1, "msg" => '<div class="alert alert-success">Data berhasil disimpan</div>');
                            } else {
                                $response = array("status" => 0, "msg" => '<div class="alert alert-danger">Data gagal disimpan. Silahkan hubungi Administrator</div>');
                            }
                        } else {
                            $response = array("status" => 0, "msg" => '<div class="alert alert-danger">Data tanggal ' . $param['tgl_check'] . ' sudah ada dalam database, silahkah edit atau hapus terlebih dahulu</div>');
                        }
                    }

                    echo json_encode($response);

                    break;
                case 'komplain':
                    $param['segment'] = $this->input->post('segment');
                    $param['input_id'] = $this->input->post('input_id');
                    $param['input_act'] = $this->input->post('input_act');
                    $param['input_tgl'] = $this->input->post('input_tgl');
                    $param['media_pengaduan'] = $this->input->post('media_pengaduan');
                    $param['jenis_pengaduan'] = $this->input->post('jenis_pengaduan');
                    $param['unit_instalasi'] = $this->input->post('unit_instalasi');
                    $param['nama_pic'] = $this->input->post('nama_pic');
                    $param['status_pengadu'] = $this->input->post('status_pengadu');
                    $param['cara_bayar'] = $this->input->post('cara_bayar');
                    $param['nama_pengadu'] = $this->input->post('nama_pengadu');
                    $param['no_hp_pengadu'] = $this->input->post('no_hp_pengadu');
                    $param['grading_pengaduan'] = $this->input->post('grading_pengaduan');
                    $param['status_selesai_pengaduan'] = $this->input->post('status_selesai_pengaduan');
                    $param['tgl_selesai_pengaduan'] = $this->input->post('tgl_selesai_pengaduan');
                    $param['keterangan_selesai_pengaduan'] = $this->input->post('keterangan_selesai_pengaduan');
                    $param['uraian_pengaduan'] = $this->input->post('uraian_pengaduan');

                    $this->load->library("form_validation");

                    $this->form_validation->set_rules('input_tgl', 'input tgl', 'required');
                    $this->form_validation->set_rules('media_pengaduan', 'media pengaduan', 'required');
                    $this->form_validation->set_rules('jenis_pengaduan', 'jenis pengaduan', 'required');
                    // $this->form_validation->set_rules('unit_instalasi','satker terkait', 'required');
                    // $this->form_validation->set_rules('nama_pic','nama pic', 'required');
                    $this->form_validation->set_rules('status_pengadu', 'status pengadu', 'required');
                    if ($param['status_pengadu'] == '1') {
                        $this->form_validation->set_rules('cara_bayar', 'Cara Bayar', 'required');
                    }
                    if ($param['no_hp_pengadu']) {
                        $this->form_validation->set_rules('no_hp_pengadu', 'No Hp Pengadu', 'callback_no_hp_valid');
                    }
                    $this->form_validation->set_rules('grading_pengaduan', 'grading pengaduan', 'required');
                    $this->form_validation->set_rules('status_selesai_pengaduan', 'status selesai pengaduan', 'required');
                    if ($param['status_selesai_pengaduan'] && $param['status selesai pengaduan'] == '1') {
                        $this->form_validation->set_rules('tgl_selesai_pengaduan', 'tgl selesai pengaduan', 'required');
                        $this->form_validation->set_rules('keterangan_selesai_pengaduan', 'keterangan selesai pengaduan', 'required');
                    }
                    $this->form_validation->set_rules('uraian_pengaduan', 'uraian pengaduan', 'required');
                    $this->form_validation->set_rules('segment', 'segment', 'required');

                    $this->form_validation->set_message('required', '{field} harus diisi.');
                    // $this->form_validation->set_error_delimiters('<div>', '</div>');

                    if ($this->form_validation->run() == FALSE) {
                        $response = array("status" => 0, "msg" => '<div class="alert alert-danger">' . validation_errors() . '</div>');
                    } else {
                        $save_data = $this->input_dashboard_model->save_data($param);
                        if ($save_data) {
                            $response = array("status" => 1, "msg" => '<div class="alert alert-success">Data berhasil disimpan</div>');
                        } else {
                            $response = array("status" => 0, "msg" => '<div class="alert alert-danger">Data gagal disimpan. Silahkan hubungi Administrator</div>');
                        }
                    }

                    echo json_encode($response);

                    break;

                case 'pkpt':
                    $response = array(
                        "status" => 0,
                        "msg" => '<div class="alert alert-danger">Data gagal disimpan. Terjadi kesalahan.</div>'
                    );

                    $param['nama_file_lhp'] = '';
                    $param['nama_file_tinjut_spi'] = '';
                    $param['nama_file_tinjut_pic'] = '';

                    if (!empty($_FILES['upload_lhp']['type'])) {
                        $filetype = strtolower($_FILES['upload_lhp']['type']);
                        if ($filetype != 'application/pdf') {
                            $response['msg'] = '<div class="alert alert-danger">File hanya boleh bertipe PDF.</div>';
                            echo json_encode($response);
                            return FALSE;
                        } else {
                            $dataServer = getSettingFileSharingServer($this->set_file_server_kode['lhp'], 'kodeVar');
                            // echo '<pre>';var_dump($dataServer);echo '<pre>';die();
                            if ($dataServer) {
                                $file = $_FILES['upload_lhp'];
                                $tmp_file = $file['tmp_name'];
                                $milliseconds = round(microtime(TRUE) * 1000);
                                $date = date('Ymd_his', time());
                                $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
                                $file_name = $milliseconds . '_' . $date . '_' . 'file_lhp' . '.' . $ext;

                                // put file to FTP server
                                $putFile = sendToFTP($dataServer['SFSSERV_LOKASI_SERVER'], $dataServer['SFSSERV_USERNAME'], $dataServer['SFSSERV_PASSWORD'], $dataServer['SFSSERV_PORT'], $dataServer['SFSSERV_FOLDER'], $file_name, $tmp_file, FALSE, FALSE, FALSE);

                                if ($putFile['status']) {
                                    $param['nama_file_lhp'] = $file_name;
                                } else {
                                    $response['msg'] = 'Terjadi kesalahan dengan pesan : ' . $putFile['message'];

                                    echo json_encode($response);
                                    return FALSE;
                                }
                            } else {
                                $response['msg'] = 'Pengaturan FTP tidak ditemukan. Data dokumen belum disimpan!';

                                echo json_encode($response);
                                return FALSE;
                            }
                        }
                    }

                    if (!empty($_FILES['upload_tinjut_spi']['type'])) {
                        $filetype = strtolower($_FILES['upload_tinjut_spi']['type']);
                        if ($filetype != 'application/pdf') {
                            $response['msg'] = '<div class="alert alert-danger">File hanya boleh bertipe PDF.</div>';
                            echo json_encode($response);
                            return FALSE;
                        } else {
                            $dataServer = getSettingFileSharingServer($this->set_file_server_kode['tinjut_spi'], 'kodeVar');

                            if ($dataServer) {
                                $file = $_FILES['upload_tinjut_spi'];
                                $tmp_file = $file['tmp_name'];
                                $milliseconds = round(microtime(TRUE) * 1000);
                                $date = date('Ymd_his', time());
                                $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
                                $file_name = $milliseconds . '_' . $date . '_' . 'file_tinjut_spi' . '.' . $ext;

                                // put file to FTP server
                                $putFile = sendToFTP($dataServer['SFSSERV_LOKASI_SERVER'], $dataServer['SFSSERV_USERNAME'], $dataServer['SFSSERV_PASSWORD'], $dataServer['SFSSERV_PORT'], $dataServer['SFSSERV_FOLDER'], $file_name, $tmp_file, FALSE, FALSE, FALSE);

                                if ($putFile['status']) {
                                    $param['nama_file_tinjut_spi'] = $file_name;
                                } else {
                                    $response['msg'] = 'Terjadi kesalahan dengan pesan : ' . $putFile['message'];

                                    echo json_encode($response);
                                    return FALSE;
                                }
                            } else {
                                $response['msg'] = 'Pengaturan FTP tidak ditemukan. Data dokumen belum disimpan!';

                                echo json_encode($response);
                                return FALSE;
                            }
                        }
                    }

                    if (!empty($_FILES['upload_tinjut_pic']['type'])) {
                        $filetype = strtolower($_FILES['upload_tinjut_pic']['type']);
                        if ($filetype != 'application/pdf') {
                            $response['msg'] = '<div class="alert alert-danger">File hanya boleh bertipe PDF.</div>';
                            echo json_encode($response);
                            return FALSE;
                        } else {
                            $dataServer = getSettingFileSharingServer($this->set_file_server_kode['tinjut_pic'], 'kodeVar');

                            if ($dataServer) {
                                $file = $_FILES['upload_tinjut_pic'];
                                $tmp_file = $file['tmp_name'];
                                $milliseconds = round(microtime(TRUE) * 1000);
                                $date = date('Ymd_his', time());
                                $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
                                $file_name = $milliseconds . '_' . $date . '_' . 'file_tinjut_pic' . '.' . $ext;

                                // put file to FTP server
                                $putFile = sendToFTP($dataServer['SFSSERV_LOKASI_SERVER'], $dataServer['SFSSERV_USERNAME'], $dataServer['SFSSERV_PASSWORD'], $dataServer['SFSSERV_PORT'], $dataServer['SFSSERV_FOLDER'], $file_name, $tmp_file, FALSE, FALSE, FALSE);

                                if ($putFile['status']) {
                                    $param['nama_file_tinjut_pic'] = $file_name;
                                } else {
                                    $response['msg'] = 'Terjadi kesalahan dengan pesan : ' . $putFile['message'];

                                    echo json_encode($response);
                                    return FALSE;
                                }
                            } else {
                                $response['msg'] = 'Pengaturan FTP tidak ditemukan. Data dokumen belum disimpan!';

                                echo json_encode($response);
                                return FALSE;
                            }
                        }
                    }

                    $param['segment'] = $this->input->post('segment');
                    $param['input_id'] = $this->input->post('input_id');
                    $param['input_act'] = $this->input->post('input_act');
                    $param['input_tgl'] = $this->input->post('input_tgl');
                    $param['select_pkpt'] = $this->input->post('select_pkpt');
                    $param['input_tgl'] = $this->input->post('input_tgl');
                    $param['temuan'] = $this->input->post('temuan');
                    $param['unit_instalasi'] = $this->input->post('unit_instalasi');
                    $param['status_selesai'] = $this->input->post('status_selesai');
                    $param['keterangan_selesai'] = $this->input->post('keterangan_selesai');

                    $this->load->library("form_validation");
                    $this->form_validation->set_rules('input_tgl', 'input tgl', 'required');
                    $this->form_validation->set_rules('select_pkpt', 'Sumber PKPT', 'required');
                    $this->form_validation->set_rules('temuan', 'keterangan temuan', 'required');
                    $this->form_validation->set_rules('unit_instalasi', 'instalasi pic', 'required');
                    $this->form_validation->set_rules('status_selesai', 'status selesai', 'required');
                    $this->form_validation->set_rules('keterangan_selesai', 'keterangan selesai', 'callback_keterangan_selesai_pkpt');
                    $this->form_validation->set_message('required', '{field} harus diisi.');
                    if ($this->form_validation->run() == FALSE) {
                        $response = array("status" => 0, "msg" => '<div class="alert alert-danger">' . validation_errors() . '</div>');
                    } else {
                        $save_data = $this->input_dashboard_model->save_data($param);
                        if ($save_data) {
                            $response = array("status" => 1, "msg" => '<div class="alert alert-success">Data berhasil disimpan</div>');
                        } else {
                            $response = array("status" => 0, "msg" => '<div class="alert alert-danger">Data gagal disimpan. Silahkan hubungi Administrator</div>');
                        }
                    }

                    echo json_encode($response);
                    break;
                case "manajemen_resiko":
                    $param['segment'] = $this->input->post("segment");
                    $param['input_id'] = $this->input->post("input_id");
                    $param['input_act'] = $this->input->post("input_act");
                    $param['pernyataan_resiko'] = $this->input->post("pernyataan_resiko");
                    $param['tahun_resiko'] = $this->input->post("tahun_resiko");
                    $param['unit_instalasi'] = $this->input->post("unit_instalasi");
                    $param['skor_dampak_awal'] = $this->input->post("skor_dampak_awal");
                    $param['skor_probabilitas_awal'] = $this->input->post("skor_probabilitas_awal");
                    $param['skoring_awal'] = $param['skor_dampak_awal'] && $param['skor_probabilitas_awal'] ? $param['skor_dampak_awal'] * $param['skor_probabilitas_awal'] : '';
                    $param['skor_dampak_tw1'] = $this->input->post("skor_dampak_tw1");
                    $param['skor_probabilitas_tw1'] = $this->input->post("skor_probabilitas_tw1");
                    $param['skoring_tw1'] = $param['skor_dampak_tw1'] && $param['skor_probabilitas_tw1'] ? $param['skor_dampak_tw1'] * $param['skor_probabilitas_tw1'] : '';
                    $param['skor_dampak_tw2'] = $this->input->post("skor_dampak_tw2");
                    $param['skor_probabilitas_tw2'] = $this->input->post("skor_probabilitas_tw2");
                    $param['skoring_tw2'] = $param['skor_dampak_tw2'] && $param['skor_probabilitas_tw2'] ? $param['skor_dampak_tw2'] * $param['skor_probabilitas_tw2'] : '';
                    $param['skor_dampak_tw3'] = $this->input->post("skor_dampak_tw3");
                    $param['skor_probabilitas_tw3'] = $this->input->post("skor_probabilitas_tw3");
                    $param['skoring_tw3'] = $param['skor_dampak_tw3'] && $param['skor_probabilitas_tw3'] ? $param['skor_dampak_tw3'] * $param['skor_probabilitas_tw3'] : '';
                    $param['skor_dampak_tw4'] = $this->input->post("skor_dampak_tw4");
                    $param['skor_probabilitas_tw4'] = $this->input->post("skor_probabilitas_tw4") ? $this->input->post("skor_probabilitas_tw4") : 0;
                    $param['skoring_tw4'] = $param['skor_dampak_tw4'] && $param['skor_probabilitas_tw4'] ? $param['skor_dampak_tw4'] * $param['skor_probabilitas_tw4'] : '';

                    $this->load->library("form_validation");
                    $this->form_validation->set_rules('pernyataan_resiko', 'Pernyataan Risiko', 'required');
                    $this->form_validation->set_rules('tahun_resiko', 'Tahun Risiko', 'required|callback_is_duplikat_input_manajemen_resiko');
                    $this->form_validation->set_rules('unit_instalasi', 'Pernyataan Risiko', 'required');
                    $this->form_validation->set_rules('skor_dampak_awal', 'dampak awal', 'integer|less_than_equal_to[5]');
                    $this->form_validation->set_rules('skor_probabilitas_awal', 'probabilitas awal', 'integer|less_than_equal_to[5]');
                    $this->form_validation->set_rules('skor_dampak_tw1', 'dampak TW1', 'integer|less_than_equal_to[5]');
                    $this->form_validation->set_rules('skor_probabilitas_tw1', 'probabilitas TW1', 'integer|less_than_equal_to[5]');
                    $this->form_validation->set_rules('skor_dampak_tw2', 'dampak TW2', 'integer|less_than_equal_to[5]');
                    $this->form_validation->set_rules('skor_probabilitas_tw2', 'probabilitas TW2', 'integer|less_than_equal_to[5]');
                    $this->form_validation->set_rules('skor_dampak_tw3', 'dampak TW3', 'integer|less_than_equal_to[5]');
                    $this->form_validation->set_rules('skor_probabilitas_tw3', 'probabilitas TW3', 'integer|less_than_equal_to[5]');
                    $this->form_validation->set_rules('skor_dampak_tw4', 'dampak TW4', 'integer|less_than_equal_to[5]');
                    $this->form_validation->set_rules('skor_probabilitas_tw4', 'probabilitas TW4', 'integer|less_than_equal_to[5]');

                    $this->form_validation->set_message('integer', '{field} hanya boleh bilangan bulat.');
                    $this->form_validation->set_message('required', '{field} harus diisi.');
                    $this->form_validation->set_message('less_than_equal_to', '{field} paling tinggi adalah 5.');
                    if ($this->form_validation->run() == FALSE) {
                        $response = array("status" => 0, "msg" => '<div class="alert alert-danger">' . validation_errors() . '</div>');
                    } else {
                        $save_data = $this->input_dashboard_model->save_data($param);
                        if ($save_data) {
                            $response = array("status" => 1, "msg" => '<div class="alert alert-success">Data berhasil disimpan</div>');
                        } else {
                            $response = array("status" => 0, "msg" => '<div class="alert alert-danger">Data gagal disimpan. Silahkan hubungi Administrator</div>');
                        }
                    }
                    echo json_encode($response);

                    break;
                case "manajemen_resiko_rs":
                    $param['segment'] = $this->input->post("segment");
                    $param['input_id'] = $this->input->post("input_id");
                    $param['input_act'] = $this->input->post("input_act");
                    $param['pernyataan_resiko'] = $this->input->post("pernyataan_resiko");
                    $param['tahun_resiko'] = $this->input->post("tahun_resiko");
                    $param['skor_dampak_awal'] = $this->input->post("skor_dampak_awal");
                    $param['skor_probabilitas_awal'] = $this->input->post("skor_probabilitas_awal");
                    $param['skoring_awal'] = $param['skor_dampak_awal'] && $param['skor_probabilitas_awal'] ? $param['skor_dampak_awal'] * $param['skor_probabilitas_awal'] : '';
                    $param['skor_dampak_tw1'] = $this->input->post("skor_dampak_tw1");
                    $param['skor_probabilitas_tw1'] = $this->input->post("skor_probabilitas_tw1");
                    $param['skoring_tw1'] = $param['skor_dampak_tw1'] && $param['skor_probabilitas_tw1'] ? $param['skor_dampak_tw1'] * $param['skor_probabilitas_tw1'] : '';
                    $param['skor_dampak_tw2'] = $this->input->post("skor_dampak_tw2");
                    $param['skor_probabilitas_tw2'] = $this->input->post("skor_probabilitas_tw2");
                    $param['skoring_tw2'] = $param['skor_dampak_tw2'] && $param['skor_probabilitas_tw2'] ? $param['skor_dampak_tw2'] * $param['skor_probabilitas_tw2'] : '';
                    $param['skor_dampak_tw3'] = $this->input->post("skor_dampak_tw3");
                    $param['skor_probabilitas_tw3'] = $this->input->post("skor_probabilitas_tw3");
                    $param['skoring_tw3'] = $param['skor_dampak_tw3'] && $param['skor_probabilitas_tw3'] ? $param['skor_dampak_tw3'] * $param['skor_probabilitas_tw3'] : '';
                    $param['skor_dampak_tw4'] = $this->input->post("skor_dampak_tw4");
                    $param['skor_probabilitas_tw4'] = $this->input->post("skor_probabilitas_tw4") ? $this->input->post("skor_probabilitas_tw4") : 0;
                    $param['skoring_tw4'] = $param['skor_dampak_tw4'] && $param['skor_probabilitas_tw4'] ? $param['skor_dampak_tw4'] * $param['skor_probabilitas_tw4'] : '';

                    $this->load->library("form_validation");
                    $this->form_validation->set_rules('pernyataan_resiko', 'Pernyataan Resiko', 'required');
                    $this->form_validation->set_rules('tahun_resiko', 'Tahun Risiko', 'required|callback_is_duplikat_input_manajemen_resiko');
                    $this->form_validation->set_rules('skor_dampak_awal', 'dampak awal', 'integer|less_than_equal_to[5]');
                    $this->form_validation->set_rules('skor_probabilitas_awal', 'probabilitas awal', 'integer|less_than_equal_to[5]');
                    $this->form_validation->set_rules('skor_dampak_tw1', 'dampak TW1', 'integer|less_than_equal_to[5]');
                    $this->form_validation->set_rules('skor_probabilitas_tw1', 'probabilitas TW1', 'integer|less_than_equal_to[5]');
                    $this->form_validation->set_rules('skor_dampak_tw2', 'dampak TW2', 'integer|less_than_equal_to[5]');
                    $this->form_validation->set_rules('skor_probabilitas_tw2', 'probabilitas TW2', 'integer|less_than_equal_to[5]');
                    $this->form_validation->set_rules('skor_dampak_tw3', 'dampak TW3', 'integer|less_than_equal_to[5]');
                    $this->form_validation->set_rules('skor_probabilitas_tw3', 'probabilitas TW3', 'integer|less_than_equal_to[5]');
                    $this->form_validation->set_rules('skor_dampak_tw4', 'dampak TW4', 'integer|less_than_equal_to[5]');
                    $this->form_validation->set_rules('skor_probabilitas_tw4', 'probabilitas TW4', 'integer|less_than_equal_to[5]');

                    $this->form_validation->set_message('integer', '{field} hanya boleh bilangan bulat.');
                    $this->form_validation->set_message('required', '{field} harus diisi.');
                    $this->form_validation->set_message('less_than_equal_to', '{field} paling tinggi adalah 5.');
                    if ($this->form_validation->run() == FALSE) {
                        $response = array("status" => 0, "msg" => '<div class="alert alert-danger">' . validation_errors() . '</div>');
                    } else {
                        $save_data = $this->input_dashboard_model->save_data($param);
                        if ($save_data) {
                            $response = array("status" => 1, "msg" => '<div class="alert alert-success">Data berhasil disimpan</div>');
                        } else {
                            $response = array("status" => 0, "msg" => '<div class="alert alert-danger">Data gagal disimpan. Silahkan hubungi Administrator</div>');
                        }
                    }
                    echo json_encode($response);

                    break;
                case 'hasil_survey_pelanggan':
                    $this->load->library("form_validation");
                    $this->form_validation->set_rules('input_tgl', 'Tanggal', 'max_length[10]|required');
                    $this->form_validation->set_rules('input_jenis_unit', 'Jenis unit', 'numeric|required');
                    $this->form_validation->set_rules('mst_unit_msu', 'Kode unit', 'required');
                    $this->form_validation->set_error_delimiters('<div>', '</div>');

                    $param['tgl_check'] = $this->input->post('input_tgl');
                    $param['jenis_check'] = $this->input->post('input_jenis_unit');
                    $param['mst_unit_msu_check'] = $this->input->post('mst_unit_msu');
                    $param['id_check'] = $this->input->post('input_id');
                    $param['segment'] = $this->input->post('segment');

                    $pass = true;
                    $data_checker = $this->input_dashboard_model->check_data($param);
                    if ($data_checker->num_rows() > 0) {
                            $compare_data = $data_checker->row_array();
                            if($compare_data['TGL'] == '01-'.$param['tgl_check'] && ( $compare_data['MST_UNIT_MSU_KODE'] == $param['mst_unit_msu_check'] || $compare_data['MST_UNIT_INST_MINS_KODE'] == $param['mst_unit_msu_check'] )){
                                $pass = false;
                            }
                            // if($compare_data['LHSP_ID'] == $param['id_check'] && $compare_data['LJPRS_JENIS_PARKIR'] == $param['jenis_check'] && $compare_data['LJPRS_JENIS_KENDARAAN'] == $param['kendaraan_check']){
                            //     $pass = true;
                            // }else{
                            //     $pass = false;
                            // }
                    }else{
                        $pass = true;
                    }
                    
                    if ($this->form_validation->run() == FALSE) {
                        $response = array("status" => 0, "msg" => '<div class="alert alert-danger">' . validation_errors() . '</div>');
                    } else {
                        if ($pass) {
                            $post_data = $this->input->post();
                            $save_data = $this->input_dashboard_model->save_data($post_data);
                            if ($save_data) {
                                $response = array("status" => 1, "msg" => '<div class="alert alert-success">Data berhasil disimpan</div>');
                            } else {
                                $response = array("status" => 0, "msg" => '<div class="alert alert-danger">Data gagal disimpan. Silahkan hubungi Administrator</div>');
                            }
                        } else {
                            $response = array("status" => 0, "msg" => '<div class="alert alert-danger">Data Jenis Unit/Instalasi tanggal ' . $param['tgl_check'] . ' dan jenis data yang dimasukan sudah ada dalam database, silahkah edit atau hapus terlebih dahulu</div>');
                        }
                    }
                    echo json_encode($response);

                    break;
                default:
                    $response = array("status" => 0, "msg" => '<div class="alert alert-danger">Segment Tidak Diketahui. Silahkan hubungi Administrator</div>');
                    echo json_encode($response);
            }
        }
    }

    public function is_duplikat_input_manajemen_resiko($value)
    {
        $param['input_id'] = $this->input->post("input_id");
        $param['pernyataan_resiko'] = $this->input->post("pernyataan_resiko");
        $param['tahun_resiko'] = $this->input->post("tahun_resiko");
        $param['unit_instalasi'] = $this->input->post("unit_instalasi");

        $is_duplikat = $this->input_dashboard_model->is_duplikat_input_manajemen_resiko($param);

        if ($is_duplikat) {
            $this->form_validation->set_message('is_duplikat_input_manajemen_resiko', 'Tidak dapat disimpan !!! Data yang akan diinput sudah ada, mohon cek kembali.');
            return FALSE;
        }
        return TRUE;
    }

    public function no_hp_valid($value)
    {
        $handphone = $value;
        $handphone = str_replace('+62', '08', $handphone);
        $is_number_only = ctype_digit($handphone);
        if (!$is_number_only) {
            $this->form_validation->set_message('no_hp_valid', 'no hp hanya boleh berisi angka');
            return FALSE;
        }
        $jumlah_digit_handphone = strlen($handphone);
        if ($jumlah_digit_handphone < 9) {
            $this->form_validation->set_message('no_hp_valid', 'no hp minimal 9 angka');
            return FALSE;
        }
        if ($jumlah_digit_handphone > 13) {
            $this->form_validation->set_message('no_hp_valid', 'no hp maksimal 13 angka');
            return FALSE;
        }
        $first_digit = substr($handphone, 0, 2);
        if ($first_digit != '08') {
            $this->form_validation->set_message('no_hp_valid', 'no hp hanya bisa berawalan +62 atau 08');
            return FALSE;
        }

        return TRUE;
    }

    public function keterangan_selesai_pkpt()
    {
        $status_selesai = $this->input->post("status_selesai");
        $keterangan_selesai = $this->input->post('keterangan_selesai');
        $return = TRUE;
        if ($status_selesai == '1') {
            if (empty($keterangan_selesai)) {
                $this->form_validation->set_message('keterangan_selesai_pkpt', 'jika status selesai sudah selesai maka harus diisi keterangan selesainya');
                $return = FALSE;
            }
        }
        return $return;
    }

    public function verif()
    {
        if ($this->input->post('id')) {
            $id = $this->input->post('id');
            $segment = $this->input->post('segment');
            $verif = $this->input_dashboard_model->verif_data($id, $segment);
            echo (int)$verif;
        }
    }

    public function delete()
    {
        if ($this->input->post('id')) {
            $id = $this->input->post('id');
            $segment = $this->input->post('segment');
            $delete = $this->input_dashboard_model->delete_data($id, $segment);
            echo (int)$delete;
        }
    }

    public function get_new_id()
    {
        $segment = $this->input->post('segment');
        $new_id = $this->input_dashboard_model->get_id($segment);

        $re_data = array(
            'newCode' => $new_id,
        );
        echo json_encode($re_data);
    }

    public function map_input_dashboard()
    {
        $data['title'] = 'MASTER MAP INPUT DASHBOARD PER GRUP';
        $this->render('main/view_map_input_dashboard.php', $data, $this->menu, false);
    }


    //load template
    public function template_parkir()
    {
        $data['title'] = 'Input Data Parkir';
        $segment = '1';
        $grup_list = $this->session->userdata('usergrouplist');
        $data['detail_akses'] = $this->map_input_dashboard_model->check_grup_list($grup_list, $segment);
        $this->load->view('main/input_template/view_input_parkir.php', $data);
    }

    public function template_laundry()
    {
        $data['title'] = 'Input Data Laundry';
        $segment = '2';
        $grup_list = $this->session->userdata('usergrouplist');
        $data['detail_akses'] = $this->map_input_dashboard_model->check_grup_list($grup_list, $segment);
        $this->load->view('main/input_template/view_input_laundry.php', $data);
    }

    public function template_fotocopy()
    {
        $data['title'] = 'Input Data Fotocopy';
        $segment = '3';
        $grup_list = $this->session->userdata('usergrouplist');
        $data['detail_akses'] = $this->map_input_dashboard_model->check_grup_list($grup_list, $segment);
        $this->load->view('main/input_template/view_input_fotocopy.php', $data);
    }

    public function template_ruang_tunggu()
    {
        $data['title'] = 'Input Data Ruang Tunggu Pasien';
        $segment = '4';
        $grup_list = $this->session->userdata('usergrouplist');
        $data['detail_akses'] = $this->map_input_dashboard_model->check_grup_list($grup_list, $segment);
        $this->load->view('main/input_template/view_input_ruang_tunggu.php', $data);
    }

    public function template_penghuni_ruang_tunggu()
    {
        $data['title'] = 'Input Data Penghuni Ruang Tunggu Pasien';
        $segment = '5';
        $grup_list = $this->session->userdata('usergrouplist');
        $data['detail_akses'] = $this->map_input_dashboard_model->check_grup_list($grup_list, $segment);
        $this->load->view('main/input_template/view_input_penghuni_ruang_tunggu.php', $data);
    }

    public function template_limbah()
    {
        $data['title'] = 'Input Data Pengolahan Limbah';
        $segment = '6';
        $grup_list = $this->session->userdata('usergrouplist');
        $data['detail_akses'] = $this->map_input_dashboard_model->check_grup_list($grup_list, $segment);
        $this->load->view('main/input_template/view_input_limbah.php', $data);
    }

    public function template_air()
    {
        $data['title'] = 'Input Data Penggunaan Air Bersih';
        $segment = '7';
        $grup_list = $this->session->userdata('usergrouplist');
        $data['detail_akses'] = $this->map_input_dashboard_model->check_grup_list($grup_list, $segment);
        $this->load->view('main/input_template/view_input_air.php', $data);
    }

    public function template_tirto()
    {
        $data['title'] = 'Input Data Distribusi Tirto RS';
        $segment = '8';
        $grup_list = $this->session->userdata('usergrouplist');
        $data['detail_akses'] = $this->map_input_dashboard_model->check_grup_list($grup_list, $segment);
        $this->load->view('main/input_template/view_input_tirto.php', $data);
    }

    public function template_kunjungan_eksternal()
    {
        $data['title'] = 'Input Data Kunjungan Eksternal';
        $segment = '9';
        $grup_list = $this->session->userdata('usergrouplist');
        $data['detail_akses'] = $this->map_input_dashboard_model->check_grup_list($grup_list, $segment);
        $this->load->view('main/input_template/view_input_kunjungan_eksternal.php', $data);
    }

    public function template_komplain()
    {
        $this->load->helper(array('input_dashboard_helper', 'all_registrasi_helper'));
        $data['title'] = 'Input Komplain';
        $segment = '10';
        $grup_list = $this->session->userdata('usergrouplist');
        $data['detail_akses'] = $this->map_input_dashboard_model->check_grup_list($grup_list, $segment);

        $this->load->view('main/input_template/view_input_komplain.php', $data);
    }

    public function template_pkpt()
    {
        $this->load->helper(array('input_dashboard_helper', 'all_registrasi_helper'));
        $data['title'] = 'Input PKPT';
        $segment = '11';
        $grup_list = $this->session->userdata('usergrouplist');
        $data['detail_akses'] = $this->map_input_dashboard_model->check_grup_list($grup_list, $segment);

        $this->load->view('main/input_template/view_input_pkpt.php', $data);
    }

    public function template_manajemen_resiko()
    {
        $this->load->helper(array('input_dashboard_helper', 'all_registrasi_helper'));
        $data['title'] = 'Input Manajemen Risiko';
        $data['segment'] = 'manajemen_resiko';
        $segment = '12';
        $grup_list = $this->session->userdata('usergrouplist');
        $data['detail_akses'] = $this->map_input_dashboard_model->check_grup_list($grup_list, $segment);

        $this->load->view('main/input_template/view_input_manajemen_resiko.php', $data);
    }

    public function template_manajemen_resiko_rs()
    {
        $this->load->helper(array('input_dashboard_helper', 'all_registrasi_helper'));
        $data['title'] = 'Input Manajemen Risiko RS';
        $data['segment'] = 'manajemen_resiko_rs';
        $segment = '13';
        $grup_list = $this->session->userdata('usergrouplist');
        $data['detail_akses'] = $this->map_input_dashboard_model->check_grup_list($grup_list, $segment);

        $this->load->view('main/input_template/view_input_manajemen_resiko_rs.php', $data);
    }

    public function template_hasil_survey_pelanggan()
    {
        $this->load->helper(array('input_dashboard_helper', 'all_registrasi_helper'));
        $data['title'] = 'Hasil Survey Pelanggan';
        $data['segment'] = 'hasil_survey_pelanggan';
        $segment = '14';
        $grup_list = $this->session->userdata('usergrouplist');
        $data['detail_akses'] = $this->map_input_dashboard_model->check_grup_list($grup_list, $segment);
        $this->load->view('main/input_template/view_input_hasil_survey_pelanggan.php', $data);
    }

    //map hak akses
    public function load_data_grup()
    {
        $data = array();
        $filter = $this->input->get('filter');
        $db_data = $this->map_input_dashboard_model->load_data_grup($filter);
        if ($db_data->num_rows() > 0) {
            $data = $db_data->result();
        }

        echo json_encode($data);
    }

    public function load_data_akses()
    {
        $data = array();
        $id = $this->input->get('ID');
        if ($id != 'all') {
            $data_akses_setting = $this->map_input_dashboard_model->load_data_akses_setting($id);

            if ($data_akses_setting->num_rows() > 0) {
                $data = $data_akses_setting->result();
            } else {
                if ($id != 'all') {
                    $data_akses = $this->map_input_dashboard_model->load_data_akses();
                    if ($data_akses->num_rows() > 0) {
                        $data = $data_akses->result();
                    }
                }
            }
        }

        echo json_encode($data);
    }

    public function save_hak_akses()
    {
        $input_data = $this->input->post();
        $resp = $this->map_input_dashboard_model->save_hak_akses($input_data);
        if ($resp) {
            $response = array("status" => 1, "msg" => '<div class="alert alert-success">Data berhasil disimpan</div>');
        } else {
            $response = array("status" => 0, "msg" => '<div class="alert alert-danger">Data gagal disimpan. Silahkan hubungi Administrator</div>');
        }

        echo json_encode($response);
    }

    public function exportExcel()
    {
        $param['segment'] = 'komplain';
        $param['tgl_search_awal'] = $this->input->post('tgl_search_awal');
        $param['tgl_search_akhir'] = $this->input->post('tgl_search_akhir');
        $param['media_pengaduan_search'] = $this->input->post('media_pengaduan_search');
        $param['jenis_pengaduan_search'] = $this->input->post('jenis_pengaduan_search');
        $param['grading_pengaduan_search'] = $this->input->post('grading_pengaduan_search');
        $param['status_selesai_pengaduan_search'] = $this->input->post('status_selesai_pengaduan_search');
        $param['satker_search'] = $this->input->post('satker_search');

        $response = array(
            'valid' => false,
            'data' => array(),
            'msg' => ''
        );

        $this->load->library('excel');
        $filename = "laporan_komplain.xls";

        $data = $this->input_dashboard_model->search_data($param, $return_format = 'array');

        if ($data->num_rows() > 0) {
            $data = $data->result_array();
        } else {
            $data = array();
        }
        // echo '<pre>';var_dump($data);echo '<pre>';die();
        $this->load->helper('sdm_helper');
        $data_rs = dataRs();

        $nama_unit = $this->input_dashboard_model->getNamaUnitById($param['satker_search']);

        $arrForExcel = array();

        foreach ($data as $key => $value) {
            $arrForExcel[$key]['TGL'] = $value['TGL'];
            $arrForExcel[$key]['MEDIA_PENGADUAN_TEXT'] = $value['MEDIA_PENGADUAN_TEXT'];
            $arrForExcel[$key]['JENIS_PENGADUAN_TEXT'] = $value['JENIS_PENGADUAN_TEXT'];
            $arrForExcel[$key]['UNIT_TEXT'] = $value['UNIT_TEXT'];
            $arrForExcel[$key]['STATUS_PENGADU_TEXT'] = $value['STATUS_PENGADU_TEXT'];
            $arrForExcel[$key]['CARA_BAYAR_TEXT'] = $value['CARA_BAYAR_TEXT'];
            $arrForExcel[$key]['NAMA_PENGADU'] = $value['NAMA_PENGADU'];
            $arrForExcel[$key]['NO_HP_PENGADU'] = (string)$value['NO_HP_PENGADU'];
            $arrForExcel[$key]['URAIAN_PENGADUAN'] = $value['URAIAN_PENGADUAN'];
            $arrForExcel[$key]['GRADING_PENGADUAN_TEXT'] = $value['GRADING_PENGADUAN_TEXT'];
            $arrForExcel[$key]['STATUS_SELESAI_PENGADUAN_TEXT'] = $value['STATUS_SELESAI_PENGADUAN_TEXT'];
            $arrForExcel[$key]['TGL_SELESAI_PENGADUAN'] = $value['TGL_SELESAI_PENGADUAN'];
            $arrForExcel[$key]['KETERANGAN_SELESAI_PENGADUAN'] = $value['KETERANGAN_SELESAI_PENGADUAN'];
        }
        // echo '<pre>';var_dump($arrForExcel);echo '<pre>';die();
        $this->excel->getActiveSheet()->setCellValue('A1', $data_rs['namaRs'])->mergeCells('A1:M1');
        $this->excel->getActiveSheet()->setCellValue('A2', $data_rs['alamat'])->mergeCells('A2:M2');
        $this->excel->getActiveSheet()->setCellValue('A3', $data_rs['kontak'])->mergeCells('A3:M3');
        $this->excel->getActiveSheet()->setCellValue('A5', 'LAPORAN INPUT DASHBOARD KOMPLAIN ')->mergeCells('A5:M5');
        if ($param['satker_search']) {
            $this->excel->getActiveSheet()->setCellValue('A6', 'Satker : ' . $nama_unit)->mergeCells('A6:M6');
        } else {
            $this->excel->getActiveSheet()->setCellValue('A6', ' ')->mergeCells('A6:M6');
        }
        if ($param['tgl_search_awal'] != $param['tgl_search_akhir']) {
            $this->excel->getActiveSheet()->setCellValue('A7', 'Tanggal ' . $param['tgl_search_awal'] . ' s/d Tanggal ' . $param['tgl_search_akhir'])->mergeCells('A7:M7');
        } else {
            $this->excel->getActiveSheet()->setCellValue('A7', 'Per tgl ' . $param['tgl_search_awal'])->mergeCells('A7:M7');
        }
        $this->excel->getActiveSheet()->setCellValue('A9', 'TGL KOMPLAIN');
        $this->excel->getActiveSheet()->setCellValue('B9', 'MEDIA');
        $this->excel->getActiveSheet()->setCellValue('C9', 'JENIS');
        $this->excel->getActiveSheet()->setCellValue('D9', 'SATKER TERKAIT');
        $this->excel->getActiveSheet()->setCellValue('E9', 'STATUS PENGADU');
        $this->excel->getActiveSheet()->setCellValue('F9', 'CARA BAYAR');
        $this->excel->getActiveSheet()->setCellValue('G9', 'NAMA PENGADU');
        $this->excel->getActiveSheet()->setCellValue('H9', 'NO HP PENGADU');
        $this->excel->getActiveSheet()->setCellValue('I9', 'URAIAN');
        $this->excel->getActiveSheet()->setCellValue('J9', 'GRADING');
        $this->excel->getActiveSheet()->setCellValue('K9', 'STATUS');
        $this->excel->getActiveSheet()->setCellValue('L9', 'TGL SELESAI');
        $this->excel->getActiveSheet()->setCellValue('M9', 'KETERANGAN SELESAI');
        $i = 10;
        foreach ($arrForExcel as $key => $value) {
            $this->excel->getActiveSheet()->setCellValue('A' . $i, $value['TGL']);
            $this->excel->getActiveSheet()->setCellValue('B' . $i, $value['MEDIA_PENGADUAN_TEXT']);
            $this->excel->getActiveSheet()->setCellValue('C' . $i, $value['JENIS_PENGADUAN_TEXT']);
            $this->excel->getActiveSheet()->setCellValue('D' . $i, $value['UNIT_TEXT']);
            $this->excel->getActiveSheet()->setCellValue('E' . $i, $value['STATUS_PENGADU_TEXT']);
            $this->excel->getActiveSheet()->setCellValue('F' . $i, $value['CARA_BAYAR_TEXT']);
            $this->excel->getActiveSheet()->setCellValue('G' . $i, $value['NAMA_PENGADU']);
            $this->excel->getActiveSheet()->setCellValueExplicit('H' . $i, $value['NO_HP_PENGADU'], PHPExcel_Cell_DataType::TYPE_STRING);
            $this->excel->getActiveSheet()->setCellValue('I' . $i, $value['URAIAN_PENGADUAN']);
            $this->excel->getActiveSheet()->setCellValue('J' . $i, $value['GRADING_PENGADUAN_TEXT']);
            $this->excel->getActiveSheet()->setCellValue('K' . $i, $value['STATUS_SELESAI_PENGADUAN_TEXT']);
            $this->excel->getActiveSheet()->setCellValue('L' . $i, $value['TGL_SELESAI_PENGADUAN']);
            $this->excel->getActiveSheet()->setCellValue('M' . $i, $value['KETERANGAN_SELESAI_PENGADUAN']);
            $i++;
        }
        // $this->excel->getActiveSheet()->fromArray($arrForExcel, NULL, 'A10');
        $this->excel->getActiveSheet()->getStyle('A1:M1')->getFont()->setBold(true);
        $this->excel->getActiveSheet()->getStyle('A9:M9')->getFont()->setBold(true);
        // $this->excel->getActiveSheet()->getStyle('A7:K7')->getFont()->setBold(true);
        // for ($col = 'A'; $col !== 'T'; $col++) {
        //     $this->excel->getActiveSheet()->getColumnDimension($col)->setAutoSize(true);
        // }

        $range = array('A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L', 'M');

        foreach ($range as $columnID) {
            $this->excel->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }
        $this->excel->getActiveSheet()->getStyle('A1:M7')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $this->excel->getActiveSheet()->getStyle('A9:M9')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

        header('Set-Cookie: fileDownload=true; path=/');
        header('Content-Type:   application/vnd.ms-excel; charset=utf-8'); //mime type
        header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
        header('Cache-Control: max-age=0'); //no cache
        //$objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel2007');
        $objWriter->save('php://output');
    }
    public function exportExcelPkpt()
    {
        $param['segment'] = 'pkpt';
        $param['tgl_search_awal'] = $this->input->post('tgl_search_awal');
        $param['tgl_search_akhir'] = $this->input->post('tgl_search_akhir');
        $param['select_pkpt_search'] = $this->input->post('select_pkpt_search');
        $param['satker_pic_search'] = $this->input->post('satker_pic_search');
        $param['status_selesai_search'] = $this->input->post('status_selesai_search');

        $response = array(
            'valid' => false,
            'data' => array(),
            'msg' => ''
        );

        $this->load->library('excel');
        $filename = "laporan_pkpt.xls";

        $data = $this->input_dashboard_model->search_data($param, $return_format = 'array');

        if ($data->num_rows() > 0) {
            $data = $data->result_array();
        } else {
            $data = array();
        }
        // echo '<pre>';var_dump($data);echo '<pre>';die();
        $this->load->helper('sdm_helper');
        $data_rs = dataRs();

        $arrForExcel = array();

        foreach ($data as $key => $value) {
            $arrForExcel[$key]['TGL'] = $value['TGL'];
            $arrForExcel[$key]['PKPT_TEXT'] = $value['PKPT_TEXT'];
            $arrForExcel[$key]['SATKER_PIC_TEXT'] = $value['SATKER_PIC_TEXT'];
            $arrForExcel[$key]['TEMUAN'] = $value['TEMUAN'];
            $arrForExcel[$key]['STATUS_SELESAI'] = $value['STATUS_SELESAI'];
            $arrForExcel[$key]['KETERANGAN_SELESAI'] = $value['KETERANGAN_SELESAI'];
        }
        // echo '<pre>';var_dump($arrForExcel);echo '<pre>';die();
        $this->excel->getActiveSheet()->setCellValue('A1', $data_rs['namaRs'])->mergeCells('A1:F1');
        $this->excel->getActiveSheet()->setCellValue('A2', $data_rs['alamat'])->mergeCells('A2:F2');
        $this->excel->getActiveSheet()->setCellValue('A3', $data_rs['kontak'])->mergeCells('A3:F3');
        $this->excel->getActiveSheet()->setCellValue('A5', 'LAPORAN INPUT DASHBOARD PKPT ')->mergeCells('A5:F5');

        if ($param['tgl_search_awal'] != $param['tgl_search_akhir']) {
            $this->excel->getActiveSheet()->setCellValue('A6', 'Tanggal ' . $param['tgl_search_awal'] . ' s/d Tanggal ' . $param['tgl_search_akhir'])->mergeCells('A6:F6');
        } else {
            $this->excel->getActiveSheet()->setCellValue('A6', 'Per tgl ' . $param['tgl_search_awal'])->mergeCells('A6:F6');
        }
        $this->excel->getActiveSheet()->setCellValue('A7', 'TGL');
        $this->excel->getActiveSheet()->setCellValue('B7', 'SUMBER PKPT');
        $this->excel->getActiveSheet()->setCellValue('C7', 'SATKER PIC');
        $this->excel->getActiveSheet()->setCellValue('D7', 'TEMUAN');
        $this->excel->getActiveSheet()->setCellValue('E7', 'STATUS SELESAI');
        $this->excel->getActiveSheet()->setCellValue('F7', 'KETERANGAN SELESAI');
        $i = 8;
        foreach ($arrForExcel as $key => $value) {
            $this->excel->getActiveSheet()->setCellValue('A' . $i, $value['TGL']);
            $this->excel->getActiveSheet()->setCellValue('B' . $i, $value['PKPT_TEXT']);
            $this->excel->getActiveSheet()->setCellValue('C' . $i, $value['SATKER_PIC_TEXT']);
            $this->excel->getActiveSheet()->setCellValue('D' . $i, $value['TEMUAN']);
            $this->excel->getActiveSheet()->setCellValue('E' . $i, $value['STATUS_SELESAI_TEXT']);
            $this->excel->getActiveSheet()->setCellValue('F' . $i, $value['KETERANGAN_SELESAI']);
            $i++;
        }
        // $this->excel->getActiveSheet()->fromArray($arrForExcel, NULL, 'A10');
        $this->excel->getActiveSheet()->getStyle('A1:F1')->getFont()->setBold(true);
        $this->excel->getActiveSheet()->getStyle('A9:F9')->getFont()->setBold(true);
        // $this->excel->getActiveSheet()->getStyle('A7:K7')->getFont()->setBold(true);
        // for ($col = 'A'; $col !== 'T'; $col++) {
        //     $this->excel->getActiveSheet()->getColumnDimension($col)->setAutoSize(true);
        // }

        $range = array('A', 'B', 'C', 'D', 'E', 'F');

        foreach ($range as $columnID) {
            $this->excel->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }
        $this->excel->getActiveSheet()->getStyle('A1:F7')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $this->excel->getActiveSheet()->getStyle('A9:F9')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

        header('Set-Cookie: fileDownload=true; path=/');
        header('Content-Type:   application/vnd.ms-excel; charset=utf-8'); //mime type
        header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
        header('Cache-Control: max-age=0'); //no cache
        //$objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel2007');
        $objWriter->save('php://output');
    }
    public function viewFile($param)
    {
        $exp_param = explode('~', $param);
        if (!empty($exp_param[0]) && !empty($exp_param[1])) {
            $id = $exp_param[0];
            $jenis_file = $exp_param[1];
            $file_name = $this->input_dashboard_model->getFilePkptById($id, $jenis_file);
            if ($file_name) {
                $mediaType = $this->getMediaType($file_name);

                $content = @getContentFileServer($this->set_file_server_kode[$jenis_file], $file_name, 'Content-Type: ' . $mediaType, 'kodeVar');

                if (!$content) {
                    echo 'File tidak ditemukan.';
                    return FALSE;
                }
            } else {
                echo 'Belum ada file';
                return FALSE;
            }
        }
        if (!$file_name) {
            echo 'Belum ada file';
            return FALSE;
        }
    }
    public function getMediaType($namaFile)
    {
        $fileType = $this->getFileType($namaFile);
        if ($fileType == 'gif' || $fileType == 'png' || $fileType == 'jpg' || $fileType == 'jpeg' || $fileType == 'GIF' || $fileType == 'PNG' || $fileType == 'JPG' || $fileType == 'JPEG') {
            $mediaType = "image/$fileType";
        } else {
            $mediaType = "application/$fileType";
        }

        return $mediaType;
    }
    public function getFileType($namaFile)
    {
        $fileType = strtolower(substr(strrchr($namaFile, "."), 1));

        return $fileType;
    }

    public function s2_pegawai_unit()
    {
        $result = array(
            'status' => 0,
            'msg' => '',
            'results' => array()
        );
        $filter = $this->input->get();
        if (!empty($filter['search'])) {
            //if(!empty($filter['unit'])){// dibuka tidak hanya sesuai lingkup unit nya
            if (TRUE) {
                $data = $this->input_dashboard_model->getPegawai($filter['search']);
                //echo "<pre>"; var_dump($data); die();
                if ($data) {
                    foreach ($data as $row) {
                        $gelar_depan = '';
                        if ($row['GELAR_DEPAN'] != '') {
                            $gelar_depan = $row['GELAR_DEPAN'] . ' ';
                        }
                        $gelar_belakang = '';
                        if ($row['GELAR_BELAKANG'] != '') {
                            $gelar_belakang = ' ' . $row['GELAR_BELAKANG'];
                        }

                        $result['results'][] = array(
                            'id' => $row['KODE_PEGAWAI'],
                            'text' => $gelar_depan . $row['NAMA_PEGAWAI'] . $gelar_belakang . ' (' . $row['NIP'] . ')',
                            'disabled' => false,
                        );
                    }
                    $result['status'] = 1;
                } else {
                    $result['msg'] = 'Data pegawai yang sesuai filter tidak ditemukan!';
                }
            } else {
                $result['msg'] = 'Pilih Unit PIC untuk mencari pegawai PIC.';
            }
        }
        header('Content-Type: application/json');
        echo json_encode($result);
    }
    public function getRekomendasiTemuan($is_from_local = FALSE)
    {
        $id_temuan = $this->input->post("id_temuan");
        $data = $this->input_dashboard_model->getRekomendasiTemuan($id_temuan);
        $response = array(
            'status' => 1,
            'msg' => '',
            'data' => $data
        );
        if ($is_from_local) {
            return $response;
        } else {
            echo json_encode($response);
        }
    }
    public function simpanRekomendasiTemuan()
    {
        $data = $this->input->post('data');
        $id_temuan = $this->input->post('id_temuan');
        $response = array(
            'status' => FALSE,
            'msg' => 'Terjadi kesalahan saat simpan.',
            'data' => array()
        );
        $proses_simpan = $this->input_dashboard_model->simpanRekomendasiTemuanBatch($data, $id_temuan);
        if ($proses_simpan) {
            $response = $this->getRekomendasiTemuan(TRUE);
            $response['msg'] = 'Berhasil simpan';
        }

        echo json_encode($response);
    }
    public function simpanEditRekomendasi()
    {
        $param['id_rekomendasi'] = $this->input->post('id_rekomendasi');
        $param['edit_rekomendasi'] = $this->input->post('edit_rekomendasi');
        $param['edit_status'] = $this->input->post('edit_status');
        $param['edit_keterangan'] = $this->input->post('edit_keterangan');

        $response = array(
            'status' => FALSE,
            'msg' => 'Terjadi Kesalahan',
            'data' => array()
        );

        $this->load->library("form_validation");

        $this->form_validation->set_rules('id_rekomendasi', 'id rekomendasi', 'required');
        $this->form_validation->set_rules('edit_rekomendasi', 'rekomendasi', 'required');
        $this->form_validation->set_rules('edit_status', 'status', 'required');
        $this->form_validation->set_message('required', '{field} harus diisi.');
        if ($this->form_validation->run() == FALSE) {
            $response['msg'] = validation_errors();
        } else {
            $proses_ubah = $this->input_dashboard_model->simpanEditRekomendasi($param);
            if ($proses_ubah) {
                $data_rekomendasi = $this->input_dashboard_model->getRekomendasiTemuanById($param['id_rekomendasi']);

                $response = array(
                    'status' => TRUE,
                    'msg' => 'Berhasil Ubah',
                    'data' => $data_rekomendasi
                );
            } else {
                $response['msg'] = 'Terjadi kesalahan saat proses simpan ke basis data.';
            }
        }
        echo json_encode($response);
    }
    public function hapusRekomendasiTemuan()
    {
        $id_rekomendasi = $this->input->post('id_rekomendasi');
        $proses_hapus = $this->input_dashboard_model->hapusRekomendasiTemuan($id_rekomendasi);
        if ($proses_hapus) {
            $response = array(
                'status' => TRUE,
                'msg' => 'Berhasil Hapus.'
            );
        } else {
            $response = array(
                'status' => FALSE,
                'msg' => 'Gagal Hapus.'
            );
        }
        echo json_encode($response);
    }
    function hapus_komplain()
    {
        $data['id'] = $this->input->post("id");
        $data['alasan_hapus'] = $this->input->post("alasan_hapus");
        $data['user'] = $this->user;

        $this->load->library('form_validation');

        $this->form_validation->set_rules('id', 'ID', 'trim|required');
        $this->form_validation->set_rules('alasan_hapus', 'Alasan Hapus', 'trim|required');
        $this->form_validation->set_message('required', '{field} Harus Diisi');

        if ($this->form_validation->run() == FALSE) {
            $response = array(
                'status' => FALSE,
                'msg' => validation_errors()
            );
        } else {
            $hapus = $this->input_dashboard_model->hapus_komplain($data);

            if ($hapus) {
                $response = array(
                    'status' => TRUE,
                    'msg' => 'Berhasil Menghapus.'
                );
            } else {
                $response = array(
                    'status' => FALSE,
                    'msg' => 'GAGAL HAPUS !!! Terjadi kesalahan pada saat hapus.'
                );
            }
        }

        echo json_encode($response);
    }
    // ----------------------------------------------------------------------------------------------------- //
    # START INPUT DATA HASIL SURVEY PELANGGAN
    // ----------------------------------------------------------------------------------------------------- //
    function mst_unit()
    {
        $response = array(
            "status" => false,
            "msg" => ''
        );

        $jenis = !empty($this->input->post('jenis')) ? $this->input->post('jenis') : NULL;
        if ($jenis == '2') {
            $res = $this->input_dashboard_model->m_mst_instansi();
        } else if ($jenis == '1') {
            $res = $this->input_dashboard_model->m_mst_unit();
        } else {
            $response = array(
                "status" => true,
                "msg" => 'success',
                "data" => array()
            );
            echo json_encode($response);
        }

        if (count($res) > 0) {
            $response = array(
                "status" => true,
                "msg" => 'success',
                "data" => $res
            );
        } else {
            $response['msg'] = 'Data tidak ditemukan';
        }
        echo json_encode($response);
    }

    public function exportExcel_surveyPelanggan()
    {
        $param['segment'] = 'hasil_survey_pelanggan';
        $param['tgl'] = $this->input->post('tgl');
        $param['tgl_akhir'] = $this->input->post('tgl_akhir');
        $param['jenis'] = $this->input->post('jenis');
        $param['jenis_text'] = $this->input->post('jenis_text');
        $param['verif'] = $this->input->post('verif');
        $param['verif_text'] = $this->input->post('verif_text');

        $response = array(
            'valid' => false,
            'data' => array(),
            'msg' => ''
        );

        $this->load->library('excel');
        $filename = "laporan_hasil_survey_pelanggan.xls";
        $data = $this->input_dashboard_model->search_data($param, $return_format = 'array');

        if ($data->num_rows() > 0) {
            $data = $data->result_array();
        } else {
            $data = array();
        }

        //echo '<pre>';var_dump($data);echo '<pre>';die();
        // var_dump(count($data));
        // echo '<pre>';var_dump($data);echo '<pre>';die();
        $this->load->helper('sdm_helper');
        $data_rs = dataRs();
        // $nama_unit = $this->input_dashboard_model->getNamaUnitById($param['satker_search']);

        $this->excel->getActiveSheet()->setCellValue('A1', $data_rs['namaRs'])->mergeCells('A1:O1');
        $this->excel->getActiveSheet()->setCellValue('A2', $data_rs['alamat'])->mergeCells('A2:O2');
        $this->excel->getActiveSheet()->setCellValue('A3', $data_rs['kontak'])->mergeCells('A3:O3');
        $this->excel->getActiveSheet()->setCellValue('A5', 'LAPORAN HASIL SURVEY PELANGGAN ')->mergeCells('A5:O5');
        if ($param['jenis']) {
            $instansi = '';
            if (!empty($param['verif'])) {
                $instansi = ' : ' . $param['verif_text'];
            }
            $this->excel->getActiveSheet()->setCellValue('A6', $param['jenis_text'] . $instansi)->mergeCells('A6:O6');
        } else {
            $this->excel->getActiveSheet()->setCellValue('A6', ' ')->mergeCells('A6:O6');
        }
        if ($param['tgl'] != $param['tgl_akhir']) {
            $this->excel->getActiveSheet()->setCellValue('A7', 'Tanggal ' . $param['tgl'] . ' s/d Tanggal ' . $param['tgl_akhir'])->mergeCells('A7:O7');
        } else {
            $this->excel->getActiveSheet()->setCellValue('A7', 'Per tgl ' . $param['tgl'])->mergeCells('A7:O7');
        }

        $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(15); //NO
        $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(30);
        $this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(10);
        $this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(10);
        $this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(10);
        $this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(10);
        $this->excel->getActiveSheet()->getColumnDimension('G')->setWidth(10);
        $this->excel->getActiveSheet()->getColumnDimension('H')->setWidth(10);
        $this->excel->getActiveSheet()->getColumnDimension('I')->setWidth(10);
        $this->excel->getActiveSheet()->getColumnDimension('J')->setWidth(10);
        $this->excel->getActiveSheet()->getColumnDimension('K')->setWidth(10);
        $this->excel->getActiveSheet()->getColumnDimension('L')->setWidth(10);
        $this->excel->getActiveSheet()->getColumnDimension('M')->setWidth(10);
        $this->excel->getActiveSheet()->getColumnDimension('N')->setWidth(10);
        $this->excel->getActiveSheet()->getColumnDimension('O')->setWidth(10);

        $this->excel->getActiveSheet()->setCellValue('A9', 'TGL.');
        $this->excel->getActiveSheet()->setCellValue('B9', 'Unit Kerja');
        $this->excel->getActiveSheet()->setCellValue('C9', 'IKM Kumulatif');
        $this->excel->getActiveSheet()->setCellValue('D9', 'Mutu');
        $this->excel->getActiveSheet()->setCellValue('E9', 'Kinerja');
        $this->excel->getActiveSheet()->setCellValue('F9', 'Responden');
        $this->excel->getActiveSheet()->setCellValue('G9', 'Persyaratan');
        $this->excel->getActiveSheet()->setCellValue('H9', 'Prosedur pelayanan');
        $this->excel->getActiveSheet()->setCellValue('I9', 'Kecepatan waktu');
        $this->excel->getActiveSheet()->setCellValue('J9', 'Biaya/tarif');
        $this->excel->getActiveSheet()->setCellValue('K9', 'Kesesuaian produk');
        $this->excel->getActiveSheet()->setCellValue('L9', 'Kompetensi pelaksana');
        $this->excel->getActiveSheet()->setCellValue('M9', 'Perilaku pelaksana');
        $this->excel->getActiveSheet()->setCellValue('N9', 'Penanganan pengaduan, saran, dan masukan');
        $this->excel->getActiveSheet()->setCellValue('O9', 'Sarana prasarana');

        $i = 10;
        if (count($data) > 0) {
            foreach ($data as $key => $value) {
                // $this->excel->getActiveSheet()->setCellValue('A'.$i, $key+1);
                $this->excel->getActiveSheet()->setCellValue('A' . $i, $value['TGL']);
                $this->excel->getActiveSheet()->setCellValue('B' . $i, $value['JENIS_UNIT_NAME'] . ' ' . $value['UNIT_NAME']);
                $this->excel->getActiveSheet()->setCellValue('C' . $i, $value['LHSP_NILAI_IKM_KUMULATIF']);
                $this->excel->getActiveSheet()->setCellValue('D' . $i, $value['LHSP_NILAI_MUTU_TEXT']);
                // $this->excel->getActiveSheet()->setCellValue('D'.$i, '=IF(C6>88,3;("A");IF(C6>76,6;("B");IF(C6>64,99;("C");(("D")))))');

                $this->excel->getActiveSheet()->setCellValue('E' . $i, $value['LHSP_NILAI_KINERJA_TEXT']);
                $this->excel->getActiveSheet()->setCellValue('F' . $i, $value['LHSP_JML_RESPONDEN']);
                $this->excel->getActiveSheet()->setCellValue('G' . $i, $value['LHSP_NILAI_PERSYARATAN']);
                // $this->excel->getActiveSheet()->setCellValueExplicit('H'.$i, $value['LHSP_NILAI_PROSEDUR'], PHPExcel_Cell_DataType::TYPE_STRING);
                $this->excel->getActiveSheet()->setCellValue('H' . $i, $value['LHSP_NILAI_PROSEDUR']);
                $this->excel->getActiveSheet()->setCellValue('I' . $i, $value['LHSP_NILAI_KECEPATAN']);
                $this->excel->getActiveSheet()->setCellValue('J' . $i, $value['LHSP_NILAI_BIAYA']);
                $this->excel->getActiveSheet()->setCellValue('K' . $i, $value['LHSP_NILAI_SESUAI_PRODUK']);
                $this->excel->getActiveSheet()->setCellValue('L' . $i, $value['LHSP_NILAI_KOMPETENSI_PLKS']);
                $this->excel->getActiveSheet()->setCellValue('M' . $i, $value['LHSP_NILAI_PERILAKU_PLKS']);
                $this->excel->getActiveSheet()->setCellValue('N' . $i, $value['LHSP_NILAI_PENANGANAN_SARAN']);
                $this->excel->getActiveSheet()->setCellValue('O' . $i, $value['LHSP_NILAI_SARANA_PRASARANA']);
                $i++;
            }
        }

        $this->excel->getActiveSheet()->getStyle('A1:O1')->getFont()->setBold(true);
        $this->excel->getActiveSheet()->getStyle('A9:O9')->getFont()->setBold(true);
        $range = array('A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L', 'M', 'N', 'O');
        foreach ($range as $columnID) {
            $this->excel->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }

        $this->excel->getActiveSheet()->getStyle('A1:O7')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        // $this->excel->getActiveSheet()->getStyle('A9:O9')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

        header('Set-Cookie: fileDownload=true; path=/');
        header('Content-Type:   application/vnd.ms-excel; charset=utf-8'); //mime type
        header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
        header('Cache-Control: max-age=0'); //no cache
        //$objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel2007');
        $objWriter->save('php://output');
    }

    public function print_barcode()
    {
        $this->load->library('Pdf');
        // $this->load->library('ciqrcode');
        $response = array(
            "status" => false,
            "msg" => 'Gagal membuat Barkode'
        );
        $data = array(
            'lv_title' => '',
            'lv_url' => 'https://info.sardjito.co.id',
        );
        $res = '';
        $v_url = '';
        $jenis = !empty($_GET['jenis']) ? $_GET['jenis'] : '';
        $unit = !empty($_GET['unit']) ? $_GET['unit'] : '';
        try {
            if ($jenis == '2') {
                $res = $this->input_dashboard_model->m_mst_instansi($unit);
                $v_url = 'MINS_' . $unit;
            } else if ($jenis == '1') {
                $res = $this->input_dashboard_model->m_mst_unit($unit);
                $v_url = 'MSU_' . $unit;
            }
            if ($res) {
                $data['lv_url'] = 'https://info.sardjito.co.id/informasi/monitoring/tingkat_kepuasan/' . $v_url . '?dashboard';
                $data['lv_title'] =  $res[0]['nama'];
            }
            $this->load->view('main/input_template/view_pdf_survey_pelanggan', $data);
        } catch (Exception $e) {
            echo json_encode($response);
        }
    }
    // ----------------------------------------------------------------------------------------------------- //
    # END INPUT DATA HASIL SURVEY PELANGGAN
    // ----------------------------------------------------------------------------------------------------- //

    function getDataLimbah(){
        $tgl_awal = $this->input->post("tgl_awal");
        $tgl_akhir = $this->input->post("tgl_akhir");

        if(!$tgl_awal || !$tgl_akhir){
            $response = array(
                'status'=>FALSE,
                'msg'=>'Gagal mengambil data timbunan limbah. Terjadi kesalahan system. Tanggal tidak terbaca.',
                'data'=>array()
            );
            echo json_encode($response);
            return FALSE;
        }

        $response = array(
            'status'=>FALSE,
            'msg'=>'Terjadi Kesalahan Saat Menghubungi API Timbulan Limbah.',
            'data'=>array()
        );

        $this->load->helper(array('input_dashboard_helper'));
        $api_login = loginApiLimbah();
        if(!empty($api_login)){
            if($api_login['code'] == 200){
                $getDataTimbulanLimbah = dataTimbulanLimbah($api_login['data']['accessToken'], $tgl_awal, $tgl_akhir);
                if(is_array($getDataTimbulanLimbah)){
                    if($getDataTimbulanLimbah['code'] == 200){
                        $data = $getDataTimbulanLimbah['data'];
                        $response = array(
                            'status'=>TRUE,
                            'msg'=>'Berhasil mengambil data dari api timbunan limbah.',
                            'data'=>$data
                        );
                        echo json_encode($response);
                        return FALSE;
                    }
                    else{
                        if(!empty($getDataTimbulanLimbah['message'])){
                            $pesan_error = $getDataTimbulanLimbah['message'];
                        }
                        else{
                            $pesan_error = 'Tidak dapat menghubungi api get data timbunan limbah 1.';
                        }
                        $response['msg'] = "Error dengan pesan : ".$pesan_error;
                        echo json_encode($response);
                        return FALSE;
                    }
                }
                else{
                    $pesan_error = 'Tidak dapat menghubungi api get data timbunan limbah 2.';
                    $response['msg'] = "Error dengan pesan : ".$pesan_error;
                    echo json_encode($response);
                    return FALSE;
                }
            }
            else{
                if(!empty($api_login['message'])){
                    $pesan_error = $api_login['message'];
                }
                else{
                    $pesan_error = 'Tidak dapat menghubungi api login timbunan limbah.';
                }
                $response['msg'] = "Error dengan pesan : ".$pesan_error;
                echo json_encode($response);
                return FALSE;
            }
        }
    }

}
