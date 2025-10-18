@extends('layout.main-layout')

@section('main-section')
    <section>
        @livewire('club.sub-navbar', ['clubId' => $club->club_id])

        <div class="card w-full bg-base-100 shadow-sm p-4">

            <h3 class="text-info font-semibold mb-4">Rincian</h3>

            <table class="table">
                <tbody>
                    <tr>
                        <td class="w-1/12 py-1">Nama</td>
                        <td class="w-1/12 py-1 text-center">:</td>
                        <td class="w-10/12 py-1">{{ $club->club_name }}</td>
                    </tr>

                    <tr>
                        <td class="w-1/12 py-1">Negara</td>
                        <td class="w-1/12 py-1 text-center">:</td>
                        <td class="w-10/12 py-1">{{ $club->division_country }}</td>
                    </tr>

                    <tr>
                        <td class="w-1/12 py-1">Divisi</td>
                        <td class="w-1/12 py-1 text-center">:</td>
                        <td class="w-10/12 py-1">{{ $club->division_name }}</td>
                    </tr>
                </tbody>
            </table>

        </div>
    </section>
@endsection
