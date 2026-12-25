<?php

require __DIR__ . '/vendor/autoload.php'; 
use PhpOffice\PhpSpreadsheet\IOFactory; 

// Σύνδεση με βάση δεδομένων
try {
    $pdo = new PDO('mysql:host=localhost;dbname=tags','root','');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
}
catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
} 

if(!isset($_FILES['import_file']) || $_FILES['import_file']['error'] !== UPLOAD_ERR_OK) {
    die("Δεν βρέθηκε Excel αρχείο!");
}

//Σύνδεση με Excel 
$inputFilenamePath= $_FILES['import_file']['tmp_name'];              
$spreadSheet = IOFactory::load($inputFilenamePath);
$data = $spreadSheet -> getActiveSheet() -> toArray();

// Εισαγωγή στη βάση
/*foreach($data as $index => $row){
    if($index === 0){ 
        continue;
        $stmt = $pdo->prepare("INSERT INTO grades (AM, firstname, lastname, classCode, year, period, profusername, grade1, grade2, grade3, accesibility, grade ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

        $stmt->execute([
            $row[0], 
            $row[1],
            $row[2], 
            $row[3], 
            $row[4], 
            $row[5], 
            $row[6], 
            $row[7], 
            $row[8],
            $row[9], 
            $row[10], 
            $row[11]
        ]);
    }
}

foreach($data as $index => $row){
    if($index === 0){ 
        continue;
        $stmt = $pdo->prepare("INSERT INTO presence (AM, firstname, lastname, classCode, year, period, numOfPresences, profusername) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");


        $stmt->execute([
            $row[0], 
            $row[1],
            $row[2], 
            $row[3], 
            $row[4], 
            $row[5], 
            $row[6], 
            $row[7]
        ]);
    }
}*/

echo "Connected successfully";

?>
