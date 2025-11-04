<?php
class Latest_news extends Base{
	
	protected $tableName = 'latest_news';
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
        if($this->getDescription()==""){
			Notification::pushError("Please enter Description");
			$validate=false;
		}
		
		return $validate;		
	}
	
	public function fetchAll($where="1=1", $orderby='', $count=null, $offset=null) { 
		return $this->all($where, $orderby, $count, $offset);
	}
	
	public function addLatest_news(){
		$this->id = $this->addDb();
		return $this->id;
	}
	
	public function updateLatest_news($fieldArray=array(), $where){
		return $this->updateDb($fieldArray, $where);
	}
	
	public function deleteLatest_news($where){
		$this->deleteDb($where);
	}
	
	public function getLatest_newsList($where=" 1=1 ", $order="id desc", $start=null, $length=null){
		return $this->fetchAll($where, $order, $start, $length);
	}

	public function customSql($sql){
		return $this->customQuery($sql);
	}
}
