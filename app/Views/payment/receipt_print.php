<?php 

  function terbilang($angka) {
      // 1. Bersihkan input dan pastikan tipe datanya adalah integer/float
      $angka = abs((float)$angka);
      
      // 2. Definisikan array kamus angka dasar bahasa Indonesia
      $bilangan = array(
          "", "Satu", "Dua", "Tiga", "Empat", "Lima", 
          "Enam", "Tujuh", "Delapan", "Sembilan", "Sepuluh", "Sebelas"
      );
      
      $terbilang = "";

      // 3. Logika konversi angka berdasarkan nominalnya
      if ($angka < 12) {
          $terbilang = " " . $bilangan[$angka];
      } else if ($angka < 20) {
          $terbilang = terbilang($angka - 10) . " Belas";
      } else if ($angka < 100) {
          $terbilang = terbilang(floor($angka / 10)) . " Puluh" . terbilang($angka % 10);
      } else if ($angka < 200) {
          $terbilang = " Seratus" . terbilang($angka - 100);
      } else if ($angka < 1000) {
          $terbilang = terbilang(floor($angka / 100)) . " Ratus" . terbilang($angka % 100);
      } else if ($angka < 2000) {
          $terbilang = " Seribu" . terbilang($angka - 1000);
      } else if ($angka < 1000000) {
          $terbilang = terbilang(floor($angka / 1000)) . " Ribu" . terbilang($angka % 1000);
      } else if ($angka < 1000000000) {
          $terbilang = terbilang(floor($angka / 1000000)) . " Juta" . terbilang($angka % 1000000);
      } else if ($angka < 1000000000000) {
          $terbilang = terbilang(floor($angka / 1000000000)) . " Milyar" . terbilang(fmod($angka, 1000000000));
      } else if ($angka < 1000000000000000) {
          $terbilang = terbilang(floor($angka / 1000000000000)) . " Triliun" . terbilang(fmod($angka, 1000000000000));
      }

      return $terbilang;
  }

  // 4. Helper Function khusus untuk format Rupiah lengkap
  function formatRupiahTerbilang($angka) {
      if ($angka == 0) {
          return "Nol Rupiah";
      }
      // Gabungkan hasil terbilang dengan teks "Rupiah" di akhir dan rapikan spasi
      return trim(terbilang($angka)) . " Rupiah";
  }


  function formatRupiah($angka) {
      // number_format(angka, jumlah_desimal, pemisah_desimal, pemisah_ribuan)
      // Di sini kita gunakan desimal 0 dan pemisah ribuan berupa koma (,)
      return "Rp " . number_format($angka, 0, '.', ',');
  }

  
  function tanggalIndo($tanggal) {
      // 1. Pecah string tanggal menjadi komponen array [tahun, bulan, tanggal]
      $pecahkan = explode('-', date('Y-m-d', strtotime($tanggal)));
      
      // 2. Buat daftar nama bulan dalam bahasa Indonesia
      $bulanIndo = array (
          1 => 'Januari',
          'Februari',
          'Maret',
          'April',
          'Mei',
          'Juni',
          'Juli',
          'Agustus',
          'September',
          'Oktobers',
          'November',
          'Desember'
      );
      
      // 3. Gabungkan kembali sesuai urutan: Tanggal [spasi] Nama Bulan [spasi] Tahun
      // (int)$pecahkan[1] digunakan untuk menghilangkan angka nol di depan bulan (misal: 07 jadi 7)
      return $pecahkan[2] . ' ' . $bulanIndo[ (int)$pecahkan[1] ] . ' ' . $pecahkan[0];
  }


?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kwitansi Achmad Jaya Trans</title>
    <style>
        /* Pengaturan Halaman Cetak (A4 Landscape) */
        @page {
            size: A4 landscape;
            margin: 15mm 15mm;
        }
        
        *, *::before, *::after {
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            color: #000000;
            font-size: 11pt;
            line-height: 1.4;
        }

        /* Kop Surat / Header */
        .header-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 5px;
        }

        .logo-cell {
            width: 15%;
            vertical-align: middle;
            text-align: center;
        }

        .company-info-cell {
            width: 85%;
            text-align: center;
            vertical-align: middle;
        }

        .company-name {
            font-family: 'Times New Roman', serif;
            font-size: 26pt;
            font-weight: bold;
            letter-spacing: 4px;
            margin: 0;
            padding: 0;
            text-transform: uppercase;
        }

        .company-tagline {
            font-size: 13pt;
            font-weight: bold;
            margin: 2px 0;
        }

        .company-details {
            font-size: 11pt;
            font-weight: bold;
            margin: 2px 0;
        }

        /* Garis Pembatas Ganda */
        .double-line {
            border-top: 3px solid #000;
            border-bottom: 1px solid #000;
            height: 3px;
            margin-bottom: 15px;
        }

        /* Judul Dokumen */
        .title {
            text-align: center;
            font-size: 16pt;
            font-weight: bold;
            letter-spacing: 6px;
            margin-bottom: 15px;
            text-transform: uppercase;
        }

        /* Isi Kwitansi */
        .content-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }

        .content-table td {
            padding: 6px 4px;
            vertical-align: top;
        }

        .label-cell {
            width: 18%;
        }

        .colon-cell {
            width: 2%;
            text-align: center;
        }

        .value-cell {
            width: 80%;
            border-bottom: 1px dotted #888;
        }

        .value-italic {
            font-style: italic;
        }

        /* Bagian Bawah (TTD & Total) */
        .footer-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .footer-left {
            width: 50%;
            vertical-align: top;
        }

        .footer-right {
            width: 50%;
            vertical-align: top;
            text-align: right;
        }

        .amount-box {
            border: 2px solid #000000;
            padding: 6px 15px;
            font-size: 14pt;
            font-weight: bold;
            font-style: italic;
            display: inline-block;
            margin-bottom: 10px;
            text-align: center;
            min-width: 180px;
        }

        .note-text {
            color: #ff0000;
            font-style: italic;
            font-size: 9.5pt;
            margin-bottom: 10px;
        }

        .bank-details {
            font-size: 10.5pt;
            font-weight: bold;
            line-height: 1.4;
        }

        .date-text {
            margin-bottom: 15px;
            padding-right: 40px;
        }

        .signature-title {
            font-weight: bold;
            margin-bottom: 65px;
            padding-right: 45px;
        }

        .signature-name {
            font-weight: bold;
            text-decoration: underline;
            padding-right: 20px;
        }
        
        /* Tombol Cetak Otomatis (Disembunyikan saat di-print) */
        .no-print {
            margin-bottom: 20px;
            text-align: right;
        }
        .btn-print {
            padding: 8px 16px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
        }
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body>

    <!-- Tombol Aksi Sementara -->
    <div class="no-print">
        <button class="btn-print" onclick="window.print()">Cetak / Simpan PDF</button>
    </div>

    <!-- Header / Kop Surat -->
    <table class="header-table">
        <tr>
            <td class="logo-cell">
                <img alt="Logo" style="max-height: 125px; width: auto; object-fit: contain;" src="<?=base_url()?>/public/receipt_logo.png">
            </td>
            <td class="company-info-cell">
                <div class="company-name">Achmad Jaya Trans</div>
                <div class="company-tagline">Persewaan Bus Pariwisata</div>
                <div class="company-details">Office : Jalan Raya Rungkut Kidul Industri No. 19B Surabaya</div>
                <div class="company-details">Telp : 031 58284507 / WA 0812 3491 1989</div>
            </td>
        </tr>
    </table>

    <div class="double-line"></div>

    <!-- Judul -->
    <div class="title">Kwitansi</div>

    <!-- Form Konten Utama -->
    <table class="content-table">
        <tr>
            <td class="label-cell">Sudah Terima Dari</td>
            <td class="colon-cell">:</td>
            <td class="value-cell"><?=$payment['customer_name']?></td>
        </tr>
        <tr>
            <td class="label-cell">Nomor Tlf / WA</td>
            <td class="colon-cell">:</td>
            <td class="value-cell"><?=$payment['customer_phone']?></td>
        </tr>
        <tr>
            <td class="label-cell">Uang Sebesar</td>
            <td class="colon-cell">:</td>
            <td class="value-cell value-italic"><?=terbilang($payment['payment_amount'])?> Rupiah</td>
        </tr>

        <?php
          $payment_type = "";
          switch ($payment['payment_type']) {
            case 'Down Payment':
            $payment_type = "Down Payment";
            break;

            case 'Settlement':
            $payment_type = "Pelunasan";
            break;

            case 'Full Payment':
            $payment_type = "Full Payment";
            break;
            
            default:
              // code...
              break;
          }
        ?>
        <tr>
            <td class="label-cell">Untuk Pembayaran</td>
            <td class="colon-cell">:</td>
            <td class="value-cell"><b><?=$payment_type?></b> Sewa <?=$payment['total_vehicles']?> Unit Kendaraan Tujuan <?=$payment['destination']?></td>
        </tr>
        <tr>
            <td class="label-cell">Start Tanggal</td>
            <td class="colon-cell">:</td>
            <td class="value-cell"><?= tanggalIndo($payment['start_date'])?></td>
        </tr>
        <tr>
            <td class="label-cell">Finish Tanggal</td>
            <td class="colon-cell">:</td>
            <td class="value-cell"><?= tanggalIndo($payment['end_date'])?></td>
        </tr>
        <tr>
            <td class="label-cell">Harga Total</td>
            <td class="colon-cell">:</td>
            <td class="value-cell" style="font-weight: bold;"><?=formatRupiah($payment['payment_amount'])?></td>
        </tr>
        <tr>
            <td class="label-cell">Harga Sudah Termasuk</td>
            <td class="colon-cell">:</td>
            <td class="value-cell"><?=$payment['price_include']?></td>
        </tr>
    </table>

    <!-- Bagian Tanda Tangan & Bank -->
    <table class="footer-table">
        <tr>
            <td class="footer-left">
                <div class="amount-box">
                    <?=formatRupiah($payment['payment_amount'])?> <?=$payment['method']?>
                </div>
                <div class="note-text">
                    Kwitansi ini sah apabila sudah di stemp
                </div>
                <div class="bank-details">
                    No. Rek BCA : 6750269239<br>
                    No. Rek BRI : 314401000027568<br>
                    A/N : Achmad Makarimil Achlaq
                </div>
            </td>
            <td class="footer-right">
                <div class="date-text">Tanggal : <?= tanggalIndo($payment['date'])?></div>
                <div class="signature-title">Penerima</div>
                <div class="signature-name">Anita Ratnasari</div>
            </td>
        </tr>
    </table>

</body>
</html>