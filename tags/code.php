<?php
session_start();

require 'vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\IOFactory;

$allowed_ext = ['xls', 'xlsx', 'csv'];

if(isset($_POST['save_excel_data'])) {

    $fileName = $_FILES['import_file']['name'];
    $file_ext = pathinfo($fileName, PATHINFO_EXTENSION);

    // Έλεγχος τύπου αρχείου
    if(!in_array($file_ext, $allowed_ext)){
        $_SESSION['message'] = "Not Imported: Only xlsx files are allowed!";
        header('Location: import_grades.php?debug=yes');
        exit();
    }

    $inputFilenamePath = $_FILES['import_file']['tmp_name'];

    try {
        // Διαβάζουμε το Excel
        $spreadsheet = IOFactory::load($inputFilenamePath);
        $sheetdata = $spreadsheet->getActiveSheet()->toArray();

        // Σύνδεση με βάση δεδομένων
        $pdo = new PDO('mysql:host=localhost;dbname=tags', 'root', '');
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        foreach($sheetdata as $index => $row) {

            // Παράβλεψη τίτλου ή κενών γραμμών
            if($index == 0 || empty($row[1])) continue;

            $AM = trim($row[1]);
            $firstname = trim($row[2]);
            $lastname = trim($row[3]);
            $classCode = trim($row[4]);
            $year = trim($row[5]);
            $period = trim($row[6]);
            $profusername = trim($row[7]);
            $grade1 = trim($row[8]);
            $grade2 = trim($row[9]);
            $grade3 = trim($row[10]);
            $accessibility = trim($row[11]);
            $grade = trim($row[12]);

            // Έλεγχος αν η τάξη υπάρχει, αλλιώς δημιουργία
            $stmt_class = $pdo->prepare("SELECT 1 FROM class WHERE classCode = ?");
            $stmt_class->execute([$classCode]);
            if($stmt_class->rowCount() == 0){
                $stmt_insert_class = $pdo->prepare("INSERT INTO class (classCode) VALUES (?)");
                $stmt_insert_class->execute([$classCode]);
            }

            // Έλεγχος ύπαρξης
            $stmt_check = $pdo->prepare("SELECT 1 FROM grades WHERE AM=? AND classCode=? AND year=? AND period=?");
            $stmt_check->execute([$AM, $classCode, $year, $period]);
            if($stmt_check->rowCount() > 0){
                $_SESSION['message'] = "Not Imported: Record already exists for AM $AM in class $classCode!";
                header('Location: import_grades.php?debug=yes');
                exit();
            }

            // Εισαγωγή 
            $insert_grade = $pdo->prepare(
                "INSERT INTO grades(AM, firstname, lastname, classCode, year, period, profusername, grade1, grade2, grade3, accessibility, grade)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
            );
            $insert_grade->execute([$AM, $firstname, $lastname, $classCode, $year, $period, $profusername, $grade1, $grade2, $grade3, $accessibility, $grade]);

            //debugging error
            file_put_contents('debug_key.log', "$AM|$classCode|$year|$period\n", FILE_APPEND);
        }

        $_SESSION['message'] = "Successfully imported!";
        header('Location: import_grades.php?debug=yes');
        exit();

    } catch(Exception $e){
        $_SESSION['message'] = "Not Imported: " . $e->getMessage();
        header('Location: import_grades.php?debug=yes');
        exit();
    }
}
?>
