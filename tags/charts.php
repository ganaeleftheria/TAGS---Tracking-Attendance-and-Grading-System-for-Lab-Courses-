<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <title>Διαγράμματα</title>
    <link rel="stylesheet" type="text/css" href="/tags/tags/bootstap.css"/>
    <link rel="stylesheet" type="text/css" href="/tags/tags/theme.css"/>
    <link rel="stylesheet" type="text/css" href="/tags/tags/charts.css" />
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>

<?php
session_start();
if ($_SESSION['role'] == 1) {
        include __DIR__ . "/menu1.php";
} else {
        include __DIR__ . "/menu0.php";
}

include "connection-DB.php";

//Επιλογή φίλτρων
$selectedYear = $_POST['year'] ?? '';
$selectedClass = $_POST['class'] ?? '';
$selectedProf = $_POST['professor'] ?? '';

$years = $conn->query("SELECT DISTINCT year FROM grades ORDER BY year ")->fetchAll(PDO::FETCH_ASSOC);

$class= $conn->query("SELECT classCode FROM class ORDER BY classCode")->fetchAll(PDO::FETCH_ASSOC);

$prof = $conn->query("SELECT DISTINCT profusername FROM grades ORDER BY profusername")->fetchAll(PDO::FETCH_ASSOC);
?>

<?php if (empty($_POST['submit_filters'])): ?>
<div class="filter-form">
    <form method="POST">
        <label>Έτος: 
            <select name="year">
                <option value="">Όλα τα έτη</option>
                <?php foreach ($years as $y): ?>
                    <option value="<?= $y['year'] ?>" <?= $selectedYear == $y['year'] ? 'selected' : '' ?>>
                        <?= $y['year'] ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        
        <label>Μάθημα: 
            <select name="class">
                <option value="">Όλα τα μαθήματα</option>
                <?php foreach ($class as $c): ?>
                    <option value="<?= $c['classCode'] ?>" <?= $selectedClass == $c['classCode'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($c['classCode']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        
        <label>Καθηγητής: 
            <select name="professor" <?= ((int)$_SESSION['role'] !== 1) ? 'disabled' : '' ?>> 
                <option value="">Όλοι οι καθηγητές</option>
                <?php foreach ($prof as $p): ?>
                    <option value="<?= $p['profusername'] ?>" <?= $selectedProf == $p['profusername'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($p['profusername']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>

        <label>Γράφημα: 
            <select name="chart">
                <option value="">Όλα τα γραφήματα</option>
                <option value="bar">Bar Chart</option>
                <option value="acc">Pie Chart - % Επιτυχίας</option>
            </select>
        </label>

        <div class="checkbox">
            <input type="checkbox" name="show_table" value="1"
                <?= isset($_POST['show_table']) ? 'checked' : '' ?>> 
                <label>Εμφάνιση Πίνακα Φοιτητών</label>
        </div>

        <button class="btn" name="submit_filters">Εφαρμογή</button>
    </form>
</div>
<?php endif; ?>


<?php 
$whereConditions = [];
$params = [];
$selectedChart = $_POST['chart'] ?? '';

//  ο καθηγητής βλέπει μόνο τα δικά του
if ((int)$_SESSION['role'] !== 1) {
    $whereConditions[] = "g.profusername = :session_prof";
    $params[':session_prof'] = trim($_SESSION['user']);
}


if (!empty($selectedYear)) {
    $whereConditions[] = "g.year = :year";
    $params[':year'] = $selectedYear;
}
if (!empty($selectedClass)) {
    $whereConditions[] = "g.classCode = :classCode";
    $params[':classCode'] = $selectedClass;
}

if (!empty($selectedProf)) {
    $whereConditions[] = "g.profusername = :profusername";
    $params[':profusername'] = $selectedProf;
}

$whereClause = !empty($whereConditions) ? ' WHERE ' . implode(' AND ', $whereConditions) : '';

$sql = "SELECT g.grade1, g.grade2, g.grade3, g.accessibility, c.classCode
        FROM grades g 
        LEFT JOIN class c ON g.classCode = c.classCode" .$whereClause ;

$stmt = $conn->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

$grade1Total = 0;
$grade2Total = 0;
$grade3Total = 0;
$accYes = 0;
$accNo = 0;
$totalStudents = count($rows);

foreach ($rows as $row){ 
    $grade1Total += (int)$row['grade1'];
    $grade2Total += (int)$row['grade2'];
    $grade3Total += (int)$row['grade3'];
    $acc = mb_strtoupper(trim($row['accessibility']));
    if ($acc === "Y") {
        $accYes++; 
    }else{ $accNo++;
    }
}

// Μέσοι όροι 10 φοιτητών
$grade1Avg = $totalStudents > 0 ? round($grade1Total / $totalStudents, 2) : 0;
$grade2Avg = $totalStudents > 0 ? round($grade2Total / $totalStudents, 2) : 0;
$grade3Avg = $totalStudents > 0 ? round($grade3Total / $totalStudents, 2) : 0;
$accYesPercent = $totalStudents > 0 ? round(($accYes / $totalStudents) * 100, 2) : 0;
$accNoPercent = $totalStudents > 0 ? round(($accNo / $totalStudents) * 100, 2) : 0;
?>

<p>Αριθμός φοιτητών: <?= $totalStudents ?> || ΝΑΙ: <?= $accYesPercent ?>% – ΟΧΙ: <?= $accNoPercent ?>%</p>


<div class="charts-container">
    
<?php if ($selectedChart == '' || $selectedChart == 'bar'): ?>
    <div class="chart-box">
        <h3>Bar Chart</h3>
        <canvas id="barChart"></canvas>
    </div>
<?php endif; ?>

<?php if ($selectedChart == '' || $selectedChart == 'acc'): ?>
    <div class="chart-box">
        <h3>Pie Chart - Ποσοστό Επιτυχίας (%)</h3>
        <canvas id="accChart"></canvas>
    </div>
<?php endif; ?>

</div>

<script>
let g1Avg = <?= $grade1Avg ?>;
let g2Avg = <?= $grade2Avg ?>;
let g3Avg = <?= $grade3Avg ?>;
let accYesPercent = <?= $accYesPercent ?>;
let accNoPercent  = <?= $accNoPercent ?>;

//μέσοι όροι των 3 τεστ
const labelsTests = ['Test 1', 'Test 2', 'Test 3'];
const dataTests = [g1Avg, g2Avg, g3Avg];
const colors = ['pink', '#34495e', 'midnightblue'];


if (document.getElementById('barChart')) {
    new Chart(document.getElementById('barChart'), {
        type: 'bar',
        data: {
            labels: labelsTests,
            datasets: [{
                label: 'Μέσος Βαθμός',
                data: dataTests,
                backgroundColor: colors
            }]
        },
        options: {
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
}

if (document.getElementById('accChart')) {
    new Chart(document.getElementById('accChart'), {
        type: 'pie',
        data: {
            labels: ['ΝΑΙ', 'ΟΧΙ'],
            datasets: [{
                data: [accYesPercent, accNoPercent],
                backgroundColor: ['pink', '#34495e']
            }]
        }
    });
}
</script>

<?php if (isset($_POST['show_table'])): ?>

<?php
$sqlTable = "SELECT g.AM, g.firstname, g.lastname, g.grade1, g.grade2, g.grade3, g.accessibility, g.grade
            FROM grades g
            LEFT JOIN class c ON g.classCode = c.classCode
            $whereClause";


$stmtTable = $conn->prepare($sqlTable);
$stmtTable->execute($params);
$students = $stmtTable->fetchAll(PDO::FETCH_ASSOC);
?>

<h3>Κατάσταση Φοιτητών (excel)</h3>

<table>
    <tr>
        <th>ΑΜ</th>
        <th>Όνομα</th>
        <th>Επώνυμο</th>
        <th>Test 1</th>
        <th>Test 2</th>
        <th>Test 3</th>
        <th>Επιτυχία</th>
        <th>Τελικός Βαθμός</th>
    </tr>

    <?php foreach ($students as $s): ?>
        <tr>
            <td><?= htmlspecialchars($s['AM']) ?></td>
            <td><?= htmlspecialchars($s['firstname']) ?></td>
            <td><?= htmlspecialchars($s['lastname']) ?></td>
            <td><?= $s['grade1'] ?></td>
            <td><?= $s['grade2'] ?></td>
            <td><?= $s['grade3'] ?></td>
            <td><?= $s['accessibility'] ?></td>
            <td><?= $s['grade'] ?></td>
        </tr>
    <?php endforeach; ?>
</table>

<?php endif; ?>

</body>
</html>