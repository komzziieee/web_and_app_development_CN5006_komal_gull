const BASE_URL = window.BASE_URL || '';

document.addEventListener('DOMContentLoaded', () => {
    initTopicForm();
    initEnrollmentForms();
    injectAlertStyles();
});


function initTopicForm() {
    const form = document.getElementById('topicForm');
    if (!form) return;

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        
        if (!validateTopicForm()) {
            return;
        }

        const formData = new FormData(form);
        const submitBtn = document.getElementById('topicSubmitBtn');
        const originalText = submitBtn.textContent;
        
        submitBtn.disabled = true;
        submitBtn.textContent = 'Saving...';

        try {
            const response = await fetch(`${BASE_URL}/api/topic-handler.php`, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: formData
            });

            const result = await response.json();

            if (result.success) {
                showAlert(result.message, 'success');
                setTimeout(() => {
                    window.location.reload();
                }, 1500);
            } else {
                showAlert(result.message, 'error');
                submitBtn.disabled = false;
                submitBtn.textContent = originalText;
            }
        } catch (error) {
            console.error(error);
            showAlert('An error occurred. Please try again.', 'error');
            submitBtn.disabled = false;
            submitBtn.textContent = originalText;
        }
    });
}


function initEnrollmentForms() {
    const enrollmentForms = document.querySelectorAll('.enrollment-form');

    enrollmentForms.forEach(form => {
        form.addEventListener('submit', async (e) => {
            e.preventDefault();

            const formData = new FormData(form);
            const button = form.querySelector('button[type="submit"]');
            const originalText = button.innerHTML;

            button.disabled = true;
            button.innerHTML = '<span class="btn-icon">⏳</span> Processing...';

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
                    setTimeout(() => {
                        if (result.redirect) {
                            window.location.href = result.redirect;
                        } else {
                            window.location.reload();
                        }
                    }, 1500);
                } else {
                    showAlert(result.message, 'error');
                    button.disabled = false;
                    button.innerHTML = originalText;
                }
            } catch (error) {
                console.error('Error:', error);
                showAlert('An error occurred. Please try again.', 'error');
                button.disabled = false;
                button.innerHTML = originalText;
            }
        });
    });
}


function validateTopicForm() {
    const title = document.getElementById('topic_title').value.trim();

    if (!title) {
        showAlert('Topic title is required.', 'error');
        return false;
    }

    return true;
}


function toggleTopicContent(topicId) {
    const content = document.getElementById(`content-${topicId}`);
    const button = event.target;

    if (content.style.display === 'none') {
        content.style.display = 'block';
        button.textContent = 'Hide Content';
    } else {
        content.style.display = 'none';
        button.textContent = 'View Content';
    }
}


function editTopic(topic) {
    const modal = document.getElementById('createTopicModal');
    const modalTitle = document.getElementById('topicModalTitle');
    const submitBtn = document.getElementById('topicSubmitBtn');
    const form = document.getElementById('topicForm');

    
    form.reset();

    
    document.getElementById('topic_id').value = topic.id;
    document.getElementById('topic_title').value = topic.title;
    document.getElementById('topic_description').value = topic.description || '';
    document.getElementById('topic_order').value = topic.order_num;
    document.getElementById('topic_content').value = topic.content || '';
    document.getElementById('topic_action').value = 'update';

    modalTitle.textContent = 'Edit Topic';
    submitBtn.textContent = 'Update Topic';

    
    const bsModal = new bootstrap.Modal(modal);
    bsModal.show();
}


function deleteTopic(topicId) {
    if (!confirm('Are you sure you want to delete this topic?')) {
        return;
    }

    const subjectId = new URLSearchParams(window.location.search).get('id');
    const formData = new FormData();
    formData.append('action', 'delete');
    formData.append('topic_id', topicId);
    formData.append('subject_id', subjectId);

    fetch(`${BASE_URL}/api/topic-handler.php`, {
        method: 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: formData
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            showAlert(result.message, 'success');
            setTimeout(() => {
                window.location.reload();
            }, 1500);
        } else {
            showAlert(result.message, 'error');
        }
    })
    .catch(error => {
        console.error(error);
        showAlert('An error occurred. Please try again.', 'error');
    });
}


function showAlert(message, type) {
    const existingAlert = document.querySelector('.alert-floating');
    if (existingAlert) {
        existingAlert.remove();
    }

    const alert = document.createElement('div');
    alert.className = `alert-floating alert-${type}`;
    alert.innerHTML = `
        <span class="alert-icon">${type === 'success' ? '✓' : '✕'}</span>
        <span>${message}</span>
    `;
    
    document.body.appendChild(alert);

    setTimeout(() => {
        alert.style.animation = 'slideOutRight 0.3s ease';
        setTimeout(() => alert.remove(), 300);
    }, 4000);
}


function injectAlertStyles() {
    // Check if styles already exist
    if (document.getElementById('alert-floating-styles')) {
        return;
    }

    const style = document.createElement('style');
    style.id = 'alert-floating-styles';
    style.textContent = `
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
        .alert-icon {
            font-size: 1.2rem;
        }
        @keyframes slideInRight {
            from { transform: translateX(400px); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        @keyframes slideOutRight {
            from { transform: translateX(0); opacity: 1; }
            to { transform: translateX(400px); opacity: 0; }
        }
    `;
    document.head.appendChild(style);
}

const createTopicModal = document.getElementById('createTopicModal');
if (createTopicModal) {
    createTopicModal.addEventListener('hidden.bs.modal', function () {
        const form = document.getElementById('topicForm');
        const modalTitle = document.getElementById('topicModalTitle');
        const submitBtn = document.getElementById('topicSubmitBtn');
        
        form.reset();
        document.getElementById('topic_id').value = '';
        document.getElementById('topic_action').value = 'create';
        modalTitle.textContent = 'Add New Topic';
        submitBtn.textContent = 'Add Topic';
    });
}