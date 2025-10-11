<div @class([
    'hidden' => $isHidden,
    'fixed top-0 bottom-0 right-0 left-0 bg-slate-500/40 z-50 flex justify-center items-center',
])>
    <section class="border border-base-200 bg-base-100 py-2 px-4 mb-3 rounded shadow w-6/12">
        <h3 class="font-semibold mb-4 text-center">Edit Divisi</h3>

        <fieldset class="fieldset mb-4">
            <legend class="fieldset-legend">Nama</legend>
            <input type="text" wire:model="name" class="input w-full" placeholder="Type here" />
            @error('name')
                <p class="label text-sm text-error italic">{{ $message }}</p>
            @enderror
        </fieldset>

        <fieldset class="fieldset mb-4">
            <legend class="fieldset-legend">Total klub</legend>
            <select type="number" wire:model="numberOfClub" class="select w-full">
                <option value="8">8</option>
                <option value="10">10</option>
            </select>
            @error('numberOfClub')
                <p class="label text-sm text-error italic">{{ $message }}</p>
            @enderror
        </fieldset>

        <div class="flex justify-end gap-2">
            <button type="button" wire:click="setHidden" class="btn btn-sm btn-error">Batal</button>

            <button type="button" wire:click="save('{{ $this->id }}')"
                class="btn btn-sm btn-primary">Simpan</button>
        </div>

    </section>

    <script src="/sweetalert/sweetalert.js"></script>
    <script>
        window.addEventListener('update-success', event => {
            Swal.fire({
                title: "Berhasil",
                text: "Perubahan berhasil disimpan.",
                icon: "success"
            }).then((result) => {
                Livewire.dispatch('set-hidden')
                Livewire.dispatchTo('setting.division-template-list', 'refresh')
            });
        })
    </script>
</div>
