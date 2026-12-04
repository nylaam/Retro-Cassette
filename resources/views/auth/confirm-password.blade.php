<x-layouts.guest title="Confirm password">
    <p class="mb-4 text-sm leading-6 text-muted">This is a secure area of the application. Please confirm your password before continuing.</p>
    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-4">
        @csrf
        <x-field name="password" label="Password" type="password" required autofocus autocomplete="current-password" />
        <div class="flex justify-end"><button class="btn-primary">Confirm</button></div>
    </form>
</x-layouts.guest>
