<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<div style="margin-top: 2rem;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
        <h2>Analytics & Reports</h2>
        <select class="form-control" style="width: auto; padding: 0.5rem 1rem;">
            <option>Last 30 Days</option>
            <option>This Year</option>
            <option>All Time</option>
        </select>
    </div>

    <div class="stats-grid">
        <div class="glass-card stat-card" style="grid-column: span 2;">
            <h3>Spending Trends</h3>
            <div class="chart-container">
                <canvas id="spendingChart"></canvas>
            </div>
        </div>

        <div class="glass-card stat-card">
            <h3>Income vs Expenses</h3>
            <div class="chart-container">
                <canvas id="incomeVsExpenseChart"></canvas>
            </div>
        </div>
    </div>
    
    <div class="glass-card" style="margin-top: 2rem;">
        <h3>Monthly Report Summary</h3>
        <p style="color: var(--text-muted); margin-top: 1rem;">Your spending is down by 4% compared to last month. Top spending category: Electronics.</p>
        <button class="btn-primary" style="margin-top: 1.5rem; width: auto; padding: 0.8rem 2rem;">Download Full Report (PDF)</button>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    // We get the computed styles for responsive / theme-adaptive charts
    const cs = getComputedStyle(document.body);
    const accentOrange = cs.getPropertyValue('--accent-orange').trim() || '#c8781a';
    const accentGold = cs.getPropertyValue('--accent-gold').trim() || '#e8a840';
    const textMuted = cs.getPropertyValue('--text-muted').trim() || '#ffffff88';

    // Spending Chart
    const ctx1 = document.getElementById('spendingChart').getContext('2d');
    new Chart(ctx1, {
        type: 'line',
        data: {
            labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
            datasets: [{
                label: 'Expenses ($)',
                data: [1200, 1900, 800, 2100],
                borderColor: accentOrange,
                backgroundColor: 'rgba(200, 120, 26, 0.2)',
                borderWidth: 2,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { labels: { color: textMuted } }
            },
            scales: {
                y: { ticks: { color: textMuted }, grid: { color: 'rgba(255,255,255,0.05)' } },
                x: { ticks: { color: textMuted }, grid: { color: 'rgba(255,255,255,0.05)' } }
            }
        }
    });

    // Income vs Expense Chart
    const ctx2 = document.getElementById('incomeVsExpenseChart').getContext('2d');
    new Chart(ctx2, {
        type: 'doughnut',
        data: {
            labels: ['Income', 'Expenses'],
            datasets: [{
                data: [6400, 4200],
                backgroundColor: [
                    '#34d399',
                    accentOrange
                ],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { labels: { color: textMuted } }
            }
        }
    });
});
</script>

<?php include 'includes/footer.php'; ?>
