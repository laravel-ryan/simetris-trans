<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Monitoring_work_order_labu_darah extends MY_Controller {

	public function __construct(){
		parent::__construct();
		$this->menu['top_menu'] = TRUE;
		$this->data = array();

		$this->load->model("uptd/monitoring_wo_labu_darah_model");
	}

	public function index()
	{
		$this->render('view_monitoring_wo_labu_darah', $data, $this->menu, FALSE);
	}

	public function load_data()
	{
		$postData = $this->input->post();

		$dataResult = $this->monitoring_wo_labu_darah_model->getDataMonitoringWoLabuDarah( $postData );

		$dataLaporan = array();
		foreach($dataResult->result() as $no=>$row){
			$row->NO = ($no+1);
			$dataLaporan[] = $row;
		}
		echo json_encode($dataLaporan);
		exit;
	}
}