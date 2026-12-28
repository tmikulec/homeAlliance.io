<?php
	$hostname = "sql207.infinityfree.com";
	$username = "if0_43797878";
	$database = "if0_43797878_homeAllianceAccounts";
	$password = "InfinFreeH0Me";

	$db = mysqli_connect($hostname, $username, $password, $database);

	if($db){
		echo "<p>Connected Successfully!</p>";
	}
	else{
		echo "<p>Unable to connect.</p>";
	}
	
?>
