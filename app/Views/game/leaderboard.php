<section class="section">
    <div class="container">
        <h1 class="title is-2 has-text-centered"><?= $title ?></h1>

        <div class="buttons is-centered mb-5">
            <a href="/game" class="button is-info">Retour au menu</a>
        </div>

        <!-- Facile - 3 paires -->
        <h2 class="title is-4">Facile - 3 paires</h2>
        <?php if (empty($scores3)): ?>
            <p>Aucun score enregistré</p>
        <?php else: ?>
            <table border="1" cellpadding="5" cellspacing="0">
                <tr>
                    <th>Position</th>
                    <th>Coups</th>
                    <th>Date</th>
                </tr>
                <?php foreach ($scores3 as $index => $score): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td><?= $score['moves'] ?></td>
                        <td><?= $score['date'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>

        <br><br>

        <!-- Moyen - 6 paires -->
        <h2 class="title is-4">Moyen - 6 paires</h2>
        <?php if (empty($scores6)): ?>
            <p>Aucun score enregistré</p>
        <?php else: ?>
            <table border="1" cellpadding="5" cellspacing="0">
                <tr>
                    <th>Position</th>
                    <th>Coups</th>
                    <th>Date</th>
                </tr>
                <?php foreach ($scores6 as $index => $score): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td><?= $score['moves'] ?></td>
                        <td><?= $score['date'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>

        <br><br>

        <!-- Difficile - 12 paires -->
        <h2 class="title is-4">Difficile - 12 paires</h2>
        <?php if (empty($scores12)): ?>
            <p>Aucun score enregistré</p>
        <?php else: ?>
            <table border="1" cellpadding="5" cellspacing="0">
                <tr>
                    <th>Position</th>
                    <th>Coups</th>
                    <th>Date</th>
                </tr>
                <?php foreach ($scores12 as $index => $score): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td><?= $score['moves'] ?></td>
                        <td><?= $score['date'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>
    </div>
</section>
