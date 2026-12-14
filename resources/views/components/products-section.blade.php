 <!-- PRODUITS (CARDS) -->
    <section class="py-12 lg:py-16 bg-ink-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="flex items-end justify-between mb-8">
                <div>
                    <h2 class="text-2xl lg:text-3xl font-bold text-white font-display">Nos créations textiles</h2>
                    <p class="text-stone-500 mt-1">Confectionnées avec passion</p>
                </div>
                <a href="#" class="text-gold-300 font-medium hover:text-gold-200 hidden sm:inline-flex items-center gap-1">
                    Voir tout <i class="fas fa-arrow-right text-sm"></i>
                </a>
            </div>



            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">

            @foreach ($products as $product )

                <x-card-product :product="$product"/>
            @endforeach

            </div>

            <div class="text-center mt-10 sm:hidden">
                <a href="#" class="inline-flex items-center gap-2 text-gold-300 font-medium">
                    Voir tous les produits <i class="fas fa-arrow-right text-sm"></i>
                </a>
            </div>
        </div>
    </section>
