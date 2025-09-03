<?php
// get_themes.php
// Autors: Kārlis Mālnieks
require_once 'db_connection.php'; // Pievienojam datubāzes savienojumu

try {
    // SQL vaicājums, lai iegūtu visas tēmas no tabulas 'themes'
    $query = $pdo->query("SELECT id, name, description FROM themes");
    $themes = $query->fetchAll(PDO::FETCH_ASSOC); // Iegūstam tēmas

    // Atgriežam tēmu sarakstu JSON formātā
    echo json_encode($themes);
} catch (PDOException $e) {
    // Ja notiek kļūda, pierakstām kļūdu un atgriežam tukšu sarakstu
    error_log("Error fetching themes: " . $e->getMessage());
    echo json_encode([]); // Tukšs saraksts
}
?>
