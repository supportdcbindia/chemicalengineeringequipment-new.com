<?php
class Media extends Base{
	
	protected $tableName = 'media';
	protected $primaryKey = 'id';


	public function validate($_options){ 
		$validate=true;

		// if($this->getImage()==""){
		// 	Notification::pushError("Please Select Image");
		// 	$validate=false;
		// }
		if($this->getDate()==""){
			Notification::pushError("Please enter Date");
			$validate=false;
		}
		if($this->getRealdate()==""){
			Notification::pushError("Please enter Realdate");
			$validate=false;
		}
		if($this->getTitle()==""){
			Notification::pushError("Please enter Title");
			$validate=false;
		}
        // if($this->getPopup_image()==""){
		// 	Notification::pushError("Please select Popup Image");
		// 	$validate=false;
		// }
        if($this->getShort_desc()==""){
			Notification::pushError("Please enter Short Description");
			$validate=false;
		}
        if($this->getPublish_buy()==""){
			Notification::pushError("Please enter Publish By");
			$validate=false;
		}
		
		return $validate;		
	}
	
	public function fetchAll($where="1=1", $orderby='', $count=null, $offset=null) { 
		return $this->all($where, $orderby, $count, $offset);
	}
	
	public function addMedia(){
		$this->id = $this->addDb();
		return $this->id;
	}
	
	public function updateMedia($fieldArray=array(), $where){
		return $this->updateDb($fieldArray, $where);
	}
	
	public function deleteMedia($where){
		$this->deleteDb($where);
	}
	
	public function getMediaList($where=" 1=1 ", $order="id desc", $start=null, $length=null){
		return $this->fetchAll($where, $order, $start, $length);
	}

	public function customSql($sql){
		return $this->customQuery($sql);
	}
}
