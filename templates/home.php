<div class="hero-section bg-primary text-white py-5 mb-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-3">E-Stamp Online</h1>
                <p class="lead mb-4">Get your digital stamps issued quickly and securely. Our platform provides a streamlined process for stamp applications and management.</p>
                <?php if (!isLoggedIn()): ?>
                    <a href="/login" class="btn btn-light btn-lg me-3">Get Started</a>
                    <a href="/login" class="btn btn-outline-light btn-lg">Login</a>
                <?php else: ?>
                    <a href="/dashboard" class="btn btn-light btn-lg me-3">Go to Dashboard</a>
                    <a href="/estamp/create" class="btn btn-outline-light btn-lg">Create E-Stamp</a>
                <?php endif; ?>
            </div>
            <div class="col-lg-6 text-center">
                <i class="fas fa-stamp" style="font-size: 200px; opacity: 0.3;"></i>
            </div>
        </div>
    </div>
</div>

<div class="container">
    <div class="row">
        <div class="col-12">
            <h2 class="text-center mb-5">How It Works</h2>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card h-100 text-center">
                <div class="card-body">
                    <i class="fas fa-user-plus fa-3x text-primary mb-3"></i>
                    <h5 class="card-title">1. Create Account</h5>
                    <p class="card-text">Login to your account to get started with our E-Stamp system.</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 mb-4">
            <div class="card h-100 text-center">
                <div class="card-body">
                    <i class="fas fa-file-upload fa-3x text-primary mb-3"></i>
                    <h5 class="card-title">2. Upload Documents</h5>
                    <p class="card-text">Upload your documents and provide necessary information for stamp application.</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 mb-4">
            <div class="card h-100 text-center">
                <div class="card-body">
                    <i class="fas fa-stamp fa-3x text-primary mb-3"></i>
                    <h5 class="card-title">3. Get Your E-Stamp</h5>
                    <p class="card-text">Receive your digitally issued stamp after approval and payment processing.</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row mt-5">
        <div class="col-12">
            <div class="card bg-light">
                <div class="card-body text-center">
                    <h3 class="card-title">Ready to Get Started?</h3>
                    <p class="card-text">Join thousands of users who trust E-Stamp Online for their digital stamp needs.</p>
                    <?php if (!isLoggedIn()): ?>
                        <a href="/login" class="btn btn-primary btn-lg">Login Now</a>
                    <?php else: ?>
                        <a href="/estamp/create" class="btn btn-primary btn-lg">Create New E-Stamp</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
