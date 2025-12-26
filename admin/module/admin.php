<?php
$conn = initConnection();

// TOTAL SALES
$sqlTotalSale = "SELECT * FROM orders WHERE status = 4";
$queryTotalSale = mysqli_query($conn, $sqlTotalSale);
if (mysqli_num_rows($queryTotalSale) > 0) {
  $sale = 0;
  while ($money = mysqli_fetch_assoc($queryTotalSale)) {
    $sale += $money['total'];
  }
} else {
  $sale = 0;
}

// TOTAL PRODUCTS
$sqlTotalProduct = "SELECT * FROM products WHERE isDeleted = 0";
$queryTotalProduct = mysqli_query($conn, $sqlTotalProduct);

if (mysqli_num_rows($queryTotalProduct) > 0) {
  $prd = 0;
  while($product = mysqli_fetch_assoc($queryTotalProduct)) {
    $prd += 1;
  }
}else {
  $prd = 0;
}

// TOTAL CUSTOMER
$sqlTotalCus = "SELECT * FROM customers WHERE isDeleted = 0";
$queryTotalcus = mysqli_query($conn, $sqlTotalCus);
if (mysqli_num_rows($queryTotalcus) > 0) {
  $cus = 0;
  while ($cussy = mysqli_fetch_assoc($queryTotalcus)) {
    $cus += 1;
  }
} else {
  $cus = 0;
}

?>
<div class="col-10" id="col2" style="overflow: hidden;">
  <div>
    <ul class="breadcrumb">
      <li><a class="fa-solid fa-house fa-sm house" name="home" style="color: #2868d7;" href="index.html"></a></li>
      <li><a class="crumbs" href="#">Dashboard</a></li>
    </ul>
    <div class="container fadeload">
      <div class="row">
        <div class="col-md-4 stretch-card grid-margin" style="padding: 20px 10px 20px 40px;">
          <div class="card bg-gradient-warning text-white">
            <div class="card-body" style="margin: 25px;">
              <h4 class="font-weight-normal mb-3">Total sales</h4>
              <h2 class="font-weight-normal mb-5">$ <?php echo $sale ?></h2>
              <p class="card-text">I think we should put something here</p>
            </div>
          </div>
        </div>
        <div class="col-md-4 stretch-card grid-margin" style="padding: 20px 10px 20px 10px;">
          <div class="card bg-gradient-info text-white">
            <div class="card-body" style="margin: 25px;">
              <h4 class="font-weight-normal mb-3">Total products</h4>
              <h2 class="font-weight-normal mb-5"><?php echo $prd ?></h2>
              <p class="card-text">Nah leave it blank</p>
            </div>
          </div>
        </div>
        <div class="col-md-4 stretch-card grid-margin" style="padding: 20px 20px 20px 10px;">
          <div class="card bg-gradient-success text-white">
            <div class="card-body" style="margin: 25px;">
              <h4 class="font-weight-normal mb-3">Total customers</h4>
              <h2 class="font-weight-normal mb-5"><?php echo $cus ?></h2>
              <p class="card-text">Hey who's recording this conversation?!!</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>