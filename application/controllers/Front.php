<?php

class Front extends CI_Controller
{

	public function __construct()
	{
		parent::__construct();
		$this->load->library('session');
		$this->load->helper('url_helper');
		$this->load->model('Dream_model');
	}

	public function index()
	{
		$data['banner'] = $this->Dream_model->get_banner();
		$data['about'] = $this->Dream_model->get_about();
		$data['fertility'] = $this->Dream_model->get_fertility();
		$data['services'] = $this->Dream_model->get_services();

		$data['service_title'] = $this->Dream_model->get_service_title();
		$data['our_services'] = $this->Dream_model->our_services();
		$data['guides'] = $this->Dream_model->get_patient_guide();
		$data['guide_img'] = $this->Dream_model->get_patient_guide_by_id(1);
		$data['doctors'] = $this->Dream_model->get_doctors();

		$data['home_info_section_one'] = $this->Dream_model->home_info_section_one();
		$data['home_info_section_two'] = $this->Dream_model->home_info_section_two();
		$data['home_info_section_three'] = $this->Dream_model->home_info_section_three();



		$this->load->view('front/header.php');
		$this->load->view('front/home.php', $data);
		$this->load->view('front/footer.php');
	}



	public function about_us()
	{

		$data['about'] = $this->Dream_model->get_about_us();
		$data['doctors'] = $this->Dream_model->get_doctors();
		$data['video_gallery'] = $this->Dream_model->video_gallery();
		$data['video_image'] = $this->Dream_model->get_video_image();

		$data['home_info_section_three'] = $this->Dream_model->home_info_section_three();


		$this->load->view('front/header.php');
		$this->load->view('front/about.php', $data);
		$this->load->view('front/footer.php');
	}


	public function why_parul_hospital()
	{
		$data['why_parul'] = $this->Dream_model->get_why_parul_hospital();
		$data['home_info_section_three'] = $this->Dream_model->home_info_section_three();



		$this->load->view('front/header.php');
		$this->load->view('front/why_parul_hospital.php', $data);
		$this->load->view('front/footer.php');
	}

	public function our_mission_vision()
	{

		$data['our_mission'] = $this->Dream_model->get_our_mission();
		$data['our_vision'] = $this->Dream_model->get_our_vision();
		$data['home_info_section_three'] = $this->Dream_model->home_info_section_three();

		$this->load->view('front/header.php');
		$this->load->view('front/our_mission_vision.php', $data);
		$this->load->view('front/footer.php');
	}

	public function infrastructure()
	{

		$data['infrastructure'] = $this->Dream_model->get_infrastructure();
		$data['home_info_section_three'] = $this->Dream_model->home_info_section_three();

		$this->load->view('front/header.php');
		$this->load->view('front/infrastructure.php', $data);
		$this->load->view('front/footer.php');
	}

	public function contact_us()
	{

		$data['contact_info'] = $this->Dream_model->contact_info();
		$data['opening_hours'] = $this->Dream_model->opening_hours();

		$this->load->view('front/header.php');
		$this->load->view('front/contact_us.php', $data);
		$this->load->view('front/footer.php');
	}

	public function appoinment()
	{
		$data['home_info_section_one'] = $this->Dream_model->home_info_section_one();
		$data['home_info_section_three'] = $this->Dream_model->home_info_section_three();


		$this->load->view('front/header.php');
		$this->load->view('front/appoinment.php', $data);
		$this->load->view('front/footer.php');
	}


	public function patient()
	{
		$data['for_patient_1st_section'] = $this->Dream_model->for_patient_1st_section();
		$data['stages'] = $this->Dream_model->get_patient_stages();

		$data['stage_images'] = $this->Dream_model->get_patient_stage_images(4);

		$data['for_patient_2nd_section'] = $this->Dream_model->for_patient_2nd_section();
		$data['for_patient_3rd_section'] = $this->Dream_model->for_patient_3rd_section();
		$data['home_info_section_three'] = $this->Dream_model->home_info_section_three();

		$data['video_gallery'] = $this->Dream_model->video_gallery();
		$data['video_image'] = $this->Dream_model->get_video_image();



		$this->load->view('front/header.php');
		$this->load->view('front/patient.php', $data);
		$this->load->view('front/footer.php');
	}



	public function services($id = null)
	{
		$this->load->model('Dream_model');

		$data['our_services'] = $this->Dream_model->our_services();
		$data['service_title'] = $this->Dream_model->get_service_title();

		// Active tab
		$data['active_id'] = $id ?? ($data['our_services'][0]->id);

		$this->load->view('front/header', $data);
		$this->load->view('front/services', $data);
		$this->load->view('front/footer');
	}



	public function blog()
	{
		$data['blogs'] = $this->Dream_model->get_all_blogs();

		$this->load->view('front/header.php');
		$this->load->view('front/blog.php', $data);
		$this->load->view('front/footer.php');
	}
}
