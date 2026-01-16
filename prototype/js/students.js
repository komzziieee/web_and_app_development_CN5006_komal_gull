const BASE_URL = window.BASE_URL || '';
function viewStudentDetails(studentId) {
    const modal = document.getElementById('studentDetailsModal');
    const modalBody = modal.querySelector('.modal-body');
    
    
    modal.classList.add('active');
    modalBody.innerHTML = `
        <div class="loading-spinner">
            <div class="spinner"></div>
            <p>Loading student details...</p>
        </div>
    `;
    
    
    fetch(`${BASE_URL}/api/get-student-details.php?student_id=${studentId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                
                displayStudentDetails(data.student);
            } else {
                showError(data.message || 'Failed to load student details');
            }
        })
        .catch(error => {
            console.log(error);
            
            console.error('Error fetching student details:', error);
            showError('Error loading student details. Please try again.');
        });
}


function displayStudentDetails(student) {
    const modalBody = document.querySelector('#studentDetailsModal .modal-body');
    
    
    let coursesHTML = '';
    
    if (student.courses && student.courses.length > 0) {
        coursesHTML = '<div class="courses-detail-list">';
        
        student.courses.forEach(course => {
            const finalGrade = course.final_grade ? parseFloat(course.final_grade).toFixed(2) : null;
            const gradeClass = finalGrade && finalGrade >= 5 ? 'grade-pass' : 'grade-fail';
            
            coursesHTML += `
                <div class="course-detail-card">
                    <div class="course-detail-header">
                        <h4>${escapeHtml(course.subject_code)} - ${escapeHtml(course.subject_title)}</h4>
                        <span class="course-final-grade ${gradeClass}">
                            ${finalGrade ? finalGrade + '/10' : 'N/A'}
                        </span>
                    </div>
                    <div class="course-detail-body">
            `;
            
            
            if (course.assignments && course.assignments.length > 0) {
                coursesHTML += '<h5>Assignment Grades:</h5><div class="assignments-list">';
                
                course.assignments.forEach(assignment => {
                    const grade = assignment.grade ? parseFloat(assignment.grade) : null;
            
                    const assignmentGradeClass = grade && grade >= 5 ? 'grade-pass' : 'grade-fail';
                    
            
                    const dueDate = new Date(assignment.due_date);
                    const formattedDate = dueDate.toLocaleDateString('en-US', {
                        year: 'numeric',
                        month: 'short',
                        day: 'numeric'
                    });
                    
                    coursesHTML += `
                        <div class="assignment-grade-item">
                            <div class="assignment-info">
                                <span class="assignment-title">${escapeHtml(assignment.title)}</span>
                                <span class="assignment-meta">Due: ${formattedDate}</span>
                            </div>
                            <div class="assignment-grade ${assignmentGradeClass}">
                                ${grade !== null ? 
                                    `${grade.toFixed(2)}/10` : 
                                    '<span class="not-graded">Not graded</span>'}
                            </div>
                        </div>
                    `;
                });
                
                coursesHTML += '</div>';
            } else {
                coursesHTML += '<p class="no-data">No assignments in this course yet.</p>';
            }
            
            coursesHTML += `
                    </div>
                </div>
            `;
        });
        
        coursesHTML += '</div>';
    } else {
        coursesHTML = '<p class="no-data">Student is not enrolled in any courses yet.</p>';
    }
    
    
    const gpa = student.gpa ? parseFloat(student.gpa).toFixed(2) : null;
    const gpaClass = gpa && gpa >= 5 ? 'grade-pass' : 'grade-fail';
    
    
    modalBody.innerHTML = `
        <div class="student-details-content">
            <div class="student-info-section">
                <div class="student-info-header">
                    <div class="student-avatar-large">
                        ${student.username.charAt(0).toUpperCase()}
                    </div>
                    <div>
                        <h3>${escapeHtml(student.username)}</h3>
                        <p>${escapeHtml(student.email)}</p>
                    </div>
                </div>
                <div class="student-stats">
                    <div class="stat-item">
                        <span class="stat-label">Enrolled Courses:</span>
                        <span class="stat-value">${student.courses.length}</span>
                    </div>
                    ${gpa ? `
                    <div class="stat-item">
                        <span class="stat-label">Overall GPA:</span>
                        <span class="stat-value ${gpaClass}">${gpa}/10</span>
                    </div>
                    ` : ''}
                </div>
            </div>
            
            <div class="courses-section">
                <h4>Course Details & Grades</h4>
                ${coursesHTML}
            </div>
        </div>
    `;
}


function showError(message) {
    const modalBody = document.querySelector('#studentDetailsModal .modal-body');
    modalBody.innerHTML = `
        <div class="error-message">
            <p>${escapeHtml(message)}</p>
        </div>
    `;
}

/**
 * Close modal
 */
function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.remove('active');
    }
}

/**
 * Escape HTML to prevent XSS
 */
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

/**
 * Initialize search functionality
 */
function initializeSearch() {
    const searchInput = document.getElementById('studentSearchInput');
    
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase().trim();
            const tableRows = document.querySelectorAll('.students-table tbody tr');
            
            tableRows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        });
    }
}


function checkTableScroll() {
    const tableWrapper = document.querySelector('.table-responsive');
    
    if (tableWrapper) {
        const checkScroll = () => {
            const isScrollable = tableWrapper.scrollWidth > tableWrapper.clientWidth;
            if (isScrollable) {
                tableWrapper.classList.add('has-scroll');
            } else {
                tableWrapper.classList.remove('has-scroll');
            }
        };
        
        
        checkScroll();
        window.addEventListener('resize', checkScroll);
        
        
        tableWrapper.addEventListener('scroll', function() {
            if (this.scrollLeft > 10) {
                this.classList.remove('has-scroll');
            }
        });
    }
}

function initializeModalClose() {
    const modal = document.getElementById('studentDetailsModal');
    
    if (modal) {
        const overlay = modal.querySelector('.modal-overlay');
        if (overlay) {
            overlay.addEventListener('click', () => closeModal('studentDetailsModal'));
        }
        
        
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && modal.classList.contains('active')) {
                closeModal('studentDetailsModal');
            }
        });
    }
}


document.addEventListener('DOMContentLoaded', function() {
    initializeSearch();
    initializeModalClose();
    checkTableScroll();
});
