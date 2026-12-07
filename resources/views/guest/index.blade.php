@extends('layouts.app')

@section('content')

{{-- Advert Detail Modal --}}
<div id="advertModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5); z-index:9999; align-items:center; justify-content:center; padding:16px;">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg mx-auto overflow-hidden">
        <img id="modalImg" src="" class="w-full h-56 object-cover hidden">
        <div class="p-6">
            <h3 id="modalTitle" class="text-xl font-bold text-gray-800 mb-3"></h3>
            <p id="modalNote" class="text-sm text-gray-600 leading-relaxed whitespace-pre-line"></p>
            <button onclick="closeAdvertModal()"
                    class="mt-5 w-full bg-[#1a5c38] hover:bg-[#134429] text-white py-2.5 rounded-xl text-sm font-semibold transition">
                Close
            </button>
        </div>
    </div>
</div>

{{-- ─── HERO ─── --}}
<section class="relative overflow-hidden" style="min-height: 420px;">
    {{-- Background image pinned to the right half --}}
    <div class="absolute inset-0"
         style="background: url('/hero.jpg') right center / 60% auto no-repeat, linear-gradient(to right, #e8f5ee 50%, #f0faf4 100%);">
    </div>
    {{-- Soft left-to-right fade so text area is clean --}}
    <div class="absolute inset-0"
         style="background: linear-gradient(to right, #e8f5ee 38%, rgba(232,245,238,0.7) 55%, transparent 75%);">
    </div>

    <div class="relative max-w-7xl mx-auto px-6 py-16 flex items-center" style="min-height: 420px;">
        <div class="w-full md:w-1/2 space-y-5">
            <p class="text-[#2d8a56] font-semibold text-sm tracking-wide">Learn • Practice • Grow</p>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-gray-900 leading-tight">
                YG Training & Consultancy
            </h1>
            <p class="text-gray-700 font-semibold text-base leading-snug">
                Online Training for Cosmetics, Chemical Products<br>and Related Industries
            </p>
            <p class="text-gray-500 text-sm leading-relaxed">
                Gain practical skills with expert-designed courses, video lessons,
                and downloadable books. Learn at your own pace and build
                your future in the cosmetics and chemical industry.
            </p>
            <div class="flex flex-wrap gap-3 pt-1">
                <a href="{{ route('register') }}"
                   class="bg-[#1a5c38] hover:bg-[#134429] text-white px-6 py-3 rounded-full font-semibold text-sm transition shadow-md">
                    Explore Courses →
                </a>
                @auth
                    @if(Auth::user()->usertype === 'user')
                    <a href="{{ route('trainee.dashboard') }}"
                       class="border-2 border-[#1a5c38] text-[#1a5c38] hover:bg-green-50 px-6 py-3 rounded-full font-semibold text-sm transition bg-white">
                        Go to Training Center
                    </a>
                    @endif
                    @if(Auth::user()->usertype === 'admin')
                    <a href="{{ route('admin.trainees') }}"
                       class="border-2 border-[#1a5c38] text-[#1a5c38] hover:bg-green-50 px-6 py-3 rounded-full font-semibold text-sm transition bg-white">
                        Go to Trainees
                    </a>
                    @endif
                @else
                <a href="{{ route('login') }}"
                   class="border-2 border-[#1a5c38] text-[#1a5c38] hover:bg-green-50 px-6 py-3 rounded-full font-semibold text-sm transition bg-white">
                    View Our Packages
                </a>
                @endauth
            </div>
        </div>
    </div>
</section>

{{-- ─── FEATURES ─── --}}
<section class="py-10 bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4">
        <div class="grid grid-cols-2 sm:grid-cols-5 gap-4 text-center">
            @foreach([
                ['fas fa-video', 'Video Courses', 'Learn at your own pace'],
                ['fas fa-book', 'PDF & E-Books', 'Download and study anytime'],
                ['fas fa-certificate', 'Certificate', 'Showcase your skills'],
                ['fas fa-headset', 'Expert Support', 'We are here to help'],
                ['fas fa-shield-alt', 'Secure Payment', 'Automatic & verified'],
            ] as $f)
            <div class="flex flex-col items-center gap-2 py-4">
                <div class="w-12 h-12 bg-green-50 rounded-full flex items-center justify-center">
                    <i class="{{ $f[0] }} text-[#1a5c38] text-lg"></i>
                </div>
                <p class="font-semibold text-gray-800 text-xs sm:text-sm">{{ $f[1] }}</p>
                <p class="text-gray-400 text-xs hidden sm:block">{{ $f[2] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ─── ANNOUNCEMENTS / COURSE CARDS ─── --}}
@if($announcements->count() > 0)
<section class="py-14 bg-[#f9fdf9] px-4">
    <div class="max-w-7xl mx-auto">
        <div class="flex items-center justify-between mb-8">
            <div>
                <p class="text-[#2d8a56] text-xs font-semibold uppercase tracking-wider mb-1">Featured Courses</p>
                <h2 class="text-2xl font-extrabold text-gray-900">Popular Training Programs</h2>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($announcements as $announcement)
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow flex flex-col">
                @if($announcement->image)
                    <img src="{{ asset('storage/' . $announcement->image) }}" class="h-44 w-full object-cover">
                @else
                    <div class="h-44 bg-gradient-to-br from-green-50 to-green-100 flex items-center justify-center">
                        <i class="fas fa-flask text-4xl text-[#2d8a56]"></i>
                    </div>
                @endif
                <div class="p-4 flex flex-col flex-1">
                    <h3 class="font-bold text-gray-800 text-sm leading-snug">{{ $announcement->title }}</h3>
                    <p class="text-gray-500 text-xs mt-1 line-clamp-2 flex-1">{{ $announcement->note }}</p>
                    <div class="mt-3 flex items-center justify-between">
                        <button onclick="openAdvertModal('{{ addslashes($announcement->title) }}', '{{ addslashes($announcement->note) }}', '{{ $announcement->image ? asset('storage/' . $announcement->image) : '' }}')"
                                class="inline-flex items-center gap-1 text-xs font-semibold text-[#1a5c38] hover:text-[#134429] transition">
                            View Details →
                        </button>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif


<script>
function openAdvertModal(title, note, img) {
    document.getElementById('modalTitle').textContent = title;
    document.getElementById('modalNote').textContent = note;
    var imgEl = document.getElementById('modalImg');
    if (img) { imgEl.src = img; imgEl.classList.remove('hidden'); }
    else { imgEl.classList.add('hidden'); }
    document.getElementById('advertModal').style.display = 'flex';
    document.body.style.overflow = 'hidden';
}
function closeAdvertModal() {
    document.getElementById('advertModal').style.display = 'none';
    document.body.style.overflow = '';
}
document.getElementById('advertModal').addEventListener('click', function(e) {
    if (e.target === this) closeAdvertModal();
});
</script>

@endsection
