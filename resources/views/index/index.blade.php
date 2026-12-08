@extends('layouts.app')

@section('title', 'Acadoc | Нормоконтроль студентських робіт за ДСТУ та ЄСКД')

@section('content')

<div class="acadoc-landing relative text-slate-100">
    @include('index.hero')
    @include('index.checks-and-how')
    @include('index.audience-premium-faq')
</div>

@endsection