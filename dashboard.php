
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
    <title>Dashboard - TechCorp Solutions</title>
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
                    <li><a href="#overview">Overview</a></li>
                    <li><a href="#projects">Projects</a></li>
                    <li><a href="#profile">Profile</a></li>
                    <li><a href="#settings">Settings</a></li>
                </ul>
                <div class="hamburger">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </div>
        </nav>
    </header>

    <main class="dashboard">
        <div class="dashboard-header">
            <div class="container">
                <div class="dashboard-nav">
                    <h1>Welcome back, <?php echo htmlspecialchars($user_name); ?>!</h1>
                    <a href="logout.php" class="logout-btn">Logout</a>
                </div>
            </div>
        </div>

        <div class="container">
            <section id="overview" class="dashboard-section">
                <h2>Dashboard Overview</h2>
                <div class="dashboard-grid">
                    <div class="dashboard-card">
                        <h3>Profile Information</h3>
                        <p><strong>Name:</strong> <?php echo htmlspecialchars($user_name); ?></p>
                        <p><strong>Email:</strong> <?php echo htmlspecialchars($user_email); ?></p>
                        <p><strong>Account Status:</strong> Active</p>
                        <p><strong>Member Since:</strong> <?php echo date('M Y'); ?></p>
                    </div>
                    
                    <div class="dashboard-card">
                        <h3>Quick Stats</h3>
                        <p><strong>Active Projects:</strong> 3</p>
                        <p><strong>Completed Tasks:</strong> 15</p>
                        <p><strong>Team Members:</strong> 8</p>
                        <p><strong>Notifications:</strong> 5 new</p>
                    </div>
                    
                    <div class="dashboard-card">
                        <h3>Recent Activity</h3>
                        <ul style="list-style: none; padding: 0;">
                            <li style="margin-bottom: 10px;">✅ Completed website design review</li>
                            <li style="margin-bottom: 10px;">📧 Sent project proposal to client</li>
                            <li style="margin-bottom: 10px;">👥 Added new team member</li>
                            <li style="margin-bottom: 10px;">📊 Updated project timeline</li>
                        </ul>
                    </div>
                </div>
            </section>

            <section id="projects" class="dashboard-section" style="margin-top: 40px;">
                <h2>Your Projects</h2>
                <div class="dashboard-grid">
                    <div class="dashboard-card">
                        <h3>E-commerce Website</h3>
                        <p><strong>Status:</strong> In Progress</p>
                        <p><strong>Progress:</strong> 75%</p>
                        <p><strong>Deadline:</strong> Dec 15, 2024</p>
                        <div style="background: #e9ecef; height: 10px; border-radius: 5px; margin-top: 10px;">
                            <div style="background: #007bff; height: 100%; width: 75%; border-radius: 5px;"></div>
                        </div>
                    </div>
                    
                    <div class="dashboard-card">
                        <h3>Mobile App Development</h3>
                        <p><strong>Status:</strong> Planning</p>
                        <p><strong>Progress:</strong> 25%</p>
                        <p><strong>Deadline:</strong> Jan 30, 2025</p>
                        <div style="background: #e9ecef; height: 10px; border-radius: 5px; margin-top: 10px;">
                            <div style="background: #ffc107; height: 100%; width: 25%; border-radius: 5px;"></div>
                        </div>
                    </div>
                    
                    <div class="dashboard-card">
                        <h3>Cloud Migration</h3>
                        <p><strong>Status:</strong> Completed</p>
                        <p><strong>Progress:</strong> 100%</p>
                        <p><strong>Completed:</strong> Nov 20, 2024</p>
                        <div style="background: #e9ecef; height: 10px; border-radius: 5px; margin-top: 10px;">
                            <div style="background: #28a745; height: 100%; width: 100%; border-radius: 5px;"></div>
                        </div>
                    </div>
                </div>
            </section>

            <section id="profile" class="dashboard-section" style="margin-top: 40px;">
                <h2>Profile Settings</h2>
                <div class="dashboard-card">
                    <h3>Update Profile</h3>
                    <form style="display: flex; flex-direction: column; gap: 15px;">
                        <div class="form-group">
                            <label for="update_name">Full Name</label>
                            <input type="text" id="update_name" value="<?php echo htmlspecialchars($user_name); ?>">
                        </div>
                        <div class="form-group">
                            <label for="update_email">Email Address</label>
                            <input type="email" id="update_email" value="<?php echo htmlspecialchars($user_email); ?>">
                        </div>
                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" placeholder="Enter your phone number">
                        </div>
                        <div class="form-group">
                            <label for="company">Company</label>
                            <input type="text" id="company" placeholder="Enter your company name">
                        </div>
                        <button type="submit" class="btn primary">Update Profile</button>
                    </form>
                </div>
            </section>

            <section id="settings" class="dashboard-section" style="margin-top: 40px;">
                <h2>Account Settings</h2>
                <div class="dashboard-grid">
                    <div class="dashboard-card">
                        <h3>Security Settings</h3>
                        <p>Manage your account security and privacy settings.</p>
                        <button class="btn primary" style="margin-top: 15px;">Change Password</button>
                    </div>
                    
                    <div class="dashboard-card">
                        <h3>Notification Preferences</h3>
                        <p>Choose how you want to receive notifications.</p>
                        <div style="margin-top: 15px;">
                            <label style="display: flex; align-items: center; margin-bottom: 10px;">
                                <input type="checkbox" checked style="margin-right: 10px;"> Email notifications
                            </label>
                            <label style="display: flex; align-items: center; margin-bottom: 10px;">
                                <input type="checkbox" style="margin-right: 10px;"> SMS notifications
                            </label>
                            <label style="display: flex; align-items: center;">
                                <input type="checkbox" checked style="margin-right: 10px;"> Push notifications
                            </label>
                        </div>
                    </div>
                    
                    <div class="dashboard-card">
                        <h3>Account Actions</h3>
                        <p>Manage your account data and preferences.</p>
                        <div style="margin-top: 15px;">
                            <button class="btn secondary" style="margin-right: 10px; margin-bottom: 10px;">Export Data</button>
                            <button class="btn" style="background: #dc3545; color: white;">Delete Account</button>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2024 TechCorp Solutions. All rights reserved.</p>
        </div>
    </footer>

    <script src="script.js"></script>
    <script>
        // Dashboard specific JavaScript
        document.addEventListener('DOMContentLoaded', function() {
            // Handle profile update form
            const profileForm = document.querySelector('#profile form');
            if (profileForm) {
                profileForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    alert('Profile update functionality would be implemented here.');
                });
            }
            
            // Handle notification preferences
            const checkboxes = document.querySelectorAll('input[type="checkbox"]');
            checkboxes.forEach(checkbox => {
                checkbox.addEventListener('change', function() {
                    console.log('Notification preference updated:', this.nextSibling.textContent.trim());
                });
            });
            
            // Handle other buttons
            document.querySelector('button:contains("Change Password")')?.addEventListener('click', function() {
                alert('Change password functionality would be implemented here.');
            });
            
            document.querySelector('button:contains("Export Data")')?.addEventListener('click', function() {
                alert('Data export functionality would be implemented here.');
            });
            
            document.querySelector('button:contains("Delete Account")')?.addEventListener('click', function() {
                if (confirm('Are you sure you want to delete your account? This action cannot be undone.')) {
                    alert('Account deletion functionality would be implemented here.');
                }
            });
        });
    </script>
</body>
</html>
