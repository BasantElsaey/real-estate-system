<!-- SERVICES -->
<section id="services" class="py-32 bg-gradient-to-b from-black to-gray-900">
    <div class="container mx-auto px-6">
        <h2 class="font-title text-5xl md:text-7xl text-center mb-24 text-amber-100">Our Services</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
            @foreach(\App\Models\Service::where('active', true)->get() as $service)
                <div class="text-center p-12 bg-gray-950 rounded-3xl shadow-2xl hover:shadow-amber-500/20 transition">
                    <div class="w-32 h-32 mx-auto mb-8 rounded-full overflow-hidden ring-8 ring-amber-500/30">
                        <img src="{{ asset('storage/' . $service->image) }}" class="w-full h-full object-cover" alt="{{ $service->title }}">
                    </div>
                    <h3 class="text-3xl font-bold mb-4 text-amber-400">{{ $service->title }}</h3>
                    <p class="text-gray-400 leading-relaxed">{{ $service->description }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
