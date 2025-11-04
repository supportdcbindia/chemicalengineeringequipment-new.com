<?php
class States extends Base{
	
	protected $tableName = 'states';
	protected $primaryKey = 'id';
	


	

	public function validate($_options){ 
		$validate=true;
		if($this->getLom_lead_id()==""){
			Notification::pushError("Please select LOM Lead");	
			$validate=false;
		}
        if($this->getLom_represitative_id()==""){
			Notification::pushError("Please select LOM Representative");	
			$validate=false;
		}
		if($this->getState_name()==""){
			Notification::pushError("Please enter State Name");	
			$validate=false;
		}
        if($this->getSort_order()==""){
			Notification::pushError("Please enter  Sort order");
			$validate=false;
		}
				
		return $validate;		

	}
	public function fetchAll($where="1=1", $orderby='', $count=null, $offset=null) { 
		return $this->all($where, $orderby, $count, $offset);
	}
	
	public function addStates(){
		$this->id = $this->addDb();
		return $this->id;
	}
	
	public function updateStates($fieldArray=array(), $where){
		return $this->updateDb($fieldArray, $where);
	}
	
	public function deleteStates($where){
		$this->deleteDb($where);
	}
	
	public function getStatesList($where=" 1=1 ", $order="id desc", $start=null, $length=null){
		return $this->fetchAll($where, $order, $start, $length);
	}

	public function customSql($sql){
		return $this->customQuery($sql);
	}
}
