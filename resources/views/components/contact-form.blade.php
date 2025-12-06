<!-- CONTACT -->
<section id="contact" class="py-32 bg-gray-950">
    <div class="container mx-auto px-6">
        <h2 class="font-title text-5xl md:text-7xl text-center mb-24 text-amber-100">Get In Touch</h2>
        <div class="grid md:grid-cols-2 gap-16 max-w-6xl mx-auto">
            <div class="space-y-10">
                <h3 class="text-4xl font-bold text-amber-400">Contact Information</h3>
                <div class="space-y-8 text-xl">
                    <p><i class="fas fa-envelope text-amber-500 text-2xl mr-4"></i>{{ setting('email', 'contact@luxuryestate.com') }}</p>
                    <p><i class="fas fa-phone text-amber-500 text-2xl mr-4"></i>{{ setting('phone', '+1 (555) 123-4567') }}</p>
                    <p><i class="fas fa-map-marker-alt text-amber-500 text-2xl mr-4"></i>{{ setting('address', 'Beverly Hills • Dubai • London') }}</p>
                </div>
            </div>
            <div>
                <form action="{{ route('contact.store') }}" method="POST" class="space-y-6">
                    @csrf
                    <input type="text" name="name" required placeholder="Full Name" class="w-full p-5 rounded-2xl bg-gray-900 border-2 border-gray-800 focus:border-amber-500 transition text-lg">
                    <input type="email" name="email" required placeholder="Email Address" class="w-full p-5 rounded-2xl bg-gray-900 border-2 border-gray-800 focus:border-amber-500 transition text-lg">
                    <input type="text" name="phone" placeholder="Phone Number" class="w-full p-5 rounded-2xl bg-gray-900 border-2 border-gray-800 focus:border-amber-500 transition text-lg">
                    <input type="text" name="subject" required placeholder="Subject" class="w-full p-5 rounded-2xl bg-gray-900 border-2 border-gray-800 focus:border-amber-500 transition text-lg">
                    <textarea name="message" rows="6" required placeholder="Your Message" class="w-full p-5 rounded-2xl bg-gray-900 border-2 border-gray-800 focus:border-amber-500 transition text-lg resize-none"></textarea>
                    <button type="submit" class="btn-primary w-full text-2xl py-6">
                        <i class="fas fa-paper-plane mr-3"></i> Send Message
                    </button>
                    @if(session('success'))
                        <p class="text-green-400 text-center text-2xl mt-8 font-bold">{{ session('success') }}</p>
                    @endif
                </form>
            </div>
        </div>
    </div>
</section>