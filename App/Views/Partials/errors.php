<?php if (!empty($errors)) : ?>
    <?php foreach ($errors as $error) : ?>
        <div class="bg-red-100 p-3 my-3 rounded" style="background: var(--error-bg); color: var(--error); border: 1px solid var(--error);">
            <i class="fas fa-exclamation-triangle"></i> <?= $error ?>
        </div>
    <?php endforeach; ?>
<?php endif; ?>