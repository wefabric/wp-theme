@php
    $hasPosts = !\Theme\Helpers\Author::hasAuthorNewsBlock($employeeId) && !empty(\Theme\Helpers\Author::postIdsForEmployee($employeeId));
    $firstName = get_field('first_name', $employeeId) ?: get_the_title($employeeId);
@endphp

@if ($hasPosts)
    @include('gutenberg.blocks.nieuws.index', [
        'block' => [
            'data' => [
                'display_type' => 'show_author',
                'title' => "Berichten van {$firstName}",
                'show_slider' => false,
                'show_element' => ['date', 'overview_text'],
            ],
        ],
    ])
@endif
