<html>
	<head>
		<title>PCDB - Error</title>
	</head>
	<body>
		<header>
			<h1>PCDB</h1>
			<h2>Error</h2>
		</header>
		<b>An error has occured!</b><br>
		<?php
			if(isset($_GET['err'])) {
				echo '<b>Code: '.$_GET['err'].'</b><br><b>Details:';
				switch ($_GET['err']) {
					case(1):{
						echo 'Database Connection failed!</b>';
						break;
					}
					case(2):{
						echo 'No item selected!';
						break;
					}
					default:{
							echo 'No further information available</b>';
						break;
					}
				}
			}else{
				echo '<b>No error code supplied</b>';
			}
		?>
	</body>
</html>
<?php?>