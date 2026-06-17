<!DOCTYPE html>
<html lang="pt-BR" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Passaporte.io')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-base-200">
    <div class="navbar bg-primary text-primary-content shadow-lg">
        <div class="flex-1">
            <a href="{{ route('home') }}" class="btn btn-ghost text-xl font-bold">Passaporte.io</a>
        </div>
        <div class="flex-none gap-2">
            @auth
                @if(auth()->user()->isOrganizer())
                    <a href="{{ route('admin.eventos.index') }}" class="btn btn-ghost btn-sm">Meus Eventos</a>
                @endif
                @if(auth()->user()->isParticipant())
                    <a href="{{ route('registrations.index') }}" class="btn btn-ghost btn-sm">Minhas Inscrições</a>
                @endif
                <span class="hidden sm:inline text-sm opacity-80">{{ auth()->user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-ghost btn-sm">Sair</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-ghost btn-sm">Entrar</a>
                <a href="{{ route('register') }}" class="btn btn-accent btn-sm">Cadastrar</a>
            @endauth
        </div>
    </div>

    <main class="container mx-auto px-4 py-8 max-w-6xl">
        @if(session('success'))
            <div role="alert" class="alert alert-success mb-6">
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div role="alert" class="alert alert-error mb-6">
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="footer footer-center p-6 bg-base-300 text-base-content mt-auto">
        <aside>
            <p>Passaporte.io &copy; {{ date('Y') }} — Plataforma de eventos e ingressos digitais</p>
        </aside>
    </footer>
</body>
</html>
