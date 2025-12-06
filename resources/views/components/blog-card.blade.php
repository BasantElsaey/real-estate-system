<!-- BLOG -->
<section id="blog" class="py-32 bg-black">
    <div class="container mx-auto px-6">
        <h2 class="font-title text-5xl md:text-7xl text-center mb-24 text-amber-100">Latest Blogs</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
            @foreach(\App\Models\Blog::latest()->take(3)->get() as $post)
                <div class="bg-gray-950 rounded-3xl shadow-2xl overflow-hidden card">
                    <img src="{{ asset('storage/' . $post->image) }}" class="w-full h-64 object-cover" alt="{{ $post->title }}">
                    <div class="p-10">
                        <h3 class="text-2xl font-bold mb-4 text-amber-400">{{ $post->title }}</h3>
                        <p class="text-gray-400 mb-6">{{ Str::limit($post->description ?? $post->content, 120) }}</p>
                        <a href="#" class="text-amber-500 font-bold text-lg hover:underline">Read More →</a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>