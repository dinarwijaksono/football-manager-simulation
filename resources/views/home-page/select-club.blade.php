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

            <form action="/delete-session" method="post">
                @csrf @method('delete')

                <div class="flex justify-between p-2">
                    <h3 class="font-semibold">Pilih Club untuk dilatih {{ session()->get('profile-id') }}</h3>

                    <button type="submit" class="btn btn-xs btn-warning">Kembali ke home</button>
                </div>
            </form>

            @livewire('setting.club-template-list')

            <div class="flex justify-end p-2 gap-2">
                <a href="/dashboard" class="btn btn-sm btn-primary">Pilih tanpa pekerjaan</a>
            </div>

        </section>
    </div>

</body>

</html>
