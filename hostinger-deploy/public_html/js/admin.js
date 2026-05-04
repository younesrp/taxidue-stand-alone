// admin.js
// Affiche les réservations stockées dans localStorage
function afficherReservations() {
    const tableBody = document.querySelector('#reservationTable tbody');
    tableBody.innerHTML = '';
    const reservations = JSON.parse(localStorage.getItem('reservations') || '[]');
    reservations.forEach(res => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${res.name}</td>
            <td>${res.phone}</td>
            <td>${res.pickup}</td>
            <td>${res.destination}</td>
            <td>${res.datetime}</td>
            <td>${res.message}</td>
        `;
        tableBody.appendChild(row);
    });
}

document.addEventListener('DOMContentLoaded', afficherReservations);
