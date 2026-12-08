{{--Wordt momenteel niet gebruikt--}}

@php
	$address = $establishment->getAddress();
@endphp

@if($establishment->getAcfFields()->get('allow_route') && !empty($address->street) && !in_array(strtolower($address->street), ['postbus', 'antwoordnummer']))
	@include('components.link.opening', [
		   'href' => $address->getGoogleMapsUrl(),
		   'alt' => 'Adres op Google Maps',
		   'class' => 'flex no-underline items-center',
		   'target' => '_blank'
	   ])
	<i class="fa-solid fa-location-dot mr-4 ml-1 text-{{ $title_color }} text-md pt-1 "></i>
	<span class="inline-block pt-1">{{ __('Routebeschrijving', 'themosis') }}</span>
	@include('components.link.closing')
@endif