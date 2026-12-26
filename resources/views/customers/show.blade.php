<!DOCTYPE html>
<html>
<<head>
    <title>Customer details</title>

<style>
            
    body {
        margin: 0;
        min-height: 100vh;
        padding-left: 270px;
        box-sizing: border-box;
        background: #f0dbbaec;
        font-family: Arial, sans-serif;
        color: #38291f;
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
            overflow: hidden;
            isolation: isolate;
            box-shadow: 8px 0 35px rgba(49, 32, 20, 0.2);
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
            letter-spacing: 0.5px;
        }

        .sidebar-link:hover,
        .sidebar-link.active {
            color: #f5e5b4;
            background: rgba(210, 176, 111, 0.16);
            box-shadow: inset 0 0 0 1px rgba(218, 188, 126, 0.25);
        }

        .sidebar::before {
            content: "";
            position: absolute;
            width: 280px;
            height: 280px;
            border-radius: 50%;
            background: radial-gradient(
                circle,
                rgba(224, 185, 105, 0.35) 0%,
                rgba(190, 145, 79, 0.15) 40%,
                transparent 70%
            );
            filter: blur(30px);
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
    
    /* ===== CUSTOMER GLASS CARD ===== */

.customer-card {
    max-width: 1100px;
    padding: 35px;
    margin: 35px auto;
    background: rgba(255, 250, 240, 0.48);
    backdrop-filter: blur(22px);
    -webkit-backdrop-filter: blur(22px);
    border: 1px solid rgba(198, 161, 91, 0.5);
    border-radius: 22px;
    box-shadow:
        0 15px 45px rgba(65, 43, 26, 0.08),
        inset 0 1px 0 rgba(255, 255, 255, 0.75);
}

.customer-card h2 {
    font-family: Georgia, serif;
    font-size: 30px;
    color: #8b6536;
    letter-spacing: 1px;
    margin-top: 0;
    margin-bottom: 30px;
}

.customer-details-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
}

.customer-detail {
    padding: 17px 20px;
    background: rgba(255, 255, 255, 0.35);
    border: 1px solid rgba(198, 161, 91, 0.2);
    border-radius: 13px;
}

.customer-detail strong {
    display: block;
    color: #9b7840;
    font-size: 11px;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    margin-bottom: 8px;
}

.customer-detail span {
    color: #38251b;
    font-size: 15px;
}

@media (max-width: 750px) {
    .customer-details-grid {
        grid-template-columns: 1fr;
    }
}
    
    
    
    /* ===== CUSTOMER PROFILE CARD ===== */

.customer-card {
    display: grid;
    grid-template-columns: 220px 1fr 1fr;
    gap: 35px;
    align-items: start;
    max-width: 1150px;
    margin: 45px auto;
    padding: 40px;
    background: rgba(255, 250, 240, 0.55);
    backdrop-filter: blur(22px);
    -webkit-backdrop-filter: blur(22px);
    border: 1px solid rgba(198, 161, 91, 0.5);
    border-radius: 24px;
    box-shadow: 0 15px 45px rgba(65, 43, 26, 0.1);
}

/* LEFT PROFILE */

.customer-profile {
    text-align: center;
    padding: 10px;
}

.customer-photo {
    width: 180px;
    height: 210px;
    margin: 0 auto 22px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(145deg, #e8d7b5, #c5a878);
    border: 2px solid #c6a15b;
    border-radius: 18px;
    box-shadow: 0 8px 22px rgba(65, 43, 26, 0.15);
}

.customer-photo i {
    font-style: normal;
    font-size: 75px;
}

.customer-photo i::before {
    content: "👤";
}

.customer-profile h2 {
    font-family: Georgia, serif;
    font-size: 25px;
    color: #38251b;
    margin: 0 0 8px;
}

.customer-id {
    display: block;
    color: #a17b43;
    font-size: 11px;
    letter-spacing: 2px;
    font-weight: bold;
    margin-bottom: 25px;
}

/* EDIT BUTTON */

.edit-customer-btn {
    display: inline-block;
    padding: 12px 20px;
    background: linear-gradient(135deg, #e9d49a, #c6a15b);
    color: #38251b;
    text-decoration: none;
    border-radius: 10px;
    font-weight: bold;
    transition: 0.3s;
}

.edit-customer-btn:hover {
    background: linear-gradient(135deg, #f5e8bd, #d6b66f);
    color: #38251b;
    transform: translateY(-2px);
}

/* INFORMATION COLUMNS */

.customer-info-column {
    padding: 10px 0;
}

.customer-info-column h3 {
    font-family: Georgia, serif;
    font-size: 23px;
    color: #8b6536;
    margin: 0 0 25px;
    padding-bottom: 14px;
    border-bottom: 1px solid rgba(198, 161, 91, 0.4);
}

.info-item {
    padding: 15px 16px;
    margin-bottom: 13px;
    background: rgba(255, 255, 255, 0.38);
    border: 1px solid rgba(198, 161, 91, 0.2);
    border-radius: 12px;
}

.info-item strong {
    display: block;
    color: #9b7840;
    font-size: 10px;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    margin-bottom: 7px;
}

.info-item span {
    display: block;
    color: #38251b;
    font-size: 14px;
    overflow-wrap: anywhere;
}

@media (max-width: 950px) {
    .customer-card {
        grid-template-columns: 1fr 1fr;
    }

    .customer-profile {
        grid-column: 1 / -1;
    }
}

@media (max-width: 600px) {
    .customer-card {
        grid-template-columns: 1fr;
        padding: 22px;
    }

    .customer-profile {
        grid-column: auto;
    }
}
   
/* ===== CUSTOMER PROJECTS SECTION ===== */

.projects-section {
    max-width: 1150px;
    margin: 50px auto;
    padding: 35px;
    background: rgba(255, 250, 240, 0.55);
    backdrop-filter: blur(22px);
    -webkit-backdrop-filter: blur(22px);
    border: 1px solid rgba(198, 161, 91, 0.5);
    border-radius: 22px;
    box-shadow: 0 15px 45px rgba(65, 43, 26, 0.08);
}

.projects-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 28px;
    gap: 20px;
}

.projects-header h2 {
    font-family: Georgia, serif;
    font-size: 29px;
    color: #8b6536;
    margin: 0 0 8px;
}

.projects-header p {
    color: #9b866b;
    font-size: 13px;
    margin: 0;
}

.add-project-btn {
    display: inline-block;
    padding: 13px 22px;
    background: linear-gradient(135deg, #e9d49a, #c6a15b);
    color: #38251b;
    text-decoration: none;
    border-radius: 10px;
    font-weight: bold;
    transition: 0.3s;
    white-space: nowrap;
}

.add-project-btn:hover {
    background: linear-gradient(135deg, #f5e8bd, #d6b66f);
    color: #38251b;
    transform: translateY(-2px);
}

.projects-table-wrapper {
    width: 100%;
    overflow-x: auto;
    border-radius: 13px;
}

.projects-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 1000px;
}

.projects-table thead {
    background: rgba(56, 37, 27, 0.95);
    color: #e9d49a;
}

.projects-table th {
    padding: 17px 14px;
    text-align: left;
    font-size: 11px;
    letter-spacing: 1px;
    text-transform: uppercase;
    white-space: nowrap;
}

.projects-table td {
    padding: 17px 14px;
    border-bottom: 1px solid rgba(198, 161, 91, 0.2);
    color: #493729;
    font-size: 13px;
    white-space: nowrap;
}

.projects-table tbody tr {
    transition: 0.25s;
}

.projects-table tbody tr:hover {
    background: rgba(224, 201, 155, 0.18);
}

.projects-table .project-name {
    font-weight: bold;
    color: #38251b;
}

.project-status {
    display: inline-block;
    padding: 6px 11px;
    border-radius: 20px;
    background: rgba(198, 161, 91, 0.2);
    color: #805c2e;
    font-size: 11px;
    font-weight: bold;
}

.project-actions {
    display: flex;
    align-items: center;
    gap: 10px;
}

.project-actions a {
    color: #98713b;
    text-decoration: none;
    font-weight: bold;
}

.project-actions a:hover {
    color: #38251b;
}

.project-actions form {
    margin: 0;
}

.project-actions button {
    border: none;
    background: transparent;
    color: #a34e3e;
    font-weight: bold;
    cursor: pointer;
    padding: 0;
}

.project-actions button:hover {
    color: #742d22;
}

.no-projects {
    padding: 30px;
    text-align: center;
    color: #9b866b;
    background: rgba(255, 255, 255, 0.3);
    border-radius: 13px;
}

@media (max-width: 700px) {
    .projects-section {
        padding: 20px;
    }

    .projects-header {
        align-items: flex-start;
        flex-direction: column;
    }
}

/* ===== LUXURY GOLD DIVIDER ===== */

.luxury-divider {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 18px;
    max-width: 1150px;
    margin: 35px auto;
}

.luxury-divider::before,
.luxury-divider::after {
    content: "";
    flex: 1;
    height: 1px;
    background: linear-gradient(
        to right,
        transparent,
        rgba(198, 161, 91, 0.75),
        rgba(198, 161, 91, 0.25)
    );
}

.luxury-divider::after {
    background: linear-gradient(
        to left,
        transparent,
        rgba(198, 161, 91, 0.75),
        rgba(198, 161, 91, 0.25)
    );
}

.luxury-divider span {
    color: #c6a15b;
    font-size: 20px;
    text-shadow: 0 2px 8px rgba(198, 161, 91, 0.35);
}

    </style>
</head>

<body>

<aside class="sidebar">
    <div class="sidebar-brand">
        CRM SYSTEM
    </div>

    <nav class="sidebar-menu">
        <a href="{{ route('customers.index') }}" class="sidebar-link active">
            Customers
        </a>

        <a href="{{ route('projects.index') }}" class="sidebar-link">
            Projects
        </a>
    </nav>
</aside>

    <h1>CRM</h1>

    <nav>
        <a href="{{ route('customers.index') }}">Customers</a> |
        <a href="{{ route('projects.index') }}">Projects</a>
    </nav>

 <div class="customer-card">

    <!-- LEFT SIDE: CUSTOMER PROFILE -->
    <div class="customer-profile">

        <div class="customer-photo">
            <i class="bi bi-person"></i>
        </div>

        <h2>{{ $customer->name }}</h2>

        <span class="customer-id">
            CLIENT #{{ str_pad($customer->id, 3, '0', STR_PAD_LEFT) }}
        </span>

        <a href="{{ route('customers.edit', $customer->id) }}" class="edit-customer-btn">
            <i class="bi bi-pencil-square"></i>
            Edit Customer
        </a>

    </div>


    <!-- MIDDLE COLUMN: CONTACT INFORMATION -->
    <div class="customer-info-column">

        <h3>Contact Information</h3>

        <div class="info-item">
            <strong>VAT</strong>
            <span>{{ $customer->vat ?: '—' }}</span>
        </div>

        <div class="info-item">
            <strong>Email Address</strong>
            <span>{{ $customer->email }}</span>
        </div>

        <div class="info-item">
            <strong>Phone Number</strong>
            <span>{{ $customer->phone ?: '—' }}</span>
        </div>

    </div>


    <!-- RIGHT COLUMN: ADDRESS INFORMATION -->
    <div class="customer-info-column">

        <h3>Address Details</h3>

        <div class="info-item">
            <strong>Street</strong>
            <span>{{ $customer->street ?: '—' }}</span>
        </div>

        <div class="info-item">
            <strong>Building Number</strong>
            <span>{{ $customer->building_number ?: '—' }}</span>
        </div>

        <div class="info-item">
            <strong>Flat Number</strong>
            <span>{{ $customer->flat_number ?: '—' }}</span>
        </div>

        <div class="info-item">
            <strong>Postcode</strong>
            <span>{{ $customer->postcode ?: '—' }}</span>
        </div>

        <div class="info-item">
            <strong>City</strong>
            <span>{{ $customer->city ?: '—' }}</span>
        </div>

    </div>

</div>
   
    <div class="luxury-divider">
    <span>✦</span>
</div>
   <div class="projects-section">

    <div class="projects-header">
        <div>
            <h2>Customer Projects</h2>
            <p>All projects assigned to this customer</p>
        </div>

        <a href="{{ route('projects.create', ['customer_id' => $customer->id]) }}"
           class="add-project-btn">
            + Add Project
        </a>
    </div>

    @if($customer->projects->count() > 0)

        <div class="projects-table-wrapper">

            <table class="projects-table">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Project Name</th>
                        <th>Deadline</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Status</th>
                        <th>Priority</th>
                        <th>Budget</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($customer->projects as $project)

                        <tr>
                            <td>#{{ $project->id }}</td>

                            <td class="project-name">
                                {{ $project->name }}
                            </td>

                            <td>{{ $project->deadline ?: '—' }}</td>

                            <td>{{ $project->start_date ?: '—' }}</td>

                            <td>{{ $project->end_date ?: '—' }}</td>

                            <td>
                                <span class="project-status">
                                    {{ $project->status }}
                                </span>
                            </td>

                            <td>{{ $project->priority }}</td>

                            <td>
                                {{ $project->budget !== null ? number_format($project->budget, 2) : '—' }}
                            </td>

                            <td class="project-actions">

                                <a href="{{ route('projects.show', $project->id) }}">
                                    View
                                </a>

                                <a href="{{ route('projects.edit', $project->id) }}">
                                    Edit
                                </a>

                                <form action="{{ route('projects.destroy', $project->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Are you sure you want to delete this project?');">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit">Delete</button>

                                </form>

                            </td>
                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    @else

        <p class="no-projects">
            This customer has no projects yet.
        </p>

    @endif

</div>

<script>
    const sidebar = document.querySelector('.sidebar');

    sidebar.addEventListener('mousemove', function(e) {
        const rect = sidebar.getBoundingClientRect();

        sidebar.style.setProperty('--mouse-x', (e.clientX - rect.left) + 'px');
        sidebar.style.setProperty('--mouse-y', (e.clientY - rect.top) + 'px');
    });

    sidebar.addEventListener('mouseleave', function() {
        sidebar.style.setProperty('--mouse-x', '-300px');
        sidebar.style.setProperty('--mouse-y', '-300px');
    });
</script>
</body>
</html>