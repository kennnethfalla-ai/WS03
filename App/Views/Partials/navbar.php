<?php use Framework\Session; ?>

<header class="site-header">
    <div class="header-inner">
        <div class="brand">
            <a href="/WS03/Public/">
                <span class="brand-mark">P</span>
                <span class="brand-text">Prosple</span>
            </a>
        </div>
        
        <nav class="main-nav">
            <a href="/WS03/Public/listings" class="nav-link">Browse Jobs</a>
            
            <?php if (Session::has('user')) : ?>
                <span class="hero-badge" style="margin: 0; padding: 0.5rem 1rem;">
                    ✨ Welcome, <?= Session::get('user')['name'] ?>
                </span>
                <a href="/WS03/Public/listings/create" class="btn nav-cta">Post a Job</a>
                <form method="POST" action="/WS03/Public/logout" style="display: inline;">
                    <button type="submit" class="nav-link">Logout</button>
                </form>
            <?php else : ?>
                <a href="/WS03/Public/login" class="nav-link">Login</a>
                <a href="/WS03/Public/register" class="btn nav-cta">Register</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main class="main-content">