<?php
class Lom_leads extends Base{
	
	protected $tableName = 'lom_leads';
	protected $primaryKey = 'id';
	protected $confirmPassword;


	

	public function validate($_options){ 
		$validate=true;
		
		if($this->getName()==""){
			Notification::pushError("Please enter Name");	
			$validate=false;
		}	
		if($this->getDetail()==""){
			Notification::pushError("Please enter Detail");	
			$validate=false;
		}
		
				
		return $validate;		

	}
	public function fetchAll($where="1=1", $orderby='', $count=null, $offset=null) { 
		return $this->all($where, $orderby, $count, $offset);
	}
	
	public function addLom_leads(){
		$this->id = $this->addDb();
		return $this->id;
	}
	
	public function updateLom_leads($fieldArray=array(), $where){
		return $this->updateDb($fieldArray, $where);
	}
	
	public function deleteLom_leads($where){
		$this->deleteDb($where);
	}
	
	public function getLom_leadsList($where=" 1=1 ", $order="id desc", $start=null, $length=null){
		return $this->fetchAll($where, $order, $start, $length);
	}

	public function customSql($sql){
		return $this->customQuery($sql);
	}
}
