<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PowerFit Gym</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;700&family=Roboto:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* --- MODERN BLACK & RED THEME CSS --- */
        :root {
            --primary-color: #E50914; /* Strong Red */
            --dark-bg: #0a0a0a;       /* Black */
            --card-bg: #151515;       /* Dark Grey */
            --text-light: #e0e0e0;
        }

        body {
            background-color: var(--dark-bg);
            color: var(--text-light);
            font-family: 'Poppins', sans-serif;
            overflow-x: hidden;
        }

        h1, h2, h3, h4, h5 {
            font-family: 'Oswald', sans-serif;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Navbar */
        .navbar {
            background: rgba(0, 0, 0, 0.95) !important;
            border-bottom: 1px solid #333;
            padding: 15px 0;
        }
        .navbar-brand {
            color: #fff !important;
            font-size: 1.8rem;
            font-weight: bold;
        }
        .nav-link {
            color: #fff !important;
            font-weight: 500;
            transition: 0.3s;
            margin-right: 15px;
        }
        .nav-link:hover {
            color: var(--primary-color) !important;
        }
        .btn-primary-custom {
            background-color: var(--primary-color);
            color: #fff;
            font-weight: 700;
            padding: 10px 30px;
            border-radius: 0;
            border: none;
            transition: 0.3s;
            text-transform: uppercase;
        }
        .btn-primary-custom:hover {
            background-color: #fff;
            color: var(--primary-color);
            transform: translateY(-3px);
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
  <div class="container">
    <a class="navbar-brand" href="index.php"><i class="fas fa-dumbbell text-danger"></i> POWER<span class="text-danger">FIT</span></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto align-items-center">
        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="index.php">Trainers</a></li>
        <li class="nav-item"><a class="nav-link" href="index.php">Membership</a></li>
        <li class="nav-item"><a class="nav-link" href="index.php">Gallery</a></li>
        <li class="nav-item"><a class="nav-link" href="index.php">Contact</a></li>
        <li class="nav-item">
            <a href="join.php" class="btn btn-primary-custom ms-3">Join Now</a>
        </li>
      </ul>
    </div>
  </div>
</nav>