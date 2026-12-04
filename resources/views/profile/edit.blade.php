<x-layouts.app title="Profile">
    <section class="mx-auto max-w-[760px] space-y-6 px-4 pb-14 pt-10 lg:px-8">
        <div><p class="eyebrow">YOUR ACCOUNT</p><h1 class="mt-2 text-4xl font-extrabold tracking-[-.05em]">Profile<span class="text-coral">.</span></h1></div>

        <div class="panel p-6 sm:p-7">
            <h2 class="font-mono text-lg font-bold">Profile information</h2>
            <p class="mt-1 text-sm text-muted">Update your account's name and email address.</p>
            <form method="POST" action="{{ route('profile.update') }}" class="mt-6 space-y-4">
                @csrf @method('PATCH')
                <x-field name="name" label="Name" :value="$user->name" required autocomplete="name" />
                <x-field name="email" label="Email" type="email" :value="$user->email" required autocomplete="username" />
                @if ($mustVerifyEmail && ! $user->hasVerifiedEmail())
                    <p class="text-sm">Your email address is unverified.
                        <button form="kirim-verifikasi" class="text-sm text-muted underline hover:text-ink">Click here to re-send the verification email.</button></p>
                    @if (session('status') === 'verification-link-sent')
                        <p class="text-sm font-semibold text-teal">A new verification link has been sent to your email address.</p>
                    @endif
                @endif
                <button class="btn-primary">Save</button>
            </form>
            <form id="kirim-verifikasi" method="POST" action="{{ route('verification.send') }}">@csrf</form>
        </div>

        <div class="panel p-6 sm:p-7">
            <h2 class="font-mono text-lg font-bold">Update password</h2>
            <p class="mt-1 text-sm text-muted">Use a long, random password to keep your account secure.</p>
            <form method="POST" action="{{ route('password.update') }}" class="mt-6 space-y-4">
                @csrf @method('PUT')
                <x-field name="current_password" label="Current password" type="password" bag="updatePassword" autocomplete="current-password" />
                <x-field name="password" label="New password" type="password" bag="updatePassword" autocomplete="new-password" />
                <x-field name="password_confirmation" label="Confirm password" type="password" bag="updatePassword" autocomplete="new-password" />
                <div class="flex items-center gap-4">
                    <button class="btn-primary">Save</button>
                    @if (session('status') === 'password-updated')<p class="text-sm text-muted">Saved.</p>@endif
                </div>
            </form>
        </div>

        <div class="panel p-6 sm:p-7" x-data="{ buka: @js($errors->userDeletion->isNotEmpty()) }" x-init="$watch('buka', v => v && $nextTick(() => $refs.pw.focus()))">
            <h2 class="font-mono text-lg font-bold">Delete account</h2>
            <p class="mt-1 text-sm text-muted">Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.</p>
            <button type="button" class="btn-danger mt-6" @click="buka = true">Delete Account</button>

            <div x-cloak x-show="buka" x-transition.opacity @keydown.escape.window="buka = false" class="fixed inset-0 z-50 grid place-items-center bg-ink/50 px-4" role="dialog" aria-modal="true">
                <form method="POST" action="{{ route('profile.destroy') }}" class="w-full max-w-md rounded-[18px] bg-paper p-7 shadow-xl" @click.outside="buka = false">
                    @csrf @method('DELETE')
                    <h2 class="font-mono text-lg font-bold">Are you sure you want to delete your account?</h2>
                    <p class="mt-2 text-sm leading-6 text-muted">Once your account is deleted, all of its resources and data will be permanently deleted. Please enter your password to confirm you would like to permanently delete your account.</p>
                    <x-field name="password" label="Password" type="password" bag="userDeletion" placeholder="Password" class="mt-5" x-ref="pw" />
                    <div class="mt-6 flex justify-end gap-3"><button type="button" class="btn-secondary" @click="buka = false">Cancel</button><button class="btn-danger">Delete Account</button></div>
                </form>
            </div>
        </div>
    </section>
</x-layouts.app>
