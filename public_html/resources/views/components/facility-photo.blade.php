@props(['path' => null, 'alt', 'variant' => 'card', 'imageId' => null])

@php($src = \App\Helpers\ImageOptimizer::getImageUrl($path, false))

<span class="facility-photo facility-photo--{{ $variant }}">
    <span class="facility-photo-placeholder" aria-hidden="true" title="Foto belum tersedia">
        <i class="fas fa-image"></i>
        <span class="facility-photo-caption">Foto belum tersedia</span>
    </span>

    @if ($src || $imageId)
        <img @if ($imageId) id="{{ $imageId }}" data-original-src="{{ $src }}" @else loading="lazy" @endif
             @if ($src) src="{{ $src }}" @else hidden @endif
             alt="{{ $alt }}" decoding="async" onerror="this.hidden = true">
    @endif
</span>

@once
    @push('styles')
        <style>
            .facility-photo {
                position: relative;
                display: block;
                width: 100%;
                height: 100%;
                overflow: hidden;
                background: #eef3f9;
            }

            .facility-photo--thumbnail {
                width: 4rem;
                height: 3rem;
                border: 1px solid #d5e0ec;
                border-radius: .4rem;
            }

            .facility-photo--preview {
                width: min(100%, 20rem);
                height: auto;
                aspect-ratio: 4 / 3;
                border: 1px solid #d5e0ec;
                border-radius: .5rem;
            }

            .facility-photo-placeholder, .facility-photo > img {
                position: absolute;
                inset: 0;
                width: 100%;
                height: 100%;
            }

            .facility-photo-placeholder {
                display: flex;
                align-items: center;
                justify-content: center;
                flex-direction: column;
                gap: .5rem;
                padding: .5rem;
                background: linear-gradient(145deg, #f1f6fb, #e1ebf6);
                color: #405b77;
                text-align: center;
            }

            .facility-photo-placeholder i { font-size: 1.6rem; }
            .facility-photo-caption { font-size: .875rem; font-weight: 600; }
            .facility-photo--thumbnail .facility-photo-placeholder i { font-size: 1rem; }
            .facility-photo--thumbnail .facility-photo-caption { display: none; }

            .facility-photo > img {
                object-fit: cover;
                background: #eef3f9;
            }

            .facility-photo--preview > img { object-fit: contain; }
            .facility-photo > img[hidden] { display: none; }
        </style>
    @endpush
@endonce
