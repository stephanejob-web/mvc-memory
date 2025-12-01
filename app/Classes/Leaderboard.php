<?php

namespace App\Classes;

class Leaderboard
{
    private string $filePath;

    public function __construct()
    {
        $this->filePath = __DIR__ . '/../../data/scores.txt';
    }

    // Sauvegarder un score
    public function saveScore(int $pairs, int $moves): void
    {
        $score = $pairs . '|' . $moves . '|' . date('Y-m-d H:i:s') . PHP_EOL;
        file_put_contents($this->filePath, $score, FILE_APPEND);
    }

    // Récupérer les meilleurs scores pour un niveau
    public function getTopScores(int $pairs, int $limit = 10): array
    {
        if (!file_exists($this->filePath)) {
            return [];
        }

        $lines = file($this->filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if (!$lines) {
            return [];
        }

        $scores = [];
        foreach ($lines as $line) {
            $parts = explode('|', $line);
            if (count($parts) === 3 && (int)$parts[0] === $pairs) {
                $scores[] = [
                    'pairs' => (int)$parts[0],
                    'moves' => (int)$parts[1],
                    'date' => $parts[2]
                ];
            }
        }

        // Trier par nombre de coups (du plus petit au plus grand)
        usort($scores, function($a, $b) {
            return $a['moves'] - $b['moves'];
        });

        return array_slice($scores, 0, $limit);
    }
}
