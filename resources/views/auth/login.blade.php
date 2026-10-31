@extends ('layouts.app')

@section ("content")
    <div class="flex items-center justify-center px-4 py-12 min-h-screen">
        <x-login-sticker title="Login">
            @if (session('success'))
                <div>{{session('success')}}</div>
            @endif
            @if (session('error'))
                <div>{{ session('error') }}</div>
            @endif
            <form action="/" method="POST">
                @csrf
                <div class="flex flex-col gap-2">
                    <label for="email">Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        required
                        value="{{ old('email' )}}"
                        class="rounded-xl bg-yellow-200 shadow-xl"
                    />

                    <label for="password">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        required
                        class="rounded-xl bg-yellow-200 shadow-xl"
                    />
                </div>
                <div class="flex items-center py-5">
                    <x-retro-button type="submit" class="m-auto"
                        >Login</x-retro-button
                    >
                </div>
            </form>

            <p>Click <a href="/register">here</a> to sign up</p>
        </x-login-sticker>
    </div>
@endsection
