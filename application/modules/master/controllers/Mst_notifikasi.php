<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

# Controller for Mst_notifikasi
# Created : 08/04/2015
# By : Nanank
# Unutk menghandle request ambil data notifikasi

class Mst_notifikasi extends MY_Controller
{
	public function __construct(){
		parent::__construct();
		$this->load->model('master/mst_notifikasi_model', 'model');
	}

	public function get_data( $showSummary = 0 )
	{
		$dataReservasi = array();
		$response = array("status" => 0, "data" => array(),"count" => 0);
		if( $this->input->post('id') or $this->input->get('id') )
		{
			$kode = ($this->input->post('id'))?$this->input->post('id'):$this->input->get('id');
			$notifikasi = $this->model->getNotifikasi( $kode );
			if( $notifikasi->num_rows() > 0 )
			{
				$ALLOW_RUN_THIS_SCRIPT = FALSE;
				$dataNotifikasi = $notifikasi->row();
				$ipAddress = explode("|",$dataNotifikasi->IP_KOMPUTER);
				if( $ipAddress ){
					$userIpAddress = $this->input->ip_address();
					if( in_array($userIpAddress,$ipAddress) ){
						$ALLOW_RUN_THIS_SCRIPT = TRUE;
					}
				}

				if( $ALLOW_RUN_THIS_SCRIPT )
				{
					if( $dataNotifikasi->IS_FORMULA )
					{
						$formula = $dataNotifikasi->FORMULA;
						$queryNotifikasi = $this->db->query($formula);
						if( $queryNotifikasi->num_rows() > 0 ){
							$dataReservasi = $this->mapping_data( $queryNotifikasi);
							$response = array("status" => 1, "data" => $dataReservasi, "count" => $queryNotifikasi->num_rows());
						}
					}
				}
				else
				{
					$response = array("status" => 0, "data" => array(),"count" => 0, "msg" => "Ip Address tidak terdaftar atau data notifikasi kosong");
				}
			}
		}
		echo json_encode( $response );
		die;
	}

	public function mapping_data( $data, $showSumarry = 0 )
	{
		$dataReport = array();

        $cnt = 1;
        foreach ($data->result() as $row){  
            $waktuTunggu = '0';
            $dataReport[] = array(
                'NO_RESERVASI' => !empty($row->TRSV_ID) ? $row->TRSV_ID : '', 
                'TANGGAL_RESERVASI' => !empty($row->TRSV_TANGGAL) ? $row->TRSV_TANGGAL : '', 
                'tglVerifikasi' => !empty($row->TGL_VERIFIKASI) ? $row->TGL_VERIFIKASI : '', 
                'tglRegistrasi' => !empty($row->TGL_REGISTRASI) ? $row->TGL_REGISTRASI : '', 
                //'statusReservasi' => $row->STATUS,
                //'statusVerif' => $row->TRSV_IS_VERIF,
                'NO_RM' => !empty($row->TRSV_NOMR) ? $row->TRSV_NOMR : '', 
                'NAMA_PASIEN' => !empty($row->TRSV_NAMA) ? strtoupper($row->TRSV_NAMA) : '', 
                'namaPasienRegistrasi' => !empty($row->NAMA_REGISTRASI) ? strtoupper($row->NAMA_REGISTRASI) : '', 
                'tmtLahir' => !empty($row->TRSV_TEMPAT_LAHIR) ? $row->TRSV_TEMPAT_LAHIR : '', 
                'tglLahir' => !empty($row->TRSV_TGL_LAHIR) ? $row->TRSV_TGL_LAHIR : '', 
                'gender' => !empty($row->TRSV_JK) ? strtoupper($row->TRSV_JK) : '', 
                'subPelayanan' => !empty($row->MINS_NAMA) ? $row->MINS_NAMA : '',
                'namaJenisPelayanan' => !empty($row->NAMA_JENIS_PELAYANAN) ? $row->NAMA_JENIS_PELAYANAN : '',
                'ruangRawat' => !empty($row->MSR_NAMA) ? $row->MSR_NAMA : '',
                'kamar' => !empty($row->MKRWT_NAMA) ? $row->MKRWT_NAMA : '',
                'bed' => !empty($row->MBRWT_NO) ? $row->MBRWT_NO : '',
                'kelas' => !empty($row->RKLS_NAMA) ? $row->RKLS_NAMA : '',
                'namaPasienPic' => !empty($row->TRSV_PIC) ? $row->TRSV_PIC : '',
                'noTelpPic' => !empty($row->TRSV_NOTELP_PIC) ? $row->TRSV_NOTELP_PIC : '',
                'alamat' => !empty($row->TRSV_ALAMAT) ? $row->TRSV_ALAMAT : '', 
                'tglRencanaMasuk' => !empty($row->TRSV_TGL_RENCANA) ? $row->TRSV_TGL_RENCANA :'',
                'kodeTindakanReservasi' => !empty($row->KODE_TINDAKAN_RESERVASI) ? $row->KODE_TINDAKAN_RESERVASI :'',
                'namaTindakanReservasi' => !empty($row->NAMA_TINDAKAN_RESERVASI) ? $row->NAMA_TINDAKAN_RESERVASI :'',
                'tglTindakanReservasi' => !empty($row->TGL_TINDAKAN_RESERVASI) ? $row->TGL_TINDAKAN_RESERVASI :'',
                'tglRencanaMasuk' => !empty($row->TRSV_TGL_RENCANA) ? $row->TRSV_TGL_RENCANA :'',
                'dokter' => !empty($row->DOKTER) ? $row->DOKTER:'',
                'KET_RESERVASI' => !empty($row->TRSV_KET_RESERVASI) ? $row->TRSV_KET_RESERVASI :'',
                'noRegistrasi' => !empty($row->TRSV_NOREG_REGISTRASI) ? $row->TRSV_NOREG_REGISTRASI :'',
                'kodeDiagnosa' => !empty($row->KODE_DIAGNOSA) ? $row->KODE_DIAGNOSA :'',
                'namaDiagnosa' => !empty($row->NAMA_DIAGNOSA) ? $row->NAMA_DIAGNOSA :'',
                'keteranganDiagnosa' => !empty($row->KETERANGAN_DIAGNOSA) ? $row->KETERANGAN_DIAGNOSA :'',
                //'isBatal' => $row->TRSV_ISBATAL,
                'kodeStatusData' => !empty($row->KODE_STATUS_DATA) ? $row->KODE_STATUS_DATA :'0',
                'tkpasId' => !empty($row->TRANS_KUNJ_PAS_TKPAS_ID_AWAL) ? $row->TRANS_KUNJ_PAS_TKPAS_ID_AWAL : '0',
                'ACTION' => !empty($row->TRSV_ID) ? $row->TRSV_ID : '', 
            );

            if($showSumarry && $cnt == 5){
            	break;
            }

            $cnt++;
        }
        
        return $dataReport;
	}

	public function mapping_html($settings, $notifikasiData)
	{
		$heading = explode("|",$settings->HEADER);
		$html  = '<table width="100%" id="tableInfoReservasi">';
		$html .= '<tr>';
		foreach($heading as $head){
			$html .= '<th>' .str_replace('_',' ',$head). '</th>';
		}
		$html .= '</tr>';
		$html .= '<tr>';
		foreach($notifikasiData as $notifikasi)
		{
			foreach($header as $td)
			{
				$html .= '<td>' .$notifikasi->{$td}. '</td>';
			}
		}
		$html .= '</tr>';
		$html .= '</table>';
		return $html;
	}

	public function get_notification()
	{
		//$data = $this->model->getDataNotifikasi
		
		$response = array('status' => 0, 'message' => '', 'show_notif' => 0);

		$module_id = $this->input->post('module_id');
		$group_id = $this->input->post('group_id');
		$input_form_name = $this->input->post('inputFormName');
		$input_form_value = $this->input->post('inputFormValue');
		$params = $this->input->post('params');
		$group_unit = $this->session->userdata('group_unit');
		$group_satker = $this->session->userdata('unit_satker_group');
		$array_unit_satker = array('0201','0202','0203','0204');
		$poli_selected = substr($this->input->post('inputFormValue'), 0, 4);

		$show_notif = 0;

		$data['group_id'] = $group_id;
		$data['module_id'] = $module_id;

		$result = $this->model->getDataNotifikasi( $data );

		if( $result->num_rows() > 0 )
		{	
			$row = $result->row();

			$day_interval = $row->LAMA_HARI;
			$toleransi = $row->TOLERANSI;

			//echo "1 <br>";
			$show_notif = 0;
			if( $row->IS_PELAYANAN )
			{
				//echo "2 <br>";
				if( strpos($group_unit,'#') ){
					$unit_id = explode('#',$group_unit);
					//echo "3 <br>";
				}else{
					//echo "4 <br>";
					$unit_id = $group_unit;
				}

				if( is_array($unit_id) ){
					//echo "5 <br>";
					if( in_array($row->UNIT_INSTALASI,$unit_id) ){
						//echo "6 <br>";
						$show_notif = 1;
					}else{
						//echo "7 <br>";
						$show_notif = 0;
					}


				}else{
					//echo "8 <br>";
					if( $row->UNIT_INSTALASI == $unit_id ){
						//echo "9 <br>";
						$show_notif = 1;
					}else{
						//echo "10 <br>";
						$show_notif = 0;
					}
				}

				if( !empty($row->VAR_NAME) ){
					//echo "11 <br>";
					if( $input_form_name && empty($input_form_value) ){
						//echo "12 <br>";
						$show_notif = 0;
					}
				}


				$arr_unit = array();
				foreach($unit_id as $unitid){
					$arr_unit[] = substr($unitid, 0, 4);
				}

				//Bypass di irna III tidak muncul
				//Nanang 18/06/2020
				if( in_array($poli_selected, $arr_unit) ){
					//echo "14 <br>";
					$show_notif = 1;
				}

			}
			else
			{

				if( !empty($row->SATUAN_KERJA) )
				{
					if( strpos($group_satker,'#') ){
						$satker_id = explode('#',$group_satker);
					}else{
						$satker_id = $group_satker;
					}

					if( is_array($satker_id) ){
						if( in_array($row->SATUAN_KERJA,$satker_id) ){
							$show_notif = 1;
						}
					}else{
						if( $row->SATUAN_KERJA == $satker_id ){
							$show_notif = 1;
						}
					}
				}else{
					$show_notif = 1;
				}

				if( !empty($row->VAR_NAME) ){
					if( $input_form_name && empty($input_form_value) ){
						$show_notif = 0;
					}
				}else{
					$show_notif = 1;
				}
			}

			// if( $this->session->userdata('isadmin') == 1 ){
			// 	$show_notif = 1;
			// }

			$message  = "";
			$message .= '<h4>' .$row->TITLE. '</h4>';
			$message .= "<p>{$row->NOTIFIKASI}</p>";
			
			if( $row->IS_FORMULA == 1 )
			{
				$sql = stripslashes($row->FORMULA);

				$mins_parent = '';
				if( $input_form_value ){
					$mins_parent = substr($input_form_value,0,4);
				}

				//$query = $this->db->query( $sql, array($mins_parent,$input_form_value,$day_interval,$toleransi) );
				$query = $this->db->query( $sql, array($day_interval,$toleransi, $input_form_value) );
				$post_query = $this->db->last_query();

				if($query->num_rows() > 0)
				{
					$headers = array();
					$html  = "";				
					$html .= '<div style="max-height:200px;overflow-y:scroll;">';
					$html .= '<table width="100%" class="table table-bordered">';
					if( !empty($row->HEADER) )
					{
						$html .= '<thead>';
						$headers = explode('|', $row->HEADER);
						$html .= '<th>NO</th>';
						foreach((array)$headers as $header){
							$html .= '<th>' .str_replace('_',' ',$header). '</th>';
						}
						$html .= '</thead>';
					}

					$html .= '<tbody>';
					$j=0;
					
						foreach($query->result_array() as $r)
						{
							$j++;
							$html .= '<tr>';
							$html .= '<td>'.$j.'</td>';
							for($i=0; $i<count($headers); $i++)
							{
								$html .= '<td>' .$r[$headers[$i]]. '</td>';
							}						
							$html .= '</tr>';
						}
					
					$html .= '</tbody>';
					$html .= '</table>';
					$html .= '</div>';

					$html .= '<div style="padding:5px 0px;text-align:left;">Ditemukan data sejumlah : <b style="color:red;font-size:14px;">'.$query->num_rows().'</b></div>';
					$html .= '<a href="#" onclick="downloadNotifikasi(\''.encryptString($post_query).'\',\'' .$row->HEADER. '\', \''.$row->NOTIFIKASI_ID.'\')">[ Download ]</a>';
					$message  .= $html;
				}
				else
				{
					$show_notif = 0;
				}
			}

			$response['status'] = 1;
			$response['message'] = $message;
			$response['show_notif'] = $show_notif;
		}
		echo json_encode($response);
		exit();
	}

	public function download()
	{
		if( isset($_POST['query']) && !empty($_POST['query']) )
		{

			$sql = decryptString($_POST['query']);

			$this->load->library('excel');
			$styleArray = array(
	            'borders' => array(
	                'allborders' => array(
	                    'style' => PHPExcel_Style_Border::BORDER_THIN
	                )
	            )
	        );

			$header = array();
	        $post_header = explode('|',$_POST['header']);
	        foreach($post_header as $headers){
	        	$header[] = str_replace('_', ' ', $headers);
	        }

	        $count = 7;
	        $data = array();
	        $query = $this->db->query($sql);
	        foreach($query->result_array() as $row)
	        {
	        	$data[] = $row;
	        	$count++;
	        }

	        $count_header = count($header);
	        $settings = $this->db->query("SELECT TNS_RINGKASAN_NOTIFIKASI AS TITLE, TNS_ISI_NOTIFIKASI AS SUMMARY FROM TRANS_NOTIFIKASI_SISTEM WHERE TNS_ID = ".$_POST['notif_id']) -> row();

	        $abjad = range('A','Z');

	        $last_columns = $abjad[$count_header-1].($count_header);
        	$rangeBorder = 'A7:' . $abjad[$count_header-1].$count;
	        
        	for($i=0;$i<$count_header;$i++){
        		$this->excel->getActiveSheet()->getColumnDimension( $abjad[$i] )->setAutoSize(true);
        	}

        	
        	$this->excel->getActiveSheet()->setCellValue('A2', $settings->TITLE );
            $this->excel->getActiveSheet()->setCellValue('A4', 'DI DOWNLOAD PADA : '.date('d/m/Y H:i:s') );
            $this->excel->getActiveSheet()->setCellValue('A5', $settings->SUMMARY );

            $this->excel->getActiveSheet()->getStyle('A7:'.$abjad[$count_header-1].'7' )->getFont()->setBold(true);
            $this->excel->getActiveSheet()->getStyle('A2')->getFont()->setBold(true);
            $this->excel->getActiveSheet()->getStyle('A4')->getFont()->setBold(true);

            $this->excel->getActiveSheet()->getStyle($rangeBorder)->applyFromArray($styleArray);
            $this->excel->getActiveSheet()->fromArray($header, NULL, 'A7');
            $this->excel->getActiveSheet()->fromArray($data, NULL, 'A8');

            $filename = url_title($settings->TITLE,'_'). ".xls";

            header('Set-Cookie: fileDownload=true; path=/');
            header('Content-Type: application/vnd.ms-excel');
            header('Content-Disposition: attachment;filename="' . $filename . '"');
            header('Cache-Control: max-age=0');
            $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
            $objWriter->save('php://output');
            die();
		}
	}

	public function redirect()
	{
		if( $this->input->get('redirect') )
		{
			$norm = $this->input->get('norm');
			$tkpasid = $this->input->get('tkpasid');
			$noreg = $this->input->get('noreg');
			$idReservasi = $this->input->get('idReservasi');
			$session = array("norm" => $norm,"tkpasid" => $tkpasid, "noreg" => $noreg, "idreservasi" => $idReservasi);
			$this->session->set_flashdata('_reg_from_notifikasi', $session);
			redirect('registrasi/reg_rawat_inap');
			exit;
		}
	}

	public function get_all_notification()
	{
		$response = array(
			'status' => 0, 
			'message' => '', 
			'message_toastr' => '', 
			'show_notif' => 0, 
		);
		$userId = $this->session->userdata('userid');
		if($userId) {
			$result = $this->model->getDataNotifikasi( array("all_unit" => 1) );

			if( $result->num_rows() > 0 )
			{
				$row = $result->row();

				$day_interval = $row->LAMA_HARI;
				$toleransi = $row->TOLERANSI;

				//echo "1 <br>";
				$show_notif = 0;
				if( $this->session->userdata('isadmin') == 1 ){
					$show_notif = 1;
				}

				$message  = "";
				$message .= '<h4 style="line-height: 14px;">' .$row->TITLE. '</h4>';
				$message .= "<p>{$row->NOTIFIKASI}</p>";
				
				$messageToastr = $message;

				if( $row->IS_FORMULA == 1 )
				{
					$sql = stripslashes($row->FORMULA);

					$mins_parent = '';
					if( $input_form_value ){
						$mins_parent = substr($input_form_value,0,4);
					}

					//$query = $this->db->query( $sql, array($mins_parent,$input_form_value,$day_interval,$toleransi) );
					$query = $this->db->query( $sql, array($day_interval,$toleransi, $input_form_value) );
					$post_query = $this->db->last_query();

					if($query->num_rows() > 0)
					{
						$headers = array();
						$html  = "";
						$html .= '<div style="max-height:200px;overflow-y:scroll;">';
						$html .= '<table width="100%" class="table table-bordered">';

						$htmlToastr  = "";
						$htmlToastr .= '<div style="max-height:200px;overflow-y:scroll;">';
						$htmlToastr .= '<table width="100%" class="table">';
						$jmlColToastr = 3;

						if( !empty($row->HEADER) )
						{
							$html .= '<thead>';
							$headers = explode('|', $row->HEADER);
							$html .= '<th>NO</th>';
							foreach((array)$headers as $header){
								$html .= '<th>' .str_replace('_',' ',$header). '</th>';
							}
							$html .= '</thead>';

							$htmlToastr .= '<thead>';
							$headers = explode('|', $row->HEADER);
							$htmlToastr .= '<th>NO</th>';
							for($i=0; $i<$jmlColToastr; $i++) // cut the header and data
							{
								$htmlToastr .= '<th>' .str_replace('_',' ',$headers[$i]). '</th>';
							}
							$htmlToastr .= '</thead>';
						}

						$html .= '<tbody>';
						$htmlToastr .= '<tbody>';

						$j=0;
						
							foreach($query->result_array() as $r)
							{
								$j++;
								$html .= '<tr>';
								$html .= '<td>'.$j.'</td>';
								for($i=0; $i<count($headers); $i++)
								{
									$html .= '<td>' .$r[$headers[$i]]. '</td>';
								}
								$html .= '</tr>';

								$htmlToastr .= '<tr>';
								$htmlToastr .= '<td>'.$j.'</td>';
								for($i=0; $i<$jmlColToastr; $i++) // cut the header and data
								{
									$htmlToastr .= '<td style="white-space: nowrap;">' .$r[$headers[$i]]. '</td>';
								}
								$htmlToastr .= '</tr>';

							}
						
						$html .= '</tbody>';
						$html .= '</table>';
						$html .= '</div>';

						$html .= '<div style="padding:5px 0px;text-align:left;">Ditemukan data sejumlah : <b style="color:red;font-size:14px;">'.$query->num_rows().'</b></div>';
						$html .= '<a href="#" onclick="downloadNotifikasi(\''.addslashes($post_query).'\',\'' .$row->HEADER. '\', \''.$row->NOTIFIKASI_ID.'\')">[ Download ]</a>';
						$message  .= $html;

						$htmlToastr .= '</tbody>';
						$htmlToastr .= '</table>';
						$htmlToastr .= '</div>';

						$htmlToastr .= '<div style="padding:5px 0px;text-align:left;">Ditemukan data sejumlah : <b style="color:red;font-size:14px;">'.$query->num_rows().'</b></div>';
						$htmlToastr .= '<a href="#" onclick="downloadNotifikasi(\''.addslashes($post_query).'\',\'' .$row->HEADER. '\', \''.$row->NOTIFIKASI_ID.'\')">[ Download ]</a>';
						$htmlToastr .= '<a href="#" onclick="showDetailNotifikasi()">[ Tampilkan Detail ]</a>';
						$messageToastr .= $htmlToastr;
					}
					else
					{
						$show_notif = 0;
					}
				}

				$response['status'] = 1;
				$response['message'] = $message;
				$response['message_toastr'] = $messageToastr;
				$response['show_notif'] = $show_notif;
			} // end of if( $result->num_rows() > 0 )
		} // end of if($userId)
		echo json_encode($response);
		exit();
	}

	public function getNotifSisrut()
	{
		$response = array(
			'status' => 0, 
			'message' => '', 
			'message_toastr' => '', 
			'show_notif' => 0, 
		);
		$userId = $this->session->userdata('userid');

		if($userId) {
			$id = $this->input->post('id');
			
			if(empty($id)) {
				return $response;
			}

			$result = $this->model->getNotifikasi( $id );

			if( $result->num_rows() > 0 )
			{	
				$row = $result->row();

				$day_interval = $row->LAMA_HARI;
				$toleransi = $row->TOLERANSI;
				$show_notif = 1;

				$message  = "";
				$message .= '<h4 style="line-height: 14px;">' .$row->TITLE. '</h4>';
				$message .= "<p>{$row->NOTIFIKASI}</p>";
				
				$messageToastr = $message;

				if( $row->IS_FORMULA == 1 )
				{
					$kode_pegawai = $this->session->userdata('userid');
					$query2 = $this->db->query("SELECT MPG_KODE,
						TUPMUS.MST_UNIT_MSU_KODE KODE,
						TUPMUS.MSU_NAMA
						FROM MST_PEGAWAI MP
						LEFT JOIN (
							SELECT TUP.MST_PEGAWAI_MPG_KODE,
							TUP.MST_UNIT_MSU_KODE,
							MU.MSU_NAMA,
							ROW_NUMBER() OVER (PARTITION BY TUP.MST_PEGAWAI_MPG_KODE ORDER BY TUP.TUP_TGL_SKMULAI DESC) RN
							FROM TRANS_UNIT_PEGAWAI TUP
							LEFT JOIN MST_UNIT MU ON TUP.MST_UNIT_MSU_KODE = MU.MSU_KODE
							WHERE TUP.TUP_ISAKTIF = '1'
							) TUPMUS ON MP.MPG_KODE = TUPMUS.MST_PEGAWAI_MPG_KODE
					LEFT JOIN MST_USER MUX ON MUX.MST_PEG_MPG_KODE = MP.MPG_KODE
					WHERE MP.MPG_KODE IS NOT NULL
					AND MUX.MU_USERID = '$kode_pegawai'
					AND TUPMUS.RN = 1"
					);

					$kodeUnit = $query2->row();
					$kodeUnit2 = $kodeUnit->KODE;

					$query3 = $this->db->query("SELECT TNS_ID 
						FROM TRANS_NOTIFIKASI_SISRUTE A 
						LEFT JOIN MST_UNIT_INSTALASI B ON B.MINS_KODE = A.MST_UNIT_INST_MINS_KODE_TUJ 
						LEFT JOIN MST_UNIT C ON C.MSU_KODE = B.MINS_MSU_KODE 
						WHERE C.MSU_KODE = '" . $kodeUnit2 . "'
						AND NVL(A.TNS_IS_TINDAK_LANJUTI, 0) = 0");


					if($query3->num_rows() > 0)
					{
						$headers = array();
						$html  = "";
						$html .= '<div style="max-height:200px;overflow-y:scroll;">';
						$html .= '<table width="100%" class="table table-bordered">';

						$htmlToastr  = "";
						$htmlToastr .= '<div style="max-height:200px;overflow-y:scroll;">';
						$jmlColToastr = 3;
						$html .= '</div>';
						$message  .= $html;

						$htmlToastr .= '</tbody>';
						$htmlToastr .= '</table>';
						$htmlToastr .= '</div>';
						$htmlToastr .= '<a href="' .site_url('registrasi/response_sisrute') .'" onclick="">[ Menuju Halaman ]</a>';
						$messageToastr .= $htmlToastr;
					}
					else
					{
						$show_notif = 0;
					}
				}

				$response['status'] = 1;
				$response['message'] = $message;
				$response['message_toastr'] = $messageToastr;
				$response['show_notif'] = $show_notif;
			}
		} // end of if($userId)
		echo json_encode($response);
		exit();
	}


	public function getNotifPoliGigi()
	{
		$response = array(
			'status' => 0, 
			'message' => '', 
			'message_toastr' => '', 
			'show_notif' => 0, 
		);
		$userId = $this->session->userdata('userid');

		if($userId) {
			$id = $this->input->post('id');
			
			if(empty($id)) {
				return $response;
			}

			$result = $this->model->getNotifikasi( $id );

			if( $result->num_rows() > 0 )
			{	
				$row = $result->row();

				$day_interval = $row->LAMA_HARI;
				$toleransi = $row->TOLERANSI;
				$show_notif = 1;

				$message  = "";
				$message .= '<h4 style="line-height: 14px;">' .$row->TITLE. '</h4>';
				$message .= "<p>{$row->NOTIFIKASI}</p>";
				
				$messageToastr = $message;

				if( $row->IS_FORMULA == 1 )
				{
					$kode_pegawai = $this->session->userdata('userid');
					$query2 = $this->db->query("SELECT MPG_KODE,
						TUPMUS.MST_UNIT_MSU_KODE KODE,
						TUPMUS.MSU_NAMA
						FROM MST_PEGAWAI MP
						LEFT JOIN (
							SELECT TUP.MST_PEGAWAI_MPG_KODE,
							TUP.MST_UNIT_MSU_KODE,
							MU.MSU_NAMA,
							ROW_NUMBER() OVER (PARTITION BY TUP.MST_PEGAWAI_MPG_KODE ORDER BY TUP.TUP_TGL_SKMULAI DESC) RN
							FROM TRANS_UNIT_PEGAWAI TUP
							LEFT JOIN MST_UNIT MU ON TUP.MST_UNIT_MSU_KODE = MU.MSU_KODE
							WHERE TUP.TUP_ISAKTIF = '1'
							) TUPMUS ON MP.MPG_KODE = TUPMUS.MST_PEGAWAI_MPG_KODE
					LEFT JOIN MST_USER MUX ON MUX.MST_PEG_MPG_KODE = MP.MPG_KODE
					WHERE MP.MPG_KODE IS NOT NULL
					AND MUX.MU_USERID = '$kode_pegawai'
					AND TUPMUS.RN = 1"
					);

					$kodeUnit = $query2->row();
					$kodeUnit2 = $kodeUnit->KODE;

					$query3 = $this->db->query("SELECT TNS_ID 
						FROM TRANS_NOTIFIKASI_SISRUTE A 
						LEFT JOIN MST_UNIT_INSTALASI B ON B.MINS_KODE = A.MST_UNIT_INST_MINS_KODE_TUJ 
						LEFT JOIN MST_UNIT C ON C.MSU_KODE = B.MINS_MSU_KODE 
						WHERE C.MSU_KODE = '" . $kodeUnit2 . "'
						AND NVL(A.TNS_IS_TINDAK_LANJUTI, 0) = 0");


					if($query3->num_rows() > 0)
					{
						$headers = array();
						$html  = "";
						$html .= '<div style="max-height:200px;overflow-y:scroll;">';
						$html .= '<table width="100%" class="table table-bordered">';

						$htmlToastr  = "";
						$htmlToastr .= '<div style="max-height:200px;overflow-y:scroll;">';
						$jmlColToastr = 3;
						$html .= '</div>';
						$message  .= $html;

						$htmlToastr .= '</tbody>';
						$htmlToastr .= '</table>';
						$htmlToastr .= '</div>';
						$htmlToastr .= '<a href="' .site_url('registrasi/response_sisrute') .'" onclick="">[ Menuju Halaman ]</a>';
						$messageToastr .= $htmlToastr;
					}
					else
					{
						$show_notif = 0;
					}
				}

				$response['status'] = 1;
				$response['message'] = $message;
				$response['message_toastr'] = $messageToastr;
				$response['show_notif'] = $show_notif;
			}
		} // end of if($userId)
		echo json_encode($response);
		exit();
	}

}