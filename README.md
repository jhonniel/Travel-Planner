g# Travel Planner System

A comprehensive Laravel travel planning application with template sharing, collaboration features, expense tracking, and professional UI/UX design.

## Features

### 🎯 Core Features
- **Travel Management**: Create, edit, and manage travel plans with full CRUD operations
- **Template System**: Create, share, and discover travel templates with the community
- **Professional UI/UX**: Modern, responsive design with Tailwind CSS
- **Collaboration**: Invite users to collaborate on travel plans with different roles
- **Expense Tracking**: Advanced expense management with automatic splitting and currency support
- **Itinerary Management**: Plan and organize daily activities with time slots
- **Image Management**: Upload and manage cover images for travels and templates
- **User Profiles**: Comprehensive user management with avatars and bio
- **Admin Dashboard**: Full administrative control over users and travels

### 🏗️ Template System
- **Create Templates**: Design reusable travel templates with itineraries and expenses
- **Template Discovery**: Browse and discover community-created templates
- **Template Sharing**: Share templates with share codes for easy access
- **Copy & Import**: Copy templates to your collection and import them as travel plans
- **Featured Templates**: Highlight popular and high-quality templates
- **Template Categories**: Organize templates by destination, activity type, and duration
- **Template Statistics**: Track views, copies, and popularity metrics

### 💰 Advanced Expense Management
- **Multi-Currency Support**: Handle different currencies for international travel
- **Automatic Expense Splitting**: Smart algorithms for fair expense distribution
- **Expense Categories**: Organize expenses by type (accommodation, food, transport, etc.)
- **Real-time Calculations**: Live updates of individual balances and totals
- **Expense History**: Complete audit trail of all expense modifications
- **Participant Management**: Add/remove participants with automatic balance adjustments

### 🎨 Professional UI/UX
- **Responsive Design**: Mobile-first approach with seamless desktop experience
- **Modern Interface**: Clean, professional design with intuitive navigation
- **Interactive Elements**: Smooth animations and hover effects
- **Accessibility**: WCAG compliant design with proper contrast and keyboard navigation
- **Custom Components**: Reusable UI components for consistency
- **Dark/Light Mode**: Theme support for user preference

### 👥 User Roles & Permissions
- **Admin**: Full system access, user management, travel oversight, template moderation
- **User**: Create travels, templates, collaborate, manage expenses
- **Travel Roles**: Owner (full control), Editor (modify content), Viewer (read-only)
- **Template Permissions**: Public, Private, or Shareable with specific users

## Technology Stack

- **Backend**: Laravel 10+ with Eloquent ORM
- **Frontend**: Blade Templates with Alpine.js for interactivity
- **Styling**: Tailwind CSS with custom components
- **Database**: SQLite (development) / MySQL/PostgreSQL (production)
- **Authentication**: Laravel Breeze with session management
- **File Storage**: Laravel Storage with local/cloud support
- **Image Processing**: Built-in Laravel image handling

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

### 🚀 For Regular Users

#### Travel Planning
1. **Register/Login**: Create an account or login with existing credentials
2. **Create Travel**: Start from scratch or use a template
3. **Plan Itinerary**: Add daily activities with time slots and locations
4. **Track Expenses**: Record and automatically split expenses among participants
5. **Invite Collaborators**: Add other users with different permission levels

#### Template System
1. **Discover Templates**: Browse community-created travel templates
2. **Copy Templates**: Add interesting templates to your collection
3. **Create Templates**: Design and share your own travel templates
4. **Import Templates**: Convert templates into actual travel plans
5. **Share Templates**: Generate share codes for easy template sharing

#### Expense Management
1. **Add Expenses**: Record travel expenses with categories and currencies
2. **Split Costs**: Automatically distribute expenses among participants
3. **Track Balances**: Monitor individual balances and group totals
4. **Export Reports**: Generate expense summaries and reports

### 👨‍💼 For Admins

1. **Admin Dashboard**: Comprehensive system overview with statistics
2. **User Management**: View, edit roles, and manage user accounts
3. **Travel Management**: Monitor and manage all travel plans
4. **Template Moderation**: Review and manage community templates
5. **System Analytics**: View usage statistics and performance metrics

## API Endpoints

### 🏠 Travel Management
- `GET /travels` - List user's travels with pagination
- `POST /travels` - Create new travel plan
- `GET /travels/{id}` - View travel details with full data
- `PUT /travels/{id}` - Update travel information
- `DELETE /travels/{id}` - Delete travel (owner only)

### 🏗️ Template System
- `GET /templates` - List user's templates (owned + copied)
- `GET /templates/discover` - Browse public templates
- `POST /templates` - Create new travel template
- `GET /templates/{id}` - View template details
- `PUT /templates/{id}` - Update template (owner only)
- `DELETE /templates/{id}` - Delete template (owner only)
- `POST /templates/{id}/copy` - Copy template to user's collection
- `POST /templates/{id}/import` - Import template as travel plan
- `POST /templates/{id}/share` - Generate share code for template

### 👥 Collaboration
- `POST /travels/{id}/invite` - Invite user to travel
- `POST /travels/{id}/accept` - Accept travel invitation
- `POST /travels/{id}/reject` - Reject travel invitation
- `DELETE /travels/{id}/users/{user}` - Remove collaborator

### 💰 Advanced Expense Management
- `GET /travels/{id}/expenses` - List travel expenses with shares
- `POST /travels/{id}/expenses` - Create expense with automatic splitting
- `PUT /expenses/{id}` - Update expense and recalculate shares
- `DELETE /expenses/{id}` - Delete expense and update balances
- `POST /expenses/{id}/shares` - Manually adjust expense shares
- `GET /travels/{id}/balances` - Get participant balance summary

### 📋 Itinerary Management
- `GET /travels/{id}/itinerary` - Get travel itinerary
- `POST /travels/{id}/itinerary` - Add itinerary item
- `PUT /itinerary/{id}` - Update itinerary item
- `DELETE /itinerary/{id}` - Remove itinerary item

### 👨‍💼 Admin Management
- `GET /admin` - Admin dashboard with statistics
- `GET /admin/users` - Manage users with roles
- `GET /admin/travels` - Manage all travels
- `GET /admin/templates` - Moderate community templates
- `PATCH /admin/users/{id}/role` - Update user role
- `DELETE /admin/users/{id}` - Delete user account
- `DELETE /admin/travels/{id}` - Delete travel plan

## Database Schema

### 🗄️ Core Tables
- `users` - User accounts with roles and profile information
- `travels` - Travel plans with metadata and status tracking
- `travel_user` - Many-to-many relationship for collaboration
- `itineraries` - Daily travel activities with time slots
- `expenses` - Travel expenses with categories and currencies
- `expense_shares` - Individual expense shares and balances
- `attachments` - File attachments for travels and templates

### 🏗️ Template System Tables
- `travel_templates` - Reusable travel templates with metadata
- `copied_templates` - User's copied template collection
- `template_share_codes` - Share codes for template access
- `template_categories` - Template categorization system

### 📊 Analytics Tables
- `template_views` - Template view tracking
- `template_copies` - Template copy statistics
- `user_activities` - User activity logging

## 🎨 UI/UX Features

### Professional Design System
- **Responsive Grid Layout**: Adaptive grid system for templates and travels
- **Interactive Cards**: Hover effects and smooth transitions
- **Professional Typography**: Clean, readable font hierarchy
- **Color System**: Consistent color palette with proper contrast
- **Icon System**: Comprehensive icon library with proper sizing
- **Loading States**: Smooth loading animations and skeleton screens

### Mobile-First Approach
- **Touch-Friendly**: Optimized for mobile interactions
- **Responsive Breakpoints**: Seamless experience across all devices
- **Progressive Enhancement**: Core functionality works without JavaScript
- **Accessibility**: WCAG 2.1 AA compliant design patterns

## 🛠️ Development

### File Structure
```
app/
├── Models/                    # Eloquent models with relationships
│   ├── Travel.php            # Travel plan model
│   ├── TravelTemplate.php    # Template model
│   ├── Expense.php           # Expense model
│   └── User.php              # User model
├── Http/Controllers/         # Application controllers
│   ├── TravelController.php  # Travel management
│   ├── TravelTemplateController.php # Template system
│   ├── ExpenseController.php # Expense management
│   └── AdminController.php   # Admin functionality
├── Helpers/                  # Helper classes and utilities
└── Events/                   # Event broadcasting

resources/views/
├── layouts/                  # Blade layout templates
├── travels/                  # Travel-related views
├── templates/               # Template system views
└── admin/                   # Admin panel views

database/
├── migrations/              # Database schema migrations
└── seeders/                 # Database seeders
```

### 🎯 Key Components
- **Travel Management**: Full CRUD operations with collaboration
- **Template System**: Create, share, and discover travel templates
- **Expense Tracking**: Advanced expense management with automatic splitting
- **Professional UI**: Modern, responsive design with Tailwind CSS
- **Admin Panel**: Comprehensive system administration

## 🧪 Testing

```bash
# Run PHP tests
php artisan test

# Run specific test suites
php artisan test --testsuite=Feature
php artisan test --testsuite=Unit

# Run tests with coverage
php artisan test --coverage
```

## 🚀 Deployment

### Production Build
```bash
# Build assets for production
npm run build

# Optimize Laravel for production
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan optimize

# Clear and rebuild caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

### Environment Variables
Ensure these are set in production:
- `APP_ENV=production`
- `APP_DEBUG=false`
- `DB_CONNECTION=mysql` (or your preferred database)
- `FILESYSTEM_DISK=s3` (for cloud storage)
- `MAIL_MAILER=smtp` (for email notifications)

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Make your changes with proper documentation
4. Add tests for new functionality
5. Ensure all tests pass (`php artisan test`)
6. Commit your changes (`git commit -m 'Add amazing feature'`)
7. Push to the branch (`git push origin feature/amazing-feature`)
8. Submit a pull request

### Development Guidelines
- Follow PSR-12 coding standards
- Write comprehensive tests for new features
- Update documentation for API changes
- Use meaningful commit messages
- Ensure responsive design for UI changes

## 📄 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## 🆘 Support

For support and questions:
- 📧 **Email**: Create an issue in the repository
- 🐛 **Bug Reports**: Use the issue tracker with detailed reproduction steps
- 💡 **Feature Requests**: Submit enhancement proposals
- 📖 **Documentation**: Check the wiki for detailed guides

## 🎯 Roadmap

### Upcoming Features
- [ ] **Real-time Chat**: WebSocket-based collaboration chat
- [ ] **Mobile App**: React Native mobile application
- [ ] **Advanced Analytics**: Detailed travel and expense analytics
- [ ] **Integration APIs**: Third-party service integrations
- [ ] **Offline Support**: Progressive Web App capabilities
- [ ] **Multi-language**: Internationalization support

---

**Happy Travel Planning! 🌍✈️**

*Built with ❤️ using Laravel, Tailwind CSS, and Alpine.js*
