<div class="game-center">
    <h1>Game Center</h1>

    <form action="/game/play" method="GET">
        <select name="pairs">
            <option value="3">Facile - 3 paires</option>
            <option value="6" selected>Moyen - 6 paires</option>
            <option value="12">Difficile - 12 paires</option>
        </select>

        <button type="submit">Jouer</button>
    </form>

    <a href="/game/leaderboard" class="leaderboard-link">Classement</a>
</div>
