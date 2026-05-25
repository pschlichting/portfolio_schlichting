// Kontaktformular erst prüfen, wenn die Seite vollständig geladen ist.
document.addEventListener("DOMContentLoaded", function () {
    const contactForm = document.getElementById("contactForm");

    // Abbrechen, falls auf der aktuellen Seite kein Kontaktformular existiert.
    if (!contactForm) {
        return;
    }

    // Eingaben vor dem Absenden im Browser prüfen.
    contactForm.addEventListener("submit", function (event) {
        const name = document.getElementById("name").value.trim();
        const email = document.getElementById("email").value.trim();
        const message = document.getElementById("message").value.trim();
        const formMessage = document.getElementById("formMessage");

        formMessage.textContent = "";

        // Name darf nicht leer sein.
        if (name === "") {
            event.preventDefault();
            formMessage.textContent = "Please enter your name.";
            return;
        }

        // E-Mail muss grundsätzlich gültig aussehen.
        if (email === "" || !email.includes("@") || !email.includes(".")) {
            event.preventDefault();
            formMessage.textContent = "Please enter a valid email address.";
            return;
        }

        // Nachricht braucht eine Mindestlänge.
        if (message.length < 10) {
            event.preventDefault();
            formMessage.textContent = "Please enter a message with at least 10 characters.";
        }
    });
});
