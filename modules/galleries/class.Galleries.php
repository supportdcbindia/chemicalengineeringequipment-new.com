<?php
class Galleries extends Base{
	
	protected $tableName = 'galleries';
	protected $primaryKey = 'id';


	public function validate($_options){ 
		$validate=true;

        if($this->getDate()==""){
			Notification::pushError("Please enter Date");
			$validate=false;
		}
        if($this->getTitle()==""){
			Notification::pushError("Please enter Title");
			$validate=false;
		}
		if($this->getLocation()==""){
			Notification::pushError("Please enter Location");
			$validate=false;
		}
		


		
		return $validate;		
	}
	
	public function fetchAll($where="1=1", $orderby='', $count=null, $offset=null) { 
		return $this->all($where, $orderby, $count, $offset);
	}
	
	public function addGalleries(){
		$this->id = $this->addDb();
		return $this->id;
	}
	
	public function updateGalleries($fieldArray=array(), $where){
		return $this->updateDb($fieldArray, $where);
	}
	
	public function deleteGalleries($where){
		$this->deleteDb($where);
	}
	
	public function getGalleriesList($where=" 1=1 ", $order="id desc", $start=null, $length=null){
		return $this->fetchAll($where, $order, $start, $length);
	}

	public function customSql($sql){
		return $this->customQuery($sql);
	}
}
