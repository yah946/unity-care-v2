<?PHP
// spl_autoload_register(function($className){
//     $fileName = "./app/Repositories/$className.php";
//     if(file_exists($fileName)){
//         require $fileName;
//     }
// });
// $u = new app\repo\User();
// $u->setEmail("mohamed@gmail.com");
// $u->setUsername("mohamed234");
// $u->setFirstName("mohamed");
// $u->setLastName("gamil");
// $u->setRole("patient");
// $pass = password_hash("1234mohamed@3",PASSWORD_DEFAULT);
// $u->setPassword($pass);

// echo "<pre>";
// print_r ($u);
// echo "</pre>";

// // $u->create();
// // $u->delete(16);
// $u->edit(17);
// $u->edit(17);
// $u->edit(17);
// $u->edit(17);
// $u->edit(17);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
</head>
<body class="flex">
    <aside class="relative w-60 shadow-xl h-screen flex-col pt-4">
        <a href="index.php" class="flex items-center gap-2 cursor-pointer mb-4 justify-self-center">
            <img class="w-12 h-12" src="./assets/images/logo.png" alt="logo">
            <h1 class="font-medium uppercase">Unity<span class="font-light uppercase">Care</span></h1>
        </a>
        <a href="index.php" class="text-nowrap flex gap-3 uppercase p-3 items-center cursor-pointer hover:text-[#fff] hover:bg-linear-65 hover:from-[#2dc257] hover:to-[#6be88c]">
            <i class="fa-solid fa-house"></i>
            <p>home</p>
        </a>
        <a href="./assets/ui/doctor.php" class="flex gap-3 uppercase p-3 items-center cursor-pointer hover:text-[#fff] hover:bg-linear-65 hover:from-[#2dc257] hover:to-[#6be88c]">
            <i class="fa-solid fa-user-doctor"></i>
            <p>Doctors</p>
        </a>
        <a href="./assets/ui/patient.php" class="flex gap-3 uppercase p-3 items-center cursor-pointer hover:text-[#fff] hover:bg-linear-65 hover:from-[#2dc257] hover:to-[#6be88c]">
            <i class="fa-solid fa-bed-pulse"></i>
            <p>Patient</p>
        </a>
        <a href="./assets/ui/department.php" class="flex gap-3 uppercase p-3 items-center cursor-pointer hover:text-[#fff] hover:bg-linear-65 hover:from-[#2dc257] hover:to-[#6be88c]">
            <i class="fa-solid fa-building"></i>
            <p>Department</p>
        </a>
        <a href="./assets/ui/appointment.php" class="flex gap-3 uppercase p-3 items-center cursor-pointer hover:text-[#fff] hover:bg-linear-65 hover:from-[#2dc257] hover:to-[#6be88c]">
            <i class="fa-solid fa-list-check"></i>
            <p>appointment</p>
        </a>
        <a href="./assets/ui/medication.php" class="flex gap-3 uppercase p-3 items-center cursor-pointer hover:text-[#fff] hover:bg-linear-65 hover:from-[#2dc257] hover:to-[#6be88c]">
            <i class="fa-solid fa-apple-whole"></i>
            <p>medication</p>
        </a>
        <a href="./assets/ui/prescription.php" class="flex gap-3 uppercase p-3 items-center cursor-pointer hover:text-[#fff] hover:bg-linear-65 hover:from-[#2dc257] hover:to-[#6be88c]">
            <i class="fa-solid fa-file-waveform"></i>
            <p>prescription</p>
        </a>
        <a href="./assets/ui/doctor.php" class="absolute bottom-6 w-full flex gap-3 uppercase p-3 items-center cursor-pointer hover:text-[#fff] hover:bg-linear-65 hover:from-[#2dc257] hover:to-[#6be88c]">
            <i class="fa-solid fa-arrow-right-from-bracket"></i>
            <p>logout</p>
        </a>
    </aside>
    <main class="flex flex-col gap-8 w-full">
        <section class="title p-2 uppercase">
            <h2 class="">Dashboard</h2>
        </section>
        <section class="text-white font-medium text-xl h-24 flex justify-center gap-8 bg-[#f6fbf7]">
            <div class="w-56 p-3 rounded-xl flex items-center justify-between bg-linear-65 from-[#f79999] to-[#f56e6e]">
                <div>
                    <h3>Total Patients</h3>
                    <p>500</p>
                </div>
                <div>
                    <i class="fa-solid fa-heart-pulse"></i>
                </div>
            </div>
            <div class="w-56 p-3 rounded-xl flex items-center justify-between bg-linear-65 from-[#76d68b] to-[#31c45d]">
                <div>
                    <h3>Total Doctors</h3>
                    <p>500</p>
                </div>
                <div>
                    <i class="fa-solid fa-stethoscope"></i>
                </div>
            </div>
            <div class="w-56 p-3 rounded-xl flex items-center justify-between bg-linear-65 from-[#75bbd9] to-[#379ecb]">
                <div>
                    <h3>Appointment</h3>
                    <p>500</p>
                </div>
                <div>
                    <i class="fa-solid fa-calendar-check"></i>
                </div>
            </div>
            <div class="w-56 p-3 rounded-xl flex items-center justify-between bg-linear-65 from-[#c278db] to-[#c278db]">
                <div>
                    <h3>Total Doctors</h3>
                    <p>500</p>
                </div>
                <div>
                    <i class="fa-solid fa-heart-pulse"></i>
                </div>
            </div>
        </section>
    </main>
    
</body>
</html>
