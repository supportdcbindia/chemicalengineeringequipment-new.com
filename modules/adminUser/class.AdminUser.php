<?php
class AdminUser extends Base{
	
	protected $tableName = 'admin_users';
	protected $primaryKey = 'id';
	protected $confirmPassword;


	public function setConfirmPassword($_password){
		$this->confirmPassword = $_password;
	}

	public function getConfirmPassword(){
		return $this->confirmPassword;
	}

	public function validate($_options){ 
		$validate=true;

		if($this->getFirstName()==""){
			Notification::pushError("Please enter First Name");
			$validate=false;
		}else if( !preg_match("/^[a-zA-Z ]*$/",trim($this->getFirstName()))){
			Notification::pushError("Please enter valid First Name");
			$validate=false;
		}

		if($this->getLastName()==""){
			Notification::pushError("Please enter Last Name");
			$validate=false;
		}else if( !preg_match("/^[a-zA-Z ]*$/", trim($this->getLastName()))){
			Notification::pushError("Please enter valid Last Name");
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

		if($this->getStatus()==""){
			Notification::pushError("Please select Status");
			$validate=false;
		}

		if($this->getRole()==""){
			Notification::pushError("Please select User Role");
			$validate=false;
		}
		
		if(isset($_options['checkPassword']) && $_options['checkPassword']){
			if($this->getPassword()==""){
					Notification::pushError("Please enter password");
					$validate=false;
			}
		}

		if(isset($_options['checkConfirmPassword']) && $_options['checkConfirmPassword']){
			if($this->getConfirmPassword()==""){
				Notification::pushError("Please enter confirm password");
				$validate=false;
			}
			if($this->getPassword()!=$this->getConfirmPassword()){
					Notification::pushError("Password is not matched with confirm password");
					$validate=false;
			}
		}
		if(isset($_options['duplicateEmail']) && $_options['duplicateEmail']){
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
	
	public function addAdminuser(){
		$this->id = $this->addDb();
		return $this->id;
	}
	
	public function updateAdminuser($fieldArray=array(), $where){
		return $this->updateDb($fieldArray, $where);
	}
	
	public function deleteAdminuser($where){
		$this->deleteDb($where);
	}
	
	public function getAdminuserList($where=" 1=1 ", $order="id desc", $start=null, $length=null){
		return $this->fetchAll($where, $order, $start, $length);
	}

	public function customSql($sql){
		return $this->customQuery($sql);
	}
}
