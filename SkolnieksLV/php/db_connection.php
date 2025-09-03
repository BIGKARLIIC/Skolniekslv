<?php
// db_connection.php
// Autors: Kārlis Mālnieks
// sakam sesiju
session_start();

// datubazes savienojuma parametri
$host = '153.92.1.116';
$dbname = 'skolniekslv';
$db_user = 'admin';
$db_password = 'Te$t@dm1n';

try {
    // izveido PDO savienojumu ar datubazi
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $db_user, $db_password);
    // uzstada kludu parvaldes rezimu
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // atgriez kludas pazinojumu ja neizdevas savienoties ar datubazi
    echo json_encode(['success' => false, 'message' => 'Neizdevas pieslegties datubazei: ' . $e->getMessage()]);
    exit();
}
?>
