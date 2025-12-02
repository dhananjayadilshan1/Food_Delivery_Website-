<?php

$database = new Database();
$newCustomerId = $database->generateID('FH');
?>

<!-- Link to auth CSS file -->
<link rel="stylesheet" href="css/auth.css">

<div class="auth-wrapper">
    <!-- Left Panel - Welcome Section -->
    <div class="auth-left-panel">
        <!-- Floating Particles -->
        <div class="floating-particle particle-1"></div>
        <div class="floating-particle particle-2"></div>
        <div class="floating-particle particle-3"></div>
        <div class="floating-particle particle-4"></div>
        
        <div class="welcome-content">
            <div class="auth-image-container">
                <div class="auth-circle auth-circle-1"></div>
                <div class="auth-circle auth-circle-2"></div>
                <div class="auth-circle auth-circle-3"></div>
                
                <div class="auth-image-wrapper">
                    <img src="https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?w=600&h=600&fit=crop&crop=center" alt="Delicious Food" class="auth-image" id="auth-food-image">
                </div>
                
                <div class="sparkle sparkle-1"></div>
                <div class="sparkle sparkle-2"></div>
                <div class="sparkle sparkle-3"></div>
                <div class="sparkle sparkle-4"></div>
            </div>
            
            <h1 id="welcome-title">Welcome Back!</h1>
            <p id="welcome-text">Sign in to access your account and manage your orders</p>
        </div>
    </div>
    
    <!-- Right Panel - Forms -->
    <div class="auth-right-panel">
        <!-- Floating Particles -->
        <div class="floating-particle particle-1"></div>
        <div class="floating-particle particle-2"></div>
        <div class="floating-particle particle-3"></div>
        <div class="floating-particle particle-4"></div>
        
        <!-- Sign In Form -->
        <div class="auth-panel" id="signin-panel">
            <div class="form-header">
                <h2>Sign In</h2>
                <p>Enter your credentials to access your account</p>
            </div>
            
            <form action="api/login.php" method="POST">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" placeholder="Enter your username" required>
                </div>
                
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Enter your password" required>
                </div>
                
                <div class="form-group">
                    <label>Login As</label>
                    <select name="user_role" required>
                        <option value="customer">Customer</option>
                        <option value="admin">Administrator</option>
                    </select>
                </div>
                
                <button type="submit" class="submit-btn btn-signin">Sign In</button>
            </form>
            
            <div class="form-footer">
                Don't have an account? <a onclick="toggleAuthForm('signup')">Create Account</a>
            </div>
        </div>
        
        <!-- Sign Up Form -->
        <div class="auth-panel hidden" id="signup-panel">
            <div class="form-header">
                <h2>Create Account</h2>
                <p>Join us today and start ordering</p>
            </div>
            
            <div class="scroll-container">
                <form action="api/register.php" method="POST">
                    <div class="info-badge">
                        <span style="font-size: 16px;">✨</span>
                        <span>Your User ID will be generated automatically upon registration</span>
                    </div>
                    
                    <!-- Account Credentials -->
                    <div class="form-row">
                        <div class="form-group">
                            <label>Username</label>
                            <input type="text" name="username" placeholder="Choose username" required>
                        </div>
                        
                        <div class="form-group">
                            <label>Password</label>
                            <input type="password" name="password" placeholder="Create password" required>
                        </div>
                    </div>
                    
                    <div class="section-divider">Personal Details</div>
                    
                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" name="full_name" placeholder="Enter your full name" required>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>NIC Number</label>
                            <input type="text" name="nic" placeholder="National ID" maxlength="12">
                        </div>
                        
                        <div class="form-group">
                            <label>Contact Number</label>
                            <input type="tel" name="contact_no" placeholder="+94 XX XXX XXXX">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Date of Birth</label>
                        <input type="date" name="dob">
                    </div>
                    
                    <div class="section-divider">Delivery Address</div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Location No</label>
                            <input type="text" name="location_no" placeholder="No.">
                        </div>
                        
                        <div class="form-group">
                            <label>Lane</label>
                            <input type="text" name="lane" placeholder="Lane name">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Street</label>
                            <input type="text" name="street" placeholder="Street name">
                        </div>
                        
                        <div class="form-group">
                            <label>City</label>
                            <input type="text" name="city" placeholder="City">
                        </div>
                    </div>
                    
                    <button type="submit" class="submit-btn btn-signup">Create Account</button>
                </form>
            </div>
            
            <div class="form-footer">
                Already have an account? <a onclick="toggleAuthForm('signin')">Sign In</a>
            </div>
        </div>
    </div>
</div>

<!-- Link to auth JavaScript file -->
<script src="js/auth.js"></script>