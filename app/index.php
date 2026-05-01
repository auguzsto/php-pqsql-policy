<?php

use App\Application\Auth\Auth;
use App\Application\Order\OrderRepository;
use App\Application\Role\Role;

error_reporting(E_ERROR | E_PARSE);
require_once __DIR__ . "/vendor/autoload.php";

session_start();
$username = "augusto";
$passowrd = 123456;

$result = Auth::signIn($username, $passowrd);
if (!$result->success()) {
    echo $result->value();
    return;
}
?>

<form method="POST">
    <input type="submit" name="active" value="Enable role">
    <input type="submit" name="desactive" value="Disable role">
</form>

<?php

$role = new Role("orders", $username, ["can_select" => true]);

if (isset($_POST["desactive"])) {
    $role->desactive();
}

if (isset($_POST["active"])) {
    $role->active();
}

$orderRepository = new OrderRepository(); 
print_r($orderRepository->all());