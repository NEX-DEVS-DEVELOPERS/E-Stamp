<div class="login-container">
    <h1 class="login-page-title">Log In</h1>
    <div class="login-card">
        <div class="login-header">
            <h1 class="login-title">Only single user Log In allowed at a time.</h1>
        </div>
        
        <form method="POST" action="/login" class="login-form">
            <?php if (isset($error)): ?>
                <div class="login-error">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>
            
            <div class="form-group">
                <label for="username" class="form-label">Username</label>
                <input type="text" id="username" name="username" class="form-input" placeholder="Enter Username" required>
            </div>
            
            <div class="form-group">
                <label for="password" class="form-label">Password</label>
                <input type="password" id="password" name="password" class="form-input" placeholder="Enter Password" required>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn-login">LOG IN</button>
                <button type="button" class="btn-forgot">FORGOT PASSWORD</button>
            </div>
        </form>
    </div>
</div>
