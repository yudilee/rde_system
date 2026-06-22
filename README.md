# RDE System — Inventory & Job Costing ERP

RDE (Rudy Darma Engineering) is a modernized ERP system written in Laravel 12, Tailwind CSS, and Alpine.js. It features a chained workflow engine, multi-level BOM & routing, production floor Kanban & Gantt, automated procurement, financial period closing, custom approval workflows, activity log value diffs, and an ERPNext-style Multi-UOM system.

---

## 1. Developer Local Setup

Follow these steps to set up the application in a local development environment.

### Prerequisites
- PHP >= 8.2
- Composer
- Node.js & NPM
- SQLite

### Step-by-Step Setup

1. **Clone the Repository**
   ```bash
   git clone https://github.com/yudilee/rde_system.git
   cd rde-laravel
   ```

2. **Install Backend & Frontend Dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Configure Environment File**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   *Edit `.env` and set `DB_CONNECTION=sqlite` and `QUEUE_CONNECTION=database`.*

4. **Initialize SQLite Database**
   ```bash
   touch database/database.sqlite
   php artisan migrate --seed
   ```
   *This seeds the initial administrator account: `admin@admin.com` / `password`.*

5. **Compile Frontend Assets**
   ```bash
   npm run dev
   ```

6. **Start Local Development Server**
   ```bash
   php artisan serve
   ```

7. **Start Background Queue Worker (Mandatory)**
   Essential for processing BOM explosions, notifications, period closing costing, and database backups.
   ```bash
   php artisan queue:work
   ```

---

## 2. Managing & Sharing Private Seeders

If you want to seed the database with real/sensitive business data (e.g. part prices, customer data) without uploading them to GitHub:

1. **Create the Seeder**
   ```bash
   php artisan make:seeder PrivateDataSeeder
   ```
2. **Add it to `.gitignore`** (automatically added to prevent commits):
   ```gitignore
   database/seeders/PrivateDataSeeder.php
   ```
3. **Share the file privately** with your colleagues via secure channels.
4. **Run the Seeder locally**:
   ```bash
   php artisan db:seed --class=PrivateDataSeeder
   ```

---

## 3. Docker & Portainer Stack Deployment

You can host this application inside Portainer using Docker Compose stacks.

### Deployment Files included:
- `Dockerfile`: Production multi-stage Alpine build containing Nginx, PHP 8.2, PHP-FPM, and Supervisor.
- `docker-compose.yml`: Services setup for deployment.
- `docker-entrypoint.sh`: Auto-runs migrations and optimizations on startup.
- `supervisord.conf`: Internal process runner managing web server, FPM, and queue worker.

### Portainer Stack Deployment Steps

1. In Portainer, go to **Stacks** > **Add stack**.
2. Select **Repository** if deploying directly from Git, or select **Web editor** and copy-paste the contents of [docker-compose.yml](file:///home/yudi/dev/rde-laravel/docker-compose.yml).
3. Set the stack name (e.g. `rde-erp`).
4. Under Environment variables, configure the overrides if necessary:
   - `APP_ENV=production`
   - `APP_URL=https://your-domain.com`
5. Click **Deploy the stack**.
6. The stack automatically sets up:
   - Port `8080` forwarding to Nginx.
   - Persistent volumes `rde_storage` (for logs, backups, file uploads) and `rde_database` (for SQLite file preservation).
   - Starts the application, runs database migrations, and spins up the queue worker process in the background.

---

## 4. Run Automated Tests

Always verify the application's integrity by running:
```bash
vendor/bin/phpunit
```
All feature and unit tests (262 tests, 729 assertions) must pass.
