@php
    $options = get_fields('option');
    $footer_establishments = array_key_exists('footer_establishments', $options) ? $options['footer_establishments'] : [];

    if (empty($footer_establishments) || empty($footer_establishments[0])) {
        $footer_establishments = [\Wefabric\WPEstablishments\Establishment::primary()];
    }

    // Nav-instellingen zitten in ACF group 'nav' — merge terug naar root niveau
    if (!empty($options['nav']) && is_array($options['nav'])) {
        $options = array_merge($options, $options['nav']);
        if (!empty($options['nav']['desktop']) && is_array($options['nav']['desktop'])) {
            $options = array_merge($options, $options['nav']['desktop']);
        }
    }

    // Een expliciet gekozen vestiging voor de navigatie heeft voorrang op de footer-vestigingen
    $navEstablishmentId = $options['nav_establishment'] ?? null;
    if (!empty($navEstablishmentId) && get_post_status($navEstablishmentId) === 'publish') {
        $footer_establishments = [new \Wefabric\WPEstablishments\Establishment(get_post($navEstablishmentId))];
    }

    // Optioneel: meerdere vestigingen met plaatsnaam + telefoonnummer in de topbalk
    $navPhoneEstablishments = [];
    foreach ((array) ($options['nav_phone_establishments'] ?? []) as $navPhoneId) {
        if (!empty($navPhoneId) && get_post_status($navPhoneId) === 'publish') {
            $navPhoneEstablishments[] = new \Wefabric\WPEstablishments\Establishment(get_post($navPhoneId));
        }
    }

    // Kleur-waarden voor de topbalk
    $secBgColor              = $options['secondary_menu_background_color'] ?? '';
    $secTextColor            = $options['secondary_menu_text_color'] ?? '';
    $secActiveTextColor      = $options['secondary_menu_active_text_color'] ?? '';
    $secScrolledBgColor      = $options['secondary_menu_scrolled_bg_color'] ?? '';
    $secScrolledTextColor    = $options['secondary_menu_scrolled_text_color'] ?? '';
    $secScrolledActiveText   = $options['secondary_menu_scrolled_active_text_color'] ?? '';

    $secClasses = ['secondary-navigation', 'hidden', 'xl:block', 'w-full'];
    if ($secBgColor) $secClasses[] = 'bg-' . $secBgColor;
    // Tekst kleur op de wrapper zetten zodat color: inherit werkt in submenu-links
    if ($secTextColor) $secClasses[] = 'text-' . str_replace('-color', '', $secTextColor);
    if (!empty($secScrolledActiveText)) $secClasses[] = 'has-secondary-active-scrolled';
@endphp

<div class="{{ implode(' ', $secClasses) }}"
     data-bg-default="{{ !empty($secBgColor) ? 'bg-' . $secBgColor : '' }}"
     data-bg-scrolled="{{ !empty($secScrolledBgColor) ? 'bg-' . $secScrolledBgColor : '' }}"
     data-text-default="{{ !empty($secTextColor) ? 'text-' . str_replace('-color', '', $secTextColor) : '' }}"
     data-active-text-default="{{ !empty($secActiveTextColor) ? 'text-' . str_replace('-color', '', $secActiveTextColor) : '' }}"
     data-text-scrolled="{{ !empty($secScrolledTextColor) ? 'text-' . str_replace('-color', '', $secScrolledTextColor) : '' }}"
     data-active-text-scrolled="{{ !empty($secScrolledActiveText) ? 'text-' . str_replace('-color', '', $secScrolledActiveText) : '' }}">
    <div class="secondary-navigation-items flex items-center justify-between flex-row container mx-auto h-12 px-4">
        @if (!empty($options['secondary_menu_text']))
            <div class="secondary-menu-text text-sm">{!! $options['secondary_menu_text'] !!}</div>
        @endif
        @if (!empty($options['secondary_menu_show_elements']))
            <div class="layout flex gap-4 text-sm h-full items-center">


                @if (in_array('top_navigation', $options['secondary_menu_show_elements']))

                    {{-- Pre navigation text --}}
                    @if (!empty($options['secondary_menu_navigation_text']))
                        <div class="pre-navigation-text">{!! $options['secondary_menu_navigation_text'] !!}</div>
                    @endif

                    @php
                        $menuLocations = get_nav_menu_locations();
                        $menuID = null;
                        if(isset($menuLocations['top-navigation'])) {
                            $menuID = $menuLocations['top-navigation'];
                        }
                    @endphp

                    {{-- Secondary navigation --}}
                    @if(isset($menuID) && !is_null($menuID))
                        {!! wp_nav_menu([
                            'theme_location' => 'top-navigation',
                            'menu_id' => $menuID,
                            'container_class' => 'top-navigation flex',
                            'li_class'  => 'li-class',
                            'li_active_class'  => '',
                            'before'  => '<i class="before-class"></i>',
                            'echo' => false
                        ]) !!}
                    @endif
                @endif


                @foreach($footer_establishments as $key => $establishment)
                    @php
                        if ($establishment instanceof \Wefabric\WPEstablishments\Establishment) {
                           $phone = $establishment->getContactPhone();
                           $email = $establishment->getContactEmailAddress();
                        } elseif (is_array($establishment)) {
                           $establishment = new \Wefabric\WPEstablishments\Establishment($establishment['establishment']);
                           $phone = $establishment->getContactPhone();
                           $email = $establishment->getContactEmailAddress();
                        } else {
                           $phone = '';
                           $email = '';
                        }
                    @endphp

                    @if (in_array('phone', $options['secondary_menu_show_elements']) || in_array('email', $options['secondary_menu_show_elements']) || in_array('whatsapp', $options['secondary_menu_show_elements']))
                    <div class="contact-info flex gap-x-4">

                        {{-- WhatsApp --}}
                        @if (in_array('whatsapp', $options['secondary_menu_show_elements']))
                            <a class="whatsapp-link group flex items-center gap-2" href="{{ $options['whatsapp_link'] }}"
                               title="WhatsApp">
                                <i class="p-1.5 flex justify-center items-center bg-primary-light group-hover:bg-primary-dark rounded-lg fa-brands fa-whatsapp"></i>
                                @if (!empty($options['whatsapp_text']))
                                    <span class="align-middle">{!! $options['whatsapp_text'] !!}</span>
                                @endif
                            </a>
                        @endif

                        {{-- Phone numbers per establishment (optional, opt-in via nav_phone_establishments) --}}
                        @if (in_array('phone', $options['secondary_menu_show_elements']) && !empty($navPhoneEstablishments))
                            @foreach($navPhoneEstablishments as $navPhoneEstablishment)
                                @php $navPhone = $navPhoneEstablishment->getContactPhone(); @endphp
                                @if ($navPhone)
                                    <a class="phone-link group flex items-center gap-2" href="{{ $navPhone->uri() }}"
                                       title="Telefoonnummer {{ $navPhoneEstablishment->city }}">
                                        <i class="p-1.5 flex justify-center items-center bg-primary-light group-hover:bg-primary-dark rounded-lg fa-solid fa-phone"></i>
                                        <span class="align-middle">@if ($navPhoneEstablishment->city){{ $navPhoneEstablishment->city }}: @endif{{ get_bloginfo("language") === 'nl-NL' ? $navPhone->national() : $navPhone->international() }}</span>
                                    </a>
                                @endif
                            @endforeach
                        @elseif (in_array('phone', $options['secondary_menu_show_elements']))
                            <a class="phone-link group flex items-center gap-2" href="{{ $phone->uri() }}"
                               title="{{ __('Telefoonnummer', 'themosis') }}">
                                <i class="p-1.5 flex justify-center items-center bg-primary-light group-hover:bg-primary-dark rounded-lg fa-solid fa-phone"></i>
                                <span class="align-middle">{{ get_bloginfo("language") === 'nl-NL' ? $phone->national() : $phone->international() }}</span>
                            </a>
                        @endif

                        {{-- Email --}}
                        @if (in_array('email', $options['secondary_menu_show_elements']))
                            <a class="mail-link group flex items-center gap-2 email-hidden" href="mailto:{{ $email }}"
                               title="{{ __('E-mailadres', 'themosis') }}">
                                <i class="p-1.5 flex justify-center items-center bg-primary-light group-hover:bg-primary-dark rounded-lg fa-solid fa-envelope"></i>
                                <span class="align-middle">{{ $email }}</span>
                            </a>
                        @endif
                    </div>
                    @endif

                    @break
                @endforeach

                {{-- Search --}}
                @if (in_array('search', $options['secondary_menu_show_elements']))

                    <div class="backdrop"></div>

                    <form class="search-form-hidden search-form gap-x-4 items-center justify-center h-[400px] shadow-xl" action="/">
                        <div class="search-input-container">
                            <input type="search"
                                   class="search-input"
                                   placeholder="Zoeken..." name="s">
                        </div>
                        <button type="submit"
                                class="search-button p-4 rounded-full flex justify-center items-center font-bold bg-background-color hover:bg-primary hover:scale-110 text-black hover:text-white cursor-pointer transition-transform duration-300 ease-in-out">
                            <i class="fa fa-search"></i>
                        </button>
                    </form>

                    <a class="search-link group flex items-center gap-2" href="#">
                        <i class="p-1.5 flex justify-center items-center bg-primary-light group-hover:bg-primary-dark rounded-lg fa-solid fa-search"></i>
                    </a>

                    <script>
                        (function () {
                            var searchForm = document.querySelector('.search-form');
                            var searchInputContainer = document.querySelector('.search-input-container');
                            var searchInput = document.querySelector('.search-input');
                            var backdrop = document.querySelector('.backdrop');

                            window.wefabricToggleSearch = function () {
                                if (!searchForm || !searchInputContainer || !backdrop) return;

                                var isHidden = searchForm.classList.contains('search-form-hidden');

                                if (isHidden) {
                                    searchForm.classList.remove('slide-up');
                                    searchForm.classList.add('slide-down');
                                    backdrop.classList.add('backdrop-visible');
                                    document.body.style.overflow = 'hidden';
                                    setTimeout(function () {
                                        searchForm.classList.remove('search-form-hidden');
                                        searchInput.focus();
                                    }, 0);
                                } else {
                                    searchForm.classList.remove('slide-down');
                                    searchForm.classList.add('slide-up');
                                    document.body.style.overflow = '';
                                    searchForm.addEventListener('animationend', function handleAnimationEnd() {
                                        searchForm.classList.add('search-form-hidden');
                                        backdrop.classList.remove('backdrop-visible');
                                        searchForm.removeEventListener('animationend', handleAnimationEnd);
                                    });
                                }

                                if (isHidden) {
                                    setTimeout(function () {
                                        searchInputContainer.classList.add('animate-border');
                                    }, 200);
                                } else {
                                    searchInputContainer.classList.remove('animate-border');
                                }
                            };

                            var searchLink = document.querySelector('.search-link');
                            if (searchLink) {
                                searchLink.addEventListener('click', function (e) {
                                    e.preventDefault();
                                    window.wefabricToggleSearch();
                                });
                            }

                            if (backdrop) {
                                backdrop.addEventListener('click', window.wefabricToggleSearch);
                            }

                            document.addEventListener('keydown', function (event) {
                                if (event.key === 'Escape' && searchForm && !searchForm.classList.contains('search-form-hidden')) {
                                    window.wefabricToggleSearch();
                                }
                            });
                        })();
                    </script>

                @endif

            </div>
        @endif
    </div>
</div>
