<div id="mdlAmnamnesaPendonor" class="modal hide fade modal-medium-width" tabindex="-1" role="dialog" aria-labelledby="mdlCariRegOnlineDonorLabel" aria-hidden="true" data-keyboard="false" data-backdrop="static">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
        <h3 id="mdlCariRegOnlineDonorLabel">Hasil Amnamnesa Pendonor</h3> 
    </div>
    <div class="modal-body">     
        <div id="location_for_generated_form" style="margin-top: -4%;">
            <?php
                $arrFuncCallBack = array(
                    'simpan' => 'afterBtnSimpan',
                    'ubah' => 'afterBtnHapus',
                    'hapus' => 'afterBtnHapus',
                    'batal' => 'afterBtnBatal'
                );
                echo drawForm(MODUL_ID_DONOR_DARAH_ONLINE, TRUE, FALSE, $arrFuncCallBack);
            ?>
        </div>  
        <div style=" background-color: #F8F7EF;border: 1px solid #88B04B;padding: 1%;">
           
            <p>Yth. Unit Transfusi Darah <?=RS_NAMA ?></p>
<p>Saya telah mendapatkan dan membaca semua informasi yang diberikan dan menjawab pertanyaan dengan jujur. Saya mengerti dan bersedia menyumbangkan darah dengan volume sesuai standard yang diberlakukan dan setuju diambil contoh darahnya untuk keperluan pemeriksaan laboratorium berupa uji golongan darah, HIV, Hepatitis B, Hepatitis C, Sifilis dan infeksi lainnya yang diperlukan saya serta untuk kepentingan penelitian. Bila ternyata hasil pemeriksaan laboratorium perlu ditindak lanjuti, maka saya setuju untuk diberi kabar tertulis. Jika komponen plasma tidak terpakai untuk transfusi, saya setuju dapat dijadikan produk plasma untuk pengobatan</p>

<p><?=RS_KOTA?>, <span id="tgl_register_donor_online"></span></p>
 <input type="checkbox" id="tac-check" checked name="check"><span class="label-text">Ya, saya setuju.</span>
        </div>     
    </div>
    <div class="modal-footer">
        <div id="containerBtnAksiCariDonor">
            <button id="btnBatalCariRegOnlineDonor" class="btn btn-danger" data-dismiss="modal" aria-hidden="true">Tutup</button>
        </div>
    </div>
</div> <!--END OF MODAL-->

<script type="text/javascript">
    var FormAmnamnesaDonor = function() {
        var $this = this;
        this.loadDataIsianDonor = function(params){
            $.ajax({
            url: '<?php echo site_url('uptd/trans_pemeriksaan_dokter/loadDataIsianAmnamnesaDonor') ?>',
                type: 'post',
                dataType: 'json',
                data: {
                    idRegDonorOnline:  $('#id_donor_online').val(),
                },
                beforeSend: function(jqXHR) {
                   
                },
                success: function(response) {
                    if(response.length > 0){
                        $.each(response, function(index, val) {
                            let tempID = 'input_'+val.MST_TAB_UTM_MTU_KODE+'_'+val.MST_KAT_EMR_MKEMR_KODE+'_'+val.MST_ISIAN_MIS_KODE+'';
                            $this.buildDataSurvey(tempID,val.TIP_VALUE)
                        })
                       
                    }

                },
                complete: function(jqXHR) {
                    
                }
            }); // end of ajax

        }
        this.buildDataSurvey = function(id, value){
            if(value == 'Ya'){
                $('#'+id+'_00712').prop('checked', true);
            }else if(value == 'Tidak'){
                $('#'+id+'_00713').prop('checked', true);
            }else{
                $('#'+id+'').val(value);
            }
        }
    }
    var _form_amnamnesa_donor = new FormAmnamnesaDonor();

    $(document).ready(function () {
        // set to global variable
    }); // end of document ready
    // $('#mdlAmnamnesaPendonor').on('show.bs.modal', function() {
    //     // do something when the modal is shown
    //     _form_amnamnesa_donor.loadDataIsianDonor();
    //     $('#lnk_tab_utama_00063, #btnGroup_00063').hide();
    // })
    $(document).on('click', '#mdlAmnamnesa', function () {
         _form_amnamnesa_donor.loadDataIsianDonor();
        $('#lnk_tab_utama_00063, #btnGroup_00063').hide();
    })
</script>