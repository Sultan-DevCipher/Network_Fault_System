// Main JavaScript for Network Fault System

document.addEventListener('DOMContentLoaded', function() {
    // Auto-hide success/error messages after 5 seconds
    const messages = document.querySelectorAll('.success-message, .error-message');
    messages.forEach(function(message) {
        setTimeout(function() {
            message.style.transition = 'opacity 0.5s';
            message.style.opacity = '0';
            setTimeout(function() {
                message.remove();
            }, 500);
        }, 5000);
    });
    
    // Add smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
    
    // Table row click to view details (if applicable)
    const tableRows = document.querySelectorAll('table tbody tr');
    tableRows.forEach(function(row) {
        const viewLink = row.querySelector('a[href*="view_report"]');
        if (viewLink) {
            row.style.cursor = 'pointer';
            row.addEventListener('click', function(e) {
                if (e.target.tagName !== 'A' && e.target.tagName !== 'BUTTON') {
                    viewLink.click();
                }
            });
        }
    });
    
    // Confirm before submitting status changes
    const updateForms = document.querySelectorAll('.update-form');
    updateForms.forEach(function(form) {
        form.addEventListener('submit', function(e) {
            const statusSelect = form.querySelector('#status');
            if (statusSelect && statusSelect.value === 'resolved') {
                const resolutionNotes = form.querySelector('#resolution_notes');
                if (!resolutionNotes || !resolutionNotes.value.trim()) {
                    if (!confirm('You are marking this as resolved without resolution notes. Continue?')) {
                        e.preventDefault();
                        return false;
                    }
                }
            }
        });
    });
});
