<!-- Game Page - Simple Handmade Design -->
<div style="background: #fff; padding: 20px; font-family: 'Courier New', monospace;">
    <div style="max-width: 900px; margin: 0 auto;">

        <!-- Header -->
        <div style="text-align: center; margin-bottom: 30px;">
            <h1 style="font-size: 32px; font-weight: bold; margin: 0 0 20px 0; text-transform: uppercase;">
                <?= $title ?>
            </h1>

            <!-- Stats -->
            <div style="display: flex; justify-content: center; gap: 15px; flex-wrap: wrap; margin-bottom: 20px;">
                <div style="border: 3px solid #000; padding: 10px 20px; background: #fff;">
                    <div style="font-size: 11px; font-weight: bold; margin-bottom: 5px;">COUPS</div>
                    <div style="font-size: 24px; font-weight: bold;"><?= $moves ?></div>
                </div>

                <div style="border: 3px solid #000; padding: 10px 20px; background: #fff;">
                    <div style="font-size: 11px; font-weight: bold; margin-bottom: 5px;">PAIRES</div>
                    <div style="font-size: 24px; font-weight: bold;"><?= count($matched) / 2 ?> / <?= $pairs ?></div>
                </div>

                <div style="border: 3px solid #000; padding: 10px 20px; background: #fff;">
                    <div style="font-size: 11px; font-weight: bold; margin-bottom: 5px;">PROGRESSION</div>
                    <div style="font-size: 24px; font-weight: bold;"><?= round((count($matched) / count($cards)) * 100) ?>%</div>
                </div>
            </div>

            <!-- Progress Bar -->
            <div style="border: 2px solid #000; height: 20px; background: #fff; max-width: 500px; margin: 0 auto;">
                <div style="background: #000; height: 100%; width: <?= round((count($matched) / count($cards)) * 100) ?>%;"></div>
            </div>
        </div>

        <?php if (count($matched) === count($cards)): ?>
            <!-- Victory -->
            <div style="border: 5px solid #000; padding: 40px; text-align: center; background: #fff;">
                <div style="font-size: 60px; margin-bottom: 20px;">★</div>
                <h2 style="font-size: 36px; font-weight: bold; margin: 0 0 15px 0;">VICTOIRE</h2>
                <p style="font-size: 18px; margin: 0 0 30px 0;">
                    Vous avez trouvé toutes les paires en <strong><?= $moves ?></strong> coups
                </p>

                <div style="display: flex; justify-content: center; gap: 15px; flex-wrap: wrap;">
                    <a href="/game/play?pairs=<?= $pairs ?>&reset=1"
                       style="display: inline-block; border: 3px solid #000; padding: 12px 24px; background: #000; color: #fff; text-decoration: none; font-weight: bold; font-size: 14px;">
                        ↻ REJOUER
                    </a>
                    <a href="/game"
                       style="display: inline-block; border: 3px solid #000; padding: 12px 24px; background: #fff; color: #000; text-decoration: none; font-weight: bold; font-size: 14px;">
                        ← MENU
                    </a>
                </div>
            </div>

        <?php else: ?>
            <!-- Game Grid -->
            <div style="margin-bottom: 30px;">
                <div class="simple-grid-<?= $pairs ?>">
                    <?php foreach ($cards as $card): ?>
                        <?php
                        $isFlipped = in_array($card['id'], $flipped);
                        $isMatched = in_array($card['id'], $matched);
                        $showValue = $isFlipped || $isMatched;
                        ?>

                        <?php if ($showValue): ?>
                            <!-- Visible Card -->
                            <div style="border: 4px solid #000; aspect-ratio: 1; display: flex; align-items: center; justify-content: center; font-size: 40px; background: <?= $isMatched ? '#000' : '#fff' ?>; color: <?= $isMatched ? '#fff' : '#000' ?>;">
                                <?= htmlspecialchars($card['value']) ?>
                            </div>
                        <?php else: ?>
                            <!-- Hidden Card -->
                            <a href="/game/play?pairs=<?= $pairs ?>&card=<?= $card['id'] ?>"
                               style="border: 4px solid #000; aspect-ratio: 1; display: flex; align-items: center; justify-content: center; font-size: 50px; font-weight: bold; background: #fff; color: #000; text-decoration: none;">
                                ?
                            </a>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Buttons -->
            <div style="display: flex; justify-content: center; gap: 10px; flex-wrap: wrap;">
                <a href="/game/play?pairs=<?= $pairs ?>&reset=1"
                   style="border: 3px solid #000; padding: 10px 20px; background: #fff; color: #000; text-decoration: none; font-weight: bold; font-size: 13px;">
                    ↻ NOUVELLE PARTIE
                </a>
                <a href="/game/leaderboard"
                   style="border: 3px solid #000; padding: 10px 20px; background: #fff; color: #000; text-decoration: none; font-weight: bold; font-size: 13px;">
                    ★ CLASSEMENT
                </a>
                <a href="/game"
                   style="border: 3px solid #000; padding: 10px 20px; background: #fff; color: #000; text-decoration: none; font-weight: bold; font-size: 13px;">
                    ← MENU
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
/* Simple Grid - No animations */
.simple-grid-3 {
    display: grid;
    grid-template-columns: repeat(3, 100px);
    gap: 10px;
    justify-content: center;
}

.simple-grid-6 {
    display: grid;
    grid-template-columns: repeat(4, 100px);
    gap: 10px;
    justify-content: center;
}

.simple-grid-12 {
    display: grid;
    grid-template-columns: repeat(6, 100px);
    gap: 10px;
    justify-content: center;
}

@media (max-width: 640px) {
    .simple-grid-6 {
        grid-template-columns: repeat(3, 90px);
        gap: 8px;
    }

    .simple-grid-12 {
        grid-template-columns: repeat(4, 80px);
        gap: 6px;
    }
}

/* Simple hover - just opacity */
a:hover {
    opacity: 0.7;
}
</style>
