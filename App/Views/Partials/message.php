<?php
    use Framework\Session;
    
    $successMessage = Session::getFlashMessage('success_message');
    $errorMessage = Session::getFlashMessage('error_message');
?>

<?php if ($successMessage) : ?>
    <div class="bg-green-100 p-3 my-3 rounded" style="background: var(--success-bg); color: var(--success); border: 1px solid var(--success); border-radius: 8px; margin-bottom: 1rem;">
        <i class="fas fa-check-circle"></i> <?= htmlspecialchars($successMessage) ?>
    </div>
<?php endif; ?>

<?php if ($errorMessage) : ?>
    <div class="bg-red-100 p-3 my-3 rounded" style="background: var(--error-bg); color: var(--error); border: 1px solid var(--error); border-radius: 8px; margin-bottom: 1rem;">
        <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($errorMessage) ?>
    </div>
<?php endif; ?>