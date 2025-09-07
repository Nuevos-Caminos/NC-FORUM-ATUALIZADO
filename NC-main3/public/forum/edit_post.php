<?php
session_start();
include('db.php');

// Define a resposta como JSON
header('Content-Type: application/json');

// --- VALIDAÇÃO ---
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Usuário não autenticado.']);
    exit;
}

if (!isset($_POST['id'], $_POST['content'], $_POST['tag_id'])) {
    echo json_encode(['success' => false, 'message' => 'Dados de edição incompletos.']);
    exit;
}

$post_id = $_POST['id'];
$content = trim($_POST['content']);
$tag_id = $_POST['tag_id'];
$user_id = $_SESSION['user_id'];

if (empty($content)) {
    echo json_encode(['success' => false, 'message' => 'O conteúdo da publicação não pode estar vazio.']);
    exit;
}

// --- PALAVRAS RESTRITAS ---
$base_restricted_words = [
    // Português
    'burro','idiota','estúpido','imbecil','otário','babaca','vagabundo','desgraçado','miserável',
    'merda','porra','caralho','puta','piranha','bosta','cuzão','arrombado','corno','chifrudo',
    'cretino','trouxa','mané','palhaço','besta','lesma','inútil','incompetente',
    'safado','canalha','vagabunda','malandro','bandido','ladrão',
    'viado','bixa','boiola','macaco','negro','feia','gorda','cu',

    // Espanhol
    'idiota','estúpido','imbécil','pendejo','cabron','gilipollas','coño','mierda','puta', 
    'zorra','perra','maldito','desgraciado','maricón','huevón','cabrón','tonto','bobo',
    'cretino','capullo','subnormal','basura','marica','negro','moreno','fea','gorda',

    // Inglês
    'idiot','stupid','dumb','moron','bastard','jerk','asshole','crap','shit','fuck','bitch', 
    'slut','whore','dick','prick','freak','scumbag','retard','wanker','loser','failure','fool',
    'dork','tool','faggot','queer','nigger','blackie','ugly','fat'
];

function generateGenderVariants($words) {
    $gendered_words = $words;
    foreach ($words as $word) {
        if (substr($word, -1) === 'o') { $gendered_words[] = substr($word, 0, -1) . 'a'; }
        if (substr($word, -1) === 'a') { $gendered_words[] = substr($word, 0, -1) . 'o'; }
        if (substr($word, -2) === 'ão') { 
            $gendered_words[] = substr($word, 0, -2) . 'ã'; 
            $gendered_words[] = substr($word, 0, -2) . 'ões'; 
        }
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

if (containsRestrictedWords($content, $restricted_words)) {
    echo json_encode(['success' => false, 'message' => 'Sua publicação contém palavras restritas e não pode ser enviada.']);
    exit;
}

// --- ATUALIZAÇÃO NO BANCO ---
try {
    $query = "SELECT user_id FROM posts WHERE id = ?";
    $stmt = $pdo->prepare($query);
    $stmt->execute([$post_id]);
    $post = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$post || $post['user_id'] != $user_id) {
        echo json_encode(['success' => false, 'message' => 'Você não tem permissão para editar este post.']);
        exit;
    }

    $updateQuery = "UPDATE posts SET content = ?, tag_id = ? WHERE id = ?";
    $updateStmt = $pdo->prepare($updateQuery);
    $updateStmt->execute([$content, $tag_id, $post_id]);

    if ($updateStmt->rowCount() > 0) {
        echo json_encode(['success' => true, 'message' => 'Publicação editada com sucesso!']);
    } else {
        echo json_encode(['success' => true, 'message' => 'Nenhuma alteração foi detectada.']);
    }

} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Erro ao editar a publicação: ' . $e->getMessage()]);
}

exit;
?>
