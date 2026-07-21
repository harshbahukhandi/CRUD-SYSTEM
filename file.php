<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>

<body>
    <?php
    echo "<pre>";
    print_r($_FILES);
    echo "</pre>";
    // echo $_FILES["file"]["name"];
    
    $file = $_FILES["file"]["name"];
    $filetmpname = $_FILES["file"]["tmp_name"];
    
    $ext = pathinfo($file, PATHINFO_EXTENSION);
    $uniquename = uniqid() . "." . $ext;
    // $uniquename = time() . "_" . $file;

    $Photofolder = 'upload/' . $uniquename;
    move_uploaded_file($filetmpname, $Photofolder);



    ?>
    <form action="" class="container mt-5" enctype="multipart/form-data" method="post">

        <div>
            <label for class="form-label">Your Photo</label>
            <input type="file" name="file" class="form-control">
        </div>

        <button type="submit" class="btn btn-warning mt-5">SUBMIT</button>
    </form>

</body>

</html>