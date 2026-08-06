import "./bootstrap";

import Alpine from "alpinejs";

window.Alpine = Alpine;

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
