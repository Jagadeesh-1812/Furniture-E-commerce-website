<?php include('../includes/header.php'); ?>

<section class="section-title">
    <h2>Your Cart</h2>
</section>

<section class="cart-table">
    <table>
        <thead>
            <tr>
                <th>Product</th>
                <th>Qty</th>
                <th>Price</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Suede Bar Stool</td>
                <td>1</td>
                <td>$245</td>
                <td>$245</td>
            </tr>
            <tr>
                <td>Velour Sofa</td>
                <td>1</td>
                <td>$1245</td>
                <td>$1245</td>
            </tr>
        </tbody>
    </table>

    <div class="cart-summary">
        <h3>Total: $1490</h3>
        <a href="checkout.php" class="btn-primary">Proceed to Checkout</a>
    </div>
</section>

<?php include('../includes/footer.php'); ?>
