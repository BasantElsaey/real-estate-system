<!-- HERO SECTION -->
<section class="hero h-screen flex items-center justify-center text-white relative overflow-hidden">
    <div class="absolute inset-0 bg-black/70"></div>
    <div class="absolute inset-0">
        <img src="{{ asset('storage/hero/hero.jpg') }}"
             class="w-full h-full object-cover"
             alt="Luxury Property">
    </div>

    <div class="container mx-auto px-6 text-center relative z-10">
        <h1 class="font-title text-5xl md:text-7xl lg:text-8xl font-bold mb-6 leading-tight drop-shadow-2xl">
            {{ setting('hero_title', 'Find Your Dream Home') }}
        </h1>
        <p class="text-xl md:text-3xl lg:text-4xl mb-12 font-light tracking-wide drop-shadow-lg">
            {{ setting('hero_subtitle', 'Exclusive Properties • Unmatched Service') }}
        </p>

        <a href="#properties"
           class="inline-block px-12 py-5 bg-amber-500 hover:bg-amber-600 text-black font-bold text-xl rounded-full
                  transition-all duration-300 shadow-2xl hover:shadow-amber-500/50
                  transform hover:scale-110 hover:-translate-y-1">
            Explore Properties
        </a>
    </div>

    <div class="absolute bottom-0 left-0 right-0 h-32 bg-gradient-to-t from-gray-50 to-transparent"></div>
</section>
