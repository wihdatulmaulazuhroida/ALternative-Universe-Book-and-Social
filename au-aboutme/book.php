<?php
/**
 * Interactive About Me Book - Character Page
 * Displays character information based on ID
 */

// Include database connection
require_once 'config/koneksi.php';

// Get character ID from URL parameter
$id = isset($_GET['id']) ? intval($_GET['id']) : 1;

// Validate ID (minimum 1)
if ($id < 1) {
    $id = 1;
}

// Fetch character data from database
$query = "SELECT * FROM characters WHERE id = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$character = mysqli_fetch_assoc($result);

// Check if character exists
$characterExists = ($character !== null);

// Get total character count for navigation
$countQuery = "SELECT COUNT(*) as total FROM characters";
$countResult = mysqli_query($conn, $countQuery);
$countRow = mysqli_fetch_assoc($countResult);
$totalCharacters = $countRow['total'];

// Determine navigation button states
$hasPrevious = ($id > 1);
$hasNext = ($id < $totalCharacters);

// Close statement
mysqli_stmt_close($stmt);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $characterExists ? htmlspecialchars($character['nama']) . ' - ' : ''; ?>Our Storybook</title>
    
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
        <?php if ($characterExists): ?>
        <!-- Book Page Wrapper -->
        <main class="book-wrapper">
            <!-- Header with Page Indicator -->
            <header class="book-header">
                <h1 class="book-title">
                    <span>📖</span>
                    <span>Our Storybook</span>
                </h1>
                <div class="page-indicator">
                    Page <?php echo $id; ?> of <?php echo $totalCharacters; ?>
                </div>
            </header>
            
            <!-- Character Card -->
            <article class="book-page page-transition">
                <div class="page-content">
                    <!-- Left Side - Photo & MBTI -->
                    <div class="page-left">
                        <div class="photo-frame">
                            <?php if (!empty($character['foto']) && file_exists('assets/images/' . $character['foto'])): ?>
                                <img src="assets/images/<?php echo htmlspecialchars($character['foto']); ?>" 
                                     alt="<?php echo htmlspecialchars($character['nama']); ?>" 
                                     class="character-photo">
                            <?php else: ?>
                                <div class="photo-placeholder">
                                    <span>👤</span>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <?php if (!empty($character['mbti'])): ?>
                        <div class="mbti-badge">
                            <?php echo htmlspecialchars($character['mbti']); ?>
                        </div>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Right Side - Character Info -->
                    <div class="page-right">
                        <h2 class="character-name">
                            <?php echo htmlspecialchars($character['nama']); ?>
                        </h2>
                        
                        <!-- Bio Section -->
                        <?php if (!empty($character['bio'])): ?>
                        <div class="info-section">
                            <div class="info-label">
                                <span class="info-label-icon">📝</span>
                                <span>About</span>
                            </div>
                            <p class="info-text">
                                <?php echo nl2br(htmlspecialchars($character['bio'])); ?>
                            </p>
                        </div>
                        <?php endif; ?>
                        
                        <!-- Fun Fact Section -->
                        <?php if (!empty($character['fun_fact'])): ?>
                        <div class="info-section">
                            <div class="info-label">
                                <span class="info-label-icon">✨</span>
                                <span>Fun Fact</span>
                            </div>
                            <p class="info-text">
                                <?php echo nl2br(htmlspecialchars($character['fun_fact'])); ?>
                            </p>
                        </div>
                        <?php endif; ?>
                        
                        <!-- Playlist Section -->
                        <?php if (!empty($character['playlist'])): ?>
                        <div class="info-section">
                            <div class="info-label">
                                <span class="info-label-icon">🎵</span>
                                <span>Playlist</span>
                            </div>
                            <a href="https://open.spotify.com/search/<?php echo urlencode($character['playlist']); ?>" 
                               target="_blank" 
                               class="playlist-link">
                                <span>🎧</span>
                                <span><?php echo htmlspecialchars($character['playlist']); ?></span>
                            </a>
                        </div>
                        <?php endif; ?>
                        
                        <!-- Quote Section -->
                        <?php if (!empty($character['quote'])): ?>
                        <div class="quote-section">
                            <p class="quote-text">
                                <?php echo htmlspecialchars($character['quote']); ?>
                            </p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </article>
            
            <!-- Navigation Buttons -->
            <nav class="book-navigation">
                <!-- Previous Button -->
                <?php if ($hasPrevious): ?>
                    <a href="book.php?id=<?php echo $id - 1; ?>" class="btn btn-nav btn-prev">
                        <span class="btn-icon">◀</span>
                        <span>Previous</span>
                    </a>
                <?php else: ?>
                    <button class="btn btn-nav btn-prev" disabled>
                        <span class="btn-icon">◀</span>
                        <span>Previous</span>
                    </button>
                <?php endif; ?>
                
                <div class="nav-spacer"></div>
                
                <!-- Next Button -->
                <?php if ($hasNext): ?>
                    <a href="book.php?id=<?php echo $id + 1; ?>" class="btn btn-nav btn-next">
                        <span>Next</span>
                        <span class="btn-icon">▶</span>
                    </a>
                <?php else: ?>
                    <button class="btn btn-nav btn-next" disabled>
                        <span>Next</span>
                        <span class="btn-icon">▶</span>
                    </button>
                <?php endif; ?>
            </nav>
            
            <!-- Back to Cover -->
            <div class="back-to-cover">
                <a href="index.php" class="back-link">
                    <span>🏠</span>
                    <span>Back to Cover</span>
                </a>
            </div>
        </main>
        
        <?php else: ?>
        <!-- Error State - Character Not Found -->
        <main class="error-container">
            <div class="cover-book">
                <div class="error-icon">🔍</div>
                <h1 class="error-title">Halaman Tidak Tersedia</h1>
                <p class="error-message">
                    Maaf, karakter dengan ID <?php echo $id; ?> tidak ditemukan di database.
                </p>
                <div class="cover-decoration">
                    <span class="decoration-dot"></span>
                    <span class="decoration-dot"></span>
                    <span class="decoration-dot"></span>
                </div>
                <a href="index.php" class="btn btn-primary">
                    <span>Kembali ke Cover</span>
                    <span class="btn-icon">📖</span>
                </a>
            </div>
        </main>
        <?php endif; ?>
        
        <!-- Footer -->
        <footer class="footer">
            <p>Made with <span class="footer-heart">💜</span> using PHP & MySQL</p>
        </footer>
    </div>
    
    <!-- JavaScript for Interactions -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Add hover effects to navigation buttons
            const navButtons = document.querySelectorAll('.btn-nav');
            navButtons.forEach(btn => {
                btn.addEventListener('mouseenter', function() {
                    if (!this.disabled) {
                        this.style.transform = this.classList.contains('btn-prev') 
                            ? 'translateX(-5px)' 
                            : 'translateX(5px)';
                    }
                });
                
                btn.addEventListener('mouseleave', function() {
                    this.style.transform = '';
                });
            });
            
            // Keyboard navigation
            document.addEventListener('keydown', function(e) {
                <?php if ($hasPrevious): ?>
                if (e.key === 'ArrowLeft') {
                    window.location.href = 'book.php?id=<?php echo $id - 1; ?>';
                }
                <?php endif; ?>
                
                <?php if ($hasNext): ?>
                if (e.key === 'ArrowRight') {
                    window.location.href = 'book.php?id=<?php echo $id + 1; ?>';
                }
                <?php endif; ?>
            });
            
            // Page transition animation
            const bookPage = document.querySelector('.book-page');
            if (bookPage) {
                bookPage.style.opacity = '0';
                bookPage.style.transform = 'translateY(20px)';
                
                setTimeout(() => {
                    bookPage.style.transition = 'all 0.5s ease-out';
                    bookPage.style.opacity = '1';
                    bookPage.style.transform = 'translateY(0)';
                }, 100);
            }
        });
    </script>
</body>
</html>
<?php
// Close database connection
mysqli_close($conn);
?>
