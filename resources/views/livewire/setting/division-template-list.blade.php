<section class="border border-base-200 bg-base-100 py-2 px-4 mb-3 rounded shadow">
    <h3 class="font-semibold mb-2">Database Divisi</h3>

    @foreach ($listDivision as $country => $info)
        <div tabindex="0" class="collapse collapse-arrow bg-base-100 border-base-300 border mb-3">
            <div class="collapse-title font-semibold after:start-5 after:end-auto pe-4 ps-12">
                {{ $country }}
            </div>

            <div class="collapse-content text-sm">
                <div class="overflow-x-auto rounded-box border border-base-content/5 bg-base-100">
                    <table class="table">
                        <!-- head -->
                        <thead>
                            <tr class="text-center">
                                <th>#</th>
                                <th>Name</th>
                                <th>Level</th>
                                <th>Klub</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($info as $key)
                                <tr class="hover:bg-base-200">
                                    <th class="text-center w-1/12">{{ $loop->iteration }}</th>
                                    <td class="w-auto">{{ $key->name }}</td>
                                    <td class="w-1 text-center">{{ $key->level }}</td>
                                    <td class="w-1 text-center">{{ $key->number_of_club }}</td>
                                    <td class="w-1/12">
                                        <button type="button" wire:click="seenEditDivisionModal('{{ $key->id }}')"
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
