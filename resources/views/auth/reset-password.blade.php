<x-layouts.guest title="Reset password">
    <form method="POST" action="{{ route('password.store') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <x-field name="email" label="Email" type="email" :value="$email" required autofocus autocomplete="username" />
        <x-field name="password" label="Password" type="password" required autocomplete="new-password" />
        <x-field name="password_confirmation" label="Confirm Password" type="password" required autocomplete="new-password" />
        <div class="flex justify-end"><button class="btn-primary">Reset password</button></div>
    </form>
</x-layouts.guest>
