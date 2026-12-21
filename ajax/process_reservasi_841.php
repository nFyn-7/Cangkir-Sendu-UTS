<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_reservasi_841'])) {

    $nama_841 = htmlspecialchars($_POST['nama_841']);
    $tanggal_841 = htmlspecialchars($_POST['tanggal_841']);
    $seat_841 = htmlspecialchars($_POST['seat_841']);
    $kontak_841 = htmlspecialchars($_POST['kontak_841']);
    $detail_841 = htmlspecialchars($_POST['detail_841']);

    echo '<div class="card-wide-kelompok-3 card-kelompok-3 result-container-kelompok-3">';
    echo '<div class="hasil-reservasi-841">';
    echo '<h3 class="section-title-kelompok-3" style="margin-bottom: 15px;">Ringkasan Reservasi Anda</h3>';

    echo '<div class="result-grid-kelompok-3">';

    echo '<div class="result-label-kelompok-3">Nama</div>';
    echo '<div>: ' . $nama_841 . '</div>';

    echo '<div class="result-label-kelompok-3">Tanggal</div>';
    echo '<div>: ' . $tanggal_841 . '</div>';

    echo '<div class="result-label-kelompok-3">Jumlah Seat</div>';
    echo '<div>: ' . $seat_841 . ' Kursi</div>';

    echo '<div class="result-label-kelompok-3">Kontak</div>';
    echo '<div>: ' . $kontak_841 . '</div>';

    echo '<div class="result-label-kelompok-3">Detail Tambahan</div>';
    echo '<div>: ' . nl2br($detail_841) . '</div>';

    echo '</div>';
    echo '</div>';
}
?>