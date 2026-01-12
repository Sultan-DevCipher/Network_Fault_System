// Report Form JavaScript

document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('.fault-form');
    const severitySelect = document.getElementById('severity');
    const categorySelect = document.getElementById('category_id');
    
    // Auto-adjust severity based on category priority
    if (categorySelect && severitySelect) {
        categorySelect.addEventListener('change', function() {
            // This could be enhanced to fetch category priority from server
            // For now, we'll just ensure critical categories suggest high severity
            const selectedOption = this.options[this.selectedIndex];
            const categoryText = selectedOption.text.toLowerCase();
            
            if (categoryText.includes('server') || categoryText.includes('outage')) {
                if (severitySelect.value === 'low' || severitySelect.value === 'medium') {
                    severitySelect.value = 'high';
                }
            }
        });
    }
    
    // Form validation
    if (form) {
        form.addEventListener('submit', function(e) {
            const title = document.getElementById('title').value.trim();
            const description = document.getElementById('description').value.trim();
            const location = document.getElementById('location').value.trim();
            
            if (!title || !description || !location) {
                e.preventDefault();
                alert('Please fill in all required fields.');
                return false;
            }
            
            if (description.length < 20) {
                e.preventDefault();
                alert('Please provide a more detailed description (at least 20 characters).');
                return false;
            }
        });
    }
    
    // Character counter for description
    const descriptionTextarea = document.getElementById('description');
    if (descriptionTextarea) {
        const maxLength = 2000;
        const counter = document.createElement('div');
        counter.className = 'char-counter';
        counter.style.cssText = 'text-align: right; color: #666; font-size: 0.9rem; margin-top: 5px;';
        descriptionTextarea.parentNode.appendChild(counter);
        
        function updateCounter() {
            const remaining = maxLength - descriptionTextarea.value.length;
            counter.textContent = `${descriptionTextarea.value.length} / ${maxLength} characters`;
            if (remaining < 50) {
                counter.style.color = '#e74c3c';
            } else {
                counter.style.color = '#666';
            }
        }
        
        descriptionTextarea.addEventListener('input', updateCounter);
        updateCounter();
    }
});
