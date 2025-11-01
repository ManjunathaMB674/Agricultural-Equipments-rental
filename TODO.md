# TODO List for Admin User Management and CSS Improvements

## Database Modifications
- [x] Add 'status' column to users table (ENUM('pending', 'approved') DEFAULT 'approved')

## PHP Files Edits
- [x] Edit register.php: Set status to 'pending' for equipment owners during registration
- [x] Edit admin_dashboard.php:
  - Add form for adding new users (name, email, password, role, aadhaar)
  - Add delete buttons for each user in the table
  - Add approve/reject buttons for pending equipment owners
  - Handle POST actions for add, delete, approve, reject

## CSS Improvements
- [x] Edit css/style.css: Update to agriculture-themed styling (earth tones, greens, better layout, responsive design)

## Testing
- [ ] Test user addition, deletion, and owner approval functionality
- [ ] Verify CSS changes visually
