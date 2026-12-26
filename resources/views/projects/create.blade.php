<!DOCTYPE html>
<html>
<head>
    <title>Add Project</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">

<style>
    * {
        box-sizing: border-box;
    }

    body {
        margin: 0;
        min-height: 100vh;
        background: #f0dbba;
        font-family: 'DM Sans', sans-serif;
        color: #38291f;
    }

    .sidebar {
        position: fixed;
        top: 0;
        left: 0;
        width: 250px;
        height: 100vh;
        padding: 35px 20px;
        background: linear-gradient(160deg, #211711, #39251c, #17120e);
        color: #f3e3b7;
        box-shadow: 8px 0 35px rgba(49, 32, 20, 0.2);
        overflow: hidden;
        isolation: isolate;
    }

    .sidebar-brand {
        font-family: Georgia, serif;
        font-size: 22px;
        font-weight: bold;
        letter-spacing: 3px;
        margin-bottom: 45px;
        color: #e9cc87;
    }

    .sidebar-menu {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .sidebar-link {
        color: #c8b69d;
        text-decoration: none;
        padding: 14px 16px;
        border-radius: 12px;
        transition: 0.3s;
    }

    .sidebar-link:hover,
    .sidebar-link.active {
        color: #f5e5b4;
        background: rgba(210, 176, 111, 0.16);
    }

    .sidebar::before {
        content: "";
        position: absolute;
        width: 250px;
        height: 250px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(198, 161, 91, 0.35), transparent 70%);
        filter: blur(25px);
        pointer-events: none;
        left: var(--mouse-x, -300px);
        top: var(--mouse-y, -300px);
        transform: translate(-50%, -50%);
        z-index: -1;
    }

    .sidebar::after {
        content: "";
        position: absolute;
        left: 0;
        bottom: 0;
        width: 100%;
        height: 260px;
        background-image: url("https://i.pinimg.com/736x/17/b1/ee/17b1ee89207d5bec02e7fe351e4a989f.jpg");
        background-size: cover;
        background-position: center;
        opacity: 0.65;
        filter: blur(2px);
        -webkit-mask-image: linear-gradient(to top, black, transparent);
        mask-image: linear-gradient(to top, black, transparent);
        pointer-events: none;
        z-index: 0;
    }

    .sidebar > * {
        position: relative;
        z-index: 1;
    }

    .main-content {
        margin-left: 250px;
        padding: 45px;
    }

    h1 {
        font-family: 'Cormorant Garamond', Georgia, serif;
        font-size: 38px;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        color: #38251b;
        margin-top: 0;
        margin-bottom: 8px;
    }

    .subtitle {
        color: #8a7159;
        font-size: 13px;
        margin-bottom: 30px;
    }

    .form-card {
        max-width: 950px;
        padding: 35px;
        background: rgba(255, 250, 240, 0.55);
        border: 1px solid rgba(198, 161, 91, 0.55);
        border-radius: 20px;
        box-shadow: 0 15px 45px rgba(65, 43, 26, 0.10);
        backdrop-filter: blur(12px);
    }

    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 22px 28px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .form-group.full {
        grid-column: 1 / -1;
    }

    label {
        font-size: 12px;
        font-weight: 600;
        letter-spacing: 1px;
        text-transform: uppercase;
        color: #80613a;
    }

    input,
    select,
    textarea {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid rgba(166, 127, 70, 0.45);
        border-radius: 9px;
        background: rgba(255, 252, 245, 0.75);
        color: #49372a;
        font-family: 'DM Sans', sans-serif;
        font-size: 13px;
        outline: none;
        transition: 0.3s;
    }

    input:focus,
    select:focus,
    textarea:focus {
        border-color: #b58b45;
        box-shadow: 0 0 0 3px rgba(198, 161, 91, 0.15);
    }

    textarea {
        resize: vertical;
        min-height: 110px;
    }

    .form-actions {
        display: flex;
        gap: 14px;
        margin-top: 30px;
    }

    .save-btn,
    .back-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 11px 22px;
        border-radius: 10px;
        font-family: Georgia, serif;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        transition: 0.3s;
    }

    .save-btn {
        background: rgba(148, 114, 45, 0.47);
        color: #60451f;
        border: 1px solid rgba(80, 42, 10, 0.55);
    }

    .back-btn {
        background: rgba(111, 76, 52, 0.12);
        color: #513525;
        border: 1px solid rgba(111, 76, 52, 0.45);
    }

    .save-btn:hover,
    .back-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 7px 18px rgba(65, 43, 26, 0.15);
    }

    @media (max-width: 850px) {
        .main-content {
            margin-left: 250px;
            padding: 25px;
        }

        .form-grid {
            grid-template-columns: 1fr;
        }

        .form-group.full {
            grid-column: auto;
        }
    }
</style>
</head>

<body>

<aside class="sidebar">
    <div class="sidebar-brand">CRM SYSTEM</div>

    <nav class="sidebar-menu">
        <a href="{{ route('customers.index') }}" class="sidebar-link">Customers</a>
        <a href="{{ route('projects.index') }}" class="sidebar-link active">Projects</a>
    </nav>
</aside>

<div class="main-content">

    <h1>Add New Project</h1>
    <p class="subtitle">Create and manage a new project in your CRM system.</p>

    <div class="form-card">

        <form action="{{ route('projects.store') }}" method="POST">
            @csrf

            <div class="form-grid">

                <div class="form-group">
                    <label>Customer</label>
                    <select name="customer_id" required>
                        <option value="">Select customer</option>
                        @foreach($customers as $customer)
                            <option value="{{ $customer->id }}"
                                {{ $selectedCustomer == $customer->id ? 'selected' : '' }}>
                                {{ $customer->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Project Name</label>
                    <input type="text" name="name" required>
                </div>

                <div class="form-group">
                    <label>Deadline</label>
                    <input type="date" name="deadline">
                </div>

                <div class="form-group">
                    <label>Start Date</label>
                    <input type="date" name="start_date">
                </div>

                <div class="form-group">
                    <label>End Date</label>
                    <input type="date" name="end_date">
                </div>

                <div class="form-group">
                    <label>Status</label>
                    <select name="status" required>
                        <option value="New">New</option>
                        <option value="In Progress">In Progress</option>
                        <option value="Completed">Completed</option>
                        <option value="On Hold">On Hold</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Priority</label>
                    <select name="priority" required>
                        <option value="Low">Low</option>
                        <option value="Normal" selected>Normal</option>
                        <option value="High">High</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Budget</label>
                    <input type="number" name="budget" step="0.01" min="0">
                </div>

                <div class="form-group full">
                    <label>Description</label>
                    <textarea name="description" rows="5"></textarea>
                </div>

            </div>

            <div class="form-actions">
                <button type="submit" class="save-btn">
                    <i class="bi bi-check-circle"></i>
                    Save Project
                </button>

                <a href="{{ route('projects.index') }}" class="back-btn">
                    <i class="bi bi-arrow-left"></i>
                    Back to Projects
                </a>
            </div>

        </form>

    </div>
</div>

<script>
    const sidebar = document.querySelector('.sidebar');

    sidebar.addEventListener('mousemove', function(event) {
        const rect = sidebar.getBoundingClientRect();
        sidebar.style.setProperty('--mouse-x', (event.clientX - rect.left) + 'px');
        sidebar.style.setProperty('--mouse-y', (event.clientY - rect.top) + 'px');
    });

    sidebar.addEventListener('mouseleave', function() {
        sidebar.style.setProperty('--mouse-x', '-300px');
        sidebar.style.setProperty('--mouse-y', '-300px');
    });
</script>

</body>
</html>