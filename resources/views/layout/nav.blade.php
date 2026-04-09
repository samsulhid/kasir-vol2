{{-- ================= STYLE ================= --}}
<style>
/* ================= SIDEBAR ================= */
.left-sidebar {
    width: 260px;
    background: #ffffff;
    position: fixed;
    height: 100%;
    border-right: 1px solid #eee;
    box-shadow: 2px 0 10px rgba(0,0,0,0.04);
}

/* SCROLL */
.scroll-sidebar {
    overflow-y: auto;
    height: 100%;
    padding: 15px 10px;
}

/* LIST */
.sidebar-nav ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

/* ITEM */
.sidebar-item {
    margin-bottom: 8px;
}

/* LINK */
.sidebar-link {
    display: flex;
    align-items: center;
    padding: 12px 16px;
    color: #444;
    text-decoration: none;
    border-radius: 12px;
    transition: all 0.25s ease;
}

/* ICON */
.sidebar-link i {
    margin-right: 12px;
    font-size: 20px;
    transition: 0.3s;
}

/* TEXT */
.hide-menu {
    font-size: 14px;
    font-weight: 500;
}

/* HOVER EFFECT */
.sidebar-link:hover {
    background: linear-gradient(135deg, #eef2ff, #f5f7ff);
    color: #4f46e5;
    transform: translateX(5px);
}

.sidebar-link:hover i {
    transform: scale(1.1);
}

/* ACTIVE MENU */
.sidebar-link.active {
    background: linear-gradient(135deg, #4f46e5, #6366f1);
    color: white;
    box-shadow: 0 4px 12px rgba(79,70,229,0.3);
}

.sidebar-link.active i {
    color: white;
}

/* SCROLL BAR (BIAR BAGUS) */
.scroll-sidebar::-webkit-scrollbar {
    width: 6px;
}

.scroll-sidebar::-webkit-scrollbar-thumb {
    background: #ddd;
    border-radius: 10px;
}
</style>

{{-- ================= HTML ================= --}}
<aside class="left-sidebar" data-sidebarbg="skin6">
    <div class="scroll-sidebar">
        <nav class="sidebar-nav">
            <ul id="sidebarnav">

                {{-- Dashboard --}}
                <li class="sidebar-item">
                    <a class="sidebar-link" href="{{ route('dashboard') }}">
                        <i class="mdi mdi-view-dashboard"></i>
                        <span class="hide-menu">Dashboard</span>
                    </a>
                </li>

                {{-- Product --}}
                <li class="sidebar-item">
                    <a class="sidebar-link" href="{{ route('products.index') }}">
                        <i class="mdi mdi-store"></i>
                        <span class="hide-menu">Product</span>
                    </a>
                </li>

                {{-- Penjualan --}}
                <li class="sidebar-item">
                    <a class="sidebar-link" href="{{ route('pembelians.index') }}">
                        <i class="mdi mdi-cart"></i>
                        <span class="hide-menu">Penjualan</span>
                    </a>
                </li>

                {{-- ================= LOGIC ================= --}}
                @if (Auth::user()->role == 'admin')
                <li class="sidebar-item">
                    <a class="sidebar-link" href="{{ route('users.index') }}">
                        <i class="mdi mdi-account-network"></i>
                        <span class="hide-menu">User</span>
                    </a>
                </li>
                @endif

            </ul>
        </nav>
    </div>
</aside>