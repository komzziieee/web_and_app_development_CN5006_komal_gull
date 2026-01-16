
const BASE_URL = window.BASE_URL || '';
document.addEventListener('DOMContentLoaded', () => {
    initSubjectForm()
    showSessionMessages()
})

function initSubjectForm() {
    const form = document.getElementById('subjectForm')
    if (!form) return

    form.addEventListener('submit', async (e) => {
        e.preventDefault()
        
        if (!validateSubjectForm()) {
            return
        }

        const formData = new FormData(form)
        const submitBtn = document.getElementById('submitBtn')
        const originalText = submitBtn.textContent
        
        submitBtn.disabled = true
        submitBtn.textContent = 'Saving...'
        
        try {
               const response = await fetch(`${BASE_URL}/api/subject-handler.php`, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: formData
            })

            const result = await response.json()

            if (result.success) {
                showAlert(result.message, 'success')
                setTimeout(() => {
                    window.location.reload()
                }, 1500)
            } else {
                showAlert(result.message, 'error')
                submitBtn.disabled = false
                submitBtn.textContent = originalText
            }
        } catch (error) {
            showAlert('An error occurred. Please try again.', 'error')
            submitBtn.disabled = false
            submitBtn.textContent = originalText
        }
    })
}

function validateSubjectForm() {
    const title = document.getElementById('title').value.trim()
    const code = document.getElementById('code').value.trim()


    if (!title) {
        showAlert('Course title is required.', 'error')
        return false
    }

    if (!code) {
        showAlert('Course code is required.', 'error')
        return false
    }

    return true
}

function editSubject(subject) {
    const modal = document.getElementById('createSubjectModal')
    const modalTitle = document.getElementById('subjectModalTitle')
    const submitBtn = document.getElementById('submitBtn')
    const form = document.getElementById('subjectForm')
    form.reset()
    document.getElementById('subject_id').value = subject.id
    document.getElementById('title').value = subject.title
    document.getElementById('code').value = subject.code
    document.getElementById('description').value = subject.description || ''
    document.getElementById('form_action').value = 'update'
    modalTitle.textContent = 'Edit Course'
    submitBtn.textContent = 'Update Course'
    const bsModal = new bootstrap.Modal(modal)
    bsModal.show()
}



function showAlert(message, type) {
    const existingAlert = document.querySelector('.alert-floating')
    if (existingAlert) {
        existingAlert.remove()
    }

    const alert = document.createElement('div')
    alert.className = `alert alert-${type} alert-floating`
    alert.textContent = message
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
    `

    document.body.appendChild(alert)

    setTimeout(() => {
        alert.style.animation = 'slideOutRight 0.3s ease'
        setTimeout(() => alert.remove(), 300)
    }, 4000)
}

function showSessionMessages() {
    const message = document.querySelector('.alert')
    if (message) {
        setTimeout(() => {
            message.style.opacity = '0'
            setTimeout(() => message.remove(), 300)
        }, 5000)
    }
}


document.getElementById('createSubjectModal')?.addEventListener('hidden.bs.modal', function () {
    const form = document.getElementById('subjectForm')
    const modalTitle = document.getElementById('subjectModalTitle')
    const submitBtn = document.getElementById('submitBtn')
    
    form.reset()
    document.getElementById('subject_id').value = ''
    document.getElementById('form_action').value = 'create'
    modalTitle.textContent = 'Create New Course'
    submitBtn.textContent = 'Create Course'
})


const style = document.createElement('style')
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
`
document.head.appendChild(style)