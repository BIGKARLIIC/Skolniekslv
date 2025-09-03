<?php
// get_teachers.php
// Autors: Kārlis Mālnieks
include 'db_connection.php'; // Pievienojam datubāzes savienojumu

try {
    // SQL vaicājums, lai iegūtu skolotājus no datubāzes
    $stmt = $pdo->prepare("SELECT id, username FROM emails_v WHERE level = 2");
    $stmt->execute(); // Izpildām vaicājumu
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC); // Iegūstam skolotājus

    // Atgriežam skolotāju sarakstu JSON formātā
    echo json_encode($data);
} catch (PDOException $e) {
    // Ja notiek kļūda, atgriežam kļūdas ziņu
    echo json_encode(['success' => false, 'message' => 'Error fetching teachers: ' . $e->getMessage()]);
}
?>
