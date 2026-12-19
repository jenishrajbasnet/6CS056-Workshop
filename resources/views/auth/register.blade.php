<x-layouts.app title="Register">
    <div class="mx-auto w-full max-w-md md:mt-8">
        <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
            <h1 class="mb-1 text-2xl font-bold">Register</h1>
            <p class="mb-6 text-sm text-gray-500">Create an account to manage courses and students.</p>
            <form action="{{ route('register') }}" method="POST" novalidate>
                @csrf
                <x-form-input name="name" label="Name" />
                <x-form-input name="email" label="Email" type="email" />
                <x-form-input name="password" label="Password" type="password" />
                <x-form-input name="password_confirmation" label="Confirm Password" type="password" />
                <div class="mt-2 flex flex-col gap-3 sm:flex-row sm:items-center">
                    <button type="submit" class="inline-flex w-full cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 sm:w-auto">Register</button>
                    <a href="{{ route('login') }}" class="text-center text-sm font-medium text-blue-600 hover:text-blue-800 hover:underline sm:text-left">Already have an account?</a>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>
