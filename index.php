<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>index</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">

</head>

<body>
    <video autoplay muted loop class="bg-video">
        <source src="video2.mp4" type="video/mp4">
    </video>

    <section class="">

        <h1 class="text-center 
    text-shadow-sm mt-5">Student Addmission form</h1>
        <!-- <h1 class="text-shadow-lg">Hello World</h1> -->
        <form action="submit.php" method="POST" enctype="multipart/form-data" class=" text-primary py-5">
            <div>
                <!-- <label for class="form-label">NAME</label> -->
                <input type="text" name="name" id class="   " placeholder="Enter Your Name" required>
            </div>
            <div>
                <!-- <label for class="form-label">CONTACT</label> -->
                <input type="text" name="contact" class="   " placeholder="Enter Your Contact No." required>
            </div>
            <div>
                <!-- <label for class="form-label">EMAIL</label> -->
                <input type="text" name="email" class=" " placeholder="Enter Your Email Address" required>
            </div>
            <div>
                <!-- <label for class="form-label">Your Photo</label> -->
                <input type="file" name="file" class="file">
            </div>
            <div>
                <!-- <label for class="form-label">COURSE</label> -->

                <select name="course" class="" required>
                    <option value="" disabled selected>SELECT YOUR COURSE</option>
                    <option value="Video Editing">Video Editing</option>
                    <option value="Graphic Design">Graphic Design</option>
                    <option value="UI/UX Designer">UI/UX Designer</option>
                    <option value="Web Designer">Web Designer</option>
                </select>
            </div>
            <button type="submit" class="">SUBMIT</button>
        </form>

    </section>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
        crossorigin="anonymous"></script>


</body>

</html>