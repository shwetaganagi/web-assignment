# Online Application and Registration System

A responsive PHP web application for submitting and printing a formatted online application.

## Features

- Personal, academic, and application information sections
- Client-side jQuery validation and server-side PHP validation
- CSRF-protected POST submissions
- Escaped output to prevent unsafe HTML display
- Successful submission confirmation with an automatically generated reference number
- Print and Save as PDF support through an A4 print stylesheet
- Responsive desktop, tablet, and mobile layout
- No database or permanent storage

## Technologies

- HTML5
- CSS3
- JavaScript
- jQuery 3.7.1
- PHP 8.2+

## Project Structure

```text
.
├── public/
│   ├── index.php
│   ├── process.php
│   ├── styles.css
│   └── script.js
├── Caddyfile
├── Dockerfile
├── .dockerignore
├── config.php
├── README.md
└── .gitignore
```

## Run Locally

Requirements:

- PHP 8.2 or newer

From the project directory:

```bash
cd ~/Documents/web_assignment
php -S localhost:8000 -t public
```

Open `http://localhost:8000/index.php`. In local development, the CSRF signer uses a development-only key; production refuses to start serving forms without `VERCEL_CSRF_SECRET`.

## Test Checklist

1. Submit the form with an empty required field and verify the browser error feedback.
2. Submit an invalid email or mobile number.
3. Verify that the declaration is mandatory.
4. Submit valid information and confirm that a server-generated reference is displayed.
5. Use **Print Application** or the browser Save as PDF feature.
6. Test the layout at mobile and desktop widths.

## GitHub

Repository: `https://github.com/shwetaganagi/web-assignment`

The existing Git remote is `origin`. After reviewing your local changes, commit and push them to update the repository:

```bash
git add .
git commit -m "Prepare PHP application for Vercel containers"
git push origin main
```

Do not initialize a second repository or add credentials to Git.

## Deploy to Vercel with FrankenPHP

Vercel runs this PHP application as a Docker container using FrankenPHP (PHP + Caddy). The Dockerfile is at the repository root, and Caddy serves only `public/`; `config.php` is copied above the document root. No `vercel.json` or Composer setup is needed for this dependency-free app.

The form uses a short-lived, HMAC-signed double-submit CSRF cookie instead of file-based PHP sessions, so verification works across stateless container instances. Configure this Vercel Environment Variable for Production and Preview:

- `VERCEL_CSRF_SECRET`: random secret of at least 32 characters. Generate one locally with `openssl rand -hex 32`; enter it only in Vercel Project Settings → Environment Variables. Do not commit it or paste it into source files.

Deployment steps:

1. Sign in to [Vercel](https://vercel.com/) with GitHub and import `shwetaganagi/web-assignment`.
2. Set the project root to the repository root and use the **Container** preset if prompted. Vercel detects the root `Dockerfile`; no custom framework build command is needed.
3. Add `VERCEL_CSRF_SECRET` as a Vercel Environment Variable for the environments to deploy.
4. Deploy and inspect build/runtime logs.
5. Test the public form, valid and invalid submissions, static assets, and print/PDF output.

Vercel provides a public HTTPS deployment URL after successful deployment. This repository is not considered deployed until its live URL has been tested. Do not use GitHub Pages for PHP.

### Local Docker test

With Docker Desktop running:

```bash
docker build -t web-assignment .
docker run --rm -p 8000:80 -e VERCEL_CSRF_SECRET="$(openssl rand -hex 32)" web-assignment
```

Open `http://localhost:8000/index.php`. For a quicker local-only run, use the PHP built-in server described above.

### Vercel CLI alternative

If needed, install Node.js and Vercel CLI, sign in, and deploy from the repository root:

```bash
npm install --global vercel
vercel login
vercel link
vercel project update --framework container --yes
vercel deploy
vercel deploy --prod
```

Add the same secret in Vercel project settings before the production deployment. Vercel CLI links the project and starts deployment; it does not bypass the required environment configuration.

## Other PHP-Compatible Hosting

GitHub Pages cannot run PHP. For live hosting, use InfinityFree or another PHP/MySQL-compatible host.

1. Create an InfinityFree account and hosting account.
2. Create a subdomain.
3. Open the hosting file manager or FTP client.
4. Upload the project files to the `htdocs` public directory.
5. Visit `https://your-subdomain/index.php` and test the full form.
6. Verify the hosted PHP POST result and print workflow before sharing a live URL.

Do not upload credentials, API keys, `.env` files, or personal information.

## Screenshots

Add screenshots of the form and submission confirmation here for the practical presentation.
