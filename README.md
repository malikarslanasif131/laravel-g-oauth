# laravel-g-oauth

Simple Laravel starter that supports **email/password (Breeze)** plus **Google** and **GitHub** login via **Laravel Socialite**, using **MySQL**.

---

## Features

-   ✅ Laravel auth scaffolding via **Breeze (Blade)**
-   ✅ **Google OAuth** (profile, email, tokens, scopes)
-   ✅ **GitHub OAuth** (id, nickname, avatar, token)
-   ✅ Persists provider-specific data in separate tables: `google_users` and `github_users`
-   ✅ Clean route structure; easy to move into controllers later

---

## Tech Stack & Requirements

-   **PHP** ≥ 8.1
-   **Laravel** 10/11
-   **MySQL** 5.7+/8 (MariaDB works)
-   **Composer**
-   **Node.js** ≥ 18 (for Breeze assets)

---

## Demo Screenshots

![Screenshot 1](demo_images/Screenshot%202025-08-28%20173525.png)
![Screenshot 2](demo_images/Screenshot%202025-08-28%20173618.png)
![Screenshot 3](demo_images/Screenshot%202025-08-28%20173643.png)

---

## Quick Start

```bash
# 1) Create the project (if you haven't already)
composer create-project laravel/laravel laravel-g-oauth

cd laravel-g-oauth

# 2) Copy .env example
cp .env.example .env

# 3) Generate app key
php artisan key:generate

# 4) Install Breeze and Socialite
composer require laravel/breeze --dev
composer require laravel/socialite

# 5) Install Breeze scaffolding (choose Blade when prompted)
php artisan breeze:install

# 6) Build frontend
npm install
npm run dev

# 7) Create the MySQL database (e.g., `laravel_g_oauth`) in phpMyAdmin

# 8) Run migrations
php artisan migrate

# 9) Start the app
php artisan serve
```

---

## Configuration

### 1) `.env`

Set your app URL and DB credentials:

```env
APP_NAME=LaravelGOAuth
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel_g_oauth
DB_USERNAME=root
DB_PASSWORD=
```

Add provider credentials:

```env
# Google
GOOGLE_CLIENT_ID=your_google_client_id
GOOGLE_CLIENT_SECRET=your_google_client_secret
GOOGLE_REDIRECT=http://127.0.0.1:8000/auth/google/callback

# GitHub
GITHUB_CLIENT_ID=your_github_client_id
GITHUB_CLIENT_SECRET=your_github_client_secret
GITHUB_REDIRECT=http://127.0.0.1:8000/auth/github/callback
```

### 2) `config/services.php`

```php
'google' => [
    'client_id' => env('GOOGLE_CLIENT_ID'),
    'client_secret' => env('GOOGLE_CLIENT_SECRET'),
    'redirect' => env('GOOGLE_REDIRECT'),
],

'github' => [
    'client_id' => env('GITHUB_CLIENT_ID'),
    'client_secret' => env('GITHUB_CLIENT_SECRET'),
    'redirect' => env('GITHUB_REDIRECT'),
],
```

---

## OAuth Apps (Provider Setup)

### Google

1. Go to **Google Cloud Console → APIs & Services → Credentials**
2. Create **OAuth 2.0 Client ID** (Application type: _Web application_)
3. **Authorized redirect URI**: `http://127.0.0.1:8000/auth/google/callback`
4. Copy **Client ID** and **Client Secret** into `.env`

> On localhost, you may use `http://localhost:8000/auth/google/callback` if serving via `php artisan serve`.

### GitHub

1. Go to **GitHub → Settings → Developer settings → OAuth Apps**
2. **Register a new application**
3. **Homepage URL**: `http://127.0.0.1:8000`
4. **Authorization callback URL**: `http://127.0.0.1:8000/auth/github/callback`
5. Copy **Client ID** and **Client Secret** into `.env`

---

## How to Use

1. Visit `/login` and use Breeze’s email/password **or** click **Login with Google** / **Login with GitHub**.
2. After a successful OAuth flow you’ll be redirected to `/dashboard`.
3. Provider data is available via relations, e.g. `Auth::user()->googleData`.

---

## Optional: Request a Google Refresh Token

By default you may not receive a `refreshToken`. Request offline access:

```php
return Socialite::driver('google')
    ->scopes(['openid','https://www.googleapis.com/auth/userinfo.email','https://www.googleapis.com/auth/userinfo.profile'])
    ->with(['access_type' => 'offline', 'prompt' => 'consent'])
    ->redirect();
```

> Store the `refresh_token` securely if you plan to call Google APIs long-term.

---

## Troubleshooting

-   **redirect_uri_mismatch**: Ensure the callback URL **exactly** matches in your provider settings and `.env`.
-   **Invalid state**: On localhost, consider using `->stateless()` (already applied). Prefer HTTPS in production.
-   **403 disallowed_useragent (Google)**: Do not try OAuth inside embedded browsers; use a real system browser.
-   **Email is null (GitHub)**: Some accounts hide email; fall back to `nickname` and consider asking user to add an email.

---

## Project Structure (key files)

```
laravel-g-oauth/
├─ app/
│  ├─ Models/
│  │  ├─ User.php
│  │  ├─ GoogleUser.php
│  │  └─ GithubUser.php
├─ config/services.php
├─ routes/web.php
├─ resources/views/auth/login.blade.php
├─ database/migrations/*_create_users_table.php
├─ database/migrations/*_create_google_users_table.php
├─ database/migrations/*_create_github_users_table.php
└─ .env
```

---

## License (MIT)

```
MIT License

Copyright (c) 2025 <Malik Arslan Asif>

Permission is hereby granted, free of charge, to any person obtaining a copy
of this software and associated documentation files (the "Software"), to deal
in the Software without restriction, including without limitation the rights
to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
copies of the Software, and to permit persons to whom the Software is
furnished to do so, subject to the following conditions:

The above copyright notice and this permission notice shall be included in all
copies or substantial portions of the Software.

THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE
SOFTWARE.
```

---

## Contributing

PRs and issues are welcome. Please follow PSR-12 and include tests where possible.

## Credits

-   Laravel, Breeze, Socialite teams and contributors.

---

**Happy building!** If you’d like, we can refactor route closures into a dedicated `SocialAuthController` and add a small dashboard to display provider data.

"# laravel-g-oauth"
