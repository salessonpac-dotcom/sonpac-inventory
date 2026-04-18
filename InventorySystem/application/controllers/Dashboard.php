<?php 

class Dashboard extends Admin_Controller 
{
	public function __construct()
	{
		parent::__construct();

		$this->not_logged_in();

		$this->data['page_title'] = 'Dashboard';
		
		$this->load->model('model_products');
		$this->load->model('model_orders');
		$this->load->model('model_users');
		$this->load->model('model_stores');
	}

	/* 
	* It only redirects to the manage category page
	* It passes the total product, total paid orders, total users, and total stores information
	into the frontend.
	*/
	public function index()
	{
		$this->data['total_products'] = $this->model_products->countTotalProducts();
		$this->data['total_paid_orders'] = $this->model_orders->countTotalPaidOrders();
		$this->data['total_users'] = $this->model_users->countTotalUsers();
		$this->data['total_stores'] = $this->model_stores->countTotalStores();
		$this->data['company_currency'] = $this->company_currency();

		$low_threshold = 10;
		$high_threshold = 50;
		$this->data['stock_report'] = $this->model_products->getStockStatusSummary($low_threshold, $high_threshold);
		$this->data['low_stock_products'] = $this->model_products->getLowStockProducts(5, $low_threshold);
		$this->data['high_stock_products'] = $this->model_products->getHighStockProducts(5, $high_threshold);
		$this->data['stock_low_threshold'] = $low_threshold;
		$this->data['stock_high_threshold'] = $high_threshold;

		$current_year = date('Y');
		$current_month = date('m');
		$this->data['brief_sales_report'] = $this->model_orders->getBriefSalesReport($current_year, $current_month);
		$this->data['brief_sales_month_label'] = date('F Y');

		$user_id = $this->session->userdata('id');
		$is_admin = ($user_id == 1) ? true :false;

		$this->data['is_admin'] = $is_admin;
		$this->render_template('dashboard', $this->data);
	}
}