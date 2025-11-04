<?php
class Job_posting extends Base{
	
	protected $tableName = 'job_posting';
	protected $primaryKey = 'id';
	


	

	public function validate($_options){ 
		$validate=true;
       

		if($this->getJobName()==""){
			Notification::pushError("Please enter Job Name");
			$validate=false;
		}

		if($this->getDepartment()==""){
			Notification::pushError("Please enter Department");
			$validate=false;
		}
        if($this->getPostType()==""){
			Notification::pushError("Please enter Post Type");
			$validate=false;
		}
        if($this->getJobPosition()==""){
			Notification::pushError("Please enter Job Position");
			$validate=false;
		}
        if($this->getLocation()==""){
			Notification::pushError("Please enter Location");
			$validate=false;
		}
        if($this->getJobDescription()==""){
			Notification::pushError("Please enter Job Description");
			$validate=false;
		}
        if($this->getJobRequirements()==""){
			Notification::pushError("Please enter Job Requirements");
			$validate=false;
		}
		if($this->getPostOpning_date()==""){
			Notification::pushError("Please enter Post Opning Date");
			$validate=false;
		}
        if($this->getPostClosing_date()==""){
			Notification::pushError("Please enter Post Closing Date");
			$validate=false;
		}
        
    

		
		return $validate;		
	}
	
	public function fetchAll($where="1=1", $orderby='', $count=null, $offset=null) { 
		return $this->all($where, $orderby, $count, $offset);
	}
	
	public function addJob_posting(){
		$this->id = $this->addDb();
		return $this->id;
	}
	
	public function updateJob_posting($fieldArray=array(), $where){
		return $this->updateDb($fieldArray, $where);
	}
	
	public function deleteJob_posting($where){
		$this->deleteDb($where);
	}
	
	public function getJob_postingList($where=" 1=1 ", $order="id desc", $start=null, $length=null){
		return $this->fetchAll($where, $order, $start, $length);
	}

	public function customSql($sql){
		return $this->customQuery($sql);
	}
}
