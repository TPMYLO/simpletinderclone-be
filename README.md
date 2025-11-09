# Tinder Clone API - Backend

Backend API for a dating application similar to Tinder, built with Laravel 12.

## 📋 Table of Contents

- [Features](#features)
- [Tech Stack](#tech-stack)
- [Quick Start](#quick-start)
- [Installation](#installation)
- [Database Schema](#database-schema)
- [API Endpoints](#api-endpoints)
- [Cronjob](#cronjob)
- [Testing](#testing)
- [Function Explanation](#function-explanation)
- [Troubleshooting](#troubleshooting)

## ✨ Features

1. **Recommended People List** - Paginated list of recommended people
2. **Like Person** - Send a like to someone
3. **Dislike Person** - Send a dislike to someone
4. **Liked People List** - View all people you've liked
5. **Cronjob Email Notification** - Send email to admin when someone gets 50+ likes

## 🛠 Tech Stack

- PHP 8.2+
- Laravel 12
- MySQL 8.0+ / PostgreSQL 13+ / SQLite
- Swagger/OpenAPI 3.0
- Laravel Sanctum (optional for authentication)

## 🚀 Quick Start

```bash
# Install dependencies
composer install

# Setup environment
cp .env.example .env
php artisan key:generate

# Configure database in .env
# DB_CONNECTION=mysql (or pgsql, sqlite)

# Create database
mysql -u root -p -e "CREATE DATABASE tinderclone;"

# Run migrations and seeders
php artisan migrate
php artisan db:seed

# Generate Swagger documentation
php artisan l5-swagger:generate

# Start server
php artisan serve
```

Visit: `http://localhost:8000/api/documentation`

## 📦 Installation

### Step 1: Clone Repository

```bash
git clone <repository-url>
cd tinderclone-apps-clone
```

### Step 2: Install Dependencies

```bash
composer install
```

### Step 3: Environment Setup

```bash
cp .env.example .env
php artisan key:generate
```

### Step 4: Database Configuration

Edit `.env` file and choose your database:

#### Option A: MySQL

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=tinderclone
DB_USERNAME=root
DB_PASSWORD=your_password
```

**Create Database:**
```bash
mysql -u root -p
CREATE DATABASE tinderclone;
exit;
```

#### Option B: PostgreSQL

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=tinderclone
DB_USERNAME=postgres
DB_PASSWORD=postgres
```

**Create Database:**
```bash
sudo -u postgres psql
CREATE DATABASE tinderclone;
\q
```

#### Option C: SQLite (Easiest - No Server Needed)

```env
DB_CONNECTION=sqlite
# Comment out other DB_* lines
```

**Create Database:**
```bash
touch database/database.sqlite
```

### Step 5: Run Migrations

```bash
php artisan migrate
```

**Expected Output:**
```
Migration table created successfully.
Running migrations.
✔ 2025_11_09_120803_create_personal_access_tokens_table ... DONE
✔ 2025_11_09_120844_create_people_table .................. DONE
✔ 2025_11_09_120852_create_user_interactions_table ....... DONE
```

### Step 6: Seed Database

```bash
php artisan db:seed
```

**Expected Output:**
```
🌱 Seeding people data...
✅ Seeded 20 people successfully!
```

### Step 7: Generate Swagger Documentation

```bash
php artisan l5-swagger:generate
```

### Step 8: Start Server

```bash
php artisan serve
```

Server will run at: `http://localhost:8000`

## 🗄 Database Schema

### Table: `people`

| Column | Type | Description |
|--------|------|-------------|
| id | BIGINT | Primary key |
| name | VARCHAR | Person's name |
| age | INTEGER | Age |
| pictures | JSON | Array of image URLs |
| location | VARCHAR | Location |
| likes_count | INTEGER | Number of likes received (default: 0) |
| created_at | TIMESTAMP | Created timestamp |
| updated_at | TIMESTAMP | Updated timestamp |

### Table: `user_interactions`

| Column | Type | Description |
|--------|------|-------------|
| id | BIGINT | Primary key |
| user_id | BIGINT | Foreign key to people (who performed the action) |
| target_person_id | BIGINT | Foreign key to people (who received the action) |
| action | ENUM('like', 'dislike') | Type of interaction |
| created_at | TIMESTAMP | Created timestamp |
| updated_at | TIMESTAMP | Updated timestamp |

**Constraint:** Unique constraint on (user_id, target_person_id) - each user can only interact once with a specific person.

## 🔌 API Endpoints

Base URL: `http://localhost:8000/api`

### 1. Get Recommended People

**Endpoint:** `GET /api/people/recommended`

**Query Parameters:**
- `user_id` (required): Currently logged-in user ID
- `page` (optional): Page number (default: 1)
- `per_page` (optional): Items per page (default: 10)

**Response:**
```json
{
  "success": true,
  "message": "Successfully retrieved recommended people",
  "data": {
    "current_page": 1,
    "data": [
      {
        "id": 2,
        "name": "Michael Chen",
        "age": 28,
        "pictures": ["url1", "url2"],
        "location": "Bandung, Indonesia",
        "likes_count": 32
      }
    ],
    "per_page": 10,
    "total": 19
  }
}
```

### 2. Like Person

**Endpoint:** `POST /api/people/{id}/like`

**Body:**
```json
{
  "user_id": 1
}
```

**Response:**
```json
{
  "success": true,
  "message": "Successfully liked the person",
  "data": {
    "target_person": {
      "id": 2,
      "name": "Michael Chen",
      "likes_count": 33
    },
    "is_match": false
  }
}
```

### 3. Dislike Person

**Endpoint:** `POST /api/people/{id}/dislike`

**Body:**
```json
{
  "user_id": 1
}
```

**Response:**
```json
{
  "success": true,
  "message": "Successfully disliked the person"
}
```

### 4. Get Liked People

**Endpoint:** `GET /api/people/liked`

**Query Parameters:**
- `user_id` (required): Currently logged-in user ID

**Response:**
```json
{
  "success": true,
  "message": "Successfully retrieved liked people",
  "data": [
    {
      "id": 2,
      "name": "Michael Chen",
      "age": 28,
      "pictures": ["url1", "url2"],
      "location": "Bandung, Indonesia",
      "likes_count": 33
    }
  ]
}
```

## ⏰ Cronjob

### Setup Email Notification for Popular People

The cronjob runs daily at 9:00 AM to check for people with 50+ likes and sends an email notification to the admin.

**Manual Trigger:**
```bash
php artisan people:check-popular
```

**Expected Output:**
```
Checking for popular people...
Found 5 popular people.
Email successfully sent to admin@tinderclone.com
```

**Setup Cron on Server:**
```bash
# Edit crontab
crontab -e

# Add this line:
* * * * * cd /path-to-your-project && php artisan schedule:run >> /dev/null 2>&1
```

**Email Configuration:**

Edit `.env`:
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password
MAIL_FROM_ADDRESS="hello@tinderclone.com"
MAIL_FROM_NAME="Tinder Clone"

ADMIN_EMAIL="admin@tinderclone.com"
```

## 🧪 Testing

### Swagger UI (Recommended)

Visit: `http://localhost:8000/api/documentation`

Swagger provides:
- Interactive API testing
- Complete documentation
- Request/response examples
- Try it out feature

### Postman Collection

Import `Postman_Collection.json` into Postman:

1. Open Postman
2. Click "Import"
3. Select `Postman_Collection.json`
4. Set variable `base_url` = `http://localhost:8000`

### CURL Examples

**Get Recommended People:**
```bash
curl "http://localhost:8000/api/people/recommended?user_id=1&per_page=5"
```

**Like Person:**
```bash
curl -X POST http://localhost:8000/api/people/2/like \
  -H "Content-Type: application/json" \
  -d '{"user_id": 1}'
```

**Dislike Person:**
```bash
curl -X POST http://localhost:8000/api/people/3/dislike \
  -H "Content-Type: application/json" \
  -d '{"user_id": 1}'
```

**Get Liked People:**
```bash
curl "http://localhost:8000/api/people/liked?user_id=1"
```

**Test Cronjob:**
```bash
php artisan people:check-popular
```

## 📝 Function Explanation

### 1. getRecommendedPeople()
**File:** `app/Http/Controllers/Api/DatingController.php:87`

**Purpose:** Get a paginated list of recommended people for the user

**How it works:**
- Takes user_id from request
- Finds all people the user has already interacted with (liked/disliked)
- Excludes those people and the user themselves from results
- Returns paginated list of people the user hasn't interacted with yet

### 2. likePerson()
**File:** `app/Http/Controllers/Api/DatingController.php:162`

**Purpose:** Send a like to another person

**How it works:**
- Validates user_id and target person
- Checks if user has already interacted with target person
- If not, creates interaction record with action='like'
- Increments likes_count on target person
- Checks for mutual match (both users liked each other)
- Returns target person data and match status

### 3. dislikePerson()
**File:** `app/Http/Controllers/Api/DatingController.php:242`

**Purpose:** Send a dislike to another person

**How it works:**
- Validates user_id and target person
- Checks if user has already interacted with target person
- If not, creates interaction record with action='dislike'
- Returns success response

### 4. getLikedPeople()
**File:** `app/Http/Controllers/Api/DatingController.php:319`

**Purpose:** Get all people that the user has liked

**How it works:**
- Takes user_id from request
- Queries all people who have interactions from user with action='like'
- Returns complete list of liked people with interaction details

### 5. checkMatch()
**File:** `app/Http/Controllers/Api/DatingController.php:345`

**Purpose:** Helper function to check if there's a mutual match

**How it works:**
- Checks if target person also liked the user
- Returns true if mutual like exists, false otherwise

### 6. CheckPopularPeople Command
**File:** `app/Console/Commands/CheckPopularPeople.php:29`

**Purpose:** Cronjob to check for popular people and send email to admin

**How it works:**
- Queries all people with likes_count > 50
- If any found, sends email notification to admin with list of popular people
- Uses email template `emails.popular-person`
- Logs execution results to console

### 7. Person Model
**File:** `app/Models/Person.php`

**Purpose:** Eloquent model for people table

**Relationships:**
- `interactions()`: Get all interactions performed by this person
- `receivedInteractions()`: Get all interactions received by this person
- `likedPeople()`: Get all people liked by this person
- `likedBy()`: Get all people who liked this person

### 8. UserInteraction Model
**File:** `app/Models/UserInteraction.php`

**Purpose:** Eloquent model for user_interactions table

**Relationships:**
- `user()`: Get the person who performed the interaction
- `targetPerson()`: Get the person who received the interaction

## 🐛 Troubleshooting

### Error: 404 Not Found

**Cause:**
- Routes not registered
- Server not running
- Wrong URL

**Solution:**
```bash
# Clear cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear

# Verify routes
php artisan route:list --path=api

# Restart server
php artisan serve
```

### Error: SQLSTATE[HY000] Connection Refused

**Cause:**
- Database server not running
- Wrong database credentials

**Solution:**
```bash
# Check if MySQL is running
sudo systemctl status mysql

# Or PostgreSQL
sudo systemctl status postgresql

# Start database server
sudo systemctl start mysql
# OR
sudo systemctl start postgresql

# Verify connection
php artisan db:show
```

### Error: Foreign Key Constraint on Seeder

**Cause:**
- Attempting to truncate table with foreign key constraints

**Solution:**
The seeder automatically handles this for all database types (MySQL, PostgreSQL, SQLite). Just run:
```bash
php artisan db:seed
```

If still failing:
```bash
# Use fresh migration instead
php artisan migrate:fresh --seed
```

### Error: Class 'Person' not found

**Cause:**
- Autoload not refreshed

**Solution:**
```bash
composer dump-autoload
php artisan cache:clear
```

## 📁 Project Structure

```
tinderclone-apps-clone/
├── app/
│   ├── Console/Commands/
│   │   └── CheckPopularPeople.php
│   ├── Http/Controllers/Api/
│   │   └── DatingController.php
│   ├── Mail/
│   │   └── PopularPersonNotification.php
│   └── Models/
│       ├── Person.php
│       └── UserInteraction.php
├── database/
│   ├── migrations/
│   │   ├── xxxx_create_people_table.php
│   │   └── xxxx_create_user_interactions_table.php
│   └── seeders/
│       ├── DatabaseSeeder.php
│       └── PeopleSeeder.php
├── resources/views/emails/
│   └── popular-person.blade.php
├── routes/
│   ├── api.php
│   └── console.php
├── storage/api-docs/
│   └── api-docs.json
├── Postman_Collection.json
└── README.md
```

## 🔄 Reset Database

To reset database from scratch:

```bash
# Drop all tables and recreate
php artisan migrate:fresh

# Seed with new data
php artisan db:seed

# Output:
# 🌱 Seeding people data...
# ✅ Seeded 20 people successfully!
```

## 📊 Database Support

The seeder automatically detects and supports:

| Database | Status | Notes |
|----------|--------|-------|
| MySQL/MariaDB | ✅ Supported | Uses `SET FOREIGN_KEY_CHECKS` |
| PostgreSQL | ✅ Supported | Uses `TRUNCATE CASCADE` |
| SQLite | ✅ Supported | Uses `PRAGMA foreign_keys` |

## 🎯 API Response Format

All endpoints follow this consistent format:

**Success Response:**
```json
{
  "success": true,
  "message": "Operation successful message",
  "data": { ... }
}
```

**Error Response:**
```json
{
  "success": false,
  "message": "Error description"
}
```

## 📚 Additional Resources

- **Swagger UI**: `http://localhost:8000/api/documentation`
- **Postman Collection**: `Postman_Collection.json`
- **Laravel Documentation**: https://laravel.com/docs
- **Swagger/OpenAPI**: https://swagger.io/

## 📄 License

MIT License

## 👤 Contact

For questions or support, contact: admin@tinderclone.com

---

**Happy Coding! 🚀**
