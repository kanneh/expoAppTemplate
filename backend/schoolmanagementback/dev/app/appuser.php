<?php

class AppUser
{
	public $id;
	public $username;
	public $password;
	public $fullname;
	public $roles;
	public $email;

	function has($perm){
		return in_array($perm,$this->roles);
	}
}

class AppUsersRepository
{
	protected $db;
	function __construct(PDO $db)
	{
		$this->db = $db;
	}
	public function readFrom($row)
	{
		$ts = new AppUser();
		$ts->username=$row['username'];
		$ts->password=$row['password'];
		$ts->fullname=$row['fullname'];
		$ts->email=$row['email'];
		$ts->roles=$row['roles'];
		$ts->id=$row['id'];
		return $ts;
	}
	public function read($row)
	{
		$ts = new AppUser();
		$ts->username=$row['username'];
		$ts->password=$row['password'];
		$ts->fullname=$row['fullname'];
		$ts->email=$row['email'];
		$ts->roles=json_decode($row['roles'],true);
		$ts->id=$row['id'];
		return $ts;
	}
	public function getById($id) {
        $sql = "SELECT * FROM appusers WHERE id = :id";
        $q = $this->db->prepare($sql);
        $q->bindParam(":id", $id, PDO::PARAM_INT);
        $q->execute();
        $rows = $q->fetchAll();
        return $this->read($rows[0]);
    }
    public function getByUsernameAndPassword($un,$pss) {
        $sql = "SELECT * FROM appusers WHERE username = :un AND password = :pss";
        $q = $this->db->prepare($sql);
        $q->bindParam(":un", $un);
        $q->bindParam(":pss", $pss);
        $q->execute();
        $rows = $q->fetchAll();
        return count($rows)>0?$this->read($rows[0]):array();
    }
	public function getAll($filter)
	{
		$username = '%'.$filter['username'].'%';
		$fullname = '%'.$filter['fullname'].'%';
		$email = '%'.$filter['email'].'%';
		$role = '%'.$filter['roles'].'%';
		$sql = "SELECT * from appusers where username LIKE :username AND fullname LIKE :fullname AND roles LIKE :role AND email LIKE :email";
		$q = $this->db->prepare($sql);
		$q->bindParam(":username",$username);
		$q->bindParam(":fullname",$fullname);
		$q->bindParam(":role",$role);
		$q->bindParam(":email",$email);
		$q->execute();
		$rows = $q->fetchAll();

		$result= array();

		foreach ($rows as $row) {
			array_push($result, $this->read($row));
		}

		// print_r($result);

		return $result;
	}
	public function count($filter)
	{
		$username = '%'.$filter['username'].'%';
		$fullname = '%'.$filter['fullname'].'%';
		$email = '%'.$filter['email'].'%';
		$role = '%'.$filter['roles'].'%';
		$sql = "SELECT count(*) tt from appusers where username LIKE :username AND fullname LIKE :fullname AND roles LIKE :role AND email LIKE :email";
		$q = $this->db->prepare($sql);
		$q->bindParam(":username",$username);
		$q->bindParam(":fullname",$fullname);
		$q->bindParam(":role",$role);
		$q->bindParam(":email",$email);
		$q->execute();
		$rows = $q->fetchAll();


		return $rows[0]["tt"];
	}

	public function insert($data) {
        $sql = "INSERT INTO appusers (username, password, fullname, roles,email) VALUES (:username, :password, :fullname, :roles, :email)";
        $q = $this->db->prepare($sql);
        $q->bindParam(":username", $data["username"]);
        $q->bindParam(":password", $data["password"]);
        $q->bindParam(":fullname", $data["fullname"]);
        $q->bindParam(":email", $data["email"]);
        $q->bindParam(":roles", $data["roles"]);
        $q->execute();
        return $this->getById($this->db->lastInsertId());
    }

    public function update($data) {
        $sql = "UPDATE appusers SET email = :email, fullname = :fullname, roles = :roles where id = :id";
        $q = $this->db->prepare($sql);
        $q->bindParam(":email", $data["email"]);
        $q->bindParam(":fullname", $data["fullname"]);
        $q->bindParam(":roles", $data["roles"]);
        $q->bindParam(":id", $data["id"], PDO::PARAM_INT);
        $q->execute();
        return $this->getById($data["id"]);
    }

    public function remove($id) {
        $sql = "DELETE FROM appusers WHERE id = :id";
        $q = $this->db->prepare($sql);
        $q->bindParam(":id", $id, PDO::PARAM_INT);
        $q->execute();
    }
}