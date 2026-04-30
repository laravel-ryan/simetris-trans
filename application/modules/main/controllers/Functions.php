<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Functions extends MY_Controller {

	public function __construct() {
		parent::__construct();
	}

	public function index() {
		
	}
	/*
	 * By Nanda Widyatama
	 * Digunakan untuk men-generate kode pixel gambar untuk dicetak di printer TSC
	 * Input berupa filename png monochrome 1bit
	 * Output berupa file .js yang berisi variabel JSON
	 */
	public function png_to_tscdata($inputfilenamepng) {
		try {
			$basedir = base_url('assets/img/symbols');
			$filename = rtrim($basedir,'/').'/'.ltrim($inputfilenamepng);
			$img = imagecreatefrompng($filename);
			$size = getimagesize($filename);
			$width = $size[0];
			$height = $size[1];
			$y = 0;
			$widthceil = ceil($width / 8) * 8;
			$datachar = array();
			
			while ($y < $height) {
				$x=0;
				while ($x < $widthceil) {
					if ($x > ($width-1)) {
						$pxcolor = 1;
					} else {
						$pxcolor = imagecolorat($img, $x, $y);
						if ($pxcolor > 1) {
							$pxcolor = $pxcolor > ((255^3)/2) ? 1 : 0;
						}
					}
					// group by bytes
					if(!isset($datachar[$y][floor($x/8)])) 
						$datachar[$y][floor($x/8)] = '';
					$datachar[$y][floor($x/8)] .= (string) $pxcolor;
					$x++;
				}
				$y++;
			}

			// processing to TSPL languange for TSC printer
			$stringchr = $string = '';
			foreach ($datachar as $y => $vals) {
				$i = 0;
				foreach ($vals as $x => $val) {
					$stringchr .= chr(bindec($val));
					$pixeldata[] = bindec($val);
					$string .= ($val.' ');
				}
				$string .= "\n";
			}
			$res = array(
				'width' => $widthceil, // bytes
				'tscwidth' => $widthceil/8, // bytes
				'height' => $height, // pixels
				'datapixel' => $pixeldata,
				//'datastring' => $string
				);
			$outputfile = FCPATH.'assets/img/symbols/'.str_replace('png', 'js', strtolower($inputfilenamepng));
			if ( ! $fp = @fopen($outputfile, 'w')) {
				return FALSE;
			}
			flock($fp, LOCK_EX);
			fwrite($fp, json_encode($res));
			flock($fp, LOCK_UN);
			fclose($fp);
			echo 'Konversi berhasil, data disimpan di '.str_replace(FCPATH, '', $outputfile);
		} catch (Exception $e) {
			echo '<pre style="text-align:left">functions.php:'.__LINE__.";\n";
			print_r($e);
		}
		return true;
	}

	/*
	 * By Nanda Widyatama
	 * Digunakan untuk men-generate barcode as image
	 * Input $string : string yang akan dikonversi ke barcode font
	 * Input $type   : jenis barcodenya (https://framework.zend.com/manual/1.11/en/zend.barcode.objects.html), standar : code25|code39|code128|ean8|ean13
	 * Input $height : tinggi barcodenya
	 * Output berupa image render barcode
	 */
	public function get_barcode ($string, $type = 'code128', $height = 50) {
		// Load library
		$this->load->library('zend');
		// Load in folder Zend
		$this->zend->load('Zend/Barcode');
		if (empty($string)) {
			$string = 'empty';
			$type = 'code128';
		}
		// Generate barcode
		Zend_Barcode::render($type, 'image', array(
			'text'=>$string, 
			'barHeight' => $height
		), array());
	}

}

/* End of file functions.php */
/* Location: ./controllers/functions.php */