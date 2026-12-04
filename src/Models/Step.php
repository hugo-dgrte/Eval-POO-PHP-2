<?php

namespace Models;

use Exception;
use PDO;

class Step extends Database
{
    private $id;
    private $destination;
    private $duration;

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

    public function getDestination()
	{
		return $this->destination;
	}


	public function setDestination($value)
	{
		if (empty($value)) throw new Exception('Destination requise');

		$this->destination = trim($value);
	}
    
    
    public function getDuration()
	{
		return $this->duration;
	}

	public function setDuration($value)
	{
		if (empty($value)) throw new Exception('Durée requise');
		if (!preg_match('/^[0-9]+$/', $value)) throw new Exception('L\'id ne doit contenir que des chiffres');

		$this->duration = trim($value);
	}


    function findAllByTripId() {
        $queryExecute = $this->db->prepare("SELECT * FROM steps WHERE trip_id = :id");
		$queryExecute->bindValue(':id', $this->id, PDO::PARAM_STR);
        $queryExecute->execute();
        return $queryExecute->fetchall(PDO::FETCH_ASSOC);
    }

    public function create()
	{
		$queryExecute = $this->db->prepare("INSERT INTO `steps`(`trip_id`, `destination`, `duration`) 
			VALUES (:id, :destination, :duration)");

		$queryExecute->bindValue(':id', $this->id, PDO::PARAM_INT);
		$queryExecute->bindValue(':destination', $this->destination, PDO::PARAM_STR);
		$queryExecute->bindValue(':duration', $this->duration, PDO::PARAM_STR);

		return $queryExecute->execute();
	}
}