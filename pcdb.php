<?php

function dbQuery($sql) {
	$db_address='127.0.0.1';
	$db_name='pcdb';
	$db_user='pcdb';
	$db_pass='pcdb';
	$conn = new mysqli($db_address,$db_user,$db_pass,$db_name);
	if($conn->connect_error) {
		header("location: error.php?err=1");
	}else{
		$res = $conn->query($sql);
		$conn->close();
		return $res;
	}
}

?>