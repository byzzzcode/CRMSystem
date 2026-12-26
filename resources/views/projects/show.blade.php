<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Project Details</title>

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

        .project-card {
            max-width: 1050px;
            padding: 40px;
            background: rgba(255, 250, 240, 0.65);
            border: 1px solid rgba(198, 161, 91, 0.55);
            border-radius: 22px;
            box-shadow: 0 15px 45px rgba(65, 43, 26, 0.08);
        }

        .project-name {
            font-family: 'Cormorant Garamond', Georgia, serif;
            font-size: 34px;
            font-weight: 600;
            color: #80613a;
            margin: 0 0 30px;
        }

        .details-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 0 35px;
        }

        .detail-item {
            padding: 17px 0;
            border-bottom: 1px solid rgba(160, 115, 55, 0.25);
        }

        .detail-label {
            display: block;
            margin-bottom: 7px;
            color: #9b7840;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .detail-value {
            color: #49372a;
            font-size: 14px;
            font-weight: 500;
            overflow-wrap: anywhere;
        }

        .description {
            grid-column: 1 / -1;
        }

        .files-card {
        max-width: 1050px;
        margin-top: 30px;
        padding: 35px 40px;
        background: rgba(255, 250, 240, 0.75);
        border: 1px solid rgba(198, 161, 91, 0.55);
        border-radius: 22px;
        box-shadow: 0 15px 45px rgba(65, 43, 26, 0.08);
        }

        .files-card h2 {
            font-family: 'Cormorant Garamond', Georgia, serif;
            font-size: 30px;
            color: #80613a;
            margin: 0 0 20px;
        }

        .file-upload {
            margin-bottom: 25px;
        }

        .file-upload input {
            display: block;
            margin: 15px 0;
            font-family: 'Montserrat', Arial, sans-serif;
        }

        .file-list {
            border-top: 1px solid rgba(160, 115, 55, 0.3);
            padding-top: 15px;
        }

        .file-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            padding: 13px 0;
            border-bottom: 1px solid rgba(160, 115, 55, 0.25);
            font-size: 13px;
        }


        .project-actions {
            display: flex;
            gap: 14px;
            margin-top: 35px;
        }

        .action-btn {
            display: inline-block;
            padding: 12px 24px;
            border-radius: 9px;
            text-decoration: none;
            font-family: 'Montserrat', Arial, sans-serif;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            transition: 0.3s;
        }

        .edit-btn {
            background: #80613a;
            color: #fffaf0;
            border: 1px solid #80613a;
        }

        .edit-btn:hover {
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

            .details-grid {
                grid-template-columns: 1fr;
            }

            .description {
                grid-column: auto;
            }
        }

        .priority-indicator {
            margin-top: 8px;
        }

        .priority-name {
        display: block;
        font-size: 13px;
        font-weight: 700;
        letter-spacing: 1.5px;
        margin-bottom: 10px;
        }

    .priority-bar {
        display: flex;
        gap: 5px;
        width: 100%;
        height: 9px;
    }

    .priority-segment {
        flex: 1;
        border-radius: 10px;
        opacity: 0.25;
        transition: opacity 0.3s ease;
    }

    .priority-segment.high {
        background: #c94b43;
    }

    .priority-segment.medium {
        background: #e6b84a;
    }

    .priority-segment.low {
        background: #6b9b62;
    }

    .priority-segment.active {
        opacity: 1;
        box-shadow: 0 0 8px currentColor;
    }







    </style>
</head>

<body>

    <main class="main-content">

        <header class="page-heading">
            <h1>Project Details</h1>
        </header>

        <section class="project-card">

            <h2 class="project-name">{{ $project->name }}</h2>

            <div class="details-grid">

                <div class="detail-item">
                    <span class="detail-label">Project ID</span>
                    <div class="detail-value">{{ $project->id }}</div>
                </div>

                <div class="detail-item">
                    <span class="detail-label">Customer</span>
                    <div class="detail-value">{{ $project->customer->name }}</div>
                </div>

                <div class="detail-item">
                    <span class="detail-label">Deadline</span>
                    <div class="detail-value">{{ $project->deadline }}</div>
                </div>

                <div class="detail-item">
                    <span class="detail-label">Start Date</span>
                    <div class="detail-value">{{ $project->start_date }}</div>
                </div>

                <div class="detail-item">
                    <span class="detail-label">End Date</span>
                    <div class="detail-value">{{ $project->end_date }}</div>
                </div>

                <div class="detail-item">
                    <span class="detail-label">Status</span>
                    <div class="detail-value">{{ $project->status }}</div>
                </div>

                <div class="detail-item">
                    <span class="detail-label">Priority</span>

                    <div class="priority-indicator">
                        <span class="priority-name">{{ strtoupper($project->priority) }}</span>

                        <div class="priority-bar">
                            <div class="priority-segment high {{ strtolower($project->priority) === 'high' ? 'active' : '' }}"></div>
                            <div class="priority-segment medium {{ in_array(strtolower($project->priority), ['medium', 'normal']) ? 'active' : '' }}"></div>
                            <div class="priority-segment low {{ strtolower($project->priority) === 'low' ? 'active' : '' }}"></div>
                        </div>
                    </div>
                </div>

                <div class="detail-item">
                    <span class="detail-label">Budget</span>
                    <div class="detail-value">{{ $project->budget }}</div>
                </div>

                <div class="detail-item description">
                    <span class="detail-label">Description</span>
                    <div class="detail-value">{{ $project->description }}</div>
                </div>

            </div>





            <div class="project-actions">
                <a class="action-btn edit-btn" href="{{ route('projects.edit', $project->id) }}">
                    Edit Project
                </a>

                <a class="action-btn back-btn" href="{{ route('projects.index') }}">
                    Back to Projects
                </a>
            </div>

        </section>

        <section class="files-card">

            <h2>Project Files</h2>

            <form class="file-upload"
                action="{{ route('projects.files.store', $project->id) }}"
                method="POST"
                enctype="multipart/form-data">

                @csrf

                <label for="files">Upload JPG or PDF files:</label>

                <input
                    type="file"
                    id="files"
                    name="files[]"
                    accept=".jpg,.jpeg,.pdf"
                    multiple
                    required
                >

                <button class="action-btn edit-btn" type="submit">
                    Upload Files
                </button>

            </form>

        </section>

            
        <div class="file-list">

            <h3>Uploaded Files</h3>

            @forelse($project->files as $file)

            <div class="file-item">

                <span>{{ $file->original_name }}</span>

                <div style="display: flex; gap: 10px;">

                <a href="{{ asset('storage/' . $file->file_path) }}"
                    target="_blank"
                    class="action-btn back-btn">
                    Open File
                </a>

                <form action="{{ route('projects.files.destroy', $file->id) }}"
                    method="POST"
                    onsubmit="return confirm('Are you sure you want to delete this file?');">

                    @csrf
                    @method('DELETE')

                    <button type="submit" class="action-btn edit-btn"
                            style="background: #9b4540; border-color: #9b4540;">
                        Delete
                    </button>

                </form>

            </div>

        </div>

            @empty

                <p>No files uploaded yet.</p>

            @endforelse

        </div>



    </main>

</body>
</html>