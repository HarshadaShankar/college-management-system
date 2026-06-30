<x-guest-layout>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required
                autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required
                autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required
                autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>
        
        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
            
            <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password"
            name="password_confirmation" required autocomplete="new-password" />
            
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>
        
        <!---- role ----->
        <div class="mt-4">
            <label for="role">Role</label>

            <select name="role" id="role" class="block mt-1 w-full">
                <option value="">Select Role</option>
                <option value="management">Management</option>
                <option value="staff">Staff</option>
                <option value="student">Student</option>
            </select>
        </div>

        <div class="mt-4" id="managementRoleWrap" style="display:none;">
            <label for="management_role">Management Role</label>

            <select name="management_role" id="management_role" class="block mt-1 w-full">
                <option value="">Select Management Role</option>
                <option value="admin">Admin</option>
                <option value="sub_admin">Sub Admin</option>
            </select>
        </div>
        
        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <x-primary-button class="ms-4">
                {{ __('Register') }}
            </x-primary-button>
        </div>

        <script>
            const roleSelect = document.getElementById('role');
            const managementRoleWrap = document.getElementById('managementRoleWrap');
            const managementRoleSelect = document.getElementById('management_role');

            function toggleManagementRole() {
                const isManagement = roleSelect.value === 'management';
                managementRoleWrap.style.display = isManagement ? 'block' : 'none';

                if (!isManagement) {
                    managementRoleSelect.value = '';
                }
            }

            roleSelect.addEventListener('change', toggleManagementRole);
            toggleManagementRole();
        </script>
        
    </form>
</x-guest-layout>
