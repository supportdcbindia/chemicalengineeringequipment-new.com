<?php
class Product_categories extends Base{
	
	protected $tableName = 'productcategories';
	protected $primaryKey = 'id';


	public function validate($_options){ 
		$validate=true;


		if($this->getName()==""){
			Notification::pushError("Please enter Name");
			$validate=false;
		}
		if($this->getSortorder()==""){
			Notification::pushError("Please enter Sort Order");
			$validate=false;
		}
		
		return $validate;		
	}
	
	public function fetchAll($where="1=1", $orderby='', $count=null, $offset=null) { 
		return $this->all($where, $orderby, $count, $offset);
	}
	
	public function addProduct_categories(){
		$this->id = $this->addDb();
		return $this->id;
	}
	
	public function updateProduct_categories($fieldArray=array(), $where){
		return $this->updateDb($fieldArray, $where);
	}
	
	public function deleteProduct_categories($where){
		$this->deleteDb($where);
	}
	
	public function getProduct_categoriesList($where=" 1=1 ", $order="id desc", $start=null, $length=null){
		return $this->fetchAll($where, $order, $start, $length);
	}

	public function customSql($sql){
		return $this->customQuery($sql);
	}
}
