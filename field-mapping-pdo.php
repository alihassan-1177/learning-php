<?php

abstract class Model
{
    // Remove the __construct loop. PDO will set the properties directly
    // after the object is created, bypassing the constructor's arguments.
}

class Lead extends Model
{
    // Optional: Defining properties makes them visible to IDEs/linters,
    // but PDO will still set properties even if they aren't declared.
    // public $id;
    // public $name;
    // public $email;
}

// --- SETUP ---
$host = 'localhost';
$db   = 'property_crm';
$user = 'root';
$pass = '';

// Create a PDO connection instance
$pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// --- FETCHING DATA ---

$statement = $pdo->query('SELECT * FROM `leads`');

// 1. Set the default fetch mode to FETCH_CLASS
// This tells PDO to create an instance of the specified class for each row.
$statement->setFetchMode(PDO::FETCH_CLASS, 'Lead');

// 2. Fetch all results, which are now Lead objects
$leadObjs = $statement->fetchAll();

print_r($leadObjs);