<?PHP include ('connection.php');
//lengkapkan aturcara ini
$id_alat=$_GET['id_alat'];
$query="DELETE FROM alat WHERE id_alat='$id_alat'";
$hantar=mysqli_query($connect,$query);
header("location:dashboard.php");

?>




