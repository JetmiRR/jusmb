<?php
$TmpSuperTitle = "JUS-MB";
$TmpTitle = "ADMIN - JUS-MB";
$TmpUrl = "http://www.jus-mb.com";
$TmpAdminSession = "JUS-MB";
//$TmpUploadFolder = "/home/svedok/uploads/";
$TmpUploadFolder = $_SERVER['DOCUMENT_ROOT']."/uploads/";




$TextErrorLogin = "Wrong Username or Password!";


$TextUser = "USER";
$TextEncoder = "CYRILLIC ENCODER";
$TextLogoff = "LOG-OFF";
$TextMedium3 = "Developed by MEDIUM3";

//$FTPUSER = "svedok";
//$FTPPASSWORD = "5?#)b;V6)`$!tjB4";

//==========================================================================================================
//mysqli_connect(host,username,password,dbname,port,socket); 

//host 	    Optional. Specifies a host name or an IP address
//username 	Optional. Specifies the MySQL username
//password 	Optional. Specifies the MySQL password
//dbname 	Optional. Specifies the default database to be used
//port 	    Optional. Specifies the port number to attempt to connect to the MySQL server
//socket 	Optional. Specifies the socket or named pipe to be used
	$TmpMyAdmin = "http://jus-mb/admindb";
	//define("host", "localhost");
	define("host", "usermysql4.t.mk");
	define("username", "saraj");
	define("password", "juSarajMB2016");
	define("dbname", "jusmb");
	define("port", "3306");

$con=mysqli_connect(host,username,password,dbname,port);


// Proverka za konekcija so DB
//==========================================================================================================
if (mysqli_connect_errno()) {echo "Failed to connect to MySQL: " . mysqli_connect_error();}

$con->query( "SET NAMES 'utf8'");


?>