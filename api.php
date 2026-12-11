<?php
// Mini API JSON : php -S localhost:8000 api.php puis http://localhost:8000

$chemin = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');

// La page web (index.html) est servie telle quelle par le serveur PHP.
if ($chemin === '' || is_file(__DIR__ . '/' . $chemin)) {
    return false;
}

$capteurs = [
    ['id' => 1, 'nom' => 'Température salle S206', 'valeur' => 21.5, 'unite' => '°C', 'actif' => true],
    ['id' => 2, 'nom' => 'Humidité salle S206', 'valeur' => 48, 'unite' => '%', 'actif' => true],
    ['id' => 3, 'nom' => 'CO2 salle S206', 'valeur' => 820, 'unite' => 'ppm', 'actif' => false],
    ['id' => 4, 'nom' => 'Luminosité salle S206', 'valeur' => 350, 'unite' => 'lx', 'actif' => true],
];

// On prévient le client que la réponse est du JSON (sinon PHP envoie text/html).
header('Content-Type: application/json; charset=utf-8');

// GET /capteurs -> toute la liste
if ($chemin === 'capteurs') {
    echo json_encode($capteurs);
    exit;
}

// GET /capteurs/2 -> un seul capteur
// preg_match accepte seulement "capteurs/" suivi de chiffres (refuse "capteurs/2abc" ou "capteurs/2/x").
preg_match('#^capteurs/(\d+)$#', $chemin, $m);
$id = (int) ($m[1] ?? 0);
foreach ($capteurs as $c) {
    if ($c['id'] === $id) {
        echo json_encode($c);
        exit;
    }
}

// Sinon : erreur 404
http_response_code(404);
echo json_encode(['erreur' => 'capteur introuvable']);
