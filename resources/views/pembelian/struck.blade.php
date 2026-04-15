<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk Pembelian</title>

    <style>
        body {
            font-family: monospace;
            background: #f5f5f5;
        }

        .struk {
            width: 300px;
            margin: 20px auto;
            background: #fff;
            padding: 15px;
            border: 1px solid #ddd;
        }

        .text-center {
            text-align: center;
        }

        .line {
            border-top: 1px dashed #000;
            margin: 10px 0;
        }

        table {
            width: 100%;
            font-size: 14px;
        }

        td {
            padding: 3px 0;
        }

        .right {
            text-align: right;
        }

        .total {
            font-weight: bold;
            font-size: 16px;
        }

        .btn-print {
            display: block;
            width: 300px;
            margin: 10px auto;
        }

        .btn-back {
            display: block;
            width: 300px;
            margin: 10px auto;
        }

    </style>
</head>
<body>

<div class="struk">

    <!-- Header -->
    <div class="text-center">
        <h3>IndoApril</h3>
        <small>Jl. Contoh No.123</small><br>
        <small>Telp: 08123456789</small>
    </div>

    <div class="line"></div>

    <!-- Info -->
    <table>
        <tr>
            <td>Tanggal</td>
            <td class="right">30/03/2026</td>
        </tr>
        <tr>
            <td>Kasir</td>
            <td class="right">Admin</td>
        </tr>
        <tr>
            <td>Pelanggan</td>
            <td class="right">NON-MEMBER</td>
        </tr>
    </table>

    <div class="line"></div>

    <!-- Produk -->
    <table>
        <tr>
            <td>Es Krim Walls</td>
            <td class="right">6.700</td>
        </tr>
        <tr>
            <td>1 x 6.700</td>
            <td></td>
        </tr>

        <tr>
            <td>Kuaci</td>
            <td class="right">6.600</td>
        </tr>
        <tr>
            <td>2 x 3.300</td>
            <td></td>
        </tr>
    </table>

    <div class="line"></div>

    <!-- Total -->
    <table>
        <tr class="total">
            <td>Total</td>
            <td class="right">Rp. 13.300</td>
        </tr>
    </table>

    <div class="line"></div>

    <!-- Footer -->
    <div class="text-center">
        <small>Terima kasih 🙏</small><br>
        <small>Barang yang sudah dibeli tidak dapat dikembalikan</small>
    </div>

</div>

<!-- Print Button -->
<button class="btn-print">
    🖨 Print Struk
</button>

<button class="btn-back">
    Kembali
</button>

</body>
</html>