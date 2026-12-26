import "./bootstrap";

import Alpine from "alpinejs";

window.Alpine = Alpine;

document.addEventListener('DOMContentLoaded', () => {
    const themeSwitcher = document.getElementById('themeSwitcher');

    if (!themeSwitcher) return;

    const savedTheme = localStorage.getItem('theme') || 'light';

    document.documentElement.setAttribute('data-theme', savedTheme);
    themeSwitcher.value = savedTheme;

    themeSwitcher.addEventListener('change', (event) => {
        const theme = event.target.value;

        document.documentElement.setAttribute('data-theme', theme);
        localStorage.setItem('theme', theme);
    });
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
