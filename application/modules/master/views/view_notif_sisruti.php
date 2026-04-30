<style type="text/css">
    .bootboxNotification {}
</style>
<?php
if (!empty($bootstrap3) && $bootstrap3 === TRUE) {
    ?>
    <div class="modal fade" tabindex="-1" role="dialog" id="modalmadul">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-body">
                    <div class="content-notification"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
            </div><!-- /.modal-content -->
        </div><!-- /.modal-dialog -->
    </div><!-- /.modal -->
    <?php
} else {
    ?>
    <div id="modalmadul" class="modal hide fade modal-center" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-body">
            <div class="content-notification"></div>
        </div>
        <div class="modal-footer">
            <button class="btn" data-dismiss="modal" aria-hidden="true">Close</button>
        </div>
    </div>
    <?php
}
?>
<audio id="audioNotifKritis">
    <source src="<?php echo base_url('assets/sound/alarm-warning.ogg'); ?>" type="audio/mpeg" />
    <source src="<?php echo base_url('assets/sound/alarm-warning.mp3'); ?>" type="audio/mpeg" />
</audio>

<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/jquery.fileDownload.js"></script>
<script type="text/javascript">
    var statusModalShow = false;
    var gTmpModalContent = "";
    var audioKritis = document.getElementById('audioNotifKritis');
    function getPopUpNotification(params)
    {
        loadDataAllNotification();
    }

    function loadDataAllNotification(params, group_id, module_id, formName, formValue)
    {
        $.ajax({
            url: '<?= site_url('master/mst_notifikasi/getNotifSisrut') ?>',
            type: 'post',
            dataType: 'json',
            data: {id: 6},
            beforeSend: function () {
                $('#modalmadul').modal("hide");
                $('.modal-backdrop').remove();
            },
            success: function (response) {
                if (response['status'] == 1) {
                    if (response['show_notif'] == 1) {
                        toastr.options = {
                            closeButton: true,
                            debug: false,
                            newestOnTop: true,
                            progressBar: true,
                            positionClass: "toast-top-left",
                            preventDuplicates: true,
                            showDuration: "1000",
                            hideDuration: "0",
                            timeOut: "15000",
                            extendedTimeOut: "5000",
                            showEasing: "swing",
                            hideEasing: "linear",
                            showMethod: "fadeIn",
                            hideMethod: "fadeOut",
                            heading: 'Informasi',
                            icon: 'info',
                            stack: false,
                            hideAfter: false,
                            "onclick": function () {
                                return false;
                            },
                            onHidden: function () {
                                audioKritis.pause();
                            },
                            onShown: function () {
                                audioKritis.play();
                            },
                        };
                        var $toast = toastr.info(response['message_toastr']);
                        gTmpModalContent = response['message'];
                    }
                } else {
                    $('#modalmadul').modal("hide");
                }
            },
            error: function () {
                console.log("Error load data notifications");
            }
        });
    }

    function createNotification(txt) {
        $('.content-notification').empty().html(txt);
        $('#modalmadul').modal("show");
    }

    function showDetailNotifikasi()
    {
        createNotification(gTmpModalContent);
    }

    $(document).ready(function () {
        loadDataAllNotification();
        setInterval(function (e) {
            var statusModalShow = $('#modalmadul').is(':visible');
            if (statusModalShow == false) {
                loadDataAllNotification();
            } else {
                console.log("Modal all notifikasi masih tampil");
            }
        }, 300000); // 600000 -- 10 menit

        $('#modalmadul').on("hidden", function () {
            $('.modal-backdrop').remove();
        });
    });

</script>
