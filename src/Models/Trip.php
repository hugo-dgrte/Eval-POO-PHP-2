<?php

namespace Models;

use Exception;
use PDO;

class Trip extends Database
{
    private $id;
    private $title;
    private $description;
    private $season;
    private $budget;

    public function getId()
	{
		return $this->id;
	}

	public function setId($value)
	{
		if (empty($value)) throw new Exception('Id inconnus');
		if (!preg_match('/^[0-9]+$/', $value)) throw new Exception('L\'id ne doit contenir que des chiffres');

		$this->id = trim($value);
	}


    public function getTitle()
	{
		return $this->title;
	}

	public function setTitle($value)
	{
		if (empty($value)) throw new Exception('Titre requis');

		$this->title = trim($value);
	}


    public function getDescription()
	{
		return $this->description;
	}

	public function setDescription($value)
	{
		if (empty($value)) throw new Exception('Description requise');

		$this->description = trim($value);
	}


    public function getSeason()
	{
		return $this->season;
	}

	public function setSeason($value)
	{
		if (empty($value)) throw new Exception('Saison requise');

		$this->season = trim($value);
	}


    public function getBudget()
	{
		return $this->budget;
	}

	public function setBudget($value)
	{
		if (empty($value)) throw new Exception('Budget requis');

		$this->budget = trim($value);
	}



    function findAll() {
        $queryExecute = $this->db->prepare("SELECT * FROM trips ORDER BY created_at DESC");
        $queryExecute->execute();
        return $queryExecute->fetchall(PDO::FETCH_ASSOC);
    }

    function findById() {
        $queryExecute = $this->db->prepare("SELECT * FROM trips WHERE id = :id");
		$queryExecute->bindValue(':id', $this->id, PDO::PARAM_STR);
        $queryExecute->execute();
        return $queryExecute->fetch(PDO::FETCH_ASSOC);
    }

    public function create()
	{
		$queryExecute = $this->db->prepare("INSERT INTO `trips`(`title`, `description`, `season`, `budget`) 
			VALUES (:title, :description, :season, :budget)");

		$queryExecute->bindValue(':title', $this->title, PDO::PARAM_STR);
		$queryExecute->bindValue(':description', $this->description, PDO::PARAM_STR);
		$queryExecute->bindValue(':season', $this->season, PDO::PARAM_STR);
		$queryExecute->bindValue(':budget', $this->budget, PDO::PARAM_INT);

		return $queryExecute->execute();
	}

    public function updtate()
	{
		$queryExecute = $this->db->prepare("UPDATE trips SET ");

		$queryExecute->bindValue(':title', $this->title, PDO::PARAM_STR);
		$queryExecute->bindValue(':description', $this->description, PDO::PARAM_STR);
		$queryExecute->bindValue(':season', $this->season, PDO::PARAM_STR);
		$queryExecute->bindValue(':budget', $this->budget, PDO::PARAM_INT);

		return $queryExecute->execute();
	}

	function delete() {
		$queryExecute = $this->db->prepare("DELETE FROM trips WHERE id = :id");

		$queryExecute->bindValue(':id', $this->id, PDO::PARAM_INT);

		return $queryExecute->execute();
	}
}