<?php

namespace App\Controllers;
use App\Classes\Card;
use App\Classes\Leaderboard;
use Core\BaseController;

class GameController extends BaseController{
    public function index(){
        $this->render('game/index', [
            'title' => 'Bienvenue sur le jeux memory'
        ]);
    }

    public function leaderboard()
    {
        $leaderboard = new Leaderboard();

        $this->render('game/leaderboard', [
            'title' => 'Classement',
            'scores3' => $leaderboard->getTopScores(3, 10),
            'scores6' => $leaderboard->getTopScores(6, 10),
            'scores12' => $leaderboard->getTopScores(12, 10)
        ]);
    }
    public function play()
    {
        session_start();

        // Récupère le nombre de paires depuis l'URL, ou depuis la session, sinon 6 par défaut
        $pairsCount = $_GET['pairs'] ?? $_SESSION['pairs'] ?? 6;
        $pairsCount = (int)$pairsCount;

        // Détecte si le nombre de paires a changé
        $pairsChanged = isset($_SESSION['pairs']) && $_SESSION['pairs'] != $pairsCount;

        // Si c'est une nouvelle partie, on réinitialise tout
        if (!isset($_SESSION['cards']) || isset($_GET['reset']) || $pairsChanged) {
            $_SESSION['cards'] = $this->generateCards($pairsCount);
            $_SESSION['flipped'] = [];
            $_SESSION['matched'] = [];
            $_SESSION['moves'] = 0;
            $_SESSION['pairs'] = $pairsCount; // Sauvegarde le nombre de paires
            $_SESSION['game_saved'] = false; // Reset du flag de sauvegarde
        }

        // Si on clique sur une carte
        if (isset($_GET['card'])) {
            $cardId = $_GET['card'];
            $this->handleCardClick($cardId);
        }

        // Vérifie si la partie est terminée et sauvegarde le score
        $gameWon = count($_SESSION['matched']) === count($_SESSION['cards']);
        if ($gameWon && !($_SESSION['game_saved'] ?? false)) {
            $leaderboard = new Leaderboard();
            $leaderboard->saveScore($_SESSION['pairs'], $_SESSION['moves']);
            $_SESSION['game_saved'] = true; // Marque comme sauvegardé
        }

        // Affiche la vue
        $this->render('game/play', [
            'title' => 'Jeu Memory',
            'cards' => $_SESSION['cards'],
            'flipped' => $_SESSION['flipped'],
            'matched' => $_SESSION['matched'],
            'moves' => $_SESSION['moves'],
            'pairs' => $_SESSION['pairs']
        ]);


    }
    private function generateCards($pairsCount)
    {
        // Liste de tous les emojis possibles
        $allValues = ['🐱', '🐶', '🐦', '🐠', '🐰', '🐴', '🐘', '🦁', '🐯', '🐼', '🐨', '🐧'];

        // Prend seulement le nombre demandé
        $selectedValues = array_slice($allValues, 0, $pairsCount);

        // Crée les paires de cartes
        $cards = [];
        foreach ($selectedValues as $value) {
            // Première carte de la paire
            $cards[] = new Card(uniqid('card-'), $value);
            // Deuxième carte de la paire
            $cards[] = new Card(uniqid('card-'), $value);
        }

        // Mélange les cartes
        shuffle($cards);

        // Convertit tous les objets Card en tableaux
        return array_map(function($card) {
            return $card->toArray();
        }, $cards);
    }
    private function handleCardClick($cardId)
    {
        // Si la carte est déjà trouvée ou déjà retournée, on ne fait rien
        if (in_array($cardId, $_SESSION['matched']) || in_array($cardId, $_SESSION['flipped'])) {
            return;
        }

        // Si on a déjà 2 cartes retournées, on les vérifie d'abord
        if (count($_SESSION['flipped']) == 2) {
            // Récupère les 2 cartes
            $card1 = $this->findCard($_SESSION['flipped'][0]);
            $card2 = $this->findCard($_SESSION['flipped'][1]);

            // Si elles ont la même valeur = PAIRE TROUVÉE !
            if ($card1['value'] === $card2['value']) {
                $_SESSION['matched'][] = $_SESSION['flipped'][0];
                $_SESSION['matched'][] = $_SESSION['flipped'][1];
            }

            // Réinitialise les cartes retournées pour le prochain tour
            $_SESSION['flipped'] = [];
        }

        // Retourne la nouvelle carte cliquée
        $_SESSION['flipped'][] = $cardId;

        // Incrémente les coups seulement quand on retourne la première carte d'une paire
        if (count($_SESSION['flipped']) == 1) {
            $_SESSION['moves']++;
        }
    }
    private function findCard($cardId)
    {
        foreach ($_SESSION['cards'] as $card) {
            if ($card['id'] === $cardId) {
                return $card;
            }
        }
        return null;
    }
}