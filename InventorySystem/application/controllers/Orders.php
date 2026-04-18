<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Orders extends Admin_Controller 
{
	public function __construct()
	{
		parent::__construct();

		// Set timezone to Philippines
		date_default_timezone_set('Asia/Manila');

		$this->not_logged_in();

		$this->data['page_title'] = 'Orders';

		$this->load->model('model_orders');
		$this->load->model('model_products');
		$this->load->model('model_company');
		$this->load->model('model_reports');
	}

	/* 
	* It only redirects to the manage order page
	*/
	public function index()
	{
		if(!in_array('viewOrder', $this->permission)) {
            redirect('dashboard', 'refresh');
        }

		$this->data['page_title'] = 'Manage Orders';
		$this->render_template('orders/index', $this->data);		
	}

	/*
	* Fetches the orders data from the orders table 
	* this function is called from the datatable ajax function
	*/
	public function fetchOrdersData()
	{
		$result = array('data' => array());

		$data = $this->model_orders->getOrdersData();

		foreach ($data as $key => $value) {

			$count_total_item = $this->model_orders->countOrderItem($value['id']);
			$date = date('d-m-Y', $value['date_time']);
			$time = date('h:i a', $value['date_time']);

			$date_time = $date . ' ' . $time;

			// button
			$buttons = '';

			if(in_array('viewOrder', $this->permission)) {
				$buttons .= '<a target="__blank" href="'.base_url('orders/printDiv/'.$value['id']).'" class="btn btn-default"><i class="fa fa-print"></i></a>';
			}

			if(in_array('updateOrder', $this->permission)) {
				$buttons .= ' <a href="'.base_url('orders/update/'.$value['id']).'" class="btn btn-default"><i class="fa fa-pencil"></i></a>';
			}

			if(in_array('deleteOrder', $this->permission)) {
				$buttons .= ' <button type="button" class="btn btn-default" onclick="removeFunc('.$value['id'].')" data-toggle="modal" data-target="#removeModal"><i class="fa fa-trash"></i></button>';
			}

			if($value['paid_status'] == 1) {
				$paid_status = '<span class="label label-success">Paid</span>';	
			}
			else {
				$paid_status = '<span class="label label-warning">Not Paid</span>';
			}

			$result['data'][$key] = array(
				$value['bill_no'],
				$value['customer_name'],
				$value['customer_phone'],
				$date_time,
				$count_total_item,
				$value['net_amount'],
				$paid_status,
				$buttons
			);
		} // /foreach

		echo json_encode($result);
	}

	/*
	* If the validation is not valid, then it redirects to the create page.
	* If the validation for each input field is valid then it inserts the data into the database 
	* and it stores the operation message into the session flashdata and display on the manage group page
	*/
	public function create()
	{
		if(!in_array('createOrder', $this->permission)) {
            redirect('dashboard', 'refresh');
        }

		$this->data['page_title'] = 'Add Order';

		$this->form_validation->set_rules('customer_name', 'Customer Name', 'trim|required');
		$this->form_validation->set_rules('customer_phone', 'Customer Phone', 'trim|required');
		$this->form_validation->set_rules('product[]', 'Product name', 'trim|required');
		
	
        if ($this->form_validation->run() == TRUE) {        	
        	
        	$order_id = $this->model_orders->create();
        	
        	if($order_id) {
        		$this->session->set_flashdata('success', 'Successfully created');
        		redirect('orders/update/'.$order_id, 'refresh');
        	}
        	else {
	        		$error_message = $this->model_orders->getLastError();
			$this->session->set_flashdata('error', $error_message ? $error_message : 'Error occurred!!');
        		redirect('orders/create/', 'refresh');
        	}
        }
        else {
            // false case
        	$company = $this->model_company->getCompanyData(1);
        	$this->data['company_data'] = $company;
        	$this->data['is_vat_enabled'] = ($company['vat_charge_value'] > 0) ? true : false;
        	$this->data['is_service_enabled'] = ($company['service_charge_value'] > 0) ? true : false;

        	$this->data['order_slip_no'] = $this->model_orders->getNextOrderSlipNumber();
	        	$this->data['products'] = $this->model_products->getOrderableProductData();
        	$this->data['customers'] = $this->model_orders->getUniqueCustomers();      

            $this->render_template('orders/create', $this->data);
        }	
	}

	/*
	* It gets the product id passed from the ajax method.
	* It checks retrieves the particular product data from the product id 
	* and return the data into the json format.
	*/
	public function getProductValueById()
	{
		$product_id = $this->input->post('product_id');
		if($product_id) {
			$product_data = $this->model_products->getProductData($product_id);
			$stock_value = 0;
			if(is_array($product_data)) {
				if(isset($product_data['balance']) && $product_data['balance'] !== null && $product_data['balance'] !== '') {
					$stock_value = (float) preg_replace('/[^0-9.\-]/', '', (string) $product_data['balance']);
				}
				else if(isset($product_data['qty'])) {
					$stock_value = (float) preg_replace('/[^0-9.\-]/', '', (string) $product_data['qty']);
				}
			}

			if(empty($product_data) || $stock_value <= 0) {
				echo json_encode(array(
					'success' => false,
					'message' => 'This item is out of stock and cannot be ordered.',
				));
				return;
			}

			$product_data['success'] = true;
			$product_data['available_stock'] = $stock_value;
			echo json_encode($product_data);
		}
	}

	/*
	* It gets the all the active product inforamtion from the product table 
	* This function is used in the order page, for the product selection in the table
	* The response is return on the json format.
	*/
	public function getTableProductRow()
	{
		$products = $this->model_products->getOrderableProductData();
		echo json_encode($products);
	}

	/*
	* Get customer details and previous orders by customer name and phone
	* Returns customer info and their last 5 orders
	*/
	public function getCustomerDetailsAndOrders()
	{
		$customer_name = $this->input->post('customer_name');
		$customer_phone = $this->input->post('customer_phone');

		if(!$customer_name || !$customer_phone) {
			echo json_encode(array('success' => false));
			return;
		}

		// Get recent orders with item lines for this customer
		$orders = $this->model_orders->getCustomerOrdersWithItems($customer_name, $customer_phone, 5);
		
		// Get most recent order for details
		$customer_address = '';
		if(!empty($orders)) {
			$customer_address = $orders[0]['customer_address'];
		}

		$result = array(
			'success' => true,
			'customer_address' => $customer_address,
			'previous_orders' => $orders
		);

		echo json_encode($result);
	}

	/*
	* If the validation is not valid, then it redirects to the edit orders page 
	* If the validation is successfully then it updates the data into the database 
	* and it stores the operation message into the session flashdata and display on the manage group page
	*/
	public function update($id)
	{
		if(!in_array('updateOrder', $this->permission)) {
            redirect('dashboard', 'refresh');
        }

		if(!$id) {
			redirect('dashboard', 'refresh');
		}

		$this->data['page_title'] = 'Update Order';

		$this->form_validation->set_rules('customer_name', 'Customer Name', 'trim|required');
		$this->form_validation->set_rules('customer_phone', 'Customer Phone', 'trim|required');
		$this->form_validation->set_rules('product[]', 'Product name', 'trim|required');
		
	
        if ($this->form_validation->run() == TRUE) {        	
        	
        	$update = $this->model_orders->update($id);
        	
        	if($update == true) {
        		$this->session->set_flashdata('success', 'Successfully updated');
        		redirect('orders/update/'.$id, 'refresh');
        	}
        	else {
	        		$error_message = $this->model_orders->getLastError();
			$this->session->set_flashdata('error', $error_message ? $error_message : 'Error occurred!!');
        		redirect('orders/update/'.$id, 'refresh');
        	}
        }
        else {
            // false case
        	$company = $this->model_company->getCompanyData(1);
        	$this->data['company_data'] = $company;
        	$this->data['is_vat_enabled'] = ($company['vat_charge_value'] > 0) ? true : false;
        	$this->data['is_service_enabled'] = ($company['service_charge_value'] > 0) ? true : false;

        	$result = array();
        	$orders_data = $this->model_orders->getOrdersData($id);

    		$result['order'] = $orders_data;
    		$orders_item = $this->model_orders->getOrdersItemData($orders_data['id']);

    		foreach($orders_item as $k => $v) {
    			$result['order_item'][] = $v;
    		}

    		$this->data['order_data'] = $result;

        	$this->data['products'] = $this->model_products->getActiveProductData();      	

            $this->render_template('orders/edit', $this->data);
        }
	}

	/*
	* It removes the data from the database
	* and it returns the response into the json format
	*/
	public function remove()
	{
		if(!in_array('deleteOrder', $this->permission)) {
            redirect('dashboard', 'refresh');
        }

		$order_id = $this->input->post('order_id');

        $response = array();
        if($order_id) {
            $delete = $this->model_orders->remove($order_id);
            if($delete == true) {
                $response['success'] = true;
                $response['messages'] = "Successfully removed"; 
            }
            else {
                $response['success'] = false;
                $response['messages'] = "Error in the database while removing the product information";
            }
        }
        else {
            $response['success'] = false;
            $response['messages'] = "Refersh the page again!!";
        }

        echo json_encode($response); 
	}

	/*
	* It gets the product id and fetch the order data. 
	* The order print logic is done here 
	*/
	public function printDiv($id)
	{
		if(!in_array('viewOrder', $this->permission)) {
            redirect('dashboard', 'refresh');
        }
        
		if($id) {
			$order_data = $this->model_orders->getOrdersData($id);
			$orders_items = $this->model_orders->getOrdersItemData($id);
			$company_info = $this->model_company->getCompanyData(1);

			echo $this->generateOrderSlipHtml($order_data, $orders_items, $company_info, $id);
		}
	}

	private function generateOrderSlipHtml($order_data, $orders_items, $company_info, $order_id = null)
	{
		$company_info = is_array($company_info) ? $company_info : array();
		$company_name = !empty($company_info['company_name']) ? $company_info['company_name'] : 'SONPAC MARKETING';
		$company_address = !empty($company_info['address']) ? $company_info['address'] : '';
		$company_phone = !empty($company_info['phone']) ? $company_info['phone'] : '';
		$order_date = date('d/m/Y', $order_data['date_time']);

		$html = '<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Order Slip</title>
  <link rel="stylesheet" href="'.base_url('assets/bower_components/bootstrap/dist/css/bootstrap.min.css').'">
  <link rel="stylesheet" href="'.base_url('assets/bower_components/font-awesome/css/font-awesome.min.css').'">
  <link rel="stylesheet" href="'.base_url('assets/dist/css/AdminLTE.min.css').'">
  <style>
    body { font-size: 12px; font-family: Arial, sans-serif; margin: 20px; }

    .actions { margin-bottom: 10px; }
    .actions .btn { margin-right: 8px; }

    .slip-wrapper { width: 720px; margin: 0 auto; border: 1px solid #000; padding: 10px; }

    .company-header { text-align: center; font-size: 11px; margin-bottom: 6px; }
    .company-header h2 { margin: 0; padding: 0; }

    .slip-title { text-align: right; font-size: 18px; font-weight: bold; color: #003399; }

    .sold-to-table { width: 100%; border-collapse: collapse; margin-bottom: 4px; }
    .sold-to-table td, .sold-to-table th { border: 1px solid #000; padding: 3px 6px; }

    .items-table { width: 100%; border-collapse: collapse; margin-top: 8px; }
    .items-table th { background-color: #f0f0f0; border: 1px solid #000; padding: 4px 6px; text-align: center; }
    .items-table td { border: 1px solid #000; padding: 4px 6px; }
    .items-table td.center { text-align: center; }
    .items-table td.right { text-align: right; }

    .total-row td { border: none; padding: 2px 6px; }
    .remarks-section { margin-top: 10px; font-size: 11px; }
    .signature-line { margin-top: 30px; border-top: 1px solid #000; width: 250px; text-align: center; font-size: 11px; }

    @media print {
      body { margin: 0; }
      .no-print { display: none; }
    }
  </style>
</head>
<body>

<div class="actions no-print">
  <button type="button" class="btn btn-primary" onclick="window.print();"><i class="fa fa-file-pdf-o"></i> Print as PDF</button>
  <a class="btn btn-danger" href="'.base_url('orders/downloadOrderPdf/'.$order_id).'" target="_blank"><i class="fa fa-file-pdf-o"></i> Download PDF</a>
</div>

<div class="slip-wrapper">

  <div class="company-header">
    <h2>'.htmlspecialchars($company_name).'</h2>
	<div style="font-size:11px;">'.htmlspecialchars($company_address).'</div>
	<div style="font-size:11px;">Telefax: '.htmlspecialchars($company_phone).'</div>
  </div>

  <table class="sold-to-table">
    <tr>
      <td style="width:70%">
        <strong>Sold To:</strong> '.htmlspecialchars($order_data['customer_name']).'
      </td>
      <td style="width:30%; text-align:right;" rowspan="2">
        <span class="slip-title">Order Slip: '.htmlspecialchars($order_data['bill_no']).'</span>
      </td>
    </tr>
    <tr>
      <td><strong>Address:</strong> '.htmlspecialchars($order_data['customer_address']).'</td>
    </tr>
    <tr>
      <td><strong>Phone:</strong> '.htmlspecialchars($order_data['customer_phone']).'</td>
      <td>
        <strong>P.O.:</strong> &nbsp;&nbsp;&nbsp;
        <strong>Date:</strong> '.$order_date.'
      </td>
    </tr>
    <tr>
      <td colspan="2">
        <strong>Terms:</strong> Cash/
      </td>
    </tr>
  </table>

  <table class="items-table">
    <thead>
      <tr>
        <th style="width:4%">#</th>
        <th style="width:8%">QTY</th>
        <th style="width:8%">UNIT</th>
        <th style="width:15%">ITEM CODE</th>
        <th style="width:35%">DESCRIPTION</th>
        <th style="width:15%">UNIT COST</th>
        <th style="width:15%">AMOUNT</th>
      </tr>
    </thead>
    <tbody>';

		$counter = 1;
		foreach ($orders_items as $k => $v) {
			$product_data = $this->model_products->getProductData($v['product_id']);
			$product_data = is_array($product_data) ? $product_data : array();
			$item_description = !empty($product_data['name']) ? trim($product_data['name']) : '';
			$item_unit = !empty($product_data['unit']) ? $product_data['unit'] : 'pcs';
			$item_sku = !empty($product_data['sku']) ? $product_data['sku'] : '';

			$html .= '<tr>
            <td class="center">'.$counter.'</td>
            <td class="center">'.htmlspecialchars($v['qty']).'</td>
			<td class="center">'.htmlspecialchars($item_unit).'</td>
			<td class="center">'.htmlspecialchars($item_sku).'</td>
            <td>'.htmlspecialchars($item_description).'</td>
            <td class="right">'.htmlspecialchars($v['rate']).'</td>
            <td class="right">'.htmlspecialchars($v['amount']).'</td>
        </tr>';
			$counter++;
		}

		for ($i = $counter; $i <= 5; $i++) {
			$html .= '<tr>
            <td class="center">&nbsp;</td>
            <td></td><td></td><td></td><td></td><td></td><td></td>
        </tr>';
		}

		$html .= '</tbody>

    <tfoot>
      <tr>
        <td colspan="5" rowspan="4" style="border:1px solid #000; vertical-align:top; padding:6px;">
          <strong>Remarks:</strong><br><br>
          <em style="font-size:10px;">Receive the products in good order and condition.<br>
          Note: Invoice to follow upon payment.</em>
        </td>
        <th style="border:1px solid #000;">TOTAL Php</th>
        <td class="right" style="border:1px solid #000; font-weight:bold;">'.htmlspecialchars($order_data['net_amount']).'</td>
      </tr>';

		if($order_data['service_charge'] > 0) {
			$html .= '<tr>
          <th style="border:1px solid #000;">S-Charge ('.htmlspecialchars($order_data['service_charge_rate']).'%)</th>
          <td class="right" style="border:1px solid #000;">'.htmlspecialchars($order_data['service_charge']).'</td>
        </tr>';
		}

		if($order_data['vat_charge'] > 0) {
			$html .= '<tr>
          <th style="border:1px solid #000;">VAT ('.htmlspecialchars($order_data['vat_charge_rate']).'%)</th>
          <td class="right" style="border:1px solid #000;">'.htmlspecialchars($order_data['vat_charge']).'</td>
        </tr>';
		}

		$html .= '<tr>
          <th style="border:1px solid #000;">Discount</th>
          <td class="right" style="border:1px solid #000;">'.htmlspecialchars($order_data['discount']).'</td>
      </tr>
    </tfoot>
  </table>

  <div style="text-align:right; margin-top: 20px;">
    <div class="signature-line" style="display:inline-block;">
      &nbsp;<br>
      <strong>Signature Over Printed Name / Date</strong>
    </div>
  </div>

</div>

</body>
</html>';

		return $html;
	}

	public function downloadOrderPdf($id)
	{
		if(!in_array('viewOrder', $this->permission)) {
            redirect('dashboard', 'refresh');
        }

		if(!$id) {
			redirect('dashboard', 'refresh');
		}

		$order_data = $this->model_orders->getOrdersData($id);
		$orders_items = $this->model_orders->getOrdersItemData($id);
		$company_info = $this->model_company->getCompanyData(1);

		$pdf = $this->generateOrderSlipPdf($order_data, $orders_items, $company_info);

		header('Content-Type: application/pdf');
		header('Content-Disposition: attachment; filename="order-slip-'.preg_replace('/[^A-Za-z0-9_\-]/', '', $order_data['bill_no']).'.pdf"');
		header('Content-Length: '.strlen($pdf));
		echo $pdf;
	}

	private function pdfEscape($text)
	{
		$text = str_replace(array("\\", '(', ')'), array('\\\\', '\\(', '\\)'), $text);
		$text = str_replace(array("\r", "\n"), ' ', $text);
		return $text;
	}

	private function pdfText($x, $y, $size, $text, $font = 'F1')
	{
		return "BT /".$font." ".(float)$size." Tf 1 0 0 1 ".(float)$x." ".(float)$y." Tm (".$this->pdfEscape($text).") Tj ET\n";
	}

	private function pdfTextRight($rightX, $y, $size, $text, $font = 'F1', $minX = null)
	{
		$text = (string) $text;
		$estimatedWidth = strlen($text) * ((float)$size * 0.50);
		$x = (float)$rightX - $estimatedWidth;
		if($minX !== null && $x < (float)$minX) {
			$x = (float)$minX;
		}

		return $this->pdfText($x, $y, $size, $text, $font);
	}

	private function pdfTextCenter($centerX, $y, $size, $text, $font = 'F1')
	{
		$text = (string) $text;
		$estimatedWidth = strlen($text) * ((float)$size * 0.50);
		$x = (float)$centerX - ($estimatedWidth / 2);

		return $this->pdfText($x, $y, $size, $text, $font);
	}

	private function pdfLine($x1, $y1, $x2, $y2)
	{
		return (float)$x1." ".(float)$y1." m ".(float)$x2." ".(float)$y2." l S\n";
	}

	private function pdfRect($x, $y, $w, $h)
	{
		return (float)$x." ".(float)$y." ".(float)$w." ".(float)$h." re S\n";
	}

	private function generateOrderSlipPdf($order_data, $orders_items, $company_info)
	{
		$company_info = is_array($company_info) ? $company_info : array();
		$company_name = !empty($company_info['company_name']) ? $company_info['company_name'] : 'SONPAC MARKETING';
		$company_address = !empty($company_info['address']) ? $company_info['address'] : '';
		$company_phone = !empty($company_info['phone']) ? $company_info['phone'] : '';
		$order_date = date('d/m/Y', $order_data['date_time']);

		$left = 44;
		$top = 748;
		$width = 524;
		$height = 330;
		$right = $left + $width;

		$inner_left = $left + 8;
		$inner_right = $right - 8;
		$inner_width = $inner_right - $inner_left;
		$header_center_x = $left + ($width / 2);

		$stream = "1 w\n";
		$stream .= $this->pdfRect($left, $top - $height, $width, $height);

		$stream .= $this->pdfTextCenter($header_center_x, $top - 26, 17/1.7, $company_name, 'F2');
		$stream .= $this->pdfTextCenter($header_center_x, $top - 41, 8, trim($company_address));
		$stream .= $this->pdfTextCenter($header_center_x, $top - 53, 8, 'Telefax: '.trim($company_phone));

		$header_top = $top - 65;
		$header_height = 64;
		$header_row_height = 16;
		$header_bottom = $header_top - $header_height;
		$right_box_start = $inner_left + 334;

		$stream .= $this->pdfRect($inner_left, $header_bottom, $inner_width, $header_height);
		$stream .= $this->pdfLine($right_box_start, $header_bottom, $right_box_start, $header_top);
		$stream .= $this->pdfLine($inner_left, $header_top - $header_row_height, $inner_right, $header_top - $header_row_height);
		$stream .= $this->pdfLine($inner_left, $header_top - ($header_row_height * 2), $inner_right, $header_top - ($header_row_height * 2));
		$stream .= $this->pdfLine($inner_left, $header_top - ($header_row_height * 3), $inner_right, $header_top - ($header_row_height * 3));

		$stream .= $this->pdfText($inner_left + 4, $header_top - 12, 8, 'Sold To: '.trim($order_data['customer_name']), 'F2');
		$stream .= $this->pdfText($inner_left + 4, $header_top - 28, 8, 'Address: '.trim($order_data['customer_address']));
		$stream .= $this->pdfText($inner_left + 4, $header_top - 44, 8, 'Phone: '.trim($order_data['customer_phone']));
		$stream .= $this->pdfText($inner_left + 4, $header_top - 60, 8, 'Terms: Cash/');

		$stream .= $this->pdfText($right_box_start + 40, $header_top - 14, 12, 'Order Slip: '.trim($order_data['bill_no']), 'F2');
		$stream .= $this->pdfText($right_box_start + 6, $header_top - 44, 8, 'P.O.:');
		$stream .= $this->pdfText($right_box_start + 38, $header_top - 44, 8, 'Date: '.$order_date);

		$table_top = $header_bottom - 12;
		$table_left = $inner_left;
		$table_right = $inner_right;
		$table_width = $table_right - $table_left;
		$col_w = array(18, 36, 40, 74, 176, 78, 84);
		$row_h = 16;
		$rows = 5;
		$table_bottom = $table_top - ($row_h * ($rows + 1));

		$stream .= $this->pdfRect($table_left, $table_bottom, $table_width, ($row_h * ($rows + 1)));
		$x = $table_left;
		for ($i = 0; $i < count($col_w) - 1; $i++) {
			$x += $col_w[$i];
			$stream .= $this->pdfLine($x, $table_bottom, $x, $table_top);
		}
		for ($r = 1; $r <= ($rows + 1); $r++) {
			$yy = $table_top - ($r * $row_h);
			$stream .= $this->pdfLine($table_left, $yy, $table_right, $yy);
		}

		$headers = array('#', 'QTY', 'UNIT', 'ITEM CODE', 'DESCRIPTION', 'UNIT COST', 'AMOUNT');
		$hx = $table_left;
		foreach ($headers as $i => $h) {
			$stream .= $this->pdfText($hx + 5, $table_top - 11, 8, $h, 'F2');
			$hx += $col_w[$i];
		}

		$item_y = $table_top - $row_h - 11;
		$counter = 1;
		$max_items = 5;
		foreach ($orders_items as $k => $v) {
			if($counter > $max_items) {
				break;
			}

			$product_data = $this->model_products->getProductData($v['product_id']);
			$product_data = is_array($product_data) ? $product_data : array();
			$unit = !empty($product_data['unit']) ? $product_data['unit'] : 'pcs';
			$sku = !empty($product_data['sku']) ? $product_data['sku'] : '';
			$desc = !empty($product_data['name']) ? substr(trim($product_data['name']), 0, 38) : '';

			$stream .= $this->pdfText($table_left + 6, $item_y, 8, (string)$counter);
			$stream .= $this->pdfText($table_left + $col_w[0] + 14, $item_y, 8, trim($v['qty']));
			$stream .= $this->pdfText($table_left + $col_w[0] + $col_w[1] + 8, $item_y, 8, $unit);
			$stream .= $this->pdfText($table_left + $col_w[0] + $col_w[1] + $col_w[2] + 4, $item_y, 8, $sku);
			$stream .= $this->pdfText($table_left + $col_w[0] + $col_w[1] + $col_w[2] + $col_w[3] + 4, $item_y, 8, $desc);

			$unit_cost_left = $table_left + $col_w[0] + $col_w[1] + $col_w[2] + $col_w[3] + $col_w[4];
			$unit_cost_right = $unit_cost_left + $col_w[5] - 6;
			$amount_left = $unit_cost_left + $col_w[5];
			$amount_right = $table_right - 6;

			$stream .= $this->pdfTextRight($unit_cost_right, $item_y, 8, trim($v['rate']), 'F1', $unit_cost_left + 4);
			$stream .= $this->pdfTextRight($amount_right, $item_y, 8, trim($v['amount']), 'F1', $amount_left + 4);

			$item_y -= $row_h;
			$counter++;
		}

		$remarks_top = $table_bottom;
		$remarks_height = 48;
		$remarks_bottom = $remarks_top - $remarks_height;
		$total_box_x = $table_left + $col_w[0] + $col_w[1] + $col_w[2] + $col_w[3] + $col_w[4];

		$stream .= $this->pdfRect($table_left, $remarks_bottom, $table_width, $remarks_height);
		$stream .= $this->pdfLine($total_box_x, $remarks_bottom, $total_box_x, $remarks_top);
		$stream .= $this->pdfLine($total_box_x + $col_w[5], $remarks_bottom, $total_box_x + $col_w[5], $remarks_top);
		$stream .= $this->pdfLine($total_box_x, $remarks_top - ($remarks_height / 2), $table_right, $remarks_top - ($remarks_height / 2));

		$stream .= $this->pdfText($table_left + 5, $remarks_top - 12, 8, 'Remarks:', 'F2');
		$stream .= $this->pdfText($table_left + 5, $remarks_top - 30, 7, 'Receive the products in good order and condition.');
		$stream .= $this->pdfText($table_left + 5, $remarks_top - 40, 7, 'Note: Invoice to follow upon payment.');

		$stream .= $this->pdfText($total_box_x + 10, $remarks_top - 13, 10, 'TOTAL Php', 'F2');
		$stream .= $this->pdfTextRight($table_right - 6, $remarks_top - 13, 10, trim($order_data['net_amount']), 'F2', $total_box_x + $col_w[5] + 4);
		$stream .= $this->pdfText($total_box_x + 12, $remarks_top - 36, 10, 'Discount', 'F2');
		$stream .= $this->pdfTextRight($table_right - 6, $remarks_top - 36, 10, trim($order_data['discount']), 'F2', $total_box_x + $col_w[5] + 4);

		$sig_y = $remarks_bottom - 20;
		$stream .= $this->pdfLine($table_right - 170, $sig_y, $table_right - 8, $sig_y);
		$stream .= $this->pdfText($table_right - 150, $sig_y - 10, 8, 'Signature Over Printed Name / Date', 'F2');

		$objects = array();
		$objects[] = "1 0 obj\n<< /Type /Catalog /Pages 2 0 R >>\nendobj\n";
		$objects[] = "2 0 obj\n<< /Type /Pages /Count 1 /Kids [3 0 R] >>\nendobj\n";
		$objects[] = "3 0 obj\n<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Resources << /Font << /F1 5 0 R >> >> /Contents 4 0 R >>\nendobj\n";
		$objects[] = "4 0 obj\n<< /Length ".strlen($stream)." >>\nstream\n".$stream."\nendstream\nendobj\n";
		$objects[] = "5 0 obj\n<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>\nendobj\n";
		$objects[] = "6 0 obj\n<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold >>\nendobj\n";

		$objects[2] = "3 0 obj\n<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Resources << /Font << /F1 5 0 R /F2 6 0 R >> >> /Contents 4 0 R >>\nendobj\n";

		$pdf = "%PDF-1.4\n";
		$offsets = array(0);
		foreach ($objects as $object) {
			$offsets[] = strlen($pdf);
			$pdf .= $object;
		}

		$xref = "xref\n0 ".(count($objects) + 1)."\n0000000000 65535 f \n";
		foreach ($offsets as $offset) {
			$xref .= sprintf("%010d 00000 n \n", $offset);
		}

		$startxref = strlen($pdf);
		$pdf .= $xref;
		$pdf .= "trailer\n<< /Size ".(count($objects) + 1)." /Root 1 0 R >>\nstartxref\n".$startxref."\n%%EOF";

		return $pdf;
	}

	public function printCustomerOrders()
	{
		if(!in_array('viewOrder', $this->permission)) {
            redirect('dashboard', 'refresh');
        }

		$customer_name = $this->input->get('customer_name');
		$customer_phone = $this->input->get('customer_phone');

		if(!$customer_name) {
			redirect('dashboard', 'refresh');
		}

		$orders = $this->model_orders->getCustomerOrders($customer_name, $customer_phone);
		$company_info = $this->model_company->getCompanyData(1);
		
		echo $this->generateCustomerOrdersHtml($orders, $company_info, $customer_name, $customer_phone);
	}

	private function generateCustomerOrdersHtml($orders, $company_info, $customer_name, $customer_phone)
	{
		$company_name = !empty($company_info['company_name']) ? $company_info['company_name'] : 'SONPAC MARKETING';

		$html = '<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Customer Orders</title>
  <link rel="stylesheet" href="'.base_url('assets/bower_components/bootstrap/dist/css/bootstrap.min.css').'">
  <link rel="stylesheet" href="'.base_url('assets/bower_components/font-awesome/css/font-awesome.min.css').'">
  <link rel="stylesheet" href="'.base_url('assets/dist/css/AdminLTE.min.css').'">
  <style>
    body { font-size: 11px; font-family: Arial, sans-serif; margin: 20px; }
    .actions { margin-bottom: 10px; }
    .actions .btn { margin-right: 8px; }
    .wrapper { width: 900px; margin: 0 auto; }
    .company-header { text-align: center; font-size: 10px; margin-bottom: 15px; border-bottom: 2px solid #000; padding-bottom: 10px; }
    .company-header h2 { margin: 0; padding: 0; font-size: 16px; font-weight: bold; }
    .customer-info { margin-bottom: 15px; font-size: 11px; }
    .customer-info strong { display: block; font-size: 12px; margin-top: 5px; font-weight: bold; }
    .orders-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
    .orders-table th { background-color: #f0f0f0; border: 1px solid #000; padding: 5px; text-align: left; font-weight: bold; font-size: 11px; }
    .orders-table td { border: 1px solid #000; padding: 5px; font-size: 10px; }
    .orders-table td.text-center { text-align: center; }
    .orders-table td.text-right { text-align: right; }
    .total-row { font-weight: bold; background-color: #f0f0f0; }
    .remarks { margin-top: 15px; font-size: 9px; font-style: italic; }
    @media print {
      body { margin: 0; }
      .no-print { display: none; }
    }
  </style>
</head>
<body>

<div class="actions no-print">
  <button type="button" class="btn btn-primary" onclick="window.print();"><i class="fa fa-file-pdf-o"></i> Print as PDF</button>
  <a class="btn btn-danger" href="'.base_url('orders/downloadCustomerOrdersPdf?customer_name='.urlencode($customer_name).'&customer_phone='.urlencode($customer_phone)).'" target="_blank"><i class="fa fa-file-pdf-o"></i> Download PDF</a>
</div>

<div class="wrapper">

  <div class="company-header">
    <h2>'.htmlspecialchars($company_name).'</h2>
    <div style="font-size:10px;">'.htmlspecialchars($company_info['address']).'</div>
    <div style="font-size:10px;">Telefax: '.htmlspecialchars($company_info['phone']).'</div>
  </div>

  <div class="customer-info">
    <strong>Customer / Company Orders Summary</strong>
    <div>Name: '.htmlspecialchars($customer_name).'</div>
    <div>Phone: '.htmlspecialchars($customer_phone).'</div>
  </div>';

		if(empty($orders)) {
			$html .= '<p>No orders found.</p>';
		} else {
			$html .= '<table class="orders-table">
    <thead>
      <tr>
        <th style="width:12%">Order Slip No</th>
        <th style="width:12%">Date</th>
        <th style="width:10%">Items</th>
        <th style="width:18%">Net Amount</th>
        <th style="width:18%">Service Charge</th>
        <th style="width:15%">VAT</th>
        <th style="width:15%">Status</th>
      </tr>
    </thead>
    <tbody>';
			
			$total_amount = 0;
			$total_service_charge = 0;
			$total_vat = 0;
			foreach ($orders as $order_data) {
				$total_amount += $order_data['net_amount'];
				$total_service_charge += $order_data['service_charge'];
				$total_vat += $order_data['vat_charge'];
				$item_count = $this->model_orders->countOrderItem($order_data['id']);
				$html .= '<tr>
        <td class="text-center">'.htmlspecialchars($order_data['bill_no']).'</td>
        <td class="text-center">'.date('d-m-Y', $order_data['date_time']).'</td>
        <td class="text-center">'.$item_count.'</td>
        <td class="text-right">'.htmlspecialchars($order_data['net_amount']).'</td>
        <td class="text-right">'.htmlspecialchars($order_data['service_charge']).'</td>
        <td class="text-right">'.htmlspecialchars($order_data['vat_charge']).'</td>
        <td class="text-center">'.($order_data['paid_status'] == 1 ? 'Paid' : 'Unpaid').'</td>
      </tr>';
			}
			
			$html .= '</tbody>
    <tfoot>
      <tr class="total-row">
        <td colspan="3" class="text-right">Totals:</td>
        <td class="text-right">'.htmlspecialchars($total_amount).'</td>
        <td class="text-right">'.htmlspecialchars($total_service_charge).'</td>
        <td class="text-right">'.htmlspecialchars($total_vat).'</td>
        <td></td>
      </tr>
    </tfoot>
  </table>';

			$html .= '<div class="remarks">
    <strong>Notes:</strong> This is a summary of all orders for the above customer. Individual order details can be accessed by printing each order separately.
  </div>';
		}

		$html .= '</div>

</body>
</html>';

		return $html;
	}

	public function downloadCustomerOrdersPdf()
	{
		if(!in_array('viewOrder', $this->permission)) {
            redirect('dashboard', 'refresh');
        }

		$customer_name = $this->input->get('customer_name');
		$customer_phone = $this->input->get('customer_phone');

		if(!$customer_name) {
			redirect('dashboard', 'refresh');
		}

		$orders = $this->model_orders->getCustomerOrders($customer_name, $customer_phone);
		$company_info = $this->model_company->getCompanyData(1);

		$pdf = $this->generateCustomerOrdersTablePdf($orders, $company_info, $customer_name, $customer_phone);

		header('Content-Type: application/pdf');
		header('Content-Disposition: attachment; filename="customer-orders-'.preg_replace('/[^A-Za-z0-9_\-]/', '', $customer_name).'.pdf"');
		header('Content-Length: '.strlen($pdf));
		echo $pdf;
	}

	public function printAllCustomerOrders()
	{
		if(!in_array('viewOrder', $this->permission)) {
            redirect('dashboard', 'refresh');
        }

		$year = (int) $this->input->get('year');
		if($year <= 0) {
			$year = (int) date('Y');
		}
		$exact_date = trim((string) $this->input->get('date'));
		if($exact_date === '') {
			$exact_date = null;
		}

		$date_from = trim((string) $this->input->get('from'));
		$date_to = trim((string) $this->input->get('to'));
		if($date_from === '' || $date_to === '') {
			$date_from = null;
			$date_to = null;
		}
		else if($date_from > $date_to) {
			$temp = $date_from;
			$date_from = $date_to;
			$date_to = $temp;
		}

		$orders = $this->model_reports->getAllCustomerOrders($year, $exact_date, $date_from, $date_to);
		$company_info = $this->model_company->getCompanyData(1);

		echo $this->generateAllCustomerOrdersHtml($orders, $company_info, $year, $exact_date, $date_from, $date_to);
	}

	private function generateAllCustomerOrdersHtml($orders, $company_info, $year, $exact_date, $date_from = null, $date_to = null)
	{
		$company_name = !empty($company_info['company_name']) ? $company_info['company_name'] : 'SONPAC MARKETING';
		$company_address = !empty($company_info['address']) ? $company_info['address'] : '';
		$company_phone = !empty($company_info['phone']) ? $company_info['phone'] : '';

		if(!empty($date_from) && !empty($date_to)) {
			$filter_label = date('m/d/Y', strtotime($date_from)).' to '.date('m/d/Y', strtotime($date_to));
		}
		else {
			$filter_label = !empty($exact_date) ? date('m/d/Y', strtotime($exact_date)) : ('Year ' . $year);
		}

		// Group orders by customer
		$grouped = array();
		foreach($orders as $order) {
			$key = strtolower(trim($order['customer_name']).'||'.trim($order['customer_phone']));
			if(!isset($grouped[$key])) {
				$grouped[$key] = array(
					'customer_name'  => trim($order['customer_name']),
					'customer_phone' => trim($order['customer_phone']),
					'orders'         => array(),
					'subtotal'       => 0,
				);
			}
			$grouped[$key]['orders'][] = $order;
			$grouped[$key]['subtotal'] += (float) $order['net_amount'];
		}
		$grouped = array_values($grouped);
		$overall_total = array_sum(array_column($grouped, 'subtotal'));

		$html = '<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>All Customers Orders</title>
  <link rel="stylesheet" href="'.base_url('assets/bower_components/bootstrap/dist/css/bootstrap.min.css').'">
  <link rel="stylesheet" href="'.base_url('assets/bower_components/font-awesome/css/font-awesome.min.css').'">
  <style>
    body { font-size: 12px; font-family: Arial, sans-serif; margin: 20px; }
    .actions { margin-bottom: 10px; }
    .actions .btn { margin-right: 8px; }
    .slip-wrapper { width: 720px; margin: 0 auto; border: 1px solid #000; padding: 10px; }
    .company-header { text-align: center; font-size: 11px; margin-bottom: 6px; }
    .company-header h2 { margin: 0; padding: 0; }
    .slip-title { text-align: right; font-size: 18px; font-weight: bold; color: #003399; }
    .sold-to-table { width: 100%; border-collapse: collapse; margin-bottom: 4px; }
    .sold-to-table td, .sold-to-table th { border: 1px solid #000; padding: 3px 6px; }
    .items-table { width: 100%; border-collapse: collapse; margin-top: 8px; }
    .items-table th { background-color: #f0f0f0; border: 1px solid #000; padding: 4px 6px; text-align: center; }
    .items-table td { border: 1px solid #000; padding: 4px 6px; }
    .items-table td.center { text-align: center; }
    .items-table td.right { text-align: right; }
    .remarks-section { margin-top: 10px; font-size: 11px; }
    .signature-line { margin-top: 30px; border-top: 1px solid #000; width: 250px; text-align: center; font-size: 11px; }
    .customer-divider { width: 720px; margin: 16px auto 6px auto; background: #1f6fa8; color: #fff; padding: 6px 10px; font-weight: bold; font-size: 13px; box-sizing: border-box; }
    .slip-page { margin-bottom: 0; }
    .overall-summary { width: 720px; margin: 16px auto 0 auto; border: 1px solid #000; padding: 8px 12px; text-align: right; font-size: 13px; font-weight: bold; }
    @media print {
      body { margin: 0; }
      .no-print { display: none; }
      .slip-page { page-break-after: always; }
      .slip-page:last-of-type { page-break-after: avoid; }
      .customer-divider { page-break-before: avoid; }
    }
  </style>
</head>
<body>

<div class="actions no-print">
  <button type="button" class="btn btn-primary" onclick="window.print();"><i class="fa fa-print"></i> Print as PDF</button>
  <a class="btn btn-danger" href="'.base_url('orders/downloadAllCustomerOrdersPdf?year='.(int)$year.'&date='.urlencode((string)$exact_date).'&from='.urlencode((string)$date_from).'&to='.urlencode((string)$date_to)).'" target="_blank"><i class="fa fa-file-pdf-o"></i> Download PDF</a>
</div>';

		if(empty($grouped)) {
			$html .= '<p style="text-align:center;margin-top:40px;">No orders found.</p>';
		}
		else {
			$all_slips = array();
			foreach($grouped as $group) {
				foreach($group['orders'] as $order_data) {
					$all_slips[] = array('order' => $order_data, 'group' => $group);
				}
			}

			$total_slips = count($all_slips);
			$prev_customer_key = null;

			for($si = 0; $si < $total_slips; $si++) {
				$order_data   = $all_slips[$si]['order'];
				$group        = $all_slips[$si]['group'];
				$is_last_slip = ($si === $total_slips - 1);

				$customer_key = strtolower($group['customer_name'].'||'.$group['customer_phone']);
				if($customer_key !== $prev_customer_key) {
					$html .= '
<div class="customer-divider">'.htmlspecialchars($group['customer_name']);
					if(!empty($group['customer_phone'])) {
						$html .= ' &nbsp;&mdash;&nbsp; '.htmlspecialchars($group['customer_phone']);
					}
					$html .= '</div>';
					$prev_customer_key = $customer_key;
				}

				$orders_items = $this->model_orders->getOrdersItemData($order_data['id']);
				$order_date   = date('d/m/Y', $order_data['date_time']);

				$html .= '
<div class="slip-page'.($is_last_slip ? '' : '').'">';

				$html .= '
<div class="slip-wrapper">
  <div class="company-header">
    <h2>'.htmlspecialchars($company_name).'</h2>
    <div style="font-size:11px;">'.htmlspecialchars($company_address).'</div>
    <div style="font-size:11px;">Telefax: '.htmlspecialchars($company_phone).'</div>
  </div>

  <table class="sold-to-table">
    <tr>
      <td style="width:70%">
        <strong>Sold To:</strong> '.htmlspecialchars($order_data['customer_name']).'
      </td>
      <td style="width:30%; text-align:right;" rowspan="2">
        <span class="slip-title">Order Slip: '.htmlspecialchars($order_data['bill_no']).'</span>
      </td>
    </tr>
    <tr>
      <td><strong>Address:</strong> '.htmlspecialchars($order_data['customer_address']).'</td>
    </tr>
    <tr>
      <td><strong>Phone:</strong> '.htmlspecialchars($order_data['customer_phone']).'</td>
      <td>
        <strong>P.O.:</strong> &nbsp;&nbsp;&nbsp;
        <strong>Date:</strong> '.$order_date.'
      </td>
    </tr>
    <tr>
      <td colspan="2">
        <strong>Terms:</strong> Cash/
      </td>
    </tr>
  </table>

  <table class="items-table">
    <thead>
      <tr>
        <th style="width:4%">#</th>
        <th style="width:8%">QTY</th>
        <th style="width:8%">UNIT</th>
        <th style="width:15%">ITEM CODE</th>
        <th style="width:35%">DESCRIPTION</th>
        <th style="width:15%">UNIT COST</th>
        <th style="width:15%">AMOUNT</th>
      </tr>
    </thead>
    <tbody>';

				$item_counter = 1;
				foreach($orders_items as $v) {
					$product_data    = $this->model_products->getProductData($v['product_id']);
					$product_data    = is_array($product_data) ? $product_data : array();
					$item_description = !empty($product_data['name']) ? trim($product_data['name']) : '';
					$item_unit       = !empty($product_data['unit']) ? $product_data['unit'] : 'pcs';
					$item_sku        = !empty($product_data['sku']) ? $product_data['sku'] : '';

					$html .= '<tr>
            <td class="center">'.$item_counter.'</td>
            <td class="center">'.htmlspecialchars($v['qty']).'</td>
            <td class="center">'.htmlspecialchars($item_unit).'</td>
            <td class="center">'.htmlspecialchars($item_sku).'</td>
            <td>'.htmlspecialchars($item_description).'</td>
            <td class="right">'.htmlspecialchars($v['rate']).'</td>
            <td class="right">'.htmlspecialchars($v['amount']).'</td>
          </tr>';
					$item_counter++;
				}

				for($i = $item_counter; $i <= 5; $i++) {
					$html .= '<tr><td class="center">&nbsp;</td><td></td><td></td><td></td><td></td><td></td><td></td></tr>';
				}

				$html .= '</tbody>
    <tfoot>
      <tr>
        <td colspan="5" rowspan="4" style="border:1px solid #000; vertical-align:top; padding:6px;">
          <strong>Remarks:</strong><br><br>
          <em style="font-size:10px;">Receive the products in good order and condition.<br>
          Note: Invoice to follow upon payment.</em>
        </td>
        <th style="border:1px solid #000;">TOTAL Php</th>
        <td class="right" style="border:1px solid #000; font-weight:bold;">'.htmlspecialchars($order_data['net_amount']).'</td>
      </tr>';

				if($order_data['service_charge'] > 0) {
					$html .= '<tr>
          <th style="border:1px solid #000;">S-Charge ('.htmlspecialchars($order_data['service_charge_rate']).'%)</th>
          <td class="right" style="border:1px solid #000;">'.htmlspecialchars($order_data['service_charge']).'</td>
        </tr>';
				}

				if($order_data['vat_charge'] > 0) {
					$html .= '<tr>
          <th style="border:1px solid #000;">VAT ('.htmlspecialchars($order_data['vat_charge_rate']).'%)</th>
          <td class="right" style="border:1px solid #000;">'.htmlspecialchars($order_data['vat_charge']).'</td>
        </tr>';
				}

				$html .= '<tr>
          <th style="border:1px solid #000;">Discount</th>
          <td class="right" style="border:1px solid #000;">'.htmlspecialchars($order_data['discount']).'</td>
        </tr>
    </tfoot>
  </table>

  <div style="text-align:right; margin-top: 20px;">
    <div class="signature-line" style="display:inline-block;">
      &nbsp;<br>
      <strong>Signature Over Printed Name / Date</strong>
    </div>
  </div>

</div><!-- /.slip-wrapper -->
</div><!-- /.slip-page -->';
			}

			$html .= '
<div class="overall-summary">Overall Total: '.number_format($overall_total, 2).'</div>';
		}

		$html .= '
</body>
</html>';

		return $html;
	}

	public function downloadAllCustomerOrdersPdf()
	{
		if(!in_array('viewOrder', $this->permission)) {
            redirect('dashboard', 'refresh');
        }

		$year = (int) $this->input->get('year');
		if($year <= 0) {
			$year = (int) date('Y');
		}
		$exact_date = trim((string) $this->input->get('date'));
		if($exact_date === '') {
			$exact_date = null;
		}

		$date_from = trim((string) $this->input->get('from'));
		$date_to = trim((string) $this->input->get('to'));
		if($date_from === '' || $date_to === '') {
			$date_from = null;
			$date_to = null;
		}
		else if($date_from > $date_to) {
			$temp = $date_from;
			$date_from = $date_to;
			$date_to = $temp;
		}

		$orders = $this->model_reports->getAllCustomerOrders($year, $exact_date, $date_from, $date_to);
		$company_info = $this->model_company->getCompanyData(1);

		$pdf = $this->generateAllCustomerOrdersTablePdf($orders, $company_info, $year, $exact_date, $date_from, $date_to);

		header('Content-Type: application/pdf');
		header('Content-Disposition: attachment; filename="all-customers-orders-'.$year.'.pdf"');
		header('Content-Length: '.strlen($pdf));
		echo $pdf;
	}

	/**
	 * Draw one order slip fragment into a PDF stream.
	 * $top = y-coordinate of the top of the content box (bar is drawn 25pt above it).
	 */
	private function pdfRenderSlipFragment($top, $order_data, $orders_items, $company_name, $company_address, $company_phone, $cust_label)
	{
		$left   = 40;
		$width  = 524;
		$height = 316;
		$right  = $left + $width;

		$inner_left      = $left + 8;
		$inner_right     = $right - 8;
		$inner_width     = $inner_right - $inner_left;
		$header_center_x = $left + ($width / 2);

		$stream = '';

		// Customer divider bar (25pt above box top, height 14)
		$bar_y = $top + 11;
		$stream .= "0.122 0.435 0.659 rg\n";
		$stream .= $this->pdfRect(40, $bar_y, 532, 14);
		$stream .= "0 0 0 rg\n";
		$stream .= $this->pdfText(44, $bar_y + 3, 8, substr($cust_label, 0, 72), 'F2');

		// Outer border box
		$stream .= "1 w\n";
		$stream .= $this->pdfRect($left, $top - $height, $width, $height);

		// Company header (centred)
		$stream .= $this->pdfTextCenter($header_center_x, $top - 18, 9, strtoupper($company_name), 'F2');
		$stream .= $this->pdfTextCenter($header_center_x, $top - 30, 7, trim($company_address));
		$stream .= $this->pdfTextCenter($header_center_x, $top - 40, 7, 'Telefax: '.trim($company_phone));

		// Sold-to / slip-no header box
		$header_top    = $top - 50;
		$header_height = 56;
		$header_row_h  = 14;
		$header_bottom = $header_top - $header_height;
		$right_box_x   = $inner_left + 334;

		$stream .= $this->pdfRect($inner_left, $header_bottom, $inner_width, $header_height);
		$stream .= $this->pdfLine($right_box_x, $header_bottom, $right_box_x, $header_top);
		$stream .= $this->pdfLine($inner_left, $header_top - $header_row_h,     $inner_right, $header_top - $header_row_h);
		$stream .= $this->pdfLine($inner_left, $header_top - $header_row_h * 2, $inner_right, $header_top - $header_row_h * 2);
		$stream .= $this->pdfLine($inner_left, $header_top - $header_row_h * 3, $inner_right, $header_top - $header_row_h * 3);

		$order_date = date('d/m/Y', $order_data['date_time']);
		$stream .= $this->pdfText($inner_left + 4, $header_top - 10, 8, 'Sold To: '.substr(trim($order_data['customer_name']), 0, 46), 'F2');
		$stream .= $this->pdfText($inner_left + 4, $header_top - 24, 8, 'Address: '.substr(trim($order_data['customer_address']), 0, 52));
		$stream .= $this->pdfText($inner_left + 4, $header_top - 38, 8, 'Phone: '.trim($order_data['customer_phone']));
		$stream .= $this->pdfText($inner_left + 4, $header_top - 52, 8, 'Terms: Cash/');

		$stream .= $this->pdfText($right_box_x + 6, $header_top - 10, 10, 'Order Slip: '.trim($order_data['bill_no']), 'F2');
		$stream .= $this->pdfText($right_box_x + 6, $header_top - 38, 8, 'P.O.:');
		$stream .= $this->pdfText($right_box_x + 34, $header_top - 38, 8, 'Date: '.$order_date);

		// Items table
		$table_top    = $header_bottom - 8;
		$table_left   = $inner_left;
		$table_right  = $inner_right;
		$table_width  = $table_right - $table_left;
		$col_w        = array(18, 36, 40, 74, 176, 78, 84);
		$row_h        = 14;
		$rows         = 5;
		$table_bottom = $table_top - ($row_h * ($rows + 1));

		$stream .= $this->pdfRect($table_left, $table_bottom, $table_width, ($row_h * ($rows + 1)));
		$x = $table_left;
		for($c = 0; $c < count($col_w) - 1; $c++) {
			$x += $col_w[$c];
			$stream .= $this->pdfLine($x, $table_bottom, $x, $table_top);
		}
		for($r = 1; $r <= ($rows + 1); $r++) {
			$yy = $table_top - ($r * $row_h);
			$stream .= $this->pdfLine($table_left, $yy, $table_right, $yy);
		}

		$hdrs = array('#', 'QTY', 'UNIT', 'ITEM CODE', 'DESCRIPTION', 'UNIT COST', 'AMOUNT');
		$hx = $table_left;
		foreach($hdrs as $hi => $h) {
			$stream .= $this->pdfText($hx + 3, $table_top - 10, 7, $h, 'F2');
			$hx += $col_w[$hi];
		}

		$item_y  = $table_top - $row_h - 10;
		$counter = 1;
		foreach($orders_items as $v) {
			if($counter > 5) break;
			$pd   = $this->model_products->getProductData($v['product_id']);
			$pd   = is_array($pd) ? $pd : array();
			$unit = !empty($pd['unit']) ? $pd['unit'] : 'pcs';
			$sku  = !empty($pd['sku'])  ? $pd['sku']  : '';
			$desc = !empty($pd['name']) ? substr(trim($pd['name']), 0, 34) : '';

			$ucl = $table_left + $col_w[0]+$col_w[1]+$col_w[2]+$col_w[3]+$col_w[4];
			$ucr = $ucl + $col_w[5] - 4;
			$al  = $ucl + $col_w[5];
			$ar  = $table_right - 4;

			$stream .= $this->pdfText($table_left + 4, $item_y, 7, (string)$counter);
			$stream .= $this->pdfText($table_left + $col_w[0] + 10, $item_y, 7, trim($v['qty']));
			$stream .= $this->pdfText($table_left + $col_w[0] + $col_w[1] + 4, $item_y, 7, $unit);
			$stream .= $this->pdfText($table_left + $col_w[0] + $col_w[1] + $col_w[2] + 4, $item_y, 7, $sku);
			$stream .= $this->pdfText($table_left + $col_w[0] + $col_w[1] + $col_w[2] + $col_w[3] + 4, $item_y, 7, $desc);
			$stream .= $this->pdfTextRight($ucr, $item_y, 7, trim($v['rate']), 'F1', $ucl + 4);
			$stream .= $this->pdfTextRight($ar, $item_y, 7, trim($v['amount']), 'F1', $al + 4);

			$item_y -= $row_h;
			$counter++;
		}

		// Remarks + totals row
		$rem_top    = $table_bottom;
		$rem_height = 44;
		$rem_bottom = $rem_top - $rem_height;
		$tot_x      = $table_left + $col_w[0]+$col_w[1]+$col_w[2]+$col_w[3]+$col_w[4];

		$stream .= $this->pdfRect($table_left, $rem_bottom, $table_width, $rem_height);
		$stream .= $this->pdfLine($tot_x, $rem_bottom, $tot_x, $rem_top);
		$stream .= $this->pdfLine($tot_x + $col_w[5], $rem_bottom, $tot_x + $col_w[5], $rem_top);
		$stream .= $this->pdfLine($tot_x, $rem_top - ($rem_height / 2), $table_right, $rem_top - ($rem_height / 2));

		$stream .= $this->pdfText($table_left + 5, $rem_top - 10, 7, 'Remarks:', 'F2');
		$stream .= $this->pdfText($table_left + 5, $rem_top - 24, 6, 'Receive the products in good order and condition.');
		$stream .= $this->pdfText($table_left + 5, $rem_top - 33, 6, 'Note: Invoice to follow upon payment.');

		$stream .= $this->pdfText($tot_x + 6, $rem_top - 11, 8, 'TOTAL Php', 'F2');
		$stream .= $this->pdfTextRight($table_right - 4, $rem_top - 11, 8, trim($order_data['net_amount']), 'F2', $tot_x + $col_w[5] + 4);
		$stream .= $this->pdfText($tot_x + 8, $rem_top - 30, 8, 'Discount', 'F2');
		$stream .= $this->pdfTextRight($table_right - 4, $rem_top - 30, 8, trim($order_data['discount']), 'F2', $tot_x + $col_w[5] + 4);

		// Signature
		$sig_y = $rem_bottom - 16;
		$stream .= $this->pdfLine($table_right - 170, $sig_y, $table_right - 8, $sig_y);
		$stream .= $this->pdfText($table_right - 160, $sig_y - 9, 7, 'Signature Over Printed Name / Date', 'F2');

		return $stream;
	}

	private function generateAllCustomerOrdersTablePdf($orders, $company_info, $year, $exact_date, $date_from = null, $date_to = null)
	{
		$company_name    = !empty($company_info['company_name']) ? $company_info['company_name'] : 'SONPAC MARKETING';
		$company_address = !empty($company_info['address'])      ? $company_info['address']      : '';
		$company_phone   = !empty($company_info['phone'])        ? $company_info['phone']        : '';

		// Group orders by customer
		$grouped = array();
		foreach($orders as $order) {
			$key = strtolower(trim($order['customer_name']).'||'.trim($order['customer_phone']));
			if(!isset($grouped[$key])) {
				$grouped[$key] = array(
					'customer_name'  => trim($order['customer_name']),
					'customer_phone' => trim($order['customer_phone']),
					'orders'         => array(),
				);
			}
			$grouped[$key]['orders'][] = $order;
		}
		$grouped = array_values($grouped);

		// Flat slip list
		$slip_list = array();
		foreach($grouped as $group) {
			foreach($group['orders'] as $ord) {
				$slip_list[] = array(
					'order'          => $ord,
					'customer_name'  => $group['customer_name'],
					'customer_phone' => $group['customer_phone'],
				);
			}
		}

		// Two slips per page: slip1 at top=750, slip2 at top=380 (shift 370pt down)
		$top_positions = array(750, 380);

		$n_slips  = count($slip_list);
		$n_pages  = (int) ceil($n_slips / 2);

		if($n_pages === 0) { $n_pages = 1; }

		$font1_id = 3 + $n_pages * 2;
		$font2_id = 3 + $n_pages * 2 + 1;

		$page_ids = array();
		for($i = 0; $i < $n_pages; $i++) {
			$page_ids[] = 3 + $i * 2;
		}

		$objects = array();
		$objects[1] = "1 0 obj\n<< /Type /Catalog /Pages 2 0 R >>\nendobj\n";
		$kids = implode(' ', array_map(function($id){ return $id.' 0 R'; }, $page_ids));
		$objects[2] = "2 0 obj\n<< /Type /Pages /Count ".$n_pages." /Kids [".$kids."] >>\nendobj\n";

		if(empty($slip_list)) {
			$stream = $this->pdfText(50, 400, 10, 'No orders found.');
			$objects[3] = "3 0 obj\n<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Resources << /Font << /F1 ".$font1_id." 0 R /F2 ".$font2_id." 0 R >> >> /Contents 4 0 R >>\nendobj\n";
			$objects[4] = "4 0 obj\n<< /Length ".strlen($stream)." >>\nstream\n".$stream."\nendstream\nendobj\n";
		} else {
			for($pg = 0; $pg < $n_pages; $pg++) {
				$page_obj_id    = 3 + $pg * 2;
				$content_obj_id = 4 + $pg * 2;

				$stream = '';
				// Up to 2 slips per page
				for($slot = 0; $slot < 2; $slot++) {
					$slip_idx = $pg * 2 + $slot;
					if($slip_idx >= $n_slips) break;

					$slip_info   = $slip_list[$slip_idx];
					$order_data  = $slip_info['order'];
					$items       = $this->model_orders->getOrdersItemData($order_data['id']);
					$cust_label  = trim($slip_info['customer_name']);
					if(!empty($slip_info['customer_phone'])) {
						$cust_label .= '  --  '.trim($slip_info['customer_phone']);
					}

					$stream .= $this->pdfRenderSlipFragment(
						$top_positions[$slot],
						$order_data, $items,
						$company_name, $company_address, $company_phone,
						$cust_label
					);
				}

				$objects[$page_obj_id]    = $page_obj_id." 0 obj\n<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Resources << /Font << /F1 ".$font1_id." 0 R /F2 ".$font2_id." 0 R >> >> /Contents ".$content_obj_id." 0 R >>\nendobj\n";
				$objects[$content_obj_id] = $content_obj_id." 0 obj\n<< /Length ".strlen($stream)." >>\nstream\n".$stream."\nendstream\nendobj\n";
			}
		}

		$objects[$font1_id] = $font1_id." 0 obj\n<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>\nendobj\n";
		$objects[$font2_id] = $font2_id." 0 obj\n<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold >>\nendobj\n";

		ksort($objects);
		$pdf = "%PDF-1.4\n";
		$offsets = array();
		foreach($objects as $obj_id => $obj_body) {
			$offsets[$obj_id] = strlen($pdf);
			$pdf .= $obj_body;
		}

		$total_objs = max(array_keys($objects)) + 1;
		$xref = "xref\n0 ".$total_objs."\n0000000000 65535 f \n";
		for($k = 1; $k < $total_objs; $k++) {
			$xref .= isset($offsets[$k]) ? sprintf("%010d 00000 n \n", $offsets[$k]) : "0000000000 65535 f \n";
		}

		$startxref = strlen($pdf);
		$pdf .= $xref;
		$pdf .= "trailer\n<< /Size ".$total_objs." /Root 1 0 R >>\nstartxref\n".$startxref."\n%%EOF";

		return $pdf;
	}

	/* ---- OLD single-page table PDF (kept for reference, replaced above) ----
	private function _OLD_generateAllCustomerOrdersTablePdf($orders, $company_info, $year, $exact_date, $date_from = null, $date_to = null)
	{
		$company_name = !empty($company_info['company_name']) ? $company_info['company_name'] : 'SONPAC MARKETING';
		if(!empty($date_from) && !empty($date_to)) {
			$filter_label = date('m/d/Y', strtotime($date_from)).' to '.date('m/d/Y', strtotime($date_to));
		}
		else {
			$filter_label = !empty($exact_date) ? date('m/d/Y', strtotime($exact_date)) : ('Year ' . $year);
		}

		$company_address = !empty($company_info['address']) ? $company_info['address'] : '';
		$company_phone = !empty($company_info['phone']) ? $company_info['phone'] : '';

		$left = 40;
		$top = 760;
		$width = 532;
		$height = 690;
		$right = $left + $width;
		$inner_left = $left + 8;
		$inner_right = $right - 8;
		$inner_width = $inner_right - $inner_left;
		$center_x = $left + ($width / 2);

		$stream = "1 w\n";
		$stream .= $this->pdfRect($left, $top - $height, $width, $height);

		$stream .= $this->pdfTextCenter($center_x, $top - 24, 11, strtoupper($company_name), 'F2');
		$stream .= $this->pdfTextCenter($center_x, $top - 38, 8, trim($company_address));
		$stream .= $this->pdfTextCenter($center_x, $top - 50, 8, 'Telefax: '.trim($company_phone));

		$title_top = $top - 68;
		$title_height = 34;
		$title_bottom = $title_top - $title_height;
		$stream .= $this->pdfRect($inner_left, $title_bottom, $inner_width, $title_height);
		$stream .= $this->pdfText($inner_left + 6, $title_top - 13, 10, 'ALL CUSTOMERS / COMPANY ORDERS', 'F2');
		$stream .= $this->pdfText($inner_left + 6, $title_top - 26, 8, 'Filter: '.$filter_label);

		$table_top = $title_bottom - 8;
		$table_left = $inner_left;
		$table_right = $inner_right;
		$table_width = $table_right - $table_left;
		$col_w = array(72, 74, 140, 100, 78, 52);
		$row_h = 20;
		$max_rows = 22;
		$table_bottom = $table_top - ($row_h * ($max_rows + 1));

		$stream .= $this->pdfRect($table_left, $table_bottom, $table_width, ($row_h * ($max_rows + 1)));

		$x = $table_left;
		for ($i = 0; $i < count($col_w) - 1; $i++) {
			$x += $col_w[$i];
			$stream .= $this->pdfLine($x, $table_bottom, $x, $table_top);
		}

		for ($r = 1; $r <= ($max_rows + 1); $r++) {
			$yy = $table_top - ($r * $row_h);
			$stream .= $this->pdfLine($table_left, $yy, $table_right, $yy);
		}

		$headers = array('SLIP NO', 'DATE', 'CUSTOMER', 'PHONE', 'NET AMOUNT', 'STATUS');
		$hx = $table_left;
		foreach ($headers as $i => $h) {
			$stream .= $this->pdfText($hx + 4, $table_top - 13, 8, $h, 'F2');
			$hx += $col_w[$i];
		}

		$total_amount = 0;
		$row_y = $table_top - $row_h - 13;
		$visible_orders = array_slice($orders, 0, $max_rows);
		foreach ($orders as $order_data) {
			$total_amount += (float) $order_data['net_amount'];
		}

		foreach($visible_orders as $order_data) {
			$slip_no = substr(trim($order_data['bill_no']), 0, 12);
			$order_date = date('d-m-Y', $order_data['date_time']);
			$customer = substr(trim($order_data['customer_name']), 0, 26);
			$phone = substr(trim($order_data['customer_phone']), 0, 16);
			$status = ($order_data['paid_status'] == 1) ? 'Paid' : 'Unpaid';

			$stream .= $this->pdfText($table_left + 4, $row_y, 8, $slip_no);
			$stream .= $this->pdfText($table_left + $col_w[0] + 4, $row_y, 8, $order_date);
			$stream .= $this->pdfText($table_left + $col_w[0] + $col_w[1] + 4, $row_y, 8, $customer);
			$stream .= $this->pdfText($table_left + $col_w[0] + $col_w[1] + $col_w[2] + 4, $row_y, 8, $phone);

			$amount_left = $table_left + $col_w[0] + $col_w[1] + $col_w[2] + $col_w[3];
			$amount_right = $amount_left + $col_w[4] - 4;
			$stream .= $this->pdfTextRight($amount_right, $row_y, 8, number_format((float)$order_data['net_amount'], 2), 'F1', $amount_left + 4);

			$stream .= $this->pdfText($table_left + $col_w[0] + $col_w[1] + $col_w[2] + $col_w[3] + $col_w[4] + 6, $row_y, 8, $status);
			$row_y -= $row_h;
		}

		$totals_top = $table_bottom;
		$totals_height = 42;
		$totals_bottom = $totals_top - $totals_height;
		$stream .= $this->pdfRect($table_left, $totals_bottom, $table_width, $totals_height);
		$stream .= $this->pdfLine($table_left + ($table_width - 180), $totals_bottom, $table_left + ($table_width - 180), $totals_top);
		$stream .= $this->pdfText($table_left + 8, $totals_top - 15, 8, 'Showing '.count($visible_orders).' of '.count($orders).' orders', 'F1');
		if(count($orders) > $max_rows) {
			$stream .= $this->pdfText($table_left + 8, $totals_top - 30, 8, 'Note: Only first '.$max_rows.' rows are shown in this one-page PDF.', 'F1');
		}
		$stream .= $this->pdfText($table_left + ($table_width - 172), $totals_top - 16, 9, 'TOTAL NET AMOUNT', 'F2');
		$stream .= $this->pdfTextRight($table_right - 6, $totals_top - 31, 10, number_format($total_amount, 2), 'F2', $table_left + ($table_width - 92));

		$objects = array();
		$objects[] = "1 0 obj\n<< /Type /Catalog /Pages 2 0 R >>\nendobj\n";
		$objects[] = "2 0 obj\n<< /Type /Pages /Count 1 /Kids [3 0 R] >>\nendobj\n";
		$objects[] = "3 0 obj\n<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Resources << /Font << /F1 5 0 R /F2 6 0 R >> >> /Contents 4 0 R >>\nendobj\n";
		$objects[] = "4 0 obj\n<< /Length ".strlen($stream)." >>\nstream\n".$stream."\nendstream\nendobj\n";
		$objects[] = "5 0 obj\n<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>\nendobj\n";
		$objects[] = "6 0 obj\n<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold >>\nendobj\n";

		$pdf = "%PDF-1.4\n";
		$offsets = array(0);
		foreach ($objects as $object) {
			$offsets[] = strlen($pdf);
			$pdf .= $object;
		}

		$xref = "xref\n0 ".(count($objects) + 1)."\n0000000000 65535 f \n";
		foreach ($offsets as $offset) {
			$xref .= sprintf("%010d 00000 n \n", $offset);
		}

		$startxref = strlen($pdf);
		$pdf .= $xref;
		$pdf .= "trailer\n<< /Size ".(count($objects) + 1)." /Root 1 0 R >>\nstartxref\n".$startxref."\n%%EOF";

		return $pdf;
	}
	---- END OLD FUNCTION ---- */

	private function generateCustomerOrdersTablePdf($orders, $company_info, $customer_name, $customer_phone)
	{
		$company_name = !empty($company_info['company_name']) ? $company_info['company_name'] : 'SONPAC MARKETING';
		$company_address = !empty($company_info['address']) ? $company_info['address'] : '';
		$company_phone = !empty($company_info['phone']) ? $company_info['phone'] : '';

		$left = 40;
		$top = 760;
		$width = 532;
		$height = 690;
		$right = $left + $width;
		$inner_left = $left + 8;
		$inner_right = $right - 8;
		$inner_width = $inner_right - $inner_left;
		$center_x = $left + ($width / 2);

		$stream = "1 w\n";
		$stream .= $this->pdfRect($left, $top - $height, $width, $height);

		$stream .= $this->pdfTextCenter($center_x, $top - 24, 11, strtoupper($company_name), 'F2');
		$stream .= $this->pdfTextCenter($center_x, $top - 38, 8, trim($company_address));
		$stream .= $this->pdfTextCenter($center_x, $top - 50, 8, 'Telefax: '.trim($company_phone));

		$info_top = $top - 68;
		$info_height = 46;
		$info_bottom = $info_top - $info_height;
		$stream .= $this->pdfRect($inner_left, $info_bottom, $inner_width, $info_height);
		$stream .= $this->pdfText($inner_left + 6, $info_top - 13, 10, 'CUSTOMER / COMPANY ORDERS SUMMARY', 'F2');
		$stream .= $this->pdfText($inner_left + 6, $info_top - 27, 8, 'Name: '.trim($customer_name));
		$stream .= $this->pdfText($inner_left + 280, $info_top - 27, 8, 'Phone: '.trim($customer_phone));
		$stream .= $this->pdfText($inner_left + 6, $info_top - 40, 8, 'Generated: '.date('d-m-Y h:i a'));

		$table_top = $info_bottom - 8;
		$table_left = $inner_left;
		$table_right = $inner_right;
		$table_width = $table_right - $table_left;
		$col_w = array(70, 68, 42, 90, 90, 60, 70);
		$row_h = 20;
		$max_rows = 21;
		$table_bottom = $table_top - ($row_h * ($max_rows + 1));

		$stream .= $this->pdfRect($table_left, $table_bottom, $table_width, ($row_h * ($max_rows + 1)));

		$x = $table_left;
		for ($i = 0; $i < count($col_w) - 1; $i++) {
			$x += $col_w[$i];
			$stream .= $this->pdfLine($x, $table_bottom, $x, $table_top);
		}

		for ($r = 1; $r <= ($max_rows + 1); $r++) {
			$yy = $table_top - ($r * $row_h);
			$stream .= $this->pdfLine($table_left, $yy, $table_right, $yy);
		}

		$headers = array('SLIP NO', 'DATE', 'ITEMS', 'NET AMOUNT', 'S-CHARGE', 'VAT', 'STATUS');
		$hx = $table_left;
		foreach ($headers as $i => $h) {
			$stream .= $this->pdfText($hx + 4, $table_top - 13, 8, $h, 'F2');
			$hx += $col_w[$i];
		}

		$total_amount = 0;
		$total_service_charge = 0;
		$total_vat = 0;
		foreach($orders as $order_data) {
			$total_amount += (float) $order_data['net_amount'];
			$total_service_charge += (float) $order_data['service_charge'];
			$total_vat += (float) $order_data['vat_charge'];
		}

		$row_y = $table_top - $row_h - 13;
		$visible_orders = array_slice($orders, 0, $max_rows);
		foreach($visible_orders as $order_data) {
			$status = ($order_data['paid_status'] == 1) ? 'Paid' : 'Unpaid';
			$item_count = $this->model_orders->countOrderItem($order_data['id']);

			$stream .= $this->pdfText($table_left + 4, $row_y, 8, substr(trim($order_data['bill_no']), 0, 12));
			$stream .= $this->pdfText($table_left + $col_w[0] + 4, $row_y, 8, date('d-m-Y', $order_data['date_time']));
			$stream .= $this->pdfText($table_left + $col_w[0] + $col_w[1] + 16, $row_y, 8, (string)$item_count);

			$net_left = $table_left + $col_w[0] + $col_w[1] + $col_w[2];
			$net_right = $net_left + $col_w[3] - 4;
			$stream .= $this->pdfTextRight($net_right, $row_y, 8, number_format((float)$order_data['net_amount'], 2), 'F1', $net_left + 4);

			$sc_left = $net_left + $col_w[3];
			$sc_right = $sc_left + $col_w[4] - 4;
			$stream .= $this->pdfTextRight($sc_right, $row_y, 8, number_format((float)$order_data['service_charge'], 2), 'F1', $sc_left + 4);

			$vat_left = $sc_left + $col_w[4];
			$vat_right = $vat_left + $col_w[5] - 4;
			$stream .= $this->pdfTextRight($vat_right, $row_y, 8, number_format((float)$order_data['vat_charge'], 2), 'F1', $vat_left + 4);

			$stream .= $this->pdfText($vat_left + $col_w[5] + 8, $row_y, 8, $status);
			$row_y -= $row_h;
		}

		$totals_top = $table_bottom;
		$totals_height = 58;
		$totals_bottom = $totals_top - $totals_height;
		$stream .= $this->pdfRect($table_left, $totals_bottom, $table_width, $totals_height);
		$stream .= $this->pdfLine($table_left + ($table_width - 220), $totals_bottom, $table_left + ($table_width - 220), $totals_top);

		$stream .= $this->pdfText($table_left + 8, $totals_top - 15, 8, 'Showing '.count($visible_orders).' of '.count($orders).' orders', 'F1');
		if(count($orders) > $max_rows) {
			$stream .= $this->pdfText($table_left + 8, $totals_top - 29, 8, 'Note: Only first '.$max_rows.' rows are shown in this one-page PDF.', 'F1');
		}

		$sum_x = $table_left + ($table_width - 212);
		$sum_r = $table_right - 6;
		$stream .= $this->pdfText($sum_x, $totals_top - 14, 8, 'TOTAL NET AMOUNT', 'F2');
		$stream .= $this->pdfTextRight($sum_r, $totals_top - 14, 8, number_format($total_amount, 2), 'F2', $sum_x + 110);
		$stream .= $this->pdfText($sum_x, $totals_top - 28, 8, 'TOTAL S-CHARGE', 'F2');
		$stream .= $this->pdfTextRight($sum_r, $totals_top - 28, 8, number_format($total_service_charge, 2), 'F2', $sum_x + 110);
		$stream .= $this->pdfText($sum_x, $totals_top - 42, 8, 'TOTAL VAT', 'F2');
		$stream .= $this->pdfTextRight($sum_r, $totals_top - 42, 8, number_format($total_vat, 2), 'F2', $sum_x + 110);

		$objects = array();
		$objects[] = "1 0 obj\n<< /Type /Catalog /Pages 2 0 R >>\nendobj\n";
		$objects[] = "2 0 obj\n<< /Type /Pages /Count 1 /Kids [3 0 R] >>\nendobj\n";
		$objects[] = "3 0 obj\n<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Resources << /Font << /F1 5 0 R /F2 6 0 R >> >> /Contents 4 0 R >>\nendobj\n";
		$objects[] = "4 0 obj\n<< /Length ".strlen($stream)." >>\nstream\n".$stream."\nendstream\nendobj\n";
		$objects[] = "5 0 obj\n<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>\nendobj\n";
		$objects[] = "6 0 obj\n<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold >>\nendobj\n";

		$pdf = "%PDF-1.4\n";
		$offsets = array(0);
		foreach ($objects as $object) {
			$offsets[] = strlen($pdf);
			$pdf .= $object;
		}

		$xref = "xref\n0 ".(count($objects) + 1)."\n0000000000 65535 f \n";
		foreach ($offsets as $offset) {
			$xref .= sprintf("%010d 00000 n \n", $offset);
		}

		$startxref = strlen($pdf);
		$pdf .= $xref;
		$pdf .= "trailer\n<< /Size ".(count($objects) + 1)." /Root 1 0 R >>\nstartxref\n".$startxref."\n%%EOF";

		return $pdf;
	}
}
