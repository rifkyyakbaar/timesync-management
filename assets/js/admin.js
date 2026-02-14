function toggleModal() {
    const modal = document.getElementById("adminModal");

    // Toggle logika: jika sedang tampil → sembunyikan, jika sembunyi → tampilkan
    if (modal.style.display === "flex") {
        modal.style.display = "none";
    } else {
        modal.style.display = "flex";
    }
}

// Tutup modal jika klik di luar kotak form
window.onclick = function(event) {
    const modal = document.getElementById("adminModal");
    if (event.target === modal) {
        modal.style.display = "none";
    }
};
