@extends('layouts.main')

@section('content')
    @loop
        <div class="page-builder">
            {!! the_content() !!}
        </div>

        @if (is_singular('werknemers'))
            @include('components.author.employee-posts', ['employeeId' => (int) get_the_ID()])
        @endif
    @endloop
@endsection