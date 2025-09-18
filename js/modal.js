function openSignup() {
    const modal = document.getElementById("signupModal");
    if (!modal) return;

    modal.style.display = "flex";

    // Prevent background scroll when modal is open
    document.body.style.overflow = "hidden";

    // Close modal when clicking outside of modal content
    modal.addEventListener("click", function (event) {
        // Check if the click was on the modal itself, not the content
        if (event.target === modal) {
            closeSignup();
        }
    });
}

function closeSignup() {
    const modal = document.getElementById("signupModal");
    if (!modal) return;

    modal.style.display = "none";

    // Restore background scroll
    document.body.style.overflow = "auto";
}

function openModal() {
    document.getElementById("contactModal").style.display = "flex";
}
function closeModal() {
    document.getElementById("contactModal").style.display = "none";
}

function openLogin() {
    const modal = document.getElementById("loginModal");
    if (!modal) return;

    modal.style.display = "flex";

    // Prevent background scroll when modal is open
    document.body.style.overflow = "hidden";

    // Close modal when clicking outside of modal content
    modal.addEventListener("click", function (event) {
        if (event.target === modal) {
            closeLogin();
        }
    });
}

function closeLogin() {
    const modal = document.getElementById("loginModal");
    if (!modal) return;

    modal.style.display = "none";

    // Restore background scroll when modal is closed
    document.body.style.overflow = "auto";
}