# Bogr

Bogr is a small Tumblr-inspired social blogging application built as the ASE 230 final project. Users can create accounts, publish text and image posts, connect with other users, and contact support. Administrators can review and update support requests.

## Team

- Sydney Boomer
- Victoria Deitsch

## Implemented Features

- User registration, password hashing, login, logout, and session-based access control.
- Public welcome page and authenticated-user pages.
- Create text posts with an optional image upload. Uploads are size-limited and checked by MIME type.
- A user profile that displays the signed-in user's posts.
- Search for users, send friend requests, accept or reject incoming requests, and remove friends.
- Support request form with Tumblr-related categories and server-side validation.
- User support-request history and status display.
- Admin-only support inbox with search, status/topic filters, and status updates.
- Responsive layouts, shared navigation, and a light/dark theme toggle.

## Requirements

- Windows with [XAMPP](https://www.apachefriends.org/) or another local PHP and MySQL/MariaDB environment.
- PHP 8.2 or newer, with PDO MySQL (`pdo_mysql`) and Fileinfo (`fileinfo`) enabled.
- MySQL or MariaDB. The project was developed with MariaDB 10.4.
- A modern web browser.
- No Composer, Node.js, or external PHP packages are required.

## Installation and Configuration

1. Install and start Apache and MySQL in XAMPP.
2. Place or clone this repository into the web root. For the default project URL below, use:
   `https://github.com/SydneyBoomer/ASE230-Final-Project.git`
3. If your local database does not use XAMPP's defaults, update the connection settings in `db/db.php`. The defaults are database `bogr`, host `127.0.0.1`, user `root`, and a blank password; these are for local development only.
4. Create and import the database as described in [Database Setup](#database-setup).
5. Ensure PHP can write to `uploads\posts` so image posts can be saved.

## Database Setup

The application uses MySQL/MariaDB and PDO. The base schema and sample data are in `db/bogr.sql`.

### Using phpMyAdmin

1. Open `http://localhost/phpmyadmin`.
2. Create a database named `bogr` using `utf8mb4`.
3. Select the `bogr` database, choose **Import**, and import `db/bogr.sql`.
4. Select `bogr` again and import `db/create_support_tickets.sql`. This migration is safe to run if the support table is already present.

The SQL dump includes the application tables and a sample `demo_user` record. The support-ticket migration creates the table used by the user support page and admin inbox.

To grant administrator access to the demo admin account after registering it (see [Demo Accounts](#demo-accounts)), run:

```sql
UPDATE users
SET role = 'admin'
WHERE email = 'admin@bogr.test';
```

## Launching the Application

1. Start Apache and MySQL in XAMPP.
2. Visit `http://localhost/ASE230/ASE230-Final-Project/pages/home/index.php`.
3. Create an account at `http://localhost/ASE230/ASE230-Final-Project/pages/createAccount/createAccount.php`, or sign in at `http://localhost/ASE230/ASE230-Final-Project/pages/login/login.php`.
4. After login, use the navbar to visit the profile, friends, post creation, and support pages. An administrator sees the support inbox in place of the regular support link.

If you put the project in a different folder under the web root, replace `ASE230/ASE230-Final-Project` in the URLs with that folder path.

## Demo Accounts

These are local demonstration credentials. They are present in the populated development database. For a fresh import, register the accounts through the create-account page using the emails and passwords below, then run the SQL role update above to enable the admin account.

| Access | Username | Email (login) | Password |
|---|---|---|---|
| Authenticated user | `mossy_mira` | `mossy_mira@bogr.test` | `014b20afc57852c4338215c1` |
| Authenticated user | `starlit_post` | `starlit_post@bogr.test` | `34c1ea30e2350e1e8772335c` |
| Administrator | `admin` | `admin@bogr.test` | `260b5c29bd6ce300ee6d24ef` |

These accounts and passwords are for local evaluation only. Do not reuse them outside this project.

## Known Limitations

- The authenticated feed page is currently a placeholder; it does not yet show a combined feed of posts.
- Profiles currently show only the signed-in user's own posts. Public profile browsing and friends-only post visibility are not implemented.
- Likes and comments have database tables, but the corresponding user-facing interactions are not implemented.
- Support requests can be viewed and have their status changed by admins, but there is no ticket-reply or email-notification workflow.
- Administrator roles must currently be assigned directly in the database; there is no admin user-management screen.

## Repository

[github.com/SydneyBoomer/ASE230-Final-Project](https://github.com/SydneyBoomer/ASE230-Final-Project)
