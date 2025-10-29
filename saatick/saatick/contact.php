<?php

$name=$_POST['name'];

$email=$_POST['email'];

$phone=$_POST['phone'];

$message=$_POST['message'];


if(isset($_POST['submit']))

{



$to     = "sanjeev@saatick.com";

$headers = "From:".$email."\r\n"; 
$headers.= "MIME-Version: 1.0\r\n"; 
$headers.= "Content-Type: text/html; charset=ISO-8859-1\r\n"; 
$headers.= "X-Priority: 1\r\n";

$li=$_SERVER['HTTP_REFERER'];
$li="<a href='".$li."'>Visit this page</a>";
$th="thanks  for contact us";

$mailbody.=

"Name	:	$name<br>

E-mail	:	$email<br>

Phone No.	:	$phone<br>

Message	:	$message<br>";


$subject="Saatick Pvt. Ltd.";
$message=$mailbody."\n".$li;

mail($to,$subject,$message,$headers);

$message = "Form Submit Successfully";

echo "<script type='text/javascript'>alert('$message');</script>";

echo '<META HTTP-EQUIV="Refresh" CONTENT="0; URL=index.html">';



}

?>
