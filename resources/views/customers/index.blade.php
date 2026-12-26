<!DOCTYPE html>
<html>
<head>
    <title>Customers</title>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
body {
    margin: 0;
    min-height: 100vh;
    background: #f0dbbaec;
    font-family: Arial, sans-serif;
    color: #38291f;
}
.page-content {
    margin-left: 250px;
    width: calc(100% - 250px);
    max-width: 1600px;
    padding: 40px;
    box-sizing: border-box;
}
/* ===== SIDEBAR ===== */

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

/* ===== MENU ===== */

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

/* ===== GOLDEN LIGHT EFFECT ===== */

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

/* ===== MAIN HEADINGS ===== */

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
    height: 2px;
    margin-top: 12px;
    background: linear-gradient(90deg, #c6a15b, rgba(198, 161, 91, 0));
}
/* ===== TABLE ===== */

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
    font-size: 15px;
    font-weight: 600;
    letter-spacing: 1.5px;
    text-transform: uppercase;

    border: none;
    border-bottom: 1px solid rgba(198, 161, 91, 0.10);
    border-right: 1px solid rgba(198, 161, 91, 0.15);
}

td {
    padding: 14px;
    color: #49372a;
    font-family: 'DM Sans', sans-serif;
    font-size: 13px;
    text-align: center;

    background: rgba(255, 250, 240, 0.35);

    border-bottom: 1px solid rgba(208, 169, 110, 0.50);
    border-right: 1px solid rgba(208, 169, 110, 0.22);

    transition: background 0.3s ease;
}

tr:last-child td {
    border-bottom: none;
}

tbody tr:hover td {
    background: rgba(198, 161, 91, 0.13);
}

/* ===== ADD CUSTOMER BUTTON ===== */

.add-customer-btn {
    position: relative;
    display: inline-flex;
    align-items: center;
    gap: 9px;
    padding: 9px 19px;
    border-radius: 12px;

    font-family: Georgia, serif;
    font-size: 13px;
    font-weight: 600;
    letter-spacing: 0.7px;
    text-decoration: none;

    background: rgba(223, 177, 91, 0.58);
    color: #52412a;

    border: 2px solid rgba(80, 42, 10, 0.65);

    box-shadow:
        0 5px 15px rgba(65, 43, 26, 0.20),
        inset 0 1px 1px rgba(255, 255, 255, 70.8);

    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);

    transition: all 0.35s ease;
}

.add-customer-btn:hover {
    transform: translateY(-3px);
    background: rgba(184, 153, 93, 0.65);
    color: #38251b;

    box-shadow:
        0 9px 25px rgba(65, 43, 26, 0.18),
        inset 0 1px 2px rgba(255, 255, 255, 0.9);
}

/* ===== LIQUID GLASS ACTION BUTTONS ===== */

.actions-cell {
    white-space: nowrap;
    text-align: center;
    width: 330px;
    min-width: 230px;
}

.actions-cell .glass-btn {
    padding: 10px 15px;
    margin: 6px;
    font-size: 12px;
}

.glass-btn {
    position: relative;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 9px 19px;
    margin: 3px;
    border-radius: 12px;

    font-family: Georgia, serif;
    font-size: 13px;
    font-weight: 600;
    letter-spacing: 0.7px;
    text-decoration: none;

    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);

    border: 1px solid rgba(255, 255, 255, 0.65);

    box-shadow:
        0 5px 15px rgba(65, 43, 26, 0.10),
        inset 0 1px 1px rgba(255, 255, 255, 0.8);

    overflow: hidden;
    isolation: isolate;

    transition: all 0.35s ease;
}

/* VIEW - Champagne Glass */

.glass-view {
    background: rgba(223, 186, 112, 0.47);
    color: #60451f;
}

/* EDIT - Beige Glass */

.glass-edit {
    background: rgba(228, 212, 186, 0.68);
    color: #49372a;
}

/* DELETE - Terracotta Glass */

.glass-delete {
    background: rgba(206, 100, 61, 0.4);
    color: #844c38;
    cursor: pointer;
}

/* Glass reflection */

.glass-btn::before {
    content: "";
    position: absolute;
    inset: 0;
    z-index: -1;

    background: linear-gradient(
        125deg,
        rgba(255, 255, 255, 0.65),
        transparent 40%,
        rgba(255, 255, 255, 0.12) 70%,
        transparent
    );

    opacity: 0.7;
    transition: opacity 0.35s ease;
}

/* Hover effect */

.glass-btn:hover {
    transform: translateY(-3px);
    box-shadow:
        0 9px 25px rgba(65, 43, 26, 0.18),
        inset 0 1px 2px rgba(255, 255, 255, 0.9);

    color: #38251b;
}

.glass-btn:hover::before {
    opacity: 1;
}

.glass-delete:hover {
    color: #713c2c;
}

/* ===== LUXURY CUSTOMERS TABLE CARD ===== */

.customers-table-card {
    width: 100%;
    padding: 0;
    box-sizing: border-box;

    background: transparent;
    border: none;
    border-radius: 0;
    box-shadow: none;

    backdrop-filter: none;
    -webkit-backdrop-filter: none;
}
</style>
 
</head>
<body>

    <div class="page-content">

 <!-- panel boczny  --> 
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

<h2 class="mb-4" style="margin-top: 10px;">Customers</h2>

  <div style="text-align: right; margin-top: 10px; margin-bottom: -40px;">
    <a href="{{ route('customers.create') }}" class="add-customer-btn">
    <i class="bi bi-feather"></i>
    Add Customer
</a>
</div>
    
    <br><br>

    <div class="customers-table-card">
    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>VAT</th>
            <th>Email</th>
            <th>Phone</th>
            <th>City</th>
            <th>Actions</th>
        </tr>

        @foreach($customers as $customer)
        <tr>
            <td>{{ $customer->id }}</td>
            <td>{{ $customer->name }}</td>
            <td>{{ $customer->vat }}</td>
            <td>{{ $customer->email }}</td>
            <td>{{ $customer->phone }}</td>
            <td>{{ $customer->city }}</td>

            <td class="actions-cell">

                <a href="{{ route('customers.show', $customer->id) }}"
                class="glass-btn glass-view">
                    View
                </a>

                <a href="{{ route('customers.edit', $customer->id) }}"
                class="glass-btn glass-edit">
                    Edit
                </a>

                <form action="{{ route('customers.destroy', $customer->id) }}"
                    method="POST"
                    style="display: inline;">
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="glass-btn glass-delete">
                        Delete
                    </button>
                </form>

            </td>
        </tr>
        @endforeach
     </div>
    </table>
<br>

<!-- <div style="text-align: right;">
    <a href="{{ route('customers.create') }}" class="add-customer-btn">
    <i class="bi bi-feather"></i>
    Add Customer
</a>
</div> -->


<script>
    const sidebar = document.querySelector('.sidebar');

    sidebar.addEventListener('mousemove', function(event) {
        // sprawdza położenie panelu
        const rect = sidebar.getBoundingClientRect();

        const x = event.clientX - rect.left;
        const y = event.clientY - rect.top;

        sidebar.style.setProperty('--mouse-x', x + 'px');
        sidebar.style.setProperty('--mouse-y', y + 'px');
    });
    // chowa poświatę, gdy mysz opuszcza panel
    sidebar.addEventListener('mouseleave', function() {
        sidebar.style.setProperty('--mouse-x', '-300px');
        sidebar.style.setProperty('--mouse-y', '-300px');
    });
</script>

</body>
</html>