{{-- ================= STYLE ================= --}}
<style>
/* ================= TOPBAR ================= */
.topbar {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 70px;
    background: rgba(255, 255, 255, 0.9);
    backdrop-filter: blur(10px);
    border-bottom: 1px solid #eee;
    z-index: 1000;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}

/* ================= NAVBAR ================= */
.navbar {
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 30px;
}

/* ================= LOGO ================= */
.navbar-header {
    display: flex;
    align-items: center;
}

.navbar-brand {
    display: flex;
    align-items: center;
    gap: 12px;
    text-decoration: none;
}

/* LOGO IMAGE */
.navbar-brand img {
    height: 65px; /* BESAR TAPI MASIH MASUK */
    transition: 0.3s ease;
}

/* HOVER LOGO */
.navbar-brand:hover img {
    transform: scale(1.05);
}

/* TEXT LOGO */
.brand-text {
    font-size: 20px;
    font-weight: 700;
    color: #111;
    letter-spacing: 0.5px;
}

/* ================= USER BOX ================= */
.user-box {
    display: flex;
    align-items: center;
    gap: 15px;
    background: #f9fafb;
    padding: 8px 15px;
    border-radius: 50px;
    transition: 0.3s;
}

.user-box:hover {
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
}

/* PROFILE IMAGE */
.user-box img {
    border-radius: 50%;
    border: 2px solid #ddd;
    width: 38px;
    height: 38px;
    object-fit: cover;
}

/* USER INFO */
.user-info h6 {
    margin: 0;
    font-size: 14px;
    font-weight: 600;
    color: #222;
}

.user-info small {
    color: #888;
    font-size: 12px;
}

/* ================= LOGOUT ================= */
.logout-btn button {
    border: none;
    background: #ffecec;
    color: #e3342f;
    cursor: pointer;
    font-size: 13px;
    padding: 6px 10px;
    border-radius: 8px;
    transition: 0.3s;
}

.logout-btn button:hover {
    background: #e3342f;
    color: white;
}

/* ================= PAGE ================= */
.page-wrapper {
    margin-top: 70px;
}
</style>

{{-- ================= HTML ================= --}}
<header class="topbar">
    <nav class="navbar">

        {{-- LOGO --}}
        <div class="navbar-header">
            <a class="navbar-brand" href="{{ route('dashboard') }}">
                <img src="{{ asset('assets/images/logo.png') }}">
                <span class="brand-text">Smart Cashier</span>
            </a>
        </div>

        {{-- RIGHT --}}
        <div class="user-box">

            <img src="{{ asset('assets/images/users/profile.jpg') }}" width="35">

            {{-- LOGIC USER --}}
            <div class="user-info">
                <h6>{{ Auth::user()->name }}</h6>
                <small>{{ Auth::user()->role }}</small>
            </div>

            {{-- LOGOUT --}}
            <div class="logout-btn">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit">
                        <i class="mdi mdi-logout"></i> Logout
                    </button>
                </form>
            </div>

        </div>

    </nav>
</header>