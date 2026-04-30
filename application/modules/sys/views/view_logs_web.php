<style>
.container { width: 100%; margin: 0; }
.row.full-width { width: 100%; box-sizing: border-box; position: relative; display: block; margin: 0; }
.control-aksi { padding: 10px 0; }
label.help { border-bottom: 1px dashed #04C; }
input.form-control { margin-right: 20px; }
input[type=number].form-control { width: 100px; }
#log-display { min-height: 300px; overflow-y: scroll; font-family: monospace; background: #000; color: #00CD00; white-space: pre-line;}
</style>
<div class="row container">
  <div class="col-sm-12">
    <div class="panel panel-default">
      <div class="panel-heading">Filter</div>
      <div class="panel-body">
        <form class="form-inline control-aksi" role="form">
          <div class="form-group">
            <label class="" for="tanggal">Lihat log tanggal</label>
            <input type="text" name="tanggal" class="form-control" id="tanggal" placeholder="yyyy/mm/dd" value="<?php echo $tanggal ?>">
          </div>
          <div class="form-group" style="display: none;">
            <label class="help" for="start" title="Kosongkan untuk melihat mulai baris terakhir">Mulai baris ke</label>
            <input type="number" name="start" class="form-control" id="start" value="<?php echo $start ?>">
          </div>
          <div class="form-group">
            <label class="help" for="n" title="dihitung mulai baris terakhir">Jumlah baris</label>
            <input type="number" name="n" class="form-control" id="n" value="<?php echo $n ?>">
          </div>
          <div class="form-group" style="display: none">
            <label class="" for="q">Keyword</label>
            <input type="text" name="q" class="form-control" id="q" placeholder="pencarian" value="<?php echo $q ?>">
          </div>
          <button type="submit" class="btn btn-default"><i class="fa fa-refresh"></i> Refresh</button>
        </form>
      </div>
    </div>
  </div>
</div>
<div class="row container">
  <div class="col-sm-12">
    <div class="panel panel-default">
      <div class="panel-heading">Web Server Log</div>
      <div id="log-display" class="panel-body">
        <?php echo $logs ?>
      </div>
    </div>
  </div>
</div>

<script>
  $(document).ready(function() {
    $('#tanggal').datepicker({
      dateFormat: 'yy/mm/dd'
    });
    $('#log-display').resizable({
      handles: 's'
    });
    $('#log-display').height($(window).height()-400);
    $(window).on('resize', function(event) {
      $('#log-display').height($(window).height()-400);
    });
  });
</script>