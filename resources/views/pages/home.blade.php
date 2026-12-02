@extends('layouts.app')

@section('title', 'Vadym Leontiev · Chatboty i automatyzacje AI dla firm')
@section('description', 'Chatboty AI 24/7, automatyzacja procesów między działami i aplikacje na Laravel i Symfony. Wycena w kilka godzin, MVP w 2–3 dni, płatność po zakończeniu, faktura VAT B2B.')

@section('content')
    <div class="lp">
        <div class="progress" data-scroll-progress aria-hidden="true"></div>
        <canvas class="net" data-cursor-net aria-hidden="true"></canvas>
        <a href="#main" class="skip">Przejdź do treści</a>

        <x-nav />

        <a class="btn btn-dark btn-lg fab" href="#kontakt" data-fab aria-label="Opisz problem i dostań wycenę"><span class="live"></span><span class="txt">Opisz problem</span><x-glyph name="arrow-down-right" /></a>

        <main id="main">
            <x-hero />
            <x-demo />
            <x-services />
            <x-process />
            <x-vs />
            <x-projects />
            <x-recommendations />
            <x-ai-chat />
            <x-cta />
        </main>

        <x-footer />
    </div>
@endsection
