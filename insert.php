<html>
	<head>
	<title>Rekod Peralatan</title>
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
	<center>
	<h2>Borang Menambah Rekod Peralatan </h2>
	
	<table border=0 cellpadding=5 cellspacing=1 bgcolor=white style="padding:20px;border-top:1px solid black; border-left:2px solid black; border-right:2px solid black; border-bottom:1px solid black; border-radius:10px">
	
	<form action="" method="post">
	
	<tr>
		<td>Id Alat</td><td>:</td><td> <input type="text" name="id_alat" required><br><br></td>
	</tr>
	<tr>
		<td>Nama Alat</td><td>:</td><td> <input type="text" name="nama_alat" required><br><br></td>
	</tr>
	<tr>
		<td>Lokasi</td><td>:</td><td> <select type="text" name="lokasi" required>
		<option value="Rak 1">Rak 1</option>
    	<option value="Rak 2">Rak 2</option>
    	<option value="Rak 3">Rak 3</option>
  		</select><br><br></td>
	</tr>
	
	<tr>
		<td>Catatan</td><td>:</td><td> <select type="text" name="catatan" required>
		<option value="Baik">Baik</option>
    	<option value="Selenggara">Selenggara</option>
    	<option value="Rosak">Rosak</option>
  		</select><br><br></td>


	</tr>
	<tr>
		<td colspan=3><center><input type="Submit" name="hantar" value="Hantar"><br></td>
	</tr>

	</form>
	</tr>
	</table>
	</body>

<!--memproses input yang dimasukkan ke dalam db-->
<?php
	include('connection.php');
	if (isset($_POST['hantar'])){
	//lengkapkan kod aturcara ini
       $id_alat=$_POST['id_alat'];
       $nama_alat=$_POST['nama_alat'];
       $lokasi=$_POST['lokasi'];
       $catatan=$_POST['catatan'];
       $query="INSERT INTO alat VALUES('$id_alat','$nama_alat','$lokasi','$catatan')";


    if(mysqli_query($connect,$query))
    header('Location:dashboard.php');

	}
?>
</html>
