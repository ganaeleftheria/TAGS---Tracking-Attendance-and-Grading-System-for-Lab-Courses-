<!DOCTYPE html>
<html lang="el">

<head>
   <link rel="shortcut icon" href="favicon.ico" />
   <link rel="stylesheet" type="text/css" href="/tags/tags/bootstap.css"/>
   <link rel="stylesheet" type="text/css" href="/tags/tags/theme.css"/>
   <link rel="stylesheet" type="text/css" href="/tags/tags/logout.css"/>
   <title>Αποσύνδεση</title>
</head>

<body>

<?php

session_start();

if ($_SESSION['role'] == 1) {
         include __DIR__ . "/menu1.php";
} else {
         include __DIR__ . "/menu0.php";
}
?>

   <div id="confirm" class="confirmation-container">
      <h1 class="page-title4">Είστε βέβαιοι πως θέλετε να αποσυνδεθείτε;</h1>

      <form method= "post" action = "">
         <button type= "submit" name="confirm" value="yes" class="yes">ΝΑΙ</button>
         <button type= "submit" name="confirm" value="no" class="no">ΟΧΙ</button>
      </form> 
   </div>

      <?php

      if(isset($_POST['confirm'])) { //γυρναει ποσω στο login
         IF($_POST['confirm'] =="yes"){
            session_destroy();
            echo "Έγινε επιτυχώς αποσύνδεση!";
            //session_destroy();
            header("Location: http://localhost/tags/login/"); 
         }
         if($_POST['confirm'] =="no") {  // μενει εκει που ειναι
         if ($_SESSION['role'] == 1) {
            header("Location: http://localhost/tags/tags/menu1.php");
         } else{
            header("Location: http://localhost/tags/tags/menu0.php");
         }
      }
   }
      ?>   
</body>
</html>