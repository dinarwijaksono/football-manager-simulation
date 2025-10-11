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

            <div class="card w-full bg-base-100 shadow-sm">
                <div class="card-body">

                    <fieldset class="fieldset mb-3">
                        <legend class="fieldset-legend">Nama</legend>
                        <input type="text" class="input w-full" placeholder="Type here" />
                        <p class="label text-error text-md italic">Lorem ipsum dolor sit amet consectetur adipisicing.
                        </p>
                    </fieldset>

                </div>
            </div>

            <div class="flex justify-end p-2 gap-2">
                <a href="/" class="btn btn-sm btn-error">Kembali</a>
                <a href="/select-club" class="btn btn-sm btn-primary">Simpan</a>
            </div>

        </section>
    </div>

</body>

</html>
