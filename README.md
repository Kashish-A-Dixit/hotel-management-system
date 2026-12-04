# Royal Stay Hotel Management System

A complete Hotel Management System built with PHP, MySQL, and HTML/CSS/JavaScript.

## Features

✅ **Admin Authentication** - Secure login with password hashing (bcrypt)
✅ **Customer Management** - Add and manage customers with details
✅ **Room Management** - Add rooms with pricing and availability tracking
✅ **Booking System** - Create bookings with date validation
✅ **Payment Processing** - Record payments for bookings
✅ **Reports & Analytics** - View statistics and booking details
✅ **Security Features** - CSRF tokens, prepared statements, input validation
✅ **Responsive Design** - Works on desktop and mobile devices

## Prerequisites

- **XAMPP** (Apache, PHP 7.x+, MySQL/MariaDB)
- **Modern Browser** (Chrome, Firefox, Edge, Safari)

## Installation Steps

### 1. Extract Files
Extract the project folder to your XAMPP htdocs directory:
```
C:\xampp\htdocs\dbms\
```

### 2. Create Database
1. Open **phpMyAdmin**: http://localhost/phpmyadmin
2. Create a new database named: `hotel_management`
3. Import the SQL file: `hotel_management.sql`
   - Click **Import** tab
   - Choose the `hotel_management.sql` file
   - Click **Go**

### 3. Add Background Images
The system requires two background images in the `hotel/images/` folder:
- `bg.jpg` - For the login page (recommended size: 1920x1080)
- `reception.jpg` - For the dashboard pages (recommended size: 1920x1080)

**Note:** If images are not available, you can comment out the background images in `style.css` to use solid colors instead.

### 4. Start XAMPP Services
1. Open **XAMPP Control Panel**
2. Start **Apache** service
3. Start **MySQL** service

### 5. Access the Application
Open your browser and visit:
```
http://localhost/dbms/hotel/index.html
```

## Default Admin Credentials

**Username:** `admin`  
**Password:** `admin123`

⚠️ **IMPORTANT:** Change these credentials immediately after first login!

## File Structure

```
dbms/
├── config.php                 # Database configuration & security functions
├── db.php                     # Deprecated (use config.php)
├── login.php                  # Admin login handler
├── hotel_management.sql       # Database schema
└── hotel/
    ├── index.html             # Home page
    ├── login.html             # Admin login form
    ├── dashboard.html         # Admin dashboard
    ├── add_customer.html      # Customer form
    ├── add_room.html          # Room form
    ├── booking.html           # Booking form
    ├── payment.html           # Payment form
    ├── reports.html           # Reports page
    ├── style.css              # Stylesheet
    ├── script.js              # JavaScript functions
    ├── add_customer.php       # Customer API
    ├── add_room.php           # Room API
    ├── booking.php            # Booking API
    ├── payment.php            # Payment API
    ├── reports.php            # Reports API
    ├── get_data.php           # Dropdown data API
    ├── get_csrf_token.php     # CSRF token API
    ├── check_auth.php         # Authentication check
    ├── logout.php             # Logout handler
    └── images/                # Background images folder
        ├── bg.jpg
        └── reception.jpg
```

## Database Tables

### admin
- Admin_id, Username, Password (hashed), Created_at

### customer
- Customer_id, Customer_name, Phone_no, Email, Address, Marital_Status, Created_at

### rooms
- Room_id, Hotel_id, Room_type, Room_price, Status, Created_at

### booking
- Booking_id, Customer_id, Room_id, Booking_date, Check_In_Date, Check_Out_Date, Booking_status, Created_at

### payment
- Payment_id, Booking_id, Amount, Payment_date, Method, Payment_status, Created_at

### hotel
- Hotel_id, Hotel_name, Hotel_location, Hotel_phone

## Security Features

✅ **Password Hashing** - Bcrypt for secure password storage
✅ **CSRF Protection** - Tokens on all forms
✅ **SQL Injection Prevention** - Prepared statements
✅ **Input Validation** - Server-side and client-side validation
✅ **Session Management** - Secure cookies with HttpOnly flag
✅ **Email Validation** - RFC-compliant email format checking
✅ **Phone Validation** - 10-digit validation

## API Endpoints

### Authentication
- `POST /login.php` - Admin login
- `GET /hotel/check_auth.php` - Check if user is authenticated
- `GET /hotel/logout.php` - Logout user

### Data Management
- `POST /hotel/add_customer.php` - Add new customer
- `POST /hotel/add_room.php` - Add new room
- `POST /hotel/booking.php` - Create booking
- `POST /hotel/payment.php` - Record payment

### Data Retrieval
- `GET /hotel/get_data.php?action=customers` - Get all customers
- `GET /hotel/get_data.php?action=rooms` - Get available rooms
- `GET /hotel/get_data.php?action=bookings` - Get pending bookings
- `GET /hotel/reports.php` - Get all reports data
- `GET /hotel/get_csrf_token.php` - Get CSRF token

## Usage Guide

### Adding a Customer
1. Click "Add Customer" from the dashboard
2. Fill in all required fields (marked with *)
3. Phone must be 10 digits
4. Email must be valid
5. Click "Add Customer"

### Adding a Room
1. Click "Add Room" from the dashboard
2. Enter room number and select type
3. Price must be minimum ₹1000
4. Set status (Available/Booked/Maintenance)
5. Click "Add Room"

### Creating a Booking
1. Click "Room Booking" from the dashboard
2. Select customer and available room
3. Set check-in and check-out dates
4. Check-out must be after check-in
5. Click "Create Booking"

### Recording Payment
1. Click "Payment" from the dashboard
2. Select pending booking
3. Enter payment date and amount
4. Select payment method
5. Click "Add Payment"

### Viewing Reports
1. Click "Reports" from the dashboard
2. View statistics: Customers, Rooms, Bookings, Revenue
3. See detailed booking information

## Troubleshooting

### Database Connection Error
- Check if MySQL service is running
- Verify database name is `hotel_management`
- Confirm database user is `root` with no password

### Images Not Showing
- Add `bg.jpg` and `reception.jpg` to `hotel/images/` folder
- Or edit `style.css` to remove background images

### Login Not Working
- Clear browser cookies/cache
- Verify admin credentials in database
- Check if PHP sessions are enabled

### Forms Not Submitting
- Check browser console for JavaScript errors
- Verify CSRF token is being generated
- Ensure PHP is enabled on Apache

## Future Enhancements

- Room availability calendar
- Automated email confirmations
- Payment gateway integration
- Guest ratings and reviews
- Staff management
- Inventory management
- Advanced reporting and exports
- Mobile app

## Support

For issues or questions, please check the database structure and ensure all files are in the correct locations.

## License

This project is for educational purposes.
