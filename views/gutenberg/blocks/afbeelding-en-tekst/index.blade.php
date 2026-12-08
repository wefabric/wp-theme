@php
    // Content
    $title = $block['data']['title'] ?? '';
    $titleColor = $block['data']['title_color'] ?? '';
    $subTitle = $block['data']['subtitle'] ?? '';
    $subTitleColor = $block['data']['subtitle_color'] ?? '';
    $subtitleIcon = $block['data']['subtitle_icon'] ?? '';
    $subtitleIcon = $subtitleIcon ? json_decode($subtitleIcon, true) : null;
    $subtitleIconColor = $block['data']['subtitle_icon_color'] ?? '';
    $text = $block['data']['text'] ?? '';
    $textColor = $block['data']['text_color'] ?? '';

        // Buttons
        $button1Text = $block['data']['button_button_1']['title'] ?? '';
        $button1Link = $block['data']['button_button_1']['url'] ?? '';
        $button1Target = $block['data']['button_button_1']['target'] ?? '_self';
        $button1Color = $block['data']['button_button_1_color'] ?? '';
        $button1Style = $block['data']['button_button_1_style'] ?? '';
        $button1Download = $block['data']['button_button_1_download'] ?? false;
        $button1Icon = $block['data']['button_button_1_icon'] ?? '';
        if (!empty($button1Icon)) {
            $iconData = json_decode($button1Icon, true);
            if (isset($iconData['id'], $iconData['style'])) {
                $button1Icon = 'fa-' . $iconData['style'] . ' fa-' . $iconData['id'];
            }
        }
        $button2Text = $block['data']['button_button_2']['title'] ?? '';
        $button2Link = $block['data']['button_button_2']['url'] ?? '';
        $button2Target = $block['data']['button_button_2']['target'] ?? '_self';
        $button2Color = $block['data']['button_button_2_color'] ?? '';
        $button2Style = $block['data']['button_button_2_style'] ?? '';
        $button2Download = $block['data']['button_button_2_download'] ?? false;
        $button2Icon = $block['data']['button_button_2_icon'] ?? '';
        if (!empty($button2Icon)) {
            $iconData = json_decode($button2Icon, true);
            if (isset($iconData['id'], $iconData['style'])) {
                $button2Icon = 'fa-' . $iconData['style'] . ' fa-' . $iconData['id'];
            }
        }

    $textPosition = $block['data']['text_position'] ?? '';
    $textOrder = $textPosition === 'left' ? 'lg:order-1 left' : 'lg:order-2 right';
    $imageOrder = $textPosition === 'left' ? 'lg:order-2 right' : 'lg:order-1 left';


    // Links
    $links = [];
    foreach (\Theme\Helpers\AcfRepeater::parse($block['data'], 'links') as $row) {
        $linkIcon = $row['link_icon'] ?? '';
        $buttonIcon = '';
        if (!empty($linkIcon)) {
            $iconData = json_decode($linkIcon, true);
            if (isset($iconData['id'], $iconData['style'])) {
                $buttonIcon = 'fa-' . $iconData['style'] . ' fa-' . $iconData['id'];
            }
        }
        $links[] = [
            'linkText'   => $row['link']['title'] ?? '',
            'linkUrl'    => $row['link']['url'] ?? '',
            'linkTarget' => $row['link']['target'] ?? '_self',
            'buttonIcon' => $buttonIcon,
            'linkIcon'   => $linkIcon,
        ];
    }


    // USP
    $usps = [];
    foreach (\Theme\Helpers\AcfRepeater::parse($block['data'], 'usps') as $row) {
        $usps[] = [
            'uspTitle' => $row['usp_title'] ?? '',
            'uspText' => $row['usp_text'] ?? '',
            'uspIcon' => $row['usp_icon'] ?? '',
        ];
    }
    $uspsOverImage = $block['data']['usps_over_image'] ?? false;


    // Afbeelding
    $imageId = $block['data']['image'] ?? '';
    $imageAlt = get_post_meta($imageId, '_wp_attachment_image_alt', true);
    $hoverImageId = $block['data']['hover_image'] ?? '';
    $imageMaxHeight = $block['data']['image_max_height'] ?? '';
    $imageParallax = $block['data']['image_parallax'] ?? false;
    $verticalCentered = $block['data']['vertical_centered'] ?? false;
    $stickyImage = $block['data']['sticky_image'] ?? false;
    $stickyText = $block['data']['sticky_text'] ?? false;
    $imageSize = $block['data']['image_size'] ?? '50';

    $sizes = [
        '33' => ['lg:w-1/3', 'lg:w-2/3'],
        '40' => ['lg:w-2/5', 'lg:w-3/5'],
        '50' => ['lg:w-1/2', 'lg:w-1/2'],
        '60' => ['lg:w-3/5', 'lg:w-2/5'],
        '66' => ['lg:w-2/3', 'lg:w-1/3'],
    ];

    [$imageClass, $textClass] = $sizes[$imageSize] ?? ['lg:w-1/2', 'lg:w-1/2'];

    $video = $block['data']['video_file'] ?? '';
    $fileId = is_numeric($video) ? intval($video) : 0;


    // Blokinstellingen
    $blockWidth = $block['data']['block_width'] ?? 100;
    $blockClassMap = [50 => 'w-full lg:w-1/2', 66 => 'w-full lg:w-2/3', 80 => 'w-full lg:w-4/5', 100 => 'w-full', 'fullscreen' => 'w-full'];
    $blockClass = $blockClassMap[$blockWidth] ?? '';
    $fullScreenClass = $blockWidth !== 'fullscreen' ? 'container mx-auto' : '';

    $backgroundColor = $block['data']['background_color'] ?? 'none';
    $backgroundImageId = $block['data']['background_image'] ?? '';
    $overlayEnabled = $block['data']['overlay_image'] ?? false;
    $overlayColor = $block['data']['overlay_color'] ?? '';
    $overlayOpacity = $block['data']['overlay_opacity'] ?? '';
    $backgroundImageParallax = $block['data']['background_image_parallax'] ?? false;

    $customBlockClasses = $block['data']['custom_css_classes'] ?? '';
    $customBlockId = $block['data']['custom_block_id'] ?? '';
    $hideBlock = $block['data']['hide_block'] ?? false;


    // Theme settings
    $options = get_fields('option');
    $borderRadius = $options['rounded_design'] === true ? $options['border_radius_strength'] ?? '' : 'rounded-none';


    // Paddings & margins
    $randomNumber = rand(0, 1000);

    $mobilePaddingTop = $block['data']['padding_mobile_padding_top'] ?? '';
    $mobilePaddingRight = $block['data']['padding_mobile_padding_right'] ?? '';
    $mobilePaddingBottom = $block['data']['padding_mobile_padding_bottom'] ?? '';
    $mobilePaddingLeft = $block['data']['padding_mobile_padding_left'] ?? '';
    $tabletPaddingTop = $block['data']['padding_tablet_padding_top'] ?? '';
    $tabletPaddingRight = $block['data']['padding_tablet_padding_right'] ?? '';
    $tabletPaddingBottom = $block['data']['padding_tablet_padding_bottom'] ?? '';
    $tabletPaddingLeft = $block['data']['padding_tablet_padding_left'] ?? '';
    $desktopPaddingTop = $block['data']['padding_desktop_padding_top'] ?? '';
    $desktopPaddingRight = $block['data']['padding_desktop_padding_right'] ?? '';
    $desktopPaddingBottom = $block['data']['padding_desktop_padding_bottom'] ?? '';
    $desktopPaddingLeft = $block['data']['padding_desktop_padding_left'] ?? '';

    $mobileMarginTop = $block['data']['margin_mobile_margin_top'] ?? '';
    $mobileMarginRight = $block['data']['margin_mobile_margin_right'] ?? '';
    $mobileMarginBottom = $block['data']['margin_mobile_margin_bottom'] ?? '';
    $mobileMarginLeft = $block['data']['margin_mobile_margin_left'] ?? '';
    $tabletMarginTop = $block['data']['margin_tablet_margin_top'] ?? '';
    $tabletMarginRight = $block['data']['margin_tablet_margin_right'] ?? '';
    $tabletMarginBottom = $block['data']['margin_tablet_margin_bottom'] ?? '';
    $tabletMarginLeft = $block['data']['margin_tablet_margin_left'] ?? '';
    $desktopMarginTop = $block['data']['margin_desktop_margin_top'] ?? '';
    $desktopMarginRight = $block['data']['margin_desktop_margin_right'] ?? '';
    $desktopMarginBottom = $block['data']['margin_desktop_margin_bottom'] ?? '';
    $desktopMarginLeft = $block['data']['margin_desktop_margin_left'] ?? '';


    // Animaties
    $titleAnimation = $block['data']['title_animation'] ?? false;
    $flyInAnimation = $block['data']['flyin_animation'] ?? false;
    $textFadeDirection = $block['data']['flyin_direction'] ?? 'bottom';

    $flyinEffect = $block['data']['flyin_effect'] ?? false;

    // Video settings
    $videoSetting = $block['data']['video_setting'] ?? 'automatic';
@endphp

<section id="@if($customBlockId){{ $customBlockId }}@else{{ 'afbeelding-tekst' }}@endif" class="block-afbeelding-tekst @if($textPosition == 'left') block-text-left @else block-text-right @endif block-{{ $randomNumber }} relative afbeelding-tekst-{{ $randomNumber }}-custom-padding afbeelding-tekst-{{ $randomNumber }}-custom-margin bg-{{ $backgroundColor }} {{ $customBlockClasses }} {{ $hideBlock ? 'hidden' : '' }}"
         style="background-image: url('{{ wp_get_attachment_image_url($backgroundImageId, 'full') }}'); background-repeat: no-repeat; @if($backgroundImageParallax)	background-attachment: fixed; @endif background-size: cover; {{ \Theme\Helpers\FocalPoint::getBackgroundPosition($backgroundImageId) }}">
    @if ($overlayEnabled)
        <div class="overlay absolute inset-0 bg-{{ $overlayColor }} opacity-{{ $overlayOpacity }}"></div>
    @endif
    <div class="custom-styling relative z-10 px-8 py-8 lg:py-16 xl:py-20 {{ $fullScreenClass }}">
        <div class="{{ $blockClass }} mx-auto">
            <div class="text-image flex flex-col lg:flex-row gap-8 xl:gap-20 @if ($verticalCentered) lg:items-center @endif">
                <div class="text {{ $textClass }} order-2 {{ $textOrder }} @if($stickyText) h-fit sticky-text sticky top-[150px] @endif">
                    @if ($subTitle)
                        <span class="subtitle block mb-2 text-{{ $subTitleColor }} @if ($titleAnimation) title-animation @endif @if ($flyInAnimation) flyin-animation @endif">
                            @if ($subtitleIcon)
                                <i class="subtitle-icon text-{{ $subtitleIconColor }} fa-{{ $subtitleIcon['style'] }} fa-{{ $subtitleIcon['id'] }} mr-1"></i>
                            @endif
                            {!! $subTitle !!}
                        </span>
                    @endif
                    @if ($title)
                        <h2 class="title mb-4 text-{{ $titleColor }} @if ($titleAnimation) title-animation @endif @if ($flyInAnimation) flyin-animation @endif">{!! $title !!}</h2>
                    @endif
                    @if ($text)
                        @include('components.content', [
                            'content' => apply_filters('the_content', $text),
                            'class' => 'mb-8 text-' . $textColor . ($flyInAnimation ? ' flyin-animation' : ''),
                        ])
                    @endif
                    @if ($links)
                        <div class="links-list flex flex-col gap-y-4">
                            @foreach($links as $link)
                                @if($link['linkText'] && $link['linkUrl'])
                                    <div class="link-item">
                                        <a href="{{ $link['linkUrl'] }}" aria-label="{{ sprintf(__('Ga naar %s pagina', 'themosis'), $link['linkText']) }}"
                                           target="{{ $link['linkTarget'] }}" class="flex items-center gap-x-4 group">
                                            @if($link['linkIcon'])
                                                @php
                                                    $iconData = json_decode($link['linkIcon'], true);
                                                    $iconClass = 'fa-' . ($iconData['style'] ?? 'solid') . ' fa-' . ($iconData['id'] ?? '');
                                                @endphp
                                                <i class="fa {{ $iconClass }} text-[20px] w-[24px] h-[24px] flex justify-center items-center transition-transform duration-300 ease-in-out" aria-hidden="true"></i>
                                            @endif
                                            <span class="link-text text-cta font-semibold group-hover:underline">{!! $link['linkText'] !!}</span>
                                        </a>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    @endif
                    @if ($usps && !$uspsOverImage)
                        <div class="usp-list flex flex-col gap-y-4">
                            @foreach($usps as $usp)
                                @if($usp['uspTitle'] || $usp['uspText'])
                                    <div class="usp-item flex items-center gap-x-4">
                                        @if($usp['uspIcon'])
                                            @php
                                                $iconData = json_decode($usp['uspIcon'], true);
                                                $iconClass = 'fa-' . ($iconData['style'] ?? 'solid') . ' fa-' . ($iconData['id'] ?? '');
                                            @endphp
                                            <i class="fa {{ $iconClass }} text-[20px] w-[24px] h-[24px] flex justify-center items-center" aria-hidden="true"></i>
                                        @endif
                                        @if($usp['uspTitle'])
                                            <div class="usp-title text-{{ $textColor }} font-bold">{!! $usp['uspTitle'] !!}</div>
                                        @endif
                                        <div class="usp-text text-{{ $textColor }} font-medium">{!! $usp['uspText'] !!}</div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    @endif

                    @if (($button1Text) && ($button1Link))
                        <div class="buttons w-full flex flex-wrap gap-x-4 gap-y-2 mt-4 md:mt-8 @if ($flyInAnimation) flyin-animation @endif">
                            @include('components.buttons.default', [
                               'text' => $button1Text,
                               'href' => $button1Link,
                               'alt' => $button1Text,
                               'colors' => 'btn-' . $button1Color . ' btn-' . $button1Style,
                               'class' => 'rounded-lg',
                               'target' => $button1Target,
                               'icon' => $button1Icon,
                               'download' => $button1Download,
                           ])
                            @if (($button2Text) && ($button2Link))
                                @include('components.buttons.default', [
                                    'text' => $button2Text,
                                    'href' => $button2Link,
                                    'alt' => $button2Text,
                                    'colors' => 'btn-' . $button2Color . ' btn-' . $button2Style,
                                    'class' => 'rounded-lg',
                                    'target' => $button2Target,
                                    'icon' => $button2Icon,
                                    'download' => $button2Download,
                                ])
                            @endif
                        </div>
                    @endif
                </div>
                @if ($fileId)
                    @php
                        $mime = get_post_mime_type($fileId);
                        $url = wp_get_attachment_url($fileId);
                    @endphp
                    @php
                        $isVideo = ($mime && (strpos($mime, 'video') === 0 || $mime === 'video/quicktime'));
                    @endphp
                    @if ($isVideo && $url)
                        <div class="image image-{{ $randomNumber }} {{ $imageClass }} order-1 {{ $imageOrder }} @if ($imageParallax) parallax-image @endif @if($videoSetting === 'standard') relative @endif">
                            <video class="image-item w-full object-cover rounded-{{ $borderRadius }} @if($stickyImage) sticky-image sticky top-[150px] @endif @if($flyinEffect) text-image-hidden @endif"
                                                               @if($videoSetting === 'automatic') autoplay muted loop playsinline @endif
                                                               @if($videoSetting === 'on_hover') muted loop playsinline @endif
                                                               preload="metadata">
                                <source src="{{ esc_url($url) }}" type="{{ esc_attr($mime) }}">
                                <source src="{{ esc_url($url) }}">
                                Your browser does not support the video tag.
                            </video>
                            @if($videoSetting === 'automatic')
                                <script>
                                    (function() {
                                        const block = document.querySelector('.block-{{ $randomNumber }}');
                                        const vid = block ? block.querySelector('video.image-item') : null;
                                        if(!vid) return;
                                        const onChange = (entries)=>{
                                            entries.forEach(entry=>{
                                                if(entry.isIntersecting){ vid.play().catch(()=>{}); }
                                                else { vid.pause(); }
                                            });
                                        };
                                        const io = new IntersectionObserver(onChange, { threshold: 0.2 });
                                        io.observe(vid);
                                    })();
                                </script>
                            @elseif($videoSetting === 'on_hover')
                                <script>
                                    (function() {
                                        const block = document.querySelector('.block-{{ $randomNumber }}');
                                        const vid = block ? block.querySelector('video.image-item') : null;
                                        if(!vid) return;
                                        const startPlaying = ()=>{ if(vid.paused){ vid.play().catch(()=>{}); } };
                                        const stopPlaying = ()=>{ vid.pause(); };
                                        vid.addEventListener('mouseenter', startPlaying);
                                        vid.addEventListener('mouseleave', stopPlaying);
                                        let started = false;
                                        vid.addEventListener('touchstart', function(){
                                            if(!started){ vid.play().catch(()=>{}); started = true; }
                                            else { vid.pause(); started = false; }
                                        }, {passive:true});
                                    })();
                                </script>
                            @elseif($videoSetting === 'standard')
                                <div class="video-overlay absolute inset-0 flex items-center justify-center pointer-events-none z-10">
                                    <button aria-label="Play video" class="play-button pointer-events-auto w-20 h-20 rounded-full bg-white/70 text-black flex items-center justify-center shadow-lg">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg>
                                    </button>
                                </div>
                                <script>
                                    (function() {
                                        const block = document.querySelector('.block-{{ $randomNumber }}');
                                        const wrap = block ? block.querySelector('.image.image-{{ $randomNumber }}') : null;
                                        const vid = wrap ? wrap.querySelector('video.image-item') : null;
                                        const btn = wrap ? wrap.querySelector('.play-button') : null;
                                        const overlay = wrap ? wrap.querySelector('.video-overlay') : null;
                                        if(!vid || !btn) return;
                                        vid.removeAttribute('autoplay');
                                        vid.pause();
                                        btn.addEventListener('click', function(){
                                            if(overlay){ overlay.style.display = 'none'; }
                                            vid.muted = false;
                                            vid.controls = true;
                                            vid.removeAttribute('loop');
                                            vid.play().catch(()=>{});
                                            vid.addEventListener('ended', function(){
                                                vid.pause();
                                                try { vid.currentTime = 0; } catch(e) {}
                                            }, { once: true });
                                        });
                                    })();
                                </script>
                            @endif
                        </div>
                    @elseif ($imageId)
                        <div class="image image-{{ $randomNumber }} {{ $imageClass }} order-1 {{ $imageOrder }} @if ($imageParallax) parallax-image @endif @if($hoverImageId) image-hover-wrapper-{{ $randomNumber }} @endif @if($uspsOverImage) relative @endif">
                            @include('components.image', [
                                'image_id' => $imageId,
                                'size' => 'full',
                                'object_fit' => 'cover',
                                'img_class' => 'image-item w-full object-cover rounded-' . $borderRadius . ($stickyImage ? ' sticky-image sticky top-[150px]' : '') . ($flyinEffect ? ' text-image-hidden' : '') . ($hoverImageId ? ' image-normal' : ''),
                                'alt' => $imageAlt
                            ])
                            @if ($hoverImageId)
                                @include('components.image', [
                                    'image_id' => $hoverImageId,
                                    'size' => 'full',
                                    'object_fit' => 'cover',
                                    'img_class' => 'image-item image-hover w-full object-cover rounded-' . $borderRadius . ($stickyImage ? ' sticky-image sticky top-[150px]' : ''),
                                    'alt' => get_post_meta($hoverImageId, '_wp_attachment_image_alt', true)
                                ])
                            @endif
                            @if ($uspsOverImage && $usps)
                                @include('components.image-usp-slider', ['usps' => $usps, 'randomNumber' => $randomNumber, 'borderRadius' => $borderRadius])
                            @endif
                        </div>
                    @endif
                @elseif ($imageId)
                    <div class="image image-{{ $randomNumber }} {{ $imageClass }} order-1 {{ $imageOrder }} @if ($imageParallax) parallax-image @endif @if($hoverImageId) image-hover-wrapper-{{ $randomNumber }} @endif @if($uspsOverImage) relative @endif">
                        @include('components.image', [
                            'image_id' => $imageId,
                            'size' => 'full',
                            'object_fit' => 'cover',
                            'img_class' => 'image-item w-full object-cover rounded-' . $borderRadius . ($stickyImage ? ' sticky-image sticky top-[150px]' : '') . ($flyinEffect ? ' text-image-hidden' : '') . ($hoverImageId ? ' image-normal' : ''),
                            'alt' => $imageAlt
                        ])
                        @if ($hoverImageId)
                            @include('components.image', [
                                'image_id' => $hoverImageId,
                                'size' => 'full',
                                'object_fit' => 'cover',
                                'img_class' => 'image-item image-hover w-full object-cover rounded-' . $borderRadius . ($stickyImage ? ' sticky-image sticky top-[150px]' : ''),
                                'alt' => get_post_meta($hoverImageId, '_wp_attachment_image_alt', true)
                            ])
                        @endif
                        @if ($uspsOverImage && $usps)
                            @include('components.image-usp-slider', ['usps' => $usps, 'randomNumber' => $randomNumber, 'borderRadius' => $borderRadius])
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

<style>
    .image-{{ $randomNumber }} img, .image-{{ $randomNumber }} video {
        @if($imageMaxHeight) max-height: {{ $imageMaxHeight }}px; @endif
    }

    @if ($hoverImageId)
    .image-hover-wrapper-{{ $randomNumber }} {
        position: relative;
    }

    .image-hover-wrapper-{{ $randomNumber }} .image-normal {
        opacity: 1;
        transition: opacity 0.4s ease;
    }

    .image-hover-wrapper-{{ $randomNumber }} .image-hover {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        opacity: 0;
        transition: opacity 0.4s ease;
        object-fit: cover;
    }

    .image-hover-wrapper-{{ $randomNumber }}:hover .image-normal {
        opacity: 0;
    }

    .image-hover-wrapper-{{ $randomNumber }}:hover .image-hover {
        opacity: 1;
    }
    @endif

    .afbeelding-tekst-{{ $randomNumber }}-custom-padding {
        @media only screen and (min-width: 0px) {
            @if($mobilePaddingTop) padding-top: {{ $mobilePaddingTop }}px; @endif
            @if($mobilePaddingRight) padding-right: {{ $mobilePaddingRight }}px; @endif
            @if($mobilePaddingBottom) padding-bottom: {{ $mobilePaddingBottom }}px; @endif
            @if($mobilePaddingLeft) padding-left: {{ $mobilePaddingLeft }}px; @endif
        }
        @media only screen and (min-width: 768px) {
            @if($tabletPaddingTop) padding-top: {{ $tabletPaddingTop }}px; @endif
            @if($tabletPaddingRight) padding-right: {{ $tabletPaddingRight }}px; @endif
            @if($tabletPaddingBottom) padding-bottom: {{ $tabletPaddingBottom }}px; @endif
            @if($tabletPaddingLeft) padding-left: {{ $tabletPaddingLeft }}px; @endif
        }
        @media only screen and (min-width: 1024px) {
            @if($desktopPaddingTop) padding-top: {{ $desktopPaddingTop }}px; @endif
            @if($desktopPaddingRight) padding-right: {{ $desktopPaddingRight }}px; @endif
            @if($desktopPaddingBottom) padding-bottom: {{ $desktopPaddingBottom }}px; @endif
            @if($desktopPaddingLeft) padding-left: {{ $desktopPaddingLeft }}px; @endif
        }
    }

    .afbeelding-tekst-{{ $randomNumber }}-custom-margin {
        @media only screen and (min-width: 0px) {
            @if($mobileMarginTop) margin-top: {{ $mobileMarginTop }}px; @endif
            @if($mobileMarginRight) margin-right: {{ $mobileMarginRight }}px; @endif
            @if($mobileMarginBottom) margin-bottom: {{ $mobileMarginBottom }}px; @endif
            @if($mobileMarginLeft) margin-left: {{ $mobileMarginLeft }}px; @endif
        }
        @media only screen and (min-width: 768px) {
            @if($tabletMarginTop) margin-top: {{ $tabletMarginTop }}px; @endif
            @if($tabletMarginRight) margin-right: {{ $tabletMarginRight }}px; @endif
            @if($tabletMarginBottom) margin-bottom: {{ $tabletMarginBottom }}px; @endif
            @if($tabletMarginLeft) margin-left: {{ $tabletMarginLeft }}px; @endif
        }
        @media only screen and (min-width: 1024px) {
            @if($desktopMarginTop) margin-top: {{ $desktopMarginTop }}px; @endif
            @if($desktopMarginRight) margin-right: {{ $desktopMarginRight }}px; @endif
            @if($desktopMarginBottom) margin-bottom: {{ $desktopMarginBottom }}px; @endif
            @if($desktopMarginLeft) margin-left: {{ $desktopMarginLeft }}px; @endif
        }
    }

    .text-image-hidden {
        opacity: 0;
    }

    .text-image-animated {
        animation: flyIn 0.6s ease-out forwards;
    }
</style>


<!-- Parralax effect -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const block = document.querySelector('.block-{{ $randomNumber }}');
        const parallaxImage = block.querySelector('.parallax-image');

        function applyParallaxEffect() {
            if (!parallaxImage) return;

            const scrollPosition = window.scrollY;
            const blockRect = block.getBoundingClientRect();
            const blockTop = blockRect.top + window.scrollY;
            const blockHeight = blockRect.height;
            const viewportCenter = scrollPosition + window.innerHeight / 2;
            const blockCenter = blockTop + blockHeight / 2;
            const distanceFromCenter = viewportCenter - blockCenter;

            // Adjust the parallax factor based on screen width
            let parallaxFactor = -0.4; // Default for desktop
            if (window.innerWidth <= 1024) {
                parallaxFactor = -0.1; // Weaker effect for mobile
            }

            const translateY = distanceFromCenter * parallaxFactor;
            parallaxImage.style.transform = `translateY(${translateY}px)`;
        }

        window.addEventListener('scroll', applyParallaxEffect);
        applyParallaxEffect();
    });
</script>

@if ($titleAnimation)
    <script>
        window.addEventListener("DOMContentLoaded", () => {
            gsap.registerPlugin(ScrollTrigger);

            document.querySelectorAll('.title-animation').forEach(element => {
                let typeSplit = new SplitType(element, {
                    types: 'lines, words, chars',
                    tagName: 'span'
                });

                gsap.from(element.querySelectorAll('.word'), {
                    y: '100%',
                    opacity: 0,
                    duration: 0.5,
                    ease: 'back',
                    stagger: 0.1,
                    scrollTrigger: {
                        trigger: element, // The current element that triggers the animation
                        start: 'top 70%', // When the trigger element is 70% from the top of the viewport
                        end: 'top 50%', // Animation end point
                        scrub: true, // If set to false, the animation will not synchronize with the scrollbar
                        once: false, // Ensures the animation triggers only once
                        markers: false // Disable markers for production
                    }
                });
            });
        });
    </script>
@endif

@if ($flyInAnimation)
    <script>
        window.addEventListener('DOMContentLoaded', function () {
            gsap.registerPlugin(ScrollTrigger);

            const randomNumber = @json($randomNumber);
            const block = document.querySelector(`.block-${randomNumber}`);

            if (block) {
                block.querySelectorAll('.flyin-animation').forEach(element => {
                    let typeSplit = new SplitType(element, {
                        types: 'lines',
                        tagName: 'span'
                    });

                    var fadeDirection = @json($textFadeDirection);
                    let xValue, yValue;

                    if (fadeDirection === "left") {
                        xValue = '-20%';
                    } else if (fadeDirection === "right") {
                        xValue = '20%';
                    } else {
                        xValue = '0%';
                    }

                    if (fadeDirection === "top") {
                        yValue = '-20%';
                    } else if (fadeDirection === "bottom") {
                        yValue = '20%';
                    } else {
                        yValue = '0%';
                    }

                    gsap.from(element.querySelectorAll('.line'), {
                        x: xValue,
                        y: yValue,
                        opacity: 0,
                        duration: 1.5,
                        ease: 'power4.out',
                        stagger: 0,
                        scrollTrigger: {
                            trigger: element, // The current element that triggers the animation
                            start: 'top 65%', // When the trigger element is 60% from the top of the viewport
                            end: 'top 50%', // Animation end point
                            scrub: false, // If set to false, the animation will not synchronize with the scrollbar
                            once: true, // Ensures the animation triggers only once
                            markers: false // Disable markers for production
                        }
                    });
                });
            }
        });
    </script>
@endif


@if ($flyinEffect)
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const imageItems = document.querySelectorAll('.image-item');
            const observerOptions = {
                root: null,
                rootMargin: '0px 0px -30px 0px',
                threshold: 0.035
            };

            const observerCallback = (entries, observer) => {
                entries.forEach((entry, index) => {
                    if (entry.isIntersecting) {
                        const imageItem = entry.target;

                        setTimeout(() => {
                            if (imageItem.classList.contains('text-image-hidden')) {
                                imageItem.classList.add('text-image-animated');
                                imageItem.classList.remove('text-image-hidden');
                            }
                        }, index * 200);

                        observer.unobserve(imageItem);
                    }
                });
            };

            const observer = new IntersectionObserver(observerCallback, observerOptions);
            imageItems.forEach(item => {
                observer.observe(item);
            });
        });
    </script>
@endif
