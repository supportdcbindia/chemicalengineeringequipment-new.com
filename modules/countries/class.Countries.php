<?php
class Countries extends Base{
	
	protected $tableName = 'countries';
	protected $primaryKey = 'id';
	
	public function validate($_options){ 
		$validate=true;
        if($this->getContinent_id()==""){
			Notification::pushError("Please select Continent");	
			$validate=false;
		}
		if($this->getLom_lead_id()==""){
			Notification::pushError("Please select Lom Lead");	
			$validate=false;
		}
        if($this->getLom_represitative_id()==""){
			Notification::pushError("Please select Lom represitative");	
			$validate=false;
		}
		if($this->getCountry_name()==""){
			Notification::pushError("Please enter Country Name");	
			$validate=false;
		}else if( !preg_match("/^[a-zA-Z ]*$/",trim($this->getCountry_name()))){
			Notification::pushError("Please enter valid Country Name");
			$validate=false;
		}
        if($this->getCountry_code()==""){
			Notification::pushError("Please enter  Country Code");
			$validate=false;
		}else if (!is_numeric(trim($this->getCountry_code()))){
			Notification::pushError("Please enter valid Country Code");
			$validate=false;
		}
        if($this->getSort_order()==""){
			Notification::pushError("Please enter  Sort Order");
			$validate=false;
		}else if (!is_numeric(trim($this->getSort_order()))){
			Notification::pushError("Please enter valid Sort Order");
			$validate=false;
		}
		
				
		return $validate;		

	}
	public function fetchAll($where="1=1", $orderby='', $count=null, $offset=null) { 
		return $this->all($where, $orderby, $count, $offset);
	}
	
	public function addCountries(){
		$this->id = $this->addDb();
		return $this->id;
	}
	
	public function updateCountries($fieldArray=array(), $where){
		return $this->updateDb($fieldArray, $where);
	}
	
	public function deleteCountries($where){
		$this->deleteDb($where);
	}
	
	public function getCountriesList($where=" 1=1 ", $order="id desc", $start=null, $length=null){
		return $this->fetchAll($where, $order, $start, $length);
	}

	public function customSql($sql){
		return $this->customQuery($sql);
	}
}
