<?php
namespace app\model;
use app\confiq\Dbh;


class FormModel extends Dbh{
  public function setUser($username,$password,$email){
    $db =$this -> connect();
    $query = "INSERT INTO users (username,password,email) VALUES (?,?,?)";
    $stmt = $db -> prepare($query);
    $stmt -> execute([$username,$password,$email]);
    return $db -> insert_id;
  }
  public function investpending($plans,$amount,$name,$id){
    $query = "INSERT INTO pending (plans,invest,username,page_id) VALUES (?,?,?,?)";
    $stmt = $this -> connect() -> prepare($query);
    $stmt -> execute([$plans,$amount,$name,$id]);
  }
  public function withdrawPending($withdraw,$name, $id){
    $query = "INSERT INTO pending (withdraw,username,page_id) VALUES (?,?,?)";
    $stmt = $this -> connect() -> prepare($query);
    $stmt -> execute([$withdraw,$name, $id]);
  }
  public function getUser($email){
    $query = "SELECT * FROM users WHERE email = ?";
    $stmt = $this -> connect() -> prepare($query);
    $stmt -> execute([$email]);
    $result = $stmt -> get_result() -> fetch_assoc();
    return $result;
  }
  public function admin($table){
    $query = "SELECT * FROM $table";
    $stmt = $this -> connect() -> prepare($query);
    $stmt -> execute();
    $result = $stmt -> get_result() -> fetch_all(MYSQLI_ASSOC);
    return $result;
  }
  public function getUserId($id){
    $query = "SELECT * FROM users WHERE id = ?";
    $stmt = $this -> connect() -> prepare($query);
    $stmt -> execute([$id]);
    $result = $stmt -> get_result() -> fetch_assoc();
    return $result;
  }
  public function investData($plan,$amount,$time,$id){
    $query = "UPDATE users SET plan = ?, invest = invest + ?, invest_time = ? WHERE id = ?";
    $stmt = $this -> connect() -> prepare($query);
    $stmt -> execute([$plan,$amount,$time,$id]);
  }
  public function withdrawData($amount,$time,$id){
    $query = "UPDATE users SET withdraw = withdraw - ?, invest_time = ? WHERE id = ?";
    $stmt = $this -> connect() -> prepare($query);
    $stmt -> execute([$amount,$time,$id]);
  }
  public function passwordChange($password,$id){
    $query = "UPDATE users SET password = ? WHERE id = ?";
    $stmt = $this -> connect() -> prepare($query);
    $stmt -> execute([$password,$id]);
  }
  public function delete($id){
    $query = "DELETE FROM pending WHERE id = ?";
    $stmt = $this -> connect() -> prepare($query);
    $stmt -> execute([$id]);
  }
    public function history($name,$trans, $amount){
    $query = "INSERT INTO history (username,trans,amount) VALUES (?,?,?)";
    $stmt = $this -> connect() -> prepare($query);
    $stmt -> execute([$name,$trans, $amount]);
  }
}