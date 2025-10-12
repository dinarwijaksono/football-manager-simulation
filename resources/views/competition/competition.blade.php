@extends('layout.main-layout')

@section('main-section')
    <section>

        <h3 class="text-info font-semibold mb-2">Domestik</h3>

        @for ($a = 0; $a < 5; $a++)
            <div class="rounded w-full bg-base-100 shadow-sm p4-2 flex justify-between gap-2 mb-4">
                <div class="card w-full bg-base-100 shadow-sm p-3 px-2 basis-4/12">
                    <table class="table">
                        <tbody>
                            <tr>
                                <td class="w-1/12 py-1">Nama</td>
                                <td class="w-1/12 py-1 text-center">:</td>
                                <td class="w-10/12 py-1"><a href="/competition/detail-competition/3"
                                        class="hover:underline">Premier
                                        League</a></td>
                            </tr>

                            <tr>
                                <td class="w-1/12 py-1">Format</td>
                                <td class="w-1/12 py-1 text-center">:</td>
                                <td class="w-10/12 py-1">Liga</td>
                            </tr>

                        </tbody>
                    </table>
                </div>

                <div class="card w-full bg-base-100 shadow-sm p-3 px-2 basis-6/12">

                    <h4 class="mb-2 text-info">Klasemen</h4>
                    <div class="overflow-x-auto rounded-box border border-base-content/5 bg-base-100">
                        <table class="table table-sm ">
                            <thead>
                                <tr class="bg-slate-300 text-black text-center">
                                    <th class="w-1/12 border-b border-slate-400">Pos</th>
                                    <th class="w-auto border-b border-slate-400">Club</th>
                                    <th class="w-1/12 border-b border-slate-400">Main</th>
                                    <th class="w-1/12 border-b border-slate-400">M</th>
                                    <th class="w-1/12 border-b border-slate-400">S</th>
                                    <th class="w-1/12 border-b border-slate-400">K</th>
                                    <th class="w-1/12 border-b border-slate-400">Poin</th>
                                </tr>
                            </thead>

                            <tbody>
                                @for ($i = 1; $i < 6; $i++)
                                    <tr class="bg-slate-300 text-black text-center">
                                        <td class="w-1/12 font-semibold">{{ $i }}</td>
                                        <td class="w-auto text-left">Arsenel</td>
                                        <td class="w-1/12">10</td>
                                        <td class="w-1/12">4</td>
                                        <td class="w-1/12">5</td>
                                        <td class="w-1/12">0</td>
                                        <td class="w-1/12">100</td>
                                    </tr>
                                @endfor
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endfor

    </section>
@endsection
