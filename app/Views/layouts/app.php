<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'AETHER Enterprise') ?></title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --aether-primary: #0ea5e9;
            --aether-dark: #0f172a;
            --aether-border: #1e293b;
        }
        body {
            font-family: 'Inter', sans-serif;
            background-color: #020617;
            color: #f1f5f9;
        }
        .navbar {
            background-color: var(--aether-dark);
            border-bottom: 1px solid var(--aether-border);
        }
        .card {
            background-color: var(--aether-dark);
            border: 1px solid var(--aether-border);
            color: #f1f5f9;
        }
        .btn-primary {
            background-color: var(--aether-primary);
            border: none;
        }
        .btn-primary:hover {
            background-color: #0284c7;
        }
        .table {
            color: #f1f5f9;
        }
        .table thead th {
            border-bottom: 2px solid var(--aether-border);
            color: #94a3b8;
        }
        .table td {
            border-bottom: 1px solid var(--aether-border);
            vertical-align: middle;
        }
        .stats-card {
            border-left: 4px solid var(--aether-primary);
        }
        .badge-enterprise {
            background: linear-gradient(135deg, #0ea5e9 0%, #2563eb 100%);
            padding: 0.5em 1em;
            border-radius: 6px;
            font-weight: 600;
        }
        .performance-tag {
            color: #10b981;
            font-family: monospace;
            font-size: 0.85rem;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark mb-4">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="/">
                <span class="badge-enterprise me-2">AETHER</span>
                <span class="fw-bold tracking-tight">Enterprise Demo</span>
            </a>
            <?php $stats = \App\Services\Telemetry::getStats(); ?>
            <div class="ms-auto d-flex align-items-center d-none d-md-flex">
                <div class="me-4">
                    <span class="text-secondary small uppercase fw-bold d-block" style="font-size: 0.65rem;">REQUEST_TIME</span>
                    <span class="performance-tag"><?= $stats['request_time_ms'] ?>ms</span>
                </div>
                <div class="me-4">
                    <span class="text-secondary small uppercase fw-bold d-block" style="font-size: 0.65rem;">MEMORY_PEAK</span>
                    <span class="performance-tag text-info"><?= $stats['memory_peak_mb'] ?>MB</span>
                </div>
                <div class="me-4">
                    <span class="text-secondary small uppercase fw-bold d-block" style="font-size: 0.65rem;">QUERIES</span>
                    <span class="performance-tag text-warning"><?= $stats['query_count'] ?></span>
                </div>
                <div>
                    <span class="text-secondary small uppercase fw-bold d-block" style="font-size: 0.65rem;">BOOT_STATUS</span>
                    <span class="performance-tag" style="color: #10b981;">RESIDENT</span>
                </div>
            </div>
        </div>
    </nav>

    <div class="container">
        <?php if (isset($message) || isset($_GET['message'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= htmlspecialchars($message ?? $_GET['message']) ?>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?= $content ?? '' ?>

        <!-- Telemetry Details -->
        <div class="mt-5 p-4 rounded bg-dark border border-secondary shadow-lg">
            <h6 class="text-secondary small uppercase fw-bold mb-3 d-flex align-items-center">
                <span class="dot bg-success me-2" style="width: 8px; height: 8px; border-radius: 50%; display: inline-block;"></span>
                Live Performance Telemetry
            </h6>
            <div class="row g-4">
                <div class="col-md-3">
                    <div class="small text-secondary mb-1">Framework Overhead</div>
                    <div class="fw-bold fs-5"><?= round($stats['request_time_ms'] - $stats['query_time_ms'], 3) ?>ms</div>
                </div>
                <div class="col-md-3">
                    <div class="small text-secondary mb-1">Database Latency</div>
                    <div class="fw-bold fs-5"><?= $stats['query_time_ms'] ?>ms</div>
                </div>
                <div class="col-md-3">
                    <div class="small text-secondary mb-1">Heap Usage</div>
                    <div class="fw-bold fs-5"><?= $stats['memory_mb'] ?>MB</div>
                </div>
                <div class="col-md-3">
                    <div class="small text-secondary mb-1">System Context</div>
                    <div class="fw-bold fs-5"><?= $stats['os'] ?> / PHP <?= $stats['php_version'] ?></div>
                </div>
            </div>
            
            <?php $logs = \App\Services\Telemetry::getLogs(); if (count($logs) > 0): ?>
                <div class="mt-4 pt-3 border-top border-secondary">
                    <div class="small text-secondary mb-2">Query Trace</div>
                    <?php foreach ($logs as $log): ?>
                        <div class="d-flex justify-content-between font-monospace small mb-1 p-2 bg-black rounded">
                            <span class="text-info"><?= htmlspecialchars($log['sql']) ?></span>
                            <span class="text-warning"><?= round($log['duration'], 3) ?>ms</span>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <footer class="container mt-5 py-4 border-top border-secondary text-center text-secondary">
        <p>AETHER Framework v1.0.0 - Optimized for Resident Memory Execution</p>
    </footer>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
