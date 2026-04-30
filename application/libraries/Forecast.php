<?php
/**
 * 
 */
class Forecast {

  private $alpha;
  private $beta;
  private $gamma;
  private $L;
  private $series;
  private $levels;
  private $trends;
  private $seasonals;
	
	function __construct() {
		// code...
	}

	function ets($data, $alpha, $beta, $gamma, $periods) {
		$n = count($data);

		if ($n < 3 || $alpha < 0 || $alpha > 1 || $beta < 0 || $beta > 1 || $gamma < 0 || $gamma > 1 || $periods < 1) {
			return false; // Validasi parameter
		}

		// Inisialisasi level, trend, dan seasonal component
		$level = $data[0];
		$trend = ($data[1] - $data[0]) / 2;
		$seasonal = $data[1] - $data[0];

		$forecast = array();

		for ($i = 0; $i < $n + $periods; $i++) {
			if ($i < $n) {
				$value = $data[$i];
			} else {
				// Periode-proses peramalan
				$m = $i - $n;
				$value = $level + $m * $trend + $seasonal;
			}

			// Perhitungan ETS
			$prev_level = $level;
			$prev_trend = $trend;
			$prev_seasonal = $seasonal;

			$level = $alpha * $value + (1 - $alpha) * ($prev_level + $prev_trend);
			$trend = $beta * ($level - $prev_level) + (1 - $beta) * $prev_trend;
			$seasonal = $gamma * ($value - $level) + (1 - $gamma) * $prev_seasonal;

			// Peramalan
			if ($i >= $n) {
				$forecast[] = $level + ($m + 1) * $trend + $seasonal;
			}
		}
		return $forecast;
		// return array_slice($forecast, $n, $periods);
	}

	// // Contoh penggunaan fungsi
	// $data = [10, 12, 14, 16, 18];
	// $alpha = 0.2;
	// $beta = 0.2;
	// $gamma = 0.2;
	// $periods = 3;

	// $forecast = ets($data, $alpha, $beta, $gamma, $periods);

	// echo "Data Historis: " . implode(", ", $data) . "<br>";
	// echo "Konstanta Smoothing Alpha: " . $alpha . "<br>";
	// echo "Konstanta Smoothing Beta: " . $beta . "<br>";
	// echo "Konstanta Smoothing Gamma: " . $gamma . "<br>";
	// echo "Jumlah Periode Peramalan: " . $periods . "<br>";
	// echo "Hasil Peramalan: " . implode(", ", $forecast);

	function exponential_smoothing($data, $alpha) {
		$n = count($data);
		
		if ($n < 1 || $alpha < 0 || $alpha > 1) {
			return false; // Validasi parameter
		}
		
		$forecast = array();
		$forecast[0] = $data[0]; // Inisialisasi peramalan pertama dengan data pertama
		
		for ($i = 1; $i < $n; $i++) {
			$forecast[$i] = $alpha * $data[$i] + (1 - $alpha) * $forecast[$i - 1];
		}
		
		return $forecast;
	}

	// // Contoh penggunaan fungsi
	// $data = [10, 12, 14, 16, 18]; // Data historis
	// $alpha = 0.2; // Konstanta smoothing

	// $forecast = exponential_smoothing($data, $alpha);

	// echo "Data Historis: " . implode(", ", $data) . "<br>";
	// echo "Konstanta Smoothing (alpha): " . $alpha . "<br>";
	// echo "Hasil Peramalan: " . implode(", ", $forecast);

	/* Triple exponential holt winters smoothing */

	/**
	 * Smooth supplied timeline data 3 ways - overall, by trend and by season. 
	 * https://github.com/ianbarber/PHPIR/blob/master/holtwinters.php
	 *
	 * @param array $data - 1d array of data
	 * @param int $season_length  - the number of entries that represent a 'season'
	 * @param float $alpha - data smoothing factor
	 * @param float $beta - trend smoothing factor
	 * @param float $gamma - seasonality smoothing factor
	 * @param float $dev_gamma - smoothing factor for deviations
	 * @return array - the smoothed data
	 */
	function holt_winters($data, $season_length = 7, $alpha = 0.2, $beta = 0.01, $gamma = 0.01, $dev_gamma = 0.1) {
		
		// Calculate an initial trend level
		$trend1 = 0;
		for($i = 0; $i < $season_length; $i++) {
			$trend1 += $data[$i];
		}
		$trend1 /= $season_length;
		
		$trend2 = 0;
		for($i = $season_length; $i < 2*$season_length; $i++) {
			$trend2 += $data[$i];
		}
		$trend2 /= $season_length;
		
		$initial_trend = ($trend2 - $trend1) / $season_length;
		
		// Take the first value as the initial level
		$initial_level = $data[0];
			
		// Build index
		$index = array();
		foreach($data as $key => $val) {
			$index[$key] = $val / ($initial_level + ($key + 1) * $initial_trend);
		}
		
		// Build season buffer
		$season = array_fill(0, count($data), 0);
		for($i = 0; $i < $season_length; $i++) {
			$season[$i] = ($index[$i] + $index[$i+$season_length]) / 2;
		}
		
		// Normalise season
		$season_factor = $season_length / array_sum($season);
		foreach($season as $key => $val) {
			$season[$key] *= $season_factor;
		}
		
		
		$holt_winters = array();
		$deviations = array();
		$alpha_level = $initial_level;
		$beta_trend = $initial_trend;
		foreach($data as $key => $value) {
			$temp_level = $alpha_level;
			$temp_trend = $beta_trend;
			
			$alpha_level = $alpha * $value / $season[$key] + (1.0 - $alpha) * ($temp_level + $temp_trend);
			$beta_trend = $beta * ($alpha_level - $temp_level) + ( 1.0 - $beta ) * $temp_trend;
			
			$season[$key + $season_length] = $gamma * $value / $alpha_level + (1.0 - $gamma) * $season[$key];
			
			$holt_winters[$key] = round(($alpha_level + $beta_trend * ($key + 1)) * $season[$key], 2);
			$deviations[$key] = $dev_gamma * abs($value - $holt_winters[$key]) + (1-$dev_gamma) 
									* (isset($deviations[$key - $season_length]) ? $deviations[$key - $season_length] : 0);
		}
		
		/* Could forecast a bit!
		for($i = 1; $i <= $season_length; $i++) {
			$holt_winters[$key + $i] = $alpha_level + $beta_trend * $season[$key + $i];
		}
		*/
		
		return array($holt_winters, $deviations);
	}


/* 
 * Multiplicative Implementation 
 * http://en.wikipedia.org/wiki/Exponential_smoothing#Triple_exponential_smoothing
 *
 * Holt-Winter is a triple exponential smoothing algorithm 
 * involving the following factors / parameters:
 *  alpha: data smoothing factor 0 < alpha < 1
 *  beta: trend smoothing factor 0 < beta < 1
 *  gamma: seasonal smoothing factor 0 < gamma < 1
 *  L: period length
 * */
    public function holt_winters2($alpha, $beta, $gamma, $L, $series, $num_target)
    {
        $this->alpha = $alpha;
        $this->beta = $beta;
        $this->gamma = $gamma;
        $this->L = $L;
        $this->series = $series;
        $num_series = count($series);

        $this->build_model();
        $result = array();
        for ($i=0; $i < $num_target; $i++) { 
        	$result[] = round($this->forecast($num_series+$i), 2);
        }
        return $result;
    }

    private function build_model()
    {
        $this->initialize_levels();
        $this->initialize_trends();
        $this->initialize_seasonals();
echo '<pre style="text-align:left">Forecast.php:'.__LINE__.";\n";
print_r($this->levels);
echo '<pre style="text-align:left">Forecast.php:'.__LINE__.";\n";
print_r($this->trends);
echo '<pre style="text-align:left">Forecast.php:'.__LINE__.";\n";
print_r($this->seasonals);
        for ($i = $this->L; $i < count($this->series); $i++) {
            $x = $this->series[$i];
            $s0 = $this->seasonals[$i-$this->L];
            $l0 = $this->levels[$i-1];
            $t0 = $this->trends[$i-1];

            $l = $this->alpha * $x / $s0 + (1 - $this->alpha) * ($l0 + $t0);
            $t = $this->beta * ($l - $l0) + (1 - $this->beta) * $t0;
            $s = $this->gamma * ($x / $l) + (1 - $this->gamma) * $s0;

            $this->levels[$i] = $l;
            $this->trends[$i] = $t;
            $this->seasonals[$i] = $s;
        }
echo '<pre style="text-align:left">Forecast.php:'.__LINE__.";\n";
print_r($this->levels);
echo '<pre style="text-align:left">Forecast.php:'.__LINE__.";\n";
print_r($this->trends);
echo '<pre style="text-align:left">Forecast.php:'.__LINE__.";\n";
print_r($this->seasonals);
echo '<pre style="text-align:left">Forecast.php:'.__LINE__.";\n";
print_r($);
die("\n;nanda;");
    }

    private function initialize_levels()
    {
        $this->levels = array();
        $sum = 0;
        for ($i = 0; $i < $this->L - 1; $i++) {
            $this->levels[] = null;
            $sum += $this->series[$i];
        }
        $sum += $this->series[$this->L-1];
        $this->levels[] = $sum / $this->L;
    }

    private function initialize_trends()
    {
        $this->trends = array();
        for ($i = 0; $i < $this->L - 1; $i++) {
            $this->trends[] = null;
        }
        $this->trends[] = 0;
    }

    private function initialize_seasonals()
    {
        $this->seasonals = array();
        for ($i = 0; $i < $this->L; $i++) {
            $this->seasonals[] = $this->series[$i] / $this->levels[$this->L-1];
        }
    }

    public function forecast($k)
    {
        $m = $k - count($this->series) + 1;
        if ($m <= 0) {
            throw new Exception("Supposed to forecast future series");
        }

        $i = count($this->series)-1;
        $j = $i - $this->L + (($m-1) % $this->L) + 1;
        $forecast = ($this->levels[$i] + $m * $this->trends[$i]) * $this->seasonals[$j];

        return $forecast;
    }

}
?>