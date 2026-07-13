<?php
$_db = [
    "hostname" => "localhost",
    "username" => "root",
    "password" => "",
    "dbnames"  => "account_db"
];

$conn = mysqli_connect($_db['hostname'], $_db['username'], $_db['password'], $_db['dbnames']);

if (mysqli_connect_errno()) {
    printf("Errors: %s\n", mysqli_connect_error());
}