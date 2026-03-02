<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'CEEAC-PROTO-APP') }}</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('images/logo-ceeac.png') }}">
    <link rel="shortcut icon" href="{{ asset('images/logo-ceeac.png') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">

    @stack('styles')
</head>
<body>

@php
    /* ── Titre contextuel de la page dans la topbar ── */
    $pageTitle = match(true) {
        request()->routeIs('dashboard')           => 'Tableau de bord',
        request()->routeIs('demandes.create')     => 'Nouvelle demande',
        request()->routeIs('demandes.edit')       => 'Modifier la demande',
        request()->routeIs('demandes.show')       => 'Détail de la demande',
        request()->routeIs('demandes.*')          => 'Mes demandes',
        request()->routeIs('validations.historique') => 'Historique des validations',
        request()->routeIs('validations.*')       => 'Circuit de validation',
        request()->routeIs('fonctionnaires.create') => 'Nouveau fonctionnaire',
        request()->routeIs('fonctionnaires.edit')   => 'Modifier le fonctionnaire',
        request()->routeIs('fonctionnaires.*')    => 'Fonctionnaires',
        request()->routeIs('ayants-droit.*')      => 'Ayants droit',
        request()->routeIs('documents-joints.*')  => 'Documents',
        request()->routeIs('notifications.*')     => 'Notifications',
        request()->routeIs('users.*')             => 'Utilisateurs',
        request()->routeIs('roles.*')             => 'Rôles',
        request()->routeIs('permissions.*')       => 'Permissions',
        request()->routeIs('profile.*')           => 'Mon profil',
        default => config('app.name'),
    };

    /* ── Libellé du rôle principal de l'utilisateur ── */
    $userRole = Auth::user()->getRoleNames()->first() ?? '';
    $roleLabel = match($userRole) {
        'admin'               => 'Administrateur SI',
        'secretaire_general'  => 'Secrétaire Général',
        'directeur_protocole' => 'Dir. du Protocole',
        'chef_service'        => 'Chef de Service',
        'agent_protocole'     => 'Agent Protocole',
        'fonctionnaire'       => 'Fonctionnaire',
        default               => ucfirst(str_replace('_', ' ', $userRole)) ?: 'Utilisateur',
    };
@endphp

<!-- ═══════════════════════════════════════════
     OVERLAY (mobile — ferme le sidebar)
════════════════════════════════════════════ -->
<div id="sidebar-overlay"></div>

<!-- ═══════════════════════════════════════════
     SIDEBAR
════════════════════════════════════════════ -->
<aside id="sidebar" aria-label="Navigation principale">

    {{-- ── Brand ── --}}
    <div class="sidebar-brand">
        <div class="sidebar-brand-icon">
            <img src="{{ asset('images/logo-ceeac.png') }}"
                 alt="CEEAC"
                 style="width:36px;height:36px;object-fit:contain;filter:drop-shadow(0 1px 2px rgba(0,0,0,.4));">
        </div>
        <div class="sidebar-brand-text d-flex flex-column lh-1">
            <span style="font-weight:700;font-size:.95rem;letter-spacing:.04em;color:#fff;">CEEAC</span>
            <span style="font-size:.65rem;color:rgba(255,255,255,.55);letter-spacing:.06em;text-transform:uppercase;">Protocole</span>
        </div>
    </div>

    {{-- ── Navigation ── --}}
    <nav class="sidebar-nav">
        <ul class="list-unstyled mb-0">

            {{-- PRINCIPAL --}}
            <li class="sidebar-section-title">Principal</li>
            <li class="nav-item">
                <a href="{{ route('dashboard') }}"
                   class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                   title="Tableau de bord">
                    <i class="fas fa-tachometer-alt nav-icon"></i>
                    <span class="nav-label">Tableau de bord</span>
                </a>
            </li>

            {{-- DEMANDES --}}
            @canany(['demandes.index', 'demandes.create'])
            <li class="sidebar-section-title">Demandes</li>

            @can('demandes.index')
            <li class="nav-item">
                <a href="{{ route('demandes.index') }}"
                   class="sidebar-link {{ request()->routeIs('demandes.index') ? 'active' : '' }}"
                   title="Mes demandes">
                    <i class="fas fa-file-alt nav-icon"></i>
                    <span class="nav-label">Mes demandes</span>
                </a>
            </li>
            @endcan

            @can('demandes.create')
            <li class="nav-item">
                <a href="{{ route('demandes.create') }}"
                   class="sidebar-link {{ request()->routeIs('demandes.create') ? 'active' : '' }}"
                   title="Nouvelle demande">
                    <i class="fas fa-plus-circle nav-icon"></i>
                    <span class="nav-label">Nouvelle demande</span>
                </a>
            </li>
            @endcan
            @endcanany

            {{-- VALIDATION --}}
            @can('validations.index')
            <li class="sidebar-section-title">Validation</li>
            <li class="nav-item">
                <a href="{{ route('validations.index') }}"
                   class="sidebar-link {{ request()->routeIs('validations.index') ? 'active' : '' }}"
                   title="En attente">
                    <i class="fas fa-clock nav-icon"></i>
                    <span class="nav-label">En attente</span>
                    <span class="nav-badge" id="validations-badge" style="display:none">0</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('validations.historique') }}"
                   class="sidebar-link {{ request()->routeIs('validations.historique') ? 'active' : '' }}"
                   title="Historique">
                    <i class="fas fa-history nav-icon"></i>
                    <span class="nav-label">Historique</span>
                </a>
            </li>
            @endcan

            {{-- RÉPERTOIRE --}}
            @canany(['fonctionnaires.index', 'ayants-droit.index'])
            <li class="sidebar-section-title">Répertoire</li>

            @can('fonctionnaires.index')
            <li class="nav-item">
                <a href="{{ route('fonctionnaires.index') }}"
                   class="sidebar-link {{ request()->routeIs('fonctionnaires.*') ? 'active' : '' }}"
                   title="Fonctionnaires">
                    <i class="fas fa-user-tie nav-icon"></i>
                    <span class="nav-label">Fonctionnaires</span>
                </a>
            </li>
            @endcan

            @can('ayants-droit.index')
            <li class="nav-item">
                <a href="{{ route('ayants-droit.index') }}"
                   class="sidebar-link {{ request()->routeIs('ayants-droit.*') ? 'active' : '' }}"
                   title="Ayants droit">
                    <i class="fas fa-users nav-icon"></i>
                    <span class="nav-label">Ayants droit</span>
                </a>
            </li>
            @endcan
            @endcanany

            {{-- ADMINISTRATION --}}
            @can('admin.users')
            <li class="sidebar-section-title">Administration</li>
            <li class="nav-item">
                <a href="{{ route('users.index') }}"
                   class="sidebar-link {{ request()->routeIs('users.*') ? 'active' : '' }}"
                   title="Utilisateurs">
                    <i class="fas fa-users-cog nav-icon"></i>
                    <span class="nav-label">Utilisateurs</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('roles.index') }}"
                   class="sidebar-link {{ request()->routeIs('roles.*') ? 'active' : '' }}"
                   title="Rôles">
                    <i class="fas fa-user-shield nav-icon"></i>
                    <span class="nav-label">Rôles</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('permissions.index') }}"
                   class="sidebar-link {{ request()->routeIs('permissions.*') ? 'active' : '' }}"
                   title="Permissions">
                    <i class="fas fa-key nav-icon"></i>
                    <span class="nav-label">Permissions</span>
                </a>
            </li>
            @endcan

        </ul>
    </nav>

    {{-- ── Footer utilisateur ── --}}
    <div class="sidebar-footer">
        <div class="sidebar-user">
            <div class="sidebar-avatar">
                <i class="fas fa-user"></i>
            </div>
            <div class="sidebar-user-info">
                <div class="sidebar-user-name">{{ Auth::user()->name }}</div>
                <div class="sidebar-user-role">{{ $roleLabel }}</div>
            </div>
            <form method="POST" action="{{ route('logout') }}" class="sidebar-logout ms-auto">
                @csrf
                <button type="submit" class="btn btn-link p-0 sidebar-logout-btn" title="Déconnexion">
                    <i class="fas fa-sign-out-alt"></i>
                </button>
            </form>
        </div>
    </div>

</aside>

<!-- ═══════════════════════════════════════════
     MAIN WRAPPER
════════════════════════════════════════════ -->
<div id="main-wrapper">

    {{-- ── Topbar ── --}}
    <header id="topbar" class="no-print">
        <button class="topbar-toggle" id="sidebar-toggle" aria-label="Toggle sidebar">
            <i class="fas fa-bars"></i>
        </button>

        <span class="topbar-title d-none d-md-inline">{{ $pageTitle }}</span>

        <div class="topbar-right ms-auto">

            {{-- Notification bell --}}
            <div class="dropdown">
                <button class="topbar-icon-btn position-relative"
                        data-bs-toggle="dropdown" aria-expanded="false"
                        aria-label="Notifications">
                    <i class="fas fa-bell"></i>
                    <span class="topbar-badge" id="notifications-count" style="display:none">0</span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end notification-dropdown shadow">
                    <li>
                        <h6 class="dropdown-header d-flex justify-content-between align-items-center">
                            <span><i class="fas fa-bell me-1"></i>Notifications</span>
                            <a href="{{ route('notifications.index') }}" class="text-primary small">Tout voir</a>
                        </h6>
                    </li>
                    <li><hr class="dropdown-divider m-0"></li>
                    <div id="notifications-list" style="max-height:300px;overflow-y:auto;">
                        <li><span class="dropdown-item-text text-muted small">Chargement…</span></li>
                    </div>
                    <li><hr class="dropdown-divider m-0"></li>
                    <li>
                        <a class="dropdown-item text-center small py-2" href="#" id="mark-all-read">
                            <i class="fas fa-check-double me-1"></i>Marquer tout comme lu
                        </a>
                    </li>
                </ul>
            </div>

            {{-- Profile dropdown --}}
            <div class="dropdown ms-1">
                <button class="topbar-user-btn" data-bs-toggle="dropdown" aria-expanded="false">
                    <div class="topbar-avatar">
                        <i class="fas fa-user"></i>
                    </div>
                    <span class="d-none d-lg-inline topbar-username">{{ Auth::user()->name }}</span>
                    <i class="fas fa-chevron-down small ms-1 d-none d-lg-inline text-muted"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow">
                    <li class="dropdown-header">
                        <strong>{{ Auth::user()->name }}</strong><br>
                        <small class="text-muted">{{ Auth::user()->email }}</small>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <a class="dropdown-item" href="{{ route('profile.edit') }}">
                            <i class="fas fa-user-cog me-2 text-muted"></i>Mon profil
                        </a>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger">
                                <i class="fas fa-sign-out-alt me-2"></i>Déconnexion
                            </button>
                        </form>
                    </li>
                </ul>
            </div>

        </div>
    </header>

    {{-- ── Flash messages ── --}}
    <div id="page-content">
        <div id="flash-messages">
            @foreach(['success' => ['check-circle','success'], 'error' => ['exclamation-circle','danger'], 'warning' => ['exclamation-triangle','warning'], 'info' => ['info-circle','info']] as $type => [$icon, $class])
                @if(session($type))
                <div class="alert alert-{{ $class }} alert-dismissible fade show" role="alert">
                    <i class="fas fa-{{ $icon }} me-2"></i>{{ session($type) }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif
            @endforeach
        </div>

        {{ $slot }}
    </div>

</div>{{-- #main-wrapper --}}

<!-- ═══════════════════════════════════════════
     SCRIPTS
════════════════════════════════════════════ -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="{{ asset('js/app.js') }}"></script>

<script>
(function () {
    'use strict';

    /* ── Sidebar toggle ─────────────────────────── */
    const sidebar      = document.getElementById('sidebar');
    const mainWrapper  = document.getElementById('main-wrapper');
    const overlay      = document.getElementById('sidebar-overlay');
    const toggleBtn    = document.getElementById('sidebar-toggle');
    const COLLAPSED_KEY = 'ceeac_sidebar_collapsed';
    const BREAKPOINT    = 992; // px

    function isDesktop() { return window.innerWidth >= BREAKPOINT; }

    function collapse()  { sidebar.classList.add('sidebar-collapsed'); mainWrapper.classList.add('sidebar-expanded-content'); }
    function expand()    { sidebar.classList.remove('sidebar-collapsed'); mainWrapper.classList.remove('sidebar-expanded-content'); }
    function openMobile()  { sidebar.classList.add('sidebar-open'); overlay.classList.add('show'); }
    function closeMobile() { sidebar.classList.remove('sidebar-open'); overlay.classList.remove('show'); }

    // Restore desktop state from localStorage
    if (isDesktop() && localStorage.getItem(COLLAPSED_KEY) === '1') collapse();

    toggleBtn.addEventListener('click', function () {
        if (isDesktop()) {
            const now = sidebar.classList.toggle('sidebar-collapsed');
            mainWrapper.classList.toggle('sidebar-expanded-content', now);
            localStorage.setItem(COLLAPSED_KEY, now ? '1' : '0');
        } else {
            if (sidebar.classList.contains('sidebar-open')) closeMobile();
            else openMobile();
        }
    });

    overlay.addEventListener('click', closeMobile);

    // On resize: enforce correct state
    window.addEventListener('resize', function () {
        if (isDesktop()) {
            closeMobile();
            if (localStorage.getItem(COLLAPSED_KEY) === '1') collapse(); else expand();
        } else {
            expand(); // reset desktop collapse on mobile
        }
    });

    /* ── Notifications ──────────────────────────── */
    function loadNotifications() {
        fetch('{{ route("api.notifications.count") }}')
            .then(r => r.json())
            .then(data => {
                const badge = document.getElementById('notifications-count');
                const sidebarBadge = document.getElementById('validations-badge');
                if (data.count > 0) {
                    badge.textContent = data.count > 99 ? '99+' : data.count;
                    badge.style.display = 'inline-flex';
                } else {
                    badge.style.display = 'none';
                }
            })
            .catch(() => {});

        fetch('{{ route("api.notifications.recent") }}')
            .then(r => r.json())
            .then(data => {
                const list = document.getElementById('notifications-list');
                list.innerHTML = '';
                if (!data.length) {
                    list.innerHTML = '<li><span class="dropdown-item-text text-muted small py-2 d-block text-center"><i class="fas fa-bell-slash me-1"></i>Aucune notification</span></li>';
                    return;
                }
                data.forEach(n => {
                    const li = document.createElement('li');
                    li.innerHTML = `
                        <a class="dropdown-item py-2 ${n.lu ? '' : 'fw-semibold'}" href="#">
                            <div class="d-flex align-items-start gap-2">
                                <i class="${getNotifIcon(n.type)} mt-1 flex-shrink-0"></i>
                                <div>
                                    <div class="small">${n.titre}</div>
                                    <div class="text-muted" style="font-size:.75rem">${n.message}</div>
                                </div>
                            </div>
                        </a>`;
                    list.appendChild(li);
                });
            })
            .catch(() => {});
    }

    function getNotifIcon(type) {
        const map = {
            demande_soumise: 'fas fa-paper-plane text-primary',
            demande_validee: 'fas fa-check-circle text-success',
            demande_rejetee: 'fas fa-times-circle text-danger',
            document_genere: 'fas fa-file-alt text-info',
            rappel:          'fas fa-bell text-warning',
            systeme:         'fas fa-cog text-secondary',
        };
        return map[type] || 'fas fa-info-circle text-muted';
    }

    document.getElementById('mark-all-read').addEventListener('click', function (e) {
        e.preventDefault();
        fetch('{{ route("notifications.toutes-lues") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Content-Type': 'application/json',
            }
        })
        .then(r => r.json())
        .then(d => { if (d.success) loadNotifications(); })
        .catch(() => {});
    });

    document.addEventListener('DOMContentLoaded', function () {
        loadNotifications();
        setInterval(loadNotifications, 30000);

        // Activate Bootstrap tooltips on all [title] elements inside the sidebar
        document.querySelectorAll('#sidebar .sidebar-link[title]').forEach(el => {
            new bootstrap.Tooltip(el, { placement: 'right', trigger: 'hover' });
        });
    });
})();
</script>

@stack('scripts')
</body>
</html>
