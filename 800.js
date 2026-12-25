$(document).ready(function () {
    $("#form800").on("submit", function (e) {
        let search = $("#search800").val().trim()
        let kode = $("#kode800").val().trim()
        let nama = $("#nama800").val().trim()
        let harga = $("#harga800").val().trim()
        let stok = $("#stok800").val().trim()
        let desc = $("#deskripsi800").val()
    
        if (!search || !kode || !nama || !harga || !stok || !desc) {
            e.preventDefault()
            $("#output800").html("berlum di isi semua")
        }else {
            e.preventDefault()
            // $("#hasil800").empty()
            // $("#hasil800").html("Hasil pencarian :"+ search)
            // $("#hasil800").html("Kode :"+ kode)
            // $("#hasil800").html("Nama :"+ nama)
            // $("#hasil800").html("Hasil pencarian :"+ search)
            $("#output800").html(`
                Hasil pencarian : ${search}<br>
                Kode : ${kode}<br>
                Nama : ${nama}<br>
                Harga : ${harga}<br>
                Stok : ${stok}<br>
                Deskripsi : ${desc}
            `)
        }
    })
    $("#hapus800").click(function () {
        $("#output800").empty()
        $("#output800").removeClass("addclass800")
    })
    $("#add800").click(function () {
        $("#output800").addClass("addclass800")
    })
})