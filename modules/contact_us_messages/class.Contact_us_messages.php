<?php
class Contact_us_messages extends Base{
	
	protected $tableName = 'contact_us_messages';
	protected $primaryKey = 'id';
	protected $confirmPassword;


	public function validate($_options){ 
		$validate=true;

		if($this->getName()==""){
			Notification::pushError("Please enter Name");
			$validate=false;
		}else if( !preg_match("/^[a-zA-Z ]*$/",trim($this->getName()))){
			Notification::pushError("Please enter valid Name");
			$validate=false;
		}

        if($this->getcompany_name()==""){
			Notification::pushError("Please enter Company Name");
			$validate=false;
		}

        if($this->getAddress()==""){
			Notification::pushError("Please enter Address");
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

		if($this->getcontact_number()==""){
			Notification::pushError("Please enter Contact Number");
			$validate=false;
		}else if (!is_numeric(trim($this->getcontact_number()))){
			Notification::pushError("Please enter valid Contact Number");
			$validate=false;
		}

		
		return $validate;		
	}
	
	public function fetchAll($where="1=1", $orderby='', $count=null, $offset=null) { 
		return $this->all($where, $orderby, $count, $offset);
	}
	
	public function addContact_us_messages(){
		$this->id = $this->addDb();
		return $this->id;
	}
	
	public function updateContact_us_messages($fieldArray=array(), $where){
		return $this->updateDb($fieldArray, $where);
	}
	
	public function deleteContact_us_messages($where){
		$this->deleteDb($where);
	}
	
	public function getContact_us_messagesList($where=" 1=1 ", $order="id desc", $start=null, $length=null){
		return $this->fetchAll($where, $order, $start, $length);
	}

	public function customSql($sql){
		return $this->customQuery($sql);
	}
}
