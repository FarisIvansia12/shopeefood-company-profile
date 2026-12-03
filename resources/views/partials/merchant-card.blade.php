<a class="merchant-card-link" href="{{ route('merchants.show', $merchant->slug) }}" aria-label="Lihat detail {{ $merchant->name }}">
    <article class="card card-merchant h-100">
        <div class="card-media">
            <img src="{{ $merchant->image_url }}"
                 alt="{{ $merchant->name }}"
                 width="800"
                 height="600"
                 loading="lazy"
                 onerror="this.onerror=null;this.src='{{ asset('images/placeholder.svg') }}';">
            <span class="badge-sample">Data simulasi</span>
        </div>
        <div class="card-body d-flex flex-column p-4">
            <span class="tag tag-primary align-self-start mb-2">{{ $merchant->category }}</span>
            <h3 class="card-title">{{ $merchant->name }}</h3>
            <p class="text-secondary small mb-0 flex-grow-1">{{ $merchant->description }}</p>
            <ul class="list-unstyled merchant-meta mb-0">
                <li><i class="bi bi-geo-alt-fill" aria-hidden="true"></i><span>{{ $merchant->address }}</span></li>
                <li><i class="bi bi-clock-fill" aria-hidden="true"></i><span>{{ $merchant->opening_hours }}</span></li>
                @if ($merchant->price_range)
                    <li><i class="bi bi-tag-fill" aria-hidden="true"></i><span>Kisaran harga: {{ $merchant->price_range }}</span></li>
                @endif
            </ul>
            <span class="merchant-card-action mt-3">Lihat detail <i class="bi bi-arrow-right" aria-hidden="true"></i></span>
        </div>
    </article>
</a>
