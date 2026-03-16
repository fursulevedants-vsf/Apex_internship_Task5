# Write Wave - Blog Platform (Task 5 Final Project)

## Project Overview
Write Wave is a secure, role-based, multi-user blog platform built using PHP and MySQL. It allows users to read, create, edit, and delete blog posts based on their authorized roles (Admin, Editor, Viewer). The application features a modern "Glassmorphism" UI design for an elegant user experience. 

This project is the culmination of Tasks 1-5, bringing together basic CRUD operations, robust search and pagination, stringent Role-Based Access Control (RBAC), and enterprise-grade security mechanisms into a single, production-ready system.

### Folder Structure
*   `assets/` - Contains the global CSS styles (`style.css`) and JavaScript logic (`script.js`).
*   `includes/` - Backend helper classes:
    *   `Auth.php` - Handles RBAC permissions, session state, and CSRF token generation/verification.
    *   `Validator.php` - A robust server-side validation engine for form inputs.
*   `partials/` - Reusable UI components like `header.php` and `footer.php` to maintain a consistent layout.
*   `Root directory` - Public-facing pages (`index.php`, `welcome.php`), authentication flows (`login.php`, `register.php`), and CRUD action pages (`create.php`, `edit.php`, `delete.php`).

## Setup Instructions

**Prerequisites:** PHP 8+ and a running MySQL server (e.g., via XAMPP).

1.  **Clone / Download:** Place the project folder into your web server's document root (e.g., `C:\xampp\htdocs\Task4`).
2.  **Database Setup:**
    *   Open phpMyAdmin or your preferred SQL client.
    *   Create a new database named `blog`.
    *   Import the included `database_dump.sql` file. This will build the `users` and `posts` tables and seed the database with testing data.
3.  **Configuration:**
    *   Open `config.php`.
    *   Ensure the `$user` and `$pass` match your local MySQL credentials (default XAMPP is root with an empty password).
4.  **Run the Application:**
    *   Navigate to `http://localhost/Task4/Apex_internship_task4/welcome.php` in your browser.
    *   **Test Accounts (Password for all is `password123`):**
        *   Admin: `admin_user`
        *   Editor: `editor_user`
        *   Viewer: `viewer_user`

## Feature Documentation

### 1. CRUD Operations (Create, Read, Update, Delete)
*   **Create (`create.php`):** Authenticated users (Admin/Editor) can author new posts. The form retains user input if server-side validation fails.
*   **Read (`index.php`):** Displays a tabulated list of posts belonging to the logged-in user.
*   **Update (`edit.php`):** Users can modify existing posts. The original post data is fetched and populated into the form. Changes are validated and securely saved.
*   **Delete (`delete.php` & `index.php`):** Deletes a post. Implemented via a POST request form (rather than a simple GET hyperlink) to prevent CSRF vulnerabilities.

### 2. Search and Pagination
*   **Pagination (`index.php`):** Results are limited to 5 posts per page. The application calculates the total number of pages and generates dynamic pagination links.
*   **Search (`index.php`):** Users can search posts by `title` or `content`. 
*   **Integration:** The search query is appended to the pagination query parameters `(?page=X&search=Y)`. This ensures that when a user navigates from "Page 1" to "Page 2" of a search result, their search filter is not erased.

### 3. Authentication & Role-Based Access Control (RBAC)
*   **Sessions (`login.php`, `logout.php`):** Users authenticate with their username and hashed password. Upon success, their `user_id` is stored in a secure PHP session.
*   **RBAC (`Auth.php`):** Three distinct roles govern the platform:
    *   **Admin:** Full access (Create, Read, Update, Delete). *Future capability: manage users.*
    *   **Editor:** Standard access (Create, Read, Update, Delete own posts).
    *   **Viewer:** Read-only access context.
*   **The Guard System:** Every protected page calls `Auth::guard('permission')` at the very top. If a user attempts to access a URL directly (e.g., a viewer typing `/create.php`), the guard intercepts the request and returns a 403 Forbidden error.
*   **Real-time Roles:** The application queries the database for the user's role on protected actions rather than relying strictly on the session cache, preventing "stale" permissions if an admin changes a user's role mid-session.

## Security Documentation

### 1. SQL Injection Prevention (Prepared Statements)
**What it is:** An attack where a user inputs malicious SQL code into a form field (e.g., `' OR '1'='1 --`), tricking the database into executing unintended commands.
**How we prevent it:** All database queries utilize **PDO Prepared Statements**. Instead of string concatenation, we use named placeholders (e.g., `:username`). The PDO driver automatically sanitizes the input, ensuring that the database treats the input strictly as data, never as executable code. Furthermore, `PDO::ATTR_EMULATE_PREPARES` is set to `false` in `config.php` to enforce "real" prepared statements at the database level.

### 2. Cross-Site Scripting (XSS) Prevention
**What it is:** An attack where malicious JavaScript is injected into the database and then executed in the browsers of other users who view that data.
**How we prevent it:** 
*   **Escape Output:** Every piece of user-generated content rendered in the UI is wrapped in `htmlspecialchars()`. This converts dangerous characters (like `<script>`) into safe HTML entities (like `&lt;script&gt;`).
*   **Content Security Policy (CSP):** `config.php` sends strict HTTP headers that instruct the browser to only execute scripts originating from trusted sources (our domain and specific CDNs), blocking unauthorized inline scripts outright.

### 3. Cross-Site Request Forgery (CSRF) Protection
**What it is:** An attack that forces an authenticated user to execute unwanted actions (like deleting a post) on a web application in which they are currently authenticated, often via a hidden image link on a third-party site.
**How we prevent it:** We use the **Synchronizer Token Pattern**. `Auth.php` generates a random, cryptographically secure string (the CSRF token) and stores it in the user's session. This token is injected as a hidden `<input>` inside every state-changing POST form (Create, Edit, Delete, Register). When the form is submitted, the server verifies that the submitted token perfectly matches the token in the session. If it doesn't, the request is rejected with a 403 error.

### 4. Password Security
Passwords are never stored in plain text. They are hashed using PHP's native `password_hash()` utilizing the **BCRYPT** algorithm, which incorporates automated salting. Verification is handled via `password_verify()`.

### 5. Error Handling & Exposure Prevention
*   **Try/Catch Blocks:** All database execution logic is wrapped in `try/catch(PDOException)` blocks.
*   **Production Configuration:** In `config.php`, `display_errors` is set to `0` and `log_errors` is set to `1`. If an error occurs, the user sees a friendly generic message ("A database error occurred"), while the sensitive stack trace and database structure are securely logged to a concealed server-side `error.log` file.
*   **Directory Protection:** A `.htaccess` file prevents outside users from navigating to the `includes/` directory or accessing `config.php` directly in their browser.

## Known Limitations
*   **Rate Limiting:** There is currently no brute-force rate limiting on the login or registration forms. A malicious actor could attempt to guess passwords without triggering a lockout timeline.
*   **Password Complexity:** The validation engine requires a minimum of 6 characters but does not enforce special characters or numbers.
*   **Admin Panel:** While the RBAC architecture supports an 'admin' role, a dedicated admin dashboard UI to actively manage other users' roles is slated for a future release (v2.0).
*   **Email Verification:** Registration does not require an email or verification link.

## User Guide
*   **Viewers (Role: viewer):** Can log in and view the primary dashboard `index.php`, but will not see action buttons (Edit, Delete, Create Post). Attempting to manually navigate to those pages will result in a 403 Error.
*   **Editors (Role: editor):** Can freely Create, Edit, and Delete their own posts from their tailored dashboard.
*   **Admins (Role: admin):** Have the same privileges as Editors, but the systemic architecture allows them to bypass `user_id` ownership constraints for administrative oversight.
