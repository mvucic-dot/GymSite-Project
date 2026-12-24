# 🏋️ GymSite – Fitness Website

A modern, responsive fitness website built with **Laravel, PHP, Bootstrap 5, and Vite**.

GymSite is designed for gyms, fitness centers, personal trainers, and fitness businesses that want a professional online presence where potential clients can explore services, discover training programs, compare membership plans, meet trainers, and get in touch.

The project focuses on clean design, reusable Blade layouts, responsive components, and Laravel's MVC architecture.

---

## 📸 Screenshots

Here are some previews of the GymSite website.

### Home Page

![GymSite Home Page](screenshots/home.PNG)

### Programs Page

![GymSite Programs Page](screenshots/programs.PNG)

### Pricing Page

![GymSite Pricing Page](screenshots/pricing.PNG)

### Trainers Page

![GymSite Trainers Page](screenshots/trainers.PNG)

### Contact Page

![GymSite Contact Page](screenshots/contact.PNG)

---

## 🚀 Technologies Used

The project is built using the following technologies:

| Technology  | Purpose                                               |
| ----------- | ----------------------------------------------------- |
| PHP         | Server-side programming language                      |
| Laravel     | PHP framework and MVC architecture                    |
| Blade       | Laravel templating engine                             |
| Bootstrap 5 | Responsive layouts and UI components                  |
| HTML5       | Website structure                                     |
| CSS3        | Styling and visual customization                      |
| JavaScript  | Client-side functionality                             |
| Vite        | Frontend asset bundling and development               |
| NPM         | Frontend package management                           |
| MySQL       | Database technology for planned backend functionality |

---

## ✨ Website Features

GymSite provides a structured website experience for fitness businesses.

### 🏠 Home Page

- Professional homepage introducing the gym.
- Clear presentation of the business.
- Call-to-action buttons directing visitors to other sections.
- Navigation to the main website pages.

### 💪 Programs Page

- Dedicated page for presenting fitness programs.
- Space to showcase different training categories.
- Opportunity to describe available workout options.

### 💳 Pricing Page

- Membership pricing presentation.
- Different pricing plans for potential customers.
- Clear presentation of membership options.

### 👨‍🏫 Trainers Page

- Dedicated section for introducing personal trainers.
- Opportunity to showcase trainer profiles and expertise.
- Professional presentation of the fitness team.

### 📩 Contact Page

- Contact information section.
- Address, phone number, and email presentation.
- Business opening hours.
- Contact form with the following fields:
  - Full Name
  - Email Address
  - Phone Number
  - Subject
  - Message

_Note: The contact form is currently a frontend component. Backend message processing and database integration can be added in a future development stage._

---

## 🎯 Who Can Benefit From GymSite?

GymSite can serve as a website foundation for:

- Commercial gyms and fitness centers.
- Personal trainers.
- CrossFit studios.
- Yoga and Pilates studios.
- Group fitness businesses.
- Sports and wellness centers.

### Business Benefits

A professional website helps fitness businesses:

- Establish a recognizable online presence.
- Present their services and training programs.
- Display membership plans and pricing.
- Introduce trainers and their qualifications.
- Provide customers with accessible contact information.
- Generate potential customer inquiries.
- Build trust with prospective members.
- Promote their services and attract new clients.

The website structure can be customized with each business's branding, colors, images, content, and services.

---

## 🛠️ Technical Implementation

### Laravel MVC Architecture

The project follows Laravel's Model-View-Controller architecture.

- **Models:** Can be used for managing application data.
- **Views:** Blade templates responsible for displaying website content.
- **Controllers:** Handle page requests and return the appropriate views.

### Blade Templating

The website uses a shared Blade layout to maintain a consistent design across all pages.

Features include:

- Reusable navigation.
- Shared header and footer.
- Dynamic page titles.
- Content sections using Blade directives.
- Individual page templates extending the main layout.

### Routing

Website pages are managed through Laravel routes and the `HomeController`.

Current routes:

| Page     | URL         |
| -------- | ----------- |
| Home     | `/`         |
| Programs | `/programs` |
| Pricing  | `/pricing`  |
| Trainers | `/trainers` |
| Contact  | `/contact`  |

### Frontend Assets

Vite is used to manage frontend assets.

Bootstrap 5 is integrated through NPM, with CSS and JavaScript loaded through Laravel's Vite integration.

---

## 📁 Project Structure

```text
GymSite/
│
├── app/
│   └── Http/
│       └── Controllers/
│           └── HomeController.php
│
├── resources/
│   ├── css/
│   │   └── app.css
│   │
│   ├── js/
│   │   └── app.js
│   │
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php
│       │
│       ├── home.blade.php
│       ├── programs.blade.php
│       ├── pricing.blade.php
│       ├── trainers.blade.php
│       └── contact.blade.php
│
├── routes/
│   └── web.php
│
├── public/
├── screenshots/
├── package.json
├── composer.json
└── vite.config.js
```

---

## ⚙️ Installation and Setup

Follow these steps to run GymSite locally.

### 1. Clone the repository

```bash
git clone YOUR_REPOSITORY_URL
```

### 2. Navigate to the project directory

```bash
cd GymSite
```

### 3. Install PHP dependencies

```bash
composer install
```

### 4. Install frontend dependencies

```bash
npm install
```

### 5. Configure environment variables

Copy the example environment file:

```bash
cp .env.example .env
```

Generate the application key:

```bash
php artisan key:generate
```

Configure your database settings in the `.env` file if database functionality is required.

### 6. Start the Laravel development server

```bash
php artisan serve
```

### 7. Start Vite

Open another terminal and run:

```bash
npm run dev
```

Open the website in your browser:

```text
http://127.0.0.1:8000
```

---

## 📱 Responsive Design

GymSite uses Bootstrap 5's responsive grid system and components to provide a consistent experience across:

- Desktop computers.
- Laptops.
- Tablets.
- Mobile devices.

---

## 🔮 Future Improvements

Potential future development includes:

- Functional contact form with Laravel validation.
- Database integration for contact messages.
- Admin dashboard for managing website content.
- Dynamic program and trainer management.
- Membership registration.
- Online membership payments.
- Customer accounts and authentication.
- Email notifications.
- Google Maps integration.

---

## 📌 Project Status

**Status:** Frontend development in progress.

The main website structure, shared Blade layout, navigation, Bootstrap integration, and core website pages are being developed.

Backend functionality and database-driven features can be introduced in subsequent development stages.

---

## 👩‍💻 Author

**GymSite – Fitness Website**

Developed as a Laravel learning and portfolio project, with the goal of creating a reusable website solution for fitness businesses.

---

⭐ If you find this project useful, feel free to explore it and use it as inspiration for your own fitness website.
