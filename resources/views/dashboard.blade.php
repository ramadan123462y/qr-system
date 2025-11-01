<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Conference Dashboard</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html5-qrcode/2.3.8/html5-qrcode.min.js"></script>
    <link rel="stylesheet" href="{{ URL::asset('assets/dashboard/dashboard.css') }}">
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  </head>
  <body>
    <div class="container">
      <!-- Top Header with User Info -->
      <div class="top-header">
        <div class="user-welcome">
          <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
          <div>
            <div style="font-size: 16px;">Welcome, {{ auth()->user()->name }}</div>
            <div style="font-size: 13px; color: #64748b;">System Administrator</div>
          </div>
        </div>
        <form method="POST" action="{{ route('logout') }}" style="display: inline;">
          @csrf
          <button type="submit" class="btn-logout">
            <span>🚪</span>
            <span>Logout</span>
          </button>
        </form>
      </div>

      <div class="header">
        <h1>🎯 Conference Dashboard</h1>
        <p>Manage registrations, attendance, and sessions</p>
      </div>

      @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
      @endif

      @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
      @endif

      <div class="tabs">
        <button class="tab-btn active" onclick="showTab('registration')">
          📝 Registrations
        </button>
        <button class="tab-btn" onclick="showTab('attendance')">
          ✅ Attendance
        </button>
        <button class="tab-btn" onclick="showTab('sessions')">
          🏛️ Sessions
        </button>
        <button class="tab-btn" onclick="showTab('scanner')">
          📷 QR Scanner
        </button>
      </div>

      <!-- Tab: Registration -->
      @include('dashboard.sections.registration')

      <!-- Tab: Attendance -->
      @include('dashboard.sections.attendance')

      <!-- Tab: Sessions -->
      @include('dashboard.sections.sessions')

      <!-- Tab: Scanner -->
      @include('dashboard.sections.scanner')
    </div>

    <script src="{{ URL::asset('assets/dashboard/dashboard.js') }}"></script>

  </body>
</html>
