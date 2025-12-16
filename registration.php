<?php 
if(isset($_POST["Submit"])){
	echo '<a href="index.html">Go Back</a><br>';
	$Name=$_POST["fullname"];
	$Pattern_Name="/^[A-Za-z\s]+$/";

	$Email=$_POST["email"];
	$Pattern_Email="/^[A-Za-z\d]+@[A-Za-z]+\.[A-Za-z]{2,4}$/";

	$Password=$_POST["user_password"];
	$Pattern_Password="/^(?=.*[%$@!*&^])(?=.*[A-Z])(?=.*[\d]).{6,12}$/";

	$Confirm_Password=$_POST["confirm_user_password"];

	function Check($pattern,$subject){
		if(preg_match($pattern,$subject)){
			return true;
		}else{
			return false;
		}
	}
	if(!Check($Pattern_Name,$Name)){
		echo "Invalid Name<br>";
	}
	
	if(!Check($Pattern_Email,$Email)){
		echo "Invalid Email<br>";
	}

	if(!Check($Pattern_Password,$Password)){
		echo "Invalid password<br>";
	}

	if($Password!==$Confirm_Password){
		echo "mismatched passwords<br>";
	}
	
	$file="users.json";
	if(!file_exists($file)){
		file_put_contents($file, json_encode([],JSON_PRETTY_PRINT));
		echo "users.json file created<br>";
	}
	if(Check($Pattern_Name,$Name) && Check($Pattern_Email,$Email) && Check($Pattern_Password,$Password) && ($Password===$Confirm_Password)){
		$users=json_decode((file_get_contents($file)),true);
		$users[]=[
			"name"=>$Name,
			"email"=>$Email,
			"hashed_password"=>password_hash($Password, PASSWORD_DEFAULT)
		];

		file_put_contents($file,json_encode($users,JSON_PRETTY_PRINT));
		echo '<div>Registration successful! Welcome, ' . htmlspecialchars($Name) . '.</div>';
			

	}else{
		echo "Unable to Register";
	}
	


	
}

?>