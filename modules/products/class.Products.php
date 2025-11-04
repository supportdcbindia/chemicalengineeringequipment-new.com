<?php
class Products extends Base{
	
	protected $tableName = 'products';
	protected $primaryKey = 'id';


	public function validate($_options){ 
		$validate=true;

        if($this->getName()==""){
			Notification::pushError("Please enter Name");
			$validate=false;
		}
		// if($this->getImage()==""){
		// 	Notification::pushError("Please select Image");
		// 	$validate=false;
		// }
		if($this->getImagehtml()==""){
			Notification::pushError("Please enter Image Html");
			$validate=false;
		}
        if($this->getImagehighlight()==""){
			Notification::pushError("Please enter Image Highlight");
			$validate=false;
		}
        // if($this->getBrochure()==""){
		// 	Notification::pushError("Please enter Brochure");
		// 	$validate=false;
		// }
        if($this->getAdvantages()==""){
			Notification::pushError("Please enter Advantages");
			$validate=false;
		}
        if($this->getUpgrade()==""){
			Notification::pushError("Please enter Upgrade");
			$validate=false;
		}
        // if($this->getVideothumb()==""){
		// 	Notification::pushError("Please select Video Thumb");
		// 	$validate=false;
		// }
        if($this->getDescription()==""){
			Notification::pushError("Please enter Description");
			$validate=false;
		}
        if($this->getVideourl()==""){
			Notification::pushError("Please enter Videourl");
			$validate=false;
		}
        if($this->getIdealfor()==""){
			Notification::pushError("Please enter Idealfor");
			$validate=false;
		}
        if($this->getSpecification()==""){
			Notification::pushError("Please enter Specification");
			$validate=false;
		}
        if($this->getSlug()==""){
			Notification::pushError("Please enter Slug");
			$validate=false;
		}
        if($this->getMeta_title()==""){
			Notification::pushError("Please enter Meta Title");
			$validate=false;
		}
        if($this->getMeta_description()==""){
			Notification::pushError("Please enter Meta Description");
			$validate=false;
		}
        // if($this->getSmall_image()==""){
		// 	Notification::pushError("Please enter Small Image");
		// 	$validate=false;
		// }
        if($this->getImage_alt_text()==""){
			Notification::pushError("Please enter Image Alt Text");
			$validate=false;
		}

		return $validate;		
	}
	
	public function fetchAll($where="1=1", $orderby='', $count=null, $offset=null) { 
		return $this->all($where, $orderby, $count, $offset);
	}
	
	public function addProducts(){
		$this->id = $this->addDb();
		return $this->id;
	}
	
	public function updateProducts($fieldArray=array(), $where){
		return $this->updateDb($fieldArray, $where);
	}
	
	public function deleteProducts($where){
		$this->deleteDb($where);
	}
	
	public function getProductsList($where=" 1=1 ", $order="id desc", $start=null, $length=null){
		return $this->fetchAll($where, $order, $start, $length);
	}

	public function customSql($sql){
		return $this->customQuery($sql);
	}
}
