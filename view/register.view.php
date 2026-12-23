<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: ./profile.view.php");
    exit();
}
?>

<!DOCTYPE html>
<html class="light" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>register - KARI</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com" rel="preconnect" />
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect" />
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&amp;family=Noto+Sans:wght@400;500;700&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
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
                    fontFamily: {
                        "display": ["Plus Jakarta Sans", "sans-serif"],
                        "body": ["Noto Sans", "sans-serif"],
                    },
                    borderRadius: {
                        "DEFAULT": "0.5rem",
                        "lg": "0.75rem",
                        "xl": "1rem",
                        "2xl": "1.5rem",
                        "full": "9999px"
                    },
                },
            },
        }
    </script>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #C4A484; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #6B4226; }

        .glass-effect {
            background: rgba(255, 252, 248, 0.88);
            backdrop-filter: blur(14px);
            border: 1px solid rgba(164, 113, 72, 0.22);
        }

        .input-glow:focus {
            box-shadow: 0 0 0 3px rgba(107, 66, 38, 0.14);
        }
    </style>
</head>

<body class="bg-canvas font-display text-umber antialiased">
    <div class="relative flex h-auto min-h-screen w-full flex-col overflow-x-hidden">

        <header class="fixed top-0 left-0 right-0 z-50 flex items-center justify-between px-6 lg:px-10 py-4 glass-effect">
            <a href="./home.view.php" class="flex items-center gap-3">
                <div class="size-9 text-primary">
                    <svg class="w-full h-full" fill="none" viewbox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M44 11.2727C44 14.0109 39.8386 16.3957 33.69 17.6364C39.8386 18.877 44 21.2618 44 24C44 26.7382 39.8386 29.123 33.69 30.3636C39.8386 31.6043 44 33.9891 44 36.7273C44 40.7439 35.0457 44 24 44C12.9543 44 4 40.7439 4 36.7273C4 33.9891 8.16144 31.6043 14.31 30.3636C8.16144 29.123 4 26.7382 4 24C4 21.2618 8.16144 18.877 14.31 17.6364C8.16144 16.3957 4 14.0109 4 11.2727C4 7.25611 12.9543 4 24 4C35.0457 4 44 7.25611 44 11.2727Z"
                            fill="currentColor"></path>
                    </svg>
                </div>
                <h2 class="text-umber text-xl font-black leading-tight tracking-tight">KARI</h2>
            </a>
            <div class="flex gap-3 items-center">
                <span class="text-sm font-medium text-bark self-center hidden sm:block">Already have an account?</span>
                <a href="/view/login.view.php"
                    class="rounded-xl px-5 py-2.5 bg-surface text-primary text-sm font-semibold transition-all hover:bg-sand/30 border border-sand">
                    Log In
                </a>
            </div>
        </header>

        <main class="flex-1 flex justify-center pt-28 pb-16 px-4 sm:px-6">
            <div class="w-full max-w-[520px] flex flex-col gap-7">

                <div class="flex flex-col gap-2 text-center">
                    <h1 class="text-primary-dark text-4xl sm:text-5xl font-black leading-tight tracking-tight">
                        Start KARI
                    </h1>
                    <p class="text-bark text-base font-medium">Create your account and start exploring stays</p>
                </div>


                <div class="glass-effect rounded-2xl p-8 shadow-xl shadow-primary/10">
                    <form action="../controllers/register.php" method="post" class="flex flex-col gap-5">
                        <label class="flex flex-col gap-2 group">
                            <span class="text-umber text-sm font-semibold flex items-center gap-2">
                                <span class="material-symbols-outlined text-primary-light text-lg">person</span>
                                I want to join as
                            </span>
                            <div class="relative">
                                <select name="role"
                                    class="input-glow form-select w-full rounded-xl border-sand bg-surface text-umber h-13 px-4 text-base focus:border-primary focus:ring-0 transition-all appearance-none font-medium">
                                    <option value="">Select your role</option>
                                    <option value="traveler">Traveler</option>
                                    <option value="host">Host</option>
                                </select>
                                <span class="absolute right-4 top-1/2 -translate-y-1/2 text-primary material-symbols-outlined text-xl pointer-events-none">expand_more</span>
                            </div>
                        </label>

                        <div class="flex flex-col sm:flex-row gap-4">
                            <label class="flex flex-col flex-1 gap-2 group">
                                <span class="text-umber text-sm font-semibold">First Name</span>
                                <input name="firstname"
                                    class="input-glow form-input w-full rounded-xl border-sand bg-surface text-umber placeholder:text-bark/60 h-13 px-4 text-base focus:border-primary focus:ring-0 transition-all"
                                    placeholder="First name" type="text" />
                            </label>
                            <label class="flex flex-col flex-1 gap-2 group">
                                <span class="text-umber text-sm font-semibold">Last Name</span>
                                <input name="lastname"
                                    class="input-glow form-input w-full rounded-xl border-sand bg-surface text-umber placeholder:text-bark/60 h-13 px-4 text-base focus:border-primary focus:ring-0 transition-all"
                                    placeholder="Last name" type="text" />
                            </label>
                        </div>

                        <label class="flex flex-col gap-2 group">
                            <span class="text-umber text-sm font-semibold flex items-center gap-2">
                                <span class="material-symbols-outlined text-primary-light text-lg">email</span>
                                Email address
                            </span>
                            <input name="email"
                                class="input-glow form-input w-full rounded-xl border-sand bg-surface text-umber placeholder:text-bark/60 h-13 px-4 text-base focus:border-primary focus:ring-0 transition-all"
                                placeholder="name@example.com" type="email" />
                        </label>

                        <label class="flex flex-col gap-2 group">
                            <span class="text-umber text-sm font-semibold flex items-center gap-2">
                                <span class="material-symbols-outlined text-primary-light text-lg">lock</span>
                                Create Password
                            </span>
                            <div class="relative">
                                <input name="password"
                                    class="input-glow form-input w-full rounded-xl border-sand bg-surface text-umber placeholder:text-bark/60 h-13 px-4 pr-12 text-base focus:border-primary focus:ring-0 transition-all"
                                    placeholder="Min. 8 characters" type="password" />
                                <button
                                    class="absolute right-4 top-1/2 -translate-y-1/2 text-bark hover:text-primary transition-colors"
                                    type="button">
                                    <span class="material-symbols-outlined text-xl">visibility_off</span>
                                </button>
                            </div>
                        </label>

                        <button
                            class="flex w-full cursor-pointer items-center justify-center rounded-xl bg-primary hover:bg-primary-dark h-13 px-4 text-white text-base font-bold leading-normal tracking-wide transition-colors shadow-md shadow-primary/20 mt-1">
                            <span class="flex items-center gap-2">
                                Create Account
                                <span class="material-symbols-outlined text-xl">arrow_forward</span>
                            </span>
                        </button>

                        <div class="relative flex items-center py-3">
                            <div class="flex-grow border-t border-sand"></div>
                            <span class="flex-shrink-0 mx-4 text-bark text-sm font-medium">Or continue with</span>
                            <div class="flex-grow border-t border-sand"></div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <button
                                class="flex items-center justify-center gap-2 rounded-xl border border-sand bg-surface h-12 px-4 text-umber text-sm font-semibold transition-colors hover:border-primary hover:bg-sand/20"
                                type="button">
                                <svg class="size-5" fill="none" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M23.766 12.2764C23.766 11.4607 23.6999 10.6406 23.5588 9.83807H12.24V14.4591H18.7217C18.4528 15.9494 17.5885 17.2678 16.323 18.1056V21.1039H20.19C22.4608 19.0139 23.766 15.9274 23.766 12.2764Z" fill="#4285F4"></path>
                                    <path d="M12.24 24.0008C15.4765 24.0008 18.2059 22.9382 20.1945 21.1039L16.3275 18.1055C15.2517 18.8375 13.8627 19.252 12.2445 19.252C9.11388 19.252 6.45946 17.1399 5.50705 14.2819H1.46997V17.4107C3.48665 21.4194 7.62946 24.0008 12.24 24.0008Z" fill="#34A853"></path>
                                    <path d="M5.50253 14.2818C5.00397 12.8099 5.00397 11.1961 5.50253 9.7242V6.5954H1.46997C-0.171747 9.84624 -0.171747 14.1657 1.46997 17.4107L5.50253 14.2818Z" fill="#FBBC05"></path>
                                    <path d="M12.24 4.74966C13.9509 4.7232 15.6044 5.36697 16.8434 6.54867L20.2695 3.12262C18.1001 1.0855 15.2208 -0.034466 12.24 0.000808666C7.62946 0.000808666 3.48665 2.58222 1.46997 6.5954L5.50705 9.7242C6.45502 6.86169 9.10937 4.74966 12.24 4.74966Z" fill="#EA4335"></path>
                                </svg>
                                Google
                            </button>
                            <button
                                class="flex items-center justify-center gap-2 rounded-xl border border-sand bg-surface h-12 px-4 text-umber text-sm font-semibold transition-colors hover:border-primary hover:bg-sand/20"
                                type="button">
                                <svg class="size-5 fill-umber" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M17.5 12.625c0-2.584 2.116-3.834 2.209-3.875-1.2-1.75-3.067-1.983-3.733-2.008-1.584-.167-3.092.933-3.892.933-.808 0-2.033-.908-3.35-.883-1.725.025-3.325 1.008-4.208 2.542-1.8 3.108-.458 7.7 1.3 10.25.858 1.225 1.875 2.608 3.217 2.558 1.283-.05 1.767-.833 3.308-.833 1.542 0 1.983.833 3.325.808 1.375-.025 2.25-1.25 3.1-2.492 1.008-1.35 1.4-2.675 1.433-2.733-.033-.017-2.75-1.05-2.708-4.267zM15.358 4.658c.708-.858 1.183-2.05 1.05-3.233-1.025.042-2.267.683-3.008 1.575-.642.767-1.208 2.025-1.05 3.167 1.133.091 2.292-.584 3.008-1.509z"></path>
                                </svg>
                                Apple
                            </button>
                        </div>
                    </form>
                </div>

                <footer class="text-center py-4">
                    <p class="text-sm text-bark font-medium">
                        © 2026 KARI. All rights reserved.
                    </p>
                </footer>
            </div>
        </main>
    </div>
</body>

</html>