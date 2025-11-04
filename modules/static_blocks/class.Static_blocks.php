<?php
class Static_blocks extends Base{
	
	protected $tableName = 'static_blocks';
	protected $primaryKey = 'id';
	protected $confirmPassword;


	

	public function validate($_options){ 
		$validate=true;
		
		if($this->getKey()==""){
			Notification::pushError("Please enter Key");	
			$validate=false;
		}
		if($this->getValue()==""){
			Notification::pushError("Please enter value");	
			$validate=false;
		}
		if(isset($_options['duplicatekey']) && $_options['duplicatekey']){
			$sql="select count(*) as total_row from ".$this->tableName." where `key`='".$this->getKey()."' and `id` !='".$this->getId()."' ";
			$result = $this->customSql($sql);
			if(count($result)>0 && $result[0]['total_row']>0)
			{
				Notification::pushError("Key already exists.");
				$validate=false;
			}
		}
	
		
		return $validate;		

	}
	public function fetchAll($where="1=1", $orderby='', $count=null, $offset=null) { 
		return $this->all($where, $orderby, $count, $offset);
	}
	
	public function addStatic_blocks(){
		$this->id = $this->addDb();
		return $this->id;
	}
	
	public function updateStatic_blocks($where, $fieldArray=array()){
		return $this->updateDb($fieldArray, $where);
	}
	
	public function deleteStatic_blocks($where){
		$this->deleteDb($where);
	}
	
	public function getStatic_blocksList($where=" 1=1 ", $order="id desc", $start=null, $length=null){
		return $this->fetchAll($where, $order, $start, $length);
	}

	public function customSql($sql){
		return $this->customQuery($sql);
	}
}
