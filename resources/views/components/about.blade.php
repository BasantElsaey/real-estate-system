<!-- ABOUT US -->
<section id="about" class="py-32 bg-black">
    <div class="container mx-auto px-6 text-center">
        <h2 class="font-title text-5xl md:text-7xl mb-24 text-amber-100">About Luxury Estate</h2>
        <p class="text-xl md:text-2xl max-w-5xl mx-auto mb-20 leading-relaxed text-gray-300">
            {!! nl2br(e(setting('about_content', 'With over two decades of excellence, we specialize in the finest real estate across the world’s most coveted destinations — delivering discretion, sophistication, and unmatched expertise.'))) !!}
        </p>
        <div class="grid md:grid-cols-2 gap-12 max-w-7xl mx-auto">
            <img src={{ asset( '/storage/about/about1.jpg') }} class="rounded-3xl shadow-2xl hover:scale-105 transition duration-700 object-cover h-96">
            <img src={{ asset('/storage/about/about2.jpg') }} class="rounded-3xl shadow-2xl hover:scale-105 transition duration-700 object-cover h-96">
        </div>
    </div>
</section>
