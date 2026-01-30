<!--membuat sambungan ke db-->
<?php
	include('connection.php');
?>

<html>
	<head>
	<title>Senarai Peralatan Sukan</title>
	</head>
	<style>
	h2 {
		text-align: center;
		padding-top: 20px;
	}
	body {
		background-color: #f97fff;
	}
	</style>
   

	<body>
	<h2>REKOD PERALATAN SUKAN</h2>
	<center>
	<table border=1 cellpadding=5 cellspacing=0 bgcolor=white>
		<tr>
		<th>ID ALAT</th>
		<th>NAMA PERALATAN</th>
		<th>LOKASI</th>
		<th>CATATAN</th>
		<th>PADAM</th>
		
		</tr>
	  
		<!--memaparkan rekod alat-->
		<?php

	    
		$papar=mysqli_query($connect, "SELECT * FROM alat");
		while($row=mysqli_fetch_array($papar)){
			
		echo "
		<tr>
			<td>".$row['id_alat']."</td>
			<td>".$row['nama_alat']."</td>
			<td>".$row['lokasi']."</td>
			<td>".$row['catatan']."</td>
			<td>","<a  href=\"delete.php?id_alat=".$row['id_alat']. "\" Onclick=\"return confirm('Rekod ini akan dihapuskan')\">Padam</td>
				
		</tr>
		";
		
		}
		?>		  
	</table>
	<p><a href="insert.php"><button name='tambah'type="submit">&#43; TAMBAH ALAT</button></a></p>
	
	</center>
	</body>
</html>