/**
 * Dreamline Express - Laravel MongoDB Production Engine
 * Updated: February 12, 2026
 */

// --- 1. CONFIGURATION ---
const BASE_URL = 'http://127.0.0.1:8000';
const PRICING = { VIP: 1500, BUSINESS: 1000, NORMAL: 800 };
window.selectedSeats = []; 

const getHeaders = () => ({
    'Content-Type': 'application/json',
    'Accept': 'application/json',
    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
});

/**
 * Navigation Engine
 */
window.goToStep = (step) => {
    document.querySelectorAll('[id^="step"]').forEach(el => el.style.display = 'none');
    const target = document.getElementById(`step${step}`);
    if (target) {
        target.style.display = 'block';
        if (step === 2) window.renderBusGrid();
        window.scrollTo(0, 0);
    }
};

// --- 2. VALIDATION LOGIC ---

window.validateStep1 = () => {
    const from = document.getElementById('from').value;
    const to = document.getElementById('to').value;
    const date = document.getElementById('date').value;
    const adultCount = parseInt(document.getElementById('adultCount').value) || 0;

    if (!from || !to) return alert("Please select both Departure and Destination.");
    if (from === to) return alert("Departure and Destination cannot be the same.");
    if (!date) return alert("Please select a travel date.");
    if (adultCount < 1) return alert("At least one adult passenger is required.");

    window.goToStep(2);
};

window.validateSeats = () => {
    const adults = parseInt(document.getElementById('adultCount').value) || 0;
    const kids = parseInt(document.getElementById('kidsCount').value) || 0;
    const totalRequired = adults + kids;
    
    if (window.selectedSeats.length === 0) return alert("Please select your seats on the bus.");
    if (window.selectedSeats.length !== totalRequired) {
        return alert(`Selection Mismatch: You need ${totalRequired} seats, but selected ${window.selectedSeats.length}.`);
    }

    window.goToStep(3);
};

// --- 3. BUS GRID ENGINE (OPTIMISTIC RENDERING) ---

window.renderBusGrid = async () => {
    const grid = document.getElementById('seatGrid');
    if (!grid) return;

    // RESET: Clear previous selections and grid
    window.selectedSeats = [];
    window.calculateTotal();
    grid.innerHTML = ''; 

    // STEP A: RENDER ALL SEATS IMMEDIATELY
    for (let i = 1; i <= 40; i++) {
        const seat = document.createElement('div');
        const type = (i <= 8) ? 'vip' : (i <= 20) ? 'business' : 'normal';
        seat.className = `seat ${type}`;
        seat.id = `seat-${i}`; 
        seat.innerText = i;
        seat.onclick = () => window.toggleSeat(seat, i, type.toUpperCase());
        grid.appendChild(seat);
    }

    // STEP B: FETCH BOOKED DATA IN THE BACKGROUND
    try {
        const from = document.getElementById('from').value;
        const to = document.getElementById('to').value;
        const date = document.getElementById('date').value;
        const time = document.getElementById('travelTime').value;

        const url = `${BASE_URL}/api/booked-seats?from=${encodeURIComponent(from)}&to=${encodeURIComponent(to)}&date=${date}&time=${time}`;
        
        const response = await fetch(url, { 
            method: 'GET', 
            headers: getHeaders() 
        });

        if (!response.ok) throw new Error("Database sync failed");

        const bookedSeats = await response.json();
        
        // STEP C: UPDATE TAKEN SEATS
        bookedSeats.forEach(seatNum => {
            // Force seatNum to string to avoid ID errors
            const cleanId = `seat-${seatNum}`;
            const seatEl = document.getElementById(cleanId);
            if (seatEl) {
                seatEl.classList.add('booked');
                seatEl.classList.remove('selected'); // Safety
                seatEl.onclick = null; 
                seatEl.style.cursor = "not-allowed";
                seatEl.title = "Already Taken";
                seatEl.innerHTML = `<i class="fas fa-times" style="font-size:0.5rem; opacity:0.5;"></i><br>${seatNum}`;
            }
        });

    } catch (err) {
        console.error("Connection Error:", err);
        const offlineNotice = document.createElement('div');
        offlineNotice.style = "grid-column: 1/-1; color:#ef4444; text-align:center; padding:10px; font-size:0.8rem; background:rgba(239,68,68,0.1); border-radius:8px;";
        offlineNotice.innerHTML = `<i class="fas fa-plug"></i> <strong>Backend Offline</strong><br><small>Make sure 'php artisan serve' is active.</small>`;
        grid.prepend(offlineNotice);
    }
};

window.toggleSeat = (el, num, type) => {
    const adults = parseInt(document.getElementById('adultCount').value) || 0;
    const kids = parseInt(document.getElementById('kidsCount').value) || 0;
    const totalMax = adults + kids;
    
    const idx = window.selectedSeats.findIndex(s => s.id === num);

    if (idx > -1) {
        window.selectedSeats.splice(idx, 1);
        el.classList.remove('selected');
    } else if (window.selectedSeats.length < totalMax) {
        window.selectedSeats.push({ id: num, price: PRICING[type] });
        el.classList.add('selected');
    } else {
        alert(`Limit reached! You can only select ${totalMax} seats.`);
    }
    window.calculateTotal();
};

window.calculateTotal = () => {
    const kidsCount = parseInt(document.getElementById('kidsCount').value) || 0;
    let sortedPrices = window.selectedSeats.map(s => s.price).sort((a, b) => a - b);
    let total = 0;
    
    for (let i = 0; i < sortedPrices.length; i++) {
        total += (i < kidsCount) ? (sortedPrices[i] * 0.5) : sortedPrices[i];
    }
    
    const displayTotal = document.getElementById('displayTotal');
    const displaySeats = document.getElementById('displaySeats');
    
    if (displayTotal) displayTotal.innerText = `KES ${total.toLocaleString()}`;
    if (displaySeats) displaySeats.innerText = window.selectedSeats.map(s => s.id).join(', ') || 'None';
};

// --- 4. FINAL SUBMISSION ---

window.finishBooking = async () => {
    const btn = document.querySelector('#step4 button');
    const originalText = btn ? btn.innerText : 'FINISH';

    const name = document.getElementById('passengerName').value.trim();
    const phone = document.getElementById('phoneNumber').value.trim();
    const mpesa = document.getElementById('mpesaCode').value.trim().toUpperCase();

    if (name.length < 3) return alert("Please enter the traveler's full name.");
    if (phone.length < 10) return alert("Please enter a valid M-Pesa phone number.");
    if (mpesa.length < 5) return alert("Please enter a valid M-Pesa Transaction Code.");

    // Loading State
    if (btn) { btn.disabled = true; btn.innerText = 'PROCESSING...'; }

    const cleanTotal = parseFloat(document.getElementById('displayTotal').innerText.replace(/[^\d.]/g, ''));

    const payload = { 
        name: name.toUpperCase(), 
        phone: phone, 
        from: document.getElementById('from').value,
        to: document.getElementById('to').value,
        date: document.getElementById('date').value,
        time: document.getElementById('travelTime').value,
        seats: window.selectedSeats.map(s => s.id.toString()),
        total: cleanTotal,
        mpesa_code: mpesa,
        adult_count: parseInt(document.getElementById('adultCount').value) || 0,
        kid_count: parseInt(document.getElementById('kidsCount').value) || 0,
        status: 'pending'
    };

    try {
        const response = await fetch(`${BASE_URL}/api/process-booking`, {
            method: 'POST',
            headers: getHeaders(),
            body: JSON.stringify(payload)
        });

        if (response.ok) {
            document.getElementById('tktName').innerText = payload.name; 
            document.getElementById('tktRef').innerText = `REF: ${mpesa}`;
            document.getElementById('tktRoute').innerText = `${payload.from} to ${payload.to}`;
            document.getElementById('tktDateTime').innerText = `${payload.date} | ${payload.time}`;
            document.getElementById('tktSeats').innerText = payload.seats.join(', ');
            
            const qrImg = document.getElementById('tktQR');
            qrImg.src = `https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=DREAMLINE|${mpesa}|${payload.name}`;
            
            window.goToStep(5);
        } else {
            const err = await response.json();
            alert("Booking Failed: " + (err.message || "Invalid transaction details."));
        }
    } catch (err) {
        alert("Server Error: Ensure Laravel is running at " + BASE_URL);
    } finally {
        if (btn) { btn.disabled = false; btn.innerText = originalText; }
    }
};

// --- 5. TICKET DOWNLOAD ---
window.downloadTicket = () => {
    const element = document.getElementById('printableTicket'); 
    const pName = document.getElementById('tktName').innerText || 'Ticket';
    const opt = {
        margin: 10,
        filename: `Dreamline_${pName}.pdf`,
        image: { type: 'jpeg', quality: 0.98 },
        html2canvas: { scale: 2 },
        jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' }
    };
    html2pdf().set(opt).from(element).save();
};

// --- 6. INITIALIZE ---
document.addEventListener('DOMContentLoaded', () => {
    const dateInput = document.getElementById('date');
    if (dateInput) {
        const today = new Date().toISOString().split('T')[0];
        dateInput.min = today;
        dateInput.value = today;
    }
});