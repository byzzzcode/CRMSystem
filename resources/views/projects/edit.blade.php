<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Project</title>

    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: #f0dbba;
            font-family: 'Montserrat', Arial, sans-serif;
            color: #38291f;
        }

        .main-content {
            margin-left: 250px;
            width: calc(100% - 250px);
            padding: 55px 65px;
        }

        .page-heading {
            margin-bottom: 35px;
        }

        .page-heading h1 {
            font-family: 'Cormorant Garamond', Georgia, serif;
            font-size: 42px;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin: 0;
            color: #38251b;
        }

        .page-heading h1::after {
            content: "";
            display: block;
            width: 170px;
            height: 3px;
            margin-top: 8px;
            background: linear-gradient(90deg, #c6a15b, transparent);
        }

        .form-card {
            max-width: 1050px;
            padding: 40px;
            background: rgba(255, 250, 240, 0.65);
            border: 1px solid rgba(198, 161, 91, 0.55);
            border-radius: 22px;
            box-shadow: 0 15px 45px rgba(65, 43, 26, 0.08);
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 25px 35px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        label {
            margin-bottom: 9px;
            color: #9b7840;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        input, select, textarea {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid rgba(160, 115, 55, 0.35);
            border-radius: 9px;
            background: rgba(255, 255, 255, 0.65);
            color: #49372a;
            font-family: 'Montserrat', Arial, sans-serif;
            font-size: 13px;
            outline: none;
            transition: 0.3s;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #b58b4c;
            box-shadow: 0 0 0 3px rgba(198, 161, 91, 0.15);
        }

        textarea {
            resize: vertical;
            min-height: 120px;
        }

        .form-actions {
            display: flex;
            gap: 14px;
            margin-top: 35px;
        }

        .action-btn {
            display: inline-block;
            padding: 13px 25px;
            border-radius: 9px;
            text-decoration: none;
            font-family: 'Montserrat', Arial, sans-serif;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            cursor: pointer;
            transition: 0.3s;
        }

        .save-btn {
            background: #80613a;
            color: #fffaf0;
            border: 1px solid #80613a;
        }

        .save-btn:hover {
            background: #62472b;
        }

        .back-btn {
            background: transparent;
            color: #80613a;
            border: 1px solid rgba(128, 97, 58, 0.55);
        }

        .back-btn:hover {
            background: rgba(198, 161, 91, 0.15);
        }

        @media (max-width: 900px) {
            .main-content {
                margin-left: 0;
                width: 100%;
                padding: 30px 20px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-group.full-width {
                grid-column: auto;
            }
        }
    </style>
</head>

<body>

    <main class="main-content">

        <header class="page-heading">
            <h1>Edit Project</h1>
        </header>

        <section class="form-card">

            <form action="{{ route('projects.update', $project->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-grid">

                    <div class="form-group">
                        <label>Customer</label>
                        <select name="customer_id" required>
                            @foreach($customers as $customer)
                                <option value="{{ $customer->id }}"
                                    {{ $project->customer_id == $customer->id ? 'selected' : '' }}>
                                    {{ $customer->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Project Name</label>
                        <input type="text" name="name" value="{{ $project->name }}" required>
                    </div>

                    <div class="form-group">
                        <label>Deadline</label>
                        <input type="date" name="deadline" value="{{ $project->deadline }}">
                    </div>

                    <div class="form-group">
                        <label>Start Date</label>
                        <input type="date" name="start_date" value="{{ $project->start_date }}">
                    </div>

                    <div class="form-group">
                        <label>End Date</label>
                        <input type="date" name="end_date" value="{{ $project->end_date }}">
                    </div>

                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" required>
                            <option value="New" {{ $project->status == 'New' ? 'selected' : '' }}>New</option>
                            <option value="In Progress" {{ $project->status == 'In Progress' ? 'selected' : '' }}>In Progress</option>
                            <option value="Completed" {{ $project->status == 'Completed' ? 'selected' : '' }}>Completed</option>
                            <option value="On Hold" {{ $project->status == 'On Hold' ? 'selected' : '' }}>On Hold</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Priority</label>
                        <select name="priority" required>
                            <option value="Low" {{ $project->priority == 'Low' ? 'selected' : '' }}>Low</option>
                            <option value="Normal" {{ $project->priority == 'Normal' ? 'selected' : '' }}>Normal</option>
                            <option value="High" {{ $project->priority == 'High' ? 'selected' : '' }}>High</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Budget</label>
                        <input type="number" name="budget" step="0.01" min="0" value="{{ $project->budget }}">
                    </div>

                    <div class="form-group full-width">
                        <label>Description</label>
                        <textarea name="description">{{ $project->description }}</textarea>
                    </div>

                </div>

                <div class="form-actions">
                    <button type="submit" class="action-btn save-btn">
                        Update Project
                    </button>

                    <a href="{{ route('projects.index') }}" class="action-btn back-btn">
                        Back to Projects
                    </a>
                </div>

            </form>

        </section>

    </main>

</body>
</html>