<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BuyMatch - Football Match Tickets</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body class="bg-white font-['Poppins']">

<!-- Navigation -->
<nav class="fixed top-0 w-full z-50 bg-white/95 backdrop-blur-sm border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-6 py-5 flex justify-between items-center">
        <div class="text-2xl font-bold text-blue-600"><a href="/BuyMatch">BUYMATCH</a></div>
        <div class="hidden md:flex gap-12 text-gray-700 font-medium">
            <a href="/BuyMatch/matches" class="hover:text-blue-600 transition">Matches</a>
            <a href="#" class="hover:text-blue-600 transition">Tickets</a>
            <a href="#" class="hover:text-blue-600 transition">Support</a>
        </div>
        <div class="flex gap-3">
            <?php if(!isset($_SESSION['user_id'])) : ?>
            <button class="px-6 py-2 border-2 border-blue-600 text-blue-600 font-semibold rounded-lg hover:bg-blue-50 transition"><a href="/BuyMatch/register">Sign in</a></button>
            <button class="px-6 py-2 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition"><a href="/BuyMatch/login">Login</a></button>
            <?php else :?>
                <form action="/BuyMatch/logout" method="POST">
                    <button type="submit" class="px-6 py-2 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition"><a href="/BuyMatch/logout">logout</a></button>
                </form>
            <?php endif?>

            
        </div>
    </div>
</nav>