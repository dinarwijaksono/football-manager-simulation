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
                <h3 class="font-semibold">Buat Profile</h3>
            </div>

            <form action="/store-profile" method="post">
                @csrf

                <div class="card w-full bg-base-100 shadow-sm">
                    <div class="card-body">

                        <fieldset class="fieldset mb-3">
                            <legend class="fieldset-legend">Nama</legend>
                            <input type="text" name="name"
                                class="input w-full ring-0 outline-0 focus:outline-none focus:ring-0 focus:shadow-none"
                                placeholder="Type here" autocomplete="off" autofocus value="{{ old('name') }}" />

                            @error('name')
                                <p class="label text-error text-md italic">{{ $message }}</p>
                            @enderror
                        </fieldset>

                        <fieldset class="fieldset mb-3">
                            <legend class="fieldset-legend">Tanggal Lahir</legend>
                            <input type="date" name="birt_date"
                                class="input w-full ring-0 outline-0 focus:outline-none focus:ring-0 focus:shadow-none"
                                placeholder="Type here" autocomplete="off" autofocus />

                            @error('birt_date')
                                <p class="label text-error text-md italic">{{ $message }}</p>
                            @enderror
                        </fieldset>

                    </div>
                </div>

                <div class="flex justify-end p-2 gap-2">
                    <a href="/" class="btn btn-sm btn-error">Kembali</a>
                    <button type="submit" class="btn btn-sm btn-primary">Simpan</button>
                </div>
            </form>

        </section>
    </div>

</body>

</html>
