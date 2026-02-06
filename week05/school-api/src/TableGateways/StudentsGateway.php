<?php
namespace Src\TableGateways;

class StudentsGateway {
    private $db = null;

    public function __construct($db) {
        $this->db = $db; // SQLite3 object
    }

    public function findAll() {
        $sql = "SELECT id, firstname, lastname, school FROM students;";
        $res = $this->db->query($sql);

        $rows = [];
        while ($row = $res->fetchArray(\SQLITE3_ASSOC)) {
            $rows[] = $row;
        }
        return $rows;
    }

    public function find($id) {
        $sql = "SELECT id, firstname, lastname, school FROM students WHERE id = :id;";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', (int)$id, \SQLITE3_INTEGER);

        $res = $stmt->execute();

        $rows = [];
        while ($row = $res->fetchArray(\SQLITE3_ASSOC)) {
            $rows[] = $row;
        }
        return $rows;
    }

    public function insert(Array $input) {
        $sql = "INSERT INTO students (firstname, lastname, school)
                VALUES (:firstname, :lastname, :school);";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':firstname', $input['firstname'], \SQLITE3_TEXT);
        $stmt->bindValue(':lastname',  $input['lastname'],  \SQLITE3_TEXT);
        $stmt->bindValue(':school',    $input['school'] ?? null, \SQLITE3_TEXT);

        $result = $stmt->execute();
        if ($result === false) {
            return 0;
        }

        // SQLite3 doesn't have rowCount like PDO; return 1 if insert succeeded
        return 1;
    }

    public function update($id, Array $input) {
        $sql = "UPDATE students
                SET firstname = :firstname,
                    lastname  = :lastname,
                    school    = :school
                WHERE id = :id;";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', (int)$id, \SQLITE3_INTEGER);
        $stmt->bindValue(':firstname', $input['firstname'], \SQLITE3_TEXT);
        $stmt->bindValue(':lastname',  $input['lastname'],  \SQLITE3_TEXT);
        $stmt->bindValue(':school',    $input['school'] ?? null, \SQLITE3_TEXT);

        $result = $stmt->execute();
        if ($result === false) {
            return 0;
        }

        // return how many rows were changed
        return $this->db->changes();
    }

    public function delete($id) {
        $sql = "DELETE FROM students WHERE id = :id;";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', (int)$id, \SQLITE3_INTEGER);

        $result = $stmt->execute();
        if ($result === false) {
            return 0;
        }

        return $this->db->changes();
    }
}