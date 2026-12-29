@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/compact-navbar.css') }}?v=1.0.0">
    <link rel="stylesheet" href="{{ asset('css/compact-products.css') }}?v=1.0.1">
    <link rel="stylesheet" href="{{ asset('css/compact-footer.css') }}?v=2.0">
    <link rel="stylesheet" href="{{ asset('css/compact-layout.css') }}?v=1.0.0">
    <link rel="stylesheet" href="{{ asset('css/compact-detail.css') }}?v=1.0.0">
@endpush

@section('content')
    @include('general.navbar-premium')

    @php
        $cpdFallback = asset('img/defectocompact.jpg');
        $selectedColorId = $selectedColorId ?? null;
        $cpdColors = $product->colors;
        $cpdSizes = $product->sizes;
        $cpdColor = $cpdColors->first(function ($color) use ($selectedColorId) {
            return (string) $color->id === (string) $selectedColorId;
        }) ?? $cpdColors->first();
        $cpdColorId = $cpdColor ? (string) $cpdColor->id : null;

        $cpdRaw = is_array($product->images)
            ? $product->images
            : json_decode($product->images ?? '[]', true);
        $cpdGeneral = collect(is_array($cpdRaw) ? $cpdRaw : [])
            ->filter(function ($path) { return is_string($path) && trim($path) !== ''; })
            ->map(function ($path) { return asset('storage/'.ltrim($path, '/')); })
            ->values()->all();
        $cpdColorGallery = [];
        foreach ($cpdColors as $color) {
            $cpdColorGallery[(string) $color->id] = $product->colorImages
                ->where('color_id', $color->id)
                ->pluck('image')
                ->filter(function ($path) { return is_string($path) && trim($path) !== ''; })
                ->map(function ($path) { return asset('storage/'.ltrim($path, '/')); })
                ->values()->all();
        }
        $cpdImages = $cpdColorId !== null
            ? ($cpdColorGallery[$cpdColorId] ?? [])
            : [];
        if (empty($cpdImages)) $cpdImages = $cpdGeneral ?: [$cpdFallback];
        $cpdStock = max(0, (int) ($product->stock ?? 0));
        $cpdDescription = trim((string) ($product->description ?? ''));
        $cpdGalleryData = [
            'general' => $cpdGeneral,
            'colors' => (object) $cpdColorGallery,
            'initial' => $cpdImages,
            'fallback' => $cpdFallback,
            'name' => $product->name,
        ];
    @endphp

    <main class="compact-detail" id="compactProductDetail">
        <div class="cpd-container">
            <nav class="cpd-breadcrumb" aria-label="Ruta de navegación">
                <a href="{{ url('/') }}">Inicio</a>
                <i class="fas fa-chevron-right" aria-hidden="true"></i>
                <a href="{{ route('store') }}">Tienda</a>
                @if($product->taxonomy)
                    <i class="fas fa-chevron-right" aria-hidden="true"></i>
                    <a href="{{ route('store', ['categories' => $product->taxonomy->id]) }}">{{ $product->taxonomy->name }}</a>
                @endif
                <i class="fas fa-chevron-right" aria-hidden="true"></i>
                <span aria-current="page">{{ $product->name }}</span>
            </nav>

            <div class="cpd-product-layout">
                @include('detail-premium.gallery')
                @include('detail-premium.purchase')
            </div>

            @include('detail-premium.information')
        </div>

        @include('detail-premium.related')
    </main>

    @include('general.footer')
@endsection

@push('scripts')
    <script src="{{ asset('js/compact-navbar.js') }}?v=1.0.0"></script>
    <script src="{{ asset('js/compact-footer.js') }}?v=2.0"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        window.CompactDetailGallery = @json($cpdGalleryData);
    </script>
    <script src="{{ asset('js/compact-detail.js') }}?v=1.0.0"></script>
    {{-- addcart.js debe cargarse una sola vez, desde layouts.app si ya se encuentra allí. --}}
@endpush
