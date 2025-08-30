# Laravel Google 2FA

This project demonstrates the implementation of **Google Two-Factor Authentication (2FA)** in a Laravel application using [pragmarx/google2fa](https://github.com/antonioribeiro/google2fa) and [QRCode](https://github.com/Bacon/BaconQrCode).

![App Overview](public/image.png)

## Features

- User registration and authentication with Laravel Breeze or Jetstream
- Enable/disable Google 2FA for user accounts
- QR code generation for Google Authenticator / Authy apps
- Backup recovery codes
- Middleware protection for routes with 2FA
- Settings panel for user profile, password, appearance, and 2FA

## Requirements

- PHP >= 8.x
- Composer
- Laravel >= 12
- MySQL or PostgreSQL
- Node.js & NPM (for frontend assets)
- Google Authenticator / Authy app installed on your phone

## Installation

1. Clone the repository:

   ```bash
   git clone https://github.com/fajarsid/laravel-google-2fa.git
   cd laravel-google-2fa
   ```

2. Install dependencies:

   ```bash
   composer install
   npm install && npm run build
   ```

3. Copy the `.env.example` to `.env` and configure your database and app URL:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. Run migrations:

   ```bash
   php artisan migrate
   ```

5. Start the development server:

   ```bash
   php artisan serve
   ```

6. Visit the app in your browser: [http://localhost:8000](http://localhost:8000)

## Usage

1. Register a new account and log in.
2. Navigate to **Settings → 2FA**.
3. Scan the QR code with your Google Authenticator or Authy app.
4. Enter the generated 6-digit code to activate 2FA.
5. Once enabled, you will be asked for a 2FA code when logging in.

## Routes Overview

- `/` → Welcome page
- `/dashboard` → User dashboard (protected with 2FA)
- `/auth/2fa` → 2FA verification page
- `/settings/profile` → Update profile
- `/settings/password` → Change password
- `/settings/appearance` → UI settings
- `/settings/2fa` → Enable/disable Google 2FA

## Security Notes

- Keep your recovery codes safe, they are the only way to regain access if you lose your phone.
- Make sure to use HTTPS in production for secure authentication.

## License

This project is licensed under the MIT License.
