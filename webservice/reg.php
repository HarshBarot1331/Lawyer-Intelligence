<?php
 
/*
 * Following code will create a new product row
 * All product details are read from HTTP Post Request
 */
 
// array for JSON response
$response = array();
 
// check for required fields


//if (isset($_POST['UserName'])) && (isset($_POST['lastname'])) && (isset($_POST['Password'])) 
// {
 
 
    // include db connect class
    //require_once __DIR__ . '/db_connect.php';
 
    // connecting to db
    //$db = new DB_CONNECT();
 
 mysql_connect('localhost','root','');
 mysql_select_db('lawyer_android_db');
 
 
    $UserName = $_REQUEST['UserName'];
    $Password = $_REQUEST['Password'];
    $Name = $_REQUEST['Name'];

 
 
 
    // mysql inserting a new row
    $result ="insert into customer(UserName,Password,Name)values('$UserName','$Password','$Name')";
	
	$r1=mysql_query($result);
 
    // check if row inserted or not
    if ($r1) {
        // successfully inserted into database
        $response["success"] = 1;
        $response["message"] = "Record successfully Inserted.";
 
        // echoing JSON response
        echo json_encode($response);
    } else {
        // failed to insert row
        $response["success"] = 0;
        $response["message"] = "Oops! An error occurred.";
 
        // echoing JSON response
        echo json_encode($response);
    }
// }
/* else
  {
    // required field is missing
    $response["success"] = 0;
    $response["message"] = "Required field(s) is missing";
 
    // echoing JSON response
    echo json_encode($response);
} */
?>