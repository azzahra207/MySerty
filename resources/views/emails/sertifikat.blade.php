<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Kirim Sertifikat via Email</title>
</head>
<body style="font-family: Arial, sans-serif; color: #1e2a3e; line-height: 1.6;">
    <p>Halo <strong>{{ $namaPenerima }}</strong>,</p>
    <p>Berikut kami lampirkan sertifikat untuk <strong>{{ $judulSertifikat }}</strong> dengan nomor sertifikat <strong>{{ $nomorSertifikat }}</strong>.</p>
    <p>Terima kasih atas partisipasi Anda.</p>
    <br>
    <p style="font-size: 12px; color: #64748b;">Email ini dikirim secara otomatis. Mohon tidak membalas email ini.</p>
</body>
</html>