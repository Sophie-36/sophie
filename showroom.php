<?php
include 'includes/header.php';

/*
|--------------------------------------------------------------------------
| PRODUCT ARRAY
|--------------------------------------------------------------------------
| Later this array will come from MySQL
|
*/

$products = [

[
    "id" => 1,
    "name" => "Luxury Sofa",
    "category" => "Living Room",
    "image" => "whitesofa1.jpg",
	
    "price" => 350000,
    "old_price" => 420000,
    "description" => "A luxurious Italian leather sofa designed for maximum comfort. Crafted with premium hardwood and high-density foam cushions.",
    "rating" => 5
],

[
    "id" => 2,
    "name" => "Modern Bed",
    "category" => "Bedroom",
    "image" => "product20.jpg",
    "price" => 280000,
    "old_price" => 320000,
    "description" => "Modern king-size bed with premium wood finish and durable construction,sleep like a princess and wake like a king 100% comfort.",
    "rating" => 5
],

[
    "id" => 3,
    "name" => "Dining Set",
    "category" => "Dining",
    "image" => "diningset1.jpg",
    "price" => 410000,
    "old_price" => 500000,
    "description" => "Elegant six-seater dining set perfect for family meals,either the nuclear or extended family enough space and comfort for your mealtime.",
    "rating" => 4
],

[
    "id" => 4,
    "name" => "Office Chair",
    "category" => "Office",
    "image" => "officesets1.jpg",
    "price" => 150000,
    "old_price" => 255000,
    "description" => "Ergonomic office chair with adjustable height and lumbar support,best use for office and very comfortable.",
    "rating" => 5
],

[
    "id" => 5,
    "name" => "Coffee Table",
    "category" => "Living Room",
    "image" => "coffeetable1.jpg",
    "price" => 95000,
    "old_price" => 110000,
    "description" => "Beautiful centre table with a modern wooden finish,good for any occassion and oudoor activities.",
    "rating" => 4
],

[
    "id" => 6,
    "name" => "Wardrobe",
    "category" => "Bedroom",
    "image" => "wardrobe1.jpg",
    "price" => 270000,
    "old_price" => 320000,
    "description" => "Large wardrobe with multiple storage compartments,with hanging spaces enough for the whole household.",
    "rating" => 5
]

];
?>

<!-- ========================= -->
<!-- HERO -->
<!-- ========================= -->

<section class="showroom-hero py-5 text-white text-center">

    <div class="container">

        <h1 class="display-4 fw-bold">
            Our Furniture Showroom
        </h1>

        <p class="lead">
            Discover premium furniture designed for comfort and elegance.
        </p>

    </div>

</section>

<!-- ========================= -->
<!-- SEARCH -->
<!-- ========================= -->

<section class="py-4 bg-light">

<div class="container">

<div class="row g-3">

<div class="col-lg-4">

<input
type="text"
class="form-control"
placeholder="Search Furniture">

</div>

<div class="col-lg-3">


<select class="form-select">

<option>All Categories</option>
<option>Living Room</option>
<option>Bedroom</option>
<option>Dining</option>
<option>Office</option>

</select>

</div>

<div class="col-lg-3">

<select class="form-select">

<option>Sort Products</option>
<option>Newest</option>
<option>Price Low - High</option>
<option>Price High - Low</option>

</select>

</div>

<div class="col-lg-2">

<button class="btn btn-dark w-100">

Search

</button>

</div>

</div>

</div>

</section>

<!-- ========================= -->
<!-- PRODUCTS -->
<!-- ========================= -->

<section class="py-5">

<div class="container">

<div class="row g-4">

<?php foreach($products as $product){ ?>

<div class="col-lg-4 col-md-6">

<div class="card border-0 shadow-sm h-100 product-card">

<div class="position-relative">

<img
src="assets/images/product/<?php echo $product['image']; ?>"
class="card-img-top"
alt="<?php echo $product['name']; ?>">

<span class="badge bg-danger position-absolute top-0 start-0 m-3">

SALE

</span>

</div>

<div class="card-body">

<h4>

<?php echo $product['name']; ?>

</h4>

<p class="text-muted">

<?php echo $product['category']; ?>

</p>

<div class="text-warning mb-2">

<?php
for($i=1;$i<=5;$i++)
{
    if($i <= $product['rating'])
    {
        echo "★";
    }
    else
    {
        echo "☆";
    }
}
?>

</div>

<p>

<del>

₦<?php echo number_format($product['old_price']); ?>

</del>

<strong class="ms-2 text-dark">

₦<?php echo number_format($product['price']); ?>

</strong>

</p>

<div class="d-grid gap-2">

<button
class="btn btn-dark add-cart"

data-id="<?php echo $product['id']; ?>">

<i class="fas fa-shopping-cart"></i>

Add To Cart

</button>

<button

class="btn btn-outline-dark quick-view"

data-id="<?php echo $product['id']; ?>"

data-name="<?php echo $product['name']; ?>"

data-price="₦<?php echo number_format($product['price']); ?>"

data-oldprice="₦<?php echo number_format($product['old_price']); ?>"

data-description="<?php echo htmlspecialchars($product['description']); ?>"

data-image="assets/images/product/<?php echo $product['image']; ?>"

data-bs-toggle="modal"

data-bs-target="#quickViewModal">

<i class="fas fa-eye"></i>


</button>

</div>

</div>

</div>

</div>

<?php } ?>

</div>

</div>

</section>


<!-- ========================================= -->
<!-- QUICK VIEW MODAL -->
<!-- ========================================= -->

<div class="modal fade" id="quickViewModal" tabindex="-1" aria-hidden="true">

    <div class="modal-dialog modal-xl modal-dialog-centered">

        <div class="modal-content">

            <!-- Header -->
            <div class="modal-header">

                <h4 class="modal-title">
                    Furniture Details
                </h4>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal">
                </button>

            </div>

            <!-- Body -->
            <div class="modal-body">

                <div class="row">

                    <!-- Product Image -->
                    <div class="col-lg-6">

                        <img
                            id="modalImage"
                            src=""
                            class="img-fluid rounded shadow w-100"
                            alt="Furniture">

                    </div>

                    <!-- Product Details -->
                    <div class="col-lg-6">

                        <h2 id="modalName"></h2>

                        <div class="text-warning fs-5 mb-3">

                            ★★★★★

                        </div>

                        <h3 class="text-danger">

                            <span id="modalPrice"></span>

                        </h3>

                        <p>

                            <del id="modalOldPrice"></del>

                        </p>

                        <hr>

                        <p id="modalDescription"></p>

                        <hr>

                        <h5>Quantity</h5>

                        <div
                            class="input-group mb-4"
                            style="width:170px;">

                            <button
                                class="btn btn-outline-dark"
                                id="minusBtn">

                                -

                            </button>

                            <input
                                type="text"
                                id="quantity"
                                class="form-control text-center"
                                value="1"
                                readonly>

                            <button
                                class="btn btn-outline-dark"
                                id="plusBtn">

                                +

                            </button>

                        </div>

                        <button
                            class="btn btn-dark btn-lg">

                            <i class="fas fa-shopping-cart"></i>

                            Add To Cart

                        </button>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>



<?php include 'includes/footer.php'; ?>


<script>

document.addEventListener("DOMContentLoaded", function () {

    // Quick View

    const buttons = document.querySelectorAll(".quick-view");

    buttons.forEach(button => {

        button.addEventListener("click", function () {

            document.getElementById("modalName").innerText =
                this.dataset.name;

            document.getElementById("modalPrice").innerText =
                this.dataset.price;

            document.getElementById("modalOldPrice").innerText =
                this.dataset.oldprice;

            document.getElementById("modalDescription").innerText =
                this.dataset.description;

            document.getElementById("modalImage").src =
                this.dataset.image;

            document.getElementById("quantity").value = 1;

        });

    });

    // Quantity Increase

    document.getElementById("plusBtn").addEventListener("click", function () {

        let qty = document.getElementById("quantity");

        qty.value = parseInt(qty.value) + 1;

    });

    // Quantity Decrease

    document.getElementById("minusBtn").addEventListener("click", function () {

        let qty = document.getElementById("quantity");

        if (parseInt(qty.value) > 1) {

            qty.value = parseInt(qty.value) - 1;

        }

    });

});

</script>