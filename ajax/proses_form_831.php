<?php

$menu_831 = [
    'Iced Kopi Guren' => 25000,
    'Iced Cheezy Latte' => 30000,
    'Magic Seasonal' => 30000,
    'Espresso' => 18000,
    'Americano' => 20000,
    'Cappuccino' => 25000,
    'Caffe Latte' => 26000,
    'Kopi Susu' => 22000,
    'Matcha Latte' => 27000,
    'Coklat Panas' => 24000,
];

$ukuran_831 = [
    'Small' => 0,
    'Medium' => 4000,
    'Large' => 8000,
];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nama_831 = trim($_POST['nama_831'] ?? '');
    $telepon_831 = trim($_POST['telepon_831'] ?? '');
    $minuman_831 = $_POST['minuman_831'] ?? '';
    $ukuran_pilih_831 = $_POST['ukuran_831'] ?? '';
    $jumlah_831 = (int) ($_POST['jumlah_831'] ?? 0);
    $catatan_831 = trim($_POST['catatan_831'] ?? '');

    if (
        $nama_831 == '' ||
        $telepon_831 == '' ||
        $jumlah_831 < 1 ||
        $jumlah_831 > 50 ||
        !isset($menu_831[$minuman_831]) ||
        !isset($ukuran_831[$ukuran_pilih_831])
    ) {

        echo '<h3>Data tidak valid</h3>';
        echo '<p>Mohon lengkapi formulir dengan benar.</p>';

    } else {

        $harga_satuan_831 =
            $menu_831[$minuman_831] +
            $ukuran_831[$ukuran_pilih_831];

        $total_831 = $harga_satuan_831 * $jumlah_831;

        $nama_tampil_831 = htmlspecialchars($nama_831);
        $telepon_tampil_831 = htmlspecialchars($telepon_831);
        $minuman_tampil_831 = htmlspecialchars($minuman_831);
        $ukuran_tampil_831 = htmlspecialchars($ukuran_pilih_831);

        $catatan_tampil_831 = $catatan_831 != ''
            ? nl2br(htmlspecialchars($catatan_831))
            : '-';

        echo '<div class="hasil-pesanan-831">';

        echo '<h3 class="section-title-kelompok-3">
                Ringkasan Pesanan Anda
              </h3>';

        echo '<div class="result-grid-kelompok-3">';

        echo '<div class="result-label-kelompok-3">Nama</div>';
        echo '<div>: ' . $nama_tampil_831 . '</div>';

        echo '<div class="result-label-kelompok-3">No. Telepon</div>';
        echo '<div>: ' . $telepon_tampil_831 . '</div>';

        echo '<div class="result-label-kelompok-3">Minuman</div>';
        echo '<div>: ' . $minuman_tampil_831 . '</div>';

        echo '<div class="result-label-kelompok-3">Ukuran</div>';
        echo '<div>: ' . $ukuran_tampil_831 . '</div>';

        echo '<div class="result-label-kelompok-3">Jumlah</div>';
        echo '<div>: ' . $jumlah_831 . ' Gelas</div>';

        echo '<div class="result-label-kelompok-3">Harga Satuan</div>';
        echo '<div>: Rp ' . number_format($harga_satuan_831, 0, ',', '.') . '</div>';

        echo '<div class="result-label-kelompok-3">Total Bayar</div>';
        echo '<div><strong>: Rp ' .
            number_format($total_831, 0, ',', '.') .
            '</strong></div>';

        echo '<div class="result-label-kelompok-3">Catatan</div>';
        echo '<div>: ' . $catatan_tampil_831 . '</div>';

        echo '</div>';
        echo '</div>';
    }
}

?>