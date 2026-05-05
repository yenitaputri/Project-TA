<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Reminder Kontrak</title>
</head>
<body style="font-family: Arial, sans-serif; color: #333;">
    <h2>Reminder Kontrak Pelanggan</h2>

    <p>Berikut adalah informasi kontrak pelanggan yang perlu ditindaklanjuti:</p>

    <table cellpadding="6" cellspacing="0" border="1" style="border-collapse: collapse;">
        <tr>
            <td><strong>Nama Pelanggan</strong></td>
            <td>{{ $customer->nama_pelanggan }}</td>
        </tr>
        <tr>
            <td><strong>No Kontrak</strong></td>
            <td>{{ $customer->no_kontrak }}</td>
        </tr>
        <tr>
            <td><strong>Sisa Waktu</strong></td>
            <td>{{ $customer->sisa_hari }} hari</td>
        </tr>
    </table>

    <p style="margin-top: 16px;">
        Mohon segera dilakukan tindak lanjut terhadap kontrak tersebut.
    </p>

    <p>Terima kasih.</p>
</body>
</html>