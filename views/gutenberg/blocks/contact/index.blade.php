@php
    // Content
    $title = $block['data']['title'] ?? '';
    $titleColor = $block['data']['title_color'] ?? '';
    $subTitle = $block['data']['subtitle'] ?? '';
    $subTitleColor = $block['data']['subtitle_color'] ?? '';
    $text = $block['data']['text'] ?? '';
    $textColor = $block['data']['text_color'] ?? '';

    $contentBackgroundColor = $block['data']['content_background_color'] ?? '';
    $visibleElements = $block['data']['show_element'] ?? [];

    // Show establishments
    // Geen selectie gemaakt (bv. op andere theme-sites waar dit veld niet gebruikt wordt)? Dan gewoon de eerste vestiging tonen.
    $selectedEstablishments = array_filter(array_map('intval', (array) ($block['data']['establishments'] ?? [])));

    $establishment_args = [
        'post_type'      => 'establishments',
        'posts_per_page' => $selectedEstablishments ? -1 : 1,
        'post_status'    => 'publish',
        'orderby'        => 'menu_order',
        'order'          => 'ASC',
    ];

    if ($selectedEstablishments) {
        $establishment_args['post__in'] = $selectedEstablishments;
        $establishment_args['orderby']  = 'post__in';
    }

    $establishment_query = new WP_Query($establishment_args);


    // Formulier
    $form = $block['data']['form'] ?? '';
    $formBackgroundColor = $block['data']['form_background_color'] ?? '';
    $formTitle = $block['data']['form_title'] ?? '';
    $formTitleColor = $block['data']['form_title_color'] ?? '';
    $formPosition = $block['data']['form_position'] ?? 'right';
    $formSize = $block['data']['form_size'] ?? '50';

    $sizes = [
        '33' => ['lg:w-1/3', 'lg:w-2/3'],
        '40' => ['lg:w-2/5', 'lg:w-3/5'],
        '50' => ['lg:w-1/2', 'lg:w-1/2'],
        '60' => ['lg:w-3/5', 'lg:w-2/5'],
        '66' => ['lg:w-2/3', 'lg:w-1/3'],
    ];

    [$formClass, $contentClass] = $sizes[$formSize] ?? ['lg:w-1/2', 'lg:w-1/2'];


    // Blokinstellingen
    $blockWidth = $block['data']['block_width'] ?? 100;
    $blockClassMap = [50 => 'w-full lg:w-1/2', 66 => 'w-full lg:w-2/3', 80 => 'w-full lg:w-4/5', 100 => 'w-full', 'fullscreen' => 'w-full'];
    $blockClass = $blockClassMap[$blockWidth] ?? '';
    $fullScreenClass = $blockWidth !== 'fullscreen' ? 'container mx-auto' : '';

    $backgroundColor = $block['data']['background_color'] ?? 'default-color';
    $backgroundImageId = $block['data']['background_image'] ?? '';
    $overlayEnabled = $block['data']['overlay_image'] ?? false;
    $overlayColor = $block['data']['overlay_color'] ?? '';
    $overlayOpacity = $block['data']['overlay_opacity'] ?? '';
    $backgroundImageParallax = $block['data']['background_image_parallax'] ?? false;

    $customBlockClasses = $block['data']['custom_css_classes'] ?? '';
    $customBlockId = $block['data']['custom_block_id'] ?? '';
    $hideBlock = $block['data']['hide_block'] ?? false;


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


    // Theme Settings
    $options = get_fields('option');
    $roundedDesign = $options['rounded_design'] ?? false;
    $borderRadius = $roundedDesign ? ($options['border_radius_strength'] ?? '') : 'rounded-none';
@endphp

<section id="@if($customBlockId){{ $customBlockId }}@else{{ 'contact' }}@endif"
         class="block-contact contact-{{ $randomNumber }}-custom-padding contact-{{ $randomNumber }}-custom-margin bg-{{ $backgroundColor }} {{ $customBlockClasses }} {{ $hideBlock ? 'hidden' : '' }}"
         style="background-image: url('{{ wp_get_attachment_image_url($backgroundImageId, 'full') }}'); background-repeat: no-repeat; @if($backgroundImageParallax)	background-attachment: fixed; @endif background-size: cover; {{ \Theme\Helpers\FocalPoint::getBackgroundPosition($backgroundImageId) }}">
    @if ($overlayEnabled)
        <div class="overlay absolute inset-0 bg-{{ $overlayColor }} opacity-{{ $overlayOpacity }}"></div>
    @endif
    <div class="custom-styling relative z-10 py-8 lg:py-16 xl:py-20 {{ $fullScreenClass }}">
        <div class="custom-layout {{ $blockClass }} mx-auto flex flex-col lg:flex-row gap-2 lg:gap-8">
            <div class="content-block h-fit w-full {{ $contentClass }} order-1 @if ($formPosition == 'right') lg:order-0 @else lg:order-1 @endif py-8 px-8 lg:py-12 bg-{{ $contentBackgroundColor }}">
                @if ($subTitle)
                    <span class="subtitle block mb-2 text-{{ $subTitleColor }}">{!! $subTitle !!}</span>
                @endif
                @if ($title)
                    <h2 class="title mb-4 text-{{ $titleColor }}">{!! $title !!}</h2>
                @endif
                <div class="flex flex-col gap-y-8 content-layout">
                    @if ($establishment_query->have_posts())
                        <div class="establishment-list flex flex-col gap-y-8">
                            @while ($establishment_query->have_posts())
                                @php
                                    $establishment_query->the_post();
                                    $establishment = new \Wefabric\WPEstablishments\Establishment( get_the_ID());
                                    $establishment_title = $establishment->post->post_title;
                                    $establishment_id = $establishment->post->ID;
                                    $street = $establishment->getAddress()->street;
                                    $postcode = $establishment->getAddress()->postcode;
                                    $house_number = $establishment->getAddress()->housenumber;
                                    $house_number_addition = $establishment->getAddress()->housenumber_addition;
                                    // full_housenumber joins the two with a "-" when there's an
                                    // addition (e.g. "3-5") — plain concatenation below produced
                                    // "35" instead, unlike the footer which already uses this.
                                    $full_house_number = $establishment->getAddress()->full_housenumber;
                                    $city = $establishment->getAddress()->city;
                                    $phone = $establishment->getContactPhone();
                                    $email = $establishment->getEmailAddress();
                                    $country_id = $establishment->getAddress()->country_id;
                                    $cocNumber = get_post_meta($establishment_id, 'coc_number', true);
                                    $vatNumber = get_post_meta($establishment_id, 'vat_number', true);
                                    if($country_id) {
                                        $countryNames = [
                                            'NL' => 'The Netherlands',
                                            'BR' => 'Brazil',
                                        ];
                                        $countryName = isset($countryNames[$country_id]) ? $countryNames[$country_id] : $country_id;
                                    }

                                    // Eigen @id plus een verwijzing naar de Organization-node van
                                    // Rank Math, zodat Google dit als vestiging van hetzelfde bedrijf
                                    // ziet in plaats van als een tweede, los bedrijf. Met naam erbij,
                                    // zodat de verwijzing ook iets zegt op pagina's zonder die node.
                                    $establishmentSchema = [
                                        '@type' => 'LocalBusiness',
                                        '@id' => home_url('/#establishment-' . $establishment_id),
                                        'name' => $establishment_title,
                                        'parentOrganization' => [
                                            '@type' => 'Organization',
                                            '@id' => home_url('/#organization'),
                                            'name' => get_bloginfo('name'),
                                        ],
                                        'image' => get_site_icon_url(),
                                        'address' => [
                                            '@type' => 'PostalAddress',
                                            'streetAddress' => trim($street . ' ' . $full_house_number),
                                            'addressLocality' => $city,
                                            'postalCode' => $postcode,
                                            'addressCountry' => $country_id ?: 'NL',
                                        ],
                                    ];

                                    if ($phone) {
                                        $establishmentSchema['telephone'] = $phone->international();
                                    }
                                    // Geen e-mail in de structured data: levert geen rich result op en zou de
                                    // contact-obfuscatie omzeilen. Telefoon blijft, zodat het overeenkomt met het Google Business Profile.

                                    $openingHours = $establishment->openingHours();
                                    if ($openingHours->isNotEmpty()) {
                                        // schema.org kent alleen Engelse dagnamen; de establishments-
                                        // plugin slaat ze Nederlands op ("maandag"), wat Google negeert.
                                        $schemaDays = [
                                            'maandag' => 'Monday',
                                            'dinsdag' => 'Tuesday',
                                            'woensdag' => 'Wednesday',
                                            'donderdag' => 'Thursday',
                                            'vrijdag' => 'Friday',
                                            'zaterdag' => 'Saturday',
                                            'zondag' => 'Sunday',
                                        ];
                                        $openingHoursSpecification = [];
                                        foreach ($openingHours as $hour) {
                                            if ($hour->isClosed()) continue;

                                            // Afwijkende datum (bv. feestdag) geldt alleen die dag;
                                            // een gewone dag krijgt een Engelse dayOfWeek.
                                            if ($hour->date) {
                                                $when = [
                                                    'validFrom' => $hour->date->format('Y-m-d'),
                                                    'validThrough' => $hour->date->format('Y-m-d'),
                                                ];
                                            } elseif (isset($schemaDays[$hour->day])) {
                                                $when = ['dayOfWeek' => $schemaDays[$hour->day]];
                                            } else {
                                                continue;
                                            }

                                            $slots = [[$hour->openingHour, $hour->closingHour]];
                                            if (!empty($hour->openingHour2) && !empty($hour->closingHour2)) {
                                                $slots[] = [$hour->openingHour2, $hour->closingHour2];
                                            }

                                            foreach ($slots as [$opens, $closes]) {
                                                if (empty($opens) || empty($closes)) continue;
                                                $openingHoursSpecification[] = ['@type' => 'OpeningHoursSpecification'] + $when + [
                                                    'opens' => $opens,
                                                    'closes' => $closes,
                                                ];
                                            }
                                        }
                                        if ($openingHoursSpecification) {
                                            $establishmentSchema['openingHoursSpecification'] = $openingHoursSpecification;
                                        }
                                    }
                                    \Wefabric\WPSupport\Schema\JsonLd::addSchema('establishment_' . $establishment_id, $establishmentSchema);
                                @endphp

                                <div class="establishment flex flex-col gap-y-6 text-{{ $textColor }}">

                                    {{-- Vestiging gegevens --}}
                                    @if (!empty($visibleElements) && array_intersect(['establishment_name', 'establishment_address', 'establishment_country']))
                                        <div class="location-section">
                                            @if (!empty($visibleElements) && in_array('establishment_name', $visibleElements))
                                                <div class="establishment-title font-bold mb-2">{{ $establishment_title }}</div>
                                            @endif

                                            @if (!empty($visibleElements) && in_array('establishment_address', $visibleElements))
                                                <div class="establishment-address">{{ $street }}@if ($house_number > 0) {{ $full_house_number }}@endif</div>
                                                <div class="establishment-zipcode">{{ $postcode }} {{ $city }}</div>
                                            @endif

                                            @if (!empty($visibleElements) && in_array('establishment_country', $visibleElements) && $countryName)
                                                <div class="establishment-country">{{ $countryName }}</div>
                                            @endif

                                             @if (!empty($visibleElements) && in_array('establishment_vat_number', $visibleElements) && $vatNumber)
                                                <div class="establishment-vat mt-2">BTW nummer: {{ $vatNumber }}</div>
                                             @endif

                                             @if (!empty($visibleElements) && in_array('establishment_coc_number', $visibleElements) && $cocNumber)
                                                <div class="establishment-coc">KvK: {{ $cocNumber }}</div>
                                             @endif
                                        </div>
                                    @endif

                                    {{-- Contactgegevens --}}
                                    @if (!empty($visibleElements) &&
                                        (
                                            (in_array('establishment_phone', $visibleElements) && $phone) ||
                                            (in_array('establishment_mail', $visibleElements) && $email) ||
                                            in_array('establishment_route', $visibleElements)
                                        )
                                    )
                                        <div class="contact-info">
                                            <div class="contact-text font-bold mb-2">Contact</div>
                                            <div class="contact-layout flex-layout flex flex-col gap-y-2">
                                                @if (!empty($visibleElements) && in_array('establishment_phone', $visibleElements) && $phone)
                                                    <a class="phone-link group flex items-center gap-2 w-fit"
                                                       href="{{ $phone->uri() }}"
                                                       title="Telefoonnummer">
                                                        <i class="fa-solid fa-phone text-primary"></i>
                                                        <span class="align-middle group-hover:text-primary group-hover:underline">{{ get_bloginfo("language") === 'nl-NL' ? $phone->national() : $phone->international() }}</span>
                                                    </a>
                                                @endif

                                                @if (!empty($visibleElements) && in_array('establishment_mail', $visibleElements) && $email)
                                                    <a class="email-link group flex items-center gap-2 w-fit"
                                                       href="mailto:{{ $email }}"
                                                       title="Email">
                                                        <i class="fa-solid fa-envelope text-primary"></i>
                                                        <span class="align-middle group-hover:text-primary group-hover:underline">{{ $email }}</span>
                                                    </a>
                                                @endif

                                                @if (!empty($visibleElements) && in_array('establishment_route', $visibleElements))
                                                    <div class="route-info">
                                                        <a class="route-link group flex items-center gap-2 w-fit"
                                                           href="https://www.google.com/maps/search/?api=1&query={{ urlencode($establishment_title . ', ' . $street . ' ' . $full_house_number . ', ' . $postcode . ' ' . $city) }}"
                                                           target="_blank" rel="noopener"
                                                           title="Route">
                                                            <i class="fa-solid fa-route text-primary"></i>
                                                            <span class="align-middle group-hover:text-primary group-hover:underline">Route</span>
                                                        </a>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    @endif

                                    {{-- Openingstijden --}}
                                    @if (!empty($visibleElements) && in_array('establishment_opening_hours', $visibleElements) && $establishment->openingHours()->isNotEmpty())
                                        <div class="opening-hours-section">
                                            <div class="opening-hours-text font-bold mb-2">Openingstijden</div>
                                            <div class="flex flex-col">
                                                @foreach ($establishment->openingHours() as $openingHour)

                                                    <div class="day-item flex items-center sm:gap-x-12 justify-between sm:justify-start">
                                                        <span class="day-text w-fit sm:w-[120px]">{{ $openingHour->day }}</span>
                                                        @if ($openingHour->isClosed())
                                                            <span>Gesloten</span>
                                                        @else
                                                            <span class="time-text"> {{ $openingHour->openingHour }} uur - {{  $openingHour->closingHour }} uur
                                                                @if (!empty($openingHour->openingHour2) && !empty($openingHour->closingHour2))
                                                                    & {{ $openingHour->openingHour2 }} uur
                                                                    - {{ $openingHour->closingHour2 }} uur
                                                                @endif
                                                            </span>
                                                        @endif
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif

                                </div>
                            @endwhile
                        </div>
                    @endif

                    {{-- Socials (1x voor de hele website, niet per vestiging) --}}
                    @if (!empty($visibleElements) && in_array('socials', $visibleElements) && !empty($options) && array_key_exists('channels', $options))
                        <div class="socials text-{{ $textColor }}">
                            <div class="socials-text font-bold mb-2">Volg ons</div>
                            <div class="socials flex gap-3 items-center flex-wrap">
                                @foreach($options['channels'] as $social)
                                    @php
                                        $socialLinkData = $social['url'] ?? '';
                                        $socialUrl = is_array($socialLinkData) ? ($socialLinkData['url'] ?? '') : $socialLinkData;
                                        $socialTarget = is_array($socialLinkData) ? ($socialLinkData['target'] ?? '_blank') : '_blank';
                                    @endphp
                                    <a class="group footer-social social-{{ strtolower($social['name']) }}"
                                       href="{{ $socialUrl }}" title="{{ $social['name'] }} pagina" target="{{ $socialTarget }}"
                                       aria-label="Ga naar {{ $social['name'] }}">
                                        <i class="{{ $social['icon'] }} text-xl transition-all group-hover:scale-110"></i>
                                        <span class="screen-reader-only">{{ $social['name'] }}</span>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if ($text)
                        @include('components.content', [
                            'content' => apply_filters('the_content', $text),
                            'class' => 'mt-4 text-' . $textColor
                        ])
                    @endif
                </div>
            </div>

            @if ($form)
                <div class="form-block w-full {{ $formClass }} order-0 @if ($formPosition == 'right') lg:order-1 @else lg:order-0 @endif">
                    <div class="contact-block bg-{{ $formBackgroundColor }} p-8 lg:p-12 rounded-{{ $borderRadius }}">
                        <div class="form h-full w-full">
                            @if ($formTitle)
                                <h2 class="form-title mb-4 text-{{ $formTitleColor }}">{!! $formTitle !!}</h2>
                            @endif
                            {!! gravity_form($form, false) !!}
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</section>

<style>
    .contact-{{ $randomNumber }}-custom-padding {
        @media only screen and (min-width: 0px) {
            @if($mobilePaddingTop)  padding-top: {{ $mobilePaddingTop }}px;
            @endif
                       @if($mobilePaddingRight)  padding-right: {{ $mobilePaddingRight }}px;
            @endif
                       @if($mobilePaddingBottom)  padding-bottom: {{ $mobilePaddingBottom }}px;
            @endif
                       @if($mobilePaddingLeft)  padding-left: {{ $mobilePaddingLeft }}px; @endif

        }
        @media only screen and (min-width: 768px) {
            @if($tabletPaddingTop)  padding-top: {{ $tabletPaddingTop }}px;
            @endif
                       @if($tabletPaddingRight)  padding-right: {{ $tabletPaddingRight }}px;
            @endif
                       @if($tabletPaddingBottom)  padding-bottom: {{ $tabletPaddingBottom }}px;
            @endif
                       @if($tabletPaddingLeft)  padding-left: {{ $tabletPaddingLeft }}px; @endif

        }
        @media only screen and (min-width: 1024px) {
            @if($desktopPaddingTop)  padding-top: {{ $desktopPaddingTop }}px;
            @endif
                       @if($desktopPaddingRight)  padding-right: {{ $desktopPaddingRight }}px;
            @endif
                       @if($desktopPaddingBottom)  padding-bottom: {{ $desktopPaddingBottom }}px;
            @endif
                       @if($desktopPaddingLeft)  padding-left: {{ $desktopPaddingLeft }}px; @endif

        }
    }

    .contact-{{ $randomNumber }}-custom-margin {
        @media only screen and (min-width: 0px) {
            @if($mobileMarginTop)  margin-top: {{ $mobileMarginTop }}px;
            @endif
                       @if($mobileMarginRight)  margin-right: {{ $mobileMarginRight }}px;
            @endif
                       @if($mobileMarginBottom)  margin-bottom: {{ $mobileMarginBottom }}px;
            @endif
                       @if($mobileMarginLeft)  margin-left: {{ $mobileMarginLeft }}px; @endif

        }
        @media only screen and (min-width: 768px) {
            @if($tabletMarginTop)  margin-top: {{ $tabletMarginTop }}px;
            @endif
                       @if($tabletMarginRight)  margin-right: {{ $tabletMarginRight }}px;
            @endif
                       @if($tabletMarginBottom)  margin-bottom: {{ $tabletMarginBottom }}px;
            @endif
                       @if($tabletMarginLeft)  margin-left: {{ $tabletMarginLeft }}px; @endif

        }
        @media only screen and (min-width: 1024px) {
            @if($desktopMarginTop)  margin-top: {{ $desktopMarginTop }}px;
            @endif
                       @if($desktopMarginRight)  margin-right: {{ $desktopMarginRight }}px;
            @endif
                       @if($desktopMarginBottom)  margin-bottom: {{ $desktopMarginBottom }}px;
            @endif
                       @if($desktopMarginLeft)  margin-left: {{ $desktopMarginLeft }}px; @endif

        }
    }
</style>