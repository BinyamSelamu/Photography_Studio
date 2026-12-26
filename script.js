
// =================================
// 1. MOBILE NAVIGATION
// =================================

const menuToggle = document.getElementById("menuToggle");
const navLinks = document.getElementById("navLinks");

if (menuToggle && navLinks) {

    menuToggle.addEventListener("click", function () {

        navLinks.classList.toggle("active");

        const isOpen = navLinks.classList.contains("active");

        menuToggle.setAttribute("aria-expanded", isOpen);

        menuToggle.textContent = isOpen ? "✕" : "☰";

    });

    // Close navigation after clicking a link
    document.querySelectorAll(".nav-links a").forEach(function (link) {

        link.addEventListener("click", function () {

            navLinks.classList.remove("active");

            menuToggle.setAttribute("aria-expanded", "false");

            menuToggle.textContent = "☰";

        });

    });

}


// =================================
// 2. BOOKING FORM
// =================================

const bookingForm = document.getElementById("bookingForm");
const formMessage = document.getElementById("formMessage");

if (bookingForm) {

    bookingForm.addEventListener("submit", function (event) {

        event.preventDefault();

        const submitBtn = bookingForm.querySelector('button[type="submit"]');
        const originalText = submitBtn.textContent;

        // Show loading state
        submitBtn.textContent = "Sending...";
        submitBtn.disabled = true;

        // Collect form data
        const formData = new FormData(bookingForm);

        fetch("save_booking.php", {

            method: "POST",
            body: formData

        })

        .then(function (response) { return response.text(); })

        .then(function (result) {

            // Show success message
            formMessage.textContent = "✅ " + result;
            formMessage.style.color = "#c9a45c";
            bookingForm.reset();

        })

        .catch(function () {

            formMessage.textContent = "❌ Something went wrong. Please try again or call us directly.";
            formMessage.style.color = "#e74c3c";

        })

        .finally(function () {

            submitBtn.textContent = originalText;
            submitBtn.disabled = false;

        });

    });

}


// =================================
// 3. AUTOMATIC COPYRIGHT YEAR
// =================================

document.getElementById("year").textContent =
    new Date().getFullYear();


// =================================
// 4. PREVENT PAST BOOKING DATES
// =================================

const dateInput = document.getElementById("date");

if (dateInput) {

    const today = new Date();

    const localDate = new Date(
        today.getTime() - today.getTimezoneOffset() * 60000
    ).toISOString().split("T")[0];

    dateInput.min = localDate;

}


// =================================
// 5. PASSWORD SHOW / HIDE
// =================================

const togglePassword = document.getElementById("togglePassword");

if (togglePassword) {

    togglePassword.style.cssText =
        "cursor:pointer; margin-left:8px; font-size:16px; user-select:none;";

    togglePassword.addEventListener("click", function () {

        const passwordInput = document.getElementById("password");

        if (passwordInput) {

            passwordInput.type =
                passwordInput.type === "password" ? "text" : "password";

            togglePassword.textContent =
                passwordInput.type === "password" ? "👁️" : "🙈";

        }

    });

}

