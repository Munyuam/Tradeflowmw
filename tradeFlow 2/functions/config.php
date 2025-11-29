<?php
	error_reporting(0);
	//date_default_timezone_set("Africa/Blantyre");
	date_default_timezone_set('Africa/Blantyre');
	//-----
	$dbhost  = "localhost"; // Hostname
	$dbuname = "root"; // Username
	$dbpass  = "";	// Password
	$dbname  = "dbusers";	// Database name
	//-----
	$outage = "The server is temporaliry down for maintenance<br>\n";
	//-----
	try{ // PDO Try to connect to the database
		$dbo = new PDO("mysql:host=$dbhost;dbname=$dbname;charset=utf8mb4",
			$dbuname,$dbpass,
			array(PDO::ATTR_PERSISTENT => true)
		);
	} catch(PDOException $ex) {
		trigger_error('Database connection failed: '.$ex->getMessage(), E_USER_ERROR);
		exit("$outage: " . $ex->getMessage());
	}

	//echo "we in the config";
?>
