@extends('layout.main-layout')

@section('main-section')
    <section>
        @livewire('competition.sub-navbar', ['competitionId' => $competitionId])

        @livewire('competition.competition-standing', ['competitionId' => $competitionId])
    </section>
@endsection
