<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<div class="container">
    <div class="row">
        <div class="col-md-7">
            <h4 class="mb-4 font-weight-bold"><i class="fas fa-store mr-2"></i> PRODUCTS</h4>
           <div class="row">
            <?php if(!empty($products)): ?>
                <?php foreach($products as $value): ?>
                <div class="col-md-12 mb-3">
                    <div class="card border-0 shadow-sm rounded-lg overflow-hidden transition-hover">
                        <div class="card-body d-flex align-items-center">
                            <div class="product-info flex-grow-1">
                                <h5 class="mb-1 font-weight-bold"><?=$value['name']; ?></h5>
                                <p class="text-muted small mb-2"><?=$value['description']; ?></p>
                                <h6 class="text-success font-weight-bold mb-0">₹<?php echo number_format($value['price']); ?></h6>
                            </div>
                            <div class="action-area">
                                 <button class="btn btn-primary btn-sm px-4 rounded-pill"
                                  onclick="cartAction(<?= $value['id'] ?>,'add','<?= $value['name'] ?>',<?= $value['price'] ?>)">
                                    <i class="fas fa-plus mr-1"></i> Add
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        </div>

        <div class="col-md-5">
            <div class="sticky-top" style="top:20px">
                <h4 class="mb-4 font-weight-bold d-flex justify-content-between">
                    <span><i class="fas fa-shopping-bag mr-2"></i> MY CART</span>
                    <span class="badge badge-primary rounded-pill" id="cart-count">0</span>
                </h4>
                <div class="card border-0 shadow rounded-lg">
                    <table class="table table-hover mb-0">
                        <thead class="bg-light">
                            <tr><th>Item</th><th class="text-center">Qty</th><th class="text-right">Total</th><th></th></tr>
                        </thead>
                        <tbody id="cart-body">
                            <tr><td colspan="4" class="text-center py-5 text-muted">Your cart is empty</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
function cartAction(id, action, name = '', price = 0) {
    if (action === 'delete' && !confirm('Are you sure you want to remove this item?')) return;

    $.ajax({
        url: "<?= base_url('cart/update') ?>",
        type: "POST",
        data: { 
            id: id, 
            action: action, 
            name: name, 
            price: price 
        },
        dataType: "JSON",
        success: function(res) {
            $('#cart-count').text(res.count);
            $('#cart-body').html(res.html);
        },
        error: function(xhr, status, error) {
            console.error("AJAX Error: " + error);
            alert("Something went wrong. Please try again.");
        },
    });
}
</script>
