@extends('layout.main-layout')

@section('main-section')
    <section>
        <div class="mb-2">
            <ul class="menu menu-xs menu-horizontal bg-base-100 rounded-box">
                <li><a href="/club/detail-club/2" class="underline">Arsenal</a></li>
                <li><a href="/club/detail-club/2/timetable">Jadwal</a></li>
                <li><a href="/club/history/1">Sejarah</a></li>
            </ul>
        </div>

        <div class="card w-full bg-base-100 shadow-sm p-4">

            <h3 class="text-info font-semibold mb-4">Rincian</h3>

            <table class="table">
                <tbody>
                    <tr>
                        <td class="w-1/12 py-1">Nama</td>
                        <td class="w-1/12 py-1 text-center">:</td>
                        <td class="w-10/12 py-1">Arsenal</td>
                    </tr>

                    <tr>
                        <td class="w-1/12 py-1">Negara</td>
                        <td class="w-1/12 py-1 text-center">:</td>
                        <td class="w-10/12 py-1">Inggirs</td>
                    </tr>

                    <tr>
                        <td class="w-1/12 py-1">Divisi</td>
                        <td class="w-1/12 py-1 text-center">:</td>
                        <td class="w-10/12 py-1">Premier League</td>
                    </tr>
                </tbody>
            </table>

        </div>
    </section>
@endsection
