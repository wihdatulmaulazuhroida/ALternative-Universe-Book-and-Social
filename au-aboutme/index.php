<?php
/**
 * Interactive About Me Book - Cover Page
 * Our Storybook - Digital Diary
 */
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Storybook - Interactive About Me Book</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Quicksand:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style2.css">
    
    <!-- Favicon -->
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>📖</text></svg>">
</head>
<body>
    <!-- Background Decorations -->
    <div class="bg-decoration bg-decoration-1"></div>
    <div class="bg-decoration bg-decoration-2"></div>
    <div class="bg-decoration bg-decoration-3"></div>
    
    <div class="container">
        <main class="cover-wrapper">
            <div class="cover-book">
                <!-- Book Icon -->
                <div class="cover-icon">📖</div>
                
                <!-- Title -->
                <h1 class="cover-title">Our Storybook</h1>
                <p class="cover-subtitle">Interactive About Me Book</p>
                
                <!-- Decoration Dots -->
                <div class="cover-decoration">
                    <span class="decoration-dot"></span>
                    <span class="decoration-dot"></span>
                    <span class="decoration-dot"></span>
                </div>
                
                <!-- Open Book Button -->
                <a href="book.php?id=1" class="btn btn-primary">
                    <span>Open Book</span>
                    <span class="btn-icon">✨</span>
                </a>
            </div>
        </main>
        
        <!-- Footer -->
        <footer class="footer">
            <p>Made with <span class="footer-heart">💜</span> using PHP & MySQL</p>
        </footer>
    </div>
    
    <!-- JavaScript for smooth transitions -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Add click animation to button
            const btn = document.querySelector('.btn-primary');
            btn.addEventListener('click', function(e) {
                this.style.transform = 'scale(0.95)';
                setTimeout(() => {
                    this.style.transform = '';
                }, 150);
            });
        });
    </script>
</body>
</html>
