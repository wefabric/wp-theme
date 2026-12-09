@php
    $imageCaption = $image['caption'] ?? '';
    $imageUrl = $image['url'] ?? '';
    $imageAlt = $image['alt'] ?? '';
    $imageId = $image['id'] ?? '';
    $imageLinkUrl = $image['link']['url'] ?? '';
    $imageLinkTarget = $image['link']['target'] ?? '';
    $imageLinkTitle = $image['link']['title'] ?? '';
@endphp

<div class="image-item group h-full w-full @if ($flyinEffect) image-hidden @endif">
    <div class="custom-styling relative overflow-hidden rounded-{{ $borderRadius }}">
        @if ($imageId)
            @if ($imageLinkUrl)
                <div class="card-overlay absolute w-full h-full ">
                    <a href="{{ $imageLinkUrl }}" target="{{ $imageLinkTarget }}" aria-label="{{ sprintf(__('Ga naar %s pagina', 'themosis'), $imageLinkTitle) }}" class="card-overlay absolute left-0 top-0 w-full h-full bg-primary z-10 opacity-0 group-hover:opacity-50 transition-opacity duration-300 ease-in-out">
                        <span class="sr-only">{{ sprintf(__('Ga naar %s pagina', 'themosis'), $imageLinkTitle) }}</span>
                    </a>
                </div>
            @endif
            @if ($enableLightbox && !$imageLinkUrl)
                <a href="{{ $imageUrl }}" class="glightbox-{{ $lightboxId }}" data-gallery="gallery-{{ $lightboxId }}">
            @endif
            @include('components.image', [
                'image_id'   => $image['id'],
                'size'       => 'full',
                'object_fit' => $image['object_fit'],
                'img_class'  =>
                    $image['img_class'] . ' ' .
                    $image['img_style'] . ' ' .
                    'transform ease-in-out duration-300 ' .
                    ($imageLinkUrl ? 'group-hover:scale-110 ' : ''),
                'alt'        => $image['alt'],
            ])
            @if ($enableLightbox && !$imageLinkUrl)
                </a>
            @endif
        @endif
    </div>
    @if ($imageCaption)
        @if ($imageLinkUrl) <a href="{{ $imageLinkUrl }}" target="{{ $imageLinkTarget }}" aria-label="{{ sprintf(__('Ga naar %s', 'themosis'), $imageLinkTitle) }}">@endif
            <div class="caption-text text-lg text-left font-bold mt-2 text-{{ $captionColor }}">{!! $imageCaption !!}</div>
        @if ($imageLinkUrl) </a> @endif
    @endif
</div>