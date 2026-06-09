<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');
//echo "ok";
/*
| -------------------------------------------------------------------
| DATABASE CONNECTIVITY SETTINGS
| -------------------------------------------------------------------
| This file will contain the settings needed to access your database.
|
| For complete instructions please consult the 'Database Connection'
| page of the User Guide.
|
| -------------------------------------------------------------------
| EXPLANATION OF VARIABLES
| -------------------------------------------------------------------
|
|	['hostname'] The hostname of your database server.
|	['username'] The username used to connect to the database
|	['password'] The password used to connect to the database
|	['database'] The name of the database you want to connect to
|	['dbdriver'] The database type. ie: mysql.  Currently supported:
				 mysql, mysqli, postgre, odbc, mssql, sqlite, oci8
|	['dbprefix'] You can add an optional prefix, which will be added
|				 to the table name when using the  Active Record class
|	['pconnect'] TRUE/FALSE - Whether to use a persistent connection
|	['db_debug'] TRUE/FALSE - Whether database errors should be displayed.
|	['cache_on'] TRUE/FALSE - Enables/disables query caching
|	['cachedir'] The path to the folder where cache files should be stored
|	['char_set'] The character set used in communicating with the database
|	['dbcollat'] The character collation used in communicating with the database
|				 NOTE: For MySQL and MySQLi databases, this setting is only used
| 				 as a backup if your server is running PHP < 5.2.3 or MySQL < 5.0.7
|				 (and in table creation queries made with DB Forge).
| 				 There is an incompatibility in PHP with mysql_real_escape_string() which
| 				 can make your site vulnerable to SQL injection if you are using a
| 				 multi-byte character set and are running versions lower than these.
| 				 Sites using Latin-1 or UTF-8 database character set and collation are unaffected.
|	['swap_pre'] A postgre table prefix that should be swapped with the dbprefix
|	['autoinit'] Whether or not to automatically initialize the database.
|	['stricton'] TRUE/FALSE - forces 'Strict Mode' connections
|							- good for ensuring strict SQL while developing
|
| The $active_group variable lets you choose which connection group to
| make active.  By postgre there is only one group (the 'postgre' group).
|
| The $active_record variables lets you determine whether or not to load
| the active record class
*/

$active_group = 'postgre';
$active_record = TRUE;




// Local Devvelopment
$db['postgre']['hostname'] = 'your_ip_or_host'; // IP server remote
$db['postgre']['username'] = 'username_db';
$db['postgre']['password'] = 'password_db';
$db['postgre']['database'] = 'nama_db';
$db['postgre']['dbdriver'] = 'postgre';
$db['postgre']['dbprefix'] = '';
$db['postgre']['pconnect'] = FALSE;
$db['postgre']['db_debug'] = (ENVIRONMENT !== 'production');
$db['postgre']['cache_on'] = FALSE;
$db['postgre']['cachedir'] = '';
$db['postgre']['char_set'] = 'utf8';
$db['postgre']['dbcollat'] = 'utf8_general_ci';
$db['postgre']['swap_pre'] = '';
$db['postgre']['encrypt'] = FALSE;
$db['postgre']['compress'] = FALSE;
$db['postgre']['stricton'] = FALSE;
$db['postgre']['failover'] = array();
$db['postgre']['save_queries'] = TRUE;

 
 
// config db uptd
//$db['sessions'] = $db['session_db'];

$db['uptd'] = $db['postgre'];

$db['rekam_medik'] = $db['postgre'];

// config db farmasi
$db['farmasi'] = $db['postgre'];

// config db penunjang
$db['penunjang'] = $db['postgre'];

// config db homecare
$db['homecare'] = $db['postgre'];
// config db gizi
$db['gizi'] = $db['postgre'];

// config db sdm
$db['sdm'] = $db['postgre'];

// config db pelayanan
$db['pelayanan'] = $db['postgre'];

// config db pembayaran
$db['pembayaran'] = $db['postgre'];

// config db keuangan
$db['keuangan'] = $db['postgre'];

// config db akuntansi
$db['akuntansi'] = $db['postgre'];

$db['emr'] = $db['postgre'];

$db['monitoring'] = $db['postgre'];
$db['db_laporan'] = $db['postgre'];

$db['maintenance'] = $db['postgre'];
$db['registrasi'] = $db['postgre'];
 
 


/* End of file database.php */
/* Location: ./application/config/database.php */