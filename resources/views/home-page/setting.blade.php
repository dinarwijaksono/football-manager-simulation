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

                <button class="btn btn-xs btn-info">Generate ulang database</button>
            </div>

            <section class="border border-base-200 bg-base-100 py-2 px-4 mb-3 rounded shadow">
                <h3 class="font-semibold mb-2">Database Divisi</h3>

                <div tabindex="0" class="collapse collapse-arrow bg-base-100 border-base-300 border mb-3">
                    <div class="collapse-title font-semibold after:start-5 after:end-auto pe-4 ps-12">Indonesia</div>

                    <div class="collapse-content text-sm">
                        <div class="overflow-x-auto rounded-box border border-base-content/5 bg-base-100">
                            <table class="table">
                                <!-- head -->
                                <thead>
                                    <tr class="text-center">
                                        <th>#</th>
                                        <th>Name</th>
                                        <th>Level</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @for ($i = 0; $i < 2; $i++)
                                        <tr class="hover:bg-base-200">
                                            <th class="text-center w-1/12">{{ $i + 1 }}</th>
                                            <td class="w-auto">Indonesia Super</td>
                                            <td class="w-1 text-center">1</td>
                                            <td class="w-1/12">
                                                <button class="btn btn-xs btn-primary w-full">Edit</button>
                                            </td>
                                        </tr>
                                    @endfor
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div tabindex="0" class="collapse collapse-arrow bg-base-100 border-base-300 border mb-3">
                    <div class="collapse-title font-semibold after:start-5 after:end-auto pe-4 ps-12">Jepang</div>

                    <div class="collapse-content text-sm">
                        <div class="overflow-x-auto rounded-box border border-base-content/5 bg-base-100">
                            <table class="table">
                                <!-- head -->
                                <thead>
                                    <tr class="text-center">
                                        <th>#</th>
                                        <th>Name</th>
                                        <th>Level</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @for ($i = 0; $i < 2; $i++)
                                        <tr class="hover:bg-base-200">
                                            <th class="text-center w-1/12">{{ $i + 1 }}</th>
                                            <td class="w-auto">Indonesia Super</td>
                                            <td class="w-1 text-center">1</td>
                                            <td class="w-1/12">
                                                <button class="btn btn-xs btn-primary w-full">Edit</button>
                                            </td>
                                        </tr>
                                    @endfor
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </section>


            <section class="border border-base-200 bg-base-100 py-2 px-4 mb-3 rounded shadow">
                <h3 class="font-semibold mb-2">Database Club</h3>

                <div tabindex="0" class="collapse collapse-arrow bg-base-100 border-base-300 border mb-3">
                    <div class="collapse-title font-semibold after:start-5 after:end-auto pe-4 ps-12">Indonesia</div>

                    <div class="collapse-content text-sm">
                        <div class="overflow-x-auto rounded-box border border-base-content/5 bg-base-100">
                            <table class="table">
                                <!-- head -->
                                <thead>
                                    <tr class="text-center">
                                        <th>#</th>
                                        <th>Name</th>
                                        <th>Divisi</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @for ($i = 0; $i < 10; $i++)
                                        <tr class="hover:bg-base-200">
                                            <th class="text-center w-1/12">{{ $i + 1 }}</th>
                                            <td class="w-auto">Garuda</td>
                                            <td class="w-3/12 text-center">Indonesia Super</td>
                                            <td class="w-1/12">
                                                <button class="btn btn-xs btn-primary w-full">Edit</button>
                                            </td>
                                        </tr>
                                    @endfor
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </section>

            <div class="flex justify-end p-2">
                <a href="/" class="btn btn-sm btn-error">Kembali</a>
            </div>

        </section>
    </div>

</body>

</html>
