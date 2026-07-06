<?php
	$page_title = 'Register';
	include('includes/header.html');
	require 'config/connection.php';
	error_reporting(E_ERROR | E_PARSE);
	$connection = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);

	//SQL statements
	$display_all = "SELECT * FROM student_info";
	$display_specific = "SELECT fname, lname FROM student_info";
	$display_distinct = "SELECT DISTINCT program FROM student_info";
	$comp_equal = "SELECT * FROM student_info WHERE program = 'BS Computer Science'";
	$comp_notequal = "SELECT * FROM student_info WHERE program <> 'BS Computer Science'";
	$comp_compound_and = "SELECT * FROM student_info WHERE
		program <> 'BS Computer Science' AND lname = 'Stark'";
	$comp_compound_or = "SELECT * FROM student_info WHERE
		program <> 'BS Computer Science' OR lname = 'Stark'";
	$comp_compound_or_order = "SELECT * FROM student_info WHERE
		program <> 'BS Computer Science' OR lname = 'Stark' ORDER BY idnum DESC";
	$count_all = "SELECT count(idnum) FROM student_info";
	$avg_all = "SELECT AVG(yearLevel) FROM student_info";
	$sum_all = "SELECT SUM(yearLevel) FROM student_info";
	$min_all = "SELECT MIN(idnum) FROM student_info";
	$max_all = "SELECT MAX(idnum) FROM student_info";

	$errors = array();

	if (isset($_POST['submitForm'])) {
		$id = $_POST['id'];
		$userType = $_POST['userType'];
		$idnum = $_POST['idnum'];
		$fname = $_POST['fname'];
		$lname = $_POST['lname'];
		$program = $_POST['program'];
		$yearLevel = $_POST['yearLevel'];

		//validation
		

		if (empty($userType)) {
			$errors['userType'] = "Empty User Type";
		}
		if (empty($idnum)) {
			$errors['idnum'] = "Empty ID Number";
		}
		if (empty($fname)) {
			$errors['fname'] = "Empty First Name";
		}
		if (empty($lname)) {
			$errors['lname'] = "Empty Last Name";
		}
		if (empty($program)) {
			$errors['program'] = "Empty Program";
		}
		if (empty($yearLevel)) {
			$errors['yearLevel'] = "Empty Year Level";
		}
			
	
	if (count($errors) == 0) {
			$insertQuery = "INSERT INTO student_info (id, userType, idnum, fname, lname, program, yearLevel) VALUES (?, ?, ?, ?, ?, ?, ?)";

			$stmt = $connection->prepare($insertQuery );
			$stmt->bind_param('isssssi' , $id, $userType, $idnum, $fname, $lname, $program, $yearLevel);

			if ($stmt->execute()) {
				$success = true;

			}
			else {
				$errors['db_error'] = "Database error: failed to register";
			}
		}

	}
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
	<style>
		body {
			background-color: #f4f6f9;
			font-family: Arial, Helvetica, sans-serif;
		}

		/* Center the form */
		form {
			width: 350px;
			margin: 50px auto;
			background: #ffffff;
			padding: 25px;
			border-radius: 10px;
			box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
		}

		/* Error list */
		ul {
			background: #ffe6e6;
			border: 1px solid #ff9999;
			padding: 10px 15px;
			border-radius: 5px;
			margin-bottom: 15px;
		}

		ul li {
			color: #cc0000;
			font-size: 14px;
		}

		/* Input fields */
		input[type="text"] {
			width: 100%;
			padding: 10px 12px;
			margin-bottom: 12px;
			border-radius: 6px;
			border: 1px solid #ccc;
			font-size: 14px;
			outline: none;
			transition: 0.3s;
		}

		input[type="text"]:focus {
			border-color: #1e90ff;
			box-shadow: 0 0 5px rgba(30, 144, 255, 0.3);
		}
		input[type="submit"] {
		    display: block;                 
		    margin: 20px auto;              
		    background-color: #1e90ff;      
		    color: white;                   
		    font-weight: bold;              
		    padding: 12px 25px;              
		    border: none;                   
		    border-radius: 25px;            
		    cursor: pointer;                 
		    font-size: 16px;                 
		    transition: 0.3s ease;           
		}

		input[type="submit"]:hover {
		    background-color: #0b5ed7;      
		    transform: translateY(-2px);     
		    box-shadow: 0 4px 10px rgba(0,0,0,0.2); 
		}
		ul.error-msg {
			list-style: none;
		    background-color: #ffe6e6;   /* light red background */
		    color: #cc0000;              /* red text */
		    padding: 12px 15px;          /* space inside the box */
		    border-radius: 8px;          /* rounded corners */
		    text-align: center;          /* center the text */
		    margin-bottom: 15px;         /* space below the message */
		    font-weight: bold;
		    box-shadow: 0 2px 6px rgba(0,0,0,0.1); /* subtle shadow */
		}
		.input-error {
	    background-color: #ffe6e6; /* light red background */
	    border: 1px solid #cc0000; /* red border */
		}
		.successful-msg {
	    background-color: #e6ffed;   /* light green background */
	    color: #1e7e34;              /* green text */
	    padding: 12px 15px;
	    border-radius: 6px;
	    text-align: center;
	    margin: 15px auto;
	    width: fit-content;          /* fits the text nicely */
	    font-weight: bold;
	}
	</style>
</head>
<body>
	<form action="register.php" method="POST">
		<?php if ($success): ?>
		    <div class="successful-msg">Successfully Registered</div>
		<?php endif; ?>

		<?php if (!empty($errors)): ?>
			<ul class="error-msg">
				<?php foreach ($errors as $error): ?>
					<li><?php echo $error; ?></li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>

		<input type="text" name="id" placeholder="ID"> <br></br>
		<input type="text" name="userType" placeholder="USER TYPE"> <br></br>
		<input type="text" name="idnum" placeholder="IDNUM"> <br></br>
		<input type="text" name="fname" placeholder="FIRST NAME"> <br></br>
		<input type="text" name="lname" placeholder="LAST NAME"> <br></br>
		<input type="text" name="program" placeholder="PROGRAM"> <br></br>
		<input type="text" name="yearLevel" placeholder="YEAR LEVEL"> <br></br>

		<input type="submit" name="submitForm" value="SUBMIT"><br></br>
	</form>
	<?php include ('includes/footer.html'); ?>
</body>
</html>