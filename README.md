# 🔗 LinkShort - URL Shortener

A modern, fast, and secure URL shortener application built with PHP and MySQL. Perfect for learning backend development with real-world features.

## 🌐 Access

Visit the application at:
```
http://localhost/url_shortener/
```

## ✨ Features

### Core Features
- ⚡ **Instant URL Shortening** - Create short links in seconds
- 🔗 **Custom Aliases** - Create personalized, memorable short links
- 📊 **Analytics Dashboard** - Track clicks and engagement metrics
- 📱 **Responsive Design** - Works on desktop, tablet, and mobile devices
- 🎨 **Modern UI/UX** - Beautiful glassmorphism design with smooth animations

### Advanced Features
- 📈 **Click Analytics** - Track total clicks and click history
- 🕐 **Link Expiry** - Set expiration dates for temporary links
- 🔒 **Password Protection** - Protect links with passwords (Future)
- 🌍 **Geo-Location Analytics** - See where clicks come from (Future)
- 📱 **Device Type Detection** - Know if clicks are from mobile, tablet, or desktop
- 🔍 **Search & Filter** - Find your links easily
- 📋 **Link Management** - Edit, delete, and organize your links

## 🚀 Quick Start

### 1. First Time Setup
Visit the installation page:
```
http://localhost/url_shortener/install.php
```
Click the "Install Database" button to create all necessary tables.

### 2. Create Short Links
1. Go to home page: `http://localhost/url_shortener/`
2. Enter your long URL
3. (Optional) Add a custom alias and title
4. Click "Shorten URL"
5. Copy and share your short link!

### 3. View Analytics
- Check your dashboard: `http://localhost/url_shortener/dashboard.php`
- Click on any link to see detailed analytics and click history

## 📁 Project Structure

```
url_shortener/
├── index.php              # Homepage - URL shortening form
├── dashboard.php          # Dashboard - manage your links
├── analytics.php          # Detailed analytics page
├── redirect.php           # Redirect handler
├── install.php            # Database installation
├── about.php              # About page
├── schema.sql             # Database schema
│
├── includes/
│   └── config.php         # Database config & helper functions
│
├── assets/
│   ├── css/
│   │   └── style.css      # Professional styling
│   └── js/
│       └── main.js        # JavaScript functionality
│
└── admin/                 # Future: Admin panel
```

## 🗄️ Database Tables

### URLs Table
Stores shortened URLs and their metadata:
- `id` - Unique identifier
- `original_url` - Long URL to redirect to
- `short_code` - Generated short code
- `custom_alias` - User-defined alias
- `title` - Link description
- `expires_at` - Expiration time
- `created_at` - Creation timestamp

### Clicks Table
Analytics for each click:
- `url_id` - Which link was clicked
- `ip_address` - Visitor's IP
- `device_type` - Mobile/Tablet/Desktop
- `referer` - Where they came from
- `clicked_at` - Click timestamp

## 🎯 How It Works

### URL Shortening Process
1. User submits a long URL
2. System generates a unique 6-character short code
3. Data is stored in database
4. User gets a short link like: `http://localhost/url_shortener/abc123`

### Redirect Flow
1. User clicks short link
2. Redirect handler looks up short code in database
3. Click is recorded in analytics
4. User is redirected to original URL

### Analytics Tracking
1. Each click records: IP, device type, referrer, timestamp
2. Dashboard displays total clicks and click trends
3. Detailed analytics page shows last 50 clicks

## 🛠️ Skills You'll Learn

✅ **Database Design** - Creating efficient schemas with relationships
✅ **URL Routing** - Handling custom URL patterns
✅ **Analytics** - Tracking and displaying user data
✅ **Form Validation** - Validating URLs and custom aliases
✅ **Security** - Input sanitization and SQL injection prevention
✅ **Performance** - Database indexing for fast queries
✅ **UI/UX** - Creating beautiful, responsive interfaces
✅ **Git/Version Control** - Managing project code

## 💡 Tips for Better Use

1. **Use Descriptive Titles** - Remember what each link is for
2. **Create Meaningful Aliases** - e.g., `/my-portfolio` instead of random codes
3. **Monitor Analytics** - See which links get the most engagement
4. **Keep URLs Short** - The benefit of URL shortening!
5. **Share Responsibly** - Make sure you're linking to appropriate content

## 🔐 Security Features

- ✅ Input validation for all URLs
- ✅ SQL injection prevention with prepared statements
- ✅ XSS protection with HTML escaping
- ✅ Unique aliases enforcement
- ✅ Database indexing for efficient queries

## 🚀 Future Enhancements

- [ ] User authentication system
- [ ] Custom domains
- [ ] QR code generation for links
- [ ] Password-protected links
- [ ] Link expiration scheduling
- [ ] Geo-location analytics
- [ ] Advanced reporting
- [ ] API for developers
- [ ] Link scheduling
- [ ] Social media integration

## 📊 Database Schema

**URLs Table:**
```sql
- Primary Key: id
- Unique Indexes: short_code, custom_alias
- Foreign Key: user_id (for future multi-user support)
```

**Clicks Table:**
```sql
- Primary Key: id
- Foreign Key: url_id → urls(id)
- Indexes: url_id, clicked_at (for fast queries)
```

## 🤝 Contributing

This is a learning project. Feel free to:
- Add new features
- Improve the design
- Optimize database queries
- Add more analytics
- Create unit tests

## 📝 License

This project is for educational purposes.

## 🎓 Learning Outcomes

By building this project, you'll learn:
- Full-stack web development
- Database design and optimization
- Security best practices
- Professional UI/UX design
- Analytics implementation
- RESTful API concepts (future)
- Testing and debugging

---

**Made with ❤️ for learning PHP & MySQL**

**Created:** May 2026  
**Level:** Intermediate (Post-Login System)  
**Estimated Time:** 8-12 hours
