$(document).ready(function () {
  // MEMANGGIL FORM MEMBER MENGGUNAKAN LOAD
  $(".menu-member-838").click(function () {
    $("#main-container-kelompok-3").load(
      "pages/838_member.php",
      function (responseTxt, statusTxt, xhr) {
        if (statusTxt == "success") {
          // EVENT SUBMIT FORM
          $("#form_member_838").submit(function () {
            // MENGAMBIL DATA FORM
            var data_838 = {
              nama_member_838: $("#nama_member_838").val(),
              email_member_838: $("#email_member_838").val(),
              kontak_member_838: $("#kontak_member_838").val(),
              tanggal_lahir_838: $("#tanggal_lahir_838").val(),
              paket_member_838: $("#paket_member_838").val(),
              preferensi_kopi_838: $("#preferensi_kopi_838").val(),
            };

            // MENGIRIM DATA DAN MENAMPILKAN HASIL
            $("#output838").load(
              "ajax/proses_member_838.php",
              data_838,
              function (responseTxt, statusTxt, xhr) {
                if (statusTxt == "success") {
                  $("#output838 .result-container-kelompok-3").addClass(
                    "hasil-aktif-838",
                  );
                  $("#form_member_838")[0].reset();
                }

                if (statusTxt == "error") {
                  $("#output838").html(
                    "Error: " + xhr.status + ": " + xhr.statusText,
                  );
                }
              },
            );

            return false;
          });

          // MENGHAPUS HASIL OUTPUT (opsional, jika ada tombol #hapus_output_838)
          $("#hapus_output_838").click(function () {
            $("#output838").empty();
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
