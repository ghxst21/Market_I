// ── MARTY MART MAIN JS ── //

// Delete confirmation
function confirmDelete(message) {
    return confirm(message || 
    'Are you sure?, Once this is deleted it cannot be recovered');
}



// Pause before feedback
const searchInput = document.querySelector(
    'input[name="search"]'
);
if (searchInput) {
    searchInput.addEventListener('input', function() {
        if (this.value.length > 5) {
            this.style.borderColor = '#121211';
        } else {
            this.style.borderColor = '';
        }
    });
}

// Highlights 
const currentPage = window.location.pathname
    .split('/')
    .pop();
const navLinks = document.querySelectorAll('.nav-link');
navLinks.forEach(function(link) {
    if (link.getAttribute('href') === currentPage) {
        link.classList.add('active');
    }