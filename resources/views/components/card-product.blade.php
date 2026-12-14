  <!-- Carte 1 - T-shirt -->
@props(['product'])
  <div class="bg-ink-900 rounded-2xl hover:bg-ink-800 transition-all duration-300 overflow-hidden group border border-white/5 hover:border-gold-400/40 hover:shadow-xl hover:shadow-gold-500/5">
    <div class="relative h-56 bg-gradient-to-br from-royal-900 to-royal-950 flex items-center justify-center overflow-hidden">
        <i class="fas fa-tshirt text-7xl text-gold-300/40 group-hover:text-gold-300/70 group-hover:scale-110 transition-all"></i>
        <span class="absolute top-3 left-3 bg-royal-600 text-white text-xs font-bold px-2.5 py-1 rounded-full">-20%</span>
    </div>
    <div class="p-5">
        <span class="text-[10px] uppercase tracking-widest text-gold-400 font-bold">{{ $product->category->name }}</span>
        <h3 class="font-bold text-white mt-1 mb-1">{{ $product->name }}</h3>
        <p class="text-sm text-stone-500 mb-3 line-clamp-2">
            {{ $product->description }}
        </p>
        <div class="flex items-center justify-between">
            <div>
                <span class="text-xl font-bold text-gold-300">{{ $product->price }}</span>
                <span class="text-sm text-stone-600 line-through ml-1">{{ $product->discount }}</span>
            </div>
            <button class="w-10 h-10 bg-gold-400 text-royal-950 rounded-full flex items-center justify-center hover:bg-gold-300 transition shadow-lg shadow-gold-500/20">
                <i class="fas fa-plus"></i>
            </button>
        </div>
    </div>
</div>
