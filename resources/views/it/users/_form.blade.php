@if ($errors->any())
    <div role="alert" class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
        <ul class="list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    </div>
@endif

@php
    $selectedAccountRole = old('role', $user?->role ?? '');
    $initialPasswordMinimum = $selectedAccountRole === \App\Models\User::ROLE_IT ? 12 : 8;
@endphp

<form method="POST" action="{{ $action }}" class="rounded-xl border border-[#e5e7eb] bg-white p-5 sm:p-7">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif
    <div class="space-y-5">
        <div>
            <label for="name" class="mb-1.5 block text-sm font-medium">{{ __('it.name') }}</label>
            <input id="name" name="name" type="text" maxlength="255" required value="{{ old('name', $user?->name) }}" class="w-full rounded-lg border border-[#d9dee5] px-3.5 py-2.5 text-sm focus:border-[#c9a84c] focus:outline-none">
        </div>
        <div>
            <label for="email" class="mb-1.5 block text-sm font-medium">{{ __('it.email') }}</label>
            <input id="email" name="email" type="email" maxlength="255" required value="{{ old('email', $user?->email) }}" class="w-full rounded-lg border border-[#d9dee5] px-3.5 py-2.5 text-sm focus:border-[#c9a84c] focus:outline-none">
        </div>
        <div>
            <label for="role" class="mb-1.5 block text-sm font-medium">{{ __('it.role') }}</label>
            <select id="role" name="role" required class="w-full rounded-lg border border-[#d9dee5] bg-white px-3.5 py-2.5 text-sm focus:border-[#c9a84c] focus:outline-none">
                @foreach ($roles as $availableRole)
                    @php
                        $isOwnITAccount = $user && (int) $user->id === $currentITId && $user->isIT();
                        $isLastITAccount = $user && $user->isIT() && $totalITAccounts <= 1;
                        $isProtectedDowngrade = $availableRole !== \App\Models\User::ROLE_IT && ($isOwnITAccount || $isLastITAccount);
                    @endphp
                    <option value="{{ $availableRole }}" @selected(old('role', $user?->role ?? '') === $availableRole) @disabled($isProtectedDowngrade)>{{ strtoupper($availableRole) }}</option>
                @endforeach
            </select>
            @if ($user && ((int) $user->id === $currentITId || ($user->isIT() && $totalITAccounts <= 1)))
                <p class="mt-1 text-xs text-[#1a2a3a]/55">{{ (int) $user->id === $currentITId ? __('it.self_account_notice') : __('it.last_it_notice') }}</p>
            @endif
        </div>
        <div>
            <label for="password" class="mb-1.5 block text-sm font-medium">{{ __('it.password') }}{{ $user ? ' ('.__('it.optional').')' : '' }}</label>
            <input id="password" name="password" type="password" minlength="{{ $initialPasswordMinimum }}" {{ $user ? '' : 'required' }} autocomplete="new-password" class="w-full rounded-lg border border-[#d9dee5] px-3.5 py-2.5 text-sm focus:border-[#c9a84c] focus:outline-none">
            <p id="password-policy-message" class="mt-1 text-xs text-[#1a2a3a]/55" data-user-admin-message="{{ __('it.password_policy_user') }}" data-it-message="{{ __('it.password_policy_it') }}" data-choose-role-message="{{ __('it.password_policy_choose_role') }}">@if ($selectedAccountRole === \App\Models\User::ROLE_IT){{ __('it.password_policy_it') }}@elseif (in_array($selectedAccountRole, [\App\Models\User::ROLE_USER, \App\Models\User::ROLE_ADMIN], true)){{ __('it.password_policy_user') }}@else{{ __('it.password_policy_choose_role') }}@endif</p>
        </div>
        <div>
            <label for="password_confirmation" class="mb-1.5 block text-sm font-medium">{{ __('it.password_confirmation') }}</label>
            <input id="password_confirmation" name="password_confirmation" type="password" minlength="{{ $initialPasswordMinimum }}" {{ $user ? '' : 'required' }} autocomplete="new-password" class="w-full rounded-lg border border-[#d9dee5] px-3.5 py-2.5 text-sm focus:border-[#c9a84c] focus:outline-none">
        </div>
    </div>
    <div class="mt-7 flex flex-col-reverse justify-end gap-3 sm:flex-row">
        <a href="{{ route('it.users.index') }}" class="rounded-lg border border-[#d9dee5] px-5 py-2.5 text-center text-sm font-medium hover:bg-gray-50">{{ __('it.cancel') }}</a>
        <button type="submit" class="rounded-lg bg-[#1a2a3a] px-5 py-2.5 text-sm font-medium text-white hover:bg-[#243c54]">{{ __('it.save') }}</button>
    </div>
</form>

<script>
    const accountRoleField = document.getElementById('role');
    const accountPasswordField = document.getElementById('password');
    const accountPasswordConfirmationField = document.getElementById('password_confirmation');
    const accountPasswordPolicyMessage = document.getElementById('password-policy-message');

    const updateAccountPasswordPolicy = () => {
        const selectedRole = accountRoleField.value;
        const minimumLength = selectedRole === 'it' ? 12 : 8;

        accountPasswordField.minLength = minimumLength;
        accountPasswordConfirmationField.minLength = minimumLength;

        if (selectedRole === 'it') {
            accountPasswordPolicyMessage.textContent = accountPasswordPolicyMessage.dataset.itMessage;
        } else if (selectedRole === 'user' || selectedRole === 'admin') {
            accountPasswordPolicyMessage.textContent = accountPasswordPolicyMessage.dataset.userAdminMessage;
        } else {
            accountPasswordPolicyMessage.textContent = accountPasswordPolicyMessage.dataset.chooseRoleMessage;
        }
    };

    accountRoleField.addEventListener('change', updateAccountPasswordPolicy);
    updateAccountPasswordPolicy();
</script>
