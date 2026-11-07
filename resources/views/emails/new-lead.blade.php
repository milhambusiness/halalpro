<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Lead Konsultasi Baru — PT. Halal Pro Indonesia</title>
</head>
<body>
    <h2>Lead Konsultasi Baru Masuk</h2>
    <p>Berikut rincian permintaan penawaran/konsultasi dari halaman landing PT. Halal Pro Indonesia:</p>
    <table cellpadding="6" cellspacing="0" border="1">
        <tr>
            <th align="left">Nama</th>
            <td>{{ $lead->name }}</td>
        </tr>
        <tr>
            <th align="left">Nama Usaha</th>
            <td>{{ $lead->business_name ?: '-' }}</td>
        </tr>
        <tr>
            <th align="left">Nomor WhatsApp</th>
            <td><a href="https://wa.me/{{ $lead->whatsapp }}">{{ $lead->whatsapp }}</a></td>
        </tr>
        <tr>
            <th align="left">Jenis Produk</th>
            <td>{{ $lead->product_type }}</td>
        </tr>
        <tr>
            <th align="left">Jalur Diminati</th>
            <td>{{ $lead->scheme_interest }}</td>
        </tr>
        <tr>
            <th align="left">Catatan</th>
            <td>{{ $lead->message ?: '-' }}</td>
        </tr>
        <tr>
            <th align="left">UTM Source / Medium / Campaign</th>
            <td>{{ $lead->utm_source ?: '-' }} / {{ $lead->utm_medium ?: '-' }} / {{ $lead->utm_campaign ?: '-' }}</td>
        </tr>
        <tr>
            <th align="left">Waktu Masuk</th>
            <td>{{ $lead->created_at?->format('d M Y H:i:s') }} WIB</td>
        </tr>
    </table>
</body>
</html>
