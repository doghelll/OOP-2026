<?php
class User
{
    public $nama;
    public $noHp;
    public $member;

    public function __construct($nama, $noHp, $member = 0)
    {
        if (empty($nama)) {
            die ("<span class='error'>Nama tidak boleh kosong!</span><br>");
        }

        if (strlen($noHp) < 8 || strlen($noHp) > 12) {
            die( "<span class= 'error'>Nomor HP 8 - 12 digit!</span><br>");
        }

        $this->nama = $nama;
        $this->noHp = $noHp;
        $this->member = $member;
    }

    public function getNama()
    {
        return $this->nama;
    }

    public function getStatus()
    {
        return "User";
    }
}

class Pelanggan extends User
{
    public $poin = 0;
    public function __construct($nama, $noHp, $member = 0, $poin = 0)
    {
        parent::__construct($nama, $noHp, $member);
        $this->poin = $poin;
    }

    public function getStatus()
    {
        return "Pelanggan";
    }

    public function tambahPoin($totalBayar)
    {
        $this->poin += floor($totalBayar / 10000);
    }

    public function getPoin()
    {
        return $this->poin;
    }
}

class Layanan
{
    private $jenisLayanan;
    private $tarif;

    public function __construct($jenisLayanan)
    {
        $this->jenisLayanan = $jenisLayanan;

        if ($jenisLayanan == "GoRide Regular") {
            $this->tarif = 2500;
        } else if ($jenisLayanan == "GoRide Prioritas") {
            $this->tarif = 3000;
        } else if ($jenisLayanan == "GoCar") {
            $this->tarif = 4500;
        } else if ($jenisLayanan == "GoCar XL") {
            $this->tarif = 6000;
        } else if ($jenisLayanan == "GoFood") {
            $this->tarif = 2000;
        } else {
            $this->tarif = 0;
        }
    }

    public function getTarif()
    {
        return $this->tarif;
    }

    public function getJenisLayanan()
    {
        return $this->jenisLayanan;
    }
}

class Voucher
{
    private $kodeVoucher;

    public function __construct($kodeVoucher)
    {
        $this->kodeVoucher = $kodeVoucher;
    }

    public function getDiskonPersen()
    {
        if ($this->kodeVoucher == "HEMAT10") return  0.10;
        if ($this->kodeVoucher == "HEMAT20") return 0.20;
        if ($this->kodeVoucher == "HEMAT30") return 0.30;
        else {
            return 0;
        }
    }

    public function hitungDiskon($subtotal)
    {
        return $subtotal * ($this->getDiskonPersen());
    }
}

abstract class Pembayaran
{
    abstract public function getMethod();

    abstract public function getBiayaAdmin();
}

class EWallet extends Pembayaran
{
    public function getMethod()
    {
        return "E-Wallet";
    }

    public function getBiayaAdmin()
    {
        return 1000;
    }
}

class TransferBank extends Pembayaran
{
    public function getMethod()
    {
        return "Transfer Bank";
    }

    public function getBiayaAdmin()
    {
        return 2500;
    }
}

class Cash extends Pembayaran
{
    public function getMethod()
    {
        return "Cash";
    }

    public function getBiayaAdmin()
    {
        return 0;
    }
}

class Transaksi
{
    public $pelanggan;
    public $layanan;
    public $voucher;
    public $pembayaran;
    public $jarakTempuh;

    private static $totalTransaksi = 0;

    public function __construct($pelanggan, $layanan, $pembayaran, $jarakTempuh, $voucher)
    {

        if ($jarakTempuh <= 0) {
            die ("<span class='error'>Jarak harus lebih dari 0!</span><br>");
        }

        $this->pelanggan = $pelanggan;
        $this->layanan = $layanan;
        $this->pembayaran = $pembayaran;
        $this->voucher = $voucher;
        $this->jarakTempuh = $jarakTempuh;

        self::$totalTransaksi++;
    }

    public function hitungSubtotal()
    {
        return $this->layanan->getTarif() * $this->jarakTempuh;
    }

    public function hitungDiskonMember()
    {
        if (
            $this->pelanggan->member &&
            $this->hitungSubtotal() > 50000
        ) {
            return $this->hitungSubtotal() * 0.05;
        } else {
            return 0;
        }
    }

    public function hitungDiskonVoucher()
    {
        if ($this->voucher == null) {
            return 0;
        } else {
            return $this->voucher->hitungDiskon(
                $this->hitungSubtotal()
            );
        }
    }

    public function hitungTotal()
    {
        $total =
            $this->hitungSubtotal()
            - $this->hitungDiskonMember()
            - $this->hitungDiskonVoucher()
            + $this->pembayaran->getBiayaAdmin();

        return $total;
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Ojek Online</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
        }

        body {
            background-color: #f3f4f6;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        section {
            display: flex;
            flex-direction: column;
            width: 100%;
            max-width: 420px;
            background-color: #ffffff;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
            gap: 16px;
        }

        header {
            font-size: 1.4rem;
            font-weight: 700;
            color: #10b981;
            text-align: center;
            margin-bottom: 10px;
        }

        label {
            font-size: 0.85rem;
            font-weight: 600;
            color: #4b5563;
            margin-bottom: -6px;
        }

        label span {
            font-size: 0.75rem;
            font-weight: 400;
            color: #9ca3af;
            display: block;
            margin-top: 2px;
        }

        section input,
        section select {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 0.95rem;
            color: #1f2937;
            outline: none;
            background-color: #f9fafb;
            transition: all 0.2s ease-in-out;
        }

        .custom-select option {
            font-weight: 600;
            color: #1f2937;
            font-style: normal;
        }

        .custom-select optgroup {
            color: #9ca3af;
            font-weight: 400;
            padding-left: 10px;
        }

        .btn-submit {
            background-color: #10b981;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            margin-top: 10px;
            width: 100%;
            transition: background-color 0.2s;
        }

        .btn-submit:hover {
            background-color: #059669;
        }

        .result-box {
            margin-top: 15px;
            padding: 15px;
            background-color: #f0fdf4;
            border-left: 4px solid #10b981;
            border-radius: 4px;
            font-size: 15px;
            line-height: 1.5;
            text-align: center;
        }

        .error {
            margin-top: 15px;
            padding: 15px;
            background-color: #ff00005f;
            border-left: 4px solid #ff0000;
            border-radius: 4px;
            font-size: 20px;
            line-height: 1.5;
            text-align: center;
            color: red;
            font-weight: 700;
        }
    </style>
</head>

<body>
    <section>
        <form method="post">
            <header>Selamat Datang di APK Ojek Online</header>

            <label for="nama">Nama Pengguna</label>
            <input id="nama" name="nama" type="text" placeholder="Masukkan nama Anda" >

            <label for="no-hp">Nomor HP <span>(Tidak perlu diawali angka "0")</span></label>
            <input id="no-hp" name="no-hp" type="number" placeholder="Contoh: 812345678" >

            <label for="jarak">Jarak Tempuh</label>
            <input id="jarak" name="jarak" type="number" placeholder="... KM" required>

            <label for="jenis-layanan">Jenis Layanan</label>
            <select name="jenis-layanan" id="jenis-layanan" class="custom-select">
                <optgroup label="Rp 2.500 / Km">
                    <option value="GoRide Regular">GoRide Regular</option>
                </optgroup>
                <optgroup label="Rp 3.000 / Km">
                    <option value="GoRide Prioritas">GoRide Prioritas</option>
                </optgroup>
                <optgroup label="Rp 4.500 / Km">
                    <option value="GoCar">GoCar</option>
                </optgroup>
                <optgroup label="Rp 6.000 / Km">
                    <option value="GoCar XL">GoCar XL</option>
                </optgroup>
                <optgroup label="Rp 2.000 / Km">
                    <option value="GoFood">GoFood</option>
                </optgroup>
            </select>

            <label for="voucher">Masukkan Kode Voucher</label>
            <select name="voucher" id="voucher" class="custom-select">
                <optgroup label="Diskon 10%">
                    <option value="HEMAT10">HEMAT10</option>
                </optgroup>
                <optgroup label="Diskon 20%">
                    <option value="HEMAT20">HEMAT20</option>
                </optgroup>
                <optgroup label="Diskon 30%">
                    <option value="HEMAT30">HEMAT30</option>
                </optgroup>
            </select>

            <label for="member">Apakah Kamu Member?</label>
            <select name="member" id="member">
                <option value="0">Bukan Member</option>
                <option value="1">Ya, Saya Member</option>
            </select>

            <label for="transaksi">Ingin Membayar Mengguanakan Metode Apa?</label>
            <select name="transaksi" id="transaksi">
                <option value="eWallet">eWallet</option>
                <option value="tf-bank">Transfer Bank</option>
                <option value="cash">Cash</option>
            </select>

            <button type="submit" name="pesan" class="btn-submit">Pesan Sekarang</button>
        </form>

        <?php

        if (isset($_POST['pesan'])) {

            $nama = $_POST['nama'];
            $noHp = $_POST['no-hp'];
            $jarak = $_POST['jarak'];
            $layanan = $_POST['jenis-layanan'];
            $voucher = $_POST['voucher'];
            $metodeBayar = $_POST['transaksi'];
            $memberStatus = $_POST['member'];

            $poin = 0;

            $pelanggan = new Pelanggan($nama, $noHp, $memberStatus, $poin);

            $layanan1 = new Layanan($layanan);

            if (!empty($voucher)) {
                $voucher1 = new Voucher($voucher);
            }

            if ($metodeBayar == "eWallet") {
                $pembayaran = new EWallet();
            } elseif ($metodeBayar == "tf-bank") {
                $pembayaran = new TransferBank();
            } else {
                $pembayaran = new Cash();
            }

            $transaksi = new Transaksi($pelanggan, $layanan1, $pembayaran, $jarak, $voucher1);

            $totalBayar = $transaksi->hitungTotal();

            $pelanggan->tambahPoin($totalBayar);

            echo "<div class='result-box'>";
            echo "<h3>Hasil Transaksi</h3><hr style='margin: 8px 0; border: 0; border-top: 1px dashed #10b981;'>";
            echo "Nama: " . $pelanggan->getNama() . "<br>";
            echo "Nomor Hp: " . $pelanggan->noHp . "<br>";
            echo "Status: " . $pelanggan->getStatus() . "<br>";
            echo "Layanan: " . $layanan1->getJenisLayanan() . "<br>";
            echo "Jarak : " . $jarak . " KM<br>";
            echo "Metode Pembayaran: " . $pembayaran->getMethod() . "<br>";
            echo "Subtotal: Rp " . number_format($transaksi->hitungSubtotal(), 0, ',', '.') . "<br>";
            echo "Diskon Member: Rp " . number_format($transaksi->hitungDiskonMember(), 0, ',', '.') . "<br>";
            echo "Diskon Voucher: Rp " . number_format($transaksi->hitungDiskonVoucher(), 0, ',', '.') . "<br>";
            echo "Biaya Admin: Rp " . number_format($pembayaran->getBiayaAdmin(), 0, ',', '.') . "<br>";
            echo "<b>Total Bayar: Rp " . number_format($totalBayar, 0, ',', '.') . "</b><br>";
            echo "Poin Sekarang: " . $pelanggan->getPoin() . " Poin";
            echo "</div>";
        }

        ?>
    </section>
</body>

</html>