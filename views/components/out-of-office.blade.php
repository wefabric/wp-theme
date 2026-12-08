@php
$content = '';

if(isset($outOfOffice['content']) && $outOfOffice['content']) {
    $content = preg_replace('/<p([^>]+)?>/', '<p class="text-base leading-6">', $outOfOffice['content'], 1);
}
@endphp

<div class="fixed bottom-4 right-0 w-full px-4 lg:w-96 hidden z-[100]" id="popup">
    <div class="shadow-xl rounded-md">
        <div class="bg-primary p-3 rounded-t-md flex items-start justify-between gap-3">
            <h2 class="text-md text-white">{!! $outOfOffice['title'] !!}</h2>
            <button type="button" class="shrink-0 text-white opacity-80 hover:opacity-100 cursor-pointer" aria-label="Sluiten" onclick="document.getElementById('popup-close').click()">
                <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
        <div class="bg-white text-base p-3 rounded-b-md [&_a:not(.btn)]:underline [&_a:not(.btn)]:text-cta [&_a:not(.btn)]:font-semibold">
            {!! apply_filters('the_content', $content) !!}
            <a class="btn btn-filled btn-primary text-sm mt-5 rounded-lg" id="popup-close">{!! $outOfOffice['btn_text'] === '' ? 'Sluiten' : $outOfOffice['btn_text']  !!}</a>
        </div>
    </div>
</div>
