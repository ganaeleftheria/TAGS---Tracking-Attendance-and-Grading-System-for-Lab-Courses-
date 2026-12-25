<!DOCTYPE html>
<?php
        require 'conn.php';
        session_start();

?>

<html lang="en">
        <head>
                <link rel="stylesheet" type="text/css" href="css/bootstrap.css"/>
                <link rel="stylesheet" type="text/css" href="css/login.css"/>
                <meta charset="UTF-8" name="viewport" content="width=device-width, initial-scale=1"/>
        </head>
<body>
        
        <div class="col-md-3"></div>
        <div class="col-md-6 well" id= "mainbox">
                <h3 class="text-primary">TAGS Login and Registration</h3>
                <hr style="border-top:1px dotted #ccc;"/>
                <div class="col-md-2"></div>
                <div class="col-md-8">
                        <h3>Welcome!</h3>
                        <br />
                        <?php
                                $id = $_SESSION['user'];
                                $sql = $conn->prepare("SELECT * FROM `users` WHERE `username`='$id'");
                                $sql->execute();
                                $fetch = $sql->fetch();
                        ?>
                        <center><h4><?php echo $fetch['name']." ". $fetch['surname']?></h4></center>
                        <a href = "logout.php">Logout</a>
                </div>
        </div>

        <script>
                //μετα απο 5 δευτερολεπτα κρυβεται το mainbox του login 
                setTimeout(function(){
                        var box= document.getElementById('mainbox');
                        var menu= document.getElementById('menu');
                        if(box){
                                if (box) box.style.display = 'none';  
                                if (menu) menu.style.display = 'block';
                        }
                }, 3000);
        </script>
<?php 

if(!isset($_SESSION['user']) || !isset($_SESSION['role'])){
        header("Location: index.php");
        exit();
}

if ($_SESSION['role'] == 1){
        include __DIR__ .  '/../tags/menu1.php';
        exit();
} elseif ($_SESSION['role'] == 0){
        include __DIR__ . '/../tags/menu0.php';
        exit();
}  

?>
</body>
</html>