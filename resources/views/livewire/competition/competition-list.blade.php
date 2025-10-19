<div>
    <section class="rounded w-full bg-base-100 shadow-sm p4-2 flex justify-between gap-2 mb-4">
        <div class="card w-full bg-base-100 shadow-sm p-3 px-2 basis-4/12">
            <table class="table">
                <tbody>
                    <tr>
                        <td class="w-1/12 py-1">Nama</td>
                        <td class="w-1/12 py-1 text-center">:</td>
                        <td class="w-10/12 py-1">
                            <a href="/competition/info/{{ $division->id }}"
                                class="hover:underline">{{ $division->name }}</a>
                        </td>
                    </tr>

                    <tr>
                        <td class="w-1/12 py-1">Format</td>
                        <td class="w-1/12 py-1 text-center">:</td>
                        <td class="w-10/12 py-1">Liga</td>
                    </tr>

                </tbody>
            </table>
        </div>
    </section>
</div>
