<form id="frominputsupplier" METHOD="POST" Action="<?php echo site_url('master/mst_farmasi/saveMasterData') ?>"> 

<div id="example1" class="handsontable"></div>


</form>
<!--  template append row -->
<table style="display:none">
<tbody id="emptyDetilInput" style="display:none" class="sembunyi">
	<tr>
		<td >blanko</td>
		<td>
			<select width="100px" id="supplierselect_blanko" name="input_master_data_farmasi_supplier_blanko[supplierselect]">
				<?php 
					echo "<option></option>";
					foreach ($data_supplier as $key => $value) {
						echo '<option  data-identitas="blanko" data-active="'.$value['MPBF_ISAKTIF'].'"  value="'.$value['MPBF_KODE'].'">'.$value['MPBF_NAMA'].'</option>';
					}
				 ?>
			</select>
		</td>
		<td style="text-align:center">
			<input id="supplieraktif_blanko" type="checkbox"  name="input_master_data_farmasi_supplier_blanko[supplieraktif_blanko]" />
		</td>
		<td><input type="text"  name="input_master_data_farmasi_supplier_blanko[nomersupplier]" /></td>

	</tr>    
</tbody>
</table>
<!--  end template append row -->

<div class="btn-group">
	<button class="btn " type="button" id="btnTambah"><i class="icon-plus"></i> Tambah </button>
	<button class="btn " type="button" id="btnHapus"><i class="icon-trash"></i> Hapus</button>
	<button class="btn " type="button" id="btn-simpan-supplier"><i class="icon-envelope"></i> Simpan</button>
</div>
<style type="text/css">
body {background: white; margin: 20px;}
h2 {margin: 20px 0;}
.handsontable .currentRow {
  background-color: #E7E8EF;
}

.handsontable .currentCol {
  background-color: #F9F9FB;
}
</style>
<script type="text/javascript">
$(document).ready(function () {

 function getCarData() {
    return [
      ["Nissan", 2009, "black", "black"],
      ["Nissan", 2006, "blue", "blue"],
      ["Chrysler", 2004, "yellow", "black"],
      ["Volvo", 2012, "white", "gray"]
    ];
  }

function myAutocompleteRenderer(instance, td, row, col, prop, value, cellProperties) {
    Handsontable.AutocompleteCell.renderer.apply(this, arguments);
    td.style.fontStyle = 'italic';
    td.title = 'Type to show the list of options';
}
  
function colorHighlighter(item) {
var query = this.query.replace(/[\-\[\]{}()*+?.,\\\^$|#\s]/g, '\\$&');
var label = item.replace(new RegExp('(' + query + ')', 'ig'), function ($1, match) {
  return '<strong>' + match + '</strong>';
});
return '<span style="margin-right: 10px; background-color: ' + item + '">&nbsp;&nbsp;&nbsp;</span>' + label;
}

$("#example1").handsontable({
          data: getCarData(),
          startRows: 7,
          startCols: 4,
          colHeaders: ["Car", "Year", "Chassis color", "Bumper color"],
          columns: [
            {
              type: {renderer: myAutocompleteRenderer, editor: Handsontable.AutocompleteEditor},
              options: {items: 10}, //`options` overrides `defaults` defined in bootstrap typeahead
              source: function (query, process) {
                $.ajax({
                  url: '<?php echo site_url('master/mst_farmasi/load_data_supplier') ?>',
                  data: {
                    query: query
                  },
                  success: function (response) {
                    console.log("response", response);
                    process(response);
                  }
                });
              },
              strict: true
            },
            {} /*Year is a default text column*/,
            {} /*Chassis color is a default text column*/,
            {} /*Bumper color is a default text column*/
          ]
        });


});
</script>
