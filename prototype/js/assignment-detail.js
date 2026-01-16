const BASE_URL = window.BASE_URL || '';

document.addEventListener('DOMContentLoaded', () => {
    initSubmissionForm();
    initGradeForm();
});


function initSubmissionForm() {
    const form = document.getElementById('submitAssignmentForm');
    if (!form) return;

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        
        const formData = new FormData(form);
        const submitBtn = document.getElementById('submitBtn');
        const originalText = submitBtn.innerHTML;
        
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="btn-icon">⏳</span> Submitting...';
        
        try {
            const response = await fetch(`${BASE_URL}/api/submission-handler.php`, {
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
                submitBtn.innerHTML = originalText;
            }
        } catch (error) {
            console.error('Submission error:', error);
            showAlert('An error occurred. Please try again.', 'error');
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        }
    });
}

function toggleEditMode() {
    const viewCard = document.getElementById('submissionViewCard');
    const formCard = document.getElementById('submissionFormCard');
    
    if (formCard.style.display === 'none') {
        formCard.style.display = 'block';
        if (viewCard) viewCard.style.display = 'none';
    } else {
        formCard.style.display = 'none';
        if (viewCard) viewCard.style.display = 'block';
    }
}


function viewSubmission(submission) {
    const modal = document.getElementById('gradeModal');
    if (!modal) return;
    
    document.getElementById('grade_submission_id').value = submission.id;
    document.getElementById('grade_student_id').value = submission.student_id;
    document.getElementById('student_name').textContent = 
        submission.username + ' (' + submission.email + ')';
    
    const textDisplay = document.getElementById('submission_text_display');
    if (submission.submission_text) {
        textDisplay.innerHTML = submission.submission_text.replace(/\n/g, '<br>');
    } else {
        textDisplay.innerHTML = '<em>Student marked assignment as submitted (no notes provided).</em>';
    }
    
    document.getElementById('grade').value = submission.grade || '';
    document.getElementById('feedback').value = submission.feedback || '';
    
    modal.classList.add('active');
}


function closeModal() {
    const modal = document.getElementById('gradeModal');
    if (modal) {
        modal.classList.remove('active');
    }
}






function updateGradePreview(grade) {
    const preview = document.getElementById('grade-preview');
    const gradeDisplay = document.getElementById('preview-grade');
    const status = document.getElementById('preview-status');
    
    if (!preview || !gradeDisplay || !status) {
        return;
    }
    
    if (grade === '' || grade === null) {
        preview.style.display = 'none';
        return;
    }
    
    const gradeNum = parseFloat(grade);
    const isPassing = gradeNum >= 5.0;
    
    gradeDisplay.textContent = gradeNum.toFixed(2);
    status.textContent = isPassing ? '✓ Passing' : '✗ Not Passing';
    status.style.backgroundColor = isPassing ? '#d1fae5' : '#fee2e2';
    status.style.color = isPassing ? '#065f46' : '#991b1b';
    preview.style.display = 'block';
}

function initGradeForm() {
    const form = document.getElementById('gradeForm');
    if (!form) return;

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        
        const grade = parseFloat(document.getElementById('grade').value);
        
        
        if (isNaN(grade)) {
            showAlert('Please enter a valid grade.', 'error');
            return;
        }
        
        if (grade < 0 || grade > 10) {
            showAlert('Grade must be between 0 and 10.', 'error');
            return;
        }

        const formData = new FormData(form);
        const submitBtn = form.querySelector('button[type="submit"]');
        const originalText = submitBtn.textContent;
        
        submitBtn.disabled = true;
        submitBtn.textContent = 'Saving...';
        
        try {
            const response = await fetch(`${BASE_URL}/api/submission-handler.php`, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: formData
            });

            const result = await response.json();

            if (result.success) {
                showAlert(result.message, 'success');
                closeModal();
                setTimeout(() => {
                    window.location.reload();
                }, 1500);
            } else {
                showAlert(result.message, 'error');
                submitBtn.disabled = false;
                submitBtn.textContent = originalText;
            }
        } catch (error) {
            console.error('Grade error:', error);
            showAlert('An error occurred. Please try again.', 'error');
            submitBtn.disabled = false;
            submitBtn.textContent = originalText;
        }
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
`;
document.head.appendChild(alertStyles);


document.addEventListener('click', (e) => {
    const modal = document.getElementById('gradeModal');
    if (modal && e.target === modal) {
        closeModal();
    }
});