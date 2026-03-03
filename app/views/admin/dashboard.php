<!DOCTYPE html>
<html lang="en">

<?php echo include('chop/head.php'); ?>

<body>
  <!-- ======= Header ======= -->
  <?php echo include('chop/header.php'); ?>
  <!-- ======= Sidebar ======= -->
  <?php echo include('chop/aside.php'); ?>

  <main id="main" class="main">
    <div class="pagetitle">
      <h1 class="text-warning">Admin</h1> <!-- Warning color for the title -->
    </div>

    <section class="section dashboard">
      <div class="row">
        <!-- Left side columns -->
        <div class="col-lg-12">
          <div class="row">
            <!-- Daily Sales -->
            <div class="col-xxl-4 col-md-12">
              <div class="card info-card sales-card bg-warning text-white">
                <div class="card-body">
                  <h5 class="card-title">Sales <span>| Today</span></h5>
                  <div class="d-flex align-items-center">
                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                      <i class="bi bi-cart"></i>
                    </div>
                    <div class="ps-3">
                      <h6 id="dailySales"><?= '₱' . number_format($today, 2) ?></h6>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <!-- End Sales Card -->

            <!-- Monthly Sales -->
            <div class="col-xxl-4 col-md-12">
              <div class="card info-card sales-card bg-warning text-white">
                <div class="card-body">
                  <h5 class="card-title">Sales <span>| Monthly</span></h5>
                  <div class="d-flex align-items-center">
                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                      <i class="bi bi-cart"></i>
                    </div>
                    <div class="ps-3">
                      <h6 id="monthlySales"><?= '₱' . number_format($monthly, 2) ?></h6>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <!-- End Monthly Sales Card -->

            <!-- Overall Sales -->
            <div class="col-xxl-4 col-md-12">
              <div class="card info-card sales-card bg-warning text-white">
                <div class="card-body">
                  <h5 class="card-title">Sales <span>| Overall</span></h5>
                  <div class="d-flex align-items-center">
                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                      <i class="bi bi-cart"></i>
                    </div>
                    <div class="ps-3">
                      <h6 id="overallSales"><?= '₱' . number_format($overall_sales, 2) ?></h6>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <!-- End Overall Sales Card -->

            <!-- Sales Graph -->
            <div class="col-12">
              <div class="card bg-light">
                <div class="card-body">
                  <h5 class="card-title">Sales Overview</h5>
                  <canvas id="salesChart"></canvas>
                </div>
              </div>
            </div>
            <!-- End Sales Graph -->

            <!-- Recent Sales -->
            <div class="col-12">
              <div class="card recent-sales overflow-auto bg-danger text-white">
                <div class="card-body">
                  <h5 class="card-title">Recent Sales <span>| Today</span></h5>
                  <table class="table table-borderless datatable text-white">
                    <thead>
                      <tr>
                        <th scope="col">Id</th>
                        <th scope="col">Customer</th>
                        <th scope="col">Product</th>
                        <th scope="col">Quantity</th>
                        <th scope="col">Total</th>
                        <th scope="col">Date and Time</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php foreach ($purchase_items as $g): ?>
                        <tr>
                          <th scope="row"><?= $g['purchase_id'] ?></th>
                          <td><?= $g['Customer'] ?></td>
                          <td><?= $g['Item_name'] ?></td>
                          <td><?= $g['quantity'] ?></td>
                          <td>₱<?= $g['total_price'] ?></td>
                          <td><?= date('M, d Y h:i:sA', strtotime($g['order_at'])) ?></td>
                        </tr>
                      <?php endforeach ?>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
            <!-- End Recent Sales -->

            <!-- Top Selling -->
            <div class="col-12">
              <div class="card top-selling overflow-auto bg-warning text-dark">
                <div class="card-body pb-0">
                  <h5 class="card-title">Top 10 Selling Products</h5>
                  <table class="table table-borderless text-dark">
                    <thead>
                      <tr>
                        <th scope="col">Preview</th>
                        <th scope="col">Product</th>
                        <th scope="col">Price</th>
                        <th scope="col">Sold</th>
                        <th scope="col">Revenue</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php foreach ($Topitems as $g): ?>
                        <tr>
                          <th scope="row"><a href="#"><img src="<?= BASE_URL . 'uploads/' . $g['max_image'] ?>" alt=""></a></th>
                          <td><?= $g['Item_name'] ?></td>
                          <td>₱<?= $g['max_prize'] ?></td>
                          <td class="fw-bold"><?= $g['total_quantity'] ?></td>
                          <td>₱<?= $g['total_sales'] ?></td>
                        </tr>
                      <?php endforeach ?>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
            <!-- End Top Selling -->
          </div>
        </div>
        <!-- End Left side columns -->
      </div>
    </section>
  </main>

  <?php echo include('chop/script.php'); ?>

  <!-- Chart.js Script -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script>
    const ctx = document.getElementById('salesChart').getContext('2d');
    const salesChart = new Chart(ctx, {
      type: 'bar', // You can also use 'line', 'pie', etc.
      data: {
        labels: ['Daily', 'Monthly', 'Overall'],
        datasets: [{
          label: 'Sales (₱)',
          data: [<?= $today ?>, <?= $monthly ?>, <?= $overall_sales ?>],
          backgroundColor: ['#ffc107', '#fd7e14', '#dc3545'],
          borderColor: ['#b58b02', '#b45a08', '#9c202e'],
          borderWidth: 1
        }]
      },
      options: {
        responsive: true,
        plugins: {
          legend: {
            position: 'top',
          }
        },
        scales: {
          y: {
            beginAtZero: true
          }
        }
      }
    });
  </script>

</body>

</html>
