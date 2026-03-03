<?php

	$to = "wpoceanmarketing@gmail.com"; // this is your Email address
	$from  = $_POST['email']; // this is the sender's Email address
	$sender_name = $_POST['name'];
	$phone = $_POST['phone'];
	$subject = $_POST['subject'];
	$deliverCity = $_POST['deliverCity'];
	$departureCity = $_POST['departureCity'];
	$freightType = $_POST['freightType'];
	$incoterms = $_POST['incoterms'];
	$weight = $_POST['weight'];
	$express = $_POST['express'];
	$note = $_POST['note'];

	$subject = "Form submission";

	$message = $sender_name . " has send the contact message. His / Her contact subject is " .  $subject . " and his / her phone number is " . $phone . " and his / her deliver City number is " . $deliverCity . " and his / her departure City number is " . $departureCity . " and his / her freight Type number is " . $freightType . " and his / her incoterms number is " . $incoterms . " and his / her weight number is " . $weight . " and his / her express number is " . $express . ". He / she wrote the following... ". "\n\n" . $note;

	$headers = 'From: ' . $from;
	mail($to, $subject, $message, $headers);

?>