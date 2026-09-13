<?php
include("inc/settings.php");
db_connect();


?>

<link href="inc/ra.css" rel="stylesheet" type="text/css" />

<?php

$class_name = $_GET['class_name'];

$sql = "SELECT * FROM realm_abilities WHERE class LIKE '%$class_name%'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // output data of each row
    echo "<table>";
    while($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row["name"]. "</td><td>" . $row["type"]. "</td><td>" . $row["description"];
        echo "<tr>";
    }
} else {
    echo "0 results";
}
$conn->close();
?>
