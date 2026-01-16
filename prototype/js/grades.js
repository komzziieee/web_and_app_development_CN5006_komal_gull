

const BASE_URL = window.BASE_URL || '';

function viewCourseDetails(subjectId) {
    const modal = document.getElementById('courseDetailsModal');
    const modalBody = modal.querySelector('.modal-body');
    
    
    modal.classList.add('active');
    modalBody.innerHTML = `
        <div class="loading-spinner">
            <div class="spinner"></div>
            <p>Loading course details...</p>
        </div>
    `;
    
    
    fetch(`${BASE_URL}/api/get-course-grade-handler.php?subject_id=${subjectId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                displayCourseDetails(data.course);
            } else {
                showError(data.message || 'Failed to load course details');
            }
        })
        .catch(error => {
            console.error('Error fetching course details:', error);
            showError('Error loading course details. Please try again.');
        });
}

function displayCourseDetails(course) {
    const modalBody = document.querySelector('#courseDetailsModal .modal-body');
    
    let assignmentsHTML = '';
    
    if (course.assignments && course.assignments.length > 0) {
        assignmentsHTML = '<div class="assignments-detail-list">';
        
        course.assignments.forEach(assignment => {
            const hasSubmission = assignment.submission_id !== null;
            const grade = assignment.grade ? parseFloat(assignment.grade) : null;
            
            let gradeDisplay = '';
            let gradeClass = '';
            
            if (!hasSubmission) {
                gradeDisplay = '<span class="not-submitted">Not submitted</span>';
                gradeClass = 'not-submitted';
            } else if (grade === null) {
                gradeDisplay = '<span class="not-graded">Not graded yet</span>';
                gradeClass = 'pending';
            } else {
                gradeDisplay = `${grade.toFixed(2)}/10`;
                gradeClass = grade >= 5 ? 'grade-pass' : 'grade-fail';
            }
            
            const dueDate = new Date(assignment.due_date);
            const formattedDate = dueDate.toLocaleDateString('en-US', {
                year: 'numeric',
                month: 'short',
                day: 'numeric'
            });
            
            assignmentsHTML += `
                <div class="assignment-detail-card">
                    <div class="assignment-detail-header">
                        <h5>${escapeHtml(assignment.title)}</h5>
                        <span class="assignment-grade-badge ${gradeClass}">
                            ${gradeDisplay}
                        </span>
                    </div>
                    <div class="assignment-meta">
                        <span>📅 Due: ${formattedDate}</span>
                        ${hasSubmission && assignment.submitted_at ? 
                            `<span>✓ Submitted: ${new Date(assignment.submitted_at).toLocaleDateString('en-US', {month: 'short', day: 'numeric'})}</span>` : ''}
                    </div>
                </div>
            `;
        });
        
        assignmentsHTML += '</div>';
    } else {
        assignmentsHTML = '<p class="no-data">No assignments in this course yet.</p>';
    }

    const finalGrade = course.final_grade ? parseFloat(course.final_grade).toFixed(2) : null;
    const gradeClass = finalGrade && finalGrade >= 5 ? 'grade-pass' : 'grade-fail';
    
    modalBody.innerHTML = `
        <div class="course-details-content">
            <div class="course-info-section">
                <div class="course-info-header">
                    <div class="course-icon-large">📚</div>
                    <div>
                        <h3>${escapeHtml(course.code)} - ${escapeHtml(course.title)}</h3>
                    </div>
                </div>
                <div class="course-stats">
                    <div class="stat-item">
                        <span class="stat-label">Final Grade:</span>
                        <span class="stat-value ${gradeClass}">
                            ${finalGrade ? finalGrade + '/10' : 'N/A'}
                        </span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-label">Assignments:</span>
                        <span class="stat-value">${course.assignments.length}</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-label">Graded:</span>
                        <span class="stat-value">${course.graded_count}</span>
                    </div>
                </div>
            </div>
            
            <div class="assignments-section">
                <h4>Assignment Grades</h4>
                ${assignmentsHTML}
            </div>
        </div>
    `;
}


function showError(message) {
    const modalBody = document.querySelector('#courseDetailsModal .modal-body');
    modalBody.innerHTML = `
        <div class="error-message">
            <p>${escapeHtml(message)}</p>
        </div>
    `;
}

function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.remove('active');
    }
}


function escapeHtml(text) {
    const map = {
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    };
    return String(text).replace(/[&<>"']/g, m => map[m]);
}

document.addEventListener('DOMContentLoaded', function() {
    
    document.addEventListener('click', (e) => {
        const modal = document.getElementById('courseDetailsModal');
        if (modal && e.target.classList.contains('modal-overlay')) {
            closeModal('courseDetailsModal');
        }
    });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            const modal = document.getElementById('courseDetailsModal');
            if (modal && modal.classList.contains('active')) {
                closeModal('courseDetailsModal');
            }
        }
    });
});