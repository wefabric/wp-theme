<div id="{!! trim(preg_replace('/[^a-z0-9]+/', '-', strtolower(html_entity_decode($pageTitle))), '-') !!}" class="content-under-card-item card-item group h-full @if ($cardVisual == 'featured_image' && $featuredImageId) featured-image-card  @elseif ($cardVisual == 'icon' && $pageIcon) icon-card @elseif ($cardVisual == 'image' && $imageId) image-card @endif @if ($flyinEffect) card-hidden @endif">
    <div class="custom-radius bg-{{ $cardBackgroundColor }} rounded-{{ $borderRadius }} h-full flex flex-col {{ $hoverEffectClass }} duration-300 ease-in-out overflow-hidden">
        <div class="image-wrapper">
            <div class="image-container h-[360px] relative overflow-hidden rounded-t-{{ $borderRadius }}">

                @if (!empty($visibleElements) && in_array('category', $visibleElements))
                    @if (!empty($terms) && is_array($terms) && !is_bool($terms))
                        <div class="card-categories absolute z-20 top-[15px] left-[15px] flex flex-wrap gap-2">
                            @foreach ($terms as $term)
                                @php
                                    $categoryColor = get_field('category_color', $term);
                                    $categoryIcon = get_field('category_icon', $term);
                                    $categoryImage = get_field('category_image', $term);
                                @endphp
                                <div style="background-color: {{ $categoryColor }}" class="card-category @if(empty($categoryColor)) bg-primary @endif text-white px-4 py-2 rounded-full flex items-center gap-x-1">
                                    @if($categoryImage)
                                        <img src="{{ wp_get_attachment_image_url($categoryImage, 'thumbnail') }}" alt="{{ $term->name }}" class="w-5 h-5 object-contain">
                                    @endif
                                    {!! $categoryIcon !!} <span>{!! $term->name !!}</span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                @endif

                @if ($cardVisual == 'featured_image' && $featuredImageId)
                    @if($linkEnabled)
                    <a href="{{ $pageUrl }}" aria-label="{{ sprintf(__('Ga naar %s pagina', 'themosis'), $pageTitle) }}"
                       class="card-overlay absolute left-0 top-0 w-full h-full @if ($cardOverlayColor) opacity-50 group-hover:opacity-50 bg-{{ $cardOverlayColor }} @else opacity-0 group-hover:opacity-50 bg-primary @endif z-10 transition-opacity duration-300 ease-in-out">
                        <span class="sr-only">{{ sprintf(__('Ga naar %s pagina', 'themosis'), !empty($customPageTitle) ? $customPageTitle : $pageTitle) }}</span>
                    </a>
                    @else
                    <div class="card-overlay absolute left-0 top-0 w-full h-full @if ($cardOverlayColor) opacity-50 group-hover:opacity-50 bg-{{ $cardOverlayColor }} @else opacity-0 group-hover:opacity-50 bg-primary @endif z-10 transition-opacity duration-300 ease-in-out"></div>
                    @endif

                    @include('components.image', [
                     'image_id' => $featuredImageId,
                     'size' => 'full',
                     'object_fit' => 'cover',
                     'img_class' => 'w-full h-full object-cover transform ease-in-out duration-300 group-hover:scale-110 rounded-t-' . $borderRadius,
                     'alt' => $pageTitle
                  ])
                @elseif ($cardVisual == 'icon' && $pageIcon)
                    @if($linkEnabled)
                    <a href="{{ $pageUrl }}" aria-label="{{ sprintf(__('Ga naar %s pagina', 'themosis'), $pageTitle) }}"
                       class="card-overlay absolute left-0 top-0 w-full h-full">
                        <span class="sr-only">{{ sprintf(__('Ga naar %s pagina', 'themosis'), !empty($customPageTitle) ? $customPageTitle : $pageTitle) }}</span>
                    </a>
                    @else
                    <div class="card-overlay absolute left-0 top-0 w-full h-full"></div>
                    @endif
                    <div class="h-full flex justify-center items-center">
                        @if($linkEnabled)
                        <a class="page-icon" href="{{ $pageUrl }}" aria-label="{{ sprintf(__('Ga naar %s pagina', 'themosis'), $pageTitle) }}">
                            <i class="text-{{ $cardIconColor }} relative z-20 text-[200px] fa-{{ $pageIcon['style'] }} fa-{{ $pageIcon['id'] }} group-hover:scale-110 group-hover:text-primary transition-all duration-300 ease-in-out"></i>
                            <span class="sr-only">{{ sprintf(__('Ga naar %s pagina', 'themosis'), !empty($customPageTitle) ? $customPageTitle : $pageTitle) }}</span>
                        </a>
                        @else
                        <div class="page-icon">
                            <i class="text-{{ $cardIconColor }} relative z-20 text-[200px] fa-{{ $pageIcon['style'] }} fa-{{ $pageIcon['id'] }} group-hover:scale-110 group-hover:text-primary transition-all duration-300 ease-in-out"></i>
                        </div>
                        @endif
                    </div>
                @elseif ($cardVisual == 'image' && $imageId)
                    @if($linkEnabled)
                    <a href="{{ $pageUrl }}" aria-label="{{ sprintf(__('Ga naar %s pagina', 'themosis'), $pageTitle) }}"
                       class="card-overlay absolute left-0 w-full h-full @if ($cardOverlayColor) opacity-50 group-hover:opacity-50 bg-{{ $cardOverlayColor }} @else opacity-0 group-hover:opacity-50 bg-primary @endif z-10 transition-opacity duration-300 ease-in-out">
                        <span class="sr-only">{{ sprintf(__('Ga naar %s pagina', 'themosis'), !empty($customPageTitle) ? $customPageTitle : $pageTitle) }}</span>
                    </a>
                    @else
                    <div class="card-overlay absolute left-0 w-full h-full @if ($cardOverlayColor) opacity-50 group-hover:opacity-50 bg-{{ $cardOverlayColor }} @else opacity-0 group-hover:opacity-50 bg-primary @endif z-10 transition-opacity duration-300 ease-in-out"></div>
                    @endif
                    @include('components.image', [
                       'image_id' => $imageId,
                       'size' => 'full',
                       'object_fit' => 'cover',
                       'img_class' => 'w-full h-full object-cover transform ease-in-out duration-300 group-hover:scale-110 rounded-t-' . $borderRadius,
                       'alt' => $pageTitle
                    ])
                @endif
            </div>
        </div>
        @if (!empty($visibleElements) && is_array($visibleElements) &&
            (in_array('title_text', $visibleElements) ||
             in_array('overview_text', $visibleElements) ||
             in_array('button', $visibleElements)))
            <div class="content-box h-full flex flex-col gap-y-4 p-6 xl:p-8">
                @if (in_array('title_text', $visibleElements) && $pageTitle)
                    @if($linkEnabled)
                    <a href="{{ $pageUrl }}" aria-label="{{ sprintf(__('Ga naar %s pagina', 'themosis'), $pageTitle) }}"
                       class="card-title h3 text-{{ $cardTitleColor }} relative z-20 font-bold group-hover:text-primary transition-all duration-300 ease-in-out">
                        {!! !empty($customPageTitle) ? $customPageTitle : $pageTitle !!}
                    </a>
                    @else
                    <div class="card-title h3 text-{{ $cardTitleColor }} relative z-20 font-bold group-hover:text-primary transition-all duration-300 ease-in-out">
                        {!! !empty($customPageTitle) ? $customPageTitle : $pageTitle !!}
                    </div>
                    @endif
                @endif
                @if (in_array('overview_text', $visibleElements) && $pageExcerpt)
                    <p class="card-excerpt text-{{ $cardTextColor }}">{{ $pageExcerpt }}</p>
                @endif
                @if (in_array('button', $visibleElements))
                    @if ($buttonCardText)
                        <div class="button-container mt-auto z-10">
                            @include('components.buttons.default', [
                                'text' => $buttonCardText,
                                'href' => $linkEnabled ? $pageUrl : '',
                                'alt' => $buttonCardText,
                                'colors' => 'btn-' . $buttonCardColor . ' btn-' . $buttonCardStyle,
                                'class' => 'rounded-lg',
                                'icon' => $buttonCardIcon,
                            ])
                        </div>
                    @endif
                @endif
            </div>
        @endif
</div>
</div>