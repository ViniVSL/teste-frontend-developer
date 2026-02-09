<?php
header('Content-Type: application/json');
require_once 'inc/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_SPECIAL_CHARS);
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $telefone = filter_input(INPUT_POST, 'telefone', FILTER_SANITIZE_SPECIAL_CHARS);
    $objetivo = filter_input(INPUT_POST, 'objetivo', FILTER_SANITIZE_SPECIAL_CHARS);

    if (!$nome || !$email || !$telefone) {
        echo json_encode(['status' => 'error', 'message' => 'Preencha os campos obrigatórios!']);
        exit;
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO leads (nome, email, telefone, objetivo) VALUES (:nome, :email, :telefone, :objetivo)");
        $stmt->execute([
            ':nome' => $nome,
            ':email' => $email,
            ':telefone' => $telefone,
            ':objetivo' => $objetivo
        ]);
        
        echo json_encode(['status' => 'success', 'message' => 'Cadastro realizado com sucesso!']);
    } catch (Exception $e) {
        echo json_encode(['status' => 'error', 'message' => 'Erro ao salvar: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Método inválido']);
}
?>