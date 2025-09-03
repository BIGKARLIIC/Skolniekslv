<?php
// get_rooms.php
// Autors: Kārlis Mālnieks
include 'db_connection.php'; // Pievienojam datubāzes savienojuma failu

try {
    // SQL vaicājums, lai iegūtu telpas ID un numuru
    $stmt = $pdo->prepare("SELECT id, room_number FROM rooms");
    $stmt->execute(); // Izpildām vaicājumu

    // Iegūstam visus rezultātus kā asociatīvu masīvu
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Atgriežam datus kā JSON
    echo json_encode($data);
} catch (PDOException $e) {
    // Ja notiek kļūda datubāzē, atgriežam kļūdas ziņojumu
    echo json_encode(['success' => false, 'message' => 'Error fetching rooms: ' . $e->getMessage()]);
}
?>
