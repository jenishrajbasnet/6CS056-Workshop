<x-layouts.app title="Log in">
    <div class="mx-auto w-full max-w-md md:mt-8">
        <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
            <h1 class="mb-1 text-2xl font-bold">Log in</h1>
            <p class="mb-6 text-sm text-gray-500">Enter your details to access your account.</p>
            <form action="{{ route('login') }}" method="POST" novalidate>
                @csrf
                <x-form-input name="email" label="Email" type="email" />
                <x-form-input name="password" label="Password" type="password" />
                <div class="mt-2 flex flex-col gap-3 sm:flex-row sm:items-center">
                    <button type="submit" class="inline-flex w-full cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 sm:w-auto">Log in</button>
                    <a href="{{ route('register') }}" class="text-center text-sm font-medium text-blue-600 hover:text-blue-800 hover:underline sm:text-left">Create an account</a>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>
