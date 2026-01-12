// Admin Dashboard JavaScript

document.addEventListener('DOMContentLoaded', function() {
    // Refresh stats every 30 seconds
    const refreshInterval = 30000;
    
    // Auto-refresh functionality (optional - can be enabled)
    // setInterval(function() {
    //     location.reload();
    // }, refreshInterval);
    
    // Add click handlers for stat cards
    const statCards = document.querySelectorAll('.stat-card');
    statCards.forEach(function(card) {
        card.addEventListener('click', function() {
            const statType = this.querySelector('h3').textContent.toLowerCase();
            // Could redirect to filtered reports page
            console.log('Stat clicked:', statType);
        });
    });
    
    // Highlight critical issues
    const criticalBadges = document.querySelectorAll('.severity.critical');
    criticalBadges.forEach(function(badge) {
        badge.parentElement.parentElement.style.borderLeft = '4px solid #e74c3c';
    });
    
    // Add tooltips for status badges
    const statusBadges = document.querySelectorAll('.status');
    statusBadges.forEach(function(badge) {
        badge.title = 'Click to filter by ' + badge.textContent;
    });
});
