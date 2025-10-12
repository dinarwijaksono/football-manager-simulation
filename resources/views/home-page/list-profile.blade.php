<!doctype html>
<html data-theme="corporate">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{ env('APP_NAME') }}</title>

    @vite('resources/css/app.css')
</head>

<body class="bg-base-300 min-h-screen">

    <div class="flex justify-center pt-5">
        <section class="w-10/12">

            <div class="flex justify-between p-2">
                <h3 class="font-semibold">Pilih Club untuk dilatih {{ session()->get('profile-id') }}</h3>
            </div>

            @foreach ($listProfile as $profile)
                <section class="card w-full bg-base-100 shadow-sm mb-3 p-3">
                    <div class="card-body border border-base-300 rounded py-2 px-3">

                        <div class="flex justify-between">
                            <h2 class="text-xl font-bold">{{ $profile->name }}</h2>
                        </div>

                        <ul class="mt-2 flex flex-col gap-2 text-md">
                            <li>
                                <span>Arsenal</span>
                            </li>

                            <li>
                                <span>Terakhir dimainkan
                                    {{ date('H:i, d F Y', strtotime($profile->created_at)) }}</span>
                            </li>
                        </ul>

                        <div class="mt-2 flex justify-end gap-2">
                            <div class="w-1/12">
                                <form action="/delete-profile/{{ $profile->id }}" method="post">
                                    @csrf @method('delete')
                                    <button type="submit" class="btn btn-xs btn-error w-full">Hapus</button>
                                </form>
                            </div>

                            <div class="w-1/12">
                                <form action="/continue-game/{{ $profile->id }}" method="post">
                                    @csrf
                                    <button type="submit" class="btn btn-xs btn-primary w-full">Lanjutkan</button>
                                </form>
                            </div>
                        </div>

                    </div>
                </section>
            @endforeach

            <div class="flex justify-end p-2 gap-2">
                <a href="/" class="btn btn-sm btn-error">Kembali</a>
            </div>

        </section>
    </div>

</body>

</html>
