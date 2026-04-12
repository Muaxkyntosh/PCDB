<?php
require_once('pcdb.php');
if(isset($_GET['id'])){
	$sql='DELETE FROM pc WHERE id = '.$_GET['id'].';';
	dbQuery($sql);
	header('location: list.php');
}
?>