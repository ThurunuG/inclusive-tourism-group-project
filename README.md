# InclusiveTourism

InclusiveTourism is a Laravel 11 web application designed to help travelers discover accessible hotels and attractions, save favourites, plan trips, and share feedback. The project focuses on making tourism information more inclusive by highlighting accessibility features such as wheelchair access, stroller-friendliness, braille signage, multilingual support, and more.

## Features

- Browse hotels and attractions with accessibility-focused information
- Search and filter listings by name and accessibility features
- View detailed pages with descriptions, images, contact details, and accessibility support
- Get personalized hotel recommendations based on a user's saved accessibility preferences
- Save hotels and attractions to a favourites list
- Add hotels or attractions to a personal trip planner
- Submit hotel reviews and ratings
- Send feedback through the contact form
- Manage application data through a Filament admin dashboard
- User authentication with Laravel Jetstream, Fortify, and Sanctum

## Tech Stack

- Backend: Laravel 11, PHP 8.2
- Frontend: Blade, Tailwind CSS, Vite
- Authentication: Laravel Jetstream + Fortify + Sanctum
- Admin Panel: Filament 3
- Database: MySQL

## Main Modules

### User-facing pages

- `/` - Home page with popular and recommended hotels
- `/about` - About and feedback page
- `/hotels` - Hotel listing page
- `/hotel/{id}` - Hotel detail page
- `/attractions` - Attraction listing page
- `/attraction/{id}` - Attraction detail page
- `/favourites` - Saved hotels and attractions for logged-in users
- `/tripplanner` - Personal trip planner for logged-in users
- `/dashboard` - Authenticated user landing page

### Admin panel

- `/admin` - Filament admin dashboard
- Admin resources available for hotels, attractions, planners, reviews, feedback, and users

## Accessibility Data Covered

The project supports accessibility tags such as:

- Wheelchair accessible
- Stroller friendly
- Hearing impaired assistance
- Visual impaired assistance
- Senior friendly
- Multilingual support
- Elevators
- Accessible restrooms
- Braille signage
- Tactile maps

## Project Setup

### Prerequisites

Make sure you have the following installed:

- PHP 8.2 or later
- Composer
- Node.js and npm
- MySQL

### Installation

1. Clone the repository:

```bash
git clone <your-repository-url>
cd InclusiveTourism
```

2. Install PHP dependencies:

```bash
composer install
```

3. Install frontend dependencies:

```bash
npm install
```

4. Create or update the environment file:

```bash
copy .env.example .env
```

5. Configure your database in `.env`.

This project is currently configured to use MySQL, and the local environment in this repo points to a database named `inclusivetourism`.

6. Generate the application key:

```bash
php artisan key:generate
```

7. Run the migrations:

```bash
php artisan migrate
```

8. Seed the database:

```bash
php artisan db:seed
```

9. Start the backend server:

```bash
php artisan serve
```

10. Start the frontend development server in a separate terminal:

```bash
npm run dev
```

## Default Seeded User

Running the default seeder creates:

- Email: `test@example.com`
- Password: `password`

If you need admin access to `/admin`, create a suitable user in your database and sign in through the Filament login page.
You can currently sign in to `/admin` with an authenticated user account. If this project is being deployed beyond coursework or internal demos, add role-based authorization to restrict admin access.

## Typical Workflow

1. Sign up or log in
2. Set accessibility preferences in the user profile
3. Browse hotels and attractions
4. Save favourite places
5. Add itinerary items to the trip planner
6. Submit reviews and feedback
7. Use the admin panel to manage tourism content

## Testing

Run the automated test suite with:

```bash
php artisan test
```

## Folder Structure

```text
app/                    Application logic, controllers, models, and Filament resources
database/migrations/    Database schema definitions
database/seeders/       Seeder classes
resources/views/        Blade templates for frontend pages
routes/                 Web and API route definitions
public/                 Public assets such as images, CSS, and JS
```

## Future Improvements

- Add dedicated seeders for hotels, attractions, planners, and reviews
- Introduce role-based admin authorization
- Add API documentation for external integrations
- Expand recommendation logic beyond accessibility tags
- Improve automated test coverage for business-specific features

## License

This project is open-source and follows the MIT license used by Laravel dependencies unless your course or team specifies otherwise.
