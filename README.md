# Laravel Blog Application

A blog application built with Laravel, Blade, and Tailwind CSS. Users can create and manage articles, publish posts, organize content with tags, and explore articles written by different authors.

## Features

### Authentication
- User registration and login.
- User logout.
- Authentication-protected routes.

### Article Management
- Create, edit, and delete articles.
- Publish articles or save them as drafts.
- Only article owners can edit or delete their articles.
- Automatic slug generation from article titles.

### Article Discovery
- Browse published articles on the homepage.
- Search articles by title, excerpt, and content.
- Filter articles using tags.
- Browse articles by author.
- View related articles based on shared tags.

### Personal Article Management
- View your own articles in one place.
- Filter articles by all, published, and draft status.
- Edit your drafts and published articles.

### Additional Features
- Pagination for article listings.
- Reusable tag management.
- Responsive user interface.

## Tech Stack

- **Backend:** PHP, Laravel
- **Frontend:** Blade Templates, Tailwind CSS
- **Database:** SQLite
- **Version Control:** Git and GitHub

## Laravel Concepts Implemented

- Eloquent ORM and model relationships.
- One-to-many and many-to-many relationships.
- Form Request validation.
- Authorization using Policies.
- Route model binding.
- Database transactions.
- Query scopes and conditional queries.
- Pagination and query string handling.
- Authentication middleware.

## Installation and Setup

1. Clone the repository:

   ```bash
   git clone https://github.com/ajay020/laravl-blog.git
   ```

2. Navigate to the project directory:

   ```bash
   cd laravl-blog
   ```

3. Install PHP dependencies:

   ```bash
   composer install
   ```

4. Create your environment file:

   ```bash
   cp .env.example .env
   ```

5. Generate the application key:

   ```bash
   php artisan key:generate
   ```

6. Configure your SQLite database in the `.env` file and ensure the database file exists.

7. Run database migrations:

   ```bash
   php artisan migrate
   ```

8. Install frontend dependencies and build assets:

   ```bash
   npm install
   npm run build
   ```

9. Start the development server:

   ```bash
   php artisan serve
   ```

10. Open the application at `http://127.0.0.1:8000`.

## Repository

[GitHub Repository](https://github.com/ajay020/laravl-blog)