
@extends('siswa.layouts.app')

@section('title', 'Dashboard Siswa')
@section('header-title', 'Dashboard Saya')

@section('content')

    @include('siswa.dashboard.partials.welcome')

    @include('siswa.dashboard.partials.daily-progress')

    <div id="kebiasaan" class="mt-8">
        @include('siswa.dashboard.partials.habit-cards')
    </div>

    <div class="mt-8 grid grid-cols-1 gap-6 xl:grid-cols-3">

        <div class="xl:col-span-2" id="statistik">
            @include('siswa.dashboard.partials.weekly-chart')
        </div>

        <div id="lencana">
            @include('siswa.dashboard.partials.achievement')
        </div>

    </div>

@endsection
