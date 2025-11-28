<?php
require_once 'Project.php';

class FreelanceProject extends Project {

    //extra velden definiëren
    private $client;
    private $budget;

    // Getter en setter voor $budget
    public function getBudget() {
        return $this->budget;
    }

    public function setBudget($budget) {
        $this->budget = $budget;
    }

    // Getter en setter voor $client
    public function getClient() {
        return $this->client;
    }

    public function setClient($client) {
        $this->client = $client;
    }

    // Save functie voor project subclasse
    // Overwrites de save() van de parent class ivm extra variabele
public function save() {
    // query en prepared statement voor NIEUW project
    if ($this->getId() === null) {
        $query = "
            INSERT INTO projects (user_id, title, description, category, date, image, extra_info)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ";
        $stmt = $this->conn->prepare($query);

        $user_id = $this->getUserId();
        $title = $this->getTitle();
        $description = $this->getDescription();
        $category = $this->getCategory();
        $date = $this->getDate();
        $image = $this->getImage();
        $extra_info = "Client: " . $this->getClient() . ", Budget: " . $this->getBudget();

        $stmt->bind_param(
            "issssss", 
            $user_id,
            $title,
            $description,
            $category,
            $date,
            $image,
            $extra_info
        );

        // uitvoeren prepared statement en error check
        if (!$stmt->execute()) {
            throw new Exception("Database fout: " . $stmt->error);
        }
        // id uit query result halen en toewijzen 
        $this->id = $this->conn->insert_id;
    } else {
        // query en prepared statement voor BIJWERKEN project
        $query = "
            UPDATE projects 
            SET title=?, description=?, category=?, date=?, image=?, extra_info=? 
            WHERE id=?
        ";
        $stmt = $this->conn->prepare($query);

        $title = $this->getTitle();
        $description = $this->getDescription();
        $category = $this->getCategory();
        $date = $this->getDate();
        $image = $this->getImage();
        $extra_info = "Client: " . $this->getClient() . ", Budget: " . $this->getBudget();
        $id = $this->getId();

        $stmt->bind_param(
            "ssssssi",
            $title,
            $description,
            $category,
            $date,
            $image,
            $extra_info,
            $id
        );
        // uitvoeren prepared statement en error check
        if (!$stmt->execute()) {
            throw new Exception("Database fout: " . $stmt->error);
        }
    }
}

    // Reset functie voor freelanceProject
    public function reset() {
        parent::reset(); // roep reset uit de parent class aan, niet de overgeschreven versie uit de subclass
        $this->client = null; // reset daarna ook de extra velden uit de subclass
        $this->budget = null; 
    }
}