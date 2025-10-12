<!doctype html>
<html data-theme="corporate">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{ env('APP_NAME') }}</title>

    @vite('resources/css/app.css')
</head>

<body class="bg-base-300 min-h-screen">

    <div class="flex justify-center pt-20">
        <section class="w-5/12 border border-base-200 bg-base-100 py-2 px-4 rounded shadow">

            <a href="/list-profile" class="btn btn-sm btn-primary w-full mb-3">Lanjutkan Permainan</a>
            <a href="/create-profile" class="btn btn-sm btn-primary w-full mb-4">Permainan Baru</a>
            <a href="/setting" class="btn btn-sm btn-secondary w-full mb-3">Pengaturan</a>

        </section>
    </div>

</body>

</html>
