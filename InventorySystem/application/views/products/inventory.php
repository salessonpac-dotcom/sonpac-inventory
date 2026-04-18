
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <section class="content-header">
    <h1>
      Product
      <small>Inventory</small>
    </h1>
    <ol class="breadcrumb">
      <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
      <li>Products</li>
      <li class="active">Inventory</li>
    </ol>
  </section>

  <section class="content">
    <div class="row">
      <div class="col-md-12 col-xs-12">

        <?php
          $product_success = $this->session->flashdata('product_success');
          $product_error = $this->session->flashdata('product_error');
        ?>

        <?php if($product_success): ?>
          <div class="alert alert-success alert-dismissible" role="alert">
            <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            <?php echo $product_success; ?>
          </div>
        <?php elseif($product_error): ?>
          <div class="alert alert-danger alert-dismissible" role="alert">
            <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            <?php echo $product_error; ?>
          </div>
        <?php endif; ?>

        <div class="row" style="margin-bottom:15px;">
          <div class="col-md-3 col-xs-6">
            <div class="small-box bg-aqua">
              <div class="inner">
                <h3><?php echo number_format($inventory_summary['total_products']); ?></h3>
                <p>Total Products</p>
              </div>
              <div class="icon"><i class="fa fa-cubes"></i></div>
            </div>
          </div>
          <div class="col-md-3 col-xs-6">
            <div class="small-box bg-green">
              <div class="inner">
                <h3><?php echo number_format($inventory_summary['total_balance'], 2); ?></h3>
                <p>Total Balance/Stock</p>
              </div>
              <div class="icon"><i class="fa fa-balance-scale"></i></div>
            </div>
          </div>
          <div class="col-md-3 col-xs-6">
            <div class="small-box bg-yellow">
              <div class="inner">
                <h3><?php echo number_format($inventory_summary['total_actual_inventory'], 2); ?></h3>
                <p>Total Actual Inventory</p>
              </div>
              <div class="icon"><i class="fa fa-archive"></i></div>
            </div>
          </div>
          <div class="col-md-3 col-xs-6">
            <div class="small-box bg-purple">
              <div class="inner">
                <h3><?php echo $company_currency . ' ' . number_format($inventory_summary['total_stock_value'], 2); ?></h3>
                <p>Total Stock Value</p>
              </div>
              <div class="icon"><i class="fa fa-money"></i></div>
            </div>
          </div>
        </div>

        <div style="margin-bottom:15px;">
          <a href="<?php echo base_url('products') ?>" class="btn btn-default">Manage Products</a>
          <?php if(in_array('viewProduct', $user_permission)): ?>
            <a href="<?php echo base_url('products/exportInventoryCsv') ?>" class="btn btn-success">Export CSV</a>
            <a href="<?php echo base_url('products/exportInventoryXlsx') ?>" class="btn btn-info">Export XLSX</a>
          <?php endif; ?>
        </div>

        <div class="box">
          <div class="box-header">
            <h3 class="box-title">Inventory Details</h3>
          </div>
          <div class="box-body">
            <div class="table-responsive">
              <table id="inventoryTable" class="table table-bordered table-striped table-hover">
                <thead>
                  <tr>
                    <th>Product</th>
                    <th>SKU</th>
                    <th>Brand</th>
                    <th>Description</th>
                    <th>Balance/Stock</th>
                    <th>Units</th>
                    <th>Cost of Goods</th>
                    <th>Selling Price</th>
                    <th>Gross Margin Income</th>
                    <th>Stock Value</th>
                    <th>Status</th>
                    <?php if(in_array('updateProduct', $user_permission)): ?>
                      <th>Action</th>
                    <?php endif; ?>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach($inventory_rows as $row): ?>
                    <tr>
                      <td><?php echo htmlspecialchars($row['product_name']); ?></td>
                      <td><?php echo htmlspecialchars($row['sku']); ?></td>
                      <td><?php echo htmlspecialchars($row['brand_name']); ?></td>
                      <td><?php echo htmlspecialchars($row['description']); ?></td>
                      <td><?php echo htmlspecialchars($row['balance_display']); ?></td>
                      <td><?php echo htmlspecialchars($row['units']); ?></td>
                      <td><?php echo $company_currency . ' ' . number_format($row['cost_price_numeric'], 2); ?></td>
                      <td><?php echo $company_currency . ' ' . number_format($row['selling_price_numeric'], 2); ?></td>
                      <td><?php echo number_format($row['selling_price_numeric'] - $row['cost_price_numeric'], 2); ?></td>
                      <td><?php echo $company_currency . ' ' . number_format($row['inventory_value'], 2); ?></td>
                      <td>
                        <?php if($row['availability'] == 1): ?>
                          <span class="label label-success">Active</span>
                        <?php else: ?>
                          <span class="label label-default">Inactive</span>
                        <?php endif; ?>
                      </td>
                      <?php if(in_array('updateProduct', $user_permission)): ?>
                        <td>
                          <button
                            type="button"
                            class="btn btn-primary btn-sm inventory-edit-btn"
                            data-toggle="modal"
                            data-target="#inventoryModal"
                            data-product-id="<?php echo (int) $row['id']; ?>"
                            data-product-name="<?php echo htmlspecialchars($row['product_name'], ENT_QUOTES, 'UTF-8'); ?>"
                            data-sku="<?php echo htmlspecialchars($row['sku'], ENT_QUOTES, 'UTF-8'); ?>"
                            data-description="<?php echo htmlspecialchars($row['description'], ENT_QUOTES, 'UTF-8'); ?>"
                            data-balance="<?php echo htmlspecialchars($row['balance'], ENT_QUOTES, 'UTF-8'); ?>"
                            data-balance-pcs="<?php echo htmlspecialchars($row['balance_pcs'], ENT_QUOTES, 'UTF-8'); ?>"
                            data-actual-inventory="<?php echo htmlspecialchars($row['actual_inventory'], ENT_QUOTES, 'UTF-8'); ?>"
                            data-qty-actual-inventory="<?php echo htmlspecialchars($row['qty_actual_inventory'], ENT_QUOTES, 'UTF-8'); ?>"
                            data-qty-actual-inventory-pcs="<?php echo htmlspecialchars($row['qty_actual_inventory_pcs'], ENT_QUOTES, 'UTF-8'); ?>"
                            data-units="<?php echo htmlspecialchars($row['units'], ENT_QUOTES, 'UTF-8'); ?>"
                            data-cost-price="<?php echo htmlspecialchars($row['cost_price'], ENT_QUOTES, 'UTF-8'); ?>"
                            data-price="<?php echo htmlspecialchars($row['selling_price'], ENT_QUOTES, 'UTF-8'); ?>"
                            data-amount-per-item-cog="<?php echo htmlspecialchars($row['amount_per_item_cog'], ENT_QUOTES, 'UTF-8'); ?>"
                            data-availability="<?php echo (int) $row['availability']; ?>"
                          >Fix Inventory</button>
                        </td>
                      <?php endif; ?>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>

<?php if(in_array('updateProduct', $user_permission)): ?>
<div class="modal fade" id="inventoryModal" tabindex="-1" role="dialog" aria-labelledby="inventoryModalLabel">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <form action="<?php echo base_url('products/updateInventory') ?>" method="post" id="inventoryUpdateForm">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
          <h4 class="modal-title" id="inventoryModalLabel">Edit Inventory</h4>
        </div>
        <div class="modal-body">
          <input type="hidden" name="product_id" id="inventory_product_id">

          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label>Product</label>
                <input type="text" class="form-control" id="inventory_product_name" name="product_name" <?php echo !empty($is_admin_user) ? '' : 'readonly'; ?> required>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label>SKU</label>
                <input type="text" class="form-control" id="inventory_sku" name="sku" <?php echo !empty($is_admin_user) ? '' : 'readonly'; ?> required>
              </div>
            </div>
          </div>

          <div class="form-group">
            <label>Description</label>
            <textarea class="form-control" id="inventory_description" name="description" rows="2" <?php echo !empty($is_admin_user) ? '' : 'readonly'; ?>></textarea>
          </div>

          <div class="row">
            <div class="col-md-3">
              <div class="form-group">
                <label for="inventory_balance">Current Stock (Box/Bundle)</label>
                <input type="text" class="form-control" id="inventory_balance" readonly style="background:#f4f4f4;">
              </div>
            </div>
            <div class="col-md-3">
              <div class="form-group">
                <label for="inventory_balance_adjustment">Adjustment (Box/Bundle)</label>
                <div class="btn-group btn-group-xs" style="display:block; margin-bottom:6px;">
                  <button type="button" class="btn btn-success inventory-adjust-mode active" data-target="balance" data-mode="add">+</button>
                  <button type="button" class="btn btn-default inventory-adjust-mode" data-target="balance" data-mode="subtract">-</button>
                </div>
                <input type="hidden" id="inventory_balance_adjustment_mode" value="add">
                <input type="text" class="form-control" name="balance_adjustment" id="inventory_balance_adjustment" value="0.00">
                <small class="text-muted">Select + to add stock or - to decrease stock.</small>
              </div>
            </div>
            <div class="col-md-3">
              <div class="form-group">
                <label for="inventory_balance_pcs">Current Stock (PCS)</label>
                <input type="text" class="form-control" id="inventory_balance_pcs" readonly style="background:#f4f4f4;">
              </div>
            </div>
            <div class="col-md-3">
              <div class="form-group">
                <label for="inventory_balance_pcs_adjustment">Adjustment (PCS)</label>
                <div class="btn-group btn-group-xs" style="display:block; margin-bottom:6px;">
                  <button type="button" class="btn btn-success inventory-adjust-mode active" data-target="pcs" data-mode="add">+</button>
                  <button type="button" class="btn btn-default inventory-adjust-mode" data-target="pcs" data-mode="subtract">-</button>
                </div>
                <input type="hidden" id="inventory_balance_pcs_adjustment_mode" value="add">
                <input type="text" class="form-control" name="balance_pcs_adjustment" id="inventory_balance_pcs_adjustment" value="0.00">
                <small class="text-muted">Select + to add stock or - to decrease stock.</small>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-3">
              <div class="form-group">
                <label for="inventory_units">Units</label>
                <input type="text" class="form-control" name="units" id="inventory_units">
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-3">
              <div class="form-group">
                <label for="inventory_cost_price">Cost of Goods</label>
                <input type="text" class="form-control" name="cost_price" id="inventory_cost_price" required oninput="updateInventoryGrossMargin()">
              </div>
            </div>
            <div class="col-md-3">
              <div class="form-group">
                <label for="inventory_price">Selling Price</label>
                <input type="text" class="form-control" name="price" id="inventory_price" required oninput="updateInventoryGrossMargin()">
              </div>
            </div>
            <div class="col-md-3">
              <div class="form-group">
                <label>Gross Margin Income</label>
                <input type="text" class="form-control" id="inventory_gross_margin" readonly style="background:#f4f4f4;">
              </div>
            </div>
          </div>

          <div class="form-group">
            <label for="inventory_availability">Status</label>
            <select class="form-control" name="availability" id="inventory_availability">
              <option value="1">Active</option>
              <option value="2">Inactive</option>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary">Save Inventory</button>
        </div>
      </form>
    </div>
  </div>
</div>
<?php endif; ?>

<script type="text/javascript">
$(document).ready(function() {
  $("#mainProductNav").addClass('active');
  $("#inventoryProductNav").addClass('active');

  $("#inventoryTable").DataTable({
    order: []
  });

  $(document).on('click', '.inventory-edit-btn', function() {
    var button = $(this);
    $("#inventory_product_id").val(button.data('product-id'));
    $("#inventory_product_name").val(button.data('product-name'));
    $("#inventory_sku").val(button.data('sku'));
    $("#inventory_description").val(button.data('description'));
    $("#inventory_balance").val(button.data('balance'));
    $("#inventory_balance_pcs").val(button.data('balance-pcs'));
    $("#inventory_balance_adjustment").val('0.00');
    $("#inventory_balance_pcs_adjustment").val('0.00');
    setInventoryAdjustmentMode('balance', 'add');
    setInventoryAdjustmentMode('pcs', 'add');
    $("#inventory_units").val(button.data('units'));
    $("#inventory_cost_price").val(button.data('cost-price'));
    $("#inventory_price").val(button.data('price'));
    $("#inventory_availability").val(button.data('availability'));
    updateInventoryGrossMargin();
  });

  $(document).on('click', '.inventory-adjust-mode', function() {
    setInventoryAdjustmentMode($(this).data('target'), $(this).data('mode'));
  });

  $("#inventoryUpdateForm").on('submit', function() {
    applyInventoryAdjustmentMode('balance');
    applyInventoryAdjustmentMode('pcs');
  });
});

function updateInventoryGrossMargin() {
  var cost = parseFloat($("#inventory_cost_price").val()) || 0;
  var selling = parseFloat($("#inventory_price").val()) || 0;
  $("#inventory_gross_margin").val((selling - cost).toFixed(2));
}

function setInventoryAdjustmentMode(target, mode) {
  var hiddenSelector = target === 'balance' ? '#inventory_balance_adjustment_mode' : '#inventory_balance_pcs_adjustment_mode';
  var buttonSelector = '.inventory-adjust-mode[data-target="' + target + '"]';
  $(hiddenSelector).val(mode);
  $(buttonSelector).removeClass('btn-success btn-danger active').addClass('btn-default');
  $(buttonSelector + '[data-mode="' + mode + '"]').removeClass('btn-default').addClass(mode === 'add' ? 'btn-success' : 'btn-danger').addClass('active');
}

function applyInventoryAdjustmentMode(target) {
  var hiddenSelector = target === 'balance' ? '#inventory_balance_adjustment_mode' : '#inventory_balance_pcs_adjustment_mode';
  var inputSelector = target === 'balance' ? '#inventory_balance_adjustment' : '#inventory_balance_pcs_adjustment';
  var mode = $(hiddenSelector).val() || 'add';
  var rawValue = parseFloat($(inputSelector).val());

  if (isNaN(rawValue)) {
    rawValue = 0;
  }

  rawValue = Math.abs(rawValue);
  if (mode === 'subtract') {
    rawValue = rawValue * -1;
  }

  $(inputSelector).val(rawValue.toFixed(2));
}
</script>

