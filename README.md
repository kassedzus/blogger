# Blogger Application

Simple blog app for writing your own posts and reading what others have shared

## Installation

1. **Clone the repository**
   ```bash
   git clone https://github.com/kassedzus/blogger.git
   cd <blogger>
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install JavaScript dependencies**
   ```bash
   npm install
   ```

4. **Environment setup**
   ```bash
   cp .env.example .env
   ```

   Update the `.env` file with your database credentials and other configuration settings.

5. **Generate application key**
   ```bash
   php artisan key:generate
   ```

6. **Database setup**
   ```bash
   # Create database tables
   php artisan migrate
   
   # Seed the database with initial data
   php artisan db:seed
   ```

7. **Build frontend assets**
   ```bash
   npm run dev
   # or for production
   npm run build
   ```

## Running the Application

1. **Start the development server**
   ```bash
   php artisan serve
   ```

## Additional Commands

- **Clear application cache**
  ```bash
  php artisan cache:clear
  php artisan config:clear
  php artisan view:clear
  ```

- **Reset database (if needed)**
  ```bash
  php artisan migrate:fresh --seed
  ```
