<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Databasetable</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <video autoplay muted loop class="bg-video">
        <source src="video2.mp4" type="video/mp4">
    </video>

    <section class="container">
        <h1 class="text-center mt-5">STUDENT ADDMISSION DETAILS</h1>
        <table class="table mt-5">
            <thead>
                <th>ID</th>
                <th>Name</th>
                <th>Contact</th>
                <th>Email</th>
                <th>Course</th>
                <th>Edit</th>
                <th>Delete</th>
                <th>File</th>
            </thead>
            <tbody>
                <?php
                require("connection.php");

                $query = "SELECT * From students";
                $data = mysqli_query($conn, $query);
                while ($row = mysqli_fetch_assoc($data)) {
                    ?>
                    <tr>
                        <td>
                            <?php echo $row['ID'] ?>
                        </td>
                        <td>
                            <?php echo $row['Name'] ?>
                        </td>
                        <td>
                            <?php echo $row['Contact'] ?>
                        </td>
                        <td>
                            <?php echo $row['Email'] ?>
                        </td>
                        <td>
                            <?php echo $row['Course'] ?>
                        </td>
                        <td><a href="edit.php?ID=<?php echo $row['ID'] ?>"><button class="" type="submit">EDIT</button></a>
                        </td>
                        <td><a href="delete.php?ID=<?php echo $row['ID'] ?>"><button class=""
                                    type="submit">DELETE</button></a>
                        </td>

                        <td>

                            <img class="img" src="upload/<?php echo $row['File']; ?>" width="100">
                        </td>

                    </tr>

                    <?php
                }
                ?>
            </tbody>
        </table>
    </section>





    <script>
        var zoom = document.querySelectorAll('.img');

        zoom.forEach(function (img) {
            img.addEventListener('click', function () {
                img.classList.toggle('image');
            });
        });
    </script>




    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
        crossorigin="anonymous"></script>
</body>

</html>