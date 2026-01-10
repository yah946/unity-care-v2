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
        <a href="../../index.php" class="flex items-center gap-2 cursor-pointer mb-4 justify-self-center">
            <img class="w-12 h-12" src="../images/logo.png" alt="logo">
            <h1 class="font-medium uppercase">Unity<span class="font-light uppercase">Care</span></h1>
        </a>
        <a href="../../index.php" class="text-nowrap flex gap-3 uppercase p-3 items-center cursor-pointer hover:text-[#fff] hover:bg-linear-65 hover:from-[#2dc257] hover:to-[#6be88c]">
            <i class="fa-solid fa-house"></i>
            <p>home</p>
        </a>
        <a href="./doctor.php" class="flex gap-3 uppercase p-3 items-center cursor-pointer hover:text-[#fff] hover:bg-linear-65 hover:from-[#2dc257] hover:to-[#6be88c]">
            <i class="fa-solid fa-user-doctor"></i>
            <p>Doctors</p>
        </a>
        <a href="./patient.php" class="flex gap-3 uppercase p-3 items-center cursor-pointer hover:text-[#fff] hover:bg-linear-65 hover:from-[#2dc257] hover:to-[#6be88c]">
            <i class="fa-solid fa-bed-pulse"></i>
            <p>Patient</p>
        </a>
        <a href="./department.php" class="flex gap-3 uppercase p-3 items-center cursor-pointer hover:text-[#fff] hover:bg-linear-65 hover:from-[#2dc257] hover:to-[#6be88c]">
            <i class="fa-solid fa-building"></i>
            <p>Department</p>
        </a>
        <a href="./appointment.php" class="flex gap-3 uppercase p-3 items-center cursor-pointer hover:text-[#fff] hover:bg-linear-65 hover:from-[#2dc257] hover:to-[#6be88c]">
            <i class="fa-solid fa-list-check"></i>
            <p>appointment</p>
        </a>
        <a href="./medication.php" class="flex gap-3 uppercase p-3 items-center cursor-pointer hover:text-[#fff] hover:bg-linear-65 hover:from-[#2dc257] hover:to-[#6be88c]">
            <i class="fa-solid fa-apple-whole"></i>
            <p>medication</p>
        </a>
        <a href="./prescription.php" class="flex gap-3 uppercase p-3 items-center cursor-pointer hover:text-[#fff] hover:bg-linear-65 hover:from-[#2dc257] hover:to-[#6be88c]">
            <i class="fa-solid fa-file-waveform"></i>
            <p>prescription</p>
        </a>
        <a href="./doctor.php" class="absolute bottom-6 w-full flex gap-3 uppercase p-3 items-center cursor-pointer hover:text-[#fff] hover:bg-linear-65 hover:from-[#2dc257] hover:to-[#6be88c]">
            <i class="fa-solid fa-arrow-right-from-bracket"></i>
            <p>logout</p>
        </a>
    </aside>
    <main class="flex flex-col gap-8 w-full">
        <section class="title p-2 uppercase">
            <h2 class="">Patients</h2>
        </section>
        <section class="pl-4 text-white flex justify-end pr-12">
            <a href="./form_patient.php" class="p-3 rounded-xl flex items-center justify-between bg-linear-65 from-[#75bbd9] to-[#379ecb]">
                <h3>Add Patients</h3>
            </a>
        </section>
    </main>
</body>
</html>
