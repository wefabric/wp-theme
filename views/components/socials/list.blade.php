@php
    $option = get_fields('option');
    if (is_array($option) && isset($option['title_color'])) {
        $title_color = $option['title_color'];
    }
@endphp

@if(!empty($option) && array_key_exists('channels', $option))
    <div class="socials mb-4 flex gap-3 items-center flex-wrap">
        @foreach($option['channels'] as $social)
            @php
                $socialLinkData = $social['url'] ?? '';
                $socialUrl = is_array($socialLinkData) ? ($socialLinkData['url'] ?? '') : $socialLinkData;
                $socialTarget = is_array($socialLinkData) ? ($socialLinkData['target'] ?? '_blank') : '_blank';
            @endphp
            <a class="group footer-social social-{{ strtolower($social['name']) }} hover:text-{{ $title_color }}"
               href="{{ $socialUrl }}" title="{{ sprintf(__('%s pagina', 'themosis'), $social['name']) }}" target="{{ $socialTarget }}"
               aria-label="{{ sprintf(__('Ga naar %s', 'themosis'), $social['name']) }}">
                <i class="{{ $social['icon'] }} text-xl hover:text-{{ $title_color }} transition-all group-hover:scale-110"></i>
                <span class="screen-reader-only">{{ $social['name'] }}</span>
            </a>
        @endforeach
    </div>
@endif
