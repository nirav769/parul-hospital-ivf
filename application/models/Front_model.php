<?php

class Front_model extends CI_Model
{
  public function __construct()
  {
    $this->load->database();
  }
  public function login_user($email, $pass)
  {

    $this->db->select('*');
    $this->db->from('user');
    $this->db->where("(email = '$email' OR number = '$email')");
    $this->db->where('password', $pass);

    if ($query = $this->db->get()) {
      return $query->row_array();
    } else {
      return false;
    }
  }

  public function address_check($uid)
  {

    $this->db->select('*');
    $this->db->from('user_addresses');
    $this->db->where('user_id', $uid);

    if ($query = $this->db->get()) {
      return $query->row_array();
    } else {
      return false;
    }
  }

  public function login_admin($email, $pass)
  {

    $this->db->select('*');
    $this->db->from('admin');
    $this->db->where('email', $email);
    $this->db->where('password', $pass);

    if ($query = $this->db->get()) {
      return $query->row_array();
    } else {
      return false;
    }
  }
  public function get_users()
  {
    $this->db->select('user.*');
    $this->db->from('user');

    $query = $this->db->get();
    return $query->result_array();
  }
  public function get_product_by_id($product_id)
  {
    return $this->db->get_where('products', array('product_id' => $product_id), 1)->row();
  }

  public function update_payment($data, $id)
  {
    $this->db->where('order_id', $id);
    if ($this->db->update('orders', $data)) {
      return true;
    } else {
      return false;
    }
  }

  public function get_order_by_id($id)
  {
    return $this->db->get_where('orders', array('order_id' => $id), 1)->row();
  }

  public function get_user_by_id($id)
  {
    return $this->db->get_where('user', array('id' => $id), 1)->row();
  }

  public function get_admin_by_id($id)
  {
    return $this->db->get_where('admin', array('id' => $id), 1)->row();
  }

  public function get_blog_by_id($id)
  {
    return $this->db->get_where('blog', array('id' => $id), 1)->row();
  }
  public function get_services_by_id($id)
  {
    return $this->db->get_where('services', array('id' => $id), 1)->row();
  }
  public function get_solution_by_id($id)
  {
    return $this->db->get_where('solution', array('id' => $id), 1)->row();
  }

  public function get_address_by_id($id)
  {
    return $this->db->get_where('user_addresses', array('address_id' => $id), 1)->row();
  }

  public function get_recipe_by_id($id)
  {
    return $this->db->get_where('recipes', array('recipe_id' => $id), 1)->row();
  }

  public function update_blog($data, $id)
  {
    $this->db->where('id', $id);
    if ($this->db->update('blog', $data)) {
      return true;
    } else {
      return false;
    }
  }

  public function update_services($data, $id)
  {
    $this->db->where('id', $id);
    if ($this->db->update('services', $data)) {
      return true;
    } else {
      return false;
    }
  }

  public function update_solution($data, $id)
  {
    $this->db->where('id', $id);
    $update = $this->db->update('solution', $data);
    if ($update) {
      return true;
    } else {
      return false;
    }
  }



  public function update_recipe($data, $recipe_id)
  {
    $this->db->where('recipe_id', $recipe_id);
    if ($this->db->update('recipes', $data)) {
      return true;
    } else {
      return false;
    }
  }

  public function update_product($data, $product_id)
  {
    $this->db->where('product_id', $product_id);
    if ($this->db->update('products', $data)) {
      return true;
    } else {
      return false;
    }
  }

  public function get_user_orders($user_id)
  {
    return $this->db->get_where('orders', array('user_id' => $user_id))->result();
  }


  public function delete_cart_item($cart_id)
  {
    $this->db->where('cart_id', $cart_id);
    if ($this->db->delete('cart_items')) {
      return true;
    } else {
      return false;
    }
  }

  public function get_products_by_name($product_name)
  {
    return $this->db->select('products.*')
      ->from('products')
      ->like('LOWER(`product_name`)', strtolower($product_name), 'both')
      ->get()->result();
  }

  public function clear_cart($user_id)
  {
    $this->db->where('user_id', $user_id);
    if ($this->db->delete('cart_items')) {
      return true;
    } else {
      return false;
    }
  }

  public function is_new_cart_item($user_id, $product_id)
  {
    $isNew = $this->db->get_where('cart_items', array('user_id' => $user_id, 'product_id' => $product_id), 1);
    if ($isNew->num_rows() > 0) {
      return false;
    } else {
      return true;
    }
  }

  public function get_user_cart($user_id)
  {
    return $this->db->get_where('cart_items', array('user_id' => $user_id))->result();
  }

  public function get_cart_by_userid($user_id)
  {
    return $this->db->get_where('cart', array('user_id' => $user_id), 1)->row();
  }




  public function email_check($email)
  {



    $this->db->select('*');

    $this->db->from('user');

    $this->db->where('email', $email);

    $query = $this->db->get();



    if ($query->num_rows() > 0) {

      return false;
    } else {

      return true;
    }
  }

  public function email_check_update($email, $id)
  {



    $this->db->select('*');

    $this->db->from('user');

    $this->db->where('email', $email);
    $this->db->where('id !=', $id);

    $query = $this->db->get();



    if ($query->num_rows() > 0) {

      return false;
    } else {

      return true;
    }
  }


  public function register_user($user)
  {



    return $this->db->insert('user', $user);
  }

  public function delete_user($id)
  {
    $this->db->where('id', $id);
    return $this->db->delete('user');
  }

  public function delete_product($id)
  {
    $this->db->where('product_id', $id);
    return $this->db->delete('products');
  }

  public function update_user($user, $id)
  {



    $this->db->where('id', $id);

    return $this->db->update('user', $user);
  }

  public function update_admin($user, $id)
  {



    $this->db->where('id', $id);

    return $this->db->update('admin', $user);
  }

  public function password_check_admin($password, $id)
  {



    $this->db->select('*');

    $this->db->from('admin');

    $this->db->where('password', $password);

    $this->db->where('id', $id);

    $query = $this->db->get();



    if ($query->num_rows() > 0) {

      return true;
    } else {

      return false;
    }
  }

  public function password_check($password, $id)
  {



    $this->db->select('*');

    $this->db->from('admin');

    $this->db->where('password', $password);

    $this->db->where('id', $id);

    $query = $this->db->get();



    if ($query->num_rows() > 0) {

      return true;
    } else {

      return false;
    }
  }


  public function change_pass_admin($npassword, $id)

  {

    $this->load->helper('url');



    $data = array(

      'password' => $npassword

    );



    $this->db->where('id', $id);

    return $this->db->update('admin', $data);
  }

  public function change_pass($npassword, $id)

  {

    $this->load->helper('url');



    $data = array(

      'password' => $npassword

    );



    $this->db->where('id', $id);

    return $this->db->update('admin', $data);
  }



  public function get_user($id)

  {

    $query = $this->db->get_where('admin', array('id' => $id), 1);

    return $query->row();
  }
  public function get_portfolio_by_id($portfolio_id)
  {
    return $this->db->get_where('portfolio', array('id' => $portfolio_id), 1)->row();
  }
  public function update_portfolio($data, $portfolio_id)
  {
    $this->db->where('id', $portfolio_id);
    if ($this->db->update('portfolio', $data)) {
      return true;
    } else {
      return false;
    }
  }

  public function get_testimonial_by_id($id)
  {
    return $this->db->get_where('testimonial', array('id' => $id), 1)->row();
  }
  public function update_testimonial($data, $id)
  {
    $this->db->where('id', $id);
    if ($this->db->update('testimonial', $data)) {
      return true;
    } else {
      return false;
    }
  }













  //My new Functions
  public function get_banner_by_id($id)
  {
    $query = $this->db->get_where('home_banner', ['id' => $id]);
    return $query->row();
  }

  public function update_banner($data, $id)
  {
    $this->db->where('id', $id);
    return $this->db->update('home_banner', $data);
  }




  public function get_doctor_by_id($id)
  {
    return $this->db->where('id', $id)->get('doctors')->row();
  }

  public function update_doctor($id, $data)
  {
    return $this->db->where('id', $id)->update('doctors', $data);
  }

  public function get_all_doctors()
  {
    return $this->db->order_by('id', 'ASC')->get('doctors')->result();
  }



  public function insert_doctor_degree($data)
  {
    return $this->db->insert('doctor_degrees', $data);
  }

  public function get_doctor_degree_by_id($id)
  {
    return $this->db->where('id', $id)->get('doctor_degrees')->row();
  }

  public function update_doctor_degree($id, $data)
  {
    return $this->db->where('id', $id)->update('doctor_degrees', $data);
  }

  public function delete_doctor_degree($id)
  {
    return $this->db->where('id', $id)->delete('doctor_degrees');
  }

  public function get_all_doctor_degrees()
  {
    return $this->db->order_by('id', 'ASC')->get('doctor_degrees')->result();
  }

  // JOIN to show doctor name
  public function get_all_doctor_degrees_with_doctor_name()
  {
    $this->db->select('doctor_degrees.*, doctors.name as doctor_name');
    $this->db->from('doctor_degrees');
    $this->db->join('doctors', 'doctors.id = doctor_degrees.doctor_id');
    $this->db->order_by('doctor_degrees.id', 'ASC');
    return $this->db->get()->result();
  }


  public function get_all_fertility_centers()
  {
    return $this->db->get('fertility_center')->result();
  }

  public function get_fertility_center_by_id($id)
  {
    return $this->db->where('id', $id)->get('fertility_center')->row();
  }

  public function update_fertility_center($data, $id)
  {
    return $this->db->where('id', $id)->update('fertility_center', $data);
  }




  public function insert_fertility_center_services($data)
  {
    return $this->db->insert('fertility_center_services', $data);
  }

  public function get_all_fertility_center_services()
  {
    return $this->db->get('fertility_center_services')->result();
  }

  public function get_fertility_center_services_by_id($id)
  {
    return $this->db->where('id', $id)->get('fertility_center_services')->row();
  }

  public function update_fertility_center_services($data, $id)
  {
    return $this->db->where('id', $id)->update('fertility_center_services', $data);
  }

  public function delete_fertility_center_services($id)
  {
    return $this->db->delete('fertility_center_services', ['id' => $id]);
  }






  public function get_service_by_id($id)
  {
    return $this->db->where('id', $id)->get('our_services')->row();
  }

  public function update_service($data, $id)
  {
    return $this->db->where('id', $id)->update('our_services', $data);
  }




  public function get_service_title()
  {
    return $this->db->get('our_service_title')->row();
  }
  public function update_service_title($data, $id)
  {
    return $this->db->where('id', $id)->update('our_service_title', $data);
  }







  public function get_section_one()
  {
    return $this->db->get('home_info_section_one')->row();
  }

  public function get_section_two()
  {
    return $this->db->get('home_info_section_two')->row();
  }

  public function get_section_three()
  {
    return $this->db->get('home_info_section_three')->row();
  }


  public function update_section_one($data, $id)
  {
    return $this->db->where('id', $id)->update('home_info_section_one', $data);
  }

  public function update_section_two($data, $id)
  {
    return $this->db->where('id', $id)->update('home_info_section_two', $data);
  }

  public function update_section_three($data, $id)
  {
    return $this->db->where('id', $id)->update('home_info_section_three', $data);
  }





  public function get_about_by_id($id)
  {
    $query = $this->db->get_where('home_about', ['id' => $id]);
    return $query->row();
  }

  public function update_about($data, $id)
  {
    $this->db->where('id', $id);
    return $this->db->update('home_about', $data);
  }


  public function get_all_videos()
  {
    return $this->db->order_by('id', 'ASC')->get('video_gallery')->result();
  }

  public function get_video_by_id($id)
  {
    return $this->db->get_where('video_gallery', ['id' => $id])->row();
  }

  public function update_video($data, $id)
  {
    $this->db->where('id', $id);
    return $this->db->update('video_gallery', $data);
  }





  // Fetch all records
  public function get_all_patient_guides()
  {
    $query = $this->db->get('home_patient_guide');
    return $query->result();
  }

  // Fetch specific record by ID
  public function get_patient_guide_by_id($id)
  {
    $query = $this->db->get_where('home_patient_guide', ['id' => $id]);
    return $query->row();
  }

  // Update specific record
  public function update_patient_guide($data, $id)
  {
    $this->db->where('id', $id);
    return $this->db->update('home_patient_guide', $data);
  }



  // Get all about records
  public function get_all_about_us()
  {
    $query = $this->db->get('about_us');
    return $query->result();
  }

  // Get specific record
  public function get_about_us_by_id($id)
  {
    $query = $this->db->get_where('about_us', ['id' => $id]);
    return $query->row();
  }

  // Update record
  public function update_about_us($data, $id)
  {
    $this->db->where('id', $id);
    return $this->db->update('about_us', $data);
  }


  // Get all Why Parul Hospital records
  public function get_all_why_parul_hospital()
  {
    $query = $this->db->get('why_parul_hospital');
    return $query->result();
  }

  // Get specific record by ID
  public function get_why_parul_hospital_by_id($id)
  {
    $query = $this->db->get_where('why_parul_hospital', ['id' => $id]);
    return $query->row();
  }

  // Update record
  public function update_why_parul_hospital($data, $id)
  {
    $this->db->where('id', $id);
    return $this->db->update('why_parul_hospital', $data);
  }




  // ================= OUR MISSION =================

  // Get all records
  public function get_all_our_mission()
  {
    return $this->db->get('about_our_mission')->result();
  }

  // Get by ID
  public function get_our_mission_by_id($id)
  {
    return $this->db->get_where('about_our_mission', ['id' => $id])->row();
  }

  // Update record
  public function update_our_mission($data, $id)
  {
    $this->db->where('id', $id);
    return $this->db->update('about_our_mission', $data);
  }


  // ================= OUR VISION =================

  // Get all records
  public function get_all_our_vision()
  {
    return $this->db->get('about_our_vision')->result();
  }

  // Get by ID
  public function get_our_vision_by_id($id)
  {
    return $this->db->get_where('about_our_vision', ['id' => $id])->row();
  }

  // Update record
  public function update_our_vision($data, $id)
  {
    $this->db->where('id', $id);
    return $this->db->update('about_our_vision', $data);
  }




  // Get infrastructure data
  public function get_infrastructure()
  {
    return $this->db->get_where('infrastructure', ['id' => 1])->row();
  }

  // Update infrastructure images
  public function update_infrastructure($data, $id = 1)
  {
    $this->db->where('id', $id);
    return $this->db->update('infrastructure', $data);
  }



  // for patient 

  // Get all 3 sections
  public function get_all()
  {
    return $this->db->order_by('id', 'ASC')->get('for_patient')->result();
  }

  // Get by section type
  public function get_by_type($section_type)
  {
    return $this->db->get_where('for_patient', ['section_type' => $section_type])->row();
  }

  // Get by ID
  public function get_by_id($id)
  {
    return $this->db->get_where('for_patient', ['id' => $id])->row();
  }

  // Update Section
  public function update_section($id, $data)
  {
    return $this->db->where('id', $id)->update('for_patient', $data);
  }




  // for stages 

  // Get all 4 stage items
  public function get_all_stage()
  {
    return $this->db->get('patient_stages')->result();
  }

  // Get Single stage item
  public function get_stage_by_id($id)
  {
    return $this->db->get_where('patient_stages', ['id' => $id])->row();
  }

  // Update stage item
  public function update_stage($id, $data)
  {
    return $this->db->where('id', $id)->update('patient_stages', $data);
  }


  // get all images for a stage (show only)
  public function get_stage_images($stage_id)
  {
    return $this->db
      ->where('stage_id', (int)$stage_id)
      ->order_by('display_order', 'ASC')
      ->get('patient_stage_images')
      ->result();
  }

  // get single image record by id (for edit)
  public function get_stage_image_by_id($id)
  {
    return $this->db->get_where('patient_stage_images', ['id' => (int)$id])->row();
  }

  // update image record (only update fields)
  public function update_stage_image($id, $data)
  {
    return $this->db->where('id', (int)$id)->update('patient_stage_images', $data);
  }




  // contact us
  public function get_contact_info()
  {
    return $this->db->get_where('contact_info', ['id' => 1])->row();
  }

  public function update_contact_info($data)
  {
    $this->db->where('id', 1);
    return $this->db->update('contact_info', $data);
  }



  // opening_hours
  public function get_opening_hours()
  {
    return $this->db->get_where('opening_hours', ['id' => 1])->row();
  }

  public function update_opening_hours($data)
  {
    $this->db->where('id', 1);
    return $this->db->update('opening_hours', $data);
  }



  // Insert Query from Front-end Contact Form
  public function insert_contact_query($data)
  {
    return $this->db->insert('contact_us', $data);
  }

  // Get all contact queries for Admin
  public function get_contact_queries()
  {
    return $this->db->order_by('id', 'DESC')->get('contact_us')->result();
  }

  //appointment
  public function insert_appointment($data)
  {
    return $this->db->insert('appointments', $data);  // updated table
  }

  public function get_all_appointments()
  {
    return $this->db->order_by('id', 'DESC')->get('appointments')->result(); // updated table
  }
}
