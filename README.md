This is the cleaned bridge-site package.

Important cleanup already applied:
- removed config/imap.php
- removed config/sanctum.php
- removed config/permission.php
- added app/Http/Controllers/Controller.php
- replaced app/Console/Kernel.php with a minimal version

# Hello Transport Bridge Site

This is a separate public one-page bridge website for your current flow.

## What this project does

- Shows a new marketing-style one-page website
- Opens **Signup** and **Login** modals
- Sends **signup** to DayDispatch through a bridge endpoint
- Sends **login** to DayDispatch and receives a short-lived SSO redirect URL
- Redirects the user into DayDispatch **without showing a second login form**
- Keeps **email verification** and **full profile completion** inside DayDispatch
- Includes an optional HR portal bridge patch if you want employee-side SSO later

## Current flow this preserves

1. User signs up on the new website
2. DayDispatch sends verification email
3. User verifies email
4. User logs in on the new website
5. User gets redirected straight into DayDispatch session
6. User fills the detailed profile form inside DayDispatch

## Files to use

### Main bridge project
- `app/Http/Controllers/LandingController.php`
- `app/Http/Controllers/Auth/BridgeAuthController.php`
- `app/Services/DayDispatchClient.php`
- `config/bridge.php`
- `resources/views/landing.blade.php`
- `public/assets/css/bridge.css`
- `public/assets/js/bridge.js`

### Integration patches
- `integration/daydispatch/*`
- `integration/hrportal/*`

## Setup

1. Create a fresh database file or use MySQL as you prefer
2. Copy `.env.example` to `.env`
3. Set these values:

```env
APP_URL=https://your-bridge-domain.com
DAYDISPATCH_BASE_URL=https://your-daydispatch-domain.com
DAYDISPATCH_REGISTER_ENDPOINT=/bridge/register
DAYDISPATCH_LOGIN_ENDPOINT=/bridge/login
DAYDISPATCH_SHARED_KEY=change-this-shared-key

HRPORTAL_BASE_URL=https://your-hr-domain.com
HRPORTAL_SSO_ENDPOINT=/bridge/login
HRPORTAL_SHARED_KEY=change-this-hr-key
```

4. Run normal Laravel setup:

```bash
composer install
php artisan key:generate
php artisan migrate
```

5. Add the DayDispatch patch from `integration/daydispatch`
6. Optional: add the HR portal patch from `integration/hrportal`

## Important note

Your current DayDispatch login has an OTP screen. Because your requirement was **no second login on DayDispatch**, the bridge SSO patch logs the user directly into the DayDispatch session after credentials are verified server-to-server.

If you want OTP to remain mandatory, use the bridge website only for signup and redirect login users to the original DayDispatch login page instead.
