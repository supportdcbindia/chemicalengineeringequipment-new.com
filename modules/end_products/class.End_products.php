<?php
class End_products extends Base{
	
	protected $tableName = 'end_products';
	protected $primaryKey = 'id';


	public function validate($_options){ 
		$validate=true;

        // if($this->getImage()==""){
		// 	Notification::pushError("Please select Image");
		// 	$validate=false;
		// }
		if($this->getName()==""){
			Notification::pushError("Please enter Name");
			$validate=false;
		}
		if($this->getSortorder()==""){
			Notification::pushError("Please enter Sort Order");
			$validate=false;
		}
		
		return $validate;		
	}
	
	public function fetchAll($where="1=1", $orderby='', $count=null, $offset=null) { 
		return $this->all($where, $orderby, $count, $offset);
	}
	
	public function addEnd_products(){
		$this->id = $this->addDb();
		return $this->id;
	}
	
	public function updateEnd_products($where, $fieldArray=array()){
		return $this->updateDb($fieldArray, $where);
	}
	
	public function deleteEnd_products($where){
		$this->deleteDb($where);
	}
	
	public function getEnd_productsList($where=" 1=1 ", $order="id desc", $start=null, $length=null){
		return $this->fetchAll($where, $order, $start, $length);
	}

	public function customSql($sql){
		return $this->customQuery($sql);
	}
}
