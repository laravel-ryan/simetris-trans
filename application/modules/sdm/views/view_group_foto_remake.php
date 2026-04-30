<div class="span12" class="sectionPad">
  <div class="span4">
    <div class="span12" style="padding: 10px; position: relative;">
      <div style="height: 200px; width: 150px; margin: 0; background: #CACACA; overflow-y: hidden;">
        <img id="imgFoto" src="<?php echo site_url('sdm/trans_penugasan_pegawai/loadFotoPegawaiByKodePegawai/') ?>" alt="" width="100%" height="auto">
      </div>
      <canvas id="imgFotoPreview" width="150" height="200" style="position: absolute; left: 10px; top: 10px;"></canvas>
    </div>
  </div>
  <div class="span6">
    <br/>
    <div class="control-group">
      <input type="file" id="btnBrowse" name="foto" accept="image/jpg">
    </div>
  </div>
  <div id="toggleState" class="span9" style="margin-top: 20px;">

    <input type="hidden" id="hiddenIsAktif" name="isAktif" value="1">

    <div class="btn-group" data-toggle="buttons-radio">
      <input type="button" class="btn btn-success active" class-toggle="btn" id="statusAktif" name="aktif" value="Aktif">
      <input type="button" class="btn" class-toggle="btn-danger" id="statusNonAktif" name="nonAktif" value="Nonaktif">
    </div>
  </div>
</div>
<script>
  $(document).ready(function() {
    var canvas = $('#imgFotoPreview').get(0);
    var context = canvas.getContext('2d');
    $('#btnBrowse').on('change', function(event) {
      $('#imgFotoPreview').show();
      var file = this.files[0];
      var reader = new FileReader();
      reader.onload = function(evt) {
        var img = new Image();
        img.onload = function() {
          var width = canvas.width;
          var height = canvas.height;
          var x = 0;
          var y = 0;
          var is_portrait = this.width / this.height < 1 ? true : false;
          if (is_portrait) {
            new_width = width;
            new_height = width * this.height / this.width;
            y = -((new_height / 2) - (height / 2));
          } else {
            new_width = height * this.width / this.height;
            new_height = height;
            x = -((new_width / 2) - (width / 2));
          }
          context.clearRect(0, 0, canvas.width, canvas.height);
          context.drawImage(this, x, y, new_width, new_height);
          context.font="24px verdana";
          context.fillStyle='rgba(255,255,255,0.5)';
          context.fillText('PREVIEW',10,30);
          context.fillStyle='rgba(0,0,0,0.5)';
          context.fillText('PREVIEW',10,170);
          var pngUrl = canvas.toDataURL();
        }
        img.src = evt.target.result;
      }
      reader.readAsDataURL(file);
    });
  });
</script>