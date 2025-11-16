// PetCare - Main JavaScript

document.addEventListener('DOMContentLoaded', function() {
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Initialize popovers
    var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
    var popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
        return new bootstrap.Popover(popoverTriggerEl);
    });

    // Smooth scrolling for anchor links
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

    // Auto-hide alerts after 5 seconds
    setTimeout(function() {
        const alerts = document.querySelectorAll('.alert:not(.alert-permanent)');
        alerts.forEach(alert => {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        });
    }, 5000);

    // Initialize filter functionality
    initializeFilters();
    
    // Initialize search functionality
    initializeSearch();
    
    // Initialize lazy loading for images
    initializeLazyLoading();
});

// Filter functionality for pet listings
function initializeFilters() {
    const filterChips = document.querySelectorAll('.filter-chip');
    const petCards = document.querySelectorAll('.pet-card');

    filterChips.forEach(chip => {
        chip.addEventListener('click', function() {
            // Toggle active state
            this.classList.toggle('active');
            
            // Get active filters
            const activeFilters = {
                species: [],
                age: [],
                size: [],
                status: []
            };

            document.querySelectorAll('.filter-chip.active').forEach(activeChip => {
                const filterType = activeChip.dataset.filterType;
                const filterValue = activeChip.dataset.filterValue;
                if (activeFilters[filterType]) {
                    activeFilters[filterType].push(filterValue);
                }
            });

            // Filter pet cards
            filterPetCards(activeFilters);
        });
    });
}

function filterPetCards(filters) {
    const petCards = document.querySelectorAll('.pet-card');
    let visibleCount = 0;

    petCards.forEach(card => {
        let shouldShow = true;

        // Check each filter type
        Object.keys(filters).forEach(filterType => {
            if (filters[filterType].length > 0) {
                const cardValue = card.dataset[filterType];
                if (!filters[filterType].includes(cardValue)) {
                    shouldShow = false;
                }
            }
        });

        // Show/hide card with animation
        if (shouldShow) {
            card.style.display = 'block';
            card.classList.add('fade-in');
            visibleCount++;
        } else {
            card.style.display = 'none';
            card.classList.remove('fade-in');
        }
    });

    // Update results count
    const resultsCount = document.getElementById('results-count');
    if (resultsCount) {
        resultsCount.textContent = `${visibleCount} pets found`;
    }

    // Show no results message if needed
    const noResults = document.getElementById('no-results');
    if (noResults) {
        noResults.style.display = visibleCount === 0 ? 'block' : 'none';
    }
}

// Search functionality
function initializeSearch() {
    const searchInput = document.getElementById('pet-search');
    if (searchInput) {
        let searchTimeout;
        
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                performSearch(this.value.toLowerCase());
            }, 300);
        });
    }
}

function performSearch(searchTerm) {
    const petCards = document.querySelectorAll('.pet-card');
    let visibleCount = 0;

    petCards.forEach(card => {
        const petName = card.querySelector('.pet-name')?.textContent.toLowerCase() || '';
        const petBreed = card.querySelector('.pet-breed')?.textContent.toLowerCase() || '';
        const petDescription = card.querySelector('.pet-description')?.textContent.toLowerCase() || '';

        const matchesSearch = searchTerm === '' || 
            petName.includes(searchTerm) || 
            petBreed.includes(searchTerm) || 
            petDescription.includes(searchTerm);

        if (matchesSearch) {
            card.style.display = 'block';
            visibleCount++;
        } else {
            card.style.display = 'none';
        }
    });

    // Update results count
    const resultsCount = document.getElementById('results-count');
    if (resultsCount) {
        resultsCount.textContent = `${visibleCount} pets found`;
    }
}

// Lazy loading for images
function initializeLazyLoading() {
    const images = document.querySelectorAll('img[data-src]');
    
    const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.dataset.src;
                img.classList.remove('lazy');
                imageObserver.unobserve(img);
            }
        });
    });

    images.forEach(img => imageObserver.observe(img));
}

// Form validation
function validateForm(formId) {
    const form = document.getElementById(formId);
    if (!form) return false;

    let isValid = true;
    const requiredFields = form.querySelectorAll('[required]');

    requiredFields.forEach(field => {
        if (!field.value.trim()) {
            showFieldError(field, 'This field is required');
            isValid = false;
        } else {
            clearFieldError(field);
        }
    });

    // Email validation
    const emailFields = form.querySelectorAll('input[type="email"]');
    emailFields.forEach(field => {
        if (field.value && !isValidEmail(field.value)) {
            showFieldError(field, 'Please enter a valid email address');
            isValid = false;
        }
    });

    // Phone validation
    const phoneFields = form.querySelectorAll('input[type="tel"]');
    phoneFields.forEach(field => {
        if (field.value && !isValidPhone(field.value)) {
            showFieldError(field, 'Please enter a valid phone number');
            isValid = false;
        }
    });

    return isValid;
}

function showFieldError(field, message) {
    clearFieldError(field);
    
    field.classList.add('is-invalid');
    const errorDiv = document.createElement('div');
    errorDiv.className = 'invalid-feedback';
    errorDiv.textContent = message;
    field.parentNode.appendChild(errorDiv);
}

function clearFieldError(field) {
    field.classList.remove('is-invalid');
    const errorDiv = field.parentNode.querySelector('.invalid-feedback');
    if (errorDiv) {
        errorDiv.remove();
    }
}

function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

function isValidPhone(phone) {
    const phoneRegex = /^[\+]?[1-9][\d]{0,15}$/;
    return phoneRegex.test(phone.replace(/[\s\-\(\)]/g, ''));
}

// AJAX helper functions
function makeAjaxRequest(url, method = 'GET', data = null) {
    return new Promise((resolve, reject) => {
        const xhr = new XMLHttpRequest();
        xhr.open(method, url);
        xhr.setRequestHeader('Content-Type', 'application/json');
        
        xhr.onload = function() {
            if (xhr.status >= 200 && xhr.status < 300) {
                try {
                    const response = JSON.parse(xhr.responseText);
                    resolve(response);
                } catch (e) {
                    resolve(xhr.responseText);
                }
            } else {
                reject(new Error(`HTTP ${xhr.status}: ${xhr.statusText}`));
            }
        };
        
        xhr.onerror = function() {
            reject(new Error('Network error'));
        };
        
        if (data) {
            xhr.send(JSON.stringify(data));
        } else {
            xhr.send();
        }
    });
}

// Show loading state
function showLoading(element) {
    const originalContent = element.innerHTML;
    element.dataset.originalContent = originalContent;
    element.innerHTML = '<span class="loading"></span> Loading...';
    element.disabled = true;
}

function hideLoading(element) {
    element.innerHTML = element.dataset.originalContent;
    element.disabled = false;
}

// Show notifications
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
    notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
    
    notification.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    document.body.appendChild(notification);
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        if (notification.parentNode) {
            notification.remove();
        }
    }, 5000);
}

// Favorite functionality
function toggleFavorite(petId, element) {
    const isFavorited = element.classList.contains('favorited');
    const action = isFavorited ? 'remove' : 'add';
    
    showLoading(element);
    
    makeAjaxRequest(`/api/favorites/${action}`, 'POST', { pet_id: petId })
        .then(response => {
            if (response.success) {
                element.classList.toggle('favorited');
                const icon = element.querySelector('i');
                icon.className = isFavorited ? 'bi bi-heart' : 'bi bi-heart-fill';
                
                showNotification(
                    isFavorited ? 'Removed from favorites' : 'Added to favorites',
                    'success'
                );
            } else {
                showNotification('Error updating favorites', 'danger');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Error updating favorites', 'danger');
        })
        .finally(() => {
            hideLoading(element);
        });
}

// Image preview for file uploads
function previewImage(input, previewId) {
    const file = input.files[0];
    const preview = document.getElementById(previewId);
    
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
        };
        reader.readAsDataURL(file);
    } else {
        preview.style.display = 'none';
    }
}

// Auto-resize textareas
document.addEventListener('input', function(e) {
    if (e.target.tagName === 'TEXTAREA' && e.target.classList.contains('auto-resize')) {
        e.target.style.height = 'auto';
        e.target.style.height = e.target.scrollHeight + 'px';
    }
});

// Initialize character counters
document.querySelectorAll('[data-max-length]').forEach(element => {
    const maxLength = parseInt(element.dataset.maxLength);
    const counter = document.createElement('small');
    counter.className = 'text-muted';
    element.parentNode.appendChild(counter);
    
    function updateCounter() {
        const remaining = maxLength - element.value.length;
        counter.textContent = `${remaining} characters remaining`;
        counter.className = remaining < 10 ? 'text-danger' : 'text-muted';
    }
    
    element.addEventListener('input', updateCounter);
    updateCounter();
});

// Export functions for global use
window.PetCare = {
    validateForm,
    showNotification,
    toggleFavorite,
    previewImage,
    makeAjaxRequest,
    showLoading,
    hideLoading
};
