<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'YG Training and Consultancy')</title>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="shortcut icon" href="/favicon.svg">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
        * { font-family: 'Inter', sans-serif; }
        .green-gradient { background: linear-gradient(135deg, #1a5c38 0%, #2d8a56 100%); }
    </style>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: { DEFAULT: '#1a5c38', light: '#2d8a56', dark: '#134429' },
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-white text-gray-800 flex flex-col min-h-screen">

{{-- ═══ NAVBAR ═══ --}}
<nav class="bg-white border-b border-gray-100 shadow-sm sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between gap-3">

        {{-- Logo --}}
        <a href="{{ url('/') }}" class="flex items-center gap-2.5 flex-shrink-0">
            <img src="/logo.svg" alt="YG Training and Consultancy" class="h-10 w-auto">
        </a>

        {{-- Nav links --}}
        <div class="flex items-center gap-1 text-sm font-medium ml-auto">
            <a href="{{ url('/') }}" class="px-3 py-1.5 text-gray-600 hover:text-[#1a5c38] transition rounded-lg hover:bg-green-50">Home</a>

            @guest
                <a href="{{ route('login') }}" class="px-3 py-1.5 text-gray-600 hover:text-[#1a5c38] transition rounded-lg hover:bg-green-50 border border-gray-200 ml-1">Login</a>
                <a href="{{ route('register') }}" class="ml-1 bg-[#1a5c38] hover:bg-[#134429] text-white px-4 py-2 rounded-full font-semibold transition text-sm shadow-sm">
                    Register
                </a>
            @endguest

            @auth
            <div x-data="{ open: false }" class="relative ml-2">
                <button @click="open = !open" @click.away="open = false"
                    class="flex items-center gap-2 bg-green-50 hover:bg-green-100 text-[#1a5c38] px-3 py-1.5 rounded-full border border-green-200 transition focus:outline-none text-sm max-w-[180px]">
                    @if(Auth::user()->profile_picture)
                        <img src="{{ asset('storage/' . Auth::user()->profile_picture) }}"
                             class="w-6 h-6 rounded-full object-cover flex-shrink-0">
                    @else
                        <div class="w-6 h-6 rounded-full bg-[#1a5c38] text-white flex items-center justify-center text-xs font-bold flex-shrink-0">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                    @endif
                    <span class="truncate font-medium">{{ Auth::user()->name }}</span>
                    <i class="fas fa-chevron-down text-xs flex-shrink-0" :class="open ? 'rotate-180' : ''" style="transition: transform 0.2s"></i>
                </button>

                <div x-show="open"
                     x-transition:enter="transition ease-out duration-100"
                     x-transition:enter-start="opacity-0 scale-95"
                     x-transition:enter-end="opacity-100 scale-100"
                     x-transition:leave="transition ease-in duration-75"
                     x-transition:leave-start="opacity-100 scale-100"
                     x-transition:leave-end="opacity-0 scale-95"
                     class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-xl border border-gray-100 py-1.5 z-50"
                     style="display:none">
                    <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 px-4 py-2.5 text-sm hover:bg-gray-50 text-gray-700 transition">
                        <i class="fas fa-user-edit text-gray-400 w-4"></i> Edit Profile
                    </a>
                    <div class="border-t border-gray-100 my-1"></div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-left flex items-center gap-2 px-4 py-2.5 text-sm text-red-500 hover:bg-red-50 transition font-medium">
                            <i class="fas fa-sign-out-alt w-4"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
            @endauth
        </div>
    </div>
</nav>

{{-- ═══ MAIN CONTENT ═══ --}}
<main class="flex-grow">
    @yield('content')
</main>

{{-- ═══ FOOTER ═══ --}}
<footer class="bg-[#1a2e1f] text-white pt-12 pb-6 mt-0">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 pb-8 border-b border-white/10">

            {{-- Brand --}}
            <div>
                <a href="{{ url('/') }}" class="flex items-center gap-2.5 mb-4">
                    <img src="/logo.svg" alt="YG Training" class="h-10 w-auto brightness-0 invert">
                </a>
                <p class="text-gray-300 text-sm leading-relaxed">
                    
About YG Training
YG Training & Consultancy is an online learning platform focused on cosmetics, soap making, detergents and related industries. Our goal is to give you practical knowledge.

Practical Knowledge
Industry Experts
Your Success is Our Priority
                </p>
                <div class="flex gap-3 mt-4">
                    <a href="https://t.me/ygchemicals1" target="_blank" class="w-8 h-8 bg-white/10 hover:bg-[#2d8a56] rounded-full flex items-center justify-center transition">
                        <i class="fab fa-telegram text-sm"></i>
                    </a>
                    <a href="https://vt.tiktok.com/ZSVeUnpK4/" target="_blank" class="w-8 h-8 bg-white/10 hover:bg-[#2d8a56] rounded-full flex items-center justify-center transition">
                        <i class="fab fa-tiktok text-sm"></i>
                    </a>
                </div>
            </div>

            {{-- Services --}}
            <div>
                <h3 class="font-bold text-white mb-4 text-sm uppercase tracking-wider">Our Services</h3>
                <ul class="space-y-2 text-gray-300 text-sm">
                    <li class="flex items-center gap-2"><i class="fas fa-check-circle text-[#2d8a56] text-xs"></i> Formulation & Development</li>
                    <li class="flex items-center gap-2"><i class="fas fa-check-circle text-[#2d8a56] text-xs"></i> Manufacturing Training</li>
                    <li class="flex items-center gap-2"><i class="fas fa-check-circle text-[#2d8a56] text-xs"></i> Consultancy</li>
                    <li class="flex items-center gap-2"><i class="fas fa-check-circle text-[#2d8a56] text-xs"></i> Document Preparation</li>
                    <li class="flex items-center gap-2"><i class="fas fa-check-circle text-[#2d8a56] text-xs"></i> Chemical Research</li>
                </ul>
            </div>

            {{-- Contact --}}
            <div>
                <h3 class="font-bold text-white mb-4 text-sm uppercase tracking-wider">Contact Us</h3>
                <ul class="space-y-3 text-gray-300 text-sm">
                    <li class="flex items-center gap-2">
                        <i class="fas fa-phone text-[#2d8a56]"></i>
                        <span>0930858986</span>
                    </li>
                    <li class="flex items-center gap-2">
                        <i class="fas fa-envelope text-[#2d8a56]"></i>
                        <span>info@ygtraining.com</span>
                    </li>
                    <li class="flex items-center gap-2">
                        <i class="fas fa-map-marker-alt text-[#2d8a56]"></i>
                        <span>Addis Ababa, Ethiopia</span>
                    </li>
                </ul>
            </div>
        </div>

        <div class="pt-6 text-center text-gray-400 text-xs">
            © {{ date('Y') }} YG Training and Consultancy. All rights reserved.
        </div>
    </div>
</footer>

</body>
</html>
