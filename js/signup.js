document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("signupForm");

    if (!form) return;

    form.addEventListener("submit", function (e) {
        e.preventDefault();

        const formData = new FormData(form);

        fetch("php/signup.php", {
            method: "POST",
            body: formData
        })
        .then(async res => {
            if (!res.ok) throw new Error("Server error");
            const data = await res.json();
            
            if (data.status === "success") {
                showModal("successModal", data.message, true, 3000);
                form.reset(); // clear form fields
                closeRegisterModal(); // optionally close the registration modal
                openLogin();
            } else {
                showModal("errorModal", data.message, true, 3000);
            }
        })
        .catch(err => {
            console.error("AJAX Error:", err);
            showModal("errorModal", "Something went wrong while submitting the form.", true, 3000);
        });
    });

    window.showModal = function (id, message = "", autoClose = false, delay = 3000) {
        const modal = document.getElementById(id);
        if (!modal) return;

        modal.style.display = "flex";

        const msgElement = modal.querySelector("p");
        if (msgElement) msgElement.textContent = message;

        if (autoClose) {
            setTimeout(() => {
                modal.style.display = "none";
            }, delay);
        }
    };

    window.closeRegisterModal = function () {
        const modal = document.getElementById("signupModal");
        if (modal) modal.style.display = "none";
    };

     window.openLogin = function () {
        const modal = document.getElementById("loginModal");
        if (modal) modal.style.display = "flex";
    };

});