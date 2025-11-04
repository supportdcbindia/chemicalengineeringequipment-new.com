<?php
class Front_menu extends Base
{

	protected $tableName = 'la_front_menus';
	protected $primaryKey = 'id';

	public function validate($_options)
	{
		$validate = true;

		if (trim($this->getName()) == "") {
			Notification::pushError("Please enter Label");
			$validate = false;
		}

		if (trim($this->getUrl()) == "") {
			Notification::pushError("Please enter URL");
			$validate = false;
		}

		if (trim($this->getMenu_type_id()) == "") {
			Notification::pushError("Please select Modules");
			$validate = false;
		}
		 
		if (trim($this->getParent()) == "") {
			Notification::pushError("Please select Menu Type");
			$validate = false;
		} 

		return $validate;
	}
	public function fetchAll($where = "1=1", $orderby = '', $count = null, $offset = null)
	{
		return $this->all($where, $orderby, $count, $offset);
	}

	public function addFront_menu()
	{
		$this->id = $this->addDb();
		return $this->id;
	}

	public function updateFront_menu($where, $fieldArray = array())
	{
		return $this->updateDb($fieldArray, $where);
	}

	public function deleteFront_menu($where)
	{
		$this->deleteDb($where);
	}

	public function getFront_menuList($where = " 1=1 ", $order = "id desc", $start = null, $length = null)
	{
		return $this->fetchAll($where, $order, $start, $length);
	}

	public function customSql($sql)
	{
		return $this->customQuery($sql);
	}
}
