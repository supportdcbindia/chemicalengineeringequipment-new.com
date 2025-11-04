<?php
class Exhibitions extends Base{
	
	protected $tableName = 'exhibitions';
	protected $primaryKey = 'id';
	


	

	public function validate($_options){ 
		$validate=true;
        if($this->getExhibition()==""){
			Notification::pushError("Please enter Exhibition");
			$validate=false;
		}
        if($this->getCompany_name()==""){
			Notification::pushError("Please enter Company_name");
			$validate=false;
		}

		if($this->getFirst_name()==""){
			Notification::pushError("Please enter First Name");
			$validate=false;
		}else if( !preg_match("/^[a-zA-Z ]*$/",trim($this->getFirst_name()))){
			Notification::pushError("Please enter valid First Name");
			$validate=false;
		}

		if($this->getLast_name()==""){
			Notification::pushError("Please enter Last Name");
			$validate=false;
		}else if( !preg_match("/^[a-zA-Z ]*$/", trim($this->getLast_name()))){
			Notification::pushError("Please enter valid Last Name");
			$validate=false;
		}
        if($this->getAddress()==""){
			Notification::pushError("Please enter Address");
			$validate=false;
		}
        if($this->getCity()==""){
			Notification::pushError("Please enter City");
			$validate=false;
		}
        if($this->getState()==""){
			Notification::pushError("Please enter State");
			$validate=false;
		}
        if($this->getZip()==""){
			Notification::pushError("Please enter Zip");
			$validate=false;
		}
        if($this->getCountry()==""){
			Notification::pushError("Please enter Country");
			$validate=false;
		}
        if($this->getCode()==""){
			Notification::pushError("Please enter Code");
			$validate=false;
		}
        if($this->getPhone()==""){
			Notification::pushError("Please enter Phone");
			$validate=false;
		}else if (!is_numeric(trim($this->getPhone()))){
			Notification::pushError("Please enter valid Phone");
			$validate=false;
		}

        if($this->getMobile()==""){
			Notification::pushError("Please enter Mobile");
			$validate=false;
		}else if (!is_numeric(trim($this->getMobile()))){
			Notification::pushError("Please enter valid Mobile");
			$validate=false;
		}

        if(trim($this->getEmail())==""){
			Notification::pushError("Please enter Email");
			$validate=false;
		}elseif($this->getEmail()!=""){
			$regex = '/^[_a-zA-Z0-9-]+(\.[_a-zA-Z0-9-]+)*@[a-zA-Z0-9-]+(\.[a-zA-Z0-9-]+)*(\.[a-zA-Z]{2,3})$/'; 
			if (!preg_match($regex,$this->getEmail())) {
				Notification::pushError("Please enter valid Email");
				$validate=false;
			}
		}
        if($this->getInterested_products()==""){
			Notification::pushError("Please enter Interested_products");
			$validate=false;
		}
        if($this->getMessage()==""){
			Notification::pushError("Please enter Message");
			$validate=false;
		}
        if($this->getDate()==""){
			Notification::pushError("Please enter Date");
			$validate=false;
		}
 

		if(isset($_options['duplicatephone']) && $_options['duplicatephone']){
			$sql="select count(*) as total_row from ".$this->tableName." where phone='".$this->getPhone()."' and id !='".$this->getId()."' ";
			$result = $this->customSql($sql);
			if(count($result)>0 && $result[0]['total_row']>0)
			{
				Notification::pushError("phone number already exists.");
				$validate=false;
			}
		}
        if(isset($_options['duplicatemobile']) && $_options['duplicatemobile']){
			$sql="select count(*) as total_row from ".$this->tableName." where mobile='".$this->getMobile()."' and id !='".$this->getId()."' ";
			$result = $this->customSql($sql);
			if(count($result)>0 && $result[0]['total_row']>0)
			{
				Notification::pushError("Mobile number already exists.");
				$validate=false;
			}
		}
        if(isset($_options['duplicateemail']) && $_options['duplicateemail']){
			$sql="select count(*) as total_row from ".$this->tableName." where email='".$this->getEmail()."' and id !='".$this->getId()."' ";
			$result = $this->customSql($sql);
			if(count($result)>0 && $result[0]['total_row']>0)
			{
				Notification::pushError("Email already exists.");
				$validate=false;
			}
		}
		
		return $validate;		
	}
	
	public function fetchAll($where="1=1", $orderby='', $count=null, $offset=null) { 
		return $this->all($where, $orderby, $count, $offset);
	}
	
	public function addExhibitions(){
		$this->id = $this->addDb();
		return $this->id;
	}
	
	public function updateExhibitions($fieldArray=array(), $where){
		return $this->updateDb($fieldArray, $where);
	}
	
	public function deleteExhibitions($where){
		$this->deleteDb($where);
	}
	
	public function getExhibitionsList($where=" 1=1 ", $order="id desc", $start=null, $length=null){
		return $this->fetchAll($where, $order, $start, $length);
	}

	public function customSql($sql){
		return $this->customQuery($sql);
	}
}
