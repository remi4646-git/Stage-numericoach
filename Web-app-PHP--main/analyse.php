<?php
header("Content-Type: application/json");

//  CLÉ API 

$apiKey = "AIzaSyAG40lUnQFSRT4FtZbFoCMPsSKF65UojkM"; 

// Vérification de base de la clé (pour l'exemple)
if ($apiKey === "AIzaXXXXXXXXXXXXXXXXX") {
    http_response_code(500);
    echo json_encode(["error" => "Erreur de configuration: Veuillez remplacer VOTRE_CLE_API_ICI par votre clé réelle."]);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);

if (!isset($input['message']) || empty(trim($input['message']))) {
    http_response_code(400);
    echo json_encode(["error" => "Aucun message fourni"]);
    exit;
}

$message = trim($input['message']);

// . CONFIGURATION DU PROMPT ET DE L'API 
$systemPrompt = "Tu es un analyste. Analyse le message suivant pour déterminer l'urgence et le sentiment.
Réponds UNIQUEMENT avec un objet JSON brut (pas de markdown \`\`\`json ... \`\`\`) contenant :
- degreeUrgency: 'low', 'medium', 'high'
- sentimentAnalyses: 'positive', 'neutral', 'negative' (pour correspondre au schéma JS attendu)
Message à analyser : ";

$model = "gemini-2.5-flash"; 

$url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key=" . $apiKey;

// Structure l'API Gemini
$data = [
    "contents" => [
        [
            "parts" => [
                ["text" => $systemPrompt . $message]
            ]
        ]
    ],
    "generationConfig" => [ 
        "responseMimeType" => "application/json" // Force Gemini à renvoyer du JSON
    ]
];

// Envoie de la requete
$options = [
    "http" => [
        "header"  => "Content-Type: application/json\r\n",
        "method"  => "POST",
        "content" => json_encode($data),
        "ignore_errors" => true 
    ]
];

$context = stream_context_create($options);
$response = file_get_contents($url, false, $context);

if ($response === false) {
    http_response_code(500);
    echo json_encode(["error" => "Erreur de connexion (file_get_contents)"]);
    exit;
}

$decodedResponse = json_decode($response, true);

//  TRAITEMENT DE LA RÉPONSE 

// Vérifier si l'API a renvoyé une erreur 

if (isset($decodedResponse['error'])) {
    http_response_code(isset($decodedResponse['error']['code']) ? $decodedResponse['error']['code'] : 500);
    echo json_encode(["error" => "Erreur API : " . $decodedResponse['error']['message']]);
    exit;
}

// L'API renvoie une structure complexe, on va chercher le texte généré
if (isset($decodedResponse['candidates'][0]['content']['parts'][0]['text'])) {
    $rawText = $decodedResponse['candidates'][0]['content']['parts'][0]['text'];
    
    // On décode le JSON généré par l'IA
    $aiJson = json_decode($rawText, true);
    
    if ($aiJson) {
        
        echo json_encode($aiJson);
    } else {
        
        http_response_code(500);
        echo json_encode(["error" => "L'IA n'a pas renvoyé du JSON valide", "raw" => $rawText]);
    }
} else {
    
    http_response_code(500);
    echo json_encode(["error" => "Structure réponse API inattendue", "details" => $decodedResponse]);
}

?>