<?php

class ApiUser
{
	public $id;
	public $username;
	public $password;
	public $apikey;
	public $access;
	public $modify;
	public $own;
}

class ApiUsersRepository
{
	protected $db;
	function __construct(PDO $db)
	{
		$this->db = $db;
	}
	public function read($row)
	{
		$ts = new ApiUser();
		$ts->username=$row['username'];
		$ts->password=$row['password'];
		$ts->apikey=$row['apikey'];
		$ts->access=json_decode($row['access'],true);
		$ts->modify=json_decode($row['modify'],true);
		$ts->own=json_decode($row['own']);
		$ts->id=$row['id'];
		return $ts;
	}
	public function getById($id) {
        $sql = "SELECT * FROM apiusers WHERE id = :id";
        $q = $this->db->prepare($sql);
        $q->bindParam(":id", $id, PDO::PARAM_INT);
        $q->execute();
        $rows = $q->fetchAll();
        return $this->read($rows[0]);
    }
    public function getByUsernameAndPassword($un,$pss) {
        $sql = "SELECT * FROM apiusers WHERE username = :un AND password = :pss";
        $q = $this->db->prepare($sql);
        $q->bindParam(":un", $un);
        $q->bindParam(":pss", $pss);
        $q->execute();
        $rows = $q->fetchAll();
        return count($rows)>0?$this->read($rows[0]):null;
    }
	public function getAll($filter)
	{
		$fn = '%'.$filter['username'].'%';
		$sql = "SELECT * from apiusers where username LIKE :fn";
		$q = $this->db->prepare($sql);
		$q->bindParam(":fn",$fn);
		$q->execute();
		$rows = $q->fetchAll();

		$result= array();

		foreach ($rows as $row) {
			array_push($result, $this->read($row));
		}

		// print_r($result);

		return $result;
	}

	public function insert($data) {
        $sql = "INSERT INTO apiusers (username, password, apikey, access, modify, own) VALUES (:username, :password, :apikey, :access, :modify, :own)";
        $q = $this->db->prepare($sql);
        $q->bindParam(":username", $data["username"]);
        $q->bindParam(":password", $data["password"]);
        $q->bindParam(":apikey", $data["apikey"]);
        $q->bindParam(":access", $data["access"]);
        $q->bindParam(":modify", $data["modify"]);
        $q->bindParam(":own", $data["own"]);
        $q->execute();
        return $this->getById($this->db->lastInsertId());
    }

    public function update($data) {
        $sql = "UPDATE apiusers SET username = :username, apikey = :apikey, access = :access, modify = :modify, own = :own where id = :id";
        $q = $this->db->prepare($sql);
        $q->bindParam(":username", $data["username"]);
        $q->bindParam(":apikey", $data["apikey"]);
        $q->bindParam(":access", $data["access"]);
        $q->bindParam(":modify", $data["modify"]);
        $q->bindParam(":own", $data["own"]);
        $q->bindParam(":id", $data["id"], PDO::PARAM_INT);
        $q->execute();
    }

    public function remove($id) {
        $sql = "DELETE FROM apiusers WHERE id = :id";
        $q = $this->db->prepare($sql);
        $q->bindParam(":id", $id, PDO::PARAM_INT);
        $q->execute();
    }
}