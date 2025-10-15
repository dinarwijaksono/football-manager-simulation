@extends('layout.main-layout')

@section('main-section')
    <section class="mb-3">
        <div class="card w-full bg-base-100 shadow-sm">
            <div class="card-body">

                <table class="table">
                    <tr>
                        <td class="w-2/12">Nama</td>
                        <td class="w-1/12 text-center">:</td>
                        <td class="w-auto">{{ $name }}</td>
                    </tr>

                    <tr>
                        <td class="w-2/12">Lahir</td>
                        <td class="w-1/12 text-center">:</td>
                        <td class="w-auto">{{ date('j F Y', strtotime($birtDate)) }} ({{ $age }} Tahun)</td>
                    </tr>
                </table>

            </div>
        </div>
    </section>

    <section class="flex justify-end gap-2">
        <div>
            <form action="/delete-session" method="post">
                @csrf @method('delete')
                <button type="sumit" href="/timetable" class="btn btn-xs btn-error">Logout</button>
            </form>
        </div>

        <button class="btn btn-xs btn-primary">Pergi Libuaran</button>
    </section>
@endsection
