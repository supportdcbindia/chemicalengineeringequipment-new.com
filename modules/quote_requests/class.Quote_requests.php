<?php
class Quote_requests extends Base{
	
	protected $tableName = 'quote_requests';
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

		if($this->getPhone()==""){
			Notification::pushError("Please enter Phone Number");
			$validate=false;
		}
		
		
		return $validate;		
	}
	
	public function fetchAll($where="1=1", $orderby='', $count=null, $offset=null) { 
		return $this->all($where, $orderby, $count, $offset);
	}
	
	public function addQuote_requests(){
		$this->id = $this->addDb();
		return $this->id;
	}
	
	public function updateQuote_requests($fieldArray=array(), $where){
		return $this->updateDb($fieldArray, $where);
	}
	
	public function deleteQuote_requests($where){
		$this->deleteDb($where);
	}
	
	public function getQuote_requestsList($where=" 1=1 ", $order="id desc", $start=null, $length=null){
		return $this->fetchAll($where, $order, $start, $length);
	}

	public function customSql($sql){
		return $this->customQuery($sql);
	}
}
