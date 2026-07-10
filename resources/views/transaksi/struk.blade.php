<!DOCTYPE html>
<html>
<head>

    <title>Struk Transaksi</title>

    <style>

        body{

            font-family: Arial;

            width:300px;

            margin:auto;

        }

        hr{

            border:1px dashed black;

        }

    </style>

</head>

<body>

<h3 align="center">

TOKO KUE MANIS

</h3>

<hr>

<p>

Kode :
{{ $transaction->kode_transaksi }}

</p>

<p>

Tanggal :
{{ $transaction->tanggal }}

</p>

<p>

Pembayaran :
{{ $transaction->metode_pembayaran }}

</p>

<hr>

<h4>

Total :

Rp {{ number_format($transaction->total_harga,0,',','.') }}

</h4>

<hr>

<p align="center">

Terima Kasih 😊

</p>

<script>

window.print();

</script>

</body>
</html>