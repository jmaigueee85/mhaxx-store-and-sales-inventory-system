<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mhaxx Store - Sales and Inventory System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #6366f1;
            --primary-dark: #4f46e5;
            --secondary: #8b5cf6;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --dark: #1f2937;
            --gray-50: #f9fafb;
            --gray-100: #f3f4f6;
            --gray-200: #e5e7eb;
            --gray-300: #d1d5db;
            --gray-400: #9ca3af;
            --gray-600: #4b5563;
            --gray-700: #374151;
            --gray-800: #1f2937;
            --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            --shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
            --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            --shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            --shadow-2xl: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: #f8fafc;
        }
        
        .premium-sidebar {
            background: linear-gradient(180deg, #ffffff 0%, #f8fafc 50%, #fafbff 100%);
            min-height: 100vh;
            box-shadow: 12px 0 40px rgba(99, 102, 241, 0.12);
            position: fixed;
            top: 0;
            left: 0;
            width: 300px;
            z-index: 1000;
            transition: all 0.3s ease;
            border-right: 1px solid rgba(99, 102, 241, 0.1);
            overflow: hidden;
        }

        .premium-sidebar::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(99, 102, 241, 0.08) 0%, transparent 50%);
            pointer-events: none;
        }

        .premium-sidebar::after {
            content: '';
            position: absolute;
            bottom: -20%;
            right: -20%;
            width: 80%;
            height: 80%;
            background: radial-gradient(circle, rgba(139, 92, 246, 0.06) 0%, transparent 50%);
            pointer-events: none;
        }

        .premium-sidebar-header {
            padding: 2.5rem 2.25rem;
            border-bottom: 1px solid rgba(99, 102, 241, 0.08);
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.05), rgba(139, 92, 246, 0.05));
            position: relative;
            z-index: 1;
        }

        .premium-sidebar-logo {
            display: flex;
            align-items: center;
            gap: 1.1rem;
            font-size: 1.55rem;
            font-weight: 800;
            color: var(--primary);
            text-decoration: none;
            position: relative;
            z-index: 1;
        }

        .premium-sidebar-logo i {
            font-size: 2.25rem;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            filter: drop-shadow(0 6px 16px rgba(99, 102, 241, 0.4));
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-5px);
            }
        }

        .premium-nav {
            padding: 2rem 1.5rem;
            position: relative;
            z-index: 1;
        }

        .nav-section {
            margin-bottom: 1.25rem;
            padding: 0 0.75rem;
        }

        .nav-section-title {
            font-size: 0.75rem;
            font-weight: 800;
            color: var(--gray-400);
            text-transform: uppercase;
            letter-spacing: 0.12em;
            margin-bottom: 0.75rem;
            padding-left: 0.75rem;
        }

        .premium-nav-link {
            display: flex;
            align-items: center;
            gap: 1.1rem;
            padding: 1rem 1.5rem;
            margin: 0.5rem 0;
            border-radius: 16px;
            color: var(--gray-600);
            text-decoration: none;
            font-weight: 700;
            font-size: 0.98rem;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .premium-nav-link::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 4px;
            background: linear-gradient(180deg, var(--primary), var(--secondary));
            border-radius: 0 4px 4px 0;
            opacity: 0;
            transform: scaleY(0);
            transition: all 0.3s ease;
        }

        .premium-nav-link i {
            font-size: 1.25rem;
            width: 28px;
            text-align: center;
            transition: all 0.3s ease;
        }

        .premium-nav-link:hover {
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.12), rgba(139, 92, 246, 0.12));
            color: var(--primary);
            transform: translateX(6px);
        }

        .premium-nav-link:hover::before {
            opacity: 1;
            transform: scaleY(1);
        }

        .premium-nav-link:hover i {
            transform: scale(1.15);
        }

        .premium-nav-link.active {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            box-shadow: 0 10px 30px rgba(99, 102, 241, 0.45);
            transform: translateX(6px);
        }

        .premium-nav-link.active::before {
            opacity: 1;
            transform: scaleY(1);
        }

        .premium-nav-link.active i {
            filter: drop-shadow(0 2px 8px rgba(0, 0, 0, 0.2));
        }
        
        .premium-topbar {
            background: white;
            box-shadow: 0 4px 20px rgba(99, 102, 241, 0.1);
            padding: 1.2rem 2.5rem;
            position: fixed;
            top: 0;
            left: 300px;
            right: 0;
            z-index: 999;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid rgba(99, 102, 241, 0.08);
        }
        
        .premium-topbar-user {
            display: flex;
            align-items: center;
            gap: 1.25rem;
        }
        
        .premium-topbar-avatar {
            width: 52px;
            height: 52px;
            border-radius: 18px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 800;
            font-size: 1.35rem;
            box-shadow: 0 8px 20px rgba(99, 102, 241, 0.35);
            transition: all 0.3s ease;
        }

        .premium-topbar-avatar:hover {
            transform: scale(1.05) rotate(5deg);
            box-shadow: 0 12px 28px rgba(99, 102, 241, 0.45);
        }

        .premium-topbar-username {
            font-weight: 800;
            color: var(--dark);
            font-size: 1.05rem;
        }

        .premium-logout-btn {
            display: flex;
            align-items: center;
            gap: 0.625rem;
            padding: 0.75rem 1.5rem;
            border-radius: 14px;
            border: 2px solid rgba(239, 68, 68, 0.2);
            background: rgba(239, 68, 68, 0.05);
            color: var(--danger);
            font-weight: 700;
            font-size: 0.95rem;
            text-decoration: none;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .premium-logout-btn:hover {
            background: linear-gradient(135deg, var(--danger), #dc2626);
            color: white;
            border-color: transparent;
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(239, 68, 68, 0.4);
        }
        
        .main-content {
            margin-left: 300px;
            margin-top: 0;
            padding: 6.75rem 2.25rem 2.25rem 2.25rem;
            min-height: 100vh;
        }
        
        @media (max-width: 1024px) {
            .premium-sidebar {
                transform: translateX(-100%);
            }
            .premium-sidebar.open {
                transform: translateX(0);
            }
            .premium-topbar {
                left: 0;
            }
            .main-content {
                margin-left: 0;
            }
        }
        
        .card {
            border: none;
            border-radius: 20px;
            box-shadow: var(--shadow-md);
            transition: all 0.3s ease;
        }
        
        .card:hover {
            box-shadow: var(--shadow-xl);
            transform: translateY(-2px);
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border: none;
            border-radius: 12px;
            padding: 0.75rem 1.75rem;
            font-weight: 700;
            box-shadow: 0 4px 15px rgba(99, 102, 241, 0.4);
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(99, 102, 241, 0.5);
        }
        
        .table {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: var(--shadow-md);
        }
        
        thead {
            background: linear-gradient(135deg, var(--gray-50), var(--gray-100));
        }
        
        th {
            font-weight: 700;
            color: var(--gray-600);
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 0.05em;
            padding: 1.25rem 1.5rem;
        }
        
        td {
            padding: 1.25rem 1.5rem;
            font-weight: 500;
            color: var(--gray-700);
        }
        
        tbody tr {
            transition: all 0.2s ease;
        }
        
        tbody tr:hover {
            background: linear-gradient(90deg, rgba(99, 102, 241, 0.05), rgba(139, 92, 246, 0.05));
        }
    </style>
</head>
<body>
