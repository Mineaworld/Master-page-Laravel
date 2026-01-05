# Master page - Midterm Project

A Laravel web application built for the Laravel midterm project. This platform provides 3 pages including resources and services for independent entrepreneurs and startup founders to build successful digital businesses.

## About This Project

This project was developed as a midterm assignment for a Laravel web development class. It demonstrates fundamental Laravel concepts including routing, controllers, Blade templating, and asset management using Vite and Tailwind CSS.

### Features

-   **Multi-page Website**: Home, About, Blog, and Contact pages
-   **Responsive Design**: Mobile-friendly layout using Tailwind CSS
-   **Modern UI**: Gradient backgrounds, animations, and clean typography
-   **Contact Form**: Contact page with form handling
-   **Service Showcase**: Displays MVP development, SaaS strategies, and marketing services
-   **Statistics Dashboard**: Visual representation of project metrics

## Tech Stack

-   **Backend**: Laravel 12 (PHP 8.2+)
-   **Frontend**: Blade Templates, Tailwind CSS v4
-   **Build Tool**: Vite
-   **Package Manager**: Composer, npm

## Prerequisites

-   PHP 8.2 or higher
-   Composer
-   Node.js and npm
-   Web server (Apache/Nginx) or PHP built-in server

## Installation

1. **Clone the repository**

    ```bash
    git clone https://github.com/Mineaworld/Master-page-Laravel.git
    cd midterm-project
    ```

2. **Install PHP dependencies**

    ```bash
    composer install
    ```

3. **Install Node dependencies**

    ```bash
    npm install
    ```

4. **Environment setup**

    ```bash
    cp .env.example .env
    php artisan key:generate
    ```

5. **Build frontend assets**

    ```bash
    npm run build
    ```

6. **Run the development server**

    ```bash
    php artisan serve
    ```

7. **Access the application**
   Open your browser and visit `http://localhost:8000`

## Project Structure

```
midterm-project/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       └── PagesController.php    # Main page controller
│   └── Models/
│       └── User.php                    # User model
├── config/                             # Application configuration
├── database/
│   ├── migrations/                     # Database migrations
│   └── seeders/                        # Database seeders
├── public/                             # Public assets
├── resources/
│   ├── css/
│   │   └── app.css                     # Tailwind styles
│   ├── views/
│   │   ├── layouts/                    # Blade layouts
│   │   │   ├── master.blade.php
│   │   │   ├── header.blade.php
│   │   │   └── footer.blade.php
│   │   ├── home.blade.php              # Home page
│   │   ├── about.blade.php             # About page
│   │   ├── blog.blade.php              # Blog page
│   │   ├── contact.blade.php           # Contact page
│   │   └── welcome.blade.php           # Default Laravel welcome page
│   └── js/
│       └── app.js                      # JavaScript assets
└── routes/
    └── web.php                         # Web routes
```

## Routes

| Route      | Method   | Description                         |
| ---------- | -------- | ----------------------------------- |
| `/`        | GET      | Homepage with services and features |
| `/about`   | GET      | About page                          |
| `/blog`    | GET      | Blog page                           |
| `/contact` | GET/POST | Contact page with form              |

## Development Commands

### Development Mode

```bash
# Run development server
php artisan serve

# Watch for asset changes
npm run dev
```

### Build for Production

```bash
# Build optimized assets
npm run build
```

### Clear Cache

```bash
# Clear application cache
php artisan cache:clear

# Clear config cache
php artisan config:clear

# Clear view cache
php artisan view:clear
```

## Pages Overview

### Home Page

-   Hero section with call-to-action
-   Premium services showcase (MVP Development, SaaS Strategies, Product Marketing)
-   Why Choose IndieHacker features
-   Impact statistics
-   Call-to-action section

### About Page

-   Information about the platform
-   Mission and vision
-   Team and community information

### Blog Page

-   Blog posts and articles
-   Topics related to indie hacking and entrepreneurship

### Contact Page

-   Contact form for user inquiries
-   Form submission handling via POST request

## Learning Outcomes

This project demonstrates proficiency in:

-   Laravel routing and controllers
-   Blade templating and layout inheritance
-   Tailwind CSS for responsive design
-   Vite for asset compilation
-   Laravel Artisan commands
-   Project structure and organization

## Resources

-   [Laravel Documentation](https://laravel.com/docs)
-   [Tailwind CSS Documentation](https://tailwindcss.com/docs)
-   [Vite Documentation](https://vitejs.dev/guide/)

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
