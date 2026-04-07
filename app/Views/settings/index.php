<?= $this->include('templates/header') ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3">
    <div>
        <h1 class="h2">System Settings</h1>
        <p class="text-muted">Configure system-wide settings and preferences</p>
    </div>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <button type="button" class="btn btn-success" onclick="createBackup()">
                <i class="fas fa-download me-2"></i>Create Backup
            </button>
        </div>
    </div>
</div>

<!-- General Settings -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-white">General Settings</h6>
    </div>
    <div class="card-body">
        <form action="<?= site_url('/settings/update') ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="company_name" class="form-label">Company Name</label>
                    <input type="text" class="form-control" id="company_name" name="company_name" 
                           value="<?= esc($settings['company_name']) ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="company_logo" class="form-label">Company Logo</label>
                    <input type="file" class="form-control" id="company_logo" name="company_logo" 
                           accept="image/*">
                    <?php if ($settings['company_logo']): ?>
                        <small class="text-muted">
                            Current logo: <img src="<?= base_url($settings['company_logo']) ?>" alt="Logo" style="max-height: 30px;">
                        </small>
                    <?php endif; ?>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="favicon" class="form-label">Favicon (Optional)</label>
                    <input type="file" class="form-control" id="favicon" name="favicon" 
                           accept="image/x-icon, image/png, image/jpeg, image/gif">
                    <?php if ($settings['favicon']): ?>
                        <small class="text-muted">
                            Current favicon: <img src="<?= base_url($settings['favicon']) ?>" alt="Favicon" style="max-height: 30px;">
                        </small>
                    <?php else: ?>
                        <small class="text-muted">
                            If not set, company logo will be used as favicon
                        </small>
                    <?php endif; ?>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="company_email" class="form-label">Company Email</label>
                    <input type="email" class="form-control" id="company_email" name="company_email" 
                           value="<?= esc($settings['company_email']) ?>" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="company_phone" class="form-label">Company Phone</label>
                    <input type="tel" class="form-control" id="company_phone" name="company_phone" 
                           value="<?= esc($settings['company_phone']) ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label for="currency_symbol" class="form-label">Currency Symbol</label>
                    <input type="text" class="form-control" id="currency_symbol" name="currency_symbol" 
                           value="<?= esc($settings['currency_symbol']) ?>" maxlength="3">
                </div>
                <div class="col-md-4 mb-3">
                    <label for="date_format" class="form-label">Date Format</label>
                    <select class="form-select" id="date_format" name="date_format">
                        <option value="Y-m-d" <?= ($settings['date_format'] == 'Y-m-d') ? 'selected' : '' ?>>2024-02-22</option>
                        <option value="d/m/Y" <?= ($settings['date_format'] == 'd/m/Y') ? 'selected' : '' ?>>22/02/2024</option>
                        <option value="m/d/Y" <?= ($settings['date_format'] == 'm/d/Y') ? 'selected' : '' ?>>02/22/2024</option>
                        <option value="d-M-Y" <?= ($settings['date_format'] == 'd-M-Y') ? 'selected' : '' ?>>22-Feb-2024</option>
                    </select>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="timezone" class="form-label">Timezone</label>
                    <select class="form-select" id="timezone" name="timezone">
                        <option value="UTC" <?= ($settings['timezone'] == 'UTC') ? 'selected' : '' ?>>UTC</option>
                        <option value="America/New_York" <?= ($settings['timezone'] == 'America/New_York') ? 'selected' : '' ?>>Eastern Time</option>
                        <option value="America/Chicago" <?= ($settings['timezone'] == 'America/Chicago') ? 'selected' : '' ?>>Central Time</option>
                        <option value="America/Denver" <?= ($settings['timezone'] == 'America/Denver') ? 'selected' : '' ?>>Mountain Time</option>
                        <option value="America/Los_Angeles" <?= ($settings['timezone'] == 'America/Los_Angeles') ? 'selected' : '' ?>>Pacific Time</option>
                        <option value="Europe/London" <?= ($settings['timezone'] == 'Europe/London') ? 'selected' : '' ?>>London</option>
                        <option value="Europe/Paris" <?= ($settings['timezone'] == 'Europe/Paris') ? 'selected' : '' ?>>Paris</option>
                        <option value="Asia/Tokyo" <?= ($settings['timezone'] == 'Asia/Tokyo') ? 'selected' : '' ?>>Tokyo</option>
                        <option value="Asia/Shanghai" <?= ($settings['timezone'] == 'Asia/Shanghai') ? 'selected' : '' ?>>Shanghai</option>
                    </select>
                </div>
                <div class="col-md-8 mb-3">
                    <label for="company_address" class="form-label">Company Address</label>
                    <input type="text" class="form-control" id="company_address" name="company_address" 
                           value="<?= esc($settings['company_address']) ?>">
                </div>
            </div>

            <hr>
            <h6 class="mb-3">Security Settings</h6>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="max_login_attempts" class="form-label">Max Login Attempts</label>
                    <input type="number" class="form-control" id="max_login_attempts" name="max_login_attempts" 
                           value="<?= esc($settings['max_login_attempts']) ?>" min="1" max="10">
                    <small class="text-muted">Maximum failed login attempts before account lockout</small>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="session_timeout" class="form-label">Session Timeout (minutes)</label>
                    <input type="number" class="form-control" id="session_timeout" name="session_timeout" 
                           value="<?= esc($settings['session_timeout']) ?>" min="5" max="480">
                    <small class="text-muted">User session timeout in minutes</small>
                </div>
            </div>

            <hr>
            <h6 class="mb-3">Backup Settings</h6>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="backup_frequency" class="form-label">Backup Frequency</label>
                    <select class="form-select" id="backup_frequency" name="backup_frequency">
                        <option value="hourly" <?= ($settings['backup_frequency'] == 'hourly') ? 'selected' : '' ?>>Hourly</option>
                        <option value="daily" <?= ($settings['backup_frequency'] == 'daily') ? 'selected' : '' ?>>Daily</option>
                        <option value="weekly" <?= ($settings['backup_frequency'] == 'weekly') ? 'selected' : '' ?>>Weekly</option>
                        <option value="monthly" <?= ($settings['backup_frequency'] == 'monthly') ? 'selected' : '' ?>>Monthly</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Last Backup</label>
                    <input type="text" class="form-control" 
                           value="<?= $settings['last_backup'] ? \App\Helpers\SettingsHelper::formatDateTime($settings['last_backup']) : 'No backup available' ?>" 
                           readonly>
                    <small class="text-muted">Click "Create Backup" to generate a new backup</small>
                </div>
            </div>

            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-2"></i>Save Settings
                </button>
            </div>
        </form>
    </div>
</div>

<!-- System Information -->
<div class="card shadow">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-white">System Information</h6>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <h6>Application Details</h6>
                <table class="table table-sm">
                    <tr>
                        <td><strong>Version:</strong></td>
                        <td>1.0.0</td>
                    </tr>
                    <tr>
                        <td><strong>Environment:</strong></td>
                        <td>Development</td>
                    </tr>
                    <tr>
                        <td><strong>PHP Version:</strong></td>
                        <td><?= PHP_VERSION ?></td>
                    </tr>
                </table>
            </div>
            <div class="col-md-6">
                <h6>Database Information</h6>
                <table class="table table-sm">
                    <tr>
                        <td><strong>Database:</strong></td>
                        <td>MySQL</td>
                    </tr>
                    <tr>
                        <td><strong>Connection:</strong></td>
                        <td><span class="badge bg-success">Connected</span></td>
                    </tr>
                    <tr>
                        <td><strong>Last Backup:</strong></td>
                        <td><?= $settings['last_backup'] ? \App\Helpers\SettingsHelper::formatDateTime($settings['last_backup']) : 'Never' ?></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
function createBackup() {
    if (confirm('Are you sure you want to create a system backup? This may take a few moments.')) {
        window.location.href = '<?= site_url('/settings/backup') ?>';
    }
}
</script>

<?= $this->include('templates/footer') ?>
