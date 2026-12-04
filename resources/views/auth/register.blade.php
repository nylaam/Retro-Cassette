<x-layouts.guest title="Register">
    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf
        <x-field name="name" label="Name" required autofocus autocomplete="name" />
        <x-field name="email" label="Email" type="email" required autocomplete="username" />
        <x-field name="password" label="Password" type="password" required autocomplete="new-password" />
        <x-field name="password_confirmation" label="Confirm Password" type="password" required autocomplete="new-password" />
        <div class="flex items-center justify-end gap-4">
            <a href="{{ route('login') }}" class="text-sm text-muted underline hover:text-ink">Already registered?</a>
            <button class="btn-primary">Register</button>
        </div>
    </form>
</x-layouts.guest>
