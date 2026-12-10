<x-layout>
    <x-slot:title>
        Login
    </x-slot:title>

    <div class="hero min-h-[calc(100vh-16rem)]">
        <div class="hero-content flex-col">
            <div class="card w-96 bg-base-100">
                <div class="card-body">
                    <h1 class="text-3xl font-bold text-center mb-6">Sign in</h1>

                    <form method="POST" action="{{ route('login.store') }}">
                        @csrf

                        <label class="floating-label mb-6">
                            <input type="email" name="email" placeholder="mail@example.com"
                                value="{{ old('email') }}" autocomplete="username"
                                class="input input-bordered @error('email') input-error @enderror" required autofocus>
                            <span>Email</span>
                        </label>
                        @error('email')
                        <div class="label -mt-4 mb-2">
                            <span class="label-text-alt text-error">{{ $message }}</span>
                        </div>
                        @enderror

                        <label class="floating-label mb-6">
                            <input type="password" name="password" placeholder="........" autocomplete="current-password"
                                class="input input-bordered @error('password') input-error @enderror" required>
                            <span>Password</span>
                        </label>
                        @error('password')
                        <div class="label -mt-4 mb-2">
                            <span class="label-text-alt text-error">{{ $message }}</span>
                        </div>
                        @enderror

                        <div class="form-control mt-8">
                            <button type="submit" class="btn btn-primary btn-sm w-full">
                                Sign in
                            </button>
                        </div>
                    </form>

                    <div class="divider">OR</div>
                    <p class="text-center text-sm">
                        Don't have an account?
                        <a href="{{ route('register') }}" class="link link-primary">Register</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-layout>
