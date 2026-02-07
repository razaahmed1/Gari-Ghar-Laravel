@php
    // Helper for time ago
    use Illuminate\Support\Carbon;
@endphp
<div class="car-card vip-card" onclick="openCarDetailModal(
    '{{ $ad->title }}',
    @json(array_map(fn($img) => asset('storage/' . $img), $ad->images ?? [])),
    '{{ $ad->km ? number_format($ad->km) . ' km' : 'N/A' }}',
    '{{ $ad->city }}',
    'Rs {{ \App\Models\Ad::formatPkPrice($ad->price) }}',
    '{{ $ad->user_name ?? 'Seller' }}',
    '{{ $ad->created_at->diffForHumans() }}',
    '{{ $ad->year ?? 'N/A' }}',
    '{{ $ad->description }}',
    '{{ $ad->phone }}',
    '{{ $ad->email ?? '' }}'
);">
    @if($ad->images && count($ad->images) > 0)
        <div class="car-card-image-wrap">
            <img src="{{ asset('storage/' . $ad->images[0]) }}" 
                 class="car-card-image" 
                 alt="{{ $ad->title }}"
                 loading="lazy">
            <span class="badge-featured">FEATURED</span>
        </div>
    @else
        <div class="car-card-image-wrap">
            <div class="no-image-placeholder">No Image</div>
        </div>
    @endif
    <div class="car-card-content">
        <!-- Car Name -->
        <div class="vip-car-title-row">
            <h3 class="vip-car-title">{{ Str::limit($ad->title, 60) }}</h3>
        </div>
        <!-- Price -->
        <div class="vip-price-row">
            <span class="vip-price-icon">💰</span>
            <span class="vip-price-text">Rs {{ \App\Models\Ad::formatPkPrice($ad->price) }}</span>
        </div>
        <!-- Owner and Contact -->
        <div class="vip-owner-contact-row">
            <span class="vip-owner-icon">👤</span>
            <span class="vip-owner-name">{{ $ad->user_name ?? 'Owner' }}</span>
            <a href="https://wa.me/{{ preg_replace('/[^\d]/', '', $ad->phone) }}" target="_blank" class="action-btn whatsapp-btn vip-contact-btn" title="WhatsApp">
                <img src="{{ asset('whatsapp-icon.svg') }}" alt="WhatsApp" style="width:24px;height:24px;display:block;" />
            </a>
            @if($ad->email)
            <a href="mailto:{{ $ad->email }}" class="action-btn mail-btn vip-contact-btn" title="Email">
                <span class="vip-icon">✉️</span>
            </a>
            @endif
        </div>
        <!-- Footer: Brand/Model and Time -->
        <div class="car-footer vip-footer">
            <span class="car-brand">{{ $ad->brand ?? 'Brand' }} {{ $ad->model ?? 'Model' }}</span>
            <span class="car-time">{{ Carbon::parse($ad->created_at)->diffForHumans() }}</span>
        </div>
    </div>
</div>
