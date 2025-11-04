<?php
class Testimonials extends Base{
	
	protected $tableName = 'testimonials';
	protected $primaryKey = 'id';


	public function validate($_options){ 
		$validate=true;

        if($this->getName()==""){
			Notification::pushError("Please enter Name");
			$validate=false;
		}
        if($this->getDesignation()==""){
			Notification::pushError("Please enter Designation");
			$validate=false;
		}
		if($this->getMessage()==""){
			Notification::pushError("Please enter Dessage");
			$validate=false;
		}
		if($this->getImage_alt_text()==""){
			Notification::pushError("Please enter Image alt text");
			$validate=false;
		}


		
		return $validate;		
	}
	
	public function fetchAll($where="1=1", $orderby='', $count=null, $offset=null) { 
		return $this->all($where, $orderby, $count, $offset);
	}
	
	public function addTestimonials(){
		$this->id = $this->addDb();
		return $this->id;
	}
	
	public function updateTestimonials($fieldArray=array(), $where){
		return $this->updateDb($fieldArray, $where);
	}
	
	public function deleteTestimonials($where){
		$this->deleteDb($where);
	}
	
	public function getTestimonialsList($where=" 1=1 ", $order="id desc", $start=null, $length=null){
		return $this->fetchAll($where, $order, $start, $length);
	}

	public function customSql($sql){
		return $this->customQuery($sql);
	}
}
