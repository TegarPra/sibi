<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - {{ env('APP_NAME') }}</title>

    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            background: #f5f6fa;
            color: #222;
            min-height: 100vh;
        }

        .appbar {
            height: 64px;
            background: #0d47a1;
            color: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 18px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.18);
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .appbar-title {
            font-size: 20px;
            font-weight: bold;
        }

        .logout-button {
            background: transparent;
            border: none;
            color: white;
            cursor: pointer;
            display: flex;
            align-items: center;
        }

        .logout-button .material-symbols-rounded {
            font-size: 26px;
        }

        .container {
            max-width: 960px;
            margin: 0 auto;
            padding: 16px;
            padding-bottom: 100px;
        }

        .admin-card {
            background: linear-gradient(135deg, #0d47a1, #1976d2);
            border-radius: 15px;
            padding: 16px;
            display: flex;
            align-items: center;
            margin-bottom: 16px;
            color: white;
        }

        .admin-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: white;
            color: #0d47a1;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 28px;
            font-weight: bold;
            margin-right: 15px;
            flex-shrink: 0;
        }

        .admin-name {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 6px;
        }

        .admin-badge {
            display: inline-block;
            background: orange;
            color: white;
            font-size: 12px;
            font-weight: bold;
            padding: 4px 10px;
            border-radius: 20px;
        }

        .stats-row {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
            margin-bottom: 20px;
        }

        .stat-card {
            background: white;
            border-radius: 10px;
            padding: 12px;
            text-align: center;
            box-shadow: 0 3px 8px rgba(0,0,0,0.12);
        }

        .stat-card .material-symbols-rounded {
            font-size: 30px;
            margin-bottom: 6px;
        }

        .stat-value {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 4px;
        }

        .stat-title {
            font-size: 11px;
            color: #666;
        }

        .blue {
            color: #1976d2;
        }

        .orange {
            color: orange;
        }

        .green {
            color: green;
        }

        .section-title {
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 18px 0 12px;
            font-size: 18px;
            font-weight: bold;
        }

        .section-title .material-symbols-rounded {
            color: #1976d2;
        }

        .user-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .user-card {
            background: white;
            border-radius: 8px;
            padding: 12px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 6px rgba(0,0,0,0.10);
        }

        .user-left {
            display: flex;
            align-items: center;
            min-width: 0;
        }

        .user-avatar {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            color: white;
            display: flex;
            justify-content: center;
            align-items: center;
            font-weight: bold;
            margin-right: 12px;
            flex-shrink: 0;
        }

        .avatar-admin {
            background: orange;
        }

        .avatar-user {
            background: #1976d2;
        }

        .user-info {
            min-width: 0;
        }

        .user-name-row {
            display: flex;
            align-items: center;
            gap: 6px;
            flex-wrap: wrap;
        }

        .user-name {
            font-weight: bold;
            font-size: 15px;
            max-width: 260px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .me-badge {
            background: #dff5e3;
            color: green;
            font-size: 10px;
            padding: 3px 7px;
            border-radius: 10px;
        }

        .user-email {
            font-size: 13px;
            color: #555;
            margin-top: 3px;
        }

        .created-by {
            font-size: 12px;
            color: #777;
            margin-top: 3px;
        }

        .user-right {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-left: 10px;
        }

        .role-badge {
            font-size: 12px;
            font-weight: bold;
            padding: 6px 10px;
            border-radius: 20px;
            white-space: nowrap;
        }

        .role-admin {
            background: #fff1d6;
            color: #e67e00;
        }

        .role-user {
            background: #dcecff;
            color: #0d47a1;
        }

        .delete-button {
            border: none;
            background: transparent;
            color: red;
            cursor: pointer;
            display: flex;
            align-items: center;
        }

        .delete-button .material-symbols-rounded {
            font-size: 22px;
        }

        .empty-user {
            text-align: center;
            color: #777;
            padding: 32px 0;
            background: white;
            border-radius: 8px;
        }

        .fab {
            position: fixed;
            right: 22px;
            bottom: 22px;
            background: orange;
            color: white;
            border: none;
            border-radius: 28px;
            padding: 14px 18px;
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: bold;
            cursor: pointer;
            box-shadow: 0 6px 16px rgba(0,0,0,0.25);
        }

        .fab .material-symbols-rounded {
            font-size: 24px;
        }

        .alert {
            padding: 12px 14px;
            border-radius: 10px;
            margin-bottom: 14px;
            color: white;
            font-size: 14px;
        }

        .alert-success {
            background: #2e7d32;
        }

        .alert-error {
            background: #d32f2f;
        }

        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.45);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 100;
            padding: 20px;
        }

        .modal-overlay.active {
            display: flex;
        }

        .modal-box {
            background: white;
            width: 100%;
            max-width: 420px;
            border-radius: 12px;
            padding: 20px;
            max-height: 90vh;
            overflow-y: auto;
        }

        .modal-title {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 16px;
        }

        .modal-title .material-symbols-rounded {
            color: orange;
        }

        .form-group {
            margin-bottom: 14px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            margin-bottom: 6px;
            color: #444;
        }

        .form-input {
            width: 100%;
            height: 46px;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 0 12px;
            font-size: 14px;
            outline: none;
        }

        .form-input:focus {
            border-color: #1976d2;
        }

        .modal-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 18px;
        }

        .btn-cancel {
            border: none;
            background: #eee;
            color: #333;
            padding: 10px 16px;
            border-radius: 8px;
            cursor: pointer;
        }

        .btn-submit {
            border: none;
            background: orange;
            color: white;
            padding: 10px 16px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
        }

        @media (max-width: 640px) {
            .stats-row {
                grid-template-columns: repeat(3, 1fr);
            }

            .stat-value {
                font-size: 20px;
            }

            .user-card {
                align-items: flex-start;
            }

            .user-right {
                flex-direction: column;
                align-items: flex-end;
            }

            .user-name {
                max-width: 150px;
            }

            .fab span:last-child {
                display: none;
            }

            .fab {
                border-radius: 50%;
                width: 58px;
                height: 58px;
                justify-content: center;
                padding: 0;
            }
        }
    </style>
</head>
<body>

    <div class="appbar">
        <div class="appbar-title">Admin Dashboard</div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout-button">
                <span class="material-symbols-rounded">logout</span>
            </button>
        </form>
    </div>

    <div class="container">

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-error">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="admin-card">
            <div class="admin-avatar">
                {{ strtoupper(substr($admin->name, 0, 1)) }}
            </div>

            <div>
                <div class="admin-name">{{ $admin->name }}</div>
                <div class="admin-badge">SUPER ADMIN</div>
            </div>
        </div>

        <div class="stats-row">
            <div class="stat-card">
                <span class="material-symbols-rounded blue">people</span>
                <div class="stat-value blue">{{ $statistics['total_users'] ?? 0 }}</div>
                <div class="stat-title">Total Users</div>
            </div>

            <div class="stat-card">
                <span class="material-symbols-rounded orange">admin_panel_settings</span>
                <div class="stat-value orange">{{ $statistics['total_admins'] ?? 0 }}</div>
                <div class="stat-title">Admin</div>
            </div>

            <div class="stat-card">
                <span class="material-symbols-rounded green">person</span>
                <div class="stat-value green">{{ $statistics['total_regular_users'] ?? 0 }}</div>
                <div class="stat-title">User</div>
            </div>
        </div>

        <div class="section-title">
            <span class="material-symbols-rounded">list</span>
            <span>Daftar Semua User</span>
        </div>

        <div class="user-list">
            @forelse($users as $user)
                @php
                    $isMe = $user['id'] == auth()->id();
                    $isAdmin = $user['role'] === 'admin';
                @endphp

                <div class="user-card">
                    <div class="user-left">
                        <div class="user-avatar {{ $isAdmin ? 'avatar-admin' : 'avatar-user' }}">
                            {{ strtoupper(substr($user['name'], 0, 1)) }}
                        </div>

                        <div class="user-info">
                            <div class="user-name-row">
                                <div class="user-name">{{ $user['name'] }}</div>

                                @if($isMe)
                                    <span class="me-badge">Anda</span>
                                @endif
                            </div>

                            <div class="user-email">{{ $user['email'] }}</div>

                            @if(!empty($user['created_by_name']))
                                <div class="created-by">
                                    Dibuat oleh: {{ $user['created_by_name'] }}
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="user-right">
                        <span class="role-badge {{ $isAdmin ? 'role-admin' : 'role-user' }}">
                            {{ strtoupper($user['role']) }}
                        </span>

                        @if(!$isMe)
                            <form action="{{ route('admin.user.delete', $user['id']) }}" method="POST" onsubmit="return confirmDelete('{{ $user['name'] }}')">
                                @csrf
                                <button type="submit" class="delete-button">
                                    <span class="material-symbols-rounded">delete</span>
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @empty
                <div class="empty-user">
                    Belum ada user
                </div>
            @endforelse
        </div>
    </div>

    <button class="fab" onclick="openModal()">
        <span class="material-symbols-rounded">admin_panel_settings</span>
        <span>Tambah Admin</span>
    </button>

    <div class="modal-overlay" id="addAdminModal">
        <div class="modal-box">
            <div class="modal-title">
                <span class="material-symbols-rounded">admin_panel_settings</span>
                <span>Tambah Admin Baru</span>
            </div>

            <form action="{{ route('admin.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="name" class="form-input" placeholder="Nama Lengkap" required>
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" class="form-input" placeholder="Email" required>
                </div>

                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" class="form-input" placeholder="Username" required>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" class="form-input" placeholder="Password" required>
                </div>

                <div class="form-group">
                    <label>No. HP</label>
                    <input type="text" name="phone" class="form-input" placeholder="Nomor HP">
                </div>

                <div class="modal-actions">
                    <button type="button" class="btn-cancel" onclick="closeModal()">Batal</button>
                    <button type="submit" class="btn-submit">Tambah</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openModal() {
            document.getElementById('addAdminModal').classList.add('active');
        }

        function closeModal() {
            document.getElementById('addAdminModal').classList.remove('active');
        }

        function confirmDelete(name) {
            return confirm('Yakin ingin menghapus user "' + name + '"?');
        }

        document.getElementById('addAdminModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });
    </script>

</body>
</html>