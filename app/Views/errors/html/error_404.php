<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>404 Halaman Tidak Ditemukan &mdash; FreshWash Laundry</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Nunito', sans-serif;
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .error-card {
            max-width: 520px;
            width: 100%;
            background: #ffffff;
            border-radius: 24px;
            border: 2px solid #bae6fd;
            box-shadow: 0 18px 40px rgba(2, 132, 199, 0.14);
            padding: 40px 32px;
            text-align: center;
        }
        .error-icon {
            font-size: 4rem;
            margin-bottom: 12px;
        }
    </style>
</head>
<body>
    <div class="error-card">
        <div class="error-icon">🫧</div>
        <h1 class="font-weight-bold text-primary mb-2" style="font-size: 3.5rem;">404</h1>
        <h4 class="font-weight-bold text-dark mb-3">Halaman Tidak Ditemukan</h4>
        <p class="text-muted mb-4">
            <?php if (ENVIRONMENT !== 'production') : ?>
                <?= nl2br(esc($message ?? '')) ?>
            <?php else : ?>
                Maaf, halaman atau dokumen yang Anda cari tidak tersedia atau telah dipindahkan.
            <?php endif; ?>
        </p>
        <a href="<?= function_exists('base_url') ? base_url('dashboard') : '/' ?>" class="btn btn-primary font-weight-bold px-4 py-2 shadow-sm" style="border-radius: 12px; background: #0284c7; border: none;">
            &larr; Kembali ke Dashboard FreshWash
        </a>
    </div>
</body>
</html>
