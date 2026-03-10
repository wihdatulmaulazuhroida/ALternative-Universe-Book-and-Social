# 📖 Interactive About Me Book

A beautiful digital diary-style website built with PHP and MySQL, featuring a pastel aesthetic design. Each page showcases a different character with their unique story, MBTI type, fun facts, and favorite quotes.

![Pastel Aesthetic](https://img.shields.io/badge/Theme-Pastel%20Aesthetic-FFB7C5)
![PHP](https://img.shields.io/badge/PHP-8.0+-777BB4?logo=php)
![MySQL](https://img.shields.io/badge/MySQL-5.7+-4479A1?logo=mysql)

## ✨ Features

- 📚 **Digital Book Experience** - Navigate through character pages like flipping a book
- 🎨 **Pastel Aesthetic Design** - Soft, dreamy colors with beautiful animations
- 🔄 **Next/Previous Navigation** - Easy page navigation with buttons and keyboard arrows
- 📱 **Responsive Design** - Works beautifully on desktop, tablet, and mobile
- 🗄️ **MySQL Database** - Dynamic content loaded from database
- ⌨️ **Keyboard Navigation** - Use Left/Right arrow keys to navigate
- ✨ **Smooth Animations** - Fade transitions and hover effects

## 🎨 Color Palette

| Color | Hex | Usage |
|-------|-----|-------|
| Cream Background | `#FAF3DD` | Page background |
| Card White | `#FFFFFF` | Content cards |
| Lavender | `#E4C1F9` | Primary accent |
| Mint | `#B8F2E6` | Secondary accent |
| Pink | `#FFB7C5` | Decorative accent |
| Text Primary | `#5E548E` | Main text color |

## 📁 Project Structure

```
au-aboutme/
├── index.php              # Cover page
├── book.php               # Character page
├── config/
│   └── koneksi.php        # Database connection
├── assets/
│   ├── css/
│   │   └── style.css      # Pastel aesthetic styles
│   └── images/            # Character photos
├── database/
│   └── au_aboutme.sql     # Database schema & sample data
└── README.md              # This file
```

## 🚀 Installation Guide

### Prerequisites

- [Laragon](https://laragon.org/) (or XAMPP/WAMP)
- Visual Studio Code (or any code editor)
- Web browser

### Step 1: Setup Laragon

1. Download and install [Laragon](https://laragon.org/download/)
2. Start Laragon (Apache & MySQL)
3. Open phpMyAdmin at `http://localhost/phpmyadmin`

### Step 2: Create Database

1. Open phpMyAdmin
2. Click "New" to create a database
3. Name it: `au_aboutme`
4. Click "Create"

Or import the SQL file:

1. Select the `au_aboutme` database
2. Go to "Import" tab
3. Choose `database/au_aboutme.sql`
4. Click "Go"

### Step 3: Install Project

#### Option A: Direct to www folder

1. Copy the `au-aboutme` folder to:
   ```
   C:\laragon\www\au-aboutme\
   ```

#### Option B: Using Laragon's Quick App

1. Place the folder in your preferred location
2. Right-click Laragon → Quick app → Create

### Step 4: Configure Database Connection

Edit `config/koneksi.php` if needed:

```php
$host = "localhost";
$username = "root";      // Default Laragon
$password = "";          // Default Laragon (empty)
$database = "au_aboutme";
```

### Step 5: Access the Website

1. Open your browser
2. Go to: `http://localhost/au-aboutme/`
3. Enjoy your digital storybook! 📖

## 🖼️ Adding Character Photos

1. Prepare character images (recommended: 500x500px, square format)
2. Place them in `assets/images/`
3. Update the database with the filename:

```sql
UPDATE characters SET foto = 'your-image.jpg' WHERE id = 1;
```

## 📝 Database Schema

### Table: `characters`

| Field | Type | Description |
|-------|------|-------------|
| `id` | INT | Primary key, auto increment |
| `nama` | VARCHAR(100) | Character name |
| `foto` | VARCHAR(255) | Image filename |
| `mbti` | VARCHAR(10) | MBTI personality type |
| `bio` | TEXT | Character biography |
| `fun_fact` | TEXT | Interesting fun fact |
| `playlist` | VARCHAR(255) | Spotify playlist name |
| `quote` | TEXT | Favorite quote |

## 🎮 Usage

### Navigation

- **Next Button** → Go to next character
- **Previous Button** → Go to previous character
- **Arrow Keys** → Use ← → to navigate
- **Open Book** → Start from first character
- **Back to Cover** → Return to homepage

### URL Structure

```
http://localhost/au-aboutme/book.php?id=1  # Character 1
http://localhost/au-aboutme/book.php?id=2  # Character 2
http://localhost/au-aboutme/book.php?id=3  # Character 3
```

## 🛠️ Customization

### Change Colors

Edit `assets/css/style.css`:

```css
:root {
    --bg-cream: #FAF3DD;        /* Background */
    --accent-lavender: #E4C1F9; /* Primary accent */
    --accent-mint: #B8F2E6;     /* Secondary accent */
    --text-primary: #5E548E;    /* Text color */
}
```

### Add New Characters

```sql
INSERT INTO characters (nama, foto, mbti, bio, fun_fact, playlist, quote)
VALUES (
    'Your Name',
    'your-photo.jpg',
    'INFJ',
    'Your biography here...',
    'Your fun fact...',
    'Your Playlist',
    'Your favorite quote'
);
```

## 📱 Responsive Breakpoints

| Breakpoint | Width | Layout |
|------------|-------|--------|
| Desktop | > 768px | Two-column layout |
| Tablet | 768px | Single column |
| Mobile | < 480px | Compact single column |

## 🔧 Troubleshooting

### Database Connection Error

```
Koneksi database gagal: ...
```

**Solution:**
- Check if MySQL is running in Laragon
- Verify database credentials in `config/koneksi.php`
- Ensure database `au_aboutme` exists

### Character Not Found

```
Halaman Tidak Tersedia
```

**Solution:**
- Check if the ID exists in database
- Import sample data from `database/au_aboutme.sql`

### Images Not Showing

**Solution:**
- Verify image exists in `assets/images/`
- Check file permissions
- Ensure correct filename in database

## 📄 License

This project is open source and available for personal and educational use.

## 🙏 Credits

- Fonts: [Google Fonts](https://fonts.google.com/) (Poppins, Quicksand)
- Icons: Emoji icons
- Design: Pastel Aesthetic Theme

---

Made with 💜 using PHP & MySQL
