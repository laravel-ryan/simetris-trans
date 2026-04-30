<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

require_once dirname(__FILE__) . '/tcpdf/tcpdf.php';

class Pdf_with_header extends TCPDF
{
	public $param;

	function __construct($param = array())
	{
		parent::__construct();
		$this->param = $param;
		$this->setHeaderFont(Array('times', '', 8));
		$this->setFooterFont(Array('times', 'I', 8));
		$this->SetHeaderMargin(3);
		$this->SetMargins(10, 50, 10);
		$this->setPageOrientation('P');
		$this->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);
		$this->SetFooterMargin(PDF_MARGIN_FOOTER);
		$this->SetAutoPageBreak(true, 25);
	}

	public function Header() {
		$isKopSurat = $this->param['rs']->IS_KOP_SURAT ?? IS_KOP_SURAT;
		if ($isKopSurat) {
			$this->writeHTMLCell(60, 30, HEADER_UTAMA_UPPER_LEFT_CORNER_X, 12, '<img style="" src="'. FCPATH . '/assets/img/' . APP_LOGO2 . '" height="75">', 0, 0, false, true, 'C', true);
			$this->setFont(HEADER_FONT_UTAMA,'',14);
			$this->SetTextColor(3, 184, 164);
			$this->writeHTMLCell(250, 40, HEADER_SEKUNDER_UPPER_LEFT_CORNER_X, 10, HEADER_NAMA_INSTITUSI, 0, 0, false, true, 'L', true);

			$this->setFont(HEADER_FONT_SEKUNDER_B, '', 11);
			$this->SetTextColor(87,103,101);
			$this->writeHTMLCell(250, 30, HEADER_SEKUNDER_UPPER_LEFT_CORNER_X, 15, HEADER_UNIT_ORGANISASI, 0, 0, false, true, 'L', true);

			$this->setFont(HEADER_FONT_SEKUNDER, '', 12);
			$this->SetTextColor(87,103,101);
			$this->writeHTMLCell(250, 30, HEADER_SEKUNDER_UPPER_LEFT_CORNER_X, 20, HEADER_SATUAN_KERJA, 0, 0, false, true, 'L', true);

			$this->SetFont(HEADER_FONT_SEKUNDER, '', 8);
			$this->SetXY(HEADER_SEKUNDER_UPPER_LEFT_CORNER_X, 26);
			$this->writeHTML('
                    <table style="width: 100%;">
                        <tr>
                            '. HEADER_LINE_ONE .'
                        </tr>
                        <tr>
                            '. HEADER_LINE_TWO .'
                        </tr>
                        <tr>
                            '. HEADER_LINE_THREE .'
                        </tr>
                    </table>
                ', true, false, false, false, 'L');
			$this->Line(10, 40, 200, 40, array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => ''));

			if (!empty($this->param['is_fast_track'])) {
				$y = 40;
				$x = 147;
				$this->SetTextColor(255, 0, 0);
				$this->SetAlpha(1);
				$this->StartTransform();
				$this->Rotate(0, $x, $y);
				$this->SetFont("courier", "", 25);
				if ($this->param['is_fast_track'] === '1') {
					$this->Text($x, $y, "FAST TRACK");
				} else if ($this->param['is_fast_track'] === '2') {
					$this->Text(165, $y, "URGENT");
				} else if ($this->param['is_fast_track'] === '3') {
					$this->Text($x, $y, "EMERGENCY");
				}
				$this->StopTransform();
				$this->SetAlpha(1);
			}
		}
	}
}

/* End of file Pdf.php */
/* Location: ./application/libraries/Pdf.php */