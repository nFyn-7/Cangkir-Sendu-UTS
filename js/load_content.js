$(document).ready(function () {
  // BERANDA
  $(".menu-beranda-3").click(function () {
    $("#main-container-kelompok-3").load(
      "kelompok3.php #main-container-kelompok-3 > *",
      function () {
        window.location.hash = "hero";
      },
    );

    return false;
  });

  // MENU
  $(".menu-menu-3").click(function () {
    $("#main-container-kelompok-3").load(
      "kelompok3.php #main-container-kelompok-3 > *",
      function () {
        window.location.hash = "menu";
      },
    );

    return false;
  });

  // JAM OPERASIONAL
  $(".menu-jam-3").click(function () {
    $("#main-container-kelompok-3").load(
      "kelompok3.php #main-container-kelompok-3 > *",
      function () {
        window.location.hash = "jam-operasional";
      },
    );

    return false;
  });

  // MEMBER BERANDA
  $(".menu-member-home-3").click(function () {
    $("#main-container-kelompok-3").load(
      "kelompok3.php #main-container-kelompok-3 > *",
      function () {
        window.location.hash = "member";
      },
    );

    return false;
  });

  // GALLERY
  $(".menu-gallery-3").click(function () {
    $("#main-container-kelompok-3").load("pages/gallery_kelompok_3.php");

    return false;
  });

  // FORM MEMBER 838
  $(".menu-member-838").click(function () {
    $("#main-container-kelompok-3").load("pages/838_member.php");

    return false;
  });
});
