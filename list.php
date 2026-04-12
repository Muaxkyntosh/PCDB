<?php
require_once('pcdb.php');

$sql = 'SELECT * FROM pc ORDER BY modelYear;';
$res = dbQuery($sql);
?>

<html>
	<head>
		<title>PCDB - List</title>
		<link href="style.css" rel="stylesheet" type="text/css">
	</head>
	<body>
		<header>
			<h1>PCDB</h1>
			<h2>List all PCs</h2>
		</header>
		<?php
			if($res->num_rows>0) {
				echo '<table>';
				echo '<tr><th>Serial</th><th>Model</th><th>Model<br>(Year)</th><th>System Board<br>Memory Size</th><th>Power Supply<br>Wattage</th><th>Graphics</th><th>FDD1<br>Capacity</th><th>FDD2<br>Capacity</th><th>HDD1<br>Capacity</th><th>HDD2<br>Capacity</th><th>Actions</th></tr>';
				while($row=$res->fetch_assoc()){
					echo '<tr>';
					echo '<td>'.$row['serial'].'</td>';
					echo '<td>'.$row['model'].'</td>';
					echo '<td>'.$row['modelYear'].'</td>';
					echo '<td>'.$row['ramSizeKB'].' KB</td>';
					echo '<td>'.$row['psuPowerW'].' W</td>';
					echo '<td>'.$row['gpuType'].'</td>';
					echo '<td>'.$row['fdd1SizeKB'].' KB</td>';
					echo '<td>'.$row['fdd2SizeKB'].' KB</td>';
					echo '<td>'.$row['hdd1SizeMB'].' MB</td>';
					echo '<td>'.$row['hdd2SizeMB'].' MB</td>';
					echo '<td><a href="details.php?id='.$row['id'].'"><button>View</button></a></td>';
					echo '</tr>'; 
				}
				echo '</table>';
			}else{
				echo '<b class="bWarn">No items found!</b>';
			}
		?>
	</body>
</html>