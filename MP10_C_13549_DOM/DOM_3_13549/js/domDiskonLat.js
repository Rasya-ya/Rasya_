var totalNode;
var hematNode;

function init() {
    totalNode = document.getElementById("totalBayar").firstChild;
    hematNode = document.getElementById("infoHemat").firstChild;
    hitungTotal();
}

function hitungTotal() {
    var harga = parseFloat(document.getElementById("harga").value);
    var diskon = parseFloat(document.getElementById("diskon").value);
    var spanTotal = document.getElementById("totalBayar");

    if (diskon < 0 || diskon > 100 || isNaN(diskon)) {
        totalNode.data = " Diskon tidak valid";
        spanTotal.style.color = "red";
        hematNode.data = "Anda hemat: Rp0";
    } else {
        var potongan = harga * (diskon / 100);
        var akhir = harga - potongan;

        totalNode.data = akhir;
        spanTotal.style.color = "green";
        hematNode.data = "Anda hemat: Rp" + potongan;
    }
}