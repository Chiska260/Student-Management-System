<?php 
	require_once 'config/connection.php';

	$id = $_GET['id'];
    $query = "SELECT * FROM student_info WHERE id ='$id'";
    $sql = mysqli_query($connection, $query);

	if(isset($_POST['updateForm'])){
        $userType= $_POST['userType'];
        $idnum= $_POST['idnum'];
        $fname= $_POST['fname'];
        $lname= $_POST['lname'];
        $program= $_POST['program'];
        $yearLevel= $_POST['yearLevel'];
 
        $updateQuery = "UPDATE student_info SET 
        userType = '$userType', idnum= '$idnum',
        fname = '$fname', lname='$lname', program='$program', yearLevel = '$yearLevel'
        WHERE idnum = '$idnum'";
 		
 		if (mysqli_query($connection, $updateQuery)) {
 			 	header('Location: view.php');
 			 	exit();
 		} else{
 			echo "<div class='error-msg'>Failed to update student. Please try again.</div>";
 		}
        
	}
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Edit</title>
</head>
<style>
	body {
	    font-family: Arial, Helvetica, sans-serif;
	    background-color: #f4f6f9;
	    padding: 20px;
	}

	/* Center the form */
	form {
	    max-width: 400px;
	    margin: 50px auto;
	    background-color: #ffffff;
	    padding: 25px;
	    border-radius: 12px;
	    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
	}

	/* Input fields */
	input[type="text"] {
	    width: 90%;
	    padding: 12px 15px;
	    margin-bottom: 15px;
	    border-radius: 25px;
	    border: 1px solid #ccc;
	    font-size: 14px;
	    outline: none;
	    transition: 0.3s ease;
	}

	/* Input focus effect */
	input[type="text"]:focus {
	    border-color: #1e90ff;
	    box-shadow: 0 0 6px rgba(30,144,255,0.3);
	}

	/* Submit button */
	input[type="submit"] {
	    display: block;
	    width: 50%;
	    margin: 20px auto 0 auto;
	    padding: 12px 0;
	    border-radius: 25px;
	    border: none;
	    background-color: #1e90ff;
	    color: white;
	    font-weight: bold;
	    font-size: 16px;
	    cursor: pointer;
	    transition: 0.3s ease;
	}

	/* Button hover */
	input[type="submit"]:hover {
	    background-color: #0b5ed7;
	    transform: translateY(-2px);
	    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
	}

	.error-msg {
            background-color: #ffe6e6;
            color: #cc0000;
            padding: 10px;
            border-radius: 8px;
            text-align: center;
            margin-bottom: 15px;
        }
</style>
<body>

	<form action="edit.php?id=<?php echo $id; ?>" method="POST">
		<?php while ($row = mysqli_fetch_array($sql)) { ?>
			<input type = "text" name ="id" placeholder = "ID" value="<?php echo $row ['id'];?>" readonly><br></br>
			<input type = "text" name ="userType" placeholder = "USER TYPE" value="<?php echo $row ['userType'];?>"><br></br>
			<input type = "text" name ="idnum" placeholder = "IDNUM" value="<?php echo $row ['idnum'];?>"><br></br>
			<input type = "text" name ="fname" placeholder = "FIRST NAME" value="<?php echo $row ['fname'];?>"><br></br>
			<input type = "text" name ="lname" placeholder = "LAST NAME" value="<?php echo $row ['lname'];?>"><br></br>
			<input type = "text" name ="program" placeholder = "PROGRAM" value="<?php echo $row ['program'];?>"><br></br>
			<input type = "text" name ="yearLevel" placeholder = "YEAR LEVEL" value="<?php echo $row ['yearLevel'];?>"><br></br>

			<input type="submit" name="updateForm" value="Update"><br><br>
		<?php } ?>
	</form>

</body>
</html>