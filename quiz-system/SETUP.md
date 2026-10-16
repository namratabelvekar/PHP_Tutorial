# Quiz System - Setup Guide

## Database Setup

### 1. Import the Schema
Run this command in your terminal:
```bash
mysql -u root -p -P 3307 < db/schema.sql
```

Or copy-paste `db/schema.sql` contents into your MySQL client.

### 2. Default Admin Credentials
- **Username:** admin
- **Password:** admin123

⚠️ **Important:** Change this password immediately after first login!

## System Architecture

### Database Connection (Singleton Pattern)
```
includes/Database.php
```
- Single instance throughout the application
- Automatic connection on first use
- Exception handling on connection failure
- UTF-8 charset support

### Session Management (Centralized)
```
includes/SessionManager.php
```
- Centralized session handling
- Automatic session start/stop
- Secure cookie settings
- Session fixation prevention
- Flash messages support
- User/Admin login helpers

### Database Schema (5 Tables)
| Table | Purpose | Relations |
|-------|---------|-----------|
| admins | Admin users | - |
| users | Registered users | - |
| quizzes | Quiz metadata | FK → admins |
| questions | Quiz questions | FK → quizzes |
| results | Quiz attempts | FK → users, quizzes |

## File Structure

```
quiz-system/
├── Admin/
│   ├── login.php          # Admin login
│   ├── logout.php         # Admin logout
│   ├── dashboard.php      # Admin dashboard
│   ├── add_quiz.php      # Create quiz
│   ├── add_question.php  # Add questions
│   ├── view_results.php   # View all results
│   └── view_users.php     # View registered users
├── includes/
│   ├── Database.php       # Database singleton
│   ├── SessionManager.php # Session handling
│   ├── functions.php      # Helper functions
│   ├── header.php         # Shared header
│   └── footer.php         # Shared footer
├── db/
│   └── schema.sql         # Database schema
├── assets/css/
│   └── style.css         # Stylesheet
├── index.php             # Landing page
├── login.php             # User login
├── register.php           # User registration
├── dashboard.php         # User dashboard
├── quiz.php              # Take quiz
├── result.php            # View results
├── logout.php            # User logout
├── config.php            # Configuration
└── SETUP.md             # This file
```

## Features

### User Module
- ✅ Registration with password confirmation
- ✅ Login with password hashing
- ✅ Dashboard with stats
- ✅ Take quizzes with timer
- ✅ View detailed results
- ✅ Retake quizzes

### Admin Module
- ✅ Secure admin login
- ✅ Create/manage quizzes
- ✅ Add questions (4 options)
- ✅ Publish/draft quizzes
- ✅ View all results
- ✅ Filter by quiz
- ✅ View registered users

### Security
- ✅ Password hashing (bcrypt)
- ✅ SQL injection prevention (prepared statements)
- ✅ XSS prevention (output escaping)
- ✅ CSRF protection (tokens)
- ✅ Session fixation prevention
- ✅ Input sanitization

## Requirements
- PHP 7.4+
- MySQL 5.7+
- Web server (Apache/Nginx)
