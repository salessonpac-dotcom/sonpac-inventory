<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Products extends Admin_Controller 
{
	public function __construct()
	{
		parent::__construct();

		$this->not_logged_in();

		$this->data['page_title'] = 'Products';

		$this->load->model('model_products');
		$this->load->model('model_brands');
		$this->load->model('model_category');
		$this->load->model('model_stores');
		$this->load->model('model_attributes');
	}

    /* 
    * It only redirects to the manage product page
    */
	public function index()
	{
        if(!in_array('viewProduct', $this->permission)) {
            redirect('dashboard', 'refresh');
        }

        // Ensure database schema is up to date
        $this->ensureImportSchema();

		$this->render_template('products/index', $this->data);	
	}

    public function inventory()
    {
        if(!in_array('viewProduct', $this->permission)) {
            redirect('dashboard', 'refresh');
        }

        $this->ensureImportSchema();

        $inventory_rows = $this->getPreparedInventoryRows();
        $total_balance = 0;
        $total_actual_inventory = 0;
        $total_stock_value = 0;

        foreach ($inventory_rows as $row) {
            $total_balance += $row['balance_numeric'];
            $total_actual_inventory += $row['actual_inventory_numeric'];
            $total_stock_value += $row['inventory_value'];
        }

        $this->data['page_title'] = 'Inventory';
        $this->data['company_currency'] = $this->company_currency();
        $this->data['inventory_rows'] = $inventory_rows;
        $this->data['inventory_summary'] = array(
            'total_products' => count($inventory_rows),
            'total_balance' => $total_balance,
            'total_actual_inventory' => $total_actual_inventory,
            'total_stock_value' => $total_stock_value,
        );

        $this->render_template('products/inventory', $this->data);
    }

    public function updateInventory()
    {
        if(!in_array('updateProduct', $this->permission)) {
            redirect('dashboard', 'refresh');
        }

        $this->ensureImportSchema();

        $product_id = (int) $this->input->post('product_id');
        if(!$product_id) {
            $this->session->set_flashdata('product_error', 'Invalid product selected for inventory update.');
            redirect('products/inventory', 'refresh');
        }

        $product_data = $this->model_products->getProductData($product_id);
        if(empty($product_data)) {
            $this->session->set_flashdata('product_error', 'Product not found.');
            redirect('products/inventory', 'refresh');
        }

        $is_admin_user = !empty($this->data['is_admin_user']);

        $current_balance = $this->inventoryNumberToFloat(isset($product_data['balance']) ? $product_data['balance'] : 0);
        $current_balance_pcs = $this->inventoryNumberToFloat(isset($product_data['balance_pcs']) ? $product_data['balance_pcs'] : 0);
        $balance_adjustment = $this->inventoryNumberToFloat($this->input->post('balance_adjustment'));
        $balance_pcs_adjustment = $this->inventoryNumberToFloat($this->input->post('balance_pcs_adjustment'));
        $new_balance_value = max(0, $current_balance + $balance_adjustment);
        $new_balance_pcs_value = max(0, $current_balance_pcs + $balance_pcs_adjustment);
        $balance = number_format($new_balance_value, 2, '.', '');
        $balance_pcs = number_format($new_balance_pcs_value, 2, '.', '');
        $actual_inventory = isset($product_data['actual_inventory']) ? $this->normalizeInventoryNumber($product_data['actual_inventory']) : '0.00';
        $qty_actual_inventory = isset($product_data['qty_actual_inventory']) ? $this->normalizeInventoryNumber($product_data['qty_actual_inventory']) : '0.00';
        $qty_actual_inventory_pcs = isset($product_data['qty_actual_inventory_pcs']) ? $this->normalizeInventoryNumber($product_data['qty_actual_inventory_pcs']) : '0.00';
        $cost_price = $this->normalizeInventoryNumber($this->input->post('cost_price'));
        $price = $this->normalizeInventoryNumber($this->input->post('price'));
        $units = trim($this->input->post('units'));
        $availability = ((int) $this->input->post('availability') === 1) ? 1 : 2;
        $amount_per_item_cog = number_format(((float) $price) - ((float) $cost_price), 2, '.', '');

        $update_data = array(
            'balance' => $balance,
            'balance_pcs' => $balance_pcs,
            'qty' => $balance,
            'actual_inventory' => $actual_inventory,
            'qty_actual_inventory' => $qty_actual_inventory,
            'qty_actual_inventory_pcs' => $qty_actual_inventory_pcs,
            'cost_price' => $cost_price,
            'price' => $price,
            'amount_per_item_cog' => $amount_per_item_cog,
            'units' => $units,
            'availability' => $availability,
        );

        if($is_admin_user) {
            $product_name = trim($this->input->post('product_name'));
            $sku = trim($this->input->post('sku'));
            $description = trim($this->input->post('description'));

            if($product_name === '') {
                $this->session->set_flashdata('product_error', 'Product name is required.');
                redirect('products/inventory', 'refresh');
            }

            if($sku === '') {
                $this->session->set_flashdata('product_error', 'SKU is required.');
                redirect('products/inventory', 'refresh');
            }

            $existing_product = $this->model_products->getProductBySku($sku);
            if($existing_product && (int) $existing_product['id'] !== $product_id) {
                $this->session->set_flashdata('product_error', 'SKU already exists for another product.');
                redirect('products/inventory', 'refresh');
            }

            $update_data['name'] = $product_name;
            $update_data['sku'] = $sku;
            $update_data['description'] = $description;
        }

        if(!$this->hasDataChanges($product_data, $update_data, array('balance', 'balance_pcs', 'qty', 'actual_inventory', 'qty_actual_inventory', 'qty_actual_inventory_pcs', 'cost_price', 'price', 'amount_per_item_cog', 'availability'))) {
            redirect('products/inventory', 'refresh');
        }

        $update = $this->model_products->update($update_data, $product_id);
        if($update) {
            $this->session->set_flashdata('product_success', 'Inventory changes were saved successfully.');
        }
        else {
            $this->session->set_flashdata('product_error', 'Unable to save the inventory changes right now.');
        }

        redirect('products/inventory', 'refresh');
    }

    public function exportInventoryCsv()
    {
        if(!in_array('viewProduct', $this->permission)) {
            redirect('dashboard', 'refresh');
        }

        $inventory_rows = $this->getPreparedInventoryRows();
        $filename = 'inventory-report-' . date('Ymd-His') . '.csv';

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=' . $filename);

        $output = fopen('php://output', 'w');
        fputcsv($output, array('Supplier', 'Product Name', 'SKU', 'Brand', 'Description', 'Balance', 'Balance (PCS)', 'Actual Inventory', 'Qty Actual Inventory', 'Qty Actual Inventory (PCS)', 'Units', 'Cost of Goods', 'Selling Price', 'Amount/Item (COG)', 'Inventory Value', 'Availability'));

        foreach ($inventory_rows as $row) {
            fputcsv($output, array(
                $row['supplier_name'],
                $row['product_name'],
                $row['sku'],
                $row['brand_name'],
                $row['description'],
                $row['balance'],
                $row['balance_pcs'],
                $row['actual_inventory'],
                $row['qty_actual_inventory'],
                $row['qty_actual_inventory_pcs'],
                $row['units'],
                $row['cost_price'],
                $row['selling_price'],
                $row['amount_per_item_cog'],
                $row['inventory_value_formatted'],
                $row['availability_label'],
            ));
        }

        fclose($output);
        exit;
    }

    public function exportInventoryXlsx()
    {
        if(!in_array('viewProduct', $this->permission)) {
            redirect('dashboard', 'refresh');
        }

        if(!class_exists('ZipArchive')) {
            $this->session->set_flashdata('product_error', 'XLSX export is not available because ZipArchive is missing on the server.');
            redirect('products/inventory', 'refresh');
        }

        $inventory_rows = $this->getPreparedInventoryRows();
        $sheet_rows = array();
        $sheet_rows[] = array('Supplier', 'Product Name', 'SKU', 'Brand', 'Description', 'Balance', 'Balance (PCS)', 'Actual Inventory', 'Qty Actual Inventory', 'Qty Actual Inventory (PCS)', 'Units', 'Cost of Goods', 'Selling Price', 'Amount/Item (COG)', 'Inventory Value', 'Availability');

        foreach ($inventory_rows as $row) {
            $sheet_rows[] = array(
                $row['supplier_name'],
                $row['product_name'],
                $row['sku'],
                $row['brand_name'],
                $row['description'],
                $row['balance_numeric'],
                $row['balance_pcs_numeric'],
                $row['actual_inventory_numeric'],
                $row['qty_actual_inventory_numeric'],
                $row['qty_actual_inventory_pcs_numeric'],
                $row['units'],
                $row['cost_price_numeric'],
                $row['selling_price_numeric'],
                $row['amount_per_item_cog_numeric'],
                $row['inventory_value'],
                $row['availability_label'],
            );
        }

        $temp_file = tempnam(sys_get_temp_dir(), 'inventory_xlsx_');
        $zip = new ZipArchive();
        if($zip->open($temp_file, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== TRUE) {
            $this->session->set_flashdata('product_error', 'Unable to generate XLSX export file.');
            redirect('products/inventory', 'refresh');
        }

        $zip->addFromString('[Content_Types].xml', $this->buildInventoryXlsxContentTypesXml());
        $zip->addFromString('_rels/.rels', $this->buildInventoryXlsxRootRelsXml());
        $zip->addFromString('docProps/app.xml', $this->buildInventoryXlsxAppXml());
        $zip->addFromString('docProps/core.xml', $this->buildInventoryXlsxCoreXml());
        $zip->addFromString('xl/workbook.xml', $this->buildInventoryXlsxWorkbookXml());
        $zip->addFromString('xl/_rels/workbook.xml.rels', $this->buildInventoryXlsxWorkbookRelsXml());
        $zip->addFromString('xl/styles.xml', $this->buildInventoryXlsxStylesXml());
        $zip->addFromString('xl/worksheets/sheet1.xml', $this->buildInventoryXlsxSheetXml($sheet_rows));
        $zip->close();

        $filename = 'inventory-report-' . date('Ymd-His') . '.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename=' . $filename);
        header('Content-Length: ' . filesize($temp_file));
        readfile($temp_file);
        @unlink($temp_file);
        exit;
    }

    /*
    * It Fetches the products data from the product table 
    * this function is called from the datatable ajax function
    */
	public function fetchProductData()
	{
		$result = array('data' => array());

		$data = $this->model_products->getProductData();

		foreach ($data as $key => $value) {
            
            // Get brand name
            $brand_name = 'N/A';
            if (!empty($value['brand_id'])) {
                $brand_ids = json_decode($value['brand_id'], true);
                if (is_array($brand_ids) && !empty($brand_ids[0])) {
                    $brand_data = $this->model_brands->getBrandData($brand_ids[0]);
                    $brand_name = isset($brand_data['name']) ? $brand_data['name'] : 'N/A';
                }
            }
            
			// button
            $buttons = '';
            if(in_array('updateProduct', $this->permission)) {
    			$buttons .= '<a href="'.base_url('products/update/'.$value['id']).'" class="btn btn-default"><i class="fa fa-pencil"></i></a>';
            }

            if(in_array('deleteProduct', $this->permission)) { 
    			$buttons .= ' <button type="button" class="btn btn-default" onclick="removeFunc('.$value['id'].')" data-toggle="modal" data-target="#removeModal"><i class="fa fa-trash"></i></button>';
            }
			

			$img = '<img src="'.base_url($value['image']).'" alt="'.$value['name'].'" class="img-circle" width="50" height="50" />';

            // Get all inventory fields with defaults if not set
            $balance = isset($value['balance']) ? $value['balance'] : '0';
            $balance_pcs = isset($value['balance_pcs']) ? $value['balance_pcs'] : '0';
            $cost_of_goods_val = (float)(isset($value['cost_price']) ? $value['cost_price'] : 0);
            $selling_price_val = (float)(isset($value['price']) ? $value['price'] : 0);
            $cost_of_goods = number_format($cost_of_goods_val, 2);
            $selling_price = number_format($selling_price_val, 2);
            $gross_margin_income = number_format($selling_price_val - $cost_of_goods_val, 2);
            $units = isset($value['units']) ? $value['units'] : '';
			$display_unit = !empty($units) ? $units : 'unit';
			$balance_display = $this->formatInventoryQuantityDisplay($balance, $display_unit, $balance_pcs);

			$result['data'][$key] = array(
				$img,
                htmlspecialchars($value['name'], ENT_QUOTES, 'UTF-8'),
				$value['sku'],
				$brand_name,
				$value['description'],
                $balance_display,
				$cost_of_goods,
				$selling_price,
				$units,
				$gross_margin_income,
				$buttons
			);
		} // /foreach

		echo json_encode($result);
	}	

    /*
    * If the validation is not valid, then it redirects to the create page.
    * If the validation for each input field is valid then it inserts the data into the database 
    * and it stores the operation message into the session flashdata and display on the manage product page
    */
	public function create()
	{
		if(!in_array('createProduct', $this->permission)) {
            redirect('dashboard', 'refresh');
        }

        $this->ensureImportSchema();

		$this->form_validation->set_rules('product_name', 'Product name', 'trim|required');
		$this->form_validation->set_rules('sku', 'SKU', 'trim|required');
		$this->form_validation->set_rules('cost_price', 'Cost of Goods', 'trim|required');
		$this->form_validation->set_rules('price', 'Selling Price', 'trim|required');
		$this->form_validation->set_rules('balance', 'Balance', 'trim|required');
		$this->form_validation->set_rules('availability', 'Availability', 'trim|required');
		
	
        if ($this->form_validation->run() == TRUE) {
            // true case
            $sku = trim($this->input->post('sku'));
            $existing_product = $this->model_products->getProductBySku($sku);
            if($existing_product) {
                $this->session->set_flashdata('product_error', 'SKU already exists for another product.');
                redirect('products/create', 'refresh');
            }


            	$upload_image = '';
            	if(isset($_FILES['product_image']) && !empty($_FILES['product_image']['name'])) {
                		$upload_result = $this->upload_image();
                		if(!$upload_result['success']) {
                    			$this->session->set_flashdata('product_error', $upload_result['message']);
                			redirect('products/create', 'refresh');
                		}
                		$upload_image = $upload_result['path'];
            	}

            $default_store_id = $this->getDefaultProductStoreId();
            if($default_store_id === null) {
                $this->session->set_flashdata('product_error', 'Unable to assign a default store for the product.');
                redirect('products/create', 'refresh');
            }

            $balance_post = $this->input->post('balance');
            $balance_pcs_post = $this->input->post('balance_pcs');
            	$price_value = (float) $this->cleanNumeric($this->input->post('price'));
            	$cost_price_value = (float) $this->cleanNumeric($this->input->post('cost_price'));
        	$data = array(
        		'name' => $this->input->post('product_name'),
            'sku' => $sku,
        		'price' => $this->input->post('price'),
				'cost_price' => $this->input->post('cost_price'),
				'balance' => $balance_post !== false ? $balance_post : '0',
                'balance_pcs' => $balance_pcs_post !== false ? $balance_pcs_post : '0',
				'qty' => $balance_post !== false ? $balance_post : '0',
				'units' => $this->input->post('units'),
                'amount_per_item_cog' => number_format($price_value - $cost_price_value, 2, '.', ''),
				'image' => $upload_image,
				'description' => $this->input->post('description'),
                'attribute_value_id' => json_encode(array()),
				'brand_id' => json_encode($this->input->post('brands')),
				'category_id' => json_encode($this->input->post('category')),
                'store_id' => $default_store_id,
				'availability' => $this->input->post('availability'),
        	);

            $product_name = trim($this->input->post('product_name'));

        	$create = $this->model_products->create($data);
        	if($create == true) {
                $this->session->set_flashdata('product_success', 'Product "'.$product_name.'" was created successfully.');
				redirect('products/', 'refresh');
			}
			else {
                $this->session->set_flashdata('product_error', 'Unable to create the product right now.');
				redirect('products/create', 'refresh');
			}
        }
        else {
            // false case
			$this->data['brands'] = $this->model_brands->getActiveBrands();        	
			$this->data['category'] = $this->model_category->getActiveCategroy();        	

            $this->render_template('products/create', $this->data);
        }	
	}

    public function findSimilarProducts()
    {
        if(!in_array('createProduct', $this->permission)) {
            echo json_encode(array('success' => false, 'message' => 'Unauthorized', 'data' => array()));
            return;
        }

        $keyword = trim((string) $this->input->get('q', true));
        if(strlen($keyword) < 2) {
            echo json_encode(array('success' => true, 'data' => array()));
            return;
        }

        $matches = $this->model_products->searchProductsByName($keyword, 8);
        echo json_encode(array('success' => true, 'data' => $matches));
    }

    /*
    * This function is invoked from another function to upload the image into the assets folder
    * and returns the image path
    */
	public function upload_image()
    {
	    $relative_upload_path = 'assets/images/product_image/';
        $absolute_upload_path = FCPATH . str_replace(array('/', '\\'), DIRECTORY_SEPARATOR, $relative_upload_path);

        if(!is_dir($absolute_upload_path) && !mkdir($absolute_upload_path, 0755, true)) {
            return array(
                'success' => false,
                'message' => 'Product image folder is not writable.',
                'path' => null,
            );
        }

        $config['upload_path'] = $absolute_upload_path;
        $config['allowed_types'] = 'gif|jpg|jpeg|png|webp';
        $config['max_size'] = '2048';
        $config['encrypt_name'] = true;
        $config['remove_spaces'] = true;
        $config['file_ext_tolower'] = true;

        $this->load->library('upload');
        $this->upload->initialize($config, true);

        if (!$this->upload->do_upload('product_image')) {
            return array(
                'success' => false,
                'message' => trim(strip_tags($this->upload->display_errors('', ''))),
                'path' => null,
            );
        }

        $uploaded_file = $this->upload->data();
        return array(
            'success' => true,
            'message' => '',
            'path' => $relative_upload_path . $uploaded_file['file_name'],
        );
    }

    /*
    * If the validation is not valid, then it redirects to the edit product page 
    * If the validation is successfully then it updates the data into the database 
    * and it stores the operation message into the session flashdata and display on the manage product page
    */
	public function update($product_id)
	{      
        if(!in_array('updateProduct', $this->permission)) {
            redirect('dashboard', 'refresh');
        }

		$this->ensureImportSchema();

        if(!$product_id) {
            redirect('dashboard', 'refresh');
        }

        $this->form_validation->set_rules('product_name', 'Product name', 'trim|required');
        $this->form_validation->set_rules('sku', 'SKU', 'trim|required');
        $this->form_validation->set_rules('cost_price', 'Cost of Goods', 'trim|required');
        $this->form_validation->set_rules('price', 'Selling Price', 'trim|required');
        $this->form_validation->set_rules('balance', 'Balance', 'trim|required');
        $this->form_validation->set_rules('availability', 'Availability', 'trim|required');

        if ($this->form_validation->run() == TRUE) {
            // true case
            $current_product = $this->model_products->getProductData($product_id);

            $sku = trim($this->input->post('sku'));
            $existing_product = $this->model_products->getProductBySku($sku);
            if($existing_product && (int) $existing_product['id'] !== (int) $product_id) {
                $this->session->set_flashdata('product_error', 'SKU already exists for another product.');
                redirect('products/update/'.$product_id, 'refresh');
            }
            
            $current_balance_value = $this->inventoryNumberToFloat(isset($current_product['balance']) ? $current_product['balance'] : 0);
            $current_balance_pcs_value = $this->inventoryNumberToFloat(isset($current_product['balance_pcs']) ? $current_product['balance_pcs'] : 0);
            $balance_adjustment = $this->input->post('balance_adjustment');
            $balance_pcs_adjustment = $this->input->post('balance_pcs_adjustment');

            if($balance_adjustment !== null || $balance_pcs_adjustment !== null) {
                $balance_val = number_format(max(0, $current_balance_value + $this->inventoryNumberToFloat($balance_adjustment)), 2, '.', '');
                $balance_pcs_val = number_format(max(0, $current_balance_pcs_value + $this->inventoryNumberToFloat($balance_pcs_adjustment)), 2, '.', '');
            }
            else {
                $balance_val = $this->input->post('balance');
                $balance_pcs_val = $this->input->post('balance_pcs');
            }

            $price_value = (float) $this->cleanNumeric($this->input->post('price'));
            $cost_price_value = (float) $this->cleanNumeric($this->input->post('cost_price'));
            $data = array(
                'name' => $this->input->post('product_name'),
                'sku' => $sku,
                'price' => $this->input->post('price'),
                'cost_price' => $this->input->post('cost_price'),
                'balance' => $balance_val !== false ? $balance_val : '0',
                'balance_pcs' => $balance_pcs_val !== false ? $balance_pcs_val : '0',
                'qty' => $balance_val !== false ? $balance_val : '0',
                'units' => $this->input->post('units'),
                'amount_per_item_cog' => number_format($price_value - $cost_price_value, 2, '.', ''),
                'description' => $this->input->post('description'),
                'brand_id' => json_encode($this->input->post('brands')),
                'category_id' => json_encode($this->input->post('category')),
                'availability' => $this->input->post('availability'),
            );

            $product_name = trim($this->input->post('product_name'));

            
	        $old_image_path = !empty($current_product['image']) ? $current_product['image'] : '';
            if(isset($_FILES['product_image']) && !empty($_FILES['product_image']['name']) && $_FILES['product_image']['size'] > 0) {
                $upload_image = $this->upload_image();
                if(!$upload_image['success']) {
                    $this->session->set_flashdata('product_error', $upload_image['message']);
                    redirect('products/update/'.$product_id, 'refresh');
                }
                $data['image'] = $upload_image['path'];
            }

            if(!$this->hasDataChanges($current_product, $data, array('price', 'cost_price', 'balance', 'balance_pcs', 'qty', 'amount_per_item_cog', 'availability'))) {
                redirect('products/update/'.$product_id, 'refresh');
            }

            $update = $this->model_products->update($data, $product_id);
            if($update == true) {
	            if(isset($data['image']) && !empty($data['image']) && $old_image_path !== '' && $old_image_path !== $data['image']) {
	            	$this->delete_product_image($old_image_path);
	            }
                $this->session->set_flashdata('product_success', 'Product "'.$product_name.'" was updated successfully.');
                redirect('products/', 'refresh');
            }
            else {
                $this->session->set_flashdata('product_error', 'Unable to update the product right now.');
                redirect('products/update/'.$product_id, 'refresh');
            }
        }
        else {
            // false case
            $this->data['brands'] = $this->model_brands->getActiveBrands();         
            $this->data['category'] = $this->model_category->getActiveCategroy();           

            $product_data = $this->model_products->getProductData($product_id);
            $this->data['product_data'] = $product_data;
            $this->render_template('products/edit', $this->data); 
        }   
	}

    /*
    * It removes the data from the database
    * and it returns the response into the json format
    */
	public function remove()
	{
        if(!in_array('deleteProduct', $this->permission)) {
            redirect('dashboard', 'refresh');
        }
        
        $product_id = $this->input->post('product_id');

        $response = array();
        if($product_id) {
            $product_data = $this->model_products->getProductData($product_id);
            $delete = $this->model_products->remove($product_id);
            if($delete == true) {
                $response['success'] = true;
                $product_name = !empty($product_data['name']) ? $product_data['name'] : 'The product';
                $response['messages'] = $product_name . ' was removed successfully.'; 
            }
            else {
                $response['success'] = false;
                $response['messages'] = "Unable to remove the product right now.";
            }
        }
        else {
            $response['success'] = false;
            $response['messages'] = "Invalid product selected. Refresh the page and try again.";
        }

        echo json_encode($response);
	}

    /*
    * Display the import products page
    */
    public function import()
    {
        if(!in_array('createProduct', $this->permission)) {
            redirect('dashboard', 'refresh');
        }

        $this->render_template('products/import', $this->data);
    }

    /*
    * Process the uploaded file (CSV or Excel) and import products
    */
    public function import_process()
    {
        if(!in_array('createProduct', $this->permission)) {
            redirect('dashboard', 'refresh');
        }

        // Ensure database schema has all required fields
        $this->ensureImportSchema();

        // Check if file was uploaded
        if (!isset($_FILES['product_file']) || $_FILES['product_file']['error'] != UPLOAD_ERR_OK) {
            $this->session->set_flashdata('product_error', 'Please select a valid file to upload');
            redirect('products/import', 'refresh');
        }

        $file = $_FILES['product_file']['tmp_name'];
        $file_type = strtolower(pathinfo($_FILES['product_file']['name'], PATHINFO_EXTENSION));

        // Validate file type
        $allowed_types = array('csv', 'xlsx', 'xls');
        if (!in_array($file_type, $allowed_types)) {
            $this->session->set_flashdata('product_error', 'Only CSV (.csv) and Excel (.xlsx, .xls) files are allowed');
            redirect('products/import', 'refresh');
        }

        // Get data based on file type
        if ($file_type == 'csv') {
            $data_rows = $this->process_csv_file($file);
        } else {
            $data_rows = $this->process_excel_file($file, $file_type);
        }

        if (is_array($data_rows) && isset($data_rows['error'])) {
            $this->session->set_flashdata('product_error', $data_rows['error']);
            redirect('products/import', 'refresh');
        }

        // Process imported data - supplier will be extracted from CSV file
        $this->process_imported_products_new($data_rows);

        redirect('products/', 'refresh');
    }

    /*
    * Process CSV file and extract data rows
    */
    private function process_csv_file($file)
    {
        $handle = fopen($file, 'r');
        if ($handle === false) {
            return array('error' => 'Unable to read the uploaded file');
        }

        $data_rows = array();

        // Skip header row
        fgetcsv($handle);

        while (($data = fgetcsv($handle)) !== false) {
            // Handle CSV files that may have more columns due to quoted fields
            // Take only the first 11 columns as expected
            $clean_data = array_slice($data, 0, 11);
            $data_rows[] = $clean_data;
        }

        fclose($handle);
        return $data_rows;
    }

    /*
    * Process Excel file and extract data rows
    */
    private function process_excel_file($file, $file_type)
    {
        $data_rows = array();

        // For .xlsx files (modern Excel format - ZIP based)
        if ($file_type == 'xlsx') {
            $zip = new ZipArchive();
            if ($zip->open($file) !== TRUE) {
                return array('error' => 'Unable to open the Excel file. Make sure it is a valid .xlsx file.');
            }

            try {
                // Read workbook.xml
                $workbook_xml = $zip->getFromName('xl/workbook.xml');
                if (!$workbook_xml) {
                    $zip->close();
                    return array('error' => 'Corrupted Excel file: missing workbook.xml');
                }

                $workbook = simplexml_load_string($workbook_xml);
                if (!$workbook || !isset($workbook->sheets->sheet[0])) {
                    $zip->close();
                    return array('error' => 'No sheets found in workbook');
                }

                // Get first sheet ID
                $sheet_id = (string) $workbook->sheets->sheet[0]['r:id'];

                // Read relationships to find sheet file
                $rels_xml = $zip->getFromName('xl/_rels/workbook.xml.rels');
                $rels = simplexml_load_string($rels_xml);

                $sheet_file = null;
                foreach ($rels->Relationship as $rel) {
                    if ((string) $rel['Id'] == $sheet_id) {
                        $sheet_file = 'xl/' . (string) $rel['Target'];
                        break;
                    }
                }

                if (!$sheet_file) {
                    $zip->close();
                    return array('error' => 'Could not locate sheet data file');
                }

                // Read sheet XML
                $sheet_xml = $zip->getFromName($sheet_file);
                if (!$sheet_xml) {
                    $zip->close();
                    return array('error' => 'Could not read sheet data');
                }

                $sheet = simplexml_load_string($sheet_xml);
                if (!$sheet || !isset($sheet->sheetData)) {
                    $zip->close();
                    return array('error' => 'Invalid sheet format');
                }

                // Load shared strings for string references
                $shared_strings = null;
                try {
                    $strings_xml = $zip->getFromName('xl/sharedStrings.xml');
                    if ($strings_xml) {
                        $shared_strings = simplexml_load_string($strings_xml);
                    }
                } catch (Exception $e) {
                    // No shared strings is okay
                }

                // Process rows
                $row_count = 0;
                foreach ($sheet->sheetData->row as $row) {
                    $row_count++;

                    // Skip header row
                    if ($row_count == 1) {
                        continue;
                    }

                    $row_data = array();
                    $col_count = 0;

                    // Iterate through cells
                    if (isset($row->c)) {
                        foreach ($row->c as $cell) {
                            $cell_value = '';

                            // Get cell reference and column index
                            $cell_ref = (string) $cell['r'];
                            $col_letter = preg_replace('/\d+/', '', $cell_ref);
                            $col_index = $this->excelColumnToIndex($col_letter);

                            // Extract cell value
                            if (isset($cell->v)) {
                                $value = (string) $cell->v;

                                // Check if it's a string reference (sharedStrings)
                                if (isset($cell['t']) && $cell['t'] == 's') {
                                    if ($shared_strings && isset($shared_strings->si[$value]->richText)) {
                                        // Handle rich text
                                        foreach ($shared_strings->si[$value]->richText->r as $r) {
                                            $cell_value .= (string) $r->t;
                                        }
                                    } elseif ($shared_strings && isset($shared_strings->si[$value]->t)) {
                                        $cell_value = (string) $shared_strings->si[$value]->t;
                                    } else {
                                        $cell_value = $value;
                                    }
                                } else {
                                    // It's a direct value (number, date, formula result)
                                    $cell_value = $value;
                                }
                            }

                            // Add value at correct column position
                            $row_data[$col_index] = $cell_value;
                        }
                    }

                    // Format row data into sequential array with 5 columns
                    if (!empty($row_data)) {
                        ksort($row_data);
                        $formatted_row = array();
                        for ($i = 0; $i < 5; $i++) {
                            $formatted_row[$i] = isset($row_data[$i]) ? trim($row_data[$i]) : '';
                        }

                        // Only add if row has some data
                        if (implode('', $formatted_row) !== '') {
                            $data_rows[] = $formatted_row;
                        }
                    }
                }

                $zip->close();

            } catch (Exception $e) {
                $zip->close();
                return array('error' => 'Error parsing Excel file: ' . $e->getMessage());
            }
        }
        // For .xls files
        else if ($file_type == 'xls') {
            return array('error' => 'Legacy .xls format is not supported. Please convert to .xlsx format.');
        }

        if (empty($data_rows)) {
            return array('error' => 'No data rows found in the uploaded file. Make sure the file has data in columns A-E starting from row 2 (with row 1 as headers).');
        }

        return $data_rows;
    }

    /*
    * Convert Excel column letter to numeric index (A=0, B=1, etc.)
    */
    private function excelColumnToIndex($column)
    {
        $column = strtoupper($column);
        $index = 0;
        for ($i = 0; $i < strlen($column); $i++) {
            $index = $index * 26 + (ord($column[$i]) - ord('A') + 1);
        }
        return $index - 1;
    }

    /*
    * Process imported product rows and insert into database
    */
    private function process_imported_products($data_rows, $store_id)
    {
        $row = 0;
        $success_count = 0;
        $error_count = 0;
        $errors = array();

        foreach ($data_rows as $data) {
            $row++;

            // Validate required fields
            if (empty($data[0]) || empty($data[1]) || empty($data[2]) || empty($data[3])) {
                $errors[] = "Row $row: Missing required fields (Name, SKU, Price, Quantity)";
                $error_count++;
                continue;
            }

            $product_data = array(
                'name' => trim($data[0]),
                'sku' => trim($data[1]),
                'price' => trim($data[2]),
                'qty' => trim($data[3]),
                'description' => isset($data[4]) ? trim($data[4]) : '',
                'image' => '', // No image for bulk import
                'attribute_value_id' => json_encode(array()), // Empty attributes
                'brand_id' => json_encode(array()), // Empty brands
                'category_id' => json_encode(array()), // Empty categories
                'store_id' => $store_id,
                'availability' => 1 // Default to active
            );

            // Validate data
            if (!is_numeric($product_data['price']) || $product_data['price'] < 0) {
                $errors[] = "Row $row: Invalid price format ('{$data[2]}' is not a valid number)";
                $error_count++;
                continue;
            }

            if (!is_numeric($product_data['qty']) || $product_data['qty'] < 0) {
                $errors[] = "Row $row: Invalid quantity format ('{$data[3]}' is not a valid number)";
                $error_count++;
                continue;
            }

            // Check for duplicate SKU
            $existing_product = $this->model_products->getProductBySku($product_data['sku']);
            if ($existing_product) {
                $errors[] = "Row $row: SKU '{$product_data['sku']}' already exists";
                $error_count++;
                continue;
            }

            // Insert product
            $create = $this->model_products->create($product_data);
            if ($create) {
                $success_count++;
            } else {
                $errors[] = "Row $row: Failed to save product '{$product_data['name']}'";
                $error_count++;
            }
        }

        // Set flash messages
        if ($success_count > 0) {
            $this->session->set_flashdata('product_success', "Successfully imported $success_count products.");
        }

        if ($error_count > 0) {
            $error_message = "Failed to import $error_count products. Errors: " . implode('; ', array_slice($errors, 0, 5));
            if (count($errors) > 5) {
                $error_message .= "... and " . (count($errors) - 5) . " more errors";
            }
            $this->session->set_flashdata('product_error', $error_message);
        }
    }

    /*
    * Process imported product rows with FIXED 11-column structure:
    * 1. Supplier, 2. Brand, 3. Item Code, 4. Description, 5. Balance,
    * 6. Cost of Goods, 7. Selling Price, 8. Actual Inventory, 9. Qty Actual Inventory,
    * 10. Units, 11. Amount Per Item (COG)
    */
    private function process_imported_products_new($data_rows)
    {
        if (empty($data_rows)) {
            $this->session->set_flashdata('product_error', 'No data rows found in file.');
            return;
        }

        // Column indices (0-based) - 12-column format with Image as first column
        $COL_IMAGE = 0;
        $COL_SUPPLIER = 1;
        $COL_BRAND = 2;
        $COL_ITEM_CODE = 3;
        $COL_DESCRIPTION = 4;
        $COL_BALANCE = 5;
        $COL_COST_OF_GOODS = 6;
        $COL_SELLING_PRICE = 7;
        $COL_ACTUAL_INVENTORY = 8;
        $COL_QTY_ACTUAL_INVENTORY = 9;
        $COL_UNITS = 10;
        $COL_AMOUNT_PER_ITEM_COG = 11;

        $row = 0;
        $success_count = 0;
        $error_count = 0;
        $errors = array();
        $used_skus = array();

        $this->writeImportLog("Import started with 12-column format (including Image). Supplier extracted from CSV file.\n");

        foreach ($data_rows as $data) {
            $row++;

            // Ensure we have enough columns (allow 11 for backward compatibility without image)
            if (count($data) < 11) {
                $errors[] = "Row $row: Expected minimum 11 columns, found " . count($data);
                $error_count++;
                $this->writeImportLog("Row $row: Insufficient columns (found " . count($data) . ", expected minimum 11)");
                continue;
            }

            // If only 11 columns, shift indices (no image column provided)
            if (count($data) == 11) {
                $image_url = '';
                $supplier_name = isset($data[0]) ? trim($data[0]) : '';
                $brand_name = isset($data[1]) ? trim($data[1]) : '';
                $item_code = isset($data[2]) ? trim($data[2]) : '';
                $description = isset($data[3]) ? trim($data[3]) : '';
                $balance = isset($data[4]) ? $this->cleanNumeric($data[4]) : '0';
                $cost_of_goods = isset($data[5]) ? $this->cleanNumeric($data[5]) : '0';
                $selling_price = isset($data[6]) ? $this->cleanNumeric($data[6]) : '0';
                $actual_inventory = isset($data[7]) ? $this->cleanNumeric($data[7]) : '0';
                $qty_actual_inventory = isset($data[8]) ? $this->cleanNumeric($data[8]) : '0';
                $units = isset($data[9]) ? trim($data[9]) : '';
                $amount_per_item_cog = isset($data[10]) ? $this->cleanNumeric($data[10]) : '0';
            } else {
                // 12 columns provided with image
                $image_url = isset($data[$COL_IMAGE]) ? trim($data[$COL_IMAGE]) : '';
                $supplier_name = isset($data[$COL_SUPPLIER]) ? trim($data[$COL_SUPPLIER]) : '';
                $brand_name = isset($data[$COL_BRAND]) ? trim($data[$COL_BRAND]) : '';
                $item_code = isset($data[$COL_ITEM_CODE]) ? trim($data[$COL_ITEM_CODE]) : '';
                $description = isset($data[$COL_DESCRIPTION]) ? trim($data[$COL_DESCRIPTION]) : '';
                $balance = isset($data[$COL_BALANCE]) ? $this->cleanNumeric($data[$COL_BALANCE]) : '0';
                $cost_of_goods = isset($data[$COL_COST_OF_GOODS]) ? $this->cleanNumeric($data[$COL_COST_OF_GOODS]) : '0';
                $selling_price = isset($data[$COL_SELLING_PRICE]) ? $this->cleanNumeric($data[$COL_SELLING_PRICE]) : '0';
                $actual_inventory = isset($data[$COL_ACTUAL_INVENTORY]) ? $this->cleanNumeric($data[$COL_ACTUAL_INVENTORY]) : '0';
                $qty_actual_inventory = isset($data[$COL_QTY_ACTUAL_INVENTORY]) ? $this->cleanNumeric($data[$COL_QTY_ACTUAL_INVENTORY]) : '0';
                $units = isset($data[$COL_UNITS]) ? trim($data[$COL_UNITS]) : '';
                $amount_per_item_cog = isset($data[$COL_AMOUNT_PER_ITEM_COG]) ? $this->cleanNumeric($data[$COL_AMOUNT_PER_ITEM_COG]) : '0';
            }

            // If only 11 columns, shift indices (no image column provided)
            if (count($data) == 11) {
                $image_url = '';
                $supplier_name = isset($data[0]) ? trim($data[0]) : '';
                $brand_name = isset($data[1]) ? trim($data[1]) : '';
                $item_code = isset($data[2]) ? trim($data[2]) : '';
                $description = isset($data[3]) ? trim($data[3]) : '';
                $balance = isset($data[4]) ? $this->cleanNumeric($data[4]) : '0';
                $cost_of_goods = isset($data[5]) ? $this->cleanNumeric($data[5]) : '0';
                $selling_price = isset($data[6]) ? $this->cleanNumeric($data[6]) : '0';
                $actual_inventory = isset($data[7]) ? $this->cleanNumeric($data[7]) : '0';
                $qty_actual_inventory = isset($data[8]) ? $this->cleanNumeric($data[8]) : '0';
                $units = isset($data[9]) ? trim($data[9]) : '';
                $amount_per_item_cog = isset($data[10]) ? $this->cleanNumeric($data[10]) : '0';
            } else {
                // 12 columns provided with image
                $image_url = isset($data[$COL_IMAGE]) ? trim($data[$COL_IMAGE]) : '';
                $supplier_name = isset($data[$COL_SUPPLIER]) ? trim($data[$COL_SUPPLIER]) : '';
                $brand_name = isset($data[$COL_BRAND]) ? trim($data[$COL_BRAND]) : '';
                $item_code = isset($data[$COL_ITEM_CODE]) ? trim($data[$COL_ITEM_CODE]) : '';
                $description = isset($data[$COL_DESCRIPTION]) ? trim($data[$COL_DESCRIPTION]) : '';
                $balance = isset($data[$COL_BALANCE]) ? $this->cleanNumeric($data[$COL_BALANCE]) : '0';
                $cost_of_goods = isset($data[$COL_COST_OF_GOODS]) ? $this->cleanNumeric($data[$COL_COST_OF_GOODS]) : '0';
                $selling_price = isset($data[$COL_SELLING_PRICE]) ? $this->cleanNumeric($data[$COL_SELLING_PRICE]) : '0';
                $actual_inventory = isset($data[$COL_ACTUAL_INVENTORY]) ? $this->cleanNumeric($data[$COL_ACTUAL_INVENTORY]) : '0';
                $qty_actual_inventory = isset($data[$COL_QTY_ACTUAL_INVENTORY]) ? $this->cleanNumeric($data[$COL_QTY_ACTUAL_INVENTORY]) : '0';
                $units = isset($data[$COL_UNITS]) ? trim($data[$COL_UNITS]) : '';
                $amount_per_item_cog = isset($data[$COL_AMOUNT_PER_ITEM_COG]) ? $this->cleanNumeric($data[$COL_AMOUNT_PER_ITEM_COG]) : '0';
            }

            $this->writeImportLog("Row $row: Supplier='$supplier_name', Brand='$brand_name', ItemCode='$item_code', Desc='$description', COG='$cost_of_goods', Price='$selling_price'");

            // Skip completely empty rows or header-like rows
            if (empty($supplier_name) && empty($brand_name) && empty($item_code) && empty($description)) {
                $this->writeImportLog("Row $row: SKIPPED - Empty row");
                continue;
            }

            // For rows with minimal data, try to use description as item code if item code is empty
            if (empty($item_code) && !empty($description)) {
                $item_code = $description;
                $this->writeImportLog("Row $row: Using description as item code: '$item_code'");
            }

            // Validation - Item Code and Description are required
            if (empty($item_code)) {
                $errors[] = "Row $row: Missing Item Code";
                $error_count++;
                $this->writeImportLog("Row $row: ERROR - Missing Item Code");
                continue;
            }

            if (empty($description)) {
                $errors[] = "Row $row: Missing Description";
                $error_count++;
                $this->writeImportLog("Row $row: ERROR - Missing Description");
                continue;
            }

            // If supplier is empty, set a default supplier
            if (empty($supplier_name)) {
                $supplier_name = 'Unknown Supplier';
                $this->writeImportLog("Row $row: Using default supplier: '$supplier_name'");
            }

            // Look up supplier in stores table (auto-create if not found)
            $store_id = $this->getStoreIdByName($supplier_name);
            if (empty($store_id)) {
                $errors[] = "Row $row: Failed to create/retrieve Supplier '$supplier_name'";
                $error_count++;
                $this->writeImportLog("Row $row: ERROR - Could not create supplier '$supplier_name'");
                continue;
            }

            // Validate numeric fields
            if (!empty($cost_of_goods) && !is_numeric($cost_of_goods)) {
                $errors[] = "Row $row: Invalid Cost of Goods format";
                $error_count++;
                continue;
            }

            if (!empty($selling_price) && !is_numeric($selling_price)) {
                $errors[] = "Row $row: Invalid Selling Price format";
                $error_count++;
                continue;
            }

            // Check for duplicate Item Code - allow updates for existing products
            if (in_array($item_code, $used_skus)) {
                $errors[] = "Row $row: Duplicate Item Code '$item_code' in this import";
                $error_count++;
                $this->writeImportLog("Row $row: ERROR - Duplicate Item Code in import");
                continue;
            }

            // Check if product already exists - for now, skip to avoid duplicates
            $existing_product = $this->model_products->getProductBySku($item_code);
            if ($existing_product) {
                $this->writeImportLog("Row $row: SKIPPED - Product with Item Code '$item_code' already exists");
                continue; // Skip existing products
            }

            $used_skus[] = $item_code;

            // Get or create brand ID
            $brand_id = json_encode(array());
            if (!empty($brand_name)) {
                $brand_data = $this->model_brands->getBrandByName($brand_name);
                if ($brand_data) {
                    $brand_id = json_encode(array($brand_data['id']));
                } else {
                    // Create new brand if needed
                    $this->db->insert('brands', array('name' => $brand_name, 'active' => 1));
                    $new_brand_id = $this->db->insert_id();
                    if ($new_brand_id) {
                        $brand_id = json_encode(array($new_brand_id));
                    }
                }
            }

            // Create product record with all new fields
            $product_data = array(
                'name' => $description,
                'sku' => $item_code,
                'cost_price' => $cost_of_goods,
                'price' => $selling_price,
                'qty' => !empty($balance) ? $balance : 0,
                'balance' => $balance,
                'actual_inventory' => $actual_inventory,
                'qty_actual_inventory' => $qty_actual_inventory,
                'units' => $units,
                'amount_per_item_cog' => $amount_per_item_cog,
                'image' => !empty($image_url) ? $image_url : '',
                'description' => $description,
                'attribute_value_id' => json_encode(array()),
                'brand_id' => $brand_id,
                'category_id' => json_encode(array()),
                'store_id' => $store_id,
                'availability' => 1
            );

            // Insert product
            $create = $this->model_products->create($product_data);
            if ($create) {
                $success_count++;
                $this->writeImportLog("Row $row: SUCCESS - Product created with Item Code: $item_code, Store ID: $store_id");
            } else {
                $errors[] = "Row $row: Database error saving product";
                $error_count++;
                $this->writeImportLog("Row $row: ERROR - Failed to save to database");
            }
        }

        $this->writeImportLog("Import completed. Success: $success_count, Errors: $error_count\n");

        // Set flash messages
        if ($success_count > 0) {
            $this->session->set_flashdata('product_success', "Successfully imported $success_count products.");
        }

        if ($error_count > 0) {
            $error_message = "⚠ $error_count products had errors. ";
            if (!empty($errors)) {
                $error_message .= implode('; ', array_slice($errors, 0, 5));
                if (count($errors) > 5) {
                    $error_message .= "... and " . (count($errors) - 5) . " more";
                }
            }
            $this->session->set_flashdata('product_error', $error_message);
        }
    }

    /*
    * Get store ID by supplier name
    */
    private function getStoreIdByName($store_name)
    {
        if (empty($store_name)) {
            return null;
        }

        $sql = "SELECT id FROM stores WHERE name = ?";
        $query = $this->db->query($sql, array($store_name));
        $result = $query->row_array();

        if ($result && isset($result['id'])) {
            return $result['id'];
        }

        // Supplier not found - AUTO-CREATE it
        $this->writeImportLog("Supplier '$store_name' not found - creating new supplier");
        $new_store = array(
            'name' => $store_name
        );
        
        $create = $this->db->insert('stores', $new_store);
        if ($create) {
            $new_id = $this->db->insert_id();
            $this->writeImportLog("Successfully created supplier '$store_name' with ID: $new_id");
            return $new_id;
        }

        $this->writeImportLog("Failed to create supplier '$store_name'");
        return null;
    }

    private function delete_product_image($image_path)
    {
        if(empty($image_path)) {
            return;
        }

        $normalized_path = ltrim(str_replace('\\', '/', $image_path), '/');
        if(strpos($normalized_path, 'assets/images/product_image/') !== 0) {
            return;
        }

        $absolute_path = FCPATH . str_replace('/', DIRECTORY_SEPARATOR, $normalized_path);
        if(is_file($absolute_path)) {
            @unlink($absolute_path);
        }
    }

    private function getDefaultProductStoreId()
    {
        $store = $this->db->order_by('id', 'ASC')->get('stores', 1)->row_array();
        if($store && isset($store['id'])) {
            return (int) $store['id'];
        }

        $created = $this->db->insert('stores', array(
            'name' => 'General',
            'active' => 1,
        ));

        if($created) {
            return (int) $this->db->insert_id();
        }

        return null;
    }

    /*
    * Clean numeric values from currency/text
    */
    private function cleanNumeric($value)
    {
        $value = trim((string) $value);

        if ($value === '' || $value === '-' || $value === ' -   ') {
            return '0';
        }

        $is_negative = false;
        if (strpos($value, '(') !== false && strpos($value, ')') !== false) {
            $is_negative = true;
        }
        if (strpos($value, '-') !== false) {
            $is_negative = true;
        }

        // Remove spaces, commas, parentheses, currency symbols, quotes
        $clean = str_replace(' ', '', $value);
        $clean = str_replace(',', '', $clean);
        $clean = str_replace('(', '', $clean);
        $clean = str_replace(')', '', $clean);
        $clean = str_replace('$', '', $clean);
        $clean = str_replace('€', '', $clean);
        $clean = str_replace('£', '', $clean);
        $clean = str_replace('-', '', $clean);
        $clean = str_replace('"', '', $clean);
        $clean = str_replace("'", '', $clean);

        // Keep only digits and decimal point after cleanup.
        $clean = preg_replace('/[^0-9.]/', '', $clean);

        if ($clean === '' || !is_numeric($clean)) {
            return '0';
        }

        $number = (float) $clean;
        if ($is_negative) {
            $number *= -1;
        }

        return (string) $number;
    }

    private function hasDataChanges($current_data, $new_data, $numeric_keys = array())
    {
        foreach ($new_data as $key => $new_value) {
            $current_value = isset($current_data[$key]) ? $current_data[$key] : null;

            if(in_array($key, $numeric_keys, true)) {
                if(abs(((float) $this->cleanNumeric($current_value)) - ((float) $this->cleanNumeric($new_value))) > 0.00001) {
                    return true;
                }
            }
            else {
                $current_text = trim((string) $current_value);
                $new_text = trim((string) $new_value);
                if($current_text !== $new_text) {
                    return true;
                }
            }
        }

        return false;
    }

    /*
    * Ensure database schema has all required fields for supplier import
    */
    private function ensureImportSchema()
    {
        // Define required columns
        $required_columns = array(
            'balance' => 'VARCHAR(255) DEFAULT "0"',
            'balance_pcs' => 'VARCHAR(255) DEFAULT "0"',
            'actual_inventory' => 'VARCHAR(255) DEFAULT "0"',
            'qty_actual_inventory' => 'VARCHAR(255) DEFAULT "0"',
            'qty_actual_inventory_pcs' => 'VARCHAR(255) DEFAULT "0"',
            'units' => 'VARCHAR(255) DEFAULT ""',
            'amount_per_item_cog' => 'VARCHAR(255) DEFAULT "0"'
        );

        // Get current table structure
        $result = $this->db->query("DESCRIBE products");
        $existing_columns = array();

        if ($result) {
            foreach ($result->result_array() as $row) {
                $existing_columns[$row['Field']] = true;
            }
        }

        // Add missing columns
        foreach ($required_columns as $col_name => $col_definition) {
            if (!isset($existing_columns[$col_name])) {
                try {
                    $this->db->query("ALTER TABLE products ADD COLUMN $col_name $col_definition");
                    $this->writeImportLog("Schema: Added missing column '$col_name'");
                } catch (Exception $e) {
                    $this->writeImportLog("Schema: Warning - Could not add column '$col_name': " . $e->getMessage());
                }
            }
        }

        return true;
    }

    /*
    * Write import log for debugging
    */
    private function writeImportLog($message)
    {
        $log_file = APPPATH . 'logs/import_debug.log';
        $timestamp = date('Y-m-d H:i:s');
        file_put_contents($log_file, "[$timestamp] $message\n", FILE_APPEND);
    }

    private function getPreparedInventoryRows()
    {
        $products = $this->model_products->getInventoryReportData();
        $brand_cache = array();
        $inventory_rows = array();

        foreach ($products as $product) {
            $brand_name = 'N/A';
            $brand_ids = json_decode($product['brand_id'], true);
            if(is_array($brand_ids) && !empty($brand_ids[0])) {
                $brand_id = (int) $brand_ids[0];
                if(!isset($brand_cache[$brand_id])) {
                    $brand_data = $this->model_brands->getBrandData($brand_id);
                    $brand_cache[$brand_id] = !empty($brand_data['name']) ? $brand_data['name'] : 'N/A';
                }
                $brand_name = $brand_cache[$brand_id];
            }

            $balance_numeric = $this->inventoryNumberToFloat(isset($product['balance']) ? $product['balance'] : $product['qty']);
            $balance_pcs_numeric = $this->inventoryNumberToFloat(isset($product['balance_pcs']) ? $product['balance_pcs'] : 0);
            $actual_inventory_numeric = $this->inventoryNumberToFloat(isset($product['actual_inventory']) ? $product['actual_inventory'] : 0);
            $qty_actual_inventory_numeric = $this->inventoryNumberToFloat(isset($product['qty_actual_inventory']) ? $product['qty_actual_inventory'] : 0);
            $qty_actual_inventory_pcs_numeric = $this->inventoryNumberToFloat(isset($product['qty_actual_inventory_pcs']) ? $product['qty_actual_inventory_pcs'] : 0);
            $cost_price_numeric = $this->inventoryNumberToFloat(isset($product['cost_price']) ? $product['cost_price'] : 0);
            $selling_price_numeric = $this->inventoryNumberToFloat(isset($product['price']) ? $product['price'] : 0);
            $amount_per_item_cog_numeric = $this->inventoryNumberToFloat(isset($product['amount_per_item_cog']) ? $product['amount_per_item_cog'] : 0);
            $inventory_value = $balance_numeric * $cost_price_numeric;
            $display_unit = isset($product['units']) && !empty($product['units']) ? $product['units'] : 'unit';

            $inventory_rows[] = array(
                'id' => $product['id'],
                'supplier_name' => !empty($product['supplier_name']) ? $product['supplier_name'] : 'N/A',
                'product_name' => $product['name'],
                'sku' => $product['sku'],
                'brand_name' => $brand_name,
                'description' => $product['description'],
                'balance' => isset($product['balance']) ? $product['balance'] : $product['qty'],
                'balance_numeric' => $balance_numeric,
                'balance_pcs' => isset($product['balance_pcs']) ? $product['balance_pcs'] : '0',
                'balance_pcs_numeric' => $balance_pcs_numeric,
                'balance_display' => $this->formatInventoryQuantityDisplay(isset($product['balance']) ? $product['balance'] : $product['qty'], $display_unit, isset($product['balance_pcs']) ? $product['balance_pcs'] : '0'),
                'actual_inventory' => isset($product['actual_inventory']) ? $product['actual_inventory'] : '0',
                'actual_inventory_numeric' => $actual_inventory_numeric,
                'qty_actual_inventory' => isset($product['qty_actual_inventory']) ? $product['qty_actual_inventory'] : '0',
                'qty_actual_inventory_numeric' => $qty_actual_inventory_numeric,
                'qty_actual_inventory_pcs' => isset($product['qty_actual_inventory_pcs']) ? $product['qty_actual_inventory_pcs'] : '0',
                'qty_actual_inventory_pcs_numeric' => $qty_actual_inventory_pcs_numeric,
                'qty_actual_inventory_display' => $this->formatInventoryQuantityDisplay(isset($product['qty_actual_inventory']) ? $product['qty_actual_inventory'] : '0', $display_unit, isset($product['qty_actual_inventory_pcs']) ? $product['qty_actual_inventory_pcs'] : '0'),
                'units' => isset($product['units']) ? $product['units'] : '',
                'cost_price' => isset($product['cost_price']) ? $product['cost_price'] : '0',
                'cost_price_numeric' => $cost_price_numeric,
                'selling_price' => isset($product['price']) ? $product['price'] : '0',
                'selling_price_numeric' => $selling_price_numeric,
                'amount_per_item_cog' => isset($product['amount_per_item_cog']) ? $product['amount_per_item_cog'] : '0',
                'amount_per_item_cog_numeric' => $amount_per_item_cog_numeric,
                'inventory_value' => $inventory_value,
                'inventory_value_formatted' => number_format($inventory_value, 2),
                'availability' => (int) $product['availability'],
                'availability_label' => ((int) $product['availability'] === 1) ? 'Active' : 'Inactive',
            );
        }

        return $inventory_rows;
    }

    private function normalizeInventoryNumber($value)
    {
        $value = $this->cleanNumeric($value);
        return number_format((float) $value, 2, '.', '');
    }

    private function inventoryNumberToFloat($value)
    {
        return (float) $this->cleanNumeric($value);
    }

    private function buildInventoryXlsxContentTypesXml()
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            . '<Override PartName="/docProps/core.xml" ContentType="application/vnd.openxmlformats-package.core-properties+xml"/>'
            . '<Override PartName="/docProps/app.xml" ContentType="application/vnd.openxmlformats-officedocument.extended-properties+xml"/>'
            . '</Types>';
    }

    private function buildInventoryXlsxRootRelsXml()
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/package/2006/relationships/metadata/core-properties" Target="docProps/core.xml"/>'
            . '<Relationship Id="rId3" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/extended-properties" Target="docProps/app.xml"/>'
            . '</Relationships>';
    }

    private function buildInventoryXlsxAppXml()
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Properties xmlns="http://schemas.openxmlformats.org/officeDocument/2006/extended-properties" xmlns:vt="http://schemas.openxmlformats.org/officeDocument/2006/docPropsVTypes">'
            . '<Application>Inventory System</Application>'
            . '</Properties>';
    }

    private function buildInventoryXlsxCoreXml()
    {
        $created = gmdate('Y-m-d\TH:i:s\Z');
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<cp:coreProperties xmlns:cp="http://schemas.openxmlformats.org/package/2006/metadata/core-properties" xmlns:dc="http://purl.org/dc/elements/1.1/" xmlns:dcterms="http://purl.org/dc/terms/" xmlns:dcmitype="http://purl.org/dc/dcmitype/" xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance">'
            . '<dc:title>Inventory Report</dc:title>'
            . '<dc:creator>Inventory System</dc:creator>'
            . '<cp:lastModifiedBy>Inventory System</cp:lastModifiedBy>'
            . '<dcterms:created xsi:type="dcterms:W3CDTF">' . $created . '</dcterms:created>'
            . '<dcterms:modified xsi:type="dcterms:W3CDTF">' . $created . '</dcterms:modified>'
            . '</cp:coreProperties>';
    }

    private function buildInventoryXlsxWorkbookXml()
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets><sheet name="Inventory Report" sheetId="1" r:id="rId1"/></sheets>'
            . '</workbook>';
    }

    private function buildInventoryXlsxWorkbookRelsXml()
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            . '</Relationships>';
    }

    private function buildInventoryXlsxStylesXml()
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<fonts count="1"><font><sz val="11"/><name val="Calibri"/></font></fonts>'
            . '<fills count="1"><fill><patternFill patternType="none"/></fill></fills>'
            . '<borders count="1"><border><left/><right/><top/><bottom/><diagonal/></border></borders>'
            . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            . '<cellXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/></cellXfs>'
            . '<cellStyles count="1"><cellStyle name="Normal" xfId="0" builtinId="0"/></cellStyles>'
            . '</styleSheet>';
    }

    private function buildInventoryXlsxSheetXml($rows)
    {
        $row_xml = '';
        $last_column = 'A';

        foreach ($rows as $row_index => $row) {
            $excel_row = $row_index + 1;
            $row_xml .= '<row r="' . $excel_row . '">';

            foreach ($row as $column_index => $value) {
                $column = $this->inventoryExcelColumnName($column_index);
                $last_column = $column;
                $cell_reference = $column . $excel_row;

                if (is_numeric($value) && $row_index > 0) {
                    $row_xml .= '<c r="' . $cell_reference . '"><v>' . $value . '</v></c>';
                }
                else {
                    $row_xml .= '<c r="' . $cell_reference . '" t="inlineStr"><is><t>' . $this->inventoryXmlEscape($value) . '</t></is></c>';
                }
            }

            $row_xml .= '</row>';
        }

        $dimension = 'A1:' . $last_column . count($rows);
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<dimension ref="' . $dimension . '"/>'
            . '<sheetViews><sheetView workbookViewId="0"/></sheetViews>'
            . '<sheetFormatPr defaultRowHeight="15"/>'
            . '<sheetData>' . $row_xml . '</sheetData>'
            . '</worksheet>';
    }

    private function inventoryExcelColumnName($index)
    {
        $index = (int) $index;
        $name = '';
        do {
            $remainder = $index % 26;
            $name = chr(65 + $remainder) . $name;
            $index = (int) floor($index / 26) - 1;
        } while ($index >= 0);

        return $name;
    }

    private function inventoryXmlEscape($value)
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }

    private function formatInventoryQuantityDisplay($main_quantity, $main_unit, $pcs_quantity)
    {
        $main_value = number_format($this->inventoryNumberToFloat($main_quantity), 2);
        $pcs_value = number_format($this->inventoryNumberToFloat($pcs_quantity), 2);
        $main_unit = !empty($main_unit) ? $main_unit : 'unit';

        return $main_value . ' (' . $main_unit . ') / ' . $pcs_value . ' (pcs)';
    }

}