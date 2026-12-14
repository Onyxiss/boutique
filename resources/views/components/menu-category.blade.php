  <!-- BANDE CATÉGORIES -->
    <section class="bg-ink-900 py-6 border-b border-white/10 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex gap-3 overflow-x-auto pb-2 scrollbar-hide">
                <a href="#" class="flex items-center gap-2 bg-gold-400 text-royal-950 px-5 py-2.5 rounded-full font-bold whitespace-nowrap hover:bg-gold-300 transition shadow-lg shadow-gold-500/20">
                    <i class="fas fa-th-large"></i> Tout
                </a>

                @foreach ($categories as $category )

                <a href="" class="flex items-center gap-2 bg-white/5 text-stone-300 px-5 py-2.5 rounded-full font-medium whitespace-nowrap hover:bg-white/10 hover:text-gold-300 transition border border-white/5">
                    <h1>{{ $category->name }}</h1>
                </a>
                @endforeach

            </div>
        </div>
    </section>
