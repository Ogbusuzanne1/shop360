<?php

require_once "classes/customer.php";

$customerinstance = new Customer();


$customers = $customerinstance->GetCustomer();

foreach ($customers as $customer) {
echo $customer["name"] . "<br>";

echo $customer["email"] . "<br>";

echo $customer["age"] . "<br>";

}