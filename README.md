# Irfan Handicrafts — CodeIgniter 4 Website & Admin CMS

PHP (CodeIgniter v4.4.8) + MySQL (`irfaninlay`) storefront and admin panel for Irfan Handicrafts.

## Setup Instructions

1. **Install PHP dependencies**
   ```bash
   composer install
   ```

2. **Database setup**
   - Create database `irfaninlay` and import `database/irfaninlay.sql`
   - Or configure `.env` (copy from `env`) with:
     ```ini
     CI_ENVIRONMENT = development
     database.default.hostname = localhost
     database.default.database = irfaninlay
     database.default.username = root
     database.default.password =
     database.default.DBDriver = MySQLi
     database.default.port = 3306
     ```
   - Seed initial data & default admin account:
     ```bash
     php spark db:seed IrfanInlaySeeder
     ```

3. **Run locally**
   ```bash
   php spark serve
   ```
   - Storefront: `http://localhost:8080/`
   - Admin Login: `http://localhost:8080/admin/login` (`admin` / `Admin@123`)

## Features
- **Public Storefront**: Home (Banners, Spotlight & Craft Categories, Featured Products, About, Services, Masonry Gallery with Photo & Video Lightbox, Why Choose Us), About, Services, Products (Search, Category, Price, Material, Finish, Sort, Pagination), Product Detail (Multi-image gallery, Specifications, WhatsApp Enquiry), Gallery (Photos & Workshop Videos), Contact Us (saves to `enquiries`), Dynamic `sitemap.xml`, `robots.txt`, and JSON-LD SEO metadata.
- **Admin CMS (Login + Full CRUD)**: Banners, Categories, Services, Products (multi-image upload & specifications), Gallery (Photo & Video upload), Site Settings (including Brand Logo upload, WhatsApp, Address, Social Links, Default SEO), and Enquiries management.
