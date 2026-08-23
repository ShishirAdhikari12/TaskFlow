# TaskFlow — Project Management System

A modern project management application built with **Laravel 13, React, Inertia.js, and Docker**. TaskFlow helps teams organize projects, manage tasks, track progress, and collaborate through a clean and scalable workflow.

## 🚀 Overview

TaskFlow is a full-stack project management platform designed to demonstrate real-world application architecture using Laravel as the backend framework and React as the frontend layer.

The project focuses on:

* Clean backend architecture
* Efficient database relationships
* Scalable Laravel development practices
* Modern frontend interactions
* Containerized development environment

---

## ✨ Features

### Authentication & Users

* User authentication
* User profiles
* Role-based project ownership
* Created/updated user tracking

### Project Management

* Create, update, and delete projects
* Upload project images
* Assign project ownership
* View project details and progress

### Task Management

* Create and manage tasks
* Assign tasks to users
* Track task status
* Filter and search tasks
* Connect tasks with projects

### Database & Backend

* Laravel Eloquent relationships
* Resource-based API responses
* Query optimization with eager loading
* Pagination
* Validation
* Clean controller structure

### Frontend

* React components
* Inertia.js navigation
* Responsive UI
* Tailwind CSS styling
* Dynamic forms and interactions

---

# 🛠 Tech Stack

## Backend

* Laravel 13
* PHP 8.5
* MySQL
* Laravel Eloquent ORM
* RESTful architecture principles

## Frontend

* React
* Inertia.js
* Tailwind CSS
* Vite

## Development Environment

* Docker
* Docker Compose
* Nginx
* PHP-FPM
* Redis

---

# 🏗 Architecture

TaskFlow follows a modern Laravel application structure:

```
React Components
        |
        ↓
     Inertia.js
        |
        ↓
 Laravel Controllers
        |
        ↓
   Service / Model Layer
        |
        ↓
      MySQL Database
```

The application separates responsibilities between backend logic, database operations, and frontend presentation.

---

# 📸 Screenshots

![alt text](joined.gif)

---



## Containerized Development

The application runs through separate services:

```
nginx
 |
php-fpm
 |
mysql
 |
redis
 |
node
```

This mirrors a production-style environment and keeps development dependencies isolated.

---

# 🎯 Future Improvements

* Real-time notifications
* Team collaboration features
* Activity timeline
* Advanced permissions
* Deployment pipeline
* Automated testing workflow

---

# 👨‍💻 Author

**Shishir Adhikari**

Backend-focused Web Developer specializing in:

* Laravel
* PHP
* React
* Docker
* Database design

GitHub:
https://github.com/ShishirAdhikari12

---


