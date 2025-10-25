<?php
header('Content-Type:application/json; charset=utf-8');
require_once('database.php');
try {
  if (
    (!($_SERVER['REQUEST_METHOD'] == 'POST'))
    || (!(isset($_POST['name'])
      && isset($_POST['firstname'])
      && isset($_POST['date'])
      && isset($_POST['email'])
      && isset($_POST['phone'])
      && isset($_POST['countPass'])
      && isset($_POST['mk_name'])
      && isset($_POST['pass'])))
  ) {
    header("Localtion:login.html");
  };
  $name = htmlentities($_POST['name']);
  $fst = htmlentities($_POST['firstname']);
  $date = htmlentities($_POST['date']);
  $email = htmlentities($_POST['email']);
  $phone = htmlentities($_POST['phone']);
  $countPass = htmlentities($_POST['countPass']);
  $mk_name = htmlentities($_POST['mk_name']);
  $pass = htmlentities($_POST['pass']);
  $pass_hash = password_hash($pass, PASSWORD_DEFAULT);
  function fictifId($lenght = 7)
  {
    $string = 'abcdefghijk12lmnopqrs67tuvwxyzABCDE34FGHI89JKLMNOPQRSTUVWXYZ05';
    $fictifId = '';
    for ($i = 0; $i < $lenght; $i++) {
      $fictifId .= ($string[rand(0, strlen($string) - 1)]);
    };
    return $fictifId;
  };
  $create_user = "INSERT INTO table_users(user_name,user_fstm,user_date,user_email,user_phone,user_pass)
VALUES(?,?,?,?,?,?)";
  $create_market = "INSERT INTO table_markets(market_user_key,market_name,market_pass) VALUES(?,?,?)";

  $create_user_request = $conntodb->prepare($create_user);
  if ($create_market_request->execute([$name, $fst, $date, $email, $phone, $countPass])) {
    $get_user_id = $conntodb->query("SELECT user_id FROM table_users ORDER BY user_id DESC LIMIT 1");
    $user_id = $getid->fetchColumn();
  } else {
    $message = [
      'status' => false,
    ];
  }

  $create_market_request = $conntodb->prepare($create_market);
  if ($create_market_request->execute([$user_id, $mk_name, $pass_hash])) {
    $message = [
      'status' => true,
    ];
  } else {
    $message = [
      'status' => false,
    ];
  };
  json_encode($message);
} catch (PDOException $e) {
}
