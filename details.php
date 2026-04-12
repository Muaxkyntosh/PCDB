<?php
require_once('pcdb.php');

if(!isset($_GET['id'])){
	header("location: error.php?err=2");
}else{
	$res=dbQuery('SELECT * FROM pc WHERE id = '.$_GET['id'].';');
	if($res->num_rows==1){
		$row=$res->fetch_assoc();
	}
	if(isset($_GET['edit'])){$edit_mode=true;}else{$edit_mode=false;}
}
?>
<html>
	<head>
		<title>PCDB - Details</title>
		<link href="style.css" rel="stylesheet" type="text/css">
	</head>
	<body>
		<header>
			<h1>PCDB</h1>
			<h2>View PC Details</h2>
		</header>
		<span>
			<a href="list.php"><button>Go Back</button></a>
			<a href="details.php?id=<?php echo $row['id']; ?>&edit"><button>Edit Information</button></a>
			<a href="details.php?id=<?php echo $row['id']; ?>"><button>Delete</button></a>
		</span>
		<table class="tableDetails">
			<tr>
				<th>ID: </th>
				<td><?php echo $row['id']; ?></td>
			</tr>
			<tr>
				<th>Serial: </th>
				<td><?php echo $row['serial']; ?></td>
			</tr>
			<tr>
				<th>Model: </th>
				<td><?php echo $row['model']; ?></td>
			</tr>
			<tr>
				<th>Model (Year): </th>
				<td><?php echo $row['modelYear']; ?></td>
			</tr>
			<tr>
				<th>System Board Memory Size: </th>
				<td><?php echo $row['ramSizeKB']; ?></td>
			</tr>
			<tr>
				<th>Power Supply Wattage: </th>
				<td><?php echo $row['psuPowerW']; ?></td>
			</tr>
			<tr>
				<th>Power Supply: </th>
				<td><?php echo $row['psuBrand'].' '.$row['psuPowerW'].' W'; ?></td>
			</tr>
			<tr>
				<th>FDD1: </th>
				<td><?php echo $row['fdd1Brand'].' '.$row['fdd1SizeKB'].' KB'; ?></td>
			</tr>
			<tr>
				<th>FDD2: </th>
				<td><?php echo $row['fdd2Brand'].' '.$row['fdd2SizeKB'].' KB'; ?></td>
			</tr>
			<tr>
				<th>HDD1: </th>
				<td><?php echo $row['hdd1Brand'].' '.$row['hdd1SizeMB'].' MB'; ?></td>
			</tr>
						<tr>
				<th>HDD2: </th>
				<td><?php echo $row['hdd2Brand'].' '.$row['hdd2SizeMB'].' MB'; ?></td>
			</tr>
			<tr>
				<th>Slot 1: </th>
				<td><?php echo $row['slot1']; ?></td>
			</tr>
			<tr>
				<th>Slot 2: </th>
				<td><?php echo $row['slot2']; ?></td>
			</tr>
			<tr>
				<th>Slot 3: </th>
				<td><?php echo $row['slot3']; ?></td>
			</tr>
			<tr>
				<th>Slot 4: </th>
				<td><?php echo $row['slot4']; ?></td>
			</tr>
			<tr>
				<th>Slot 5: </th>
				<td><?php echo $row['slot5']; ?></td>
			</tr>
			<tr>
				<th>Slot 6: </th>
				<td><?php echo $row['slot6']; ?></td>
			</tr>
			<tr>
				<th>Slot 7: </th>
				<td><?php echo $row['slot7']; ?></td>
			</tr>
			<tr>
				<th>Slot 8: </th>
				<td><?php echo $row['slot8']; ?></td>
			</tr>
		</table>
	</body>
</html>