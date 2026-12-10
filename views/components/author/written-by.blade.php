@php
    $authorName = get_the_author_meta('display_name', $authorId);
    $authorUrl = \Theme\Helpers\Author::url($authorId);
@endphp

Geschreven door
@if ($authorUrl)
    <a href="{{ $authorUrl }}" class="author-link underline hover:no-underline">{{ $authorName }}</a>
@else
    {{ $authorName }}
@endif
