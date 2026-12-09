@php
    $fields = get_fields($activity);
    $activityThumbnailID = get_post_thumbnail_id($activity);
    $activityTitle = get_the_title($activity);
    $activityUrl = get_permalink($activity);

    // Weergave
    $visibleElements = $block['data']['show_element'] ?? [];
    $activitySummary = get_the_excerpt($activity);
    $activityCategories = get_the_terms($activity, 'activiteit_categories');

    // Check if $fields['dates'] is an array
    if (isset($fields['dates']) && is_array($fields['dates'])) {
        // Sort dates array based on date
        usort($fields['dates'], function ($a, $b) {
            $dateA = DateTime::createFromFormat('d/m/Y', $a['date']);
            $dateB = DateTime::createFromFormat('d/m/Y', $b['date']);

            // If dates are the same, compare start times
            if ($dateA == $dateB) {
                $startTimeA = DateTime::createFromFormat('H:i', $a['start_time']);
                $startTimeB = DateTime::createFromFormat('H:i', $b['start_time']);

                return $startTimeA <=> $startTimeB;
            }
            return $dateA <=> $dateB;
        });
    } else {
        $fields['dates'] = [];
    }

    $dutchMonths = ['', 'januari', 'februari', 'maart', 'april', 'mei', 'juni', 'juli', 'augustus', 'september', 'oktober', 'november', 'december'];
    $formatActivityDate = function (string $dateStr, string $dateEndStr = '') use ($dutchMonths): string {
        $date = DateTime::createFromFormat('d/m/Y', $dateStr);
        if (!$date) return $dateStr;

        if (!empty($dateEndStr)) {
            $dateEnd = DateTime::createFromFormat('d/m/Y', $dateEndStr);
            if ($dateEnd) {
                $dayStart  = (int) $date->format('j');
                $dayEnd    = (int) $dateEnd->format('j');
                $monthEnd  = (int) $dateEnd->format('n');
                $yearEnd   = $dateEnd->format('Y');

                if ((int) $date->format('n') === $monthEnd && $date->format('Y') === $yearEnd) {
                    return $dayStart . ' t/m ' . $dayEnd . ' ' . $dutchMonths[$monthEnd] . ' ' . $yearEnd;
                }

                return $dayStart . ' ' . $dutchMonths[(int) $date->format('n')] . ' ' . $date->format('Y')
                    . ' t/m ' . $dayEnd . ' ' . $dutchMonths[$monthEnd] . ' ' . $yearEnd;
            }
        }

        return (int) $date->format('j') . ' ' . $dutchMonths[(int) $date->format('n')] . ' ' . $date->format('Y');
    };

    // Structured data
    $activityId = is_numeric($activity) ? (int)$activity : ($activity->ID ?? 0);
    $eventSchema = [
        '@type' => 'Event',
        'name' => strip_tags($activityTitle),
        'description' => strip_tags($activitySummary),
        'url' => $activityUrl,
        'eventStatus' => 'https://schema.org/EventScheduled',
        'eventAttendanceMode' => 'https://schema.org/OfflineEventAttendanceMode',
        'organizer' => [
            '@type' => 'Organization',
            'name' => get_bloginfo('name'),
            'url' => get_home_url(),
        ],
    ];

    if ($activityThumbnailID) {
        $eventSchema['image'] = wp_get_attachment_image_url($activityThumbnailID, 'full');
    }

    if (!empty($fields['location'])) {
        $eventSchema['location'] = [
            '@type' => 'Place',
            'name' => $fields['location'],
            'address' => $fields['location'],
        ];
    }

    if (!empty($fields['dates'])) {
        $firstDate = $fields['dates'][0];
        $startDate = DateTime::createFromFormat('d/m/Y H:i', $firstDate['date'] . ' ' . ($firstDate['start_time'] ?: '00:00'));
        if ($startDate) {
            $eventSchema['startDate'] = $startDate->format('c');
        }

        $lastDate = end($fields['dates']);
        $endDateStr = !empty($lastDate['date_end']) ? $lastDate['date_end'] : $lastDate['date'];
        $endTimeStr = !empty($lastDate['end_time']) ? $lastDate['end_time'] : (!empty($lastDate['start_time']) ? $lastDate['start_time'] : '23:59');
        $endDate = DateTime::createFromFormat('d/m/Y H:i', $endDateStr . ' ' . $endTimeStr);
        if ($endDate) {
            $eventSchema['endDate'] = $endDate->format('c');
        }
    }

    if (!empty($fields['costs'])) {
        $eventSchema['offers'] = [
            '@type' => 'Offer',
            'price' => $fields['costs'],
            'priceCurrency' => 'EUR',
            'url' => $activityUrl,
            'availability' => ($fields['activity_full'] ?? false) ? 'https://schema.org/SoldOut' : 'https://schema.org/InStock'
        ];
    }

    // Google keurt Event-markup af op overzichtspagina's met meerdere
    // activiteiten; alleen toevoegen op de eigen activiteitpagina zelf.
    if (is_singular('activiteiten') && get_the_ID() === $activityId) {
        \Wefabric\WPSupport\Schema\JsonLd::addSchema('activity_' . $activityId, $eventSchema);
    }
@endphp

<div class="activiteit-item group h-full @if ($flyinEffect) activity-hidden @endif">
    <div class="activity-wrapper h-full flex flex-col items-center {{ $hoverEffectClass }} duration-300 ease-in-out">
        @if ($activityThumbnailID)
            <div class="activity-image image-container max-h-[360px] overflow-hidden w-full relative rounded-{{ $borderRadius }}">
                <a href="{{ $activityUrl }}" aria-label="{{ sprintf(__('Ga naar %s', 'themosis'), $activityTitle) }}"
                   class="card-overlay absolute w-full h-full bg-primary z-10 opacity-0 group-hover:opacity-50 transition-opacity duration-300 ease-in-out">
                    <span class="sr-only">{{ sprintf(__('Ga naar %s', 'themosis'), $activityTitle) }}</span>
                </a>
                @if ($fields['activity_full'])
                    <a href="{{ $activityUrl }}" aria-label="{{ sprintf(__('Ga naar %s', 'themosis'), $activityTitle) }}"
                       class="absolute w-full h-full bg-white z-10 opacity-70 transition-opacity">
                        <span class="sr-only">{{ sprintf(__('Ga naar %s', 'themosis'), $activityTitle) }}</span>
                    </a>
                @endif
                @if (!empty($visibleElements) && in_array('category', $visibleElements))
                    @if ($activityCategories && !is_bool($activityCategories))
                        <div class="activity-categories absolute z-20 top-[15px] left-[15px] flex flex-wrap gap-2">
                            @foreach ($activityCategories as $category)
                                @php
                                    $categoryColor = get_field('category_color', $category);
                                    $categoryIcon = get_field('category_icon', $category);
                                @endphp
                                <div style="background-color: {{ $categoryColor }}" class="activity-category @if(empty($categoryColor)) bg-primary @endif text-white px-4 py-2 rounded-full flex items-center gap-x-1">
                                    {!! $categoryIcon !!} {!! $category->name !!}
                                </div>
                            @endforeach
                        </div>
                    @endif
                @endif
                @if ($fields['activity_full'])
                    <div class="activity-full-indicator absolute z-20 top-[15px] right-[15px] bg-red-500 px-4 py-2 rounded-full text-white">
                        Vol
                    </div>
                @endif
                @include('components.image', [
                    'image_id' => $activityThumbnailID,
                    'size' => 'job-thumbnail',
                    'object_fit' => 'cover',
                    'img_class' => 'aspect-square w-full h-full object-cover object-center transform ease-in-out duration-300 group-hover:scale-110',
                    'alt' => $activityTitle,
                ])
            </div>
        @endif
        <div class="activity-content flex flex-col w-full grow mt-5">

            <a href="{{ $activityUrl }}" aria-label="{{ sprintf(__('Ga naar %s', 'themosis'), $activityTitle) }}"
               class="activity-title-text font-bold text-{{ $activityTitleColor }} text-lg group-hover:text-primary">{{ $activityTitle }}</a>

            <div class="activity-data text-{{ $activityTextColor }}">
                @if (!empty($visibleElements) && in_array('overview_text', $visibleElements) && !empty($activitySummary))
                    <p class="mt-3 mb-3">{{ $activitySummary }}</p>
                @endif

                @if (!empty($visibleElements) && in_array('location', $visibleElements) && !empty($fields['location']))
                    <p class="flex items-baseline leading-[1.5]">
                        <i class="w-4 fas fa-map-marker-alt mr-3 inline flex-shrink-0"></i>
                        {{ $fields['location'] }}
                    </p>
                @endif

                @if (!empty($visibleElements) && in_array('date', $visibleElements) && !empty($fields['dates']))
                    <p class="flex items-baseline leading-[1.5]">
                        <i class="w-4 fas fa-calendar-alt mr-3"></i>
                        @foreach ($fields['dates'] as $date)
                            {{ $formatActivityDate($date['date'], $date['date_end'] ?? '') }}

                            @if (!empty($visibleElements) && in_array('time', $visibleElements) && !empty($date['start_time']))
                                van {{ ($date['start_time']) }}
                                @if ($date['end_time'])
                                    tot {{ ($date['end_time']) }}
                                @endif
                            @endif
                            <br>
                        @endforeach
                    </p>
                @endif

                @if (!empty($visibleElements) && in_array('costs', $visibleElements) && !empty($fields['costs']))
                    <p class="flex items-baseline leading-[1.5]">
                        <i class="w-4 fas fa-euro-sign mr-3 inline flex-shrink-0"></i>
                        {{ $fields['costs'] }}
                    </p>
                @endif
            </div>

            @if (!empty($visibleElements) && in_array('button', $visibleElements))
                @if ($buttonCardText)
                    <div class="activity-button mt-auto pt-8 z-10">
                        @include('components.buttons.default', [
                           'text' => $buttonCardText,
                           'href' => $activityUrl,
                           'alt' => $buttonCardText,
                           'colors' => 'btn-' . $buttonCardColor . ' btn-' . $buttonCardStyle,
                           'class' => 'rounded-lg',
                           'icon' => $buttonCardIcon,
                        ])
                    </div>
                @endif
            @endif

        </div>
    </div>
</div>