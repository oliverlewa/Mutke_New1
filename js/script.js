// Header scroll effect
window.addEventListener('scroll', function() {
    const header = document.getElementById('main-header');
    if (window.scrollY > 50) {
        header.classList.add('reduced');
    } else {
        header.classList.remove('reduced');
    }
});

// Mobile menu toggle (for future implementation)
document.addEventListener('DOMContentLoaded', function() {
    // Any additional initialization can go here
});
