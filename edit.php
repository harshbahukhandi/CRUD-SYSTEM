<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <?php
    require("connection.php");

    // print_r($_GET);
    
    $id = $_GET["ID"];


    $select = "SELECT * FROM students where ID='$id'";

    $query = mysqli_query($conn, $select);

    // print_r ($query);
    $row = mysqli_fetch_assoc($query);
    // $row = mysqli_fetch_array($query);
    // print_r($row["Course"]);
    


    if (isset($_POST["name"])) {
        $name = $_POST["name"];
        $contact = $_POST["contact"];
        $email = $_POST["email"];
        $course = $_POST["course"];


        $update = "UPDATE students SET Name='$name', Contact='contact',Email='$email',Course='$course' WHERE ID='$id'";

        $sql = mysqli_query($conn, $update);
        if ($sql) {
            echo "<script>alert('form edited')</script>";
            header("Location:databasetable.php");
        } else {
            echo "<script>alert('form not edited')</script>";

        }




    }









    ?>
    <video autoplay muted loop class="bg-video">
        <source src="video2.mp4" type="video/mp4">
    </video>

    <section>
        <h1 class="text-center text-upper 
    text-shadow-sm mt-5">Edit Student Admission Details</h1>
        <!-- <h1 class="text-shadow-lg">Hello World</h1> -->
        <form method="POST" class="container text-primary py-5">
            <div>
                <!-- <label for class="form-label">NAME</label> -->
                <input type="text" name="name" value="<?php print_r($row["Name"]) ?>" class=""
                    placeholder="Enter Your Name" required>
            </div>
            <div>
                <!-- <label for class="form-label">CONTACT</label> -->
                <input type="number" name="contact" value="<?php print_r($row["Contact"]) ?>" class=""
                    placeholder="Enter Your Contact No." required>
            </div>
            <div>
                <!-- <label for class="form-label">EMAIL</label> -->
                <input type="text" name="email" value="<?php print_r($row["Email"]) ?>" class=""
                    placeholder="Enter Your Email Address" required>
            </div>
            <div>
                <!-- <label for class="form-label">Your Photo</label> -->
                <!-- <input type="file" name="file" class="file"> -->
            </div>
            <div>
                <!-- <label for class="form-label">COURSE</label> -->

                <select name="course" class="" required>
                    <option value="" disabled selected>SELECT YOUR COURSE</option>
                    <!-- <option value="<?php print_r($row["Course"]) ?></option>"></option> -->
                    <option value="Video Editing">Video Editing</option>
                    <option value="Graphic Design">Graphic Design</option>
                    <option value="UI/UX Designer">UI/UX Designer</option>
                    <option value="Web Designer">Web Designer</option>
                </select>
            </div>
            <button type="submit" class="mt-5">SUBMIT</button>
        </form>
    </section>




    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
        crossorigin="anonymous"></script>
</body>

</html>