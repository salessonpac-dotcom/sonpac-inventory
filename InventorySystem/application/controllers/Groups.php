<?php 

class Groups extends Admin_Controller 
{
	public function __construct()
	{
		parent::__construct();

		$this->not_logged_in();

		$this->data['page_title'] = 'Groups';
		

		$this->load->model('model_groups');
	}

	/* 
	* It redirects to the manage group page
	* As well as the group data is also been passed to display on the view page
	*/
	public function index()
	{

		if(!in_array('viewGroup', $this->permission)) {
			redirect('dashboard', 'refresh');
		}

		$groups_data = $this->model_groups->getGroupData();
		$this->data['groups_data'] = $groups_data;

		$this->render_template('groups/index', $this->data);
	}	

	/*
	* If the validation is not valid, then it redirects to the create page.
	* If the validation is for each input field is valid then it inserts the data into the database 
	* and it stores the operation message into the session flashdata and display on the manage group page
	*/
	public function create()
	{

		if(!in_array('createGroup', $this->permission)) {
			redirect('dashboard', 'refresh');
		}

		$this->form_validation->set_rules('group_name', 'Group name', 'required');

        if ($this->form_validation->run() == TRUE) {
            // true case
            $permission = serialize($this->input->post('permission'));
			$group_name = trim($this->input->post('group_name'));
            
        	$data = array(
				'group_name' => $group_name,
        		'permission' => $permission
        	);

        	$create = $this->model_groups->create($data);
        	if($create == true) {
			$this->session->set_flashdata('group_success', 'Group "'.$group_name.'" was created successfully.');
        		redirect('groups/', 'refresh');
        	}
        	else {
			$this->session->set_flashdata('group_error', 'Unable to create the group right now.');
        		redirect('groups/create', 'refresh');
        	}
        }
        else {
            // false case
            $this->render_template('groups/create', $this->data);
        }	
	}

	/*
	* If the validation is not valid, then it redirects to the edit group page 
	* If the validation is successfully then it updates the data into the database 
	* and it stores the operation message into the session flashdata and display on the manage group page
	*/
	public function edit($id = null)
	{

		if(!in_array('updateGroup', $this->permission)) {
			redirect('dashboard', 'refresh');
		}

		if($id) {

			$this->form_validation->set_rules('group_name', 'Group name', 'required');

			if ($this->form_validation->run() == TRUE) {
	            // true case
	            $group_data = $this->model_groups->getGroupData($id);
	            if(empty($group_data)) {
	            	$this->session->set_flashdata('group_error', 'Group not found.');
	            	redirect('groups/', 'refresh');
	            }

	            $permission = serialize($this->input->post('permission'));
	            $group_name = trim($this->input->post('group_name'));

	            if($group_name === trim($group_data['group_name']) && $permission === $group_data['permission']) {
	            	redirect('groups/edit/'.$id, 'refresh');
	            }
	            
	        	$data = array(
	        		'group_name' => $group_name,
	        		'permission' => $permission
	        	);

	        	$update = $this->model_groups->edit($data, $id);
	        	if($update == true) {
	        		$this->session->set_flashdata('group_success', 'Group "'.$group_name.'" was updated successfully.');
	        		redirect('groups/', 'refresh');
	        	}
	        	else {
	        		$this->session->set_flashdata('group_error', 'Unable to update the group right now.');
	        		redirect('groups/edit/'.$id, 'refresh');
	        	}
	        }
	        else {
	            // false case
	            $group_data = $this->model_groups->getGroupData($id);
				$this->data['group_data'] = $group_data;
				$this->render_template('groups/edit', $this->data);	
	        }	
		}
	}

	/*
	* It removes the removes information from the database 
	* and it stores the operation message into the session flashdata and display on the manage group page
	*/
	public function delete($id)
	{

		if(!in_array('deleteGroup', $this->permission)) {
			redirect('dashboard', 'refresh');
		}

		if($id) {
			if($this->input->post('confirm')) {

				$check = $this->model_groups->existInUserGroup($id);
				if($check == true) {
					$this->session->set_flashdata('group_error', 'This group is assigned to users and cannot be removed.');
	        		redirect('groups/', 'refresh');
				}
				else {
					$group_data = $this->model_groups->getGroupData($id);
					$delete = $this->model_groups->delete($id);
					if($delete == true) {
		        		$group_name = !empty($group_data['group_name']) ? $group_data['group_name'] : 'Group';
		        		$this->session->set_flashdata('group_success', $group_name.' was removed successfully.');
		        		redirect('groups/', 'refresh');
		        	}
		        	else {
		        		$this->session->set_flashdata('group_error', 'Unable to remove the group right now.');
		        		redirect('groups/delete/'.$id, 'refresh');
		        	}
				}	
			}	
			else {
				$this->data['id'] = $id;
				$this->render_template('groups/delete', $this->data);
			}	
		}
	}


}