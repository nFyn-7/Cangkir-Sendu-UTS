$(document).ready(function () {
  // MEMANGGIL FORM RESERVASI MENGGUNAKAN LOAD
  $(".menu-reservasi-841").click(function () {
    $("#main-container-kelompok-3").load(
      "pages/841_reservasi.php",
      function (responseTxt, statusTxt, xhr) {
        if (statusTxt == "success") {
          // EVENT SUBMIT FORM
          $("#form_reservasi_841").submit(function () {
            // MENGAMBIL DATA FORM
            var data_841 = {
              nama_841: $("#nama_841").val(),
              tanggal_841: $("#tanggal_841").val(),
              seat_841: $("#seat_841").val(),
              kontak_841: $("#kontak_841").val(),
              detail_841: $("#detail_841").val(),
              submit_reservasi_841: "1",
            };

            // MENGIRIM DATA DAN MENAMPILKAN HASIL
            $("#output841").load(
              "ajax/process_reservasi_841.php",
              data_841,
              function (responseTxt, statusTxt, xhr) {
                if (statusTxt == "success") {
                  $("#output841 .hasil-pesanan-841").addClass(
                    "hasil-aktif-841",
                  );
                }

                if (statusTxt == "error") {
                  $("#output841").html(
                    "Error: " + xhr.status + ": " + xhr.statusText,
                  );
                }
              },
            );

            return false;
          });

          // MENGHAPUS HASIL OUTPUT
          $("#hapus_output_841").click(function () {
            $("#output841").empty();
          });
        }

        if (statusTxt == "error") {
          $("#main-container-kelompok-3").html(
            "Error: " + xhr.status + ": " + xhr.statusText,
          );
        }
      },
    );

    return false;
  });
});
