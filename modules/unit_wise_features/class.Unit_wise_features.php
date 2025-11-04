<?php
class Unit_wise_features extends Base{
	
	protected $tableName = 'unit_wise_features';
	protected $primaryKey = 'id';


	public function validate($_options){ 
		$validate=true;

		// if($this->getImage()==""){
		// 	Notification::pushError("Please select Image");
		// 	$validate=false;
		// }
		if($this->getPopimage()==""){
			Notification::pushError("Please select Image");
			$validate=false;
		}

		if($this->getName()==""){
			Notification::pushError("Please enter Name");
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
	
	public function addUnit_wise_features(){
		$this->id = $this->addDb();
		return $this->id;
	}
	
	public function updateUnit_wise_features($fieldArray=array(), $where){
		return $this->updateDb($fieldArray, $where);
	}
	
	public function deleteUnit_wise_features($where){
		$this->deleteDb($where);
	}
	
	public function getUnit_wise_featuresList($where=" 1=1 ", $order="id desc", $start=null, $length=null){
		return $this->fetchAll($where, $order, $start, $length);
	}

	public function customSql($sql){
		return $this->customQuery($sql);
	}
}
