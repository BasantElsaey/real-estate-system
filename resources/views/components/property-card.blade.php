
<!-- FEATURED PROPERTIES -->
<section id="properties" class="py-32 bg-gradient-to-b from-black to-gray-900">
    <div class="container mx-auto px-6">
        <h2 class="font-title text-5xl md:text-7xl text-center mb-24 text-amber-100">Featured Properties</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
            @foreach(\App\Models\Estate::where('featured', true)->where('active', true)->latest()->take(6)->get() as $estate)
                <div class="card group">
                    <div class="relative overflow-hidden">
                        <img src="{{ asset('storage/' . $estate->image) }}" class="w-full h-96 object-cover group-hover:scale-110 transition duration-700" alt="{{ $estate->title }}">
                        <div class="price-badge">${{ number_format($estate->price) }}</div>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition duration-500 flex items-end">
                            <div class="p-8 w-full">
                                <h3 class="text-3xl font-bold text-amber-400 font-title">{{ $estate->title }}</h3>
                                <p class="text-white/90 mt-2"><i class="fas fa-map-marker-alt mr-2"></i>{{ $estate->location }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="p-8 bg-gray-950">
                        <div class="grid grid-cols-3 gap-6 text-center text-amber-200 mb-6">
                            <div><i class="fas fa-bed text-3xl text-amber-500"></i><p class="text-2xl font-bold mt-2">{{ $estate->bedrooms }}</p><p class="text-sm">Bedrooms</p></div>
                            <div><i class="fas fa-bath text-3xl text-amber-500"></i><p class="text-2xl font-bold mt-2">{{ $estate->bathrooms }}</p><p class="text-sm">Bathrooms</p></div>
                            <div><i class="fas fa-ruler-combined text-3xl text-amber-500"></i><p class="text-2xl font-bold mt-2">{{ $estate->area }}</p><p class="text-sm">sq ft</p></div>
                        </div>
                        <div class="text-center">
                            <span class="inline-block px-8 py-4 rounded-full text-xl font-bold {{ $estate->type == 'sale' ? 'bg-red-600' : 'bg-emerald-600' }}">
                                {{ $estate->type == 'sale' ? 'For Sale' : 'For Rent' }}
                            </span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>