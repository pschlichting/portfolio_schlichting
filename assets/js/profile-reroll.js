// Reroll-Button und Profil-Info-Panels initialisieren.
document.addEventListener("DOMContentLoaded", function () {
    const rerollButton = document.getElementById("rerollButton");

    if (rerollButton) {
        let secondsLeft = 5;

        // Button beim Laden zuerst sperren.
        rerollButton.disabled = true;
        rerollButton.textContent = "Reroll available in " + secondsLeft + "s";

        // Countdown für den Reroll-Button.
        const countdown = window.setInterval(function () {
            secondsLeft--;

            if (secondsLeft > 0) {
                rerollButton.textContent = "Reroll available in " + secondsLeft + "s";
                return;
            }

            window.clearInterval(countdown);
            rerollButton.disabled = false;
            rerollButton.textContent = "Reroll Profile";
        }, 1000);

        // Seite neu laden, damit PHP ein neues Profilbild zieht.
        rerollButton.addEventListener("click", function () {
            rerollButton.disabled = true;
            rerollButton.textContent = "Rerolling...";
            window.location.reload();
        });
    }

    // Seitliche Tabs für Drop-Chancen und Session-Statistik.
    const tabButtons = document.querySelectorAll("[data-profile-panel]");
    const panels = {
        chances: document.getElementById("profileChancesPanel"),
        stats: document.getElementById("profileStatsPanel")
    };

    // Beim Klick immer nur ein Panel öffnen.
    tabButtons.forEach(function (button) {
        button.addEventListener("click", function () {
            const targetPanelName = button.dataset.profilePanel;
            const targetPanel = panels[targetPanelName];

            if (!targetPanel) {
                return;
            }

            const shouldOpen = targetPanel.hidden;

            Object.keys(panels).forEach(function (panelName) {
                if (panels[panelName]) {
                    panels[panelName].hidden = true;
                }
            });

            tabButtons.forEach(function (tabButton) {
                tabButton.classList.remove("active");
                tabButton.setAttribute("aria-expanded", "false");
            });

            if (shouldOpen) {
                targetPanel.hidden = false;
                button.classList.add("active");
                button.setAttribute("aria-expanded", "true");
            }
        });
    });
});
