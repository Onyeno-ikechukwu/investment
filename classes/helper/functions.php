<?php


function formValidationLogin($email, $password){
  $error = "";
  if (empty($email) || empty($password)) {
    $error = "you cant leave any column Empty";
  } 
  return $error;
}
function formSetLogin($email, $password){
  if (!isset($email) || !isset($password)) {
    return true;
  } 
}

function formValidation($name, $email, $password){
  $error;
  if (empty($name) || empty($email) || empty($password)) {
    $error = "you cant leave any column Empty";
  } else if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
    $error = "Email not Valid";
  } else if (strlen($password) <= 5) {
    $error = "Put a strong Password";
  }
  return $error;
}
function formSet($name, $email, $password){
  if (!isset($name) || !isset($email) || !isset($password)) {
    return true;
  } 
}
function planValidation($invest, $amount){
  $problem = "";
  if($invest == "starter" && $amount < 100){
    $problem = "Amount too small for Starter, Minimum is $100";
  } else if($invest == "standard" && $amount < 500){
    $problem = "Amount too small for Standard, Minimum is $500";
  } else if($invest == "advanced" && $amount < 1000){
    $problem = "Amount too small for Advanced, Minimum is $1000";
  } 
  return $problem;
}