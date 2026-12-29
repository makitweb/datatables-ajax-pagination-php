# DataTables AJAX Pagination with Search and Sort using PHP

Server-side pagination, searching and sorting with DataTables 3.1.8, PHP and MySQL. Only the records for the current page are loaded from the database.

**Full tutorial with step-by-step explanation:** [DataTables AJAX Pagination with Search and Sort using PHP](https://makitweb.com/datatables-ajax-pagination-with-search-and-sort-php/)

**Live demo:** [View demo](https://makitweb.com/demos/datatables-ajax-pagination-with-search-and-sort-php)

## Features

- Server-side pagination, search (name, email, city) and column sorting
- MySQLi prepared statements
- Allowlist for the sort column and direction
- Cell values shown as plain text
- No jQuery needed (DataTables 3)

## Requirements

- PHP with the MySQLi extension
- MySQL or MariaDB
- Internet connection (DataTables is loaded from its CDN)

## Installation

1. Clone the repository into your web server folder:

   ```bash
   git clone https://github.com/makitweb/datatables-ajax-pagination-php.git
   ```

2. Create a database:

   ```sql
   CREATE DATABASE tutorial;
   ```

3. Import `database.sql` into it (with phpMyAdmin, or from the command line):

   ```bash
   mysql -u root -p tutorial < database.sql
   ```

4. Set your database username and password in `config.php`.

5. Open `index.php` through your web server, for example `http://localhost/datatables-ajax-pagination-php/index.php`.

## Files

| File | Purpose |
|---|---|
| `index.php` | HTML table and DataTables includes |
| `script.js` | DataTables setup |
| `ajaxfile.php` | Handles the AJAX request and returns JSON |
| `config.php` | Database connection |
| `database.sql` | Employee table with sample records |

## How it works

DataTables sends `draw`, `start`, `length`, `search` and `order` to `ajaxfile.php`. PHP counts the records, fetches the requested page and returns `draw`, `recordsTotal`, `recordsFiltered` and `data`.

## More tutorials

- [PDO version of this tutorial](https://makitweb.com/datatable-ajax-pagination-with-php-and-pdo/)
- [More programming tutorials on Makitweb](https://makitweb.com/)

## Author

Yogesh Singh - [makitweb.com](https://makitweb.com/)
