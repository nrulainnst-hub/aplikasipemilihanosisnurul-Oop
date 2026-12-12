<?php
declare(strict_types=1);
$pageTitle =$pageTitle ?? 'E-Voting OSIS Nurul';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= escape((string) $pageTitle) ?> · E-Voting OSIS Nurul</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <?php if (is_file(dirname(__DIR__, 2) . '/assets/css/alt/adminlte.min.css')): ?>
        <link rel="stylesheet" href="<?= escape(base_url('assets/css/alt/adminlte.min.css')) ?>">
    <?php endif; ?>
    <style>
        :root {
            --osis-navy: #102b50;
            --osis-blue: #2563eb;
            --osis-blue-dark: #174bbd;
            --osis-cyan: #55c5e5;
            --osis-bg: #f3f7fd;
            --osis-card: #ffffff;
            --osis-border: #e2ebf6;
            --osis-muted: #64748b;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            background: var(--osis-bg);
            color: var(--osis-navy);
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            line-height: 1.6;
        }
        a { color: inherit; text-decoration: none; }
        .osis-alert {
            max-width: 1120px;
            margin: 18px auto 0;
            padding: 13px 18px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .osis-alert-success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #86efac;
        }
        .osis-alert-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fca5a5;
        }
    </style>
</head>
<body>
