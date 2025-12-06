<nav x-data="{ scrolled: false, mobileMenu: false }"
     @scroll.window="scrolled = window.scrollY > 50"
     class="fixed top-0 left-0 right-0 z-50 transition-all duration-500"
     :class="scrolled ? 'bg-black/95 backdrop-blur-xl shadow-2xl py-4' : 'bg-transparent py-8'">

    <div class="container mx-auto px-6 flex justify-between items-center">
        <a href="/" class="font-title text-4xl text-amber-400 hover:text-amber-300 transition">
            {{ setting('site_name', 'Luxury Estate') }}
        </a>

        <div class="hidden lg:flex items-center space-x-10">
            <a href="#properties" class="text-lg hover:text-amber-400 transition">Properties</a>
            <a href="#about" class="text-lg hover:text-amber-400 transition">About</a>
            <a href="#services" class="text-lg hover:text-amber-400 transition">Services</a>
            <a href="#blog" class="text-lg hover:text-amber-400 transition">Blogs</a>
            <a href="#contact" class="text-lg hover:text-amber-400 transition">Contact</a>
            <a href="#properties" class="bg-gradient-to-r from-amber-500 to-amber-600 text-black font-bold py-3 px-10 rounded-full">Explore Now</a>
        </div>

        <button @click="mobileMenu = !mobileMenu" class="lg:hidden text-3xl">
            <i x-show="!mobileMenu" class="fas fa-bars"></i>
            <i x-show="mobileMenu" class="fas fa-times"></i>
        </button>
    </div>

    <div x-show="mobileMenu" x-transition class="lg:hidden bg-black/95 backdrop-blur-xl">
        <div class="container mx-auto px-6 py-8 space-y-6 text-center">
            <a href="#properties" @click="mobileMenu = false" class="block text-2xl hover:text-amber-400">Properties</a>
            <a href="#about" @click="mobileMenu = false" class="block text-2xl hover:text-amber-400">About</a>
            <a href="#services" @click="mobileMenu = false" class="block text-2xl hover:text-amber-400">Services</a>
            <a href="#blog" @click="mobileMenu = false" class="block text-2xl hover:text-amber-400">Insights</a>
            <a href="#contact" @click="mobileMenu = false" class="block text-2xl hover:text-amber-400">Contact</a>
            <a href="#properties" class="inline-block bg-gradient-to-r from-amber-500 to-amber-600 text-black font-bold py-4 px-12 rounded-full mt-6">Explore Now</a>
        </div>
    </div>
</nav>