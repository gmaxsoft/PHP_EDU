<?php

declare(strict_types=1);

/**
 * Slajd – Blade: szablony
 *
 * Opcjonalnie: php "PHP-prezentacja/Blade-szablony/przyklady.php"
 */

// ------------------------------------------------------------
// Blade – warstwa widoku
// ------------------------------------------------------------
// @extends / @section – layout i treści.
// {{ $x }} escapuje HTML (ochrona przed XSS).
// {!! $x !!} wstawia surowy HTML – tylko zaufane źródło!
// @csrf w formularzach POST/PUT/PATCH/DELETE (ochrona CSRF).
// Dyrektywy (@foreach, @if, @auth) kompilują się do PHP w cache.

/*
@extends('layouts.app')
@section('content')
  @foreach ($posts as $post)
    <h2>{{ $post->title }}</h2>  {{-- Zadziała – escapowanie (XSS) --}}
  @endforeach

  <form method="POST" action="/posts">
    @csrf                        {{-- Zadziała – token CSRF --}}
    <input name="title">
    <button>Zapisz</button>
  </form>
@endsection

{!! $htmlOdUzytkownika !!}      {{-- Niebezpieczne bez escapowania --}}
*/

// {{ }} koduje HTML; {!! !!} nie koduje
