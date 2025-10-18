@extends('layout.main-layout')

@section('main-section')
    <section>

        <h3 class="text-info font-semibold mb-2">Domestik</h3>

        @livewire('competition.competition-list')

    </section>
@endsection
