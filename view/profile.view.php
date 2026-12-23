<?php
require __DIR__ . "/../src/Database.php";
require __DIR__ . "/../src/User.php";

session_start();

if(isset($_SESSION['user_id'])) {
    $user_Id=$_SESSION['user_id'];
   
} else {
    header("location: ./login.view.php");
    exit();
}


$db=new Database;
$user = new User (null,null,null,null,null);
$pdo=$db->getconnection();

$stmt = $pdo->prepare("SELECT * FROM USERS where ID = :id");
$stmt->execute([':id' => $user_Id]);
$row=$stmt->fetch();

?>
<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Profile - KARI</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com" rel="preconnect" />
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect" />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&amp;family=Noto+Sans:wght@400;500;700&amp;display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet" />
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#6B4226",
                        "primary-dark": "#4E2E18",
                        "primary-light": "#A47148",
                        "sand": "#D4B896",
                        "canvas": "#F3ECE2",
                        "surface": "#FFFCF8",
                        "umber": "#2B1B12",
                        "bark": "#755B4A",
                    },
                    fontFamily: { "display": ["Plus Jakarta Sans", "sans-serif"], "body": ["Noto Sans", "sans-serif"] },
                    borderRadius: { "DEFAULT": "0.5rem", "lg": "0.75rem", "xl": "1rem", "2xl": "1.5rem", "full": "9999px" },
                },
            },
        }
    </script>
    <style>
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #C4A484; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #6B4226; }
        .glass-effect { background: rgba(255, 252, 248, 0.9); backdrop-filter: blur(14px); border: 1px solid rgba(164, 113, 72, 0.22); }
        .input-glow:focus { box-shadow: 0 0 0 3px rgba(107, 66, 38, 0.14); }
        .tab-active { border-bottom: 2px solid #6B4226; color: #6B4226; }
    </style>
</head>
<body class="bg-canvas font-display text-umber antialiased">

<div class="relative flex h-auto min-h-screen w-full flex-col overflow-x-hidden">

        <header class="fixed top-0 left-0 right-0 z-50 flex items-center justify-between px-6 lg:px-10 py-4 glass-effect">
            <a href="./home.view.php" class="flex items-center gap-3">
                <div class="size-9 text-primary">
                    <svg class="w-full h-full" fill="none" viewbox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
                        <path d="M44 11.2727C44 14.0109 39.8386 16.3957 33.69 17.6364C39.8386 18.877 44 21.2618 44 24C44 26.7382 39.8386 29.123 33.69 30.3636C39.8386 31.6043 44 33.9891 44 36.7273C44 40.7439 35.0457 44 24 44C12.9543 44 4 40.7439 4 36.7273C4 33.9891 8.16144 31.6043 14.31 30.3636C8.16144 29.123 4 26.7382 4 24C4 21.2618 8.16144 18.877 14.31 17.6364C8.16144 16.3957 4 14.0109 4 11.2727C4 7.25611 12.9543 4 24 4C35.0457 4 44 7.25611 44 11.2727Z" fill="currentColor"></path>
                    </svg>
                </div>
                <h2 class="text-umber text-xl font-black leading-tight tracking-tight">KARI</h2>
            </a>
            <div class="flex gap-3 items-center">
                <a href="./home.view.php" class="text-sm font-semibold text-bark hover:text-primary px-3 transition-colors hidden sm:inline">Home</a>
                <a href="./favoris.view.php" class="text-sm font-semibold text-bark hover:text-primary px-3 transition-colors hidden sm:inline">Wishlists</a>
                <a href="./reservation.view.php" class="text-sm font-semibold text-bark hover:text-primary px-3 transition-colors hidden sm:inline">Trips</a>
                <form method="POST" action="../controllers/logout.php" class="p-2 rounded-xl hover:bg-sand/30 group transition-all" title="Logout">
                    <button type="submit" class="flex items-center justify-center w-full h-full">
                        <span class="material-symbols-outlined text-bark group-hover:text-primary-dark transition-colors">
                            logout
                        </span>
                    </button>
                </form>
                <a href="profile.view.php" class="w-10 h-10 rounded-full bg-primary flex items-center justify-center text-white font-bold cursor-pointer hover:bg-primary-dark transition-colors"><?= strtoupper(substr($row["name"] ?? '', 0, 1) . substr($row["lastname"] ?? '', 0, 1)) ?></a>
            </div>
        </header>

        <main class="flex-1 pt-28 pb-16 px-4 sm:px-6">
            <div class="max-w-6xl mx-auto flex flex-col gap-6">
                
                <div class="glass-effect rounded-2xl p-8 shadow-lg shadow-primary/5 relative overflow-hidden">
                    <div class="absolute top-0 left-0 right-0 h-28 bg-gradient-to-r from-primary via-primary-light to-sand opacity-20"></div>
                    <div class="relative flex flex-col sm:flex-row gap-6 items-start sm:items-center">
                        <div class="relative group">
                            <div class="w-28 h-28 rounded-2xl bg-primary flex items-center justify-center text-white text-4xl font-bold shadow-md">
                        <?= strtoupper(substr($row["name"], 0, 1) . substr($row["lastname"], 0, 1)) ?>
                            </div>
                        </div>
                        <div class="flex-1 w-full">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                <div>
                                    <h1 class="text-3xl font-bold text-umber mb-2"><?= $row["name"] ." ".$row["lastname"] ?></h1>
                                    <p class="text-bark flex items-center gap-2 mb-1">
                                        <span class="material-symbols-outlined text-lg text-primary-light">email</span>
                                        <?=$row["email"]?>
                                    </p>
                                </div>
                                <div class="flex gap-3">
                                    <button onclick="openRentalModal()" class="rounded-xl px-5 py-3 bg-primary-light hover:bg-primary text-white font-semibold shadow-sm transition-colors">
                                        <span class="flex items-center gap-2">
                                            <span class="material-symbols-outlined text-xl">add_home</span>
                                            Add Rental
                                        </span>
                                    </button>

                                    <button class="rounded-xl px-5 py-3 bg-primary hover:bg-primary-dark text-white font-semibold shadow-sm transition-colors">
                                        <span class="flex items-center gap-2">
                                            <span class="material-symbols-outlined text-xl">edit</span>
                                            Edit Profile
                                        </span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-3 gap-4 mt-8 pt-6 border-t border-sand/60">
                        <div class="text-center">
                            <div class="text-2xl font-bold text-primary mb-1">12</div>
                            <div class="text-sm text-bark">Bookings</div>
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-primary mb-1">8</div>
                            <div class="text-sm text-bark">Reviews</div>
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-primary mb-1">4.8</div>
                            <div class="text-sm text-bark">Rating</div>
                        </div>
                    </div>
                </div>

                <div class="glass-effect rounded-2xl p-2 shadow-sm">
                    <div class="flex gap-2 overflow-x-auto">
                        <button class="tab-active px-6 py-3 rounded-xl font-semibold text-sm transition-all whitespace-nowrap">Personal Info</button>
                        <button class="px-6 py-3 rounded-xl font-semibold text-sm text-bark hover:text-primary hover:bg-sand/20 transition-all whitespace-nowrap">Security</button>
                        <button class="px-6 py-3 rounded-xl font-semibold text-sm text-bark hover:text-primary hover:bg-sand/20 transition-all whitespace-nowrap">Preferences</button>
                    </div>
                </div>

                <div class="glass-effect rounded-2xl p-8 shadow-lg shadow-primary/5">
                    <h2 class="text-2xl font-bold text-umber mb-6 flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary">person</span>
                        Personal Information
                    </h2>
                    <form class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <label class="flex flex-col gap-2">
                            <span class="text-umber text-sm font-semibold">Name</span>
                            <input name="firstname" value="<?= $row["name"] ?>" class="input-glow form-input w-full rounded-xl border-sand bg-surface text-umber h-12 px-4 text-base focus:border-primary focus:ring-0 transition-all" type="text" />
                        </label>
                        <label class="flex flex-col gap-2">
                            <span class="text-umber text-sm font-semibold">Last Name</span>
                            <input name="lastname" value="<?= $row["lastname"] ?>" class="input-glow form-input w-full rounded-xl border-sand bg-surface text-umber h-12 px-4 text-base focus:border-primary focus:ring-0 transition-all" type="text" />
                        </label>
                        <label class="flex flex-col gap-2 md:col-span-2">
                            <span class="text-umber text-sm font-semibold">Email Address</span>
                            <input name="email" value="<?= $row["email"] ?>" class="input-glow form-input w-full rounded-xl border-sand bg-surface text-umber h-12 px-4 text-base focus:border-primary focus:ring-0 transition-all" type="email"/>
                        </label>
                    </form>

                    <div class="flex flex-col sm:flex-row gap-4 mt-8 pt-6 border-t border-sand/60">
                        <button class="flex-1 rounded-xl px-6 py-3 bg-primary hover:bg-primary-dark text-white font-semibold shadow-sm transition-colors">
                            <span class="flex items-center justify-center gap-2">
                                <span class="material-symbols-outlined text-xl">save</span> Save Changes
                            </span>
                        </button>
                        <button class="flex-1 rounded-xl px-6 py-3 border border-sand text-umber font-semibold hover:bg-sand/20 transition-colors">
                            Cancel
                        </button>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <div id="rentalModal" class="fixed inset-0 z-50 hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-umber/50 backdrop-blur-sm transition-opacity" onclick="closeRentalModal()"></div>

        <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
            <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
                <div class="relative transform overflow-hidden rounded-2xl bg-surface text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-2xl border border-sand">
                    
                    <div class="bg-canvas px-4 py-4 sm:px-6 border-b border-sand flex justify-between items-center">
                        <h3 class="text-lg font-bold leading-6 text-umber flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary">add_home</span>
                            Add New Rental
                        </h3>
                        <button onclick="closeRentalModal()" class="text-bark hover:text-primary transition-colors">
                            <span class="material-symbols-outlined">close</span>
                        </button>
                    </div>

                    <form action="../controllers/add_rental.php" method="POST" enctype="multipart/form-data" class="px-4 py-6 sm:p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            
                            <div class="md:col-span-2">
                                <label class="block text-sm font-semibold text-umber mb-1">Property Title</label>
                                <input type="text" name="title" required class="input-glow w-full rounded-xl border-sand bg-canvas/50 px-4 py-2.5 text-umber focus:border-primary focus:ring-0 transition-all" placeholder="e.g. Cozy Beach House">
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-umber mb-1">City</label>
                                <input type="text" name="city" required class="input-glow w-full rounded-xl border-sand bg-canvas/50 px-4 py-2.5 text-umber focus:border-primary focus:ring-0 transition-all" placeholder="e.g. Marrakech">
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-umber mb-1">Address</label>
                                <input type="text" name="address" required class="input-glow w-full rounded-xl border-sand bg-canvas/50 px-4 py-2.5 text-umber focus:border-primary focus:ring-0 transition-all" placeholder="e.g. 123 Rue Liberty">
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-umber mb-1">Price per Night ($)</label>
                                <input type="number" name="price" step="0.01" required class="input-glow w-full rounded-xl border-sand bg-canvas/50 px-4 py-2.5 text-umber focus:border-primary focus:ring-0 transition-all" placeholder="0.00">

                            </div>

                            <div class="md:col-span-2">
                                <label class="block text-sm font-semibold text-umber mb-1">Cover Image</label>
                                <div class="flex items-center justify-center w-full">
                                    <label for="dropzone-file" class="flex flex-col items-center justify-center w-full h-32 border-2 border-dashed rounded-xl cursor-pointer bg-canvas/60 hover:bg-sand/20 border-sand transition-colors">
                                        <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                            <span class="material-symbols-outlined text-3xl text-primary-light mb-2">cloud_upload</span>
                                            <p class="text-sm text-bark"><span class="font-semibold text-primary">Click to upload</span> or drag and drop</p>
                                            <p class="text-xs text-bark/80">SVG, PNG, JPG or GIF (MAX. 5MB)</p>
                                        </div>
                                        <input id="dropzone-file" name="image" type="file" class="hidden" accept="image/*" required />
                                    </label>
                                </div>
                            </div>

                            <div class="md:col-span-2">
                                <label class="block text-sm font-semibold text-umber mb-1">Description</label>
                                <textarea name="description" rows="3" class="input-glow w-full rounded-xl border-sand bg-canvas/50 px-4 py-2.5 text-umber focus:border-primary focus:ring-0 transition-all" placeholder="Describe your property..."></textarea>
                            </div>

                        </div>

                        <div class="mt-6 flex flex-col sm:flex-row gap-3 pt-6 border-t border-sand/60">
                            <button type="submit" class="flex-1 rounded-xl bg-primary hover:bg-primary-dark px-4 py-3 text-sm font-bold text-white shadow-sm transition-colors">
                                Create Listing
                            </button>
                            <button type="button" onclick="closeRentalModal()" class="flex-1 rounded-xl border border-sand px-4 py-3 text-sm font-bold text-umber hover:bg-sand/20 transition-colors">
                                Cancel
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function openRentalModal() {
            document.getElementById('rentalModal').classList.remove('hidden');
        }

        function closeRentalModal() {
            document.getElementById('rentalModal').classList.add('hidden');
        }
 
        document.addEventListener('keydown', function(event) {
            if (event.key === "Escape") {
                closeRentalModal();
            }
        });
    </script>
</body>
</html>