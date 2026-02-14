document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById("anggota-modal");
    const form = document.getElementById("anggota-form");
    const tambahBtn = document.getElementById("tambah-btn");
    const closeBtn = document.querySelector(".modal .close");

    // Tambah anggota
    tambahBtn.addEventListener("click", function () {
        modal.style.display = "block";
        document.getElementById("modal-title").innerText = "Tambah Anggota";
        document.getElementById("form-mode").value = "tambah";
        document.getElementById("password-group").style.display = "block";
        document.getElementById("password").required = true;
        form.reset();
    });

    // Edit anggota
    document.querySelectorAll(".edit-btn").forEach(btn => {
        btn.addEventListener("click", function () {
            const data = JSON.parse(this.dataset.anggota);
            modal.style.display = "block";
            document.getElementById("modal-title").innerText = "Edit Anggota";
            document.getElementById("form-mode").value = "edit";
            document.getElementById("password-group").style.display = "none";
            document.getElementById("password").required = false;

            document.getElementById("nama").value = data.nama;
            document.getElementById("username").value = data.username;
            document.getElementById("email").value = data.email;
            document.getElementById("username-lama").value = data.username;
        });
    });

    // Tutup modal
    closeBtn.addEventListener("click", function () {
        modal.style.display = "none";
    });

    window.onclick = function (event) {
        if (event.target == modal) {
            modal.style.display = "none";
        }
    };

    // Hapus anggota
    document.querySelectorAll(".hapus-btn").forEach(btn => {
        btn.addEventListener("click", function () {
            const username = this.dataset.username;
            if (confirm(`Yakin ingin menghapus anggota dengan username ${username}?`)) {
                window.location.href = `index.php?page=hapus_anggota&username=${encodeURIComponent(username)}`;
            }
        });
    });
});