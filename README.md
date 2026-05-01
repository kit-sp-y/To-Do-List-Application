# 🚀 FocusFlow - Modern Productivity & Collaboration Platform

FocusFlow is a high-performance, full-stack task management application designed for seamless individual productivity and team collaboration. Built with a focus on modern aesthetics (UX/UI) and robust backend logic, it's the perfect showcase of full-stack engineering principles.

![FocusFlow Dashboard](client/static/dashboard-preview.png) *(Note: Add your own screenshot here later!)*

## ✨ Key Features

- **🔐 Secure Authentication**: Full JWT-based auth system (Login/Register).
- **📊 Interactive Dashboard**: Real-time statistics, productivity metrics, and upcoming deadlines.
- **⚡ Pro Workflow Status**: Move tasks from `To Do` → `In Progress` → `Complete`.
- **🤝 Team Collaboration**: Tag collaborators on tasks and share visibility across accounts.
- **🏷️ Intelligent Categorization**: Color-coded categories for better task organization.
- **🔍 Smart Search**: Instant filtering by task name to keep you focused.
- **🍞 Real-time Notifications**: Toast system for immediate feedback on every action.
- **📱 Premium UI/UX**: Sleek Slate/Blue theme with a focus on typography and whitespace.

## 🛠️ Tech Stack

### Frontend
- **Framework**: [Svelte](https://svelte.dev/) (Vite-powered)
- **State Management**: Svelte Stores
- **Styling**: Vanilla CSS (Custom Design System)
- **Animations**: Svelte Transitions & Motion

### Backend
- **Framework**: [Laravel 11](https://laravel.com/)
- **API**: RESTful API with Sanctum Authentication
- **Database**: MySQL / PostgreSQL
- **Architecture**: Controller-Service Pattern

---

## 🚀 Getting Started

### Prerequisites
- PHP >= 8.2
- Node.js >= 18
- Composer
- MySQL/PostgreSQL

### Backend Setup
1. `cd server`
2. `composer install`
3. `cp .env.example .env` (Configure your DB credentials)
4. `php artisan key:generate`
5. `php artisan migrate`
6. `php artisan serve`

### Frontend Setup
1. `cd client`
2. `npm install`
3. `npm run dev`

---

## 🎨 Design Philosophy

FocusFlow was built with the **"Clarity First"** philosophy. 
- **Typography**: Using *Outfit* and *Inter* for maximum readability.
- **Color Palette**: A curated *Deep Slate* and *Action Blue* palette to reduce cognitive load while maintaining a professional feel.
- **Feedback Loop**: Every user interaction (click, save, delete) is acknowledged via visual cues or toast notifications.

## 👨‍💻 Author
**Supatch Kitniwornsart**
*Aspiring Full-stack Developer Intern*

---

> "Built with passion, designed for productivity."
