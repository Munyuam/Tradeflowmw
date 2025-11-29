<?php
//----------------------------------------------------------------------
	function directURL($fullPath, $searchTerm) {
		$parts = explode($searchTerm, $fullPath);
		if (count($parts) > 1) {
			// Concatenate the search term with the second part and remove leading slash if any
			$relativePath = trim($parts[1]);
			return $searchTerm . '/' . $relativePath;
		} else {
			// Search term not found in path
			return false;
		}
	}
	//-------
	function pdoQuery($sql){
		global $dbo;
		if(!is_array($sql)){
			//return "ERROR: The parameter sqls is not an array!";
			$sqls = array();
			$sqls[] = $sql;
		}else{
			$sqls = $sql;
		}
		$done = 0;
		try{
			$dbo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
			$dbo->beginTransaction();
			foreach($sqls as $x => $sql){
				$stmt = $dbo->prepare($sql);
				$stmt->execute();
				$done += $stmt->rowCount();
			}
			$dbo->commit();
			//$done = $stmt->rowCount(); //"Data saved successfully";
		}catch (Exception $e) {
			$dbo->rollBack();
			//trigger_error("Error: ".$e->getMessage(), E_USER_ERROR);
			$done = "ERROR: ". $e->getMessage()."\n";
		}
		return $done;
	} 
	//-------
	function pdoSelectCols($sql): array {							// for cell data
		global $dbo;							// $sql=SELECT cell FROM table $where
		$r=0; $out=array();						// LIMIT 0,1
		if($dbo->query($sql)) {
		foreach ($dbo->query ($sql) as $myrow) {// Table of results
			$out[$r] = $myrow;              	// $out[0]['fname'], $out[0]['sname']
			$r++;                           	// $out[1]['fname'], $out[1]['sname']
		}                                       // $out[2]['fname'], $out[2]['sname']
		}
		return $out;
	}
	//------
	function myResult($sql){
		global $dbo;
		$info = "";
		$stmt = $dbo->prepare($sql);
		$stmt->execute();
		$myrow = $stmt->fetch();
		if(is_array($myrow)){
			if(!empty(array_filter($myrow))){   // Clean off the null parameters
				$info = $myrow[0];
			}
		}
		return $info;	
	}
	function pdoLastInsertId() {
		global $dbo; // Assuming $dbo is your PDO connection object
	
		try {
			$lastInsertId = $dbo->lastInsertId();
			return $lastInsertId;
		} catch (PDOException $e) {
			return "ERROR: " . $e->getMessage();
		}
	}
	//-----------------------------------------------------New DateTime function
	function DaysAgo($ago) {
    $date = new DateTime(); // Automatically sets to current date and time
    $date->modify("-$ago days"); // Subtract the specified number of days
    return $date->format('Y-m-d'); // Return the date in 'Y-m-d' format
	}

	
//echo "we in the readmydb";
?>