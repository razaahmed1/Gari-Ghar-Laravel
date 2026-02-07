@extends('layouts.app')

@push('styles')
<style>
    /* Lightbox Styles */
    .lightbox-modal {
        display: none;
        position: fixed;
        z-index: 10000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        overflow: hidden;
        background-color: rgba(0, 0, 0, 0.95);
        backdrop-filter: blur(5px);
        align-items: center;
        justify-content: center;
    }

    .lightbox-content {
        position: relative;
        max-width: 90%;
        max-height: 90%;
        margin: auto;
        border-radius: 4px;
        box-shadow: 0 0 50px rgba(0,0,0,0.5);
    }

    .lightbox-img {
        width: auto;
        height: auto;
        max-width: 100%;
        max-height: 90vh;
        display: block;
        object-fit: contain;
        animation: zoomIn 0.3s ease;
    }

    .lightbox-close {
        position: absolute;
        top: 20px;
        right: 30px;
        color: #f1f1f1;
        font-size: 40px;
        font-weight: bold;
        transition: 0.3s;
        cursor: pointer;
        z-index: 10001;
    }

    .lightbox-close:hover,
    .lightbox-close:focus {
        color: #38bdf8;
        text-decoration: none;
        cursor: pointer;
    }

    .lightbox-prev, .lightbox-next {
        cursor: pointer;
        position: absolute;
        top: 50%;
        width: auto;
        padding: 16px;
        margin-top: -50px;
        color: white;
        font-weight: bold;
        font-size: 30px;
        transition: 0.3s linear;
        border-radius: 0 3px 3px 0;
        user-select: none;
        background-color: rgba(0,0,0,0.3);
        text-decoration: none;
         z-index: 10001;
    }

    .lightbox-next {
        right: 10px;
        border-radius: 3px 0 0 3px;
    }

    .lightbox-prev {
        left: 10px;
        border-radius: 3px 0 0 3px;
    }

    .lightbox-prev:hover, .lightbox-next:hover {
        background-color: rgba(56, 189, 248, 0.8);
        transform: scale(1.1);
    }

    @keyframes zoomIn {
        from {transform:scale(0.9);opacity:0}
        to {transform:scale(1);opacity:1}
    }
    
    /* Main Gallery Image Hover */
    .ad-gallery-main {
        cursor: zoom-in;
        position: relative;
        overflow: hidden;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    .ad-gallery-main::after {
        content: '🔍 Click to Enlarge';
        position: absolute;
        bottom: 10px;
        right: 10px;
        background: rgba(0,0,0,0.6);
        color: #fff;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 0.8rem;
        opacity: 0;
        transition: opacity 0.3s;
        pointer-events: none;
    }
    .ad-gallery-main:hover::after {
        opacity: 1;
    }

    /* Thumbnails */
    .ad-gallery-thumb {
        cursor: pointer;
        transition: transform 0.2s, border-color 0.2s;
        border: 2px solid transparent;
        border-radius: 8px;
        object-fit: cover;
    }
    .ad-gallery-thumb:hover {
        transform: translateY(-2px);
        border-color: #38bdf8;
    }

    /* VIP Polish */
    .ad-price {
        background: linear-gradient(90deg, #38bdf8, #6366f1);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        font-size: 2.2rem;
        margin-bottom: 0.5rem;
        display: inline-block;
    }

    .ad-detail-main {
        border: 1px solid rgba(255, 255, 255, 0.1);
        background: rgba(255, 255, 255, 0.98); /* Slightly richer white */
    }
    
    .ad-feature-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 1rem;
        margin-bottom: 2rem;
    }

    .ad-feature-item {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        padding: 1rem;
        border-radius: 12px;
        text-align: center;
        border: 1px solid #e2e8f0;
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .ad-feature-item:hover {
        transform: translateY(-3px);
        box-shadow: 0 4px 12px rgba(56, 189, 248, 0.15);
        border-color: #38bdf8;
    }
    .ad-feature-item span {
        font-weight: 700;
        color: #0f172a;
        font-size: 1.1rem;
    }
    .ad-feature-item small {
        color: #64748b;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    /* Contact Button Pulse */
    @keyframes pulse-glow {
        0% { box-shadow: 0 0 0 0 rgba(56, 189, 248, 0.4); }
        70% { box-shadow: 0 0 0 10px rgba(56, 189, 248, 0); }
        100% { box-shadow: 0 0 0 0 rgba(56, 189, 248, 0); }
    }
    .ad-contact-phone {
        background: linear-gradient(90deg, #0ea5e9, #2563eb);
        color: white !important;
        padding: 0.8rem 1.5rem;
        border-radius: 99px;
        text-align: center;
        display: block;
        margin-top: 1rem;
        animation: pulse-glow 2s infinite;
    }
    .ad-contact-phone:hover {
        transform: scale(1.02);
        color: white !important;
    }

    /* Mobile Responsive Tweaks */
    @media (max-width: 768px) {
        .ad-feature-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }
</style>
@endpush

@section('content')
    <main class="container">
        <div class="ad-detail-container">
            <div class="ad-detail-main">
                <!-- Responsive Image Gallery -->
                <div class="ad-gallery">
                    <div class="ad-gallery-main" onclick="openLightbox();">
                        @if ($ad->images && count($ad->images) > 0)
                            <img id="mainImage" src="{{ asset('storage/' . $ad->images[0]) }}" alt="{{ $ad->title }}" class="ad-gallery-img">
                        @else
                            <img id="mainImage" src="{{ asset('logo.png') }}" alt="No Image" class="ad-gallery-img" style="object-fit: contain; padding: 2rem; background: #f8fafc;">
                        @endif
                    </div>
                    <div class="ad-gallery-thumbs">
                        @if ($ad->images && count($ad->images) > 0)
                            @foreach ($ad->images as $index => $image)
                                <img src="{{ asset('storage/' . $image) }}" alt="Thumb" class="ad-gallery-thumb" onclick="event.stopPropagation(); setMainImage(this, {{ $index }})">
                            @endforeach
                        @endif
                    </div>
                </div>
                <div class="ad-detail-info">
                    <h1 class="ad-title">{{ $ad->title }}</h1>
                    <div class="ad-meta">
                        {{ $ad->year }} • {{ number_format($ad->mileage) }} KM • {{ $ad->city }}
                    </div>
                    <div class="ad-price">PKR {{ number_format($ad->price) }}</div>
                    
                    <!-- Feature Grid -->
                    <div class="ad-feature-grid">
                        <div class="ad-feature-item"><span>{{ $ad->year }}</span><br><small>Year</small></div>
                        <div class="ad-feature-item"><span>{{ number_format($ad->mileage) }} km</span><br><small>Mileage</small></div>
                        <div class="ad-feature-item"><span>{{ $ad->fuel_type ?? 'N/A' }}</span><br><small>Fuel</small></div>
                        <div class="ad-feature-item"><span>{{ $ad->transmission ?? 'N/A' }}</span><br><small>Transmission</small></div>
                    </div>

                    <div class="ad-description">
                        <h3>Description</h3>
                        <p style="white-space: pre-line;">{{ $ad->description }}</p>
                    </div>

                    <div class="ad-specs-grid">
                        <div><strong>Registered In:</strong> {{ $ad->registered_in ?? 'N/A' }}</div>
                        <div><strong>Color:</strong> {{ $ad->color ?? 'N/A' }}</div>
                        <div><strong>Assembly:</strong> {{ $ad->assembly ?? 'N/A' }}</div>
                        <div><strong>Engine Capacity:</strong> {{ $ad->engine_capacity }} cc</div>
                        <div><strong>Body Type:</strong> {{ $ad->body_type ?? 'N/A' }}</div>
                        <div><strong>Posted On:</strong> {{ $ad->created_at->format('M d, Y') }}</div>
                        <div><strong>Ad ID:</strong> #{{ $ad->id }}</div>
                    </div>
                </div>
            </div>
            <div class="ad-detail-side">
                <div class="ad-contact-card">
                    <h3>Contact Seller</h3>
                    <div><strong style="font-size: 1.1rem; color: #1e293b;">{{ $ad->seller_name }}</strong></div>
                    <a href="tel:{{ $ad->phone }}" class="ad-contact-phone">📞 {{ $ad->phone }}</a>
                    
                    <div class="ad-contact-actions professional-actions" style="margin-top: 1rem; display: flex; gap: 0.5rem;">
                        @php
                            $whatsappNumber = preg_replace('/[^0-9]/', '', $ad->phone);
                        @endphp
                        <a href="https://wa.me/{{ $whatsappNumber }}" class="ad-contact-action" target="_blank" style="background:#25D366; color:white; padding:0.5rem 1rem; border-radius:0.5rem; text-decoration:none; flex:1; text-align:center;">
                            <strong>WhatsApp</strong>
                        </a>
                    </div>

                    <p class="ad-contact-note">Verify details & meet in public place before payment.</p>
                </div>
                <div class="ad-quick-info">
                    <h4>Quick Info</h4>
                    <p>Posted: <strong>{{ $ad->created_at->diffForHumans() }}</strong></p>
                    <p>Ref ID: <strong>{{ $ad->id }}</strong></p>
                </div>
            </div>
        </div>
    </main>

    <!-- Lightbox Modal -->
    <div id="lightbox" class="lightbox-modal">
        <span class="lightbox-close" onclick="closeLightbox()">&times;</span>
        <div class="lightbox-content">
            <a class="lightbox-prev" onclick="changeSlide(-1)">&#10094;</a>
            <img class="lightbox-img" id="lightbox-img" src="">
            <a class="lightbox-next" onclick="changeSlide(1)">&#10095;</a>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
    // Gallery Data
    const images = @json($ad->images ? array_map(fn($img) => asset('storage/' . $img), $ad->images) : []);
    let currentIndex = 0;

    // Set Main Image from Thumb click
    function setMainImage(img, index) {
        document.getElementById('mainImage').src = img.src;
        currentIndex = index;
    }

    // Lightbox Logic
    function openLightbox() {
        if (images.length === 0) return;
        document.getElementById('lightbox').style.display = "flex";
        document.getElementById('lightbox-img').src = images[currentIndex];
        document.body.style.overflow = "hidden"; // Disable scroll
    }

    function closeLightbox() {
        document.getElementById('lightbox').style.display = "none";
        document.body.style.overflow = "auto"; // Enable scroll
    }

    function changeSlide(n) {
        currentIndex += n;
        if (currentIndex >= images.length) { currentIndex = 0; }
        if (currentIndex < 0) { currentIndex = images.length - 1; }
        document.getElementById('lightbox-img').src = images[currentIndex];
        // Also update main image in background
        document.getElementById('mainImage').src = images[currentIndex];
    }

    // Keyboard navigation
    document.addEventListener('keydown', function(event) {
        if (document.getElementById('lightbox').style.display === "flex") {
            if (event.key === "ArrowLeft") changeSlide(-1);
            if (event.key === "ArrowRight") changeSlide(1);
            if (event.key === "Escape") closeLightbox();
        }
    });
    
    // Close on click outside
    document.getElementById('lightbox').addEventListener('click', function(e) {
        if (e.target === this) closeLightbox();
    });
    </script>
@endpush
