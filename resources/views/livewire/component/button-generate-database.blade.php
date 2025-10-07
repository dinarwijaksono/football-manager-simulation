<button type="button" wire:click="doGenerate" class="btn btn-xs btn-info">Generate ulang database</button>

<script src="/sweetalert/sweetalert.js"></script>
<script>
    window.addEventListener('generate-success', event => {
        Swal.fire({
            title: "Berhasil",
            text: "Database berhasil digenerate.",
            icon: "success"
        });
    })

    window.addEventListener('generate-failed', event => {
        Swal.fire({
            title: "Gagal",
            text: "Database gagal digenerate.",
            icon: "error"
        });
    })
</script>
