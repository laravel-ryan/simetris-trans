<script type="text/javascript">
	// var link=document.createElement('link');
	// link.rel='stylesheet';
	// link.href="<?php echo base_url() ?>assets/css/global/trans_farmasi.css";
	// $("head").append(link);
</script>
<style>
	.flat-table {
		margin-bottom: 20px;
		border-collapse:collapse;
		font-family: Calibri, Arial, sans-serif;
		border: none;
		border-radius: 3px;
		-webkit-border-radius: 3px;
		-moz-border-radius: 3px;
	}
	.flat-table tr {
		-webkit-transition: background 0.3s, box-shadow 0.3s;
		-moz-transition: background 0.3s, box-shadow 0.3s;
		transition: background 0.3s, box-shadow 0.3s;
	}
	.flat-table th, .flat-table td {
		box-shadow: inset 0 -1px rgba(0,0,0,0.25);
	}
	.flat-table th {
		font-weight: normal;
		-webkit-font-smoothing: antialiased;
		padding: 1em;
		color: rgba(0,0,0,0.45);
		text-shadow: 0 0 1px rgba(0,0,0,0.1);
		font-size: 1.5em;
		font-weight: bold;
		background: #52be7f;
	}
	.flat-table td {
		/*color: #f7f7f7;*/
		padding: 0.7em 1em 0.7em 1.15em;
		text-shadow: 0 0 1px rgba(255,255,255,0.1);
		font-size: 1.4em;
	}
	.flat-table tr:nth-child(even) {
		background: #F6F6F6;
	}
	.flat-table tr:hover {
		background: rgba(0,0,0,0.1);
		font-weight: bold;
	}
	a:hover{
		text-decoration: none;
	}
</style>
<!-- Main section -->
	<div id="notifikasi" class="alert alert-info hide">
		<button type="button" class="close">&times;</button>
		<h4><p id="notifJudul"></p></h4>
		<p id="notifTeks"></p>
	</div>
	<div class="row-fluid">
		<div class="control-aksi btn-group span6"><!-- 
			<button class="btn btn-primary" type="button" id="btnAksiTambah"><i class="fa fa-lg fa-plus"></i>&nbsp;Tambah Baru</button>
			<button class="btn btn-warning" type="button" id="btnAksiUbah" disabled><i class="fa fa-lg fa-edit"></i>&nbsp;Ubah</button>
			<button class="btn btn-danger" type="button" id="btnAksiHapus" disabled><i class="fa fa-lg fa-trash-o"></i>&nbsp;Hapus</button>
			<button class="btn btn-success" type="button" id="btnAksiSimpan"><i class="fa fa-lg fa-save"></i>&nbsp;Simpan</button> -->
		</div>
		<div class="subheader span6">
			<span class="blinker">DOKUMEN <?php echo APP_NAME ?></span> 
		</div>
	</div>
	<?php //if (!empty($msg)) : ?>
	<div class="form-wrapper">
		<div id="wrapperReadonly"></div>
		<!-- content goes here -->
		<div class="row-fluid">
			<div id="containerFiles" class="span12">
				<table class="table flat-table">
					<thead>
						<tr>
							<th>NO.</th>
							<th>NAMA FILE</th>
							<th>JENIS FILE</th>
							<th>AKSI</th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ($files as $i => $file) : ?>
						<tr>
							<td><?= ($i+1) ?></td>
							<td><?= $file->title ?></td>
							<td><?= strtoupper($file->filetype) ?></td>
							<td><a href="<?= $file->link ?>" target="_blank"><i class="fa fa-lg fa-search-plus"></i>&nbsp;Preview</a></td>
						</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		</div>
		<!-- end of content -->
	</div>
	<?php //endif; ?>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/trans_farmasi.js"></script>
	<!-- hidden modals go here -->
	<div class="modalContainer">
		<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
			<div class="spinner"></div>
			<div class="div-notif">
				<span id="loading-notif" class="label label-important">Menyimpan</span>
			</div>
		</div>
	</div>