<?php
class Gallery_images extends Base{
	
	protected $tableName = 'gallery_images';
	protected $primaryKey = 'id';


	public function validate($_options){ 
		 $validate=true;

         if($this->getGallery_id ()==""){
			Notification::pushError("Please select Gallery");
			$validate=false;
		}
		// if($this->getImage()==""){
		// 	Notification::pushError("Please enter Image");
		// 	$validate=false;
		// }
		if($this->getDate()==""){
			Notification::pushError("Please enter Date");
			$validate=false;
		}
		
		if($this->getTitle()==""){
			Notification::pushError("Please enter Title");
			$validate=false;
		}
        if($this->getLocation()==""){
			Notification::pushError("Please select Location");
			$validate=false;
		}
       
		 return $validate;		
	}
	
	public function fetchAll($where="1=1", $orderby='', $count=null, $offset=null) { 
		return $this->all($where, $orderby, $count, $offset);
	}
	
	public function addGallery_images(){
		$this->id = $this->addDb();
		return $this->id;
	}
	
	public function updateGallery_images($fieldArray=array(), $where){
		return $this->updateDb($fieldArray, $where);
	}
	
	public function deleteGallery_images($where){
		$this->deleteDb($where);
	}
	
	public function getGallery_imagesList($where=" 1=1 ", $order="id desc", $start=null, $length=null){
		return $this->fetchAll($where, $order, $start, $length);
	}

	public function customSql($sql){
		return $this->customQuery($sql);
	}
}
