# Travel Planner System

A professional Laravel + Inertia.js (Vue 3) travel planning application with collaboration features, group chat, expense tracking, and admin management.

## Features

### Core Features
- **Travel Management**: Create, edit, and manage travel plans
- **Collaboration**: Invite users to collaborate on travel plans with different roles (owner, editor, viewer)
- **Real-time Chat**: Group chat functionality for travel collaborators
- **Expense Tracking**: Track and split expenses among travel participants
- **Itinerary Management**: Plan and organize daily activities
- **Image Uploads**: Upload cover images for travels and attachments
- **User Profiles**: Manage user profiles with avatars and bio
- **Admin Dashboard**: Comprehensive admin panel for user and travel management

### User Roles
- **Admin**: Full system access, user management, travel oversight
- **User**: Create travels, collaborate, manage expenses
- **Travel Roles**: Owner, Editor, Viewer (within each travel)

## Technology Stack

- **Backend**: Laravel 10+
- **Frontend**: Vue 3 + Inertia.js
- **Styling**: TailwindCSS
- **Database**: SQLite
- **Real-time**: Laravel Broadcasting (WebSockets ready)
- **Authentication**: Laravel Breeze

## Installation

### Prerequisites
- PHP 8.1+
- Composer
- Node.js 16+
- npm

### Setup Instructions

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd travel-planner
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install Node.js dependencies**
   ```bash
   npm install
   ```

4. **Environment setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Database setup**
   ```bash
   # Create SQLite database
   touch database/database.sqlite
   
   # Run migrations
   php artisan migrate
   
   # Seed admin user
   php artisan db:seed --class=AdminSeeder
   ```

6. **Storage setup**
   ```bash
   php artisan storage:link
   ```

7. **Build assets**
   ```bash
   npm run build
   ```

8. **Start development servers**
   ```bash
   # Terminal 1: Laravel server
   php artisan serve
   
   # Terminal 2: Vite dev server (for development)
   npm run dev
   ```

## Default Admin Account

- **Email**: admin@example.com
- **Password**: password

## Usage

### For Regular Users

1. **Register/Login**: Create an account or login with existing credentials
2. **Create Travel**: Click "Create Travel" to start planning a new trip
3. **Invite Collaborators**: Add other users to your travel plans
4. **Plan Itinerary**: Add daily activities and locations
5. **Track Expenses**: Record and split expenses among participants
6. **Chat**: Communicate with travel collaborators in real-time

### For Admins

1. **Admin Dashboard**: Access comprehensive system overview
2. **User Management**: View, edit roles, and manage user accounts
3. **Travel Management**: Monitor and manage all travel plans
4. **System Statistics**: View usage statistics and metrics

## API Endpoints

### Travel Management
- `GET /travels` - List user's travels
- `POST /travels` - Create new travel
- `GET /travels/{id}` - View travel details
- `PUT /travels/{id}` - Update travel
- `DELETE /travels/{id}` - Delete travel

### Collaboration
- `POST /travels/{id}/invite` - Invite user to travel
- `POST /travels/{id}/accept` - Accept travel invitation
- `POST /travels/{id}/reject` - Reject travel invitation
- `DELETE /travels/{id}/users/{user}` - Remove collaborator

### Expenses
- `GET /travels/{id}/expenses` - List travel expenses
- `POST /travels/{id}/expenses` - Create expense
- `PUT /expenses/{id}` - Update expense
- `DELETE /expenses/{id}` - Delete expense
- `POST /expenses/calculate-shares` - Calculate expense splits

### Chat
- `GET /travels/{id}/messages` - Get chat messages
- `POST /travels/{id}/messages` - Send message

### Admin
- `GET /admin` - Admin dashboard
- `GET /admin/users` - Manage users
- `GET /admin/travels` - Manage travels
- `PATCH /admin/users/{id}/role` - Update user role
- `DELETE /admin/users/{id}` - Delete user
- `DELETE /admin/travels/{id}` - Delete travel

## Database Schema

### Key Tables
- `users` - User accounts with roles
- `travels` - Travel plans
- `travel_user` - Many-to-many relationship for collaboration
- `itineraries` - Daily travel activities
- `expenses` - Travel expenses
- `expense_shares` - Individual expense shares
- `messages` - Chat messages
- `attachments` - File attachments

## Real-time Features

The application is configured for real-time chat using Laravel Broadcasting. To enable:

1. **Configure Broadcasting** (in `.env`):
   ```env
   BROADCAST_DRIVER=pusher
   PUSHER_APP_ID=your_app_id
   PUSHER_APP_KEY=your_app_key
   PUSHER_APP_SECRET=your_app_secret
   PUSHER_APP_CLUSTER=your_cluster
   ```

2. **Install Pusher JS**:
   ```bash
   npm install pusher-js
   ```

3. **Configure Echo** in `resources/js/app.js`

## Development

### File Structure
```
app/
├── Models/           # Eloquent models
├── Http/Controllers/ # Application controllers
├── Helpers/          # Helper classes
└── Events/           # Broadcasting events

resources/js/
├── Layouts/          # Vue layout components
├── Pages/            # Inertia page components
└── Components/       # Reusable Vue components

database/
├── migrations/       # Database migrations
└── seeders/          # Database seeders
```

### Key Components
- `AppLayout.vue` - Main application layout with sidebar
- `Dashboard.vue` - User dashboard
- `Travels/Show.vue` - Travel details with tabs
- `ChatWindow.vue` - Real-time chat component
- `Admin/Index.vue` - Admin dashboard

## Testing

```bash
# Run PHP tests
php artisan test

# Run frontend tests
npm run test
```

## Deployment

### Production Build
```bash
# Build assets for production
npm run build

# Optimize Laravel
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### Environment Variables
Ensure these are set in production:
- `APP_ENV=production`
- `APP_DEBUG=false`
- `DB_CONNECTION=sqlite` (or your preferred database)
- `BROADCAST_DRIVER=pusher` (for real-time features)

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Add tests if applicable
5. Submit a pull request

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## Support

For support and questions, please open an issue in the repository or contact the development team.

---

**Happy Travel Planning! 🌍✈️**
