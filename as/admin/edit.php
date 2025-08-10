<?php
include('crud.php');
if(!isset($_SESSION['IS_LOGIN']))
{
    header('location:login1.php');
    die();
}
$id=mysqli_real_escape_string($conn,$_GET['id']);
if(isset($_POST['submit']))
{
    $Name=mysqli_real_escape_string($conn,$_POST['Name']);
    $Field=mysqli_real_escape_string($conn,$_POST['Field']);
    $Semester=mysqli_real_escape_string($conn,$_POST['Semester']);
    $Division=mysqli_real_escape_string($conn,$_POST['Division']);
    $Address=mysqli_real_escape_string($conn,$_POST['Address']);
    $DOB=mysqli_real_escape_string($conn,$_POST['DOB']);
    $Mobile_No=mysqli_real_escape_string($conn,$_POST['Mobile_No']);
    $Email=mysqli_real_escape_string($conn,$_POST['Email']);
    $Attendence=mysqli_real_escape_string($conn,$_POST['Attendence']);
    
    mysqli_query($conn,"update student set Name='$Name',Field='$Field',Semester='$Semester',Division='$Division',Address='$Address',DOB='$DOB',Mobile_No='$Mobile_No',Email='$Email',Attendence='$Attendence' where Id='$id'");
    header('location:index1.php');
    die();
}
$res=mysqli_query($conn,"select * from student where Id='$id'");
if(mysqli_num_rows($res)==0)
{
    header('location:index1.php');
    die();
}
$row=mysqli_fetch_assoc($res);
$Name=$row['Name'];
$Field=$row['Field'];
$Semester=$row['Semester'];
$Division=$row['Division'];
$Address=$row['Address'];
$DOB=$row['DOB'];
$Mobile_No=$row['Mobile_No'];
$Email=$row['Email'];
$Attendence=$row['Attendence'];
?>
<br><a href="logout1.php">Logout</a><br>
<form method="post">
    <table>
        <tr>
            <td>Name</td>
            <td><input type="text" name="Name" value="<?php echo $Name?>"></td>
        </tr>
        <tr>
            <td>Field</td>
            <td><input type="text" name="Field" value="<?php echo $Field?>"></td>
        </tr>
        <tr>
            <td>Semester</td>
            <td><input type="number" name="Semester" value="<?php echo $Semester?>"></td>
        </tr>
        <tr>
            <td>Division</td>
            <td><input type="text" name="Division" value="<?php echo $Division?>"></td>
        </tr>
        <tr>
            <td>Address</td>
            <td><input type="text" name="Address" value="<?php echo $Address?>"></td>
        </tr>
        <tr>
            <td>DOB</td>
            <td><input type="date" name="DOB" value="<?php echo $DOB?>"></td>
        </tr>
        <tr>
            <td>Mobile_No</td>
            <td><input type="number" name="Mobile_No" value="<?php echo $Mobile_No?>"></td>
        </tr>
        <tr>
            <td>Email</td>
            <td><input type="email" name="Email" value="<?php echo $Email?>"></td>
        </tr>
        <tr>
            <td>Attendance</td>
            <td><input type="text" name="Attandence" value="<?php echo $Attendence?>"></td>
        </tr>
        
        <tr>
            <td></td>
            <td><input type="submit" name="submit"></td>
</tr>
</table>
</form>