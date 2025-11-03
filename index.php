<?php
$server="localhost";
$username="root";
$password="";
$dbname="schoolproject";

$con = new mysqli($server, $username, $password, $dbname);

$sql="SELECT * FROM teacher";
$result=$con->query($sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student_Management_System</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <nav>
        <label class="logo">W-School</label>
        <ul>
            <li><a href="">Home</a></li>
            <li><a href="">Contact</a></li>
            <li><a href="">Admission</a></li>
            <li><a href="login.php" class="btn">Login</a></li>
        </ul>
    </nav>
    <div class="section1">
        <label class="img_text">We Teach Students With Care</label>
        <img class="main_img" src="school.png">
    </div>
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <img class="welcome_img" src="playground.jpg">

            </div>
            <div class="col-md-8">
                <h1>Welcome to W-School</h1>
                <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Ratione quos suscipit explicabo sint. Atque perferendis hic, aliquam ipsam dicta minus consequuntur quibusdam tempora. Excepturi officiis hic earum odio atque ut?
                Deleniti commodi amet rem ipsum doloribus autem maxime eius necessitatibus repudiandae explicabo, aperiam nobis facere itaque eum odit veniam distinctio porro facilis harum perferendis obcaecati, voluptate laborum delectus optio! Quibusdam!
                Asperiores molestias cum, incidunt ipsa sit pariatur! Perspiciatis ea minus labore nobis praesentium ex perferendis excepturi quas repellendus numquam mollitia itaque voluptate aliquid repellat repudiandae debitis amet, alias, recusandae sed.</p>
            </div>

        </div>

    </div>
    <center>
        <h1 class="teach_head">Our Teachers</h1>
    </center>

    <div class="conatiner">
        
    <div class="row">

    <div class="col-md-4">
        <img class = "teacher" src="teacher1.png">
        <p class="txt1">Lorem ipsum dolor sit, amet consectetur adipisicing elit. Voluptatem earum vitae aspernatur cum? Vitae esse optio laborum! Commodi, neque, veniam impedit enim error recusandae quod, ducimus earum necessitatibus tempore consequuntur.</p>

    </div>
    <div class="col-md-4">
        <img class = "teacher2" src="teacher2.png">
        <p class="txt2">Lorem ipsum dolor sit, amet consectetur adipisicing elit. Voluptatem earum vitae aspernatur cum? Vitae esse optio laborum! Commodi, neque, veniam impedit enim error recusandae quod, ducimus earum necessitatibus tempore consequuntur.</p>

    </div>
    <div class="col-md-4">
        <img class = "teacher3" src="teacher3.png">
        <p class="txt3">Lorem ipsum dolor sit, amet consectetur adipisicing elit. Voluptatem earum vitae aspernatur cum? Vitae esse optio laborum! Commodi, neque, veniam impedit enim error recusandae quod, ducimus earum necessitatibus tempore consequuntur.</p>

    </div>

    </div>
    
</div>


<center>
        <h1 class="course_head">Our Courses</h1>
    </center>

    <div class="conatiner">
        
    <div class="row">

    <div class="col-md-4">
        <img class = "web" src="web_development.png">
        <h3 class="web_foot">Web Development</h3>

    </div>
    <div class="col-md-4">
        <img class = "grap" src="graphic_design.png">
        <h3 class="grap_foot">Grapic Design</h3>

    </div>
    <div class="col-md-4">
        <img class = "dig" src="digital_marketing.png">
        <h3 class="dig_foot">Digital Marketing</h3>
    </div>

    </div>
    
</div>
    <center>
        <h1>Admission Form</h1>
    </center>
    <div align="center" class="admission_form">
        <form action="data_check.php" method="POST">
            <div class="adm_int">
                <label class="label_text">Name</label>
                <input class="input_deg" type="text" name="name" required>
            </div>
            <div class="adm_int">
                <label class="label_text">Email</label>
                <input class="input_deg" type="email" name="email" required >
            </div>
            <div class="adm_int">
                <label class="label_text">Phone</label>
                <input class="input_deg" type="text" name="phone" required>
            </div>
            <div class="adm_int">
                <label class="label_text">Message</label>
                <textarea class="input_txt" name="message"></textarea>
            </div>
            <div class="adm_int">
                <input class="bt" id="submit" type="submit" value="Apply" name="Apply">
            </div>
        </form>

    </div>

    <footer>
        <h3 class="footer_txt">All @copyright reserved by web tech knowledge</h3>
    </footer>
    
</body>
</html>