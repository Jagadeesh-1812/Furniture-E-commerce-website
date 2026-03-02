<?php include('../includes/header.php'); ?>

<section class="login-section">
    <h2>Login to Luxora</h2>
    <form>
        <div class="form-group">
            <label>Email</label>
            <input type="email" placeholder="you@example.com" required>
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" required>
        </div>
        <button type="submit" class="btn-primary">Login</button>
        <p>Don't have an account? <a href="#">Register</a></p>
    </form>
</section>

<?php include('../includes/footer.php'); ?>
