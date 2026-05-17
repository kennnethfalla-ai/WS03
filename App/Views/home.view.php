<?php
    loadPartial('head');
    loadPartial('navbar');
?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="hero-content">
        <span class="hero-badge">✨ Find Your Next Opportunity</span>
        <h2>Discover Your Dream Job Today</h2>
        <p>Join thousands of professionals who found their perfect career match through Prosple.</p>
        
        <form method="GET" action="/WS03/Public/listings/search" class="hero-search-form">
            <div class="input-group">
                <i class="fas fa-briefcase"></i>
                <input type="text" name="keywords" placeholder="Job title, keywords, or company">
            </div>
            <div class="input-group">
                <i class="fas fa-map-marker-alt"></i>
                <input type="text" name="location" placeholder="City or state">
            </div>
            <button type="submit" class="btn btn-primary search-btn">
                <i class="fas fa-search"></i> Search Jobs
            </button>
        </form>
        
        <div class="hero-stats">
            <div class="hero-stat">
                <strong>500+</strong>
                <span>Active Jobs</span>
            </div>
            <div class="hero-stat">
                <strong>200+</strong>
                <span>Companies</span>
            </div>
            <div class="hero-stat">
                <strong>50k+</strong>
                <span>Job Seekers</span>
            </div>
        </div>
    </div>
</section>

<!-- Job Listings Section -->
<section class="jobs-section">
    <div class="container mx-auto">
        <div class="jobs-grid">
            <?php if (isset($listings) && !empty($listings)) : ?>
                <?php foreach ($listings as $listing) : ?>
                <div class="job-card">
                    <div class="job-card-content">
                        <h3 class="job-card-title"><?= htmlspecialchars($listing->title) ?></h3>
                        <p class="job-card-description"><?= htmlspecialchars(substr($listing->description, 0, 100)) ?>...</p>
                        <div class="job-card-meta">
                            <div class="job-meta-row">
                                <span class="job-meta-label">Salary:</span>
                                <span class="job-salary"><?= formatSalary($listing->salary) ?></span>
                            </div>
                            <div class="job-meta-row">
                                <span class="job-meta-label">Location:</span>
                                <span><?= htmlspecialchars($listing->city) ?>, <?= htmlspecialchars($listing->state) ?></span>
                            </div>
                        </div>
                        <a href="/WS03/Public/listings/<?= $listing->id ?>" class="job-details-btn">
                            View Details <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else : ?>
                <p>No listings found.</p>
            <?php endif; ?>
        </div>
        
        <div class="jobs-footer-link-wrap">
            <a href="/WS03/Public/listings" class="jobs-footer-link">
                <span>Show All Jobs</span>
                <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>

<?php loadPartial('footer'); ?>