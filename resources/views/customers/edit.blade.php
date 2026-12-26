<!DOCTYPE html>
<html>
<head>
    <title>Edit Customer</title>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Cormorant+Garamond:wght@500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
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
            background: linear-gradient(160deg, #211711, #39251c, #17120e);
            color: #f3e3b7;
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
        }

        .sidebar-link:hover,
        .sidebar-link.active {
            color: #f5e5b4;
            background: rgba(210, 176, 111, 0.16);
        }

        .page-content {
            margin-left: 250px;
            width: calc(100% - 250px);
            padding: 45px;
        }

        h1 {
            font-family: 'Cormorant Garamond', Georgia, serif;
            font-size: 32px;
            font-weight: 900;
            color: #38251b;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-bottom: 30px;
        }

        .form-card {
            max-width: 1000px;
            margin: 0 auto;
            padding: 40px;
            background: rgba(255, 250, 240, 0.48);
            backdrop-filter: blur(22px);
            border: 1px solid rgba(198, 161, 91, 0.55);
            border-radius: 22px;
            box-shadow: 0 15px 45px rgba(65, 43, 26, 0.08);
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 24px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 9px;
        }

        .form-group.full {
            grid-column: 1 / -1;
        }

        label {
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: #80613a;
        }

        input {
            width: 100%;
            padding: 14px 16px;
            border: 1px solid rgba(174, 139, 86, 0.35);
            border-radius: 12px;
            background: rgba(255, 252, 245, 0.75);
            color: #49372a;
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            outline: none;
            transition: 0.3s;
        }

        input:focus {
            border-color: #b58b45;
            box-shadow: 0 0 0 3px rgba(198, 161, 91, 0.15);
            background: #fffaf0;
        }

        .form-buttons {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-top: 35px;
            flex-wrap: wrap;
        }

        .save-btn {
            padding: 14px 30px;
            border: none;
            border-radius: 14px;
            background: linear-gradient(135deg, #e9d49a, #c6a15b);
            color: #38251b;
            font-family: Georgia, serif;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            box-shadow: 0 7px 20px rgba(111, 79, 37, 0.2);
            transition: 0.3s;
        }

        .save-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 28px rgba(111, 79, 37, 0.3);
        }

        .back-btn {
            padding: 13px 25px;
            border: 1px solid rgba(174, 139, 86, 0.4);
            border-radius: 14px;
            color: #60451f;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: 0.3s;
        }

        .back-btn:hover {
            background: rgba(198, 161, 91, 0.15);
            color: #38251b;
        }

        .error-message {
            color: #a33b2c;
            font-size: 12px;
        }

        @media (max-width: 800px) {
            .sidebar {
                width: 190px;
            }

            .page-content {
                margin-left: 190px;
                width: calc(100% - 190px);
                padding: 25px;
            }

            .form-card {
                padding: 25px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }
        }

        .sidebar::before {
        content: "";
        position: absolute;
        inset: 0;
        background: radial-gradient(
            220px circle at var(--mouse-x, -300px) var(--mouse-y, -300px),
            rgba(218, 180, 105, 0.28),
            transparent 70%
        );
        pointer-events: none;
        z-index: 0;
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

    <main class="page-content">

        <h1>Edit Customer</h1>

        <div class="form-card">

            <form action="{{ route('customers.update', $customer->id) }}" method="POST">

                @csrf
                @method('PUT')

                <div class="form-grid">

                    <div class="form-group">
                        <label>Customer Name</label>
                        <input type="text" name="name"
                               value="{{ old('name', $customer->name) }}" required>
                        @error('name')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>VAT Number</label>
                        <input type="text" name="vat"
                               value="{{ old('vat', $customer->vat) }}">
                        @error('vat')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email"
                               value="{{ old('email', $customer->email) }}" required>
                        @error('email')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Phone</label>
                        <input type="text" name="phone"
                               value="{{ old('phone', $customer->phone) }}">
                        @error('phone')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Street</label>
                        <input type="text" name="street"
                               value="{{ old('street', $customer->street) }}">
                    </div>

                    <div class="form-group">
                        <label>Building Number</label>
                        <input type="text" name="building_number"
                               value="{{ old('building_number', $customer->building_number) }}">
                    </div>

                    <div class="form-group">
                        <label>Flat Number</label>
                        <input type="text" name="flat_number"
                               value="{{ old('flat_number', $customer->flat_number) }}">
                    </div>

                    <div class="form-group">
                        <label>Postcode</label>
                        <input type="text" name="postcode"
                               value="{{ old('postcode', $customer->postcode) }}">
                    </div>

                    <div class="form-group">
                        <label>City</label>
                        <input type="text" name="city"
                               value="{{ old('city', $customer->city) }}">
                    </div>

                </div>

                <div class="form-buttons">

                    <button type="submit" class="save-btn">
                        Save Changes
                    </button>

                    <a href="{{ route('customers.index') }}" class="back-btn">
                        Back to Customers
                    </a>

                </div>

            </form>

        </div>

    </main>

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