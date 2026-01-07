<?php

class Admin extends CI_Controller
{

	public function __construct()
	{
		parent::__construct();
		$this->load->helper('url_helper');
		$this->load->helper('url');
		$this->load->library('form_validation');
		$this->load->model('dream_model');
		$this->load->model('Front_model');
		$this->load->library('session');
		// Load file helper
		// $this->load->helper('file');
	}

	public function index()
	{
		if ($this->session->userdata('aid') == "") {
			redirect(base_url('admin/login'));
		}

		$this->load->view('admin/header');
		$this->load->view('admin/index');
		$this->load->view('admin/footer');
	}




	public function login()
	{
		$this->load->view("admin/pages/samples/login.php");
	}

	public function login_admin()
	{
		$login = array(

			'email' => $this->input->post('email'),
			'password' => md5($this->input->post('password'))

		);

		$data = $this->Front_model->login_admin($login['email'], $login['password']);
		if ($data) {
			$this->session->set_userdata('aid', $data['id']);
			$this->session->set_userdata('aemail', $data['email']);
			$this->session->set_userdata('aname', $data['name']);
			$this->session->set_userdata('aimg', $data['img']);

			redirect(base_url('admin/index'));
		} else {
			$this->session->set_flashdata('error_msg', 'Email Id And Password Wrong..');
			redirect(base_url('admin/login'));
		}
	}



	public function logout()
	{

		$this->session->sess_destroy();
		redirect(base_url() . 'admin/login', 'refresh');
	}








	public function get_all_logos()
	{


		if ($this->session->userdata('aid') == "") {
			redirect(base_url('admin/login'));
		}

		$data['logos']  = $this->db->get('slider_logo')->result();


		$this->load->view("admin/header.php");
		$this->load->view("admin/pages/tables/logos.php", $data);
		$this->load->view("admin/footer.php");
	}
	public function get_all_services()
	{


		if ($this->session->userdata('aid') == "") {
			redirect(base_url('admin/login'));
		}

		$data['services']  = $this->db->get('services')->result();


		$this->load->view("admin/header.php");
		$this->load->view("admin/pages/tables/services.php", $data);
		$this->load->view("admin/footer.php");
	}

	public function get_all_solution()
	{


		if ($this->session->userdata('aid') == "") {
			redirect(base_url('admin/login'));
		}

		$data['solution']  = $this->db->get('solution')->result();


		$this->load->view("admin/header.php");
		$this->load->view("admin/pages/tables/solution.php", $data);
		$this->load->view("admin/footer.php");
	}


	public function create_blog()
	{
		if ($this->session->userdata('aid') == "") {
			redirect(base_url('admin/login'));
		}

		$this->load->helper('form');
		$this->load->library('form_validation');

		$this->form_validation->set_rules('bg_title', 'bg_title', 'required');
		$this->form_validation->set_rules('bg_content', 'bg_content', 'required');

		if ($this->form_validation->run() === FALSE) {

			$this->load->view("admin/header.php");
			$this->load->view("admin/pages/forms/add_blog.php");
			$this->load->view("admin/footer.php");
		} else {

			$blog_image = "";
			$image_exts = array("tif", "jpg", "gif", "png", "jpeg", "webp", "png");

			/* ---------------- IMAGE UPLOAD ---------------- */
			if (!empty($_FILES['image']['name'])) {

				$path_parts = pathinfo($_FILES["image"]["name"]);
				$ext = strtolower($path_parts['extension']);

				if (in_array($ext, $image_exts)) {

					$config['upload_path']   = './uploads/';
					$config['allowed_types'] = 'gif|jpg|jpeg|png|webp';
					$config['overwrite']     = TRUE;

					// ❌ file_name set નથી → ORIGINAL NAME જ save થશે

					$this->load->library('upload', $config);

					if (!$this->upload->do_upload('image')) {

						$error = $this->upload->display_errors('<div class="alert alert-danger">', '</div>');
						$this->session->set_flashdata('error_msg', $error);
					} else {

						$upload_data = $this->upload->data();

						// ⭐ ORIGINAL NAME STORE
						$blog_image = $upload_data['orig_name'];
					}
				} else {
					$this->session->set_flashdata('error_msg', 'Invalid Image Extension');
				}
			}

			/* ---------------- INSERT DATA ---------------- */
			$data = array();

			$data['bg_title']       = $this->input->post('bg_title');
			$data['bg_excerpt']     = $this->input->post('bg_excerpt');
			$data['bg_content']     = strip_tags($this->input->post('bg_content'));
			$data['bg_create_date'] = $this->input->post('bg_create_date');
			$data['title']          = $this->input->post('title');
			$data['keyworld']       = $this->input->post('keyworld');


			$data['description']    = strip_tags($this->input->post('description'));

			$data['image'] = $blog_image;

			if ($this->db->insert('blog', $data)) {

				$this->session->set_flashdata('success_msg', 'Successfully inserted');
				redirect(base_url('admin/get_all_blogs'));
			} else {

				$this->session->set_flashdata('error_msg', 'Database Error');
				redirect(base_url('admin/create_blog'));
			}
		}
	}


	public function edit_blog($id)
	{
		if ($this->session->userdata('aid') == "") {
			redirect(base_url('admin/login'));
		}

		// Fetch old record
		$data['blog'] = $this->db->get_where('blog', ['id' => $id])->row();

		if (empty($data['blog'])) {
			$this->session->set_flashdata('error_msg', 'Blog not found!');
			redirect(base_url('admin/get_all_blogs'));
		}

		// Validation
		$this->form_validation->set_rules('bg_title', 'Blog Title', 'required');
		$this->form_validation->set_rules('bg_content', 'Blog Content', 'required');

		if ($this->input->method() === 'post') {

			if ($this->form_validation->run() === FALSE) {
				$this->session->set_flashdata('error_msg', validation_errors());
				redirect(base_url('admin/edit_blog/' . $id));
			}

			// Keep old image
			$blog_image = $data['blog']->image;

			// If new image uploaded
			if (!empty($_FILES['image']['name'])) {

				$config['upload_path']   = './uploads/';
				$config['allowed_types'] = 'jpg|jpeg|png|gif|webp';
				$config['file_name']     = $_FILES['image']['name']; // ORIGINAL NAME
				$config['overwrite']     = TRUE;

				$this->load->library('upload', $config);
				$this->upload->initialize($config);

				if ($this->upload->do_upload('image')) {
					$upload_data = $this->upload->data();
					$blog_image  = $upload_data['orig_name'];   // ORIGINAL name store
				} else {
					$this->session->set_flashdata('error_msg', $this->upload->display_errors());
					redirect(base_url('admin/edit_blog/' . $id));
				}
			}

			// Update data
			$updateData = [
				'bg_title'       => $this->input->post('bg_title'),
				'bg_excerpt'     => $this->input->post('bg_excerpt'),
				'bg_content'     => strip_tags($this->input->post('bg_content')),
				'bg_create_date' => $this->input->post('bg_create_date'),
				'title'          => $this->input->post('title'),
				'keyworld'       => $this->input->post('keyworld'),
				'description'    => strip_tags($this->input->post('description')),
				'image'          => $blog_image
			];

			// Run update
			$this->db->where('id', $id);
			$updated = $this->db->update('blog', $updateData);

			if ($updated) {
				$this->session->set_flashdata('success_msg', 'Blog updated successfully!');
			} else {
				$this->session->set_flashdata('error_msg', 'Update failed!');
			}

			redirect(base_url('admin/get_all_blogs'));
		}

		// Load view
		$this->load->view('admin/header');
		$this->load->view('admin/pages/forms/edit_blog', $data);
		$this->load->view('admin/footer');
	}



	public function get_all_blogs()
	{


		if ($this->session->userdata('aid') == "") {
			redirect(base_url('admin/login'));
		}

		$data['blogs']  = $this->db->get('blog')->result();


		$this->load->view("admin/header.php");
		$this->load->view("admin/pages/tables/blogs.php", $data);
		$this->load->view("admin/footer.php");
	}



	public function delete_blog()
	{
		if ($this->session->userdata('aid') == "") {
			redirect(base_url('admin/login'));
		}

		$id = $this->uri->segment(3);

		if (empty($id)) {
			show_404();
		}

		$this->db->where('id', $id);
		if ($this->db->delete('blog')) {
			$this->session->set_flashdata('success_msg', 'Successfully Deleted');
			redirect(base_url('admin/get_all_blogs'));
		} else {
			$this->session->set_flashdata('success_msg', 'Database Error');
			redirect(base_url('admin/get_all_blogs'));
		}
	}




	public function edit_services()
	{
		if ($this->session->userdata('aid') == "") {
			redirect(base_url('admin/login'));
		}

		$this->load->helper('form');
		$this->load->library('form_validation');

		$id = $this->uri->segment(3);

		if (empty($id)) {
			show_404();
		}

		$data['services'] = $this->Front_model->get_services_by_id($id);

		$this->form_validation->set_rules('title', 'Title', 'required');

		if ($this->form_validation->run() === FALSE) {
			$this->load->view("admin/header.php");
			$this->load->view("admin/pages/forms/edit_services.php", $data);
			$this->load->view("admin/footer.php");
		} else {

			$services = $this->Front_model->get_services_by_id($id);

			$servicespdf = $services->pdf;
			$image_exts = array("tif", "jpg", "gif", "png", "pdf");

			//Get Extension of file
			if ($_FILES['pdf']['name']) {
				$path_parts = pathinfo($_FILES["pdf"]["name"]);
				$ext = $path_parts['extension'];
				if (in_array($ext, $image_exts)) {

					$config['upload_path'] = './assets/pdf';
					$config['allowed_types'] = 'gif|jpg|png|pdf';
					$config['file_name'] = uniqid();
					$config['overwrite'] = TRUE;
					$config['max_size'] = '50000';
					$config['max_width'] = '40000';
					$config['max_height'] = '40000';

					//Load Upload Library
					$this->load->library('upload', $config);
					if (!$this->upload->do_upload('pdf')) {
						$error = array('error' => $this->upload->display_errors('<div class="alert alert-danger">', '</div>'));
						$this->session->set_flashdata('error_msg', $error['error']);
					} else {

						$upload_data = $this->upload->data();
						$servicespdf = $upload_data['file_name'];
					}
				} else {
					$this->session->set_flashdata('error_msg', 'Invalid Image Extension');
				}
			}

			// Make DB Query
			$data = array();

			$data['title'] = $this->input->post('title');
			$data['description'] = $this->input->post('description');
			$data['pdf'] = $servicespdf;

			if ($this->Front_model->update_services($data, $id)) {
				$this->session->set_flashdata('success_msg', 'Successfully inserted');
				redirect(base_url('admin/get_all_services'));
			} else {
				$this->session->set_flashdata('error_msg', 'Database Error');
				redirect(base_url('admin/get_all_services'));
			}
		}
	}

	public function edit_solution()
	{
		if ($this->session->userdata('aid') == "") {
			redirect(base_url('admin/login'));
		}

		$this->load->helper('form');
		$this->load->library('form_validation');

		$id = $this->uri->segment(3);

		if (empty($id)) {
			show_404();
		}

		$dataa['solution'] = $this->Front_model->get_solution_by_id($id);

		$this->form_validation->set_rules('name', 'Name', 'required');

		if ($this->form_validation->run() === FALSE) {
			$this->load->view("admin/header.php");
			$this->load->view("admin/pages/forms/edit_solution.php", $dataa);
			$this->load->view("admin/footer.php");
		} else {

			$services = $this->Front_model->get_solution_by_id($id);

			$first_image = $services->first_image;
			if ($_FILES['first_image']['name'] != "") {
				$config['upload_path']          = './uploads/solution/';
				$config['allowed_types']        = 'gif|jpg|png|jpeg';
				$config['file_name'] = uniqid();
				$config['max_size']             = 100000;
				$config['max_width']            = 200000;
				$config['max_height']           = 100000;

				$this->load->library('upload', $config);

				if (!$this->upload->do_upload('first_image')) {
					$error = array('error' => $this->upload->display_errors());
					$this->session->set_flashdata('error_msg', $error['error']);
					redirect('admin/get_all_solution');
				} else {
					//$data = array('upload_data' => $this->upload->data());
					$first_image = $this->upload->data('file_name');
				}
			}


			$second_image = $services->second_image;
			if ($_FILES['second_image']['name'] != "") {
				$config['upload_path']          = './uploads/solution/';
				$config['allowed_types']        = 'gif|jpg|png|jpeg';
				$config['file_name'] = uniqid();
				$config['max_size']             = 100000;
				$config['max_width']            = 200000;
				$config['max_height']           = 100000;

				$this->load->library('upload', $config);

				if (!$this->upload->do_upload('second_image')) {
					$error = array('error' => $this->upload->display_errors());
					$this->session->set_flashdata('error_msg', $error['error']);
					redirect('admin/get_all_solution');
				} else {
					//$data = array('upload_data' => $this->upload->data());
					$second_image = $this->upload->data('file_name');
				}
			}

			$third_image = $services->third_image;
			if ($_FILES['third_image']['name'] != "") {
				$config['upload_path']          = './uploads/solution/';
				$config['allowed_types']        = 'gif|jpg|png|jpeg';
				$config['file_name'] = uniqid();
				$config['max_size']             = 100000;
				$config['max_width']            = 200000;
				$config['max_height']           = 100000;

				$this->load->library('upload', $config);

				if (!$this->upload->do_upload('third_image')) {
					$error = array('error' => $this->upload->display_errors());
					$this->session->set_flashdata('error_msg', $error['error']);
					redirect('admin/get_all_solution');
				} else {
					//$data = array('upload_data' => $this->upload->data());
					$third_image = $this->upload->data('file_name');
				}
			}

			$four_image = $services->four_image;;
			if ($_FILES['four_image']['name'] != "") {
				$config['upload_path']          = './uploads/solution/';
				$config['allowed_types']        = 'gif|jpg|png|jpeg';
				$config['file_name'] = uniqid();
				$config['max_size']             = 100000;
				$config['max_width']            = 200000;
				$config['max_height']           = 100000;

				$this->load->library('upload', $config);

				if (!$this->upload->do_upload('four_image')) {
					$error = array('error' => $this->upload->display_errors());
					$this->session->set_flashdata('error_msg', $error['error']);
					redirect('admin/get_all_solution');
				} else {
					//$data = array('upload_data' => $this->upload->data());
					$four_image = $this->upload->data('file_name');
				}
			}


			$data['name'] = $this->input->post('name');
			$data['cname'] = $this->input->post('cname');
			$data['name_id'] = str_replace(" ", "_", $data['name']);

			$data['first_title'] = $this->input->post('first_title');
			$data['first_paragraph'] = $this->input->post('first_paragraph');
			$data['first_image'] = $first_image;

			$data['center_title'] = $this->input->post('center_title');
			$data['center_paragraph'] = $this->input->post('center_paragraph');


			$data['second_title'] = $this->input->post('second_title');
			$data['second_paragraph'] = $this->input->post('second_paragraph');
			$data['second_image'] = $second_image;

			$data['third_title'] = $this->input->post('third_title');
			$data['third_paragraph'] = $this->input->post('third_paragraph');
			$data['third_image'] = $third_image;

			$data['four_title'] = $this->input->post('four_title');
			$data['four_paragraph'] = $this->input->post('four_paragraph');
			$data['four_image'] = $four_image;

			$data['title'] = $this->input->post('title');
			$data['keyworld'] = $this->input->post('keyworld');
			$data['description'] = $this->input->post('description');

			if ($this->Front_model->update_solution($data, $id)) {
				$this->session->set_flashdata('success_msg', 'Successfully Updated');
				redirect(base_url('admin/get_all_solution'));
			} else {
				$this->session->set_flashdata('error_msg', 'Database Error');
				redirect(base_url('admin/get_all_solution'));
			}
		}
	}

	public function delete_solution()
	{
		if ($this->session->userdata('aid') == "") {
			redirect(base_url('admin/login'));
		}

		$id = $this->uri->segment(3);

		if (empty($id)) {
			show_404();
		}

		$this->db->where('id', $id);
		if ($this->db->delete('solution')) {
			$this->session->set_flashdata('success_msg', 'Successfully Deleted');
			redirect(base_url('admin/get_all_solution'));
		} else {
			$this->session->set_flashdata('success_msg', 'Database Error');
			redirect(base_url('admin/get_all_solution'));
		}
	}






	public function delete_logo()
	{
		if ($this->session->userdata('aid') == "") {
			redirect(base_url('admin/login'));
		}

		$id = $this->uri->segment(3);

		if (empty($id)) {
			show_404();
		}

		$this->db->where('id', $id);
		if ($this->db->delete('slider_logo')) {
			$this->session->set_flashdata('success_msg', 'Successfully Deleted');
			redirect(base_url('admin/get_all_logos'));
		} else {
			$this->session->set_flashdata('success_msg', 'Database Error');
			redirect(base_url('admin/get_all_logos'));
		}
	}


	public function forgot_pass()
	{

		header('Content-Type: application/json');

		$email = $this->input->post('email');



		$result = array();



		$user = $this->db->get_where('user', array('email' => $email), 1)->row();



		if ($user->email != "") {

			$data = array();

			$new_pass = uniqid();

			$data['password'] = md5($new_pass);



			$this->db->where('email', $email);

			$this->db->update('user', $data);



			//Send Email

			$message = "<h1>Hello " . $user->email . "</h1>";

			$message .= "<h1>Your password reset was Successful. New Pass: " . $new_pass . "</h1>";





			$this->load->library('email');



			// Mail config

			$to = $user->email;

			$from = "info@gst.com";

			$fromName = "The LoveGrass Team";

			$mailSubject = "Password Reset Success";



			$config['mailtype'] = 'html';

			$this->email->initialize($config);

			$this->email->to($to);

			$this->email->from($from, $fromName);

			$this->email->subject($mailSubject);

			$this->email->message($message);



			// Send email & return status

			$send = $this->email->send();



			if ($send) {

				$result['status'] = 1;

				$result['msg'] = "Password Changed";

				$result['new_pass'] = $new_pass;



				echo json_encode($result);
			} else {

				$result['status'] = 0;

				$result['msg'] = "Mail Sent Error";

				$result['new_pass'] = $new_pass;



				echo json_encode($result);
			}
		} else {

			$result['status'] = 0;

			$result['msg'] = "invalid Email";



			echo json_encode($result);
		}
	}



	public function change_password()

	{

		if ($this->session->userdata('aid') == "") {
			redirect(base_url('admin/login'));
		}

		$id = $this->session->userdata('aid');

		if (empty($id)) {
			show_404();
		}

		$this->load->helper('form');
		$this->load->library('form_validation');

		$data['users'] = $this->Front_model->get_admin_by_id($id);

		$this->form_validation->set_rules('password', 'password', 'required');
		$this->form_validation->set_rules('npassword', 'npassword', 'required');
		$this->form_validation->set_rules('cpassword', 'cpassword', 'required');

		if ($this->form_validation->run() === FALSE) {
			$this->load->view("admin/header.php");
			$this->load->view("admin/pages/forms/change_password.php", $data);
			$this->load->view("admin/footer.php");
		} else {

			$data['profile'] = $this->Front_model->get_user($id);





			$password = md5($this->input->post('password'));

			$npassword = md5($this->input->post('npassword'));

			$cpassword = md5($this->input->post('cpassword'));



			if ($npassword == $cpassword) {

				$password_check = $this->Front_model->password_check_admin($password, $id);



				if ($password_check) {

					$this->Front_model->change_pass_admin($npassword, $id);

					$this->session->set_flashdata('success_msg', 'successfully Changed');
					redirect(base_url('admin/change_password'));
				} else {

					$this->session->set_flashdata('error_msg', 'Wrong Old password');
					redirect(base_url('admin/change_password'));
				}
			} else {

				$this->session->set_flashdata('error_msg', 'New Password And Confirm Password Not Match..');
				redirect(base_url('admin/change_password'));
			}
		}
	}

	public function update_profile()
	{
		if ($this->session->userdata('aid') == "") {
			redirect(base_url('admin/login'));
		}

		$id = $this->uri->segment(3);

		if (empty($id)) {
			show_404();
		}

		$this->load->helper('form');
		$this->load->library('form_validation');

		$data['users'] = $this->Front_model->get_user_by_id($id);

		$this->form_validation->set_rules('fname', 'FirstName', 'required');
		$this->form_validation->set_rules('email', 'Email', 'required');

		if ($this->form_validation->run() === FALSE) {
			$this->load->view("admin/header.php");
			$this->load->view("admin/pages/forms/edit_user.php", $data);
			$this->load->view("admin/footer.php");
		} else {

			$user = array(

				'number' => $this->input->post('number'),

				'fname' => $this->input->post('fname'),

				'gender' => $this->input->post('gender'),

				'email' => $this->input->post('email'),

				'bdate' => $this->input->post('bdate'),

				'location' => $this->input->post('location'),

				'id' => $id

			);

			if ($this->input->post('password') != "") {
				$user['password'] = md5($this->input->post('password'));
			}


			$profile_pic = "";

			if (isset($_FILES['profile_pic']['name'])) {

				$image_exts = array("tif", "jpg", "gif", "png");

				//Get Extension of file

				$path_parts = pathinfo($_FILES["profile_pic"]["name"]);

				$ext = $path_parts['extension'];



				if (in_array($ext, $image_exts)) {



					$config['upload_path'] = './uploads/profile_pics/';

					$config['allowed_types'] = 'gif|jpg|png';

					$config['file_name'] = uniqid();

					$config['overwrite'] = TRUE;

					$config['max_size'] = '5000';

					$config['max_width'] = '4000';

					$config['max_height'] = '4000';



					//Load Upload Library

					$this->load->library('upload', $config);



					if (!$this->upload->do_upload('profile_pic')) {

						$error = array('error' => $this->upload->display_errors('<div class="alert alert-danger">', '</div>'));

						$this->session->set_flashdata('message', $error['error']);



						$this->session->set_flashdata('error_msg', 'Invalid Image');
					} else {



						$upload_data = $this->upload->data();

						$profile_pic = $upload_data['file_name'];
					}
				} else {

					$this->session->set_flashdata('error_msg', 'Invalid Image Extension');
				}
			}

			if ($profile_pic != "") {
				$user['profile_pic'] = $profile_pic;
			}


			// Make Database Post

			$reg = $this->Front_model->update_user($user, $user['id']);

			$this->session->set_flashdata('success_msg', 'Successfully Update');

			redirect(base_url('admin/user'));
		}
	}

	public function admin_profile()
	{
		if ($this->session->userdata('aid') == "") {
			redirect(base_url('admin/login'));
		}

		$id = $this->session->userdata('aid');

		if (empty($id)) {
			show_404();
		}

		$this->load->helper('form');
		$this->load->library('form_validation');

		$data['users'] = $this->Front_model->get_admin_by_id($id);

		$this->form_validation->set_rules('name', 'Name', 'required');
		$this->form_validation->set_rules('email', 'Email', 'required');

		if ($this->form_validation->run() === FALSE) {
			$this->load->view("admin/header.php");
			$this->load->view("admin/pages/forms/profile.php", $data);
			$this->load->view("admin/footer.php");
		} else {

			$user = array(


				'name' => $this->input->post('name'),

				'email' => $this->input->post('email'),

				'id' => $id

			);

			// Make Database Post

			$reg = $this->Front_model->update_admin($user, $user['id']);

			$this->session->set_flashdata('success_msg', 'Successfully Update');

			redirect(base_url('admin/admin_profile'));
		}
	}
	public function add_logo()
	{

		$this->load->view("admin/header.php");
		$this->load->view("admin/pages/forms/add_logo.php");
		$this->load->view("admin/footer.php");
	}

	public function uploadlogo()
	{


		$config['upload_path'] = './assets/logo';

		$config['allowed_types'] = 'gif|jpg|png|jpeg'; // allowed types that is mention
		$config['file_name'] = uniqid();
		$config['max_size'] = '100000';
		$config['max_width']  = '10000';
		$config['max_height']  = '10000';
		$config['overwrite'] = true;

		$this->load->library('upload', $config);

		if (! $this->upload->do_upload('logo')) {
			$error = $this->upload->display_errors(); // display the errors

			$this->session->set_flashdata('error_msg', $error);

			redirect(base_url('admin/add_logo'));
		} else {
			$data = array(

				'logo' => $this->upload->data('file_name'),
			);

			$this->db->insert('slider_logo', $data);
			$this->session->set_flashdata('success_msg', ' Successfull Add...');

			redirect(base_url('admin/add_logo'));
		}
	}
	public function add_category()
	{
		if ($this->session->userdata('aid') == "") {
			redirect(base_url('admin/login'));
		}

		$id = $this->session->userdata('aid');

		if (empty($id)) {
			show_404();
		}

		if ($this->input->post('cname')) {
			$cname = $this->input->post('cname');
			$shortname = str_replace(' ', '_', $this->input->post('cname'));
			$data['cname'] = $cname;
			$data['sortname'] = $shortname;

			if ($this->db->insert('categories', $data)) {
				$this->session->set_flashdata('success_msg', 'Category added successfully!');
			} else {
				$this->session->set_flashdata('error', 'Category add error!');
			}

			redirect(base_url('admin/get_all_category'));
		} else {
			$this->load->view('admin/header');
			$this->load->view('admin/pages/forms/add_category');
			$this->load->view('admin/footer');
		}
	}
	public function get_all_category()
	{


		if ($this->session->userdata('aid') == "") {
			redirect(base_url('admin/login'));
		}

		$data['categories']  = $this->db->get('categories')->result();


		$this->load->view("admin/header.php");
		$this->load->view("admin/pages/tables/category.php", $data);
		$this->load->view("admin/footer.php");
	}
	public function delete_category()
	{
		if ($this->session->userdata('aid') == "") {
			redirect(base_url('admin/login'));
		}

		$id = $this->uri->segment(3);

		if (empty($id)) {
			show_404();
		}

		$this->db->where('id', $id);
		if ($this->db->delete('categories')) {
			$this->session->set_flashdata('success_msg', 'Successfully Deleted');
			redirect(base_url('admin/get_all_category'));
		} else {
			$this->session->set_flashdata('success_msg', 'Database Error');
			redirect(base_url('admin/get_all_category'));
		}
	}
	public function edit_categories()
	{
		if ($this->session->userdata('aid') == "") {
			redirect(base_url('admin/login'));
		}

		$this->load->helper('form');
		$this->load->library('form_validation');

		$id = $this->uri->segment(3);

		if (empty($id)) {
			show_404();
		}

		$data['categories'] = $this->db->get_where('categories', array('id' => $id))->row();


		$this->form_validation->set_rules('cname', 'Cname', 'required');

		if ($this->form_validation->run() === FALSE) {
			$this->load->view("admin/header.php");
			$this->load->view("admin/pages/forms/edit_categories", $data);
			$this->load->view("admin/footer.php");
		} else {




			// Make DB Query
			$data = array();
			$shortname = str_replace(' ', '_', $this->input->post('cname'));
			$data['cname'] = $this->input->post('cname');
			$data['sortname'] = $shortname;


			$this->db->where('id', $id);
			$ins = $this->db->update('categories', $data);
			if ($ins) {
				$this->session->set_flashdata('success_msg', 'Data Update Successfull....!');
				redirect(base_url('admin/get_all_category'));
			} else {
				$this->session->set_flashdata('error', 'Data Error Successfull....!');
				redirect(base_url('admin/get_all_category'));
			}
		}
	}
	public function add_portfolio()
	{

		if ($this->session->userdata('aid') == "") {
			redirect(base_url('admin/login'));
		}



		$this->load->helper('form');
		$this->load->library('form_validation');

		$this->form_validation->set_rules('pname', 'Pname', 'required');



		if ($this->form_validation->run() === FALSE) {
			$this->load->view("admin/header.php");
			$this->load->view("admin/pages/forms/add_portfolio");
			$this->load->view("admin/footer.php");
		} else {

			$product_image = "";
			if ($_FILES['pimage']['name'] != "") {
				$config['upload_path']          = './uploads/portfolio/';
				$config['allowed_types']        = 'gif|jpg|png|jpeg';
				$config['file_name'] = uniqid();
				$config['max_size']             = 100000;
				$config['max_width']            = 200000;
				$config['max_height']           = 100000;

				$this->load->library('upload', $config);

				if (!$this->upload->do_upload('pimage')) {
					$error = array('error' => $this->upload->display_errors());
					$this->session->set_flashdata('error_msg', $error['error']);
					redirect('admin/add_portfolio');
				} else {
					//$data = array('upload_data' => $this->upload->data());
					$product_image = $this->upload->data('file_name');
				}
			}







			$data = array();





			$data['pname'] = $this->input->post('pname');

			$data['cname'] = $this->input->post('cname');

			$data['link'] = $this->input->post('link');

			$data['pimage'] = $product_image;



			if ($this->db->insert('portfolio', $data)) {

				$this->session->set_flashdata('success_msg', 'Successfully Inserted');

				redirect(base_url('admin/add_portfolio'));
			} else {

				$this->session->set_flashdata('error_msg', 'Failed');
				redirect(base_url('admin/add_portfolio'));
			}
		}
	}
	public function get_all_portfolio()
	{


		if ($this->session->userdata('aid') == "") {
			redirect(base_url('admin/login'));
		}

		$data['portfolios']  = $this->db->get('portfolio')->result();


		$this->load->view("admin/header.php");
		$this->load->view("admin/pages/tables/portfolio.php", $data);
		$this->load->view("admin/footer.php");
	}

	public function add_solution()
	{

		if ($this->session->userdata('aid') == "") {
			redirect(base_url('admin/login'));
		}

		$data = array();

		$data['name'] = $this->input->post('name');
		$data['cname'] = $this->input->post('cname');
		$data['name_id'] = str_replace(" ", "_", $data['name']);

		if ($this->db->insert('solution', $data)) {

			$this->session->set_flashdata('success_msg', 'Successfully Inserted');

			redirect(base_url('admin/get_all_solution'));
		} else {

			$this->session->set_flashdata('error_msg', 'Failed');
			redirect(base_url('admin/get_all_solution'));
		}
	}



	public function delete_portfolio()
	{
		if ($this->session->userdata('aid') == "") {
			redirect(base_url('admin/login'));
		}

		$id = $this->uri->segment(3);

		if (empty($id)) {
			show_404();
		}

		$this->db->where('id', $id);
		if ($this->db->delete('portfolio')) {
			$this->session->set_flashdata('success_msg', 'Successfully Deleted');
			redirect(base_url('admin/get_all_portfolio'));
		} else {
			$this->session->set_flashdata('success_msg', 'Database Error');
			redirect(base_url('admin/get_all_portfolio'));
		}
	}
	public function edit_portfolio()
	{

		if ($this->session->userdata('aid') == "") {
			redirect(base_url('admin/login'));
		}

		$portfolio_id = $this->uri->segment(3);
		$data['portfolio'] = $this->Front_model->get_portfolio_by_id($portfolio_id);
		$this->load->helper('form');
		$this->load->library('form_validation');

		$this->form_validation->set_rules('cname', 'Cname', 'required');
		$this->form_validation->set_rules('pname', 'Pname', 'required');


		if ($this->form_validation->run() === FALSE) {
			$this->load->view("admin/header.php");
			$this->load->view("admin/pages/forms/edit_portfolio.php", $data);
			$this->load->view("admin/footer.php");
		} else {

			$portfolio = $this->Front_model->get_portfolio_by_id($portfolio_id);

			if (!$portfolio) {

				$this->session->set_flashdata('error_msg', 'Failed');
			}



			// Product found, begin edits

			$product_image = $portfolio->pimage;

			if ($_FILES['pimage']['name'] != "") {
				$config['upload_path']          = './uploads/portfolio/';
				$config['allowed_types']        = 'gif|jpg|png|jpeg';
				$config['file_name'] = uniqid();
				$config['max_size']             = 1000000;
				$config['max_width']            = 2000000;
				$config['max_height']           = 1000000;

				$this->load->library('upload', $config);

				if (!$this->upload->do_upload('pimage')) {
					$error = array('error' => $this->upload->display_errors());
					$this->session->set_flashdata('error', $error['error']);
					redirect('admin/edit_portfolio');
				} else {
					//$data = array('upload_data' => $this->upload->data());
					$product_image = $this->upload->data('file_name');
				}
			}





			$data = array();

			$data['pimage'] = $product_image;

			$data['pname'] = $this->input->post('pname');

			$data['cname'] = $this->input->post('cname');

			$data['link'] = $this->input->post('link');

			if ($this->Front_model->update_portfolio($data, $portfolio_id)) {

				$this->session->set_flashdata('success_msg', 'Successfully updated');

				redirect(base_url('admin/get_all_portfolio'));
			} else {

				$this->session->set_flashdata('error_msg', 'Database Error');
			}
		}
	}
	public function create_testimonial()
	{
		if ($this->session->userdata('aid') == "") {
			redirect(base_url('admin/login'));
		}

		$this->load->helper('form');
		$this->load->library('form_validation');

		$this->form_validation->set_rules('name', 'Name', 'required');

		if ($this->form_validation->run() === FALSE) {
			$this->load->view("admin/header.php");
			$this->load->view("admin/pages/forms/add_testimonial.php");
			$this->load->view("admin/footer.php");
		} else {

			$testimonial_image = "";
			$image_exts = array("tif", "jpg", "gif", "png");

			//Get Extension of file
			if ($_FILES['image']['name']) {
				$path_parts = pathinfo($_FILES["image"]["name"]);
				$ext = $path_parts['extension'];
				if (in_array($ext, $image_exts)) {

					$config['upload_path'] = './uploads/testimonial';
					$config['allowed_types'] = 'gif|jpg|png|jpeg|PNG';
					$config['file_name'] = uniqid();
					$config['overwrite'] = TRUE;
					$config['max_size'] = '10000';
					$config['max_width'] = '10000';
					$config['max_height'] = '10000';

					//Load Upload Library
					$this->load->library('upload', $config);
					if (!$this->upload->do_upload('image')) {
						$error = array('error' => $this->upload->display_errors('<div class="alert alert-danger">', '</div>'));
						$this->session->set_flashdata('error_msg', $error['error']);
					} else {

						$upload_data = $this->upload->data();
						$testimonial_image = $upload_data['file_name'];
					}
				} else {
					$this->session->set_flashdata('error_msg', 'Invalid Image Extension');
				}
			}



			// Make DB Query
			$data = array();

			$data['name'] = $this->input->post('name');
			$data['position'] = $this->input->post('position');
			$data['description'] = $this->input->post('description');



			$data['image'] = $testimonial_image;

			if ($this->db->insert('testimonial', $data)) {
				$this->session->set_flashdata('success_msg', 'Successfully inserted');
				redirect(base_url('admin/create_testimonial'));
			} else {
				$this->session->set_flashdata('error_msg', 'Database Error');
				redirect(base_url('admin/create_testimonial'));
			}
		}
	}
	public function get_all_testimonial()
	{


		if ($this->session->userdata('aid') == "") {
			redirect(base_url('admin/login'));
		}

		$data['testimonial']  = $this->db->get('testimonial')->result();


		$this->load->view("admin/header.php");
		$this->load->view("admin/pages/tables/testimonial.php", $data);
		$this->load->view("admin/footer.php");
	}
	public function delete_testimonial()
	{
		if ($this->session->userdata('aid') == "") {
			redirect(base_url('admin/login'));
		}

		$id = $this->uri->segment(3);

		if (empty($id)) {
			show_404();
		}

		$this->db->where('id', $id);
		if ($this->db->delete('testimonial')) {
			$this->session->set_flashdata('success_msg', 'Successfully Deleted');
			redirect(base_url('admin/get_all_testimonial'));
		} else {
			$this->session->set_flashdata('success_msg', 'Database Error');
			redirect(base_url('admin/get_all_testimonial'));
		}
	}
	public function edit_testimonial()
	{
		if ($this->session->userdata('aid') == "") {
			redirect(base_url('admin/login'));
		}

		$this->load->helper('form');
		$this->load->library('form_validation');

		$id = $this->uri->segment(3);

		if (empty($id)) {
			show_404();
		}

		$data['testimonial'] = $this->Front_model->get_testimonial_by_id($id);

		$this->form_validation->set_rules('name', 'Name', 'required');

		if ($this->form_validation->run() === FALSE) {
			$this->load->view("admin/header.php");
			$this->load->view("admin/pages/forms/edit_testimonial.php", $data);
			$this->load->view("admin/footer.php");
		} else {

			$testimonial = $this->Front_model->get_testimonial_by_id($id);

			$testimonial_image = $testimonial->image;
			$image_exts = array("tif", "jpg", "gif", "png", "jpeg", "PNG");

			//Get Extension of file
			if ($_FILES['image']['name']) {
				$path_parts = pathinfo($_FILES["image"]["name"]);
				$ext = $path_parts['extension'];
				if (in_array($ext, $image_exts)) {

					$config['upload_path'] = './uploads/testimonial';
					$config['allowed_types'] = 'gif|jpg|png|jpeg|PNG';
					$config['file_name'] = uniqid();
					$config['overwrite'] = TRUE;
					$config['max_size'] = '50000';
					$config['max_width'] = '40000';
					$config['max_height'] = '40000';

					//Load Upload Library
					$this->load->library('upload', $config);
					if (!$this->upload->do_upload('image')) {
						$error = array('error' => $this->upload->display_errors('<div class="alert alert-danger">', '</div>'));
						$this->session->set_flashdata('error_msg', $error['error']);
					} else {

						$upload_data = $this->upload->data();
						$testimonial_image = $upload_data['file_name'];
					}
				} else {
					$this->session->set_flashdata('error_msg', 'Invalid Image Extension');
				}
			}

			// Make DB Query
			$data = array();

			$data['name'] = $this->input->post('name');
			$data['position'] = $this->input->post('position');
			$data['description'] = $this->input->post('description');
			$data['image'] = $testimonial_image;

			if ($this->Front_model->update_testimonial($data, $id)) {
				$this->session->set_flashdata('success_msg', 'Successfully inserted');
				redirect(base_url('admin/get_all_testimonial'));
			} else {
				$this->session->set_flashdata('error_msg', 'Database Error');
				redirect(base_url('admin/get_all_testimonial'));
			}
		}
	}
	public function metatag()
	{
		if ($this->session->userdata('aid') == "") {
			redirect(base_url('admin/login'));
		}

		$data['metatag']  = $this->db->get('metatag')->result();
		$this->load->view('admin/header');
		$this->load->view("admin/pages/tables/metatag.php", $data);
		$this->load->view('admin/footer');
	}
	// public function edit_metatag($id)
	// {
	// 	$this->load->helper('form');
	// 	$this->load->library('form_validation');

	// 	$this->form_validation->set_rules('name', 'Name', 'required');


	// 	if ($this->form_validation->run() === FALSE) {
	// 		$data['metatag'] = $this->db->get_where('metatag', array('id' => $id))->row();

	// 		$this->load->view('admin/header');
	// 		$this->load->view('admin/pages/forms/add_metatag', $data);
	// 		$this->load->view('admin/footer');
	// 	} else {
	// 		$metatag = $this->db->get_where('metatag', array('id' => $id))->row();


	// 		$data = array(

	// 			'title' => $this->input->post('title'),
	// 			'keyworld' => $this->input->post('keyworld'),
	// 			'description' => $this->input->post('description')





	// 		);

	// 		$this->db->where('id', $id);
	// 		$this->db->update('metatag', $data);
	// 		$this->session->set_flashdata('success_msg', ' update Successfull...');
	// 		//$this->load->view('news/success');
	// 		redirect(base_url('admin/metatag'));
	// 	}
	// }













	// My new functions

	// Edit Home Banners
	public function edit_banners()
	{
		if (!$this->session->userdata('aid')) {
			redirect('admin/login');
		}

		$id = 1;
		$data['banner'] = $this->Front_model->get_banner_by_id($id);

		if ($this->input->method() === 'post') {

			$this->form_validation->set_rules('home_banner_title', 'Banner Title', 'required');
			$this->form_validation->set_rules('home_banner_description', 'Banner Description', 'required');

			if ($this->form_validation->run() === FALSE) {
				$this->session->set_flashdata('error_msg', validation_errors());
				redirect('admin/edit_banners');
			}

			$title  = $this->input->post('home_banner_title');
			$desc   = strip_tags($this->input->post('home_banner_description'));
			$banner_image = $data['banner']->home_banner_image;

			if (!empty($_FILES['home_banner_image']['name'])) {

				$config = [
					'upload_path'   => './uploads/',
					'allowed_types' => 'jpg|jpeg|png|webp',
					'file_name'     => time() . "_" . $_FILES['home_banner_image']['name'],
					'overwrite'     => TRUE
				];

				$this->upload->initialize($config);

				if ($this->upload->do_upload('home_banner_image')) {
					$upload_data = $this->upload->data();
					$banner_image = $upload_data['file_name'];
				} else {
					$this->session->set_flashdata('error_msg', $this->upload->display_errors());
					redirect('admin/edit_banners');
				}
			}

			$updateData = [
				'home_banner_title'       => $title,
				'home_banner_description' => $desc,
				'home_banner_image'       => $banner_image
			];

			if ($this->Front_model->update_banner($updateData, $id)) {
				$this->session->set_flashdata('success_msg', 'Banner updated successfully!');
				redirect('admin/get_all_banners');
			}

			$this->session->set_flashdata('error_msg', 'Failed to update banner.');
			redirect('admin/edit_banners');
		}

		$this->load->view('admin/header.php');
		$this->load->view('admin/pages/forms/edit_banners.php', $data);
		$this->load->view('admin/footer.php');
	}




	// Show Home Banners
	public function get_all_banners()
	{
		if (!$this->session->userdata('aid')) {
			redirect('admin/login');
		}

		$data['banners'] = $this->db->get('home_banner')->result();

		$this->load->view("admin/header.php");
		$this->load->view("admin/pages/tables/banners.php", $data);
		$this->load->view("admin/footer.php");
	}




	public function edit_doctor($id)
	{
		if (!$this->session->userdata('aid')) {
			redirect('admin/login');
		}

		$data['doctor'] = $this->Front_model->get_doctor_by_id($id);

		if (!$data['doctor']) {
			$this->session->set_flashdata('error_msg', 'Doctor not found.');
			redirect('admin/list_doctors');
		}

		if ($this->input->method() === 'post') {

			$this->form_validation->set_rules('name', 'Doctor Name', 'required');
			$this->form_validation->set_rules('designation', 'Designation', 'required');
			$this->form_validation->set_rules('description', 'Description', 'required');

			if (!$this->form_validation->run()) {
				$this->session->set_flashdata('error_msg', validation_errors());
				redirect("admin/edit_doctor/$id");
			}

			$name        = $this->input->post('name');
			$designation = $this->input->post('designation');
			$description = strip_tags($this->input->post('description'));
			$doctor_image = $data['doctor']->image;

			if (!empty($_FILES['image']['name'])) {

				$config = [
					'upload_path'   => './uploads/',
					'allowed_types' => 'jpg|jpeg|png|webp',
					'file_name'     => time() . "_" . $_FILES['image']['name'],
					'overwrite'     => TRUE
				];

				$this->upload->initialize($config);

				if ($this->upload->do_upload('image')) {
					$upload_data = $this->upload->data();
					$doctor_image = $upload_data['file_name'];
				} else {
					$this->session->set_flashdata('error_msg', $this->upload->display_errors());
					redirect("admin/edit_doctor/$id");
				}
			}

			$updateData = [
				'name'        => $name,
				'designation' => $designation,
				'description' => $description,
				'image'       => $doctor_image
			];

			if ($this->Front_model->update_doctor($id, $updateData)) {
				$this->session->set_flashdata('success_msg', 'Doctor updated successfully!');
				redirect('admin/list_doctors');
			}

			$this->session->set_flashdata('error_msg', 'Failed to update doctor.');
			redirect("admin/edit_doctor/$id");
		}

		$this->load->view('admin/header.php');
		$this->load->view('admin/pages/forms/edit_doctor.php', $data);
		$this->load->view('admin/footer.php');
	}



	public function list_doctors()
	{
		if (!$this->session->userdata('aid')) {
			redirect('admin/login');
		}

		$data['doctors'] = $this->Front_model->get_all_doctors();

		$this->load->view("admin/header.php");
		$this->load->view("admin/pages/tables/doctors_list.php", $data);
		$this->load->view("admin/footer.php");
	}




	public function add_doctor_degree()
	{
		if (!$this->session->userdata('aid')) {
			redirect('admin/login');
		}

		if ($this->input->method() === 'post') {

			$this->form_validation->set_rules('doctor_id', 'Doctor', 'required');
			$this->form_validation->set_rules('degree', 'Degree', 'required');

			if (!$this->form_validation->run()) {
				$this->session->set_flashdata('error_msg', validation_errors());
				redirect('admin/add_doctor_degree');
			}

			$insertData = [
				'doctor_id' => $this->input->post('doctor_id'),
				'degree'    => strip_tags($this->input->post('degree'))
			];

			if ($this->Front_model->insert_doctor_degree($insertData)) {
				$this->session->set_flashdata('success_msg', 'Degree added successfully!');
			} else {
				$this->session->set_flashdata('error_msg', 'Failed to add degree.');
			}

			redirect('admin/list_doctor_degrees');
		}

		$data['doctors'] = $this->Front_model->get_all_doctors();

		$this->load->view('admin/header.php');
		$this->load->view('admin/pages/forms/add_doctor_degree.php', $data);
		$this->load->view('admin/footer.php');
	}





	public function edit_doctor_degree($id)
	{
		if (!$this->session->userdata('aid')) {
			redirect('admin/login');
		}

		$data['degree']  = $this->Front_model->get_doctor_degree_by_id($id);
		$data['doctors'] = $this->Front_model->get_all_doctors();

		if (!$data['degree']) {
			$this->session->set_flashdata('error_msg', 'Degree not found.');
			redirect('admin/list_doctor_degrees');
		}

		if ($this->input->method() === 'post') {

			$this->form_validation->set_rules('doctor_id', 'Doctor', 'required');
			$this->form_validation->set_rules('degree', 'Degree', 'required');

			if (!$this->form_validation->run()) {
				$this->session->set_flashdata('error_msg', validation_errors());
				redirect("admin/edit_doctor_degree/$id");
			}

			$updateData = [
				'doctor_id' => $this->input->post('doctor_id'),
				'degree'    => strip_tags($this->input->post('degree'))
			];

			if ($this->Front_model->update_doctor_degree($id, $updateData)) {
				$this->session->set_flashdata('success_msg', 'Degree updated successfully!');
			} else {
				$this->session->set_flashdata('error_msg', 'Failed to update degree.');
			}

			redirect('admin/list_doctor_degrees');
		}

		$this->load->view('admin/header.php');
		$this->load->view('admin/pages/forms/edit_doctor_degree.php', $data);
		$this->load->view('admin/footer.php');
	}


	public function list_doctor_degrees()
	{
		if (!$this->session->userdata('aid')) {
			redirect('admin/login');
		}

		$data['degrees'] = $this->Front_model->get_all_doctor_degrees_with_doctor_name();

		$this->load->view("admin/header.php");
		$this->load->view("admin/pages/tables/doctor_degrees_list.php", $data);
		$this->load->view("admin/footer.php");
	}




	public function delete_doctor_degree($id)
	{
		if (!$this->session->userdata('aid')) {
			redirect('admin/login');
		}

		// Direct Model Use – No need to load again
		$deleted = $this->Front_model->delete_doctor_degree($id);

		if ($deleted) {
			$this->session->set_flashdata('success_msg', '🗑 Degree deleted successfully!');
		} else {
			$this->session->set_flashdata('error_msg', '❌ Failed to delete degree.');
		}

		redirect('admin/list_doctor_degrees');
	}






	public function show_fertility_center()
	{
		if (!$this->session->userdata('aid')) {
			redirect('admin/login');
		}

		$data['centers'] = $this->Front_model->get_all_fertility_centers();

		$this->load->view('admin/header');
		$this->load->view('admin/pages/tables/show_fertility_center', $data);
		$this->load->view('admin/footer');
	}




	public function edit_fertility_center($id)
	{
		if (!$this->session->userdata('aid')) {
			redirect('admin/login');
		}

		$data['center'] = $this->Front_model->get_fertility_center_by_id($id);

		if ($this->input->method() === 'post') {

			$heading = $this->input->post('heading');
			$desc    = strip_tags($this->input->post('description'));
			$image   = $data['center']->image;

			if (!empty($_FILES['image']['name'])) {

				$config = [
					'upload_path'   => './uploads/',
					'allowed_types' => 'jpg|jpeg|png|webp',
					'overwrite'     => TRUE,
					'file_name'     => time() . "_" . $_FILES['image']['name']
				];

				$this->upload->initialize($config);

				if ($this->upload->do_upload('image')) {
					$image = $this->upload->data('file_name');
				}
			}

			$update = [
				'heading'     => $heading,
				'description' => $desc,
				'image'       => $image
			];

			$this->Front_model->update_fertility_center($update, $id);

			$this->session->set_flashdata('success_msg', 'Record Updated Successfully!');
			redirect('admin/show_fertility_center');
		}

		$this->load->view('admin/header');
		$this->load->view('admin/pages/forms/edit_fertility_center', $data);
		$this->load->view('admin/footer');
	}


	public function add_fertility_center_services()
	{
		if (!$this->session->userdata('aid')) {
			redirect('admin/login');
		}

		if ($this->input->method() === 'post') {

			$insert = [
				'service_name'        => $this->input->post('service_name'),
				'service_information' => strip_tags($this->input->post('service_information'))
			];

			$this->Front_model->insert_fertility_center_services($insert);

			$this->session->set_flashdata('success_msg', 'Service Added Successfully!');
			redirect('admin/show_fertility_center_services');
		}

		$this->load->view('admin/header');
		$this->load->view('admin/pages/forms/add_fertility_center_services');
		$this->load->view('admin/footer');
	}





	public function show_fertility_center_services()
	{
		if (!$this->session->userdata('aid')) {
			redirect('admin/login');
		}

		$data['services'] = $this->Front_model->get_all_fertility_center_services();

		$this->load->view('admin/header');
		$this->load->view('admin/pages/tables/show_fertility_center_services', $data);
		$this->load->view('admin/footer');
	}




	public function edit_fertility_center_services($id)
	{
		if (!$this->session->userdata('aid')) {
			redirect('admin/login');
		}

		$data['service'] = $this->Front_model->get_fertility_center_services_by_id($id);

		if ($this->input->method() === 'post') {

			$update = [
				'service_name'        => $this->input->post('service_name'),
				'service_information' => strip_tags($this->input->post('service_information'))
			];

			$this->Front_model->update_fertility_center_services($update, $id);

			$this->session->set_flashdata('success_msg', 'Service Updated Successfully!');
			redirect('admin/show_fertility_center_services');
		}

		$this->load->view('admin/header');
		$this->load->view('admin/pages/forms/edit_fertility_center_services', $data);
		$this->load->view('admin/footer');
	}



	public function delete_fertility_center_services($id)
	{
		if (!$this->session->userdata('aid')) {
			redirect('admin/login');
		}

		$this->Front_model->delete_fertility_center_services($id);

		$this->session->set_flashdata('success_msg', 'Service Deleted Successfully!');

		redirect('admin/show_fertility_center_services');
	}






	public function edit_service_title($id)
	{
		if (!$this->session->userdata('aid')) redirect('admin/login');

		$data['service_title'] = $this->Front_model->get_service_title();

		$this->form_validation->set_rules('title', 'Service Title', 'required|trim');

		if ($this->input->method() === 'post') {

			if ($this->form_validation->run()) {

				$updateData = [
					'title' => strip_tags($this->input->post('title'))
				];

				$this->Front_model->update_service_title($updateData, $id);

				$this->session->set_flashdata('success_msg', 'Service Title Updated Successfully!');
				redirect('admin/show_service_title');
			} else {
				$this->session->set_flashdata('error_msg', 'Please enter a valid title!');
			}
		}

		$this->load->view('admin/header');
		$this->load->view('admin/pages/forms/edit_service_title', $data);
		$this->load->view('admin/footer');
	}



	public function show_service_title()
	{
		if (!$this->session->userdata('aid')) redirect('admin/login');

		$data['service_title'] = $this->Front_model->get_service_title();

		$this->load->view('admin/header');
		$this->load->view('admin/pages/tables/show_service_title', $data);
		$this->load->view('admin/footer');
	}



	public function add_service()
	{
		if (!$this->session->userdata('aid')) redirect('admin/login');

		if ($this->input->method() === "post") {

			$this->form_validation->set_rules('service_name', 'Service Name', 'required');
			$this->form_validation->set_rules('service_heading', 'Service Heading', 'required');

			if ($this->form_validation->run()) {

				// ICON UPLOAD
				$icon_image = "";
				if (!empty($_FILES['service_icon']['name'])) {

					$config = [
						'upload_path'   => './uploads/',
						'allowed_types' => 'jpg|jpeg|png|webp',
						'file_name'     => time() . "_icon"
					];

					$this->upload->initialize($config);

					if ($this->upload->do_upload('service_icon')) {
						$icon_image = $this->upload->data('orig_name');
					} else {
						$this->session->set_flashdata('error_msg', $this->upload->display_errors());
						redirect('admin/add_service');
					}
				}

				// MAIN IMAGE UPLOAD
				$service_image = "";
				if (!empty($_FILES['service_image']['name'])) {

					$config['file_name'] = time() . "_service";
					$this->upload->initialize($config);

					if ($this->upload->do_upload('service_image')) {
						$service_image = $this->upload->data('orig_name');
					} else {
						$this->session->set_flashdata('error_msg', $this->upload->display_errors());
						redirect('admin/add_service');
					}
				}

				// INSERT
				$insertData = [
					'service_icon'        => $icon_image,
					'service_name'        => $this->input->post('service_name'),
					'service_heading'     => $this->input->post('service_heading'),
					'service_information' => strip_tags($this->input->post('service_information')),
					'service_points'      => strip_tags($this->input->post('service_points')),
					'service_image'       => $service_image
				];

				$this->db->insert('our_services', $insertData);

				$this->session->set_flashdata("success_msg", "Service added successfully!");
				redirect('admin/get_all_service');
			}
		}

		$this->load->view('admin/header.php');
		$this->load->view('admin/pages/forms/add_service.php');
		$this->load->view('admin/footer.php');
	}




	public function get_all_service()
	{
		if (!$this->session->userdata('aid')) redirect('admin/login');

		$data['services'] = $this->db->get('our_services')->result();

		$this->load->view('admin/header.php');
		$this->load->view('admin/pages/tables/show_services.php', $data);
		$this->load->view('admin/footer.php');
	}




	public function edit_service($id)
	{
		if (!$this->session->userdata('aid')) redirect('admin/login');

		$data['service'] = $this->Front_model->get_service_by_id($id);

		if ($this->input->method() === 'post') {

			$this->form_validation->set_rules('service_name', 'Service Name', 'required');
			$this->form_validation->set_rules('service_heading', 'Service Heading', 'required');

			if (!$this->form_validation->run()) {
				$this->session->set_flashdata('error_msg', validation_errors());
				redirect('admin/edit_service/' . $id);
			}

			// OLD VALUES
			$icon_image     = $data['service']->service_icon;
			$service_image  = $data['service']->service_image;

			// ICON UPLOAD
			if (!empty($_FILES['service_icon']['name'])) {

				$config = [
					'upload_path'   => './uploads/',
					'allowed_types' => 'jpg|jpeg|png|webp',
					'file_name'     => time() . "_icon",
					'overwrite'     => TRUE
				];

				$this->upload->initialize($config);

				if ($this->upload->do_upload('service_icon')) {
					$icon_image = $this->upload->data('orig_name');
				} else {
					$this->session->set_flashdata('error_msg', $this->upload->display_errors());
					redirect('admin/edit_service/' . $id);
				}
			}

			// MAIN IMAGE UPLOAD
			if (!empty($_FILES['service_image']['name'])) {

				$config['file_name'] = time() . "_service";
				$this->upload->initialize($config);

				if ($this->upload->do_upload('service_image')) {
					$service_image = $this->upload->data('orig_name');
				} else {
					$this->session->set_flashdata('error_msg', $this->upload->display_errors());
					redirect('admin/edit_service/' . $id);
				}
			}

			// UPDATE DATA
			$updateData = [
				'service_icon'        => $icon_image,
				'service_name'        => $this->input->post('service_name'),
				'service_heading'     => $this->input->post('service_heading'),
				'service_information' => strip_tags($this->input->post('service_information')),
				'service_points'      => strip_tags($this->input->post('service_points')),
				'service_image'       => $service_image
			];

			$this->Front_model->update_service($updateData, $id);

			$this->session->set_flashdata("success_msg", "Service updated successfully!");
			redirect('admin/get_all_service');
		}

		$this->load->view('admin/header.php');
		$this->load->view('admin/pages/forms/edit_service.php', $data);
		$this->load->view('admin/footer.php');
	}






	public function delete_service($id)
	{
		if (!$this->session->userdata('aid')) redirect('admin/login');

		$this->db->delete('our_services', ['id' => $id]);

		$this->session->set_flashdata("success_msg", "Service deleted successfully!");
		redirect('admin/get_all_service');
	}





	public function edit_section_one($id)
	{
		if (!$this->session->userdata('aid')) {
			redirect('admin/login');
		}

		$data['section'] = $this->Front_model->get_section_one();
		$image = $data['section']->image;

		if ($this->input->method() === 'post') {

			if (!empty($_FILES['image']['name'])) {

				$config = [
					'upload_path'   => './uploads/',
					'allowed_types' => 'jpg|jpeg|png|webp',
					'file_name'     => $_FILES['image']['name'],
					'overwrite'     => TRUE
				];

				$this->load->library('upload', $config);

				if ($this->upload->do_upload('image')) {
					$image = $this->upload->data('file_name');
				} else {
					$this->session->set_flashdata('error_msg', $this->upload->display_errors());
					redirect('admin/edit_section_one/' . $id);
				}
			}

			$updateData = ['image' => $image];

			if ($this->Front_model->update_section_one($updateData, $id)) {
				$this->session->set_flashdata('success_msg', 'Section One Updated Successfully!');
			} else {
				$this->session->set_flashdata('error_msg', 'Update Failed!');
			}

			redirect('admin/show_section_one/' . $id);
		}

		$this->load->view("admin/header");
		$this->load->view("admin/pages/forms/edit_section_one", $data);
		$this->load->view("admin/footer");
	}



	public function show_section_one()
	{
		if (!$this->session->userdata('aid')) {
			redirect('admin/login');
		}

		$data['section'] = $this->Front_model->get_section_one();

		$this->load->view("admin/header");
		$this->load->view("admin/pages/tables/section_one_list", $data);
		$this->load->view("admin/footer");
	}




	public function edit_section_two($id)
	{
		if (!$this->session->userdata('aid')) {
			redirect('admin/login');
		}

		$data['section'] = $this->Front_model->get_section_two();

		if ($this->input->method() === 'post') {

			$content = strip_tags($this->input->post('content'));

			$image_left  = $data['section']->image_left;
			$image_right = $data['section']->image_right;

			$this->load->library('upload');

			// LEFT IMAGE
			if (!empty($_FILES['image_left']['name'])) {

				$config_left = [
					'upload_path'   => './uploads/',
					'allowed_types' => 'jpg|jpeg|png|webp',
					'file_name'     => $_FILES['image_left']['name'],
					'overwrite'     => TRUE
				];

				$upload_left = clone $this->upload;
				$upload_left->initialize($config_left);

				if ($upload_left->do_upload('image_left')) {
					$image_left = $upload_left->data('file_name');
				}
			}

			// RIGHT IMAGE
			if (!empty($_FILES['image_right']['name'])) {

				$config_right = [
					'upload_path'   => './uploads/',
					'allowed_types' => 'jpg|jpeg|png|webp',
					'file_name'     => $_FILES['image_right']['name'],
					'overwrite'     => TRUE
				];

				$upload_right = clone $this->upload;
				$upload_right->initialize($config_right);

				if ($upload_right->do_upload('image_right')) {
					$image_right = $upload_right->data('file_name');
				}
			}

			// UPDATE ARRAY
			$updateData = [
				'content'     => $content,
				'image_left'  => $image_left,
				'image_right' => $image_right
			];

			if ($this->Front_model->update_section_two($updateData, $id)) {
				$this->session->set_flashdata('success_msg', 'Section Two Updated Successfully!');
			} else {
				$this->session->set_flashdata('error_msg', 'Update Failed!');
			}

			redirect('admin/show_section_two/' . $id);
		}

		$this->load->view("admin/header");
		$this->load->view("admin/pages/forms/edit_section_two", $data);
		$this->load->view("admin/footer");
	}



	public function show_section_two()
	{
		if (!$this->session->userdata('aid')) {
			redirect('admin/login');
		}

		$data['section'] = $this->Front_model->get_section_two();

		$this->load->view("admin/header");
		$this->load->view("admin/pages/tables/section_two_list", $data);
		$this->load->view("admin/footer");
	}


	public function edit_section_three($id)
	{
		if (!$this->session->userdata('aid')) {
			redirect('admin/login');
		}

		$data['section'] = $this->Front_model->get_section_three();

		if ($this->input->method() === 'post') {

			$heading    = strip_tags($this->input->post('heading'));
			$subheading = strip_tags($this->input->post('subheading'));

			$image_left  = $data['section']->image_left;
			$image_right = $data['section']->image_right;

			$this->load->library('upload');

			// LEFT IMAGE
			if (!empty($_FILES['image_left']['name'])) {

				$config_left = [
					'upload_path'   => './uploads/',
					'allowed_types' => 'jpg|jpeg|png|webp',
					'file_name'     => $_FILES['image_left']['name'],
					'overwrite'     => TRUE
				];

				$upload_left = clone $this->upload;
				$upload_left->initialize($config_left);

				if ($upload_left->do_upload('image_left')) {
					$image_left = $upload_left->data('file_name');
				}
			}

			// RIGHT IMAGE
			if (!empty($_FILES['image_right']['name'])) {

				$config_right = [
					'upload_path'   => './uploads/',
					'allowed_types' => 'jpg|jpeg|png|webp',
					'file_name'     => $_FILES['image_right']['name'],
					'overwrite'     => TRUE
				];

				$upload_right = clone $this->upload;
				$upload_right->initialize($config_right);

				if ($upload_right->do_upload('image_right')) {
					$image_right = $upload_right->data('file_name');
				}
			}

			// UPDATE DB
			$updateData = [
				'heading'     => $heading,
				'subheading'  => $subheading,
				'image_left'  => $image_left,
				'image_right' => $image_right
			];

			if ($this->Front_model->update_section_three($updateData, $id)) {
				$this->session->set_flashdata('success_msg', 'Section Three Updated Successfully!');
			} else {
				$this->session->set_flashdata('error_msg', 'Update Failed!');
			}

			redirect('admin/show_section_three/' . $id);
		}

		$this->load->view("admin/header");
		$this->load->view("admin/pages/forms/edit_section_three", $data);
		$this->load->view("admin/footer");
	}



	public function show_section_three()
	{
		if (!$this->session->userdata('aid')) {
			redirect('admin/login');
		}

		$data['section'] = $this->Front_model->get_section_three();

		$this->load->view("admin/header");
		$this->load->view("admin/pages/tables/section_three_list", $data);
		$this->load->view("admin/footer");
	}




	// Edit Home About us
	public function edit_about()
	{
		if (!$this->session->userdata('aid')) {
			redirect('admin/login');
		}

		$id = 1;
		$data['about'] = $this->Front_model->get_about_by_id($id);

		if ($this->input->method() === 'post') {

			$this->form_validation->set_rules('home_about_title', 'About Title', 'required');
			$this->form_validation->set_rules('home_about_description', 'About Description', 'required');

			if ($this->form_validation->run() === FALSE) {
				$this->session->set_flashdata('error_msg', validation_errors());
				redirect('admin/edit_about');
			}

			$title = $this->input->post('home_about_title');
			$desc  = strip_tags($this->input->post('home_about_description'));
			$about_image = $data['about']->home_about_image;

			// ---- IMAGE UPLOAD ----
			if (!empty($_FILES['home_about_image']['name'])) {

				$config['upload_path']   = './uploads/';
				$config['allowed_types'] = 'jpg|jpeg|png|webp';
				$config['file_name']     = $_FILES['home_about_image']['name'];
				$config['overwrite']     = true;

				$this->load->library('upload', $config);

				if ($this->upload->do_upload('home_about_image')) {
					$about_image = $this->upload->data('file_name');
				} else {
					$this->session->set_flashdata('error_msg', $this->upload->display_errors());
					redirect('admin/edit_about');
				}
			}

			// ---- UPDATE DATA ----
			$updateData = [
				'home_about_title'       => $title,
				'home_about_description' => $desc,
				'home_about_image'       => $about_image
			];

			if ($this->Front_model->update_about($updateData, $id)) {
				$this->session->set_flashdata('success_msg', 'About Us updated successfully!');
				redirect('admin/get_all_about');
			} else {
				$this->session->set_flashdata('error_msg', 'Update failed.');
				redirect('admin/edit_about');
			}
		}

		$this->load->view('admin/header');
		$this->load->view('admin/pages/forms/edit_about_us', $data);
		$this->load->view('admin/footer');
	}


	// show Home About us
	public function get_all_about()
	{
		if (!$this->session->userdata('aid')) {
			redirect('admin/login');
		}

		$data['about_data'] = $this->db->get('home_about')->result();

		$this->load->view('admin/header');
		$this->load->view('admin/pages/tables/aboutus', $data);
		$this->load->view('admin/footer');
	}




	public function edit_patient_guide($id)
	{
		if (!$this->session->userdata('aid')) {
			redirect('admin/login');
		}

		$data['guide'] = $this->Front_model->get_patient_guide_by_id($id);

		if (empty($data['guide'])) {
			$this->session->set_flashdata('error_msg', '❌ Record not found.');
			redirect('admin/get_all_patient_guide');
		}

		if ($this->input->method() === 'post') {

			$this->form_validation->set_rules('home_patient_guide_title', 'Patient Guide Title', 'required');
			$this->form_validation->set_rules('home_patient_guide_description', 'Patient Guide Description', 'required');

			if ($this->form_validation->run() === FALSE) {
				$this->session->set_flashdata('error_msg', validation_errors());
				redirect('admin/edit_patient_guide/' . $id);
			}

			$title = $this->input->post('home_patient_guide_title');
			$desc  = strip_tags($this->input->post('home_patient_guide_description'));
			$guide_image = $data['guide']->home_patient_guide_image;

			// -------- IMAGE UPLOAD --------
			if (!empty($_FILES['home_patient_guide_image']['name'])) {

				$config['upload_path']   = './uploads/';
				$config['allowed_types'] = 'jpg|jpeg|png|webp';
				$config['file_name']     = $_FILES['home_patient_guide_image']['name'];
				$config['overwrite']     = TRUE;

				$this->load->library('upload', $config);

				if ($this->upload->do_upload('home_patient_guide_image')) {
					$guide_image = $this->upload->data('file_name');
				} else {
					$this->session->set_flashdata('error_msg', $this->upload->display_errors());
					redirect('admin/edit_patient_guide/' . $id);
				}
			}

			// -------- UPDATE --------
			$updateData = [
				'home_patient_guide_title'       => $title,
				'home_patient_guide_description' => $desc,
				'home_patient_guide_image'       => $guide_image
			];

			if ($this->Front_model->update_patient_guide($updateData, $id)) {
				$this->session->set_flashdata('success_msg', '✅ Patient Guide updated successfully!');
				redirect('admin/get_all_patient_guide');
			} else {
				$this->session->set_flashdata('error_msg', '❌ Database update failed.');
				redirect('admin/edit_patient_guide/' . $id);
			}
		}

		$this->load->view('admin/header');
		$this->load->view('admin/pages/forms/edit_patient_guide', $data);
		$this->load->view('admin/footer');
	}



	public function get_all_patient_guide()
	{
		if (!$this->session->userdata('aid')) {
			redirect('admin/login');
		}

		$data['guides'] = $this->Front_model->get_all_patient_guides();

		$this->load->view('admin/header');
		$this->load->view('admin/pages/tables/patient_guide', $data);
		$this->load->view('admin/footer');
	}








	public function edit_about_us($id)
	{
		if (!$this->session->userdata('aid')) {
			redirect('admin/login');
		}

		$data['about'] = $this->Front_model->get_about_us_by_id($id);

		if ($this->input->post()) {

			$title = $this->input->post('about_us_title');
			$desc  = strip_tags($this->input->post('about_us_description'));

			// OLD ICON VALUES
			$icon_1 = $data['about']->icon_1;
			$icon_2 = $data['about']->icon_2;
			$icon_3 = $data['about']->icon_3;
			$icon_4 = $data['about']->icon_4;
			$icon_5 = $data['about']->icon_5;
			$icon_6 = $data['about']->icon_6;

			// COMMON UPLOAD FUNCTION
			$upload_icon = function ($field) {
				if (!empty($_FILES[$field]['name'])) {

					$config['upload_path']   = './uploads/';
					$config['allowed_types'] = 'jpg|jpeg|png|webp';
					$config['file_name']     = $_FILES[$field]['name'];
					$config['overwrite']     = TRUE;

					$CI = &get_instance();
					$CI->load->library('upload', $config);

					if ($CI->upload->do_upload($field)) {
						return $CI->upload->data('file_name');
					}
				}
				return false;
			};

			// UPLOAD EACH ICON (IF NEW PROVIDED)
			if ($new = $upload_icon('icon_1')) $icon_1 = $new;
			if ($new = $upload_icon('icon_2')) $icon_2 = $new;
			if ($new = $upload_icon('icon_3')) $icon_3 = $new;
			if ($new = $upload_icon('icon_4')) $icon_4 = $new;
			if ($new = $upload_icon('icon_5')) $icon_5 = $new;
			if ($new = $upload_icon('icon_6')) $icon_6 = $new;

			// UPDATE DATA
			$updateData = [
				'about_us_title'       => $title,
				'about_us_description' => $desc,
				'icon_1'               => $icon_1,
				'icon_2'               => $icon_2,
				'icon_3'               => $icon_3,
				'icon_4'               => $icon_4,
				'icon_5'               => $icon_5,
				'icon_6'               => $icon_6
			];

			$this->Front_model->update_about_us($updateData, $id);

			$this->session->set_flashdata('success_msg', 'About Us updated successfully!');
			redirect('admin/get_all_about_us');
		}

		$this->load->view('admin/header');
		$this->load->view('admin/pages/forms/edit_about_us', $data);
		$this->load->view('admin/footer');
	}


	public function get_all_about_us()
	{
		if (!$this->session->userdata('aid')) {
			redirect('admin/login');
		}

		$data['abouts'] = $this->Front_model->get_all_about_us();

		$this->load->view('admin/header');
		$this->load->view('admin/pages/tables/about_us', $data);
		$this->load->view('admin/footer');
	}


	//////////////////////

	public function edit_video_gallery($id)
	{
		if ($this->session->userdata('aid') == "") {
			redirect('admin/login');
		}

		$this->load->library('form_validation');
		$this->load->model('Front_model');

		$data['video'] = $this->Front_model->get_video_by_id($id);

		$this->form_validation->set_rules('video_url', 'Video URL', 'required');

		if ($this->form_validation->run()) {
			$side_image = $data['video']->side_image;

			if (!empty($_FILES['side_image']['name'])) {
				$config['upload_path']   = './uploads/';
				$config['allowed_types'] = 'jpg|jpeg|png|webp';
				$config['file_name']     = $_FILES['side_image']['name'];

				$this->load->library('upload', $config);

				if ($this->upload->do_upload('side_image')) {
					$u = $this->upload->data();
					$side_image = $u['orig_name'];   // ORIGINAL NAME
				}
			}

			$update = [
				'video_title' => $this->input->post('video_title'),
				'video_url'   => $this->input->post('video_url'),
				'side_image'  => $side_image
			];

			$this->Front_model->update_video($update, $id);

			$this->session->set_flashdata('success_msg', 'Updated Successfully!');
			redirect('admin/get_all_videos');
		}

		$this->load->view("admin/header");
		$this->load->view("admin/pages/forms/edit_video_gallery", $data);
		$this->load->view("admin/footer");
	}



	public function get_all_videos()
	{
		if ($this->session->userdata('aid') == "") {
			redirect('admin/login');
		}

		$this->load->model('Front_model');
		$data['videos'] = $this->Front_model->get_all_videos();

		$this->load->view("admin/header");
		$this->load->view("admin/pages/tables/video_gallery", $data);
		$this->load->view("admin/footer");
	}




	// Edit / Update Why Parul Hospital Section
	public function edit_why_parul_hospital($id = 1)
	{
		// 🔒 Login check
		if ($this->session->userdata('aid') == "") {
			redirect(base_url('admin/login'));
		}

		// Load dependencies
		$this->load->helper(['form', 'url']);
		$this->load->library('form_validation');
		$this->load->model('Front_model');

		// Get record
		$data['why'] = $this->Front_model->get_why_parul_hospital_by_id($id);

		if (empty($data['why'])) {
			$this->session->set_flashdata('error_msg', '❌ Record not found.');
			redirect(base_url('admin/dashboard'));
		}

		// ✅ Validation Rules
		$this->form_validation->set_rules('section_title', 'Section Title', 'required');
		$this->form_validation->set_rules('section_description', 'Section Description', 'required');
		$this->form_validation->set_rules('point_1', 'First Point', 'required');
		$this->form_validation->set_rules('point_2', 'Second Point', 'required');
		$this->form_validation->set_rules('point_3', 'Third Point', 'required');
		$this->form_validation->set_rules('point_4', 'Fourth Point', 'required');

		// ✅ Form submission check
		if ($this->input->method() === 'post') {

			if ($this->form_validation->run() === TRUE) {

				// ✅ Collect Form Data
				$updateData = [
					'section_title' => $this->input->post('section_title'),
					'section_description' => $this->input->post('section_description'),
					'point_1' => $this->input->post('point_1'),
					'point_2' => $this->input->post('point_2'),
					'point_3' => $this->input->post('point_3'),
					'point_4' => $this->input->post('point_4'),
				];

				// ✅ Update Database
				$updated = $this->Front_model->update_why_parul_hospital($updateData, $id);

				if ($updated) {
					$this->session->set_flashdata('success_msg', '✅ Section updated successfully!');
					redirect(base_url('admin/get_all_why_parul_hospital/' . $id));
				} else {
					$data['error_msg'] = '❌ Database update failed.';
				}
			}
		}

		// ✅ Load View
		$this->load->view('admin/header.php');
		$this->load->view('admin/pages/forms/edit_why_parul_hospital.php', $data);
		$this->load->view('admin/footer.php');
	}



	public function get_all_why_parul_hospital()
	{
		// 🔒 Login check
		if ($this->session->userdata('aid') == "") {
			redirect(base_url('admin/login'));
		}

		$this->load->model('Front_model');

		// ✅ Fetch all records
		$data['why_parul'] = $this->Front_model->get_all_why_parul_hospital();

		// ✅ Load views
		$this->load->view("admin/header.php");
		$this->load->view("admin/pages/tables/why_parul_hospital.php", $data);
		$this->load->view("admin/footer.php");
	}




	public function get_all_our_mission()
	{
		if ($this->session->userdata('aid') == "") redirect(base_url('admin/login'));

		$this->load->model('Front_model');
		$data['missions'] = $this->Front_model->get_all_our_mission();

		$this->load->view('admin/header.php');
		$this->load->view('admin/pages/tables/our_mission.php', $data);
		$this->load->view('admin/footer.php');
	}


	public function edit_our_mission($id = 1)
	{
		if ($this->session->userdata('aid') == "") redirect(base_url('admin/login'));

		$this->load->helper(['form', 'url']);
		$this->load->library('form_validation');
		$this->load->model('Front_model');

		$data['mission'] = $this->Front_model->get_our_mission_by_id($id);

		$this->form_validation->set_rules('about_our_mission_title', 'Title', 'required');
		$this->form_validation->set_rules('about_our_mission_description', 'Description', 'required');
		$this->form_validation->set_rules('about_our_mission_information', 'Information', 'required');

		if ($this->input->method() === 'post' && $this->form_validation->run()) {

			$updateData = [
				'about_our_mission_title' => $this->input->post('about_our_mission_title'),
				'about_our_mission_description' => strip_tags($this->input->post('about_our_mission_description')),
				'about_our_mission_information' => strip_tags($this->input->post('about_our_mission_information'))
			];

			// ✅ Image Upload
			if (!empty($_FILES['about_our_mission_image']['name'])) {
				$config['upload_path'] = './uploads/';
				$config['allowed_types'] = 'jpg|jpeg|png|webp';
				$config['file_name'] = $_FILES['about_our_mission_image']['name'];
				$this->load->library('upload', $config);

				if ($this->upload->do_upload('about_our_mission_image')) {
					$uploadData = $this->upload->data();
					$updateData['about_our_mission_image'] = $uploadData['file_name'];
				}
			}

			if ($this->Front_model->update_our_mission($updateData, $id)) {
				$this->session->set_flashdata('success_msg', '✅ Our Mission updated successfully!');
				redirect(base_url('admin/get_all_our_mission'));
			} else {
				$data['error_msg'] = '❌ Update failed.';
			}
		}

		$this->load->view('admin/header.php');
		$this->load->view('admin/pages/forms/edit_our_mission.php', $data);
		$this->load->view('admin/footer.php');
	}


	public function get_all_our_vision()
	{
		if ($this->session->userdata('aid') == "") redirect(base_url('admin/login'));

		$this->load->model('Front_model');
		$data['visions'] = $this->Front_model->get_all_our_vision();

		$this->load->view('admin/header.php');
		$this->load->view('admin/pages/tables/our_vision.php', $data);
		$this->load->view('admin/footer.php');
	}


	public function edit_our_vision($id = 1)
	{
		if ($this->session->userdata('aid') == "") redirect(base_url('admin/login'));

		$this->load->helper(['form', 'url']);
		$this->load->library('form_validation');
		$this->load->model('Front_model');

		$data['vision'] = $this->Front_model->get_our_vision_by_id($id);

		$this->form_validation->set_rules('about_our_vision_title', 'Title', 'required');
		$this->form_validation->set_rules('about_our_vision_description', 'Description', 'required');

		if ($this->input->method() === 'post' && $this->form_validation->run()) {

			$updateData = [
				'about_our_vision_title' => $this->input->post('about_our_vision_title'),
				'about_our_vision_description' => strip_tags($this->input->post('about_our_vision_description'))
			];

			// ✅ Image Upload
			if (!empty($_FILES['about_our_vision_image']['name'])) {
				$config['upload_path'] = './uploads/';
				$config['allowed_types'] = 'jpg|jpeg|png|webp';
				$config['file_name'] = $_FILES['about_our_vision_image']['name'];
				$this->load->library('upload', $config);

				if ($this->upload->do_upload('about_our_vision_image')) {
					$uploadData = $this->upload->data();
					$updateData['about_our_vision_image'] = $uploadData['file_name'];
				}
			}

			if ($this->Front_model->update_our_vision($updateData, $id)) {
				$this->session->set_flashdata('success_msg', '✅ Our Vision updated successfully!');
				redirect(base_url('admin/get_all_our_vision'));
			} else {
				$data['error_msg'] = '❌ Update failed.';
			}
		}

		$this->load->view('admin/header.php');
		$this->load->view('admin/pages/forms/edit_our_vision.php', $data);
		$this->load->view('admin/footer.php');
	}








	// ✅ Show all images (single record)
	public function get_all_infrastructure()
	{
		if ($this->session->userdata('aid') == "") redirect(base_url('admin/login'));

		$this->load->model('Front_model');
		$data['infra'] = $this->Front_model->get_infrastructure();

		$this->load->view('admin/header.php');
		$this->load->view('admin/pages/tables/infrastructure.php', $data);
		$this->load->view('admin/footer.php');
	}


	// ✅ Edit Infrastructure (Update all 6 images)
	public function edit_infrastructure()
	{
		if ($this->session->userdata('aid') == "") redirect(base_url('admin/login'));

		$this->load->helper(['form', 'url']);
		$this->load->library('form_validation');
		$this->load->model('Front_model');

		$data['infra'] = $this->Front_model->get_infrastructure();

		if ($this->input->method() === 'post') {
			$updateData = [];

			for ($i = 1; $i <= 6; $i++) {
				$fileInput = 'infra_image' . $i;

				if (!empty($_FILES[$fileInput]['name'])) {

					// Upload config
					$config['upload_path'] = './uploads/';
					$config['allowed_types'] = 'jpg|jpeg|png|webp';
					$config['file_name'] = $_FILES[$fileInput]['name']; // Original name
					$config['overwrite'] = true;

					// ✅ Reinitialize upload library for each file
					$this->load->library('upload');
					$this->upload->initialize($config);

					if ($this->upload->do_upload($fileInput)) {
						$uploadData = $this->upload->data();

						// ✅ Store original name in DB
						$updateData[$fileInput] = $uploadData['client_name'];
					} else {
						// Debugging (optional)
						log_message('error', 'Upload failed for ' . $fileInput . ': ' . $this->upload->display_errors());
					}
				}
			}

			if (!empty($updateData)) {
				$this->Front_model->update_infrastructure($updateData, 1);
				$this->session->set_flashdata('success_msg', '✅ Infrastructure updated successfully!');
			} else {
				$this->session->set_flashdata('error_msg', '⚠️ No changes made.');
			}

			redirect(base_url('admin/get_all_infrastructure'));
		}

		$this->load->view('admin/header.php');
		$this->load->view('admin/pages/forms/edit_infrastructure.php', $data);
		$this->load->view('admin/footer.php');
	}





	// Show List of 3 Sections
	public function get_all_patient_list()
	{
		if (!$this->session->userdata('aid')) redirect('admin/login');

		$data['sections'] = $this->Front_model->get_all();

		$this->load->view('admin/header');
		$this->load->view('admin/pages/tables/for_patient_list', $data);
		$this->load->view('admin/footer');
	}


	// Edit Single Section
	public function edit_for_patient($id)
	{
		if (!$this->session->userdata('aid')) redirect('admin/login');

		$data['section'] = $this->Front_model->get_by_id($id);

		if (!$data['section']) {
			$this->session->set_flashdata('error_msg', 'Record not found');
			redirect('admin/get_all_patient_list');
		}

		if ($this->input->method() === 'post') {

			$this->form_validation->set_rules('title', 'Title', 'required');
			$this->form_validation->set_rules('content', 'Content', 'required');

			if ($this->form_validation->run()) {

				// old images
				$image1 = $data['section']->image1;
				$image2 = $data['section']->image2;
				$image3 = $data['section']->image3;

				// upload config
				$config['upload_path'] = './uploads/';
				$config['allowed_types'] = 'jpg|jpeg|png|webp';

				$this->load->library('upload');

				// ========================= IMAGE 1 ===========================
				if (!empty($_FILES['image1']['name'])) {
					$config['file_name'] = $_FILES['image1']['name'];  // original name
					$this->upload->initialize($config);

					if ($this->upload->do_upload('image1')) {
						$image1 = $this->upload->data('orig_name');
					}
				}

				// ========================= IMAGE 2 ===========================
				if (!empty($_FILES['image2']['name'])) {
					$config['file_name'] = $_FILES['image2']['name'];
					$this->upload->initialize($config);

					if ($this->upload->do_upload('image2')) {
						$image2 = $this->upload->data('orig_name');
					}
				}

				// ========================= IMAGE 3 ===========================
				if (!empty($_FILES['image3']['name'])) {
					$config['file_name'] = $_FILES['image3']['name'];
					$this->upload->initialize($config);

					if ($this->upload->do_upload('image3')) {
						$image3 = $this->upload->data('orig_name');
					}
				}

				// UPDATE ARRAY
				$update = [
					'section_type'        => $this->input->post('section_type'),
					'title'               => $this->input->post('title'),
					'subtitle'            => $this->input->post('subtitle'),
					'content'             => strip_tags($this->input->post('content')),

					'left_side_title'     => $this->input->post('left_side_title'),
					'left_side_content'   => $this->input->post('left_side_content'),

					'right_side_title'    => $this->input->post('right_side_title'),
					'right_side_content'  => $this->input->post('right_side_content'),

					'image1'              => $image1,
					'image2'              => $image2,
					'image3'              => $image3
				];

				$this->Front_model->update_section($id, $update);

				$this->session->set_flashdata('success_msg', 'Updated Successfully');
				redirect('admin/get_all_patient_list');
			}
		}

		$this->load->view('admin/header');
		$this->load->view('admin/pages/forms/edit_for_patient', $data);
		$this->load->view('admin/footer');
	}




	public function get_all_stages()
	{
		if (!$this->session->userdata('aid')) redirect('admin/login');

		$data['items'] = $this->Front_model->get_all_stage();

		$this->load->view('admin/header');
		$this->load->view('admin/pages/tables/patient_stages_list', $data);
		$this->load->view('admin/footer');
	}


	// Edit Stage
	public function edit_stage($id)
	{
		if (!$this->session->userdata('aid')) redirect('admin/login');

		$data['item'] = $this->Front_model->get_stage_by_id($id);

		if (!$data['item']) {
			$this->session->set_flashdata('error_msg', 'Record not found');
			redirect('admin/get_all_stages');
		}

		if ($this->input->method() === 'post') {

			$this->form_validation->set_rules('stage_title', 'Stage Title', 'trim|required');

			if ($this->form_validation->run()) {

				// Plain text convert (HTML strips)
				$content1 = strip_tags($this->input->post('content1'));
				$content2 = strip_tags($this->input->post('content2'));
				$content3 = strip_tags($this->input->post('content3'));

				$update = [
					'stage_title'   => $this->input->post('stage_title'),
					'content1'      => $content1,
					'content2'      => $content2,
					'content3'      => $content3,
				];

				$this->Front_model->update_stage($id, $update);

				$this->session->set_flashdata('success_msg', 'Stage updated successfully');
				redirect('admin/get_all_stages');
			}
		}

		$this->load->view('admin/header');
		$this->load->view('admin/pages/forms/edit_patient_stages', $data);
		$this->load->view('admin/footer');
	}




	// List images for a given stage (SHOW only)
	public function stage_images($stage_id)
	{
		if (!$this->session->userdata('aid')) redirect('admin/login');

		$data['stage']  = $this->Front_model->get_stage_by_id($stage_id); // ensure stage exists
		if (!$data['stage']) {
			$this->session->set_flashdata('error_msg', 'Stage not found');
			redirect('admin/get_all_stages');
		}

		$data['images'] = $this->Front_model->get_stage_images($stage_id);

		$this->load->view('admin/header');
		$this->load->view('admin/pages/tables/patient_stage_images_list', $data);
		$this->load->view('admin/footer');
	}


	public function edit_stage_image($stage_id, $id)
	{
		if (!$this->session->userdata('aid')) redirect('admin/login');

		$data['stage'] = $this->Front_model->get_stage_by_id($stage_id);
		if (!$data['stage']) {
			$this->session->set_flashdata('error_msg', 'Stage not found');
			redirect('admin/get_all_stages');
		}

		$data['item'] = $this->Front_model->get_stage_image_by_id($id);
		if (!$data['item']) {
			$this->session->set_flashdata('error_msg', 'Image record not found');
			redirect('admin/stage_images/' . $stage_id);
		}

		if ($this->input->method() === 'post') {

			$this->form_validation->set_rules('week_title', 'Week Title', 'trim|required');
			$this->form_validation->set_rules('description', 'Description', 'trim');

			if ($this->form_validation->run() !== FALSE) {

				$image_name = $data['item']->image; // OLD image name

				// Image Upload
				if (!empty($_FILES['image']['name'])) {
					$config['upload_path']   = './uploads/';
					$config['allowed_types'] = 'jpg|jpeg|png|webp';
					$config['encrypt_name']  = FALSE; // ❗ ORIGINAL NAME STORE
					$this->load->library('upload', $config);

					if ($this->upload->do_upload('image')) {

						// DELETE old file
						if ($image_name && file_exists('./uploads/' . $image_name)) {
							@unlink('./uploads/' . $image_name);
						}

						// NEW file name (ORIGINAL)
						$upload_data = $this->upload->data();
						$image_name = $upload_data['orig_name'];
					} else {
						$this->session->set_flashdata('error_msg', $this->upload->display_errors());
						redirect(current_url());
					}
				}

				// ❗ HTML REMOVE → Plain Text Save
				$plain_description = strip_tags($this->input->post('description'));

				// Prepare Data
				$update = [
					'week_title'     => $this->input->post('week_title'),
					'description'    => $plain_description,   // ✔ Plain text only
					'image'          => $image_name,
				];

				$this->Front_model->update_stage_image($id, $update);

				$this->session->set_flashdata('success_msg', 'Image updated successfully');
				redirect('admin/stage_images/' . $stage_id);
			}
		}

		$this->load->view('admin/header');
		$this->load->view('admin/pages/forms/edit_patient_stage_image', $data);
		$this->load->view('admin/footer');
	}





	public function edit_contact_info()
	{
		if ($this->session->userdata('aid') == "") redirect('admin/login');

		$this->load->model('Front_model');

		$data['info'] = $this->Front_model->get_contact_info();

		if ($this->input->method() === 'post') {

			$updateData = [
				'address' => $this->input->post('address'),
				'phone1'  => $this->input->post('phone1'),
				'phone2'  => $this->input->post('phone2'),
				'phone3'  => $this->input->post('phone3'),
				'email'   => $this->input->post('email'),

			];

			if ($this->Front_model->update_contact_info($updateData)) {
				$this->session->set_flashdata('success_msg', "Updated successfully!");
			} else {
				$this->session->set_flashdata('error_msg', "Update failed!");
			}

			redirect('admin/contact_info');
		}

		$this->load->view('admin/header');
		$this->load->view('admin/pages/forms/edit_contact_info', $data);
		$this->load->view('admin/footer');
	}



	public function contact_info()
	{
		if ($this->session->userdata('aid') == "") {
			redirect(base_url('admin/login'));
		}

		$this->load->model('Front_model');

		// Fetch single row
		$data['info'] = $this->Front_model->get_contact_info();

		// Load views
		$this->load->view("admin/header.php");
		$this->load->view("admin/pages/tables/contact_info.php", $data);
		$this->load->view("admin/footer.php");
	}



	public function edit_opening_hours()
	{
		if ($this->session->userdata('aid') == "") redirect('admin/login');

		$this->load->model('Front_model');

		$data['hours'] = $this->Front_model->get_opening_hours();

		if ($this->input->method() === 'post') {

			$updateData = $this->input->post();

			if ($this->Front_model->update_opening_hours($updateData)) {
				$this->session->set_flashdata('success_msg', "Opening Hours Updated!");
			} else {
				$this->session->set_flashdata('error_msg', "Update Failed!");
			}

			redirect('admin/opening_hours');
		}

		$this->load->view('admin/header');
		$this->load->view('admin/pages/forms/edit_opening_hours', $data);
		$this->load->view('admin/footer');
	}



	public function opening_hours()
	{
		if ($this->session->userdata('aid') == "") {
			redirect(base_url('admin/login'));
		}

		$this->load->model('Front_model');

		// Fetch single row
		$data['hours'] = $this->Front_model->get_opening_hours();

		// Load views
		$this->load->view("admin/header.php");
		$this->load->view("admin/pages/tables/opening_hours.php", $data);
		$this->load->view("admin/footer.php");
	}




	public function submit_contact_form()
	{
		$this->load->library('user_agent');
		$this->load->model('Front_model');

		$date = $this->input->post('date');
		$converted_date = date('Y-m-d', strtotime($date));

		$data = [
			'name'    => $this->input->post('name'),
			'email'   => $this->input->post('email'),
			'subject' => $this->input->post('subject'),
			'date'    => $converted_date,
			'message' => $this->input->post('message')
		];

		$this->Front_model->insert_contact_query($data);

		$this->session->set_flashdata('success', 'Your message has been sent successfully!');
	}






	public function show_contact_queries()
	{
		if ($this->session->userdata('aid') == "") {
			redirect(base_url('admin/login'));
		}

		$this->load->model('Front_model');

		$data['queries'] = $this->Front_model->get_contact_queries();

		$this->load->view("admin/header.php");
		$this->load->view("admin/pages/tables/contact_queries.php", $data);
		$this->load->view("admin/footer.php");
	}



	public function submit_appointment_form()
	{
		$this->load->model('Front_model');

		$date = $this->input->post('date');
		$converted_date = date('Y-m-d', strtotime($date));

		$data = [
			'name'    => $this->input->post('name'),
			'email'   => $this->input->post('email'),
			'mobile'  => $this->input->post('mobile'),
			'date'    => $converted_date,
			'message' => $this->input->post('message')
		];

		$this->Front_model->insert_appointment($data);

		$this->session->set_flashdata('success', 'Your appointment has been booked!');

		redirect($_SERVER['HTTP_REFERER']);
	}


	public function appointments()
	{
		if ($this->session->userdata('aid') == "") {
			redirect('admin/login');
		}

		$this->load->model('Front_model');

		$data['appointments'] = $this->Front_model->get_all_appointments();

		$this->load->view("admin/header.php");
		$this->load->view("admin/pages/tables/appointments.php", $data);
		$this->load->view("admin/footer.php");
	}



	//  End My functions 

}
