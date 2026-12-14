<!DOCTYPE html>
<html>
<head>
	<style>
		input[type=text] , input[type=email]{
			width: 100%;
			padding: 5px;
			margin-bottom: 2px;
			box-sizing: border-box;
		}
		input[type=text]:hover{
			width: 100%;
			padding: 7px;
			margin-bottom: 2px;
			box-sizing: border-box;
		}
		input[type=submit]{
			width: 100%;
			padding: 5px;
			background: black;
			color: white;
		}
		input[type=submit]:hover{
			width: 100%;
			padding: 7px;
			background: orange;
			color: white;
		}
	</style>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Student Resistration System</title>
</head>
<body>
<fieldset>
	<legend>Student Registration System</legend>
	<form method="post" action="process.php">
		<label for="sid">Student ID</label>
		<input type="text" name="sid" id="sid" placeholder="Enter your ID..." title="Enter your id">
		<label for="sfname">Student FirstName</label>
		<input type="text" name="sfname" id="sfname" placeholder="Enter your FirstName ..." title="Enter your FirstName ...">
		<label for="slname">Student LastName</label>
		<input type="text" name="slname" id="slname" placeholder="Enter your LastName ...">
		<label for="semail">Student Email</label>
		<input type="email" name="semail" id="semail" placeholder="Enter your Email" >
		<label>Student Gender</label>
		<br>
		<label for="smale">Male</label>
		<input type="radio" name="gender" id="smale" value="Male">
		<label for="sfemale">Female</label>
		<input type="radio" name="gender" id="sfemale" value="Female">
		<input type="submit" name="submit" value="Resiter">
	</form>
</fieldset>
</body>
</html>