@php
$modalData = [
    'title' => $ad->title,
    'images' => $ad->images ? array_map(fn($img) => asset('storage/' . $img), $ad->images) : [],
    'mileage' => number_format($ad->mileage) . ' km',
    'city' => $ad->city,
    'price' => 'PKR ' . \App\Models\Ad::formatPkPrice($ad->price),
    'seller' => (Auth::id() == $ad->user_id) ? null : ($ad->seller_name ?? 'Owner'),
    'posted' => $ad->created_at->diffForHumans(),
    'year' => $ad->year,
    'description' => nl2br(e($ad->description)),
    'phone' => $ad->phone,
    'email' => $ad->email ?? 'test@gmail.com', // Use actual field if exists or default/test
    'fuel' => $ad->fuel_type ?? 'N/A',
    'transmission' => $ad->transmission ?? 'N/A',
    'color' => $ad->color ?? 'N/A',
    'assembly' => $ad->assembly ?? 'N/A',
    'engine' => ($ad->engine_capacity ?? 'N/A') . ' cc',
    'body' => $ad->body_type ?? 'N/A',
    'registered' => $ad->registered_in ?? 'N/A',
    'id' => $ad->id
];
@endphp
<div class="mini-car-card vip-card {{ $cardClass ?? '' }}" 
     onclick="handleCarClick(this)"
     data-ad="{{ json_encode($modalData) }}"
     style="cursor: pointer; position: relative;">
    
    <div class="mini-car-image-wrap">
        @auth
            @if(Auth::id() == $ad->user_id)
                <form action="{{ route('ads.destroy', $ad->id) }}" method="POST" 
                      style="position: absolute; top: 10px; right: 10px; z-index: 100;"
                      onsubmit="return confirm('Are you sure you want to delete this ad?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            onclick="event.stopPropagation();"
                            title="Delete your Ad"
                            style="background: rgba(239, 68, 68, 0.9); color: white; border: none; width: 32px; height: 32px; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 6px rgba(0,0,0,0.2);">
                        <i class="fas fa-trash"></i>
                    </button>
                </form>
            @endif
        @endauth

        @if($ad->images && count($ad->images) > 0)
            <img src="{{ asset('storage/' . $ad->images[0]) }}" class="mini-car-image" alt="{{ $ad->title }}" loading="lazy">
        @else
            <div class="mini-no-image" style="display: flex; align-items: center; justify-content: center; height: 100%; background: #e2e8f0; color: #94a3b8; font-weight: 600; font-size: 0.9rem;">
                <span>No Image Available</span>
            </div>
        @endif
        
        <div class="vip-badge-container">
            @if(isset($ad->is_featured) && $ad->is_featured)
                <span class="mini-badge-featured">FEATURED</span>
            @endif
            <span class="mini-badge-year">{{ $ad->year }}</span>
        </div>
        
        <div class="mini-overlay">
            <span>View Details</span>
        </div>
    </div>

    <div class="mini-car-content">
        <h3 class="mini-car-title">{{ Str::limit($ad->title, 25) }}</h3>
        
        <div class="mini-car-price">PKR {{ \App\Models\Ad::formatPkPrice($ad->price) }}</div>
        
        <div class="mini-car-meta">
            <span>{{ $ad->city }}</span>
            <span class="meta-dot">•</span>
            <span>{{ number_format($ad->mileage) }} km</span>
            <span class="meta-dot">•</span>
            <span>{{ $ad->fuel_type ?? 'N/A' }}</span>
        </div>
    </div>
</div>
