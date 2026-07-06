<?php
	require 'config/constants.php';

	$connection = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);

	if (!$connection) {
		die("Could not connect " . $connection -> error_log);
	}
?>