<?php
class Menu_types extends Base{
	
	protected $tableName = 'menu_types';
	protected $primaryKey = 'id';
	


	

	public function validate($_options){ 
		$validate=true;
		
		if($this->getName()==""){
			Notification::pushError("Please enter Name");	
			$validate=false;
		}else if( !preg_match("/^[a-zA-Z ]*$/",trim($this->getName()))){
			Notification::pushError("Please enter valid Name");
			$validate=false;
		}
		
	
		
		return $validate;		

	}
	public function fetchAll($where="1=1", $orderby='', $count=null, $offset=null) { 
		return $this->all($where, $orderby, $count, $offset);
	}
	
	public function addMenu_types(){
		$this->id = $this->addDb();
		return $this->id;
	}
	
	public function updateMenu_types($fieldArray=array(), $where){
		return $this->updateDb($fieldArray, $where);
	}
	
	public function deleteMenu_types($where){
		$this->deleteDb($where);
	}
	
	public function getMenu_typesList($where=" 1=1 ", $order="id desc", $start=null, $length=null){
		return $this->fetchAll($where, $order, $start, $length);
	}

	public function customSql($sql){
		return $this->customQuery($sql);
	}
}
