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
            <h1 class="font-medium uppercase">Tittle</h1>
        </div>
        <form class="flex flex-col gap-4 m-auto" action="">
            <input  class="border border-2 w-[400px] pl-4 pr-2 h-[38px] block border-[#6ed486]" type="text" placeholder="First Name">
            <input  class="border border-2 w-[400px] pl-4 pr-2 h-[38px] block border-[#6ed486]" type="text" placeholder="Last Name">
            <input  class="border border-2 w-[400px] pl-4 pr-2 h-[38px] block border-[#6ed486]" type="text" placeholder="Username">
            <input  class="border border-2 w-[400px] pl-4 pr-2 h-[38px] block border-[#6ed486]" type="email" placeholder="Email">
            <input  class="border border-2 w-[400px] pl-4 pr-2 h-[38px] block border-[#6ed486]" type="text" placeholder="Specialization">
            <input  class="border border-2 w-[400px] pl-4 pr-2 h-[38px] block border-[#6ed486]" type="password" placeholder="Password">
            <select name="department">
                <option value="">not Implemented yet</option>
            </select>
            <button class="bg-[#36c960] rounded-xl w-[400px] h-[38px] block text-[#fff] cursor-pointer" type="submit">Insert</button>
        </form>
    </main>
</body>
</html>