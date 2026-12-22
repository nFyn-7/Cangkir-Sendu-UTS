$(document).ready(function () {
  // MEMANGGIL FORM PEMBELIAN MENGGUNAKAN LOAD
  $(".menu-beli-831").click(function () {
    $("#content-layout-kelompok-3").load(
      "kelompok3.php?hal=beli #content-layout-kelompok-3 > *",
      function (responseTxt, statusTxt, xhr) {
        if (statusTxt == "success") {
          window.location.hash = "";
          $("html, body").scrollTop(0);

          // EVENT SUBMIT FORM
          $("#form_beli_831").submit(function (e) {
            e.preventDefault();

            // MENGAMBIL DATA FORM
            var data_831 = {
              nama_831: $("#nama_831").val(),
              telepon_831: $("#telepon_831").val(),
              minuman_831: $("#minuman_831").val(),
              ukuran_831: $("#ukuran_831").val(),
              jumlah_831: $("#jumlah_831").val(),
              catatan_831: $("#catatan_831").val(),
            };

            // MENGIRIM DATA DAN MENAMPILKAN HASIL
            $("#output831").load(
              "ajax/proses_beli_831.php",
              data_831,
              function (responseTxt, statusTxt, xhr) {
                if (statusTxt == "success") {
                  $("#output831 .hasil-pesanan-831").addClass(
                    "hasil-aktif-831",
                  );

                  $("#form_beli_831")[0].reset();
                }

                if (statusTxt == "error") {
                  $("#output831").html(
                    "Error: " + xhr.status + ": " + xhr.statusText,
                  );
                }
              },
            );

            return false;
          });

          // MENGHAPUS HASIL OUTPUT
          $("#hapus_output_831").click(function () {
            $("#output831").empty();
          });
        }

        if (statusTxt == "error") {
          $("#content-layout-kelompok-3").html(
            "Error: " + xhr.status + ": " + xhr.statusText,
          );
        }
      },
    );

    return false;
  });
});
