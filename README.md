# Blog Post Application

A complete, production-ready blog post application built with Laravel 12, featuring authentication, role-based access control, search, sorting, and comprehensive security features.

## Description

This is a modern, full-featured content management system designed to provide a seamless blogging experience. The application enables users to create, manage, and publish blog posts with a sophisticated role-based access control system. Authors can write and manage their own content, while administrators have full control over all posts. The system includes powerful search and sorting features, allowing readers to easily discover content, while rate limiting protects against abuse and ensures optimal performance.

The application demonstrates Laravel best practices including MVC architecture, policy-based authorization, form request validation, and comprehensive testing. It features a beautiful, responsive user interface with dark mode support, built with Tailwind CSS 4. With 44 passing tests covering all major functionality, this application is both reliable and maintainable.

## Features

### 🔐 Authentication & Authorization

-   User registration and login system
-   Role-based access control (Admin, Author)
-   Policy-based authorization for blog posts
-   Session-based authentication

### 📝 Blog Post Management

-   Create, read, update, and delete blog posts
-   Published/Draft status management
-   Auto-generated URL slugs
-   Rich content support

### 🔍 Search & Sort

-   Full-text search across post titles and content
-   Sort by title, creation date, or update date
-   Combine search and sorting filters
-   Case-insensitive search

### 🎨 Modern UI

-   Beautiful, responsive design with Tailwind CSS 4
-   Dark mode support
-   Gradient-based visual design
-   Smooth animations and transitions
-   Mobile-friendly interface

### 🛡️ Security Features

-   Rate limiting on posts listing page (60 requests/minute)
-   CSRF protection
-   SQL injection protection via Eloquent ORM
-   XSS protection via Blade templating
-   Authorization policies for all actions

### ✅ Testing

-   Comprehensive test suite with Pest PHP
-   44 passing tests covering:
    -   Authentication flows
    -   Blog post CRUD operations
    -   Search and sorting functionality
    -   Authorization rules
    -   Rate limiting

## Requirements

-   PHP 8.2.12 or higher
-   Composer
-   SQLite (default) or MySQL/PostgreSQL
-   Node.js and NPM (for frontend assets)

## Installation

1. **Clone the repository**

    ```bash
    git clone <repository-url>
    cd laravel_boost_sample
    ```

2. **Install PHP dependencies**

    ```bash
    composer install
    ```

3. **Install frontend dependencies**

    ```bash
    npm install
    ```

4. **Set up environment**

    ```bash
    cp .env.example .env
    php artisan key:generate
    ```

5. **Run migrations and seeders**

    ```bash
    php artisan migrate:fresh --seed
    ```

6. **Build frontend assets**

    ```bash
    npm run build
    # Or for development:
    npm run dev
    ```

7. **Start the development server**
    ```bash
    php artisan serve
    ```

## Default Credentials

After seeding, you can login with:

-   **Email:** `admin@example.com`
-   **Password:** `password`
-   **Role:** Admin

New users registered through the application will have the "author" role by default.

## Project Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Auth/
│   │   │   ├── LoginController.php
│   │   │   └── RegisterController.php
│   │   └── BlogPostController.php
│   ├── Middleware/
│   │   └── RedirectIfAuthenticated.php
│   └── Requests/
│       ├── StoreBlogPostRequest.php
│       └── UpdateBlogPostRequest.php
├── Models/
│   ├── BlogPost.php
│   └── User.php
├── Policies/
│   └── BlogPostPolicy.php
└── Providers/
    ├── AppServiceProvider.php (Rate limiting configuration)
    └── AuthServiceProvider.php

database/
├── factories/
│   ├── BlogPostFactory.php
│   └── UserFactory.php
├── migrations/
│   ├── 0001_01_01_000000_create_users_table.php
│   ├── 2025_12_18_080731_add_role_to_users_table.php
│   └── 2025_12_18_080740_create_blog_posts_table.php
└── seeders/
    ├── AdminUserSeeder.php
    └── DatabaseSeeder.php

resources/
└── views/
    ├── layouts/
    │   └── app.blade.php
    ├── auth/
    │   ├── login.blade.php
    │   └── register.blade.php
    └── posts/
        ├── index.blade.php
        ├── show.blade.php
        ├── create.blade.php
        └── edit.blade.php

tests/
└── Feature/
    ├── Auth/
    │   ├── LoginTest.php
    │   └── RegisterTest.php
    ├── BlogPostTest.php
    ├── BlogPostSearchTest.php
    ├── BlogPostAuthorizationTest.php
    └── RateLimitingTest.php
```

## User Roles

### Admin

-   Full access to all posts (view, edit, delete any post)
-   Can view unpublished posts from all authors
-   Can create, update, and delete any post

### Author

-   Can create their own posts
-   Can view and manage only their own posts
-   Can view published posts from all authors
-   Can view their own unpublished posts

### Guest

-   Can view only published posts
-   Cannot create, edit, or delete posts
-   Must register/login to create content

## API Routes

### Public Routes

-   `GET /posts` - List all published posts (rate limited)
-   `GET /posts/{post}` - View a specific post
-   `GET /login` - Show login form
-   `POST /login` - Authenticate user
-   `GET /register` - Show registration form
-   `POST /register` - Register new user

### Authenticated Routes

-   `GET /posts/create` - Show create post form
-   `POST /posts` - Store new post
-   `GET /posts/{post}/edit` - Show edit post form
-   `PUT /posts/{post}` - Update post
-   `DELETE /posts/{post}` - Delete post
-   `POST /logout` - Logout user

## Rate Limiting

The posts listing page (`/posts`) is protected with rate limiting:

-   **Limit:** 60 requests per minute
-   **Scope:** Per user (authenticated) or per IP (guests)
-   **Response:** HTTP 429 (Too Many Requests) when limit exceeded

Rate limiter is configured in `AppServiceProvider`.

## Testing

Run the test suite:

```bash
# Run all tests
php artisan test

# Run specific test file
php artisan test --filter=BlogPostTest

# Run with coverage
php artisan test --coverage
```

### Test Coverage

-   ✅ Authentication (login, register, logout)
-   ✅ Blog post CRUD operations
-   ✅ Search functionality
-   ✅ Sorting functionality
-   ✅ Authorization rules
-   ✅ Rate limiting

## Code Quality

The project follows Laravel best practices:

-   Form Request validation
-   Policy-based authorization
-   Eloquent relationships
-   Factory and Seeder patterns
-   Comprehensive test coverage
-   PSR-12 coding standards (enforced by Laravel Pint)

Format code with Pint:

```bash
vendor/bin/pint
```

## Technologies Used

-   **Backend:** Laravel 12.43.1
-   **Frontend:** Tailwind CSS 4.1.18
-   **Testing:** Pest PHP 3.8.4
-   **Database:** SQLite (default)
-   **PHP:** 8.2.12

## Security Considerations

1. **Rate Limiting:** Prevents brute force attacks on the posts listing page
2. **CSRF Protection:** All forms protected with CSRF tokens
3. **SQL Injection:** Protected via Eloquent ORM
4. **XSS Protection:** Blade templating automatically escapes output
5. **Authorization:** Policy-based checks on all sensitive operations
6. **Password Hashing:** Bcrypt hashing for all passwords

## Development

### Running in Development Mode

```bash
# Start Laravel development server
php artisan serve

# Watch for frontend changes
npm run dev

# Run tests in watch mode
php artisan test --watch
```

### Database Management

```bash
# Reset database and seed
php artisan migrate:fresh --seed

# Create new migration
php artisan make:migration create_example_table

# Run migrations
php artisan migrate

# Rollback last migration
php artisan migrate:rollback
```

## Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add some amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## Support

For issues, questions, or contributions, please open an issue on the repository.

---

Built with ❤️ using Laravel
