<?php
// update_user_theme.php
// Autors: Kārlis Mālnieks
require_once 'db_connection.php'; // Pievienojam datubāzes savienojumu

// Pārbaudām, vai lietotājs ir pieslēdzies
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'User is not logged in.']);
    exit();
}

// Iegūstam datus no pieprasījuma ķermeņa (JSON formāts)
$data = json_decode(file_get_contents('php://input'), true);
$themeId = $data['theme_id'] ?? null; // Tēmas ID

// Pārbaudām, vai tēmas ID ir norādīts
if (!$themeId) {
    echo json_encode(['success' => false, 'message' => 'Theme ID is required.']);
    exit();
}

$userId = $_SESSION['user_id']; // Lietotāja ID

try {
    // Pārbaudām, vai ievadītais tēmas ID pastāv datubāzē
    $themeCheck = $pdo->prepare("SELECT id FROM themes WHERE id = :themeId");
    $themeCheck->bindParam(':themeId', $themeId, PDO::PARAM_INT);
    $themeCheck->execute();
    if (!$themeCheck->fetch(PDO::FETCH_ASSOC)) {
        echo json_encode(['success' => false, 'message' => 'Invalid theme ID.']);
        exit();
    }

    // Atjauninām tēmu datubāzē
    $updateQuery = $pdo->prepare("UPDATE emails_v SET theme_id = :themeId WHERE id = :userId");
    $updateQuery->bindParam(':themeId', $themeId, PDO::PARAM_INT);
    $updateQuery->bindParam(':userId', $userId, PDO::PARAM_INT);
    $updateQuery->execute();

    // Atgriežam apstiprinājuma ziņojumu
    echo json_encode(['success' => true, 'message' => 'Theme updated successfully.']);
} catch (PDOException $e) {
    // Ja notiek kļūda datubāzē, reģistrējam kļūdu un atgriežam kļūdas ziņojumu
    error_log("Error updating theme: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'An error occurred while updating the theme.']);
}
?>
