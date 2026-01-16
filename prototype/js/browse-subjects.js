const BASE_URL = window.BASE_URL || '';

document.addEventListener('DOMContentLoaded', () => {
    initEnrollButtons();
    initSearchAndFilter();
});


function initEnrollButtons() {
    const enrollForms = document.querySelectorAll('.enrollment-form');
    
    enrollForms.forEach(form => {
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const formData = new FormData(form);
            const button = form.querySelector('button[type="submit"]');
            const originalText = button.textContent;
            
            
            button.disabled = true;
            button.textContent = 'Processing...';
            
            try {
                const response = await fetch(`${BASE_URL}/api/enrollment-handler.php`, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: formData
                });
                
                const result = await response.json();
                
                if (result.success) {
                    showAlert(result.message, 'success');
                    
                    
                    if (result.redirect) {
                        setTimeout(() => {
                            window.location.href = result.redirect;
                        }, 1500);
                    } else {
                        
                        setTimeout(() => {
                            window.location.reload();
                        }, 1500);
                    }
                } else {
                    showAlert(result.message, 'error');
                    button.disabled = false;
                    button.textContent = originalText;
                }
            } catch (error) {
                console.error('Enrollment error:', error);
                showAlert('An error occurred. Please try again.', 'error');
                button.disabled = false;
                button.textContent = originalText;
            }
        });
    });
}


function initSearchAndFilter() {
    const searchInput = document.getElementById('searchInput');
    const subjectsGrid = document.getElementById('subjectsGrid');
    const noResults = document.getElementById('noResults');

    if (!searchInput) return;

    function filterSubjects() {
        const searchTerm = searchInput.value.toLowerCase();
        const cards = subjectsGrid.querySelectorAll('.subject-card');
        let visibleCount = 0;

        cards.forEach(card => {
            const title = card.dataset.title || '';
            
            const matchesSearch = !searchTerm || title.includes(searchTerm);

            if (matchesSearch) {
                card.style.display = 'block';
                visibleCount++;
                card.style.animation = 'fadeIn 0.3s ease';
            } else {
                card.style.display = 'none';
            }
        });

        if (visibleCount === 0) {
            subjectsGrid.style.display = 'none';
            noResults.style.display = 'block';
        } else {
            subjectsGrid.style.display = 'grid';
            noResults.style.display = 'none';
        }
    }

    let searchTimeout;
    searchInput.addEventListener('input', () => {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(filterSubjects, 300);
    });
}


function showAlert(message, type = 'info') {
    const existingAlert = document.querySelector('.alert-floating');
    if (existingAlert) {
        existingAlert.remove();
    }

    const alert = document.createElement('div');
    alert.className = `alert-floating alert-${type}`;
    
    const icon = type === 'success' ? '✓' : type === 'error' ? '✕' : 'ℹ';
    alert.innerHTML = `
        <span class="alert-icon">${icon}</span>
        <span class="alert-message">${message}</span>
    `;
    
    document.body.appendChild(alert);

    setTimeout(() => {
        alert.style.animation = 'slideOutRight 0.3s ease';
        setTimeout(() => alert.remove(), 300);
    }, 5000);
}


const alertStyles = document.createElement('style');
alertStyles.textContent = `
    .alert-floating {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 10000;
        min-width: 300px;
        padding: 16px 20px;
        border-radius: 12px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        animation: slideInRight 0.3s ease;
        display: flex;
        align-items: center;
        gap: 12px;
        font-weight: 500;
    }
    .alert-floating.alert-success {
        background: linear-gradient(135deg, #10b981, #059669);
        color: white;
    }
    .alert-floating.alert-error {
        background: linear-gradient(135deg, #ef4444, #dc2626);
        color: white;
    }
    .alert-floating.alert-info {
        background: linear-gradient(135deg, #3b82f6, #2563eb);
        color: white;
    }
    .alert-icon {
        font-size: 1.2rem;
        font-weight: bold;
    }
    @keyframes slideInRight {
        from {
            transform: translateX(400px);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    @keyframes slideOutRight {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(400px);
            opacity: 0;
        }
    }
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
`;
document.head.appendChild(alertStyles);