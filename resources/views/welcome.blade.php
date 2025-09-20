<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>لوحة تحكم المدير</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">

    <header class="bg-blue-700 text-white p-4 flex justify-between items-center">
        <h1 class="text-xl font-bold">لوحة تحكم المدير</h1>

        <form method="POST" action="">
            @csrf
            <button type="submit" class="bg-red-600 hover:bg-red-700 px-4 py-2 rounded">
                تسجيل الخروج
            </button>
        </form>
    </header>

    <main class="flex-grow p-6">
        <h2 class="text-2xl mb-4">jjjj</h2>

        <p class="mb-6">هذه لوحة تحكم المدير الرئيسي للسجن.</p>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white rounded shadow p-4">
                <h3 class="font-semibold mb-2">إجمالي السجناء</h3>
                <p class="text-3xl font-bold text-center">0</p>
            </div>
            <div class="bg-white rounded shadow p-4">
                <h3 class="font-semibold mb-2">عدد الضباط</h3>
                <p class="text-3xl font-bold text-center">0</p>
            </div>
            <div class="bg-white rounded shadow p-4">
                <h3 class="font-semibold mb-2">عدد المحامين</h3>
                <p class="text-3xl font-bold text-center">0</p>
            </div>
        </div>
    </main>

</body>
</html>
