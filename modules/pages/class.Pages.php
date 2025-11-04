<?php
class Pages extends Base{
	
	protected $tableName = 'pages';
	protected $primaryKey = 'id';


	public function validate($_options){ 
		$validate=true;

		

		if($this->getTitle()==""){
			Notification::pushError("Please enter Title");
			$validate=false;
		}
        if($this->getSub_title()==""){
			Notification::pushError("Please enter Sub Title");
			$validate=false;
		}
        if($this->getDesc_1()==""){
			Notification::pushError("Please enter small Description");
			$validate=false;
		}
        if($this->getSlug()==""){
			Notification::pushError("Please enter Slug");
			$validate=false;
		}
		if($this->getSeo_title()==""){
			Notification::pushError("Please enter Seo Title");
			$validate=false;
		}
		if($this->getSeo_keyword()==""){
			Notification::pushError("Please enter Seo Keyword");
			$validate=false;
		}
		if($this->getBanner_video_url()==""){
			Notification::pushError("Please enter Banner Video Url");
			$validate=false;
		}
		if($this->getBanner_html()==""){
			Notification::pushError("Please enter Banner Html");
			$validate=false;
		}
		if($this->getPage_class()==""){
			Notification::pushError("Please enter Page Class");
			$validate=false;
		}
		
		return $validate;		
	}
	
	public function fetchAll($where="1=1", $orderby='', $count=null, $offset=null) { 
		return $this->all($where, $orderby, $count, $offset);
	}
	
	public function addPages(){
		$this->id = $this->addDb();
		return $this->id;
	}
	
	public function updatePages($where, $fieldArray=array()){
		return $this->updateDb($fieldArray, $where);
	}
	
	public function deletePages($where){
		$this->deleteDb($where);
	}
	
	public function getPagesList($where=" 1=1 ", $order="id desc", $start=null, $length=null){
		return $this->fetchAll($where, $order, $start, $length);
	}

	public function customSql($sql){
		return $this->customQuery($sql);
	}
}
