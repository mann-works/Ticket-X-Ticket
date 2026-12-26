import "./bootstrap";

import Alpine from "alpinejs";

window.Alpine = Alpine;

const allowedThemes = ["light", "dark", "cupcake", "dracula", "emerald", "dim"];

function applyTheme(theme) {
    const nextTheme = allowedThemes.includes(theme) ? theme : "light";

    document.documentElement.setAttribute("data-theme", nextTheme);
    document.documentElement.style.colorScheme =
        nextTheme === "dark" || nextTheme === "dracula" || nextTheme === "dim" ? "dark" : "light";

    try {
        localStorage.setItem("theme", nextTheme);
    } catch (error) {
        console.warn("Theme preference could not be saved.", error);
    }

    document.querySelectorAll("[data-theme-switcher]").forEach((switcher) => {
        switcher.value = nextTheme;
    });

    window.dispatchEvent(new CustomEvent("themechange", { detail: { theme: nextTheme } }));
}

let savedTheme = "light";

try {
    savedTheme = localStorage.getItem("theme") || "light";
} catch (error) {
    console.warn("Theme preference could not be loaded.", error);
}

applyTheme(savedTheme);

function synchronizeThemeSwitchers() {
    const currentTheme = document.documentElement.getAttribute("data-theme") || "light";

    document.querySelectorAll("[data-theme-switcher]").forEach((switcher) => {
        switcher.value = currentTheme;
    });
}

if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", synchronizeThemeSwitchers);
} else {
    synchronizeThemeSwitchers();
}

document.addEventListener("change", (event) => {
    if (event.target.matches("[data-theme-switcher]")) {
        applyTheme(event.target.value);
    }
});

Alpine.start();

// document.addEventListener("alpine:init", () => {
//     Alpine.store("cart", {
//         tickets: [],
//         total: 0,
//         quantity: 0,
//         add(newTicket) {
//             this.tickets.push(newTicket);
//             this.quantity++;
//             this.total += newTicket.price;
//             console.log(this.quantity);
//         },
//     });
// });
