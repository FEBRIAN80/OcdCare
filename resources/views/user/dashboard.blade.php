<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Welcome Back, {{ Auth::user()->name }}!
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Stats Overview -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <div class="bg-white rounded-lg shadow p-6 border-l-4 border-green-500 transform hover:scale-105 transition-transform">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-green-100">
                            <svg class="h-8 w-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-lg font-semibold text-gray-700">Completed Exercises</h3>
                            <p class="mt-1 text-3xl font-bold text-green-600">15</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow p-6 border-l-4 border-blue-500 transform hover:scale-105 transition-transform">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-blue-100">
                            <svg class="h-8 w-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                            </svg>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-lg font-semibold text-gray-700">Journal Entries</h3>
                            <p class="mt-1 text-3xl font-bold text-blue-600">8</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow p-6 border-l-4 border-purple-500 transform hover:scale-105 transition-transform">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-purple-100">
                            <svg class="h-8 w-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-lg font-semibold text-gray-700">Streak</h3>
                            <p class="mt-1 text-3xl font-bold text-purple-600">5 days</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Daily Exercise Card -->
                <div class="bg-white rounded-lg shadow-sm hover:shadow-md transition-shadow">
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-semibold text-gray-800">Today's Exercise</h3>
                            <span class="px-3 py-1 text-sm text-green-800 bg-green-100 rounded-full">5 min</span>
                        </div>
                        @php
                            $exercise = \App\Models\Exercise::inRandomOrder()->first();
                        @endphp
                        @if($exercise)
                            <div class="space-y-4">
                                <h4 class="text-xl font-medium text-gray-900">{{ $exercise->title }}</h4>
                                <p class="text-gray-600">{{ $exercise->description }}</p>
                                <button onclick="startExercise()" class="w-full inline-flex items-center justify-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-md font-semibold transition-colors group">
                                    <span>Start Exercise</span>
                                    <svg class="ml-2 w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                                    </svg>
                                </button>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Motivational Quote Card -->
                <div class="bg-white rounded-lg shadow-sm hover:shadow-md transition-shadow">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Daily Inspiration</h3>
                        @php
                            $quote = \App\Models\MotivationalQuote::inRandomOrder()->first();
                        @endphp
                        @if($quote)
                            <div class="relative">
                                <svg class="absolute -top-4 -left-4 h-8 w-8 text-gray-200" fill="currentColor" viewBox="0 0 32 32">
                                    <path d="M9.352 4C4.456 7.456 1 13.12 1 19.36c0 5.088 3.072 8.064 6.624 8.064 3.36 0 5.856-2.688 5.856-5.856 0-3.168-2.208-5.472-5.088-5.472-.576 0-1.344.096-1.536.192.48-3.264 3.552-7.104 6.624-9.024L9.352 4zm16.512 0c-4.8 3.456-8.256 9.12-8.256 15.36 0 5.088 3.072 8.064 6.624 8.064 3.264 0 5.856-2.688 5.856-5.856 0-3.168-2.304-5.472-5.184-5.472-.576 0-1.248.096-1.44.192.48-3.264 3.456-7.104 6.528-9.024L25.864 4z"/>
                                </svg>
                                <blockquote class="relative z-10 italic text-gray-600 px-6">
                                    {{ $quote->quote }}
                                    <footer class="mt-2 text-sm text-gray-500 font-medium">- {{ $quote->author }}</footer>
                                </blockquote>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Latest Article Card -->
                <div class="bg-white rounded-lg shadow-sm hover:shadow-md transition-shadow">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Latest Article</h3>
                        @php
                            $article = \App\Models\Article::latest()->first();
                        @endphp
                        @if($article)
                            <div class="space-y-4">
                                <h4 class="text-xl font-medium text-gray-900">{{ $article->title }}</h4>
                                <p class="text-gray-600 line-clamp-3">{{ $article->summary }}</p>
                                <a href="#" class="inline-flex items-center text-green-600 hover:text-green-700 font-medium group">
                                    Read more
                                    <svg class="ml-2 w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                                    </svg>
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function startExercise() {
            // Add animation to the button
            const button = event.currentTarget;
            button.classList.add('animate-pulse');
            
            // Simulate loading (replace with actual navigation or modal)
            setTimeout(() => {
                button.classList.remove('animate-pulse');
                // Here you can add code to show exercise modal or navigate to exercise page
                alert('Starting exercise session...');
            }, 500);
        }

        // Add hover effects to cards
        document.querySelectorAll('.rounded-lg').forEach(card => {
            card.addEventListener('mouseenter', () => {
                card.classList.add('transform', 'scale-[1.02]');
            });
            card.addEventListener('mouseleave', () => {
                card.classList.remove('transform', 'scale-[1.02]');
            });
        });
    </script>
</x-app-layout>