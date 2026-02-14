$(document).ready(function () {
    // Inisialisasi DataTable
    $('#ukmTable').DataTable();

    // Tombol Edit UKM
    $('.edit-ukm-btn').on('click', function () {
        $('#ukm_id').val($(this).data('id'));
        $('#nama_ukm').val($(this).data('nama'));
        $('#tentang').val($(this).data('tentang'));
        $('#visi').val($(this).data('visi'));
        $('#misi').val($(this).data('misi'));
        $('#ukmModal').modal('show');
    });

    // Tombol "Lihat Selengkapnya"
    $(document).on('click', '.see-more', function (e) {
        e.preventDefault();
        const fullText = $(this).data('full');
        const decoded = $('<textarea />').html(fullText).text(); // decode HTML entities
        $('#detailContent').text(decoded);
        $('#detailModal').modal('show');
    });
});
