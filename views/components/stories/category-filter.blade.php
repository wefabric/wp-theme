@php
    // Get current category IDs from URL query
    $currentCatIds = isset($_GET['verhaal_category'])
        ? array_map('intval', explode(',', $_GET['verhaal_category']))
        : [];

    $currentTerms = [];
    foreach ($currentCatIds as $catId) {
        $currentTerms[] = get_term($catId, 'verhaal_categories');
    }

    $categories = get_terms([
        'taxonomy' => 'verhaal_categories',
        'hide_empty' => true,
    ]);

    $multipleFilters = $block['data']['multiple_filters_enabled'] ?? false;

    // ❗ Belangrijk: gebruik de huidige URL, NIET get_permalink()
    $currentUrl = home_url(add_query_arg(NULL, NULL));
@endphp

<div class="category-list block flex flex-wrap gap-2 {{ $textClass }}">
    @if($categories && !is_wp_error($categories))
        @php
            // URL zonder filters
            $allCategoriesUrl = remove_query_arg('verhaal_category', $currentUrl);
        @endphp

        <a href="{{ $allCategoriesUrl }}"
           class="category category-link px-4 py-2 rounded-full border-2 border-primary hover:bg-primary hover:text-white {{ empty($currentCatIds) ? 'bg-primary text-white' : '' }}">
            {{ __('Alles', 'themosis') }}
        </a>

        @foreach($categories as $category)
            @php
                $categoryColor = get_field('category_color', 'verhaal_categories_' . $category->term_id);
                $categoryIcon = get_field('category_icon', 'verhaal_categories_' . $category->term_id);

                $isActive = in_array($category->term_id, $currentCatIds);

                if ($multipleFilters) {
                    $newCatIds = $isActive
                        ? array_diff($currentCatIds, [$category->term_id])
                        : array_merge($currentCatIds, [$category->term_id]);
                } else {
                    $newCatIds = $isActive ? [] : [$category->term_id];
                }

                // ❗ Bouw de URL correct met huidige pagina
                $url = empty($newCatIds)
                    ? remove_query_arg('verhaal_category', $currentUrl)
                    : add_query_arg('verhaal_category', implode(',', $newCatIds), $currentUrl);

                $style = '';
                $class = 'category hover:text-white border-2 category-link px-4 py-2 rounded-full';

                if ($isActive && $categoryColor) {
                    $style = "border: 2px solid $categoryColor; background-color: $categoryColor; color: white;";
                    $class .= " bg-primary text-white";
                } elseif ($isActive && !$categoryColor) {
                    $class .= " border-primary bg-primary text-white";
                } elseif (!$isActive && $categoryColor) {
                    $style = "border: 2px solid $categoryColor; color: $categoryColor;";
                    $class .= " border-primary hover:bg-primary hover:text-white";
                } else {
                    $class .= " border-primary hover:bg-primary text-primary hover:text-white";
                }
            @endphp

            <a href="{{ $url }}"
               style="{{ $style }}"
               class="{{ $class }}"
               @if(!$isActive && $categoryColor)
                   onmouseover="this.style.backgroundColor='{{ $categoryColor }}'; this.style.color='white';"
               onmouseout="this.style.backgroundColor=''; this.style.color='{{ $categoryColor }}';"
                    @endif>
                {!! $categoryIcon !!} {!! $category->name !!}
            </a>
        @endforeach
    @endif
</div>
