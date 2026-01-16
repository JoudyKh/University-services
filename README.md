University Services System 🎓

A comprehensive management system for university services built with the Laravel framework. This project aims to streamline access to academic resources, manage student affairs, and digitize campus services within a single, secure, and seamless platform.

✨ Core Features

Academic Resource Management: Organize and categorize course materials and references for easy student access.

Student Affairs Module: A centralized dashboard for managing academic student records and data.

Service Automation: Digitizes university service requests, significantly reducing paper-based administrative overhead.

Advanced RBAC: Robust Role-Based Access Control to distinguish between Students, Staff, and Administrators.

RESTful API Architecture: A clean API structure designed for scalability and integration with mobile applications.

🛠 Tech Stack

Backend: Laravel 10.x

Database: MySQL

Frontend: Blade Templates, Tailwind CSS / Vanilla JS

Architecture: MVC (Model-View-Controller) pattern

API Documentation: Postman / Swagger ready.

🚀 Installation & Setup

To get a local copy up and running, follow these steps:

Clone the Repository:

git clone [https://github.com/JoudyKh/University-services.git](https://github.com/JoudyKh/University-services.git)
cd University-services


Install Dependencies:

composer install
npm install && npm run dev


Environment Configuration:

Copy .env.example to .env.

Create a new database and update the DB credentials in the .env file.

php artisan key:generate


Database Migration & Seeding:

php artisan migrate --seed


Start Local Server:

php artisan serve


📂 Project Structure

This project follows standard Laravel conventions to ensure maintainability:

app/Http/Controllers: Logic for handling incoming requests.

app/Models: Eloquent ORM database relationship definitions.

routes/web.php & routes/api.php: Defined endpoints for web and mobile interfaces.

resources/views: User interfaces designed using Blade templates.

👩‍💻 Contribution

Contributions are welcome! If you have suggestions for improvement, please open an Issue or submit a Pull Request.

📧 Contact

Joudy Alkhatib - Email: joudyalkhatib38@gmail.com

GitHub: @JoudyKh

LinkedIn: Joudy Alkhatib

Developed as part of digital transformation solutions for academic service
