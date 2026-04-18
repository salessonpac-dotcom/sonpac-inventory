

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Dashboard
        <small>Control panel</small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Dashboard</li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">
      <!-- Small boxes (Stat box) -->
      <?php if($is_admin == true): ?>

        <div class="row">
          <div class="col-lg-3 col-xs-6">
            <!-- small box -->
            <div class="small-box bg-aqua">
              <div class="inner">
                <h3><?php echo $total_products ?></h3>

                <p>Total Products</p>
              </div>
              <div class="icon">
                <i class="ion ion-bag"></i>
              </div>
              <a href="<?php echo base_url('products/') ?>" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
            </div>
          </div>
          <!-- ./col -->
          <div class="col-lg-3 col-xs-6">
            <!-- small box -->
            <div class="small-box bg-green">
              <div class="inner">
                <h3><?php echo $total_paid_orders ?></h3>

                <p>Total Paid Orders</p>
              </div>
              <div class="icon">
                <i class="ion ion-stats-bars"></i>
              </div>
              <a href="<?php echo base_url('orders/') ?>" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
            </div>
          </div>
          <!-- ./col -->
          <div class="col-lg-3 col-xs-6">
            <!-- small box -->
            <div class="small-box bg-yellow">
              <div class="inner">
                <h3><?php echo $total_users; ?></h3>

                <p>Total Users</p>
              </div>
              <div class="icon">
                <i class="ion ion-android-people"></i>
              </div>
              <a href="<?php echo base_url('users/') ?>" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
            </div>
          </div>
          <!-- ./col -->
          <div class="col-lg-3 col-xs-6">
            <!-- small box -->
            <div class="small-box bg-red">
              <div class="inner">
                <h3><?php echo $total_stores ?></h3>

                <p>Total Stores</p>
              </div>
              <div class="icon">
                <i class="ion ion-android-home"></i>
              </div>
              <a href="<?php echo base_url('stores/') ?>" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
            </div>
          </div>
          <!-- ./col -->
        </div>
        <!-- /.row -->

        <div class="row">
          <div class="col-md-12">
            <div class="box box-solid">
              <div class="box-header with-border">
                <h3 class="box-title">Stock Report</h3>
                <small style="margin-left:10px; color:#666;">Low: <= <?php echo $stock_low_threshold; ?> | High: >= <?php echo $stock_high_threshold; ?></small>
              </div>
              <div class="box-body">
                <div class="row" style="margin-bottom: 10px;">
                  <div class="col-md-3 col-xs-6">
                    <div class="small-box bg-aqua" style="margin-bottom:10px;">
                      <div class="inner">
                        <h3><?php echo (int)$stock_report['total_products']; ?></h3>
                        <p>Total Products</p>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-3 col-xs-6">
                    <div class="small-box bg-red" style="margin-bottom:10px;">
                      <div class="inner">
                        <h3><?php echo (int)$stock_report['low_stock_count']; ?></h3>
                        <p>Low Stock Items</p>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-3 col-xs-6">
                    <div class="small-box bg-green" style="margin-bottom:10px;">
                      <div class="inner">
                        <h3><?php echo (int)$stock_report['high_stock_count']; ?></h3>
                        <p>High Stock Items</p>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-3 col-xs-6">
                    <div class="small-box bg-yellow" style="margin-bottom:10px;">
                      <div class="inner">
                        <h3><?php echo (int)$stock_report['normal_stock_count']; ?></h3>
                        <p>Normal Stock Items</p>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="row">
                  <div class="col-md-6">
                    <h4 style="margin-top:0;">Low Stock Products</h4>
                    <table class="table table-bordered table-striped table-condensed">
                      <thead>
                        <tr>
                          <th>Product</th>
                          <th>SKU</th>
                          <th style="width:90px;">Qty</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php if(empty($low_stock_products)): ?>
                          <tr><td colspan="3" class="text-center">No low stock items.</td></tr>
                        <?php else: ?>
                          <?php foreach($low_stock_products as $product): ?>
                            <tr>
                              <td><?php echo htmlspecialchars($product['name']); ?></td>
                              <td><?php echo htmlspecialchars($product['sku']); ?></td>
                              <td><span class="label label-danger"><?php echo (int)$product['qty']; ?></span></td>
                            </tr>
                          <?php endforeach; ?>
                        <?php endif; ?>
                      </tbody>
                    </table>
                  </div>
                  <div class="col-md-6">
                    <h4 style="margin-top:0;">High Stock Products</h4>
                    <table class="table table-bordered table-striped table-condensed">
                      <thead>
                        <tr>
                          <th>Product</th>
                          <th>SKU</th>
                          <th style="width:90px;">Qty</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php if(empty($high_stock_products)): ?>
                          <tr><td colspan="3" class="text-center">No high stock items.</td></tr>
                        <?php else: ?>
                          <?php foreach($high_stock_products as $product): ?>
                            <tr>
                              <td><?php echo htmlspecialchars($product['name']); ?></td>
                              <td><?php echo htmlspecialchars($product['sku']); ?></td>
                              <td><span class="label label-success"><?php echo (int)$product['qty']; ?></span></td>
                            </tr>
                          <?php endforeach; ?>
                        <?php endif; ?>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-md-12">
            <div class="box box-solid">
              <div class="box-header with-border">
                <h3 class="box-title">Brief Sales Report - <?php echo $brief_sales_month_label; ?></h3>
              </div>
              <div class="box-body">
                <div class="row">
                  <div class="col-md-3 col-xs-6">
                    <div class="small-box bg-green" style="margin-bottom:10px;">
                      <div class="inner">
                        <h3><?php echo $company_currency . ' ' . number_format((float)$brief_sales_report['paid_sales_month'], 2); ?></h3>
                        <p>Paid Sales This Month</p>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-3 col-xs-6">
                    <div class="small-box bg-aqua" style="margin-bottom:10px;">
                      <div class="inner">
                        <h3><?php echo $company_currency . ' ' . number_format((float)$brief_sales_report['paid_sales_today'], 2); ?></h3>
                        <p>Paid Sales Today</p>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-3 col-xs-6">
                    <div class="small-box bg-yellow" style="margin-bottom:10px;">
                      <div class="inner">
                        <h3><?php echo (int)$brief_sales_report['paid_orders_month']; ?></h3>
                        <p>Paid Orders This Month</p>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-3 col-xs-6">
                    <div class="small-box bg-red" style="margin-bottom:10px;">
                      <div class="inner">
                        <h3><?php echo (int)$brief_sales_report['unpaid_orders_month']; ?></h3>
                        <p>Unpaid Orders This Month</p>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      <?php endif; ?>
      

    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

  <script type="text/javascript">
    $(document).ready(function() {
      $("#dashboardMainMenu").addClass('active');
    }); 
  </script>
