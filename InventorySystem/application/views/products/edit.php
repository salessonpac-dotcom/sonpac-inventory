

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <h1>
      Manage
      <small>Products</small>
    </h1>
    <ol class="breadcrumb">
      <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
      <li class="active">Products</li>
    </ol>
  </section>

  <!-- Main content -->
  <section class="content">
    <!-- Small boxes (Stat box) -->
    <div class="row">
      <div class="col-md-12 col-xs-12">

        <div id="messages"></div>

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


        <div class="box">
          <div class="box-header">
            <h3 class="box-title">Edit Product</h3>
          </div>
          <!-- /.box-header -->
          <?php
            $product_image_relative = !empty($product_data['image']) ? ltrim($product_data['image'], '/\\') : '';
            $product_image_file = $product_image_relative !== '' ? FCPATH . str_replace(array('/', '\\'), DIRECTORY_SEPARATOR, $product_image_relative) : '';
            $has_product_image = $product_image_relative !== '' && is_file($product_image_file);
          ?>
          <form role="form" id="productEditForm" action="<?php echo base_url('products/update/'.$product_data['id']) ?>" method="post" enctype="multipart/form-data">
              <div class="box-body">

                <?php echo validation_errors(); ?>

                <div class="form-group">
                  <label>Image Preview: </label>
                  <?php if($has_product_image): ?>
                    <div>
                      <img src="<?php echo base_url($product_image_relative); ?>" width="150" height="150" class="img-circle" alt="<?php echo htmlspecialchars($product_data['name'], ENT_QUOTES, 'UTF-8'); ?>">
                    </div>
                  <?php else: ?>
                    <div class="well well-sm text-muted" style="display:inline-block; min-width:150px; margin-bottom:0;">No image available</div>
                  <?php endif; ?>
                </div>

                <div class="form-group">
                  <label for="product_image">Update Image</label>
                  <div class="kv-avatar">
                      <div class="file-loading">
                          <input id="product_image" name="product_image" type="file">
                      </div>
                  </div>
                </div>

                <div class="form-group">
                  <label for="product_name">Product name</label>
                  <input type="text" class="form-control" id="product_name" name="product_name" placeholder="Enter product name" value="<?php echo $product_data['name']; ?>"  autocomplete="off"/>
                </div>

                <div class="form-group">
                  <label for="price">Price</label>
                  <input type="text" class="form-control" id="price" name="price" placeholder="Enter price" value="<?php echo $product_data['price']; ?>" autocomplete="off" />
                </div>

                <input type="hidden" id="balance" name="balance" value="<?php echo isset($product_data['balance']) ? $product_data['balance'] : (isset($product_data['qty']) ? $product_data['qty'] : '0'); ?>" />
                <input type="hidden" id="balance_pcs" name="balance_pcs" value="<?php echo isset($product_data['balance_pcs']) ? $product_data['balance_pcs'] : '0'; ?>" />

                <div class="row">
                  <div class="col-md-3">
                    <div class="form-group">
                      <label for="current_balance">Current Stock (Box/Bundle)</label>
                      <input type="text" class="form-control" id="current_balance" value="<?php echo isset($product_data['balance']) ? $product_data['balance'] : (isset($product_data['qty']) ? $product_data['qty'] : '0'); ?>" readonly style="background:#f4f4f4;" />
                    </div>
                  </div>
                  <div class="col-md-3">
                    <div class="form-group">
                      <label for="balance_adjustment">Adjustment (Box/Bundle)</label>
                      <div class="btn-group btn-group-xs" style="display:block; margin-bottom:6px;">
                        <button type="button" class="btn btn-success edit-adjust-mode active" data-target="balance" data-mode="add">+</button>
                        <button type="button" class="btn btn-default edit-adjust-mode" data-target="balance" data-mode="subtract">-</button>
                      </div>
                      <input type="hidden" id="balance_adjustment_mode" value="add" />
                      <input type="text" class="form-control" id="balance_adjustment" name="balance_adjustment" value="0.00" autocomplete="off" />
                      <small class="text-muted">Select + to add stock or - to decrease stock.</small>
                    </div>
                  </div>
                  <div class="col-md-3">
                    <div class="form-group">
                      <label for="current_balance_pcs">Current Stock (PCS)</label>
                      <input type="text" class="form-control" id="current_balance_pcs" value="<?php echo isset($product_data['balance_pcs']) ? $product_data['balance_pcs'] : '0'; ?>" readonly style="background:#f4f4f4;" />
                    </div>
                  </div>
                  <div class="col-md-3">
                    <div class="form-group">
                      <label for="balance_pcs_adjustment">Adjustment (PCS)</label>
                      <div class="btn-group btn-group-xs" style="display:block; margin-bottom:6px;">
                        <button type="button" class="btn btn-success edit-adjust-mode active" data-target="pcs" data-mode="add">+</button>
                        <button type="button" class="btn btn-default edit-adjust-mode" data-target="pcs" data-mode="subtract">-</button>
                      </div>
                      <input type="hidden" id="balance_pcs_adjustment_mode" value="add" />
                      <input type="text" class="form-control" id="balance_pcs_adjustment" name="balance_pcs_adjustment" value="0.00" autocomplete="off" />
                      <small class="text-muted">Select + to add stock or - to decrease stock.</small>
                    </div>
                  </div>
                </div>

                <div class="form-group">
                  <label for="cost_price">Cost of Goods</label>
                  <input type="text" class="form-control" id="cost_price" name="cost_price" placeholder="Enter cost of goods" value="<?php echo $product_data['cost_price']; ?>" autocomplete="off" oninput="updateEditGrossMargin()" />
                </div>



                <div class="form-group">
                  <label for="units">Units</label>
                  <input type="text" class="form-control" id="units" name="units" placeholder="Enter units" value="<?php echo $product_data['units']; ?>" autocomplete="off" />
                </div>

                <div class="form-group">
                  <label for="amount_per_item_cog">Gross Margin Income</label>
                  <input type="text" class="form-control" id="amount_per_item_cog" name="amount_per_item_cog" placeholder="Enter gross margin income" value="<?php echo $product_data['amount_per_item_cog']; ?>" autocomplete="off" readonly style="background:#f4f4f4;" />
                </div>

                <div class="form-group">
                  <label for="description">Description</label>
                  <textarea type="text" class="form-control" id="description" name="description" placeholder="Enter 
                  description" autocomplete="off">
                    <?php echo $product_data['description']; ?>
                  </textarea>
                </div>

                <div class="form-group">
                  <label for="brands">Brands</label>
                  <?php $brand_data = json_decode($product_data['brand_id'], true); ?>
                  <?php if(!is_array($brand_data)) { $brand_data = array(); } ?>
                  <select class="form-control select_group" id="brands" name="brands[]" multiple="multiple">
                    <?php foreach ($brands as $k => $v): ?>
                      <option value="<?php echo $v['id'] ?>" <?php if(in_array($v['id'], $brand_data)) { echo 'selected="selected"'; } ?>><?php echo $v['name'] ?></option>
                    <?php endforeach ?>
                  </select>
                </div>

                <div class="form-group">
                  <label for="category">Category</label>
                  <?php $category_data = json_decode($product_data['category_id'], true); ?>
                  <?php if(!is_array($category_data)) { $category_data = array(); } ?>
                  <select class="form-control select_group" id="category" name="category[]" multiple="multiple">
                    <?php foreach ($category as $k => $v): ?>
                      <option value="<?php echo $v['id'] ?>" <?php if(in_array($v['id'], $category_data)) { echo 'selected="selected"'; } ?>><?php echo $v['name'] ?></option>
                    <?php endforeach ?>
                  </select>
                </div>

                <div class="form-group">
                  <label for="sku">SKU</label>
                  <input type="text" class="form-control" id="sku" name="sku" placeholder="Enter sku" value="<?php echo $product_data['sku']; ?>" autocomplete="off" />
                </div>

                <div class="form-group">
                  <label for="store">Availability</label>
                  <select class="form-control" id="availability" name="availability">
                    <option value="1" <?php if($product_data['availability'] == 1) { echo "selected='selected'"; } ?>>Yes</option>
                    <option value="2" <?php if($product_data['availability'] != 1) { echo "selected='selected'"; } ?>>No</option>
                  </select>
                </div>



              </div>
              <!-- /.box-body -->

              <div class="box-footer">
                <button type="submit" class="btn btn-primary">Save Changes</button>
                <a href="<?php echo base_url('products/') ?>" class="btn btn-warning">Back</a>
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

<script type="text/javascript">
  
  $(document).ready(function() {
    $(".select_group").select2();
    $("#description").wysihtml5();

    $("#mainProductNav").addClass('active');
    $("#manageProductNav").addClass('active');
    
    var btnCust = '<button type="button" class="btn btn-secondary" title="Add picture tags" ' + 
        'onclick="alert(\'Call your custom code here.\')">' +
        '<i class="glyphicon glyphicon-tag"></i>' +
        '</button>'; 
    $("#product_image").fileinput({
        overwriteInitial: true,
      maxFileSize: 2048,
        showClose: false,
        showCaption: false,
        browseLabel: '',
        removeLabel: '',
        browseIcon: '<i class="glyphicon glyphicon-folder-open"></i>',
        removeIcon: '<i class="glyphicon glyphicon-remove"></i>',
        removeTitle: 'Cancel or reset changes',
        elErrorContainer: '#kv-avatar-errors-1',
        msgErrorClass: 'alert alert-block alert-danger',
        // defaultPreviewContent: '<img src="/uploads/default_avatar_male.jpg" alt="Your Avatar">',
        layoutTemplates: {main2: '{preview} ' +  btnCust + ' {remove} {browse}'},
        allowedFileExtensions: ["jpg", "jpeg", "png", "gif", "webp"]
    });

    $(document).on('click', '.edit-adjust-mode', function() {
      setEditAdjustmentMode($(this).data('target'), $(this).data('mode'));
    });

    $('#productEditForm').on('submit', function() {
      applyEditAdjustmentMode('balance');
      applyEditAdjustmentMode('pcs');
    });

    updateEditGrossMargin();

  });

  function updateEditGrossMargin() {
    var selling = parseFloat($("#price").val()) || 0;
    var cost = parseFloat($("#cost_price").val()) || 0;
    $("#amount_per_item_cog").val((selling - cost).toFixed(2));
  }

  function setEditAdjustmentMode(target, mode) {
    var hiddenSelector = target === 'balance' ? '#balance_adjustment_mode' : '#balance_pcs_adjustment_mode';
    var buttonSelector = '.edit-adjust-mode[data-target="' + target + '"]';
    $(hiddenSelector).val(mode);
    $(buttonSelector).removeClass('btn-success btn-danger active').addClass('btn-default');
    $(buttonSelector + '[data-mode="' + mode + '"]').removeClass('btn-default').addClass(mode === 'add' ? 'btn-success' : 'btn-danger').addClass('active');
  }

  function applyEditAdjustmentMode(target) {
    var hiddenSelector = target === 'balance' ? '#balance_adjustment_mode' : '#balance_pcs_adjustment_mode';
    var inputSelector = target === 'balance' ? '#balance_adjustment' : '#balance_pcs_adjustment';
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

