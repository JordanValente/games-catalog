<?php
session_start();
require_once __DIR__ . '/../services/games.php';

$games = getAllGames();

// On récupère l'ID du dernier jeu tiré (ou null si aucun)
$lastId = $_SESSION['last_random_id'] ?? null;

do {
    $game = $games[array_rand($games)];
} while ($lastId !== null && $game['id'] === $lastId);

// On mémorise le nouvel ID pour la prochaine fois
$_SESSION['last_random_id'] = $game['id'];

header('Location: /games/' . $game['id']);
exit;
