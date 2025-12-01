<?php
/**
 * Vue : Page d'accueil
 * ---------------------
 * Cette vue reçoit une variable $title optionnelle
 * transmise par le HomeController.
 */
?>

<!-- Hero Section -->
<section class="relative bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-500 text-white overflow-hidden">
  <!-- Background Pattern -->
  <div class="absolute inset-0 opacity-10">
    <div class="absolute transform rotate-45 -left-20 top-20 w-96 h-96 bg-white rounded-full"></div>
    <div class="absolute transform -rotate-45 right-20 bottom-20 w-80 h-80 bg-white rounded-full"></div>
  </div>

  <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 md:py-32">
    <div class="text-center">
      <!-- Badge Nouveau -->
      <div class="mb-6 inline-block animate-bounce">
        <span class="inline-flex items-center space-x-2 bg-yellow-400 text-gray-900 px-6 py-3 rounded-full font-bold shadow-lg border-2 border-yellow-300">
          <i class="fas fa-mobile-alt text-xl animate-pulse"></i>
          <span>NOUVEAU</span>
          <span class="mx-2">|</span>
          <span class="font-normal">Application mobile React Native disponible !</span>
        </span>
      </div>

      <!-- Title -->
      <h1 class="text-5xl md:text-7xl font-extrabold mb-6 leading-tight">
        Boostez votre mémoire<br>
        <span class="text-yellow-300">en vous amusant !</span>
      </h1>

      <!-- Subtitle -->
      <p class="text-xl md:text-2xl mb-10 text-gray-100 max-w-3xl mx-auto">
        Le jeu n°1 pour entraîner votre cerveau au quotidien.
      </p>

      <!-- CTA Button -->
      <div class="flex flex-col sm:flex-row items-center justify-center space-y-4 sm:space-y-0 sm:space-x-4">
        <a href="/game" class="group relative inline-flex items-center space-x-3 bg-yellow-400 hover:bg-yellow-500 text-gray-900 px-8 py-4 rounded-full font-bold text-lg shadow-2xl transform hover:scale-105 transition duration-300">
          <i class="fas fa-play text-xl"></i>
          <span>COMMENCER À JOUER</span>
          <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs px-2 py-1 rounded-full">Gratuit !</span>
        </a>
      </div>

      <p class="text-sm mt-4 text-gray-200 opacity-75">Aucune inscription requise</p>
    </div>
  </div>

  <!-- Wave Divider -->
  <div class="absolute bottom-0 left-0 right-0">
    <svg viewBox="0 0 1440 120" fill="none" xmlns="http://www.w3.org/2000/svg">
      <path d="M0,64L80,69.3C160,75,320,85,480,80C640,75,800,53,960,48C1120,43,1280,53,1360,58.7L1440,64L1440,120L1360,120C1280,120,1120,120,960,120C800,120,640,120,480,120C320,120,160,120,80,120L0,120Z" fill="#F9FAFB"/>
    </svg>
  </div>
</section>

<!-- Social Proof -->
<section class="py-8 bg-gray-50">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <p class="text-center text-sm font-bold text-gray-500 uppercase tracking-wider mb-4">
      Rejoignez des milliers de joueurs heureux
    </p>
    <div class="flex flex-wrap justify-center gap-4">
      <span class="inline-flex items-center space-x-2 bg-white px-4 py-2 rounded-full shadow-md">
        <i class="fas fa-star text-yellow-400"></i>
        <span class="font-semibold">4.9/5 sur l'App Store</span>
      </span>
      <span class="inline-flex items-center space-x-2 bg-white px-4 py-2 rounded-full shadow-md">
        <i class="fas fa-user-check text-green-500"></i>
        <span class="font-semibold">+10,000 Joueurs</span>
      </span>
    </div>
  </div>
</section>

<!-- Features Section -->
<section class="py-20 bg-gray-50">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid md:grid-cols-2 gap-12 items-center">
      <div>
        <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">
          Pourquoi choisir <span class="text-indigo-600">Memory</span> ?
        </h2>
        <p class="text-xl text-gray-600 mb-8">
          Plus qu'un simple jeu, c'est votre dose quotidienne de stimulation mentale.
        </p>

        <!-- Feature List -->
        <div class="space-y-6">
          <div class="flex items-start space-x-4">
            <div class="flex-shrink-0">
              <div class="w-14 h-14 bg-indigo-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-brain text-2xl text-indigo-600"></i>
              </div>
            </div>
            <div>
              <h3 class="text-xl font-bold text-gray-900 mb-1">Améliorez votre concentration</h3>
              <p class="text-gray-600">Un entraînement régulier pour garder l'esprit vif et alerte.</p>
            </div>
          </div>

          <div class="flex items-start space-x-4">
            <div class="flex-shrink-0">
              <div class="w-14 h-14 bg-green-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-smile-beam text-2xl text-green-600"></i>
              </div>
            </div>
            <div>
              <h3 class="text-xl font-bold text-gray-900 mb-1">Détente garantie</h3>
              <p class="text-gray-600">L'équilibre parfait entre challenge et relaxation après une longue journée.</p>
            </div>
          </div>

          <div class="flex items-start space-x-4">
            <div class="flex-shrink-0">
              <div class="w-14 h-14 bg-yellow-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-chart-line text-2xl text-yellow-600"></i>
              </div>
            </div>
            <div>
              <h3 class="text-xl font-bold text-gray-900 mb-1">Suivez vos progrès</h3>
              <p class="text-gray-600">Visualisez votre évolution et battez vos propres records.</p>
            </div>
          </div>
        </div>
      </div>

      <div class="flex justify-center">
        <div class="relative">
          <div class="absolute inset-0 bg-gradient-to-r from-indigo-400 to-purple-400 rounded-3xl transform rotate-6 opacity-20"></div>
          <img src="https://images.unsplash.com/photo-1516589091380-5d8e87df6999?w=600&h=600&fit=crop"
               alt="Memory Game"
               class="relative rounded-3xl shadow-2xl w-full max-w-md">
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Testimonials Section -->
<section class="py-20 bg-white">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center mb-16">
      <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">Ce que disent nos joueurs</h2>
      <p class="text-xl text-gray-600">Des milliers de personnes améliorent leur mémoire chaque jour</p>
    </div>

    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
      <!-- Testimonial 1 -->
      <div class="bg-gradient-to-br from-indigo-50 to-purple-50 rounded-2xl p-6 shadow-lg hover:shadow-2xl transform hover:-translate-y-2 transition duration-300">
        <div class="flex items-center space-x-4 mb-4">
          <img src="https://i.pravatar.cc/150?img=32" alt="Sophie" class="w-16 h-16 rounded-full border-4 border-white shadow-md">
          <div>
            <h4 class="font-bold text-gray-900">Sophie M.</h4>
            <p class="text-sm text-gray-600">Professeure</p>
          </div>
        </div>
        <div class="flex mb-3">
          <i class="fas fa-star text-yellow-400"></i>
          <i class="fas fa-star text-yellow-400"></i>
          <i class="fas fa-star text-yellow-400"></i>
          <i class="fas fa-star text-yellow-400"></i>
          <i class="fas fa-star text-yellow-400"></i>
        </div>
        <p class="text-gray-700 italic leading-relaxed">
          "Incroyable ! J'utilise Memory depuis 3 mois et j'ai vraiment constaté une amélioration de ma concentration au travail. Je le recommande à tous mes collègues !"
        </p>
        <p class="text-xs text-gray-500 mt-3">Il y a 2 semaines</p>
      </div>

      <!-- Testimonial 2 -->
      <div class="bg-gradient-to-br from-green-50 to-teal-50 rounded-2xl p-6 shadow-lg hover:shadow-2xl transform hover:-translate-y-2 transition duration-300">
        <div class="flex items-center space-x-4 mb-4">
          <img src="https://i.pravatar.cc/150?img=12" alt="Marc" class="w-16 h-16 rounded-full border-4 border-white shadow-md">
          <div>
            <h4 class="font-bold text-gray-900">Marc L.</h4>
            <p class="text-sm text-gray-600">Retraité</p>
          </div>
        </div>
        <div class="flex mb-3">
          <i class="fas fa-star text-yellow-400"></i>
          <i class="fas fa-star text-yellow-400"></i>
          <i class="fas fa-star text-yellow-400"></i>
          <i class="fas fa-star text-yellow-400"></i>
          <i class="fas fa-star text-yellow-400"></i>
        </div>
        <p class="text-gray-700 italic leading-relaxed">
          "À 68 ans, je voulais garder mon cerveau actif. Cette app est parfaite ! Simple, efficace et vraiment addictive. Je joue tous les matins avec mon café."
        </p>
        <p class="text-xs text-gray-500 mt-3">Il y a 1 mois</p>
      </div>

      <!-- Testimonial 3 -->
      <div class="bg-gradient-to-br from-pink-50 to-rose-50 rounded-2xl p-6 shadow-lg hover:shadow-2xl transform hover:-translate-y-2 transition duration-300">
        <div class="flex items-center space-x-4 mb-4">
          <img src="https://i.pravatar.cc/150?img=47" alt="Julie" class="w-16 h-16 rounded-full border-4 border-white shadow-md">
          <div>
            <h4 class="font-bold text-gray-900">Julie R.</h4>
            <p class="text-sm text-gray-600">Étudiante</p>
          </div>
        </div>
        <div class="flex mb-3">
          <i class="fas fa-star text-yellow-400"></i>
          <i class="fas fa-star text-yellow-400"></i>
          <i class="fas fa-star text-yellow-400"></i>
          <i class="fas fa-star text-yellow-400"></i>
          <i class="fas fa-star text-yellow-400"></i>
        </div>
        <p class="text-gray-700 italic leading-relaxed">
          "Génial pour décompresser entre deux révisions ! L'app m'aide à rester concentrée pendant mes études. Les stats de progression sont super motivantes."
        </p>
        <p class="text-xs text-gray-500 mt-3">Il y a 3 jours</p>
      </div>

      <!-- Testimonial 4 -->
      <div class="bg-gradient-to-br from-blue-50 to-cyan-50 rounded-2xl p-6 shadow-lg hover:shadow-2xl transform hover:-translate-y-2 transition duration-300">
        <div class="flex items-center space-x-4 mb-4">
          <img src="https://i.pravatar.cc/150?img=68" alt="Thomas" class="w-16 h-16 rounded-full border-4 border-white shadow-md">
          <div>
            <h4 class="font-bold text-gray-900">Thomas D.</h4>
            <p class="text-sm text-gray-600">Chef d'entreprise</p>
          </div>
        </div>
        <div class="flex mb-3">
          <i class="fas fa-star text-yellow-400"></i>
          <i class="fas fa-star text-yellow-400"></i>
          <i class="fas fa-star text-yellow-400"></i>
          <i class="fas fa-star text-yellow-400"></i>
          <i class="far fa-star text-yellow-400"></i>
        </div>
        <p class="text-gray-700 italic leading-relaxed">
          "Une pause idéale dans ma journée de travail. 5 minutes suffisent pour se détendre tout en stimulant son cerveau. Excellent rapport qualité/prix !"
        </p>
        <p class="text-xs text-gray-500 mt-3">Il y a 1 semaine</p>
      </div>

      <!-- Testimonial 5 -->
      <div class="bg-gradient-to-br from-orange-50 to-amber-50 rounded-2xl p-6 shadow-lg hover:shadow-2xl transform hover:-translate-y-2 transition duration-300">
        <div class="flex items-center space-x-4 mb-4">
          <img src="https://i.pravatar.cc/150?img=5" alt="Camille" class="w-16 h-16 rounded-full border-4 border-white shadow-md">
          <div>
            <h4 class="font-bold text-gray-900">Camille B.</h4>
            <p class="text-sm text-gray-600">Maman de 2 enfants</p>
          </div>
        </div>
        <div class="flex mb-3">
          <i class="fas fa-star text-yellow-400"></i>
          <i class="fas fa-star text-yellow-400"></i>
          <i class="fas fa-star text-yellow-400"></i>
          <i class="fas fa-star text-yellow-400"></i>
          <i class="fas fa-star text-yellow-400"></i>
        </div>
        <p class="text-gray-700 italic leading-relaxed">
          "Mes enfants adorent jouer avec moi ! C'est devenu notre petit rituel du soir. Une activité ludique et éducative qu'on partage en famille."
        </p>
        <p class="text-xs text-gray-500 mt-3">Il y a 5 jours</p>
      </div>

      <!-- Testimonial 6 -->
      <div class="bg-gradient-to-br from-violet-50 to-fuchsia-50 rounded-2xl p-6 shadow-lg hover:shadow-2xl transform hover:-translate-y-2 transition duration-300">
        <div class="flex items-center space-x-4 mb-4">
          <img src="https://i.pravatar.cc/150?img=15" alt="Pierre" class="w-16 h-16 rounded-full border-4 border-white shadow-md">
          <div>
            <h4 class="font-bold text-gray-900">Pierre F.</h4>
            <p class="text-sm text-gray-600">Développeur</p>
          </div>
        </div>
        <div class="flex mb-3">
          <i class="fas fa-star text-yellow-400"></i>
          <i class="fas fa-star text-yellow-400"></i>
          <i class="fas fa-star text-yellow-400"></i>
          <i class="fas fa-star text-yellow-400"></i>
          <i class="fas fa-star text-yellow-400"></i>
        </div>
        <p class="text-gray-700 italic leading-relaxed">
          "Interface clean et intuitive. L'app est fluide, sans bugs. J'apprécie particulièrement le mode hors ligne. Un must-have sur mon téléphone !"
        </p>
        <p class="text-xs text-gray-500 mt-3">Il y a 2 jours</p>
      </div>
    </div>
  </div>
</section>

<!-- Mobile App Section -->
<section class="py-20 bg-gradient-to-br from-gray-900 to-gray-800 text-white relative overflow-hidden">
  <!-- Background Pattern -->
  <div class="absolute inset-0 opacity-5">
    <div class="absolute w-96 h-96 bg-white rounded-full -top-20 -left-20"></div>
    <div class="absolute w-80 h-80 bg-white rounded-full -bottom-20 -right-20"></div>
  </div>

  <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid md:grid-cols-2 gap-12 items-center">
      <div class="order-2 md:order-1 flex justify-center">
        <!-- iPhone Frame Container -->
        <div class="iphone-wrapper">
          <div class="iphone-glare"></div>
          <div class="iphone-screen">
            <video autoplay loop muted playsinline>
              <source src="/assets/app-demo.mp4" type="video/mp4">
              Votre navigateur ne supporte pas la lecture de vidéos.
            </video>
          </div>
        </div>
      </div>

      <div class="order-1 md:order-2">
        <h2 class="text-4xl md:text-5xl font-bold mb-6">
          Téléchargez l'Application <span class="text-yellow-400">Mobile</span>
        </h2>
        <p class="text-xl text-gray-300 mb-8">
          Emportez Memory partout avec vous ! Entraînez votre cerveau pendant vos pauses, dans les transports ou à la maison.
        </p>

        <!-- Mobile Features -->
        <div class="space-y-6 mb-10">
          <div class="flex items-start space-x-4">
            <div class="flex-shrink-0">
              <div class="w-12 h-12 bg-blue-500 rounded-lg flex items-center justify-center">
                <i class="fas fa-mobile-alt text-xl"></i>
              </div>
            </div>
            <div>
              <h4 class="font-bold text-lg mb-1">Jouez hors ligne</h4>
              <p class="text-gray-300">Aucune connexion internet requise une fois l'app téléchargée.</p>
            </div>
          </div>

          <div class="flex items-start space-x-4">
            <div class="flex-shrink-0">
              <div class="w-12 h-12 bg-red-500 rounded-lg flex items-center justify-center">
                <i class="fas fa-bell text-xl"></i>
              </div>
            </div>
            <div>
              <h4 class="font-bold text-lg mb-1">Rappels quotidiens</h4>
              <p class="text-gray-300">Recevez des notifications pour ne jamais manquer votre entraînement.</p>
            </div>
          </div>

          <div class="flex items-start space-x-4">
            <div class="flex-shrink-0">
              <div class="w-12 h-12 bg-green-500 rounded-lg flex items-center justify-center">
                <i class="fas fa-sync text-xl"></i>
              </div>
            </div>
            <div>
              <h4 class="font-bold text-lg mb-1">Synchronisation cloud</h4>
              <p class="text-gray-300">Vos scores et progrès synchronisés sur tous vos appareils.</p>
            </div>
          </div>
        </div>

        <!-- App Store Buttons -->
        <div class="flex flex-col sm:flex-row gap-4">
          <a href="#" class="inline-flex items-center justify-center space-x-3 bg-black hover:bg-gray-900 text-white px-6 py-3 rounded-xl font-semibold shadow-lg transform hover:scale-105 transition duration-300">
            <i class="fab fa-apple text-2xl"></i>
            <div class="text-left">
              <div class="text-xs">Télécharger sur</div>
              <div class="text-sm font-bold">App Store</div>
            </div>
          </a>
          <a href="#" class="inline-flex items-center justify-center space-x-3 bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-xl font-semibold shadow-lg transform hover:scale-105 transition duration-300">
            <i class="fab fa-google-play text-2xl"></i>
            <div class="text-left">
              <div class="text-xs">Obtenir sur</div>
              <div class="text-sm font-bold">Google Play</div>
            </div>
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Footer CTA -->
<section class="py-20 bg-gradient-to-r from-indigo-600 to-purple-600 text-white">
  <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
    <h2 class="text-4xl md:text-5xl font-bold mb-6">
      Prêt à booster votre mémoire ?
    </h2>
    <p class="text-xl mb-8 text-gray-100">
      Rejoignez des milliers de joueurs et commencez votre entraînement cérébral dès aujourd'hui.
    </p>
    <a href="/game" class="inline-flex items-center space-x-3 bg-yellow-400 hover:bg-yellow-500 text-gray-900 px-10 py-5 rounded-full font-bold text-xl shadow-2xl transform hover:scale-105 transition duration-300">
      <i class="fas fa-play"></i>
      <span>Commencer Gratuitement</span>
    </a>
    <p class="text-sm mt-4 text-gray-200">100% gratuit • Aucune carte bancaire requise</p>
  </div>
</section>

<style>
@keyframes bounce {
  0%, 100% {
    transform: translateY(-5%);
    animation-timing-function: cubic-bezier(0.8, 0, 1, 1);
  }
  50% {
    transform: translateY(0);
    animation-timing-function: cubic-bezier(0, 0, 0.2, 1);
  }
}
</style>
