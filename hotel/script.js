// Validation functions
function validateEmail(email) {
    const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return regex.test(email);
}

function validatePhone(phone) {
    const regex = /^[0-9]{10}$|^[+][0-9]{1,3}[0-9]{9,10}$/;
    return regex.test(phone);
}

function validatePrice(price) {
    return parseFloat(price) >= 1000;
}

// Form submission with validation
function submitForm(formId, endpoint, callback) {
    const form = document.getElementById(formId);
    const formData = new FormData(form);
    
    // Add CSRF token
    const csrfToken = document.querySelector('[name="csrf_token"]');
    if (!csrfToken) {
        alert('Security token not found. Please refresh the page.');
        return false;
    }

    fetch(endpoint, {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            if (callback) callback(data);
            form.reset();
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred: ' + error);
    });

    return false;
}

// Load dropdown data
function loadDropdownData(action, selectElementId) {
    fetch('get_data.php?action=' + action)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const selectElement = document.getElementById(selectElementId);
                selectElement.innerHTML = '<option value="">Select an option</option>';
                
                data.data.forEach(item => {
                    let value, text;
                    
                    if (action === 'customers') {
                        value = item.Customer_id;
                        text = item.Customer_name;
                    } else if (action === 'rooms') {
                        value = item.Room_id;
                        text = item.Room_type + ' (₹' + item.Room_price + ')';
                    } else if (action === 'bookings') {
                        value = item.Booking_id;
                        text = item.Customer_name + ' - ₹' + item.Room_price;
                    }
                    
                    const option = document.createElement('option');
                    option.value = value;
                    option.textContent = text;
                    selectElement.appendChild(option);
                });
            }
        })
        .catch(error => console.error('Error loading data:', error));
}

// Load reports
function loadReports() {
    fetch('reports.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById('totalCustomers').textContent = data.data.total_customers;
                document.getElementById('totalRooms').textContent = data.data.total_rooms;
                document.getElementById('totalBookings').textContent = data.data.total_bookings;
                document.getElementById('totalRevenue').textContent = '₹ ' + data.data.total_revenue;
                
                // Load booking table
                const tbody = document.querySelector('#bookingTable tbody');
                tbody.innerHTML = '';
                
                data.data.bookings_detail.forEach(booking => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td>${booking.Booking_id}</td>
                        <td>${booking.Customer_name}</td>
                        <td>${booking.Room_type}</td>
                        <td>₹${booking.Room_price}</td>
                        <td>${booking.Check_In_Date}</td>
                        <td>${booking.Check_Out_Date}</td>
                        <td>${booking.Booking_status}</td>
                    `;
                    tbody.appendChild(row);
                });
            }
        })
        .catch(error => console.error('Error loading reports:', error));
}

// Logout
function logout() {
    if (confirm('Are you sure you want to logout?')) {
        window.location.href = 'logout.php';
    }
}
