# Veyra — Fintech UI

A responsive PHP fintech interface built on a small MVC structure with a
`public/` document root. Every page is standalone fixed UI markup — there is no
database, no session and no data layer.

## Serving

Point the web server document root at `public/` (e.g. Laragon site document
root = `veyra/public`). For quick local testing:

```text
php -S 127.0.0.1:8080 -t public
```

## Pages

URLs are one file per page inside `public/` (unchanged from the flat UI):

- `/index.php` (splash), `/splash.php`, `/welcome.php`, `/login.php`,
  `/register.php`, `/verify-otp.php`
- `/dashboard/index.php`, `/dashboard/transactions.php`,
  `/dashboard/transaction.php`, `/dashboard/beneficiaries.php`,
  `/dashboard/notifications.php`
- `/transfers/index.php`, `/transfers/banks.php`, `/transfers/recipient.php`,
  `/transfers/confirmation.php`, `/transfers/payment.php`, `/transfers/pin.php`,
  `/transfers/success.php`
- `/wallet/fund.php`, `/wallet/withdraw.php`
- `/account/profile.php`, `/account/settings.php`, `/account/security.php`,
  `/account/support.php`

## Structure

```text
veyra/
├── public/                     # document root
│   ├── index.php               # thin entry scripts, one per URL
│   ├── dashboard/ transfers/ wallet/ account/
│   └── assets/
│       ├── css/style.css
│       └── js/app.js
├── app/
│   ├── bootstrap.php           # autoloader (App\ → app/) + VIEW_PATH
│   ├── core/
│   │   └── Controller.php      # base controller: render(view, data)
│   ├── controllers/             # request → action → view dispatch
│   │   ├── SplashController.php
│   │   ├── WelcomeController.php
│   │   ├── AuthController.php  login · register · otp
│   │   ├── DashboardController.php
│   │   ├── TransferController.php
│   │   ├── WalletController.php
│   │   └── AccountController.php
│   ├── models/                 # empty scaffold, see models/README.md
│   └── views/                  # fixed UI markup
│       ├── partials/           # sidebar · header · footer · bottom-nav · transactions
│       ├── splash.php … verify-otp.php
│       └── dashboard/ transfers/ wallet/ account/
└── README.md
```

## Request flow

```text
public/login.php
  → require app/bootstrap.php
  → (new App\Controllers\AuthController())->login()
  → App\Core\Controller::render('login')
  → require app/views/login.php   (+ any partials via VIEW_PATH)
```

There is no front controller and no query-string router: each URL maps to one
entry script, one controller action and one view file.
