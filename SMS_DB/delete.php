<?php
	require 'config/connection.php';


	$id = $_GET['id'];

	$sql = "DELETE FROM Student_Info WHERE id = '$id'";
	$result = mysqli_query($connection, $sql);

	if ($result == TRUE) {
		header('location: view.php');
		exit();
	}
?>