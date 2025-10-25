@extends('layout.main-layout')

@section('main-section')
    <section>
        @livewire('competition.sub-navbar', ['competitionId' => $competitionId])

        @livewire('competition.timetable', ['competitionId' => $competitionId])
    </section>
@endsection
