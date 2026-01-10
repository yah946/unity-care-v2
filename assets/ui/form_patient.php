<?php
require_once __DIR__ . "/../../app/classes/Patient.php";
require_once __DIR__ . "/../../app/Repositories/Patient.php";
use app\classes\Patient;
use app\repo\Patient as RepoPatient;
if($_SERVER['REQUEST_METHOD']==="POST"){
    $patient = new Patient(null,$_POST['f_name'],$_POST['l_name'],$_POST['address'],$_POST['dateOfBirth'],$_POST['username'],$_POST['email'],$_POST['phone'],$_POST['password'],$_POST['gender']);
    $patient_repo = new RepoPatient();
    // $patient_repo->edit($patient);
    // $patient_repo = new RepoPatient();
    $patient_repo->create($patient);
    // $user = $patient_repo->getUserData($patient);
    // $patient = $patient_repo->getPatient($patient);
    // $patient_repo->create('users',$user);
    // $patient_repo->create('patient',$patient);
    }

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>Document</title>
</head>
<body>
    <main class="p-12 flex flex-col gap-8 justify-center">
        <div>
            <h1 class="font-medium uppercase">Insert/Update Patient</h1>
        </div>
        <form class="flex flex-col gap-4 m-auto" method="POST" action="">
            <input  class="border border-2 w-[400px] pl-4 pr-2 h-[38px] block border-[#6ed486]" type="text" placeholder="First Name" name="f_name">
            <input  class="border border-2 w-[400px] pl-4 pr-2 h-[38px] block border-[#6ed486]" type="text" placeholder="Last Name" name="l_name">
            <input  class="border border-2 w-[400px] pl-4 pr-2 h-[38px] block border-[#6ed486]" type="text" placeholder="address" name="address">
            <input  class="border border-2 w-[400px] pl-4 pr-2 h-[38px] block border-[#6ed486]" type="date" name="dateOfBirth">
            <input  class="border border-2 w-[400px] pl-4 pr-2 h-[38px] block border-[#6ed486]" type="text" placeholder="Username" name="username">
            <input  class="border border-2 w-[400px] pl-4 pr-2 h-[38px] block border-[#6ed486]" type="email" placeholder="Email" name="email">
            <input  class="border border-2 w-[400px] pl-4 pr-2 h-[38px] block border-[#6ed486]" type="tel" placeholder="Phone" name="phone">
            <input  class="border border-2 w-[400px] pl-4 pr-2 h-[38px] block border-[#6ed486]" type="password" placeholder="Password" name="password">
            <select class="border border-2 w-[400px] pl-4 pr-2 h-[38px] block border-[#6ed486]"  name="gender">
                <option value="male">male</option>
                <option value="female">female</option>
            </select>
            <button class="bg-[#36c960] rounded-xl w-[400px] h-[38px] block text-[#fff] cursor-pointer" type="submit">Insert</button>
        </form>
    </main>
</body>
</html>