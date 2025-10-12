@extends('layout.main-layout')

@section('main-section')
    <section class="mb-3">
        <div class="card w-full bg-base-100 shadow-sm">
            <div class="card-body">

                <p class="text-center text-sm">Premier League - 12 September 2025</p>
                <div class="stats shadow flex">
                    <div class="w-4/12 stat text-center">
                        <div class="">Arsenal</div>
                        <div class="stat-value">0</div>
                    </div>

                    <div class="w-4/12 stat text-center">
                        <div class="stat-desc text-white">90:00</div>
                        <div class="stat-desc">
                            <button class="btn btn-xs btn-primary">Main</button>
                        </div>
                    </div>

                    <div class="w-4/12 stat text-center">
                        <div class="">Manchester United</div>
                        <div class="stat-value">0</div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <section class="flex justify-end">
        <a href="/timetable" class="btn btn-xs btn-error">Kembali</a>
    </section>
@endsection
