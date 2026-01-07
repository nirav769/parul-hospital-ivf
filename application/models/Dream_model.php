<?php
class Dream_model extends CI_Model
{

        public function __construct()
        {
                $this->load->database();
        }


        // 🔹 Banner Data
        public function get_banner()
        {
                return $this->db->get('home_banner')->row();
        }

        // 🔹 About Section
        public function get_about()
        {
                return $this->db->get('home_about')->row();
        }



        public function get_fertility()
        {
                return $this->db->get('fertility_center')->row();
        }



        public function get_services()
        {
                return $this->db->get('fertility_center_services')->result();
        }

        public function get_service_title()
        {
                return $this->db->get('our_service_title')->row();
        }

        public function our_services()
        {
                return $this->db->get('our_services')->result();
        }


        // 🔹 Patient Guide
        public function get_patient_guide()
        {
                return $this->db->get('home_patient_guide')->result();
        }

        public function get_patient_guide_by_id($id = 1)
        {
                return $this->db->get_where('home_patient_guide', ['id' => $id])->row();
        }



        public function get_doctors()
        {
                return $this->db->get('doctors')->result();
        }



        public function get_doctor_degrees($doctor_id)
        {
                return $this->db->where('doctor_id', $doctor_id)->get('doctor_degrees')->result();
        }

        public function home_info_section_one()
        {
                return $this->db->get('home_info_section_one')->row();
        }


        public function home_info_section_two()
        {
                return $this->db->get('home_info_section_two')->row();
        }

        public function home_info_section_three()
        {
                return $this->db->get('home_info_section_three')->row();
        }






        public function get_about_us()
        {
                return $this->db->get('about_us')->row(); // single record
        }

        public function get_why_parul_hospital()
        {
                return $this->db->get('why_parul_hospital')->row(); // single record
        }



        public function get_our_mission()
        {
                return $this->db->get('about_our_mission')->row(); // single record
        }


        public function get_our_vision()
        {
                return $this->db->get('about_our_vision')->row(); // single record
        }


        public function video_gallery()
        {
                return $this->db->get('video_gallery')->result();
        }


        public function get_video_image()
        {
                return $this->db->get_where('video_gallery', ['id' => 1])->row();
        }


        public function get_infrastructure()
        {
                return $this->db->get('infrastructure')->row(); //  
        }



        public function for_patient_1st_section()
        {
                return $this->db->where('id', 1)->get('for_patient')->row();
        }


        public function get_patient_stages()
        {
                return $this->db->order_by('id', 'ASC')->get('patient_stages')->result();
        }


        public function get_patient_stage_images($stage_id)
        {
                return $this->db
                        ->where('stage_id', $stage_id)
                        ->order_by('id', 'ASC')
                        ->get('patient_stage_images')
                        ->result();
        }



        public function for_patient_2nd_section()
        {
                return $this->db->where('id', 2)->get('for_patient')->row();
        }



        public function for_patient_3rd_section()
        {
                return $this->db->where('id', 3)->get('for_patient')->row();
        }



        public function get_all_blogs()
        {
                $this->db->order_by('id', 'DESC');
                return $this->db->get('blog')->result();
        }



        public function contact_info()
        {
                return $this->db->get('contact_info')->row();
        }


        public function opening_hours()
        {
                return $this->db->get('opening_hours')->row();
        }
}
