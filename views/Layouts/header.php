<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?? 'Dashboard' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { min-height: 100vh; }
        .sidebar { min-width: 200px; max-width: 200px; background-color: #f8f9fa;min-height: 650px; }
        .content { flex: 1; padding: 20px; }
    </style>
</head>
<body>
<div class="d-flex">
    <div class="sidebar p-3">
        <h4>Dashboard</h4>
        <ul class="nav flex-column">
            <li class="nav-item"><a class="nav-link" href="/">Webinars</a></li>
            <li class="nav-item"><a class="nav-link" href="/webinar/create">Create Webinar</a></li>
            <li class="nav-item"><a class="nav-link" href="/registrant">Registrants</a></li>
            <li class="nav-item"><a class="nav-link" href="/registrant/create">Add Registrants</a></li>
            <!-- add more links -->
        </ul>
    </div>
    <div class="content">
