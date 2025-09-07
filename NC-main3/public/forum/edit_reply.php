<?php
session_start();
include('db.php');

// Define o cabeçalho para retornar uma resposta JSON
header('Content-Type: application/json');

// --- LÓGICA DE VALIDAÇÃO INICIAL E SANITIZAÇÃO ---

// Verifica se o usuário está logado
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Usuário não autenticado.']);
    exit;
}

// Verifica se os dados necessários foram enviados via POST
if (!isset($_POST['id']) || !isset($_POST['content'])) {
    echo json_encode(['success' => false, 'message' => 'Dados de edição incompletos.']);
    exit;
}

$replyId = $_POST['id'];
$newContent = trim($_POST['content']);
$user_id = $_SESSION['user_id'];

// Verifica se o conteúdo está vazio
if (empty($newContent)) {
    echo json_encode(['success' => false, 'message' => 'O conteúdo da resposta não pode estar vazio.']);
    exit;
}

// --- LÓGICA DE PALAVRAS RESTRITAS (MANTIDA DO SEU CÓDIGO ORIGINAL) ---

$base_restricted_words = [
    // Português
    'burro', 'idiota', 'estúpido', 'imbecil', 'otário', 'babaca', 'vagabundo', 'desgraçado', 'miserável',
    'merda', 'porra', 'caralho', 'puta', 'piranha', 'bosta', 'cuzão', 'arrombado', 'corno', 'chifrudo',
    'cretino', 'trouxa', 'mané', 'palhaço', 'besta', 'lesma', 'inútil', 'incompetente',
    'safado', 'canalha', 'vagabunda', 'malandro', 'bandido', 'ladrão',
    'viado', 'bixa', 'boiola', 'macaco', 'negro', 'feia', 'gorda', 'cu',

    // Espanhol
    'idiota', 'estúpido', 'imbécil', 'pendejo', 'cabron', 'gilipollas', 'coño', 'mierda', 'puta', 
    'zorra', 'perra', 'maldito', 'desgraciado', 'maricón', 'huevón', 'cabrón', 'tonto', 'bobo',
    'cretino', 'capullo', 'subnormal', 'basura', 'marica', 'negro', 'moreno', 'fea', 'gorda',

    // Inglês
    'idiot', 'stupid', 'dumb', 'moron', 'bastard', 'jerk', 'asshole', 'crap', 'shit', 'fuck', 'bitch', 
    'slut', 'whore', 'dick', 'prick', 'freak', 'scumbag', 'retard', 'wanker', 'loser', 'failure', 'fool',
    'dork', 'tool', 'faggot', 'queer', 'nigger', 'blackie', 'ugly', 'fat'
];

function generateGenderVariants($words) {
    $gendered_words = $words;
    foreach ($words as $word) {
        if (substr($word, -1) === 'o') { $gendered_words[] = substr($word, 0, -1) . 'a'; }
        if (substr($word, -1) === 'a') { $gendered_words[] = substr($word, 0, -1) . 'o'; }
        if (substr($word, -2) === 'ão') { $gendered_words[] = substr($word, 0, -2) . 'ã'; $gendered_words[] = substr($word, 0, -2) . 'ões'; }
    }
    return array_unique($gendered_words);
}

function containsRestrictedWords($content, $restricted_words) {
    $normalized_content = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $content));
    foreach ($restricted_words as $word) {
        $normalized_word = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $word));
        if (strpos($normalized_content, $normalized_word) !== false) {
            return true;
        }
    }
    return false;
}

$restricted_words = generateGenderVariants($base_restricted_words);

if (containsRestrictedWords($newContent, $restricted_words)) {
    echo json_encode(['success' => false, 'message' => 'Sua resposta contém palavras restritas e não pode ser enviada.']);
    exit;
}

// --- LÓGICA DE ATUALIZAÇÃO DO BANCO DE DADOS ---

try {
    // 1. Verifica se a resposta pertence ao usuário logado
    $query = "SELECT user_id FROM replies WHERE id = ?";
    $stmt = $pdo->prepare($query);
    $stmt->execute([$replyId]);
    $reply = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$reply || $reply['user_id'] != $user_id) {
        echo json_encode(['success' => false, 'message' => 'Você não tem permissão para editar esta resposta.']);
        exit;
    }

    // 2. Atualiza o conteúdo da resposta
    $updateQuery = "UPDATE replies SET content = ? WHERE id = ?";
    $updateStmt = $pdo->prepare($updateQuery);
    $updateStmt->execute([$newContent, $replyId]);

    // 3. Retorna uma resposta de sucesso
    echo json_encode(['success' => true, 'message' => 'Resposta editada com sucesso.']);

} catch (PDOException $e) {
    // Em caso de erro no banco de dados, retorna uma mensagem de erro
    echo json_encode(['success' => false, 'message' => 'Erro ao editar a resposta: ' . $e->getMessage()]);
}

exit;
?>