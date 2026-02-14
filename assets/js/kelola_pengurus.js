$(document).ready(function () {
    $('.pengurus-table').DataTable();

    $('.edit-btn').on('click', function () {
        $('#pengurus_id').val($(this).data('id'));
        $('#nama').val($(this).data('nama'));
        $('#jabatan').val($(this).data('jabatan'));
        $('#divisi').val($(this).data('divisi'));
        $('#periode').val($(this).data('periode'));
        $('#ukm_id').val($(this).data('ukm')); // pastikan ini di-set juga di tombol edit nanti
        var modal = new bootstrap.Modal(document.getElementById('pengurusModal'));
        modal.show();
    });
});
