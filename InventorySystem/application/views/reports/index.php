

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Reports
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Reports</li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">
      <!-- Small boxes (Stat box) -->
      <div class="row">

        <div class="col-md-12 col-xs-12">
          <form class="form-inline" action="<?php echo base_url('reports/') ?>" method="POST">
            <div class="form-group">
              <label for="date">Year</label>
              <select class="form-control" name="select_year" id="select_year">
                <?php foreach ($report_years as $key => $value): ?>
                  <option value="<?php echo $value ?>" <?php if($value == $selected_year) { echo "selected"; } ?>><?php echo $value; ?></option>
                <?php endforeach ?>
              </select>
            </div>
            <div class="form-group" style="margin-left:15px;">
              <label for="select_customer">Customer / Company</label>
              <select class="form-control" name="select_customer" id="select_customer">
                <option value="">All Customers</option>
                <?php foreach ($customer_list as $customer): ?>
                  <?php $customer_value = $customer['customer_name'] . '||' . $customer['customer_phone']; ?>
                  <option value="<?php echo $customer_value ?>" <?php if($selected_customer == $customer_value) { echo 'selected'; } ?>><?php echo $customer['customer_name'] . ' (' . $customer['customer_phone'] . ')' ?></option>
                <?php endforeach ?>
              </select>
            </div>
            <div class="form-group" style="margin-left:15px;">
              <label for="select_group">Group</label>
              <select class="form-control" name="select_group" id="select_group">
                <option value="">All Groups</option>
                <?php foreach ($group_list as $group): ?>
                  <option value="<?php echo $group['id'] ?>" <?php if($selected_group == $group['id']) { echo 'selected'; } ?>><?php echo $group['group_name'] ?></option>
                <?php endforeach ?>
              </select>
            </div>
            <div class="form-group" style="margin-left:15px;">
              <label for="select_date">Exact Date</label>
              <input type="date" class="form-control" name="select_date" id="select_date" value="<?php echo !empty($selected_date) ? $selected_date : ''; ?>">
            </div>
            <div class="form-group" style="margin-left:15px;">
              <label for="select_date_from">From (mm/dd/yy)</label>
              <input type="text" class="form-control" name="select_date_from" id="select_date_from" placeholder="mm/dd/yy" value="<?php echo !empty($selected_date_from) ? date('m/d/y', strtotime($selected_date_from)) : ''; ?>">
            </div>
            <div class="form-group" style="margin-left:15px;">
              <label for="select_date_to">To (mm/dd/yy)</label>
              <input type="text" class="form-control" name="select_date_to" id="select_date_to" placeholder="mm/dd/yy" value="<?php echo !empty($selected_date_to) ? date('m/d/y', strtotime($selected_date_to)) : ''; ?>">
            </div>
            <button type="submit" class="btn btn-default">Submit</button>
          </form>
        </div>

        <br /> <br />


        <div class="col-md-12 col-xs-12">
          <?php
            $report_success = $this->session->flashdata('report_success');
            $report_error = $this->session->flashdata('report_error');
        ?>

        <?php if($report_success): ?>
          <div class="alert alert-success alert-dismissible" role="alert">
            <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            <?php echo $report_success; ?>
          </div>
        <?php elseif($report_error): ?>
          <div class="alert alert-danger alert-dismissible" role="alert">
            <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            <?php echo $report_error; ?>
          </div>
        <?php endif; ?>

          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Total Parking - Report</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
              <div class="chart">
                <canvas id="barChart" style="height:250px"></canvas>
              </div>
            </div>
            <!-- /.box-body -->
          </div>
          <!-- /.box -->
          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Total Paid Orders - Report Data</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
              <table id="datatables" class="table table-bordered table-striped">
                <thead>
                <tr>
                  <th>Month - Year</th>
                  <th>Amount</th>
                </tr>
                </thead>
                <tbody>

                  <?php foreach ($results as $k => $v): ?>
                    <tr>
                      <td><?php echo $k; ?></td>
                      <td><?php 
                      
                        echo $company_currency .' ' . $v;
                        //echo $v;
                      
                      ?></td>
                    </tr>
                  <?php endforeach ?>
                  
                </tbody>
                <tbody>
                  <tr>
                    <th>Total Amount</th>
                    <th>
                      <?php //echo $company_currency . ' ' . array_sum($parking_data); ?>
                      <?php echo $company_currency . ' ' . number_format(array_sum($results), 2); ?>
                    </th>
                  </tr>
                </tbody>
              </table>
            </div>
            <!-- /.box-body -->
          </div>

          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Customer Summary - <?php echo $selected_year; ?></h3>
            </div>
            <div class="box-body">
              <?php if(empty($customer_summary)): ?>
                <p>No customer orders found for <?php echo $selected_year; ?>.</p>
              <?php else: ?>
                <?php
                  $cs_total_orders  = array_sum(array_column($customer_summary, 'total_orders'));
                  $cs_total_paid    = array_sum(array_column($customer_summary, 'total_paid'));
                  $cs_total_amount  = array_sum(array_column($customer_summary, 'total_amount'));
                  $cs_paid_orders   = array_sum(array_column($customer_summary, 'paid_orders'));
                  $cs_unpaid_orders = array_sum(array_column($customer_summary, 'unpaid_orders'));
                ?>
                <div class="row" style="margin-bottom:15px;">
                  <div class="col-md-3 col-xs-6">
                    <div class="small-box bg-aqua">
                      <div class="inner">
                        <h3><?php echo count($customer_summary); ?></h3>
                        <p>Total Customers</p>
                      </div>
                      <div class="icon"><i class="fa fa-users"></i></div>
                    </div>
                  </div>
                  <div class="col-md-3 col-xs-6">
                    <div class="small-box bg-green">
                      <div class="inner">
                        <h3><?php echo $cs_total_orders; ?></h3>
                        <p>Total Orders</p>
                      </div>
                      <div class="icon"><i class="fa fa-shopping-cart"></i></div>
                    </div>
                  </div>
                  <div class="col-md-3 col-xs-6">
                    <div class="small-box bg-yellow">
                      <div class="inner">
                        <h3><?php echo $company_currency . ' ' . number_format($cs_total_paid, 2); ?></h3>
                        <p>Total Paid Amount</p>
                      </div>
                      <div class="icon"><i class="fa fa-check-circle"></i></div>
                    </div>
                  </div>
                  <div class="col-md-3 col-xs-6">
                    <div class="small-box bg-red">
                      <div class="inner">
                        <h3><?php echo $company_currency . ' ' . number_format($cs_total_amount - $cs_total_paid, 2); ?></h3>
                        <p>Total Unpaid Amount</p>
                      </div>
                      <div class="icon"><i class="fa fa-exclamation-circle"></i></div>
                    </div>
                  </div>
                </div>
                <table id="customerSummaryTable" class="table table-bordered table-striped table-hover">
                  <thead>
                    <tr>
                      <th>#</th>
                      <th>Customer Name</th>
                      <th>Phone</th>
                      <th>Total Orders</th>
                      <th>Paid Orders</th>
                      <th>Unpaid Orders</th>
                      <th>Total Amount</th>
                      <th>Paid Amount</th>
                      <th>Unpaid Amount</th>
                      <th>Last Order</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach($customer_summary as $i => $cs): ?>
                      <tr>
                        <td><?php echo $i + 1; ?></td>
                        <td><?php echo htmlspecialchars($cs['customer_name']); ?></td>
                        <td><?php echo htmlspecialchars($cs['customer_phone']); ?></td>
                        <td><?php echo $cs['total_orders']; ?></td>
                        <td><span class="label label-success"><?php echo $cs['paid_orders']; ?></span></td>
                        <td><span class="label label-danger"><?php echo $cs['unpaid_orders']; ?></span></td>
                        <td><?php echo $company_currency . ' ' . number_format($cs['total_amount'], 2); ?></td>
                        <td><?php echo $company_currency . ' ' . number_format($cs['total_paid'], 2); ?></td>
                        <td><?php echo $company_currency . ' ' . number_format($cs['total_amount'] - $cs['total_paid'], 2); ?></td>
                        <td><?php echo !empty($cs['last_order_date']) ? date('d-m-Y', $cs['last_order_date']) : 'N/A'; ?></td>
                      </tr>
                    <?php endforeach; ?>
                  </tbody>
                  <tfoot>
                    <tr>
                      <th colspan="3">Total</th>
                      <th><?php echo $cs_total_orders; ?></th>
                      <th><?php echo $cs_paid_orders; ?></th>
                      <th><?php echo $cs_unpaid_orders; ?></th>
                      <th><?php echo $company_currency . ' ' . number_format($cs_total_amount, 2); ?></th>
                      <th><?php echo $company_currency . ' ' . number_format($cs_total_paid, 2); ?></th>
                      <th><?php echo $company_currency . ' ' . number_format($cs_total_amount - $cs_total_paid, 2); ?></th>
                      <th></th>
                    </tr>
                  </tfoot>
                </table>
              <?php endif; ?>
            </div>
          </div>

          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Group Performance</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
              <?php
                $filter_parts = array();
                if(!empty($selected_date)) {
                  $filter_parts[] = 'Date: ' . date('d-m-Y', strtotime($selected_date));
                }
                else {
                  $filter_parts[] = 'Year: ' . $selected_year;
                }
                $filter_label = implode(' | ', $filter_parts);
              ?>
              <?php if(empty($selected_group)): ?>
                <p>Please select a group above and submit to view sales performance.</p>
              <?php else: ?>
                <?php if(empty($group_sales)): ?>
                  <p>No sales found for the selected group. Filter: <strong><?php echo $filter_label; ?></strong>.</p>
                <?php else: ?>
                  <p>Showing sales performance for <strong><?php echo $selected_group_name; ?></strong>. Filter: <strong><?php echo $filter_label; ?></strong>.</p>
                  <table class="table table-bordered table-striped">
                    <thead>
                      <tr>
                        <th>Staff Member</th>
                        <th>Orders</th>
                        <th>Total Sales</th>
                        <th>Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php foreach ($group_sales as $sales): ?>
                        <tr>
                          <td><?php echo !empty($sales['name']) ? $sales['name'] : $sales['username']; ?></td>
                          <td><?php echo $sales['order_count']; ?></td>
                          <td><?php echo $company_currency . ' ' . number_format($sales['total_sales'], 2); ?></td>
                          <td>
                            <a target="_blank" href="<?php echo base_url('reports/printStaffSalesOrders?user_id='.(int)$sales['user_id'].'&year='.(int)$selected_year.'&date='.urlencode($selected_date)); ?>" class="btn btn-xs btn-primary"><i class="fa fa-print"></i> Print Orders</a>
                          </td>
                        </tr>
                      <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                      <tr>
                        <th>Total</th>
                        <th><?php echo array_sum(array_column($group_sales, 'order_count')); ?></th>
                        <th><?php echo $company_currency . ' ' . number_format(array_sum(array_column($group_sales, 'total_sales')), 2); ?></th>
                        <th></th>
                      </tr>
                    </tfoot>
                  </table>
                <?php endif; ?>
              <?php endif; ?>
            </div>
          </div>

          <div class="box">
            <div class="box-header">
              <h3 class="box-title">All Customers Orders</h3>
            </div>
            <div class="box-body">
              <p>
                Showing all customer/company orders.
                <a target="_blank" id="aco-print-btn" href="#" onclick="return acoOpenPrint();" class="btn btn-xs btn-primary" style="margin-left:15px;"><i class="fa fa-print"></i> Print All Customers Orders</a>
                <a id="aco-pdf-btn" href="#" onclick="return acoOpenPdf();" class="btn btn-xs btn-danger" style="margin-left:5px;"><i class="fa fa-file-pdf-o"></i> Download PDF</a>
              </p>

              <!-- Quick filter for All Customers Orders -->
              <div class="well well-sm" style="margin-bottom:14px; padding:10px 14px;">
                <form id="aco-filter-form" class="form-inline" style="margin:0;" action="<?php echo base_url('reports/'); ?>" method="post">
                  <strong style="margin-right:10px;">Quick Filter:</strong>

                  <?php
                    $aco_from_ts = !empty($selected_date_from) ? strtotime($selected_date_from) : (!empty($selected_date) ? strtotime($selected_date) : false);
                    $aco_to_ts = !empty($selected_date_to) ? strtotime($selected_date_to) : (!empty($selected_date) ? strtotime($selected_date) : false);
                    $aco_from_month = $aco_from_ts ? (int) date('n', $aco_from_ts) : '';
                    $aco_from_day = $aco_from_ts ? (int) date('j', $aco_from_ts) : '';
                    $aco_from_year = $aco_from_ts ? (int) date('Y', $aco_from_ts) : (int) $selected_year;
                    $aco_to_month = $aco_to_ts ? (int) date('n', $aco_to_ts) : '';
                    $aco_to_day = $aco_to_ts ? (int) date('j', $aco_to_ts) : '';
                    $aco_to_year = $aco_to_ts ? (int) date('Y', $aco_to_ts) : (int) $selected_year;
                  ?>

                  <span style="margin-right:6px;">From</span>

                  <div class="form-group" style="margin-right:8px;">
                    <label for="aco_from_month" style="margin-right:4px;">Month</label>
                    <select id="aco_from_month" class="form-control input-sm">
                      <option value="">Month</option>
                      <?php
                        $month_names = ['January','February','March','April','May','June','July','August','September','October','November','December'];
                        for($m = 1; $m <= 12; $m++):
                          $sel = ((int)$aco_from_month === $m) ? ' selected' : '';
                      ?>
                      <option value="<?php echo $m; ?>"<?php echo $sel; ?>><?php echo $month_names[$m-1]; ?></option>
                      <?php endfor; ?>
                    </select>
                  </div>

                  <div class="form-group" style="margin-right:8px;">
                    <label for="aco_from_day" style="margin-right:4px;">Day</label>
                    <select id="aco_from_day" class="form-control input-sm">
                      <option value="">Day</option>
                      <?php for($d = 1; $d <= 31; $d++): ?>
                      <option value="<?php echo $d; ?>"<?php echo ((int)$aco_from_day === $d) ? ' selected' : ''; ?>><?php echo str_pad($d, 2, '0', STR_PAD_LEFT); ?></option>
                      <?php endfor; ?>
                    </select>
                  </div>

                  <div class="form-group" style="margin-right:8px;">
                    <label for="aco_from_year" style="margin-right:4px;">Year</label>
                    <select id="aco_from_year" class="form-control input-sm">
                      <?php
                        $cur_year = (int) date('Y');
                        for($y = $cur_year; $y >= $cur_year - 6; $y--):
                          $sel = ($y == (int)$aco_from_year) ? ' selected' : '';
                      ?>
                      <option value="<?php echo $y; ?>"<?php echo $sel; ?>><?php echo $y; ?></option>
                      <?php endfor; ?>
                    </select>
                  </div>

                  <span style="margin:0 8px;">to</span>

                  <div class="form-group" style="margin-right:8px;">
                    <label for="aco_to_month" style="margin-right:4px;">Month</label>
                    <select id="aco_to_month" class="form-control input-sm">
                      <option value="">Month</option>
                      <?php for($m = 1; $m <= 12; $m++): ?>
                      <option value="<?php echo $m; ?>"<?php echo ((int)$aco_to_month === $m) ? ' selected' : ''; ?>><?php echo $month_names[$m-1]; ?></option>
                      <?php endfor; ?>
                    </select>
                  </div>

                  <div class="form-group" style="margin-right:8px;">
                    <label for="aco_to_day" style="margin-right:4px;">Day</label>
                    <select id="aco_to_day" class="form-control input-sm">
                      <option value="">Day</option>
                      <?php for($d = 1; $d <= 31; $d++): ?>
                      <option value="<?php echo $d; ?>"<?php echo ((int)$aco_to_day === $d) ? ' selected' : ''; ?>><?php echo str_pad($d, 2, '0', STR_PAD_LEFT); ?></option>
                      <?php endfor; ?>
                    </select>
                  </div>

                  <div class="form-group" style="margin-right:8px;">
                    <label for="aco_to_year" style="margin-right:4px;">Year</label>
                    <select id="aco_to_year" class="form-control input-sm">
                      <?php for($y = $cur_year; $y >= $cur_year - 6; $y--): ?>
                      <option value="<?php echo $y; ?>"<?php echo ($y == (int)$aco_to_year) ? ' selected' : ''; ?>><?php echo $y; ?></option>
                      <?php endfor; ?>
                    </select>
                  </div>

                  <input type="hidden" name="select_year" id="aco_select_year" value="<?php echo (int)$aco_from_year; ?>">
                  <input type="hidden" name="select_date" id="aco_select_date" value="">
                  <input type="hidden" name="select_date_from" id="aco_select_date_from" value="<?php echo !empty($selected_date_from) ? $selected_date_from : ''; ?>">
                  <input type="hidden" name="select_date_to" id="aco_select_date_to" value="<?php echo !empty($selected_date_to) ? $selected_date_to : ''; ?>">
                  <input type="hidden" id="aco_active_year" value="<?php echo (int)$selected_year; ?>">
                  <input type="hidden" id="aco_active_date" value="<?php echo !empty($selected_date) ? $selected_date : ''; ?>">
                  <input type="hidden" id="aco_active_date_from" value="<?php echo !empty($selected_date_from) ? $selected_date_from : ''; ?>">
                  <input type="hidden" id="aco_active_date_to" value="<?php echo !empty($selected_date_to) ? $selected_date_to : ''; ?>">

                  <button type="submit" class="btn btn-sm btn-info" onclick="return acoApplyFilter();"><i class="fa fa-filter"></i> Filter</button>
                  <button type="button" class="btn btn-sm btn-default" style="margin-left:4px;" onclick="acoResetFilter()"><i class="fa fa-times"></i> Reset</button>
                </form>
              </div>

              <script>
              var _acoBaseUrl = '<?php echo base_url("reports/"); ?>';
              var _acoPrintBase = '<?php echo base_url("orders/printAllCustomerOrders"); ?>';
              var _acoPdfBase   = '<?php echo base_url("orders/downloadAllCustomerOrdersPdf"); ?>';
              var _acoScrollKey = 'acoReportsScrollY';

              function acoSaveScroll() {
                try {
                  sessionStorage.setItem(_acoScrollKey, String(window.pageYOffset || document.documentElement.scrollTop || document.body.scrollTop || 0));
                } catch (e) {}
              }

              function acoBuildDate(year, month, day) {
                if (!year || !month || !day) {
                  return '';
                }
                var mm = ('0' + month).slice(-2);
                var dd = ('0' + day).slice(-2);
                return year + '-' + mm + '-' + dd;
              }

              function acoBuildOutputQuery() {
                var year = document.getElementById('aco_active_year').value || '<?php echo (int)$selected_year; ?>';
                var exactDate = document.getElementById('aco_active_date').value || '';
                var fromDate = document.getElementById('aco_active_date_from').value || '';
                var toDate = document.getElementById('aco_active_date_to').value || '';
                var params = ['year=' + encodeURIComponent(year)];

                if (exactDate) {
                  params.push('date=' + encodeURIComponent(exactDate));
                }
                if (fromDate) {
                  params.push('from=' + encodeURIComponent(fromDate));
                }
                if (toDate) {
                  params.push('to=' + encodeURIComponent(toDate));
                }

                return params.join('&');
              }

              function acoOpenPrint() {
                window.open(_acoPrintBase + '?' + acoBuildOutputQuery(), '_blank');
                return false;
              }

              function acoOpenPdf() {
                window.location.href = _acoPdfBase + '?' + acoBuildOutputQuery();
                return false;
              }

              function acoApplyFilter() {
                var fromMonth = document.getElementById('aco_from_month').value;
                var fromDay   = document.getElementById('aco_from_day').value;
                var fromYear  = document.getElementById('aco_from_year').value;
                var toMonth   = document.getElementById('aco_to_month').value;
                var toDay     = document.getElementById('aco_to_day').value;
                var toYear    = document.getElementById('aco_to_year').value;
                var fromDate  = acoBuildDate(fromYear, fromMonth, fromDay);
                var toDate    = acoBuildDate(toYear, toMonth, toDay);

                if (!fromDate || !toDate) {
                  alert('Please select complete From and To dates using month, day, and year.');
                  return false;
                }

                document.getElementById('aco_select_year').value = fromYear;
                document.getElementById('aco_select_date').value = '';
                document.getElementById('aco_select_date_from').value = fromDate;
                document.getElementById('aco_select_date_to').value = toDate;
                document.getElementById('aco_active_year').value = fromYear;
                document.getElementById('aco_active_date').value = '';
                document.getElementById('aco_active_date_from').value = fromDate;
                document.getElementById('aco_active_date_to').value = toDate;
                acoSaveScroll();
                return true;
              }

              function acoResetFilter() {
                document.getElementById('aco_from_month').value = '';
                document.getElementById('aco_from_day').value = '';
                document.getElementById('aco_from_year').value = '<?php echo (int)date("Y"); ?>';
                document.getElementById('aco_to_month').value = '';
                document.getElementById('aco_to_day').value = '';
                document.getElementById('aco_to_year').value = '<?php echo (int)date("Y"); ?>';
                document.getElementById('aco_select_year').value = '<?php echo (int)date("Y"); ?>';
                document.getElementById('aco_select_date').value = '';
                document.getElementById('aco_select_date_from').value = '';
                document.getElementById('aco_select_date_to').value = '';
                document.getElementById('aco_active_year').value = '<?php echo (int)date("Y"); ?>';
                document.getElementById('aco_active_date').value = '';
                document.getElementById('aco_active_date_from').value = '';
                document.getElementById('aco_active_date_to').value = '';
                acoSaveScroll();
                document.getElementById('aco-filter-form').submit();
              }

              window.addEventListener('load', function() {
                try {
                  var savedY = sessionStorage.getItem(_acoScrollKey);
                  if (savedY !== null) {
                    sessionStorage.removeItem(_acoScrollKey);
                    setTimeout(function() {
                      window.scrollTo(0, parseInt(savedY, 10) || 0);
                    }, 0);
                  }
                } catch (e) {}
              });
              </script>

              <?php if(empty($all_customer_orders_grouped)): ?>
                <table class="table table-bordered table-striped">
                  <tbody>
                    <tr>
                      <td class="text-center">No orders found for the selected filter.</td>
                    </tr>
                  </tbody>
                </table>
              <?php else: ?>
                <?php
                  $overall_total = 0;
                  foreach($all_customer_orders_grouped as $customer_group) {
                    $overall_total += (float) $customer_group['total_amount'];
                  }
                ?>

                <?php foreach($all_customer_orders_grouped as $group_index => $customer_group): ?>
                  <div class="panel panel-default" style="margin-bottom:12px;">
                    <div class="panel-heading" style="font-weight:bold;">
                      <?php echo ($group_index + 1).'. '.htmlspecialchars($customer_group['customer_name']); ?>
                      <?php if(!empty($customer_group['customer_phone'])): ?>
                        - <?php echo htmlspecialchars($customer_group['customer_phone']); ?>
                      <?php endif; ?>
                      <span class="pull-right">
                        Subtotal: <?php echo $company_currency . ' ' . number_format((float)$customer_group['total_amount'], 2); ?>
                      </span>
                    </div>
                    <div class="panel-body" style="padding:0;">
                      <table class="table table-bordered table-striped" style="margin-bottom:0;">
                        <thead>
                          <tr>
                            <th>Order Slip No</th>
                            <th>Date</th>
                            <th>Net Amount</th>
                            <th>Status</th>
                            <th>Action</th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php foreach($customer_group['orders'] as $order): ?>
                            <tr>
                              <td><?php echo htmlspecialchars($order['bill_no']); ?></td>
                              <td><?php echo date('m/d/Y h:i a', $order['date_time']); ?></td>
                              <td><?php echo $company_currency . ' ' . number_format((float)$order['net_amount'], 2); ?></td>
                              <td><?php echo ((int)$order['paid_status'] === 1) ? 'Paid' : 'Unpaid'; ?></td>
                              <td><a target="_blank" href="<?php echo base_url('orders/printDiv/'.$order['id']); ?>" class="btn btn-xs btn-default">Print</a></td>
                            </tr>
                          <?php endforeach; ?>
                        </tbody>
                      </table>
                    </div>
                  </div>
                <?php endforeach; ?>

                <div class="well well-sm" style="font-weight:bold;">
                  Overall Total: <?php echo $company_currency . ' ' . number_format($overall_total, 2); ?>
                </div>
              <?php endif; ?>
            </div>
          </div>

          <div class="box" id="aco-section">
            <div class="box-header">
              <h3 class="box-title">Sales for the month of <?php echo ucfirst($sales_month_name); ?></h3>
            </div>
            <div class="box-body">
              <?php
                $monthly_orders = !empty($monthly_sales['total_orders']) ? (int)$monthly_sales['total_orders'] : 0;
                $monthly_sales_amount = !empty($monthly_sales['total_sales']) ? (float)$monthly_sales['total_sales'] : 0;
              ?>
              <div class="row">
                <div class="col-md-6 col-xs-12">
                  <div class="small-box bg-green">
                    <div class="inner">
                      <h3><?php echo $company_currency . ' ' . number_format($monthly_sales_amount, 2); ?></h3>
                      <p>Total Paid Sales for <?php echo ucfirst($sales_month_name) . ' ' . $sales_year; ?></p>
                    </div>
                    <div class="icon"><i class="fa fa-line-chart"></i></div>
                  </div>
                </div>
                <div class="col-md-6 col-xs-12">
                  <div class="small-box bg-aqua">
                    <div class="inner">
                      <h3><?php echo $monthly_orders; ?></h3>
                      <p>Total Paid Orders for <?php echo ucfirst($sales_month_name) . ' ' . $sales_year; ?></p>
                    </div>
                    <div class="icon"><i class="fa fa-shopping-cart"></i></div>
                  </div>
                </div>
              </div>
              <p class="text-muted" style="margin-top: 10px;">This summary updates automatically based on the selected date month. If no date is selected, it uses the current month.</p>
            </div>
          </div>

          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Individual Customer / Company Orders</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
              <?php if(empty($selected_customer)): ?>
                <p>Please select a customer or company above and submit to view individual orders.</p>
              <?php else: ?>
                <?php $explode_customer = explode('||', $selected_customer); ?>
                <?php $selected_customer_name = isset($explode_customer[0]) ? $explode_customer[0] : ''; ?>
                <?php $selected_customer_phone = isset($explode_customer[1]) ? $explode_customer[1] : ''; ?>
                <p>
                  Showing orders for <strong><?php echo str_replace('||', ' - ', $selected_customer); ?></strong>
                  <a target="_blank" href="<?php echo base_url('orders/printCustomerOrders?customer_name='.urlencode($selected_customer_name).'&customer_phone='.urlencode($selected_customer_phone)); ?>" class="btn btn-xs btn-primary" style="margin-left:15px;"><i class="fa fa-print"></i> Print All Orders</a>
                  <a href="<?php echo base_url('orders/downloadCustomerOrdersPdf?customer_name='.urlencode($selected_customer_name).'&customer_phone='.urlencode($selected_customer_phone)); ?>" class="btn btn-xs btn-danger" style="margin-left:5px;"><i class="fa fa-file-pdf-o"></i> Download PDF</a>
                </p>
                <table class="table table-bordered table-striped">
                  <thead>
                    <tr>
                      <th>Order Slip No</th>
                      <th>Date</th>
                      <th>Customer Name</th>
                      <th>Phone</th>
                      <th>Net Amount</th>
                      <th>Status</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php if(empty($customer_orders)): ?>
                      <tr>
                        <td colspan="7" class="text-center">No orders found for selected customer.</td>
                      </tr>
                    <?php else: ?>
                      <?php foreach ($customer_orders as $order): ?>
                        <tr>
                          <td><?php echo $order['bill_no']; ?></td>
                          <td><?php echo date('d-m-Y h:i a', $order['date_time']); ?></td>
                          <td><?php echo $order['customer_name']; ?></td>
                          <td><?php echo $order['customer_phone']; ?></td>
                          <td><?php echo $company_currency . ' ' . number_format($order['net_amount'], 2); ?></td>
                          <td><?php echo ($order['paid_status'] == 1) ? 'Paid' : 'Unpaid'; ?></td>
                          <td><a target="_blank" href="<?php echo base_url('orders/printDiv/'.$order['id']) ?>" class="btn btn-xs btn-default">Print</a></td>
                        </tr>
                      <?php endforeach; ?>
                    <?php endif; ?>
                  </tbody>
                  <?php if(!empty($customer_orders)): ?>
                    <tfoot>
                      <tr>
                        <th colspan="4">Total</th>
                        <th><?php echo $company_currency . ' ' . number_format(array_sum(array_column($customer_orders, 'net_amount')), 2); ?></th>
                        <th colspan="2"></th>
                      </tr>
                    </tfoot>
                  <?php endif; ?>
                </table>
              <?php endif; ?>
            </div>
            <!-- /.box-body -->
          </div>
          <!-- /.box -->
        </div>
        <!-- col-md-12 -->
      </div>
      <!-- /.row -->
      

    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

  <script type="text/javascript">

    $(document).ready(function() {
      $("#reportNav").addClass('active');
      if($("#customerSummaryTable").length) {
        $("#customerSummaryTable").DataTable({ order: [[6, 'desc']], pageLength: 25 });
      }
    }); 

    var report_data = <?php echo '[' . implode(',', $results) . ']'; ?>;
    

    $(function () {
    /* ChartJS
     * -------
     * Here we will create a few charts using ChartJS
     */
     var areaChartData = {
      labels  : ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'],
      datasets: [
        {
          label               : 'Electronics',
          fillColor           : 'rgba(210, 214, 222, 1)',
          strokeColor         : 'rgba(210, 214, 222, 1)',
          pointColor          : 'rgba(210, 214, 222, 1)',
          pointStrokeColor    : '#c1c7d1',
          pointHighlightFill  : '#fff',
          pointHighlightStroke: 'rgba(220,220,220,1)',
          data                : report_data
        }
      ]
    }

    //-------------
    //- BAR CHART -
    //-------------
    var barChartCanvas                   = $('#barChart').get(0).getContext('2d')
    var barChart                         = new Chart(barChartCanvas)
    var barChartData                     = areaChartData
    barChartData.datasets[0].fillColor   = '#00a65a';
    barChartData.datasets[0].strokeColor = '#00a65a';
    barChartData.datasets[0].pointColor  = '#00a65a';
    var barChartOptions                  = {
      //Boolean - Whether the scale should start at zero, or an order of magnitude down from the lowest value
      scaleBeginAtZero        : true,
      //Boolean - Whether grid lines are shown across the chart
      scaleShowGridLines      : true,
      //String - Colour of the grid lines
      scaleGridLineColor      : 'rgba(0,0,0,.05)',
      //Number - Width of the grid lines
      scaleGridLineWidth      : 1,
      //Boolean - Whether to show horizontal lines (except X axis)
      scaleShowHorizontalLines: true,
      //Boolean - Whether to show vertical lines (except Y axis)
      scaleShowVerticalLines  : true,
      //Boolean - If there is a stroke on each bar
      barShowStroke           : true,
      //Number - Pixel width of the bar stroke
      barStrokeWidth          : 2,
      //Number - Spacing between each of the X value sets
      barValueSpacing         : 5,
      //Number - Spacing between data sets within X values
      barDatasetSpacing       : 1,
      //String - A legend template
      legendTemplate          : '<ul class="<%=name.toLowerCase()%>-legend"><% for (var i=0; i<datasets.length; i++){%><li><span style="background-color:<%=datasets[i].fillColor%>"></span><%if(datasets[i].label){%><%=datasets[i].label%><%}%></li><%}%></ul>',
      //Boolean - whether to make the chart responsive
      responsive              : true,
      maintainAspectRatio     : true
    }

    barChartOptions.datasetFill = false
    barChart.Bar(barChartData, barChartOptions)
  })
  </script>


