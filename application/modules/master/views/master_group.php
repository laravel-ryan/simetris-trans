<!-- Overview
================================================== -->
<section id="overview">
	<div class="btn-group">
	  <button class="btn btn-primary" type="button"><i class="icon-plus"></i> Tambah Baru</button>
	  <button class="btn btn-warning" type="button"><i class="icon-edit"></i> Ubah</button>
	  <button class="btn btn-danger" type="button"><i class="icon-trash"></i> Hapus</button>
	</div>
	<div class="well">
		<h3>Tambah/Ubah Grup</h3>
	    <form class="form-horizontal" action="<?php echo site_url('master/mst_group') ?>" method="post">
		    <div class="control-group">
			    <label class="control-label" for="inputNamaGrup">Nama Grup</label>
			    <div class="controls">
			    <input type="text" id="inputNamaGrup" placeholder="Nama Grup" name="groupname"> <i class="icon-asterisk"></i>
			    </div>
		    </div>
		    <div class="control-group">
			    <label class="control-label" for="inputDeskripsi">Deskripsi</label>
			    <div class="controls">
			    <textarea id="inputDeskripsi" name="groupdescription"></textarea>
			    </div>
		    </div>
	    
	    <h4>Hak Akses Grup</h4>
		    <input class="btn btn-success" type="submit" value="Simpan">
		  	<input class="btn" type="reset" value="Reset">
		  	<button class="btn btn-danger" type="button">Batal</button>
		</form>
	</div>
    <form class="form-search">
	    <input type="text" class="input-medium search-query" placeholder="Nama Group">
	    <button type="submit" class="btn">Search</button>
    </form>
	<table class="table table-bordered">
      <thead>
        <tr>
          <th>#</th>
          <th>Nama Grup</th>
          <th>Deskripsi Grup</th>
          <th>Aplikasi</th>
        </tr>
      </thead>
      <tbody>
      	<?php
      		if (!empty($list_group)) {
      			$number = 0;
      			foreach ($list_group as $lg) {
      				$number++;
      				echo '<tr>
				          <td>'.$number.'</td>
				          <td>'.$lg->MG_NAMEGROUP.'</td>
				          <td>'.$lg->MG_KETGROUP.'</td>
				          <td>'.$lg->MA_NAMA.'</td>
				        </tr>';
      			}
      		}
      	?>
      </tbody>
    </table>
</section>