<?php include('../includes/header.php'); ?>

<section class="section-title">
    <h2>Checkout</h2>
</section>

<section class="checkout-form">
    <form>
        <div class="form-group">
            <label>Full Name</label>
            <input type="text" placeholder="John Doe" required>
        </div>
        <div class="form-group">
            <label>Shipping Address</label>
            <input type="text" placeholder="123 Luxury Street" required>
        </div>
        <div class="form-group">
            <label>Payment Method</label>
            <select required>
                <option value="">Select</option>
                <option value="card">Credit/Debit Card</option>
                <option value="cod">Cash on Delivery</option>
            </select>
        </div>
        <button type="submit" class="btn-primary">Place Order</button>
    </form>
</section>

<?php include('../includes/footer.php'); ?>
