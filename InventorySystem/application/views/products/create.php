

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
            <h3 class="box-title">Add Product</h3>
          </div>
          <!-- /.box-header -->
          <form role="form" action="<?php echo base_url('products/create') ?>" method="post" enctype="multipart/form-data">
              <div class="box-body">

                <?php echo validation_errors(); ?>

                <div class="form-group">

                  <label for="product_image">Image</label>
                  <div class="kv-avatar">
                      <div class="file-loading">
                          <input id="product_image" name="product_image" type="file">
                      </div>
                  </div>
                </div>

                <div class="form-group">
                  <label for="product_name">Product name</label>
                  <input type="text" class="form-control" id="product_name" name="product_name" placeholder="Enter product name" autocomplete="off"/>
                  <div id="product_name_matches" style="display:none; margin-top:6px;"></div>
                </div>

                <div class="form-group">
                  <label for="price">Selling Price</label>
                  <input type="text" class="form-control" id="price" name="price" placeholder="Enter selling price" autocomplete="off" oninput="updateCreateGrossMargin()" />
                </div>

                <div class="form-group">
                  <label for="cost_price">Cost of Goods</label>
                  <input type="text" class="form-control" id="cost_price" name="cost_price" placeholder="Enter cost of goods" autocomplete="off" oninput="updateCreateGrossMargin()" />
                </div>

                <div class="row">
                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="balance">Balance (Box/Bundle)</label>
                      <input type="text" class="form-control" id="balance" name="balance" placeholder="Enter box or bundle balance" autocomplete="off" />
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="balance_pcs">Balance (PCS)</label>
                      <input type="text" class="form-control" id="balance_pcs" name="balance_pcs" placeholder="Enter balance in pcs" autocomplete="off" value="0" />
                    </div>
                  </div>
                </div>



                <div class="form-group">
                  <label for="units">Units</label>
                  <input type="text" class="form-control" id="units" name="units" placeholder="Enter units" autocomplete="off" />
                </div>

                <div class="form-group">
                  <label for="amount_per_item_cog">Gross Margin Income</label>
                  <input type="text" class="form-control" id="amount_per_item_cog" name="amount_per_item_cog" placeholder="Gross margin income" autocomplete="off" readonly style="background:#f4f4f4;" />
                </div>

                <div class="form-group">
                  <label for="description">Description</label>
                  <textarea type="text" class="form-control" id="description" name="description" placeholder="Enter 
                  description" autocomplete="off">
                  </textarea>
                </div>

                <div class="form-group">
                  <label for="brands">Brands</label>
                  <select class="form-control select_group" id="brands" name="brands[]" multiple="multiple">
                    <?php foreach ($brands as $k => $v): ?>
                      <option value="<?php echo $v['id'] ?>"><?php echo $v['name'] ?></option>
                    <?php endforeach ?>
                  </select>
                </div>

                <div class="form-group">
                  <label for="category">Category</label>
                  <select class="form-control select_group" id="category" name="category[]" multiple="multiple">
                    <?php foreach ($category as $k => $v): ?>
                      <option value="<?php echo $v['id'] ?>"><?php echo $v['name'] ?></option>
                    <?php endforeach ?>
                  </select>
                </div>

                <div class="form-group">
                  <label for="sku">SKU</label>
                  <input type="text" class="form-control" id="sku" name="sku" placeholder="Enter sku" autocomplete="off" />
                </div>

                <div class="form-group">
                  <label for="store">Availability</label>
                  <select class="form-control" id="availability" name="availability">
                    <option value="1">Yes</option>
                    <option value="2">No</option>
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
  function updateCreateGrossMargin() {
    var selling = parseFloat($("#price").val()) || 0;
    var cost = parseFloat($("#cost_price").val()) || 0;
    $("#amount_per_item_cog").val((selling - cost).toFixed(2));
  }

  function escapeHtml(value) {
    return $('<div/>').text(value || '').html();
  }

  function renderNameMatches(matches, typedValue) {
    var $box = $("#product_name_matches");
    if (!matches || !matches.length) {
      $box.hide().empty();
      return;
    }

    var typedLower = (typedValue || '').trim().toLowerCase();
    var html = '<div class="alert alert-warning" style="padding:8px 10px; margin-bottom:0;">';
    html += '<strong>Existing products with similar name:</strong>';
    html += '<ul style="margin:6px 0 0 16px; padding:0;">';

    for (var i = 0; i < matches.length; i++) {
      var p = matches[i];
      var productName = (p.name || '').trim();
      var sku = p.sku ? ' | SKU: ' + escapeHtml(p.sku) : '';
      var qty = (typeof p.qty !== 'undefined' && p.qty !== null) ? ' | Qty: ' + escapeHtml(String(p.qty)) : '';
      var isExact = typedLower !== '' && productName.toLowerCase() === typedLower;
      var itemStyle = isExact ? 'font-weight:bold;color:#a94442;' : '';
      html += '<li style="margin-bottom:4px;' + itemStyle + '">';
      html += '<a href="<?php echo base_url('products/update/'); ?>' + encodeURIComponent(p.id) + '" target="_blank" style="text-decoration:underline;' + itemStyle + '">';
      html += escapeHtml(productName) + sku + qty + (isExact ? ' (exact match)' : '') + ' <span style="font-size:11px;">[Open]</span>';
      html += '</a>';
      html += '</li>';
    }

    html += '</ul></div>';
    $box.html(html).show();
  }

  $(document).ready(function() {
    $(".select_group").select2();
    $("#description").wysihtml5();

    $("#mainProductNav").addClass('active');
    $("#addProductNav").addClass('active');
    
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

    var duplicateCheckTimer = null;
    var duplicateCheckXhr = null;

    $("#product_name").on("input", function() {
      var typed = $(this).val();

      if (duplicateCheckTimer) {
        clearTimeout(duplicateCheckTimer);
      }

      if (!typed || typed.trim().length < 2) {
        $("#product_name_matches").hide().empty();
        return;
      }

      duplicateCheckTimer = setTimeout(function() {
        if (duplicateCheckXhr && duplicateCheckXhr.readyState !== 4) {
          duplicateCheckXhr.abort();
        }

        duplicateCheckXhr = $.ajax({
          url: "<?php echo base_url('products/findSimilarProducts'); ?>",
          type: "GET",
          dataType: "json",
          data: { q: typed }
        }).done(function(response) {
          if (response && response.success) {
            renderNameMatches(response.data || [], typed);
          } else {
            $("#product_name_matches").hide().empty();
          }
        }).fail(function() {
          $("#product_name_matches").hide().empty();
        });
      }, 250);
    });

  });
</script>

