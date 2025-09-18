document.addEventListener("DOMContentLoaded", function () {
    const loginForm = document.getElementById("loginForm");
    if (!loginForm) return;

    loginForm.addEventListener("submit", function (e) {
        e.preventDefault();

        const formData = new FormData(loginForm);

        fetch("php/login.php", {
            method: "POST",
            body: formData
        })
        .then(res => res.text())
        .then(text => {
            console.log("Raw login response:", text);

            try {
                const data = JSON.parse(text);

                if (data.status === "success") {
                    showModal("successModal", data.message, true, 1000);
                    setTimeout(() => {
                        window.location.href = data.redirect;
                    }, 1000);
                    closeLoginModal();
                } else {
                    showModal("errorModal", data.message, true, 3000);
                }

            } catch (err) {
                console.error("JSON Parse Error:", err);
                showModal("errorModal", "Invalid response format from server.");
            }
        })
        .catch(err => {
            console.error("AJAX Error:", err);
            showModal("errorModal", "Fetch error: could not reach server.");
        });
    });

    // Utility to close modal (optional)
    window.closeLoginModal = function () {
        const modal = document.getElementById("loginModal");
        if (modal) modal.style.display = "none";
    };
});
