<h4>Manajemen Master Tarif Ambulance</h4>
<?php
/**
 * @author Adi
 * 
 * Manajemen Master Tarif
 */

$success = $this->session->flashdata('success');
$error = $this->session->flashdata('error');
if (!empty($success)) {
?>
   <script language="Javascript"> alert("<?php echo $success; ?>"); </script>
<?php
} if (!empty($error)) {
?>
   <script language="Javascript"> alert("<?php echo $error; ?>"); </script>
<?php
}
?>
<style>
.table a{
	color: #000000;
	text-decoration: none;
	font-style: normal;
}
.table a:hover{
	color: #0000FF;
	text-decoration: none;
	font-style: normal;
}
.paddKategori{
	padding: 6px 6px 6px 6px;
}
</style>
 
<!----------------------------------------------------END POP UP AKTIVASI-------------------------------------------------->

<!-----------------------------------------------------------BEGIN POP UP SEARCH------------------------------------------------------->
<!-- todo -->
<!-- <div id="modalSearch" class="modal hide fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
        <h3 id="myModalLabel">Cari Tarif</h3>
    </div>
    <div class="modal-body">
        <form class="well form-horizontal" id="formSearch" method="post" action="<?php echo site_url('master/mst_tarif_ambulance/searchByNamaTgl'); ?>">
            <table align="center" width="90%">
                <tr>
                    <td class="title">Tanggal Mulai</td>
                    <td>
                        <div id="dateCariAwal" class="input-append date">
                            <input class="tanggal" data-format="dd-MM-yyyy" type="text" name="cariTglAwal" id="cariTglAwal" readonly></input>
                            <span class="add-on">
                                <i data-time-icon="icon-time" data-date-icon="icon-calendar"></i>
                            </span>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td class="title">Nama Produk</td>
                    <td>
                        <input type="text" name="cariNama" id="cariNama"></input>
                    </td>
                </tr>
                <tr>
                    <td colspan="2">&nbsp;</td>
                </tr>
                <tr>
                    <td colspan="2" align="right">
                        <button type="submit" class="btn btn-success" id="submitSearch" >Cari</button>
                        <button type="button" class="btn btn-danger" id="batalSearch" onclick="$('#modalSearch').modal('hide');" >Batal</button>
                    </td>
                </tr>
            </table>
        </form>
    </div>
</div> -->
<!----------------------------------------------------END POP UP SEARCH-------------------------------------------------->

<!-- todo -->
 

<script type="text/javascript">
    $(document).ready(function() {
	/*
<?php if(checkPriviledge('503','EDIT') == ''){ ?>
	
		//AKSI EDIT INLINE
		$.fn.editable.defaults.mode = 'inline'; 
		
		$('a[name=tglAwal]').editable({
			format: 'dd-mm-yyyy', 
			showbuttons: false
		});
		$('a[name=tglAkhir]').editable({
			format: 'dd-mm-yyyy', 
			showbuttons: false
		});
		
		var tempPrevJasa = 0;
		var tempNewJasa = 0;
		var indexBaris = 0;
		
		function setJasa(obj,value){
			indexBaris = obj.parentNode.parentNode.rowIndex;
			value = value.replace('.','');
			value = value.replace(',','.');
			var num = new Number(value);
			if(value.indexOf('.') < 0){
				tempNewJasa = num.toFixed(2);
				tempNewJasa = tempNewJasa.replace('.',',');
			}else{
				tempNewJasa = value.replace('.',',');
			}
			ubahTarif(indexBaris,tempPrevJasa,tempNewJasa);
		}
		
		$('a[name=jasaRS]').editable({
			showbuttons: false,
			display: function(value) {
				setJasa(this,value);
				$(this).text(tempNewJasa);
			}
		});	
		$('a[name=jasaRS]').on('click',function(e) {
			tempPrevJasa = this.text;
		});
		
		$('a[name=jasaBHP]').editable({
			showbuttons: false,
			display: function(value) {
				setJasa(this,value);
				$(this).text(tempNewJasa);
			}
		});		
		$('a[name=jasaBHP]').on('click',function(e) {
			tempPrevJasa = this.text;
		});
		
		$('a[name=jasaAlat]').editable({
			showbuttons: false,
			display: function(value) {
				setJasa(this,value);
				$(this).text(tempNewJasa);
			}
		});	
		$('a[name=jasaAlat]').on('click',function(e) {
			tempPrevJasa = this.text;
		});
		
		$('a[name=jasaOper]').editable({
			showbuttons: false,
			display: function(value) {
				setJasa(this,value);
				$(this).text(tempNewJasa);
			}
		});	
		$('a[name=jasaOper]').on('click',function(e) {
			tempPrevJasa = this.text;
		});
		
		$('a[name=jasaAnes]').editable({
			showbuttons: false,
			display: function(value) {
				setJasa(this,value);
				$(this).text(tempNewJasa);
			}
		});	
		$('a[name=jasaAnes]').on('click',function(e) {
			tempPrevJasa = this.text;
		});
		
		$('a[name=jasaParam]').editable({
			showbuttons: false,
			display: function(value) {
				setJasa(this,value);
				$(this).text(tempNewJasa);
			}
		});	
		$('a[name=jasaParam]').on('click',function(e) {
			tempPrevJasa = this.text;
		});
		
<?php } ?>
	*/
        // for pagination
        var options = {
            optionsForRows : [100,200,500],
            rowsPerPage : 50,
            firstArrow : (new Image()).src="<?php echo base_url('assets/img/firstBlue.gif'); ?>",
            prevArrow : (new Image()).src="<?php echo base_url('assets/img/prevBlue.gif'); ?>",
            lastArrow : (new Image()).src="<?php echo base_url('assets/img/lastBlue.gif'); ?>",
            nextArrow : (new Image()).src="<?php echo base_url('assets/img/nextBlue.gif'); ?>",
            topNav : false
        };
        
        $('table#list-data').tablePagination(options);
        
        $(document).on("click", "button#btn-tambah", function() {
            // remove disabled properties
            enableForm('formTarif');
            clearForm('formTarif');
            $("#btn-submit").prop('disabled', false);
            $("#btn-reset").prop('disabled', false);
            $("#btn-batal").prop('disabled', false);
            $('#inputKode').prop('readonly', false);

            // set aksi
            $('#aksi').val('create');
        });

        $(document).on("click", "button#btn-ubah", function() {
            if($('#inputKode').val()==='') {
                alert('Pilih dahulu data yang akan diubah');
            } else {
                enableForm('formTarif');
                $("#btn-submit").prop('disabled', false);
                $("#btn-reset").prop('disabled', false);
                $("#btn-batal").prop('disabled', false);
                $('#inputKode').prop('readonly', true);

                // set aksi
                $('#aksi').val('update');
            }
        });

        $(document).on("click", "button#btn-hapus", function() {
            if($('#inputKode').val()==='') {
                alert('Pilih dahulu data yang akan dihapus');
            } else {
                var kode = $("#inputKode").val();
                confirm = confirm('anda yakin ingin menghapus data ini?');
                if(confirm === true) {
                    $.ajax
                    ({
                        type: 'post',
                        data: {id: kode},
                        url: "<?php echo site_url('master/mst_tarif_ambulance/del'); ?>",
                        success: function()
                        {
                            window.location.href = "<?php echo site_url('master/mst_tarif_ambulance'); ?>";
                        }
                    });
                }
            }
        });

        $(document).on("click", "button#btn-reset", function() {
            clearForm('formTarif');
        });

        $(document).on("click", "button#btn-batal", function() {
            clearForm('formTarif');
            disableForm('formTarif');
            // reset aksi
            $('#aksi').val('');
        });

       
        $(document).on('click', '#btn-submit', function() {
            $('#formTarif').submit();
	});

        $(document).on('click', '#submitSearch', function() {
            var tglAwal = $('#cariTglAwal').val();
            var nama = $('#cariNama').val();
            if(!tglAwal.length && !nama.length) {
                alert('Tanggal awal atau nama produk harap diisi..');
                return false;
            }
		});
		
        $(document).on('click', '#refresh', function() {
            window.location.href = "<?php echo site_url('master/mst_tarif_ambulance'); ?>";
        });
 

    });
</script>

<script type="text/javascript">
		
    function ubahTarif(row,val1,val2){
        var tabelTarif = document.getElementById('list-data');

        val1 = val1.replace('.',''); //hapus pemisah 3 digit ribuan '.'
        var num1 = new Number(val1.replace(',','.')); //format desimal ',' jadi '.'
        var num2 = new Number(val2.replace(',','.'));

        var prevTarif = tabelTarif.rows[row].cells[10].textContent; //letak kolom tarif
        prevTarif = prevTarif.replace('.','') //hapus pemisah 3 digit ribuan '.'

        var num3 = new Number(prevTarif.replace(',','.')); //format desimal ',' jadi '.'
        result = num3-num1+num2;
        result = result.toFixed(2);

        tabelTarif.rows[row].cells[10].textContent = result.replace('.',','); //format desimal '.' jadi ','
    }

    //AKSI TR KATEGORI PRODUK
    function getTarifByProduk(id) {
        $('#idProduk').val(id);
        $('#formProduk').submit();
    }		
	
    function disableForm(id) {
        var group = document.getElementById(id);
        var inputs = group.getElementsByTagName("input");
        var selects = group.getElementsByTagName("select");
        for (var i = 0; i < inputs.length; i++) {
            inputs[i].disabled = true;
        }
        for (var i = 0; i < selects.length; i++) {
            selects[i].disabled = true;
        }
    }

    function enableForm(id) {
        var group = document.getElementById(id);
        var inputs = group.getElementsByTagName("input");
        var selects = group.getElementsByTagName("select");
        for (var i = 0; i < inputs.length; i++) {
            inputs[i].disabled = false;
        }
        for (var i = 0; i < selects.length; i++) {
            selects[i].disabled = false;
        }
    }

    function clearForm(id) {
        var group = document.getElementById(id);
		for (var i = 0; i < group.elements.length; i++){
           if ('submit' != group.elements[i].type && 'reset' != group.elements[i].type){
               group.elements[i].checked = false;
               group.elements[i].value = '';
               group.elements[i].selectedIndex = 0;
           }
       }
    }

    window.onload = disableForm('formTarif');
</script>
<script type="text/javascript">
  $(function() {
    $('#datePickerAwal').datetimepicker({
	  format: "dd-MM-yyyy",
      language: 'pt-BR'
    });
  });
  $(function() {
    $('#datePickerAkhir').datetimepicker({
	  format: "dd-MM-yyyy",
      language: 'pt-BR'
    });
  });
  $(function() {
    $('#dateCariAwal').datetimepicker({
	  format: "dd-MM-yyyy",
      language: 'pt-BR'
    });
  });
</script>