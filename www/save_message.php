<?php
session_start();
require 'db_connection.php'; // Assicuriamoci che la connessione al DB sia inclusa

// Ottenere i dati dal frontend
$data = json_decode(file_get_contents('php://input'), true);
$user_id = $data['user_id'];
$message = $data['message'];

// Controlla se l'utente è autenticato
if ($user_id) {
    // Inserire il messaggio nel database
    $query = "INSERT INTO messages (user_id, message) VALUES (?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('is', $user_id, $message);
    $stmt->execute();

    // Recupera il nome dell'utente
    $query = "SELECT first_name, last_name FROM Strutturasos_user WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('i', $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    // Invia una risposta JSON
    echo json_encode([
        'success' => true,
        'user_name' => $user['first_name'] . ' ' . $user['last_name'],
        'message' => $message,
        'created_at' => date('Y-m-d H:i:s')
    ]);
}
?>
