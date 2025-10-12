@extends('layout.main-layout')

@section('main-section')
    <section>
        <div class="mb-3 bg-base-100 card px-4 py-2">
            <div class="">
                <h3 class="text-info font-semibold mb-2">Premier league</h3>
            </div>

            <ul class="menu menu-xs menu-horizontal rounded-box">
                <li><a href="/competition/detail-competition/2">Info</a></li>
                <li><a href="/competition/standing/2" class="underline">Klasemen</a></li>
                <li><a>Jadwal</a></li>
                <li><a>Sejarah</a></li>
            </ul>
        </div>

        <div class="overflow-x-auto rounded-box border border-base-content/5 bg-base-100">
            <table class="table table-sm ">
                <thead>
                    <tr class="bg-slate-300 text-black text-center border-l-5 border-l-slate-300">
                        <th class="w-1/12 border-b border-slate-400">Pos</th>
                        <th class="w-auto border-b border-slate-400">Club</th>
                        <th class="w-1/12 border-b border-slate-400">Main</th>
                        <th class="w-1/12 border-b border-slate-400">M</th>
                        <th class="w-1/12 border-b border-slate-400">S</th>
                        <th class="w-1/12 border-b border-slate-400">K</th>
                        <th class="w-1/12 border-b border-slate-400">GM</th>
                        <th class="w-1/12 border-b border-slate-400">GK</th>
                        <th class="w-1/12 border-b border-slate-400">SG</th>
                        <th class="w-1/12 border-b border-slate-400">Poin</th>
                    </tr>
                </thead>

                <tbody>
                    @for ($i = 1; $i < 11; $i++)
                        <tr @class([
                            'bg-slate-300 text-black text-center border-l-5 border-l-slate-300',
                            'nth-of-type-1:border-l-primary nth-of-type-2:border-l-primary nth-of-type-3:border-l-primary',
                            'nth-of-type-4:border-l-success',
                            'nth-of-type-5:border-l-warning',
                            'nth-of-type-8:border-l-error nth-of-type-9:border-l-error nth-of-type-10:border-l-error',
                        ])>
                            <td class="w-1/12 font-semibold border-primary">{{ $i }}</td>
                            <td class="w-auto text-left">Arsenel</td>
                            <td class="w-1/12 font-semibold">10</td>
                            <td class="w-1/12">4</td>
                            <td class="w-1/12">5</td>
                            <td class="w-1/12">0</td>
                            <td class="w-1/12">0</td>
                            <td class="w-1/12">0</td>
                            <td class="w-1/12">0</td>
                            <td class="w-1/12 font-semibold">100</td>
                        </tr>
                    @endfor
                </tbody>
            </table>
        </div>


    </section>
@endsection
