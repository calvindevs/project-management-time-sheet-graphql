<x-layouts.auth title="Login">
    <form action="/login" method="POST" class="bg-white p-6 rounded shadow-md w-96">
        @csrf
        <h1 class="text-2xl font-bold mb-4 text-center">Sign In</h1>

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-2 rounded mb-4">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="mb-4">
            <label for="">Email</label>
            <input type="email" name="email" placeholder="Email"
                class="w-full rounded border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900" required>
        </div>

        <div class="mb-4">
            <label for="">Password</label>
            <input type="password" name="password" placeholder="Password"
                class="w-full rounded border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900" required>
        </div>

        <button type="submit" class="bg-blue-500 text-white w-full p-2 rounded-lg">Sign In</button>

    </form>
</x-layouts.auth>
