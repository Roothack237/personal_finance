<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<div style="margin-top: 2rem;">
    <h2 style="margin-bottom: 1.5rem;">Overview</h2>
    
    <div class="stats-grid">
        <div class="glass-card stat-card">
            <h3>Total Income</h3>
            <div class="amount">$24,500.00</div>
            <p style="color: var(--success); font-size: 0.85rem; margin-top: 0.5rem;">↑ 12% from last month</p>
        </div>
        <div class="glass-card stat-card">
            <h3>Total Expenses</h3>
            <div class="amount">$18,230.50</div>
            <p style="color: var(--danger); font-size: 0.85rem; margin-top: 0.5rem;">↑ 5% from last month</p>
        </div>
        <div class="glass-card stat-card">
            <h3>Current Balance</h3>
            <div class="amount" style="background: linear-gradient(135deg, var(--text-main), var(--text-muted)); -webkit-background-clip: text;">$12,450.75</div>
            <p style="color: var(--success); font-size: 0.85rem; margin-top: 0.5rem;">Healthy</p>
        </div>
    </div>

    <div class="glass-card">
        <h3 style="margin-bottom: 1.5rem;">Recent Transactions</h3>
        <ul class="transaction-list">
            <li class="transaction-item">
                <div class="tx-info">
                    <h4>Apple Store</h4>
                    <span class="tx-date">Oct 24, 2026 - Electronics</span>
                </div>
                <div class="tx-amount negative">-$1,299.00</div>
            </li>
            <li class="transaction-item">
                <div class="tx-info">
                    <h4>TechCorp Salary</h4>
                    <span class="tx-date">Oct 22, 2026 - Income</span>
                </div>
                <div class="tx-amount positive">+$6,400.00</div>
            </li>
            <li class="transaction-item">
                <div class="tx-info">
                    <h4>Whole Foods Market</h4>
                    <span class="tx-date">Oct 20, 2026 - Groceries</span>
                </div>
                <div class="tx-amount negative">-$145.20</div>
            </li>
            <li class="transaction-item">
                <div class="tx-info">
                    <h4>Netflix Subscription</h4>
                    <span class="tx-date">Oct 19, 2026 - Entertainment</span>
                </div>
                <div class="tx-amount negative">-$15.99</div>
            </li>
            <li class="transaction-item">
                <div class="tx-info">
                    <h4>Freelance Client</h4>
                    <span class="tx-date">Oct 15, 2026 - Income</span>
                </div>
                <div class="tx-amount positive">+$850.00</div>
            </li>
        </ul>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
