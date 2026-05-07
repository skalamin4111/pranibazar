<div class="card animal-card h-100">
    @php
        $img = $animal->primaryImage ?? $animal->images->first() ?? null;
    @endphp

    <a href="{{ route('animals.show', $animal) }}">
        @if($img)
        <img src="{{ asset('storage/' . $img->image_path) }}" class="card-img-top" alt="{{ $animal->title }}">
        @else
        <div class="card-img-top d-flex align-items-center justify-content-center bg-light" style="height:200px;font-size:4rem;">
            {{ $animal->category->icon ?? '🐄' }}
        </div>
        @endif
    </a>

    <div class="card-body d-flex flex-column p-3">
        <div class="d-flex justify-content-between align-items-start mb-1">
            <span class="badge-category">{{ $animal->category->icon ?? '' }} {{ $animal->category->name ?? __('messages.animal') }}</span>
            @if($animal->location)
            <small class="text-muted"><i class="bi bi-geo-alt-fill text-danger"></i> {{ $animal->location->union_name }}, {{ __('messages.ward') }} {{ $animal->location->ward }}</small>
            @endif
        </div>

        <h6 class="fw-bold mt-2 mb-1">
            <a href="{{ route('animals.show', $animal) }}" class="text-dark text-decoration-none stretched-link">
                {{ Str::limit($animal->title, 45) }}
            </a>
        </h6>

        <div class="text-muted small mb-2">
            @if($animal->breed) <span>{{ $animal->breed }}</span> · @endif
            <span>{{ $animal->age_string }}</span>
            @if($animal->weight_kg) · <span>{{ $animal->weight_kg }} {{ __('messages.kg') }}</span> @endif
        </div>

        <div class="mt-auto d-flex justify-content-between align-items-center">
            <span class="price-tag">{{ $animal->formatted_price }}</span>
            <small class="text-muted"><i class="bi bi-eye"></i> {{ $animal->views }}</small>
        </div>
    </div>
</div>
