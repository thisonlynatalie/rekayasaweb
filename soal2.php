<?php
$jsonString = '{"nama":"Natalie","umur":23, "asal":"Semarang"}';


//Deocode Variabel ke PHP Object
$object = json_decode($jsonString);

//Akses Nilai Object
echo "nama: ". $object->nama; 
echo "<br>";
echo "umur: ". $object->umur; 
echo "<br>";
echo "asal: ". $object->asal; 
echo "<hr>";

//Deocode Variabel ke PHP Array

$array = json_decode($jsonString, true);

//Akses Nilai Array
echo "nama: ". $array['nama'];
echo "<br>";
echo "umur: ". $array['umur'];
echo "<br>";
echo "asal: ". $array['asal'];

?>