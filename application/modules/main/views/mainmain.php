<script type="text/javascript">
	var input = 27;
	var output = '';
	var loncat = 1;
	var kelakon = 1;
	var jenis = 'ongko'; //bintang ongko
	var mainkan = function(keri) {
		for (var i = 1; i <= keri; i++) {
			if(jenis == 'ongko'){
				output += i+' ';
				if(loncat == kelakon){
					jenis = 'bintang';
				}
				kelakon++;
			}
			else{
				output += '* ';
				jenis = 'ongko';
				if(loncat == 1){
					loncat = 2;
				}
				else{
					loncat = 1;
				}
				kelakon = 1;
			}
		}
	}

	mainkan(input);
	console.log(output);
</script>

<script type="text/javascript">
// input number = 25
// output string = 1 * 3 4 * 6 * 8 9 * 11 * 13 14 * 16 * 18 19 * 21 * 23 24 *
// ini benar g?

// rc 1 2
// fs 0 1
// ii 1 2

// 2 1
// 0 
</script>