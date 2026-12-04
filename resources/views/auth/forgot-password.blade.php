<x-layouts.guest title="Forgot password">
    <p class="mb-4 text-sm leading-6 text-muted">Forgot your password? No problem. Tell us your email address and we'll send you a link to choose a new one.</p>
    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf
        <x-field name="email" label="Email" type="email" required autofocus />
        <div class="flex justify-end"><button class="btn-primary">Email password reset link</button></div>
    </form>
</x-layouts.guest>
