$(document).ready(function () {
  $(".menu-reservasi-841").click(function () {
    $("#main-container-kelompok-3").load(
      "pages/841_reservasi.php",
      function (responseTxt, statusText, xhr) {
        if (statusText == "success") {
          $("#form_reservasi_841").submit(function () {
            var data_841 = {
              nama_841: $("#nama_841").val(),
              tanggal_841: $("#tanggal_841").val(),
              seat_841: $("#seat_841").val(),
              kontak_841: $("#kontak_841").val(),
              detail_841: $("#detail_841").val(),
            };
            $("#output841").load(
              "ajax/process_reservasi_841.php",
              data_841,
              function (responseTxt, statusText, xhr) {
                if (statusText == "success") {
                  $("#output841 .hasil-reservasi-841").addClass(
                    "hasil-aktif-841",
                  );
                }
                if (statusText == "error") {
                  $("#output841").html(
                    "error : " + xhr.status + ": " + xhr.statusText,
                  );
                }
              },
            );
            return false;
          });

          $("#hapus_output_841").click(function () {
            $("#output841").empty();
          });
        }
        if (statusText == "error") {
          $("#main-container-kelompok-3").html(
            "error : " + xhr.status + ": " + xhr.statusText,
          );
        }
        return false;
      },
    );
  });
});
