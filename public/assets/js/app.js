// SIPTA - JavaScript dasar.
// Form dengan atribut data-confirm="pesan" akan meminta konfirmasi sebelum dikirim.
document.addEventListener('submit', function (e) {
    var pesan = e.target.getAttribute('data-confirm');
    if (pesan && !window.confirm(pesan)) {
        e.preventDefault();
    }
});
