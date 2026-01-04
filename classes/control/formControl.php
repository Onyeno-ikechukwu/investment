<?php
namespace app\control;
use app\model\FormModel;


class FormControl extends FormModel{

  public function insertData(){
    $username = $_POST["username"];
    $email = $_POST["email"];
    $password = $_POST["password"];

    $validation = formValidation($username, $email, $password);
    $set = formSet($name, $email, $password); 
    $getData = $this -> getUser($email);
    if ($validation && $set) {
      $_SESSION['error'] = $validation;
      header("location: form");
    } else if ($getData > 0) {
      $_SESSION['error'] = "This User already exist";
      header("location: form");
    } else {
      unset($_SESSION['error']);
      $id = $this -> setUser($username, password_hash($password, PASSWORD_DEFAULT), $email);
      $_SESSION["user"] = $id;
      header("location: dashboard");
    }
  }
  public function login(){
    $email = $_POST["email"];
    $password = $_POST["password"];

    $validation = formValidationLogin($email, $password);
    $set = formSetLogin($email, $password);
    $getData = $this -> getUser($email);

    if ($validation && $set) {
      $_SESSION['error1'] = $validation;
      header("location: login");
    } else if (!$getData) {
      $_SESSION['error1'] = "Account does not exist";
      header("location: login");
    } else if ($getData > 0) {
      if (password_verify( $password, $getData["password"])) {
        unset($_SESSION['error1']);
        $_SESSION["user"] = $getData["id"];
        header("location: dashboard");
      } else {
         $_SESSION['name'] = $email;
         $_SESSION['error1'] = "Invalid password";
        header("location: login");
      }
    } 
  }
  public function invest(){
    $plans = $_POST["plans"];
    $amount = $_POST["amount"];

    $validation = formValidationLogin($plans, $amount);
    $planv = planValidation($plans, $amount);
    $sessionId = $_SESSION['user'];
    $getData = $this -> getUserId($sessionId);
    $put = $this -> investpending($plans,$amount,$getData["username"], $getData["id"]);

    if ($validation ) {
      $_SESSION['invest'] = $validation;
      header("location: invest");
    } else if($planv){
      $_SESSION['invest'] = $planv;
      header("location: invest");
    } else {
      unset($_SESSION['invest']);
      $put;
      header("location: deposit");
    }
  }
  public function withdraw(){
    $amount = $_POST['amount'];
    $address = $_POST['address'];
    
    $sessionId = $_SESSION['user'];
    $formValidation = formValidationLogin($amount, $address);
    $getData = $this -> getUserId($sessionId);
    $put = $this -> withdrawPending($amount, $getData["username"], $getData["id"]);

    if ($formValidation) {
      $_SESSION['withdraw'] = $formValidation;
      header("location: withdraw");
    } else if($getData['interest'] < $amount){
      $_SESSION['withdraw'] = "You cant withdraw more than your interest";
      header("location: withdraw");
    } else {
      $put;
      unset($_SESSION['invest']);
      header("location: pending");
    }
  }
  public function fetch($data){
    $getData = $this -> getUserId($_SESSION['user']);
    if ($data == "invest") {
      echo $getData["invest"] ?? 0;
    }
    if ($data == "interest") {
      echo $getData["interest"] ?? 0.00;
    }
    if ($data == "withdraw") {
      echo $getData["withdraw"] ?? 0;
    }
  }
  public function deleteButton(){
    $pageId = $_POST["page_id"] ?? null;
    $name = $_POST["name"] ?? null;
    $plans = $_POST["plans"] ?? null;
    $invest = $_POST["invest"] ?? 0;
    $withdraw = $_POST["withdraw"] ?? 0;
    $time = $_POST["time"] ?? null;
    $id = $_POST["id"] ?? null;


    if ($invest > 0) {
    $this -> investData($plans,$invest,$time,$pageId);
    $this -> history($name,"INVEST", $invest);
    $this -> delete($id);
    header("location: admin");
    }
    if ($withdraw > 0) {
    $this -> withdrawData($withdraw,$time,$pageId);
    $this -> history($name,"WITHDRAW", $withdraw);
    $this -> delete($id);
    header("location: admin");
    }
  }
  public function adminControl($table){
    $getData = $this -> admin($table);
    
    // var_dump($getData);
    foreach ($getData as $datas) {
    if ($table == "users") {
      ?>
      <tr>
        <th scope="row" style="width: 2%;"><?php echo $datas["id"]; ?></th>
        <td style="width: 20%;"><?php echo htmlspecialchars($datas["username"]) ?></td>
        <td style="width: 20%;"><?php  echo htmlspecialchars($datas["email"]) ?></td>
        <td style="width: 10%;"><?php echo htmlspecialchars($datas["plan"]) ?></td>
        <td style="width: 10%;"><?php  echo htmlspecialchars($datas["invest"]) ?></td>
        <td style="width: 9%;"><?php  echo htmlspecialchars($datas["withdraw"]) ?></td>
        <td style="width: 9%;"><?php  echo htmlspecialchars($datas["interest"]) ?></td>
        <td style="width: 20%;"><?php  echo htmlspecialchars($datas["created_at"]) ?></td>
      </tr>
    <?php  
    }
    if ($table == "history") {
      ?>
        <tr>
          <td><?php echo htmlspecialchars($datas["id"])?></td>
          <td><?php echo htmlspecialchars($datas["trans"])?></td>
          <td><?php echo htmlspecialchars($datas["username"])?></td>
          <td><?php echo htmlspecialchars($datas["amount"])?></td>
        </tr>
      <?php  
    }
    if ($table == "pending") {
      ?>
      <tr>
        <th scope="row"><?php echo htmlspecialchars($datas["id"])?></th>
        <?php
          if ($datas['invest'] > 0) {
            ?>
              <td>INVESTMENT</td>
            <?php
          } else if ($datas['withdraw'] > 0) {
            ?>
              <td>WITHDRAWER</td>
            <?php
          }
        ?>
        
        <td><?php echo htmlspecialchars($datas["username"])?></td>
        <td><?php echo htmlspecialchars($datas["created_at"])?></td>
        <?php
          if ($datas['invest'] > 0) {
            ?>
              <td><?php echo htmlspecialchars($datas["invest"])?></td>
            <?php
          } else if ($datas['withdraw'] > 0) {
            ?>
              <td><?php echo htmlspecialchars($datas["invest"])?></td>
            <?php
          }
        ?>
        
        <form method="POST" onsubmit="return confirm('Are you sure?');" action="update">
          <input name="page_id" style="display:none;" value="<?php echo $datas["page_id"]; ?>">
          <input name="plans" style="display:none;" value="<?php echo $datas["plans"]; ?>">
          <input name="invest" style="display:none;" value="<?php echo $datas["invest"]; ?>">
          <input name="time" style="display:none;" value="<?php echo $datas["created_at"]; ?>">
          <input name="withdraw" style="display:none;" value="<?php echo $datas["withdraw"]; ?>">
          <input name="name" style="display:none;" value="<?php echo $datas["username"]; ?>">
          <input name="id" style="display:none;" value="<?php echo $datas["id"]; ?>">
          <td>
          <button name="confirm_action" class="btn div1 text ps-5 pe-5">CONFIRM</button>
          </td>
        </form>
      </tr>
      <?php
    }
    }
    
  }
  public function passwordReset(){
    $password = $_POST["password"];
    $hashPassword = password_hash($password, PASSWORD_DEFAULT);
    $sessionId = $_SESSION['user'];
    $this -> passwordChange($hashPassword,$sessionId);
    header('location: dashboard');
  }
  public function check($id){
    return $this -> getUserId($id); 
  }
}