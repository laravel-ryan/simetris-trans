<?php

class Mst_dokumen_edukasi_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }

    public function insertDokumenEdukasi($param=array()) {
        $this->db->trans_begin();
        $id = $this->ora_get_sequence('SC_MST_DOKUMEN_EDUKASI');
        $this->db->set('MDE_KODE', $id);
        $this->db->set('MDE_NAMA', $param['MDE_NAMA']);
        $this->db->set('MDE_NAMA_FILE', $param['MDE_NAMA_FILE']);       
        $this->db->set('MDE_PARENT', $param['MDE_PARENT']);
        if($param['MDE_NAMA_FILE']){
             $this->db->set('MDE_JENIS','N'); //file
        }else{
             $this->db->set('MDE_JENIS', 'T'); //folder
        }
       
        $this->db->set('MST_UNIT_MSU_KODE', $param['MST_UNIT_MSU_KODE']);
        $this->db->set('MST_UNIT_INSTALASI_MINS_KODE', $param['MST_UNIT_INSTALASI_MINS_KODE']);
        $this->db->set('MDE_LASTUPDATE', 'SYSDATE', FALSE);
        $this->db->set('MDE_USERUPDATE', $this->session->userdata('userid')); 
        $this->db->set('MDE_ISAKTIF', '1');
        $result = $this->db->insert('MST_DOKUMEN_EDUKASI');
        if ($this->db->trans_status() === TRUE && $result) {
            $this->db->trans_commit();
            $ret = $id;
        } else {
            $this->db->trans_rollback();
            $ret = null;
        }
        return $ret;
    }

  
    public function updateDokumenEdukasi($param) {
        if (!empty($param)) {
            $this->db->trans_begin();        
            if (!empty($param['MDE_KODE'])) {
                $this->db->where('MDE_KODE', $param['MDE_KODE']);

                if (!empty($param['MDE_NAMA'])) {
                    $this->db->set('MDE_NAMA', $param['MDE_NAMA']);
                }
                $this->db->set('MDE_PARENT', $param['MDE_PARENT']);
                if (!empty($param['MDE_NAMA_FILE'])) {
                    $this->db->set('MDE_NAMA_FILE', $param['MDE_NAMA_FILE']);
                    $this->db->set('MDE_JENIS','N'); //file
                }else{
                    $this->db->set('MDE_JENIS', 'T'); //folder
                }
                if (!empty($param['MDE_ISAKTIF'])) {
                    $this->db->set('MDE_ISAKTIF', $param['MDE_ISAKTIF']);
                }
                if (!empty($param['MST_UNIT_MSU_KODE'])) {
                    $this->db->set('MST_UNIT_MSU_KODE', $param['MST_UNIT_MSU_KODE']);
                }

                if (!empty($param['MST_UNIT_INSTALASI_MINS_KODE'])) {
                    $this->db->set('MST_UNIT_INSTALASI_MINS_KODE', $param['MST_UNIT_INSTALASI_MINS_KODE']);
                }

                $this->db->set('MDE_LASTUPDATE', 'SYSDATE', FALSE);
                $this->db->set('MDE_USERUPDATE', $this->session->userdata('userid'));

                $this->db->update('MST_DOKUMEN_EDUKASI');
            }          

            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $ret['status'] = 0;
                $ret['msg'] = 'Terjadi kesalahan saat update data';
            } else {
                $this->db->trans_commit();
                $ret['status'] = 1;
                $ret['msg'] = 'Data berhasil diubah';
            }
        } else {
            $ret['status'] = 0;
            $ret['msg'] = 'Data yang dikirimkan untuk diubah tidak terbaca';
        }

        return $ret;
    }
     public function deleteDokumenEdukasi($id) {  
        $this->db->trans_begin(); 
        $this->db->where('MDE_KODE', $id);
        $this->db->delete('MST_DOKUMEN_EDUKASI');
        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            $ret['status'] = 0;
            $ret['msg'] = 'Terjadi kesalahan saat delete data';
        } else {
            $this->db->trans_commit();
            $ret['status'] = 1;
            $ret['msg'] = 'Data berhasil dihapus';
        }
        return $ret;
      
    }
     public function loadDokumenEdukasi($param) {
        $where = "";
        if (!empty($param['id'])){
             $where .=" AND MDE.MDE_PARENT  = '" . $param['id'] . "' ";           
        }else{
             $where .=" AND MDE.MDE_PARENT  IS NULL ";
        }
       
        if ($where === ""){return FALSE;}
        $query = $this->db->query("
            SELECT MDE.MDE_KODE AS ID, MUI.MINS_NAMA AS NAMA_INSTALASI, MU.MSU_NAMA AS NAMA_UNIT, MDE.MST_UNIT_MSU_KODE AS KODE_UNIT,
            MDE.MST_UNIT_INSTALASI_MINS_KODE AS KODE_INSTALASI, MDE.MDE_NAMA AS NAMA, MDE.MDE_NAMA_FILE AS NAMA_FILE, MDE.MDE_PARENT AS PARENT, 
            CASE WHEN MDE2.MDE_PARENT IS NOT NULL THEN MDE2.MDE_PARENT ELSE '0' END AS PREV_PARENT,
            MDE.MDE_JENIS AS JENIS,TO_CHAR(MDE.MDE_LASTUPDATE , 'DD-MM-YYYY HH24:MI:SS') AS TGL_UPDATE,
            CASE WHEN MDE.MDE_NAMA_FILE IS NULL THEN 'File folder' WHEN MDE.MDE_NAMA_FILE LIKE '%.pdf' THEN 'PDF Document' 
            WHEN MDE.MDE_NAMA_FILE LIKE '%.png' OR MDE.MDE_NAMA_FILE LIKE '%.jpg'  OR MDE.MDE_NAMA_FILE LIKE '%.jpeg' THEN 'Image' 
            WHEN MDE.MDE_NAMA_FILE LIKE '%.mp4' OR MDE.MDE_NAMA_FILE LIKE '%.avi'  OR MDE.MDE_NAMA_FILE LIKE '%.mov' OR MDE.MDE_NAMA_FILE LIKE '%.m4v' THEN 'Video' ELSE 'Unkown File' END AS JENIS_FILE
            FROM MST_DOKUMEN_EDUKASI MDE 
            LEFT JOIN MST_DOKUMEN_EDUKASI MDE2 ON MDE2.MDE_KODE = MDE.MDE_PARENT 
            LEFT JOIN MST_UNIT MU ON MDE.MST_UNIT_MSU_KODE = MU.MSU_KODE
            LEFT JOIN MST_UNIT_INSTALASI MUI ON MUI.MINS_KODE = MDE.MST_UNIT_INSTALASI_MINS_KODE 
            WHERE MDE.MDE_ISAKTIF='1' ".$where." ORDER BY MDE.MDE_NAMA ASC, JENIS_FILE
        ");
        if ($query->num_rows() > 0) {
            return $query->result();
        } else {
            return FALSE;
        }
    }
    public function loadDokumenEdukasiAll() {
        $query = $this->db->query("
            SELECT MDE.MDE_KODE AS ID, MUI.MINS_NAMA AS NAMA_INSTALASI, MU.MSU_NAMA AS NAMA_UNIT, MDE.MST_UNIT_MSU_KODE AS KODE_UNIT,
            MDE.MST_UNIT_INSTALASI_MINS_KODE AS KODE_INSTALASI, MDE.MDE_NAMA AS NAMA, MDE.MDE_NAMA_FILE AS NAMA_FILE, 
            CASE WHEN MDE.MDE_PARENT IS NOT NULL THEN MDE.MDE_PARENT ELSE '0' END AS PARENT, 
            CASE WHEN MDE2.MDE_PARENT IS NOT NULL THEN MDE2.MDE_PARENT ELSE '0' END AS PREV_PARENT,
            MDE.MDE_JENIS AS JENIS,TO_CHAR(MDE.MDE_LASTUPDATE , 'DD-MM-YYYY HH24:MI:SS') AS TGL_UPDATE,
            CASE WHEN MDE.MDE_JENIS = 'T' THEN 'File folder' WHEN MDE.MDE_NAMA_FILE LIKE '%.pdf' THEN 'PDF Document' 
            WHEN MDE.MDE_NAMA_FILE LIKE '%.png' OR MDE.MDE_NAMA_FILE LIKE '%.jpg'  OR MDE.MDE_NAMA_FILE LIKE '%.jpeg' THEN 'Image' 
            WHEN MDE.MDE_NAMA_FILE LIKE '%.mp4' OR MDE.MDE_NAMA_FILE LIKE '%.avi'  OR MDE.MDE_NAMA_FILE LIKE '%.mov' OR MDE.MDE_NAMA_FILE LIKE '%.m4v' THEN 'Video' ELSE 'Unkown File' END AS JENIS_FILE
            FROM MST_DOKUMEN_EDUKASI MDE 
            LEFT JOIN MST_DOKUMEN_EDUKASI MDE2 ON MDE2.MDE_KODE = MDE.MDE_PARENT 
            LEFT JOIN MST_UNIT MU ON MDE.MST_UNIT_MSU_KODE = MU.MSU_KODE
            LEFT JOIN MST_UNIT_INSTALASI MUI ON MUI.MINS_KODE = MDE.MST_UNIT_INSTALASI_MINS_KODE 
            WHERE MDE.MDE_ISAKTIF='1' ORDER BY MDE.MDE_PARENT DESC,MDE.MDE_JENIS DESC,MDE.MDE_NAMA ASC, JENIS_FILE
        ");
        if ($query->num_rows() > 0) {
            return $query->result();
        } else {
            return FALSE;
        }
    }
    public function loadFolderParent(){
        $query = $this->db->query("
            SELECT MDE.MDE_KODE AS ID, MDE.MDE_NAMA AS NAMA
            FROM MST_DOKUMEN_EDUKASI MDE 
            WHERE MDE.MDE_ISAKTIF='1' AND MDE.MDE_NAMA_FILE IS NULL
        ");
        if ($query->num_rows() > 0) {
            return $query->result();
        } else {
            return FALSE;
        }
    }
    public function deleteFileFunc($filePath, $nama_fungsi) {        
        $serverSetting = $this->loadServerFileSharing(
            array(
                'nama_fungsi' => $nama_fungsi
            )
        );
        

        if ($serverSetting == NULL) {
            $res['status'] = 0;
            $res['msg'] = 'Gagal menyimpan data! Silahkan hubungi administrator.1';
            $res['exc'] = 'Setting server tidak ada';
            return $res;
        } else {
            $dataServer = $serverSetting->row();
            $ip = $dataServer->LOKASI_SERVER;
            $user = $dataServer->USERNAME;
            $pass = $dataServer->PASSWORD;
            $port = $dataServer->PORT;
        }

        $connection = @ftp_connect($ip, $port);
        if (!$connection) {
            $res['status'] = 0;
            $res['msg'] = 'Gagal menghapus data! Silahkan hubungi administrator.2';
            $res['exc'] = "Connection attempt failed!";
        } else {
            $login = @ftp_login($connection, $user, $pass);
            if (!$login) {
                $res['status'] = 0;
                $res['msg'] = 'Gagal menghapus data! Silahkan hubungi administrator.3';
                $res['exc'] = "Login attempt failed!";
            } else {
                
                if (@ftp_delete($connection, $dataServer->FOLDER.'/'.$filePath)) {
                    $res['status'] = 1;
                    $res['msg'] = 'Berhasil menghapus data.';
                } else {
                    $res['status'] = 0;
                    $res['msg'] = 'Gagal menghapus data! Silahkan hubungi administrator.4';
                    $res['exc'] = "Delete attempt failed!";
                }
                @ftp_close($connection);
            }
        }
        
        return $res;
    }
    public function uploadFileFunc($inputNama, $nama_fungsi) {
        
        $userid = $this->session->userdata('userid');
        $serverSetting = $this->loadServerFileSharing(
            array(
                'nama_fungsi' => $nama_fungsi
            )
        );
        
        if ($serverSetting == NULL) {
            $res['status'] = 0;
            $res['msg'] = 'Gagal menyimpan data! Silahkan hubungi administrator.';
            $res['exc'] = 'Setting server tidak ada';
            return $res;
        } else {
            $dataServer = $serverSetting->row();
            $ip = $dataServer->LOKASI_SERVER;
            $user = $dataServer->USERNAME;
            $pass = $dataServer->PASSWORD;
            $port = $dataServer->PORT;
            // $filePath = $dataServer->FOLDER .'/'. date('Ymd');
            $filePath = $dataServer->FOLDER;
        }
        $files = array_values($_FILES)[0];
        $fileSource = $files['tmp_name'];
        $extFileArr = explode('.', $files['name']);
        $extFile = (count($extFileArr) > 0) ? $extFileArr[count($extFileArr)-1] : 'txt';
        $fileName = $inputNama . '.' . $extFile;
        $res['extFile'] = '.' . $extFile;
        // $dbFilePath = date('Ymd');
        // $res['filePath'] = $dbFilePath. '/' .$fileName;
        $res['filePath'] = $fileName;

        $sendFTP = sendToFTP($ip, $user, $pass, $port, $filePath, $fileName, $fileSource, FALSE, FALSE, FALSE);
        if ($sendFTP['status'] == FALSE) {
            $res['status'] = 1;
            $res['msg'] = 'Gagal menyimpan data! Silahkan hubungi administrator.';
            $res['exc'] = $sendFTP['message'];
        } else {
            $res['status'] = 1;
            $res['msg'] = 'Berhasil menyimpan data.';
        }
        return $res;
    }

    public function loadServerFileSharing($param = array()) {
        $where = "";

        if (!empty($param['nama_fungsi'])) {
            $where .= " AND SFHS.SFSSERV_NAMA_FUNGSI = '" . $param['nama_fungsi'] . "' ";
        }

        $query = $this->db->query("
            SELECT SFHS.SFSSERV_KODE AS KODE_TRANS
                    ,SFHS.SFSSERV_NAMA_FUNGSI AS NAMA_FUNGSI
                    ,SFHS.SFSSERV_LOKASI_SERVER AS LOKASI_SERVER
                    ,SFHS.SFSSERV_LOKASI_LOKAL AS LOKASI_LOKAL
                    ,SFHS.SFSSERV_USERNAME AS USERNAME
                    ,SFHS.SFSSERV_PASSWORD AS PASSWORD
                    ,NVL(SFHS.SFSSERV_ISAKTIF, '0') AS IS_AKTIF
                    ,TO_CHAR(SFHS.SFSSERV_LASTUPDATE, 'DD-MM-YYYY HH24:MI:SS') AS TGL_UPDATE
                    ,SFHS.SFSSERV_USERUPDATE AS USER_UPDATE
                    ,SFHS.SFSSERV_FOLDER AS FOLDER
                    ,SFHS.SFSSERV_PORT AS PORT
                    ,SFHS.MST_VENDOR_APP_MVA_KODE AS KODE_VENDOR
            FROM SET_FILE_SHARING_SERVER SFHS
            WHERE NVL(SFHS.SFSSERV_ISAKTIF, '0') = '1'
            " . $where . "
        ");

        if ($query->num_rows() > 0) {
            return $query;
        } else {
            return FALSE;
        }
    }
}