<?php

$connection = mysqli_connect('localhost', 'root', '', 'property_crm');
$query = mysqli_query($connection, 'SELECT * FROM `leads`');
$leads = mysqli_fetch_all($query, MYSQLI_ASSOC);

interface ModelInterface
{
    public function get(): string;
}

abstract class Model implements ModelInterface
{
    public function __construct(array $lead)
    {
        foreach ($lead as $key => $value) {
            $this->__set($key, $value);
        }
    }

    public function __set($name, $value)
    {
        $this->$name = $value;
    }

    public function get(): string
    {
        return 'From Model Class';
    }
}

class Lead extends Model
{
    public function get(): string
    {
        return 'From Lead Class';
    }
}

class Property extends Model {

}

$leadObjs = array_map(function ($lead) {
    return new Lead($lead);
}, $leads);

echo $leadObjs[0]->get();

$property = new Property([
    "id" => 1,
    "name" => "Property Name"
]);

echo PHP_EOL;
echo $property->get();