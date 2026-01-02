<?PHP
spl_autoload_register(function($className){
    $fileName = "./app/models/$className.php";
    if(file_exists($fileName)){
        require $fileName;
    }
});
$u = new User();
$p = new Patient();
$u->setEmail("mohamed@gmail.com");
$u->setUsername("mohamed234");
$u->setFirstName("mohamed");
$u->setLastName("gamil");
$u->setRole("patient");
$pass = password_hash("1234mohamed@3",PASSWORD_DEFAULT);
$u->setPassword($pass);

echo "<pre>";
print_r ($u);
echo "</pre>";

// $u->create();
// $u->delete(16);
// $u->edit(17);
