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
                <h3 class="font-semibold">Database</h3>

                @livewire('component.button-generate-database')
            </div>

            @livewire('setting.division-template-list')
            @livewire('setting.edit-division-modal')

            @livewire('setting.club-template-list')

            @livewire('setting.edit-club-modal')

            <div class="flex justify-end p-2">
                <a href="/" class="btn btn-sm btn-error">Kembali</a>
            </div>

        </section>
    </div>

</body>

</html>
