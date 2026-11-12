@extends ('layouts.auth')

@section ("content")
    <div class="flex items-center justify-center px-4 py-12 min-h-screen">
        <x-login-sticker title="Login">
            @if (session('success'))
                <div>{{session('success')}}</div>
            @endif
            @if (session('error'))
                <div>{{ session('error') }}</div>
            @endif
            <form action="{{ route('user.login')}}" method="POST">
                @csrf
                <div class="flex flex-col gap-2">
                    <div class="form-field">
                        <label for="email" class="form-label">Email</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            required
                            value="{{ old('email' )}}"
                            class="form-input {{ $errors -> has('email') ? 'is-invalid' : ''}}"
                        />
                        @error ('email')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-field">
                        @error ('password')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                        <label for="password" class="form-label"
                            >Password</label
                        >
                        <input
                            type="password"
                            id="password"
                            name="password"
                            required
                            class="form-input {{ $errors -> has('password') ? 'is-invalid' : ''}}"
                        />
                        @error ('password')
                            <p id="pwd-error" class="form-error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                <div class="flex justify-center py-5">
                    <x-retro-button type="submit">Login</x-retro-button>
                </div>
            </form>

            <p>Click <a href="/register">here</a> to sign up</p>
        </x-login-sticker>

        <div class="max-w-md p-6">
            <x-pending-task-list title="Pending Tasks">
                <x-task-item
                    title="Finish the dashboard components"
                    project="Red Potatoes"
                />

                <x-task-item
                    title="Review the project creation flow"
                    project="Red Potatoes"
                />

                <x-task-item
                    title="Write the project documentation"
                    project="Personal Projects"
                />
            </x-pending-task-list>
        </div>
    </div>
@endsection
