# Campaign Manager - Backend API

A robust Laravel-based backend API for managing marketing campaigns, built with modern PHP and Laravel framework.

## 🚀 Features

- **Campaign Management**: Create, update, and track marketing campaigns
- **User Authentication**: Secure user registration and login system
- **RESTful API**: Clean and documented API endpoints
- **Database Integration**: Efficient data management with Eloquent ORM
- **Real-time Updates**: Live campaign status and metrics
- **Security**: Built-in Laravel security features and middleware

## 📋 Requirements

- PHP >= 8.1
- Composer
- MySQL/PostgreSQL
- Laravel 10.x

## 🛠️ Installation

1. Clone the repository:
   ```bash
   git clone https://github.com/your-username/campaign-manager.git
   cd campaign-manager/backend
   ```

2. Install dependencies:
   ```bash
   composer install
   ```

3. Configure environment:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. Set up database:
   ```bash
   php artisan migrate
   php artisan db:seed
   ```

5. Start the development server:
   ```bash
   php artisan serve
   ```

## 🔄 Job Management

### Queue Commands
Start the queue worker to process jobs:
```bash
php artisan queue:work
```

Launch specific campaign jobs:
```bash
php artisan campaign:launch {campaign_id}
php artisan campaign:process-messages {campaign_id}
```

Monitor job status:
```bash
php artisan queue:monitor
php artisan queue:failed
```

Restart failed jobs:
```bash
php artisan queue:retry all
```

## 📚 API Documentation

### Authentication Endpoints
- `POST /api/register` - Register a new user
- `POST /api/login` - User login
- `POST /api/logout` - User logout
- `POST /api/refresh` - Refresh authentication token
- `GET /api/me` - Get current user profile

### Campaign Management Endpoints
- `GET /api/campaigns` - List all campaigns (with pagination)
- `POST /api/campaigns` - Create a new campaign
- `GET /api/campaigns/{id}` - Get specific campaign details
- `PUT /api/campaigns/{id}` - Update campaign
- `DELETE /api/campaigns/{id}` - Delete campaign
- `POST /api/campaigns/{id}/start` - Start a campaign
- `POST /api/campaigns/{id}/pause` - Pause a campaign
- `POST /api/campaigns/{id}/stop` - Stop a campaign
- `GET /api/campaigns/{id}/stats` - Get campaign statistics

### User Management Endpoints
- `GET /api/users` - List all users (admin only)
- `GET /api/users/{id}` - Get user details
- `PUT /api/users/{id}` - Update user profile
- `DELETE /api/users/{id}` - Delete user (admin only)
- `PUT /api/users/{id}/role` - Update user role (admin only)

### Analytics and Reporting Endpoints
- `GET /api/analytics/overview` - Get general analytics overview
- `GET /api/analytics/campaigns` - Campaign performance analytics
- `GET /api/analytics/users` - User activity analytics
- `POST /api/reports/generate` - Generate custom report
- `GET /api/reports` - List available reports
- `GET /api/reports/{id}` - Download specific report

### Additional Endpoints
- `GET /api/tags` - List all available tags
- `POST /api/tags` - Create new tag
- `GET /api/categories` - List campaign categories
- `GET /api/dashboard` - Get dashboard data
- `GET /api/notifications` - Get user notifications
- `PUT /api/notifications/{id}/read` - Mark notification as read

### Webhook Endpoints
- `POST /api/webhooks/whatsapp` - WhatsApp message status webhook

#### WhatsApp Webhook Payload Example:
```json
{
  "campaign_message_id": 3,
  "status": "delivered"
}
```

**Supported status values**: `sent`, `delivered`, `read`, `failed`

### Response Format
All API responses follow this structure:
```json
{
  "success": true,
  "data": {},
  "message": "Success message",
  "errors": null
}
```

## 🧪 Testing

Run the test suite:
```bash
php artisan test
```

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch
3. Commit your changes
4. Push to the branch
5. Create a Pull Request

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 🔧 Built With

- [Laravel](https://laravel.com/) - The PHP framework
- [SQLite](https://sqlite.org/) - Database
- [Composer](https://getcomposer.org/) - Dependency management


