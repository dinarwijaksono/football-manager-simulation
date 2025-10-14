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

            <div class="overflow-x-auto rounded-box border border-base-content/5 bg-base-100">
                <table class="table">
                    <thead>
                        <tr class="bg-slate-500/50">
                            <td class="w-3/12 text-center py-1">Musim</td>
                            <td class="w-5/12 py-1">Kompetisi</td>
                            <td class="w-4/12 py-1 text-center">Hasil</td>
                        </tr>
                    </thead>

                    <tbody>
                        @for ($i = 0; $i < 10; $i++)
                            <tr>
                                <td class="py-1 text-center">2000</td>
                                <td class="py-1"><a class="hover:underline hover:text-info">Premier league</a></td>
                                <td class="py-1 text-center">1</td>
                            </tr>
                        @endfor
                    </tbody>
                </table>
            </div>

        </div>
    </section>
@endsection
