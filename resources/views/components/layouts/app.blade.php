<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- DAte picker --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <title>{{ isset($title) ? $title . ' - ' . config('app.name') : 'Sistema UTOP' }}</title>
    {{-- Cropper.js --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.css" />

    {{-- Sortable.js --}}
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.1/Sortable.min.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body class="min-h-screen font-sans antialiased bg-base-200">

    {{-- NAVBAR mobile only - Sin color azul --}}
    <x-nav sticky class="lg:hidden bg-base-100 shadow-sm">
        <x-slot:brand>
            <div class="flex items-center gap-1 justify-center  mb-2">

                <div>
                    <img src="{{ asset('images/logo-utop.png') }}" alt="Logo UTOP" class="w-8 h-8 rounded-full" />
                </div>
                <div class="font-black text-2xl underline decoration-gray-400  decoration-[0.15rem]">U.T.O.P
                </div>
            </div>
        </x-slot:brand>
        <x-slot:actions>
            <label for="main-drawer" class="lg:hidden me-3">
                <x-icon name="o-bars-3" class="cursor-pointer" />
            </label>
        </x-slot:actions>
    </x-nav>

    {{-- MAIN --}}
    <x-main>
        {{-- SIDEBAR --}}
        <x-slot:sidebar drawer="main-drawer" collapsible class="bg-base-100 lg:bg-inherit">






            {{-- MENU --}}
            @auth
                <x-menu activate-by-route>


                    {{-- User Info --}}
                    @if (auth()->check())
                        {{-- Información del usuario con avatar dinámico --}}
                        <x-list-item :item="auth()->user()" no-separator no-hover class="-mx-2 !-my-2 rounded">



                            <x-slot:actions>
                                <x-slot:avatar>
                                    @php
                                        $inicial = strtoupper(
                                            mb_substr(auth()->user()->funcionario->primer_nombre, 0, 1) .
                                                mb_substr(auth()->user()->funcionario->primer_apellido, 0, 1),
                                        );
                                    @endphp
                                    <div
                                        class="flex items-center justify-center w-12 h-12 bg-primary text-white rounded-full font-semibold text-lg">
                                        {{ $inicial }}
                                    </div>
                                </x-slot:avatar>
                                <x-dropdown
                                    label="{{ auth()->user()->funcionario->primer_nombre }}
                                {{ auth()->user()->funcionario->primer_apellido }}
                                {{ auth()->user()->role->nombre_rol }}">

                                    <x-menu>
                                        <x-menu-item title="Theme" icon="o-beaker"
                                            @click="$dispatch('mary-toggle-theme')" />
                                        <x-menu-separator />

                                        {{-- Cerrar sesión --}}
                                        <x-menu-item title="Cerrar sesión" icon="o-arrow-right-start-on-rectangle"
                                            no-wire-navigate link="/logout" />




                                        {{-- Theme toggle --}}
                                        <x-theme-toggle class="hidden" />
                                    </x-menu>
                                </x-dropdown>
                            </x-slot:actions>
                        </x-list-item>

                        <x-menu-separator />
                    @endif
                    @if (auth()->user()->role->nombre_rol === 'Superadministrador')
                        {{-- Módulo de Gestión de Usuarios (español) para Superusuario --}}
                        <x-menu-sub title="Gestión de Usuarios" icon="o-user-group">
                            <x-menu-item title="Lista de Usuarios" icon="o-list-bullet" link="/users" />
                            <x-menu-item title="Nuevo Usuario" icon="o-plus-circle" link="/users/create" />
                        </x-menu-sub>
                    @endif

                    @if (auth()->user()->role->nombre_rol !== 'Usuario')
                        {{-- Menú Principal --}}
                        <x-menu-item title="Panel de Control" icon="o-chart-bar" link="/dashboard" />

                        {{-- Módulo de Funcionarios --}}
                        <x-menu-sub title="Funcionarios" icon="o-user-group">
                            <x-menu-item title="Lista de Funcionarios" icon="o-list-bullet" link="/funcionarios" />
                            <x-menu-item title="Nuevo Funcionario" icon="o-plus-circle" link="/funcionarios/create" />
                        </x-menu-sub>

                        {{-- Módulo de Cargos --}}
                        <x-menu-sub title="Gestión de Cargos" icon="o-briefcase">
                            <x-menu-item title="Lista de Cargos" icon="o-list-bullet" link="/cargos" />
                            <x-menu-item title="Nuevo Cargo" icon="o-plus-circle" link="/cargos/create" />
                        </x-menu-sub>

                        {{-- Módulo de Asignaciones --}}
                        <x-menu-sub title="Asignaciones" icon="o-user-plus">
                            <x-menu-item title="Lista de Asignaciones" icon="o-list-bullet" link="/asignaciones" />
                            <x-menu-item title="Nueva Asignación" icon="o-plus-circle" link="/asignaciones/create" />
                        </x-menu-sub>

                        <x-menu-sub title="Permisos y Bajas médicas" icon="o-user-minus">
                            <x-menu-item title="Lista de Permisos" icon="o-list-bullet" link="/permisos" />
                            <x-menu-item title="Solicitar Permiso" icon="o-plus-circle" link="/permisos/create" />
                        </x-menu-sub>

                        {{-- Módulo de Carga de archivos. --}}
                        <x-menu-sub title="Documentos" icon="o-folder-open">
                            <x-menu-item title="Lista de Documentos" icon="o-folder" link="/documentos" />
                            <x-menu-item title="Subir Documento" icon="o-document-plus" link="/documentos/create" />
                        </x-menu-sub>


                        {{-- Módulo de seguimiento y control de faltas disciplinarias. --}}
                        {{-- <x-menu-sub title="Faltas Disciplinarias" icon="o-exclamation-triangle">
                            <x-menu-item title="Lista de Faltas" icon="o-list-bullet" link="/faltas" />
                            <x-menu-item title="Registrar Falta" icon="o-plus-circle" link="/faltas/create" />
                            <x-menu-item title="Reportes" icon="o-document-chart-bar" link="/faltas/reportes" />
                        </x-menu-sub> --}}
                    @endif
                    {{-- Módulo de Permisos y Bajas médicas. --}}


                    {{-- Módulo de Control de Vacaciones y Licencias. --}}
                    {{-- <x-menu-sub title="Vacaciones y Licencias" icon="o-clipboard-document">
                        <x-menu-item title="Lista de Vacaciones" icon="o-list-bullet" link="/vacaciones" />
                        <x-menu-item title="Solicitar Vacación" icon="o-plus-circle" link="/vacaciones/create" />
                    </x-menu-sub> --}}

                    {{-- Módulo de Reasignación y Cambio de Destino. --}}

                    {{-- <x-menu-sub title="Reasignaciones" icon="o-arrows-right-left">
                        <x-menu-item title="Lista de Reasignaciones" icon="o-list-bullet" link="/reasignaciones" />
                        <x-menu-item title="Nueva Reasignación" icon="o-plus-circle" link="/reasignaciones/create" />
                    </x-menu-sub> --}}
                    {{-- Módulo de Reportes. --}}
                    {{-- <x-menu-sub title="Reportes" icon="o-chart-bar">
                        <x-menu-item title="Reportes Generales" icon="o-document-chart-bar" link="/reportes" />
                        <x-menu-item title="Reportes por Usuario" icon="o-user" link="/reportes/usuario" />
                    </x-menu-sub> --}}

                    {{-- Módulo del Rol usuario. --}}
                    @if (auth()->user()->role->nombre_rol == 'Usuario')
                        <x-menu-item title="Subir Documento" icon="o-document-plus" link="/documentos/create" />
                        <x-menu-item title="Solicitar Permiso" icon="o-plus-circle" link="/permisos/create" />
                    @endif


                </x-menu>
            @endauth
        </x-slot:sidebar>

        {{-- The `$slot` goes here --}}
        <x-slot:content>
            {{ $slot }}
        </x-slot:content>
    </x-main>

    {{-- TOAST area --}}
    <x-toast />


</body>

</html>
