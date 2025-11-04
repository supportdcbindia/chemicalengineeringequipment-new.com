<?php
class Machines extends Base{
	
	protected $tableName = 'machines';
	protected $primaryKey = 'id';


	public function validate($_options){ 
		$validate=true;

		// if($this->getImage()==""){
		// 	Notification::pushError("Please select Image");
		// 	$validate=false;
		// }

		if($this->getTitle()==""){
			Notification::pushError("Please enter Title");
			$validate=false;
		}
        if($this->getUrl()==""){
			Notification::pushError("Please enter Url");
			$validate=false;
		}
        if($this->getSmall_description()==""){
			Notification::pushError("Please enter small Description");
			$validate=false;
		}
        if($this->getDescription()==""){
			Notification::pushError("Please enter Description");
			$validate=false;
		}
		
		return $validate;		
	}
	
	public function fetchAll($where="1=1", $orderby='', $count=null, $offset=null) { 
		return $this->all($where, $orderby, $count, $offset);
	}
	
	public function addMachines(){
		$this->id = $this->addDb();
		return $this->id;
	}
	
	public function updateMachines($fieldArray=array(), $where){
		return $this->updateDb($fieldArray, $where);
	}
	
	public function deleteMachines($where){
		$this->deleteDb($where);
	}
	
	public function getMachinesList($where=" 1=1 ", $order="id desc", $start=null, $length=null){
		return $this->fetchAll($where, $order, $start, $length);
	}

	public function customSql($sql){
		return $this->customQuery($sql);
	}
}
