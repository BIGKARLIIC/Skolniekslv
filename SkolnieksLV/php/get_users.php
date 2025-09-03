<?php
// get_users.php
// Autors: Kārlis Mālnieks
require_once 'db_connection.php'; // Pievienojam datubāzes savienojumu

header('Content-Type: application/json'); // Iestatām atbildes formātu kā JSON

try {
    // Saņemam pieslēgušā lietotāja ID no GET parametra
    $loggedInUserId = $_GET['user_id'];

    // SQL vaicājums, lai iegūtu visus lietotājus, izņemot pieslēgušā lietotāja ID
    $query = "SELECT id, username, level, class_id FROM emails_v WHERE id != ?";
    $stmt = $pdo->prepare($query);
    $stmt->execute([$loggedInUserId]);

    // Iegūstam visus lietotājus
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Atgriežam lietotāju datus JSON formātā
    echo json_encode(['success' => true, 'users' => $users]);
} catch (PDOException $e) {
    // Ja rodas kļūda, atgriežam kļūdas ziņu JSON formātā
    echo json_encode(['success' => false, 'message' => 'Error fetching users: ' . $e->getMessage()]);
}
?>
