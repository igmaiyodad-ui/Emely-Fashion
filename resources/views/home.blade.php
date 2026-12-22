@extends('layouts.app')

@section('title', 'Emely Fashion – Choose your look, live your day')

@section('content')
    @include('partials.navbar')

    <main>
        @include('partials.hero')
        @include('partials.weather')
        @include('partials.suggestions', ['outfits' => $outfits])
        @include('partials.shop-categories')
        @include('partials.promo-banners')
        @include('partials.palette')
        @include('partials.benefits')
        @include('partials.cta')
    </main>

    @include('partials.footer')
@endsection
