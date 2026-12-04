<x-layouts.guest title="Log in">
    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf
        <x-field name="email" label="Email" type="email" required autofocus autocomplete="username" />
        <x-field name="password" label="Password" type="password" required autocomplete="current-password" />
        <label class="flex items-center gap-2 text-sm text-muted"><input type="checkbox" name="remember" class="rounded border-line text-teal focus:ring-teal"> Remember me</label>
        <div class="flex items-center justify-end gap-4">
            @if ($canResetPassword)<a href="{{ route('password.request') }}" class="text-sm text-muted underline hover:text-ink">Forgot your password?</a>@endif
            <button class="btn-primary">Log in</button>
        </div>
    </form>
</x-layouts.guest>
