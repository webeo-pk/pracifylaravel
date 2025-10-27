<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .sidebar {
            height: 100vh;
            background: #343a40;
            color: #fff;
        }
        .sidebar a {
            color: #fff;
            text-decoration: none;
            padding: 10px 15px;
            display: block;
        }
        .sidebar a:hover {
            background: #495057;
        }
        .main-content {
            padding: 20px;
        }
        .card {
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-2 sidebar">
                <h3 class="text-center py-3">Teacher Dashboard</h3>
                <ul class="nav flex-column">
                    <li><a href="#create-course"><i class="fas fa-plus-circle me-2"></i>Create Course</a></li>
                    <li><a href="#my-courses"><i class="fas fa-book me-2"></i>My Courses</a></li>
                    <li><a href="#earnings"><i class="fas fa-coins me-2"></i>Total Earnings</a></li>
                    <li><a href="#withdrawals"><i class="fas fa-wallet me-2"></i>Withdrawals</a></li>
                    <li><a href="#chat"><i class="fas fa-comments me-2"></i>Chat</a></li>
                    <li><a href="#profile"><i class="fas fa-user me-2"></i>Profile</a></li>
                    <li><a href="#logout"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                </ul>
            </div>

            <!-- Main Content -->
            <div class="col-md-10 main-content">
                <!-- Topbar -->
                <nav class="navbar navbar-light bg-light">
                    <div class="container-fluid">
                        <span class="navbar-brand">Welcome, Teacher!</span>
                        <div>
                            <i class="fas fa-bell me-3"></i>
                            <img src="https://via.placeholder.com/40" class="rounded-circle" alt="Profile">
                        </div>
                    </div>
                </nav>

                <!-- Dynamic Content -->
                <div id="dynamic-content">
                    <!-- Content will be loaded here based on the selected section -->
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // JavaScript to handle dynamic content loading
        document.querySelectorAll('.sidebar a').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const section = this.getAttribute('href').substring(1);
                loadSection(section);
            });
        });

        function loadSection(section) {
            const contentDiv = document.getElementById('dynamic-content');
            let content = '';

            switch (section) {
                case 'create-course':
                    content = `
                        <div class="card">
                            <div class="card-header">Create Course</div>
                            <div class="card-body">
                                <form>
                                    <div class="mb-3">
                                        <label for="courseTitle" class="form-label">Course Title</label>
                                        <input type="text" class="form-control" id="courseTitle">
                                    </div>
                                    <div class="mb-3">
                                        <label for="courseDescription" class="form-label">Description</label>
                                        <textarea class="form-control" id="courseDescription" rows="3"></textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label for="courseThumbnail" class="form-label">Thumbnail</label>
                                        <input type="file" class="form-control" id="courseThumbnail">
                                    </div>
                                    <button type="submit" class="btn btn-primary">Create Course</button>
                                </form>
                            </div>
                        </div>
                    `;
                    break;

                case 'my-courses':
                    content = `<h3>My Courses</h3>`;
                    break;

                case 'earnings':
                    content = `<h3>Total Earnings</h3>`;
                    break;

                case 'withdrawals':
                    content = `<h3>Withdrawal Requests</h3>`;
                    break;

                case 'chat':
                    content = `<h3>Chat Section</h3>`;
                    break;

                case 'profile':
                    content = `<h3>Profile Management</h3>`;
                    break;

                case 'logout':
                    content = `<h3>Logout</h3>`;
                    break;
            }

            contentDiv.innerHTML = content;
        }

        // Load default section
        loadSection('create-course');
    </script>
</body>
</html>
