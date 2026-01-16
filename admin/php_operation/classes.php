<?php
class Scholarship{
    public $id;
    public $title;
    public $description;
    public $apply_status;
    public $min_grade;
    public $bg_image;
    public $activate;
    public $date_until;
    
}
class Administrator{
    public $id;
    public $username;
    public $password;
    public $name;
    public $admin_type;
    public $status;
    
} 
class User{
    public $id;
    public $username;
    public $password;
    public $name;
    public $firstname;
    public $middlename;
    public $lastname;
    public $extension;
    public $mobile_number;
    public $tel_number;
    public $email;
    public $fb_link; 
    public $picprofile;
    public $numofscholar;
    public $submit_date;
    public $submit_type;
    public $scholarship;
    public $scholarship_id;
    
} 
class Institution{
    public $id;
    public $username;
    public $password;
    public $firstname;
    public $middlename;
	public $name;
	public $lastname;
    public $extension;
    public $mobile_number;
    public $tel_number;
    public $email;
    public $fb_link; 
    public $picprofile; 
    public $schoolname; 
    public $school_id; 
    public $tot_stud; 
} 

class Application{
	public $form_id;
	public $userid;
	public $applicant_id;
	public $id;

	public $name;
	public $temp_name;
	public $cardimage;
	public $imgtemp;
	public $date;
	public $newimagename;
	public $newcardname;
	
	public $lastname;
	public $firstname;
	public $middlename;
	public $age;
	public $sex;
	public $placebirth;
	public $extension;
	public $birtdate;
	public $civilstatus;
	public $addressid;
	public $district;
	public $barangay;
	public $religionid;
	public $mobileno;
	public $telephoneno;
	public $indiradio;
	public $tribu;
	public $diffabledradio;
	public $pungkol;
	public $schoolnames;
	public $course;
	public $empedradio;
	public $emp;
	public $stu_income;
	public $nationalid;
	public $scholaradio;
	public $det;

	public $avg;
	public $elemschool;
	public $elemdeg;
	public $elemfrom;
	public $elemto;
	public $elemacad;
	public $secondschool;
	public $seconddeg;
	public $secondfrom;
	public $secondto;
	public $secondacad;
	public $vocschool;
	public $vocdeg;
	public $vocfrom;
	public $vocto;
	public $vocacad;

	public $flivingradio;
	public $f_name;
	public $f_address;
	public $f_occupation;
	public $f_education;
	public $f_salary;
	public $f_share;
	public $f_debts;
	public $mlivingradio;
	public $m_name;
	public $m_address;
	public $m_occupation;
	public $m_education;
	public $m_salary;
	public $m_share;
	public $m_debts;
	public $homeradio;
	public $ypurchased;
	public $homeprice;
	public $amountrent;

	public $childname;
	public $childage;
	public $childcourseyr;
	public $childoccupation;
	
	public $success_grade;
	public $success_educ;
	public $success_parent;
	public $success_child;
  }
  class Graduate{

    public $id;
    public $firstname;
    public $middlename;
    public $lastname;
    public $name;
    public $ext;
    public $address;
    public $mobile;
    public $telephone;
    public $email;
    public $fblink;
    public $username;
    public $password;
    public $school;
    public $school_name;
    public $course;
    public $course_name;
    public $year_started;
    public $year_graduated;
    public $scholarship;
    public $scholarship_name;
    public $employer;
    public $position;
    public $no_of_years;
    public $picprofile;


}

class tbl_inst_file_req_sub{
    public $id;
    public $req_id;
    public $docname;
    public $filename; 
    public $submit_date; 
    public $comments; //extra for tbl_inst_req

}

class User_Notif{
    public $email;
    public $phone; 

}

?>
