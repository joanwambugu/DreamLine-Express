fetch('http://127.0.0.1:8000/api/all-bookings')
    .then(response => response.json())
    .then(data => {
        const tableBody = document.getElementById('booking-table-body');
        tableBody.innerHTML = ''; // Clear existing rows

        data.forEach(booking => {
            const row = `
                <tr class="border-b hover:bg-gray-50 transition">
                    <td class="p-3 font-medium text-gray-800">${booking.passenger_name || 'Anonymous'}</td>
                    <td class="p-3">${booking.from} → ${booking.to}</td>
                    <td class="p-3">
                        <span class="bg-blue-100 text-blue-700 px-2 py-1 rounded text-xs font-bold">
                            ${booking.seats.join(', ')}
                        </span>
                    </td>
                    <td class="p-3 text-green-600 font-semibold">KES ${booking.total_price}</td>
                    <td class="p-3 text-gray-500">${new Date(booking.created_at).toLocaleDateString()}</td>
                    <td class="p-3 text-center">
                        <button onclick="deleteBooking('${booking._id}')" 
                                class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-xs transition">
                            Delete
                        </button>
                    </td>
                </tr>
            `;
            tableBody.innerHTML += row;
        });
    })
    .catch(error => console.error('Error populating table:', error));