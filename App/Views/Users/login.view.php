<?php loadPartial('head'); ?>
<?php loadPartial('navbar'); ?>

<section class="create-page">
    <div class="create-wrap">
        <div class="form-shell" style="max-width: 600px; margin: 0 auto;">
            <div class="form-hero">
                <span class="form-badge">
                    <i class="fas fa-sign-in-alt"></i> Welcome Back
                </span>
                <h1>Login to Your Account</h1>
                <p>Access your saved jobs, applications, and more.</p>
            </div>
            
            <?php loadPartial('errors', ['errors' => $errors ?? []]); ?>
            
            <form method="POST" action="<?= url('/login') ?>" class="job-form">
                <div class="form-section">
                    <div class="form-grid">
                        <div class="full">
                            <label>Email Address <span style="color: var(--error);">*</span></label>
                            <input type="email" name="email" class="form-input" placeholder="john@example.com" required>
                        </div>
                        <div class="full">
                            <label>Password <span style="color: var(--error);">*</span></label>
                            <input type="password" name="password" class="form-input" placeholder="Your password" required>
                        </div>
                    </div>
                </div>
                
                <div class="action-row">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </button>
                    <a href="<?= url('/register') ?>" class="btn btn-secondary">
                        <i class="fas fa-user-plus"></i> Create an Account
                    </a>
                </div>
            </form>
        </div>
    </div>
</section>

<?php loadPartial('footer'); ?>