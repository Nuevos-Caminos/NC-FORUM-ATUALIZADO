<?php
header("Content-Type: application/json; charset=UTF-8");

if (!isset($_POST['text']) || !isset($_POST['lang'])) {
    echo json_encode([
        "success" => false,
        "error" => "Parâmetros ausentes."
    ]);
    exit;
}

$text = trim($_POST['text']);
$lang = trim($_POST['lang']);

if ($text === "") {
    echo json_encode([
        "success" => false,
        "error" => "Texto vazio."
    ]);
    exit;
}

$apiUrl = "https://libretranslate.de/translate";

// Prepara os dados para enviar ao servidor
$data = [
    "q" => $text,
    "source" => "auto",
    "target" => $lang,
    "format" => "text"
];

// Faz a requisição POST
$curl = curl_init($apiUrl);
curl_setopt($curl, CURLOPT_POST, true);
curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($data));
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($curl);

if (curl_errno($curl)) {
    echo json_encode([
        "success" => false,
        "error" => curl_error($curl)
    ]);
    curl_close($curl);
    exit;
}

curl_close($curl);

$result = json_decode($response, true);

// Verifica se veio resposta válida
if (isset($result['translatedText'])) {
    echo json_encode([
        "success" => true,
        "translated" => $result['translatedText']
    ]);
} else {
    echo json_encode([
        "success" => false,
        "error" => "Erro ao traduzir."
    ]);
}
?>
