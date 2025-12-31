<?php

//https://www.google.com/settings/security/lesssecureapps
// on

if(  isset($_REQUEST['btnSend']) )
{

$To = $_REQUEST['txtTo'];
$Subject = $_REQUEST['txtSubject'];

$Body = $_REQUEST['txtBody'];



include "classes/class.phpmailer.php"; // include the class name



$mail = new PHPMailer(); // create a new object

$mail->IsSMTP(); // enable SMTP
$mail->SMTPDebug = 1; // debugging: 1 = errors and messages, 2 = messages only
$mail->SMTPAuth = true; // authentication enabled
$mail->SMTPSecure = 'ssl'; // secure transfer enabled REQUIRED for GMail
//$mail->Host = "smtp.gmail.com";
$mail->Host ="smtp.gmail.com:465";

$mail->Port = 465; // or 587
$mail->IsHTML(true);
$mail->Username = "mihirpatel2211@gmail.com"; //enter your gmail username
$mail->Password = "9558615340";               //enter your gmail password
$mail->SetFrom("mihirpatel2211@gmail.com");   //enter again your gmail username.
$mail->Subject = $Subject ;
$mail->Body = $Body;
$mail->AddAddress( $To );
 if(!$mail->Send()){
	echo "Mailer Error: " . $mail->ErrorInfo;
}
else{
	echo "Message has been sent";
}


}

?>






<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
</head>

<body>

<form method="post" id="form1">


<table width="200" border="1">
  <tr>
    <td>To:</td>
    <td> <input type="text" name="txtTo" />   </td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>Subject:</td>
    <td> <input type="text" name="txtSubject" />  </td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>Body:</td>
    <td> <input type="text" name="txtBody" />  </td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td><input type="submit" name="btnSend" value="Send"  /></td>
    <td>&nbsp;</td>
  </tr>
</table>

</form>



</body>
</html>



