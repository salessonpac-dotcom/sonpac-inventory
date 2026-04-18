<?php  

defined('BASEPATH') OR exit('No direct script access allowed');

class Reports extends Admin_Controller 
{	
	public function __construct()
	{
		parent::__construct();
		$this->data['page_title'] = 'Stores';
		$this->load->model('model_reports');
		$this->load->model('model_groups');
	}

	public function index()
	{
		if(!in_array('viewReports', $this->permission)) {
			redirect('dashboard', 'refresh');
		}
		
		$today_year = date('Y');

		if($this->input->post('select_year')) {
			$today_year = $this->input->post('select_year');
		}

		$parking_data = $this->model_reports->getOrderData($today_year);
		$this->data['report_years'] = $this->model_reports->getOrderYear();
		$this->data['customer_list'] = $this->model_reports->getOrderCustomers();
		$this->data['group_list'] = $this->model_groups->getGroupData();
		$this->data['selected_group'] = '';
		$this->data['selected_group_name'] = '';
		$this->data['group_sales'] = array();
		$this->data['selected_date'] = '';
		$this->data['selected_date_from'] = '';
		$this->data['selected_date_to'] = '';
		$this->data['selected_customer'] = '';
		$this->data['customer_orders'] = array();
		$this->data['all_customer_orders'] = array();
		$this->data['all_customer_orders_grouped'] = array();
		$this->data['all_customer_orders_filter_label'] = '';

		if($this->input->post('select_date')) {
			$this->data['selected_date'] = $this->normalizeDateInput($this->input->post('select_date'));
		}

		if($this->input->post('select_date_from')) {
			$this->data['selected_date_from'] = $this->normalizeDateInput($this->input->post('select_date_from'));
		}

		if($this->input->post('select_date_to')) {
			$this->data['selected_date_to'] = $this->normalizeDateInput($this->input->post('select_date_to'));
		}

		if(!empty($this->data['selected_date_from']) && !empty($this->data['selected_date_to']) && $this->data['selected_date_from'] > $this->data['selected_date_to']) {
			$temp = $this->data['selected_date_from'];
			$this->data['selected_date_from'] = $this->data['selected_date_to'];
			$this->data['selected_date_to'] = $temp;
		}

		if($this->input->post('select_customer')) {
			$selected_customer = $this->input->post('select_customer');
			$explode_customer = explode('||', $selected_customer);
			$customer_name = isset($explode_customer[0]) ? $explode_customer[0] : '';
			$customer_phone = isset($explode_customer[1]) ? $explode_customer[1] : '';
			$this->data['selected_customer'] = $selected_customer;
			$this->data['customer_orders'] = $this->model_reports->getCustomerOrders($customer_name, $customer_phone);
		}

		if($this->input->post('select_group')) {
			$selected_group = (int) $this->input->post('select_group');
			$this->data['selected_group'] = $selected_group;
			$group_data = $this->model_groups->getGroupData($selected_group);
			$this->data['selected_group_name'] = isset($group_data['group_name']) ? $group_data['group_name'] : '';
			$this->data['group_sales'] = $this->model_reports->getGroupSales(
				$today_year,
				$selected_group,
				null,
				$this->data['selected_date']
			);
		}

		$this->data['all_customer_orders'] = $this->model_reports->getAllCustomerOrders(
			$today_year,
			$this->data['selected_date'],
			$this->data['selected_date_from'],
			$this->data['selected_date_to']
		);
		$this->data['all_customer_orders_grouped'] = $this->groupOrdersByCustomer($this->data['all_customer_orders']);

		if(!empty($this->data['selected_date_from']) && !empty($this->data['selected_date_to'])) {
			$this->data['all_customer_orders_filter_label'] = 'Date Range: '.date('m/d/y', strtotime($this->data['selected_date_from'])).' to '.date('m/d/y', strtotime($this->data['selected_date_to']));
		}
		else if(!empty($this->data['selected_date'])) {
			$this->data['all_customer_orders_filter_label'] = 'Date: '.date('m/d/y', strtotime($this->data['selected_date']));
		}
		else {
			$this->data['all_customer_orders_filter_label'] = 'Year: '.$today_year;
		}

		$sales_reference_ts = time();
		if(!empty($this->data['selected_date'])) {
			$selected_ts = strtotime($this->data['selected_date']);
			if($selected_ts !== false) {
				$sales_reference_ts = $selected_ts;
			}
		}
		else {
			$sales_reference_ts = strtotime($today_year . '-' . date('m') . '-01');
		}

		$sales_month = (int) date('m', $sales_reference_ts);
		$sales_year = (int) date('Y', $sales_reference_ts);
		$this->data['monthly_sales'] = $this->model_reports->getMonthlyPaidSales($sales_year, $sales_month);
		$this->data['sales_month_name'] = strtolower(date('F', $sales_reference_ts));
		$this->data['sales_year'] = $sales_year;

		$final_parking_data = array();
		foreach ($parking_data as $k => $v) {
			
			if(count($v) > 1) {
				$total_amount_earned = array();
				foreach ($v as $k2 => $v2) {
					if($v2) {
						$total_amount_earned[] = $v2['gross_amount'];						
					}
				}
				$final_parking_data[$k] = array_sum($total_amount_earned);	
			}
			else {
				$final_parking_data[$k] = 0;	
			}
			
		}
		
		$this->data['selected_year'] = $today_year;
		$this->data['company_currency'] = $this->company_currency();
		$this->data['results'] = $final_parking_data;
		$this->data['customer_summary'] = $this->model_reports->getAllCustomerSummary($today_year);

		$this->render_template('reports/index', $this->data);
	}

	private function normalizeDateInput($value)
	{
		$value = trim((string) $value);
		if($value === '') {
			return '';
		}

		$formats = array('Y-m-d', 'm/d/y', 'm/d/Y');
		foreach($formats as $format) {
			$date = DateTime::createFromFormat($format, $value);
			if($date && $date->format($format) === $value) {
				return $date->format('Y-m-d');
			}
		}

		$timestamp = strtotime($value);
		if($timestamp !== false) {
			return date('Y-m-d', $timestamp);
		}

		return '';
	}

	private function groupOrdersByCustomer($orders)
	{
		$grouped = array();
		foreach($orders as $order) {
			$name = isset($order['customer_name']) ? trim((string) $order['customer_name']) : '';
			$phone = isset($order['customer_phone']) ? trim((string) $order['customer_phone']) : '';
			$key = strtolower($name.'||'.$phone);

			if(!isset($grouped[$key])) {
				$grouped[$key] = array(
					'customer_name' => $name,
					'customer_phone' => $phone,
					'orders' => array(),
					'total_amount' => 0,
				);
			}

			$grouped[$key]['orders'][] = $order;
			$grouped[$key]['total_amount'] += (float) $order['net_amount'];
		}

		return array_values($grouped);
	}

	public function printStaffSalesOrders()
	{
		if(!in_array('viewReports', $this->permission)) {
			redirect('dashboard', 'refresh');
		}

		$user_id = (int) $this->input->get('user_id');
		$year = (int) $this->input->get('year');
		$selected_date = trim((string) $this->input->get('date'));

		if($user_id <= 0) {
			redirect('reports', 'refresh');
		}

		if($year <= 0) {
			$year = (int) date('Y');
		}

		if($selected_date !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $selected_date)) {
			$selected_date = '';
		}

		$report_data = $this->model_reports->getStaffSalesOrders($user_id, $year, $selected_date);
		if(empty($report_data['staff'])) {
			redirect('reports', 'refresh');
		}

		echo $this->generateStaffSalesReportHtml($report_data, $year, $selected_date);
	}

	private function generateStaffSalesReportHtml($report_data, $year, $selected_date)
	{
		$staff = $report_data['staff'];
		$orders = $report_data['orders'];
		$currency = $this->company_currency();
		$display_currency = html_entity_decode((string) $currency, ENT_QUOTES, 'UTF-8');

		$staff_name = trim((string) $staff['firstname'].' '.(string) $staff['lastname']);
		if($staff_name === '') {
			$staff_name = (string) $staff['username'];
		}

		$filter_label = !empty($selected_date)
			? ('Date: '.date('d-m-Y', strtotime($selected_date)))
			: ('Year: '.(int) $year);

		$html = '<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Staff Sales Orders Report</title>
  <link rel="stylesheet" href="'.base_url('assets/bower_components/bootstrap/dist/css/bootstrap.min.css').'">
  <link rel="stylesheet" href="'.base_url('assets/bower_components/font-awesome/css/font-awesome.min.css').'">
  <style>
		body { font-size: 12px; font-family: "Segoe UI", Tahoma, Arial, sans-serif; margin: 16px; background: #f5f7fa; color: #1f2937; }
		.actions { margin-bottom: 12px; }
		.actions .btn { margin-right: 8px; }
		.paper { background: #fff; border: 1px solid #d9e2ec; box-shadow: 0 1px 6px rgba(15, 23, 42, 0.08); }
		.report-header { border-bottom: 2px solid #1f6fa8; padding: 14px 16px; margin-bottom: 0; background: linear-gradient(180deg, #f9fcff 0%, #f5f9fd 100%); }
		.report-title { margin: 0 0 8px 0; font-size: 22px; color: #104d74; font-weight: 700; }
		.summary-grid { display: table; width: 100%; }
		.summary { margin: 0; font-size: 12px; display: table-cell; width: 33.33%; }
		.report-table-wrap { padding: 0 14px 14px; }
		.orders-table, .item-table { width: 100%; border-collapse: collapse; }
		.orders-table { table-layout: fixed; }
		.orders-table th, .orders-table td { border: 1px solid #d3dde8; padding: 7px; vertical-align: top; }
		.orders-table thead th { background: #eef5fb; color: #113b5b; font-weight: 700; }
		.orders-table tbody tr:nth-child(even) { background: #fbfdff; }
		.item-table { margin-top: 5px; }
		.item-table th, .item-table td { border: 1px solid #e3eaf1; padding: 4px 6px; font-size: 11px; }
		.item-table th { background: #f8fbff; color: #334e68; }
		.total-row th { background: #f1f7fd; font-size: 13px; }
    .text-right { text-align: right; }
    .muted { color: #777; }
    @media print {
      .no-print { display: none; }
			body { margin: 0; background: #fff; }
			.paper { box-shadow: none; border: none; }
    }
  </style>
</head>
<body>

<div class="actions no-print">
  <button type="button" class="btn btn-primary" onclick="window.print();"><i class="fa fa-print"></i> Print</button>
  <a href="'.base_url('reports').'" class="btn btn-default">Back to Reports</a>
</div>

<div class="paper">
<div class="report-header">
	<h2 class="report-title">Sales Staff Orders Report</h2>
	<div class="summary-grid">
		<p class="summary"><strong>Sales Staff:</strong> '.htmlspecialchars($staff_name, ENT_QUOTES, 'UTF-8').'</p>
		<p class="summary"><strong>Filter:</strong> '.htmlspecialchars($filter_label, ENT_QUOTES, 'UTF-8').'</p>
		<p class="summary"><strong>Total Orders:</strong> '.count($orders).'</p>
	</div>
</div>

<div class="report-table-wrap">
<table class="orders-table">
  <thead>
    <tr>
      <th style="width:14%">Order Slip No</th>
      <th style="width:14%">Date / Time</th>
      <th style="width:18%">Customer</th>
      <th style="width:14%">Phone</th>
      <th style="width:30%">Items Ordered</th>
      <th style="width:10%" class="text-right">Amount</th>
    </tr>
  </thead>
  <tbody>';

		if(empty($orders)) {
			$html .= '<tr><td colspan="6" class="text-center">No orders found for this staff using the selected filter.</td></tr>';
		}
		else {
			$total_amount = 0;
			foreach($orders as $order) {
				$total_amount += (float) $order['net_amount'];

				$total_ordered_items = 0;
				if(!empty($order['items'])) {
					foreach($order['items'] as $item) {
						$total_ordered_items += (float) $item['qty'];
					}
				}

				$ordered_label = floor($total_ordered_items) == $total_ordered_items
					? (string) ((int) $total_ordered_items)
					: number_format($total_ordered_items, 2);
				$item_html = '<strong>Ordered:</strong> '.htmlspecialchars($ordered_label, ENT_QUOTES, 'UTF-8').' items';

				$html .= '<tr>'
					.'<td>'.htmlspecialchars((string) $order['bill_no'], ENT_QUOTES, 'UTF-8').'</td>'
					.'<td>'.date('d-m-Y h:i a', (int) $order['date_time']).'</td>'
					.'<td>'.htmlspecialchars((string) $order['customer_name'], ENT_QUOTES, 'UTF-8').'</td>'
					.'<td>'.htmlspecialchars((string) $order['customer_phone'], ENT_QUOTES, 'UTF-8').'</td>'
					.'<td>'.$item_html.'</td>'
					.'<td class="text-right">'.htmlspecialchars($display_currency, ENT_QUOTES, 'UTF-8').' '.number_format((float) $order['net_amount'], 2).'</td>'
				.'</tr>';
			}

			$html .= '<tr class="total-row">'
				.'<th colspan="5" class="text-right">Total</th>'
				.'<th class="text-right">'.htmlspecialchars($display_currency, ENT_QUOTES, 'UTF-8').' '.number_format($total_amount, 2).'</th>'
			.'</tr>';
		}

		$html .= '</tbody>
</table>
</div>
</div>

</body>
</html>';

		return $html;
	}
}	