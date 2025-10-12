<!doctype html>
<html data-theme="dark">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{ env('APP_NAME') }}</title>

    @vite('resources/css/app.css')
</head>

<body class="bg-base-300 min-h-screen">


    @livewire('component.navbar')

    <div class="flex gap-2">
        <aside class="min-h-screen bg-base-200 basis-2/12 shadow">
            @livewire('component.sidebar')
        </aside>

        <main class="basis-10/12 p-4">
            @yield('main-section')
        </main>
    </div>

</body>

</html>
