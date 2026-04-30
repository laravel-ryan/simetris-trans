<?php

$ALLOW_RUN_THIS_SCRIPT = FALSE;
$query = $this->db->query("SELECT 
        (TDNS.TDNS_INTERVAL*1000) AS LAMA_INTERVAL
        ,TNS.TNS_ID AS NOTIFIKASI_ID
        ,TNS.TNS_NAMA_NOTIFIKASI AS NAMA_NOTIFIKASI
        ,TNS.TNS_RINGKASAN_NOTIFIKASI AS TITLE
        ,TNS.TNS_JNS_FORMULA AS IS_FORMULA
        ,TNS.TNS_FORMULA AS FORMULA
        ,TNS.TNS_ISI_NOTIFIKASI as NOTIFIKASI
        ,TNS.MST_MODUL_MM_ID AS MODUL_ID
        ,TNS.MST_GROUP_MG_ID AS GROUP_ID
        ,TNS.TNS_IS_PELAYANAN AS IS_PELAYANAN
        ,TNS.MST_UNIT_INSTALASI_MINS_KODE AS UNIT_INSTALASI
        ,TNS.MST_UNIT_MSU_KODE AS SATUAN_KERJA
        ,TNS.TNS_STATUS_TAMPIL AS IS_TAMPIL
        ,TNS.TNS_IS_AKTIF AS AKTIF
        ,TNS.TNS_VAR_NAME AS VAR_NAME
        ,TDNS.TDNS_INTERVAL AS EXPIRED
        ,TNS.TNS_HEADER AS HEADER
        ,TDNS.TDNS_JML_HARI AS LAMA_HARI
        ,TDNS.TDNS_MIN_TOLERANSI AS TOLERANSI
        ,TNS.TNS_IP_KOMPUTER AS IP_KOMPUTER
        ,MM.MM_ACTION AS URL
        ,TO_CHAR(TDNS.TDNS_JAM_MULAI_TAMPIL,'HH24:MI') AS JAM_MULAI_TAMPIL
        ,TO_CHAR(TDNS.TDNS_JAM_SELESAI_TAMPIL,'HH24:MI') AS JAM_SELESAI_TAMPIL
    FROM TRANS_DET_NOTIFIKASI_SISTEM TDNS
    LEFT JOIN TRANS_NOTIFIKASI_SISTEM TNS ON TNS.TNS_ID = TDNS.TR_NOTIF_SYS_TNS_ID
    LEFT JOIN MST_MODUL MM ON MM.MM_MODULID = TNS.MST_MODUL_MM_ID
    WHERE TDNS.TDNS_IS_AKTIF = '1' AND TNS.TNS_NAMA_NOTIFIKASI = 'notifikasi_verifikasi_admisi_pasien_rujuk_irna'");
    
    if( $query->num_rows() > 0 )
    {
        $notificationData = $query->row();

        if( !empty($notificationData->IP_KOMPUTER) ){
            $allowedIpKomputer = explode("|", $notificationData->IP_KOMPUTER);
            $ipKomputer = $this->input->ip_address();
            if( in_array($ipKomputer, $allowedIpKomputer) ){
                $ALLOW_RUN_THIS_SCRIPT = TRUE;
            }
        }
    }

    if( $ALLOW_RUN_THIS_SCRIPT )
    {
        $notificationData = $query->row();
        $ipKomputer = explode("|", $notificationData->IP_KOMPUTER);


        $interval = $notificationData->LAMA_INTERVAL;
        //$interval = 10000;
        echo init_bootstrap_table();

        $inHomeRegistrasiReservasi = false;
        if( $this->uri->segment(1) == 'registrasi' && $this->uri->segment(2) == 'reservasi_rawat_inap'  ){
            $inHomeRegistrasiReservasi = true;
        }

        $autoregister = false;
        $dataFromSession = "";
        if( $this->session->flashdata('_reg_from_notifikasi') ){
            $autoregister = true;
            $dataFromSession = $this->session->flashdata('_reg_from_notifikasi');
        }

?>
        <!-- START NOTIFIKASI VERIFIKASI ADMISI FOR IP : <?php echo $this->input->ip_address(); ?> -->
        <link rel="stylesheet" type="text/css" href="<?php echo base_url('assets/js/jquery-toast/jquery.toast.min.css'); ?>">
        <script type="text/javascript" src="<?php echo base_url('assets/js/jquery-toast/jquery.toast.min.js'); ?>"></script>
        <style type="text/css">
            #modalDetailDataNotifikasiAdmisi {width: 55%;}
        </style>

        <input type="hidden" id="doStopNotifikasiAdmisi" value="1">
        <div class="sound">
            <audio id="notifikasi-admisi">
                <source src="<?php echo base_url('assets/sound/notifikasi_reservasi_irna.ogg'); ?>" type="audio/mpeg" />
            </audio>
        </div>

        <!-- Modal Preview Detail Laporan -->
        <div id="modalDetailDataNotifikasiAdmisi" class="modal hide active modal-center" tabindex="-1" role="dialog" aria-labelledby="labelCetakLaporan" aria-hidden="true">
            <div id="divCetakLaporan">
                <div class="modal-header btn-info">
                    <h4>DATA RESERVASI PASIEN</h4>
                </div>
                <div class="modal-body">
                    <table width="100%" id="tableNotifikasiDataAdmisi" data-toggle="table" data-pagination="true">
                        <thead>
                            <tr>
                                <?php
                                    $header = explode("|", $notificationData->HEADER);
                                    foreach($header as $head):
                                ?>
                                    <th data-field="<?php echo $head; ?>"><?php echo str_replace("_"," ",$head); ?></th>
                                <?php endforeach; ?>
                                <th data-field="ACTION" data-formatter="formatterReservasi" data-events="eventReservasi">AKSI</th>
                            </tr>
                        </thead>
                    </table>
                </div>

                <div class="modal-footer">
                    <a href="javascript:void(0)" class="btn btn-danger" onclick="$('#modalDetailDataNotifikasiAdmisi').modal('hide');">close</a>
                </div>
            </div>
        </div>


        <script type="text/javascript">
        var audio = document.getElementById('notifikasi-admisi');
        var intervalNotifikasiReservasiIrna = <?php echo $interval; ?>;

        $(document).ready(function(){
            getNotifikasiPasienRujukInstalasiRawatInapDariInstalasiGawatDaruratRsupDoktorSardjitoYogyakarta();
            setInterval(function(){
                getNotifikasiPasienRujukInstalasiRawatInapDariInstalasiGawatDaruratRsupDoktorSardjitoYogyakarta();
            }, intervalNotifikasiReservasiIrna);
            <?php if( $autoregister && !empty($dataFromSession) ): ?>
                $('#loading').modal('show');
                loadPasienSiapRujukIrnaByAdmisi('<?php echo $dataFromSession['norm']; ?>','<?php echo $dataFromSession['tkpasid']; ?>','<?php echo $dataFromSession['noreg']; ?>','<?php echo $dataFromSession['idreservasi']; ?>');
            <?php endif; ?>
        });

        $(document).on('show', '#modalDetailDataNotifikasiAdmisi', function(){
            $('#tableNotifikasiDataAdmisi').bootstrapTable('refresh',{
                url: '<?php echo site_url('master/mst_notifikasi/get_data'); ?>',
                query: {id:<?php echo $notificationData->NOTIFIKASI_ID; ?>}
            })
        });

        window.eventReservasi = {
            'click .btn_registrasi': function (e, value, row, index) 
            {
                $('#loading').modal('show');
                <?php if( $inHomeRegistrasiReservasi ): ?>
                    loadPasienSiapRujukIrnaByAdmisi(row.NO_RM,row.TANGGAL_RESERVASI);
                <?php else: ?>
                    var tglReservasi = row.TANGGAL_RESERVASI;
                    var exp = tglReservasi.split(' ');
                    var urlRedirect = '<?php echo site_url('registrasi/reservasi_rawat_inap'); ?>?source=notifikasi&norm='+row.NO_RM+'&tanggal='+exp[0];
                    document.location.href=urlRedirect;
                <?php endif; ?>
                $('#modalDetailDataNotifikasiAdmisi').modal('hide');
            }
        }

        function getNotifikasiPasienRujukInstalasiRawatInapDariInstalasiGawatDaruratRsupDoktorSardjitoYogyakarta()
        {
            $.ajax({
                url: '<?php echo site_url('master/mst_notifikasi/get_data'); ?>',
                type: 'POST',
                dataType: 'json',
                data: {id:<?php echo $notificationData->NOTIFIKASI_ID; ?>},
                beforeSend: function(){
                    audio.pause();
                },
                success: function(response){
                    var tampilkanNotiikasi = $('#doStopNotifikasiAdmisi').val();
                    if(response.status == 1 && tampilkanNotiikasi == 1)
                    {
                        var isiPesan = "<?php echo $notificationData->TITLE; ?>: <br><br>";

                            isiPesan += '<table width="100%" style="border:1px solid #FFFFFF; border-collapse:collapse;">';
                            isiPesan += '<tr>';
                            isiPesan += '<th style="text-align:left !important;border:1px solid #FFFFFF;padding:5px;">Nama Pasien</th>';
                            isiPesan += '<th style="text-align:left !important;border:1px solid #FFFFFF;padding:5px;">No RM</th>';
                            isiPesan += '</tr>';

                            for(i=0; i<5;i++)
                            {
                                if( typeof response.data[i] != 'undefined' )
                                {
                                    isiPesan += '<tr style="cursor:pointer;" class="tr-list-pasien" data-norm="'+response.data[i].NO_RM+'" data-tanggal="'+response.data[i].TANGGAL_RESERVASI+'">';
                                    isiPesan += '<td style="text-align:left !important;border:1px solid #FFFFFF;padding:5px;" >' + response.data[i].NAMA_PASIEN + '</td><td style="text-align:left !important;border:1px solid #FFFFFF;padding:5px;">' + response.data[i].NO_RM + "</td>";
                                    isiPesan += '</tr>';
                                }
                            }

                            isiPesan += "</table><br><br>";
                            isiPesan += "<a href=\"javascript:void(0)\" onclick=\"showDetailDataNotifikasiAdmisi()\">Klik disini untuk melihat semua data.</a>";


                        $.toast({
                            heading: 'Informasi',
                            text: isiPesan,
                            icon: 'info',
                            position: 'bottom-right',
                            showHideTransition: 'fade',
                            stack: false,
                            hideAfter: false,
                            beforeShow: function () {
                                audio.play();
                            },
                            afterHidden: function () {
                                audio.pause();
                            }
                        });
                    }
                    else
                    {
                        $.toast().reset('all');
                    }
                }
            });
        }

        function showDetailDataNotifikasiAdmisi()
        {
            $('#modalDetailDataNotifikasiAdmisi').modal('show');
        }

        function formatterReservasi(value,row,index){
            var action = "";
            action += '<div class="btn-group">';
            action += '<a class="btn btn-info btn_registrasi" href="javascript:void(0)" title="VERIFIKASI"><i class="fa fa-edit"></i> VERIFIKASI</a>';
            action += '</div>';
            return action;
        }

        function loadPasienSiapRujukIrnaByAdmisi(noRm,tglReservasi)
        {
            var explode = tglReservasi.split(' ');

            console.log("golek pasien v.1");
            $('#inputCariNamaPasien').val(noRm);
            $('#inputCbCariTgl').prop('checked', true);
            $('#inputCariTanggalAwalReservasi').val(explode[0]);
            $('#inputCariTanggalAkhirReservasi').val(explode[0]);
            $('#inputCari').click();
        }

        $(document).on("click",".tr-list-pasien", function(){
            var normPasien = $(this).data('norm');
            var tglReservasi = $(this).data('tanggal');
            var explode = tglReservasi.split(' ');

            <?php if( $inHomeRegistrasiReservasi ): ?>
                loadPasienSiapRujukIrnaByAdmisi(normPasien,explode[0]);
            <?php else: ?>
                var urlRedirect = '<?php echo site_url('registrasi/reservasi_rawat_inap'); ?>?source=notifikasi&norm='+normPasien+'&tanggal='+explode[0];
                document.location.href=urlRedirect;
            <?php endif; ?>

            //var urlRedirect = '<?php echo site_url('registrasi/reservasi_rawat_inap'); ?>?source=notifikasi&norm='+normPasien+'&tanggal='+explode[0];
            //document.location.href=urlRedirect;
        });

        </script>
        <!-- END NOTIFIKASI VERIFIKASI ADMISI FOR IP : <?php echo $this->input->ip_address(); ?> -->
<?php 
    }else{
        echo "<!-- IP : " .$this->input->ip_address(). " INI TIDAK DITAMPILKAN POPUP NOTIFIKASI VERIFIKASI ADMISI -->";
    }
?>

