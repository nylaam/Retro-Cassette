<x-layouts.guest title="Email verification">
    <p class="mb-4 text-sm leading-6 text-muted">Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn't receive the email, we will gladly send you another.</p>
    @if (session('status') === 'verification-link-sent')
        <p class="mb-4 text-sm font-semibold text-teal">A new verification link has been sent to the email address you provided during registration.</p>
    @endif
    <div class="flex items-center justify-between gap-4">
        <form method="POST" action="{{ route('verification.send') }}">@csrf<button class="btn-primary">Resend Verification Email</button></form>
        <form method="POST" action="{{ route('logout') }}">@csrf<button class="text-sm text-muted underline hover:text-ink">Log Out</button></form>
    </div>
</x-layouts.guest>
