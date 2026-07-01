<?php

$conn = new mysqli("localhost","root","");

if($conn->connect_error){
 die("Connection Failed: ".$conn->connect_error);
}

echo "<h3>Connected Successfully</h3>";

$result = $conn->query("SHOW DATABASES");

while($row = $result->fetch_assoc()){
    echo $row['Database']."<br>";
}

?>