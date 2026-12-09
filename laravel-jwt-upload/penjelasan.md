# FlipPlay API — JWT Authentication, RBAC & File Storage

A RESTful API built with **Laravel** that implements **JWT authentication**, **role-based access control (RBAC)**, and **file upload & storage** for a book library system (books, members, and borrowing).

> Practical assignment: Web Programming Module 5 (Authentication, Middleware & File Storage) — UMM Informatics Lab.

---

## Table of Contents
- [Features](#features)
- [Tech Stack](#tech-stack)
- [Role & Access Rights](#role--access-rights)
- [API Endpoints](#api-endpoints)
- [Screenshots](#screenshots)
- [Installation](#installation)
- [Environment Variables](#environment-variables)
- [Testing with Postman](#testing-with-postman)
- [Project Structure](#project-structure)
- [Author](#author)

---

## Features

### 1. JWT Authentication
- User registration and login.
- Access token issued on login (Bearer token).
- Protected routes via `auth` middleware.
- Get the current user's profile and logout (token invalidation).

### 2. Role-Based Access Control (RBAC)
- Two roles: **admin** and **user**.
- Custom middleware checks the role before a request reaches the controller.
- Unauthorized access returns `401 Unauthorized` / `403 Forbidden`.

### 3. Book Management
- View books (all authenticated users).
- Create, update, and delete books (**admin only**).
- Upload a **book cover image**, validated by type and size.

### 4. Member Management
- Full CRUD for members (**admin only**).

### 5. Borrowing System
- **Borrow** and **return** books (user and admin).

### 6. File Upload & Storage
- Upload files with `multipart/form-data`.
- Files stored with Laravel Storage (`public` disk) and served via `storage:link`.
- File validation (mime type, max size).
- Update a record together with a new file (old file is replaced).

---

## Tech Stack

| Component | Technology |
|---|---|
| Framework | Laravel |
| Language | PHP |
| Authentication | JWT (`tymon/jwt-auth`) |
| Database | MySQL |
| File storage | Laravel Storage (local/public disk) |
| API testing | Postman |

---

## Role & Access Rights

| Action | Guest | User | Admin |
|---|:---:|:---:|:---:|
| Register / Login | ✅ | ✅ | ✅ |
| View books | ❌ | ✅ | ✅ |
| Create / update / delete books | ❌ | ❌ | ✅ |
| Members CRUD | ❌ | ❌ | ✅ |
| Borrow book | ❌ | ✅ | ✅ |
| Return book | ❌ | ✅ | ✅ |

---

## API Endpoints

> Adjust the paths below to match your `routes/api.php`.

### Auth
| Method | Endpoint | Description | Access |
|---|---|---|---|
| POST | `/api/register` | Register a new user | Public |
| POST | `/api/login` | Login and get JWT token | Public |
| GET | `/api/me` | Get current user | Authenticated |
| POST | `/api/logout` | Logout | Authenticated |

### Books
| Method | Endpoint | Description | Access |
|---|---|---|---|
| GET | `/api/books` | List books | User, Admin |
| POST | `/api/books` | Create book (with cover upload) | Admin |
| PATCH | `/api/books/{id}` | Update book (optional new file) | Admin |
| DELETE | `/api/books/{id}` | Delete book | Admin |

### Members
| Method | Endpoint | Description | Access |
|---|---|---|---|
| GET / POST | `/api/members` | List / create member | Admin |
| GET / PATCH / DELETE | `/api/members/{id}` | Show / update / delete member | Admin |

### Borrowing
| Method | Endpoint | Description | Access |
|---|---|---|---|
| POST | `/api/borrow-book` | Borrow a book | User, Admin |
| POST | `/api/return-book` | Return a book | User, Admin |

---

## Screenshots

### Register
![Register](screenshots/register.png)

### Login & JWT Token
![Login](screenshots/login.png)

### Unauthorized Access (No Token)
![Unauthorized](screenshots/unauthorized.png)

### RBAC — Forbidden for Non-Admin
![Forbidden](screenshots/forbiddenLogin.png)

### List
![Books List](screenshots/listfile.png)

### Create with File Upload
![Upload](screenshots/upfile.jpeg)

### user
![Update](screenshots/me.png)

### Refresh Token
![Image](screenshots/refresh_token.png)

### log out
![Members](screenshots/logout.png)

### invalid register
![Borrow Return](screenshots/invalidRegister.png)

### Download File (harus berbayar jadi tidak bisa menampilkan outputnya)
![Borrow Return](screenshots/downloadFile.png)

### Detail File
![Borrow Return](screenshots/detailFile.png)

### Delete file
![Borrow Return](screenshots/delete.png)

---

## Installation

```bash
# 1. Clone the repository
git clone https://github.com/DyaDeckk/project-JWT-file-upl-and-storage-EA.git
cd project-JWT-file-upl-and-storage-EA

# 2. Install dependencies
composer install

# 3. Copy environment file
cp .env.example .env

# 4. Generate app key and JWT secret
php artisan key:generate
php artisan jwt:secret

# 5. Configure database in .env, then migrate (and seed if available)
php artisan migrate --seed

# 6. Create the storage symlink (required for uploaded files)
php artisan storage:link

# 7. Run the server
php artisan serve
```

The API runs at `http://127.0.0.1:8000`.

---

## Environment Variables

```env
APP_NAME=FlipPlay
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database
DB_USERNAME=root
DB_PASSWORD=

JWT_SECRET=generated_by_artisan
FILESYSTEM_DISK=public
```

---

## Testing with Postman

1. `POST /api/login` → copy the `token` from the response.
2. In other requests, open **Authorization → Bearer Token** and paste the token.
3. For file upload, use **Body → form-data** and set the file field type to **File**.
4. For `PATCH` with a file, send as `POST` with `_method=PATCH` in form-data (Laravel limitation with multipart).

---

## Project Structure

```
app/
├── Http/
│   ├── Controllers/     # Auth, Book, Member, Borrow controllers
│   └── Middleware/      # Role (RBAC) middleware
├── Models/
routes/
└── api.php              # API routes + middleware groups
storage/app/public/      # Uploaded files
screenshots/             # README screenshots
```

---

## Author

**Hazel** — Universitas Muhammadiyah Malang (UMM)
GitHub: [@DyaDeckk](https://github.com/DyaDeckk)
