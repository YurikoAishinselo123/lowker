# Job Vacancy Generator & Management System (Lowker)

A full-stack recruitment and job management web platform built with **Vue.js 3 (TypeScript, Tailwind CSS, Pinia)** and **Laravel (Sanctum, Eloquent, Service Layer, Policies)**.

---

## Key Features

1. **Role-Based Access Control**:
   - `user` (Employer): Register, manage company profile, generate standardized vacancies with live preview, copy markdown, export text, manage previous vacancies.
   - `admin` (System Administrator): Full oversight of registered users, companies with **internal PIC contacts**, cross-company vacancy moderation with multi-field filtering, and industry sector management.
2. **Standardized Vacancy Generation Engine**:
   - Predefined recruitment template with live 40% input / 60% preview desktop split.
   - Isolated template data structure: Internal PIC name, private contact number, and internal emails are strictly prevented from appearing in generated public announcements.
   - Manual override markdown editor with live HTML rendering.
3. **Master Data & Reusability**:
   - Complete 38 official Indonesian provinces with searchable dropdown.
   - 20 official business sectors with admin CRUD.
   - Reusable company profile with completion percentage meter.
4. **Security & Data Isolation**:
   - Laravel Sanctum authentication.
   - Policy-enforced multi-tenant authorization preventing unauthorized ID tampering.

---

## Tech Stack

### Frontend
- **Framework**: Vue.js 3 (`<script setup lang="ts">`, Composition API)
- **Language**: TypeScript
- **Styling**: Tailwind CSS
- **State Management**: Pinia
- **Routing**: Vue Router 4 (with role-based navigation guards)
- **API Client**: Axios (configured with token interceptor and 401 handling)
- **Icons**: Lucide Vue

### Backend
- **Framework**: Laravel 11/12
- **Language**: PHP 8.2+
- **Authentication**: Laravel Sanctum
- **Architecture**: Service Layer pattern, Form Requests, API Resources, Authorization Policies, Database Seeders
- **Database**: SQLite (default zero-config) / MySQL compatible

---

## Quick Start Guide

### 1. Backend Setup

```bash
cd backend
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
```
Backend API will be running on `http://127.0.0.1:8000`.

### 2. Frontend Setup

```bash
cd frontend
npm install
npm run dev
```
Frontend application will be running on `http://localhost:5173`.

---

## Demo Accounts

| Role | Email | Password |
|---|---|---|
| **System Admin** | `admin@lowker.test` | `password` |
| **Employer (User 1)** | `user@lowker.test` | `password` |
| **Employer (User 2)** | `hr@megacorp.test` | `password` |

*(Quick autofill buttons are also provided on the Login page for rapid testing)*

---

## Automated Verification & Tests

To run the backend test suite:

```bash
cd backend
php artisan test
```

To compile and verify frontend TypeScript types:

```bash
cd frontend
npm run build
```
