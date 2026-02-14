var modal = document.getElementById("imageModal");
var img = document.querySelector(".clickable-image");
var modalImg = document.getElementById("img01");
var captionText = document.getElementById("caption");

if (img) {
    img.onclick = function () {
        modal.style.display = "block";
        modalImg.src = this.src;
        captionText.innerHTML = this.alt;
    };
}

var span = document.getElementsByClassName("close-button")[0];
if (span) {
    span.onclick = function () {
        modal.style.display = "none";
    };
}

window.onclick = function (event) {
    if (event.target == modal) {
        modal.style.display = "none";
    }
};

function openPasswordModal() {
    document.getElementById('passwordModal').style.display = 'block';
}

function closePasswordModal() {
    document.getElementById('passwordModal').style.display = 'none';
}

document.addEventListener('DOMContentLoaded', function () {
    var form = document.getElementById('passwordForm');
    if (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            const formData = new FormData(this);

            fetch('index.php?page=ubah_password_ajax', {
                method: 'POST',
                body: formData
            })
                .then(response => response.text())
                .then(data => {
                    alert(data);
                    closePasswordModal();
                    form.reset();
                })
                .catch(error => {
                    alert("Terjadi kesalahan.");
                    console.error(error);
                });
        });
    }
});
