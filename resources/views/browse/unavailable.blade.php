@extends('layout')

@section('content')
    <section>
        <h2 class="text-xl font-semibold leading-snug">{{ $title }}</h2>
        <p class="mt-3 text-sm leading-6 text-faint">{{ $message }}</p>
    </section>
@endsection