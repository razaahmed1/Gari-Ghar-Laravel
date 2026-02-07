@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('car-card.css') }}">
<style>
/* ============================================
   VIP PREMIUM BROWSE CARS PAGE - PAKWHEELS STYLE
   ============================================ */

/* Main Container */
main.container {
    max-width: 1400px;
    margin: 0 auto;
    padding: 2rem 1.5rem;
    background: transparent;
    min-height: 100vh;
}

/* Success Banner */
.success-banner {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    color: white;
    padding: 1rem 1.5rem;
    border-radius: 12px;
    margin-bottom: 2rem;
    display: flex;
    align-items: center;
    gap: 1rem;
    box-shadow: 0 10px 30px rgba(16, 185, 129, 0.3);
    animation: slideDown 0.4s ease-out;
}

@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.banner-icon {
    width: 24px;
    height: 24px;
    flex-shrink: 0;
}

.banner-content {
    flex: 1;
    font-size: 0.95rem;
}

.banner-close {
    background: rgba(255, 255, 255, 0.2);
    border: none;
    color: white;
    width: 28px;
    height: 28px;
    border-radius: 50%;
    cursor: pointer;
    font-size: 1.2rem;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
}

.banner-close:hover {
    background: rgba(255, 255, 255, 0.3);
    transform: scale(1.1);
}

/* ============================================
   VIP BROWSE BY MAKE SECTION - COMPACT AESTHETIC
   ============================================ */

.browse-make-section {
    background: rgba(30, 41, 59, 0.3); /* Dark mode base */
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
    border-radius: 24px;
    padding: 2.5rem 2rem;
    margin-bottom: 3rem;
    box-shadow: 
        0 4px 24px -1px rgba(0, 0, 0, 0.2),
        inset 0 0 0 1px rgba(148, 163, 184, 0.1);
    position: relative;
    overflow: hidden;
    transition: all 0.3s ease;
}

/* Light Mode Overrides */
body.light-theme .browse-make-section {
    background: rgba(255, 255, 255, 0.6);
    box-shadow: 
        0 10px 40px -5px rgba(148, 163, 184, 0.15),
        inset 0 0 0 1px rgba(255, 255, 255, 0.8);
    border: 1px solid rgba(226, 232, 240, 0.6);
}

.browse-make-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg, #3b82f6, #60a5fa, #818cf8, #a78bfa);
    opacity: 0.6;
}

.browse-make-section .section-title {
    font-size: clamp(1.75rem, 3vw, 2.25rem);
    font-weight: 800;
    color: #f8fafc; /* Dark mode text */
    margin-bottom: 2rem;
    text-align: left; /* Align left for cleaner look */
    letter-spacing: -0.02em;
    position: relative;
    z-index: 1;
    text-shadow: 0 2px 10px rgba(0,0,0,0.3);
}

body.light-theme .browse-make-section .section-title {
    color: #1e293b;
    text-shadow: none;
}

.make-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
    gap: 1rem;
    max-width: 1100px;
    margin: 0 auto;
}

.make-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0.75rem;
    padding: 1.25rem 1rem;
    background: rgba(15, 23, 42, 0.4); /* Dark mode card */
    border-radius: 18px;
    border: 1px solid rgba(148, 163, 184, 0.08);
    text-decoration: none;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
    height: 100%;
}

body.light-theme .make-item {
    background: #ffffff;
    border: 1px solid rgba(226, 232, 240, 0.8);
    box-shadow: 0 4px 12px rgba(148, 163, 184, 0.08);
}

.make-item::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, rgba(59, 130, 246, 0.06), rgba(96, 165, 250, 0.03));
    opacity: 0;
    transition: opacity 0.35s ease;
}

.make-item:hover {
    transform: translateY(-5px);
    background: rgba(30, 41, 59, 0.8);
    border-color: rgba(56, 189, 248, 0.4);
    box-shadow: 0 10px 30px -10px rgba(56, 189, 248, 0.3);
}

body.light-theme .make-item:hover {
    background: #ffffff;
    border-color: #3b82f6;
    box-shadow: 0 15px 35px -10px rgba(59, 130, 246, 0.2);
}

.make-item:hover::before {
    opacity: 1;
}

.make-item.active {
    border-color: #3b82f6;
    background: linear-gradient(135deg, rgba(59, 130, 246, 0.1), rgba(96, 165, 250, 0.06));
    box-shadow: 
        0 8px 24px rgba(59, 130, 246, 0.22),
        0 0 0 2px rgba(59, 130, 246, 0.2);
}

.make-item.active::before {
    opacity: 1;
}

.make-logo-circle {
    width: 64px;
    height: 64px;
    border-radius: 50%;
    background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 
        0 3px 10px rgba(0, 0, 0, 0.06),
        inset 0 1px 0 rgba(255, 255, 255, 0.9);
}

.make-item:hover .make-logo-circle {
    transform: scale(1.08) rotate(3deg);
    background: linear-gradient(135deg, #ffffff 0%, #f1f5f9 100%);
    box-shadow: 
        0 6px 16px rgba(59, 130, 246, 0.18),
        inset 0 1px 0 rgba(255, 255, 255, 1);
}

.make-item.active .make-logo-circle {
    background: linear-gradient(135deg, rgba(59, 130, 246, 0.12), rgba(96, 165, 250, 0.06));
    box-shadow: 
        0 5px 14px rgba(59, 130, 246, 0.25),
        inset 0 1px 0 rgba(255, 255, 255, 0.95);
}

.make-logo-img {
    width: 40px;
    height: 40px;
    object-fit: contain;
    transition: transform 0.35s cubic-bezier(0.4, 0, 0.2, 1);
    filter: drop-shadow(0 1px 3px rgba(0, 0, 0, 0.1));
}

.make-item:hover .make-logo-img {
    transform: scale(1.12);
    filter: drop-shadow(0 3px 6px rgba(59, 130, 246, 0.25));
}

.make-initial-fallback {
    font-size: 1.25rem;
    font-weight: 800;
    color: #3b82f6;
    text-transform: uppercase;
}

.make-name {
    font-size: 0.9rem;
    font-weight: 600;
    color: #e2e8f0; /* Dark mode text */
    text-align: center;
    letter-spacing: 0.01em;
    transition: all 0.3s ease;
}

body.light-theme .make-name {
    color: #475569;
    font-weight: 700;
}

.make-item:hover .make-name {
    color: #38bdf8;
    transform: translateY(-2px);
}

body.light-theme .make-item:hover .make-name {
    color: #2563eb;
}

.make-item.active .make-name {
    color: #3b82f6;
    font-weight: 800;
}

/* ============================================
   VIP SECTION HEADER
   ============================================ */

.section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 2.5rem;
    padding-bottom: 1.5rem;
    border-bottom: 2px solid rgba(226, 232, 240, 0.8);
    position: relative;
}

.section-header::after {
    content: '';
    position: absolute;
    bottom: -2px;
    left: 0;
    width: 120px;
    height: 2px;
    background: linear-gradient(90deg, #3b82f6, #60a5fa, transparent);
    border-radius: 2px;
}

.section-title {
    font-size: clamp(1.75rem, 4vw, 2.25rem);
    font-weight: 900;
    color: #f1f5f9;
    letter-spacing: -0.02em;
    margin: 0;
    background: none;
    -webkit-text-fill-color: initial;
}

.section-subtitle {
    font-size: 1rem;
    color: #cbd5e1;
    font-weight: 600;
    padding: 0.5rem 1.25rem;
    background: rgba(59, 130, 246, 0.1);
    border-radius: 12px;
    border: 1px solid rgba(59, 130, 246, 0.2);
}

body.light-theme .section-subtitle {
    color: #475569;
    background: rgba(59, 130, 246, 0.15);
    border-color: rgba(59, 130, 246, 0.3);
}


/* ============================================
   VIP CAR CARDS - STYLES LOADED FROM car-card.css
   ============================================ */
/* See public/car-card.css for card styles */


/* Empty State */
.empty-state {
    grid-column: 1 / -1;
    text-align: center;
    padding: 5rem 2rem;
    background: linear-gradient(135deg, rgba(248, 250, 252, 0.8) 0%, rgba(241, 245, 249, 0.8) 100%);
    border-radius: 24px;
    border: 2px dashed rgba(59, 130, 246, 0.3);
    backdrop-filter: blur(10px);
}

.empty-state h3 {
    font-size: 1.75rem;
    font-weight: 800;
    color: #1e293b;
    margin-bottom: 1rem;
}

.empty-state p {
    color: #64748b;
    font-size: 1.1rem;
    margin-bottom: 2rem;
}

/* ============================================
   RESPONSIVE DESIGN
   ============================================ */

@media (max-width: 1200px) {
    .make-grid {
        grid-template-columns: repeat(auto-fill, minmax(90px, 1fr));
        gap: 0.875rem;
    }
    
    .cards-grid {
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 1.5rem;
    }
}

@media (max-width: 768px) {
    main.container {
        padding: 1.5rem 1rem;
    }
    
    .browse-make-section {
        padding: 1.5rem 1.25rem;
        border-radius: 18px;
    }
    
    .browse-make-section .section-title {
        margin-bottom: 1.5rem;
        font-size: 1.5rem;
    }
    
    .make-grid {
        grid-template-columns: repeat(auto-fill, minmax(80px, 1fr));
        gap: 0.875rem;
    }
    
    .make-item {
        padding: 0.875rem 0.5rem;
    }
    
    .make-logo-circle {
        width: 56px;
        height: 56px;
    }
    
    .make-logo-img {
        width: 36px;
        height: 36px;
    }
    
    .make-name {
        font-size: 0.75rem;
    }
    
    .section-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 1rem;
    }
    
    .cards-grid {
        grid-template-columns: 1fr;
        gap: 1.5rem;
    }
    
    .section-subtitle {
        font-size: 0.9rem;
        padding: 0.4rem 1rem;
    }
}

@media (max-width: 480px) {
    .browse-make-section {
        padding: 1.25rem 1rem;
    }
    
    .browse-make-section .section-title {
        margin-bottom: 1.25rem;
        font-size: 1.375rem;
    }
    
    .make-grid {
        grid-template-columns: repeat(auto-fill, minmax(75px, 1fr));
        gap: 0.75rem;
    }
    
    .make-item {
        padding: 0.75rem 0.5rem;
    }
    
    .make-logo-circle {
        width: 52px;
        height: 52px;
    }
    
    .make-logo-img {
        width: 32px;
        height: 32px;
    }
    
    .make-name {
        font-size: 0.6875rem;
    }
}
</style>
@endpush

@section('content')
    <main class="container">
        @if(session('success'))
        <div class="success-banner" id="successBanner">
            <div class="banner-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
            </div>
            <div class="banner-content">
                <strong>Success!</strong> {{ session('success') }}
            </div>
            <button onclick="document.getElementById('successBanner').remove()" class="banner-close">&times;</button>
        </div>
        <script>
            setTimeout(() => {
                const banner = document.getElementById('successBanner');
                if(banner) {
                    banner.style.opacity = '0';
                    banner.style.transform = 'translateY(-10px)';
                    setTimeout(() => banner.remove(), 300);
                }
            }, 5000);
        </script>
        @endif

        <!-- Browse by Make Section -->
        <div class="browse-make-section">
            <h2 class="section-title">Browse by Make</h2>
            <div class="make-grid">
                @php
                    $brands = ['Suzuki', 'Toyota', 'Honda', 'Kia', 'Hyundai', 'MG', 'Changan', 'Audi', 'BMW', 'Mercedes'];
                    $pngBrands = ['Suzuki', 'Toyota', 'Honda'];
                @endphp
                
                <a href="{{ route('ads.index') }}" class="make-item {{ !request('brand') ? 'active' : '' }}">
                    <div class="make-logo-circle">
                        <img src="{{ asset('images/brands/all.svg') }}" class="make-logo-img" alt="All" onerror="this.style.display='none'; this.parentElement.querySelector('.make-initial-fallback').style.display='block'">
                        <span class="make-initial-fallback" style="display: none;">All</span>
                    </div>
                    <span class="make-name">All Cars</span>
                </a>

                @foreach($brands as $brand)
                    @php
                        $ext = in_array($brand, $pngBrands) ? 'png' : 'svg';
                    @endphp
                    <a href="{{ route('ads.index', ['brand' => $brand]) }}" class="make-item {{ request('brand') == $brand ? 'active' : '' }}">
                        <div class="make-logo-circle">
                            <img src="{{ asset('images/brands/' . strtolower($brand) . '.' . $ext) }}" class="make-logo-img" alt="{{ $brand }}" onerror="this.style.display='none'; this.parentElement.querySelector('.make-initial-fallback').style.display='block'">
                            <span class="make-initial-fallback" style="display: none;">{{ substr($brand, 0, 1) }}</span>
                        </div>
                        <span class="make-name">{{ $brand }}</span>
                    </a>
                @endforeach
            </div>
        </div>

        <div class="section-header">
            <h2 class="section-title">Available Listings</h2>
            <span class="section-subtitle">{{ $ads->count() }} cars available</span>
        </div>
        
        <div class="cards-grid">
            @forelse($ads as $ad)
                @include('components.mini_car_card', ['ad' => $ad])
            @empty
                <div class="empty-state">
                    <h3>No cars found</h3>
                    <p>Be the first to post a listing!</p>
                    <a href="{{ route('ads.create') }}" style="display: inline-block; margin-top: 1rem; padding: 0.875rem 2rem; background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); color: white; text-decoration: none; border-radius: 12px; font-weight: 700; transition: all 0.3s ease; box-shadow: 0 10px 30px rgba(59, 130, 246, 0.4);" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 15px 40px rgba(59, 130, 246, 0.6)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 10px 30px rgba(59, 130, 246, 0.4)'">Post Your First Ad</a>
                </div>
            @endforelse
        </div>
    </main>
    
    @include('components.vip_modal')
@endsection

@push('scripts')
    <script>
        // Auto-scroll to listings if filters are active
        document.addEventListener('DOMContentLoaded', () => {
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.toString().length > 0) {
                const target = document.querySelector('.browse-make-section');
                
                if(target) {
                    setTimeout(() => {
                        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }, 100);
                }
            }
            
            // Add fade-in animation to cards
            const cards = document.querySelectorAll('.vip-card');
            cards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(30px)';
                setTimeout(() => {
                    card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 100);
            });
        });
    </script>
@endpush
