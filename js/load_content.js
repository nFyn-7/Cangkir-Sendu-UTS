$(document).ready(function () {
  // BERANDA
  $(".menu-beranda-3").click(function () {
    $("#content-layout-kelompok-3").load(
      "kelompok3.php #content-layout-kelompok-3 > *",
      function () {
        window.location.hash = "hero";
      },
    );

    return false;
  });

  // MENU
  $(".menu-menu-3").click(function () {
    $("#content-layout-kelompok-3").load(
      "kelompok3.php #content-layout-kelompok-3 > *",
      function () {
        window.location.hash = "menu";
      },
    );

    return false;
  });

  // JAM OPERASIONAL
  $(".menu-jam-3").click(function () {
    $("#content-layout-kelompok-3").load(
      "kelompok3.php #content-layout-kelompok-3 > *",
      function () {
        window.location.hash = "jam-operasional";
      },
    );

    return false;
  });

  // MEMBER BERANDA
  $(".menu-member-home-3").click(function () {
    $("#content-layout-kelompok-3").load(
      "kelompok3.php #content-layout-kelompok-3 > *",
      function () {
        window.location.hash = "member";
      },
    );

    return false;
  });

  // GALLERY
  $(".menu-gallery-3").click(function () {
    $("#content-layout-kelompok-3").load(
      "kelompok3.php?hal=gallery #content-layout-kelompok-3 > *",
      function () {
        window.location.hash = "";
      },
    );

    return false;
  });
});
