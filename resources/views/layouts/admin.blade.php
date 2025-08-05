<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600&display=swap" rel="stylesheet">

    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom Admin CSS -->
    <link href="{{ asset('css/admin.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body>

    {{-- Grid: Sidebar and Main --}}
    <div class="sidebar">
        <div class="sidebar-header">
            <h2>Shepherd Animal Clinic</h2>
            <br>
             <span>Dashboard</span>
            <br>
            <br>
            <div class="sidebar-nav">
        <div class="nav-item" data-section="pet-records">
            <i class="fas fa-paw"></i>
            <span>Pet Records</span>
        </div>
        <div class="nav-item active" data-section="appointments">
            <i class="fas fa-tachometer-alt"></i>
            <span>Appointments</span>
        </div>
        
    </div>
</div>
        </div>
        {{-- Add nav items if needed later --}}
    </div>

    <div class="main-content">

        {{-- Admin User Header --}}
       

        {{-- Page Content --}}
        <div class="content p-4">
            @yield('content')
        </div>

    </div>

    <!-- Bootstrap JS Bundle -->

    <!-- Font Awesome for icons -->
    <!-- <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>-->

    <!--<i class="fas fa-check"></i> -->

    <!-- Custom Admin JS -->
    <script src="{{ asset('js/admin.js') }}"></script>

    @stack('scripts')

</body>
</html>
