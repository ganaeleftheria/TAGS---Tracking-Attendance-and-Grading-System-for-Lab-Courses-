<!DOCTYPE html>
<html lang="el">

<head>
    <meta charset ="utf-8"/>
    <title>MENU</title> 
    <link rel="stylesheet" type="text/css" href="/tags/tags/bootstap.css"/>
    <link rel="stylesheet" type="text/css" href="/tags/tags/theme.css"/>
    <link rel="stylesheet" type="text/css" href="/tags/tags/menuu.css"/>
</head>

<style></style>

<body> 

<header id="header">
    <img src="UTH-logo.png" class="logo"> 
        <div id="header-content">
            <h1 class="app-title">TAGS-Σύστημα Διαχείρισης Φοιτητών</h1>
        </div>
</header>

    <div class = "menu">
        <div class= "sidebar" >
            <div class="has-dropdown">  
                <a href="#"> ΕΙΣΑΓΩΓΉ ΑΡΧΕΊΩΝ <i class="fa-regular fa-angle-down"></i> </a>
                    <div class="dropdown"> 
                        <ul>
                            <li><a href="http://localhost/tags/tags/import_grades.php"> Βαθμολογίες</a></li>
                            <li><a href="http://localhost/tags/tags/import_presence.php"> Φοιτητές</a></li>
                        </ul>
                </div>
            </div>
            <div class="has-dropdown">  
                <a href="#"> ΕΎΡΕΣΗ ΦΟΙΤΗΤΏΝ <i class="fa-regular fa-angle-down"></i> </a>
                    <div class="dropdown"> 
                        <ul>
                            <li><a href="http://localhost/tags/tags/search_grades.php"> Βαθμολογιών</a></li>
                            <li><a href="http://localhost/tags/tags/search_presence.php"> Απουσιών</a></li>
                        </ul>
                    </div>
            </div>
            
            <a href="http://localhost/tags/tags/charts.php"> ΓΡΑΦΉΜΑΤΑ ΕΠΊΔΟΣΗΣ </a>
            <a href="http://localhost/tags/tags/menulogout.php"> LOG OUT</a>
        </div>
    </div>

    <div class="content">
    <?php
    if (isset($_GET['page'])) {
        $page = $_GET['page'];
        if ($page == 'foit') {
            include 'import_grades.php';
            include 'import_presence.php';
        }
        elseif ($page == 'vathmoi') {
            include '/../tags/search_grades.php';
            include '/../tags/search_presence.php';
        } 
        elseif ($page == 'grafs') {
            include 'charts.php';
        }
        elseif ($page == 'log') {
            include 'menulogout.php';
        }
    }
    ?>
    </div>

    <main id="main"> </main>


</html>
</body>