

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <h1>
      Manage
      <small>Orders</small>
    </h1>
    <ol class="breadcrumb">
      <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
      <li class="active">Orders</li>
    </ol>
  </section>

  <!-- Main content -->
  <section class="content">
    <!-- Small boxes (Stat box) -->
    <div class="row">
      <div class="col-md-12 col-xs-12">

        <div id="messages"></div>

        <?php
          $msg_success = $this->session->flashdata('success');
          $msg_error = $this->session->flashdata('error');
        ?>

        <?php if($msg_success): ?>
          <div class="alert alert-success alert-dismissible" role="alert">
            <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            <?php echo $msg_success; ?>
          </div>
        <?php elseif($msg_error): ?>
          <div class="alert alert-danger alert-dismissible" role="alert">
            <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            <?php echo $msg_error; ?>
          </div>
        <?php endif; ?>


        <div class="box">
          <div class="box-header">
            <h3 class="box-title">Add Order</h3>
          </div>
          <!-- /.box-header -->
          <form role="form" action="<?php echo base_url('orders/create') ?>" method="post" class="form-horizontal">
              <div class="box-body">

                <?php echo validation_errors(); ?>

                <div class="form-group">
                  <label for="order_date" class="col-sm-12 control-label">Date: <?php echo date_format(date_create('now', timezone_open('Asia/Manila')), 'd-m-Y'); ?></label>
                </div>
                <div class="form-group">
                  <label for="order_time" class="col-sm-12 control-label">Time: <?php echo date_format(date_create('now', timezone_open('Asia/Manila')), 'H:i:s'); ?></label>
                </div>

                <div class="col-md-4 col-xs-12 pull pull-left">

                  <div class="form-group">
                  <label for="bill_no" class="col-sm-5 control-label" style="text-align:left;">Order Slip Number</label>
                  <div class="col-sm-7">
                    <input type="text" class="form-control" id="bill_no" name="bill_no" placeholder="Enter Order Slip Number" value="<?php echo isset($order_slip_no) ? $order_slip_no : '' ?>" autocomplete="off" />
                    <p class="help-block" style="margin:0;">Auto-follows the latest order slip number, overwrite to change.</p>
                  </div>
                </div>

                <div class="form-group">
                  <label for="existing_customer" class="col-sm-5 control-label" style="text-align:left;">Or Select Existing Customer</label>
                  <div class="col-sm-7">
                    <select class="form-control" id="existing_customer" name="existing_customer">
                      <option value="">-- Choose Customer --</option>
                      <?php if(!empty($customers)): ?>
                        <?php foreach($customers as $customer): ?>
                          <option value="<?php echo htmlspecialchars($customer['customer_phone']); ?>" data-name="<?php echo htmlspecialchars($customer['customer_name']); ?>" data-address="<?php echo htmlspecialchars($customer['customer_address']); ?>" data-phone="<?php echo htmlspecialchars($customer['customer_phone']); ?>">
                            <?php echo htmlspecialchars($customer['customer_name']); ?> - <?php echo htmlspecialchars($customer['customer_phone']); ?>
                          </option>
                        <?php endforeach; ?>
                      <?php endif; ?>
                    </select>
                  </div>
                </div>

                <div class="form-group">
                  <label for="customer_name" class="col-sm-5 control-label" style="text-align:left;">Customer Name <span style="color:red;">*</span></label>
                  <div class="col-sm-7">
                    <input type="text" class="form-control" id="customer_name" name="customer_name" placeholder="Enter Customer Name" autocomplete="off" required />
                  </div>
                </div>

                <div class="form-group">
                  <label for="customer_address" class="col-sm-5 control-label" style="text-align:left;">Customer Address</label>
                  <div class="col-sm-7">
                    <input type="text" class="form-control" id="customer_address" name="customer_address" placeholder="Enter Customer Address" autocomplete="off">
                  </div>
                </div>
                  <div class="form-group">
                    <label for="customer_phone" class="col-sm-5 control-label" style="text-align:left;">Customer Phone <span style="color:red;">*</span></label>
                    <div class="col-sm-7">
                      <input type="text" class="form-control" id="customer_phone" name="customer_phone" placeholder="Enter Customer Phone" autocomplete="off" required>
                    </div>
                  </div>

                  <!-- Past Orders Display -->
                  <div id="previous_orders_section" style="display:none; margin-top:15px; border-top:1px solid #ddd; padding-top:10px;">
                    <h5><strong>Past Orders:</strong> <small class="text-muted">Click any item to add it to this order</small></h5>
                    <div id="previous_orders_list" style="max-height:260px; overflow-y:auto; font-size:11px;">
                    </div>
                  </div>
                </div>
                
                
                <br /> <br/>
                <table class="table table-bordered" id="product_info_table">
                  <thead>
                    <tr>
                      <th style="width:50%">Product</th>
                      <th style="width:10%">Qty</th>
                      <th style="width:10%">Rate</th>
                      <th style="width:20%">Amount</th>
                      <th style="width:10%"><button type="button" id="add_row" class="btn btn-default"><i class="fa fa-plus"></i></button></th>
                    </tr>
                  </thead>

                   <tbody>
                     <tr id="row_1">
                       <td>
                        <select class="form-control select_group product" data-row-id="row_1" id="product_1" name="product[]" style="width:100%;" onchange="getProductData(1)" required>
                            <option value=""></option>
                            <?php foreach ($products as $k => $v): ?>
                              <option value="<?php echo $v['id'] ?>"><?php echo $v['name'] ?></option>
                            <?php endforeach ?>
                          </select>
                        </td>
                        <td>
                          <input type="text" name="qty[]" id="qty_1" class="form-control" required onkeyup="getTotal(1)" data-max-stock="" autocomplete="off">
                          <small id="stock_hint_1" class="text-muted"></small>
                        </td>
                        <td>
                          <input type="text" name="rate[]" id="rate_1" class="form-control" onkeyup="updateAmountFromRate(1)" autocomplete="off">
                          <input type="hidden" name="rate_value[]" id="rate_value_1" class="form-control" autocomplete="off">
                        </td>
                        <td>
                          <input type="text" name="amount[]" id="amount_1" class="form-control" onkeyup="updateRateFromAmount(1)" autocomplete="off">
                          <input type="hidden" name="amount_value[]" id="amount_value_1" class="form-control" autocomplete="off">
                        </td>
                        <td><button type="button" class="btn btn-default" onclick="removeRow('1')"><i class="fa fa-close"></i></button></td>
                     </tr>
                   </tbody>
                </table>

                <br /> <br/>

                <div class="col-md-6 col-xs-12 pull pull-right">

                  <div class="form-group">
                    <label for="gross_amount" class="col-sm-5 control-label">Gross Amount</label>
                    <div class="col-sm-7">
                      <input type="text" class="form-control" id="gross_amount" name="gross_amount" disabled autocomplete="off">
                      <input type="hidden" class="form-control" id="gross_amount_value" name="gross_amount_value" autocomplete="off">
                    </div>
                  </div>
                  <?php if($is_service_enabled == true): ?>
                  <div class="form-group">
                    <label for="service_charge" class="col-sm-5 control-label">S-Charge <?php echo $company_data['service_charge_value'] ?> %</label>
                    <div class="col-sm-7">
                      <input type="text" class="form-control" id="service_charge" name="service_charge" disabled autocomplete="off">
                      <input type="hidden" class="form-control" id="service_charge_value" name="service_charge_value" autocomplete="off">
                    </div>
                  </div>
                  <?php endif; ?>
                  <?php if($is_vat_enabled == true): ?>
                  <div class="form-group">
                    <label for="vat_charge" class="col-sm-5 control-label">Vat <?php echo $company_data['vat_charge_value'] ?> %</label>
                    <div class="col-sm-7">
                      <input type="text" class="form-control" id="vat_charge" name="vat_charge" disabled autocomplete="off">
                      <input type="hidden" class="form-control" id="vat_charge_value" name="vat_charge_value" autocomplete="off">
                    </div>
                  </div>
                  <?php endif; ?>
                  <div class="form-group">
                    <label for="discount" class="col-sm-5 control-label">Discount</label>
                    <div class="col-sm-7">
                      <input type="text" class="form-control" id="discount" name="discount" placeholder="Discount" onkeyup="subAmount()" autocomplete="off">
                    </div>
                  </div>
                  <div class="form-group">
                    <label for="net_amount" class="col-sm-5 control-label">Net Amount</label>
                    <div class="col-sm-7">
                      <input type="text" class="form-control" id="net_amount" name="net_amount" disabled autocomplete="off">
                      <input type="hidden" class="form-control" id="net_amount_value" name="net_amount_value" autocomplete="off">
                    </div>
                  </div>

                </div>
              </div>
              <!-- /.box-body -->

              <div class="box-footer">
                <input type="hidden" name="service_charge_rate" value="<?php echo $company_data['service_charge_value'] ?>" autocomplete="off">
                <input type="hidden" name="vat_charge_rate" value="<?php echo $company_data['vat_charge_value'] ?>" autocomplete="off">
                <button type="submit" class="btn btn-primary" onclick="return validateAllStock()">Create Order</button>
                <a href="<?php echo base_url('orders/') ?>" class="btn btn-warning">Back</a>
              </div>
            </form>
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

<style>
  .past-order-item-row:hover { background: #e8f5e9 !important; }
  .past-order-item-row td { vertical-align: middle !important; }
</style>
<script type="text/javascript">
  var base_url = "<?php echo base_url(); ?>";
  var previousOrdersCache = {};
  var productOptionsHtml = '';

  function formatDisplayDate(unixTimestamp) {
    if(!unixTimestamp) {
      return '';
    }

    var dt = new Date(parseInt(unixTimestamp, 10) * 1000);
    if(isNaN(dt.getTime())) {
      return '';
    }

    var day = ('0' + dt.getDate()).slice(-2);
    var month = ('0' + (dt.getMonth() + 1)).slice(-2);
    var year = dt.getFullYear();
    return day + '/' + month + '/' + year;
  }

  function buildPreviousOrdersHtml(orders) {
    // Cache all orders
    $.each(orders, function(index, order) {
      previousOrdersCache[String(order.id)] = order;
    });

    // Build item summary: group by product_id, track total qty and last rate
    var itemMap = {};
    // Orders are newest-first, so first occurrence = most recent rate
    $.each(orders, function(index, order) {
      if(!order.items) return;
      $.each(order.items, function(i, item) {
        var pid = String(item.product_id);
        if(!itemMap[pid]) {
          itemMap[pid] = {
            product_id: item.product_id,
            product_name: item.product_name ? item.product_name : ('Product #' + item.product_id),
            total_qty: 0,
            last_rate: parseFloat(item.rate),
            last_date: order.date_time
          };
        }
        itemMap[pid].total_qty += parseFloat(item.qty);
      });
    });

    var html = '<table class="table table-condensed table-hover" style="margin-bottom:0; font-size:11px;">';
    html += '<thead><tr style="background:#f5f5f5;">';
    html += '<th style="width:50%;">Item</th>';
    html += '<th style="width:15%; text-align:center;">Total Qty</th>';
    html += '<th style="width:20%; text-align:right;">Last Price</th>';
    html += '<th style="width:15%; text-align:center;"></th>';
    html += '</tr></thead><tbody>';

    var hasItems = false;
    $.each(itemMap, function(pid, item) {
      hasItems = true;
      html += '<tr class="past-order-item-row" style="cursor:pointer;" data-product-id="' + item.product_id + '" data-rate="' + item.last_rate.toFixed(2) + '" title="Click to add to order">';
      html += '<td>' + item.product_name + '</td>';
      html += '<td style="text-align:center;">' + item.total_qty.toFixed(0) + '</td>';
      html += '<td style="text-align:right;">' + item.last_rate.toFixed(2) + '</td>';
      html += '<td style="text-align:center;"><button type="button" class="btn btn-xs btn-success add-past-item-btn" data-product-id="' + item.product_id + '" data-rate="' + item.last_rate.toFixed(2) + '"><i class="fa fa-plus"></i> Add</button></td>';
      html += '</tr>';
    });

    if(!hasItems) {
      html += '<tr><td colspan="4" class="text-center text-muted">No past items found.</td></tr>';
    }

    html += '</tbody></table>';
    return html;
  }

  function buildOrderRowHtml(rowId) {
    return '<tr id="row_'+rowId+'">'+
      '<td>'+
      '<select class="form-control select_group product" data-row-id="'+rowId+'" id="product_'+rowId+'" name="product[]" style="width:100%;" onchange="getProductData('+rowId+')">'+
      productOptionsHtml+
      '</select>'+
      '</td>'+
      '<td><input type="text" name="qty[]" id="qty_'+rowId+'" class="form-control" onkeyup="getTotal('+rowId+')" data-max-stock="" autocomplete="off"><small id="stock_hint_'+rowId+'" class="text-muted"></small></td>'+
      '<td><input type="text" name="rate[]" id="rate_'+rowId+'" class="form-control" onkeyup="updateAmountFromRate('+rowId+')"><input type="hidden" name="rate_value[]" id="rate_value_'+rowId+'" class="form-control"></td>'+
      '<td><input type="text" name="amount[]" id="amount_'+rowId+'" class="form-control" onkeyup="updateRateFromAmount('+rowId+')"><input type="hidden" name="amount_value[]" id="amount_value_'+rowId+'" class="form-control"></td>'+
      '<td><button type="button" class="btn btn-default" onclick="removeRow(\''+rowId+'\')"><i class="fa fa-close"></i></button></td>'+
      '</tr>';
  }

  function parseInputNumber(value) {
    var clean = $.trim(String(value));
    if(clean === '') {
      return null;
    }

    var parsed = parseFloat(clean);
    return isNaN(parsed) ? null : parsed;
  }

  function updateAmountFromRate(row) {
    if(!row) {
      return;
    }

    var qty = parseInputNumber($("#qty_"+row).val());
    var rate = parseInputNumber($("#rate_"+row).val());

    $("#rate_value_"+row).val(rate === null ? '' : rate);

    if(qty === null || qty <= 0 || rate === null) {
      $("#amount_"+row).val('');
      $("#amount_value_"+row).val('');
      subAmount();
      return;
    }

    var total = qty * rate;
    $("#amount_"+row).val(total.toFixed(2));
    $("#amount_value_"+row).val(total.toFixed(2));

    subAmount();
  }

  function updateRateFromAmount(row) {
    if(!row) {
      return;
    }

    var qty = parseInputNumber($("#qty_"+row).val());
    var amount = parseInputNumber($("#amount_"+row).val());

    $("#amount_value_"+row).val(amount === null ? '' : amount);

    if(amount === null) {
      $("#rate_"+row).val('');
      $("#rate_value_"+row).val('');
      subAmount();
      return;
    }

    if(qty === null || qty <= 0) {
      $("#rate_"+row).val('');
      $("#rate_value_"+row).val('');
      subAmount();
      return;
    }

    var rate = amount / qty;
    $("#rate_"+row).val(rate.toFixed(2));
    $("#rate_value_"+row).val(rate.toFixed(2));

    subAmount();
  }

  function populateOrderFromPrevious(orderId) {
    var order = previousOrdersCache[String(orderId)];

    if(!order || !order.items || order.items.length === 0) {
      $("#messages").html('<div class="alert alert-warning alert-dismissible" role="alert"><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>No items found to copy from this order.</div>');
      return;
    }

    $("#product_info_table tbody").html('');

    var skippedItems = [];
    var rowId = 1;

    $.each(order.items, function(index, item) {
      $("#product_info_table tbody").append(buildOrderRowHtml(rowId));

      var productSelect = $("#product_" + rowId);
      productSelect.select2();

      if(productSelect.find('option[value="' + item.product_id + '"]').length === 0) {
        var fallbackName = item.product_name ? item.product_name : ('Product #' + item.product_id);
        skippedItems.push(fallbackName);
        $("#row_" + rowId).remove();
        return true;
      }

      productSelect.val(String(item.product_id)).trigger('change.select2');
      $("#qty_" + rowId).val(parseFloat(item.qty));
      $("#rate_" + rowId).val(parseFloat(item.rate).toFixed(2));
      $("#rate_value_" + rowId).val(parseFloat(item.rate).toFixed(2));
      $("#amount_" + rowId).val(parseFloat(item.amount).toFixed(2));
      $("#amount_value_" + rowId).val(parseFloat(item.amount).toFixed(2));

      rowId++;
    });

    if($("#product_info_table tbody tr").length === 0) {
      $("#product_info_table tbody").append(buildOrderRowHtml(1));
      $("#product_1").select2();
    }

    subAmount();

    if(skippedItems.length > 0) {
      $("#messages").html('<div class="alert alert-warning alert-dismissible" role="alert"><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>Some items were not copied because their products are not active anymore: ' + skippedItems.join(', ') + '.</div>');
    } else {
      $("#messages").html('<div class="alert alert-success alert-dismissible" role="alert"><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>Previous order copied. You can now edit quantities, products, and prices before saving.</div>');
    }
  }

  $(document).ready(function() {
    $(".select_group").select2();
    productOptionsHtml = $("#product_1").html();
    // $("#description").wysihtml5();

    $("#mainOrdersNav").addClass('active');
    $("#addOrderNav").addClass('active');
    
    var btnCust = '<button type="button" class="btn btn-secondary" title="Add picture tags" ' + 
        'onclick="alert(\'Call your custom code here.\')">' +
        '<i class="glyphicon glyphicon-tag"></i>' +
        '</button>'; 
  
    // Add new row in the table 
    $("#add_row").unbind('click').bind('click', function() {
      var table = $("#product_info_table");
      var count_table_tbody_tr = $("#product_info_table tbody tr").length;
      var row_id = count_table_tbody_tr + 1;

      $.ajax({
          url: base_url + '/orders/getTableProductRow/',
          type: 'post',
          dataType: 'json',
          success:function(response) {
            
              // console.log(reponse.x);
               var html = buildOrderRowHtml(row_id);

                if(count_table_tbody_tr >= 1) {
                $("#product_info_table tbody tr:last").after(html);  
              }
              else {
                $("#product_info_table tbody").html(html);
              }

              $(".product").select2();

          }
        });

      return false;
    });

  }); // /document

  function validateStockForRow(row) {
    var maxStock = parseFloat($("#qty_"+row).attr('data-max-stock'));
    var enteredQty = parseFloat($("#qty_"+row).val());
    if(!isNaN(maxStock) && maxStock > 0 && !isNaN(enteredQty) && enteredQty > maxStock) {
      $("#stock_hint_"+row).html('<span style="color:red;">Insufficient stock! Available: ' + maxStock + '</span>');
      return false;
    } else {
      var maxStockRaw = $("#qty_"+row).attr('data-max-stock');
      if(maxStockRaw !== '') {
        $("#stock_hint_"+row).html('<span class="text-muted">Available stock: ' + maxStockRaw + '</span>');
      }
      return true;
    }
  }

  function getTotal(row = null) {
    if(row) {
      validateStockForRow(row);
      updateAmountFromRate(row);
    } else {
      alert('no row !! please refresh the page');
    }
  }

  // get the product information from the server
  function getProductData(row_id)
  {
    var product_id = $("#product_"+row_id).val();    
    if(product_id == "") {
      $("#rate_"+row_id).val("");
      $("#rate_value_"+row_id).val("");

      $("#qty_"+row_id).val("");           

      $("#amount_"+row_id).val("");
      $("#amount_value_"+row_id).val("");

    } else {
      $.ajax({
        url: base_url + 'orders/getProductValueById',
        type: 'post',
        data: {product_id : product_id},
        dataType: 'json',
        success:function(response) {
          if (!response || response.success === false) {
            $("#rate_"+row_id).val("");
            $("#rate_value_"+row_id).val("");
            $("#qty_"+row_id).val("").attr('data-max-stock', '');
            $("#stock_hint_"+row_id).text('');
            $("#amount_"+row_id).val("");
            $("#amount_value_"+row_id).val("");
            $("#product_"+row_id).val("").trigger('change.select2');
            $("#messages").html('<div class="alert alert-danger alert-dismissible" role="alert"><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>' + (response && response.message ? response.message : 'This item is out of stock and cannot be ordered.') + '</div>');
            subAmount();
            return;
          }

          var stockQty = response.available_stock ? parseFloat(response.available_stock) : 0;
          $("#qty_"+row_id).attr('data-max-stock', stockQty);
          $("#stock_hint_"+row_id).text('Available stock: ' + stockQty);

          // setting the rate value into the rate input field
          $("#rate_"+row_id).val(response.price);
          $("#rate_value_"+row_id).val(response.price);

          $("#qty_"+row_id).val(1);
          $("#qty_value_"+row_id).val(1);

          var total = Number(response.price) * 1;
          total = total.toFixed(2);
          $("#amount_"+row_id).val(total);
          $("#amount_value_"+row_id).val(total);
          
          subAmount();
        } // /success
      }); // /ajax function to fetch the product data 
    }
  }

  function validateAllStock() {
    var valid = true;
    $("#product_info_table tbody tr").each(function() {
      var rowId = $(this).attr('id').substring(4);
      if(!validateStockForRow(rowId)) {
        valid = false;
      }
    });
    if(!valid) {
      $("#messages").html('<div class="alert alert-danger alert-dismissible" role="alert"><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>Insufficient stock for one or more items. Please adjust the quantities.</div>');
      $('html, body').animate({ scrollTop: 0 }, 400);
    }
    return valid;
  }

  // calculate the total amount of the order
  function subAmount() {
    var service_charge = <?php echo ($company_data['service_charge_value'] > 0) ? $company_data['service_charge_value']:0; ?>;
    var vat_charge = <?php echo ($company_data['vat_charge_value'] > 0) ? $company_data['vat_charge_value']:0; ?>;

    var tableProductLength = $("#product_info_table tbody tr").length;
    var totalSubAmount = 0;
    for(x = 0; x < tableProductLength; x++) {
      var tr = $("#product_info_table tbody tr")[x];
      var count = $(tr).attr('id');
      count = count.substring(4);

      totalSubAmount = Number(totalSubAmount) + Number($("#amount_"+count).val());
    } // /for

    totalSubAmount = totalSubAmount.toFixed(2);

    // sub total
    $("#gross_amount").val(totalSubAmount);
    $("#gross_amount_value").val(totalSubAmount);

    // vat
    var vat = (Number($("#gross_amount").val())/100) * vat_charge;
    vat = vat.toFixed(2);
    $("#vat_charge").val(vat);
    $("#vat_charge_value").val(vat);

    // service
    var service = (Number($("#gross_amount").val())/100) * service_charge;
    service = service.toFixed(2);
    $("#service_charge").val(service);
    $("#service_charge_value").val(service);
    
    // total amount
    var totalAmount = (Number(totalSubAmount) + Number(vat) + Number(service));
    totalAmount = totalAmount.toFixed(2);
    // $("#net_amount").val(totalAmount);
    // $("#totalAmountValue").val(totalAmount);

    var discount = $("#discount").val();
    if(discount) {
      var grandTotal = Number(totalAmount) - Number(discount);
      grandTotal = grandTotal.toFixed(2);
      $("#net_amount").val(grandTotal);
      $("#net_amount_value").val(grandTotal);
    } else {
      $("#net_amount").val(totalAmount);
      $("#net_amount_value").val(totalAmount);
      
    } // /else discount 

  } // /sub total amount

  function removeRow(tr_id)
  {
    $("#product_info_table tbody tr#row_"+tr_id).remove();
    subAmount();
  }

  // Handle existing customer selection
  $("#existing_customer").on("change", function() {
    var phone = $(this).val();
    var name = $(this).find('option:selected').data('name');
    var address = $(this).find('option:selected').data('address');

    if(phone && name) {
      // Fill in customer details
      $("#customer_name").val(name);
      $("#customer_phone").val(phone);
      $("#customer_address").val(address);

      // Load previous orders via AJAX
      $.ajax({
        url: base_url + 'orders/getCustomerDetailsAndOrders',
        type: 'post',
        data: {
          customer_name: name,
          customer_phone: phone
        },
        dataType: 'json',
        success: function(response) {
          if(response.success) {
            // Show previous orders
            if(response.previous_orders && response.previous_orders.length > 0) {
              previousOrdersCache = {};
              var ordersHtml = buildPreviousOrdersHtml(response.previous_orders);
              $("#previous_orders_list").html(ordersHtml);
              $("#previous_orders_section").show();
            } else {
              previousOrdersCache = {};
              $("#previous_orders_section").hide();
            }
          }
        }
      });
    } else {
      // Clear fields if no customer selected
      $("#customer_name").val('');
      $("#customer_phone").val('');
      $("#customer_address").val('');
      previousOrdersCache = {};
      $("#previous_orders_section").hide();
    }
  });

  $(document).on('click', '.copy-order-btn', function() {
    var orderId = $(this).data('order-id');
    populateOrderFromPrevious(orderId);
  });

  // Add individual past item to the order table
  $(document).on('click', '.add-past-item-btn, .past-order-item-row td:not(:last-child)', function() {
    var row = $(this).closest('tr');
    var productId = row.data('product-id');
    var rate = row.data('rate');

    if(!productId) return;

    // Find an empty row or add a new one
    var targetRow = null;
    $("#product_info_table tbody tr").each(function() {
      var rowId = $(this).attr('id').replace('row_', '');
      if(!$("#product_" + rowId).val()) {
        targetRow = rowId;
        return false;
      }
    });

    if(targetRow === null) {
      var count = $("#product_info_table tbody tr").length;
      targetRow = count + 1;
      $("#product_info_table tbody").append(buildOrderRowHtml(targetRow));
      $("#product_" + targetRow).select2();
    }

    var productSelect = $("#product_" + targetRow);
    if(productSelect.find('option[value="' + productId + '"]').length > 0) {
      productSelect.val(String(productId)).trigger('change.select2');
      $("#qty_" + targetRow).val(1);
      $("#rate_" + targetRow).val(parseFloat(rate).toFixed(2));
      $("#rate_value_" + targetRow).val(parseFloat(rate).toFixed(2));
      var amt = (1 * parseFloat(rate)).toFixed(2);
      $("#amount_" + targetRow).val(amt);
      $("#amount_value_" + targetRow).val(amt);
      subAmount();
    } else {
      $("#messages").html('<div class="alert alert-warning alert-dismissible" role="alert"><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>Product is no longer active and cannot be added.</div>');
    }
  });
</script>
