<?php loadPartial('head'); ?>
<?php loadPartial('navbar'); ?>

<section class="create-page">
    <div class="create-wrap">
        <div class="form-shell" style="max-width: 700px; margin: 0 auto;">
            <div class="form-hero">
                <span class="form-badge">
                    <i class="fas fa-user-plus"></i> Join Us
                </span>
                <h1>Create an Account</h1>
                <p>Join Prosple and start your journey to finding your dream job.</p>
            </div>
            
            <?php loadPartial('errors', ['errors' => $errors ?? []]); ?>
            
            <form method="POST" action="<?= url('/register') ?>" class="job-form">
                <div class="form-section">
                    <div class="form-grid">
                        <div class="full">
                            <label>Full Name <span style="color: var(--error);">*</span></label>
                            <input type="text" name="name" class="form-input" placeholder="John Doe" value="<?= isset($user) ? $user['name'] ?? '' : '' ?>" required>
                        </div>
                        <div class="full">
                            <label>Email Address <span style="color: var(--error);">*</span></label>
                            <input type="email" name="email" class="form-input" placeholder="john@example.com" value="<?= isset($user) ? $user['email'] ?? '' : '' ?>" required>
                        </div>
                        <div>
                            <label>City</label>
                            <input type="text" name="city" class="form-input" placeholder="Chicago" value="<?= isset($user) ? $user['city'] ?? '' : '' ?>">
                        </div>
                        <div>
                            <label>State</label>
                            <input type="text" name="state" class="form-input" placeholder="IL" value="<?= isset($user) ? $user['state'] ?? '' : '' ?>">
                        </div>
                        <div>
                            <label>Password <span style="color: var(--error);">*</span></label>
                            <input type="password" name="password" class="form-input" placeholder="Min. 6 characters" required>
                        </div>
                        <div>
                            <label>Confirm Password <span style="color: var(--error);">*</span></label>
                            <input type="password" name="password_confirmation" class="form-input" placeholder="Confirm your password" required>
                        </div>
                    </div>
                </div>
                
                <div class="action-row">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-user-plus"></i> Register
                    </button>
                    <a href="<?= url('/login') ?>" class="btn btn-secondary">
                        <i class="fas fa-sign-in-alt"></i> Already have an account?
                    </a>
                </div>
            </form>
        </div>
    </div>
</section>

<?php loadPartial('footer'); ?>