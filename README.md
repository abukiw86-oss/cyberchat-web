 
#  CyberChat —   Web Messaging Platform

<p align="center">
  <img src="https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white" />
  <img src="https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white" />
  <img src="https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black" />
  <img src="https://img.shields.io/badge/Live_Demo-Success?style=for-the-badge&logo=google-chrome&logoColor=white&link=https://cyberchat.unaux.com/" />
</p>

**CyberChat** is a lightweight, real-time web messaging application designed for speed, privacy, and seamless communication. Built as a full-stack solution, it demonstrates how to handle real-time data flow and secure authentication within a shared hosting environment.

🌐 **Live Demo:** [https://cyberchat.unaux.com/](https://cyberchat.unaux.com/)

---

##  Key Features

- **Secure Auth:** Robust registration and login system with session-based security that uses recovery phrase instead of email.
- **Instant Messaging:** Real-time message delivery via AJAX polling and asynchronous PHP.
- **Profile Management:** Personalized user dashboards and settings.
- **Responsive Design:** Fully optimized for mobile, tablet, and desktop browsers.
- **Data Integrity:** Implements SQL injection prevention and XSS sanitization.
- **Performance:** Optimized for low-resource environments (Shared Hosting).

---

## System Architecture

The platform utilizes a **Modular Client-Server Architecture** to ensure clean separation of concerns and scalability.

```mermaid
graph TD
    A[Client Browser] -->|AJAX/JSON| B(PHP Backend API)
    B --> C{Authentication Check}
    C -->|Authorized| D[(MySQL Database)]
    C -->|Unauthorized| E[Login Redirect]
    D -->|Data Stream| B
    B -->|Async Response| A
````

### Technical Breakdown:

  * **Frontend:** ajax JavaScript for dynamic DOM updates without page reloads.
  * **Backend:** PHP 8.0+ handling routing, session persistence, and API logic.
  * **Database:** Relational MySQL schema for optimized message indexing and user relationships.

-----

##  Database Design

### Core Schema Overview

| Table | Key Fields | Purpose |
| :--- | :--- | :--- |
| **`users`** | `id`, `recovery_phrase`, `recovery_hash`, `pass` | Identity management & Role-based Access Control (RBAC). |
| **`messages`** | `id`, `sender_id`, `receiver_id`, `message` | Relational storage for private conversation threads. |

-----

##  Technology Stack

| Layer | Technology |
| :--- | :--- |
| **Frontend** | HTML5, CSS3, JavaScript (ES6+) |
| **Backend** | PHP (Core) |
| **Database** | MySQL |
| **Security** | Password Hashing (BCRYPT), Session Validation, Input Sanitization |
| **Server/Hosting** | Apache, InfinityFree (unaux) |

-----

## Project Structure

```text
CyberChat/
├── api/                # Asynchronous PHP endpoints
│   ├── login.php
│   ├── send_message.php
│   └── fetch_messages.php
├── assets/             # Static resources (CSS, JS, Images)
├── config/             # Database connection & Environment variables
├── chat.php            # Main messaging interface
└── login.php           # User authentication entry point
```

-----

## Security Implementation

To ensure a secure messaging environment, CyberChat implements:

1.  **Password Protection:** Utilizing PHP's `password_hash()` for industry-standard security.
2.  **SQL Injection Prevention:** Use of prepared statements for all database interactions.
3.  **Session Guards:** Server-side validation to prevent unauthorized access to private chats.
4.  **Input Sanitization:** Filtering user-generated content to prevent Cross-Site Scripting (XSS).

-----

##  Installation & Deployment

1.  **Clone the repository:**
    ```bash
    git clone [https://github.com/abukiw86-oss/CyberChat-web.git](https://github.com/abukiw86-oss/CyberChat-web.git)
    ```
2.  **Database Setup:** Import the provided SQL schema into your MySQL instance.
3.  **Configuration:** Update `/config/database.php` with your database credentials.
4.  **Deploy:** Upload to any Apache server with PHP support.

-----

##  Future Roadmap

  - [ ] **WebSockets Integration:** Transition from AJAX polling to WebSockets for true bi-directional real-time data.
  - [ ] **End-to-End Encryption:** Implementing client-side encryption for message content 
  - [ ] make this in **mobile app** with all this features and additional feature
  - [ ] Two Step Verification **(2FA)** implementation.
-----
 
**Abukbeker** 
[](https://linkedin.com/in/abubeker-behre-3a6a27394/)
[](https://github.com/abukiw86-oss)

-----
 
``` 
