
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>تسجيل دخول المدير</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

    <form method="POST" action="{{ route('admin.login.submit') }}" class="bg-white p-8 rounded shadow-md w-full max-w-sm">
        @csrf

        <h2 class="text-2xl font-semibold mb-6 text-center">تسجيل دخول المدير</h2>

        @if ($errors->any())
            <div class="mb-4 text-red-600">
                {{ $errors->first() }}
            </div>
        @endif

        <label for="matricule" class="block mb-2 font-medium">رقم التسجيل</label>
        <input id="matricule" name="matricule" type="text" required autofocus
            class="w-full border border-gray-300 rounded px-3 py-2 mb-4 focus:outline-none focus:ring-2 focus:ring-blue-500"
            value="{{ old('matricule') }}" />

        <label for="password" class="block mb-2 font-medium">كلمة المرور</label>
        <input id="password" name="password" type="password" required
            class="w-full border border-gray-300 rounded px-3 py-2 mb-6 focus:outline-none focus:ring-2 focus:ring-blue-500" />

        <button type="submit"
            class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700 transition duration-200">
            دخول
        </button>
    </form>

</body>
</html>
