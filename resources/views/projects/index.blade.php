<!DOCTYPE html>
<html>
<head>
    <title>Projects</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<style>
   body {
    margin: 0;
    min-height: 100vh;
    background: #f0dbbaec;
    font-family: Arial, sans-serif;
    color: #38291f;
    }
    
    .main-content {
        margin-left: 250px;
        width: calc(100% - 250px);
        padding: 40px;
        box-sizing: border-box;
        overflow-x: auto;
    }
    
   h1, h2 {
    font-family: 'Cormorant Garamond', Georgia, serif;
    color: #38251b;
    }

    h2 {
        font-size: 36px;
        font-weight: 600;
        letter-spacing: 1.5px;
        margin-bottom: 25px;
        line-height: 1.1;
        text-transform: uppercase;
        position: relative;
        display: inline-block;
    }

    h2::after {
        content: "";
        display: block;
        width: 160px;
        height: 3px;
        margin-top: 6px;
        background: linear-gradient(90deg, #c6a15b, rgba(198, 161, 91, 0));
    }
    table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        background: rgba(255, 250, 240, 0.65);
        border: 1px solid rgba(198, 161, 91, 0.55);
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 15px 45px rgba(65, 43, 26, 0.08);
    }

    th {
        background: rgba(160, 136, 89, 0.42);

        color: #9b7840;

        padding: 15px 11px;
        text-align: center;

        font-family: 'Cormorant Garamond', Georgia, serif;
        font-size: 13px;
        font-weight: 600;
        letter-spacing: 1.5px;
        text-transform: uppercase;

        border: none;
        border-bottom: 1px solid rgba(198, 161, 91, 0.10);
        border-right: 1px solid rgba(198, 161, 91, 0.15);
    }
    /* table data */
    td {
        padding: 14px;
        color: #49372a;
        border-bottom: 1px solid rgba(208, 169, 110, 0.50);
        font-size: 13px;
        border-right: 1px solid rgba(208, 169, 110, 0.22);
    }
/* komorki znajdujace sie w ostanim wierszu tabeli  */
    tr:last-child td {
        border-bottom: none;
    }
/* caly wiersz w tabeli przy najechaniu myszką */
    tbody tr:hover td {
        background: rgba(198, 161, 91, 0.13);
        transition: 0.3s;
    }

/* ACTION BUTTONS */

.actions {
    white-space: nowrap;
    text-align: center;
}

.action-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 7px 13px;
    margin: 3px;
    border-radius: 8px;
    border: 1px solid rgba(139, 103, 55, 0.55);
    background: rgba(255, 250, 240, 0.55);
    font-size: 12px;
    font-weight: 700;
    text-decoration: none;
    cursor: pointer;
    transition: all 0.3s ease;
}

.view-btn {
    color: #75551f;
    background: rgba(198, 161, 91, 0.22);
    border-color: rgba(198, 161, 91, 0.75);
}

.edit-btn {
    color: #513525;
    background: rgba(111, 76, 52, 0.16);
    border-color: rgba(111, 76, 52, 0.55);
}

.delete-btn {
    color: #a52e28;
    background: rgba(185, 55, 45, 0.13);
    border-color: rgba(185, 55, 45, 0.65);
}

.action-btn:hover {
    transform: translateY(-2px);
    background: rgba(223, 186, 112, 0.25);
    box-shadow: 0 4px 12px rgba(65, 43, 26, 0.12);
}

.actions form {
    display: inline-block;
}

   .sidebar {
    position: fixed;
    top: 0;
    left: 0;
    width: 250px;
    height: 100vh;
    padding: 35px 20px;
    box-sizing: border-box;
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
        background: radial-gradient(
            circle,
            rgba(129, 49, 241, 0.35) 0%,
            rgba(153, 80, 235, 0.15) 40%,
            transparent 70%
        );
        filter: blur(25px);
        pointer-events: none;
        left: var(--mouse-x, -300px);
        top: var(--mouse-y, -300px);
        transform: translate(-50%, -50%);
        z-index: -1;
    }

/* ===== ADD PROJECT BUTTON ===== */

.add-project-btn {
    position: relative;
    display: inline-flex;
    gap: 8px;
    align-items: center;
    justify-content: center;
    padding: 11px 24px;
    border-radius: 12px;

    font-family: Georgia, serif;
    font-size: 15px;
    font-weight: 600;
    letter-spacing: 0.9px;
    text-decoration: none;

    background: rgba(44, 27, 2, 0.47);
    color: #ffe6c0;

    border: 2px solid rgba(80, 42, 10, 0.65);

    box-shadow:
        0 5px 15px rgba(65, 43, 26, 0.10),
        inset 0 1px 1px rgba(255, 255, 255, 0.8);

    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);

    transition: all 0.35s ease;
}

.add-project-btn:hover {
    transform: translateY(-3px);
    background: rgba(223, 186, 112, 0.65);
    color: #38251b;

    box-shadow:
        0 9px 25px rgba(65, 43, 26, 0.18),
        inset 0 1px 2px rgba(255, 255, 255, 0.9);
}

/* ===== LUXURY CHEETAH FADE ===== */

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
    background-repeat: no-repeat;

    opacity: 0.65;
    filter: blur(2px);

    -webkit-mask-image: linear-gradient(
        to top,
        rgba(0, 0, 0, 1) 0%,
        rgba(0, 0, 0, 0.8) 35%,
        rgba(0, 0, 0, 0.3) 70%,
        transparent 100%
    );

    mask-image: linear-gradient(
        to top,
        rgba(0, 0, 0, 1) 0%,
        rgba(0, 0, 0, 0.8) 35%,
        rgba(0, 0, 0, 0.3) 70%,
        transparent 100%
    );

    pointer-events: none;
    z-index: 0;
}

.sidebar > * {
    position: relative;
    z-index: 1;
}
   

.priority-badge {
    display: block;
    width: fit-content;
    margin: 0 auto;
    min-width: 82px;
    padding: 7px 13px;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 1.2px;
    text-align: center;
    border: 1px solid transparent;
    transition: all 0.3s ease;
}

.project-status {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    font-family: 'DM Sans', sans-serif;
    font-size: 12px;
    font-weight: 600;
    letter-spacing: 1.1px;
    white-space: nowrap;
}

.status-dot {
    width: 9px;
    height: 9px;
    border-radius: 50%;
    display: inline-block;
    box-shadow: 0 0 9px currentColor;
}

.status-in-progress {
    color: #b58a36;
}

.status-in-progress .status-dot {
    background: #d6a83f;
}

.status-completed {
    color: #56804b;
}

.status-completed .status-dot {
    background: #75a968;
}

.status-pending {
    color: #a17b68;
}

.status-pending .status-dot {
    background: #c49a82;
}

.priority-badge:hover {
    transform: translateY(-2px);
}

.status-on-hold {
    color: #806b91;
}

.status-on-hold .status-dot {
    background: #a58bb8;
}

.priority-high {
    color: #a93630;
    background: rgba(201, 75, 67, 0.14);
    border-color: rgba(201, 75, 67, 0.4);
    box-shadow: 0 3px 10px rgba(201, 75, 67, 0.12);
}

.priority-normal,
.priority-medium {
    color: #8a641c;
    background: rgba(230, 184, 74, 0.18);
    border-color: rgba(194, 148, 48, 0.45);
    box-shadow: 0 3px 10px rgba(194, 148, 48, 0.12);
}

.priority-low {
    color: #47733e;
    background: rgba(107, 155, 98, 0.16);
    border-color: rgba(107, 155, 98, 0.4);
    box-shadow: 0 3px 10px rgba(107, 155, 98, 0.12);
}


</style>
</head>
<body>

    

  <aside class="sidebar">
    <div class="sidebar-brand">
        CRM SYSTEM
    </div>

    <nav class="sidebar-menu">
        <a href="{{ route('customers.index') }}" class="sidebar-link">
            Customers
        </a>

        <a href="{{ route('projects.index') }}" class="sidebar-link active">
            Projects
        </a>
    </nav>
</aside>
 <div class="main-content">
   <h2>Projects</h2>

   

    <div style="text-align: right; margin-top: 10px; margin-bottom: 15px;">
    <a href="{{ route('projects.create') }}" class="add-project-btn">
        <i class="bi bi-cup-hot"></i>
        Add Project
    </a>
</div>

<table>

   
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Customer</th>
            <th>Deadline</th>
            <th>Start Date</th>
            <th>End Date</th>
            <th>Status</th>
            <th>Priority</th>
            <th>Budget</th>
            <th>Description</th>
            <th>Actions</th>
        </tr>

        @foreach($projects as $project)
        <tr>
            <td>{{ $project->id }}</td>
            <td>{{ $project->name }}</td>
            <td>{{ $project->customer->name }}</td>
            <td style="font-weight: 700;">{{ $project->deadline }}</td>
            <td>{{ $project->start_date }}</td>
            <td>{{ $project->end_date }}</td>
            <td>
                <span class="project-status status-{{ strtolower(str_replace(' ', '-', $project->status)) }}">
                    <span class="status-dot"></span>
                    {{ strtoupper($project->status) }}
                </span>
            </td>
            <td>
                <span class="priority-badge priority-{{ strtolower($project->priority) }}">
                    {{ strtoupper($project->priority) }}
                </span>
            </td>
            <td>{{ $project->budget }}</td>
            <td>{{ $project->description }}</td>

           <td class="actions">
                 <a class="action-btn view-btn" href="{{ route('projects.show', $project->id) }}">View</a>

                <a class="action-btn edit-btn" href="{{ route('projects.edit', $project->id) }}">Edit</a>

                <form action="{{ route('projects.destroy', $project->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button class="action-btn delete-btn" type="submit">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach

    </table>

    <br>


</div>
    <script>
    const sidebar = document.querySelector('.sidebar');

    sidebar.addEventListener('mousemove', function(event) {
        const rect = sidebar.getBoundingClientRect();

        const x = event.clientX - rect.left;
        const y = event.clientY - rect.top;

        sidebar.style.setProperty('--mouse-x', x + 'px');
        sidebar.style.setProperty('--mouse-y', y + 'px');
    });

    sidebar.addEventListener('mouseleave', function() {
        sidebar.style.setProperty('--mouse-x', '-300px');
        sidebar.style.setProperty('--mouse-y', '-300px');
    });
</script>
</body>
</html>