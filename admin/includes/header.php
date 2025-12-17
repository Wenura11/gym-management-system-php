<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gym Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body {
            overflow-x: hidden;
        }
        /* Sidebar Styles */
        .sidebar {
            height: 100vh;
            width: 250px;
            position: fixed;
            top: 0;
            left: 0;
            background-color: #212529; 
            padding-top: 60px; 
            transition: 0.3s;
            z-index: 1000;
        }
        .sidebar a {
            padding: 15px 25px;
            text-decoration: none;
            font-size: 16px;
            color: #b0b0b0;
            display: block;
            border-bottom: 1px solid #32383e;
        }
        .sidebar a:hover {
            color: #fff;
            background-color: #0d6efd; 
        }
        .sidebar i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }
        
        /* Main Content Area */
        .main-content {
            margin-left: 250px; 
            padding: 20px;
            padding-top: 80px; /* Header sapce - */
        }

        /* Top Header */
        .top-navbar {
            position: fixed;
            top: 0;
            left: 250px; /* Sidebar space */
            width: calc(100% - 250px);
            z-index: 1001;
            background: #fff;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            height: 60px;
            display: flex;
            align-items: center;
            padding: 0 20px;
            justify-content: space-between;
        }
    </style>
</head>
<body>

<div class="top-navbar">
    <h4>Admin Dashboard</h4>
    <a href="logout.php" class="btn btn-danger btn-sm"><i class="fas fa-sign-out-alt"></i> Logout</a>
</div>