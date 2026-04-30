
<style>
    .sidebar-nav {
        padding: 9px 0;
    }

    .action-list {
        margin-bottom: 20px;
    }

    .action-list .nav-header {
        margin-top: 0;
    }

    .tab-content {
        border: 1px solid #ddd;
        border-top: none;
        padding: 20px;
    }

    .form-area {
        min-height: 300px;
    }

    div.wrapper-judul {
        background-color: #000;
        color: #FFFFFF;
        margin: 0px;
        text-align: justify;
        /*width: 100%;*/
    }

    h4.judul {
        display: inline-block;
        margin: 10px;
        padding: 0px;
        color: #FFFFFF;
    }

    .tab-content {
        background-color: white;
    }
    .nav-list-container {
        width: 100%;
        max-height: 600px;
        overflow-y: auto;
        border: 1px solid #ccc;
    }

    .search-bar {
        width: 100%;
        padding: 8px!important;
        margin-bottom: 10px!important;
        margin-top: 10px;
        box-sizing: border-box;
        height: 13px!important;
    }
    .moderate-form{
        width: 80%;
    }
</style>
<style>
/* Ensure modal is centered and fits within viewport */
#formModalGeneral {
    width: 90%; /* Adjust to fit most screens */
    max-width: 1200px; /* Limit max width for large screens */
    left: 50%; /* Center horizontally */
    transform: translateX(-50%); /* Offset by half width */
   
    margin: 0; /* Remove default margin */
    max-height: 80vh; /* Limit height to 80% of viewport */
}
#formModalGeneral .modal-body {
    max-height: 80vh; /* Limit body height */
    overflow-y: auto; /* Enable vertical scrolling */
    padding: 15px;
}
#formModalGeneral .control-group {
    margin-bottom: 10px; /* Compact layout */
    margin-top: 15px;
}
#formModalPerHari .control-group {
    margin-bottom: 10px; /* Compact layout */
    margin-top: 15px;
}
#formDataPerAlat .control-group {
    margin-bottom: 10px; /* Compact layout */
    margin-top: 15px;
}
#formModal  .control-group {
    margin-bottom: 10px; /* Compact layout */
    margin-top: 15px;
}
#formModalGeneral .control-label {
    width: 140px; /* Fixed width for labels */
}
#formModalGeneral .controls {
    margin-left: 160px; /* Align controls */
    margin-top: -4%;
}
#formModalPerHari .controls {
    margin-left: 160px; /* Align controls */
    margin-top: -4%;
}
#formDataPerAlat .controls {
    margin-left: 160px; /* Align controls */
    margin-top: -4%;
}
#formModal .controls {
    margin-left: 160px; /* Align controls */
    margin-top: -4%;
}

#formModalGeneral select, #formModalGeneral input[type="text"], #formModalGeneral input[type="number"] {
    width: 90%; /* Fit inputs within column */
}
@media (max-width: 767px) {
    #formModalGeneral .span6 {
        width: 100%; /* Stack columns on small screens */
    }
}
</style>
    
    <style>
        /* Enhanced Modern Styling */
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            min-height: 100vh;
        }
        
        .main-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 12px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            margin: 20px;
            backdrop-filter: blur(10px);
        }
        
        .header-section {
            background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
            color: white;
            padding: 25px;
            border-radius: 12px 12px 0 0;
            position: relative;
            overflow: hidden;
        }
        
        .header-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="75" cy="75" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="50" cy="10" r="0.5" fill="rgba(255,255,255,0.05)"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            opacity: 0.3;
        }
        
        .header-title {
            font-size: 28px;
            font-weight: 300;
            margin: 0;
            position: relative;
            z-index: 1;
        }
        
        .blinker {
            animation: blink 2s linear infinite;
            font-weight: 600;
            text-shadow: 0 0 10px rgba(255, 255, 255, 0.5);
        }
        
        @keyframes blink {
            0%, 50% { opacity: 1; }
            51%, 100% { opacity: 0.3; }
        }
        
        .control-aksi {
            text-align: right;
            position: relative;
            z-index: 1;
        }
        
        /* Sidebar Styling */
        .sidebar-container {
            background: #f8f9fa;
            border-radius: 8px;
            box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.1);
            margin: 20px 0;
        }
        
        .sidebar-nav {
            padding: 0;
        }
        
        .wrapper-judul {
            background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
            color: #FFFFFF;
            margin: 0;
            padding: 20px;
            border-radius: 8px 8px 0 0;
            position: relative;
        }
        
        .wrapper-judul::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, #3498db, #2ecc71, #f39c12, #e74c3c);
        }
        
        h4.judul {
            display: inline-block;
            margin: 0;
            padding: 0;
            color: #FFFFFF;
            font-weight: 400;
            font-size: 18px;
        }
        
        .btn-add-action {
            float: right;
            margin-top: -5px;
            background: linear-gradient(135deg, #3498db 0%, #2980b9 100%);
            border: none;
            border-radius: 6px;
            padding: 8px 16px;
            color: white;
            font-weight: 500;
            transition: all 0.3s ease;
            box-shadow: 0 4px 8px rgba(52, 152, 219, 0.3);
        }
        
        .btn-add-action:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(52, 152, 219, 0.4);
            background: linear-gradient(135deg, #2980b9 0%, #3498db 100%);
        }
        
        .search-bar {
            width: 100%;
            padding: 12px 16px;
            margin: 15px 0;
            border: 2px solid #e9ecef;
            border-radius: 25px;
            font-size: 14px;
            transition: all 0.3s ease;
            background: white;
            box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.05);
        }
        
        .search-bar:focus {
            border-color: #3498db;
            outline: none;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
        }
        
        .nav-list-container {
            max-height: 500px;
            overflow-y: auto;
            border: 1px solid #e9ecef;
            border-radius: 0 0 8px 8px;
            background: white;
        }
        
        .nav-list-container::-webkit-scrollbar {
            width: 8px;
        }
        
        .nav-list-container::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 4px;
        }
        
        .nav-list-container::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 4px;
        }
        
        .nav-list-container::-webkit-scrollbar-thumb:hover {
            background: #a8a8a8;
        }
        
        .nav-list li {
            border-bottom: 1px solid #f0f0f0;
            transition: all 0.2s ease;
        }
        
        .nav-list li:last-child {
            border-bottom: none;
        }
        
        .nav-list li a {
            padding: 7px 20px;
            color: #495057;
            text-decoration: none;
            display: block;
            transition: all 0.3s ease;
            position: relative;
        }
        
        .nav-list li a:hover {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            color: #2c3e50;
            text-decoration: none;
            padding-left: 25px;
        }
        
        .nav-list li.active a {
            background: linear-gradient(135deg, #3498db 0%, #2980b9 100%);
            color: white;
            font-weight: 500;
            box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        
        .nav-list li.active a::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 4px;
            background: #f39c12;
        }
        
        /* Content Area Styling */
        .content-area {
            background: white;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            margin: 20px 0;
            overflow: hidden;
        }
        
        .nav-tabs {
            background: #f8f9fa;
            border-bottom: 3px solid #e9ecef;
            margin: 0;
            padding: 0 20px;
        }
        
        .nav-tabs li a {
            background: transparent;
            border: none;
            color: #6c757d;
            font-weight: 500;
            padding: 15px 25px;
            margin-right: 5px;
            border-radius: 8px 8px 0 0;
            transition: all 0.3s ease;
        }
        
        .nav-tabs li a:hover {
            background: rgba(52, 152, 219, 0.1);
            color: #3498db;
            border: none;
        }
        
        .nav-tabs li.active a {
            background: white;
            color: #2c3e50;
            border: none;
            box-shadow: 0 -2px 4px rgba(0, 0, 0, 0.1);
            position: relative;
        }
        
        .nav-tabs li.active a::after {
            content: '';
            position: absolute;
            bottom: -3px;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, #3498db, #2ecc71);
        }
        
        .tab-content {
            background: white;
            border: none;
            padding: 30px;
            min-height: 400px;
        }
        
        .form-area h4 {
            color: #2c3e50;
            font-weight: 300;
            margin-bottom: 25px;
            padding-bottom: 10px;
            border-bottom: 2px solid #ecf0f1;
        }
        
        /* Button Styling */
        .btn {
            border-radius: 6px;
            font-weight: 500;
            transition: all 0.3s ease;
            border: none;
            text-shadow: none;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #3498db 0%, #2980b9 100%);
            box-shadow: 0 4px 8px rgba(52, 152, 219, 0.3);
        }
        
        .btn-primary:hover {
            background: linear-gradient(135deg, #2980b9 0%, #3498db 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(52, 152, 219, 0.4);
        }
        
        .btn-warning {
            background: linear-gradient(135deg, #f39c12 0%, #e67e22 100%);
            box-shadow: 0 4px 8px rgba(243, 156, 18, 0.3);
        }
        
        .btn-warning:hover {
            background: linear-gradient(135deg, #e67e22 0%, #f39c12 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(243, 156, 18, 0.4);
        }
        
        .btn-info {
            background: linear-gradient(135deg, #1abc9c 0%, #16a085 100%);
            box-shadow: 0 4px 8px rgba(26, 188, 156, 0.3);
        }
        
        .btn-info:hover {
            background: linear-gradient(135deg, #16a085 0%, #1abc9c 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(26, 188, 156, 0.4);
        }
        
        /* Table Styling */
        .table {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }
        
        .table thead th {
            background: linear-gradient(135deg, #34495e 0%, #2c3e50 100%)!important;
            color: white!important;
            font-weight: 500!important;
            text-transform: uppercase!important;
            font-size: 12px!important;
            letter-spacing: 0.5px!important;
            border: none!important;
            padding: 15px 10px!important;
        }
        
        .table tbody tr {
            transition: all 0.2s ease;
        }
        
        .table tbody tr:hover {
            background: rgba(52, 152, 219, 0.05);
            transform: scale(1.01);
        }
        
        .table tbody td {
            padding: 12px 10px;
            border-color: #f0f0f0;
            vertical-align: middle;
        }
        
        /* Modal Styling */
        .modal {
            border-radius: 12px;
            border: none;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        }
        
        .modal-header {
            background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
            color: white;
            border-radius: 12px 12px 0 0;
            padding: 20px 25px;
            border: none;
        }
        
        .modal-header h3 {
            margin: 0;
            font-weight: 300;
            font-size: 24px;
        }
        
        .modal-header .close {
            color: white;
            opacity: 0.8;
            font-size: 28px;
            font-weight: 300;
        }
        
        .modal-header .close:hover {
            opacity: 1;
            color: #f39c12;
        }
        
        .modal-body {
            padding: 30px;
            max-height: 70vh;
            overflow-y: auto;
        }
        
        /* Form Styling */
        .control-group {
            margin-bottom: 20px;
        }
        
        .control-label {
            font-weight: 500;
            color: #2c3e50;
            width: 160px;
        }
        
        .controls {
            margin-left: 180px;
        }
        
        input[type="text"], input[type="number"], input[type="date"], select, textarea {
            border: 2px solid #e9ecef;
            border-radius: 6px;
            padding: 0px 15px;
            transition: all 0.3s ease;
            font-size: 12px;
        }
        
        input[type="text"]:focus, input[type="number"]:focus, input[type="date"]:focus, select:focus, textarea:focus {
            border-color: #3498db;
            outline: none;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
        }
        
        .moderate-form {
            width: 90%;
        }
        
        /* Badge Styling */
        .badge {
            border-radius: 12px;
            font-weight: 500;
            padding: 4px 8px;
            font-size: 11px;
        }
        
        .badge-info {
            background: linear-gradient(135deg, #3498db 0%, #2980b9 100%);
        }
        
        .badge-important {
            background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
        }
        
        /* Responsive Design */
        @media (max-width: 767px) {
            .main-container {
                margin: 10px;
                border-radius: 8px;
            }
            
            .header-section {
                padding: 15px;
                border-radius: 8px 8px 0 0;
            }
            
            .header-title {
                font-size: 20px;
            }
            
            .control-label {
                width: 100%;
                text-align: left;
            }
            
            .controls {
                margin-left: 0;
                margin-top: 5px;
            }
            
            .nav-tabs li a {
                padding: 10px 15px;
                font-size: 12px;
            }
            
            .tab-content {
                padding: 15px;
            }
            
            .modal-body {
                padding: 15px;
            }
        }
        
        /* Animation Classes */
        .fade-in {
            animation: fadeIn 0.5s ease-in;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .slide-in {
            animation: slideIn 0.3s ease-out;
        }
        
        @keyframes slideIn {
            from { transform: translateX(-20px); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
    </style>
<div class="row-fluid">
    <div class="control-aksi btn-group span6"></div>
    <div class="subheader span6">
        <span class="blinker">MASTER SETTING TINDAKAN TERJADWAL</span>
    </div>
</div>
<div class="row-fluid well">
    <div class="row-fluid">
        <div class="span3">
            <div class="sidebar-nav action-list">
                <div class="wrapper-judul">
                    <h4 class="judul">DAFTAR TINDAKAN</h4>
                      <button class=" right btn btn-primary" id="tambahRefTindakan" style="margin-top: 2%;margin-right: 2%;">+ Tindakan</button>
                    <input type="hidden" id="TindakanID" name="TindakanID"></input>
                    <input type="hidden" id="TindakanUmumID" name="TindakanUmumID"></input>
                </div>
                <input type="text" class="search-bar" placeholder="Search...">
             
                <div class="nav-list-container">
                <ul class="nav nav-list bs-docs-sidenav" style="width: 100%;margin-top: 0px;">
                    <?php foreach ($reftindTerjadwal as $i => $row) {
                        $active = '<span class="badge badge-success"><i class="icon-ok icon-white"></i>  </span>';
                        if($row->AKTIF =='0'){
                            $active = '<span class="badge  badge-important"> <i class="icon-remove icon-white"></i> </span>';
                        }
                        if ($i == 0) {
                            echo '<li class="active"><a href="#" data-kode="' . $row->KODE . '" onclick="clickRef(this,\'' . $row->KODE . '\')"><i class="icon-chevron-right"></i>' . $row->NAMA . ' <span class="badge ">' . $row->KODE . '</span>  '.$active.'</a></li>';
                        } else {
                            echo '<li><a href="#" data-kode="' . $row->KODE . '" onclick="clickRef(this,\'' . $row->KODE . '\')"><i class="icon-chevron-right"></i>' . $row->NAMA . ' <span class="badge ">' . $row->KODE . '</span> '.$active.'</a></li>';
                        }

                    } ?>

                </ul>
                </div>

            </div>
        </div>
        <div class="span9">
            <div class="span12">
                <ul class="nav nav-tabs" id="settingTabs">                
                    <li  class="active tab-gen"><a href="#tabgeneral" data-toggle="tab" data-id="tabgeneral">Setting Umum</a></li>
                    <li class="tab-gen"><a href="#tabDetailTindakan" data-toggle="tab" data-id="tabDetailTindakan">Detail Tindakan</a></li>
                    <li class="tab-special" style="display: none;"><a href="#tabDetailTindakan" data-toggle="tab" data-id="tabDetailTindakan">Tambah Tindakan</a></li>
                </ul>
                  <!-- Tab Content -->
            <div class="tab-content">
                <!-- General Tab -->
                <div class="tab-pane active form-area" id="tabgeneral">

                    <div class="span10">
                        <h4>Setting Tindakan</h4>
                    </div>
                    <div class="span2"> <button class=" right btn btn-primary" data-toggle="modal"  id="tambahgeneral" data-target="#formModalGeneral">Add New</button></div>
                    <div class="span12">
                        <table id="table_umum" class="table table-bordered" style="width:100%!important"></table>
                    </div>
                </div>
                
                <div class="tab-pane  form-area" id="tabDetailTindakan">
                    <div class="span10">
                        <h4>Detail Tindakan</h4>
                    </div>
                    <div class="span2"> <button class=" right btn btn-small btn-warning" id="editDetailTindakan">Edit</button></div>
                    <div class="span12">
                       <form id="formRefTindakan" class="form-horizontal" action="<?= base_url('/master/mst_tind_terjadwal/save_ref_tind_tjad') ?>" method="POST">
                            <div class="control-group">
                                <div class="controls">
                                    <input type="hidden" class="input-large moderate-form" id="rjtrst_kode" name="RJTRST_KODE" placeholder="Enter Kode" readonly  style="padding: 10px;">
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label" for="rjtrst_nama">Nama</label>
                                <div class="controls">
                                    <input type="text" class="input-large moderate-form" id="rjtrst_nama" name="RJTRST_NAMA" placeholder="Enter Nama" readonly style="padding: 10px;">
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label" for="rjtrst_isaktif">Is Aktif</label>
                                <div class="controls">
                                    <select class="input-large moderate-form" id="rjtrst_isaktif" name="RJTRST_ISAKTIF" readonly>
                                        <option value="">Pilih Status Aktif</option>
                                        <option value="1">Yes</option>
                                        <option value="0">No</option>
                                    </select>
                                </div>
                            </div>
                           
                            <div class="control-group">
                                <label class="control-label" for="rjtrst_is_input_resep">Is Input Resep</label>
                                <div class="controls">
                                    <select class="input-large moderate-form" id="rjtrst_is_input_resep" name="RJTRST_IS_INPUT_RESEP" readonly>
                                        <option value="1">Yes</option>
                                        <option value="0">No</option>
                                    </select>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label" for="rjtrst_jenis_waktu_penjadwalan">Jenis Waktu Penjadwalan</label>
                                <div class="controls">
                                    <select class="input-large moderate-form" id="rjtrst_jenis_waktu_penjadwalan" name="RJTRST_JENIS_WAKTU_PENJADWALAN" readonly>
                                        <option value="1">Tindakan</option>
                                        <option value="2">Operasi</option>
                                        <option value="3">Kontrol</option>
                                    </select>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label" for="rjtrst_template_wa">Template WA</label>
                                <div class="controls">
                                    <textarea class="input-xlarge moderate-form" id="rjtrst_template_wa" name="RJTRST_TEMPLATE_WA" rows="30" placeholder="Enter WhatsApp Template" readonly style="padding: 10px;"></textarea>
                                </div>
                            </div>
                            <div class="form-actions" id="group-save-ref" style="display: none;">
                                <button type="submit" class="btn btn-small  btn-primary">Save</button>
                            </div>
                    </form>
                    </div>
                </div>
              

            </div>

            </div>
            <div class="span12" style=" margin: 0px; margin-top: 5px;">
                <ul class="nav nav-tabs" id="settingTabsDetail">
                    <li class="tab-gen"><a href="#tabPerAlat" data-toggle="tab" data-id="tabPerAlat">Setting Per Alat</a></li>
                    <li class="tab-gen"><a href="#tabPerhari" data-toggle="tab" data-id="tabPerhari">Setting Per Hari</a></li>
                    <li class="tab-gen"><a href="#tabPerTanggal" data-toggle="tab" data-id="tabPerTanggal">Setting Per Tanggal</a></li>
                </ul>
                <div class="tab-content">
                    <div class="tab-pane  form-area" id="tabPerTanggal">
                        <div class="span10">
                            <h4>Setting Per Tanggal</h4>
                        </div>
                        <div class="span2"> <button class=" right btn btn-primary" data-toggle="modal"  data-target="#formModal" id="tambahPerTgl">Add New Per Tanggal</button></div>
                        <div class="span12">
                            <table id="table_pertgl" class="table table-bordered" style="width:100%!important"></table>
                        </div>
                    </div>
                <div class="tab-pane form-area" id="tabPerhari">
                    <div class="span10">
                        <h4>Setting Tindakan Per Hari</h4>
                    </div>
                    <div class="span2"> <button class=" right btn btn-primary" data-toggle="modal" data-target="#formModalPerHari" id="tambahPerHari">Add New Per Hari</button></div>
                    <div class="span12">
                        <table id="table_perhari" class="table table-bordered" style="width:100%!important"></table>
                    </div>
                </div>
                  <div class="tab-pane  form-area" id="tabPerAlat">
                    <div class="span10">
                        <h4>Setting Per Alat</h4>
                    </div>
                    <div class="span2"> <button class=" right btn btn-primary" data-toggle="modal" data-target="#formModalPerAlat" id="tambahPerAlat">Add New Per Alat</button></div>
                    <div class="span12">
                        <table id="table_perAlat" class="table table-bordered" style="width:100%!important"></table>
                    </div>
                </div>
                </div>
            </div>          
        </div>
    </div>
</div>
<!-- Modal -->
<div class="modal hide fade" id="formModalGeneral">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">×</button>
        <h3>Form Setting</h3>
    </div>
    <div class="modal-body">
        <form id="formDataGeneral" novalidate>
            <input type="hidden" class="input-block-level" name="STRST_KODE" id="strst_kode">
            <div class="row-fluid">
                <!-- Left Column -->
                <div class="span6">
                  
                    <div class="control-group">
                        <label class="control-label">Kode Jenis Tindakan*</label>
                        <div class="controls">
                             <select class="input-block-level" name="REF_JNS_TIND_RS_JDW_RJTRST_KOD" required id="ref_jns_tind_rs_jdw_rjtrst_kod"></select>
                        </div>
                    </div>
                    <div class="control-group">
                        <label class="control-label">Nama Tindakan</label>
                        <div class="controls">
                            <input type="text" class="input-block-level" name="STRST_NAMA_TINDAKAN" id="strst_nama_tindakan">
                        </div>
                    </div>
                    <div class="control-group">
                        <label class="control-label">Kode Unit Instalasi*</label>
                        <div class="controls">
                          <select class="input-block-level" name="MST_UNIT_INSTALASI_MINS_KODE[]" id="mst_unit_instalasi_mins_kode" multiple="multiple">
                        <option value="">Pilih Unit Instalasi</option>
                         <?php
                        echo '<option value="">...</option>';
                        foreach ($refunitinstalasi as $row) {
                            $is_active = '';
                            if($row['AKTIF'] == '0'){
                                $is_active = '(Non Aktif)';
                            }
                            echo '<option value="' . $row['KODE'] . '">' . $row['NAMA'] . ' [' . $row['KODE'] . '] '.$is_active.'</option>';
                        }
                        ?>
                    </select>
                        </div>
                    </div>
                  
                   <div class="control-group">
                        <label class="control-label">Default Jumlah Tindakan*</label>
                        <div class="controls">
                            <input type="number" class="input-block-level" name="STRST_DEFAULT_JML_TINDAKAN" id="strst_default_jml_tindakan">
                        </div>
                    </div>
                    <div class="control-group">
                        <label class="control-label">Kode Produk</label>
                        <div class="controls">
                             <input type="text" class="input-block-level" id="mst_produk_mpro_kode" name="MST_PRODUK_MPRO_KODE" style="width: 217px !important">
                        
                        </div>
                    </div>
                    <div class="control-group">
                        <label class="control-label">Minimal Hari Pemesanan</label>
                        <div class="controls">
                            <input type="number" class="input-block-level" name="STRST_MIN_HARI_PEMESANAN" id="strst_min_hari_pemesanan">
                        </div>
                    </div>
                   <div class="control-group">
                    <label class="control-label">Settings</label>
                    <div class="controls">
                          <div class="row-fluid">
                            <div class="span4">
                                <label class="checkbox">
                                    <input type="checkbox" name="STRST_IS_AKTIF" id="strst_is_aktif"> Aktif
                                </label>
                            </div>
                            <div class="span4">
                                <label class="checkbox">
                                    <input type="checkbox" name="STRST_IS_ADA_JADWAL" id="strst_is_ada_jadwal"> Ada Jadwal
                                </label>
                            </div>
                            <div class="span4">
                                <label class="checkbox">
                                    <input type="checkbox" name="STRST_IS_MENGGUNAKAN_ALAT" id="strst_is_menggunakan_alat"> Menggunakan Alat
                                </label>
                            </div>
                        </div>
                        <div class="row-fluid">
                            <div class="span4">
                                <label class="checkbox">
                                    <input type="checkbox" name="STRST_IS_ALLOW_CITO" id="strst_is_allow_cito"> Allow Cito
                                </label>
                            </div>
                             <div class="span4">
                                <label class="checkbox">
                                    <input type="checkbox" name="STRST_IS_ALLOW_WO_IRNA" id="strst_is_allow_wo_irna"> Allow WO IRNA
                                </label>
                            </div>
                             <div class="span4">
                                <label class="checkbox">
                                    <input type="checkbox" name="STRST_IS_MASA_TRANSISI" id="strst_is_masa_transisi"> Masa Transisi
                                </label>
                            </div>
                           
                        </div>
                        <div class="row-fluid">
                             <div class="span4">
                                <label class="checkbox">
                                    <input type="checkbox" name="STRST_IS_KONTROL_DOKTER" id="strst_is_kontrol_dokter"> Kontrol Dokter
                                </label>
                            </div>
                            <div class="span4">
                                <label class="checkbox">
                                    <input type="checkbox" name="STRST_IS_KIRIM_NOTIFIKASI" id="strst_is_kirim_notifikasi"> Kirim Notifikasi
                                </label>
                            </div>
                            <div class="span4">
                                <label class="checkbox">
                                    <input type="checkbox" name="STRST_IS_SEMUA_TIND_UNIT" id="strst_is_semua_tind_unit"> Semua Tindakan Unit
                                </label>
                            </div>
                           
                        </div>
                    </div>
                </div>
                    <div class="control-group">
                        <label class="control-label">Hari Default</label>
                        <div class="controls">
                            <input type="number" class="input-block-level" name="STRST_HARI_KE_DEFAULT" id="strst_hari_ke_default">
                        </div>
                    </div>
                  
                    <div class="control-group">
                        <label class="control-label">Hari Kirim Notifikasi</label>
                        <div class="controls">
                            <input type="number" class="input-block-level" name="STRST_HARI_KIRIM_NOTIFIKASI" id="strst_hari_kirim_notifikasi">
                        </div>
                    </div>
                    
                    
                    <div class="control-group">
                        <label class="control-label">Kuota</label>
                        <div class="controls">
                            <input type="number" class="input-block-level" name="STRST_KUOTA" id="strst_kuota">
                        </div>
                    </div>
                     <div class="control-group">
                        <label class="control-label">Kuota Irna</label>
                        <div class="controls">
                            <input type="number" class="input-block-level" name="STRST_KUOTA_IRNA" id="strst_kuota_irna">
                        </div>
                    </div>
                    <div class="control-group">
                        <label class="control-label">Buffer</label>
                        <div class="controls">
                            <input type="number" class="input-block-level" name="STRST_BUFFER" id="strst_buffer">
                        </div>
                    </div>
                   
                    
                    <div class="control-group">
                        <label class="control-label">Nomor Urut Awal</label>
                        <div class="controls">
                            <input type="number" class="input-block-level" name="STRST_NO_URUT_AWAL" id="strst_no_urut_awal">
                        </div>
                    </div>
                    <div class="control-group">
                        <label class="control-label">Jumlah Tindakan Per Jam</label>
                        <div class="controls">
                            <input type="number" class="input-block-level" name="STRST_JML_TIND_PERJAM" id="strst_jml_tind_perjam">
                        </div>
                    </div>
                </div>
                <!-- Right Column -->
                <div class="span6">
                    
                    <div class="control-group">
                        <label class="control-label">Tanggal Awal*</label>
                        <div class="controls">
                            <input type="date" class="input-block-level" required name="STRST_TGL_AWAL" id="strst_tgl_awal">
                        </div>
                    </div>
                    <div class="control-group">
                        <label class="control-label">Tanggal Akhir*</label>
                        <div class="controls">
                            <input type="date" class="input-block-level" required name="STRST_TGL_AKHIR" id="strst_tgl_akhir">
                        </div>
                    </div>
                    <div class="control-group">
                        <label class="control-label">Jenis Penjadwalan*</label>
                        <div class="controls">
                            <select class="input-block-level" name="STRST_JENIS_PENJADWALAN"  required id="strst_jenis_penjadwalan">
                                 <option value=""> Pilih jenis Penjadwalan</option>
                                <option value="1"> Tindakan</option>
                                <option value="2"> Operasi</option>
                                <option value="3"> Kontrol</option>
                            </select>
                        </div>
                    </div>
                    <div class="control-group">
                        <label class="control-label">Status Dokter*</label>
                        <div class="controls">
                            
                            <select class="input-block-level" name="STRST_STATUS_DOKTER"  required id="strst_status_dokter">
                                 <option value=""> Pilih jenis Status Dokter</option>
                                <option value="1"> Tidak melihat dokter</option>
                                <option value="2"> Melihat dokter tanpa jadwal</option>
                                <option value="3"> Melihat jadwal dokter</option>
                            </select>
                            
                        </div>
                    </div>
                    <div class="control-group">
                        <label class="control-label">Kode Unit Instalasi Default</label>
                        <div class="controls">
                              <select class="input-block-level" name="MST_UNIT_INST_MINS_KODE_DEFAU"  id="mst_unit_inst_mins_kode_defau" >
                        <option value="">Pilih Unit Instalasi</option>
                         <?php
                        echo '<option value="">...</option>';
                        foreach ($refunitinstalasi as $row) {
                            $is_active = '';
                            if($row['AKTIF'] == '0'){
                                $is_active = '(Non Aktif)';
                            }
                            echo '<option value="' . $row['KODE'] . '">' . $row['NAMA'] . ' [' . $row['KODE'] . '] '.$is_active.'</option>';
                        }
                        ?>
                    </select>
                        </div>
                    </div>
                    <div class="control-group">
                        <label class="control-label">Kode Kontrol Unit Instalasi</label>
                        <div class="controls">
                            <input type="text" class="input-block-level" name="MST_UNIT_INST_MINS_KD_KONTROL" id="mst_unit_inst_mins_kd_kontrol">
                        </div>
                    </div>
                    <div class="control-group">
                        <label class="control-label">Minimal Semi Cito</label>
                        <div class="controls">
                            <input type="number" class="input-block-level" name="STRST_MIN_SEMI_CITO" id="strst_min_semi_cito">
                        </div>
                    </div>
                    <div class="control-group">
                        <label class="control-label">Minimal Reguler</label>
                        <div class="controls">
                            <input type="number" class="input-block-level" name="STRST_MIN_REGULER" id="strst_min_reguler">
                        </div>
                    </div>
                    <div class="control-group">
                        <label class="control-label">Kode Program Unggulan</label>
                        <div class="controls">
                               <select class="input-block-level" name="REF_PROG_UNGG_RS_RPURS_KODE"  id="ref_prog_ungg_rs_rpurs_kode" >
                        <option value="">Pilih Program Unggulan</option>
                         <?php
                        echo '<option value="">...</option>';
                        foreach ($refprogunggulan as $row) {
                            $is_active = '';
                            if($row['AKTIF'] == '0'){
                                $is_active = '(Non Aktif)';
                            }
                            echo '<option value="' . $row['KODE'] . '">' . $row['NAMA'] . ' [' . $row['KODE'] . '] '.$is_active.'</option>';
                        }
                        ?>
                    </select>
                        </div>
                    </div>
                   
                    <div class="control-group">
                        <label class="control-label">Group Tindakan</label>
                        <div class="controls">
                            <input type="text" class="input-block-level" name="STRST_GROUP_TINDAKAN" id="strst_group_tindakan">
                        </div>
                    </div>
                    <div class="control-group">
                        <label class="control-label">Sequence Tindakan</label>
                        <div class="controls">
                            <input type="number" class="input-block-level" name="STRST_SEQ_TINDAKAN" id="strst_seq_tindakan">
                        </div>
                    </div>
                    <div class="control-group">
                        <label class="control-label">Interval (dalam hari)</label>
                        <div class="controls">
                            <input type="number" class="input-block-level" name="STRST_INTERVAL" id="strst_interval">
                        </div>
                    </div>
                   
                    <div class="control-group">
                        <label class="control-label">Jenis Antrian</label>
                        <div class="controls">
                            <select class="input-block-level" name="STRST_JENIS_ANTRIAN" id="strst_jenis_antrian">
                                 <option value=""> Pilih jenis</option>
                                <option value="1"> Antrian urut</option>
                                <option value="2"> Antrian dengan tiket </option>
                            </select>
                        </div>
                    </div>
                      <div class="control-group">
                        <label class="control-label">Kode Cara Bayar</label>
                        <div class="controls">
                            

                     <select class="input-block-level" name="REF_CARA_BAYAR_RCB_KODE[]" id="ref_cara_bayar_rcb_kode" multiple="multiple">
                        <option value="">Pilih Cara Bayar</option>
                         <?php
                        echo '<option value="">...</option>';
                        foreach ($refcarabayar as $row) {
                            $is_active = '';
                            if($row['AKTIF'] == '0'){
                                $is_active = '(Non Aktif)';
                            }
                            echo '<option value="' . $row['KODE'] . '">' . $row['NAMA'] . ' [' . $row['KODE'] . '] '.$is_active.'</option>';
                        }
                        ?>
                    </select>
                        </div>
                    </div>
                   
                </div>
            </div>
           
            <button type="submit" class="btn btn-small btn-primary">Save</button>
        </form>
    </div>
</div>

<div class="modal hide fade" id="formModalPerAlat">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">×</button>
        <h3>Form Setting Per Alat</h3>
    </div>
    <div class="modal-body">
         <form id="formDataPerAlat">
            <input type="hidden" class="input-block-level" name="MAMTRSJ_ID" id="mamtrsj_id">
            <div class="control-group">
                <label class="control-label">Tindakan Kode</label>
                <div class="controls">
                    <select class="input-block-level" name="MAMTRSJ_STRST_KODE" required id="tindakan_mamtrsj">
                    </select>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label">Kode Alat</label>
                <div class="controls">
                     <select class="input-block-level" name="MAMTRSJ_MAMTRS_KODE" id="mamtrsj_mamtrs_kode" >
                        <option value="">Pilih Alat Medis</option>
                         <?php
                        echo '<option value="">...</option>';
                        foreach ($refalatmedis as $row) {
                            $is_active = '';
                            if($row['AKTIF'] == '0'){
                                $is_active = '(Non Aktif)';
                            }
                            echo '<option value="' . $row['KODE'] . '">' . $row['NAMA'] . ' [' . $row['KODE'] . '] '.$is_active.'</option>';
                        }
                        ?>
                    </select>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label">Kuota</label>
                <div class="controls">
                    <input type="number" class="input-block-level" name="MAMTRSJ_KUOTA" required id="mamtrsj_kuota">
                </div>
            </div>
             <div class="control-group">
                <label class="control-label">Kuota IRNA</label>
                <div class="controls">
                    <input type="number" class="input-block-level" name="MAMTRSJ_KUOTA_IRNA" required id="mamtrsj_kuota_irna">
                </div>
            </div>
            <div class="control-group">
                <label class="control-label">Buffer</label>
                <div class="controls">
                    <input type="number" class="input-block-level" name="MAMTRSJ_BUFFER" id="mamtrsj_buffer">
                </div>
            </div>
            <div class="control-group">
                <label class="control-label">Aktif</label>
                <div class="controls">
                    <select class="input-block-level" name="MAMTRSJ_IS_AKTIF" required id="mamtrsj_is_aktif">
                        <option value="1">Yes</option>
                        <option value="0">No</option>
                    </select>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label">Tanggal Awal</label>
                <div class="controls">
                    <input type="date" class="input-block-level" name="MAMTRSJ_TGL_AWAL" id="mamtrsj_tgl_awal">
                </div>
            </div>
            <div class="control-group">
                <label class="control-label">Tanggal Akhir</label>
                <div class="controls">
                    <input type="date" class="input-block-level" name="MAMTRSJ_TGL_AKHIR" id="mamtrsj_tgl_akhir">
                </div>
            </div>
          
            <div class="control-group">
                <label class="control-label">Kode Cara Bayar</label>
                <div class="controls">
                    
                     <select class="input-block-level" name="REF_CARA_BAYAR_RCB_KODE[]" id="ref_cara_bayar_rcb_kodes" multiple="multiple" >
                        <option value="">Pilih Cara Bayar</option>
                         <?php
                        echo '<option value="">...</option>';
                        foreach ($refcarabayar as $row) {
                            $is_active = '';
                            if($row['AKTIF'] == '0'){
                                $is_active = '(Non Aktif)';
                            }
                            echo '<option value="' . $row['KODE'] . '">' . $row['NAMA'] . ' [' . $row['KODE'] . '] '.$is_active.'</option>';
                        }
                        ?>
                    </select>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Save</button>
        </form>
    </div>
</div>


<div class="modal hide fade" id="formModal">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">×</button>
        <h3>Form Setting Per Tanggal</h3>
    </div>
    <div class="modal-body">
        <form id="formData">
            <input type="hidden" class="input-block-level" name="STRSTPT_KODE" id="id_strstpt">
            <div class="control-group">
                <label class="control-label">Tindakan Kode</label>
                <div class="controls">
                    <select class="input-block-level" name="SET_TIND_RS_TERJDW_STRST_KODE" required id="tindakan_strstpt">
                       
                    </select>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label">Tanggal</label>
                <div class="controls">
                    <input type="date" class="input-block-level" name="STRSTPT_TGL" required id="tgl_strstpt">
                </div>
            </div>
            <div class="control-group">
                <label class="control-label">Alasan</label>
                <div class="controls">
                    <textarea class="input-block-level" name="STRSTPT_ALASAN" required id="alasan_strstpt"></textarea>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label">Kuota</label>
                <div class="controls">
                    <input type="number" class="input-block-level" name="STRSTPT_KUOTA" required id="kuota_strstpt">
                </div>
            </div>
            <div class="control-group">
                <label class="control-label">Kuota IRNA</label>
                <div class="controls">
                    <input type="number" class="input-block-level" name="STRSTPT_KUOTA_IRNA" required id="kuota_irna_strstpt">
                </div>
            </div>
            <div class="control-group">
                <label class="control-label">Status Setting</label>
                <div class="controls">
                    <select class="input-block-level" name="STRSTPT_STATUS_SETTING" required id="setting_strstpt">
                        <option value="">Pilih Setting</option>
                        <option value="1">Hanya berlaku di tanggal tersebut</option>
                        <option value="2">Perubahan/Penambahan tanggal atau kuota di tanggal tersebut</option>
                    </select>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label">Kode Cara Bayar</label>
                <div class="controls">
                    

             <select class="input-block-level" name="REF_CARA_BAYAR_RCB_KODE[]" id="ref_cara_bayar_rcb_kodet" multiple="multiple">
                <option value="">Pilih Cara Bayar</option>
                 <?php
                echo '<option value="">...</option>';
                foreach ($refcarabayar as $row) {
                    $is_active = '';
                    if($row['AKTIF'] == '0'){
                        $is_active = '(Non Aktif)';
                    }
                    echo '<option value="' . $row['KODE'] . '">' . $row['NAMA'] . ' [' . $row['KODE'] . '] '.$is_active.'</option>';
                }
                ?>
            </select>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label">Aktif</label>
                <div class="controls">
                    <select class="input-block-level" name="STRSTPT_ISAKTIF" required id="aktif_strstpt">
                        <option value="1">Yes</option>
                        <option value="0">No</option>
                    </select>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Save</button>
        </form>
    </div>
</div>
<div class="modal hide fade" id="formModalPerHari">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">×</button>
        <h3>Form Setting Harian</h3>
    </div>
    <div class="modal-body">
        <form id="formDataPerHari">
            <input type="hidden" class="input-block-level" name="STRSTH_KODE" id="id_strsth">
            <div class="control-group">
                <label class="control-label">Tindakan Kode</label>
                <div class="controls">
                    <select class="input-block-level" name="TIND_RS_TERJDW_KODE" required id="tindakan_strsth">
                       
                    </select>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label">Hari</label>
                <div class="controls">
                    <input type="hidden" class="input-block-level" name="NAMA_HARI" id="nama_hari">
                    <select class="input-block-level" name="HARI" required
                        id="tindakan_hari">
                        <option value="">Pilih Hari</option>
                        <?php
                        echo '<option value="">...</option>';
                        foreach ($refhari as $row) {
                            echo '<option value="' . $row->RHARI_KODE . '">' . $row->RHARI_NAMA . '</option>';
                        }
                        ?>
                    </select>
                   
                </div>
            </div>
           
            <div class="control-group">
                <label class="control-label">Kuota</label>
                <div class="controls">
                    <input type="number" class="input-block-level" name="STRSTH_KUOTA" required id="kuota_strsth">
                </div>
            </div>
             <div class="control-group">
                <label class="control-label">Kuota Irna</label>
                <div class="controls">
                    <input type="number" class="input-block-level" name="STRSTH_KUOTA_IRNA" required id="kuota_irna_strsth">
                </div>
            </div>
            <div class="control-group">
                <label class="control-label">No Urut Awal</label>
                <div class="controls">
                    <input type="number" class="input-block-level" name="STRSTPT_NO_URUT"  id="no_urut_awal_strsth">
                </div>
            </div>
            <div class="control-group">
                <label class="control-label">Jumlah Tind Perjam</label>
                <div class="controls">
                    <input type="number" class="input-block-level" name="STRSTH_TINDPERJAM"  id="tindperjam_strsth">
                </div>
            </div>
            <div class="control-group">
                <label class="control-label">Status Setting</label>
                <div class="controls">
                    <select class="input-block-level" name="STRSTH_STATUS_SETTING" required id="setting_strsth">
                        <option value="">Pilih Setting</option>
                        <option value="1">Hanya berlaku hari tersebut</option>
                        <option value="2">Perubahan/Penambahan hari atau kuota</option>
                    </select>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label">Aktif</label>
                <div class="controls">
                    <select class="input-block-level" name="STRSTH_ISAKTIF" required id="aktif_strsth">
                        <option value="1">Yes</option>
                        <option value="0">No</option>
                    </select>
                </div>
            </div>
             <div class="control-group">
                <label class="control-label">Kode Cara Bayar</label>
                <div class="controls">
                    

             <select class="input-block-level" name="REF_CARA_BAYAR_RCB_KODE[]" id="ref_cara_bayar_rcb_kodeh" multiple="multiple">
                <option value="">Pilih Cara Bayar</option>
                 <?php
                echo '<option value="">...</option>';
                foreach ($refcarabayar as $row) {
                    $is_active = '';
                    if($row['AKTIF'] == '0'){
                        $is_active = '(Non Aktif)';
                    }
                    echo '<option value="' . $row['KODE'] . '">' . $row['NAMA'] . ' [' . $row['KODE'] . '] '.$is_active.'</option>';
                }
                ?>
            </select>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Save</button>
        </form>
    </div>
</div>

    
<script type="text/javascript">
    let $table_pertgl = '';
    let $table_umum = '';
    let $table_perhari = '';
    let $table_peralat = '';

</script>

<script>
    $(document).ready(function () {
        $('#ref_cara_bayar_rcb_kodes,#ref_cara_bayar_rcb_kode,#mst_unit_instalasi_mins_kode,#mst_unit_inst_mins_kode_defau,#ref_jns_tind_rs_jdw_rjtrst_kod,#ref_prog_ungg_rs_rpurs_kode,#ref_cara_bayar_rcb_kodeh,#ref_cara_bayar_rcb_kodet').select2();
        populateTindakanSelects();
        populateTindakanTerjadwalSelects();
        $('.search-bar').on('keyup', function() {
            let query = $(this).val().toLowerCase();
            $('.nav-list li').each(function() {
                let text = $(this).text().toLowerCase();
                $(this).toggle(text.includes(query));
            });
        });
        // Handle click on tab links
        $('#settingTabsDetail li.tab-gen a').on('click', function(e) {
            var tindakanUmumID = $('#TindakanUmumID').val().trim();
            if (!tindakanUmumID) {
                e.preventDefault();
                bootbox.alert('Silahkan Pilih Seting Tindakan!');
                return false;
            }
        });
         $("#mst_produk_mpro_kode").select2({
            placeholder: "Ketik Produk",
            minimumInputLength: 3,
            ajax: {
                url: "<?php echo site_url('master/mst_tind_terjadwal/get_list_mst_produk') ?>",
                dataType: 'json',
                type: 'POST',
                data: function(term) {
                    return {
                        q: term,
                    };
                },
                results: function(res) {
                    return {
                        results: res.data
                    };
                }
            },
        });
        
        $('#tindakan_hari').on('change', function() {
            var selectedText = $(this).find('option:selected').text();
            var formattedText = selectedText.charAt(0).toUpperCase() + selectedText.slice(1).toLowerCase();
            $('#nama_hari').val(formattedText);
        });
        let activeKode = $('.nav-list li.active a').data('kode');
        if (activeKode) {
            $('#TindakanID').val(activeKode);
        }
        $table_pertgl = $('#table_pertgl').DataTable({                            
            ajax: '<?= base_url('/master/mst_tind_terjadwal/get_data_per_tanggal') ?>',
            columns: [
                { data: 'SET_TIND_RS_TERJDW_STRST_KODE', visible: false },
                {
                    data: null,
                    title: 'Aksi',
                     width: '5%',
                    render: function (data, type, row) {
                    return  `<button class="btn  btn-mini" style="padding: 10px;margin: 2px 0;font-size: x-large;">${row.STRSTPT_KODE}</button>`+
                            `<button class="btn btn-inverse btn-mini" style="padding: 10px;margin: 2px 0;font-size: x-large;">${row.SET_TIND_RS_TERJDW_STRST_KODE}</button>`+
                            `<button class="btn btn-small btn-warning editPertgl" data-kode="${row.STRSTPT_KODE}" data-tgl="${row.STRSTPT_TGL}" style="padding: 10px;margin: 2px 0;"><i class="icon-edit icon-white"></i>  Edit</button> `;
                    }
                },
                {
                    data: null,
                     title:'Tindakan',
                    render: function (data, type, row) {
                        text = '' + row.NAMA_TINDAKAN + ' ';
                        text += '<br>' + row.REF_NAMA_TINDAKAN + ' ';
                        if(row.STRSTPT_ISAKTIF == '1'){
                            text +=  '<span class="badge badge-success"><i class="icon-ok icon-white"></i> Aktif</span>';
                        }else{
                            text += '<span class="badge badge-important"><i class="icon-remove icon-white"></i> Non-Aktif</span>';
                        }
                        return text;
                    }
                }, 
                  {
                    data: null,
                     title:'Tanggal',
                    render: function (data, type, row) {
                        text = '' + row.STRSTPT_TGL + ' ';
                        if(row.STRSTPT_STATUS_SETTING == '1'){
                            text +=  '<hr><span class="badge badge-success">Hanya berlaku di tanggal tersebut</span>';
                        }else{
                            text += '<hr><span class="badge badge-important">Perubahan/Penambahan tanggal atau kuota di tanggal tersebut</span>';
                        }
                        return text;
                    }
                },
                 { data: 'STRSTPT_KUOTA', title:'Kuota' },
                 { data: 'STRSTPT_KUOTA_IRNA', title:'Kuota IRNA' },
                { data: 'STRSTPT_ALASAN', title:'Alasan' },
                {
                    data: null,
                    title: 'Cara bayar',
                     width: '12%',
                    render: function (data, type, row) {
                        text = '';
                        
                        if (row.CBY_NAMA && Array.isArray(row.CBY_NAMA)) {
                            text +=  row.CBY_NAMA
                                .map(cb => {
                                    let labelClass = cb.AKTIF === "1" ? 'label-info' : 'label-important';
                                    return `<span class="label ${labelClass}">${cb.NAMA} [ ${cb.KODE} ]</span>`;
                                })
                                .join('<br>');
                        
                        }else{
                            text += '<hr> Cara Bayar belum di setting';
                        }
                        return text;
                    }
                }
               
               
            ],
            rowCallback: function(row, data) {
                if (data.STRSTPT_ISAKTIF == 0) {
                    $(row).css('background-color', 'yellow');
                } else {
                    $(row).css('background-color', '');
                }
            }
        });
        $table_perAlat = $('#table_perAlat').DataTable({
                        
            ajax: '<?= base_url('/master/mst_tind_terjadwal/get_data_per_alat') ?>',
            columns: [
                { data: 'MAMTRSJ_STRST_KODE', visible: false, title:'Kode' },
                {
                    data: null,
                    title: 'Aksi',
                     width: '5%',
                    render: function (data, type, row) {
                    return  `<button class="btn  btn-mini" style="padding: 10px;margin: 2px 0;font-size: x-large;">${row.MAMTRSJ_ID}</button>`+
                            `<button class="btn btn-inverse btn-mini" style="padding: 10px;margin: 2px 0;font-size: x-large;">${row.MAMTRSJ_STRST_KODE}</button>`+
                            `<button class="btn btn-small btn-warning editPerAlat" data-kode="${row.MAMTRSJ_ID}" data-tgl="${row.MAMTRSJ_ID}" style="padding: 10px;margin: 2px 0;"><i class="icon-edit icon-white"></i>  Edit</button> `;
                    }
                },
                {
                    data: null,
                    title:'Tindakan',
                    render: function (data, type, row) {
                        text = '' + row.NAMA_TINDAKAN + ' ';
                        if(row.MAMTRSJ_IS_AKTIF == '1'){
                            text +=  '<span class="badge badge-success"><i class="icon-ok icon-white"></i> Aktif</span>';
                        }else{
                            text += '<span class="badge badge-important"><i class="icon-remove icon-white"></i> Non-Aktif</span>';
                        }
                        return text;
                    }
                }, 
                {
                    data: null, title:'Tgl Berlaku',
                    render: function (data, type, row) {
                        return '' + row.MAMTRSJ_TGL_AWAL + '  - ' + row.MAMTRSJ_TGL_AKHIR + '';
                    }
                }, 
                { data: 'MAMTRSJ_BUFFER', title:'BUFFER' },
                { data: 'MAMTRSJ_KUOTA', title:'KUOTA' },
                { data: 'MAMTRSJ_KUOTA_IRNA', title:'KUOTA IRNA' },
                
                {
                    data: null,
                    title: 'Cara bayar',
                     width: '12%',
                    render: function (data, type, row) {
                        text = '';
                        
                        if (row.CBY_NAMA && Array.isArray(row.CBY_NAMA)) {
                            text +=  row.CBY_NAMA
                                .map(cb => {
                                    let labelClass = cb.AKTIF === "1" ? 'label-info' : 'label-important';
                                    return `<span class="label ${labelClass}">${cb.NAMA} [ ${cb.KODE} ]</span>`;
                                })
                                .join('<br>');
                        
                        }else{
                            text += '<hr> Cara Bayar belum di setting';
                        }
                        return text;
                    }
                }
               
            ],
            rowCallback: function(row, data) {
                if (data.MAMTRSJ_IS_AKTIF == 0) {
                    $(row).css('background-color', 'yellow');
                } else {
                    $(row).css('background-color', '');
                }
            }
        });

        $table_umum = $('#table_umum').DataTable({
            ajax: '<?= base_url('/master/mst_tind_terjadwal/get_data_umum') ?>',
            columns: [
                { data: 'REF_JNS_TIND_RS_JDW_RJTRST_KOD', title: 'Kode Tindakan', visible:false },  
                { data: 'STRST_KODE', title: 'Kode', width: '8%' , visible:false},              
                {
                    data: null,
                    title: 'Aksi',
                     width: '5%',
                    render: function (data, type, row) {
                    return  `<button class="btn  btn-mini" style="padding: 10px;margin: 2px 0;font-size: x-large;">${row.STRST_KODE}</button>` +
                         `<button class="btn btn-inverse   btn-mini" style="padding: 10px;margin: 2px 0;font-size: x-large;">${row.REF_JNS_TIND_RS_JDW_RJTRST_KOD}</button>` +
                        `<button class="btn btn-warning btn-mini edit" data-kode="${row.STRST_KODE}" data-tgl="${row.STRST_LASTUPDATE}" style="padding: 10px;margin: 2px 0;"><i class="icon-edit icon-white"></i> Edit</button>` +
                       `<button class="btn btn-info btn-mini openAlat" data-kode="${row.STRST_KODE}" data-tgl="${row.STRST_LASTUPDATE}" style="padding: 10px;margin: 2px 0;"><i class="icon-cog icon-white"></i> Alat</button>` +
                       `<button class="btn btn-info btn-mini openHari" data-kode="${row.STRST_KODE}" data-tgl="${row.STRST_LASTUPDATE}" style="padding: 10px;margin: 2px 0;"><i class="icon-calendar icon-white"></i> Hari</button>` +
                       `<button class="btn btn-info btn-mini openTanggal" data-kode="${row.STRST_KODE}" data-tgl="${row.STRST_LASTUPDATE}" style="padding: 10px;margin: 2px 0;"><i class="icon-time icon-white"></i> Tanggal</button>`;
                    }
                },
                {
                    data: null,
                    title: 'Instalasi & Tindakan',
                     width: '20%',
                    render: function (data, type, row) {
                        text = '';
                        if(row.MST_PRODUK_MPRO_KODE){
                             text += 'Nama Produk : ' + row.REF_NAMA_PRODUK+ ' [' + row.MST_PRODUK_MPRO_KODE + ']<hr> ';
                        }else{
                            text += ' Produk Tidak disetting<hr> ';
                        }
                        if(row.STRST_NAMA_TINDAKAN){
                            text += 'Nama Tindakan: ' + row.STRST_NAMA_TINDAKAN+ ' <hr> ';
                            text += '' + row.REF_NAMA_TINDAKAN + '<hr> ';
                        
                        }
                        if (row.UNIT_NAMA && Array.isArray(row.UNIT_NAMA)) {
                            text +=  row.UNIT_NAMA
                                .map(unit => {
                                    let labelClass = unit.AKTIF === "1" ? 'label-info' : 'label-important';
                                    return `<span class="label ${labelClass}">${unit.NAMA} - ${unit.KODE}</span>`;
                                })
                                .join('<br>');
                        }
                        if(row.STRST_IS_SEMUA_TIND_UNIT == '1'){
                            text += '<hr><span class="badge badge-success" >Ya Semua Tindakan Unit</span>';
                        }else{
                            text += '<hr><span class="badge badge-inverse" >Tidak Semua Tindakan Unit</span>';
                        }
                         if(row.STRST_JENIS_PENJADWALAN == '1'){
                            text += '<hr><span class="badge badge-info" >Penjadwalan Tindakan</span>';
                        }else if(row.STRST_JENIS_PENJADWALAN == '2'){
                            text += '<hr><span class="badge badge-warning" >Penjadwalan Operasi</span>';
                        }else if(row.STRST_JENIS_PENJADWALAN == '3'){
                            text += '<hr><span class="badge badge-success" >Penjadwalan Kontrol</span>';
                        }else{
                            text += '<hr><span class="badge" >Jenis Penjadwalan Belum di Setting </span>';
                        }
                        return text;
                    }
                },

                
                {
                    data: null,
                    title: 'Prioritas & Kapasitas',
                     width: '15%',
                    render: function (data, type, row) {
                        text = '';
                        if(row.STRST_IS_ALLOW_CITO == '1'){
                             text += 'Boleh Cito';
                        }else{
                             text += 'Tidak Cito';
                        }
                        if(row.STRST_IS_ALLOW_WO_IRNA == '1'){
                             text += '<hr>Boleh WO IRNA';
                        }else{
                             text += '<hr>Tidak Boleh WO IRNA';
                        }
                        if(row.STRST_MIN_SEMI_CITO > 0){
                             text += '<hr> Min Semi Cito = '+row.STRST_MIN_SEMI_CITO+'';
                        }else{
                             text += '<hr> Tidak ada Min Semi Cito';
                        }
                        if(row.STRST_MIN_REGULER){
                             text += '<hr> Min Reguler : '+row.STRST_MIN_REGULER+' ';
                        }
                        if(row.STRST_MIN_HARI_PEMESANAN){
                             text += '<hr> Min Hari Pemesanan '+row.STRST_MIN_HARI_PEMESANAN+' hari';
                        }
                         if(row.STRST_KUOTA){
                            text += '<hr>Kuota : '+row.STRST_KUOTA+'';
                        }else{
                            text += '<hr>Tanpa Kuota';
                        }
                         if(row.STRST_KUOTA_IRNA){
                            text += '<hr>Kuota Irna : '+row.STRST_KUOTA_IRNA+'';
                        }else{
                            text += '<hr>Tanpa Kuota Irna';
                        }
                        if(row.STRST_BUFFER ){
                            text += '<hr> Buffer : '+row.STRST_BUFFER+'';
                        }else{
                            text += '<hr> Tanpa Buffer';
                        }
                        
                        return text;
                    }
                },  
                {
                    data: null,
                    title: 'Kontrol & Dokter',
                     width: '15%',
                    render: function (data, type, row) {
                        text = '';
                        if(row.STRST_IS_MENGGUNAKAN_ALAT == '1'){
                            text += 'Menggunakan Alat';
                        }else{
                            text += 'Tanpa Alat';
                        }
                        if(row.STRST_IS_KONTROL_DOKTER == '1'){
                            text += '<hr> Dengan Kontrol';
                        }else{
                            text += '<hr> Tanpa Kontrol';
                        }
                        if(row.STRST_STATUS_DOKTER == '1'){
                             text +=  '<hr> Tidak melihat dokter';
                        }else if(row.STRST_STATUS_DOKTER == '2'){
                             text +=  '<hr> Melihat dokter tanpa jadwal';
                        }else if(row.STRST_STATUS_DOKTER == '3'){
                             text +=  '<hr> Melihat jadwal dokter';
                        }else{
                             text +=  '';
                        }
                        return text;
                    }
                }, 
                 
                  {
                    data: null,
                    title: 'Antrian & Notifikasi',
                     width: '15%',
                    render: function (data, type, row) {
                        text = '';
                        if(row.STRST_JENIS_ANTRIAN == '1'){
                            text += 'Antrian urut';
                        }else{
                            text += 'Antrian dengan tiket';
                        }
                        if(row.STRST_NO_URUT_AWAL){
                            text += '<hr> No Urut Awal :  '+row.STRST_NO_URUT_AWAL+'';
                        }else{
                            text += '<hr> Tanpa No Urut Awal';
                        }
                        if(row.STRST_JML_TIND_PERJAM){
                            text += '<hr> Tindakan Perjam :  '+row.STRST_JML_TIND_PERJAM+'';
                        }else{
                            text += '<hr> Tanpa Jumlah Tindakan Perjam';
                        }
                         if(row.STRST_HARI_KIRIM_NOTIFIKASI){
                            text += '<hr>Hari Kirim Notif : '+row.STRST_HARI_KIRIM_NOTIFIKASI+'';
                        }else{
                            text += '<hr>Tanpa Hari Kirim Notif';
                        }
                        if(row.STRST_IS_ADA_JADWAL ){
                            text += '<hr> Ada Jadwal ';
                        }else{
                            text += '<hr> Tidak Ada Jadwal ';
                        }
                        return text;
                    }
                },  
               
                 {
                    data: null,
                    title: 'Pengaturan',
                     width: '15%',
                    render: function (data, type, row) {
                        text = '';
                        if(row.STRST_HARI_KE_DEFAULT){
                            text += 'Hari Default: '+row.STRST_HARI_KE_DEFAULT+'';
                        }else{
                            text += 'Tanpa Hari Default';
                        }
                        if(row.STRST_DEFAULT_JML_TINDAKAN ){
                            text += '<hr> Jumlah Default tindakan :'+row.STRST_DEFAULT_JML_TINDAKAN+'';
                        }else{
                            text += '<hr> Tidak Ada Jumlah Default Tindakan ';
                        }
                        if(row.STRST_GROUP_TINDAKAN ){
                            text += '<hr> Group tindakan :'+row.STRST_GROUP_TINDAKAN+'';
                        }else{
                            text += '<hr> Tidak Ada Group';
                        }
                        if(row.STRST_SEQ_TINDAKAN ){
                            text += '<hr> Sequence tindakan :'+row.STRST_SEQ_TINDAKAN+'';
                        }else{
                            text += '<hr> Tidak Ada Sequence Tindakan ';
                        }
                          if(row.STRST_INTERVAL ){
                            text += '<hr> Interval tindakan :'+row.STRST_INTERVAL+'';
                        }else{
                            text += '<hr> Tidak Ada Interval Tindakan ';
                        }
                        if(row.STRST_IS_MASA_TRANSISI === '1' ){
                            text += '<hr> Ada Masa Transisi';
                        }else{
                            text += '<hr> Tidak Ada Masa Transisi ';
                        }
                        return text;
                    }
                },
                {
                    data: null,
                    title: 'Status',
                     width: '12%',
                    render: function (data, type, row) {
                        text = '';
                        text += row.STRST_TGL_AWAL + '  s.d. ' + row.STRST_TGL_AKHIR ;
                        if(row.STRST_IS_AKTIF == '1'){
                            text +=  '<hr><span class="badge badge-success"><i class="icon-ok icon-white"></i> Aktif</span>';
                        }else{
                            text += '<hr><span class="badge badge-important"><i class="icon-remove icon-white"></i> Non-Aktif</span>';
                        }

                        if (row.CBY_NAMA && Array.isArray(row.CBY_NAMA)) {
                            text += '<hr>';
                            text +=  row.CBY_NAMA
                                .map(cb => {
                                    let labelClass = cb.AKTIF === "1" ? 'label-info' : 'label-important';
                                    return `<span class="label ${labelClass}">${cb.NAMA} - ${cb.KODE}</span>`;
                                })
                                .join('<br>');
                        
                        }else{
                            text += '<hr> Cara Bayar belum di setting';
                        }
                        return text;
                    }
                }
               
            ],
            rowCallback: function(row, data) {
                if (data.STRST_IS_AKTIF == 0) {
                    $(row).css('background-color', 'yellow');
                } else {
                    $(row).css('background-color', '');
                }
            }
        });
        $table_perhari = $('#table_perhari').DataTable({

            ajax: '<?= base_url('/master/mst_tind_terjadwal/get_data_hari') ?>',
            columns: [
                { data: 'SET_TIND_RS_TERJDW_STRST_KODE', visible: false , title:'Kode'},
                {
                    data: null,
                    title: 'Aksi',
                     width: '5%',
                    render: function (data, type, row) {
                    return  `<button class="btn  btn-mini" style="padding: 10px;margin: 2px 0;font-size: x-large;">${row.STRSTH_KODE}</button>`+
                            `<button class="btn btn-inverse btn-mini" style="padding: 10px;margin: 2px 0;font-size: x-large;">${row.SET_TIND_RS_TERJDW_STRST_KODE}</button>`+
                            `<button class="btn btn-small btn-warning editPerhari" data-kode="${row.STRSTH_KODE}" style="padding: 10px;margin: 2px 0;"><i class="icon-edit icon-white"></i>  Edit</button> `;
                    }
                },
                {
                    data: null,
                    title:'Tindakan',
                    render: function (data, type, row) {
                        text = '' + row.NAMA_TINDAKAN + '  - ' + row.REF_NAMA_TINDAKAN + '';
                        if(row.STRSTH_ISAKTIF == '1'){
                            text +=  '<hr><span class="badge badge-success"><i class="icon-ok icon-white"></i> Aktif</span>';
                        }else{
                            text += '<hr><span class="badge badge-important"><i class="icon-remove icon-white"></i> Non-Aktif</span>';
                        }
                        return text;
                    }
                }, 
               {
                    data: null,
                    title:'Pengaturan',
                    render: function (data, type, row) {
                        text = '';
                        if(row.STRSTH_KUOTA){
                            text +=  '<hr>Kuota : '+row.STRSTH_KUOTA+'';
                        }else{
                            text += '<hr>Tidak Ada Kuota';
                        }
                        if(row.STRSTH_KUOTA_IRNA){
                            text +=  '<hr>Kuota IRNA : '+row.STRSTH_KUOTA_IRNA+'';
                        }else{
                            text += '<hr>Tidak Ada Kuota IRNA';
                        }
                        if(row.STRSTH_NO_URUT_AWAL){
                            text +=  '<hr>No Urut Awal : '+row.STRSTH_NO_URUT_AWAL+'';
                        }else{
                            text += '<hr>No Urut Normal';
                        }
                         if(row.STRSTH_JML_TIND_PERJAM){
                            text +=  '<hr>Tindakan/Jam : '+row.STRSTH_JML_TIND_PERJAM+'';
                        }else{
                            text += '<hr>Tidak Ada Tindakan/Jam';
                        }
                        return text;
                    }
                }, 
                { data: 'STRSTH_NAMA_HARI'  , title:'Nama Hari'},
                
                { data: 'STRSTH_STATUS_SETTING' , title:'Status', render: function (data) { return data == 1 ? 'Hanya berlaku hari tersebut' : 'Perubahan/Penambahan hari atau kuota'; } },
                {
                    data: null,
                    title: 'Cara bayar',
                     width: '12%',
                    render: function (data, type, row) {
                        text = '';
                        
                        if (row.CBY_NAMA && Array.isArray(row.CBY_NAMA)) {
                            text +=  row.CBY_NAMA
                                .map(cb => {
                                    let labelClass = cb.AKTIF === "1" ? 'label-info' : 'label-important';
                                    return `<span class="label ${labelClass}">${cb.NAMA} [ ${cb.KODE} ]</span>`;
                                })
                                .join('<br>');
                        
                        }else{
                            text += '<hr> Cara Bayar belum di setting';
                        }
                        return text;
                    }
                }
            
            ],
            rowCallback: function(row, data) {
                if (data.STRSTH_ISAKTIF == 0) {
                    $(row).css('background-color', 'yellow');
                } else {
                    $(row).css('background-color', '');
                }
            }
        });
      
        $('#formRefTindakan input, #formRefTindakan textarea').attr('readonly', 'readonly');
        $('#formRefTindakan select').attr('disabled', 'disabled');
        $('#editDetailTindakan').click(function () {
            $('#formRefTindakan input:not(#rjtrst_lastupdate, #rjtrst_userupdate), #formRefTindakan textarea').removeAttr('readonly');
            $('#formRefTindakan select').removeAttr('disabled').prop('disabled', false);
            $('#formRefTindakan select').css({
                'background-color': '#fff',
                'color': '#000',
                'cursor': 'default'
            });
            $('#group-save-ref').show();
        })
        $('#tambahRefTindakan').click(function () {
            $('#formRefTindakan input:not(#rjtrst_lastupdate, #rjtrst_userupdate), #formRefTindakan textarea').removeAttr('readonly');
            $('#formRefTindakan select').removeAttr('disabled').prop('disabled', false);
            $('#formRefTindakan select').css({
                'background-color': '#fff',
                'color': '#000',
                'cursor': 'default'
            });
            $('#group-save-ref').show();
            $('#rjtrst_kode').val('');
            $('#TindakanID').val('');
            $('#TindakanUmumID').val('');
            $('.tab-gen').hide()
            $('.tab-special').show();
            $('.tab-pane').removeClass('active');
            $('#tabDetailTindakan').addClass('active');
            $('#formRefTindakan')[0].reset();


        })
       
        $('#formDataPerAlat').on('submit', function(e) {
            e.preventDefault();
            let formData = $(this).serializeArray();
            let modifiedData = {};
            formData.forEach(item => {
                
                if (item.name === 'REF_CARA_BAYAR_RCB_KODE[]') {
                    if (!modifiedData['REF_CARA_BAYAR_RCB_KODE']) {
                        modifiedData['REF_CARA_BAYAR_RCB_KODE'] = [];
                    }
                    modifiedData['REF_CARA_BAYAR_RCB_KODE'].push(item.value);
                
                } else {
                    modifiedData[item.name] = item.value;
                }
            });
            if (modifiedData['REF_CARA_BAYAR_RCB_KODE']) {
                modifiedData['REF_CARA_BAYAR_RCB_KODE'] = modifiedData['REF_CARA_BAYAR_RCB_KODE'].join('|');
            }
            $.ajax({
                url: '/master/mst_tind_terjadwal/save_alat_medis_rs',
                type: 'POST',
                data:modifiedData,
                success: function(response) {
                     console.log('Success:', response);
                    if(response.success){                       
                       $table_perAlat.ajax.reload();
                       bootbox.alert(response.message);
                       $('#formModalPerAlat').modal('hide');
                    }else{
                       bootbox.alert(response.message);
                       $table_perAlat.ajax.reload();
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error:', error);
                }
            });
        });
        $('#formDataGeneral').on('submit', function(e) {
            e.preventDefault();
            let formData = $(this).serializeArray();
            console.log(formData);

            let modifiedData = {};
            const checkboxFields = [
                'STRST_IS_SEMUA_TIND_UNIT',
                'STRST_IS_ALLOW_CITO',
                'STRST_IS_ALLOW_WO_IRNA',
                'STRST_IS_MENGGUNAKAN_ALAT',
                'STRST_IS_KONTROL_DOKTER',
                'STRST_IS_KIRIM_NOTIFIKASI',
                'STRST_IS_ADA_JADWAL',
                'STRST_IS_MASA_TRANSISI',
                'STRST_IS_AKTIF'
            ];
            checkboxFields.forEach(field => {
                modifiedData[field] = 0;
            });
            // Process form data
            formData.forEach(item => {
                

                if (item.name === 'MST_UNIT_INSTALASI_MINS_KODE[]') {
                    // Collect all MST_UNIT_INSTALASI_MINS_KODE[] values into an array
                    if (!modifiedData['MST_UNIT_INSTALASI_MINS_KODE']) {
                        modifiedData['MST_UNIT_INSTALASI_MINS_KODE'] = [];
                    }
                    modifiedData['MST_UNIT_INSTALASI_MINS_KODE'].push(item.value);
                }else if (item.name === 'REF_CARA_BAYAR_RCB_KODE[]') {
            // Collect all REF_CARA_BAYAR_RCB_KODE[] values into an array
                    if (!modifiedData['REF_CARA_BAYAR_RCB_KODE']) {
                        modifiedData['REF_CARA_BAYAR_RCB_KODE'] = [];
                    }
                    modifiedData['REF_CARA_BAYAR_RCB_KODE'].push(item.value);
                } else if (checkboxFields.includes(item.name)) {
                    // Convert 'on' to 1 for checkbox fields
                    modifiedData[item.name] = item.value === 'on' ? 1 : 0;
                } else {
                    // Keep other fields as is
                    modifiedData[item.name] = item.value;
                }
            });
            
            // Convert MST_UNIT_INSTALASI_MINS_KODE array to pipe-separated string
            if (modifiedData['MST_UNIT_INSTALASI_MINS_KODE']) {
                modifiedData['MST_UNIT_INSTALASI_MINS_KODE'] = modifiedData['MST_UNIT_INSTALASI_MINS_KODE'].join('|');
            }
            // Convert REF_CARA_BAYAR_RCB_KODE array to pipe-separated string
            if (modifiedData['REF_CARA_BAYAR_RCB_KODE']) {
                modifiedData['REF_CARA_BAYAR_RCB_KODE'] = modifiedData['REF_CARA_BAYAR_RCB_KODE'].join('|');
            }
            $.ajax({
                url: '/master/mst_tind_terjadwal/save_tind_tjad_general',
                type: 'POST',
                data:modifiedData,
                success: function(response) {
                     populateTindakanSelects();
                     console.log('Success:', response);
                    if(response.success){
                        $('#formModalGeneral').modal('hide');
                        $table_umum.ajax.reload();
                        bootbox.alert(response.message);
                       
                    }else{
                         bootbox.alert(response.message);
                    }
                    
                },
                error: function(xhr, status, error) {
                    console.error('Error:', error);
                }
            });
        });
        $('#formRefTindakan').on('submit', function (e) {
            e.preventDefault();
            $.ajax({
                url: $(this).attr('action'),
                type: 'POST',
                dataType: 'json',
                data: $(this).serialize(),
                success: function (response) {
                    $('#group-save-ref').hide();
                    $('.tab-gen').show()
                    $('.tab-special').hide();
                    if (response.success) {
                        $('#TindakanID').val(response.id)
                        bootbox.alert('Data saved successfully');
                        getRefTindakan()
                        $('#formRefTindakan')[0].reset();
                        $('#formRefTindakan input, #formRefTindakan textarea').attr('readonly', 'readonly');
                        $('#formRefTindakan select').attr('disabled', 'disabled');
                        getRefTindakan(false, response.id)
                    } else {
                         bootbox.alert(response.message);
                    }
                },
                error: function () {
                    alert('AJAX request failed');
                }
            });
        });
        $(document).on('click', '.openAlat', function () {
            let kode =$(this).data('kode');
            $('#TindakanUmumID').val(kode);
            $table_perAlat.column(0).search('^' + kode + '$', true, false).draw();
            $table_perhari.column(0).search('^' + kode + '$', true, false).draw();
            $table_pertgl.column(0).search('^' + kode + '$', true, false).draw();
            $('#settingTabsDetail a[href="#tabPerAlat"]').tab('show');
            $table_perAlat.columns.adjust().draw();
            $('html, body').animate({
                scrollTop: $('#settingTabsDetail').offset().top
            }, 500);
        })
        $(document).on('click', '.openHari', function () {
            let kode =$(this).data('kode');
            $('#TindakanUmumID').val(kode);
            $table_perAlat.column(0).search('^' + kode + '$', true, false).draw();
            $table_perhari.column(0).search('^' + kode + '$', true, false).draw();
            $table_pertgl.column(0).search('^' + kode + '$', true, false).draw();
            $('#settingTabsDetail a[href="#tabPerhari"]').tab('show');
            $table_perhari.columns.adjust().draw();
            $('html, body').animate({
                scrollTop: $('#settingTabsDetail').offset().top
            }, 500);
 
        })
          $(document).on('click', '.openTanggal', function () {
            let kode =$(this).data('kode');
            $('#TindakanUmumID').val(kode);
            $table_perAlat.column(0).search('^' + kode + '$', true, false).draw();
            $table_perhari.column(0).search('^' + kode + '$', true, false).draw();
            $table_pertgl.column(0).search('^' + kode + '$', true, false).draw();
            $('#settingTabsDetail a[href="#tabPerTanggal"]').tab('show');
            $table_pertgl.columns.adjust().draw();
            $('html, body').animate({
                scrollTop: $('#settingTabsDetail').offset().top
            }, 500);
 
        })
     
        $('a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
           
            var currentTab = $(e.target).data('id');
            if (currentTab === 'tabgeneral') {               
                $table_umum.columns.adjust().draw();
            } else if (currentTab === 'tabPerhari') {
                $table_perhari.columns.adjust().draw();
            }else if (currentTab === 'tabPerAlat') {
                $table_perAlat.columns.adjust().draw();
            } else {
                $table_pertgl.columns.adjust().draw();
            }

        });


        $('#formData').on('submit', function (e) {
            e.preventDefault();
            let formData = $(this).serializeArray();
            let modifiedData = {};
            formData.forEach(item => {
                
                if (item.name === 'REF_CARA_BAYAR_RCB_KODE[]') {
                    if (!modifiedData['REF_CARA_BAYAR_RCB_KODE']) {
                        modifiedData['REF_CARA_BAYAR_RCB_KODE'] = [];
                    }
                    modifiedData['REF_CARA_BAYAR_RCB_KODE'].push(item.value);
                
                } else {
                    modifiedData[item.name] = item.value;
                }
            });
            if (modifiedData['REF_CARA_BAYAR_RCB_KODE']) {
                modifiedData['REF_CARA_BAYAR_RCB_KODE'] = modifiedData['REF_CARA_BAYAR_RCB_KODE'].join('|');
            }
            $.ajax({
                url: '<?= base_url('/master/mst_tind_terjadwal/save_tind_tjad_tgl') ?>',
                type: 'POST',
                dataType: 'json',
                data: modifiedData,
                success: function (response) {
                    if (response.success) {
                        $('#formModal').modal('hide');
                        $('#formData')[0].reset();
                        $table_pertgl.ajax.reload();
                         bootbox.alert(response.message);
                    } else {
                         bootbox.alert(response.message);
                    }
                }
            });
        });
        $('#formDataPerHari').on('submit', function (e) {
             e.preventDefault();
            let formData = $(this).serializeArray();
            let modifiedData = {};
            formData.forEach(item => {
                
                if (item.name === 'REF_CARA_BAYAR_RCB_KODE[]') {
                    if (!modifiedData['REF_CARA_BAYAR_RCB_KODE']) {
                        modifiedData['REF_CARA_BAYAR_RCB_KODE'] = [];
                    }
                    modifiedData['REF_CARA_BAYAR_RCB_KODE'].push(item.value);
                
                } else {
                    modifiedData[item.name] = item.value;
                }
            });
            if (modifiedData['REF_CARA_BAYAR_RCB_KODE']) {
                modifiedData['REF_CARA_BAYAR_RCB_KODE'] = modifiedData['REF_CARA_BAYAR_RCB_KODE'].join('|');
            }
            $.ajax({
                url: '<?= base_url('/master/mst_tind_terjadwal/save_tind_tjad_hari') ?>',
                type: 'POST',
                dataType: 'json',
                data: modifiedData,
                success: function (response) {
                    if (response.success) {
                        $('#formModalPerHari').modal('hide');
                        $('#formDataPerHari')[0].reset();
                        $table_perhari.ajax.reload();
                         bootbox.alert(response.message);
                    } else {
                         bootbox.alert(response.message);
                    }
                }
            });
        });
       $(document).on('click', '.edit', function() {
        var kode = $(this).data('kode');
        var tgl = $(this).data('tgl');
        console.log('Edit clicked: kode=', kode, 'tgl=', tgl);
          $('#id_strst').val('');
        // $('#mst_produk_mpro_kode').select2('val', '').trigger('change');

        $.ajax({
            url: '<?= base_url('/master/mst_tind_terjadwal/get_by_id_tind_terjadwal') ?>',
            type: 'POST',
            dataType: 'json',
            data: { STRSTPT_KODE: kode},
            success: function(data) {
                // Reset form to clear previous values
                $('#formDataGeneral')[0].reset();
                $('#id_strst').val(data.STRSTPT_KODE || '');
                $('#strst_kode').val(data.STRST_KODE || '');
                console.log(data.MST_UNIT_INSTALASI_MINS_KODE );
                $('#ref_cara_bayar_rcb_kode').val('').trigger('change.select2');
               let arrTCB = (data.REF_CARA_BAYAR_RCB_KODE || '').split('|').filter(Boolean);
                $('#ref_cara_bayar_rcb_kode').val(arrTCB).trigger('change.select2');

                let arrMUI = (data.MST_UNIT_INSTALASI_MINS_KODE || '').split('|').filter(Boolean);
                $('#mst_unit_instalasi_mins_kode').val(arrMUI).trigger('change.select2');
                $('#strst_is_semua_tind_unit').prop('checked', data.STRST_IS_SEMUA_TIND_UNIT == '1' || data.STRST_IS_SEMUA_TIND_UNIT === true);
                $('#strst_nama_tindakan').val(data.STRST_NAMA_TINDAKAN || '');
                if (data.MST_PRODUK_MPRO_KODE && data.REF_NAMA_PRODUK) {
                     var select2 = $('#mst_produk_mpro_kode');
                     select2.select2('val', '');
                     select2.select2('data', { id: data.MST_PRODUK_MPRO_KODE, text: data.REF_NAMA_PRODUK });
                     select2.trigger('change');
                } else {
                    var select2 = $('#mst_produk_mpro_kode');
                    select2.select2('val', '');
                    select2.trigger('change');
                }
                $('#strst_min_hari_pemesanan').val(data.STRST_MIN_HARI_PEMESANAN || '');
                $('#strst_is_allow_cito').prop('checked', data.STRST_IS_ALLOW_CITO == '1' || data.STRST_IS_ALLOW_CITO === true);
                $('#strst_is_allow_wo_irna').prop('checked', data.STRST_IS_ALLOW_WO_IRNA == '1' || data.STRST_IS_ALLOW_WO_IRNA === true);
                $('#strst_is_menggunakan_alat').prop('checked', data.STRST_IS_MENGGUNAKAN_ALAT == '1' || data.STRST_IS_MENGGUNAKAN_ALAT === true);
                $('#strst_is_kontrol_dokter').prop('checked', data.STRST_IS_KONTROL_DOKTER == '1' || data.STRST_IS_KONTROL_DOKTER === true);
                $('#strst_hari_ke_default').val(data.STRST_HARI_KE_DEFAULT || '');
                $('#strst_is_kirim_notifikasi').prop('checked', data.STRST_IS_KIRIM_NOTIFIKASI == '1' || data.STRST_IS_KIRIM_NOTIFIKASI === true);
                $('#strst_hari_kirim_notifikasi').val(data.STRST_HARI_KIRIM_NOTIFIKASI || '');
                $('#strst_is_ada_jadwal').prop('checked', data.STRST_IS_ADA_JADWAL == '1' || data.STRST_IS_ADA_JADWAL === true);
                $('#strst_default_jml_tindakan').val(data.STRST_DEFAULT_JML_TINDAKAN || '');
                $('#strst_kuota').val(data.STRST_KUOTA || '');
                $('#strst_kuota_irna').val(data.STRST_KUOTA_IRNA || '');
                $('#strst_buffer').val(data.STRST_BUFFER || '');
                $('#strst_is_aktif').prop('checked', data.STRST_IS_AKTIF == '1' || data.STRST_IS_AKTIF === true);
                $('#strst_tgl_awal').val(data.STRST_TGL_AWAL_FORMAT || '');
                $('#strst_tgl_akhir').val(data.STRST_TGL_AKHIR_FORMAT || '');
                $('#strst_insertdate').val(data.STRST_INSERTDATE || '');
                $('#strst_userinsert').val(data.STRST_USERINSERT || '');
                $('#strst_lastupdate').val(data.STRST_LASTUPDATE || '');
                $('#strst_userupdate').val(data.STRST_USERUPDATE || '');
                $('#mst_unit_inst_mins_kd_kontrol').val(data.MST_UNIT_INST_MINS_KD_KONTROL || '');
                $('#strst_min_semi_cito').val(data.STRST_MIN_SEMI_CITO || '');
                $('#strst_min_reguler').val(data.STRST_MIN_REGULER || '');
                $('#ref_prog_ungg_rs_rpurs_kode').val(data.REF_PROG_UNGG_RS_RPURS_KODE || '').trigger('change.select2');
                $('#ref_jns_tind_rs_jdw_rjtrst_kod').val(data.REF_JNS_TIND_RS_JDW_RJTRST_KOD || '').trigger('change.select2');
                $('#strst_group_tindakan').val(data.STRST_GROUP_TINDAKAN || '');
                $('#strst_seq_tindakan').val(data.STRST_SEQ_TINDAKAN || '');
                $('#strst_interval').val(data.STRST_INTERVAL || '');
                $('#strst_jenis_penjadwalan').val(data.STRST_JENIS_PENJADWALAN || '');
                $('#strst_status_dokter').val(data.STRST_STATUS_DOKTER || '');
                $('#strst_jenis_antrian').val(data.STRST_JENIS_ANTRIAN || '');
                $('#strst_is_masa_transisi').prop('checked', data.STRST_IS_MASA_TRANSISI == '1' || data.STRST_IS_MASA_TRANSISI === true);
                $('#mst_unit_inst_mins_kode_defau').val(data.MST_UNIT_INST_MINS_KODE_DEFAU || '').trigger('change.select2');
                $('#strst_no_urut_awal').val(data.STRST_NO_URUT_AWAL || '');
                $('#strst_jml_tind_perjam').val(data.STRST_JML_TIND_PERJAM || '');
                $('#setting_strstpt').val(data.STRSTPT_STATUS_SETTING || '');
                $('#aktif_strstpt').val(data.STRSTPT_ISAKTIF || '');

                // Show the modal
                $('#formModalGeneral').modal('show');
            },
            error: function(xhr, status, error) {
                console.error('AJAX error:', status, error);
            }
        });
    });
        $(document).on('click', '.editPertgl', function () {
            $('#id_strstpt').val('');
            var kode = $(this).data('kode');
            var tgl = $(this).data('tgl');
            $.ajax({
                url: '<?= base_url('/master/mst_tind_terjadwal/get_by_id_per_tanggal') ?>',
                type: 'POST',
                dataType: 'json',
                data: { STRSTPT_KODE: kode },
                success: function (data) {
                    $('#formData')[0].reset();
                    $('#id_strstpt').val(data.STRSTPT_KODE);
                    $('#tindakan_strstpt').val(data.SET_TIND_RS_TERJDW_STRST_KODE);
                    $('#tgl_strstpt').val(data.TGL);
                    $('#alasan_strstpt').val(data.STRSTPT_ALASAN);
                    $('#kuota_strstpt').val(data.STRSTPT_KUOTA);
                    $('#kuota_irna_strstpt').val(data.STRSTPT_KUOTA_IRNA);
                    $('#setting_strstpt').val(data.STRSTPT_STATUS_SETTING);
                    $('#aktif_strstpt').val(data.STRSTPT_ISAKTIF);
                    $('#ref_cara_bayar_rcb_kodet').val('').trigger('change.select2');
                    let arrTCB = (data.REF_CARA_BAYAR_RCB_KODE || '').split('|').filter(Boolean);
                    $('#ref_cara_bayar_rcb_kodet').val(arrTCB).trigger('change.select2');
                    $('#formModal').modal('show');
                }
            });
        });

        $(document).on('click', '.editPerhari', function () {
             $('#id_strsth').val('');
            var kode = $(this).data('kode');
            $.ajax({
                url: '<?= base_url('/master/mst_tind_terjadwal/get_by_id_per_hari') ?>',
                type: 'POST',
                dataType: 'json',
                data: { STRSTH_KODE: kode},
                success: function (data) {
                    $('#formDataPerHari')[0].reset();
                    $('#id_strsth').val(data.STRSTH_KODE);
                    $('#tindakan_strsth').val(data.SET_TIND_RS_TERJDW_STRST_KODE);
                    $('#tindakan_hari').val(data.REF_HARI_RHARI_KODE);
                    $('#nama_hari').val(data.STRSTH_NAMA_HARI);
                    $('#kuota_strsth').val(data.STRSTH_KUOTA);
                    $('#kuota_irna_strsth').val(data.STRSTH_KUOTA_IRNA);
                    $('#no_urut_awal_strsth').val(data.STRSTH_NO_URUT_AWAL);
                    $('#tindperjam_strsth').val(data.STRSTH_JML_TIND_PERJAM);
                    $('#setting_strsth').val(data.STRSTH_STATUS_SETTING);
                    $('#aktif_strsth').val(data.STRSTH_ISAKTIF);
                    $('#ref_cara_bayar_rcb_kodeh').val('').trigger('change.select2');
                      let arrTCB = (data.REF_CARA_BAYAR_RCB_KODE || '').split('|').filter(Boolean);
                    $('#ref_cara_bayar_rcb_kodeh').val(arrTCB).trigger('change.select2');
                    $('#formModalPerHari').modal('show');
                }
            });
        });
         $(document).on('click', '.editPerAlat', function () {
             $('#mamtrsj_id').val('');
            var kode = $(this).data('kode');
            $.ajax({
                url: '<?= base_url('/master/mst_tind_terjadwal/get_data_per_alat') ?>',
                type: 'POST',
                dataType: 'json',
                data: { KODE: kode},
                success: function (response) {
                    $('#formDataPerAlat')[0].reset();
                    $('#mamtrsj_id').val(response.data[0].MAMTRSJ_ID || '');
                    $('#tindakan_mamtrsj').val(response.data[0].MAMTRSJ_STRST_KODE || '');
                    $('#mamtrsj_mamtrs_kode').val(response.data[0].MAMTRSJ_MAMTRS_KODE || '');
                    $('#mamtrsj_kuota').val(response.data[0].MAMTRSJ_KUOTA || '');
                    $('#mamtrsj_kuota_irna').val(response.data[0].MAMTRSJ_KUOTA_IRNA || '');
                    $('#mamtrsj_buffer').val(response.data[0].MAMTRSJ_BUFFER || '');
                    $('#mamtrsj_is_aktif').prop('checked', response.data[0].MAMTRSJ_IS_AKTIF == '1' || response.data[0].MAMTRSJ_IS_AKTIF === true);
                    $('#mamtrsj_tgl_awal').val(response.data[0].TGL_AWAL || '');
                    $('#mamtrsj_tgl_akhir').val(response.data[0].TGL_AKHIR || '');
                    $('#ref_cara_bayar_rcb_kodes').val('').trigger('change.select2');
                    let arrTCB = (response.data[0].REF_CARA_BAYAR_RCB_KODE || '').split('|').filter(Boolean);
                    $('#ref_cara_bayar_rcb_kodes').val(arrTCB).trigger('change.select2');
                    $('#formModalPerAlat').modal('show');
                }
            });
        });


        $('#tambahPerTgl').on("click", function () {
            $('#id_strstpt').val('');
            $('#tindakan_strstpt').val( $("#TindakanUmumID").val()).trigger('change.select2');
            $('#tgl_strstpt').val(new Date().toISOString().split('T')[0]);
        })
        $('#tambahPerAlat').on("click", function () {
             $('#mamtrsj_id').val('');
             $('#tindakan_mamtrsj').val($("#TindakanUmumID").val()).trigger('change.select2');
        })
        $('#tambahPerHari').on("click", function () {
             $('#id_strsth').val('');
             $('#tindakan_strsth').val($("#TindakanUmumID").val()).trigger('change.select2');
        })
        $('#tambahgeneral').on("click", function () {
             $('#strst_kode').val('');
             populateTindakanTerjadwalSelects();
             $('#ref_jns_tind_rs_jdw_rjtrst_kod').val($('#TindakanID').val()).trigger('change.select2');
        })
        $('#formModal').on('hidden', function () {
            $('#formData')[0].reset();
        });
        $table_umum.column(0).search('^' + $('#TindakanID').val() + '$', true, false).draw();
        getRefTindakan();
    });
    function setActiveNavItem(kode) {
        $('.nav-list li').removeClass('active');
        $('.nav-list li a[data-kode="' + kode + '"]').parent().addClass('active');
    }
    function populateTindakanSelects() {
      $.ajax({
        url: '<?= base_url('/master/mst_tind_terjadwal/get_data_umum') ?>',
        type: 'GET',
        dataType: 'json',
        success: function(response) {
          const $selects = $('#tindakan_strstpt, #tindakan_strsth, #tindakan_mamtrsj');
          $selects.find('option:not(:first)').remove();
          $.each(response.data, function(index, row) {
            let optionText = row.STRST_NAMA_TINDAKAN;
            if (row.STRST_IS_AKTIF === '0') {
              optionText += ' (Non Aktif)';
            }
            const newOption = `<option value="${row.STRST_KODE}">${optionText}</option>`;
            $selects.append(newOption);
          });
        },
        error: function(jqXHR, textStatus, errorThrown) {
          console.error("AJAX Error:", textStatus, errorThrown);
          alert("Gagal memuat data tindakan.");
        }
      });
    }
    function populateTindakanTerjadwalSelects() {
      $.ajax({
        url: '<?= base_url('/master/mst_tind_terjadwal/get_data_ref_tindakan') ?>',
        type: 'GET',
        dataType: 'json',
        success: function(response) {
          const $selects = $('#ref_jns_tind_rs_jdw_rjtrst_kod');
          $selects.find('option:not(:first)').remove();
          $.each(response.data, function(index, row) {
            if (row.AKTIF === '1') {
              const newOption = `<option value="${row.KODE}">${row.NAMA} [${row.KODE}]</option>`;
              $selects.append(newOption);
            }
          });
        },
        error: function(jqXHR, textStatus, errorThrown) {
          console.error("AJAX Error:", textStatus, errorThrown);
          alert("Failed to load scheduled action data.");
        }
      });
    }
   function clickRef(element, kode) {
        setActiveNavItem(kode);
        $('#TindakanID').val(kode);
        $('#TindakanUmumID').val('');
        $table_umum.column(0).search('^' + kode + '$', true, false).draw();
        getRefTindakan();
        $('.tab-gen').show();
        $('.tab-special').hide();
        $('.tab-pane').removeClass('active');
        $('#tabgeneral').addClass('active');
        $('#formRefTindakan input, #formRefTindakan textarea').attr('readonly', 'readonly');
        $('#formRefTindakan select').attr('disabled', 'disabled');
        $('.nav-tabs a[href="#tabgeneral"]').tab('show');
        $('#settingTabsDetail li.tab-gen').removeClass('active');
        $('#settingTabsDetail li.tab-gen a').each(function() {
            var tabId = $(this).attr('href').substring(1);
            $('#' + tabId).removeClass('active');
        });
    }
    function getRefTindakan(single = true, kode = null){
        let param = null;
        if(single){
            param = $('#TindakanID').val();
        }     
        $.ajax({
            url: '<?= base_url('/master/mst_tind_terjadwal/get_data_ref_tindakan') ?>',
            type: 'POST',
            dataType: 'json',
            data: { RJTRST_KODE: param },
            success: function (data) {
                console.log(data)
                let lengthofData = 1;
                let singleData = null;
                if (typeof data === 'object') {
                    console.log(Object.keys(data).length); // Object keys count
                    if (Array.isArray(data.data)) {
                        lengthofData = 2;
                        console.log(data.data.length); // Length of data.data array
                    }
                }
                if(lengthofData === 1){
                    $('#formRefTindakan')[0].reset();
                    $('#rjtrst_kode').val(data.data.KODE);
                    $('#rjtrst_nama').val(data.data.NAMA);
                    $('#rjtrst_isaktif').val(data.data.AKTIF);
                    $('#rjtrst_is_input_resep').val(data.data.IS_INPUT_RESEP);
                    $('#rjtrst_jenis_waktu_penjadwalan').val(data.data.JENIS_WAKTU);
                    $('#rjtrst_template_wa').val(data.data.WA);
                }else{
                    let html = '';
                    $.each(data.data, (i, row) => {
                       let active = row.AKTIF == '1' 
                            ? '<span class="badge badge-success"><i class="icon-ok icon-white"></i></span>'
                            : '<span class="badge badge-important"><i class="icon-remove icon-white"></i></span>';
                        let liClass = '';
                        if(kode == row.KODE){
                            liClass = 'active';
                        }
                        html += `<li class="${liClass}"><a href="#" data-kode="${row.KODE}" onclick="clickRef(this,'${row.KODE}')"><i class="icon-chevron-right"></i>${row.NAMA} <span class="badge">${row.KODE}</span> ${active}</a></li>`;
                    });
                    $('.nav-list').html(html);
                }
               
            }
        });
    };
</script>