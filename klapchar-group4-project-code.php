<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8"/>     
  <meta name="viewport" content="width=device-width, initial-scale=1.0">        
  <title>Price Calculation</title>
  <link type="text/css" rel="stylesheet" href="lokesh-klapchar-group4-project-style.css">
</head>	
<body>
<!--
Test Cases:
1. Adult Tickets: 4. Child Tickets: 3. Date: Apr 2021. Total: $249.60.
2. Adult Ticketts: 1. Child Tickets: 1. Date: Jun 2021. Total:  $71.55.
3. Adult Tickets: 0. Child Tickets: 5. Total: Error.
4. Leave "Name" blank. Adult Tickets: 1. Child Tickets: 1. Total: Error.
5. Leave "Phone Number" blank. Adult Tickets: 2. Child Tickets: 1. Total: Error.
6. "Phone Number" = 1234567890. Adult Tickets: 2. Child Tickets: 0. Result: "Please match the requested format."
-->
<?php
$name = $_POST['name'];
$phone = $_POST['phone'];
$adultTicket = $_POST['adultTicket'];
$childTicket = $_POST['childTicket'];
$date = $_POST['date'];
$proceed = 1;
define ("TAX", 0.07);
define ("ADULTCOST", 35.00);
define ("CHILDCOST", 30.00);
define ("MINFEE", 0.50);
define ("MAXFEE", 1.00);	


if ($adultTicket + $childTicket <= 5) {
	$ticketFee = ($adultTicket + $childTicket) * MAXFEE;}
else {$ticketFee = ($adultTicket + $childTicket) * MINFEE;}
	$subtotal = ($adultTicket * ADULTCOST) + ($childTicket * CHILDCOST);
	$total = $subtotal + ($subtotal * TAX) + $ticketFee;

print ("<h1>Summary Ticket Cost for Concert</h1>");
print ("<p>Thank you <b>".$name."</b> at <b>".$phone. "</b>. Details of your order are shown below:</p>");
print ("<ul><li>Date of Event: " .$date. "</li>");
print ("<li>Adult Tickets: " .$adultTicket. "</li>");
print ("<li>Child Tickets: " .$childTicket. "</li>");
print ("<li>Subtotal: $" .number_format($subtotal, 2). "</li>");
print ("<li>Sales Tax: $" .number_format(($subtotal * TAX), 2). "</li>");
print ("<li>Fee: $" .number_format($ticketFee, 2). "</li>");
print ("<li>Total: $" .number_format($total, 2). "</li></ul>"); 
?>
</body>
</html>