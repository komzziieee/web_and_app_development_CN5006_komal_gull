
document.addEventListener("DOMContentLoaded", () => {
    initNavigation()
    initMap()
    initScrollAnimations()
    initFormValidation()
    initGalleryInteraction()
    initThemeToggle()
    initParallaxCards()
    initScrollScaleGallery()
})

function initThemeToggle() {
    const themeToggle = document.querySelector(".theme-toggle")

    const savedTheme = localStorage.getItem("theme")
    if (savedTheme) {
        document.documentElement.setAttribute("data-theme", savedTheme)
    } else if (window.matchMedia && window.matchMedia("(prefers-color-scheme: dark)").matches) {
        document.documentElement.setAttribute("data-theme", "dark")
    }

    if (themeToggle) {
        themeToggle.addEventListener("click", () => {
            const currentTheme = document.documentElement.getAttribute("data-theme")
            const newTheme = currentTheme === "dark" ? "light" : "dark"

            document.documentElement.setAttribute("data-theme", newTheme)
            localStorage.setItem("theme", newTheme)
        })
    }
}



function initNavigation() {
    const navToggle = document.querySelector(".nav-toggle")
    const nav = document.querySelector(".nav")
    const header = document.querySelector(".header")

    if (navToggle && nav) {
        navToggle.addEventListener("click", () => {
            const isActive = navToggle.classList.toggle("active")
            nav.classList.toggle("active")
            
            if (isActive) {
                document.body.classList.add("menu-open")
                document.body.style.overflow = "hidden"
            } else {
                document.body.classList.remove("menu-open")
                document.body.style.overflow = ""
            }
        })

        const navLinks = nav.querySelectorAll("a")
        navLinks.forEach((link) => {
            link.addEventListener("click", () => {
                navToggle.classList.remove("active")
                nav.classList.remove("active")
                document.body.classList.remove("menu-open")
                document.body.style.overflow = ""
            })
        })

        nav.addEventListener("click", (e) => {
            if (e.target === nav && nav.classList.contains("active")) {
                navToggle.classList.remove("active")
                nav.classList.remove("active")
                document.body.classList.remove("menu-open")
                document.body.style.overflow = ""
            }
        })

        let resizeTimer
        window.addEventListener("resize", () => {
            clearTimeout(resizeTimer)
            resizeTimer = setTimeout(() => {
                if (window.innerWidth > 968 && nav.classList.contains("active")) {
                    navToggle.classList.remove("active")
                    nav.classList.remove("active")
                    document.body.classList.remove("menu-open")
                    document.body.style.overflow = ""
                }
            }, 250)
        })
    }
    if (header) {
        let lastScroll = 0
        window.addEventListener("scroll", () => {
            const currentScroll = window.pageYOffset
            
            if (currentScroll > 50) {
                header.classList.add("scrolled")
            } else {
                header.classList.remove("scrolled")
            }
            
            lastScroll = currentScroll
        })
    }
}

function initMap() {
    const mapElement = document.getElementById("campus-map")
    const L = window.L

    if (mapElement && L) {
        const campusLat = 38.04078
        const campusLng = 23.8163

        const map = L.map("campus-map").setView([campusLat, campusLng], 15)

        L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
        }).addTo(map)
        const marker = L.marker([campusLat, campusLng]).addTo(map)

        marker
            .bindPopup("<strong>Metropolitan College Athens</strong><br>Excellence in Education<br>Athens, Greece")
            .openPopup()
    }
}



function initScrollAnimations() {
    const anchorLinks = document.querySelectorAll('a[href^="#"]')
    anchorLinks.forEach((link) => {
        link.addEventListener("click", function (e) {
            const href = this.getAttribute("href")

            if (href !== "#") {
                e.preventDefault()
                const target = document.querySelector(href)

                if (target) {
                    const headerHeight = document.querySelector(".header")?.offsetHeight || 0
                    const targetPosition = target.getBoundingClientRect().top + window.pageYOffset - headerHeight

                    window.scrollTo({
                        top: targetPosition,
                        behavior: "smooth",
                    })
                }
            }
        })
    })
}


function initFormValidation() {
    const registerForm = document.getElementById("register-form")

    if (registerForm) {
        registerForm.addEventListener("submit", (e) => {
            const password = document.getElementById("password").value
            const confirmPassword = document.getElementById("confirm_password").value

            if (password !== confirmPassword) {
                e.preventDefault()
                showFormError("Passwords do not match.")
                return false
            }
            if (password.length < 8) {
                e.preventDefault()
                showFormError("Password must be at least 8 characters.")
                return false
            }
        })
    }
    const loginForm = document.getElementById("login-form")
    if (loginForm) {
        loginForm.addEventListener("submit", (e) => {
            const identifier = document.getElementById("identifier").value.trim();
            const password = document.getElementById("password").value;
    
            if (!identifier || !password) {
                e.preventDefault();
                showFormError("Please fill in all fields.");
                return false;
            }
    
            if (identifier.includes('@') && !isValidEmail(identifier)) {
                e.preventDefault();
                showFormError("Please enter a valid email address or username.");
                return false;
            }
        });
    }
}

function showFormError(message) {
    const existingError = document.querySelector(".alert-error.js-error")
    if (existingError) {
        existingError.remove()
    }

    const errorDiv = document.createElement("div")
    errorDiv.className = "alert alert-error js-error"
    errorDiv.textContent = message

    const form = document.querySelector("form")
    if (form) {
        form.insertBefore(errorDiv, form.firstChild)
        errorDiv.scrollIntoView({ behavior: "smooth", block: "center" })
    }
}

function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/
    return emailRegex.test(email)
}

function initGalleryInteraction() {
    const gallery = document.querySelector(".card-gallery")
    const cards = document.querySelectorAll(".gallery-card")

    if (!gallery || cards.length === 0) return

    gallery.addEventListener("mousemove", (e) => {
        const rect = gallery.getBoundingClientRect()
        const x = (e.clientX - rect.left - rect.width / 2) / rect.width
        const y = (e.clientY - rect.top - rect.height / 2) / rect.height

        cards.forEach((card, index) => {
            const depth = (index - 1.5) * 0.5
            const moveX = x * 20 * depth
            const moveY = y * 15 * depth
            const rotateY = x * 5

            card.style.transform = `
        ${getBaseTransform(index)}
        translate(${moveX}px, ${moveY}px)
        rotateY(${rotateY}deg)
      `
        })
    })

    gallery.addEventListener("mouseleave", () => {
        cards.forEach((card, index) => {
            card.style.transform = getBaseTransform(index)
        })
    })

    cards.forEach((card, index) => {
        card.addEventListener("mouseenter", () => {
            cards.forEach((c) => {
                c.style.opacity = "0.6"
                c.style.filter = "blur(2px)"
            })
            card.style.opacity = "1"
            card.style.filter = "blur(0)"
        })

        card.addEventListener("mouseleave", () => {
            cards.forEach((c) => {
                c.style.opacity = "1"
                c.style.filter = "blur(0)"
            })
        })
    })
}

function getBaseTransform(index) {
    const transforms = [
        "translateX(-380px) translateZ(-150px) rotateY(25deg) rotateZ(-3deg)",
        "translateX(-150px) translateZ(-50px) rotateY(12deg) rotateZ(-1deg)",
        "translateX(50px) translateZ(50px) rotateY(-5deg) rotateZ(1deg)",
        "translateX(280px) translateZ(-100px) rotateY(-20deg) rotateZ(3deg)",
    ]
    return transforms[index] || ""
}


function initParallaxCards() {
    const gallery = document.querySelector(".card-gallery")
    const cards = document.querySelectorAll(".gallery-card")

    if (!gallery || cards.length === 0) return

    window.addEventListener("scroll", () => {
        const scrollY = window.pageYOffset
        const galleryRect = gallery.getBoundingClientRect()

        if (galleryRect.top < window.innerHeight && galleryRect.bottom > 0) {
            const progress = (window.innerHeight - galleryRect.top) / (window.innerHeight + galleryRect.height)

            cards.forEach((card, index) => {
                const direction = index % 2 === 0 ? 1 : -1
                const translateY = (progress - 0.5) * 30 * direction
                card.style.setProperty("--parallax-y", `${translateY}px`)
            })
        }
    })
}


function initScrollScaleGallery() {
    const scaleItems = document.querySelectorAll(".scroll-scale-item, .scroll-hero-item")

    if (scaleItems.length === 0) return


    const scaleObserver = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    const rect = entry.boundingClientRect
                    const viewportHeight = window.innerHeight
                    const elementCenter = rect.top + rect.height / 2
                    const viewportCenter = viewportHeight / 2
                    const distanceFromCenter = Math.abs(elementCenter - viewportCenter)
                    const maxDistance = viewportHeight / 2


                    entry.target.classList.add("scale-active")


                    const svgPaths = entry.target.querySelectorAll(".geo-path-animate")
                    svgPaths.forEach((path) => {
                        path.style.animation = "none"
                        path.offsetHeight 
                        path.style.animation = ""
                    })
                } else {
                    entry.target.classList.remove("scale-active")
                }
            })
        },
        {
            threshold: [0, 0.1, 0.2, 0.3, 0.4, 0.5, 0.6, 0.7, 0.8, 0.9, 1.0],
            rootMargin: "-10% 0px -10% 0px",
        },
    )

    scaleItems.forEach((item) => {
        scaleObserver.observe(item)
    })


    let ticking = false

    window.addEventListener("scroll", () => {
        if (!ticking) {
            window.requestAnimationFrame(() => {
                updateScrollScale()
                ticking = false
            })
            ticking = true
        }
    })

    function updateScrollScale() {
        const viewportHeight = window.innerHeight
        const viewportCenter = viewportHeight / 2

        scaleItems.forEach((item) => {
            const rect = item.getBoundingClientRect()
            const elementCenter = rect.top + rect.height / 2
            const distanceFromCenter = Math.abs(elementCenter - viewportCenter)
            const maxDistance = viewportHeight * 0.8

            
            let progress = 1 - distanceFromCenter / maxDistance
            progress = Math.max(0, Math.min(1, progress))

            
            const speed = Number.parseFloat(item.dataset.speed) || 1

            
            const minScale = 0.85
            const maxScale = 1
            const scale = minScale + progress * (maxScale - minScale) * speed


            const minOpacity = 0.5
            const maxOpacity = 1
            const opacity = minOpacity + progress * (maxOpacity - minOpacity)


            if (rect.bottom > 0 && rect.top < viewportHeight) {
                item.style.transform = `scale(${Math.min(scale, maxScale)})`
                item.style.opacity = Math.min(opacity, maxOpacity)
            }
        })
    }

    updateScrollScale()
}
const observerOptions = {
    threshold: 0.3,
    rootMargin: '0px 0px -100px 0px'
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('scale-active');
        }
    });
}, observerOptions);

document.querySelectorAll('.scroll-scale-item, .scroll-hero-item').forEach(item => {
    observer.observe(item);
});
