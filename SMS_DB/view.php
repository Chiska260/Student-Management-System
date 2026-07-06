<?php
	$page_title = 'View';
	include ('includes/header.html');

	require 'config/connection.php';
	error_reporting(E_ERROR | E_PARSE);
	$connection = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);
	$display_all = "SELECT * FROM student_info";
	$query = mysqli_query($connection, $display_all);

	if (isset ($_POST['searchBtn'])) {
			$search = $_POST['search'];

			$result = mysqli_query($connection,
				"SELECT * FROM student_info WHERE 
				fname = '$search' OR lname = '$search' OR idnum = '$search'
				OR program = '$search' OR yearLevel = '$search' OR 
				CONCAT(fname, ' ', lname) = '$search' OR CONCAT(yearLevel, ' ', program) = '$search'");
		}
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>View Users</title>
	<style>
		form {
			text-align: center;
			margin-top: 30px;
		}

		/* Search bar */
		input[type="text"] {
			padding: 10px 15px;
			border-radius: 20px;
			border: 1px solid #ccc;
			font-size: 14px;
			outline: none;
			transition: 0.3s ease;
		}

		/* Focus effect */
		input[type="text"]:focus {
			border-color: #1e90ff;
			box-shadow: 0 0 5px rgba(30, 144, 255, 0.4);
		}

		/* Search button */
		input[type="submit"] {
			padding: 10px 20px;
			border-radius: 20px;
			border: none;
			background-color: #1e90ff;
			color: white;
			font-size: 14px;
			font-weight: bold;
			cursor: pointer;
			transition: 0.3s ease;
		}

		/* Hover effect */
		input[type="submit"]:hover {
			background-color: #0b5ed7;
			transform: translateY(-1px);
		}

		table {
		    width: 100%;
		    border-collapse: collapse;
		    margin-top: 20px;
		    background: #ffffff;
		    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
		}

		table thead {
		    background-color: #1e90ff;
		    color: white;
		}

		table thead th {
		    padding: 12px;
		    text-align: center;
		    font-weight: bold;
		}

		table tbody td {
		    padding: 10px;
		    text-align: center;
		    border-bottom: 1px solid #ddd;
		}

		table tbody tr:nth-child(even) {
		    background-color: #f9f9f9;
		}

		table tbody tr:hover {
		    background-color: #f1faff;
		}

		a {
		    text-decoration: none;
		    color: #1e90ff;
		    font-weight: bold;
		}

		a:hover {
		    color: #0b5ed7;
		}

		.no-result {
		    text-align: center;               /* Center the message */
		    color: #ff4d4d;                   /* Red color for error */
		    font-weight: bold;                /* Make it stand out */
		    background-color: #ffe6e6;        /* Light red background */
		    padding: 10px 15px;               /* Padding inside the box */
		    border-radius: 8px;               /* Rounded edges */
		    margin: 20px auto;                /* Space around message */
		    width: fit-content;               /* Fit width to content */
		    box-shadow: 0 2px 6px rgba(0,0,0,0.1); /* Soft shadow */
		}
	</style>
</head>
<body>
	<!-- start -->
	<br><br><br>
	<div>
		<form action="view.php" method = "POST">
			<input type="text" name="search" placeholder="Type Search Here..." size ="50px">
			<input type="submit" name="searchBtn" value="search">
		</form>
	</div>
	<?php 
		if (isset ($_POST['searchBtn'])) {
			$search = $_POST['search'];

			$result = mysqli_query($connection,
				"SELECT * FROM student_info WHERE userType = '$search' or idnum = '$search' or fname = '$search' or lname = '$search' or program = '$search' or yearLevel = '$search'"
			);
			if (mysqli_num_rows($result) == 0) {
				echo '<div class="no-result">Cannot find student.</div>';
			}
		
	?>

	<table border ="1" cellpadding="5" cellspacing="0">
		<thead>
			<tr>
				<th>#</th>
				<th>IDnum</th>
				<th>User Type</th>
				<th>Full Name</th>
				<th>Year and Program</th>
				<th>Actions</th>
				<th>Edit</th>
			</tr>
		</thead>

		<?php while($row = mysqli_fetch_assoc($result)) { ?>
		<tbody>
			<tr>
				<td><?php echo $row['id']; ?></td>
				<td><?php echo $row['idnum']; ?></td>
				<td><?php echo $row['userType']; ?></td>
				<td><?php echo $row['fname'] ." ". $row['lname']; ?></td>
				<td><?php echo $row['yearLevel'] . " " . $row['program']; ?></td>
				<td><a href="delete.php?id=<?php echo $row['id']; ?>"> Delete</td>
				<td> <a href="Edit.php?id=<?php echo $row['id']; ?>">Edit</td>
			</tr>
		</tbody>
	<?php } ?>
	</table>
	<?php } else { ?>
		<table>
			<thead>
				<tr>
					<th>#</th>
					<th>IDnum</th>
					<th>User Type</th>
					<th>Full Name</th>
					<th>Year and Program</th>
					<th>Actions</th>
					<th>Edit</th>
			</thead>

			<?php 
				while($row = mysqli_fetch_array($query)){
			?>

			<tbody>
				<tr> 

					<td><?php echo $row['id']; ?></td>
					<td><?php echo $row['idnum']; ?></td>
					<td><?php echo $row['userType']; ?></td>
					<td><?php echo $row['fname'] ." ". $row['lname']; ?></td>
					<td><?php echo $row['yearLevel'] . " " . $row['program']; ?></td>
					<td><a href="delete.php?id=<?php echo $row['id']; ?>"> Delete</td>
					<td> <a href="Edit.php?id=<?php echo $row['id']; ?>">Edit</td>
				</tr>
			</tbody>
		<?php } ?>
		</table>
	<?php } ?>
	<?php include('includes/footer.html'); ?>
</body>
</html>