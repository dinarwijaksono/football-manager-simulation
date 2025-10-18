@extends('layout.main-layout')

@section('main-section')
    <section>
        @livewire('competition.sub-navbar', ['competitionId' => $competitionId])

        <div class="card w-full bg-base-100 shadow-sm p-4">
            <h3 class="text-info font-semibold mb-4">Rincian</h3>

            <table class="table">
                <tbody>
                    <tr>
                        <td class="w-1/12 py-1">Nama</td>
                        <td class="w-1/12 py-1 text-center">:</td>
                        <td class="w-10/12 py-1">{{ $competition->name }}</td>
                    </tr>

                    <tr>
                        <td class="w-1/12 py-1">Level</td>
                        <td class="w-1/12 py-1 text-center">:</td>
                        <td class="w-10/12 py-1">{{ $competition->level }}</td>
                    </tr>

                    <tr>
                        <td class="w-1/12 py-1">Negara</td>
                        <td class="w-1/12 py-1 text-center">:</td>
                        <td class="w-10/12 py-1">{{ $competition->country }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

    </section>
@endsection
