// Format input uang: tampilkan titik ribuan, submit angka murni
document.addEventListener('DOMContentLoaded', function () {
    const inputs = document.querySelectorAll('.rupiah-input');

    inputs.forEach(function (input) {
        // Format nilai awal (kalau ada)
        if (input.value) {
            input.value = formatRibuan(input.value);
        }

        // Format saat mengetik
        input.addEventListener('input', function () {
            const cursor = input.selectionStart;
            const before = input.value.length;
            input.value = formatRibuan(input.value);
            const after = input.value.length;
            input.setSelectionRange(cursor + (after - before), cursor + (after - before));
        });

        // Bersihkan titik saat submit (kirim angka murni ke server)
        const form = input.closest('form');
        if (form) {
            form.addEventListener('submit', function () {
                input.value = input.value.replace(/\./g, '');
            });
        }
    });

    function formatRibuan(value) {
        // Hapus semua kecuali angka
        const number = value.replace(/\D/g, '');
        if (!number) return '';
        // Tambah titik tiap 3 digit
        return number.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }
});