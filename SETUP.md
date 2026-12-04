# SETUP INSTRUCTIONS

## Quick Start Guide for Windows + XAMPP

### Step 1: Download and Install XAMPP
1. Download XAMPP from: https://www.apachefriends.org/
2. Install it (default location is fine: C:\xampp)
3. After installation, open XAMPP Control Panel

### Step 2: Start Services
1. In XAMPP Control Panel, click **START** next to:
   - Apache
   - MySQL

Wait for them to show "Running" status.

### Step 3: Create Database
1. Open browser: http://localhost/phpmyadmin
2. Click **New** on the left sidebar
3. Enter database name: `hotel_management`
4. Click **Create**
5. Click on the `hotel_management` database
6. Click **Import** tab
7. Click **Choose File** and select: `hotel_management.sql`
8. Click **Go/Import**
9. You should see a success message ✅

### Step 4: Create Background Images (Optional)
1. Open browser: http://localhost/dbms/create_images.php
2. Wait for confirmation message
3. Close the browser tab

### Step 5: Access Application
1. Open browser: http://localhost/dbms/hotel/index.html
2. Click "Admin Login"
3. Use these credentials:
   - **Username:** admin
   - **Password:** admin123
4. You're now in the admin dashboard!

## File Locations in XAMPP

Your project should be in:
```
C:\xampp\htdocs\dbms\
│
├── config.php
├── db.php
├── login.php
├── hotel_management.sql
├── README.md
├── SETUP.md (this file)
├── create_images.php
│
└── hotel/
    ├── index.html
    ├── login.html
    ├── dashboard.html
    ├── add_customer.html
    ├── add_room.html
    ├── booking.html
    ├── payment.html
    ├── reports.html
    ├── style.css
    ├── script.js
    ├── *.php (all PHP handlers)
    └── images/
        ├── bg.jpg
        └── reception.jpg
```

## User Credentials

**Admin Login:**
- Username: `admin`
- Password: `admin123`

## Testing the System

### 1. Add a Customer
- Go to: Admin Dashboard → Add Customer
- Fill in the form and submit
- You should see a success message

### 2. Add a Room
- Go to: Admin Dashboard → Add Room
- Fill in the form and submit
- Room price must be ≥ ₹1000

### 3. Create a Booking
- Go to: Admin Dashboard → Room Booking
- Select the customer and room you just created
- Fill in check-in and check-out dates
- Submit

### 4. Add Payment
- Go to: Admin Dashboard → Payment
- Select the booking you just created
- Fill in payment details
- Submit

### 5. View Reports
- Go to: Admin Dashboard → Reports
- See statistics and booking details

## Common Issues & Solutions

### Issue: "Database connection failed"
**Solution:**
- Make sure MySQL is running in XAMPP Control Panel
- Check if database `hotel_management` exists
- Verify the SQL import was successful

### Issue: "Login page shows but doesn't submit"
**Solution:**
- Check browser console for errors (F12)
- Make sure Apache is running
- Clear browser cache/cookies
- Try incognito/private window

### Issue: "Background images not showing"
**Solution:**
- Run `create_images.php` from the setup guide
- Or upload your own images to `hotel/images/`
- Images should be JPG format

### Issue: "CSRF token error"
**Solution:**
- Clear browser cookies
- Refresh the page
- Try a different browser
- Make sure sessions are enabled in PHP

### Issue: "Can't add customer/room/booking"
**Solution:**
- Check form validation messages
- Email must be valid format
- Phone must be 10 digits
- Room price must be ≥ ₹1000
- Check-out date must be after check-in

## Important Notes

⚠️ **Security:**
- Change admin password immediately!
- Never use default credentials in production
- Keep your database backups

⚠️ **Performance:**
- This is a learning project, optimize before production use
- Add proper indexing for large datasets
- Consider adding pagination for reports

⚠️ **Browser Compatibility:**
- Works best in modern browsers (Chrome, Firefox, Edge)
- May have issues in Internet Explorer

## Useful Links

- **XAMPP Documentation:** https://www.apachefriends.org/
- **PHP Documentation:** https://www.php.net/
- **MySQL Documentation:** https://dev.mysql.com/doc/
- **MDN Web Docs:** https://developer.mozilla.org/

## Need Help?

1. Check the README.md file for detailed information
2. Review browser console (F12) for JavaScript errors
3. Check PHP error logs in XAMPP\apache\logs\
4. Verify database structure matches the provided schema

Good luck! 🎉
