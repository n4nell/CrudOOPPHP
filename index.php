<?
include("classes/user.php");

$user = new User("localhost", "root", "", "authoop58");
$db = new DB("localhost", "root", "", "authoop58");
var_dump($user->getAll());

//var_dump($db->connect()->query("SELECT * FROM users")->fetch_all(MYSQL_ASSOC));
?>