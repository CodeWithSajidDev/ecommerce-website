<?php

include 'partials/header.php';

$con = new mysqli("localhost", "root", "", "watch_zone");
// Check connection
if ($con->connect_errno) {
    echo "Failed to connect to MySQL: " . $mysqli->connect_error;
    exit();
}
?>

<!-- checkout page -->

<div class=" container bg-light justify-content-center mt-1 mb-2 row g-5">

      <div class="col-md-5 col-lg-4 order-md-last">
      <?php if(isset($_SESSION['cart_items'])){ ?>
        <h4 class="d-flex justify-content-between align-items-center mb-3">
          <span class="text-danger">Your cart</span>
          <span class="badge bg-danger rounded-pill"><?php echo isset($_SESSION['cart_items']) ? count($_SESSION['cart_items']) : 1; ?></span>
        </h4>
        <ul class="list-group mb-3">
          <?php
        if(isset($_SESSION['cart_items'])){
      $sub_total = $total_price = $total= 0;
      $delivery_charges = 300;
      foreach($_SESSION['cart_items'] as $key){
        if(!isset($key['product_name'])) continue;
        $total += ($key['product_price']*$key['product_quantity']);

  ?>
          <li class="list-group-item d-flex justify-content-between lh-sm">
            <div>
              <h6 class="my-0"><?php echo $key['product_name']; ?></h6>
              <small class="text-muted"><?php echo $key['product_description']; ?></small>
            </div>
            <span class="text-muted"><?php echo $key['product_price']*$key['product_quantity']  ?></span>
          </li>
          <?php
      }}
          ?>
         
          <li class="list-group-item d-flex justify-content-between lh-sm">
            <div>
              <h6 class="my-0">Delivery charges</h6>
            </div>
            <span class="text-muted"><?php echo $delivery_charges ; ?></span>
          </li>
          <li class="list-group-item d-flex justify-content-between">
            <span>Total (Rs)</span>
            <strong><?php echo $total_amount = $total + $delivery_charges; ?> pkr</strong>
          </li>
        </ul>
        <?php } else{ ?>
            <h3 class="text-center mt-5">Cart is empty</h3>
            <a class="text-center mt-3 mb-5 text-decoration-none" href="mycart.php"href> Go to Cart</a>
            <?php }  ?>
      </div>

      <?php

    //   if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // $fname = $_POST["first_name"];
    // $lname = $_POST["last_name"];
    // $mobile = $_POST["mobile"];
    // $email = $_POST["email"];
    // $address = $_POST["address"];
    // $country = $_POST["country"];
    // $city = $_POST["city"];
    // $zip = $_POST["zip"];
    // $payment = $_POST["payment"];

    //         $sql = "INSERT INTO `orders` ( `first_name`, `last_name`, `mobile`, `email`, `address`,
    //             `country`, `city`, `zip`, `payment`, `created_at`) VALUES ('$fname', '$lname', '$mobile', '$email', '$address',
    //             '$country', '$city', '$zip', '$payment', current_timestamp())";
    //         $result = mysqli_query($con, $sql); 
    //   }
            ?>


      <div class="col-md-7 col-lg-8">
        <h4 class="mb-3">Billing address</h4>
        <form class="needs-validation" action="save_order_details.php" method="POST">
          <input type="hidden" name="all_products" value="1" />
          <div class="row g-3">
            <div class="col-sm-6">
              <label for="firstName" class="form-label">First name</label>
              <input type="text" class="form-control" id="first_name" name="first_name" placeholder="Waqar" value="" required="">
              <div class="invalid-feedback">
                Valid first name is required.
              </div>
            </div>

            <div class="col-sm-6">
              <label for="lastName" class="form-label">Last name</label>
              <input type="text" class="form-control" id="last_name" name="last_name" placeholder="Hussain" value="" required="">
              <div class="invalid-feedback">
                Valid last name is required.
              </div>
            </div>

            <div class="col-12">
              <label for="mobile-number" class="form-label">Mobile Number</label>
              <div class="input-group has-validation">
                <span class="input-group-text">+92</span>
                <input type="text" class="form-control" id="mobile" name="mobile" placeholder="3338000128" required="">
              <div class="invalid-feedback">
                  Your Mobile Number is required.
                </div>
              </div>
            </div>

            <div class="col-12">
              <label for="email" class="form-label">Email</label>
              <input type="email" class="form-control" id="email" name="email" placeholder="you@example.com">
              <div class="invalid-feedback">
                Please enter a valid email address for shipping updates.
              </div>
            </div>

            <div class="col-12">
              <label for="address" class="form-label">Address</label>
              <input type="text" class="form-control" id="address" name="address" placeholder="shahi road" required="">
              <div class="invalid-feedback">
                Please enter your shipping address.
              </div>
            </div>

            <div class="col-md-5">
              <label for="country" class="form-label">Country</label>
              <select class="form-select" id="country" name="country" required="">
                <option value="">Choose...</option>
                <option>Pakistan</option>
              </select>
              <div class="invalid-feedback">
                Please select a valid country.
              </div>
            </div>

            <div class="col-md-4">
              <label for="state" class="form-label">City</label>
              <select class="form-select" id="city" name="city" required="">
                <option value="">Choose...</option>
                <option>Rahim Yar Khan</option>
                <option>Zahir Pir</option>
                <option>Lahore</option>
                <option>Karachi</option>
              </select>
              <div class="invalid-feedback">
                Please provide a valid city.
              </div>
            </div>

            <div class="col-md-3">
              <label for="zip" class="form-label">Zip</label>
              <input type="text" class="form-control" id="zip"  name="zip" placeholder="64200" required="">
              <div class="invalid-feedback">
                Zip code required.
              </div>
            </div>
          </div>

          <hr class="my-4">

          <div class="form-check">
            <input type="checkbox" class="form-check-input" id="same-address">
            <label class="form-check-label" for="same-address">Shipping address is the same as my billing address</label>
          </div>

          <hr class="my-4">

          <h4 class="mb-3">Payment</h4>

          <div class="my-3">
            <div class="form-check">
              <input id="cod" name="payment" type="radio" class="form-check-input" checked="" required="">
              <label class="form-check-label" for="cod">Cash on Delivery (COD)</label>
            </div>
          </div>

          <hr class="my-4">

          <button class="w-100 btn btn-outline-danger btn-lg" type="submit">Continue to checkout</button>
        </form>
      </div>
    </div>
























<?php 
include'partials/footer.php';
?>