/**
 * Form Feedback - Provides user feedback during form submissions
 * Implements accessibility guideline: "É sempre fornecido feedback sobre as ações do utilizador"
 */

document.addEventListener('DOMContentLoaded', () => {
    // Add loading states to all forms on submit
    const forms = document.querySelectorAll('form');
    
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            // Don't add loading state if form has validation errors
            if (!this.checkValidity()) {
                return;
            }
            
            // Add loading class to form
            this.classList.add('form-loading');
            
            // Find submit button and add loading state
            const submitButton = this.querySelector('button[type="submit"], input[type="submit"]');
            if (submitButton) {
                submitButton.classList.add('loading');
                submitButton.disabled = true;
                
                // Store original text
                const originalText = submitButton.textContent || submitButton.value;
                submitButton.setAttribute('data-original-text', originalText);
            }
        });
    });
    
    // Add visual feedback for AJAX operations
    const addToCartForms = document.querySelectorAll('form[action*="cart/add"]');
    addToCartForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const button = this.querySelector('button[type="submit"]');
            if (button) {
                // Visual feedback that item was added
                setTimeout(() => {
                    if (!this.classList.contains('form-loading')) {
                        button.textContent = '✓ Added';
                        button.style.background = 'linear-gradient(120deg, #10b981, #059669)';
                        
                        setTimeout(() => {
                            const originalText = button.getAttribute('data-original-text') || 'Add to cart';
                            button.textContent = originalText;
                            button.style.background = '';
                        }, 2000);
                    }
                }, 100);
            }
        });
    });
    
    // Enhance focus visibility for keyboard navigation
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Tab') {
            document.body.classList.add('keyboard-navigation');
        }
    });
    
    document.addEventListener('mousedown', () => {
        document.body.classList.remove('keyboard-navigation');
    });
});
