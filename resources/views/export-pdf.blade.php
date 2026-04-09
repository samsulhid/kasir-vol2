<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Invoice</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            margin: 30px;
            color: #111;
        }

        /* HEADER */
        .header {
            margin-bottom: 20px;
        }

        .header h2 {
            margin: 0;
            font-size: 20px;
        }

        .header small {
            color: #666;
        }

        /* INFO */
        .info {
            margin-bottom: 15px;
            line-height: 1.6;
        }

        /* TABLE */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }

        th, td {
            padding: 8px;
        }

        th {
            background-color: #f5f5f5;
            border-bottom: 2px solid #ddd;
            text-align: left;
            font-size: 12px;
        }

        td {
            border-bottom: 1px solid #eee;
        }

        /* ALIGN */
        .text-right {
            text-align: right;
        }

        /* SUMMARY */
        .summary td {
            padding: 6px 8px;
        }

        .summary tr:last-child td {
            border-top: 2px solid #000;
        }

        .total-row {
            font-weight: bold;
        }

        /* FOOTER */
        .footer {
            margin-top: 20px;
            font-size: 11px;
            color: #666;
            text-align: center;
        }

        .thanks {
            margin-top: 25px;
            text-align: center;
            font-weight: bold;
            font-size: 13px;
        }
    </style>
</head>

<body>

    {{-- ================= HEADER ================= --}}
    <div class="header">
        <h2>Smart Cashier</h2>
        <small>Invoice Penjualan</small>
    </div>

    {{-- ================= INFO ================= --}}
    <div class="info">
        <p><strong>Member Status:</strong> Member</p>
        <p><strong>No. HP:</strong> 08123456789</p>
        <p><strong>Bergabung:</strong> 11 April 2023</p>
        <p><strong>Poin Member:</strong> 200</p>
    </div>

    {{-- ================= TABLE PRODUK ================= --}}
    <table>
        <thead>
            <tr>
                <th>Produk</th>
                <th class="text-right">Qty</th>
                <th class="text-right">Harga</th>
                <th class="text-right">Subtotal</th>
            </tr>
        </thead>

        <tbody>
            <tr>
                <td>Produk A</td>
                <td class="text-right">2</td>
                <td class="text-right">Rp 10.000</td>
                <td class="text-right">Rp 20.000</td>
            </tr>
            <tr>
                <td>Produk B</td>
                <td class="text-right">1</td>
                <td class="text-right">Rp 15.000</td>
                <td class="text-right">Rp 15.000</td>
            </tr>
        </tbody>
    </table>

    {{-- ================= SUMMARY ================= --}}
    <table class="summary">
        <tr>
            <td>Poin Digunakan</td>
            <td class="text-right">500</td>
        </tr>
        <tr class="total-row">
            <td>Total Harga</td>
            <td class="text-right">Rp 35.000</td>
        </tr>
        <tr>
            <td>Harga Setelah Poin</td>
            <td class="text-right">Rp 34.500</td>
        </tr>
        <tr>
            <td>Jumlah Bayar</td>
            <td class="text-right">Rp 35.000</td>
        </tr>
        <tr>
            <td>Kembalian</td>
            <td class="text-right">Rp 500</td>
        </tr>
    </table>

    {{-- ================= FOOTER ================= --}}
    <div class="footer">
        2025-04-11 10:20:00 | Petugas: Rivaldo
    </div>

    <div class="thanks">
        Terima kasih atas pembelian Anda 🙏
    </div>

</body>
</html>