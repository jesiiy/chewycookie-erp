<?= $this->include('templates/header') ?>

<style>
    :root {
        --forest-green: #2d4a2d;
        --moss-green:   #878e23;
        --earth-brown:  #8b4513;
        --choco:        #3B1F0E;
        --choco-mid:    #6B3A22;
        --matcha:       #6B8F2E;
        --matcha-mid:   #8FB347;
        --matcha-glow:  #C8E07A;
        --cream:        #FDF6EC;
        --cream-warm:   #F5E6C8;
    }

    /* ── Stats cards ── */
    .stats-card {
        border: 2.5px solid var(--choco) !important;
        border-radius: 20px !important;
        transition: transform 0.3s cubic-bezier(0.34,1.56,0.64,1), box-shadow 0.3s ease;
        background: #ffffff !important;
        box-shadow: 0 5px 0 var(--choco-mid) !important;
        position: relative;
        overflow: hidden;
        animation: cardPop 0.5s cubic-bezier(0.34,1.56,0.64,1) both;
    }

    .stats-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--choco), var(--matcha), var(--choco));
        background-size: 200% 100%;
        animation: shimmer 3s linear infinite;
    }

    @keyframes shimmer {
        0%   { background-position: -200% 0; }
        100% { background-position:  200% 0; }
    }

    .stats-card:nth-child(1) { animation-delay: 0.05s; }
    .stats-card:nth-child(2) { animation-delay: 0.15s; }
    .stats-card:nth-child(3) { animation-delay: 0.25s; }
    .stats-card:nth-child(4) { animation-delay: 0.35s; }

    .stats-card:hover {
        transform: translateY(-8px) scale(1.02);
        box-shadow: 0 12px 0 var(--choco-mid), 0 20px 30px rgba(59,31,14,.2) !important;
    }

    @keyframes cardPop {
        from { opacity: 0; transform: scale(0.9) translateY(18px); }
        to   { opacity: 1; transform: scale(1) translateY(0); }
    }

    /* ── Main cards (transactions, activity) ── */
    .main-card {
        border: 2.5px solid var(--choco) !important;
        border-radius: 20px !important;
        overflow: hidden;
        box-shadow: 0 5px 0 var(--choco-mid), 0 10px 24px rgba(59,31,14,.1) !important;
        transition: transform 0.25s cubic-bezier(0.34,1.56,0.64,1), box-shadow 0.25s;
        animation: cardPop 0.5s cubic-bezier(0.34,1.56,0.64,1) both 0.2s;
    }

    .main-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 0 var(--choco-mid), 0 18px 36px rgba(59,31,14,.18) !important;
    }

    /* ── Card header ── */
    .card-header {
        border-radius: 18px 18px 0 0 !important;
        background: var(--moss-green) !important;
        border: none !important;
        border-bottom: 2px solid var(--choco) !important;
    }

    /* ── WELCOME BANNER — fix override ── */
    .welcome-banner {
        background: var(--moss-green) !important;
        border: 2.5px solid var(--choco) !important;
        border-radius: 24px !important;
        box-shadow: 0 6px 0 var(--choco-mid), 0 16px 36px rgba(59,31,14,.18) !important;
        animation: cardPop 0.55s cubic-bezier(0.34,1.56,0.64,1) both;
        position: relative;
        overflow: hidden;
    }

    /* kawaii polka shimmer inside banner */
    .welcome-banner::after {
        content: '';
        position: absolute;
        inset: 0;
        background-image: radial-gradient(circle, rgba(255,255,255,.12) 2px, transparent 2px);
        background-size: 28px 28px;
        pointer-events: none;
    }

    /* bounce-in for welcome text */
    .welcome-banner h1 {
        animation: bounceIn 0.7s cubic-bezier(0.34,1.56,0.64,1) both 0.15s;
    }
    .welcome-banner p {
        animation: bounceIn 0.7s cubic-bezier(0.34,1.56,0.64,1) both 0.25s;
    }
    .welcome-banner .d-flex {
        animation: bounceIn 0.7s cubic-bezier(0.34,1.56,0.64,1) both 0.35s;
    }
    .welcome-banner .btn-group {
        animation: bounceIn 0.7s cubic-bezier(0.34,1.56,0.64,1) both 0.3s;
    }

    @keyframes bounceIn {
        from { opacity: 0; transform: translateY(20px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    /* ── Buttons ── */
    .btn-rounded {
        border-radius: 50px !important;
        font-weight: 700;
        transition: all 0.2s cubic-bezier(0.34,1.56,0.64,1);
    }
    .btn-rounded:hover {
        transform: translateY(-2px) scale(1.04);
    }

    /* ── Badges ── */
    .badge-cute {
        border-radius: 8px;
        padding: 5px 12px;
        font-weight: 600;
    }

    /* ── Activity dot ── */
    .activity-dot {
        width: 10px;
        height: 10px;
        min-width: 10px;
        background: var(--moss-green);
        border-radius: 50%;
        display: inline-block;
        margin-right: 10px;
        margin-top: 6px;
        box-shadow: 0 0 0 3px rgba(135,142,35,.2);
    }

    /* ── Table ── */
    .table thead th {
        border-top: none;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 1px;
        color: #fffaee;
        background: var(--choco) !important;
        font-weight: 800;
    }
    .table tbody tr {
        transition: background 0.2s, transform 0.15s;
    }
    .table tbody tr:hover {
        background: var(--cream-warm) !important;
        transform: scale(1.003);
    }

    /* ── Activity feed hover ── */
    .activity-feed .d-flex {
        border-radius: 12px;
        padding: 6px 8px;
        transition: background 0.2s, transform 0.2s cubic-bezier(0.34,1.56,0.64,1);
    }
    .activity-feed .d-flex:hover {
        background: var(--cream-warm);
        transform: translateX(6px);
    }

    /* ── Scrollbar ── */
    ::-webkit-scrollbar { width: 6px; }
    ::-webkit-scrollbar-track { background: var(--cream-warm); border-radius: 6px; }
    ::-webkit-scrollbar-thumb { background: var(--choco-mid); border-radius: 6px; }
</style>

<div class="row mb-4">
    <div class="col-12">
        <!-- welcome-banner class added to fix background override -->
        <div class="card border-0 shadow-sm main-card welcome-banner">
            <div class="card-body p-5">
                <div class="row align-items-center">
                    <div class="col-md-7">
                        <h1 class="text-white mb-2" style="font-weight: 800; font-size: 2.8rem;">Welcome To <?= \App\Helpers\SettingsHelper::getCompanyName() ?></h1>
                        <p class="text-white-50 mb-4">Here's what's happening with your business today.</p>
                        <div class="d-flex flex-wrap gap-3">
                            <div class="bg-white bg-opacity-25 backdrop-blur rounded-4 px-4 py-2 text-white">
                                <small class="d-block text-white-50">Status</small>
                                <span class="fw-bold">● Online</span>
                            </div>
                            <div class="bg-white bg-opacity-25 backdrop-blur rounded-4 px-4 py-2 text-white">
                                <small class="d-block text-white-50">Last Update</small>
                                <span class="fw-bold"><?= date('H:i') ?></span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-5 text-md-end mt-4 mt-md-0">
                        <div class="btn-group shadow-sm rounded-5 overflow-hidden">
                            <button class="btn btn-light px-4 py-2">Daily</button>
                            <button class="btn btn-light active px-4 py-2">Monthly</button>
                            <button class="btn btn-light px-4 py-2">Yearly</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <?php
    $stats = [
        ['title' => 'Total Balance',    'val' => 'Rp ' . number_format($total_balance,    0, ',', '.'), 'icon' => 'fa-wallet',     'color' => '#4e73df', 'text' => 'primary'],
        ['title' => 'Monthly Income',   'val' => 'Rp ' . number_format($monthly_income,   0, ',', '.'), 'icon' => 'fa-arrow-up',   'color' => '#1cc88a', 'text' => 'success'],
        ['title' => 'Monthly Expense',  'val' => 'Rp ' . number_format($monthly_expense,  0, ',', '.'), 'icon' => 'fa-arrow-down', 'color' => '#36b9cc', 'text' => 'info'],
        ['title' => 'Active Products',  'val' => $total_products,                                        'icon' => 'fa-box',        'color' => '#f6c23e', 'text' => 'warning'],
    ];

    foreach ($stats as $stat): ?>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stats-card shadow-sm h-100 py-3">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-<?= $stat['text'] ?> text-uppercase mb-1" style="letter-spacing: 0.5px;">
                            <?= $stat['title'] ?>
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-dark">
                            <?= $stat['val'] ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <div class="icon-circle bg-light p-3 rounded-circle">
                            <i class="fas <?= $stat['icon'] ?> fa-lg text-<?= $stat['text'] ?>"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<div class="row">
    <div class="col-xl-8 col-lg-7 mb-4">
        <div class="card main-card shadow-sm">
            <div class="card-header py-3 d-flex align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-white"><i class="fas fa-exchange-alt me-2"></i> Recent Transactions</h6>
                <a href="<?= site_url('/transaction') ?>" class="btn btn-sm btn-light btn-rounded px-3">
                    View All
                </a>
            </div>
            <div class="card-body">
                <?php if (empty($recent_transactions)): ?>
                    <div class="text-center py-5">
                        <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" style="width: 80px; opacity: 0.5;" alt="empty">
                        <p class="text-muted mt-3">No transactions found yet.</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>Ref ID</th>
                                    <th>Account</th>
                                    <th>Type</th>
                                    <th>Amount</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recent_transactions as $transaction): ?>
                                    <tr>
                                        <td class="text-muted small">#<?= esc($transaction['transaction_number']) ?></td>
                                        <td class="fw-bold"><?= esc($transaction['account_name']) ?></td>
                                        <td>
                                            <span class="badge badge-cute bg-<?= $transaction['transaction_type'] == 'income' ? 'success' : 'danger' ?> bg-opacity-10 text-<?= $transaction['transaction_type'] == 'income' ? 'success' : 'danger' ?>">
                                                <?= ucfirst($transaction['transaction_type']) ?>
                                            </span>
                                        </td>
                                        <td class="fw-bold" style="color: var(--forest-green);">
                                            <?= 'Rp ' . number_format($transaction['amount'], 0, ',', '.') ?>
                                        </td>
                                        <td class="text-muted small"><?= date('d M Y', strtotime($transaction['transaction_date'])) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-xl-4 col-lg-5">
        <div class="card main-card shadow-sm mb-4">
            <div class="card-header py-3 d-flex align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-white"><i class="fas fa-stream me-2"></i> Activity Log</h6>
                <a href="<?= site_url('/logs') ?>" class="btn btn-sm btn-light btn-rounded px-3">History</a>
            </div>
            <div class="card-body" style="max-height: 400px; overflow-y: auto;">
                <?php if (empty($recent_activities)): ?>
                    <p class="text-center text-muted">Quiet for now...</p>
                <?php else: ?>
                    <div class="activity-feed">
                        <?php foreach ($recent_activities as $activity): ?>
                            <div class="d-flex mb-3 pb-3 border-bottom border-light">
                                <div class="activity-dot mt-2"></div>
                                <div>
                                    <div class="small text-muted"><?= date('H:i • d M', strtotime($activity['created_at'])) ?></div>
                                    <div class="fw-bold" style="font-size: 0.9rem;"><?= esc($activity['full_name'] ?? 'System') ?></div>
                                    <div class="small text-secondary">
                                        <?= ucfirst($activity['action']) ?> in <?= ucfirst($activity['module']) ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="card main-card shadow-sm border-0">
            <div class="card-body p-4" style="background-color: #fefdfb;">
                <div class="d-flex align-items-center mb-3">
                    <div class="flex-grow-1">
                        <small class="text-uppercase text-muted fw-bold" style="font-size: 0.7rem;">Team Members</small>
                        <h4 class="mb-0 fw-bold" style="color: var(--forest-green);"><?= $total_employees ?></h4>
                    </div>
                    <div class="bg-info bg-opacity-10 p-3 rounded-4">
                        <i class="fas fa-users text-info"></i>
                    </div>
                </div>
                <hr class="my-3 opacity-50">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <small class="text-uppercase text-muted fw-bold" style="font-size: 0.7rem;">Active Promotions</small>
                        <h4 class="mb-0 fw-bold" style="color: var(--earth-brown);"><?= $active_promotions ?></h4>
                    </div>
                    <div class="bg-warning bg-opacity-10 p-3 rounded-4">
                        <i class="fas fa-tags text-warning"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->include('templates/footer') ?>