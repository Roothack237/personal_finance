<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<div style="margin-top: 2rem;">
    <h2 style="margin-bottom: 1.5rem;">Settings</h2>

    <div class="settings-grid">
        <!-- Settings Sidebar navigation -->
        <div class="glass-card" style="padding: 1.5rem;">
            <div class="settings-nav">
                <div class="settings-nav-item active" data-target="sec-profile">Profile Settings</div>
                <div class="settings-nav-item" data-target="sec-preferences">Preferences</div>
                <div class="settings-nav-item" data-target="sec-notifications">Notifications</div>
                <div class="settings-nav-item" data-target="sec-system">System & Data</div>
            </div>
        </div>

        <!-- Settings Content Areas -->
        <div class="glass-card" style="min-height: 400px;">
            
            <!-- Profile Settings -->
            <div id="sec-profile" class="settings-section active">
                <h3 style="margin-bottom: 1.5rem;">Profile Settings</h3>
                <form>
                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" class="form-control" value="John Doe">
                    </div>
                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="email" class="form-control" value="john@example.com">
                    </div>
                    <div class="form-group">
                        <label>New Password</label>
                        <input type="password" class="form-control" placeholder="Leave blank to keep current">
                    </div>
                    <button type="button" class="btn-primary" style="width: auto; padding: 0.8rem 2rem;">Save Changes</button>
                </form>
            </div>

            <!-- Preferences -->
            <div id="sec-preferences" class="settings-section">
                <h3 style="margin-bottom: 1.5rem;">Preferences</h3>
                <form>
                    <div class="form-group">
                        <label>Currency</label>
                        <select class="form-control">
                            <option value="USD">USD ($)</option>
                            <option value="EUR">EUR (€)</option>
                            <option value="GBP">GBP (£)</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Date Format</label>
                        <select class="form-control">
                            <option value="MM/DD/YYYY">MM/DD/YYYY</option>
                            <option value="DD/MM/YYYY">DD/MM/YYYY</option>
                            <option value="YYYY-MM-DD">YYYY-MM-DD</option>
                        </select>
                    </div>
                    <button type="button" class="btn-primary" style="width: auto; padding: 0.8rem 2rem;">Update Preferences</button>
                </form>
            </div>

            <!-- Notifications -->
            <div id="sec-notifications" class="settings-section">
                <h3 style="margin-bottom: 1.5rem;">Notifications & Reminders</h3>
                
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; padding-bottom: 1rem; border-bottom: 1px solid var(--card-border);">
                    <div>
                        <h4>Email Notifications</h4>
                        <p style="font-size: 0.85rem; color: var(--text-muted);">Receive monthly summary reports.</p>
                    </div>
                    <label class="switch">
                        <input type="checkbox" checked>
                        <span class="slider"></span>
                    </label>
                </div>

                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; padding-bottom: 1rem; border-bottom: 1px solid var(--card-border);">
                    <div>
                        <h4>Bill Reminders</h4>
                        <p style="font-size: 0.85rem; color: var(--text-muted);">Get notified 3 days before a bill is due.</p>
                    </div>
                    <label class="switch">
                        <input type="checkbox" checked>
                        <span class="slider"></span>
                    </label>
                </div>
                
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <h4>Subscription Alerts</h4>
                        <p style="font-size: 0.85rem; color: var(--text-muted);">Alert me of overlapping subscriptions.</p>
                    </div>
                    <label class="switch">
                        <input type="checkbox">
                        <span class="slider"></span>
                    </label>
                </div>
            </div>

            <!-- System & Data -->
            <div id="sec-system" class="settings-section">
                <h3 style="margin-bottom: 1.5rem;">System & Data</h3>
                
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; padding-bottom: 1rem; border-bottom: 1px solid var(--card-border);">
                    <div>
                        <h4>Light / Dark Mode</h4>
                        <p style="font-size: 0.85rem; color: var(--text-muted);">Toggle website theme manually.</p>
                    </div>
                    <label class="switch">
                        <input type="checkbox" id="themeToggle">
                        <span class="slider"></span>
                    </label>
                </div>

                <div style="margin-bottom: 1rem;">
                    <h4>Data Backup</h4>
                    <p style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 1rem;">Export all your transaction data as a CSV file to your local machine.</p>
                    <button class="btn-primary" style="width: auto; padding: 0.6rem 1.5rem; font-size: 0.9rem;">Export Data</button>
                </div>

                <div style="margin-top: 2rem; padding-top: 1rem; border-top: 1px solid var(--card-border);">
                    <h4 style="color: var(--danger);">Danger Zone</h4>
                    <p style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 1rem;">Permanently remove your account and all data.</p>
                    <button class="btn-primary" style="width: auto; padding: 0.6rem 1.5rem; font-size: 0.9rem; background: var(--danger); color: white;">Delete Account</button>
                </div>

            </div>

        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
