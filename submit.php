<?php
require("connection.php");

// This code is for sending form data to database using POST method.
// This step is for Creating var using attribute of Input Tag "name" of HTML.

if (isset($_POST['name'])) {

    $name = $_POST['name'];
    $contact = $_POST['contact'];
    $email = $_POST['email'];
    $course = $_POST['course'];
    $file = $_FILES["file"]["name"];
    $filetmpname = $_FILES["file"]["tmp_name"];

    $ext = pathinfo($file, PATHINFO_EXTENSION);
    $uniquename = uniqid() . "." . $ext;
    // $uniquename = time() . "_" . $file;

    $Photofolder = 'upload/' . $uniquename;
    move_uploaded_file($filetmpname, $Photofolder);


    // In this var if one input tag is fill then it will sended to database 
    // $value = ($name . $contact . $email . $course); 

    if ($name != "" && $contact != "" && $email != "" && $course != "") {

        $forsubmit = "INSERT INTO students(Name,Contact,Email,Course,file) 
                    VALUES ('$name','$contact','$email','$course','$uniquename')";

        // now we will create another var for using "mysqli_query" It is a PHP function for running mysql query in database.

        $data = mysqli_query($conn, $forsubmit);



        if ($data) {
            echo "
            <script>
            alert('detail sended to database');
            window.location.href = 'index.php';
            </script>
            ";
        } else {
            echo "<script>
            alert ('detail did not send to database');
            window.location.href = 'index.php'; 
             </script>";
        }
    } else {
        echo "<script>
        alert ('Fill the document properly');
        window.location.href = 'index.php'; 
        </script>";
    }
}





?>