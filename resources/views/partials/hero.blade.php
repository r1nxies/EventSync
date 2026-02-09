<section class="relative min-h-[70vh] lg:min-h-[88vh] bg-center bg-cover" style="background-image: url('https://images.unsplash.com/photo-1501785888041-af3ef285b470?q=80&w=1600&auto=format&fit=crop');">
    <div class="absolute inset-0 bg-gradient-to-r from-black/60 via-transparent to-black/25 dark:from-black/60"></div>
    <div class="relative z-10 max-w-7xl mx-auto px-6 lg:px-8 py-12 lg:py-20">
        <div class="flex flex-col-reverse lg:flex-row items-center gap-10">
            <!-- Left: stacked cards / carousel mimic -->
            <div class="w-full lg:w-1/2 flex justify-center">
                <div class="relative w-[360px] lg:w-[420px]">
                    @php $cards = $featured ?? \App\Models\Event::take(4)->get(); @endphp
                    <div class="card-stack">
                        @foreach($cards as $i => $card)
                            <div class="hero-card" style="z-index: {{ 10 - $i }}; transform: translateY({{ $i * 10 }}px) translateX(-{{ $i * 8 }}px)">
                                @if($card->image)
                                    <img src="{{ asset('storage/' . $card->image) }}" alt="{{ $card->title }}" class="w-full h-48 object-cover rounded-lg" />
                                @else
                                    <div class="w-full h-48 bg-gray-200 dark:bg-gray-800 rounded-lg"></div>
                                @endif
                                <div class="p-4">
                                    <h3 class="font-semibold text-lg text-white truncate">{{ $card->title }}</h3>
                                    <p class="text-sm text-gray-200 truncate">{{ Str::limit($card->venue ?? 'Various location', 60) }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Arrows -->
                    <button class="absolute left-0 top-1/2 -translate-y-1/2 p-3 bg-white/90 rounded-full shadow-md -translate-x-1/2">
                        <svg class="w-5 h-5 text-gray-800" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    </button>
                    <button class="absolute right-0 top-1/2 -translate-y-1/2 p-3 bg-white/90 rounded-full shadow-md translate-x-1/2">
                        <svg class="w-5 h-5 text-gray-800" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </button>

                    <!-- Dots -->
                    <div class="flex gap-2 justify-center mt-4">
                        @foreach($cards as $i)
                            <span class="w-2 h-2 rounded-full bg-white/70"></span>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Right: hero text -->
            <div class="w-full lg:w-1/2 text-white">
                <div class="mb-6 flex items-center gap-4">
                    <x-application-logo class="block h-12 w-auto fill-current text-white" />
                    <div>
                        <div class="text-sm opacity-90">{{ config('app.name') }}</div>
                        <h2 class="text-3xl lg:text-5xl font-extrabold leading-tight">Discover events that <span class="bg-clip-text text-transparent bg-gradient-to-r from-[#8AB4FF] to-[#3A7DFF]">inspire</span></h2>
                    </div>
                </div>

                <p class="text-lg text-white/90 max-w-xl mb-6">Find nearby experiences, book seats, and discover featured listings — all on EventSync.</p>

                <div class="bg-white/10 rounded-xl p-4 max-w-md">
                    <div class="mb-2 text-sm text-white/80">Featured: <span class="font-semibold">{{ $cards->first()->title ?? 'Sample Event' }}</span></div>
                    <div class="flex flex-wrap gap-2 mb-3">
                        <span class="px-3 py-1 rounded-full bg-white/10 text-white text-sm">Blue fire</span>
                        <span class="px-3 py-1 rounded-full bg-white/10 text-white text-sm">Sulfur mining</span>
                        <span class="px-3 py-1 rounded-full bg-white/10 text-white text-sm">Night trekking</span>
                    </div>
                    <div class="flex gap-3">
                        <a href="{{ route('events.index') }}" class="inline-block px-5 py-2 bg-blue-600 text-white rounded-md">Start Exploring</a>
                        <a href="#" class="inline-block px-5 py-2 border border-white/20 text-white rounded-md">Learn More</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>