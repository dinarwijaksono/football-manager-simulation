<section class="border border-base-200 bg-base-100 py-2 px-4 mb-3 rounded shadow">
    <h3 class="font-semibold mb-2">Database Club</h3>

    @foreach ($listClub as $division => $clubs)
        <div tabindex="0" class="collapse collapse-arrow bg-base-100 border-base-300 border mb-3">
            <div class="collapse-title font-semibold after:start-5 after:end-auto pe-4 ps-12">{{ $division }}</div>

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
                            @foreach ($clubs as $club)
                                <tr class="hover:bg-base-200">
                                    <th class="text-center w-1/12">{{ $loop->iteration }}</th>
                                    <td class="w-auto">{{ $club->name }}</td>
                                    <td class="w-3/12 text-center">{{ $club->division_name }}</td>
                                    <td class="w-1/12">
                                        <button type="button" wire:click="openModalEditClub('{{ $club->id }}')"
                                            class="btn btn-xs btn-primary w-full">Edit</button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endforeach
</section>
