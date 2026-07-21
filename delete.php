<?php
require("connection.php");
// print_r($_GET);

$id = $_GET["ID"];

$delete = "DELETE from students WHERE ID='$id'";

$query = mysqli_query($conn, $delete);

if ($query) {
    echo "<script>
    alert ('Deleted');
    </script>";
    header("Location:databasetable.php");
} else {
    echo "<script>
    alert (' Not Deleted');
    </script>";
    header("Location:databasetable.php");
}
















?>