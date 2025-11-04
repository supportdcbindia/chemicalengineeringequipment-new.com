<?php
class Continents extends Base{
	
	protected $tableName = 'continents';
	protected $primaryKey = 'id';


	public function validate($_options){ 
		$validate=true;

		if($this->getName()==""){
			Notification::pushError("Please enter  Name");
			$validate=false;
		}else if( !preg_match("/^[a-zA-Z ]*$/",trim($this->getName()))){
			Notification::pushError("Please enter valid  Name");
			$validate=false;
		}	
        
        if($this->getSort_order()==""){
			Notification::pushError("Please enter  Sort Order");
			$validate=false;
		}else if (!is_numeric(trim($this->getSort_order()))){
			Notification::pushError("Please enter valid Sort Order");
			$validate=false;
		}

		
		return $validate;		
	}
	
	public function fetchAll($where="1=1", $orderby='', $count=null, $offset=null) { 
		return $this->all($where, $orderby, $count, $offset);
	}
	
	public function addContinents(){
		$this->id = $this->addDb();
		return $this->id;
	}
	
	public function updateContinents($fieldArray=array(), $where){
		return $this->updateDb($fieldArray, $where);
	}
	
	public function deleteContinents($where){
		$this->deleteDb($where);
	}
	
	public function getContinentsList($where=" 1=1 ", $order="id desc", $start=null, $length=null){
		return $this->fetchAll($where, $order, $start, $length);
	}

	public function customSql($sql){
		return $this->customQuery($sql);
	}
}
