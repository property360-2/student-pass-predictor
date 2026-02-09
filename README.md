# Student Pass Predictor

This is a Laravel 10 application that uses Logistic Regression (`php-ai/php-ml`) to predict student pass/fail outcomes based on study hours and attendance.

## Prerequisites
- PHP 8.1+
- Composer
- SQLite (enabled in PHP)

## Setup Instructions

1.  **Dependencies**: Dependencies are already installed.
    ```bash
    composer install
    ```

2.  **Environment**: `.env` is already configured for SQLite.

3.  **Database**: Database is already migrated and seeded.
    If you need to reset:
    ```bash
    php artisan migrate:fresh --seed
    ```
    This will add 5 sample students for training the ML model.

4.  **Run Application**:
    ```bash
    php artisan serve
    ```

5.  **Access**:
    Open your browser and visit: `http://localhost:8000`

## Features

- **Dashboard**: View all students and their predicted pass/fail status.
- **Add Student**: Add a new student with Study Hours and Attendance. The system will automatically predict their outcome based on the existing data.
- **Machine Learning**: Uses Logistic Regression. The model retrains on every new student addition using the current dataset.

## Minimal ML Example

The logic is located in `app/Http/Controllers/StudentController.php`. It uses `Phpml\Classification\LogisticRegression` to train on students with known outcomes and predict for new inputs.
