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
├── index.php
├── process.php
├── config.php
├── styles.css
├── script.js
├── README.md
└── .gitignore
```

## Run Locally

Requirements:

- PHP 8.2 or newer

From the project directory:

```bash
cd ~/Documents/web_assignment
php -S localhost:8000
```

Open `http://localhost:8000/index.php`.

## Test Checklist

1. Submit the form with an empty required field and verify the browser error feedback.
2. Submit an invalid email or mobile number.
3. Verify that the declaration is mandatory.
4. Submit valid information and confirm that a server-generated reference is displayed.
5. Use **Print Application** or the browser Save as PDF feature.
6. Test the layout at mobile and desktop widths.

## GitHub

Repository: `https://github.com/shwetaganagi/web-assignment`

Commands:

```bash
git init
git add .
git commit -m "Build online application registration system"
git branch -M main
git remote add origin https://github.com/shwetaganagi/web-assignment.git
git push -u origin main
```

Creating or updating the public repository requires permission from the account owner.

## PHP-Compatible Cloud Hosting

GitHub Pages cannot run PHP. For live hosting, use InfinityFree or another PHP/MySQL-compatible host.

1. Create an InfinityFree account and hosting account.
2. Create a subdomain.
3. Open the hosting file manager or FTP client.
4. Upload the project files to the `htdocs` public directory.
5. Visit `https://your-subdomain/ index.php` and test the full form.
6. Verify the hosted PHP POST result and print workflow before sharing a live URL.

Do not upload credentials, API keys, `.env` files, or personal information.

## Screenshots

Add screenshots of the form and submission confirmation here for the practical presentation.
