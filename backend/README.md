🚀 Dreamline Express - Bus Booking EngineA high-performance bus reservation system built with Laravel 11, MongoDB, and Vanilla JavaScript. This system features optimistic UI rendering, real-time seat availability checks, and a comprehensive Admin Manifest portal.

✨ Key Features
Optimistic Seat Grid: Instant UI rendering of the 40-seat bus layout.
Smart Pricing: Automated fare calculation for VIP, Business, and Normal classes with 50% child discounts.
Laravel-MongoDB Integration: Leveraging the power of NoSQL for flexible booking storage.
Admin Dashboard: Secure portal for passenger manifest management, payment verification, and revenue tracking.
Ticket Engine: Auto-generation of boarding passes with unique QR codes.
PDF Export: Capability to download/print passenger lists for operations.

🛠️ Tech Stack
Frontend: HTML5, CSS3 (Inter Font), JavaScript (ES6+).
Backend: Laravel 11 (PHP 8.2+).
Database: MongoDB (via mongodb/laravel-mongodb driver).
Icons & UI: FontAwesome 6, Google Fonts.

⚙️ Installation Guide
1. Clone the RepositoryBashgit clone https://github.com/YOUR_USERNAME/dreamline-bus-booking.git
cd dreamline-bus-booking

2. Backend Setup (Laravel)Bashcomposer install
cp .env.example .env
php artisan key:generate

3. Database Configuration
Ensure your MongoDB service is running. Update your .env file:Code snippetDB_CONNECTION=mongodb
DB_HOST=127.0.0.1
DB_PORT=27017
DB_DATABASE=dreamline_db

4. Run the Servers
Start the Laravel development server:Bashphp artisan serve
The API will be available at http://127.0.0.1:8000

📡 API Endpoints
MethodEndpointDescriptionGET/api/get-routesFetches distinct From/To locationsGET/api/booked-seatsReturns taken seat IDs for a specific tripPOST/api/process-bookingValidates and saves a new reservationGET/api/admin/bookingsFetches full manifest for Admin DashboardPOST/api/verify-payment/{id}Marks a booking status as 'paid'📸 ScreenshotsTip: Replace these placeholders with actual screenshots of your work!Step 1: Route & Date SelectionStep 2: Interactive Bus Seat GridAdmin: Management Dashboard📄 LicenseThis project is open-source and available under the MIT License.How to use this:Create a new file in your project folder named README.md.Paste the content above into it.Save and commit:Bashgit add README.md

git commit -m "docs: add professional README"

git push origin main


