# PHP Calculator

A clean, modern web-based calculator built with PHP, featuring a beautiful Tailwind CSS interface and robust input validation.

## 🚀 Features

- **Basic Arithmetic Operations**: Addition (+), Subtraction (-), Multiplication (*), Division (/)
- **Input Validation**: Safely handles non-numeric input with user-friendly error messages
- **Modern UI**: Beautiful, responsive design using Tailwind CSS
- **Session Management**: Maintains state between calculations
- **Error Handling**: Graceful handling of division by zero and invalid inputs
- **Clean Architecture**: Separated concerns with organized file structure

## 📁 Project Structure

```
php-calculator/
├── public/
│   ├── index.php          # Main HTML interface and form
│   └── process.php        # Form processing and business logic
├── src/
│   └── calc.php           # Calculation functions
└── README.md              # This file
```

## 🛠️ Requirements

- **PHP**: 8.0 or higher (uses modern match expressions)
- **Web Server**: Apache (XAMPP recommended)
- **Browser**: Modern web browser with JavaScript enabled

## ⚡ Quick Start

### Option 1: Using XAMPP (Recommended)

1. **Install XAMPP** from [https://www.apachefriends.org/](https://www.apachefriends.org/)
2. **Copy project** to XAMPP htdocs:
   ```bash
   xcopy "C:\Users\HP\php-calculator" "C:\xampp\htdocs\php-calculator\" /E /I /Y
   ```
3. **Start XAMPP** and ensure Apache is running
4. **Access calculator** at: `http://localhost/php-calculator/public/`

### Option 2: Using PHP Built-in Server

1. **Navigate to project directory**:
   ```bash
   cd php-calculator/public
   ```
2. **Start PHP server**:
   ```bash
   php -S localhost:8000
   ```
3. **Access calculator** at: `http://localhost:8000/`

## 🎯 How to Use

1. **Enter first number** in the first input field
2. **Select operator** from the dropdown (+, -, *, /)
3. **Enter second number** in the second input field
4. **Click Calculate** button
5. **View result** displayed below the form

## 🔧 Code Architecture

### `index.php`
- **Purpose**: HTML interface and user display
- **Features**: 
  - Clean form layout with Tailwind CSS
  - Input validation attributes
  - Dynamic result display
  - Responsive design

### `process.php`
- **Purpose**: Form processing and business logic
- **Features**:
  - Session management
  - Input validation
  - Error handling
  - Integration with calculation functions

### `calc.php`
- **Purpose**: Pure calculation logic
- **Features**:
  - Modern PHP 8+ match expressions
  - Safe division handling
  - Clean, reusable functions

## 🧮 Calculation Logic

The calculator uses PHP's modern `match` expression for efficient operation handling:

```php
function myCalculator($num01, $oper, $num02) {
    $sum = match($oper) {
        "+" => $num01 + $num02,
        "-" => $num01 - $num02,
        "*" => $num01 * $num02,
        "/" => $num02 != 0 ? $num01 / $num02 : "Division by zero",
        default => "Select operator",
    };
    return $sum;
}
```

## ✅ Input Validation

- **Numeric Check**: Validates both numbers are actually numeric
- **Division Safety**: Prevents division by zero errors
- **User Feedback**: Clear error messages for invalid input
- **Form Validation**: HTML5 required attributes for better UX

## 🎨 Styling

- **Framework**: Tailwind CSS via CDN
- **Design**: Modern, clean interface with rounded corners and shadows
- **Responsive**: Works on desktop and mobile devices
- **Colors**: Professional color scheme with hover effects

## 🔒 Security Features

- **Input Sanitization**: `htmlspecialchars()` prevents XSS attacks
- **Session Management**: Secure session handling
- **Input Validation**: Server-side validation of all inputs
- **Error Handling**: Graceful error handling without exposing system details

## 🚀 Future Enhancements

- [ ] Add more mathematical operations (power, square root, etc.)
- [ ] Implement calculation history
- [ ] Add keyboard shortcuts
- [ ] Support for decimal precision settings
- [ ] Dark mode toggle
- [ ] Mobile app version

## 🐛 Troubleshooting

### Calculator Not Working
1. **Check XAMPP**: Ensure Apache is running (green status)
2. **File Permissions**: Verify files are readable by web server
3. **PHP Version**: Ensure PHP 8.0+ is installed
4. **Browser Cache**: Try hard refresh (Ctrl + F5)

### Styling Issues
1. **Internet Connection**: Tailwind CSS loads from CDN
2. **Browser Console**: Check for JavaScript errors (F12)
3. **CSS Loading**: Verify Tailwind CSS is loading properly

### Calculation Errors
1. **Input Validation**: Ensure both numbers are valid
2. **Division by Zero**: Check second number isn't zero
3. **Operator Selection**: Verify operator is selected

## 📝 License

This project is open source and available under the [MIT License](LICENSE).

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Test thoroughly
5. Submit a pull request

## 📞 Support

If you encounter any issues or have questions:
1. Check the troubleshooting section above
2. Review the code comments for guidance
3. Open an issue on the repository

---

**Happy Calculating! 🧮✨**
