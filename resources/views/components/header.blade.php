<h2>Entête</h2>

 <!-- HEADER -->
    <header class="bg-ink-900/95 backdrop-blur shadow-xl sticky top-0 z-50 border-b border-gold-400/20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 lg:h-20 gap-4">

                <!-- Logo -->
                <div class="flex items-center flex-shrink-0">
                    <a href="#" class="flex items-center gap-2.5">
                        <div class="w-10 h-10 rounded-lg flex items-center justify-center bg-gradient-to-br from-royal-600 to-royal-800 shadow-md ring-2 ring-gold-400">
                            <i class="fas fa-tshirt text-gold-300 text-sm"></i>
                        </div>
                        <div class="hidden sm:block leading-tight">
                            <span class="text-lg font-bold text-white block font-display">Étoffe Royale</span>
                            <span class="text-[10px] uppercase tracking-widest text-gold-400 font-semibold">Textile d'exception</span>
                        </div>
                    </a>
                </div>

                <!-- Barre de recherche (desktop) -->
                <div class="hidden md:flex flex-1 max-w-xl">
                    <div class="relative w-full">
                        <input
                            type="text"
                            placeholder="Rechercher un vêtement, une étoffe..."
                            class="w-full px-4 py-2.5 pl-11 bg-white/5 border-2 border-white/10 rounded-full text-stone-200 placeholder:text-stone-500 focus:outline-none focus:border-gold-400 focus:bg-white/10 transition"
                        >
                        <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-stone-500"></i>
                    </div>
                </div>

                <!-- Navigation (desktop) -->
                <nav class="hidden lg:flex items-center gap-6">
                    <a href="#" class="text-white font-semibold transition relative py-1 border-b-2 border-gold-400">Accueil</a>
                    <a href="#" class="text-stone-400 hover:text-gold-300 font-medium transition py-1 border-b-2 border-transparent hover:border-gold-400">Produits</a>
                    <a href="#" class="text-stone-400 hover:text-gold-300 font-medium transition py-1 border-b-2 border-transparent hover:border-gold-400">Mon compte</a>
                </nav>

                <!-- Panier + menu mobile -->
                <div class="flex items-center gap-3">
                    <a href="#" class="relative p-2 text-stone-300 hover:text-gold-400 transition">
                        <i class="fas fa-shopping-bag text-xl"></i>
                        <span class="absolute -top-1 -right-1 bg-gold-400 text-royal-950 text-xs w-5 h-5 rounded-full flex items-center justify-center font-bold shadow">3</span>
                    </a>
                    <button id="menuBtn" class="lg:hidden p-2 text-stone-300 hover:text-gold-400">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                </div>
            </div>

            <!-- Barre de recherche (mobile) -->
            <div class="md:hidden pb-3">
                <div class="relative">
                    <input
                        type="text"
                        placeholder="Rechercher un vêtement..."
                        class="w-full px-4 py-2 pl-10 bg-white/5 border-2 border-white/10 rounded-full text-stone-200 placeholder:text-stone-500 focus:outline-none focus:border-gold-400 focus:bg-white/10 transition"
                    >
                    <i class="fas fa-search absolute left-3.5 top-1/2 -translate-y-1/2 text-stone-500"></i>
                </div>
            </div>
        </div>

        <!-- Menu mobile déroulant -->
        <div id="mobileMenu" class="hidden lg:hidden bg-ink-900 border-t border-white/10">
            <nav class="flex flex-col px-4 py-2">
                <a href="#" class="py-3 text-gold-300 font-semibold border-b border-white/5">Accueil</a>
                <a href="#" class="py-3 text-stone-400 hover:text-gold-300 border-b border-white/5">Produits</a>
                <a href="#" class="py-3 text-stone-400 hover:text-gold-300">Mon compte</a>
            </nav>
        </div>
    </header>
