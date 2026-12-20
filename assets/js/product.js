const modal = document.getElementById("modalProduk");

function bukaModalTambah() {
    document.getElementById("modalJudul").innerText = "Tambah Produk";
    document.getElementById("input_aksi").value = "tambah";
    document.getElementById("input_id_produk").value = "";

    document.getElementById("input_nama").value = "";
    document.getElementById("input_kategori").value = "";
    document.getElementById("input_stok").value = "";
    document.getElementById("input_harga").value = "";
    document.getElementById("input_deskripsi").value = "";
    document.getElementById("input_foto").value = "";

    document.getElementById("input_foto").required = true;
    document.getElementById("label_foto_opsional").innerText = "";

    modal.style.display = "flex";
}

function bukaModalEdit(btn) {
    document.getElementById("modalJudul").innerText = "Edit Produk";
    document.getElementById("input_aksi").value = "edit";

    document.getElementById("input_id_produk").value =
        btn.getAttribute("data-id");
    document.getElementById("input_nama").value =
        btn.getAttribute("data-nama");
    document.getElementById("input_kategori").value =
        btn.getAttribute("data-kategori");
    document.getElementById("input_stok").value =
        btn.getAttribute("data-stok");
    document.getElementById("input_harga").value =
        btn.getAttribute("data-harga");
    document.getElementById("input_deskripsi").value =
        btn.getAttribute("data-deskripsi");
    document.getElementById("input_foto").value = "";

    document.getElementById("input_foto").required = false;
    document.getElementById("label_foto_opsional").innerText = "(Opsional)";

    modal.style.display = "flex";
}

function tutupModal() {
    modal.style.display = "none";
}

window.onclick = function (event) {
    if (event.target == modal) {
        modal.style.display = "none";
    }
};