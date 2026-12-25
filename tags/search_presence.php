<?php
session_start();
if ($_SESSION['role'] == 1) {
        include __DIR__ . "/menu1.php";
} else {
        include __DIR__ . "/menu0.php";
}

require_once 'connection-DB.php'; 

$AM = $_GET['AM'] ?? '';
$lastname = $_GET['lastname']     ?? '';
$classCode  = $_GET['classCode'] ?? '';
$year  = $_GET['year'] ?? '';
$numOfPresences = $_GET['numOfPresences'] ?? '';

$results = [];        

$params = [];

$sql =  "SELECT AM, firstname, lastname, classCode, year, period, numOfPresences, profusername
FROM presence
WHERE 1=1"; 

/*Ο user βλεπει τα στοιχεία που σχετίζονται μόνο για αυτόν. Μονο ο admin εχει το δικαιωμα να τα βλεπει ολα*/
if ((int)$_SESSION['role'] !== 1) {
    $sql .= " AND profusername = :profusername";
    $params[':profusername'] = trim($_SESSION['user']);
}


$selectedClass = $_GET['classCode'] ?? '';

$class= $conn->query("SELECT classCode FROM class ORDER BY classCode")->fetchAll(PDO::FETCH_ASSOC);

/*if ($firstname !== '') {
    $sql .= " AND firstname LIKE :firstname";
    $params[':firstname'] = "%{$firstname}%";
}*/
if ($AM !== '') {
    $sql .= " AND AM LIKE :AM";
    $params[':AM'] = "%{$AM}%";
}
if ($lastname !== '') {
    $sql .= " AND lastname LIKE :lastname";
    $params[':lastname'] = "%{$lastname}%";
}
if ($year !== '') {
    $sql .= " AND year = :year";
    $params[':year'] = $year;
}
if ($classCode !== '') {
    $sql .= " AND classCode LIKE :classCode";
    $params[':classCode'] = "%{$classCode}%";
}

if ($numOfPresences !== '') {
    $sql .= " AND numOfPresences LIKE :numOfPresences";
    $params[':numOfPresences'] = "%{$numOfPresences}%";
}

/*if ($profusername !== '') {
    $sql .= " AND profusername LIKE :profusername";
    $params[':profusername'] = "%{$profusername}%";
}*/

$stmt = $conn->prepare($sql);          
$stmt->execute($params);
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="el">


<head>
    <meta charset ="utf-8"/>
    <title>Εύρεση Φοιτητών</title> 
    <link rel="stylesheet" type="text/css" href="/tags/tags/bootstap.css"/>
    <link rel="stylesheet" type="text/css" href="/tags/tags/theme.css"/>
    <link rel="stylesheet" type="text/css" href="/tags/tags/search.css"/>
</head>

<body>

<main id="main">
    <div class="container">
        <div class="row"> 
            <div class="col-md-12 mt-4">
                <div class="card">
                    <div class="card-body">
                        <h1>Εύρεση...</h1>
                        <h2> Πληκτρολογείστε τα στοιχεία του/της φοιτητή/φοιτήτριας που επιθυμείτε </h2>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-7">
                                <form method="get" action="">
                                    <div class="form-grid">
                                        <div class="form-group"> 
                                            <label for="AM">AM</label>
                                            <input class="form-control" id="AM" name="AM" placeholder="AM">
                                        </div>
                                        <div class="form-group">
                                            <label  for="lastname">Επώνυμο</label>
                                            <input class="form-control" id="lastname" name="lastname" placeholder="Επώνυμο ">
                                        </div>
                                        <div class="form-group"> 
                                            <label  for="year">Έτος</label>
                                            <input class="form-control" id="year" name="year" placeholder="Έτος">
                                        </div>
                                        <div class="form-group">
                                            <label for="classCode">Μάθημα</label>
                                                <select class="form-control" id="classCode" name="classCode">
                                                    <option value=""></option>
                                                    <?php foreach ($class as $p): ?>
                                                        <option value="<?= htmlspecialchars($p['classCode']) ?>" 
                                                                <?= $selectedClass == $p['classCode'] ? 'selected' : '' ?>>
                                                            <?= htmlspecialchars($p['classCode']) ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                        </div>
                                    <button type="submit"  class="btn">Search </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                </div>
            </div>

            <?php
            $hasSearch = !empty($_GET) || !empty($_POST);  
            ?>
            <?php if ($hasSearch): ?>
            <div class="col-md-12">
                <div class="card mt-4">
                    <div class="card-body">
                        <h3>Αποτελέσματα</h3>
                            <?php if (count($results)==0): ?>
                                <p><strong>Δεν βρέθηκαν μαθητές.</strong></p>
                            <?php else: ?>
                                <p><?php echo count($results); ?> μαθητές</p>

                            <table class="table">
                                <thead>
                                    <tr>
                                        <th> Ονοματεπώνυμο</th>
                                        <th> Έτος </th>
                                        <th> Μάθημα</th>
                                        <th> Εξάμηνο </th>
                                        <th> Καθηγητής</th>
                                        <th> Απουσίες</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($results as $row): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($row['firstname'] . ' ' . $row['lastname']) ?></td>
                                            <td><?= htmlspecialchars($row['year']) ?></td>
                                            <td><?= htmlspecialchars($row['classCode']) ?></td>
                                            <td><?= htmlspecialchars($row['period']) ?></td>
                                            <td><?= htmlspecialchars($row['profusername']) ?></td>
                                            <td><?= htmlspecialchars($row['numOfPresences']) ?></td>
                                        </tr>
                                    <?php endforeach; ?>                                                                                                        
                                </tbody>
                            </table>
                        <?php endif; ?>
                    </div>
                </div>
            </div> 
            <?php endif; ?>
        </div>
    </div>
</div>

</body>
</html>