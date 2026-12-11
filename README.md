# Online Student Registration Portal

A responsive **Online Student Application and Registration Web Application** built using **HTML5**, **CSS3**, **JavaScript**, **jQuery**, and **PHP** for **Web Programming Assignment-2 (5 Marks)**.

## Assignment Description

Build an interactive web application that accepts student registration details through a structured form, validates inputs on both the client side and server side, and displays a formatted application confirmation page in the browser upon successful submission.

## Project Objective

Demonstrate full-stack form handling without a database by combining semantic HTML5 form controls, responsive CSS3 styling, jQuery client-side validation, and PHP `POST` processing with `htmlspecialchars()` XSS protection.

## Features

- **Home & Instructions (`index.php`)**: Welcome section, registration instructions, responsive navigation bar, and an **Apply Now** button that scrolls smoothly to the form.
- **Structured 14-Field Application Form (`index.php`)**:
  - **Personal Information**: Full Name, Date of Birth, Gender, Email Address, Mobile Number
  - **Address Information**: Full Address, State, District, PIN Code
  - **Educational Information**: Previous Qualification, School / College Name, Percentage or CGPA
  - **Application Information**: Course Applying For, Preferred Study Mode (Online / Offline)
- **Client-Side Validation (`js/script.js`)**: Required checks, email format check, 10-digit mobile number check, 6-digit PIN code check, date of birth check, and accessible inline error messages.
- **Server-Side PHP Processing (`submit.php`)**: Validates all 14 fields on the server, preserves entered values if validation fails, escapes all output with `htmlspecialchars()`, and renders the confirmation summary with **Print Application** (`css/print.css`) and **Back to Home** buttons.

## Technologies Used

- **HTML5**: Semantic elements, `<fieldset>`/`<legend>`, accessible labels
- **CSS3**: Navy blue, white, and light blue theme, responsive Grid/Flexbox, dedicated `print.css`
- **JavaScript & jQuery 3.7.1**: Client-side validation, smooth scrolling, mobile menu, print trigger
- **PHP 8+**: `POST` form processing, server-side validation, session-based error preservation, `htmlspecialchars()` sanitization

## Folder Structure

```text
online-registration/
├── index.php
├── submit.php
├── css/
│   ├── style.css
│   └── print.css
├── js/
│   └── script.js
├── Dockerfile
├── README.md
└── .gitignore
```

## Instructions to Run Locally

Requires PHP 8.0+ (e.g., XAMPP, Laragon, or system PHP):

```bash
cd online-registration
php -S localhost:8080
```

Then open `http://localhost:8080/index.php` in your browser.

*(If using XAMPP Apache, copy `online-registration` into `C:\xampp\htdocs\online-registration` and visit `http://localhost/online-registration/index.php`.)*

## PHP Hosting & Cloud Deployment Instructions

> **Important:** Do **not** deploy this project as a Render Static Site, because static site hosting cannot execute PHP files (`index.php` and `submit.php`).

### Option A: Deploy on Render using Docker (Recommended)
1. Push the `online-registration` folder to a GitHub repository named `online-registration`.
2. In **Render**, click **New +** &rarr; **Web Service**.
3. Connect your `online-registration` GitHub repository.
4. Choose **Runtime**: `Docker` and keep **Dockerfile Path** as `./Dockerfile`.
5. Click **Create Web Service**. Render automatically provides the `PORT` environment variable, and the `Dockerfile` runs PHP listening on `0.0.0.0:$PORT`.

### Option B: Traditional PHP Hosting (e.g., InfinityFree, 000webhost, Railway, or cPanel)
1. Upload all files inside `online-registration/` (`index.php`, `submit.php`, `css/`, `js/`) to your host's `public_html` or web root directory.
2. Ensure PHP 8.0+ is enabled on the hosting control panel.
3. Visit your domain URL to access `index.php`.

## Live Website URL

- `https://<your-deployed-app-url>` *(Replace with your actual live URL after deployment)*
