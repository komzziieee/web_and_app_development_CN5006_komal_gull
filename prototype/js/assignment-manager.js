const BASE_URL = window.BASE_URL || '';

document.addEventListener('DOMContentLoaded', () => {
    initAssignmentForm();
    initFilters();
    showSessionMessages();
});

function initAssignmentForm() {
    const form = document.getElementById('assignmentForm');
    if (!form) return;

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        
        if (!validateAssignmentForm()) {
            return;
        }

        const formData = new FormData(form);
        const submitBtn = document.getElementById('submitBtn');
        const originalText = submitBtn.textContent;
        
        submitBtn.disabled = true;
        submitBtn.textContent = 'Saving...';
        
        try {
            const response = await fetch(`${BASE_URL}/api/assignment-handler.php`, {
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

function validateAssignmentForm() {
    const subjectId = document.getElementById('subject_id').value;
    const title = document.getElementById('title').value.trim();
    const dueDate = document.getElementById('due_date').value;

    if (!subjectId) {
        showAlert('Please select a course.', 'error');
        return false;
    }

    if (!title) {
        showAlert('Assignment title is required.', 'error');
        return false;
    }

    if (!dueDate) {
        showAlert('Due date is required.', 'error');
        return false;
    }

    const action = document.getElementById('form_action').value;
    if (action === 'create') {
        const dueDateObj = new Date(dueDate);
        const now = new Date();
        if (dueDateObj <= now) {
            showAlert('Due date must be in the future.', 'error');
            return false;
        }
    }

    return true;
}

function loadTopics(subjectId) {
    const topicSelect = document.getElementById('topic_id');
    if (!topicSelect) return;

    topicSelect.innerHTML = '<option value="">Loading topics...</option>';
    topicSelect.disabled = true;

    if (!subjectId) {
        topicSelect.innerHTML = '<option value="">No specific topic</option>';
        topicSelect.disabled = false;
        return;
    }
    
    fetch(`${BASE_URL}/api/get-topics.php?subject_id=${subjectId}`)
        .then(response => response.json())
        .then(data => {
            topicSelect.innerHTML = '<option value="">No specific topic</option>';
            
            if (data.success && data.topics && data.topics.length > 0) {
                data.topics.forEach(topic => {
                    const option = document.createElement('option');
                    option.value = topic.id;
                    option.textContent = topic.title;
                    topicSelect.appendChild(option);
                });
            }
            topicSelect.disabled = false;
        })
        .catch(error => {
            console.error('Error loading topics:', error);
            topicSelect.innerHTML = '<option value="">No specific topic</option>';
            topicSelect.disabled = false;
        });
}

function editAssignment(assignment) {
    const modal = document.getElementById('createAssignmentModal');
    const modalTitle = document.getElementById('assignmentModalTitle');
    const submitBtn = document.getElementById('submitBtn');
    const form = document.getElementById('assignmentForm');
    const subjectSelect = document.getElementById('subject_id');

    form.reset();

    document.getElementById('assignment_id').value = assignment.id;
    document.getElementById('subject_id').value = assignment.subject_id;
    document.getElementById('title').value = assignment.title;
    document.getElementById('description').value = assignment.description || '';
    
    const dueDate = new Date(assignment.due_date);
    const formattedDate = dueDate.toISOString().slice(0, 16);
    document.getElementById('due_date').value = formattedDate;
    
    document.getElementById('form_action').value = 'update';

    
    subjectSelect.disabled = true;
    subjectSelect.style.backgroundColor = '#f5f5f5';
    subjectSelect.style.cursor = 'not-allowed';

    
    loadTopics(assignment.subject_id);
    
    
    setTimeout(() => {
        document.getElementById('topic_id').value = assignment.topic_id || '';
    }, 500);

    modalTitle.textContent = 'Edit Assignment';
    submitBtn.textContent = 'Update Assignment';

    const bsModal = new bootstrap.Modal(modal);
    bsModal.show();
}

function initFilters() {
    const statusFilter = document.getElementById('statusFilter');
    const searchInput = document.getElementById('searchInput');
    
    if (!statusFilter && !searchInput) return;

    function filterAssignments() {
        const statusValue = statusFilter ? statusFilter.value : '';
        const searchTerm = searchInput ? searchInput.value.toLowerCase() : '';
        const container = document.getElementById('assignmentsContainer');
        const cards = container.querySelectorAll('.assignment-card');
        const noResults = document.getElementById('noResults');
        let visibleCount = 0;

        cards.forEach(card => {
            const status = card.dataset.status || '';
            const searchText = card.dataset.search || '';
            
            const matchesStatus = !statusValue || status === statusValue;
            const matchesSearch = !searchTerm || searchText.includes(searchTerm);

            if (matchesStatus && matchesSearch) {
                card.style.display = 'block';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });

        if (visibleCount === 0) {
            container.style.display = 'none';
            noResults.style.display = 'block';
        } else {
            container.style.display = 'grid';
            noResults.style.display = 'none';
        }
    }

    if (statusFilter) {
        statusFilter.addEventListener('change', filterAssignments);
    }

    if (searchInput) {
        let searchTimeout;
        searchInput.addEventListener('input', () => {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(filterAssignments, 300);
        });
    }
}

function showAlert(message, type) {
    const existingAlert = document.querySelector('.alert-floating');
    if (existingAlert) {
        existingAlert.remove();
    }

    const alert = document.createElement('div');
    alert.className = `alert alert-${type} alert-floating`;
    alert.textContent = message;
    alert.style.cssText = `
        position: fixed;
        top: 80px;
        right: 30px;
        z-index: 9999;
        min-width: 300px;
        padding: 16px 24px;
        border-radius: 12px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        animation: slideInRight 0.3s ease;
    `;

    document.body.appendChild(alert);

    setTimeout(() => {
        alert.style.animation = 'slideOutRight 0.3s ease';
        setTimeout(() => alert.remove(), 300);
    }, 4000);
}

function showSessionMessages() {
    const message = document.querySelector('.alert');
    if (message) {
        setTimeout(() => {
            message.style.opacity = '0';
            setTimeout(() => message.remove(), 300);
        }, 5000);
    }
}


const assignmentModal = document.getElementById('createAssignmentModal');
if (assignmentModal) {
    assignmentModal.addEventListener('hidden.bs.modal', function () {
        const form = document.getElementById('assignmentForm');
        const modalTitle = document.getElementById('assignmentModalTitle');
        const submitBtn = document.getElementById('submitBtn');
        const subjectSelect = document.getElementById('subject_id');
        
        form.reset();
        document.getElementById('assignment_id').value = '';
        document.getElementById('form_action').value = 'create';
        modalTitle.textContent = 'Create New Assignment';
        submitBtn.textContent = 'Create Assignment';
        
        
        subjectSelect.disabled = false;
        subjectSelect.style.backgroundColor = '';
        subjectSelect.style.cursor = '';
        
        
        const topicSelect = document.getElementById('topic_id');
        topicSelect.innerHTML = '<option value="">No specific topic</option>';
        topicSelect.disabled = false;
    });
}


const style = document.createElement('style');
style.textContent = `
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
`;
document.head.appendChild(style);