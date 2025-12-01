<?php
/**
 * Layout principal
 * -----------------
 * Ce fichier définit la structure HTML commune à toutes les pages.
 * Il inclut dynamiquement le contenu spécifique à chaque vue via la variable $content.
 */
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">

  <!-- Titre de la page (sécurisé avec htmlspecialchars, valeur par défaut si non défini) -->
  <title><?= isset($title) ? htmlspecialchars($title, ENT_QUOTES, 'UTF-8') : 'Mini MVC' ?></title>

  <!-- Bonne pratique : rendre le site responsive -->
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- Font Awesome pour les icônes -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <!-- Fichier CSS personnalisé -->
  <link rel="stylesheet" href="/assets/global.css">

  <!-- Extra CSS -->
  <?php if (isset($extra_css) && is_array($extra_css)): ?>
      <?php foreach ($extra_css as $css): ?>
          <link rel="stylesheet" href="<?= htmlspecialchars($css, ENT_QUOTES, 'UTF-8') ?>">
      <?php endforeach; ?>
  <?php endif; ?>

</head>
<body class="bg-gray-50">
  <!-- Menu de navigation global -->
  <nav class="bg-gradient-to-r from-indigo-600 to-purple-600 shadow-lg sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex justify-between h-16">
        <div class="flex items-center">
          <a href="/" class="flex items-center space-x-2 text-white font-bold text-xl">
            <i class="fas fa-brain text-2xl"></i>
            <span>Memory Game</span>
          </a>
        </div>

        <div class="hidden md:flex items-center space-x-8">
          <a href="/" class="text-white hover:text-yellow-300 transition duration-300 flex items-center space-x-2">
            <i class="fas fa-home"></i>
            <span>Accueil</span>
          </a>
          <a href="/game" class="text-white hover:text-yellow-300 transition duration-300 flex items-center space-x-2">
            <i class="fas fa-gamepad"></i>
            <span>Jouer</span>
          </a>
        </div>

        <!-- Mobile menu button -->
        <div class="md:hidden flex items-center">
          <button id="mobile-menu-button" class="text-white hover:text-yellow-300 focus:outline-none">
            <i class="fas fa-bars text-2xl"></i>
          </button>
        </div>
      </div>
    </div>

    <!-- Mobile menu -->
    <div id="mobile-menu" class="hidden md:hidden bg-indigo-700">
      <div class="px-2 pt-2 pb-3 space-y-1">
        <a href="/" class="block px-3 py-2 text-white hover:bg-indigo-800 rounded-md flex items-center space-x-2">
          <i class="fas fa-home"></i>
          <span>Accueil</span>
        </a>
        <a href="/game" class="block px-3 py-2 text-white hover:bg-indigo-800 rounded-md flex items-center space-x-2">
          <i class="fas fa-gamepad"></i>
          <span>Jouer</span>
        </a>
      </div>
    </div>
  </nav>

  <script>
    // Script pour le menu burger responsive
    document.addEventListener('DOMContentLoaded', () => {
      const mobileMenuButton = document.getElementById('mobile-menu-button');
      const mobileMenu = document.getElementById('mobile-menu');

      if (mobileMenuButton && mobileMenu) {
        mobileMenuButton.addEventListener('click', () => {
          mobileMenu.classList.toggle('hidden');
        });
      }
    });
  </script>

  <!-- Contenu principal injecté depuis BaseController -->
  <main>
    <?= $content ?>
  </main>
</body>
</html>
