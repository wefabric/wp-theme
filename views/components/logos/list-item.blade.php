@php
    $fields = get_fields($logo);
    $logoImage = $fields['logo'] ?? '';

    // Weergave
    $visibleElements = $block['data']['show_element'] ?? [];
    $logoTitle = get_the_title($logo);
    $logoSummary = get_the_excerpt($logo);

    $logoLinkType = $block['data']['logo_link'] ?? 'page_link';
    $logoExternalTarget = '_blank';
    $logoAnchorText = '';
    if ($logoLinkType === 'page_link') {
        $logoUrl = is_post_type_viewable(get_post_type($logo)) ? get_permalink($logo) : '';
    } elseif ($logoLinkType === 'external_link') {
        $logoLinkData = $fields['link'] ?? '';
        $logoUrl = is_array($logoLinkData) ? ($logoLinkData['url'] ?? '') : $logoLinkData;
        $logoExternalTarget = is_array($logoLinkData) ? ($logoLinkData['target'] ?? '_blank') : '_blank';
        $logoAnchorText = is_array($logoLinkData) ? ($logoLinkData['title'] ?? '') : '';
    } elseif ($logoLinkType === 'no_link') {
        $logoUrl = '';
    } else {
        $logoUrl = '';
    }

    $logoCategories = get_the_terms($logo, 'logo_categories');
@endphp

<div class="logo-item group h-full @if ($flyinEffect) logo-hidden @endif" @if ($flyinEffect) data-logo-flyin-id="{{ $logo }}" @endif>
    <div class="custom-logo-styling h-full relative rounded-{{ $borderRadius }} @if($logoUrl) group-hover:-translate-y-4 duration-300 ease-in-out @endif">
        <div class="background flex items-center justify-center w-full relative p-4 md:p-6 bg-{{ $logoBackgroundColor }}">
            @if ($logoUrl)
                <a href="{{ $logoUrl }}" @if($logoLinkType === 'external_link') target="{{ $logoExternalTarget }}" @endif
                aria-label="{{ sprintf(__('Ga naar %s pagina', 'themosis'), $logoTitle) }}" class="overlay absolute left-0 top-0 w-full h-full bg-primary z-10 opacity-0 group-hover:opacity-30 transition-opacity duration-300 ease-in-out rounded-{{ $borderRadius }}">
                    <span class="sr-only">{{ sprintf(__('Ga naar %s pagina', 'themosis'), $logoTitle) }}</span>
                </a>
            @endif

            @if (!empty($visibleElements) && in_array('category', $visibleElements))
                <div class="logo-categories absolute z-20 top-[15px] left-[15px] flex flex-wrap gap-2">
                    @foreach ($logoCategories as $category)
                        @php
                            $categoryColor = get_field('category_color', $category);
                            $categoryIcon = get_field('category_icon', $category);
                            $categoryImage = get_field('category_image', $category);
                        @endphp
                        <div style="background-color: {{ $categoryColor }}" class="logo-category @if(empty($categoryColor)) bg-primary @endif text-white px-4 py-2 rounded-full flex items-center gap-x-1">
                            @if($categoryImage)
                                <img src="{{ wp_get_attachment_image_url($categoryImage, 'thumbnail') }}" alt="{{ $category->name }}" class="w-5 h-5 object-contain">
                            @endif
                            {!! $categoryIcon !!} <span>{!! $category->name !!}</span>
                        </div>
                    @endforeach
                </div>
            @endif

            @if ($logoImage)
                @include('components.image', [
                    'image_id' => $logoImage,
                    'size' => 'full',
                    'object_fit' => 'contain',
                    'img_class' => 'w-full h-[180px] transition ease-in-out duration-300'  . ($logoUrl ? 'group-hover:scale-105 ' : '') . 'rounded-' . $borderRadius . ' ' . $logoFilter,
                    'alt' => $logoTitle
                ])
            @endif
        </div>

        @if (!empty($visibleElements) && in_array('name', $visibleElements) && ($logoTitle))
            @if ($logoUrl)<a href="{{ $logoUrl }}" @if($logoLinkType === 'external_link') target="{{ $logoExternalTarget }}" @endif aria-label="{{ sprintf(__('Ga naar %s pagina', 'themosis'), $logoTitle) }}">@endif
                <p class="logo-title mt-2 text-lg text-left font-bold text-{{ $logoTextColor }} @if($logoUrl) group-hover:text-primary @endif">{!! $logoTitle !!}</p>
                @if ($logoUrl)</a> @endif
        @endif
        @if (!empty($visibleElements) && in_array('overview_text', $visibleElements) && ($logoSummary))
            <p class="logo-text text-{{ $logoTextColor }} text-left">{!! $logoSummary !!}</p>
        @endif

    </div>
</div>