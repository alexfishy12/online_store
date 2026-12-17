# Online Store

<details>
<summary>Table of Contents</summary>

1. [Summary](#summary)
2. [Features](#features)
3. [Technologies](#technologies)
4. [What I Learned](#what-i-learned)
5. [Setup and Installation](#setup-and-installation)
6. [Contact](#contact)

</details>

## Summary
A database-driven online store built for CPS 5740 (Advanced Database Systems) at Kean University, Fall 2023. Visitors browse and search products, customers create accounts and place orders, employees manage the catalog, and managers see sales reports, all backed by a MySQL schema designed for the course.

## Features
- **Product search**: multi-keyword, case-insensitive search for visitors, customers and employees.
- **Customer accounts**: sign-up, login, a personalized home page (a cookie remembers the customer), ordering, and order history.
- **Safe ordering**: each order runs in a transaction with `SELECT … FOR UPDATE` row locks, so two customers can't buy the last unit of the same product; it rolls back on any failure.
- **Employee tools**: add, update and search products, view vendors; employee passwords are checked against SHA-256 hashes.
- **Manager reports**: sales reports by period and type.
- **Vendor map**: employees see every vendor's location plotted on a Google Map.
- **SQL injection protection**: every query uses prepared statements with bound parameters.

## Technologies
- PHP (mysqli)
- MySQL
- HTML and CSS

## What I Learned
- **Relational design**: primary and foreign keys across my own tables and the course's shared `VENDOR` and `EMPLOYEE2` tables.
- **Concurrency control**: transactions and row-level locks to keep stock counts correct under simultaneous orders.
- **Secure queries**: prepared statements instead of string-built SQL.
- **Sessions and cookies**: keeping users signed in and personalizing pages.

## Setup and Installation
1. Clone the repo: `git clone https://github.com/alexfishy12/online_store.git`
2. Create a MySQL database and run the table definitions in `queries.sql`. The original project also used the course's shared `CPS5740` database (`VENDOR`, `EMPLOYEE2`, `CUSTOMER`), which isn't included.
3. Set the database connection through environment variables: `DB_HOST`, `DB_USER`, `DB_PASSWORD`, `DB_NAME`.
4. For the vendor map, put your own Google Maps JavaScript API key in `employee_view_vendors.php` (it replaces `***REMOVED***`).
5. Serve the folder with PHP and Apache (or `php -S localhost:8000`) and open `index.html`.

## Contact
- Alexander J. Fisher - alexfisher0330@gmail.com
- LinkedIn - www.linkedin.com/in/alexjfisher
