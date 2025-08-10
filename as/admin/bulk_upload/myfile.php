<?php  
$conn = mysqli_connect("localhost", "root", "", "excel");//database connectivity
if(isset($_POST["submit"]))
{
	
if($_FILES['file']['name'])
{
$filename = explode(".", $_FILES['file']['name']);
if($filename[1] == 'csv')
{
$handle = fopen($_FILES['file']['tmp_name'], "r");
while($data = fgetcsv($handle))//handling csv file 
{
$item1 = mysqli_real_escape_string($conn, $data[0]);  
$item2 = mysqli_real_escape_string($conn, $data[1]);
$item3 = mysqli_real_escape_string($conn, $data[2]);
$item4 = mysqli_real_escape_string($conn, $data[3]);
$item5 = mysqli_real_escape_string($conn, $data[4]);
$item6 = mysqli_real_escape_string($conn, $data[5]);
$item7 = mysqli_real_escape_string($conn, $data[6]);


//insert data from CSV file 
$query = "INSERT into flight(flight_id,arrivale,departure,Destination,source,Seats,Price) values('$item1','$item2','$item3','$item4','$item5','$item6','$item7')";
mysqli_query($conn, $query);
}
fclose($handle);
echo "File sucessfully imported";
}
}
}
?>
<!DOCTYPE html>  
<html>  
<head>  
<title>TechnoSmarter Tutorial</title>
</head> 
<body> 
<form method="post" enctype="multipart/form-data">
<label>Select CSV File:</label>
<input type="file" name="file">
<br>
<input type="submit" name="submit" value="Import">
</form>
</body>  
</html>