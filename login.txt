<?php
session_start();
include("connectionInclude.php");

//check if form is submitted and fields are set
if (
    isset($_POST['submit']) &&
    isset($_POST['user_name']) &&
    isset($_POST['password']) &&
    (!isset($_SESSION['logged_in']))
) {
	//get data from users table
    $select_query = "SELECT userid, username, password, first_name, last_name, access_level  FROM a5_users";
    $select_result = $mysqli->query($select_query);
    if ($mysqli->error) {
        print "Select query error!  Message: " . $mysqli->error;
    }
    while ($row = $select_result->fetch_object()) {
        if ((($_POST['user_name']) == ($row->username)) && (md5($_POST['password']) == ($row->password))) { //check if user input = a record in the database
            $_SESSION['logged_in'] = true;
            $_SESSION['logged_in_user'] = $row->username;
            $_SESSION['logged_in_user_id'] = $row->userid;
            $_SESSION['logged_in_user_user_access'] = $row->access_level;
				$_SESSION['logged_in_user_fullname'] = $row->first_name . " " . $row->last_name;

            //go to admin after successful login
            header("Location: admin.php");
            exit();
        } else {
            print "Incorrect username or password";
		  }
    }
}

//go to admin if youre already logged in
if (isset($_SESSION['logged_in'])) {
    header("Location: admin.php");
    exit();
}
?>
<!DOCTYPE html>
<html>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>Assignment 04 Login</title>
	 <link rel="stylesheet" href="css/styles.css">
</head>

<body>
    <form method="post" action="">
        <label for="user_name">Username</label>
        <input name="user_name" id="user_name" type="text" /><br />
        <label for="password">Password</label>
        <input name="password" id="password" type="password" /><br />
        <input name="submit" id="submit" type="submit" value="Login" />
    </form>
	 <a href="logout.php">log out</a>
</body>

</html>
<?php $mysqli->close(); ?>