<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        /* Custom Brand Colors (CSS Variables) */
        :root {
            --brand-color: #00e5ff; /* Cyan accent */
        }

        /* Smooth Dark Gradient Background */
        body {
            background: linear-gradient(135deg, #121619, #1a2229);
            min-height: 100vh;
            margin: 0;
            font-family: 'Poppins', sans-serif;
            color: #e0e0e0;
            padding: 40px 20px;
        }

        /* Custom Header Styling */
        .app-header {
            background: rgba(30, 35, 40, 0.4);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            padding: 15px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: -40px -20px 40px -20px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .brand h1 {
            margin: 0;
            font-size: 1.4em;
            color: var(--brand-color);
            letter-spacing: 1px;
        }

        .logo-icon { font-size: 1.8em; }
        .user-profile span { font-weight: 500; color: #bed1e3; }

        /* Dark Glassmorphism Panel */
        .glass-panel {
            background: rgba(30, 35, 40, 0.6);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(147, 174, 202, 0.2); 
            border-radius: 20px;
            padding: 30px;
            max-width: 950px;
            margin: 0 auto;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.5);
            animation: fadeIn 0.8s ease-out;
        }

        h2 { margin-top: 0; text-align: center; color: #bed1e3; }

        /* --- BUTTON NORMALIZATION & SEMANTIC COLORS --- */
        
        /* 1. Base Button - Fixes the size and alignment issues */
        .btn, a.btn {
            display: inline-flex; 
            align-items: center;
            justify-content: center;
            padding: 8px 16px;
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.3s ease;
            font-weight: 500;
            cursor: pointer;
            font-size: 0.9em;
            font-family: inherit;
            line-height: normal;
            box-sizing: border-box; 
            margin: 0; 
        }

        /* 2. Primary Button (Add/Save) - Cyan */
        .btn-primary, a.btn-primary {
            border: 1px solid var(--brand-color);
            color: var(--brand-color) !important;
            background: rgba(0, 229, 255, 0.05);
        }
        .btn-primary:hover, a.btn-primary:hover {
            background: var(--brand-color) !important;
            color: #121619 !important;
            box-shadow: 0 5px 15px rgba(0, 229, 255, 0.3);
        }

        /* 3. Info Button (View) - Blue */
        .btn-info, a.btn-info {
            border: 1px solid #4facfe;
            color: #4facfe !important;
            background: rgba(79, 172, 254, 0.05);
        }
        .btn-info:hover, a.btn-info:hover {
            background: #4facfe !important;
            color: #fff !important;
            box-shadow: 0 5px 15px rgba(79, 172, 254, 0.3);
        }

        /* 4. Warning Button (Edit) - Yellow/Amber */
        .btn-warning, a.btn-warning {
            border: 1px solid #f6d365;
            color: #f6d365 !important;
            background: rgba(246, 211, 101, 0.05);
        }
        .btn-warning:hover, a.btn-warning:hover {
            background: #f6d365 !important;
            color: #121619 !important;
            box-shadow: 0 5px 15px rgba(246, 211, 101, 0.3);
        }

        /* 5. Danger Button (Delete) - Red */
        .btn-danger, a.btn-danger {
            border: 1px solid #ff6b6b;
            color: #ff6b6b !important;
            background: rgba(255, 107, 107, 0.05);
        }
        .btn-danger:hover, a.btn-danger:hover {
            background: #ff6b6b !important;
            color: #fff !important;
            box-shadow: 0 5px 15px rgba(255, 107, 107, 0.3);
        }

        /* 6. Secondary Button (Cancel) - Grey */
        .btn-secondary {
            border: 1px solid rgba(255,255,255,0.4);
            color: #ccc !important;
            background: transparent;
        }
        .btn-secondary:hover {
            background: rgba(255,255,255,0.2) !important;
            color: #fff !important;
        }

        /* --- TABLE & FORMS --- */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: rgba(0, 0, 0, 0.2);
            border-radius: 10px;
            overflow: hidden;
        }

        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid rgba(147, 174, 202, 0.1);
        }
        th { background: rgba(0, 0, 0, 0.4); color: #93aeca; }

        tbody tr { transition: all 0.2s ease-in-out; }
        tbody tr:hover { background: rgba(147, 174, 202, 0.08); transform: scale(1.01); }

        td form { display: inline-block; margin: 0; }

        input {
            width: 100%; padding: 12px; border-radius: 8px;
            border: 1px solid rgba(147, 174, 202, 0.3);
            background: rgba(255, 255, 255, 0.05); 
            color: #ffffff !important; 
            transition: 0.3s; box-sizing: border-box;
        }
        input:focus {
            outline: none; border-color: var(--brand-color);
            box-shadow: 0 0 10px rgba(0, 229, 255, 0.2);
            background: rgba(255, 255, 255, 0.1);
        }

        /* Success Message Styling */
        .alert-success {
            background: rgba(136, 222, 176, 0.1);
            color: #88deb0;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid rgba(136, 222, 176, 0.3);
        }

        /* Modal Styling */
        .modal-overlay {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.6); backdrop-filter: blur(5px);
            display: none; justify-content: center; align-items: center;
            z-index: 1000; opacity: 0; transition: opacity 0.3s ease;
        }
        .modal-overlay.show { opacity: 1; }
        .modal-content { max-width: 400px; padding: 25px; text-align: center; }
        .modal-content h3 { color: #ff6b6b; margin-top: 0; }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

    <header class="app-header">
        <div class="brand">
            <span class="logo-icon">🎓</span> 
            <h1>SALUDO | Student Management System</h1> 
        </div>
        <div class="user-profile">
            <span>Admin User</span>
        </div>
    </header>

    <div class="glass-panel">
        @yield('content')
    </div>

    <div id="deleteModal" class="modal-overlay">
        <div class="glass-panel modal-content">
            <h3>Confirm Deletion</h3>
            <p style="color: #ccc; margin-bottom: 25px;">Are you sure you want to delete this student record? This action cannot be undone.</p>
            <div style="display: flex; gap: 10px; justify-content: center;">
                <button type="button" class="btn btn-secondary" onclick="closeModal()">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Yes, Delete</button>
            </div>
        </div>
    </div>

    <script>
        let formToSubmitId = null;

        function openModal(formId) {
            formToSubmitId = formId;
            const modal = document.getElementById('deleteModal');
            modal.style.display = 'flex';
            setTimeout(() => modal.classList.add('show'), 10); 
        }

        function closeModal() {
            const modal = document.getElementById('deleteModal');
            modal.classList.remove('show');
            setTimeout(() => modal.style.display = 'none', 300);
            formToSubmitId = null;
        }

        // 1. Submit form when "Yes, Delete" is clicked
        document.getElementById('confirmDeleteBtn').addEventListener('click', function() {
            if (formToSubmitId) {
                document.getElementById(formToSubmitId).submit();
            }
        });

        // 2. REFINEMENT: Close modal when clicking the dark background overlay
        document.getElementById('deleteModal').addEventListener('click', function(event) {
            // Check if the actual background was clicked, not the inner modal content
            if (event.target === this) { 
                closeModal();
            }
        });

        // 3. REFINEMENT: Close modal when pressing the "Escape" key
        document.addEventListener('keydown', function(event) {
            const modal = document.getElementById('deleteModal');
            if (event.key === "Escape" && modal.classList.contains('show')) {
                closeModal();
            }
        });
    </script>
</body>
</html>