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

        <div class="card w-full bg-base-100 shadow-sm p4-2">
            <div class="card w-full bg-base-100 shadow-sm p-3 px-2">
                @for ($a = 1; $a < 12; $a++)
                    <div class="mb-4">
                        <p class="text-center">{{ date('F Y', strtotime("$a/2/2025")) }}</p>
                        <table class="table table-sm">
                            <tbody>
                                @for ($i = 0; $i < 4; $i++)
                                    <tr class="text-center">
                                        <td class="w-2/12">12 September 2025</td>
                                        <td class="w-2/12 text-info"><a>Premier league</a></td>
                                        <td class="w-1/12">Home</td>
                                        <td class="w-2/12 text-emerald-400"><a href="/club/detail-club/1">Arsenal</a></td>
                                        <td class="w-1/12">3</td>
                                        <td class="w-1/12">2</td>
                                        <td class="w-2/12"><a href="/club/detail-club/1">Manchester United</a></td>
                                        <td class="w-1/12"><a href="/timetable/match-result/1"
                                                class="text-primary w-full">Detail</a></td>
                                    </tr>
                                @endfor
                            </tbody>
                        </table>
                    </div>
                @endfor
            </div>
        </div>

    </section>
@endsection
