
<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_name = $_SESSION['user_name'];
$user_email = $_SESSION['user_email'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechCorp Solutions - Company Profile</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <nav class="navbar">
            <div class="nav-container">
                <div class="logo">
                    <h2>TechCorp Solutions</h2>
                </div>
                <ul class="nav-menu">
                    <li><a href="#home">Home</a></li>
                    <li><a href="#about">About</a></li>
                    <li><a href="#services">Services</a></li>
                    <li><a href="#contact">Contact</a></li>
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <li><a href="logout.php" class="login-btn">Logout</a></li>
                </ul>
                <div class="hamburger">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </div>
        </nav>
    </header>

    <main>
        <section id="home" class="hero">
            <div class="hero-content">
                <h1>Welcome back, <?php echo htmlspecialchars($user_name); ?>!</h1>
                <p>Solusi teknologi inovatif untuk pertumbuhan bisnis Anda</p>
                <div class="hero-buttons">
                    <a href="#services" class="btn primary">Our Services</a>
                    <a href="dashboard.php" class="btn secondary">Go to Dashboard</a>
                </div>
            </div>
        </section>

        <section id="about" class="about">
            <div class="container">
                <h2>About Us</h2>
                <div class="about-content">
                    <div class="about-text">
                        <p>TechCorp Solutions telah menjadi yang terdepan dalam inovasi teknologi selama lebih dari satu dekade. Kami berspesialisasi dalam menyediakan solusi mutakhir yang membantu bisnis bertransformasi dan berkembang di era digital.</p>
                        <p>Tim ahli kami berdedikasi untuk memberikan hasil yang luar biasa melalui pemikiran inovatif, perencanaan strategis, dan eksekusi yang sempurna.</p>
                    </div>
                    <div class="about-stats">
                        <div class="stat">
                            <h3>500+</h3>
                            <p>Projects Completed</p>
                        </div>
                        <div class="stat">
                            <h3>50+</h3>
                            <p>Team Members</p>
                        </div>
                        <div class="stat">
                            <h3>10+</h3>
                            <p>Years Experience</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="services" class="services">
            <div class="container">
                <h2>Our Services</h2>
                <div class="services-grid">
                    <div class="service-card">
                        <h3>Web Development</h3>
                        <p>Custom web applications and responsive websites tailored to your business needs.</p>
                    </div>
                    <div class="service-card">
                        <h3>Mobile Apps</h3>
                        <p>Native and cross-platform mobile applications for iOS and Android.</p>
                    </div>
                    <div class="service-card">
                        <h3>Cloud Solutions</h3>
                        <p>Scalable cloud infrastructure and migration services for modern businesses.</p>
                    </div>
                    <div class="service-card">
                        <h3>Digital Marketing</h3>
                        <p>Comprehensive digital marketing strategies to boost your online presence.</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="contact" class="contact">
            <div class="container">
                <h2>Contact Us</h2>
                <div class="contact-content">
                    <div class="contact-info">
                        <div class="contact-item">
                            <h4>Address</h4>
                            <p>123 Tech Street, Innovation City, TC 12345</p>
                        </div>
                        <div class="contact-item">
                            <h4>Phone</h4>
                            <p>+1 (555) 123-4567</p>
                        </div>
                        <div class="contact-item">
                            <h4>Email</h4>
                            <p>info@techcorpsolutions.com</p>
                        </div>
                    </div>
                    <form class="contact-form">
                        <input type="text" placeholder="Your Name" required>
                        <input type="email" placeholder="Your Email" required>
                        <textarea placeholder="Your Message" required></textarea>
                        <button type="submit" class="btn primary">Send Message</button>
                    </form>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2024 TechCorp Solutions. All rights reserved.</p>
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>
