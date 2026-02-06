<x-layout title="Admin Login - NHL IceShares">
    <div class="container" style="display: flex; justify-content: center; align-items: center; min-height: 80vh;">
        <div class="card" style="width: 100%; max-width: 400px; border-color: rgba(255, 64, 129, 0.3);">
            <div style="text-align: center; margin-bottom: 2rem;">
                <h1 style="font-size: 1.5rem; margin-bottom: 0.5rem;">Admin Portal</h1>
                <p class="text-muted">Authorized Personnel Only</p>
            </div>

            @if ($errors->any())
                <div
                    style="background: rgba(255, 64, 129, 0.1); color: #ff4081; padding: 1rem; border-radius: var(--radius-md); margin-bottom: 1.5rem;">
                    <ul style="margin: 0; padding-left: 1.25rem;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login') }}">
                @csrf
                <div style="margin-bottom: 1.5rem;">
                    <label for="email" class="text-muted"
                        style="display: block; margin-bottom: 0.5rem; font-size: 0.9rem;">Email Address</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>
                </div>

                <div style="margin-bottom: 1.5rem;">
                    <label for="password" class="text-muted"
                        style="display: block; margin-bottom: 0.5rem; font-size: 0.9rem;">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; background: #ea1e63;">Login to
                    Admin</button>
            </form>
        </div>
    </div>
</x-layout>