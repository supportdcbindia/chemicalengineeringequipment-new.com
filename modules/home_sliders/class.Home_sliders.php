<?php
class Home_sliders extends Base{
	
	protected $tableName = 'home_sliders';
	protected $primaryKey = 'id';


	public function validate($_options){ 
		$validate=true;

		// if($this->getImage()==""){
		// 	Notification::pushError("Please select Image");
		// 	$validate=false;
		// }

		if($this->getHtml()==""){
			Notification::pushError("Please enter Phone Number");
			$validate=false;
		}
        if($this->getStatus()==""){
			Notification::pushError("Please select Status");
			$validate=false;
		}
		if($this->getOrder_no()==""){
			Notification::pushError("Please enter Message");
			$validate=false;
		}
		
		return $validate;		
	}
	
	public function fetchAll($where="1=1", $orderby='', $count=null, $offset=null) { 
		return $this->all($where, $orderby, $count, $offset);
	}
	
	public function addHome_sliders(){
		$this->id = $this->addDb();
		return $this->id;
	}
	
	public function updateHome_sliders($fieldArray=array(), $where){
		return $this->updateDb($fieldArray, $where);
	}
	
	public function deleteHome_sliders($where){
		$this->deleteDb($where);
	}
	
	public function getHome_slidersList($where=" 1=1 ", $order="id desc", $start=null, $length=null){
		return $this->fetchAll($where, $order, $start, $length);
	}

	public function customSql($sql){
		return $this->customQuery($sql);
	}
}
