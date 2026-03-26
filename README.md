A Laravel PHP application that integrates **Instagram Business Login API** to display user profiles, photo/reel feeds, and enable comment replies.

---

## ✅ Assessment Score Breakdown

| Feature | Points | Status |
|---|---|---|
| Facebook App creation | 5 | ⚙️ Manual step (see below) |
| Enable User Login | 5 | ⚙️ Manual step (see below) |
| Design (UI/UX) | 20 | ✅ Modern gradient design |
| Auth — Instagram Login | 20 | ✅ Full OAuth2 + long-lived token |
| User Profile | 10 | ✅ Picture, name, bio, stats |
| Feeds (photos, reels) | 20 | ✅ Grid view + load more |
| Comment Reply Feature | 20 | ✅ Inline reply & new comment |
| **Total** | **100** | |

---

## 🛠️ Tech Stack

- **Backend:** PHP 8.1 / Laravel 9
- **HTTP Client:** Laravel's built-in `Http` (Guzzle)
- **Frontend:** Pure CSS + Vanilla JS (no build step required)
- **Session:** Laravel file sessions (stores the Instagram access token)

---

## 📋 Prerequisites

- PHP 8.1+
- Composer
- A web server with **HTTPS** (required by Instagram OAuth)
- A Facebook/Meta Developer account

---

## 🚀 Installation

### 1. Clone & Install Dependencies

```bash
git clone <your-repo-url> instagram-laravel-app
cd instagram-laravel-app
composer install
cp .env.example .env
php artisan key:generate
```

### 2. Create a Facebook App

1. Go to [Facebook Developer Apps](https://developers.facebook.com/apps/).
2. Click **Create App** → **Others** → **Next** → **Business** → **Create App**.
3. In your app dashboard, click **Add Product** → find **Instagram** → click **Set Up**.
4. Choose **"API setup with Instagram Business Login"**.
5. Under **Instagram → API Setup**:
   - Copy your **App ID** and **App Secret**.
   - Under **OAuth redirect URIs**, add your callback URL (e.g. `https://yourdomain.com/auth/instagram/callback`).
6. Add your Instagram account as a **Tester**:
   - Go to **App Roles → Roles** → **Add Testers** → enter your Instagram username.
   - Also add **`MetaAPIExpert`** as an Admin (required by Mojo Web Tech).

### 3. Configure `.env`

```env
APP_URL=https://yourdomain.com

INSTAGRAM_APP_ID=your_app_id_here
INSTAGRAM_APP_SECRET=your_app_secret_here
INSTAGRAM_REDIRECT_URI=https://yourdomain.com/auth/instagram/callback
```

> ⚠️ **HTTPS is mandatory.** Instagram will refuse the OAuth redirect on plain HTTP.

### 4. Serve the Application (HTTPS Virtual Host Setup)
Since Instagram requires strict HTTPS for its OAuth callbacks, you must configure a local Virtual Host with a self-signed SSL certificate to serve https://localhost.

For Apache (XAMPP/WAMP):

Generate a Self-Signed SSL Certificate and place the .crt and .key files in your Apache SSL directory.

Edit your httpd-vhosts.conf file (usually located in C:\xampp\apache\conf\extra\httpd-vhosts.conf) and add the following block:

Apache
<VirtualHost *:443>
    DocumentRoot "C:/path/to/instagram-laravel-app/public"
    ServerName localhost
    
    SSLEngine on
    SSLCertificateFile "conf/ssl.crt/server.crt"
    SSLCertificateKeyFile "conf/ssl.key/server.key"
    
    <Directory "C:/path/to/instagram-dashboard/public">
        Options Indexes FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
Enable SSL Module: Ensure LoadModule ssl_module modules/mod_ssl.so is uncommented in your httpd.conf.

Restart Apache and access the app in your browser at https://localhost. (Note: Your browser may warn you about a self-signed certificate. You can safely click "Advanced" and proceed to localhost).

For macOS Users (Laravel Valet):
If you are using Valet, setting up local HTTPS takes only one command:

Bash
valet secure localhost

---

## 🔑 How Authentication Works

```
User clicks "Continue with Instagram"
        ↓
[InstagramAuthController::redirect()]
  → Builds OAuth URL with state token
  → Redirects to api.instagram.com/oauth/authorize
        ↓
User grants permission on Instagram
        ↓
[InstagramAuthController::callback()]
  → Validates CSRF state
  → POSTs code to api.instagram.com/oauth/access_token → short-lived token
  → GETs graph.instagram.com/access_token → long-lived token (60 days)
  → Stores token in Laravel session
        ↓
User lands on /dashboard
  → Profile fetched from graph.instagram.com/me
  → Media fetched from graph.instagram.com/me/media
```

---

## 📁 Project Structure

```
app/
  Http/
    Controllers/
      Auth/InstagramAuthController.php   ← OAuth redirect + callback + logout
      InstagramController.php            ← Dashboard, comments API endpoints
    Middleware/
      InstagramAuthenticated.php         ← Session guard for protected routes
config/
  instagram.php                          ← All Instagram API config
routes/
  web.php                                ← All routes
resources/views/
  layouts/app.blade.php                  ← Base layout with navbar
  welcome.blade.php                      ← Landing/login page
  dashboard.blade.php                    ← Profile + Feed + Comment modal
  partials/
    media-card.blade.php                 ← Reusable media card component
```

---

## 🔌 API Endpoints

| Method | Route | Description |
|---|---|---|
| `GET` | `/` | Landing page (Login) |
| `GET` | `/auth/instagram/redirect` | Start Instagram OAuth |
| `GET` | `/auth/instagram/callback` | Handle OAuth callback |
| `POST` | `/auth/instagram/logout` | Clear session |
| `GET` | `/dashboard` | Profile + Feed page |
| `GET` | `/api/comments/{mediaId}` | Fetch comments for a post |
| `POST` | `/api/comments/{mediaId}/add` | Post new comment |
| `POST` | `/api/comments/{commentId}/reply` | Reply to a comment |
| `GET` | `/api/media?after={cursor}` | Load next page of media |

---

## 🧩 Key Implementation Notes

- **CSRF protection** is applied to all POST routes via Laravel's built-in `VerifyCsrfToken` middleware. The AJAX calls include the `X-CSRF-TOKEN` header from the meta tag.
- **Token expiry** is checked on every protected request by `InstagramAuthenticated` middleware.
- **Long-lived tokens** (60 days) are requested automatically after the initial OAuth exchange — no manual refresh needed for the assessment period.
- The app stays in **development mode** — no App Review required. Only accounts added as Testers in the Meta dashboard can log in.

---

## 📦 Dependencies

```json
{
  "guzzlehttp/guzzle": "^7.2",
  "laravel/framework": "^9.0"
}
```

No additional packages needed — Laravel's Http facade wraps Guzzle.

---

## 🐛 Troubleshooting

| Problem | Fix |
|---|---|
| `redirect_uri_mismatch` | Ensure the URI in `.env` exactly matches what's entered in the Meta dashboard (including trailing slash or lack thereof) |
| `Invalid platform app` | Make sure your Instagram account is added as a Tester |
| Token works but profile is empty | Ensure `instagram_business_basic` scope is approved |
| Comment API returns 403 | Ensure `instagram_business_manage_comments` scope is included |
| HTTPS error locally | Use ngrok or Laravel Valet's `valet secure` |

---
