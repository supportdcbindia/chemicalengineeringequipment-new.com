<?php
class Careers extends Base{
	
	protected $tableName = 'careers';
	protected $primaryKey = 'id';
	


	

	public function validate($_options){ 
		$validate=true;
       

		if($this->getfname()==""){
			Notification::pushError("Please enter First Name");
			$validate=false;
		}else if( !preg_match("/^[a-zA-Z ]*$/",trim($this->getfname()))){
			Notification::pushError("Please enter valid First Name");
			$validate=false;
		}

		if($this->getLname()==""){
			Notification::pushError("Please enter Last Name");
			$validate=false;
		}else if( !preg_match("/^[a-zA-Z ]*$/", trim($this->getLname()))){
			Notification::pushError("Please enter valid Last Name");
			$validate=false;
		}
        if($this->getAddress()==""){
			Notification::pushError("Please enter Address");
			$validate=false;
		}
        if($this->getCity()==""){
			Notification::pushError("Please enter City");
			$validate=false;
		}
        if($this->getState()==""){
			Notification::pushError("Please enter State");
			$validate=false;
		}
        if($this->getZip()==""){
			Notification::pushError("Please enter Zip");
			$validate=false;
		}
        if($this->getCountry()==""){
			Notification::pushError("Please enter Country");
			$validate=false;
		}
		// if($this->getPhone()==""){
		// 	Notification::pushError("Please enter Phone Number");
		// 	$validate=false;
		// }else if (!is_numeric(trim($this->getPhone()))){
		// 	Notification::pushError("Please enter valid Phone Number");
		// 	$validate=false;
		// }
        // if($this->getP_code()==""){
		// 	Notification::pushError("Please enter Code");
		// 	$validate=false;
		// }
        if($this->getMobile()==""){
			Notification::pushError("Please enter Mobile Number");
			$validate=false;
		}else if (!is_numeric(trim($this->getMobile()))){
			Notification::pushError("Please enter valid Mobile Number");
			$validate=false;
		}
		if(trim($this->getEmail())==""){
			Notification::pushError("Please enter Email");
			$validate=false;
		}elseif($this->getEmail()!=""){
			$regex = '/^[_a-zA-Z0-9-]+(\.[_a-zA-Z0-9-]+)*@[a-zA-Z0-9-]+(\.[a-zA-Z0-9-]+)*(\.[a-zA-Z]{2,3})$/'; 
			if (!preg_match($regex,$this->getEmail())) {
				Notification::pushError("Please enter valid Email");
				$validate=false;
			}
		}
		if($this->getDob()==""){
			Notification::pushError("Please enter Date of Birth");
			$validate=false;
		}
        if($this->getPresent_company()==""){
			Notification::pushError("Please enter Present Company");
			$validate=false;
		}
        if($this->getPresent_designation()==""){
			Notification::pushError("Please enter Interested Products");
			$validate=false;
		}
		if($this->getPresent_job_location()==""){
			Notification::pushError("Please enter Present Job Location");
			$validate=false;
		}
		if($this->getPresent_job_description()==""){
			Notification::pushError("Please enter Present Job Description / Role Responsibilities");
			$validate=false;
		}
		if($this->getNotice_period()==""){
			Notification::pushError("Please enter Notice Period");
			$validate=false;
		}
        if($this->getQualification()==""){
			Notification::pushError("Please enter Message");
			$validate=false;
		}
        if($this->getT_exp()==""){
			Notification::pushError("Please enter Total Experience");
			$validate=false;
		}
		if($this->getP_ctc()==""){
			Notification::pushError("Please enter Present Ctc");
			$validate=false;
		}
		if($this->getPost_apply()==""){
			Notification::pushError("Please enter Post Apply");
			$validate=false;
		}
		if($this->getE_ctc()==""){
			Notification::pushError("Please enter Expected Ctc");
			$validate=false;
		}
		if($this->getImage()==""){
			Notification::pushError("Please enter Image");
			$validate=false;
		}
		if($this->getResume()==""){
			Notification::pushError("Please enter Resume");
			$validate=false;
		}
		// if($this->getMessage()==""){
		// 	Notification::pushError("Please enter Message");
		// 	$validate=false;
		// }

		
		return $validate;		
	}
	
	public function fetchAll($where="1=1", $orderby='', $count=null, $offset=null) { 
		return $this->all($where, $orderby, $count, $offset);
	}
	
	public function addCareers(){
		$this->id = $this->addDb();
		return $this->id;
	}
	
	public function updateCareers($fieldArray=array(), $where){
		return $this->updateDb($fieldArray, $where);
	}
	
	public function deleteCareers($where){
		$this->deleteDb($where);
	}
	
	public function getCareersList($where=" 1=1 ", $order="id desc", $start=null, $length=null){
		return $this->fetchAll($where, $order, $start, $length);
	}

	public function customSql($sql){
		return $this->customQuery($sql);
	}
}
