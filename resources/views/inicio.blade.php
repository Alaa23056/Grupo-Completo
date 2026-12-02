<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grupo Completo</title>
    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
</head>
<body>

    <header>
        <h1>Grupo Completo</h1>

        <nav>
            <a href="/">Inicio</a>
            <a href="#actividades">Actividades</a>
            <a href="#">Iniciar sesión</a>
            <a href="#">Registrarse</a>
        </nav>
    </header>

    <main>
        <section class="bienvenida">
            <h2>Encuentra tu próxima actividad</h2>

            <p>Organiza actividades, conoce gente y completa tu grupo.</p>

            <a href="#actividades" class="boton">Ver actividades</a>
        </section>

        <section id="actividades">
    <h2>Actividades disponibles</h2>

    <div class="lista-actividades">
        @forelse ($actividades as $actividad)

            <article class="actividad">
                <h3>{{ $actividad->titulo }}</h3>

                <p>{{ $actividad->descripcion }}</p>
                <p>Fecha: {{ $actividad->fecha }}</p>
                <p>Hora: {{ $actividad->hora }}</p>
                <p>Lugar: {{ $actividad->lugar }}</p>
                <p>Precio: {{ $actividad->precio }} €</p>

                <p>Plazas disponibles:
                    {{ $actividad->plazasDisponibles() }}
                    de {{ $actividad->plazas_totales }}
                </p>
            </article>

        @empty
            <p>No hay actividades disponibles.</p>
        @endforelse
    </div>
</section>
    </main>

    <footer>
        <p>Grupo Completo - 2026</p>
    </footer>

</body>
</html>