<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Undangan Digital</title>
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/intersect@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .font-script { font-family: 'Great Vibes', cursive; }
        body { font-family: 'Poppins', sans-serif; }
    </style>
    @livewireStyles
</head>
<body>
    @livewire('invitation-show-invitation', ['slug' => $slug, 'recipientSlug' => $recipientSlug ?? null])
    
    @livewireScripts
</body>
</html>
