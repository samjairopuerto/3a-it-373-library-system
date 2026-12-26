# Library System

IT 373-3A class project: a Laravel 13 library system, extended with borrowing, fines, a home dashboard, filters and category management.

## Features

**Original class features:** book CRUD with cover photos, categories, search, registration and login, admin-only delete.

**Added features**
1. **Route security fix** (`routes/web.php`): guests can only browse; adding, editing and borrowing need a login; deleting needs an admin.
2. **Search and filters** (`BookController.php`, `books/index.blade.php`): filter by category and by Available or Borrowed, combined with the title/author search.
3. **Borrow and return** (`LoanController.php`, `Loan.php`, `loans` migration): 7-day loans, maximum 3 books at a time, no borrowing with an overdue book, one open loan per book enforced by the database.
4. **Late fines** (`Loan.php`, `loans/index.blade.php`): 5 pesos per late day, shown on the loans page.
5. **Home dashboard** (`HomeController.php`, `home.blade.php`): totals for books, borrowed, overdue and categories, newest books and recent loans.
6. **Category management** (`CategoryController.php`, `categories/index.blade.php`): admins add and delete categories; a category with books cannot be deleted.
7. **Redesigned interface** (`public/css/library.css`, `layouts/app.blade.php`, `books/_card.blade.php`): dark header, hero search, statistic cards, book cards with covers, availability badges, responsive layout.
8. **Realistic catalogue** (`database/seeders/BookSeeder.php`, `public/images/covers`): 75 well-known books in 10 categories (Harry Potter, The Hunger Games, Percy Jackson, The Little Prince and more), each with original cover artwork generated for this project (not publisher covers).
9. **Real cover download** (`app/Console/Commands/FetchCovers.php`): `php artisan books:fetch-covers` looks each book up on Open Library and saves its cover. Books it cannot find keep the generated cover. Downloaded images stay on your computer (they are not committed to Git).
10. **Tests** (`tests/Feature/LibraryTest.php`): 12 automated tests.

## Run it

```sh
composer install
cp .env.example .env        # Windows: copy .env.example .env
php artisan key:generate
touch database/database.sqlite   # Windows: New-Item database\database.sqlite -ItemType File
php artisan migrate:fresh --seed
php artisan storage:link
php artisan serve
```

Open http://127.0.0.1:8000. `migrate:fresh` erases the local database.

## Demo accounts (password: `password`)

| Email | Role |
|---|---|
| admin@example.com | Admin: delete books, manage categories, see all loans |
| staff@example.com | Staff: borrow and return books (has sample loans, one overdue) |

## Tests

```sh
php artisan test
```
