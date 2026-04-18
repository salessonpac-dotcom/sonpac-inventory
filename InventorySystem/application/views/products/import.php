<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <h1>
      Import
      <small>Products</small>
    </h1>
    <ol class="breadcrumb">
      <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
      <li>Products</li>
      <li class="active">Import</li>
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
            <h3 class="box-title">Import Products from File</h3>
          </div>
          <!-- /.box-header -->
          <form role="form" action="<?php echo base_url('products/import_process') ?>" method="post" enctype="multipart/form-data">
              <div class="box-body">

                <?php echo validation_errors(); ?>

                <div class="form-group">
                  <label for="product_file">Upload File (CSV or Excel)</label>
                  <input type="file" class="form-control" id="product_file" name="product_file" accept=".csv,.xlsx,.xls" required/>
                  <small class="help-block">
                    Select a CSV or Excel file (.xlsx, .xls) with your supplier inventory products.
                    <br>
                    <a href="<?php echo base_url('assets/supplier_import_template.csv') ?>" target="_blank" class="btn btn-xs btn-info"><i class="fa fa-download"></i> Download 12-Column Template</a>
                  </small>
                </div>

                <div class="form-group">
                  <div class="alert alert-info">
                    <strong>ðŸ“‹ File Format Requirements (12 Columns - Matches Product Display Table):</strong>
                    <p style="margin: 10px 0;"><strong>Column Order (Must be in this exact order):</strong></p>
                    <table class="table table-bordered table-condensed" style="margin-bottom: 10px;">
                      <tr style="background-color: #f5f5f5;">
                        <th>#</th><th>Column Header</th><th>Example</th><th>Required?</th>
                      </tr>
                      <tr>
                        <td><strong>1</strong></td>
                        <td>Image URL</td>
                        <td>assets/images/product_image/logo.png</td>
                        <td>Optional</td>
                      </tr>
                      <tr>
                        <td><strong>2</strong></td>
                        <td>Supplier</td>
                        <td>Synergy Supply Co.</td>
                        <td>âœ“ Required</td>
                      </tr>
                      <tr>
                        <td><strong>3</strong></td>
                        <td>Brand</td>
                        <td>Aluminum Brand</td>
                        <td>Optional</td>
                      </tr>
                      <tr>
                        <td><strong>4</strong></td>
                        <td>Item Code</td>
                        <td>ALU-001</td>
                        <td>âœ“ Required</td>
                      </tr>
                      <tr>
                        <td><strong>5</strong></td>
                        <td>Description</td>
                        <td>Aluminum Foil Roll 25m</td>
                        <td>âœ“ Required</td>
                      </tr>
                      <tr>
                        <td><strong>6</strong></td>
                        <td>Balance</td>
                        <td>100</td>
                        <td>Optional</td>
                      </tr>
                      <tr>
                        <td><strong>7</strong></td>
                        <td>Cost of Goods</td>
                        <td>375.00</td>
                        <td>âœ“ Required</td>
                      </tr>
                      <tr>
                        <td><strong>8</strong></td>
                        <td>Selling Price</td>
                        <td>480.00</td>
                        <td>âœ“ Required</td>
                      </tr>
                      <tr>
                        <td><strong>9</strong></td>
                        <td>Actual Inventory</td>
                        <td>95</td>
                        <td>Optional</td>
                      </tr>
                      <tr>
                        <td><strong>10</strong></td>
                        <td>Qty Actual Inventory</td>
                        <td>95</td>
                        <td>Optional</td>
                      </tr>
                      <tr>
                        <td><strong>11</strong></td>
                        <td>Units</td>
                        <td>Box/Bundle</td>
                        <td>Optional</td>
                      </tr>
                      <tr>
                        <td><strong>12</strong></td>
                        <td>Amount per Item (COG)</td>
                        <td>3.75</td>
                        <td>Optional</td>
                      </tr>
                    </table>
                    <ul>
                      <li><strong>âš ï¸ Column Order is CRITICAL:</strong> Must be exactly: Image, Supplier, Brand, Item Code, Description, Balance, Cost of Goods, Selling Price, Actual Inventory, Qty Actual, Units, Amount/Item (COG)</li>
                      <li><strong>Required Fields:</strong> Supplier (Col 2), Item Code (Col 4), Description (Col 5), Cost of Goods (Col 7), Selling Price (Col 8)</li>
                      <li><strong>Item Code (Column 4)</strong> must be <strong>UNIQUE</strong> across all rows - duplicates will be skipped</li>
                      <li><strong>Numeric fields</strong> (Balance, Costs, Prices, Quantities) should use formats like: 100, 100.50, 100,00</li>
                      <li><strong>Image URL (Column 1)</strong> can be left blank if you don't have images; products will display with default image</li>
                      <li><strong>Brand column</strong> will be matched to existing brands or auto-created if needed</li>
                      <li><strong>Supported file formats:</strong> CSV (.csv), Excel (.xlsx, .xls)</li>
                      <li><strong>Backward Compatibility:</strong> System accepts 11-column format (without Image) for legacy imports</li>
                    </ul>
                  </div>
                </div>

              </div>
              <!-- /.box-body -->

              <div class="box-footer">
                <button type="submit" class="btn btn-primary">Import Products</button>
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
    $("#mainProductNav").addClass('active');
    $("#importProductNav").addClass('active');
  });
</script>

