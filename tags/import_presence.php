<!DOCTYPE html>
<html lang="el">

<head>
    <meta charset = 'UTF8' />
    <title> Φοιτητές</title>
    <link rel="stylesheet" type="text/css" href="/tags/tags/bootstap.css"/>
    <link rel="stylesheet" type="text/css" href="/tags/tags/theme.css"/>
    <link rel="stylesheet" type="text/css" href="/tags/tags/import.css">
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

<main id="main">
    <div class="import-box">
        <div class="row">
            <div class="col-md-12 mt-4">
                <?php 
                //session_start();
                if(isset($_SESSION['message'])){
                    echo "<h4>" .$_SESSION['message']. "</h4>";
                    unset($_SESSION['message']);
                }
                ?>
                <div class="card">
                    <div class="card-header">
                        <h1> Εισαγωγή... </h1>
                        <h2>Εισάγετε το αρχείο καταστάσεων των Απουσιών που επιθυμείτε (xlsx)</h2>
                    </div>
                    <div class="card-body"> 
                        <form action="http://localhost/tags/tags/code1.php" method="POST" enctype="multipart/form-data" >
                            <div class="input-group mb-3">
                                <input type="file" name="import_file" class="form-control"/>
                                <button type="submit" name= "save_excel_data" class="btn">IMPORT </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

</body>
</html>