<?php
// get_subjects.php
// Autors: Kārlis Mālnieks
include 'db_connection.php'; // Pievienojam datubāzes savienojumu

try {
    // SQL vaicājums, lai iegūtu priekšmetus no datubāzes
    $stmt = $pdo->prepare("SELECT id, name FROM subjects");
    $stmt->execute(); // Izpildām vaicājumu
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC); // Iegūstam visus priekšmetus

    // Atgriežam priekšmetu sarakstu JSON formātā
    echo json_encode($data);
} catch (PDOException $e) {
    // Ja notiek kļūda, atgriežam kļūdas ziņu
    echo json_encode(['success' => false, 'message' => 'Error fetching subjects: ' . $e->getMessage()]);
}
?>
