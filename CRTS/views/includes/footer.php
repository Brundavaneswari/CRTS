<?php $year = date('Y'); ?>
<footer class="footer">
    <p>&copy; <?php echo $year; ?> <?php echo SITE_NAME; ?>. All rights reserved.</p>
    <p class="text-muted">Complaint Registration & Tracking System</p>
</footer>

<style>
.footer {
    background: var(--gray-800);
    color: var(--gray-300);
    padding: 2rem;
    text-align: center;
    margin-top: auto;
    border-radius: var(--border-radius-lg) var(--border-radius-lg) 0 0;
}

.footer p {
    margin-bottom: 0.25rem;
}

.footer .text-muted {
    font-size: 0.875rem;
}
</style>
